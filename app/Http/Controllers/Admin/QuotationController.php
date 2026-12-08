<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Quotation\StoreQuotationRequest;
use App\Http\Requests\Quotation\UpdateQuotationRequest;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuotationController extends Controller
{
    /**
     * Display listing of all quotations.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));

            $query = Quotation::with(['client', 'items']);
            $totalRecords = Quotation::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('quotation_no', 'like', "%{$search}%")
                        ->orWhere('contractor_name', 'like', "%{$search}%")
                        ->orWhere('godown', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            }

            $filteredRecords = $query->count();

            $columns = [
                0 => 'id',
                1 => 'quotation_no',
                2 => 'date',
                3 => 'contractor_name',
                5 => 'total_rental_amt',
                6 => 'total_security_amt',
                7 => 'total_weight',
                8 => 'grand_total',
                9 => 'status',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $quotations = $query->orderBy($orderColumn, $orderDir)
                ->skip($start)
                ->take($length)
                ->get();

            $data = [];
            foreach ($quotations as $index => $quotation) {
                $srNo = $start + $index + 1;
                $data[] = [
                    'id' => $srNo,
                    'quotation_no' => $quotation->quotation_no,
                    'show_url' => route('admin.quotations.show', $quotation),
                    'date' => $quotation->date ? $quotation->date->format('d-M-Y') : '—',
                    'contractor_name' => $quotation->contractor_name,
                    'client_phone' => $quotation->client?->phone ?? '—',
                    'items_count' => $quotation->items->count(),
                    'total_rental_amt' => '₹'.number_format((float) $quotation->total_rental_amt, 2),
                    'total_security_amt' => '₹'.number_format((float) $quotation->total_security_amt, 2),
                    'total_weight' => number_format((float) $quotation->total_weight, 2).' kg',
                    'grand_total' => '₹'.number_format((float) $quotation->grand_total, 2),
                    'status' => $quotation->status,
                    'actions' => view('admin.quotations.partials.actions', ['quotation' => $quotation])->render(),
                ];
            }

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $data,
            ]);
        }

        $metrics = [
            'total_count' => Quotation::count(),
            'pending_count' => Quotation::where('status', 'Pending')->count(),
            'approved_count' => Quotation::where('status', 'Approved')->count(),
            'cancelled_count' => Quotation::where('status', 'Cancelled')->count(),
        ];

        return view('admin.quotations.index', compact('metrics'));
    }

    /**
     * Show form for creating a new quotation.
     */
    public function create(): View
    {
        $latest = Quotation::orderBy('id', 'desc')->first();
        $nextNum = $latest ? ((int) preg_replace('/\D/', '', $latest->quotation_no) + 1) : 1;
        $nextQuotationNo = 'SSS'.str_pad((string) $nextNum, 5, '0', STR_PAD_LEFT);

        $clientsList = clients::orderBy('name')->get();
        $godownsList = Godown::where('is_active', true)->orderBy('name')->get();
        if ($godownsList->isEmpty()) {
            $godownsList = collect([
                (object) ['id' => null, 'name' => 'SUMIT SHUTTERING STORE(GJ)', 'location' => 'Main Warehouse'],
            ]);
        }

        $itemsList = Item::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'item_code', 'name', 'unit', 'unit_price', 'category']);

        $defaultDate = now()->format('Y-m-d');
        $defaultValidUntil = now()->addDays(30)->format('Y-m-d');
        $defaultTerms = implode("\n", Quotation::defaultTermsList());

        return view('admin.quotations.create', compact(
            'nextQuotationNo',
            'clientsList',
            'godownsList',
            'itemsList',
            'defaultDate',
            'defaultValidUntil',
            'defaultTerms'
        ));
    }

    /**
     * Store a newly created quotation.
     */
    public function store(StoreQuotationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $quotation = DB::transaction(function () use ($validated) {
            $godownRecord = ! empty($validated['godown']) ? Godown::where('name', $validated['godown'])->first() : null;
            $gstRate = isset($validated['gst_rate']) && is_numeric($validated['gst_rate']) ? (float) $validated['gst_rate'] : 18.00;

            $quotation = Quotation::create([
                'quotation_no' => $validated['quotation_no'],
                'date' => $validated['date'],
                'valid_until' => $validated['valid_until'] ?? null,
                'client_id' => $validated['client_id'] ?? null,
                'contractor_name' => $validated['contractor_name'],
                'godown' => $validated['godown'] ?? 'SUMIT SHUTTERING STORE(GJ)',
                'godown_id' => $validated['godown_id'] ?? $godownRecord?->id,
                'site_address' => $validated['site_address'] ?? null,
                'billing_address' => $validated['billing_address'] ?? null,
                'gst_rate' => $gstRate,
                'terms_conditions' => $validated['terms_conditions'] ?? implode("\n", Quotation::defaultTermsList()),
                'remarks' => $validated['remarks'] ?? null,
                'status' => $validated['status'] ?? 'Pending',
                'created_by' => Auth::id(),
            ]);

            $this->syncQuotationItems($quotation, $validated['items'], $gstRate);

            return $quotation;
        });

        return redirect()
            ->route('admin.quotations.show', $quotation)
            ->with('success', "Quotation #{$quotation->quotation_no} created successfully.");
    }

    /**
     * Display quotation voucher details.
     */
    public function show(Quotation $quotation): View
    {
        $quotation->load(['client', 'godownModel', 'creator', 'items.item']);

        return view('admin.quotations.show', compact('quotation'));
    }

    /**
     * Show edit form for an existing quotation.
     */
    public function edit(Quotation $quotation): View
    {
        $quotation->load(['client', 'items.item']);

        $clientsList = clients::orderBy('name')->get();
        $godownsList = Godown::where('is_active', true)->orderBy('name')->get();
        if ($godownsList->isEmpty()) {
            $godownsList = collect([
                (object) ['id' => null, 'name' => 'SUMIT SHUTTERING STORE(GJ)', 'location' => 'Main Warehouse'],
            ]);
        }

        $itemsList = Item::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'item_code', 'name', 'unit', 'unit_price', 'category']);

        return view('admin.quotations.edit', compact(
            'quotation',
            'clientsList',
            'godownsList',
            'itemsList'
        ));
    }

    /**
     * Update an existing quotation.
     */
    public function update(UpdateQuotationRequest $request, Quotation $quotation): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($quotation, $validated) {
            $godownRecord = ! empty($validated['godown']) ? Godown::where('name', $validated['godown'])->first() : null;
            $gstRate = isset($validated['gst_rate']) && is_numeric($validated['gst_rate']) ? (float) $validated['gst_rate'] : 18.00;

            $quotation->update([
                'quotation_no' => $validated['quotation_no'],
                'date' => $validated['date'],
                'valid_until' => $validated['valid_until'] ?? null,
                'client_id' => $validated['client_id'] ?? null,
                'contractor_name' => $validated['contractor_name'],
                'godown' => $validated['godown'] ?? $quotation->godown,
                'godown_id' => $validated['godown_id'] ?? $godownRecord?->id,
                'site_address' => $validated['site_address'] ?? null,
                'billing_address' => $validated['billing_address'] ?? null,
                'gst_rate' => $gstRate,
                'terms_conditions' => $validated['terms_conditions'] ?? $quotation->terms_conditions,
                'remarks' => $validated['remarks'] ?? null,
                'status' => $validated['status'] ?? $quotation->status,
            ]);

            $quotation->items()->delete();
            $this->syncQuotationItems($quotation, $validated['items'], $gstRate);
        });

        return redirect()
            ->route('admin.quotations.show', $quotation)
            ->with('success', "Quotation #{$quotation->quotation_no} updated successfully.");
    }

    /**
     * Cancel a quotation.
     */
    public function cancel(Quotation $quotation): RedirectResponse
    {
        $quotation->update(['status' => 'Cancelled']);

        return redirect()
            ->route('admin.quotations.index')
            ->with('success', "Quotation #{$quotation->quotation_no} has been cancelled.");
    }

    /**
     * Approve a quotation.
     */
    public function approve(Quotation $quotation): RedirectResponse
    {
        $quotation->update(['status' => 'Approved']);

        return redirect()
            ->back()
            ->with('success', "Quotation #{$quotation->quotation_no} has been approved.");
    }

    /**
     * Restore a cancelled quotation back to Pending.
     */
    public function activate(Quotation $quotation): RedirectResponse
    {
        $quotation->update(['status' => 'Pending']);

        return redirect()
            ->back()
            ->with('success', "Quotation #{$quotation->quotation_no} restored to Pending.");
    }

    /**
     * Delete a quotation permanently.
     */
    public function destroy(Quotation $quotation): RedirectResponse
    {
        $quotationNo = $quotation->quotation_no;
        $quotation->delete();

        return redirect()
            ->route('admin.quotations.index')
            ->with('success', "Quotation #{$quotationNo} deleted successfully.");
    }

    /**
     * Generate Shuttering Quotation PDF matching official format.
     */
    public function pdf(Quotation $quotation, Request $request): Response
    {
        $quotation->load(['client', 'godownModel', 'items.item']);

        $pages = $this->paginateQuotationItems($quotation);
        $termsLines = $quotation->terms_lines;

        $pdf = Pdf::loadView('admin.pdf.quotation', compact('quotation', 'pages', 'termsLines'))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true);

        $fileName = "Quotation-{$quotation->quotation_no}.pdf";

        if ($request->has('stream')) {
            return $pdf->stream($fileName);
        }

        return $pdf->download($fileName);
    }

    /**
     * Persist quotation line items and recalculate quotation totals atomically.
     *
     * @param  array<int, array<string, mixed>>  $itemsData
     */
    protected function syncQuotationItems(Quotation $quotation, array $itemsData, float $gstRate): void
    {
        $totalRentalAmt = 0.0;
        $totalSecurityAmt = 0.0;
        $totalWeight = 0.0;

        foreach ($itemsData as $itemRow) {
            $qty = (float) $itemRow['quantity'];
            $rateRpd = (float) $itemRow['rate_rpd'];
            $lossCharge = (float) ($itemRow['loss_charge'] ?? 0);
            $days = max(1, (int) $itemRow['days']);
            $rentalAmt = round($qty * $rateRpd * $days, 2);
            $securityAmt = round((float) ($itemRow['security_amt'] ?? 0), 2);
            $weight = (float) ($itemRow['weight'] ?? 0);
            $rowTotalWeight = round($qty * $weight, 2);

            $totalRentalAmt += $rentalAmt;
            $totalSecurityAmt += $securityAmt;
            $totalWeight += $rowTotalWeight;

            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'item_id' => $itemRow['item_id'] ?? null,
                'item_code' => $itemRow['item_code'] ?? null,
                'item_name' => $itemRow['item_name'],
                'quantity' => $qty,
                'rate_rpd' => $rateRpd,
                'loss_charge' => $lossCharge,
                'days' => $days,
                'rental_amt' => $rentalAmt,
                'security_amt' => $securityAmt,
                'weight' => $weight,
                'total_weight' => $rowTotalWeight,
            ]);
        }

        $gstAmount = round($totalRentalAmt * ($gstRate / 100), 2);
        $grandTotal = round($totalRentalAmt + $gstAmount, 2);
        $securityGst = 0.00;
        $securityGrandTotal = round($totalSecurityAmt + $securityGst, 2);

        $quotation->update([
            'total_rental_amt' => round($totalRentalAmt, 2),
            'total_security_amt' => round($totalSecurityAmt, 2),
            'total_weight' => round($totalWeight, 2),
            'gst_amount' => $gstAmount,
            'grand_total' => $grandTotal,
            'security_gst_amount' => $securityGst,
            'security_grand_total' => $securityGrandTotal,
        ]);
    }

    /**
     * Paginate quotation items across A4 pages so table headers repeat cleanly
     * and the final page accommodates totals, terms & conditions, and signatures.
     *
     * @return array<int, array{items: array<int, array{sno: int, item: QuotationItem, lines: float}>, show_footer: bool}>
     */
    protected function paginateQuotationItems(Quotation $quotation): array
    {
        $items = $quotation->items->values();
        if ($items->isEmpty()) {
            return [[
                'items' => [],
                'show_footer' => true,
            ]];
        }

        // Visual row budget per A4 page (header ~170px, footer on last page ~360px)
        $maxLinesPerPage = 23.0;
        $footerReservedLines = 15.0;

        $pages = [];
        $currentItems = [];
        $currentLines = 0.0;

        foreach ($items as $idx => $item) {
            // Item names longer than ~24 chars wrap onto 2 lines in the Items column
            $lineWeight = strlen((string) $item->item_name) > 22 ? 1.85 : 1.15;

            if (! empty($currentItems) && ($currentLines + $lineWeight) > $maxLinesPerPage) {
                $pages[] = [
                    'items' => $currentItems,
                    'show_footer' => false,
                ];
                $currentItems = [];
                $currentLines = 0.0;
            }

            $currentItems[] = [
                'sno' => $idx + 1,
                'item' => $item,
                'lines' => $lineWeight,
            ];
            $currentLines += $lineWeight;
        }

        $pages[] = [
            'items' => $currentItems,
            'show_footer' => false,
        ];

        // Ensure totals + terms & conditions + signatures fit on the last page
        $lastIdx = count($pages) - 1;
        $lastLines = collect($pages[$lastIdx]['items'])->sum('lines');
        if (($lastLines + $footerReservedLines) > $maxLinesPerPage) {
            $moved = [];
            while (count($pages[$lastIdx]['items']) > 1 && ($lastLines + $footerReservedLines) > $maxLinesPerPage) {
                $popped = array_pop($pages[$lastIdx]['items']);
                array_unshift($moved, $popped);
                $lastLines -= $popped['lines'];
            }

            if (! empty($moved)) {
                $pages[] = [
                    'items' => $moved,
                    'show_footer' => true,
                ];
            } else {
                $pages[] = [
                    'items' => [],
                    'show_footer' => true,
                ];
            }
        } else {
            $pages[$lastIdx]['show_footer'] = true;
        }

        return $pages;
    }
}
