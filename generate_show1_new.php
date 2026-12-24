<?php
/**
 * ========================================
 * SHOW 1 CHOREOGRAPHY GENERATOR - TANAH AIRKU
 * ========================================
 * Total Duration: 3:02 (182 seconds) - REVISED!
 * 
 * Structure:
 * - 00:00-01:04: Opening sequence (base pattern + full wall)
 * - 01:04-01:05: Curtain effect #1 (Dec 4,5,6 smooth OFF)
 * - 01:06-02:56: Looping (without curtain)
 * - 02:56-02:58: Grand finale (ALL 176 channels ON - 2 seconds) ✅ REVISED!
 * - 02:58-03:02: Curtain effect #2 (All decoders smooth OFF) ✅ REVISED!
 * 
 * Generated: 2026-12-21
 */

// Output file
$outputFile = __DIR__ . '/standalone_11DECODER_16CH/show1_data.h';

// Initialize channel state (176 channels: 11 decoders × 16 channels)
function createEmptyState() {
    return array_fill(0, 176, 0);
}

// Set decoder channels
function setDecoder(&$state, $decoder, $channels) {
    $baseIndex = ($decoder - 1) * 16;
    if (is_array($channels)) {
        foreach ($channels as $ch) {
            $state[$baseIndex + $ch - 1] = 255;
        }
    } else if ($channels === 'ALL') {
        for ($i = 0; $i < 16; $i++) {
            $state[$baseIndex + $i] = 255;
        }
    }
}

// Convert timestamp to milliseconds
function ts($seconds) {
    return $seconds * 1000;
}

// Keyframes storage
$keyframes = [];

// ========================================
// SECTION 1: OPENING SEQUENCE (00:00 - 01:04)
// ========================================

// 00:00 - Base pattern
$state = createEmptyState();
setDecoder($state, 10, [15, 16]);
setDecoder($state, 11, [1, 2, 4, 5, 6, 7]);
$keyframes[] = [ts(0), $state];

// 00:02 - Add Dec 1,2,3,8,10 ALL channels
$state = createEmptyState();
setDecoder($state, 10, [15, 16]);
setDecoder($state, 11, [1, 2, 4, 5, 6, 7]);
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setDecoder($state, 3, 'ALL');
setDecoder($state, 8, 'ALL');
$keyframes[] = [ts(2), $state];

// 00:04 - Add Dec 8 Ch16, Dec 11 Ch14
$state = createEmptyState();
setDecoder($state, 10, [15, 16]);
setDecoder($state, 11, [1, 2, 4, 5, 6, 7, 14]);
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setDecoder($state, 3, 'ALL');
setDecoder($state, 8, 'ALL');
$keyframes[] = [ts(4), $state];

// 00:07 - Add Dec 9 Ch9, Dec 11 Ch3, Dec 10 Ch1
$state = createEmptyState();
setDecoder($state, 10, [1, 15, 16]);
setDecoder($state, 11, [1, 2, 3, 4, 5, 6, 7, 14]);
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setDecoder($state, 3, 'ALL');
setDecoder($state, 8, 'ALL');
setDecoder($state, 9, [9]);
$keyframes[] = [ts(7), $state];

// 00:17 - New pattern: Dec 9 focus
$state = createEmptyState();
setDecoder($state, 9, [1, 2, 11, 12, 14, 15]);
setDecoder($state, 11, [12, 13]);
$keyframes[] = [ts(17), $state];

// 00:29 - Add more Dec 9 and Dec 11
$state = createEmptyState();
setDecoder($state, 9, [1, 2, 10, 11, 12, 14, 15, 16]);
setDecoder($state, 11, [4, 12, 13]);
$keyframes[] = [ts(29), $state];

// 00:38 - FULL WALL (Dec 1,2,3,4,5,6 ALL ON) - REVISED: 7→5
$state = createEmptyState();
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setDecoder($state, 3, 'ALL');
setDecoder($state, 4, 'ALL');
setDecoder($state, 5, 'ALL');
setDecoder($state, 6, 'ALL');
$keyframes[] = [ts(38), $state];

// 00:49 - Back to base pattern
$state = createEmptyState();
setDecoder($state, 10, [15, 16]);
setDecoder($state, 11, [1, 2, 4, 5, 6, 7]);
$keyframes[] = [ts(49), $state];

// 01:00 - Build up with Dec 4,5,6 - REVISED: 7→5
$state = createEmptyState();
setDecoder($state, 10, [15, 16]);
setDecoder($state, 11, [1, 2, 4, 5, 6, 7]);
setDecoder($state, 4, 'ALL');
setDecoder($state, 5, 'ALL');
setDecoder($state, 6, 'ALL');
$keyframes[] = [ts(60), $state];

// ========================================
// CURTAIN EFFECT #1 (01:04 - 01:05)
// Dec 4, 5, 6 OFF smooth (per channel) - REVISED: 7→5
// ========================================

// Keep base pattern (Dec 10 Ch 15,16, Dec 11 Ch 1,2,4,5,6,7)
// Turn off Dec 4,5,6 channel by channel

$curtainDecoders = [4, 5, 6];
$curtainStart = 64.0; // 01:04
$curtainDuration = 1.0; // 1 second
$totalSteps = 48; // 3 decoders × 16 channels
$stepInterval = $curtainDuration / $totalSteps;

$stepIndex = 0;
foreach ($curtainDecoders as $dec) {
    for ($ch = 16; $ch >= 1; $ch--) { // Reverse order for curtain effect
        $state = createEmptyState();
        setDecoder($state, 10, [15, 16]);
        setDecoder($state, 11, [1, 2, 4, 5, 6, 7]);
        
        // Turn ON decoders that haven't reached their turn yet
        foreach ($curtainDecoders as $checkDec) {
            if ($checkDec < $dec) {
                // This decoder already fully OFF
                continue;
            } else if ($checkDec == $dec) {
                // This decoder: turn ON channels > current ch
                for ($checkCh = 16; $checkCh > $ch; $checkCh--) {
                    setDecoder($state, $checkDec, [$checkCh]);
                }
            } else {
                // Future decoder: still fully ON
                setDecoder($state, $checkDec, 'ALL');
            }
        }
        
        $timestamp = $curtainStart + ($stepIndex * $stepInterval);
        $keyframes[] = [ts($timestamp), $state];
        $stepIndex++;
    }
}

// 01:05 - All curtain OFF, only base pattern
$state = createEmptyState();
setDecoder($state, 10, [15, 16]);
setDecoder($state, 11, [1, 2, 4, 5, 6, 7]);
$keyframes[] = [ts(65), $state];

// ========================================
// LOOPING SECTION (01:06 - 02:56)
// Loop from 00:00 to 00:59 (without curtain effect)
// ========================================

// Find keyframes from 00:00 to 00:59 (before full wall section ends)
$loopPattern = [];
foreach ($keyframes as $kf) {
    if ($kf[0] >= ts(0) && $kf[0] <= ts(59)) {
        $loopPattern[] = $kf;
    }
}

// Calculate loop parameters
$patternDuration = 59; // seconds
$loopStart = 66; // 01:06
$loopEnd = 176; // 02:56 (finale starts here)
$availableTime = $loopEnd - $loopStart; // 110 seconds
$numLoops = floor($availableTime / $patternDuration); // 1 full loop
$loopEnd = 176; // 02:56 (finale starts here - 4 seconds before 03:00)
$availableTime = $loopEnd - $loopStart; // 110 seconds
$numLoops = floor($availableTime / $patternDuration); // 1 full loop

// Add loops
$currentTime = $loopStart;
for ($loop = 0; $loop < $numLoops; $loop++) {
    foreach ($loopPattern as $kf) {
        $originalTime = $kf[0] / 1000; // Convert to seconds
        $newTime = $currentTime + $originalTime;
        
        if ($newTime < $loopEnd) {
            $keyframes[] = [ts($newTime), $kf[1]];
        }
    }
    $currentTime += $patternDuration;
}

// Add partial loop if time remains
$remainingTime = $loopEnd - $currentTime;
if ($remainingTime > 0) {
    foreach ($loopPattern as $kf) {
        $originalTime = $kf[0] / 1000;
        $newTime = $currentTime + $originalTime;
        
        if ($newTime < $loopEnd && $originalTime <= $remainingTime) {
            $keyframes[] = [ts($newTime), $kf[1]];
        }
    }
}

// ========================================
// GRAND FINALE (02:56 - 02:58)
// ALL 176 channels ON - Hold for 2 seconds (REVISED!)
// ========================================

$state = createEmptyState();
for ($dec = 1; $dec <= 11; $dec++) {
    setDecoder($state, $dec, 'ALL');
}
$keyframes[] = [ts(176), $state]; // 02:56 - ALL ON (finale starts)

// ========================================
// CURTAIN EFFECT #2 (02:58 - 03:02)
// All decoders 1-11 OFF smooth (per channel)
// REVISED: Mulai di 02:58 (lebih cepat 2 detik!)
// ========================================

$endingCurtainStart = 178.0; // 02:58 - curtain starts (REVISED: 180→178)
$endingCurtainDuration = 4.0; // 4 seconds (02:58 to 03:02)
$endingTotalSteps = 11 * 16; // 11 decoders × 16 channels
$endingStepInterval = $endingCurtainDuration / $endingTotalSteps;

$stepIndex = 0;
for ($dec = 11; $dec >= 1; $dec--) { // Reverse decoder order
    for ($ch = 16; $ch >= 1; $ch--) { // Reverse channel order
        $state = createEmptyState();
        
        // Turn ON decoders/channels that haven't been turned off yet
        for ($checkDec = 11; $checkDec >= 1; $checkDec--) {
            if ($checkDec > $dec) {
                // Future decoders: still fully OFF
                continue;
            } else if ($checkDec == $dec) {
                // Current decoder: turn ON channels > current ch
                for ($checkCh = 16; $checkCh > $ch; $checkCh--) {
                    setDecoder($state, $checkDec, [$checkCh]);
                }
            } else {
                // Past decoders: still fully ON
                setDecoder($state, $checkDec, 'ALL');
            }
        }
        
        $timestamp = $endingCurtainStart + ($stepIndex * $endingStepInterval);
        $keyframes[] = [ts($timestamp), $state];
        $stepIndex++;
    }
}

// 03:02 - Final OFF (curtain complete) - REVISED!
$state = createEmptyState();
$keyframes[] = [ts(182), $state];

// ========================================
// SORT AND GENERATE OUTPUT
// ========================================

// Sort keyframes by timestamp
usort($keyframes, function($a, $b) {
    return $a[0] - $b[0];
});

// Generate C++ code
$output = "// Auto-generated: SHOW 1 - NEW CHOREOGRAPHY (TANAH AIRKU)\n";
$output .= "// Duration: 3:02 (182 seconds) - REVISED!\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";
$output .= "const int show1StepCount = " . count($keyframes) . ";\n\n";
$output .= "const ShowStep show1Steps[] PROGMEM = {\n";

foreach ($keyframes as $i => $kf) {
    $timestamp = $kf[0];
    $channels = $kf[1];
    
    $channelStr = implode(',', $channels);
    $comma = ($i < count($keyframes) - 1) ? ',' : '';
    
    $output .= "  {{$timestamp}, {{$channelStr}}}{$comma}\n";
}

$output .= "};\n";

// Write to file
file_put_contents($outputFile, $output);

echo "✅ Show 1 generated successfully!\n";
echo "📄 Output: $outputFile\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "⏱️  Duration: 3:02 (182 seconds) - REVISED!\n";
echo "\n";
echo "🎭 Choreography structure:\n";
echo "   - Opening sequence: 00:00-01:04\n";
echo "   - Curtain effect #1: 01:04-01:05 (Dec 4,5,6) - REVISED: 7→5\n";
echo "   - Looping: 01:06-02:56 (without curtain)\n";
echo "   - Grand finale: 02:56-02:58 (ALL ON - 2 seconds) ✅ REVISED!\n";
echo "   - Curtain effect #2: 02:58-03:02 (All decoders - HALUS) ✅ REVISED!\n";
echo "\n";
echo "🚀 Next steps:\n";
echo "   1. Update firmware show1Duration = 182\n";
echo "   2. Compile and upload to ESP32\n";
