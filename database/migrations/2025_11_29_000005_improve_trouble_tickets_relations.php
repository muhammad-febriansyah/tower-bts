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
            // Ubah site_id menjadi foreign key
            $table->dropColumn(['site_id', 'site_name']);
        });

        Schema::table('trouble_tickets', function (Blueprint $table) {
            // Tambah foreign key ke sites
            $table->foreignId('site_id')->after('lokasi')->constrained('sites')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trouble_tickets', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
            $table->dropColumn('site_id');
        });

        Schema::table('trouble_tickets', function (Blueprint $table) {
            $table->string('site_id')->nullable();
            $table->string('site_name')->nullable();
        });
    }
};
