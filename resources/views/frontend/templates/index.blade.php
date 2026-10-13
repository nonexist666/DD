<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan: {{ $invitation->nama_panggilan_pria }} & {{ $invitation->nama_panggilan_wanita }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; line-height: 1.6; background: #f9fafb; color: #333; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { color: #db2777; text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #6b7280; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; box-sizing: border-box; }
        button { background: #db2777; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; }
        button:hover { background: #be185d; }
        .alert { background: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .wish-item { border-bottom: 1px solid #e5e7eb; padding: 10px 0; font-size: 14px; }
        .wish-item:last-child { border-bottom: none; }
    </style>
</head>
<body>

    <div class="card" style="text-align: center;">
        <h1>💍 {{ $invitation->nama_panggilan_pria }} & {{ $invitation->nama_panggilan_wanita }}</h1>
        <p class="subtitle">Kami mengundang Anda untuk hadir di hari bahagia kami.</p>
        <p><b>Nama Lengkap Mempelai:</b><br>{{ $invitation->nama_lengkap_pria }} &amp; {{ $invitation->nama_lengkap_wanita }}</p>
        <p><b>Masa Tayang Sampai:</b> {{ $invitation->tayang_berakhir }}</p>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

<!-- Letakkan di atas form RSVP -->
@if ($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
        <b>Oops! Ada Kesalahan Validasi:</b>
        <ul style="margin: 5px 0 0 20px; padding: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <!-- FORM RSVP & UCAPAN -->
    <div class="card">
        <h3>💌 Kirim RSVP &amp; Ucapan</h3>
        <form action="{{ route('invitation.interaction', $invitation->slug) }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Tamu:</label>
                <input type="text" name="nama" required placeholder="Contoh: Budi Santoso">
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
    </div>

    <!-- DAFTAR UCAPAN MASUK -->
    <div class="card">
        <h3>💬 Ucapan &amp; Doa Tamu</h3>
        @php
            $wishes = \App\Models\Wish::where('invitation_id', $invitation->id)->latest()->get();
        @endphp

        @forelse($wishes as $wish)
            <div class="wish-item">
                <b>{{ $wish->nama }}</b> <span style="font-size: 12px; color: #9ca3af;">({{ $wish->created_at->diffForHumans() }})</span>
                <p style="margin: 5px 0 0 0;">{{ $wish->pesan }}</p>
            </div>
        @empty
            <p style="color: #9ca3af; font-size: 14px;">Belum ada ucapan yang dikirim.</p>
        @endforelse
    </div>

</body>
</html>