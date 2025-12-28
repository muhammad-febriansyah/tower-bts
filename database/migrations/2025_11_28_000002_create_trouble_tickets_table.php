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
        Schema::create('trouble_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique();
            $table->enum('jenis_tt', [
                'kebersihan',
                'perbaikan_lumpsum',
                'corrective',
                'corrective_cme',
                'jasa',
                'imbas_petir',
                'pengisian_bbm',
                'mbp'
            ]);
            $table->text('deskripsi_masalah');
            $table->string('lokasi')->nullable();
            $table->string('site_id')->nullable();
            $table->string('site_name')->nullable();
            $table->enum('status', ['open', 'in_progress', 'closed', 'pending'])->default('open');
            $table->enum('prioritas', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->foreignId('engineer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('ticket_number');
            $table->index('jenis_tt');
            $table->index('status');
            $table->index('engineer_id');
            $table->index('site_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trouble_tickets');
    }
};
