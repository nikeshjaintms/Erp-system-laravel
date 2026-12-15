@extends('layouts.admin')

@section('title', 'Create Work Order - Hire & Tonnage Master')
@section('page_title', 'Create Work Order')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.work-orders.index') }}">Work Orders</a></li>
    <li class="breadcrumb-item active" aria-current="page">New Work Order</li>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        .table-wo-items .select2-container .select2-selection--single {
            height: 33px !important;
            min-height: 33px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.25rem !important;
            display: flex !important;
            align-items: center !important;
            font-size: 0.8125rem !important;
        }
        .table-wo-items .select2-container .select2-selection--single .select2-selection__rendered {
            line-height: 31px !important;
            font-size: 0.8125rem !important;
            padding-left: 0.5rem !important;
            color: #1e293b;
        }
        .table-wo-items .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 3px !important;
        }
        .table-wo-items thead th {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            vertical-align: middle;
            padding: 9px 10px;
        }
        .table-wo-items tbody td {
            vertical-align: middle;
            padding: 6px 8px;
        }
        .badge-pill-stat {
            font-size: 0.85rem;
            padding: 6px 14px;
            border-radius: 9999px;
        }
        /* Custom validation styles */
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #dc3545 !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right calc(0.375em + 0.1875rem) center !important;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem) !important;
        }
        .select2-container .select2-selection.is-invalid,
        .is-invalid + .select2-container .select2-selection {
            border-color: #dc3545 !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right 1.8rem center !important;
            background-size: 1rem 1rem !important;
        }
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.775rem;
            color: #dc3545;
            font-weight: 500;
        }
        .is-invalid ~ .invalid-feedback {
            display: block;
        }
    </style>
@endpush

@section('content')
<form action="{{ route('admin.work-orders.store') }}" method="POST" id="workOrderForm" novalidate>
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                <h6 class="mb-0 fw-bold">Please correct the following errors:</h6>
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
                    <i class="bi bi-file-earmark-ruled fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">Work Order <span class="badge bg-primary text-white ms-2" id="headerGodownBadge">{{ old('godown', 'SUMIT SHUTTERING STORE(GJ)') }}</span></h5>
                    <div class="small text-white-50">Hire Rate &amp; Tonnage Billing Framework Agreement</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.work-orders.create') }}" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-plus-circle"></i> New
                </a>
                <button type="submit" class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm" id="btnSaveWorkOrderTop">
                    <i class="bi bi-check2-circle"></i> Save
                </button>
                <a href="{{ route('admin.work-orders.index') }}" class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-x-circle"></i> Close
                </a>
                <a href="{{ route('admin.work-orders.index') }}" class="btn btn-warning btn-sm d-flex align-items-center gap-1 text-dark">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <!-- Section 1: Work Order Details & Client Parameters -->
    <div class="card card-erp shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                <i class="bi bi-info-circle text-primary"></i> Work Order Parameters &amp; Client Mapping
            </h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <!-- WO No -->
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-semibold text-dark">
                        Work Order No <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-hash"></i></span>
                        <input type="text" 
                               name="work_order_no" 
                               id="work_order_no" 
                               class="form-control font-monospace fw-bold @error('work_order_no') is-invalid @enderror" 
                               value="{{ old('work_order_no', $nextWorkOrderNo) }}" 
                               required>
                    </div>
                    <div class="invalid-feedback" id="err_work_order_no">
                        @error('work_order_no') {{ $message }} @else The Work Order No field is required. @enderror
                    </div>
                </div>

                <!-- Date -->
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-semibold text-dark">
                        Date <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-calendar3"></i></span>
                        <input type="date" 
                               name="date" 
                               id="date" 
                               class="form-control font-monospace @error('date') is-invalid @enderror" 
                               value="{{ old('date', $defaultDate) }}" 
                               required>
                    </div>
                    <div class="invalid-feedback" id="err_date">
                        @error('date') {{ $message }} @else The Date field is required. @enderror
                    </div>
                </div>

                <!-- Godown -->
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-semibold text-dark">
                        Godown / Store <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-building"></i></span>
                        <select name="godown" id="godown" class="form-select @error('godown') is-invalid @enderror" required>
                            @foreach($godownsList as $g)
                                <option value="{{ $g->name }}" {{ old('godown', 'SUMIT SHUTTERING STORE(GJ)') == $g->name ? 'selected' : '' }}>
                                    {{ $g->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="invalid-feedback" id="err_godown">
                        @error('godown') {{ $message }} @else The Godown field is required. @enderror
                    </div>
                </div>

                <!-- Client Selection (Select2) -->
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-semibold text-dark">
                        Client Code / Client Name <span class="text-danger">*</span>
                    </label>
                    <select name="client_id" id="client_id" class="form-select select2-client @error('client_id') is-invalid @enderror" required>
                        <option value="">-- Select Client --</option>
                        @foreach($clientsList as $client)
                            <option value="{{ $client->id }}" 
                                    data-code="{{ $client->client_code }}"
                                    data-phone="{{ $client->phone }}"
                                    data-site-address="{{ $client->site_address ?? $client->address ?? '' }}"
                                    data-billing-address="{{ $client->permanent_address ?? $client->address ?? '' }}"
                                    {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->client_code ? '['.$client->client_code.'] ' : '' }}{{ $client->name }} {{ $client->phone ? '('.$client->phone.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="err_client_id">
                        @error('client_id') {{ $message }} @else The Client field is required. @enderror
                    </div>
                </div>

                <!-- Tonnage Rate Checkbox & Input -->
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded bg-light h-100">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   role="switch" 
                                   name="is_tonnage_rate_used" 
                                   id="is_tonnage_rate_used" 
                                   value="1" 
                                   {{ old('is_tonnage_rate_used') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark small" for="is_tonnage_rate_used">
                                Used Tonnage Rate
                            </label>
                        </div>
                        <div id="tonnageRateWrapper" style="{{ old('is_tonnage_rate_used') ? '' : 'opacity: 0.5; pointer-events: none;' }}">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white fw-bold">₹</span>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       name="tonnage_rate" 
                                       id="tonnage_rate" 
                                       class="form-control font-monospace text-end" 
                                       placeholder="0.00" 
                                       value="{{ old('tonnage_rate', '0.00') }}">
                                <span class="input-group-text bg-white small text-muted">/ Ton</span>
                            </div>
                            <div class="form-text small text-muted mt-1">Applies tonnage pricing mode across shuttering items.</div>
                        </div>
                    </div>
                </div>

                <!-- Validity Period Checkbox & Dates -->
                <div class="col-12 col-md-5">
                    <div class="p-3 border rounded bg-light h-100">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   role="switch" 
                                   name="has_validity" 
                                   id="has_validity" 
                                   value="1" 
                                   {{ old('has_validity') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark small" for="has_validity">
                                Work Order Validity Period
                            </label>
                        </div>
                        <div class="row g-2" id="validityWrapper" style="{{ old('has_validity') ? '' : 'opacity: 0.5; pointer-events: none;' }}">
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1">From Date</label>
                                <input type="date" 
                                       name="validity_from_date" 
                                       id="validity_from_date" 
                                       class="form-control form-control-sm font-monospace" 
                                       value="{{ old('validity_from_date', $defaultDate) }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1">To Date</label>
                                <input type="date" 
                                       name="validity_to_date" 
                                       id="validity_to_date" 
                                       class="form-control form-control-sm font-monospace" 
                                       value="{{ old('validity_to_date', $defaultDate) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Client SO No -->
                <div class="col-12 col-md-3">
                    <div class="p-3 border rounded bg-light h-100">
                        <label class="form-label small fw-semibold text-dark">Client So.No</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="bi bi-tag"></i></span>
                            <input type="text" 
                                   name="client_so_no" 
                                   id="client_so_no" 
                                   class="form-control font-monospace" 
                                   placeholder="Client Order Ref #" 
                                   value="{{ old('client_so_no') }}">
                        </div>
                        <div class="form-text small text-muted mt-1">External client reference number.</div>
                    </div>
                </div>
            </div>

            <!-- Address Row -->
            <div class="row g-3 mt-1">
                <!-- Site Address -->
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded h-100" style="background-color: #f0fdfa; border-color: #ccfbf1 !important;">
                        <label class="form-label small fw-bold text-dark d-flex align-items-center gap-1">
                            <i class="bi bi-geo-alt text-teal"></i> Site Address
                        </label>
                        <textarea name="site_address" 
                                  id="site_address" 
                                  rows="2" 
                                  class="form-control small" 
                                  placeholder="Client Site Delivery Location">{{ old('site_address') }}</textarea>
                    </div>
                </div>

                <!-- Billing Address -->
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded h-100" style="background-color: #f0fdf4; border-color: #dcfce7 !important;">
                        <label class="form-label small fw-bold text-dark d-flex align-items-center gap-1">
                            <i class="bi bi-receipt text-success"></i> Billing Address
                        </label>
                        <textarea name="billing_address" 
                                  id="billing_address" 
                                  rows="2" 
                                  class="form-control small" 
                                  placeholder="Corporate / Tax Invoicing Address">{{ old('billing_address') }}</textarea>
                    </div>
                </div>

                <!-- Manual Address Toggle & Textarea -->
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded h-100" style="background-color: #f8fafc;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label small fw-bold text-dark mb-0 d-flex align-items-center gap-1">
                                <i class="bi bi-pencil-square text-secondary"></i> Manual Address
                            </label>
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="is_manual_address" 
                                       id="is_manual_address" 
                                       value="1" 
                                       {{ old('is_manual_address') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="is_manual_address">Enable</label>
                            </div>
                        </div>
                        <textarea name="manual_address" 
                                  id="manual_address" 
                                  rows="2" 
                                  class="form-control small" 
                                  placeholder="Custom manual address override..." 
                                  {{ old('is_manual_address') ? '' : 'readonly' }}>{{ old('manual_address') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Counters & Action Pill Bar -->
    <div class="card card-erp shadow-sm border-0 mb-3 bg-white">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <ul class="nav nav-pills" id="woTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2 fw-semibold d-flex align-items-center gap-2" 
                            id="items-tab" 
                            data-bs-toggle="pill" 
                            data-bs-target="#tab-items" 
                            type="button" 
                            role="tab" 
                            aria-controls="tab-items" 
                            aria-selected="true">
                        <i class="bi bi-list-check"></i>
                        <span>1. Line Items Table</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-semibold d-flex align-items-center gap-2" 
                            id="description-tab" 
                            data-bs-toggle="pill" 
                            data-bs-target="#tab-description" 
                            type="button" 
                            role="tab" 
                            aria-controls="tab-description" 
                            aria-selected="false">
                        <i class="bi bi-file-text"></i>
                        <span>2. Item Description</span>
                    </button>
                </li>
            </ul>

            <!-- Dynamic Table Summary Pills -->
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="badge bg-secondary-subtle text-secondary border border-secondary-subtle badge-pill-stat">
                    <span>Items: </span><strong id="lblTotalItems" class="font-monospace fs-6">0</strong>
                </div>
                <div class="badge bg-info-subtle text-info border border-info-subtle badge-pill-stat">
                    <span>Total Qty: </span><strong id="lblTotalQty" class="font-monospace fs-6">0.00</strong>
                </div>
                <div class="badge bg-secondary-subtle text-dark border badge-pill-stat">
                    <span>Total: </span><strong id="lblTotalAmount" class="font-monospace fs-6">₹0.00</strong>
                </div>
                <div class="badge bg-warning-subtle text-warning border border-warning-subtle badge-pill-stat">
                    <span id="lblGstRateText">{{ old('gst_rate', 18) }}% GST: </span><strong id="lblGstAmount" class="font-monospace fs-6">₹0.00</strong>
                </div>
                <div class="badge bg-success-subtle text-success border border-success-subtle badge-pill-stat">
                    <span>Final Total: </span><strong id="lblFinalTotal" class="font-monospace fs-6">₹0.00</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Contents Container -->
    <div class="tab-content" id="woTabContent">
        <!-- TAB 1: ITEMS TABLE -->
        <div class="tab-pane fade show active" id="tab-items" role="tabpanel" aria-labelledby="items-tab">
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-table text-primary"></i> Line Items &amp; Agreed Rates
                    </h6>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill d-flex align-items-center gap-1" id="btnAddRowTop">
                        <i class="bi bi-plus-circle"></i> Add Item Row
                    </button>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0 table-wo-items" id="itemsTable">
                            <thead>
                                <tr>
                                    <th style="width: 50px;" class="text-center">S.No</th>
                                    <th>Item Name</th>
                                    <th style="width: 110px;" class="text-end">Days</th>
                                    <th style="width: 170px;">Item Code</th>
                                    <th style="width: 125px;" class="text-end">Qty</th>
                                    <th style="width: 145px;" class="text-end">Hire Rate (₹)</th>
                                    <th style="width: 155px;" class="text-end">Amount (₹)</th>
                                    <th style="width: 60px;" class="text-center">
                                        <button type="button" class="btn btn-success btn-sm rounded-circle p-0 d-inline-flex align-items-center justify-content-center" id="btnAddRow" style="width: 28px; height: 28px;" title="Add Row">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="itemsTableBody">
                                <!-- Dynamic Rows will be inserted here -->
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="text-end fw-bold text-uppercase small text-muted">Total Quantity:</td>
                                    <td class="text-end font-monospace fw-bold fs-6" id="tfootTotalQty">0.00</td>
                                    <td class="text-end fw-bold text-uppercase small text-muted">Total:</td>
                                    <td class="text-end font-monospace fw-bold text-primary fs-6" id="tfootTotalAmount">₹0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill d-flex align-items-center gap-1" id="btnAddRowBottom">
                            <i class="bi bi-plus-circle"></i> Add Item Row
                        </button>
                        <div class="text-muted small">
                            * Required: At least one line item with valid Code, Quantity &gt; 0, and Hire Rate &ge; 0.
                        </div>
                    </div>

                    <!-- Total, Editable GST, and Final Total Summary Box -->
                    <div class="row justify-content-end mt-4">
                        <div class="col-12 col-md-5 col-lg-4">
                            <div class="card border border-light-subtle shadow-sm rounded-3 bg-light">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted small fw-semibold">Total:</span>
                                        <span class="fw-bold font-monospace text-dark fs-6" id="summaryTotal">₹0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                                        <div class="input-group input-group-sm" style="width: 118px;">
                                            <input type="number"
                                                   step="0.01"
                                                   min="0"
                                                   max="100"
                                                   name="gst_rate"
                                                   id="inputGstRate"
                                                   class="form-control form-control-sm font-monospace text-end @error('gst_rate') is-invalid @enderror"
                                                   value="{{ old('gst_rate', 18) }}"
                                                   aria-label="GST Rate Percentage">
                                            <span class="input-group-text bg-white text-muted small fw-semibold px-2">% GST</span>
                                        </div>
                                        <span class="fw-bold font-monospace text-secondary fs-6" id="summaryGst">₹0.00</span>
                                    </div>
                                    <hr class="my-2 border-secondary-subtle">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">Final Total:</span>
                                        <span class="fw-bold font-monospace text-primary fs-5" id="summaryFinalTotal">₹0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="total" id="inputTotal" value="{{ old('total', 0) }}">
                    <input type="hidden" name="gst_amount" id="inputGstAmount" value="{{ old('gst_amount', 0) }}">
                    <input type="hidden" name="final_total" id="inputFinalTotal" value="{{ old('final_total', 0) }}">
                </div>
            </div>

            <!-- Tab 1 Navigation Action Bar -->
            <div class="card card-erp shadow-sm border-0 mb-4 bg-white">
                <div class="card-body p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a href="{{ route('admin.work-orders.index') }}" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-pill">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </a>
                    <button type="button" class="btn btn-primary-erp btn-sm px-4 py-2 rounded-pill shadow-sm btn-next-tab" data-next="#description-tab">
                        <span>Next: Item Description</span> <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 2: ITEM DESCRIPTION -->
        <div class="tab-pane fade" id="tab-description" role="tabpanel" aria-labelledby="description-tab">
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text text-primary"></i> Item Description
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small mb-1">
                            Item Description
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="8" 
                                  class="form-control" 
                                  placeholder="Enter item description, specifications, or remarks...">{{ old('description') }}</textarea>
                        <div class="form-text small text-muted mt-2">
                            This item description will appear in the printed Work Order agreement voucher.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2 Bottom Navigation & Save Action Bar -->
            <div class="card card-erp shadow-sm border-0 mb-4 bg-white">
                <div class="card-body p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-pill btn-prev-tab" data-prev="#items-tab">
                        <i class="bi bi-arrow-left me-1"></i> Previous: Items Table
                    </button>
                    <button type="submit" class="btn btn-success btn-sm px-5 py-2 rounded-pill shadow d-flex align-items-center gap-2" id="btnSubmitWorkOrder">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span class="fs-6 fw-bold">Save Work Order</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Available items database for dynamic dropdowns
        const availableItems = @json($itemsList);

        let rowIndex = 0;

        function renderRow(idx, item = {}) {
            let optionsHtml = '<option value="">-- Select Item Name --</option>';
            availableItems.forEach(i => {
                const selected = (item.item_id && item.item_id == i.id) || (item.item_code && item.item_code === i.item_code) ? 'selected' : '';
                optionsHtml += `<option value="${i.id}" data-code="${i.item_code}" data-name="${i.name}" data-price="${i.unit_price || 0}" ${selected}>${i.name} (${i.item_code})</option>`;
            });

            const daysVal = item.days !== undefined ? item.days : 1;
            const qtyVal = item.quantity !== undefined ? item.quantity : '0.00';
            const rateVal = item.hire_rate !== undefined && item.hire_rate !== null && item.hire_rate !== '' ? item.hire_rate : '0';
            const amountVal = item.amount !== undefined ? item.amount : '0.00';

            return `
                <tr id="row_${idx}" class="item-row" data-index="${idx}">
                    <td class="text-center font-monospace row-sno text-muted">${idx + 1}</td>
                    <td>
                        <select class="form-select form-select-sm row-item-select select2-item">
                            ${optionsHtml}
                        </select>
                        <input type="hidden" name="items[${idx}][item_name]" class="row-item-name" value="${item.item_name || ''}">
                        <input type="hidden" name="items[${idx}][item_id]" class="row-item-id" value="${item.item_id || ''}">
                        <div class="invalid-feedback">The Item Name field is required.</div>
                    </td>
                    <td>
                        <input type="number" 
                               step="1" 
                               min="1" 
                               name="items[${idx}][days]" 
                               class="form-control form-control-sm font-monospace text-end row-days" 
                               placeholder="1" 
                               value="${daysVal}" 
                               required>
                        <div class="invalid-feedback">Days required.</div>
                    </td>
                    <td>
                        <input type="text" 
                               name="items[${idx}][item_code]" 
                               class="form-control form-control-sm font-monospace bg-light row-item-code" 
                               placeholder="Auto-fetched" 
                               value="${item.item_code || ''}" 
                               readonly
                               tabindex="-1"
                               required>
                        <div class="invalid-feedback">The Item Code field is required.</div>
                    </td>
                    <td>
                        <input type="number" 
                               step="0.01" 
                               min="0.01" 
                               name="items[${idx}][quantity]" 
                               class="form-control form-control-sm font-monospace text-end row-quantity" 
                               placeholder="0.00" 
                               value="${qtyVal}" 
                               required>
                        <div class="invalid-feedback">The Quantity field is required.</div>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted">₹</span>
                            <input type="number" 
                                   step="0.01" 
                                   min="0" 
                                   name="items[${idx}][hire_rate]" 
                                   class="form-control form-control-sm font-monospace text-end row-hire-rate" 
                                   placeholder="0.00" 
                                   value="${rateVal}" 
                                   required>
                        </div>
                        <div class="invalid-feedback">The Hire Rate field is required.</div>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted">₹</span>
                            <input type="number" 
                                   step="0.01" 
                                   min="0" 
                                   name="items[${idx}][amount]" 
                                   class="form-control form-control-sm font-monospace text-end bg-light row-amount" 
                                   placeholder="0.00" 
                                   value="${amountVal}" 
                                   readonly>
                        </div>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm p-0 rounded-circle d-inline-flex align-items-center justify-content-center btn-remove-row" style="width: 26px; height: 26px;" title="Remove Row">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }

        function reindexRows() {
            $('#itemsTableBody tr').each(function(i) {
                $(this).find('.row-sno').text(i + 1);
            });
            calculateTotals();
        }

        function calculateTotals() {
            let totalQty = 0;
            let totalAmount = 0;
            let count = 0;

            $('#itemsTableBody tr').each(function() {
                const days = parseFloat($(this).find('.row-days').val()) || 0;
                const effectiveDays = days > 0 ? days : 1;
                const qty = parseFloat($(this).find('.row-quantity').val()) || 0;
                const rate = parseFloat($(this).find('.row-hire-rate').val()) || 0;

                const rowAmt = (qty * effectiveDays * rate);
                $(this).find('.row-amount').val(rowAmt.toFixed(2));

                if ($(this).find('.row-item-code').val().trim() || qty > 0 || rate > 0) {
                    count++;
                }
                totalQty += qty;
                totalAmount += rowAmt;
            });

            let gstRate = parseFloat($('#inputGstRate').val());
            if (isNaN(gstRate) || gstRate < 0) {
                gstRate = 0;
            } else if (gstRate > 100) {
                gstRate = 100;
            }
            const gstRateLabel = Number.isInteger(gstRate) ? gstRate.toString() : parseFloat(gstRate.toFixed(2)).toString();
            const gstAmount = totalAmount * (gstRate / 100);
            const finalTotal = totalAmount + gstAmount;

            $('#lblTotalItems').text(count);
            $('#lblTotalQty').text(totalQty.toFixed(2));
            $('#lblTotalAmount').text('₹' + totalAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#lblGstRateText').text(gstRateLabel + '% GST: ');
            $('#lblGstAmount').text('₹' + gstAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#lblFinalTotal').text('₹' + finalTotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));

            $('#tfootTotalQty').text(totalQty.toFixed(2));
            $('#tfootTotalAmount').text('₹' + totalAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));

            $('#summaryTotal').text('₹' + totalAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#summaryGst').text('₹' + gstAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#summaryFinalTotal').text('₹' + finalTotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));

            $('#inputTotal').val(totalAmount.toFixed(2));
            $('#inputGstAmount').val(gstAmount.toFixed(2));
            $('#inputFinalTotal').val(finalTotal.toFixed(2));
        }

        function addNewRow(item = {}) {
            const html = renderRow(rowIndex, item);
            $('#itemsTableBody').append(html);

            const $newRow = $(`#row_${rowIndex}`);
            $newRow.find('.select2-item').select2({
                placeholder: "-- Select Item --",
                width: '100%',
                dropdownAutoWidth: true
            });

            rowIndex++;
            reindexRows();
        }

        $(document).ready(function() {
            // Initialize Client Select2
            $('#client_id').select2({
                placeholder: "-- Select Client --",
                width: '100%'
            });

            // Client change event: auto populate Site Address & Billing Address
            $('#client_id').on('change', function() {
                const selectedOpt = $(this).find(':selected');
                const site = selectedOpt.data('site-address') || '';
                const billing = selectedOpt.data('billing-address') || '';

                if (!$('#is_manual_address').is(':checked')) {
                    if (site && !$('#site_address').val()) {
                        $('#site_address').val(site);
                    }
                    if (billing && !$('#billing_address').val()) {
                        $('#billing_address').val(billing);
                    }
                }
                $(this).removeClass('is-invalid');
            });

            // Tonnage rate toggle
            $('#is_tonnage_rate_used').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#tonnageRateWrapper').css({'opacity': '1', 'pointer-events': 'auto'});
                    $('#tonnage_rate').focus();
                } else {
                    $('#tonnageRateWrapper').css({'opacity': '0.5', 'pointer-events': 'none'});
                }
            });

            // Validity toggle
            $('#has_validity').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#validityWrapper').css({'opacity': '1', 'pointer-events': 'auto'});
                } else {
                    $('#validityWrapper').css({'opacity': '0.5', 'pointer-events': 'none'});
                }
            });

            // Manual Address toggle
            $('#is_manual_address').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#manual_address').prop('readonly', false).focus();
                } else {
                    $('#manual_address').prop('readonly', true);
                }
            });

            // Row add buttons
            $('#btnAddRow, #btnAddRowBottom').on('click', function() {
                addNewRow();
            });

            // Row remove
            $(document).on('click', '.btn-remove-row', function() {
                if ($('#itemsTableBody tr').length <= 1) {
                    // Reset single row instead of deleting all
                    const $row = $(this).closest('tr');
                    $row.find('.row-item-id').val('');
                    $row.find('.row-item-code').val('');
                    $row.find('.row-item-name').val('');
                    $row.find('.select2-item').val('').trigger('change');
                    $row.find('.row-days').val('1');
                    $row.find('.row-quantity').val('0.00');
                    $row.find('.row-hire-rate').val('0.00');
                    $row.find('.row-amount').val('0.00');
                    reindexRows();
                    return;
                }
                $(this).closest('tr').remove();
                reindexRows();
            });

            // Item select change in table
            $(document).on('change', '.select2-item', function() {
                const $row = $(this).closest('tr');
                const selected = $(this).find(':selected');
                const code = selected.data('code') || '';
                const name = selected.data('name') || '';
                const itemId = $(this).val();

                $row.find('.row-item-id').val(itemId);
                $row.find('.row-item-code').val(code).removeClass('is-invalid');
                $row.find('.row-item-name').val(name).removeClass('is-invalid');
                if ($row.find('.row-hire-rate').val() === '') {
                    $row.find('.row-hire-rate').val('0');
                }
                calculateTotals();
            });

            // Code input change: auto find in select2
            $(document).on('blur', '.row-item-code', function() {
                const codeVal = $(this).val().trim().toUpperCase();
                const $row = $(this).closest('tr');
                if (!codeVal) return;

                const match = availableItems.find(i => i.item_code.toUpperCase() === codeVal);
                if (match) {
                    $row.find('.row-item-id').val(match.id);
                    $row.find('.row-item-name').val(match.name);
                    $row.find('.select2-item').val(match.id).trigger('change');
                    $(this).removeClass('is-invalid');
                }
            });

            // Quantity, Hire Rate and Days changes
            $(document).on('input', '.row-quantity, .row-hire-rate, .row-days', function() {
                if (parseFloat($(this).val()) > 0) {
                    $(this).removeClass('is-invalid');
                }
                calculateTotals();
            });

            // Editable GST rate changes
            $(document).on('input change', '#inputGstRate', function() {
                $(this).removeClass('is-invalid');
                calculateTotals();
            });

            $(document).on('blur', '#inputGstRate', function() {
                const rawVal = $(this).val().trim();
                let parsed = parseFloat(rawVal);
                if (rawVal === '' || isNaN(parsed) || parsed < 0) {
                    $(this).val('0');
                } else if (parsed > 100) {
                    $(this).val('100');
                }
                calculateTotals();
            });

            // Real-time error clearing for main inputs
            $('#work_order_no, #date, #godown').on('input change', function() {
                if ($(this).val().trim() !== '') {
                    $(this).removeClass('is-invalid');
                }
            });

            // Seed initial rows
            @if(old('items'))
                const oldItems = @json(old('items'));
                oldItems.forEach(item => addNewRow(item));
            @else
                addNewRow();
                addNewRow();
                addNewRow();
            @endif

            // Validation function for Items Table step
            function validateItemsTab() {
                let isValid = true;

                // Validate main fields
                const woNo = $('#work_order_no').val().trim();
                if (!woNo) {
                    $('#work_order_no').addClass('is-invalid');
                    isValid = false;
                }

                const dateVal = $('#date').val().trim();
                if (!dateVal) {
                    $('#date').addClass('is-invalid');
                    isValid = false;
                }

                const clientId = $('#client_id').val();
                if (!clientId) {
                    $('#client_id').addClass('is-invalid');
                    isValid = false;
                }

                // Validate at least one row has valid data
                let hasValidRow = false;
                $('#itemsTableBody tr').each(function() {
                    const code = $(this).find('.row-item-code').val().trim();
                    const qty = parseFloat($(this).find('.row-quantity').val()) || 0;
                    const rate = parseFloat($(this).find('.row-hire-rate').val()) || 0;

                    if (code !== '' || qty > 0 || rate > 0) {
                        if (!code) {
                            $(this).find('.row-item-code').addClass('is-invalid');
                            isValid = false;
                        }
                        if (qty <= 0) {
                            $(this).find('.row-quantity').addClass('is-invalid');
                            isValid = false;
                        }
                        if (code && qty > 0) {
                            hasValidRow = true;
                        }
                    }
                });

                if (!hasValidRow) {
                    const $firstRow = $('#itemsTableBody tr:first');
                    $firstRow.find('.row-item-code').addClass('is-invalid');
                    $firstRow.find('.row-quantity').addClass('is-invalid');
                    $('#items-tab').tab('show');
                    isValid = false;
                }

                if (!isValid) {
                    const $firstInvalid = $('.is-invalid:first');
                    if ($firstInvalid.length) {
                        $('html, body').animate({
                            scrollTop: $firstInvalid.offset().top - 120
                        }, 300);
                    }
                }

                return isValid;
            }

            // Add row via top button
            $('#btnAddRowTop').on('click', function() {
                addRow();
            });

            // Next Step: Advance from Items Table to Description
            $('.btn-next-tab').on('click', function() {
                if (validateItemsTab()) {
                    const nextTabSelector = $(this).data('next') || '#description-tab';
                    const descTabTrigger = document.querySelector(nextTabSelector);
                    if (descTabTrigger) {
                        bootstrap.Tab.getOrCreateInstance(descTabTrigger).show();
                        $('html, body').animate({
                            scrollTop: $('#woTabs').offset().top - 80
                        }, 200);
                        $('#description').focus();
                    }
                }
            });

            // Previous Step: Go back to Items Table
            $('.btn-prev-tab').on('click', function() {
                const prevTabSelector = $(this).data('prev') || '#items-tab';
                const itemsTabTrigger = document.querySelector(prevTabSelector);
                if (itemsTabTrigger) {
                    bootstrap.Tab.getOrCreateInstance(itemsTabTrigger).show();
                    $('html, body').animate({
                        scrollTop: $('#woTabs').offset().top - 80
                    }, 200);
                }
            });

            // Form Submit Validation
            $('#workOrderForm').on('submit', function(e) {
                if (!validateItemsTab()) {
                    e.preventDefault();
                    const itemsTabTrigger = document.querySelector('#items-tab');
                    if (itemsTabTrigger) {
                        bootstrap.Tab.getOrCreateInstance(itemsTabTrigger).show();
                    }
                }
            });
        });
    </script>
@endpush
