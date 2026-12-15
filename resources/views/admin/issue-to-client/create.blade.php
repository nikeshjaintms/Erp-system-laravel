@extends('layouts.admin')

@section('title', 'Issue To Client - Outward Material Dispatch')
@section('page_title', 'Issue To Client')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.issue-to-client.index') }}">Issue To Client</a></li>
    <li class="breadcrumb-item active" aria-current="page">New Issue</li>
@endsection

@push('styles')
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.375rem !important;
        display: flex !important;
        align-items: center !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 6px !important;
    }
    .table-issue .select2-container .select2-selection--single {
        height: 31px !important;
        min-height: 31px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.25rem !important;
        display: flex !important;
        align-items: center !important;
        font-size: 0.8125rem !important;
    }
    .table-issue .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 29px !important;
        font-size: 0.8125rem !important;
        padding-left: 0.5rem !important;
        color: #1e293b;
    }
    .table-issue .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 2px !important;
    }
    .table-issue .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 18px;
        font-size: 1rem;
        line-height: 29px;
    }
    .table-issue thead th {
        background-color: #1e293b !important;
        color: #f8fafc !important;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        vertical-align: middle;
        padding: 8px 10px;
    }
    .table-issue tbody td {
        vertical-align: middle;
        padding: 6px 8px;
    }
    .badge-pill-stat {
        font-size: 0.85rem;
        padding: 6px 14px;
        border-radius: 9999px;
    }
    /* Select2 is-invalid styling matching Bootstrap 5 form-control */
    .select2-container .select2-selection.is-invalid,
    .select2-container.is-invalid .select2-selection,
    .is-invalid + .select2-container .select2-selection {
        border-color: #dc3545 !important;
        padding-right: 2.25rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.75rem center !important;
        background-size: 1rem 1rem !important;
    }
</style>
@endpush

@section('content')
<form action="{{ route('admin.issue-to-client.store') }}" method="POST" id="issueToClientForm" novalidate>
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                <h6 class="mb-0 fw-bold">Please check form errors:</h6>
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <!-- Top Action Banner -->
    <div class="card card-erp shadow-sm border-0 mb-4 bg-dark text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-25 p-3 text-info">
                    <i class="bi bi-truck fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">Issue To Client <span class="badge bg-primary text-white ms-2" id="headerGodownBadge">{{ old('godown', 'SUMIT SHUTTERING STORE(GJ)') }}</span></h5>
                    <div class="small text-white-50">Outward Material Dispatch Challan &amp; Gate Pass</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.issue-to-client.create') }}" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-plus-circle"></i> New
                </a>
                <a href="{{ route('admin.issue-to-client.index') }}" class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-x-circle"></i> Close
                </a>
                <a href="{{ route('admin.issue-to-client.index') }}" class="btn btn-warning btn-sm d-flex align-items-center gap-1 text-dark">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <!-- Voucher Top Details Card -->
    <div class="card card-erp shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <!-- Left Details (6 cols) -->
                <div class="col-12 col-lg-6">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Issue No <span class="text-danger">*</span></label>
                            <input type="text" name="issue_no" class="form-control font-monospace fw-bold bg-light" value="{{ old('issue_no', $suggestedIssueNo) }}" readonly>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Dispatch Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}">
                            <div class="invalid-feedback">@error('date') {{ $message }} @else The Dispatch Date field is required. @enderror</div>
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-semibold text-muted mb-0">Client Code &amp; Name <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-outline-info btn-xs py-0 px-2 rounded-pill" id="btnShowClientStock" style="font-size: 0.75rem;">
                                    <i class="bi bi-boxes me-1"></i> Show stock at client
                                </button>
                            </div>
                            <select name="client_id" id="clientSelect" class="form-select select2-basic">
                                <option value="">-- Search &amp; Select Client --</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}" 
                                            data-code="{{ $c->client_code }}"
                                            data-phone="{{ $c->phone }}"
                                            data-email="{{ $c->email }}"
                                            data-gst="{{ $c->gst_number }}"
                                            data-site="{{ $c->site_address }}"
                                            data-billing="{{ $c->permanent_address }}"
                                            {{ old('client_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->client_code ? '['.$c->client_code.'] ' : '' }}{{ $c->name }} ({{ $c->phone ?: 'No Phone' }})
                                    </option>
                                @endforeach
                            </select>
                            <div id="clientErrorFeedback" class="invalid-feedback text-danger small mt-1 @error('client_id') d-block @else d-none @enderror">
                                @error('client_id') {{ $message }} @else The Client field is required. @enderror
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Billing Code <span class="text-danger">*</span></label>
                            <input type="text" name="billing_code" class="form-control @error('billing_code') is-invalid @enderror" placeholder="Select or Enter Billing Code" value="{{ old('billing_code') }}">
                            <div class="invalid-feedback">@error('billing_code') {{ $message }} @else The Billing Code field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Client Ref No <span class="text-danger">*</span></label>
                            <input type="text" name="client_ref_no" class="form-control @error('client_ref_no') is-invalid @enderror" placeholder="Client Ref / Gate Pass #" value="{{ old('client_ref_no') }}">
                            <div class="invalid-feedback">@error('client_ref_no') {{ $message }} @else The Client Ref No field is required. @enderror</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-muted mb-1">Dispatch Godown <span class="text-danger">*</span></label>
                            <select name="godown" id="godownSelect" class="form-select @error('godown') is-invalid @enderror">
                                @foreach($godowns as $godown)
                                    <option value="{{ $godown->name }}" {{ old('godown', 'SUMIT SHUTTERING STORE(GJ)') == $godown->name ? 'selected' : '' }}>
                                        {{ $godown->name }} ({{ $godown->location }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">@error('godown') {{ $message }} @else The Dispatch Godown field is required. @enderror</div>
                        </div>
                    </div>
                </div>

                <!-- Right Details: Site & Billing Addresses (6 cols) -->
                <div class="col-12 col-lg-6">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-3 bg-light rounded border h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold text-success"><i class="bi bi-geo-alt me-1"></i> Site Address (Delivery Site) <span class="text-danger">*</span></span>
                                    <span class="badge bg-success-subtle text-success">Delivery / Project Site</span>
                                </div>
                                <textarea name="site_address" id="siteAddressInput" class="form-control form-control-sm bg-white @error('site_address') is-invalid @enderror" rows="3" placeholder="Site Address auto-fills upon client selection...">{{ old('site_address') }}</textarea>
                                <div class="invalid-feedback">@error('site_address') {{ $message }} @else The Site Address field is required. @enderror</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 bg-light rounded border h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold text-secondary"><i class="bi bi-building me-1"></i> Billing Address <span class="text-danger">*</span></span>
                                    <span class="badge bg-secondary-subtle text-secondary">Head Office</span>
                                </div>
                                <textarea name="billing_address" id="billingAddressInput" class="form-control form-control-sm bg-white @error('billing_address') is-invalid @enderror" rows="3" placeholder="Billing Address auto-fills upon client selection...">{{ old('billing_address') }}</textarea>
                                <div class="invalid-feedback">@error('billing_address') {{ $message }} @else The Billing Address field is required. @enderror</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Counters & Action Pill Bar -->
    <div class="card card-erp shadow-sm border-0 mb-3 bg-white">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <ul class="nav nav-pills" id="issueTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="items-tab" data-bs-toggle="pill" data-bs-target="#tab-items" type="button" role="tab" aria-controls="tab-items" aria-selected="true">
                        <i class="bi bi-list-check"></i> Items Table
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="details-tab" data-bs-toggle="pill" data-bs-target="#tab-details" type="button" role="tab" aria-controls="tab-details" aria-selected="false">
                        <i class="bi bi-truck"></i> Transport &amp; Details
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="tax-tab" data-bs-toggle="pill" data-bs-target="#tab-tax" type="button" role="tab" aria-controls="tab-tax" aria-selected="false">
                        <i class="bi bi-receipt"></i> Approx Tax &amp; E-Waybill
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="badge bg-success-subtle text-success border border-success-subtle badge-pill-stat">
                    <span>Total Qty: </span><strong class="font-monospace fs-6" id="statTotalQuantity">0.00</strong>
                </div>
                <div class="badge bg-primary-subtle text-primary border border-primary-subtle badge-pill-stat">
                    <span>Actual Wt: </span><strong class="font-monospace fs-6" id="statWeightActual">0.00 kg</strong>
                </div>
                <div class="badge bg-light text-dark border badge-pill-stat">
                    <span>Manual Wt: </span><strong class="font-monospace fs-6" id="statWeightManual">0.00 kg</strong>
                    <input type="hidden" name="total_weight_manual" id="inputTotalWeightManual" value="0">
                </div>
                <div class="badge bg-info-subtle text-info border border-info-subtle badge-pill-stat">
                    <span>Net Amount: </span><strong class="font-monospace fs-6" id="statNetAmount">₹0.00</strong>
                </div>
                <div class="d-flex align-items-center gap-2 ms-2">
                    <button type="button" class="btn btn-sm btn-outline-success px-3 py-1 rounded-pill small fw-semibold shadow-sm" id="btnPendingWorkOrder" title="Pending Work Orders">
                        <i class="bi bi-hourglass-split me-1"></i> Pending Work Order
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger px-3 py-1 rounded-pill small fw-semibold shadow-sm" id="btnMarkCancel" title="Mark Bill to Cancel">
                        <i class="bi bi-slash-circle me-1"></i> Cancel Bill
                    </button>
                    <input type="hidden" name="status" id="issueStatusInput" value="Dispatched">
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Content -->
    <div class="tab-content" id="issueTabsContent">
        <!-- ==============================================
             TAB 1: ITEMS TABLE (IDENTICAL DESIGN TO RECEIVE FROM CLIENT)
             ============================================== -->
        <div class="tab-pane fade show active" id="tab-items" role="tabpanel" aria-labelledby="items-tab">

            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>Outward Line Items</h6>
                        <div class="small text-muted">Select dispatched items, enter quantities, rates, balance, weights, and work order details.</div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 shadow-sm" id="btnAddRow">
                        <i class="bi bi-plus-circle"></i> Add Line Item
                    </button>
                </div>

                <div class="card-body p-0">
                    <!-- Inline Feedback -->
                    <div id="tableItemErrorFeedback" class="alert alert-danger alert-sm py-2 px-3 m-3 mb-0 d-none d-flex align-items-center gap-2 small shadow-sm">
                        <i class="bi bi-exclamation-triangle-fill fs-6 text-danger"></i>
                        <span><strong>Items Required:</strong> Please select at least one item and enter a quantity greater than zero.</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-issue align-middle mb-0" id="itemsTable">
                            <thead>
                                <tr>
                                    <th style="width: 45px;" class="text-center">S.No</th>
                                    <th style="min-width: 280px;">Item Code &amp; Name</th>
                                    <th style="width: 160px;">
                                        Work Order No.
                                        <button type="button" class="btn btn-link btn-xs p-0 text-success text-decoration-none ms-1" id="btnThPendingWo" title="Click to view & select pending work orders" style="vertical-align: baseline;">
                                            <i class="bi bi-hourglass-split"></i>
                                        </button>
                                    </th>
                                    <th style="width: 110px;" class="text-end">Quantity *</th>
                                    <th style="width: 100px;" class="text-end">Rate (₹)</th>
                                    <th style="width: 100px;" class="text-end">Balance</th>
                                    <th style="width: 110px;" class="text-end">Item Wt (kg)</th>
                                    <th style="width: 120px;" class="text-end">Total Wt (kg)</th>
                                    <th style="width: 50px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="itemsTableBody">
                                <!-- Dynamic rows generated via JavaScript -->
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="3" class="text-end">Total Summary:</td>
                                    <td class="text-end font-monospace text-success fs-6" id="tfootTotalQty">0.00</td>
                                    <td></td>
                                    <td class="text-end font-monospace" id="tfootTotalBalance">0.00</td>
                                    <td></td>
                                    <td class="text-end font-monospace text-primary fs-6" id="tfootTotalWeight">0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==============================================
             TAB 2: DETAILS (TRANSPORT, VEHICLE, DRIVER & CHARGES)
             ============================================== -->
        <div class="tab-pane fade" id="tab-details" role="tabpanel" aria-labelledby="details-tab">

            <!-- Transporter Card -->
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-truck text-primary me-2"></i>Transporter &amp; E-Way Bill Details</h6>
                    <button type="button" class="btn btn-outline-primary btn-xs py-1 px-2 rounded-pill small" id="btnFillTransporterMaster" style="font-size: 0.75rem;">
                        <i class="bi bi-magic me-1"></i> Auto-fill Transporter
                    </button>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Transporter Id <span class="text-danger">*</span></label>
                            <input type="text" name="transporter_id" id="transporterIdInput" class="form-control form-control-sm @error('transporter_id') is-invalid @enderror" placeholder="e.g. TRANS-001" value="{{ old('transporter_id') }}">
                            <div class="invalid-feedback">@error('transporter_id') {{ $message }} @else The Transporter ID field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-5">
                            <label class="form-label small fw-semibold text-muted mb-1">Transporter Name <span class="text-danger">*</span></label>
                            <input type="text" name="transporter_name" id="transporterNameInput" class="form-control form-control-sm @error('transporter_name') is-invalid @enderror" placeholder="Enter Transporter Name" value="{{ old('transporter_name') }}">
                            <div class="invalid-feedback">@error('transporter_name') {{ $message }} @else The Transporter Name field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-muted mb-1">Transporter GST No <span class="text-danger">*</span></label>
                            <input type="text" name="transporter_gst_no" id="transporterGstInput" class="form-control form-control-sm font-monospace @error('transporter_gst_no') is-invalid @enderror" placeholder="e.g. 24AABCN1234F1Z5" value="{{ old('transporter_gst_no') }}">
                            <div class="invalid-feedback">@error('transporter_gst_no') {{ $message }} @else The Transporter GST No field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">E-Way Bill No <span class="text-danger">*</span></label>
                            <input type="text" name="eway_bill_no" class="form-control form-control-sm font-monospace @error('eway_bill_no') is-invalid @enderror" placeholder="e.g. EWB-9918273645" value="{{ old('eway_bill_no') }}">
                            <div class="invalid-feedback">@error('eway_bill_no') {{ $message }} @else The E-Way Bill No field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Eway Billing Date <span class="text-danger">*</span></label>
                            <input type="date" name="eway_billing_date" class="form-control form-control-sm @error('eway_billing_date') is-invalid @enderror" value="{{ old('eway_billing_date', date('Y-m-d')) }}">
                            <div class="invalid-feedback">@error('eway_billing_date') {{ $message }} @else The Eway Billing Date field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Sending State <span class="text-danger">*</span></label>
                            <select name="sending_state" class="form-select form-select-sm @error('sending_state') is-invalid @enderror">
                                @include('layouts.partials.indian-states-options', ['selected' => old('sending_state')])
                            </select>
                            <div class="invalid-feedback">@error('sending_state') {{ $message }} @else The Sending State field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Distance (km) <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="distance_km" class="form-control form-control-sm font-monospace erp-decimal-only @error('distance_km') is-invalid @enderror" placeholder="0.0" value="{{ old('distance_km') }}">
                            <div class="invalid-feedback">@error('distance_km') {{ $message }} @else The Distance (km) field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Root Permit No <span class="text-danger">*</span></label>
                            <input type="text" name="root_permit_no" class="form-control form-control-sm @error('root_permit_no') is-invalid @enderror" placeholder="e.g. RP-GJ-771" value="{{ old('root_permit_no') }}">
                            <div class="invalid-feedback">@error('root_permit_no') {{ $message }} @else The Root Permit No field is required. @enderror</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle & Gate Timing Card -->
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history text-info me-2"></i>Vehicle, Gate &amp; Dispatch Timing</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-muted mb-1">Vehicle Number <span class="text-danger">*</span></label>
                            <input type="text" name="vehicle_number" class="form-control form-control-sm font-monospace fw-bold @error('vehicle_number') is-invalid @enderror" placeholder="e.g. GJ-01-AB-1234" value="{{ old('vehicle_number') }}">
                            <div class="invalid-feedback">@error('vehicle_number') {{ $message }} @else The Vehicle Number field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-muted mb-1">Gate Entry No <span class="text-danger">*</span></label>
                            <input type="text" name="gate_entry_no" class="form-control form-control-sm @error('gate_entry_no') is-invalid @enderror" placeholder="e.g. GE-2026-001" value="{{ old('gate_entry_no') }}">
                            <div class="invalid-feedback">@error('gate_entry_no') {{ $message }} @else The Gate Entry No field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-muted mb-1">Total Weight(KG) <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="total_weight_kg" id="inputTotalWeightKg" class="form-control form-control-sm font-monospace erp-decimal-only @error('total_weight_kg') is-invalid @enderror" placeholder="0.00" value="{{ old('total_weight_kg') }}">
                            <div class="invalid-feedback">@error('total_weight_kg') {{ $message }} @else The Total Weight (kg) field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Truck In Time <span class="text-danger">*</span></label>
                            @include('layouts.partials.time-picker-input', ['name' => 'truck_in_time', 'id' => 'truckInTimeInput'])
                            <div class="invalid-feedback">@error('truck_in_time') {{ $message }} @else The Truck IN Time field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Truck Out Time <span class="text-danger">*</span></label>
                            @include('layouts.partials.time-picker-input', ['name' => 'truck_out_time', 'id' => 'truckOutTimeInput'])
                            <div class="invalid-feedback">@error('truck_out_time') {{ $message }} @else The Truck OUT Time field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Time Out Dispatch <span class="text-danger">*</span></label>
                            @include('layouts.partials.time-picker-input', ['name' => 'time_out_dispatch', 'id' => 'timeOutDispatchInput'])
                            <div class="invalid-feedback">@error('time_out_dispatch') {{ $message }} @else The Time Out Dispatch field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Toll Kanta Name <span class="text-danger">*</span></label>
                            <input type="text" name="toll_kanta_name" class="form-control form-control-sm @error('toll_kanta_name') is-invalid @enderror" placeholder="e.g. National Dharam Kanta" value="{{ old('toll_kanta_name') }}">
                            <div class="invalid-feedback">@error('toll_kanta_name') {{ $message }} @else The Toll Kanta Name field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Toll Receipt No <span class="text-danger">*</span></label>
                            <input type="text" name="toll_receipt_no" class="form-control form-control-sm @error('toll_receipt_no') is-invalid @enderror" placeholder="e.g. TR-8819" value="{{ old('toll_receipt_no') }}">
                            <div class="invalid-feedback">@error('toll_receipt_no') {{ $message }} @else The Toll Receipt No field is required. @enderror</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Driver & GR Card -->
            <div class="row g-4 mb-4">
                <div class="col-12 col-lg-6">
                    <div class="card card-erp shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-person-badge text-success me-2"></i>Driver Information</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Driver Name <span class="text-danger">*</span></label>
                                    <input type="text" name="driver_name" class="form-control form-control-sm @error('driver_name') is-invalid @enderror" placeholder="Driver Full Name" value="{{ old('driver_name') }}">
                                    <div class="invalid-feedback">@error('driver_name') {{ $message }} @else The Driver Name field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Driver Mobile No <span class="text-danger">*</span></label>
                                    <input type="text" inputmode="numeric" maxlength="10" name="driver_mobile_no" class="form-control form-control-sm font-monospace erp-integer-only @error('driver_mobile_no') is-invalid @enderror" placeholder="10 Digit Mobile" value="{{ old('driver_mobile_no') }}">
                                    <div class="invalid-feedback">@error('driver_mobile_no') {{ $message }} @else The Driver Mobile No field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Driver Aadhaar No <span class="text-danger">*</span></label>
                                    <input type="text" inputmode="numeric" maxlength="12" name="driver_aadhaar_no" class="form-control form-control-sm font-monospace erp-integer-only @error('driver_aadhaar_no') is-invalid @enderror" placeholder="12 Digit Aadhaar" value="{{ old('driver_aadhaar_no') }}">
                                    <div class="invalid-feedback">@error('driver_aadhaar_no') {{ $message }} @else The Driver Aadhaar No field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Driver License <span class="text-danger">*</span></label>
                                    <input type="text" name="driver_license" class="form-control form-control-sm font-monospace @error('driver_license') is-invalid @enderror" placeholder="e.g. GJ01-2019-001234" value="{{ old('driver_license') }}">
                                    <div class="invalid-feedback">@error('driver_license') {{ $message }} @else The Driver License No field is required. @enderror</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-muted mb-1">Driver Address <span class="text-danger">*</span></label>
                                    <input type="text" name="driver_address" class="form-control form-control-sm @error('driver_address') is-invalid @enderror" placeholder="Driver Residential Address" value="{{ old('driver_address') }}">
                                    <div class="invalid-feedback">@error('driver_address') {{ $message }} @else The Driver Address field is required. @enderror</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="card card-erp shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-file-earmark-ruled text-secondary me-2"></i>GR, Work Order &amp; Challan Settings</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">GR No <span class="text-danger">*</span></label>
                                    <input type="text" name="gr_no" class="form-control form-control-sm @error('gr_no') is-invalid @enderror" placeholder="e.g. GR-9901" value="{{ old('gr_no') }}">
                                    <div class="invalid-feedback">@error('gr_no') {{ $message }} @else The GR No field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">GR Date <span class="text-danger">*</span></label>
                                    <input type="date" name="gr_date" class="form-control form-control-sm @error('gr_date') is-invalid @enderror" value="{{ old('gr_date', date('Y-m-d')) }}">
                                    <div class="invalid-feedback">@error('gr_date') {{ $message }} @else The GR Date field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">GR To <span class="text-danger">*</span></label>
                                    <input type="text" name="gr_to" class="form-control form-control-sm @error('gr_to') is-invalid @enderror" placeholder="e.g. Site Destination" value="{{ old('gr_to') }}">
                                    <div class="invalid-feedback">@error('gr_to') {{ $message }} @else The GR To Destination field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">MT <span class="text-danger">*</span></label>
                                    <input type="text" name="mt" class="form-control form-control-sm @error('mt') is-invalid @enderror" placeholder="e.g. 16 MT" value="{{ old('mt') }}">
                                    <div class="invalid-feedback">@error('mt') {{ $message }} @else The MT Specification field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Valid Upto <span class="text-danger">*</span></label>
                                    <input type="date" name="valid_upto" class="form-control form-control-sm @error('valid_upto') is-invalid @enderror" value="{{ old('valid_upto', date('Y-m-d', strtotime('+30 days'))) }}">
                                    <div class="invalid-feedback">@error('valid_upto') {{ $message }} @else The Validity Date field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Mode Of Transport <span class="text-danger">*</span></label>
                                    <select name="mode_of_transport" class="form-select form-select-sm @error('mode_of_transport') is-invalid @enderror">
                                        <option value="By Road" {{ old('mode_of_transport', 'By Road') == 'By Road' ? 'selected' : '' }}>By Road</option>
                                        <option value="By Train" {{ old('mode_of_transport') == 'By Train' ? 'selected' : '' }}>By Train</option>
                                        <option value="Self Pickup" {{ old('mode_of_transport') == 'Self Pickup' ? 'selected' : '' }}>Self Pickup</option>
                                    </select>
                                    <div class="invalid-feedback">@error('mode_of_transport') {{ $message }} @else The Mode of Transport field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-semibold text-muted mb-0">Work Order No <span class="text-danger">*</span></label>
                                        <span id="woStatusBadge" class="badge bg-light text-muted border" style="display: none; font-size: 0.7rem;"></span>
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <input type="text" 
                                               name="work_order_no" 
                                               id="workOrderNoInput" 
                                               list="woDatalist" 
                                               class="form-control form-control-sm font-monospace @error('work_order_no') is-invalid @enderror" 
                                               placeholder="Auto-fetched or type manual WO#" 
                                               value="{{ old('work_order_no') }}" 
                                               autocomplete="off"
                                               required>
                                        <button class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" 
                                                type="button" 
                                                data-bs-toggle="dropdown" 
                                                aria-expanded="false" 
                                                id="btnWoDropdown" 
                                                title="Select from client's work orders">
                                            <span class="visually-hidden">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow" id="woDropdownMenu" style="max-height: 250px; overflow-y: auto;">
                                            <li><span class="dropdown-item-text text-muted small">Select a client first</span></li>
                                        </ul>
                                    </div>
                                    <datalist id="woDatalist"></datalist>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <div class="form-text text-muted small" id="woHelpText" style="font-size: 0.72rem;">
                                            Auto-fetched on client select, or enter manual Work Order #.
                                        </div>
                                    </div>
                                    <div class="invalid-feedback">@error('work_order_no') {{ $message }} @else The Work Order No field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Use Print Setting <span class="text-danger">*</span></label>
                                    <select name="use_print_setting" class="form-select form-select-sm @error('use_print_setting') is-invalid @enderror">
                                        <option value="Challan" {{ old('use_print_setting', 'Challan') == 'Challan' ? 'selected' : '' }}>Challan</option>
                                        <option value="Invoice" {{ old('use_print_setting') == 'Invoice' ? 'selected' : '' }}>Invoice</option>
                                    </select>
                                    <div class="invalid-feedback">@error('use_print_setting') {{ $message }} @else The Print Setting field is required. @enderror</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Logistics Charges Card -->
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-tag text-danger me-2"></i>Freight, Logistics Charges &amp; Goods Valuation</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Cartage <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="cartage" class="form-control form-control-sm font-monospace erp-decimal-only @error('cartage') is-invalid @enderror" placeholder="0.00" value="{{ old('cartage') }}">
                            <div class="invalid-feedback">@error('cartage') {{ $message }} @else The Cartage field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Cartage Rate / Ton <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="cartage_rate_per_ton" class="form-control form-control-sm font-monospace erp-decimal-only @error('cartage_rate_per_ton') is-invalid @enderror" placeholder="0.00" value="{{ old('cartage_rate_per_ton') }}">
                            <div class="invalid-feedback">@error('cartage_rate_per_ton') {{ $message }} @else The Cartage Rate / Ton field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Loading <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="loading" class="form-control form-control-sm font-monospace erp-decimal-only @error('loading') is-invalid @enderror" placeholder="0.00" value="{{ old('loading') }}">
                            <div class="invalid-feedback">@error('loading') {{ $message }} @else The Loading Charge field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Unloading <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="unloading" class="form-control form-control-sm font-monospace erp-decimal-only @error('unloading') is-invalid @enderror" placeholder="0.00" value="{{ old('unloading') }}">
                            <div class="invalid-feedback">@error('unloading') {{ $message }} @else The Unloading Charge field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">LAFFA Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="laffa_charges" class="form-control form-control-sm font-monospace erp-decimal-only @error('laffa_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('laffa_charges') }}">
                            <div class="invalid-feedback">@error('laffa_charges') {{ $message }} @else The LAFFA Charges field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Misc Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="misc_charges" class="form-control form-control-sm font-monospace erp-decimal-only @error('misc_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('misc_charges') }}">
                            <div class="invalid-feedback">@error('misc_charges') {{ $message }} @else The Misc Charges field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Green Tax <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="green_tax" class="form-control form-control-sm font-monospace erp-decimal-only @error('green_tax') is-invalid @enderror" placeholder="0.00" value="{{ old('green_tax') }}">
                            <div class="invalid-feedback">@error('green_tax') {{ $message }} @else The Green Tax field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Painting Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="painting_charges" class="form-control form-control-sm font-monospace erp-decimal-only @error('painting_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('painting_charges') }}">
                            <div class="invalid-feedback">@error('painting_charges') {{ $message }} @else The Painting Charges field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Dismantling Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="dismantling_charges" class="form-control form-control-sm font-monospace erp-decimal-only @error('dismantling_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('dismantling_charges') }}">
                            <div class="invalid-feedback">@error('dismantling_charges') {{ $message }} @else The Dismantling Charges field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Approx Value Of Goods <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="approx_value_of_goods" class="form-control form-control-sm font-monospace erp-decimal-only @error('approx_value_of_goods') is-invalid @enderror" placeholder="0.00" value="{{ old('approx_value_of_goods') }}">
                            <div class="invalid-feedback">@error('approx_value_of_goods') {{ $message }} @else The Approx Value of Goods field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Approx Tax Value <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="approx_tax_value" class="form-control form-control-sm font-monospace erp-decimal-only @error('approx_tax_value') is-invalid @enderror" placeholder="0.00" value="{{ old('approx_tax_value') }}">
                            <div class="invalid-feedback">@error('approx_tax_value') {{ $message }} @else The Approx Tax Value field is required. @enderror</div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
                                <label class="form-label small fw-semibold text-muted mb-0">Remarks / Dispatch Instructions (Load Information) <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-outline-primary btn-xs py-0 px-2 rounded-pill" id="btnAutoFillLoadInfo" style="font-size: 0.72rem;">
                                    <i class="bi bi-box-seam me-1"></i> Auto-fill Load Info
                                </button>
                            </div>
                            <textarea name="description" id="issueDescriptionInput" class="form-control form-control-sm @error('description') is-invalid @enderror" rows="3" placeholder="Load Information (loaded items, total qty, weight, vehicle, godown & dispatch time)...">{{ old('description') }}</textarea>
                            <div class="form-text text-muted small" style="font-size: 0.72rem;">
                                Auto-fills Load Information from outward items &amp; transport details (editable anytime).
                            </div>
                            <div class="invalid-feedback">@error('description') {{ $message }} @else The Remarks / Instructions field is required. @enderror</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==============================================
             TAB 3: TAX & E-WAYBILL
             ============================================== -->
        <div class="tab-pane fade" id="tab-tax" role="tabpanel" aria-labelledby="tax-tab">

            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-receipt text-success me-2"></i>Tax Calculations &amp; Net Amount Breakdown</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-12 col-lg-4">
                            <div class="p-4 rounded-3 border bg-light shadow-sm h-100">
                                <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Taxable Base Amount</h6>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Approx Taxable Amt (₹) <span class="text-danger">*</span></label>
                                    <input type="text" inputmode="decimal" name="approx_taxable_amt" id="taxTaxableAmt" class="form-control form-control-lg font-monospace fw-bold text-end erp-decimal-only" placeholder="0.00" value="{{ old('approx_taxable_amt') }}">
                                    <div class="invalid-feedback">@error('approx_taxable_amt') {{ $message }} @else The Approx Taxable Amount field is required. @enderror</div>
                                </div>
                                <div class="small text-muted">
                                    <i class="bi bi-info-circle me-1"></i> Enter approx taxable amount if applicable.
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-4">
                            <div class="p-4 rounded-3 border bg-white shadow-sm h-100">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                    <h6 class="fw-bold mb-0 text-dark">GST Rate Breakdown</h6>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle small" id="badgeTaxType">CGST + SGST (Intra-State)</span>
                                </div>

                                <!-- CGST Group -->
                                <div class="mb-3 gst-rate-group" id="wrapperCGST" role="button" title="Click to activate CGST & SGST">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-semibold text-muted mb-0" for="taxCGSTRate">
                                            CGST Rate (%) &amp; Amount (₹)
                                        </label>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle small gst-status-indicator" id="indCGST">Active</span>
                                    </div>
                                    <div class="input-group input-group-sm has-validation">
                                        <input type="text" inputmode="decimal" name="cgst_rate" id="taxCGSTRate" class="form-control text-end font-monospace fw-semibold erp-decimal-only" value="{{ old('cgst_rate', 9) }}">
                                        <span class="input-group-text">%</span>
                                        <input type="text" name="cgst_amount" id="taxCGSTAmt" class="form-control text-end font-monospace fw-bold bg-light" value="{{ old('cgst_amount', '0.00') }}" readonly>
                                        <div class="invalid-feedback">@error('cgst_rate') {{ $message }} @else The CGST Rate field is required. @enderror</div>
                                    </div>
                                </div>

                                <!-- SGST Group -->
                                <div class="mb-3 gst-rate-group" id="wrapperSGST" role="button" title="Click to activate CGST & SGST">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-semibold text-muted mb-0" for="taxSGSTRate">
                                            SGST Rate (%) &amp; Amount (₹)
                                        </label>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle small gst-status-indicator" id="indSGST">Active</span>
                                    </div>
                                    <div class="input-group input-group-sm has-validation">
                                        <input type="text" inputmode="decimal" name="sgst_rate" id="taxSGSTRate" class="form-control text-end font-monospace fw-semibold erp-decimal-only" value="{{ old('sgst_rate', 9) }}">
                                        <span class="input-group-text">%</span>
                                        <input type="text" name="sgst_amount" id="taxSGSTAmt" class="form-control text-end font-monospace fw-bold bg-light" value="{{ old('sgst_amount', '0.00') }}" readonly>
                                        <div class="invalid-feedback">@error('sgst_rate') {{ $message }} @else The SGST Rate field is required. @enderror</div>
                                    </div>
                                </div>

                                <!-- IGST Group -->
                                <div class="mb-0 gst-rate-group" id="wrapperIGST" role="button" title="Click to activate IGST">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-semibold text-muted mb-0" for="taxIGSTRate">
                                            IGST Rate (%) &amp; Amount (₹)
                                        </label>
                                        <span class="badge bg-secondary-subtle text-secondary border small gst-status-indicator" id="indIGST">Disabled</span>
                                    </div>
                                    <div class="input-group input-group-sm has-validation">
                                        <input type="text" inputmode="decimal" name="igst_rate" id="taxIGSTRate" class="form-control text-end font-monospace fw-semibold bg-light text-muted erp-decimal-only" value="{{ old('igst_rate', 0) }}" disabled>
                                        <span class="input-group-text">%</span>
                                        <input type="text" name="igst_amount" id="taxIGSTAmt" class="form-control text-end font-monospace bg-light" value="{{ old('igst_amount', '0.00') }}" readonly>
                                        <div class="invalid-feedback">@error('igst_rate') {{ $message }} @else The IGST Rate field is required. @enderror</div>
                                    </div>
                                    <div class="form-text text-muted small mt-1" style="font-size: 0.72rem;">
                                        <i class="bi bi-cursor-fill me-1"></i>Click IGST to enable (disables CGST/SGST), or click CGST/SGST to re-enable.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-4">
                            <div class="p-4 rounded-3 border bg-light shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Net Challan Amount</h6>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold text-muted mb-1">Net Total (₹) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" name="net_amount" id="taxNetTotal" class="form-control form-control-lg font-monospace fw-bold text-end text-primary" placeholder="0.00" value="{{ old('net_amount') }}">
                                        <div class="invalid-feedback">@error('net_amount') {{ $message }} @else The Net Amount field is required. @enderror</div>
                                    </div>
                                </div>
                                <div class="p-3 bg-white rounded-3 border small text-muted">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Taxable Amt:</span>
                                        <strong class="font-monospace text-dark" id="summaryTaxable">₹0.00</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Total Tax:</span>
                                        <strong class="font-monospace text-dark" id="summaryTotalTax">₹0.00</strong>
                                    </div>
                                    <div class="d-flex justify-content-between border-top pt-1 fw-bold text-dark">
                                        <span>Final Net:</span>
                                        <strong class="font-monospace text-primary" id="summaryFinalNet">₹0.00</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Button Bar -->
    <div class="card card-erp shadow-sm border-0 mb-5">
        <div class="card-body p-3 d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.issue-to-client.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i> Cancel &amp; Back
            </a>
            <div class="d-flex align-items-center gap-2" id="bottomActionButtons">
                <button type="button" class="btn btn-outline-secondary px-3 py-2 d-none align-items-center gap-1 fw-semibold" id="btnPrevTab">
                    <i class="bi bi-arrow-left"></i> <span>Previous</span>
                </button>
                <button type="button" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm fw-bold" id="btnNextTab">
                    <span id="btnNextTabLabel">Next: Transport &amp; Details</span> <i class="bi bi-arrow-right"></i>
                </button>
                <button type="submit" id="btnSubmitForm" class="btn btn-success px-4 py-2 d-none align-items-center gap-2 shadow-sm fw-bold">
                    <i class="bi bi-check2-circle fs-5"></i>
                    <span>Save &amp; Dispatch Issue Challan</span>
                </button>
            </div>
        </div>
    </div>
</form>

@include('admin.issue-to-client.partials.modals')
@endsection

@push('scripts')
<script>
    const availableItems = @json($items);
    let rowCounter = 0;

    $(document).ready(function() {
        if ($.fn.select2) {
            $('.select2-basic').select2({
                placeholder: "-- Search & Select Client --",
                width: '100%'
            });
        }

        // On Client Select: auto-fill addresses & fetch work orders
        let isWoAutoFetched = false;
        let pendingWorkOrdersCache = [];

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function applyWorkOrderToIssueForm(wo) {
            if (!wo) return;

            const woNo = wo.work_order_no;
            $('#workOrderNoInput').val(woNo).removeClass('is-invalid');
            isWoAutoFetched = false;
            $('#woStatusBadge').show().attr('class', 'badge bg-success-subtle text-success border border-success-subtle').text('Pending WO: ' + woNo);

            if (wo.godown && $(`#godownSelect option[value="${wo.godown}"]`).length) {
                $('#godownSelect').val(wo.godown).trigger('change').removeClass('is-invalid');
            }

            if (wo.site_address) {
                $('#siteAddressInput').val(wo.site_address).removeClass('is-invalid');
            }
            if (wo.billing_address) {
                $('#billingAddressInput').val(wo.billing_address).removeClass('is-invalid');
            }
            if (wo.client_so_no) {
                const $refInput = $('input[name="client_ref_no"]');
                if (!$refInput.val() || $refInput.data('wo-auto')) {
                    $refInput.val(wo.client_so_no).data('wo-auto', true).removeClass('is-invalid');
                }
            }
            if (wo.validity_to_date) {
                $('input[name="valid_upto"]').val(wo.validity_to_date).removeClass('is-invalid');
            }
            if (wo.description) {
                const $descInput = $('textarea[name="description"]');
                if (!$descInput.val() || $descInput.data('wo-auto')) {
                    $descInput.val(wo.description).data('wo-auto', true).removeClass('is-invalid');
                }
            }

            if (wo.total_calculated && parseFloat(wo.total_calculated) > 0) {
                const subtotal = parseFloat(wo.total_calculated);
                const gstAmt = parseFloat(wo.gst_amount || 0);
                $('input[name="approx_value_of_goods"]').val(subtotal.toFixed(2)).removeClass('is-invalid');
                $('input[name="approx_tax_value"]').val(gstAmt.toFixed(2)).removeClass('is-invalid');
                $('#taxTaxableAmt').val(subtotal.toFixed(2)).removeClass('is-invalid');

                if (wo.gst_rate !== undefined && wo.gst_rate !== null) {
                    const gstRate = parseFloat(wo.gst_rate) || 0;
                    if (!$('#taxIGSTRate').prop('disabled')) {
                        $('#taxIGSTRate').val(gstRate);
                    } else {
                        const halfRate = gstRate / 2;
                        $('#taxCGSTRate').val(halfRate);
                        $('#taxSGSTRate').val(halfRate);
                    }
                }
                if (typeof recalcTaxes === 'function') {
                    recalcTaxes();
                }
            }

            if (Array.isArray(wo.items) && wo.items.length > 0) {
                $('#itemsTableBody tr').each(function() {
                    const hasItem = !!$(this).find('.row-item-select').val();
                    const hasQty = (parseFloat($(this).find('.row-qty').val()) || 0) > 0;
                    const wasWoLoaded = $(this).data('wo-loaded') === true;
                    if ((!hasItem && !hasQty) || wasWoLoaded) {
                        if ($(this).find('.row-item-select').data('select2')) {
                            $(this).find('.row-item-select').select2('destroy');
                        }
                        $(this).remove();
                    }
                });

                wo.items.forEach(woItem => {
                    const $newRow = addRow({
                        item_id: woItem.item_id,
                        quantity: woItem.quantity,
                        rate: woItem.hire_rate,
                        balance: woItem.current_stock,
                        work_order_no: woNo,
                    });
                    $newRow.data('wo-loaded', true);
                    $newRow.find('.row-item-select').trigger('change');
                });

                reindexRows();
                recalcTotals();
            }

            // Also update any remaining auto-synced rows with this Work Order No
            $('#itemsTableBody tr').each(function() {
                const $rowWo = $(this).find('input[name*="[work_order_no]"]');
                if (!$rowWo.val() || $rowWo.data('autoSynced') !== false) {
                    $rowWo.val(woNo).data('auto-synced', true).data('autoSynced', true);
                }
            });
        }

        function syncWorkOrderToRows(woNo) {
            if (!woNo) return;
            $('#itemsTableBody tr').each(function() {
                const $rowWo = $(this).find('input[name*="[work_order_no]"]');
                const isAuto = $rowWo.data('autoSynced') !== false && $rowWo.data('auto-synced') !== false && $rowWo.data('auto-synced') !== 'false';
                if (!$rowWo.val() || isAuto) {
                    $rowWo.val(woNo).data('autoSynced', true).data('auto-synced', true);
                }
            });
        }

        function fetchClientWorkOrders(clientId, preserveManual = false) {
            const $woInput = $('#workOrderNoInput');
            const $datalist = $('#woDatalist');
            const $dropdown = $('#woDropdownMenu');
            const $badge = $('#woStatusBadge');
            const $help = $('#woHelpText');

            if (!clientId) {
                $datalist.empty();
                $dropdown.html('<li><span class="dropdown-item-text text-muted small">Select a client first</span></li>');
                $badge.hide();
                $help.text('Auto-fetched on client select, or enter manual Work Order #.');
                return;
            }

            $badge.show().attr('class', 'badge bg-secondary-subtle text-secondary border').text('Fetching WOs...');

            fetch(`/admin/clients/${clientId}/work-orders?status=pending`)
                .then(res => res.json())
                .then(data => {
                    $datalist.empty();
                    $dropdown.empty();

                    if (data.success && data.work_orders && data.work_orders.length > 0) {
                        pendingWorkOrdersCache = data.work_orders;
                        $dropdown.append(`<li class="dropdown-header text-uppercase small fw-bold text-success py-1"><i class="bi bi-hourglass-split me-1"></i> Pending Work Orders (${data.work_orders.length})</li>`);

                        data.work_orders.forEach(wo => {
                            $datalist.append(`<option value="${escapeHtml(wo.work_order_no)}">${escapeHtml(wo.work_order_no)}</option>`);

                            const itemHtml = `
                                <li>
                                    <a class="dropdown-item py-2 border-bottom select-wo-item" href="#" data-wo="${escapeHtml(wo.work_order_no)}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong class="font-monospace text-primary">${escapeHtml(wo.work_order_no)}</strong>
                                            <span class="badge bg-success-subtle text-success small">Pending (${parseFloat(wo.total_quantity || 0).toFixed(0)} qty)</span>
                                        </div>
                                    </a>
                                </li>
                            `;
                            $dropdown.append(itemHtml);
                        });

                        $dropdown.append(`
                            <li>
                                <a class="dropdown-item small text-muted text-center py-2 select-wo-manual" href="#">
                                    <i class="bi bi-pencil me-1"></i> Type Custom Manual #
                                </a>
                            </li>
                        `);

                        // Auto-fill if empty or was previously auto-fetched
                        if (!preserveManual || !$woInput.val() || isWoAutoFetched) {
                            if (data.latest_work_order_no) {
                                $woInput.val(data.latest_work_order_no).removeClass('is-invalid');
                                isWoAutoFetched = true;
                                $badge.attr('class', 'badge bg-success-subtle text-success border border-success-subtle').text('Pending WO: ' + data.latest_work_order_no);
                                $help.html(`<span class="text-success"><i class="bi bi-check-circle me-1"></i>Pending Work Order <strong>${data.latest_work_order_no}</strong> active. You can choose another or type manually.</span>`);
                                syncWorkOrderToRows(data.latest_work_order_no);
                            }
                        } else {
                            $badge.attr('class', 'badge bg-info-subtle text-info border border-info-subtle').text(data.work_orders.length + ' Pending WO(s)');
                        }
                    } else {
                        pendingWorkOrdersCache = [];
                        $dropdown.html('<li><span class="dropdown-item-text text-muted small">No pending work orders for this client. Type manually below.</span></li>');
                        $badge.attr('class', 'badge bg-light text-muted border').text('No Pending WO');
                        $help.text('No pending work orders for this client. Enter manual Work Order #.');
                    }
                })
                .catch(err => {
                    $badge.hide();
                    $dropdown.html('<li><span class="dropdown-item-text text-danger small">Failed to load work orders</span></li>');
                });
        }

        $('#clientSelect').on('change', function() {
            const sel = $(this).find('option:selected');
            $('#siteAddressInput').val(sel.data('site') || '');
            $('#billingAddressInput').val(sel.data('billing') || '');
            $('#clientErrorFeedback').addClass('d-none');

            const clientId = $(this).val();
            fetchClientWorkOrders(clientId, false);
        });

        $(document).on('click', '.select-wo-item', function(e) {
            e.preventDefault();
            const woNo = $(this).data('wo');
            const wo = pendingWorkOrdersCache.find(w => w.work_order_no === woNo);
            if (wo) {
                applyWorkOrderToIssueForm(wo);
                showErpToast(`Work Order #${woNo} and its ${(wo.items || []).length} item(s) loaded.`, true);
            } else {
                $('#workOrderNoInput').val(woNo).removeClass('is-invalid');
                isWoAutoFetched = false;
                $('#woStatusBadge').show().attr('class', 'badge bg-primary-subtle text-primary border border-primary-subtle').text('Selected: ' + woNo);
                syncWorkOrderToRows(woNo);
            }
        });

        $(document).on('click', '.select-wo-manual', function(e) {
            e.preventDefault();
            $('#workOrderNoInput').focus().select();
        });

        $(document).on('input', '#workOrderNoInput', function() {
            isWoAutoFetched = false;
            const val = $(this).val().trim();
            if (val) {
                $('#woStatusBadge').show().attr('class', 'badge bg-light text-dark border').text('Manual WO');
                $(this).removeClass('is-invalid');
                syncWorkOrderToRows(val);
            } else {
                $('#woStatusBadge').hide();
            }
        });

        $(document).on('input', 'input[name*="[work_order_no]"]', function() {
            $(this).data('auto-synced', false).data('autoSynced', false);
        });

        // Table header pending WO button trigger
        $('#btnThPendingWo').on('click', function(e) {
            e.preventDefault();
            $('#btnPendingWorkOrder').trigger('click');
        });

        // Show Pending Work Orders Modal
        $('#btnPendingWorkOrder').on('click', function() {
            const clientId = $('#clientSelect').val();
            if (!clientId) {
                showErpToast('Please select a client first to view pending work orders.', false);
                $('#clientSelect').select2('open');
                return;
            }

            const clientName = $('#clientSelect option:selected').text();
            $('#pendingWoModalSubtitle').text('Client: ' + clientName);
            $('#pendingWoLoading').removeClass('d-none');
            $('#pendingWoEmpty').addClass('d-none');
            $('#pendingWoTableWrapper').addClass('d-none');
            $('#pendingWoTableBody').empty();

            const modal = new bootstrap.Modal(document.getElementById('pendingWorkOrdersModal'));
            modal.show();

            fetch(`/admin/clients/${clientId}/work-orders?status=pending`)
                .then(res => res.json())
                .then(data => {
                    $('#pendingWoLoading').addClass('d-none');
                    if (data.success && data.work_orders && data.work_orders.length > 0) {
                        pendingWorkOrdersCache = data.work_orders;
                        $('#pendingWoTableWrapper').removeClass('d-none');
                        data.work_orders.forEach(wo => {
                            const itemsPreview = (wo.items || []).slice(0, 3).map(it =>
                                `<span class="badge bg-light text-dark border me-1 mb-1">${escapeHtml(it.item_name)} (${parseFloat(it.quantity).toFixed(0)})</span>`
                            ).join('') + ((wo.items || []).length > 3 ? `<span class="small text-muted">+${wo.items.length - 3} more</span>` : '');

                            const tr = `
                                <tr role="button" class="btn-apply-pending-wo" data-wo="${escapeHtml(wo.work_order_no)}" style="cursor: pointer;">
                                    <td class="ps-3 py-2">
                                        <span class="font-monospace fw-bold text-primary fs-6">${escapeHtml(wo.work_order_no)}</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle ms-2">Pending</span>
                                    </td>
                                    <td class="py-2 small">
                                        <div class="font-monospace">${escapeHtml(wo.date || '—')}</div>
                                        <div class="text-muted text-truncate" style="max-width: 170px;">${escapeHtml(wo.godown || '')}</div>
                                    </td>
                                    <td class="py-2">${itemsPreview || '<span class="text-muted small">No items</span>'}</td>
                                    <td class="text-end py-2 font-monospace fw-bold text-primary">${parseFloat(wo.total_quantity || 0).toFixed(2)}</td>
                                    <td class="text-center py-2">
                                        <button type="button" class="btn btn-sm btn-success rounded-pill px-3 py-1 shadow-sm">
                                            <i class="bi bi-check2 me-1"></i> Select
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $('#pendingWoTableBody').append(tr);
                        });
                    } else {
                        pendingWorkOrdersCache = [];
                        $('#pendingWoEmpty').removeClass('d-none');
                    }
                })
                .catch(err => {
                    $('#pendingWoLoading').addClass('d-none');
                    $('#pendingWoEmpty').removeClass('d-none').find('.empty-message').text('Failed to load pending work orders: ' + err.message);
                });
        });

        // Apply pending work order from modal: auto-fill items, quantities, rates, addresses & details
        $(document).on('click', '.btn-apply-pending-wo', function() {
            const woNo = $(this).data('wo');
            if (woNo) {
                const wo = pendingWorkOrdersCache.find(w => w.work_order_no === woNo);
                if (wo) {
                    applyWorkOrderToIssueForm(wo);
                } else {
                    $('#workOrderNoInput').val(woNo).removeClass('is-invalid');
                    isWoAutoFetched = false;
                    $('#woStatusBadge').show().attr('class', 'badge bg-success-subtle text-success border border-success-subtle').text('Pending WO: ' + woNo);
                    $('#itemsTableBody tr').each(function() {
                        $(this).find('input[name*="[work_order_no]"]').val(woNo).data('auto-synced', true).data('autoSynced', true);
                    });
                }

                const modalEl = document.getElementById('pendingWorkOrdersModal');
                const modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();

                const itemCount = wo && Array.isArray(wo.items) ? wo.items.length : 0;
                showErpToast(`Pending Work Order #${woNo} and ${itemCount} item(s) applied automatically.`, true);
            }
        });

        // Trigger on page load if client is already selected
        const initialClientId = $('#clientSelect').val();
        if (initialClientId) {
            fetchClientWorkOrders(initialClientId, true);
        }

        // Header godown badge update
        $('#godownSelect').on('change', function() {
            $('#headerGodownBadge').text($(this).val());
        });

        // Section-specific validation functions: updates badge count on tab pill
        function updateTabSectionAlert(tabBtnSelector, errors) {
            const $badge = $(tabBtnSelector).find('.tab-error-badge');
            if (errors && errors.length > 0) {
                $badge.text(errors.length).removeClass('d-none');
            } else {
                $badge.addClass('d-none');
            }
        }

        function validateTab1() {
            const errors = [];
            let firstInvalid = null;

            // Dispatch Date
            const $date = $('input[name="date"]');
            if (!$date.val() || $date.val().trim() === '') {
                const msg = 'The Dispatch Date field is required.';
                errors.push(msg);
                $date.addClass('is-invalid');
                $date.siblings('.invalid-feedback').text(msg);
                if (!firstInvalid) firstInvalid = $date;
            } else {
                $date.removeClass('is-invalid');
            }

            // Client
            const $client = $('#clientSelect');
            if (!$client.val()) {
                const msg = 'The Client field is required.';
                errors.push(msg);
                $client.addClass('is-invalid');
                $client.next('.select2-container').find('.select2-selection').addClass('is-invalid border-danger');
                $('#clientErrorFeedback').removeClass('d-none').addClass('d-block').text(msg);
                if (!firstInvalid) firstInvalid = $client.next('.select2-container');
            } else {
                $client.removeClass('is-invalid');
                $client.next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
                $('#clientErrorFeedback').removeClass('d-block').addClass('d-none');
            }

            // Godown
            const $godown = $('#godownSelect');
            if (!$godown.val()) {
                const msg = 'The Dispatch Godown field is required.';
                errors.push(msg);
                $godown.addClass('is-invalid');
                $godown.siblings('.invalid-feedback').text(msg);
                if (!firstInvalid) firstInvalid = $godown;
            } else {
                $godown.removeClass('is-invalid');
            }

            // Billing Code
            const $billingCode = $('input[name="billing_code"]');
            if (!$billingCode.val() || $billingCode.val().trim() === '') {
                const msg = 'The Billing Code field is required.';
                errors.push(msg);
                $billingCode.addClass('is-invalid');
                $billingCode.siblings('.invalid-feedback').text(msg);
                if (!firstInvalid) firstInvalid = $billingCode;
            } else {
                $billingCode.removeClass('is-invalid');
            }

            // Client Ref No
            const $clientRef = $('input[name="client_ref_no"]');
            if (!$clientRef.val() || $clientRef.val().trim() === '') {
                const msg = 'The Client Ref No field is required.';
                errors.push(msg);
                $clientRef.addClass('is-invalid');
                $clientRef.siblings('.invalid-feedback').text(msg);
                if (!firstInvalid) firstInvalid = $clientRef;
            } else {
                $clientRef.removeClass('is-invalid');
            }

            // Site Address
            const $siteAddress = $('#siteAddressInput');
            if (!$siteAddress.val() || $siteAddress.val().trim() === '') {
                const msg = 'The Site Address field is required.';
                errors.push(msg);
                $siteAddress.addClass('is-invalid');
                $siteAddress.siblings('.invalid-feedback').text(msg);
                if (!firstInvalid) firstInvalid = $siteAddress;
            } else {
                $siteAddress.removeClass('is-invalid');
            }

            // Billing Address
            const $billingAddress = $('#billingAddressInput');
            if (!$billingAddress.val() || $billingAddress.val().trim() === '') {
                const msg = 'The Billing Address field is required.';
                errors.push(msg);
                $billingAddress.addClass('is-invalid');
                $billingAddress.siblings('.invalid-feedback').text(msg);
                if (!firstInvalid) firstInvalid = $billingAddress;
            } else {
                $billingAddress.removeClass('is-invalid');
            }

            // Items Table
            let validItemCount = 0;
            let partialItemError = false;

            $('#itemsTableBody tr').each(function() {
                const $itemSelect = $(this).find('.row-item-select');
                const $qtyInput = $(this).find('.row-qty');
                const itemVal = $itemSelect.val();
                const qtyVal = parseFloat($qtyInput.val()) || 0;

                if (itemVal && qtyVal > 0) {
                    validItemCount++;
                    $itemSelect.removeClass('is-invalid');
                    $itemSelect.next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
                    $qtyInput.removeClass('is-invalid');
                } else if (itemVal && qtyVal <= 0) {
                    partialItemError = true;
                    $itemSelect.removeClass('is-invalid');
                    $itemSelect.next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
                    $qtyInput.addClass('is-invalid');
                    $qtyInput.siblings('.invalid-feedback').text('The Quantity field is required.');
                    errors.push('The Quantity field is required for all selected items.');
                    if (!firstInvalid) firstInvalid = $qtyInput;
                } else if (!itemVal && qtyVal > 0) {
                    partialItemError = true;
                    $itemSelect.addClass('is-invalid');
                    $itemSelect.next('.select2-container').find('.select2-selection').addClass('is-invalid border-danger');
                    $itemSelect.siblings('.invalid-feedback').text('The Item Code field is required.');
                    errors.push('The Item Code field is required for the row where quantity is entered.');
                    if (!firstInvalid) firstInvalid = $itemSelect.next('.select2-container').length ? $itemSelect.next('.select2-container') : $itemSelect;
                }
            });

            if (validItemCount === 0 && !partialItemError) {
                const firstRow = $('#itemsTableBody tr:first');
                if (firstRow.length) {
                    firstRow.find('.row-item-select').addClass('is-invalid');
                    firstRow.find('.row-item-select').next('.select2-container').find('.select2-selection').addClass('is-invalid border-danger');
                    firstRow.find('.row-item-select').siblings('.invalid-feedback').text('The Item Code field is required.');
                    firstRow.find('.row-qty').addClass('is-invalid');
                    firstRow.find('.row-qty').siblings('.invalid-feedback').text('The Quantity field is required.');
                }
                errors.push('The Line Items field is required. Please add at least one line item with Quantity > 0.');
                $('#tableItemErrorFeedback').removeClass('d-none');
                if (!firstInvalid) firstInvalid = firstRow.find('.row-item-select').next('.select2-container').length ? firstRow.find('.row-item-select').next('.select2-container') : firstRow.find('.row-item-select');
            } else {
                $('#tableItemErrorFeedback').addClass('d-none');
            }

            updateTabSectionAlert('#items-tab', errors);
            return { valid: errors.length === 0, errors, firstInvalid };
        }

        function validateTab2() {
            const errors = [];
            let firstInvalid = null;

            const requiredDetailsFields = [
                { name: 'transporter_id', label: 'Transporter ID' },
                { name: 'vehicle_number', label: 'Vehicle Number' },
                { name: 'gate_entry_no', label: 'Gate Entry No' },
                { name: 'transporter_name', label: 'Transporter Name' },
                { name: 'transporter_gst_no', label: 'Transporter GST No' },
                { name: 'eway_bill_no', label: 'E-Way Bill No' },
                { name: 'eway_billing_date', label: 'Eway Billing Date' },
                { name: 'distance_km', label: 'Distance (km)' },
                { name: 'sending_state', label: 'Sending State' },
                { name: 'root_permit_no', label: 'Root Permit No' },
                { name: 'truck_in_time', label: 'Truck IN Time' },
                { name: 'truck_out_time', label: 'Truck OUT Time' },
                { name: 'time_out_dispatch', label: 'Time Out Dispatch' },
                { name: 'toll_kanta_name', label: 'Toll Kanta Name' },
                { name: 'toll_receipt_no', label: 'Toll Receipt No' },
                { name: 'total_weight_kg', label: 'Total Weight (kg)' },
                { name: 'driver_name', label: 'Driver Name' },
                { name: 'driver_mobile_no', label: 'Driver Mobile No' },
                { name: 'driver_aadhaar_no', label: 'Driver Aadhaar No' },
                { name: 'driver_license', label: 'Driver License' },
                { name: 'driver_address', label: 'Driver Address' },
                { name: 'gr_no', label: 'GR No' },
                { name: 'gr_date', label: 'GR Date' },
                { name: 'gr_to', label: 'GR To Destination' },
                { name: 'mt', label: 'MT Specification' },
                { name: 'valid_upto', label: 'Valid Upto Date' },
                { name: 'mode_of_transport', label: 'Mode of Transport' },
                { name: 'work_order_no', label: 'Work Order No' },
                { name: 'use_print_setting', label: 'Print Setting' },
                { name: 'cartage', label: 'Cartage' },
                { name: 'cartage_rate_per_ton', label: 'Cartage Rate / Ton' },
                { name: 'loading', label: 'Loading Charge' },
                { name: 'unloading', label: 'Unloading Charge' },
                { name: 'laffa_charges', label: 'LAFFA Charges' },
                { name: 'misc_charges', label: 'Misc Charges' },
                { name: 'green_tax', label: 'Green Tax' },
                { name: 'painting_charges', label: 'Painting Charges' },
                { name: 'dismantling_charges', label: 'Dismantling Charges' },
                { name: 'approx_value_of_goods', label: 'Approx Value of Goods' },
                { name: 'approx_tax_value', label: 'Approx Tax Value' },
                { name: 'description', label: 'Remarks / Instructions' }
            ];

            const gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
            const timeRegex = /^((0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)|([01]?[0-9]|2[0-3]):[0-5][0-9])$/i;
            const timeFields = new Set(['truck_in_time', 'truck_out_time', 'time_out_dispatch']);
            const numericFields = new Set([
                'distance_km', 'total_weight_kg', 'cartage', 'cartage_rate_per_ton',
                'loading', 'unloading', 'laffa_charges', 'misc_charges', 'green_tax',
                'painting_charges', 'dismantling_charges', 'approx_value_of_goods', 'approx_tax_value'
            ]);

            requiredDetailsFields.forEach(field => {
                const input = $(`[name="${field.name}"]`);
                if (!input.length) {
                    return;
                }
                const rawVal = (input.val() || '').trim();
                let feedback = input.siblings('.invalid-feedback');
                if (!feedback.length) {
                    feedback = input.closest('[class*="col-"], .mb-3, .mb-0').find('.invalid-feedback').first();
                }

                let fieldError = '';
                if (rawVal === '') {
                    fieldError = `The ${field.label} field is required.`;
                } else if (field.name === 'transporter_gst_no') {
                    const upperGst = rawVal.toUpperCase();
                    input.val(upperGst);
                    if (!gstRegex.test(upperGst)) {
                        fieldError = 'The Transporter GST No format is invalid (e.g. 24AABCN1234F1Z5).';
                    }
                } else if (timeFields.has(field.name) && !timeRegex.test(rawVal)) {
                    fieldError = `Please select a valid ${field.label}.`;
                } else if (field.name === 'driver_mobile_no' && !/^[0-9]{10}$/.test(rawVal)) {
                    fieldError = 'The Driver Mobile No must be exactly 10 digits.';
                } else if (field.name === 'driver_aadhaar_no' && !/^[0-9]{12}$/.test(rawVal)) {
                    fieldError = 'The Driver Aadhaar No must be exactly 12 digits.';
                } else if (numericFields.has(field.name)) {
                    const num = Number(rawVal);
                    if (isNaN(num) || num < 0 || rawVal === '.') {
                        fieldError = `The ${field.label} must be a valid non-negative number.`;
                    }
                }

                if (fieldError !== '') {
                    errors.push(fieldError);
                    input.addClass('is-invalid');
                    if (feedback.length) {
                        feedback.text(fieldError).addClass('d-block');
                    }
                    if (!firstInvalid) firstInvalid = input;
                } else {
                    input.removeClass('is-invalid');
                    if (feedback.length) {
                        feedback.removeClass('d-block');
                    }
                }
            });

            updateTabSectionAlert('#details-tab', errors);
            return { valid: errors.length === 0, errors, firstInvalid };
        }

        function validateTab3() {
            const errors = [];
            let firstInvalid = null;

            const isIgst = !$('#taxIGSTRate').prop('disabled');

            const requiredTaxFields = [
                { name: 'approx_taxable_amt', label: 'Approx Taxable Amount' },
                { name: 'net_amount', label: 'Net Amount' },
            ];

            if (isIgst) {
                requiredTaxFields.push({ name: 'igst_rate', label: 'IGST Rate' });
            } else {
                requiredTaxFields.push(
                    { name: 'cgst_rate', label: 'CGST Rate' },
                    { name: 'sgst_rate', label: 'SGST Rate' }
                );
            }

            requiredTaxFields.forEach(field => {
                const input = $(`[name="${field.name}"]`);
                if (!input.length) {
                    return;
                }
                const rawVal = (input.val() || '').trim();
                const numVal = Number(rawVal);
                let feedback = input.siblings('.invalid-feedback');
                if (!feedback.length) {
                    feedback = input.closest('[class*="col-"], .mb-3, .mb-0').find('.invalid-feedback').first();
                }

                let fieldError = '';
                if (rawVal === '') {
                    fieldError = `The ${field.label} field is required.`;
                } else if (isNaN(numVal) || numVal < 0 || rawVal === '.') {
                    fieldError = `The ${field.label} must be a valid non-negative number.`;
                }

                if (fieldError !== '') {
                    errors.push(fieldError);
                    input.addClass('is-invalid');
                    if (feedback.length) {
                        feedback.text(fieldError).addClass('d-block');
                    }
                    if (!firstInvalid) firstInvalid = input;
                } else {
                    input.removeClass('is-invalid');
                    if (feedback.length) {
                        feedback.removeClass('d-block');
                    }
                }
            });

            updateTabSectionAlert('#tax-tab', errors);
            return { valid: errors.length === 0, errors, firstInvalid };
        }

        // Tab Navigation - Show Save Button ONLY on the Last Tab
        const issueTabList = [
            { id: '#items-tab', nextLabel: 'Next: Transport & Details' },
            { id: '#details-tab', nextLabel: 'Next: Approx Tax & E-Waybill' },
            { id: '#tax-tab', nextLabel: '' } // Last tab
        ];

        function updateIssueTabNavigation() {
            const activeTabId = $('#issueTabs .nav-link.active').attr('id');
            const currentIndex = issueTabList.findIndex(t => t.id === '#' + activeTabId);

            if (currentIndex <= 0) {
                // First Tab (Items Table)
                $('#btnPrevTab').addClass('d-none').removeClass('d-flex');
                $('#btnNextTab').removeClass('d-none').addClass('d-flex');
                $('#btnNextTabLabel').text(issueTabList[0].nextLabel);
                $('#btnSubmitForm').addClass('d-none').removeClass('d-flex');
            } else if (currentIndex === issueTabList.length - 1) {
                // Last Tab (Approx Tax & E-Waybill) - ONLY SHOW SAVE BUTTON HERE
                $('#btnPrevTab').removeClass('d-none').addClass('d-flex');
                $('#btnNextTab').addClass('d-none').removeClass('d-flex');
                $('#btnSubmitForm').removeClass('d-none').addClass('d-flex');
            } else {
                // Middle Tab (Transport & Details)
                $('#btnPrevTab').removeClass('d-none').addClass('d-flex');
                $('#btnNextTab').removeClass('d-none').addClass('d-flex');
                $('#btnNextTabLabel').text(issueTabList[currentIndex].nextLabel);
                $('#btnSubmitForm').addClass('d-none').removeClass('d-flex');
            }
        }

        function buildIssueLoadSummary() {
            const itemParts = [];
            let totalQty = 0;
            let totalWeight = 0;

            $('#itemsTableBody tr').each(function() {
                const $sel = $(this).find('.row-item-select');
                const itemVal = $sel.val();
                const qty = parseFloat($(this).find('.row-qty').val()) || 0;
                const wt = parseFloat($(this).find('.row-total-weight').val()) || 0;

                if (itemVal && qty > 0) {
                    const itemName = ($sel.find('option:selected').data('name') || $sel.find('option:selected').text() || '').trim();
                    itemParts.push(`${itemName} (${qty})`);
                    totalQty += qty;
                    totalWeight += wt;
                }
            });

            const godown = ($('#godownSelect').val() || '').trim();
            const woNo = ($('#workOrderNoInput').val() || '').trim();
            const vehicle = ($('input[name="vehicle_number"]').val() || '').trim();
            const driver = ($('input[name="driver_name"]').val() || '').trim();
            const gateEntry = ($('input[name="gate_entry_no"]').val() || '').trim();
            function formatTimeDisplay(rawTime) {
                const val = (rawTime || '').trim();
                const match = val.match(/^([01]?\d|2[0-3]):([0-5]\d)$/);
                if (!match) return val;
                let h = parseInt(match[1], 10);
                const m = match[2];
                const ampm = h >= 12 ? 'PM' : 'AM';
                h = h % 12 || 12;
                return `${String(h).padStart(2, '0')}:${m} ${ampm}`;
            }

            const inTime = formatTimeDisplay($('[name="truck_in_time"]').val());
            const outTime = formatTimeDisplay($('[name="truck_out_time"]').val() || $('[name="time_out_dispatch"]').val());
            const weightKg = parseFloat($('#inputTotalWeightKg').val()) || totalWeight;
            const loadingCharge = parseFloat($('input[name="loading"]').val()) || 0;

            const itemsSummary = itemParts.length > 0
                ? (itemParts.length > 4 ? itemParts.slice(0, 4).join(', ') + ` (+${itemParts.length - 4} more)` : itemParts.join(', '))
                : 'No items selected yet';

            const headerMeta = [
                godown ? `Godown: ${godown}` : '',
                woNo ? `WO: ${woNo}` : '',
            ].filter(Boolean).join(' | ');

            const qtyMeta = [
                `Items Loaded: ${itemsSummary}`,
                `Total Loaded Qty: ${totalQty.toFixed(2)}`,
                `Loaded Weight: ${weightKg.toFixed(2)} kg`,
                loadingCharge > 0 ? `Loading Charge: ₹${loadingCharge.toFixed(2)}` : '',
            ].filter(Boolean).join(' | ');

            const transportMeta = [
                vehicle ? `Vehicle: ${vehicle}` : '',
                driver ? `Driver: ${driver}` : '',
                gateEntry ? `Gate Entry: ${gateEntry}` : '',
                (inTime || outTime) ? `Time: ${inTime || '—'} - ${outTime || '—'}` : '',
            ].filter(Boolean).join(' | ');

            return [
                'Load Information:',
                headerMeta ? `- ${headerMeta}` : '',
                `- ${qtyMeta}`,
                transportMeta ? `- ${transportMeta}` : '',
            ].filter(Boolean).join('\n');
        }

        function syncLoadInfoRemarks(force = false) {
            const $desc = $('#issueDescriptionInput');
            if (!$desc.length) return;
            const currentVal = ($desc.val() || '').trim();
            const isAuto = $desc.data('auto-load-info') === true;

            if (force || currentVal === '' || isAuto) {
                $desc.val(buildIssueLoadSummary()).data('auto-load-info', true).removeClass('is-invalid');
            }
        }

        $('#btnAutoFillLoadInfo').on('click', function() {
            syncLoadInfoRemarks(true);
            showErpToast('Load information auto-filled into Remarks / Dispatch Instructions.', true);
        });

        $('#issueDescriptionInput').on('input', function() {
            $(this).data('auto-load-info', false);
        });

        $(document).on('input change', 'input[name="vehicle_number"], input[name="driver_name"], input[name="gate_entry_no"], [name="truck_in_time"], [name="truck_out_time"], [name="time_out_dispatch"], input[name="loading"], #inputTotalWeightKg, #godownSelect, #workOrderNoInput', function() {
            if ($('#issueDescriptionInput').data('auto-load-info') === true) {
                syncLoadInfoRemarks(true);
            }
        });

        // Listen for tab switch events
        $('#issueTabs button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
            updateIssueTabNavigation();
            if ($(e.target).attr('id') === 'details-tab') {
                syncLoadInfoRemarks(false);
            }
        });

        // Next Button Click: Validate current tab section before moving forward
        $('#btnNextTab').on('click', function() {
            const activeTabId = $('#issueTabs .nav-link.active').attr('id');
            if (activeTabId === 'items-tab') {
                const res = validateTab1();
                if (!res.valid) {
                    if (res.firstInvalid && res.firstInvalid.length) {
                        res.firstInvalid.focus();
                        res.firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    showErpToast('Please fix errors in Items Table section before proceeding.', false);
                    return;
                }
                const nextTabBtn = document.querySelector('#details-tab');
                if (nextTabBtn) {
                    bootstrap.Tab.getOrCreateInstance(nextTabBtn).show();
                    window.scrollTo({ top: 350, behavior: 'smooth' });
                }
            } else if (activeTabId === 'details-tab') {
                const res = validateTab2();
                if (!res.valid) {
                    if (res.firstInvalid && res.firstInvalid.length) {
                        res.firstInvalid.focus();
                        res.firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    showErpToast('Please fix errors in Transport & Details section before proceeding.', false);
                    return;
                }
                const nextTabBtn = document.querySelector('#tax-tab');
                if (nextTabBtn) {
                    bootstrap.Tab.getOrCreateInstance(nextTabBtn).show();
                    window.scrollTo({ top: 350, behavior: 'smooth' });
                }
            }
        });

        // Prev Button Click
        $('#btnPrevTab').on('click', function() {
            const activeTabId = $('#issueTabs .nav-link.active').attr('id');
            const currentIndex = issueTabList.findIndex(t => t.id === '#' + activeTabId);
            if (currentIndex > 0) {
                const prevTabBtn = document.querySelector(issueTabList[currentIndex - 1].id);
                if (prevTabBtn) {
                    bootstrap.Tab.getOrCreateInstance(prevTabBtn).show();
                    window.scrollTo({ top: 350, behavior: 'smooth' });
                }
            }
        });

        // Initialize on load
        updateIssueTabNavigation();

        // Show Stock at Client Modal
        $('#btnShowClientStock').on('click', function() {
            const clientId = $('#clientSelect').val();
            if (!clientId) {
                showErpToast('Please select a client first to check their stock balance.', false);
                return;
            }

            const clientName = $('#clientSelect option:selected').text();
            $('#clientStockModalSubtitle').text('Client: ' + clientName);
            $('#clientStockLoading').removeClass('d-none');
            $('#clientStockEmpty').addClass('d-none');
            $('#clientStockTableWrapper').addClass('d-none');
            $('#clientStockTableBody').empty();

            const modal = new bootstrap.Modal(document.getElementById('clientStockModal'));
            modal.show();

            fetch(`/admin/receive-from-client/client-stock/${clientId}`)
                .then(res => res.json())
                .then(data => {
                    $('#clientStockLoading').addClass('d-none');
                    if (data.success && data.items && data.items.length > 0) {
                        $('#clientStockTableWrapper').removeClass('d-none');
                        data.items.forEach(it => {
                            const tr = `
                                <tr>
                                    <td class="font-monospace fw-bold">${it.item_code}</td>
                                    <td>${it.item_name}</td>
                                    <td class="text-end font-monospace">${parseFloat(it.total_issued).toFixed(2)}</td>
                                    <td class="text-end font-monospace text-success">${parseFloat(it.total_returned).toFixed(2)}</td>
                                    <td class="text-end font-monospace fw-bold text-primary">${parseFloat(it.balance).toFixed(2)}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 rounded-pill btn-select-stock-item" 
                                                data-id="${it.item_id}" 
                                                data-balance="${it.balance}">
                                            Select
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $('#clientStockTableBody').append(tr);
                        });
                    } else {
                        $('#clientStockEmpty').removeClass('d-none');
                    }
                })
                .catch(err => {
                    $('#clientStockLoading').addClass('d-none');
                    $('#clientStockEmpty').removeClass('d-none').find('div.fw-semibold').text('Failed to load client stock: ' + err.message);
                });
        });

        $(document).on('click', '.btn-select-stock-item', function() {
            const itemId = $(this).data('id');
            const balance = $(this).data('balance');
            addRow({ item_id: itemId, balance: balance });
            const modalEl = document.getElementById('clientStockModal');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
        });

        // Add initial 3 blank rows or old rows
        const oldRows = @json(old('items', []));
        if (oldRows && Object.keys(oldRows).length > 0) {
            Object.values(oldRows).forEach(row => addRow(row));
        } else {
            addRow();
            addRow();
            addRow();
        }

        // Add Row Button
        $('#btnAddRow').on('click', function() {
            addRow();
        });

        // Remove Row Button
        $(document).on('click', '.btn-remove-row', function() {
            if ($('#itemsTableBody tr').length > 1) {
                const tr = $(this).closest('tr');
                if (tr.find('.row-item-select').data('select2')) {
                    tr.find('.row-item-select').select2('destroy');
                }
                tr.remove();
                reindexRows();
                recalcTotals();
            } else {
                showErpToast('At least one item row is required in the voucher.', false);
            }
        });

        // Live removal of invalid styling upon user input/selection
        $(document).on('input change select2:select select2:clear', 'input, select, textarea', function() {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').removeClass('d-block');
            $(this).closest('[class*="col-"], .mb-3, .mb-0').find('.invalid-feedback').removeClass('d-block');
            $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
            if ($(this).attr('id') === 'clientSelect' || $(this).attr('name') === 'client_id') {
                $('#clientSelect').removeClass('is-invalid');
                $('#clientSelect').next('.select2-container').find('.select2-selection').removeClass('border-danger is-invalid');
                $('#clientErrorFeedback').removeClass('d-block').addClass('d-none');
            }
        });

        $(document).on('input', 'input[name="transporter_gst_no"], input[name="vehicle_number"]', function() {
            const upper = String($(this).val() || '').toUpperCase();
            if ($(this).val() !== upper) {
                $(this).val(upper);
            }
        });

        // Recalculate on input in table rows
        $(document).on('input', '.row-qty, .row-rate, .row-item-weight, .row-balance', function() {
            const tr = $(this).closest('tr');
            const qty = parseFloat(tr.find('.row-qty').val()) || 0;
            const itemWeight = parseFloat(tr.find('.row-item-weight').val()) || 0;
            tr.find('.row-total-weight').val((qty * itemWeight).toFixed(2));
            recalcTotals();
        });

        // Recalculate taxes on tax input change
        $('#taxTaxableAmt, #taxCGSTRate, #taxSGSTRate, #taxIGSTRate').on('input', recalcTaxes);

        let lastCgstRate = {{ old('cgst_rate', 9) ?: 9 }};
        let lastSgstRate = {{ old('sgst_rate', 9) ?: 9 }};
        let lastIgstRate = {{ old('igst_rate', 18) ?: 18 }};

        function setGstMode(mode) {
            if (mode === 'igst') {
                const cVal = parseFloat($('#taxCGSTRate').val()) || 0;
                const sVal = parseFloat($('#taxSGSTRate').val()) || 0;
                if (cVal > 0) lastCgstRate = cVal;
                if (sVal > 0) lastSgstRate = sVal;

                // Enable IGST
                $('#taxIGSTRate').prop('disabled', false).removeClass('bg-light text-muted');
                if ((parseFloat($('#taxIGSTRate').val()) || 0) <= 0) {
                    $('#taxIGSTRate').val(lastIgstRate || 18);
                }
                $('#indIGST').attr('class', 'badge bg-success-subtle text-success border border-success-subtle small gst-status-indicator').text('Active');

                // Disable CGST & SGST
                $('#taxCGSTRate').prop('disabled', true).addClass('bg-light text-muted').val(0);
                $('#taxCGSTAmt').val('0.00');
                $('#indCGST').attr('class', 'badge bg-secondary-subtle text-secondary border small gst-status-indicator').text('Disabled');

                $('#taxSGSTRate').prop('disabled', true).addClass('bg-light text-muted').val(0);
                $('#taxSGSTAmt').val('0.00');
                $('#indSGST').attr('class', 'badge bg-secondary-subtle text-secondary border small gst-status-indicator').text('Disabled');

                $('#badgeTaxType').attr('class', 'badge bg-info-subtle text-info border border-info-subtle small').text('IGST (Inter-State)');
            } else {
                // mode === 'cgst_sgst'
                const iVal = parseFloat($('#taxIGSTRate').val()) || 0;
                if (iVal > 0) lastIgstRate = iVal;

                // Enable CGST & SGST
                $('#taxCGSTRate').prop('disabled', false).removeClass('bg-light text-muted');
                if ((parseFloat($('#taxCGSTRate').val()) || 0) <= 0) {
                    $('#taxCGSTRate').val(lastCgstRate || 9);
                }
                $('#indCGST').attr('class', 'badge bg-success-subtle text-success border border-success-subtle small gst-status-indicator').text('Active');

                $('#taxSGSTRate').prop('disabled', false).removeClass('bg-light text-muted');
                if ((parseFloat($('#taxSGSTRate').val()) || 0) <= 0) {
                    $('#taxSGSTRate').val(lastSgstRate || 9);
                }
                $('#indSGST').attr('class', 'badge bg-success-subtle text-success border border-success-subtle small gst-status-indicator').text('Active');

                // Disable IGST
                $('#taxIGSTRate').prop('disabled', true).addClass('bg-light text-muted').val(0);
                $('#taxIGSTAmt').val('0.00');
                $('#indIGST').attr('class', 'badge bg-secondary-subtle text-secondary border small gst-status-indicator').text('Disabled');

                $('#badgeTaxType').attr('class', 'badge bg-primary-subtle text-primary border border-primary-subtle small').text('CGST + SGST (Intra-State)');
            }

            recalcTaxes();
        }

        // When user clicks on CGST or SGST wrapper or inputs: activate CGST/SGST & disable IGST
        $('#wrapperCGST, #wrapperSGST').on('click', function(e) {
            if ($('#taxCGSTRate').prop('disabled')) {
                setGstMode('cgst_sgst');
                $(this).find('input:not([readonly])').focus();
            }
        });

        $('#taxCGSTRate, #taxSGSTRate').on('focus', function() {
            if ($('#taxCGSTRate').prop('disabled')) {
                setGstMode('cgst_sgst');
            }
        });

        // When user clicks on IGST wrapper or input: activate IGST & disable CGST/SGST
        $('#wrapperIGST').on('click', function(e) {
            if ($('#taxIGSTRate').prop('disabled')) {
                setGstMode('igst');
                $('#taxIGSTRate').focus();
            }
        });

        $('#taxIGSTRate').on('focus', function() {
            if ($('#taxIGSTRate').prop('disabled')) {
                setGstMode('igst');
            }
        });

        // Sync CGST and SGST rates on edit
        $('#taxCGSTRate').on('input', function() {
            $('#taxSGSTRate').val($(this).val());
            recalcTaxes();
        });

        $('#taxSGSTRate').on('input', function() {
            $('#taxCGSTRate').val($(this).val());
            recalcTaxes();
        });

        // Initialize state based on old values
        @if(old('igst_rate') && (float)old('igst_rate') > 0 && !(float)old('cgst_rate'))
            setGstMode('igst');
        @else
            setGstMode('cgst_sgst');
        @endif

        // Client-side Custom Validation on Form Submit
        $('#issueToClientForm').on('submit', function(e) {
            // Validate all 3 tab sections
            const res1 = validateTab1();
            const res2 = validateTab2();
            const res3 = validateTab3();

            const allErrors = [...res1.errors, ...res2.errors, ...res3.errors];

            if (allErrors.length > 0) {
                e.preventDefault();

                // Determine first invalid tab to switch to
                let targetTab = null;
                let targetEl = null;

                if (!res1.valid) {
                    targetTab = '#items-tab';
                    targetEl = res1.firstInvalid;
                } else if (!res2.valid) {
                    targetTab = '#details-tab';
                    targetEl = res2.firstInvalid;
                } else if (!res3.valid) {
                    targetTab = '#tax-tab';
                    targetEl = res3.firstInvalid;
                }

                if (targetTab) {
                    const tabBtn = document.querySelector(targetTab);
                    if (tabBtn) bootstrap.Tab.getOrCreateInstance(tabBtn).show();
                }

                setTimeout(function() {
                    if (targetEl && targetEl.length) {
                        targetEl.focus();
                        targetEl[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                }, 150);

                showErpToast('Please fix the highlighted required fields before saving.', false);
                return false;
            }

            // Before posting form, enable all tax inputs so that 0 values for disabled ones are submitted
            $('#taxCGSTRate, #taxSGSTRate, #taxIGSTRate').prop('disabled', false);
        });

        // Surface server-side validation errors across tabs immediately on reload
        (function highlightServerErrorsOnLoad() {
            const tabErrSelectors = [
                { tab: '#items-tab', pane: '#tab-items' },
                { tab: '#details-tab', pane: '#tab-details' },
                { tab: '#tax-tab', pane: '#tab-tax' },
            ];
            let firstErrPane = null;
            tabErrSelectors.forEach(item => {
                const invalidCount = $(`${item.pane} .is-invalid`).length;
                if (invalidCount > 0) {
                    updateTabSectionAlert(item.tab, new Array(invalidCount).fill('error'));
                    $(`${item.pane} .is-invalid`).each(function() {
                        $(this).closest('[class*="col-"], .mb-3, .mb-0').find('.invalid-feedback').addClass('d-block');
                    });
                    if (!firstErrPane) firstErrPane = item;
                }
            });
            if (firstErrPane) {
                const tabBtn = document.querySelector(firstErrPane.tab);
                if (tabBtn) bootstrap.Tab.getOrCreateInstance(tabBtn).show();
                const $firstEl = $(`${firstErrPane.pane} .is-invalid`).first();
                if ($firstEl.length) {
                    setTimeout(() => $firstEl[0].scrollIntoView({ behavior: 'smooth', block: 'center' }), 150);
                }
            }
        })();
    });

    function addRow(prefilled = {}) {
        rowCounter++;
        const sNo = rowCounter;

        let optionsHtml = '<option value="">-- Choose Item --</option>';
        availableItems.forEach(item => {
            const isSel = prefilled.item_id == item.id ? 'selected' : '';
            optionsHtml += `<option value="${item.id}" 
                                   data-code="${item.item_code}" 
                                   data-name="${item.name}" 
                                   data-stock="${item.current_stock || 0}" 
                                   data-rate="${item.unit_price || 0}"
                                   ${isSel}>
                                   ${item.item_code} - ${item.name}
                            </option>`;
        });

        const qty = prefilled.quantity !== undefined ? prefilled.quantity : '';
        const rate = prefilled.rate !== undefined && prefilled.rate !== null && prefilled.rate !== '' ? prefilled.rate : '0';
        const balance = prefilled.balance !== undefined ? prefilled.balance : '0';
        const itemWeight = prefilled.item_weight !== undefined ? prefilled.item_weight : '0';
        const totalWeight = prefilled.total_weight !== undefined ? prefilled.total_weight : '0';
        const workOrder = prefilled.work_order_no !== undefined ? prefilled.work_order_no : ($('#workOrderNoInput').val() || '');

        const rowHtml = `
            <tr id="row_${sNo}">
                <td class="text-center font-monospace text-muted row-sno">${$('#itemsTableBody tr').length + 1}</td>
                <td>
                    <select name="items[${sNo}][item_id]" class="form-select form-select-sm row-item-select select2-item">
                        ${optionsHtml}
                    </select>
                    <div class="invalid-feedback">The Item Code field is required.</div>
                </td>
                <td>
                    <input type="text" name="items[${sNo}][work_order_no]" list="woDatalist" class="form-control form-control-sm font-monospace row-item-work-order" placeholder="Work Order No" value="${workOrder}" data-auto-synced="${prefilled.work_order_no ? 'false' : 'true'}" autocomplete="off">
                </td>
                <td>
                    <input type="text" inputmode="decimal" name="items[${sNo}][quantity]" class="form-control form-control-sm text-end font-monospace fw-bold row-qty erp-decimal-only" placeholder="0" value="${qty}">
                    <div class="invalid-feedback">The Quantity field is required.</div>
                </td>
                <td>
                    <input type="text" inputmode="decimal" name="items[${sNo}][rate]" class="form-control form-control-sm text-end font-monospace row-rate erp-decimal-only" placeholder="0.00" value="${rate}">
                </td>
                <td>
                    <input type="text" inputmode="decimal" name="items[${sNo}][balance]" class="form-control form-control-sm text-end font-monospace row-balance erp-decimal-only" placeholder="0" value="${balance}">
                </td>
                <td>
                    <input type="text" inputmode="decimal" name="items[${sNo}][item_weight]" class="form-control form-control-sm text-end font-monospace row-item-weight erp-decimal-only" placeholder="0.00" value="${itemWeight}">
                </td>
                <td>
                    <input type="text" name="items[${sNo}][total_weight]" class="form-control form-control-sm text-end font-monospace fw-semibold row-total-weight bg-light" placeholder="0.00" value="${totalWeight}" readonly>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-xs p-1 border-0 btn-remove-row" title="Delete Row">
                        <i class="bi bi-dash-circle fs-5"></i>
                    </button>
                </td>
            </tr>
        `;

        const $tr = $(rowHtml);
        $('#itemsTableBody').append($tr);

        if ($.fn.select2) {
            $tr.find('.row-item-select').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Choose Item --',
                allowClear: true,
                width: '100%'
            });
        }

        $tr.find('.row-item-select').on('change', function() {
            const sel = $(this).find('option:selected');
            const stock = parseFloat(sel.data('stock')) || 0;

            if ($tr.find('.row-rate').val() === '') {
                $tr.find('.row-rate').val('0');
            }
            if (!$tr.find('.row-balance').val() || $tr.find('.row-balance').val() == '0') {
                $tr.find('.row-balance').val(stock.toFixed(2));
            }

            const qty = parseFloat($tr.find('.row-qty').val()) || 0;
            const weight = parseFloat($tr.find('.row-item-weight').val()) || 0;
            $tr.find('.row-total-weight').val((qty * weight).toFixed(2));

            $(this).removeClass('is-invalid');
            $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
            $(this).siblings('.invalid-feedback').hide();

            recalcTotals();
        });

        recalcTotals();
        return $tr;
    }

    function reindexRows() {
        $('#itemsTableBody tr').each(function(index) {
            $(this).find('.row-sno').text(index + 1);
        });
    }

    function recalcTotals() {
        let totalQty = 0;
        let totalBalance = 0;
        let totalWeight = 0;

        $('#itemsTableBody tr').each(function() {
            const qty = parseFloat($(this).find('.row-qty').val()) || 0;
            const bal = parseFloat($(this).find('.row-balance').val()) || 0;
            const wt = parseFloat($(this).find('.row-total-weight').val()) || 0;

            totalQty += qty;
            totalBalance += bal;
            totalWeight += wt;
        });

        // Update Table Footers
        $('#tfootTotalQty').text(totalQty.toFixed(2));
        $('#tfootTotalBalance').text(totalBalance.toFixed(2));
        $('#tfootTotalWeight').text(totalWeight.toFixed(2));

        // Update Stat Badges
        $('#statTotalQuantity').text(totalQty.toFixed(2));
        $('#statWeightActual').text(totalWeight.toFixed(2) + ' kg');
        $('#statWeightManual').text(totalWeight.toFixed(2) + ' kg');
        $('#inputTotalWeightManual').val(totalWeight.toFixed(2));
        $('#inputTotalWeightKg').val(totalWeight.toFixed(2));
    }

    function recalcTaxes() {
        const taxable = parseFloat($('#taxTaxableAmt').val()) || 0;
        const isIgst = !$('#taxIGSTRate').prop('disabled');

        let cgstAmt = 0;
        let sgstAmt = 0;
        let igstAmt = 0;

        if (isIgst) {
            const igstRate = parseFloat($('#taxIGSTRate').val()) || 0;
            igstAmt = (taxable * igstRate) / 100;
            $('#taxIGSTAmt').val(igstAmt.toFixed(2));
            $('#taxCGSTAmt').val('0.00');
            $('#taxSGSTAmt').val('0.00');
        } else {
            const cgstRate = parseFloat($('#taxCGSTRate').val()) || 0;
            const sgstRate = parseFloat($('#taxSGSTRate').val()) || 0;
            cgstAmt = (taxable * cgstRate) / 100;
            sgstAmt = (taxable * sgstRate) / 100;
            $('#taxCGSTAmt').val(cgstAmt.toFixed(2));
            $('#taxSGSTAmt').val(sgstAmt.toFixed(2));
            $('#taxIGSTAmt').val('0.00');
        }

        const totalTax = isIgst ? igstAmt : (cgstAmt + sgstAmt);
        const netTotal = taxable + totalTax;

        $('#taxNetTotal').val(netTotal.toFixed(2));
        $('#statNetAmount').text('₹' + netTotal.toFixed(2));

        // Update summary box
        $('#summaryTaxable').text('₹' + taxable.toFixed(2));
        $('#summaryTotalTax').text('₹' + totalTax.toFixed(2));
        $('#summaryFinalNet').text('₹' + netTotal.toFixed(2));
    }
</script>
@include('layouts.partials.numeric-input-guard')
@endpush
