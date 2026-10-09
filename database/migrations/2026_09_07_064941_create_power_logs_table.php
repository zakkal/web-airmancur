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
        Schema::create('power_logs', function (Blueprint $table) {
            $table->id();
            $table->float('voltage')->nullable()->default(12.0);
            $table->float('current')->nullable()->default(0);
            $table->float('power_watts')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('power_logs');
    }
};
