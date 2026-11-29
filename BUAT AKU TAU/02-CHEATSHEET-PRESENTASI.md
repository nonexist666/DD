# Cheatsheet Presentasi — Aplikasi Undangan Digital (Beranjak)

Ringkasan satu halaman untuk presentasi/demo. Siapkan layar dan akun demo sebelum mulai.

---

## Akun Demo (hasil seeder)

| Aktor | Email | Password | Role | Kuota Awal |
|-------|-------|----------|------|------------|
| Admin | `admin@undangan.digital` | `password123` | admin | 999 |
| Customer | `customer@undangan.digital` | `password123` | customer | 5 |

Undangan demo siap: `/invitation/budi-siti` (slug `budi-siti`, template Merak Hijau).

---

## URL Penting

| Halaman | URL | Untuk Siapa |
|---------|-----|-------------|
| Landing / Katalog | `/` | Publik |
| Login | `/login` | Semua |
| Dashboard Customer | `/customer/dashboard` | Customer |
| Dashboard Admin | `/admin/dashboard` | Admin |
| Buat Undangan | `/customer/invitations/create` | Customer |
| Top-up Kuota | `/customer/topup` | Customer |
| Manajemen Tamu | `/customer/guests` | Customer |
| Bantuan / Request Kuota | `/customer/help` | Customer |
| Undangan Publik (demo) | `/invitation/budi-siti` | Publik / Tamu |
| User Admin | `/admin/users` | Admin |
| Template Admin | `/admin/templates` | Admin |
| Pengaturan | `/admin/settings` | Admin |
| Log Aktivitas | `/admin/logs` | Admin |

---

## Diagram Alur Demo (1 menit)

```
1. Landing /  →  2. Login Customer  →  3. Top-up Kuota (simulasi sukses)
                                              ↓
                                    4. Buat Undangan (kuota -1)
                                              ↓
                                    5. Edit Undangan (foto, event, love story)
                                              ↓
                                    6. Kelola Tamu (tambah, import CSV, export)
                                              ↓
                                    7. Buka Undangan Publik (/invitation/budi-siti)
                                              ↓
                                    8. Kirim RSVP & Ucapan (tamu)
                                              ↓
                                    9. Login Admin → ACC Transaksi (kuota kembali)
                                              ↓
                                   10. Lihat Pengaturan & Log Aktivitas
```

---

## Fitur Unggulan (Talking Points)

- **Tiga aktor:** Tamu publik, Customer, Admin (role-based).
- **Sistem kuota:** 1 undangan = 1 kuota, top-up via Midtrans atau transfer manual + WA → admin ACC.
- **Undangan publik:** Link slug permanen, masa tayang 4 bulan, otomatis expired.
- **Template pilihan:** Merak Hijau (default), Elegant Gold, Sage Green.
- **Fitur paket:** `hemat` (1 event), `pro`/`unlimited` (banyak event, love story, galeri, dompet digital).
- **Manajemen tamu:** Tambah satu per satu, import CSV, export RSVP & ucapan ke Excel, link token tamu.
- **Audit trail:** Setiap aksi penting dicatat ke `activity_logs` (siapa, kapan, dari IP mana).
- **Responsif:** Desktop tabel lengkap, mobile carousel kartu undangan.
- **Tanpa AI-slop, tanpa neon, tanpa ungu:** Palet admin (`--primary: #2563eb`), ikon Lucide.

---

## 10 Pertanyaan Penguji & Jawaban Singkat

| Pertanyaan | Jawaban |
|------------|---------|
| Berapa kuota awal customer? | 0 setelah register, dapat dari top-up atau admin tambah. |
| Bagaimana admin setujui top-up? | Di dashboard admin, klik "ACC Pembayaran" pada transaksi pending. |
| Apa itu guest_token? | Kunci 32 karakter untuk akses undangan tanpa login. |
| Apa bedanya paket hemat/pro/unlimited? | Hemat maks 1 event; pro/unlimited bebas event + love story + galeri + dompet digital. |
| Berapa lama undangan tayang? | 4 bulan, lalu status otomatis jadi `expired`. |
| Bagaimana tamu kirim RSVP? | Form di halaman publik undangan, simpan ke tabel `rsvps` + `wishes`. |
| Apakah slug bisa diubah? | Tidak, permanen (dilindungi di model `Invitation`). |
| Ada audit log? | Ya, tabel `activity_logs` dan halaman `/admin/logs`. |
| Integrasi pembayaran apa? | Midtrans Snap (sandbox default), ada simulasi untuk testing lokal. |
| Database apa yang dipakai? | SQLite default (dev), mudah pindah ke MySQL/PostgreSQL via `.env`. |

---

## Gotcha yang Perlu Dikatakan (Jika Ditanya)

- Ada duplikasi grup route `admin` di `routes/web.php` (fungsi sama, bisa digabung).
- Ada dua kolom serupa di undangan: `paket` dan `tier` (satu di antaranya redundan).
- Route tamu `/invitation/{slug}/{token}` saat ini menunjuk ke `InvitationController`, padahal methodnya ada di `GuestInteractionController` — perlu diperiksa sebelum demo live.
- Folder controller admin huruf besar (`Admin`) sedangkan folder file huruf kecil (`admin`) — aman di Windows, risiko di Linux.

---

## Command Cepat

```bash
# Install & jalankan
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve

# Akses: http://localhost:8000
```

---

## Persiapan Sebelum Presentasi

1. Pastikan `php artisan serve` sudah berjalan.
2. Buka dua browser (satu login admin, satu login customer) agar demo lancar.
3. Siapkan undangan demo `/invitation/budi-siti` sudah bisa dibuka.
4. Matikan cache browser (Ctrl+Shift+R) saat membuka halaman customer agar CSS/JS terbaru muncul.
5. Jika ingin pakai Midtrans asli, isi `MIDTRANS_SERVER_KEY` di `.env`; kalau tidak, simulasi lokal akan aktif otomatis.

---

Semoga presentasi lancar. Detail lengkap ada di `01-RINGKASAN-PROJECT.md`.