<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdjustmentDirection;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\AddStockRequest;
use App\Http\Requests\Stock\AdjustStockRequest;
use App\Models\Item;
use App\Services\ItemService;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use InvalidArgumentException;

class StockController extends Controller
{
    public function __construct(
        protected StockService $stockService,
        protected ItemService $itemService
    ) {}

    /**
     * Display current stock balances across all items.
     */
    public function index(Request $request): View|JsonResponse
    {
        Gate::authorize('viewAny', Item::class);

        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));
            $status = trim((string) $request->input('status', ''));

            $query = Item::query();
            $totalRecords = Item::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('item_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            }

            if ($status === 'low_stock') {
                $query->whereRaw('current_stock > 0 AND current_stock <= reorder_level');
            } elseif ($status === 'out_of_stock') {
                $query->where('current_stock', '<=', 0);
            } elseif ($status === 'active') {
                $query->where('is_active', true);
            }

            $filteredRecords = $query->count();

            // Orderable columns map
            $columns = [
                0 => 'id',
                1 => 'item_code',
                2 => 'name',
                4 => 'current_stock',
                5 => 'cost_price',
                6 => 'is_active',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $items = $query->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length)
                ->get();

            $data = [];
            foreach ($items as $index => $item) {
                $srNo = $start + $index + 1;
                $current = (float) $item->current_stock;
                $reorder = (float) $item->reorder_level;
                $ratio = $reorder > 0 ? min(100, max(5, ($current / ($reorder * 2)) * 100)) : 100;
                $progressClass = $current <= 0 ? 'bg-danger' : ($current <= $reorder ? 'bg-warning' : 'bg-success');

                $codeHtml = '<span class="badge bg-secondary-subtle text-dark border border-secondary-subtle font-monospace">'.e($item->item_code).'</span>';

                $productHtml = '
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon primary p-2 rounded" style="width: 38px; height: 38px; font-size: 1rem; flex-shrink: 0;">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div>
                            <a href="'.route('admin.stock.history', $item).'" class="fw-bold text-decoration-none text-dark">
                                '.e($item->name).'
                            </a>
                            <div class="font-monospace small text-muted">ID: #'.$item->id.'</div>
                        </div>
                    </div>';

                $thresholdHtml = '
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold">'.number_format($current, 2).' '.e($item->unit).'</span>
                        <span class="text-muted">Min: '.number_format($reorder, 2).'</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar '.$progressClass.'" role="progressbar" style="width: '.$ratio.'%;"></div>
                    </div>';

                $currentClass = $current <= $reorder ? 'text-danger' : 'text-dark';
                $balanceHtml = '<div class="text-end font-monospace fw-bold '.$currentClass.'">'.number_format($current, 2).' '.e($item->unit).'</div>';

                $invValueHtml = '<div class="text-end font-monospace text-muted">$'.number_format($current * (float) $item->cost_price, 2).'</div>';

                if ($item->stock_status === 'In Stock') {
                    $statusHtml = '<span class="badge-erp success"><span class="badge-erp-dot"></span> In Stock</span>';
                } elseif ($item->stock_status === 'Low Stock') {
                    $statusHtml = '<span class="badge-erp warning"><span class="badge-erp-dot"></span> Low Stock</span>';
                } elseif ($item->stock_status === 'Critical') {
                    $statusHtml = '<span class="badge-erp danger"><span class="badge-erp-dot"></span> Critical</span>';
                } else {
                    $statusHtml = '<span class="badge bg-secondary text-white px-2 py-1 rounded-pill small">Out of Stock</span>';
                }

                $adjustUrl = route('admin.stock.adjust.form', $item);
                $historyUrl = route('admin.stock.history', $item);

                $actionsHtml = '
                    <div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
                        <button type="button" 
                                class="action-icon text-success hover-success border-0 bg-transparent p-0" 
                                title="Add Stock / Inward" 
                                data-bs-toggle="modal" 
                                data-bs-target="#addStockModal"
                                data-item-id="'.$item->id.'"
                                data-item-name="'.e($item->name).'"
                                data-item-code="'.e($item->item_code).'"
                                data-current-stock="'.number_format($current, 2).'"
                                data-unit="'.e($item->unit).'">
                            <i class="bi bi-box-arrow-in-down"></i>
                        </button>
                        <a href="'.$adjustUrl.'" class="action-icon text-cyan" title="Quick Stock Adjustment" data-bs-toggle="tooltip">
                            <i class="bi bi-plus-slash-minus"></i>
                        </a>
                        <a href="'.$historyUrl.'" class="action-icon text-primary" title="View Stock Movement Ledger" data-bs-toggle="tooltip">
                            <i class="bi bi-clock-history"></i>
                        </a>
                    </div>';

                $data[] = [
                    'id' => '<span class="font-monospace text-muted small fw-semibold">'.$srNo.'</span>',
                    'item_code' => $codeHtml,
                    'name' => $productHtml,
                    'threshold' => $thresholdHtml,
                    'current_stock' => $balanceHtml,
                    'value' => $invValueHtml,
                    'status' => $statusHtml,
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

        $metrics = $this->itemService->getInventoryMetrics();
        $allItems = Item::where('is_active', true)->orderBy('name')->get(['id', 'item_code', 'name', 'unit', 'current_stock']);

        return view('admin.stock.index', compact('metrics', 'allItems'));
    }

    /**
     * Store a new stock addition (Goods Inward / Receipt).
     */
    public function storeAddStock(AddStockRequest $request): RedirectResponse
    {
        Gate::authorize('viewAny', Item::class);

        $item = Item::findOrFail($request->validated('item_id'));
        Gate::authorize('adjustStock', $item);

        $quantity = (float) $request->validated('quantity');
        $typeString = $request->validated('type', 'received');
        $movementType = match ($typeString) {
            'returned' => StockMovementType::Returned,
            'adjustment' => StockMovementType::Adjustment,
            default => StockMovementType::Received,
        };

        $reference = $request->validated('reference_no') ? 'Ref: '.$request->validated('reference_no').' | ' : '';
        $remarks = trim($reference.($request->validated('remarks') ?? 'New Stock Entry'));

        $godownId = $request->validated('godown_id') ? (int) $request->validated('godown_id') : null;

        try {
            $this->stockService->postMovement(
                item: $item,
                type: $movementType,
                quantity: $quantity,
                remarks: $remarks,
                reference: null,
                userId: auth()->id(),
                adjustmentDirection: $movementType === StockMovementType::Adjustment ? AdjustmentDirection::Increase : null,
                godownId: $godownId
            );

            return redirect()
                ->route('admin.stock.index')
                ->with('success', "Successfully added {$quantity} {$item->unit} to '{$item->name}' ({$item->item_code}). New balance: {$item->fresh()->current_stock} {$item->unit}.");
        } catch (InsufficientStockException|InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => $e->getMessage()]);
        }
    }

    /**
     * Display full movement history for a specific item.
     */
    public function history(Request $request, Item $item): View
    {
        Gate::authorize('view', $item);

        $filters = $request->only(['type', 'date_from', 'date_to']);
        $movements = $this->stockService->getMovementHistory($item, $filters);

        return view('admin.stock.history', compact('item', 'movements', 'filters'));
    }

    /**
     * Show the stock adjustment form for an item.
     */
    public function adjust(Item $item): View
    {
        Gate::authorize('adjustStock', $item);

        return view('admin.stock.adjust', compact('item'));
    }

    /**
     * Process stock adjustment.
     */
    public function storeAdjustment(AdjustStockRequest $request, Item $item): RedirectResponse
    {
        Gate::authorize('adjustStock', $item);

        try {
            $this->stockService->adjustStock(
                item: $item,
                newQuantity: (float) $request->validated('new_quantity'),
                reason: (string) $request->validated('reason')
            );

            return redirect()
                ->route('admin.stock.history', $item)
                ->with('success', "Stock balance for {$item->item_code} adjusted successfully to {$request->validated('new_quantity')} {$item->unit}.");
        } catch (InsufficientStockException|InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['new_quantity' => $e->getMessage()]);
        }
    }
}
