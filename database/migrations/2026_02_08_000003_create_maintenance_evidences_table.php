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
        Schema::create('maintenance_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_order_id')->constrained('maintenance_orders')->onDelete('cascade');
            $table->foreignId('sow_item_id')->constrained('maintenance_sow_items')->onDelete('cascade');
            $table->string('evidence_type'); // e.g., 'kabel_sambungan', 'kondisi_splitzen', etc.
            $table->string('file_path');
            $table->string('file_type')->default('image'); // image, video, document
            $table->boolean('is_draft')->default(false); // for offline mode
            $table->timestamp('synced_at')->nullable(); // when uploaded from offline to server
            $table->text('description')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('maintenance_order_id');
            $table->index('sow_item_id');
            $table->index('is_draft');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_evidences');
    }
};
