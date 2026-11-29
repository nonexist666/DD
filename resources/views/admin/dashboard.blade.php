@extends('admin.layouts.app')

@section('title', 'Admin Dashboard - Beranjak')

@section('content')
    <!-- Konten utama -->
    <main class="main">
        <header class="topbar glass reveal" style="--d:.05s">
            <div class="topbar-actions">
                <a href="/" class="btn-home">
                    <svg class="ico" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Beranda
                </a>
                <div class="greet">Masuk sebagai <b>{{ auth()->user()->name }}</b>, Administrator</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-out">Keluar</button>
            </form>
        </header>

        <div class="page-head reveal" style="--d:.15s">
            <h2>Ringkasan</h2>
            <p>Pantau statistik utama dan aktivitas terbaru platform undangan digital.</p>
            <div class="rule"></div>
        </div>

        <section class="stats">
            <article class="glass stat reveal" style="--d:.25s">
                <div class="stat-top">
                    <span class="stat-label">Total Pengguna</span>
                    <span class="stat-icon"><svg class="ico" viewBox="0 0 24 24"><circle cx="12" cy="8.5" r="3.5"/><path d="M5 20c.9-3.6 3.7-5.5 7-5.5s6.1 1.9 7 5.5"/></svg></span>
                </div>
                <div class="stat-value">{{ number_format($totalUsers) }}</div>
                <div class="stat-bar"></div>
            </article>

            <article class="glass stat reveal" style="--d:.35s">
                <div class="stat-top">
                    <span class="stat-label">Total Undangan</span>
                    <span class="stat-icon"><svg class="ico" viewBox="0 0 24 24"><path d="M4 6.5h16v11H4z"/><path d="M4 6.5l8 6 8-6"/></svg></span>
                </div>
                <div class="stat-value">{{ number_format($totalInvitations) }}</div>
                <div class="stat-bar"></div>
            </article>

            <article class="glass stat reveal" style="--d:.45s">
                <div class="stat-top">
                    <span class="stat-label">Total Template</span>
                    <span class="stat-icon"><svg class="ico" viewBox="0 0 24 24"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="16" height="7" rx="1.5"/></svg></span>
                </div>
                <div class="stat-value">{{ number_format($totalTemplates) }}</div>
                <div class="stat-bar"></div>
            </article>

            <article class="glass stat reveal" style="--d:.55s">
                <div class="stat-top">
                    <span class="stat-label">Transaksi Sukses</span>
                    <span class="stat-icon"><svg class="ico" viewBox="0 0 24 24"><rect x="3.5" y="6" width="17" height="12" rx="2"/><path d="M3.5 10h17M7 14.5h4"/></svg></span>
                </div>
                <div class="stat-value"><small>Rp</small>{{ number_format($totalTransactions, 0, ',', '.') }}</div>
                <div class="stat-bar"></div>
            </article>
        </section>

        @if(session('success'))
            <div class="glass" style="padding: 16px 20px; margin-bottom: 24px; color: var(--success); border-color: rgba(22, 163, 74, 0.3);">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="glass" style="padding: 16px 20px; margin-bottom: 24px; color: var(--danger); border-color: rgba(220, 38, 38, 0.3);">
                {{ session('error') }}
            </div>
        @endif

        <!-- Transaksi Top-Up Menunggu ACC (Pending) -->
        <section class="glass panel reveal" style="--d:.6s; margin-bottom: 28px;">
            <div class="panel-head">
                <h3>Top-Up Kuota Menunggu ACC</h3>
                <span>Verifikasi transfer screenshot WhatsApp</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu Order</th>
                            <th>Customer</th>
                            <th>Order ID</th>
                            <th>Jumlah Kuota</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi ACC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingTransactions as $tx)
                            <tr>
                                <td class="cell-muted">{{ $tx->created_at }}</td>
                                <td>
                                    <b>{{ $tx->user->name ?? '-' }}</b><br>
                                    <span class="cell-muted">{{ $tx->user->email ?? '-' }}</span>
                                </td>
                                <td><code>{{ $tx->order_id }}</code></td>
                                <td><b>+{{ $tx->jumlah_kuota }} Kuota</b></td>
                                <td>Rp {{ number_format($tx->amount, 0, ',', '.') }}</td>
                                <td><span class="tag" style="background: rgba(37, 99, 235, 0.1); color: var(--primary);">Pending / Cek WA</span></td>
                                <td>
                                    <form action="{{ route('admin.transactions.approve', $tx->id) }}" method="POST" onsubmit="return confirm('Setujui (ACC) pembayaran top-up ini dan tambahkan kuota ke customer?');">
                                        @csrf
                                        <button type="submit" class="btn-approve">
                                            <svg class="ico" style="width: 14px; height: 14px; stroke: currentColor;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                            ACC Pembayaran
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="7">Tidak ada transaksi top-up yang menunggu ACC.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="glass panel reveal" style="--d:.65s">
            <div class="panel-head">
                <h3>Aktivitas Terbaru</h3>
                <span>Jejak audit sistem</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLogs as $log)
                            <tr>
                                <td class="cell-muted">{{ $log->created_at }}</td>
                                <td>{{ $log->user->name ?? 'Sistem' }}</td>
                                <td class="cell-action">{{ $log->aksi }}</td>
                                <td>{{ $log->deskripsi }}</td>
                                <td class="cell-muted">{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="5">Belum ada log aktivitas tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
