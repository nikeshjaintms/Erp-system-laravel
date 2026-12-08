<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('erp-theme-mode');
                const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const activeTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-bs-theme', activeTheme);
            } catch (e) {}
        })();
    </script>

    <title>@yield('title', 'Dashboard') | APEX ERP System</title>

    <!-- Favicon (Light & Dark theme aware) -->
    <link rel="icon" id="appFavicon" type="image/png" 
          href="{{ asset('Kamdhenu%20industries%20favicon.png') }}?v=2"
          data-light-href="{{ asset('Kamdhenu%20industries%20favicon.png') }}?v=2"
          data-dark-href="{{ asset('Kamdhenu%20industries%20favicon%20white.png') }}?v=2">
    <link rel="icon" type="image/png" href="{{ asset('Kamdhenu%20industries%20favicon.png') }}?v=2" media="(prefers-color-scheme: light)">
    <link rel="icon" type="image/png" href="{{ asset('Kamdhenu%20industries%20favicon%20white.png') }}?v=2" media="(prefers-color-scheme: dark)">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('Kamdhenu%20industries%20favicon.png') }}?v=2">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">

    <!-- Local Vendor Stylesheets (Offline & Local) -->
    <link rel="stylesheet" href="{{ asset('admin-assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/vendor/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/vendor/select2/select2-bootstrap-5-theme.min.css') }}">

    <!-- Custom Bootstrap ERP Admin Theme CSS -->
    <link rel="stylesheet" href="{{ asset('admin-assets/css/admin-theme.css') }}?v=5">

    @stack('styles')
</head>
<body>
    <!-- Mobile Sidebar Backdrop Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-wrapper">
        <!-- Sidebar Navigation -->
        @include('layouts.partials.sidebar')

        <!-- Main Content Area -->
        <div class="admin-main">
            <!-- Top Navbar -->
            @include('layouts.partials.navbar')

            <!-- Optional Page Header with Breadcrumbs & Action Toolbar -->
            @hasSection('header')
                @yield('header')
            @else
                <div class="page-header-wrapper d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <h1 class="page-title">@yield('page_title', 'Dashboard Overview')</h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-nav">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-door me-1"></i> Home</a></li>
                                @yield('breadcrumbs')
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @yield('actions')
                    </div>
                </div>
            @endif

            <!-- Page Content Body -->
            <main class="page-content-wrapper">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Global Footer -->
            @include('layouts.partials.footer')
        </div>
    </div>

    <!-- Universal Delete Confirmation Modal -->
    @include('layouts.partials.delete-modal')

    <!-- Local Vendor Scripts (Offline & Local) -->
    <script src="{{ asset('admin-assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin-assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/vendor/chartjs/chart.umd.min.js') }}"></script>
    <script src="{{ asset('admin-assets/vendor/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('admin-assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('admin-assets/vendor/select2/select2.min.js') }}"></script>

    <!-- Custom Bootstrap Admin Theme JS -->
    <script src="{{ asset('admin-assets/js/admin-theme.js') }}?v=4"></script>

    @stack('scripts')
</body>
</html>
