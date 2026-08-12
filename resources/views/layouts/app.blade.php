<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) - PayrollPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { font-size: 14px; }
        @media (min-width: 768px) { html { font-size: 15px; } }
        @media (min-width: 1200px) { html { font-size: 16px; } }
        body { font-family: 'Inter', sans-serif; background: #f0f2f5; overflow-x: hidden; min-height: 100vh; display: flex; }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            width: 260px; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1040;
            background: linear-gradient(180deg, #1a1a2e 0%, #0f0f2e 100%);
            overflow-y: auto; overflow-x: hidden;
            transition: transform 0.3s ease, width 0.3s ease;
            display: flex; flex-direction: column;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }
        .sidebar-heading {
            font-size: 1.1rem; font-weight: 800; letter-spacing: -0.5px;
            padding: 1rem 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0;
        }
        .sidebar-heading i { font-size: 1.2rem; background: linear-gradient(135deg, #4f46e5, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .sidebar-close {
            display: none; margin-left: auto; background: none; border: none;
            color: rgba(255,255,255,0.4); font-size: 1.2rem; cursor: pointer;
        }
        .sidebar-nav { flex: 1; padding: 0.5rem 0; }
        .sidebar-nav .nav-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.6rem 1.2rem; font-size: 0.88rem; font-weight: 500;
            color: rgba(255,255,255,0.55); text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
        }
        .sidebar-nav .nav-item:hover {
            color: #fff; background: rgba(255,255,255,0.05);
            border-left-color: rgba(79,70,229,0.5);
        }
        .sidebar-nav .nav-item.active {
            color: #fff; background: rgba(79,70,229,0.15);
            border-left-color: #4f46e5; font-weight: 600;
        }
        .sidebar-nav .nav-item i { width: 1.25rem; text-align: center; flex-shrink: 0; font-size: 0.95rem; }
        .sidebar-nav .nav-label {
            font-size: 0.7rem; font-weight: 700; color: rgba(255,255,255,0.2);
            text-transform: uppercase; letter-spacing: 1px;
            padding: 1rem 1.2rem 0.3rem;
        }
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.5); z-index: 1035;
            -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px);
        }
        .sidebar-overlay.active { display: block; }

        /* Sidebar Responsive */
        @media (max-width: 1199.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: 4px 0 40px rgba(0,0,0,0.4); }
            .sidebar-close { display: block; }
        }

        /* ==================== MAIN ==================== */
        .main-wrapper {
            margin-left: 260px; width: calc(100% - 260px);
            min-height: 100vh; display: flex; flex-direction: column;
            transition: margin-left 0.3s ease, width 0.3s ease;
        }
        @media (max-width: 1199.98px) {
            .main-wrapper { margin-left: 0; width: 100%; }
        }

        /* ==================== NAVBAR ==================== */
        .top-navbar {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: 0.65rem 1.5rem; display: flex;
            align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1025;
            min-height: 56px;
        }
        .top-navbar .navbar-brand {
            font-size: 1rem; font-weight: 700; color: #1a1a2e;
            text-decoration: none; white-space: nowrap; overflow: hidden;
            text-overflow: ellipsis; max-width: 50vw;
        }
        @media (min-width: 576px) {
            .top-navbar .navbar-brand { max-width: 70vw; }
        }
        .navbar-actions { display: flex; align-items: center; gap: 0.5rem; }
        @media (min-width: 576px) { .navbar-actions { gap: 1rem; } }
        #sidebarToggle {
            background: none; border: none; font-size: 1.3rem;
            color: #374151; cursor: pointer; padding: 0.25rem;
            display: flex; align-items: center;
        }
        @media (min-width: 1200px) { #sidebarToggle { display: none; } }

        /* ==================== NOTIFICATION BELL ==================== */
        .notif-btn {
            position: relative; color: #4b5563; text-decoration: none;
            font-size: 1.25rem; padding: 0.25rem; display: flex;
            transition: color 0.2s;
        }
        .notif-btn:hover { color: #4f46e5; }
        .notif-badge {
            position: absolute; top: -2px; right: -4px;
            min-width: 17px; height: 17px; font-size: 0.55rem;
            display: flex; align-items: center; justify-content: center;
            line-height: 1;
        }
        .notif-dropdown {
            width: 340px; max-width: calc(100vw - 20px);
            border-radius: 12px; border: 1px solid #e5e7eb;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12); padding: 0;
        }
        @media (min-width: 400px) { .notif-dropdown { width: 360px; } }
        .notif-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 0.75rem 1rem; border-bottom: 1px solid #f0f0f0;
        }
        .notif-header strong { font-size: 0.85rem; }
        .notif-list { max-height: 320px; overflow-y: auto; }
        .notif-item a {
            display: block; color: inherit !important; text-decoration: none;
            padding: 0.7rem 1rem; border-bottom: 1px solid #f5f5f5;
            transition: background 0.15s;
        }
        .notif-item a:hover { background: #f9fafb; }
        .notif-item:last-child a { border-bottom: none; }
        .notif-footer {
            padding: 0.6rem 1rem; text-align: center;
            border-top: 1px solid #f0f0f0;
        }
        .notif-footer a { font-size: 0.78rem; color: #4f46e5; text-decoration: none; font-weight: 500; }

        /* ==================== USER DROPDOWN ==================== */
        .user-dropdown .dropdown-toggle { text-decoration: none; display: flex; align-items: center; gap: 0.5rem; }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 0.8rem; font-weight: 700; flex-shrink: 0;
        }
        .user-name { font-size: 0.85rem; font-weight: 600; color: #111827; }
        @media (max-width: 575.98px) {
            .user-name, .role-badge { display: none !important; }
        }
        .dropdown-menu-custom {
            border-radius: 12px; border: 1px solid #e5e7eb;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        /* ==================== CONTENT ==================== */
        .page-content {
            flex: 1; padding: 1rem;
        }
        @media (min-width: 576px) { .page-content { padding: 1.25rem 1.5rem; } }
        @media (min-width: 992px) { .page-content { padding: 1.5rem 2rem; } }
        .page-title {
            font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;
        }
        @media (min-width: 768px) { .page-title { font-size: 1.25rem; margin-bottom: 1.25rem; } }

        /* ==================== STAT CARDS ==================== */
        .stat-card {
            background: #fff; border-radius: 14px; padding: 1.1rem 1.2rem;
            border: 1px solid #e5e7eb; height: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        @media (min-width: 576px) { .stat-card { padding: 1.2rem 1.4rem; } }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }
        .stat-card .stat-icon-wrap {
            width: 40px; height: 40px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }
        @media (min-width: 576px) {
            .stat-card .stat-icon-wrap { width: 44px; height: 44px; font-size: 1.1rem; }
        }
        .stat-card .stat-value { font-size: 1.3rem; font-weight: 800; color: #1a1a2e; }
        @media (min-width: 576px) { .stat-card .stat-value { font-size: 1.5rem; } }
        @media (min-width: 768px) { .stat-card .stat-value { font-size: 1.6rem; } }
        .stat-card .stat-label { font-size: 0.75rem; color: #6b7280; font-weight: 500; }
        .stat-card .stat-footer { font-size: 0.72rem; color: #9ca3af; margin-top: 0.25rem; }
        @media (max-width: 575.98px) {
            .row.g-3 > .col-6 { flex: 0 0 50%; max-width: 50%; }
        }

        /* ==================== CARDS ==================== */
        .card-modern {
            border: none; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .card-modern .card-header {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: 0.9rem 1.2rem; border-radius: 14px 14px 0 0 !important;
        }
        @media (min-width: 768px) { .card-modern .card-header { padding: 1rem 1.4rem; } }
        .card-modern .card-header h6 { margin: 0; font-weight: 700; font-size: 0.9rem; }
        .card-modern .card-body { padding: 1.2rem; }
        @media (min-width: 768px) { .card-modern .card-body { padding: 1.4rem; } }

        /* ==================== TABLE ==================== */
        .table thead th {
            background: #f8fafc; border-bottom: 2px solid #e5e7eb;
            font-size: 0.75rem; font-weight: 700; color: #374151;
            text-transform: uppercase; letter-spacing: 0.5px;
            white-space: nowrap; padding: 0.6rem 0.75rem;
        }
        .table tbody td {
            font-size: 0.85rem; color: #374151; vertical-align: middle;
            padding: 0.6rem 0.75rem;
        }
        @media (max-width: 767.98px) {
            .table thead th, .table tbody td { padding: 0.5rem 0.5rem; font-size: 0.78rem; }
        }
        .table-hover tbody tr:hover { background: #f9fafb; }

        /* ==================== FORMS ==================== */
        .form-control, .form-select {
            min-height: 42px; font-size: 0.88rem; border-radius: 10px;
            border-color: #e5e7eb;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }
        .form-label { font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem; }
        @media (max-width: 575.98px) {
            .form-control, .form-select { min-height: 44px; font-size: 0.85rem; }
        }

        /* ==================== BUTTONS ==================== */
        .btn { border-radius: 10px; font-weight: 600; padding: 0.5rem 1rem; font-size: 0.88rem; min-height: 40px; }
        @media (max-width: 575.98px) {
            .btn { min-height: 44px; padding: 0.5rem 0.85rem; font-size: 0.85rem; }
            .btn-sm { min-height: 36px; }
        }
        .btn-primary { background: linear-gradient(135deg, #4f46e5, #6366f1); border: none; }
        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca, #4f46e5);
            box-shadow: 0 4px 15px rgba(79,70,229,0.3);
            transform: translateY(-1px);
        }
        .btn-outline-primary { border-color: #4f46e5; color: #4f46e5; }
        .btn-outline-primary:hover { background: #4f46e5; color: #fff; box-shadow: 0 4px 12px rgba(79,70,229,0.2); }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); border: none; }
        .btn-danger { background: linear-gradient(135deg, #ef4444, #dc2626); border: none; }
        .btn-info { background: linear-gradient(135deg, #06b6d4, #0891b2); border: none; color: #fff; }
        .btn-warning { background: linear-gradient(135deg, #f59e0b, #d97706); border: none; color: #fff; }

        /* ==================== BADGES ==================== */
        .badge-status {
            padding: 0.3em 0.65em; border-radius: 8px;
            font-size: 0.75rem; font-weight: 600; display: inline-block;
        }
        @media (max-width: 575.98px) {
            .badge-status { font-size: 0.7rem; padding: 0.25em 0.55em; }
        }

        /* ==================== PAGINATION ==================== */
        .pagination { margin: 0; flex-wrap: wrap; }
        .pagination .page-link {
            border-radius: 8px; margin: 0 2px; border-color: #e5e7eb;
            color: #374151; font-size: 0.85rem; padding: 0.4rem 0.75rem;
        }
        .pagination .page-item.active .page-link {
            background: #4f46e5; border-color: #4f46e5;
        }

        /* ==================== CHARTS ==================== */
        canvas { max-width: 100%; height: auto !important; }

        /* ==================== RESPONSIVE GRID ==================== */
        .row-responsive > [class*="col-"] { margin-bottom: 1rem; }

        /* Row equal height */
        .row-eq-height { display: flex; flex-wrap: wrap; }
        .row-eq-height > [class*="col-"] { display: flex; flex-direction: column; }
        .row-eq-height > [class*="col-"] > .card,
        .row-eq-height > [class*="col-"] > .stat-card { flex: 1; }

        /* ==================== ALERTS ==================== */
        .alert { border-radius: 12px; border: none; font-size: 0.88rem; }
        .alert-success { background: #f0fdf4; color: #166534; }
        .alert-danger { background: #fef2f2; color: #991b1b; }
        .alert-warning { background: #fffbeb; color: #92400e; }
        .alert-info { background: #eff6ff; color: #1e40af; }

        /* ==================== MODAL ==================== */
        .modal-content { border: none; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
        .modal-header { border-radius: 16px 16px 0 0; }
        .modal-footer { border-radius: 0 0 16px 16px; }

        /* ==================== SWEETALERT DARK ==================== */
        .swal-dark .swal2-popup {
            background: #1a1a2e; border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
        }
        .swal-dark .swal2-title { color: #fff; }
        .swal-dark .swal2-html-container { color: rgba(255,255,255,0.6); }
        .swal-dark .swal2-styled { border-radius: 10px; font-weight: 600; }

        /* ==================== RESPONSIVE BREAKPOINTS ==================== */
        /* XS: <576px */
        @media (max-width: 575.98px) {
            .page-content { padding: 0.75rem; }
            .container-fluid.px-4 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
            .top-navbar { padding: 0.5rem 0.75rem; }
            .row.g-3 { margin: -0.5rem; }
            .row.g-3 > [class*="col-"] { padding: 0.5rem; }
            .stat-card { padding: 0.9rem 1rem; }
            .card-modern .card-body { padding: 1rem; }
            .d-flex.gap-3 { gap: 0.5rem !important; }
            /* Tables: stacked on mobile for critical data */
            .table-stack thead { display: none; }
            .table-stack tbody tr {
                display: block; background: #fff; border-radius: 12px;
                padding: 0.8rem; margin-bottom: 0.75rem; border: 1px solid #e5e7eb;
            }
            .table-stack tbody td {
                display: flex; justify-content: space-between; align-items: center;
                padding: 0.35rem 0; border: none;
                border-bottom: 1px solid #f0f0f0; text-align: right;
            }
            .table-stack tbody td:last-child { border-bottom: none; }
            .table-stack tbody td::before {
                content: attr(data-label); font-weight: 600; font-size: 0.75rem;
                color: #6b7280; text-transform: uppercase; letter-spacing: 0.3px;
            }
        }

        /* SM: 576px+ */
        @media (min-width: 576px) {
            .container-fluid.px-4 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
            .page-content { padding: 1.25rem; }
        }

        /* MD: 768px+ */
        @media (min-width: 768px) {
            .page-content { padding: 1.5rem; }
            .container-fluid.px-4 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
            /* Sidebar visible on md+ */
            @media (min-width: 1200px) {
                .page-content { padding: 1.75rem 2rem; }
                .container-fluid.px-4 { padding-left: 2rem !important; padding-right: 2rem !important; }
            }
        }

        /* Large Desktop: 1600px+ */
        @media (min-width: 1600px) {
            .sidebar { width: 280px; }
            .main-wrapper { margin-left: 280px; width: calc(100% - 280px); }
            .page-content { padding: 2rem 2.5rem; }
            .container-fluid.px-4 { padding-left: 2.5rem !important; padding-right: 2.5rem !important; }
            .stat-card { padding: 1.5rem 1.8rem; }
            .stat-card .stat-value { font-size: 1.8rem; }
        }

        /* 2K / 4K: 2560px+ */
        @media (min-width: 2560px) {
            .sidebar { width: 300px; }
            .main-wrapper { margin-left: 300px; width: calc(100% - 300px); }
            .page-content { padding: 2.5rem 3rem; max-width: 1800px; }
            .container-fluid { max-width: 1800px; }
            html { font-size: 17px; }
        }

        /* 4K: 3840px+ */
        @media (min-width: 3840px) {
            html { font-size: 19px; }
            .sidebar { width: 320px; }
            .main-wrapper { margin-left: 320px; width: calc(100% - 320px); }
            .page-content { max-width: 2000px; padding: 3rem 4rem; }
        }

        /* ==================== UTILITY ==================== */
        .text-truncate-2 {
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .gap-1 { gap: 0.25rem !important; }
        .gap-2 { gap: 0.5rem !important; }
        .gap-3 { gap: 0.75rem !important; }
        @media (min-width: 576px) { .gap-sm-3 { gap: 1rem !important; } }

        /* Mobile touch targets */
        .touch-target { min-height: 44px; min-width: 44px; display: inline-flex; align-items: center; justify-content: center; }

        /* Print */
        @media print {
            .sidebar, .top-navbar, .sidebar-overlay { display: none !important; }
            .main-wrapper { margin-left: 0 !important; width: 100% !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @if(Auth::check())
        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-heading">
                <i class="bi bi-cash-stack"></i>
                <span>PayrollPro</span>
                <button class="sidebar-close" id="sidebarClose" aria-label="Tutup sidebar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            @include('partials.sidebar')
        </aside>

        <!-- Main Content -->
        <div class="main-wrapper" id="mainWrapper">
            <!-- Navbar -->
            @include('partials.navbar')

            <!-- Content -->
            <div class="page-content">
                <div class="container-fluid px-0">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                            <span>{{ session('success') }}</span>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                            <span>{{ session('error') }}</span>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                            <span>{{ session('warning') }}</span>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </div>
        </div>
    @else
        <div class="w-100">
            @yield('content')
        </div>
    @endif

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Sidebar Toggle
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('active');
        }

        document.addEventListener('DOMContentLoaded', function() {
            var toggleBtn = document.getElementById('sidebarToggle');
            var closeBtn = document.getElementById('sidebarClose');
            var overlay = document.getElementById('sidebarOverlay');

            if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
            if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
            if (overlay) overlay.addEventListener('click', toggleSidebar);

            // Auto-close sidebar on link click (mobile/tablet)
            document.querySelectorAll('#sidebar .nav-item').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 1200) toggleSidebar();
                });
            });

            // Notification unread count polling
            var notifRoute = '{{ route("notifications.unread-count") }}';
            if (notifRoute) {
                setInterval(function() {
                    fetch(notifRoute)
                        .then(function(r) { return r.json(); })
                        .then(function(d) {
                            var badge = document.getElementById('notifBadge');
                            if (d.count > 0) {
                                if (badge) {
                                    badge.textContent = d.count > 9 ? '9+' : d.count;
                                    badge.style.display = 'flex';
                                }
                            } else if (badge) {
                                badge.style.display = 'none';
                            }
                        })
                        .catch(function() {});
                }, 30000);
            }
        });

        // SweetAlert Flash Messages (wrapped to prevent CDN failure from breaking page scripts)
        try {
            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('success')), timer: 3000, showConfirmButton: false, customClass: { popup: 'swal-dark' } });
            @endif
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')), timer: 3000, showConfirmButton: false, customClass: { popup: 'swal-dark' } });
            @endif
        } catch(e) {}

        // SweetAlert confirmation helper
        function confirmAction(formOrUrl, title, text, confirmText, confirmColor) {
            Swal.fire({
                title: title || 'Konfirmasi',
                text: text || 'Apakah Anda yakin?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: confirmColor || '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmText || 'Ya!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'swal-dark' }
            }).then(function(result) {
                if (result.isConfirmed) {
                    if (typeof formOrUrl === 'string') {
                        window.location.href = formOrUrl;
                    } else {
                        formOrUrl.submit();
                    }
                }
            });
            return false;
        }
    </script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>
