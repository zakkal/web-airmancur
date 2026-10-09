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
        Schema::create('dmx_lights', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('dmx_start_address')->unique();
            $table->enum('led_type', ['RGB', 'RGBW', 'SINGLE'])->default('RGB');
            $table->integer('channel_count')->default(3);
            $table->integer('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('dmx_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('max_channels')->default(30);
            $table->integer('decoder_channels')->default(24);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dmx_lights');
        Schema::dropIfExists('dmx_settings');
    }
};
