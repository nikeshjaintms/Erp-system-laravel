@extends('layouts.admin')

@section('title', 'Stock Ledger & Balances')
@section('page_title', 'Stock Ledger & Balances')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Inventory &amp; Stock Management</li>
@endsection

@section('actions')
    <button type="button" class="btn btn-success btn-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addStockModal">
        <i class="bi bi-box-arrow-in-down"></i>
        <span>Add New Stock</span>
    </button>
    <a href="{{ route('admin.items.create') }}" class="btn btn-outline-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>Register New Item</span>
    </a>
    <a href="{{ route('admin.items.index') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-box-seam"></i>
        <span>Item Master</span>
    </a>
@endsection

@section('content')
    <!-- Top Inventory KPI Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Total Catalog SKUs</div>
                <div class="h3 fw-bold my-1 text-primary">{{ number_format($metrics['total_skus']) }}</div>
                <div class="small text-muted">Stock Tracked Products</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Total Units in Hand</div>
                <div class="h3 fw-bold my-1 text-dark">{{ number_format($metrics['total_stock'], 2) }}</div>
                <div class="small text-muted">Active Warehouse Inventory</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Low Stock Alert</div>
                <div class="h3 fw-bold my-1 text-warning">{{ number_format($metrics['low_stock_count']) }}</div>
                <div class="small text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Reorder Recommended</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Out of Stock</div>
                <div class="h3 fw-bold my-1 text-danger">{{ number_format($metrics['out_of_stock_count']) }}</div>
                <div class="small text-danger"><i class="bi bi-x-circle me-1"></i>Immediate Action Needed</div>
            </div>
        </div>
    </div>

    <!-- Stock Ledger Data Table Card -->
    <div class="card-erp">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-boxes text-primary"></i>
                <span class="fw-semibold">Real-Time Stock Balances &amp; Ledger</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <label for="stockStatusFilter" class="small text-muted text-nowrap d-none d-sm-inline">Filter Status:</label>
                <select id="stockStatusFilter" class="form-select form-select-sm" style="width: 170px;">
                    <option value="">All Stock Levels</option>
                    <option value="low_stock">Low Stock</option>
                    <option value="out_of_stock">Out of Stock</option>
                    <option value="active">Active Items</option>
                </select>
            </div>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table id="stockDataTable" class="table table-erp table-hover align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th style="width: 130px;">Item Code</th>
                            <th>Product Info</th>
                            <th style="width: 180px;">Stock Level vs Threshold</th>
                            <th class="text-end" style="width: 140px;">Current Balance</th>
                            <th class="text-end" style="width: 130px;">Inventory Value</th>
                            <th style="width: 120px;">Status</th>
                            <th class="text-end" style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add New Stock (Goods Inward) Modal -->
    <div class="modal fade" id="addStockModal" tabindex="-1" aria-labelledby="addStockModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fs-6 fw-bold d-flex align-items-center gap-2" id="addStockModalLabel">
                        <i class="bi bi-box-arrow-in-down"></i>
                        <span>Add New Stock (Goods Inward)</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.stock.add.store') }}" method="POST" id="addStockForm" novalidate>
                    @csrf
                    <div class="modal-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                                <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Stock Entry Failed:</h6>
                                <ul class="mb-0 small ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Searchable Select Item -->
                        <div class="mb-3 position-relative" id="itemSearchDropdownContainer">
                            <label class="form-label small fw-semibold">Select Item <span class="text-danger">*</span></label>
                            
                            <!-- Actual input for form submission -->
                            <input type="hidden" name="item_id" id="modalItemId" value="{{ old('item_id') }}">

                            <!-- Searchable Dropdown Trigger -->
                            <div class="dropdown">
                                <button class="form-select text-start d-flex justify-content-between align-items-center @error('item_id') is-invalid @enderror" 
                                        type="button" 
                                        id="itemDropdownTrigger" 
                                        data-bs-toggle="dropdown" 
                                        data-bs-auto-close="outside"
                                        aria-expanded="false">
                                    <span id="itemDropdownSelectedText" class="text-muted text-truncate">-- Search or choose an item --</span>
                                    <span id="itemDropdownIcon"><i class="bi bi-chevron-down ms-2 small text-muted"></i></span>
                                </button>
                                <div id="itemDropdownHelpText" class="small text-muted mt-1 d-none">
                                    <i class="bi bi-lock-fill me-1 text-secondary"></i>Item locked for this entry.
                                </div>
                                <div id="itemErrorFeedback" class="invalid-feedback @error('item_id') d-block @else d-none @enderror">
                                    @error('item_id') {{ $message }} @enderror
                                </div>

                                <!-- Dropdown Menu with Live Search Box -->
                                <div class="dropdown-menu dropdown-menu-erp p-2 w-100 shadow-lg" id="itemDropdownMenu" style="min-width: 100%;">
                                    <!-- Search Input Field -->
                                    <div class="input-group input-group-sm mb-2">
                                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                        <input type="text" class="form-control border-start-0" id="itemSearchInput" placeholder="Type SKU or Item Name to search..." autocomplete="off">
                                        <button type="button" class="btn btn-outline-secondary border-start-0 d-none" id="clearSearchBtn"><i class="bi bi-x"></i></button>
                                    </div>

                                    <!-- Scrollable Items List -->
                                    <div class="item-list-container" id="itemListContainer" style="max-height: 220px; overflow-y: auto;">
                                        @foreach($allItems ?? [] as $stockItem)
                                            <div class="item-option-row p-2 rounded d-flex justify-content-between align-items-center cursor-pointer border-bottom border-light-subtle"
                                                 data-id="{{ $stockItem->id }}"
                                                 data-name="{{ $stockItem->name }}"
                                                 data-code="{{ $stockItem->item_code }}"
                                                 data-stock="{{ number_format((float) $stockItem->current_stock, 2) }}"
                                                 data-unit="{{ $stockItem->unit }}"
                                                 role="button">
                                                <div class="me-2 text-truncate">
                                                    <div class="fw-semibold text-dark item-option-name">{{ $stockItem->name }}</div>
                                                    <span class="badge bg-secondary-subtle text-dark border font-monospace small item-option-code">{{ $stockItem->item_code }}</span>
                                                </div>
                                                <div class="text-end flex-shrink-0">
                                                    <span class="small font-monospace fw-bold text-primary">{{ number_format((float) $stockItem->current_stock, 2) }}</span>
                                                    <span class="text-muted small">{{ $stockItem->unit }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                        <div class="text-center py-3 text-muted small d-none" id="itemNoResultsText">
                                            <i class="bi bi-exclamation-circle d-block mb-1 text-secondary"></i>
                                            No matching items found
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Current Balance Display -->
                        <div class="p-3 bg-light rounded border mb-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small d-block">Current In-Hand Stock:</span>
                                <span class="fw-bold font-monospace text-primary fs-5" id="modalCurrentStockText">—</span>
                            </div>
                            <span class="badge bg-secondary-subtle text-dark border font-monospace px-2 py-1" id="modalUnitBadge">PCS</span>
                        </div>

                        <!-- Quantity to Add -->
                        <div class="mb-3">
                            <label for="modalQuantity" class="form-label small fw-semibold">Quantity to Add <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.0001" min="0.0001" name="quantity" id="modalQuantity" class="form-control font-monospace @error('quantity') is-invalid @enderror" placeholder="e.g. 50" value="{{ old('quantity') }}">
                                <span class="input-group-text bg-light text-muted font-monospace" id="modalUnitAddon">PCS</span>
                            </div>
                            <div id="quantityErrorFeedback" class="invalid-feedback @error('quantity') d-block @else d-none @enderror">
                                @error('quantity') {{ $message }} @enderror
                            </div>
                        </div>

                        <!-- Entry / Receipt Type -->
                        <div class="mb-3">
                            <label for="modalType" class="form-label small fw-semibold">Entry Type</label>
                            <select name="type" id="modalType" class="form-select">
                                <option value="received" selected>Goods Received / Supplier Purchase</option>
                                <option value="returned">Customer Return / Stock Inward</option>
                                <option value="adjustment">Stock Addition / Initial Inward</option>
                            </select>
                        </div>

                        <!-- Reference / Bill # -->
                        <div class="mb-3">
                            <label for="modalRefNo" class="form-label small fw-semibold">Reference / Bill / PO # <span class="text-muted font-normal">(Optional)</span></label>
                            <input type="text" name="reference_no" id="modalRefNo" class="form-control" placeholder="e.g. PO-8921 or Inv-2026-401">
                        </div>

                        <!-- Remarks / Notes -->
                        <div class="mb-0">
                            <label for="modalRemarks" class="form-label small fw-semibold">Remarks / Notes <span class="text-muted font-normal">(Optional)</span></label>
                            <textarea name="remarks" id="modalRemarks" class="form-control" rows="2" placeholder="e.g. Inward from warehouse delivery..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3 border-top">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success d-flex align-items-center gap-2">
                            <i class="bi bi-plus-circle"></i>
                            <span>Confirm &amp; Add Stock</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const stockTable = $('#stockDataTable').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            ajax: {
                url: '{{ route('admin.stock.index') }}',
                type: 'GET',
                data: function(d) {
                    d.status = $('#stockStatusFilter').val();
                }
            },
            order: [[0, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'item_code', name: 'item_code' },
                { data: 'name', name: 'name' },
                { data: 'threshold', name: 'threshold', orderable: false, searchable: false },
                { data: 'current_stock', name: 'current_stock', className: 'text-end' },
                { data: 'value', name: 'value', className: 'text-end', orderable: false, searchable: false },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search by SKU or Item Name...",
                lengthMenu: "Show _MENU_ entries",
                processing: '<div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div> Loading stock balances...',
                emptyTable: "No stock balances found in ledger.",
                zeroRecords: "No matching stock items found.",
                paginate: {
                    first: '<i class="bi bi-chevron-double-left"></i>',
                    previous: '<i class="bi bi-chevron-left me-1"></i> Prev',
                    next: 'Next <i class="bi bi-chevron-right ms-1"></i>',
                    last: '<i class="bi bi-chevron-double-right"></i>'
                }
            }
        });

        $('#stockStatusFilter').on('change', function() {
            stockTable.ajax.reload();
        });

        // Searchable Item Dropdown & Modal Logic
        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function(m) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
            });
        }

        function selectItem(id, name, code, stock, unit) {
            $('#modalItemId').val(id);
            $('#itemDropdownSelectedText').html(
                '<span class="fw-bold text-dark me-2">' + escapeHtml(name) + '</span>' +
                '<span class="badge bg-secondary-subtle text-dark border font-monospace">' + escapeHtml(code) + '</span>'
            ).removeClass('text-muted');

            $('#modalCurrentStockText').text(stock + ' ' + unit);
            $('#modalUnitBadge').text(unit);
            $('#modalUnitAddon').text(unit);

            // Highlight selected row in dropdown and clear error
            $('.item-option-row').removeClass('selected');
            $('.item-option-row[data-id="' + id + '"]').addClass('selected');
            $('#itemDropdownTrigger').removeClass('is-invalid');
            $('#itemErrorFeedback').removeClass('d-block').addClass('d-none');
        }

        function resetItemSelection() {
            $('#modalItemId').val('');
            $('#itemDropdownSelectedText').text('-- Search or choose an item --').addClass('text-muted');
            $('#modalCurrentStockText').text('—');
            $('#modalUnitBadge').text('PCS');
            $('#modalUnitAddon').text('PCS');
            $('.item-option-row').removeClass('selected d-none');
            $('#itemSearchInput').val('');
            $('#clearSearchBtn').addClass('d-none');
            $('#itemNoResultsText').addClass('d-none');

            // Re-enable item selection when opened from top button
            $('#itemDropdownTrigger').prop('disabled', false).removeClass('disabled bg-light is-invalid').css('cursor', '');
            $('#itemDropdownIcon').html('<i class="bi bi-chevron-down ms-2 small text-muted"></i>');
            $('#itemDropdownHelpText').addClass('d-none');
            $('#itemErrorFeedback').removeClass('d-block').addClass('d-none');
            $('#modalQuantity').removeClass('is-invalid');
            $('#quantityErrorFeedback').removeClass('d-block').addClass('d-none');
        }

        // Live search filter inside dropdown
        $('#itemSearchInput').on('input', function() {
            const query = $(this).val().toLowerCase().trim();
            if (query.length > 0) {
                $('#clearSearchBtn').removeClass('d-none');
            } else {
                $('#clearSearchBtn').addClass('d-none');
            }

            let matchCount = 0;
            $('#itemListContainer .item-option-row').each(function() {
                const name = ($(this).data('name') || '').toString().toLowerCase();
                const code = ($(this).data('code') || '').toString().toLowerCase();
                if (name.includes(query) || code.includes(query)) {
                    $(this).removeClass('d-none');
                    matchCount++;
                } else {
                    $(this).addClass('d-none');
                }
            });

            if (matchCount === 0) {
                $('#itemNoResultsText').removeClass('d-none');
            } else {
                $('#itemNoResultsText').addClass('d-none');
            }
        });

        // Clear search button
        $('#clearSearchBtn').on('click', function(e) {
            e.stopPropagation();
            $('#itemSearchInput').val('').trigger('input').focus();
        });

        // Click on item in dropdown
        $(document).on('click', '.item-option-row', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            const name = $(this).data('name');
            const code = $(this).data('code');
            const stock = $(this).data('stock');
            const unit = $(this).data('unit') || 'PCS';

            selectItem(id, name, code, stock, unit);

            // Close the dropdown
            const triggerEl = document.getElementById('itemDropdownTrigger');
            const dropdown = bootstrap.Dropdown.getInstance(triggerEl);
            if (dropdown) {
                dropdown.hide();
            }
        });

        // Auto-focus search input when dropdown opens
        const itemDropdownTrigger = document.getElementById('itemDropdownTrigger');
        if (itemDropdownTrigger) {
            itemDropdownTrigger.addEventListener('shown.bs.dropdown', function() {
                setTimeout(function() {
                    $('#itemSearchInput').focus();
                }, 100);
            });
        }

        // Modal show event
        const addStockModal = document.getElementById('addStockModal');
        if (addStockModal) {
            addStockModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                if (button && button.hasAttribute('data-item-id')) {
                    const itemId = button.getAttribute('data-item-id');
                    const itemName = button.getAttribute('data-item-name');
                    const itemCode = button.getAttribute('data-item-code');
                    const itemStock = button.getAttribute('data-current-stock');
                    const itemUnit = button.getAttribute('data-unit') || 'PCS';
                    selectItem(itemId, itemName, itemCode, itemStock, itemUnit);

                    // Disable item selection when opened from a specific row
                    $('#itemDropdownTrigger').prop('disabled', true).addClass('disabled bg-light').css('cursor', 'not-allowed');
                    $('#itemDropdownIcon').html('<i class="bi bi-lock-fill ms-2 text-muted"></i>');
                    $('#itemDropdownHelpText').removeClass('d-none');
                } else {
                    resetItemSelection();
                }
                if (!button || !button.hasAttribute('data-item-id')) {
                    $('#modalQuantity').val('');
                    $('#modalRefNo').val('');
                    $('#modalRemarks').val('');
                }
            });
        }

        // Form submit client-side validation preventing native HTML bubbles
        $('#addStockForm').on('submit', function (e) {
            let isValid = true;
            const itemId = $('#modalItemId').val();
            const qtyVal = parseFloat($('#modalQuantity').val());

            if (!itemId) {
                $('#itemDropdownTrigger').addClass('is-invalid');
                $('#itemErrorFeedback').text('Please select an item to add stock to.').removeClass('d-none').addClass('d-block');
                isValid = false;
            } else {
                $('#itemDropdownTrigger').removeClass('is-invalid');
                $('#itemErrorFeedback').removeClass('d-block').addClass('d-none');
            }

            if (isNaN(qtyVal) || qtyVal <= 0) {
                $('#modalQuantity').addClass('is-invalid');
                $('#quantityErrorFeedback').text('Please enter a valid stock quantity greater than 0.').removeClass('d-none').addClass('d-block');
                isValid = false;
            } else {
                $('#modalQuantity').removeClass('is-invalid');
                $('#quantityErrorFeedback').removeClass('d-block').addClass('d-none');
            }

            if (!isValid) {
                e.preventDefault();
                return false;
            }
        });

        $('#modalQuantity').on('input', function() {
            const val = parseFloat($(this).val());
            if (!isNaN(val) && val > 0) {
                $(this).removeClass('is-invalid');
                $('#quantityErrorFeedback').removeClass('d-block').addClass('d-none');
            }
        });

        @if($errors->has('item_id') || $errors->has('quantity') || $errors->has('type') || $errors->has('reference_no') || $errors->has('remarks'))
            const addStockModalEl = document.getElementById('addStockModal');
            if (addStockModalEl) {
                const errModal = new bootstrap.Modal(addStockModalEl);
                errModal.show();
                @if(old('item_id'))
                    const oldRow = $('.item-option-row[data-id="{{ old('item_id') }}"]');
                    if (oldRow.length) {
                        selectItem(
                            '{{ old('item_id') }}',
                            oldRow.data('name'),
                            oldRow.data('code'),
                            oldRow.data('stock'),
                            oldRow.data('unit')
                        );
                    }
                @endif
            }
        @endif
    });
</script>
@endpush
