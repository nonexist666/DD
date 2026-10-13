<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pengaturan Sistem</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 20px; line-height: 1.6; background: #f3f4f6; color: #1f2937; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { color: #2563eb; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; box-sizing: border-box; }
        button { background: #2563eb; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #1d4ed8; }
        .alert-success { background: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="card">
        <h2>⚙️ Admin Dashboard - Pengaturan Sistem &amp; Kontak</h2>
        <p>Atur konfigurasi global platform SaaS, termasuk nomor WhatsApp pusat untuk bantuan.</p>
    </div>

    <!-- Alert Sukses -->
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <!-- Alert Error Validasi -->
    @if ($errors->any())
        <div class="alert-error">
            <b>Oops! Ada Kesalahan Validasi:</b>
            <ul style="margin: 5px 0 0 20px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Pengaturan -->
    <div class="card">
        <h3>📱 Konfigurasi WhatsApp Pusat</h3>
        
        @php
            $settingWa = \App\Models\Setting::where('key', 'whatsapp_pusat')->first();
            $waValue = $settingWa ? $settingWa->value : '628xxxxxxxxxx';
        @endphp

        <form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf

    <!-- Input Nama Situs -->
    <div class="form-group">
        <label>Nama Situs / Platform:</label>
        <input type="text" name="site_name" value="{{ old('site_name') }}" required placeholder="Contoh: Vano Digital Invitation">
    </div>

    <!-- Input WhatsApp Admin -->
    <div class="form-group">
        <label>Nomor WhatsApp Admin:</label>
        <input type="text" name="whatsapp_admin" value="{{ old('whatsapp_admin') }}" required placeholder="Contoh: 6281234567890">
    </div>

    <button type="submit">Simpan Pengaturan</button>
</form>
    </div>

</body>
</html>