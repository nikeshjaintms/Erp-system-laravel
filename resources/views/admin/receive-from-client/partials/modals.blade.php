<!-- Approve Confirmation Modal -->
<div class="modal fade" id="approveConfirmModal" tabindex="-1" aria-labelledby="approveConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-body p-4 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success mb-3" style="width: 68px; height: 68px; font-size: 2rem;">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <h5 class="fw-bold mb-2 text-dark" id="approveConfirmModalLabel">Approve Material Receive Voucher</h5>
                <p class="text-muted small mb-4" id="approveConfirmModalMessage">
                    Are you sure you want to approve this receive voucher? This will update the voucher status to <strong>Approved</strong>.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 border rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success px-4 py-2 rounded-pill d-inline-flex align-items-center gap-2 shadow-sm" id="approveConfirmModalSubmitBtn">
                        <i class="bi bi-check-lg"></i>
                        <span>Yes, Approve Voucher</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Send Email Modal -->
<div class="modal fade" id="sendEmailModal" tabindex="-1" aria-labelledby="sendEmailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex">
                        <i class="bi bi-envelope-paper"></i>
                    </span>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="sendEmailModalLabel">Send Material Receipt Notice</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">
                    Send inward material receipt confirmation for <strong class="text-dark" id="sendEmailModalName">this voucher</strong> to the client.
                </p>
                <div class="mb-3">
                    <label for="sendEmailModalInput" class="form-label fw-semibold small text-dark">Recipient Email Address <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" class="form-control" id="sendEmailModalInput" placeholder="recipient@company.com" required>
                    </div>
                    <div class="form-text small text-muted">You can change or confirm the client's email before sending.</div>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2">
                    <button type="button" class="btn btn-light px-3 py-2 border rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary-erp px-4 py-2 rounded-pill d-inline-flex align-items-center gap-2 shadow-sm" id="sendEmailModalSubmitBtn">
                        <i class="bi bi-send-fill"></i>
                        <span>Send Email</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Show Client Issue Challans Modal (From Issue To Client) -->
<div class="modal fade" id="clientIssuesModal" tabindex="-1" aria-labelledby="clientIssuesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex">
                        <i class="bi bi-truck fs-5"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="clientIssuesModalLabel">Client Issue Challans (Issue To Client)</h6>
                        <div class="small text-muted" id="clientIssuesModalSubtitle">Select a client first</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="clientIssuesLoading" class="text-center py-4 d-none">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="small text-muted mt-2">Fetching Issue To Client challans...</div>
                </div>
                <div id="clientIssuesEmpty" class="text-center py-4 d-none">
                    <i class="bi bi-inbox text-muted fs-1 mb-2"></i>
                    <div class="fw-semibold text-dark">No Issue Challans found</div>
                    <div class="small text-muted empty-message">No materials have been issued to this client yet.</div>
                </div>
                <div id="clientIssuesTableWrapper" class="d-none">
                    <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle me-1 text-primary"></i>
                        Select an Issue Challan to auto-fill <strong>Against Challan No</strong>, <strong>Work Order No</strong>, and load its issued items into the Return Items Table, or receive individual items below.
                    </p>
                    <div id="clientIssuesModalList" class="d-flex flex-column gap-3"></div>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-2 border-top d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    <i class="bi bi-check2-circle text-success me-1"></i>Shows all active Issue To Client challans for the selected client.
                </div>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Show Stock At Client Modal -->
<div class="modal fade" id="clientStockModal" tabindex="-1" aria-labelledby="clientStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-info-subtle text-info p-2 d-inline-flex">
                        <i class="bi bi-boxes"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0">Current Stock At Client Site</h6>
                        <div class="small text-muted" id="clientStockModalSubtitle">Select a client first</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="clientStockLoading" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="small text-muted mt-2">Checking client issue and return balance...</div>
                </div>
                <div id="clientStockEmpty" class="text-center py-4 d-none">
                    <i class="bi bi-inbox text-muted fs-1 mb-2"></i>
                    <div class="fw-semibold text-dark">No outstanding material balance found</div>
                    <div class="small text-muted">This client has either returned all issued items or has no active issues.</div>
                </div>
                <div id="clientStockTableWrapper" class="table-responsive d-none">
                    <table class="table table-bordered table-hover table-sm align-middle mb-0" id="clientStockTable">
                        <thead class="table-light">
                            <tr>
                                <th>Item Code</th>
                                <th>Item Name</th>
                                <th class="text-end">Total Issued</th>
                                <th class="text-end">Previously Returned</th>
                                <th class="text-end text-primary">Balance at Client</th>
                                <th class="text-center" style="width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="clientStockTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-2 border-top">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Item Breakage & Repair Details Modal (From Image 1) -->
<div class="modal fade" id="breakageRepairModal" tabindex="-1" aria-labelledby="breakageRepairModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0.75rem; overflow: hidden;">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-warning text-dark p-2 d-inline-flex">
                        <i class="bi bi-tools"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0">Item Breakage Details</h6>
                        <div class="small text-muted" id="breakageModalItemTitle">Item: —</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <!-- Searchable Item Selector inside Breakage Modal -->
                <div class="bg-light p-2.5 px-3 rounded border mb-3">
                    <div class="row align-items-center g-2">
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold text-dark mb-0">
                                <i class="bi bi-search me-1 text-primary"></i> Search / Select Item:
                            </label>
                        </div>
                        <div class="col-12 col-md-9">
                            <select id="modalItemSelect" class="form-select form-select-sm select2-breakage-item" style="width: 100%;">
                                <option value="">-- Choose or Search Item --</option>
                                @if(isset($itemsList))
                                    @foreach($itemsList as $item)
                                        <option value="{{ $item->id }}" 
                                                data-code="{{ $item->item_code }}" 
                                                data-name="{{ $item->name }}" 
                                                data-rate="{{ $item->unit_price ?? 0 }}"
                                                data-weight="{{ $item->weight_per_unit ?? 0 }}">
                                            {{ $item->item_code }} - {{ $item->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle text-center mb-0" id="breakageModalTable">
                        <thead style="background-color: #dbeaf7; color: #1e3a5f;">
                            <tr>
                                <th colspan="2" class="py-2 border-bottom fw-bold">Items</th>
                                <th colspan="4" class="py-2 border-bottom fw-bold" style="background-color: #fed7d7; color: #9b2c2c;">Breakage</th>
                                <th colspan="4" class="py-2 border-bottom fw-bold" style="background-color: #feebc8; color: #7c2d12;">Repair</th>
                                <th rowspan="2" class="align-middle border-bottom" style="width: 50px;">
                                    <button type="button" class="btn btn-sm btn-outline-secondary p-1 border-0" id="modalClearRowBtn" title="Clear All Details">
                                        <i class="bi bi-arrow-counterclockwise fs-6"></i>
                                    </button>
                                </th>
                            </tr>
                            <tr class="small fw-semibold" style="background-color: #eaf2f8; color: #2d3748;">
                                <th style="min-width: 100px;">Item Code</th>
                                <th style="min-width: 180px;">Name</th>
                                <th style="min-width: 90px;">Qty</th>
                                <th style="min-width: 90px;">Rate</th>
                                <th style="min-width: 100px;">Amt</th>
                                <th style="min-width: 150px;">Description</th>
                                <th style="min-width: 90px;">Qty</th>
                                <th style="min-width: 90px;">Rate</th>
                                <th style="min-width: 100px;">Amt</th>
                                <th style="min-width: 150px;">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" id="modalItemCode" class="form-control form-control-sm bg-light font-monospace text-center" placeholder="Item Code" readonly>
                                </td>
                                <td>
                                    <input type="text" id="modalItemName" class="form-control form-control-sm bg-light text-start" placeholder="Item Name" readonly>
                                </td>
                                <!-- Breakage -->
                                <td>
                                    <input type="number" step="0.01" min="0" id="modalBreakageQty" class="form-control form-control-sm text-end font-monospace" placeholder="0">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" id="modalBreakageRate" class="form-control form-control-sm text-end font-monospace" placeholder="0.00">
                                </td>
                                <td>
                                    <input type="text" id="modalBreakageAmt" class="form-control form-control-sm text-end font-monospace bg-light fw-bold text-danger" placeholder="0.00" readonly>
                                </td>
                                <td>
                                    <input type="text" id="modalBreakageDesc" class="form-control form-control-sm" placeholder="Breakage description...">
                                </td>
                                <!-- Repair -->
                                <td>
                                    <input type="number" step="0.01" min="0" id="modalRepairQty" class="form-control form-control-sm text-end font-monospace" placeholder="0">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" id="modalRepairRate" class="form-control form-control-sm text-end font-monospace" placeholder="0.00">
                                </td>
                                <td>
                                    <input type="text" id="modalRepairAmt" class="form-control form-control-sm text-end font-monospace bg-light fw-bold text-primary" placeholder="0.00" readonly>
                                </td>
                                <td>
                                    <input type="text" id="modalRepairDesc" class="form-control form-control-sm" placeholder="Repair description...">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm p-1 border-0" id="modalResetBtn" title="Reset this item's details">
                                        <i class="bi bi-dash-circle fs-5"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-light border mt-3 mb-0 d-flex justify-content-between align-items-center py-2 px-3">
                    <span class="small text-muted"><i class="bi bi-info-circle me-1"></i>Total Breakage &amp; Repair Charge:</span>
                    <span class="fw-bold font-monospace fs-6 text-dark" id="modalTotalChargeDisplay">₹0.00</span>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-3 border-top d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-erp btn-sm rounded-pill px-4" id="modalApplyBreakageBtn">
                    <i class="bi bi-check-lg me-1"></i> Apply Breakage Details
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Floating In-App Toast Container for Feedback -->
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

<script>
    let currentApproveActionUrl = '';
    let currentSendEmailActionUrl = '';

    function showErpToast(message, isSuccess = true) {
        const toastEl = document.getElementById('erpActionToast');
        const msgEl = document.getElementById('erpActionToastMessage');
        const iconEl = document.getElementById('erpActionToastIcon');
        if (!toastEl || !msgEl || !iconEl) return;

        toastEl.className = 'toast align-items-center text-white border-0 shadow-lg ' + (isSuccess ? 'bg-success' : 'bg-danger');
        iconEl.className = isSuccess ? 'bi bi-check-circle-fill fs-5' : 'bi bi-exclamation-triangle-fill fs-5';
        msgEl.textContent = message;

        const toast = new bootstrap.Toast(toastEl, { delay: 4500 });
        toast.show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Approve Modal setup
        const approveModalEl = document.getElementById('approveConfirmModal');
        if (approveModalEl) {
            approveModalEl.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                if (!btn) return;
                currentApproveActionUrl = btn.getAttribute('data-action') || '';
                const name = btn.getAttribute('data-name') || 'this Voucher';
                const msgEl = document.getElementById('approveConfirmModalMessage');
                if (msgEl) {
                    msgEl.innerHTML = `Are you sure you want to approve <strong class="text-dark">${name}</strong>? This will officially verify inward stock receipt and update status to <strong>Approved</strong>.`;
                }
            });

            const approveSubmitBtn = document.getElementById('approveConfirmModalSubmitBtn');
            if (approveSubmitBtn) {
                approveSubmitBtn.addEventListener('click', function () {
                    if (!currentApproveActionUrl) return;

                    const originalHtml = approveSubmitBtn.innerHTML;
                    approveSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Approving...';
                    approveSubmitBtn.disabled = true;

                    fetch(currentApproveActionUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        const modalInstance = bootstrap.Modal.getInstance(approveModalEl);
                        if (modalInstance) modalInstance.hide();
                        approveSubmitBtn.innerHTML = originalHtml;
                        approveSubmitBtn.disabled = false;

                        if (data.success) {
                            showErpToast(data.message, true);
                            if (typeof $('#receivesDataTable') !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable('#receivesDataTable')) {
                                $('#receivesDataTable').DataTable().ajax.reload(null, false);
                            } else {
                                setTimeout(() => window.location.reload(), 800);
                            }
                        } else {
                            showErpToast(data.message || 'Failed to approve voucher.', false);
                        }
                    })
                    .catch(err => {
                        approveSubmitBtn.innerHTML = originalHtml;
                        approveSubmitBtn.disabled = false;
                        showErpToast('Error approving voucher: ' + err.message, false);
                    });
                });
            }
        }

        // Send Email Modal setup
        const sendEmailModalEl = document.getElementById('sendEmailModal');
        if (sendEmailModalEl) {
            sendEmailModalEl.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                if (!btn) return;
                currentSendEmailActionUrl = btn.getAttribute('data-action') || '';
                const name = btn.getAttribute('data-name') || 'this Voucher';
                const email = btn.getAttribute('data-email') || '';

                const nameEl = document.getElementById('sendEmailModalName');
                if (nameEl) nameEl.textContent = name;

                const inputEl = document.getElementById('sendEmailModalInput');
                if (inputEl) inputEl.value = email;
            });

            const sendEmailSubmitBtn = document.getElementById('sendEmailModalSubmitBtn');
            if (sendEmailSubmitBtn) {
                sendEmailSubmitBtn.addEventListener('click', function () {
                    if (!currentSendEmailActionUrl) return;
                    const inputEl = document.getElementById('sendEmailModalInput');
                    const email = inputEl ? inputEl.value.trim() : '';

                    if (!email) {
                        inputEl?.focus();
                        return;
                    }

                    const originalHtml = sendEmailSubmitBtn.innerHTML;
                    sendEmailSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Sending...';
                    sendEmailSubmitBtn.disabled = true;

                    fetch(currentSendEmailActionUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ email: email })
                    })
                    .then(res => res.json())
                    .then(data => {
                        const modalInstance = bootstrap.Modal.getInstance(sendEmailModalEl);
                        if (modalInstance) modalInstance.hide();
                        sendEmailSubmitBtn.innerHTML = originalHtml;
                        sendEmailSubmitBtn.disabled = false;

                        if (data.success) {
                            showErpToast(data.message, true);
                        } else {
                            showErpToast(data.message || 'Failed to send email.', false);
                        }
                    })
                    .catch(err => {
                        sendEmailSubmitBtn.innerHTML = originalHtml;
                        sendEmailSubmitBtn.disabled = false;
                        showErpToast('Error sending email: ' + err.message, false);
                    });
                });
            }
        }
    });
</script>
