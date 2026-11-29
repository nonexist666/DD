@extends('customer.layouts.app')

@section('title', 'Manajemen Tamu - Beranjak')

@section('content')
    <div class="page-head page-head--row reveal" style="--d:.1s">
        <div>
            <h2>Manajemen Tamu</h2>
            <p>Tambah tamu satu per satu, impor dari CSV, dan ekspor rekap RSVP atau ucapan.</p>
            <div class="rule"></div>
        </div>
        <div class="page-actions">
            <a href="{{ route('customer.dashboard') }}" class="btn btn-ghost">
                <i data-lucide="layout-dashboard" class="ico"></i> Dashboard
            </a>
        </div>
    </div>

    @include('customer.partials.alerts')

    @forelse($invitations as $inv)
        <section class="panel reveal" style="--d:.{{ $loop->index + 1 }}s;margin-bottom:24px;">
            <div class="panel-head">
                <div class="panel-head-group">
                    <span class="head-icon"><i data-lucide="users" class="ico"></i></span>
                    <div>
                        <h3>{{ $inv->nama_panggilan_pria }} &amp; {{ $inv->nama_panggilan_wanita }}</h3>
                        <p>
                            <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" rel="noopener" class="slug-link">/{{ $inv->slug }}</a>
                            &middot; {{ $inv->guests_count }} tamu &middot; {{ $inv->rsvps_count }} RSVP &middot; {{ $inv->wishes_count }} ucapan
                        </p>
                    </div>
                </div>
                <div class="page-actions">
                    <a href="{{ route('customer.invitations.edit', $inv->id) }}" class="btn btn-ghost btn-sm">
                        <i data-lucide="pencil" class="ico"></i> Edit Undangan
                    </a>
                </div>
            </div>

            @if($inv->guests->count())
                <div class="table-wrap">
                    <table class="data">
                        <thead>
                            <tr>
                                <th>Nama Tamu</th>
                                <th>No. WhatsApp</th>
                                <th>Status Kirim</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inv->guests as $guest)
                                <tr>
                                    <td><span class="cell-name">{{ $guest->nama_tamu }}</span></td>
                                    <td><span class="cell-muted">{{ $guest->no_whatsapp ?: '-' }}</span></td>
                                    <td>
                                        @if($guest->status_kirim === 'sudah')
                                            <span class="tag tag--success">Sudah dikirim</span>
                                        @else
                                            <span class="tag tag--warning">Belum dikirim</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="row-actions" style="justify-content:flex-end;">
                                            @if($guest->status_kirim !== 'sudah')
                                                <form action="{{ route('customer.guests.mark.sent', [$inv->id, $guest->id]) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-ok btn-sm">
                                                        <i data-lucide="send" class="ico"></i> Tandai Terkirim
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('customer.guests.destroy', [$inv->id, $guest->id]) }}" method="POST" onsubmit="return confirm('Hapus tamu ini dari daftar?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon btn-sm" title="Hapus tamu" aria-label="Hapus tamu">
                                                    <i data-lucide="trash-2" class="ico"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty" style="padding:28px 16px;">
                    <div class="empty-icon"><i data-lucide="user-plus" class="ico"></i></div>
                    <h4>Belum ada tamu</h4>
                    <p>Tambahkan tamu pertama melalui formulir di bawah.</p>
                </div>
            @endif

            <div class="guest-add">
                <h4 style="font-size:13px;margin-bottom:10px;">Tambah Tamu</h4>
                <form action="{{ route('customer.guests.store', $inv->id) }}" method="POST">
                    @csrf
                    <div class="guest-form-grid">
                        <div class="field">
                            <label for="nama-{{ $inv->id }}">Nama Tamu</label>
                            <input type="text" id="nama-{{ $inv->id }}" name="nama_tamu" required placeholder="Budi Santoso">
                        </div>
                        <div class="field">
                            <label for="wa-{{ $inv->id }}">No. WhatsApp (opsional)</label>
                            <input type="text" id="wa-{{ $inv->id }}" name="no_whatsapp" placeholder="628512345678">
                        </div>
                        <button type="submit" class="btn btn-tan">
                            <i data-lucide="user-plus" class="ico"></i> Tambah
                        </button>
                    </div>
                </form>

                <div class="guest-import">
                    <form action="{{ route('customer.guests.import', $inv->id) }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                        @csrf
                        <input type="file" name="file_csv" accept=".csv,text/csv" required>
                        <button type="submit" class="btn btn-ghost btn-sm">
                            <i data-lucide="upload" class="ico"></i> Impor CSV
                        </button>
                    </form>

                    <div class="guest-actions" style="margin:0;">
                        <a href="{{ route('customer.guests.export.rsvp', $inv->id) }}" class="btn btn-ghost btn-sm">
                            <i data-lucide="download" class="ico"></i> Export RSVP
                        </a>
                        <a href="{{ route('customer.guests.export.wishes', $inv->id) }}" class="btn btn-ghost btn-sm">
                            <i data-lucide="heart" class="ico"></i> Export Ucapan
                        </a>
                    </div>
                </div>
                <p class="muted-small" style="margin-top:10px;">Format CSV: kolom pertama nama tamu, kolom kedua nomor WhatsApp (opsional).</p>
            </div>
        </section>
    @empty
        <section class="panel reveal" style="--d:.15s">
            <div class="empty">
                <div class="empty-icon"><i data-lucide="users" class="ico"></i></div>
                <h4>Belum ada undangan</h4>
                <p>Buat undangan terlebih dahulu sebelum menambahkan tamu.</p>
                <a href="{{ route('customer.invitations.create') }}" class="btn btn-tan">
                    <i data-lucide="circle-plus" class="ico"></i> Buat Undangan
                </a>
            </div>
        </section>
    @endforelse
@endsection
