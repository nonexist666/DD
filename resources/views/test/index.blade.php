<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backend Testing - Vano Digital Invitation</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; background: #f9f9f9; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        input, button, select { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { background: #4f46e5; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #4338ca; }
        .alert-success { color: green; background: #e6f4ea; padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        .alert-error { color: red; background: #fce8e6; padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        .badge { background: #e0e7ff; color: #3730a3; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>

    <h2>🛠️ Panel Testing Backend Undangan Digital</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    @auth
        <div class="card">
            <h3>Selamat Datang, {{ auth()->user()->name }}</h3>
            <p>Role: <span class="badge">{{ auth()->user()->role }}</span></p>
            <p>Sisa Kuota Undangan: <span class="badge" style="background: #d1fae5; color: #065f46;">{{ auth()->user()->kuota }}</span></p>
            
            <a href="{{ route('customer.request.quota') }}" target="_blank">
                <button style="background: #25d366;">📱 Request Tambah Kuota via WhatsApp Admin</button>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background: #dc2626; margin-top: 10px;">Logout</button>
            </form>
        </div>

        <!-- Form Test Buat Undangan -->
        <div class="card">
            <h3>💌 Test Buat Undangan Baru</h3>
            <form action="{{ route('customer.invitations.store') }}" method="POST">
                @csrf
                <input type="hidden" name="template_id" value="1">
                <label>Slug Permanen (Contoh: budi-siti):</label>
                <input type="text" name="slug" placeholder="budi-siti" required>

                <label>Nama Panggilan Pria:</label>
                <input type="text" name="nama_panggilan_pria" placeholder="Budi" required>
                <label>Nama Lengkap Pria:</label>
                <input type="text" name="nama_lengkap_pria" placeholder="Budi Santoso, S.Kom" required>

                <label>Nama Panggilan Wanita:</label>
                <input type="text" name="nama_panggilan_wanita" placeholder="Siti" required>
                <label>Nama Lengkap Wanita:</label>
                <input type="text" name="nama_lengkap_wanita" placeholder="Siti Aminah, A.Md" required>

                <button type="submit">Buat Undangan (-1 Kuota)</button>
            </form>
        </div>
    @else
        <!-- Form Login & Register -->
        <div class="card">
            <h3>🔐 Test Login</h3>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>

        <div class="card">
            <h3>📝 Test Register (Kuota Awal = 0)</h3>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Nama Lengkap" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="No WhatsApp (Opsional)">
                <input type="password" name="password" placeholder="Password (Min. 8 karakter)" required>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
                <button type="submit">Register Akun Baru</button>
            </form>
        </div>
    @endauth


    @auth
    <div class="card">
        <h3>Selamat Datang, {{ auth()->user()->name }}</h3>
        p>Role: <span class="badge">{{ auth()->user()->role }}</span></p>

        <!-- KHUSUS PANEL ADMIN -->
        @if(auth()->user()->role === 'admin')
            <hr style="margin: 15px 0;">
            <h4 style="color: #b91c1c;">👑 Panel Kontrol Admin</h4>
            <p>Daftar Customer di Sistem:</p>
            
            <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <tr style="background: #f3f4f6;">
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Kuota</th>
                    <th>Aksi Top-Up</th>
                </tr>
                @foreach(\App\Models\User::where('role', 'customer')->get() as $cust)
                <tr>
                    <td>{{ $cust->name }}</td>
                    <td>{{ $cust->email }}</td>
                    <td><b>{{ $cust->kuota }}</b></td>
                    <td>
                        <!-- Form Tambah Kuota oleh Admin -->
                        <form action="{{ route('admin.users.topup', $cust->id) }}" method="POST" style="display: flex; gap: 5px;">
                            @csrf
                            <input type="number" name="jumlah" value="5" min="1" style="width: 60px; padding: 4px;" required>
                            <button type="submit" style="padding: 4px 8px; background: #059669; font-size: 12px;">Tambah</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        @endif

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 15px;">
            @csrf
            <button type="submit" style="background: #dc2626;">Logout</button>
        </form>
    </div>
@endauth
</body>
</html>