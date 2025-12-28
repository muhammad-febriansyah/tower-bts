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
        Schema::table('budget_requests', function (Blueprint $table) {
            $table->foreignId('confirmed_by')->nullable()->after('reviewed_by')->constrained('users')->onDelete('set null');
            $table->timestamp('confirmed_at')->nullable()->after('reviewed_at');
            $table->text('confirmation_notes')->nullable()->after('catatan_rss');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budget_requests', function (Blueprint $table) {
            $table->dropForeign(['confirmed_by']);
            $table->dropColumn(['confirmed_by', 'confirmed_at', 'confirmation_notes']);
        });
    }
};
