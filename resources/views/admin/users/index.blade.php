<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User & Kuota - Admin Panel</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 30px auto; padding: 20px; line-height: 1.6; background: #f3f4f6; color: #333; }
        .header { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .nav-bar { background: white; padding: 12px 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; gap: 15px; }
        .nav-bar a { text-decoration: none; color: #4f46e5; font-weight: bold; font-size: 14px; }
        .nav-bar a:hover { color: #3730a3; text-decoration: underline; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2, h3 { color: #1f2937; margin-top: 0; }
        .btn { background: #4f46e5; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 13px; display: inline-block; }
        .btn:hover { background: #4338ca; }
        .btn-success { background: #059669; }
        .btn-success:hover { background: #047857; }
        .alert { background: #d1fae5; color: #065f46; padding: 12px; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f9fafb; }
        input[type="number"] { width: 70px; padding: 4px; }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <h2>👥 Manajemen User & Kuota</h2>
            <p style="margin: 0; color: #6b7280; font-size: 14px;">Admin Panel</p>
        </div>
        <div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn" style="background: #dc2626;">Logout</button>
            </form>
        </div>
    </div>

    <div class="nav-bar">
        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.users.index') }}">👥 Manajemen User & Kuota</a>
        <a href="{{ route('admin.templates.index') }}">🎨 Katalog Template</a>
        <a href="{{ route('admin.settings.index') }}">⚙️ Pengaturan Sistem</a>
        <a href="{{ route('admin.logs.index') }}">📜 Log Aktivitas</a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h3>Daftar Pengguna Terdaftar</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Sisa Kuota</th>
                    <th>Total Undangan</th>
                    <th>Aksi Top-Up Kuota</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><b>{{ ucfirst($user->role) }}</b></td>
                        <td>{{ $user->kuota }}</td>
                        <td>{{ $user->invitations_count }} Undangan</td>
                        <td>
                            <form action="{{ route('admin.users.topup', $user->id) }}" method="POST" style="display: flex; gap: 5px; align-items: center;">
                                @csrf
                                <input type="number" name="jumlah" value="5" min="1" required>
                                <button type="submit" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Tambah Kuota</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 15px;">
            {{ $users->links() }}
        </div>
    </div>

</body>
</html>
