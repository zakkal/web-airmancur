<?php
/**
 * SHOW 4 GENERATOR - 003.mp3 (2:14 = 134s)
 * 
 * Choreography:
 * - 0-7s: All OFF
 * - 7-24s: Random sequence accumulative (channels keep adding)
 * - 24-124s: Continue random until all 30 ON
 * - 124-129s: Sequential ACCUMULATIVE 1-30 (1, 1+2, 1+2+3, ... 1-30)
 * - 129-134s: Sequential ACCUMULATIVE 30-1 (30-1, 30-2, 30-3, ... 30-30)
 */

// Generate random sequence of channels (1-30) tanpa repeat
function generateRandomSequence() {
    $channels = range(1, 30);
    shuffle($channels);
    return $channels;
}

$steps = [];

// PHASE 1: 0-7s - All OFF
$steps[] = [0, array_fill(0, 30, 0)];

// PHASE 2 & 3: 7-124s - Random accumulative fill
$randomSeq = generateRandomSequence();
$currentChannels = array_fill(0, 30, 0);
$seqIndex = 0;

// 7-24s: Slower pace (500ms per new channel)
for ($t = 7000; $t < 24000 && $seqIndex < count($randomSeq); $t += 500) {
    $ch = $randomSeq[$seqIndex];
    $currentChannels[$ch - 1] = 255;
    $seqIndex++;
    $steps[] = [$t, $currentChannels];
}

// 24-124s: Faster pace (100ms per new channel) until all ON
$lastStepTime = 24000;
for ($t = 24000; $t < 124000 && $seqIndex < count($randomSeq); $t += 100) {
    $ch = $randomSeq[$seqIndex];
    $currentChannels[$ch - 1] = 255;
    $seqIndex++;
    $steps[] = [$t, $currentChannels];
    $lastStepTime = $t;
}

// After all channels ON, create slower flicker effect until 124s
// Random pattern every 2 seconds to keep it interesting but not too heavy
for ($t = $lastStepTime + 2000; $t < 123000; $t += 2000) {
    $flickerChannels = array_fill(0, 30, 255); // Start with all ON
    // Randomly turn OFF 3-8 channels
    $numOff = rand(3, 8);
    $offChannels = array_rand(array_flip(range(0, 29)), $numOff);
    foreach ((array)$offChannels as $ch) {
        $flickerChannels[$ch] = 0;
    }
    $steps[] = [$t, $flickerChannels];
}

// Make sure all are ON before finale
$allOn = array_fill(0, 30, 255);
$steps[] = [123000, $allOn];

// PHASE 4: 124-129s - Sequential ACCUMULATIVE 1→30
// 5 seconds / 30 channels = 166ms per step
$interval = 166;
for ($i = 1; $i <= 30; $i++) {
    $t = 124000 + ($i - 1) * $interval;
    $accumulativeChannels = array_fill(0, 30, 0);
    // Turn ON from 1 to current $i
    for ($j = 1; $j <= $i; $j++) {
        $accumulativeChannels[$j - 1] = 255;
    }
    $steps[] = [$t, $accumulativeChannels];
}

// PHASE 5: 129-134s - Sequential ACCUMULATIVE 30→1 (reverse)
// 5 seconds / 30 channels = 166ms per step
for ($i = 30; $i >= 1; $i--) {
    $t = 129000 + (30 - $i) * $interval;
    $accumulativeChannels = array_fill(0, 30, 0);
    // Turn ON from $i to 30
    for ($j = $i; $j <= 30; $j++) {
        $accumulativeChannels[$j - 1] = 255;
    }
    $steps[] = [$t, $accumulativeChannels];
}

// End - All OFF
$steps[] = [134000, array_fill(0, 30, 0)];

// Sort by timestamp
usort($steps, function($a, $b) {
    return $a[0] <=> $b[0];
});

// Generate C++ code
echo "// ===== SHOW 4 DATA (003.mp3, 2:14 = 134s) =====\n";
echo "const ShowStep show4Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $time = $step[0];
    $channels = $step[1];
    
    $channelStr = implode(',', $channels);
    echo "  {{$time}, {{$channelStr}}}";
    
    if ($index < count($steps) - 1) {
        echo ",\n";
    } else {
        echo "\n";
    }
}

echo "};\n";
echo "const int show4StepCount = sizeof(show4Steps) / sizeof(ShowStep);\n";

echo "\n// Total steps: " . count($steps) . "\n";
echo "// Duration: 134s (2:14)\n";
echo "// Phase 1 (0-7s): Silent intro\n";
echo "// Phase 2 (7-24s): Random accumulative slow\n";
echo "// Phase 3 (24-124s): Random accumulative fast\n";
echo "// Phase 4 (124-129s): Sequential accumulative 1->30\n";
echo "// Phase 5 (129-134s): Sequential accumulative 30->1\n";
