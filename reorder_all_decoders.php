<?php

/**
 * Reorder All Decoders
 * This will renumber all decoders sequentially starting from 1
 * Example: Decoder 1, 2, 7, 8 → becomes → 1, 2, 3, 4
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n🔄 Reordering all decoders...\n\n";

try {
    DB::beginTransaction();
    
    // Get all decoders ordered by ID
    $decoders = DB::table('decoders')->orderBy('id')->get();
    
    if ($decoders->isEmpty()) {
        echo "⚠️  No decoders found!\n";
        exit(0);
    }
    
    echo "Found " . count($decoders) . " decoder(s)\n\n";
    
    // Temporarily move all to high IDs to avoid conflicts
    $tempIdStart = 1000;
    foreach ($decoders as $index => $decoder) {
        $tempId = $tempIdStart + $index;
        
        // Update channels first
        DB::table('decoder_channels')
            ->where('decoder_id', $decoder->id)
            ->update(['decoder_id' => $tempId]);
        
        // Update decoder
        DB::table('decoders')
            ->where('id', $decoder->id)
            ->update(['id' => $tempId]);
        
        echo "  Step 1: Decoder {$decoder->id} → Temp ID {$tempId}\n";
    }
    
    echo "\n";
    
    // Now renumber from 1
    $newId = 1;
    foreach ($decoders as $index => $decoder) {
        $tempId = $tempIdStart + $index;
        
        // Update channels
        DB::table('decoder_channels')
            ->where('decoder_id', $tempId)
            ->update(['decoder_id' => $newId]);
        
        // Update decoder
        DB::table('decoders')
            ->where('id', $tempId)
            ->update(['id' => $newId]);
        
        echo "  Step 2: Temp ID {$tempId} → Decoder {$newId} ✓\n";
        
        $newId++;
    }
    
    // Reset auto-increment
    DB::statement("ALTER TABLE decoders AUTO_INCREMENT = " . $newId);
    
    DB::commit();
    
    echo "\n✅ SUCCESS! Decoders renumbered from 1 to " . ($newId - 1) . "\n";
    echo "Next decoder will be ID: {$newId}\n\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
