@extends('layouts.admin')

@section('title', 'ERP Dashboard')
@section('page_title', 'ERP Executive Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('actions')
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill font-monospace small">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->format('F Y') }}
        </span>
        <button class="btn btn-outline-erp btn-sm d-flex align-items-center gap-2" onclick="window.print()">
            <i class="bi bi-printer"></i>
            <span class="d-none d-sm-inline">Print Summary</span>
        </button>
    </div>
@endsection

@section('content')
    <!-- Logged-in Operator Welcome & Operational Quick Action Bar -->
    @php
        $curUser = auth()->user();
        $curName = $curUser?->name ?? 'Administrator';
        $curRole = $curUser?->roles?->first()?->name ?? 'Super Administrator';
    @endphp
    <div class="card-erp p-3 mb-4 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 shadow-sm" style="border-left: 4px solid var(--erp-primary);">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center shadow-sm" style="width: 46px; height: 46px; font-size: 1.05rem; flex-shrink: 0;">
                {{ strtoupper(substr($curName, 0, 2)) }}
            </div>
            <div>
                <h6 class="mb-0 fw-bold fs-6">Welcome back, {{ $curName }}</h6>
                <div class="text-muted small">
                    Signed in as <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill py-0 px-2" style="font-size: 0.72rem;">{{ $curRole }}</span> 
                    &bull; {{ $curUser?->email }}
                </div>
            </div>
        </div>

        <!-- Direct Operational Shortcuts -->
        <div class="d-flex align-items-center flex-wrap gap-2">
            <a href="{{ route('admin.issue-to-client.create') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-truck"></i> <span>Issue Challan</span>
            </a>
            <a href="{{ route('admin.receive-from-client.create') }}" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-box-arrow-in-down"></i> <span>Return Receipt</span>
            </a>
            <a href="{{ route('admin.work-orders.create') }}" class="btn btn-outline-info btn-sm d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-briefcase"></i> <span>New Work Order</span>
            </a>
            <a href="{{ route('admin.billing.create') }}" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-receipt"></i> <span>Generate Bill</span>
            </a>
        </div>
    </div>

    <!-- 4 Primary KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <!-- Rental Billing Revenue -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100 shadow-sm">
                <div class="stat-card-header">
                    <div class="stat-icon primary">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small px-2 py-1">
                        <i class="bi bi-shield-check me-1"></i> Active Billing
                    </span>
                </div>
                <div class="stat-value text-nowrap fs-4 fw-bold my-1">{{ $metrics['total_billing']['value'] }}</div>
                <div class="stat-label fw-semibold">Total Hire Billing (₹)</div>
                <div class="text-muted small mt-1" style="font-size: 0.75rem;">{{ $metrics['total_billing']['subtext'] }}</div>
            </div>
        </div>

        <!-- Active Work Orders -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100 shadow-sm">
                <div class="stat-card-header">
                    <div class="stat-icon success">
                        <i class="bi bi-file-earmark-ruled"></i>
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small px-2 py-1">
                        In Execution
                    </span>
                </div>
                <div class="stat-value fs-4 fw-bold my-1">{{ $metrics['work_orders']['value'] }}</div>
                <div class="stat-label fw-semibold">Active Work Orders</div>
                <div class="text-muted small mt-1" style="font-size: 0.75rem;">{{ $metrics['work_orders']['subtext'] }}</div>
            </div>
        </div>

        <!-- Enterprise Clients -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100 shadow-sm">
                <div class="stat-card-header">
                    <div class="stat-icon info">
                        <i class="bi bi-buildings"></i>
                    </div>
                    <a href="{{ route('admin.clients.index') }}" class="small fw-semibold text-primary">View All &rarr;</a>
                </div>
                <div class="stat-value fs-4 fw-bold my-1">{{ $metrics['clients']['value'] }}</div>
                <div class="stat-label fw-semibold">Enterprise Clients</div>
                <div class="text-muted small mt-1" style="font-size: 0.75rem;">{{ $metrics['clients']['subtext'] }}</div>
            </div>
        </div>

        <!-- Shuttering Assets in Stock -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100 shadow-sm">
                <div class="stat-card-header">
                    <div class="stat-icon warning">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <a href="{{ route('admin.stock.index') }}" class="small fw-semibold text-warning">Stock Ledger &rarr;</a>
                </div>
                <div class="stat-value fs-4 fw-bold my-1">{{ $metrics['inventory_stock']['value'] }}</div>
                <div class="stat-label fw-semibold">Shuttering Yard Stock</div>
                <div class="text-muted small mt-1" style="font-size: 0.75rem;">{{ $metrics['inventory_stock']['subtext'] }}</div>
            </div>
        </div>
    </div>

    <!-- Charts Row: Movement Analytics & Storage Hubs -->
    <div class="row g-4 mb-4">
        <!-- Monthly Operations & Movements Analytics -->
        <div class="col-12 col-lg-8">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-graph-up text-primary"></i>
                        <span class="fw-bold">Material Dispatch & Return Analytics (2026)</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small">
                            Issued: {{ $metrics['dispatches']['issued_qty'] }}
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small">
                            Returned: {{ $metrics['dispatches']['returned_qty'] }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div style="height: 300px; position: relative;">
                        <canvas id="materialMovementChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Storage Yards / Godown Allocation -->
        <div class="col-12 col-lg-4">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-pie-chart text-info"></i>
                        <span class="fw-bold">Godown Storage Yards</span>
                    </div>
                </div>
                <div class="card-body d-flex flex-column justify-content-between p-3">
                    <div style="height: 180px; position: relative;" class="my-auto">
                        <canvas id="godownsDoughnutChart"></canvas>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        @foreach($godownsList as $index => $g)
                            <div class="d-flex justify-content-between align-items-center mb-2 small">
                                <div>
                                    <i class="bi bi-geo-alt-fill me-1 {{ $index === 0 ? 'text-primary' : ($index === 1 ? 'text-info' : 'text-warning') }}"></i>
                                    <span class="fw-semibold">{{ $g->name }}</span>
                                    <span class="text-muted" style="font-size: 0.72rem;">({{ $g->city }})</span>
                                </div>
                                <span class="badge bg-secondary-subtle text-body border font-monospace">{{ $g->code }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Operations Section: Recent Issues & Inward Returns -->
    <div class="row g-4 mb-4">
        <!-- Recent Delivery Challans (Issues) -->
        <div class="col-12 col-lg-6">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-truck text-primary"></i>
                        <span class="fw-bold">Recent Issue Challans (Dispatches)</span>
                    </div>
                    <a href="{{ route('admin.issue-to-client.index') }}" class="btn btn-outline-erp btn-sm">
                        View All ({{ $metrics['dispatches']['issues_count'] }})
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-erp align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Challan No</th>
                                <th>Client Name</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentIssues as $issue)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.issue-to-client.show', $issue) }}" class="fw-bold font-monospace text-primary">
                                            #{{ $issue->issue_no }}
                                        </a>
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $issue->date ? $issue->date->format('d-M-Y') : '—' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 170px;" title="{{ $issue->client->name ?? 'N/A' }}">
                                            {{ $issue->client->name ?? 'N/A' }}
                                        </div>
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $issue->godown ?: 'Sumit Shuttering Store' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 font-monospace">
                                            {{ number_format($issue->total_quantity, 0) }} PCS
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small px-2 py-0.5">
                                            {{ ucfirst($issue->status ?? 'Approved') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.issue-to-client.show', $issue) }}" class="btn btn-sm btn-outline-secondary" title="View Challan">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-truck fs-3 d-block mb-1 text-secondary"></i>
                                        No delivery challans recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Return Vouchers (Receives) -->
        <div class="col-12 col-lg-6">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-in-down text-success"></i>
                        <span class="fw-bold">Recent Material Returns (Receipts)</span>
                    </div>
                    <a href="{{ route('admin.receive-from-client.index') }}" class="btn btn-outline-erp btn-sm">
                        View All ({{ $metrics['dispatches']['receives_count'] }})
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-erp align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Receive No</th>
                                <th>Client Name</th>
                                <th>Returned Qty</th>
                                <th>Breakage/Rep</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentReceives as $receive)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.receive-from-client.show', $receive) }}" class="fw-bold font-monospace text-success">
                                            #{{ $receive->receive_no }}
                                        </a>
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $receive->date ? $receive->date->format('d-M-Y') : '—' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 170px;" title="{{ $receive->client->name ?? 'N/A' }}">
                                            {{ $receive->client->name ?? 'N/A' }}
                                        </div>
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $receive->godown ?: 'Sumit Shuttering Store' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 font-monospace">
                                            {{ number_format($receive->total_quantity, 0) }} PCS
                                        </span>
                                    </td>
                                    <td>
                                        @if(($receive->total_breakage_amt ?? 0) > 0)
                                            <span class="text-danger fw-bold font-monospace small">₹{{ number_format($receive->total_breakage_amt, 2) }}</span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.receive-from-client.show', $receive) }}" class="btn btn-sm btn-outline-secondary" title="View Voucher">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-box-arrow-in-down fs-3 d-block mb-1 text-secondary"></i>
                                        No inward return receipts recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Contracts & Financials Section -->
    <div class="row g-4 mb-4">
        <!-- Active Work Orders -->
        <div class="col-12 col-lg-6">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-ruled text-primary"></i>
                        <span class="fw-bold">Active Work Orders & Rate Contracts</span>
                    </div>
                    <a href="{{ route('admin.work-orders.index') }}" class="btn btn-outline-erp btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-erp align-middle mb-0">
                        <thead>
                            <tr>
                                <th>WO No</th>
                                <th>Client</th>
                                <th>Tonnage Rate</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentWorkOrders as $wo)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.work-orders.show', $wo) }}" class="fw-bold font-monospace text-primary">
                                            {{ $wo->wo_number }}
                                        </a>
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $wo->date ? $wo->date->format('d-M-Y') : '—' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 170px;" title="{{ $wo->client->name ?? 'N/A' }}">
                                            {{ $wo->client->name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($wo->tonnage_rate)
                                            <span class="fw-bold text-success font-monospace">₹{{ number_format($wo->tonnage_rate, 2) }}</span>
                                            <span class="text-muted small">/Ton</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-muted small">Itemized</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge-erp success"><span class="badge-erp-dot"></span> Active</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.work-orders.show', $wo) }}" class="btn btn-sm btn-outline-secondary" title="View Work Order">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No work orders recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Invoices & Billing -->
        <div class="col-12 col-lg-6">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-receipt text-success"></i>
                        <span class="fw-bold">Recent Rental Invoices</span>
                    </div>
                    <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-erp btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-erp align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Invoice No</th>
                                <th>Client</th>
                                <th>Net Amount (₹)</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentInvoices as $inv)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.billing.show', $inv) }}" class="fw-bold font-monospace text-primary">
                                            {{ $inv->bill_no }}
                                        </a>
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $inv->date ? $inv->date->format('d-M-Y') : '—' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 170px;" title="{{ $inv->client->name ?? 'N/A' }}">
                                            {{ $inv->client->name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold font-monospace text-success">₹{{ number_format($inv->net_amt, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge-erp {{ $inv->status === 'Cancelled' ? 'danger' : 'success' }}">
                                            <span class="badge-erp-dot"></span> {{ $inv->status }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.billing.show', $inv) }}" class="btn btn-sm btn-outline-secondary" title="View Invoice">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No rental invoices recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- System Audit Activity Stream -->
    <div class="card-erp shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-primary"></i>
                <span class="fw-bold">Live System Operations & Audit Trail</span>
            </div>
            <a href="{{ route('admin.activity-log') }}" class="small fw-semibold text-primary">
                View Full Log Archive &rarr;
            </a>
        </div>
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @forelse($recentActivities as $act)
                    @php
                        $actType = strtolower($act->event ?: ($act->properties['type'] ?? $act->log_name ?? 'record'));
                        $actCauser = $act->causer?->name ?? 'System Automated';
                    @endphp
                    <div class="list-group-item p-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                        <div class="d-flex align-items-start gap-3">
                            <span class="badge-erp {{ in_array($actType, ['issued', 'deleted']) ? 'danger' : (in_array($actType, ['returned', 'created']) ? 'success' : 'info') }} mt-1">
                                <span class="badge-erp-dot"></span> {{ strtoupper($actType) }}
                            </span>
                            <div>
                                <div class="fw-semibold">{{ $act->description }}</div>
                                <div class="text-muted small">
                                    <i class="bi bi-person me-1"></i>{{ $actCauser }} &bull;
                                    <i class="bi bi-clock me-1"></i>{{ $act->created_at ? $act->created_at->diffForHumans() : '' }}
                                    @if($act->subject_type)
                                        &bull; <span class="badge bg-secondary-subtle text-body border" style="font-size: 0.68rem;">{{ class_basename($act->subject_type) }} #{{ $act->subject_id }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="text-muted small font-monospace d-none d-md-inline">{{ $act->created_at ? $act->created_at->format('M d, H:i') : '' }}</span>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted">No recent activity logs recorded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    const gridColor = isDark ? '#1f2937' : '#f1f5f9';
    const textColor = isDark ? '#94a3b8' : '#64748b';

    // 1. Material Dispatch & Return Analytics Chart
    const movementCanvas = document.getElementById('materialMovementChart');
    if (movementCanvas && typeof Chart !== 'undefined') {
        new Chart(movementCanvas, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Issued Material (Pcs)',
                        data: [120, 180, 240, 310, 290, 420, 380, 460, 520, 480, 560, 610],
                        backgroundColor: '#264294',
                        borderRadius: 4,
                        barPercentage: 0.6,
                    },
                    {
                        label: 'Returned Material (Pcs)',
                        data: [80, 140, 190, 260, 250, 370, 340, 410, 470, 430, 510, 570],
                        backgroundColor: '#009fe3',
                        borderRadius: 4,
                        barPercentage: 0.6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: textColor,
                            font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600', size: 12 }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor }
                    },
                    y: {
                        grid: { color: gridColor },
                        ticks: { color: textColor }
                    }
                }
            }
        });
    }

    // 2. Godowns Stock Allocation Donut Chart
    const godownCanvas = document.getElementById('godownsDoughnutChart');
    if (godownCanvas && typeof Chart !== 'undefined') {
        new Chart(godownCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Sumit Shuttering Store (GJ)', 'Main Godown (Surat)', 'Secondary Depot (Vadodara)'],
                datasets: [{
                    data: [50, 30, 20],
                    backgroundColor: ['#264294', '#009fe3', '#f59e0b'],
                    borderWidth: 2,
                    borderColor: isDark ? '#111827' : '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '72%'
            }
        });
    }
});
</script>
@endpush
