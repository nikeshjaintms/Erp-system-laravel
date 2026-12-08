<div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
    <a href="{{ route('admin.quotations.show', $quotation) }}"
       class="action-icon text-primary hover-primary"
       title="View Quotation"
       data-bs-toggle="tooltip">
        <i class="bi bi-eye"></i>
    </a>
    <a href="{{ route('admin.quotations.pdf', ['quotation' => $quotation, 'stream' => 1]) }}"
       target="_blank"
       class="action-icon text-danger hover-danger"
       title="Print / View PDF"
       data-bs-toggle="tooltip">
        <i class="bi bi-file-earmark-pdf"></i>
    </a>
    @if ($quotation->status !== 'Cancelled')
        <a href="{{ route('admin.quotations.edit', $quotation) }}"
           class="action-icon text-muted hover-primary"
           title="Edit Quotation"
           data-bs-toggle="tooltip">
            <i class="bi bi-pencil"></i>
        </a>
        <button type="button"
                class="action-icon border-0 bg-transparent p-0 text-muted hover-danger"
                title="Cancel Quotation"
                data-bs-toggle="modal"
                data-bs-target="#quotationActionModal"
                data-action="{{ route('admin.quotations.cancel', $quotation) }}"
                data-method="POST"
                data-title="Cancel Quotation"
                data-message="Are you sure you want to cancel Quotation <strong class='text-dark'>#{{ $quotation->quotation_no }}</strong>?"
                data-theme="warning"
                data-icon="bi-exclamation-triangle"
                data-btn-text="Yes, Cancel Quotation">
            <i class="bi bi-slash-circle"></i>
        </button>
    @else
        <button type="button"
                class="action-icon border-0 bg-transparent p-0 text-success hover-success"
                title="Restore Quotation"
                data-bs-toggle="modal"
                data-bs-target="#quotationActionModal"
                data-action="{{ route('admin.quotations.activate', $quotation) }}"
                data-method="POST"
                data-title="Restore Quotation"
                data-message="Restore Quotation <strong class='text-dark'>#{{ $quotation->quotation_no }}</strong> back to Pending status?"
                data-theme="success"
                data-icon="bi-arrow-counterclockwise"
                data-btn-text="Yes, Restore">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>
    @endif
</div>
