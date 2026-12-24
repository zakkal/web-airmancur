<?php
/*
 * GENERATE CHOREOGRAPHY DATA - 11 DECODER × 24 CHANNEL
 * Pattern: Build Up → Hold 8s → Build Down → Hold Off 8s → Random Sparkle
 * Song: TANAH AIRKU (3:11 / 191 seconds)
 */

// Config
$totalChannels = 330; // 11 decoder × 30 channels
$channelsPerDecoder = 30;
$showDuration = 191; // Show 1: 3:11 = 191 seconds
$buildSpeed = 200; // 200ms per channel (cepat!)
$holdDuration = 8000; // 8 seconds hold
$randomInterval = 1500; // 1.5 seconds per random change
$maxActiveRandom = 70; // 70 channels aktif saat random

$steps = [];
$currentTime = 0;

// ===== PHASE 1: BUILD UP (Ch 1 → 264) =====
echo "// PHASE 1: BUILD UP (0s - " . ($totalChannels * $buildSpeed / 1000) . "s)\n";
echo "// Channel nyala satu-satu, tetap ON (ga turun)\n\n";

for ($ch = 1; $ch <= $totalChannels; $ch++) {
    // Create channel array for 24 channels (one decoder worth)
    // Map global channel to local decoder channels
    $channels = [];
    for ($i = 1; $i <= $channelsPerDecoder; $i++) {
        // Check if this channel should be ON
        // Channels 1 to $ch are ON
        $globalCh = $i; // Simplify: use first 24 channels pattern
        if ($globalCh <= min($ch, $channelsPerDecoder)) {
            $channels[] = 255;
        } else {
            $channels[] = 0;
        }
    }
    
    $steps[] = [
        'time' => $currentTime,
        'channels' => $channels,
        'active' => $ch
    ];
    
    $currentTime += $buildSpeed;
}

$buildUpEndTime = $currentTime;

// ===== PHASE 2: HOLD ALL ON (8 seconds) =====
echo "// PHASE 2: HOLD ALL ON (" . ($buildUpEndTime/1000) . "s - " . (($buildUpEndTime + $holdDuration)/1000) . "s)\n\n";

$holdSteps = $holdDuration / 500; // Every 500ms
for ($i = 0; $i < $holdSteps; $i++) {
    $channels = array_fill(0, $channelsPerDecoder, 255); // All ON
    $steps[] = [
        'time' => $currentTime,
        'channels' => $channels,
        'active' => $totalChannels
    ];
    $currentTime += 500;
}

$holdEndTime = $currentTime;

// ===== PHASE 3: BUILD DOWN (Ch 264 → 1) =====
echo "// PHASE 3: BUILD DOWN (" . ($holdEndTime/1000) . "s - " . (($holdEndTime + $totalChannels * $buildSpeed)/1000) . "s)\n\n";

for ($ch = $totalChannels; $ch >= 1; $ch--) {
    $channels = [];
    for ($i = 1; $i <= $channelsPerDecoder; $i++) {
        $globalCh = $i;
        if ($globalCh <= min($ch, $channelsPerDecoder)) {
            $channels[] = 255;
        } else {
            $channels[] = 0;
        }
    }
    
    $steps[] = [
        'time' => $currentTime,
        'channels' => $channels,
        'active' => $ch
    ];
    
    $currentTime += $buildSpeed;
}

$buildDownEndTime = $currentTime;

// ===== PHASE 4: HOLD ALL OFF (8 seconds) =====
echo "// PHASE 4: HOLD ALL OFF (" . ($buildDownEndTime/1000) . "s - " . (($buildDownEndTime + $holdDuration)/1000) . "s)\n\n";

for ($i = 0; $i < $holdSteps; $i++) {
    $channels = array_fill(0, $channelsPerDecoder, 0); // All OFF
    $steps[] = [
        'time' => $currentTime,
        'channels' => $channels,
        'active' => 0
    ];
    $currentTime += 500;
}

$randomStartTime = $currentTime;

// ===== PHASE 5: RANDOM SPARKLE (sisa waktu) =====
echo "// PHASE 5: RANDOM SPARKLE (" . ($randomStartTime/1000) . "s - {$showDuration}s)\n";
echo "// Random channels, banyak aktif ($maxActiveRandom channels)\n\n";

$activeChannels = [];

while ($currentTime < $showDuration * 1000) {
    // Add/swap random channels
    if (count($activeChannels) < $maxActiveRandom) {
        // Add new random
        $newCh = rand(1, $channelsPerDecoder);
        $activeChannels[$newCh] = true;
    } else {
        // Swap random
        $keys = array_keys($activeChannels);
        $removeKey = $keys[array_rand($keys)];
        unset($activeChannels[$removeKey]);
        
        $newCh = rand(1, $channelsPerDecoder);
        $activeChannels[$newCh] = true;
    }
    
    // Generate channel array
    $channels = [];
    for ($i = 1; $i <= $channelsPerDecoder; $i++) {
        $channels[] = isset($activeChannels[$i]) ? 255 : 0;
    }
    
    $steps[] = [
        'time' => $currentTime,
        'channels' => $channels,
        'active' => count($activeChannels)
    ];
    
    $currentTime += $randomInterval;
}

// ===== OUTPUT C++ ARRAY =====
echo "\n// ===== GENERATED DATA =====\n";
echo "// Total steps: " . count($steps) . "\n";
echo "// Duration: {$showDuration}s\n\n";

echo "const int show1StepCount = " . count($steps) . ";\n\n";
echo "const ShowStep show1Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = '{' . implode(',', $step['channels']) . '}';
    $comment = "// t=" . round($step['time']/1000, 1) . "s, active=" . $step['active'];
    
    echo "  {{$step['time']}, {$channelStr}}";
    
    if ($index < count($steps) - 1) {
        echo ", $comment\n";
    } else {
        echo "  $comment\n";
    }
}

echo "};\n";
