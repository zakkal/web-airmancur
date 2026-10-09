<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dmx_lights', function (Blueprint $table) {
            $table->string('saved_color', 7)->nullable()->after('is_active'); // Store as hex color #RRGGBB
        });
    }

    public function down(): void
    {
        Schema::table('dmx_lights', function (Blueprint $table) {
            $table->dropColumn('saved_color');
        });
    }
};
