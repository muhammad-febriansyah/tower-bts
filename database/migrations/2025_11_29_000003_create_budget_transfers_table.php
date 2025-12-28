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
        // Table untuk tracking transfer budget dari RSS ke Engineer
        Schema::create('budget_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('transfer_number')->unique();
            $table->foreignId('budget_request_id')->constrained('budget_requests')->onDelete('cascade');
            $table->foreignId('from_rss_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('to_engineer_id')->constrained('users')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->text('catatan')->nullable();
            $table->timestamp('transferred_at');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('transfer_number');
            $table->index('budget_request_id');
            $table->index('from_rss_id');
            $table->index('to_engineer_id');
            $table->index('transferred_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_transfers');
    }
};
