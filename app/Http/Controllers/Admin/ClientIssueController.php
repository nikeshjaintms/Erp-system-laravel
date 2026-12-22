<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientIssue\StoreClientIssueRequest;
use App\Models\ClientIssue;
use App\Models\ClientIssueItem;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\StockMovement;
use App\Services\StockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ClientIssueController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

    /**
     * Display listing of all issue challans to clients.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));

            $query = ClientIssue::with('client');
            $totalRecords = ClientIssue::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('issue_no', 'like', "%{$search}%")
                        ->orWhere('godown', 'like', "%{$search}%")
                        ->orWhere('vehicle_number', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%");
                        });
                });
            }

            $filteredRecords = $query->count();

            $columns = [
                0 => 'id',
                1 => 'issue_no',
                2 => 'date',
                3 => 'client_id',
                4 => 'godown',
                5 => 'total_quantity',
                6 => 'net_amount',
                7 => 'status',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $issues = $query->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length)
                ->get();

            $data = [];
            foreach ($issues as $index => $issue) {
                $srNo = $start + $index + 1;

                $issueNoHtml = '
                    <div>
                        <a href="'.route('admin.issue-to-client.show', $issue).'" class="fw-bold font-monospace text-primary text-decoration-none">
                            '.e($issue->issue_no).'
                        </a>
                        <div class="small text-muted">'.e($issue->godown).'</div>
                    </div>';

                $clientHtml = '
                    <div>
                        <div class="fw-semibold text-dark">'.e($issue->client->name ?? 'N/A').'</div>
                        <div class="small text-muted text-truncate" style="max-width: 200px;">'.e($issue->site_address ?? $issue->client->site_address ?? '—').'</div>
                    </div>';

                $statusBadge = match ($issue->status) {
                    'Approved' => '<span class="badge bg-success text-white rounded-pill"><i class="bi bi-check-circle me-1"></i>Approved</span>',
                    'Dispatched' => '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Dispatched</span>',
                    'Cancelled' => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Cancelled</span>',
                    default => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">'.e($issue->status).'</span>',
                };

                $vehicleHtml = $issue->vehicle_number
                    ? '<span class="badge bg-light text-dark border font-monospace">'.e($issue->vehicle_number).'</span>'
                    : '<span class="text-muted small">—</span>';

                $showUrl = route('admin.issue-to-client.show', $issue);
                $destroyUrl = route('admin.issue-to-client.destroy', $issue);
                $downloadPdfUrl = route('admin.issue-to-client.pdf', $issue);
                $streamPdfUrl = route('admin.issue-to-client.pdf', ['issue_to_client' => $issue, 'stream' => 1]);
                $approveUrl = route('admin.issue-to-client.approve', $issue);
                $sendEmailUrl = route('admin.issue-to-client.send-email', $issue);
                $whatsappUrl = $this->getWhatsAppUrl($issue);

                $approveAction = $issue->status === 'Approved'
                    ? '<span class="action-icon text-success" title="Approved" data-bs-toggle="tooltip"><i class="bi bi-check-circle-fill"></i></span>'
                    : '<button type="button" class="action-icon border-0 bg-transparent p-0 text-success hover-success" title="Approve Challan" data-bs-toggle="modal" data-bs-target="#approveConfirmModal" data-action="'.$approveUrl.'" data-name="Challan #'.e($issue->issue_no).'"><i class="bi bi-check-circle"></i></button>';

                $clientEmail = e($issue->client?->email ?? '');

                $actionsHtml = '
                    <div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
                        <a href="'.$showUrl.'" class="action-icon text-primary hover-primary" title="View Challan Details" data-bs-toggle="tooltip">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="'.$downloadPdfUrl.'" 
                           class="action-icon text-danger hover-danger" 
                           title="Download PDF Challan" 
                           data-bs-toggle="tooltip" 
                           onclick="downloadIssuePdfFromRow(event, this, \''.$streamPdfUrl.'\', \'Issue-Challan-'.e($issue->issue_no).'.pdf\')">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                        '.$approveAction.'
                        <a href="'.$whatsappUrl.'" 
                           target="_blank" 
                           class="action-icon text-success hover-success" 
                           title="Send WhatsApp Message" 
                           data-bs-toggle="tooltip">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <button type="button" 
                                class="action-icon border-0 bg-transparent p-0 text-info hover-info" 
                                title="Send Email" 
                                data-bs-toggle="modal" 
                                data-bs-target="#sendEmailModal" 
                                data-action="'.$sendEmailUrl.'" 
                                data-name="Challan #'.e($issue->issue_no).'" 
                                data-email="'.$clientEmail.'">
                            <i class="bi bi-envelope"></i>
                        </button>
                        <button type="button" 
                                class="action-icon border-0 bg-transparent p-0 text-danger hover-danger" 
                                title="Cancel / Delete Issue" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteConfirmModal" 
                                data-action="'.$destroyUrl.'" 
                                data-name="Challan #'.e($issue->issue_no).'" 
                                data-type="Challan">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>';

                $data[] = [
                    'id' => '<span class="font-monospace text-muted small fw-semibold">'.$srNo.'</span>',
                    'issue_no' => $issueNoHtml,
                    'date' => '<span class="font-monospace small">'.$issue->date->format('d-M-Y').'</span>',
                    'client' => $clientHtml,
                    'vehicle' => $vehicleHtml,
                    'quantity' => '<span class="font-monospace fw-bold text-end d-block">'.number_format((float) $issue->total_quantity, 2).'</span>',
                    'net_amount' => '<span class="font-monospace text-end d-block">₹'.number_format((float) ($issue->net_amount ?? 0), 2).'</span>',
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
            'total_issues' => ClientIssue::count(),
            'total_qty_issued' => ClientIssue::sum('total_quantity'),
            'dispatched_count' => ClientIssue::where('status', 'Dispatched')->count(),
            'active_clients_served' => ClientIssue::distinct('client_id')->count('client_id'),
        ];

        return view('admin.issue-to-client.index', compact('metrics'));
    }

    /**
     * Show the form for creating a new issue to client voucher.
     */
    public function create(): View
    {
        // Generate next sequential issue no: KSI00001 format
        $lastIssue = ClientIssue::where('issue_no', 'like', 'KSI%')->latest('id')->first();
        $nextNumber = $lastIssue ? ((int) preg_replace('/[^0-9]/', '', $lastIssue->issue_no) + 1) : 1;
        $suggestedIssueNo = 'KSI'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);

        $clients = clients::orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get(['id', 'item_code', 'name', 'unit', 'current_stock', 'unit_price']);
        $godowns = Godown::where('is_active', true)->orderBy('name')->get();

        return view('admin.issue-to-client.create', compact('suggestedIssueNo', 'clients', 'items', 'godowns'));
    }

    /**
     * Store a newly created issue voucher.
     */
    public function store(StoreClientIssueRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $client = clients::findOrFail($validated['client_id']);

        DB::beginTransaction();
        try {
            // Compute line totals
            $totalQty = 0;
            $totalWeightActual = 0;
            $lineItemsData = [];

            foreach (($validated['items'] ?? []) as $row) {
                if (empty($row['item_id']) || empty($row['quantity'])) {
                    continue;
                }

                $qty = (float) $row['quantity'];
                $itemWeight = (float) ($row['item_weight'] ?? 0);
                $lineTotalWeight = $qty * $itemWeight;

                $item = Item::find($row['item_id']);
                if (! $item) {
                    continue;
                }

                if (! $item->is_active) {
                    throw new \InvalidArgumentException("Cannot issue inactive item '{$item->name}' ({$item->item_code}).");
                }

                $totalQty += $qty;
                $totalWeightActual += $lineTotalWeight;

                $lineItemsData[] = [
                    'item' => $item,
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'quantity' => $qty,
                    'rate' => (float) ($row['rate'] ?? $item->unit_price ?? 0),
                    'balance' => (float) $item->current_stock,
                    'item_weight' => $itemWeight,
                    'total_weight' => $lineTotalWeight,
                    'work_order_no' => $row['work_order_no'] ?? null,
                ];
            }

            $godownRecord = Godown::where('name', $validated['godown'])->first();
            $godownId = $godownRecord?->id ?? $request->input('godown_id');

            // Create Issue Record
            $clientIssue = ClientIssue::create([
                ...$validated,
                'godown_id' => $godownId,
                'total_quantity' => $totalQty,
                'total_weight_actual' => $totalWeightActual,
                'total_weight_manual' => (float) ($validated['total_weight_manual'] ?? $totalWeightActual),
                'created_by' => auth()->id(),
                'status' => 'Dispatched',
            ]);

            // Save Items & Post Stock Movements atomically
            foreach ($lineItemsData as $line) {
                ClientIssueItem::create([
                    'client_issue_id' => $clientIssue->id,
                    'item_id' => $line['item_id'],
                    'item_code' => $line['item_code'],
                    'item_name' => $line['item_name'],
                    'quantity' => $line['quantity'],
                    'rate' => $line['rate'],
                    'balance' => $line['balance'],
                    'item_weight' => $line['item_weight'],
                    'total_weight' => $line['total_weight'],
                    'work_order_no' => $line['work_order_no'],
                ]);

                // Atomically reduce stock
                $this->stockService->postMovement(
                    item: $line['item'],
                    type: StockMovementType::Issued,
                    quantity: $line['quantity'],
                    remarks: "Dispatched to {$client->name} via Challan #{$clientIssue->issue_no}",
                    reference: $clientIssue,
                    userId: auth()->id(),
                    godownId: $godownId ? (int) $godownId : null
                );
            }

            DB::commit();

            return redirect()
                ->route('admin.issue-to-client.show', $clientIssue)
                ->with('success', "Issue Challan #{$clientIssue->issue_no} created and dispatched successfully to {$client->name}.");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['general' => 'Failed to save issue: '.$e->getMessage()]);
        }
    }

    /**
     * Display a specific client issue challan.
     */
    public function show(ClientIssue $issueToClient): View
    {
        $issueToClient->load(['client', 'items.item', 'creator']);

        return view('admin.issue-to-client.show', [
            'issue' => $issueToClient,
            'totalQtyInWords' => $this->convertNumberToWords((float) $issueToClient->total_quantity),
            'whatsappUrl' => $this->getWhatsAppUrl($issueToClient),
        ]);
    }

    /**
     * Approve a client issue voucher.
     */
    public function approve(ClientIssue $issueToClient): JsonResponse|RedirectResponse
    {
        $issueToClient->update(['status' => 'Approved']);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Challan #{$issueToClient->issue_no} has been approved successfully.",
                'status' => 'Approved',
            ]);
        }

        return back()->with('success', "Challan #{$issueToClient->issue_no} has been approved successfully.");
    }

    /**
     * Send client issue challan details via email.
     */
    public function sendEmail(ClientIssue $issueToClient, Request $request): JsonResponse|RedirectResponse
    {
        $issueToClient->load('client');
        $recipientEmail = $request->input('email') ?: $issueToClient->client?->email;

        if (! $recipientEmail) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No email address registered for this client.',
                ], 422);
            }

            return back()->withErrors(['general' => 'No email address registered for this client.']);
        }

        $clientName = $issueToClient->client?->name ?? 'Valued Client';
        $issueNo = $issueToClient->issue_no;
        $date = $issueToClient->date?->format('d-M-Y');
        $netAmount = number_format((float) ($issueToClient->net_amount ?? 0), 2);
        $godown = $issueToClient->godown ?: 'Sumit Shuttering Store';

        $subject = "Issue Challan #{$issueNo} - {$godown}";
        $body = "Dear {$clientName},\n\nPlease find the material dispatch details for Issue Challan #{$issueNo} dated {$date}.\n\nTotal Quantity: {$issueToClient->total_quantity}\nNet Amount: ₹{$netAmount}\nVehicle No: {$issueToClient->vehicle_number}\nSite: {$issueToClient->site_address}\n\nThank you,\n{$godown}";

        try {
            Mail::raw($body, function ($message) use ($recipientEmail, $subject) {
                $message->to($recipientEmail)
                    ->subject($subject);
            });

            $msg = "Challan #{$issueNo} has been emailed successfully to {$recipientEmail}.";

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                ]);
            }

            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send email: '.$e->getMessage(),
                ], 500);
            }

            return back()->withErrors(['general' => 'Failed to send email: '.$e->getMessage()]);
        }
    }

    /**
     * Generate pre-filled WhatsApp click-to-chat URL.
     */
    protected function getWhatsAppUrl(ClientIssue $issue): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string) ($issue->client?->phone ?: $issue->driver_mobile_no));
        if (! empty($phone) && strlen($phone) === 10) {
            $phone = '91'.$phone;
        }

        $msg = "📋 *ISSUE CHALLAN #{$issue->issue_no}*\n"
            .'*Date:* '.($issue->date?->format('d-M-Y') ?? '—')."\n"
            .'*Client:* '.($issue->client?->name ?? 'N/A')."\n"
            .'*Site:* '.($issue->site_address ?: '—')."\n"
            .'*Vehicle:* '.($issue->vehicle_number ?: '—')."\n"
            .'*Total Qty:* '.number_format((float) $issue->total_quantity, 2)."\n"
            .'*Net Amount:* ₹'.number_format((float) ($issue->net_amount ?? 0), 2)."\n"
            .'*Status:* '.$issue->status."\n"
            .'*Godown:* '.($issue->godown ?: 'Sumit Shuttering Store');

        return 'https://api.whatsapp.com/send?phone='.$phone.'&text='.rawurlencode($msg);
    }

    /**
     * Generate, stream or download the Issue Challan PDF.
     */
    public function pdf(ClientIssue $issueToClient, Request $request)
    {
        $issueToClient->load(['client', 'items.item']);
        $totalQty = (float) $issueToClient->total_quantity;
        $totalQtyInWords = $this->convertNumberToWords($totalQty);

        $pdf = Pdf::loadView('admin.pdf.issue-challan', [
            'issue' => $issueToClient,
            'totalQtyInWords' => $totalQtyInWords,
        ])->setPaper('a4', 'portrait');

        $fileName = 'Issue-Challan-'.($issueToClient->issue_no ?: $issueToClient->id).'.pdf';

        if ($request->has('stream')) {
            return $pdf->stream($fileName);
        }

        return $pdf->download($fileName);
    }

    /**
     * Convert numeric quantity to words.
     */
    protected function convertNumberToWords(float|int $number): string
    {
        if (class_exists(\NumberFormatter::class)) {
            $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
            $words = $formatter->format($number);
            if ($words !== false) {
                return ucwords($words).' Only';
            }
        }

        return number_format($number, 0).' Only';
    }

    /**
     * Cancel an issue voucher idempotently and restock issued quantities once.
     */
    public function cancel(ClientIssue $issueToClient): JsonResponse|RedirectResponse
    {
        try {
            $alreadyCancelled = DB::transaction(function () use ($issueToClient): bool {
                $locked = ClientIssue::with('items.item')->lockForUpdate()->findOrFail($issueToClient->id);

                if ($locked->status === 'Cancelled') {
                    return true;
                }

                $this->reverseIssueMovements($locked);
                $locked->update(['status' => 'Cancelled']);

                return false;
            });

            $msg = $alreadyCancelled
                ? "Challan #{$issueToClient->issue_no} is already cancelled."
                : "Challan #{$issueToClient->issue_no} has been cancelled and items restocked successfully.";

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => true, 'message' => $msg]);
            }

            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to cancel issue: '.$e->getMessage()], 422);
            }

            return back()->withErrors(['general' => 'Failed to cancel issue: '.$e->getMessage()]);
        }
    }

    /**
     * Remove / cancel an issue voucher and restock once if not already cancelled.
     */
    public function destroy(ClientIssue $issueToClient): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $locked = ClientIssue::with('items.item')->lockForUpdate()->findOrFail($issueToClient->id);

            if ($locked->status !== 'Cancelled') {
                $this->reverseIssueMovements($locked);
            }

            $issueNo = $locked->issue_no;
            $locked->delete();

            DB::commit();

            return redirect()
                ->route('admin.issue-to-client.index')
                ->with('success', "Challan #{$issueNo} has been deleted and items restocked successfully.");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['general' => 'Failed to cancel issue: '.$e->getMessage()]);
        }
    }

    /**
     * Post reversing inbound movements matching original issue movements and godown.
     */
    protected function reverseIssueMovements(ClientIssue $issue): void
    {
        $movements = StockMovement::where('reference_type', $issue->getMorphClass())
            ->where('reference_id', $issue->id)
            ->where('type', StockMovementType::Issued)
            ->get()
            ->keyBy('item_id');

        foreach ($issue->items as $issueItem) {
            if ($issueItem->item) {
                $origMovement = $movements->get($issueItem->item_id);
                $godownId = $origMovement ? $origMovement->godown_id : null;

                $this->stockService->postMovement(
                    item: $issueItem->item,
                    type: StockMovementType::Returned,
                    quantity: (float) $issueItem->quantity,
                    remarks: "Restocked from cancelled Challan #{$issue->issue_no}",
                    reference: $issue,
                    userId: auth()->id(),
                    godownId: $godownId ? (int) $godownId : null
                );
            }
        }
    }
}
