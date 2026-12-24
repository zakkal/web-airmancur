<?php

/**
 * Update Decoder Configuration - 3 Decoders System
 * 
 * Configuration:
 * - Decoder 1: 24 channels (DMX address 1-72)
 * - Decoder 2: 30 channels (DMX address 25-114) 
 * - Decoder 3: 30 channels (DMX address 55-144)
 * 
 * Total: 84 channels
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n╔═══════════════════════════════════════════════════╗\n";
echo "║  Update Decoder Configuration - 3 Decoders       ║\n";
echo "║  Decoder 1: 24ch (DMX 1)                         ║\n";
echo "║  Decoder 2: 30ch (DMX 25)                        ║\n";
echo "║  Decoder 3: 30ch (DMX 55)                        ║\n";
echo "╚═══════════════════════════════════════════════════╝\n\n";

try {
    DB::beginTransaction();
    
    // ===== STEP 1: Clear existing data =====
    echo "🗑️  Clearing existing decoder data...\n";
    DB::table('decoder_channels')->delete();
    DB::table('decoders')->delete();
    
    // ===== STEP 2: Create Decoder 1 (24 channels) =====
    echo "➕ Creating Decoder 1 (24 channels)...\n";
    DB::table('decoders')->insert([
        'id' => 1,
        'name' => 'Decoder 1',
        'description' => 'Main decoder - 24 channels',
        'dmx_start_address' => 1,
        'channel_count' => 24,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    // Create 24 channels for Decoder 1
    for ($ch = 1; $ch <= 24; $ch++) {
        $dmxStart = 1 + (($ch - 1) * 3);
        DB::table('decoder_channels')->insert([
            'decoder_id' => 1,
            'channel_number' => $ch,
            'name' => "D1-CH{$ch}",
            'dmx_address' => $dmxStart,
            'type' => 'rgb', // or 'pump' if needed
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    echo "   ✓ Decoder 1: 24 channels created (DMX 1-72)\n";
    
    // ===== STEP 3: Create Decoder 2 (30 channels) =====
    echo "➕ Creating Decoder 2 (30 channels)...\n";
    DB::table('decoders')->insert([
        'id' => 2,
        'name' => 'Decoder 2',
        'description' => 'Secondary decoder - 30 channels',
        'dmx_start_address' => 25, // After Decoder 1 (24 RGB channels = 72 DMX, but starts at 25)
        'channel_count' => 30,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    // Create 30 channels for Decoder 2
    for ($ch = 1; $ch <= 30; $ch++) {
        $dmxStart = 25 + (($ch - 1) * 3);
        DB::table('decoder_channels')->insert([
            'decoder_id' => 2,
            'channel_number' => $ch,
            'name' => "D2-CH{$ch}",
            'dmx_address' => $dmxStart,
            'type' => 'rgb',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    echo "   ✓ Decoder 2: 30 channels created (DMX 25-114)\n";
    
    // ===== STEP 4: Create Decoder 3 (30 channels) =====
    echo "➕ Creating Decoder 3 (30 channels)...\n";
    DB::table('decoders')->insert([
        'id' => 3,
        'name' => 'Decoder 3',
        'description' => 'Third decoder - 30 channels',
        'dmx_start_address' => 55, // After Decoder 2
        'channel_count' => 30,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    // Create 30 channels for Decoder 3
    for ($ch = 1; $ch <= 30; $ch++) {
        $dmxStart = 55 + (($ch - 1) * 3);
        DB::table('decoder_channels')->insert([
            'decoder_id' => 3,
            'channel_number' => $ch,
            'name' => "D3-CH{$ch}",
            'dmx_address' => $dmxStart,
            'type' => 'rgb',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    echo "   ✓ Decoder 3: 30 channels created (DMX 55-144)\n";
    
    DB::commit();
    
    echo "\n✅ SUCCESS! Database updated with 3 decoders (84 total channels)\n";
    echo "\n📊 Summary:\n";
    echo "   • Decoder 1: 24 channels (DMX 1-72)\n";
    echo "   • Decoder 2: 30 channels (DMX 25-114)\n";
    echo "   • Decoder 3: 30 channels (DMX 55-144)\n";
    echo "   • Total: 84 channels\n\n";
    
    echo "🔧 Next steps:\n";
    echo "   1. Upload the Arduino code to ESP32\n";
    echo "   2. Connect your 3 decoders physically\n";
    echo "   3. Test in Manual Control or Effect Tester\n";
    echo "   4. Select Decoder 3 in the dropdown!\n\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
