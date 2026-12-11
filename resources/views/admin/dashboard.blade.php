@extends('layouts.admin')

@section('title', 'ERP Dashboard')
@section('page_title', 'ERP Executive Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('actions')
    <div class="d-flex align-items-center flex-wrap gap-2">
        <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex align-items-center gap-1 m-0">
            <label for="dashboardYearSelect" class="visually-hidden">Select Analytics Year</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-body border-end-0 text-primary">
                    <i class="bi bi-calendar3"></i>
                </span>
                <select name="year" id="dashboardYearSelect" class="form-select form-select-sm border-start-0 font-monospace fw-semibold" onchange="this.form.submit()" aria-label="Analytics Year">
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ (int) $selectedYear === (int) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
        </form>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill font-monospace small d-none d-md-inline-flex align-items-center">
            <i class="bi bi-clock me-1"></i> {{ now()->format('d M Y') }}
        </span>
        <button type="button" class="btn btn-outline-erp btn-sm d-flex align-items-center gap-2" onclick="window.print()">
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
                        <i class="bi bi-shield-check me-1"></i> {{ $metrics['total_billing']['active_count'] }} Active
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
                        {{ $metrics['work_orders']['completed'] }} Completed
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
                <div class="text-muted small mt-1" style="font-size: 0.75rem;">
                    {{ $metrics['inventory_stock']['subtext'] }}
                    @if($metrics['inventory_stock']['low_stock_count'] > 0)
                        <span class="text-danger fw-semibold">&bull; {{ $metrics['inventory_stock']['low_stock_count'] }} low</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row: Movement & Billing Analytics + Storage Hubs -->
    <div class="row g-4 mb-4">
        <!-- Monthly Operations & Billing Analytics -->
        <div class="col-12 col-lg-8">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-graph-up text-primary" id="analyticsChartIcon"></i>
                        <span class="fw-bold" id="analyticsChartTitle">Material Dispatch &amp; Return Analytics ({{ $selectedYear }})</span>
                    </div>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2" id="movementTotalsBadges">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small" title="All-time non-cancelled issued: {{ $metrics['dispatches']['issued_qty'] }}">
                                Issued ({{ $selectedYear }}): {{ number_format($chartData['year_issued_total'], 0) }} PCS
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small" title="All-time non-cancelled returned: {{ $metrics['dispatches']['returned_qty'] }}">
                                Returned ({{ $selectedYear }}): {{ number_format($chartData['year_returned_total'], 0) }} PCS
                            </span>
                        </div>
                        <div class="d-none align-items-center gap-2" id="billingTotalsBadges">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small">
                                Billed ({{ $selectedYear }}): ₹{{ number_format($chartData['year_billing_total'], 2) }}
                            </span>
                        </div>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Chart Metric Toggle">
                            <button type="button" class="btn btn-primary active" data-chart-mode="movement">Material Flow</button>
                            <button type="button" class="btn btn-outline-primary" data-chart-mode="billing">Hire Billing (₹)</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div style="height: 300px; position: relative;">
                        <canvas id="materialMovementChart"></canvas>
                        <div id="analyticsChartEmpty"
                             class="position-absolute top-50 start-50 translate-middle text-center text-muted px-3 {{ $chartData['has_movement_data'] ? 'd-none' : '' }}"
                             style="pointer-events: none;">
                            <i class="bi bi-bar-chart fs-2 d-block mb-1 opacity-50"></i>
                            <div class="small fw-semibold" id="analyticsChartEmptyText">
                                No material dispatch or return records for {{ $selectedYear }}.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Storage Yards / Godown Allocation -->
        <div class="col-12 col-lg-4">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-pie-chart text-info"></i>
                        <span class="fw-bold">Godown Storage Yards</span>
                    </div>
                    <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill small">
                        @if(!$godownChartData['has_data'])
                            No Activity
                        @elseif($godownChartData['mode'] === 'stock')
                            By Yard Stock
                        @else
                            By Operations
                        @endif
                    </span>
                </div>
                <div class="card-body d-flex flex-column justify-content-between p-3">
                    <div style="height: 180px; position: relative;" class="my-auto d-flex align-items-center justify-content-center">
                        @if($godownChartData['has_data'])
                            <canvas id="godownsDoughnutChart"></canvas>
                        @else
                            <div class="text-center text-muted small py-4">
                                <i class="bi bi-buildings fs-2 d-block mb-2 opacity-50"></i>
                                No godown stock or transactions recorded yet.
                            </div>
                        @endif
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        @forelse($godownsList as $g)
                            <div class="d-flex justify-content-between align-items-center mb-2 small">
                                <div class="text-truncate pe-2">
                                    <i class="bi bi-circle-fill me-1" style="color: {{ $g->dashboard_color }}; font-size: 0.6rem;"></i>
                                    <span class="fw-semibold">{{ $g->name }}</span>
                                    @if($g->city)
                                        <span class="text-muted" style="font-size: 0.72rem;">({{ $g->city }})</span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                    <span class="text-muted font-monospace" style="font-size: 0.72rem;">
                                        @if($godownChartData['mode'] === 'stock')
                                            {{ number_format((float) $g->dashboard_stock_qty, 0) }} PCS
                                        @else
                                            {{ (int) $g->dashboard_ops_count }} {{ (int) $g->dashboard_ops_count === 1 ? 'op' : 'ops' }}
                                        @endif
                                    </span>
                                    <span class="badge bg-secondary-subtle text-body border font-monospace">{{ $g->code }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-2">
                                No active godowns configured. <a href="{{ route('admin.godowns.index') }}">Add godown</a>
                            </div>
                        @endforelse

                        @if($godownChartData['unallocated_stock'] > 0)
                            <div class="text-muted border-top pt-2 mt-2" style="font-size: 0.72rem;">
                                <i class="bi bi-info-circle me-1"></i>
                                {{ number_format($godownChartData['unallocated_stock'], 0) }} PCS held in unallocated central stock.
                            </div>
                        @endif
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
                                @php
                                    $issueStatus = $issue->status ?? 'Dispatched';
                                    $issueBadgeClass = match ($issueStatus) {
                                        'Approved', 'Dispatched' => 'bg-success-subtle text-success border-success-subtle',
                                        'Cancelled' => 'bg-danger-subtle text-danger border-danger-subtle',
                                        'Pending' => 'bg-warning-subtle text-warning border-warning-subtle',
                                        default => 'bg-primary-subtle text-primary border-primary-subtle',
                                    };
                                @endphp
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
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $issue->godownFacility?->name ?? ($issue->godown ?: '—') }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 font-monospace">
                                            {{ number_format((float) $issue->total_quantity, 0) }} PCS
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $issueBadgeClass }} border rounded-pill small px-2 py-0.5">
                                            {{ ucfirst($issueStatus) }}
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
                                @php
                                    $damageAmt = (float) ($receive->total_breakage_amt ?? 0) + (float) ($receive->total_repair_amt ?? 0);
                                @endphp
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
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $receive->godownRecord?->name ?? ($receive->godown ?: '—') }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 font-monospace">
                                            {{ number_format((float) $receive->total_quantity, 0) }} PCS
                                        </span>
                                    </td>
                                    <td>
                                        @if($damageAmt > 0)
                                            <span class="text-danger fw-bold font-monospace small">₹{{ number_format($damageAmt, 2) }}</span>
                                        @else
                                            <span class="text-muted small">₹0.00</span>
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
        <!-- Work Orders -->
        <div class="col-12 col-lg-6">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-ruled text-primary"></i>
                        <span class="fw-bold">Recent Work Orders &amp; Rate Contracts</span>
                    </div>
                    <a href="{{ route('admin.work-orders.index') }}" class="btn btn-outline-erp btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-erp align-middle mb-0">
                        <thead>
                            <tr>
                                <th>WO No</th>
                                <th>Client</th>
                                <th>Contract Value</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentWorkOrders as $wo)
                                @php
                                    $woStatus = $wo->status ?? 'Active';
                                    $woBadgeClass = match ($woStatus) {
                                        'Active' => 'success',
                                        'Completed' => 'info',
                                        'Cancelled' => 'danger',
                                        default => 'warning',
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.work-orders.show', $wo) }}" class="fw-bold font-monospace text-primary">
                                            {{ $wo->work_order_no }}
                                        </a>
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $wo->date ? $wo->date->format('d-M-Y') : '—' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 170px;" title="{{ $wo->client->name ?? 'N/A' }}">
                                            {{ $wo->client->name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($wo->is_tonnage_rate_used && (float) $wo->tonnage_rate > 0)
                                            <span class="fw-bold text-success font-monospace">₹{{ number_format((float) $wo->tonnage_rate, 2) }}</span>
                                            <span class="text-muted small">/Ton</span>
                                        @else
                                            <span class="fw-bold font-monospace text-body">₹{{ number_format((float) $wo->final_total_calculated, 2) }}</span>
                                            <div class="text-muted" style="font-size: 0.7rem;">Itemized</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge-erp {{ $woBadgeClass }}"><span class="badge-erp-dot"></span> {{ $woStatus }}</span>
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
                                @php
                                    $isCancelledInv = str_starts_with((string) $inv->status, 'Cancelled');
                                @endphp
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
                                        <span class="fw-bold font-monospace {{ $isCancelledInv ? 'text-muted text-decoration-line-through' : 'text-success' }}">
                                            ₹{{ number_format((float) $inv->net_amt, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-erp {{ $isCancelledInv ? 'danger' : 'success' }}">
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

    <!-- Inventory Alerts & Commercial Overview Row -->
    <div class="row g-4 mb-4">
        <!-- Low / Reorder Stock Items -->
        <div class="col-12 col-lg-6">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle text-warning"></i>
                        <span class="fw-bold">Low &amp; Reorder Stock Alerts</span>
                    </div>
                    <a href="{{ route('admin.stock.index') }}" class="btn btn-outline-erp btn-sm">Stock Ledger</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-erp align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Current</th>
                                <th>Reorder At</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($criticalStockItems as $stockItem)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 190px;" title="{{ $stockItem->name }}">
                                            {{ $stockItem->name }}
                                        </div>
                                        <div class="text-muted font-monospace small" style="font-size: 0.72rem;">{{ $stockItem->item_code }}</div>
                                    </td>
                                    <td class="font-monospace fw-bold">
                                        {{ number_format((float) $stockItem->current_stock, 0) }} {{ $stockItem->unit }}
                                    </td>
                                    <td class="font-monospace text-muted small">
                                        {{ number_format((float) $stockItem->reorder_level, 0) }} {{ $stockItem->unit }}
                                    </td>
                                    <td>
                                        <span class="badge-erp {{ $stockItem->stock_status_badge_class }}">
                                            <span class="badge-erp-dot"></span> {{ $stockItem->stock_status }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.stock.adjust.form', $stockItem) }}" class="btn btn-sm btn-outline-secondary" title="Adjust Stock">
                                            <i class="bi bi-sliders"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-check-circle fs-3 d-block mb-1 text-success"></i>
                                        All active items are above reorder levels.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Quotations & Credit/Debit Notes -->
        <div class="col-12 col-lg-6">
            <div class="card-erp h-100 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-check text-info"></i>
                        <span class="fw-bold">Recent Quotations &amp; Billing Notes</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('admin.credit-notes.index') }}" class="badge bg-danger-subtle text-danger border border-danger-subtle text-decoration-none rounded-pill px-2 py-1" title="Active Credit Notes">
                            CN ({{ $metrics['billing_notes']['credit_count'] }}): ₹{{ number_format($metrics['billing_notes']['credit_total'], 0) }}
                        </a>
                        <a href="{{ route('admin.debit-notes.index') }}" class="badge bg-info-subtle text-info border border-info-subtle text-decoration-none rounded-pill px-2 py-1" title="Active Debit Notes">
                            DN ({{ $metrics['billing_notes']['debit_count'] }}): ₹{{ number_format($metrics['billing_notes']['debit_total'], 0) }}
                        </a>
                        <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-erp btn-sm">View All</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-erp align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Quotation No</th>
                                <th>Client / Contractor</th>
                                <th>Grand Total</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentQuotations as $quote)
                                @php
                                    $qStatus = $quote->status ?? 'Pending';
                                    $qBadgeClass = match ($qStatus) {
                                        'Approved', 'Active' => 'success',
                                        'Cancelled' => 'danger',
                                        default => 'warning',
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.quotations.show', $quote) }}" class="fw-bold font-monospace text-primary">
                                            {{ $quote->quotation_no }}
                                        </a>
                                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $quote->date ? $quote->date->format('d-M-Y') : '—' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 170px;" title="{{ $quote->client->name ?? $quote->contractor_name ?? 'N/A' }}">
                                            {{ $quote->client->name ?? $quote->contractor_name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="font-monospace fw-bold">
                                        ₹{{ number_format((float) $quote->grand_total, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge-erp {{ $qBadgeClass }}">
                                            <span class="badge-erp-dot"></span> {{ $qStatus }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.quotations.show', $quote) }}" class="btn btn-sm btn-outline-secondary" title="View Quotation">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No quotations recorded yet.</td>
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
                <span class="fw-bold">Live System Operations &amp; Audit Trail</span>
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
    const monthlyAnalytics = @json($chartData);
    const godownAnalytics = @json($godownChartData);

    function getThemeColors() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return {
            isDark: isDark,
            gridColor: isDark ? '#1f2937' : '#f1f5f9',
            textColor: isDark ? '#94a3b8' : '#64748b',
            surfaceBorder: isDark ? '#111827' : '#ffffff'
        };
    }

    let palette = getThemeColors();
    let movementChartInstance = null;
    let godownChartInstance = null;
    let currentMode = 'movement';

    const movementCanvas = document.getElementById('materialMovementChart');
    const titleEl = document.getElementById('analyticsChartTitle');
    const iconEl = document.getElementById('analyticsChartIcon');
    const movementBadgesEl = document.getElementById('movementTotalsBadges');
    const billingBadgesEl = document.getElementById('billingTotalsBadges');
    const emptyEl = document.getElementById('analyticsChartEmpty');
    const emptyTextEl = document.getElementById('analyticsChartEmptyText');

    function buildDatasetsForMode(mode) {
        if (mode === 'billing') {
            return [
                {
                    label: 'Hire Billing (₹)',
                    data: monthlyAnalytics.billing,
                    backgroundColor: '#10b981',
                    borderRadius: 4,
                    barPercentage: 0.45
                }
            ];
        }

        return [
            {
                label: 'Issued Material (Pcs)',
                data: monthlyAnalytics.issued,
                backgroundColor: '#264294',
                borderRadius: 4,
                barPercentage: 0.6
            },
            {
                label: 'Returned Material (Pcs)',
                data: monthlyAnalytics.returned,
                backgroundColor: '#009fe3',
                borderRadius: 4,
                barPercentage: 0.6
            }
        ];
    }

    function updateModeHeader(mode) {
        if (mode === 'billing') {
            if (titleEl) titleEl.textContent = 'Monthly Hire Billing Revenue (' + monthlyAnalytics.year + ')';
            if (iconEl) iconEl.className = 'bi bi-currency-rupee text-success';
            if (movementBadgesEl) movementBadgesEl.classList.add('d-none');
            if (billingBadgesEl) {
                billingBadgesEl.classList.remove('d-none');
                billingBadgesEl.classList.add('d-flex');
            }
            if (emptyEl) emptyEl.classList.toggle('d-none', Boolean(monthlyAnalytics.has_billing_data));
            if (emptyTextEl) emptyTextEl.textContent = 'No active billing invoices recorded for ' + monthlyAnalytics.year + '.';
        } else {
            if (titleEl) titleEl.textContent = 'Material Dispatch & Return Analytics (' + monthlyAnalytics.year + ')';
            if (iconEl) iconEl.className = 'bi bi-graph-up text-primary';
            if (billingBadgesEl) {
                billingBadgesEl.classList.add('d-none');
                billingBadgesEl.classList.remove('d-flex');
            }
            if (movementBadgesEl) movementBadgesEl.classList.remove('d-none');
            if (emptyEl) emptyEl.classList.toggle('d-none', Boolean(monthlyAnalytics.has_movement_data));
            if (emptyTextEl) emptyTextEl.textContent = 'No material dispatch or return records for ' + monthlyAnalytics.year + '.';
        }
    }

    // 1. Dynamic Material Dispatch & Return / Billing Analytics Chart
    if (movementCanvas && typeof Chart !== 'undefined') {
        movementChartInstance = new Chart(movementCanvas, {
            type: 'bar',
            data: {
                labels: monthlyAnalytics.labels,
                datasets: buildDatasetsForMode('movement')
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: palette.textColor,
                            font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600', size: 12 }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function (context) {
                                const val = Number(context.parsed.y || 0);
                                if (currentMode === 'billing') {
                                    return context.dataset.label + ': ₹' + val.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                                }
                                return context.dataset.label + ': ' + val.toLocaleString('en-IN') + ' PCS';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: palette.textColor }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: palette.gridColor },
                        ticks: {
                            color: palette.textColor,
                            callback: function (value) {
                                if (currentMode === 'billing') {
                                    return '₹' + Number(value).toLocaleString('en-IN');
                                }
                                return Number(value).toLocaleString('en-IN');
                            }
                        }
                    }
                }
            }
        });

        document.querySelectorAll('[data-chart-mode]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const mode = btn.getAttribute('data-chart-mode');
                if (!mode || mode === currentMode) {
                    return;
                }
                currentMode = mode;

                document.querySelectorAll('[data-chart-mode]').forEach(function (otherBtn) {
                    const isActive = otherBtn.getAttribute('data-chart-mode') === mode;
                    otherBtn.classList.toggle('btn-primary', isActive);
                    otherBtn.classList.toggle('active', isActive);
                    otherBtn.classList.toggle('btn-outline-primary', !isActive);
                });

                updateModeHeader(mode);
                movementChartInstance.data.datasets = buildDatasetsForMode(mode);
                movementChartInstance.update();
            });
        });
    }

    // 2. Dynamic Godowns Allocation / Operations Doughnut Chart
    const godownCanvas = document.getElementById('godownsDoughnutChart');
    if (godownCanvas && typeof Chart !== 'undefined' && godownAnalytics.has_data) {
        const totalGodownValue = godownAnalytics.values.reduce(function (sum, v) {
            return sum + Number(v || 0);
        }, 0);

        godownChartInstance = new Chart(godownCanvas, {
            type: 'doughnut',
            data: {
                labels: godownAnalytics.labels,
                datasets: [{
                    data: godownAnalytics.values,
                    backgroundColor: godownAnalytics.colors,
                    borderWidth: 2,
                    borderColor: palette.surfaceBorder
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const val = Number(context.parsed || 0);
                                const pct = totalGodownValue > 0 ? ((val / totalGodownValue) * 100).toFixed(1) : '0.0';
                                return context.label + ': ' + val.toLocaleString('en-IN') + ' ' + godownAnalytics.unit + ' (' + pct + '%)';
                            }
                        }
                    }
                },
                cutout: '72%'
            }
        });
    }

    // Keep chart theme colors synced when user toggles Dark/Light mode
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function () {
            window.setTimeout(function () {
                palette = getThemeColors();
                if (movementChartInstance) {
                    movementChartInstance.options.plugins.legend.labels.color = palette.textColor;
                    movementChartInstance.options.scales.x.ticks.color = palette.textColor;
                    movementChartInstance.options.scales.y.ticks.color = palette.textColor;
                    movementChartInstance.options.scales.y.grid.color = palette.gridColor;
                    movementChartInstance.update();
                }
                if (godownChartInstance) {
                    godownChartInstance.data.datasets[0].borderColor = palette.surfaceBorder;
                    godownChartInstance.update();
                }
            }, 0);
        });
    }
});
</script>
@endpush
