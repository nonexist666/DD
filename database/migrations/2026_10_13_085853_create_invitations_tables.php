<?php

// database/migrations/2026_10_13_000002_create_invitations_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Invitations Table (Slug Permanen, Masa Tayang 4 Bulan, Guest Token)
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('template_id')->constrained()->onDelete('cascade');
            $table->string('slug')->unique(); // Permanen
            $table->string('nama_panggilan_pria')->nullable();
            $table->string('nama_lengkap_pria')->nullable();
            $table->string('nama_ortu_pria')->nullable();
            $table->string('nama_panggilan_wanita')->nullable();
            $table->string('nama_lengkap_wanita')->nullable();
            $table->string('nama_ortu_wanita')->nullable();
            $table->string('foto_utama')->nullable();
            $table->timestamp('tayang_mulai')->nullable();
            $table->timestamp('tayang_berakhir')->nullable(); // Masa tayang default +4 bulan
            $table->string('guest_token')->unique()->nullable(); // Untuk generate tamu tanpa login
            $table->enum('status', ['draft', 'active', 'expired'])->default('draft');
            $table->timestamps();
        });

        // 2. Invitation Events Table (Akad, Resepsi, dll)
        Schema::create('invitation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('nama_acara'); // Contoh: Akad Nikah, Resepsi
            $table->dateTime('tanggal_waktu');
            $table->string('lokasi_nama');
            $table->text('lokasi_alamat');
            $table->string('google_maps_link')->nullable();
            $table->timestamps();
        });

        // 3. Invitation Galleries Table (Max 10 Foto sesuai BRD)
        Schema::create('invitation_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('foto_url');
            $table->timestamps();
        });

        // 4. Love Stories Table
        Schema::create('love_stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->year('tahun')->nullable();
            $table->text('deskripsi');
            $table->timestamps();
        });

        // 5. Digital Wallets Table (Rekening / E-Wallet)
        Schema::create('digital_wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('penyedia'); // Contoh: BCA, Dana, OVO
            $table->string('no_rekening');
            $table->string('nama_pemilik');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_wallets');
        Schema::dropIfExists('love_stories');
        Schema::dropIfExists('invitation_galleries');
        Schema::dropIfExists('invitation_events');
        Schema::dropIfExists('invitations');
    }
};
