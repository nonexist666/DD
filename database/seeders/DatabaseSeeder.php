<?php

// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin Default
        User::create([
            'name' => 'Super Administrator',
            'email' => 'admin@undangan.digital',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'kuota' => 999,
            'phone' => '6281234567890',
        ]);

        // 2. Pengaturan Sistem (WhatsApp Pusat untuk Request Kuota)
        Setting::insert([
            ['key' => 'whatsapp_admin', 'value' => '6281234567890', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_name', 'value' => 'Vano Digital Invitation', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Template Awal
        Template::insert([
            [
                'nama_template' => 'Elegant Gold Classic',
                'slug' => 'elegant-gold-classic',
                'preview_image' => 'templates/elegant-gold.jpg',
                'deskripsi' => 'Tema klasik dengan sentuhan warna emas yang mewah.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_template' => 'Minimalist Sage Green',
                'slug' => 'minimalist-sage-green',
                'preview_image' => 'templates/sage-green.jpg',
                'deskripsi' => 'Tema minimalis modern dengan nuansa hijau sage yang estetik.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
