<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backend Testing - Vano Digital Invitation</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; background: #f9f9f9; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        input, button, select { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { background: #4f46e5; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #4338ca; }
        .alert-success { color: green; background: #e6f4ea; padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        .alert-error { color: red; background: #fce8e6; padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        .badge { background: #e0e7ff; color: #3730a3; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>

    <h2>🛠️ Panel Testing Backend Undangan Digital</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    @auth
        <div class="card">
            <h3>Selamat Datang, {{ auth()->user()->name }}</h3>
            <p>Role: <span class="badge">{{ auth()->user()->role }}</span></p>
            <p>Sisa Kuota Undangan: <span class="badge" style="background: #d1fae5; color: #065f46;">{{ auth()->user()->kuota }}</span></p>
            
            <a href="{{ route('customer.request.quota') }}" target="_blank">
                <button style="background: #25d366;">📱 Request Tambah Kuota via WhatsApp Admin</button>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background: #dc2626; margin-top: 10px;">Logout</button>
            </form>
        </div>

        <!-- Form Beli Kuota Otomatis (Payment Gateway) -->
        <div class="card" style="border: 2px solid #3b82f6;">
            <h3 style="color: #2563eb;">💳 Beli Kuota Otomatis (Payment Gateway)</h3>
            <p style="font-size: 14px; color: #4b5563;">Pilih paket kuota dan lakukan pembayaran instan. Kuota akan bertambah otomatis setelah pembayaran berhasil.</p>
            
            <form action="{{ route('customer.payment.checkout') }}" method="POST">
                @csrf
                <label>Pilih Paket Kuota:</label>
                <select name="paket" required style="padding: 8px; border-radius: 4px; border: 1px solid #d1d5db; margin-bottom: 10px;">
                    <option value="5">Paket Hemat: 5 Kuota - Rp 50.000</option>
                    <option value="15">Paket Pro: 15 Kuota - Rp 120.000</option>
                    <option value="30">Paket Unlimited: 30 Kuota - Rp 200.000</option>
                </select>
                <button type="submit" style="background: #2563eb;">🛒 Checkout &amp; Bayar Sekarang</button>
            </form>

            @if(session('active_transaction'))
                @php 
                    $trx = session('active_transaction'); 
                    $isArr = is_array($trx);
                    $trxId = $isArr ? ($trx['id'] ?? null) : $trx->id;
                    $orderId = $isArr ? ($trx['order_id'] ?? '-') : $trx->order_id;
                    $jumlahKuota = $isArr ? ($trx['jumlah_kuota'] ?? 0) : $trx->jumlah_kuota;
                    $amount = $isArr ? ($trx['amount'] ?? 0) : $trx->amount;
                    $status = $isArr ? ($trx['status'] ?? 'pending') : $trx->status;
                    $snapToken = $isArr ? ($trx['snap_token'] ?? '-') : $trx->snap_token;
                @endphp
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; padding: 15px; border-radius: 6px; margin-top: 15px;">
                    <h4 style="margin: 0 0 10px 0; color: #1e40af;">🧾 Invoice / Transaksi Aktif</h4>
                    <p style="margin: 4px 0;"><b>Order ID:</b> {{ $orderId }}</p>
                    <p style="margin: 4px 0;"><b>Jumlah Kuota:</b> {{ $jumlahKuota }} Kuota</p>
                    <p style="margin: 4px 0;"><b>Total Bayar:</b> Rp {{ number_format($amount, 0, ',', '.') }}</p>
                    <p style="margin: 4px 0;"><b>Status:</b> <span class="badge" style="background: #fef3c7; color: #d97706;">{{ $status }}</span></p>
                    <p style="margin: 4px 0; font-size: 12px; color: #6b7280;">Snap Token: {{ $snapToken }}</p>

                    @if($trxId)
                    <div style="margin-top: 12px; display: flex; gap: 10px;">
                        <a href="{{ route('customer.payment.simulate', $trxId) }}" style="flex: 1; text-decoration: none;">
                            <button type="button" style="background: #059669; width: 100%;">⚡ Simulasikan Pembayaran Sukses</button>
                        </a>
                    </div>
                    @endif
                </div>
            @endif

            <!-- Riwayat Transaksi User -->
            <h4 style="margin-top: 20px;">📜 Riwayat Transaksi Saya</h4>
            <table border="1" cellpadding="6" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <tr style="background: #f3f4f6;">
                    <th>Order ID</th>
                    <th>Kuota</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                @forelse(auth()->user()->transactions()->latest()->get() as $t)
                <tr>
                    <td>{{ $t->order_id }}</td>
                    <td>{{ $t->jumlah_kuota }}</td>
                    <td>Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                    <td>
                        @if($t->status === 'success')
                            <span style="color: green; font-weight: bold;">Sukses</span>
                        @else
                            <span style="color: orange; font-weight: bold;">{{ $t->status }}</span>
                        @endif
                    </td>
                    <td>
                        @if($t->status === 'pending')
                            <a href="{{ route('customer.payment.simulate', $t->id) }}" style="color: #059669; font-weight: bold; text-decoration: none;">Simulasi Bayar</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #9ca3af;">Belum ada riwayat transaksi.</td>
                </tr>
                @endforelse
            </table>
        </div>

        <!-- Form Test Buat Undangan -->
        <div class="card">
            <h3>💌 Test Buat Undangan Baru</h3>
            <form action="{{ route('customer.invitations.store') }}" method="POST">
                @csrf
                <input type="hidden" name="template_id" value="1">
                <label>Slug Permanen (Contoh: budi-siti):</label>
                <input type="text" name="slug" placeholder="budi-siti" required>

                <label>Nama Panggilan Pria:</label>
                <input type="text" name="nama_panggilan_pria" placeholder="Budi" required>
                <label>Nama Lengkap Pria:</label>
                <input type="text" name="nama_lengkap_pria" placeholder="Budi Santoso, S.Kom" required>

                <label>Nama Panggilan Wanita:</label>
                <input type="text" name="nama_panggilan_wanita" placeholder="Siti" required>
                <label>Nama Lengkap Wanita:</label>
                <input type="text" name="nama_lengkap_wanita" placeholder="Siti Aminah, A.Md" required>

                <button type="submit">Buat Undangan (-1 Kuota)</button>
            </form>
        </div>

        <!-- Manajemen Buku Tamu & Ekspor Rekap -->
        @if(auth()->user()->invitations->count() > 0)
        <div class="card" style="border: 2px solid #8b5cf6;">
            <h3 style="color: #7c3aed;">👥 Manajemen Buku Tamu &amp; Ekspor Rekap</h3>
            <p style="font-size: 14px; color: #4b5563;">Kelola daftar tamu, buat link undangan personal bertoken, import CSV, dan ekspor rekap RSVP &amp; Ucapan.</p>

            @foreach(auth()->user()->invitations as $inv)
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                <h4 style="margin: 0 0 5px 0; color: #1e292b;">💍 {{ $inv->nama_panggilan_pria }} &amp; {{ $inv->nama_panggilan_wanita }}</h4>
                <p style="margin: 0 0 10px 0; font-size: 13px; color: #64748b;">Slug: <b>{{ $inv->slug }}</b> | <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank">Lihat Undangan Publik</a></p>

                <!-- Tombol Ekspor Excel -->
                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <a href="{{ route('customer.guests.export.rsvp', $inv->id) }}" style="flex: 1; text-decoration: none;">
                        <button type="button" style="background: #10b981; font-size: 13px; width: 100%;">📥 Ekspor Rekap RSVP (.xls)</button>
                    </a>
                    <a href="{{ route('customer.guests.export.wishes', $inv->id) }}" style="flex: 1; text-decoration: none;">
                        <button type="button" style="background: #6366f1; font-size: 13px; width: 100%;">📥 Ekspor Rekap Ucapan (.xls)</button>
                    </a>
                </div>

                <!-- Form Tambah Tamu & Import CSV -->
                <div style="display: flex; gap: 15px; margin-bottom: 15px; flex-wrap: wrap;">
                    <form action="{{ route('customer.guests.store', $inv->id) }}" method="POST" style="flex: 1; min-width: 250px;">
                        @csrf
                        <label style="font-size: 13px;">Tambah Tamu Satuan:</label>
                        <input type="text" name="nama_tamu" placeholder="Nama Tamu & Gelar" required style="font-size: 13px; padding: 6px; margin-bottom: 4px;">
                        <input type="text" name="no_whatsapp" placeholder="No WhatsApp (Contoh: 08123456789)" style="font-size: 13px; padding: 6px; margin-bottom: 4px;">
                        <button type="submit" style="background: #7c3aed; font-size: 13px; padding: 6px;">Tambah Tamu</button>
                    </form>

                    <form action="{{ route('customer.guests.import', $inv->id) }}" method="POST" enctype="multipart/form-data" style="flex: 1; min-width: 250px;">
                        @csrf
                        <label style="font-size: 13px;">Import Daftar Tamu (CSV):<br><span style="font-size: 11px; color: #64748b;">Format kolom 1: Nama, Kolom 2: No HP</span></label>
                        <input type="file" name="file_csv" accept=".csv, .txt" required style="font-size: 13px; padding: 4px; margin-bottom: 4px;">
                        <button type="submit" style="background: #0284c7; font-size: 13px; padding: 6px;">Import CSV</button>
                    </form>
                </div>

                <!-- Tabel Daftar Tamu -->
                <h5 style="margin: 10px 0 5px 0;">📋 Daftar Tamu Undangan ({{ $inv->guests->count() }})</h5>
                <table border="1" cellpadding="5" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 12px; background: white;">
                    <tr style="background: #e2e8f0;">
                        <th>No</th>
                        <th>Nama Tamu</th>
                        <th>No WhatsApp</th>
                        <th>Link Undangan Personal</th>
                        <th>Status Kirim</th>
                        <th>Aksi / WA Blast</th>
                    </tr>
                    @forelse($inv->guests as $gIdx => $guest)
                    @php
                        $waText = urlencode("Kepada Yth. Bpk/Ibu/Saudara/i *{$guest->nama_tamu}*,\n\nTanpa mengurangi rasa hormat, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.\n\nBerikut tautan undangan digital kami:\n" . route('invitation.guest', [$inv->slug, $guest->kode_unik]) . "\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.\n\nTerima kasih,\n*{$inv->nama_panggilan_pria} & {$inv->nama_panggilan_wanita}*");
                        
                        $cleanPhone = $guest->no_whatsapp ? preg_replace('/[^0-9]/', '', $guest->no_whatsapp) : '';
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62' . substr($cleanPhone, 1);
                        }
                        $waUrl = $cleanPhone ? "https://wa.me/{$cleanPhone}?text=" . $waText : "https://wa.me/?text=" . $waText;
                    @endphp
                    <tr>
                        <td>{{ $gIdx + 1 }}</td>
                        <td><b>{{ $guest->nama_tamu }}</b></td>
                        <td>{{ $guest->no_whatsapp ?? '-' }}</td>
                        <td>
                            <input type="text" value="{{ route('invitation.guest', [$inv->slug, $guest->kode_unik]) }}" readonly style="font-size: 11px; padding: 3px; width: 100%; background: #f1f5f9;">
                        </td>
                        <td style="text-align: center;">
                            @if($guest->status_kirim === 'sudah')
                                <span style="color: green; font-weight: bold; font-size: 11px;">Sudah</span>
                            @else
                                <span style="color: orange; font-weight: bold; font-size: 11px;">Belum</span>
                            @endif
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <a href="{{ $waUrl }}" target="_blank" onclick="document.getElementById('mark-sent-{{ $guest->id }}').submit();" style="text-decoration: none;">
                                <button type="button" style="background: #25d366; padding: 3px 6px; font-size: 11px; width: auto; margin-right: 4px;">💬 Kirim WA</button>
                            </a>
                            <form id="mark-sent-{{ $guest->id }}" action="{{ route('customer.guests.mark.sent', [$inv->id, $guest->id]) }}" method="POST" style="display:none;">
                                @csrf
                                @method('PATCH')
                            </form>

                            <form action="{{ route('customer.guests.destroy', [$inv->id, $guest->id]) }}" method="POST" onsubmit="return confirm('Hapus tamu ini?')" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #ef4444; padding: 3px 6px; font-size: 11px; width: auto;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #94a3b8; padding: 10px;">Belum ada tamu ditambahkan.</td>
                    </tr>
                    @endforelse
                </table>
            </div>
            @endforeach
        </div>
        @endif
    @else
        <!-- Form Login & Register -->
        <div class="card">
            <h3>🔐 Test Login</h3>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>

        <div class="card">
            <h3>📝 Test Register (Kuota Awal = 0)</h3>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Nama Lengkap" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="No WhatsApp (Opsional)">
                <input type="password" name="password" placeholder="Password (Min. 8 karakter)" required>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
                <button type="submit">Register Akun Baru</button>
            </form>
        </div>
    @endauth


    @auth
    <div class="card">
        <h3>Selamat Datang, {{ auth()->user()->name }}</h3>
        p>Role: <span class="badge">{{ auth()->user()->role }}</span></p>

        <!-- KHUSUS PANEL ADMIN -->
        @if(auth()->user()->role === 'admin')
            <hr style="margin: 15px 0;">
            <h4 style="color: #b91c1c;">👑 Panel Kontrol Admin</h4>
            <p>Daftar Customer di Sistem:</p>
            
            <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <tr style="background: #f3f4f6;">
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Kuota</th>
                    <th>Aksi Top-Up</th>
                </tr>
                @foreach(\App\Models\User::where('role', 'customer')->get() as $cust)
                <tr>
                    <td>{{ $cust->name }}</td>
                    <td>{{ $cust->email }}</td>
                    <td><b>{{ $cust->kuota }}</b></td>
                    <td>
                        <!-- Form Tambah Kuota oleh Admin -->
                        <form action="{{ route('admin.users.topup', $cust->id) }}" method="POST" style="display: flex; gap: 5px;">
                            @csrf
                            <input type="number" name="jumlah" value="5" min="1" style="width: 60px; padding: 4px;" required>
                            <button type="submit" style="padding: 4px 8px; background: #059669; font-size: 12px;">Tambah</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        @endif

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 15px;">
            @csrf
            <button type="submit" style="background: #dc2626;">Logout</button>
        </form>
    </div>
@endauth
</body>
</html>