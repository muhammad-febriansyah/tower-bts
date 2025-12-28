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
        // Table untuk tracking semua aktivitas (audit trail)
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('activity_type'); // login, create_tt, approve_budget, dll
            $table->string('module'); // tt, pm, budget, mbp
            $table->morphs('subject'); // Relasi polymorphic ke berbagai model
            $table->text('description')->nullable();
            $table->json('properties')->nullable(); // Data tambahan
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('device_info')->nullable(); // Info device dari Flutter
            $table->string('ip_address')->nullable();
            $table->timestamps();

            // Indexes
            // Note: morphs() sudah otomatis membuat index untuk subject_type & subject_id
            $table->index('activity_type');
            $table->index('module');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
