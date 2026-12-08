@extends('layouts.admin')

@section('title', 'System Audit & Activity Logs')
@section('page_title', 'System Audit & Activity Logs')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Administration</a></li>
    <li class="breadcrumb-item active" aria-current="page">Activity Logs</li>
@endsection

@section('actions')
    <a href="{{ route('admin.activity-log.export') }}" class="btn btn-outline-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-download"></i>
        <span>Export Log Archive</span>
    </a>
@endsection

@section('content')
    <!-- Overview Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Total Logged Events</div>
                <div class="h3 fw-bold my-1 text-primary">{{ number_format($totalEvents) }}</div>
                <div class="small text-muted">Audited with Spatie Activitylog</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Events Today</div>
                <div class="h3 fw-bold my-1 text-success">{{ number_format($todayEvents) }}</div>
                <div class="small text-muted">Operations recorded today</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Active Operators</div>
                <div class="h3 fw-bold my-1 text-info">{{ $distinctOperators }} Active</div>
                <div class="small text-muted">Recorded system users</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-erp p-3 text-center">
                <div class="text-muted small fw-semibold text-uppercase">Log Retention</div>
                <div class="h3 fw-bold my-1">365 Days</div>
                <div class="small text-muted">Automated prune enabled</div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-erp mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.activity-log') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search by description, operator name, or subject..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="event" class="form-select" onchange="this.form.submit()">
                        <option value="">All Event Types</option>
                        <option value="issued" {{ request('event') === 'issued' ? 'selected' : '' }}>Issued (Dispatches)</option>
                        <option value="returned" {{ request('event') === 'returned' ? 'selected' : '' }}>Returned (Inward Receipts)</option>
                        <option value="adjusted" {{ request('event') === 'adjusted' ? 'selected' : '' }}>Stock Adjustment</option>
                        <option value="created" {{ request('event') === 'created' ? 'selected' : '' }}>Created Records</option>
                        <option value="updated" {{ request('event') === 'updated' ? 'selected' : '' }}>Updated Records</option>
                        <option value="deleted" {{ request('event') === 'deleted' ? 'selected' : '' }}>Deleted Records</option>
                    </select>
                </div>
                <div class="col-6 col-md-3 text-end d-flex justify-content-end gap-2">
                    @if(request('search') || request('event'))
                        <a href="{{ route('admin.activity-log') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-1"></i> Clear</a>
                    @endif
                    <button type="submit" class="btn btn-outline-erp"><i class="bi bi-filter me-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Activity Log Table -->
    <div class="card-erp">
        <div class="card-header">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-journal-text text-primary"></i>
                <span>Audit Trail Records</span>
            </div>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                {{ $activities->total() }} Total Records
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-erp align-middle">
                <thead>
                    <tr>
                        <th style="width: 70px;">S.No</th>
                        <th>Timestamp</th>
                        <th>User / Operator</th>
                        <th>Action Performed</th>
                        <th>Event Type</th>
                        <th>Properties & Details</th>
                        <th class="text-end">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $log)
                        @php
                            $eventType = strtolower($log->event ?: ($log->properties['type'] ?? $log->log_name ?? 'record'));
                            $causer = $log->causer;
                            $causerName = $causer?->name ?? 'System Automated';
                            $causerInitials = strtoupper(substr($causerName, 0, 2));
                            $causerRole = $causer?->roles?->first()?->name ?? ($causer ? 'User' : 'Cron Job');
                        @endphp
                        <tr>
                            <td>
                                <span class="font-monospace fw-semibold text-secondary">{{ $activities->firstItem() + $loop->index }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold text-nowrap">{{ $log->created_at ? $log->created_at->format('M d, Y H:i:s') : 'N/A' }}</div>
                                <span class="text-muted small" style="font-size: 0.72rem;">{{ $log->created_at ? $log->created_at->diffForHumans() : '' }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center border border-primary-subtle" style="width: 30px; height: 30px; font-size: 0.75rem; flex-shrink: 0;">
                                        {{ $causerInitials }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-nowrap">{{ $causerName }}</div>
                                        <span class="text-muted small font-monospace" style="font-size: 0.7rem;">{{ $causerRole }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium text-break" style="max-width: 320px;">{{ $log->description }}</div>
                                @if($log->subject_type)
                                    <span class="badge bg-secondary-subtle text-body border border-secondary-subtle font-monospace mt-1" style="font-size: 0.7rem;">
                                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if(in_array($eventType, ['created', 'returned', 'bootstrap']))
                                    <span class="badge-erp success"><span class="badge-erp-dot"></span> {{ strtoupper($eventType) }}</span>
                                @elseif(in_array($eventType, ['issued', 'deleted']))
                                    <span class="badge-erp danger"><span class="badge-erp-dot"></span> {{ strtoupper($eventType) }}</span>
                                @elseif(in_array($eventType, ['updated', 'download', 'adjusted']))
                                    <span class="badge-erp info"><span class="badge-erp-dot"></span> {{ strtoupper($eventType) }}</span>
                                @elseif($eventType === 'login')
                                    <span class="badge-erp primary"><span class="badge-erp-dot"></span> {{ strtoupper($eventType) }}</span>
                                @else
                                    <span class="badge-erp warning"><span class="badge-erp-dot"></span> {{ strtoupper($eventType) }}</span>
                                @endif
                            </td>
                            <td>
                                @if(!empty($log->properties) && count($log->properties) > 0)
                                    @if(isset($log->properties['remarks']))
                                        <div class="small text-muted text-truncate" style="max-width: 220px;" title="{{ $log->properties['remarks'] }}">
                                            <i class="bi bi-info-circle me-1"></i>{{ $log->properties['remarks'] }}
                                        </div>
                                    @endif
                                    @if(isset($log->properties['quantity']))
                                        <div class="small font-monospace text-primary">
                                            Qty: {{ $log->properties['quantity'] }}
                                            @if(isset($log->properties['balance_after']))
                                                <span class="text-muted">(Bal: {{ $log->properties['balance_after'] }})</span>
                                            @endif
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small px-2 py-0.5">
                                    <i class="bi bi-shield-check me-1"></i> Recorded
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x fs-1 d-block mb-2 text-secondary"></i>
                                <p class="mb-0 fw-semibold">No activity logs recorded matching your search.</p>
                                <small>Try adjusting your search criteria or event filters.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activities->hasPages())
        <div class="card-footer bg-transparent border-top p-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span class="small text-muted">Showing {{ $activities->firstItem() }} to {{ $activities->lastItem() }} of {{ $activities->total() }} entries</span>
            <div>{{ $activities->links('pagination::bootstrap-5') }}</div>
        </div>
        @endif
    </div>
@endsection
