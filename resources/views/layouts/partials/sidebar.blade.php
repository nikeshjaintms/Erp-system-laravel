<aside class="admin-sidebar" id="adminSidebar">
    <!-- Sidebar Header / Brand -->
   <div class="sidebar-header d-flex justify-content-center align-items-center w-100">
    <a href="{{ route('admin.dashboard') }}"
       class="brand-link d-flex justify-content-center align-items-center w-100"
       title="Kamdhenu Industries">

        <div class="brand-icon d-flex justify-content-center align-items-center">
            <img src="{{ asset('Kamdhenu industries favicon.png') }}"
                 alt="Kamdhenu Industries"
                 class="erp-logo-light erp-brand-favicon">

            <img src="{{ asset('Kamdhenu industries favicon white.png') }}"
                 alt="Kamdhenu Industries"
                 class="erp-logo-dark erp-brand-favicon">
        </div>

        <span class="visually-hidden">APEX ERP</span>
    </a>
</div>

    <!-- Sidebar Navigation -->
    <div class="sidebar-content">
        <!-- Main Navigation -->
        <div class="nav-section-title">Main</div>
        
        <div class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-speedometer2 nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </span>
                
            </a>
        </div>

        <div class="nav-section-title">Masters</div>

        <div class="nav-item">
            <a href="{{ route('admin.items.index') }}" class="nav-link-item {{ request()->routeIs('admin.items*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-box-seam nav-icon"></i>
                    <span class="nav-text">Item Master</span>
                </span>
            </a>
        </div>

         <div class="nav-item">
            <a href="{{ route('admin.godowns.index') }}" class="nav-link-item {{ request()->routeIs('admin.godowns*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-buildings nav-icon"></i>
                    <span class="nav-text">Godown Master</span>
                </span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.clients.index') }}" class="nav-link-item {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-people nav-icon"></i>
                    <span class="nav-text">Client Master</span>
                </span>
            </a>
        </div>

        <!-- Operations Navigation -->
        <div class="nav-section-title">Operations</div>

        <div class="nav-item">
            <a href="{{ route('admin.stock.index') }}" class="nav-link-item {{ request()->routeIs('admin.stock*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-boxes nav-icon"></i>
                    <span class="nav-text">Stock Ledger</span>
                </span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.quotations.index') }}" class="nav-link-item {{ request()->routeIs('admin.quotations*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-file-earmark-check nav-icon"></i>
                    <span class="nav-text">Quotations</span>
                </span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.work-orders.index') }}" class="nav-link-item {{ request()->routeIs('admin.work-orders*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-file-earmark-text nav-icon"></i>
                    <span class="nav-text">Work Orders</span>
                </span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.issue-to-client.index') }}" class="nav-link-item {{ request()->routeIs('admin.issue-to-client*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-truck nav-icon"></i>
                    <span class="nav-text">Issue To Client</span>
                </span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.receive-from-client.index') }}" class="nav-link-item {{ request()->routeIs('admin.receive-from-client*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-box-arrow-in-down nav-icon"></i>
                    <span class="nav-text">Receive From Client</span>
                </span>
            </a>
        </div>

        <!-- Finance & Accounting -->
        <div class="nav-section-title">Finance</div>

        <div class="nav-item">
            @php
                $isBillingActive = request()->routeIs('admin.billing.*')
                    || request()->routeIs('admin.billing-notes.*')
                    || request()->routeIs('admin.credit-notes.*')
                    || request()->routeIs('admin.debit-notes.*');
            @endphp
            <a href="#financeMenu" data-bs-toggle="collapse" class="nav-link-item {{ $isBillingActive ? 'active' : '' }}" role="button" aria-expanded="{{ $isBillingActive ? 'true' : 'false' }}">
                <span class="nav-link-main">
                    <i class="bi bi-wallet2 nav-icon"></i>
                    <span class="nav-text">Billing & Invoices</span>
                </span>
                <i class="bi bi-chevron-down nav-arrow" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse {{ $isBillingActive ? 'show' : '' }}" id="financeMenu">
                <ul class="sidebar-submenu">
                    <li class="submenu-item">
                        <a href="{{ route('admin.billing.index') }}" class="submenu-link {{ request()->routeIs('admin.billing.index') ? 'active' : '' }}">Invoices List</a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ route('admin.credit-notes.index') }}" class="submenu-link {{ request()->routeIs('admin.credit-notes.index') ? 'active' : '' }}">Credit Notes</a>
                    </li>
    
                    <li class="submenu-item">
                        <a href="{{ route('admin.debit-notes.index') }}" class="submenu-link {{ request()->routeIs('admin.debit-notes.index') ? 'active' : '' }}">Debit Notes</a>
                    </li>                 
                </ul>
            </div>
        </div>

        <!-- System Administration -->
        <div class="nav-section-title">Administration</div>

        <div class="nav-item">
            <a href="{{ route('admin.users') }}" class="nav-link-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-people nav-icon"></i>
                    <span class="nav-text">Users Management</span>
                </span>
            </a>
        </div>

        {{-- <div class="nav-item">
            <a href="{{ route('admin.settings') }}" class="nav-link-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-sliders nav-icon"></i>
                    <span class="nav-text">System Settings</span>
                </span>
            </a>
        </div> --}}

        <div class="nav-item">
            <a href="{{ route('admin.roles') }}" class="nav-link-item {{ request()->routeIs('admin.roles*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-shield-check nav-icon"></i>
                    <span class="nav-text">Roles & Permissions</span>
                </span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.activity-log') }}" class="nav-link-item {{ request()->routeIs('admin.activity-log*') ? 'active' : '' }}">
                <span class="nav-link-main">
                    <i class="bi bi-journal-text nav-icon"></i>
                    <span class="nav-text">Audit & Activity Logs</span>
                </span>
            </a>
        </div>
    </div>

    <!-- Sidebar Footer -->
    @php
        $sidebarUser = auth()->user();
        $sidebarName = $sidebarUser?->name ?? 'Administrator';
        $sidebarRole = $sidebarUser?->roles?->first()?->name ?? 'Super Administrator';
        $sidebarInitials = strtoupper(substr($sidebarName, 0, 2));
    @endphp
    <div class="sidebar-footer">
        <div class="user-mini-card">
            <div class="user-avatar rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; font-size: 0.8rem; flex-shrink: 0;" title="{{ $sidebarName }} ({{ $sidebarRole }})">
                {{ $sidebarInitials }}
            </div>
            <div class="user-info">
                <div class="user-name text-truncate" style="max-width: 130px;" title="{{ $sidebarName }}">{{ $sidebarName }}</div>
                <div class="user-role text-truncate" style="max-width: 130px;" title="{{ $sidebarRole }}">{{ $sidebarRole }}</div>
            </div>
            <div class="sidebar-user-actions d-flex align-items-center gap-1 ms-auto">
                <a href="{{ route('admin.settings') }}" class="text-white-50 hover-text-white p-1" title="Quick Settings">
                    <i class="bi bi-gear"></i>
                </a>
                <a href="{{ route('logout') }}" class="text-danger-emphasis p-1" title="Sign Out">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</aside>
