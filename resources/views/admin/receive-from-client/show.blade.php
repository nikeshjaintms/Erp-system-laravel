@extends('layouts.admin')

@section('title', 'Receive Voucher #' . $receive->receive_no . ' - Receive From Client')
@section('page_title', 'Material Receive Voucher')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.receive-from-client.index') }}">Receive From Client</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $receive->receive_no }}</li>
@endsection

@section('actions')
    <a href="{{ route('admin.receive-from-client.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    <a href="{{ route('admin.receive-from-client.create') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> New Voucher
    </a>
    <a href="{{ route('admin.billing.create', ['receive_id' => $receive->id]) }}" class="btn btn-info btn-sm text-white d-flex align-items-center gap-1 shadow-sm">
        <i class="bi bi-receipt"></i> Generate Bill
    </a>
    @if($receive->status !== 'Approved')
        <button type="button" 
                class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm"
                data-bs-toggle="modal" 
                data-bs-target="#approveConfirmModal" 
                data-action="{{ route('admin.receive-from-client.approve', $receive) }}" 
                data-name="Receive Voucher #{{ $receive->receive_no }}">
            <i class="bi bi-check-circle"></i> Approve
        </button>
    @else
        <span class="badge bg-success text-white px-2 py-1 align-self-center d-flex align-items-center gap-1">
            <i class="bi bi-check-circle-fill"></i> Approved
        </span>
    @endif
    <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-whatsapp"></i> Send WhatsApp
    </a>
    <button type="button" 
            class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1"
            data-bs-toggle="modal" 
            data-bs-target="#sendEmailModal" 
            data-action="{{ route('admin.receive-from-client.send-email', $receive) }}" 
            data-name="Receive Voucher #{{ $receive->receive_no }}" 
            data-email="{{ $receive->client?->email ?? '' }}">
        <i class="bi bi-envelope"></i> Send Email
    </button>
    <button type="button" class="btn btn-danger btn-sm d-flex align-items-center gap-1 shadow-sm" onclick="downloadReceivePdf(this, '{{ route('admin.receive-from-client.pdf', ['receive_from_client' => $receive, 'stream' => 1]) }}', 'Receive-Challan-{{ $receive->receive_no }}.pdf');">
        <i class="bi bi-file-earmark-pdf"></i> Download PDF
    </button>
    <a href="{{ route('admin.receive-from-client.pdf', ['receive_from_client' => $receive, 'stream' => 1]) }}" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" target="_blank">
        <i class="bi bi-eye"></i> View PDF
    </a>
    <button type="button" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-1" onclick="window.print();">
        <i class="bi bi-printer"></i> Print Inward Challan
    </button>
@endsection

@push('styles')
<style>
    .official-challan-paper {
        background: #ffffff !important;
        max-width: 820px;
        margin: 0 auto;
        padding: 24px;
        color: #111827 !important;
        font-family: Arial, sans-serif;
    }
    [data-bs-theme="dark"] .official-challan-paper,
    [data-bs-theme="dark"] .official-challan-paper * {
        color: #111827 !important;
        background-color: transparent;
    }
    [data-bs-theme="dark"] .official-challan-paper {
        background-color: #ffffff !important;
    }
    .challan-border-box {
        border: 1.5px solid #000;
        width: 100%;
        border-collapse: collapse;
    }
    .challan-border-box td {
        padding: 0;
        vertical-align: top;
    }
    .challan-col-left {
        width: 55%;
        border-right: 1.5px solid #000;
    }
    .challan-col-right {
        width: 45%;
    }
    .challan-table-header {
        background-color: #e5e7eb;
        font-weight: bold;
        font-size: 13px;
        padding: 5px 8px;
        border-bottom: 1px solid #000;
        color: #000;
    }
    .meta-inner-table {
        width: 100%;
        border-collapse: collapse;
    }
    .meta-inner-table td {
        padding: 4px 8px;
        font-size: 12px;
        vertical-align: top;
    }
    .meta-inner-table .label {
        font-weight: bold;
        width: 110px;
        color: #000;
    }
    .challan-items-table {
        width: 100%;
        border-collapse: collapse;
        border-left: 1.5px solid #000;
        border-right: 1.5px solid #000;
        border-bottom: 1.5px solid #000;
    }
    .challan-items-table th {
        background-color: #e5e7eb;
        border-top: 1.5px solid #000;
        border-bottom: 1.5px solid #000;
        border-right: 1px solid #000;
        padding: 6px 8px;
        font-size: 12.5px;
        font-weight: bold;
        color: #000;
    }
    .challan-items-table th:last-child {
        border-right: none;
    }
    .challan-items-table td {
        padding: 6px 8px;
        font-size: 12px;
        border-bottom: 1px solid #000;
        border-right: 1px solid #000;
    }
    .challan-items-table td:last-child {
        border-right: none;
    }
    .challan-items-table tfoot td {
        background-color: #f3f4f6;
        font-weight: bold;
        border-top: 1px solid #000;
        border-bottom: none;
        padding: 6px 8px;
        font-size: 12px;
    }
    .challan-transport-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 14px;
        font-size: 12px;
    }
    .challan-transport-table td {
        padding: 3px 0;
        vertical-align: top;
    }
    .challan-transport-table .lbl {
        font-weight: bold;
        width: 150px;
        color: #000;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        #official-receive-document, #official-receive-document * {
            visibility: visible;
        }
        #official-receive-document {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 0;
            margin: 0;
            box-shadow: none !important;
            border: none !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="row g-4">
    <!-- Main Official Receive Challan View (Matches PDF) -->
    <div class="col-12 col-xl-8">
        <div class="card card-erp shadow-sm border-0 mb-4" id="official-receive-document">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3 no-print">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace px-2 py-1">
                        <i class="bi bi-box-arrow-in-down me-1"></i>Inward Material Voucher
                    </span>
                    <span class="fw-bold text-dark">Material Return Receipt</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="downloadReceivePdf(this, '{{ route('admin.receive-from-client.pdf', ['receive_from_client' => $receive, 'stream' => 1]) }}', 'Receive-Challan-{{ $receive->receive_no }}.pdf');">
                        <i class="bi bi-download me-1"></i> Download PDF
                    </button>
                    <a href="{{ route('admin.receive-from-client.pdf', ['receive_from_client' => $receive, 'stream' => 1]) }}" class="btn btn-outline-secondary btn-sm" target="_blank">
                        <i class="bi bi-eye me-1"></i> Preview
                    </a>
                </div>
            </div>

            <div class="card-body p-4 official-challan-paper position-relative">
                @if(file_exists(public_path('Kamdhenu industries logo.png')))
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.08; pointer-events: none; z-index: 1; width: 340px; text-align: center;">
                        <img src="{{ asset('Kamdhenu industries logo.png') }}" alt="Watermark" style="width: 100%; height: auto;">
                    </div>
                @endif
                <!-- Title -->
                <div class="text-center fw-bold fs-5 mb-2" style="letter-spacing: 0.5px;">RECIEVE CHALLAN</div>

                <!-- Company Header -->
                <div class="text-start mb-3" style="color: #111827 !important;">
                    <div class="fw-bold fs-6" style="color: #111827 !important;">{{ $receive->godown ?: 'KAMDHENU SHUTTERING STORE' }}</div>
                    <div class="small" style="color: #111827 !important;">SURVEY NO 80-A AND 80-B, MOTA SANJA, Jhagadiya Industrial Area</div>
                    <div class="small" style="color: #111827 !important;">DISTT: - Bharuch, GJ-393110</div>
                    <div class="small" style="color: #111827 !important;">GST NO:24ABGFK5390N1ZU Dt. (16.12.2026) STATE CODE 24 (GJ)</div>
                    <div class="small" style="color: #111827 !important;">HSN CODE 73084000 SAC CODE:997313</div>
                    <div class="small" style="color: #111827 !important;">PH NO: 7065023600,9899272586</div>
                </div>

                <!-- Banner -->
                <div class="text-center fw-bold fs-6 my-2 py-1" style="letter-spacing: 0.8px;">
                    MATERIAL RETURNED FROM HIRE
                </div>

                <!-- Receiver / Sender Box -->
                <table class="challan-border-box">
                    <tr>
                        <!-- Left: Client Info -->
                        <td class="challan-col-left">
                            <div class="challan-table-header">Received From Client</div>
                            <table class="meta-inner-table">
                                <tr>
                                    <td class="label">Client Name</td>
                                    <td class="fw-bold text-uppercase">{{ $receive->client->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Returning Site</td>
                                    <td>{{ $receive->site_address ?: ($receive->client->site_address ?: '—') }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Billing Address</td>
                                    <td>{{ $receive->billing_address ?: ($receive->client->permanent_address ?: '—') }}</td>
                                </tr>
                                <tr>
                                    <td class="label">GSTIN No</td>
                                    <td class="fw-bold font-monospace">{{ $receive->client->gst_number ?: '24ABKFS3673C1Z7' }}</td>
                                </tr>
                            </table>
                        </td>

                        <!-- Right: Voucher Details -->
                        <td class="challan-col-right">
                            <div class="challan-table-header d-flex justify-content-between">
                                <span>Receive No.</span>
                                <span>{{ $receive->receive_no }}</span>
                            </div>
                            <table class="meta-inner-table">
                                <tr>
                                    <td class="label">Date</td>
                                    <td>{{ $receive->date->format('d-M-Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Client Ref #</td>
                                    <td>{{ $receive->client_ref_no ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Billing Code</td>
                                    <td>{{ $receive->billing_code ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Receiving Godown</td>
                                    <td class="fw-bold">{{ $receive->godown }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Items Table -->
                <table class="challan-items-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;" class="text-center">SNo.</th>
                            <th>Item Description</th>
                            <th style="width: 80px;" class="text-center">Returned</th>
                            <th style="width: 80px;" class="text-center text-danger">Rejected</th>
                            <th style="width: 80px;" class="text-center text-success">Accepted</th>
                            <th style="width: 90px;" class="text-end">Breakage/Rep</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($receive->items as $index => $item)
                            @php
                                $accepted = max(0, (float) $item->quantity - (float) $item->rejected_qty);
                                $rowCharge = (float) $item->breakage_amt + (float) $item->repair_amt;
                            @endphp
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-uppercase">{{ $item->item_name }}</div>
                                    <div class="small text-muted font-monospace">{{ $item->item_code }}</div>
                                </td>
                                <td class="text-center fw-bold">{{ (float) $item->quantity == (int) $item->quantity ? (int) $item->quantity : number_format((float) $item->quantity, 2) }}</td>
                                <td class="text-center font-monospace text-danger">{{ (float) $item->rejected_qty > 0 ? ((float) $item->rejected_qty == (int) $item->rejected_qty ? (int) $item->rejected_qty : number_format((float) $item->rejected_qty, 2)) : '—' }}</td>
                                <td class="text-center font-monospace text-success fw-bold">{{ $accepted == (int) $accepted ? (int) $accepted : number_format($accepted, 2) }}</td>
                                <td class="text-end font-monospace">{{ $rowCharge > 0 ? '₹' . number_format($rowCharge, 2) : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No line items recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-start">
                                Total Qty : <span class="ms-3">{{ $totalQtyInWords }}</span>
                            </td>
                            <td class="text-center">{{ (float) $receive->total_quantity == (int) $receive->total_quantity ? (int) $receive->total_quantity : number_format((float) $receive->total_quantity, 2) }}</td>
                            <td class="text-center text-danger">{{ (float) $receive->total_rejected_qty > 0 ? number_format((float) $receive->total_rejected_qty, 2) : '0.00' }}</td>
                            <td class="text-center text-success">{{ number_format(max(0, (float) $receive->total_quantity - (float) $receive->total_rejected_qty), 2) }}</td>
                            <td class="text-end">₹{{ number_format((float) ($receive->total_breakage_amt + $receive->total_repair_amt), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Transport Grid -->
                <table class="challan-transport-table">
                    <tr>
                        <td class="lbl">Vehicle No.</td>
                        <td style="width: 35%;" class="fw-bold font-monospace">{{ $receive->vehicle_number ?: 'GJ16AX2027' }}</td>
                        <td class="lbl">Total Weight</td>
                        <td>{{ number_format((float) ($receive->total_weight_actual ?: $receive->total_weight_manual), 2) }} kg</td>
                    </tr>
                    <tr>
                        <td class="lbl">Transporter</td>
                        <td colspan="3">{{ $receive->transporter_name ?: 'SELF PARTY' }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Driver Name</td>
                        <td>{{ $receive->driver_name ?: '—' }}</td>
                        <td class="lbl">Driver Phone</td>
                        <td>{{ $receive->driver_mobile_no ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Mode of Transport</td>
                        <td>{{ strtoupper($receive->mode_of_transport ?: 'BY ROAD') }}</td>
                        <td class="lbl">Gate Entry No</td>
                        <td>{{ $receive->gate_entry_no ?: '—' }}</td>
                    </tr>
                </table>

                <!-- Terms -->
                <div class="mt-4 pt-2">
                    <div class="fw-bold small mb-1">INSPECTION &amp; RECEIPT TERMS</div>
                    <ol class="small ps-3 mb-0" style="line-height: 1.5; font-size: 11px;">
                        <li>Material received subject to quality inspection and counting verification at the godown.</li>
                        <li>Breakage, lost components, and repairable damages are assessed and billed as per agreed terms.</li>
                        <li>Rejected items must be collected by the client within 7 days of inspection notification.</li>
                        <li>All disputes are subject to local jurisdiction only.</li>
                    </ol>
                </div>

                <!-- Signatures -->
                <table class="w-100 mt-5 pt-4" style="font-size: 12px; font-weight: bold;">
                    <tr>
                        <td style="width: 40%; text-align: left;">
                            Store Keeper Signature ________________
                        </td>
                        <td style="width: 35%; text-align: center;">
                            Quality Inspector ________________
                        </td>
                        <td style="width: 25%; text-align: right;">
                            Driver / Carrier Signature _________
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Full ERP Audit Details (No Print) -->
    <div class="col-12 col-xl-4 no-print">
        <!-- Status & Meta Card -->
        <div class="card card-erp shadow-sm border-0 mb-3">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Receipt Status &amp; Meta</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Status:</span>
                    <span class="badge {{ $receive->status === 'Approved' ? 'bg-success text-white' : 'bg-primary-subtle text-primary border border-primary-subtle' }} rounded-pill px-3 py-1">
                        {{ $receive->status }}
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Godown Location:</span>
                    <span class="fw-semibold text-dark small">{{ $receive->godown }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Return Date:</span>
                    <span class="fw-semibold text-dark small">{{ $receive->date->format('d M, Y') }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Client Ref No:</span>
                    <span class="font-monospace small">{{ $receive->client_ref_no ?: '—' }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Against Issue Challan:</span>
                    @if(isset($linkedIssue) && $linkedIssue)
                        <a href="{{ route('admin.issue-to-client.show', $linkedIssue) }}" class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace text-decoration-none">
                            <i class="bi bi-box-arrow-up-right me-1"></i>{{ $linkedIssue->issue_no }}
                        </a>
                    @else
                        <span class="font-monospace small">{{ $receive->against_challan_no ?: '—' }}</span>
                    @endif
                </div>
                @if(isset($linkedIssueSummary) && $linkedIssueSummary)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Challan Return Status:</span>
                        @php
                            $retStatus = $linkedIssueSummary['return_status'];
                            $retBadgeClass = match ($retStatus) {
                                'Completed' => 'bg-success text-white',
                                'Partial' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                default => 'bg-secondary-subtle text-secondary border',
                            };
                        @endphp
                        <span class="badge {{ $retBadgeClass }} rounded-pill">
                            {{ $retStatus === 'Completed' ? 'Fully Returned' : ($retStatus === 'Partial' ? 'Partial Return' : 'Pending') }}
                            ({{ number_format($linkedIssueSummary['total_returned'], 2) }} / {{ number_format($linkedIssueSummary['total_issued'], 2) }})
                        </span>
                    </div>
                @endif
                @if($receive->work_order_no)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Work Order No:</span>
                        <span class="font-monospace small">{{ $receive->work_order_no }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Billing Code:</span>
                    <span class="font-monospace small">{{ $receive->billing_code ?: '—' }}</span>
                </div>
            </div>
        </div>

        <!-- Breakage & Repair Assessment -->
        <div class="card card-erp shadow-sm border-0 mb-3">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-tools text-warning me-2"></i>Damage &amp; Repair Assessment</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Total Rejected Quantity:</span>
                    <span class="font-monospace fw-bold text-danger">{{ number_format((float) $receive->total_rejected_qty, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Breakage Recovery Amount:</span>
                    <span class="font-monospace fw-bold text-danger">₹{{ number_format((float) $receive->total_breakage_amt, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Repair Recovery Amount:</span>
                    <span class="font-monospace fw-bold text-primary">₹{{ number_format((float) $receive->total_repair_amt, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                    <span class="fw-bold text-dark">Total Recovery:</span>
                    <span class="fs-5 fw-bold text-danger font-monospace">₹{{ number_format((float) ($receive->total_breakage_amt + $receive->total_repair_amt), 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Logistics Charges -->
        <div class="card card-erp shadow-sm border-0 mb-3">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-tag text-info me-2"></i>Inward Logistics Charges</h6>
            </div>
            <div class="card-body small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Cartage:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($receive->cartage ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Loading:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($receive->loading ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Unloading:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($receive->unloading ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Misc Charges:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($receive->misc_charges ?? 0), 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Dispatch & Driver Details -->
        <div class="card card-erp shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-truck text-secondary me-2"></i>Vehicle &amp; Gate Entry</h6>
            </div>
            <div class="card-body small">
                <div class="mb-2"><strong>Vehicle No:</strong> <span class="font-monospace fw-bold">{{ $receive->vehicle_number ?: '—' }}</span></div>
                <div class="mb-2"><strong>Gate Entry No:</strong> {{ $receive->gate_entry_no ?: '—' }}</div>
                <div class="mb-2"><strong>Transporter:</strong> {{ $receive->transporter_name ?: '—' }} (GST: {{ $receive->transporter_gst_no ?: '—' }})</div>
                <div class="mb-2"><strong>Truck In / Out:</strong> {{ ($receive->truck_in_time ?: '—') . ' / ' . ($receive->truck_out_time ?: '—') }}</div>
                <div class="mb-2"><strong>Driver:</strong> {{ $receive->driver_name ?: '—' }} (Ph: {{ $receive->driver_mobile_no ?: '—' }})</div>
                <div class="mb-2"><strong>Driver License:</strong> {{ $receive->driver_license ?: '—' }}</div>
                @if($receive->description)
                    <div class="border-top pt-2 mt-2">
                        <strong>Remarks / Unload Information:</strong>
                        <div class="text-muted" style="white-space: pre-line;">{{ $receive->description }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('admin.receive-from-client.partials.modals')
@endsection

@push('scripts')
<script>
function downloadReceivePdf(btn, streamUrl, filename) {
    const originalContent = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Downloading...';
    btn.disabled = true;

    fetch(streamUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.blob();
        })
        .then(blob => {
            const blobUrl = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = blobUrl;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            setTimeout(() => {
                window.URL.revokeObjectURL(blobUrl);
                link.remove();
            }, 500);
            btn.innerHTML = originalContent;
            btn.disabled = false;
        })
        .catch(err => {
            console.warn('Blob download fallback:', err);
            window.open(streamUrl, '_blank');
            btn.innerHTML = originalContent;
            btn.disabled = false;
        });
}
</script>
@endpush
