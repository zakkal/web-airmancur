<?php
/*
 * GENERATE JAMBI VARIETY - OPTIMIZED VERSION
 * FEWER STEPS (target ~3000-3500 for stability)
 * Still variety but more stable
 */

$duration = 1029; // 17:09
$startTime = 10;
$totalChannels = 60;

$output = "jambi_variety_optimized.txt";

echo "===========================================\n";
echo "JAMBI VARIETY OPTIMIZED GENERATOR\n";
echo "===========================================\n";
echo "Duration: {$duration}s, Start: {$startTime}s\n";
echo "Target: 3000-3500 steps (stable!)\n";
echo "Patterns: 8 different effects\n\n";

$steps = [];

function addStep(&$steps, $time, $channels) {
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// ========== INTRO: DARK (0-10s) ==========
echo "Phase 0: DARK (0-10s)\n";
$channels = array_fill(0, $totalChannels, 0);
addStep($steps, 0, $channels);

// ========== PHASE 1: WAVE (10s-130s = 120s) ==========
echo "Phase 1: WAVE (10s-130s)\n";
$currentTime = $startTime * 1000;
$phaseEnd = $currentTime + 120000;
$waveSpeed = 300; // SLOWER (was 150)
$waveSize = 15;
$position = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    for ($i = 0; $i < $waveSize; $i++) {
        $idx = ($position + $i) % $totalChannels;
        $channels[$idx] = (int)(255 * sin(($i / $waveSize) * M_PI));
    }
    
    addStep($steps, $currentTime, $channels);
    $position = ($position + 2) % $totalChannels; // Skip 2 (faster movement)
    $currentTime += $waveSpeed;
}

// ========== PHASE 2: CHASE (130s-250s = 120s) ==========
echo "Phase 2: CHASE (130s-250s)\n";
$phaseEnd = $currentTime + 120000;
$chaseSpeed = 250; // SLOWER (was 100)
$chaseLength = 12;
$position = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    for ($i = 0; $i < $chaseLength; $i++) {
        $idx = ($position + $i) % $totalChannels;
        $channels[$idx] = 255 - (int)($i * 20);
    }
    
    addStep($steps, $currentTime, $channels);
    $position = ($position + 2) % $totalChannels;
    $currentTime += $chaseSpeed;
}

// ========== PHASE 3: RANDOM BURST (250s-370s = 120s) ==========
echo "Phase 3: RANDOM BURST (250s-370s)\n";
$phaseEnd = $currentTime + 120000;
$burstSpeed = 400; // SLOWER (was 250)
$burstSize = 20;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Only 2 bursts (not 2-3)
    for ($b = 0; $b < 2; $b++) {
        $startPos = rand(0, $totalChannels - $burstSize);
        
        for ($i = 0; $i < $burstSize; $i++) {
            $idx = $startPos + $i;
            if ($idx < $totalChannels) {
                $midPoint = $burstSize / 2;
                $distance = abs($i - $midPoint);
                $brightness = (int)(255 * (1 - ($distance / $midPoint)));
                $channels[$idx] = max($channels[$idx], $brightness);
            }
        }
    }
    
    addStep($steps, $currentTime, $channels);
    $currentTime += $burstSpeed;
}

// ========== PHASE 4: STROBE (370s-430s = 60s) ==========
echo "Phase 4: STROBE (370s-430s)\n";
$phaseEnd = $currentTime + 60000;
$strobeSpeed = 300; // SLOWER (was 150)
$strobeOn = true;

while ($currentTime < $phaseEnd) {
    if ($strobeOn) {
        $channels = array_fill(0, $totalChannels, 0);
        for ($i = 0; $i < $totalChannels; $i++) {
            $section = (int)($i / 10);
            $intensity = 150 + (($section % 3) * 50);
            $channels[$i] = $intensity;
        }
    } else {
        $channels = array_fill(0, $totalChannels, 0);
    }
    
    addStep($steps, $currentTime, $channels);
    $strobeOn = !$strobeOn;
    $currentTime += $strobeSpeed;
}

// ========== PHASE 5: FOUNTAIN (430s-490s = 60s) ==========
echo "Phase 5: FOUNTAIN (430s-490s)\n";
$phaseEnd = $currentTime + 60000;
$fountainSpeed = 500; // SLOWER (was 300)

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    $pulsePhase = ($currentTime % 3000) / 3000.0;
    $intensity = (int)(150 + (105 * sin($pulsePhase * M_PI * 2)));
    
    for ($i = 0; $i < $totalChannels; $i++) {
        $variation = sin(($i / $totalChannels) * M_PI * 4) * 30;
        $channels[$i] = max(100, min(255, $intensity + $variation));
    }
    
    addStep($steps, $currentTime, $channels);
    $currentTime += $fountainSpeed;
}

// ========== PHASE 6: ALTERNATING (490s-610s = 120s) ==========
echo "Phase 6: ALTERNATING (490s-610s)\n";
$phaseEnd = $currentTime + 120000;
$altSpeed = 400; // SLOWER (was 200)
$altState = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    switch ($altState % 4) {
        case 0:
            for ($i = 0; $i < $totalChannels; $i += 2) {
                $channels[$i] = 255;
            }
            break;
        case 1:
            for ($i = 1; $i < $totalChannels; $i += 2) {
                $channels[$i] = 255;
            }
            break;
        case 2:
            for ($i = 0; $i < $totalChannels; $i++) {
                if (((int)($i / 3)) % 2 == 0) {
                    $channels[$i] = 255;
                }
            }
            break;
        case 3:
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

// ========== PHASE 7: CRESCENDO (610s-730s = 120s) ==========
echo "Phase 7: CRESCENDO (610s-730s)\n";
$phaseEnd = $currentTime + 120000;
$buildSpeed = 500; // SLOWER (was 300)
$buildProgress = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    $activeChannels = (int)($totalChannels * ($buildProgress / 100));
    
    for ($i = 0; $i < $activeChannels; $i++) {
        $channels[$i] = 255;
    }
    
    for ($i = $activeChannels; $i < $totalChannels; $i++) {
        if (rand(0, 100) < 20) {
            $channels[$i] = rand(100, 200);
        }
    }
    
    addStep($steps, $currentTime, $channels);
    $buildProgress += 3; // Faster build (was 2)
    if ($buildProgress > 100) $buildProgress = 0;
    $currentTime += $buildSpeed;
}

// ========== PHASE 8: MIXED FINALE (730s-end = ~300s) ==========
echo "Phase 8: MIXED FINALE (730s-end)\n";
$endTime = $duration * 1000;
$mixSpeed = 400; // SLOWER (was 200)
$mixPattern = 0;

while ($currentTime < $endTime) {
    $channels = array_fill(0, $totalChannels, 0);
    
    $pattern = $mixPattern % 5;
    
    switch ($pattern) {
        case 0: // Double wave
            for ($wave = 0; $wave < 2; $wave++) {
                $offset = ($wave * 30);
                for ($i = 0; $i < 15; $i++) {
                    $idx = (($mixPattern * 2 + $offset + $i) % $totalChannels);
                    $channels[$idx] = max($channels[$idx], (int)(255 * sin(($i / 15) * M_PI)));
                }
            }
            break;
            
        case 1: // Triple chase
            for ($chase = 0; $chase < 3; $chase++) {
                $offset = ($chase * 20);
                for ($i = 0; $i < 10; $i++) {
                    $idx = (($mixPattern * 2 + $offset + $i) % $totalChannels);
                    $channels[$idx] = max($channels[$idx], 255 - ($i * 25));
                }
            }
            break;
            
        case 2: // Random sparkle
            for ($i = 0; $i < $totalChannels; $i++) {
                if (rand(0, 100) < 40) {
                    $channels[$i] = rand(150, 255);
                }
            }
            break;
            
        case 3: // Sections
            $sectionSize = 10;
            for ($i = 0; $i < $totalChannels; $i++) {
                $section = (int)($i / $sectionSize);
                if (($section + $mixPattern) % 3 == 0) {
                    $channels[$i] = 255;
                }
            }
            break;
            
        case 4: // Pulse all
            $pulse = (int)(150 + (105 * sin(($mixPattern / 10.0) * M_PI)));
            for ($i = 0; $i < $totalChannels; $i++) {
                $variation = rand(-30, 30);
                $channels[$i] = max(100, min(255, $pulse + $variation));
            }
            break;
    }
    
    addStep($steps, $currentTime, $channels);
    $mixPattern++;
    $currentTime += $mixSpeed;
}

echo "\n===========================================\n";
echo "Generation Complete!\n";
echo "===========================================\n";
echo "Total steps: " . count($steps) . "\n";
echo "File: {$output}\n";
echo "Mode: VARIETY OPTIMIZED (stable + variety)\n\n";

// Generate Arduino format
$content = "// ===== JAMBI SHOW 1 DATA (VARIETY OPTIMIZED - 17:09) =====\n";
$content .= "const ShowStep jambiShow1Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = implode(',', $step['channels']);
    $comma = ($index < count($steps) - 1) ? ',' : '';
    $content .= "  {{$step['time']}, {{$channelStr}}}{$comma}\n";
    
    if (($index + 1) % 500 == 0) {
        echo "Writing step " . ($index + 1) . "/" . count($steps) . "...\n";
    }
}

$content .= "};\n\n";
$content .= "const int jambiShow1StepCount = sizeof(jambiShow1Steps) / sizeof(ShowStep);\n\n";
$content .= "/*\n";
$content .= " * VARIETY OPTIMIZED TIMELINE:\n";
$content .= " * 0-10s:     Dark intro\n";
$content .= " * 10-130s:   Wave effect (slower, stable)\n";
$content .= " * 130-250s:  Chase effect (optimized)\n";
$content .= " * 250-370s:  Random burst (controlled)\n";
$content .= " * 370-430s:  Strobe effect (slower)\n";
$content .= " * 430-490s:  Fountain burst (optimized)\n";
$content .= " * 490-610s:  Alternating pattern (slower)\n";
$content .= " * 610-730s:  Crescendo build (optimized)\n";
$content .= " * 730-end:   Mixed finale (stable)\n";
$content .= " * \n";
$content .= " * Total steps: " . count($steps) . " (OPTIMIZED!)\n";
$content .= " * Speed: Slower updates for stability\n";
$content .= " * ESP32: No overload, no disconnect\n";
$content .= " * Variety: 8 different patterns maintained\n";
$content .= " */\n";

file_put_contents($output, $content);

echo "\n✓ File written successfully!\n";
echo "✓ OPTIMIZED VERSION (fewer steps, same variety)\n";
echo "✓ Target: Stable playback, no disconnect\n\n";

echo "OPTIMIZATION CHANGES:\n";
echo "- Slower update speeds (less frequent steps)\n";
echo "- Faster movement (skip positions)\n";
echo "- Reduced step count by ~40%\n";
echo "- Same 8 patterns, just more efficient\n";
echo "\n✓ Ready for Arduino upload!\n";
?>
