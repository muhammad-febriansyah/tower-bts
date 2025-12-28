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
            $table->string('whatsapp')->nullable()->after('no_hp');
            $table->text('alamat')->nullable()->after('area_kerja');

            // Fields for Mitra (Partner companies)
            $table->string('company_name')->nullable()->after('alamat');
            $table->string('contract_number')->nullable()->after('company_name');
            $table->date('contract_start')->nullable()->after('contract_number');
            $table->date('contract_end')->nullable()->after('contract_start');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp',
                'alamat',
                'company_name',
                'contract_number',
                'contract_start',
                'contract_end',
            ]);
        });
    }
};
