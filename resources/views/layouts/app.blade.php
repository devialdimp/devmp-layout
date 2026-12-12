<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TEMPLATE LAYOUT DEVMP')</title>

    {{-- <link rel="icon"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='102'>⚙</text></svg>"> --}}

    <link rel="icon" type="image/png" href="{{ asset('devmp/dist/assets/img/DEVMPLogo.png') }}">

    {{-- pramuat tema lebih dulu agar tidak berkedip saat halaman dimuat --}}
    <script>
        (function() {
            try {
                var t = localStorage.getItem('theme');
                if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                document.documentElement.setAttribute('data-bs-theme', t);
            } catch (e) {}
        })();
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.18/index.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('devmp/dist/css/devmp.css') }}">

    <style>
        /* ================= DESIGN TOKENS ================= */
        :root {
            --header-h: 64px;
            --footer-h: 48px;
            --lte-sidebar-header-height: 64px;
            --brand: #4f46e5;
            --brand-soft: rgba(79, 70, 229, .10);
            --brand-grad: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            --sidebar-bg: #ffffff;
            --sidebar-text: #475569;
            --sidebar-hover: #f1f5f9;
            --sidebar-border: #e2e8f0;
            --page-bg: #f4f6fb;
            --card-radius: 14px;
        }

        [data-bs-theme="dark"] {
            --brand-soft: rgba(129, 140, 248, .15);
            --sidebar-bg: #111827;
            --sidebar-text: #cbd5e1;
            --sidebar-hover: #1f2937;
            --sidebar-border: #1f2937;
            --page-bg: #0b1120;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            font-size: .925rem;
            background: var(--page-bg);
        }

        .app-wrapper {
            background: var(--page-bg);
        }

        /* ================= NAVBAR ================= */
        .app-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            height: var(--header-h) !important;
            min-height: var(--header-h) !important;
            max-height: var(--header-h) !important;
            padding: 0 !important;
            box-sizing: border-box;
            border-bottom: 1px solid var(--sidebar-border) !important;
            background: color-mix(in srgb, var(--bs-body-bg) 85%, transparent);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .header-btn {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: var(--bs-body-color);
            position: relative;
            transition: background .2s;
        }

        .header-btn:hover {
            background: var(--brand-soft);
            color: var(--brand);
        }

        .notif-dot {
            position: absolute;
            top: 7px;
            right: 8px;
            width: 9px;
            height: 9px;
            background: #ef4444;
            border: 2px solid var(--bs-body-bg);
            border-radius: 50%;
        }

        .global-search {
            position: relative;
            width: 280px;
        }

        .global-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--bs-secondary-color);
            pointer-events: none;
        }

        .global-search input {
            padding-left: 36px;
            border-radius: 10px;
            background: var(--bs-tertiary-bg);
            border-color: transparent;
        }

        .global-search input:focus {
            background: var(--bs-body-bg);
            border-color: var(--brand);
            box-shadow: 0 0 0 3px var(--brand-soft);
        }

        .avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #fff;
            font-weight: 600;
            flex-shrink: 0;
        }

        .dropdown-menu {
            border-radius: 14px;
            border: 1px solid var(--bs-border-color);
            box-shadow: 0 12px 32px rgba(15, 23, 42, .12);
            animation: dropIn .15s ease-out;
        }

        .dropdown-item {
            border-radius: 8px;
            margin: 2px 6px;
            width: auto;
        }

        @keyframes dropIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .notif-menu {
            width: 340px;
            max-width: calc(100vw - 24px);
        }

        .notif-item {
            display: flex;
            gap: 12px;
            padding: 10px 14px;
            text-decoration: none;
            color: inherit;
            border-bottom: 1px solid var(--bs-border-color);
        }

        .notif-item:hover {
            background: var(--bs-tertiary-bg);
        }

        .notif-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ================= SIDEBAR ================= */
        .app-sidebar {
            background: var(--sidebar-bg) !important;
            border-right: 1px solid var(--sidebar-border);
            box-shadow: none !important;
        }

        body .app-wrapper .app-sidebar .sidebar-brand {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: auto !important;
            z-index: 2;
            display: flex !important;
            align-items: stretch;
            flex: none !important;
            height: var(--header-h) !important;
            min-height: var(--header-h) !important;
            max-height: var(--header-h) !important;
            padding: 0 !important;
            box-sizing: border-box;
            border-bottom: 1px solid var(--sidebar-border) !important;
            background: transparent !important;
        }

        .app-sidebar .sidebar-brand .brand-link {
            height: 100%;
            width: 100%;
            padding: 0 1.1rem !important;
            display: flex;
            align-items: center;
            gap: .75rem;
            text-decoration: none;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            font-size: 1.1rem;
            justify-content: center;
            padding: 2px;
            flex-shrink: 0;
            overflow: hidden;

            border: 0px solid #343434;
            box-shadow:
                0 0 0 1px rgba(0, 0, 0, 0.12),
                0 3px 8px rgba(0, 0, 0, 0.35);
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            display: block;
        }

        .brand-text {
            font-weight: 700;
            letter-spacing: .3px;
            color: var(--bs-body-color);
            white-space: nowrap;
            font-size: 1rem;
        }

        .sidebar-menu .nav-header {
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: 1.2px;
            color: var(--bs-secondary-color);
            padding: 1.1rem 1.2rem .4rem;
        }

        .sidebar-menu .nav-link {
            color: var(--sidebar-text);
            border-radius: 10px;
            margin: 2px 10px;
            padding: .6rem .8rem;
            transition: all .18s ease;
        }

        .sidebar-menu .nav-link:hover {
            background: var(--sidebar-hover);
            color: var(--brand);
        }

        .sidebar-menu .nav-link.active,
        .sidebar-menu .menu-open>.nav-link {
            background: var(--brand-soft) !important;
            color: var(--brand) !important;
            font-weight: 600;
            box-shadow: none;
        }

        .sidebar-menu>.nav-item>.nav-link.active {
            position: relative;
        }

        .sidebar-menu>.nav-item>.nav-link.active::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 20%;
            height: 60%;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: var(--brand);
        }

        .sidebar-menu .nav-treeview .nav-link {
            font-size: .88rem;
        }

        .app-sidebar {
            position: fixed;
            overflow: hidden;
        }

        body .app-wrapper .app-sidebar .sidebar-wrapper {
            position: absolute;
            top: var(--header-h);
            bottom: var(--footer-h);
            left: 0;
            right: 0;
            height: auto !important;
            margin: 0 !important;
            padding-top: 0 !important;
        }

        .sidebar-footer {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: var(--footer-h);
            box-sizing: border-box;
            display: flex;
            align-items: center;
            border-top: 1px solid var(--sidebar-border);
            padding: 0 1rem;
            font-size: .8rem;
            line-height: 1;
            color: var(--bs-secondary-color);
            background: var(--sidebar-bg);
        }

        @media (min-width: 992px) {

            .sidebar-mini.sidebar-collapse .app-sidebar:not(:hover) .brand-text,
            .sidebar-mini.sidebar-collapse .app-sidebar:not(:hover) .sidebar-footer,
            .sidebar-mini.sidebar-collapse .app-sidebar:not(:hover) .nav-header {
                display: none !important;
            }

            .sidebar-mini.sidebar-collapse .app-sidebar:not(:hover) .nav-link {
                margin: 2px 8px;
            }

            .sidebar-mini.sidebar-collapse .app-sidebar:not(:hover) .brand-link {
                justify-content: center;
                padding: 0;
            }
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                box-shadow: 8px 0 30px rgba(0, 0, 0, .15) !important;
            }

            .global-search {
                display: none;
            }
        }

        /* ================= CONTENT ================= */
        .app-content-header {
            padding: 1.4rem .5rem .6rem;
        }

        .app-content-header h3,
        .app-content-header .page-heading {
            color: var(--bs-body-color) !important;
        }

        .page-heading {
            font-weight: 700;
            letter-spacing: -.3px;
            margin: 0;
        }

        .breadcrumb {
            font-size: .82rem;
        }

        .card {
            border: 1px solid var(--bs-border-color);
            border-radius: var(--card-radius);
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--bs-border-color);
            font-weight: 600;
        }

        .btn {
            border-radius: 10px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
        }

        .table> :not(caption)>*>* {
            padding: .75rem .9rem;
        }

        .table thead th {
            font-size: .74rem;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--bs-secondary-color);
            font-weight: 600;
        }

        .table-responsive {
            border-radius: var(--card-radius);
        }

        .app-footer {
            height: var(--footer-h);
            min-height: var(--footer-h);
            box-sizing: border-box;
            display: flex;
            align-items: center;
            padding: 0 !important;
            font-size: .8rem;
            line-height: 1;
            color: var(--bs-secondary-color);
            background: var(--bs-body-bg);
            border-top: 1px solid var(--sidebar-border) !important;
        }

        .app-footer>.container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* ================= PAGINATION ================= */
        .pagination-sm .page-link {
            padding: 4px 10px !important;
            font-size: .85rem !important;
            border-radius: 8px !important;
        }

        .pagination-sm .page-item {
            margin: 0 2px !important;
        }

        .pagination-sm .page-item.active .page-link {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }

        .pagination-sm nav>div:first-child,
        .pagination-sm nav p {
            display: none !important;
        }

        .pagination-sm nav {
            display: flex;
            justify-content: flex-end;
        }

        /* ================= UTILITIES ================= */
        #loadingOverlay {
            position: fixed;
            inset: 0;
            z-index: 10000;
            background: color-mix(in srgb, var(--bs-body-bg) 80%, transparent);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity .3s, visibility .3s;
        }

        #loadingOverlay.hide {
            opacity: 0;
            visibility: hidden;
        }

        #backToTop {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 0;
            background: var(--brand-grad);
            color: #fff;
            box-shadow: 0 6px 18px rgba(79, 70, 229, .4);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all .25s;
            z-index: 1020;
        }

        #backToTop.show {
            opacity: 1;
            visibility: visible;
            transform: none;
        }

        .toast-container {
            z-index: 9999;
        }

        @media (prefers-reduced-motion: reduce) {
            *:not(.spinner-border) {
                animation: none !important;
                transition: none !important;
            }
        }

        [data-bs-theme="dark"] .os-theme-dark {
            --os-handle-bg: rgba(255, 255, 255, .35);
            --os-handle-bg-hover: rgba(255, 255, 255, .55);
            --os-handle-bg-active: rgba(255, 255, 255, .7);
        }

        [data-bs-theme="dark"] .swal2-popup {
            background: #1f2937;
            color: #e5e7eb;
        }

        [data-bs-theme="dark"] .swal2-title,
        [data-bs-theme="dark"] .swal2-html-container {
            color: #e5e7eb;
        }

        /* ================= TANGGAL & JAM (DROPDOWN) ================= */
        .datetime-menu {
            width: 240px;
            max-width: calc(100vw - 24px);
        }

        .dt-head {
            padding: .7rem 1rem;
            text-align: center;
            color: #fff;
            background: var(--brand-grad);
        }

        .dt-time {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 1px;
            font-variant-numeric: tabular-nums;
        }

        .dt-date {
            font-size: .78rem;
            opacity: .9;
        }

        .dt-cal {
            padding: .6rem .7rem .5rem;
        }

        .dt-cal-title {
            text-align: center;
            font-weight: 600;
            font-size: .78rem;
            margin-bottom: .35rem;
        }

        .dt-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            text-align: center;
        }

        .dt-grid span {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 26px;
            font-size: .72rem;
            border-radius: 6px;
            font-variant-numeric: tabular-nums;
        }

        .dt-weekdays span {
            height: 20px;
            font-size: .62rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--bs-secondary-color);
        }

        .dt-grid span.today {
            background: var(--brand);
            color: #fff;
            font-weight: 700;
        }

        .dt-foot {
            padding: .4rem 1rem;
            font-size: .7rem;
            text-align: center;
            color: var(--bs-secondary-color);
            background: var(--bs-tertiary-bg);
            border-top: 1px solid var(--bs-border-color);
        }

        .dt-grid span.muted {
            color: var(--bs-secondary-color);
            opacity: .45;
        }

        .modal-dialog-compact {
            width: calc(100% - 1rem);
            max-width: var(--modal-w, 480px);
            margin-left: auto;
            margin-right: auto;
        }

        /* ================= PROFIL SAYA ================= */
        .profile-photo {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--brand-soft);
            box-shadow: 0 3px 10px rgba(0, 0, 0, .15);
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .profile-tabs {
            background: var(--bs-tertiary-bg);
            padding: 4px;
            border-radius: 12px;
        }

        .profile-tabs .nav-link {
            color: var(--bs-body-color);
            border-radius: 9px;
            font-weight: 500;
            font-size: .88rem;
        }

        .profile-tabs .nav-link.active {
            background: var(--brand);
            color: #fff;
        }

        /* ================= PENGATURAN: MODE TAMPILAN ================= */
        .theme-option {
            display: block;
            position: relative;
            cursor: pointer;
            height: 100%;
            padding: .5rem;
            border: 2px solid var(--bs-border-color);
            border-radius: var(--card-radius);
            transition: border-color .18s, background .18s;
        }

        .theme-option:hover {
            border-color: var(--brand);
        }

        .theme-option.active {
            border-color: var(--brand);
            background: var(--brand-soft);
        }

        .theme-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .theme-preview {
            display: flex;
            height: 64px;
            overflow: hidden;
            border-radius: 10px;
            border: 1px solid rgba(128, 128, 128, .25);
        }

        .theme-preview .p-side {
            width: 24%;
        }

        .theme-preview .p-main {
            flex: 1;
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .theme-preview .p-main i {
            display: block;
            height: 14px;
            border-radius: 6px;
        }

        .theme-preview .p-main i:last-child {
            width: 60%;
        }

        .preview-light {
            background: #f4f6fb;
        }

        .preview-light .p-side {
            background: #fff;
            border-right: 1px solid #e2e8f0;
        }

        .preview-light .p-main i {
            background: #fff;
        }

        .preview-dark {
            background: #0b1120;
        }

        .preview-dark .p-side {
            background: #111827;
            border-right: 1px solid #1f2937;
        }

        .preview-dark .p-main i {
            background: #1f2937;
        }

        .preview-system {
            position: relative;
        }

        .preview-system .layer {
            position: absolute;
            inset: 0;
            display: flex;
        }

        .preview-system .layer-dark {
            clip-path: inset(0 0 0 50%);
        }

        #btnLogout {
            display: flex;
            align-items: center;
            width: calc(100% - 12px);
            margin: 2px 6px;
            box-sizing: border-box;
            border-radius: 8px;
            text-align: left;
        }
    </style>
    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-mini">

    <script>
        try {
            if (innerWidth >= 992 && localStorage.getItem('sidebar-locked') !== 'true')
                document.body.classList.add('sidebar-collapse');
        } catch (e) {}
    </script>

    {{-- Loading overlay --}}
    <div id="loadingOverlay">
        <div class="spinner-border text-primary" role="status" style="width:2.5rem;height:2.5rem;">
            <span class="visually-hidden">Memuat...</span>
        </div>
    </div>

    <div class="app-wrapper">

        {{-- ================= NAVBAR ================= --}}
        <nav class="app-header navbar navbar-expand">
            <div class="container-fluid px-3">
                <ul class="navbar-nav align-items-center gap-1">
                    <li class="nav-item">
                        <a class="header-btn" data-lte-toggle="sidebar" href="#" role="button"
                            aria-label="Buka/tutup sidebar">
                            <i class="bi bi-list fs-5"></i>
                        </a>
                    </li>
                </ul>

                @php
                    $user = Auth::guard('web')->user();
                    $name = $user->name ?? 'DEVMP';
                    $email = $user->email ?? '';
                    $role = $user->role ?? '';
                    $inisial = collect(explode(' ', $name))
                        ->filter()
                        ->map(fn($n) => strtoupper(substr($n, 0, 1)))
                        ->take(2)
                        ->join('');
                    $roleColors = ['super_admin' => 'bg-danger', 'admin' => 'bg-primary'];
                    $roleNames = ['super_admin' => 'Super Admin', 'admin' => 'Admin'];
                    $colorClass = $roleColors[$role] ?? 'bg-danger';
                @endphp

                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    {{-- Tanggal & jam (dropdown) --}}
                    <li class="nav-item dropdown">
                        <a href="#" class="header-btn" data-bs-toggle="dropdown" aria-expanded="false"
                            aria-label="Tanggal dan jam" title="Tanggal & jam">
                            <i class="bi bi-calendar3"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end datetime-menu mt-2 p-0 overflow-hidden">
                            <div class="dt-head">
                                <div class="dt-time" id="liveClock">00:00:00</div>
                                <div class="dt-date">
                                    <span id="dtDay">{{ now()->translatedFormat('l') }}</span>,
                                    <span id="dtDate">{{ now()->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>

                            <div class="dt-cal">
                                <div class="dt-cal-title" id="calTitle"></div>
                                <div class="dt-grid dt-weekdays">
                                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span>
                                    <span>Jum</span><span>Sab</span><span>Min</span>
                                </div>
                                <div class="dt-grid" id="calDays"></div>
                            </div>

                            <div class="dt-foot">
                                <i class="bi bi-globe2 me-1"></i><span id="dtZone"></span>
                            </div>
                        </div>
                    </li>

                    {{-- Notifikasi --}}
                    <li class="nav-item dropdown">
                        <a href="#" class="header-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                            aria-expanded="false" aria-label="Notifikasi">
                            <i class="bi bi-bell"></i>
                            <span class="notif-dot"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notif-menu p-0 mt-2">
                            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                                <strong>Notifikasi</strong>
                                <a href="#" class="small text-decoration-none">Tandai dibaca</a>
                            </div>
                            @yield('notifications')
                            @if (!View::hasSection('notifications'))
                                <a href="#" class="notif-item">
                                    <div class="notif-icon bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-info-circle"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold small">Penjualan Meningkat!</div>
                                        <div class="text-body-secondary small">Produk DEVMP Solutions
                                            menduduki peringkat tertingi pada bulan ini.</div>
                                    </div>
                                </a>
                            @endif
                            <a href="#" class="d-block text-center small py-2 text-decoration-none">
                                Lihat semua
                            </a>
                        </div>
                    </li>

                    <li class="nav-item d-none d-md-block">
                        <span class="text-body-tertiary px-1">|</span>
                    </li>

                    {{-- Akun --}}
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex align-items-center gap-2 px-2"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="avatar {{ $colorClass }} shadow-sm"
                                style="width:36px;height:36px;font-size:13px;">
                                {{ $inisial }}
                            </div>
                            <div class="d-none d-md-block lh-sm text-start">
                                <div class="fw-semibold small">{{ \Illuminate\Support\Str::limit($name, 18) }}</div>
                                <div class="text-body-secondary" style="font-size:.72rem;">
                                    {{ $roleNames[$role] ?? 'Developer' }}
                                </div>
                            </div>
                            <i class="bi bi-chevron-down text-body-secondary small d-none d-md-inline"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end mt-2 p-0 overflow-hidden" style="min-width:260px">
                            <li class="px-4 py-4 text-center border-bottom"
                                style="background: var(--bs-tertiary-bg);">
                                <div class="avatar {{ $colorClass }} shadow-sm mx-auto mb-3"
                                    style="width: 64px; height: 64px; font-size: 23px;">
                                    {{ $inisial }}
                                </div>
                                <div class="fw-bold text-body mb-1" style="font-size: 15px;"> DEVMP Solutions
                                    {{-- {{ $name }} --}}
                                </div>
                                <div class="text-body-secondary" style="font-size: 11px;">
                                    {{ $roleNames[$role] ?? 'Developer' }}
                                </div>
                            </li>
                            <li class="pt-2">
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#"
                                    data-bs-toggle="modal" data-bs-target="#profileModal">
                                    <i class="bi bi-person-circle"></i><span>Profil Saya</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#"
                                    data-bs-toggle="modal" data-bs-target="#settingsModal">
                                    <i class="bi bi-gear text-secondary"></i><span>Pengaturan</span>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider my-1">
                            </li>
                            <li class="pb-2">
                                <button id="btnLogout" type="button"
                                    class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Keluar</span>
                                </button>
                                <form id="logoutForm" method="POST" action="#" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        {{-- ================= SIDEBAR ================= --}}
        <aside class="app-sidebar">
            <div class="sidebar-brand">
                <a href="#" class="brand-link">
                    <span class="brand-logo">
                        <img src="{{ asset('devmp/dist/assets/img/DEVMPLogo.png') }}" alt="DEVMP">
                    </span>
                    <span class="brand-text">NAMA APLIKASI</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false" id="sidebarMenu">

                        {{-- UMUM --}}
                        <li class="nav-header">UMUM</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        {{-- MENU APLIKASI 1 --}}
                        <li class="nav-header">MENU APLIKASI 1</li>
                        <li class="nav-item {{ request()->routeIs('admin.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-database"></i>
                                <p>Nama Fitur <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon bi bi-people"></i>
                                        <p>Nama Fitur 1</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon bi bi-tools"></i>
                                        <p>Nama Fitur 2</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- MENU APLIKASI 2 --}}
                        <li class="nav-header">MENU APLIKASI 2</li>
                        <li class="nav-item {{ request()->routeIs('transaksi.*') ? 'menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-arrow-left-right"></i>
                                <p>Nama Fitur <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#"
                                        class="nav-link {{ request()->routeIs('transaksi.fitur-1.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-box-arrow-up"></i>
                                        <p>Nama Fitur 1</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#"
                                        class="nav-link {{ request()->routeIs('transaksi.fitur-2.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-box-arrow-in-down"></i>
                                        <p>Nama Fitur 2</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- MENU APLIKASI 3 --}}
                        <li class="nav-header">MENU APLIKASI 3</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-clock-history"></i>
                                <p>Nama Fitur</p>
                            </a>
                        </li>

                        {{-- LAINNYA --}}
                        <li class="nav-header">LAINNYA</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-bar-chart-line"></i>
                                <p>Nama Fitur</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-gear"></i>
                                <p>Pengaturan</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="sidebar-footer">
                <i class="bi bi-shield-check me-1"></i> Versi 1.6.5
            </div>
        </aside>

        {{-- ================= MAIN ================= --}}
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row align-items-center g-2">
                        <div class="col-sm-7">
                            @hasSection('page-title')
                                <h3 class="page-heading">@yield('page-title')</h3>
                            @endif
                            @hasSection('page-subtitle')
                                <p class="text-body-secondary mb-0 small">@yield('page-subtitle')</p>
                            @endif
                        </div>
                        <div class="col-sm-5">
                            @hasSection('breadcrumb')
                                <ol class="breadcrumb justify-content-sm-end mb-0">
                                    <li class="breadcrumb-item"><a href="#"><i
                                                class="bi bi-house-door"></i></a></li>
                                    @yield('breadcrumb')
                                </ol>
                            @endif
                        </div>
                    </div>
                    @hasSection('header-actions')
                        <div class="mt-3 d-flex flex-wrap gap-2">@yield('header-actions')</div>
                    @endif
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Terdapat
                                kesalahan input:</div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Tutup"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </main>

        {{-- ================= TOAST ================= --}}
        <div class="toast-container position-fixed top-0 end-0 p-3">
            @if (session('success'))
                <div id="toastSuccess" class="toast align-items-center text-bg-success border-0 shadow"
                    role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"></button>
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div id="toastError" class="toast align-items-center text-bg-danger border-0 shadow" role="alert"
                    aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"></button>
                    </div>
                </div>
            @endif
        </div>

        {{-- ================= FOOTER ================= --}}
        <footer class="app-footer">
            <div
                class="container-fluid d-flex flex-column flex-md-row justify-content-between align-items-center gap-1 text-center text-md-start">
                <span>&copy; {{ date('Y') }} <strong>Nama Aplikasi</strong>. Hak cipta dilindungi.</span>
                <span>Developed by <strong>DEVMP Solutions.</strong></span>
            </div>
        </footer>
    </div>

    {{-- ================= MODAL PROFIL SAYA ================= --}}
    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-compact" style="max-width: 480px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="profileModalLabel">
                        <i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    {{-- Tab --}}
                    <ul class="nav nav-pills nav-fill profile-tabs mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tabProfilBtn" data-bs-toggle="pill"
                                data-bs-target="#tabProfil" type="button" role="tab">
                                <i class="bi bi-person me-1"></i>Profil
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tabSandiBtn" data-bs-toggle="pill"
                                data-bs-target="#tabSandi" type="button" role="tab">
                                <i class="bi bi-key me-1"></i>Kata Sandi
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">

                        {{-- ===== TAB PROFIL: foto + username ===== --}}
                        <div class="tab-pane fade show active" id="tabProfil" role="tabpanel">
                            <form method="POST" action="#" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="text-center mb-3">
                                    <div class="profile-photo mx-auto mb-2">
                                        <img id="photoPreview"
                                            src="{{ !empty($user->photo) ? asset('storage/' . $user->photo) : '' }}"
                                            alt="Foto profil" class="{{ empty($user->photo) ? 'd-none' : '' }}">
                                        <div id="photoInitial"
                                            class="avatar {{ $colorClass }} {{ !empty($user->photo) ? 'd-none' : '' }}"
                                            style="width:100%;height:100%;font-size:32px;">
                                            {{ $inisial }}
                                        </div>
                                    </div>

                                    <label for="photoInput" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-camera me-1"></i>Ganti Foto
                                    </label>
                                    <input type="file" name="photo" id="photoInput" class="d-none"
                                        accept="image/png,image/jpeg">
                                    <div class="form-text">JPG atau PNG, maksimal 2 MB.</div>
                                    <div class="text-danger small d-none" id="photoError"></div>
                                    @error('photo')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="usernameInput" class="form-label fw-semibold">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-at"></i></span>
                                        <input type="text" name="username" id="usernameInput"
                                            class="form-control @error('username') is-invalid @enderror"
                                            value="{{ old('username', $user->username ?? '') }}"
                                            placeholder="Masukkan username" required>
                                        @error('username')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-check2-circle me-1"></i>Simpan Profil
                                </button>
                            </form>
                        </div>

                        {{-- ===== TAB KATA SANDI ===== --}}
                        <div class="tab-pane fade" id="tabSandi" role="tabpanel">
                            <form method="POST" action="#">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                                    <div class="input-group">
                                        <input type="password" name="current_password"
                                            class="form-control @error('current_password') is-invalid @enderror"
                                            autocomplete="current-password" required>
                                        <button class="btn btn-outline-secondary" type="button" data-toggle-password
                                            tabindex="-1"><i class="bi bi-eye"></i></button>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kata Sandi Baru</label>
                                    <div class="input-group">
                                        <input type="password" name="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            autocomplete="new-password" minlength="8" required>
                                        <button class="btn btn-outline-secondary" type="button" data-toggle-password
                                            tabindex="-1"><i class="bi bi-eye"></i></button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-text">Minimal 8 karakter.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" class="form-control"
                                            autocomplete="new-password" required>
                                        <button class="btn btn-outline-secondary" type="button" data-toggle-password
                                            tabindex="-1"><i class="bi bi-eye"></i></button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-shield-lock me-1"></i>Ubah Kata Sandi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between py-2">
                    <small class="text-body-secondary bi bi-shield-check" style="font-size: .72rem;"> Versi
                        1.6.5</small>
                    <small class="text-body-secondary" style="font-size: .72rem;">Developed By <strong>DEVMP
                            Solutions.</strong></small>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MODAL PENGATURAN ================= --}}
    <div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-compact" style="max-width: 480px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="settingsModalLabel">
                        <i class="bi bi-gear me-2 text-primary"></i>Pengaturan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    {{-- Mode Tampilan --}}
                    <div class="fw-semibold mb-2">Mode Tampilan</div>
                    <div class="row g-2">
                        <div class="col-4">
                            <label class="theme-option">
                                <input type="radio" name="themeMode" value="light">
                                <div class="theme-preview preview-light">
                                    <span class="p-side"></span>
                                    <span class="p-main"><i></i><i></i></span>
                                </div>
                                <div class="small fw-semibold mt-2 text-center">Terang</div>
                            </label>
                        </div>
                        <div class="col-4">
                            <label class="theme-option">
                                <input type="radio" name="themeMode" value="dark">
                                <div class="theme-preview preview-dark">
                                    <span class="p-side"></span>
                                    <span class="p-main"><i></i><i></i></span>
                                </div>
                                <div class="small fw-semibold mt-2 text-center">Gelap</div>
                            </label>
                        </div>
                        <div class="col-4">
                            <label class="theme-option">
                                <input type="radio" name="themeMode" value="system">
                                <div class="theme-preview preview-system">
                                    <div class="layer preview-light">
                                        <span class="p-side"></span>
                                        <span class="p-main"><i></i><i></i></span>
                                    </div>
                                    <div class="layer layer-dark preview-dark">
                                        <span class="p-side"></span>
                                        <span class="p-main"><i></i><i></i></span>
                                    </div>
                                </div>
                                <div class="small fw-semibold mt-2 text-center">Ikuti Sistem</div>
                            </label>
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- Layar Penuh --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="fullscreenSwitch" class="fw-semibold mb-0" style="cursor:pointer;">
                            Tampilkan Layar Penuh
                        </label>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="fullscreenSwitch"
                                style="cursor:pointer;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between py-2">
                    <small class="text-body-secondary bi bi-shield-check" style="font-size: .72rem;"> Versi
                        1.6.5</small>
                    <small class="text-body-secondary" style="font-size: .72rem;">Developed By <strong>DEVMP
                            Solutions.</strong></small>
                </div>
            </div>
        </div>
    </div>

    <button id="backToTop" type="button" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

    {{-- ================= JAVASCRIPT ================= --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js">
    </script>
    <script src="{{ asset('devmp/dist/js/devmp.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.body;
            const $ = (s, c = document) => c.querySelector(s);
            const $$ = (s, c = document) => [...c.querySelectorAll(s)];

            // ---------- Jam, tanggal, kalender mini & zona waktu ----------
            const clock = $('#liveClock');
            const dtDay = $('#dtDay');
            const dtDate = $('#dtDate');
            const dtZone = $('#dtZone');
            const calTitle = $('#calTitle');
            const calDays = $('#calDays');
            let calKey = '';

            if (dtZone) {
                try {
                    const zone = Intl.DateTimeFormat().resolvedOptions().timeZone;
                    const offset = -new Date().getTimezoneOffset() / 60;
                    const sign = offset >= 0 ? '+' : '-';
                    dtZone.textContent = `${zone} (UTC${sign}${Math.abs(offset)})`;
                } catch (e) {}
            }

            // Kalender digambar ulang saat tanggal berganti
            const renderCalendar = now => {
                if (!calDays) return;
                const y = now.getFullYear(),
                    m = now.getMonth(),
                    d = now.getDate();
                const key = `${y}-${m}-${d}`;
                if (key === calKey) return;
                calKey = key;

                calTitle.textContent = now.toLocaleDateString('id-ID', {
                    month: 'long',
                    year: 'numeric'
                });

                const offset = (new Date(y, m, 1).getDay() + 6) % 7;
                const total = new Date(y, m + 1, 0).getDate();
                const prevTotal = new Date(y, m, 0).getDate();

                let html = '';
                // Tanggal bulan lalu (redup)
                for (let i = offset - 1; i >= 0; i--) {
                    html += `<span class="muted">${prevTotal - i}</span>`;
                }
                // Tanggal bulan ini
                for (let i = 1; i <= total; i++) {
                    html += `<span class="${i === d ? 'today' : ''}">${i}</span>`;
                }
                // Tanggal bulan berikutnya (redup), sampai genap 42 sel
                const rest = 42 - offset - total;
                for (let i = 1; i <= rest; i++) {
                    html += `<span class="muted">${i}</span>`;
                }
                calDays.innerHTML = html;
            };

            const tick = () => {
                const now = new Date();
                if (clock) clock.textContent = now.toLocaleTimeString('id-ID', {
                    hour12: false
                }).replace(/\./g, ':');
                if (dtDay) dtDay.textContent = now.toLocaleDateString('id-ID', {
                    weekday: 'long'
                });
                if (dtDate) dtDate.textContent = now.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
                renderCalendar(now);
            };
            tick();
            setInterval(tick, 1000);

            // ---------- Samakan tinggi brand sidebar dengan header ----------
            const headerEl = $('.app-header');
            const brandEl = $('.app-sidebar .sidebar-brand');
            const syncBrandHeight = () => {
                if (!headerEl || !brandEl) return;
                const h = headerEl.getBoundingClientRect().height;
                ['height', 'min-height', 'max-height'].forEach(p =>
                    brandEl.style.setProperty(p, h + 'px', 'important'));
            };
            syncBrandHeight();
            window.addEventListener('resize', syncBrandHeight);
            window.addEventListener('load', syncBrandHeight);

            // ---------- Mode tampilan (di modal Pengaturan) ----------
            const root = document.documentElement;
            const mq = window.matchMedia('(prefers-color-scheme: dark)');

            const getThemePref = () => {
                try {
                    return localStorage.getItem('theme') || 'system';
                } catch (e) {
                    return 'system';
                }
            };
            const applyTheme = pref => {
                const eff = pref === 'system' ? (mq.matches ? 'dark' : 'light') : pref;
                root.setAttribute('data-bs-theme', eff);
            };
            const syncThemeOptions = pref => {
                $$('input[name="themeMode"]').forEach(r => {
                    r.checked = r.value === pref;
                    r.closest('.theme-option').classList.toggle('active', r.checked);
                });
            };

            syncThemeOptions(getThemePref());

            $$('input[name="themeMode"]').forEach(r => {
                r.addEventListener('change', () => {
                    try {
                        if (r.value === 'system') localStorage.removeItem('theme');
                        else localStorage.setItem('theme', r.value);
                    } catch (e) {}
                    applyTheme(r.value);
                    syncThemeOptions(r.value);
                });
            });

            // Jika memilih "Ikuti Sistem".
            mq.addEventListener?.('change', () => {
                if (getThemePref() === 'system') applyTheme('system');
            });

            // ---------- Profil: pratinjau & validasi foto ----------
            const photoInput = $('#photoInput');
            const photoPreview = $('#photoPreview');
            const photoInitial = $('#photoInitial');
            const photoError = $('#photoError');

            photoInput?.addEventListener('change', function() {
                const file = this.files[0];
                photoError.classList.add('d-none');
                if (!file) return;

                if (!['image/jpeg', 'image/png'].includes(file.type)) {
                    photoError.textContent = 'Format foto harus JPG atau PNG.';
                    photoError.classList.remove('d-none');
                    this.value = '';
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    photoError.textContent = 'Ukuran foto maksimal 2 MB.';
                    photoError.classList.remove('d-none');
                    this.value = '';
                    return;
                }

                photoPreview.src = URL.createObjectURL(file);
                photoPreview.classList.remove('d-none');
                photoInitial.classList.add('d-none');
            });

            // ---------- Profil: tampil/sembunyikan kata sandi ----------
            $$('[data-toggle-password]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = btn.parentElement.querySelector('input');
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            });

            // ---------- Profil: otomatis open ketika error ----------
            @if ($errors->hasAny(['username', 'photo']))
                new bootstrap.Modal('#profileModal').show();
            @elseif ($errors->hasAny(['current_password', 'password']))
                new bootstrap.Modal('#profileModal').show();
                bootstrap.Tab.getOrCreateInstance('#tabSandiBtn').show();
            @endif

            // ---------- Layar penuh (di modal Pengaturan) ----------
            const fsSwitch = $('#fullscreenSwitch');
            const syncFullscreen = () => {
                if (fsSwitch) fsSwitch.checked = !!document.fullscreenElement;
            };
            syncFullscreen();

            fsSwitch?.addEventListener('change', () => {
                if (fsSwitch.checked) {
                    document.documentElement.requestFullscreen?.().catch(syncFullscreen);
                } else if (document.fullscreenElement) {
                    document.exitFullscreen?.();
                }
            });

            // saklar ikut berubah jika pengguna keluar layar penuh lewat tombol Esc
            document.addEventListener('fullscreenchange', syncFullscreen);

            // ---------- Sidebar (status tersimpan di desktop) ----------
            const btnToggle = $('[data-lte-toggle="sidebar"]');
            if (window.innerWidth >= 992) {
                try {
                    const locked = localStorage.getItem('sidebar-locked');
                    body.classList.toggle('sidebar-collapse', locked !== 'true');
                } catch (err) {}
            }
            btnToggle?.addEventListener('click', () => {
                setTimeout(() => {
                    if (window.innerWidth >= 992) {
                        try {
                            localStorage.setItem('sidebar-locked',
                                body.classList.contains('sidebar-collapse') ? 'false' : 'true');
                        } catch (err) {}
                    }
                }, 100);
            });

            // Scrollbar sidebar
            const sidebarWrapper = $('.sidebar-wrapper');
            const OS = window.OverlayScrollbarsGlobal?.OverlayScrollbars;
            if (sidebarWrapper && OS) {
                OS(sidebarWrapper, {
                    scrollbars: {
                        theme: 'os-theme-dark',
                        autoHide: 'leave',
                        clickScroll: true
                    }
                });
            }

            // Tutup sidebar otomatis setelah memilih menu di mobile
            $$('.sidebar-wrapper .nav-link[href]:not([href="#"])').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992 && body.classList.contains('sidebar-open')) {
                        btnToggle?.click();
                    }
                });
            });

            // ---------- Pencarian menu (filter hanya untuk sidebar) + Ctrl/Cmd + K ----------
            const search = $('#globalSearch');
            document.addEventListener('keydown', e => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    search?.focus();
                }
            });
            search?.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                $$('#sidebarMenu .nav-item').forEach(li => {
                    if (li.closest('.nav-treeview') === null && li.querySelector(
                            ':scope > .nav-treeview')) return;
                    const text = li.textContent.toLowerCase();
                    li.style.display = !q || text.includes(q) ? '' : 'none';
                });
                $$('#sidebarMenu > .nav-item.menu-parent, #sidebarMenu > .nav-item').forEach(li => {
                    const sub = li.querySelector(':scope > .nav-treeview');
                    if (!sub) return;
                    const any = $$('.nav-item', sub).some(i => i.style.display !== 'none');
                    li.style.display = !q || any ? '' : 'none';
                    if (q && any) li.classList.add('menu-open');
                });
                $$('#sidebarMenu .nav-header').forEach(h => h.style.display = q ? 'none' : '');
            });

            // ---------- Logout ----------
            $('#btnLogout')?.addEventListener('click', () => {
                Swal.fire({
                    title: 'Keluar',
                    text: 'Apakah Anda yakin ingin keluar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(r => {
                    if (r.isConfirmed) $('#logoutForm').submit();
                });
            });

            // ---------- Konfirmasi hapus ----------
            const esc = s => String(s).replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));

            document.addEventListener('submit', e => {
                const form = e.target.closest?.('.form-delete');
                if (!form) return;
                e.preventDefault();
                const name = esc(form.dataset.name ?? 'data ini');
                Swal.fire({
                    title: form.dataset.title ?? 'Konfirmasi Hapus',
                    html: `${esc(form.dataset.text ?? 'Yakin ingin menghapus data ini?')}<br><strong>${name}</strong>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(r => {
                    if (r.isConfirmed) form.submit();
                });
            });

            // ---------- Cegah submit ganda utama ----------
            document.addEventListener('submit', e => {
                const f = e.target;
                if (e.defaultPrevented || f.matches('.form-delete, [data-allow-multi]')) return;
                if (f.dataset.submitting) {
                    e.preventDefault();
                    return;
                }
                f.dataset.submitting = '1';
                f.querySelectorAll('button[type="submit"]').forEach(b => b.classList.add('disabled'));
            });

            // pulihkan tombol saat kembali lewat tombol back
            window.addEventListener('pageshow', e => {
                if (!e.persisted) return;
                document.querySelectorAll('form[data-submitting]').forEach(f => {
                    delete f.dataset.submitting;
                    f.querySelectorAll('.disabled[type="submit"]').forEach(b => b.classList.remove(
                        'disabled'));
                });
            });

            // ---------- Toast ----------
            ['toastSuccess', 'toastError'].forEach(id => {
                const el = document.getElementById(id);
                if (el) new bootstrap.Toast(el, {
                    delay: 4000
                }).show();
            });

            // ---------- Tombol kembali ke atas ----------
            const toTop = $('#backToTop');
            window.addEventListener('scroll', () => {
                toTop.classList.toggle('show', window.scrollY > 300);
            }, {
                passive: true
            });
            toTop.addEventListener('click', () => window.scrollTo({
                top: 0,
                behavior: 'smooth'
            }));

            // ---------- Cegah submit ganda pada form umum ----------
            $$('form:not(.form-delete):not([data-allow-multi])').forEach(f => {
                f.addEventListener('submit', function() {
                    if (f.dataset.submitting) return false;
                    f.dataset.submitting = '1';
                    $$('button[type="submit"]', f).forEach(b => b.classList.add('disabled'));
                });
            });
        });

        // ---------- Loading overlay ----------
        function hideLoading() {
            document.getElementById('loadingOverlay')?.classList.add('hide');
        }

        function showLoading() {
            document.getElementById('loadingOverlay')?.classList.remove('hide');
        }
        window.addEventListener('load', hideLoading);
        window.addEventListener('pageshow', hideLoading);
    </script>
    @stack('scripts')
</body>

</html>
