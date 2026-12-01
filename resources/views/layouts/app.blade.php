<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - W-Track</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wtrack.jpeg') }}">

    <!-- Google Fonts: Roboto & Roboto Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;500;600&family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #3949AB;
            --primary-dark: #2C387E;
            --primary-light: #E8EAF6;
            --bg-app: #F5F7FA;
            --bg-surface: #FFFFFF;
            --border-color: #E2E8F0;
            --border-subtle: #E5E7EB;
            --text-main: #202535;
            --text-secondary: #5F6A7D;
            --text-neutral: #6B7280;
            --success: #2E9E5B;
            --success-bg: #E8F7EE;
            --warning: #F59E0B;
            --warning-bg: #FEF5E6;
            --danger: #E53935;
            --danger-bg: #FDECEC;
            --radius-card: 12px;
            --shadow-card: 0 2px 10px rgba(32, 37, 53, 0.04);
            --sidebar-width: 220px;
            --topbar-height: 68px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-app);
            color: var(--text-main);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .font-mono {
            font-family: 'Roboto Mono', monospace;
        }

        /* ── APP SHELL ──────────────────────────────────────── */
        .app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* ── SIDEBAR (220px PUTIH) ──────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-surface);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            transition: transform 0.25s ease;
        }

        .sidebar-brand {
            height: var(--topbar-height);
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-logo {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--primary);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.3px;
        }

        .sidebar-close-btn {
            display: none;
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 4px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            overflow-y: auto;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary) !important;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .sidebar-link svg {
            width: 18px;
            height: 18px;
            color: var(--text-secondary);
            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background: #F1F5F9;
            color: var(--text-main) !important;
        }

        .sidebar-link:hover svg {
            color: var(--text-main);
        }

        .sidebar-link.active {
            background: var(--primary-light) !important;
            color: var(--primary) !important;
            font-weight: 600;
        }

        .sidebar-link.active svg {
            color: var(--primary) !important;
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .sidebar-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .logout-icon-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .logout-icon-btn:hover {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 90;
        }

        .sidebar-overlay.open {
            display: block;
        }

        /* ── MAIN WRAPPER & TOPBAR (68px) ───────────────────── */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            height: var(--topbar-height);
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            padding: 6px;
            color: var(--text-main);
            cursor: pointer;
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.2;
        }

        .page-subtitle {
            font-size: 12.5px;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-meta {
            text-align: right;
            margin-right: 4px;
        }

        .topbar-date {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-main);
        }

        .topbar-updated {
            font-size: 11.5px;
            color: var(--text-neutral);
        }

        .topbar-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--border-subtle);
            background: var(--bg-surface);
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .topbar-icon-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        .content-area {
            padding: 24px 28px;
            flex: 1;
        }

        /* ── SHARED UI COMPONENTS ───────────────────────────── */
        .wt-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-card);
            padding: 20px;
            box-shadow: var(--shadow-card);
        }

        .wt-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .wt-btn-primary {
            background: var(--primary);
            color: #FFFFFF;
        }

        .wt-btn-primary:hover {
            background: var(--primary-dark);
        }

        .wt-btn-outline {
            background: #FFFFFF;
            border-color: var(--border-subtle);
            color: var(--text-main);
        }

        .wt-btn-outline:hover {
            background: #F8FAFC;
            border-color: #CBD5E1;
        }

        .wt-input,
        .wt-select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text-main);
            background: #FFFFFF;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .wt-input:focus,
        .wt-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(57, 73, 171, 0.12);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-success { background: var(--success-bg); color: var(--success); }
        .badge-warning { background: var(--warning-bg); color: var(--warning); }
        .badge-danger  { background: var(--danger-bg);  color: var(--danger); }
        .badge-neutral { background: #F1F5F9; color: var(--text-secondary); }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-close-btn {
                display: inline-flex;
            }
            .main-wrapper {
                margin-left: 0;
            }
            .mobile-menu-btn {
                display: inline-flex;
            }
            .topbar {
                padding: 0 16px;
            }
            .content-area {
                padding: 18px 16px;
            }
        }

        @media (max-width: 600px) {
            .topbar-meta {
                display: none;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <div class="app-shell">
        @include('partials.sidebar')

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <div class="main-wrapper">
            @include('partials.topbar')

            <main class="content-area">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebarEl = document.getElementById('sidebar');
        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebarMenu() {
            sidebarEl?.classList.add('open');
            sidebarOverlay?.classList.add('open');
        }

        function closeSidebarMenu() {
            sidebarEl?.classList.remove('open');
            sidebarOverlay?.classList.remove('open');
        }

        mobileMenuBtn?.addEventListener('click', openSidebarMenu);
        sidebarCloseBtn?.addEventListener('click', closeSidebarMenu);
        sidebarOverlay?.addEventListener('click', closeSidebarMenu);
    </script>

    @yield('scripts')
</body>
</html>
