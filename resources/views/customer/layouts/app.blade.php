<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Customer - Beranjak')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
    <style>
        :root {
            --bg-base: #f6f8fb;
            --surface: #ffffff;
            --surface-subtle: #f1f5f9;
            --surface-muted: #f8fafc;
            --text-main: #0f172a;
            --text-light: #334155;
            --text-muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-light: rgba(37, 99, 235, 0.08);
            --primary-border: rgba(37, 99, 235, 0.22);
            --border: #e2e8f0;
            --border-soft: #eef2f7;
            --danger: #dc2626;
            --danger-bg: rgba(220, 38, 38, 0.08);
            --success: #15803d;
            --success-bg: rgba(22, 163, 74, 0.09);
            --warning: #b45309;
            --warning-bg: rgba(245, 158, 11, 0.12);
            --sans: 'Montserrat', system-ui, -apple-system, sans-serif;
            --serif: 'Cormorant Garamond', Georgia, serif;
            --ease: cubic-bezier(.22, .8, .2, 1);
            --side-w: 264px;
            --radius: 16px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { background: var(--bg-base); -webkit-text-size-adjust: 100%; max-width: 100%; overflow-x: clip; }
        body {
            font-family: var(--sans);
            font-weight: 400;
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            background: var(--bg-base);
            overflow-x: clip;
            max-width: 100%;
        }

        h1, h2, h3, h4 { font-family: var(--sans); font-weight: 700; letter-spacing: -.02em; color: var(--text-main); line-height: 1.25; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; color: inherit; }
        input, select, textarea { font: inherit; }
        img { max-width: 100%; display: block; }
        ul { list-style: none; }

        svg.ico, [data-lucide] { width: 18px; height: 18px; flex: none; }
        svg.ico { fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        :focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

        .glass {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }

        /* ============ SIDEBAR ============ */
        .sidebar {
            position: fixed; top: 16px; bottom: 16px; left: 16px; width: var(--side-w);
            display: flex; flex-direction: column; z-index: 1000;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 12px 30px -12px rgba(15, 23, 42, .12);
            transition: transform .35s var(--ease);
            overflow: hidden;
        }
        .brand { display: flex; align-items: center; gap: 12px; padding: 22px 20px; border-bottom: 1px solid var(--border-soft); }
        .brand-mark {
            width: 40px; height: 40px; border-radius: 11px; display: grid; place-items: center; flex: none;
            background: var(--primary); color: #fff; font-size: 18px; font-weight: 700;
        }
        .brand-text b { display: block; font-size: 19px; font-weight: 700; line-height: 1.1; }
        .brand-text span { display: block; margin-top: 3px; font-size: 10px; letter-spacing: 1.4px; text-transform: uppercase; color: var(--text-muted); font-weight: 600; }

        .nav { display: flex; flex-direction: column; gap: 3px; padding: 14px 12px; flex: 1; overflow-y: auto; }
        .nav-label { font-size: 10px; letter-spacing: 1.4px; text-transform: uppercase; color: var(--text-muted); padding: 14px 12px 6px; font-weight: 600; }
        .nav-item {
            position: relative; display: flex; align-items: center; gap: 12px;
            padding: 11px 13px; border-radius: 10px; font-size: 13.5px; font-weight: 500; color: var(--text-light);
            transition: color .2s var(--ease), background .2s var(--ease);
        }
        .nav-item:hover { color: var(--text-main); background: var(--surface-subtle); }
        .nav-item.active { color: var(--primary); background: var(--primary-light); font-weight: 600; }
        .nav-item.active::before { content: ""; position: absolute; left: 0; top: 10px; bottom: 10px; width: 3px; border-radius: 0 3px 3px 0; background: var(--primary); }
        .nav-item [data-lucide], .nav-item svg.ico { color: var(--text-muted); }
        .nav-item.active [data-lucide], .nav-item.active svg.ico { color: var(--primary); }
        .nav-item .nav-badge { margin-left: auto; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; background: var(--warning-bg); color: var(--warning); }

        .sidebar-foot { padding: 12px; border-top: 1px solid var(--border-soft); }
        .nav-item.danger { color: var(--danger); width: 100%; background: none; border: none; cursor: pointer; text-align: left; }
        .nav-item.danger:hover { background: var(--danger-bg); color: var(--danger); }
        .nav-item.danger [data-lucide], .nav-item.danger svg.ico { color: var(--danger); }

        /* ============ MAIN ============ */
        .main { margin-left: calc(var(--side-w) + 32px); padding: 24px 32px 72px; max-width: 1400px; }

        .topbar {
            display: flex; justify-content: space-between; align-items: center; gap: 16px;
            padding: 14px 20px; margin-bottom: 28px;
            background: var(--surface); border: 1px solid var(--border); border-radius: 14px;
        }
        .user-chip { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .avatar { width: 38px; height: 38px; border-radius: 10px; display: grid; place-items: center; background: var(--primary-light); color: var(--primary); font-weight: 700; font-size: 14px; flex: none; }
        .greet { font-size: 12px; color: var(--text-muted); line-height: 1.35; }
        .greet b { display: block; color: var(--text-main); font-weight: 600; font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .topbar-actions { display: flex; align-items: center; gap: 10px; }

        .quota-pill { display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 9px; background: var(--primary-light); border: 1px solid var(--primary-border); color: var(--primary); font-size: 12px; font-weight: 600; white-space: nowrap; }
        .quota-pill b { font-weight: 700; }

        .page-head { margin-bottom: 24px; }
        .page-head--row { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; }
        .page-head h2 { font-size: clamp(26px, 2.6vw, 32px); line-height: 1.15; }
        .page-head p { margin-top: 6px; color: var(--text-muted); font-size: 13.5px; max-width: 640px; }
        .rule { width: 42px; height: 3px; background: var(--primary); margin-top: 12px; border-radius: 3px; }
        .page-actions { display: flex; flex-wrap: wrap; gap: 8px; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer;
            min-height: 40px; padding: 9px 16px; border-radius: 10px; border: 1px solid transparent;
            font-size: 12px; font-weight: 600; letter-spacing: .3px; text-align: center;
            background: transparent; color: var(--text-main); white-space: nowrap;
            transition: background .18s var(--ease), color .18s var(--ease), border-color .18s var(--ease), transform .18s var(--ease);
        }
        .btn:hover { transform: translateY(-1px); }
        .btn:active { transform: none; }
        .btn-tan { background: var(--primary); color: #fff; border-color: var(--primary); }
        .btn-tan:hover { background: var(--primary-hover); border-color: var(--primary-hover); }
        .btn-ghost { border-color: var(--border); color: var(--text-light); background: var(--surface); }
        .btn-ghost:hover { background: var(--surface-subtle); color: var(--text-main); }
        .btn-ok { background: var(--success-bg); border-color: rgba(22, 163, 74, .25); color: var(--success); }
        .btn-ok:hover { background: var(--success); color: #fff; }
        .btn-danger { background: var(--danger-bg); border-color: rgba(220, 38, 38, .2); color: var(--danger); }
        .btn-danger:hover { background: var(--danger); color: #fff; }
        .btn-sm { min-height: 32px; padding: 6px 10px; font-size: 11px; border-radius: 8px; }
        .btn-icon { width: 34px; height: 34px; min-height: 34px; padding: 0; border-radius: 8px; }
        .btn-icon svg.ico { width: 16px; height: 16px; }
        .btn-block { width: 100%; }
        .btn-out {
            display: inline-flex; align-items: center; gap: 8px; cursor: pointer; background: var(--danger-bg);
            font-size: 11px; font-weight: 600; letter-spacing: .4px; text-transform: uppercase;
            color: var(--danger); border: 1px solid rgba(220, 38, 38, .18); border-radius: 9px; padding: 8px 14px;
            transition: background .2s var(--ease), color .2s var(--ease);
        }
        .btn-out:hover { background: var(--danger); color: #fff; }

        /* Layout helpers */
        .stack { display: flex; flex-direction: column; gap: 24px; }
        .content-split { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 24px; align-items: start; }
        @media (max-width: 1400px) { .content-split { grid-template-columns: 1fr; } }

        /* Panels */
        .panel { padding: 22px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); }
        .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; }
        .panel-head h3 { font-size: 18px; font-weight: 700; }
        .panel-head p { font-size: 12.5px; color: var(--text-muted); margin-top: 2px; }
        .panel-head .head-icon { width: 34px; height: 34px; border-radius: 9px; display: grid; place-items: center; background: var(--primary-light); color: var(--primary); flex: none; }
        .panel-head-group { display: flex; align-items: center; gap: 11px; min-width: 0; }
        .panel-body { min-width: 0; }
        .panel-rule { height: 1px; background: var(--border-soft); margin: 14px 0 18px; }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat { padding: 18px 20px; background: var(--surface); border: 1px solid var(--border); border-radius: 14px; }
        .stat-top { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 10px; }
        .stat-label { font-size: 10.5px; font-weight: 600; letter-spacing: .9px; text-transform: uppercase; color: var(--text-muted); }
        .stat-icon { width: 32px; height: 32px; border-radius: 9px; display: grid; place-items: center; background: var(--surface-subtle); color: var(--primary); flex: none; }
        .stat-icon svg.ico { width: 16px; height: 16px; }
        .stat-value { font-size: 27px; font-weight: 700; line-height: 1.1; letter-spacing: -.02em; }
        .stat-value small { font-size: 13px; color: var(--text-muted); font-weight: 500; margin-right: 4px; }
        .stat-hint { margin-top: 4px; font-size: 11.5px; color: var(--text-muted); }

        /* Tables */
        .table-wrap { overflow-x: auto; margin: 0 -22px; padding: 0 22px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { text-align: left; font-size: 10px; font-weight: 700; letter-spacing: .9px; text-transform: uppercase; color: var(--text-muted); padding: 10px 12px; border-bottom: 1px solid var(--border); background: var(--surface-muted); white-space: nowrap; }
        table.data th:first-child { border-radius: 8px 0 0 8px; }
        table.data th:last-child { border-radius: 0 8px 8px 0; }
        table.data td { padding: 12px; font-size: 13px; color: var(--text-main); border-bottom: 1px solid var(--border-soft); vertical-align: middle; }
        table.data tbody tr:hover { background: var(--surface-muted); }
        table.data tbody tr:last-child td { border-bottom: none; }
        .cell-muted { color: var(--text-muted); font-size: 11.5px; display: block; }
        .cell-name { font-weight: 600; color: var(--text-main); }
        .cell-strong { font-weight: 600; }
        .row-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .empty-row td { text-align: center; color: var(--text-muted); padding: 34px 16px; font-size: 13px; }

        /* Badges & tags */
        .tag { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 600; background: var(--surface-subtle); color: var(--text-light); border: 1px solid var(--border); text-transform: capitalize; white-space: nowrap; }
        .tag--primary { background: var(--primary-light); color: var(--primary); border-color: var(--primary-border); }
        .tag--success { background: var(--success-bg); color: var(--success); border-color: rgba(22, 163, 74, .25); }
        .tag--warning { background: var(--warning-bg); color: var(--warning); border-color: rgba(245, 158, 11, .3); }
        .tag--danger { background: var(--danger-bg); color: var(--danger); border-color: rgba(220, 38, 38, .2); }
        .slug-link { display: inline-flex; align-items: center; gap: 4px; color: var(--primary); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 11.5px; }
        .slug-link:hover { text-decoration: underline; }

        /* Forms */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 16px; min-width: 0; }
        .field:last-child { margin-bottom: 0; }
        .field--full { grid-column: 1 / -1; }
        .field label { font-size: 11px; font-weight: 600; letter-spacing: .8px; text-transform: uppercase; color: var(--text-muted); }
        .field input, .field select, .field textarea {
            width: 100%; min-width: 0; padding: 11px 13px; border-radius: 9px; font-size: 13.5px;
            background: var(--surface); border: 1px solid var(--border); color: var(--text-main);
            transition: border-color .18s var(--ease), box-shadow .18s var(--ease);
        }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-light); }
        .field input[type="file"] { padding: 9px 12px; background: var(--surface-muted); }
        .field-hint { font-size: 11.5px; color: var(--text-muted); }
        .field-error { font-size: 11.5px; color: var(--danger); }

        /* Alerts */
        .alert { display: flex; gap: 10px; align-items: flex-start; padding: 13px 15px; border-radius: 10px; font-size: 13px; margin-bottom: 18px; border: 1px solid transparent; }
        .alert svg.ico { width: 17px; height: 17px; margin-top: 1px; }
        .alert b { font-weight: 600; }
        .alert ul { list-style: disc; margin: 6px 0 0 16px; }
        .alert--ok { background: var(--success-bg); border-color: rgba(22, 163, 74, .25); color: var(--success); }
        .alert--err { background: var(--danger-bg); border-color: rgba(220, 38, 38, .22); color: #991b1b; }
        .alert--info { background: var(--primary-light); border-color: var(--primary-border); color: var(--primary); }
        .alert--warn { background: var(--warning-bg); border-color: rgba(245, 158, 11, .3); color: var(--warning); }

        /* Empty state */
        .empty { text-align: center; padding: 44px 20px; }
        .empty .empty-icon { width: 52px; height: 52px; border-radius: 14px; margin: 0 auto 14px; display: grid; place-items: center; background: var(--surface-subtle); color: var(--text-muted); }
        .empty .empty-icon svg.ico { width: 24px; height: 24px; }
        .empty h4 { font-size: 16px; margin-bottom: 5px; }
        .empty p { font-size: 13px; color: var(--text-muted); max-width: 360px; margin: 0 auto 16px; }

        /* ============ UNDANGAN ============ */
        .inv-carousel { display: none; }
        .inv-car-track { display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; -webkit-overflow-scrolling: touch; padding: 2px 2px 10px; }
        .inv-car-track::-webkit-scrollbar { display: none; }
        .inv-car-track { scrollbar-width: none; }
        .inv-car-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
        .inv-car-nav { display: flex; gap: 6px; }
        .inv-car-btn { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); cursor: pointer; color: var(--text-light); }
        .inv-car-btn:hover:not(:disabled) { color: var(--primary); border-color: var(--primary); }
        .inv-car-btn:disabled { opacity: .35; cursor: not-allowed; }
        .inv-card { flex: 0 0 auto; width: 272px; scroll-snap-align: start; padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--surface); display: flex; flex-direction: column; gap: 9px; }
        .inv-card .inv-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
        .inv-card .inv-name { font-weight: 600; font-size: 14px; overflow-wrap: anywhere; }
        .inv-card .inv-meta { display: flex; flex-direction: column; gap: 3px; }
        .inv-card .inv-actions { display: flex; flex-wrap: wrap; gap: 6px; margin-top: auto; padding-top: 8px; border-top: 1px solid var(--border-soft); }

        /* ============ PAKET / PLAN ============ */
        .plan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; }
        .plan { position: relative; }
        .plan input { position: absolute; opacity: 0; pointer-events: none; }
        .plan label {
            display: flex; flex-direction: column; gap: 6px; height: 100%; padding: 18px; cursor: pointer;
            border: 1px solid var(--border); border-radius: 12px; background: var(--surface);
            transition: border-color .18s var(--ease), background .18s var(--ease), box-shadow .18s var(--ease);
        }
        .plan label:hover { border-color: var(--primary-border); }
        .plan input:checked + label { border-color: var(--primary); background: var(--primary-light); box-shadow: 0 0 0 3px var(--primary-light); }
        .plan input:focus-visible + label { outline: 2px solid var(--primary); outline-offset: 2px; }
        .plan-name { font-size: 11px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; color: var(--text-muted); }
        .plan-quota { font-size: 26px; font-weight: 700; line-height: 1.1; }
        .plan-quota small { font-size: 12px; font-weight: 500; color: var(--text-muted); }
        .plan-price { font-size: 14px; font-weight: 600; color: var(--primary); }
        .plan-desc { font-size: 11.5px; color: var(--text-muted); line-height: 1.5; }

        /* Info list & steps */
        .info-list { display: flex; flex-direction: column; gap: 12px; }
        .info-item { display: flex; gap: 11px; align-items: flex-start; }
        .info-item .info-icon { width: 30px; height: 30px; border-radius: 8px; display: grid; place-items: center; background: var(--surface-subtle); color: var(--primary); flex: none; }
        .info-item .info-icon svg.ico { width: 15px; height: 15px; }
        .info-item b { display: block; font-size: 12.5px; font-weight: 600; }
        .info-item span { display: block; font-size: 11.5px; color: var(--text-muted); line-height: 1.5; }
        .steps { counter-reset: step; display: flex; flex-direction: column; gap: 14px; }
        .step { display: flex; gap: 12px; align-items: flex-start; }
        .step::before {
            counter-increment: step; content: counter(step);
            width: 24px; height: 24px; border-radius: 50%; display: grid; place-items: center; flex: none;
            background: var(--primary-light); color: var(--primary); font-size: 11px; font-weight: 700;
        }
        .step b { display: block; font-size: 12.5px; }
        .step span { display: block; font-size: 11.5px; color: var(--text-muted); line-height: 1.5; }

        /* Checkout box */
        .checkout-box { padding: 16px; border-radius: 12px; border: 1px solid var(--primary-border); background: var(--primary-light); }
        .checkout-box h4 { font-size: 14px; margin-bottom: 8px; display: flex; align-items: center; gap: 8px; color: var(--primary); }
        .checkout-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 14px; margin: 10px 0 12px; }
        .checkout-meta span { display: block; font-size: 10px; text-transform: uppercase; letter-spacing: .6px; color: var(--text-muted); }
        .checkout-meta b { font-size: 12.5px; overflow-wrap: anywhere; }
        .checkout-note { font-size: 12px; color: var(--text-light); line-height: 1.55; }

        /* Guest management */
        .guest-section + .guest-section { margin-top: 24px; }
        .guest-add { margin-top: 18px; padding-top: 18px; border-top: 1px dashed var(--border); }
        .guest-form-grid { display: grid; grid-template-columns: 2fr 1.4fr auto; gap: 10px; align-items: end; }
        .guest-form-grid .field { margin-bottom: 0; }
        .guest-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
        .guest-import { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; margin-top: 12px; padding-top: 14px; border-top: 1px dashed var(--border); }
        .guest-import input[type="file"] { font-size: 12px; max-width: 260px; }

        /* Help page */
        .faq { border: 1px solid var(--border); border-radius: 10px; padding: 0 15px; background: var(--surface); }
        .faq + .faq { margin-top: 12px; }
        .faq summary { cursor: pointer; list-style: none; padding: 14px 0; font-size: 13px; font-weight: 600; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .faq summary::-webkit-details-marker { display: none; }
        .faq summary svg.ico { width: 16px; height: 16px; color: var(--text-muted); transition: transform .2s var(--ease); }
        .faq[open] summary svg.ico { transform: rotate(180deg); }
        .faq .faq-body { padding: 0 0 15px; font-size: 12.5px; color: var(--text-muted); line-height: 1.65; }
        .contact-card { text-align: center; padding: 26px 20px; }
        .contact-card .contact-icon { width: 56px; height: 56px; border-radius: 16px; margin: 0 auto 14px; display: grid; place-items: center; background: var(--success-bg); color: var(--success); }
        .contact-card .contact-icon svg.ico { width: 26px; height: 26px; }
        .contact-card h4 { font-size: 16px; margin-bottom: 4px; }
        .contact-card p { font-size: 12.5px; color: var(--text-muted); margin-bottom: 16px; }
        .muted-small { font-size: 11.5px; color: var(--text-muted); }

        /* Gallery (edit page) */
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 12px; }
        .gallery-item { position: relative; border-radius: 10px; overflow: hidden; border: 1px solid var(--border); }
        .gallery-item img { width: 100%; height: 120px; object-fit: cover; }
        .gallery-delete { position: absolute; top: 6px; right: 6px; background: rgba(220, 38, 38, .92); color: #fff; border: none; border-radius: 6px; padding: 4px 8px; font-size: 10px; cursor: pointer; }
        .sub { font-size: 12.5px; color: var(--text-muted); margin-top: 3px; }

        /* ============ MOBILE ============ */
        .mobile-bar {
            display: none; position: sticky; top: 0; z-index: 900;
            align-items: center; justify-content: space-between; gap: 12px;
            padding: 12px 14px; margin: 10px 10px 0; border-radius: 14px;
            background: var(--surface); border: 1px solid var(--border);
        }
        .mobile-bar .brand { padding: 0; border: none; }
        .mobile-bar .brand-text b { font-size: 17px; }
        .mobile-bar .brand-text span { display: none; }
        .mobile-bar-actions { display: flex; align-items: center; gap: 8px; }
        .menu-btn { width: 40px; height: 40px; border-radius: 10px; display: grid; place-items: center; cursor: pointer; background: var(--surface-subtle); border: 1px solid var(--border); color: var(--text-main); }
        .scrim { display: none; position: fixed; inset: 0; z-index: 950; background: rgba(15, 23, 42, .45); backdrop-filter: blur(2px); opacity: 0; transition: opacity .3s var(--ease); }
        .scrim.on { display: block; opacity: 1; }
        .desktop-only { display: block; }
        .mobile-only { display: none; }

        @media (max-width: 1100px) {
            .sidebar { top: 10px; bottom: 10px; left: calc(-100% - 40px); visibility: hidden; pointer-events: none; transform: none; }
            .sidebar.open { left: 10px; visibility: visible; pointer-events: auto; transform: none; }
            .main { margin-left: 0; padding: 0 16px 80px; max-width: none; }
            .mobile-bar { display: flex; }
            .topbar { display: none; }
            .desktop-only { display: none; }
            .mobile-only { display: block; }
            .inv-carousel { display: block; }
            .panel { padding: 18px; }
            .table-wrap { margin: 0 -18px; padding: 0 18px; overflow-x: auto; }
            .page-head { margin-top: 20px; }
            .content-split { grid-template-columns: 1fr; }
            table.data { min-width: 0; }
            table.data th { white-space: normal; font-size: 9px; padding: 8px 6px; }
            table.data td { padding: 8px; font-size: 12px; white-space: normal; }
            .row-actions { flex-wrap: wrap; gap: 4px; }
            .btn-icon { width: 30px; height: 30px; min-width: 30px; padding: 0; }
            .btn-icon svg.ico { width: 14px; height: 14px; }
            .tag { font-size: 10px; padding: 2px 7px; }
            .cell-muted { font-size: 11px; }
            .cell-name { font-size: 12px; }
            .slug-link { font-size: 10.5px; overflow-wrap: anywhere; word-break: break-word; }
            .quota-pill { max-width: 42vw; overflow: hidden; text-overflow: ellipsis; white-space: normal; }
            .btn { white-space: normal; }
            .stack, .panel-body, .panel, .content-split > *, .info-item > div { min-width: 0; max-width: 100%; }
            .cell-name { overflow-wrap: anywhere; word-break: break-word; }
            .info-item b, .info-item span, .greet b { overflow-wrap: anywhere; word-break: break-word; }
        }

        @media (max-width: 720px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .stat { padding: 14px; }
            .stat-value { font-size: 21px; }
            .stat-icon { width: 28px; height: 28px; }
            .form-grid { grid-template-columns: 1fr; }
            .guest-form-grid { grid-template-columns: 1fr; }
            .plan-grid { grid-template-columns: 1fr; }
            .page-head--row { align-items: flex-start; flex-direction: column; }
            .page-actions { width: 100%; }
            .page-actions .btn { flex: 1; }
            .checkout-meta { grid-template-columns: 1fr; }
            .inv-card { width: 250px; }
            .modal-actions { flex-direction: column; }
        }

        /* Reveal animation */
        .reveal { opacity: 0; transform: translateY(14px); animation: rise .7s var(--ease) forwards; animation-delay: var(--d, 0s); }
        @keyframes rise { to { opacity: 1; transform: none; } }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; scroll-behavior: auto !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

    @php
        $navUser = auth()->user();
        $initial = $navUser ? mb_strtoupper(mb_substr(trim($navUser->name), 0, 1)) : 'C';
    @endphp

    @include('customer.partials.sidebar')

    <main class="main">
        @php
            $isEditPage = request()->routeIs('customer.invitations.edit');
        @endphp
        @if (! $isEditPage)
            <header class="topbar reveal" style="--d:.05s">
                <div class="user-chip">
                    <span class="avatar">{{ $initial }}</span>
                    <div class="greet">
                        <b>{{ $navUser->name ?? 'Customer' }}</b>
                        Panel Customer
                    </div>
                </div>
                <div class="topbar-actions">
                    <a href="/" class="btn btn-out" style="margin-left: auto;">
                        <i data-lucide="layout-dashboard" class="ico"></i> Beranda
                    </a>
                    <span class="quota-pill">
                        <i data-lucide="wallet" class="ico"></i>
                        Sisa Kuota <b>{{ $navUser->kuota ?? 0 }}</b>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="margin-left: 12px;">
                        @csrf
                        <button type="submit" class="btn-out">
                            <i data-lucide="log-out" class="ico"></i>
                        </button>
                    </form>
                </div>
            </header>
        @endif

        @yield('content')
    </main>

    <script>
        (function () {
            function renderIcons() {
                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                    window.lucide.createIcons();
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', renderIcons);
            } else {
                renderIcons();
            }
            window.addEventListener('load', renderIcons);

            var doc = document;
            var sidebar = doc.getElementById('sidebar');
            var scrim = doc.getElementById('scrim');
            var menu = doc.getElementById('menu-btn');

            function setMenu(open) {
                if (!sidebar || !scrim) return;
                sidebar.classList.toggle('open', open);
                scrim.classList.toggle('on', open);
                if (menu) menu.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            if (menu) {
                menu.addEventListener('click', function () {
                    setMenu(!sidebar.classList.contains('open'));
                });
            }
            if (scrim) scrim.addEventListener('click', function () { setMenu(false); });

            /* Carousel undangan (mobile) */
            var root = doc.getElementById('inv-carousel');
            if (!root) return;
            var track = root.querySelector('.inv-car-track');
            var prev = root.querySelector('[data-dir="-1"]');
            var next = root.querySelector('[data-dir="1"]');

            function step(dir) {
                if (!track) return;
                var card = track.querySelector('.inv-card');
                var gap = 12;
                var width = card ? card.offsetWidth + gap : 260;
                track.scrollBy({ left: dir * width, behavior: 'smooth' });
            }
            function syncButtons() {
                if (!track) return;
                var max = track.scrollWidth - track.clientWidth - 2;
                if (prev) prev.disabled = track.scrollLeft <= 2;
                if (next) next.disabled = track.scrollLeft >= max;
            }
            if (prev) prev.addEventListener('click', function () { step(-1); });
            if (next) next.addEventListener('click', function () { step(1); });
            if (track) {
                track.addEventListener('scroll', syncButtons, { passive: true });
                window.addEventListener('resize', syncButtons);
                syncButtons();
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
