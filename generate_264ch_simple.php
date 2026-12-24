<?php

/**
 * ========================================
 * 264 CHANNELS - SIMPLE PATTERN
 * ========================================
 * Pattern:
 * 1. Build Up (0-5s): Decoder 1→11 satu-satu
 * 2. Hold All ON (5-9s): Semua 264 channel ON
 * 3. Random Sparkle (9s-191s): Random terus sampe selesai
 * 
 * Show Duration: 191s (TANAH AIRKU)
 * Output: show1_data_264ch.h
 */

echo "========================================\n";
echo "264 CHANNELS - SIMPLE PATTERN GENERATOR\n";
echo "========================================\n\n";

// Configuration
$totalChannels = 264;  // 11 decoders × 24 channels
$showDuration = 191; // seconds
$buildUpDuration = 60; // 60 seconds (1 MENIT - SUPER LAMBAT!)
$holdOnDuration = 10;  // 10 seconds (60-70s)
$randomStartTime = 70; // Start random at 70s

echo "📊 Pattern:\n";
echo "  Phase 1 (Build Up):    0s - 60s (SUPER LAMBAT - 1 MENIT!)\n";
echo "  Phase 2 (Hold ON):     60s - 70s\n";
echo "  Phase 3 (Random):      70s - 191s\n\n";

$steps = [];
$currentTime = 0;

// ===== PHASE 1: BUILD UP (0-5s, decoder by decoder) =====
echo "🔨 Phase 1: Build Up (decoder by decoder)...\n";
$channelStates = array_fill(0, $totalChannels, 0);

// 11 decoders, 5 seconds = ~455ms per decoder
$timePerDecoder = ($buildUpDuration * 1000) / 11; // milliseconds

for ($decoder = 0; $decoder < 11; $decoder++) {
    $startCh = $decoder * 24;
    $endCh = $startCh + 24;
    
    // Turn ON all 24 channels of this decoder
    for ($ch = $startCh; $ch < $endCh; $ch++) {
        $channelStates[$ch] = 255;
    }
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channelStates,
        'active' => ($decoder + 1) * 24,
    ];
    
    $currentTime += $timePerDecoder;
}

// ===== PHASE 2: HOLD ALL ON (5s-9s) =====
echo "⏸️  Phase 2: Hold All ON (4 seconds)...\n";
$holdOnEnd = ($buildUpDuration + $holdOnDuration) * 1000;

while ($currentTime < $holdOnEnd) {
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channelStates,
        'active' => $totalChannels,
    ];
    $currentTime += 200; // Every 200ms
}

// ===== PHASE 3: RANDOM SPARKLE (9s-191s) =====
echo "✨ Phase 3: Random Sparkle (until end)...\n";
$randomInterval = 5000; // 5 seconds (LAMBAT BANGET, aman buat relay!)
$randomActiveChannels = 80; // 80 channels active
$randomEnd = $showDuration * 1000;

while ($currentTime < $randomEnd) {
    // Generate random pattern
    $channelStates = array_fill(0, $totalChannels, 0);
    $activeIndices = [];
    
    // Pick random unique channels
    while (count($activeIndices) < $randomActiveChannels) {
        $idx = rand(0, $totalChannels - 1);
        if (!in_array($idx, $activeIndices)) {
            $activeIndices[] = $idx;
            $channelStates[$idx] = 255;
        }
    }
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channelStates,
        'active' => count($activeIndices),
    ];
    $currentTime += $randomInterval;
}

echo "\n✅ Total steps: " . count($steps) . "\n";
echo "✅ Duration: " . ($currentTime / 1000) . "s\n\n";

// ===== GENERATE C++ HEADER FILE =====
echo "📝 Writing header file...\n";

$output = "// 264 CHANNELS - SIMPLE PATTERN\n";
$output .= "// Pattern: Build up SUPER LAMBAT (60s) + Hold (10s) + Random (until end)\n\n";
$output .= "// PHASE 1: BUILD UP (0s - 60s) - Decoder by decoder SUPER LAMBAT (~5.5s per decoder)\n";
$output .= "// PHASE 2: HOLD ALL ON (60s - 70s)\n";
$output .= "// PHASE 3: RANDOM SPARKLE (70s - 191s)\n\n";
$output .= "// Total steps: " . count($steps) . "\n";
$output .= "// Duration: {$showDuration}s\n";
$output .= "// Total channels: {$totalChannels} (11 decoders × 24 channels)\n\n";
$output .= "const int show1StepCount = " . count($steps) . ";\n\n";
$output .= "const ShowStep show1Steps[] PROGMEM = {\n";

foreach ($steps as $idx => $step) {
    $timeSeconds = $step['timestamp'] / 1000;
    $channelsStr = implode(',', $step['channels']);
    $comment = sprintf("t=%.1fs, active=%d", $timeSeconds, $step['active']);
    
    $output .= "  {{$step['timestamp']}, {{$channelsStr}}}, // {$comment}\n";
}

$output .= "};\n";

// Write to file
$filePath = __DIR__ . '/standalone_11DECODER_24CH/show1_data_264ch.h';
file_put_contents($filePath, $output);

echo "✅ File written: {$filePath}\n";
echo "✅ Encoding: UTF-8 (no BOM)\n";
echo "✅ File size: " . filesize($filePath) . " bytes\n\n";

echo "========================================\n";
echo "🎉 DONE!\n";
echo "========================================\n";
echo "Pattern: Build up decoder by decoder (60s SUPER LAMBAT!)\n";
echo "         → Hold all ON (10s)\n";
echo "         → Random sparkle until end (5s interval)\n";
echo "         RELAY DIJAMIN AMAN! 🛡️\n";
echo "========================================\n";
