<div class="d-flex align-items-center justify-content-end gap-2 action-icons-group">
    <a href="{{ route('admin.work-orders.show', $workOrder) }}" 
       class="action-icon text-primary hover-primary" 
       title="View Voucher"
       data-bs-toggle="tooltip">
        <i class="bi bi-eye"></i>
    </a>
    <a href="{{ route('admin.work-orders.pdf', ['work_order' => $workOrder, 'stream' => 1]) }}" 
       target="_blank" 
       class="action-icon text-danger hover-danger" 
       title="Print / View PDF"
       data-bs-toggle="tooltip">
        <i class="bi bi-file-earmark-pdf"></i>
    </a>
    @if ($workOrder->status !== 'Cancelled')
        <a href="{{ route('admin.work-orders.edit', $workOrder) }}" 
           class="action-icon text-muted hover-primary" 
           title="Edit Work Order"
           data-bs-toggle="tooltip">
            <i class="bi bi-pencil"></i>
        </a>
        <button type="button" 
                class="action-icon text-muted hover-danger"
                title="Cancel Work Order"
                data-bs-toggle="modal" 
                data-bs-target="#workOrderActionModal"
                data-action="{{ route('admin.work-orders.destroy', $workOrder) }}"
                data-method="DELETE"
                data-title="Cancel Work Order"
                data-message="Are you sure you want to cancel Work Order <strong class='text-dark'>#{{ $workOrder->work_order_no }}</strong>? This action can be undone anytime."
                data-theme="warning"
                data-icon="bi-exclamation-triangle"
                data-btn-text="Yes, Cancel Work Order">
            <i class="bi bi-slash-circle"></i>
        </button>
    @else
        <button type="button" 
                class="action-icon text-success hover-success"
                title="Re-activate Work Order"
                data-bs-toggle="modal" 
                data-bs-target="#workOrderActionModal"
                data-action="{{ route('admin.work-orders.activate', $workOrder) }}"
                data-method="POST"
                data-title="Re-activate Work Order"
                data-message="Are you sure you want to restore Work Order <strong class='text-dark'>#{{ $workOrder->work_order_no }}</strong> back to Active status?"
                data-theme="success"
                data-icon="bi-arrow-counterclockwise"
                data-btn-text="Yes, Activate Work Order">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>
    @endif
</div>
