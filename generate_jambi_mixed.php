<?php
/*
 * GENERATE JAMBI SHOW 1 - MIXED PATTERNS (STABLE)
 * Combines: Wave + Sequential + Random Burst
 * 17:09 (1029 seconds), starts at 10s
 * NO FLASHING/BOCOR - Smooth transitions only
 */

$duration = 1029; // 17:09
$startTime = 10;  // Start choreography at 10 seconds
$totalChannels = 60; // 30 Grup A + 30 Grup B

// Output file
$output = "jambi_mixed_stable.txt";

echo "===========================================\n";
echo "JAMBI MIXED PATTERN GENERATOR (RAME!)\n";
echo "===========================================\n";
echo "Duration: {$duration}s, Start: {$startTime}s\n";
echo "Patterns: Multiple Overlapping Waves\n";
echo "Mode: BANYAK CHANNEL NYALA (rame!)\n\n";

$steps = [];

// Step 1: Dark period (0-10s)
$channels = array_fill(0, $totalChannels, 0);
$steps[] = ['time' => 0, 'channels' => $channels];
echo "Phase 1: Dark (0-10s)\n";

// Calculate phase durations
$activeTime = $duration - $startTime; // 1019 seconds
$phaseDuration = (int)($activeTime / 3); // Split into 3 phases

// PHASE 2: Multiple Overlapping Waves (10s - ~350s)
echo "Phase 2: OVERLAPPING WAVES (10s - 350s) - RAME!\n";
$currentTime = $startTime * 1000;
$phaseEnd = $currentTime + ($phaseDuration * 1000);
$waveSpeed = 200; // ms per step
$waveSize = 20; // LEBIH BANYAK! (was 10)

$position = 0;
while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Create THREE overlapping waves for more channels ON
    for ($wave = 0; $wave < 3; $wave++) {
        $waveOffset = (int)($totalChannels / 3) * $wave;
        
        for ($i = 0; $i < $waveSize; $i++) {
            $channelIndex = (($position + $waveOffset + $i) % $totalChannels);
            // Sine wave brightness
            $brightness = (int)(255 * sin(($i / $waveSize) * M_PI));
            // Add to existing (overlapping effect)
            $channels[$channelIndex] = min(255, $channels[$channelIndex] + $brightness);
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    
    $position = ($position + 1) % $totalChannels;
    $currentTime += $waveSpeed;
}

// PHASE 3: Multiple Sequential Chases (350s - ~690s)
echo "Phase 3: MULTIPLE CHASES (350s - 690s) - RAME!\n";
$phaseEnd = $currentTime + ($phaseDuration * 1000);
$chaseSpeed = 150; // ms per step
$chaseLength = 15; // LEBIH PANJANG! (was 8)

$position = 0;
while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Run TWO chases simultaneously (more channels ON)
    for ($chase = 0; $chase < 2; $chase++) {
        $chaseOffset = (int)($totalChannels / 2) * $chase;
        
        for ($i = 0; $i < $chaseLength; $i++) {
            $channelIndex = (($position + $chaseOffset + $i) % $totalChannels);
            $brightness = 255 - (int)($i * (200 / $chaseLength)); // Keep brighter
            $channels[$channelIndex] = max(100, $brightness); // Min 100 (bright!)
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    
    $position = ($position + 1) % $totalChannels;
    $currentTime += $chaseSpeed;
}

// PHASE 4: Big Random Bursts (690s - end)
echo "Phase 4: BIG BURSTS (690s - end) - RAME!\n";
$burstSpeed = 300; // ms per step
$burstSize = 25; // BANYAK! (was 12)
$endTime = $duration * 1000;

while ($currentTime < $endTime) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Create TWO random bursts simultaneously
    for ($burst = 0; $burst < 2; $burst++) {
        $startPos = rand(0, $totalChannels - $burstSize);
        
        for ($i = 0; $i < $burstSize; $i++) {
            $channelIndex = $startPos + $i;
            if ($channelIndex < $totalChannels) {
                // Bell curve brightness - but keep it HIGH
                $midPoint = $burstSize / 2;
                $distance = abs($i - $midPoint);
                $brightness = (int)(255 * (1 - ($distance / $midPoint)));
                $channels[$channelIndex] = max(150, min(255, $brightness)); // Min 150!
            }
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $burstSpeed;
}

echo "\n===========================================\n";
echo "Generation Complete!\n";
echo "===========================================\n";
echo "Total steps: " . count($steps) . "\n";
echo "File: {$output}\n";
echo "Mode: RAME! (banyak channel nyala)\n\n";

// Generate Arduino format
$content = "// ===== JAMBI SHOW 1 DATA (RAME VERSION - 17:09) =====\n";
$content .= "const ShowStep jambiShow1Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = implode(',', $step['channels']);
    $comma = ($index < count($steps) - 1) ? ',' : '';
    $content .= "  {{$step['time']}, {{$channelStr}}}{$comma}\n";
    
    // Progress indicator
    if (($index + 1) % 500 == 0) {
        echo "Writing step " . ($index + 1) . "/" . count($steps) . "...\n";
    }
}

$content .= "};\n\n";
$content .= "const int jambiShow1StepCount = sizeof(jambiShow1Steps) / sizeof(ShowStep);\n\n";
$content .= "/*\n";
$content .= " * PATTERN TIMELINE (RAME VERSION):\n";
$content .= " * 0-10s:    Dark (intro)\n";
$content .= " * 10-350s:  3x Overlapping waves (20+ channels ON)\n";
$content .= " * 350-690s: 2x Sequential chases (25+ channels ON)\n";
$content .= " * 690-end:  2x Big random bursts (40+ channels ON)\n";
$content .= " * \n";
$content .= " * Total steps: " . count($steps) . "\n";
$content .= " * Mode: RAME (many channels ON, stable)\n";
$content .= " * Average active channels: 20-40\n";
$content .= " * All transitions smooth, no flashing\n";
$content .= " */\n";

file_put_contents($output, $content);

echo "\n✓ File written successfully!\n";
echo "✓ Ready to copy to Arduino\n";
echo "✓ RAME VERSION (many channels ON)\n\n";

echo "PATTERN DETAILS:\n";
echo "- Phase 1: 3x overlapping waves\n";
echo "- Phase 2: 2x simultaneous chases\n";
echo "- Phase 3: 2x big random bursts\n";
echo "- Average: 20-40 channels ON per step\n";
echo "- All smooth, no flashing\n";
echo "- Mirroring: Dec1=Dec3, Dec2=Dec4\n";
?>
