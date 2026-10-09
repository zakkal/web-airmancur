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
        Schema::create('led_states', function (Blueprint $table) {
            $table->id();
            $table->integer('red')->default(0);
            $table->integer('green')->default(0);
            $table->integer('blue')->default(0);
            $table->integer('brightness')->default(100);
            $table->boolean('is_on')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('led_states');
    }
};
