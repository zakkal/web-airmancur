<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== UPDATING DECODER CONFIGURATION ===\n\n";
echo "New Setup:\n";
echo "- Decoder 1: 24 channels (DMX address 1)\n";
echo "- Decoder 2: 30 channels (DMX address 25)\n\n";

// Update Decoder 1: 24 channels, DMX address 1
$decoder1 = App\Models\Decoder::find(1);
if ($decoder1) {
    $decoder1->name = "Decoder 1 (24ch)";
    $decoder1->dmx_start_address = 1;
    $decoder1->save();
    echo "✓ Decoder 1: DMX address = 1\n";
    
    // Count channels
    $ch1Count = App\Models\DecoderChannel::where('decoder_id', 1)->count();
    echo "  - Current channels: {$ch1Count}\n";
    
    if ($ch1Count == 30) {
        echo "  - Removing 6 extra channels (keeping 1-24)...\n";
        App\Models\DecoderChannel::where('decoder_id', 1)
            ->where('channel_number', '>', 24)
            ->delete();
        echo "  ✓ Removed 6 channels\n";
    } elseif ($ch1Count < 24) {
        echo "  - Adding missing channels...\n";
        for ($i = $ch1Count + 1; $i <= 24; $i++) {
            App\Models\DecoderChannel::create([
                'decoder_id' => 1,
                'channel_number' => $i,
                'name' => "Channel {$i}",
                'channel_type' => 'rgb',
            ]);
        }
        echo "  ✓ Added " . (24 - $ch1Count) . " channels\n";
    }
}

// Update Decoder 2: 30 channels, DMX address 25
$decoder2 = App\Models\Decoder::find(2);
if ($decoder2) {
    $decoder2->name = "Decoder 2 (30ch)";
    $decoder2->dmx_start_address = 25; // After Decoder 1's 24 channels
    $decoder2->save();
    echo "\n✓ Decoder 2: DMX address = 25\n";
    
    // Count channels
    $ch2Count = App\Models\DecoderChannel::where('decoder_id', 2)->count();
    echo "  - Current channels: {$ch2Count}\n";
    
    if ($ch2Count < 30) {
        echo "  - Adding missing channels...\n";
        for ($i = $ch2Count + 1; $i <= 30; $i++) {
            App\Models\DecoderChannel::create([
                'decoder_id' => 2,
                'channel_number' => $i,
                'name' => "Channel {$i}",
                'channel_type' => 'rgb',
            ]);
        }
        echo "  ✓ Added " . (30 - $ch2Count) . " channels\n";
    } elseif ($ch2Count > 30) {
        echo "  - Removing extra channels...\n";
        App\Models\DecoderChannel::where('decoder_id', 2)
            ->where('channel_number', '>', 30)
            ->delete();
        echo "  ✓ Removed " . ($ch2Count - 30) . " channels\n";
    }
}

echo "\n=== RESULT ===\n";
$decoders = App\Models\Decoder::all();
foreach ($decoders as $d) {
    $channels = App\Models\DecoderChannel::where('decoder_id', $d->id)->count();
    echo "Decoder {$d->id}: {$d->name} - DMX {$d->dmx_start_address} ({$channels} channels)\n";
}

echo "\n=== DMX MAPPING ===\n";
echo "Decoder 1 (24ch): DMX 1-72 (24 × 3 for RGB)\n";
echo "Decoder 2 (30ch): DMX 25-114 (30 × 3 for RGB)\n";
echo "\nNote: DMX addresses overlap in RGB mode!\n";
echo "For proper operation, set both decoders to 1-CH mode.\n";

echo "\nDone!\n";
