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
        Schema::create('budget_realisasi', function (Blueprint $table) {
            $table->id();
            $table->string('realisasi_number')->unique();
            $table->foreignId('budget_operasional_id')->constrained('budget_operasional')->onDelete('cascade');
            $table->enum('kategori_biaya', ['bbm', 'transport', 'material', 'jasa', 'lainnya']);
            $table->decimal('jumlah', 15, 2);
            $table->text('keterangan')->nullable();

            // GPS Location
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('lokasi_name')->nullable();

            // Evidence
            $table->json('foto_bukti')->nullable(); // Array of photo paths
            $table->string('nota_bukti')->nullable();

            $table->date('tanggal_realisasi');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('realisasi_number');
            $table->index('budget_operasional_id');
            $table->index('kategori_biaya');
            $table->index('tanggal_realisasi');
            $table->index(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_realisasi');
    }
};
