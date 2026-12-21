@extends('layouts.admin')

@section('title', 'Billing - Hire Charges & Invoices')
@section('page_title', 'Billing')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Finance</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.billing.index') }}">Billing</a></li>
    <li class="breadcrumb-item active" aria-current="page">New Bill</li>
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
    .table-billing .select2-container .select2-selection--single {
        height: 31px !important;
        min-height: 31px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.25rem !important;
        display: flex !important;
        align-items: center !important;
        font-size: 0.8125rem !important;
    }
    .table-billing .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 29px !important;
        font-size: 0.8125rem !important;
        padding-left: 0.5rem !important;
        color: #1e293b;
    }
    .table-billing .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 2px !important;
    }
    .table-billing .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 18px;
        font-size: 1rem;
        line-height: 29px;
    }
    .table-billing thead th {
        background-color: #1e293b !important;
        color: #f8fafc !important;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        vertical-align: middle;
        padding: 8px 10px;
    }
    .table-billing tbody td {
        vertical-align: middle;
        padding: 6px 8px;
    }
    .badge-pill-stat {
        font-size: 0.85rem;
        padding: 6px 14px;
        border-radius: 9999px;
    }
    /* Select2 is-invalid styling matching Bootstrap 5 */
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
    .select2-container.is-invalid + .invalid-feedback,
    .is-invalid + .select2-container + .invalid-feedback,
    .select2-container.is-invalid ~ .invalid-feedback,
    .is-invalid ~ .invalid-feedback,
    .invalid-feedback.d-block,
    .row-item-feedback.d-block {
        display: block !important;
        color: #dc3545;
        font-size: 0.785rem;
        margin-top: 0.25rem;
    }
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc3545 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right calc(0.375em + 0.1875rem) center !important;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem) !important;
    }
    .invalid-feedback {
        font-size: 0.8125rem;
        color: #dc3545;
        margin-top: 0.25rem;
    }
</style>
@endpush

@section('content')
<form action="{{ route('admin.billing.store') }}" method="POST" id="billingForm" novalidate>
    @csrf

    <!-- Top Gradient Header Bar (Matching Issue & Receive Modules) -->
    <div class="card card-erp shadow-sm border-0 mb-3" style="background: linear-gradient(135deg, #1e3a5f 0%, #2b5282 100%);">
        <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-white text-primary p-2 d-inline-flex shadow-sm">
                    <i class="bi bi-receipt-cutoff fs-5"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">Billing ( {{ $godownsList->first()->name ?? 'SUMIT SHUTTERING STORE(GJ)' }} )</h5>
                    <div class="small text-white-50">Generate &amp; Manage Client Hire Charges, Period Rental &amp; Invoices</div>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-info btn-sm text-white d-flex align-items-center gap-1 shadow-sm" id="btnOpenReceiveBillingModal">
                    <i class="bi bi-box-arrow-in-down"></i> Generate From Receive Voucher
                </button>
                <button type="button" class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm" id="btnTopGenerateBill">
                    <i class="bi bi-magic"></i> Auto-Generate From Client Stock
                </button>
                <a href="{{ route('admin.billing.create') }}" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-plus-circle"></i> New
                </a>
                <a href="{{ route('admin.billing.index') }}" class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-x-circle"></i> Close
                </a>
                <a href="{{ route('admin.billing.index') }}" class="btn btn-warning btn-sm d-flex align-items-center gap-1 text-dark">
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
                            <label class="form-label small fw-semibold text-muted mb-1">Bill No <span class="text-danger">*</span></label>
                            <input type="text" name="bill_no" id="inputBillNo" class="form-control font-monospace fw-bold bg-light" value="{{ old('bill_no', $nextBillNo) }}" readonly>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Bill Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="inputDate" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $defaultDate) }}">
                            <div class="invalid-feedback">@error('date') {{ $message }} @else The Bill Date field is required. @enderror</div>
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-semibold text-muted mb-0">Client Code &amp; Name <span class="text-danger">*</span></label>
                                <span class="badge bg-primary-subtle text-primary small">Auto-fills Addresses</span>
                            </div>
                            <select name="client_id" id="clientSelect" class="form-select select2-basic @error('client_id') is-invalid @enderror">
                                <option value="">-- Search &amp; Select Client --</option>
                                @foreach($clientsList as $c)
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
                                @error('client_id') {{ $message }} @else The Client / Company Name field is required. @enderror
                            </div>
                        </div>

                        <!-- Rental Period From & To Dates -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Rental From Date <span class="text-danger">*</span></label>
                            <input type="date" name="from_date" id="inputFromDate" class="form-control font-monospace @error('from_date') is-invalid @enderror" value="{{ old('from_date', $defaultFromDate) }}">
                            <div class="invalid-feedback">@error('from_date') {{ $message }} @else The Rental From Date field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Rental To Date <span class="text-danger">*</span></label>
                            <input type="date" name="to_date" id="inputToDate" class="form-control font-monospace @error('to_date') is-invalid @enderror" value="{{ old('to_date', $defaultToDate) }}">
                            <div class="invalid-feedback">@error('to_date') {{ $message }} @else The Rental To Date field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Billing Code</label>
                            <input type="text" name="billing_code" id="inputBillingCode" class="form-control @error('billing_code') is-invalid @enderror" placeholder="Billing Code" value="{{ old('billing_code') }}">
                            <div class="invalid-feedback">@error('billing_code') {{ $message }} @else The Billing Code field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Sale Account <span class="text-danger">*</span></label>
                            <select name="sale_account" id="saleAccountSelect" class="form-select @error('sale_account') is-invalid @enderror">
                                <option value="HIRE CHARGES" {{ old('sale_account', 'HIRE CHARGES') == 'HIRE CHARGES' ? 'selected' : '' }}>HIRE CHARGES</option>
                                <option value="RENTAL SERVICE" {{ old('sale_account') == 'RENTAL SERVICE' ? 'selected' : '' }}>RENTAL SERVICE</option>
                                <option value="REPAIRING CHARGES" {{ old('sale_account') == 'REPAIRING CHARGES' ? 'selected' : '' }}>REPAIRING CHARGES</option>
                                <option value="OTHER SALES" {{ old('sale_account') == 'OTHER SALES' ? 'selected' : '' }}>OTHER SALES</option>
                            </select>
                            <div class="invalid-feedback">@error('sale_account') {{ $message }} @else The Sale Account field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Tax Category <span class="text-danger">*</span></label>
                            <select name="tax_category" id="taxCategorySelect" class="form-select @error('tax_category') is-invalid @enderror">
                                <option value="GST 18%" {{ old('tax_category', 'GST 18%') == 'GST 18%' ? 'selected' : '' }}>GST 18% (CGST 9% + SGST 9%)</option>
                                <option value="IGST 18%" {{ old('tax_category') == 'IGST 18%' ? 'selected' : '' }}>IGST 18% (Inter-State)</option>
                                <option value="GST 12%" {{ old('tax_category') == 'GST 12%' ? 'selected' : '' }}>GST 12% (CGST 6% + SGST 6%)</option>
                                <option value="GST 5%" {{ old('tax_category') == 'GST 5%' ? 'selected' : '' }}>GST 5% (CGST 2.5% + SGST 2.5%)</option>
                                <option value="RCM" {{ old('tax_category') == 'RCM' ? 'selected' : '' }}>Reverse Charge (RCM)</option>
                                <option value="Exempt" {{ old('tax_category') == 'Exempt' ? 'selected' : '' }}>Exempt / Non-GST</option>
                            </select>
                            <div class="invalid-feedback">@error('tax_category') {{ $message }} @else The Tax Category field is required. @enderror</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-semibold text-muted mb-0">Work Order No</label>
                                <span id="woStatusBadge" class="badge bg-light text-muted border" style="display: none; font-size: 0.7rem;"></span>
                            </div>
                            <div class="input-group">
                                <input type="text" 
                                       name="work_order_no" 
                                       id="inputWorkOrderNo" 
                                       list="woBillingDatalist" 
                                       class="form-control font-monospace @error('work_order_no') is-invalid @enderror" 
                                       placeholder="Auto-fetched or type manual WO#" 
                                       value="{{ old('work_order_no') }}" 
                                       autocomplete="off">
                                <button class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" 
                                        type="button" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false" 
                                        id="btnWoDropdown" 
                                        title="Select from client's work orders">
                                    <span class="visually-hidden">Toggle Dropdown</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow" id="woBillingDropdownMenu" style="max-height: 250px; overflow-y: auto;">
                                    <li><span class="dropdown-item-text text-muted small">Select a client first</span></li>
                                </ul>
                            </div>
                            <datalist id="woBillingDatalist"></datalist>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <div class="form-text text-muted small" id="woHelpText" style="font-size: 0.72rem;">
                                    Auto-fetched on client select, or enter manual Work Order #.
                                </div>
                            </div>
                            <div class="invalid-feedback">@error('work_order_no') {{ $message }} @else The Work Order No field is required. @enderror</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-muted mb-1">Dispatch Godown <span class="text-danger">*</span></label>
                            <select name="godown" id="godownSelect" class="form-select @error('godown') is-invalid @enderror">
                                @foreach($godownsList as $godown)
                                    <option value="{{ $godown->name }}" data-id="{{ $godown->id }}" {{ old('godown', $godownsList->first()?->name) == $godown->name ? 'selected' : '' }}>
                                        {{ $godown->name }} ({{ $godown->location }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="godown_id" id="godownIdInput" value="{{ old('godown_id', $godownsList->first()?->id) }}">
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
                                    <span class="small fw-bold text-success"><i class="bi bi-geo-alt me-1"></i> Site Address (Project Site) <span class="text-danger">*</span></span>
                                    <span class="badge bg-success-subtle text-success">Delivery / Site</span>
                                </div>
                                <textarea name="site_address" id="siteAddressInput" class="form-control form-control-sm bg-white @error('site_address') is-invalid @enderror" rows="4" placeholder="Site Address auto-fills upon client selection...">{{ old('site_address') }}</textarea>
                                <div class="invalid-feedback">@error('site_address') {{ $message }} @else The Site Address field is required. @enderror</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 bg-light rounded border h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold text-secondary"><i class="bi bi-building me-1"></i> Billing Address <span class="text-danger">*</span></span>
                                    <span class="badge bg-secondary-subtle text-secondary">Head Office</span>
                                </div>
                                <textarea name="billing_address" id="billingAddressInput" class="form-control form-control-sm bg-white @error('billing_address') is-invalid @enderror" rows="4" placeholder="Billing Address auto-fills upon client selection...">{{ old('billing_address') }}</textarea>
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
            <ul class="nav nav-pills" id="billingTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="items-tab" data-bs-toggle="pill" data-bs-target="#tab-items" type="button" role="tab" aria-selected="true">
                        <i class="bi bi-list-check"></i> 1. Line Items Table
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="charges-tab" data-bs-toggle="pill" data-bs-target="#tab-charges" type="button" role="tab" aria-selected="false">
                        <i class="bi bi-tools"></i> 2. Additional Charges &amp; Recovery
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="tax-tab" data-bs-toggle="pill" data-bs-target="#tab-tax" type="button" role="tab" aria-selected="false">
                        <i class="bi bi-calculator"></i> 3. Taxes, E-Invoice &amp; Settlement
                        <span class="badge bg-danger rounded-pill tab-error-badge d-none ms-1" style="font-size: 0.72rem;">0</span>
                    </button>
                </li>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="badge bg-success-subtle text-success border border-success-subtle badge-pill-stat">
                    <span>Total Qty: </span><strong class="font-monospace fs-6" id="statTotalQuantity">0.00</strong>
                </div>
                <div class="badge bg-info-subtle text-info border border-info-subtle badge-pill-stat">
                    <span>Days Ã— Qty: </span><strong class="font-monospace fs-6" id="statTotalDaysQty">0.00</strong>
                </div>
                <div class="badge bg-primary-subtle text-primary border border-primary-subtle badge-pill-stat">
                    <span>Hire Charges: </span><strong class="font-monospace fs-6" id="statTotalHireAmt">â‚¹0.00</strong>
                </div>
                <div class="badge bg-warning-subtle text-dark border border-warning badge-pill-stat">
                    <span>Net Amount: </span><strong class="font-monospace fs-6 text-dark" id="statNetAmt">â‚¹0.00</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Contents Container -->
    <div class="tab-content" id="billingTabContent">
        
        <!-- ==============================================
             TAB 1: HIRE BILLING LINE ITEMS TABLE
             ============================================== -->
        <div class="tab-pane fade show active" id="tab-items" role="tabpanel" aria-labelledby="items-tab">
            <div class="card card-erp shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-table text-primary me-2"></i>Hire Billing Line Items</h6>
                        <div class="small text-muted">Select items, rental date periods, quantities, and hire rates. Total days and amounts calculate automatically.</div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 shadow-sm" id="btnAddRow">
                        <i class="bi bi-plus-circle"></i> Add Line Item
                    </button>
                </div>

                <div class="card-body p-0">
                    <!-- Inline Feedback -->
                    <div id="tableItemErrorFeedback" class="alert alert-danger alert-sm py-2 px-3 m-3 mb-0 d-none d-flex align-items-center gap-2 small shadow-sm">
                        <i class="bi bi-exclamation-triangle-fill fs-6 text-danger"></i>
                        <span><strong>Items Required:</strong> Please select at least one item with a quantity and rate greater than zero.</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-billing align-middle mb-0" id="billingItemsTable">
                            <thead>
                                <tr>
                                    <th style="width: 42px;" class="text-center">S.No</th>
                                    <th style="min-width: 260px;">Description For Hire Charges (Item &amp; Slabs)</th>
                                    <th style="width: 115px;">GST SAC / Group</th>
                                    <th style="width: 125px;">From Date</th>
                                    <th style="width: 125px;">To Date</th>
                                    <th style="min-width: 115px;" class="text-end">Closing Qty *</th>
                                    <th style="min-width: 130px;" class="text-end">Number (Days Ã— Qty)</th>
                                    <th style="min-width: 115px;" class="text-end">Rate (â‚¹) *</th>
                                    <th style="min-width: 130px;" class="text-end">Base Amt (â‚¹)</th>
                                    <th style="min-width: 95px;" class="text-end">Dis %</th>
                                    <th style="min-width: 115px;" class="text-end">Dis Amt</th>
                                    <th style="min-width: 135px;" class="text-end">Total Amt (â‚¹)</th>
                                    <th style="width: 44px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="billingItemsBody">
                                <!-- Dynamic rows via JavaScript -->
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="5" class="text-end">Total Summary:</td>
                                    <td class="text-end font-monospace text-primary fs-6" id="tfootTotalQty">0.00</td>
                                    <td class="text-end font-monospace" id="tfootTotalDaysQty">0.00</td>
                                    <td></td>
                                    <td class="text-end font-monospace" id="tfootTotalBaseAmt">â‚¹0.00</td>
                                    <td></td>
                                    <td class="text-end font-monospace text-danger" id="tfootTotalDisAmt">â‚¹0.00</td>
                                    <td class="text-end font-monospace text-success fs-6" id="tfootTotalLineAmt">â‚¹0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Live Closing Balance Qty Summary Bar (Matches E-Invoice Balance Qty Block) -->
                    <div class="px-3 py-2 bg-light border-top small" id="liveBalanceQtyBar" style="display: none;">
                        <strong class="text-dark"><i class="bi bi-boxes text-primary me-1"></i> Balance Qty:</strong>
                        <span class="font-monospace text-muted" id="liveBalanceQtyText">â€”</span>
                    </div>
                </div>

                <!-- Sub-bar: Overall Discount Card -->
                <div class="card-footer bg-light p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" name="is_discount_enabled" value="1" id="chkDiscount">
                            <label class="form-check-label fw-semibold small text-dark" for="chkDiscount">Apply Overall Discount on Hire Charges</label>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm" style="width: 140px;">
                                <span class="input-group-text">â‚¹</span>
                                <input type="number" step="0.01" min="0" name="discount_amt" id="inputDiscountAmt" class="form-control text-end font-monospace" placeholder="0.00" value="0.00">
                            </div>
                            <span class="small text-muted fw-bold">OR</span>
                            <div class="input-group input-group-sm" style="width: 110px;">
                                <input type="number" step="0.01" min="0" max="100" name="discount_percent" id="inputDiscountPercent" class="form-control text-end font-monospace" placeholder="0" value="0">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>
                    <div class="font-monospace fw-bold text-dark fs-6">
                        Hire Charges (Net): <span class="text-success" id="displayNetHireCharges">â‚¹0.00</span>
                        <input type="hidden" name="hire_charges_before_discount" id="inputHireChargesBeforeDis" value="0.00">
                        <input type="hidden" name="total_hire_amt" id="inputTotalHireAmt" value="0.00">
                    </div>
                </div>
            </div>

            <!-- Tab 1 Navigation Controls -->
            <div class="card card-erp shadow-sm border-0 mb-4 bg-white">
                <div class="card-body p-3 d-flex justify-content-end">
                    <button type="button" class="btn btn-primary-erp btn-sm px-4 py-2 rounded-pill shadow-sm btn-next-tab" data-next="#charges-tab">
                        Next: Additional Charges &amp; Recovery <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- ==============================================
             TAB 2: ADDITIONAL CHARGES & RECOVERY
             ============================================== -->
        <div class="tab-pane fade" id="tab-charges" role="tabpanel" aria-labelledby="charges-tab">
            <div class="row g-4 mb-4">
                
                <!-- Card 1: Material Damage & Assessment -->
                <div class="col-12 col-lg-4">
                    <div class="card card-erp shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-shield-exclamation text-danger me-2"></i>Damage &amp; Recovery Charges</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted mb-1">Breakage Charges</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">â‚¹</span>
                                    <input type="number" step="0.01" min="0" name="breakage_charges" id="calcBreakage" class="form-control text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('breakage_charges', '0.00') }}">
                                    <div class="invalid-feedback">The Breakage Charges field is required.</div>
                                </div>
                                <div class="form-text small text-muted">Damaged or broken shuttering material recovery</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted mb-1">Loss Charges</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">â‚¹</span>
                                    <input type="number" step="0.01" min="0" name="loss_charges" id="calcLoss" class="form-control text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('loss_charges', '0.00') }}">
                                    <div class="invalid-feedback">The Loss Charges field is required.</div>
                                </div>
                                <div class="form-text small text-muted">Unreturned / lost components billable cost</div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold text-muted mb-1">Repair Charges</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">â‚¹</span>
                                    <input type="number" step="0.01" min="0" name="repair_charges" id="calcRepair" class="form-control text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('repair_charges', '0.00') }}">
                                    <div class="invalid-feedback">The Repair Charges field is required.</div>
                                </div>
                                <div class="form-text small text-muted">Refurbishment, welding &amp; straightening</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Logistics & Freight -->
                <div class="col-12 col-lg-4">
                    <div class="card card-erp shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-truck text-primary me-2"></i>Logistics &amp; Transport</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted mb-1">Cartage / Freight Charges</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">â‚¹</span>
                                    <input type="number" step="0.01" min="0" name="cartage" id="calcCartage" class="form-control text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('cartage', '0.00') }}">
                                    <div class="invalid-feedback">The Cartage / Freight Charges field is required.</div>
                                </div>
                                <div class="form-text small text-muted">Vehicle freight, delivery cartage &amp; toll costs</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted mb-1">Loading Charges</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">â‚¹</span>
                                    <input type="number" step="0.01" min="0" name="loading" id="calcLoading" class="form-control text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('loading', '0.00') }}">
                                    <div class="invalid-feedback">The Loading Charges field is required.</div>
                                </div>
                                <div class="form-text small text-muted">Godown loading &amp; crane shifting</div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold text-muted mb-1">Unloading Charges</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">â‚¹</span>
                                    <input type="number" step="0.01" min="0" name="unloading" id="calcUnloading" class="form-control text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('unloading', '0.00') }}">
                                    <div class="invalid-feedback">The Unloading Charges field is required.</div>
                                </div>
                                <div class="form-text small text-muted">Site unloading &amp; stacking charges</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Site & Operations Charges -->
                <div class="col-12 col-lg-4">
                    <div class="card card-erp shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-gear text-success me-2"></i>Site Operations &amp; Handling</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">LAFFA Charges</label>
                                    <input type="number" step="0.01" min="0" name="laffa" id="calcLaffa" class="form-control form-control-sm text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('laffa', '0.00') }}">
                                    <div class="invalid-feedback">The LAFFA Charges field is required.</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Miscellaneous</label>
                                    <input type="number" step="0.01" min="0" name="miscellaneous" id="calcMisc" class="form-control form-control-sm text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('miscellaneous', '0.00') }}">
                                    <div class="invalid-feedback">The Miscellaneous field is required.</div>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Dismantling</label>
                                    <input type="number" step="0.01" min="0" name="dismantling_charges" id="calcDismantling" class="form-control form-control-sm text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('dismantling_charges', '0.00') }}">
                                    <div class="invalid-feedback">The Dismantling field is required.</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Painting</label>
                                    <input type="number" step="0.01" min="0" name="painting_charges" id="calcPainting" class="form-control form-control-sm text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('painting_charges', '0.00') }}">
                                    <div class="invalid-feedback">The Painting field is required.</div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <label class="form-label small fw-semibold text-muted mb-1">Green Tax</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">â‚¹</span>
                                    <input type="number" step="0.01" min="0" name="green_tax" id="calcGreenTax" class="form-control text-end font-monospace calc-charge-input" placeholder="0.00" value="{{ old('green_tax', '0.00') }}">
                                    <div class="invalid-feedback">The Green Tax field is required.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tab 2 Navigation Controls -->
            <div class="card card-erp shadow-sm border-0 mb-4 bg-white">
                <div class="card-body p-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-pill btn-prev-tab" data-prev="#items-tab">
                        <i class="bi bi-arrow-left me-1"></i> Previous: Line Items
                    </button>
                    <button type="button" class="btn btn-primary-erp btn-sm px-4 py-2 rounded-pill shadow-sm btn-next-tab" data-next="#tax-tab">
                        Next: Taxes &amp; Final Settlement <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- ==============================================
             TAB 3: TAXES, TCS, E-INVOICE & FINAL SETTLEMENT (LAST TAB)
             ============================================== -->
        <div class="tab-pane fade" id="tab-tax" role="tabpanel" aria-labelledby="tax-tab">
            <div class="row g-4 mb-4">
                
                <!-- Card 1: Statutory Compliance, Narration & Cancellation -->
                <div class="col-12 col-lg-6">
                    <div class="card card-erp shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-file-earmark-check text-primary me-2"></i>Statutory Compliance &amp; e-Invoice</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted mb-1">Narration / Bill Remarks</label>
                                <textarea name="narration" class="form-control" rows="2" placeholder="Enter remarks or payment terms...">{{ old('narration') }}</textarea>
                                <div class="invalid-feedback">The Narration / Bill Remarks field is required.</div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">IRN (Invoice Reference Number)</label>
                                    <input type="text" name="irn" class="form-control font-monospace form-control-sm" placeholder="e-Invoice IRN string" value="{{ old('irn') }}">
                                    <div class="invalid-feedback">The IRN (Invoice Reference Number) field is required.</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Code away from Provision</label>
                                    <input type="text" name="code_away_from_provision" class="form-control form-control-sm" placeholder="Provision code" value="{{ old('code_away_from_provision') }}">
                                    <div class="invalid-feedback">The Code away from Provision field is required.</div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Acknowledgment No (Ack No)</label>
                                    <input type="text" name="ack_no" class="form-control font-monospace form-control-sm" placeholder="Ack No" value="{{ old('ack_no') }}">
                                    <div class="invalid-feedback">The Acknowledgment No (Ack No) field is required.</div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">Acknowledgment Date</label>
                                    <input type="date" name="ack_date" class="form-control font-monospace form-control-sm" value="{{ old('ack_date') }}">
                                    <div class="invalid-feedback">The Acknowledgment Date field is required.</div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold text-muted mb-1">New Bill against old cancelled reference</label>
                                <input type="text" name="new_bill_against_old_cancelled" class="form-control form-control-sm font-monospace" placeholder="Cancelled Bill #" value="{{ old('new_bill_against_old_cancelled') }}">
                                <div class="invalid-feedback">The New Bill against old cancelled reference field is required.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Cancellation Guidelines Info Card -->
                    <div class="card card-erp shadow-sm border-0 bg-light p-3">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-info-circle text-primary fs-5"></i>
                            <h6 class="fw-bold mb-0 text-dark">Invoice Lifecycle &amp; Cancellation Terms</h6>
                        </div>
                        <p class="small text-muted mb-0">
                            Once saved, bills can be managed from the Invoices list. 
                            <strong>Reversible Cancel</strong> maintains accounts intact for adjustment, while 
                            <strong>Zero Cancel</strong> permanently resets taxable balances to zero.
                        </p>
                    </div>
                </div>

                <!-- Card 2: Tax Computation, TCS, Round-off & Net Settlement -->
                <div class="col-12 col-lg-6">
                    <div class="card card-erp shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-calculator text-success me-2"></i>Tax &amp; Net Payable Calculation</h6>
                            <span class="badge bg-success-subtle text-success">Live Calculations</span>
                        </div>
                        <div class="card-body p-4">
                            
                            <!-- Taxable Value Display -->
                            <div class="p-3 bg-light rounded border mb-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small fw-semibold">TOTAL TAXABLE VALUE</div>
                                    <div class="small text-muted">(Hire Net + Additional Recovery Charges)</div>
                                </div>
                                <div class="fs-4 fw-bold font-monospace text-dark" id="displayTaxableAmt">â‚¹0.00</div>
                                <input type="hidden" name="taxable_amt" id="calcTaxableAmt" value="0.00">
                            </div>

                            <!-- TCS Config -->
                            <div class="row g-2 align-items-center mb-3">
                                <div class="col-5">
                                    <label class="form-label small fw-semibold text-muted mb-0">TCS Category</label>
                                    <select name="tcs_category" id="calcTcsCategory" class="form-select form-select-sm">
                                        <option value="">-- No TCS --</option>
                                        <option value="TCS 0.075%">TCS 0.075%</option>
                                        <option value="TCS 0.1%">TCS 0.1%</option>
                                        <option value="TCS 1%">TCS 1.0%</option>
                                        <option value="TCS 2%">TCS 2.0%</option>
                                    </select>
                                </div>
                                <div class="col-3">
                                    <label class="form-label small fw-semibold text-muted mb-0">Rate %</label>
                                    <input type="number" step="0.001" min="0" name="tcs_percent" id="calcTcsPercent" class="form-control form-control-sm text-end font-monospace" value="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label small fw-semibold text-muted mb-0">TCS Amount</label>
                                    <input type="number" step="0.01" min="0" name="tcs_amt" id="calcTcsAmt" class="form-control form-control-sm text-end font-monospace bg-light" value="0.00" readonly>
                                </div>
                            </div>

                            <!-- GST Breakdown Rows -->
                            <div class="border rounded p-3 bg-white mb-3">
                                <div class="small fw-bold text-dark mb-2 border-bottom pb-1">GST Taxes Breakdown</div>
                                
                                <!-- CGST -->
                                <div class="row g-2 align-items-center mb-2" id="rowGstCgst">
                                    <div class="col-5">
                                        <div class="form-check m-0">
                                            <input class="form-check-input" type="checkbox" name="cgst_enabled" value="1" id="chkCGST" {{ old('igst_enabled') && !old('cgst_enabled') && !old('sgst_enabled') ? '' : (old('_token') ? (old('cgst_enabled') ? 'checked' : '') : 'checked') }}>
                                            <label class="form-check-label small fw-semibold" for="chkCGST">Central GST (CGST)</label>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.01" min="0" name="cgst_percent" id="calcCgstPercent" class="form-control text-end font-monospace" value="{{ old('cgst_percent', '9') }}">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <input type="number" step="0.01" min="0" name="cgst_amt" id="calcCgstAmt" class="form-control form-control-sm text-end font-monospace bg-light" value="0.00" readonly>
                                    </div>
                                </div>

                                <!-- SGST -->
                                <div class="row g-2 align-items-center mb-2" id="rowGstSgst">
                                    <div class="col-5">
                                        <div class="form-check m-0">
                                            <input class="form-check-input" type="checkbox" name="sgst_enabled" value="1" id="chkSGST" {{ old('igst_enabled') && !old('cgst_enabled') && !old('sgst_enabled') ? '' : (old('_token') ? (old('sgst_enabled') ? 'checked' : '') : 'checked') }}>
                                            <label class="form-check-label small fw-semibold" for="chkSGST">State GST (SGST)</label>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.01" min="0" name="sgst_percent" id="calcSgstPercent" class="form-control text-end font-monospace" value="{{ old('sgst_percent', '9') }}">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <input type="number" step="0.01" min="0" name="sgst_amt" id="calcSgstAmt" class="form-control form-control-sm text-end font-monospace bg-light" value="0.00" readonly>
                                    </div>
                                </div>

                                <!-- IGST -->
                                <div class="row g-2 align-items-center mb-0 opacity-50" id="rowGstIgst">
                                    <div class="col-5">
                                        <div class="form-check m-0">
                                            <input class="form-check-input" type="checkbox" name="igst_enabled" value="1" id="chkIGST" {{ old('igst_enabled') && !old('cgst_enabled') && !old('sgst_enabled') ? 'checked' : '' }} disabled>
                                            <label class="form-check-label small fw-semibold" for="chkIGST">Integrated GST (IGST)</label>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.01" min="0" name="igst_percent" id="calcIgstPercent" class="form-control text-end font-monospace bg-light" value="{{ old('igst_percent', '18') }}" disabled>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <input type="number" step="0.01" min="0" name="igst_amt" id="calcIgstAmt" class="form-control form-control-sm text-end font-monospace bg-light" value="0.00" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Round Off -->
                            <div class="row g-2 align-items-center mb-3">
                                <div class="col-6">
                                    <div class="form-check m-0">
                                        <input class="form-check-input" type="checkbox" name="round_off_enabled" value="1" id="chkRoundOff" checked>
                                        <label class="form-check-label small fw-semibold" for="chkRoundOff">Round Off Adjustment</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <input type="number" step="0.01" name="round_off_amt" id="calcRoundOffAmt" class="form-control form-control-sm text-end font-monospace" value="0.00">
                                </div>
                            </div>

                            <!-- Final Net Payable Highlight Banner -->
                            <div class="p-3 rounded-3 border bg-warning bg-opacity-10 border-warning d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-dark small fw-bold text-uppercase">NET PAYABLE AMOUNT</div>
                                    <div class="small text-muted">Final Total Inclusive of All Charges &amp; Taxes</div>
                                </div>
                                <div class="fs-2 fw-bold font-monospace text-dark" id="displayFinalNetAmt">â‚¹0.00</div>
                                <input type="hidden" name="net_amt" id="inputNetAmt" value="0.00">
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Tab 3 Navigation Controls (WITH SINGLE SAVE BUTTON ON THE LAST TAB) -->
            <div class="card card-erp shadow-sm border-0 mb-4 bg-white">
                <div class="card-body p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-pill btn-prev-tab" data-prev="#charges-tab">
                        <i class="bi bi-arrow-left me-1"></i> Previous: Additional Charges
                    </button>
                    
                    <!-- Single Primary Action Save Button -->
                    <button type="submit" class="btn btn-success btn-sm px-5 py-2 rounded-pill shadow d-flex align-items-center gap-2" id="btnSubmitBill">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span class="fs-6 fw-bold">Save &amp; Generate Bill</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>

<!-- Generate Bill From Receive Voucher Modal -->
<div class="modal fade" id="receiveBillingModal" tabindex="-1" aria-labelledby="receiveBillingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-info-subtle text-info p-2 d-inline-flex">
                        <i class="bi bi-box-arrow-in-down fs-5"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="receiveBillingModalLabel">Generate Days-Wise Bill From Receive Voucher</h6>
                        <div class="small text-muted" id="receiveBillingModalSubtitle">Select a client first</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="receiveBillingLoading" class="text-center py-4 d-none">
                    <div class="spinner-border text-info" role="status"></div>
                    <div class="small text-muted mt-2">Fetching Receive From Client vouchers...</div>
                </div>
                <div id="receiveBillingEmpty" class="text-center py-4 d-none">
                    <i class="bi bi-inbox text-muted fs-1 mb-2"></i>
                    <div class="fw-semibold text-dark">No Receive From Client vouchers found</div>
                    <div class="small text-muted empty-message">This client has no material return vouchers yet.</div>
                </div>
                <div id="receiveBillingTableWrapper" class="table-responsive d-none">
                    <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle me-1 text-primary"></i>
                        Select a <strong>Receive From Client</strong> voucher to bill its returned items for the exact days held (<strong>Issue Date &rarr; Receive Date</strong>), along with breakage, repair, and logistics charges.
                    </p>
                    <table class="table table-hover table-bordered table-sm align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-3">Receive No</th>
                                <th>Return Date</th>
                                <th>Against Challan / WO</th>
                                <th>Returned Items</th>
                                <th class="text-end">Total Qty</th>
                                <th class="text-end">Breakage / Repair</th>
                                <th class="text-center" style="width: 145px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="receiveBillingTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-2 border-top d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    <i class="bi bi-calendar-range text-info me-1"></i>Calculates days-wise rental from Issue Date to Return Date.
                </div>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast for notifications -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1090;">
    <div id="erpActionToast" class="toast align-items-center text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 0.75rem;">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2 fs-6">
                <i id="erpActionToastIcon" class="bi bi-check-circle-fill fs-5"></i>
                <span id="erpActionToastMessage">Operation completed successfully.</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const masterItems = @json($itemsList);
    let rowCounter = 0;

    function showErpToast(message, isSuccess = true) {
        const toastEl = document.getElementById('erpActionToast');
        const msgEl = document.getElementById('erpActionToastMessage');
        const iconEl = document.getElementById('erpActionToastIcon');
        if (!toastEl) return;

        toastEl.className = 'toast align-items-center text-white border-0 shadow-lg ' + (isSuccess ? 'bg-success' : 'bg-danger');
        iconEl.className = isSuccess ? 'bi bi-check-circle-fill fs-5' : 'bi bi-exclamation-octagon-fill fs-5';
        msgEl.textContent = message;

        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        toast.show();
    }

    $(document).ready(function() {
        // Initialize Client Select2
        if ($.fn.select2) {
            $('.select2-basic').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Search & Select Client --',
                allowClear: true,
                width: '100%'
            });
        }

        // On Client Select: auto-fill addresses & fetch work orders
        let isWoAutoFetched = false;

        function fetchClientWorkOrders(clientId, preserveManual = false) {
            const $woInput = $('#inputWorkOrderNo');
            const $datalist = $('#woBillingDatalist');
            const $dropdown = $('#woBillingDropdownMenu');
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
            const opt = $(this).find('option:selected');
            const site = opt.data('site') || '';
            const billing = opt.data('billing') || '';
            $('#siteAddressInput').val(site);
            $('#billingAddressInput').val(billing);
            $('#clientSelect').removeClass('is-invalid');
            $('#clientSelect').next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
            $('#clientErrorFeedback').removeClass('d-block').addClass('d-none');

            const clientId = $(this).val();
            fetchClientWorkOrders(clientId, false);

            if (clientId && $('#inputFromDate').val() && $('#inputToDate').val() && !window._skipAutoGenerateOnClientChange) {
                $('#btnTopGenerateBill').trigger('click');
            }
        });

        $('#inputFromDate, #inputToDate').on('change', function() {
            const clientId = $('#clientSelect').val();
            if (clientId && $('#inputFromDate').val() && $('#inputToDate').val()) {
                $('#btnTopGenerateBill').trigger('click');
            }
        });

        $(document).on('click', '.select-wo-item', function(e) {
            e.preventDefault();
            const woNo = $(this).data('wo');
            $('#inputWorkOrderNo').val(woNo).removeClass('is-invalid');
            isWoAutoFetched = false;
            $('#woStatusBadge').show().attr('class', 'badge bg-primary-subtle text-primary border border-primary-subtle').text('Selected: ' + woNo);
        });

        $(document).on('click', '.select-wo-manual', function(e) {
            e.preventDefault();
            $('#inputWorkOrderNo').focus().select();
        });

        $(document).on('input', '#inputWorkOrderNo', function() {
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
        }

        // Tab Navigation Buttons with Section Validation
        $('#billingTabs button[data-bs-toggle="pill"]').on('show.bs.tab', function(e) {
            const targetId = $(e.target).attr('id'); // e.g. charges-tab or tax-tab
            const activeId = $('#billingTabs button.active').attr('id');

            // If switching forward to Tab 2 or Tab 3: must validate Tab 1 first
            if (activeId === 'items-tab' && (targetId === 'charges-tab' || targetId === 'tax-tab')) {
                const res1 = validateTab1();
                if (!res1.valid) {
                    e.preventDefault();
                    if (res1.firstInvalid && res1.firstInvalid.length) {
                        res1.firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        res1.firstInvalid.focus();
                    }
                    showErpToast('Please fill all highlighted required fields in Line Items before proceeding.', false);
                    return false;
                }
            }

            // If switching to Tab 3: must also ensure Tab 1 and Tab 2 are valid
            if (targetId === 'tax-tab') {
                const res1 = validateTab1();
                if (!res1.valid) {
                    e.preventDefault();
                    const itemsBtn = document.querySelector('#items-tab');
                    if (itemsBtn) bootstrap.Tab.getOrCreateInstance(itemsBtn).show();
                    if (res1.firstInvalid && res1.firstInvalid.length) {
                        res1.firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        res1.firstInvalid.focus();
                    }
                    showErpToast('Please complete required fields in Line Items Table first.', false);
                    return false;
                }

                const res2 = validateTab2();
                if (!res2.valid) {
                    e.preventDefault();
                    const chargesBtn = document.querySelector('#charges-tab');
                    if (chargesBtn && activeId !== 'charges-tab') {
                        bootstrap.Tab.getOrCreateInstance(chargesBtn).show();
                    }
                    if (res2.firstInvalid && res2.firstInvalid.length) {
                        res2.firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        res2.firstInvalid.focus();
                    }
                    showErpToast('Please fix errors in additional charges before proceeding.', false);
                    return false;
                }
            }
        });

        $('.btn-next-tab').on('click', function() {
            const nextTabSelector = $(this).data('next');
            if (nextTabSelector === '#charges-tab') {
                const res = validateTab1();
                if (!res.valid) {
                    if (res.firstInvalid && res.firstInvalid.length) {
                        res.firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        res.firstInvalid.focus();
                    }
                    showErpToast('Please fill all highlighted required fields before proceeding.', false);
                    return;
                }
            } else if (nextTabSelector === '#tax-tab') {
                const res2 = validateTab2();
                if (!res2.valid) {
                    if (res2.firstInvalid && res2.firstInvalid.length) {
                        res2.firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        res2.firstInvalid.focus();
                    }
                    showErpToast('Please fix errors in additional charges before proceeding.', false);
                    return;
                }
            }
            const tabBtn = document.querySelector(nextTabSelector);
            if (tabBtn) {
                bootstrap.Tab.getOrCreateInstance(tabBtn).show();
                window.scrollTo({ top: 350, behavior: 'smooth' });
            }
        });

        $('.btn-prev-tab').on('click', function() {
            const prevTabSelector = $(this).data('prev');
            const tabBtn = document.querySelector(prevTabSelector);
            if (tabBtn) {
                bootstrap.Tab.getOrCreateInstance(tabBtn).show();
                window.scrollTo({ top: 350, behavior: 'smooth' });
            }
        });

        // Add default 3 rows
        addRow();
        addRow();
        addRow();

        // Add Line Item click
        $('#btnAddRow').on('click', function() {
            addRow();
        });

        // Remove row click
        $(document).on('click', '.btn-remove-row', function() {
            if ($('#billingItemsBody tr').length > 1) {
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

        // Real-time recalculation on inputs
        $(document).on('input change', '.row-from-date, .row-to-date, .row-qty', function() {
            const tr = $(this).closest('tr');
            tr.data('slabs-locked', false);
            tr.find('.row-slabs-preview').remove();
            recalcRow(tr);
            recalcTotals();
        });

        $(document).on('input change', '.row-rate, .row-dis-percent, .row-dis-amt', function() {
            const tr = $(this).closest('tr');
            recalcRow(tr);
            recalcTotals();
        });

        // Overall discount input changes
        $('#chkDiscount, #inputDiscountAmt, #inputDiscountPercent').on('input change', function() {
            recalcTotals();
        });

        function syncGstMutualState(source = null) {
            const isCgstChecked = $('#chkCGST').is(':checked');
            const isSgstChecked = $('#chkSGST').is(':checked');
            const isIgstChecked = $('#chkIGST').is(':checked');

            if (source === 'igst' && isIgstChecked) {
                $('#chkCGST, #chkSGST').prop('checked', false);
            } else if ((source === 'cgst_sgst') && (isCgstChecked || isSgstChecked)) {
                $('#chkIGST').prop('checked', false);
            }

            const cgstActive = $('#chkCGST').is(':checked');
            const sgstActive = $('#chkSGST').is(':checked');
            const igstActive = $('#chkIGST').is(':checked');

            if (cgstActive || sgstActive) {
                $('#chkIGST').prop('checked', false).prop('disabled', true);
                $('#calcIgstPercent').prop('disabled', true).addClass('bg-light');
                $('#calcIgstAmt').val('0.00');
                $('#rowGstIgst').addClass('opacity-50');

                $('#chkCGST, #chkSGST, #calcCgstPercent, #calcSgstPercent').prop('disabled', false);
                $('#calcCgstPercent, #calcSgstPercent').removeClass('bg-light');
                $('#rowGstCgst, #rowGstSgst').removeClass('opacity-50');
            } else if (igstActive) {
                $('#chkCGST, #chkSGST').prop('checked', false).prop('disabled', true);
                $('#calcCgstPercent, #calcSgstPercent').prop('disabled', true).addClass('bg-light');
                $('#calcCgstAmt, #calcSgstAmt').val('0.00');
                $('#rowGstCgst, #rowGstSgst').addClass('opacity-50');

                $('#chkIGST, #calcIgstPercent').prop('disabled', false);
                $('#calcIgstPercent').removeClass('bg-light');
                $('#rowGstIgst').removeClass('opacity-50');
            } else {
                $('#chkCGST, #chkSGST, #chkIGST, #calcCgstPercent, #calcSgstPercent, #calcIgstPercent').prop('disabled', false);
                $('#calcCgstPercent, #calcSgstPercent, #calcIgstPercent').removeClass('bg-light');
                $('#rowGstCgst, #rowGstSgst, #rowGstIgst').removeClass('opacity-50');
            }
        }

        // Charges and taxes changes
        $('#chkCGST, #chkSGST').on('change', function() {
            syncGstMutualState('cgst_sgst');
            recalcTotals();
        });

        $('#chkIGST').on('change', function() {
            syncGstMutualState('igst');
            recalcTotals();
        });

        $('.calc-charge-input, #calcTcsCategory, #calcTcsPercent, #calcTcsAmt, #calcCgstPercent, #calcSgstPercent, #calcIgstPercent, #chkRoundOff, #calcRoundOffAmt').on('input change', function() {
            recalcTotals();
        });

        // Live removal of invalid styling upon user selection
        $(document).on('input change select2:select select2:clear', 'input, select, textarea', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
            $(this).siblings('.invalid-feedback').css('display', '');
            $(this).closest('.mb-3, .mb-0, .col-6, .col-12, div').find('.invalid-feedback').css('display', '');
            if ($(this).attr('id') === 'clientSelect' || $(this).attr('name') === 'client_id') {
                $('#clientSelect').removeClass('is-invalid');
                $('#clientSelect').next('.select2-container').find('.select2-selection').removeClass('border-danger is-invalid');
                $('#clientErrorFeedback').removeClass('d-block').addClass('d-none').css('display', '');
            }
        });

        // Tax category change auto adjusts GST rates
        $('#taxCategorySelect').on('change', function() {
            const val = $(this).val();
            if (val === 'GST 18%') {
                $('#chkCGST').prop('checked', true);
                $('#calcCgstPercent').val(9);
                $('#chkSGST').prop('checked', true);
                $('#calcSgstPercent').val(9);
                $('#chkIGST').prop('checked', false);
                syncGstMutualState('cgst_sgst');
            } else if (val === 'IGST 18%') {
                $('#chkCGST').prop('checked', false);
                $('#chkSGST').prop('checked', false);
                $('#chkIGST').prop('checked', true);
                $('#calcIgstPercent').val(18);
                syncGstMutualState('igst');
            } else if (val === 'GST 12%') {
                $('#chkCGST').prop('checked', true);
                $('#calcCgstPercent').val(6);
                $('#chkSGST').prop('checked', true);
                $('#calcSgstPercent').val(6);
                $('#chkIGST').prop('checked', false);
                syncGstMutualState('cgst_sgst');
            } else if (val === 'GST 5%') {
                $('#chkCGST').prop('checked', true);
                $('#calcCgstPercent').val(2.5);
                $('#chkSGST').prop('checked', true);
                $('#calcSgstPercent').val(2.5);
                $('#chkIGST').prop('checked', false);
                syncGstMutualState('cgst_sgst');
            } else if (val === 'Exempt' || val === 'RCM') {
                $('#chkCGST').prop('checked', false);
                $('#chkSGST').prop('checked', false);
                $('#chkIGST').prop('checked', false);
                syncGstMutualState();
            }
            recalcTotals();
        });

        // Initialize GST mutual disable state on load
        syncGstMutualState();
        recalcTotals();

        // TCS Category selection
        $('#calcTcsCategory').on('change', function() {
            const val = $(this).val();
            if (val === 'TCS 0.075%') $('#calcTcsPercent').val(0.075);
            else if (val === 'TCS 0.1%') $('#calcTcsPercent').val(0.1);
            else if (val === 'TCS 1%') $('#calcTcsPercent').val(1);
            else if (val === 'TCS 2%') $('#calcTcsPercent').val(2);
            else $('#calcTcsPercent').val(0);
            recalcTotals();
        });

        function applySuggestedChargesFromResponse(charges) {
            if (!charges) return;
            $('#calcBreakage').val(parseFloat(charges.breakage || 0).toFixed(2));
            $('#calcRepair').val(parseFloat(charges.repair || 0).toFixed(2));
            if (charges.loss !== undefined) $('#calcLoss').val(parseFloat(charges.loss || 0).toFixed(2));
            $('#calcCartage').val(parseFloat(charges.cartage || 0).toFixed(2));
            $('#calcLoading').val(parseFloat(charges.loading || 0).toFixed(2));
            $('#calcUnloading').val(parseFloat(charges.unloading || 0).toFixed(2));
            $('#calcLaffa').val(parseFloat(charges.laffa || 0).toFixed(2));
            $('#calcMisc').val(parseFloat(charges.miscellaneous || 0).toFixed(2));
            $('#calcGreenTax').val(parseFloat(charges.green_tax || 0).toFixed(2));
            $('#calcDismantling').val(parseFloat(charges.dismantling || 0).toFixed(2));
            $('#calcPainting').val(parseFloat(charges.painting || 0).toFixed(2));
        }

        function escapeBillingHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function loadBillFromReceiveVoucher(receiveId, triggerBtn = null) {
            let origHtml = '';
            if (triggerBtn && triggerBtn.length) {
                origHtml = triggerBtn.html();
                triggerBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Loading...');
            }

            fetch(`/admin/billing/generate-from-receive/${receiveId}`)
                .then(res => res.json())
                .then(data => {
                    if (triggerBtn && triggerBtn.length) {
                        triggerBtn.prop('disabled', false).html(origHtml);
                    }

                    if (!data.success || !data.items || data.items.length === 0) {
                        showErpToast('No billable returned items found in this Receive Voucher.', false);
                        return;
                    }

                    if (data.from_date) $('#inputFromDate').val(data.from_date).removeClass('is-invalid');
                    if (data.to_date) $('#inputToDate').val(data.to_date).removeClass('is-invalid');

                    if (data.receive) {
                        if (data.receive.billing_code) $('#inputBillingCode').val(data.receive.billing_code);
                        if (data.receive.site_address) $('#siteAddressInput').val(data.receive.site_address).removeClass('is-invalid');
                        if (data.receive.billing_address) $('#billingAddressInput').val(data.receive.billing_address).removeClass('is-invalid');
                        if (data.receive.godown && $(`#godownSelect option[value="${data.receive.godown}"]`).length) {
                            $('#godownSelect').val(data.receive.godown).trigger('change');
                        }
                    }

                    if (data.work_order_no) {
                        $('#inputWorkOrderNo').val(data.work_order_no);
                        isWoAutoFetched = false;
                        $('#woStatusBadge').show().attr('class', 'badge bg-info-subtle text-info border border-info-subtle').text('From Receive: ' + data.work_order_no);
                    }

                    if (data.narration) {
                        $('textarea[name="narration"]').val(data.narration).removeClass('is-invalid');
                    }

                    $('#billingItemsBody').empty();
                    rowCounter = 0;
                    data.items.forEach(it => addRow(it));

                    applySuggestedChargesFromResponse(data.suggested_charges);
                    recalcTotals();

                    const modalEl = document.getElementById('receiveBillingModal');
                    const modalInstance = modalEl ? bootstrap.Modal.getInstance(modalEl) : null;
                    if (modalInstance) modalInstance.hide();

                    const recNo = data.receive?.receive_no || receiveId;
                    showErpToast(`Generated days-wise bill (${data.items.length} item(s), ${data.days} day(s)) from Receive #${recNo}.`, true);
                })
                .catch(err => {
                    if (triggerBtn && triggerBtn.length) {
                        triggerBtn.prop('disabled', false).html(origHtml);
                    }
                    showErpToast('Error generating bill from receive voucher: ' + err.message, false);
                });
        }

        // Open Receive Vouchers Modal for Receive-Based Billing
        $('#btnOpenReceiveBillingModal').on('click', function() {
            const clientId = $('#clientSelect').val();
            if (!clientId) {
                showErpToast('Please select a client first.', false);
                $('#clientSelect').select2('open');
                return;
            }

            const clientName = $('#clientSelect option:selected').text();
            $('#receiveBillingModalSubtitle').text('Client: ' + clientName);
            $('#receiveBillingLoading').removeClass('d-none');
            $('#receiveBillingEmpty').addClass('d-none');
            $('#receiveBillingTableWrapper').addClass('d-none');
            $('#receiveBillingTableBody').empty();

            const modal = new bootstrap.Modal(document.getElementById('receiveBillingModal'));
            modal.show();

            fetch(`/admin/billing/client-receives/${clientId}`)
                .then(res => res.json())
                .then(data => {
                    $('#receiveBillingLoading').addClass('d-none');
                    const receives = (data && data.success && Array.isArray(data.receives)) ? data.receives : [];

                    if (receives.length === 0) {
                        $('#receiveBillingEmpty').removeClass('d-none');
                        return;
                    }

                    const $tbody = $('#receiveBillingTableBody');
                    receives.forEach(rec => {
                        const itemsHtml = (rec.items || []).slice(0, 3).map(it =>
                            `<span class="badge bg-light text-dark border me-1 mb-1">${escapeBillingHtml(it.item_name)} (${parseFloat(it.quantity).toFixed(0)})</span>`
                        ).join('') + ((rec.items || []).length > 3 ? `<span class="small text-muted">+${rec.items.length - 3} more</span>` : '');

                        const dmgTotal = parseFloat(rec.total_breakage_amt || 0) + parseFloat(rec.total_repair_amt || 0);
                        const dmgHtml = dmgTotal > 0
                            ? `<span class="badge bg-danger-subtle text-danger font-monospace">â‚¹${dmgTotal.toFixed(2)}</span>`
                            : '<span class="text-muted small">â‚¹0.00</span>';

                        const tr = `
                            <tr>
                                <td class="ps-3">
                                    <a href="${escapeBillingHtml(rec.show_url)}" target="_blank" class="fw-bold font-monospace text-primary text-decoration-none">
                                        ${escapeBillingHtml(rec.receive_no)}
                                    </a>
                                </td>
                                <td class="font-monospace small">${escapeBillingHtml(rec.date)}</td>
                                <td class="small">
                                    <div class="font-monospace">${escapeBillingHtml(rec.against_challan_no || 'â€”')}</div>
                                    ${rec.work_order_no ? `<div class="text-muted font-monospace" style="font-size: 0.72rem;">WO: ${escapeBillingHtml(rec.work_order_no)}</div>` : ''}
                                </td>
                                <td>${itemsHtml || '<span class="text-muted small">â€”</span>'}</td>
                                <td class="text-end font-monospace fw-bold text-success">${parseFloat(rec.total_quantity || 0).toFixed(2)}</td>
                                <td class="text-end">${dmgHtml}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-info btn-xs text-white rounded-pill px-3 py-1 shadow-sm btn-generate-from-receive" data-receive-id="${rec.id}">
                                        <i class="bi bi-receipt me-1"></i>Generate Bill
                                    </button>
                                </td>
                            </tr>
                        `;
                        $tbody.append(tr);
                    });

                    $('#receiveBillingTableWrapper').removeClass('d-none');
                })
                .catch(err => {
                    $('#receiveBillingLoading').addClass('d-none');
                    $('#receiveBillingEmpty').removeClass('d-none').find('.empty-message').text('Failed to load receive vouchers: ' + err.message);
                });
        });

        $(document).on('click', '.btn-generate-from-receive', function() {
            const receiveId = $(this).data('receive-id');
            if (receiveId) {
                loadBillFromReceiveVoucher(receiveId, $(this));
            }
        });

        // Auto-load if navigated from Receive From Client with ?receive_id=...
        @if(isset($preselectedReceive) && $preselectedReceive)
            window._skipAutoGenerateOnClientChange = true;
            $('#clientSelect').val('{{ $preselectedReceive->client_id }}').trigger('change');
            window._skipAutoGenerateOnClientChange = false;
            loadBillFromReceiveVoucher({{ $preselectedReceive->id }});
        @endif

        // Auto-Generate Bill From Client Stock Button
        $('#btnTopGenerateBill').on('click', function() {
            const clientId = $('#clientSelect').val();
            const fromDate = $('#inputFromDate').val();
            const toDate = $('#inputToDate').val();

            if (!clientId) {
                showErpToast('Please select a client first.', false);
                $('#clientSelect').select2('open');
                return;
            }
            if (!fromDate || !toDate) {
                showErpToast('Please select From Date and To Date.', false);
                return;
            }

            const btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Fetching Client Stock...');

            fetch(`{{ route('admin.billing.generate-data') }}?client_id=${clientId}&from_date=${fromDate}&to_date=${toDate}`)
                .then(res => res.json())
                .then(data => {
                    btn.prop('disabled', false).html('<i class="bi bi-magic"></i> Auto-Generate From Client Stock');

                    if (data.success && data.items && data.items.length > 0) {
                        $('#billingItemsBody').empty();
                        rowCounter = 0;
                        data.items.forEach(it => addRow(it));

                        if (data.work_order_no && (!$('#inputWorkOrderNo').val() || isWoAutoFetched)) {
                            $('#inputWorkOrderNo').val(data.work_order_no);
                            isWoAutoFetched = true;
                            $('#woStatusBadge').show().attr('class', 'badge bg-success-subtle text-success border border-success-subtle').text('Auto-fetched: ' + data.work_order_no);
                        }

                        // Pre-fill suggested charges
                        if (data.suggested_charges) {
                            if (data.suggested_charges.breakage > 0) $('#calcBreakage').val(data.suggested_charges.breakage.toFixed(2));
                            if (data.suggested_charges.repair > 0) $('#calcRepair').val(data.suggested_charges.repair.toFixed(2));
                            if (data.suggested_charges.cartage > 0) $('#calcCartage').val(data.suggested_charges.cartage.toFixed(2));
                            if (data.suggested_charges.loading > 0) $('#calcLoading').val(data.suggested_charges.loading.toFixed(2));
                            if (data.suggested_charges.unloading > 0) $('#calcUnloading').val(data.suggested_charges.unloading.toFixed(2));
                            if (data.suggested_charges.laffa > 0) $('#calcLaffa').val(data.suggested_charges.laffa.toFixed(2));
                            if (data.suggested_charges.miscellaneous > 0) $('#calcMisc').val(data.suggested_charges.miscellaneous.toFixed(2));
                            if (data.suggested_charges.green_tax > 0) $('#calcGreenTax').val(data.suggested_charges.green_tax.toFixed(2));
                            if (data.suggested_charges.dismantling > 0) $('#calcDismantling').val(data.suggested_charges.dismantling.toFixed(2));
                            if (data.suggested_charges.painting > 0) $('#calcPainting').val(data.suggested_charges.painting.toFixed(2));
                        }

                        recalcTotals();
                        showErpToast(`Calculated ${data.items.length} items on site for ${data.days} rental days.`, true);
                    } else {
                        showErpToast('No active issued balance found for this client in the selected period.', false);
                    }
                })
                .catch(err => {
                    btn.prop('disabled', false).html('<i class="bi bi-magic"></i> Auto-Generate From Client Stock');
                    showErpToast('Error generating bill: ' + err.message, false);
                });
        });

        function updateTabErrorBadge(tabSelector, errorCount) {
            const tabEl = $(tabSelector);
            const badge = tabEl.find('.tab-error-badge');
            if (errorCount > 0) {
                badge.removeClass('d-none').text(errorCount);
                tabEl.addClass('text-danger');
            } else {
                badge.addClass('d-none').text('0');
                tabEl.removeClass('text-danger');
            }
        }

        function validateTab1() {
            const errors = [];
            let firstInvalid = null;

            // 1. Bill Date
            const $date = $('#inputDate');
            if (!$date.val() || $date.val().trim() === '') {
                const msg = 'The Bill Date field is required.';
                errors.push(msg);
                $date.addClass('is-invalid');
                $date.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $date;
            } else {
                $date.removeClass('is-invalid');
                $date.siblings('.invalid-feedback').css('display', '');
            }

            // 2. Client
            const $client = $('#clientSelect');
            if (!$client.val()) {
                const msg = 'The Client / Company Name field is required.';
                errors.push(msg);
                $client.addClass('is-invalid');
                $client.next('.select2-container').find('.select2-selection').addClass('is-invalid border-danger');
                $('#clientErrorFeedback').removeClass('d-none').addClass('d-block').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $client.next('.select2-container').length ? $client.next('.select2-container') : $client;
            } else {
                $client.removeClass('is-invalid');
                $client.next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
                $('#clientErrorFeedback').removeClass('d-block').addClass('d-none').css('display', '');
            }

            // 3. Rental From Date
            const $fromDate = $('#inputFromDate');
            if (!$fromDate.val() || $fromDate.val().trim() === '') {
                const msg = 'The Rental From Date field is required.';
                errors.push(msg);
                $fromDate.addClass('is-invalid');
                $fromDate.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $fromDate;
            } else {
                $fromDate.removeClass('is-invalid');
                $fromDate.siblings('.invalid-feedback').css('display', '');
            }

            // 4. Rental To Date
            const $toDate = $('#inputToDate');
            if (!$toDate.val() || $toDate.val().trim() === '') {
                const msg = 'The Rental To Date field is required.';
                errors.push(msg);
                $toDate.addClass('is-invalid');
                $toDate.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $toDate;
            } else if ($fromDate.val() && $toDate.val() < $fromDate.val()) {
                const msg = 'The Rental To Date must be on or after Rental From Date.';
                errors.push(msg);
                $toDate.addClass('is-invalid');
                $toDate.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $toDate;
            } else {
                $toDate.removeClass('is-invalid');
                $toDate.siblings('.invalid-feedback').css('display', '');
            }

            // 5. Godown
            const $godown = $('#godownSelect');
            if (!$godown.val() || $godown.val().trim() === '') {
                const msg = 'The Dispatch Godown field is required.';
                errors.push(msg);
                $godown.addClass('is-invalid');
                $godown.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $godown;
            } else {
                $godown.removeClass('is-invalid');
                $godown.siblings('.invalid-feedback').css('display', '');
            }

            // 6. Sale Account
            const $saleAcc = $('#saleAccountSelect');
            if (!$saleAcc.val() || $saleAcc.val().trim() === '') {
                const msg = 'The Sale Account field is required.';
                errors.push(msg);
                $saleAcc.addClass('is-invalid');
                $saleAcc.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $saleAcc;
            } else {
                $saleAcc.removeClass('is-invalid');
                $saleAcc.siblings('.invalid-feedback').css('display', '');
            }

            // 7. Tax Category
            const $taxCat = $('#taxCategorySelect');
            if (!$taxCat.val() || $taxCat.val().trim() === '') {
                const msg = 'The Tax Category field is required.';
                errors.push(msg);
                $taxCat.addClass('is-invalid');
                $taxCat.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $taxCat;
            } else {
                $taxCat.removeClass('is-invalid');
                $taxCat.siblings('.invalid-feedback').css('display', '');
            }

            // 8. Site Address
            const $siteAddress = $('#siteAddressInput');
            if (!$siteAddress.val() || $siteAddress.val().trim() === '') {
                const msg = 'The Site Address field is required.';
                errors.push(msg);
                $siteAddress.addClass('is-invalid');
                $siteAddress.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $siteAddress;
            } else {
                $siteAddress.removeClass('is-invalid');
                $siteAddress.siblings('.invalid-feedback').css('display', '');
            }

            // 9. Billing Address
            const $billingAddress = $('#billingAddressInput');
            if (!$billingAddress.val() || $billingAddress.val().trim() === '') {
                const msg = 'The Billing Address field is required.';
                errors.push(msg);
                $billingAddress.addClass('is-invalid');
                $billingAddress.siblings('.invalid-feedback').text(msg).css('display', 'block');
                if (!firstInvalid) firstInvalid = $billingAddress;
            } else {
                $billingAddress.removeClass('is-invalid');
                $billingAddress.siblings('.invalid-feedback').css('display', '');
            }

            // 10. Line Items Table Validation (Matching Issue & Receive Client module standard)
            let validItemCount = 0;
            let partialItemError = false;

            $('#billingItemsBody tr').each(function() {
                const tr = $(this);
                const $itemSelect = tr.find('.row-item-select');
                const $qtyInput = tr.find('.row-qty');
                const $rateInput = tr.find('.row-rate');
                const $rowFrom = tr.find('.row-from-date');
                const $rowTo = tr.find('.row-to-date');

                const itemVal = $itemSelect.val();
                const qtyRaw = $qtyInput.val();
                const qtyVal = parseFloat(qtyRaw) || 0;
                const rateRaw = $rateInput.val();
                const rateVal = parseFloat(rateRaw);
                const fromVal = $rowFrom.val();
                const toVal = $rowTo.val();

                const hasAnyInput = itemVal || (qtyRaw !== '' && !isNaN(qtyVal)) || (rateRaw !== '' && !isNaN(rateVal));

                if (hasAnyInput) {
                    // Check item
                    if (!itemVal) {
                        partialItemError = true;
                        $itemSelect.addClass('is-invalid');
                        $itemSelect.next('.select2-container').find('.select2-selection').addClass('is-invalid border-danger');
                        $itemSelect.siblings('.invalid-feedback').text('The Item Code field is required.').css('display', 'block');
                        errors.push('The Item Code field is required.');
                        if (!firstInvalid) firstInvalid = $itemSelect.next('.select2-container').length ? $itemSelect.next('.select2-container') : $itemSelect;
                    } else {
                        $itemSelect.removeClass('is-invalid');
                        $itemSelect.next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
                        $itemSelect.siblings('.invalid-feedback').css('display', '');
                    }

                    // Check from date
                    if (!fromVal) {
                        partialItemError = true;
                        $rowFrom.addClass('is-invalid');
                        $rowFrom.siblings('.invalid-feedback').text('The From Date field is required.').css('display', 'block');
                        errors.push('The From Date field is required.');
                        if (!firstInvalid) firstInvalid = $rowFrom;
                    } else {
                        $rowFrom.removeClass('is-invalid');
                        $rowFrom.siblings('.invalid-feedback').css('display', '');
                    }

                    // Check to date
                    if (!toVal) {
                        partialItemError = true;
                        $rowTo.addClass('is-invalid');
                        $rowTo.siblings('.invalid-feedback').text('The To Date field is required.').css('display', 'block');
                        errors.push('The To Date field is required.');
                        if (!firstInvalid) firstInvalid = $rowTo;
                    } else if (fromVal && toVal < fromVal) {
                        partialItemError = true;
                        $rowTo.addClass('is-invalid');
                        $rowTo.siblings('.invalid-feedback').text('The To Date must be on or after From Date.').css('display', 'block');
                        errors.push('The To Date must be on or after From Date.');
                        if (!firstInvalid) firstInvalid = $rowTo;
                    } else {
                        $rowTo.removeClass('is-invalid');
                        $rowTo.siblings('.invalid-feedback').css('display', '');
                    }

                    // Check quantity (allows 0 or negative closing balance when mid-period slabs exist)
                    if (qtyRaw === '' || isNaN(qtyVal)) {
                        partialItemError = true;
                        $qtyInput.addClass('is-invalid');
                        $qtyInput.siblings('.invalid-feedback').text('The Quantity field is required.').css('display', 'block');
                        errors.push('The Quantity field is required.');
                        if (!firstInvalid) firstInvalid = $qtyInput;
                    } else {
                        $qtyInput.removeClass('is-invalid');
                        $qtyInput.siblings('.invalid-feedback').css('display', '');
                    }

                    // Check rate
                    if (rateRaw === '' || isNaN(rateVal) || rateVal < 0) {
                        partialItemError = true;
                        $rateInput.addClass('is-invalid');
                        $rateInput.siblings('.invalid-feedback').text('The Rate field is required.').css('display', 'block');
                        errors.push('The Rate field is required.');
                        if (!firstInvalid) firstInvalid = $rateInput;
                    } else {
                        $rateInput.removeClass('is-invalid');
                        $rateInput.siblings('.invalid-feedback').css('display', '');
                    }

                    if (itemVal && qtyRaw !== '' && !isNaN(qtyVal) && !isNaN(rateVal) && rateVal >= 0 && fromVal && toVal) {
                        validItemCount++;
                    }
                } else {
                    // Row is completely empty - clear any invalid state
                    $itemSelect.removeClass('is-invalid');
                    $itemSelect.next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');
                    $itemSelect.siblings('.invalid-feedback').css('display', '');
                    $rowFrom.removeClass('is-invalid');
                    $rowFrom.siblings('.invalid-feedback').css('display', '');
                    $rowTo.removeClass('is-invalid');
                    $rowTo.siblings('.invalid-feedback').css('display', '');
                    $qtyInput.removeClass('is-invalid');
                    $qtyInput.siblings('.invalid-feedback').css('display', '');
                    $rateInput.removeClass('is-invalid');
                    $rateInput.siblings('.invalid-feedback').css('display', '');
                }
            });

            if (validItemCount === 0 && !partialItemError) {
                // If no row has any input, highlight the first row item select and quantity
                const firstRow = $('#billingItemsBody tr:first');
                if (firstRow.length) {
                    const firstSelect = firstRow.find('.row-item-select');
                    firstSelect.addClass('is-invalid');
                    firstSelect.next('.select2-container').find('.select2-selection').addClass('is-invalid border-danger');
                    firstSelect.siblings('.invalid-feedback').text('The Item Code field is required.').css('display', 'block');

                    const firstQty = firstRow.find('.row-qty');
                    firstQty.addClass('is-invalid');
                    firstQty.siblings('.invalid-feedback').text('The Quantity field is required.').css('display', 'block');

                    if (!firstInvalid) firstInvalid = firstSelect.next('.select2-container').length ? firstSelect.next('.select2-container') : firstSelect;
                }
                errors.push('The Line Items field is required. Please add at least one line item with Quantity > 0.');
                $('#tableItemErrorFeedback').removeClass('d-none');
            } else {
                $('#tableItemErrorFeedback').addClass('d-none');
            }

            updateTabErrorBadge('#items-tab', errors.length);
            return { valid: errors.length === 0, errors, firstInvalid };
        }

        function validateTab2() {
            const errors = [];
            let firstInvalid = null;

            const requiredChargesFields = [
                { name: 'breakage_charges', label: 'Breakage Charges' },
                { name: 'loss_charges', label: 'Loss Charges' },
                { name: 'repair_charges', label: 'Repair Charges' },
                { name: 'cartage', label: 'Cartage / Freight Charges' },
                { name: 'loading', label: 'Loading Charges' },
                { name: 'unloading', label: 'Unloading Charges' },
                { name: 'laffa', label: 'LAFFA Charges' },
                { name: 'miscellaneous', label: 'Miscellaneous' },
                { name: 'dismantling_charges', label: 'Dismantling' },
                { name: 'painting_charges', label: 'Painting' },
                { name: 'green_tax', label: 'Green Tax' }
            ];

            requiredChargesFields.forEach(field => {
                const input = $(`[name="${field.name}"]`);
                if (input.length) {
                    const val = input.val();
                    if (val === '' || val === null || val === undefined || (typeof val === 'string' && val.trim() === '')) {
                        const msg = `The ${field.label} field is required.`;
                        errors.push(msg);
                        input.addClass('is-invalid');
                        input.closest('.mb-3, .mb-0, .col-6, div').find('.invalid-feedback').text(msg).css('display', 'block');
                        if (!firstInvalid) firstInvalid = input;
                    } else if (isNaN(parseFloat(val)) || parseFloat(val) < 0) {
                        const msg = `The ${field.label} must be 0 or a positive number.`;
                        errors.push(msg);
                        input.addClass('is-invalid');
                        input.closest('.mb-3, .mb-0, .col-6, div').find('.invalid-feedback').text(msg).css('display', 'block');
                        if (!firstInvalid) firstInvalid = input;
                    } else {
                        input.removeClass('is-invalid');
                        input.closest('.mb-3, .mb-0, .col-6, div').find('.invalid-feedback').css('display', '');
                    }
                }
            });

            updateTabErrorBadge('#charges-tab', errors.length);
            return { valid: errors.length === 0, errors, firstInvalid };
        }

        function validateTab3() {
            const errors = [];
            let firstInvalid = null;

            const requiredTaxFields = [
                { name: 'narration', label: 'Narration / Bill Remarks' },
                { name: 'irn', label: 'IRN (Invoice Reference Number)' },
                { name: 'code_away_from_provision', label: 'Code away from Provision' },
                { name: 'ack_no', label: 'Acknowledgment No (Ack No)' },
                { name: 'ack_date', label: 'Acknowledgment Date' },
                { name: 'new_bill_against_old_cancelled', label: 'New Bill against old cancelled reference' }
            ];

            requiredTaxFields.forEach(field => {
                const input = $(`[name="${field.name}"]`);
                if (input.length) {
                    const val = input.val();
                    if (!val || (typeof val === 'string' && val.trim() === '')) {
                        const msg = `The ${field.label} field is required.`;
                        errors.push(msg);
                        input.addClass('is-invalid');
                        input.closest('.mb-3, .mb-0, .col-12, .col-md-6, div').find('.invalid-feedback').text(msg).css('display', 'block');
                        if (!firstInvalid) firstInvalid = input;
                    } else {
                        input.removeClass('is-invalid');
                        input.closest('.mb-3, .mb-0, .col-12, .col-md-6, div').find('.invalid-feedback').css('display', '');
                    }
                }
            });

            const netAmtVal = parseFloat($('#inputNetAmt').val());
            if (isNaN(netAmtVal) || netAmtVal <= 0) {
                const msg = 'The Net Amount calculation is required and must be greater than zero.';
                errors.push(msg);
                if (!firstInvalid) firstInvalid = $('#displayFinalNetAmt');
            }

            updateTabErrorBadge('#tax-tab', errors.length);
            return { valid: errors.length === 0, errors, firstInvalid };
        }

        // Form Submit Validation
        $('#billingForm').on('submit', function(e) {
            const res1 = validateTab1();
            const res2 = validateTab2();
            const res3 = validateTab3();

            const allErrors = [...res1.errors, ...res2.errors, ...res3.errors];

            if (allErrors.length > 0) {
                e.preventDefault();

                let targetTab = null;
                let targetEl = null;

                if (!res1.valid) {
                    targetTab = '#items-tab';
                    targetEl = res1.firstInvalid;
                } else if (!res2.valid) {
                    targetTab = '#charges-tab';
                    targetEl = res2.firstInvalid;
                } else if (!res3.valid) {
                    targetTab = '#tax-tab';
                    targetEl = res3.firstInvalid;
                }

                if (targetTab) {
                    const tabBtn = document.querySelector(targetTab);
                    if (tabBtn) bootstrap.Tab.getOrCreateInstance(tabBtn).show();
                }

                if (targetEl && targetEl.length) {
                    setTimeout(() => {
                        targetEl[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        targetEl.focus();
                    }, 150);
                }

                showErpToast('Please correct the validation errors in the highlighted fields.', false);
                return false;
            }
        });
    });

    function addRow(data = {}) {
        rowCounter++;
        const sNo = rowCounter;

        let optionsHtml = '<option value="">-- Choose Item --</option>';
        masterItems.forEach(item => {
            const isSel = (data.item_id && data.item_id == item.id) || (data.item_code && data.item_code == item.item_code) ? 'selected' : '';
            optionsHtml += `<option value="${item.id}" 
                                   data-code="${item.item_code}" 
                                   data-name="${item.name}" 
                                   data-group="${item.category || 'SHUTTERING'}" 
                                   data-rate="${item.unit_price || 0}"
                                   ${isSel}>
                                   ${item.item_code} - ${item.name}
                            </option>`;
        });

        const itemCode = data.item_code || '';
        const itemName = data.item_name || '';
        const itemGroup = data.item_group || 'SHUTTERING';
        const fromDate = data.from_date || $('#inputFromDate').val() || '';
        const toDate = data.to_date || $('#inputToDate').val() || '';
        const qty = data.quantity !== undefined ? data.quantity : '';
        const days = data.days !== undefined ? data.days : 0;
        const daysQty = data.days_qty !== undefined ? data.days_qty : 0;
        const rate = data.rate !== undefined ? data.rate : '';
        const amt = data.amt !== undefined ? data.amt : '0.00';
        const disPercent = data.dis_percent !== undefined ? data.dis_percent : '0';
        const disAmt = data.dis_amt !== undefined ? data.dis_amt : '0.00';
        const amtAfterDis = data.amt_after_dis !== undefined ? data.amt_after_dis : '0.00';
        const totalAmt = data.total_amt !== undefined ? data.total_amt : '0.00';
        const slabs = Array.isArray(data.slabs) ? data.slabs : [];

        let slabsHtml = '';
        if (slabs.length > 1) {
            slabsHtml = '<div class="row-slabs-preview mt-1 p-1 bg-light rounded border font-monospace" style="font-size: 0.7rem;">' +
                slabs.map(s => `<div class="d-flex justify-content-between gap-2 text-muted"><span>${s.label}</span><span>${s.period} (${s.days}d &rarr; ${s.number})</span></div>`).join('') +
                '</div>';
        }

        const rowHtml = `
            <tr id="billingRow_${sNo}">
                <td class="text-center font-monospace text-muted row-sno">${$('#billingItemsBody tr').length + 1}</td>
                <td>
                    <select name="items[${sNo}][item_id]" class="form-select form-select-sm row-item-select select2-item">
                        ${optionsHtml}
                    </select>
                    <div class="invalid-feedback">The Item Code field is required.</div>
                    <input type="hidden" name="items[${sNo}][item_code]" class="row-code-hidden" value="${itemCode}">
                    <input type="hidden" name="items[${sNo}][item_name]" class="row-item-name" value="${itemName}">
                    ${slabsHtml}
                </td>
                <td>
                    <span class="badge bg-light text-dark border row-group-badge">${itemGroup}</span>
                    <div class="font-monospace text-muted mt-1" style="font-size: 0.7rem;">SAC: 997313</div>
                    <input type="hidden" name="items[${sNo}][item_group]" class="row-item-group" value="${itemGroup}">
                </td>
                <td>
                    <input type="date" name="items[${sNo}][from_date]" class="form-control form-control-sm font-monospace row-from-date" value="${fromDate}">
                    <div class="invalid-feedback">The From Date field is required.</div>
                </td>
                <td>
                    <input type="date" name="items[${sNo}][to_date]" class="form-control form-control-sm font-monospace row-to-date" value="${toDate}">
                    <div class="invalid-feedback">The To Date field is required.</div>
                </td>
                <td>
                    <input type="number" step="0.01" name="items[${sNo}][quantity]" class="form-control form-control-sm text-end font-monospace fw-bold row-qty" value="${qty}" placeholder="0">
                    <div class="invalid-feedback">The Quantity field is required.</div>
                </td>
                <td>
                    <input type="number" step="0.01" name="items[${sNo}][days_qty]" class="form-control form-control-sm text-end font-monospace bg-light row-days-qty" value="${daysQty}" readonly>
                    <input type="hidden" name="items[${sNo}][days]" class="row-days" value="${days}">
                    <div class="small text-muted text-end mt-1 row-days-label font-monospace" style="font-size: 0.7rem;">${days > 0 ? days + ' day(s)' : ''}</div>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" name="items[${sNo}][rate]" class="form-control form-control-sm text-end font-monospace row-rate" value="${rate}" placeholder="0.00">
                    <div class="invalid-feedback">The Rate field is required.</div>
                </td>
                <td>
                    <input type="number" step="0.01" name="items[${sNo}][amt]" class="form-control form-control-sm text-end font-monospace bg-light row-amt" value="${amt}" readonly>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" max="100" name="items[${sNo}][dis_percent]" class="form-control form-control-sm text-end font-monospace row-dis-percent" value="${disPercent}">
                </td>
                <td>
                    <input type="number" step="0.01" min="0" name="items[${sNo}][dis_amt]" class="form-control form-control-sm text-end font-monospace bg-light row-dis-amt" value="${disAmt}" readonly>
                </td>
                <td>
                    <input type="number" step="0.01" name="items[${sNo}][total_amt]" class="form-control form-control-sm text-end font-monospace fw-bold text-success bg-light row-total-amt" value="${totalAmt}" readonly>
                    <input type="hidden" name="items[${sNo}][amt_after_dis]" class="row-amt-after-dis" value="${amtAfterDis}">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-xs p-1 border-0 btn-remove-row" title="Delete Row">
                        <i class="bi bi-dash-circle fs-5"></i>
                    </button>
                </td>
            </tr>
        `;

        const $tr = $(rowHtml);
        if (slabs.length > 1) {
            $tr.data('slabs-locked', true);
            $tr.data('locked-days-qty', parseFloat(daysQty) || 0);
        }
        $('#billingItemsBody').append($tr);

        // Initialize Select2 on this row
        if ($.fn.select2) {
            $tr.find('.row-item-select').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Choose Item --',
                allowClear: true,
                width: '100%'
            });
        }

        // On item change
        $tr.find('.row-item-select').on('change', function() {
            const sel = $(this).find('option:selected');
            const code = sel.data('code') || '';
            const name = sel.data('name') || '';
            const group = sel.data('group') || 'SHUTTERING';
            const rate = parseFloat(sel.data('rate')) || 0;

            $tr.find('.row-code-hidden').val(code);
            $tr.find('.row-item-name').val(name);
            $tr.find('.row-item-group').val(group);
            $tr.find('.row-group-badge').text(group);

            if (!$tr.find('.row-rate').val() || $tr.find('.row-rate').val() == '0') {
                $tr.find('.row-rate').val(rate.toFixed(2));
            }

            $(this).removeClass('is-invalid');
            $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid border-danger');

            recalcRow($tr);
            recalcTotals();
        });

        recalcRow($tr);
        recalcTotals();
        return $tr;
    }

    function reindexRows() {
        $('#billingItemsBody tr').each(function(index) {
            $(this).find('.row-sno').text(index + 1);
        });
    }

    function recalcRow(tr) {
        const fromDateStr = tr.find('.row-from-date').val();
        const toDateStr = tr.find('.row-to-date').val();
        let days = 0;

        if (fromDateStr && toDateStr) {
            const d1 = new Date(fromDateStr);
            const d2 = new Date(toDateStr);
            const diffTime = d2.getTime() - d1.getTime();
            days = Math.max(1, Math.round(diffTime / (1000 * 3600 * 24)) + 1);
        }

        tr.find('.row-days').val(days);
        tr.find('.row-days-label').text(days > 0 ? `${days} day(s)` : '');

        const qty = parseFloat(tr.find('.row-qty').val()) || 0;
        let daysQty = 0;
        if (tr.data('slabs-locked') === true) {
            daysQty = parseFloat(tr.data('locked-days-qty')) || 0;
        } else {
            daysQty = days > 0 ? (days * qty) : qty;
        }
        tr.find('.row-days-qty').val(daysQty.toFixed(2));

        const rate = parseFloat(tr.find('.row-rate').val()) || 0;
        const amt = daysQty * rate;
        tr.find('.row-amt').val(amt.toFixed(2));

        const disPercent = parseFloat(tr.find('.row-dis-percent').val()) || 0;
        const disAmt = amt * (disPercent / 100);
        tr.find('.row-dis-amt').val(disAmt.toFixed(2));

        const amtAfterDis = Math.max(0, amt - disAmt);
        tr.find('.row-amt-after-dis').val(amtAfterDis.toFixed(2));
        tr.find('.row-total-amt').val(amtAfterDis.toFixed(2));
    }

    function recalcTotals() {
        let totalQty = 0;
        let totalDaysQty = 0;
        let totalBaseAmt = 0;
        let totalDisAmt = 0;
        let totalLineAmt = 0;

        const balanceParts = [];
        $('#billingItemsBody tr').each(function() {
            const name = ($(this).find('.row-item-name').val() || '').trim();
            const qVal = parseFloat($(this).find('.row-qty').val());
            if (name && !isNaN(qVal)) {
                balanceParts.push(`${name.toUpperCase()} - ${Number.isInteger(qVal) ? qVal : qVal.toFixed(2)}`);
            }
            totalQty += qVal || 0;
            totalDaysQty += parseFloat($(this).find('.row-days-qty').val()) || 0;
            totalBaseAmt += parseFloat($(this).find('.row-amt').val()) || 0;
            totalDisAmt += parseFloat($(this).find('.row-dis-amt').val()) || 0;
            totalLineAmt += parseFloat($(this).find('.row-total-amt').val()) || 0;
        });

        if (balanceParts.length > 0) {
            $('#liveBalanceQtyBar').show();
            $('#liveBalanceQtyText').text(balanceParts.join(' , '));
        } else {
            $('#liveBalanceQtyBar').hide();
        }

        // Update Table Footers
        $('#tfootTotalQty').text(totalQty.toFixed(2));
        $('#tfootTotalDaysQty').text(totalDaysQty.toFixed(2));
        $('#tfootTotalBaseAmt').text('â‚¹' + totalBaseAmt.toFixed(2));
        $('#tfootTotalDisAmt').text('â‚¹' + totalDisAmt.toFixed(2));
        $('#tfootTotalLineAmt').text('â‚¹' + totalLineAmt.toFixed(2));

        // Update Stat Badges
        $('#statTotalQuantity').text(totalQty.toFixed(2));
        $('#statTotalDaysQty').text(totalDaysQty.toFixed(2));
        $('#statTotalHireAmt').text('â‚¹' + totalLineAmt.toFixed(2));

        // Sub-bar / Overall discount handling
        $('#inputHireChargesBeforeDis').val(totalBaseAmt.toFixed(2));

        let finalHireAmt = totalLineAmt;
        if ($('#chkDiscount').is(':checked')) {
            const overallDisPercent = parseFloat($('#inputDiscountPercent').val()) || 0;
            if (overallDisPercent > 0) {
                const overallDisAmt = totalBaseAmt * (overallDisPercent / 100);
                $('#inputDiscountAmt').val(overallDisAmt.toFixed(2));
                finalHireAmt = Math.max(0, totalBaseAmt - overallDisAmt);
            } else {
                const overallDisAmt = parseFloat($('#inputDiscountAmt').val()) || 0;
                finalHireAmt = Math.max(0, totalBaseAmt - overallDisAmt);
            }
        }
        $('#inputTotalHireAmt').val(finalHireAmt.toFixed(2));
        $('#displayNetHireCharges').text('â‚¹' + finalHireAmt.toFixed(2));

        // Additional Charges
        let chargesTotal = 0;
        $('.calc-charge-input').each(function() {
            chargesTotal += parseFloat($(this).val()) || 0;
        });

        // Taxable Amount
        const taxableAmt = finalHireAmt + chargesTotal;
        $('#calcTaxableAmt').val(taxableAmt.toFixed(2));
        $('#displayTaxableAmt').text('â‚¹' + taxableAmt.toFixed(2));

        // GST Taxes Calculation
        let cgstAmt = 0;
        if ($('#chkCGST').is(':checked')) {
            const cgstPercent = parseFloat($('#calcCgstPercent').val()) || 0;
            cgstAmt = taxableAmt * (cgstPercent / 100);
            $('#calcCgstAmt').val(cgstAmt.toFixed(2));
        } else {
            $('#calcCgstAmt').val('0.00');
        }

        let sgstAmt = 0;
        if ($('#chkSGST').is(':checked')) {
            const sgstPercent = parseFloat($('#calcSgstPercent').val()) || 0;
            sgstAmt = taxableAmt * (sgstPercent / 100);
            $('#calcSgstAmt').val(sgstAmt.toFixed(2));
        } else {
            $('#calcSgstAmt').val('0.00');
        }

        let igstAmt = 0;
        if ($('#chkIGST').is(':checked')) {
            const igstPercent = parseFloat($('#calcIgstPercent').val()) || 0;
            igstAmt = taxableAmt * (igstPercent / 100);
            $('#calcIgstAmt').val(igstAmt.toFixed(2));
        } else {
            $('#calcIgstAmt').val('0.00');
        }

        // TCS Calculation
        let tcsAmt = 0;
        const tcsPercent = parseFloat($('#calcTcsPercent').val()) || 0;
        if (tcsPercent > 0) {
            tcsAmt = (taxableAmt + cgstAmt + sgstAmt + igstAmt) * (tcsPercent / 100);
            $('#calcTcsAmt').val(tcsAmt.toFixed(2));
        } else {
            $('#calcTcsAmt').val('0.00');
        }

        let unroundedNet = taxableAmt + cgstAmt + sgstAmt + igstAmt + tcsAmt;

        // Round Off
        let roundOffAmt = 0;
        let finalNet = unroundedNet;
        if ($('#chkRoundOff').is(':checked')) {
            finalNet = Math.round(unroundedNet);
            roundOffAmt = finalNet - unroundedNet;
            $('#calcRoundOffAmt').val(roundOffAmt.toFixed(2));
        } else {
            $('#calcRoundOffAmt').val('0.00');
        }

        // Update Net Amount in display and hidden input
        const formattedNet = 'â‚¹' + finalNet.toFixed(2);
        $('#displayFinalNetAmt').text(formattedNet);
        $('#statNetAmt').text(formattedNet);
        $('#inputNetAmt').val(finalNet.toFixed(2));
    }
</script>
@endpush
