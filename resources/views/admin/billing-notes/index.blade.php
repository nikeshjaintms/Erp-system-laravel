@extends('layouts.admin')

@php
    $lockedNoteType = $lockedNoteType ?? null;
    $isCreditPage = $lockedNoteType === 'Credit Note';
    $isDebitPage = $lockedNoteType === 'Debit Note';
    $pageHeading = $isCreditPage ? 'Credit Notes' : ($isDebitPage ? 'Debit Notes' : 'Credit & Debit Notes');
    $ajaxIndexUrl = $isCreditPage
        ? route('admin.credit-notes.index')
        : ($isDebitPage ? route('admin.debit-notes.index') : route('admin.billing-notes.index'));
@endphp

@section('title', $pageHeading . ' - Billing Adjustments')
@section('page_title', $pageHeading)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Finance</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.billing.index') }}">Billing &amp; Invoices</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $pageHeading }}</li>
@endsection

@section('actions')
    <div class="d-flex align-items-center gap-2 flex-wrap">
        @if ($isCreditPage)
            <a href="{{ route('admin.credit-notes.create') }}" class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-dash-circle"></i>
                <span>New Credit Note</span>
            </a>
            <a href="{{ route('admin.debit-notes.index') }}" class="btn btn-outline-warning text-dark btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-plus-circle"></i>
                <span>Debit Notes</span>
            </a>
        @elseif ($isDebitPage)
            <a href="{{ route('admin.debit-notes.create') }}" class="btn btn-warning btn-sm text-dark d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-plus-circle"></i>
                <span>New Debit Note</span>
            </a>
            <a href="{{ route('admin.credit-notes.index') }}" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-dash-circle"></i>
                <span>Credit Notes</span>
            </a>
        @else
            <a href="{{ route('admin.credit-notes.create') }}" class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-dash-circle"></i>
                <span>New Credit Note</span>
            </a>
            <a href="{{ route('admin.debit-notes.create') }}" class="btn btn-warning btn-sm text-dark d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-plus-circle"></i>
                <span>New Debit Note</span>
            </a>
        @endif
        <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-receipt"></i>
            <span>Invoices</span>
        </a>
    </div>
@endsection

@section('content')
    <!-- KPI Metrics -->
    <div class="row g-3 mb-4">
        @if ($lockedNoteType)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                    <div>
                        <div class="text-muted small fw-medium mb-1">ACTIVE {{ strtoupper($pageHeading) }}</div>
                        <div class="h4 mb-0 fw-bold {{ $isCreditPage ? 'text-success' : 'text-warning-emphasis' }}">{{ number_format($metrics['locked_active_count']) }}</div>
                        <div class="small text-muted mt-1 font-monospace">{{ $isCreditPage ? 'Issued Adjustments' : 'Additional Charges' }}</div>
                    </div>
                    <div class="rounded-3 {{ $isCreditPage ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi {{ $isCreditPage ? 'bi-dash-circle' : 'bi-plus-circle' }} fs-4"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                    <div>
                        <div class="text-muted small fw-medium mb-1">TOTAL {{ $isCreditPage ? 'CREDIT' : 'DEBIT' }} VALUE</div>
                        <div class="h4 mb-0 fw-bold {{ $isCreditPage ? 'text-success' : 'text-danger' }} font-monospace">{{ $isCreditPage ? '-' : '+' }}₹{{ number_format((float) $metrics['locked_active_total'], 2) }}</div>
                        <div class="small text-muted mt-1 font-monospace">{{ $isCreditPage ? 'Reduced From Invoices' : 'Added To Invoices' }}</div>
                    </div>
                    <div class="rounded-3 {{ $isCreditPage ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-currency-rupee fs-4"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                    <div>
                        <div class="text-muted small fw-medium mb-1">THIS MONTH</div>
                        <div class="h4 mb-0 fw-bold text-primary font-monospace">₹{{ number_format((float) $metrics['locked_month_total'], 2) }}</div>
                        <div class="small text-muted mt-1 font-monospace">{{ now()->format('M Y') }}</div>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                    <div>
                        <div class="text-muted small fw-medium mb-1">CANCELLED</div>
                        <div class="h4 mb-0 fw-bold text-secondary">{{ number_format($metrics['locked_cancelled_count']) }}</div>
                        <div class="small text-muted mt-1 font-monospace">Inactive Records</div>
                    </div>
                    <div class="rounded-3 bg-secondary-subtle text-secondary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-x-circle fs-4"></i>
                    </div>
                </div>
            </div>
        @else
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                    <div>
                        <div class="text-muted small fw-medium mb-1">ACTIVE CREDIT NOTES</div>
                        <div class="h4 mb-0 fw-bold text-success">{{ number_format($metrics['credit_count']) }}</div>
                        <div class="small text-muted mt-1 font-monospace">Issued Adjustments</div>
                    </div>
                    <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-dash-circle fs-4"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                    <div>
                        <div class="text-muted small fw-medium mb-1">TOTAL CREDIT VALUE</div>
                        <div class="h4 mb-0 fw-bold text-success font-monospace">-₹{{ number_format((float) $metrics['credit_total'], 2) }}</div>
                        <div class="small text-muted mt-1 font-monospace">Reduced From Invoices</div>
                    </div>
                    <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-currency-rupee fs-4"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                    <div>
                        <div class="text-muted small fw-medium mb-1">ACTIVE DEBIT NOTES</div>
                        <div class="h4 mb-0 fw-bold text-warning-emphasis">{{ number_format($metrics['debit_count']) }}</div>
                        <div class="small text-muted mt-1 font-monospace">Additional Charges</div>
                    </div>
                    <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-plus-circle fs-4"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card-erp p-3 d-flex flex-row align-items-center justify-content-between h-100">
                    <div>
                        <div class="text-muted small fw-medium mb-1">TOTAL DEBIT VALUE</div>
                        <div class="h4 mb-0 fw-bold text-danger font-monospace">+₹{{ number_format((float) $metrics['debit_total'], 2) }}</div>
                        <div class="small text-muted mt-1 font-monospace">Added To Invoices</div>
                    </div>
                    <div class="rounded-3 bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-graph-up-arrow fs-4"></i>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Notes Table Card -->
    <div class="card-erp p-0 shadow-sm border-0">
        <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white" style="border-radius: 0.75rem 0.75rem 0 0;">
            <div class="d-flex align-items-center gap-2">
                <i class="bi {{ $isCreditPage ? 'bi-dash-circle text-success' : ($isDebitPage ? 'bi-plus-circle text-warning' : 'bi-file-earmark-diff text-primary') }} fs-5"></i>
                <h6 class="mb-0 fw-bold text-dark">{{ $pageHeading }} Register</h6>
            </div>
            @if (! $lockedNoteType)
                <div class="btn-group btn-group-sm" role="group" aria-label="Filter by Note Type">
                    <button type="button" class="btn btn-primary filter-note-type" data-type="">All Notes</button>
                    <button type="button" class="btn btn-outline-success filter-note-type" data-type="Credit Note">Credit Notes</button>
                    <button type="button" class="btn btn-outline-warning text-dark filter-note-type" data-type="Debit Note">Debit Notes</button>
                </div>
            @endif
        </div>

        <div class="p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="billingNotesTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 50px;">S.No</th>
                            <th>Note No &amp; Reason</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Invoice #</th>
                            <th>Client &amp; Godown</th>
                            <th>Subtotal</th>
                            <th>Net Amt</th>
                            <th>Status</th>
                            <th style="width: 110px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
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
            let selectedNoteType = @json($lockedNoteType ?? '');

            const table = $('#billingNotesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ $ajaxIndexUrl }}",
                    data: function(d) {
                        d.note_type = selectedNoteType;
                    }
                },
                columns: [
                    { data: 'sr_no', name: 'id', className: 'text-center font-monospace text-muted' },
                    { data: 'note_no', name: 'note_no' },
                    { data: 'note_type', name: 'note_type' },
                    { data: 'date', name: 'date', className: 'font-monospace small' },
                    { data: 'invoice', name: 'billing_invoice_id' },
                    { data: 'client', name: 'client_id' },
                    { data: 'subtotal_amt', name: 'subtotal_amt', className: 'font-monospace' },
                    { data: 'net_amt', name: 'net_amt', className: 'font-monospace' },
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
                ],
                order: [[0, 'desc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search note no, bill no, client, reason...",
                    emptyTable: @json($isCreditPage ? 'No credit notes issued yet.' : ($isDebitPage ? 'No debit notes issued yet.' : 'No credit or debit notes issued yet.')),
                    paginate: {
                        next: '<i class="bi bi-chevron-right"></i>',
                        previous: '<i class="bi bi-chevron-left"></i>'
                    }
                }
            });

            $('.filter-note-type').on('click', function() {
                selectedNoteType = $(this).data('type') || '';
                $('.filter-note-type').each(function() {
                    const t = $(this).data('type');
                    if (t === '') $(this).attr('class', 'btn btn-outline-primary filter-note-type');
                    else if (t === 'Credit Note') $(this).attr('class', 'btn btn-outline-success filter-note-type');
                    else $(this).attr('class', 'btn btn-outline-warning text-dark filter-note-type');
                });
                if (selectedNoteType === '') $(this).removeClass('btn-outline-primary').addClass('btn-primary');
                else if (selectedNoteType === 'Credit Note') $(this).removeClass('btn-outline-success').addClass('btn-success');
                else $(this).removeClass('btn-outline-warning').addClass('btn-warning');

                table.ajax.reload();
            });
        });
    </script>
@endpush
