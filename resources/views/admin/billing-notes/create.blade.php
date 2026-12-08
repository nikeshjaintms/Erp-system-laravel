@extends('layouts.admin')

@php
    $lockedNoteType = $lockedNoteType ?? null;
    $isCreditPage = ($lockedNoteType ?? $selectedType) === 'Credit Note';
    $createTitle = $lockedNoteType ? ('New ' . $lockedNoteType) : 'New Credit / Debit Note';
    $backIndexUrl = $lockedNoteType === 'Credit Note'
        ? route('admin.credit-notes.index')
        : ($lockedNoteType === 'Debit Note' ? route('admin.debit-notes.index') : route('admin.billing-notes.index'));
    $backIndexLabel = $lockedNoteType ? ($lockedNoteType . 's') : 'Credit & Debit Notes';
@endphp

@section('title', $createTitle . ' - Billing Adjustments')
@section('page_title', $createTitle)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Finance</a></li>
    <li class="breadcrumb-item"><a href="{{ $backIndexUrl }}">{{ $backIndexLabel }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $createTitle }}</li>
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
    .table-notes .select2-container .select2-selection--single {
        height: 31px !important;
        min-height: 31px !important;
        font-size: 0.8125rem !important;
    }
    .table-notes thead th {
        background-color: #1e293b !important;
        color: #f8fafc !important;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        vertical-align: middle;
        padding: 8px 10px;
    }
</style>
@endpush

@section('content')
<form action="{{ route('admin.billing-notes.store') }}" method="POST" id="billingNoteForm" novalidate>
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                <h6 class="mb-0 fw-bold">Please fix the following errors:</h6>
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Top Banner -->
    <div class="card card-erp shadow-sm border-0 mb-4 bg-dark text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-white bg-opacity-10 p-3 {{ $isCreditPage ? 'text-success' : 'text-warning' }}">
                    <i class="bi {{ $isCreditPage ? 'bi-dash-circle' : 'bi-plus-circle' }} fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">
                        Create <span id="headerNoteTypeLabel">{{ old('note_type', $selectedType) }}</span>
                        <span class="badge bg-primary ms-2 font-monospace" id="headerNoteNoBadge">{{ old('note_no', old('note_type', $selectedType) === 'Debit Note' ? $nextDebitNo : $nextCreditNo) }}</span>
                    </h5>
                    <div class="small text-white-50">
                        @if ($lockedNoteType === 'Credit Note')
                            Reduce / credit charges against an active Billing Invoice
                        @elseif ($lockedNoteType === 'Debit Note')
                            Add additional charges / debit adjustment against an active Billing Invoice
                        @else
                            Adjust an active Billing Invoice with GST Credit Note or Debit Note
                        @endif
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ $backIndexUrl }}" class="btn btn-warning btn-sm text-dark d-flex align-items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Back to {{ $backIndexLabel }}
                </a>
            </div>
        </div>
    </div>

    <!-- Note Header Details -->
    <div class="card card-erp shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-muted mb-1">Note Type <span class="text-danger">*</span></label>
                    @if ($lockedNoteType)
                        <input type="hidden" name="note_type" id="lockedNoteTypeInput" value="{{ $lockedNoteType }}">
                        <div class="form-control fw-bold {{ $lockedNoteType === 'Credit Note' ? 'bg-success-subtle text-success border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border-warning-subtle' }}">
                            <i class="bi {{ $lockedNoteType === 'Credit Note' ? 'bi-dash-circle' : 'bi-plus-circle' }} me-1"></i>
                            {{ $lockedNoteType }} ({{ $lockedNoteType === 'Credit Note' ? 'Reduces Invoice' : 'Adds to Invoice' }})
                        </div>
                    @else
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="note_type" id="typeCreditNote" value="Credit Note" {{ old('note_type', $selectedType) === 'Credit Note' ? 'checked' : '' }}>
                            <label class="btn btn-outline-success fw-semibold" for="typeCreditNote">
                                <i class="bi bi-dash-circle me-1"></i>Credit Note (-)
                            </label>

                            <input type="radio" class="btn-check" name="note_type" id="typeDebitNote" value="Debit Note" {{ old('note_type', $selectedType) === 'Debit Note' ? 'checked' : '' }}>
                            <label class="btn btn-outline-warning text-dark fw-semibold" for="typeDebitNote">
                                <i class="bi bi-plus-circle me-1"></i>Debit Note (+)
                            </label>
                        </div>
                    @endif
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-muted mb-1">Note No <span class="text-danger">*</span></label>
                    <input type="text" name="note_no" id="inputNoteNo" class="form-control font-monospace fw-bold bg-light" value="{{ old('note_no', old('note_type', $selectedType) === 'Debit Note' ? $nextDebitNo : $nextCreditNo) }}" readonly>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-muted mb-1">Note Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control font-monospace @error('date') is-invalid @enderror" value="{{ old('date', now()->toDateString()) }}">
                    <div class="invalid-feedback">@error('date') {{ $message }} @enderror</div>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-muted mb-0">Reference Invoice <span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-outline-primary btn-xs py-0 px-2 rounded-pill" id="btnLoadInvoiceItems" style="font-size: 0.75rem;">
                            <i class="bi bi-arrow-repeat me-1"></i> Load Invoice Items
                        </button>
                    </div>
                    <select name="billing_invoice_id" id="invoiceSelect" class="form-select select2-basic @error('billing_invoice_id') is-invalid @enderror">
                        <option value="">-- Select Active Invoice --</option>
                        @foreach($invoicesList as $inv)
                            <option value="{{ $inv->id }}" {{ (old('billing_invoice_id', $selectedInvoiceId) == $inv->id) ? 'selected' : '' }}>
                                {{ $inv->bill_no }} — {{ $inv->client?->name ?? 'N/A' }} ({{ $inv->date?->format('d-M-Y') }}) — Net: ₹{{ number_format((float) $inv->net_amt, 2) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">@error('billing_invoice_id') {{ $message }} @enderror</div>
                </div>

                <div class="col-12 col-lg-5">
                    <label class="form-label small fw-semibold text-muted mb-1">Adjustment Reason <span class="text-danger">*</span></label>
                    <select name="reason" id="reasonSelect" class="form-select @error('reason') is-invalid @enderror">
                        <option value="">-- Select Reason --</option>
                        @foreach(['Rate Difference', 'Excess Billed Days', 'Short Billing', 'Material Return Adjustment', 'Discount Adjustment', 'Breakage / Damage Recovery', 'Loss / Missing Material Charge', 'Freight / Cartage Adjustment', 'Other'] as $reasonOpt)
                            <option value="{{ $reasonOpt }}" {{ old('reason') == $reasonOpt ? 'selected' : '' }}>{{ $reasonOpt }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">@error('reason') {{ $message }} @enderror</div>
                </div>
            </div>

            <!-- Selected Invoice Context Banner -->
            <div id="invoiceContextCard" class="mt-4 p-3 rounded border bg-light d-none">
                <div class="row g-2 align-items-center small">
                    <div class="col-12 col-md-4">
                        <div class="text-muted">Client:</div>
                        <div class="fw-bold text-dark" id="ctxClientName">—</div>
                        <div class="text-muted text-truncate" id="ctxGodown">—</div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="text-muted">Invoice Period:</div>
                        <div class="font-monospace fw-semibold" id="ctxPeriod">—</div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="text-muted">Invoice Net Amt:</div>
                        <div class="font-monospace fw-bold text-primary" id="ctxNetAmt">₹0.00</div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="text-muted">Prior Credits / Debits:</div>
                        <div class="font-monospace">
                            <span class="text-success" id="ctxCredits">-₹0.00</span> /
                            <span class="text-danger" id="ctxDebits">+₹0.00</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="text-muted">Creditable Bal:</div>
                        <div class="font-monospace fw-bold text-success" id="ctxRemaining">₹0.00</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Line Items Card -->
    <div class="card card-erp shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-list-check text-primary me-2"></i>Adjustment Line Items</h6>
                <div class="small text-muted">Enter the quantity, days, and rate difference (or full adjustment amount) per item.</div>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1" id="btnAddNoteRow">
                <i class="bi bi-plus-circle"></i> Add Row
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-notes align-middle mb-0" id="noteItemsTable">
                    <thead>
                        <tr>
                            <th style="width: 45px;" class="text-center">S.No</th>
                            <th style="min-width: 240px;">Item Code &amp; Name *</th>
                            <th style="width: 90px;" class="text-center">SAC</th>
                            <th style="width: 110px;" class="text-end">Qty *</th>
                            <th style="width: 90px;" class="text-end">Days *</th>
                            <th style="width: 115px;" class="text-end">Rate (₹) *</th>
                            <th style="width: 130px;" class="text-end">Amount (₹)</th>
                            <th style="min-width: 160px;">Item Note</th>
                            <th style="width: 50px;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="noteItemsBody"></tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="6" class="text-end">Taxable Subtotal:</td>
                            <td class="text-end font-monospace text-primary fs-6" id="tfootSubtotal">₹0.00</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Tax & Totals Summary -->
    <div class="row g-4 mb-5">
        <div class="col-12 col-lg-6">
            <div class="card card-erp shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-chat-left-text text-secondary me-2"></i>Remarks &amp; Tax Category</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Tax Category</label>
                        <select name="tax_category" id="noteTaxCategory" class="form-select form-select-sm">
                            <option value="GST 18%" {{ old('tax_category', 'GST 18%') == 'GST 18%' ? 'selected' : '' }}>GST 18% (CGST 9% + SGST 9%)</option>
                            <option value="IGST 18%" {{ old('tax_category') == 'IGST 18%' ? 'selected' : '' }}>IGST 18% (Inter-State)</option>
                            <option value="GST 12%" {{ old('tax_category') == 'GST 12%' ? 'selected' : '' }}>GST 12% (CGST 6% + SGST 6%)</option>
                            <option value="GST 5%" {{ old('tax_category') == 'GST 5%' ? 'selected' : '' }}>GST 5% (CGST 2.5% + SGST 2.5%)</option>
                            <option value="Exempt" {{ old('tax_category') == 'Exempt' ? 'selected' : '' }}>Exempt / Non-GST</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold text-muted mb-1">Narration / Note Details</label>
                        <textarea name="narration" id="noteNarration" class="form-control form-control-sm" rows="4" placeholder="Explain adjustment details for audit & GST compliance...">{{ old('narration') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card card-erp shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-calculator text-success me-2"></i>GST &amp; Net Adjustment Summary</h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Taxable Subtotal:</span>
                        <strong class="font-monospace" id="summarySubtotal">₹0.00</strong>
                        <input type="hidden" name="subtotal_amt" id="inputSubtotalAmt" value="0.00">
                    </div>

                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-5">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="cgst_enabled" value="1" id="chkNoteCgst" checked>
                                <label class="form-check-label small fw-semibold" for="chkNoteCgst">CGST</label>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.01" min="0" name="cgst_percent" id="inputNoteCgstPct" class="form-control text-end font-monospace" value="9">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <input type="number" step="0.01" name="cgst_amt" id="inputNoteCgstAmt" class="form-control form-control-sm text-end font-monospace bg-light" value="0.00" readonly>
                        </div>
                    </div>

                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-5">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sgst_enabled" value="1" id="chkNoteSgst" checked>
                                <label class="form-check-label small fw-semibold" for="chkNoteSgst">SGST</label>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.01" min="0" name="sgst_percent" id="inputNoteSgstPct" class="form-control text-end font-monospace" value="9">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <input type="number" step="0.01" name="sgst_amt" id="inputNoteSgstAmt" class="form-control form-control-sm text-end font-monospace bg-light" value="0.00" readonly>
                        </div>
                    </div>

                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-5">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="igst_enabled" value="1" id="chkNoteIgst">
                                <label class="form-check-label small fw-semibold" for="chkNoteIgst">IGST</label>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.01" min="0" name="igst_percent" id="inputNoteIgstPct" class="form-control text-end font-monospace bg-light" value="0" disabled>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <input type="number" step="0.01" name="igst_amt" id="inputNoteIgstAmt" class="form-control form-control-sm text-end font-monospace bg-light" value="0.00" readonly>
                        </div>
                    </div>

                    <div class="row g-2 align-items-center mb-3 pt-2 border-top">
                        <div class="col-8">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="round_off_enabled" value="1" id="chkNoteRoundOff">
                                <label class="form-check-label small fw-semibold" for="chkNoteRoundOff">Round Off Net Amount</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <input type="number" step="0.01" name="round_off_amt" id="inputNoteRoundOffAmt" class="form-control form-control-sm text-end font-monospace bg-light" value="0.00" readonly>
                        </div>
                    </div>

                    <div class="p-3 rounded bg-light border d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Net Note Amount:</span>
                        <span class="fs-4 fw-bold font-monospace text-primary" id="summaryNetAmt">₹0.00</span>
                        <input type="hidden" name="net_amt" id="inputNoteNetAmt" value="0.00">
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ $backIndexUrl }}" class="btn btn-outline-secondary px-3">Cancel</a>
                        <button type="submit" class="btn {{ $lockedNoteType === 'Debit Note' ? 'btn-warning text-dark' : 'btn-success' }} px-4 fw-bold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Save &amp; Issue {{ $lockedNoteType ?: 'Note' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const masterItems = @json($itemsList);
    const nextCreditNo = @json($nextCreditNo);
    const nextDebitNo = @json($nextDebitNo);
    let noteRowCounter = 0;
    let currentInvoiceCache = null;

    $(document).ready(function() {
        if ($.fn.select2) {
            $('.select2-basic').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Select Active Invoice --',
                allowClear: true,
                width: '100%'
            });
        }

        function updateNoteTypeHeader() {
            const type = $('input[name="note_type"]:checked').val() || $('#lockedNoteTypeInput').val() || 'Credit Note';
            $('#headerNoteTypeLabel').text(type);
            const nextNo = type === 'Debit Note' ? nextDebitNo : nextCreditNo;
            $('#inputNoteNo').val(nextNo);
            $('#headerNoteNoBadge').text(nextNo);
        }

        $('input[name="note_type"]').on('change', updateNoteTypeHeader);
        updateNoteTypeHeader();

        function syncGstMutualState(source = null) {
            const cgst = $('#chkNoteCgst').is(':checked');
            const sgst = $('#chkNoteSgst').is(':checked');
            const igst = $('#chkNoteIgst').is(':checked');

            if (source === 'igst' && igst) {
                $('#chkNoteCgst, #chkNoteSgst').prop('checked', false);
            } else if (source === 'cgst_sgst' && (cgst || sgst)) {
                $('#chkNoteIgst').prop('checked', false);
            }

            const cgstOn = $('#chkNoteCgst').is(':checked');
            const sgstOn = $('#chkNoteSgst').is(':checked');
            const igstOn = $('#chkNoteIgst').is(':checked');

            if (cgstOn || sgstOn) {
                $('#chkNoteIgst').prop('checked', false).prop('disabled', true);
                $('#inputNoteIgstPct').prop('disabled', true).addClass('bg-light').val(0);
                $('#chkNoteCgst, #chkNoteSgst, #inputNoteCgstPct, #inputNoteSgstPct').prop('disabled', false);
                $('#inputNoteCgstPct, #inputNoteSgstPct').removeClass('bg-light');
            } else if (igstOn) {
                $('#chkNoteCgst, #chkNoteSgst').prop('checked', false).prop('disabled', true);
                $('#inputNoteCgstPct, #inputNoteSgstPct').prop('disabled', true).addClass('bg-light').val(0);
                $('#chkNoteIgst, #inputNoteIgstPct').prop('disabled', false);
                $('#inputNoteIgstPct').removeClass('bg-light');
            } else {
                $('#chkNoteCgst, #chkNoteSgst, #chkNoteIgst, #inputNoteCgstPct, #inputNoteSgstPct, #inputNoteIgstPct').prop('disabled', false).removeClass('bg-light');
            }
        }

        $('#chkNoteCgst, #chkNoteSgst').on('change', function() {
            syncGstMutualState('cgst_sgst');
            recalcNoteTotals();
        });

        $('#chkNoteIgst').on('change', function() {
            syncGstMutualState('igst');
            recalcNoteTotals();
        });

        $('#noteTaxCategory').on('change', function() {
            const val = $(this).val();
            if (val === 'GST 18%') {
                $('#chkNoteCgst, #chkNoteSgst').prop('checked', true);
                $('#inputNoteCgstPct, #inputNoteSgstPct').val(9);
                $('#chkNoteIgst').prop('checked', false);
                syncGstMutualState('cgst_sgst');
            } else if (val === 'IGST 18%') {
                $('#chkNoteCgst, #chkNoteSgst').prop('checked', false);
                $('#chkNoteIgst').prop('checked', true);
                $('#inputNoteIgstPct').val(18);
                syncGstMutualState('igst');
            } else if (val === 'GST 12%') {
                $('#chkNoteCgst, #chkNoteSgst').prop('checked', true);
                $('#inputNoteCgstPct, #inputNoteSgstPct').val(6);
                $('#chkNoteIgst').prop('checked', false);
                syncGstMutualState('cgst_sgst');
            } else if (val === 'GST 5%') {
                $('#chkNoteCgst, #chkNoteSgst').prop('checked', true);
                $('#inputNoteCgstPct, #inputNoteSgstPct').val(2.5);
                $('#chkNoteIgst').prop('checked', false);
                syncGstMutualState('cgst_sgst');
            } else {
                $('#chkNoteCgst, #chkNoteSgst, #chkNoteIgst').prop('checked', false);
                syncGstMutualState();
            }
            recalcNoteTotals();
        });

        function applyInvoiceToForm(inv, autoLoadItems = true) {
            if (!inv) return;
            currentInvoiceCache = inv;

            $('#invoiceContextCard').removeClass('d-none');
            $('#ctxClientName').text(inv.client_name || 'N/A');
            $('#ctxGodown').text(inv.godown || '');
            $('#ctxPeriod').text(`${inv.from_date} to ${inv.to_date}`);
            $('#ctxNetAmt').text('₹' + parseFloat(inv.net_amt || 0).toFixed(2));
            $('#ctxCredits').text('-₹' + parseFloat(inv.active_credit_total || 0).toFixed(2));
            $('#ctxDebits').text('+₹' + parseFloat(inv.active_debit_total || 0).toFixed(2));
            $('#ctxRemaining').text('₹' + parseFloat(inv.remaining_creditable_amt || 0).toFixed(2));

            if (inv.tax_category) {
                $('#noteTaxCategory').val(inv.tax_category);
            }

            if (inv.igst_enabled) {
                $('#chkNoteCgst, #chkNoteSgst').prop('checked', false);
                $('#chkNoteIgst').prop('checked', true);
                $('#inputNoteIgstPct').val(parseFloat(inv.igst_percent || 18));
                syncGstMutualState('igst');
            } else if (inv.cgst_enabled || inv.sgst_enabled) {
                $('#chkNoteCgst').prop('checked', !!inv.cgst_enabled);
                $('#chkNoteSgst').prop('checked', !!inv.sgst_enabled);
                $('#inputNoteCgstPct').val(parseFloat(inv.cgst_percent || 9));
                $('#inputNoteSgstPct').val(parseFloat(inv.sgst_percent || 9));
                $('#chkNoteIgst').prop('checked', false);
                syncGstMutualState('cgst_sgst');
            }

            if (autoLoadItems && Array.isArray(inv.items) && inv.items.length > 0) {
                $('#noteItemsBody').empty();
                noteRowCounter = 0;
                inv.items.forEach(it => addNoteRow(it));
            }
            recalcNoteTotals();
        }

        function fetchInvoiceDetails(invoiceId, autoLoadItems = true) {
            if (!invoiceId) {
                currentInvoiceCache = null;
                $('#invoiceContextCard').addClass('d-none');
                return;
            }
            fetch(`/admin/billing-notes/invoice-details/${invoiceId}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.success && data.invoice) {
                        applyInvoiceToForm(data.invoice, autoLoadItems);
                    }
                });
        }

        $('#invoiceSelect').on('change', function() {
            fetchInvoiceDetails($(this).val(), true);
        });

        $('#btnLoadInvoiceItems').on('click', function() {
            const invoiceId = $('#invoiceSelect').val();
            if (!invoiceId) return;
            if (currentInvoiceCache) {
                applyInvoiceToForm(currentInvoiceCache, true);
            } else {
                fetchInvoiceDetails(invoiceId, true);
            }
        });

        $('#btnAddNoteRow').on('click', function() {
            addNoteRow();
        });

        $(document).on('click', '.btn-remove-note-row', function() {
            if ($('#noteItemsBody tr').length > 1) {
                const $tr = $(this).closest('tr');
                if ($tr.find('.row-item-select').data('select2')) {
                    $tr.find('.row-item-select').select2('destroy');
                }
                $tr.remove();
                reindexNoteRows();
                recalcNoteTotals();
            }
        });

        $(document).on('input change', '.row-note-qty, .row-note-days, .row-note-rate, #inputNoteCgstPct, #inputNoteSgstPct, #inputNoteIgstPct, #chkNoteRoundOff', function() {
            recalcNoteTotals();
        });

        // Initial rows
        const oldItems = @json(old('items', []));
        if (oldItems && Object.keys(oldItems).length > 0) {
            Object.values(oldItems).forEach(r => addNoteRow(r));
        } else {
            addNoteRow();
        }

        const initialInvoiceId = $('#invoiceSelect').val();
        if (initialInvoiceId) {
            fetchInvoiceDetails(initialInvoiceId, !(oldItems && Object.keys(oldItems).length > 0));
        } else {
            syncGstMutualState('cgst_sgst');
            recalcNoteTotals();
        }
    });

    function addNoteRow(data = {}) {
        noteRowCounter++;
        const idx = noteRowCounter;

        let optionsHtml = '<option value="">-- Choose Item --</option>';
        masterItems.forEach(item => {
            const isSel = (data.item_id && data.item_id == item.id) || (data.item_code && data.item_code == item.item_code) ? 'selected' : '';
            optionsHtml += `<option value="${item.id}" data-code="${item.item_code}" data-name="${item.name}" data-rate="${item.unit_price || 0}" ${isSel}>${item.item_code} - ${item.name}</option>`;
        });

        const itemCode = data.item_code || '';
        const itemName = data.item_name || '';
        const sacNo = data.sac_no || '997313';
        const qty = data.quantity !== undefined ? data.quantity : '';
        const days = data.days !== undefined ? data.days : 1;
        const rate = data.rate !== undefined ? data.rate : '';
        const amt = data.amount !== undefined ? parseFloat(data.amount).toFixed(2) : '0.00';
        const desc = data.description || '';

        const rowHtml = `
            <tr>
                <td class="text-center font-monospace text-muted row-sno">${$('#noteItemsBody tr').length + 1}</td>
                <td>
                    <select name="items[${idx}][item_id]" class="form-select form-select-sm row-item-select">${optionsHtml}</select>
                    <input type="hidden" name="items[${idx}][item_code]" class="row-item-code" value="${itemCode}">
                    <input type="hidden" name="items[${idx}][item_name]" class="row-item-name" value="${itemName}">
                </td>
                <td>
                    <input type="text" name="items[${idx}][sac_no]" class="form-control form-control-sm text-center font-monospace" value="${sacNo}">
                </td>
                <td>
                    <input type="number" step="0.01" min="0.01" name="items[${idx}][quantity]" class="form-control form-control-sm text-end font-monospace fw-bold row-note-qty" value="${qty}" placeholder="0">
                </td>
                <td>
                    <input type="number" step="1" min="1" name="items[${idx}][days]" class="form-control form-control-sm text-end font-monospace row-note-days" value="${days}">
                </td>
                <td>
                    <input type="number" step="0.01" min="0" name="items[${idx}][rate]" class="form-control form-control-sm text-end font-monospace row-note-rate" value="${rate}" placeholder="0.00">
                </td>
                <td>
                    <input type="number" step="0.01" name="items[${idx}][amount]" class="form-control form-control-sm text-end font-monospace fw-bold text-primary bg-light row-note-amt" value="${amt}" readonly>
                </td>
                <td>
                    <input type="text" name="items[${idx}][description]" class="form-control form-control-sm" value="${desc}" placeholder="Optional note...">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-xs p-1 border-0 btn-remove-note-row" title="Remove Row">
                        <i class="bi bi-dash-circle fs-5"></i>
                    </button>
                </td>
            </tr>
        `;

        const $tr = $(rowHtml);
        $('#noteItemsBody').append($tr);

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
            $tr.find('.row-item-code').val(sel.data('code') || '');
            $tr.find('.row-item-name').val(sel.data('name') || '');
            if (!$tr.find('.row-note-rate').val()) {
                $tr.find('.row-note-rate').val(parseFloat(sel.data('rate') || 0).toFixed(2));
            }
            recalcNoteTotals();
        });

        recalcNoteTotals();
        return $tr;
    }

    function reindexNoteRows() {
        $('#noteItemsBody tr').each(function(index) {
            $(this).find('.row-sno').text(index + 1);
        });
    }

    function recalcNoteTotals() {
        let subtotal = 0;

        $('#noteItemsBody tr').each(function() {
            const qty = parseFloat($(this).find('.row-note-qty').val()) || 0;
            const days = Math.max(1, parseInt($(this).find('.row-note-days').val(), 10) || 1);
            const rate = parseFloat($(this).find('.row-note-rate').val()) || 0;
            const amt = qty * days * rate;
            $(this).find('.row-note-amt').val(amt.toFixed(2));
            subtotal += amt;
        });

        $('#tfootSubtotal').text('₹' + subtotal.toFixed(2));
        $('#summarySubtotal').text('₹' + subtotal.toFixed(2));
        $('#inputSubtotalAmt').val(subtotal.toFixed(2));

        let cgst = 0;
        if ($('#chkNoteCgst').is(':checked')) {
            cgst = subtotal * ((parseFloat($('#inputNoteCgstPct').val()) || 0) / 100);
        }
        $('#inputNoteCgstAmt').val(cgst.toFixed(2));

        let sgst = 0;
        if ($('#chkNoteSgst').is(':checked')) {
            sgst = subtotal * ((parseFloat($('#inputNoteSgstPct').val()) || 0) / 100);
        }
        $('#inputNoteSgstAmt').val(sgst.toFixed(2));

        let igst = 0;
        if ($('#chkNoteIgst').is(':checked')) {
            igst = subtotal * ((parseFloat($('#inputNoteIgstPct').val()) || 0) / 100);
        }
        $('#inputNoteIgstAmt').val(igst.toFixed(2));

        const unrounded = subtotal + cgst + sgst + igst;
        let roundOff = 0;
        let netAmt = unrounded;
        if ($('#chkNoteRoundOff').is(':checked')) {
            netAmt = Math.round(unrounded);
            roundOff = netAmt - unrounded;
        }

        $('#inputNoteRoundOffAmt').val(roundOff.toFixed(2));
        $('#summaryNetAmt').text('₹' + netAmt.toFixed(2));
        $('#inputNoteNetAmt').val(netAmt.toFixed(2));
    }
</script>
@endpush
