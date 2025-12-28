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
        Schema::create('tt_documentations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trouble_ticket_id')->constrained('trouble_tickets')->onDelete('cascade');
            $table->enum('tipe', ['foto', 'video', 'document']);
            $table->string('file_path');
            $table->string('file_name')->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // Indexes
            $table->index('trouble_ticket_id');
            $table->index('tipe');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tt_documentations');
    }
};
