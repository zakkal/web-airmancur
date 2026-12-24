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
        Schema::create('decoder_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('decoder_id')->constrained()->onDelete('cascade');
            $table->integer('channel_number'); // 1-30
            $table->string('name')->nullable(); // "Lampu Kiri", "Pompa Utama"
            $table->enum('type', ['lamp', 'pump'])->default('lamp'); // lamp = 3 DMX (RGB), pump = 1 DMX (speed)
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Unique constraint: satu decoder tidak bisa punya 2 channel dengan nomor yang sama
            $table->unique(['decoder_id', 'channel_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('decoder_channels');
    }
};
