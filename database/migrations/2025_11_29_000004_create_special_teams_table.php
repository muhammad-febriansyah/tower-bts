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
        // Table untuk tim khusus (civil/elektrik)
        Schema::create('special_teams', function (Blueprint $table) {
            $table->id();
            $table->string('team_name');
            $table->enum('team_type', ['civil', 'elektrik', 'mekanikal', 'lainnya']);
            $table->string('area_kerja')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('team_type');
            $table->index('area_kerja');
        });

        // Table untuk assignment TT ke tim khusus
        Schema::create('tt_special_team_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trouble_ticket_id')->constrained('trouble_tickets')->onDelete('cascade');
            $table->foreignId('special_team_id')->constrained('special_teams')->onDelete('cascade');
            $table->foreignId('assigned_by')->constrained('users')->onDelete('cascade')->comment('Manager Operasional RSS');
            $table->decimal('estimasi_biaya', 15, 2)->nullable();
            $table->text('scope_pekerjaan')->nullable();
            $table->enum('status', ['assigned', 'on_progress', 'completed', 'cancelled'])->default('assigned');
            $table->timestamp('assigned_at');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('trouble_ticket_id');
            $table->index('special_team_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tt_special_team_assignments');
        Schema::dropIfExists('special_teams');
    }
};
