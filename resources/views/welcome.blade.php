<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranjak - Platform Undangan Pernikahan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap');
        .font-serif-custom { font-family: 'Cormorant Garamond', serif; }
        .font-sans-custom { font-family: 'Montserrat', sans-serif; }
        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .scroll-animate.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Marquee logo pembayaran: 4 set identik, geser -25% = tepat 1 set */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-25%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 30s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
        @media (prefers-reduced-motion: reduce) {
            .animate-marquee { animation: none; }
        }

        /* ===== Carousel (scroll-snap, tanpa library) ===== */
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .car-track {
            position: relative;
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            padding: 0.5rem 0 1.5rem;
        }
        .car-slide { flex: 0 0 85%; min-width: 0; scroll-snap-align: start; }
        .car-nav { display: flex; align-items: center; justify-content: center; gap: 1rem; }
        .car-dots { display: flex; align-items: center; gap: 0.5rem; }
        .car-dot {
            width: 0.5rem; height: 0.5rem; padding: 0; border: 0; border-radius: 9999px;
            background: rgba(217, 184, 155, 0.5); cursor: pointer; transition: all 0.3s;
        }
        .car-dot.active { width: 1.75rem; background: #261a15; }
        .car-btn {
            width: 2.75rem; height: 2.75rem; border-radius: 9999px; background: #fff;
            border: 1px solid rgba(217, 184, 155, 0.5); color: #261a15; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 8px rgba(38, 26, 21, 0.08); transition: all 0.2s;
        }
        .car-btn:hover:not(:disabled) { background: #f5f0eb; }
        .car-btn:disabled { opacity: 0.35; cursor: not-allowed; }

        /* Template: carousel di semua ukuran layar (1 / 2 / 3 kartu per tampilan) */
        @media (min-width: 768px)  { .car-template .car-slide { flex-basis: calc((100% - 1.5rem) / 2); } }
        @media (min-width: 1024px) { .car-template .car-slide { flex-basis: calc((100% - 3rem) / 3); } }

        /* Fitur & Harga: carousel hanya di mobile, grid 3 kolom di md ke atas */
        @media (min-width: 768px) {
            .car-mobile .car-track {
                display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;
                overflow: visible; scroll-snap-type: none; padding: 0;
            }
            .car-mobile .car-nav { display: none; }
        }

        /* ===== Navbar glass ===== */
        html { scroll-padding-top: 6rem; }
        .nav-glass {
            background: rgba(38, 26, 21, 0.28);
            -webkit-backdrop-filter: blur(14px) saturate(160%);
            backdrop-filter: blur(14px) saturate(160%);
            border: 1px solid rgba(245, 240, 235, 0.2);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            color: #f5f0eb;
            transition: background 0.3s, border-color 0.3s, color 0.3s, box-shadow 0.3s;
        }
        .nav-glass.is-scrolled {
            background: rgba(245, 240, 235, 0.8);
            border-color: rgba(217, 184, 155, 0.55);
            box-shadow: 0 8px 30px rgba(38, 26, 21, 0.12);
            color: #261a15;
        }
        @supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
            .nav-glass { background: rgba(38, 26, 21, 0.85); }
            .nav-glass.is-scrolled { background: rgba(245, 240, 235, 0.97); }
        }
        .nav-link {
            padding: 0.5rem 1rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 600;
            opacity: 0.85; transition: background 0.2s, opacity 0.2s;
        }
        .nav-link:hover { background: rgba(217, 184, 155, 0.28); opacity: 1; }
        .nav-link.active { background: rgba(217, 184, 155, 0.42); opacity: 1; }
        .nav-ghost {
            padding: 0.5rem 1.25rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 600;
            border: 1px solid currentColor; transition: background 0.2s;
        }
        .nav-ghost:hover { background: rgba(217, 184, 155, 0.28); }
        .nav-cta {
            padding: 0.5rem 1.25rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 700;
            background: #d9b89b; color: #261a15; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            transition: background 0.3s, color 0.3s;
        }
        .nav-cta:hover { background: #c8a587; }
        .nav-glass.is-scrolled .nav-cta { background: #261a15; color: #f5f0eb; }
        .nav-glass.is-scrolled .nav-cta:hover { background: #1b120f; }

        /* Panel menu mobile: hampir solid agar teks selalu terbaca */
        .nav-panel {
            background: rgba(245, 240, 235, 0.97);
            -webkit-backdrop-filter: blur(16px);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(217, 184, 155, 0.55);
            box-shadow: 0 16px 40px rgba(38, 26, 21, 0.2);
            color: #261a15;
        }
        .nav-panel:not(.hidden) { animation: navDrop 0.25s ease both; }
        .nav-panel .nav-cta { background: #261a15; color: #f5f0eb; }
        @keyframes navDrop {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: none; }
        }
    </style>
</head>
<body class="font-sans-custom bg-[#fcf8f8] text-[#2d3748] antialiased">

    <!-- NAVBAR -->
    <header id="navbar" class="fixed top-0 inset-x-0 z-50 px-3 sm:px-6 pt-3 sm:pt-4">
        <nav id="navbar-pill" class="nav-glass max-w-6xl mx-auto flex items-center justify-between rounded-full pl-5 pr-2 sm:pl-7 sm:pr-3 py-2" aria-label="Navigasi utama">
            <a href="{{ url('/') }}" class="font-serif-custom text-2xl sm:text-3xl font-bold tracking-wide">Beranjak<span class="text-[#d9b89b]">.</span></a>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center gap-1">
                <a href="#tentang-kami" data-spy class="nav-link">Tentang Kami</a>
                <a href="#fitur" data-spy class="nav-link">Keunggulan</a>
                <a href="#template" data-spy class="nav-link">Template</a>
                <a href="#harga" data-spy class="nav-link">Paket Harga</a>
                <a href="#faq" data-spy class="nav-link">FAQ</a>
            </div>

            <!-- Desktop Auth Buttons -->
            <div class="hidden md:flex items-center gap-2">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard') }}" class="nav-cta">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-ghost">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-cta">Daftar</a>
                    @endif
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <button id="menu-btn" class="md:hidden p-2.5 rounded-full hover:bg-white/10 focus:outline-none" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </nav>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="nav-panel hidden md:hidden max-w-6xl mx-auto mt-2 rounded-3xl p-4 flex flex-col gap-1">
            <a href="#tentang-kami" data-spy class="nav-link mobile-link block !py-3 !text-base">Tentang Kami</a>
            <a href="#fitur" data-spy class="nav-link mobile-link block !py-3 !text-base">Keunggulan</a>
            <a href="#template" data-spy class="nav-link mobile-link block !py-3 !text-base">Template</a>
            <a href="#harga" data-spy class="nav-link mobile-link block !py-3 !text-base">Paket Harga</a>
            <a href="#faq" data-spy class="nav-link mobile-link block !py-3 !text-base">FAQ</a>
            <div class="pt-3 mt-2 border-t border-[#d9b89b]/40 flex flex-col gap-2">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard') }}" class="nav-cta block text-center !py-3">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-ghost block text-center !py-3">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-cta block text-center !py-3">Daftar</a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <header class="relative min-h-screen flex items-center justify-center pt-24 pb-20 px-4 sm:px-8 text-center overflow-hidden bg-[#261a15]">
        <!-- Video Background -->
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0">
            <source src="{{ asset('video/herobackground.mp4') }}" type="video/mp4">
            Your browser does not support HTML5 video.
        </video>
        <!-- Overlay -->
        <div class="absolute inset-0 bg-[#261a15]/75 z-10"></div>

        <div class="relative z-20 max-w-4xl mx-auto scroll-animate text-[#f5f0eb]">
            {{-- <span class="text-xs uppercase tracking-widest text-[#d9b89b] font-bold block mb-3">Platform Undangan Pernikahan Digital</span> --}}
            <h1 class="font-serif-custom text-4xl sm:text-6xl lg:text-7xl font-bold mb-6 leading-tight">Melangkah Senyap, Menyambut Hari Depan Bersama Beranjak</h1>
            <p class="text-base sm:text-lg text-[#f5f0eb]/90 max-w-2xl mx-auto mb-10 leading-relaxed">Sebuah perpindahan sadar dari ruang sunyi masa lalu menuju kebersamaan yang utuh. Abadikan lembar lembaran suci perjalanan cinta Anda agar abadi dalam ingatan mereka yang mengasihi.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('register') }}" class="w-full sm:w-auto bg-[#d9b89b] hover:bg-[#c8a587] text-[#261a15] px-8 py-3.5 rounded-full text-base font-bold transition shadow-md">Buat Undangan Sekarang</a>
                <a href="#fitur" class="w-full sm:w-auto border-2 border-[#d9b89b] text-[#f5f0eb] hover:bg-[#d9b89b]/20 px-8 py-3.5 rounded-full text-base font-bold transition">Mengapa Kami?</a>
            </div>
        </div>
    </header>

    <!-- TENTANG KAMI SECTION -->
    <section id="tentang-kami" class="py-20 sm:py-28 px-4 sm:px-8 bg-[#f5f0eb] border-y border-[#d9b89b]/30">
        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center scroll-animate">
            <div>
                <span class="text-xs uppercase tracking-widest text-[#261a15] font-bold block mb-2 tracking-[0.2em]">Tentang Beranjak</span>
                <h2 class="font-serif-custom text-3xl sm:text-4xl font-bold text-[#261a15] mb-6 leading-tight">Menanggalkan Sendiri, Menyatu dalam Abadi</h2>
                <p class="text-sm text-[#261a15]/80 leading-relaxed mb-4">Pernikahan adalah takdir tertinggi dari dua jiwa yang lelah berkelana, lalu menemukan rumah pada dekap satu sama lain. Beranjak lahir dari keyakinan suci bahwa setiap ikatan adalah mahakarya semesta.</p>
                <p class="text-sm text-[#261a15]/80 leading-relaxed">Kami menjembatani kesunyian jarak dan waktu—memadukan keanggunan seni klasik dengan ketulusan teknologi modern—agar setiap tetes doa dan restu dari mereka yang mengasihimu terukir abadi dalam lembaran kebahagiaan yang tak lekang oleh zaman..</p>
            </div>
            <div class="relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-2 border-[#d9b89b]/40 h-80 sm:h-96">
                    <img src="/img/beranjak.jpg" alt="Tentang Beranjak" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="fitur" class="py-20 sm:py-28 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-16 scroll-animate">
            {{-- <span class="text-xs uppercase tracking-widest text-[#261a15] font-bold block mb-2 tracking-[0.2em]">Filosofi Layanan</span> --}}
            <h2 class="font-serif-custom text-3xl sm:text-5xl font-bold text-[#261a15]">Mengapa Memilih Beranjak?</h2>
        </div>

        <div class="car-mobile scroll-animate" data-carousel>
            <div class="car-track no-scrollbar" data-track>
            <!-- Feature 1 -->
            <div class="car-slide bg-white p-8 rounded-2xl shadow-sm border border-[#d9b89b]/40 hover:shadow-md transition duration-300 flex flex-col justify-between" data-slide>
                <div>
                    <div class="w-12 h-12 bg-[#d9b89b]/20 text-[#261a15] rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="font-serif-custom text-2xl font-bold text-[#261a15] mb-3">Keabadian yang Merawat Ingatan</h3>
                    <p class="text-sm text-[#261a15]/75 leading-relaxed">Sebab waktu terus mengalir bagai sungai tanpa henti, sebuah ikatan suci menuntut untuk diabadikan. Kami menjaga lembar kebahagiaan tetap bernapas, agar anak cucu dan kerabat senantiasa merangkai doa di atas altar memori yang sama.</p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="car-slide bg-white p-8 rounded-2xl shadow-sm border border-[#d9b89b]/40 hover:shadow-md transition duration-300 flex flex-col justify-between" data-slide>
                <div>
                    <div class="w-12 h-12 bg-[#d9b89b]/20 text-[#261a15] rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="font-serif-custom text-2xl font-bold text-[#261a15] mb-3">Simfoni Hati dan Raga</h3>
                    <p class="text-sm text-[#261a15]/75 leading-relaxed">Manusia bukanlah pulau yang berdiri sendiri. Jarak dipangkas, ruang ditiadakan—membiarkan setiap konfirmasi kehadiran dan goresan ucapan tulus menjadi paduan suara dari restu semesta yang menghangatkan jiwa.</p>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="car-slide bg-white p-8 rounded-2xl shadow-sm border border-[#d9b89b]/40 hover:shadow-md transition duration-300 flex flex-col justify-between" data-slide>
                <div>
                    <div class="w-12 h-12 bg-[#d9b89b]/20 text-[#261a15] rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-serif-custom text-2xl font-bold text-[#261a15] mb-3">Kemuliaan Berbagi Berkah</h3>
                    <p class="text-sm text-[#261a15]/75 leading-relaxed">Ketulusan bukanlah sekadar niat di dalam dada, ia memerlukan jalan untuk mewujud nyata. Kami merajut kemudahan memberi dan berbagi dalam bingkai kewibawaan, menjaga kehormatan pemberi dan penerima dalam ikatan kekeluargaan yang luhur.</p>
                </div>
            </div>
            </div>
            <div class="car-nav" data-nav></div>
        </div>
    </section>


    <!-- TEMPLATE SECTION -->
    <section id="template" class="py-20 sm:py-28 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-16 scroll-animate">
            <span class="text-xs uppercase tracking-widest text-[#261a15] font-bold block mb-2 tracking-[0.2em]">Pilihan Desain</span>
            <h2 class="font-serif-custom text-3xl sm:text-5xl font-bold text-[#261a15]">Koleksi Template Eksklusif</h2>
            <p class="text-sm text-[#261a15]/75 mt-3">Dirancang dengan estetika tinggi, elegan, dan responsif sempurna di semua perangkat seluler.</p>
        </div>

        @php $tmplList = $templates ?? []; @endphp
        @if (count($tmplList))
            <div class="car-template scroll-animate" data-carousel>
                <div class="car-track no-scrollbar" data-track>
                    @foreach ($tmplList as $tmpl)
                        <div class="car-slide bg-white rounded-2xl overflow-hidden border border-[#d9b89b]/30 shadow-sm hover:shadow-md transition duration-300 flex flex-col justify-between" data-slide>
                            <div>
                                <div class="h-64 bg-gray-100 overflow-hidden relative">
                                    <img src="{{ $tmpl->preview_image ? asset('storage/'.$tmpl->preview_image) : 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $tmpl->nama_template }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                </div>
                                <div class="p-6">
                                    <h3 class="font-serif-custom text-2xl font-bold text-[#261a15] mb-2">{{ $tmpl->nama_template }}</h3>
                                    <p class="text-sm text-[#261a15]/70">Tema pernikahan modern dengan tata letak menawan dan fitur interaktif lengkap.</p>
                                </div>
                            </div>
                            <div class="p-6 pt-0">
                                <a href="{{ route('register') }}" class="block text-center bg-[#261a15] hover:bg-[#1b120f] text-[#f5f0eb] py-3 rounded-full font-bold text-sm transition">Gunakan Template Ini</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="car-nav" data-nav></div>
            </div>
        @else
            <div class="bg-white rounded-2xl p-8 border border-[#d9b89b]/30 text-center">
                <p class="text-sm text-[#261a15]/70">Koleksi template sedang dipersiapkan untuk Anda.</p>
            </div>
        @endif
    </section>


    <!-- PRICING SECTION -->
    <section id="harga" class="py-20 sm:py-28 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="bg-[#f5f0eb] rounded-3xl p-5 md:p-16 border border-[#d9b89b]/40 shadow-xl max-w-6xl mx-auto scroll-animate">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs uppercase tracking-widest text-[#261a15] font-bold block mb-2">Investasi Terbaik</span>
                <h2 class="font-serif-custom text-3xl sm:text-5xl font-bold text-[#261a15]">Pilihan Paket Sesuai Kebutuhan</h2>
            </div>

            <div class="car-mobile" data-carousel>
                <div class="car-track no-scrollbar" data-track>
                <!-- Paket Hemat -->
                <div class="car-slide bg-white rounded-2xl p-8 border border-[#d9b89b]/30 flex flex-col justify-between" data-slide>
                    <div>
                        <h3 class="font-serif-custom text-2xl font-bold text-[#261a15] mb-2">Paket Hemat</h3>
                        <div class="font-serif-custom text-4xl font-bold text-[#261a15] mb-6">Rp 50.000</div>
                        <ul class="space-y-3 text-sm text-[#261a15]/80 mb-8 border-t border-[#d9b89b]/20 pt-6">
                            <li class="flex items-center gap-2">5 Kuota Undangan Aktif</li>
                            <li class="flex items-center gap-2">Masa Tayang 4 Bulan</li>
                            <li class="flex items-center gap-2">Fitur RSVP &amp; Ucapan</li>
                            <li class="flex items-center gap-2">Desain Template Eksklusif</li>
                        </ul>
                    </div>
                    <a href="{{ route('register') }}" class="block text-center border-2 border-[#261a15] text-[#261a15] hover:bg-[#261a15] hover:text-[#f5f0eb] py-3 rounded-full font-bold text-sm transition">Pilih Paket</a>
                </div>

                <!-- Paket Pro -->
                <div class="car-slide bg-[#261a15] text-[#f5f0eb] rounded-2xl p-8 shadow-xl flex flex-col justify-between relative" data-slide>
                    <div>
                        <h3 class="font-serif-custom text-2xl font-bold text-[#f5f0eb] mb-2">Paket Pro</h3>
                        <div class="font-serif-custom text-4xl font-bold text-[#d9b89b] mb-6">Rp 120.000</div>
                        <ul class="space-y-3 text-sm text-[#f5f0eb]/90 mb-8 border-t border-[#d9b89b]/30 pt-6">
                            <li class="flex items-center gap-2">15 Kuota Undangan Aktif</li>
                            <li class="flex items-center gap-2">Masa Tayang 4 Bulan</li>
                            <li class="flex items-center gap-2">Fitur RSVP &amp; Ucapan</li>
                            <li class="flex items-center gap-2">Galeri Foto &amp; Kisah Cinta</li>
                            <li class="flex items-center gap-2">Prioritas Dukungan Admin</li>
                        </ul>
                    </div>
                    <a href="{{ route('register') }}" class="block text-center bg-[#d9b89b] hover:bg-[#c8a587] text-[#261a15] py-3 rounded-full font-bold text-sm transition shadow">Pilih Paket</a>
                </div>

                <!-- Paket Unlimited -->
                <div class="car-slide bg-white rounded-2xl p-8 border border-[#d9b89b]/30 flex flex-col justify-between" data-slide>
                    <div>
                        <h3 class="font-serif-custom text-2xl font-bold text-[#261a15] mb-2">Paket Unlimited</h3>
                        <div class="font-serif-custom text-4xl font-bold text-[#261a15] mb-6">Rp 200.000</div>
                        <ul class="space-y-3 text-sm text-[#261a15]/80 mb-8 border-t border-[#d9b89b]/20 pt-6">
                            <li class="flex items-center gap-2">30 Kuota Undangan Aktif</li>
                            <li class="flex items-center gap-2">Masa Tayang 4 Bulan</li>
                            <li class="flex items-center gap-2">Semua Fitur Pro Tanpa Batas</li>
                            <li class="flex items-center gap-2">Kado Digital &amp; Navigasi GPS</li>
                            <li class="flex items-center gap-2">Dukungan Penuh 24/7</li>
                        </ul>
                    </div>
                    <a href="{{ route('register') }}" class="block text-center border-2 border-[#261a15] text-[#261a15] hover:bg-[#261a15] hover:text-[#f5f0eb] py-3 rounded-full font-bold text-sm transition">Pilih Paket</a>
                </div>
                </div>
                <div class="car-nav" data-nav></div>
            </div>
        </div>
    </section>

    <!-- PAYMENT METHODS MARQUEE (CSS murni, tanpa Swiper) -->
    @php
        $payments = [
            'qris'       => 'QRIS',
            'bca'        => 'BCA',
            'mandiri'    => 'Mandiri',
            'bni'        => 'BNI',
            'bri'        => 'BRI',
            'gopay'      => 'GoPay',
            'ovo'        => 'OVO',
            'dana'       => 'DANA',
            'mastercard' => 'Mastercard',
        ];
    @endphp
    <div class="py-14 bg-[#261a15] overflow-hidden border-y border-[#d9b89b]/20">
        <div class="max-w-7xl mx-auto px-4 text-center mb-8">
            <p class="text-xs uppercase tracking-[0.25em] text-[#d9b89b] font-semibold">Didukung oleh Metode Pembayaran Resmi & Terpercaya</p>
        </div>
        <div class="w-full overflow-hidden">
            <div class="animate-marquee items-center">
                {{-- 4 set identik; set ke-2 dst. disembunyikan dari screen reader --}}
                @for ($i = 0; $i < 4; $i++)
                    @foreach ($payments as $file => $label)
                        <div class="px-3 shrink-0" @if($i > 0) aria-hidden="true" @endif>
                            <div class="w-28 h-16 md:w-36 md:h-20 bg-white rounded-xl flex items-center justify-center p-3 shadow-sm">
                                <img src="{{ asset('img/' . $file . '.png') }}"
                                     alt="{{ $label }}"
                                     class="w-full h-full object-contain">
                            </div>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>


    <!-- FAQ SECTION -->
    <section id="faq" class="py-20 sm:py-28 px-4 sm:px-8 max-w-4xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-16 scroll-animate">
            <span class="text-xs uppercase tracking-widest text-[#261a15] font-bold block mb-2 tracking-[0.2em]">Pertanyaan Umum</span>
            <h2 class="font-serif-custom text-3xl sm:text-5xl font-bold text-[#261a15]">Yang Sering Ditanyakan</h2>
        </div>

        <div class="space-y-4 scroll-animate">
            <div class="bg-white rounded-2xl border border-[#d9b89b]/30 overflow-hidden shadow-sm">
                <button class="faq-btn w-full px-6 py-4 text-left font-serif-custom text-xl font-bold text-[#261a15] flex justify-between items-center focus:outline-none">
                    <span>Berapa lama masa aktif undangan digital Beranjak?</span>
                    <span class="transform transition duration-300 font-sans text-lg">+</span>
                </button>
                <div class="faq-content hidden px-6 pb-5 text-sm text-[#261a15]/75 leading-relaxed">
                    Masa aktif undangan digital di Beranjak adalah 4 bulan penuh sejak tanggal pembuatan, memastikan keluarga dan kerabat Anda leluasa memberikan ucapan serta konfirmasi kehadiran.
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#d9b89b]/30 overflow-hidden shadow-sm">
                <button class="faq-btn w-full px-6 py-4 text-left font-serif-custom text-xl font-bold text-[#261a15] flex justify-between items-center focus:outline-none">
                    <span>Apakah bisa menyebarkan undangan ke tamu tak terbatas?</span>
                    <span class="transform transition duration-300 font-sans text-lg">+</span>
                </button>
                <div class="faq-content hidden px-6 pb-5 text-sm text-[#261a15]/75 leading-relaxed">
                    Tentu! Anda dapat mengirimkan undangan ke ribuan tamu menggunakan fitur manajemen tamu dan pembuatan link personalisasi otomatis.
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#d9b89b]/30 overflow-hidden shadow-sm">
                <button class="faq-btn w-full px-6 py-4 text-left font-serif-custom text-xl font-bold text-[#261a15] flex justify-between items-center focus:outline-none">
                    <span>Bagaimana cara tamu memberikan kado atau angpao digital?</span>
                    <span class="transform transition duration-300 font-sans text-lg">+</span>
                </button>
                <div class="faq-content hidden px-6 pb-5 text-sm text-[#261a15]/75 leading-relaxed">
                    Tamu dapat langsung melihat informasi nomor rekening bank atau e-wallet yang Anda cantumkan, dilengkapi tombol salin nomor rekening instan yang sangat praktis.
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="tentang" class="bg-[#261a15] text-[#f5f0eb]/80 py-16 px-4 sm:px-8 border-t border-[#d9b89b]/20">
        <div class="max-w-6xl mx-auto text-center scroll-animate">
            <div class="font-serif-custom text-3xl font-bold text-[#f5f0eb] mb-4">Beranjak</div>
            <p class="text-sm max-w-md mx-auto mb-8 text-[#f5f0eb]/70 leading-relaxed">Platform pembuatan undangan pernikahan digital modern, elegan, dan terpercaya untuk momen terindah hidup Anda.</p>
            <div class="flex flex-wrap justify-center gap-6 mb-8 text-sm font-medium">
                <a href="#fitur" class="hover:text-[#d9b89b] transition">Keunggulan</a>
                <a href="#harga" class="hover:text-[#d9b89b] transition">Paket Harga</a>
                <a href="{{ route('login') }}" class="hover:text-[#d9b89b] transition">Masuk</a>
                <a href="{{ route('register') }}" class="hover:text-[#d9b89b] transition">Daftar</a>
            </div>
            <div class="border-t border-[#d9b89b]/20 pt-8 text-xs text-[#f5f0eb]/50">
                &copy; 2026 Beranjak. nonexist666
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Toggle & FAQ Accordion -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileLinks = document.querySelectorAll('.mobile-link');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // FAQ Accordion
        const faqBtns = document.querySelectorAll('.faq-btn');
        faqBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const content = btn.nextElementSibling;
                const plusSign = btn.querySelector('span:last-child');
                content.classList.toggle('hidden');
                plusSign.textContent = content.classList.contains('hidden') ? '+' : '-';
            });
        });
    });
    </script>
    <!-- Carousel (scroll-snap) -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const ARROW_L = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>';
        const ARROW_R = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>';

        function initCarousel(root) {
            const track = root.querySelector('[data-track]');
            const nav = root.querySelector('[data-nav]');
            const slides = Array.from(track.querySelectorAll('[data-slide]'));
            if (!track || !nav || !slides.length) return;

            nav.innerHTML =
                '<button type="button" class="car-btn" data-prev aria-label="Sebelumnya">' + ARROW_L + '</button>' +
                '<div class="car-dots" data-dots></div>' +
                '<button type="button" class="car-btn" data-next aria-label="Berikutnya">' + ARROW_R + '</button>';

            const dotsWrap = nav.querySelector('[data-dots]');
            const prev = nav.querySelector('[data-prev]');
            const next = nav.querySelector('[data-next]');
            let dots = [];

            const perView = () => Math.max(1, Math.round(track.clientWidth / slides[0].offsetWidth));

            function goTo(i) {
                const target = slides[Math.max(0, Math.min(i, slides.length - 1))];
                track.scrollTo({ left: target.offsetLeft, behavior: 'smooth' });
            }

            function current() {
                const max = track.scrollWidth - track.clientWidth;
                if (dots.length && track.scrollLeft >= max - 4) return dots.length - 1;
                let idx = 0, best = Infinity;
                slides.forEach((s, i) => {
                    const d = Math.abs(s.offsetLeft - track.scrollLeft);
                    if (d < best) { best = d; idx = i; }
                });
                return Math.min(idx, Math.max(0, dots.length - 1));
            }

            function update() {
                const i = current();
                dots.forEach((d, k) => d.classList.toggle('active', k === i));
                prev.disabled = track.scrollLeft <= 4;
                next.disabled = track.scrollLeft >= track.scrollWidth - track.clientWidth - 4;
            }

            function build() {
                const pages = Math.max(1, slides.length - perView() + 1);
                dotsWrap.innerHTML = '';
                dots = [];
                for (let i = 0; i < pages; i++) {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'car-dot';
                    b.setAttribute('aria-label', 'Ke slide ' + (i + 1));
                    b.addEventListener('click', () => goTo(i));
                    dotsWrap.appendChild(b);
                    dots.push(b);
                }
                nav.style.display = pages <= 1 ? 'none' : '';
                update();
            }

            prev.addEventListener('click', () => goTo(current() - 1));
            next.addEventListener('click', () => goTo(current() + 1));
            track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });

            let t;
            window.addEventListener('resize', () => { clearTimeout(t); t = setTimeout(build, 150); });
            build();
        }

        document.querySelectorAll('[data-carousel]').forEach(initCarousel);
    });
    </script>
    <!-- Navbar: state scroll + scrollspy -->
    <script>
    (function () {
        const pill = document.getElementById('navbar-pill');
        const links = Array.from(document.querySelectorAll('a[data-spy]'));
        const byId = {};
        links.forEach(a => {
            const id = a.getAttribute('href').slice(1);
            (byId[id] = byId[id] || []).push(a);
        });
        const clearActive = () => links.forEach(l => l.classList.remove('active'));

        function onScroll() {
            pill.classList.toggle('is-scrolled', window.scrollY > 20);
            if (window.scrollY < 200) clearActive();
        }
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        const io = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (!e.isIntersecting || window.scrollY < 200) return;
                clearActive();
                (byId[e.target.id] || []).forEach(l => l.classList.add('active'));
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        Object.keys(byId).forEach(id => {
            const el = document.getElementById(id);
            if (el) io.observe(el);
        });
    })();
    </script>
    <script src="{{ asset('js/scroll-reveal.js') }}" defer></script>
</body>
</html>