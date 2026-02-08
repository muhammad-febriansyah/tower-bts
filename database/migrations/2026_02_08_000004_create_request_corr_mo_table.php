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
        Schema::create('request_corr_mo', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->foreignId('trouble_ticket_id')->constrained('trouble_tickets')->onDelete('cascade');
            $table->enum('category', ['CSR', 'Corrective', 'Penerangan Problem']); // from PDF
            $table->string('ticket_type'); // e.g., 'CSR Lebih dari 40 Jt', 'Halaman'
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('request_number');
            $table->index('trouble_ticket_id');
            $table->index('status');
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_corr_mo');
    }
};
