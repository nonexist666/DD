<div class="cover" id="cover">
    <div class="door door-l">
        <div class="door-art"><img src="{{ $a('06-taman-bunga-bawah.png') }}" alt=""></div>
    </div>
    <div class="door door-r">
        <div class="door-art"><img src="{{ $a('06-taman-bunga-bawah.png') }}" alt=""></div>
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
