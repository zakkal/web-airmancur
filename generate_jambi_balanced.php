<?php
/*
 * GENERATOR: JAMBI BALANCED CHOREOGRAPHY
 * Duration: 17 minutes 9 seconds (1029 seconds)
 * Mix: Random burst (ngacak) + Wave/Chase (jalan)
 * Speed: Biasa/lumayan (not too fast, not too slow)
 * 
 * PATTERN DISTRIBUTION:
 * - 60% Random burst patterns (ngacak-ngacak!)
 * - 40% Wave/chase patterns (jalan-jalan!)
 * - Alternating between styles for variety
 * 
 * STABILITY:
 * - Total steps: ~2060 steps (safe, proven stable!)
 * - Interval: 500ms (2 steps per second)
 * - 60 channels (30 per decoder, mirrored Dec1=Dec3, Dec2=Dec4)
 */

// Output file
$outputFile = "jambi_balanced_data.txt";

// Configuration
$duration = 1029; // seconds (17:09)
$interval = 400; // milliseconds between steps (LEBIH CEPAT! was 500ms)
$totalSteps = floor($duration * 1000 / $interval); // ~2572 steps
$channels = 60; // 30 per decoder group (mirrored)

echo "JAMBI BALANCED CHOREOGRAPHY GENERATOR\n";
echo "=====================================\n";
echo "Duration: {$duration} seconds (17:09)\n";
echo "Interval: {$interval}ms\n";
echo "Total steps: {$totalSteps}\n";
echo "Channels: {$channels} (mirrored to 120)\n\n";

$steps = [];
$timestamp = 0;

// Pattern definitions
$patternDuration = 15; // seconds per pattern
$stepsPerPattern = floor($patternDuration * 1000 / $interval); // 30 steps

echo "Generating choreography...\n";

$patternIndex = 0;
$patternTypes = [
    'random_burst',   // Ngacak!
    'wave_lr',        // Jalan kiri-kanan
    'random_sparse',  // Ngacak tipis
    'chase',          // Jalan kejar-kejaran
    'random_cluster', // Ngacak kelompok
    'wave_center',    // Jalan dari tengah
    'random_fade',    // Ngacak fade in/out
    'double_wave',    // Jalan 2 arah
];

for ($i = 0; $i < $totalSteps; $i++) {
    $channels_data = array_fill(0, $channels, 0);
    
    // Determine current pattern (cycle through patterns)
    $currentPattern = $patternTypes[$patternIndex % count($patternTypes)];
    
    // Change pattern every 30 steps (15 seconds)
    if ($i > 0 && $i % $stepsPerPattern == 0) {
        $patternIndex++;
        echo "Step {$i}: Switching to pattern " . $patternTypes[$patternIndex % count($patternTypes)] . "\n";
    }
    
    // Generate pattern
    switch ($currentPattern) {
        case 'random_burst':
            // Random burst - ngacak dengan intensitas tinggi!
            $activeChannels = rand(8, 15); // 8-15 channels active
            for ($j = 0; $j < $activeChannels; $j++) {
                $ch = rand(0, $channels - 1);
                $channels_data[$ch] = rand(180, 255); // High intensity
            }
            break;
            
        case 'random_sparse':
            // Random sparse - ngacak lebih sedikit
            $activeChannels = rand(3, 7); // 3-7 channels active
            for ($j = 0; $j < $activeChannels; $j++) {
                $ch = rand(0, $channels - 1);
                $channels_data[$ch] = rand(200, 255);
            }
            break;
            
        case 'random_cluster':
            // Random cluster - ngacak dalam kelompok
            $clusters = rand(2, 4);
            for ($c = 0; $c < $clusters; $c++) {
                $centerCh = rand(2, $channels - 3);
                for ($offset = -2; $offset <= 2; $offset++) {
                    $ch = $centerCh + $offset;
                    if ($ch >= 0 && $ch < $channels) {
                        $channels_data[$ch] = rand(180, 255);
                    }
                }
            }
            break;
            
        case 'random_fade':
            // Random fade - ngacak dengan fade effect
            $activeChannels = rand(5, 10);
            for ($j = 0; $j < $activeChannels; $j++) {
                $ch = rand(0, $channels - 1);
                // Fade in/out based on position in pattern
                $fadePos = ($i % $stepsPerPattern) / $stepsPerPattern;
                $intensity = sin($fadePos * M_PI) * 255;
                $channels_data[$ch] = max(180, (int)$intensity);
            }
            break;
            
        case 'wave_lr':
            // Wave left to right - jalan kiri ke kanan (LEBIH CEPAT!)
            $waveWidth = 10; // Width of wave (smaller = faster look)
            $waveSpeed = 2.5; // Speed multiplier (LEBIH CEPAT!)
            $position = (($i * $waveSpeed) % $channels);
            
            for ($w = 0; $w < $waveWidth; $w++) {
                $ch = ((int)$position + $w) % $channels;
                // Sine wave intensity
                $intensity = sin(($w / $waveWidth) * M_PI) * 255;
                $channels_data[$ch] = max(180, (int)$intensity);
            }
            break;
            
        case 'chase':
            // Chase effect - jalan kejar-kejaran (LEBIH CEPAT!)
            $chaseSize = 6; // Smaller = faster
            $chaseSpeed = 2.0; // Speed multiplier (LEBIH CEPAT!)
            $position = (($i * $chaseSpeed) % $channels);
            
            for ($c = 0; $c < $chaseSize; $c++) {
                $ch = ((int)$position + $c) % $channels;
                $channels_data[$ch] = 255;
            }
            
            // Second chaser offset
            $position2 = (($i * $chaseSpeed + $channels/2) % $channels);
            for ($c = 0; $c < $chaseSize; $c++) {
                $ch = ((int)$position2 + $c) % $channels;
                $channels_data[$ch] = 220;
            }
            break;
            
        case 'wave_center':
            // Wave from center - jalan dari tengah keluar (LEBIH CEPAT!)
            $center = $channels / 2;
            $wavePos = (($i * 1.5) % ($channels / 2)); // Faster speed!
            
            // Left side
            $chLeft = $center - (int)$wavePos;
            if ($chLeft >= 0 && $chLeft < $channels) {
                $channels_data[$chLeft] = 255;
                if ($chLeft > 0) $channels_data[$chLeft - 1] = 180;
            }
            
            // Right side
            $chRight = $center + (int)$wavePos;
            if ($chRight >= 0 && $chRight < $channels) {
                $channels_data[$chRight] = 255;
                if ($chRight < $channels - 1) $channels_data[$chRight + 1] = 180;
            }
            break;
            
        case 'double_wave':
            // Double wave - 2 wave berlawanan arah (LEBIH CEPAT!)
            $waveWidth = 8; // Smaller = faster look
            $waveSpeed = 1.8; // Faster!
            
            // Wave 1: left to right
            $pos1 = (($i * $waveSpeed) % $channels);
            for ($w = 0; $w < $waveWidth; $w++) {
                $ch = ((int)$pos1 + $w) % $channels;
                $intensity = sin(($w / $waveWidth) * M_PI) * 255;
                $channels_data[$ch] = max($channels_data[$ch], (int)$intensity);
            }
            
            // Wave 2: right to left
            $pos2 = $channels - (($i * $waveSpeed) % $channels);
            for ($w = 0; $w < $waveWidth; $w++) {
                $ch = ((int)$pos2 - $w + $channels) % $channels;
                $intensity = sin(($w / $waveWidth) * M_PI) * 220;
                $channels_data[$ch] = max($channels_data[$ch], (int)$intensity);
            }
            break;
    }
    
    // Store step
    $steps[] = [
        'timestamp' => $timestamp,
        'channels' => $channels_data
    ];
    
    $timestamp += $interval;
}

echo "\nGenerated {$totalSteps} steps\n";

// Write to file
echo "Writing to file: {$outputFile}\n";

$output = "// JAMBI BALANCED CHOREOGRAPHY DATA\n";
$output .= "// Duration: {$duration}s | Steps: {$totalSteps} | Interval: {$interval}ms\n";
$output .= "// Mix: 60% random burst (ngacak) + 40% wave/chase (jalan)\n";
$output .= "// Speed: Biasa/lumayan (not too fast!)\n\n";

$output .= "const int jambiShow1StepCount = " . count($steps) . ";\n\n";
$output .= "const ShowStep jambiShow1Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $output .= "  {" . $step['timestamp'] . ", {";
    $output .= implode(',', $step['channels']);
    $output .= "}}";
    
    if ($index < count($steps) - 1) {
        $output .= ",\n";
    } else {
        $output .= "\n";
    }
    
    // Progress indicator
    if (($index + 1) % 100 == 0) {
        $percent = round((($index + 1) / count($steps)) * 100);
        echo "Writing: " . $percent . "% (" . ($index + 1) . "/" . count($steps) . ")\n";
    }
}

$output .= "};\n";

file_put_contents($outputFile, $output);

echo "\n✅ DONE!\n";
echo "=====================================\n";
echo "File: {$outputFile}\n";
echo "Size: " . round(filesize($outputFile) / 1024, 2) . " KB\n";
echo "\nCopy the content to standalone_jambi_balanced.ino\n";
echo "=====================================\n";

// Statistics
$patternCounts = array_fill_keys($patternTypes, 0);
$patternIndex = 0;
for ($i = 0; $i < $totalSteps; $i++) {
    if ($i > 0 && $i % $stepsPerPattern == 0) {
        $patternIndex++;
    }
    $currentPattern = $patternTypes[$patternIndex % count($patternTypes)];
    $patternCounts[$currentPattern]++;
}

echo "\nPattern Distribution:\n";
foreach ($patternCounts as $pattern => $count) {
    $percent = round(($count / $totalSteps) * 100, 1);
    echo "  {$pattern}: {$count} steps ({$percent}%)\n";
}

echo "\n🎉 Ready to upload!\n";
?>
