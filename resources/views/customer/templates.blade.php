@extends('customer.layouts.app')

@section('title', 'Katalog Template - Beranjak')

@push('styles')
<style>
    /* ============================================================
       KATALOG TEMPLATE — halaman khusus area customer
       ============================================================ */
    .cat-page {
        --gold: #c8a15a;
        --gold-soft: #e7cd97;
        --gold-pale: #f8f0de;
        --cat-ink: #101c30;
        display: flex;
        flex-direction: column;
        gap: 28px;
    }

    /* ---------- HERO ---------- */
    .cat-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: clamp(26px, 3.6vw, 54px);
        border-radius: 24px;
        color: #f8f4ea;
        background: radial-gradient(120% 150% at 84% 0%, #26466f 0%, #152a4a 46%, #0b1728 100%);
        box-shadow: 0 34px 70px -38px rgba(11, 23, 40, .85);
    }
    .cat-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, .07) 1px, transparent 1px);
        background-size: 24px 24px;
        opacity: .55;
        pointer-events: none;
    }
    .cat-hero::after {
        content: "";
        position: absolute;
        top: -210px;
        right: -150px;
        width: 540px;
        height: 540px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 161, 90, .24), transparent 66%);
        pointer-events: none;
    }
    .cat-canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        pointer-events: none;
    }
    .cat-orn {
        position: absolute;
        width: 232px;
        height: auto;
        color: rgba(231, 205, 151, .42);
        z-index: 0;
        pointer-events: none;
    }
    .cat-orn--left { left: -28px; bottom: -78px; }
    .cat-orn--right { right: -30px; top: -64px; transform: scaleX(-1) rotate(6deg); opacity: .55; }
    .cat-hero-inner {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr);
        gap: clamp(20px, 3vw, 48px);
        align-items: center;
    }
    .cat-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border: 1px solid rgba(231, 205, 151, .42);
        border-radius: 999px;
        background: rgba(200, 161, 90, .1);
        color: var(--gold-soft);
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .cat-eyebrow svg { width: 14px; height: 14px; }
    .cat-title {
        margin: 18px 0 14px;
        font-family: var(--serif);
        font-size: clamp(36px, 4.6vw, 60px);
        font-weight: 600;
        line-height: 1.02;
        letter-spacing: -.02em;
        color: #fbf7ee;
    }
    .cat-title em {
        font-style: italic;
        background: linear-gradient(100deg, #f7e9c9, #d8b26c 55%, #f0d9a8);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    .cat-lead {
        max-width: 48ch;
        font-size: 13.5px;
        line-height: 1.75;
        color: rgba(246, 242, 233, .72);
    }
    .cat-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 26px;
    }
    .cat-btn-gold,
    .cat-btn-line {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 46px;
        padding: 0 22px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: .4px;
        border: 1px solid transparent;
        cursor: pointer;
        transition: transform .2s var(--ease), box-shadow .2s var(--ease), background .2s var(--ease);
    }
    .cat-btn-gold {
        background: linear-gradient(135deg, #f0d9a8, #c8a15a 60%, #b78f47);
        color: #241a08;
        box-shadow: 0 14px 30px -14px rgba(200, 161, 90, .9);
    }
    .cat-btn-gold:hover { transform: translateY(-2px); box-shadow: 0 18px 34px -14px rgba(200, 161, 90, 1); }
    .cat-btn-line {
        border-color: rgba(255, 255, 255, .26);
        background: rgba(255, 255, 255, .04);
        color: #f3eee2;
    }
    .cat-btn-line:hover { background: rgba(255, 255, 255, .1); transform: translateY(-2px); }
    .cat-btn-gold svg, .cat-btn-line svg { width: 16px; height: 16px; }

    .cat-hero-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }
    .cat-hero-stats b {
        display: block;
        font-family: var(--serif);
        font-size: 27px;
        font-weight: 600;
        line-height: 1;
        color: var(--gold-soft);
    }
    .cat-hero-stats span {
        display: block;
        margin-top: 5px;
        font-size: 9.5px;
        font-weight: 600;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: rgba(246, 242, 233, .52);
    }

    /* Kartu undangan dekoratif di hero */
    .cat-showcase {
        position: relative;
        display: grid;
        place-items: center;
        height: 430px;
    }
    .show-card {
        position: absolute;
        width: min(238px, 74%);
        aspect-ratio: 3 / 4.15;
        border-radius: 150px 150px 18px 18px;
    }
    .show-card--back {
        transform: translate(-38px, -20px) rotate(-9deg);
        background: rgba(255, 255, 255, .07);
        border: 1px solid rgba(231, 205, 151, .22);
    }
    .show-card--mid {
        transform: translate(30px, -6px) rotate(7deg);
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(231, 205, 151, .28);
    }
    .show-card--main {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 28px 22px;
        text-align: center;
        background: linear-gradient(180deg, #fdf9f1, #f2e6d0);
        border: 1px solid rgba(200, 161, 90, .75);
        box-shadow: 0 34px 64px -22px rgba(0, 0, 0, .58);
        animation: catFloat 7s ease-in-out infinite;
    }
    .show-card--main::before {
        content: "";
        position: absolute;
        inset: 9px;
        border: 1px solid rgba(200, 161, 90, .5);
        border-radius: 140px 140px 12px 12px;
        pointer-events: none;
    }
    .show-flower { width: 54px; height: 54px; color: var(--gold); opacity: .85; margin-bottom: 4px; }
    .show-kicker {
        font-size: 8px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #8a6a33;
    }
    .show-mono {
        font-family: var(--serif);
        font-size: 48px;
        font-weight: 600;
        line-height: 1;
        color: #2a2118;
    }
    .show-mono i { font-style: italic; font-size: 30px; color: #b0894f; }
    .show-names {
        font-size: 9.5px;
        letter-spacing: 2.2px;
        text-transform: uppercase;
        color: #6b5a42;
    }
    .show-rule { display: flex; align-items: center; gap: 7px; width: 72%; margin: 2px 0; }
    .show-rule::before, .show-rule::after { content: ""; flex: 1; height: 1px; background: rgba(176, 137, 79, .5); }
    .show-rule i { width: 5px; height: 5px; background: #b0894f; transform: rotate(45deg); }
    .show-date { font-size: 9px; letter-spacing: 2.6px; color: #7a6747; }
    .show-place {
        font-size: 7.5px;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        color: #9a8663;
    }
    @keyframes catFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* ---------- TOOLBAR & FILTER ---------- */
    .cat-section { display: flex; flex-direction: column; gap: 18px; }
    .cat-toolbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }
    .cat-toolbar h2 {
        font-family: var(--serif);
        font-size: clamp(26px, 2.4vw, 34px);
        font-weight: 600;
        letter-spacing: -.01em;
        line-height: 1.1;
    }
    .cat-toolbar p { margin-top: 5px; font-size: 12.5px; color: var(--text-muted); }
    .cat-tools { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .cat-count { font-size: 11px; color: var(--text-muted); white-space: nowrap; }
    .cat-search {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 42px;
        padding: 0 14px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        color: var(--text-muted);
        transition: border-color .2s var(--ease), box-shadow .2s var(--ease);
    }
    .cat-search:focus-within { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(200, 161, 90, .16); }
    .cat-search svg { width: 16px; height: 16px; }
    .cat-search input {
        width: 186px;
        border: 0;
        outline: 0;
        background: transparent;
        font-size: 12.5px;
        color: var(--text-main);
    }
    .cat-search input::placeholder { color: var(--text-muted); }

    .cat-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .cat-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 36px;
        padding: 0 14px;
        border: 1px solid var(--border);
        border-radius: 999px;
        background: var(--surface);
        color: var(--text-light);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: border-color .2s var(--ease), color .2s var(--ease), background .2s var(--ease), box-shadow .2s var(--ease);
    }
    .cat-chip span {
        padding: 1px 7px;
        border-radius: 999px;
        background: var(--surface-subtle);
        color: var(--text-muted);
        font-size: 10px;
        font-weight: 700;
    }
    .cat-chip:hover { border-color: #dcc39a; color: var(--cat-ink); }
    .cat-chip.is-active {
        background: linear-gradient(135deg, #f4e5c7, #dfc08a);
        border-color: #d3b477;
        color: #3a2c12;
        box-shadow: 0 8px 18px -12px rgba(200, 161, 90, .95);
    }
    .cat-chip.is-active span { background: rgba(58, 44, 18, .13); color: #3a2c12; }

    /* ---------- GRID TEMPLATE ---------- */
    .tpl-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(278px, 1fr));
        gap: 22px;
    }
    .tpl-card {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        animation: catCardIn .7s var(--ease) backwards;
        animation-delay: var(--d, 0s);
        transition: transform .35s var(--ease), box-shadow .35s var(--ease), border-color .35s var(--ease);
    }
    @keyframes catCardIn {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .tpl-card:hover {
        transform: translateY(-6px);
        border-color: #dcc39a;
        box-shadow: 0 26px 48px -28px rgba(16, 28, 48, .4);
    }
    .tpl-card[hidden] { display: none; }

    .tpl-thumb {
        position: relative;
        display: grid;
        place-items: center;
        aspect-ratio: 4 / 4.45;
        padding: 22px;
        overflow: hidden;
        background: var(--tpl-bg);
    }
    .tpl-thumb::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, .55) 1px, transparent 1px);
        background-size: 18px 18px;
        opacity: .22;
        pointer-events: none;
    }
    .tpl-branch {
        position: absolute;
        width: 112px;
        height: 112px;
        color: var(--tpl-accent);
        opacity: .34;
        pointer-events: none;
    }
    .tpl-branch--tl { top: -14px; right: -12px; transform: rotate(10deg); }
    .tpl-branch--br { bottom: -18px; left: -14px; transform: rotate(190deg); opacity: .26; }
    .tpl-photo { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .tpl-arch {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: 68%;
        aspect-ratio: 3 / 4.1;
        padding: 20px 14px;
        text-align: center;
        background: var(--tpl-paper);
        border: 1px solid rgba(0, 0, 0, .12);
        border-radius: 150px 150px 14px 14px;
        box-shadow: 0 20px 36px -20px rgba(16, 28, 48, .45);
    }
    .tpl-arch::before {
        content: "";
        position: absolute;
        inset: 7px;
        border: 1px solid var(--tpl-accent);
        border-radius: 140px 140px 9px 9px;
        opacity: .3;
        pointer-events: none;
    }
    .tpl-flower { width: 34px; height: 34px; color: var(--tpl-accent); margin-bottom: 2px; }
    .tpl-kicker {
        font-size: 6.5px;
        font-weight: 700;
        letter-spacing: 2.2px;
        text-transform: uppercase;
        color: var(--tpl-accent);
    }
    .tpl-mono {
        font-family: var(--serif);
        font-size: 30px;
        font-weight: 600;
        line-height: 1;
        color: var(--tpl-ink);
    }
    .tpl-mono i { font-style: italic; font-size: 21px; color: var(--tpl-accent); }
    .tpl-hairline { width: 34%; height: 1px; margin: 4px 0; background: var(--tpl-accent); opacity: .45; }
    .tpl-date { font-size: 6.5px; letter-spacing: 2px; color: var(--tpl-accent); }

    .tpl-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 2;
        padding: 5px 10px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, .6);
        background: rgba(255, 255, 255, .84);
        color: #3a2c12;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
    }
    .tpl-preview {
        position: absolute;
        left: 50%;
        bottom: 16px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border: 1px solid rgba(255, 255, 255, .55);
        border-radius: 999px;
        background: rgba(16, 28, 48, .74);
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        opacity: 0;
        transform: translate(-50%, 10px);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
        transition: opacity .25s var(--ease), transform .25s var(--ease), background .2s var(--ease);
    }
    .tpl-preview svg { width: 14px; height: 14px; }
    .tpl-card:hover .tpl-preview,
    .tpl-card:focus-within .tpl-preview { opacity: 1; transform: translate(-50%, 0); }
    .tpl-preview:hover { background: rgba(16, 28, 48, .92); }

    .tpl-body { display: flex; flex-direction: column; flex: 1; gap: 8px; padding: 18px 20px 20px; }
    .tpl-head { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; }
    .tpl-head h3 {
        font-family: var(--serif);
        font-size: 21px;
        font-weight: 600;
        letter-spacing: -.01em;
        line-height: 1.2;
    }
    .tpl-used { font-size: 10px; color: var(--text-muted); white-space: nowrap; }
    .tpl-desc {
        display: -webkit-box;
        min-height: 38px;
        overflow: hidden;
        font-size: 12px;
        line-height: 1.6;
        color: var(--text-muted);
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    .tpl-tags { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 2px; }
    .tpl-tags span {
        padding: 3px 8px;
        border: 1px solid var(--border-soft);
        border-radius: 999px;
        background: var(--surface-subtle);
        color: var(--text-light);
        font-size: 9.5px;
        font-weight: 600;
        letter-spacing: .4px;
    }
    .tpl-actions { display: flex; gap: 8px; margin-top: auto; padding-top: 12px; }
    .tpl-actions .btn { flex: 1; }
    .tpl-actions .btn-ghost { flex: 0 0 auto; }

    .cat-page .btn-gold,
    .tpl-modal .btn-gold {
        background: linear-gradient(135deg, #efd9a9, #c8a15a 62%, #b78f47);
        border-color: #c8a15a;
        color: #2a1e08;
    }
    .cat-page .btn-gold:hover,
    .tpl-modal .btn-gold:hover {
        filter: brightness(1.05);
        box-shadow: 0 12px 24px -14px rgba(200, 161, 90, .95);
    }

    /* ---------- EMPTY ---------- */
    .cat-empty {
        padding: 46px 20px;
        text-align: center;
        border: 1px dashed var(--border);
        border-radius: 16px;
        background: var(--surface-muted);
    }
    .cat-empty .cat-empty-icon {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        margin: 0 auto 12px;
        border-radius: 14px;
        background: var(--gold-pale);
        color: #a97f3f;
    }
    .cat-empty .cat-empty-icon svg { width: 24px; height: 24px; }
    .cat-empty h4 { font-family: var(--serif); font-size: 20px; }
    .cat-empty p { margin-top: 4px; font-size: 12.5px; color: var(--text-muted); }
    .cat-empty[hidden] { display: none; }

    /* ---------- CTA BAWAH ---------- */
    .cat-cta {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        flex-wrap: wrap;
        overflow: hidden;
        padding: 28px 30px;
        border: 1px solid #e6d3ae;
        border-radius: 18px;
        background: linear-gradient(120deg, #fcf8ef, #f4e7ce);
    }
    .cat-cta h3 { font-family: var(--serif); font-size: 24px; font-weight: 600; }
    .cat-cta p { max-width: 54ch; margin-top: 4px; font-size: 12.5px; color: #6b5a3d; }
    .cat-cta .cat-cta-orn {
        position: absolute;
        right: 10px;
        bottom: -38px;
        width: 160px;
        color: rgba(176, 137, 79, .22);
        pointer-events: none;
    }
    .cat-cta .btn { position: relative; z-index: 1; }

    /* ---------- MODAL DETAIL ---------- */
    .tpl-modal {
        width: min(880px, calc(100% - 28px));
        max-width: 880px;
        max-height: calc(100vh - 32px);
        margin: auto;
        padding: 0;
        overflow-x: hidden;
        overflow-y: auto;
        border: 0;
        border-radius: 20px;
        background: var(--surface);
        color: var(--text-main);
        box-shadow: 0 50px 100px -30px rgba(8, 15, 28, .6);
    }
    .tpl-modal::backdrop {
        background: rgba(8, 15, 28, .62);
        -webkit-backdrop-filter: blur(5px);
        backdrop-filter: blur(5px);
    }
    .tpl-modal-inner { position: relative; display: grid; grid-template-columns: 340px minmax(0, 1fr); }
    .tpl-modal-preview {
        position: relative;
        display: grid;
        place-items: center;
        padding: 28px;
        overflow: hidden;
        background: radial-gradient(120% 120% at 30% 10%, #1e3557, #0c1728 70%);
    }
    .tpl-modal-preview::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, .08) 1px, transparent 1px);
        background-size: 22px 22px;
        opacity: .6;
    }
    .tpl-modal-preview .tpl-thumb {
        position: relative;
        z-index: 1;
        width: 100%;
        aspect-ratio: 3 / 4.2;
        border-radius: 14px;
    }
    .tpl-modal-preview .tpl-preview,
    .tpl-modal-preview .tpl-badge { display: none; }
    .tpl-modal-body { display: flex; flex-direction: column; gap: 9px; padding: 34px 32px; }
    .tpl-modal-cat {
        align-self: flex-start;
        padding: 4px 10px;
        border: 1px solid #e6d3ae;
        border-radius: 999px;
        background: #f8f0de;
        color: #8a6a33;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }
    .tpl-modal-body h3 { font-family: var(--serif); font-size: 30px; font-weight: 600; line-height: 1.15; }
    .tpl-modal-used { font-size: 11px; color: var(--text-muted); }
    .tpl-modal-body > p { font-size: 13px; line-height: 1.7; color: var(--text-muted); }
    .tpl-modal-list { display: flex; flex-direction: column; gap: 9px; margin: 8px 0 6px; }
    .tpl-modal-list li { display: flex; align-items: flex-start; gap: 9px; font-size: 12.5px; color: var(--text-light); }
    .tpl-modal-list svg { width: 16px; height: 16px; margin-top: 2px; color: #a97f3f; flex: none; }
    .tpl-modal-body .btn { margin-top: 6px; }
    .tpl-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 4;
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: 9px;
        background: rgba(12, 23, 40, .55);
        color: #fff;
        cursor: pointer;
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
        transition: background .2s var(--ease);
    }
    .tpl-modal-close:hover { background: rgba(12, 23, 40, .85); }
    .tpl-modal-close:focus-visible { outline: 2px solid var(--gold-soft); outline-offset: 2px; }
    .tpl-modal-close svg { width: 16px; height: 16px; }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width: 1080px) {
        .cat-orn { width: 190px; opacity: .35; }
    }
    @media (max-width: 900px) {
        .cat-hero-inner { grid-template-columns: 1fr; }
        .cat-showcase { display: none; }
        .cat-title { font-size: clamp(34px, 8vw, 46px); }
    }
    @media (max-width: 720px) {
        .cat-hero { border-radius: 18px; padding: 24px 20px; }
        .cat-hero-stats { gap: 20px; }
        .cat-hero-stats b { font-size: 23px; }
        .cat-hero-actions { width: 100%; }
        .cat-hero-actions > * { flex: 1; }
        .cat-tools { width: 100%; }
        .cat-search { flex: 1; }
        .cat-search input { width: 100%; }
        .tpl-grid { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; }
        .tpl-actions { flex-wrap: wrap; }
        .tpl-actions .btn { flex: 1 1 100%; }
        .cat-cta { padding: 24px 20px; }
        .tpl-modal-inner { grid-template-columns: 1fr; }
        .tpl-modal-preview { padding: 20px; }
        .tpl-modal-preview .tpl-thumb { width: 220px; margin: 0 auto; }
        .tpl-modal-body { padding: 24px 20px 26px; }
        .tpl-modal-body h3 { font-size: 26px; }
    }
    @media (hover: none) {
        .tpl-preview { opacity: 1; transform: translate(-50%, 0); }
    }
</style>
@endpush

@section('content')
    @php
        $themeMap = [
            'elegant-gold' => [
                'bg' => 'linear-gradient(150deg, #f7efe1 0%, #e9d8ba 100%)',
                'paper' => '#fffaf2',
                'accent' => '#b0894f',
                'ink' => '#2c2117',
            ],
            'minimalist-sage' => [
                'bg' => 'linear-gradient(150deg, #e8efe9 0%, #cfdcd2 100%)',
                'paper' => '#fbfdfb',
                'accent' => '#6f8a76',
                'ink' => '#2d3831',
            ],
            'merak' => [
                'bg' => 'linear-gradient(150deg, #e3ece1 0%, #c9d8c9 100%)',
                'paper' => '#f8f4ea',
                'accent' => '#3f6b53',
                'ink' => '#261a15',
            ],
        ];
        $defaultTheme = [
            'bg' => 'linear-gradient(150deg, #e8eefc 0%, #cfdcf6 100%)',
            'paper' => '#ffffff',
            'accent' => '#4a6fa5',
            'ink' => '#16233b',
        ];
    @endphp

    <div class="cat-page">

        {{-- ================= HERO ================= --}}
        <section class="cat-hero reveal" style="--d:.05s">
            <canvas class="cat-canvas" id="cat-canvas" aria-hidden="true"></canvas>

            <svg class="cat-orn cat-orn--left" viewBox="0 0 260 360" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" aria-hidden="true">
                <path d="M54 350C96 288 118 226 120 160 122 104 112 54 92 6"/>
                <path d="M120 160c-26-8-46-26-58-52 28 2 52 16 66 40"/>
                <path d="M120 120c22-10 38-28 46-52-24 4-44 18-54 40"/>
                <path d="M116 206c-30-4-54-18-70-40 30-2 58 8 76 28"/>
                <path d="M118 250c26-2 48-14 62-34-26-2-50 6-66 22"/>
                <g transform="translate(126 96)">
                    <ellipse rx="7" ry="16" cy="-16"/>
                    <ellipse rx="7" ry="16" cy="-16" transform="rotate(72)"/>
                    <ellipse rx="7" ry="16" cy="-16" transform="rotate(144)"/>
                    <ellipse rx="7" ry="16" cy="-16" transform="rotate(216)"/>
                    <ellipse rx="7" ry="16" cy="-16" transform="rotate(288)"/>
                    <circle r="5"/>
                </g>
                <g transform="translate(72 268)">
                    <ellipse rx="5" ry="11" cy="-11"/>
                    <ellipse rx="5" ry="11" cy="-11" transform="rotate(72)"/>
                    <ellipse rx="5" ry="11" cy="-11" transform="rotate(144)"/>
                    <ellipse rx="5" ry="11" cy="-11" transform="rotate(216)"/>
                    <ellipse rx="5" ry="11" cy="-11" transform="rotate(288)"/>
                    <circle r="3.5"/>
                </g>
                <circle cx="150" cy="44" r="2.4"/>
                <circle cx="166" cy="62" r="1.6"/>
            </svg>

            <svg class="cat-orn cat-orn--right" viewBox="0 0 260 360" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" aria-hidden="true">
                <path d="M54 350C96 288 118 226 120 160 122 104 112 54 92 6"/>
                <path d="M120 160c-26-8-46-26-58-52 28 2 52 16 66 40"/>
                <path d="M120 120c22-10 38-28 46-52-24 4-44 18-54 40"/>
                <path d="M116 206c-30-4-54-18-70-40 30-2 58 8 76 28"/>
                <path d="M118 250c26-2 48-14 62-34-26-2-50 6-66 22"/>
                <g transform="translate(126 96)">
                    <ellipse rx="7" ry="16" cy="-16"/>
                    <ellipse rx="7" ry="16" cy="-16" transform="rotate(72)"/>
                    <ellipse rx="7" ry="16" cy="-16" transform="rotate(144)"/>
                    <ellipse rx="7" ry="16" cy="-16" transform="rotate(216)"/>
                    <ellipse rx="7" ry="16" cy="-16" transform="rotate(288)"/>
                    <circle r="5"/>
                </g>
                <g transform="translate(72 268)">
                    <ellipse rx="5" ry="11" cy="-11"/>
                    <ellipse rx="5" ry="11" cy="-11" transform="rotate(72)"/>
                    <ellipse rx="5" ry="11" cy="-11" transform="rotate(144)"/>
                    <ellipse rx="5" ry="11" cy="-11" transform="rotate(216)"/>
                    <ellipse rx="5" ry="11" cy="-11" transform="rotate(288)"/>
                    <circle r="3.5"/>
                </g>
                <circle cx="150" cy="44" r="2.4"/>
                <circle cx="166" cy="62" r="1.6"/>
            </svg>

            <div class="cat-hero-inner">
                <div class="cat-copy">
                    {{-- <span class="cat-eyebrow">
                        <i data-lucide="sparkles" class="ico"></i> Katalog Template
                    </span> --}}
                    <h1 class="cat-title">Pilih <em>cerita</em>,<br>temukan gayanya.</h1>
                    <p class="cat-lead">
                        Setiap pasangan punya cerita yang berbeda. Jelajahi koleksi tema undangan
                        pilihan kami — dari klasik yang mewah hingga minimalis yang tenang — lalu
                        wujudkan undangan yang terasa benar-benar milik Anda.
                    </p>
                    <div class="cat-hero-actions">
                        <a href="#katalog" class="cat-btn-gold">
                            <i data-lucide="compass" class="ico"></i> Jelajahi Template
                        </a>
                        <a href="{{ route('customer.invitations.create') }}" class="cat-btn-line">
                            <i data-lucide="circle-plus" class="ico"></i> Buat Undangan
                        </a>
                    </div>
                    <div class="cat-hero-stats">
                        <div>
                            <b>{{ $templates->count() }}</b>
                            <span>Template Aktif</span>
                        </div>
                        <div>
                            <b>{{ number_format($totalUndangan) }}</b>
                            <span>Undangan Dibuat</span>
                        </div>
                        <div>
                            <b>{{ $categories->count() }}</b>
                            <span>Kategori Gaya</span>
                        </div>
                    </div>
                </div>

                <div class="cat-showcase" aria-hidden="true">
                    <div class="show-card show-card--back"></div>
                    <div class="show-card show-card--mid"></div>
                    <div class="show-card show-card--main">
                        <svg class="show-flower" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round">
                            <g transform="translate(20 20)">
                                <ellipse rx="4.2" ry="9" cy="-8"/>
                                <ellipse rx="4.2" ry="9" cy="-8" transform="rotate(72)"/>
                                <ellipse rx="4.2" ry="9" cy="-8" transform="rotate(144)"/>
                                <ellipse rx="4.2" ry="9" cy="-8" transform="rotate(216)"/>
                                <ellipse rx="4.2" ry="9" cy="-8" transform="rotate(288)"/>
                                <circle r="2.6"/>
                            </g>
                        </svg>
                        <span class="show-kicker">The Wedding Of</span>
                        <span class="show-mono">A <i>&amp;</i> R</span>
                        <span class="show-names">Ayu &amp; Rama</span>
                        <span class="show-rule"><i></i></span>
                        <span class="show-date">12 . 12 . 2026</span>
                        <span class="show-place">Graha Indah &middot; Bandung</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= KATALOG ================= --}}
        <section class="cat-section" id="katalog">
            <div class="cat-toolbar reveal" style="--d:.1s">
                <div>
                    <h2>Semua Template</h2>
                    <p>Temukan gaya yang paling mewakili cerita Anda.</p>
                </div>
                <div class="cat-tools">
                    <span class="cat-count" id="tpl-count">{{ $templates->count() }} template</span>
                    <label class="cat-search">
                        <i data-lucide="search" class="ico"></i>
                        <input type="search" id="tpl-search" placeholder="Cari template..." autocomplete="off" aria-label="Cari template">
                    </label>
                </div>
            </div>

            <div class="cat-chips reveal" style="--d:.14s" role="group" aria-label="Filter kategori template">
                <button type="button" class="cat-chip is-active" data-filter="all">
                    Semua <span>{{ $templates->count() }}</span>
                </button>
                @foreach($categories as $category)
                    <button type="button" class="cat-chip" data-filter="{{ $category }}">
                        {{ $category }} <span>{{ $templates->where('kategori', $category)->count() }}</span>
                    </button>
                @endforeach
            </div>

            <div class="tpl-grid" id="tpl-grid">
                @forelse($templates as $tmpl)
                    @php
                        $theme = collect($themeMap)->first(fn ($value, $needle) => str_contains($tmpl->slug, $needle)) ?? $defaultTheme;
                        $previewUrl = $tmpl->preview_image && file_exists(public_path('storage/'.$tmpl->preview_image))
                            ? asset('storage/'.$tmpl->preview_image)
                            : null;
                        $usedLabel = $tmpl->invitations_count > 0
                            ? $tmpl->invitations_count.' dipakai'
                            : 'Siap dipakai';
                    @endphp

                    <article
                        class="tpl-card"
                        style="--d:{{ min(0.05 * $loop->index, 0.4) }}s"
                        data-category="{{ $tmpl->kategori }}"
                        data-search="{{ mb_strtolower($tmpl->nama_template.' '.$tmpl->deskripsi.' '.$tmpl->kategori) }}"
                        data-name="{{ $tmpl->nama_template }}"
                        data-desc="{{ $tmpl->deskripsi }}"
                        data-used="{{ $usedLabel }}"
                        data-url="{{ route('customer.invitations.create', ['template_id' => $tmpl->id]) }}"
                    >
                        <div
                            class="tpl-thumb"
                            style="--tpl-bg: {{ $theme['bg'] }}; --tpl-paper: {{ $theme['paper'] }}; --tpl-accent: {{ $theme['accent'] }}; --tpl-ink: {{ $theme['ink'] }};"
                        >
                            <svg class="tpl-branch tpl-branch--tl" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" aria-hidden="true">
                                <path d="M8 112c22-18 34-38 40-62 4-16 4-28 2-42"/>
                                <path d="M40 74c-12-2-21-9-26-20 12 0 22 6 28 15"/>
                                <path d="M46 56c10-3 17-10 20-20-10 1-18 7-22 15"/>
                                <path d="M50 38c-8-3-13-9-15-17 8 1 14 6 17 12"/>
                                <circle cx="82" cy="30" r="3"/>
                                <circle cx="92" cy="22" r="2"/>
                            </svg>
                            <svg class="tpl-branch tpl-branch--br" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" aria-hidden="true">
                                <path d="M8 112c22-18 34-38 40-62 4-16 4-28 2-42"/>
                                <path d="M40 74c-12-2-21-9-26-20 12 0 22 6 28 15"/>
                                <path d="M46 56c10-3 17-10 20-20-10 1-18 7-22 15"/>
                                <path d="M50 38c-8-3-13-9-15-17 8 1 14 6 17 12"/>
                                <circle cx="82" cy="30" r="3"/>
                                <circle cx="92" cy="22" r="2"/>
                            </svg>

                            @if($previewUrl)
                                <img src="{{ $previewUrl }}" alt="Pratinjau {{ $tmpl->nama_template }}" class="tpl-photo" loading="lazy">
                            @else
                                <div class="tpl-arch">
                                    <svg class="tpl-flower" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" aria-hidden="true">
                                        <g transform="translate(20 20)">
                                            <ellipse rx="4.2" ry="9" cy="-8"/>
                                            <ellipse rx="4.2" ry="9" cy="-8" transform="rotate(72)"/>
                                            <ellipse rx="4.2" ry="9" cy="-8" transform="rotate(144)"/>
                                            <ellipse rx="4.2" ry="9" cy="-8" transform="rotate(216)"/>
                                            <ellipse rx="4.2" ry="9" cy="-8" transform="rotate(288)"/>
                                            <circle r="2.6"/>
                                        </g>
                                    </svg>
                                    <span class="tpl-kicker">The Wedding Of</span>
                                    <span class="tpl-mono">A <i>&amp;</i> R</span>
                                    <span class="tpl-hairline"></span>
                                    <span class="tpl-date">12 . 12 . 2026</span>
                                </div>
                            @endif

                            <span class="tpl-badge">{{ $tmpl->kategori }}</span>
                            <button type="button" class="tpl-preview" data-preview="{{ $tmpl->id }}">
                                <i data-lucide="eye" class="ico"></i> Pratinjau
                            </button>
                        </div>

                        <div class="tpl-body">
                            <div class="tpl-head">
                                <h3>{{ $tmpl->nama_template }}</h3>
                                <span class="tpl-used">{{ $usedLabel }}</span>
                            </div>
                            <p class="tpl-desc">{{ $tmpl->deskripsi ?: 'Template undangan digital dengan desain elegan dan responsif.' }}</p>
                            <div class="tpl-tags">
                                <span>Responsif</span>
                                <span>RSVP</span>
                                <span>Galeri</span>
                            </div>
                            <div class="tpl-actions">
                                <a href="{{ route('customer.invitations.create', ['template_id' => $tmpl->id]) }}" class="btn btn-gold">
                                    <i data-lucide="check" class="ico"></i> Gunakan
                                </a>
                                <button type="button" class="btn btn-ghost" data-preview="{{ $tmpl->id }}">
                                    <i data-lucide="eye" class="ico"></i> Detail
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="cat-empty" style="grid-column:1/-1;">
                        <div class="cat-empty-icon"><i data-lucide="layout-template" class="ico"></i></div>
                        <h4>Belum ada template</h4>
                        <p>Template aktif akan tampil di sini setelah admin menambahkannya.</p>
                    </div>
                @endforelse
            </div>

            <div class="cat-empty" id="tpl-empty" hidden>
                <div class="cat-empty-icon"><i data-lucide="search-x" class="ico"></i></div>
                <h4>Template tidak ditemukan</h4>
                <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
            </div>
        </section>

        {{-- ================= CTA ================= --}}
        <section class="cat-cta reveal" style="--d:.2s">
            <svg class="cat-cta-orn" viewBox="0 0 160 200" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" aria-hidden="true">
                <path d="M24 196c28-40 42-78 44-116 2-30-2-58-12-78"/>
                <path d="M68 80c-18-4-32-14-40-30 18 0 34 8 44 22"/>
                <path d="M68 118c16-2 30-10 38-24-16-2-32 4-42 14"/>
                <g transform="translate(72 54)">
                    <ellipse rx="5" ry="12" cy="-12"/>
                    <ellipse rx="5" ry="12" cy="-12" transform="rotate(72)"/>
                    <ellipse rx="5" ry="12" cy="-12" transform="rotate(144)"/>
                    <ellipse rx="5" ry="12" cy="-12" transform="rotate(216)"/>
                    <ellipse rx="5" ry="12" cy="-12" transform="rotate(288)"/>
                    <circle r="4"/>
                </g>
            </svg>
            <div>
                <h3>Belum menemukan yang cocok?</h3>
                <p>Tim kami siap membantu merekomendasikan template yang sesuai dengan konsep acara Anda. Konsultasikan tanpa biaya.</p>
            </div>
            <a href="{{ route('customer.help') }}" class="btn btn-ghost">
                <i data-lucide="message-circle" class="ico"></i> Hubungi Bantuan
            </a>
        </section>
    </div>

    {{-- ================= MODAL DETAIL ================= --}}
    <dialog class="tpl-modal" id="tpl-modal" aria-labelledby="tpl-modal-title">
        <div class="tpl-modal-inner">
            <button type="button" class="tpl-modal-close" id="tpl-modal-close" aria-label="Tutup pratinjau">
                <i data-lucide="x" class="ico"></i>
            </button>
            <div class="tpl-modal-preview" id="tpl-modal-preview"></div>
            <div class="tpl-modal-body">
                <span class="tpl-modal-cat" id="tpl-modal-cat"></span>
                <h3 id="tpl-modal-title"></h3>
                <span class="tpl-modal-used" id="tpl-modal-used"></span>
                <p id="tpl-modal-desc"></p>
                <ul class="tpl-modal-list">
                    <li><i data-lucide="check" class="ico"></i><span>Desain responsif di ponsel, tablet, dan desktop</span></li>
                    <li><i data-lucide="check" class="ico"></i><span>Bagian mempelai, acara, galeri, dan ucapan tamu</span></li>
                    <li><i data-lucide="check" class="ico"></i><span>Formulir RSVP dan buku tamu digital</span></li>
                    <li><i data-lucide="check" class="ico"></i><span>Bisa disesuaikan dengan nama dan detail acara Anda</span></li>
                </ul>
                <a href="#" class="btn btn-gold btn-block" id="tpl-modal-cta">
                    <i data-lucide="arrow-right" class="ico"></i> Gunakan Template Ini
                </a>
            </div>
        </div>
    </dialog>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ==========================================================
       Dekorasi canvas: debu emas & kelip halus di hero
       ========================================================== */
    var canvas = document.getElementById('cat-canvas');

    if (canvas && canvas.getContext) {
        var ctx = canvas.getContext('2d');
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        var width = 0;
        var height = 0;
        var particles = [];
        var rafId = null;
        var inView = true;

        var seed = function () {
            particles = [];
            var count = Math.min(70, Math.max(18, Math.round((width * height) / 14000)));

            for (var i = 0; i < count; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    r: Math.random() * 1.7 + 0.5,
                    speed: Math.random() * 0.22 + 0.05,
                    alpha: Math.random() * 0.5 + 0.12,
                    phase: Math.random() * Math.PI * 2,
                    drift: (Math.random() - 0.5) * 0.003,
                    star: Math.random() > 0.82
                });
            }
        };

        var resize = function () {
            var rect = canvas.getBoundingClientRect();
            width = Math.max(rect.width, 1);
            height = Math.max(rect.height, 1);
            canvas.width = Math.round(width * dpr);
            canvas.height = Math.round(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            seed();
        };

        var drawStar = function (p) {
            var size = p.r * 2.4;
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.strokeStyle = 'rgba(231, 205, 151, ' + p.alpha + ')';
            ctx.lineWidth = 0.8;
            ctx.beginPath();
            ctx.moveTo(0, -size);
            ctx.lineTo(0, size);
            ctx.moveTo(-size, 0);
            ctx.lineTo(size, 0);
            ctx.stroke();
            ctx.restore();
        };

        var render = function () {
            ctx.clearRect(0, 0, width, height);

            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];

                if (!reduceMotion) {
                    p.y -= p.speed;
                    p.phase += p.drift;
                    p.x += Math.sin(p.phase) * 0.18;

                    if (p.y < -12) {
                        p.y = height + 12;
                        p.x = Math.random() * width;
                    }
                    if (p.x < -12) p.x = width + 12;
                    if (p.x > width + 12) p.x = -12;
                }

                if (p.star) {
                    drawStar(p);
                } else {
                    ctx.beginPath();
                    ctx.fillStyle = 'rgba(231, 205, 151, ' + p.alpha + ')';
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            if (!reduceMotion) {
                rafId = window.requestAnimationFrame(render);
            }
        };

        var stop = function () {
            if (rafId !== null) {
                window.cancelAnimationFrame(rafId);
                rafId = null;
            }
        };

        var start = function () {
            if (rafId === null && !reduceMotion) {
                rafId = window.requestAnimationFrame(render);
            }
        };

        resize();
        render();

        window.addEventListener('resize', function () {
            stop();
            resize();
            render();
        });

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    inView = entry.isIntersecting;
                    if (inView) {
                        start();
                    } else {
                        stop();
                    }
                });
            }, { threshold: 0.02 }).observe(canvas);
        }

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stop();
            } else if (inView) {
                start();
            }
        });
    }

    /* ==========================================================
       Scroll halus ke bagian katalog
       ========================================================== */
    var exploreLink = document.querySelector('a[href="#katalog"]');
    var catalogSection = document.getElementById('katalog');

    if (exploreLink && catalogSection) {
        exploreLink.addEventListener('click', function (event) {
            event.preventDefault();
            catalogSection.scrollIntoView({
                behavior: reduceMotion ? 'auto' : 'smooth',
                block: 'start'
            });
        });
    }

    /* ==========================================================
       Filter kategori + pencarian
       ========================================================== */
    var grid = document.getElementById('tpl-grid');
    var cards = grid ? Array.prototype.slice.call(grid.querySelectorAll('.tpl-card')) : [];
    var chips = Array.prototype.slice.call(document.querySelectorAll('.cat-chip'));
    var search = document.getElementById('tpl-search');
    var empty = document.getElementById('tpl-empty');
    var countEl = document.getElementById('tpl-count');
    var activeFilter = 'all';

    var applyFilters = function () {
        var query = (search && search.value ? search.value : '').trim().toLowerCase();
        var shown = 0;

        cards.forEach(function (card) {
            var matchCategory = activeFilter === 'all' || card.getAttribute('data-category') === activeFilter;
            var matchQuery = !query || (card.getAttribute('data-search') || '').indexOf(query) !== -1;
            var visible = matchCategory && matchQuery;

            card.hidden = !visible;
            if (visible) shown++;
        });

        if (empty) empty.hidden = shown !== 0;
        if (countEl) countEl.textContent = shown + ' template';
    };

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            activeFilter = chip.getAttribute('data-filter') || 'all';
            chips.forEach(function (item) {
                item.classList.toggle('is-active', item === chip);
            });
            applyFilters();
        });
    });

    if (search) search.addEventListener('input', applyFilters);

    /* ==========================================================
       Modal detail template
       ========================================================== */
    var modal = document.getElementById('tpl-modal');

    if (modal && typeof modal.showModal === 'function') {
        var modalPreview = document.getElementById('tpl-modal-preview');
        var modalCategory = document.getElementById('tpl-modal-cat');
        var modalTitle = document.getElementById('tpl-modal-title');
        var modalUsed = document.getElementById('tpl-modal-used');
        var modalDesc = document.getElementById('tpl-modal-desc');
        var modalCta = document.getElementById('tpl-modal-cta');

        var openModal = function (card) {
            var thumb = card.querySelector('.tpl-thumb');

            if (thumb && modalPreview) {
                modalPreview.innerHTML = '';
                var clone = thumb.cloneNode(true);
                var cloneButton = clone.querySelector('.tpl-preview');
                if (cloneButton && cloneButton.parentNode) {
                    cloneButton.parentNode.removeChild(cloneButton);
                }
                modalPreview.appendChild(clone);
            }

            if (modalCategory) modalCategory.textContent = card.getAttribute('data-category') || 'Template';
            if (modalTitle) modalTitle.textContent = card.getAttribute('data-name') || '';
            if (modalUsed) modalUsed.textContent = card.getAttribute('data-used') || '';
            if (modalDesc) modalDesc.textContent = card.getAttribute('data-desc') || '';
            if (modalCta) modalCta.setAttribute('href', card.getAttribute('data-url') || '#');

            modal.showModal();
            document.body.style.overflow = 'hidden';
        };

        Array.prototype.forEach.call(document.querySelectorAll('[data-preview]'), function (button) {
            button.addEventListener('click', function () {
                var card = button.closest('.tpl-card');
                if (card) openModal(card);
            });
        });

        modal.addEventListener('close', function () {
            document.body.style.overflow = '';
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) modal.close();
        });

        var closeButton = document.getElementById('tpl-modal-close');
        if (closeButton) {
            closeButton.addEventListener('click', function () {
                modal.close();
            });
        }
    }
})();
</script>
@endpush
