<?php
/**
 * ========================================
 * LIGHT SHOW - 9 DECODER INTERLEAVED GROUP PATTERN
 * ========================================
 * Pattern: Per Group INTERLEAVED (decoder tersebar)
 * - Group A nyala: Decoder 1, 4, 7 (FULL BRIGHTNESS)
 * - Group B nyala: Decoder 2, 5, 8 (FULL BRIGHTNESS)
 * - Group C nyala: Decoder 3, 6, 9 (FULL BRIGHTNESS)
 * 
 * BUKAN WAVE! Semua channel di group nyala penuh!
 * Decoder tersebar (interleaved), BUKAN sequential!
 * 
 * Hardware: 9 decoders × 30 channels = 270 channels
 * Duration: 3:00 (180 seconds)
 * Interval: 5 detik per group (cepat & jelas)
 * 
 * Generated: 2026-12-19
 */

// Output file
$outputFile = __DIR__ . '/standalone_9DECODER_30CH/light_show_data.h';

// Configuration
$numDecoders = 9;
$channelsPerDecoder = 30;
$totalChannels = $numDecoders * $channelsPerDecoder; // 270 channels

// Groups configuration - INTERLEAVED!
$groups = [
    'A' => [1, 4, 7],      // Decoder 1, 4, 7 (TERSEBAR!)
    'B' => [2, 5, 8],      // Decoder 2, 5, 8 (TERSEBAR!)
    'C' => [3, 6, 9],      // Decoder 3, 6, 9 (TERSEBAR!)
];

// Timing configuration (in seconds)
$intervalPerGroup = 5;     // Tiap group nyala 5 detik (cepat!)
$totalDuration = 180;      // 3 menit

// Initialize channel state
function createEmptyState($totalChannels) {
    return array_fill(0, $totalChannels, 0);
}

// Set decoder channels to FULL BRIGHTNESS (all 30 channels)
function setDecoder(&$state, $decoder, $channelsPerDecoder) {
    $baseIndex = ($decoder - 1) * $channelsPerDecoder;
    for ($i = 0; $i < $channelsPerDecoder; $i++) {
        $state[$baseIndex + $i] = 255;  // FULL BRIGHTNESS!
    }
}

// Convert timestamp to milliseconds
function ts($seconds) {
    return $seconds * 1000;
}

// Keyframes storage
$keyframes = [];

// ========================================
// PATTERN GENERATION - INTERLEAVED GROUPS
// ========================================

echo "🎨 Generating INTERLEAVED GROUP choreography...\n";
echo "📊 Configuration:\n";
echo "   - Decoders: $numDecoders\n";
echo "   - Channels per decoder: $channelsPerDecoder\n";
echo "   - Total channels: $totalChannels\n";
echo "   - Interval per group: {$intervalPerGroup}s\n";
echo "   - Total duration: {$totalDuration}s\n";
echo "\n";
echo "   Groups (INTERLEAVED):\n";
echo "   - A: Decoder 1, 4, 7 (Ch 1-30, 91-120, 181-210)\n";
echo "   - B: Decoder 2, 5, 8 (Ch 31-60, 121-150, 211-240)\n";
echo "   - C: Decoder 3, 6, 9 (Ch 61-90, 151-180, 241-270)\n";
echo "\n";
echo "   PATTERN: Semua channel nyala PENUH per group!\n";
echo "\n";

// START WITH ALL OFF
$state = createEmptyState($totalChannels);
$keyframes[] = [ts(0), $state];
echo "   00:00 - ALL OFF (waiting for start)\n";

$currentTime = $intervalPerGroup;
$groupNames = array_keys($groups);
$numGroups = count($groupNames);
$groupIndex = 0;

while ($currentTime < $totalDuration) {
    $currentGroup = $groupNames[$groupIndex % $numGroups];
    $activeDecoders = $groups[$currentGroup];
    
    // Create state: only current group ON (FULL BRIGHTNESS), others OFF
    $state = createEmptyState($totalChannels);
    foreach ($activeDecoders as $decoder) {
        setDecoder($state, $decoder, $channelsPerDecoder);
    }
    
    $keyframes[] = [ts($currentTime), $state];
    
    // Log progress dengan detail channel
    $decodersStr = implode(',', $activeDecoders);
    $channelRanges = [];
    foreach ($activeDecoders as $dec) {
        $start = (($dec - 1) * $channelsPerDecoder) + 1;
        $end = $dec * $channelsPerDecoder;
        $channelRanges[] = "$start-$end";
    }
    $channelStr = implode(', ', $channelRanges);
    
    echo sprintf("   %02d:%02d - Group %s ON (Dec %s | Ch %s) ✨ FULL!\n", 
                 floor($currentTime / 60), 
                 $currentTime % 60, 
                 $currentGroup, 
                 $decodersStr,
                 $channelStr);
    
    $currentTime += $intervalPerGroup;
    $groupIndex++;
}

// Final OFF state at end
$state = createEmptyState($totalChannels);
$keyframes[] = [ts($totalDuration), $state];
echo "   03:00 - ALL OFF (end of show)\n";

echo "\n";
echo "✅ Pattern generation complete!\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "\n";

// ========================================
// GENERATE C++ CODE
// ========================================

$output = "// Auto-generated: LIGHT SHOW - 9 DECODER INTERLEAVED GROUP\n";
$output .= "// Duration: 3:00 (180 seconds)\n";
$output .= "// Pattern: Group A → B → C (INTERLEAVED, repeat every 15s)\n";
$output .= "// - Group A: Decoder 1,4,7 (Ch 1-30, 91-120, 181-210) FULL\n";
$output .= "// - Group B: Decoder 2,5,8 (Ch 31-60, 121-150, 211-240) FULL\n";
$output .= "// - Group C: Decoder 3,6,9 (Ch 61-90, 151-180, 241-270) FULL\n";
$output .= "// All channels in group at FULL BRIGHTNESS (255)\n";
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
echo "🎭 Show structure:\n";
echo "   - 00:00-00:05: ALL OFF\n";
echo "   - 00:05-00:10: Group A (Dec 1,4,7) FULL BRIGHTNESS\n";
echo "   - 00:10-00:15: Group B (Dec 2,5,8) FULL BRIGHTNESS\n";
echo "   - 00:15-00:20: Group C (Dec 3,6,9) FULL BRIGHTNESS\n";
echo "   - Pattern repeats every 15 seconds\n";
echo "   - Total: " . count($keyframes) . " keyframes for 3 minutes\n";
echo "\n";
echo "🚀 Ready to upload! INTERLEAVED pattern!\n";
