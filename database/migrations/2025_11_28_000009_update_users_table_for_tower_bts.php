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
        Schema::table('users', function (Blueprint $table) {
            $table->string('imei')->unique()->nullable()->after('email');
            $table->enum('role', ['engineer', 'mitra', 'rss', 'manager_operasional_rss', 'hd_rss', 'admin'])->default('engineer')->after('password');
            $table->string('no_hp')->nullable()->after('role');
            $table->string('area_kerja')->nullable()->after('no_hp');
            $table->boolean('is_active')->default(true)->after('area_kerja');

            // Indexes
            $table->index('imei');
            $table->index('role');
            $table->index('area_kerja');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['imei']);
            $table->dropIndex(['role']);
            $table->dropIndex(['area_kerja']);

            $table->dropColumn(['imei', 'role', 'no_hp', 'area_kerja', 'is_active']);
        });
    }
};
