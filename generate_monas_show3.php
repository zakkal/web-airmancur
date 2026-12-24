<?php
/**
 * MONAS Show 3 Generator - RASA SAYANGE
 * Duration: 2:45 (165 seconds)
 * Style: Beautiful & Dynamic (Medium pace - 250ms)
 * 9 Decoders x 30 Channels = 270 Total DMX Channels
 */

// Configuration
$totalDuration = 165; // 2 minutes 45 seconds
$interval = 250; // milliseconds (medium speed)
$totalSteps = ($totalDuration * 1000) / $interval; // 660 steps

// 9 decoders x 30 channels
$decoders = 9;
$channelsPerDecoder = 30;
$totalChannels = $decoders * $channelsPerDecoder; // 270

echo "🎵 MONAS Show 3: RASA SAYANGE Generator\n";
echo "Duration: {$totalDuration}s | Interval: {$interval}ms | Steps: {$totalSteps}\n";
echo "Channels: {$totalChannels} ({$decoders} decoders x {$channelsPerDecoder})\n\n";

$output = [];
$stepNumber = 0;

// Pattern definitions for 270 channels (9 decoders)
function generatePattern($step, $totalSteps, $totalChannels, $pattern) {
    $channels = array_fill(0, $totalChannels, 0);
    
    switch($pattern) {
        case 'wave_cascade':
            // Smooth wave from bottom to top
            $wavePos = ($step * 3) % $totalChannels;
            for ($i = 0; $i < 60; $i++) {
                $pos = ($wavePos + $i) % $totalChannels;
                $channels[$pos] = max(0, 255 - ($i * 4));
            }
            break;
            
        case 'spiral_in':
            // Spiral from outside to center
            $angle = ($step * 5) % 360;
            for ($d = 0; $d < 9; $d++) {
                for ($c = 0; $c < 30; $c++) {
                    $offset = $d * 30 + $c;
                    $dist = abs(($d * 30 + $c) - 135); // Center = 135
                    if (($angle - $dist * 2) % 360 < 60) {
                        $channels[$offset] = 200;
                    }
                }
            }
            break;
            
        case 'diamond_pulse':
            // Diamond pattern pulsing
            $pulse = abs(sin($step * 0.05)) * 255;
            $center = 135;
            for ($i = 0; $i < $totalChannels; $i++) {
                $dist = abs($i - $center);
                if ($dist < 40 && $dist % 10 < 5) {
                    $channels[$i] = $pulse;
                }
            }
            break;
            
        case 'chase_circle':
            // Circular chase pattern
            $pos = ($step * 2) % $totalChannels;
            for ($i = 0; $i < 20; $i++) {
                $channels[($pos + $i) % $totalChannels] = 255 - ($i * 10);
            }
            break;
            
        case 'alternating_layers':
            // Alternating decoder layers
            $phase = ($step / 10) % 2;
            for ($d = 0; $d < 9; $d++) {
                if (($d % 2) == $phase) {
                    for ($c = 0; $c < 30; $c++) {
                        $channels[$d * 30 + $c] = 220;
                    }
                }
            }
            break;
            
        case 'starburst':
            // Starburst from center
            $expand = ($step * 4) % $totalChannels;
            $center = 135;
            for ($ray = 0; $ray < 6; $ray++) {
                for ($i = 0; $i < $expand / 6; $i++) {
                    $pos = $center + ($i * $ray * 2) % $totalChannels;
                    if ($pos < $totalChannels) {
                        $channels[$pos] = 240;
                    }
                }
            }
            break;
            
        case 'zigzag':
            // Zigzag pattern
            $dir = (floor($step / 20) % 2) ? 1 : -1;
            $pos = ($step * 3 * $dir + $totalChannels) % $totalChannels;
            for ($i = 0; $i < 50; $i++) {
                $channels[($pos + $i) % $totalChannels] = 255 - ($i * 5);
            }
            break;
            
        case 'rainbow_wave':
            // Rainbow wave effect
            for ($i = 0; $i < $totalChannels; $i++) {
                $phase = ($step + $i * 2) % 360;
                if ($phase < 120) {
                    $channels[$i] = ($phase / 120) * 255;
                }
            }
            break;
    }
    
    return $channels;
}

// Show structure: 7 patterns x ~24 seconds each
$patterns = [
    ['name' => 'wave_cascade', 'duration' => 23],       // 0-23s
    ['name' => 'spiral_in', 'duration' => 24],          // 23-47s
    ['name' => 'diamond_pulse', 'duration' => 23],      // 47-70s
    ['name' => 'chase_circle', 'duration' => 24],       // 70-94s
    ['name' => 'alternating_layers', 'duration' => 23], // 94-117s
    ['name' => 'starburst', 'duration' => 24],          // 117-141s
    ['name' => 'zigzag', 'duration' => 24],             // 141-165s
];

echo "Generating {$totalSteps} steps...\n";

$currentTime = 0;
foreach ($patterns as $patternInfo) {
    $pattern = $patternInfo['name'];
    $duration = $patternInfo['duration'];
    $steps = ($duration * 1000) / $interval;
    
    echo "Pattern: {$pattern} | Duration: {$duration}s | Steps: {$steps}\n";
    
    for ($s = 0; $s < $steps; $s++) {
        $channels = generatePattern($stepNumber, $totalSteps, $totalChannels, $pattern);
        
        // Format: step_number,decoder,channel,value (one line per channel)
        for ($d = 0; $d < $decoders; $d++) {
            for ($c = 0; $c < $channelsPerDecoder; $c++) {
                $channelIndex = $d * $channelsPerDecoder + $c;
                $value = $channels[$channelIndex];
                
                if ($value > 0) {
                    $output[] = sprintf("%d,%d,%d,%d", $stepNumber, $d, $c, $value);
                }
            }
        }
        
        $stepNumber++;
        $currentTime += $interval;
    }
}

// Save to file
$filename = 'monas_show3_data.txt';
file_put_contents($filename, implode("\n", $output));

$fileSize = filesize($filename);
$fileSizeKB = round($fileSize / 1024, 1);

echo "\n✅ DONE!\n";
echo "File: {$filename}\n";
echo "Size: {$fileSizeKB} KB\n";
echo "Total steps: {$stepNumber}\n";
echo "Total lines: " . count($output) . "\n";
echo "\n🎵 Show 3: RASA SAYANGE choreography ready!\n";
