<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, alter the enum to include ALL values (old + new)
        DB::statement("ALTER TABLE trouble_tickets MODIFY COLUMN status ENUM('open', 'assigned', 'in_progress', 'pending', 'completed', 'closed', 'cancelled') NOT NULL DEFAULT 'open'");

        // Now update the data to use new values
        DB::statement("UPDATE trouble_tickets SET status = 'assigned' WHERE status = 'open'");
        DB::statement("UPDATE trouble_tickets SET status = 'completed' WHERE status = 'closed'");

        // Finally, remove old enum values
        DB::statement("ALTER TABLE trouble_tickets MODIFY COLUMN status ENUM('assigned', 'in_progress', 'pending', 'completed', 'cancelled') NOT NULL DEFAULT 'assigned'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert status values
        DB::statement("UPDATE trouble_tickets SET status = 'open' WHERE status = 'assigned'");
        DB::statement("UPDATE trouble_tickets SET status = 'closed' WHERE status = 'completed'");

        // Revert the enum column to old values
        DB::statement("ALTER TABLE trouble_tickets MODIFY COLUMN status ENUM('open', 'in_progress', 'closed', 'pending') NOT NULL DEFAULT 'open'");
    }
};
