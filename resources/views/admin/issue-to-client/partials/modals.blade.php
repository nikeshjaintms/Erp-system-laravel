<!-- Approve Confirmation Modal -->
<div class="modal fade" id="approveConfirmModal" tabindex="-1" aria-labelledby="approveConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-body p-4 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success mb-3" style="width: 68px; height: 68px; font-size: 2rem;">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <h5 class="fw-bold mb-2 text-dark" id="approveConfirmModalLabel">Approve Issue Challan</h5>
                <p class="text-muted small mb-4" id="approveConfirmModalMessage">
                    Are you sure you want to approve this voucher? This will update the voucher status to <strong>Approved</strong>.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 border rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success px-4 py-2 rounded-pill d-inline-flex align-items-center gap-2 shadow-sm" id="approveConfirmModalSubmitBtn">
                        <i class="bi bi-check-lg"></i>
                        <span>Yes, Approve Challan</span>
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
                    <h6 class="modal-title fw-bold text-dark mb-0" id="sendEmailModalLabel">Send Challan Notice Email</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">
                    Send dispatch notice and details for <strong class="text-dark" id="sendEmailModalName">this challan</strong> to the recipient.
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

<!-- Pending Work Orders Modal -->
<div class="modal fade" id="pendingWorkOrdersModal" tabindex="-1" aria-labelledby="pendingWorkOrdersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-success-subtle text-success p-2 d-inline-flex">
                        <i class="bi bi-hourglass-split fs-5"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0">Pending Work Orders</h6>
                        <div class="small text-muted" id="pendingWoModalSubtitle">Select a client first</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="pendingWoLoading" class="text-center py-4">
                    <div class="spinner-border text-success" role="status"></div>
                    <div class="small text-muted mt-2">Fetching pending work orders...</div>
                </div>
                <div id="pendingWoEmpty" class="text-center py-4 d-none">
                    <i class="bi bi-clipboard-x text-muted fs-1 mb-2"></i>
                    <div class="fw-semibold text-dark">No pending work orders found</div>
                    <div class="small text-muted empty-message">This client currently has no active or pending work orders.</div>
                </div>
                <div id="pendingWoTableWrapper" class="table-responsive d-none">
                    <p class="text-muted small mb-2"><i class="bi bi-info-circle me-1 text-primary"></i>Click <strong>Select</strong> on a pending work order to auto-fill its items, quantities, addresses, and details:</p>
                    <table class="table table-hover table-bordered table-sm align-middle mb-0" id="pendingWoTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 py-2">Pending Work Order No</th>
                                <th class="py-2">Date / Godown</th>
                                <th class="py-2">Items Preview</th>
                                <th class="text-end py-2">Total Qty</th>
                                <th class="text-center py-2" style="width: 110px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="pendingWoTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-2 border-top d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    <i class="bi bi-check2-circle text-success me-1"></i>Auto-fills Work Order #, line items, quantities, rates, and details.
                </div>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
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
                const name = btn.getAttribute('data-name') || 'this Challan';
                const msgEl = document.getElementById('approveConfirmModalMessage');
                if (msgEl) {
                    msgEl.innerHTML = `Are you sure you want to approve <strong class="text-dark">${name}</strong>? This will officially finalize the material dispatch voucher and update its status to <strong>Approved</strong>.`;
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
                            if (typeof $('#issuesDataTable') !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable('#issuesDataTable')) {
                                $('#issuesDataTable').DataTable().ajax.reload(null, false);
                            } else {
                                setTimeout(() => window.location.reload(), 800);
                            }
                        } else {
                            showErpToast(data.message || 'Failed to approve challan.', false);
                        }
                    })
                    .catch(err => {
                        approveSubmitBtn.innerHTML = originalHtml;
                        approveSubmitBtn.disabled = false;
                        showErpToast('Error approving challan: ' + err.message, false);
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
                const name = btn.getAttribute('data-name') || 'this Challan';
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
