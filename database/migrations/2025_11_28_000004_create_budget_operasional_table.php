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
        Schema::create('budget_operasional', function (Blueprint $table) {
            $table->id();
            $table->string('budget_number')->unique();
            $table->foreignId('engineer_id')->constrained('users')->onDelete('cascade');
            $table->enum('kategori', ['pm', 'mbp', 'survey', 'operasional'])->nullable();
            $table->decimal('jumlah', 15, 2);
            $table->decimal('saldo_sisa', 15, 2);
            $table->date('tanggal_dropping');
            $table->text('keterangan')->nullable();
            $table->foreignId('dropped_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('budget_number');
            $table->index('engineer_id');
            $table->index('kategori');
            $table->index('tanggal_dropping');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_operasional');
    }
};
