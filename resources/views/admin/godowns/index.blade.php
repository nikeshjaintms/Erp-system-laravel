@extends('layouts.admin')

@section('title', 'Godown Master - Warehouse & Yard Locations')
@section('page_title', 'Godown Master')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Godown Master</li>
@endsection

@section('actions')
    <a href="{{ route('admin.godowns.create') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>Add New Godown</span>
    </a>
@endsection

@section('content')
    <!-- Top KPI Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Total Godowns</div>
                <div class="h3 fw-bold my-1 text-primary">{{ number_format($metrics['total_godowns']) }}</div>
                <div class="small text-muted">Registered Storage Yards</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Active Facilities</div>
                <div class="h3 fw-bold my-1 text-success">{{ number_format($metrics['active_godowns']) }}</div>
                <div class="small text-success"><i class="bi bi-check-circle me-1"></i>Operational</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Cities Covered</div>
                <div class="h3 fw-bold my-1 text-info">{{ number_format($metrics['cities_served']) }}</div>
                <div class="small text-muted">Geographical Reach</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Inactive Depots</div>
                <div class="h3 fw-bold my-1 text-secondary">{{ number_format($metrics['inactive_godowns']) }}</div>
                <div class="small text-muted">Maintenance / Closed</div>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card-erp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-buildings text-primary"></i>
                <span class="fw-semibold">All Godowns &amp; Warehouse Yards</span>
            </div>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table id="godownsDataTable" class="table table-erp table-hover align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th style="min-width: 200px;">Godown Name &amp; Code</th>
                            <th>City &amp; Yard Address</th>
                            <th style="min-width: 170px;">In-Charge &amp; Contact</th>
                            <th style="width: 100px;">Status</th>
                            <th class="text-end" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    @include('layouts.partials.delete-modal')
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#godownsDataTable').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            ajax: {
                url: '{{ route('admin.godowns.index') }}',
                type: 'GET'
            },
            order: [[0, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'location', name: 'city' },
                { data: 'incharge', name: 'incharge_name' },
                { data: 'status', name: 'is_active', orderable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search godown, code, city, manager...",
                lengthMenu: "Show _MENU_ entries",
                processing: '<div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div> Loading godowns...',
                emptyTable: "No godown records found.",
                zeroRecords: "No matching godowns found.",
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
