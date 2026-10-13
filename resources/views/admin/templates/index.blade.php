<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manajemen Template</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; line-height: 1.6; background: #f3f4f6; color: #1f2937; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { color: #2563eb; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; box-sizing: border-box; }
        button { background: #2563eb; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #1d4ed8; }
        .alert-success { background: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f9fafb; }
    </style>
</head>
<body>

    <div class="card">
        <h2>🎨 Admin Dashboard - Manajemen Katalog Template</h2>
        <p>Kelola tema dan template undangan digital yang tersedia untuk customer.</p>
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

    <!-- Form Tambah Template -->
    <div class="card">
        <h3>➕ Tambah Template Baru</h3>
        <form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Template:</label>
                <input type="text" name="nama_template" required placeholder="Contoh: Royal Gold Luxury">
            </div>

            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat tema..."></textarea>
            </div>

            <div class="form-group">
                <label>File Gambar Preview (Thumbnail):</label>
                <input type="file" name="preview" accept="image/*" required>
            </div>

            <button type="submit">Simpan Template</button>
        </form>
    </div>

    <!-- Daftar Template yang Ada -->
    <div class="card">
        <h3>📋 Daftar Template Tersedia</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Template</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $templates = \App\Models\Template::all();
                @endphp

                @forelse($templates as $index => $tmpl)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><b>{{ $tmpl->nama_template ?? $tmpl->name ?? 'Tanpa Nama' }}</b></td>
                        <td>{{ $tmpl->deskripsi ?? '-' }}</td>
                        <td><span style="color: green; font-size: 12px;">Aktif</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #9ca3af;">Belum ada template yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>