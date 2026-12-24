<?php
/**
 * ========================================
 * SHOW 2 CHOREOGRAPHY GENERATOR - FINAL
 * ========================================
 * Total Duration: 3:14 (194 seconds)
 * 
 * Structure:
 * - 00:02-00:13: Opening BARENGAN (all decoders ON together)
 * - 00:14-00:17: Nembak spesifik per detik
 * - 00:18-00:21: Nembak BARENGAN per detik
 * - 00:22-00:27: Running PER CHANNEL (Dec 4→7→6)
 * - 00:28-00:52: Complex mix pattern
 * - 00:53-01:00: Build up (Dec 1,2)
 * - 01:00-01:10: Triple running (Dec 1,2,3 + Dec 4,7,6 + Dec 8,10)
 * - 01:10-03:02: LOOP dari awal (00:02-01:10)
 * - 03:02-03:04: FINALE - ALL ON (2 seconds)
 * - 03:04: END - MATI BARENGAN
 * 
 * SPECIAL RULE: Dec 10 selalu Ch 15,16 OFF!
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

function setDec10ExcludeCh15_16(&$state) {
    // Dec 10: Ch 1-14 ON, Ch 15-16 OFF
    for ($ch = 1; $ch <= 14; $ch++) {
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
echo "SHOW 2 GENERATOR - FINAL VERSION\n";
echo "========================================\n\n";

// ========================================
// 00:02-00:13: OPENING BARENGAN
// Dec 1,2,3,4,6,7,8 ALL + Dec 10 (Ch 1-14)
// Nyala BARENGAN (semua langsung di 00:02)
// ========================================

$state = createEmptyState();
$openingDecoders = [1, 2, 3, 4, 6, 7, 8];
foreach ($openingDecoders as $dec) {
    setDecoder($state, $dec, 'ALL');
}
setDec10ExcludeCh15_16($state);

$keyframes[] = [ts(2), $state];
$keyframes[] = [ts(13), $state]; // Hold sampai 00:13

// ========================================
// 00:14-00:17: NEMBAK SPESIFIK (per detik)
// ========================================

// 00:14 - Dec 9 Ch 10
$state = createEmptyState();
setChannel($state, 9, 10);
$keyframes[] = [ts(14), $state];

// 00:15 - Dec 9 Ch 13
$state = createEmptyState();
setChannel($state, 9, 13);
$keyframes[] = [ts(15), $state];

// 00:16 - Dec 9 Ch 16
$state = createEmptyState();
setChannel($state, 9, 16);
$keyframes[] = [ts(16), $state];

// 00:17 - Dec 11 Ch 4 + Dec 4 Ch 8
$state = createEmptyState();
setChannel($state, 11, 4);
setChannel($state, 4, 8);
$keyframes[] = [ts(17), $state];

// ========================================
// 00:18-00:21: NEMBAK BARENGAN (per detik)
// ========================================

// 00:18 - Dec 9 Ch 9 + Dec 11 Ch 3 + Dec 10 Ch 1 + Dec 1,2,3,8,10 ALL
$state = createEmptyState();
setChannel($state, 9, 9);
setChannel($state, 11, 3);
setChannel($state, 10, 1);
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setDecoder($state, 3, 'ALL');
setDecoder($state, 8, 'ALL');
setDec10ExcludeCh15_16($state);
$keyframes[] = [ts(18), $state];

// 00:19-00:21 - Hold same pattern (loncat barengan)
$keyframes[] = [ts(19), $state];
$keyframes[] = [ts(20), $state];
$keyframes[] = [ts(21), $state];

// ========================================
// 00:22-00:27: RUNNING PER CHANNEL
// Dec 4→7→6 running per channel
// Static: Dec 8 Ch 16 + Dec 11 Ch 14
// ========================================

$runDecoders = [4, 7, 6];
$time = 22.0;
$channelInterval = 0.1; // 0.1 detik per channel (cepat)

foreach ($runDecoders as $dec) {
    for ($ch = 1; $ch <= 16; $ch++) {
        $state = createEmptyState();
        
        // Running channel
        setChannel($state, $dec, $ch);
        
        // Static channels
        setChannel($state, 8, 16);
        setChannel($state, 11, 14);
        
        $keyframes[] = [ts($time), $state];
        $time += $channelInterval;
    }
}

// ========================================
// 00:28-00:52: COMPLEX MIX (hold)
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
setChannel($state, 10, 1);
setChannel($state, 10, 15);

$keyframes[] = [ts(28), $state];
$keyframes[] = [ts(52), $state]; // Hold

// ========================================
// 00:53-01:00: BUILD UP
// ========================================

// 00:53 - Dec 1
$state = createEmptyState();
setDecoder($state, 1, 'ALL');
$keyframes[] = [ts(53), $state];

// 00:54 - Dec 2
$state = createEmptyState();
setDecoder($state, 2, 'ALL');
$keyframes[] = [ts(54), $state];

// 00:55 - Dec 1+2
$state = createEmptyState();
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
$keyframes[] = [ts(55), $state];

// 01:00 - Tambah banyak channels
$state = createEmptyState();
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setChannel($state, 8, 16);
setChannel($state, 11, 14);
setChannel($state, 11, 15);
setChannel($state, 11, 16);
setChannel($state, 10, 1);
setChannel($state, 10, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(60), $state];

// ========================================
// 01:00-01:10: TRIPLE RUNNING
// Dec 4,7,6 (ALL channels per decoder)
// Dec 1,2,3 (per channel)
// Dec 8, Dec 10 (per channel, Dec 10 exclude 15,16)
// ========================================

// Dec 4,7,6 running (ALL channels - quick)
$time = 60.0;
foreach ([4, 7, 6] as $dec) {
    $state = createEmptyState();
    setDecoder($state, $dec, 'ALL');
    $keyframes[] = [ts($time), $state];
    $time += 1.0; // 1 detik per decoder
}

// Dec 1,2,3 running per channel
$time = 63.0;
foreach ([1, 2, 3] as $dec) {
    for ($ch = 1; $ch <= 16; $ch++) {
        $state = createEmptyState();
        setChannel($state, $dec, $ch);
        $keyframes[] = [ts($time), $state];
        $time += 0.05; // Super cepat
    }
}

// Dec 8 running per channel
$time = 65.5;
for ($ch = 1; $ch <= 16; $ch++) {
    $state = createEmptyState();
    setChannel($state, 8, $ch);
    $keyframes[] = [ts($time), $state];
    $time += 0.1;
}

// Dec 10 running per channel (Ch 1-14 only!)
$time = 67.0;
for ($ch = 1; $ch <= 14; $ch++) {
    $state = createEmptyState();
    setChannel($state, 10, $ch);
    $keyframes[] = [ts($time), $state];
    $time += 0.1;
}

// Hold sampai 01:10
$keyframes[] = [ts(70), createEmptyState()];

// ========================================
// 01:10-03:02: LOOP DARI AWAL
// Loop pattern 00:02-01:10 (68 seconds)
// ========================================

$loopPattern = [];
foreach ($keyframes as $kf) {
    $timeInSeconds = $kf[0] / 1000;
    if ($timeInSeconds >= 2 && $timeInSeconds <= 70) {
        $loopPattern[] = $kf;
    }
}

$patternDuration = 68; // 68 seconds
$loopStart = 70; // 01:10
$loopEnd = 182; // 03:02
$availableTime = $loopEnd - $loopStart; // 112 seconds
$numFullLoops = floor($availableTime / $patternDuration); // 1 full loop

echo "🔄 Loop info:\n";
echo "   Pattern duration: {$patternDuration}s (00:02-01:10)\n";
echo "   Loop period: 01:10-03:02 ({$availableTime}s)\n";
echo "   Full loops: $numFullLoops\n";
echo "   Loop pattern keyframes: " . count($loopPattern) . "\n\n";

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
// 03:02-03:04: FINALE - ALL ON
// ========================================

$state = createEmptyState();
for ($dec = 1; $dec <= 11; $dec++) {
    setDecoder($state, $dec, 'ALL');
}
$keyframes[] = [ts(182), $state]; // 03:02 - ALL ON

// ========================================
// 03:04: END - MATI BARENGAN
// ========================================

$state = createEmptyState();
$keyframes[] = [ts(194), $state]; // 03:04 - OFF

// ========================================
// SORT AND GENERATE
// ========================================

usort($keyframes, function($a, $b) {
    return $a[0] - $b[0];
});

$output = "// Auto-generated: SHOW 2 - FINAL\n";
$output .= "// Duration: 3:14 (194 seconds)\n";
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

echo "✅ Show 2 generated successfully!\n";
echo "📄 Output: $outputFile\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "⏱️  Duration: 3:14 (194 seconds)\n";
echo "\n";
echo "🎭 Choreography structure:\n";
echo "   - Opening BARENGAN: 00:02-00:13\n";
echo "   - Nembak: 00:14-00:21\n";
echo "   - Running per channel: 00:22-00:27\n";
echo "   - Mix: 00:28-00:52\n";
echo "   - Build: 00:53-01:00\n";
echo "   - Triple Running: 01:00-01:10\n";
echo "   - LOOP: 01:10-03:02\n";
echo "   - FINALE (ALL ON): 03:02-03:04\n";
echo "   - END (OFF): 03:04\n";
echo "\n";
echo "🚀 Next steps:\n";
echo "   1. Update firmware show2Duration = 194\n";
echo "   2. Compile and upload to ESP32\n";
echo "   3. Test dengan /start2\n";
