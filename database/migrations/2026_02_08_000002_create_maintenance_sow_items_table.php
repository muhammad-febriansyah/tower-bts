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
        Schema::create('maintenance_sow_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_order_id')->constrained('maintenance_orders')->onDelete('cascade');
            $table->enum('category', ['mo_site', 'mo_tenant']);
            $table->string('item_code'); // e.g., 'proteksi', 'penerangan', 'antena_mw', etc.
            $table->string('item_name');
            $table->string('item_icon')->nullable(); // for mobile UI
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->integer('order_index')->default(0); // for ordering items
            $table->timestamps();

            // Indexes
            $table->index('maintenance_order_id');
            $table->index(['category', 'item_code']);
            $table->index('is_completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_sow_items');
    }
};
