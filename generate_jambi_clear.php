<?php
/**
 * Generate Jambi Show 1 - CLEAR & STRUCTURED VERSION
 * Duration: 17:09 (1029 seconds)
 * Start at: 11 seconds
 * Style: Clear, structured patterns that are easy to see
 */

$totalChannels = 60; // 30 Grup A + 30 Grup B
$duration = 1029;
$startTime = 11;

$steps = [];

// Phase 1: Silent (0-11s)
$steps[] = [
    'timestamp' => 0,
    'channels' => array_fill(0, $totalChannels, 0)
];

// Phase 2: Intro - Sequential Wave (11s - 71s)
// Nyalain berurutan 1-60, jelas dan smooth
$currentTime = $startTime * 1000;
for ($i = 0; $i <= $totalChannels; $i++) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Nyalain channel 0 sampai i
    for ($j = 0; $j < $i; $j++) {
        $channels[$j] = 255;
    }
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channels
    ];
    
    $currentTime += 1000; // 1 detik per channel (clear & smooth)
}

// Phase 3: Main Choreography (71s - 950s)
// Pattern yang jelas dan terstruktur
$patterns = [
    // Pattern 1: Grup A ON, Grup B OFF
    'grupA' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 0; $i < 30; $i++) $ch[$i] = 255; // Grup A ON
        return $ch;
    },
    
    // Pattern 2: Grup B ON, Grup A OFF
    'grupB' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 30; $i < 60; $i++) $ch[$i] = 255; // Grup B ON
        return $ch;
    },
    
    // Pattern 3: Alternating (channel 1,3,5,7... ON)
    'alternating' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 0; $i < 60; $i += 2) $ch[$i] = 255;
        return $ch;
    },
    
    // Pattern 4: Alternating opposite
    'alternating2' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 1; $i < 60; $i += 2) $ch[$i] = 255;
        return $ch;
    },
    
    // Pattern 5: First half
    'firstHalf' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 0; $i < 30; $i++) $ch[$i] = 255;
        return $ch;
    },
    
    // Pattern 6: Second half
    'secondHalf' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 30; $i < 60; $i++) $ch[$i] = 255;
        return $ch;
    },
    
    // Pattern 7: Thirds
    'thirds1' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 0; $i < 20; $i++) $ch[$i] = 255;
        for ($i = 40; $i < 60; $i++) $ch[$i] = 255;
        return $ch;
    },
    
    // Pattern 8: Middle third
    'thirds2' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 20; $i < 40; $i++) $ch[$i] = 255;
        return $ch;
    },
    
    // Pattern 9: Every 3rd channel
    'every3' => function() {
        $ch = array_fill(0, 60, 0);
        for ($i = 0; $i < 60; $i += 3) $ch[$i] = 255;
        return $ch;
    },
    
    // Pattern 10: All ON
    'allOn' => function() {
        return array_fill(0, 60, 255);
    },
];

$patternKeys = array_keys($patterns);
$patternIndex = 0;
$patternDuration = 3000; // 3 detik per pattern (medium speed)

while ($currentTime < 950000) {
    $patternKey = $patternKeys[$patternIndex % count($patternKeys)];
    $channels = $patterns[$patternKey]();
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channels
    ];
    
    $currentTime += $patternDuration;
    $patternIndex++;
}

// Phase 4: Chase Effect (950s - 1000s)
// Chase berurutan cepat
for ($round = 0; $round < 10; $round++) {
    for ($start = 0; $start < 60; $start += 10) {
        $channels = array_fill(0, 60, 0);
        for ($i = $start; $i < min($start + 10, 60); $i++) {
            $channels[$i] = 255;
        }
        
        $steps[] = [
            'timestamp' => $currentTime,
            'channels' => $channels
        ];
        
        $currentTime += 500; // 0.5 detik per chase step
    }
}

// Phase 5: Climax - Flash All (1000s - 1020s)
for ($i = 0; $i < 20; $i++) {
    $allOn = ($i % 2 == 0);
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => array_fill(0, 60, $allOn ? 255 : 0)
    ];
    $currentTime += 1000; // 1 detik ON/OFF
}

// Phase 6: Outro - Fade berurutan (1020s - 1029s)
for ($i = 60; $i >= 0; $i--) {
    $channels = array_fill(0, 60, 0);
    for ($j = 0; $j < $i; $j++) {
        $channels[$j] = 255;
    }
    
    $steps[] = [
        'timestamp' => $currentTime,
        'channels' => $channels
    ];
    
    $currentTime += 150; // 150ms per step
    
    if ($currentTime >= 1029000) break;
}

// Final: All OFF
$steps[] = [
    'timestamp' => 1029000,
    'channels' => array_fill(0, 60, 0)
];

// Generate output
echo "// ===== JAMBI SHOW 1 DATA (CLEAR STRUCTURED - 17:09 = 1029s) =====\n";
echo "const ShowStep jambiShow1Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = implode(',', $step['channels']);
    $comma = ($index < count($steps) - 1) ? ',' : '';
    echo "  {{$step['timestamp']}, {{$channelStr}}}{$comma}\n";
}

echo "};\n\n";
echo "const int jambiShow1StepCount = sizeof(jambiShow1Steps) / sizeof(ShowStep);\n";

echo "\n// Total steps: " . count($steps) . "\n";
echo "// Duration: 17:09 (1029 seconds)\n";
echo "// Style: Clear structured patterns\n";
