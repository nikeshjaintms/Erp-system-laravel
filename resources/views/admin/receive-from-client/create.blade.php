@extends('layouts.admin')

@section('title', 'Receive From Client - Material Return Entry')
@section('page_title', 'Receive From Client')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.receive-from-client.index') }}">Receive From Client</a></li>
    <li class="breadcrumb-item active" aria-current="page">New Receive Voucher</li>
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
    .table-receive .select2-container .select2-selection--single {
        height: 31px !important;
        min-height: 31px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.25rem !important;
        display: flex !important;
        align-items: center !important;
        font-size: 0.8125rem !important;
    }
    .table-receive .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 29px !important;
        font-size: 0.8125rem !important;
        padding-left: 0.5rem !important;
        color: #1e293b;
    }
    .table-receive .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 2px !important;
    }
    .table-receive .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 18px;
        font-size: 1rem;
        line-height: 29px;
    }
    .table-receive thead th {
        background-color: #1e293b;
        color: #f8fafc;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        vertical-align: middle;
        padding: 8px 10px;
    }
    .table-receive tbody td {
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
<form action="{{ route('admin.receive-from-client.store') }}" method="POST" id="receiveFromClientForm" novalidate>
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
                    <i class="bi bi-box-arrow-in-down fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">Receive From Client <span class="badge bg-primary text-white ms-2" id="headerGodownBadge">{{ old('godown', 'SUMIT SHUTTERING STORE(GJ)') }}</span></h5>
                    <div class="small text-white-50">Inward Material Return &amp; Quality Inspection Entry</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.receive-from-client.create') }}" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-plus-circle"></i> New
                </a>
                <a href="{{ route('admin.receive-from-client.index') }}" class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-x-circle"></i> Close
                </a>
                <a href="{{ route('admin.receive-from-client.index') }}" class="btn btn-warning btn-sm d-flex align-items-center gap-1 text-dark">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <!-- Voucher Details Card -->
    <div class="card card-erp shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <!-- Left Details -->
                <div class="col-12 col-lg-6">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Receive No <span class="text-danger">*</span></label>
                            <input type="text" name="receive_no" class="form-control font-monospace fw-bold bg-light" value="{{ old('receive_no', $nextReceiveNo) }}" readonly>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Return Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="dateInput" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}">
                            <div class="invalid-feedback">@error('date') {{ $message }} @else The Return Date field is required. @enderror</div>
                        </div>

                        <div class="col-12">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
                                <label class="form-label small fw-semibold text-muted mb-0">Client Code &amp; Name <span class="text-danger">*</span></label>
                                <div class="d-flex align-items-center gap-1">
                                    <button type="button" class="btn btn-outline-primary btn-xs py-0 px-2 rounded-pill btn-show-client-issues" id="btnShowClientIssues" style="font-size: 0.75rem;">
                                        <i class="bi bi-truck me-1"></i> Client Issues <span class="badge bg-primary text-white ms-1 d-none" id="clientIssuesCountBadge">0</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-info btn-xs py-0 px-2 rounded-pill btn-show-client-stock" id="btnShowClientStock" style="font-size: 0.75rem;">
                                        <i class="bi bi-boxes me-1"></i> Show stock at client
                                    </button>
                                </div>
                            </div>
                            <select name="client_id" id="clientSelect" class="form-select select2-basic">
                                <option value="">-- Search &amp; Select Client --</option>
                                @foreach($clientsList as $cl)
                                    <option value="{{ $cl->id }}" 
                                            data-code="{{ $cl->client_code }}"
                                            data-phone="{{ $cl->phone }}"
                                            data-email="{{ $cl->email }}"
                                            data-gst="{{ $cl->gst_number }}"
                                            data-site="{{ $cl->site_address }}"
                                            data-billing="{{ $cl->permanent_address }}"
                                            {{ old('client_id') == $cl->id ? 'selected' : '' }}>
                                        {{ $cl->client_code ? '['.$cl->client_code.'] ' : '' }}{{ $cl->name }} ({{ $cl->phone ?: 'No Phone' }})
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
                            <label class="form-label small fw-semibold text-muted mb-1">Receiving Godown <span class="text-danger">*</span></label>
                            <select name="godown" id="godownSelect" class="form-select @error('godown') is-invalid @enderror">
                                @foreach($godownsList as $godown)
                                    <option value="{{ $godown->name }}" {{ old('godown', 'SUMIT SHUTTERING STORE(GJ)') == $godown->name ? 'selected' : '' }}>
                                        {{ $godown->name }} ({{ $godown->location }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">@error('godown') {{ $message }} @else The Receiving Godown field is required. @enderror</div>
                        </div>
                    </div>
                </div>

                <!-- Right Details: Site & Billing Addresses -->
                <div class="col-12 col-lg-6">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-3 bg-light rounded border h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold text-success"><i class="bi bi-geo-alt me-1"></i> Site Address (Returning Site) <span class="text-danger">*</span></span>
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

    <!-- Client Issue Challans Card (Auto-populated from Issue To Client on Client Selection) -->
    <div class="card card-erp shadow-sm border-0 mb-4 d-none" id="clientIssuesSection">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex">
                    <i class="bi bi-truck"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">
                        Issued Materials / Challans to Client
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" id="clientIssuesPanelCount">0</span>
                    </h6>
                    <div class="small text-muted" id="clientIssuesPanelSubtitle">Select an Issue Challan from Issue To Client to load its items and reference number.</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 btn-show-client-issues">
                    <i class="bi bi-list-ul me-1"></i> View Detailed Items
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2" data-bs-toggle="collapse" data-bs-target="#clientIssuesPanelBodyCollapse" aria-expanded="true" title="Toggle Issues List">
                    <i class="bi bi-chevron-up"></i>
                </button>
            </div>
        </div>
        <div class="collapse show" id="clientIssuesPanelBodyCollapse">
            <div class="card-body p-0">
                <div id="clientIssuesPanelLoading" class="text-center py-3 d-none">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                    <span class="small text-muted">Loading client issue challans...</span>
                </div>
                <div id="clientIssuesPanelEmpty" class="text-center py-3 px-3 text-muted small d-none">
                    <i class="bi bi-info-circle me-1"></i> No Issue To Client challans found for this client.
                </div>
                <div id="clientIssuesPanelTableWrapper" class="table-responsive d-none">
                    <table class="table table-hover table-sm align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-3">Issue No</th>
                                <th>Date</th>
                                <th>Work Order #</th>
                                <th>Vehicle / Godown</th>
                                <th>Issued Items</th>
                                <th class="text-end">Issued</th>
                                <th class="text-end">Returned</th>
                                <th class="text-end">Pending</th>
                                <th>Return Status</th>
                                <th class="text-end pe-3" style="width: 195px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="clientIssuesPanelTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Counters & Action Pill Bar -->
    <div class="card card-erp shadow-sm border-0 mb-3 bg-white">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <ul class="nav nav-pills" id="receiveTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="items-tab" data-bs-toggle="pill" data-bs-target="#items-tab-pane" type="button" role="tab">
                        <i class="bi bi-list-check"></i> Items Table
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="details-tab" data-bs-toggle="pill" data-bs-target="#details-tab-pane" type="button" role="tab">
                        <i class="bi bi-truck"></i> Transport &amp; Details
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="assembly-tab" data-bs-toggle="pill" data-bs-target="#assembly-tab-pane" type="button" role="tab">
                        <i class="bi bi-gear-wide-connected"></i> Partial Assembly
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="badge bg-success-subtle text-success border border-success-subtle badge-pill-stat">
                    <span>Total Qty: </span><strong class="font-monospace fs-6" id="statTotalQty">0.00</strong>
                </div>
                <div class="badge bg-primary-subtle text-primary border border-primary-subtle badge-pill-stat">
                    <span>Actual Wt: </span><strong class="font-monospace fs-6" id="statTotalWeight">0.00 kg</strong>
                </div>
                <div class="badge bg-light text-dark border badge-pill-stat">
                    <span>Manual Wt: </span><strong class="font-monospace fs-6" id="statManualWeight">0.00 kg</strong>
                    <input type="hidden" name="total_weight_manual" id="inputManualWeight" value="0">
                </div>
                <div class="badge bg-danger-subtle text-danger border border-danger-subtle badge-pill-stat">
                    <span>Rejected Qty: </span><strong class="font-monospace fs-6" id="statTotalRejected">0.00</strong>
                </div>
                <div class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle badge-pill-stat">
                    <span>Breakage/Repair: </span><strong class="font-monospace fs-6" id="statTotalCharges">₹0.00</strong>
                </div>
                <div class="d-flex align-items-center gap-2 ms-2">
                    <button type="button" class="btn btn-sm btn-outline-primary px-3 py-1 rounded-pill small fw-semibold shadow-sm btn-show-client-issues" title="View Issue Challans for this client">
                        <i class="bi bi-truck me-1"></i> Client Issues
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success px-3 py-1 rounded-pill small fw-semibold shadow-sm btn-show-client-stock" id="btnShowClientStockLedger" title="Show stock at client">
                        <i class="bi bi-boxes me-1"></i> Stock Ledger Live
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger px-3 py-1 rounded-pill small fw-semibold shadow-sm" id="btnMarkCancel" title="Mark Bill to Cancel">
                        <i class="bi bi-slash-circle me-1"></i> Cancel Bill
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-info px-3 py-1 rounded-pill small fw-semibold shadow-sm" id="btnCompleteAssembly" title="Complete Assembly">
                        <i class="bi bi-check-all me-1"></i> Complete Assembly
                    </button>
                    <input type="hidden" name="status" id="receiveStatusInput" value="Received">
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Content -->
    <div class="tab-content" id="receiveTabsContent">
        <!-- Tab 1: Line Items -->
        <div class="tab-pane fade show active" id="items-tab-pane" role="tabpanel" aria-labelledby="items-tab">

            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>Returned Line Items</h6>
                        <div class="small text-muted">Select returned items, enter quantities, inspect rejected units and record breakage/repair details.</div>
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
                        <table class="table table-bordered table-hover table-receive align-middle mb-0" id="receiveItemsTable">
                            <thead>
                                <tr>
                                    <th style="width: 45px;" class="text-center">S.No</th>
                                    <th style="min-width: 280px;">Item Code &amp; Name</th>
                                    <th style="width: 140px;">Against Assembly</th>
                                    <th style="width: 110px;" class="text-end">Quantity *</th>
                                    <th style="width: 100px;" class="text-end">Rate (₹)</th>
                                    <th style="width: 100px;" class="text-end">Balance</th>
                                    <th style="width: 110px;" class="text-end">Item Wt (kg)</th>
                                    <th style="width: 120px;" class="text-end">Total Wt (kg)</th>
                                    <th style="width: 110px;" class="text-end text-danger">Rejected Qty</th>
                                    <th style="width: 130px;" class="text-center">Breakage / Repair</th>
                                    <th style="width: 50px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="receiveItemsTableBody">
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
                                    <td class="text-end font-monospace text-danger fs-6" id="tfootTotalRejected">0.00</td>
                                    <td class="text-center font-monospace small" id="tfootTotalCharges">₹0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==============================================
             TAB 2: DETAILS (TRANSPORT, VEHICLE, DRIVER & INWARD CHARGES)
             ============================================== -->
        <div class="tab-pane fade" id="details-tab-pane" role="tabpanel" aria-labelledby="details-tab">

            <!-- Card 1: Transporter & E-Way Bill Details -->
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
                            <input type="text" name="transporter_id" id="transporterIdInput" class="form-control form-control-sm font-monospace @error('transporter_id') is-invalid @enderror" placeholder="e.g. TRANS-001" value="{{ old('transporter_id') }}">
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

            <!-- Card 2: Vehicle, Gate & Inward Timing -->
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history text-info me-2"></i>Vehicle, Gate &amp; Inward Timing</h6>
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
                            <input type="text" inputmode="decimal" name="total_weight_kg" id="inputTotalWeightKg" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('total_weight_kg') is-invalid @enderror" placeholder="0.00" value="{{ old('total_weight_kg') }}">
                            <div class="invalid-feedback">@error('total_weight_kg') {{ $message }} @else The Total Weight (KG) field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Truck In Time <span class="text-danger">*</span></label>
                            @include('layouts.partials.time-picker-input', ['name' => 'truck_in_time', 'id' => 'truckInTimeInput'])
                            <div class="invalid-feedback">@error('truck_in_time') {{ $message }} @else The Truck In Time field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Truck Out Time <span class="text-danger">*</span></label>
                            @include('layouts.partials.time-picker-input', ['name' => 'truck_out_time', 'id' => 'truckOutTimeInput'])
                            <div class="invalid-feedback">@error('truck_out_time') {{ $message }} @else The Truck Out Time field is required. @enderror</div>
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

            <!-- Cards Row: Driver Information & GR / Settings -->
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
                                    <textarea name="driver_address" class="form-control form-control-sm @error('driver_address') is-invalid @enderror" rows="2" placeholder="Driver Residential Address">{{ old('driver_address') }}</textarea>
                                    <div class="invalid-feedback">@error('driver_address') {{ $message }} @else The Driver Address field is required. @enderror</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="card card-erp shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-file-earmark-ruled text-secondary me-2"></i>GR, Work Order &amp; Return Settings</h6>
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
                                    <input type="text" name="gr_to" class="form-control form-control-sm @error('gr_to') is-invalid @enderror" placeholder="e.g. Yard Destination" value="{{ old('gr_to') }}">
                                    <div class="invalid-feedback">@error('gr_to') {{ $message }} @else The GR To field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">MT <span class="text-danger">*</span></label>
                                    <input type="text" name="mt" class="form-control form-control-sm @error('mt') is-invalid @enderror" placeholder="e.g. 16 MT" value="{{ old('mt') }}">
                                    <div class="invalid-feedback">@error('mt') {{ $message }} @else The MT field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Mode Of Transport <span class="text-danger">*</span></label>
                                    <select name="mode_of_transport" class="form-select form-select-sm @error('mode_of_transport') is-invalid @enderror">
                                        <option value="By Road" {{ old('mode_of_transport', 'By Road') == 'By Road' ? 'selected' : '' }}>By Road</option>
                                        <option value="By Train" {{ old('mode_of_transport') == 'By Train' ? 'selected' : '' }}>By Train</option>
                                        <option value="Self Handover" {{ old('mode_of_transport') == 'Self Handover' ? 'selected' : '' }}>Self Handover</option>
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
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-semibold text-muted mb-0">Against Challan No <span class="text-danger">*</span></label>
                                        <span id="challanStatusBadge" class="badge bg-light text-muted border" style="display: none; font-size: 0.7rem;"></span>
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <input type="text"
                                               name="against_challan_no"
                                               id="againstChallanNoInput"
                                               list="issueChallanDatalist"
                                               class="form-control form-control-sm font-monospace @error('against_challan_no') is-invalid @enderror"
                                               placeholder="Select Issue # or type manual"
                                               value="{{ old('against_challan_no') }}"
                                               autocomplete="off">
                                        <button class="btn btn-outline-primary btn-show-client-issues"
                                                type="button"
                                                title="Browse client Issue Challans &amp; load items">
                                            <i class="bi bi-truck"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                                id="btnChallanDropdown"
                                                title="Select from client's Issue Challans">
                                            <span class="visually-hidden">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow" id="challanDropdownMenu" style="max-height: 250px; overflow-y: auto;">
                                            <li><span class="dropdown-item-text text-muted small">Select a client first</span></li>
                                        </ul>
                                    </div>
                                    <datalist id="issueChallanDatalist"></datalist>
                                    <div class="form-text text-muted small mt-1" id="challanHelpText" style="font-size: 0.72rem;">
                                        Auto-listed from Issue To Client on client select, or enter manual #.
                                    </div>
                                    <div class="invalid-feedback">@error('against_challan_no') {{ $message }} @else The Against Challan No field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Tax Category <span class="text-danger">*</span></label>
                                    <select name="tax_category" class="form-select form-select-sm @error('tax_category') is-invalid @enderror">
                                        <option value="">--SELECT--</option>
                                        <option value="GST 18% (Standard)" {{ old('tax_category') == 'GST 18% (Standard)' ? 'selected' : '' }}>GST 18% (Standard)</option>
                                        <option value="GST 12% (Machinery)" {{ old('tax_category') == 'GST 12% (Machinery)' ? 'selected' : '' }}>GST 12% (Machinery)</option>
                                        <option value="GST 5% (Job Work)" {{ old('tax_category') == 'GST 5% (Job Work)' ? 'selected' : '' }}>GST 5% (Job Work)</option>
                                        <option value="Exempted / Zero Rated" {{ old('tax_category') == 'Exempted / Zero Rated' ? 'selected' : '' }}>Exempted / Zero Rated</option>
                                    </select>
                                    <div class="invalid-feedback">@error('tax_category') {{ $message }} @else The Tax Category field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Use Print Setting <span class="text-danger">*</span></label>
                                    <select name="use_print_setting" class="form-select form-select-sm @error('use_print_setting') is-invalid @enderror">
                                        <option value="Challan" {{ old('use_print_setting', 'Challan') == 'Challan' ? 'selected' : '' }}>Challan</option>
                                        <option value="Invoice" {{ old('use_print_setting') == 'Invoice' ? 'selected' : '' }}>Invoice</option>
                                        <option value="Gate Pass" {{ old('use_print_setting') == 'Gate Pass' ? 'selected' : '' }}>Gate Pass</option>
                                    </select>
                                    <div class="invalid-feedback">@error('use_print_setting') {{ $message }} @else The Print Setting field is required. @enderror</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Transporter Master (Auto Fill)</label>
                                    <select name="transporter_master_id" id="transporterSelect" class="form-select form-select-sm">
                                        <option value="">-- Select Master --</option>
                                        <option value="TRANS-001" data-name="Express Roadways Logistics" data-gst="24AABCN1234F1Z5">TRANS-001 - Express Roadways</option>
                                        <option value="TRANS-002" data-name="Gujarat Shuttering Carrier" data-gst="24GJSHU8812K1Z9">TRANS-002 - Gujarat Carrier</option>
                                        <option value="TRANS-003" data-name="Self Vehicle Handover" data-gst="24SELF000000Z1">TRANS-003 - Self Handover</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Inward Freight, Inspection Charges & Valuation -->
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-tag text-danger me-2"></i>Inward Freight, Inspection Charges &amp; Goods Valuation</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Cartage <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="cartage" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('cartage') is-invalid @enderror" placeholder="0.00" value="{{ old('cartage', '0.00') }}">
                            <div class="invalid-feedback">@error('cartage') {{ $message }} @else The Cartage field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Cartage Rate / Ton <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="cartage_rate_per_ton" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('cartage_rate_per_ton') is-invalid @enderror" placeholder="0.00" value="{{ old('cartage_rate_per_ton', '0.00') }}">
                            <div class="invalid-feedback">@error('cartage_rate_per_ton') {{ $message }} @else The Cartage Rate / Ton field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Loading <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="loading" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('loading') is-invalid @enderror" placeholder="0.00" value="{{ old('loading', '0.00') }}">
                            <div class="invalid-feedback">@error('loading') {{ $message }} @else The Loading Charge field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Unloading <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="unloading" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('unloading') is-invalid @enderror" placeholder="0.00" value="{{ old('unloading', '0.00') }}">
                            <div class="invalid-feedback">@error('unloading') {{ $message }} @else The Unloading Charge field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">LAFFA Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="laffa_charges" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('laffa_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('laffa_charges', '0.00') }}">
                            <div class="invalid-feedback">@error('laffa_charges') {{ $message }} @else The LAFFA Charges field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Misc Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="misc_charges" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('misc_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('misc_charges', '0.00') }}">
                            <div class="invalid-feedback">@error('misc_charges') {{ $message }} @else The Misc Charges field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Green Tax <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="green_tax" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('green_tax') is-invalid @enderror" placeholder="0.00" value="{{ old('green_tax', '0.00') }}">
                            <div class="invalid-feedback">@error('green_tax') {{ $message }} @else The Green Tax field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Loss Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="loss_charges" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('loss_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('loss_charges', '0.00') }}">
                            <div class="invalid-feedback">@error('loss_charges') {{ $message }} @else The Loss Charges field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Dismantling Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="dismantling_charges" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('dismantling_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('dismantling_charges', '0.00') }}">
                            <div class="invalid-feedback">@error('dismantling_charges') {{ $message }} @else The Dismantling Charges field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Painting Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="painting_charges" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('painting_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('painting_charges', '0.00') }}">
                            <div class="invalid-feedback">@error('painting_charges') {{ $message }} @else The Painting Charges field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Repair Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="repair_charges" id="inputDetailsRepairCharges" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('repair_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('repair_charges', '0.00') }}">
                            <div class="invalid-feedback">@error('repair_charges') {{ $message }} @else The Repair Charges field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Breakage Charges <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="breakage_charges" id="inputDetailsBreakageCharges" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('breakage_charges') is-invalid @enderror" placeholder="0.00" value="{{ old('breakage_charges', '0.00') }}">
                            <div class="invalid-feedback">@error('breakage_charges') {{ $message }} @else The Breakage Charges field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Approx Value Of Goods <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="approx_value_of_goods" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('approx_value_of_goods') is-invalid @enderror" placeholder="0.00" value="{{ old('approx_value_of_goods', '0.00') }}">
                            <div class="invalid-feedback">@error('approx_value_of_goods') {{ $message }} @else The Approx Value of Goods field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Approx Tax Value <span class="text-danger">*</span></label>
                            <input type="text" inputmode="decimal" name="approx_tax_value" class="form-control form-control-sm font-monospace text-end erp-decimal-only @error('approx_tax_value') is-invalid @enderror" placeholder="0.00" value="{{ old('approx_tax_value', '0.00') }}">
                            <div class="invalid-feedback">@error('approx_tax_value') {{ $message }} @else The Approx Tax Value field is required. @enderror</div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
                                <label class="form-label small fw-semibold text-muted mb-0">Remarks / Return Notes (Unload Information) <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-outline-primary btn-xs py-0 px-2 rounded-pill" id="btnAutoFillUnloadInfo" style="font-size: 0.72rem;">
                                    <i class="bi bi-box-arrow-in-down me-1"></i> Auto-fill Unload Info
                                </button>
                            </div>
                            <textarea name="description" id="receiveDescriptionInput" class="form-control form-control-sm @error('description') is-invalid @enderror" rows="3" placeholder="Unload Information (unloaded items, returned/accepted/rejected qty, weight, vehicle & receiving godown)...">{{ old('description') }}</textarea>
                            <div class="form-text text-muted small" style="font-size: 0.72rem;">
                                Auto-fills Unload Information from returned items &amp; transport details (editable anytime).
                            </div>
                            <div class="invalid-feedback">@error('description') {{ $message }} @else The Remarks / Return Notes field is required. @enderror</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==============================================
             TAB 3: PARTIAL ASSEMBLY
             ============================================== -->
        <div class="tab-pane fade" id="assembly-tab-pane" role="tabpanel" aria-labelledby="assembly-tab">
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-gear-wide-connected text-primary me-2"></i>Partial Assembly Components</h6>
                        <div class="small text-muted">Assembly component breakdown and returned quantity reconciliation.</div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 shadow-sm" id="btnAddAssemblyRow">
                        <i class="bi bi-plus-circle"></i> Add Assembly Row
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-receive align-middle mb-0" id="partialAssemblyTable">
                            <thead>
                                <tr>
                                    <th style="min-width: 220px;">Assembly Name</th>
                                    <th style="min-width: 220px;">Item Name</th>
                                    <th style="width: 160px;" class="text-end">Assembly Received</th>
                                    <th style="width: 160px;" class="text-end">Item Issue</th>
                                    <th style="width: 160px;" class="text-end">Item Received</th>
                                    <th style="width: 60px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="partialAssemblyBody">
                                <!-- Dynamic rows -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Button Bar -->
    <div class="card card-erp shadow-sm border-0 mb-5">
        <div class="card-body p-3 d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.receive-from-client.index') }}" class="btn btn-outline-secondary btn-sm px-3">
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
                    <span>Save &amp; Complete Return Voucher</span>
                </button>
            </div>
        </div>
    </div>
</form>

@include('admin.receive-from-client.partials.modals')
@endsection

@push('scripts')
<script>
    // Master data passed from server
    const masterItems = @json($itemsList);
    let currentRowIndex = 0;
    let activeBreakageRow = null;

    $(document).ready(function() {
        // Initialize Select2 on client select
        if ($.fn.select2) {
            $('.select2-basic').select2({
                placeholder: "-- Search & Select Client --",
                width: '100%'
            });
        }

        // On Client Change: Auto fill site & billing address & fetch work orders & issue challans
        let isWoAutoFetched = false;
        let clientIssuesCache = [];

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderClientIssuesModalList() {
            const $list = $('#clientIssuesModalList');
            $list.empty();

            if (!clientIssuesCache.length) {
                $('#clientIssuesTableWrapper').addClass('d-none');
                $('#clientIssuesEmpty').removeClass('d-none');
                return;
            }

            $('#clientIssuesEmpty').addClass('d-none');
            $('#clientIssuesTableWrapper').removeClass('d-none');

            clientIssuesCache.forEach(issue => {
                let itemRowsHtml = '';
                if (issue.items && issue.items.length > 0) {
                    issue.items.forEach(it => {
                        const pendingQty = parseFloat(it.pending_against_challan || 0);
                        const halfQty = Math.round((pendingQty / 2) * 100) / 100;
                        const actionHtml = pendingQty > 0
                            ? `<div class="btn-group btn-group-xs" role="group">
                                   <button type="button"
                                           class="btn btn-outline-success btn-xs py-0 px-2 btn-receive-from-issue-item"
                                           data-issue-no="${escapeHtml(issue.issue_no)}"
                                           data-wo="${escapeHtml(it.work_order_no || issue.work_order_no || '')}"
                                           data-item-id="${it.item_id}"
                                           data-qty="${pendingQty}"
                                           data-pending="${pendingQty}"
                                           data-balance="${it.client_balance}"
                                           data-weight="${it.item_weight}"
                                           title="Receive full pending quantity">
                                       Full
                                   </button>
                                   <button type="button"
                                           class="btn btn-outline-info btn-xs py-0 px-2 btn-receive-from-issue-item"
                                           data-issue-no="${escapeHtml(issue.issue_no)}"
                                           data-wo="${escapeHtml(it.work_order_no || issue.work_order_no || '')}"
                                           data-item-id="${it.item_id}"
                                           data-qty="${halfQty}"
                                           data-pending="${pendingQty}"
                                           data-balance="${it.client_balance}"
                                           data-weight="${it.item_weight}"
                                           title="Receive half (50%) of pending quantity">
                                       50%
                                   </button>
                               </div>`
                            : '<span class="badge bg-success-subtle text-success border border-success-subtle">Completed</span>';

                        itemRowsHtml += `
                            <tr class="${pendingQty <= 0 ? 'table-light text-muted' : ''}">
                                <td class="font-monospace fw-bold">${escapeHtml(it.item_code)}</td>
                                <td>${escapeHtml(it.item_name)}</td>
                                <td class="font-monospace small text-muted">${escapeHtml(it.work_order_no || '—')}</td>
                                <td class="text-end font-monospace">${parseFloat(it.issued_qty).toFixed(2)}</td>
                                <td class="text-end font-monospace text-success">${parseFloat(it.returned_against_challan).toFixed(2)}</td>
                                <td class="text-end font-monospace fw-bold ${pendingQty > 0 ? 'text-warning-emphasis' : 'text-muted'}">${pendingQty.toFixed(2)}</td>
                                <td class="text-end font-monospace fw-bold text-primary">${parseFloat(it.client_balance).toFixed(2)}</td>
                                <td class="text-center">${actionHtml}</td>
                            </tr>
                        `;
                    });
                } else {
                    itemRowsHtml = '<tr><td colspan="8" class="text-center text-muted small py-2">No line items recorded in this challan.</td></tr>';
                }

                const pendingTotal = parseFloat(issue.pending_quantity || 0);
                const returnStatusBadge = issue.return_status === 'Completed'
                    ? '<span class="badge bg-success text-white rounded-pill">Fully Returned</span>'
                    : (issue.return_status === 'Partial'
                        ? `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Partial (${issue.completion_percent || 0}%)</span>`
                        : '<span class="badge bg-secondary-subtle text-secondary border rounded-pill">Pending</span>');

                const prevReceivesHtml = (issue.previous_receives && issue.previous_receives.length > 0)
                    ? `<div class="px-3 py-1 bg-white border-bottom small text-muted d-flex flex-wrap align-items-center gap-2">
                           <span><i class="bi bi-clock-history me-1"></i>Previous Returns:</span>
                           ${issue.previous_receives.map(rec => `<a href="${escapeHtml(rec.show_url)}" target="_blank" class="badge bg-light text-dark border text-decoration-none font-monospace">${escapeHtml(rec.receive_no)} (${parseFloat(rec.total_quantity).toFixed(2)} on ${escapeHtml(rec.date)})</a>`).join('')}
                       </div>`
                    : '';

                const headerActionsHtml = pendingTotal > 0
                    ? `<button type="button" class="btn btn-primary btn-xs px-3 py-1 rounded-pill btn-load-issue-challan" data-issue-id="${issue.id}" data-mode="full">
                           <i class="bi bi-box-arrow-in-down me-1"></i>Load All (${pendingTotal.toFixed(2)})
                       </button>
                       <button type="button" class="btn btn-outline-info btn-xs px-3 py-1 rounded-pill btn-load-issue-challan" data-issue-id="${issue.id}" data-mode="half">
                           <i class="bi bi-pie-chart me-1"></i>Load Half (50%)
                       </button>`
                    : `<span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1"><i class="bi bi-check-all me-1"></i>All Items Returned</span>`;

                const cardHtml = `
                    <div class="card border shadow-none">
                        <div class="card-header bg-light py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <a href="${escapeHtml(issue.show_url)}" target="_blank" class="fw-bold font-monospace text-primary text-decoration-none">
                                    <i class="bi bi-file-earmark-text me-1"></i>${escapeHtml(issue.issue_no)}
                                </a>
                                <span class="badge bg-white text-dark border font-monospace">${escapeHtml(issue.date)}</span>
                                ${issue.work_order_no ? `<span class="badge bg-info-subtle text-info border border-info-subtle font-monospace">WO: ${escapeHtml(issue.work_order_no)}</span>` : ''}
                                ${issue.vehicle_number ? `<span class="badge bg-light text-dark border font-monospace"><i class="bi bi-truck me-1"></i>${escapeHtml(issue.vehicle_number)}</span>` : ''}
                                ${returnStatusBadge}
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="small text-muted">Issued: <strong class="text-dark font-monospace">${parseFloat(issue.total_quantity).toFixed(2)}</strong> | Returned: <strong class="text-success font-monospace">${parseFloat(issue.returned_against_challan || 0).toFixed(2)}</strong> | Pending: <strong class="text-warning-emphasis font-monospace">${pendingTotal.toFixed(2)}</strong></span>
                                ${headerActionsHtml}
                            </div>
                        </div>
                        ${prevReceivesHtml}
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Work Order</th>
                                        <th class="text-end">Issued</th>
                                        <th class="text-end">Returned</th>
                                        <th class="text-end text-warning-emphasis">Pending</th>
                                        <th class="text-end text-primary">Client Balance</th>
                                        <th class="text-center" style="width: 120px;">Receive</th>
                                    </tr>
                                </thead>
                                <tbody>${itemRowsHtml}</tbody>
                            </table>
                        </div>
                    </div>
                `;
                $list.append(cardHtml);
            });
        }

        function renderClientIssuesPanel(issues) {
            const $section = $('#clientIssuesSection');
            const $loading = $('#clientIssuesPanelLoading');
            const $empty = $('#clientIssuesPanelEmpty');
            const $wrapper = $('#clientIssuesPanelTableWrapper');
            const $tbody = $('#clientIssuesPanelTableBody');
            const $badgeCount = $('#clientIssuesCountBadge');
            const $panelCount = $('#clientIssuesPanelCount');

            $loading.addClass('d-none');
            $tbody.empty();

            $panelCount.text(issues.length);
            if (issues.length > 0) {
                $badgeCount.text(issues.length).removeClass('d-none');
            } else {
                $badgeCount.text('0').addClass('d-none');
            }

            if (!issues.length) {
                $wrapper.addClass('d-none');
                $empty.removeClass('d-none');
                return;
            }

            $empty.addClass('d-none');
            $wrapper.removeClass('d-none');

            issues.forEach(issue => {
                const itemsSummary = (issue.items || []).slice(0, 3).map(it =>
                    `<span class="badge bg-light text-dark border me-1 mb-1">${escapeHtml(it.item_name)} (${parseFloat(it.pending_against_challan).toFixed(0)}/${parseFloat(it.issued_qty).toFixed(0)})</span>`
                ).join('') + ((issue.items || []).length > 3 ? `<span class="small text-muted">+${issue.items.length - 3} more</span>` : '');

                const pendingQty = parseFloat(issue.pending_quantity || 0);
                const returnStatusBadge = issue.return_status === 'Completed'
                    ? '<span class="badge bg-success text-white rounded-pill">Fully Returned</span>'
                    : (issue.return_status === 'Partial'
                        ? `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Partial (${issue.completion_percent || 0}%)</span>`
                        : '<span class="badge bg-secondary-subtle text-secondary border rounded-pill">Pending</span>');

                const prevLinks = (issue.previous_receives && issue.previous_receives.length > 0)
                    ? `<div class="mt-1 d-flex flex-wrap justify-content-end gap-1">${issue.previous_receives.map(rec => `<a href="${escapeHtml(rec.show_url)}" target="_blank" class="badge bg-light text-muted border text-decoration-none font-monospace" style="font-size: 0.68rem;">${escapeHtml(rec.receive_no)}</a>`).join('')}</div>`
                    : '';

                const actionButtons = pendingQty > 0
                    ? `<div class="btn-group btn-group-xs" role="group">
                           <button type="button" class="btn btn-outline-primary btn-xs px-2 py-1 btn-load-issue-challan" data-issue-id="${issue.id}" data-mode="full" title="Load all remaining pending quantities">
                               <i class="bi bi-box-arrow-in-down me-1"></i>All
                           </button>
                           <button type="button" class="btn btn-outline-info btn-xs px-2 py-1 btn-load-issue-challan" data-issue-id="${issue.id}" data-mode="half" title="Load 50% (half) of pending quantities">
                               50%
                           </button>
                       </div>`
                    : '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Completed</span>';

                const tr = `
                    <tr class="${pendingQty <= 0 ? 'table-light text-muted' : ''}">
                        <td class="ps-3">
                            <a href="${escapeHtml(issue.show_url)}" target="_blank" class="fw-bold font-monospace text-primary text-decoration-none">
                                ${escapeHtml(issue.issue_no)}
                            </a>
                        </td>
                        <td class="font-monospace small">${escapeHtml(issue.date)}</td>
                        <td class="font-monospace small">${escapeHtml(issue.work_order_no || '—')}</td>
                        <td class="small">
                            <div class="font-monospace fw-semibold">${escapeHtml(issue.vehicle_number || '—')}</div>
                            <div class="text-muted text-truncate" style="max-width: 170px;">${escapeHtml(issue.godown || '')}</div>
                        </td>
                        <td>${itemsSummary || '<span class="text-muted small">—</span>'}</td>
                        <td class="text-end font-monospace fw-bold text-primary">${parseFloat(issue.total_quantity).toFixed(2)}</td>
                        <td class="text-end font-monospace text-success">
                            ${parseFloat(issue.returned_against_challan || 0).toFixed(2)}
                            ${prevLinks}
                        </td>
                        <td class="text-end font-monospace fw-bold ${pendingQty > 0 ? 'text-warning-emphasis' : 'text-muted'}">${pendingQty.toFixed(2)}</td>
                        <td>${returnStatusBadge}</td>
                        <td class="text-end pe-3">${actionButtons}</td>
                    </tr>
                `;
                $tbody.append(tr);
            });
        }

        function fetchClientIssues(clientId) {
            const $section = $('#clientIssuesSection');
            const $datalist = $('#issueChallanDatalist');
            const $dropdown = $('#challanDropdownMenu');
            const $badge = $('#challanStatusBadge');
            const $help = $('#challanHelpText');

            clientIssuesCache = [];
            $datalist.empty();
            $dropdown.empty();

            if (!clientId) {
                $section.addClass('d-none');
                $('#clientIssuesCountBadge').text('0').addClass('d-none');
                $dropdown.html('<li><span class="dropdown-item-text text-muted small">Select a client first</span></li>');
                $badge.hide();
                $help.text('Auto-listed from Issue To Client on client select, or enter manual #.');
                return;
            }

            $section.removeClass('d-none');
            $('#clientIssuesPanelLoading').removeClass('d-none');
            $('#clientIssuesPanelEmpty').addClass('d-none');
            $('#clientIssuesPanelTableWrapper').addClass('d-none');
            $badge.show().attr('class', 'badge bg-secondary-subtle text-secondary border').text('Fetching issues...');

            fetch(`/admin/receive-from-client/client-issues/${clientId}`)
                .then(res => res.json())
                .then(data => {
                    const issues = (data && data.success && Array.isArray(data.issues)) ? data.issues : [];
                    clientIssuesCache = issues;

                    renderClientIssuesPanel(issues);

                    if (issues.length > 0) {
                        $dropdown.append(`<li class="dropdown-header text-uppercase small fw-bold text-primary py-1"><i class="bi bi-truck me-1"></i> Issue Challans (${issues.length})</li>`);
                        issues.forEach(issue => {
                            $datalist.append(`<option value="${escapeHtml(issue.issue_no)}">${escapeHtml(issue.issue_no)} (${escapeHtml(issue.date)})</option>`);
                            $dropdown.append(`
                                <li>
                                    <a class="dropdown-item py-2 border-bottom select-challan-item" href="#" data-issue-id="${issue.id}">
                                        <div class="d-flex justify-content-between align-items-center gap-3">
                                            <strong class="font-monospace text-primary">${escapeHtml(issue.issue_no)}</strong>
                                            <span class="badge bg-light text-dark border font-monospace">${parseFloat(issue.total_quantity).toFixed(2)} qty</span>
                                        </div>
                                        <div class="small text-muted">${escapeHtml(issue.date)}${issue.work_order_no ? ' • WO: ' + escapeHtml(issue.work_order_no) : ''}</div>
                                    </a>
                                </li>
                            `);
                        });
                        $badge.attr('class', 'badge bg-info-subtle text-info border border-info-subtle').text(issues.length + ' Issue(s) found');
                        $help.html(`<span class="text-primary"><i class="bi bi-check-circle me-1"></i>${issues.length} Issue Challan(s) loaded from Issue To Client. Click dropdown or truck icon to load items.</span>`);
                    } else {
                        $dropdown.html('<li><span class="dropdown-item-text text-muted small">No issue challans found for this client.</span></li>');
                        $badge.attr('class', 'badge bg-light text-muted border').text('No Issues');
                        $help.text('No Issue To Client challans found. Enter Against Challan No manually.');
                    }
                })
                .catch(err => {
                    $('#clientIssuesPanelLoading').addClass('d-none');
                    $('#clientIssuesPanelEmpty').removeClass('d-none').text('Failed to load client issues: ' + err.message);
                    $badge.hide();
                    $dropdown.html('<li><span class="dropdown-item-text text-danger small">Failed to load issue challans</span></li>');
                });
        }

        function appendOrFillReceiveRow(itemData) {
            let targetRow = null;
            $('#receiveItemsTableBody tr').each(function() {
                if (!$(this).find('.row-item-select').val()) {
                    targetRow = $(this);
                    return false;
                }
            });

            if (!targetRow) {
                targetRow = addRow();
            }

            targetRow.find('.row-item-select').val(itemData.item_id).trigger('change');
            if (itemData.against_assembly) {
                targetRow.find('input[name*="[against_assembly]"]').val(itemData.against_assembly);
            }

            const qtyVal = parseFloat(itemData.quantity || 0);
            const baseBalance = parseFloat(itemData.balance || 0);
            const challanPending = itemData.challan_pending !== undefined ? parseFloat(itemData.challan_pending) : null;

            targetRow.data('base-balance', baseBalance);
            if (challanPending !== null && !isNaN(challanPending)) {
                targetRow.data('challan-pending', challanPending);
                targetRow.find('.row-pending-val').text(challanPending.toFixed(2));
                targetRow.find('.row-pending-meta').removeClass('d-none');
            }

            const remainingAfter = Math.max(0, baseBalance - qtyVal);
            targetRow.find('.row-balance').val(remainingAfter.toFixed(2));
            targetRow.find('.row-qty').val(qtyVal);

            const itemWeight = parseFloat(targetRow.find('.row-item-weight').val()) || parseFloat(itemData.item_weight || 0);
            if (itemWeight > 0) {
                targetRow.find('.row-item-weight').val(itemWeight.toFixed(2));
            }
            targetRow.find('.row-total-weight').val((qtyVal * itemWeight).toFixed(2));

            recalcTotals();
            return targetRow;
        }

        function applyIssueChallan(issue, loadItems = true, mode = 'full') {
            if (!issue) return;

            $('#againstChallanNoInput').val(issue.issue_no).removeClass('is-invalid');
            $('#challanStatusBadge').show().attr('class', 'badge bg-primary-subtle text-primary border border-primary-subtle').text('Challan: ' + issue.issue_no);

            if (issue.work_order_no) {
                $('#workOrderNoInput').val(issue.work_order_no).removeClass('is-invalid');
                isWoAutoFetched = false;
                $('#woStatusBadge').show().attr('class', 'badge bg-primary-subtle text-primary border border-primary-subtle').text('From Challan: ' + issue.work_order_no);
            }

            if (loadItems && Array.isArray(issue.items) && issue.items.length > 0) {
                const pendingItems = issue.items.filter(it => parseFloat(it.pending_against_challan || 0) > 0);
                if (pendingItems.length === 0) {
                    showErpToast(`All items in Issue Challan #${issue.issue_no} have already been returned.`, false);
                    return;
                }

                // Remove completely empty rows if we are loading from an Issue Challan
                $('#receiveItemsTableBody tr').each(function() {
                    const hasItem = !!$(this).find('.row-item-select').val();
                    const hasQty = (parseFloat($(this).find('.row-qty').val()) || 0) > 0;
                    if (!hasItem && !hasQty && $('#receiveItemsTableBody tr').length > 1) {
                        if ($(this).find('.row-item-select').data('select2')) {
                            $(this).find('.row-item-select').select2('destroy');
                        }
                        $(this).remove();
                    }
                });

                let addedCount = 0;
                pendingItems.forEach(it => {
                    const pendingQty = parseFloat(it.pending_against_challan || 0);
                    const qtyToLoad = mode === 'half'
                        ? Math.round((pendingQty / 2) * 100) / 100
                        : pendingQty;

                    if (qtyToLoad > 0) {
                        appendOrFillReceiveRow({
                            item_id: it.item_id,
                            quantity: qtyToLoad,
                            balance: it.client_balance,
                            challan_pending: pendingQty,
                            against_assembly: it.work_order_no || issue.work_order_no || '',
                            item_weight: it.item_weight,
                        });
                        addedCount++;
                    }
                });
                reindexRows();
                recalcTotals();

                const itemsTabBtn = document.querySelector('#items-tab');
                if (itemsTabBtn) {
                    bootstrap.Tab.getOrCreateInstance(itemsTabBtn).show();
                }

                const modeLabel = mode === 'half' ? '50% (half)' : 'all remaining';
                showErpToast(`Loaded ${addedCount} item(s) (${modeLabel}) from Issue Challan #${issue.issue_no}.`, true);
            } else {
                showErpToast(`Selected Issue Challan #${issue.issue_no}.`, true);
            }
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

            fetch(`/admin/clients/${clientId}/work-orders`)
                .then(res => res.json())
                .then(data => {
                    $datalist.empty();
                    $dropdown.empty();

                    if (data.success && data.work_orders && data.work_orders.length > 0) {
                        data.work_orders.forEach(wo => {
                            $datalist.append(`<option value="${wo.work_order_no}">${wo.work_order_no}</option>`);

                            const itemHtml = `
                                <li>
                                    <a class="dropdown-item py-2 border-bottom select-wo-item" href="#" data-wo="${wo.work_order_no}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong class="font-monospace text-primary">${wo.work_order_no}</strong>
                                            <span class="badge bg-success-subtle text-success small">Pending</span>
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
                                $badge.attr('class', 'badge bg-success-subtle text-success border border-success-subtle').text('Auto-fetched: ' + data.latest_work_order_no);
                                $help.html(`<span class="text-success"><i class="bi bi-check-circle me-1"></i>Auto-fetched active WO# <strong>${data.latest_work_order_no}</strong>. You can choose another or type manually.</span>`);
                            }
                        } else {
                            $badge.attr('class', 'badge bg-info-subtle text-info border border-info-subtle').text(data.work_orders.length + ' WO(s) available');
                        }
                    } else {
                        $dropdown.html('<li><span class="dropdown-item-text text-muted small">No existing work orders for this client. Type manually below.</span></li>');
                        $badge.attr('class', 'badge bg-light text-muted border').text('No WO in records');
                        $help.text('No existing work orders for this client. Enter manual Work Order #.');
                    }
                })
                .catch(err => {
                    $badge.hide();
                    $dropdown.html('<li><span class="dropdown-item-text text-danger small">Failed to load work orders</span></li>');
                });
        }

        $('#clientSelect').on('change', function() {
            const selected = $(this).find('option:selected');
            const site = selected.data('site') || '';
            const billing = selected.data('billing') || '';
            $('#siteAddressInput').val(site);
            $('#billingAddressInput').val(billing);

            const clientId = $(this).val();
            fetchClientWorkOrders(clientId, false);
            fetchClientIssues(clientId);
        });

        $(document).on('click', '.btn-show-client-issues', function() {
            const clientId = $('#clientSelect').val();
            if (!clientId) {
                showErpToast('Please select a client first to view their Issue Challans.', false);
                return;
            }

            const clientName = $('#clientSelect option:selected').text();
            $('#clientIssuesModalSubtitle').text('Client: ' + clientName);
            renderClientIssuesModalList();

            const modal = new bootstrap.Modal(document.getElementById('clientIssuesModal'));
            modal.show();
        });

        $(document).on('click', '.btn-load-issue-challan', function() {
            const issueId = $(this).data('issue-id');
            const mode = $(this).data('mode') || 'full';
            const issue = clientIssuesCache.find(i => i.id == issueId);
            if (!issue) return;

            applyIssueChallan(issue, true, mode);

            const modalEl = document.getElementById('clientIssuesModal');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
        });

        $(document).on('click', '.select-challan-item', function(e) {
            e.preventDefault();
            const issueId = $(this).data('issue-id');
            const issue = clientIssuesCache.find(i => i.id == issueId);
            if (issue) {
                applyIssueChallan(issue, true, 'full');
            }
        });

        $(document).on('click', '.btn-receive-from-issue-item', function() {
            const issueNo = $(this).data('issue-no');
            const wo = $(this).data('wo');
            const itemId = $(this).data('item-id');
            const qty = $(this).data('qty');
            const pending = $(this).data('pending');
            const balance = $(this).data('balance');
            const weight = $(this).data('weight');

            if (issueNo) {
                $('#againstChallanNoInput').val(issueNo).removeClass('is-invalid');
                $('#challanStatusBadge').show().attr('class', 'badge bg-primary-subtle text-primary border border-primary-subtle').text('Challan: ' + issueNo);
            }
            if (wo && !$('#workOrderNoInput').val()) {
                $('#workOrderNoInput').val(wo).removeClass('is-invalid');
            }

            appendOrFillReceiveRow({
                item_id: itemId,
                quantity: qty,
                balance: balance,
                challan_pending: pending,
                against_assembly: wo || '',
                item_weight: weight,
            });

            const modalEl = document.getElementById('clientIssuesModal');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
            showErpToast(`Item added (${qty} units) from Issue Challan #${issueNo}.`, true);
        });

        $(document).on('click', '.btn-row-qty-full, .btn-row-qty-half', function(e) {
            e.preventDefault();
            const $tr = $(this).closest('tr');
            const pending = parseFloat($tr.data('challan-pending'));
            if (isNaN(pending) || pending <= 0) return;

            const newQty = $(this).hasClass('btn-row-qty-half')
                ? Math.round((pending / 2) * 100) / 100
                : pending;

            $tr.find('.row-qty').val(newQty).trigger('input').removeClass('is-invalid');
        });

        $(document).on('input', '#againstChallanNoInput', function() {
            const val = $(this).val().trim();
            if (val) {
                const matched = clientIssuesCache.find(i => i.issue_no === val);
                if (matched) {
                    $('#challanStatusBadge').show().attr('class', 'badge bg-primary-subtle text-primary border border-primary-subtle').text('Challan: ' + matched.issue_no);
                } else {
                    $('#challanStatusBadge').show().attr('class', 'badge bg-light text-dark border').text('Manual Challan');
                }
                $(this).removeClass('is-invalid');
            } else {
                $('#challanStatusBadge').hide();
            }
        });

        $(document).on('click', '.select-wo-item', function(e) {
            e.preventDefault();
            const woNo = $(this).data('wo');
            $('#workOrderNoInput').val(woNo).removeClass('is-invalid');
            isWoAutoFetched = false;
            $('#woStatusBadge').show().attr('class', 'badge bg-primary-subtle text-primary border border-primary-subtle').text('Selected: ' + woNo);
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
            } else {
                $('#woStatusBadge').hide();
            }
        });

        // Trigger on page load if client is already selected
        const initialClientId = $('#clientSelect').val();
        if (initialClientId) {
            fetchClientWorkOrders(initialClientId, true);
            fetchClientIssues(initialClientId);
        }

        // Godown Header badge update
        $('#godownSelect').on('change', function() {
            $('#headerGodownBadge').text($(this).val());
        });

        // Transporter Select Auto-fill
        $('#transporterSelect').on('change', function() {
            const sel = $(this).find('option:selected');
            const val = $(this).val();
            if (val) {
                $('#transporterIdInput').val(val);
                $('#transporterNameInput').val(sel.data('name') || '').removeClass('is-invalid');
                $('#transporterGstInput').val(sel.data('gst') || '').removeClass('is-invalid');
            }
        });

        $('#btnFillTransporterMaster').on('click', function() {
            $('#transporterSelect').val('TRANS-001').trigger('change');
            showErpToast('Transporter details auto-filled from master.', true);
        });

        // Complete Assembly Button: Switch to Assembly Tab
        $('#btnCompleteAssembly').on('click', function() {
            const assemblyTabBtn = document.querySelector('#assembly-tab');
            if (assemblyTabBtn) {
                bootstrap.Tab.getOrCreateInstance(assemblyTabBtn).show();
                window.scrollTo({ top: 350, behavior: 'smooth' });
            }
        });

        // Cancel Bill Toggle
        $('#btnMarkCancel').on('click', function() {
            const isCancelled = $('#receiveStatusInput').val() === 'Cancelled';
            if (isCancelled) {
                $('#receiveStatusInput').val('Received');
                $(this).removeClass('btn-danger text-white').addClass('btn-outline-danger').html('<i class="bi bi-slash-circle me-1"></i> Cancel Bill');
                showErpToast('Bill status set to Received.', true);
            } else {
                $('#receiveStatusInput').val('Cancelled');
                $(this).removeClass('btn-outline-danger').addClass('btn-danger text-white').html('<i class="bi bi-check-circle me-1"></i> Bill Marked Cancelled');
                showErpToast('Bill marked as Cancelled.', false);
            }
        });

        // Section-specific validation functions: update badge count on tab pill
        function updateTabSectionAlert(tabBtnSelector, errors) {
            const $badge = $(tabBtnSelector).find('.tab-error-badge');
            if (errors && errors.length > 0) {
                $badge.text(errors.length).removeClass('d-none');
            } else {
                $badge.addClass('d-none');
            }
        }

        function validateReceiveTab1() {
            const errors = [];
            let firstInvalid = null;

            // 1. Date
            const $date = $('input[name="date"]');
            if (!$date.val() || $date.val().trim() === '') {
                const msg = 'The Return Date field is required.';
                errors.push(msg);
                $date.addClass('is-invalid');
                $date.siblings('.invalid-feedback').text(msg);
                if (!firstInvalid) firstInvalid = $date;
            } else {
                $date.removeClass('is-invalid');
            }

            // 2. Client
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

            // 3. Billing Code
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

            // 4. Client Ref No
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

            // 5. Godown
            const $godown = $('#godownSelect');
            if (!$godown.val()) {
                const msg = 'The Receiving Godown field is required.';
                errors.push(msg);
                $godown.addClass('is-invalid');
                $godown.siblings('.invalid-feedback').text(msg);
                if (!firstInvalid) firstInvalid = $godown;
            } else {
                $godown.removeClass('is-invalid');
            }

            // 6. Site Address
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

            // 7. Billing Address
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

            // 8. Line items
            let validItemCount = 0;
            let partialItemError = false;

            $('#receiveItemsTableBody tr').each(function() {
                const $itemSelect = $(this).find('.row-item-select');
                const $qtyInput = $(this).find('.row-qty');
                const itemVal = $itemSelect.val();
                const qtyVal = parseFloat($qtyInput.val()) || 0;
                const $rejInput = $(this).find('.row-rejected');
                const rejVal = parseFloat($rejInput.val()) || 0;
                const challanPending = parseFloat($(this).data('challan-pending'));

                if (itemVal && qtyVal > 0 && rejVal > (qtyVal + 0.0001)) {
                    partialItemError = true;
                    $rejInput.addClass('is-invalid');
                    $rejInput.siblings('.invalid-feedback').text('Cannot exceed returned qty.').addClass('d-block');
                    errors.push('Rejected quantity cannot exceed returned quantity.');
                    if (!firstInvalid) firstInvalid = $rejInput;
                } else if (itemVal && qtyVal > 0 && !isNaN(challanPending) && qtyVal > (challanPending + 0.0001)) {
                    partialItemError = true;
                    $qtyInput.addClass('is-invalid');
                    $qtyInput.siblings('.invalid-feedback').text(`Cannot exceed pending challan qty (${challanPending.toFixed(2)}).`).addClass('d-block');
                    errors.push(`Quantity cannot exceed pending challan qty (${challanPending.toFixed(2)}).`);
                    if (!firstInvalid) firstInvalid = $qtyInput;
                } else if (itemVal && qtyVal > 0) {
                    validItemCount++;
                    $itemSelect.removeClass('is-invalid');
                    $itemSelect.next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
                    $qtyInput.removeClass('is-invalid');
                    $rejInput.removeClass('is-invalid');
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
                    errors.push('The Item Code field is required where quantity is entered.');
                    if (!firstInvalid) firstInvalid = $itemSelect.next('.select2-container').length ? $itemSelect.next('.select2-container') : $itemSelect;
                }
            });

            if (validItemCount === 0 && !partialItemError) {
                const firstRow = $('#receiveItemsTableBody tr:first');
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

        function validateReceiveTab2() {
            const errors = [];
            let firstInvalid = null;

            const requiredReceiveFields = [
                { name: 'transporter_id', label: 'Transporter ID' },
                { name: 'transporter_name', label: 'Transporter Name' },
                { name: 'transporter_gst_no', label: 'Transporter GST No' },
                { name: 'eway_bill_no', label: 'E-Way Bill No' },
                { name: 'eway_billing_date', label: 'Eway Billing Date' },
                { name: 'sending_state', label: 'Sending State' },
                { name: 'distance_km', label: 'Distance (km)' },
                { name: 'root_permit_no', label: 'Root Permit No' },

                { name: 'vehicle_number', label: 'Vehicle Number' },
                { name: 'gate_entry_no', label: 'Gate Entry No' },
                { name: 'total_weight_kg', label: 'Total Weight (KG)' },
                { name: 'truck_in_time', label: 'Truck In Time' },
                { name: 'truck_out_time', label: 'Truck Out Time' },
                { name: 'time_out_dispatch', label: 'Time Out Dispatch' },
                { name: 'toll_kanta_name', label: 'Toll Kanta Name' },
                { name: 'toll_receipt_no', label: 'Toll Receipt No' },

                { name: 'driver_name', label: 'Driver Name' },
                { name: 'driver_mobile_no', label: 'Driver Mobile No' },
                { name: 'driver_aadhaar_no', label: 'Driver Aadhaar No' },
                { name: 'driver_license', label: 'Driver License' },
                { name: 'driver_address', label: 'Driver Address' },

                { name: 'gr_no', label: 'GR No' },
                { name: 'gr_date', label: 'GR Date' },
                { name: 'gr_to', label: 'GR To' },
                { name: 'mt', label: 'MT' },
                { name: 'mode_of_transport', label: 'Mode of Transport' },
                { name: 'work_order_no', label: 'Work Order No' },
                { name: 'against_challan_no', label: 'Against Challan No' },
                { name: 'tax_category', label: 'Tax Category' },
                { name: 'use_print_setting', label: 'Print Setting' },

                { name: 'cartage', label: 'Cartage' },
                { name: 'cartage_rate_per_ton', label: 'Cartage Rate / Ton' },
                { name: 'loading', label: 'Loading Charges' },
                { name: 'unloading', label: 'Unloading Charges' },
                { name: 'laffa_charges', label: 'LAFFA Charges' },
                { name: 'misc_charges', label: 'Misc Charges' },
                { name: 'green_tax', label: 'Green Tax' },
                { name: 'loss_charges', label: 'Loss Charges' },
                { name: 'dismantling_charges', label: 'Dismantling Charges' },
                { name: 'painting_charges', label: 'Painting Charges' },
                { name: 'repair_charges', label: 'Repair Charges' },
                { name: 'breakage_charges', label: 'Breakage Charges' },
                { name: 'approx_value_of_goods', label: 'Approx Value of Goods' },
                { name: 'approx_tax_value', label: 'Approx Tax Value' },
                { name: 'description', label: 'Remarks / Return Notes' }
            ];

            const gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
            const timeRegex = /^((0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)|([01]?[0-9]|2[0-3]):[0-5][0-9])$/i;
            const timeFields = new Set(['truck_in_time', 'truck_out_time', 'time_out_dispatch']);
            const numericFields = new Set([
                'distance_km', 'total_weight_kg', 'cartage', 'cartage_rate_per_ton',
                'loading', 'unloading', 'laffa_charges', 'misc_charges', 'green_tax',
                'loss_charges', 'dismantling_charges', 'painting_charges',
                'repair_charges', 'breakage_charges', 'approx_value_of_goods', 'approx_tax_value'
            ]);

            requiredReceiveFields.forEach(field => {
                const $input = $(`[name="${field.name}"]`);
                if (!$input.length) {
                    return;
                }
                const rawVal = ($input.val() || '').trim();
                let feedback = $input.siblings('.invalid-feedback');
                if (!feedback.length) {
                    feedback = $input.closest('[class*="col-"], .mb-2, .mb-3, .mb-0').find('.invalid-feedback').first();
                }

                let fieldError = '';
                if (rawVal === '') {
                    fieldError = `The ${field.label} field is required.`;
                } else if (field.name === 'transporter_gst_no') {
                    const upperGst = rawVal.toUpperCase();
                    $input.val(upperGst);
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
                    $input.addClass('is-invalid');
                    if (feedback.length) {
                        feedback.text(fieldError).addClass('d-block');
                    }
                    if (!firstInvalid) firstInvalid = $input;
                } else {
                    $input.removeClass('is-invalid');
                    if (feedback.length) {
                        feedback.removeClass('d-block');
                    }
                }
            });

            updateTabSectionAlert('#details-tab', errors);
            return { valid: errors.length === 0, errors, firstInvalid };
        }

        // Tab Navigation - Show Save Button ONLY on the Last Tab (Partial Assembly)
        const receiveTabList = [
            { id: '#items-tab', nextLabel: 'Next: Transport & Details' },
            { id: '#details-tab', nextLabel: 'Next: Partial Assembly' },
            { id: '#assembly-tab', nextLabel: '' } // Last tab
        ];

        function updateReceiveTabNavigation() {
            const activeTabId = $('#receiveTabs .nav-link.active').attr('id');
            const currentIndex = receiveTabList.findIndex(t => t.id === '#' + activeTabId);

            if (currentIndex <= 0) {
                // First Tab (Items Table)
                $('#btnPrevTab').addClass('d-none').removeClass('d-flex');
                $('#btnNextTab').removeClass('d-none').addClass('d-flex');
                $('#btnNextTabLabel').text(receiveTabList[0].nextLabel);
                $('#btnSubmitForm').addClass('d-none').removeClass('d-flex');
            } else if (currentIndex === receiveTabList.length - 1) {
                // Last Tab (Partial Assembly) - ONLY SHOW SAVE BUTTON HERE
                $('#btnPrevTab').removeClass('d-none').addClass('d-flex');
                $('#btnNextTab').addClass('d-none').removeClass('d-flex');
                $('#btnSubmitForm').removeClass('d-none').addClass('d-flex');
            } else {
                // Middle Tab (Details)
                $('#btnPrevTab').removeClass('d-none').addClass('d-flex');
                $('#btnNextTab').removeClass('d-none').addClass('d-flex');
                $('#btnNextTabLabel').text(receiveTabList[currentIndex].nextLabel);
                $('#btnSubmitForm').addClass('d-none').removeClass('d-flex');
            }
        }

        function buildReceiveUnloadSummary() {
            const itemParts = [];
            let totalQty = 0;
            let totalRejected = 0;
            let totalWeight = 0;

            $('#receiveItemsTableBody tr').each(function() {
                const $sel = $(this).find('.row-item-select');
                const itemVal = $sel.val();
                const qty = parseFloat($(this).find('.row-qty').val()) || 0;
                const rej = parseFloat($(this).find('.row-rejected').val()) || 0;
                const wt = parseFloat($(this).find('.row-total-weight').val()) || 0;

                if (itemVal && qty > 0) {
                    const itemName = ($sel.find('option:selected').data('name') || $sel.find('option:selected').text() || '').trim();
                    itemParts.push(`${itemName} (${qty})`);
                    totalQty += qty;
                    totalRejected += rej;
                    totalWeight += wt;
                }
            });

            const acceptedQty = Math.max(0, totalQty - totalRejected);
            const godown = ($('#godownSelect').val() || '').trim();
            const challanNo = ($('#againstChallanNoInput').val() || '').trim();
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
            const outTime = formatTimeDisplay($('[name="truck_out_time"]').val());
            const weightKg = parseFloat($('#inputTotalWeightKg').val()) || totalWeight;
            const unloadingCharge = parseFloat($('input[name="unloading"]').val()) || 0;

            const itemsSummary = itemParts.length > 0
                ? (itemParts.length > 4 ? itemParts.slice(0, 4).join(', ') + ` (+${itemParts.length - 4} more)` : itemParts.join(', '))
                : 'No items selected yet';

            const headerMeta = [
                godown ? `Receiving Godown: ${godown}` : '',
                challanNo ? `Against Challan: ${challanNo}` : '',
                woNo ? `WO: ${woNo}` : '',
            ].filter(Boolean).join(' | ');

            const qtyMeta = [
                `Items Unloaded: ${itemsSummary}`,
                `Returned: ${totalQty.toFixed(2)}`,
                `Accepted: ${acceptedQty.toFixed(2)}`,
                `Rejected: ${totalRejected.toFixed(2)}`,
                `Unloaded Weight: ${weightKg.toFixed(2)} kg`,
                unloadingCharge > 0 ? `Unloading Charge: ₹${unloadingCharge.toFixed(2)}` : '',
            ].filter(Boolean).join(' | ');

            const transportMeta = [
                vehicle ? `Vehicle: ${vehicle}` : '',
                driver ? `Driver: ${driver}` : '',
                gateEntry ? `Gate Entry: ${gateEntry}` : '',
                (inTime || outTime) ? `Time: ${inTime || '—'} - ${outTime || '—'}` : '',
            ].filter(Boolean).join(' | ');

            return [
                'Unload Information:',
                headerMeta ? `- ${headerMeta}` : '',
                `- ${qtyMeta}`,
                transportMeta ? `- ${transportMeta}` : '',
            ].filter(Boolean).join('\n');
        }

        function syncUnloadInfoRemarks(force = false) {
            const $desc = $('#receiveDescriptionInput');
            if (!$desc.length) return;
            const currentVal = ($desc.val() || '').trim();
            const isAuto = $desc.data('auto-unload-info') === true;

            if (force || currentVal === '' || isAuto) {
                $desc.val(buildReceiveUnloadSummary()).data('auto-unload-info', true).removeClass('is-invalid');
            }
        }

        $('#btnAutoFillUnloadInfo').on('click', function() {
            syncUnloadInfoRemarks(true);
            showErpToast('Unload information auto-filled into Remarks / Return Notes.', true);
        });

        $('#receiveDescriptionInput').on('input', function() {
            $(this).data('auto-unload-info', false);
        });

        $(document).on('input change', 'input[name="vehicle_number"], input[name="driver_name"], input[name="gate_entry_no"], [name="truck_in_time"], [name="truck_out_time"], [name="time_out_dispatch"], input[name="unloading"], #inputTotalWeightKg, #godownSelect, #againstChallanNoInput, #workOrderNoInput', function() {
            if ($('#receiveDescriptionInput').data('auto-unload-info') === true) {
                syncUnloadInfoRemarks(true);
            }
        });

        // Listen for tab switch events
        $('#receiveTabs button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
            updateReceiveTabNavigation();
            if ($(e.target).attr('id') === 'details-tab') {
                syncUnloadInfoRemarks(false);
            }
        });

        // Next Button Click: Validate current tab section before moving forward
        $('#btnNextTab').on('click', function() {
            const activeTabId = $('#receiveTabs .nav-link.active').attr('id');
            if (activeTabId === 'items-tab') {
                const res = validateReceiveTab1();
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
                const res = validateReceiveTab2();
                if (!res.valid) {
                    if (res.firstInvalid && res.firstInvalid.length) {
                        res.firstInvalid.focus();
                        res.firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    showErpToast('Please fix errors in Details section before proceeding.', false);
                    return;
                }
                const nextTabBtn = document.querySelector('#assembly-tab');
                if (nextTabBtn) {
                    bootstrap.Tab.getOrCreateInstance(nextTabBtn).show();
                    window.scrollTo({ top: 350, behavior: 'smooth' });
                }
            }
        });

        // Prev Button Click
        $('#btnPrevTab').on('click', function() {
            const activeTabId = $('#receiveTabs .nav-link.active').attr('id');
            const currentIndex = receiveTabList.findIndex(t => t.id === '#' + activeTabId);
            if (currentIndex > 0) {
                const prevTabBtn = document.querySelector(receiveTabList[currentIndex - 1].id);
                if (prevTabBtn) {
                    bootstrap.Tab.getOrCreateInstance(prevTabBtn).show();
                    window.scrollTo({ top: 350, behavior: 'smooth' });
                }
            }
        });

        // Initialize on load
        updateReceiveTabNavigation();

        // Add initial 3 blank rows or old input rows
        const oldRows = @json(old('items', []));
        if (oldRows && Object.keys(oldRows).length > 0) {
            Object.values(oldRows).forEach(row => addRow(row));
        } else {
            addRow();
            addRow();
            addRow();
        }

        // Add row button
        $('#btnAddRow').on('click', function() {
            addRow();
        });

        // Delete row button
        $(document).on('click', '.btn-remove-row', function() {
            if ($('#receiveItemsTableBody tr').length > 1) {
                const tr = $(this).closest('tr');
                if (tr.find('.row-item-select').data('select2')) {
                    tr.find('.row-item-select').select2('destroy');
                }
                tr.remove();
                reindexRows();
                recalcTotals();
            } else {
                showErpToast('At least one item line must remain in the voucher.', false);
            }
        });

        // Recalculate on any input change in rows
        $(document).on('input', '.row-qty, .row-rate, .row-rejected, .row-item-weight', function() {
            const tr = $(this).closest('tr');
            const qty = parseFloat(tr.find('.row-qty').val()) || 0;
            const itemWeight = parseFloat(tr.find('.row-item-weight').val()) || 0;
            const totalWeight = qty * itemWeight;
            tr.find('.row-total-weight').val(totalWeight.toFixed(2));

            const baseBalance = parseFloat(tr.data('base-balance'));
            if (!isNaN(baseBalance)) {
                tr.find('.row-balance').val(Math.max(0, baseBalance - qty).toFixed(2));
            }

            const challanPending = parseFloat(tr.data('challan-pending'));
            if (!isNaN(challanPending) && $(this).hasClass('row-qty')) {
                if (qty > (challanPending + 0.0001)) {
                    $(this).addClass('is-invalid');
                    $(this).siblings('.invalid-feedback').text(`Cannot exceed pending challan qty (${challanPending.toFixed(2)}).`);
                } else {
                    $(this).removeClass('is-invalid');
                }
            }

            recalcTotals();
        });

        // Show Stock At Client Button click
        $('.btn-show-client-stock').on('click', function() {
            const clientId = $('#clientSelect').val();
            if (!clientId) {
                showErpToast('Please select a client first.', false);
                return;
            }

            const clientName = $('#clientSelect option:selected').text();
            $('#clientStockModalSubtitle').text('Client: ' + clientName);
            $('#clientStockLoading').removeClass('d-none');
            $('#clientStockEmpty').addClass('d-none');
            $('#clientStockTableWrapper').addClass('d-none');

            const modal = new bootstrap.Modal(document.getElementById('clientStockModal'));
            modal.show();

            fetch(`/admin/receive-from-client/client-stock/${clientId}`)
                .then(res => res.json())
                .then(data => {
                    $('#clientStockLoading').addClass('d-none');
                    const tbody = $('#clientStockTableBody');
                    tbody.empty();

                    if (!data.stock || data.stock.length === 0) {
                        $('#clientStockEmpty').removeClass('d-none');
                        return;
                    }

                    data.stock.forEach(item => {
                        const tr = $(`
                            <tr>
                                <td class="font-monospace fw-bold">${item.item_code}</td>
                                <td>${item.item_name}</td>
                                <td class="text-end font-monospace">${item.total_issued.toFixed(2)}</td>
                                <td class="text-end font-monospace text-muted">${item.total_received.toFixed(2)}</td>
                                <td class="text-end font-monospace fw-bold text-primary">${item.balance_at_client.toFixed(2)}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-success btn-xs py-1 px-2 btn-receive-item" 
                                            data-id="${item.item_id}" 
                                            data-code="${item.item_code}" 
                                            data-name="${item.item_name}" 
                                            data-balance="${item.balance_at_client}">
                                        <i class="bi bi-plus-lg me-1"></i> Receive
                                    </button>
                                </td>
                            </tr>
                        `);
                        tbody.append(tr);
                    });

                    $('#clientStockTableWrapper').removeClass('d-none');
                })
                .catch(err => {
                    $('#clientStockLoading').addClass('d-none');
                    showErpToast('Error loading client stock: ' + err.message, false);
                });
        });

        // Click on "Receive" in the client stock modal
        $(document).on('click', '.btn-receive-item', function() {
            const itemId = $(this).data('id');
            const balance = $(this).data('balance');

            // Find an empty row or append a new one
            let targetRow = null;
            $('#receiveItemsTableBody tr').each(function() {
                if (!$(this).find('.row-item-select').val()) {
                    targetRow = $(this);
                    return false;
                }
            });

            if (!targetRow) {
                targetRow = addRow();
            }

            targetRow.find('.row-item-select').val(itemId).trigger('change');
            targetRow.find('.row-balance').val(balance);
            targetRow.find('.row-qty').val(balance).focus();

            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('clientStockModal'));
            if (modalInstance) modalInstance.hide();
            showErpToast('Item added from client balance: ' + balance + ' units.', true);
        });

        // Initialize Select2 on modalItemSelect
        if ($.fn.select2) {
            $('#modalItemSelect').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Choose or Search Item --',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#breakageRepairModal')
            });
        }

        $('#modalItemSelect').on('change', function() {
            const sel = $(this).find('option:selected');
            const itemCode = sel.data('code') || '';
            const itemName = sel.data('name') || '';
            const itemRate = parseFloat(sel.data('rate')) || 0;

            $('#modalItemCode').val(itemCode);
            $('#modalItemName').val(itemName);
            if (itemCode || itemName) {
                $('#breakageModalItemTitle').text('Item: ' + itemCode + ' - ' + itemName);
            } else {
                $('#breakageModalItemTitle').text('Item: —');
            }

            if ((!$('#modalBreakageRate').val() || $('#modalBreakageRate').val() === '0.00' || $('#modalBreakageRate').val() === '0') && itemRate > 0) {
                $('#modalBreakageRate').val(itemRate.toFixed(2));
            }
            recalcModalCharges();
        });

        // Breakage & Repair Modal Trigger
        $(document).on('click', '.btn-breakage-modal', function() {
            activeBreakageRow = $(this).closest('tr');
            const rowItemId = activeBreakageRow.find('.row-item-select').val();
            const itemSelect = activeBreakageRow.find('.row-item-select option:selected');
            const itemName = itemSelect.text() || 'Line Item';
            const itemCode = itemSelect.data('code') || '';
            const itemNameOnly = itemSelect.data('name') || '';

            if (rowItemId) {
                $('#modalItemSelect').val(rowItemId).trigger('change');
            } else {
                $('#modalItemSelect').val('').trigger('change');
                $('#modalItemCode').val('');
                $('#modalItemName').val('');
                $('#breakageModalItemTitle').text('Item: —');
            }

            // Populate modal fields from hidden inputs in the row
            $('#modalBreakageQty').val(activeBreakageRow.find('.input-breakage-qty').val() || '');
            $('#modalBreakageRate').val(activeBreakageRow.find('.input-breakage-rate').val() || '');
            $('#modalBreakageAmt').val(activeBreakageRow.find('.input-breakage-amt').val() || '0.00');
            $('#modalBreakageDesc').val(activeBreakageRow.find('.input-breakage-desc').val() || '');

            $('#modalRepairQty').val(activeBreakageRow.find('.input-repair-qty').val() || '');
            $('#modalRepairRate').val(activeBreakageRow.find('.input-repair-rate').val() || '');
            $('#modalRepairAmt').val(activeBreakageRow.find('.input-repair-amt').val() || '0.00');
            $('#modalRepairDesc').val(activeBreakageRow.find('.input-repair-desc').val() || '');

            recalcModalCharges();

            const modal = new bootstrap.Modal(document.getElementById('breakageRepairModal'));
            modal.show();
        });

        // Reset or clear modal fields
        $('#modalResetBtn, #modalClearRowBtn').on('click', function() {
            $('#modalBreakageQty').val('');
            $('#modalBreakageRate').val('');
            $('#modalBreakageAmt').val('0.00');
            $('#modalBreakageDesc').val('');
            $('#modalRepairQty').val('');
            $('#modalRepairRate').val('');
            $('#modalRepairAmt').val('0.00');
            $('#modalRepairDesc').val('');
            recalcModalCharges();
        });

        // Recalculate within modal
        $('#modalBreakageQty, #modalBreakageRate, #modalRepairQty, #modalRepairRate').on('input', recalcModalCharges);

        function recalcModalCharges() {
            const bQty = parseFloat($('#modalBreakageQty').val()) || 0;
            const bRate = parseFloat($('#modalBreakageRate').val()) || 0;
            const bAmt = bQty * bRate;
            $('#modalBreakageAmt').val(bAmt.toFixed(2));

            const rQty = parseFloat($('#modalRepairQty').val()) || 0;
            const rRate = parseFloat($('#modalRepairRate').val()) || 0;
            const rAmt = rQty * rRate;
            $('#modalRepairAmt').val(rAmt.toFixed(2));

            const total = bAmt + rAmt;
            $('#modalTotalChargeDisplay').text('₹' + total.toFixed(2));
        }

        // Apply Breakage & Repair from modal to row
        $('#modalApplyBreakageBtn').on('click', function() {
            if (!activeBreakageRow) return;

            const selectedModalItemId = $('#modalItemSelect').val();
            if (selectedModalItemId && activeBreakageRow.find('.row-item-select').val() != selectedModalItemId) {
                activeBreakageRow.find('.row-item-select').val(selectedModalItemId).trigger('change');
            }

            const bQty = parseFloat($('#modalBreakageQty').val()) || 0;
            const bRate = parseFloat($('#modalBreakageRate').val()) || 0;
            const bAmt = bQty * bRate;
            const bDesc = $('#modalBreakageDesc').val().trim();

            const rQty = parseFloat($('#modalRepairQty').val()) || 0;
            const rRate = parseFloat($('#modalRepairRate').val()) || 0;
            const rAmt = rQty * rRate;
            const rDesc = $('#modalRepairDesc').val().trim();

            activeBreakageRow.find('.input-breakage-qty').val(bQty > 0 ? bQty : '');
            activeBreakageRow.find('.input-breakage-rate').val(bRate > 0 ? bRate : '');
            activeBreakageRow.find('.input-breakage-amt').val(bAmt > 0 ? bAmt.toFixed(2) : '');
            activeBreakageRow.find('.input-breakage-desc').val(bDesc);

            activeBreakageRow.find('.input-repair-qty').val(rQty > 0 ? rQty : '');
            activeBreakageRow.find('.input-repair-rate').val(rRate > 0 ? rRate : '');
            activeBreakageRow.find('.input-repair-amt').val(rAmt > 0 ? rAmt.toFixed(2) : '');
            activeBreakageRow.find('.input-repair-desc').val(rDesc);

            // Auto-update rejected qty if empty or lower than breakage+repair
            const currentRejected = parseFloat(activeBreakageRow.find('.row-rejected').val()) || 0;
            const calculatedRejected = bQty + rQty;
            if (calculatedRejected > 0 && currentRejected < calculatedRejected) {
                activeBreakageRow.find('.row-rejected').val(calculatedRejected);
            }

            // Update badge on button in table
            const totalRowCost = bAmt + rAmt;
            const badgeSpan = activeBreakageRow.find('.breakage-badge');
            if (totalRowCost > 0) {
                badgeSpan.removeClass('d-none').text(`₹${totalRowCost.toFixed(2)}`);
            } else {
                badgeSpan.addClass('d-none').text('');
            }

            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('breakageRepairModal'));
            if (modalInstance) modalInstance.hide();

            recalcTotals();
            showErpToast('Breakage & repair details updated for item.', true);
        });


        // Live removal of invalid styling upon user input/selection
        $(document).on('input change select2:select select2:clear', 'input, select, textarea', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
            if ($(this).attr('id') === 'clientSelect' || $(this).attr('name') === 'client_id') {
                $('#clientSelect').removeClass('is-invalid');
                $('#clientSelect').next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
                $('#clientErrorFeedback').removeClass('d-block').addClass('d-none');
            }
        });

        // Client-side Custom Validation on Form Submit
        $('#receiveFromClientForm').on('submit', function(e) {
            const res1 = validateReceiveTab1();
            const res2 = validateReceiveTab2();

            const allErrors = [...res1.errors, ...res2.errors];

            if (allErrors.length > 0) {
                e.preventDefault();

                // Switch to tab if needed
                let targetTab = null;
                let targetEl = null;

                if (!res1.valid) {
                    targetTab = '#items-tab';
                    targetEl = res1.firstInvalid;
                } else if (!res2.valid) {
                    targetTab = '#details-tab';
                    targetEl = res2.firstInvalid;
                }

                if (targetTab) {
                    const tabBtn = document.querySelector(targetTab);
                    if (tabBtn) {
                        bootstrap.Tab.getOrCreateInstance(tabBtn).show();
                    }
                }

                // Smooth scroll and focus after tab transition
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
        });
    });

    function addRow(prefilled = {}) {
        currentRowIndex++;
        const sNo = currentRowIndex;

        let optionsHtml = '<option value="">-- Choose Item --</option>';
        masterItems.forEach(item => {
            const isSel = prefilled.item_id == item.id ? 'selected' : '';
            optionsHtml += `<option value="${item.id}" 
                                   data-code="${item.item_code}" 
                                   data-name="${item.name}" 
                                   data-weight="${item.weight_per_unit || 0}" 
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
        const rejected = prefilled.rejected_qty !== undefined ? prefilled.rejected_qty : '0';
        const assembly = prefilled.against_assembly || '';

        // Hidden breakage fields
        const bQty = prefilled.breakage_qty || '';
        const bRate = prefilled.breakage_rate || '';
        const bAmt = prefilled.breakage_amt || '';
        const bDesc = prefilled.breakage_desc || '';

        const rQty = prefilled.repair_qty || '';
        const rRate = prefilled.repair_rate || '';
        const rAmt = prefilled.repair_amt || '';
        const rDesc = prefilled.repair_desc || '';

        const totalRowCost = (parseFloat(bAmt) || 0) + (parseFloat(rAmt) || 0);
        const badgeVisible = totalRowCost > 0 ? '' : 'd-none';

        const rowHtml = `
            <tr id="row_${sNo}">
                <td class="text-center font-monospace text-muted row-sno">${$('#receiveItemsTableBody tr').length + 1}</td>
                <td>
                    <select name="items[${sNo}][item_id]" class="form-select form-select-sm row-item-select select2-item">
                        ${optionsHtml}
                    </select>
                    <div class="invalid-feedback">The Item Code field is required.</div>
                    <!-- Hidden breakage inputs -->
                    <input type="hidden" name="items[${sNo}][breakage_qty]" class="input-breakage-qty" value="${bQty}">
                    <input type="hidden" name="items[${sNo}][breakage_rate]" class="input-breakage-rate" value="${bRate}">
                    <input type="hidden" name="items[${sNo}][breakage_amt]" class="input-breakage-amt" value="${bAmt}">
                    <input type="hidden" name="items[${sNo}][breakage_desc]" class="input-breakage-desc" value="${bDesc}">
                    <input type="hidden" name="items[${sNo}][repair_qty]" class="input-repair-qty" value="${rQty}">
                    <input type="hidden" name="items[${sNo}][repair_rate]" class="input-repair-rate" value="${rRate}">
                    <input type="hidden" name="items[${sNo}][repair_amt]" class="input-repair-amt" value="${rAmt}">
                    <input type="hidden" name="items[${sNo}][repair_desc]" class="input-repair-desc" value="${rDesc}">
                </td>
                <td>
                    <input type="text" name="items[${sNo}][against_assembly]" class="form-control form-control-sm" placeholder="Assembly / WO #" value="${assembly}">
                </td>
                <td>
                    <input type="text" inputmode="decimal" name="items[${sNo}][quantity]" class="form-control form-control-sm text-end font-monospace fw-bold row-qty erp-decimal-only" placeholder="0" value="${qty}">
                    <div class="invalid-feedback">The Quantity field is required.</div>
                    <div class="small text-muted mt-1 row-pending-meta d-none" style="font-size: 0.7rem;">
                        Pending: <strong class="row-pending-val">0.00</strong>
                        <a href="#" class="badge bg-primary-subtle text-primary text-decoration-none ms-1 btn-row-qty-full">All</a>
                        <a href="#" class="badge bg-info-subtle text-info text-decoration-none btn-row-qty-half">50%</a>
                    </div>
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
                <td>
                    <input type="text" inputmode="decimal" name="items[${sNo}][rejected_qty]" class="form-control form-control-sm text-end font-monospace text-danger fw-bold row-rejected erp-decimal-only" placeholder="0" value="${rejected}">
                    <div class="invalid-feedback">Cannot be negative.</div>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-warning btn-xs py-1 px-2 btn-breakage-modal d-inline-flex align-items-center gap-1" title="Breakage / Repair Details">
                        <i class="bi bi-tools text-dark"></i>
                        <span class="badge bg-danger text-white breakage-badge ${badgeVisible}">₹${totalRowCost.toFixed(2)}</span>
                    </button>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-xs p-1 border-0 btn-remove-row" title="Delete Row">
                        <i class="bi bi-dash-circle fs-5"></i>
                    </button>
                </td>
            </tr>
        `;

        const $tr = $(rowHtml);
        $('#receiveItemsTableBody').append($tr);

        if ($.fn.select2) {
            $tr.find('.row-item-select').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Choose Item --',
                allowClear: true,
                width: '100%'
            });
        }

        // Bind change event to item select
        $tr.find('.row-item-select').on('change', function() {
            const sel = $(this).find('option:selected');
            const weight = parseFloat(sel.data('weight')) || 0;

            $tr.find('.row-item-weight').val(weight.toFixed(2));
            if ($tr.find('.row-rate').val() === '') {
                $tr.find('.row-rate').val('0');
            }

            const qty = parseFloat($tr.find('.row-qty').val()) || 0;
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
        $('#receiveItemsTableBody tr').each(function(index) {
            $(this).find('.row-sno').text(index + 1);
        });
    }

    function recalcTotals() {
        let totalQty = 0;
        let totalBalance = 0;
        let totalWeight = 0;
        let totalRejected = 0;
        let totalBreakage = 0;
        let totalRepair = 0;
        let totalCharges = 0;

        $('#receiveItemsTableBody tr').each(function() {
            const qty = parseFloat($(this).find('.row-qty').val()) || 0;
            const bal = parseFloat($(this).find('.row-balance').val()) || 0;
            const wt = parseFloat($(this).find('.row-total-weight').val()) || 0;
            const rej = parseFloat($(this).find('.row-rejected').val()) || 0;

            const bAmt = parseFloat($(this).find('.input-breakage-amt').val()) || 0;
            const rAmt = parseFloat($(this).find('.input-repair-amt').val()) || 0;

            totalQty += qty;
            totalBalance += bal;
            totalWeight += wt;
            totalRejected += rej;
            totalBreakage += bAmt;
            totalRepair += rAmt;
            totalCharges += (bAmt + rAmt);
        });

        // Update tfoot
        $('#tfootTotalQty').text(totalQty.toFixed(2));
        $('#tfootTotalBalance').text(totalBalance.toFixed(2));
        $('#tfootTotalWeight').text(totalWeight.toFixed(2));
        $('#tfootTotalRejected').text(totalRejected.toFixed(2));
        $('#tfootTotalCharges').text('₹' + totalCharges.toFixed(2));

        // Update summary badges
        $('#statTotalQty').text(totalQty.toFixed(2));
        $('#statTotalWeight').text(totalWeight.toFixed(2));
        $('#statManualWeight').text(totalWeight.toFixed(2));
        $('#statTotalRejected').text(totalRejected.toFixed(2));
        $('#statTotalCharges').text('₹' + totalCharges.toFixed(2));

        // Sync weight and charges into Details tab
        $('#inputTotalWeightKg').val(totalWeight.toFixed(2));
        $('#inputDetailsBreakageCharges').val(totalBreakage.toFixed(2));
        $('#inputDetailsRepairCharges').val(totalRepair.toFixed(2));

        // Manual weight prefill if not typed
        if (!$('#inputManualWeight').val() || $('#inputManualWeight').val() == '0.00') {
            $('#inputManualWeight').val(totalWeight.toFixed(2));
        }
    }

    // ==========================================
    // PARTIAL ASSEMBLY DYNAMIC TABLE (Image 2)
    // ==========================================
    let assemblyRowCounter = 0;
    function addAssemblyRow(data = {}) {
        assemblyRowCounter++;
        const sNo = assemblyRowCounter;
        const rowHtml = `
            <tr id="assemblyRow_${sNo}">
                <td>
                    <input type="text" name="partial_assembly[${sNo}][assembly_name]" class="form-control form-control-sm" placeholder="Assembly Name" value="${data.assembly_name || ''}">
                </td>
                <td>
                    <input type="text" name="partial_assembly[${sNo}][item_name]" class="form-control form-control-sm" placeholder="Item Name" value="${data.item_name || ''}">
                </td>
                <td>
                    <input type="number" step="0.01" name="partial_assembly[${sNo}][assembly_received]" class="form-control form-control-sm text-end font-monospace" placeholder="0" value="${data.assembly_received !== undefined ? data.assembly_received : '0'}">
                </td>
                <td>
                    <input type="number" step="0.01" name="partial_assembly[${sNo}][item_issue]" class="form-control form-control-sm text-end font-monospace" placeholder="0" value="${data.item_issue !== undefined ? data.item_issue : '0'}">
                </td>
                <td>
                    <input type="number" step="0.01" name="partial_assembly[${sNo}][item_received]" class="form-control form-control-sm text-end font-monospace" placeholder="0" value="${data.item_received !== undefined ? data.item_received : '0'}">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-xs p-1 border-0 btn-remove-assembly-row" title="Delete Row">
                        <i class="bi bi-dash-circle fs-5"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#partialAssemblyBody').append(rowHtml);
    }

    $(document).ready(function() {
        $('#btnAddAssemblyRow').on('click', function() {
            addAssemblyRow();
        });

        $(document).on('click', '.btn-remove-assembly-row', function() {
            if ($('#partialAssemblyBody tr').length > 1) {
                $(this).closest('tr').remove();
            } else {
                $(this).closest('tr').find('input').val('');
                $(this).closest('tr').find('input[type="number"]').val('0');
            }
        });

        // Initialize 3 default assembly rows matching Image 2
        const oldAssembly = @json(old('partial_assembly', []));
        if (oldAssembly && Object.keys(oldAssembly).length > 0) {
            Object.values(oldAssembly).forEach(r => addAssemblyRow(r));
        } else {
            addAssemblyRow();
            addAssemblyRow();
            addAssemblyRow();
        }

        $(document).on('input', 'input[name="transporter_gst_no"], input[name="vehicle_number"]', function() {
            const upper = String($(this).val() || '').toUpperCase();
            if ($(this).val() !== upper) {
                $(this).val(upper);
            }
        });

        $(document).on('input change select2:select select2:clear', 'input, select, textarea', function() {
            $(this).siblings('.invalid-feedback').removeClass('d-block');
            $(this).closest('[class*="col-"], .mb-2, .mb-3, .mb-0').find('.invalid-feedback').removeClass('d-block');
        });

        // Surface server-side validation errors across tabs immediately on reload
        (function highlightReceiveServerErrorsOnLoad() {
            const tabErrSelectors = [
                { tab: '#items-tab', pane: '#items-tab-pane' },
                { tab: '#details-tab', pane: '#details-tab-pane' },
                { tab: '#assembly-tab', pane: '#assembly-tab-pane' },
            ];
            let firstErrPane = null;
            tabErrSelectors.forEach(item => {
                const invalidCount = $(`${item.pane} .is-invalid`).length;
                if (invalidCount > 0) {
                    updateTabSectionAlert(item.tab, new Array(invalidCount).fill('error'));
                    $(`${item.pane} .is-invalid`).each(function() {
                        $(this).closest('[class*="col-"], .mb-2, .mb-3, .mb-0').find('.invalid-feedback').addClass('d-block');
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
</script>
@include('layouts.partials.numeric-input-guard')
@endpush
