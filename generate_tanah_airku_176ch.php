<?php
/*
 * ========================================
 * GENERATOR - TANAH AIRKU CHOREOGRAPHY
 * 11 DECODER × 16 CHANNEL = 176 CHANNELS
 * ========================================
 * Duration: 180 seconds (3 minutes)
 * Pattern: Patriotic choreography untuk lagu Tanah Airku
 * 
 * Decoder Addressing (16CH):
 * Decoder 1:  DMX 1-16
 * Decoder 2:  DMX 17-32
 * Decoder 3:  DMX 33-48
 * Decoder 4:  DMX 49-64
 * Decoder 5:  DMX 65-80
 * Decoder 6:  DMX 81-96
 * Decoder 7:  DMX 97-112
 * Decoder 8:  DMX 113-128
 * Decoder 9:  DMX 129-144
 * Decoder 10: DMX 145-160
 * Decoder 11: DMX 161-176
 * 
 * RELAY SAFETY: All transitions use 2-10 second intervals!
 */

$totalChannels = 176;  // 11 decoders × 16 channels
$channelsPerDecoder = 16;
$decoders = 11;

// Initialize output
$steps = [];

// Helper: Create step with specific channels ON
function createStep($timestamp, $onChannels) {
    global $totalChannels;
    $channels = array_fill(0, $totalChannels, 0);
    foreach ($onChannels as $ch) {
        if ($ch >= 1 && $ch <= $totalChannels) {
            $channels[$ch - 1] = 255;
        }
    }
    return [
        'timestamp' => $timestamp,
        'channels' => $channels
    ];
}

// Helper: Get all channels for a decoder (1-11)
function getDecoderChannels($decoderNum) {
    global $channelsPerDecoder;
    $start = ($decoderNum - 1) * $channelsPerDecoder + 1;
    $channels = [];
    for ($i = 0; $i < $channelsPerDecoder; $i++) {
        $channels[] = $start + $i;
    }
    return $channels;
}

// Helper: Random channels
function randomChannels($count) {
    global $totalChannels;
    $available = range(1, $totalChannels);
    shuffle($available);
    return array_slice($available, 0, $count);
}

echo "🎵 Generating TANAH AIRKU Choreography (176 channels)...\n\n";

// ========================================
// INTRO (0-20s): Majestic Build - Decoder by decoder
// ========================================
echo "📍 Section 1: INTRO - Majestic Build (0-20s)\n";

// 0s: All OFF (intro)
$steps[] = createStep(0, []);

// 2s: Decoder 1 ON (all 16 channels)
$steps[] = createStep(2000, getDecoderChannels(1));

// 4s: Decoder 2 ON
$steps[] = createStep(4000, getDecoderChannels(2));

// 6s: Decoder 3 ON
$steps[] = createStep(6000, getDecoderChannels(3));

// 8s: Decoder 4 ON
$steps[] = createStep(8000, getDecoderChannels(4));

// 10s: Decoder 5 ON
$steps[] = createStep(10000, getDecoderChannels(5));

// 12s: Decoder 6 ON
$steps[] = createStep(12000, getDecoderChannels(6));

// 14s: Decoder 7 ON
$steps[] = createStep(14000, getDecoderChannels(7));

// 16s: Decoder 8 ON
$steps[] = createStep(16000, getDecoderChannels(8));

// 18s: Decoder 9 ON
$steps[] = createStep(18000, getDecoderChannels(9));

// 20s: Decoder 10 ON
$steps[] = createStep(20000, getDecoderChannels(10));

// ========================================
// VERSE 1 (24-50s): Wave pattern
// ========================================
echo "📍 Section 2: VERSE 1 - Wave Pattern (24-50s)\n";

// Wave moving: 3 decoders at a time
$wavePatterns = [
    [1, 2, 3],
    [2, 3, 4],
    [3, 4, 5],
    [4, 5, 6],
    [5, 6, 7],
    [6, 7, 8],
    [7, 8, 9],
    [8, 9, 10],
    [9, 10, 11],
    [10, 11, 1],
    [11, 1, 2],
];

$time = 24000;
foreach ($wavePatterns as $decoders) {
    $channels = [];
    foreach ($decoders as $dec) {
        $channels = array_merge($channels, getDecoderChannels($dec));
    }
    $steps[] = createStep($time, $channels);
    $time += 2000; // 2 second intervals
}

// ========================================
// CHORUS 1 (50-80s): ALL ON + variations
// ========================================
echo "📍 Section 3: CHORUS 1 - Full Power (50-80s)\n";

// 50s: ALL ON (grand moment!)
$allChannels = range(1, 176);
$steps[] = createStep(50000, $allChannels);

// 55s: Random 140 channels (80% ON - sparkle effect)
$steps[] = createStep(55000, randomChannels(140));

// 60s: ALL ON again
$steps[] = createStep(60000, $allChannels);

// 65s: Random 140 channels
$steps[] = createStep(65000, randomChannels(140));

// 70s: ALL ON
$steps[] = createStep(70000, $allChannels);

// 75s: Random 150 channels
$steps[] = createStep(75000, randomChannels(150));

// 80s: ALL ON
$steps[] = createStep(80000, $allChannels);

// ========================================
// VERSE 2 (80-110s): Alternating patterns
// ========================================
echo "📍 Section 4: VERSE 2 - Alternating (80-110s)\n";

// Odd decoders (1,3,5,7,9,11)
$oddChannels = array_merge(
    getDecoderChannels(1),
    getDecoderChannels(3),
    getDecoderChannels(5),
    getDecoderChannels(7),
    getDecoderChannels(9),
    getDecoderChannels(11)
);

// Even decoders (2,4,6,8,10)
$evenChannels = array_merge(
    getDecoderChannels(2),
    getDecoderChannels(4),
    getDecoderChannels(6),
    getDecoderChannels(8),
    getDecoderChannels(10)
);

// Alternate every 3 seconds
$steps[] = createStep(80000, $oddChannels);
$steps[] = createStep(83000, $evenChannels);
$steps[] = createStep(86000, $oddChannels);
$steps[] = createStep(89000, $evenChannels);
$steps[] = createStep(92000, $oddChannels);
$steps[] = createStep(95000, $evenChannels);
$steps[] = createStep(98000, $oddChannels);
$steps[] = createStep(101000, $evenChannels);
$steps[] = createStep(104000, $oddChannels);
$steps[] = createStep(107000, $evenChannels);
$steps[] = createStep(110000, $oddChannels);

// ========================================
// CHORUS 2 (110-140s): Grand finale build
// ========================================
echo "📍 Section 5: CHORUS 2 - Grand Finale (110-140s)\n";

$steps[] = createStep(110000, $allChannels);
$steps[] = createStep(115000, randomChannels(130));
$steps[] = createStep(120000, $allChannels);
$steps[] = createStep(125000, randomChannels(140));
$steps[] = createStep(130000, $allChannels);
$steps[] = createStep(135000, randomChannels(150));
$steps[] = createStep(140000, $allChannels);

// ========================================
// BRIDGE (140-160s): Slow sparkle
// ========================================
echo "📍 Section 6: BRIDGE - Slow Sparkle (140-160s)\n";

$steps[] = createStep(140000, randomChannels(100));
$steps[] = createStep(145000, randomChannels(90));
$steps[] = createStep(150000, randomChannels(100));
$steps[] = createStep(155000, randomChannels(80));
$steps[] = createStep(160000, randomChannels(100));

// ========================================
// ENDING (160-182s): Fade out decoder by decoder
// ========================================
echo "📍 Section 7: ENDING - Majestic Fade (160-182s)\n";

// Start from all ON
$steps[] = createStep(160000, $allChannels);

// Remove decoder 11, then 10, then 9... (reverse build)
$remainingDecoders = range(1, 11);
$time = 162000;
for ($i = 11; $i >= 1; $i--) {
    $channels = [];
    for ($d = 1; $d < $i; $d++) {
        $channels = array_merge($channels, getDecoderChannels($d));
    }
    $steps[] = createStep($time, $channels);
    $time += 2000; // 2 second intervals
}

// Final: All OFF
$steps[] = createStep(182000, []);

echo "\n✅ Total steps: " . count($steps) . "\n";
echo "✅ Duration: 182 seconds (3:02)\n";
echo "✅ Total channels: 176 (11 × 16)\n\n";

// ========================================
// Generate C header file
// ========================================
echo "📝 Writing to show1_data.h...\n";

$output = "/* TANAH AIRKU CHOREOGRAPHY - AUTO-GENERATED */\n";
$output .= "// Total channels: 176 (11 decoders × 16 channels)\n";
$output .= "// Total steps: " . count($steps) . "\n";
$output .= "// Duration: 182 seconds (3 minutes)\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";

$output .= "#ifndef SHOW1_DATA_H\n";
$output .= "#define SHOW1_DATA_H\n\n";

$output .= "const int show1StepCount = " . count($steps) . ";\n\n";

$output .= "const ShowStep show1Steps[] PROGMEM = {\n";

foreach ($steps as $i => $step) {
    $output .= "  {" . $step['timestamp'] . ", {";
    $output .= implode(', ', $step['channels']);
    $output .= "}}";
    if ($i < count($steps) - 1) {
        $output .= ",\n";
    } else {
        $output .= "\n";
    }
}

$output .= "};\n\n";
$output .= "#endif // SHOW1_DATA_H\n";

// Write to file in standalone_11DECODER_16CH folder
$targetDir = __DIR__ . '/standalone_11DECODER_16CH';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
    echo "📁 Created directory: $targetDir\n";
}

$outputFile = $targetDir . '/show1_data.h';
file_put_contents($outputFile, $output);

echo "✅ File written: $outputFile\n";
echo "📊 File size: " . number_format(filesize($outputFile) / 1024, 2) . " KB\n\n";

echo "========================================\n";
echo "🎉 GENERATION COMPLETE!\n";
echo "========================================\n";
echo "Next steps:\n";
echo "1. Copy standalone_11DECODER_16CH.ino to the same folder\n";
echo "2. Upload to ESP32\n";
echo "3. Enjoy the show!\n";
echo "========================================\n";
?>
