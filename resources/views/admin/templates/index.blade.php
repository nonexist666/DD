@extends('admin.layouts.app')

@section('title', 'Katalog Template - Beranjak Admin')

@push('styles')
<style>
    .dropzone {
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
        padding: 24px; border: 2px dashed var(--border); border-radius: 12px; background: var(--surface-subtle);
        cursor: pointer; text-align: center; transition: border-color .2s ease, background .2s ease;
    }
    .dropzone:hover { border-color: var(--primary); background: var(--primary-light); }
    .dropzone input { display: none; }
    .dropzone strong { font-size: 13px; color: var(--text-main); }
    .dropzone small { font-size: 11px; color: var(--text-muted); }
    .btn-tan {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        background: var(--primary); color: #ffffff; padding: 12px 24px; font-size: 13px; font-weight: 600;
        border-radius: 10px; border: none; cursor: pointer; transition: background .2s ease, transform .2s ease;
    }
    .btn-tan:hover { background: var(--primary-hover); transform: translateY(-1px); }
    .pill-ok {
        display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 6px;
        font-size: 11px; font-weight: 600; background: var(--success-bg); color: var(--success); border: 1px solid rgba(22, 163, 74, 0.2);
    }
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
            <h2>Katalog Template</h2>
            <p>Tambah dan kelola pilihan tema undangan digital untuk para pengguna.</p>
            <div class="rule"></div>
        </div>

        @if(session('success'))
            <div class="glass reveal" style="padding: 16px 20px; margin-bottom: 24px; color: var(--success); border-color: rgba(22, 163, 74, 0.3);">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="glass reveal" style="padding: 16px 20px; margin-bottom: 24px; color: var(--danger); border-color: rgba(220, 38, 38, 0.3);">
                <b>Validasi gagal</b>
                <ul style="margin: 6px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="glass panel reveal" style="--d:.25s; margin-bottom: 28px;">
            <div class="panel-head">
                <h3>Tambah Template Baru</h3>
                <span>Thumbnail disarankan rasio potret</span>
            </div>
            <form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px 24px; margin-bottom: 20px;">
                    <div class="field" style="display: flex; flex-direction: column; gap: 8px;">
                        <label for="t-nama" style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--text-muted);">Nama template</label>
                        <input id="t-nama" type="text" name="nama_template" required placeholder="Contoh: Royal Gold Luxury" style="padding: 12px 14px; border-radius: 10px; border: 1px solid var(--border); background: var(--surface);">
                    </div>
                    <div class="field" style="display: flex; flex-direction: column; gap: 8px;">
                        <label style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--text-muted);">Gambar preview</label>
                        <label class="dropzone">
                            <svg class="ico" viewBox="0 0 24 24"><rect x="3.5" y="4.5" width="17" height="15" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="m4 17 5-5 4 4 3-3 4.5 4.5"/></svg>
                            <strong>Pilih gambar</strong>
                            <small>JPG, PNG, atau WEBP</small>
                            <input type="file" name="preview_image" accept="image/*" required>
                        </label>
                    </div>
                    <div class="field" style="grid-column: 1 / -1; display: flex; flex-direction: column; gap: 8px;">
                        <label for="t-desk" style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--text-muted);">Deskripsi singkat</label>
                        <textarea id="t-desk" name="deskripsi" rows="3" placeholder="Deskripsi tema, gaya, atau nuansa..." style="padding: 12px 14px; border-radius: 10px; border: 1px solid var(--border); background: var(--surface); resize: vertical;"></textarea>
                    </div>
                </div>
                <div>
                    <button type="submit" class="btn-tan">
                        <svg class="ico" viewBox="0 0 24 24" style="width:16px;height:16px;"><path d="M12 5v14M5 12h14"/></svg>
                        Simpan template
                    </button>
                </div>
            </form>
        </section>

        <section class="glass panel reveal" style="--d:.35s">
            <div class="panel-head">
                <h3>Daftar Template</h3>
                <span>Template yang tersedia untuk pengguna</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama template</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $index => $tmpl)
                            <tr>
                                <td class="cell-no">{{ $index + 1 }}</td>
                                <td><b>{{ $tmpl->nama_template ?? $tmpl->name ?? 'Tanpa Nama' }}</b></td>
                                <td class="cell-muted">{{ $tmpl->deskripsi ?? '-' }}</td>
                                <td><span class="pill-ok">Aktif</span></td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="4">Belum ada template yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 20px;">
                {{ $templates->links() }}
            </div>
        </section>
    </main>
@endsection
