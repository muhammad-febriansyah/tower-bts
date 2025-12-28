<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trouble_tickets', function (Blueprint $table) {
            // Add fields for mobile app
            $table->string('judul_masalah')->nullable()->after('ticket_number');
            $table->string('priority')->nullable()->after('prioritas'); // Alias for prioritas
            $table->string('foto_before')->nullable()->after('completed_at');
            $table->string('foto_after')->nullable()->after('foto_before');
            $table->text('catatan_engineer')->nullable()->after('foto_after');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trouble_tickets', function (Blueprint $table) {
            $table->dropColumn([
                'judul_masalah',
                'priority',
                'foto_before',
                'foto_after',
                'catatan_engineer',
            ]);
        });
    }
};
