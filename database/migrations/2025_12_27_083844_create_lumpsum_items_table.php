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
        Schema::create('lumpsum_items', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->string('regional');
            $table->decimal('nilai_per_bulan', 15, 2)->default(0);
            $table->decimal('nilai_per_tahun', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('regional');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lumpsum_items');
    }
};
