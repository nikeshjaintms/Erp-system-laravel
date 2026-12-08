@extends('layouts.admin')

@section('title', 'Quotation #' . $quotation->quotation_no)
@section('page_title', 'Quotation Voucher')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.quotations.index') }}">Quotations</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $quotation->quotation_no }}</li>
@endsection

@section('actions')
    <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    <a href="{{ route('admin.quotations.create') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> New Quotation
    </a>
    @if ($quotation->status !== 'Cancelled')
        <a href="{{ route('admin.quotations.edit', $quotation) }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-pencil"></i> Edit
        </a>
        @if ($quotation->status !== 'Approved')
            <form action="{{ route('admin.quotations.approve', $quotation) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm">
                    <i class="bi bi-check2-circle"></i> Approve
                </button>
            </form>
        @endif
        <button type="button" class="btn btn-outline-warning btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal"
                data-bs-target="#quotationActionModal"
                data-action="{{ route('admin.quotations.cancel', $quotation) }}"
                data-method="POST"
                data-title="Cancel Quotation"
                data-message="Are you sure you want to cancel Quotation <strong class='text-dark'>#{{ $quotation->quotation_no }}</strong>?"
                data-theme="warning"
                data-icon="bi-slash-circle"
                data-btn-text="Yes, Cancel">
            <i class="bi bi-slash-circle"></i> Cancel
        </button>
    @else
        <form action="{{ route('admin.quotations.activate', $quotation) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-arrow-counterclockwise"></i> Restore
            </button>
        </form>
    @endif
    <a href="{{ route('admin.quotations.pdf', ['quotation' => $quotation, 'stream' => 1]) }}" target="_blank" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-eye"></i> View PDF
    </a>
    <a href="{{ route('admin.quotations.pdf', $quotation) }}" class="btn btn-danger btn-sm d-flex align-items-center gap-1 shadow-sm">
        <i class="bi bi-download"></i> Download PDF
    </a>
@endsection

@section('content')
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 0.75rem; overflow: hidden;">
        <div class="p-4 border-bottom bg-light d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="mb-0 fw-bold text-dark font-monospace">{{ $quotation->quotation_no }}</h4>
                    @if ($quotation->status === 'Approved')
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">Approved</span>
                    @elseif ($quotation->status === 'Pending')
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">Pending</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">{{ $quotation->status }}</span>
                    @endif
                </div>
                <div class="small text-muted font-monospace">
                    Quotation Date: <strong>{{ $quotation->date?->format('d-M-Y') ?? '—' }}</strong> |
                    Godown: <strong>{{ $quotation->godown ?: 'SUMIT SHUTTERING STORE(GJ)' }}</strong>
                </div>
            </div>

            <div class="text-end">
                <div class="small text-muted fw-semibold">GRAND TOTAL (INCL. {{ number_format((float) $quotation->gst_rate, 0) }}% GST)</div>
                <div class="h3 mb-0 fw-bold font-monospace text-primary">₹{{ number_format((float) $quotation->grand_total, 2) }}</div>
                <div class="small text-muted font-monospace">Total Weight: {{ number_format((float) $quotation->total_weight, 2) }} kg</div>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="small text-muted fw-bold text-uppercase mb-2"><i class="bi bi-building me-1 text-primary"></i> Name of Contractor</div>
                        <div class="fw-bold text-dark fs-6 text-uppercase">{{ $quotation->contractor_name }}</div>
                        @if ($quotation->client)
                            <div class="small text-muted mt-1">Phone: {{ $quotation->client->phone ?: '—' }}</div>
                            <div class="small text-muted">GSTIN: <span class="font-monospace">{{ $quotation->client->gst_number ?: '—' }}</span></div>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="small text-muted fw-bold text-uppercase mb-2"><i class="bi bi-calendar-check me-1 text-primary"></i> Quotation Summary</div>
                        <div class="small mb-1">Quotation Date: <strong class="font-monospace">{{ $quotation->date?->format('d-M-Y') }}</strong></div>
                        <div class="small mb-1">Valid Until: <strong class="font-monospace">{{ $quotation->valid_until?->format('d-M-Y') ?? '30 Days' }}</strong></div>
                        <div class="small mb-1">Total Rental Amt: <strong class="font-monospace">₹{{ number_format((float) $quotation->total_rental_amt, 2) }}</strong></div>
                        <div class="small">Total Security Amt: <strong class="font-monospace">₹{{ number_format((float) $quotation->total_security_amt, 2) }}</strong></div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="small text-muted fw-bold text-uppercase mb-2"><i class="bi bi-geo-alt me-1 text-primary"></i> Addresses &amp; Notes</div>
                        <div class="small mb-1"><span class="text-muted fw-semibold">Site Address:</span> {{ $quotation->site_address ?: '—' }}</div>
                        <div class="small mb-1"><span class="text-muted fw-semibold">Billing Address:</span> {{ $quotation->billing_address ?: '—' }}</div>
                        @if ($quotation->remarks)
                            <div class="small"><span class="text-muted fw-semibold">Remarks:</span> {{ $quotation->remarks }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Line Items Table -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-sm align-middle mb-0" style="font-size: 0.85rem;">
                    <thead style="background-color: #1e293b; color: #fff;">
                        <tr>
                            <th class="text-center" style="width: 45px;">SNo.</th>
                            <th>Items</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Rate (RPD)</th>
                            <th class="text-end">Loss Charge</th>
                            <th class="text-end">Days</th>
                            <th class="text-end">Rental Amt</th>
                            <th class="text-end">Security Amt</th>
                            <th class="text-end">Weight</th>
                            <th class="text-end">Total Weight</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quotation->items as $idx => $item)
                            <tr>
                                <td class="text-center font-monospace text-muted">{{ $idx + 1 }}</td>
                                <td class="fw-semibold text-dark">{{ $item->item_name }}</td>
                                <td class="text-end font-monospace">{{ (float) $item->quantity == (int) $item->quantity ? (int) $item->quantity : number_format((float) $item->quantity, 2) }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $item->rate_rpd, 2) }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $item->loss_charge, 2) }}</td>
                                <td class="text-end font-monospace">{{ $item->days }}</td>
                                <td class="text-end font-monospace fw-bold">{{ number_format((float) $item->rental_amt, 2) }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $item->security_amt, 2) }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $item->weight, 2) }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $item->total_weight, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold font-monospace">
                        <tr>
                            <td colspan="6" class="text-end">Total Amount</td>
                            <td class="text-end">{{ number_format((float) $quotation->total_rental_amt, 2) }}</td>
                            <td class="text-end">{{ number_format((float) $quotation->total_security_amt, 2) }}</td>
                            <td></td>
                            <td class="text-end">{{ number_format((float) $quotation->total_weight, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="6" class="text-end">GST @ {{ number_format((float) $quotation->gst_rate, 0) }}%</td>
                            <td class="text-end">{{ number_format((float) $quotation->gst_amount, 2) }}</td>
                            <td class="text-end">{{ number_format((float) $quotation->security_gst_amount, 2) }}</td>
                            <td colspan="2"></td>
                        </tr>
                        <tr class="table-primary">
                            <td colspan="6" class="text-end">Grand Total</td>
                            <td class="text-end text-primary fs-6">₹{{ number_format((float) $quotation->grand_total, 2) }}</td>
                            <td class="text-end">₹{{ number_format((float) $quotation->security_grand_total, 2) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Terms & Conditions -->
            <div class="p-3 rounded border bg-light">
                <h6 class="fw-bold text-dark text-decoration-underline mb-2">TERMS &amp; CONDITIONS:</h6>
                <ol class="small text-dark mb-0 ps-3">
                    @foreach ($quotation->terms_lines as $term)
                        <li class="mb-1">{{ $term }}</li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>

    <!-- Action Modal -->
    <div class="modal fade" id="quotationActionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
                        <i id="actionModalIcon" class="bi bi-question-circle text-primary"></i>
                        <span id="actionModalTitle">Confirm Action</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="text-muted mb-0" id="actionModalMessage"></p>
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

@push('scripts')
    <script>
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
    </script>
@endpush
