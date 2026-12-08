@extends('layouts.admin')

@section('title', 'Receive From Client - Material Return Ledger')
@section('page_title', 'Receive From Client')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Receive From Client</li>
@endsection

@section('actions')
    <a href="{{ route('admin.receive-from-client.create') }}" class="btn btn-primary-erp d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>New Receive Voucher</span>
    </a>
@endsection

@section('content')
    <!-- Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL RECEIVES</div>
                    <div class="h4 mb-0 fw-bold text-dark">{{ number_format($metrics['total_receives']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">All Return Challans</div>
                </div>
                <div class="rounded-3 bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-box-arrow-in-down fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL QTY RETURNED</div>
                    <div class="h4 mb-0 fw-bold text-success">{{ number_format((float) $metrics['total_qty_received'], 2) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Items Received Inward</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-boxes fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL REJECTED QTY</div>
                    <div class="h4 mb-0 fw-bold text-danger">{{ number_format((float) $metrics['total_rejected_qty'], 2) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Not Accepted To Stock</div>
                </div>
                <div class="rounded-3 bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-x-octagon fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">BREAKAGE / REPAIR CHARGE</div>
                    <div class="h4 mb-0 fw-bold text-dark font-monospace">₹{{ number_format((float) $metrics['total_breakage_amt'], 2) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Damaged / Repair Total</div>
                </div>
                <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-tools fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">CLIENTS ACTIVE</div>
                    <div class="h4 mb-0 fw-bold text-dark">{{ number_format($metrics['active_clients']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Returned Materials</div>
                </div>
                <div class="rounded-3 bg-info-subtle text-info p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-people fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Data Table Card -->
    <div class="card card-erp shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                <i class="bi bi-inbox text-primary"></i> All Client Inward Vouchers / Receives
            </h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table class="table table-hover align-middle w-100" id="receivesDataTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Receive No</th>
                            <th>Date</th>
                            <th>Client &amp; Site Address</th>
                            <th>Vehicle</th>
                            <th class="text-end">Returned Qty</th>
                            <th class="text-end">Rejected Qty</th>
                            <th class="text-end">Breakage/Repair</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    @include('layouts.partials.delete-modal')
    @include('admin.receive-from-client.partials.modals')
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#receivesDataTable').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            ajax: {
                url: '{{ route('admin.receive-from-client.index') }}',
                type: 'GET'
            },
            order: [[0, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'receive_no', name: 'receive_no' },
                { data: 'date', name: 'date' },
                { data: 'client', name: 'client' },
                { data: 'vehicle', name: 'vehicle_number', orderable: false },
                { data: 'quantity', name: 'total_quantity', className: 'text-end' },
                { data: 'rejected_qty', name: 'total_rejected_qty', className: 'text-end' },
                { data: 'cost', name: 'cost', className: 'text-end', orderable: false },
                { data: 'status', name: 'status', orderable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search by Receive #, Client, Vehicle, Godown...",
                lengthMenu: "Show _MENU_ entries",
                processing: '<div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div> Loading return vouchers...',
                emptyTable: "No material receive vouchers recorded yet.",
                zeroRecords: "No matching records found.",
                paginate: {
                    first: '<i class="bi bi-chevron-double-left"></i>',
                    previous: '<i class="bi bi-chevron-left me-1"></i> Prev',
                    next: 'Next <i class="bi bi-chevron-right ms-1"></i>',
                    last: '<i class="bi bi-chevron-double-right"></i>'
                }
            },
            drawCallback: function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        });
    });

    function downloadReceivePdfFromRow(e, el, streamUrl, filename) {
        if (e) e.preventDefault();
        const originalHtml = el.innerHTML;
        el.innerHTML = '<span class="spinner-border spinner-border-sm" style="width: 14px; height: 14px;" role="status"></span>';
        el.style.pointerEvents = 'none';

        fetch(streamUrl)
            .then(res => {
                if (!res.ok) throw new Error('Download failed');
                return res.blob();
            })
            .then(blob => {
                const blobUrl = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = blobUrl;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                setTimeout(() => {
                    window.URL.revokeObjectURL(blobUrl);
                    a.remove();
                }, 500);
                el.innerHTML = originalHtml;
                el.style.pointerEvents = 'auto';
            })
            .catch(err => {
                console.warn('Direct fallback:', err);
                window.location.href = el.getAttribute('href');
                el.innerHTML = originalHtml;
                el.style.pointerEvents = 'auto';
            });
    }
</script>
@endpush
