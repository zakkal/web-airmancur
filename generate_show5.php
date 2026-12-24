<?php
/*
 * Auto-generated from Visual Choreography Editor
 * Generated: 19/12/2026, 15:56:28
 * Audio: TANAH AIRKU.mp3
 * Duration: 2 seconds
 * Keyframes: 1
 */

// Output file
$outputFile = __DIR__ . '/standalone_11DECODER_16CH/show3_data.h';

// Decoder channel mapping
$decoderMap = [];
for ($d = 1; $d <= 10; $d++) {
    $start = ($d - 1) * 16;
    $decoderMap[$d] = range($start, $start + 15);
}
$decoderMap[11] = range(160, 166); // Only 7 channels

// Initialize timeline
$steps = [];

// Helper: Add step
function addStep($time, $channels) {
    global $steps;
    $step = array_fill(0, 176, 0);
    foreach ($channels as $ch) {
        if ($ch < 176) {
            $step[$ch] = 255;
        }
    }
    $steps[] = ['time' => $time, 'channels' => $step];
}

echo "🎵 Generating Custom Choreography\n";
echo "Audio: TANAH AIRKU.mp3\n";
echo "Duration: 2 seconds\n";
echo "Keyframes: 1\n\n";

// Keyframe 1: 1s → 2s (1 channels, 1.0s)
addStep(1000, [175]);
addStep(2000, []); // Turn OFF


// Sort by time
usort($steps, function($a, $b) {
    return $a['time'] <=> $b['time'];
});

// Generate C++ header file
echo "\n📝 Writing to: $outputFile\n";

$output = "// Auto-generated from Visual Choreography Editor\n";
$output .= "// Audio: TANAH AIRKU.mp3\n";
$output .= "// Duration: 2 seconds\n";
$output .= "// Keyframes: 1\n\n";

$output .= "const int show3StepCount = " . count($steps) . ";\n\n";

$output .= "const ShowStep show3Steps[] PROGMEM = {\n";
foreach ($steps as $i => $step) {
    $time = $step['time'];
    $channels = $step['channels'];
    
    $output .= "  {" . $time . ", {";
    for ($ch = 0; $ch < 176; $ch++) {
        $output .= $channels[$ch];
        if ($ch < 175) $output .= ",";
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
echo "⏱️  Duration: 2 seconds\n\n";

echo "🚀 NEXT: Update firmware to include Show 3!\n";
?>