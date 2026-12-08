<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\WorkOrder\StoreWorkOrderRequest;
use App\Http\Requests\WorkOrder\UpdateWorkOrderRequest;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\WorkOrder;
use App\Models\WorkOrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    /**
     * Display listing of all work orders.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));

            $query = WorkOrder::with(['client', 'items']);
            $totalRecords = WorkOrder::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('work_order_no', 'like', "%{$search}%")
                        ->orWhere('godown', 'like', "%{$search}%")
                        ->orWhere('client_so_no', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            }

            $filteredRecords = $query->count();

            $columns = [
                0 => 'id',
                1 => 'work_order_no',
                2 => 'date',
                3 => 'client_id',
                4 => 'godown',
                7 => 'final_total',
                8 => 'tonnage_rate',
                10 => 'status',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $workOrders = $query->orderBy($orderColumn, $orderDir)
                ->skip($start)
                ->take($length)
                ->get();

            $data = [];
            foreach ($workOrders as $index => $wo) {
                $srNo = $start + $index + 1;
                $data[] = [
                    'id' => $srNo,
                    'wo_id' => $wo->id,
                    'show_url' => route('admin.work-orders.show', $wo),
                    'work_order_no' => $wo->work_order_no,
                    'date' => $wo->date ? $wo->date->format('d-M-Y') : '—',
                    'client_name' => $wo->client?->name ?? '—',
                    'client_phone' => $wo->client?->phone ?? '—',
                    'godown' => $wo->godown ?? 'SUMIT SHUTTERING STORE(GJ)',
                    'items_count' => $wo->items->count(),
                    'total_quantity' => number_format((float) $wo->items->sum('quantity'), 2),
                    'total' => '₹'.number_format((float) $wo->total_calculated, 2),
                    'gst_amount' => '₹'.number_format((float) $wo->gst_amount_calculated, 2),
                    'final_total' => '₹'.number_format((float) $wo->final_total_calculated, 2),
                    'tonnage_rate' => $wo->is_tonnage_rate_used ? '₹'.number_format($wo->tonnage_rate, 2) : '—',
                    'validity' => $wo->has_validity && $wo->validity_from_date && $wo->validity_to_date
                        ? $wo->validity_from_date->format('d/m/Y').' - '.$wo->validity_to_date->format('d/m/Y')
                        : 'No Expiry',
                    'status' => $wo->status,
                    'actions' => view('admin.work-orders.partials.actions', ['workOrder' => $wo])->render(),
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
            'total_count' => WorkOrder::count(),
            'active_count' => WorkOrder::where('status', 'Active')->count(),
            'completed_count' => WorkOrder::where('status', 'Completed')->count(),
            'cancelled_count' => WorkOrder::where('status', 'Cancelled')->count(),
        ];

        return view('admin.work-orders.index', compact('metrics'));
    }

    /**
     * Show form for creating a new work order.
     */
    public function create(): View
    {
        $latestWo = WorkOrder::orderBy('id', 'desc')->first();
        $nextNum = $latestWo ? ((int) preg_replace('/\D/', '', $latestWo->work_order_no) + 1) : 1;
        $nextWorkOrderNo = 'WO-'.str_pad($nextNum, 4, '0', STR_PAD_LEFT);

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

        return view('admin.work-orders.create', compact(
            'nextWorkOrderNo',
            'clientsList',
            'godownsList',
            'itemsList',
            'defaultDate'
        ));
    }

    /**
     * Store a freshly created work order.
     */
    public function store(StoreWorkOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $workOrder = DB::transaction(function () use ($validated) {
            $total = 0;
            $itemsToCreate = [];

            foreach ($validated['items'] as $itemData) {
                $days = isset($itemData['days']) && is_numeric($itemData['days']) ? (int) $itemData['days'] : 1;
                $effectiveDays = $days > 0 ? $days : 1;
                $quantity = (float) $itemData['quantity'];
                $hireRate = (float) $itemData['hire_rate'];
                $amount = isset($itemData['amount']) && is_numeric($itemData['amount']) && (float) $itemData['amount'] > 0
                    ? (float) $itemData['amount']
                    : round($quantity * $effectiveDays * $hireRate, 2);

                $total += $amount;

                $itemsToCreate[] = [
                    'item_id' => $itemData['item_id'] ?? null,
                    'item_code' => $itemData['item_code'],
                    'item_name' => $itemData['item_name'],
                    'days' => $effectiveDays,
                    'quantity' => $quantity,
                    'hire_rate' => $hireRate,
                    'amount' => $amount,
                ];
            }

            $gstRate = isset($validated['gst_rate']) && is_numeric($validated['gst_rate'])
                ? (float) $validated['gst_rate']
                : 18.00;
            $gstAmount = round($total * ($gstRate / 100), 2);
            $finalTotal = round($total + $gstAmount, 2);

            $wo = WorkOrder::create([
                'work_order_no' => $validated['work_order_no'],
                'date' => $validated['date'],
                'godown' => $validated['godown'],
                'godown_id' => $validated['godown_id'] ?? null,
                'client_id' => $validated['client_id'],
                'client_so_no' => $validated['client_so_no'] ?? null,
                'is_tonnage_rate_used' => ! empty($validated['is_tonnage_rate_used']),
                'tonnage_rate' => $validated['tonnage_rate'] ?? 0,
                'total' => $total,
                'gst_rate' => $gstRate,
                'gst_amount' => $gstAmount,
                'final_total' => $finalTotal,
                'has_validity' => ! empty($validated['has_validity']),
                'validity_from_date' => $validated['validity_from_date'] ?? null,
                'validity_to_date' => $validated['validity_to_date'] ?? null,
                'site_address' => $validated['site_address'] ?? null,
                'billing_address' => $validated['billing_address'] ?? null,
                'is_manual_address' => ! empty($validated['is_manual_address']),
                'manual_address' => $validated['manual_address'] ?? null,
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'] ?? 'Active',
                'created_by' => Auth::id(),
            ]);

            foreach ($itemsToCreate as $item) {
                $item['work_order_id'] = $wo->id;
                WorkOrderItem::create($item);
            }

            return $wo;
        });

        return redirect()->route('admin.work-orders.show', $workOrder)
            ->with('success', "Work Order #{$workOrder->work_order_no} created successfully.");
    }

    /**
     * Display the specified work order voucher.
     */
    public function show(WorkOrder $workOrder): View
    {
        $workOrder->load(['client', 'items.item', 'creator', 'godownModel']);

        return view('admin.work-orders.show', compact('workOrder'));
    }

    /**
     * Show form for editing an existing work order.
     */
    public function edit(WorkOrder $workOrder): View
    {
        $workOrder->load(['client', 'items']);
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

        return view('admin.work-orders.edit', compact(
            'workOrder',
            'clientsList',
            'godownsList',
            'itemsList'
        ));
    }

    /**
     * Update the specified work order.
     */
    public function update(UpdateWorkOrderRequest $request, WorkOrder $workOrder): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $workOrder) {
            $total = 0;
            $itemsToCreate = [];

            foreach ($validated['items'] as $itemData) {
                $days = isset($itemData['days']) && is_numeric($itemData['days']) ? (int) $itemData['days'] : 1;
                $effectiveDays = $days > 0 ? $days : 1;
                $quantity = (float) $itemData['quantity'];
                $hireRate = (float) $itemData['hire_rate'];
                $amount = isset($itemData['amount']) && is_numeric($itemData['amount']) && (float) $itemData['amount'] > 0
                    ? (float) $itemData['amount']
                    : round($quantity * $effectiveDays * $hireRate, 2);

                $total += $amount;

                $itemsToCreate[] = [
                    'item_id' => $itemData['item_id'] ?? null,
                    'item_code' => $itemData['item_code'],
                    'item_name' => $itemData['item_name'],
                    'days' => $effectiveDays,
                    'quantity' => $quantity,
                    'hire_rate' => $hireRate,
                    'amount' => $amount,
                ];
            }

            $gstRate = isset($validated['gst_rate']) && is_numeric($validated['gst_rate'])
                ? (float) $validated['gst_rate']
                : 18.00;
            $gstAmount = round($total * ($gstRate / 100), 2);
            $finalTotal = round($total + $gstAmount, 2);

            $workOrder->update([
                'work_order_no' => $validated['work_order_no'],
                'date' => $validated['date'],
                'godown' => $validated['godown'],
                'godown_id' => $validated['godown_id'] ?? null,
                'client_id' => $validated['client_id'],
                'client_so_no' => $validated['client_so_no'] ?? null,
                'is_tonnage_rate_used' => ! empty($validated['is_tonnage_rate_used']),
                'tonnage_rate' => $validated['tonnage_rate'] ?? 0,
                'total' => $total,
                'gst_rate' => $gstRate,
                'gst_amount' => $gstAmount,
                'final_total' => $finalTotal,
                'has_validity' => ! empty($validated['has_validity']),
                'validity_from_date' => $validated['validity_from_date'] ?? null,
                'validity_to_date' => $validated['validity_to_date'] ?? null,
                'site_address' => $validated['site_address'] ?? null,
                'billing_address' => $validated['billing_address'] ?? null,
                'is_manual_address' => ! empty($validated['is_manual_address']),
                'manual_address' => $validated['manual_address'] ?? null,
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'] ?? $workOrder->status,
            ]);

            // Re-sync items
            $workOrder->items()->delete();
            foreach ($itemsToCreate as $item) {
                $item['work_order_id'] = $workOrder->id;
                WorkOrderItem::create($item);
            }
        });

        return redirect()->route('admin.work-orders.show', $workOrder)
            ->with('success', "Work Order #{$workOrder->work_order_no} updated successfully.");
    }

    /**
     * Cancel or delete the work order.
     */
    public function destroy(WorkOrder $workOrder): RedirectResponse
    {
        $workOrder->update(['status' => 'Cancelled']);

        return redirect()->route('admin.work-orders.index')
            ->with('success', "Work Order #{$workOrder->work_order_no} marked as Cancelled.");
    }

    /**
     * Toggle status back to Active.
     */
    public function activate(WorkOrder $workOrder): RedirectResponse
    {
        $workOrder->update(['status' => 'Active']);

        return redirect()->route('admin.work-orders.show', $workOrder)
            ->with('success', "Work Order #{$workOrder->work_order_no} activated successfully.");
    }

    /**
     * Generate PDF view of the work order agreement.
     */
    public function pdf(WorkOrder $workOrder): Response
    {
        $workOrder->load(['client', 'items.item', 'godownModel']);

        $pdf = Pdf::loadView('admin.pdf.work-order', compact('workOrder'))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true);

        return $pdf->stream("WorkOrder-{$workOrder->work_order_no}.pdf");
    }

    /**
     * Fetch all work orders for a specific client (for auto-fetch & manual selection).
     * Defaults to pending (Active) work orders only.
     */
    public function byClient(Request $request, clients $client): JsonResponse
    {
        $status = $request->input('status', 'Active');

        $query = WorkOrder::with('items.item')->where('client_id', $client->id);

        if ($status === 'pending' || $status === 'Active') {
            $query->where('status', 'Active');
        } elseif ($status !== 'all') {
            $query->where('status', $status);
        }

        $workOrders = $query->orderBy('id', 'desc')->get();

        $latestActive = $workOrders->first();

        return response()->json([
            'success' => true,
            'client_id' => $client->id,
            'client_name' => $client->name,
            'latest_work_order_no' => $latestActive?->work_order_no ?? '',
            'latest_work_order' => $latestActive ? [
                'id' => $latestActive->id,
                'work_order_no' => $latestActive->work_order_no,
                'date' => $latestActive->date ? $latestActive->date->format('d-M-Y') : null,
                'status' => $latestActive->status,
                'godown' => $latestActive->godown,
                'client_so_no' => $latestActive->client_so_no,
                'validity_to_date' => $latestActive->validity_to_date?->format('Y-m-d'),
                'description' => $latestActive->description,
                'total_quantity' => (float) $latestActive->total_quantity,
                'total_calculated' => (float) $latestActive->total_calculated,
                'gst_rate' => (float) $latestActive->effective_gst_rate,
                'gst_amount' => (float) $latestActive->gst_amount_calculated,
                'final_total' => (float) $latestActive->final_total_calculated,
                'site_address' => $latestActive->site_address,
                'billing_address' => $latestActive->billing_address,
            ] : null,
            'work_orders' => $workOrders->map(function ($wo) {
                return [
                    'id' => $wo->id,
                    'work_order_no' => $wo->work_order_no,
                    'date' => $wo->date ? $wo->date->format('d-M-Y') : null,
                    'status' => $wo->status,
                    'godown' => $wo->godown,
                    'client_so_no' => $wo->client_so_no,
                    'validity_to_date' => $wo->validity_to_date?->format('Y-m-d'),
                    'description' => $wo->description,
                    'total_quantity' => (float) $wo->total_quantity,
                    'total_calculated' => (float) $wo->total_calculated,
                    'gst_rate' => (float) $wo->effective_gst_rate,
                    'gst_amount' => (float) $wo->gst_amount_calculated,
                    'final_total' => (float) $wo->final_total_calculated,
                    'is_tonnage_rate_used' => (bool) $wo->is_tonnage_rate_used,
                    'tonnage_rate' => $wo->is_tonnage_rate_used ? (float) $wo->tonnage_rate : null,
                    'site_address' => $wo->site_address,
                    'billing_address' => $wo->billing_address,
                    'items' => $wo->items->map(function ($it) {
                        return [
                            'item_id' => $it->item_id,
                            'item_code' => $it->item_code,
                            'item_name' => $it->item_name,
                            'days' => (int) ($it->days ?? 1),
                            'quantity' => (float) $it->quantity,
                            'hire_rate' => (float) $it->hire_rate,
                            'amount' => (float) $it->calculated_amount,
                            'current_stock' => (float) ($it->item?->current_stock ?? 0),
                        ];
                    })->values(),
                ];
            })->values(),
        ]);
    }
}
