@extends('admin.layouts.app')

@section('title', 'Manajemen User & Kuota - Beranjak Admin')

@push('styles')
<style>
    .notice {
        display: flex; align-items: center; gap: 12px;
        padding: 16px 20px; margin-bottom: 24px; border-radius: 12px; font-size: 13.5px;
        background: var(--success-bg); border: 1px solid rgba(22, 163, 74, 0.3); color: var(--success);
    }
    .notice svg.ico { color: var(--success); }
    .panel { padding: 24px; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; }
    .panel-head { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; }
    .panel-head h3 { font-size: 22px; color: var(--text-main); font-weight: 700; }
    .panel-head span { font-size: 12px; color: var(--text-muted); }
    .cell-name { font-weight: 600; color: var(--text-main); }
    .cell-quota { font-weight: 700; color: var(--primary); }
    .pill { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; }
    .pill--admin { background: var(--primary-light); color: var(--primary); border: 1px solid rgba(37, 99, 235, 0.2); }
    .pill--user { background: var(--surface-subtle); color: var(--text-light); border: 1px solid var(--border); }
    .topup { display: flex; align-items: center; gap: 8px; }
    .topup input { width: 64px; padding: 8px 10px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); text-align: center; }
    .btn-tan {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        background: var(--primary); color: #ffffff; padding: 8px 14px; font-size: 12px; font-weight: 600;
        border-radius: 8px; border: none; cursor: pointer; transition: background .2s ease, transform .2s ease;
    }
    .btn-tan:hover { background: var(--primary-hover); transform: translateY(-1px); }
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
            <h2>Manajemen Pengguna</h2>
            <p>Kelola akun pengguna terdaftar dan lakukan penambahan kuota undangan secara instan.</p>
            <div class="rule"></div>
        </div>

        @if(session('success'))
            <div class="notice reveal" style="--d:.2s" role="status">
                <svg class="ico" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <section class="glass panel reveal" style="--d:.3s">
            <div class="panel-head">
                <h3>Daftar Pengguna</h3>
                <span>{{ $users->total() ?? $users->count() }} akun terdaftar</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Sisa Kuota</th>
                            <th>Total Undangan</th>
                            <th>Top-Up</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td><span class="cell-name">{{ $user->name }}</span></td>
                                <td class="cell-muted">{{ $user->email }}</td>
                                <td>
                                    <span class="pill {{ $user->role === 'admin' ? 'pill--admin' : 'pill--user' }}">{{ ucfirst($user->role) }}</span>
                                </td>
                                <td><span class="cell-quota">{{ $user->kuota }}</span></td>
                                <td class="cell-muted">{{ $user->invitations_count }} undangan</td>
                                <td>
                                    <form action="{{ route('admin.users.topup', $user->id) }}" method="POST" class="topup">
                                        @csrf
                                        <input type="number" name="jumlah" value="5" min="1" required aria-label="Jumlah top-up untuk {{ $user->name }}">
                                        <button type="submit" class="btn-tan">
                                            <svg class="ico" viewBox="0 0 24 24" style="width:15px;height:15px;"><path d="M12 5v14M5 12h14"/></svg>
                                            Top-Up
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pager">
                {{ $users->links() }}
            </div>
        </section>
    </main>
@endsection
