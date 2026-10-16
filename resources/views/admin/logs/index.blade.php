<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas - Admin Panel</title>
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
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f9fafb; }
        .search-box { display: flex; gap: 10px; margin-bottom: 15px; }
        .search-box input { flex: 1; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <h2>📜 Log Aktivitas (Audit Trail)</h2>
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

    <div class="card">
        <h3>Riwayat Aktivitas Sistem</h3>
        <form action="{{ route('admin.logs.index') }}" method="GET" class="search-box">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan aksi atau deskripsi...">
            <button type="submit" class="btn">Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.logs.index') }}" class="btn" style="background: #6b7280; text-align: center; line-height: normal;">Reset</a>
            @endif
        </form>

        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Deskripsi</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at }}</td>
                        <td>{{ $log->user->name ?? 'System' }}</td>
                        <td><b>{{ $log->aksi }}</b></td>
                        <td>{{ $log->deskripsi }}</td>
                        <td>{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #9ca3af;">Tidak ada log aktivitas ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 15px;">
            {{ $logs->withQueryString()->links() }}
        </div>
    </div>

</body>
</html>
