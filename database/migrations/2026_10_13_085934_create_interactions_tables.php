<?php

// database/migrations/2026_10_13_000003_create_interactions_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Guests Table
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('nama_tamu');
            $table->string('kode_unik')->unique();
            $table->enum('status_kirim', ['belum', 'sudah'])->default('belum');
            $table->timestamps();
        });

        // 2. RSVPs Table
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->enum('kehadiran', ['hadir', 'tidak_hadir', 'ragu']);
            $table->integer('jumlah_pax')->default(1);
            $table->timestamps();
        });

        // 3. Wishes Table (Ucapan & Doa)
        Schema::create('wishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->text('pesan');
            $table->boolean('is_visible')->default(true); // Untuk moderasi admin/customer
            $table->timestamps();
        });

        // 4. Activity Logs Table
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('aksi');
            $table->text('deskripsi')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('wishes');
        Schema::dropIfExists('rsvps');
        Schema::dropIfExists('guests');
    }
};
