@php
    $orn = 'assets/invitations/Merak_Hijau/ornaments/';
    $a = fn($f) => asset($orn . $f);

    $p = $invitation->nama_panggilan_pria;
    $w = $invitation->nama_panggilan_wanita;
    $events = $invitation->events;
    $acaraPertama = $events->first();
    $wishes = \App\Models\Wish::where('invitation_id', $invitation->id)->latest()->get();
    $tz = fn($v, $fmt) => \Carbon\Carbon::parse($v)->locale('id')->translatedFormat($fmt);

    // Fitur mengikuti paket yang dibeli customer.
    $hasEvents = $invitation->hasPackageFeature('events');
    $hasLoveStory = $invitation->hasPackageFeature('love_story');
    $hasGallery = $invitation->hasPackageFeature('gallery');
    $hasDigitalWallet = $invitation->hasPackageFeature('digital_wallet');
    $hasRsvp = $invitation->hasPackageFeature('rsvp');
    $hasWishes = $invitation->hasPackageFeature('wishes');

    $paths = [
        'home'     => '<path d="M4 11 12 4l8 7v9h-5v-6H9v6H4z"/>',
        'heart'    => '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7.4 4.3 4.3 0 0 1 19.5 10c0 5.4-7.5 10-7.5 10z"/>',
        'calendar' => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
        'book'     => '<path d="M4 5.5c2.5-1 5.5-1 8 .5 2.5-1.5 5.5-1.5 8-.5V19c-2.5-1-5.5-1-8 .5-2.5-1.5-5.5-1.5-8-.5z"/><path d="M12 6v13.5"/>',
        'images'   => '<rect x="3.5" y="4.5" width="17" height="15" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="m4 18 5-5 4 4 3-3 4.5 4.5"/>',
        'gift'     => '<rect x="3.5" y="9" width="17" height="11" rx="1.5"/><path d="M12 9v11M3.5 13h17M12 9c-2.5 0-4.5-1-4.5-2.7S9 3.6 10.3 4.4 12 7.3 12 9zm0 0c2.5 0 4.5-1 4.5-2.7S15 3.6 13.7 4.4 12 7.3 12 9z"/>',
        'mail'     => '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'pin'      => '<path d="M12 21s6.5-5.6 6.5-11a6.5 6.5 0 1 0-13 0c0 5.4 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
        'route'    => '<path d="M9 4 3.5 6v14L9 18l6 2 5.5-2V4L15 6 9 4z"/><path d="M9 4v14M15 6v14"/>',
        'music'    => '<path d="M9 18V6l10-2v12"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/>',
        'copy'     => '<rect x="8.5" y="8.5" width="11" height="11" rx="2"/><path d="M15.5 8.5V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7.5a2 2 0 0 0 2 2h2.5"/>',
        'send'     => '<path d="M20.5 3.5 10 14M20.5 3.5 14 20.5l-4-6.5-6.5-4 17-6.5z"/>',
        'share'    => '<circle cx="6" cy="12" r="2.3"/><circle cx="17.5" cy="6" r="2.3"/><circle cx="17.5" cy="18" r="2.3"/><path d="m8 11 7.5-4M8 13l7.5 4"/>',
        'minus'    => '<path d="M5 12h14"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
        'prev'     => '<path d="m15 5-7 7 7 7"/>',
        'next'     => '<path d="m9 5 7 7-7 7"/>',
    ];
    $i = fn($n, $c = '') => '<svg class="ico ' . $c . '" viewBox="0 0 24 24" aria-hidden="true">' . $paths[$n] . '</svg>';

    /* Ornamen selain hero: SVG vektor (didefinisikan sekali di <defs>, dipakai ulang lewat <use>) */
    $fanSvg = function () {
        $s = '<svg viewBox="0 0 300 230" aria-hidden="true">';
        foreach ([-36, -18, 0, 18, 36] as $k => $ang) {
            $s .= '<use class="ft" href="#o-feather" x="120" y="15" width="60" height="210" style="--a:' . $ang . 'deg;--d:' . ($k * 0.12) . 's"/>';
        }
        return $s . '<circle cx="150" cy="224" r="5" fill="#c8a24e"/></svg>';
    };
    $deco = function ($t, $k, $cls = '', $style = '', $par = '0') use ($fanSvg) {
        $vb = ['garland' => '0 0 390 110', 'sprig' => '0 0 70 150', 'corner' => '0 0 120 120'];
        $inner = $t === 'fan' ? $fanSvg() : '<svg viewBox="' . $vb[$t] . '" aria-hidden="true"><use href="#o-' . $t . '"/></svg>';
        return '<div class="deco d-' . $t . ' ' . $cls . '" style="--k:' . $k . ';' . $style . '" data-par="' . $par . '">' . $inner . '</div>';
    };

    $flo = '<span class="flo" data-r="flo"><svg class="flourish" viewBox="0 0 240 40" aria-hidden="true"><path pathLength="1" d="M6 20H92"/><path pathLength="1" d="M148 20H234"/><path d="M92 20q-7-9-16-5q7 9 16 5z" fill="#4d8a62" stroke="none"/><path d="M148 20q7-9 16-5q-7 9-16 5z" fill="#4d8a62" stroke="none"/><path d="M104 20q-5-7-12-4M136 20q5-7 12-4" pathLength="1"/><g class="rz"><use href="#o-rose" x="110" y="4" width="32" height="32"/></g><circle class="dm" cx="120" cy="38" r="1.6"/></svg></span>';

    $nav = [['home', 'Awal', 'home'], ['mempelai', 'Mempelai', 'heart']];
    if ($hasEvents && $events->count()) $nav[] = ['acara', 'Acara', 'calendar'];
    if ($hasLoveStory && $invitation->loveStories->count()) $nav[] = ['cerita', 'Kisah', 'book'];
    if ($hasGallery && $invitation->galleries->count()) $nav[] = ['galeri', 'Galeri', 'images'];
    if ($hasDigitalWallet && $invitation->digitalWallets->count()) $nav[] = ['kado', 'Kado', 'gift'];
    if ($hasRsvp) $nav[] = ['rsvp', 'RSVP', 'mail'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#16231b">
    <title>Undangan Pernikahan: {{ $p }} &amp; {{ $w }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500&family=Pinyon+Script&display=swap" rel="stylesheet">
    <style>
        :root {
            --u: min(1vw, 4.8px);              /* 1% lebar kolom ponsel (maks 480px) */
            --forest: #16231b;
            --gold: #c8a24e;
            --gold-hi: #ecd9a0;
            --gold-deep: #8a6820;
            --paper: #f4eae0;
            --ink: #2b1d17;
            --muted: #6f5f55;
            --on-dark: #efe6d6;
            --on-dark-2: #b7b5a4;
            --serif: 'Cormorant Garamond', Georgia, serif;
            --script: 'Pinyon Script', 'Snell Roundhand', cursive;
            --sans: 'Jost', system-ui, sans-serif;
            --ease: cubic-bezier(.22, .8, .2, 1);
            --ease-io: cubic-bezier(.65, 0, .25, 1);
            --arch-up: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 56 28'%3E%3Cpath d='M0 28A28 28 0 0 1 56 28Z'/%3E%3C/svg%3E");
            --arch-down: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 56 28'%3E%3Cpath d='M0 0A28 28 0 0 0 56 0Z'/%3E%3C/svg%3E");
            --vine-gold: url("data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 40 240%22 width=%2240%22 height=%22240%22%3E%3Cpath d=%22M20 0C34 20 34 40 20 60C6 80 6 100 20 120C34 140 34 160 20 180C6 200 6 220 20 240%22 fill=%22none%22 stroke=%22%23ecd9a0%22 stroke-width=%221.3%22 stroke-linecap=%22round%22/%3E%3Cpath transform=%22translate%2829 24%29 rotate%28-35%29%22 d=%22M0 0C3.75 -4.8 10.5 -4.8 15 0C10.5 4.8 3.75 4.8 0 0Z%22 fill=%22%23c8a24e%22 stroke=%22%23ecd9a0%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2826 50%29 rotate%28-150%29%22 d=%22M0 0C3.25 -4.16 9.1 -4.16 13 0C9.1 4.16 3.25 4.16 0 0Z%22 fill=%22%23c8a24e%22 stroke=%22%23ecd9a0%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2811 88%29 rotate%28-155%29%22 d=%22M0 0C3.75 -4.8 10.5 -4.8 15 0C10.5 4.8 3.75 4.8 0 0Z%22 fill=%22%23c8a24e%22 stroke=%22%23ecd9a0%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2814 112%29 rotate%28-30%29%22 d=%22M0 0C3.25 -4.16 9.1 -4.16 13 0C9.1 4.16 3.25 4.16 0 0Z%22 fill=%22%23c8a24e%22 stroke=%22%23ecd9a0%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2829 144%29 rotate%28-35%29%22 d=%22M0 0C3.75 -4.8 10.5 -4.8 15 0C10.5 4.8 3.75 4.8 0 0Z%22 fill=%22%23c8a24e%22 stroke=%22%23ecd9a0%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2826 170%29 rotate%28-150%29%22 d=%22M0 0C3.25 -4.16 9.1 -4.16 13 0C9.1 4.16 3.25 4.16 0 0Z%22 fill=%22%23c8a24e%22 stroke=%22%23ecd9a0%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2811 208%29 rotate%28-155%29%22 d=%22M0 0C3.75 -4.8 10.5 -4.8 15 0C10.5 4.8 3.75 4.8 0 0Z%22 fill=%22%23c8a24e%22 stroke=%22%23ecd9a0%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2814 232%29 rotate%28-30%29%22 d=%22M0 0C3.25 -4.16 9.1 -4.16 13 0C9.1 4.16 3.25 4.16 0 0Z%22 fill=%22%23c8a24e%22 stroke=%22%23ecd9a0%22 stroke-width=%22.5%22/%3E%3Ccircle cx=%2220%22 cy=%2260%22 r=%223.2%22 fill=%22%23c8a24e%22/%3E%3Ccircle cx=%2220%22 cy=%2260%22 r=%221.2%22 fill=%22%23ecd9a0%22/%3E%3Ccircle cx=%2220%22 cy=%22180%22 r=%223.2%22 fill=%22%23c8a24e%22/%3E%3Ccircle cx=%2220%22 cy=%22180%22 r=%221.2%22 fill=%22%23ecd9a0%22/%3E%3C/svg%3E");
            --vine-green: url("data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 40 240%22 width=%2240%22 height=%22240%22%3E%3Cpath d=%22M20 0C34 20 34 40 20 60C6 80 6 100 20 120C34 140 34 160 20 180C6 200 6 220 20 240%22 fill=%22none%22 stroke=%22%232e5c45%22 stroke-width=%221.3%22 stroke-linecap=%22round%22/%3E%3Cpath transform=%22translate%2829 24%29 rotate%28-35%29%22 d=%22M0 0C3.75 -4.8 10.5 -4.8 15 0C10.5 4.8 3.75 4.8 0 0Z%22 fill=%22%234d8a62%22 stroke=%22%232e5c45%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2826 50%29 rotate%28-150%29%22 d=%22M0 0C3.25 -4.16 9.1 -4.16 13 0C9.1 4.16 3.25 4.16 0 0Z%22 fill=%22%234d8a62%22 stroke=%22%232e5c45%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2811 88%29 rotate%28-155%29%22 d=%22M0 0C3.75 -4.8 10.5 -4.8 15 0C10.5 4.8 3.75 4.8 0 0Z%22 fill=%22%234d8a62%22 stroke=%22%232e5c45%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2814 112%29 rotate%28-30%29%22 d=%22M0 0C3.25 -4.16 9.1 -4.16 13 0C9.1 4.16 3.25 4.16 0 0Z%22 fill=%22%234d8a62%22 stroke=%22%232e5c45%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2829 144%29 rotate%28-35%29%22 d=%22M0 0C3.75 -4.8 10.5 -4.8 15 0C10.5 4.8 3.75 4.8 0 0Z%22 fill=%22%234d8a62%22 stroke=%22%232e5c45%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2826 170%29 rotate%28-150%29%22 d=%22M0 0C3.25 -4.16 9.1 -4.16 13 0C9.1 4.16 3.25 4.16 0 0Z%22 fill=%22%234d8a62%22 stroke=%22%232e5c45%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2811 208%29 rotate%28-155%29%22 d=%22M0 0C3.75 -4.8 10.5 -4.8 15 0C10.5 4.8 3.75 4.8 0 0Z%22 fill=%22%234d8a62%22 stroke=%22%232e5c45%22 stroke-width=%22.5%22/%3E%3Cpath transform=%22translate%2814 232%29 rotate%28-30%29%22 d=%22M0 0C3.25 -4.16 9.1 -4.16 13 0C9.1 4.16 3.25 4.16 0 0Z%22 fill=%22%234d8a62%22 stroke=%22%232e5c45%22 stroke-width=%22.5%22/%3E%3Ccircle cx=%2220%22 cy=%2260%22 r=%223.2%22 fill=%22%23c8a24e%22/%3E%3Ccircle cx=%2220%22 cy=%2260%22 r=%221.2%22 fill=%22%23ecd9a0%22/%3E%3Ccircle cx=%2220%22 cy=%22180%22 r=%223.2%22 fill=%22%23c8a24e%22/%3E%3Ccircle cx=%2220%22 cy=%22180%22 r=%221.2%22 fill=%22%23ecd9a0%22/%3E%3C/svg%3E");
        }

        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
        html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; background: #0d1610; }
        body {
            font-family: var(--sans); font-weight: 300; background: #0d1610; color: var(--ink);
            line-height: 1.75; overflow-x: hidden;
        }
        body.locked { overflow: hidden; }
        .app { position: relative; max-width: 480px; margin: 0 auto; background: var(--forest); }
        img { display: block; max-width: 100%; }
        button { font: inherit; color: inherit; }
        .ico { width: 1.15em; height: 1.15em; flex: none; fill: none; stroke: currentColor; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
        :focus-visible { outline: 2px solid var(--gold); outline-offset: 3px; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeBlur { from { opacity: 0; filter: blur(8px); } to { opacity: 1; filter: blur(0); } }
        @keyframes drawLine { to { stroke-dashoffset: 0; } }
        @keyframes sway { 0%, 100% { rotate: 0deg; } 50% { rotate: 1.8deg; } }
        @keyframes swayR { 0%, 100% { rotate: 0deg; } 50% { rotate: -1.8deg; } }
        @keyframes hang { 0%, 100% { rotate: -1.6deg; } 50% { rotate: 1.6deg; } }
        @keyframes swing { 0%, 100% { rotate: -.7deg; } 50% { rotate: .7deg; } }
        @keyframes bob { 0%, 100% { translate: 0 0; } 50% { translate: 0 -6px; } }
        @keyframes drip { 0% { translate: 0 -100%; opacity: 0; } 30% { opacity: 1; } 100% { translate: 0 46px; opacity: 0; } }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(200,162,78,.5); } 100% { box-shadow: 0 0 0 16px rgba(200,162,78,0); } }
        @keyframes unfold { from { rotate: 0deg; } }

        /* ============ COVER: pintu yang membuka ============ */
        .cover { position: fixed; top: 0; bottom: 0; left: 50%; width: min(100vw, 480px); translate: -50% 0; z-index: 200; }
        .door { position: absolute; top: 0; bottom: 0; width: 50.2%; background: var(--forest); overflow: hidden; transition: transform 2.6s var(--ease-io); }
        .door::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 50% 40%, rgba(90,125,100,.22), transparent 70%); }
        .door-l { left: 0; }
        .door-r { right: 0; }
        .door-l::after, .door-r::after { content: ''; position: absolute; top: 0; bottom: 0; width: 1px; background: linear-gradient(transparent, var(--gold), transparent); }
        .door-l::after { right: 0; }
        .door-r::after { left: 0; }
        .door-garland { position: absolute; top: 0; width: 200%; max-width: none; height: auto; opacity: 0; animation: fadeIn 2.4s var(--ease) .6s forwards; }
        .door-l .door-garland { left: 0; }
        .door-r .door-garland { right: 0; }
        .door-fan { position: absolute; bottom: calc(var(--u) * -4); width: calc(var(--u) * 50); }
        .door-fan svg { display: block; width: 100%; height: auto; overflow: visible; }
        .door-l .door-fan { left: calc(var(--u) * -10); }
        .door-r .door-fan { right: calc(var(--u) * -10); }
        .door .ft { rotate: var(--a); animation: unfold 3.4s var(--ease) 1.4s backwards; }
        .cover.open .door-l { transform: translateX(-101%); }
        .cover.open .door-r { transform: translateX(101%); }

        .cover-body { position: absolute; inset: 0; z-index: 2; display: grid; place-items: center; transition: opacity 1.2s ease, scale 1.6s var(--ease); }
        .cover.leaving .cover-body { opacity: 0; scale: 1.05; }
        .cv-arch { position: relative; width: min(calc(var(--u) * 80), 330px); aspect-ratio: 300 / 470; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 86px 24px 40px; color: var(--on-dark); margin-top: calc(var(--u) * 6); }
        .cv-arch > svg { position: absolute; inset: 0; width: 100%; height: 100%; fill: none; stroke: var(--gold); stroke-width: 1; }
        .cv-arch > svg path { stroke-dasharray: 1; stroke-dashoffset: 1; animation: drawLine 3.4s var(--ease-io) .3s forwards; }
        .cv-arch > svg path + path { animation-delay: 1s; stroke-opacity: .55; }
        .cv-in { opacity: 0; animation: fadeBlur 1.8s var(--ease) calc(1s + var(--k, 0) * .3s) forwards; }
        .cv-sub { font-family: var(--serif); font-style: italic; font-size: 19px; color: var(--gold-hi); }
        .cv-names { font-family: var(--script); font-weight: 400; font-size: 46px; line-height: 1.12; margin: 6px 0 20px; color: #fff; }
        .cv-names i { display: block; font-style: normal; font-size: 30px; color: var(--gold); }
        .cv-to { font-size: 13px; color: var(--on-dark-2); }
        .cv-guest { font-family: var(--serif); font-weight: 600; font-size: 24px; line-height: 1.25; margin: 2px 0 24px; overflow-wrap: anywhere; }

        /* ============ TOMBOL ============ */
        .btn {
            position: relative; overflow: hidden; isolation: isolate;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            min-height: 46px; padding: 12px 28px; border: 1px solid var(--gold); border-radius: 999px;
            background: transparent; color: inherit; cursor: pointer; text-decoration: none;
            font-family: var(--sans); font-weight: 400; font-size: 14px; letter-spacing: .03em;
            transition: color .9s var(--ease);
        }
        .btn::before { content: ''; position: absolute; left: -10%; right: -10%; bottom: 0; height: 160%; z-index: -1; background: var(--gold); border-radius: 50% 50% 0 0 / 100% 100% 0 0; transform: translateY(102%); transition: transform 1s var(--ease); }
        .btn:active::before, .btn:focus-visible::before { transform: translateY(0); }
        .btn:active, .btn:focus-visible { color: var(--forest); }
        .btn--ink { background: var(--forest); color: var(--gold-hi); }
        .btn--text { border-color: transparent; padding: 10px 14px; color: var(--muted); }
        .btn--text::before { display: none; }

        /* ============ BAGIAN ============ */
        .sec { position: relative; padding: calc(var(--u) * 38) calc(var(--u) * 9.2) calc(var(--u) * 40); text-align: center; }
        .sec--dark { background: var(--forest); color: var(--on-dark); --vine: var(--vine-gold); }
        .sec--paper {
            background: radial-gradient(120% 45% at 50% 0%, #fbf4ec, transparent 70%), radial-gradient(110% 40% at 50% 100%, #ecdccd, transparent 70%), var(--paper);
            color: var(--ink); --vine: var(--vine-green);
        }
        .decor { position: absolute; inset: 0; overflow: hidden; pointer-events: none; z-index: 0; }
        .sec--dark .decor::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 50% 50%, rgba(90,125,100,.2), transparent 68%); }
        .vined .decor::after {
            content: ''; position: absolute; inset: 0;
            background: var(--vine) 2px 0 / 34px auto repeat-y, var(--vine) right 2px top 0 / 34px auto repeat-y;
            -webkit-mask-image: linear-gradient(transparent, #000 10%, #000 90%, transparent); mask-image: linear-gradient(transparent, #000 10%, #000 90%, transparent);
            clip-path: inset(0 0 100% 0); transition: clip-path 4.5s var(--ease-io);
        }
        .vined.in .decor::after { clip-path: inset(0); }
        .wrap { position: relative; z-index: 2; }

        .edge { position: absolute; left: 0; right: 0; height: 20px; z-index: 3; pointer-events: none; background: var(--forest); -webkit-mask-size: 40px 20px; mask-size: 40px 20px; -webkit-mask-repeat: repeat-x; mask-repeat: repeat-x; }
        .edge--top { top: -19px; -webkit-mask-image: var(--arch-up); mask-image: var(--arch-up); }
        .edge--bot { bottom: -19px; -webkit-mask-image: var(--arch-down); mask-image: var(--arch-down); }

        /* Ornamen vektor */
        .deco { position: absolute; width: calc(var(--u) * var(--k, 20)); translate: 0 var(--py, 0px); will-change: translate; }
        .deco svg { display: block; width: 100%; height: auto; overflow: visible; opacity: 0; transition: opacity 2.4s var(--ease) var(--d, .2s), transform 3.4s var(--ease) var(--d, .2s); }
        .deco.in svg { opacity: 1; transform: none; }
        .t0 { top: 0; } .b0 { bottom: 0; } .l0 { left: 0; } .r0 { right: 0; }
        .fx svg { scale: -1 1; } .fy svg { scale: 1 -1; } .fxy svg { scale: -1 -1; }
        .d-garland { left: 0; top: 0; }
        .d-garland svg { transform: translateY(-45%) scaleY(.6); transform-origin: 50% 0; animation: swing 9s ease-in-out 3.5s infinite; }
        .d-corner svg { transform: scale(.7); transform-origin: 50% 50%; }
        .d-sprig svg { transform: scale(.35); transform-origin: 50% 100%; animation: sway 9s ease-in-out 3.5s infinite; }
        .d-fan svg { transform-origin: 50% 98%; animation: sway 10s ease-in-out 3.5s infinite; }
        .ft { transform-box: view-box; transform-origin: 150px 225px; rotate: 0deg; transition: rotate 3.4s var(--ease) var(--d, 0s); }
        .deco.in .ft { rotate: var(--a); }

        /* ============ TEKS & ANIMASI SCROLL ============ */
        .title { font-family: var(--serif); font-weight: 500; font-size: clamp(32px, calc(var(--u) * 9.6), 46px); line-height: 1.12; margin-bottom: 14px; }
        .title .w { display: inline-block; white-space: nowrap; }
        .c { display: inline-block; opacity: 0; filter: blur(8px); translate: 0 .35em; rotate: 4deg;
            transition: opacity 1.8s var(--ease) calc(var(--i) * 60ms + var(--d, 0s)), filter 1.8s var(--ease) calc(var(--i) * 60ms + var(--d, 0s)),
                        translate 1.8s var(--ease) calc(var(--i) * 60ms + var(--d, 0s)), rotate 1.8s var(--ease) calc(var(--i) * 60ms + var(--d, 0s)); }
        [data-split].in .c { opacity: 1; filter: none; translate: 0 0; rotate: 0deg; }

        [data-r="fade"] { opacity: 0; filter: blur(6px); transition: opacity 2.2s var(--ease) var(--d, 0s), filter 2.2s var(--ease) var(--d, 0s); }
        [data-r="fade"].in { opacity: 1; filter: none; }
        [data-r="wipe"] { clip-path: inset(0 0 100% 0); opacity: .01; transition: clip-path 2.2s var(--ease-io) var(--d, 0s), opacity 1.4s ease var(--d, 0s); }
        [data-r="wipe"].in { clip-path: inset(-10% -10% -10% -10%); opacity: 1; }
        [data-r="write"] { clip-path: inset(-25% 100% -25% -10%); transition: clip-path 2.8s var(--ease-io) var(--d, 0s); }
        [data-r="write"].in { clip-path: inset(-25% -10% -25% -10%); }

        .flo { display: block; margin: 6px auto 22px; line-height: 0; }
        .flourish { width: min(calc(var(--u) * 58), 240px); height: auto; color: var(--gold); overflow: visible; }
        .flourish path { fill: none; stroke: currentColor; stroke-width: 1; stroke-linecap: round; }
        .flourish path[pathLength] { stroke-dasharray: 1; stroke-dashoffset: 1; transition: stroke-dashoffset 2.8s var(--ease-io) .2s; }
        .flo.in .flourish path[pathLength] { stroke-dashoffset: 0; }
        .flourish .dm { fill: currentColor; stroke: none; transform-box: fill-box; transform-origin: center; scale: 0; transition: scale 1.8s var(--ease) 1.6s; }
        .flo.in .flourish .dm { scale: 1; }
        .flourish .rz { transform-box: fill-box; transform-origin: center; scale: 0; transition: scale 1.8s var(--ease) 1.6s; }
        .flo.in .flourish .rz { scale: 1; }

        .lead { font-family: var(--serif); font-style: italic; font-weight: 400; font-size: 23px; line-height: 1.55; }
        .small { font-size: 14px; color: var(--on-dark-2); }

        /* ============ HERO (tidak diubah) ============ */
        .hero { --fh: min(max(100vh, 560px), 900px); --fh: min(max(100svh, 560px), 900px); --fw: calc(var(--fh) * .5628); position: relative; height: var(--fh); background: var(--forest); --ps: paused; }
        body.is-open .hero { --ps: running; }
        .hero-clip { position: absolute; inset: 0; overflow: hidden; display: flex; justify-content: center; }
        .hero-clip::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 50% 45%, rgba(90,125,100,.28), transparent 70%); }
        .frame { position: relative; flex: none; width: var(--fw); height: 100%; }
        .g { position: absolute; inset: 0; translate: 0 var(--py, 0px); will-change: translate; }
        .hl { position: absolute; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); }
        .hl img { width: 100%; }
        .hl-bg, .hl-gate { inset: 0; }
        .hl-bg img, .hl-gate img { height: 100%; object-fit: cover; }
        .hl-gate img { object-fit: fill; }
        .hl-bg { animation: fadeIn 2.4s; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); }
        .hl-gate { animation: gateIn 3s; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); animation-delay: .3s; }
        @keyframes gateIn { from { opacity: 0; scale: 1.12; } to { opacity: .9; scale: 1; } }
        .hl-garden { left: 0; right: 0; bottom: 0; animation: riseIn 3s; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); animation-delay: .7s; }
        @keyframes riseIn { from { opacity: 0; translate: 0 40%; } to { opacity: 1; translate: 0 0; } }
        .hl-leafL, .hl-leafR { bottom: 14%; width: 24%; }
        .hl-leafL { left: 0; transform-origin: 0 100%; animation: unfurlL 3.2s; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); animation-delay: 1.1s; }
        .hl-leafR { right: 0; transform-origin: 100% 100%; animation: unfurlR 3.2s; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); animation-delay: 1.1s; }
        .hl-leafR img { scale: -1 1; }
        .hl-leafL img { transform-origin: 0 100%; animation: sway 9s ease-in-out infinite; }
        .hl-leafR img { transform-origin: 100% 100%; animation: swayR 9s ease-in-out infinite; }
        @keyframes unfurlL { from { opacity: 0; rotate: -22deg; scale: .85; } to { opacity: 1; rotate: 0deg; scale: 1; } }
        @keyframes unfurlR { from { opacity: 0; rotate: 22deg; scale: .85; } to { opacity: 1; rotate: 0deg; scale: 1; } }
        .hl-roses { top: 0; left: 0; right: 0; height: 58%; animation: dropIn 3.2s; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); animation-delay: 1.3s; }
        .hl-roses img { height: 100%; object-fit: cover; opacity: .95; }
        @keyframes dropIn { from { opacity: 0; translate: 0 -12%; } to { opacity: 1; translate: 0 0; } }
        .hl-chan { top: 5%; left: 50%; margin-left: -16%; width: 32%; animation: lower 3.4s; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); animation-delay: 1.5s; }
        .hl-chan img { transform-origin: 50% 0; animation: hang 7s ease-in-out infinite; filter: drop-shadow(0 6px 15px rgba(0,0,0,.3)); }
        @keyframes lower { from { opacity: 0; translate: 0 -130%; } to { opacity: 1; translate: 0 0; } }
        .hl-birdL, .hl-birdR { bottom: 2%; width: 28%; animation: birdIn 2.8s; animation-play-state: var(--ps); animation-fill-mode: both; animation-timing-function: var(--ease); animation-delay: 2.2s; }
        .hl-birdL { left: 2%; }
        .hl-birdR { right: 2%; animation-delay: 2.6s; }
        .hl-birdL img { animation: bob 4s ease-in-out infinite; }
        .hl-birdR img { animation: bob 4s ease-in-out 2s infinite; }
        @keyframes birdIn { from { opacity: 0; scale: .9; translate: 0 14%; } to { opacity: 1; scale: 1; translate: 0 0; } }

        .g-text { opacity: var(--fade, 1); }
        .hero-text { position: absolute; left: 21%; right: 21%; top: 37%; bottom: 24%; z-index: 4; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: #3b2a20; }
        .h-tag { font-family: var(--serif); font-style: italic; font-size: calc(var(--fw) * .04); color: #8a6820; margin-bottom: 2px; animation: fadeBlur 2s var(--ease) 4s both; animation-play-state: var(--ps); }
        .h-names { font-family: var(--script); font-weight: 400; font-size: calc(var(--fw) * .098); line-height: 1.08; color: var(--ink); }
        .h-names > span { display: block; }
        .h-names .write { clip-path: inset(-25% 100% -25% -10%); animation: writeIn 2.8s var(--ease-io) 4.3s both; animation-play-state: var(--ps); }
        .h-names .write + .h-amp + .write { animation-delay: 6s; }
        .h-amp { font-size: .62em; color: #a77a22; animation: fadeBlur 1.8s var(--ease) 5.6s both; animation-play-state: var(--ps); }
        @keyframes writeIn { from { clip-path: inset(-25% 100% -25% -10%); } to { clip-path: inset(-25% -10% -25% -10%); } }
        .h-date { font-family: var(--serif); font-weight: 600; font-size: calc(var(--fw) * .036); letter-spacing: .08em; margin-top: 8px; color: #4a3525; animation: fadeBlur 2s var(--ease) 8s both; animation-play-state: var(--ps); }
        .h-scroll { position: relative; width: 1px; height: 46px; margin-top: 14px; overflow: hidden; background: rgba(138,104,32,.25); animation: fadeIn 2s ease 8.6s both; animation-play-state: var(--ps); }
        .h-scroll::after { content: ''; position: absolute; left: 0; top: 0; width: 1px; height: 18px; background: #8a6820; animation: drip 2.6s ease-in-out 9s infinite; }

        /* ============ SALAM ============ */
        .qr { position: relative; display: inline-block; padding: 22px; margin-top: 40px; }
        .qr img { width: 132px; height: 132px; background: #fff; padding: 8px; border-radius: 3px; }
        .qr i { position: absolute; width: 0; height: 0; border: 0 solid var(--gold-deep); transition: width 1.8s var(--ease) .4s, height 1.8s var(--ease) .4s; }
        .qr i:nth-of-type(1) { top: 0; left: 0; border-width: 1px 0 0 1px; }
        .qr i:nth-of-type(2) { top: 0; right: 0; border-width: 1px 1px 0 0; }
        .qr i:nth-of-type(3) { bottom: 0; left: 0; border-width: 0 0 1px 1px; }
        .qr i:nth-of-type(4) { bottom: 0; right: 0; border-width: 0 1px 1px 0; }
        .qr.in i { width: 28px; height: 28px; }
        .qr-cap { font-size: 13px; color: var(--muted); margin-top: 8px; }

        /* ============ MEMPELAI ============ */
        .arch { position: relative; width: min(calc(var(--u) * 58), 250px); aspect-ratio: 3 / 4.3; margin: 34px auto 46px; }
        .arch::before { content: ''; position: absolute; inset: -12px; border: 1px solid var(--gold); border-radius: 999px 999px 0 0; opacity: 0; scale: .92; transition: opacity 2.4s var(--ease) .8s, scale 2.8s var(--ease) .8s; }
        .arch.in::before { opacity: .7; scale: 1; }
        .arch-photo { position: absolute; inset: 0; overflow: hidden; border-radius: 999px 999px 0 0; clip-path: inset(100% 0 0 0); transition: clip-path 2.8s var(--ease-io); }
        .arch.in .arch-photo { clip-path: inset(0); }
        .arch-photo img { width: 100%; height: 100%; object-fit: cover; scale: 1.3; transition: scale 4s var(--ease); }
        .arch.in .arch-photo img { scale: 1; }
        .person-name { font-family: var(--script); font-weight: 400; font-size: clamp(36px, calc(var(--u) * 10), 50px); line-height: 1.12; color: var(--gold-hi); }
        .person-ortu { font-family: var(--serif); font-style: italic; font-size: 19px; color: var(--on-dark-2); margin-top: 6px; }
        .amp { display: flex; align-items: center; gap: 16px; margin: 22px auto; max-width: 260px; font-family: var(--script); font-size: 54px; line-height: 1; color: var(--gold); }
        .amp::before, .amp::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg, transparent, var(--gold)); scale: 0 1; transition: scale 2.4s var(--ease-io) .6s; }
        .amp::before { transform-origin: 100% 50%; }
        .amp::after { background: linear-gradient(270deg, transparent, var(--gold)); transform-origin: 0 50%; }
        .amp.in::before, .amp.in::after { scale: 1 1; }

        /* ============ ACARA ============ */
        .event { padding: 6px 0 4px; }
        .ev-name { font-family: var(--serif); font-style: italic; font-weight: 500; font-size: 30px; line-height: 1.2; margin-bottom: 14px; }
        .ev-date { display: flex; align-items: center; justify-content: center; gap: 16px; margin-bottom: 20px; }
        .ev-day { font-family: var(--serif); font-weight: 500; font-size: 84px; line-height: .86; color: var(--forest); }
        .ev-my { text-align: left; font-family: var(--serif); font-size: 24px; line-height: 1.2; }
        .ev-my small { display: block; font-family: var(--sans); font-weight: 400; font-size: 14px; color: var(--gold-deep); margin-top: 4px; }
        .ev-row { display: flex; gap: 10px; justify-content: center; align-items: flex-start; font-size: 15px; margin-bottom: 8px; }
        .ev-row .ico { margin-top: 5px; color: var(--gold-deep); }
        .ev-row b { font-weight: 500; }
        .ev-row span { color: var(--muted); }
        .event .btn { margin-top: 16px; color: var(--forest); }
        .ev-sep { margin: 40px 0 34px; }

        /* ============ KISAH ============ */
        .tl { position: relative; text-align: left; padding-left: 38px; margin-top: 40px; }
        .tl::before, .tl::after { content: ''; position: absolute; left: 7px; top: 8px; bottom: 36px; width: 1px; }
        .tl::before { background: rgba(200,162,78,.22); }
        .tl::after { background: linear-gradient(var(--gold-hi), var(--gold)); transform-origin: top; transform: scaleY(var(--p, 0)); }
        .story { position: relative; padding-bottom: 42px; }
        .story::before { content: ''; position: absolute; left: -36px; top: 9px; width: 11px; height: 11px; border: 1px solid var(--gold); background: var(--forest); rotate: 45deg; scale: 0; transition: scale 1.6s var(--ease) .3s, background 1.6s ease .8s; }
        .story.in::before { scale: 1; background: var(--gold); }
        .story-year { display: block; font-family: var(--serif); font-style: italic; font-size: 17px; color: var(--gold); }
        .story h3 { font-family: var(--serif); font-weight: 500; font-size: 27px; line-height: 1.2; margin: 2px 0 8px; }
        .story p { color: var(--on-dark-2); font-size: 15.5px; }

        /* ============ GALERI ============ */
        .gal { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; padding-bottom: 34px; margin-top: 38px; }
        .shot { display: block; width: 100%; aspect-ratio: 3 / 4; padding: 0; border: 0; background: #d9cdbf; cursor: pointer; overflow: hidden; border-radius: 999px 999px 6px 6px; clip-path: inset(100% 0 0 0 round 999px 999px 6px 6px); transition: clip-path 2.6s var(--ease-io) var(--d, 0s); }
        .shot:nth-child(even) { translate: 0 34px; }
        .shot.in { clip-path: inset(0 round 999px 999px 6px 6px); }
        .shot img { width: 100%; height: 100%; object-fit: cover; scale: 1.35; transition: scale 3.6s var(--ease) var(--d, 0s); }
        .shot.in img { scale: 1; }
        .lb { position: fixed; inset: 0; z-index: 250; display: grid; place-items: center; background: rgba(10,16,12,.95); opacity: 0; visibility: hidden; transition: opacity 1s var(--ease), visibility 1s; }
        .lb.on { opacity: 1; visibility: visible; }
        .lb img { max-width: 92vw; max-height: 78vh; max-height: 78svh; object-fit: contain; scale: .94; transition: scale 1.6s var(--ease); }
        .lb.on img { scale: 1; }
        .lb-btn { position: absolute; display: grid; place-items: center; width: 46px; height: 46px; border: 1px solid rgba(200,162,78,.6); border-radius: 50%; background: none; color: var(--gold-hi); cursor: pointer; font-size: 20px; }
        .lb-close { top: 18px; right: 18px; }
        .lb-prev { left: 10px; bottom: 28px; }
        .lb-next { right: 10px; bottom: 28px; }

        /* ============ KADO ============ */
        .gift { padding: 28px 0; position: relative; }
        .gift + .gift::before { content: ''; position: absolute; top: 0; left: 18%; right: 18%; height: 1px; background: linear-gradient(90deg, transparent, var(--gold), transparent); }
        .gift-bank { font-family: var(--serif); font-style: italic; font-size: 22px; color: var(--gold-hi); }
        .gift-no { font-family: var(--serif); font-weight: 600; font-size: clamp(26px, calc(var(--u) * 8), 34px); letter-spacing: .08em; line-height: 1.2; margin: 4px 0 2px; overflow-wrap: anywhere; }
        .gift-an { font-size: 14px; color: var(--on-dark-2); margin-bottom: 16px; }
        .gift .btn { padding: 10px 22px; font-size: 13px; color: var(--on-dark); }

        /* ============ RSVP ============ */
        .note { margin: 0 0 28px; padding-left: 14px; border-left: 2px solid; text-align: left; font-size: 14px; }
        .note--ok { border-color: #2f7d5a; color: #1f5a40; }
        .note--err { border-color: #a8362e; color: #8a2a24; }
        .note ul { margin: 4px 0 0 18px; }
        .rsvp-form { text-align: left; margin-top: 36px; }
        .fld { display: block; border: 0; margin-bottom: 28px; min-width: 0; }
        .fld > label, .fld > legend { display: block; font-size: 13.5px; font-weight: 400; color: var(--muted); margin-bottom: 4px; padding: 0; }
        .fld input[type="text"], .fld input[type="number"], .fld textarea { width: 100%; padding: 8px 0 10px; border: 0; border-bottom: 1px solid rgba(43,29,23,.3); border-radius: 0; outline: 0; background: linear-gradient(var(--gold-deep), var(--gold-deep)) 50% 100% / 0 2px no-repeat; color: var(--ink); font: 400 17px var(--sans); transition: background-size 1s var(--ease); }
        .fld input:focus, .fld textarea:focus { background-size: 100% 2px; }
        .fld textarea { resize: vertical; min-height: 96px; line-height: 1.6; }
        .seg { display: flex; border-bottom: 1px solid rgba(43,29,23,.3); }
        .seg label { position: relative; flex: 1; text-align: center; cursor: pointer; }
        .seg input { position: absolute; opacity: 0; inset: 0; }
        .seg span { display: block; padding: 12px 2px 13px; font-size: 14.5px; color: var(--muted); transition: color .8s var(--ease); }
        .seg span::after { content: ''; position: absolute; left: 8%; right: 8%; bottom: 0; height: 2px; background: var(--gold-deep); scale: 0 1; transition: scale 1s var(--ease); }
        .seg input:checked + span { color: var(--ink); font-weight: 500; }
        .seg input:checked + span::after { scale: 1 1; }
        .seg input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: -2px; }
        .step { display: flex; align-items: center; gap: 12px; }
        .step button { display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid var(--gold-deep); border-radius: 50%; background: none; cursor: pointer; font-size: 18px; color: var(--gold-deep); }
        .step button:active { background: var(--gold-deep); color: #fff; }
        .fld .step input { width: 60px; text-align: center; background-image: none; -moz-appearance: textfield; appearance: textfield; }
        .step input::-webkit-outer-spin-button, .step input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        .rsvp-actions { display: flex; flex-direction: column; align-items: center; gap: 6px; margin-top: 10px; }

        /* ============ UCAPAN ============ */
        .wishes { max-height: min(500px, 66vh); overflow-y: auto; text-align: left; margin-top: 30px; padding: 18px 4px; -webkit-mask-image: linear-gradient(transparent, #000 7%, #000 93%, transparent); mask-image: linear-gradient(transparent, #000 7%, #000 93%, transparent); scrollbar-width: thin; scrollbar-color: rgba(200,162,78,.5) transparent; }
        .wish { padding: 18px 0; border-top: 1px solid rgba(200,162,78,.25); }
        .wish:first-child { border-top: 0; }
        .wish-head { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; }
        .wish-head b { font-family: var(--serif); font-weight: 600; font-size: 21px; color: var(--gold-hi); }
        .wish-head span { font-size: 12px; color: var(--on-dark-2); white-space: nowrap; }
        .wish p { font-size: 15px; color: var(--on-dark); margin-top: 2px; overflow-wrap: anywhere; }
        .empty { margin-top: 30px; color: var(--on-dark-2); }

        /* ============ PENUTUP ============ */
        .sec--end { padding-bottom: calc(var(--u) * 84); }
        .end-thanks { font-family: var(--script); font-size: clamp(52px, calc(var(--u) * 15), 74px); line-height: 1.1; color: var(--gold-deep); margin-bottom: 10px; }
        .end-names { font-family: var(--serif); font-style: italic; font-size: 26px; margin-top: 20px; }

        /* ============ KONTROL MENGAMBANG ============ */
        .audio { position: fixed; top: calc(14px + env(safe-area-inset-top)); right: max(14px, calc((100vw - 480px) / 2 + 14px)); z-index: 95; display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid var(--gold); border-radius: 50%; background: rgba(22,35,27,.82); backdrop-filter: blur(10px); color: var(--gold-hi); cursor: pointer; font-size: 19px; opacity: 0; translate: 0 -20px; transition: opacity 1.6s ease 3.4s, translate 1.6s var(--ease) 3.4s; }
        body.is-open .audio { opacity: 1; translate: 0 0; }
        .audio.on { animation: pulse 2.4s ease-out infinite; }
        .audio:not(.on)::after { content: ''; position: absolute; width: 26px; height: 1px; background: var(--gold-hi); rotate: -45deg; }
        .dock { position: fixed; left: 50%; bottom: calc(12px + env(safe-area-inset-bottom)); translate: -50% 170%; z-index: 90; display: flex; gap: 2px; padding: 5px; background: rgba(22,35,27,.86); backdrop-filter: blur(14px); border: 1px solid rgba(200,162,78,.55); border-radius: 999px; transition: translate 1.8s var(--ease) 3.4s; }
        body.is-open .dock { translate: -50% 0; }
        .dock a { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; color: var(--on-dark-2); font-size: 18px; transition: color .8s var(--ease), background .8s var(--ease); }
        .dock a.on { background: var(--gold); color: var(--forest); }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: .01ms !important; animation-delay: 0s !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; transition-delay: 0s !important; }
        }
    </style>
    <noscript>
        <style>
            .cover { display: none; } body.locked { overflow: auto; }
            [data-r], .c, .deco svg, .hl, .h-tag, .h-names .write, .h-amp, .h-date, .arch-photo, .shot, .cv-in { opacity: 1 !important; clip-path: none !important; filter: none !important; translate: none !important; transform: none !important; rotate: none !important; animation: none !important; }
            .ft { rotate: var(--a) !important; }
            .dock, .audio { display: none; }
        </style>
    </noscript>
</head>
<body class="locked" @if(session('success') || $errors->any()) data-skip @endif>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs><symbol id="o-feather" viewBox="0 0 60 210">
<path d="M30 210C27 165 34 130 30 84" fill="none" stroke="#c8a24e" stroke-width="1.6" stroke-linecap="round"/>
<path d="M30 4C56 22 60 64 30 98C0 64 4 22 30 4Z" fill="#1f6b58" stroke="#c8a24e" stroke-width=".9"/>
<g fill="none" stroke="#c8a24e" stroke-width=".7" opacity=".6" stroke-linecap="round"><path d="M30 52L7 30"/><path d="M30 52L4 50"/><path d="M30 52L8 70"/><path d="M30 52L15 86"/><path d="M30 52L53 30"/><path d="M30 52L56 50"/><path d="M30 52L52 70"/><path d="M30 52L45 86"/><path d="M30 52L20 12"/><path d="M30 52L40 12"/><path d="M30 52L30 6"/></g>
<path d="M30 12C48 28 51 60 30 90C9 60 12 28 30 12Z" fill="#2f9480" opacity=".55"/>
<ellipse cx="30" cy="50" rx="14" ry="19" fill="#c8a24e"/>
<ellipse cx="30" cy="50" rx="11" ry="15.5" fill="#123a31"/>
<ellipse cx="30" cy="50" rx="8.5" ry="12" fill="#2f9480"/>
<ellipse cx="30" cy="51" rx="5" ry="7.5" fill="#14414a"/>
<ellipse cx="28.2" cy="47.5" rx="1.6" ry="2.6" fill="#ecd9a0" opacity=".85"/>
</symbol><symbol id="o-sprig" viewBox="0 0 70 150"><path d="M35 148C28 110 44 80 34 40C32 28 36 16 40 6" fill="none" stroke="#2e5c45" stroke-width="1.6" stroke-linecap="round"/><path transform="translate(32 128) rotate(-40)" d="M0 0C6.5 -7.8 18.2 -7.8 26 0C18.2 7.8 6.5 7.8 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(33 128) rotate(-140)" d="M0 0C6.5 -7.8 18.2 -7.8 26 0C18.2 7.8 6.5 7.8 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(37 102) rotate(-30)" d="M0 0C6.0 -7.199999999999999 16.799999999999997 -7.199999999999999 24 0C16.799999999999997 7.199999999999999 6.0 7.199999999999999 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(35 100) rotate(-150)" d="M0 0C6.0 -7.199999999999999 16.799999999999997 -7.199999999999999 24 0C16.799999999999997 7.199999999999999 6.0 7.199999999999999 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(40 76) rotate(-30)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(36 74) rotate(-150)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(36 50) rotate(-35)" d="M0 0C4.75 -5.7 13.299999999999999 -5.7 19 0C13.299999999999999 5.7 4.75 5.7 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(34 48) rotate(-145)" d="M0 0C4.75 -5.7 13.299999999999999 -5.7 19 0C13.299999999999999 5.7 4.75 5.7 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(38 26) rotate(-60)" d="M0 0C3.75 -4.5 10.5 -4.5 15 0C10.5 4.5 3.75 4.5 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(38 26) rotate(-120)" d="M0 0C3.75 -4.5 10.5 -4.5 15 0C10.5 4.5 3.75 4.5 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".6"/><path transform="translate(40 6) rotate(-90)" d="M0 0C3.5 -4 9.799999999999999 -4 14 0C9.799999999999999 4 3.5 4 0 0Z" fill="#4d8a62"/></symbol><symbol id="o-rose" viewBox="0 0 100 100"><ellipse cx="50" cy="31.299999999999997" rx="21.08" ry="17.0" transform="rotate(0 50 50)" fill="#cf948f" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="31.299999999999997" rx="21.08" ry="17.0" transform="rotate(60 50 50)" fill="#cf948f" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="31.299999999999997" rx="21.08" ry="17.0" transform="rotate(120 50 50)" fill="#cf948f" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="31.299999999999997" rx="21.08" ry="17.0" transform="rotate(180 50 50)" fill="#cf948f" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="31.299999999999997" rx="21.08" ry="17.0" transform="rotate(240 50 50)" fill="#cf948f" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="31.299999999999997" rx="21.08" ry="17.0" transform="rotate(300 50 50)" fill="#cf948f" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="34.05" rx="17.98" ry="14.5" transform="rotate(36 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="34.05" rx="17.98" ry="14.5" transform="rotate(96 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="34.05" rx="17.98" ry="14.5" transform="rotate(156 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="34.05" rx="17.98" ry="14.5" transform="rotate(216 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="34.05" rx="17.98" ry="14.5" transform="rotate(276 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="34.05" rx="17.98" ry="14.5" transform="rotate(336 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="37.35" rx="14.26" ry="11.5" transform="rotate(0 50 50)" fill="#f6e3dc" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="37.35" rx="14.26" ry="11.5" transform="rotate(60 50 50)" fill="#f6e3dc" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="37.35" rx="14.26" ry="11.5" transform="rotate(120 50 50)" fill="#f6e3dc" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="37.35" rx="14.26" ry="11.5" transform="rotate(180 50 50)" fill="#f6e3dc" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="37.35" rx="14.26" ry="11.5" transform="rotate(240 50 50)" fill="#f6e3dc" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="37.35" rx="14.26" ry="11.5" transform="rotate(300 50 50)" fill="#f6e3dc" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="40.65" rx="10.54" ry="8.5" transform="rotate(36 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="40.65" rx="10.54" ry="8.5" transform="rotate(96 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="40.65" rx="10.54" ry="8.5" transform="rotate(156 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="40.65" rx="10.54" ry="8.5" transform="rotate(216 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="40.65" rx="10.54" ry="8.5" transform="rotate(276 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><ellipse cx="50" cy="40.65" rx="10.54" ry="8.5" transform="rotate(336 50 50)" fill="#e8c4bb" stroke="#cf948f" stroke-width=".7"/><path d="M50 50c0-5 5-7 8-4s1 9-4 10-11-3-10-10 8-13 15-11 12 9 10 16" fill="none" stroke="#cf948f" stroke-width="1.2" stroke-linecap="round"/></symbol><symbol id="o-garland" viewBox="0 0 390 110"><path d="M0 6Q195.0 170.5 390 6" fill="none" stroke="#2e5c45" stroke-width="1.8" stroke-linecap="round"/><path transform="translate(13.0 16.6) rotate(-9.8)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(13.0 16.6) rotate(86.2)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(26.0 26.5) rotate(-11.8)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(26.0 26.5) rotate(84.2)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(39.0 35.6) rotate(-14.0)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(39.0 35.6) rotate(82.0)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(52.0 44.0) rotate(-16.3)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(52.0 44.0) rotate(79.7)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(65.0 51.7) rotate(-18.6)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(65.0 51.7) rotate(77.4)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(78.0 58.6) rotate(-21.2)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(78.0 58.6) rotate(74.8)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(91.0 64.9) rotate(-23.8)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(91.0 64.9) rotate(72.2)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(104.0 70.3) rotate(-26.5)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(104.0 70.3) rotate(69.5)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(117.0 75.1) rotate(-29.4)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(117.0 75.1) rotate(66.6)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(130.0 79.1) rotate(-32.3)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(130.0 79.1) rotate(63.7)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(143.0 82.4) rotate(-35.3)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(143.0 82.4) rotate(60.7)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(156.0 85.0) rotate(-38.4)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(156.0 85.0) rotate(57.6)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(169.0 86.8) rotate(-41.6)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(169.0 86.8) rotate(54.4)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(182.0 87.9) rotate(-44.8)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(182.0 87.9) rotate(51.2)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(195.0 88.2) rotate(-48.0)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(195.0 88.2) rotate(48.0)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(208.0 87.9) rotate(-51.2)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(208.0 87.9) rotate(44.8)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(221.0 86.8) rotate(-54.4)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(221.0 86.8) rotate(41.6)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(234.0 85.0) rotate(-57.6)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(234.0 85.0) rotate(38.4)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(247.0 82.4) rotate(-60.7)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(247.0 82.4) rotate(35.3)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(260.0 79.1) rotate(-63.7)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(260.0 79.1) rotate(32.3)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(273.0 75.1) rotate(-66.6)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(273.0 75.1) rotate(29.4)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(286.0 70.3) rotate(-69.5)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(286.0 70.3) rotate(26.5)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(299.0 64.9) rotate(-72.2)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(299.0 64.9) rotate(23.8)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(312.0 58.6) rotate(-74.8)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(312.0 58.6) rotate(21.2)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(325.0 51.7) rotate(-77.4)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(325.0 51.7) rotate(18.6)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(338.0 44.0) rotate(-79.7)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(338.0 44.0) rotate(16.3)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(351.0 35.6) rotate(-82.0)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(351.0 35.6) rotate(14.0)" d="M0 0C7.0 -8.4 19.599999999999998 -8.4 28 0C19.599999999999998 8.4 7.0 8.4 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(364.0 26.5) rotate(-84.2)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(364.0 26.5) rotate(11.8)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#4d8a62" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(377.0 16.6) rotate(-86.2)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><path transform="translate(377.0 16.6) rotate(9.8)" d="M0 0C5.5 -6.6 15.399999999999999 -6.6 22 0C15.399999999999999 6.6 5.5 6.6 0 0Z" fill="#2e5c45" stroke="#2e5c45" stroke-width=".5"/><use href="#o-rose" x="39.6" y="30.6" width="30" height="30"/><use href="#o-rose" x="105.8" y="58.6" width="38" height="38"/><use href="#o-rose" x="170.0" y="63.2" width="50" height="50"/><use href="#o-rose" x="246.2" y="58.6" width="38" height="38"/><use href="#o-rose" x="320.4" y="30.6" width="30" height="30"/><circle cx="89.7" cy="68.3" r="3" fill="#c8a24e"/><circle cx="89.7" cy="68.3" r="1.2" fill="#ecd9a0"/><circle cx="159.9" cy="89.6" r="3" fill="#c8a24e"/><circle cx="159.9" cy="89.6" r="1.2" fill="#ecd9a0"/><circle cx="230.1" cy="89.6" r="3" fill="#c8a24e"/><circle cx="230.1" cy="89.6" r="1.2" fill="#ecd9a0"/><circle cx="300.3" cy="68.3" r="3" fill="#c8a24e"/><circle cx="300.3" cy="68.3" r="1.2" fill="#ecd9a0"/></symbol><symbol id="o-corner" viewBox="0 0 120 120">
<g fill="none" stroke="#c8a24e" stroke-width="1.2" stroke-linecap="round">
<path d="M3 117V46C3 22 22 3 46 3H117"/>
<path d="M13 117V50C13 29 29 13 50 13H117" opacity=".55"/>
<path d="M30 30c0-9 11-12 16-5s-1 15-10 14-14-9-11-19 12-16 24-13"/>
<path d="M46 3c8 8 20 8 28 2M3 46c8 8 8 20 2 28" />
<path d="M62 13c6 7 14 8 22 4M13 62c7 6 8 14 4 22" opacity=".7"/>
</g>
<g fill="#c8a24e"><circle cx="30" cy="30" r="2.4"/><circle cx="90" cy="3" r="2"/><circle cx="3" cy="90" r="2"/><circle cx="104" cy="13" r="1.4"/><circle cx="13" cy="104" r="1.4"/></g>
</symbol></defs></svg>

    <!-- COVER: pintu yang membuka -->
    <div id="cover" class="cover" role="dialog" aria-label="Sampul undangan">
        <div class="door door-l">
            <svg class="door-garland" viewBox="0 0 390 110" aria-hidden="true"><use href="#o-garland"/></svg>
            <div class="door-fan">{!! $fanSvg() !!}</div>
        </div>
        <div class="door door-r">
            <svg class="door-garland" viewBox="0 0 390 110" aria-hidden="true"><use href="#o-garland"/></svg>
            <div class="door-fan">{!! $fanSvg() !!}</div>
        </div>
        <div class="cover-body">
            <div class="cv-arch">
                <svg viewBox="0 0 300 470" preserveAspectRatio="none" aria-hidden="true">
                    <path pathLength="1" d="M6 464V150A144 144 0 0 1 294 150V464"/>
                    <path pathLength="1" d="M20 464V152A130 130 0 0 1 280 152V464"/>
                </svg>
                <p class="cv-sub cv-in" style="--k:0">Undangan pernikahan</p>
                <h1 class="cv-names cv-in" style="--k:1">{{ $p }}<i>&amp;</i>{{ $w }}</h1>
                <p class="cv-to cv-in" style="--k:2">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                <p class="cv-guest cv-in" style="--k:3">{{ $namaTamu ?? 'Tamu Undangan' }}</p>
                <button type="button" class="btn cv-in" style="--k:4" id="btn-open">{!! $i('mail') !!} Buka undangan</button>
            </div>
        </div>
    </div>

    <audio id="bg-music" loop preload="none">
        <source src="https://www.bensound.com/bensound-music/bensound-tenderness.mp3" type="audio/mpeg">
    </audio>
    <button type="button" class="audio" id="audio-control" aria-label="Putar atau jeda musik" aria-pressed="false">{!! $i('music') !!}</button>

    <nav class="dock" aria-label="Navigasi bagian">
        @foreach($nav as $n)
            <a href="#{{ $n[0] }}" aria-label="{{ $n[1] }}" title="{{ $n[1] }}">{!! $i($n[2]) !!}</a>
        @endforeach
    </nav>

    <main class="app">
        <!-- HERO -->
        <section id="home" class="hero" aria-label="Sampul">
            <div class="hero-clip">
                <div class="frame">
                    <div class="g" data-hg=".38">
                        <div class="hl hl-bg"><img src="{{ $a('01-latar-kertas-blush.png') }}" alt=""></div>
                        <div class="hl hl-gate"><img src="{{ $a('02-gerbang-kolom-emas.png') }}" alt=""></div>
                    </div>
                    <div class="g" data-hg=".2">
                        <div class="hl hl-leafL"><img src="{{ $a('07-dedaunan-hijau-samping.png') }}" alt=""></div>
                        <div class="hl hl-leafR"><img src="{{ $a('07-dedaunan-hijau-samping.png') }}" alt=""></div>
                        <div class="hl hl-roses"><img src="{{ $a('04-rangkaian-mawar-samping.png') }}" alt=""></div>
                        <div class="hl hl-chan"><img src="{{ $a('03-lampu-gantung.png') }}" alt=""></div>
                        <div class="hl hl-garden"><img src="{{ $a('06-taman-bunga-bawah.png') }}" alt=""></div>
                    </div>
                    <div class="g" data-hg=".08">
                        <div class="hl hl-birdL"><img src="{{ $a('08-merak-kiri.png') }}" alt=""></div>
                        <div class="hl hl-birdR"><img src="{{ $a('09-merak-kanan.png') }}" alt=""></div>
                    </div>
                    <div class="g g-text" data-hg="0">
                        <div class="hero-text">
                            <p class="h-tag">The Wedding of</p>
                            <h2 class="h-names" aria-label="{{ $p }} dan {{ $w }}">
                                <span class="write">{{ $p }}</span>
                                <span class="h-amp">&amp;</span>
                                <span class="write">{{ $w }}</span>
                            </h2>
                            @if($acaraPertama)
                                <p class="h-date">{{ $tz($acaraPertama->tanggal_waktu, 'j F Y') }}</p>
                            @endif
                            <span class="h-scroll" aria-hidden="true"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="edge edge--bot"></div>
        </section>

        <!-- SALAM -->
        <section class="sec sec--paper vined" id="salam">
            <div class="decor" aria-hidden="true">
                {!! $deco('garland', 100, '', '', '.04') !!}
                {!! $deco('sprig', 17, 'b0 l0', 'left:calc(var(--u)*10)', '.08') !!}
                {!! $deco('sprig', 17, 'b0 r0 fx', 'right:calc(var(--u)*10)', '.08') !!}
            </div>
            <div class="wrap">
                {!! $flo !!}
                <h2 class="title" data-split>Undangan Pernikahan</h2>
                <p class="lead" data-r="fade" style="--d:.5s; margin-top: 18px;">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
                <div class="qr" data-r="fade" style="--d:.3s">
                    <i></i><i></i><i></i><i></i>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&amp;data={{ urlencode(request()->url()) }}" alt="Kode QR untuk check-in">
                    <p class="qr-cap">Scan untuk check-in</p>
                </div>
            </div>
        </section>

        <!-- MEMPELAI -->
        <section class="sec sec--dark" id="mempelai">
            <div class="edge edge--top"></div>
            <div class="decor" aria-hidden="true">
                {!! $deco('corner', 26, 't0 l0', '', '.04') !!}
                {!! $deco('corner', 26, 't0 r0 fx', '', '.04') !!}
                {!! $deco('fan', 44, 'b0', 'left:calc(var(--u)*-6)', '.04') !!}
                {!! $deco('fan', 44, 'b0 fx', 'right:calc(var(--u)*-6)', '.04') !!}
            </div>
            <div class="wrap">
                <h2 class="title" data-split>Mempelai</h2>
                {!! $flo !!}
                @if($invitation->foto_utama)
                    <div class="arch" data-r="arch">
                        <div class="arch-photo"><img src="{{ asset('storage/' . $invitation->foto_utama) }}" alt="Foto {{ $p }} dan {{ $w }}"></div>
                    </div>
                @endif
                <div>
                    <h3 class="person-name" data-r="write">{{ $invitation->nama_lengkap_pria }}</h3>
                    @if($invitation->nama_ortu_pria)
                        <p class="person-ortu" data-r="fade" style="--d:1.2s">Putra dari {{ $invitation->nama_ortu_pria }}</p>
                    @endif
                </div>
                <div class="amp" data-r="amp">&amp;</div>
                <div>
                    <h3 class="person-name" data-r="write">{{ $invitation->nama_lengkap_wanita }}</h3>
                    @if($invitation->nama_ortu_wanita)
                        <p class="person-ortu" data-r="fade" style="--d:1.2s">Putri dari {{ $invitation->nama_ortu_wanita }}</p>
                    @endif
                </div>
            </div>
            <div class="edge edge--bot"></div>
        </section>

        <!-- ACARA -->
        @if($hasEvents && $events->count() > 0)
            <section class="sec sec--paper" id="acara">
                <div class="decor" aria-hidden="true">
                    {!! $deco('garland', 100, '', '', '.04') !!}
                    {!! $deco('corner', 26, 'b0 l0 fy', '', '.04') !!}
                    {!! $deco('corner', 26, 'b0 r0 fxy', '', '.04') !!}
                </div>
                <div class="wrap">
                    <h2 class="title" data-split>Jadwal Acara</h2>
                    {!! $flo !!}
                    @foreach($events as $ev)
                        @if(!$loop->first)<div class="ev-sep">{!! $flo !!}</div>@endif
                        <article class="event" data-r="wipe">
                            <h3 class="ev-name">{{ $ev->nama_acara }}</h3>
                            <div class="ev-date">
                                <span class="ev-day">{{ $tz($ev->tanggal_waktu, 'j') }}</span>
                                <span class="ev-my">{{ $tz($ev->tanggal_waktu, 'F Y') }}<small>{{ $tz($ev->tanggal_waktu, 'l') }}</small></span>
                            </div>
                            <p class="ev-row">{!! $i('clock') !!}<span><b>{{ $tz($ev->tanggal_waktu, 'H.i') }} WIB</b></span></p>
                            <p class="ev-row">{!! $i('pin') !!}<span><b>{{ $ev->lokasi_nama }}</b><br>{{ $ev->lokasi_alamat }}</span></p>
                            @if($ev->google_maps_link)
                                <a href="{{ $ev->google_maps_link }}" target="_blank" rel="noopener" class="btn">{!! $i('route') !!} Buka Google Maps</a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- KISAH CINTA -->
        @if($hasLoveStory && $invitation->loveStories->count() > 0)
            <section class="sec sec--dark vined" id="cerita">
                <div class="edge edge--top"></div>
                <div class="decor" aria-hidden="true">
                    {!! $deco('garland', 100, '', '', '.04') !!}
                    {!! $deco('fan', 40, 'b0', 'left:calc(var(--u)*-8)', '.04') !!}
                    {!! $deco('fan', 40, 'b0 fx', 'right:calc(var(--u)*-8)', '.04') !!}
                </div>
                <div class="wrap">
                    <h2 class="title" data-split>Kisah Cinta</h2>
                    {!! $flo !!}
                    <div class="tl">
                        @foreach($invitation->loveStories as $story)
                            <div class="story" data-r="wipe">
                                @if($story->tahun)<span class="story-year">{{ $story->tahun }}</span>@endif
                                <h3>{{ $story->judul }}</h3>
                                <p>{{ $story->deskripsi }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="edge edge--bot"></div>
            </section>
        @endif

        <!-- GALERI -->
        @if($hasGallery && $invitation->galleries->count() > 0)
            <section class="sec sec--paper" id="galeri">
                <div class="decor" aria-hidden="true">
                    {!! $deco('corner', 26, 't0 l0', '', '.04') !!}
                    {!! $deco('corner', 26, 't0 r0 fx', '', '.04') !!}
                    {!! $deco('sprig', 17, 'b0 l0', 'left:calc(var(--u)*10)', '.08') !!}
                    {!! $deco('sprig', 17, 'b0 r0 fx', 'right:calc(var(--u)*10)', '.08') !!}
                </div>
                <div class="wrap">
                    <h2 class="title" data-split>Galeri Foto</h2>
                    {!! $flo !!}
                    <div class="gal" data-stagger>
                        @foreach($invitation->galleries as $gal)
                            <button type="button" class="shot" data-r="arch" data-full="{{ asset('storage/' . $gal->foto_url) }}" aria-label="Perbesar foto">
                                <img src="{{ asset('storage/' . $gal->foto_url) }}" alt="Foto galeri" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </div>
            </section>
            <div class="lb" role="dialog" aria-label="Pratinjau foto">
                <button type="button" class="lb-btn lb-close" data-close aria-label="Tutup">{!! $i('close') !!}</button>
                <button type="button" class="lb-btn lb-prev" data-prev aria-label="Foto sebelumnya">{!! $i('prev') !!}</button>
                <img src="" alt="">
                <button type="button" class="lb-btn lb-next" data-next aria-label="Foto berikutnya">{!! $i('next') !!}</button>
            </div>
        @endif

        <!-- KADO DIGITAL -->
        @if($hasDigitalWallet && $invitation->digitalWallets->count() > 0)
            <section class="sec sec--dark" id="kado">
                <div class="edge edge--top"></div>
                <div class="decor" aria-hidden="true">
                    {!! $deco('garland', 100, '', '', '.04') !!}
                    {!! $deco('fan', 44, 'b0', 'left:calc(var(--u)*-6)', '.04') !!}
                    {!! $deco('fan', 44, 'b0 fx', 'right:calc(var(--u)*-6)', '.04') !!}
                </div>
                <div class="wrap">
                    <h2 class="title" data-split>Kado Digital</h2>
                    {!! $flo !!}
                    <p class="lead" data-r="fade">Doa restu Anda merupakan karunia yang sangat berarti bagi kami.</p>
                    <div style="margin-top: 24px" data-stagger>
                        @foreach($invitation->digitalWallets as $wallet)
                            <div class="gift" data-r="fade">
                                <p class="gift-bank">{{ $wallet->penyedia }}</p>
                                <p class="gift-no">{{ $wallet->no_rekening }}</p>
                                <p class="gift-an">A.n. {{ $wallet->nama_pemilik }}</p>
                                <button type="button" class="btn" data-copy="{{ $wallet->no_rekening }}">{!! $i('copy') !!}<span>Salin nomor</span></button>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="edge edge--bot"></div>
            </section>
        @endif

        @if($hasRsvp)
        <!-- RSVP -->
        <section class="sec sec--paper vined" id="rsvp">
            <div class="decor" aria-hidden="true">
                {!! $deco('corner', 26, 't0 l0', '', '.04') !!}
                {!! $deco('corner', 26, 't0 r0 fx', '', '.04') !!}
                {!! $deco('sprig', 17, 'b0 l0', 'left:calc(var(--u)*10)', '.08') !!}
                {!! $deco('sprig', 17, 'b0 r0 fx', 'right:calc(var(--u)*10)', '.08') !!}
            </div>
            <div class="wrap">
                <h2 class="title" data-split>Konfirmasi Kehadiran</h2>
                {!! $flo !!}

                @if(session('success'))
                    <p class="note note--ok" role="status">{{ session('success') }}</p>
                @endif
                @if($errors->any())
                    <div class="note note--err" role="alert">
                        <b>Formulir belum bisa dikirim. Periksa isian berikut:</b>
                        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form class="rsvp-form" action="{{ route('invitation.interaction', $invitation->slug) }}" method="POST">
                    @csrf
                    <div class="fld" data-r="fade">
                        <label for="f-nama">Nama tamu</label>
                        <input id="f-nama" type="text" name="nama" value="{{ old('nama', $namaTamu ?? '') }}" required placeholder="Contoh: Budi Santoso" autocomplete="name">
                    </div>
                    <fieldset class="fld" data-r="fade">
                        <legend>Kehadiran</legend>
                        <div class="seg">
                            @foreach(['hadir' => 'Hadir', 'tidak_hadir' => 'Tidak hadir', 'ragu' => 'Masih ragu'] as $val => $lab)
                                <label><input type="radio" name="kehadiran" value="{{ $val }}" {{ old('kehadiran', 'hadir') === $val ? 'checked' : '' }} required><span>{{ $lab }}</span></label>
                            @endforeach
                        </div>
                    </fieldset>
                    <div class="fld" data-r="fade">
                        <label for="f-pax">Jumlah tamu</label>
                        <div class="step">
                            <button type="button" data-step="-1" aria-label="Kurangi jumlah tamu">{!! $i('minus') !!}</button>
                            <input id="f-pax" type="number" name="jumlah_pax" value="{{ old('jumlah_pax', 1) }}" min="1" required inputmode="numeric">
                            <button type="button" data-step="1" aria-label="Tambah jumlah tamu">{!! $i('plus') !!}</button>
                        </div>
                    </div>
                    <div class="fld" data-r="fade">
                        <label for="f-pesan">Ucapan dan doa</label>
                        <textarea id="f-pesan" name="pesan" rows="3" required placeholder="Tuliskan doa atau ucapan Anda">{{ old('pesan') }}</textarea>
                    </div>
                    <div class="rsvp-actions" data-r="fade">
                        <button type="submit" class="btn btn--ink">{!! $i('send') !!} Kirim konfirmasi dan ucapan</button>
                        <button type="button" class="btn btn--text" id="btn-share">{!! $i('share') !!} Bagikan undangan</button>
                    </div>
                </form>
            </div>
        </section>
        @endif

        @if($hasWishes)
        <!-- DAFTAR UCAPAN -->
        <section class="sec sec--dark vined" id="ucapan">
            <div class="edge edge--top"></div>
            <div class="decor" aria-hidden="true">
                {!! $deco('corner', 26, 't0 l0', '', '.04') !!}
                {!! $deco('corner', 26, 't0 r0 fx', '', '.04') !!}
                {!! $deco('corner', 26, 'b0 l0 fy', '', '.04') !!}
                {!! $deco('corner', 26, 'b0 r0 fxy', '', '.04') !!}
            </div>
            <div class="wrap">
                <h2 class="title" data-split>Ucapan dan Doa</h2>
                {!! $flo !!}
                @if($wishes->count())
                    <p class="small" data-r="fade">{{ $wishes->count() }} ucapan dari para tamu</p>
                    <div class="wishes" data-r="fade" tabindex="0" aria-label="Daftar ucapan tamu">
                        @foreach($wishes as $wish)
                            <div class="wish">
                                <div class="wish-head"><b>{{ $wish->nama }}</b><span>{{ $wish->created_at->diffForHumans() }}</span></div>
                                <p>{{ $wish->pesan }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="empty" data-r="fade">Belum ada ucapan.{{ $hasRsvp ? ' Kirim ucapan Anda lewat formulir konfirmasi di atas.' : '' }}</p>
                @endif
            </div>
            <div class="edge edge--bot"></div>
        </section>
        @endif

        <!-- PENUTUP -->
        <section class="sec sec--paper sec--end">
            <div class="decor" aria-hidden="true">
                {!! $deco('garland', 100, '', '', '.04') !!}
                {!! $deco('fan', 88, 'b0', 'left:50%;margin-left:calc(var(--u)*-44)', '.03') !!}
            </div>
            <div class="wrap">
                {!! $flo !!}
                <p class="end-thanks" data-r="write">Terima kasih</p>
                <p class="lead" data-r="fade" style="--d:.6s">Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami ucapkan terima kasih.</p>
                <p class="end-names" data-r="fade" style="--d:1s">{{ $p }} &amp; {{ $w }}</p>
            </div>
        </section>
    </main>

    <script>
    (function () {
        var doc = document, body = doc.body;
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
        window.scrollTo(0, 0);

        /* Pecah judul menjadi huruf agar muncul satu per satu */
        doc.querySelectorAll('[data-split]').forEach(function (el) {
            var text = el.textContent.trim(), n = 0;
            el.setAttribute('aria-label', text);
            el.textContent = '';
            text.split(/\s+/).forEach(function (word, wi, arr) {
                var w = doc.createElement('span');
                w.className = 'w'; w.setAttribute('aria-hidden', 'true');
                Array.from(word).forEach(function (ch) {
                    var c = doc.createElement('span');
                    c.className = 'c'; c.style.setProperty('--i', n++); c.textContent = ch;
                    w.appendChild(c);
                });
                el.appendChild(w);
                if (wi < arr.length - 1) el.appendChild(doc.createTextNode(' '));
            });
            el.setAttribute('data-r', 'split');
        });
        doc.querySelectorAll('[data-stagger]').forEach(function (g) {
            Array.prototype.forEach.call(g.children, function (c, i) {
                c.style.setProperty('--d', (i * 0.4) + 's');
                if (!c.getAttribute('data-r')) c.setAttribute('data-r', 'wipe');
            });
        });

        function watch(selector, threshold, margin) {
            var els = doc.querySelectorAll(selector);
            if (reduce || !('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
            var io = new IntersectionObserver(function (es) {
                es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
            }, { threshold: threshold, rootMargin: margin });
            els.forEach(function (e) { io.observe(e); });
        }
        watch('[data-r]', 0, '0px 0px -4% 0px');
        watch('.deco', 0.1, '0px 0px -4% 0px');
        watch('.vined', 0.05, '0px');

        /* Parallax halus, garis waktu, dan hero memudar saat digulir */
        var pars = Array.prototype.map.call(doc.querySelectorAll('[data-par]'), function (el) {
            return { el: el, k: parseFloat(el.getAttribute('data-par')) || 0, sec: el.closest('section') };
        }).filter(function (p) { return p.k; });
        var heroG = Array.prototype.slice.call(doc.querySelectorAll('[data-hg]'));
        var hero = doc.getElementById('home'), tl = doc.querySelector('.tl'), ticking = false;
        function update() {
            ticking = false;
            var vh = window.innerHeight, y = window.scrollY;
            if (!reduce) {
                pars.forEach(function (p) {
                    var r = p.sec.getBoundingClientRect();
                    if (r.bottom < -300 || r.top > vh + 300) return;
                    p.el.style.setProperty('--py', (-(r.top + r.height / 2 - vh / 2) * p.k).toFixed(1) + 'px');
                });
                if (hero && y < hero.offsetHeight * 1.2) {
                    heroG.forEach(function (g) { g.style.setProperty('--py', (y * parseFloat(g.getAttribute('data-hg'))).toFixed(1) + 'px'); });
                    hero.style.setProperty('--fade', Math.max(0, 1 - y / (hero.offsetHeight * 0.55)).toFixed(3));
                }
            }
            doc.querySelectorAll('[data-r]:not(.in)').forEach(function (e) {
                var r = e.getBoundingClientRect();
                if (r.top < vh && r.bottom > 0) e.classList.add('in');
            });
            if (tl) {
                var r2 = tl.getBoundingClientRect();
                tl.style.setProperty('--p', Math.min(1, Math.max(0, (vh * 0.65 - r2.top) / r2.height)).toFixed(3));
            }
        }
        function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll);

        /* Penanda bagian aktif di dock */
        var links = Array.prototype.slice.call(doc.querySelectorAll('.dock a'));
        if ('IntersectionObserver' in window) {
            var nio = new IntersectionObserver(function (es) {
                es.forEach(function (e) {
                    if (e.isIntersecting) links.forEach(function (a) { a.classList.toggle('on', a.getAttribute('href') === '#' + e.target.id); });
                });
            }, { rootMargin: '-45% 0px -50% 0px' });
            links.forEach(function (a) { var s = doc.querySelector(a.getAttribute('href')); if (s) nio.observe(s); });
        }

        /* Musik */
        var audio = doc.getElementById('bg-music'), ab = doc.getElementById('audio-control');
        function setPlay(on) { ab.classList.toggle('on', on); ab.setAttribute('aria-pressed', on ? 'true' : 'false'); }
        ab.addEventListener('click', function () {
            if (audio.paused) { audio.play().then(function () { setPlay(true); }).catch(function () {}); }
            else { audio.pause(); setPlay(false); }
        });

        /* Membuka sampul */
        var cover = doc.getElementById('cover'), opened = false;
        function openInvitation(instant) {
            if (opened) return; opened = true;
            if (instant) {
                cover.remove(); body.classList.remove('locked'); body.classList.add('is-open');
                var r = doc.getElementById('rsvp'); if (r) r.scrollIntoView();
                return;
            }
            cover.classList.add('leaving');
            audio.play().then(function () { setPlay(true); }).catch(function () {});
            setTimeout(function () { body.classList.add('is-open'); cover.classList.add('open'); }, 1000);
            setTimeout(function () { cover.remove(); body.classList.remove('locked'); onScroll(); }, 3800);
        }
        doc.getElementById('btn-open').addEventListener('click', function () { openInvitation(false); });
        if (body.hasAttribute('data-skip')) openInvitation(true);

        /* Bagikan */
        var share = doc.getElementById('btn-share');
        if (share) share.addEventListener('click', function () {
            var data = { title: @json('Undangan Pernikahan ' . $p . ' & ' . $w), text: 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.', url: location.href };
            if (navigator.share) { navigator.share(data).catch(function () {}); }
            else if (navigator.clipboard) { navigator.clipboard.writeText(location.href).then(function () { share.lastChild.textContent = ' Tautan tersalin'; }); }
        });

        /* Salin nomor rekening */
        doc.querySelectorAll('[data-copy]').forEach(function (b) {
            b.addEventListener('click', function () {
                var label = b.querySelector('span'), old = label.textContent;
                function done() { label.textContent = 'Tersalin'; setTimeout(function () { label.textContent = old; }, 2200); }
                if (navigator.clipboard) navigator.clipboard.writeText(b.getAttribute('data-copy')).then(done);
                else {
                    var t = doc.createElement('textarea'); t.value = b.getAttribute('data-copy'); doc.body.appendChild(t); t.select();
                    try { doc.execCommand('copy'); done(); } catch (e) {} t.remove();
                }
            });
        });

        /* Jumlah tamu */
        doc.querySelectorAll('[data-step]').forEach(function (b) {
            b.addEventListener('click', function () {
                var input = doc.getElementById('f-pax');
                input.value = Math.max(1, (parseInt(input.value, 10) || 1) + parseInt(b.getAttribute('data-step'), 10));
            });
        });

        /* Pratinjau galeri */
        var shots = Array.prototype.slice.call(doc.querySelectorAll('.shot')), lb = doc.querySelector('.lb');
        if (lb && shots.length) {
            var lbImg = lb.querySelector('img'), cur = 0;
            var show = function (i) { cur = (i + shots.length) % shots.length; lbImg.src = shots[cur].getAttribute('data-full'); };
            shots.forEach(function (s, i) { s.addEventListener('click', function () { show(i); lb.classList.add('on'); }); });
            lb.addEventListener('click', function (e) {
                if (e.target.closest('[data-prev]')) show(cur - 1);
                else if (e.target.closest('[data-next]')) show(cur + 1);
                else if (e.target === lb || e.target.closest('[data-close]')) lb.classList.remove('on');
            });
            doc.addEventListener('keydown', function (e) {
                if (!lb.classList.contains('on')) return;
                if (e.key === 'Escape') lb.classList.remove('on');
                if (e.key === 'ArrowLeft') show(cur - 1);
                if (e.key === 'ArrowRight') show(cur + 1);
            });
        }

        update();
    })();
    </script>
</body>
</html>