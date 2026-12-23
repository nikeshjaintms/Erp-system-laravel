@extends('layouts.admin')

@section('title', 'Challan #' . $issue->issue_no . ' - Issue To Client')
@section('page_title', 'Issue To Client Details')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.issue-to-client.index') }}">Issue To Client</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $issue->issue_no }}</li>
@endsection

@section('actions')
    <a href="{{ route('admin.issue-to-client.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    <a href="{{ route('admin.issue-to-client.create') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> New Issue
    </a>
    @if($issue->status !== 'Approved')
        <button type="button" 
                class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm"
                data-bs-toggle="modal" 
                data-bs-target="#approveConfirmModal" 
                data-action="{{ route('admin.issue-to-client.approve', $issue) }}" 
                data-name="Challan #{{ $issue->issue_no }}">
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
            data-action="{{ route('admin.issue-to-client.send-email', $issue) }}" 
            data-name="Challan #{{ $issue->issue_no }}" 
            data-email="{{ $issue->client?->email ?? '' }}">
        <i class="bi bi-envelope"></i> Send Email
    </button>
    <button type="button" class="btn btn-danger btn-sm d-flex align-items-center gap-1 shadow-sm" onclick="downloadIssuePdf(this, '{{ route('admin.issue-to-client.pdf', ['issue_to_client' => $issue, 'stream' => 1]) }}', 'Issue-Challan-{{ $issue->issue_no }}.pdf');">
        <i class="bi bi-file-earmark-pdf"></i> Download PDF
    </button>
    <a href="{{ route('admin.issue-to-client.pdf', ['issue_to_client' => $issue, 'stream' => 1]) }}" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" target="_blank">
        <i class="bi bi-eye"></i> View PDF
    </a>
    <button type="button" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-1" onclick="window.print();">
        <i class="bi bi-printer"></i> Print Delivery Challan
    </button>
@endsection

@push('styles')
<style>
    /* Styling for the Official Challan Box to replicate physical voucher */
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

    /* Items Table */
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
        font-size: 13px;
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
        font-size: 12.5px;
    }

    /* Transport Table */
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
        #official-challan-document, #official-challan-document * {
            visibility: visible;
        }
        #official-challan-document {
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
    <!-- Main Official Challan View (Matches PDF) -->
    <div class="col-12 col-xl-8">
        <div class="card card-erp shadow-sm border-0 mb-4" id="official-challan-document">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3 no-print">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace px-2 py-1">
                        <i class="bi bi-file-earmark-pdf me-1"></i>PDF Template Layout
                    </span>
                    <span class="fw-bold text-dark">Official Issue Challan Voucher</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="downloadIssuePdf(this, '{{ route('admin.issue-to-client.pdf', ['issue_to_client' => $issue, 'stream' => 1]) }}', 'Issue-Challan-{{ $issue->issue_no }}.pdf');">
                        <i class="bi bi-download me-1"></i> Download
                    </button>
                    <a href="{{ route('admin.issue-to-client.pdf', ['issue_to_client' => $issue, 'stream' => 1]) }}" class="btn btn-outline-secondary btn-sm" target="_blank">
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
                <div class="text-center fw-bold fs-5 mb-2" style="letter-spacing: 0.5px;">ISSUE CHALLAN</div>

                <!-- Company Header -->
                <div class="text-start mb-3" style="color: #111827 !important;">
                    <div class="fw-bold fs-6" style="color: #111827 !important;">{{ $issue->godown ?: 'KAMDHENU SHUTTERING STORE' }}</div>
                    <div class="small" style="color: #111827 !important;">SURVEY NO 80-A AND 80-B, MOTA SANJA, Jhagadiya Industrial Area</div>
                    <div class="small" style="color: #111827 !important;">DISTT: - Bharuch, GJ-393110</div>
                    <div class="small" style="color: #111827 !important;">GST NO:24ABGFK5390N1ZU Dt. (16.12.2026) STATE CODE 24 (GJ)</div>
                    <div class="small" style="color: #111827 !important;">HSN CODE 73084000 SAC CODE:997313</div>
                    <div class="small" style="color: #111827 !important;">PH NO: 7065023600,9899272586</div>
                </div>

                <!-- Slogan Banner -->
                <div class="text-center fw-bold fs-6 my-2 py-1" style="letter-spacing: 0.8px;">
                    GOODS FOR HIRE NOT FOR SALE
                </div>

                <!-- Receiver & Challan Details Box -->
                <table class="challan-border-box">
                    <tr>
                        <!-- Left: Receiver -->
                        <td class="challan-col-left">
                            <div class="challan-table-header">Details Of Receiver</div>
                            <table class="meta-inner-table">
                                <tr>
                                    <td class="label">Name</td>
                                    <td class="fw-bold text-uppercase">{{ $issue->client->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Billing Address</td>
                                    <td>{{ $issue->billing_address ?: ($issue->client->permanent_address ?: $issue->client->site_address) }}</td>
                                </tr>
                                <tr>
                                    <td class="label">State Code</td>
                                    <td>{{ substr($issue->client->gst_number ?? '24', 0, 2) ?: '24' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">GSTIN No</td>
                                    <td class="fw-bold">{{ $issue->client->gst_number ?: ($issue->transporter_gst_no ?: '24ABKFS3673C1Z7') }}</td>
                                </tr>
                            </table>
                        </td>

                        <!-- Right: Challan & Site -->
                        <td class="challan-col-right">
                            <div class="challan-table-header d-flex justify-content-between">
                                <span>Challan No.</span>
                                <span>{{ $issue->issue_no }}</span>
                            </div>
                            <table class="meta-inner-table">
                                <tr>
                                    <td class="label">Date</td>
                                    <td>{{ $issue->date->format('d-M-Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Site Address</td>
                                    <td>{{ $issue->site_address ?: ($issue->client->site_address ?: '—') }}</td>
                                </tr>
                                <tr>
                                    <td class="label">State Code</td>
                                    <td>{{ substr($issue->client->gst_number ?? '24', 0, 2) ?: '24' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">GSTIN No</td>
                                    <td class="fw-bold">{{ $issue->client->gst_number ?: ($issue->transporter_gst_no ?: '24ABKFS3673C1Z7') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Items Table -->
                <table class="challan-items-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="text-center">SNo.</th>
                            <th>LEASING SERVICES</th>
                            <th style="width: 100px;" class="text-center">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($issue->items as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="fw-bold text-uppercase">{{ $item->item_name }}</td>
                                <td class="text-center fw-bold">{{ (float) $item->quantity == (int) $item->quantity ? (int) $item->quantity : number_format((float) $item->quantity, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">No line items.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-start">
                                Total Qty : <span class="ms-3">{{ $totalQtyInWords ?? number_format((float) $issue->total_quantity, 2) . ' Only' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="float-start fw-bold">Total</span>
                                <span>{{ (float) $issue->total_quantity == (int) $issue->total_quantity ? (int) $issue->total_quantity : number_format((float) $issue->total_quantity, 2) }}</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Transport Grid -->
                <table class="challan-transport-table">
                    <tr>
                        <td class="lbl">Vehicle No.</td>
                        <td style="width: 35%;" class="fw-bold">{{ $issue->vehicle_number ?: 'GJ16AX2027' }}</td>
                        <td class="lbl">Weight</td>
                        <td>{{ number_format((float) ($issue->total_weight_actual ?: ($issue->total_weight_kg ?: $issue->total_weight_manual)), 2) }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Transporter</td>
                        <td colspan="3">{{ $issue->transporter_name ?: 'SELF PARTY' }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Driver Name</td>
                        <td>{{ $issue->driver_name ?: 'CHTRSI BHAI' }}</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="lbl">Mode of Transport</td>
                        <td>{{ strtoupper($issue->mode_of_transport ?: 'BY ROAD') }}</td>
                        <td class="lbl">Driver Mob No</td>
                        <td>{{ $issue->driver_mobile_no ?: '9724260359' }}</td>
                    </tr>
                </table>

                <!-- Terms & Conditions Block -->
                <div class="mt-4 pt-2">
                    <div class="fw-bold small mb-1">TERMS</div>
                    <ol class="small ps-3 mb-0" style="line-height: 1.5; font-size: 11px;">
                        <li>The Customer is responsible for loss of material.</li>
                        <li>The customer will receive &amp; return material at his own expense and responsibility.</li>
                        <li>There will be holiday on sunday.</li>
                        <li>Taking of goods will be till 4 P.M.</li>
                        <li>All disputes are subject to gurgaon jurisdiction only.</li>
                        <li>If material is unreturned to Sumit Shuttering Store, loss charge would be applicable.</li>
                    </ol>
                </div>

                <!-- Signature Block -->
                <table class="w-100 mt-5 pt-4" style="font-size: 12px; font-weight: bold;">
                    <tr>
                        <td style="width: 40%; text-align: left;">
                            Clerk Signature ________________________
                        </td>
                        <td style="width: 35%; text-align: center;">
                            Please pay truck fare ________________
                        </td>
                        <td style="width: 25%; text-align: right;">
                            Receiver Signature _________
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Full ERP Audit Details (No Print) -->
    <div class="col-12 col-xl-4 no-print">
        <!-- Challan Status & Quick Info -->
        <div class="card card-erp shadow-sm border-0 mb-3">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Challan Status &amp; Meta</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Status:</span>
                    <span class="badge {{ $issue->status === 'Dispatched' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }} rounded-pill px-3 py-1">
                        {{ $issue->status }}
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Godown / Location:</span>
                    <span class="fw-semibold text-dark small">{{ $issue->godown }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Challan Date:</span>
                    <span class="fw-semibold text-dark small">{{ $issue->date->format('d M, Y') }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Client Ref No:</span>
                    <span class="font-monospace small">{{ $issue->client_ref_no ?: '—' }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Billing Code:</span>
                    <span class="font-monospace small">{{ $issue->billing_code ?: '—' }}</span>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="card card-erp shadow-sm border-0 mb-3">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-receipt text-success me-2"></i>Tax &amp; Valuations</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Approx Taxable Amt:</span>
                    <span class="font-monospace fw-bold">₹{{ number_format((float) ($issue->approx_taxable_amt ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">CGST ({{ $issue->cgst_rate }}%):</span>
                    <span class="font-monospace">₹{{ number_format((float) ($issue->cgst_amount ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">SGST ({{ $issue->sgst_rate }}%):</span>
                    <span class="font-monospace">₹{{ number_format((float) ($issue->sgst_amount ?? 0), 2) }}</span>
                </div>
                @if($issue->igst_amount > 0)
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">IGST ({{ $issue->igst_rate }}%):</span>
                        <span class="font-monospace">₹{{ number_format((float) $issue->igst_amount, 2) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                    <span class="fw-bold text-dark">Net Amount:</span>
                    <span class="fs-5 fw-bold text-primary font-monospace">₹{{ number_format((float) ($issue->net_amount ?? 0), 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Logistics Charges Breakdown -->
        <div class="card card-erp shadow-sm border-0 mb-3">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-tag text-info me-2"></i>Logistics Charges</h6>
            </div>
            <div class="card-body small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Cartage:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($issue->cartage ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Loading:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($issue->loading ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Unloading:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($issue->unloading ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">LAFFA Charges:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($issue->laffa_charges ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Green Tax:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($issue->green_tax ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Misc Charges:</span>
                    <span class="font-monospace">₹{{ number_format((float) ($issue->misc_charges ?? 0), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                    <span class="fw-semibold text-dark">Approx Value Of Goods:</span>
                    <span class="font-monospace fw-bold text-dark">₹{{ number_format((float) ($issue->approx_value_of_goods ?? 0), 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Dispatch & Driver Details -->
        <div class="card card-erp shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-truck text-secondary me-2"></i>Vehicle &amp; Dispatch Meta</h6>
            </div>
            <div class="card-body small">
                <div class="mb-2"><strong>Transporter:</strong> {{ $issue->transporter_name ?: '—' }} (GST: {{ $issue->transporter_gst_no ?: '—' }})</div>
                <div class="mb-2"><strong>E-Way Bill:</strong> <span class="font-monospace">{{ $issue->eway_bill_no ?: '—' }}</span> (Date: {{ $issue->eway_billing_date?->format('d-M-Y') ?: '—' }})</div>
                <div class="mb-2"><strong>GR No / Date:</strong> {{ $issue->gr_no ?: '—' }} / {{ $issue->gr_date?->format('d-M-Y') ?: '—' }}</div>
                <div class="mb-2"><strong>Gate Entry No:</strong> {{ $issue->gate_entry_no ?: '—' }}</div>
                <div class="mb-2"><strong>Truck In / Out:</strong> {{ ($issue->truck_in_time ?: '—') . ' / ' . ($issue->truck_out_time ?: '—') }}</div>
                <div class="mb-2"><strong>Driver License:</strong> {{ $issue->driver_license ?: '—' }}</div>
                <div class="mb-2"><strong>Driver Aadhaar:</strong> {{ $issue->driver_aadhaar_no ?: '—' }}</div>
                @if($issue->description)
                    <div class="border-top pt-2 mt-2">
                        <strong>Remarks / Load Information:</strong>
                        <div class="text-muted" style="white-space: pre-line;">{{ $issue->description }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('admin.issue-to-client.partials.modals')
@endsection

@push('scripts')
<script>
function downloadIssuePdf(btn, streamUrl, filename) {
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
            // Fallback to direct navigation if fetch fails
            window.open(streamUrl, '_blank');
            btn.innerHTML = originalContent;
            btn.disabled = false;
        });
}
</script>
@endpush
