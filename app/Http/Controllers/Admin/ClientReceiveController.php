<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientReceive\StoreClientReceiveRequest;
use App\Models\ClientIssue;
use App\Models\ClientIssueItem;
use App\Models\ClientReceive;
use App\Models\ClientReceiveItem;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\ItemGodownStock;
use App\Models\StockMovement;
use App\Services\StockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ClientReceiveController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

    /**
     * Display listing of all receive vouchers from clients.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));

            $query = ClientReceive::with('client');
            $totalRecords = ClientReceive::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('receive_no', 'like', "%{$search}%")
                        ->orWhere('godown', 'like', "%{$search}%")
                        ->orWhere('vehicle_number', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%");
                        });
                });
            }

            $filteredRecords = $query->count();

            $columns = [
                0 => 'id',
                1 => 'receive_no',
                2 => 'date',
                3 => 'client_id',
                4 => 'godown',
                5 => 'total_quantity',
                6 => 'total_rejected_qty',
                7 => 'total_breakage_amt',
                8 => 'status',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $receives = $query->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length)
                ->get();

            $data = [];
            foreach ($receives as $index => $receive) {
                $srNo = $start + $index + 1;

                $receiveNoHtml = '
                    <div>
                        <a href="'.route('admin.receive-from-client.show', $receive).'" class="fw-bold font-monospace text-primary text-decoration-none">
                            '.e($receive->receive_no).'
                        </a>
                        <div class="small text-muted">'.e($receive->godown).'</div>
                    </div>';

                $clientHtml = '
                    <div>
                        <div class="fw-semibold text-dark">'.e($receive->client->name ?? 'N/A').'</div>
                        <div class="small text-muted text-truncate" style="max-width: 200px;">'.e($receive->site_address ?? $receive->client->site_address ?? '—').'</div>
                    </div>';

                $statusBadge = match ($receive->status) {
                    'Approved' => '<span class="badge bg-success text-white rounded-pill px-3 py-1"><i class="bi bi-check-circle me-1"></i>Approved</span>',
                    'Received' => '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Received</span>',
                    'Cancelled' => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Cancelled</span>',
                    default => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">'.e($receive->status).'</span>',
                };

                $vehicleHtml = $receive->vehicle_number
                    ? '<span class="badge bg-light text-dark border font-monospace">'.e($receive->vehicle_number).'</span>'
                    : '<span class="text-muted small">—</span>';

                $totalCost = (float) $receive->total_breakage_amt + (float) $receive->total_repair_amt;
                $costHtml = $totalCost > 0
                    ? '<span class="badge bg-danger-subtle text-danger font-monospace">₹'.number_format($totalCost, 2).'</span>'
                    : '<span class="text-muted small">₹0.00</span>';

                $showUrl = route('admin.receive-from-client.show', $receive);
                $destroyUrl = route('admin.receive-from-client.destroy', $receive);
                $downloadPdfUrl = route('admin.receive-from-client.pdf', $receive);
                $streamPdfUrl = route('admin.receive-from-client.pdf', ['receive_from_client' => $receive, 'stream' => 1]);
                $approveUrl = route('admin.receive-from-client.approve', $receive);
                $sendEmailUrl = route('admin.receive-from-client.send-email', $receive);
                $whatsappUrl = $this->getWhatsAppUrl($receive);

                $approveAction = $receive->status === 'Approved'
                    ? '<span class="action-icon text-success" title="Approved" data-bs-toggle="tooltip"><i class="bi bi-check-circle-fill"></i></span>'
                    : '<button type="button" class="action-icon border-0 bg-transparent p-0 text-success hover-success" title="Approve Receive" data-bs-toggle="modal" data-bs-target="#approveConfirmModal" data-action="'.$approveUrl.'" data-name="Receive #'.e($receive->receive_no).'"><i class="bi bi-check-circle"></i></button>';

                $clientEmail = e($receive->client?->email ?? '');

                $actionsHtml = '
                    <div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
                        <a href="'.$showUrl.'" class="action-icon text-primary hover-primary" title="View Receive Details" data-bs-toggle="tooltip">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="'.$downloadPdfUrl.'" 
                           class="action-icon text-danger hover-danger" 
                           title="Download Receive Challan PDF" 
                           data-bs-toggle="tooltip" 
                           onclick="downloadReceivePdfFromRow(event, this, \''.$streamPdfUrl.'\', \'Receive-Challan-'.e($receive->receive_no).'.pdf\')">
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
                                data-name="Receive #'.e($receive->receive_no).'" 
                                data-email="'.$clientEmail.'">
                            <i class="bi bi-envelope"></i>
                        </button>
                        <button type="button" 
                                class="action-icon border-0 bg-transparent p-0 text-danger hover-danger" 
                                title="Cancel / Delete Voucher" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteConfirmModal" 
                                data-action="'.$destroyUrl.'" 
                                data-name="Receive #'.e($receive->receive_no).'" 
                                data-type="Receive Voucher">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>';

                $data[] = [
                    'id' => '<span class="font-monospace text-muted small fw-semibold">'.$srNo.'</span>',
                    'receive_no' => $receiveNoHtml,
                    'date' => '<span class="font-monospace small">'.$receive->date->format('d-M-Y').'</span>',
                    'client' => $clientHtml,
                    'vehicle' => $vehicleHtml,
                    'quantity' => '<span class="font-monospace fw-bold text-end d-block text-success">'.number_format((float) $receive->total_quantity, 2).'</span>',
                    'rejected_qty' => '<span class="font-monospace text-end d-block '.((float) $receive->total_rejected_qty > 0 ? 'text-danger fw-bold' : 'text-muted').'">'.number_format((float) $receive->total_rejected_qty, 2).'</span>',
                    'cost' => $costHtml,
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
            'total_receives' => ClientReceive::count(),
            'total_qty_received' => ClientReceive::sum('total_quantity'),
            'total_rejected_qty' => ClientReceive::sum('total_rejected_qty'),
            'total_breakage_amt' => ClientReceive::sum('total_breakage_amt') + ClientReceive::sum('total_repair_amt'),
            'active_clients' => ClientReceive::distinct('client_id')->count('client_id'),
        ];

        return view('admin.receive-from-client.index', compact('metrics'));
    }

    /**
     * Show the form for creating a new receive voucher.
     */
    public function create(): View
    {
        // Generate next sequential receive no: SHR00001 format
        $lastReceive = ClientReceive::latest('id')->first();
        $nextNumber = $lastReceive ? ((int) preg_replace('/[^0-9]/', '', $lastReceive->receive_no) + 1) : 939;
        $nextReceiveNo = 'SHR'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);

        $clientsList = clients::orderBy('name')->get();
        $godownsList = Godown::orderBy('name')->get();
        $itemsList = Item::where('is_active', true)->orderBy('name')->get();

        return view('admin.receive-from-client.create', compact('nextReceiveNo', 'clientsList', 'godownsList', 'itemsList'));
    }

    /**
     * Store a newly created receive voucher in storage.
     */
    public function store(StoreClientReceiveRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $client = clients::findOrFail($validated['client_id']);

            $totalQty = 0;
            $totalWeightActual = 0;
            $totalRejectedQty = 0;
            $totalBreakageAmt = 0;
            $totalRepairAmt = 0;
            $lineItemsData = [];

            foreach ($validated['items'] as $row) {
                if (empty($row['item_id']) || empty($row['quantity'])) {
                    continue;
                }

                $item = Item::findOrFail($row['item_id']);
                $qty = (float) $row['quantity'];
                $itemWeight = (float) ($item->weight_per_unit ?? 0);
                $lineTotalWeight = $qty * $itemWeight;
                $rejectedQty = (float) ($row['rejected_qty'] ?? 0);

                // Breakage & Repair Calculations
                $bQty = (float) ($row['breakage_qty'] ?? 0);
                $bRate = (float) ($row['breakage_rate'] ?? 0);
                $bAmt = $bQty * $bRate;

                $rQty = (float) ($row['repair_qty'] ?? 0);
                $rRate = (float) ($row['repair_rate'] ?? 0);
                $rAmt = $rQty * $rRate;

                $totalQty += $qty;
                $totalWeightActual += $lineTotalWeight;
                $totalRejectedQty += $rejectedQty;
                $totalBreakageAmt += $bAmt;
                $totalRepairAmt += $rAmt;

                $lineItemsData[] = [
                    'item' => $item,
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'against_assembly' => $row['against_assembly'] ?? null,
                    'quantity' => $qty,
                    'rate' => (float) ($row['rate'] ?? $item->unit_price ?? 0),
                    'balance' => (float) ($row['balance'] ?? 0),
                    'item_weight' => $itemWeight,
                    'total_weight' => $lineTotalWeight,
                    'rejected_qty' => $rejectedQty,
                    'breakage_qty' => $bQty,
                    'breakage_rate' => $bRate,
                    'breakage_amt' => $bAmt,
                    'breakage_desc' => $row['breakage_desc'] ?? null,
                    'repair_qty' => $rQty,
                    'repair_rate' => $rRate,
                    'repair_amt' => $rAmt,
                    'repair_desc' => $row['repair_desc'] ?? null,
                ];
            }

            if (empty($lineItemsData)) {
                return back()->withInput()->withErrors(['items' => 'At least one valid line item is required.']);
            }

            // Guard against over-returning items when linked to an existing Issue Challan
            if (! empty($validated['against_challan_no'])) {
                $issuesSummary = $this->buildClientIssuesData($client);
                $matchedIssue = collect($issuesSummary)->first(function (array $issueData) use ($validated): bool {
                    return strcasecmp(trim($issueData['issue_no']), trim((string) $validated['against_challan_no'])) === 0;
                });

                if ($matchedIssue) {
                    $pendingByItem = [];
                    $issuedByItem = [];
                    foreach ($matchedIssue['items'] as $issueItem) {
                        $itemId = $issueItem['item_id'];
                        $pendingByItem[$itemId] = ($pendingByItem[$itemId] ?? 0.0) + (float) $issueItem['pending_against_challan'];
                        $issuedByItem[$itemId] = ($issuedByItem[$itemId] ?? 0.0) + (float) $issueItem['issued_qty'];
                    }

                    $requestedByItem = [];
                    foreach ($lineItemsData as $line) {
                        $requestedByItem[$line['item_id']] = ($requestedByItem[$line['item_id']] ?? 0.0) + $line['quantity'];
                    }

                    foreach ($requestedByItem as $itemId => $requestedQty) {
                        if (! array_key_exists($itemId, $issuedByItem)) {
                            continue;
                        }

                        $remainingQty = (float) ($pendingByItem[$itemId] ?? 0.0);
                        $issuedQty = (float) ($issuedByItem[$itemId] ?? 0.0);

                        if ($requestedQty > ($remainingQty + 0.0001)) {
                            $itemName = collect($lineItemsData)->firstWhere('item_id', $itemId)['item_name'] ?? 'Item';
                            DB::rollBack();

                            return back()
                                ->withInput()
                                ->withErrors([
                                    'items' => "Cannot receive {$requestedQty} of {$itemName} against Challan #{$matchedIssue['issue_no']}; only ".number_format($remainingQty, 2).' remaining out of '.number_format($issuedQty, 2).' issued.',
                                ]);
                        }
                    }
                }
            }

            $godownRecord = Godown::where('name', $validated['godown'])->first();
            $godownId = $godownRecord?->id ?? $request->input('godown_id');

            // Create Receive Record
            $clientReceive = ClientReceive::create([
                ...$validated,
                'godown_id' => $godownId,
                'total_quantity' => $totalQty,
                'total_weight_actual' => $totalWeightActual,
                'total_weight_manual' => (float) ($validated['total_weight_manual'] ?? $totalWeightActual),
                'total_rejected_qty' => $totalRejectedQty,
                'total_breakage_amt' => $totalBreakageAmt,
                'total_repair_amt' => $totalRepairAmt,
                'created_by' => auth()->id(),
                'status' => 'Received',
            ]);

            // Save Items & Post Stock Movements atomically
            foreach ($lineItemsData as $line) {
                ClientReceiveItem::create([
                    'client_receive_id' => $clientReceive->id,
                    'item_id' => $line['item_id'],
                    'item_code' => $line['item_code'],
                    'item_name' => $line['item_name'],
                    'against_assembly' => $line['against_assembly'],
                    'quantity' => $line['quantity'],
                    'rate' => $line['rate'],
                    'balance' => $line['balance'],
                    'item_weight' => $line['item_weight'],
                    'total_weight' => $line['total_weight'],
                    'rejected_qty' => $line['rejected_qty'],
                    'breakage_qty' => $line['breakage_qty'],
                    'breakage_rate' => $line['breakage_rate'],
                    'breakage_amt' => $line['breakage_amt'],
                    'breakage_desc' => $line['breakage_desc'],
                    'repair_qty' => $line['repair_qty'],
                    'repair_rate' => $line['repair_rate'],
                    'repair_amt' => $line['repair_amt'],
                    'repair_desc' => $line['repair_desc'],
                ]);

                // Usable accepted quantity returned to warehouse stock (deducting rejected goods)
                $usableRestockQty = max(0, $line['quantity'] - $line['rejected_qty']);

                if ($usableRestockQty > 0) {
                    $targetGodownId = $godownId ? (int) $godownId : null;
                    if ($targetGodownId !== null
                        && ! ItemGodownStock::where('item_id', $line['item']->id)->exists()
                        && StockMovement::where('item_id', $line['item']->id)->whereNull('godown_id')->exists()
                    ) {
                        $targetGodownId = null;
                    }

                    $this->stockService->postMovement(
                        item: $line['item'],
                        type: StockMovementType::Returned,
                        quantity: $usableRestockQty,
                        remarks: "Inward returned from {$client->name} via Receive Voucher #{$clientReceive->receive_no}",
                        reference: $clientReceive,
                        userId: auth()->id(),
                        godownId: $targetGodownId
                    );
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.receive-from-client.show', $clientReceive)
                ->with('success', "Material Receive Voucher #{$clientReceive->receive_no} created and stock updated successfully.");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['general' => 'Failed to save receive voucher: '.$e->getMessage()]);
        }
    }

    /**
     * Display a specific client receive voucher.
     */
    public function show(ClientReceive $receiveFromClient): View
    {
        $receiveFromClient->load(['client', 'items.item', 'creator']);

        $linkedIssue = null;
        $linkedIssueSummary = null;
        if (! empty($receiveFromClient->against_challan_no) && $receiveFromClient->client) {
            $linkedIssue = ClientIssue::with('items')
                ->where('client_id', $receiveFromClient->client_id)
                ->where('issue_no', $receiveFromClient->against_challan_no)
                ->first();

            if ($linkedIssue) {
                $issuesData = $this->buildClientIssuesData($receiveFromClient->client);
                $matchedSummary = collect($issuesData)->firstWhere('id', $linkedIssue->id);

                if ($matchedSummary) {
                    $linkedIssueSummary = [
                        'total_issued' => (float) $matchedSummary['total_quantity'],
                        'total_returned' => (float) $matchedSummary['returned_against_challan'],
                        'pending_qty' => (float) $matchedSummary['pending_quantity'],
                        'return_status' => $matchedSummary['return_status'],
                    ];
                }
            }
        }

        return view('admin.receive-from-client.show', [
            'receive' => $receiveFromClient,
            'linkedIssue' => $linkedIssue,
            'linkedIssueSummary' => $linkedIssueSummary,
            'totalQtyInWords' => $this->convertNumberToWords((float) $receiveFromClient->total_quantity),
            'whatsappUrl' => $this->getWhatsAppUrl($receiveFromClient),
        ]);
    }

    /**
     * Fetch current stock held by a client (for the "Show stock at client" feature).
     */
    public function clientStock(clients $client): JsonResponse
    {
        // Total issued to client minus total previously returned
        $issued = ClientIssueItem::whereHas('clientIssue', function ($q) use ($client) {
            $q->where('client_id', $client->id)->where('status', '!=', 'Cancelled');
        })
            ->select('item_id', 'item_code', 'item_name', DB::raw('SUM(quantity) as total_issued'))
            ->groupBy('item_id', 'item_code', 'item_name')
            ->get();

        $received = ClientReceiveItem::whereHas('clientReceive', function ($q) use ($client) {
            $q->where('client_id', $client->id)->where('status', '!=', 'Cancelled');
        })
            ->select('item_id', DB::raw('SUM(quantity) as total_received'))
            ->groupBy('item_id')
            ->pluck('total_received', 'item_id')
            ->all();

        $clientStock = [];
        foreach ($issued as $item) {
            $recQty = (float) ($received[$item->item_id] ?? 0);
            $balQty = max(0, (float) $item->total_issued - $recQty);

            if ($balQty > 0) {
                $clientStock[] = [
                    'item_id' => $item->item_id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->item_name,
                    'total_issued' => (float) $item->total_issued,
                    'total_received' => $recQty,
                    'balance_at_client' => $balQty,
                ];
            }
        }

        return response()->json([
            'client' => [
                'id' => $client->id,
                'name' => $client->name,
                'site_address' => $client->site_address,
                'billing_address' => $client->permanent_address,
            ],
            'stock' => $clientStock,
        ]);
    }

    /**
     * Fetch all non-cancelled issue challans (and their items) issued to a specific client.
     */
    public function clientIssues(clients $client): JsonResponse
    {
        return response()->json([
            'success' => true,
            'client' => [
                'id' => $client->id,
                'name' => $client->name,
            ],
            'issues' => $this->buildClientIssuesData($client),
        ]);
    }

    /**
     * Build client issue challan summaries with linked and FIFO-allocated return quantities.
     *
     * @return list<array<string, mixed>>
     */
    protected function buildClientIssuesData(clients $client): array
    {
        $issuesAsc = ClientIssue::with('items')
            ->where('client_id', $client->id)
            ->where('status', '!=', 'Cancelled')
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        if ($issuesAsc->isEmpty()) {
            return [];
        }

        $knownIssueMap = [];
        $totalIssuedByItem = [];
        foreach ($issuesAsc as $issue) {
            $knownIssueMap[strtoupper(trim((string) $issue->issue_no))] = $issue->issue_no;
            foreach ($issue->items as $issueItem) {
                $totalIssuedByItem[$issueItem->item_id] = ($totalIssuedByItem[$issueItem->item_id] ?? 0.0) + (float) $issueItem->quantity;
            }
        }

        $receives = ClientReceive::with('items')
            ->where('client_id', $client->id)
            ->where('status', '!=', 'Cancelled')
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $totalReceivedByItem = [];
        $linkedReturnedByChallan = [];
        $linkedReceivesByChallan = [];
        $unlinkedReturnedPool = [];
        $unlinkedReceiveItemsPool = [];

        foreach ($receives as $receive) {
            $challanKey = strtoupper(trim((string) $receive->against_challan_no));
            $matchedIssueNo = ($challanKey !== '' && isset($knownIssueMap[$challanKey]))
                ? $knownIssueMap[$challanKey]
                : null;

            $receiveSummary = [
                'id' => $receive->id,
                'receive_no' => $receive->receive_no,
                'date' => $receive->date?->format('d-M-Y') ?? '—',
                'total_quantity' => (float) $receive->total_quantity,
                'status' => $receive->status,
                'show_url' => route('admin.receive-from-client.show', $receive),
            ];

            if ($matchedIssueNo !== null) {
                $linkedReceivesByChallan[$matchedIssueNo][$receive->id] = $receiveSummary;
            }

            foreach ($receive->items as $recItem) {
                $qty = (float) $recItem->quantity;
                $itemId = $recItem->item_id;
                $totalReceivedByItem[$itemId] = ($totalReceivedByItem[$itemId] ?? 0.0) + $qty;

                if ($matchedIssueNo !== null) {
                    $linkedReturnedByChallan[$matchedIssueNo][$itemId] = ($linkedReturnedByChallan[$matchedIssueNo][$itemId] ?? 0.0) + $qty;
                } elseif ($qty > 0) {
                    $unlinkedReturnedPool[$itemId] = ($unlinkedReturnedPool[$itemId] ?? 0.0) + $qty;
                    $unlinkedReceiveItemsPool[$itemId][] = [
                        'receive' => $receiveSummary,
                        'remaining' => $qty,
                    ];
                }
            }
        }

        // Track linked consumption per issue item first, then allocate unlinked returns via FIFO
        $issueItemStates = [];
        foreach ($issuesAsc as $issue) {
            foreach ($issue->items as $issueItem) {
                $issuedQty = (float) $issueItem->quantity;
                $itemId = $issueItem->item_id;
                $linkedAvailable = (float) ($linkedReturnedByChallan[$issue->issue_no][$itemId] ?? 0.0);
                $linkedUsed = min($issuedQty, $linkedAvailable);
                if ($linkedUsed > 0) {
                    $linkedReturnedByChallan[$issue->issue_no][$itemId] = $linkedAvailable - $linkedUsed;
                }

                $issueItemStates[$issue->id][$issueItem->id] = [
                    'issued_qty' => $issuedQty,
                    'returned' => $linkedUsed,
                    'pending' => max(0.0, $issuedQty - $linkedUsed),
                ];
            }
        }

        $fifoReceivesByIssue = [];
        foreach ($issuesAsc as $issue) {
            foreach ($issue->items as $issueItem) {
                $state = &$issueItemStates[$issue->id][$issueItem->id];
                $itemId = $issueItem->item_id;
                $unlinkedAvailable = (float) ($unlinkedReturnedPool[$itemId] ?? 0.0);

                if ($state['pending'] > 0 && $unlinkedAvailable > 0) {
                    $alloc = min($state['pending'], $unlinkedAvailable);
                    $state['returned'] += $alloc;
                    $state['pending'] = max(0.0, $state['issued_qty'] - $state['returned']);
                    $unlinkedReturnedPool[$itemId] -= $alloc;

                    // Attach contributing unlinked receive vouchers for audit visibility
                    $needed = $alloc;
                    foreach ($unlinkedReceiveItemsPool[$itemId] as &$poolEntry) {
                        if ($needed <= 0.0001) {
                            break;
                        }
                        if ($poolEntry['remaining'] <= 0.0001) {
                            continue;
                        }
                        $take = min($needed, $poolEntry['remaining']);
                        $poolEntry['remaining'] -= $take;
                        $needed -= $take;
                        $recSummary = $poolEntry['receive'];
                        $fifoReceivesByIssue[$issue->issue_no][$recSummary['id']] = $recSummary;
                    }
                    unset($poolEntry);
                }
            }
            unset($state);
        }

        // Present newest issues first
        return $issuesAsc->reverse()->map(function (ClientIssue $issue) use (
            $issueItemStates,
            $totalIssuedByItem,
            $totalReceivedByItem,
            $linkedReceivesByChallan,
            $fifoReceivesByIssue
        ): array {
            $challanReturnedTotal = 0.0;
            $challanPendingTotal = 0.0;

            $itemsData = $issue->items->map(function (ClientIssueItem $issueItem) use (
                $issue,
                $issueItemStates,
                $totalIssuedByItem,
                $totalReceivedByItem,
                &$challanReturnedTotal,
                &$challanPendingTotal
            ): array {
                $state = $issueItemStates[$issue->id][$issueItem->id] ?? [
                    'issued_qty' => (float) $issueItem->quantity,
                    'returned' => 0.0,
                    'pending' => (float) $issueItem->quantity,
                ];

                $issuedQty = $state['issued_qty'];
                $clientIssued = (float) ($totalIssuedByItem[$issueItem->item_id] ?? 0);
                $clientReceived = (float) ($totalReceivedByItem[$issueItem->item_id] ?? 0);
                $clientBalance = max(0.0, $clientIssued - $clientReceived);

                $pendingInChallan = min($state['pending'], $clientBalance);
                $returnedInChallan = max($state['returned'], $issuedQty - $pendingInChallan);

                $challanReturnedTotal += $returnedInChallan;
                $challanPendingTotal += $pendingInChallan;

                return [
                    'item_id' => $issueItem->item_id,
                    'item_code' => $issueItem->item_code,
                    'item_name' => $issueItem->item_name,
                    'issued_qty' => $issuedQty,
                    'returned_against_challan' => $returnedInChallan,
                    'pending_against_challan' => $pendingInChallan,
                    'client_balance' => $clientBalance,
                    'rate' => (float) ($issueItem->rate ?? 0),
                    'item_weight' => (float) ($issueItem->item_weight ?? 0),
                    'work_order_no' => $issueItem->work_order_no ?: $issue->work_order_no,
                ];
            })->values()->all();

            $issuedTotal = (float) $issue->total_quantity;
            if (empty($itemsData)) {
                $challanReturnedTotal = (float) collect($linkedReceivesByChallan[$issue->issue_no] ?? [])->sum('total_quantity');
                $challanPendingTotal = max(0.0, $issuedTotal - $challanReturnedTotal);
            }

            $returnStatus = match (true) {
                $challanPendingTotal <= 0.0001 && $issuedTotal > 0 => 'Completed',
                $challanReturnedTotal > 0 => 'Partial',
                default => 'Pending',
            };

            $completionPercent = $issuedTotal > 0
                ? min(100, (int) round(($challanReturnedTotal / $issuedTotal) * 100))
                : 0;

            $prevReceivesMap = ($linkedReceivesByChallan[$issue->issue_no] ?? []) + ($fifoReceivesByIssue[$issue->issue_no] ?? []);
            $prevReceives = array_values($prevReceivesMap);

            return [
                'id' => $issue->id,
                'issue_no' => $issue->issue_no,
                'date' => $issue->date?->format('d-M-Y') ?? '—',
                'raw_date' => $issue->date?->format('Y-m-d') ?? '',
                'work_order_no' => $issue->work_order_no,
                'client_ref_no' => $issue->client_ref_no,
                'godown' => $issue->godown,
                'vehicle_number' => $issue->vehicle_number,
                'total_quantity' => $issuedTotal,
                'returned_against_challan' => $challanReturnedTotal,
                'pending_quantity' => $challanPendingTotal,
                'return_status' => $returnStatus,
                'completion_percent' => $completionPercent,
                'previous_receives' => $prevReceives,
                'net_amount' => (float) ($issue->net_amount ?? 0),
                'status' => $issue->status,
                'show_url' => route('admin.issue-to-client.show', $issue),
                'items' => $itemsData,
            ];
        })->values()->all();
    }

    /**
     * Approve a receive voucher.
     */
    public function approve(ClientReceive $receiveFromClient): JsonResponse|RedirectResponse
    {
        $receiveFromClient->update(['status' => 'Approved']);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Receive Voucher #{$receiveFromClient->receive_no} has been approved successfully.",
                'status' => 'Approved',
            ]);
        }

        return back()->with('success', "Receive Voucher #{$receiveFromClient->receive_no} has been approved successfully.");
    }

    /**
     * Send receive voucher notice via email.
     */
    public function sendEmail(ClientReceive $receiveFromClient, Request $request): JsonResponse|RedirectResponse
    {
        $receiveFromClient->load('client');
        $recipientEmail = $request->input('email') ?: $receiveFromClient->client?->email;

        if (! $recipientEmail) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No email address registered for this client.',
                ], 422);
            }

            return back()->withErrors(['general' => 'No email address registered for this client.']);
        }

        $clientName = $receiveFromClient->client?->name ?? 'Valued Client';
        $receiveNo = $receiveFromClient->receive_no;
        $date = $receiveFromClient->date?->format('d-M-Y');
        $godown = $receiveFromClient->godown ?: 'Sumit Shuttering Store';

        $subject = "Inward Material Receipt Voucher #{$receiveNo} - {$godown}";
        $body = "Dear {$clientName},\n\nWe acknowledge receipt of returned materials under Voucher #{$receiveNo} dated {$date}.\n\nTotal Received Qty: {$receiveFromClient->total_quantity}\nTotal Rejected Qty: {$receiveFromClient->total_rejected_qty}\nVehicle No: {$receiveFromClient->vehicle_number}\nReceiving Godown: {$godown}\n\nThank you,\n{$godown}";

        try {
            Mail::raw($body, function ($message) use ($recipientEmail, $subject) {
                $message->to($recipientEmail)
                    ->subject($subject);
            });

            $msg = "Receive Voucher #{$receiveNo} has been emailed successfully to {$recipientEmail}.";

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
     * Download or stream the Inward Receipt Voucher PDF.
     */
    public function pdf(ClientReceive $receiveFromClient, Request $request)
    {
        $receiveFromClient->load(['client', 'items.item']);
        $totalQty = (float) $receiveFromClient->total_quantity;
        $totalQtyInWords = $this->convertNumberToWords($totalQty);

        $pdf = Pdf::loadView('admin.pdf.receive-challan', [
            'receive' => $receiveFromClient,
            'totalQtyInWords' => $totalQtyInWords,
        ])->setPaper('a4', 'portrait');

        $fileName = 'Receive-Challan-'.($receiveFromClient->receive_no ?: $receiveFromClient->id).'.pdf';

        if ($request->has('stream')) {
            return $pdf->stream($fileName);
        }

        return $pdf->download($fileName);
    }

    /**
     * Cancel a receive voucher idempotently and reverse restocked quantities once.
     */
    public function cancel(ClientReceive $receiveFromClient): JsonResponse|RedirectResponse
    {
        try {
            $alreadyCancelled = DB::transaction(function () use ($receiveFromClient): bool {
                $locked = ClientReceive::with('items.item')->lockForUpdate()->findOrFail($receiveFromClient->id);

                if ($locked->status === 'Cancelled') {
                    return true;
                }

                $this->reverseReceiveMovements($locked);
                $locked->update(['status' => 'Cancelled']);

                return false;
            });

            $msg = $alreadyCancelled
                ? "Receive Voucher #{$receiveFromClient->receive_no} is already cancelled."
                : "Receive Voucher #{$receiveFromClient->receive_no} has been cancelled and inventory reversed successfully.";

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => true, 'message' => $msg]);
            }

            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to cancel receive voucher: '.$e->getMessage()], 422);
            }

            return back()->withErrors(['general' => 'Failed to cancel receive voucher: '.$e->getMessage()]);
        }
    }

    /**
     * Cancel / delete a receive voucher and reverse stock once if not already cancelled.
     */
    public function destroy(ClientReceive $receiveFromClient): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $locked = ClientReceive::with('items.item')->lockForUpdate()->findOrFail($receiveFromClient->id);

            if ($locked->status !== 'Cancelled') {
                $this->reverseReceiveMovements($locked);
            }

            $receiveNo = $locked->receive_no;
            $locked->delete();

            DB::commit();

            return redirect()
                ->route('admin.receive-from-client.index')
                ->with('success', "Receive Voucher #{$receiveNo} has been deleted and inventory reversed successfully.");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['general' => 'Failed to cancel receive voucher: '.$e->getMessage()]);
        }
    }

    /**
     * Reverse inbound movements recorded for a receive voucher.
     */
    protected function reverseReceiveMovements(ClientReceive $receive): void
    {
        $movements = StockMovement::where('reference_type', $receive->getMorphClass())
            ->where('reference_id', $receive->id)
            ->where('type', StockMovementType::Returned)
            ->get()
            ->keyBy('item_id');

        foreach ($receive->items as $rItem) {
            $usableRestockQty = max(0, (float) $rItem->quantity - (float) $rItem->rejected_qty);
            if ($rItem->item && $usableRestockQty > 0) {
                $origMovement = $movements->get($rItem->item_id);
                $godownId = $origMovement ? $origMovement->godown_id : null;

                $this->stockService->postMovement(
                    item: $rItem->item,
                    type: StockMovementType::Issued,
                    quantity: $usableRestockQty,
                    remarks: "Reversed return from cancelled Voucher #{$receive->receive_no}",
                    reference: $receive,
                    userId: auth()->id(),
                    godownId: $godownId ? (int) $godownId : null
                );
            }
        }
    }

    /**
     * Convert numeric amount/quantity to words.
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
     * Generate pre-filled WhatsApp click-to-chat URL.
     */
    protected function getWhatsAppUrl(ClientReceive $receive): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string) ($receive->client?->phone ?: $receive->driver_mobile_no));
        if (! empty($phone) && strlen($phone) === 10) {
            $phone = '91'.$phone;
        }

        $msg = "📥 *MATERIAL RECEIPT VOUCHER #{$receive->receive_no}*\n"
            .'*Date:* '.($receive->date?->format('d-M-Y') ?? '—')."\n"
            .'*Client:* '.($receive->client?->name ?? 'N/A')."\n"
            .'*Site:* '.($receive->site_address ?: '—')."\n"
            .'*Vehicle:* '.($receive->vehicle_number ?: '—')."\n"
            .'*Total Returned Qty:* '.number_format((float) $receive->total_quantity, 2)."\n"
            .'*Rejected Qty:* '.number_format((float) $receive->total_rejected_qty, 2)."\n"
            .'*Status:* '.$receive->status."\n"
            .'*Receiving Godown:* '.($receive->godown ?: 'Sumit Shuttering Store');

        return 'https://api.whatsapp.com/send?phone='.$phone.'&text='.rawurlencode($msg);
    }
}
