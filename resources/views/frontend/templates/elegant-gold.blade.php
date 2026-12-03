<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan: {{ $invitation->nama_panggilan_pria }} & {{ $invitation->nama_panggilan_wanita }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f0f0f;
            --gold: #d4af37;
            --gold-light: #f3e5ab;
            --surface: rgba(20, 20, 20, 0.92);
            --text: #f5f5f5;
            --muted: #a3a3a3;
            --border: rgba(212, 175, 55, 0.35);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0b0b0b;
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }

        .layer-bg {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at center, #1a1a1a 0%, #080808 100%);
            z-index: 0;
            pointer-events: none;
        }

        .layer-ornaments {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        .sparkle {
            position: absolute;
            background: var(--gold);
            width: 3px;
            height: 3px;
            border-radius: 50%;
            animation: sparkleAnim 4s ease-in-out infinite;
        }

        @keyframes sparkleAnim {
            0%, 100% { opacity: 0.2; transform: scale(1); }
            50% { opacity: 0.9; transform: scale(1.8); }
        }

        #loading-screen {
            position: fixed;
            inset: 0;
            background: rgba(10, 10, 10, 0.98);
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
            background: rgba(25, 25, 25, 0.95);
            border: 2px solid var(--gold);
            border-radius: 16px;
            padding: 48px 32px;
            text-align: center;
            max-width: 480px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.8);
            animation: fadeInUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .cover-box h2 {
            font-family: 'Cinzel', serif;
            font-size: 36px;
            color: var(--gold);
            margin-bottom: 12px;
        }
        .cover-box p { color: var(--muted); font-size: 14px; margin-bottom: 20px; }
        .guest-badge {
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid var(--border);
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
        }
        .guest-badge span { display: block; font-size: 11px; color: var(--gold); text-transform: uppercase; letter-spacing: 2px; margin-bottom: 4px; }
        .guest-badge h4 { font-size: 18px; color: #fff; font-weight: 600; }
        .btn-open {
            background: linear-gradient(135deg, #d4af37 0%, #aa820a 100%);
            color: #000;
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
            box-shadow: 0 4px 20px rgba(212, 175, 55, 0.4);
        }
        .btn-open:hover { transform: translateY(-2px); box-shadow: 0 6px 25px rgba(212, 175, 55, 0.7); }

        .invitation-wrapper {
            max-width: 680px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            padding: 40px 20px 100px 20px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 36px 28px;
            margin-bottom: 28px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
            will-change: transform, opacity;
        }
        .card:hover { border-color: var(--gold); box-shadow: 0 20px 45px rgba(212, 175, 55, 0.2); }

        h1, h2, h3, h4, .serif { font-family: 'Cinzel', serif; }

        .hero-img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--gold);
            margin: 0 auto 24px auto;
            display: block;
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.3);
        }

        .couple-names { font-size: 38px; font-weight: 700; color: var(--gold); margin-bottom: 8px; }
        .subtitle { font-size: 14px; color: var(--muted); margin-bottom: 24px; font-style: italic; }
        .section-title { font-size: 26px; font-weight: 700; color: var(--gold); margin-bottom: 20px; border-bottom: 1px solid var(--border); display: inline-block; padding-bottom: 6px; }

        .mempelai-box { margin-bottom: 24px; }
        .mempelai-box h3 { font-size: 22px; color: #fff; margin-bottom: 4px; }
        .mempelai-box p { font-size: 13px; color: var(--muted); }

        .event-card {
            background: rgba(30, 30, 30, 0.8);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 18px;
            text-align: left;
        }
        .event-card h4 { font-size: 20px; color: var(--gold); margin-bottom: 10px; }
        .event-card p { font-size: 13px; color: var(--muted); margin-bottom: 6px; }

        .map-btn {
            display: inline-block;
            background: var(--gold);
            color: #000;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            margin-top: 12px;
            transition: background 0.3s ease;
        }
        .map-btn:hover { background: #fff; }

        .story-item { border-left: 2px solid var(--gold); padding-left: 18px; text-align: left; margin-bottom: 24px; }
        .story-item h5 { font-size: 18px; color: var(--gold); margin-bottom: 2px; }
        .story-item span { font-size: 11px; font-weight: 700; color: var(--muted); display: block; margin-bottom: 6px; letter-spacing: 1px; }
        .story-item p { font-size: 13px; color: var(--muted); }

        .gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-top: 18px; }
        .gallery-grid img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border); transition: transform 0.3s ease; }
        .gallery-grid img:hover { transform: scale(1.03); }

        .wallet-card { background: rgba(30,30,30,0.8); border: 1px solid var(--border); border-radius: 12px; padding: 18px; margin-bottom: 14px; text-align: left; }
        .wallet-card b { color: var(--gold); font-size: 15px; }
        .wallet-card p { font-size: 13px; color: var(--muted); margin-top: 4px; }

        .form-group { margin-bottom: 18px; text-align: left; }
        label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: var(--gold); }
        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            background: #111;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--gold); }

        button {
            background: var(--gold);
            color: #000;
            border: none;
            padding: 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            width: 100%;
            font-size: 15px;
            transition: background 0.3s ease;
        }
        button:hover { background: #fff; }

        .alert { background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid #34d399; padding: 14px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }

        .wish-item { background: rgba(30,30,30,0.8); border: 1px solid var(--border); padding: 16px; border-radius: 10px; margin-bottom: 14px; text-align: left; font-size: 13px; }
        .wish-item b { color: var(--gold); }

        .btn-share { background: #25d366; color: #fff; margin-top: 16px; }
        .btn-share:hover { background: #20ba5a; }

        .qr-badge { margin-top: 20px; padding: 16px; background: rgba(30,30,30,0.8); border: 1px dashed var(--gold); border-radius: 12px; display: inline-block; }
        .qr-badge img { width: 110px; height: 110px; margin-bottom: 8px; }

        .floating-audio-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 50px;
            height: 50px;
            background: #111;
            border: 2px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            cursor: pointer;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }
        .floating-audio-btn.rotating { animation: spinCD 4s linear infinite; }
        @keyframes spinCD { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        .floating-nav {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 15, 15, 0.95);
            border: 1px solid var(--gold);
            padding: 8px 16px;
            border-radius: 30px;
            display: flex;
            gap: 16px;
            z-index: 998;
            box-shadow: 0 10px 25px rgba(0,0,0,0.6);
        }
        .floating-nav a {
            color: var(--muted);
            font-size: 12px;
            text-decoration: none;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 20px;
            transition: all 0.2s ease;
        }
        .floating-nav a:hover { background: var(--gold); color: #000; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media(max-width: 768px) {
            .invitation-wrapper { padding: 20px 12px 90px 12px; }
            .card { padding: 24px 16px; }
            .couple-names { font-size: 30px; }
            .floating-nav { display: none; }
        }
    </style>
</head>
<body>
    <div class="layer-bg"></div>
    <div class="layer-ornaments">
        <div class="sparkle" style="top: 15%; left: 20%;"></div>
        <div class="sparkle" style="top: 45%; right: 15%; animation-delay: 1.5s;"></div>
        <div class="sparkle" style="top: 75%; left: 25%; animation-delay: 2.5s;"></div>
    </div>

    <div id="loading-screen">
        <div class="cover-box">
            <p style="text-transform: uppercase; letter-spacing: 2px; font-size: 11px; color: var(--gold);">The Wedding Invitation</p>
            <h2>{{ $invitation->nama_panggilan_pria }} &amp; {{ $invitation->nama_panggilan_wanita }}</h2>
            <div class="guest-badge">
                <span>Kepada Yth. Bapak/Ibu/Saudara/i:</span>
                <h4>{{ $namaTamu ?? 'Tamu Undangan' }}</h4>
            </div>
            <button class="btn-open" onclick="openInvitation()">Buka Undangan</button>
        </div>
    </div>

    <audio id="bg-music" loop>
        <source src="https://www.bensound.com/bensound-music/bensound-tenderness.mp3" type="audio/mpeg">
    </audio>

    <div class="floating-audio-btn" id="audio-control" onclick="toggleAudio()" title="Putar/Jeda Musik">🎵</div>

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
        <div class="card" id="home">
            @if($invitation->foto_utama)
                <img src="{{ asset('storage/' . $invitation->foto_utama) }}" alt="Foto Mempelai" class="hero-img">
            @endif
            <p style="text-transform: uppercase; letter-spacing: 3px; font-size: 11px; color: var(--gold); margin-bottom: 8px; font-weight: 700;">The Wedding of</p>
            <h1 class="couple-names">{{ $invitation->nama_panggilan_pria }} &amp; {{ $invitation->nama_panggilan_wanita }}</h1>
            <p class="subtitle">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>

            <div class="qr-badge">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(request()->url()) }}" alt="QR Code">
                <p style="font-size: 11px; color: var(--muted);">Scan untuk Check-in</p>
            </div>
        </div>

        <div class="card" id="mempelai">
            <h2 class="section-title">Mempelai</h2>
            <div class="mempelai-box">
                <h3>{{ $invitation->nama_lengkap_pria }}</h3>
                @if($invitation->nama_ortu_pria)
                    <p>Putra dari {{ $invitation->nama_ortu_pria }}</p>
                @endif
            </div>
            <div style="font-family: 'Cinzel', serif; font-size: 24px; color: var(--gold); margin: 16px 0;">&amp;</div>
            <div class="mempelai-box">
                <h3>{{ $invitation->nama_lengkap_wanita }}</h3>
                @if($invitation->nama_ortu_wanita)
                    <p>Putri dari {{ $invitation->nama_ortu_wanita }}</p>
                @endif
            </div>
        </div>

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

        @if($invitation->hasPackageFeature('gallery') && $invitation->galleries->count() > 0)
            <div class="card" id="galeri">
                <h2 class="section-title">Galeri Foto</h2>
                <div class="gallery-grid">
                    @foreach($invitation->galleries as $gal)
                        <img src="{{ asset('storage/' . $gal->foto_url) }}" alt="Galeri">
                    @endforeach
                </div>
            </div>
        @endif

        @if($invitation->hasPackageFeature('digital_wallet') && $invitation->digitalWallets->count() > 0)
            <div class="card" id="kado">
                <h2 class="section-title">Kado Digital</h2>
                <p style="font-size: 13px; color: var(--muted); margin-bottom: 20px;">Doa restu Anda merupakan karunia yang sangat berarti bagi kami.</p>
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
            <div style="background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid #f87171; padding: 14px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: left;">
                <b>Oops! Ada Kesalahan Validasi:</b>
                <ul style="margin: 5px 0 0 20px; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
            <button class="btn-share" onclick="shareInvitation()">Bagikan Undangan</button>
        </div>
        @endif

        @if($invitation->hasPackageFeature('wishes'))
        <div class="card">
            <h2 class="section-title">Ucapan &amp; Doa Tamu</h2>
            @php $wishes = \App\Models\Wish::where('invitation_id', $invitation->id)->latest()->get(); @endphp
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
    </div>

    <script>
        const audio = document.getElementById('bg-music');
        const audioBtn = document.getElementById('audio-control');
        let isPlaying = false;
        function openInvitation() {
            document.getElementById('loading-screen').classList.add('hidden');
            audio.play().then(() => { isPlaying = true; audioBtn.classList.add('rotating'); }).catch(e => console.log(e));
        }
        function toggleAudio() {
            if (isPlaying) { audio.pause(); isPlaying = false; audioBtn.classList.remove('rotating'); }
            else { audio.play(); isPlaying = true; audioBtn.classList.add('rotating'); }
        }
        function shareInvitation() {
            if (navigator.share) {
                navigator.share({ title: 'Undangan {{ $invitation->nama_panggilan_pria }} & {{ $invitation->nama_panggilan_wanita }}', url: window.location.href });
            } else {
                navigator.clipboard.writeText(window.location.href);
                alert('Tautan disalin!');
            }
        }
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 1s cubic-bezier(0.16, 1, 0.3, 1), transform 1s cubic-bezier(0.16, 1, 0.3, 1)';
            observer.observe(card);
        });
    </script>
</body>
</html>
