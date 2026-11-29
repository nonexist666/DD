<section class="sec sec--dark" id="mempelai">
    <div class="bot-corner c--tl">{!! $corner !!}</div>
    <div class="bot-corner c--tr">{!! $corner !!}</div>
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
</section>
