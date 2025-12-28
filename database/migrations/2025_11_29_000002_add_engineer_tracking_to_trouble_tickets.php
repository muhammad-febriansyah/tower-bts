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
            // Tracking pergerakan engineer (Fitur Tracing dari dokumen)
            $table->decimal('latitude_start', 10, 8)->nullable()->after('completed_at');
            $table->decimal('longitude_start', 11, 8)->nullable()->after('latitude_start');
            $table->decimal('latitude_arrive', 10, 8)->nullable()->after('longitude_start');
            $table->decimal('longitude_arrive', 11, 8)->nullable()->after('latitude_arrive');
            $table->decimal('latitude_complete', 10, 8)->nullable()->after('longitude_arrive');
            $table->decimal('longitude_complete', 11, 8)->nullable()->after('latitude_complete');

            // Untuk TT yang butuh tim khusus
            $table->boolean('need_special_team')->default(false)->after('prioritas');
            $table->enum('special_team_type', ['civil', 'elektrik', 'lainnya'])->nullable()->after('need_special_team');
            $table->foreignId('manager_operasional_id')->nullable()->after('engineer_id')->constrained('users')->onDelete('set null');

            // Source TT (dari mana TT berasal)
            $table->enum('source', ['tenant', 'internal_mitratel', 'mbp', 'preventive'])->nullable()->after('jenis_tt');

            $table->index(['latitude_start', 'longitude_start']);
            $table->index('need_special_team');
            $table->index('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trouble_tickets', function (Blueprint $table) {
            $table->dropIndex(['latitude_start', 'longitude_start']);
            $table->dropIndex(['need_special_team']);
            $table->dropIndex(['source']);

            $table->dropForeign(['manager_operasional_id']);
            $table->dropColumn([
                'latitude_start',
                'longitude_start',
                'latitude_arrive',
                'longitude_arrive',
                'latitude_complete',
                'longitude_complete',
                'need_special_team',
                'special_team_type',
                'manager_operasional_id',
                'source'
            ]);
        });
    }
};
