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
        Schema::create('budget_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->enum('referensi_type', ['trouble_ticket', 'preventive_maintenance'])->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();
            $table->foreignId('trouble_ticket_id')->nullable()->constrained('trouble_tickets')->onDelete('cascade');
            $table->foreignId('aset_lumpsum_id')->nullable()->constrained('aset_lumpsum')->onDelete('cascade');
            $table->text('detil_spesifikasi');
            $table->decimal('estimasi_biaya', 15, 2);
            $table->enum('status', ['pending', 'approved', 'rejected', 'transferred'])->default('pending');
            $table->text('catatan_rss')->nullable();
            $table->foreignId('requested_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('request_number');
            $table->index('status');
            $table->index('requested_by');
            $table->index(['referensi_type', 'referensi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_requests');
    }
};
