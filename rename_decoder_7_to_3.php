<?php

/**
 * Rename Decoder 7 to Decoder 3
 * This will change the ID from 7 to 3
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n🔄 Renaming Decoder 7 to Decoder 3...\n\n";

try {
    DB::beginTransaction();
    
    // Check if Decoder 7 exists
    $decoder7 = DB::table('decoders')->where('id', 7)->first();
    if (!$decoder7) {
        echo "❌ Decoder 7 not found!\n";
        exit(1);
    }
    
    // Check if Decoder 3 already exists
    $decoder3 = DB::table('decoders')->where('id', 3)->first();
    if ($decoder3) {
        echo "⚠️  Decoder 3 already exists! Please delete it first.\n";
        exit(1);
    }
    
    // Update decoder_channels first (foreign key)
    DB::table('decoder_channels')
        ->where('decoder_id', 7)
        ->update(['decoder_id' => 3]);
    
    echo "✓ Updated channels from Decoder 7 to Decoder 3\n";
    
    // Update decoder
    DB::table('decoders')
        ->where('id', 7)
        ->update(['id' => 3]);
    
    echo "✓ Renamed Decoder 7 to Decoder 3\n";
    
    DB::commit();
    
    echo "\n✅ SUCCESS! Decoder 7 is now Decoder 3\n\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
