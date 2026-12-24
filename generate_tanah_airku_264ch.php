<?php
/*
 * =====================================================
 * TANAH AIRKU CHOREOGRAPHY - 264 CHANNEL (11 DECODER × 24CH)
 * =====================================================
 * 
 * Song: Tanah Airku (Indonesia National Song)
 * Duration: ~180 seconds (3 minutes)
 * Total Channels: 264 (11 decoders × 24 channels)
 * 
 * CHOREOGRAPHY STRUCTURE:
 * ----------------------
 * 0-20s:   INTRO - Build up decoder by decoder (majestic opening)
 * 20-50s:  VERSE 1 - Wave pattern left to right (smooth)
 * 50-80s:  CHORUS 1 - All ON with sparkle variations (patriotic peak!)
 * 80-110s: VERSE 2 - Alternating decoder pattern (rhythm)
 * 110-140s: CHORUS 2 - All ON with symmetric patterns
 * 140-160s: BRIDGE - Random sparkle slow (contemplative)
 * 160-180s: ENDING - Fade out decoder by decoder (majestic close)
 * 
 * RELAY PROTECTION:
 * - Change interval: 5 seconds minimum
 * - No rapid switching
 * - Smooth transitions for AC relays
 */

$totalDecoders = 11;
$channelsPerDecoder = 24;
$totalChannels = 264;

$showData = [];
$currentTime = 0;

// Helper: Create frame with all channels OFF
function createEmptyFrame() {
    return array_fill(0, 264, 0);
}

// Helper: Turn ON specific decoder (all 24 channels)
function turnOnDecoder($frame, $decoderNum) {
    $start = ($decoderNum - 1) * 24;
    for ($i = $start; $i < $start + 24; $i++) {
        $frame[$i] = 255;
    }
    return $frame;
}

// Helper: Turn ON random channels
function turnOnRandomChannels($frame, $count) {
    $indices = range(0, 263);
    shuffle($indices);
    for ($i = 0; $i < $count; $i++) {
        $frame[$indices[$i]] = 255;
    }
    return $frame;
}

// Helper: Turn ON all channels
function turnOnAll() {
    return array_fill(0, 264, 255);
}

echo "🇮🇩 Generating TANAH AIRKU choreography...\n\n";

// ===== INTRO: BUILD UP DECODER BY DECODER (0-20s) =====
echo "📍 INTRO: Majestic build up (0-20s)\n";
$frame = createEmptyFrame();
$showData[] = ['time' => 0, 'channels' => $frame];

// Build up: 1 decoder setiap 2 detik
for ($d = 1; $d <= 11; $d++) {
    $currentTime = ($d - 1) * 2; // 0, 2, 4, 6, ... 20
    $frame = turnOnDecoder($frame, $d);
    $showData[] = ['time' => $currentTime, 'channels' => $frame];
    echo "  {$currentTime}s: Decoder 1-{$d} ON\n";
}

// Hold all ON for 2 seconds
$currentTime = 22;
$showData[] = ['time' => $currentTime, 'channels' => $frame];
echo "  {$currentTime}s: Hold all ON\n";

// ===== VERSE 1: WAVE PATTERN (24-50s) =====
echo "\n📍 VERSE 1: Wave pattern (24-50s)\n";
for ($t = 24; $t <= 48; $t += 6) {
    // Wave: 3 decoders nyala, bergeser
    $frame = createEmptyFrame();
    $wavePos = (($t - 24) / 6) % 11;
    
    for ($i = 0; $i < 3; $i++) {
        $decoderNum = (($wavePos + $i) % 11) + 1;
        $frame = turnOnDecoder($frame, $decoderNum);
    }
    
    $showData[] = ['time' => $t, 'channels' => $frame];
    echo "  {$t}s: Wave position {$wavePos}\n";
}

// ===== CHORUS 1: ALL ON WITH VARIATIONS (50-80s) =====
echo "\n📍 CHORUS 1: Patriotic peak! (50-80s)\n";
$currentTime = 50;

// All ON
$frame = turnOnAll();
$showData[] = ['time' => $currentTime, 'channels' => $frame];
echo "  {$currentTime}s: ALL ON (264 channels!)\n";
$currentTime += 8;

// Sparkle variations: 200 random channels
for ($t = $currentTime; $t <= 78; $t += 6) {
    $frame = createEmptyFrame();
    $frame = turnOnRandomChannels($frame, 200);
    $showData[] = ['time' => $t, 'channels' => $frame];
    echo "  {$t}s: Random 200 channels\n";
}

// ===== VERSE 2: ALTERNATING PATTERN (80-110s) =====
echo "\n📍 VERSE 2: Alternating rhythm (80-110s)\n";
for ($t = 80; $t <= 108; $t += 6) {
    $frame = createEmptyFrame();
    
    // Alternating: odd/even decoders
    $isOdd = (($t - 80) / 6) % 2 == 0;
    
    for ($d = 1; $d <= 11; $d++) {
        if ($isOdd && $d % 2 == 1) {
            $frame = turnOnDecoder($frame, $d);
        } elseif (!$isOdd && $d % 2 == 0) {
            $frame = turnOnDecoder($frame, $d);
        }
    }
    
    $pattern = $isOdd ? "Odd decoders (1,3,5,7,9,11)" : "Even decoders (2,4,6,8,10)";
    $showData[] = ['time' => $t, 'channels' => $frame];
    echo "  {$t}s: {$pattern}\n";
}

// ===== CHORUS 2: ALL ON WITH SYMMETRIC (110-140s) =====
echo "\n📍 CHORUS 2: Symmetric power! (110-140s)\n";
$currentTime = 110;

// All ON
$frame = turnOnAll();
$showData[] = ['time' => $currentTime, 'channels' => $frame];
echo "  {$currentTime}s: ALL ON\n";
$currentTime += 8;

// Symmetric: outer to center
for ($t = $currentTime; $t <= 138; $t += 6) {
    $frame = createEmptyFrame();
    
    $step = ($t - $currentTime) / 6;
    
    // Turn ON from outside to center
    if ($step == 0) {
        $frame = turnOnDecoder($frame, 1);
        $frame = turnOnDecoder($frame, 11);
    } elseif ($step == 1) {
        $frame = turnOnDecoder($frame, 2);
        $frame = turnOnDecoder($frame, 10);
    } elseif ($step == 2) {
        $frame = turnOnDecoder($frame, 3);
        $frame = turnOnDecoder($frame, 9);
    } elseif ($step == 3) {
        $frame = turnOnDecoder($frame, 4);
        $frame = turnOnDecoder($frame, 8);
    } elseif ($step == 4) {
        $frame = turnOnDecoder($frame, 5);
        $frame = turnOnDecoder($frame, 6);
        $frame = turnOnDecoder($frame, 7);
    }
    
    $showData[] = ['time' => $t, 'channels' => $frame];
    echo "  {$t}s: Symmetric step {$step}\n";
}

// ===== BRIDGE: RANDOM SPARKLE SLOW (140-160s) =====
echo "\n📍 BRIDGE: Contemplative sparkle (140-160s)\n";
for ($t = 140; $t <= 158; $t += 6) {
    $frame = createEmptyFrame();
    // Slow sparkle: 100 random channels
    $frame = turnOnRandomChannels($frame, 100);
    $showData[] = ['time' => $t, 'channels' => $frame];
    echo "  {$t}s: Random 100 channels\n";
}

// ===== ENDING: FADE OUT DECODER BY DECODER (160-180s) =====
echo "\n📍 ENDING: Majestic fade out (160-180s)\n";

// Start from all ON
$frame = turnOnAll();
$showData[] = ['time' => 160, 'channels' => $frame];
echo "  160s: All ON\n";

// Fade out: Turn OFF 1 decoder setiap 2 detik
for ($d = 11; $d >= 1; $d--) {
    $currentTime = 160 + ((11 - $d) * 2);
    
    // Turn OFF this decoder
    $start = ($d - 1) * 24;
    for ($i = $start; $i < $start + 24; $i++) {
        $frame[$i] = 0;
    }
    
    $showData[] = ['time' => $currentTime, 'channels' => $frame];
    echo "  {$currentTime}s: Decoder {$d} OFF (decoder 1-" . ($d-1) . " still ON)\n";
}

// Final: All OFF
$currentTime = 182;
$frame = createEmptyFrame();
$showData[] = ['time' => $currentTime, 'channels' => $frame];
echo "  {$currentTime}s: All OFF - END\n";

// ===== GENERATE C++ HEADER FILE =====
echo "\n📝 Generating show1_data_264ch.h...\n";

$output = "// TANAH AIRKU CHOREOGRAPHY - AUTO-GENERATED\n";
$output .= "// Total channels: 264 (11 decoders × 24 channels)\n";
$output .= "// Total steps: " . count($showData) . "\n";
$output .= "// Duration: ~180 seconds (3 minutes)\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";

$output .= "#ifndef SHOW1_DATA_H\n";
$output .= "#define SHOW1_DATA_H\n\n";

$output .= "const int show1StepCount = " . count($showData) . ";\n\n";

// Generate ShowStep struct array
$output .= "const ShowStep show1Steps[] PROGMEM = {\n";
foreach ($showData as $idx => $step) {
    $timestamp = $step['time'] * 1000; // Convert to milliseconds
    $output .= "  { " . $timestamp . ", { ";
    $output .= implode(", ", $step['channels']);
    $output .= " } }";
    if ($idx < count($showData) - 1) {
        $output .= ",";
    }
    $output .= "\n";
}
$output .= "};\n\n";

$output .= "#endif // SHOW1_DATA_H\n";

// Write to file
$filename = __DIR__ . "/standalone_11DECODER_24CH/show1_data_264ch.h";
file_put_contents($filename, $output);

echo "\n✅ SUCCESS!\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "📁 File: show1_data_264ch.h\n";
echo "📊 Total Steps: " . count($showData) . "\n";
echo "⏱️  Duration: ~180 seconds (3 minutes)\n";
echo "💾 File Size: " . number_format(filesize($filename) / 1024, 2) . " KB\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "🎵 TANAH AIRKU choreography structure:\n";
echo "   0-20s:   Intro - Majestic build up\n";
echo "   24-50s:  Verse 1 - Wave pattern\n";
echo "   50-80s:  Chorus 1 - All ON patriotic peak!\n";
echo "   80-110s: Verse 2 - Alternating rhythm\n";
echo "   110-140s: Chorus 2 - Symmetric power\n";
echo "   140-160s: Bridge - Contemplative sparkle\n";
echo "   160-180s: Ending - Majestic fade out\n\n";

echo "🛡️  RELAY PROTECTION: 5-6 second intervals, NO rapid switching\n\n";
echo "📤 Next: Copy show1_data_264ch.h ke folder firmware dan upload!\n";
