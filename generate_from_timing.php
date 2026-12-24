<?php
/**
 * ========================================
 * LIGHT SHOW - GENERATE FROM TIMING FILE
 * ========================================
 * Reads timing from: light_show_timing.txt
 * Generates: standalone_9DECODER_30CH/light_show_data.h
 * 
 * Format timing file:
 *   DETIK | GROUP | DECODER
 *   5     | A     | 1,4,7
 *   10    | B     | 2,5,8
 * 
 * Generated: 2026-12-19
 */

// Files
$timingFile = __DIR__ . '/light_show_timing.txt';
$outputFile = __DIR__ . '/standalone_9DECODER_30CH/light_show_data.h';

// Configuration
$numDecoders = 9;
$channelsPerDecoder = 30;
$totalChannels = $numDecoders * $channelsPerDecoder; // 270 channels

// Group to decoder mapping
$groupMap = [
    'A' => [1, 4, 7],
    'B' => [2, 5, 8],
    'C' => [3, 6, 9],
];

// Initialize channel state
function createEmptyState($totalChannels) {
    return array_fill(0, $totalChannels, 0);
}

// Set decoder channels to FULL BRIGHTNESS
function setDecoder(&$state, $decoder, $channelsPerDecoder) {
    $baseIndex = ($decoder - 1) * $channelsPerDecoder;
    for ($i = 0; $i < $channelsPerDecoder; $i++) {
        $state[$baseIndex + $i] = 255;
    }
}

// Convert timestamp to milliseconds
function ts($seconds) {
    return $seconds * 1000;
}

// ========================================
// READ TIMING FILE
// ========================================

echo "🎨 Generating from timing file...\n";
echo "📄 Reading: $timingFile\n\n";

if (!file_exists($timingFile)) {
    die("❌ Error: Timing file not found!\n");
}

$lines = file($timingFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$keyframes = [];
$totalDuration = 0;

echo "📊 Parsing timing...\n";

foreach ($lines as $lineNum => $line) {
    // Skip comments and headers
    if (trim($line) == '' || $line[0] == '#') {
        continue;
    }
    
    // Parse: DETIK | GROUP | DECODER
    $parts = array_map('trim', explode('|', $line));
    if (count($parts) != 3) {
        continue;
    }
    
    $seconds = (int)$parts[0];
    $group = strtoupper($parts[1]);
    
    // Create state
    $state = createEmptyState($totalChannels);
    
    if ($group == 'OFF') {
        // All OFF
        echo sprintf("   %02d:%02d - ALL OFF\n", 
                     floor($seconds / 60), 
                     $seconds % 60);
    } elseif ($group == 'END') {
        // End marker
        $totalDuration = $seconds;
        echo sprintf("   %02d:%02d - END (total duration: %ds)\n", 
                     floor($seconds / 60), 
                     $seconds % 60,
                     $seconds);
    } elseif (isset($groupMap[$group])) {
        // Turn on group
        $decoders = $groupMap[$group];
        foreach ($decoders as $decoder) {
            setDecoder($state, $decoder, $channelsPerDecoder);
        }
        
        $decodersStr = implode(',', $decoders);
        echo sprintf("   %02d:%02d - Group %s ON (Dec %s) ✨\n", 
                     floor($seconds / 60), 
                     $seconds % 60, 
                     $group, 
                     $decodersStr);
    } else {
        echo "   ⚠️  Unknown group: $group at line " . ($lineNum + 1) . "\n";
        continue;
    }
    
    $keyframes[] = [ts($seconds), $state];
}

echo "\n";
echo "✅ Timing parsed successfully!\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "⏱️  Duration: {$totalDuration}s (" . gmdate("i:s", $totalDuration) . ")\n";
echo "\n";

// ========================================
// GENERATE C++ CODE
// ========================================

$output = "// Auto-generated: LIGHT SHOW - FROM TIMING FILE\n";
$output .= "// Source: light_show_timing.txt\n";
$output .= "// Duration: {$totalDuration}s\n";
$output .= "// Pattern: INTERLEAVED GROUP (A=1,4,7 | B=2,5,8 | C=3,6,9)\n";
$output .= "// All channels in group at FULL BRIGHTNESS (255)\n";
$output .= "// AUTO LOOP: Show will restart automatically!\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";
$output .= "const int show1StepCount = " . count($keyframes) . ";\n\n";
$output .= "const ShowStep show1Steps[] PROGMEM = {\n";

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

echo "✅ Light show generated successfully!\n";
echo "📄 Output: $outputFile\n";
echo "\n";
echo "🎭 Summary:\n";
echo "   - " . count($keyframes) . " keyframes\n";
echo "   - {$totalDuration} seconds duration\n";
echo "   - AUTO LOOP enabled (restarts automatically)\n";
echo "\n";
echo "🚀 Ready to upload to ESP32!\n";
echo "\n";
echo "💡 To edit timing:\n";
echo "   1. Edit: light_show_timing.txt\n";
echo "   2. Run: php generate_from_timing.php\n";
echo "   3. Upload to ESP32\n";
