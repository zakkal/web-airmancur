<?php
/**
 * SHOW 1 - TANAH AIRKU CHOREOGRAPHY
 * Duration: 3:06 (186 seconds)
 * Pattern: Custom detailed choreography with curtain effect
 * Generated: 2026-12-19
 */

// Initialize 176 channels (11 decoders × 16 channels)
function getEmptyChannels() {
    return array_fill(0, 176, 0);
}

// Get channel index (decoder 1-11, channel 1-16)
function getChannelIndex($decoder, $channel) {
    return ($decoder - 1) * 16 + ($channel - 1);
}

// Set channel ON
function setChannel(&$channels, $decoder, $channel) {
    $index = getChannelIndex($decoder, $channel);
    $channels[$index] = 255;
}

// Set decoder ALL channels ON
function setDecoderAll(&$channels, $decoder) {
    for ($ch = 1; $ch <= 16; $ch++) {
        setChannel($channels, $decoder, $ch);
    }
}

$steps = [];

// ===== SECTION 1: 00:00 - 00:04 (Base pattern) =====
$ch = getEmptyChannels();
setChannel($ch, 10, 15);
setChannel($ch, 10, 16);
setChannel($ch, 11, 1);
setChannel($ch, 11, 2);
setChannel($ch, 11, 4);
setChannel($ch, 11, 5);
setChannel($ch, 11, 6);
setChannel($ch, 11, 7);
$steps[] = ['time' => 0, 'channels' => $ch];
$steps[] = ['time' => 4, 'channels' => $ch];

// ===== SECTION 2: 00:04 - 00:06 (Add dec 8 ch16 + dec 11 ch14) =====
$ch = getEmptyChannels();
setChannel($ch, 10, 15);
setChannel($ch, 10, 16);
setChannel($ch, 11, 1);
setChannel($ch, 11, 2);
setChannel($ch, 11, 4);
setChannel($ch, 11, 5);
setChannel($ch, 11, 6);
setChannel($ch, 11, 7);
setChannel($ch, 8, 16);
setChannel($ch, 11, 14);
$steps[] = ['time' => 4.5, 'channels' => $ch];
$steps[] = ['time' => 6, 'channels' => $ch];

// ===== SECTION 3: 00:07 - 00:16 (Add more channels) =====
$ch = getEmptyChannels();
setChannel($ch, 10, 15);
setChannel($ch, 10, 16);
setChannel($ch, 11, 1);
setChannel($ch, 11, 2);
setChannel($ch, 11, 4);
setChannel($ch, 11, 5);
setChannel($ch, 11, 6);
setChannel($ch, 11, 7);
setChannel($ch, 8, 16);
setChannel($ch, 11, 14);
setChannel($ch, 9, 9);
setChannel($ch, 11, 3);
setChannel($ch, 10, 1);
$steps[] = ['time' => 7, 'channels' => $ch];
$steps[] = ['time' => 16, 'channels' => $ch];

// ===== SECTION 4: 00:17 - 00:18 (OFF semua) =====
$ch = getEmptyChannels();
$steps[] = ['time' => 17, 'channels' => $ch];
$steps[] = ['time' => 18, 'channels' => $ch];

// ===== SECTION 5: 00:20 - 00:28 (New pattern) =====
$ch = getEmptyChannels();
setChannel($ch, 9, 1);
setChannel($ch, 9, 2);
setChannel($ch, 11, 12);
setChannel($ch, 11, 13);
setChannel($ch, 9, 11);
setChannel($ch, 9, 12);
setChannel($ch, 9, 14);
setChannel($ch, 9, 15);
$steps[] = ['time' => 20, 'channels' => $ch];
$steps[] = ['time' => 28, 'channels' => $ch];

// ===== SECTION 6: 00:29 - 00:37 (Add more channels) =====
$ch = getEmptyChannels();
setChannel($ch, 9, 1);
setChannel($ch, 9, 2);
setChannel($ch, 11, 12);
setChannel($ch, 11, 13);
setChannel($ch, 9, 11);
setChannel($ch, 9, 12);
setChannel($ch, 9, 14);
setChannel($ch, 9, 15);
setChannel($ch, 9, 10);
setChannel($ch, 9, 16);
setChannel($ch, 11, 4);
$steps[] = ['time' => 29, 'channels' => $ch];
$steps[] = ['time' => 37, 'channels' => $ch];

// ===== SECTION 7: 00:37 - 00:48 (Decoder 1-6 FULL ON) =====
$ch = getEmptyChannels();
setDecoderAll($ch, 1);
setDecoderAll($ch, 2);
setDecoderAll($ch, 3);
setDecoderAll($ch, 4);
setDecoderAll($ch, 5);
setDecoderAll($ch, 6);
$steps[] = ['time' => 37.5, 'channels' => $ch];
$steps[] = ['time' => 48, 'channels' => $ch];

// ===== SECTION 8: 00:49 - 00:59 (Back to base pattern) =====
$ch = getEmptyChannels();
setChannel($ch, 10, 15);
setChannel($ch, 10, 16);
setChannel($ch, 11, 1);
setChannel($ch, 11, 2);
setChannel($ch, 11, 4);
setChannel($ch, 11, 5);
setChannel($ch, 11, 6);
setChannel($ch, 11, 7);
$steps[] = ['time' => 49, 'channels' => $ch];
$steps[] = ['time' => 59, 'channels' => $ch];

// ===== SECTION 9: 01:00 - 01:04 (Add dec 4,5,6 full) =====
$ch = getEmptyChannels();
setChannel($ch, 10, 15);
setChannel($ch, 10, 16);
setChannel($ch, 11, 1);
setChannel($ch, 11, 2);
setChannel($ch, 11, 4);
setChannel($ch, 11, 5);
setChannel($ch, 11, 6);
setChannel($ch, 11, 7);
setDecoderAll($ch, 4);
setDecoderAll($ch, 5);
setDecoderAll($ch, 6);
$steps[] = ['time' => 60, 'channels' => $ch];
$steps[] = ['time' => 64, 'channels' => $ch];

// ===== SECTION 10: 01:04 - 01:05 (Curtain effect OFF - Sequential) =====
// Decoder 4 channels mati sequential (tirai effect)
for ($i = 1; $i <= 16; $i++) {
    $ch = getEmptyChannels();
    setChannel($ch, 10, 15);
    setChannel($ch, 10, 16);
    setChannel($ch, 11, 1);
    setChannel($ch, 11, 2);
    setChannel($ch, 11, 4);
    setChannel($ch, 11, 5);
    setChannel($ch, 11, 6);
    setChannel($ch, 11, 7);
    // Decoder 4 mati dari ch1 ke ch16
    for ($j = $i + 1; $j <= 16; $j++) {
        setChannel($ch, 4, $j);
    }
    setDecoderAll($ch, 5);
    setDecoderAll($ch, 6);
    $steps[] = ['time' => 64 + ($i * 0.03), 'channels' => $ch];
}

// Decoder 5 channels mati sequential
for ($i = 1; $i <= 16; $i++) {
    $ch = getEmptyChannels();
    setChannel($ch, 10, 15);
    setChannel($ch, 10, 16);
    setChannel($ch, 11, 1);
    setChannel($ch, 11, 2);
    setChannel($ch, 11, 4);
    setChannel($ch, 11, 5);
    setChannel($ch, 11, 6);
    setChannel($ch, 11, 7);
    // Decoder 5 mati dari ch1 ke ch16
    for ($j = $i + 1; $j <= 16; $j++) {
        setChannel($ch, 5, $j);
    }
    setDecoderAll($ch, 6);
    $steps[] = ['time' => 64.5 + ($i * 0.03), 'channels' => $ch];
}

// Decoder 6 channels mati sequential
for ($i = 1; $i <= 16; $i++) {
    $ch = getEmptyChannels();
    setChannel($ch, 10, 15);
    setChannel($ch, 10, 16);
    setChannel($ch, 11, 1);
    setChannel($ch, 11, 2);
    setChannel($ch, 11, 4);
    setChannel($ch, 11, 5);
    setChannel($ch, 11, 6);
    setChannel($ch, 11, 7);
    // Decoder 6 mati dari ch1 ke ch16
    for ($j = $i + 1; $j <= 16; $j++) {
        setChannel($ch, 6, $j);
    }
    $steps[] = ['time' => 65 + ($i * 0.03), 'channels' => $ch];
}

// Final state after curtain: only base pattern
$ch = getEmptyChannels();
setChannel($ch, 10, 15);
setChannel($ch, 10, 16);
setChannel($ch, 11, 1);
setChannel($ch, 11, 2);
setChannel($ch, 11, 4);
setChannel($ch, 11, 5);
setChannel($ch, 11, 6);
setChannel($ch, 11, 7);
$steps[] = ['time' => 65.5, 'channels' => $ch];

// ===== LOOPING: 01:06 - 03:02 (Repeat from 00:00) =====
// Loop duration: from 0 to 65.5 seconds
$loopStart = 66;
$loopEnd = 182; // 3:02
$loopDuration = 65.5;

$currentTime = $loopStart;
while ($currentTime < $loopEnd) {
    // Copy steps from 0 to 65.5, offset by currentTime
    foreach ($steps as $step) {
        if ($step['time'] <= $loopDuration) {
            $newTime = $currentTime + $step['time'];
            if ($newTime < $loopEnd) {
                $steps[] = ['time' => $newTime, 'channels' => $step['channels']];
            }
        }
    }
    $currentTime += $loopDuration;
}

// ===== ENDING: 03:01 - 03:06 (ALL ON then Curtain OFF) =====
$ch = array_fill(0, 176, 255); // ALL 176 channels ON
$steps[] = ['time' => 181, 'channels' => $ch];

// Hold ALL ON until 186s
$steps[] = ['time' => 186, 'channels' => $ch];

// ===== ENDING CURTAIN EFFECT: 03:06 - 03:07 (Sequential OFF All Decoders) =====
// Mati sequential dari Decoder 1 ke Decoder 11 (tirai running effect)
for ($decoder = 1; $decoder <= 11; $decoder++) {
    for ($ch_num = 1; $ch_num <= 16; $ch_num++) {
        $ch = array_fill(0, 176, 0); // Start with all OFF
        
        // Keep decoders after current one still ON
        for ($d = $decoder; $d <= 11; $d++) {
            if ($d == $decoder) {
                // Current decoder: only channels after current channel ON
                for ($c = $ch_num + 1; $c <= 16; $c++) {
                    setChannel($ch, $d, $c);
                }
            } else {
                // Future decoders: all channels still ON
                setDecoderAll($ch, $d);
            }
        }
        
        $time = 186 + (($decoder - 1) * 16 + $ch_num - 1) * 0.028; // ~5 seconds total for all
        $steps[] = ['time' => $time, 'channels' => $ch];
    }
}

// Final state: ALL OFF
$ch = getEmptyChannels();
$steps[] = ['time' => 191, 'channels' => $ch];

// Sort by time
usort($steps, function($a, $b) {
    return $a['time'] <=> $b['time'];
});

// Generate .h file
$output = "// Auto-generated: SHOW 1 - TANAH AIRKU\n";
$output .= "// Duration: 3:11 (191 seconds)\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";
$output .= "const int show1StepCount = " . count($steps) . ";\n\n";
$output .= "const ShowStep show1Steps[] PROGMEM = {\n";

foreach ($steps as $step) {
    $time = round($step['time'] * 1000); // Convert to milliseconds
    $output .= "  {" . $time . ", {" . implode(',', $step['channels']) . "}},\n";
}

$output .= "};\n";

// Write to file
$filename = 'standalone_11DECODER_16CH/show1_data.h';
file_put_contents($filename, $output);

echo "✅ Generated: $filename\n";
echo "Duration: 191 seconds (3:11 with ending curtain)\n";
echo "Total Steps: " . count($steps) . "\n";
echo "\n";
echo "PATTERN:\n";
echo "- 03:01: ALL ON (176 channels)\n";
echo "- 03:06-03:11: Ending curtain effect (Dec 1→11 sequential OFF)\n";
echo "\n";
echo "NEXT STEPS:\n";
echo "1. Upload firmware: standalone_11DECODER_16CH.ino\n";
echo "2. Test: http://192.168.43.51/start1\n";
?>
