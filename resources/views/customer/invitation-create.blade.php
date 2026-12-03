@extends('customer.layouts.app')

@section('title', 'Buat Undangan - Beranjak')

@section('content')
    @php
        $kuota = (int) (auth()->user()->kuota ?? 0);
        $bisaBuat = $kuota > 0 || auth()->user()->role === 'admin';
    @endphp

    <div class="page-head reveal" style="--d:.1s">
        <h2>Buat Undangan Baru</h2>
        <p>Lengkapi data dasar undangan. Satu undangan akan memakai satu kuota.</p>
        <div class="rule"></div>
    </div>

    @include('customer.partials.alerts')

    @if(! $bisaBuat)
        <div class="alert alert--warn" role="alert">
            <i data-lucide="circle-alert" class="ico"></i>
            <div>
                <b>Kuota Anda habis.</b>
                Top-up kuota terlebih dahulu sebelum membuat undangan baru.
                <a href="{{ route('customer.topup') }}" style="text-decoration:underline;font-weight:600;">Top-Up Kuota</a>
            </div>
        </div>
    @endif

    <div class="content-split reveal" style="--d:.15s">
        <section class="panel">
            <div class="panel-head">
                <div class="panel-head-group">
                    <span class="head-icon"><i data-lucide="circle-plus" class="ico"></i></span>
                    <div>
                        <h3>Data Undangan</h3>
                        <p>Isi informasi mempelai dan pilihan paket.</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('customer.invitations.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="field field--full">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                            <label for="template_id" style="margin:0;">Template Undangan</label>
                            <a href="{{ route('customer.templates.index') }}" class="slug-link" style="font-family:inherit;font-size:11px;">
                                <i data-lucide="layout-template" class="ico" style="width:13px;height:13px;"></i> Lihat katalog
                            </a>
                        </div>
                        <select name="template_id" id="template_id" required>
                            <option value="">Pilih template</option>
                            @foreach($templates as $tmpl)
                                <option value="{{ $tmpl->id }}" {{ old('template_id', request('template_id')) == $tmpl->id ? 'selected' : '' }}>
                                    {{ $tmpl->nama_template }}
                                </option>
                            @endforeach
                        </select>
                        @if($templates->isEmpty())
                            <span class="field-error">Belum ada template aktif. Hubungi admin.</span>
                        @endif
                    </div>

                    <div class="field field--full">
                        <label>Paket Fitur</label>
                        <div class="plan-grid">
                            @php
                                $pakets = [
                                    ['value' => 'hemat', 'name' => 'Hemat', 'desc' => 'Dasar dan 1 acara'],
                                    ['value' => 'pro', 'name' => 'Pro', 'desc' => 'Multi acara, cerita cinta, galeri, dompet digital'],
                                    ['value' => 'unlimited', 'name' => 'Unlimited', 'desc' => 'Semua fitur lengkap'],
                                ];
                            @endphp
                            @foreach($pakets as $paket)
                                <div class="plan">
                                    <input type="radio" name="paket" id="paket-{{ $paket['value'] }}" value="{{ $paket['value'] }}"
                                        {{ old('paket', 'pro') === $paket['value'] ? 'checked' : '' }} required>
                                    <label for="paket-{{ $paket['value'] }}">
                                        <span class="plan-name">Paket {{ $paket['name'] }}</span>
                                        <span class="plan-desc">{{ $paket['desc'] }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="field field--full">
                        <label for="slug">Slug URL Undangan</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug') }}" required placeholder="budi-siti" autocomplete="off">
                        <span class="field-hint">Huruf kecil, angka, dan tanda hubung. Contoh: <code>budi-siti</code>. Slug permanen dan tidak dapat diubah.</span>
                    </div>

                    <div class="field">
                        <label for="nama_panggilan_pria">Nama Panggilan Pria</label>
                        <input type="text" name="nama_panggilan_pria" id="nama_panggilan_pria" value="{{ old('nama_panggilan_pria') }}" required placeholder="Budi">
                    </div>
                    <div class="field">
                        <label for="nama_panggilan_wanita">Nama Panggilan Wanita</label>
                        <input type="text" name="nama_panggilan_wanita" id="nama_panggilan_wanita" value="{{ old('nama_panggilan_wanita') }}" required placeholder="Siti">
                    </div>

                    <div class="field">
                        <label for="nama_lengkap_pria">Nama Lengkap Pria</label>
                        <input type="text" name="nama_lengkap_pria" id="nama_lengkap_pria" value="{{ old('nama_lengkap_pria') }}" required placeholder="Budi Santoso, S.Kom">
                    </div>
                    <div class="field">
                        <label for="nama_lengkap_wanita">Nama Lengkap Wanita</label>
                        <input type="text" name="nama_lengkap_wanita" id="nama_lengkap_wanita" value="{{ old('nama_lengkap_wanita') }}" required placeholder="Siti Aminah, S.Pd">
                    </div>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:20px;">
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-ghost">
                        <i data-lucide="arrow-left" class="ico"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-tan" {{ $bisaBuat ? '' : 'disabled' }} style="{{ $bisaBuat ? '' : 'opacity:.55;cursor:not-allowed;' }}">
                        <i data-lucide="check" class="ico"></i> Buat Undangan
                    </button>
                </div>
            </form>
        </section>

        <div class="stack">
            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="wallet" class="ico"></i></span>
                        <div>
                            <h3>Kuota Anda</h3>
                            <p>Kuota aktif saat ini.</p>
                        </div>
                    </div>
                </div>
                <div class="stat-value" style="font-size:38px;">{{ $kuota }}</div>
                <p class="muted-small" style="margin-top:4px;">Setiap undangan baru memotong 1 kuota.</p>
                <a href="{{ route('customer.topup') }}" class="btn btn-ghost btn-block" style="margin-top:16px;">
                    <i data-lucide="wallet" class="ico"></i> Top-Up Kuota
                </a>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="book-open" class="ico"></i></span>
                        <div>
                            <h3>Langkah Berikutnya</h3>
                            <p>Setelah undangan dibuat.</p>
                        </div>
                    </div>
                </div>
                <div class="steps">
                    <div class="step">
                        <div>
                            <b>Lengkapi detail undangan</b>
                            <span>Edit mempelai, acara, galeri, dan dompet digital.</span>
                        </div>
                    </div>
                    <div class="step">
                        <div>
                            <b>Tambahkan daftar tamu</b>
                            <span>Input manual atau impor CSV.</span>
                        </div>
                    </div>
                    <div class="step">
                        <div>
                            <b>Bagikan link undangan</b>
                            <span>Kirim ke tamu melalui WhatsApp.</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="info" class="ico"></i></span>
                        <div>
                            <h3>Paket &amp; Fitur</h3>
                        </div>
                    </div>
                </div>
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-icon"><i data-lucide="check" class="ico"></i></span>
                        <div><b>Hemat</b><span>Undangan dasar dengan 1 acara.</span></div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"><i data-lucide="check" class="ico"></i></span>
                        <div><b>Pro</b><span>Multi acara, cerita cinta, galeri, dompet digital.</span></div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"><i data-lucide="check" class="ico"></i></span>
                        <div><b>Unlimited</b><span>Semua fitur lengkap tanpa batas fitur utama.</span></div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
