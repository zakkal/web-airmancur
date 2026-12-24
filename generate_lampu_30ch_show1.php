<?php
/*
 * ==============================================
 * LAMPU CHOREOGRAPHY GENERATOR - 30CH SYSTEM
 * ==============================================
 * Hardware: 9 Decoder × 30 Channels = 270 Total
 * 
 * GROUP CONFIGURATION:
 * - Group A: Decoder 1,2,3 (DMX 1-90)
 * - Group B: Decoder 4,5,6 (DMX 91-180)
 * - Group C: Decoder 7,8,9 (DMX 181-270)
 * 
 * PATTERN:
 * 0:00-0:30 → Group A only (intro)
 * 0:30-1:00 → Group B only
 * 1:00-1:30 → Group C only
 * 1:30-2:00 → Group A + B (combine)
 * 2:00-2:30 → Group B + C (combine)
 * 2:30-3:00 → Group A + C (combine)
 * 3:00-3:30 → ALL Groups (grand)
 * 3:30-4:00 → Rotation A→B→C→ALL
 * 4:00-END  → Loop back or ALL stay
 * 
 * AUTO START: Yes (loop continuously)
 * NO OFF: Semua nyala sesuai group, gak ada yg mati!
 */

// Output file
$outputFile = __DIR__ . '/standalone_9DECODER_30CH/show1_data.h';

// Group definitions (DMX channel ranges)
$groupA = range(0, 89);    // Decoder 1,2,3: DMX 1-90 (index 0-89)
$groupB = range(90, 179);  // Decoder 4,5,6: DMX 91-180 (index 90-179)
$groupC = range(180, 269); // Decoder 7,8,9: DMX 181-270 (index 180-269)

// Initialize timeline
$steps = [];

// Helper: Add step
function addStep($time, $channels) {
    global $steps;
    $step = array_fill(0, 270, 0);
    foreach ($channels as $ch) {
        if ($ch < 270) {
            $step[$ch] = 255;
        }
    }
    $steps[] = ['time' => $time, 'channels' => $step];
}

echo "🎨 Generating LAMPU Choreography - 30CH System\n";
echo "Groups: A (1-3), B (4-6), C (7-9)\n";
echo "Duration: ~5 minutes (auto loop)\n\n";

// === SECTION 1: Group A Intro (0:00-0:30) ===
echo "⏱️  0:00-0:30 → Group A (Decoder 1,2,3)\n";
addStep(0, $groupA);        // Start: Group A ON
addStep(30000, $groupA);    // Hold for 30s

// === SECTION 2: Group B (0:30-1:00) ===
echo "⏱️  0:30-1:00 → Group B (Decoder 4,5,6)\n";
addStep(30000, $groupB);    // Switch to Group B
addStep(60000, $groupB);    // Hold for 30s

// === SECTION 3: Group C (1:00-1:30) ===
echo "⏱️  1:00-1:30 → Group C (Decoder 7,8,9)\n";
addStep(60000, $groupC);    // Switch to Group C
addStep(90000, $groupC);    // Hold for 30s

// === SECTION 4: Group A + B Combine (1:30-2:00) ===
echo "⏱️  1:30-2:00 → Group A + B (Combine)\n";
$combine_AB = array_merge($groupA, $groupB);
addStep(90000, $combine_AB);  // Groups A+B ON
addStep(120000, $combine_AB); // Hold for 30s

// === SECTION 5: Group B + C Combine (2:00-2:30) ===
echo "⏱️  2:00-2:30 → Group B + C (Combine)\n";
$combine_BC = array_merge($groupB, $groupC);
addStep(120000, $combine_BC); // Groups B+C ON
addStep(150000, $combine_BC); // Hold for 30s

// === SECTION 6: Group A + C Combine (2:30-3:00) ===
echo "⏱️  2:30-3:00 → Group A + C (Combine)\n";
$combine_AC = array_merge($groupA, $groupC);
addStep(150000, $combine_AC); // Groups A+C ON
addStep(180000, $combine_AC); // Hold for 30s

// === SECTION 7: ALL Groups Grand (3:00-3:30) ===
echo "⏱️  3:00-3:30 → ALL Groups (Grand Finale)\n";
$all = array_merge($groupA, $groupB, $groupC);
addStep(180000, $all);    // ALL ON
addStep(210000, $all);    // Hold for 30s

// === SECTION 8: Rotation Pattern (3:30-4:30) ===
echo "⏱️  3:30-4:30 → Rotation A→B→C→ALL (10s each)\n";

// 3:30-3:40: Group A
addStep(210000, $groupA);
addStep(220000, $groupA);

// 3:40-3:50: Group B
addStep(220000, $groupB);
addStep(230000, $groupB);

// 3:50-4:00: Group C
addStep(230000, $groupC);
addStep(240000, $groupC);

// 4:00-4:10: ALL
addStep(240000, $all);
addStep(250000, $all);

// 4:10-4:20: Group A+B
addStep(250000, $combine_AB);
addStep(260000, $combine_AB);

// 4:20-4:30: Group B+C
addStep(260000, $combine_BC);
addStep(270000, $combine_BC);

// === SECTION 9: Final Grand ALL (4:30-5:00) ===
echo "⏱️  4:30-5:00 → Final Grand ALL\n";
addStep(270000, $all);
addStep(300000, $all);    // Hold until 5 minutes

// Sort by time
usort($steps, function($a, $b) {
    return $a['time'] <=> $b['time'];
});

// Generate C++ header file
echo "\n📝 Writing to: $outputFile\n";

// Create directory if not exists
$dir = dirname($outputFile);
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
    echo "📁 Created directory: $dir\n";
}

$output = "// Auto-generated LAMPU Choreography - 30CH System\n";
$output .= "// 9 Decoder × 30 Channels = 270 Total\n";
$output .= "// Groups: A (1-3), B (4-6), C (7-9)\n";
$output .= "// Duration: ~5 minutes (300 seconds)\n";
$output .= "// Auto Loop: YES\n\n";

$output .= "const int show1StepCount = " . count($steps) . ";\n\n";

$output .= "const ShowStep show1Steps[] PROGMEM = {\n";
foreach ($steps as $i => $step) {
    $time = $step['time'];
    $channels = $step['channels'];
    
    $output .= "  {" . $time . ", {";
    for ($ch = 0; $ch < 270; $ch++) {
        $output .= $channels[$ch];
        if ($ch < 269) $output .= ",";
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
echo "⏱️  Duration: 300 seconds (5:00)\n";
echo "🔁 Auto Loop: Ready\n\n";

echo "📋 PATTERN SUMMARY:\n";
echo "0:00-0:30 → Group A (Decoder 1-3)\n";
echo "0:30-1:00 → Group B (Decoder 4-6)\n";
echo "1:00-1:30 → Group C (Decoder 7-9)\n";
echo "1:30-2:00 → Group A+B\n";
echo "2:00-2:30 → Group B+C\n";
echo "2:30-3:00 → Group A+C\n";
echo "3:00-3:30 → ALL Groups\n";
echo "3:30-4:30 → Rotation (A→B→C→ALL→AB→BC)\n";
echo "4:30-5:00 → Final Grand ALL\n\n";

echo "🚀 NEXT: Create firmware standalone_9DECODER_30CH.ino!\n";
?>
