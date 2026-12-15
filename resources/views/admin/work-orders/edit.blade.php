@extends('layouts.admin')

@section('title', 'Edit Work Order #' . $workOrder->work_order_no)
@section('page_title', 'Edit Work Order')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.work-orders.index') }}">Work Orders</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit #{{ $workOrder->work_order_no }}</li>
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
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #dc3545 !important;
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
<form action="{{ route('admin.work-orders.update', $workOrder) }}" method="POST" id="workOrderForm" novalidate>
    @csrf
    @method('PUT')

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
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="mb-0 fw-bold text-white">Edit Work Order: #{{ $workOrder->work_order_no }}</h5>
                        <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">Edit Mode</span>
                    </div>
                    <div class="small text-white-50">Godown: {{ $workOrder->godown }} | Status: {{ $workOrder->status }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.work-orders.create') }}" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-plus-circle"></i> New
                </a>
                <button type="submit" class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm" id="btnUpdateWorkOrderTop">
                    <i class="bi bi-check2-circle"></i> Update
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
                               value="{{ old('work_order_no', $workOrder->work_order_no) }}" 
                               required>
                    </div>
                    <div class="invalid-feedback">The Work Order No field is required.</div>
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
                               value="{{ old('date', $workOrder->date?->format('Y-m-d')) }}" 
                               required>
                    </div>
                    <div class="invalid-feedback">The Date field is required.</div>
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
                                <option value="{{ $g->name }}" {{ old('godown', $workOrder->godown) == $g->name ? 'selected' : '' }}>
                                    {{ $g->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="invalid-feedback">The Godown field is required.</div>
                </div>

                <!-- Client Selection -->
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
                                    {{ old('client_id', $workOrder->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->client_code ? '['.$client->client_code.'] ' : '' }}{{ $client->name }} {{ $client->phone ? '('.$client->phone.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">The Client field is required.</div>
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
                                   {{ old('is_tonnage_rate_used', $workOrder->is_tonnage_rate_used) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark small" for="is_tonnage_rate_used">
                                Used Tonnage Rate
                            </label>
                        </div>
                        <div id="tonnageRateWrapper" style="{{ old('is_tonnage_rate_used', $workOrder->is_tonnage_rate_used) ? '' : 'opacity: 0.5; pointer-events: none;' }}">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white fw-bold">₹</span>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       name="tonnage_rate" 
                                       id="tonnage_rate" 
                                       class="form-control font-monospace text-end" 
                                       placeholder="0.00" 
                                       value="{{ old('tonnage_rate', $workOrder->tonnage_rate) }}">
                                <span class="input-group-text bg-white small text-muted">/ Ton</span>
                            </div>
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
                                   {{ old('has_validity', $workOrder->has_validity) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark small" for="has_validity">
                                Work Order Validity Period
                            </label>
                        </div>
                        <div class="row g-2" id="validityWrapper" style="{{ old('has_validity', $workOrder->has_validity) ? '' : 'opacity: 0.5; pointer-events: none;' }}">
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1">From Date</label>
                                <input type="date" 
                                       name="validity_from_date" 
                                       id="validity_from_date" 
                                       class="form-control form-control-sm font-monospace" 
                                       value="{{ old('validity_from_date', $workOrder->validity_from_date?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1">To Date</label>
                                <input type="date" 
                                       name="validity_to_date" 
                                       id="validity_to_date" 
                                       class="form-control form-control-sm font-monospace" 
                                       value="{{ old('validity_to_date', $workOrder->validity_to_date?->format('Y-m-d')) }}">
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
                                   value="{{ old('client_so_no', $workOrder->client_so_no) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Row -->
            <div class="row g-3 mt-1">
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded h-100" style="background-color: #f0fdfa; border-color: #ccfbf1 !important;">
                        <label class="form-label small fw-bold text-dark d-flex align-items-center gap-1">
                            <i class="bi bi-geo-alt text-teal"></i> Site Address
                        </label>
                        <textarea name="site_address" 
                                  id="site_address" 
                                  rows="2" 
                                  class="form-control small" 
                                  placeholder="Client Site Delivery Location">{{ old('site_address', $workOrder->site_address) }}</textarea>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded h-100" style="background-color: #f0fdf4; border-color: #dcfce7 !important;">
                        <label class="form-label small fw-bold text-dark d-flex align-items-center gap-1">
                            <i class="bi bi-receipt text-success"></i> Billing Address
                        </label>
                        <textarea name="billing_address" 
                                  id="billing_address" 
                                  rows="2" 
                                  class="form-control small" 
                                  placeholder="Corporate / Tax Invoicing Address">{{ old('billing_address', $workOrder->billing_address) }}</textarea>
                    </div>
                </div>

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
                                       {{ old('is_manual_address', $workOrder->is_manual_address) ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="is_manual_address">Enable</label>
                            </div>
                        </div>
                        <textarea name="manual_address" 
                                  id="manual_address" 
                                  rows="2" 
                                  class="form-control small" 
                                  placeholder="Custom manual address override..." 
                                  {{ old('is_manual_address', $workOrder->is_manual_address) ? '' : 'readonly' }}>{{ old('manual_address', $workOrder->manual_address) }}</textarea>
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
                    <span id="lblGstRateText">{{ old('gst_rate', $workOrder->gst_rate_label) }}% GST: </span><strong id="lblGstAmount" class="font-monospace fs-6">₹0.00</strong>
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
                                <!-- Populated via script -->
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="text-end fw-bold text-uppercase small text-muted">Total Quantity:</td>
                                    <td class="text-end font-monospace fw-bold fs-6" id="tfootTotalQty">{{ number_format($workOrder->total_quantity, 2) }}</td>
                                    <td class="text-end fw-bold text-uppercase small text-muted">Total:</td>
                                    <td class="text-end font-monospace fw-bold text-primary fs-6" id="tfootTotalAmount">₹{{ number_format($workOrder->total_calculated, 2) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill d-flex align-items-center gap-1" id="btnAddRowBottom">
                            <i class="bi bi-plus-circle"></i> Add Item Row
                        </button>
                    </div>

                    <!-- Total, Editable GST, and Final Total Summary Box -->
                    <div class="row justify-content-end mt-4">
                        <div class="col-12 col-md-5 col-lg-4">
                            <div class="card border border-light-subtle shadow-sm rounded-3 bg-light">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted small fw-semibold">Total:</span>
                                        <span class="fw-bold font-monospace text-dark fs-6" id="summaryTotal">₹{{ number_format($workOrder->total_calculated, 2) }}</span>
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
                                                   value="{{ old('gst_rate', $workOrder->gst_rate_label) }}"
                                                   aria-label="GST Rate Percentage">
                                            <span class="input-group-text bg-white text-muted small fw-semibold px-2">% GST</span>
                                        </div>
                                        <span class="fw-bold font-monospace text-secondary fs-6" id="summaryGst">₹{{ number_format($workOrder->gst_amount_calculated, 2) }}</span>
                                    </div>
                                    <hr class="my-2 border-secondary-subtle">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">Final Total:</span>
                                        <span class="fw-bold font-monospace text-primary fs-5" id="summaryFinalTotal">₹{{ number_format($workOrder->final_total_calculated, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="total" id="inputTotal" value="{{ old('total', $workOrder->total) }}">
                    <input type="hidden" name="gst_amount" id="inputGstAmount" value="{{ old('gst_amount', $workOrder->gst_amount) }}">
                    <input type="hidden" name="final_total" id="inputFinalTotal" value="{{ old('final_total', $workOrder->final_total) }}">
                </div>
            </div>

            <!-- Tab 1 Navigation Action Bar -->
            <div class="card card-erp shadow-sm border-0 mb-4 bg-white">
                <div class="card-body p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a href="{{ route('admin.work-orders.show', $workOrder) }}" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-pill">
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
                                  placeholder="Enter item description, specifications, or remarks...">{{ old('description', $workOrder->description) }}</textarea>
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
                        <span class="fs-6 fw-bold">Update Work Order</span>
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
            $('#client_id').select2({
                placeholder: "-- Select Client --",
                width: '100%'
            });

            $('#client_id').on('change', function() {
                $(this).removeClass('is-invalid');
            });

            $('#is_tonnage_rate_used').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#tonnageRateWrapper').css({'opacity': '1', 'pointer-events': 'auto'});
                    $('#tonnage_rate').focus();
                } else {
                    $('#tonnageRateWrapper').css({'opacity': '0.5', 'pointer-events': 'none'});
                }
            });

            $('#has_validity').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#validityWrapper').css({'opacity': '1', 'pointer-events': 'auto'});
                } else {
                    $('#validityWrapper').css({'opacity': '0.5', 'pointer-events': 'none'});
                }
            });

            $('#is_manual_address').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#manual_address').prop('readonly', false).focus();
                } else {
                    $('#manual_address').prop('readonly', true);
                }
            });

            $('#btnAddRow, #btnAddRowBottom').on('click', function() {
                addNewRow();
            });

            $(document).on('click', '.btn-remove-row', function() {
                if ($('#itemsTableBody tr').length <= 1) {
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

            // Populate existing work order items
            const existingItems = @json(old('items', $workOrder->items));
            if (existingItems && existingItems.length > 0) {
                existingItems.forEach(item => addNewRow(item));
            } else {
                addNewRow();
            }

            // Validation function for Items Table step
            function validateItemsTab() {
                let isValid = true;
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
