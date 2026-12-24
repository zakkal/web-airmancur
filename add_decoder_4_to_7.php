<?php

/**
 * Add Decoder 4 to 7 (30 channels each)
 * 
 * Run this after you already have Decoder 1-3 configured
 * This will add 120 more channels (4×30)
 * 
 * Usage: php add_decoder_4_to_7.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n╔═══════════════════════════════════════════════════╗\n";
echo "║  Add Decoder 4-7 (30 channels each)             ║\n";
echo "║  Total: +120 channels                            ║\n";
echo "╚═══════════════════════════════════════════════════╝\n\n";

// Configuration for new decoders
$newDecoders = [
    4 => ['start_dmx' => 145, 'channels' => 30],
    5 => ['start_dmx' => 235, 'channels' => 30],
    6 => ['start_dmx' => 325, 'channels' => 30],
    7 => ['start_dmx' => 415, 'channels' => 30],
];

// Ask user which decoders to add
echo "Which decoders do you want to add?\n";
echo "1. Only Decoder 4\n";
echo "2. Decoder 4 and 5\n";
echo "3. Decoder 4, 5, and 6\n";
echo "4. All (Decoder 4, 5, 6, 7)\n";
echo "\nEnter choice (1-4): ";

// For script execution, we'll add all by default
// You can modify this to be interactive if needed
$choice = 4; // Add all decoders

$decodersToAdd = [];
switch ($choice) {
    case 1:
        $decodersToAdd = [4];
        break;
    case 2:
        $decodersToAdd = [4, 5];
        break;
    case 3:
        $decodersToAdd = [4, 5, 6];
        break;
    case 4:
    default:
        $decodersToAdd = [4, 5, 6, 7];
        break;
}

echo "\nAdding decoders: " . implode(', ', $decodersToAdd) . "\n\n";

DB::beginTransaction();

try {
    foreach ($decodersToAdd as $decoderId) {
        $config = $newDecoders[$decoderId];
        
        echo "➕ Creating Decoder {$decoderId} ({$config['channels']} channels)...\n";
        
        // Create decoder
        DB::table('decoders')->insert([
            'id' => $decoderId,
            'name' => "Decoder {$decoderId}",
            'description' => "Decoder {$decoderId} - {$config['channels']} channels",
            'dmx_start_address' => $config['start_dmx'],
            'channel_count' => $config['channels'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Create channels
        for ($ch = 1; $ch <= $config['channels']; $ch++) {
            $dmxStart = $config['start_dmx'] + (($ch - 1) * 3);
            DB::table('decoder_channels')->insert([
                'decoder_id' => $decoderId,
                'channel_number' => $ch,
                'name' => "D{$decoderId}-CH{$ch}",
                'dmx_address' => $dmxStart,
                'type' => 'rgb',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        $endDmx = $config['start_dmx'] + ($config['channels'] * 3) - 1;
        echo "   ✓ Decoder {$decoderId}: {$config['channels']} channels created (DMX {$config['start_dmx']}-{$endDmx})\n";
    }
    
    DB::commit();
    
    $totalNewChannels = count($decodersToAdd) * 30;
    echo "\n✅ SUCCESS! Added " . count($decodersToAdd) . " decoder(s) with {$totalNewChannels} channels\n";
    
    // Show summary
    echo "\n📊 Summary:\n";
    foreach ($decodersToAdd as $decoderId) {
        $config = $newDecoders[$decoderId];
        $endDmx = $config['start_dmx'] + ($config['channels'] * 3) - 1;
        echo "   • Decoder {$decoderId}: {$config['channels']} channels (DMX {$config['start_dmx']}-{$endDmx})\n";
    }
    
    // Count total channels in database
    $totalChannels = DB::table('decoder_channels')->count();
    $totalDecoders = DB::table('decoders')->count();
    echo "\n   Total in database: {$totalDecoders} decoders, {$totalChannels} channels\n";
    
    echo "\n🔧 Next steps:\n";
    echo "   1. Edit Arduino code setup() to add the decoder configuration\n";
    echo "   2. Upload Arduino code to ESP32\n";
    echo "   3. Connect your new decoder(s) physically\n";
    echo "   4. Test in Manual Control or Effect Tester\n\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
