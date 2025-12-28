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
        Schema::create('aset_lumpsum', function (Blueprint $table) {
            $table->id();
            $table->string('site_id')->nullable();
            $table->string('site_name')->nullable();
            $table->string('merk')->nullable();
            $table->string('jenis')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('foto_awal')->nullable();
            $table->enum('status', ['baik', 'rusak'])->default('baik');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('site_id');
            $table->index('status');
            $table->index('serial_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_lumpsum');
    }
};
