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
        Schema::table('aset_lumpsum', function (Blueprint $table) {
            // Ubah site_id menjadi foreign key
            $table->dropColumn(['site_id', 'site_name']);
        });

        Schema::table('aset_lumpsum', function (Blueprint $table) {
            // Tambah foreign key ke sites table
            $table->foreignId('site_id')->after('id')->constrained('sites')->onDelete('cascade');

            // Tambah kategori aset untuk lebih spesifik
            $table->string('kategori')->nullable()->after('jenis')->comment('AC, Shelter, Genset, dll');

            // Tambah dokumentasi foto/video lebih detail
            $table->json('foto_detail')->nullable()->after('foto_awal')->comment('Multiple photos/videos');

            $table->index('kategori');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aset_lumpsum', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
            $table->dropColumn(['kategori', 'foto_detail']);
        });

        Schema::table('aset_lumpsum', function (Blueprint $table) {
            $table->string('site_id')->nullable();
            $table->string('site_name')->nullable();
        });
    }
};
