<?php
/**
 * Generate Jambi Show 1 - NEW VERSION
 * Duration: 17:09 (1029 seconds)
 * Start choreography at 11 seconds
 * Style: Random but sequential (medium speed)
 */

$totalChannels = 60; // 30 Grup A + 30 Grup B
$duration = 1029; // 17 min 9 sec
$startTime = 11; // Mulai choreography di detik 11

$steps = [];

// Phase 1: Silent/Dark (0-11 seconds)
$steps[] = [
    'timestamp' => 0,
    'channels' => array_fill(0, $totalChannels, 0)
];

// Phase 2: Intro - Random sequential buildup (11s - 30s)
// Nyalain channel random tapi berurutan, medium speed
$currentTime = $startTime * 1000; // Convert to milliseconds
$activeChannels = [];

// Buildup: nyalain channel random satu-satu setiap 500ms (medium speed)
for ($i = 0; $i < 30; $i++) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Pilih channel random yang belum nyala
    do {
        $randomCh = rand(0, $totalChannels - 1);
    } while (in_array($randomCh, $activeChannels));
    
    $activeChannels[] = $randomCh;
    
    // Set semua active channels ke 255
    foreach ($activeChannels as $ch) {
        $channels[$ch] = 255;
    }
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channels
    ];
    
    $currentTime += 500; // 500ms interval (medium speed)
}

// Phase 3: Main choreography (30s - 1000s)
// Random patterns dengan medium speed (ganti pattern setiap 2 detik)
$endMainPhase = 1000 * 1000; // 1000 seconds
$patternInterval = 2000; // 2 detik per pattern (medium speed)

while ($currentTime < $endMainPhase) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Pattern: Nyalain 10-25 channel random (medium density)
    $numActive = rand(10, 25);
    $activeInPattern = [];
    
    for ($i = 0; $i < $numActive; $i++) {
        $randomCh = rand(0, $totalChannels - 1);
        $activeInPattern[$randomCh] = 255;
    }
    
    for ($i = 0; $i < $totalChannels; $i++) {
        $channels[$i] = isset($activeInPattern[$i]) ? 255 : 0;
    }
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channels
    ];
    
    $currentTime += $patternInterval;
}

// Phase 4: Climax (1000s - 1020s)
// Full ON semua channel
$climaxStart = 1000 * 1000;
$climaxEnd = 1020 * 1000;

$steps[] = [
    'timestamp' => $climaxStart,
    'channels' => array_fill(0, $totalChannels, 255) // Semua ON
];

// Flicker effect di climax (every 300ms)
$currentTime = $climaxStart + 300;
while ($currentTime < $climaxEnd) {
    $channels = array_fill(0, $totalChannels, 255);
    
    // Random 5-10 channel OFF untuk flicker
    for ($i = 0; $i < rand(5, 10); $i++) {
        $channels[rand(0, $totalChannels - 1)] = 0;
    }
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channels
    ];
    
    $currentTime += 300; // Fast flicker
}

// Phase 5: Outro - Fade out (1020s - 1029s)
// Turn off random channels gradually
$outroStart = 1020 * 1000;
$outroEnd = 1029 * 1000;
$currentChannels = array_fill(0, $totalChannels, 255);

$currentTime = $outroStart;
$fadeSteps = 18; // 9 seconds / 0.5s per step
$channelsPerStep = ceil($totalChannels / $fadeSteps);

for ($step = 0; $step < $fadeSteps; $step++) {
    // Turn off beberapa channel random
    for ($i = 0; $i < $channelsPerStep; $i++) {
        $randomCh = rand(0, $totalChannels - 1);
        $currentChannels[$randomCh] = 0;
    }
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $currentChannels
    ];
    
    $currentTime += 500;
}

// Final: All OFF
$steps[] = [
    'timestamp' => $outroEnd,
    'channels' => array_fill(0, $totalChannels, 0)
];

// Generate C++ array
echo "// ===== JAMBI SHOW 1 DATA (NEW - 17:09 = 1029s) =====\n";
echo "const ShowStep jambiShow1Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = implode(',', $step['channels']);
    $comma = ($index < count($steps) - 1) ? ',' : '';
    echo "  {{$step['timestamp']}, {{$channelStr}}}{$comma}\n";
}

echo "};\n\n";
echo "const int jambiShow1StepCount = sizeof(jambiShow1Steps) / sizeof(ShowStep);\n";

// Stats
echo "\n// Total steps: " . count($steps) . "\n";
echo "// Duration: 17:09 (1029 seconds)\n";
echo "// Choreography starts at: 11 seconds\n";
echo "// Style: Random sequential, medium speed\n";
