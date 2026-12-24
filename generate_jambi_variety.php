<?php
/*
 * GENERATE JAMBI SHOW 1 - VARIETY SHOW!
 * Multiple patterns dengan variasi tinggi
 * Duration: 17:09 (1029 seconds)
 * Pattern rotasi: Wave → Chase → Burst → Strobe → Fountain → Alternating → Crescendo
 */

$duration = 1029; // 17:09
$startTime = 10;  // Start choreography at 10 seconds
$totalChannels = 60; // 30 Grup A + 30 Grup B

// Output file
$output = "jambi_variety.txt";

echo "===========================================\n";
echo "JAMBI VARIETY SHOW GENERATOR!\n";
echo "===========================================\n";
echo "Duration: {$duration}s, Start: {$startTime}s\n";
echo "Patterns: 7+ Different Effects\n";
echo "Mode: VARIETY + RAME!\n\n";

$steps = [];

// Helper function: Add step
function addStep(&$steps, $time, $channels) {
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// ========== INTRO: DARK (0-10s) ==========
echo "Phase 0: DARK INTRO (0-10s)\n";
$channels = array_fill(0, $totalChannels, 0);
addStep($steps, 0, $channels);

// ========== PHASE 1: WAVE EFFECT (10s-130s = 120s) ==========
echo "Phase 1: WAVE EFFECT (10s-130s)\n";
$currentTime = $startTime * 1000;
$phaseEnd = $currentTime + 120000;
$waveSpeed = 150;
$waveSize = 15;
$position = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    for ($i = 0; $i < $waveSize; $i++) {
        $idx = ($position + $i) % $totalChannels;
        $channels[$idx] = (int)(255 * sin(($i / $waveSize) * M_PI));
    }
    
    addStep($steps, $currentTime, $channels);
    $position = ($position + 1) % $totalChannels;
    $currentTime += $waveSpeed;
}

// ========== PHASE 2: CHASE EFFECT (130s-250s = 120s) ==========
echo "Phase 2: CHASE EFFECT (130s-250s)\n";
$phaseEnd = $currentTime + 120000;
$chaseSpeed = 100;
$chaseLength = 12;
$position = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    for ($i = 0; $i < $chaseLength; $i++) {
        $idx = ($position + $i) % $totalChannels;
        $channels[$idx] = 255 - (int)($i * 20);
    }
    
    addStep($steps, $currentTime, $channels);
    $position = ($position + 1) % $totalChannels;
    $currentTime += $chaseSpeed;
}

// ========== PHASE 3: RANDOM BURST (250s-370s = 120s) ==========
echo "Phase 3: RANDOM BURST (250s-370s)\n";
$phaseEnd = $currentTime + 120000;
$burstSpeed = 250;
$burstSize = 20;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Create 2-3 random bursts
    $numBursts = rand(2, 3);
    for ($b = 0; $b < $numBursts; $b++) {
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

// ========== PHASE 4: STROBE EFFECT (370s-430s = 60s) ==========
echo "Phase 4: STROBE EFFECT (370s-430s)\n";
$phaseEnd = $currentTime + 60000;
$strobeSpeed = 150;
$strobeOn = true;

while ($currentTime < $phaseEnd) {
    if ($strobeOn) {
        // All ON with random intensity sections
        $channels = array_fill(0, $totalChannels, 0);
        for ($i = 0; $i < $totalChannels; $i++) {
            $section = (int)($i / 10);
            $intensity = 150 + (($section % 3) * 50); // 150, 200, or 250
            $channels[$i] = $intensity;
        }
    } else {
        // All OFF
        $channels = array_fill(0, $totalChannels, 0);
    }
    
    addStep($steps, $currentTime, $channels);
    $strobeOn = !$strobeOn;
    $currentTime += $strobeSpeed;
}

// ========== PHASE 5: FOUNTAIN BURST (430s-490s = 60s) ==========
echo "Phase 5: FOUNTAIN BURST (430s-490s)\n";
$phaseEnd = $currentTime + 60000;
$fountainSpeed = 300;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // All channels ON, but with pulsing intensity
    $pulsePhase = ($currentTime % 3000) / 3000.0; // 3 second pulse cycle
    $intensity = (int)(150 + (105 * sin($pulsePhase * M_PI * 2)));
    
    for ($i = 0; $i < $totalChannels; $i++) {
        // Add slight variation per channel
        $variation = sin(($i / $totalChannels) * M_PI * 4) * 30;
        $channels[$i] = max(100, min(255, $intensity + $variation));
    }
    
    addStep($steps, $currentTime, $channels);
    $currentTime += $fountainSpeed;
}

// ========== PHASE 6: ALTERNATING PATTERN (490s-610s = 120s) ==========
echo "Phase 6: ALTERNATING PATTERN (490s-610s)\n";
$phaseEnd = $currentTime + 120000;
$altSpeed = 200;
$altState = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // 4 different alternating patterns
    switch ($altState % 4) {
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
        case 2: // Groups of 3
            for ($i = 0; $i < $totalChannels; $i++) {
                if (((int)($i / 3)) % 2 == 0) {
                    $channels[$i] = 255;
                }
            }
            break;
        case 3: // Groups of 5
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

// ========== PHASE 7: CRESCENDO BUILD (610s-730s = 120s) ==========
echo "Phase 7: CRESCENDO BUILD (610s-730s)\n";
$phaseEnd = $currentTime + 120000;
$buildSpeed = 300;
$buildProgress = 0;

while ($currentTime < $phaseEnd) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Gradually turn on more channels
    $activeChannels = (int)($totalChannels * ($buildProgress / 100));
    
    for ($i = 0; $i < $activeChannels; $i++) {
        $channels[$i] = 255;
    }
    
    // Add some sparkle on inactive channels
    for ($i = $activeChannels; $i < $totalChannels; $i++) {
        if (rand(0, 100) < 20) { // 20% chance
            $channels[$i] = rand(100, 200);
        }
    }
    
    addStep($steps, $currentTime, $channels);
    $buildProgress += 2;
    if ($buildProgress > 100) $buildProgress = 0; // Loop back
    $currentTime += $buildSpeed;
}

// ========== PHASE 8: MIXED FINALE (730s-end = ~300s) ==========
echo "Phase 8: MIXED FINALE (730s-end)\n";
$endTime = $duration * 1000;
$mixSpeed = 200;
$mixPattern = 0;

while ($currentTime < $endTime) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Rotate through multiple patterns quickly
    $pattern = $mixPattern % 5;
    
    switch ($pattern) {
        case 0: // Double wave
            for ($wave = 0; $wave < 2; $wave++) {
                $offset = ($wave * 30);
                for ($i = 0; $i < 15; $i++) {
                    $idx = (($mixPattern + $offset + $i) % $totalChannels);
                    $channels[$idx] = max($channels[$idx], (int)(255 * sin(($i / 15) * M_PI)));
                }
            }
            break;
            
        case 1: // Triple chase
            for ($chase = 0; $chase < 3; $chase++) {
                $offset = ($chase * 20);
                for ($i = 0; $i < 10; $i++) {
                    $idx = (($mixPattern + $offset + $i) % $totalChannels);
                    $channels[$idx] = max($channels[$idx], 255 - ($i * 25));
                }
            }
            break;
            
        case 2: // Random sparkle
            for ($i = 0; $i < $totalChannels; $i++) {
                if (rand(0, 100) < 40) { // 40% active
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
echo "Mode: VARIETY SHOW (banyak variasi!)\n\n";

// Generate Arduino format
$content = "// ===== JAMBI SHOW 1 DATA (VARIETY VERSION - 17:09) =====\n";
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
$content .= " * VARIETY SHOW TIMELINE:\n";
$content .= " * 0-10s:     Dark intro\n";
$content .= " * 10-130s:   Wave effect (gelombang)\n";
$content .= " * 130-250s:  Chase effect (kejar-kejaran)\n";
$content .= " * 250-370s:  Random burst (nyala acak)\n";
$content .= " * 370-430s:  Strobe effect (kedip cepat)\n";
$content .= " * 430-490s:  Fountain burst (semua nyala pulsing)\n";
$content .= " * 490-610s:  Alternating pattern (bergantian)\n";
$content .= " * 610-730s:  Crescendo build (tambah banyak)\n";
$content .= " * 730-end:   Mixed finale (semua pattern mix)\n";
$content .= " * \n";
$content .= " * Total steps: " . count($steps) . "\n";
$content .= " * Mode: VARIETY (banyak variasi effect)\n";
$content .= " * Pattern: 8+ different effects rotating\n";
$content .= " */\n";

file_put_contents($output, $content);

echo "\n✓ File written successfully!\n";
echo "✓ Ready to copy to Arduino\n";
echo "✓ VARIETY VERSION (tidak membosankan!)\n\n";

echo "PATTERN TIMELINE:\n";
echo "1. Wave effect (120s)\n";
echo "2. Chase effect (120s)\n";
echo "3. Random burst (120s)\n";
echo "4. Strobe effect (60s)\n";
echo "5. Fountain burst (60s)\n";
echo "6. Alternating pattern (120s)\n";
echo "7. Crescendo build (120s)\n";
echo "8. Mixed finale (300s)\n";
echo "\nTotal: 8 different patterns!\n";
echo "Mirroring: Dec1=Dec3, Dec2=Dec4\n";
?>
