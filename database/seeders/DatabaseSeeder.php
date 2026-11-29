<?php

// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\DigitalWallet;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationEvent;
use App\Models\InvitationGallery;
use App\Models\LoveStory;
use App\Models\Rsvp;
use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin Default
        $admin = User::firstOrCreate(
            ['email' => 'admin@undangan.digital'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'kuota' => 999,
                'phone' => '6281234567890',
            ]
        );

        // 2. Buat Akun Customer Dummy untuk Testing Frontend
        $customer = User::firstOrCreate(
            ['email' => 'customer@undangan.digital'],
            [
                'name' => 'Budi Pengantin',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'kuota' => 5,
                'phone' => '6289876543210',
            ]
        );

        // 3. Pengaturan Sistem (WhatsApp Pusat untuk Request Kuota)
        Setting::updateOrCreate(
            ['key' => 'whatsapp_admin'],
            ['value' => '6281234567890']
        );
        Setting::updateOrCreate(
            ['key' => 'site_name'],
            ['value' => 'Vano Digital Invitation']
        );

        // 4. Template Awal
        $template = Template::firstOrCreate(
            ['slug' => 'elegant-gold-classic'],
            [
                'nama_template' => 'Elegant Gold Classic',
                'preview_image' => 'templates/elegant-gold.jpg',
                'deskripsi' => 'Tema klasik dengan sentuhan warna emas yang mewah.',
                'is_active' => true,
            ]
        );

        Template::firstOrCreate(
            ['slug' => 'minimalist-sage-green'],
            [
                'nama_template' => 'Minimalist Sage Green',
                'preview_image' => 'templates/sage-green.jpg',
                'deskripsi' => 'Tema minimalis modern dengan nuansa hijau sage yang estetik.',
                'is_active' => true,
            ]
        );

        Template::firstOrCreate(
            ['slug' => 'merak-hijau'],
            [
                'nama_template' => 'Merak Hijau Klasik',
                'preview_image' => 'templates/merak-hijau.jpg',
                'deskripsi' => 'Tema klasik mewah bernuansa hijau sage, lampu gantung kristal, dan hiasan burung merak.',
                'is_active' => true,
            ]
        );

        // 5. Undangan Dummy Lengkap (untuk testing frontend di /invitation/budi-siti)
        $invitation = Invitation::firstOrCreate(
            ['slug' => 'budi-siti'],
            [
                'user_id' => $customer->id,
                'template_id' => $template->id,
                'nama_panggilan_pria' => 'Budi',
                'nama_lengkap_pria' => 'Budi Santoso, S.Kom',
                'nama_ortu_pria' => 'Bpk. Santoso & Ibu Siska',
                'nama_panggilan_wanita' => 'Siti',
                'nama_lengkap_wanita' => 'Siti Aminah, S.Pd',
                'nama_ortu_wanita' => 'Bpk. Amin & Ibu Aminah',
                'foto_utama' => 'invitations/cover.jpg',
                'tayang_mulai' => now(),
                'tayang_berakhir' => now()->addMonths(4),
                'guest_token' => Str::random(32),
                'status' => 'active',
            ]
        );

        // 6. Event Undangan (Akad & Resepsi)
        InvitationEvent::insert([
            [
                'invitation_id' => $invitation->id,
                'nama_acara' => 'Akad Nikah',
                'tanggal_waktu' => now()->addDays(30)->setHour(8)->setMinute(0),
                'lokasi_nama' => 'Masjid Al-Ikhlas',
                'lokasi_alamat' => 'Jl. Merdeka No. 45, Jakarta Selatan',
                'google_maps_link' => 'https://maps.google.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'invitation_id' => $invitation->id,
                'nama_acara' => 'Resepsi Pernikahan',
                'tanggal_waktu' => now()->addDays(30)->setHour(11)->setMinute(0),
                'lokasi_nama' => 'Gedung Balai Sudirman',
                'lokasi_alamat' => 'Jl. Dr. Saharjo No. 268, Jakarta Selatan',
                'google_maps_link' => 'https://maps.google.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 7. Galeri Foto Dummy
        InvitationGallery::insert([
            ['invitation_id' => $invitation->id, 'foto_url' => 'invitations/gallery-1.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['invitation_id' => $invitation->id, 'foto_url' => 'invitations/gallery-2.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 8. Love Story Dummy
        LoveStory::insert([
            [
                'invitation_id' => $invitation->id,
                'judul' => 'Pertama Kali Bertemu',
                'tahun' => 2020,
                'deskripsi' => 'Kami pertama kali bertemu di kampus saat mengikuti kegiatan organisasi mahasiswa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'invitation_id' => $invitation->id,
                'judul' => 'Memutuskan Menikah',
                'tahun' => 2026,
                'deskripsi' => 'Setelah 6 tahun bersama, kami memutuskan untuk melangkah ke jenjang pernikahan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 9. Digital Wallets Dummy
        DigitalWallet::insert([
            [
                'invitation_id' => $invitation->id,
                'penyedia' => 'BCA',
                'no_rekening' => '1234567890',
                'nama_pemilik' => 'Budi Santoso',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'invitation_id' => $invitation->id,
                'penyedia' => 'DANA',
                'no_rekening' => '089876543210',
                'nama_pemilik' => 'Siti Aminah',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 10. Guests, RSVPs, & Wishes Dummy
        Guest::create([
            'invitation_id' => $invitation->id,
            'nama_tamu' => 'Andi Pratama',
            'no_whatsapp' => '628111222333',
            'kode_unik' => 'tamuandi01',
            'status_kirim' => 'sudah',
        ]);

        Rsvp::create([
            'invitation_id' => $invitation->id,
            'nama' => 'Andi Pratama',
            'kehadiran' => 'hadir',
            'jumlah_pax' => 2,
        ]);

        Wish::create([
            'invitation_id' => $invitation->id,
            'nama' => 'Andi Pratama',
            'pesan' => 'Selamat menempuh hidup baru Budi & Siti! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah.',
            'is_visible' => true,
        ]);
    }
}
