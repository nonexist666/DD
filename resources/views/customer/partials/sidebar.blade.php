{{-- Bar mobile --}}
<div class="mobile-bar" id="mobile-bar">
    <a href="{{ route('customer.dashboard') }}" class="brand">
        <div class="brand-text"><b>Beranjak.</b></div>
    </a>
    <div class="mobile-bar-actions">
        <span class="quota-pill">
            <i data-lucide="wallet" class="ico"></i>
            <b>{{ auth()->user()->kuota ?? 0 }}</b>
        </span>
        <button class="menu-btn" id="menu-btn" type="button" aria-label="Buka menu" aria-expanded="false">
            <i data-lucide="menu" class="ico"></i>
        </button>
    </div>
</div>
<div class="scrim" id="scrim"></div>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ route('customer.dashboard') }}" class="brand">
        <div class="brand-text"><b>Beranjak.</b><span>Panel Customer</span></div>
    </a>

    <nav class="nav">
        <div class="nav-label">Menu Utama</div>

        <a href="{{ route('customer.dashboard') }}" class="nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard" class="ico"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('customer.invitations.create') }}" class="nav-item {{ request()->routeIs('customer.invitations.create') ? 'active' : '' }}">
            <i data-lucide="circle-plus" class="ico"></i>
            <span>Buat Undangan</span>
        </a>

        <a href="{{ route('customer.topup') }}" class="nav-item {{ request()->routeIs('customer.topup') ? 'active' : '' }}">
            <i data-lucide="wallet" class="ico"></i>
            <span>Top-Up Kuota</span>
        </a>

        <a href="{{ route('customer.guests.index') }}" class="nav-item {{ request()->routeIs('customer.guests.index') ? 'active' : '' }}">
            <i data-lucide="users" class="ico"></i>
            <span>Manajemen Tamu</span>
        </a>

        <div class="nav-label">Panduan</div>

        <a href="{{ route('customer.help') }}" class="nav-item {{ request()->routeIs('customer.help') ? 'active' : '' }}">
            <i data-lucide="circle-help" class="ico"></i>
            <span>Bantuan</span>
        </a>

        <a href="{{ url('/') }}#templates" class="nav-item" target="_blank" rel="noopener">
            <i data-lucide="layout-template" class="ico"></i>
            <span>Katalog Template</span>
            <i data-lucide="external-link" class="ico" style="width:13px;height:13px;margin-left:auto;opacity:.6"></i>
        </a>
    </nav>

    <div class="sidebar-foot">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item danger">
                <i data-lucide="log-out" class="ico"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
