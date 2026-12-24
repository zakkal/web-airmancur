<?php

/**
 * Reset Decoder Auto-Increment
 * This will:
 * 1. Delete all decoders and channels
 * 2. Reset AUTO_INCREMENT to 1
 * 3. Next decoder will be ID 1
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n🔄 Resetting decoder IDs...\n\n";

try {
    DB::beginTransaction();
    
    // Delete all channels first
    $channelCount = DB::table('decoder_channels')->count();
    DB::table('decoder_channels')->delete();
    echo "✓ Deleted {$channelCount} channels\n";
    
    // Delete all decoders
    $decoderCount = DB::table('decoders')->count();
    DB::table('decoders')->delete();
    echo "✓ Deleted {$decoderCount} decoders\n";
    
    // Reset AUTO_INCREMENT for both tables
    DB::statement('ALTER TABLE decoder_channels AUTO_INCREMENT = 1');
    DB::statement('ALTER TABLE decoders AUTO_INCREMENT = 1');
    echo "✓ Reset AUTO_INCREMENT to 1\n";
    
    DB::commit();
    
    echo "\n✅ SUCCESS! Database is clean.\n";
    echo "Next decoder will be ID: 1\n\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
