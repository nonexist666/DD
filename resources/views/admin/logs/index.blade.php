@extends('admin.layouts.app')

@section('title', 'Log Aktivitas - Beranjak Admin')

@push('styles')
<style>
    .panel { padding: 24px; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; }
    .panel-head { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
    .panel-head h3 { font-size: 22px; color: var(--text-main); font-weight: 700; }
    .panel-head span { font-size: 12px; color: var(--text-muted); }
    .search { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; }
    .search-field { flex: 1; min-width: 240px; position: relative; display: flex; align-items: center; }
    .search-field svg.ico { position: absolute; left: 14px; color: var(--text-muted); }
    .search-field input { width: 100%; padding: 12px 14px 12px 42px; border-radius: 10px; border: 1px solid var(--border); background: var(--surface); font-size: 13.5px; }
    .search-field input:focus { outline: none; border-color: var(--primary); }
    .btn-tan {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        background: var(--primary); color: #ffffff; padding: 12px 20px; font-size: 13px; font-weight: 600;
        border-radius: 10px; border: none; cursor: pointer; transition: background .2s ease, transform .2s ease;
    }
    .btn-tan:hover { background: var(--primary-hover); transform: translateY(-1px); }
    .btn-ghost {
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--surface-subtle); color: var(--text-muted); padding: 12px 18px; font-size: 13px; font-weight: 600;
        border-radius: 10px; border: 1px solid var(--border); cursor: pointer; transition: background .2s ease, color .2s ease;
    }
    .btn-ghost:hover { background: var(--border); color: var(--text-main); }
    .cell-time { color: var(--text-muted); font-size: 12px; }
    .cell-user { font-weight: 600; color: var(--text-main); }
    .cell-action { font-weight: 600; color: var(--primary); }
    .cell-ip { color: var(--text-muted); font-size: 12px; }
    .pager { margin-top: 20px; display: flex; justify-content: center; }
</style>
@endpush

@section('content')
    <main class="main">
        <header class="topbar glass reveal" style="--d:.05s">
            <div class="greet">Masuk sebagai <b>{{ auth()->user()->name }}</b>, Administrator</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-out">Keluar</button>
            </form>
        </header>

        <div class="page-head reveal" style="--d:.15s">
            <h2>Log Aktivitas</h2>
            <p>Riwayat lengkap seluruh tindakan penting yang dilakukan pengguna dan admin dalam platform.</p>
            <div class="rule"></div>
        </div>

        <section class="glass panel reveal" style="--d:.25s">
            <div class="panel-head">
                <h3>Jejak Audit</h3>
                <span>Urut dari yang terbaru</span>
            </div>

            <form action="{{ route('admin.logs.index') }}" method="GET" class="search">
                <div class="search-field">
                    <svg class="ico" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan aksi atau deskripsi log" aria-label="Cari log">
                </div>
                <button type="submit" class="btn-tan">Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.logs.index') }}" class="btn-ghost">Reset</a>
                @endif
            </form>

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
                        @forelse($logs as $log)
                            <tr>
                                <td class="cell-time">{{ $log->created_at }}</td>
                                <td class="cell-user">{{ $log->user->name ?? 'Sistem' }}</td>
                                <td><span class="cell-action">{{ $log->aksi }}</span></td>
                                <td class="cell-desc">{{ $log->deskripsi }}</td>
                                <td class="cell-ip">{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="5">Tidak ada log aktivitas yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pager">
                {{ $logs->withQueryString()->links() }}
            </div>
        </section>
    </main>
@endsection
