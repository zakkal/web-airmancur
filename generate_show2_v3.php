<?php
/**
 * ========================================
 * SHOW 2 CHOREOGRAPHY GENERATOR - V3 FINAL
 * ========================================
 * Total Duration: 3:14 (194 seconds)
 * 
 * EFEK:
 * - LONCAT 🦘 = Air sampai atas, hold, turun (1s ON + 0.5s hold)
 * - TEMBAK 🔫 = Air nembak cepat (0.2s ON rapid fire)
 * 
 * Structure:
 * - 00:02-00:13: LONCAT BARENGAN (hold pattern)
 * - 00:14-00:17: TEMBAK rapid fire
 * - 00:18-00:21: LONCAT + Fade-in alternating
 * - 00:22-00:27: Running per channel
 * - 00:28-00:52: Complex mix
 * - 00:53-01:00: Build up
 * - 01:00-01:10: Triple running
 * - 01:10-03:02: LOOP
 * - 03:02-03:04: FINALE ALL ON
 * - 03:04: END OFF
 * 
 * Generated: 2026-12-21
 */

$outputFile = __DIR__ . '/standalone_11DECODER_16CH/show2_data.h';

function createEmptyState() {
    return array_fill(0, 176, 0);
}

function setDecoder(&$state, $decoder, $channels) {
    $baseIndex = ($decoder - 1) * 16;
    if (is_array($channels)) {
        foreach ($channels as $ch) {
            if ($ch >= 1 && $ch <= 16) {
                $state[$baseIndex + $ch - 1] = 255;
            }
        }
    } else if ($channels === 'ALL') {
        for ($i = 0; $i < 16; $i++) {
            $state[$baseIndex + $i] = 255;
        }
    }
}

function setDec10ExcludeCh1_15_16(&$state) {
    // Dec 10: Only Ch 2-14 ON (Ch 1, 15, 16 OFF)
    for ($ch = 2; $ch <= 14; $ch++) {
        $state[(10-1) * 16 + $ch - 1] = 255;
    }
}

function setChannel(&$state, $decoder, $channel) {
    if ($channel >= 1 && $channel <= 16) {
        $state[($decoder - 1) * 16 + $channel - 1] = 255;
    }
}

function ts($seconds) {
    return (int)($seconds * 1000);
}

$keyframes = [];

echo "========================================\n";
echo "SHOW 2 GENERATOR - V3 FINAL\n";
echo "With LONCAT & TEMBAK Effects\n";
echo "========================================\n\n";

// ========================================
// 00:02-00:13: LONCAT BARENGAN
// Dec 1,2,3,4,6,7,8,10 nyala barengan
// LONCAT = ON 1s → Hold 0.5s → OFF 0.5s → Repeat
// ========================================

$loncatDecoders = [1, 2, 3, 4, 6, 7, 8];
$time = 2.0;
$endTime = 13.0;

while ($time < $endTime) {
    // ON phase (1 second)
    $state = createEmptyState();
    foreach ($loncatDecoders as $dec) {
        setDecoder($state, $dec, 'ALL');
    }
    setDec10ExcludeCh1_15_16($state);
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
    
    // Hold phase (0.5 second)
    $keyframes[] = [ts($time), $state];
    $time += 0.5;
    
    // OFF phase (0.5 second)
    if ($time < $endTime) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 0.5;
    }
}

// ========================================
// 00:14-00:17: LONCAT (air sampai atas)
// Dec 9 (Ch 10,13,16) + Dec 11 Ch 4 + Dec 9 Ch 8
// LONCAT = ON 2s per cycle
// ========================================

$time = 14.0;
$endTime = 17.0;

while ($time < $endTime) {
    // ON phase (2 seconds)
    $state = createEmptyState();
    setChannel($state, 9, 10);
    setChannel($state, 9, 13);
    setChannel($state, 9, 16);
    setChannel($state, 11, 4);
    setChannel($state, 9, 8);
    $keyframes[] = [ts($time), $state];
    $time += 2.0;
    
    // OFF phase
    if ($time < $endTime) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 0.5;
    }
}

// ========================================
// 00:18-00:21: LONCAT + FADE-IN ALTERNATING
// Base: Dec 1,2,3,8,10 ALL
// Special: LONCAT Ch1 → Fade Ch2 → LONCAT Ch2 → Fade Ch3...
// ========================================

$time = 18.0;
$endTime = 21.0;
$baseDecoders = [1, 2, 3, 8];

$channelIndex = 1;
while ($time < $endTime) {
    $state = createEmptyState();
    
    // Base decoders ALL
    foreach ($baseDecoders as $dec) {
        setDecoder($state, $dec, 'ALL');
    }
    setDec10ExcludeCh1_15_16($state);
    
    // Special channels
    setChannel($state, 9, 9);
    setChannel($state, 11, 3);
    setChannel($state, 10, 10);
    
    // Alternating: LONCAT current channel
    if ($channelIndex <= 16) {
        setChannel($state, 9, $channelIndex);
    }
    
    $keyframes[] = [ts($time), $state];
    $time += 0.5;
    
    // Fade-in next channel (simulated by holding)
    $channelIndex++;
    if ($channelIndex > 16) $channelIndex = 1;
}

// ========================================
// 00:22-00:27: ALTERNATING BOUNCE RUNNING (like 01:00-01:10)
// ========================================
// LOOP GANJIL (1,3,5...): Dec 4 → 7 → 6 (accumulate → ALL OFF)
// LOOP GENAP (2,4,6...): Dec 6 → 7 → 4 (accumulate → ALL OFF)
// Speed: 0.04s per channel
// Loop continuously until 00:27 (5 seconds)

$time = 22.0;
$endTime = 27.0; // 00:27
$cycleNum = 0;

while ($time < $endTime) {
    $cycleNum++;
    $activeChannels = [];
    
    // Determine decoder order based on cycle number
    // Odd cycles (1,3,5...): 4→7→6
    // Even cycles (2,4,6...): 6→7→4
    $decoderOrder = ($cycleNum % 2 == 1) ? [4, 7, 6] : [6, 7, 4];
    
    // ===== ACCUMULATIVE PASS =====
    foreach ($decoderOrder as $dec) {
        for ($ch = 1; $ch <= 16; $ch++) {
            // Add this channel to active list
            $activeChannels[] = [$dec, $ch];
            
            // Build state with ALL accumulated channels ON
            $state = createEmptyState();
            foreach ($activeChannels as list($d, $c)) {
                // Dec 10 special rule: Ch 1,15,16 always OFF
                if ($d == 10 && ($c == 1 || $c == 15 || $c == 16)) {
                    continue;
                }
                setChannel($state, $d, $c);
            }
            
            $keyframes[] = [ts($time), $state];
            $time += 0.04;
            
            // Check if we've reached time limit
            if ($time >= $endTime) break 3; // Break all loops
        }
    }
    
    // ===== END OF CYCLE: ALL OFF =====
    if ($time < $endTime) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 0.3; // Hold OFF 0.3 seconds
    }
    
    // Loop will alternate: next cycle uses opposite decoder order
}

// ========================================
// 00:28-00:52: COMPLEX MIX
// ========================================

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 9, 9);
setChannel($state, 11, 3);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
// Dec 10: Ch 1,15,16 always OFF! (only use specific channels, not Ch1)

$keyframes[] = [ts(28), $state];
$keyframes[] = [ts(52), $state];

// ========================================
// 00:53-01:00: BUILD UP
// ========================================

// LONCAT Dec 1,2
$time = 53.0;
while ($time < 56.0) {
    $state = createEmptyState();
    setDecoder($state, 1, 'ALL');
    setDecoder($state, 2, 'ALL');
    $keyframes[] = [ts($time), $state];
    $time += 0.5;
    
    if ($time < 56.0) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 0.5;
    }
}

// 01:00 - Add more channels
$state = createEmptyState();
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setChannel($state, 8, 16);
setChannel($state, 11, 14);
setChannel($state, 11, 15);
setChannel($state, 11, 16);
// Dec 10 Ch 1,15,16 OFF - so we don't add Dec 10 Ch 1 here
setChannel($state, 10, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(60), $state];

// ========================================
// 01:00-01:10: ACCUMULATIVE RUNNING (ALTERNATING BOUNCE PATTERN)
// ========================================
// LOOP GANJIL (1,3,5...): Dec 4 → 7 → 6 (accumulate → ALL OFF)
// LOOP GENAP (2,4,6...): Dec 6 → 7 → 4 (accumulate → ALL OFF)
// Speed: 0.04s per channel
// Loop continuously until 01:10 (70 seconds)

$time = 60.0;
$endTime = 70.0; // 01:10
$cycleNum = 0;

while ($time < $endTime) {
    $cycleNum++;
    $activeChannels = [];
    
    // Determine decoder order based on cycle number
    // Odd cycles (1,3,5...): 4→7→6
    // Even cycles (2,4,6...): 6→7→4
    $decoderOrder = ($cycleNum % 2 == 1) ? [4, 7, 6] : [6, 7, 4];
    
    // ===== ACCUMULATIVE PASS =====
    foreach ($decoderOrder as $dec) {
        for ($ch = 1; $ch <= 16; $ch++) {
            // Add this channel to active list
            $activeChannels[] = [$dec, $ch];
            
            // Build state with ALL accumulated channels ON
            $state = createEmptyState();
            foreach ($activeChannels as list($d, $c)) {
                // Dec 10 special rule: Ch 1,15,16 always OFF
                if ($d == 10 && ($c == 1 || $c == 15 || $c == 16)) {
                    continue;
                }
                setChannel($state, $d, $c);
            }
            
            $keyframes[] = [ts($time), $state];
            $time += 0.04;
            
            // Check if we've reached time limit
            if ($time >= $endTime) break 3; // Break all loops
        }
    }
    
    // ===== END OF CYCLE: ALL OFF =====
    if ($time < $endTime) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 0.3; // Hold OFF 0.3 seconds (biar keliatan mati)
    }
    
    // Loop will alternate: next cycle uses opposite decoder order
}

// Final OFF at 01:10
$keyframes[] = [ts(70), createEmptyState()];

// ========================================
// 01:10-03:02: LOOP
// ========================================

$loopPattern = [];
foreach ($keyframes as $kf) {
    $timeInSeconds = $kf[0] / 1000;
    if ($timeInSeconds >= 2 && $timeInSeconds <= 70) {
        $loopPattern[] = $kf;
    }
}

$patternDuration = 68;
$loopStart = 70;
$loopEnd = 182;
$availableTime = $loopEnd - $loopStart;
$numFullLoops = floor($availableTime / $patternDuration);

echo "🔄 Loop info:\n";
echo "   Pattern: {$patternDuration}s (00:02-01:10)\n";
echo "   Loop period: 01:10-03:02 ({$availableTime}s)\n";
echo "   Full loops: $numFullLoops\n\n";

$currentTime = $loopStart;
for ($loop = 0; $loop < $numFullLoops; $loop++) {
    foreach ($loopPattern as $kf) {
        $originalTime = $kf[0] / 1000;
        $offsetTime = $originalTime - 2;
        $newTime = $currentTime + $offsetTime;
        
        if ($newTime < $loopEnd) {
            $keyframes[] = [ts($newTime), $kf[1]];
        }
    }
    $currentTime += $patternDuration;
}

// Partial loop
$remainingTime = $loopEnd - $currentTime;
if ($remainingTime > 0) {
    foreach ($loopPattern as $kf) {
        $originalTime = $kf[0] / 1000;
        $offsetTime = $originalTime - 2;
        $newTime = $currentTime + $offsetTime;
        
        if ($newTime < $loopEnd && $offsetTime <= $remainingTime) {
            $keyframes[] = [ts($newTime), $kf[1]];
        }
    }
}

// ========================================
// 03:02-03:04: FINALE ALL ON
// EXCEPT Dec 10 Ch 15,16 (always OFF!)
// ========================================

$state = createEmptyState();
for ($dec = 1; $dec <= 11; $dec++) {
    if ($dec == 10) {
        // Dec 10: Ch 2-14 only (Ch 1,15,16 OFF)
        for ($ch = 2; $ch <= 14; $ch++) {
            setChannel($state, 10, $ch);
        }
    } else {
        setDecoder($state, $dec, 'ALL');
    }
}
$keyframes[] = [ts(182), $state];

// ========================================
// 03:04: END OFF
// ========================================

$keyframes[] = [ts(194), createEmptyState()];

// ========================================
// GENERATE OUTPUT
// ========================================

usort($keyframes, function($a, $b) {
    return $a[0] - $b[0];
});

$output = "// Auto-generated: SHOW 2 - V3 FINAL\n";
$output .= "// Duration: 3:14 (194 seconds)\n";
$output .= "// Effects: LONCAT (hold) + TEMBAK (rapid fire)\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";
$output .= "const int show2StepCount = " . count($keyframes) . ";\n\n";
$output .= "const ShowStep show2Steps[] PROGMEM = {\n";

foreach ($keyframes as $i => $kf) {
    $timestamp = $kf[0];
    $channels = $kf[1];
    
    $channelStr = implode(',', $channels);
    $comma = ($i < count($keyframes) - 1) ? ',' : '';
    
    $output .= "  {{$timestamp}, {{$channelStr}}}{$comma}\n";
}

$output .= "};\n";

file_put_contents($outputFile, $output);

echo "✅ Show 2 V3 generated successfully!\n";
echo "📄 Output: $outputFile\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "⏱️  Duration: 3:14 (194 seconds)\n";
echo "\n";
echo "🎭 Effects:\n";
echo "   🦘 LONCAT: 00:02-00:13 (hold pattern)\n";
echo "   🔫 TEMBAK: 00:14-00:17 (rapid fire)\n";
echo "   🌊 LONCAT+Fade: 00:18-00:21\n";
echo "   🏃 Running: 00:22-00:27\n";
echo "   🎪 Mix: 00:28-00:52\n";
echo "   🚀 Build: 00:53-01:00\n";
echo "   ⚡ Triple Running: 01:00-01:10\n";
echo "   🔄 LOOP: 01:10-03:02\n";
echo "   🎆 FINALE: 03:02-03:04\n";
echo "   ⚫ END: 03:04\n";
echo "\n";
echo "🚀 Next: Upload to ESP32!\n";
