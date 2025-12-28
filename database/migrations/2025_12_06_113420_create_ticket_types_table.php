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
        Schema::create('ticket_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama jenis tiket (e.g., Kebersihan, Corrective)
            $table->string('code')->unique(); // Kode unik (e.g., kebersihan, corrective)
            $table->text('description')->nullable(); // Deskripsi jenis tiket
            $table->boolean('is_active')->default(true); // Status aktif/tidak
            $table->integer('order')->default(0); // Urutan tampilan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_types');
    }
};
