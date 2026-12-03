@extends('customer.layouts.app')

@section('title', 'Edit Undangan - Beranjak')

@section('content')
    <header class="topbar glass reveal" style="--d:.05s">
        <div class="greet">Edit Undangan &middot; Slug: <b>{{ $invitation->slug }}</b> | Paket: <span class="tag" style="text-transform: uppercase;">{{ $invitation->packageLabel() }}</span></div>
        <a href="{{ route('customer.dashboard') }}" class="btn btn-ghost btn-sm">Kembali ke Dashboard</a>
    </header>

    <div class="page-head reveal" style="--d:.15s">
        <h2>Edit Detail Undangan</h2>
        <p>Sesuaikan informasi mempelai, waktu acara, kisah cinta, galeri foto, dan rekening kado.</p>
        <div class="rule"></div>
    </div>

    @if(session('success'))
        <div class="glass" style="padding: 16px 20px; margin-bottom: 24px; color: var(--success); border-color: rgba(22, 163, 74, 0.3);">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="glass" style="padding: 16px 20px; margin-bottom: 24px; color: var(--danger); border-color: rgba(220, 38, 38, 0.3);">
            <b>Terjadi Kesalahan:</b>
            <ul style="margin-left: 18px; margin-top: 6px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('warning'))
        <div class="glass" style="padding: 16px 20px; margin-bottom: 24px; color: var(--warning, #b45309); border-color: rgba(180, 83, 9, 0.3);">
            <b>Catatan Paket:</b>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    <section class="glass panel reveal" style="margin-bottom: 28px; --d:.2s">
        <h3>Paket {{ $package['label'] ?? $invitation->packageLabel() }}</h3>
        <p class="sub">{{ $package['description'] ?? '' }}</p>
        <div class="panel-rule"></div>

        <div class="info-list">
            @foreach(($package['limit_summary'] ?? []) as $limit)
                <div class="info-item">
                    <span class="info-icon"><i data-lucide="gauge" class="ico"></i></span>
                    <div>
                        <b>{{ $limit['label'] }}</b>
                        <span>
                            @if($limit['unlimited'])
                                Tanpa batas
                            @else
                                {{ $usage[$limit['key']] ?? 0 }} / {{ $limit['limit'] }}
                            @endif
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <form action="{{ route('customer.invitations.update', $invitation->id) }}" method="POST" enctype="multipart/form-data" class="reveal" style="--d:.25s">
        @csrf
        @method('PUT')

        <!-- INFORMASI UTAMA & MEMPELAI -->
        <section class="glass panel" style="margin-bottom: 28px;">
            <h3>Informasi Mempelai &amp; Foto Utama</h3>
            <p class="sub">Unggah foto utama dan lengkapi data mempelai pria serta wanita.</p>
            <div class="panel-rule"></div>

            <div class="field">
                <label>Foto Utama / Banner Mempelai:</label>
                @if($invitation->foto_utama)
                    <div style="margin-bottom: 12px;">
                        <img src="{{ asset('storage/' . $invitation->foto_utama) }}" alt="Foto Utama" style="max-width: 200px; border-radius: 10px; border: 1px solid var(--border);">
                    </div>
                @endif
                <input type="file" name="foto_utama" accept="image/*">
                <span class="field-hint">Format JPG/PNG, maksimal 4MB.</span>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label>Nama Panggilan Pria:</label>
                    <input type="text" name="nama_panggilan_pria" value="{{ old('nama_panggilan_pria', $invitation->nama_panggilan_pria) }}" required>
                </div>
                <div class="field">
                    <label>Nama Panggilan Wanita:</label>
                    <input type="text" name="nama_panggilan_wanita" value="{{ old('nama_panggilan_wanita', $invitation->nama_panggilan_wanita) }}" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label>Nama Lengkap Pria:</label>
                    <input type="text" name="nama_lengkap_pria" value="{{ old('nama_lengkap_pria', $invitation->nama_lengkap_pria) }}" required>
                </div>
                <div class="field">
                    <label>Nama Lengkap Wanita:</label>
                    <input type="text" name="nama_lengkap_wanita" value="{{ old('nama_lengkap_wanita', $invitation->nama_lengkap_wanita) }}" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label>Nama Orang Tua Pria:</label>
                    <input type="text" name="nama_ortu_pria" value="{{ old('nama_ortu_pria', $invitation->nama_ortu_pria) }}" placeholder="Bpk. ... &amp; Ibu ...">
                </div>
                <div class="field">
                    <label>Nama Orang Tua Wanita:</label>
                    <input type="text" name="nama_ortu_wanita" value="{{ old('nama_ortu_wanita', $invitation->nama_ortu_wanita) }}" placeholder="Bpk. ... &amp; Ibu ...">
                </div>
            </div>
        </section>

        <!-- ACARA (EVENTS) -->
        @if($invitation->hasPackageFeature('events'))
        <section class="glass panel" style="margin-bottom: 28px;">
            <h3>Jadwal Acara (Akad &amp; Resepsi)</h3>
            <p class="sub">Tentukan jadwal, lokasi, dan peta acara pernikahan.</p>
            <div class="panel-rule"></div>

            <div id="events-container">
                @forelse($invitation->events as $idx => $ev)
                    <div style="background: var(--surface-subtle); padding: 20px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 16px;">
                        <div class="field">
                            <label>Nama Acara:</label>
                            <input type="text" name="events[{{ $idx }}][nama_acara]" value="{{ $ev->nama_acara }}" required placeholder="Contoh: Akad Nikah / Resepsi">
                        </div>
                        <div class="form-grid">
                            <div class="field">
                                <label>Tanggal &amp; Waktu:</label>
                                <input type="datetime-local" name="events[{{ $idx }}][tanggal_waktu]" value="{{ date('Y-m-d\TH:i', strtotime($ev->tanggal_waktu)) }}" required>
                            </div>
                            <div class="field">
                                <label>Nama Tempat / Gedung:</label>
                                <input type="text" name="events[{{ $idx }}][lokasi_nama]" value="{{ $ev->lokasi_nama }}" required placeholder="Contoh: Gedung Serbaguna">
                            </div>
                        </div>
                        <div class="field">
                            <label>Alamat Lengkap:</label>
                            <textarea name="events[{{ $idx }}][lokasi_alamat]" rows="2" required placeholder="Alamat lokasi acara...">{{ $ev->lokasi_alamat }}</textarea>
                        </div>
                        <div class="field">
                            <label>Link Google Maps (Opsional):</label>
                            <input type="text" name="events[{{ $idx }}][google_maps_link]" value="{{ $ev->google_maps_link }}" placeholder="https://goo.gl/maps/...">
                        </div>
                    </div>
                @empty
                    <div style="background: var(--surface-subtle); padding: 20px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 16px;">
                        <div class="field">
                            <label>Nama Acara:</label>
                            <input type="text" name="events[0][nama_acara]" value="Akad Nikah" required placeholder="Contoh: Akad Nikah">
                        </div>
                        <div class="form-grid">
                            <div class="field">
                                <label>Tanggal &amp; Waktu:</label>
                                <input type="datetime-local" name="events[0][tanggal_waktu]" required>
                            </div>
                            <div class="field">
                                <label>Nama Tempat / Gedung:</label>
                                <input type="text" name="events[0][lokasi_nama]" required placeholder="Contoh: Gedung Serbaguna">
                            </div>
                        </div>
                        <div class="field">
                            <label>Alamat Lengkap:</label>
                            <textarea name="events[0][lokasi_alamat]" rows="2" required placeholder="Alamat lokasi acara..."></textarea>
                        </div>
                        <div class="field">
                            <label>Link Google Maps (Opsional):</label>
                            <input type="text" name="events[0][google_maps_link]" placeholder="https://goo.gl/maps/...">
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
        @else
            <section class="glass panel" style="margin-bottom: 28px;">
                <h3>Jadwal Acara (Akad &amp; Resepsi)</h3>
                <p class="sub">Fitur ini tidak termasuk dalam paket {{ $invitation->packageLabel() }}.</p>
            </section>
        @endif

        @if($invitation->hasPackageFeature('love_story'))
            <!-- KISAH CINTA (LOVE STORIES) -->
            <section class="glass panel" style="margin-bottom: 28px;">
                <h3>Kisah Cinta (Love Story)</h3>
                <p class="sub">Bagikan perjalanan cinta Anda bersama pasangan.</p>
                <div class="panel-rule"></div>

                <div id="stories-container">
                    @forelse($invitation->loveStories as $sIdx => $ls)
                        <div style="background: var(--surface-subtle); padding: 20px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 16px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label>Judul / Momen:</label>
                                    <input type="text" name="love_stories[{{ $sIdx }}][judul]" value="{{ $ls->judul }}" placeholder="Contoh: Pertama Bertemu">
                                </div>
                                <div class="field">
                                    <label>Tahun:</label>
                                    <input type="text" name="love_stories[{{ $sIdx }}][tahun]" value="{{ $ls->tahun }}" placeholder="2022">
                                </div>
                            </div>
                            <div class="field">
                                <label>Deskripsi Singkat:</label>
                                <textarea name="love_stories[{{ $sIdx }}][deskripsi]" rows="2" placeholder="Ceritakan momen singkat...">{{ $ls->deskripsi }}</textarea>
                            </div>
                        </div>
                    @empty
                        <div style="background: var(--surface-subtle); padding: 20px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 16px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label>Judul / Momen:</label>
                                    <input type="text" name="love_stories[0][judul]" placeholder="Contoh: Pertama Bertemu">
                                </div>
                                <div class="field">
                                    <label>Tahun:</label>
                                    <input type="text" name="love_stories[0][tahun]" placeholder="2022">
                                </div>
                            </div>
                            <div class="field">
                                <label>Deskripsi Singkat:</label>
                                <textarea name="love_stories[0][deskripsi]" rows="2" placeholder="Ceritakan momen singkat..."></textarea>
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>
        @else
            <section class="glass panel" style="margin-bottom: 28px;">
                <h3>Kisah Cinta (Love Story)</h3>
                <p class="sub">Fitur ini tersedia pada paket Pro dan Unlimited.</p>
            </section>
        @endif

        @if($invitation->hasPackageFeature('gallery'))
            <!-- GALERI FOTO -->
            <section class="glass panel" style="margin-bottom: 28px;">
                <h3>Galeri Foto</h3>
                <p class="sub">Unggah foto galeri tambahan untuk mempercantik undangan.</p>
                <div class="panel-rule"></div>

                <div class="field">
                    <label>Upload Foto Galeri Tambahan (Bisa pilih banyak sekaligus):</label>
                    <input type="file" name="galeri_foto[]" accept="image/*" multiple>
                </div>

                @if($invitation->galleries->count() > 0)
                    <div style="margin-top: 20px;">
                        <label style="display:block; font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:var(--text-muted); margin-bottom:12px;">Foto Galeri Tersimpan:</label>
                        <div class="gallery-grid">
                            @foreach($invitation->galleries as $gal)
                                <div class="gallery-item">
                                    <img src="{{ asset('storage/' . $gal->foto_url) }}" alt="Galeri">
                                    <button type="submit" form="delete-gallery-{{ $gal->id }}" class="gallery-delete" onclick="return confirm('Hapus foto ini?')">Hapus</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        @else
            <section class="glass panel" style="margin-bottom: 28px;">
                <h3>Galeri Foto</h3>
                <p class="sub">Fitur ini tersedia pada paket Pro dan Unlimited.</p>
            </section>
        @endif

        @if($invitation->hasPackageFeature('digital_wallet'))
            <!-- DOMPET DIGITAL (DIGITAL WALLETS) -->
            <section class="glass panel" style="margin-bottom: 28px;">
                <h3>Dompet Digital / Rekening (Kado Digital)</h3>
                <p class="sub">Tambahkan informasi rekening bank atau e-wallet untuk kado digital tamu.</p>
                <div class="panel-rule"></div>

                <div id="wallets-container">
                    @forelse($invitation->digitalWallets as $wIdx => $dw)
                        <div style="background: var(--surface-subtle); padding: 20px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 16px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label>Nama Bank / E-Wallet:</label>
                                    <input type="text" name="digital_wallets[{{ $wIdx }}][penyedia]" value="{{ $dw->penyedia }}" placeholder="Contoh: BCA / DANA">
                                </div>
                                <div class="field">
                                    <label>Nomor Rekening / No HP:</label>
                                    <input type="text" name="digital_wallets[{{ $wIdx }}][no_rekening]" value="{{ $dw->no_rekening }}" placeholder="Nomor rekening">
                                </div>
                            </div>
                            <div class="field">
                                <label>Atas Nama Pemilik Rekening:</label>
                                <input type="text" name="digital_wallets[{{ $wIdx }}][nama_pemilik]" value="{{ $dw->nama_pemilik }}" placeholder="Nama pemilik rekening">
                            </div>
                        </div>
                    @empty
                        <div style="background: var(--surface-subtle); padding: 20px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 16px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label>Nama Bank / E-Wallet:</label>
                                    <input type="text" name="digital_wallets[0][penyedia]" placeholder="Contoh: BCA / DANA">
                                </div>
                                <div class="field">
                                    <label>Nomor Rekening / No HP:</label>
                                    <input type="text" name="digital_wallets[0][no_rekening]" placeholder="Nomor rekening">
                                </div>
                            </div>
                            <div class="field">
                                <label>Atas Nama Pemilik Rekening:</label>
                                <input type="text" name="digital_wallets[0][nama_pemilik]" placeholder="Nama pemilik rekening">
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>
        @else
            <section class="glass panel" style="margin-bottom: 28px;">
                <h3>Dompet Digital / Rekening (Kado Digital)</h3>
                <p class="sub">Fitur ini tersedia pada paket Pro dan Unlimited.</p>
            </section>
        @endif

        <div style="margin-bottom: 32px;">
            <button type="submit" class="btn btn-tan btn-block" style="min-height: 52px; font-size: 14px;">Simpan Perubahan Undangan</button>
        </div>
    </form>

    <!-- Form terpisah untuk hapus foto galeri -->
    @if($invitation->hasPackageFeature('gallery'))
        @foreach($invitation->galleries as $gal)
            <form id="delete-gallery-{{ $gal->id }}" action="{{ route('customer.invitations.galleries.destroy', [$invitation->id, $gal->id]) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
@endsection
