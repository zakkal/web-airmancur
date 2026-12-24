<?php

/**
 * Fix Decoder 10 to Decoder 1
 * This will rename Decoder 10 to Decoder 1
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n🔄 Fixing Decoder 10 to Decoder 1...\n\n";

try {
    DB::beginTransaction();
    
    // Check if Decoder 10 exists
    $decoder10 = DB::table('decoders')->where('id', 10)->first();
    if (!$decoder10) {
        echo "❌ Decoder 10 not found!\n";
        exit(1);
    }
    
    // Update channels first
    DB::table('decoder_channels')
        ->where('decoder_id', 10)
        ->update(['decoder_id' => 1]);
    echo "✓ Updated channels from Decoder 10 to Decoder 1\n";
    
    // Update decoder
    DB::table('decoders')
        ->where('id', 10)
        ->update(['id' => 1]);
    echo "✓ Renamed Decoder 10 to Decoder 1\n";
    
    // Reset AUTO_INCREMENT
    DB::statement('ALTER TABLE decoders AUTO_INCREMENT = 2');
    echo "✓ Set AUTO_INCREMENT to 2\n";
    
    DB::commit();
    
    echo "\n✅ SUCCESS! Decoder 10 is now Decoder 1\n";
    echo "Next decoder will be ID: 2\n\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
