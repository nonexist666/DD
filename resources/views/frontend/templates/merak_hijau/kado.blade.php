@if($invitation->digitalWallets->count() > 0)
    <section class="sec sec--dark" id="kado">
        <div class="bot-leaf" style="top: 40px; right: 20px; opacity: 0.08;">{!! $leaf !!}</div>
        <div class="wrap">
            <h2 class="title" data-split>Kado Digital</h2>
            {!! $flo !!}
            <p class="lead" data-r="fade">Doa restu Anda merupakan karunia yang sangat berarti bagi kami.</p>
            <div style="margin-top: 20px" data-stagger>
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
    </section>
@endif
