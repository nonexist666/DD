<section id="home" class="hero" aria-label="Sampul">
    <div class="hero-clip">
        <div class="frame">
            <div class="g" data-hg=".38">
                <div class="hl hl-bg"><img src="{{ $a('01-latar-kertas-blush.png') }}" alt=""></div>
                <div class="hl hl-gate"><img src="{{ $a('02-gerbang-kolom-emas.png') }}" alt=""></div>
                <div class="hl hl-bunga"><img src="{{ $a('06-taman-bunga-bawah.png') }}" alt=""></div>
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
</section>
