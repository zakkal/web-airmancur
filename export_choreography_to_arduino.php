<?php
/*
 * ========================================
 * EXPORT CHOREOGRAPHY TO ARDUINO CODE
 * ========================================
 * 
 * This script converts choreography data from database (ShowKeyframe)
 * into Arduino C++ code format for standalone ESP32 system.
 * 
 * Usage:
 *   php export_choreography_to_arduino.php <show_id>
 * 
 * Example:
 *   php export_choreography_to_arduino.php 1
 * 
 * Output:
 *   - Arduino code snippet (copy to .ino file)
 *   - Memory usage estimation
 *   - Duration and step count
 * 
 * Author: Kiro AI
 * Date: 2026
 * Version: 1.0.0
 */

require __DIR__.'/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\Show;
use App\Models\ShowKeyframe;

// Bootstrap Laravel
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// ===== CONFIGURATION =====
$SHOW_ID = $argv[1] ?? 1;  // Show ID from command line argument
$PATTERN_DURATION_MS = 180000;  // 3 minutes = 180,000 ms (adjust if needed)

echo "===========================================\n";
echo "CHOREOGRAPHY TO ARDUINO EXPORTER\n";
echo "===========================================\n\n";

// ===== LOAD SHOW DATA =====
echo "Loading Show ID: {$SHOW_ID}...\n";

$show = Show::find($SHOW_ID);
if (!$show) {
    die("❌ Error: Show ID {$SHOW_ID} not found!\n");
}

echo "✓ Show found: {$show->name}\n";
echo "  Description: {$show->description}\n";
echo "  Duration: " . gmdate("i:s", $show->duration) . " minutes\n\n";

// ===== LOAD KEYFRAMES =====
echo "Loading keyframes...\n";

$keyframes = ShowKeyframe::where('show_id', $SHOW_ID)
    ->orderBy('timestamp_ms', 'asc')
    ->get();

if ($keyframes->isEmpty()) {
    die("❌ Error: No keyframes found for Show ID {$SHOW_ID}!\n");
}

echo "✓ Loaded {$keyframes->count()} keyframes\n\n";

// ===== PROCESS KEYFRAMES =====
echo "Processing keyframes...\n";

$steps = [];
foreach ($keyframes as $kf) {
    // Determine type: 0=off, 1=led, 2=pump
    $type = 0;
    if ($kf->r > 0 || $kf->g > 0 || $kf->b > 0) {
        $type = 1;  // LED
    } elseif ($kf->speed > 0) {
        $type = 2;  // Pump
    }
    
    // Map channel (decoder channels to absolute channel 1-210)
    // If your database stores decoder_id and channel separately:
    // $absoluteChannel = (($kf->decoder_id - 1) * 30) + $kf->channel;
    // If database stores absolute channel:
    $absoluteChannel = $kf->channel ?? 1;
    
    $steps[] = [
        'timestamp' => (int)$kf->timestamp_ms,
        'channel' => $absoluteChannel,
        'r' => (int)$kf->r,
        'g' => (int)$kf->g,
        'b' => (int)$kf->b,
        'speed' => (int)$kf->speed,
        'type' => $type,
    ];
}

echo "✓ Processed {$steps->count()} steps\n\n";

// ===== SCALE TO PATTERN DURATION =====
echo "Scaling to pattern duration ({$PATTERN_DURATION_MS}ms = " . ($PATTERN_DURATION_MS / 1000) . "s)...\n";

$originalDuration = $show->duration * 1000; // seconds to ms
$scaleFactor = $PATTERN_DURATION_MS / $originalDuration;

echo "  Original duration: {$originalDuration}ms\n";
echo "  Scale factor: {$scaleFactor}\n";

foreach ($steps as &$step) {
    $step['timestamp'] = (int)($step['timestamp'] * $scaleFactor);
}
unset($step);

echo "✓ Timestamps scaled\n\n";

// ===== GENERATE ARDUINO CODE =====
echo "===========================================\n";
echo "ARDUINO CODE OUTPUT\n";
echo "===========================================\n\n";

// Generate variable name
$showVarName = "musicShow" . $SHOW_ID;
$showStepCountName = $showVarName . "StepCount";
$showDurationName = $showVarName . "Duration";

// Generate description
$description = str_replace(["\n", "\r"], " ", $show->description);
$description = substr($description, 0, 60);  // Limit to 60 chars

echo "// ===== MUSIC SHOW {$SHOW_ID}: " . strtoupper($show->name) . " =====\n";
echo "// {$description}\n";
echo "// Pattern duration: " . ($PATTERN_DURATION_MS / 1000) . "s, Steps: " . count($steps) . "\n";
echo "const PROGMEM ShowStep {$showVarName}[] = {\n";

// Generate steps (compact format)
$lineBuffer = "  ";
$lineCount = 0;

foreach ($steps as $i => $step) {
    $stepCode = sprintf(
        "{%d, %d, %d, %d, %d, %d, %d}",
        $step['timestamp'],
        $step['channel'],
        $step['r'],
        $step['g'],
        $step['b'],
        $step['speed'],
        $step['type']
    );
    
    // Add comma if not last
    if ($i < count($steps) - 1) {
        $stepCode .= ",";
    }
    
    // Check if adding this step exceeds line width (80 chars)
    if (strlen($lineBuffer . $stepCode) > 78) {
        echo $lineBuffer . "\n";
        $lineBuffer = "  " . $stepCode;
        $lineCount++;
    } else {
        if ($lineBuffer !== "  ") {
            $lineBuffer .= " ";
        }
        $lineBuffer .= $stepCode;
    }
}

// Print remaining buffer
if ($lineBuffer !== "  ") {
    echo $lineBuffer . "\n";
}

echo "};\n";
echo "const int {$showStepCountName} = sizeof({$showVarName}) / sizeof(ShowStep);\n";
echo "const unsigned long {$showDurationName} = {$PATTERN_DURATION_MS}; // " . ($PATTERN_DURATION_MS / 1000) . " seconds\n\n";

// ===== STATISTICS =====
echo "===========================================\n";
echo "STATISTICS\n";
echo "===========================================\n\n";

$stepCount = count($steps);
$memoryUsage = $stepCount * 10;  // Each ShowStep = 10 bytes (approx)
$durationSeconds = $PATTERN_DURATION_MS / 1000;
$durationMinutes = $durationSeconds / 60;

echo "Show Name:        {$show->name}\n";
echo "Steps:            {$stepCount}\n";
echo "Duration:         {$durationSeconds}s ({$durationMinutes} minutes)\n";
echo "Memory Usage:     ~{$memoryUsage} bytes (~" . round($memoryUsage / 1024, 2) . " KB)\n";
echo "Storage:          PROGMEM (Flash)\n";
echo "Pattern Type:     ";

if ($show->duration <= 180) {
    echo "Single pattern (no loop needed)\n";
} else {
    $loopCount = ceil($show->duration / ($PATTERN_DURATION_MS / 1000));
    echo "Loop pattern ({$loopCount}× loops for full duration)\n";
}

echo "\n";

// ===== CHANNEL USAGE ANALYSIS =====
echo "===========================================\n";
echo "CHANNEL USAGE\n";
echo "===========================================\n\n";

$channelsUsed = [];
foreach ($steps as $step) {
    $channelsUsed[$step['channel']] = true;
}

echo "Channels used: " . count($channelsUsed) . " / 210\n";
echo "Channels: " . implode(", ", array_keys($channelsUsed)) . "\n\n";

// LED vs Pump breakdown
$ledSteps = array_filter($steps, fn($s) => $s['type'] === 1);
$pumpSteps = array_filter($steps, fn($s) => $s['type'] === 2);
$offSteps = array_filter($steps, fn($s) => $s['type'] === 0);

echo "Step types:\n";
echo "  LED steps:  " . count($ledSteps) . " (" . round(count($ledSteps) / $stepCount * 100, 1) . "%)\n";
echo "  Pump steps: " . count($pumpSteps) . " (" . round(count($pumpSteps) / $stepCount * 100, 1) . "%)\n";
echo "  Off steps:  " . count($offSteps) . " (" . round(count($offSteps) / $stepCount * 100, 1) . "%)\n";
echo "\n";

// ===== INTEGRATION INSTRUCTIONS =====
echo "===========================================\n";
echo "INTEGRATION INSTRUCTIONS\n";
echo "===========================================\n\n";

echo "1. Copy the generated code above\n";
echo "2. Paste into esp32_standalone_fountain.ino\n";
echo "3. Replace existing {$showVarName}[] array\n";
echo "4. Update playMusicShow() function:\n";
echo "   \n";
echo "   if (showId == {$SHOW_ID}) {\n";
echo "     currentShow = {$showVarName};\n";
echo "     currentShowSteps = {$showStepCountName};\n";
echo "     patternDuration = {$showDurationName};\n";
echo "   }\n";
echo "5. Compile and upload to ESP32\n";
echo "6. Test show on Nextion button {$SHOW_ID}\n\n";

// ===== WARNINGS =====
if ($memoryUsage > 50000) {
    echo "⚠️  WARNING: Large memory usage! Consider:\n";
    echo "   - Reducing step count (simplify choreography)\n";
    echo "   - Increasing time between steps\n";
    echo "   - Using shorter pattern duration\n\n";
}

if (count($channelsUsed) > 100) {
    echo "⚠️  WARNING: Using many channels (> 100)!\n";
    echo "   This may cause DMX update delays.\n\n";
}

echo "===========================================\n";
echo "✅ EXPORT COMPLETE!\n";
echo "===========================================\n";
?>
