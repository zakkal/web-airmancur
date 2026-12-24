<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== FIXING DECODER ADDRESSES ===\n\n";

// Update Decoder 1: 30 channels, DMX address 1
$decoder1 = App\Models\Decoder::find(1);
if ($decoder1) {
    $decoder1->name = "Decoder 1 (30ch)";
    $decoder1->dmx_start_address = 1;
    $decoder1->save();
    echo "✓ Decoder 1: DMX address = 1 (channels 1-30)\n";
}

// Update Decoder 2: 24 channels, DMX address 31
$decoder2 = App\Models\Decoder::find(2);
if ($decoder2) {
    $decoder2->name = "Decoder 2 (24ch)";
    $decoder2->dmx_start_address = 31;
    $decoder2->save();
    echo "✓ Decoder 2: DMX address = 31 (channels 31-54)\n";
}

// Optional: Delete extra decoders (3, 4, 5) if not used
$deleteExtra = true; // Set to false to keep them

if ($deleteExtra) {
    App\Models\Decoder::whereIn('id', [3, 4, 5])->delete();
    echo "✓ Deleted unused decoders (3, 4, 5)\n";
}

echo "\n=== RESULT ===\n";
$decoders = App\Models\Decoder::all();
foreach ($decoders as $d) {
    $channels = App\Models\DecoderChannel::where('decoder_id', $d->id)->count();
    echo "Decoder {$d->id}: {$d->name} - DMX {$d->dmx_start_address} ({$channels} channels)\n";
}

echo "\nDone!\n";
