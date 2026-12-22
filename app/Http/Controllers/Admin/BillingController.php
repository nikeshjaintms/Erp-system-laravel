<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StoreBillingRequest;
use App\Models\BillingInvoice;
use App\Models\BillingInvoiceItem;
use App\Models\ClientIssue;
use App\Models\ClientReceive;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\WorkOrder;
use App\Services\QrCodeGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BillingController extends Controller
{
    /**
     * Display a listing of billing invoices.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));

            $query = BillingInvoice::with('client');
            $totalRecords = BillingInvoice::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('bill_no', 'like', "%{$search}%")
                        ->orWhere('godown', 'like', "%{$search}%")
                        ->orWhere('work_order_no', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%");
                        });
                });
            }

            $filteredRecords = $query->count();

            $columns = [
                0 => 'id',
                1 => 'bill_no',
                2 => 'date',
                3 => 'client_id',
                4 => 'from_date',
                5 => 'total_hire_amt',
                6 => 'taxable_amt',
                7 => 'net_amt',
                8 => 'status',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $invoices = $query->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length)
                ->get();

            $data = [];
            foreach ($invoices as $index => $invoice) {
                $srNo = $start + $index + 1;

                $billNoHtml = '
                    <div>
                        <a href="'.route('admin.billing.show', $invoice).'" class="fw-bold font-monospace text-primary text-decoration-none">
                            '.e($invoice->bill_no).'
                        </a>
                        <div class="small text-muted">'.e($invoice->godown).'</div>
                    </div>';

                $clientHtml = '
                    <div>
                        <div class="fw-semibold text-dark">'.e($invoice->client->name ?? 'N/A').'</div>
                        <div class="small text-muted text-truncate" style="max-width: 200px;">'.e($invoice->site_address ?? '—').'</div>
                    </div>';

                $periodHtml = '
                    <div class="small font-monospace">
                        <span class="text-secondary">'.Carbon::parse($invoice->from_date)->format('d-M-Y').'</span>
                        <span class="text-muted mx-1">to</span>
                        <span class="text-dark fw-semibold">'.Carbon::parse($invoice->to_date)->format('d-M-Y').'</span>
                    </div>';

                $statusBadge = match ($invoice->status) {
                    'Active' => '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1"><i class="bi bi-check-circle me-1"></i>Active</span>',
                    'Cancelled' => '<span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2 py-1"><i class="bi bi-x-circle me-1"></i>Cancelled</span>',
                    'Cancelled & Zero' => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1"><i class="bi bi-slash-circle me-1"></i>Zeroed</span>',
                    default => '<span class="badge bg-secondary-subtle text-secondary rounded-pill">'.e($invoice->status).'</span>',
                };

                $showUrl = route('admin.billing.show', $invoice);
                $destroyUrl = route('admin.billing.destroy', $invoice);
                $downloadPdfUrl = route('admin.billing.pdf', $invoice);
                $streamPdfUrl = route('admin.billing.pdf', ['billing' => $invoice, 'stream' => 1]);

                $actionsHtml = '
                    <div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
                        <a href="'.$showUrl.'" class="action-icon text-primary hover-primary" title="View Bill" data-bs-toggle="tooltip">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="'.$downloadPdfUrl.'" 
                           class="action-icon text-danger hover-danger" 
                           title="Download PDF Invoice" 
                           data-bs-toggle="tooltip">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                        <button type="button" class="action-icon border-0 bg-transparent p-0 text-danger hover-danger" title="Delete Bill" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-action="'.$destroyUrl.'" data-name="Bill #'.e($invoice->bill_no).'">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>';

                $data[] = [
                    'sr_no' => $srNo,
                    'bill_no' => $billNoHtml,
                    'date' => Carbon::parse($invoice->date)->format('d-M-Y'),
                    'client' => $clientHtml,
                    'period' => $periodHtml,
                    'total_hire_amt' => '₹'.number_format((float) $invoice->total_hire_amt, 2),
                    'taxable_amt' => '₹'.number_format((float) $invoice->taxable_amt, 2),
                    'net_amt' => '<span class="fw-bold font-monospace text-dark">₹'.number_format((float) $invoice->net_amt, 2).'</span>',
                    'status' => $statusBadge,
                    'actions' => $actionsHtml,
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
            'total_invoices' => BillingInvoice::count(),
            'total_net_billed' => BillingInvoice::where('status', 'Active')->sum('net_amt'),
            'total_taxable_billed' => BillingInvoice::where('status', 'Active')->sum('taxable_amt'),
            'total_cancelled' => BillingInvoice::where('status', '!=', 'Active')->count(),
        ];

        return view('admin.billing.index', compact('metrics'));
    }

    /**
     * Show the form for creating a new billing invoice.
     */
    public function create(Request $request): View
    {
        // Generate next sequential bill no: KSSI00001 format
        $lastBill = BillingInvoice::where('bill_no', 'like', 'KSSI%')->latest('id')->first();
        $nextNumber = $lastBill ? ((int) preg_replace('/[^0-9]/', '', $lastBill->bill_no) + 1) : 1;
        $nextBillNo = 'KSSI'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);

        $clientsList = clients::orderBy('name')->get();
        $godownsList = Godown::where('is_active', true)->orderBy('name')->get();
        if ($godownsList->isEmpty()) {
            $godownsList = Godown::orderBy('name')->get();
        }
        $itemsList = Item::where('is_active', true)->orderBy('name')->get();

        $defaultDate = Carbon::now()->format('Y-m-d');
        $defaultFromDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $defaultToDate = Carbon::now()->endOfMonth()->format('Y-m-d');

        $preselectedReceive = null;
        if ($request->filled('receive_id')) {
            $preselectedReceive = ClientReceive::find($request->integer('receive_id'));
        }

        return view('admin.billing.create', compact(
            'nextBillNo',
            'clientsList',
            'godownsList',
            'itemsList',
            'defaultDate',
            'defaultFromDate',
            'defaultToDate',
            'preselectedReceive'
        ));
    }

    /**
     * Store a newly created billing invoice.
     */
    public function store(StoreBillingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            // Ensure unique sequential bill number
            $lastBill = BillingInvoice::where('bill_no', 'like', 'KSSI%')->latest('id')->first();
            $nextNumber = $lastBill ? ((int) preg_replace('/[^0-9]/', '', $lastBill->bill_no) + 1) : 1;
            $billNo = $request->input('bill_no') ?: 'KSSI'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);

            // If bill_no exists, increment
            while (BillingInvoice::where('bill_no', $billNo)->exists()) {
                $nextNumber++;
                $billNo = 'KSSI'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
            }

            $validated['bill_no'] = $billNo;
            $validated['status'] = 'Active';

            $invoice = BillingInvoice::create($validated);

            if (! empty($validated['items'])) {
                foreach ($validated['items'] as $itemData) {
                    $itemData['billing_invoice_id'] = $invoice->id;
                    BillingInvoiceItem::create($itemData);
                }
            }

            DB::commit();

            return redirect()->route('admin.billing.show', $invoice)
                ->with('success', "Billing Invoice {$invoice->bill_no} created successfully.");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error generating billing invoice: '.$e->getMessage());
        }
    }

    /**
     * Display the specified billing invoice.
     */
    public function show(BillingInvoice $billing): View
    {
        $billing->load(['client', 'godownModel', 'items.item', 'notes' => fn ($query) => $query->orderByDesc('id')]);

        $preparedItems = $this->buildInvoiceItemSlabs($billing);
        $balanceQtyText = collect($preparedItems)
            ->map(fn (array $row) => strtoupper($row['item_name']).' - '.$this->formatQtyDisplay($row['closing_qty']))
            ->implode(' , ');
        $netAmountInWords = $this->convertNumberToWords((float) $billing->net_amt);
        $clientStateCode = $this->extractClientStateCode($billing);
        $qrCodeDataUri = $this->buildQrCodeDataUri($billing);

        $activeCreditTotal = (float) $billing->notes
            ->where('note_type', 'Credit Note')
            ->where('status', 'Active')
            ->sum('net_amt');
        $activeDebitTotal = (float) $billing->notes
            ->where('note_type', 'Debit Note')
            ->where('status', 'Active')
            ->sum('net_amt');
        $adjustedNetAmt = max(0.0, round((float) $billing->net_amt + $activeDebitTotal - $activeCreditTotal, 2));

        return view('admin.billing.show', compact(
            'billing',
            'preparedItems',
            'balanceQtyText',
            'netAmountInWords',
            'clientStateCode',
            'qrCodeDataUri',
            'activeCreditTotal',
            'activeDebitTotal',
            'adjustedNetAmt'
        ));
    }

    /**
     * Remove the specified billing invoice from storage.
     */
    public function destroy(BillingInvoice $billing): RedirectResponse
    {
        $billNo = $billing->bill_no;
        $billing->delete();

        return redirect()->route('admin.billing.index')
            ->with('success', "Billing Invoice {$billNo} deleted successfully.");
    }

    /**
     * Cancel the bill (reversible).
     */
    public function cancel(Request $request, BillingInvoice $billing): RedirectResponse
    {
        $billing->update(['status' => 'Cancelled']);

        return redirect()->back()->with('success', "Bill #{$billing->bill_no} has been cancelled (Amounts retained).");
    }

    /**
     * Cancel and zero bill (permanent).
     */
    public function cancelZero(Request $request, BillingInvoice $billing): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $billing->update([
                'status' => 'Cancelled & Zero',
                'hire_charges_before_discount' => 0,
                'discount_amt' => 0,
                'total_hire_amt' => 0,
                'breakage_charges' => 0,
                'loss_charges' => 0,
                'repair_charges' => 0,
                'cartage' => 0,
                'loading' => 0,
                'unloading' => 0,
                'laffa' => 0,
                'miscellaneous' => 0,
                'green_tax' => 0,
                'dismantling_charges' => 0,
                'painting_charges' => 0,
                'taxable_amt' => 0,
                'tcs_amt' => 0,
                'cgst_amt' => 0,
                'sgst_amt' => 0,
                'igst_amt' => 0,
                'round_off_amt' => 0,
                'net_amt' => 0,
            ]);

            $billing->items()->update([
                'days' => 0,
                'days_qty' => 0,
                'amt' => 0,
                'dis_amt' => 0,
                'amt_after_dis' => 0,
                'total_amt' => 0,
            ]);

            DB::commit();

            return redirect()->back()->with('success', "Bill #{$billing->bill_no} has been cancelled & zeroed permanently.");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Error zeroing bill: '.$e->getMessage());
        }
    }

    /**
     * Mark bill to un-cancel.
     */
    public function uncancel(Request $request, BillingInvoice $billing): RedirectResponse
    {
        if ($billing->status === 'Cancelled & Zero') {
            return redirect()->back()->with('error', 'Zeroed bills cannot be un-cancelled as their amounts were permanently cleared.');
        }

        $billing->update(['status' => 'Active']);

        return redirect()->back()->with('success', "Bill #{$billing->bill_no} has been un-cancelled and is now Active.");
    }

    /**
     * Generate E-Invoice style PDF invoice for download or viewing.
     */
    public function pdf(BillingInvoice $billing, Request $request): Response
    {
        $billing->load(['client', 'godownModel', 'items.item']);

        $totalQty = (float) $billing->items->sum('quantity');
        $totalQtyInWords = $this->convertNumberToWords($totalQty);
        $netAmountInWords = $this->convertNumberToWords((float) $billing->net_amt);

        $clientStateCode = $this->extractClientStateCode($billing);
        $qrCodeDataUri = $this->buildQrCodeDataUri($billing);

        // Build per-item period slabs & closing balances
        $preparedItems = $this->buildInvoiceItemSlabs($billing);
        $balanceQtyText = collect($preparedItems)
            ->map(fn (array $row) => strtoupper($row['item_name']).' - '.$this->formatQtyDisplay($row['closing_qty']))
            ->implode(' , ');

        // Calculate footer weight in visual line-units
        $balanceLines = max(1, (int) ceil(strlen($balanceQtyText) / 88));
        $extraChargeRows = $this->countExtraChargeRows($billing);
        $hasExtraBannerRow = $extraChargeRows > 0 && collect([
            'discount_amt', 'breakage_charges', 'loss_charges', 'repair_charges',
            'cartage', 'loading', 'unloading', 'laffa', 'miscellaneous',
            'green_tax', 'dismantling_charges', 'painting_charges',
        ])->contains(fn (string $f) => (float) ($billing->{$f} ?? 0) > 0);
        $footerUnits = 16.5 + $balanceLines + ($extraChargeRows * 1.1) + ($hasExtraBannerRow ? 1.1 : 0.0);

        // Paginate items into A4 pages matching E-Invoice layout
        $pages = $this->paginateInvoiceItems($preparedItems, $footerUnits);

        $pdf = Pdf::loadView('admin.pdf.billing-invoice', compact(
            'billing',
            'totalQty',
            'totalQtyInWords',
            'netAmountInWords',
            'clientStateCode',
            'qrCodeDataUri',
            'preparedItems',
            'balanceQtyText',
            'pages'
        ))->setPaper('a4', 'portrait');

        $fileName = "Billing-Invoice-{$billing->bill_no}.pdf";

        if ($request->has('stream')) {
            return $pdf->stream($fileName);
        }

        return $pdf->download($fileName);
    }

    /**
     * Build date-wise slab breakdowns for each invoice line item.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function buildInvoiceItemSlabs(BillingInvoice $billing): array
    {
        $rows = [];

        foreach ($billing->items as $item) {
            $from = Carbon::parse($item->from_date ?? $billing->from_date)->startOfDay();
            $to = Carbon::parse($item->to_date ?? $billing->to_date)->startOfDay();
            $defaultDays = max(1, (int) $from->diffInDays($to) + 1);
            $sacNo = '997313';

            $slabs = null;
            $closingQty = (float) $item->quantity;

            // Attempt ledger-based slab split if mid-period issues/receives match saved days_qty
            if ($item->item_id && $billing->client_id) {
                $ledger = $this->computeLedgerSlabs($billing->client_id, (int) $item->item_id, $from, $to);
                if ($ledger !== null && count($ledger['slabs']) > 1 && abs($ledger['total_days_qty'] - (float) $item->days_qty) < 0.5) {
                    $slabs = $ledger['slabs'];
                    $closingQty = $ledger['closing_qty'];
                }
            }

            if ($slabs === null) {
                $qty = (float) $item->quantity;
                $days = (int) ($item->days ?: $defaultDays);
                $daysQty = (float) $item->days_qty;
                if ($daysQty == 0.0 && $qty != 0.0) {
                    $daysQty = $qty * $days;
                }

                $slabs = [[
                    'label' => $this->formatQtyDisplay($qty),
                    'period' => $from->format('d M').' - '.$to->format('d M'),
                    'days' => $days,
                    'number' => $daysQty,
                ]];
            }

            $totalNumber = (float) $item->days_qty ?: collect($slabs)->sum('number');
            $rate = (float) $item->rate;
            $amount = (float) $item->total_amt;

            // Visual line units: 1 header + N slabs + 1.6 summary row + 0.6 spacing
            $units = 3.2 + count($slabs);

            $rows[] = [
                'item_name' => $item->item_name,
                'item_code' => $item->item_code,
                'sac_no' => $sacNo,
                'slabs' => $slabs,
                'total_number' => $totalNumber,
                'rate' => $rate,
                'amount' => $amount,
                'closing_qty' => $closingQty,
                'units' => $units,
            ];
        }

        return $rows;
    }

    /**
     * Extract 2-digit GST state code from client GSTIN.
     */
    protected function extractClientStateCode(BillingInvoice $billing): string
    {
        $clientGst = trim((string) ($billing->client->gst_number ?? ''));

        return preg_match('/^(\d{2})/', $clientGst, $matches) ? $matches[1] : '24';
    }

    /**
     * Build E-Invoice QR Code PNG data URI for display in voucher & PDF.
     */
    protected function buildQrCodeDataUri(BillingInvoice $billing): string
    {
        $clientGst = trim((string) ($billing->client->gst_number ?? ''));
        $qrPayload = implode('|', [
            '24ABAPG9040R1ZG',
            $clientGst ?: 'URP',
            $billing->bill_no,
            Carbon::parse($billing->date)->format('d-m-Y'),
            number_format((float) $billing->net_amt, 2, '.', ''),
            $billing->items->count(),
            $billing->irn ?: 'NA',
            $billing->ack_no ?: 'NA',
            $billing->ack_date ? Carbon::parse($billing->ack_date)->format('d-m-Y') : 'NA',
        ]);

        return (new QrCodeGenerator)->toDataUri($qrPayload, 3, 2);
    }

    /**
     * Compute mid-period date-wise slabs from client_issues and client_receives.
     *
     * @return array{slabs: array<int, array<string, mixed>>, total_days_qty: float, closing_qty: float}|null
     */
    protected function computeLedgerSlabs(int $clientId, int $itemId, Carbon $from, Carbon $to, bool $includeSingleOpening = false): ?array
    {
        $fromStr = $from->toDateString();
        $toStr = $to->toDateString();

        $issuesBefore = (float) DB::table('client_issue_items')
            ->join('client_issues', 'client_issue_items.client_issue_id', '=', 'client_issues.id')
            ->where('client_issues.client_id', $clientId)
            ->where('client_issue_items.item_id', $itemId)
            ->where('client_issues.status', '!=', 'Cancelled')
            ->where('client_issues.date', '<=', $fromStr)
            ->sum('client_issue_items.quantity');

        $receivesBefore = (float) DB::table('client_receive_items')
            ->join('client_receives', 'client_receive_items.client_receive_id', '=', 'client_receives.id')
            ->where('client_receives.client_id', $clientId)
            ->where('client_receive_items.item_id', $itemId)
            ->where('client_receives.status', '!=', 'Cancelled')
            ->where('client_receives.date', '<=', $fromStr)
            ->sum('client_receive_items.quantity');

        $openingQty = $issuesBefore - $receivesBefore;

        $midIssues = DB::table('client_issue_items')
            ->join('client_issues', 'client_issue_items.client_issue_id', '=', 'client_issues.id')
            ->where('client_issues.client_id', $clientId)
            ->where('client_issue_items.item_id', $itemId)
            ->where('client_issues.status', '!=', 'Cancelled')
            ->where('client_issues.date', '>', $fromStr)
            ->where('client_issues.date', '<=', $toStr)
            ->select('client_issues.date', DB::raw('SUM(client_issue_items.quantity) as delta'))
            ->groupBy('client_issues.date')
            ->get();

        $midReceives = DB::table('client_receive_items')
            ->join('client_receives', 'client_receive_items.client_receive_id', '=', 'client_receives.id')
            ->where('client_receives.client_id', $clientId)
            ->where('client_receive_items.item_id', $itemId)
            ->where('client_receives.status', '!=', 'Cancelled')
            ->where('client_receives.date', '>', $fromStr)
            ->where('client_receives.date', '<=', $toStr)
            ->select('client_receives.date', DB::raw('SUM(client_receive_items.quantity) as delta'))
            ->groupBy('client_receives.date')
            ->get();

        $eventsByDate = [];
        foreach ($midIssues as $row) {
            $d = Carbon::parse($row->date)->toDateString();
            $eventsByDate[$d] = ($eventsByDate[$d] ?? 0.0) + (float) $row->delta;
        }
        foreach ($midReceives as $row) {
            $d = Carbon::parse($row->date)->toDateString();
            $eventsByDate[$d] = ($eventsByDate[$d] ?? 0.0) - (float) $row->delta;
        }

        if (empty($eventsByDate)) {
            if (! $includeSingleOpening) {
                return null;
            }
            $totalDays = max(1, (int) $from->diffInDays($to) + 1);

            return [
                'slabs' => [[
                    'label' => $this->formatQtyDisplay($openingQty),
                    'period' => $from->format('d M').' - '.$to->format('d M'),
                    'days' => $totalDays,
                    'number' => $openingQty * $totalDays,
                ]],
                'total_days_qty' => $openingQty * $totalDays,
                'closing_qty' => $openingQty,
            ];
        }

        ksort($eventsByDate);

        $slabs = [];
        $currentQty = $openingQty;
        $cursor = $from->copy();
        $isFirst = true;
        $prevLabel = $this->formatQtyDisplay($currentQty);
        $totalDaysQty = 0.0;

        foreach ($eventsByDate as $dateStr => $delta) {
            if ($delta == 0.0) {
                continue;
            }
            $eventDate = Carbon::parse($dateStr)->startOfDay();
            $prevEnd = $eventDate->copy()->subDay();

            if ($prevEnd->gte($cursor)) {
                $days = (int) $cursor->diffInDays($prevEnd) + 1;
                $num = $currentQty * $days;
                $totalDaysQty += $num;
                $slabs[] = [
                    'label' => $isFirst ? $this->formatQtyDisplay($currentQty) : $prevLabel,
                    'period' => $cursor->format('d M').' - '.$prevEnd->format('d M'),
                    'days' => $days,
                    'number' => $num,
                ];
                $isFirst = false;
            }

            $oldQty = $currentQty;
            $currentQty = $oldQty + $delta;
            $sign = $delta >= 0 ? '+' : '-';
            $prevLabel = $this->formatQtyDisplay($currentQty).'('.$this->formatQtyDisplay($oldQty)." {$sign} ".$this->formatQtyDisplay(abs($delta)).')';
            $cursor = $eventDate->copy();
        }

        if ($to->gte($cursor)) {
            $days = (int) $cursor->diffInDays($to) + 1;
            $num = $currentQty * $days;
            $totalDaysQty += $num;
            $slabs[] = [
                'label' => $isFirst ? $this->formatQtyDisplay($currentQty) : $prevLabel,
                'period' => $cursor->format('d M').' - '.$to->format('d M'),
                'days' => $days,
                'number' => $num,
            ];
        }

        return [
            'slabs' => $slabs,
            'total_days_qty' => $totalDaysQty,
            'closing_qty' => $currentQty,
        ];
    }

    /**
     * Split prepared invoice items across A4 pages with proper room for headers and footer.
     *
     * @param  array<int, array<string, mixed>>  $preparedItems
     * @return array<int, array{items: array<int, array<string, mixed>>, show_footer: bool}>
     */
    protected function paginateInvoiceItems(array $preparedItems, float $footerUnits): array
    {
        if (empty($preparedItems)) {
            return [[
                'items' => [],
                'show_footer' => true,
            ]];
        }

        $page1Cap = 31.5;
        $nextPageCap = 48.0;

        $pages = [];
        $currentItems = [];
        $currentUnits = 0.0;
        $pageIndex = 0;

        foreach ($preparedItems as $item) {
            $cap = $pageIndex === 0 ? $page1Cap : $nextPageCap;

            if (! empty($currentItems) && ($currentUnits + $item['units']) > $cap) {
                $pages[] = [
                    'items' => $currentItems,
                    'show_footer' => false,
                ];
                $pageIndex++;
                $currentItems = [$item];
                $currentUnits = $item['units'];
            } else {
                $currentItems[] = $item;
                $currentUnits += $item['units'];
            }
        }

        $pages[] = [
            'items' => $currentItems,
            'show_footer' => false,
        ];

        // Ensure footer fits on the last page; move only trailing item(s) if needed
        // so the previous page stays full instead of draining down to 1 item.
        $lastIdx = count($pages) - 1;
        $lastCap = $lastIdx === 0 ? $page1Cap : $nextPageCap;
        $lastUnits = collect($pages[$lastIdx]['items'])->sum('units');

        if (($lastUnits + $footerUnits) > $lastCap) {
            $movedItems = [];

            if (count($pages[$lastIdx]['items']) > 1) {
                $popped = array_pop($pages[$lastIdx]['items']);
                if (($popped['units'] + $footerUnits) <= $nextPageCap) {
                    $movedItems[] = $popped;
                } else {
                    $pages[$lastIdx]['items'][] = $popped;
                }
            }

            if (! empty($movedItems)) {
                $pages[] = [
                    'items' => $movedItems,
                    'show_footer' => true,
                ];
            } else {
                // Footer overflows with even a single item -> place footer on a clean final page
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

    /**
     * Count non-zero extra charge / discount rows to size the summary block accurately.
     */
    protected function countExtraChargeRows(BillingInvoice $billing): int
    {
        $fields = [
            'discount_amt',
            'breakage_charges',
            'loss_charges',
            'repair_charges',
            'cartage',
            'loading',
            'unloading',
            'laffa',
            'miscellaneous',
            'green_tax',
            'dismantling_charges',
            'painting_charges',
            'tcs_amt',
            'round_off_amt',
        ];

        $count = 0;
        foreach ($fields as $field) {
            if ((float) ($billing->{$field} ?? 0) != 0.0) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Format quantities cleanly without trailing decimals when whole.
     */
    protected function formatQtyDisplay(float $qty): string
    {
        if (abs($qty - round($qty)) < 0.001) {
            return (string) (int) round($qty);
        }

        return rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.');
    }

    /**
     * Convert numeric amount or quantity to Indian English words (Lakh / Crore).
     */
    protected function convertNumberToWords(float|int $number): string
    {
        $num = (int) round(abs($number));
        if ($num === 0) {
            return 'Zero Only';
        }

        $result = $this->spellIndianInteger($num);
        if ($number < 0) {
            $result = 'Minus '.$result;
        }

        return $result.' Only';
    }

    /**
     * Spell a positive integer using Indian numbering scale (Crore, Lakh, Thousand, Hundred).
     */
    protected function spellIndianInteger(int $num): string
    {
        $ones = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
            'Seventeen', 'Eighteen', 'Nineteen',
        ];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $twoDigits = function (int $n) use ($ones, $tens): string {
            if ($n < 20) {
                return $ones[$n];
            }

            return trim($tens[intdiv($n, 10)].' '.$ones[$n % 10]);
        };

        $parts = [];
        $crore = intdiv($num, 10000000);
        $num %= 10000000;
        $lakh = intdiv($num, 100000);
        $num %= 100000;
        $thousand = intdiv($num, 1000);
        $num %= 1000;
        $hundred = intdiv($num, 100);
        $remainder = $num % 100;

        if ($crore > 0) {
            $parts[] = ($crore >= 100 ? $this->spellIndianInteger($crore) : $twoDigits($crore)).' Crore';
        }
        if ($lakh > 0) {
            $parts[] = $twoDigits($lakh).' Lakh';
        }
        if ($thousand > 0) {
            $parts[] = $twoDigits($thousand).' Thousand';
        }
        if ($hundred > 0) {
            $parts[] = $ones[$hundred].' Hundred';
        }
        if ($remainder > 0) {
            $parts[] = $twoDigits($remainder);
        }

        return trim(preg_replace('/\s+/', ' ', implode(' ', $parts)));
    }

    /**
     * AJAX endpoint to calculate and fetch client's rental items for billing period.
     */
    public function generateBillData(Request $request): JsonResponse
    {
        $clientId = $request->input('client_id');
        $fromDateStr = $request->input('from_date');
        $toDateStr = $request->input('to_date');

        if (! $clientId || ! $fromDateStr || ! $toDateStr) {
            return response()->json([
                'success' => false,
                'message' => 'Client ID, From Date and To Date are required.',
            ], 422);
        }

        $fromDate = Carbon::parse($fromDateStr)->startOfDay();
        $toDate = Carbon::parse($toDateStr)->startOfDay();
        $days = max(1, (int) $fromDate->diffInDays($toDate) + 1);

        // Collect all items transacted with this client on or before toDate
        $issuedMeta = DB::table('client_issue_items')
            ->join('client_issues', 'client_issue_items.client_issue_id', '=', 'client_issues.id')
            ->where('client_issues.client_id', $clientId)
            ->where('client_issues.status', '!=', 'Cancelled')
            ->where('client_issues.date', '<=', $toDateStr)
            ->select(
                'client_issue_items.item_id',
                'client_issue_items.item_code',
                'client_issue_items.item_name',
                DB::raw('AVG(client_issue_items.rate) as avg_rate')
            )
            ->groupBy('client_issue_items.item_id', 'client_issue_items.item_code', 'client_issue_items.item_name')
            ->get()
            ->keyBy('item_id');

        $receivedMeta = DB::table('client_receive_items')
            ->join('client_receives', 'client_receive_items.client_receive_id', '=', 'client_receives.id')
            ->where('client_receives.client_id', $clientId)
            ->where('client_receives.status', '!=', 'Cancelled')
            ->where('client_receives.date', '<=', $toDateStr)
            ->select(
                'client_receive_items.item_id',
                'client_receive_items.item_code',
                'client_receive_items.item_name',
                DB::raw('AVG(client_receive_items.rate) as avg_rate')
            )
            ->groupBy('client_receive_items.item_id', 'client_receive_items.item_code', 'client_receive_items.item_name')
            ->get()
            ->keyBy('item_id');

        $itemIds = $issuedMeta->keys()->merge($receivedMeta->keys())->unique()->filter();
        $itemsMap = Item::whereIn('id', $itemIds)->get()->keyBy('id');

        $lineItems = [];
        $balanceParts = [];

        foreach ($itemIds as $itemId) {
            $ledger = $this->computeLedgerSlabs((int) $clientId, (int) $itemId, $fromDate, $toDate, true);
            if ($ledger === null) {
                continue;
            }

            $closingQty = (float) $ledger['closing_qty'];
            $daysQty = round((float) $ledger['total_days_qty'], 2);

            // Include if there was any active hire quantity or non-zero closing balance
            if ($closingQty == 0.0 && $daysQty == 0.0) {
                continue;
            }

            $meta = $issuedMeta->get($itemId) ?? $receivedMeta->get($itemId);
            $item = $itemsMap->get($itemId);
            $rate = (float) ($meta?->avg_rate ?? 0) > 0
                ? (float) $meta->avg_rate
                : (float) ($item?->unit_price ?? 0);

            $amt = round($daysQty * $rate, 2);
            $itemName = $item?->name ?? ($meta?->item_name ?? 'Item');
            $itemCode = $item?->item_code ?? ($meta?->item_code ?? '');

            $balanceParts[] = strtoupper($itemName).' - '.$this->formatQtyDisplay($closingQty);

            $lineItems[] = [
                'item_id' => (int) $itemId,
                'item_code' => $itemCode,
                'item_name' => $itemName,
                'item_group' => $item?->category ?? 'SHUTTERING',
                'sac_no' => '997313',
                'from_date' => $fromDateStr,
                'to_date' => $toDateStr,
                'quantity' => $closingQty,
                'days' => $days,
                'days_qty' => $daysQty,
                'slabs' => $ledger['slabs'],
                'rate' => $rate,
                'amt' => $amt,
                'dis_percent' => 0,
                'dis_amt' => 0,
                'amt_after_dis' => $amt,
                'total_amt' => $amt,
            ];
        }

        // Also fetch any breakage or repair charges from client_receives during this period
        $charges = DB::table('client_receives')
            ->where('client_id', $clientId)
            ->whereBetween('date', [$fromDateStr, $toDateStr])
            ->select(
                DB::raw('SUM(total_breakage_amt) as total_breakage'),
                DB::raw('SUM(total_repair_amt) as total_repair'),
                DB::raw('SUM(cartage) as total_cartage'),
                DB::raw('SUM(loading) as total_loading'),
                DB::raw('SUM(unloading) as total_unloading'),
                DB::raw('SUM(laffa_charges) as total_laffa'),
                DB::raw('SUM(misc_charges) as total_misc'),
                DB::raw('SUM(green_tax) as total_green_tax'),
                DB::raw('SUM(dismantling_charges) as total_dismantling'),
                DB::raw('SUM(painting_charges) as total_painting')
            )
            ->first();

        $latestWorkOrder = WorkOrder::where('client_id', $clientId)
            ->where('status', 'Active')
            ->orderBy('id', 'desc')
            ->first() ?? WorkOrder::where('client_id', $clientId)->orderBy('id', 'desc')->first();

        return response()->json([
            'success' => true,
            'items' => $lineItems,
            'days' => $days,
            'balance_qty_text' => implode(' , ', $balanceParts),
            'work_order_no' => $latestWorkOrder?->work_order_no ?? '',
            'suggested_charges' => [
                'breakage' => (float) ($charges?->total_breakage ?? 0),
                'repair' => (float) ($charges?->total_repair ?? 0),
                'cartage' => (float) ($charges?->total_cartage ?? 0),
                'loading' => (float) ($charges?->total_loading ?? 0),
                'unloading' => (float) ($charges?->total_unloading ?? 0),
                'laffa' => (float) ($charges?->total_laffa ?? 0),
                'miscellaneous' => (float) ($charges?->total_misc ?? 0),
                'green_tax' => (float) ($charges?->total_green_tax ?? 0),
                'dismantling' => (float) ($charges?->total_dismantling ?? 0),
                'painting' => (float) ($charges?->total_painting ?? 0),
            ],
        ]);
    }

    /**
     * Fetch all non-cancelled receive vouchers for a client to support receive-based billing.
     */
    public function clientReceives(clients $client): JsonResponse
    {
        $receives = ClientReceive::with('items')
            ->where('client_id', $client->id)
            ->where('status', '!=', 'Cancelled')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get()
            ->map(function (ClientReceive $receive): array {
                return [
                    'id' => $receive->id,
                    'receive_no' => $receive->receive_no,
                    'date' => $receive->date?->format('d-M-Y') ?? '—',
                    'raw_date' => $receive->date?->format('Y-m-d') ?? '',
                    'against_challan_no' => $receive->against_challan_no,
                    'work_order_no' => $receive->work_order_no,
                    'godown' => $receive->godown,
                    'vehicle_number' => $receive->vehicle_number,
                    'total_quantity' => (float) $receive->total_quantity,
                    'total_rejected_qty' => (float) $receive->total_rejected_qty,
                    'total_breakage_amt' => (float) $receive->total_breakage_amt,
                    'total_repair_amt' => (float) $receive->total_repair_amt,
                    'status' => $receive->status,
                    'show_url' => route('admin.receive-from-client.show', $receive),
                    'items' => $receive->items->map(fn ($it): array => [
                        'item_id' => $it->item_id,
                        'item_code' => $it->item_code,
                        'item_name' => $it->item_name,
                        'quantity' => (float) $it->quantity,
                        'rate' => (float) ($it->rate ?? 0),
                    ])->values()->all(),
                ];
            })
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'client' => [
                'id' => $client->id,
                'name' => $client->name,
            ],
            'receives' => $receives,
        ]);
    }

    /**
     * Generate days-wise billing line items and charges from a specific Receive From Client voucher.
     */
    public function generateFromReceive(ClientReceive $receive, Request $request): JsonResponse
    {
        $receive->load(['client', 'items.item']);

        $receiveDate = $receive->date
            ? Carbon::parse($receive->date)->startOfDay()
            : Carbon::now()->startOfDay();

        $linkedIssue = null;
        if (! empty($receive->against_challan_no)) {
            $linkedIssue = ClientIssue::with('items')
                ->where('client_id', $receive->client_id)
                ->where('status', '!=', 'Cancelled')
                ->whereRaw('LOWER(TRIM(issue_no)) = ?', [strtolower(trim((string) $receive->against_challan_no))])
                ->first();
        }

        // Preload client's non-cancelled issues up to receive date for fallback issue date & rate lookup
        $clientIssues = ClientIssue::with('items')
            ->where('client_id', $receive->client_id)
            ->where('status', '!=', 'Cancelled')
            ->where('date', '<=', $receiveDate->toDateString())
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $workOrderNo = $receive->work_order_no ?: ($linkedIssue?->work_order_no ?? '');
        $woRatesByItem = [];
        if ($workOrderNo !== '') {
            $wo = WorkOrder::with('items')
                ->where('client_id', $receive->client_id)
                ->where('work_order_no', $workOrderNo)
                ->first();
            if ($wo) {
                foreach ($wo->items as $woItem) {
                    $woRatesByItem[$woItem->item_id] = (float) ($woItem->hire_rate ?? 0);
                }
            }
        }

        $customFromStr = $request->boolean('use_custom_dates') ? $request->input('from_date') : null;
        $customToStr = $request->boolean('use_custom_dates') ? $request->input('to_date') : null;

        $lineItems = [];
        $balanceParts = [];
        $earliestFromDate = null;
        $latestToDate = $customToStr ? Carbon::parse($customToStr)->startOfDay() : $receiveDate->copy();

        foreach ($receive->items as $recItem) {
            $qty = (float) $recItem->quantity;
            if ($qty <= 0) {
                continue;
            }

            $itemId = (int) $recItem->item_id;
            $itemModel = $recItem->item;

            // Determine Issue Date (From Date) for this returned item
            $itemFromDate = null;
            $issueRate = 0.0;

            if ($customFromStr) {
                $itemFromDate = Carbon::parse($customFromStr)->startOfDay();
            }

            if ($linkedIssue) {
                $matchedLinkedItem = $linkedIssue->items->firstWhere('item_id', $itemId);
                if ($matchedLinkedItem) {
                    if ($itemFromDate === null && $linkedIssue->date) {
                        $itemFromDate = Carbon::parse($linkedIssue->date)->startOfDay();
                    }
                    if ((float) ($matchedLinkedItem->rate ?? 0) > 0) {
                        $issueRate = (float) $matchedLinkedItem->rate;
                    }
                }
            }

            // Fallback to earliest issue for this client & item if no linked issue match
            if ($itemFromDate === null || $issueRate <= 0) {
                foreach ($clientIssues as $ci) {
                    $matchedCiItem = $ci->items->firstWhere('item_id', $itemId);
                    if ($matchedCiItem) {
                        if ($itemFromDate === null && $ci->date) {
                            $itemFromDate = Carbon::parse($ci->date)->startOfDay();
                        }
                        if ($issueRate <= 0 && (float) ($matchedCiItem->rate ?? 0) > 0) {
                            $issueRate = (float) $matchedCiItem->rate;
                        }
                    }
                }
            }

            if ($itemFromDate === null) {
                $itemFromDate = $receiveDate->copy();
            }

            $itemToDate = $latestToDate->copy();
            if ($itemFromDate->gt($itemToDate)) {
                $itemFromDate = $itemToDate->copy();
            }

            if ($earliestFromDate === null || $itemFromDate->lt($earliestFromDate)) {
                $earliestFromDate = $itemFromDate->copy();
            }

            $days = max(1, (int) $itemFromDate->diffInDays($itemToDate) + 1);
            $daysQty = round($qty * $days, 2);

            $rate = match (true) {
                $issueRate > 0 => $issueRate,
                (float) ($recItem->rate ?? 0) > 0 => (float) $recItem->rate,
                ($woRatesByItem[$itemId] ?? 0) > 0 => (float) $woRatesByItem[$itemId],
                default => (float) ($itemModel?->unit_price ?? 0),
            };

            $amt = round($daysQty * $rate, 2);
            $itemName = $itemModel?->name ?? ($recItem->item_name ?: 'Item');
            $itemCode = $itemModel?->item_code ?? ($recItem->item_code ?: '');

            $balanceParts[] = strtoupper($itemName).' - '.$this->formatQtyDisplay($qty);

            $lineItems[] = [
                'item_id' => $itemId,
                'item_code' => $itemCode,
                'item_name' => $itemName,
                'item_group' => $itemModel?->category ?? 'SHUTTERING',
                'sac_no' => '997313',
                'from_date' => $itemFromDate->toDateString(),
                'to_date' => $itemToDate->toDateString(),
                'quantity' => $qty,
                'days' => $days,
                'days_qty' => $daysQty,
                'slabs' => [[
                    'label' => $this->formatQtyDisplay($qty),
                    'period' => $itemFromDate->format('d M').' - '.$itemToDate->format('d M'),
                    'days' => $days,
                    'number' => $daysQty,
                ]],
                'rate' => $rate,
                'amt' => $amt,
                'dis_percent' => 0,
                'dis_amt' => 0,
                'amt_after_dis' => $amt,
                'total_amt' => $amt,
            ];
        }

        $overallFromDate = ($earliestFromDate ?? $receiveDate)->toDateString();
        $overallToDate = $latestToDate->toDateString();
        $overallDays = max(1, (int) Carbon::parse($overallFromDate)->diffInDays(Carbon::parse($overallToDate)) + 1);

        $narration = "Hire & return charges against Receive Voucher #{$receive->receive_no}"
            .($receive->against_challan_no ? " (Issue Challan #{$receive->against_challan_no})" : '');

        return response()->json([
            'success' => true,
            'receive' => [
                'id' => $receive->id,
                'receive_no' => $receive->receive_no,
                'date' => $receiveDate->format('d-M-Y'),
                'against_challan_no' => $receive->against_challan_no,
                'work_order_no' => $workOrderNo,
                'billing_code' => $receive->billing_code,
                'godown' => $receive->godown,
                'site_address' => $receive->site_address ?: $receive->client?->site_address,
                'billing_address' => $receive->billing_address ?: $receive->client?->permanent_address,
            ],
            'from_date' => $overallFromDate,
            'to_date' => $overallToDate,
            'days' => $overallDays,
            'items' => $lineItems,
            'balance_qty_text' => implode(' , ', $balanceParts),
            'work_order_no' => $workOrderNo,
            'narration' => $narration,
            'suggested_charges' => [
                'breakage' => max((float) $receive->total_breakage_amt, (float) ($receive->breakage_charges ?? 0)),
                'repair' => max((float) $receive->total_repair_amt, (float) ($receive->repair_charges ?? 0)),
                'loss' => (float) ($receive->loss_charges ?? 0),
                'cartage' => (float) ($receive->cartage ?? 0),
                'loading' => (float) ($receive->loading ?? 0),
                'unloading' => (float) ($receive->unloading ?? 0),
                'laffa' => (float) ($receive->laffa_charges ?? 0),
                'miscellaneous' => (float) ($receive->misc_charges ?? 0),
                'green_tax' => (float) ($receive->green_tax ?? 0),
                'dismantling' => (float) ($receive->dismantling_charges ?? 0),
                'painting' => (float) ($receive->painting_charges ?? 0),
            ],
        ]);
    }
}
