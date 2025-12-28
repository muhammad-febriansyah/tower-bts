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
            $table->foreignId('lumpsum_item_id')->nullable()->after('aset_lumpsum_id')->constrained('lumpsum_items')->nullOnDelete();
            $table->foreignId('shopping_list_item_id')->nullable()->after('lumpsum_item_id')->constrained('shopping_list_items')->nullOnDelete();
            $table->integer('quantity')->default(1)->after('shopping_list_item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budget_requests', function (Blueprint $table) {
            $table->dropForeign(['lumpsum_item_id']);
            $table->dropForeign(['shopping_list_item_id']);
            $table->dropColumn(['lumpsum_item_id', 'shopping_list_item_id', 'quantity']);
        });
    }
};
