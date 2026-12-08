@extends('layouts.admin')

@section('title', 'Issue To Client - Vouchers & Challans')
@section('page_title', 'Issue To Client')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Issue To Client</li>
@endsection

@section('actions')
    <a href="{{ route('admin.issue-to-client.create') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>New Issue To Client</span>
    </a>
@endsection

@section('content')
    <!-- Top Inventory KPI Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL ISSUES</div>
                    <div class="h4 mb-0 fw-bold text-dark">{{ number_format($metrics['total_issues']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">All Time Challans</div>
                </div>
                <div class="rounded-3 bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-truck fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL QTY DISPATCHED</div>
                    <div class="h4 mb-0 fw-bold text-success">{{ number_format((float) $metrics['total_qty_issued'], 2) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Items Dispatched</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-boxes fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">DISPATCHED ORDERS</div>
                    <div class="h4 mb-0 fw-bold text-dark">{{ number_format($metrics['dispatched_count']) }}</div>
                    <div class="small text-success mt-1 font-monospace"><i class="bi bi-check-circle me-1"></i>Active Delivery</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-check2-all fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">CLIENTS SERVED</div>
                    <div class="h4 mb-0 fw-bold text-dark">{{ number_format($metrics['active_clients_served']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Registered Entities</div>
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
                <i class="bi bi-truck text-primary"></i> All Client Issue Vouchers / Challans
            </h6>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table id="issuesDataTable" class="table table-erp table-hover align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th style="width: 150px;">Issue No</th>
                            <th style="width: 110px;">Date</th>
                            <th>Client &amp; Site Address</th>
                            <th style="width: 140px;">Vehicle</th>
                            <th class="text-end" style="width: 110px;">Total Qty</th>
                            <th class="text-end" style="width: 120px;">Net Amt</th>
                            <th style="width: 110px;">Status</th>
                            <th class="text-end" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    @include('layouts.partials.delete-modal')
    @include('admin.issue-to-client.partials.modals')
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#issuesDataTable').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            ajax: {
                url: '{{ route('admin.issue-to-client.index') }}',
                type: 'GET'
            },
            order: [[0, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'issue_no', name: 'issue_no' },
                { data: 'date', name: 'date' },
                { data: 'client', name: 'client' },
                { data: 'vehicle', name: 'vehicle_number', orderable: false },
                { data: 'quantity', name: 'total_quantity', className: 'text-end' },
                { data: 'net_amount', name: 'net_amount', className: 'text-end' },
                { data: 'status', name: 'status', orderable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search by Issue #, Client, Vehicle, Godown...",
                lengthMenu: "Show _MENU_ entries",
                processing: '<div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div> Loading issues...',
                emptyTable: "No client issue records created yet.",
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

    function downloadIssuePdfFromRow(e, el, streamUrl, filename) {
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
