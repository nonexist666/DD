<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Web Undangan</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 20px; line-height: 1.6; background: #f3f4f6; color: #333; }
        .header { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1, h2, h3 { color: #1f2937; margin-top: 0; }
        .badge { background: #e0e7ff; color: #3730a3; padding: 4px 10px; border-radius: 20px; font-size: 14px; font-weight: bold; }
        .btn { background: #4f46e5; color: white; border: none; padding: 8px 14px; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; display: inline-block; }
        .btn:hover { background: #4338ca; }
        .btn-success { background: #059669; }
        .btn-success:hover { background: #047857; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .alert { background: #d1fae5; color: #065f46; padding: 12px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f9fafb; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; font-size: 13px; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; box-sizing: border-box; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media(max-width: 768px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <h2>Halo, {{ $user->name }} 👋</h2>
            <p style="margin: 0; color: #6b7280; font-size: 14px;">Email: {{ $user->email }} | Role: <b>{{ ucfirst($user->role) }}</b></p>
        </div>
        <div>
            <span class="badge">Sisa Kuota: {{ $user->kuota }} Undangan</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline; margin-left: 10px;">
                @csrf
                <button type="submit" class="btn btn-danger" style="padding: 6px 12px;">Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <b>Terjadi Kesalahan:</b>
            <ul style="margin: 5px 0 0 20px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid">
        <!-- KARTU 1: BUAT UNDANGAN BARU -->
        <div class="card">
            <h3>✨ Buat Undangan Baru</h3>
            <form action="{{ route('customer.invitations.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Pilih Template:</label>
                    <select name="template_id" required>
                        @foreach($templates as $tmpl)
                            <option value="{{ $tmpl->id }}">{{ $tmpl->nama_template }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Slug URL Undangan (Unik, misal: budi-siti):</label>
                    <input type="text" name="slug" required placeholder="budi-siti">
                </div>
                <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="form-group">
                        <label>Nama Panggilan Pria:</label>
                        <input type="text" name="nama_panggilan_pria" required placeholder="Budi">
                    </div>
                    <div class="form-group">
                        <label>Nama Panggilan Wanita:</label>
                        <input type="text" name="nama_panggilan_wanita" required placeholder="Siti">
                    </div>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap Mempelai Pria:</label>
                    <input type="text" name="nama_lengkap_pria" required placeholder="Budi Santoso, S.Kom">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap Mempelai Wanita:</label>
                    <input type="text" name="nama_lengkap_wanita" required placeholder="Siti Aminah, S.Pd">
                </div>
                <button type="submit" class="btn">Buat Undangan (Potong 1 Kuota)</button>
            </form>
        </div>

        <!-- KARTU 2: TOP-UP & REQUEST KUOTA -->
        <div>
            <div class="card">
                <h3>💎 Top-Up Kuota Otomatis</h3>
                <form action="{{ route('customer.payment.checkout') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Pilih Paket Kuota:</label>
                        <select name="paket" required>
                            <option value="5">Paket Hemat (5 Kuota) - Rp 50.000</option>
                            <option value="15">Paket Pro (15 Kuota) - Rp 120.000</option>
                            <option value="30">Paket Unlimited (30 Kuota) - Rp 200.000</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Checkout Pembayaran</button>
                </form>

                @if(session('active_transaction'))
                    <div style="margin-top: 15px; background: #eff6ff; padding: 12px; border-radius: 4px; border: 1px solid #bfdbfe;">
                        <b>Transaksi Aktif:</b> {{ session('active_transaction')->order_id }}<br>
                        <b>Status:</b> {{ ucfirst(session('active_transaction')->status) }}<br>
                        <a href="{{ route('customer.payment.simulate', session('active_transaction')->id) }}" class="btn btn-success" style="margin-top: 8px; font-size: 12px; padding: 6px 10px;">Simulasikan Pembayaran Sukses</a>
                    </div>
                @endif
            </div>

            <div class="card">
                <h3>📞 Request Kuota via WhatsApp</h3>
                <p style="font-size: 13px; color: #6b7280;">Butuh penambahan kuota manual atau kendala pembayaran? Hubungi Admin via WhatsApp.</p>
                <a href="{{ route('customer.request.quota') }}" target="_blank" class="btn" style="background: #25d366;">Chat Admin WhatsApp</a>
            </div>
        </div>
    </div>

    <!-- KARTU 3: DAFTAR UNDANGAN SAYA -->
    <div class="card">
        <h3>📋 Daftar Undangan Saya</h3>
        <table>
            <thead>
                <tr>
                    <th>Slug / Link</th>
                    <th>Mempelai</th>
                    <th>Template</th>
                    <th>Masa Tayang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invitations as $inv)
                    <tr>
                        <td>
                            <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank">/invitation/{{ $inv->slug }}</a>
                        </td>
                        <td>{{ $inv->nama_panggilan_pria }} & {{ $inv->nama_panggilan_wanita }}</td>
                        <td>{{ $inv->template->nama_template ?? '-' }}</td>
                        <td>{{ $inv->tayang_mulai }} s/d {{ $inv->tayang_berakhir }}</td>
                        <td>
                            <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" class="btn" style="font-size: 12px; padding: 4px 8px;">Lihat</a>
                            <a href="{{ route('customer.guests.export.rsvp', $inv->id) }}" class="btn btn-success" style="font-size: 12px; padding: 4px 8px;" title="Export RSVP Excel">Export RSVP</a>
                            <a href="{{ route('customer.guests.export.wishes', $inv->id) }}" class="btn" style="font-size: 12px; padding: 4px 8px; background: #6366f1;" title="Export Ucapan Excel">Export Ucapan</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #9ca3af;">Belum ada undangan yang dibuat. Silakan buat melalui form di atas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
