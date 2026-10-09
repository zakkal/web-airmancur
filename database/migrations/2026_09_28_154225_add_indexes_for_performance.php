<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add indexes to improve query performance
        Schema::table('shows', function (Blueprint $table) {
            $table->index('created_at'); // For ordering shows
        });

        Schema::table('show_schedules', function (Blueprint $table) {
            $table->index(['status', 'scheduled_at']); // For finding pending schedules
            $table->index('show_id'); // For counting schedules per show
        });

        Schema::table('show_keyframes', function (Blueprint $table) {
            $table->index(['show_id', 'timestamp']); // For keyframe sync
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('created_at'); // For recent activity
        });

        Schema::table('power_logs', function (Blueprint $table) {
            $table->index('created_at'); // For power charts
        });
    }

    public function down(): void
    {
        Schema::table('shows', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('show_schedules', function (Blueprint $table) {
            $table->dropIndex(['status', 'scheduled_at']);
            $table->dropIndex(['show_id']);
        });

        Schema::table('show_keyframes', function (Blueprint $table) {
            $table->dropIndex(['show_id', 'timestamp']);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('power_logs', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
    }
};
