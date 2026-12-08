<!-- Universal Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
            <div class="modal-body p-4 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width: 68px; height: 68px; font-size: 1.85rem;">
                    <i class="bi bi-trash3-fill"></i>
                </div>
                <h5 class="fw-bold mb-2 text-dark" id="deleteConfirmModalLabel">Confirm Deletion</h5>
                <p class="text-muted small mb-4" id="deleteConfirmModalMessage">
                    Are you sure you want to delete this record? This action cannot be undone.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 border" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteConfirmModalForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
                            <i class="bi bi-trash"></i>
                            <span id="deleteConfirmModalBtnText">Yes, Delete</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('deleteConfirmModal');
        if (!modalEl) return;

        modalEl.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const action = button.getAttribute('data-action');
            const name = button.getAttribute('data-name') || 'this record';
            const type = button.getAttribute('data-type') || 'Record';

            const form = document.getElementById('deleteConfirmModalForm');
            const label = document.getElementById('deleteConfirmModalLabel');
            const message = document.getElementById('deleteConfirmModalMessage');

            if (form && action) {
                form.action = action;
            }
            if (label) {
                label.textContent = `Delete ${type}`;
            }
            if (message) {
                message.innerHTML = `Are you sure you want to permanently delete <strong class="text-dark">${name}</strong>? This action cannot be undone.`;
            }
        });
    });
</script>
