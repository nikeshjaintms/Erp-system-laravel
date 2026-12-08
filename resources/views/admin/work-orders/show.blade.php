@extends('layouts.admin')

@section('title', 'Work Order #' . $workOrder->work_order_no)
@section('page_title', 'Work Order Voucher')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.work-orders.index') }}">Work Orders</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $workOrder->work_order_no }}</li>
@endsection

@section('actions')
    <a href="{{ route('admin.work-orders.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    <a href="{{ route('admin.work-orders.create') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> New Work Order
    </a>
    @if ($workOrder->status !== 'Cancelled')
        <a href="{{ route('admin.work-orders.edit', $workOrder) }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <button type="button" class="btn btn-outline-warning btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal"
                data-bs-target="#workOrderActionModal"
                data-action="{{ route('admin.work-orders.destroy', $workOrder) }}"
                data-method="DELETE"
                data-title="Cancel Work Order"
                data-message="Are you sure you want to cancel Work Order <strong class='text-dark'>#{{ $workOrder->work_order_no }}</strong>? You can restore it anytime."
                data-theme="warning"
                data-icon="bi-slash-circle"
                data-btn-text="Yes, Cancel Work Order">
            <i class="bi bi-slash-circle"></i> Cancel Order
        </button>
    @else
        <button type="button" class="btn btn-success btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal"
                data-bs-target="#workOrderActionModal"
                data-action="{{ route('admin.work-orders.activate', $workOrder) }}"
                data-method="POST"
                data-title="Re-activate Work Order"
                data-message="Are you sure you want to restore Work Order <strong class='text-dark'>#{{ $workOrder->work_order_no }}</strong> back to Active status?"
                data-theme="success"
                data-icon="bi-arrow-counterclockwise"
                data-btn-text="Yes, Re-activate Work Order">
            <i class="bi bi-arrow-counterclockwise"></i> Re-activate
        </button>
    @endif
    <a href="{{ route('admin.work-orders.pdf', ['work_order' => $workOrder, 'stream' => 1]) }}" target="_blank" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-eye"></i> View PDF
    </a>
    <a href="{{ route('admin.work-orders.pdf', $workOrder) }}" class="btn btn-danger btn-sm d-flex align-items-center gap-1 shadow-sm">
        <i class="bi bi-download"></i> Download PDF
    </a>
@endsection

@section('content')
    <!-- Status Banner if Cancelled -->
    @if ($workOrder->status === 'Cancelled')
        <div class="alert alert-warning border-warning d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                <div>
                    <strong class="d-block">This Work Order is Currently Cancelled.</strong>
                    <span class="small text-muted">Rates and quantities are archived. You can re-activate this agreement whenever needed.</span>
                </div>
            </div>
            <button type="button" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm d-inline-flex align-items-center gap-1"
                    data-bs-toggle="modal"
                    data-bs-target="#workOrderActionModal"
                    data-action="{{ route('admin.work-orders.activate', $workOrder) }}"
                    data-method="POST"
                    data-title="Re-activate Work Order"
                    data-message="Are you sure you want to restore Work Order <strong class='text-dark'>#{{ $workOrder->work_order_no }}</strong> back to Active status?"
                    data-theme="success"
                    data-icon="bi-arrow-counterclockwise"
                    data-btn-text="Yes, Activate Work Order">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Re-activate Order
            </button>
        </div>
    @endif

    <!-- Main Work Order Voucher Container -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 0.75rem; overflow: hidden;">
        <!-- Header Strip -->
        <div class="p-4 border-bottom bg-light d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="mb-0 fw-bold text-dark font-monospace">{{ $workOrder->work_order_no }}</h4>
                    @if ($workOrder->status === 'Active')
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">Active</span>
                    @elseif ($workOrder->status === 'Completed')
                        <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3 py-1">Completed</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">Cancelled</span>
                    @endif
                </div>
                <div class="small text-muted font-monospace">
                    Date: <strong>{{ $workOrder->date?->format('d-M-Y') ?? '—' }}</strong> | 
                    Godown: <strong>{{ $workOrder->godown }}</strong>
                </div>
            </div>

            <div class="text-end">
                <div class="small text-muted fw-semibold">FINAL CONTRACT TOTAL (INCL. {{ $workOrder->gst_rate_label }}% GST)</div>
                <div class="h3 mb-0 fw-bold font-monospace text-primary">₹{{ number_format((float) $workOrder->final_total_calculated, 2) }}</div>
                <div class="small text-muted font-monospace">Contracted Qty: {{ number_format((float) $workOrder->items->sum('quantity'), 2) }} units</div>
            </div>
        </div>

        <div class="card-body p-4">
            <!-- Information Grid -->
            <div class="row g-3 mb-4">
                <!-- Client Details -->
                <div class="col-12 col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="small text-muted fw-bold text-uppercase mb-2">
                            <i class="bi bi-building me-1 text-primary"></i> Client Details
                        </div>
                        <div class="fw-bold text-dark fs-6">{{ $workOrder->client->name ?? 'N/A' }}</div>
                        <div class="small text-muted mt-1">Phone: {{ $workOrder->client->phone ?? '—' }}</div>
                        <div class="small text-muted">Email: {{ $workOrder->client->email ?? '—' }}</div>
                        <div class="small text-muted">GSTIN: <span class="font-monospace fw-bold">{{ $workOrder->client->gst_number ?? '—' }}</span></div>
                    </div>
                </div>

                <!-- Parameters & Validity -->
                <div class="col-12 col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="small text-muted fw-bold text-uppercase mb-2">
                            <i class="bi bi-sliders me-1 text-primary"></i> Contract Parameters
                        </div>
                        <div class="small mb-1">
                            Client SO No: <strong>{{ $workOrder->client_so_no ?: '—' }}</strong>
                        </div>
                        <div class="small mb-1">
                            Tonnage Mode: 
                            @if ($workOrder->is_tonnage_rate_used)
                                <span class="badge bg-success-subtle text-success font-monospace">₹{{ number_format($workOrder->tonnage_rate, 2) }} / Ton</span>
                            @else
                                <span class="badge bg-light text-muted border">Disabled</span>
                            @endif
                        </div>
                        <div class="small mb-1">
                            Validity: 
                            @if ($workOrder->has_validity && $workOrder->validity_from_date && $workOrder->validity_to_date)
                                <span class="font-monospace fw-semibold text-dark">{{ $workOrder->validity_from_date->format('d/m/Y') }}</span> to 
                                <span class="font-monospace fw-semibold text-dark">{{ $workOrder->validity_to_date->format('d/m/Y') }}</span>
                            @else
                                <span class="text-muted">No Expiration Date</span>
                            @endif
                        </div>
                        <div class="small text-muted mt-2">
                            Created By: {{ $workOrder->creator->name ?? 'System' }} on {{ $workOrder->created_at->format('d-M-Y H:i') }}
                        </div>
                    </div>
                </div>

                <!-- Addresses -->
                <div class="col-12 col-md-4">
                    <div class="p-3 rounded border bg-light h-100">
                        <div class="small text-muted fw-bold text-uppercase mb-2">
                            <i class="bi bi-geo-alt me-1 text-primary"></i> Site &amp; Billing Addresses
                        </div>
                        @if ($workOrder->is_manual_address && $workOrder->manual_address)
                            <div class="small text-danger fw-semibold mb-1"><i class="bi bi-pencil-fill me-1"></i>Manual Address:</div>
                            <div class="small text-muted font-monospace">{{ $workOrder->manual_address }}</div>
                        @else
                            <div class="small text-muted mb-1">
                                <strong>Site:</strong> {{ $workOrder->site_address ?: ($workOrder->client->site_address ?? '—') }}
                            </div>
                            <div class="small text-muted">
                                <strong>Billing:</strong> {{ $workOrder->billing_address ?: ($workOrder->client->permanent_address ?? '—') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="table-responsive border rounded mb-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;" class="text-center font-monospace">#</th>
                            <th>Item Name</th>
                            <th class="text-end" style="width: 90px;">Days</th>
                            <th style="width: 160px;">Item Code</th>
                            <th class="text-end" style="width: 120px;">Quantity</th>
                            <th class="text-end" style="width: 140px;">Hire Rate (₹)</th>
                            <th class="text-end" style="width: 150px;">Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($workOrder->items as $idx => $line)
                            <tr>
                                <td class="text-center font-monospace text-muted">{{ $idx + 1 }}</td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $line->item_name }}</span>
                                    @if ($line->item && $line->item->unit)
                                        <span class="badge bg-light text-muted ms-1 font-monospace">Unit: {{ $line->item->unit }}</span>
                                    @endif
                                </td>
                                <td class="text-end font-monospace fw-semibold">{{ $line->days > 0 ? $line->days : 1 }}</td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary font-monospace">{{ $line->item_code }}</span>
                                </td>
                                <td class="text-end font-monospace fw-bold">{{ number_format((float) $line->quantity, 2) }}</td>
                                <td class="text-end font-monospace text-muted fw-semibold">₹{{ number_format((float) $line->hire_rate, 2) }}</td>
                                <td class="text-end font-monospace text-primary fw-bold">₹{{ number_format((float) $line->calculated_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No line items attached to this work order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="4" class="text-end text-uppercase small text-muted">Total Quantity:</td>
                            <td class="text-end font-monospace text-dark fs-6">{{ number_format((float) $workOrder->items->sum('quantity'), 2) }}</td>
                            <td class="text-end text-uppercase small text-muted">Total:</td>
                            <td class="text-end font-monospace text-primary fs-6">₹{{ number_format((float) $workOrder->total_calculated, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Total, GST, and Final Total Summary Box -->
            <div class="row justify-content-end mb-4">
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="card border border-light-subtle shadow-sm rounded-3 bg-light">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-semibold">Total:</span>
                                <span class="fw-bold font-monospace text-dark fs-6">₹{{ number_format((float) $workOrder->total_calculated, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-semibold">{{ $workOrder->gst_rate_label }}% GST:</span>
                                <span class="fw-bold font-monospace text-secondary fs-6">₹{{ number_format((float) $workOrder->gst_amount_calculated, 2) }}</span>
                            </div>
                            <hr class="my-2 border-secondary-subtle">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark fs-6">Final Total:</span>
                                <span class="fw-bold font-monospace text-primary fs-5">₹{{ number_format((float) $workOrder->final_total_calculated, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Item Description Section -->
            @if ($workOrder->description)
                <div class="p-3 rounded border bg-light mb-2">
                    <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text text-primary"></i> Item Description
                    </h6>
                    <div class="small text-muted" style="white-space: pre-line;">{{ $workOrder->description }}</div>
                </div>
            @endif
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
