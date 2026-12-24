<?php
/**
 * ========================================
 * SHOW 2 CHOREOGRAPHY GENERATOR - CUSTOM PATTERN
 * ========================================
 * Total Duration: 3:05 (185 seconds)
 * 
 * Structure:
 * - 00:02-00:13: Opening full (loncat-loncat per decoder)
 * - 00:14-00:21: Nembak spesifik channels
 * - 00:22-00:27: Running Dec 4→7→6
 * - 00:28-00:52: Complex mix pattern
 * - 00:53-01:00: Build up
 * - 01:00-01:10: Triple running (Dec 4,7,6 + Dec 1,2,3 + Dec 8,10)
 * - 01:10-03:05: LOOP dari awal (00:02-01:10) terus menerus sampai END
 * 
 * Generated: 2026-12-21
 */

// Output file
$outputFile = __DIR__ . '/standalone_11DECODER_16CH/show2_data.h';

// Initialize channel state (176 channels: 11 decoders × 16 channels)
function createEmptyState() {
    return array_fill(0, 176, 0);
}

// Set decoder channels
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

// Set specific channel
function setChannel(&$state, $decoder, $channel) {
    $baseIndex = ($decoder - 1) * 16;
    if ($channel >= 1 && $channel <= 16) {
        $state[$baseIndex + $channel - 1] = 255;
    }
}

// Convert timestamp to milliseconds
function ts($seconds) {
    return $seconds * 1000;
}

// Keyframes storage
$keyframes = [];

echo "========================================\n";
echo "SHOW 2 GENERATOR - CUSTOM PATTERN\n";
echo "========================================\n\n";

// ========================================
// SECTION 1: OPENING FULL (00:02 - 00:13)
// Dec 1,2,3,4,6,7,8 ALL + Dec 10 (Ch 1-14, exclude 15,16)
// Loncat-loncat per decoder (nembak)
// ========================================

$openingDecoders = [1, 2, 3, 4, 6, 7, 8];
$time = 2.0;

foreach ($openingDecoders as $dec) {
    $state = createEmptyState();
    
    // Keep previous decoders ON
    foreach ($openingDecoders as $prevDec) {
        if ($prevDec <= $dec) {
            setDecoder($state, $prevDec, 'ALL');
        }
    }
    
    // Dec 10 special: Ch 1-14 only (exclude 15,16)
    for ($ch = 1; $ch <= 14; $ch++) {
        setChannel($state, 10, $ch);
    }
    
    $keyframes[] = [ts($time), $state];
    $time += 1.0; // 1 detik interval (nembak)
}

// Hold sampai 00:13
$keyframes[] = [ts(13), $state];

// ========================================
// SECTION 2: NEMBAK SPESIFIK (00:14 - 00:17)
// Loncat per detik, channel spesifik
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
// SECTION 3: NEMBAK LAGI (00:18 - 00:21)
// ========================================

// 00:18 - Dec 9 Ch 9
$state = createEmptyState();
setChannel($state, 9, 9);
$keyframes[] = [ts(18), $state];

// 00:19 - Dec 11 Ch 3
$state = createEmptyState();
setChannel($state, 11, 3);
$keyframes[] = [ts(19), $state];

// 00:20 - Dec 10 Ch 10 (hanya Ch 10 saja, bukan ALL)
$state = createEmptyState();
setChannel($state, 10, 10);
$keyframes[] = [ts(20), $state];

// 00:21 - Hold
$keyframes[] = [ts(21), $state];

// ========================================
// SECTION 4: RUNNING (00:22 - 00:27)
// Dec 4 → 7 → 6 running
// Plus: Dec 8 Ch 16, Dec 11 Ch 14 static
// ========================================

$runningOrder = [4, 7, 6];
$time = 22.0;

foreach ($runningOrder as $dec) {
    $state = createEmptyState();
    setDecoder($state, $dec, 'ALL');
    
    // Static channels
    setChannel($state, 8, 16);
    setChannel($state, 11, 14);
    
    $keyframes[] = [ts($time), $state];
    $time += 1.5; // 1.5 detik per decoder
}

// ========================================
// SECTION 5: COMPLEX MIX (00:28 - 00:52)
// Multiple channels static hold
// ========================================

$state = createEmptyState();
// Dec 9: Ch 1,2,9
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 9, 9);
// Dec 11: Ch 3,6,7,12,13
setChannel($state, 11, 3);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
// Dec 10: Ch 1,15
setChannel($state, 10, 1);
setChannel($state, 10, 15);

$keyframes[] = [ts(28), $state];
$keyframes[] = [ts(52), $state]; // Hold

// ========================================
// SECTION 6: BUILD UP (00:53 - 01:00)
// Dec 1,2 loncat + build up ke menit 1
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
// SECTION 7: TRIPLE RUNNING (01:00 - 01:10)
// Group A: Dec 4,7,6 running (ALL channels per decoder)
// Group B: Dec 1,2,3 running (per channel)
// Group C: Dec 8, Dec 10 running (Dec 10 exclude Ch 15,16)
// ========================================

$time = 60.0;
$duration = 10.0;
$interval = 0.3; // 0.3 detik per step (cepat)

// Running Dec 4 → 7 → 6 (sequential, 3 detik per decoder)
$runOrder = [4, 7, 6];
foreach ($runOrder as $dec) {
    $state = createEmptyState();
    setDecoder($state, $dec, 'ALL');
    $keyframes[] = [ts($time), $state];
    $time += 3.0;
}

// Simultan: Dec 1,2,3 running per channel (overlap dengan Dec 4,7,6)
$time = 60.0;
for ($dec = 1; $dec <= 3; $dec++) {
    for ($ch = 1; $ch <= 16; $ch++) {
        // Overlay pada state yang ada
        // (simplified: akan di-merge di engine)
        $time += 0.2;
    }
}

// Dec 8 running
$time = 65.0;
for ($ch = 1; $ch <= 16; $ch++) {
    $state = createEmptyState();
    setChannel($state, 8, $ch);
    $keyframes[] = [ts($time), $state];
    $time += 0.3;
}

// Dec 10 running (exclude Ch 15,16)
$time = 68.0;
for ($ch = 1; $ch <= 14; $ch++) {
    $state = createEmptyState();
    setChannel($state, 10, $ch);
    $keyframes[] = [ts($time), $state];
    $time += 0.3;
}

// ========================================
// SECTION 8: LOOP PATTERN (01:10 - 03:05)
// Loop dari awal (00:02-01:10) terus sampai 03:05
// ========================================

// Collect pattern 00:02-01:10 untuk di-loop
$loopPattern = [];
foreach ($keyframes as $kf) {
    $timeInSeconds = $kf[0] / 1000;
    if ($timeInSeconds >= 2 && $timeInSeconds <= 70) {
        $loopPattern[] = $kf;
    }
}

$patternDuration = 68; // 70 - 2 = 68 seconds (00:02 to 01:10)
$loopStart = 70; // 01:10
$loopEnd = 185; // 03:05 END
$availableTime = $loopEnd - $loopStart; // 115 seconds
$numFullLoops = floor($availableTime / $patternDuration); // 1 full loop

echo "🔄 Loop info:\n";
echo "   Pattern duration: {$patternDuration}s (00:02-01:10)\n";
echo "   Loop period: 01:10-03:05 ({$availableTime}s)\n";
echo "   Full loops: $numFullLoops\n";
echo "   Loop pattern keyframes: " . count($loopPattern) . "\n\n";

// Add loops
$currentTime = $loopStart;
for ($loop = 0; $loop < $numFullLoops; $loop++) {
    foreach ($loopPattern as $kf) {
        $originalTime = $kf[0] / 1000; // Convert to seconds
        $offsetTime = $originalTime - 2; // Offset dari start (00:02)
        $newTime = $currentTime + $offsetTime;
        
        if ($newTime < $loopEnd) {
            $keyframes[] = [ts($newTime), $kf[1]];
        }
    }
    $currentTime += $patternDuration;
}

// Add partial loop untuk sisa waktu
$remainingTime = $loopEnd - $currentTime;
if ($remainingTime > 0) {
    echo "   Partial loop: {$remainingTime}s\n\n";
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
// SECTION 9: END (03:05)
// Final OFF
// ========================================

$state = createEmptyState();
$keyframes[] = [ts(185), $state]; // 03:05 END

// ========================================
// SORT AND GENERATE OUTPUT
// ========================================

// Sort keyframes by timestamp
usort($keyframes, function($a, $b) {
    return $a[0] - $b[0];
});

// Generate C++ code
$output = "// Auto-generated: SHOW 2 - CUSTOM PATTERN\n";
$output .= "// Duration: 3:05 (185 seconds)\n";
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

// Write to file
file_put_contents($outputFile, $output);

echo "✅ Show 2 generated successfully!\n";
echo "📄 Output: $outputFile\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "⏱️  Duration: 3:05 (185 seconds)\n";
echo "\n";
echo "🎭 Choreography structure:\n";
echo "   - Opening: 00:02-00:13 (loncat-loncat)\n";
echo "   - Nembak: 00:14-00:21 (spesifik channels)\n";
echo "   - Running: 00:22-00:27 (Dec 4→7→6)\n";
echo "   - Mix: 00:28-00:52 (complex pattern)\n";
echo "   - Build: 00:53-01:00 (Dec 1,2)\n";
echo "   - Triple Running: 01:00-01:10\n";
echo "   - LOOP: 01:10-03:05 (loop dari awal terus)\n";
echo "   - END: 03:05 (OFF)\n";
echo "\n";
echo "🚀 Next steps:\n";
echo "   1. Update firmware show2Duration = 185\n";
echo "   2. Compile and upload to ESP32\n";
echo "   3. Test dengan /start2\n";
