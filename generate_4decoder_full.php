<?php
/*
 * GENERATE CHOREOGRAPHY - 4 DECODER FULL (120 CHANNELS)
 * NO MIRROR! Semua decoder independent!
 * 
 * Pattern Mix:
 * - Wave kiri-kanan (semua 4 decoder)
 * - Chase spiral (dari decoder 1 ke 4)
 * - Random burst per decoder
 * - Cross pattern (diagonal)
 * - Cluster animation
 * - Center to edge expansion
 * - Alternating groups
 * 
 * Duration: ~3 menit (180 detik)
 * Interval: 300ms (3.33 steps per second)
 * Total steps: 600
 */

// Config
$duration = 180; // 3 menit
$interval = 300; // 300ms per step
$totalSteps = intval($duration * 1000 / $interval); // 600 steps

$channelsPerDecoder = 30;
$totalDecoders = 4;
$totalChannels = 120;

// Output array
$steps = [];

echo "Generating 4-Decoder Full Choreography (120 channels)...\n";
echo "Duration: {$duration}s | Steps: {$totalSteps} | Interval: {$interval}ms\n\n";

// Helper functions
function waveLeftRight($step, $totalSteps) {
    $channels = array_fill(0, 120, 0);
    $wavePos = ($step / $totalSteps) * 120;
    
    for ($i = 0; $i < 120; $i++) {
        $dist = abs($i - $wavePos);
        if ($dist < 10) {
            $brightness = 255 - ($dist * 25);
            $channels[$i] = max(0, min(255, $brightness));
        }
    }
    
    return $channels;
}

function chaseSpiral($step, $totalSteps) {
    $channels = array_fill(0, 120, 0);
    $pos = intval(($step / $totalSteps) * 120) % 120;
    
    // Chase with tail
    for ($i = 0; $i < 8; $i++) {
        $idx = ($pos - $i + 120) % 120;
        $brightness = 255 - ($i * 30);
        $channels[$idx] = max(0, $brightness);
    }
    
    return $channels;
}

function randomBurstPerDecoder($step) {
    $channels = array_fill(0, 120, 0);
    
    // Each decoder gets random burst
    for ($dec = 0; $dec < 4; $dec++) {
        $offset = $dec * 30;
        $numActive = rand(3, 8);
        
        for ($i = 0; $i < $numActive; $i++) {
            $ch = rand(0, 29);
            $channels[$offset + $ch] = rand(180, 255);
        }
    }
    
    return $channels;
}

function crossPattern($step, $totalSteps) {
    $channels = array_fill(0, 120, 0);
    $phase = ($step / $totalSteps) * M_PI * 4; // 4 cycles
    
    for ($i = 0; $i < 120; $i++) {
        $decoder = intval($i / 30);
        $localCh = $i % 30;
        
        // Cross pattern calculation
        if (($decoder + $localCh) % 2 == 0) {
            $brightness = intval((sin($phase + $i * 0.1) + 1) * 127);
            $channels[$i] = $brightness;
        }
    }
    
    return $channels;
}

function centerExpansion($step, $totalSteps) {
    $channels = array_fill(0, 120, 0);
    $expansion = ($step / $totalSteps) * 60;
    
    $center = 60; // Middle of 120 channels
    
    for ($i = 0; $i < 120; $i++) {
        $dist = abs($i - $center);
        if ($dist < $expansion && $dist > $expansion - 10) {
            $brightness = 255 - (abs($dist - ($expansion - 5)) * 25);
            $channels[$i] = max(0, min(255, $brightness));
        }
    }
    
    return $channels;
}

function alternatingGroups($step) {
    $channels = array_fill(0, 120, 0);
    $phase = intval($step / 3) % 4; // Switch every 3 steps
    
    // Decoder yang aktif di phase ini
    $activeDec = $phase;
    $offset = $activeDec * 30;
    
    for ($i = 0; $i < 30; $i++) {
        $channels[$offset + $i] = 255;
    }
    
    return $channels;
}

function waveDouble($step, $totalSteps) {
    $channels = array_fill(0, 120, 0);
    $wavePos1 = ($step / $totalSteps) * 120;
    $wavePos2 = 120 - $wavePos1;
    
    // Wave 1 (left to right)
    for ($i = 0; $i < 120; $i++) {
        $dist1 = abs($i - $wavePos1);
        if ($dist1 < 8) {
            $brightness = 255 - ($dist1 * 30);
            $channels[$i] = max($channels[$i], max(0, $brightness));
        }
        
        // Wave 2 (right to left)
        $dist2 = abs($i - $wavePos2);
        if ($dist2 < 8) {
            $brightness = 255 - ($dist2 * 30);
            $channels[$i] = max($channels[$i], max(0, $brightness));
        }
    }
    
    return $channels;
}

// Generate choreography
$patternSequence = [
    ['func' => 'waveLeftRight', 'steps' => 60],      // 0-59: Wave kiri-kanan
    ['func' => 'randomBurstPerDecoder', 'steps' => 40], // 60-99: Random burst
    ['func' => 'chaseSpiral', 'steps' => 60],        // 100-159: Chase spiral
    ['func' => 'crossPattern', 'steps' => 50],       // 160-209: Cross pattern
    ['func' => 'centerExpansion', 'steps' => 60],    // 210-269: Center expansion
    ['func' => 'alternatingGroups', 'steps' => 40],  // 270-309: Alternating
    ['func' => 'waveDouble', 'steps' => 60],         // 310-369: Double wave
    ['func' => 'randomBurstPerDecoder', 'steps' => 40], // 370-409: Random burst
    ['func' => 'waveLeftRight', 'steps' => 60],      // 410-469: Wave lagi
    ['func' => 'chaseSpiral', 'steps' => 60],        // 470-529: Chase lagi
    ['func' => 'crossPattern', 'steps' => 70],       // 530-599: Cross finale
];

$currentPattern = 0;
$patternStep = 0;

for ($step = 0; $step < $totalSteps; $step++) {
    $timestamp = $step * $interval;
    
    // Check if need to switch pattern
    if ($patternStep >= $patternSequence[$currentPattern]['steps']) {
        $currentPattern = ($currentPattern + 1) % count($patternSequence);
        $patternStep = 0;
        echo "Step {$step}: Switching to pattern " . $patternSequence[$currentPattern]['func'] . "\n";
    }
    
    // Get current pattern
    $funcName = $patternSequence[$currentPattern]['func'];
    
    // Generate channels based on pattern
    if ($funcName == 'waveLeftRight') {
        $channels = waveLeftRight($patternStep, $patternSequence[$currentPattern]['steps']);
    } elseif ($funcName == 'chaseSpiral') {
        $channels = chaseSpiral($patternStep, $patternSequence[$currentPattern]['steps']);
    } elseif ($funcName == 'randomBurstPerDecoder') {
        $channels = randomBurstPerDecoder($step);
    } elseif ($funcName == 'crossPattern') {
        $channels = crossPattern($patternStep, $patternSequence[$currentPattern]['steps']);
    } elseif ($funcName == 'centerExpansion') {
        $channels = centerExpansion($patternStep, $patternSequence[$currentPattern]['steps']);
    } elseif ($funcName == 'alternatingGroups') {
        $channels = alternatingGroups($patternStep);
    } elseif ($funcName == 'waveDouble') {
        $channels = waveDouble($patternStep, $patternSequence[$currentPattern]['steps']);
    }
    
    $steps[] = [
        'timestamp' => $timestamp,
        'channels' => $channels
    ];
    
    $patternStep++;
}

// Generate Arduino code
echo "\nGenerating Arduino code...\n";

$output = "// Copy this ENTIRE block to Arduino file after struct ShowStep definition\n\n";
$output .= "// 4 DECODER FULL CHOREOGRAPHY (120 CHANNELS)\n";
$output .= "// Duration: {$duration}s | Steps: {$totalSteps} | Interval: {$interval}ms\n";
$output .= "// NO MIRROR! All independent!\n\n";
$output .= "const int show4DecoderStepCount = {$totalSteps};\n\n";
$output .= "const ShowStep show4DecoderSteps[] PROGMEM = {\n";

foreach ($steps as $idx => $step) {
    $output .= "  {" . $step['timestamp'] . ", {";
    // FIX: Convert all channels to integers (round floating point values)
    $intChannels = array_map(function($val) {
        return intval(round($val));
    }, $step['channels']);
    $output .= implode(',', $intChannels);
    $output .= "}}";
    
    if ($idx < count($steps) - 1) {
        $output .= ",\n";
    } else {
        $output .= "\n";
    }
}

$output .= "};\n";

// Save to file
$filename = __DIR__ . '/show_4decoder_full_data.txt';
file_put_contents($filename, $output);

echo "\nDone! Saved to: show_4decoder_full_data.txt\n";
echo "File size: " . number_format(filesize($filename)) . " bytes\n";
echo "\nPattern sequence:\n";
foreach ($patternSequence as $idx => $pattern) {
    echo "  " . ($idx + 1) . ". {$pattern['func']} - {$pattern['steps']} steps\n";
}
