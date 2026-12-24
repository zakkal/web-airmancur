<?php
/*
 * ========================================
 * SHOW 2 - CUSTOM CHOREOGRAPHY
 * ========================================
 * Duration: 3:02 (182 seconds)
 * Pattern: Rapid "nembak" + steady sections
 * 
 * Hardware:
 *   - Decoder 1-10: 16 channels each = 160 channels
 *   - Decoder 11: 7 channels only
 *   - TOTAL: 167 channels
 */

// Output file
$outputFile = __DIR__ . '/standalone_11DECODER_16CH/show2_data.h';

// Decoder channel mapping
$decoderMap = [];
for ($d = 1; $d <= 10; $d++) {
    $start = ($d - 1) * 16;
    $decoderMap[$d] = range($start, $start + 15); // 16 channels
}
$decoderMap[11] = range(160, 166); // ONLY 7 channels!

// Initialize timeline
$steps = [];

// Helper: Add step
function addStep($time, $channels) {
    global $steps;
    $step = array_fill(0, 167, 0);
    foreach ($channels as $ch) {
        if ($ch < 167) {
            $step[$ch] = 255; // ON
        }
    }
    $steps[] = ['time' => $time, 'channels' => $step];
}

// Helper: Get decoder channels
function getDecoderChannels($decoders) {
    global $decoderMap;
    $channels = [];
    foreach ($decoders as $d) {
        $channels = array_merge($channels, $decoderMap[$d]);
    }
    return $channels;
}

// Helper: Rapid "nembak" pattern (2 sec ON, 2 sec OFF)
function rapidPattern($decoders, $startTime, $endTime) {
    $channels = getDecoderChannels($decoders);
    $time = $startTime;
    $isOn = true;
    
    while ($time < $endTime) {
        if ($isOn) {
            addStep($time * 1000, $channels); // ON
        } else {
            addStep($time * 1000, []); // OFF
        }
        $time += 2; // 2 second interval (relay safe)
        $isOn = !$isOn;
    }
}

echo "🎵 Generating Show 2 - Custom Pattern\n";
echo "=====================================\n";
echo "Duration: 3:02 (182 seconds)\n";
echo "Pattern: Rapid nembak + steady\n\n";

// ===== SECTION 1: 0:00-0:05 → Decoder 1-9 =====
echo "⏱️  0:00-0:05 → Decoder 1-9 (semua kecuali 10,11)\n";
addStep(0, getDecoderChannels([1,2,3,4,5,6,7,8,9]));
addStep(3000, getDecoderChannels([1,2,3,4,5,6,7,8,9]));
addStep(5000, getDecoderChannels([1,2,3,4,5,6,7,8,9]));

// ===== SECTION 2: 0:06-0:12 → Decoder 8,9 =====
echo "⏱️  0:06-0:12 → Decoder 8,9\n";
addStep(6000, getDecoderChannels([8,9]));
addStep(9000, getDecoderChannels([8,9]));
addStep(12000, getDecoderChannels([8,9]));

// ===== SECTION 3: 0:13-0:16 → Decoder 5,6 RAPID =====
echo "⏱️  0:13-0:16 → Decoder 5,6 (RAPID/nembak)\n";
rapidPattern([5,6], 13, 16);

// ===== SECTION 4: 0:17-0:22 → Decoder 8,9 RAPID =====
echo "⏱️  0:17-0:22 → Decoder 8,9 (RAPID/nembak)\n";
rapidPattern([8,9], 17, 22);

// ===== SECTION 5: 0:22-0:25 → Decoder 10,11 =====
echo "⏱️  0:22-0:25 → Decoder 10,11 (11 hanya 7ch)\n";
addStep(22000, getDecoderChannels([10,11]));
addStep(25000, getDecoderChannels([10,11]));

// ===== SECTION 6: 0:26-0:36 → Decoder 5,6 RAPID =====
echo "⏱️  0:26-0:36 → Decoder 5,6 (RAPID/nembak)\n";
rapidPattern([5,6], 26, 36);

// ===== SECTION 7: 0:36-0:40 → Decoder 5,6 SLOW =====
echo "⏱️  0:36-0:40 → Decoder 5,6 (SLOW/hold)\n";
addStep(36000, getDecoderChannels([5,6]));
addStep(38000, getDecoderChannels([5,6]));
addStep(40000, getDecoderChannels([5,6]));

// ===== SECTION 8: 0:41-0:43 → Decoder 5,6 RAPID =====
echo "⏱️  0:41-0:43 → Decoder 5,6 (RAPID/nembak)\n";
rapidPattern([5,6], 41, 43);

// ===== SECTION 9: 0:43-0:52 → Decoder 8,9 =====
echo "⏱️  0:43-0:52 → Decoder 8,9\n";
addStep(43000, getDecoderChannels([8,9]));
addStep(46000, getDecoderChannels([8,9]));
addStep(49000, getDecoderChannels([8,9]));
addStep(52000, getDecoderChannels([8,9]));

// ===== SECTION 10: 0:53-0:59 → Decoder 5,6 RAPID =====
echo "⏱️  0:53-0:59 → Decoder 5,6 (RAPID/nembak)\n";
rapidPattern([5,6], 53, 59);

// ===== SECTION 11: 0:59-1:03 → Decoder 10,11 =====
echo "⏱️  0:59-1:03 → Decoder 10,11 (11 hanya 7ch)\n";
addStep(59000, getDecoderChannels([10,11]));
addStep(61000, getDecoderChannels([10,11]));
addStep(63000, getDecoderChannels([10,11]));

// ===== SECTION 12: 1:03-1:06 → Decoder 10,11 =====
echo "⏱️  1:03-1:06 → Decoder 10,11 (hold)\n";
addStep(63000, getDecoderChannels([10,11]));
addStep(65000, getDecoderChannels([10,11]));
addStep(66000, getDecoderChannels([10,11]));

// ===== SECTION 13: 1:06-1:22 → Decoder 5,6 =====
echo "⏱️  1:06-1:22 → Decoder 5,6\n";
for ($t = 66; $t <= 82; $t += 3) {
    addStep($t * 1000, getDecoderChannels([5,6]));
}

// ===== SECTION 14: 1:23-1:34 → Decoder 1,2,3,4 =====
echo "⏱️  1:23-1:34 → Decoder 1,2,3,4\n";
for ($t = 83; $t <= 94; $t += 3) {
    addStep($t * 1000, getDecoderChannels([1,2,3,4]));
}

// ===== SECTION 15: 1:35-1:45 → Decoder 10,11 =====
echo "⏱️  1:35-1:45 → Decoder 10,11 (11 hanya 7ch)\n";
for ($t = 95; $t <= 105; $t += 3) {
    addStep($t * 1000, getDecoderChannels([10,11]));
}

// ===== SECTION 16: 1:46-1:50 → Decoder 5,6 RAPID =====
echo "⏱️  1:46-1:50 → Decoder 5,6 (RAPID/nembak)\n";
rapidPattern([5,6], 106, 110);

// ===== SECTION 17: 1:51-1:58 → Decoder 5,6 RAPID =====
echo "⏱️  1:51-1:58 → Decoder 5,6 (RAPID/nembak)\n";
rapidPattern([5,6], 111, 118);

// ===== SECTION 18: 1:59-2:09 → Decoder 1,2,3,4 =====
echo "⏱️  1:59-2:09 → Decoder 1,2,3,4\n";
for ($t = 119; $t <= 129; $t += 3) {
    addStep($t * 1000, getDecoderChannels([1,2,3,4]));
}

// ===== SECTION 19: 2:10-2:16 → Decoder 5,6,10,11 =====
echo "⏱️  2:10-2:16 → Decoder 5,6,10,11 (11 hanya 7ch)\n";
addStep(130000, getDecoderChannels([5,6,10,11]));
addStep(133000, getDecoderChannels([5,6,10,11]));
addStep(136000, getDecoderChannels([5,6,10,11]));

// ===== SECTION 20: 2:17-2:25 → Decoder 1,2,3,4 =====
echo "⏱️  2:17-2:25 → Decoder 1,2,3,4\n";
for ($t = 137; $t <= 145; $t += 3) {
    addStep($t * 1000, getDecoderChannels([1,2,3,4]));
}

// ===== SECTION 21: 2:26-2:33 → Decoder 5,6 =====
echo "⏱️  2:26-2:33 → Decoder 5,6\n";
for ($t = 146; $t <= 153; $t += 3) {
    addStep($t * 1000, getDecoderChannels([5,6]));
}

// ===== SECTION 22: 2:34-2:41 → Decoder 1,2,3,4 =====
echo "⏱️  2:34-2:41 → Decoder 1,2,3,4\n";
for ($t = 154; $t <= 161; $t += 3) {
    addStep($t * 1000, getDecoderChannels([1,2,3,4]));
}

// ===== SECTION 23: 2:42-2:49 → Decoder 5,6,10,11 =====
echo "⏱️  2:42-2:49 → Decoder 5,6,10,11 (11 hanya 7ch)\n";
for ($t = 162; $t <= 169; $t += 3) {
    addStep($t * 1000, getDecoderChannels([5,6,10,11]));
}

// ===== SECTION 24: 2:50-2:54 → Decoder 1,2,3,4,5,6 =====
echo "⏱️  2:50-2:54 → Decoder 1,2,3,4,5,6\n";
addStep(170000, getDecoderChannels([1,2,3,4,5,6]));
addStep(172000, getDecoderChannels([1,2,3,4,5,6]));
addStep(174000, getDecoderChannels([1,2,3,4,5,6]));

// ===== SECTION 25: 2:55-3:02 → Decoder 3,10,11 FINALE =====
echo "⏱️  2:55-3:02 → Decoder 3,10,11 (FINALE!)\n";
for ($t = 175; $t <= 182; $t += 2) {
    addStep($t * 1000, getDecoderChannels([3,10,11]));
}

// Sort by time
usort($steps, function($a, $b) {
    return $a['time'] <=> $b['time'];
});

// Generate C++ header file
echo "\n📝 Writing to: $outputFile\n";

$output = "// Auto-generated choreography data - SHOW 2\n";
$output .= "// Duration: 3:02 (182 seconds)\n";
$output .= "// Pattern: Rapid nembak + steady sections\n";
$output .= "// Hardware: 167 channels (Decoder 1-10: 16ch, Decoder 11: 7ch)\n\n";

$output .= "const int show2StepCount = " . count($steps) . ";\n\n";

$output .= "const ShowStep show2Steps[] PROGMEM = {\n";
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
echo "⏱️  Duration: 3:02 (182 seconds)\n";
echo "🎯 Pattern: Rapid 'nembak' effect!\n\n";

echo "📋 PATTERN SUMMARY:\n";
echo "   • Rapid 'nembak': 2 sec ON/OFF (relay safe)\n";
echo "   • Decoder 11: Always 7 channels only\n";
echo "   • Finale: Decoder 3,10,11\n\n";

echo "🚀 NEXT: Update firmware to include Show 2!\n";
