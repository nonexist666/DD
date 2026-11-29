<section class="sec sec--paper" id="rsvp">
    <div class="wrap">
        <h2 class="title" data-split>Konfirmasi Kehadiran</h2>
        {!! $flo !!}

        @if(session('success'))
            <p class="note note--ok" role="status">{{ session('success') }}</p>
        @endif
        @if($errors->any())
            <div class="note note--err" role="alert">
                <b>Formulir belum bisa dikirim. Periksa isian berikut:</b>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form class="rsvp-form" action="{{ route('invitation.interaction', $invitation->slug) }}" method="POST">
            @csrf
            <div class="fld" data-r="fade">
                <label for="f-nama">Nama tamu</label>
                <input id="f-nama" type="text" name="nama" value="{{ old('nama', $namaTamu ?? '') }}" required placeholder="Contoh: Budi Santoso" autocomplete="name">
            </div>
            <fieldset class="fld" data-r="fade">
                <legend>Kehadiran</legend>
                <div class="seg">
                    @foreach(['hadir' => 'Hadir', 'tidak_hadir' => 'Tidak hadir', 'ragu' => 'Masih ragu'] as $val => $lab)
                        <label><input type="radio" name="kehadiran" value="{{ $val }}" {{ old('kehadiran', 'hadir') === $val ? 'checked' : '' }} required><span>{{ $lab }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <div class="fld" data-r="fade">
                <label for="f-pax">Jumlah tamu</label>
                <div class="step">
                    <button type="button" data-step="-1" aria-label="Kurangi jumlah tamu">{!! $i('minus') !!}</button>
                    <input id="f-pax" type="number" name="jumlah_pax" value="{{ old('jumlah_pax', 1) }}" min="1" required inputmode="numeric">
                    <button type="button" data-step="1" aria-label="Tambah jumlah tamu">{!! $i('plus') !!}</button>
                </div>
            </div>
            <div class="fld" data-r="fade">
                <label for="f-pesan">Ucapan dan doa</label>
                <textarea id="f-pesan" name="pesan" rows="3" required placeholder="Tuliskan doa atau ucapan Anda">{{ old('pesan') }}</textarea>
            </div>
            <div class="rsvp-actions" data-r="fade">
                <button type="submit" class="btn btn--ink">{!! $i('send') !!} Kirim konfirmasi dan ucapan</button>
                <button type="button" class="btn btn--text" id="btn-share">{!! $i('share') !!} Bagikan undangan</button>
            </div>
        </form>
    </div>
</section>
