    <!-- Bar mobile -->
    <div class="mobile-bar glass" id="mobile-bar">
        <div class="brand">
            {{-- <div class="brand-mark">B</div> --}}
            <div class="brand-text"><b>Admin</b></div>
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-out">Keluar</button>
            </form>
            <button class="menu-btn" id="menu-btn" aria-label="Buka menu">
                <svg class="ico" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            </button>
        </div>
    </div>
    <div class="scrim" id="scrim"></div>

    <!-- Sidebar -->
    <aside class="sidebar glass" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            {{-- <div class="brand-mark">B</div> --}}
            <div class="brand-text"><b>Beranjak.</b><span>Panel Admin</span></div>
        </a>
        <nav class="nav">
            <div class="nav-label">Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24"><circle cx="9" cy="8.5" r="3.5"/><path d="M2.5 20c.8-3.3 3.3-5 6.5-5s5.7 1.7 6.5 5"/><path d="M16 5.5a3 3 0 0 1 0 6M18.5 15c1.4.6 2.3 2 2.5 4"/></svg>
                Pengguna dan Kuota
            </a>
            <a href="{{ route('admin.templates.index') }}" class="nav-item {{ request()->routeIs('admin.templates.*') ? 'active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24"><rect x="3.5" y="4.5" width="17" height="15" rx="2"/><path d="M3.5 9.5h17M9.5 9.5v10"/></svg>
                Katalog Template
            </a>
            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 3v2.5M12 18.5V21M3 12h2.5M18.5 12H21M5.6 5.6l1.8 1.8M16.6 16.6l1.8 1.8M5.6 18.4l1.8-1.8M16.6 7.4l1.8-1.8"/></svg>
                Pengaturan Sistem
            </a>
            <a href="{{ route('admin.logs.index') }}" class="nav-item {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24"><path d="M6 3.5h9l3 3V20.5H6z"/><path d="M9 11h6M9 14.5h6M9 17.5h4"/></svg>
                Log Aktivitas
            </a>
        </nav>
        <div class="sidebar-foot">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-item danger">
                    <svg class="ico" viewBox="0 0 24 24"><path d="M14 4.5h4.5a1.5 1.5 0 0 1 1.5 1.5v12a1.5 1.5 0 0 1-1.5 1.5H14"/><path d="M10 8l-4 4 4 4M6 12h9"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>
