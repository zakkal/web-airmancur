<?php

/**
 * ========================================
 * 264 CHANNELS INDIVIDUAL BUILD UP/DOWN
 * ========================================
 * Pattern:
 * Ch 1 → Ch 2 → Ch 3 → ... → Ch 264 (satu-satu berurutan)
 * NOT broadcast (each channel individual)
 * 
 * 11 Decoders × 24 Channels = 264 Total
 * Show Duration: 191s (TANAH AIRKU)
 * Output: show1_data_264ch.h
 */

echo "========================================\n";
echo "264 CHANNELS INDIVIDUAL GENERATOR\n";
echo "========================================\n\n";

// Configuration
$totalChannels = 264;  // 11 decoders × 24 channels
$showDuration = 191; // seconds
$buildSpeed = 200;   // milliseconds per channel

// Calculate phase timings
$buildUpTime = $totalChannels * $buildSpeed / 1000; // seconds
$holdOnDuration = 8; // seconds
$buildDownTime = $totalChannels * $buildSpeed / 1000; // seconds
$holdOffDuration = 8; // seconds

$phase1End = $buildUpTime;
$phase2End = $phase1End + $holdOnDuration;
$phase3End = $phase2End + $buildDownTime;
$phase4End = $phase3End + $holdOffDuration;
$phase5End = $showDuration;

echo "📊 Timing:\n";
echo "  Phase 1 (Build Up):    0s - {$phase1End}s\n";
echo "  Phase 2 (Hold ON):     {$phase1End}s - {$phase2End}s\n";
echo "  Phase 3 (Build Down):  {$phase2End}s - {$phase3End}s\n";
echo "  Phase 4 (Hold OFF):    {$phase3End}s - {$phase4End}s\n";
echo "  Phase 5 (Random):      {$phase4End}s - {$phase5End}s\n\n";

$steps = [];
$currentTime = 0;

// ===== PHASE 1: BUILD UP (Channel 1→264 satu-satu) =====
echo "🔨 Phase 1: Build Up (1→264)...\n";
$channelStates = array_fill(0, $totalChannels, 0);

for ($ch = 0; $ch < $totalChannels; $ch++) {
    $channelStates[$ch] = 255; // Turn ON this channel
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channelStates,
        'active' => $ch + 1,
    ];
    $currentTime += $buildSpeed;
}

// ===== PHASE 2: HOLD ALL ON =====
echo "⏸️  Phase 2: Hold All ON...\n";
$holdOnSteps = floor($holdOnDuration * 1000 / $buildSpeed);
for ($i = 0; $i < $holdOnSteps; $i++) {
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channelStates,
        'active' => $totalChannels,
    ];
    $currentTime += $buildSpeed;
}

// ===== PHASE 3: BUILD DOWN (Channel 264→1 satu-satu) =====
echo "🔽 Phase 3: Build Down (264→1)...\n";
for ($ch = $totalChannels - 1; $ch >= 0; $ch--) {
    $channelStates[$ch] = 0; // Turn OFF this channel
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channelStates,
        'active' => $ch,
    ];
    $currentTime += $buildSpeed;
}

// ===== PHASE 4: HOLD ALL OFF =====
echo "⏸️  Phase 4: Hold All OFF...\n";
$holdOffSteps = floor($holdOffDuration * 1000 / $buildSpeed);
for ($i = 0; $i < $holdOffSteps; $i++) {
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channelStates,
        'active' => 0,
    ];
    $currentTime += $buildSpeed;
}

// ===== PHASE 5: RANDOM SPARKLE =====
echo "✨ Phase 5: Random Sparkle...\n";
$randomInterval = 1500; // 1.5 seconds
$randomActiveChannels = 70; // 70 channels active
$randomSteps = floor(($phase5End * 1000 - $currentTime) / $randomInterval);

for ($i = 0; $i < $randomSteps; $i++) {
    // Generate random pattern (70 channels ON)
    $channelStates = array_fill(0, $totalChannels, 0);
    $activeIndices = [];
    
    // Pick 70 random unique channels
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

$output = "// 264 CHANNELS INDIVIDUAL BUILD UP/DOWN\n";
$output .= "// Pattern: Ch 1→264 satu-satu (200ms per channel)\n\n";
$output .= "// PHASE 1: BUILD UP (0s - {$phase1End}s)\n";
$output .= "// PHASE 2: HOLD ALL ON ({$phase1End}s - {$phase2End}s)\n";
$output .= "// PHASE 3: BUILD DOWN ({$phase2End}s - {$phase3End}s)\n";
$output .= "// PHASE 4: HOLD ALL OFF ({$phase3End}s - {$phase4End}s)\n";
$output .= "// PHASE 5: RANDOM SPARKLE ({$phase4End}s - {$phase5End}s)\n\n";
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
echo "Pattern: Ch 1→2→3...→264 (satu-satu berurutan)\n";
echo "NOT broadcast - each channel individual!\n";
echo "Decoder 1 Ch 1-24 → Decoder 2 Ch 25-48 → ... → Decoder 11 Ch 241-264\n";
echo "========================================\n";
