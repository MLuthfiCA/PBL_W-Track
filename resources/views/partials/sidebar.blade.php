<aside class="sidebar" id="sidebar" aria-label="Navigasi Utama">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <div class="brand-logo">W</div>
            <span class="brand-name">W-Track</span>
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
