<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Godown\StoreGodownRequest;
use App\Http\Requests\Godown\UpdateGodownRequest;
use App\Models\Godown;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GodownController extends Controller
{
    /**
     * Display listing of all godowns / warehouses.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));

            $query = Godown::query();
            $totalRecords = Godown::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('incharge_name', 'like', "%{$search}%")
                        ->orWhere('contact_number', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            }

            $filteredRecords = $query->count();

            $columns = [
                0 => 'id',
                1 => 'name',
                2 => 'city',
                3 => 'incharge_name',
                4 => 'is_active',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $godowns = $query->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length)
                ->get();

            $data = [];
            foreach ($godowns as $index => $godown) {
                $srNo = $start + $index + 1;

                $nameHtml = '
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon primary p-2 rounded" style="width: 38px; height: 38px; font-size: 1rem; flex-shrink: 0;">
                            <i class="bi bi-buildings"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">'.e($godown->name).'</div>
                            <span class="badge bg-secondary-subtle text-secondary font-monospace small border">'.e($godown->code).'</span>
                        </div>
                    </div>';

                $locationHtml = '<div class="small">';
                if ($godown->city) {
                    $locationHtml .= '<div class="fw-semibold text-primary"><i class="bi bi-geo-alt me-1"></i>'.e($godown->city).'</div>';
                }
                if ($godown->address) {
                    $locationHtml .= '<div class="text-muted text-truncate" style="max-width: 280px;" title="'.e($godown->address).'">'.e($godown->address).'</div>';
                }
                if (! $godown->city && ! $godown->address) {
                    $locationHtml .= '<span class="text-muted">—</span>';
                }
                $locationHtml .= '</div>';

                $inchargeHtml = '<div class="small">';
                if ($godown->incharge_name) {
                    $inchargeHtml .= '<div class="fw-semibold text-dark"><i class="bi bi-person me-1 text-muted"></i>'.e($godown->incharge_name).'</div>';
                }
                if ($godown->contact_number) {
                    $inchargeHtml .= '<div class="text-muted font-monospace"><i class="bi bi-telephone me-1"></i>'.e($godown->contact_number).'</div>';
                }
                if (! $godown->incharge_name && ! $godown->contact_number) {
                    $inchargeHtml .= '<span class="text-muted">—</span>';
                }
                $inchargeHtml .= '</div>';

                $statusBadge = $godown->is_active
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Active</span>'
                    : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">Inactive</span>';

                $editUrl = route('admin.godowns.edit', $godown);
                $destroyUrl = route('admin.godowns.destroy', $godown);

                $actionsHtml = '
                    <div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
                        <a href="'.$editUrl.'" class="action-icon text-muted hover-primary" title="Edit Godown" data-bs-toggle="tooltip">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" 
                                class="action-icon border-0 bg-transparent p-0 text-muted hover-danger" 
                                title="Delete Godown" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteConfirmModal" 
                                data-action="'.$destroyUrl.'" 
                                data-name="'.e($godown->name).'" 
                                data-type="Godown">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>';

                $data[] = [
                    'id' => '<span class="font-monospace text-muted small fw-semibold">'.$srNo.'</span>',
                    'name' => $nameHtml,
                    'location' => $locationHtml,
                    'incharge' => $inchargeHtml,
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
            'total_godowns' => Godown::count(),
            'active_godowns' => Godown::where('is_active', true)->count(),
            'inactive_godowns' => Godown::where('is_active', false)->count(),
            'cities_served' => Godown::distinct('city')->whereNotNull('city')->count('city'),
        ];

        return view('admin.godowns.index', compact('metrics'));
    }

    /**
     * Show the form for creating a new godown.
     */
    public function create(): View
    {
        // Suggest next code: GDN-01
        $count = Godown::count() + 1;
        $suggestedCode = 'GDN-'.str_pad((string) $count, 2, '0', STR_PAD_LEFT);

        return view('admin.godowns.create', compact('suggestedCode'));
    }

    /**
     * Store a newly created godown in storage.
     */
    public function store(StoreGodownRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', true);

        $godown = Godown::create($validated);

        return redirect()
            ->route('admin.godowns.index')
            ->with('success', "Godown '{$godown->name}' created successfully.");
    }

    /**
     * Show the form for editing the specified godown.
     */
    public function edit(Godown $godown): View
    {
        return view('admin.godowns.edit', compact('godown'));
    }

    /**
     * Update the specified godown in storage.
     */
    public function update(UpdateGodownRequest $request, Godown $godown): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        $godown->update($validated);

        return redirect()
            ->route('admin.godowns.index')
            ->with('success', "Godown '{$godown->name}' updated successfully.");
    }

    /**
     * Remove the specified godown from storage.
     */
    public function destroy(Godown $godown): RedirectResponse
    {
        if (
            $godown->stockMovements()->exists()
            || $godown->itemStocks()->where('current_stock', '>', 0)->exists()
            || $godown->clientIssues()->exists()
            || $godown->clientReceives()->exists()
            || $godown->billingInvoices()->exists()
            || $godown->billingNotes()->exists()
            || $godown->workOrders()->exists()
            || $godown->quotations()->exists()
        ) {
            return redirect()
                ->route('admin.godowns.index')
                ->with('error', "Cannot delete '{$godown->name}' because stock movements or transactions are recorded against it. Set status to Inactive instead.");
        }

        $name = $godown->name;
        $godown->delete();

        return redirect()
            ->route('admin.godowns.index')
            ->with('success', "Godown '{$name}' deleted successfully.");
    }
}
