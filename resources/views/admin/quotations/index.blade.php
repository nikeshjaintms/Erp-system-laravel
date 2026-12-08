@extends('layouts.admin')

@section('title', 'Quotations - Shuttering Quotation Register')
@section('page_title', 'Quotations')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Quotations</li>
@endsection

@section('actions')
    <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>New Quotation</span>
    </a>
@endsection

@section('content')
    <!-- Top KPI Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL QUOTATIONS</div>
                    <div class="h4 mb-0 fw-bold text-dark">{{ number_format($metrics['total_count']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">All Generated Quotes</div>
                </div>
                <div class="rounded-3 bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-file-earmark-check fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">PENDING QUOTES</div>
                    <div class="h4 mb-0 fw-bold text-warning-emphasis">{{ number_format($metrics['pending_count']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Awaiting Approval</div>
                </div>
                <div class="rounded-3 bg-warning-subtle text-warning p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">APPROVED QUOTES</div>
                    <div class="h4 mb-0 fw-bold text-success">{{ number_format($metrics['approved_count']) }}</div>
                    <div class="small text-success mt-1 font-monospace"><i class="bi bi-check-circle me-1"></i>Confirmed</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-check2-all fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">CANCELLED</div>
                    <div class="h4 mb-0 fw-bold text-danger">{{ number_format($metrics['cancelled_count']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Voided Quotes</div>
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
                <i class="bi bi-file-earmark-check text-primary"></i> Shuttering Quotations Register
            </h6>
            <a href="{{ route('admin.quotations.create') }}" class="btn btn-outline-primary btn-sm rounded-pill">
                <i class="bi bi-plus-circle me-1"></i> Create Quotation
            </a>
        </div>

        <div class="p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 w-100" id="quotationsTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="text-center">#</th>
                            <th style="width: 120px;">Quotation No.</th>
                            <th style="width: 110px;">Date</th>
                            <th>Name of Contractor / Party</th>
                            <th class="text-center" style="width: 70px;">Items</th>
                            <th class="text-end" style="width: 120px;">Rental Amt</th>
                            <th class="text-end" style="width: 120px;">Security Amt</th>
                            <th class="text-end" style="width: 110px;">Total Weight</th>
                            <th class="text-end" style="width: 125px;">Grand Total</th>
                            <th class="text-center" style="width: 95px;">Status</th>
                            <th class="text-end" style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Action Modal -->
    <div class="modal fade" id="quotationActionModal" tabindex="-1" aria-labelledby="quotationActionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="quotationActionModalLabel">
                        <i id="actionModalIcon" class="bi bi-question-circle text-primary"></i>
                        <span id="actionModalTitle">Confirm Action</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="text-muted mb-0" id="actionModalMessage">Are you sure you want to proceed?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <form id="quotationActionForm" method="POST" action="">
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
        #quotationsTable thead th {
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
            $('#quotationsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.quotations.index') }}",
                columns: [
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        className: 'text-center font-monospace text-muted',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'quotation_no',
                        name: 'quotation_no',
                        render: function(data, type, row) {
                            return '<a href="' + row.show_url + '" class="fw-bold font-monospace text-primary text-decoration-none">' + data + '</a>';
                        }
                    },
                    { data: 'date', name: 'date', className: 'font-monospace small' },
                    {
                        data: 'contractor_name',
                        name: 'contractor_name',
                        render: function(data, type, row) {
                            return '<div class="fw-semibold text-dark">' + data + '</div>' +
                                   '<div class="text-muted small font-monospace"><i class="bi bi-telephone me-1"></i>' + row.client_phone + '</div>';
                        }
                    },
                    { data: 'items_count', name: 'items_count', orderable: false, searchable: false, className: 'text-center font-monospace' },
                    { data: 'total_rental_amt', name: 'total_rental_amt', className: 'text-end font-monospace' },
                    { data: 'total_security_amt', name: 'total_security_amt', className: 'text-end font-monospace' },
                    { data: 'total_weight', name: 'total_weight', className: 'text-end font-monospace' },
                    { data: 'grand_total', name: 'grand_total', className: 'text-end font-monospace text-primary fw-bold' },
                    {
                        data: 'status',
                        name: 'status',
                        className: 'text-center',
                        render: function(data) {
                            if (data === 'Approved') {
                                return '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">Approved</span>';
                            } else if (data === 'Pending') {
                                return '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1">Pending</span>';
                            } else {
                                return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">' + data + '</span>';
                            }
                        }
                    },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
                ],
                order: [[0, 'desc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search quotation no, contractor...",
                    paginate: {
                        next: '<i class="bi bi-chevron-right"></i>',
                        previous: '<i class="bi bi-chevron-left"></i>'
                    }
                },
                drawCallback: function() {
                    $('[data-bs-toggle="tooltip"]').tooltip();
                }
            });

            var actionModal = document.getElementById('quotationActionModal');
            if (actionModal) {
                actionModal.addEventListener('show.bs.modal', function(event) {
                    var button = event.relatedTarget;
                    document.getElementById('quotationActionForm').setAttribute('action', button.getAttribute('data-action'));
                    document.getElementById('actionFormMethod').value = button.getAttribute('data-method') || 'POST';
                    document.getElementById('actionModalTitle').textContent = button.getAttribute('data-title');
                    document.getElementById('actionModalMessage').innerHTML = button.getAttribute('data-message');
                    document.getElementById('actionModalIcon').className = 'bi ' + (button.getAttribute('data-icon') || 'bi-question-circle') + ' text-' + (button.getAttribute('data-theme') || 'primary');
                    var submitBtn = document.getElementById('actionModalSubmitBtn');
                    submitBtn.className = 'btn btn-' + (button.getAttribute('data-theme') || 'primary');
                    submitBtn.textContent = button.getAttribute('data-btn-text') || 'Confirm';
                });
            }
        });
    </script>
@endpush
