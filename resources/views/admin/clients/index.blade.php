@extends('layouts.admin')

@section('title', 'Clients & CRM - Directory')
@section('page_title', 'Clients Directory')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Clients</li>
@endsection

@section('actions')
    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-person-plus-fill"></i>
        <span>Add New Client</span>
    </a>
@endsection

@section('content')
    <!-- Clients Data Table -->
    <div class="card-erp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-people text-primary"></i>
                <span class="fw-semibold">All Registered Clients</span>
            </div>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table id="clientsDataTable" class="table table-erp table-hover align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th style="width: 130px;">Client Code</th>
                            <th>Client Details</th>
                            <th style="width: 140px;">Contact</th>
                            <th style="width: 150px;">GST Number</th>
                            <th>Addresses</th>
                            <th class="text-end" style="width: 120px;">Actions</th>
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
        $('#clientsDataTable').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            ajax: {
                url: '{{ route('admin.clients.index') }}',
                type: 'GET'
            },
            order: [[0, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'client_code', name: 'client_code' },
                { data: 'name', name: 'name' },
                { data: 'phone', name: 'phone' },
                { data: 'gst_number', name: 'gst_number' },
                { data: 'address', name: 'address', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search by code, name, email, phone, GST...",
                lengthMenu: "Show _MENU_ entries",
                processing: '<div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div> Loading clients...',
                emptyTable: "No clients registered yet.",
                zeroRecords: "No matching clients found.",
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
