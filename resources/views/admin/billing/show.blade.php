@extends('layouts.admin')

@section('title', 'Billing Invoice #' . $billing->bill_no)
@section('page_title', 'Billing Invoice #' . $billing->bill_no)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Finance</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.billing.index') }}">Billing</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $billing->bill_no }}</li>
@endsection

@section('actions')
    <div class="d-flex align-items-center gap-2 flex-wrap">
        @if ($billing->status === 'Active')
            <a href="{{ route('admin.credit-notes.create', ['invoice_id' => $billing->id]) }}" class="btn btn-outline-success btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-dash-circle"></i>
                <span>+ Credit Note</span>
            </a>
            <a href="{{ route('admin.debit-notes.create', ['invoice_id' => $billing->id]) }}" class="btn btn-outline-warning btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle"></i>
                <span>+ Debit Note</span>
            </a>
        @endif
        <a href="{{ route('admin.billing.pdf', ['billing' => $billing, 'stream' => 1]) }}" target="_blank" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-pdf"></i>
            <span>Preview PDF</span>
        </a>
        <a href="{{ route('admin.billing.pdf', $billing) }}" class="btn btn-danger btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Download PDF</span>
        </a>
        <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>
@endsection

@section('content')
    <!-- Status Alert if Cancelled -->
    @if ($billing->status === 'Cancelled')
        <div class="alert alert-warning border-warning d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                <div>
                    <strong class="d-block">This Bill is Cancelled (Reversible).</strong>
                    <span class="small text-muted">Amounts are retained. You can un-cancel this bill anytime.</span>
                </div>
            </div>
            <button type="button" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm d-inline-flex align-items-center gap-1"
                    data-bs-toggle="modal"
                    data-bs-target="#billingActionModal"
                    data-action="{{ route('admin.billing.uncancel', $billing) }}"
                    data-title="Restore / Un-Cancel Bill"
                    data-message="Are you sure you want to restore Invoice <strong class='text-dark'>#{{ $billing->bill_no }}</strong> back to Active status?"
                    data-theme="success"
                    data-icon="bi-arrow-counterclockwise"
                    data-btn-text="Yes, Restore Bill">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Mark Bill to UnCancel
            </button>
        </div>
    @elseif ($billing->status === 'Cancelled & Zero')
        <div class="alert alert-danger border-danger d-flex align-items-center gap-2 p-3 mb-4 rounded-3 shadow-sm">
            <i class="bi bi-slash-circle-fill fs-4 text-danger"></i>
            <div>
                <strong class="d-block">This Bill is Cancelled &amp; Zeroed Permanently.</strong>
                <span class="small text-muted">All bill amounts were cleared to ₹0.00 and cannot be undone.</span>
            </div>
        </div>
    @endif

    <!-- Invoice Voucher Container -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 0.75rem; overflow: hidden;">
        
        <!-- Header Strip -->
        <div class="p-4 border-bottom bg-light d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="mb-0 fw-bold text-dark font-monospace">{{ $billing->bill_no }}</h4>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">GST Invoice &bull; Running Bill</span>
                    @if ($billing->status === 'Active')
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">Active</span>
                    @elseif ($billing->status === 'Cancelled')
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1">Cancelled</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">Zeroed</span>
                    @endif
                </div>
                <div class="small text-muted font-monospace">
                    Bill Date: <strong>{{ \Carbon\Carbon::parse($billing->date)->format('d-m-Y') }}</strong> | 
                    Period: <strong>{{ \Carbon\Carbon::parse($billing->from_date)->format('d-m-Y') }}</strong> to <strong>{{ \Carbon\Carbon::parse($billing->to_date)->format('d-m-Y') }}</strong> |
                    Godown: <strong>{{ $billing->godown }}</strong>
                </div>
            </div>

            <div class="text-end">
                <div class="small text-muted fw-semibold">GRAND TOTAL (NET PAYABLE)</div>
                <div class="h3 mb-0 fw-bold font-monospace text-primary">₹{{ number_format((float) $billing->net_amt, 2) }}</div>
                <div class="small text-muted">{{ $netAmountInWords }}</div>
            </div>
        </div>

        <div class="card-body p-4 position-relative">
            @if(file_exists(public_path('Kamdhenu industries logo.png')))
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.08; pointer-events: none; z-index: 1; width: 340px; text-align: center;">
                    <img src="{{ asset('Kamdhenu industries logo.png') }}" alt="Watermark" style="width: 100%; height: auto;">
                </div>
            @endif
            
            <!-- Party, Bill & E-Invoice QR Details Grid -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="small text-muted fw-bold text-uppercase mb-2"><i class="bi bi-building me-1 text-primary"></i>Party &amp; Billing Details</div>
                        <div class="fw-bold text-dark fs-6 text-uppercase">{{ $billing->client->name ?? 'N/A' }}</div>
                        <div class="small text-dark mt-1">{{ $billing->billing_address ?: ($billing->client->permanent_address ?: '—') }}</div>
                        <div class="small text-muted mt-2">State Code: <strong class="text-dark font-monospace">{{ $clientStateCode }}</strong></div>
                        <div class="small text-muted">GST No: <strong class="text-dark font-monospace">{{ $billing->client->gst_number ?? 'URP' }}</strong></div>
                        <div class="small text-muted">Site Address: <span class="text-dark">{{ $billing->site_address ?: '—' }}</span></div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="small text-muted fw-bold text-uppercase mb-2"><i class="bi bi-calendar-range me-1 text-primary"></i>Bill Parameters</div>
                        <div class="small mb-1">Bill No: <strong class="font-monospace">{{ $billing->bill_no }}</strong> | Date: <strong class="font-monospace">{{ \Carbon\Carbon::parse($billing->date)->format('d-m-Y') }}</strong></div>
                        <div class="small mb-1">From Date: <strong class="font-monospace">{{ \Carbon\Carbon::parse($billing->from_date)->format('d-m-Y') }}</strong> | To: <strong class="font-monospace">{{ \Carbon\Carbon::parse($billing->to_date)->format('d-m-Y') }}</strong></div>
                        <div class="small mb-1">Sale Account: <span class="badge bg-secondary-subtle text-secondary">{{ $billing->sale_account ?: 'HIRE CHARGES' }}</span></div>
                        <div class="small mb-1">Tax Category: <strong>{{ $billing->tax_category ?: 'GST 18%' }}</strong></div>
                        <div class="small mb-1">Work Order No: <span class="font-monospace fw-bold">{{ $billing->work_order_no ?: '—' }}</span></div>
                        <div class="small"><span class="badge bg-dark-subtle text-dark">SAC Code: 997313</span> <span class="badge bg-info-subtle text-info">Running Bill</span></div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded border bg-white h-100 d-flex justify-content-between align-items-center gap-2 shadow-xs">
                        <div style="min-width: 0;">
                            <div class="small text-muted fw-bold text-uppercase mb-2"><i class="bi bi-qr-code me-1 text-primary"></i>E-Invoice Details</div>
                            <div class="small mb-1"><span class="text-muted">Ack No:</span> <strong class="font-monospace text-dark">{{ $billing->ack_no ?: '—' }}</strong></div>
                            <div class="small mb-1"><span class="text-muted">Ack Date:</span> <strong class="font-monospace text-dark">{{ $billing->ack_date ? \Carbon\Carbon::parse($billing->ack_date)->format('d-m-Y') : '—' }}</strong></div>
                            <div class="small"><span class="text-muted d-block">IRN:</span> <span class="font-monospace text-dark text-break" style="font-size: 0.75rem;">{{ $billing->irn ?: '—' }}</span></div>
                        </div>
                        <div class="flex-shrink-0 border p-1 rounded bg-white">
                            <img src="{{ $qrCodeDataUri }}" alt="E-Invoice QR Code" style="width: 84px; height: 84px; display: block;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hire Charges Line Items Table (With Date-wise Slabs) -->
            <div class="table-responsive mb-3">
                <table class="table table-bordered align-middle mb-0" style="font-size: 0.85rem;">
                    <thead style="background-color: #1e293b; color: #fff;">
                        <tr>
                            <th class="text-center" style="width: 42px;">SNo.</th>
                            <th>Description For Hire Charges &amp; Qty Breakdown</th>
                            <th>Period</th>
                            <th class="text-center">GST SAC No</th>
                            <th class="text-end">Days</th>
                            <th class="text-end">Number (Days × Qty)</th>
                            <th class="text-end">Rate (₹)</th>
                            <th class="text-end">Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($preparedItems as $index => $itemRow)
                            <tr>
                                <td class="text-center font-monospace text-muted align-top">{{ $index + 1 }}</td>
                                <td class="align-top">
                                    <div class="fw-bold text-dark text-uppercase">{{ $itemRow['item_name'] }}</div>
                                    <div class="small text-muted font-monospace mb-1">{{ $itemRow['item_code'] }} &bull; Closing Bal: <strong>{{ $itemRow['closing_qty'] }}</strong></div>
                                    @foreach($itemRow['slabs'] as $slab)
                                        <div class="small font-monospace text-secondary">{{ $slab['label'] }}</div>
                                    @endforeach
                                </td>
                                <td class="align-top font-monospace small">
                                    <div class="mb-4">&nbsp;</div>
                                    @foreach($itemRow['slabs'] as $slab)
                                        <div>{{ $slab['period'] }}</div>
                                    @endforeach
                                </td>
                                <td class="text-center font-monospace align-top">{{ $itemRow['sac_no'] }}</td>
                                <td class="text-end font-monospace align-top">
                                    <div class="mb-4">&nbsp;</div>
                                    @foreach($itemRow['slabs'] as $slab)
                                        <div>{{ $slab['days'] }}</div>
                                    @endforeach
                                </td>
                                <td class="text-end font-monospace align-top">
                                    <div class="mb-4">&nbsp;</div>
                                    @foreach($itemRow['slabs'] as $slab)
                                        <div class="text-muted">{{ number_format((float) $slab['number'], 2) }}</div>
                                    @endforeach
                                    <div class="fw-bold text-dark border-top pt-1 mt-1">{{ number_format((float) $itemRow['total_number'], 2) }}</div>
                                </td>
                                <td class="text-end font-monospace align-bottom fw-semibold">₹{{ number_format((float) $itemRow['rate'], 2) }}</td>
                                <td class="text-end font-monospace align-bottom fw-bold text-success">₹{{ number_format((float) $itemRow['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-3 text-muted">No line items recorded on this invoice.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Balance Qty Box (Matches E-Invoice PDF) -->
            <div class="p-3 rounded border bg-light mb-4 small">
                <strong class="text-dark">Balance Qty:</strong>
                <span class="font-monospace text-muted">{{ $balanceQtyText ?: '—' }}</span>
            </div>

            <!-- Financial Summary & Charges Breakdown -->
            <div class="row g-3">
                <div class="col-12 col-md-7">
                    <div class="card bg-light border p-3 h-100">
                        <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-info-circle me-1 text-primary"></i>Statutory &amp; e-Invoice Notes</h6>
                        <div class="row g-2 small">
                            <div class="col-4 text-muted">Narration:</div>
                            <div class="col-8 text-dark fw-semibold">{{ $billing->narration ?: '—' }}</div>

                            <div class="col-4 text-muted">IRN:</div>
                            <div class="col-8 font-monospace text-dark">{{ $billing->irn ?: '—' }}</div>

                            <div class="col-4 text-muted">Ack No:</div>
                            <div class="col-8 font-monospace text-dark">{{ $billing->ack_no ?: '—' }}</div>

                            <div class="col-4 text-muted">Ack Date:</div>
                            <div class="col-8 font-monospace text-dark">{{ $billing->ack_date ? \Carbon\Carbon::parse($billing->ack_date)->format('d-M-Y') : '—' }}</div>

                            @if($billing->new_bill_against_old_cancelled)
                                <div class="col-4 text-muted">Old Bill Ref:</div>
                                <div class="col-8 font-monospace text-danger fw-bold">{{ $billing->new_bill_against_old_cancelled }}</div>
                            @endif
                        </div>

                        <!-- Cancellation Controls inside Show -->
                        @if ($billing->status === 'Active')
                            <hr>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button type="button" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1 shadow-sm text-dark"
                                        data-bs-toggle="modal"
                                        data-bs-target="#billingActionModal"
                                        data-action="{{ route('admin.billing.cancel', $billing) }}"
                                        data-title="Cancel Bill (Reversible)"
                                        data-message="Are you sure you want to cancel Invoice <strong class='text-dark'>#{{ $billing->bill_no }}</strong>?<br><span class='text-muted small mt-1 d-block'>Amounts and item records will be retained, and the invoice can be un-cancelled at any time.</span>"
                                        data-theme="warning"
                                        data-icon="bi-clock-history"
                                        data-btn-text="Yes, Cancel Bill">
                                    <i class="bi bi-clock-history me-1"></i> Cancel Bill (Reversible)
                                </button>
                                <button type="button" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1 shadow-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#billingActionModal"
                                        data-action="{{ route('admin.billing.cancel-zero', $billing) }}"
                                        data-title="Cancel &amp; Zero Bill Permanently"
                                        data-message="Are you sure you want to permanently cancel and zero Invoice <strong class='text-dark'>#{{ $billing->bill_no }}</strong>?<br><span class='badge bg-danger-subtle text-danger mt-2 py-2 px-3 text-wrap'>All amounts will clear to ₹0.00 and this CANNOT be undone!</span>"
                                        data-theme="danger"
                                        data-icon="bi-slash-circle-fill"
                                        data-btn-text="Yes, Zero &amp; Cancel">
                                    <i class="bi bi-slash-circle me-1"></i> Cancel &amp; Zero Bill
                                </button>
                            </div>
                        @elseif ($billing->status === 'Cancelled')
                            <hr>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button type="button" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1 shadow-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#billingActionModal"
                                        data-action="{{ route('admin.billing.uncancel', $billing) }}"
                                        data-title="Restore / Un-Cancel Bill"
                                        data-message="Are you sure you want to restore Invoice <strong class='text-dark'>#{{ $billing->bill_no }}</strong> back to Active status?"
                                        data-theme="success"
                                        data-icon="bi-arrow-counterclockwise"
                                        data-btn-text="Yes, Restore Bill">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Mark Bill to UnCancel (Restore)
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-5">
                    <div class="card border p-3">
                        <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Calculation &amp; Tax Summary</h6>
                        <table class="table table-sm table-borderless small mb-0 font-monospace">
                            <tr>
                                <td class="text-muted">Hire Charges Before Dis:</td>
                                <td class="text-end fw-semibold">₹{{ number_format((float) $billing->hire_charges_before_discount, 2) }}</td>
                            </tr>
                            @if((float) $billing->discount_amt > 0)
                                <tr>
                                    <td class="text-muted">Discount ({{ number_format((float) $billing->discount_percent, 1) }}%):</td>
                                    <td class="text-end text-danger">-₹{{ number_format((float) $billing->discount_amt, 2) }}</td>
                                </tr>
                            @endif
                            <tr class="border-top">
                                <td class="fw-bold">Total Hire Amount:</td>
                                <td class="text-end fw-bold">₹{{ number_format((float) $billing->total_hire_amt, 2) }}</td>
                            </tr>

                            <!-- Additional Charges -->
                            @if((float) $billing->breakage_charges > 0)<tr><td class="text-muted">Breakage:</td><td class="text-end">₹{{ number_format((float) $billing->breakage_charges, 2) }}</td></tr>@endif
                            @if((float) $billing->loss_charges > 0)<tr><td class="text-muted">Loss Charges:</td><td class="text-end">₹{{ number_format((float) $billing->loss_charges, 2) }}</td></tr>@endif
                            @if((float) $billing->repair_charges > 0)<tr><td class="text-muted">Repair Charges:</td><td class="text-end">₹{{ number_format((float) $billing->repair_charges, 2) }}</td></tr>@endif
                            @if((float) $billing->cartage > 0)<tr><td class="text-muted">Cartage:</td><td class="text-end">₹{{ number_format((float) $billing->cartage, 2) }}</td></tr>@endif
                            @if((float) $billing->loading > 0)<tr><td class="text-muted">Loading:</td><td class="text-end">₹{{ number_format((float) $billing->loading, 2) }}</td></tr>@endif
                            @if((float) $billing->unloading > 0)<tr><td class="text-muted">Unloading:</td><td class="text-end">₹{{ number_format((float) $billing->unloading, 2) }}</td></tr>@endif
                            @if((float) $billing->laffa > 0)<tr><td class="text-muted">Laffa:</td><td class="text-end">₹{{ number_format((float) $billing->laffa, 2) }}</td></tr>@endif
                            @if((float) $billing->miscellaneous > 0)<tr><td class="text-muted">Miscellaneous:</td><td class="text-end">₹{{ number_format((float) $billing->miscellaneous, 2) }}</td></tr>@endif
                            @if((float) $billing->green_tax > 0)<tr><td class="text-muted">Green Tax:</td><td class="text-end">₹{{ number_format((float) $billing->green_tax, 2) }}</td></tr>@endif
                            @if((float) $billing->dismantling_charges > 0)<tr><td class="text-muted">Dismantling:</td><td class="text-end">₹{{ number_format((float) $billing->dismantling_charges, 2) }}</td></tr>@endif
                            @if((float) $billing->painting_charges > 0)<tr><td class="text-muted">Painting:</td><td class="text-end">₹{{ number_format((float) $billing->painting_charges, 2) }}</td></tr>@endif

                            <tr class="border-top">
                                <td class="fw-bold text-dark">Taxable Amount:</td>
                                <td class="text-end fw-bold text-dark">₹{{ number_format((float) $billing->taxable_amt, 2) }}</td>
                            </tr>

                            @if((float) $billing->cgst_amt > 0)
                                <tr>
                                    <td class="text-muted">CGST ({{ number_format((float) $billing->cgst_percent, 1) }}%):</td>
                                    <td class="text-end">₹{{ number_format((float) $billing->cgst_amt, 2) }}</td>
                                </tr>
                            @endif
                            @if((float) $billing->sgst_amt > 0)
                                <tr>
                                    <td class="text-muted">SGST ({{ number_format((float) $billing->sgst_percent, 1) }}%):</td>
                                    <td class="text-end">₹{{ number_format((float) $billing->sgst_amt, 2) }}</td>
                                </tr>
                            @endif
                            @if((float) $billing->igst_amt > 0)
                                <tr>
                                    <td class="text-muted">IGST ({{ number_format((float) $billing->igst_percent, 1) }}%):</td>
                                    <td class="text-end">₹{{ number_format((float) $billing->igst_amt, 2) }}</td>
                                </tr>
                            @endif
                            @if((float) $billing->tcs_amt > 0)
                                <tr>
                                    <td class="text-muted">TCS ({{ number_format((float) $billing->tcs_percent, 3) }}%):</td>
                                    <td class="text-end">₹{{ number_format((float) $billing->tcs_amt, 2) }}</td>
                                </tr>
                            @endif
                            @if((float) $billing->round_off_amt != 0)
                                <tr>
                                    <td class="text-muted">Round Off:</td>
                                    <td class="text-end">₹{{ number_format((float) $billing->round_off_amt, 2) }}</td>
                                </tr>
                            @endif
                            <tr class="border-top bg-warning bg-opacity-25 fs-6">
                                <td class="fw-bold py-2 text-dark">Net Payable Amount:</td>
                                <td class="text-end fw-bold py-2 text-dark">₹{{ number_format((float) $billing->net_amt, 2) }}</td>
                            </tr>
                            @if ($activeCreditTotal > 0 || $activeDebitTotal > 0)
                                @if ($activeCreditTotal > 0)
                                    <tr>
                                        <td class="text-success py-1">Less: Active Credit Notes:</td>
                                        <td class="text-end text-success fw-semibold py-1">-₹{{ number_format($activeCreditTotal, 2) }}</td>
                                    </tr>
                                @endif
                                @if ($activeDebitTotal > 0)
                                    <tr>
                                        <td class="text-warning-emphasis py-1">Add: Active Debit Notes:</td>
                                        <td class="text-end text-warning-emphasis fw-semibold py-1">+₹{{ number_format($activeDebitTotal, 2) }}</td>
                                    </tr>
                                @endif
                                <tr class="border-top bg-primary bg-opacity-10 fs-6">
                                    <td class="fw-bold py-2 text-primary">Adjusted Net Payable:</td>
                                    <td class="text-end fw-bold py-2 text-primary">₹{{ number_format($adjustedNetAmt, 2) }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Linked Credit & Debit Notes --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-file-diff text-primary me-2"></i>Linked Credit & Debit Notes
                </h6>
                <small class="text-muted">Adjustments issued against Invoice #{{ $billing->bill_no }}</small>
            </div>
            @if ($billing->status === 'Active')
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.credit-notes.create', ['invoice_id' => $billing->id]) }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-dash-circle me-1"></i>Add Credit Note
                    </a>
                    <a href="{{ route('admin.debit-notes.create', ['invoice_id' => $billing->id]) }}" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add Debit Note
                    </a>
                </div>
            @endif
        </div>
        <div class="card-body p-0">
            @if ($billing->notes->isEmpty())
                <div class="text-center text-muted py-4 small">
                    No Credit Notes or Debit Notes have been issued against this invoice yet.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Note No</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Reason</th>
                                <th class="text-end">Net Amount</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($billing->notes as $linkedNote)
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('admin.billing-notes.show', $linkedNote) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                            {{ $linkedNote->note_no }}
                                        </a>
                                    </td>
                                    <td>
                                        @if ($linkedNote->note_type === 'Credit Note')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">Credit Note</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2">Debit Note</span>
                                        @endif
                                    </td>
                                    <td>{{ $linkedNote->date?->format('d-M-Y') }}</td>
                                    <td>{{ $linkedNote->reason ?: '—' }}</td>
                                    <td class="text-end fw-semibold">₹{{ number_format((float) $linkedNote->net_amt, 2) }}</td>
                                    <td>
                                        @if ($linkedNote->status === 'Active')
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2">Active</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2">Cancelled</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.billing-notes.show', $linkedNote) }}" class="btn btn-outline-primary" title="View Note">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.billing-notes.pdf', $linkedNote) }}" class="btn btn-outline-danger" title="Download PDF">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Universal Custom Action Confirmation Modal (No native browser alerts) -->
    <div class="modal fade" id="billingActionModal" tabindex="-1" aria-labelledby="billingActionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem; overflow: hidden;">
                <div class="modal-body p-4 text-center">
                    <!-- Dynamic Themed Icon Circle -->
                    <div id="billingModalIconWrapper" class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-sm bg-warning-subtle text-warning" style="width: 72px; height: 72px; font-size: 2rem;">
                        <i id="billingModalIcon" class="bi bi-clock-history"></i>
                    </div>
                    
                    <h5 class="fw-bold mb-2 text-dark" id="billingActionModalLabel">Confirm Action</h5>
                    <div class="text-muted small mb-4 px-2" id="billingActionModalMessage" style="line-height: 1.5;">
                        Are you sure you want to proceed with this action?
                    </div>
                    
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-4 py-2 border rounded-pill fw-semibold" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <form id="billingActionModalForm" method="POST" action="">
                            @csrf
                            <button type="submit" id="billingModalConfirmBtn" class="btn btn-warning px-4 py-2 rounded-pill fw-bold d-inline-flex align-items-center gap-2 shadow-sm text-dark">
                                <span id="billingModalBtnText">Yes, Proceed</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const actionModalEl = document.getElementById('billingActionModal');
        if (!actionModalEl) return;

        actionModalEl.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const action = button.getAttribute('data-action');
            const title = button.getAttribute('data-title') || 'Confirm Action';
            const message = button.getAttribute('data-message') || 'Are you sure you want to proceed?';
            const theme = button.getAttribute('data-theme') || 'warning';
            const iconClass = button.getAttribute('data-icon') || 'bi-exclamation-triangle-fill';
            const btnText = button.getAttribute('data-btn-text') || 'Yes, Proceed';

            const form = document.getElementById('billingActionModalForm');
            const label = document.getElementById('billingActionModalLabel');
            const msgEl = document.getElementById('billingActionModalMessage');
            const iconWrapper = document.getElementById('billingModalIconWrapper');
            const iconEl = document.getElementById('billingModalIcon');
            const confirmBtn = document.getElementById('billingModalConfirmBtn');
            const btnTextEl = document.getElementById('billingModalBtnText');

            if (form && action) {
                form.action = action;
            }
            if (label) {
                label.textContent = title;
            }
            if (msgEl) {
                msgEl.innerHTML = message;
            }
            if (btnTextEl) {
                btnTextEl.innerHTML = btnText;
            }

            if (iconWrapper && iconEl && confirmBtn) {
                iconWrapper.className = `d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-sm bg-${theme}-subtle text-${theme}`;
                iconEl.className = `bi ${iconClass}`;
                confirmBtn.className = `btn btn-${theme} px-4 py-2 rounded-pill fw-bold d-inline-flex align-items-center gap-2 shadow-sm ${theme === 'warning' ? 'text-dark' : 'text-white'}`;
            }
        });
    });
</script>
@endpush
