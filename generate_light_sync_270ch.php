<?php
/*
 * ==========================================
 * LIGHT CHOREOGRAPHY GENERATOR - 9 × 30CH
 * ==========================================
 * Synchronized with PUMP choreography (11 × 16CH)
 * 
 * MAPPING STRATEGY:
 * - Pompa 11 decoder → Lampu 9 decoder
 * - Pompa decoder pattern → Lampu GROUP pattern
 * - GROUP A (Decoder 1,4,7): Follow pompa 1,4,7
 * - GROUP B (Decoder 2,5,8): Follow pompa 2,5,8
 * - GROUP C (Decoder 3,6,9): Follow pompa 3,6,9
 * 
 * LAMP GROUPS:
 * Group A: Decoder 1, 4, 7 (DMX 1-30, 91-120, 181-210)
 * Group B: Decoder 2, 5, 8 (DMX 31-60, 121-150, 211-240)
 * Group C: Decoder 3, 6, 9 (DMX 61-90, 151-180, 241-270)
 * 
 * Generated: 2026-12-17
 */

// ===== CONFIGURATION =====
$lightDecoders = 9;
$lightChannelsPerDecoder = 30;
$lightTotalChannels = 270;

$pumpDecoders = 11;
$pumpChannelsPerDecoder = 16;
$pumpTotalChannels = 176;

// ===== GROUP MAPPING =====
// Map pump decoder → light decoder groups
$groupMapping = [
    // Pump D1 → Light D1 (Group A)
    1 => [1],
    // Pump D2 → Light D2 (Group B)
    2 => [2],
    // Pump D3 → Light D3 (Group C)
    3 => [3],
    // Pump D4 → Light D4 (Group A)
    4 => [4],
    // Pump D5 → Light D5 (Group B)
    5 => [5],
    // Pump D6 → Light D6 (Group C)
    6 => [6],
    // Pump D7 → Light D7 (Group A)
    7 => [7],
    // Pump D8 → Light D8 (Group B)
    8 => [8],
    // Pump D9 → Light D9 (Group C)
    9 => [9],
    // Pump D10 → Light D1,4,7 (all Group A)
    10 => [1, 4, 7],
    // Pump D11 → Light D2,5,8 (all Group B)
    11 => [2, 5, 8],
];

// ===== PUMP CHOREOGRAPHY (from show1_data.h) =====
// Simplified version - key timestamps
$pumpPattern = [
    // Intro: Decoder-by-decoder build (0-20s)
    ['time' => 0, 'pattern' => 'all_off'],
    ['time' => 2000, 'pattern' => 'decoder', 'decoder' => 1],  // D1 ON
    ['time' => 4000, 'pattern' => 'decoder', 'decoder' => 2],  // D2 ON
    ['time' => 6000, 'pattern' => 'decoder', 'decoder' => 3],  // D3 ON
    ['time' => 8000, 'pattern' => 'decoder', 'decoder' => 4],  // D4 ON
    ['time' => 10000, 'pattern' => 'decoder', 'decoder' => 5], // D5 ON
    ['time' => 12000, 'pattern' => 'decoder', 'decoder' => 6], // D6 ON
    ['time' => 14000, 'pattern' => 'decoder', 'decoder' => 7], // D7 ON
    ['time' => 16000, 'pattern' => 'decoder', 'decoder' => 8], // D8 ON
    ['time' => 18000, 'pattern' => 'decoder', 'decoder' => 9], // D9 ON
    ['time' => 20000, 'pattern' => 'decoder', 'decoder' => 10], // D10 ON
    
    // Wave pattern (24-50s)
    ['time' => 24000, 'pattern' => 'group', 'decoders' => [1, 2, 3]], // First 3
    ['time' => 26000, 'pattern' => 'group', 'decoders' => [2, 3, 4]], // Wave +1
    ['time' => 28000, 'pattern' => 'group', 'decoders' => [3, 4, 5]], // Wave +1
    ['time' => 30000, 'pattern' => 'group', 'decoders' => [4, 5, 6]], // Wave +1
    ['time' => 32000, 'pattern' => 'group', 'decoders' => [5, 6, 7]], // Wave +1
    ['time' => 34000, 'pattern' => 'group', 'decoders' => [6, 7, 8]], // Wave +1
    ['time' => 36000, 'pattern' => 'group', 'decoders' => [7, 8, 9]], // Wave +1
    ['time' => 38000, 'pattern' => 'group', 'decoders' => [8, 9, 10]], // Wave +1
    ['time' => 40000, 'pattern' => 'group', 'decoders' => [9, 10, 11]], // Wave +1
    
    // Full power + sparkle (50-80s)
    ['time' => 42000, 'pattern' => 'group', 'decoders' => [1, 10, 11]], // Edge highlight
    ['time' => 44000, 'pattern' => 'group', 'decoders' => [1, 2, 11]], // Rotate
    ['time' => 50000, 'pattern' => 'all_on'], // ALL ON
    ['time' => 55000, 'pattern' => 'sparkle'], // Random sparkle
    ['time' => 60000, 'pattern' => 'all_on'], // Back to full
    ['time' => 65000, 'pattern' => 'sparkle'], // Sparkle again
    ['time' => 70000, 'pattern' => 'all_on'], // Full
    ['time' => 75000, 'pattern' => 'sparkle'], // Sparkle
    ['time' => 80000, 'pattern' => 'all_on'], // Full
    
    // Alternating odd/even (80-110s)
    ['time' => 80000, 'pattern' => 'group', 'decoders' => [1, 3, 5, 7, 9, 11]], // Odd
    ['time' => 83000, 'pattern' => 'group', 'decoders' => [2, 4, 6, 8, 10]], // Even
    ['time' => 86000, 'pattern' => 'group', 'decoders' => [1, 3, 5, 7, 9, 11]], // Odd
    ['time' => 89000, 'pattern' => 'group', 'decoders' => [2, 4, 6, 8, 10]], // Even
    ['time' => 92000, 'pattern' => 'group', 'decoders' => [1, 3, 5, 7, 9, 11]], // Odd
    ['time' => 95000, 'pattern' => 'group', 'decoders' => [2, 4, 6, 8, 10]], // Even
    ['time' => 98000, 'pattern' => 'group', 'decoders' => [1, 3, 5, 7, 9, 11]], // Odd
    ['time' => 101000, 'pattern' => 'group', 'decoders' => [2, 4, 6, 8, 10]], // Even
    ['time' => 104000, 'pattern' => 'group', 'decoders' => [1, 3, 5, 7, 9, 11]], // Odd
    ['time' => 107000, 'pattern' => 'group', 'decoders' => [2, 4, 6, 8, 10]], // Even
    ['time' => 110000, 'pattern' => 'group', 'decoders' => [1, 3, 5, 7, 9, 11]], // Odd
    
    // Grand finale (110-140s)
    ['time' => 110000, 'pattern' => 'all_on'], // ALL ON
    ['time' => 115000, 'pattern' => 'sparkle'], // Sparkle
    ['time' => 120000, 'pattern' => 'all_on'], // Full
    
    // Slow fadeout (140-182s)
    ['time' => 140000, 'pattern' => 'group', 'decoders' => [1, 2, 3, 4, 5, 6, 7, 8, 9]], // 9 decoders
    ['time' => 145000, 'pattern' => 'group', 'decoders' => [1, 2, 3, 4, 5, 6, 7, 8]], // -1
    ['time' => 150000, 'pattern' => 'group', 'decoders' => [1, 2, 3, 4, 5, 6, 7]], // -1
    ['time' => 155000, 'pattern' => 'group', 'decoders' => [1, 2, 3, 4, 5, 6]], // -1
    ['time' => 160000, 'pattern' => 'group', 'decoders' => [1, 2, 3, 4, 5]], // -1
    ['time' => 165000, 'pattern' => 'group', 'decoders' => [1, 2, 3, 4]], // -1
    ['time' => 170000, 'pattern' => 'group', 'decoders' => [1, 2, 3]], // -1
    ['time' => 175000, 'pattern' => 'group', 'decoders' => [1, 2]], // -1
    ['time' => 180000, 'pattern' => 'decoder', 'decoder' => 1], // Last one
    ['time' => 182000, 'pattern' => 'all_off'], // END
];

// ===== GENERATE LIGHT STEPS =====
$steps = [];

foreach ($pumpPattern as $pumpStep) {
    $lightChannels = array_fill(0, $lightTotalChannels, 0); // All OFF
    
    switch ($pumpStep['pattern']) {
        case 'all_off':
            // All OFF (already set)
            break;
            
        case 'all_on':
            // All ON
            $lightChannels = array_fill(0, $lightTotalChannels, 255);
            break;
            
        case 'decoder':
            // Single pump decoder → mapped light decoders
            $pumpDecoder = $pumpStep['decoder'];
            if (isset($groupMapping[$pumpDecoder])) {
                foreach ($groupMapping[$pumpDecoder] as $lightDecoder) {
                    $startCh = ($lightDecoder - 1) * $lightChannelsPerDecoder;
                    $endCh = $startCh + $lightChannelsPerDecoder;
                    for ($ch = $startCh; $ch < $endCh; $ch++) {
                        $lightChannels[$ch] = 255;
                    }
                }
            }
            break;
            
        case 'group':
            // Multiple pump decoders → mapped light decoders
            foreach ($pumpStep['decoders'] as $pumpDecoder) {
                if (isset($groupMapping[$pumpDecoder])) {
                    foreach ($groupMapping[$pumpDecoder] as $lightDecoder) {
                        if ($lightDecoder <= 9) { // Valid light decoder
                            $startCh = ($lightDecoder - 1) * $lightChannelsPerDecoder;
                            $endCh = $startCh + $lightChannelsPerDecoder;
                            for ($ch = $startCh; $ch < $endCh; $ch++) {
                                $lightChannels[$ch] = 255;
                            }
                        }
                    }
                }
            }
            break;
            
        case 'sparkle':
            // Random sparkle effect
            for ($i = 0; $i < $lightTotalChannels; $i++) {
                $lightChannels[$i] = (mt_rand(0, 100) < 70) ? 255 : 0; // 70% ON
            }
            break;
    }
    
    $steps[] = [
        'timestamp' => $pumpStep['time'],
        'channels' => $lightChannels
    ];
}

// ===== GENERATE OUTPUT FILE =====
$output = "/* LIGHT CHOREOGRAPHY - AUTO-GENERATED */\n";
$output .= "// Total channels: 270 (9 decoders × 30 channels)\n";
$output .= "// Synced with: PUMP (11 decoders × 16 channels)\n";
$output .= "// Total steps: " . count($steps) . "\n";
$output .= "// Duration: 182 seconds (3:02 minutes)\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";

$output .= "#ifndef SHOW1_DATA_H\n";
$output .= "#define SHOW1_DATA_H\n\n";

$output .= "const int show1StepCount = " . count($steps) . ";\n\n";

$output .= "const ShowStep show1Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = implode(', ', $step['channels']);
    $output .= "  {" . $step['timestamp'] . ", {" . $channelStr . "}}";
    
    if ($index < count($steps) - 1) {
        $output .= ",\n";
    } else {
        $output .= "\n";
    }
}

$output .= "};\n\n";
$output .= "#endif\n";

// Save to file
$outputFile = __DIR__ . '/standalone_9DECODER_30CH_LIGHT/show1_data.h';
$outputDir = dirname($outputFile);

if (!is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

file_put_contents($outputFile, $output);

echo "✅ Light choreography generated!\n";
echo "📁 File: $outputFile\n";
echo "📊 Steps: " . count($steps) . "\n";
echo "⏱️  Duration: 182 seconds (3:02)\n";
echo "💡 Channels: 270 (9 × 30CH)\n";
echo "🔗 Synced with: PUMP (11 × 16CH)\n\n";

echo "GROUP MAPPING:\n";
echo "  Group A (D1,4,7): Follow pump pattern\n";
echo "  Group B (D2,5,8): Follow pump pattern\n";
echo "  Group C (D3,6,9): Follow pump pattern\n\n";

echo "✅ Ready to compile!\n";
?>
