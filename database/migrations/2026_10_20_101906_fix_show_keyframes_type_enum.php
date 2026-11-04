<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'effect' to the ENUM type column
        DB::statement("ALTER TABLE show_keyframes MODIFY COLUMN type ENUM('led', 'pump', 'effect') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original ENUM
        DB::statement("ALTER TABLE show_keyframes MODIFY COLUMN type ENUM('led', 'pump') NOT NULL");
    }
};
