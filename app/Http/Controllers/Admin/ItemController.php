<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\ItemDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Items\StoreItemRequest;
use App\Http\Requests\Items\UpdateItemRequest;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct(
        protected ItemService $itemService
    ) {}

    /**
     * Display a listing of items.
     */
    public function index(Request $request): View|JsonResponse
    {
        Gate::authorize('viewAny', Item::class);

        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));

            $query = Item::query();
            $totalRecords = Item::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('item_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            }

            $filteredRecords = $query->count();

            // Column map for orderable columns
            $columns = [
                0 => 'id',
                1 => 'item_code',
                2 => 'name',
                3 => 'current_stock',
                4 => 'is_active',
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

                $detailsHtml = '
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon primary p-2 rounded" style="width: 38px; height: 38px; font-size: 1rem; flex-shrink: 0;">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">'.e($item->name).'</div>
                            <span class="font-monospace small text-muted">ID: #'.$item->id.'</span>
                        </div>
                    </div>';

                $codeHtml = '<span class="badge bg-secondary-subtle text-dark border border-secondary-subtle font-monospace">'.e($item->item_code).'</span>';

                $stockClass = ((float) $item->current_stock <= (float) $item->reorder_level) ? 'text-danger' : 'text-success';
                $stockHtml = '
                    <div class="text-end">
                        <span class="fw-bold '.$stockClass.'">'.number_format((float) $item->current_stock, 2).' '.e($item->unit).'</span>
                    </div>';

                $statusBadge = $item->is_active
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Active</span>'
                    : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">Inactive</span>';

                $toggleUrl = route('admin.items.toggle-status', $item);
                $csrfToken = csrf_token();
                $toggleTitle = $item->is_active ? 'Deactivate' : 'Activate';
                $toggleIcon = $item->is_active ? 'bi-toggle-on text-success' : 'bi-toggle-off text-muted';
                $historyUrl = route('admin.stock.history', $item);
                $adjustUrl = route('admin.stock.adjust.form', $item);
                $editUrl = route('admin.items.edit', $item);
                $destroyUrl = route('admin.items.destroy', $item);

                $actionsHtml = '
                    <div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
                        <a href="'.$historyUrl.'" class="action-icon text-primary" title="Stock Movement Ledger" data-bs-toggle="tooltip">
                            <i class="bi bi-clock-history"></i>
                        </a>
                        <a href="'.$adjustUrl.'" class="action-icon text-cyan" title="Stock Adjustment" data-bs-toggle="tooltip">
                            <i class="bi bi-plus-slash-minus"></i>
                        </a>
                        <a href="'.$editUrl.'" class="action-icon text-muted hover-primary" title="Edit Item" data-bs-toggle="tooltip">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="'.$toggleUrl.'" method="POST" class="d-inline m-0 p-0">
                            <input type="hidden" name="_token" value="'.$csrfToken.'">
                            <input type="hidden" name="_method" value="PATCH">
                            <button type="submit" class="action-icon border-0 bg-transparent p-0 '.($item->is_active ? 'text-success' : 'text-muted').'" title="'.$toggleTitle.'" data-bs-toggle="tooltip">
                                <i class="bi '.$toggleIcon.'"></i>
                            </button>
                        </form>
                        <button type="button" 
                                class="action-icon border-0 bg-transparent p-0 text-danger hover-danger" 
                                title="Delete Item" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteConfirmModal" 
                                data-action="'.$destroyUrl.'" 
                                data-name="'.e($item->name).' ('.e($item->item_code).')" 
                                data-type="Item">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>';

                $data[] = [
                    'id' => '<span class="font-monospace text-muted small fw-semibold">'.$srNo.'</span>',
                    'item_code' => $codeHtml,
                    'name' => $detailsHtml,
                    'current_stock' => $stockHtml,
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

        $metrics = $this->itemService->getInventoryMetrics();

        return view('admin.items.index', compact('metrics'));
    }

    /**
     * Show the form for creating a new item.
     */
    public function create(): View
    {
        Gate::authorize('create', Item::class);

        return view('admin.items.create');
    }

    /**
     * Store a newly created item in storage.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $item = $this->itemService->createItem(ItemDTO::fromRequest($request));

        return redirect()
            ->route('admin.items.index')
            ->with('success', "Item {$item->item_code} ({$item->name}) registered successfully.");
    }

    /**
     * Display the specified item.
     */
    public function show(Item $item): RedirectResponse
    {
        Gate::authorize('view', $item);

        return redirect()->route('admin.stock.history', $item);
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(Item $item): View
    {
        Gate::authorize('update', $item);

        return view('admin.items.edit', compact('item'));
    }

    /**
     * Update the specified item in storage.
     */
    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $this->itemService->updateItem($item, ItemDTO::fromRequest($request));

        return redirect()
            ->route('admin.items.index')
            ->with('success', "Item {$item->item_code} updated successfully.");
    }

    /**
     * Delete the specified item.
     */
    public function destroy(Item $item): RedirectResponse
    {
        Gate::authorize('delete', $item);

        $code = $item->item_code;
        $name = $item->name;

        try {
            $this->itemService->deleteItem($item);
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('admin.items.index')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', "Item {$code} ({$name}) deleted successfully.");
    }

    /**
     * Toggle active/inactive status for the specified item.
     */
    public function toggleStatus(Item $item): RedirectResponse
    {
        Gate::authorize('update', $item);

        $updated = $this->itemService->toggleActive($item);
        $statusMsg = $updated->is_active ? 'activated' : 'deactivated';

        return redirect()
            ->route('admin.items.index')
            ->with('success', "Item {$item->item_code} {$statusMsg} successfully.");
    }
}
