<?php
/*
 * ========================================
 * MIRROR WAVE CHOREOGRAPHY GENERATOR
 * ========================================
 * 9 Decoder = 270 channels (9 × 30)
 * Pattern: Wave Mirror - Luar → Tengah → Luar (SYMMETRICAL!)
 * 
 * Visual Pattern:
 * Decoder:  1  2  3  4  5  6  7  8  9
 * Layout:   L3 L2 L1 LC C  RC R1 R2 R3
 * 
 * Wave dari luar ke tengah:
 * Step 1: 1,9 (paling luar) ████░░░░░░░░░████
 * Step 2: 2,8              ░░░████░░░████░░░
 * Step 3: 3,7              ░░░░░░████░░░░░░░
 * Step 4: 4,6              ░░░░████░████░░░░
 * Step 5: 5 (tengah)       ░░░░░░██░░░░░░░░
 * 
 * Lalu wave dari tengah ke luar:
 * Step 6: 4,6              ░░░░████░████░░░░
 * Step 7: 3,7              ░░░░░░████░░░░░░░
 * Step 8: 2,8              ░░░████░░░████░░░
 * Step 9: 1,9              ████░░░░░░░░░████
 * 
 * Duration: 3:00 (180s)
 * Mode: AUTO LOOP
 */

// Decoder channel mapping
$decoderChannels = [
    1 => [0, 29],      // Decoder 1: Channels 1-30 (array index 0-29)
    2 => [30, 59],     // Decoder 2: Channels 31-60 (array index 30-59)
    3 => [60, 89],     // Decoder 3: Channels 61-90 (array index 60-89)
    4 => [90, 119],    // Decoder 4: Channels 91-120 (array index 90-119)
    5 => [120, 149],   // Decoder 5: Channels 121-150 (array index 120-149)
    6 => [150, 179],   // Decoder 6: Channels 151-180 (array index 150-179)
    7 => [180, 209],   // Decoder 7: Channels 181-210 (array index 180-209)
    8 => [210, 239],   // Decoder 8: Channels 211-240 (array index 210-239)
    9 => [240, 269],   // Decoder 9: Channels 241-270 (array index 240-269)
];

// Mirror wave pattern (dari luar ke tengah, lalu tengah ke luar)
$wavePattern = [
    // === WAVE IN (Luar → Tengah) ===
    [1, 9],    // Paling luar
    [2, 8],    // Layer 2
    [3, 7],    // Layer 3
    [4, 6],    // Layer 4
    [5],       // Center (tengah)
    
    // === WAVE OUT (Tengah → Luar) ===
    [4, 6],    // Layer 4
    [3, 7],    // Layer 3
    [2, 8],    // Layer 2
    [1, 9],    // Paling luar
    
    // === WAVE IN AGAIN ===
    [1, 9],    
    [2, 8],    
    [3, 7],    
    [4, 6],    
    [5],       
    
    // === WAVE OUT AGAIN ===
    [4, 6],    
    [3, 7],    
    [2, 8],    
    [1, 9],    
    
    // === SPECIAL PATTERNS ===
    [1, 2, 3, 4, 5, 6, 7, 8, 9],  // ALL ON (finale moment)
    [],                              // ALL OFF (pause)
    [1, 9],                         // Edges only
    [5],                            // Center only
    [1, 3, 5, 7, 9],               // Odd decoders
    [2, 4, 6, 8],                  // Even decoders
    [1, 2, 3, 4, 5, 6, 7, 8, 9],  // ALL ON again
    [],                              // ALL OFF (ending)
];

// Generate steps
$steps = [];
$timeMs = 0;
$interval = 4000;  // 4 seconds per step (lebih smooth)

foreach ($wavePattern as $decoders) {
    $channels = array_fill(0, 270, 0);  // All OFF
    
    // Set channels ON for selected decoders
    foreach ($decoders as $decoderNum) {
        list($start, $end) = $decoderChannels[$decoderNum];
        for ($i = $start; $i <= $end; $i++) {
            $channels[$i] = 255;  // Full brightness
        }
    }
    
    $decoderStr = empty($decoders) ? 'OFF' : implode(',', $decoders);
    
    $steps[] = [
        'time' => $timeMs,
        'channels' => $channels,
        'decoders' => $decoderStr,
        'description' => getStepDescription($decoders)
    ];
    
    $timeMs += $interval;
}

// Add final step - ALL OFF
$steps[] = [
    'time' => $timeMs,
    'channels' => array_fill(0, 270, 0),
    'decoders' => 'OFF',
    'description' => 'End - All OFF'
];

// Generate C++ header file
function getStepDescription($decoders) {
    if (empty($decoders)) return 'All OFF';
    if (count($decoders) == 9) return 'All ON';
    if ($decoders == [5]) return 'Center only';
    if ($decoders == [1, 9]) return 'Edges (1,9)';
    if ($decoders == [2, 8]) return 'Layer 2 (2,8)';
    if ($decoders == [3, 7]) return 'Layer 3 (3,7)';
    if ($decoders == [4, 6]) return 'Layer 4 (4,6)';
    return 'Decoders: ' . implode(',', $decoders);
}

$output = <<<HEADER
// Auto-generated: MIRROR WAVE SHOW - STABLE VERSION
// 9 Decoders = 270 channels (9 × 30)
// Duration: {$duration}s
// Pattern: Wave Mirror (Symmetrical Left-Right)
// Generated: {$date}
//
// Visual Pattern:
// Decoder:  1  2  3  4  5  6  7  8  9
// Layout:   L3 L2 L1 LC C  RC R1 R2 R3
//
// Wave: Luar → Tengah → Luar (loop)
// Interval: 4 seconds per step
// AUTO LOOP: Show will restart automatically!

const int show1StepCount = COUNT;

const ShowStep show1Steps[] PROGMEM = {
STEPS
};

HEADER;

$date = date('Y-m-d H:i:s');
$duration = $timeMs / 1000;
$stepsCode = '';

foreach ($steps as $i => $step) {
    $channelStr = '{' . implode(',', $step['channels']) . '}';
    $comment = sprintf("// %02d:%02d - %s", 
        floor($step['time'] / 60000), 
        floor(($step['time'] % 60000) / 1000),
        $step['description']
    );
    
    $comma = ($i < count($steps) - 1) ? ',' : '';
    $stepsCode .= "  {{$step['time']}, {$channelStr}}{$comma} {$comment}\n";
}

$output = str_replace('COUNT', count($steps), $output);
$output = str_replace('STEPS', trim($stepsCode), $output);
$output = str_replace('{$date}', $date, $output);
$output = str_replace('{$duration}', $duration, $output);

// Save to file
$filename = 'mirror_wave_show_data.h';
file_put_contents($filename, $output);

echo "✅ Mirror Wave Show generated!\n";
echo "📁 File: $filename\n";
echo "📊 Total steps: " . count($steps) . "\n";
echo "⏱️  Duration: " . $duration . " seconds (" . floor($duration / 60) . ":" . str_pad($duration % 60, 2, '0', STR_PAD_LEFT) . ")\n";
echo "🎨 Interval: 4 seconds per step\n";
echo "\n";
echo "🌊 Wave Pattern:\n";
foreach ($steps as $i => $step) {
    printf("   %02d. %02d:%02d - Decoder %s - %s\n",
        $i + 1,
        floor($step['time'] / 60000),
        floor(($step['time'] % 60000) / 1000),
        str_pad($step['decoders'], 15, ' ', STR_PAD_RIGHT),
        $step['description']
    );
}

echo "\n";
echo "🚀 Next steps:\n";
echo "1. Use this data file in your ESP32 firmware\n";
echo "2. Upload to ESP32 (IP: 192.168.43.52)\n";
echo "3. Enjoy the mirror wave show!\n";
echo "\n";
echo "Pattern Summary:\n";
echo "- Wave dari luar (1,9) ke tengah (5)\n";
echo "- Lalu wave dari tengah (5) ke luar (1,9)\n";
echo "- Repeat with variations\n";
echo "- Finale: ALL ON + special patterns\n";
echo "- Symmetrical & visually stunning! 🎆\n";
?>
