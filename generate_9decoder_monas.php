<?php
/**
 * 9 DECODER MONAS CHOREOGRAPHY GENERATOR
 * 
 * Duration: 3:11 (191 seconds)
 * Total Channels: 270 (9 decoders x 30 channels)
 * Interval: 300ms per step
 * Total Steps: 637 steps
 * 
 * DECODER ADDRESSES:
 * - Decoder 1: Address 1 (Channels 1-30)
 * - Decoder 2: Address 31 (Channels 31-60)
 * - Decoder 3: Address 61 (Channels 61-90)
 * - Decoder 4: Address 91 (Channels 91-120)
 * - Decoder 5: Address 121 (Channels 121-150)
 * - Decoder 6: Address 151 (Channels 151-180)
 * - Decoder 7: Address 181 (Channels 181-210)
 * - Decoder 8: Address 211 (Channels 211-240)
 * - Decoder 9: Address 241 (Channels 241-270)
 * 
 * PATTERNS:
 * 1. Wave left-right (sweep semua decoder)
 * 2. Random burst per decoder
 * 3. Chase spiral (Dec 1 → 9)
 * 4. Cross pattern (diagonal)
 * 5. Center expansion (Dec 5 ke luar)
 * 6. Alternating groups (3-3-3 decoder)
 * 7. Double wave (2 wave berlawanan)
 * 8. Circle pattern (rotation around center)
 * 9. Explosion from center
 * 10. Snake pattern (zigzag)
 * 11. Random sparkle
 */

// Configuration
$totalDecoders = 9;
$channelsPerDecoder = 30;
$totalChannels = 270;
$duration = 191000; // 3:11 in milliseconds
$interval = 300; // 300ms per step
$totalSteps = intval(round($duration / $interval)); // 637 steps

echo "Generating 9 Decoder Monas Choreography...\n";
echo "Duration: 191 seconds (3:11)\n";
echo "Total Channels: $totalChannels\n";
echo "Total Steps: $totalSteps\n";
echo "Interval: {$interval}ms\n\n";

$steps = [];

// Pattern functions
function waveLeftRight($step, $totalSteps, $totalChannels) {
    $channels = array_fill(0, $totalChannels, 0);
    $progress = ($step / $totalSteps) * $totalChannels;
    $waveWidth = 20;
    
    for ($i = 0; $i < $totalChannels; $i++) {
        $distance = abs($i - $progress);
        if ($distance < $waveWidth) {
            $intensity = intval(round(255 * (1 - $distance / $waveWidth)));
            $channels[$i] = max(30, min(255, $intensity));
        }
    }
    return $channels;
}

function randomBurst($step, $totalDecoders, $channelsPerDecoder) {
    $channels = array_fill(0, $totalDecoders * $channelsPerDecoder, 0);
    
    // Random decoder gets burst
    $activeDecoder = $step % $totalDecoders;
    $startCh = $activeDecoder * $channelsPerDecoder;
    
    for ($i = 0; $i < $channelsPerDecoder; $i++) {
        if (rand(0, 100) < 60) { // 60% chance
            $channels[$startCh + $i] = rand(180, 255);
        }
    }
    return $channels;
}

function chaseSpiral($step, $totalSteps, $totalDecoders, $channelsPerDecoder) {
    $channels = array_fill(0, $totalDecoders * $channelsPerDecoder, 0);
    $progress = ($step / $totalSteps) * ($totalDecoders * $channelsPerDecoder);
    $chaseWidth = 15;
    
    for ($i = 0; $i < $totalDecoders * $channelsPerDecoder; $i++) {
        $distance = abs($i - $progress);
        if ($distance < $chaseWidth) {
            $intensity = intval(round(255 * (1 - $distance / $chaseWidth)));
            $channels[$i] = max(30, min(255, $intensity));
        }
    }
    return $channels;
}

function crossPattern($step, $totalDecoders, $channelsPerDecoder) {
    $channels = array_fill(0, $totalDecoders * $channelsPerDecoder, 0);
    $phase = ($step * 0.1) % ($totalDecoders * $channelsPerDecoder);
    
    for ($decoder = 0; $decoder < $totalDecoders; $decoder++) {
        $startCh = $decoder * $channelsPerDecoder;
        for ($ch = 0; $ch < $channelsPerDecoder; $ch++) {
            $index = $startCh + $ch;
            $distance = abs($index - $phase);
            $distance2 = abs($index - ($totalDecoders * $channelsPerDecoder - $phase));
            
            if ($distance < 10 || $distance2 < 10) {
                $channels[$index] = rand(180, 255);
            }
        }
    }
    return $channels;
}

function centerExpansion($step, $totalDecoders, $channelsPerDecoder) {
    $channels = array_fill(0, $totalDecoders * $channelsPerDecoder, 0);
    $centerDecoder = intval(round($totalDecoders / 2)); // Decoder 5 (middle)
    $radius = ($step * 0.2) % ($totalDecoders / 2);
    
    for ($decoder = 0; $decoder < $totalDecoders; $decoder++) {
        $distance = abs($decoder - $centerDecoder);
        if (abs($distance - $radius) < 1.5) {
            $startCh = $decoder * $channelsPerDecoder;
            for ($ch = 0; $ch < $channelsPerDecoder; $ch++) {
                $channels[$startCh + $ch] = rand(200, 255);
            }
        }
    }
    return $channels;
}

function alternatingGroups($step, $totalDecoders, $channelsPerDecoder) {
    $channels = array_fill(0, $totalDecoders * $channelsPerDecoder, 0);
    $group = intval(round($step / 3)) % 3; // 3 groups: 0-2-1, 3-4-5, 6-7-8
    
    $groupDecoders = [
        [0, 1, 2],
        [3, 4, 5],
        [6, 7, 8]
    ];
    
    foreach ($groupDecoders[$group] as $decoder) {
        $startCh = $decoder * $channelsPerDecoder;
        for ($ch = 0; $ch < $channelsPerDecoder; $ch++) {
            $channels[$startCh + $ch] = rand(200, 255);
        }
    }
    return $channels;
}

function doubleWave($step, $totalSteps, $totalChannels) {
    $channels = array_fill(0, $totalChannels, 0);
    $progress1 = ($step / $totalSteps) * $totalChannels;
    $progress2 = $totalChannels - $progress1;
    $waveWidth = 15;
    
    for ($i = 0; $i < $totalChannels; $i++) {
        $distance1 = abs($i - $progress1);
        $distance2 = abs($i - $progress2);
        
        $intensity = 0;
        if ($distance1 < $waveWidth) {
            $intensity = max($intensity, intval(round(255 * (1 - $distance1 / $waveWidth))));
        }
        if ($distance2 < $waveWidth) {
            $intensity = max($intensity, intval(round(255 * (1 - $distance2 / $waveWidth))));
        }
        
        $channels[$i] = max(30, min(255, $intensity));
    }
    return $channels;
}

function circlePattern($step, $totalDecoders, $channelsPerDecoder) {
    $channels = array_fill(0, $totalDecoders * $channelsPerDecoder, 0);
    $angle = ($step * 10) % 360;
    
    for ($decoder = 0; $decoder < $totalDecoders; $decoder++) {
        $decoderAngle = ($decoder / $totalDecoders) * 360;
        $diff = abs($decoderAngle - $angle);
        if ($diff > 180) $diff = 360 - $diff;
        
        if ($diff < 60) {
            $startCh = $decoder * $channelsPerDecoder;
            $intensity = intval(round(255 * (1 - $diff / 60)));
            for ($ch = 0; $ch < $channelsPerDecoder; $ch++) {
                $channels[$startCh + $ch] = max(100, $intensity);
            }
        }
    }
    return $channels;
}

function explosionFromCenter($step, $totalDecoders, $channelsPerDecoder) {
    $channels = array_fill(0, $totalDecoders * $channelsPerDecoder, 0);
    $centerDecoder = intval(round($totalDecoders / 2));
    $explosionRadius = ($step * 0.5) % $totalDecoders;
    
    for ($decoder = 0; $decoder < $totalDecoders; $decoder++) {
        $distance = abs($decoder - $centerDecoder);
        if (abs($distance - $explosionRadius) < 1) {
            $startCh = $decoder * $channelsPerDecoder;
            for ($ch = 0; $ch < $channelsPerDecoder; $ch++) {
                $channels[$startCh + $ch] = 255;
            }
        }
    }
    return $channels;
}

function snakePattern($step, $totalDecoders, $channelsPerDecoder) {
    $channels = array_fill(0, $totalDecoders * $channelsPerDecoder, 0);
    
    $decoderOrder = [0, 1, 2, 5, 8, 7, 6, 3, 4]; // Zigzag pattern
    $activeIndex = $step % count($decoderOrder);
    $decoder = $decoderOrder[$activeIndex];
    
    $startCh = $decoder * $channelsPerDecoder;
    for ($ch = 0; $ch < $channelsPerDecoder; $ch++) {
        $channels[$startCh + $ch] = rand(200, 255);
    }
    return $channels;
}

function randomSparkle($totalChannels) {
    $channels = array_fill(0, $totalChannels, 0);
    $sparkleCount = rand(10, 30);
    
    for ($i = 0; $i < $sparkleCount; $i++) {
        $ch = rand(0, $totalChannels - 1);
        $channels[$ch] = rand(180, 255);
    }
    return $channels;
}

// Generate choreography
echo "Generating patterns...\n";

$patterns = [
    'waveLeftRight',
    'randomBurst', 
    'chaseSpiral',
    'crossPattern',
    'centerExpansion',
    'alternatingGroups',
    'doubleWave',
    'circlePattern',
    'explosionFromCenter',
    'snakePattern',
    'randomSparkle'
];

$patternDuration = intval(round($totalSteps / count($patterns))); // ~58 steps per pattern

for ($step = 0; $step < $totalSteps; $step++) {
    $timestamp = $step * $interval;
    
    // Select pattern based on step
    $patternIndex = intval(round($step / $patternDuration)) % count($patterns);
    $pattern = $patterns[$patternIndex];
    
    // Generate channels based on pattern
    if ($pattern === 'waveLeftRight') {
        $channels = waveLeftRight($step % $patternDuration, $patternDuration, $totalChannels);
    } elseif ($pattern === 'randomBurst') {
        $channels = randomBurst($step, $totalDecoders, $channelsPerDecoder);
    } elseif ($pattern === 'chaseSpiral') {
        $channels = chaseSpiral($step % $patternDuration, $patternDuration, $totalDecoders, $channelsPerDecoder);
    } elseif ($pattern === 'crossPattern') {
        $channels = crossPattern($step, $totalDecoders, $channelsPerDecoder);
    } elseif ($pattern === 'centerExpansion') {
        $channels = centerExpansion($step, $totalDecoders, $channelsPerDecoder);
    } elseif ($pattern === 'alternatingGroups') {
        $channels = alternatingGroups($step, $totalDecoders, $channelsPerDecoder);
    } elseif ($pattern === 'doubleWave') {
        $channels = doubleWave($step % $patternDuration, $patternDuration, $totalChannels);
    } elseif ($pattern === 'circlePattern') {
        $channels = circlePattern($step, $totalDecoders, $channelsPerDecoder);
    } elseif ($pattern === 'explosionFromCenter') {
        $channels = explosionFromCenter($step, $totalDecoders, $channelsPerDecoder);
    } elseif ($pattern === 'snakePattern') {
        $channels = snakePattern($step, $totalDecoders, $channelsPerDecoder);
    } else { // randomSparkle
        $channels = randomSparkle($totalChannels);
    }
    
    $steps[] = [
        'timestamp' => $timestamp,
        'channels' => $channels
    ];
    
    if (($step + 1) % 100 == 0) {
        echo "Progress: " . ($step + 1) . "/$totalSteps steps\n";
    }
}

// Write to file
echo "\nWriting to file...\n";

$output = "// Copy this ENTIRE block to Arduino file after struct ShowStep definition\n\n";
$output .= "// 9 DECODER MONAS CHOREOGRAPHY (270 CHANNELS)\n";
$output .= "// Duration: 191s (3:11) | Steps: $totalSteps | Interval: {$interval}ms\n";
$output .= "// ALL INDEPENDENT! For Monas Event\n\n";
$output .= "const int show9DecoderStepCount = $totalSteps;\n\n";
$output .= "const ShowStep show9DecoderSteps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = implode(',', $step['channels']);
    $comma = ($index < count($steps) - 1) ? ',' : '';
    $output .= "  {{$step['timestamp']}, {{$channelStr}}}$comma\n";
}

$output .= "};\n";

file_put_contents('show_9decoder_monas_data.txt', $output);

$fileSize = filesize('show_9decoder_monas_data.txt');
$fileSizeKB = round($fileSize / 1024, 2);

echo "\n========================================\n";
echo "✅ GENERATION COMPLETE!\n";
echo "========================================\n";
echo "File: show_9decoder_monas_data.txt\n";
echo "Size: $fileSizeKB KB\n";
echo "Steps: $totalSteps\n";
echo "Duration: 3:11 (191 seconds)\n";
echo "Channels: $totalChannels (9 decoders x 30)\n";
echo "Patterns: " . count($patterns) . " different patterns\n";
echo "========================================\n\n";
echo "Next: Copy data to Arduino file!\n";
?>
