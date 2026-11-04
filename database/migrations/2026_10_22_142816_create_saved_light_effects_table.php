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
        Schema::create('saved_light_effects', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama effect (misal: "Effect Merah Terang")
            $table->string('effect_type')->default('rgb'); // 'rgb' atau 'esp32_effect'
            
            // RGB Color Data (for 'rgb' type)
            $table->integer('rgb_r')->nullable(); // Red (0-255)
            $table->integer('rgb_g')->nullable(); // Green (0-255)
            $table->integer('rgb_b')->nullable(); // Blue (0-255)
            
            // ESP32 Effect Data (for 'esp32_effect' type)
            $table->integer('esp32_effect_id')->nullable(); // 1=Rainbow, 2=Strobe, dll
            $table->integer('speed')->nullable(); // Speed untuk ESP32 effect (0-100)
            $table->integer('brightness')->nullable(); // Brightness untuk ESP32 effect (0-100)
            
            $table->text('description')->nullable(); // Deskripsi effect
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_light_effects');
    }
};
