<?php

/**
 * ========================================
 * MONAS 30CH CHOREOGRAPHY GENERATOR
 * ========================================
 * Pattern:
 * 1. Build Up: Ch 1→30 (200ms, stay ON)
 * 2. Hold All ON (8 seconds)
 * 3. Build Down: Ch 30→1 (200ms)
 * 4. Hold All OFF (8 seconds)
 * 5. Random Sparkle (70 channels, slow)
 * 
 * Show Duration: 191s (TANAH AIRKU)
 * Output: show1_data_30ch.h
 */

echo "========================================\n";
echo "MONAS 30CH CHOREOGRAPHY GENERATOR\n";
echo "========================================\n\n";

// Configuration
$numChannels = 30;  // 30 channels per decoder
$showDuration = 191; // seconds (TANAH AIRKU)
$buildSpeed = 200;   // milliseconds per channel (CEPAT)

// Calculate phase timings
$buildUpTime = $numChannels * $buildSpeed / 1000; // seconds
$holdOnDuration = 8; // seconds
$buildDownTime = $numChannels * $buildSpeed / 1000; // seconds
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

// ===== PHASE 1: BUILD UP =====
echo "🔨 Phase 1: Build Up...\n";
$channelStates = array_fill(0, $numChannels, 0);

for ($ch = 0; $ch < $numChannels; $ch++) {
    $channelStates[$ch] = 255; // Turn ON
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
        'active' => $numChannels,
    ];
    $currentTime += $buildSpeed;
}

// ===== PHASE 3: BUILD DOWN =====
echo "🔽 Phase 3: Build Down...\n";
for ($ch = $numChannels - 1; $ch >= 0; $ch--) {
    $channelStates[$ch] = 0; // Turn OFF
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
    $channelStates = array_fill(0, $numChannels, 0);
    $activeIndices = array_rand(array_fill(0, $numChannels, 1), min($randomActiveChannels, $numChannels));
    if (!is_array($activeIndices)) $activeIndices = [$activeIndices];
    
    foreach ($activeIndices as $idx) {
        $channelStates[$idx] = 255;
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

$output = "// PHASE 1: BUILD UP (0s - {$phase1End}s)\n";
$output .= "// Channel nyala satu-satu, tetap ON (ga turun)\n\n";
$output .= "// PHASE 2: HOLD ALL ON ({$phase1End}s - {$phase2End}s)\n\n";
$output .= "// PHASE 3: BUILD DOWN ({$phase2End}s - {$phase3End}s)\n\n";
$output .= "// PHASE 4: HOLD ALL OFF ({$phase3End}s - {$phase4End}s)\n\n";
$output .= "// PHASE 5: RANDOM SPARKLE ({$phase4End}s - {$phase5End}s)\n";
$output .= "// Random channels, banyak aktif (70 channels)\n\n\n";
$output .= "// ===== GENERATED DATA =====\n";
$output .= "// Total steps: " . count($steps) . "\n";
$output .= "// Duration: {$showDuration}s\n\n";
$output .= "const int show1StepCount = " . count($steps) . ";\n\n";
$output .= "const ShowStep show1Steps[] PROGMEM = {\n";

foreach ($steps as $idx => $step) {
    $timeSeconds = $step['timestamp'] / 1000;
    $channelsStr = implode(',', $step['channels']);
    $comment = sprintf("t=%.1fs, active=%d", $timeSeconds, $step['active']);
    
    $output .= "  {{$step['timestamp']}, {{$channelsStr}}}, // {$comment}\n";
}

$output .= "};\n";

// Write to file with UTF-8 encoding (NO BOM)
$filePath = __DIR__ . '/standalone_11DECODER_30CH/show1_data_30ch.h';
file_put_contents($filePath, $output);

echo "✅ File written: {$filePath}\n";
echo "✅ Encoding: UTF-8 (no BOM)\n";
echo "✅ File size: " . filesize($filePath) . " bytes\n\n";

echo "========================================\n";
echo "🎉 DONE!\n";
echo "========================================\n";
echo "Next steps:\n";
echo "1. Open Arduino IDE\n";
echo "2. Open: standalone_11DECODER_30CH.ino\n";
echo "3. Compile and upload to ESP32\n";
echo "4. Test the choreography!\n";
echo "========================================\n";
