<?php

/**
 * JAMBI SHOW 1 CHOREOGRAPHY GENERATOR
 * Duration: 20:26 (1226 seconds = 1,226,000ms)
 * Channels: 60 (30 Grup A + 30 Grup B)
 * Pattern: Medium speed with varied patterns (random, wave, chase)
 */

$steps = [];
$currentTime = 0;
$duration = 1226000; // 20:26

// Helper: Create channel state array
function createChannels($decoder1 = [], $decoder2 = []) {
    $channels = array_merge(
        array_pad($decoder1, 30, 0),
        array_pad($decoder2, 30, 0)
    );
    return array_slice($channels, 0, 60);
}

// Helper: Wave pattern (1->30 accumulative)
function wavePattern($start, $end, $value = 255) {
    $result = [];
    for ($i = $start; $i <= $end; $i++) {
        $result[$i] = $value;
    }
    return $result;
}

echo "Generating Jambi Show 1 choreography...\n";

// PHASE 1: Intro - Gradual buildup (0-60s)
echo "Phase 1: Intro (0-60s)\n";
// Start with all OFF
$steps[] = ['time' => 0, 'channels' => createChannels()];

// Wave buildup Grup A (1->30)
for ($i = 0; $i < 30; $i++) {
    $decoder1 = wavePattern(0, $i);
    $steps[] = [
        'time' => 1000 + ($i * 1000),
        'channels' => createChannels($decoder1)
    ];
}

// Wave buildup Grup B (31->60)
for ($i = 0; $i < 30; $i++) {
    $decoder1 = wavePattern(0, 29); // Keep A full
    $decoder2 = wavePattern(0, $i);
    $steps[] = [
        'time' => 31000 + ($i * 1000),
        'channels' => createChannels($decoder1, $decoder2)
    ];
}

$currentTime = 61000;

// PHASE 2: Main choreography - Random patterns (60s - 1180s = ~19 minutes)
echo "Phase 2: Main choreography (60s-1180s)\n";
$phaseEnd = 1180000;

while ($currentTime < $phaseEnd) {
    // Random pattern type every 10 seconds
    $patternType = rand(1, 4);
    
    switch ($patternType) {
        case 1: // Random flicker
            $decoder1 = [];
            $decoder2 = [];
            for ($i = 0; $i < 30; $i++) {
                $decoder1[$i] = (rand(0, 1) == 1) ? 255 : 0;
                $decoder2[$i] = (rand(0, 1) == 1) ? 255 : 0;
            }
            break;
            
        case 2: // Wave forward (1->30, 31->60)
            $offset = ($currentTime % 30000) / 1000;
            $decoder1 = wavePattern(0, min(29, $offset));
            $decoder2 = wavePattern(0, min(29, max(0, $offset - 15)));
            break;
            
        case 3: // Wave backward (30->1, 60->31)
            $offset = 29 - (($currentTime % 30000) / 1000);
            $decoder1 = wavePattern(max(0, $offset), 29);
            $decoder2 = wavePattern(max(0, $offset - 15), 29);
            break;
            
        case 4: // Alternating groups
            if (($currentTime / 2000) % 2 == 0) {
                $decoder1 = array_fill(0, 30, 255);
                $decoder2 = array_fill(0, 30, 0);
            } else {
                $decoder1 = array_fill(0, 30, 0);
                $decoder2 = array_fill(0, 30, 255);
            }
            break;
    }
    
    $steps[] = [
        'time' => $currentTime,
        'channels' => createChannels($decoder1, $decoder2)
    ];
    
    $currentTime += 2000; // Change pattern every 2 seconds
}

// PHASE 3: Build to climax (1180s - 1210s = 30s)
echo "Phase 3: Climax (1180s-1210s)\n";
for ($i = 0; $i < 15; $i++) {
    // Fast alternating all ON/OFF
    $value = ($i % 2 == 0) ? 255 : 0;
    $steps[] = [
        'time' => 1180000 + ($i * 1000),
        'channels' => createChannels(
            array_fill(0, 30, $value),
            array_fill(0, 30, $value)
        )
    ];
}

// All ON for 15 seconds
$steps[] = [
    'time' => 1195000,
    'channels' => createChannels(
        array_fill(0, 30, 255),
        array_fill(0, 30, 255)
    )
];

// PHASE 4: Outro - Fade out (1210s - 1226s = 16s)
echo "Phase 4: Outro (1210s-1226s)\n";
// Wave fadeout Grup B first (60->31)
for ($i = 29; $i >= 0; $i--) {
    $decoder1 = array_fill(0, 30, 255); // Keep A full
    $decoder2 = wavePattern(0, $i);
    $steps[] = [
        'time' => 1210000 + ((29 - $i) * 250),
        'channels' => createChannels($decoder1, $decoder2)
    ];
}

// Wave fadeout Grup A (30->1)
for ($i = 29; $i >= 0; $i--) {
    $decoder1 = wavePattern(0, $i);
    $steps[] = [
        'time' => 1217500 + ((29 - $i) * 250),
        'channels' => createChannels($decoder1)
    ];
}

// Final: All OFF
$steps[] = [
    'time' => 1226000,
    'channels' => createChannels()
];

// Sort by time
usort($steps, function($a, $b) {
    return $a['time'] - $b['time'];
});

// Generate Arduino format
echo "\nGenerating Arduino code...\n";
$output = "// ===== JAMBI SHOW 1 DATA (001.mp3, 20:26 = 1226s) =====\n";
$output .= "const ShowStep jambiShow1Steps[] PROGMEM = {\n";

foreach ($steps as $step) {
    $channelStr = implode(',', $step['channels']);
    $output .= "  {{$step['time']}, {{$channelStr}}},\n";
}

$output .= "};\n";
$output .= "const int jambiShow1StepCount = sizeof(jambiShow1Steps) / sizeof(ShowStep);\n";

// Save to file
file_put_contents('jambi_show1_data.txt', $output);

echo "\nDone!\n";
echo "Total steps: " . count($steps) . "\n";
echo "Duration: 1226 seconds (20:26)\n";
echo "Saved to: jambi_show1_data.txt\n";
