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
        Schema::table('show_keyframes', function (Blueprint $table) {
            $table->integer('decoder_id')->nullable()->after('data')->comment('Decoder number (1-3)');
            $table->integer('channel_id')->nullable()->after('decoder_id')->comment('Channel number (1-30)');
        });
        
        // Also update enum to include 'effect' and 'effect_off' types
        DB::statement("ALTER TABLE show_keyframes MODIFY COLUMN type ENUM('led', 'pump', 'effect', 'effect_off') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('show_keyframes', function (Blueprint $table) {
            $table->dropColumn(['decoder_id', 'channel_id']);
        });
    }
};
