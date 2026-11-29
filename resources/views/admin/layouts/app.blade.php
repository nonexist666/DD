<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Beranjak')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #f8fafc;
            --surface: #ffffff;
            --surface-subtle: #f1f5f9;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --text-light: #334155;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-light: rgba(37, 99, 235, 0.08);
            --border: #e2e8f0;
            --border-soft: #f1f5f9;
            --danger: #dc2626;
            --danger-bg: rgba(220, 38, 38, 0.08);
            --success: #16a34a;
            --success-bg: rgba(22, 163, 74, 0.1);

            --sans: 'Montserrat', system-ui, sans-serif;
            --ease: cubic-bezier(.22, .8, .2, 1);
            --side-w: 264px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { background: var(--bg-base); -webkit-text-size-adjust: 100%; }
        body {
            font-family: var(--sans);
            font-weight: 400;
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            background: var(--bg-base);
            overflow-x: hidden;
        }

        h1, h2, h3 { font-family: var(--sans); font-weight: 700; letter-spacing: -.02em; color: var(--text-main); }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; color: inherit; }
        input, select, textarea { font: inherit; }
        svg.ico { width: 18px; height: 18px; flex: none; fill: none; stroke: currentColor; stroke-width: 1.75; stroke-linecap: round; stroke-linejoin: round; }
        :focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

        /* Kaca dasar: sidebar, topbar, kartu, tabel */
        .glass {
            position: relative;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -2px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        /* ============ SIDEBAR ============ */
        .sidebar {
            position: fixed; top: 16px; bottom: 16px; left: 16px; width: var(--side-w);
            display: flex; flex-direction: column; z-index: 1000;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.03);
            transition: transform .6s var(--ease);
        }
        .brand { display: flex; align-items: center; gap: 12px; padding: 24px 22px 20px; border-bottom: 1px solid var(--border-soft); }
        .brand-mark {
            width: 40px; height: 40px; border-radius: 10px; display: grid; place-items: center; flex: none;
            background: var(--primary); color: #ffffff; font-family: var(--sans); font-size: 20px; font-weight: 700;
        }
        .brand-text b { display: block; font-family: var(--sans); font-size: 20px; font-weight: 700; color: var(--text-main); line-height: 1; }
        .brand-text span { display: block; margin-top: 4px; font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--text-muted); font-weight: 600; }

        .nav { display: flex; flex-direction: column; gap: 4px; padding: 16px 12px; flex: 1; }
        .nav-label { font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--text-muted); padding: 8px 12px 4px; font-weight: 600; }
        .nav-item {
            position: relative; display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; border-radius: 10px; font-size: 13.5px; font-weight: 500; color: var(--text-light);
            transition: color .3s var(--ease), background .3s var(--ease);
        }
        .nav-item:hover { color: var(--text-main); background: var(--surface-subtle); }
        .nav-item.active { color: var(--primary); background: var(--primary-light); font-weight: 600; }
        .nav-item svg.ico { color: var(--text-muted); }
        .nav-item.active svg.ico { color: var(--primary); }

        .sidebar-foot { padding: 12px; border-top: 1px solid var(--border-soft); }
        .nav-item.danger { color: var(--danger); width: 100%; background: none; border: none; cursor: pointer; text-align: left; }
        .nav-item.danger:hover { background: var(--danger-bg); color: var(--danger); }
        .nav-item.danger svg.ico { color: var(--danger); }

        /* ============ MAIN ============ */
        .main { margin-left: calc(var(--side-w) + 32px); padding: 24px 32px 64px 0; position: relative; z-index: 1; }

        .topbar {
            display: flex; justify-content: space-between; align-items: center; gap: 16px;
            padding: 16px 24px; margin-bottom: 32px; background: var(--surface); border: 1px solid var(--border); border-radius: 16px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .greet { font-size: 13px; color: var(--text-muted); }
        .greet b { color: var(--text-main); font-weight: 600; }

        .topbar-actions { display: flex; align-items: center; gap: 16px; }

        .btn-home {
            display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
            background: var(--surface-subtle); border: 1px solid var(--border);
            color: var(--text-main); font-size: 12px; font-weight: 600;
            border-radius: 8px; padding: 8px 14px; transition: background .18s var(--ease), border-color .18s var(--ease);
        }
        .btn-home:hover { background: var(--border); border-color: var(--border); }
        .btn-home svg.ico { width: 14px; height: 14px; }

        .btn-out {
            display: inline-flex; align-items: center; gap: 8px; cursor: pointer; background: var(--danger-bg);
            font-size: 11.5px; font-weight: 600; letter-spacing: .5px; text-transform: uppercase;
            color: var(--danger); border: 1px solid rgba(220, 38, 38, 0.2); border-radius: 8px; padding: 8px 16px;
            transition: background .2s var(--ease), color .2s var(--ease);
        }
        .btn-out:hover { background: var(--danger); color: #ffffff; }

        .page-head { margin-bottom: 28px; }
        .page-head h2 { font-size: clamp(28px, 3vw, 36px); color: var(--text-main); line-height: 1.1; font-weight: 700; }
        .page-head p { margin-top: 6px; color: var(--text-muted); font-size: 13.5px; max-width: 560px; }
        .rule { width: 40px; height: 2px; background: var(--primary); margin-top: 12px; border-radius: 2px; }

        /* ============ STATISTIK ============ */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 24px; }
        .stat { padding: 24px; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; transition: transform .3s var(--ease), box-shadow .3s var(--ease); }
        .stat:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
        .stat-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .stat-label { font-size: 11px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--text-muted); }
        .stat-icon { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; background: var(--surface-subtle); border: 1px solid var(--border); color: var(--primary); }
        .stat-value { font-size: 36px; font-weight: 700; color: var(--text-main); line-height: 1; }
        .stat-value small { font-size: 16px; color: var(--text-muted); font-weight: 500; margin-right: 6px; }
        .stat-bar { margin-top: 16px; height: 2px; background: var(--border); border-radius: 2px; position: relative; overflow: hidden; }
        .stat-bar::after { content: ''; position: absolute; inset: 0; background: var(--primary); width: 40%; border-radius: 2px; }

        /* ============ TABEL & PANEL ============ */
        .panel { padding: 24px 24px 12px; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; }
        .panel-head { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; }
        .panel-head h3 { font-size: 22px; color: var(--text-main); font-weight: 700; }
        .panel-head span { font-size: 12px; color: var(--text-muted); }

        .table-wrap { overflow-x: auto; margin: 0 -24px; padding: 0 24px; }
        table { width: 100%; border-collapse: collapse; min-width: 720px; }
        th { text-align: left; font-size: 10.5px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--text-muted); padding: 12px 14px; border-bottom: 1px solid var(--border); background: var(--surface-subtle); }
        th:first-child { border-top-left-radius: 8px; border-bottom-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; border-bottom-right-radius: 8px; }
        td { padding: 14px; font-size: 13px; color: var(--text-main); border-bottom: 1px solid var(--border-soft); vertical-align: middle; }
        tbody tr { transition: background .2s ease; }
        tbody tr:hover { background: var(--surface-subtle); }
        tbody tr:last-child td { border-bottom: none; }
        .cell-muted { color: var(--text-muted); font-size: 12px; }
        .cell-action { font-weight: 600; color: var(--primary); }
        .empty-row td { text-align: center; color: var(--text-muted); padding: 36px 16px; font-style: italic; }

        .tag { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; background: var(--surface-subtle); color: var(--text-light); border: 1px solid var(--border); }
        .btn-approve {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            background: #16a34a; color: #ffffff; padding: 8px 16px; font-size: 12px; font-weight: 600;
            border-radius: 8px; border: none; cursor: pointer;
            transition: background .2s ease, transform .2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .btn-approve:hover { background: #15803d; transform: translateY(-1px); }

        .pager { margin: 20px 0; display: flex; justify-content: center; }

        /* ============ MOBILE ============ */
        .mobile-bar {
            display: none; position: sticky; top: 0; z-index: 900;
            align-items: center; justify-content: space-between; gap: 12px;
            padding: 14px 18px; margin: 12px 12px 0; border-radius: 16px;
        }
        .mobile-bar .brand { padding: 0; border: none; }
        .mobile-bar .brand-mark { width: 34px; height: 34px; font-size: 18px; }
        .mobile-bar .brand-text b { font-size: 22px; }
        .menu-btn {
            width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; cursor: pointer;
            background: var(--surface-subtle); border: 1px solid var(--border); color: var(--text-main);
        }
        .scrim { display: none; position: fixed; inset: 0; z-index: 950; background: rgba(15, 23, 42, .4); backdrop-filter: blur(3px); opacity: 0; transition: opacity .5s var(--ease); }
        .scrim.on { display: block; opacity: 1; }

        @media (max-width: 1024px) {
            .sidebar { transform: translateX(calc(-100% - 32px)); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; padding: 20px 16px 80px; }
            .mobile-bar { display: flex; }
            .topbar { display: none; }
            .panel { padding: 22px 18px 10px; }
            .table-wrap { margin: 0 -18px; padding: 0 18px; }
        }

        /* ============ MASUK ============ */
        .reveal { opacity: 0; transform: translateY(18px); animation: rise 1.4s var(--ease) forwards; animation-delay: var(--d, 0s); }
        @keyframes rise { to { opacity: 1; transform: none; } }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

    @include('admin.partials.sidebar')

    @yield('content')

    <script>
        var doc = document;
        var sidebar = doc.getElementById('sidebar'), scrim = doc.getElementById('scrim'), menu = doc.getElementById('menu-btn');
        function setMenu(open) { sidebar.classList.toggle('open', open); scrim.classList.toggle('on', open); }
        if (menu) menu.addEventListener('click', function () { setMenu(!sidebar.classList.contains('open')); });
        if (scrim) scrim.addEventListener('click', function () { setMenu(false); });
    </script>
    @stack('scripts')
</body>
</html>
