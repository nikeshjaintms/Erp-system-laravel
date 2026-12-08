@extends('layouts.admin')

@section('title', 'Item Master - Catalog')
@section('page_title', 'Item Master')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Item Master</li>
@endsection

@section('actions')
    <a href="{{ route('admin.items.create') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>Register New Item</span>
    </a>
@endsection

@section('content')
    <!-- Inventory KPI Overview -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Total Catalog SKUs</div>
                <div class="h3 fw-bold my-1 text-primary">{{ number_format($metrics['total_skus']) }}</div>
                <div class="small text-muted">Active Master Items</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Total Quantity on Hand</div>
                <div class="h3 fw-bold my-1 text-dark">{{ number_format($metrics['total_stock'], 2) }}</div>
                <div class="small text-muted">Combined Across Warehouses</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Low Stock Alert</div>
                <div class="h3 fw-bold my-1 text-warning">{{ number_format($metrics['low_stock_count']) }}</div>
                <div class="small text-warning"><i class="bi bi-exclamation-triangle me-1"></i>At/Below Reorder Level</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Out of Stock</div>
                <div class="h3 fw-bold my-1 text-danger">{{ number_format($metrics['out_of_stock_count']) }}</div>
                <div class="small text-danger"><i class="bi bi-x-circle me-1"></i>Zero Inventory</div>
            </div>
        </div>
    </div>

    <!-- Items Master Data Table -->
    <div class="card-erp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-box-seam text-primary"></i>
                <span class="fw-semibold">Master Items Registry</span>
            </div>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table id="itemsDataTable" class="table table-erp table-hover align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th style="width: 140px;">Item Code</th>
                            <th>Item Name</th>
                            <th class="text-end" style="width: 140px;">Current Stock</th>
                            <th style="width: 100px;">Status</th>
                            <th class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#itemsDataTable').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            ajax: {
                url: '{{ route('admin.items.index') }}',
                type: 'GET'
            },
            order: [[0, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'item_code', name: 'item_code' },
                { data: 'name', name: 'name' },
                { data: 'current_stock', name: 'current_stock', className: 'text-end' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search by SKU or Item Name...",
                lengthMenu: "Show _MENU_ entries",
                processing: '<div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div> Loading catalog...',
                emptyTable: "No items registered in catalog yet.",
                zeroRecords: "No matching items found.",
                paginate: {
                    first: '<i class="bi bi-chevron-double-left"></i>',
                    previous: '<i class="bi bi-chevron-left me-1"></i> Prev',
                    next: 'Next <i class="bi bi-chevron-right ms-1"></i>',
                    last: '<i class="bi bi-chevron-double-right"></i>'
                }
            }
        });
    });
</script>
@endpush
