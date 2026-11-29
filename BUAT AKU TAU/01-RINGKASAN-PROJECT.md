# Ringkasan Project — Aplikasi Undangan Digital (Beranjak)

Dokumen ini adalah catatan lengkap project untuk studi, presentasi, dan pemeliharaan. Isinya mencakup stack, aktor, arsitektur, skema database, relasi, alur bisnis, route, integrasi, akun demo, dan gotcha teknis.

---

## 1. Identitas & Stack

| Item | Detail |
|------|--------|
| Nama Project | Beranjak — Sistem Undangan Digital |
| Framework | Laravel 12 (PHP 8.3) |
| Template Engine | Blade |
| Database | SQLite (default dev) / Migrasi ke MySQL/PostgreSQL |
| Tampilan | Custom CSS (tidak pakai framework CSS), responsif mobile |
| Ikon | Lucide Icons via jsDelivr CDN (`lucide@0.468.0`) |
| Pembayaran | Midtrans Snap (sandbox/produksi) + simulasi lokal |
| Komunikasi | WhatsApp `wa.me` (request kuota) |
| Upload | Laravel Storage `public` (foto undangan & galeri) |
| Testing | PestPHP (dev dependency) |

Tujuan: customer bisa membuat undangan digital (nikah/events), tamu bisa konfirmasi RSVP & kirim ucapan melalui link publik, admin mengelola kuota, template, transaksi, dan log aktivitas.

---

## 2. Tiga Aktor & Hak Akses

| Aktor | Cara Masuk | Apa yang Bisa Dilakukan |
|-------|------------|-------------------------|
| **Tamu Publik** | Tanpa login (lewat link undangan / `wa.me`) | Lihat undangan, kirim RSVP, kirim ucapan/doa |
| **Customer** | Login (`/login`) | Buat undangan, top-up kuota, kelola tamu, edit undangan, lihat transaksi |
| **Admin** | Login (`/login`, role `admin`) | ACC transaksi, tambah kuota manual, kelola template, pengaturan, log aktivitas |

Perbedaan login dihandle oleh `AuthController@login`: jika role `admin` → redirect ke `/admin/dashboard`, jika `customer` → redirect ke `/customer/dashboard`.

---

## 3. Arsitektur & Alur Request

```
Browser
  ↓
routes/web.php  (definisi semua URI + nama route)
  ↓
Middleware (auth, admin)  (pemeriksaan login & role)
  ↓
Controller (app/Http/Controllers/{Admin,Customer,Auth})
  ↓
Model (app/Models)  →  Database (Eloquent + Migration)
  ↓
View (resources/views/*.blade.php)  →  HTML dikirim ke browser
```

Folder penting:
- `routes/web.php` — semua routing web.
- `app/Http/Controllers/` — logika bisnis per modul (`Admin`, `Customer`, `Auth`).
- `app/Models/` — model Eloquent + relasi.
- `resources/views/` — tampilan Blade (`admin/`, `customer/`, `auth/`, `frontend/templates/`).
- `database/migrations/` — skema tabel database.
- `database/seeders/DatabaseSeeder.php` — data awal (admin, customer, template, undangan contoh).

---

## 4. Struktur Folder View

```
resources/views/
├── welcome.blade.php                     # Halaman publik (landing + katalog template)
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── admin/
│   ├── layouts/app.blade.php             # Layout admin (sidebar, topbar, CSS)
│   ├── partials/sidebar.blade.php        # Sidebar admin
│   ├── dashboard.blade.php               # Dashboard admin (+ tombol Beranda)
│   ├── users/index.blade.php
│   ├── templates/index.blade.php
│   ├── settings/index.blade.php
│   └── logs/index.blade.php
├── customer/
│   ├── layouts/app.blade.php             # Layout customer (sidebar, topbar, CSS mobile)
│   ├── partials/sidebar.blade.php        # Sidebar customer (1 tombol Keluar)
│   ├── partials/alerts.blade.php         # Alert sukses/error
│   ├── partials/invitation-card.blade.php # Kartu undangan untuk carousel mobile
│   ├── dashboard.blade.php               # Dashboard customer (grafik, tabel, sidebar kanan)
│   ├── invitation-create.blade.php       # Buat undangan baru
│   ├── invitation-edit.blade.php         # Edit undangan
│   ├── topup.blade.php                   # Top-up kuota & riwayat transaksi
│   ├── guests.blade.php                  # Manajemen tamu
│   └── help.blade.php                    # Bantuan & request kuota via WhatsApp
└── frontend/templates/
    ├── merak-hijau.blade.php             # Template undangan default
    ├── elegant-gold.blade.php
    ├── sage-green.blade.php
    └── merak_hijau/                      # Partial komponen template (cover, hero, rsvp, dll)
```

---

## 5. Skema Database Lengkap (15 Tabel)

Semua tabel menggunakan migration Laravel dengan timestamps (`created_at`, `updated_at`) dan indeks performa.

### 5.1 `users` — Pengguna Sistem
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| name | string | Nama lengkap |
| email | string (unique) | Email login |
| password | string | Hash (bcrypt) |
| email_verified_at | timestamp | |
| role | enum(`admin`, `customer`) | Default `customer` |
| kuota | integer | Default `0` |
| phone | string (nullable) | No WhatsApp |
| remember_token | string | |
| timestamps | | |

### 5.2 `templates` — Template Undangan
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| nama_template | string | |
| slug | string (unique) | |
| preview_image | string (nullable) | Path di storage `public` |
| deskripsi | text (nullable) | |
| is_active | boolean | Default `true` |
| timestamps | | |

### 5.3 `catalogs` — Kategori Template (ada, belum dipakai aktif)
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| template_id | bigint FK → templates | |
| kategori | string (nullable) | |
| timestamps | | |

### 5.4 `settings` — Pengaturan Sistem (key-value)
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| key | string (unique) | Contoh: `whatsapp_admin`, `site_name` |
| value | text (nullable) | |
| timestamps | | |

### 5.5 `quota_histories` — Riwayat Kuota
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| user_id | bigint FK → users | |
| jumlah | integer | |
| tipe | enum(`penambahan`, `pengurangan`) | |
| keterangan | string | |
| timestamps | | |

### 5.6 `invitations` — Data Utama Undangan
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| user_id | bigint FK → users | |
| template_id | bigint FK → templates | |
| paket | enum(`hemat`, `pro`, `unlimited`) | Default `pro` |
| tier | enum(`hemat`, `pro`, `unlimited`) | Default `pro` (duplikasi paket) |
| slug | string (unique, permanen) | Tidak bisa diubah setelah dibuat |
| nama_panggilan_pria | string (nullable) | |
| nama_lengkap_pria | string (nullable) | |
| nama_ortu_pria | string (nullable) | |
| nama_panggilan_wanita | string (nullable) | |
| nama_lengkap_wanita | string (nullable) | |
| nama_ortu_wanita | string (nullable) | |
| foto_utama | string (nullable) | Path di storage `public` |
| tayang_mulai | timestamp (nullable) | Default `now()` |
| tayang_berakhir | timestamp (nullable) | Default +4 bulan |
| guest_token | string (unique, nullable) | 32 char, untuk tamu tanpa login |
| status | enum(`draft`, `active`, `expired`) | Default `draft` |
| timestamps | | |

**Aturan model:** slug tidak boleh diubah saat update (diblokir di `Invitation::boot()`).

### 5.7 `invitation_events` — Acara (Akad, Resepsi, dll)
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| invitation_id | bigint FK → invitations | |
| nama_acara | string | |
| tanggal_waktu | datetime | |
| lokasi_nama | string | |
| lokasi_alamat | text | |
| google_maps_link | string (nullable) | |
| timestamps | | |

### 5.8 `invitation_galleries` — Foto Galeri (maks 10 per BRD)
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| invitation_id | bigint FK → invitations | |
| foto_url | string | Path di storage `public` |
| timestamps | | |

### 5.9 `love_stories` — Cerita Cinta
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| invitation_id | bigint FK → invitations | |
| judul | string | |
| tahun | year (nullable) | |
| deskripsi | text | |
| timestamps | | |

### 5.10 `digital_wallets` — Rekening / E-Wallet untuk Hibah
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| invitation_id | bigint FK → invitations | |
| penyedia | string | Contoh: BCA, DANA, OVO |
| no_rekening | string | |
| nama_pemilik | string | |
| timestamps | | |

### 5.11 `guests` — Daftar Tamu Undangan
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| invitation_id | bigint FK → invitations | |
| nama_tamu | string | |
| no_whatsapp | string (nullable) | Ditambahkan migration nanti |
| kode_unik | string (unique) | 10 char, untuk link tamu spesifik |
| status_kirim | enum(`belum`, `sudah`) | Default `belum` |
| timestamps | | |

### 5.12 `rsvps` — Konfirmasi Kehadiran (Publik)
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| invitation_id | bigint FK → invitations | |
| nama | string | |
| kehadiran | enum(`hadir`, `tidak_hadir`, `ragu`) | |
| jumlah_pax | integer | Default `1` |
| timestamps | | |

### 5.13 `wishes` — Ucapan & Doa (Publik)
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| invitation_id | bigint FK → invitations | |
| nama | string | |
| pesan | text | |
| is_visible | boolean | Default `true` (moderasi) |
| kehadiran | enum(`hadir`, `tidak_hadir`, `ragu`) | Default `hadir` (ditambahkan migration nanti) |
| timestamps | | |

### 5.14 `activity_logs` — Audit Trail
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| user_id | bigint FK → users (nullable, set null) | |
| aksi | string | Contoh: `CREATE_INVITATION`, `APPROVE_TOPUP` |
| deskripsi | text (nullable) | |
| ip_address | string(45) (nullable) | |
| timestamps | | |

### 5.15 `transactions` — Transaksi Top-Up Kuota
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| user_id | bigint FK → users | |
| order_id | string (unique) | Contoh: `TOPUP-1234567-1234` |
| jumlah_kuota | integer | |
| amount | decimal(12,2) | |
| status | enum(`pending`, `success`, `expired`, `failed`) | Default `pending` |
| snap_token | string (nullable) | Midtrans token |
| payment_type | string (nullable) | |
| paid_at | timestamp (nullable) | |
| timestamps | | |

---

## 6. Relasi Antar Tabel (ERD Teks)

```
users (1) ──┬── invitations (N)
   │        └── transactions (N)
   │        └── quota_histories (N)
   │        └── activity_logs (N)

templates (1) ──┬── invitations (N)
   │            └── catalogs (N)

invitations (1) ──┬── invitation_events (N)
   │              ├── invitation_galleries (N)
   │              ├── love_stories (N)
   │              ├── digital_wallets (N)
   │              ├── guests (N)
   │              ├── rsvps (N)
   │              └── wishes (N)
```

Kode relasi persis ada di masing-masing model di `app/Models/`. Contoh:
- `User::invitations()`, `User::transactions()`, `User::quotaHistories()`, `User::activityLogs()`.
- `Invitation::user()`, `Invitation::template()`, `Invitation::events()`, `Invitation::galleries()`, `Invitation::loveStories()`, `Invitation::digitalWallets()`, `Invitation::guests()`, `Invitation::rsvps()`, `Invitation::wishes()`.
- `Transaction::user()`, `Guest::invitation()`, `ActivityLog::user()`, `Template::invitations()`.

---

## 7. Alur Bisnis Utama (Step-by-Step)

### 7.1 Registrasi & Login
1. Buka `/register`, isi nama, email, password, phone (opsional).
2. Sistem buat user dengan `role = customer`, `kuota = 0`.
3. Login otomatis, redirect ke `/customer/dashboard`.
4. Admin login otomatis redirect ke `/admin/dashboard`.
5. Logout di `/logout`, redirect ke `/`.

### 7.2 Top-Up Kuota (Customer)
**Jalur A: Midtrans (otomatis)**
1. Buka `/customer/topup`, pilih paket 5 / 15 / 30 kuota.
2. Sistem buat transaksi `status = pending` di tabel `transactions`.
3. Redirect ke Snap Midtrans (sandbox atau produksi).
4. Midtrans webhook (`/payment/notification`) mengubah `status = success`, menambah `kuota` user, mencatat `quota_histories`, dan `activity_logs`.

**Jalur B: Transfer Manual + WhatsApp**
1. Customer transfer ke rekening admin.
2. Customer buka `/customer/help`, klik WhatsApp admin, kirim bukti transfer.
3. Admin buka `/admin/users`, pilih user → "Tambah Kuota", input jumlah.
4. Sistem tambah `kuota`, buat `quota_histories`, dan `activity_logs`.

**Simulasi lokal:** `/customer/payment/{transaction}/simulate` mengubah status jadi `success` tanpa Midtrans (untuk testing).

### 7.3 Buat Undangan Baru (Customer)
1. Buka `/customer/invitations/create`, pilih template aktif.
2. Isi nama panggilan/lengkap/ortu pria & wanita, slug, paket.
3. Sistem cek kuota: kalau `<= 0` dan bukan admin → ditolak.
4. Dalam `DB::transaction`:
   - Kurangi `kuota` user sebesar 1.
   - Buat undangan: `status = active`, `tayang_mulai = now()`, `tayang_berakhir = now() + 4 bulan`, `guest_token = random(32)`.
   - Buat event default "Akad Nikah" (+30 hari).
   - Buat `activity_logs` (`CREATE_INVITATION`).
5. Redirect ke dashboard dengan pesan sukses.

### 7.4 Edit Undangan (Customer)
1. Buka `/customer/invitations/{id}/edit`.
2. Hanya pemilik undangan atau admin yang boleh (`authorizeAccess` / `InvitationPolicy`).
3. Update nama, foto utama, event (paket `hemat` maks 1 event; `pro`/`unlimited` bebas).
4. Fitur khusus `pro` & `unlimited`: love story, galeri foto, digital wallet.
5. Slug **tidak bisa diubah** (dilindungi di model boot).
6. Redirect ke halaman edit dengan pesan sukses.

### 7.5 Manajemen Tamu (Customer)
1. Buka `/customer/guests`.
2. Tambah tamu satu per satu (nama, no WhatsApp, kode_unik otomatis).
3. Import CSV (kolom: nama, no WhatsApp).
4. Export RSVP & ucapan ke file `.xls` (HTML table dengan border).
5. Tandai `status_kirim = sudah` jika undangan sudah dikirim ke tamu.
6. Hapus tamu jika perlu.

### 7.6 Halaman Publik Undangan (Tamu)
1. Buka `/invitation/{slug}` — undangan publik, dipilih template sesuai slug template.
2. Buka `/invitation/{slug}/{token}` — dengan token tamu (nama tamu otomatis terisi jika kode cocok).
3. Sistem cek `tayang_berakhir`; jika lewat, status jadi `expired` dan tampil halaman error.
4. Template tersedia: `merak-hijau` (default), `elegant-gold`, `sage-green`.

### 7.7 RSVP & Ucapan Publik (Tamu)
1. Form di halaman publik undangan.
2. POST ke `/invitation/{slug}/interaction` (`GuestInteractionController@storeRsvpAndWish`).
3. Simpan ke `rsvps` (nama, kehadiran, jumlah_pax) dan `wishes` (nama, pesan, `is_visible = true`).
4. Redirect kembali ke halaman undangan dengan pesan sukses.

### 7.8 Admin: ACC Transaksi
1. Admin buka `/admin/dashboard`, lihat "Top-Up Kuota Menunggu ACC".
2. Klik "ACC Pembayaran" → `/admin/transactions/{id}/approve`.
3. Sistem ubah status transaksi jadi `success`, tambah kuota user, catat `quota_histories` dan `activity_logs`.
4. Tampil pesan sukses.

### 7.9 Admin: Pengaturan & Log
- `/admin/settings` — ubah nomor WhatsApp admin & nama situs.
- `/admin/logs` — lihat audit trail (aksi, deskripsi, IP, waktu).
- `/admin/users` — kelola user & tambah kuota manual.
- `/admin/templates` — kelola template undangan.

---

## 8. Aturan Bisnis & Constraint Penting

| Aturan | Detail |
|--------|--------|
| 1 undangan = 1 kuota | Setiap undangan baru mengurangi kuota customer 1 (kecuali admin) |
| Slug permanen | Tidak bisa diubah setelah undangan dibuat |
| Masa tayang | 4 bulan sejak dibuat, lalu otomatis `expired` |
| Paket `hemat` | Maksimal 1 event saja |
| Paket `pro` / `unlimited` | Bisa banyak event, love story, galeri, digital wallet |
| Galeri maks 10 foto | Sesuai BRD (diajukan di frontend) |
| `guest_token` | 32 karakter, unik per undangan |
| `kode_unik` tamu | 10 karakter, unik |
| Admin bebas kuota | Admin tidak terpengaruh pengecekan kuota saat membuat undangan |
| `wishes.is_visible` | Default true, bisa disembunyikan untuk moderasi |

---

## 9. Keamanan & Otorisasi

| Mekanisme | Implementasi |
|-----------|--------------|
| Middleware `auth` | Semua route customer dilindungi login |
| Middleware `admin` | Route admin hanya untuk role `admin` (terdaftar di `bootstrap/app.php`) |
| `InvitationPolicy` | `view`, `update`, `delete` — hanya pemilik undangan (admin bypass via `before`) |
| `authorizeAccess()` | Di `InvitationController`, cek `user_id === auth()->id()` atau role admin |
| CSRF | Semua form POST/PUT/DELETE pakai `@csrf` / `@method` |
| Validasi | Setiap request divalidasi di controller sebelum diproses |
| Database Transaction | `DB::transaction` untuk operasi multi-tabel (buat undangan, approve top-up, dll) |
| Password | Hash bcrypt, tidak disimpan plain text |

---

## 10. Integrasi Eksternal

| Layanan | Digunakan Untuk |
|---------|-----------------|
| Midtrans Snap | Pembelian kuota otomatis (sandbox default, produksi via `.env`) |
| Midtrans Webhook | `/payment/notification` — update status transaksi secara otomatis |
| WhatsApp `wa.me` | Request kuota customer → admin, serta notifikasi transfer manual |
| Laravel Storage `public` | Upload foto utama undangan & galeri (`storage:link`) |
| Lucide Icons CDN | Ikon UI customer dashboard (`cdn.jsdelivr.net/npm/lucide@0.468.0`) |

---

## 11. Seed Data & Akun Demo

Jalankan `php artisan migrate --seed` untuk isi data awal:

| Akun | Email | Password | Role | Kuota |
|------|-------|----------|------|-------|
| Admin | `admin@undangan.digital` | `password123` | admin | 999 |
| Customer | `customer@undangan.digital` | `password123` | customer | 5 |

Undangan demo siap pakai:
- Slug: `budi-siti`
- URL publik: `/invitation/budi-siti`
- Template: Merak Hijau
- Lengkap dengan event, galeri, love story, dompet digital, dan 1 tamu contoh.

---

## 12. Cara Menjalankan Project

```bash
# 1. Install dependency
composer install
npm install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate

# 3. Migrasi + seed data
php artisan migrate --seed

# 4. Link storage (untuk akses file upload)
php artisan storage:link

# 5. Jalankan server
php artisan serve
# atau pakai npm run dev jika ada Vite
```

Akses:
- Halaman publik: `http://localhost:8000/`
- Login: `http://localhost:8000/login`
- Dashboard admin: `http://localhost:8000/admin/dashboard`
- Dashboard customer: `http://localhost:8000/customer/dashboard`

---

## 13. Daftar Route Lengkap

| Method | URI | Nama Route | Controller | Akses |
|--------|-----|------------|------------|-------|
| GET | `/` | — | Closure (welcome) | Publik |
| GET | `/login` | `register` | `AuthController@register` | Publik |
| GET | `/login` | `login` | `AuthController@login` | Publik |
| POST | `/logout` | `logout` | `AuthController@logout` | Auth |
| GET | `/invitation/{slug}` | `invitation.public` | `InvitationController@showPublicInvitation` | Publik |
| GET | `/invitation/{slug}/{token}` | `invitation.guest` | `InvitationController@accessByGuestToken` | Publik |
| POST | `/invitation/{slug}/interaction` | `invitation.interaction` | `GuestInteractionController@storeRsvpAndWish` | Publik |
| GET | `/customer/dashboard` | `customer.dashboard` | `InvitationController@dashboard` | Auth |
| GET | `/customer/invitations/create` | `customer.invitations.create` | `InvitationController@create` | Auth |
| POST | `/customer/invitations` | `customer.invitations.store` | `InvitationController@store` | Auth |
| GET | `/customer/invitations/{invitation}/edit` | `customer.invitations.edit` | `InvitationController@edit` | Auth |
| PUT | `/customer/invitations/{invitation}` | `customer.invitations.update` | `InvitationController@update` | Auth |
| DELETE | `/customer/invitations/{invitation}` | `customer.invitations.destroy` | `InvitationController@destroy` | Auth |
| DELETE | `/customer/invitations/{invitation}/galleries/{gallery}` | `customer.invitations.galleries.destroy` | `InvitationController@destroyGallery` | Auth |
| GET | `/customer/topup` | `customer.topup` | `InvitationController@topup` | Auth |
| GET | `/customer/guests` | `customer.guests.index` | `InvitationController@guestsIndex` | Auth |
| GET | `/customer/help` | `customer.help` | `InvitationController@help` | Auth |
| GET | `/customer/request-quota` | `customer.request.quota` | `InvitationController@RequestQuota` | Auth |
| POST | `/customer/payment/checkout` | `customer.payment.checkout` | `PaymentController@checkout` | Auth |
| GET | `/customer/payment/{transaction}/simulate` | `customer.payment.simulate` | `PaymentController@simulateSuccess` | Auth |
| POST | `/customer/invitations/{invitation}/guests` | `customer.guests.store` | `GuestController@store` | Auth |
| POST | `/customer/invitations/{invitation}/guests/import` | `customer.guests.import` | `GuestController@importCsv` | Auth |
| GET | `/customer/invitations/{invitation}/guests/export-rsvp` | `customer.guests.export.rsvp` | `GuestController@exportRsvp` | Auth |
| GET | `/customer/invitations/{invitation}/guests/export-wishes` | `customer.guests.export.wishes` | `GuestController@exportWishes` | Auth |
| DELETE | `/customer/invitations/{invitation}/guests/{guest}` | `customer.guests.destroy` | `GuestController@destroy` | Auth |
| PATCH | `/customer/invitations/{invitation}/guests/{guest}/mark-sent` | `customer.guests.mark.sent` | `GuestController@markAsSent` | Auth |
| POST | `/payment/notification` | `payment.notification` | `PaymentController@notification` | Publik (webhook) |
| GET | `/admin/dashboard` | `admin.dashboard` | `AdminController@dashboard` | Auth + Admin |
| GET | `/admin/users` | `admin.users.index` | `AdminController@usersIndex` | Auth + Admin |
| POST | `/admin/users/{user}/tambah-kuota` | `admin.users.topup` | `AdminController@tambahKuotasi` | Auth + Admin |
| GET | `/admin/templates` | `admin.templates.index` | `AdminController@templatesIndex` | Auth + Admin |
| POST | `/admin/templates` | `admin.templates.store` | `AdminController@storeTemplate` | Auth + Admin |
| GET | `/admin/settings` | `admin.settings.index` | `AdminController@settingsIndex` | Auth + Admin |
| POST | `/admin/settings` | `admin.settings.update` | `AdminController@updateSettings` | Auth + Admin |
| GET | `/admin/logs` | `admin.logs.index` | `AdminController@logsIndex` | Auth + Admin |
| POST | `/admin/user/{id}/tambah-kuota` | `admin.kuota.tambah` | `AdminController@tambahKuotasi` | Auth + Admin |
| POST | `/admin/transactions/{transaction}/approve` | `admin.transactions.approve` | `AdminController@approveTransaction` | Auth + Admin |

> Catatan: ada dua grup route `admin.` yang hampir duplikat (baris 16 dan 107 di `routes/web.php`). Fungsi sama, bisa disederhanakan.

---

## 14. Catatan Teknis / Gotcha (Penting Sebelum Presentasi)

Masalah yang ditemukan selama review code, perlu diperhatikan atau diperbaiki sebelum demo:

1. **Namespace admin mismatch:** Controller ada di `App\Http\Controllers\Admin\AdminController` (huruf besar `A`), tetapi folder sebenarnya `app/Http/Controllers/admin/` (huruf kecil). Aman di Windows, akan error di server Linux (case-sensitive).

2. **Duplikasi grup route admin:** Route `admin.` didefinisikan dua kali (baris 16 dan 107). Tidak error tapi berantakan.

3. **Route tamu publiko mungkin salah controller:** Route `/invitation/{slug}/{token}` diarahkan ke `InvitationController@accessByGuestToken`, padahal method `accessByGuestToken` sebenarnya ada di `GuestInteractionController`. Berpotensi error 500 saat diakses.

4. **Duplikasi kolom paket/tier:** Ada dua migration (`add_paket_to_invitations` dan `add_tier_to_invitations`) yang menambahkan kolom `paket` **dan** `tier` dengan nilai identik. Satu di antaranya redundan.

5. **Kehadiran ganda:** Tabel `rsvps` dan `wishes` keduanya punya kolom `kehadiran`. Data RSVP dan ucapan tersimpan terpisah saat form publik dikirim.

6. **Tabel `catalogs` belum dipakai:** Tabel kategori template ada tapi tidak ada route/controller yang melakukannya.

7. **Icon hilang jika JS rusak:** Jika inline JavaScript customer (`app.blade.php`) ada syntax error (contoh: `return;` di top-level), semua `<i data-lucide>` tidak akan render. Perlu difast IIFE.

8. **Responsivitas mobile:** Sidebar off-canvas dan overflow perlu `overflow-x: clip` pada `html` + `body`, dan sidebar pakai `left` bukan `transform` agar tidak bocor ke kanan di layar sempit.

---

## 15. Glossary

| Istilah | Arti |
|---------|------|
| Slug | Identitas URL undangan (contoh: `budi-siti`), permanen |
| Token | Kunci akses tamu tanpa login (`guest_token` atau `kode_unik`) |
| RSVP | Konfirmasi kehadiran tamu (hadir / tidak hadir / ragu) |
| Wish / Ucapan | Pesan doa dari tamu yang ditampilkan di undangan |
| Kuota | Kredit untuk membuat undangan (1 undangan = 1 kuota) |
| Paket / Tier | Tingkat fitur undangan: `hemat`, `pro`, `unlimited` |
| ACC | Persetujuan admin atas transaksi top-up kuota |
| Midtrans Snap | Gateway pembayaran untuk beli kuota otomatis |
| Webhook | Pemberitahuan otomatis dari Midtrans saat pembayaran selesai |

---

## 16. Alur Presentasi yang Disarankan

Urutan demo agar alur dan mudah dipahami penguji:

1. **Landing:** Buka `/`, lihat katalog template.
2. **Masuk sebagai customer:** Login `customer@undangan.digital`, lihat dashboard.
3. **Top-up kuota:** Buka `/customer/topup`, pilih paket, simulasikan pembayaran sukses.
4. **Buat undangan:** Buka `/customer/invitations/create`, isi data, lihat kuota berkurang 1.
5. **Edit undangan:** Tambah foto, event, love story (paket pro/unlimited).
6. **Kelola tamu:** Tambah tamu, import CSV, export RSVP.
7. **Buka undangan publik:** Kunjungi `/invitation/budi-siti` sebagai tamu.
8. **Kirim RSVP & ucapan:** Isi form, kirim, lihat konfirmasi sukses.
9. **Masuk sebagai admin:** Login `admin@undangan.digital`, lihat dashboard admin.
10. **ACC transaksi:** Setujui top-up customer, lihat kuota bertambah.
11. **Pengaturan & log:** Ubah WhatsApp admin, lihat audit trail.

---

Dokumen ini dapat diperbarui seiring perkembangan project. Untuk cheatsheet presentasi satu halaman, lihat `02-CHEATSHEET-PRESENTASI.md`.