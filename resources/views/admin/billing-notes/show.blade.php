@extends('layouts.admin')

@section('title', $billingNote->note_type . ' #' . $billingNote->note_no)
@section('page_title', $billingNote->note_type . ' #' . $billingNote->note_no)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Finance</a></li>
    @if ($billingNote->note_type === 'Credit Note')
        <li class="breadcrumb-item"><a href="{{ route('admin.credit-notes.index') }}">Credit Notes</a></li>
    @else
        <li class="breadcrumb-item"><a href="{{ route('admin.debit-notes.index') }}">Debit Notes</a></li>
    @endif
    <li class="breadcrumb-item active" aria-current="page">{{ $billingNote->note_no }}</li>
@endsection

@section('actions')
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route('admin.billing-notes.pdf', ['billing_note' => $billingNote, 'stream' => 1]) }}" target="_blank" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-pdf"></i>
            <span>Preview PDF</span>
        </a>
        <a href="{{ route('admin.billing-notes.pdf', $billingNote) }}" class="btn btn-danger btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Download PDF</span>
        </a>
        @if ($billingNote->invoice)
            <a href="{{ route('admin.billing.show', $billingNote->invoice) }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-receipt"></i>
                <span>View Invoice</span>
            </a>
        @endif
        <a href="{{ $billingNote->note_type === 'Credit Note' ? route('admin.credit-notes.index') : route('admin.debit-notes.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>
@endsection

@section('content')
    @php
        $isCredit = $billingNote->note_type === 'Credit Note';
        $isCancelled = $billingNote->status === 'Cancelled';
        $typeBadgeClass = $isCredit
            ? 'bg-success-subtle text-success border border-success-subtle'
            : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
        $statusBadgeClass = $isCancelled
            ? 'bg-danger-subtle text-danger border border-danger-subtle'
            : 'bg-primary-subtle text-primary border border-primary-subtle';
    @endphp

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge {{ $typeBadgeClass }} rounded-pill px-3 py-2 fs-6">
                    <i class="bi {{ $isCredit ? 'bi-dash-circle' : 'bi-plus-circle' }} me-1"></i>
                    {{ $billingNote->note_type }}
                </span>
                <span class="fw-bold font-monospace fs-5 text-dark">#{{ $billingNote->note_no }}</span>
                <span class="badge {{ $statusBadgeClass }} rounded-pill px-3 py-1">
                    {{ $billingNote->status }}
                </span>
            </div>
            <div class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i> Date: <strong class="text-dark">{{ $billingNote->date?->format('d-M-Y') }}</strong>
                @if ($billingNote->creator)
                    <span class="ms-3"><i class="bi bi-person me-1"></i> Created By: <strong class="text-dark">{{ $billingNote->creator->name }}</strong></span>
                @endif
            </div>
        </div>

        <div class="card-body">
            {{-- Header Details & QR --}}
            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <div class="p-3 bg-light rounded-3 h-100 border">
                        <div class="text-uppercase small fw-bold text-primary mb-2">
                            <i class="bi bi-building me-1"></i> Client / Party Details
                        </div>
                        <div class="fw-bold text-dark fs-6">{{ $billingNote->client?->name ?? 'N/A' }}</div>
                        @if ($billingNote->client?->gst_number)
                            <div class="small text-dark mt-1"><strong>GSTIN:</strong> <span class="font-monospace">{{ $billingNote->client->gst_number }}</span> (State Code: {{ $clientStateCode }})</div>
                        @endif
                        @if ($billingNote->billing_address)
                            <div class="small text-muted mt-1"><strong>Billing Address:</strong> {{ $billingNote->billing_address }}</div>
                        @endif
                        @if ($billingNote->site_address)
                            <div class="small text-muted mt-1"><strong>Site Address:</strong> {{ $billingNote->site_address }}</div>
                        @endif
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="p-3 bg-light rounded-3 h-100 border">
                        <div class="text-uppercase small fw-bold text-primary mb-2">
                            <i class="bi bi-file-earmark-text me-1"></i> Reference & Reason Details
                        </div>
                        <div class="row g-2 small">
                            <div class="col-6 text-muted">Original Invoice No:</div>
                            <div class="col-6 fw-bold font-monospace">
                                @if ($billingNote->invoice)
                                    <a href="{{ route('admin.billing.show', $billingNote->invoice) }}" class="text-primary text-decoration-none">
                                        #{{ $billingNote->invoice->bill_no }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </div>

                            <div class="col-6 text-muted">Invoice Date:</div>
                            <div class="col-6 fw-semibold">{{ $billingNote->invoice?->date?->format('d-M-Y') ?? 'N/A' }}</div>

                            <div class="col-6 text-muted">Invoice Net Amt:</div>
                            <div class="col-6 fw-semibold">₹{{ number_format((float) ($billingNote->invoice?->net_amt ?? 0), 2) }}</div>

                            <div class="col-6 text-muted">Godown:</div>
                            <div class="col-6 fw-semibold">{{ $billingNote->godownModel?->name ?? $billingNote->godown ?? 'Main Godown' }}</div>

                            <div class="col-6 text-muted">Tax Category:</div>
                            <div class="col-6 fw-semibold">{{ $billingNote->tax_category ?? 'GST' }}</div>

                            <div class="col-6 text-muted">Reason:</div>
                            <div class="col-6 fw-bold text-dark">{{ $billingNote->reason ?: '—' }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-2 d-flex flex-column align-items-center justify-content-center p-3 bg-light rounded-3 border text-center">
                    @if (! empty($qrCodeDataUri))
                        <img src="{{ $qrCodeDataUri }}" alt="Note QR Code" style="width: 96px; height: 96px;" class="mb-2 border bg-white p-1 rounded">
                        <div class="small text-muted" style="font-size: 0.72rem;">Scan for Note Info</div>
                    @else
                        <i class="bi bi-qr-code fs-1 text-muted"></i>
                    @endif
                </div>
            </div>

            {{-- Line Items Table --}}
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;" class="text-center">#</th>
                            <th style="width: 35%;">Item Description</th>
                            <th style="width: 12%;" class="text-center">HSN / SAC</th>
                            <th style="width: 10%;" class="text-end">Qty</th>
                            <th style="width: 10%;" class="text-end">Days</th>
                            <th style="width: 13%;" class="text-end">Rate (₹)</th>
                            <th style="width: 15%;" class="text-end">Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($billingNote->items as $index => $line)
                            <tr>
                                <td class="text-center text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $line->item_name }}</div>
                                    @if ($line->item_code)
                                        <span class="small text-muted font-monospace">{{ $line->item_code }}</span>
                                    @endif
                                    @if ($line->description)
                                        <div class="small text-muted fst-italic mt-1">{{ $line->description }}</div>
                                    @endif
                                </td>
                                <td class="text-center font-monospace small">{{ $line->sac_no ?: '—' }}</td>
                                <td class="text-end">{{ number_format((float) $line->quantity, 2) }}</td>
                                <td class="text-end">{{ (int) $line->days }}</td>
                                <td class="text-end">₹{{ number_format((float) $line->rate, 2) }}</td>
                                <td class="text-end fw-semibold">₹{{ number_format((float) $line->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No line items recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Summary & Actions --}}
            <div class="row g-4 align-items-start">
                <div class="col-md-7">
                    <div class="p-3 rounded-3 border bg-light mb-3">
                        <div class="small fw-bold text-muted text-uppercase mb-1">Amount In Words</div>
                        <div class="fw-semibold text-dark">{{ $netAmountInWords }}</div>
                    </div>

                    @if ($billingNote->narration)
                        <div class="p-3 rounded-3 border bg-light mb-3">
                            <div class="small fw-bold text-muted text-uppercase mb-1">Narration / Remarks</div>
                            <div class="small text-dark">{{ $billingNote->narration }}</div>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @if ($isCancelled)
                            <button type="button"
                                class="btn btn-outline-success btn-sm"
                                data-note-action="uncancel"
                                data-action-url="{{ route('admin.billing-notes.uncancel', $billingNote) }}"
                                data-action-title="Restore {{ $billingNote->note_type }}"
                                data-action-body="Restore {{ $billingNote->note_type }} #{{ $billingNote->note_no }} back to Active status?">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore Note
                            </button>
                        @else
                            <button type="button"
                                class="btn btn-outline-warning btn-sm"
                                data-note-action="cancel"
                                data-action-url="{{ route('admin.billing-notes.cancel', $billingNote) }}"
                                data-action-title="Cancel {{ $billingNote->note_type }}"
                                data-action-body="Are you sure you want to cancel {{ $billingNote->note_type }} #{{ $billingNote->note_no }}? Cancelled notes do not adjust invoice balance.">
                                <i class="bi bi-x-circle me-1"></i> Cancel Note
                            </button>
                        @endif

                        <button type="button"
                            class="btn btn-outline-danger btn-sm"
                            data-note-action="delete"
                            data-action-url="{{ route('admin.billing-notes.destroy', $billingNote) }}"
                            data-action-title="Delete {{ $billingNote->note_type }}"
                            data-action-body="Permanently delete {{ $billingNote->note_type }} #{{ $billingNote->note_no }}? This action cannot be undone.">
                            <i class="bi bi-trash me-1"></i> Delete Note
                        </button>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="border rounded-3 overflow-hidden">
                        <table class="table table-sm mb-0">
                            <tr>
                                <td class="px-3 py-2 text-muted">Taxable Subtotal:</td>
                                <td class="px-3 py-2 text-end fw-semibold">₹{{ number_format((float) $billingNote->subtotal_amt, 2) }}</td>
                            </tr>
                            @if ($billingNote->cgst_enabled)
                                <tr>
                                    <td class="px-3 py-2 text-muted">CGST ({{ number_format((float) $billingNote->cgst_percent, 2) }}%):</td>
                                    <td class="px-3 py-2 text-end">₹{{ number_format((float) $billingNote->cgst_amt, 2) }}</td>
                                </tr>
                            @endif
                            @if ($billingNote->sgst_enabled)
                                <tr>
                                    <td class="px-3 py-2 text-muted">SGST ({{ number_format((float) $billingNote->sgst_percent, 2) }}%):</td>
                                    <td class="px-3 py-2 text-end">₹{{ number_format((float) $billingNote->sgst_amt, 2) }}</td>
                                </tr>
                            @endif
                            @if ($billingNote->igst_enabled)
                                <tr>
                                    <td class="px-3 py-2 text-muted">IGST ({{ number_format((float) $billingNote->igst_percent, 2) }}%):</td>
                                    <td class="px-3 py-2 text-end">₹{{ number_format((float) $billingNote->igst_amt, 2) }}</td>
                                </tr>
                            @endif
                            @if ($billingNote->round_off_enabled)
                                <tr>
                                    <td class="px-3 py-2 text-muted">Round Off:</td>
                                    <td class="px-3 py-2 text-end">₹{{ number_format((float) $billingNote->round_off_amt, 2) }}</td>
                                </tr>
                            @endif
                            <tr class="{{ $isCredit ? 'bg-success bg-opacity-10' : 'bg-warning bg-opacity-25' }} border-top fs-6">
                                <td class="px-3 py-2 fw-bold text-dark">
                                    Net {{ $billingNote->note_type }} Amount:
                                </td>
                                <td class="px-3 py-2 text-end fw-bold text-dark">
                                    ₹{{ number_format((float) $billingNote->net_amt, 2) }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Reusable Confirmation Modal --}}
    <div class="modal fade" id="billingNoteActionModal" tabindex="-1" aria-labelledby="billingNoteActionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="billingNoteActionModalLabel">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="billingNoteActionModalBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <form id="billingNoteActionForm" method="POST" action="">
                        @csrf
                        <input type="hidden" name="_method" id="billingNoteActionMethod" value="POST" disabled>
                        <button type="submit" class="btn btn-danger btn-sm" id="billingNoteActionConfirmBtn">Confirm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('billingNoteActionModal');
            if (!modalEl) {
                return;
            }
            const modal = new bootstrap.Modal(modalEl);
            const titleEl = document.getElementById('billingNoteActionModalLabel');
            const bodyEl = document.getElementById('billingNoteActionModalBody');
            const formEl = document.getElementById('billingNoteActionForm');
            const methodInput = document.getElementById('billingNoteActionMethod');
            const confirmBtn = document.getElementById('billingNoteActionConfirmBtn');

            document.querySelectorAll('[data-note-action]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const action = this.dataset.noteAction;
                    titleEl.textContent = this.dataset.actionTitle || 'Confirm Action';
                    bodyEl.textContent = this.dataset.actionBody || 'Are you sure?';
                    formEl.action = this.dataset.actionUrl;

                    if (action === 'delete') {
                        methodInput.disabled = false;
                        methodInput.value = 'DELETE';
                        confirmBtn.className = 'btn btn-danger btn-sm';
                        confirmBtn.textContent = 'Delete';
                    } else if (action === 'uncancel') {
                        methodInput.disabled = true;
                        confirmBtn.className = 'btn btn-success btn-sm';
                        confirmBtn.textContent = 'Restore';
                    } else {
                        methodInput.disabled = true;
                        confirmBtn.className = 'btn btn-warning btn-sm';
                        confirmBtn.textContent = 'Cancel Note';
                    }

                    modal.show();
                });
            });
        });
    </script>
@endpush
