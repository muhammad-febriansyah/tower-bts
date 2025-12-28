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
        Schema::table('mbp_requests', function (Blueprint $table) {
            // Ubah site_id menjadi foreign key
            $table->dropColumn(['site_id', 'site_name']);
        });

        Schema::table('mbp_requests', function (Blueprint $table) {
            // Tambah foreign key ke sites
            $table->foreignId('site_id')->after('mbp_number')->constrained('sites')->onDelete('cascade');

            // Tambah link ke budget jika ada
            $table->foreignId('budget_operasional_id')->nullable()->after('engineer_id')->constrained('budget_operasional')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mbp_requests', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
            $table->dropForeign(['budget_operasional_id']);
            $table->dropColumn(['site_id', 'budget_operasional_id']);
        });

        Schema::table('mbp_requests', function (Blueprint $table) {
            $table->string('site_id');
            $table->string('site_name')->nullable();
        });
    }
};
