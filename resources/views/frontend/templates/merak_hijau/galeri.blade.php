@if($invitation->galleries->count() > 0)
    <section class="sec sec--paper" id="galeri">
        <div class="wrap wrap--wide">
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
