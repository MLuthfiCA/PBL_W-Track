<aside class="sidebar" id="sidebar" aria-label="Navigasi Utama">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link" style="display: flex; align-items: center; gap: 11px; text-decoration: none;">
            <div class="brand-logo" style="width: 36px; height: 36px; padding: 0; overflow: hidden; background: transparent; border-radius: 9px; flex-shrink: 0;">
                <img src="{{ asset('images/logo-wtrack.jpeg') }}"
                     alt="Logo W-Track"
                     style="width: 100%; height: 100%; object-fit: cover; display: block;"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <span style="display:none; width:100%; height:100%; align-items:center; justify-content:center; background:var(--primary); color:#fff; font-weight:700;">W</span>
            </div>
            <span class="brand-name" style="font-size: 18px; font-weight: 700; color: var(--text-main); letter-spacing: -0.3px;">W-Track</span>
        </a>
        <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Tutup menu">
            <i data-lucide="x" style="width:18px;height:18px;"></i>
        </button>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('equipment.index') }}"
           class="sidebar-link {{ request()->routeIs('equipment.*') ? 'active' : '' }}">
            <i data-lucide="box"></i>
            <span>Equipment</span>
        </a>

        <a href="{{ route('monitoring-iot.index') }}"
           class="sidebar-link {{ request()->routeIs('monitoring-iot.*') ? 'active' : '' }}">
            <i data-lucide="radio-tower"></i>
            <span>Monitoring IoT</span>
        </a>

        <a href="{{ route('transaksi.index') }}"
           class="sidebar-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i data-lucide="arrow-left-right"></i>
            <span>Transaksi</span>
        </a>

        <a href="{{ route('riwayat.index') }}"
           class="sidebar-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
            <i data-lucide="history"></i>
            <span>Riwayat</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                <i data-lucide="user-round" style="width:16px;height:16px;"></i>
            </div>
            <span class="sidebar-user-name">{{ Auth::user()->name ?? 'Admin Operasional' }}</span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-icon-btn" title="Keluar (Logout)" aria-label="Logout">
                <i data-lucide="log-out" style="width:17px;height:17px;"></i>
            </button>
        </form>
    </div>
</aside>
