<section class="sec sec--dark" id="ucapan">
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
            <p class="empty" data-r="fade">Belum ada ucapan. Kirim ucapan Anda lewat formulir konfirmasi di atas.</p>
        @endif
    </div>
</section>
