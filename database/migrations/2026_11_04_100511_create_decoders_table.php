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
        Schema::create('decoders', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // "Decoder Utama"
            $table->text('description')->nullable(); // "Untuk lampu stage"
            $table->integer('dmx_start_address')->default(1); // DMX start address (1, 31, 61, etc)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('decoders');
    }
};
