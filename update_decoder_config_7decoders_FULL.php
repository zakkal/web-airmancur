<?php

/**
 * Update Decoder Configuration - 7 DECODERS FULL SYSTEM
 * 
 * Configuration:
 * - Decoder 1: 24 channels (DMX 1-72)
 * - Decoder 2: 30 channels (DMX 25-114) 
 * - Decoder 3: 30 channels (DMX 55-144)
 * - Decoder 4: 30 channels (DMX 145-234)
 * - Decoder 5: 30 channels (DMX 235-324)
 * - Decoder 6: 30 channels (DMX 325-414)
 * - Decoder 7: 30 channels (DMX 415-504)
 * 
 * Total: 204 channels (24+30+30+30+30+30+30)
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n╔═══════════════════════════════════════════════════╗\n";
echo "║  Update Decoder Configuration - 7 DECODERS       ║\n";
echo "║  FULL SYSTEM - 204 CHANNELS TOTAL                ║\n";
echo "╚═══════════════════════════════════════════════════╝\n\n";

// Decoder configuration
$decoders = [
    1 => ['channels' => 24, 'dmx_start' => 1],
    2 => ['channels' => 30, 'dmx_start' => 25],
    3 => ['channels' => 30, 'dmx_start' => 55],
    4 => ['channels' => 30, 'dmx_start' => 145],
    5 => ['channels' => 30, 'dmx_start' => 235],
    6 => ['channels' => 30, 'dmx_start' => 325],
    7 => ['channels' => 30, 'dmx_start' => 415],
];

try {
    DB::beginTransaction();
    
    // ===== STEP 1: Clear existing data =====
    echo "🗑️  Clearing existing decoder data...\n";
    DB::table('decoder_channels')->delete();
    DB::table('decoders')->delete();
    echo "   ✓ Cleared\n\n";
    
    // ===== STEP 2: Create all 7 decoders =====
    $totalChannels = 0;
    
    foreach ($decoders as $decoderId => $config) {
        echo "➕ Creating Decoder {$decoderId} ({$config['channels']} channels)...\n";
        
        // Create decoder
        DB::table('decoders')->insert([
            'id' => $decoderId,
            'name' => "Decoder {$decoderId}",
            'description' => "Decoder {$decoderId} - {$config['channels']} channels",
            'dmx_start_address' => $config['dmx_start'],
            'channel_count' => $config['channels'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Create channels for this decoder
        for ($ch = 1; $ch <= $config['channels']; $ch++) {
            $dmxStart = $config['dmx_start'] + (($ch - 1) * 3);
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
        
        $dmxEnd = $config['dmx_start'] + ($config['channels'] * 3) - 1;
        echo "   ✓ Decoder {$decoderId}: {$config['channels']} channels created (DMX {$config['dmx_start']}-{$dmxEnd})\n";
        
        $totalChannels += $config['channels'];
    }
    
    DB::commit();
    
    echo "\n✅ SUCCESS! Database updated with 7 decoders ({$totalChannels} total channels)\n";
    echo "\n📊 Summary:\n";
    echo "╔════════════╦══════════╦═══════════╦═════════╗\n";
    echo "║ Decoder    ║ Channels ║ DMX Start ║ DMX End ║\n";
    echo "╠════════════╬══════════╬═══════════╬═════════╣\n";
    
    foreach ($decoders as $decoderId => $config) {
        $dmxEnd = $config['dmx_start'] + ($config['channels'] * 3) - 1;
        printf("║ Decoder %-2d ║    %-2d    ║    %-3d    ║   %-3d   ║\n", 
               $decoderId, $config['channels'], $config['dmx_start'], $dmxEnd);
    }
    
    echo "╚════════════╩══════════╩═══════════╩═════════╝\n";
    echo "║ TOTAL      ║   {$totalChannels}   ║           ║         ║\n";
    echo "╚════════════╩══════════╩═══════════╩═════════╝\n\n";
    
    echo "🔧 Next steps:\n";
    echo "   1. ✅ Arduino code already configured for 7 decoders\n";
    echo "   2. Upload the Arduino code to ESP32\n";
    echo "   3. Connect your decoders physically (daisy chain)\n";
    echo "   4. Test in Manual Control or Effect Tester\n";
    echo "   5. You can now use Decoder 1-7 from dropdown!\n\n";
    
    echo "🎉 FULL SYSTEM READY: 7 Decoders, 204 Channels, 504 DMX addresses!\n\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
