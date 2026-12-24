<?php
/**
 * MONAS 9 DECODER - EPIC CHOREOGRAPHY V2
 * Duration: 3:11 (191 seconds)
 * ONE-SHOT: Play once, then stop
 * 
 * EPIC STRUCTURE:
 * 00:00-00:20 (20s): Grand Opening - Dramatic fade in
 * 00:20-00:50 (30s): Build Up - Wave symphony
 * 00:50-01:20 (30s): First Climax - Spiral storm
 * 01:20-01:50 (30s): Calm Section - Breathing cascade
 * 01:50-02:30 (40s): Build to Finale - Thunder & star burst
 * 02:30-03:00 (30s): Grand Finale - Full power climax
 * 03:00-03:11 (11s): Ending - Dramatic fade out
 */

// 9 Decoders, 30 channels each = 270 total
$decoders = 9;
$channelsPerDecoder = 30;
$totalChannels = 270;

// Show config
$duration = 191; // 3 minutes 11 seconds
$interval = 300; // 300ms per step (smooth!)
$totalSteps = floor(($duration * 1000) / $interval);

echo "Generating EPIC choreography for MONAS...\n";
echo "Duration: {$duration}s ({$totalSteps} steps)\n";
echo "Interval: {$interval}ms\n\n";

$steps = [];

// Helper functions
function allOff() {
    return array_fill(0, 270, 0);
}

function setDecoder(&$channels, $decoder, $value) {
    $start = ($decoder - 1) * 30;
    for ($i = 0; $i < 30; $i++) {
        $channels[$start + $i] = $value;
    }
}

function setDecoderGradient(&$channels, $decoder, $minVal, $maxVal) {
    $start = ($decoder - 1) * 30;
    for ($i = 0; $i < 30; $i++) {
        $pct = $i / 29;
        $channels[$start + $i] = round($minVal + ($maxVal - $minVal) * $pct);
    }
}

function setAllDecoders($value) {
    return array_fill(0, 270, $value);
}

function fadeValue($current, $target, $steps) {
    return round($current + (($target - $current) / $steps));
}

// SECTION 1: GRAND OPENING (0-20s = 0-66 steps)
echo "Section 1: Grand Opening (dramatic fade in)...\n";
for ($step = 0; $step <= 66; $step++) {
    $time = $step * $interval;
    $channels = allOff();
    
    // Slow fade in from center
    $progress = $step / 66;
    
    // Decoder 5 (center) first
    if ($step >= 0) {
        $val5 = round(255 * min(1, ($step / 20)));
        setDecoder($channels, 5, $val5);
    }
    
    // Then expand to neighbors
    if ($step >= 15) {
        $val = round(255 * min(1, (($step - 15) / 20)));
        setDecoder($channels, 2, $val);
        setDecoder($channels, 4, $val);
        setDecoder($channels, 6, $val);
        setDecoder($channels, 8, $val);
    }
    
    // Then corners
    if ($step >= 30) {
        $val = round(255 * min(1, (($step - 30) / 20)));
        setDecoder($channels, 1, $val);
        setDecoder($channels, 3, $val);
        setDecoder($channels, 7, $val);
        setDecoder($channels, 9, $val);
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// SECTION 2: BUILD UP - WAVE SYMPHONY (20-50s = 67-166 steps)
echo "Section 2: Wave Symphony...\n";
for ($step = 67; $step <= 166; $step++) {
    $time = $step * $interval;
    $channels = allOff();
    
    $phase = ($step - 67) % 20;
    
    // Multi-layer wave
    $decoderOrder = [1, 2, 3, 4, 5, 6, 7, 8, 9];
    
    foreach ($decoderOrder as $idx => $dec) {
        $offset = ($phase - $idx * 2 + 20) % 20;
        if ($offset < 10) {
            $intensity = round(255 * (1 - $offset / 10));
            setDecoder($channels, $dec, $intensity);
        }
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// SECTION 3: FIRST CLIMAX - SPIRAL STORM (50s-80s = 167-266 steps)
echo "Section 3: Spiral Storm (first climax)...\n";
for ($step = 167; $step <= 266; $step++) {
    $time = $step * $interval;
    $channels = allOff();
    
    $phase = ($step - 167) % 9;
    
    // Fast spiral rotation
    $spiralOrder = [1, 2, 3, 6, 9, 8, 7, 4, 5];
    
    for ($i = 0; $i < 9; $i++) {
        $dec = $spiralOrder[$i];
        $dist = abs($i - $phase);
        if ($dist <= 2) {
            $intensity = 255 - ($dist * 85);
            setDecoder($channels, $dec, max(0, $intensity));
        }
    }
    
    // Add center pulse
    if ($phase < 3) {
        setDecoder($channels, 5, 255);
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// SECTION 4: CALM - BREATHING CASCADE (80s-110s = 267-366 steps)
echo "Section 4: Breathing Cascade (calm section)...\n";
for ($step = 267; $step <= 366; $step++) {
    $time = $step * $interval;
    $channels = allOff();
    
    $breathCycle = ($step - 267) % 30;
    
    // Breathing effect (sine wave)
    $breathIntensity = round(128 + 127 * sin(($breathCycle / 30) * 2 * M_PI));
    
    // Cascade from top to bottom
    $cascadePhase = floor(($step - 267) / 10) % 3;
    
    if ($cascadePhase == 0) {
        setDecoder($channels, 7, $breathIntensity);
        setDecoder($channels, 8, $breathIntensity);
        setDecoder($channels, 9, $breathIntensity);
    } elseif ($cascadePhase == 1) {
        setDecoder($channels, 4, $breathIntensity);
        setDecoder($channels, 5, $breathIntensity);
        setDecoder($channels, 6, $breathIntensity);
    } else {
        setDecoder($channels, 1, $breathIntensity);
        setDecoder($channels, 2, $breathIntensity);
        setDecoder($channels, 3, $breathIntensity);
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// SECTION 5: BUILD TO FINALE - THUNDER & STAR BURST (110s-150s = 367-500 steps)
echo "Section 5: Thunder Strike & Star Burst (building to finale)...\n";
for ($step = 367; $step <= 500; $step++) {
    $time = $step * $interval;
    $channels = allOff();
    
    $localPhase = ($step - 367) % 40;
    
    // Thunder strike (random flashes)
    if ($localPhase % 8 == 0) {
        // Flash all
        $channels = setAllDecoders(255);
    } elseif ($localPhase % 8 == 1) {
        $channels = allOff();
    } else {
        // Star burst from center
        $burstRadius = ($localPhase % 8) - 2;
        
        if ($burstRadius >= 0) {
            // Center always on
            setDecoder($channels, 5, 255);
            
            if ($burstRadius >= 1) {
                $val = 200;
                setDecoder($channels, 2, $val);
                setDecoder($channels, 4, $val);
                setDecoder($channels, 6, $val);
                setDecoder($channels, 8, $val);
            }
            
            if ($burstRadius >= 2) {
                $val = 150;
                setDecoder($channels, 1, $val);
                setDecoder($channels, 3, $val);
                setDecoder($channels, 7, $val);
                setDecoder($channels, 9, $val);
            }
        }
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// SECTION 6: GRAND FINALE CLIMAX (150s-180s = 501-600 steps)
echo "Section 6: Grand Finale Climax (full power!)...\n";
for ($step = 501; $step <= 600; $step++) {
    $time = $step * $interval;
    $channels = allOff();
    
    $finalePhase = ($step - 501) % 15;
    
    // Alternating full power patterns
    if ($finalePhase < 5) {
        // All full power
        $channels = setAllDecoders(255);
    } elseif ($finalePhase < 10) {
        // Checkerboard
        setDecoder($channels, 1, 255);
        setDecoder($channels, 3, 255);
        setDecoder($channels, 5, 255);
        setDecoder($channels, 7, 255);
        setDecoder($channels, 9, 255);
    } else {
        // Opposite checkerboard
        setDecoder($channels, 2, 255);
        setDecoder($channels, 4, 255);
        setDecoder($channels, 6, 255);
        setDecoder($channels, 8, 255);
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
}

// SECTION 7: ENDING - DRAMATIC FADE OUT (180s-191s = 601-637 steps)
echo "Section 7: Dramatic Fade Out (ending)...\n";
for ($step = 601; $step <= 637; $step++) {
    $time = $step * $interval;
    $channels = allOff();
    
    $fadeProgress = ($step - 601) / 36;
    $remainingIntensity = round(255 * (1 - $fadeProgress));
    
    // All fade out together
    $channels = setAllDecoders($remainingIntensity);
    
    $steps[] = ['time' => $time, 'channels' => $channels];
}

echo "\nTotal steps generated: " . count($steps) . "\n";
echo "Expected: {$totalSteps}\n";

// Generate Arduino code
echo "\nGenerating Arduino C++ array...\n";

$output = "// MONAS 9 DECODER - EPIC CHOREOGRAPHY V2\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n";
$output .= "// Duration: 3:11 (191 seconds)\n";
$output .= "// Steps: " . count($steps) . "\n";
$output .= "// ONE-SHOT: Play once then stop\n\n";

$output .= "const int show9DecoderStepCount = " . count($steps) . ";\n\n";
$output .= "const ShowStep show9DecoderSteps[] PROGMEM = {\n";

foreach ($steps as $idx => $step) {
    $output .= "  {" . $step['time'] . ", {";
    $output .= implode(',', $step['channels']);
    $output .= "}}";
    
    if ($idx < count($steps) - 1) {
        $output .= ",\n";
    } else {
        $output .= "\n";
    }
}

$output .= "};\n";

// Save to file
$filename = 'show_9decoder_monas_epic_data.txt';
file_put_contents($filename, $output);

echo "\n✅ DONE! File saved: {$filename}\n";
echo "Size: " . number_format(filesize($filename)) . " bytes\n";
echo "\nNext: Copy content to Arduino .ino file!\n";
