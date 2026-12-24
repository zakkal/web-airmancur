<?php
/**
 * GENERATE JAMBI CHOREOGRAPHY - 2 DECODER VERSION
 * 
 * Setup: 2 Decoders (30 channels), Hardware Mirror
 * - Decoder 1 & 3: Address 1 (Auto mirror!)
 * - Decoder 2 & 4: Address 31 (Auto mirror!)
 * 
 * Mix: 60% Random Burst (ngacak) + 40% Wave/Chase (jalan CEPAT!)
 * Duration: 17:09 (1029 seconds)
 * Speed: CEPAT! (2.5x for wave/chase)
 */

// Settings
$duration = 1029; // 17 minutes 9 seconds
$interval = 400; // milliseconds (2.5 steps per second)
$totalSteps = floor(($duration * 1000) / $interval);

// 2 Groups (30 channels total)
$groupA = 15; // Decoder 1 (address 1)
$groupB = 15; // Decoder 2 (address 31)
$totalChannels = 30;

echo "Generating Jambi Choreography - 2 Decoder Version\n";
echo "Duration: {$duration}s | Steps: {$totalSteps} | Interval: {$interval}ms\n";
echo "Channels: {$totalChannels} (2 decoders x 15)\n";
echo "Mix: 60% random burst + 40% wave/chase (CEPAT!)\n\n";

$steps = [];

// Pattern counters
$randomCount = 0;
$waveCount = 0;

// Generate steps
for ($i = 0; $i < $totalSteps; $i++) {
    $timestamp = $i * $interval;
    $channels = array_fill(0, $totalChannels, 0);
    
    // Determine pattern (60% random, 40% wave)
    $isRandom = (rand(1, 100) <= 60);
    
    if ($isRandom) {
        // RANDOM BURST PATTERNS (60%)
        $randomCount++;
        $pattern = rand(1, 3);
        
        if ($pattern == 1) {
            // Random burst - high intensity ngacak
            $numActive = rand(5, 12);
            $positions = array_rand(array_fill(0, $totalChannels, 0), $numActive);
            foreach ((array)$positions as $pos) {
                $channels[$pos] = rand(180, 255);
            }
        }
        elseif ($pattern == 2) {
            // Random sparse - tipis
            $numActive = rand(3, 7);
            $positions = array_rand(array_fill(0, $totalChannels, 0), $numActive);
            foreach ((array)$positions as $pos) {
                $channels[$pos] = rand(200, 255);
            }
        }
        else {
            // Random cluster - kelompok
            $start = rand(0, $totalChannels - 6);
            $length = rand(4, 8);
            for ($j = 0; $j < $length && ($start + $j) < $totalChannels; $j++) {
                $channels[$start + $j] = rand(190, 255);
            }
        }
    }
    else {
        // WAVE/CHASE PATTERNS (40%) - CEPAT!
        $waveCount++;
        $pattern = ($waveCount % 4) + 1;
        
        // CEPAT! 2.5x speed (progress faster)
        $progress = ($i * 2.5) % $totalChannels;
        
        if ($pattern == 1) {
            // Wave left to right - CEPAT!
            $waveWidth = 7;
            $center = floor($progress);
            for ($j = 0; $j < $totalChannels; $j++) {
                $distance = abs($j - $center);
                if ($distance < $waveWidth) {
                    $intensity = 255 - ($distance * 25);
                    $channels[$j] = max(180, min(255, $intensity));
                }
            }
        }
        elseif ($pattern == 2) {
            // Chase sequence - jalan kejar-kejaran CEPAT!
            $chaseLength = 5;
            for ($j = 0; $j < $chaseLength; $j++) {
                $pos = (floor($progress) + $j) % $totalChannels;
                $channels[$pos] = 255 - ($j * 15);
            }
        }
        elseif ($pattern == 3) {
            // Wave from center out - CEPAT!
            $center = floor($totalChannels / 2);
            $wavePos = floor($progress / 2);
            
            $left = $center - $wavePos;
            $right = $center + $wavePos;
            
            if ($left >= 0 && $left < $totalChannels) $channels[$left] = 255;
            if ($right >= 0 && $right < $totalChannels) $channels[$right] = 255;
            
            // Trail
            for ($j = 1; $j <= 2; $j++) {
                if ($left - $j >= 0) $channels[$left - $j] = 255 - ($j * 40);
                if ($right + $j < $totalChannels) $channels[$right + $j] = 255 - ($j * 40);
            }
        }
        else {
            // Double wave - 2 wave berlawanan CEPAT!
            $waveWidth = 5;
            $wave1 = floor($progress);
            $wave2 = floor($totalChannels - $progress - 1);
            
            for ($j = 0; $j < $totalChannels; $j++) {
                $dist1 = abs($j - $wave1);
                $dist2 = abs($j - $wave2);
                $minDist = min($dist1, $dist2);
                
                if ($minDist < $waveWidth) {
                    $intensity = 255 - ($minDist * 30);
                    $channels[$j] = max(180, min(255, $intensity));
                }
            }
        }
    }
    
    $steps[] = [
        'timestamp' => $timestamp,
        'channels' => $channels
    ];
}

echo "Generated {$totalSteps} steps\n";
echo "Random patterns: {$randomCount} (" . round(($randomCount/$totalSteps)*100, 1) . "%)\n";
echo "Wave patterns: {$waveCount} (" . round(($waveCount/$totalSteps)*100, 1) . "%)\n\n";

// Output as Arduino code
$output = "// JAMBI 2-DECODER CHOREOGRAPHY DATA\n";
$output .= "// Duration: {$duration}s | Steps: {$totalSteps} | Interval: {$interval}ms\n";
$output .= "// Mix: 60% random burst (ngacak) + 40% wave/chase (jalan CEPAT!)\n";
$output .= "// Speed: CEPAT! (2.5x for wave/chase)\n";
$output .= "// Hardware: 2 decoders (30 channels), address samain untuk mirror!\n\n";

$output .= "const int jambiShow1StepCount = {$totalSteps};\n\n";
$output .= "const ShowStep jambiShow1Steps[] PROGMEM = {\n";

foreach ($steps as $idx => $step) {
    $channelStr = implode(',', $step['channels']);
    $comma = ($idx < count($steps) - 1) ? ',' : '';
    $output .= "  {{$step['timestamp']}, {{$channelStr}}}{$comma}\n";
}

$output .= "};\n";

// Save to file
file_put_contents('jambi_2decoder_data.txt', $output);

echo "✅ Saved to: jambi_2decoder_data.txt\n";
echo "✅ File size: " . number_format(strlen($output)) . " bytes\n";
echo "✅ Ready to copy into .ino file!\n\n";

echo "HARDWARE SETUP:\n";
echo "- Decoder 1 & 3: Set address 1 (DIP switch 1 ON, sisanya OFF)\n";
echo "- Decoder 2 & 4: Set address 31 (DIP switch 1,3,4,5 ON, sisanya OFF)\n";
echo "- AUTO MIRROR! (hardware level)\n";
?>
