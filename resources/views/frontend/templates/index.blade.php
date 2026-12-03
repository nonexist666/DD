<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan: {{ $invitation->nama_panggilan_pria }} & {{ $invitation->nama_panggilan_wanita }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #261a15;
            --accent: #d9b89b;
            --gold: #c5a059;
            --bg-sage: #2c3830;
            --surface: rgba(255, 255, 255, 0.94);
            --text: #261a15;
            --muted: #6b5b53;
            --border: rgba(197, 160, 89, 0.4);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #2c3830;
            background-image: url("{{ asset('img/template/Merak Hijau/01-latar-kertas-blush.png') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text);
            line-height: 1.6;
            padding: 0 16px 80px 16px;
            overflow-x: hidden;
        }

        /* Custom Cursor (Desktop) */
        @media (pointer: fine) {
            body { cursor: default; }
            .custom-cursor {
                position: fixed;
                width: 32px;
                height: 32px;
                border: 2px solid var(--gold);
                border-radius: 50%;
                pointer-events: none;
                transform: translate(-50%, -50%);
                transition: transform 0.1s ease, width 0.2s ease, height 0.2s ease;
                z-index: 99999;
                background: rgba(197, 160, 89, 0.15);
            }
            .custom-cursor-dot {
                position: fixed;
                width: 8px;
                height: 8px;
                background-color: var(--gold);
                border-radius: 50%;
                pointer-events: none;
                transform: translate(-50%, -50%);
                z-index: 100000;
            }
        }

        /* Loading Screen / Cover Pembuka */
        #loading-screen {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #261a15 0%, #1b120f 100%);
            background-image: url("{{ asset('img/template/Merak Hijau/01-latar-kertas-blush.png') }}");
            background-size: cover;
            background-position: center;
            z-index: 99998;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            transition: opacity 1s ease, visibility 1s ease;
        }
        #loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }
        .cover-box {
            background: rgba(38, 26, 21, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 2px solid var(--gold);
            border-radius: 20px;
            padding: 48px 32px;
            text-align: center;
            max-width: 480px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            animation: fadeInUp 1.2s ease forwards;
        }
        .cover-box h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 38px;
            color: #ffffff;
            margin-bottom: 12px;
        }
        .cover-box p {
            color: #cbd5e1;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .guest-badge {
            background: rgba(197, 160, 89, 0.2);
            border: 1px solid var(--gold);
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
        }
        .guest-badge span {
            display: block;
            font-size: 11px;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .guest-badge h4 {
            font-size: 18px;
            color: #ffffff;
            font-weight: 700;
        }
        .btn-open {
            background: var(--gold);
            color: #261a15;
            border: none;
            padding: 14px 28px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(197, 160, 89, 0.4);
        }
        .btn-open:hover {
            background: #d4b26f;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(197, 160, 89, 0.6);
        }

        /* Floating Music & Navigation Bar */
        .floating-audio-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 50px;
            height: 50px;
            background: var(--primary);
            border: 2px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            cursor: pointer;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
        }
        .floating-audio-btn.rotating {
            animation: spinCD 4s linear infinite;
        }
        @keyframes spinCD {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Bottom Floating Navbar */
        .floating-nav {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(38, 26, 21, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid var(--gold);
            padding: 8px 16px;
            border-radius: 30px;
            display: flex;
            gap: 16px;
            z-index: 998;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        .floating-nav a {
            color: #f5f0eb;
            font-size: 12px;
            text-decoration: none;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 20px;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .floating-nav a:hover {
            background: var(--gold);
            color: #261a15;
        }

        .invitation-wrapper {
            max-width: 680px;
            margin: 0 auto;
            position: relative;
            background: rgba(245, 240, 235, 0.88);
            background-image: url("{{ asset('img/template/Merak Hijau/01-latar-kertas-blush.png') }}");
            border-radius: 20px;
            border: 2px solid var(--gold);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            padding: 40px 24px 80px 24px;
            margin-top: 24px;
        }

        .header-chd {
            text-align: center;
            position: relative;
            margin-bottom: 20px;
            animation: floatChandelier 5s ease-in-out infinite;
        }
        .header-chd img {
            width: 120px;
            height: auto;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.2));
        }

        .card {
            background: var(--surface);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            padding: 36px 28px;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px rgba(38, 26, 21, 0.08);
            margin-bottom: 28px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        h1, h2, h3, h4, .serif {
            font-family: 'Cormorant Garamond', serif;
        }

        .hero-img {
            width: 190px;
            height: 190px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--gold);
            margin: 0 auto 24px auto;
            display: block;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            animation: pulseGlow 4s ease-in-out infinite;
        }

        .couple-names {
            font-size: 42px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 15px;
            color: var(--muted);
            margin-bottom: 24px;
            font-style: italic;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 20px;
            border-bottom: 2px solid var(--gold);
            display: inline-block;
            padding-bottom: 6px;
        }

        .mempelai-box { margin-bottom: 24px; }
        .mempelai-box h3 { font-size: 24px; color: var(--primary); margin-bottom: 4px; font-weight: 700; }
        .mempelai-box p { font-size: 14px; color: var(--muted); }

        .event-card {
            background: #faf6f0;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 18px;
            text-align: left;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .event-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(197, 160, 89, 0.2);
        }
        .event-card h4 { font-size: 22px; color: var(--primary); margin-bottom: 10px; font-weight: 700; }
        .event-card p { font-size: 14px; color: var(--muted); margin-bottom: 6px; }

        .map-btn {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            margin-top: 12px;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .map-btn:hover {
            background: var(--gold);
            color: #261a15;
            transform: scale(1.03);
        }

        .story-item {
            border-left: 3px solid var(--gold);
            padding-left: 18px;
            text-align: left;
            margin-bottom: 24px;
        }
        .story-item h5 { font-size: 20px; color: var(--primary); margin-bottom: 2px; }
        .story-item span { font-size: 12px; font-weight: 700; color: var(--gold); display: block; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; }
        .story-item p { font-size: 14px; color: var(--muted); }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-top: 18px;
        }
        .gallery-grid img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border);
            transition: transform 0.4s ease;
        }
        .gallery-grid img:hover {
            transform: scale(1.04);
        }

        .wallet-card {
            background: #faf6f0;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 14px;
            text-align: left;
        }
        .wallet-card b { color: var(--primary); font-size: 16px; }
        .wallet-card p { font-size: 14px; color: var(--muted); margin-top: 4px; }

        .form-group { margin-bottom: 18px; text-align: left; }
        label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: var(--primary); }
        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
            font-family: 'Montserrat', sans-serif;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.2);
        }

        button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            width: 100%;
            font-size: 15px;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        button:hover {
            background: var(--gold);
            color: #261a15;
            transform: translateY(-2px);
        }

        .alert { background: #d1fae5; color: #065f46; padding: 14px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        
        .wish-item {
            background: #faf6f0;
            border: 1px solid var(--border);
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 14px;
            text-align: left;
            font-size: 14px;
        }
        .wish-item b { color: var(--primary); }

        /* Share Button */
        .btn-share {
            background: #25d366;
            color: #fff;
            margin-top: 16px;
        }
        .btn-share:hover {
            background: #20ba5a;
        }

        /* QR Code Badge */
        .qr-badge {
            margin-top: 20px;
            padding: 16px;
            background: #faf6f0;
            border: 1px dashed var(--gold);
            border-radius: 12px;
            display: inline-block;
        }
        .qr-badge img {
            width: 110px;
            height: 110px;
            margin-bottom: 8px;
        }

        /* Dekorasi Peacocks */
        .peacock-decor-left, .peacock-decor-right {
            position: absolute;
            bottom: 20px;
            width: 160px;
            z-index: 3;
            pointer-events: none;
            animation: floatSlow 6s ease-in-out infinite;
        }
        .peacock-decor-left { left: 10px; }
        .peacock-decor-right { right: 10px; animation-delay: 3s; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes floatChandelier {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-5px) rotate(0.5deg); }
        }

        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 10px 25px rgba(197, 160, 89, 0.2); }
            50% { box-shadow: 0 15px 35px rgba(197, 160, 89, 0.45); }
        }

        @media(max-width: 768px) {
            .invitation-wrapper { padding: 20px 12px 70px 12px; }
            .card { padding: 24px 16px; }
            .couple-names { font-size: 32px; }
            .peacock-decor-left, .peacock-decor-right { width: 100px; }
            .floating-nav { display: none; }
        }
    </style>
</head>
<body>

    <!-- Custom Cursor -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>

    <!-- Loading Screen / Cover Pembuka -->
    <div id="loading-screen">
        <div class="cover-box">
            <p style="text-transform: uppercase; letter-spacing: 2px; font-size: 11px; color: var(--gold);">The Wedding Invitation</p>
            <h2>{{ $invitation->nama_panggilan_pria }} &amp; {{ $invitation->nama_panggilan_wanita }}</h2>
            <div class="guest-badge">
                <span>Kepada Yth. Bapak/Ibu/Saudara/i:</span>
                <h4>{{ $namaTamu ?? 'Tamu Undangan' }}</h4>
            </div>
            <button class="btn-open" onclick="openInvitation()">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M12 12v7"></path></svg>
                Buka Undangan
            </button>
        </div>
    </div>

    <!-- Background Music Audio & Toggle -->
    <audio id="bg-music" loop>
        <source src="https://www.bensound.com/bensound-music/bensound-tenderness.mp3" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <div class="floating-audio-btn" id="audio-control" onclick="toggleAudio()" title="Putar/Jeda Musik">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
    </div>

    <!-- Bottom Floating Navigation -->
    <div class="floating-nav">
        <a href="#mempelai">Mempelai</a>
        @if($invitation->hasPackageFeature('events') && $invitation->events->count())
            <a href="#acara">Acara</a>
        @endif
        @if($invitation->hasPackageFeature('love_story') && $invitation->loveStories->count())
            <a href="#cerita">Kisah</a>
        @endif
        @if($invitation->hasPackageFeature('gallery') && $invitation->galleries->count())
            <a href="#galeri">Galeri</a>
        @endif
        @if($invitation->hasPackageFeature('digital_wallet') && $invitation->digitalWallets->count())
            <a href="#kado">Kado</a>
        @endif
        @if($invitation->hasPackageFeature('rsvp'))
            <a href="#rsvp">RSVP</a>
        @endif
    </div>

    <div class="invitation-wrapper">
        <!-- Lampu Gantung -->
        <div class="header-chd">
            <img src="{{ asset('img/template/Merak Hijau/03-lampu-gantung.png') }}" alt="Lampu Gantung">
        </div>

        <!-- HERO / COVER -->
        <div class="card" id="home">
            @if($invitation->foto_utama)
                <img src="{{ asset('storage/' . $invitation->foto_utama) }}" alt="Foto Mempelai" class="hero-img">
            @endif
            <p style="text-transform: uppercase; letter-spacing: 3px; font-size: 12px; color: var(--gold); margin-bottom: 8px; font-weight: 700;">The Wedding of</p>
            <h1 class="couple-names">{{ $invitation->nama_panggilan_pria }} &amp; {{ $invitation->nama_panggilan_wanita }}</h1>
            <p class="subtitle">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>

            <!-- QR Code Identifikasi Tamu -->
            <div class="qr-badge">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(request()->url()) }}" alt="QR Code Undangan">
                <p style="font-size: 11px; color: var(--muted); font-weight: 600;">Scan untuk Check-in</p>
            </div>
        </div>

        <!-- DETAIL MEMPELAI -->
        <div class="card" id="mempelai">
            <h2 class="section-title">Mempelai</h2>
            
            <div class="mempelai-box">
                <h3>{{ $invitation->nama_lengkap_pria }}</h3>
                @if($invitation->nama_ortu_pria)
                    <p>Putra dari {{ $invitation->nama_ortu_pria }}</p>
                @endif
            </div>

            <div style="font-family: 'Cormorant Garamond', serif; font-size: 32px; color: var(--gold); margin: 16px 0;">&amp;</div>

            <div class="mempelai-box">
                <h3>{{ $invitation->nama_lengkap_wanita }}</h3>
                @if($invitation->nama_ortu_wanita)
                    <p>Putri dari {{ $invitation->nama_ortu_wanita }}</p>
                @endif
            </div>
        </div>

        <!-- JADWAL ACARA -->
        @if($invitation->hasPackageFeature('events') && $invitation->events->count() > 0)
            <div class="card" id="acara">
                <h2 class="section-title">Jadwal Acara</h2>
                @foreach($invitation->events as $ev)
                    <div class="event-card">
                        <h4>{{ $ev->nama_acara }}</h4>
                        <p>📅 <b>Tanggal:</b> {{ date('d M Y, H:i', strtotime($ev->tanggal_waktu)) }} WIB</p>
                        <p>📍 <b>Tempat:</b> {{ $ev->lokasi_nama }}</p>
                        <p>🏢 <b>Alamat:</b> {{ $ev->lokasi_alamat }}</p>
                        @if($ev->google_maps_link)
                            <a href="{{ $ev->google_maps_link }}" target="_blank" class="map-btn">Buka Google Maps</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- KISAH CINTA -->
        @if($invitation->hasPackageFeature('love_story') && $invitation->loveStories->count() > 0)
            <div class="card" id="cerita">
                <h2 class="section-title">Kisah Cinta</h2>
                @foreach($invitation->loveStories as $story)
                    <div class="story-item">
                        <h5>{{ $story->judul }}</h5>
                        @if($story->tahun)
                            <span>{{ $story->tahun }}</span>
                        @endif
                        <p>{{ $story->deskripsi }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- GALERI FOTO -->
        @if($invitation->hasPackageFeature('gallery') && $invitation->galleries->count() > 0)
            <div class="card" id="galeri">
                <h2 class="section-title">Galeri Foto</h2>
                <div class="gallery-grid">
                    @foreach($invitation->galleries as $gal)
                        <img src="{{ asset('storage/' . $gal->foto_url) }}" alt="Galeri Foto">
                    @endforeach
                </div>
            </div>
        @endif

        <!-- DOMPET DIGITAL / REKENING KADO -->
        @if($invitation->hasPackageFeature('digital_wallet') && $invitation->digitalWallets->count() > 0)
            <div class="card" id="kado">
                <h2 class="section-title">Kado Digital</h2>
                <p style="font-size: 13px; color: var(--muted); margin-bottom: 20px;">Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Dan jika memberi adalah ungkapan tanda kasih, Anda dapat mengirimkan kado digital melalui:</p>
                @foreach($invitation->digitalWallets as $wallet)
                    <div class="wallet-card">
                        <b>{{ $wallet->penyedia }}</b>
                        <p>No. Rekening / No HP: <b>{{ $wallet->no_rekening }}</b></p>
                        <p>A.n. {{ $wallet->nama_pemilik }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 14px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: left;">
                <b>Oops! Ada Kesalahan Validasi:</b>
                <ul style="margin: 5px 0 0 20px; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM RSVP & UCAPAN -->
        @if($invitation->hasPackageFeature('rsvp'))
        <div class="card" id="rsvp">
            <h2 class="section-title">RSVP &amp; Ucapan</h2>
            <form action="{{ route('invitation.interaction', $invitation->slug) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Tamu:</label>
                    <input type="text" name="nama" value="{{ $namaTamu ?? '' }}" required placeholder="Contoh: Budi Santoso">
                </div>

                <div class="form-group">
                    <label>Konfirmasi Kehadiran (RSVP):</label>
                    <select name="kehadiran" required>
                        <option value="hadir">Hadir</option>
                        <option value="tidak_hadir">Tidak Hadir</option>
                        <option value="ragu">Masih Ragu</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah Tamu yang Hadir:</label>
                    <input type="number" name="jumlah_pax" value="1" min="1" required>
                </div>

                <div class="form-group">
                    <label>Ucapan &amp; Doa:</label>
                    <textarea name="pesan" rows="4" required placeholder="Tuliskan doa atau ucapan selamat..."></textarea>
                </div>

                <button type="submit">Kirim Konfirmasi &amp; Ucapan</button>
            </form>

            <!-- Share Button -->
            <button class="btn-share" onclick="shareInvitation()">Bagikan Undangan</button>
        </div>
        @endif

        <!-- DAFTAR UCAPAN MASUK -->
        @if($invitation->hasPackageFeature('wishes'))
        <div class="card">
            <h2 class="section-title">Ucapan &amp; Doa Tamu</h2>
            @php
                $wishes = \App\Models\Wish::where('invitation_id', $invitation->id)->latest()->get();
            @endphp

            @forelse($wishes as $wish)
                <div class="wish-item">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <b>{{ $wish->nama }}</b>
                        <span style="font-size: 11px; color: var(--muted);">{{ $wish->created_at->diffForHumans() }}</span>
                    </div>
                    <p style="color: var(--text);">{{ $wish->pesan }}</p>
                </div>
            @empty
                <p style="color: var(--muted); font-size: 14px;">Belum ada ucapan yang dikirim.</p>
            @endforelse
        </div>
        @endif

        <!-- Dekorasi Burung Merak Kiri & Kanan di Bawah -->
        <img src="{{ asset('img/template/Merak Hijau/08-merak-kiri.png') }}" alt="Merak Kiri" class="peacock-decor-left">
        <img src="{{ asset('img/template/Merak Hijau/09-merak-kanan.png') }}" alt="Merak Kanan" class="peacock-decor-right">
    </div>

    <!-- JavaScript Controllers -->
    <script>
        // Custom Cursor movement
        const cursor = document.querySelector('.custom-cursor');
        const cursorDot = document.querySelector('.custom-cursor-dot');
        if (cursor && cursorDot) {
            window.addEventListener('mousemove', (e) => {
                cursor.style.left = e.clientX + 'px';
                cursor.style.top = e.clientY + 'px';
                cursorDot.style.left = e.clientX + 'px';
                cursorDot.style.top = e.clientY + 'px';
            });
        }

        // Open Invitation & Play Music
        const audio = document.getElementById('bg-music');
        const audioBtn = document.getElementById('audio-control');
        let isPlaying = false;

        function openInvitation() {
            const loadingScreen = document.getElementById('loading-screen');
            loadingScreen.classList.add('hidden');
            
            // Play background music
            audio.play().then(() => {
                isPlaying = true;
                audioBtn.classList.add('rotating');
            }).catch(e => {
                console.log("Autoplay blocked:", e);
            });
        }

        function toggleAudio() {
            if (isPlaying) {
                audio.pause();
                isPlaying = false;
                audioBtn.classList.remove('rotating');
            } else {
                audio.play();
                isPlaying = true;
                audioBtn.classList.add('rotating');
            }
        }

        // Share Invitation Function
        function shareInvitation() {
            if (navigator.share) {
                navigator.share({
                    title: 'Undangan Pernikahan {{ $invitation->nama_panggilan_pria }} & {{ $invitation->nama_panggilan_wanita }}',
                    text: 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.',
                    url: window.location.href,
                }).catch((error) => console.log('Error sharing', error));
            } else {
                navigator.clipboard.writeText(window.location.href);
                alert('Tautan undangan berhasil disalin ke clipboard!');
            }
        }

        // Scroll Reveal Animation Controller
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 1s cubic-bezier(0.16, 1, 0.3, 1), transform 1s cubic-bezier(0.16, 1, 0.3, 1)';
            observer.observe(card);
        });
    </script>
</body>
</html>
