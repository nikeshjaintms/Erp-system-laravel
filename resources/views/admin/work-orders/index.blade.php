@extends('layouts.admin')

@section('title', 'Work Orders - Hire & Tonnage Master')
@section('page_title', 'Work Orders')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Work Orders</li>
@endsection

@section('actions')
    <a href="{{ route('admin.work-orders.create') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>New Work Order</span>
    </a>
@endsection

@section('content')
    <!-- Top KPI Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL WORK ORDERS</div>
                    <div class="h4 mb-0 fw-bold text-dark">{{ number_format($metrics['total_count']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">All Active &amp; Closed</div>
                </div>
                <div class="rounded-3 bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-file-earmark-text fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">ACTIVE ORDERS</div>
                    <div class="h4 mb-0 fw-bold text-success">{{ number_format($metrics['active_count']) }}</div>
                    <div class="small text-success mt-1 font-monospace"><i class="bi bi-check-circle me-1"></i>In Execution</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-play-circle fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">COMPLETED ORDERS</div>
                    <div class="h4 mb-0 fw-bold text-info">{{ number_format($metrics['completed_count']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Successfully Billed</div>
                </div>
                <div class="rounded-3 bg-info-subtle text-info p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-check2-all fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">CANCELLED ORDERS</div>
                    <div class="h4 mb-0 fw-bold text-danger">{{ number_format($metrics['cancelled_count']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Inactive / Voided</div>
                </div>
                <div class="rounded-3 bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-x-circle fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card card-erp shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-ruled text-primary"></i> Work Order Register &amp; Tonnage Rates
            </h6>
            <a href="{{ route('admin.work-orders.create') }}" class="btn btn-outline-primary btn-sm rounded-pill">
                <i class="bi bi-plus-circle me-1"></i> Create Work Order
            </a>
        </div>

        <div class="p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 w-100" id="workOrdersTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="text-center">#</th>
                            <th style="width: 130px;">WO No</th>
                            <th style="width: 105px;">Date</th>
                            <th>Client &amp; Contact</th>
                            <th>Godown / Store</th>
                            <th class="text-center" style="width: 70px;">Items</th>
                            <th class="text-end" style="width: 95px;">Total Qty</th>
                            <th class="text-end" style="width: 125px;">Final Total</th>
                            <th class="text-end" style="width: 110px;">Tonnage Rate</th>
                            <th style="width: 140px;">Validity</th>
                            <th class="text-center" style="width: 90px;">Status</th>
                            <th class="text-end" style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Custom Modal for Work Order Action (No Native Popups) -->
    <div class="modal fade" id="workOrderActionModal" tabindex="-1" aria-labelledby="workOrderActionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="workOrderActionModalLabel">
                        <i id="actionModalIcon" class="bi bi-question-circle text-primary"></i>
                        <span id="actionModalTitle">Confirm Action</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="text-muted mb-0" id="actionModalMessage">Are you sure you want to proceed?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <form id="workOrderActionForm" method="POST" action="">
                        @csrf
                        <input type="hidden" name="_method" id="actionFormMethod" value="POST">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="actionModalSubmitBtn">Confirm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin-assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
    <style>
        #workOrdersTable thead th {
            font-size: 0.8125rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 600;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('admin-assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin-assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var table = $('#workOrdersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.work-orders.index') }}",
                columns: [
                    { 
                        data: 'id', 
                        name: 'id', 
                        orderable: false, 
                        searchable: false, 
                        className: 'text-center font-monospace text-muted',
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { 
                        data: 'work_order_no', 
                        name: 'work_order_no',
                        render: function(data, type, row) {
                            var url = row.show_url || ('/admin/work-orders/' + (row.wo_id || row.id));
                            return '<a href="' + url + '" class="fw-bold font-monospace text-primary text-decoration-none">' + data + '</a>';
                        }
                    },
                    { data: 'date', name: 'date', className: 'font-monospace small' },
                    { 
                        data: 'client_name', 
                        name: 'client.name',
                        render: function(data, type, row) {
                            return '<div class="fw-semibold text-dark">' + data + '</div>' + 
                                   '<div class="text-muted small font-monospace"><i class="bi bi-telephone me-1"></i>' + row.client_phone + '</div>';
                        }
                    },
                    { 
                        data: 'godown', 
                        name: 'godown',
                        render: function(data) {
                            return '<span class="badge bg-light text-dark border">' + data + '</span>';
                        }
                    },
                    { data: 'items_count', name: 'items_count', className: 'text-center font-monospace' },
                    { data: 'total_quantity', name: 'total_quantity', className: 'text-end font-monospace fw-bold' },
                    { data: 'final_total', name: 'final_total', className: 'text-end font-monospace text-primary fw-bold' },
                    { data: 'tonnage_rate', name: 'tonnage_rate', className: 'text-end font-monospace' },
                    { 
                        data: 'validity', 
                        name: 'validity_from_date',
                        render: function(data) {
                            if (data === 'No Expiry') {
                                return '<span class="text-muted small">No Expiry</span>';
                            }
                            return '<span class="badge bg-secondary-subtle text-secondary font-monospace">' + data + '</span>';
                        }
                    },
                    { 
                        data: 'status', 
                        name: 'status',
                        className: 'text-center',
                        render: function(data) {
                            if (data === 'Active') {
                                return '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">Active</span>';
                            } else if (data === 'Completed') {
                                return '<span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2 py-1">Completed</span>';
                            } else {
                                return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">Cancelled</span>';
                            }
                        }
                    },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
                ],
                order: [[0, 'desc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search WO, client, godown...",
                    paginate: {
                        next: '<i class="bi bi-chevron-right"></i>',
                        previous: '<i class="bi bi-chevron-left"></i>'
                    }
                },
                drawCallback: function() {
                    $('[data-bs-toggle="tooltip"]').tooltip();
                }
            });

            // Action Modal setup
            var actionModal = document.getElementById('workOrderActionModal');
            if (actionModal) {
                actionModal.addEventListener('show.bs.modal', function(event) {
                    var button = event.relatedTarget;
                    var action = button.getAttribute('data-action');
                    var method = button.getAttribute('data-method') || 'POST';
                    var title = button.getAttribute('data-title');
                    var message = button.getAttribute('data-message');
                    var theme = button.getAttribute('data-theme') || 'primary';
                    var icon = button.getAttribute('data-icon') || 'bi-question-circle';
                    var btnText = button.getAttribute('data-btn-text') || 'Confirm';

                    document.getElementById('workOrderActionForm').setAttribute('action', action);
                    document.getElementById('actionFormMethod').value = method;
                    document.getElementById('actionModalTitle').textContent = title;
                    document.getElementById('actionModalMessage').innerHTML = message;

                    var iconElem = document.getElementById('actionModalIcon');
                    iconElem.className = 'bi ' + icon + ' text-' + theme;

                    var submitBtn = document.getElementById('actionModalSubmitBtn');
                    submitBtn.className = 'btn btn-' + theme;
                    submitBtn.textContent = btnText;
                });
            }
        });
    </script>
@endpush
