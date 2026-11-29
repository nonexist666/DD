@if($events->count() > 0)
    <section class="sec sec--paper" id="acara">
        <div class="bot-leaf" style="top: 20px; left: 20px;">{!! $leaf !!}</div>
        <div class="bot-leaf" style="bottom: 20px; right: 20px; transform: rotate(180deg);">{!! $leaf !!}</div>
        <div class="wrap">
            <h2 class="title" data-split style="margin-top: 10px">Jadwal Acara</h2>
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
