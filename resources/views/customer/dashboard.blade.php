@extends('customer.layouts.app')

@section('title', 'Dashboard - Beranjak')

@section('content')
    <div class="page-head page-head--row reveal" style="--d:.1s">
        <div>
            <h2>Dashboard</h2>
            <p>Ringkasan undangan, kuota, dan aktivitas terakhir Anda.</p>
            <div class="rule"></div>
        </div>
        <div class="page-actions">
            <a href="{{ route('customer.invitations.create') }}" class="btn btn-tan">
                <i data-lucide="circle-plus" class="ico"></i> Buat Undangan
            </a>
            <a href="{{ route('customer.topup') }}" class="btn btn-ghost">
                <i data-lucide="wallet" class="ico"></i> Top-Up Kuota
            </a>
        </div>
    </div>

    @include('customer.partials.alerts')

    <section class="stats reveal" style="--d:.15s">
        <article class="stat">
            <div class="stat-top">
                <span class="stat-label">Undangan Saya</span>
                <span class="stat-icon"><i data-lucide="mail" class="ico"></i></span>
            </div>
            <div class="stat-value">{{ number_format($summary['invitations']) }}</div>
            <div class="stat-hint">{{ $invitations->where('status', 'active')->count() }} aktif &middot; {{ $invitations->where('status', 'expired')->count() }} kedaluwarsa</div>
        </article>

        <article class="stat">
            <div class="stat-top">
                <span class="stat-label">Sisa Kuota</span>
                <span class="stat-icon"><i data-lucide="wallet" class="ico"></i></span>
            </div>
            <div class="stat-value">{{ number_format($summary['kuota']) }}</div>
            <div class="stat-hint">1 undangan = 1 kuota</div>
        </article>

        <article class="stat">
            <div class="stat-top">
                <span class="stat-label">Total Tamu</span>
                <span class="stat-icon"><i data-lucide="users" class="ico"></i></span>
            </div>
            <div class="stat-value">{{ number_format($summary['guests']) }}</div>
            <div class="stat-hint">Tamu yang diundang</div>
        </article>

        <article class="stat">
            <div class="stat-top">
                <span class="stat-label">Konfirmasi RSVP</span>
                <span class="stat-icon"><i data-lucide="clipboard-check" class="ico"></i></span>
            </div>
            <div class="stat-value">{{ number_format($summary['rsvps']) }}</div>
            <div class="stat-hint">Tamu yang mengonfirmasi</div>
        </article>
    </section>

    <div class="content-split reveal" style="--d:.2s">
        <div class="stack">
            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="mail" class="ico"></i></span>
                        <div>
                            <h3>Undangan Saya</h3>
                            <p>Kelola seluruh undangan digital Anda.</p>
                        </div>
                    </div>
                    <a href="{{ route('customer.invitations.create') }}" class="btn btn-ghost btn-sm">
                        <i data-lucide="circle-plus" class="ico"></i> Baru
                    </a>
                </div>

                @if($invitations->count())
                    <div class="desktop-only table-wrap">
                        <table class="data">
                            <thead>
                                <tr>
                                    <th>Undangan</th>
                                    <th>Paket</th>
                                    <th>Tamu / RSVP</th>
                                    <th>Masa Tayang</th>
                                    <th>Status</th>
                                    <th style="text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invitations as $inv)
                                    <tr>
                                        <td>
                                            <span class="cell-name">{{ $inv->nama_panggilan_pria }} &amp; {{ $inv->nama_panggilan_wanita }}</span>
                                            <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" rel="noopener" class="slug-link">
                                                /invitation/{{ $inv->slug }}
                                            </a>
                                        </td>
                                        <td><span class="tag tag--primary">{{ $inv->packageLabel() }}</span></td>
                                        <td>
                                            <span class="cell-strong">{{ $inv->guests_count }}</span>
                                            <span class="cell-muted">{{ $inv->rsvps_count }} RSVP &middot; {{ $inv->wishes_count }} ucapan</span>
                                        </td>
                                        <td>
                                            <span class="cell-muted">{{ $inv->tayang_mulai ? \Illuminate\Support\Carbon::parse($inv->tayang_mulai)->format('d M Y') : '-' }}</span>
                                            <span class="cell-muted">s/d {{ $inv->tayang_berakhir ? \Illuminate\Support\Carbon::parse($inv->tayang_berakhir)->format('d M Y') : '-' }}</span>
                                        </td>
                                        <td>
                                            @if($inv->status === 'active')
                                                <span class="tag tag--success">Aktif</span>
                                            @elseif($inv->status === 'expired')
                                                <span class="tag tag--danger">Kedaluwarsa</span>
                                            @else
                                                <span class="tag">Draft</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="row-actions" style="justify-content:flex-end;">
                                                <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-icon" title="Lihat undangan" aria-label="Lihat undangan">
                                                    <i data-lucide="eye" class="ico"></i>
                                                </a>
                                                <a href="{{ route('customer.invitations.edit', $inv->id) }}" class="btn btn-ghost btn-icon" title="Edit undangan" aria-label="Edit undangan">
                                                    <i data-lucide="pencil" class="ico"></i>
                                                </a>
                                                <a href="{{ route('customer.guests.export.rsvp', $inv->id) }}" class="btn btn-ghost btn-icon" title="Export RSVP" aria-label="Export RSVP">
                                                    <i data-lucide="download" class="ico"></i>
                                                </a>
                                                <a href="{{ route('customer.guests.export.wishes', $inv->id) }}" class="btn btn-ghost btn-icon" title="Export ucapan" aria-label="Export ucapan">
                                                    <i data-lucide="heart" class="ico"></i>
                                                </a>
                                                <form action="{{ route('customer.invitations.destroy', $inv->id) }}" method="POST" onsubmit="return confirm('Hapus undangan ini? Tindakan tidak dapat dibatalkan.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-icon" title="Hapus undangan" aria-label="Hapus undangan">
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

                    <div class="inv-carousel mobile-only" id="inv-carousel">
                        <div class="inv-car-head">
                            <span class="muted-small">{{ $invitations->count() }} undangan</span>
                            <div class="inv-car-nav">
                                <button type="button" class="inv-car-btn" data-dir="-1" aria-label="Sebelumnya">
                                    <i data-lucide="chevron-left" class="ico"></i>
                                </button>
                                <button type="button" class="inv-car-btn" data-dir="1" aria-label="Selanjutnya">
                                    <i data-lucide="chevron-right" class="ico"></i>
                                </button>
                            </div>
                        </div>
                        <div class="inv-car-track">
                            @foreach($invitations as $inv)
                                @include('customer.partials.invitation-card', ['inv' => $inv])
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="empty">
                        <div class="empty-icon"><i data-lucide="mail" class="ico"></i></div>
                        <h4>Belum ada undangan</h4>
                        <p>Buat undangan digital pertama Anda. Setiap undangan memakai 1 kuota.</p>
                        <a href="{{ route('customer.invitations.create') }}" class="btn btn-tan">
                            <i data-lucide="circle-plus" class="ico"></i> Buat Undangan Baru
                        </a>
                    </div>
                @endif
            </section>
        </div>

        <div class="stack">
            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="zap" class="ico"></i></span>
                        <div>
                            <h3>Aksi Cepat</h3>
                            <p>Menu yang sering dipakai.</p>
                        </div>
                    </div>
                </div>
                <div class="info-list">
                    <a href="{{ route('customer.templates.index') }}" class="info-item">
                        <span class="info-icon"><i data-lucide="layout-template" class="ico"></i></span>
                        <div>
                            <b>Katalog template</b>
                            <span>Jelajahi semua tema undangan.</span>
                        </div>
                    </a>
                    <a href="{{ route('customer.invitations.create') }}" class="info-item">
                        <span class="info-icon"><i data-lucide="circle-plus" class="ico"></i></span>
                        <div>
                            <b>Buat undangan baru</b>
                            <span>Pilih template, paket, dan slug.</span>
                        </div>
                    </a>
                    <a href="{{ route('customer.topup') }}" class="info-item">
                        <span class="info-icon"><i data-lucide="wallet" class="ico"></i></span>
                        <div>
                            <b>Top-up kuota</b>
                            <span>Paket 5, 15, atau 30 kuota.</span>
                        </div>
                    </a>
                    <a href="{{ route('customer.guests.index') }}" class="info-item">
                        <span class="info-icon"><i data-lucide="users" class="ico"></i></span>
                        <div>
                            <b>Manajemen tamu</b>
                            <span>Tambah, impor, dan ekspor tamu.</span>
                        </div>
                    </a>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="receipt" class="ico"></i></span>
                        <div>
                            <h3>Transaksi Terakhir</h3>
                            <p>Riwayat pembelian kuota.</p>
                        </div>
                    </div>
                </div>

                @if($transactions->count())
                    <div class="info-list">
                        @foreach($transactions as $trx)
                            <div class="info-item">
                                <span class="info-icon"><i data-lucide="credit-card" class="ico"></i></span>
                                <div style="min-width:0;">
                                    <b>{{ $trx->jumlah_kuota }} kuota &middot; Rp {{ number_format($trx->amount, 0, ',', '.') }}</b>
                                    <span>{{ $trx->created_at?->format('d M Y H:i') }} &middot;
                                        @if($trx->status === 'success')
                                            <span class="tag tag--success">Sukses</span>
                                        @elseif($trx->status === 'pending')
                                            <span class="tag tag--warning">Menunggu</span>
                                        @else
                                            <span class="tag tag--danger">Gagal</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('customer.topup') }}" class="btn btn-ghost btn-block" style="margin-top:16px;">
                        <i data-lucide="arrow-right" class="ico"></i> Lihat Semua Transaksi
                    </a>
                @else
                    <p class="muted-small">Belum ada transaksi top-up.</p>
                @endif
            </section>

            <section class="panel contact-card">
                <div class="contact-icon"><i data-lucide="message-circle" class="ico"></i></div>
                <h4>Butuh bantuan?</h4>
                <p>Tim admin siap membantu proses undangan dan pembayaran Anda.</p>
                <a href="{{ route('customer.help') }}" class="btn btn-ghost btn-block">
                    <i data-lucide="circle-help" class="ico"></i> Buka Halaman Bantuan
                </a>
            </section>
        </div>
    </div>
@endsection
