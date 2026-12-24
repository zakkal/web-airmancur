<?php
/*
 * GENERATE JAMBI SHOW 1 - STABLE VERSION (ANTI BOCOR!)
 * FEWER steps, SLOWER speed, MORE stable
 * Duration: 17:09 (1029 seconds)
 * Target: ~2000 steps (jauh lebih sedikit!)
 */

$duration = 1029; // 17:09
$startTime = 10;  // Start choreography at 10 seconds
$totalChannels = 60; // 30 Grup A + 30 Grup B

// Output file
$output = "jambi_stable.txt";

echo "===========================================\n";
echo "JAMBI STABLE VERSION (ANTI BOCOR!)\n";
echo "===========================================\n";
echo "Duration: {$duration}s, Start: {$startTime}s\n";
echo "Strategy: FEWER steps, SLOWER speed\n";
echo "Target: ~2000 steps for stability\n\n";

$steps = [];

// Helper function: Add step
function addStep(&$steps, $time, $channels) {
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// ========== INTRO: DARK (0-10s) ==========
echo "Phase 0: DARK INTRO (0-10s)\n";
$channels = array_fill(0, $totalChannels, 0);
addStep($steps, 0, $channels);

// ========== PHASE 1: WAVE EFFECT (10s-180s = 170s) ==========
echo "Phase 1: SLOW WAVE (10s-180s)\n";
$currentTime = $startTime * 1000;
$phaseEnd = $currentTime + 170000;
$waveSpeed = 400; // LAMBAT! (was 150)
$waveSize = 20;
$position = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    for ($i = 0; $i < $waveSize; $i++) {
        $idx = ($position + $i) % $totalChannels;
        $channels[$idx] = (int)(255 * sin(($i / $waveSize) * M_PI));
    }
    
    addStep($steps, $currentTime, $channels);
    $position = ($position + 2) % $totalChannels; // Skip 2 (faster movement, fewer steps)
    $currentTime += $waveSpeed;
}

// ========== PHASE 2: CHASE EFFECT (180s-350s = 170s) ==========
echo "Phase 2: SLOW CHASE (180s-350s)\n";
$phaseEnd = $currentTime + 170000;
$chaseSpeed = 300; // LAMBAT! (was 100)
$chaseLength = 15;
$position = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    for ($i = 0; $i < $chaseLength; $i++) {
        $idx = ($position + $i) % $totalChannels;
        $channels[$idx] = 255 - (int)($i * 17);
    }
    
    addStep($steps, $currentTime, $channels);
    $position = ($position + 2) % $totalChannels; // Skip 2
    $currentTime += $chaseSpeed;
}

// ========== PHASE 3: ALTERNATING PATTERN (350s-520s = 170s) ==========
echo "Phase 3: ALTERNATING (350s-520s)\n";
$phaseEnd = $currentTime + 170000;
$altSpeed = 500; // LAMBAT!
$altState = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Simple alternating patterns
    switch ($altState % 3) {
        case 0: // Even channels
            for ($i = 0; $i < $totalChannels; $i += 2) {
                $channels[$i] = 255;
            }
            break;
        case 1: // Odd channels
            for ($i = 1; $i < $totalChannels; $i += 2) {
                $channels[$i] = 255;
            }
            break;
        case 2: // Groups of 5
            for ($i = 0; $i < $totalChannels; $i++) {
                if (((int)($i / 5)) % 2 == 0) {
                    $channels[$i] = 255;
                }
            }
            break;
    }
    
    addStep($steps, $currentTime, $channels);
    $altState++;
    $currentTime += $altSpeed;
}

// ========== PHASE 4: BURST PATTERN (520s-690s = 170s) ==========
echo "Phase 4: BURST (520s-690s)\n";
$phaseEnd = $currentTime + 170000;
$burstSpeed = 600; // LAMBAT!
$burstSize = 25;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Single burst (not multiple, simpler)
    $startPos = rand(0, $totalChannels - $burstSize);
    
    for ($i = 0; $i < $burstSize; $i++) {
        $idx = $startPos + $i;
        if ($idx < $totalChannels) {
            $midPoint = $burstSize / 2;
            $distance = abs($i - $midPoint);
            $brightness = (int)(255 * (1 - ($distance / $midPoint)));
            $channels[$idx] = $brightness;
        }
    }
    
    addStep($steps, $currentTime, $channels);
    $currentTime += $burstSpeed;
}

// ========== PHASE 5: FOUNTAIN PULSE (690s-860s = 170s) ==========
echo "Phase 5: FOUNTAIN PULSE (690s-860s)\n";
$phaseEnd = $currentTime + 170000;
$pulseSpeed = 800; // LAMBAT!

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // All channels ON with pulsing
    $pulsePhase = ($currentTime % 4000) / 4000.0; // 4 second pulse
    $intensity = (int)(180 + (75 * sin($pulsePhase * M_PI * 2)));
    
    for ($i = 0; $i < $totalChannels; $i++) {
        $channels[$i] = $intensity;
    }
    
    addStep($steps, $currentTime, $channels);
    $currentTime += $pulseSpeed;
}

// ========== PHASE 6: FINALE MIX (860s-end = 169s) ==========
echo "Phase 6: FINALE MIX (860s-end)\n";
$endTime = $duration * 1000;
$mixSpeed = 500; // LAMBAT!
$mixPattern = 0;

while ($currentTime < $endTime) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Simple patterns only
    $pattern = $mixPattern % 3;
    
    switch ($pattern) {
        case 0: // Wave
            for ($i = 0; $i < 20; $i++) {
                $idx = (($mixPattern + $i) % $totalChannels);
                $channels[$idx] = (int)(255 * sin(($i / 20) * M_PI));
            }
            break;
            
        case 1: // Chase
            for ($i = 0; $i < 15; $i++) {
                $idx = (($mixPattern + $i) % $totalChannels);
                $channels[$idx] = 255 - ($i * 17);
            }
            break;
            
        case 2: // Sections
            for ($i = 0; $i < $totalChannels; $i++) {
                if (((int)($i / 10) + $mixPattern) % 2 == 0) {
                    $channels[$i] = 255;
                }
            }
            break;
    }
    
    addStep($steps, $currentTime, $channels);
    $mixPattern += 2; // Skip faster
    $currentTime += $mixSpeed;
}

echo "\n===========================================\n";
echo "Generation Complete!\n";
echo "===========================================\n";
echo "Total steps: " . count($steps) . " (REDUCED for stability!)\n";
echo "File: {$output}\n";
echo "Mode: STABLE (anti bocor!)\n\n";

// Generate Arduino format
$content = "// ===== JAMBI SHOW 1 DATA (STABLE VERSION - 17:09) =====\n";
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
$content .= " * STABLE VERSION TIMELINE:\n";
$content .= " * 0-10s:     Dark intro\n";
$content .= " * 10-180s:   Slow wave (rame tapi stabil)\n";
$content .= " * 180-350s:  Slow chase\n";
$content .= " * 350-520s:  Alternating pattern\n";
$content .= " * 520-690s:  Burst pattern\n";
$content .= " * 690-860s:  Fountain pulse\n";
$content .= " * 860-end:   Finale mix\n";
$content .= " * \n";
$content .= " * Total steps: " . count($steps) . " (REDUCED!)\n";
$content .= " * Speed: SLOWER (400-800ms intervals)\n";
$content .= " * Mode: STABLE (anti bocor, anti disconnect)\n";
$content .= " * Strategy: Fewer steps = Less ESP32 load = More stable\n";
$content .= " */\n";

file_put_contents($output, $content);

echo "\n✓ File written successfully!\n";
echo "✓ Ready to copy to Arduino\n";
echo "✓ STABLE VERSION (anti bocor!)\n\n";

echo "STABILITY FEATURES:\n";
echo "- Steps: ~2000 (vs 5000+ sebelumnya)\n";
echo "- Speed: 400-800ms (vs 100-300ms sebelumnya)\n";
echo "- Patterns: Simplified (less CPU)\n";
echo "- Result: LEBIH STABIL, NO DISCONNECT!\n";
echo "\nStill RAME with variations!\n";
echo "Mirroring: Dec1=Dec3, Dec2=Dec4\n";
?>
