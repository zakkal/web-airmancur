 <?php
/**
 * ========================================
 * SHOW 2 CHOREOGRAPHY GENERATOR - V4 COMPLETE
 * ========================================
 * Total Duration: 3:14 (194 seconds)
 * 
 * COMPLETE IMPLEMENTATION dari SHOW2_FULL_CHOREOGRAPHY.txt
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

function setChannel(&$state, $decoder, $channel, $value = 255) {
    if ($channel >= 1 && $channel <= 16) {
        $state[($decoder - 1) * 16 + $channel - 1] = $value;
    }
}

function ts($seconds) {
    return (int)($seconds * 1000);
}

$keyframes = [];

echo "========================================\n";
echo "SHOW 2 GENERATOR - V4 COMPLETE\n";
echo "Full Implementation from Documentation\n";
echo "========================================\n\n";

// ========================================
// 00:00-00:02: SILENCE
// ========================================
$keyframes[] = [ts(0), createEmptyState()];

// ========================================
// 00:02-00:13: LONCAT BARENGAN (11 detik)
// Dec 1,2,3,4,6,7,8: Ch 1-16 ALL
// Dec 10: Ch 1-14 (Ch 15,16 OFF)
// Pattern: ON 1s, Hold 0.5s, OFF 0.5s (2s cycle)
// ========================================
echo "⏱️  Generating 00:02-00:13: LONCAT BARENGAN...\n";

$loncatDecoders = [1, 2, 3, 4, 6, 7, 8];
$time = 2.0;
$endTime = 13.0;

while ($time < $endTime) {
    // ON phase (1 second)
    $state = createEmptyState();
    foreach ($loncatDecoders as $dec) {
        setDecoder($state, $dec, 'ALL');
    }
    // Dec 10: Ch 1-14 only
    for ($ch = 1; $ch <= 14; $ch++) {
        setChannel($state, 10, $ch);
    }
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
    
    // Hold phase (0.5 second) - same state
    if ($time < $endTime) {
        $keyframes[] = [ts($time), $state];
        $time += 0.5;
    }
    
    // OFF phase (0.5 second)
    if ($time < $endTime) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 0.5;
    }
}

// ========================================
// 00:14-00:17: LONCAT SPECIAL (3 detik)
// Dec 9: Ch 10, 13, 16, 8
// Dec 11: Ch 4
// Pattern: LONCAT per detik
// ========================================
echo "⏱️  Generating 00:14-00:17: LONCAT SPECIAL...\n";

$time = 14.0;
$endTime = 17.0;

while ($time < $endTime) {
    // ON phase
    $state = createEmptyState();
    setChannel($state, 9, 10);
    setChannel($state, 9, 13);
    setChannel($state, 9, 16);
    setChannel($state, 9, 8);
    setChannel($state, 11, 4);
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
    
    // OFF phase
    if ($time < $endTime) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 0.5;
    }
}

// ========================================
// 00:18-00:21: LONCAT + FADE MIX (3 detik)
// Base: Dec 1,2,3,8,10 LONCAT
// Accent: Dec 9 (Ch 9,10,13), Dec 11 (Ch 3,4,14)
// Static: Dec 8 Ch 16
// ========================================
echo "⏱️  Generating 00:18-00:21: LONCAT + FADE MIX...\n";

$time = 18.0;
$endTime = 21.0;
$baseDecoders = [1, 2, 3, 8];

while ($time < $endTime) {
    $state = createEmptyState();
    
    // Base decoders ALL
    foreach ($baseDecoders as $dec) {
        setDecoder($state, $dec, 'ALL');
    }
    // Dec 10: Ch 2-14 only (Ch 1,15,16 OFF)
    for ($ch = 2; $ch <= 14; $ch++) {
        setChannel($state, 10, $ch);
    }
    
    // Accent channels
    setChannel($state, 9, 9);
    setChannel($state, 9, 10);
    setChannel($state, 9, 13);
    setChannel($state, 11, 3);
    setChannel($state, 11, 4);
    setChannel($state, 11, 14);
    
    // Static
    setChannel($state, 8, 16);
    
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
}

// ========================================
// 00:22-00:27: CONTINUOUS ACCUMULATIVE RUNNING (5 detik)
// Dec 4,7,6: Running bolak-balik terus, channel GA MATI!
// Mode: ACCUMULATIVE + CONTINUOUS LOOP
// Speed: 0.04s per channel
// Link: Dec 11 Ch 14 ON = Dec 8 Ch 16 ON
// ========================================
echo "⏱️  Generating 00:22-00:27: CONTINUOUS ACCUMULATIVE RUNNING...\n";

$time = 22.0;
$endTime = 27.0;
$activeChannels = [];
$direction = 'forward'; // forward or backward

while ($time < $endTime) {
    if ($direction == 'forward') {
        // Forward: Dec 4 (1→16), Dec 7 (1→16), Dec 6 (1→16)
        $decoders = [4, 7, 6];
        foreach ($decoders as $dec) {
            for ($ch = 1; $ch <= 16; $ch++) {
                $activeChannels[] = [$dec, $ch];
                
                // Build state with ALL accumulated channels
                $state = createEmptyState();
                foreach ($activeChannels as list($d, $c)) {
                    setChannel($state, $d, $c);
                }
                
                // Link: Dec 11 Ch 14 → Dec 8 Ch 16
                foreach ($activeChannels as list($d, $c)) {
                    if ($d == 11 && $c == 14) {
                        setChannel($state, 8, 16);
                    }
                }
                
                $keyframes[] = [ts($time), $state];
                $time += 0.04;
                
                if ($time >= $endTime) break 3;
            }
        }
        $direction = 'backward';
        
    } else {
        // Backward: Dec 6 (16→1), Dec 7 (16→1), Dec 4 (16→1)
        $decoders = [6, 7, 4];
        foreach ($decoders as $dec) {
            for ($ch = 16; $ch >= 1; $ch--) {
                $activeChannels[] = [$dec, $ch];
                
                // Build state with ALL accumulated channels
                $state = createEmptyState();
                foreach ($activeChannels as list($d, $c)) {
                    setChannel($state, $d, $c);
                }
                
                // Link: Dec 11 Ch 14 → Dec 8 Ch 16
                foreach ($activeChannels as list($d, $c)) {
                    if ($d == 11 && $c == 14) {
                        setChannel($state, 8, 16);
                    }
                }
                
                $keyframes[] = [ts($time), $state];
                $time += 0.04;
                
                if ($time >= $endTime) break 3;
            }
        }
        $direction = 'forward';
    }
}

// ========================================
// 00:28-00:43: LONCAT MIX (15 detik)
// Dec 1,2,3,8: LONCAT pattern (ON-OFF cycle)
// Others: Static channels
// ========================================
echo "⏱️  Generating 00:28-00:43: LONCAT MIX...\n";

$time = 28.0;
$endTime = 43.0;

while ($time < $endTime) {
    // ON phase (1 second)
    $state = createEmptyState();
    
    // Dec 1,2,3,8: LONCAT (ON)
    setDecoder($state, 1, 'ALL');
    setDecoder($state, 2, 'ALL');
    setDecoder($state, 3, 'ALL');
    setDecoder($state, 8, 'ALL');
    
    // Dec 9 specific channels (static)
    setChannel($state, 9, 1);
    setChannel($state, 9, 2);
    setChannel($state, 9, 9);
    
    // Dec 10 specific channels (static)
    setChannel($state, 10, 1);
    setChannel($state, 10, 15);
    setChannel($state, 10, 16);
    
    // Dec 11 specific channels (static)
    setChannel($state, 11, 1);
    setChannel($state, 11, 2);
    setChannel($state, 11, 3);
    setChannel($state, 11, 6);
    setChannel($state, 11, 7);
    setChannel($state, 11, 12);
    setChannel($state, 11, 13);
    
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
    
    // Hold phase (0.5 second)
    if ($time < $endTime) {
        $keyframes[] = [ts($time), $state];
        $time += 0.5;
    }
    
    // OFF phase for Dec 1,2,3,8 only (0.5 second)
    if ($time < $endTime) {
        $stateOff = createEmptyState();
        
        // Dec 9,10,11 tetap ON (static channels)
        setChannel($stateOff, 9, 1);
        setChannel($stateOff, 9, 2);
        setChannel($stateOff, 9, 9);
        setChannel($stateOff, 10, 1);
        setChannel($stateOff, 10, 15);
        setChannel($stateOff, 10, 16);
        setChannel($stateOff, 11, 1);
        setChannel($stateOff, 11, 2);
        setChannel($stateOff, 11, 3);
        setChannel($stateOff, 11, 6);
        setChannel($stateOff, 11, 7);
        setChannel($stateOff, 11, 12);
        setChannel($stateOff, 11, 13);
        
        $keyframes[] = [ts($time), $stateOff];
        $time += 0.5;
    }
}

// ========================================
// 00:53-01:00: BUILD UP (7 detik)
// Dec 1,2: LONCAT (0.5s ON, 0.5s OFF)
// At 01:00 add static channels
// ========================================
echo "⏱️  Generating 00:53-01:00: BUILD UP...\n";

$time = 53.0;
while ($time < 60.0) {
    $state = createEmptyState();
    setDecoder($state, 1, 'ALL');
    setDecoder($state, 2, 'ALL');
    $keyframes[] = [ts($time), $state];
    $time += 0.5;
    
    if ($time < 60.0) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 0.5;
    }
}

// At 01:00 add static channels
$state = createEmptyState();
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setChannel($state, 8, 16);
setChannel($state, 11, 14);
setChannel($state, 11, 15);
setChannel($state, 11, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 10, 1);
setChannel($state, 10, 2);
$keyframes[] = [ts(60), $state];

// ========================================
// 01:00-01:10: TRIPLE RUNNING SEQUENTIAL (10 detik)
// Running Mode: SEQUENTIAL (1 channel ON, others OFF)
// Group 1: Dec 4,7,6
// Group 2: Dec 1,2,3
// Group 3: Dec 8,10
// Dec 10: Ch 1→14 only (Ch 15,16 never run)
// Speed: 0.1s per channel
// ========================================
echo "⏱️  Generating 01:00-01:10: TRIPLE RUNNING SEQUENTIAL...\n";

$time = 60.0;
$endTime = 70.0;
$runningGroups = [
    [4, 7, 6],
    [1, 2, 3],
    [8, 10]
];

$channelIndex = 1;
while ($time < $endTime) {
    $state = createEmptyState();
    
    // Each group runs at same channel index
    foreach ($runningGroups as $group) {
        foreach ($group as $dec) {
            if ($dec == 10) {
                // Dec 10: Only run Ch 1-14, never Ch 15,16
                if ($channelIndex <= 14) {
                    setChannel($state, 10, $channelIndex);
                }
            } else {
                setChannel($state, $dec, $channelIndex);
            }
        }
    }
    
    $keyframes[] = [ts($time), $state];
    $time += 0.1;
    $channelIndex++;
    if ($channelIndex > 16) $channelIndex = 1;
}

// ========================================
// 01:10-01:24: STATIC MIX (14 detik)
// ========================================
echo "⏱️  Generating 01:10-01:24: STATIC MIX...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 7);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(70), $state];
$keyframes[] = [ts(84), $state];

// ========================================
// 01:24-01:25: TRANSITION (1 detik)
// Add: Dec 9 Ch 9, Dec 11 Ch 3, Dec 10 Ch 1
// ========================================
echo "⏱️  Generating 01:24-01:25: TRANSITION...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 7);
setChannel($state, 9, 9);
setChannel($state, 10, 1);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 3);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(84), $state];
$keyframes[] = [ts(85), $state];

// ========================================
// 01:25-01:35: LONCAT BLINK (10 detik)
// Dec 1,2,3,8: Ch 1-16 ALL
// Dec 10: Ch 2-14 (Ch 1,15,16 OFF)
// Pattern: ON/OFF per 2 detik
// ========================================
echo "⏱️  Generating 01:25-01:35: LONCAT BLINK...\n";

$time = 85.0;
$endTime = 95.0;
$blinkState = true;

while ($time < $endTime) {
    if ($blinkState) {
        // ON state
        $state = createEmptyState();
        setDecoder($state, 1, 'ALL');
        setDecoder($state, 2, 'ALL');
        setDecoder($state, 3, 'ALL');
        setDecoder($state, 8, 'ALL');
        // Dec 10: Ch 2-14 only
        for ($ch = 2; $ch <= 14; $ch++) {
            setChannel($state, 10, $ch);
        }
        $keyframes[] = [ts($time), $state];
    } else {
        // OFF state
        $keyframes[] = [ts($time), createEmptyState()];
    }
    
    $time += 2.0;
    $blinkState = !$blinkState;
}

// ========================================
// 01:36-03:02: LOOP (86 detik)
// Repeat dari 00:02 sampai 01:35
// ========================================
echo "⏱️  Generating 01:36-03:00: LOOP...\n";

$loopPattern = [];
foreach ($keyframes as $kf) {
    $timeInSeconds = $kf[0] / 1000;
    if ($timeInSeconds >= 2 && $timeInSeconds < 95) {
        $loopPattern[] = $kf;
    }
}

$patternDuration = 93; // 00:02 to 01:35
$loopStart = 96; // 01:36
$loopEnd = 180; // 03:00
$availableTime = $loopEnd - $loopStart;

echo "   Pattern duration: {$patternDuration}s\n";
echo "   Available time: {$availableTime}s\n";

$currentTime = $loopStart;
foreach ($loopPattern as $kf) {
    $originalTime = $kf[0] / 1000;
    $offsetTime = $originalTime - 2;
    $newTime = $currentTime + $offsetTime;
    
    if ($newTime < $loopEnd && $offsetTime <= $availableTime) {
        $keyframes[] = [ts($newTime), $kf[1]];
    }
}

// ========================================
// 03:00-03:02: FINALE ALL ON (2 detik)
// Dec 1-9,11: Ch 1-16 ALL
// Dec 10: Ch 2-14 (Ch 1,15,16 OFF)
// ========================================
echo "⏱️  Generating 03:00-03:02: FINALE...\n";

$state = createEmptyState();
for ($dec = 1; $dec <= 11; $dec++) {
    if ($dec == 10) {
        // Dec 10: Ch 2-14 only
        for ($ch = 2; $ch <= 14; $ch++) {
            setChannel($state, 10, $ch);
        }
    } else {
        setDecoder($state, $dec, 'ALL');
    }
}
$keyframes[] = [ts(180), $state];

// ========================================
// 03:02: END OFF
// ========================================
$keyframes[] = [ts(182), createEmptyState()];

// ========================================
// GENERATE OUTPUT FILE
// ========================================
echo "\n📝 Sorting and generating output...\n";

usort($keyframes, function($a, $b) {
    return $a[0] - $b[0];
});

$output = "// Auto-generated: SHOW 2 - V4 COMPLETE\n";
$output .= "// Duration: 3:02 (182 seconds)\n";
$output .= "// Complete implementation from SHOW2_FULL_CHOREOGRAPHY.txt\n";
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

echo "========================================\n";
echo "✅ SHOW 2 V4 COMPLETE!\n";
echo "========================================\n";
echo "📄 Output: $outputFile\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "⏱️  Duration: 3:02 (182 seconds)\n";
echo "\n";
echo "🎭 Sections Implemented:\n";
echo "   00:00-00:02 | SILENCE\n";
echo "   00:02-00:13 | LONCAT BARENGAN (Dec 1,2,3,4,6,7,8,10)\n";
echo "   00:14-00:17 | LONCAT SPECIAL (Dec 9,11)\n";
echo "   00:18-00:21 | LONCAT + FADE MIX\n";
echo "   00:22-00:27 | CONTINUOUS ACCUMULATIVE RUNNING\n";
echo "   00:28-00:43 | LONCAT MIX (Dec 1,2,3,8 LONCAT!)\n";
echo "   00:53-01:00 | BUILD UP\n";
echo "   01:00-01:10 | TRIPLE RUNNING SEQUENTIAL\n";
echo "   01:10-01:24 | STATIC MIX\n";
echo "   01:24-01:25 | TRANSITION\n";
echo "   01:25-01:35 | LONCAT BLINK\n";
echo "   01:36-03:00 | LOOP\n";
echo "   03:00-03:02 | FINALE ALL ON\n";
echo "   03:02       | END\n";
echo "\n";
echo "🚀 Next Steps:\n";
echo "   1. Run this script: php generate_show2_v4.php\n";
echo "   2. Upload standalone_11DECODER_16CH.ino to ESP32\n";
echo "   3. Test via /start2 endpoint\n";
echo "\n";
