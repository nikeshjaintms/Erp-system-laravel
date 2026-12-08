<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StoreBillingNoteRequest;
use App\Models\BillingInvoice;
use App\Models\BillingNote;
use App\Models\BillingNoteItem;
use App\Models\Item;
use App\Services\QrCodeGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BillingNoteController extends Controller
{
    /**
     * Display dedicated listing of Credit Notes.
     */
    public function creditIndex(Request $request): View|JsonResponse
    {
        return $this->index($request, 'Credit Note');
    }

    /**
     * Display dedicated listing of Debit Notes.
     */
    public function debitIndex(Request $request): View|JsonResponse
    {
        return $this->index($request, 'Debit Note');
    }

    /**
     * Display listing of credit notes and/or debit notes.
     */
    public function index(Request $request, ?string $lockedNoteType = null): View|JsonResponse
    {
        $lockedNoteType = in_array($lockedNoteType, ['Credit Note', 'Debit Note'], true) ? $lockedNoteType : null;

        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));
            $noteType = $lockedNoteType ?? trim((string) $request->input('note_type', ''));

            $query = BillingNote::with(['invoice', 'client']);
            $totalQuery = BillingNote::query();

            if ($lockedNoteType !== null) {
                $totalQuery->where('note_type', $lockedNoteType);
            }
            $totalRecords = $totalQuery->count();

            if ($noteType !== '' && in_array($noteType, ['Credit Note', 'Debit Note'], true)) {
                $query->where('note_type', $noteType);
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('note_no', 'like', "%{$search}%")
                        ->orWhere('note_type', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('invoice', function ($iq) use ($search) {
                            $iq->where('bill_no', 'like', "%{$search}%");
                        })
                        ->orWhereHas('client', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%");
                        });
                });
            }

            $filteredRecords = $query->count();

            $columns = [
                0 => 'id',
                1 => 'note_no',
                2 => 'note_type',
                3 => 'date',
                4 => 'billing_invoice_id',
                5 => 'client_id',
                6 => 'subtotal_amt',
                7 => 'net_amt',
                8 => 'status',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $notes = $query->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length)
                ->get();

            $data = [];
            foreach ($notes as $index => $note) {
                $srNo = $start + $index + 1;
                $showUrl = route('admin.billing-notes.show', $note);
                $pdfUrl = route('admin.billing-notes.pdf', $note);
                $destroyUrl = route('admin.billing-notes.destroy', $note);
                $invoiceUrl = $note->invoice ? route('admin.billing.show', $note->invoice) : '#';

                $typeBadge = $note->note_type === 'Credit Note'
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2"><i class="bi bi-dash-circle me-1"></i>Credit Note</span>'
                    : '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2"><i class="bi bi-plus-circle me-1"></i>Debit Note</span>';

                $statusBadge = $note->status === 'Active'
                    ? '<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2">Active</span>'
                    : '<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2">Cancelled</span>';

                $data[] = [
                    'sr_no' => $srNo,
                    'note_no' => '<a href="'.$showUrl.'" class="fw-bold font-monospace text-primary text-decoration-none">'.e($note->note_no).'</a><div class="small text-muted">'.e($note->reason ?: '—').'</div>',
                    'note_type' => $typeBadge,
                    'date' => Carbon::parse($note->date)->format('d-M-Y'),
                    'invoice' => '<a href="'.$invoiceUrl.'" class="font-monospace fw-semibold text-dark text-decoration-none">'.e($note->invoice?->bill_no ?? '—').'</a>',
                    'client' => '<div class="fw-semibold text-dark">'.e($note->client?->name ?? 'N/A').'</div><div class="small text-muted text-truncate" style="max-width: 180px;">'.e($note->godown).'</div>',
                    'subtotal_amt' => '₹'.number_format((float) $note->subtotal_amt, 2),
                    'net_amt' => '<span class="fw-bold font-monospace '.($note->note_type === 'Credit Note' ? 'text-success' : 'text-danger').'">'.($note->note_type === 'Credit Note' ? '-' : '+').'₹'.number_format((float) $note->net_amt, 2).'</span>',
                    'status' => $statusBadge,
                    'actions' => '
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <a href="'.$showUrl.'" class="action-icon text-primary hover-primary" title="View Note" data-bs-toggle="tooltip"><i class="bi bi-eye"></i></a>
                            <a href="'.$pdfUrl.'" class="action-icon text-danger hover-danger" title="Download PDF" data-bs-toggle="tooltip"><i class="bi bi-file-earmark-pdf"></i></a>
                            <button type="button" class="action-icon border-0 bg-transparent p-0 text-danger hover-danger" title="Delete Note" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-action="'.$destroyUrl.'" data-name="'.e($note->note_type.' #'.$note->note_no).'" data-type="'.e($note->note_type).'"><i class="bi bi-trash"></i></button>
                        </div>',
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
            'credit_count' => BillingNote::where('note_type', 'Credit Note')->where('status', 'Active')->count(),
            'credit_total' => BillingNote::where('note_type', 'Credit Note')->where('status', 'Active')->sum('net_amt'),
            'debit_count' => BillingNote::where('note_type', 'Debit Note')->where('status', 'Active')->count(),
            'debit_total' => BillingNote::where('note_type', 'Debit Note')->where('status', 'Active')->sum('net_amt'),
            'locked_active_count' => $lockedNoteType ? BillingNote::where('note_type', $lockedNoteType)->where('status', 'Active')->count() : 0,
            'locked_active_total' => $lockedNoteType ? BillingNote::where('note_type', $lockedNoteType)->where('status', 'Active')->sum('net_amt') : 0,
            'locked_cancelled_count' => $lockedNoteType ? BillingNote::where('note_type', $lockedNoteType)->where('status', 'Cancelled')->count() : 0,
            'locked_month_total' => $lockedNoteType
                ? BillingNote::where('note_type', $lockedNoteType)
                    ->where('status', 'Active')
                    ->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year)
                    ->sum('net_amt')
                : 0,
        ];

        return view('admin.billing-notes.index', compact('metrics', 'lockedNoteType'));
    }

    /**
     * Show form to create a new Credit Note.
     */
    public function createCredit(Request $request): View
    {
        return $this->create($request, 'Credit Note');
    }

    /**
     * Show form to create a new Debit Note.
     */
    public function createDebit(Request $request): View
    {
        return $this->create($request, 'Debit Note');
    }

    /**
     * Show form to create a new Credit Note or Debit Note against an invoice.
     */
    public function create(Request $request, ?string $lockedNoteType = null): View
    {
        $lockedNoteType = in_array($lockedNoteType, ['Credit Note', 'Debit Note'], true) ? $lockedNoteType : null;
        $nextCreditNo = $this->generateNextNoteNo('Credit Note');
        $nextDebitNo = $this->generateNextNoteNo('Debit Note');

        $selectedType = $lockedNoteType
            ?? (in_array($request->query('type'), ['Credit Note', 'Debit Note'], true)
                ? (string) $request->query('type')
                : 'Credit Note');

        $invoicesList = BillingInvoice::with('client')
            ->where('status', 'Active')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $itemsList = Item::where('is_active', true)->orderBy('name')->get();
        $selectedInvoiceId = $request->integer('invoice_id') ?: null;

        return view('admin.billing-notes.create', compact(
            'nextCreditNo',
            'nextDebitNo',
            'selectedType',
            'lockedNoteType',
            'invoicesList',
            'itemsList',
            'selectedInvoiceId'
        ));
    }

    /**
     * Fetch parent invoice details and line items for auto-filling a Credit/Debit Note.
     */
    public function invoiceDetails(BillingInvoice $billing): JsonResponse
    {
        $billing->load(['client', 'items']);

        $activeCredits = (float) $billing->notes()
            ->where('note_type', 'Credit Note')
            ->where('status', 'Active')
            ->sum('net_amt');

        $activeDebits = (float) $billing->notes()
            ->where('note_type', 'Debit Note')
            ->where('status', 'Active')
            ->sum('net_amt');

        $remainingCreditable = max(0.0, round((float) $billing->net_amt + $activeDebits - $activeCredits, 2));

        return response()->json([
            'success' => true,
            'invoice' => [
                'id' => $billing->id,
                'bill_no' => $billing->bill_no,
                'date' => $billing->date?->format('d-M-Y') ?? '—',
                'from_date' => $billing->from_date?->format('d-M-Y') ?? '—',
                'to_date' => $billing->to_date?->format('d-M-Y') ?? '—',
                'status' => $billing->status,
                'client_id' => $billing->client_id,
                'client_name' => $billing->client?->name ?? 'N/A',
                'godown' => $billing->godown,
                'site_address' => $billing->site_address ?: $billing->client?->site_address,
                'billing_address' => $billing->billing_address ?: $billing->client?->permanent_address,
                'tax_category' => $billing->tax_category ?: 'GST 18%',
                'cgst_enabled' => (bool) $billing->cgst_enabled,
                'cgst_percent' => (float) $billing->cgst_percent,
                'sgst_enabled' => (bool) $billing->sgst_enabled,
                'sgst_percent' => (float) $billing->sgst_percent,
                'igst_enabled' => (bool) $billing->igst_enabled,
                'igst_percent' => (float) $billing->igst_percent,
                'net_amt' => (float) $billing->net_amt,
                'active_credit_total' => $activeCredits,
                'active_debit_total' => $activeDebits,
                'remaining_creditable_amt' => $remainingCreditable,
                'items' => $billing->items->map(fn ($it): array => [
                    'item_id' => $it->item_id,
                    'item_code' => $it->item_code,
                    'item_name' => $it->item_name,
                    'sac_no' => '997313',
                    'quantity' => (float) $it->quantity,
                    'days' => max(1, (int) ($it->days ?: 1)),
                    'rate' => (float) $it->rate,
                    'amount' => (float) $it->total_amt,
                ])->values()->all(),
            ],
        ]);
    }

    /**
     * Store a newly created Credit Note or Debit Note against an invoice.
     */
    public function store(StoreBillingNoteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $invoice = BillingInvoice::with('client')->findOrFail($validated['billing_invoice_id']);
        if ($invoice->status !== 'Active') {
            return back()
                ->withInput()
                ->withErrors(['billing_invoice_id' => "Cannot create a {$validated['note_type']} against Invoice #{$invoice->bill_no} because its status is {$invoice->status}."]);
        }

        $subtotal = 0.0;
        $preparedItems = [];
        foreach ($validated['items'] as $row) {
            $qty = (float) $row['quantity'];
            $days = max(1, (int) ($row['days'] ?? 1));
            $rate = (float) $row['rate'];
            $lineAmount = round($qty * $days * $rate, 2);

            $subtotal += $lineAmount;
            $preparedItems[] = [
                'item_id' => $row['item_id'] ?? null,
                'item_code' => $row['item_code'],
                'item_name' => $row['item_name'],
                'sac_no' => $row['sac_no'] ?? '997313',
                'quantity' => $qty,
                'days' => $days,
                'rate' => $rate,
                'amount' => $lineAmount,
                'description' => $row['description'] ?? null,
            ];
        }

        $subtotal = round($subtotal, 2);
        $igstEnabled = (bool) ($validated['igst_enabled'] ?? false);
        $cgstEnabled = ! $igstEnabled && (bool) ($validated['cgst_enabled'] ?? false);
        $sgstEnabled = ! $igstEnabled && (bool) ($validated['sgst_enabled'] ?? false);

        $cgstPercent = $cgstEnabled ? (float) ($validated['cgst_percent'] ?? 0) : 0.0;
        $sgstPercent = $sgstEnabled ? (float) ($validated['sgst_percent'] ?? 0) : 0.0;
        $igstPercent = $igstEnabled ? (float) ($validated['igst_percent'] ?? 0) : 0.0;

        $cgstAmt = round($subtotal * ($cgstPercent / 100), 2);
        $sgstAmt = round($subtotal * ($sgstPercent / 100), 2);
        $igstAmt = round($subtotal * ($igstPercent / 100), 2);

        $unroundedNet = $subtotal + $cgstAmt + $sgstAmt + $igstAmt;
        $roundOffEnabled = (bool) ($validated['round_off_enabled'] ?? false);
        $netAmt = $roundOffEnabled ? (float) round($unroundedNet) : round($unroundedNet, 2);
        $roundOffAmt = $roundOffEnabled ? round($netAmt - $unroundedNet, 2) : 0.0;

        if ($validated['note_type'] === 'Credit Note') {
            $activeCredits = (float) $invoice->notes()
                ->where('note_type', 'Credit Note')
                ->where('status', 'Active')
                ->sum('net_amt');
            $activeDebits = (float) $invoice->notes()
                ->where('note_type', 'Debit Note')
                ->where('status', 'Active')
                ->sum('net_amt');
            $remainingCreditable = max(0.0, round((float) $invoice->net_amt + $activeDebits - $activeCredits, 2));

            if ($netAmt > ($remainingCreditable + 0.01)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'net_amt' => 'Credit Note net amount (₹'.number_format($netAmt, 2).') cannot exceed remaining creditable invoice balance (₹'.number_format($remainingCreditable, 2).').',
                    ]);
            }
        }

        DB::beginTransaction();
        try {
            $noteNo = trim((string) ($validated['note_no'] ?? ''));
            if ($noteNo === '' || BillingNote::where('note_no', $noteNo)->exists()) {
                $noteNo = $this->generateNextNoteNo($validated['note_type']);
            }

            $note = BillingNote::create([
                'note_no' => $noteNo,
                'note_type' => $validated['note_type'],
                'date' => $validated['date'],
                'billing_invoice_id' => $invoice->id,
                'client_id' => $invoice->client_id,
                'godown' => $invoice->godown ?: ($invoice->godownModel?->name ?? 'Main Godown'),
                'godown_id' => $invoice->godown_id,
                'site_address' => $invoice->site_address ?: $invoice->client?->site_address,
                'billing_address' => $invoice->billing_address ?: $invoice->client?->permanent_address,
                'reason' => $validated['reason'],
                'tax_category' => $validated['tax_category'] ?? $invoice->tax_category,
                'subtotal_amt' => $subtotal,
                'cgst_enabled' => $cgstEnabled,
                'cgst_percent' => $cgstPercent,
                'cgst_amt' => $cgstAmt,
                'sgst_enabled' => $sgstEnabled,
                'sgst_percent' => $sgstPercent,
                'sgst_amt' => $sgstAmt,
                'igst_enabled' => $igstEnabled,
                'igst_percent' => $igstPercent,
                'igst_amt' => $igstAmt,
                'round_off_enabled' => $roundOffEnabled,
                'round_off_amt' => $roundOffAmt,
                'net_amt' => $netAmt,
                'narration' => $validated['narration'] ?? null,
                'status' => 'Active',
                'created_by' => auth()->id(),
            ]);

            foreach ($preparedItems as $itemData) {
                $itemData['billing_note_id'] = $note->id;
                BillingNoteItem::create($itemData);
            }

            DB::commit();

            return redirect()
                ->route('admin.billing-notes.show', $note)
                ->with('success', "{$note->note_type} #{$note->note_no} created against Invoice #{$invoice->bill_no} successfully.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['general' => 'Failed to create note: '.$e->getMessage()]);
        }
    }

    /**
     * Display the specified Credit/Debit Note.
     */
    public function show(BillingNote $billingNote): View
    {
        $billingNote->load(['invoice', 'client', 'godownModel', 'creator', 'items.item']);

        $netAmountInWords = $this->convertNumberToWords((float) $billingNote->net_amt);
        $clientStateCode = $this->extractClientStateCode($billingNote);
        $qrCodeDataUri = $this->buildQrCodeDataUri($billingNote);

        return view('admin.billing-notes.show', compact(
            'billingNote',
            'netAmountInWords',
            'clientStateCode',
            'qrCodeDataUri'
        ));
    }

    /**
     * Generate A4 PDF for the Credit/Debit Note.
     */
    public function pdf(BillingNote $billingNote, Request $request): Response
    {
        $billingNote->load(['invoice', 'client', 'godownModel', 'items.item']);

        $netAmountInWords = $this->convertNumberToWords((float) $billingNote->net_amt);
        $clientStateCode = $this->extractClientStateCode($billingNote);
        $qrCodeDataUri = $this->buildQrCodeDataUri($billingNote);

        $pdf = Pdf::loadView('admin.pdf.billing-note', compact(
            'billingNote',
            'netAmountInWords',
            'clientStateCode',
            'qrCodeDataUri'
        ))->setPaper('a4', 'portrait');

        $prefix = $billingNote->note_type === 'Credit Note' ? 'Credit-Note' : 'Debit-Note';
        $fileName = "{$prefix}-{$billingNote->note_no}.pdf";

        if ($request->has('stream')) {
            return $pdf->stream($fileName);
        }

        return $pdf->download($fileName);
    }

    /**
     * Cancel a Credit/Debit Note.
     */
    public function cancel(BillingNote $billingNote): RedirectResponse
    {
        $billingNote->update(['status' => 'Cancelled']);

        return back()->with('success', "{$billingNote->note_type} #{$billingNote->note_no} has been cancelled.");
    }

    /**
     * Restore a cancelled Credit/Debit Note.
     */
    public function uncancel(BillingNote $billingNote): RedirectResponse
    {
        $billingNote->update(['status' => 'Active']);

        return back()->with('success', "{$billingNote->note_type} #{$billingNote->note_no} has been restored to Active.");
    }

    /**
     * Delete a Credit/Debit Note.
     */
    public function destroy(BillingNote $billingNote): RedirectResponse
    {
        $label = "{$billingNote->note_type} #{$billingNote->note_no}";
        $redirectRoute = $billingNote->note_type === 'Credit Note'
            ? 'admin.credit-notes.index'
            : 'admin.debit-notes.index';
        $billingNote->delete();

        return redirect()
            ->route($redirectRoute)
            ->with('success', "{$label} deleted successfully.");
    }

    /**
     * Generate sequential note number (CN-00001 / DN-00001).
     */
    protected function generateNextNoteNo(string $noteType): string
    {
        $prefix = $noteType === 'Credit Note' ? 'CN-' : 'DN-';
        $lastNote = BillingNote::where('note_type', $noteType)->latest('id')->first();
        $nextNumber = $lastNote ? ((int) preg_replace('/[^0-9]/', '', $lastNote->note_no) + 1) : 1;

        $candidate = $prefix.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
        while (BillingNote::where('note_no', $candidate)->exists()) {
            $nextNumber++;
            $candidate = $prefix.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    protected function extractClientStateCode(BillingNote $note): string
    {
        $clientGst = trim((string) ($note->client->gst_number ?? ''));

        return preg_match('/^(\d{2})/', $clientGst, $matches) ? $matches[1] : '24';
    }

    protected function buildQrCodeDataUri(BillingNote $note): string
    {
        $clientGst = trim((string) ($note->client->gst_number ?? ''));
        $qrPayload = implode('|', [
            '24ABAPG9040R1ZG',
            $clientGst ?: 'URP',
            $note->note_no,
            $note->note_type,
            Carbon::parse($note->date)->format('d-m-Y'),
            number_format((float) $note->net_amt, 2, '.', ''),
            $note->invoice?->bill_no ?: 'NA',
        ]);

        return (new QrCodeGenerator)->toDataUri($qrPayload, 3, 2);
    }

    protected function convertNumberToWords(float|int $number): string
    {
        if (class_exists(\NumberFormatter::class)) {
            $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
            $words = $formatter->format((int) round(abs($number)));
            if ($words !== false) {
                return ucwords($words).' Only';
            }
        }

        return number_format((float) $number, 0).' Only';
    }
}
