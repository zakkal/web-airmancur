<?php
/*
 * ========================================
 * RGB COLOR CHANGING CHOREOGRAPHY GENERATOR
 * ========================================
 * 1 Decoder = 30 channels (10 RGB lights)
 * Pattern: Color changing dengan variasi warna
 * 
 * Warna yang dipakai:
 * - Merah (Red)
 * - Biru (Blue)
 * - Hijau (Green)
 * - Kuning (Yellow)
 * - Ungu (Purple/Magenta)
 * - Cyan
 * - Putih (White)
 * - Orange
 * 
 * Semua light nyala warna yang sama di tiap detik
 */

// RGB Color definitions (R, G, B)
$colors = [
    'RED'     => [255, 0, 0],      // Merah
    'BLUE'    => [0, 0, 255],      // Biru
    'GREEN'   => [0, 255, 0],      // Hijau
    'YELLOW'  => [255, 255, 0],    // Kuning
    'PURPLE'  => [255, 0, 255],    // Ungu
    'CYAN'    => [0, 255, 255],    // Cyan
    'WHITE'   => [255, 255, 255],  // Putih
    'ORANGE'  => [255, 128, 0],    // Orange
];

// Color sequence (urutan warna yang muncul)
$colorSequence = [
    'RED',     // 0s - Merah
    'BLUE',    // 3s - Biru
    'GREEN',   // 6s - Hijau
    'YELLOW',  // 9s - Kuning
    'PURPLE',  // 12s - Ungu
    'CYAN',    // 15s - Cyan
    'WHITE',   // 18s - Putih
    'ORANGE',  // 21s - Orange
    'RED',     // 24s - Merah lagi
    'BLUE',    // 27s - Biru lagi
    'GREEN',   // 30s - Hijau lagi
    'YELLOW',  // 33s - Kuning lagi
    'PURPLE',  // 36s - Ungu lagi
    'CYAN',    // 39s - Cyan lagi
    'WHITE',   // 42s - Putih lagi
    'ORANGE',  // 45s - Orange lagi
    'RED',     // 48s - Merah
    'BLUE',    // 51s - Biru
    'GREEN',   // 54s - Hijau
    'YELLOW',  // 57s - Kuning
];

$steps = [];
$duration = 3; // 3 detik per warna

// Generate steps
$timeMs = 0;
foreach ($colorSequence as $colorName) {
    $rgb = $colors[$colorName];
    $channels = [];
    
    // Fill 30 channels (10 RGB lights)
    for ($light = 0; $light < 10; $light++) {
        $channels[] = $rgb[0]; // Red channel
        $channels[] = $rgb[1]; // Green channel
        $channels[] = $rgb[2]; // Blue channel
    }
    
    $steps[] = [
        'time' => $timeMs,
        'channels' => $channels,
        'color' => $colorName
    ];
    
    $timeMs += ($duration * 1000); // next color
}

// Generate C++ header file
$output = <<<HEADER
// Auto-generated: RGB COLOR CHANGING SHOW
// 1 Decoder = 30 channels (10 RGB lights)
// Duration: 60 seconds
// Pattern: Color changing (Merah → Biru → Hijau → Kuning → Ungu → Cyan → Putih → Orange)
// Generated: {$date}

const int show1StepCount = COUNT;

const ShowStep show1Steps[] PROGMEM = {
STEPS
};

HEADER;

$date = date('Y-m-d H:i:s');
$stepsCode = '';

foreach ($steps as $i => $step) {
    $channelStr = implode(',', $step['channels']);
    $comment = sprintf("// %02d:%02d - %s", 
        floor($step['time'] / 60000), 
        floor(($step['time'] % 60000) / 1000),
        $step['color']
    );
    
    $comma = ($i < count($steps) - 1) ? ',' : '';
    $stepsCode .= "  {{$step['time']}, {{$channelStr}}}{$comma} {$comment}\n";
}

$output = str_replace('COUNT', count($steps), $output);
$output = str_replace('STEPS', trim($stepsCode), $output);
$output = str_replace('{$date}', $date, $output);

// Save to file
$filename = 'rgb_color_show_data.h';
file_put_contents($filename, $output);

echo "✅ RGB Color Show generated!\n";
echo "📁 File: $filename\n";
echo "📊 Total steps: " . count($steps) . "\n";
echo "⏱️  Duration: " . ($timeMs / 1000) . " seconds\n";
echo "\n";
echo "🎨 Color sequence:\n";
foreach ($steps as $i => $step) {
    printf("   %02d. %02d:%02d - %s (R:%d G:%d B:%d)\n",
        $i + 1,
        floor($step['time'] / 60000),
        floor(($step['time'] % 60000) / 1000),
        $step['color'],
        $step['channels'][0],
        $step['channels'][1],
        $step['channels'][2]
    );
}

echo "\n";
echo "🚀 Next steps:\n";
echo "1. Use this data file in your ESP32 firmware\n";
echo "2. Upload to ESP32\n";
echo "3. Enjoy the RGB color show!\n";
?>
