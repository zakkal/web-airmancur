<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shows', function (Blueprint $table) {
            $table->enum('show_type', ['audio', 'timer'])->default('audio')->after('source');
            $table->string('audio_file')->nullable()->change(); // Make audio_file nullable for timer shows
        });
    }

    public function down(): void
    {
        Schema::table('shows', function (Blueprint $table) {
            $table->dropColumn('show_type');
            // Note: Can't easily revert nullable change without data loss
        });
    }
};
