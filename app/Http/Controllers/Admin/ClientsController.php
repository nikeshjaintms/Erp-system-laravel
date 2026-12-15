<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\StoreClientRequest;
use App\Http\Requests\Clients\UpdateClientRequest;
use App\Models\clients;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = trim((string) $request->input('search.value', ''));

            $query = clients::query();
            $totalRecords = clients::count();

            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('client_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('gst_number', 'like', "%{$search}%");
                });
            }

            $filteredRecords = $query->count();

            // Orderable columns
            $columns = [
                0 => 'id',
                1 => 'client_code',
                2 => 'name',
                3 => 'phone',
                4 => 'gst_number',
                5 => 'permanent_address',
            ];

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            $clients = $query->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length)
                ->get();

            $data = [];
            foreach ($clients as $index => $client) {
                $srNo = $start + $index + 1;

                $codeHtml = $client->client_code
                    ? '<span class="badge bg-secondary-subtle text-dark border border-secondary-subtle font-monospace">'.e($client->client_code).'</span>'
                    : '<span class="text-muted small">—</span>';

                $detailsHtml = '
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon primary p-2 rounded" style="width: 38px; height: 38px; font-size: 1rem; flex-shrink: 0;">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">'.e($client->name).'</div>
                            <span class="text-muted small"><i class="bi bi-envelope me-1"></i>'.e($client->email).'</span>
                        </div>
                    </div>';

                $contactHtml = $client->phone
                    ? '<span class="text-dark small font-monospace"><i class="bi bi-telephone me-1 text-muted"></i>'.e($client->phone).'</span>'
                    : '<span class="text-muted small">—</span>';

                $gstHtml = $client->gst_number
                    ? '<span class="badge bg-light text-dark border font-monospace">'.e($client->gst_number).'</span>'
                    : '<span class="text-muted small">—</span>';

                $addressesHtml = '<div class="small">';
                if ($client->site_address) {
                    $addressesHtml .= '<div><span class="text-muted fw-semibold">Site:</span> '.e(Str::limit($client->site_address, 35)).'</div>';
                }
                if ($client->permanent_address) {
                    $addressesHtml .= '<div class="text-muted"><span class="fw-semibold">Office:</span> '.e(Str::limit($client->permanent_address, 35)).'</div>';
                }
                if (! $client->site_address && ! $client->permanent_address) {
                    $addressesHtml .= '<span class="text-muted">—</span>';
                }
                $addressesHtml .= '</div>';

                $editUrl = route('admin.clients.edit', $client);
                $destroyUrl = route('admin.clients.destroy', $client);

                $actionsHtml = '
                    <div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
                        <a href="'.$editUrl.'" class="action-icon text-muted hover-primary" title="Edit Client" data-bs-toggle="tooltip">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" 
                                class="action-icon border-0 bg-transparent p-0 text-danger hover-danger" 
                                title="Delete Client" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteConfirmModal" 
                                data-action="'.$destroyUrl.'" 
                                data-name="'.e($client->name).'" 
                                data-type="Client">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>';

                $data[] = [
                    'id' => '<span class="font-monospace text-muted small fw-semibold">'.$srNo.'</span>',
                    'client_code' => $codeHtml,
                    'name' => $detailsHtml,
                    'phone' => $contactHtml,
                    'gst_number' => $gstHtml,
                    'address' => $addressesHtml,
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

        return view('admin.clients.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $suggestedCode = clients::generateNextCode();

        return view('admin.clients.create', compact('suggestedCode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request): RedirectResponse
    {
        $client = clients::create($request->validated());

        return redirect()
            ->route('admin.clients.index')
            ->with('success', "Client '{$client->name}' registered successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(clients $client): View
    {
        return view('admin.clients.edit', compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(clients $client): View
    {
        return view('admin.clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, clients $client): RedirectResponse
    {
        $client->update($request->validated());

        return redirect()
            ->route('admin.clients.index')
            ->with('success', "Client '{$client->name}' updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(clients $client): RedirectResponse
    {
        if (
            $client->clientIssues()->exists()
            || $client->clientReceives()->exists()
            || $client->workOrders()->exists()
            || $client->quotations()->exists()
            || $client->billingInvoices()->exists()
            || $client->billingNotes()->exists()
        ) {
            return redirect()
                ->route('admin.clients.index')
                ->with('error', "Cannot delete '{$client->name}' because quotations, work orders, challans, or invoices are linked to this client.");
        }

        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client removed successfully.');
    }
}
