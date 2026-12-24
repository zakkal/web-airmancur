<?php
/*
 * GENERATE JAMBI ULTRA STABLE CHOREOGRAPHY
 * 5 MINUTES TEST - 100% GERAK TERUS!
 * 
 * Features:
 * - Duration: 5 minutes (300 seconds)
 * - Interval: 500ms (600 steps total)
 * - 100% Moving patterns ONLY
 * - No static/diem patterns
 * - Wave, chase, fade only
 */

echo "Generating Jambi Ultra Stable Choreography...\n";
echo "Duration: 5 minutes\n";
echo "Pattern: RANDOM BURST (4 min) + WAVE/CHASE (1 min)!\n\n";

$duration = 300; // 5 minutes in seconds
$interval = 500; // milliseconds between steps
$stepsPerSecond = 1000 / $interval;
$totalSteps = ($duration * 1000) / $interval;

echo "Total steps: $totalSteps\n";
echo "Steps per second: $stepsPerSecond\n\n";

$steps = [];
$timestamp = 0;

// Generate RANDOM BURST patterns (first 4 min) + WAVE (last 1 min)
for ($i = 0; $i < $totalSteps; $i++) {
    $channels = array_fill(0, 60, 0);
    
    // Check if we're in the last minute (240-300 seconds)
    $currentSecond = ($i * $interval) / 1000;
    $isLastMinute = ($currentSecond >= 240); // Last 60 seconds
    
    if ($isLastMinute) {
        // ===== LAST 1 MINUTE: WAVE/CHASE PATTERNS =====
        $section = floor(($i - 480) / 20) % 3; // Change every 10 seconds
        
        switch ($section) {
            case 0: // WAVE LEFT TO RIGHT
                $wavePos = ($i % 30);
                $waveWidth = 10;
                for ($ch = 0; $ch < 30; $ch++) {
                    $distance = abs($ch - $wavePos);
                    if ($distance < $waveWidth) {
                        $intensity = (int)(255 * (1 - ($distance / $waveWidth)));
                        $channels[$ch] = $intensity;
                        $channels[$ch + 30] = $intensity;
                    }
                }
                break;
                
            case 1: // CHASE PATTERN
                $chasePos = ($i % 30);
                $chaseLength = 5;
                for ($ch = 0; $ch < $chaseLength; $ch++) {
                    $pos = ($chasePos + $ch) % 30;
                    $channels[$pos] = 255 - ($ch * 40);
                    $channels[$pos + 30] = 200 - ($ch * 30);
                }
                break;
                
            case 2: // DOUBLE WAVE
                $wave1Pos = ($i % 30);
                $wave2Pos = (30 - ($i % 30)) % 30;
                for ($ch = 0; $ch < 30; $ch++) {
                    $dist1 = abs($ch - $wave1Pos);
                    $dist2 = abs($ch - $wave2Pos);
                    $intensity = (int)(255 * max(0, 1 - min($dist1, $dist2) / 8));
                    $channels[$ch] = $intensity;
                    $channels[$ch + 30] = (int)($intensity * 0.8);
                }
                break;
        }
        
    } else {
        // ===== FIRST 4 MINUTES: RANDOM BURST PATTERNS =====
        
        // Seed for consistent randomness per step
        mt_srand($i * 12345);
        
        // Pattern type rotates every 30 seconds
        $patternType = floor($i / 60) % 5;
        
        switch ($patternType) {
            case 0: // RANDOM BURST (5-10 pumps at random positions)
                $numPumps = mt_rand(5, 10);
                for ($p = 0; $p < $numPumps; $p++) {
                    $pos = mt_rand(0, 29);
                    $intensity = mt_rand(180, 255);
                    $channels[$pos] = $intensity;
                }
                // Grup B different random
                $numPumps2 = mt_rand(5, 10);
                for ($p = 0; $p < $numPumps2; $p++) {
                    $pos = mt_rand(0, 29);
                    $intensity = mt_rand(180, 255);
                    $channels[$pos + 30] = $intensity;
                }
                break;
                
            case 1: // ALTERNATING RANDOM (odd/even)
                for ($ch = 0; $ch < 30; $ch++) {
                    if ($ch % 2 == ($i % 2)) {
                        $channels[$ch] = mt_rand(200, 255);
                    }
                    if ($ch % 2 != ($i % 2)) {
                        $channels[$ch + 30] = mt_rand(200, 255);
                    }
                }
                break;
                
            case 2: // CLUSTERS (groups of 3-5 pumps)
                $numClusters = mt_rand(3, 5);
                for ($c = 0; $c < $numClusters; $c++) {
                    $centerPos = mt_rand(0, 29);
                    $clusterSize = mt_rand(3, 5);
                    for ($offset = 0; $offset < $clusterSize; $offset++) {
                        $pos = ($centerPos + $offset) % 30;
                        $intensity = mt_rand(180, 255);
                        $channels[$pos] = $intensity;
                    }
                }
                // Grup B different clusters
                $numClusters2 = mt_rand(3, 5);
                for ($c = 0; $c < $numClusters2; $c++) {
                    $centerPos = mt_rand(0, 29);
                    $clusterSize = mt_rand(3, 5);
                    for ($offset = 0; $offset < $clusterSize; $offset++) {
                        $pos = ($centerPos + $offset) % 30;
                        $intensity = mt_rand(180, 255);
                        $channels[$pos + 30] = $intensity;
                    }
                }
                break;
                
            case 3: // SPARSE RANDOM (2-5 pumps only)
                $numPumps = mt_rand(2, 5);
                for ($p = 0; $p < $numPumps; $p++) {
                    $pos = mt_rand(0, 29);
                    $channels[$pos] = 255;
                }
                $numPumps2 = mt_rand(2, 5);
                for ($p = 0; $p < $numPumps2; $p++) {
                    $pos = mt_rand(0, 29);
                    $channels[$pos + 30] = 255;
                }
                break;
                
            case 4: // RANDOM FADE (varying intensities)
                $numPumps = mt_rand(8, 15);
                for ($p = 0; $p < $numPumps; $p++) {
                    $pos = mt_rand(0, 29);
                    $intensity = mt_rand(100, 255);
                    $channels[$pos] = max($channels[$pos], $intensity);
                }
                $numPumps2 = mt_rand(8, 15);
                for ($p = 0; $p < $numPumps2; $p++) {
                    $pos = mt_rand(0, 29);
                    $intensity = mt_rand(100, 255);
                    $channels[$pos + 30] = max($channels[$pos + 30], $intensity);
                }
                break;
        }
    }
    
    // Format step
    $channelStr = implode(',', $channels);
    $steps[] = "  {{$timestamp}, {{$channelStr}}}";
    
    $timestamp += $interval;
    
    // Progress
    if ($i % 100 == 0) {
        $progress = round(($i / $totalSteps) * 100);
        echo "Progress: {$progress}%\r";
    }
}

echo "\nGenerating complete!\n";
echo "Total steps: " . count($steps) . "\n\n";

// Write to file
$output = implode(",\n", $steps);
$fullCode = $output . "\n};\n\nconst int jambiShow1StepCount = " . count($steps) . ";\n";

file_put_contents('jambi_ultrastable_data.txt', $fullCode);

echo "Output written to: jambi_ultrastable_data.txt\n";
echo "Copy this data to standalone_jambi_ultrastable.ino after line:\n";
echo "const ShowStep jambiShow1Steps[] PROGMEM = {\n\n";

echo "DONE! 🎉\n";
?>
