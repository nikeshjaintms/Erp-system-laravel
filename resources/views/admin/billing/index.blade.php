@extends('layouts.admin')

@section('title', 'Billing & Invoices - Hire Charges')
@section('page_title', 'Billing & Invoices')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Finance</a></li>
    <li class="breadcrumb-item active" aria-current="page">Billing & Invoices</li>
@endsection

@section('actions')
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route('admin.credit-notes.index') }}" class="btn btn-outline-success btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-dash-circle"></i>
            <span>Credit Notes</span>
        </a>
        <a href="{{ route('admin.debit-notes.index') }}" class="btn btn-outline-warning text-dark btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-plus-circle"></i>
            <span>Debit Notes</span>
        </a>
        <a href="{{ route('admin.billing.create') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>New Bill</span>
        </a>
    </div>
@endsection

@section('content')
    <!-- Top KPI Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL INVOICES</div>
                    <div class="h4 mb-0 fw-bold text-dark">{{ number_format($metrics['total_invoices']) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Generated Bills</div>
                </div>
                <div class="rounded-3 bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-receipt fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TOTAL NET BILLED</div>
                    <div class="h4 mb-0 fw-bold text-success font-monospace">₹{{ number_format((float) $metrics['total_net_billed'], 2) }}</div>
                    <div class="small text-muted mt-1 font-monospace">Active Invoices Value</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-currency-rupee fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">TAXABLE AMOUNT</div>
                    <div class="h4 mb-0 fw-bold text-dark font-monospace">₹{{ number_format((float) $metrics['total_taxable_billed'], 2) }}</div>
                    <div class="small text-primary mt-1 font-monospace">Before GST / Taxes</div>
                </div>
                <div class="rounded-3 bg-info-subtle text-info p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-pie-chart fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <div class="text-muted small fw-medium mb-1">CANCELLED BILLS</div>
                    <div class="h4 mb-0 fw-bold text-danger">{{ number_format($metrics['total_cancelled']) }}</div>
                    <div class="small text-danger mt-1 font-monospace">Reversed / Zeroed</div>
                </div>
                <div class="rounded-3 bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-x-circle fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Data Table -->
    <div class="card-erp p-0 shadow-sm border-0">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-white" style="border-radius: 0.75rem 0.75rem 0 0;">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-receipt-cutoff text-primary fs-5"></i>
                <h6 class="mb-0 fw-bold text-dark">Hire Charges Invoices &amp; Bills</h6>
            </div>
            <a href="{{ route('admin.billing.create') }}" class="btn btn-outline-primary btn-sm rounded-pill">
                <i class="bi bi-plus-circle me-1"></i> Create Bill
            </a>
        </div>

        <div class="p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="billingTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 50px;">S.No</th>
                            <th>Bill No</th>
                            <th>Date</th>
                            <th>Client &amp; Site</th>
                            <th>Billing Period</th>
                            <th>Total Hire</th>
                            <th>Taxable Amt</th>
                            <th>Net Amt</th>
                            <th>Status</th>
                            <th style="width: 120px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- DataTables dynamic content -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('layouts.partials.delete-modal')
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin-assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
    <style>
        .action-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .hover-primary:hover { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
        .hover-danger:hover { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('admin-assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin-assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#billingTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.billing.index') }}",
                columns: [
                    { data: 'sr_no', name: 'id', className: 'text-center font-monospace text-muted' },
                    { data: 'bill_no', name: 'bill_no' },
                    { data: 'date', name: 'date', className: 'font-monospace small' },
                    { data: 'client', name: 'client.name' },
                    { data: 'period', name: 'from_date' },
                    { data: 'total_hire_amt', name: 'total_hire_amt', className: 'font-monospace' },
                    { data: 'taxable_amt', name: 'taxable_amt', className: 'font-monospace' },
                    { data: 'net_amt', name: 'net_amt', className: 'font-monospace' },
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
                ],
                order: [[0, 'desc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search bill no, client, godown...",
                    paginate: {
                        next: '<i class="bi bi-chevron-right"></i>',
                        previous: '<i class="bi bi-chevron-left"></i>'
                    }
                }
            });
        });
    </script>
@endpush
