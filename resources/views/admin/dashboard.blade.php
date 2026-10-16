<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Web Undangan</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 30px auto; padding: 20px; line-height: 1.6; background: #f3f4f6; color: #333; }
        .header { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .nav-bar { background: white; padding: 12px 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; gap: 15px; }
        .nav-bar a { text-decoration: none; color: #4f46e5; font-weight: bold; font-size: 14px; }
        .nav-bar a:hover { color: #3730a3; text-decoration: underline; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { margin: 0; color: #6b7280; font-size: 14px; }
        .stat-card p { font-size: 24px; font-weight: bold; color: #1f2937; margin: 10px 0 0 0; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2, h3 { color: #1f2937; margin-top: 0; }
        .btn { background: #dc2626; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn:hover { background: #b91c1c; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f9fafb; }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <h2>🛡️ Admin Panel - Vano Digital Invitation</h2>
            <p style="margin: 0; color: #6b7280; font-size: 14px;">Logged in as: <b>{{ auth()->user()->name }}</b></p>
        </div>
        <div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn">Logout</button>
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

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <p>{{ $totalUsers }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Undangan</h3>
            <p>{{ $totalInvitations }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Template</h3>
            <p>{{ $totalTemplates }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Transaksi Sukses</h3>
            <p>Rp {{ number_format($totalTransactions, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="card">
        <h3>📜 Aktivitas Terbaru (Audit Trail)</h3>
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
                @forelse($recentLogs as $log)
                    <tr>
                        <td>{{ $log->created_at }}</td>
                        <td>{{ $log->user->name ?? 'System' }}</td>
                        <td><b>{{ $log->aksi }}</b></td>
                        <td>{{ $log->deskripsi }}</td>
                        <td>{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #9ca3af;">Belum ada log aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
