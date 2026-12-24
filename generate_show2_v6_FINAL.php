<?php
/**
 * ========================================
 * SHOW 2 CHOREOGRAPHY GENERATOR - V6 FINAL
 * ========================================
 * Total Duration: 3:04 (184 seconds)
 * 
 * REVISI V6:
 * 1. Decoder 7 → Decoder 5 (semua section)
 * 2. Section 00:28-00:52: LONCAT + Static Accent
 * 3. LONCAT timing lebih santai (1s ON, 1s OFF)
 * 4. Dec 3 ditambah di section 00:53-01:00
 * 5. LINKING: Dec 1,2,3 → Dec 8 & Dec 10 ikut nyala
 * 6. LINKING: Dec 11 Ch 14 → Dec 8 Ch 16 ikut nyala
 * 7. Dec 11 Ch 11 (bukan Ch 4) di section 00:14-00:17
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
echo "SHOW 2 GENERATOR - V6 FINAL\n";
echo "All Revisions Applied!\n";
echo "========================================\n\n";

// ========================================
// 00:00-00:02: SILENCE
// ========================================
$keyframes[] = [ts(0), createEmptyState()];

// ========================================
// 00:02-00:13: LONCAT BARENGAN (11 detik)
// Dec 1,2,3,4,5,6: Ch 1-16 ALL
// Dec 8, 10: Follow Dec 1,2,3 (LINKING!)
// Dec 10: Ch 2-14 (Ch 1,15,16 OFF)
// Pattern: ON 1s, Hold 0.5s, OFF 0.5s (2s cycle)
// ========================================
echo "⏱️  Generating 00:02-00:13: LONCAT BARENGAN...\n";

$loncatDecoders = [1, 2, 3, 4, 5, 6];
$time = 2.0;
$endTime = 13.0;

while ($time < $endTime) {
    // ON phase (1 second)
    $state = createEmptyState();
    foreach ($loncatDecoders as $dec) {
        setDecoder($state, $dec, 'ALL');
    }
    
    // LINKING: Dec 8 & 10 follow Dec 1,2,3
    setDecoder($state, 8, 'ALL');
    for ($ch = 2; $ch <= 14; $ch++) {
        setChannel($state, 10, $ch);
    }
    
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
    
    // Hold phase (0.5 second)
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
// Dec 9: Ch 8, 10, 13, 16
// Dec 11: Ch 11 (REVISED!)
// Pattern: LONCAT 2 detik cycle
// ========================================
echo "⏱️  Generating 00:14-00:17: LONCAT SPECIAL...\n";

$time = 14.0;
$state = createEmptyState();
setChannel($state, 9, 8);
setChannel($state, 9, 10);
setChannel($state, 9, 13);
setChannel($state, 9, 16);
setChannel($state, 11, 11); // REVISED: Ch 4 → Ch 11!
$keyframes[] = [ts($time), $state];
$keyframes[] = [ts(15), createEmptyState()];
$keyframes[] = [ts(15.5), $state];

// ========================================
// 00:18-00:21: LONCAT + FADE MIX (3 detik)
// Base: Dec 1,2,3 LONCAT + Dec 8,10 follow
// Accent: Dec 9 (Ch 10,13), Dec 11 (Ch 4,14)
// LINKING: Dec 8 Ch 16 follow Dec 11 Ch 14
// ========================================
echo "⏱️  Generating 00:18-00:21: LONCAT + FADE...\n";

$time = 18.0;
$baseDecoders = [1, 2, 3];

while ($time < 21.0) {
    $state = createEmptyState();
    
    // Base decoders ALL
    foreach ($baseDecoders as $dec) {
        setDecoder($state, $dec, 'ALL');
    }
    
    // LINKING: Dec 8 & 10 follow Dec 1,2,3
    setDecoder($state, 8, 'ALL');
    for ($ch = 2; $ch <= 14; $ch++) {
        setChannel($state, 10, $ch);
    }
    
    // Accent channels
    setChannel($state, 9, 10);
    setChannel($state, 9, 13);
    setChannel($state, 11, 4);
    setChannel($state, 11, 14);
    
    // LINKING: Dec 8 Ch 16 follow Dec 11 Ch 14
    setChannel($state, 8, 16);
    
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
}

// ========================================
// 00:22-00:27: ALTERNATING BOUNCE RUNNING (5 detik)
// Dec 4,5,6: Accumulative running dengan alternating bounce
// Mode: ACCUMULATIVE (channel never OFF until end of cycle)
// Speed: 0.04s per channel
// ========================================
echo "⏱️  Generating 00:22-00:27: ALTERNATING BOUNCE RUNNING (Dec 4→5→6)...\n";

$time = 22.0;
$endTime = 27.0;
$cycleType = 'forward';

while ($time < $endTime) {
    $activeChannels = [];
    
    if ($cycleType == 'forward') {
        $decoders = [4, 5, 6];
    } else {
        $decoders = [6, 5, 4];
    }
    
    foreach ($decoders as $dec) {
        for ($ch = 1; $ch <= 16; $ch++) {
            $activeChannels[] = [$dec, $ch];
            
            $state = createEmptyState();
            foreach ($activeChannels as list($d, $c)) {
                setChannel($state, $d, $c);
            }
            
            $keyframes[] = [ts($time), $state];
            $time += 0.04;
            
            if ($time >= $endTime) break 3;
        }
    }
    
    // Mati barengan
    $keyframes[] = [ts($time), createEmptyState()];
    $time += 0.3;
    
    $cycleType = ($cycleType == 'forward') ? 'backward' : 'forward';
    
    if ($time >= $endTime) break;
}

// ========================================
// 00:28-00:52: LONCAT + STATIC ACCENT (24 detik)
// BASE LONCAT (1s ON, 1s OFF - LEBIH SANTAI!):
//   - Dec 1, 2, 3: Ch 1-16 ALL loncat
//   - Dec 8, 10: Follow Dec 1,2,3 (LINKING!)
//
// ACCENT STATIC (nyala terus 24 detik):
//   - Dec 9: Ch 1, 2, 9
//   - Dec 10: Ch 1 (EXCEPTION!)
//   - Dec 11: Ch 3, 6, 7, 12, 13, 14
//   - Dec 8 Ch 16: Follow Dec 11 Ch 14 (LINKING!)
// ========================================
echo "⏱️  Generating 00:28-00:52: LONCAT + STATIC ACCENT...\n";

$time = 28.0;
$endTime = 52.0;

while ($time < $endTime) {
    // ON phase (1 second - LEBIH SANTAI!)
    $state = createEmptyState();
    
    // Base LONCAT: Dec 1,2,3 ALL channels
    setDecoder($state, 1, 'ALL');
    setDecoder($state, 2, 'ALL');
    setDecoder($state, 3, 'ALL');
    
    // LINKING: Dec 8 & 10 follow Dec 1,2,3
    setDecoder($state, 8, 'ALL');
    for ($ch = 2; $ch <= 14; $ch++) {
        setChannel($state, 10, $ch);
    }
    
    // ACCENT STATIC (nyala terus)
    setChannel($state, 9, 1);
    setChannel($state, 9, 2);
    setChannel($state, 9, 9);
    
    setChannel($state, 10, 1); // EXCEPTION!
    
    setChannel($state, 11, 3);
    setChannel($state, 11, 6);
    setChannel($state, 11, 7);
    setChannel($state, 11, 12);
    setChannel($state, 11, 13);
    setChannel($state, 11, 14);
    
    // LINKING: Dec 8 Ch 16 follow Dec 11 Ch 14
    setChannel($state, 8, 16);
    
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
    
    // OFF phase (1 second)
    if ($time < $endTime) {
        $stateOff = createEmptyState();
        
        // Accent tetap ON
        setChannel($stateOff, 9, 1);
        setChannel($stateOff, 9, 2);
        setChannel($stateOff, 9, 9);
        setChannel($stateOff, 10, 1);
        setChannel($stateOff, 11, 3);
        setChannel($stateOff, 11, 6);
        setChannel($stateOff, 11, 7);
        setChannel($stateOff, 11, 12);
        setChannel($stateOff, 11, 13);
        setChannel($stateOff, 11, 14);
        
        // LINKING: Dec 8 Ch 16 follow Dec 11 Ch 14
        setChannel($stateOff, 8, 16);
        
        $keyframes[] = [ts($time), $stateOff];
        $time += 1.0;
    }
}

// ========================================
// 00:53-01:00: BUILD UP (7 detik)
// Dec 1,2,3: LONCAT (REVISED: tambah Dec 3!)
// Dec 8, 10: Follow Dec 1,2,3 (LINKING!)
// ========================================
echo "⏱️  Generating 00:53-01:00: BUILD UP...\n";

$time = 53.0;
while ($time < 60.0) {
    $state = createEmptyState();
    setDecoder($state, 1, 'ALL');
    setDecoder($state, 2, 'ALL');
    setDecoder($state, 3, 'ALL'); // REVISED: tambah Dec 3!
    
    // LINKING: Dec 8 & 10 follow Dec 1,2,3
    setDecoder($state, 8, 'ALL');
    for ($ch = 2; $ch <= 14; $ch++) {
        setChannel($state, 10, $ch);
    }
    
    $keyframes[] = [ts($time), $state];
    $time += 1.0;
    
    if ($time < 60.0) {
        $keyframes[] = [ts($time), createEmptyState()];
        $time += 1.0;
    }
}

// ========================================
// 01:00-01:10: ALTERNATING BOUNCE RUNNING (10 detik)
// SAMA seperti 00:22-00:27!
// ========================================
echo "⏱️  Generating 01:00-01:10: ALTERNATING BOUNCE RUNNING...\n";

$time = 60.0;
$endTime = 70.0;
$cycleType = 'forward';

while ($time < $endTime) {
    $activeChannels = [];
    
    if ($cycleType == 'forward') {
        $decoders = [4, 5, 6];
    } else {
        $decoders = [6, 5, 4];
    }
    
    foreach ($decoders as $dec) {
        for ($ch = 1; $ch <= 16; $ch++) {
            $activeChannels[] = [$dec, $ch];
            
            $state = createEmptyState();
            foreach ($activeChannels as list($d, $c)) {
                setChannel($state, $d, $c);
            }
            
            $keyframes[] = [ts($time), $state];
            $time += 0.04;
            
            if ($time >= $endTime) break 3;
        }
    }
    
    $keyframes[] = [ts($time), createEmptyState()];
    $time += 0.3;
    
    $cycleType = ($cycleType == 'forward') ? 'backward' : 'forward';
    
    if ($time >= $endTime) break;
}

// ========================================
// 01:10-03:02: LOOP (112 detik)
// Repeat dari 00:02 sampai 01:10 (68 detik)
// ========================================
echo "⏱️  Generating 01:10-03:02: LOOP...\n";

$loopPattern = [];
foreach ($keyframes as $kf) {
    $timeInSeconds = $kf[0] / 1000;
    if ($timeInSeconds >= 2 && $timeInSeconds < 70) {
        $loopPattern[] = $kf;
    }
}

$patternDuration = 68;
$loopStart = 70;
$loopEnd = 182;
$availableTime = $loopEnd - $loopStart;

echo "   Pattern duration: {$patternDuration}s\n";
echo "   Available time: {$availableTime}s\n";

$currentTime = $loopStart;
$iterations = 0;
while ($currentTime < $loopEnd && $iterations < 2) {
    foreach ($loopPattern as $kf) {
        $originalTime = $kf[0] / 1000;
        $offsetTime = $originalTime - 2;
        $newTime = $currentTime + $offsetTime;
        
        if ($newTime < $loopEnd) {
            $keyframes[] = [ts($newTime), $kf[1]];
        } else {
            break 2;
        }
    }
    $currentTime += $patternDuration;
    $iterations++;
}

// ========================================
// 03:02-03:04: FINALE ALL ON (2 detik)
// Dec 1-9,11: Ch 1-16 ALL
// Dec 10: Ch 2-14 (Ch 1,15,16 OFF)
// ========================================
echo "⏱️  Generating 03:02-03:04: FINALE...\n";

$state = createEmptyState();
for ($dec = 1; $dec <= 11; $dec++) {
    if ($dec == 10) {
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
$keyframes[] = [ts(184), createEmptyState()];

// ========================================
// GENERATE OUTPUT FILE
// ========================================
echo "\n📝 Sorting and generating output...\n";

usort($keyframes, function($a, $b) {
    return $a[0] - $b[0];
});

$output = "// Auto-generated: SHOW 2 - V6 FINAL\n";
$output .= "// Duration: 3:04 (184 seconds)\n";
$output .= "// All revisions applied!\n";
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
echo "✅ SHOW 2 V6 FINAL - GENERATED!\n";
echo "========================================\n";
echo "📄 Output: $outputFile\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "⏱️  Duration: 3:04 (184 seconds)\n";
echo "\n";
echo "🔧 REVISI V6 APPLIED:\n";
echo "   ✅ Decoder 7 → 5 (all sections)\n";
echo "   ✅ LONCAT timing: 1s ON, 1s OFF (lebih santai!)\n";
echo "   ✅ Dec 3 added to 00:53-01:00\n";
echo "   ✅ LINKING: Dec 1,2,3 → Dec 8 & 10\n";
echo "   ✅ LINKING: Dec 11 Ch 14 → Dec 8 Ch 16\n";
echo "   ✅ Dec 11 Ch 11 (bukan Ch 4) di 00:14-00:17\n";
echo "\n";
echo "🚀 Next Steps:\n";
echo "   1. Run: php generate_show2_v6_FINAL.php\n";
echo "   2. Upload standalone_11DECODER_16CH.ino to ESP32\n";
echo "   3. Test show 2!\n";
echo "\n";
