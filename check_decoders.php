<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== DECODERS ===\n";
$decoders = App\Models\Decoder::all();
foreach ($decoders as $d) {
    echo "Decoder {$d->id}: {$d->name} (DMX Address: {$d->dmx_start_address})\n";
    
    $channels = App\Models\DecoderChannel::where('decoder_id', $d->id)->count();
    echo "  - Channels: {$channels}\n";
}

echo "\n=== SAMPLE CHANNELS (Decoder 1) ===\n";
$channels = App\Models\DecoderChannel::where('decoder_id', 1)->take(5)->get();
foreach ($channels as $c) {
    echo "  Ch {$c->channel_number}: {$c->name} (Type: {$c->channel_type})\n";
}
