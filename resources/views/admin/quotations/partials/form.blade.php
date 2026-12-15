@php
    $isEdit = isset($quotation);
    $quotationNo = old('quotation_no', $isEdit ? $quotation->quotation_no : $nextQuotationNo);
    $quotationDate = old('date', $isEdit ? $quotation->date?->format('Y-m-d') : $defaultDate);
    $validUntil = old('valid_until', $isEdit ? $quotation->valid_until?->format('Y-m-d') : $defaultValidUntil);
    $selectedClientId = old('client_id', $isEdit ? $quotation->client_id : '');
    $contractorName = old('contractor_name', $isEdit ? $quotation->contractor_name : '');
    $selectedGodown = old('godown', $isEdit ? $quotation->godown : 'SUMIT SHUTTERING STORE(GJ)');
    $siteAddress = old('site_address', $isEdit ? $quotation->site_address : '');
    $billingAddress = old('billing_address', $isEdit ? $quotation->billing_address : '');
    $gstRate = old('gst_rate', $isEdit ? $quotation->gst_rate : 18);
    $termsText = old('terms_conditions', $isEdit ? $quotation->terms_conditions : $defaultTerms);
    $remarks = old('remarks', $isEdit ? $quotation->remarks : '');
    $selectedStatus = old('status', $isEdit ? $quotation->status : 'Pending');

    $existingItems = old('items');
    if ($existingItems === null && $isEdit) {
        $existingItems = $quotation->items->map(function ($it) {
            return [
                'item_id' => $it->item_id,
                'item_code' => $it->item_code,
                'item_name' => $it->item_name,
                'quantity' => (float) $it->quantity,
                'rate_rpd' => (float) $it->rate_rpd,
                'loss_charge' => (float) $it->loss_charge,
                'days' => (int) $it->days,
                'rental_amt' => (float) $it->rental_amt,
                'security_amt' => (float) $it->security_amt,
                'weight' => (float) $it->weight,
                'total_weight' => (float) $it->total_weight,
            ];
        })->values()->toArray();
    }
@endphp

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single {
            height: 36px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.375rem !important;
            display: flex !important;
            align-items: center !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 5px !important;
        }
        .table-qt-items .select2-container .select2-selection--single {
            height: 31px !important;
            min-height: 31px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.25rem !important;
            display: flex !important;
            align-items: center !important;
            font-size: 0.8rem !important;
        }
        .table-qt-items .select2-container .select2-selection--single .select2-selection__rendered {
            line-height: 29px !important;
            font-size: 0.8rem !important;
            padding-left: 0.45rem !important;
        }
        .table-qt-items .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 2px !important;
        }
        .table-qt-items thead th {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            vertical-align: middle;
            padding: 8px 6px;
        }
        .table-qt-items tbody td {
            vertical-align: top;
            padding: 6px 5px;
        }
        .badge-pill-stat {
            font-size: 0.82rem;
            padding: 6px 12px;
            border-radius: 9999px;
        }
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #dc3545 !important;
        }
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.75rem;
            color: #dc3545;
            font-weight: 500;
        }
        .is-invalid ~ .invalid-feedback {
            display: block;
        }
    </style>
@endpush

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-exclamation-octagon-fill fs-5"></i>
            <h6 class="mb-0 fw-bold">Please fix the following validation errors:</h6>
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
                <i class="bi bi-file-earmark-check fs-3"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-white">
                    Shuttering Quotation
                    <span class="badge bg-primary text-white ms-2 font-monospace">{{ $quotationNo }}</span>
                </h5>
                <div class="small text-white-50">Monthly Hire Rate, Loss Charge, Security Deposit &amp; Weight Quotation</div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="badge bg-success-subtle text-success border border-success-subtle badge-pill-stat">
                <span>Rental Amt: </span><strong class="font-monospace" id="statRentalAmt">₹0.00</strong>
            </div>
            <div class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle badge-pill-stat">
                <span>Security Amt: </span><strong class="font-monospace" id="statSecurityAmt">₹0.00</strong>
            </div>
            <div class="badge bg-info-subtle text-info border border-info-subtle badge-pill-stat">
                <span>Total Wt: </span><strong class="font-monospace" id="statTotalWeight">0.00 kg</strong>
            </div>
            <div class="badge bg-primary text-white badge-pill-stat">
                <span>Grand Total: </span><strong class="font-monospace" id="statGrandTotal">₹0.00</strong>
            </div>
        </div>
    </div>
</div>

<!-- Header Details Card -->
<div class="card card-erp shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-building text-primary me-2"></i>Quotation &amp; Contractor Details
        </h6>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Quotation No. <span class="text-danger">*</span></label>
                <input type="text" name="quotation_no" id="quotationNoInput" class="form-control form-control-sm font-monospace fw-bold @error('quotation_no') is-invalid @enderror" value="{{ $quotationNo }}" placeholder="e.g. SSS00076">
                <div class="invalid-feedback" id="err_quotation_no">@error('quotation_no'){{ $message }}@else The Quotation No. field is required.@enderror</div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Quotation Date <span class="text-danger">*</span></label>
                <input type="date" name="date" id="quotationDateInput" class="form-control form-control-sm @error('date') is-invalid @enderror" value="{{ $quotationDate }}">
                <div class="invalid-feedback" id="err_date">@error('date'){{ $message }}@else The Quotation Date field is required.@enderror</div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Valid Until</label>
                <input type="date" name="valid_until" id="validUntilInput" class="form-control form-control-sm @error('valid_until') is-invalid @enderror" value="{{ $validUntil }}">
                <div class="invalid-feedback" id="err_valid_until">@error('valid_until'){{ $message }}@else The Valid Until date must be on or after Quotation Date.@enderror</div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="Pending" {{ $selectedStatus === 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ $selectedStatus === 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Cancelled" {{ $selectedStatus === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Select Existing Client (Optional)</label>
                <select name="client_id" id="clientSelect" class="form-select form-select-sm select2-client">
                    <option value="">-- Optional: Pick Client to Auto-fill --</option>
                    @foreach ($clientsList as $client)
                        <option value="{{ $client->id }}"
                                data-code="{{ $client->client_code }}"
                                data-name="{{ $client->name }}"
                                data-site="{{ $client->site_address }}"
                                data-billing="{{ $client->permanent_address }}"
                                {{ (string) $selectedClientId === (string) $client->id ? 'selected' : '' }}>
                            {{ $client->client_code ? '['.$client->client_code.'] ' : '' }}{{ $client->name }} {{ $client->phone ? '(' . $client->phone . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Name of Contractor / Party <span class="text-danger">*</span></label>
                <input type="text" name="contractor_name" id="contractorNameInput" class="form-control form-control-sm fw-bold @error('contractor_name') is-invalid @enderror" placeholder="e.g. BUILD-BLUE DESIGN CONSTRUCTION" value="{{ $contractorName }}">
                <div class="invalid-feedback" id="err_contractor_name">@error('contractor_name'){{ $message }}@else The Name of Contractor / Party field is required.@enderror</div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Godown / Office</label>
                <select name="godown" id="godownSelect" class="form-select form-select-sm @error('godown') is-invalid @enderror">
                    @foreach ($godownsList as $g)
                        <option value="{{ $g->name }}" {{ $selectedGodown === $g->name ? 'selected' : '' }}>{{ $g->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback" id="err_godown">@error('godown'){{ $message }}@else The Godown / Office field is required.@enderror</div>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold text-muted mb-1">Site Address</label>
                <textarea name="site_address" id="siteAddressInput" class="form-control form-control-sm" rows="2" placeholder="Project / site location...">{{ $siteAddress }}</textarea>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold text-muted mb-1">Billing Address</label>
                <textarea name="billing_address" id="billingAddressInput" class="form-control form-control-sm" rows="2" placeholder="Contractor billing address...">{{ $billingAddress }}</textarea>
            </div>
        </div>
    </div>
</div>

<!-- Line Items Table Card -->
<div class="card card-erp shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-table text-primary me-2"></i>Quotation Schedule of Items</h6>
            <div class="small text-muted">Pick an item from catalog or enter item name directly. Rental Amt = Qty &times; Rate (RPD) &times; Days.</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm" style="width: 170px;">
                <span class="input-group-text bg-light">Default Days</span>
                <input type="text" inputmode="numeric" id="bulkDaysInput" class="form-control text-end font-monospace qt-integer" value="30">
                <button type="button" class="btn btn-outline-secondary" id="btnApplyDaysAll" title="Apply days to all rows">Apply</button>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 shadow-sm" id="btnAddRow">
                <i class="bi bi-plus-circle"></i> Add Item
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <!-- Inline Table Validation Alert -->
        <div id="tableItemErrorFeedback" class="alert alert-danger alert-sm py-2 px-3 m-3 mb-2 {{ $errors->has('items') ? '' : 'd-none' }} d-flex align-items-center gap-2 small shadow-sm">
            <i class="bi bi-exclamation-triangle-fill fs-6 text-danger"></i>
            <span id="tableItemErrorText">{{ $errors->first('items') ?: 'Please add at least one valid line item (Item Name, Qty > 0, Rate >= 0, Days >= 1).' }}</span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-qt-items align-middle mb-0" id="quotationItemsTable">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 42px;">SNo.</th>
                        <th style="min-width: 165px;">Catalog Item (Optional)</th>
                        <th style="min-width: 185px;">Items <span class="text-danger">*</span></th>
                        <th class="text-end" style="width: 82px;">Qty <span class="text-danger">*</span></th>
                        <th class="text-end" style="width: 92px;">Rate (RPD) <span class="text-danger">*</span></th>
                        <th class="text-end" style="width: 90px;">Loss Charge</th>
                        <th class="text-end" style="width: 78px;">Days <span class="text-danger">*</span></th>
                        <th class="text-end" style="width: 105px;">Rental Amt</th>
                        <th class="text-end" style="width: 100px;">Security Amt</th>
                        <th class="text-end" style="width: 85px;">Weight</th>
                        <th class="text-end" style="width: 100px;">Total Weight</th>
                        <th class="text-center" style="width: 44px;">Del</th>
                    </tr>
                </thead>
                <tbody id="quotationItemsBody"></tbody>
                <tfoot class="table-light fw-bold font-monospace">
                    <tr>
                        <td colspan="7" class="text-end">Total Amount</td>
                        <td class="text-end" id="tfootRentalAmt">0.00</td>
                        <td class="text-end" id="tfootSecurityAmt">0.00</td>
                        <td></td>
                        <td class="text-end" id="tfootTotalWeight">0.00</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="7" class="text-end">
                            <div class="d-inline-flex align-items-center gap-1 justify-content-end">
                                <span>GST @</span>
                                <div>
                                    <input type="text" inputmode="decimal" name="gst_rate" id="gstRateInput" class="form-control form-control-sm text-end font-monospace fw-bold d-inline-block qt-decimal @error('gst_rate') is-invalid @enderror" style="width: 68px;" value="{{ $gstRate }}">
                                    <div class="invalid-feedback text-end" id="err_gst_rate">@error('gst_rate'){{ $message }}@else Must be 0-100.@enderror</div>
                                </div>
                                <span>%</span>
                            </div>
                        </td>
                        <td class="text-end text-info" id="tfootGstAmt">0.00</td>
                        <td class="text-end">0.00</td>
                        <td colspan="3"></td>
                    </tr>
                    <tr class="table-primary">
                        <td colspan="7" class="text-end fs-6">Grand Total</td>
                        <td class="text-end text-primary fs-6" id="tfootGrandTotal">0.00</td>
                        <td class="text-end fs-6" id="tfootSecurityGrand">0.00</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Terms & Conditions Card -->
<div class="card card-erp shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-card-checklist text-primary me-2"></i>Terms &amp; Conditions (One clause per line)</h6>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnResetTerms">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Standard 14 Clauses
        </button>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <label class="form-label small fw-semibold text-muted mb-1">Quotation Terms &amp; Conditions</label>
                <textarea name="terms_conditions" id="termsTextarea" class="form-control font-monospace small" rows="8">{{ $termsText }}</textarea>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label small fw-semibold text-muted mb-1">Internal Remarks / Notes</label>
                <textarea name="remarks" class="form-control form-control-sm" rows="8" placeholder="Optional internal remarks...">{{ $remarks }}</textarea>
            </div>
        </div>
    </div>
</div>

<!-- Submit Bar -->
<div class="card card-erp shadow-sm border-0 mb-5">
    <div class="card-body p-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Quotations
        </a>
        <button type="submit" class="btn btn-primary-erp px-4 py-2 fw-semibold shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-check2-circle"></i>
            <span>{{ $isEdit ? 'Update Quotation' : 'Save Quotation' }}</span>
        </button>
    </div>
</div>

<!-- Floating Validation Toast -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1090;">
    <div id="quotationValidationToast" class="toast align-items-center text-white bg-danger border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 0.75rem;">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span id="quotationToastMessage">Please fix the highlighted validation errors.</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        const catalogItems = @json($itemsList);
        const defaultTerms = @json(implode("\n", \App\Models\Quotation::defaultTermsList()));
        const initialRows = @json($existingItems ?? []);
        let qtRowCounter = 0;

        function showQuotationToast(message) {
            const toastEl = document.getElementById('quotationValidationToast');
            const msgEl = document.getElementById('quotationToastMessage');
            if (!toastEl || !msgEl) return;
            msgEl.textContent = message;
            new bootstrap.Toast(toastEl, { delay: 4500 }).show();
        }

        function setFieldError($input, message) {
            $input.addClass('is-invalid');
            const $fb = $input.siblings('.invalid-feedback').length
                ? $input.siblings('.invalid-feedback')
                : $input.closest('td, div').find('.invalid-feedback').first();
            if ($fb.length && message) {
                $fb.text(message);
            }
        }

        function clearFieldError($input) {
            $input.removeClass('is-invalid');
        }

        function isRowBlank($tr) {
            const name = ($tr.find('.row-item-name').val() || '').trim();
            const itemId = ($tr.find('.row-item-select').val() || '').trim();
            const rate = parseFloat($tr.find('.row-rate').val()) || 0;
            const sec = parseFloat($tr.find('.row-security').val()) || 0;
            const wt = parseFloat($tr.find('.row-weight').val()) || 0;
            return !name && !itemId && rate <= 0 && sec <= 0 && wt <= 0;
        }

        function validateQuotationForm() {
            let isValid = true;
            let firstInvalid = null;

            const markInvalid = ($el, msg) => {
                setFieldError($el, msg);
                if (!firstInvalid) firstInvalid = $el;
                isValid = false;
            };

            // 1. Validate Header Fields
            const $qNo = $('#quotationNoInput');
            if (!$qNo.val().trim()) {
                markInvalid($qNo, 'The Quotation No. field is required.');
            } else {
                clearFieldError($qNo);
            }

            const $qDate = $('#quotationDateInput');
            const dateVal = $qDate.val().trim();
            if (!dateVal) {
                markInvalid($qDate, 'The Quotation Date field is required.');
            } else {
                clearFieldError($qDate);
            }

            const $validUntil = $('#validUntilInput');
            const validUntilVal = $validUntil.val().trim();
            if (validUntilVal && dateVal && validUntilVal < dateVal) {
                markInvalid($validUntil, 'The Valid Until date must be on or after Quotation Date.');
            } else {
                clearFieldError($validUntil);
            }

            const $contractor = $('#contractorNameInput');
            if (!$contractor.val().trim()) {
                markInvalid($contractor, 'The Name of Contractor / Party field is required.');
            } else {
                clearFieldError($contractor);
            }

            const $gst = $('#gstRateInput');
            const gstRaw = $gst.val().trim();
            const gstVal = parseFloat(gstRaw);
            if (gstRaw === '' || isNaN(gstVal) || gstVal < 0 || gstVal > 100) {
                markInvalid($gst, 'GST Rate must be between 0 and 100.');
            } else {
                clearFieldError($gst);
            }

            // 2. Validate Line Items Table
            let validRowCount = 0;
            let hasPartiallyFilledError = false;

            $('#quotationItemsBody tr').each(function() {
                const $tr = $(this);
                clearFieldError($tr.find('.row-item-name, .row-qty, .row-rate, .row-loss, .row-days, .row-security, .row-weight'));

                if (isRowBlank($tr)) {
                    return; // Skip completely unused blank rows
                }

                const $name = $tr.find('.row-item-name');
                const $qty = $tr.find('.row-qty');
                const $rate = $tr.find('.row-rate');
                const $loss = $tr.find('.row-loss');
                const $days = $tr.find('.row-days');
                const $sec = $tr.find('.row-security');
                const $wt = $tr.find('.row-weight');

                let rowOk = true;

                if (!$name.val().trim()) {
                    markInvalid($name, 'Item Name is required.');
                    rowOk = false;
                    hasPartiallyFilledError = true;
                }

                const qtyVal = parseFloat($qty.val());
                if ($qty.val().trim() === '' || isNaN(qtyVal) || qtyVal <= 0) {
                    markInvalid($qty, 'Qty > 0 required.');
                    rowOk = false;
                    hasPartiallyFilledError = true;
                }

                const rateVal = parseFloat($rate.val());
                if ($rate.val().trim() === '' || isNaN(rateVal) || rateVal < 0) {
                    markInvalid($rate, 'Rate >= 0 required.');
                    rowOk = false;
                    hasPartiallyFilledError = true;
                }

                const lossVal = parseFloat($loss.val());
                if ($loss.val().trim() !== '' && (isNaN(lossVal) || lossVal < 0)) {
                    markInvalid($loss, 'Must be >= 0.');
                    rowOk = false;
                    hasPartiallyFilledError = true;
                }

                const daysRaw = $days.val().trim();
                const daysVal = Number(daysRaw);
                if (daysRaw === '' || isNaN(daysVal) || !Number.isInteger(daysVal) || daysVal < 1) {
                    markInvalid($days, 'Days >= 1 required.');
                    rowOk = false;
                    hasPartiallyFilledError = true;
                }

                const secVal = parseFloat($sec.val());
                if ($sec.val().trim() !== '' && (isNaN(secVal) || secVal < 0)) {
                    markInvalid($sec, 'Must be >= 0.');
                    rowOk = false;
                    hasPartiallyFilledError = true;
                }

                const wtVal = parseFloat($wt.val());
                if ($wt.val().trim() !== '' && (isNaN(wtVal) || wtVal < 0)) {
                    markInvalid($wt, 'Must be >= 0.');
                    rowOk = false;
                    hasPartiallyFilledError = true;
                }

                if (rowOk) {
                    validRowCount++;
                }
            });

            const $tableAlert = $('#tableItemErrorFeedback');
            if (validRowCount === 0 && !hasPartiallyFilledError) {
                const $firstRow = $('#quotationItemsBody tr').first();
                if ($firstRow.length) {
                    markInvalid($firstRow.find('.row-item-name'), 'Item Name is required.');
                }
                $('#tableItemErrorText').text('Please add at least one quotation item with Item Name, Qty, Rate (RPD), and Days.');
                $tableAlert.removeClass('d-none');
                isValid = false;
            } else if (hasPartiallyFilledError) {
                $('#tableItemErrorText').text('Please fix the highlighted errors in the item rows below.');
                $tableAlert.removeClass('d-none');
            } else {
                $tableAlert.addClass('d-none');
            }

            if (!isValid && firstInvalid && firstInvalid.length) {
                firstInvalid.focus();
                firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                showQuotationToast('Please correct the highlighted validation errors before saving.');
            }

            return isValid;
        }

        $(document).ready(function() {
            if ($.fn.select2) {
                $('.select2-client').select2({
                    theme: 'bootstrap-5',
                    placeholder: '-- Optional: Pick Client to Auto-fill --',
                    allowClear: true,
                    width: '100%'
                });
            }

            $('#clientSelect').on('change', function() {
                const $sel = $(this).find('option:selected');
                const clientName = $sel.data('name');
                if (clientName) {
                    $('#contractorNameInput').val(clientName);
                    clearFieldError($('#contractorNameInput'));
                    if ($sel.data('site')) $('#siteAddressInput').val($sel.data('site'));
                    if ($sel.data('billing')) $('#billingAddressInput').val($sel.data('billing'));
                }
            });

            if (initialRows && initialRows.length > 0) {
                initialRows.forEach(r => addQuotationRow(r));
            } else {
                addQuotationRow();
                addQuotationRow();
                addQuotationRow();
            }

            $('#btnAddRow').on('click', function() {
                addQuotationRow();
            });

            $('#btnApplyDaysAll').on('click', function() {
                const days = parseInt($('#bulkDaysInput').val(), 10) || 30;
                if (days >= 1) {
                    $('#quotationItemsBody .row-days').val(days).each(function() {
                        clearFieldError($(this));
                    });
                    recalcQuotation();
                } else {
                    showQuotationToast('Default Days must be at least 1.');
                }
            });

            $('#btnResetTerms').on('click', function() {
                $('#termsTextarea').val(defaultTerms);
            });

            $(document).on('click', '.btn-remove-row', function() {
                if ($('#quotationItemsBody tr').length > 1) {
                    const $tr = $(this).closest('tr');
                    if ($tr.find('.row-item-select').data('select2')) {
                        $tr.find('.row-item-select').select2('destroy');
                    }
                    $tr.remove();
                    renumberQuotationRows();
                    recalcQuotation();
                } else {
                    showQuotationToast('At least one line item row is required in the quotation.');
                }
            });

            $(document).on('change', '.row-item-select', function() {
                const $opt = $(this).find('option:selected');
                const $tr = $(this).closest('tr');
                if ($(this).val()) {
                    $tr.find('.row-item-name').val($opt.data('name') || '');
                    clearFieldError($tr.find('.row-item-name'));
                    $tr.find('.row-item-code').val($opt.data('code') || '');
                    const rate = parseFloat($opt.data('rate')) || 0;
                    if (rate > 0) {
                        $tr.find('.row-rate').val(rate.toFixed(2));
                        clearFieldError($tr.find('.row-rate'));
                    }
                    recalcQuotation();
                }
            });

            $(document).on('input change', 'input, select, textarea', function() {
                clearFieldError($(this));
                if ($(this).closest('#quotationItemsTable').length) {
                    if ($('#quotationItemsBody .is-invalid').length === 0) {
                        $('#tableItemErrorFeedback').addClass('d-none');
                    }
                }
            });

            $(document).on('keydown', '.qt-decimal, .qt-integer', function(e) {
                const allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];
                if (allowedKeys.includes(e.key) || e.ctrlKey || e.metaKey) {
                    return;
                }
                const isIntegerOnly = $(this).hasClass('qt-integer');
                if (/^[0-9]$/.test(e.key)) {
                    return;
                }
                if (!isIntegerOnly && e.key === '.') {
                    const val = $(this).val() || '';
                    const selStart = this.selectionStart ?? val.length;
                    const selEnd = this.selectionEnd ?? val.length;
                    const nextVal = val.slice(0, selStart) + '.' + val.slice(selEnd);
                    if ((nextVal.match(/\./g) || []).length <= 1) {
                        return;
                    }
                }
                e.preventDefault();
            });

            $(document).on('input', '.qt-decimal', function() {
                const raw = $(this).val() || '';
                let cleaned = raw.replace(/[^0-9.]/g, '');
                const dotIdx = cleaned.indexOf('.');
                if (dotIdx !== -1) {
                    cleaned = cleaned.slice(0, dotIdx + 1) + cleaned.slice(dotIdx + 1).replace(/\./g, '');
                }
                if (raw !== cleaned) {
                    $(this).val(cleaned);
                }
            });

            $(document).on('input', '.qt-integer', function() {
                const raw = $(this).val() || '';
                const cleaned = raw.replace(/[^0-9]/g, '');
                if (raw !== cleaned) {
                    $(this).val(cleaned);
                }
            });

            $(document).on('input', '.row-qty, .row-rate, .row-loss, .row-days, .row-security, .row-weight, #gstRateInput', function() {
                recalcQuotation();
            });

            $('#quotationForm').on('submit', function(e) {
                if (!validateQuotationForm()) {
                    e.preventDefault();
                    return false;
                }
            });
        });

        function addQuotationRow(prefill = {}) {
            qtRowCounter++;
            const idx = qtRowCounter;
            const defaultDays = prefill.days !== undefined ? prefill.days : (parseInt($('#bulkDaysInput').val(), 10) || 30);

            let optionsHtml = '<option value="">-- Manual / Pick --</option>';
            catalogItems.forEach(it => {
                const sel = prefill.item_id == it.id ? 'selected' : '';
                optionsHtml += `<option value="${it.id}" data-code="${it.item_code}" data-name="${it.name}" data-rate="${it.unit_price || 0}" ${sel}>${it.item_code} - ${it.name}</option>`;
            });

            const qty = prefill.quantity !== undefined ? prefill.quantity : 1;
            const rate = prefill.rate_rpd !== undefined ? prefill.rate_rpd : '0.00';
            const loss = prefill.loss_charge !== undefined ? prefill.loss_charge : '0.00';
            const sec = prefill.security_amt !== undefined ? prefill.security_amt : '0.00';
            const wt = prefill.weight !== undefined ? prefill.weight : '0.00';
            const itemName = prefill.item_name !== undefined ? prefill.item_name : '';
            const itemCode = prefill.item_code !== undefined ? prefill.item_code : '';

            const rowHtml = `
                <tr>
                    <td class="text-center font-monospace text-muted row-sno pt-2">${$('#quotationItemsBody tr').length + 1}</td>
                    <td>
                        <select name="items[${idx}][item_id]" class="form-select form-select-sm row-item-select">${optionsHtml}</select>
                        <input type="hidden" name="items[${idx}][item_code]" class="row-item-code" value="${itemCode}">
                    </td>
                    <td>
                        <input type="text" name="items[${idx}][item_name]" class="form-control form-control-sm row-item-name fw-semibold" placeholder="Item name..." value="${itemName}">
                        <div class="invalid-feedback">Item Name is required.</div>
                    </td>
                    <td>
                        <input type="text" inputmode="decimal" name="items[${idx}][quantity]" class="form-control form-control-sm text-end font-monospace row-qty qt-decimal" value="${qty}">
                        <div class="invalid-feedback">Qty &gt; 0 required.</div>
                    </td>
                    <td>
                        <input type="text" inputmode="decimal" name="items[${idx}][rate_rpd]" class="form-control form-control-sm text-end font-monospace row-rate qt-decimal" value="${rate}">
                        <div class="invalid-feedback">Rate &gt;= 0 required.</div>
                    </td>
                    <td>
                        <input type="text" inputmode="decimal" name="items[${idx}][loss_charge]" class="form-control form-control-sm text-end font-monospace row-loss qt-decimal" value="${loss}">
                        <div class="invalid-feedback">Must be &gt;= 0.</div>
                    </td>
                    <td>
                        <input type="text" inputmode="numeric" name="items[${idx}][days]" class="form-control form-control-sm text-end font-monospace row-days qt-integer" value="${defaultDays}">
                        <div class="invalid-feedback">Days &gt;= 1 required.</div>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm text-end font-monospace fw-bold bg-light row-rental" value="0.00" readonly>
                    </td>
                    <td>
                        <input type="text" inputmode="decimal" name="items[${idx}][security_amt]" class="form-control form-control-sm text-end font-monospace row-security qt-decimal" value="${sec}">
                        <div class="invalid-feedback">Must be &gt;= 0.</div>
                    </td>
                    <td>
                        <input type="text" inputmode="decimal" name="items[${idx}][weight]" class="form-control form-control-sm text-end font-monospace row-weight qt-decimal" value="${wt}">
                        <div class="invalid-feedback">Must be &gt;= 0.</div>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm text-end font-monospace bg-light row-total-weight" value="0.00" readonly>
                    </td>
                    <td class="text-center pt-2">
                        <button type="button" class="btn btn-outline-danger btn-xs p-1 border-0 btn-remove-row" title="Remove">
                            <i class="bi bi-dash-circle fs-5"></i>
                        </button>
                    </td>
                </tr>
            `;

            const $tr = $(rowHtml);
            $('#quotationItemsBody').append($tr);

            if ($.fn.select2) {
                $tr.find('.row-item-select').select2({
                    theme: 'bootstrap-5',
                    placeholder: '-- Manual / Pick --',
                    allowClear: true,
                    width: '100%'
                });
            }

            recalcQuotation();
        }

        function renumberQuotationRows() {
            $('#quotationItemsBody tr').each(function(i) {
                $(this).find('.row-sno').text(i + 1);
            });
        }

        function recalcQuotation() {
            let totalRental = 0;
            let totalSecurity = 0;
            let totalWeight = 0;

            $('#quotationItemsBody tr').each(function() {
                const $tr = $(this);
                const qty = parseFloat($tr.find('.row-qty').val()) || 0;
                const rate = parseFloat($tr.find('.row-rate').val()) || 0;
                const days = parseInt($tr.find('.row-days').val(), 10) || 0;
                const sec = parseFloat($tr.find('.row-security').val()) || 0;
                const wt = parseFloat($tr.find('.row-weight').val()) || 0;

                const rentalAmt = qty * rate * days;
                const rowWt = qty * wt;

                $tr.find('.row-rental').val(rentalAmt.toFixed(2));
                $tr.find('.row-total-weight').val(rowWt.toFixed(2));

                totalRental += rentalAmt;
                totalSecurity += sec;
                totalWeight += rowWt;
            });

            const gstRate = parseFloat($('#gstRateInput').val()) || 0;
            const gstAmt = totalRental * (gstRate / 100);
            const grandTotal = totalRental + gstAmt;

            $('#tfootRentalAmt').text(totalRental.toFixed(2));
            $('#tfootSecurityAmt').text(totalSecurity.toFixed(2));
            $('#tfootTotalWeight').text(totalWeight.toFixed(2));
            $('#tfootGstAmt').text(gstAmt.toFixed(2));
            $('#tfootGrandTotal').text(grandTotal.toFixed(2));
            $('#tfootSecurityGrand').text(totalSecurity.toFixed(2));

            $('#statRentalAmt').text('₹' + totalRental.toFixed(2));
            $('#statSecurityAmt').text('₹' + totalSecurity.toFixed(2));
            $('#statTotalWeight').text(totalWeight.toFixed(2) + ' kg');
            $('#statGrandTotal').text('₹' + grandTotal.toFixed(2));
        }
    </script>
@endpush
