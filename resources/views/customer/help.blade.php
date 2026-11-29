@extends('customer.layouts.app')

@section('title', 'Bantuan - Beranjak')

@section('content')
    @php
        $waHelp = urlencode(
            "Halo Admin, saya {$user->name} ({$user->email}) membutuhkan bantuan terkait akun undangan digital saya. "
        );
    @endphp

    <div class="page-head reveal" style="--d:.1s">
        <h2>Bantuan &amp; Kuota Manual</h2>
        <p>Panduan singkat, pertanyaan umum, dan kontak admin untuk penambahan kuota manual.</p>
        <div class="rule"></div>
    </div>

    @include('customer.partials.alerts')

    <div class="content-split reveal" style="--d:.15s">
        <div class="stack">
            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="book-open" class="ico"></i></span>
                        <div>
                            <h3>Panduan Cepat</h3>
                            <p>Mulai dari sini.</p>
                        </div>
                    </div>
                </div>
                <div class="info-list">
                    <a href="{{ route('customer.invitations.create') }}" class="info-item">
                        <span class="info-icon"><i data-lucide="circle-plus" class="ico"></i></span>
                        <div><b>Membuat undangan</b><span>Pilih template, paket, dan isi data mempelai.</span></div>
                    </a>
                    <a href="{{ route('customer.dashboard') }}" class="info-item">
                        <span class="info-icon"><i data-lucide="pencil" class="ico"></i></span>
                        <div><b>Mengedit undangan</b><span>Buka Dashboard, lalu klik ikon pensil pada undangan.</span></div>
                    </a>
                    <a href="{{ route('customer.guests.index') }}" class="info-item">
                        <span class="info-icon"><i data-lucide="users" class="ico"></i></span>
                        <div><b>Mengelola tamu</b><span>Tambah manual atau impor CSV, lalu ekspor rekap.</span></div>
                    </a>
                    <a href="{{ route('customer.topup') }}" class="info-item">
                        <span class="info-icon"><i data-lucide="wallet" class="ico"></i></span>
                        <div><b>Top-up kuota</b><span>Beli paket kuota dan konfirmasi pembayaran.</span></div>
                    </a>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="circle-help" class="ico"></i></span>
                        <div>
                            <h3>Pertanyaan Umum</h3>
                            <p>Jawaban untuk kendala yang sering muncul.</p>
                        </div>
                    </div>
                </div>

                <details class="faq">
                    <summary>Berapa lama masa tayang undangan? <i data-lucide="chevron-down" class="ico"></i></summary>
                    <div class="faq-body">Undangan aktif selama 4 bulan sejak dibuat. Setelah masa tayang berakhir, undangan tidak dapat diakses tamu hingga diperpanjang.</div>
                </details>
                <details class="faq">
                    <summary>Apakah slug undangan bisa diubah? <i data-lucide="chevron-down" class="ico"></i></summary>
                    <div class="faq-body">Slug bersifat permanen agar link yang sudah dibagikan tidak rusak. Pastikan slug sudah benar sebelum membuat undangan.</div>
                </details>
                <details class="faq">
                    <summary>Bagaimana cara menambah kuota manual? <i data-lucide="chevron-down" class="ico"></i></summary>
                    <div class="faq-body">Pilih paket di halaman Top-Up Kuota, lakukan pembayaran, lalu kirim screenshot bukti transfer ke admin melalui WhatsApp. Admin akan menambahkan kuota secara manual.</div>
                </details>
                <details class="faq">
                    <summary>Mengapa kuota tidak bertambah setelah membayar? <i data-lucide="chevron-down" class="ico"></i></summary>
                    <div class="faq-body">Pembayaran otomatis melalui Midtrans biasanya langsung menambah kuota. Jika belum, kirim Order ID dan bukti pembayaran ke admin untuk diverifikasi.</div>
                </details>
                <details class="faq">
                    <summary>Format CSV untuk impor tamu seperti apa? <i data-lucide="chevron-down" class="ico"></i></summary>
                    <div class="faq-body">Baris pertama adalah header. Kolom pertama berisi nama tamu, kolom kedua nomor WhatsApp (opsional). Contoh: <code>nama_tamu,no_whatsapp</code>.</div>
                </details>
            </section>
        </div>

        <div class="stack">
            <section class="panel contact-card">
                <div class="contact-icon"><i data-lucide="message-circle" class="ico"></i></div>
                <h4>Chat Admin via WhatsApp</h4>
                <p>Konsultasi undangan, verifikasi pembayaran, atau request kuota manual.</p>
                <a href="https://wa.me/{{ $whatsappAdmin }}?text={{ $waHelp }}" target="_blank" rel="noopener" class="btn btn-ok btn-block">
                    <i data-lucide="message-circle" class="ico"></i> Buka WhatsApp
                </a>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="clock" class="ico"></i></span>
                        <div>
                            <h3>Jam Layanan</h3>
                        </div>
                    </div>
                </div>
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-icon"><i data-lucide="calendar-days" class="ico"></i></span>
                        <div><b>Senin &ndash; Jumat</b><span>09.00 &ndash; 17.00 WIB</span></div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"><i data-lucide="calendar-days" class="ico"></i></span>
                        <div><b>Sabtu</b><span>09.00 &ndash; 13.00 WIB</span></div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"><i data-lucide="info" class="ico"></i></span>
                        <div><b>Minggu &amp; hari libur</b><span>Pesan akan dibalas pada hari kerja berikutnya.</span></div>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="shield-check" class="ico"></i></span>
                        <div>
                            <h3>Data Akun</h3>
                        </div>
                    </div>
                </div>
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-icon"><i data-lucide="mail" class="ico"></i></span>
                        <div><b>{{ $user->name }}</b><span>{{ $user->email }}</span></div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"><i data-lucide="wallet" class="ico"></i></span>
                        <div><b>{{ (int) $user->kuota }} kuota tersisa</b><span>Gunakan menu Top-Up Kuota untuk menambah.</span></div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
