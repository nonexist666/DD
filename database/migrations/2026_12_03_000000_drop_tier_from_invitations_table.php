<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom `tier` adalah duplikasi dari `paket` dan tidak pernah dipakai
 * oleh kode aplikasi. Hapus agar hanya ada satu sumber kebenaran.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('invitations', 'tier')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->dropColumn('tier');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('invitations', 'tier')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->enum('tier', ['hemat', 'pro', 'unlimited'])->default('pro')->after('paket');
            });
        }
    }
};
