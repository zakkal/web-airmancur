<?php
/*
 * ========================================
 * CUSTOM CHOREOGRAPHY - 176 CHANNELS
 * ========================================
 * 11 Decoders × 16 Channels = 176 Total
 * 
 * PATTERN BREAKDOWN:
 * 0:01 - 0:18  → ONLY Decoder 10,11 (highlight intro)
 * 0:19 - 0:37  → Random 1-9 (NO 10,11)
 * 0:38 - 0:57  → ONLY Decoder 10,11
 * 0:58 - 1:02  → ALL decoders
 * 1:05 - 1:21  → ONLY Decoder 10,11
 * 1:22 - 1:39  → Random 1-9 (NO 10,11)
 * 1:40 - 1:57  → ONLY Decoder 10,11
 * 1:58 - 2:04  → ALL except 10,11
 * 2:05 - 2:20  → ONLY Decoder 10,11
 * 2:21 - 2:28  → Random 1-9 (NO 10,11)
 * 2:29 - 2:44  → ONLY Decoder 10,11
 * 2:45 - 2:50  → ALL except 10,11
 * 2:51 - 2:57  → Random 1-9 (NO 10,11)
 * 2:58 - 2:59  → OFF (dramatic pause)
 * 2:59 - 3:03  → ALL ON (grand finale)
 * 
 * Duration: 3:03 (183 seconds)
 */

// Output file
$outputFile = __DIR__ . '/standalone_11DECODER_16CH/show1_data.h';

// ACTUAL HARDWARE:
// - Decoder 1-10: 16 channels each = 160 channels
// - Decoder 11: ONLY 7 channels (not 16!)
// TOTAL: 167 channels (not 176)

// Decoder channel mapping
$decoderMap = [];
for ($d = 1; $d <= 10; $d++) {
    $start = ($d - 1) * 16;
    $decoderMap[$d] = range($start, $start + 15); // 16 channels (index 0-based)
}
// Decoder 11: ONLY 7 channels (160-166)
$decoderMap[11] = range(160, 166); // Only 7 channels!

// Initialize timeline
$steps = [];
$currentTime = 0;

// Helper: Add step with relay-safe interval
function addStep($time, $channels) {
    global $steps;
    $step = array_fill(0, 167, 0); // 167 channels (not 176)
    foreach ($channels as $ch) {
        if ($ch < 167) { // Safety check
            $step[$ch] = 255; // ON
        }
    }
    $steps[] = ['time' => $time, 'channels' => $step];
}

// Helper: Get all channels from decoder list
function getDecoderChannels($decoders) {
    global $decoderMap;
    $channels = [];
    foreach ($decoders as $d) {
        $channels = array_merge($channels, $decoderMap[$d]);
    }
    return $channels;
}

// Helper: Random pattern from decoder list
function randomPattern($decoders, $duration, $startTime) {
    global $decoderMap;
    $patterns = [];
    $time = $startTime;
    $allChannels = getDecoderChannels($decoders);
    
    // Create wave/chase patterns
    while ($time < $startTime + $duration) {
        // Random subset of channels
        $activeCount = rand(count($allChannels) * 0.3, count($allChannels) * 0.7);
        shuffle($allChannels);
        $activeChannels = array_slice($allChannels, 0, $activeCount);
        
        addStep($time * 1000, $activeChannels);
        $time += rand(2, 4); // 2-4 second intervals (relay safe)
    }
}

// Helper: Sparkle pattern (all channels random on/off)
function sparklePattern($decoders, $duration, $startTime) {
    global $decoderMap;
    $time = $startTime;
    $allChannels = getDecoderChannels($decoders);
    
    while ($time < $startTime + $duration) {
        $activeChannels = [];
        foreach ($allChannels as $ch) {
            if (rand(0, 1)) $activeChannels[] = $ch; // 50% chance ON
        }
        addStep($time * 1000, $activeChannels);
        $time += 2; // 2 second interval
    }
}

echo "🎵 Generating Custom Choreography - 167 Channels\n";
echo "================================================\n";
echo "   Decoder 1-10: 16 channels each = 160 ch\n";
echo "   Decoder 11: 7 channels only = 7 ch\n";
echo "   TOTAL: 167 channels\n\n";

// ===== SECTION 1: 0:01 - 0:18 (18s) - ONLY Decoder 10,11 =====
echo "⏱️  0:01 - 0:18 → Decoder 10,11 ONLY (highlight intro)\n";
$dec1011 = getDecoderChannels([10, 11]);
for ($t = 1; $t <= 18; $t += 3) {
    // Alternate between decoder 10 and 11
    if ($t % 6 < 3) {
        addStep($t * 1000, $decoderMap[10]); // Decoder 10
    } else {
        addStep($t * 1000, $decoderMap[11]); // Decoder 11
    }
}

// ===== SECTION 2: 0:19 - 0:37 (19s) - Random 1-9 =====
echo "⏱️  0:19 - 0:37 → Random Decoder 1-9 (NO 10,11)\n";
randomPattern([1,2,3,4,5,6,7,8,9], 19, 19);

// ===== SECTION 3: 0:38 - 0:57 (20s) - ONLY Decoder 10,11 =====
echo "⏱️  0:38 - 0:57 → Decoder 10,11 ONLY\n";
for ($t = 38; $t <= 57; $t += 3) {
    if (($t - 38) % 6 < 3) {
        addStep($t * 1000, $dec1011); // Both ON
    } else {
        // Sparkle on 10,11
        $active = [];
        foreach ($dec1011 as $ch) {
            if (rand(0, 1)) $active[] = $ch;
        }
        addStep($t * 1000, $active);
    }
}

// ===== SECTION 4: 0:58 - 1:02 (5s) - ALL ON =====
echo "⏱️  0:58 - 1:02 → ALL decoders ON\n";
addStep(58000, range(0, 166)); // All 167 channels ON
addStep(60000, range(0, 166)); // Hold
addStep(62000, range(0, 166)); // Hold

// ===== SECTION 5: 1:05 - 1:21 (17s) - ONLY Decoder 10,11 =====
echo "⏱️  1:05 - 1:21 → Decoder 10,11 ONLY\n";
for ($t = 65; $t <= 81; $t += 3) {
    addStep($t * 1000, $dec1011);
}

// ===== SECTION 6: 1:22 - 1:39 (18s) - Random 1-9 =====
echo "⏱️  1:22 - 1:39 → Random Decoder 1-9 (NO 10,11)\n";
randomPattern([1,2,3,4,5,6,7,8,9], 18, 82);

// ===== SECTION 7: 1:40 - 1:57 (18s) - ONLY Decoder 10,11 =====
echo "⏱️  1:40 - 1:57 → Decoder 10,11 ONLY\n";
for ($t = 100; $t <= 117; $t += 3) {
    if (($t - 100) % 6 < 3) {
        addStep($t * 1000, $decoderMap[10]);
    } else {
        addStep($t * 1000, $decoderMap[11]);
    }
}

// ===== SECTION 8: 1:58 - 2:04 (7s) - ALL except 10,11 =====
echo "⏱️  1:58 - 2:04 → ALL except Decoder 10,11\n";
$all_except_1011 = getDecoderChannels([1,2,3,4,5,6,7,8,9]);
addStep(118000, $all_except_1011);
addStep(121000, $all_except_1011);
addStep(124000, $all_except_1011);

// ===== SECTION 9: 2:05 - 2:20 (16s) - ONLY Decoder 10,11 =====
echo "⏱️  2:05 - 2:20 → Decoder 10,11 ONLY\n";
for ($t = 125; $t <= 140; $t += 3) {
    addStep($t * 1000, $dec1011);
}

// ===== SECTION 10: 2:21 - 2:28 (8s) - Random 1-9 =====
echo "⏱️  2:21 - 2:28 → Random Decoder 1-9 (NO 10,11)\n";
randomPattern([1,2,3,4,5,6,7,8,9], 8, 141);

// ===== SECTION 11: 2:29 - 2:44 (16s) - ONLY Decoder 10,11 =====
echo "⏱️  2:29 - 2:44 → Decoder 10,11 ONLY\n";
for ($t = 149; $t <= 164; $t += 3) {
    addStep($t * 1000, $dec1011);
}

// ===== SECTION 12: 2:45 - 2:50 (6s) - ALL except 10,11 =====
echo "⏱️  2:45 - 2:50 → ALL except Decoder 10,11\n";
addStep(165000, $all_except_1011);
addStep(168000, $all_except_1011);
addStep(170000, $all_except_1011);

// ===== SECTION 13: 2:51 - 2:57 (7s) - Random 1-9 =====
echo "⏱️  2:51 - 2:57 → Random Decoder 1-9 (NO 10,11)\n";
randomPattern([1,2,3,4,5,6,7,8,9], 7, 171);

// ===== SECTION 14: 2:58 - 2:59 (1s) - OFF (dramatic pause) =====
echo "⏱️  2:58 - 2:59 → OFF (dramatic pause)\n";
addStep(178000, []); // All OFF

// ===== SECTION 15: 2:59 - 3:03 (4s) - ALL ON (grand finale) =====
echo "⏱️  2:59 - 3:03 → ALL ON (GRAND FINALE!)\n";
addStep(179000, range(0, 166)); // All 167 channels ON
addStep(181000, range(0, 166)); // Hold
addStep(183000, range(0, 166)); // Final

// Sort by time
usort($steps, function($a, $b) {
    return $a['time'] <=> $b['time'];
});

// Generate C++ header file
echo "\n📝 Writing to: $outputFile\n";

$output = "// Auto-generated choreography data\n";
$output .= "// ACTUAL HARDWARE: Decoder 1-10 (16ch each) + Decoder 11 (7ch only)\n";
$output .= "// Total: 167 channels (not 176)\n";
$output .= "// Duration: 3:03 (183 seconds)\n";
$output .= "// Pattern: Decoder 10-11 highlight + random mix\n\n";

$output .= "const int show1StepCount = " . count($steps) . ";\n\n";

$output .= "const ShowStep show1Steps[] PROGMEM = {\n";
foreach ($steps as $i => $step) {
    $time = $step['time'];
    $channels = $step['channels'];
    
    $output .= "  {" . $time . ", {";
    for ($ch = 0; $ch < 167; $ch++) {
        $output .= $channels[$ch];
        if ($ch < 166) $output .= ",";
    }
    $output .= "}}";
    if ($i < count($steps) - 1) $output .= ",";
    $output .= "\n";
}
$output .= "};\n";

file_put_contents($outputFile, $output);

$fileSize = filesize($outputFile);
echo "✅ Done! Generated " . count($steps) . " steps\n";
echo "📊 File size: " . number_format($fileSize) . " bytes (" . round($fileSize/1024, 1) . " KB)\n";
echo "⏱️  Duration: 3:03 (183 seconds)\n";
echo "🎯 Pattern: Decoder 10-11 as HIGHLIGHT!\n\n";

echo "📋 PATTERN SUMMARY:\n";
echo "   • Decoder 10-11: Featured in specific intervals (highlight)\n";
echo "   • Decoder 1-9: Random patterns when active\n";
echo "   • Grand finale: ALL ON at 2:59-3:03\n";
echo "   • Relay-safe: 2-4 second intervals\n\n";

echo "🚀 UPLOAD: standalone_11DECODER_16CH.ino\n";
echo "🎵 Ready for show!\n";
