<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Invitations Index
        Schema::table('invitations', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('template_id');
            // slug sudah unique (sudah otomatis punya index)
            $table->index('status');
        });

        // 2. Invitation Events Index
        Schema::table('invitation_events', function (Blueprint $table) {
            $table->index('invitation_id');
        });

        // 3. Invitation Galleries Index
        Schema::table('invitation_galleries', function (Blueprint $table) {
            $table->index('invitation_id');
        });

        // 4. Love Stories Index
        Schema::table('love_stories', function (Blueprint $table) {
            $table->index('invitation_id');
        });

        // 5. Digital Wallets Index
        Schema::table('digital_wallets', function (Blueprint $table) {
            $table->index('invitation_id');
        });

        // 6. Guests Index
        Schema::table('guests', function (Blueprint $table) {
            $table->index('invitation_id');
            $table->index('kode_unik');
        });

        // 7. RSVPs Index
        Schema::table('rsvps', function (Blueprint $table) {
            $table->index('invitation_id');
        });

        // 8. Wishes Index
        Schema::table('wishes', function (Blueprint $table) {
            $table->index('invitation_id');
        });

        // 9. Transactions Index
        Schema::table('transactions', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('order_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['template_id']);
            $table->dropIndex(['status']);
        });

        Schema::table('invitation_events', function (Blueprint $table) {
            $table->dropIndex(['invitation_id']);
        });

        Schema::table('invitation_galleries', function (Blueprint $table) {
            $table->dropIndex(['invitation_id']);
        });

        Schema::table('love_stories', function (Blueprint $table) {
            $table->dropIndex(['invitation_id']);
        });

        Schema::table('digital_wallets', function (Blueprint $table) {
            $table->dropIndex(['invitation_id']);
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->dropIndex(['invitation_id']);
            $table->dropIndex(['kode_unik']);
        });

        Schema::table('rsvps', function (Blueprint $table) {
            $table->dropIndex(['invitation_id']);
        });

        Schema::table('wishes', function (Blueprint $table) {
            $table->dropIndex(['invitation_id']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['order_id']);
            $table->dropIndex(['status']);
        });
    }
};
