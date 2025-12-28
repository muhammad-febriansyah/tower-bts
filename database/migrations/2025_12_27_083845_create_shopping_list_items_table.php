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
        Schema::create('shopping_list_items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_cor')->unique();
            $table->text('deskripsi_pekerjaan');
            $table->string('satuan');
            $table->string('regional');
            $table->decimal('harga_material', 15, 2)->default(0);
            $table->decimal('harga_jasa', 15, 2)->default(0);
            $table->decimal('harga_total', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['regional', 'is_active']);
            $table->index('kode_cor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shopping_list_items');
    }
};
