<?php

// database/migrations/2026_10_13_000001_create_core_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Quota Histories Table
        Schema::create('quota_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('jumlah');
            $table->enum('tipe', ['penambahan', 'pengurangan']);
            $table->string('keterangan');
            $table->timestamps();
        });

        // 2. Templates Table
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('nama_template');
            $table->string('slug')->unique();
            $table->string('preview_image')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Catalogs Table
        Schema::create('catalogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained()->onDelete('cascade');
            $table->string('kategori')->nullable();
            $table->timestamps();
        });

        // 4. Settings Table
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('catalogs');
        Schema::dropIfExists('templates');
        Schema::dropIfExists('quota_histories');
    }
};
