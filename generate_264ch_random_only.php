<?php

/**
 * ========================================
 * 264 CHANNELS - RANDOM ONLY (SUPER LAMBAT)
 * ========================================
 * Pattern:
 * - LANGSUNG RANDOM dari awal sampai akhir
 * - Interval 10 DETIK (super lambat, relay aman!)
 * - 80 pompa random nyala
 * 
 * Show Duration: 191s (TANAH AIRKU)
 * Output: show1_data_264ch.h
 */

echo "========================================\n";
echo "264 CHANNELS - RANDOM ONLY (SUPER LAMBAT)\n";
echo "========================================\n\n";

// Configuration
$totalChannels = 264;  // 11 decoders × 24 channels
$showDuration = 191; // seconds
$randomInterval = 10000; // 10 DETIK (super lambat!)
$randomActiveChannels = 80; // 80 pompa random nyala

echo "📊 Pattern:\n";
echo "  Random dari awal sampai akhir\n";
echo "  Interval: 10 detik (SUPER LAMBAT)\n";
echo "  Active: 80 pompa random\n\n";

$steps = [];
$currentTime = 0;

// ===== RANDOM SPARKLE DARI AWAL SAMPAI AKHIR =====
echo "✨ Generating random pattern (super lambat)...\n";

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

$output = "// 264 CHANNELS - RANDOM ONLY (SUPER LAMBAT)\n";
$output .= "// Pattern: Random 80 pompa, ganti setiap 10 DETIK\n\n";
$output .= "// NO BUILD UP - Langsung random dari awal\n";
$output .= "// Interval: 10 detik (SUPER AMAN BUAT RELAY!)\n";
$output .= "// Active channels: 80 random\n\n";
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
echo "Pattern: Random 80 pompa (10 detik interval)\n";
echo "         LANGSUNG dari awal, NO BUILD UP!\n";
echo "         SUPER LAMBAT = RELAY SUPER AMAN! 🛡️\n";
echo "========================================\n";
