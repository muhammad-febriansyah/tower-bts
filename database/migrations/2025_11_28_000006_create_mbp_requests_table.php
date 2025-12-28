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
        Schema::create('mbp_requests', function (Blueprint $table) {
            $table->id();
            $table->string('mbp_number')->unique();
            $table->string('site_id');
            $table->string('site_name')->nullable();
            $table->text('keterangan_gangguan')->nullable();
            $table->enum('status', ['requested', 'submitted', 'assigned', 'on_progress', 'completed', 'cancelled'])->default('requested');

            // HD RSS
            $table->foreignId('hd_rss_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('submitted_at')->nullable();

            // Engineer Assignment
            $table->foreignId('engineer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('assigned_at')->nullable();

            // Tracking
            $table->decimal('latitude_setup', 10, 8)->nullable();
            $table->decimal('longitude_setup', 11, 8)->nullable();
            $table->timestamp('setup_at')->nullable();

            // Documentation
            $table->json('foto_instalasi')->nullable();
            $table->text('catatan_engineer')->nullable();

            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('mbp_number');
            $table->index('site_id');
            $table->index('status');
            $table->index('engineer_id');
            $table->index('hd_rss_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mbp_requests');
    }
};
