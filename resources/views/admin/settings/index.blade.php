@extends('admin.layouts.app')

@section('title', 'Pengaturan Sistem - Beranjak Admin')

@push('styles')
<style>
    .notice {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 16px 20px; margin-bottom: 24px; border-radius: 12px; font-size: 13.5px;
    }
    .notice--ok { background: var(--success-bg); border: 1px solid rgba(22, 163, 74, 0.3); color: var(--success); }
    .notice--ok svg.ico { color: var(--success); }
    .notice--err { background: var(--danger-bg); border: 1px solid rgba(220, 38, 38, 0.3); color: var(--danger); }
    .notice--err svg.ico { color: var(--danger); }
    .panel { padding: 30px; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; }
    .panel-head { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
    .panel-head h3 { font-size: 22px; color: var(--text-main); font-weight: 700; }
    .panel-head span { font-size: 12px; color: var(--text-muted); }
    .field { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
    .field label { font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--text-muted); }
    .field input { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--border); background: var(--surface); font-size: 13.5px; }
    .field input:focus { outline: none; border-color: var(--primary); }
    .field-hint { font-size: 12px; color: var(--text-muted); }
    .divider { height: 1px; background: var(--border-soft); margin: 24px 0; }
    .btn-tan {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        background: var(--primary); color: #ffffff; padding: 12px 24px; font-size: 13px; font-weight: 600;
        border-radius: 10px; border: none; cursor: pointer; transition: background .2s ease, transform .2s ease;
    }
    .btn-tan:hover { background: var(--primary-hover); transform: translateY(-1px); }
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
            <h2>Pengaturan Sistem</h2>
            <p>Atur konfigurasi global platform seperti nama situs dan nomor WhatsApp pusat.</p>
            <div class="rule"></div>
        </div>

        @if(session('success'))
            <div class="notice notice--ok reveal" style="--d:.2s" role="status">
                <svg class="ico" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="notice notice--err reveal" style="--d:.2s" role="alert">
                <svg class="ico" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 8v4.5M12 15.5h.01"/></svg>
                <div>
                    <b>Validasi gagal</b>
                    <ul style="margin: 6px 0 0 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section class="glass panel reveal" style="--d:.25s">
            <div class="panel-head">
                <h3>Konfigurasi Global</h3>
                <span>Perubahan berlaku untuk seluruh platform</span>
            </div>

            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="s-site">Nama situs / platform</label>
                    <input id="s-site" type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Beranjak') }}" required>
                </div>

                <div class="field">
                    <label for="s-wa">Nomor WhatsApp admin / pusat</label>
                    <input id="s-wa" type="text" name="whatsapp_admin" value="{{ old('whatsapp_admin', $settings['whatsapp_admin'] ?? '6281234567890') }}" required placeholder="Contoh: 6281234567890">
                    <span class="field-hint">Gunakan format internasional tanpa tanda plus, misalnya 62 diikuti nomor tanpa 0 di depan.</span>
                </div>

                <div class="divider"></div>

                <div class="form-foot">
                    <button type="submit" class="btn-tan">
                        <svg class="ico" viewBox="0 0 24 24" style="width:16px;height:16px;"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                        Simpan pengaturan
                    </button>
                </div>
            </form>
        </section>
    </main>
@endsection
