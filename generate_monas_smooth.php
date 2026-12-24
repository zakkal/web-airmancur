<?php
/*
 * MONAS SMOOTH CHOREOGRAPHY GENERATOR
 * Duration: 3:11 (191 seconds)
 * Style: SANTAI, SMOOTH, ELEGANT
 * 
 * 9 Decoders (270 channels)
 * - Decoder 1-3: Ring 1 (inner - 90 channels)
 * - Decoder 4-6: Ring 2 (middle - 90 channels)
 * - Decoder 7-9: Ring 3 (outer - 90 channels)
 * 
 * PATTERNS (Santai & Smooth):
 * 1. Gentle Breathing (20s) - smooth fade in/out semua decoder
 * 2. Slow Wave Outward (25s) - wave pelan dari dalam ke luar
 * 3. Rotating Sparkle (30s) - berputar pelan dengan sparkle
 * 4. Cross Fade (25s) - silang fade antar ring
 * 5. Gentle Pulse (30s) - pulse lembut bergantian
 * 6. Smooth Cascade (30s) - cascade halus dari atas ke bawah
 * 7. Elegant Finale (31s) - kombinasi smooth fade out
 * 
 * Total: 191 seconds (3:11)
 * Steps: ~638 (interval 300ms = smooth!)
 */

echo "=========================================\n";
echo "MONAS SMOOTH CHOREOGRAPHY GENERATOR\n";
echo "Duration: 3:11 (191 seconds)\n";
echo "Style: SANTAI & ELEGANT\n";
echo "=========================================\n\n";

// Output file
$outputFile = __DIR__ . '/monas_smooth_data.txt';

// Show configuration
$TOTAL_CHANNELS = 270;
$DURATION = 191000; // 3:11 in milliseconds
$STEP_INTERVAL = 300; // 300ms = smooth & santai!

// Ring configuration (conceptual grouping)
$RING1 = range(0, 89);   // Decoder 1-3 (inner)
$RING2 = range(90, 179); // Decoder 4-6 (middle)
$RING3 = range(180, 269); // Decoder 7-9 (outer)

$steps = [];
$currentTime = 0;

echo "Generating choreography...\n\n";

// ============================================
// SECTION 1: GENTLE BREATHING (0-20s)
// ============================================
echo "Section 1: Gentle Breathing (0-20s)\n";
$sectionEnd = 20000;
while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    // Calculate smooth sine wave for breathing
    $progress = ($currentTime / $sectionEnd);
    $breathe = (sin($progress * M_PI * 4) + 1) / 2; // 4 complete breaths
    $intensity = (int)($breathe * 180) + 30; // 30-210 range
    
    // All rings breathe together
    foreach (range(0, $TOTAL_CHANNELS - 1) as $ch) {
        $channels[$ch] = $intensity;
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 2: SLOW WAVE OUTWARD (20-45s)
// ============================================
echo "Section 2: Slow Wave Outward (20-45s)\n";
$sectionStart = 20000;
$sectionEnd = 45000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Wave moves from inner to outer
    $wavePos = $progress * 3; // 3 rings
    
    // Ring 1 (inner)
    if ($wavePos < 1) {
        $intensity = (int)((1 - abs($wavePos - 0.5) * 2) * 200);
        foreach ($RING1 as $ch) {
            $channels[$ch] = max(0, min(255, $intensity));
        }
    }
    
    // Ring 2 (middle)
    if ($wavePos > 0.5 && $wavePos < 2) {
        $intensity = (int)((1 - abs($wavePos - 1) * 2) * 220);
        foreach ($RING2 as $ch) {
            $channels[$ch] = max(0, min(255, $intensity));
        }
    }
    
    // Ring 3 (outer)
    if ($wavePos > 1.5) {
        $intensity = (int)((1 - abs($wavePos - 2) * 2) * 240);
        foreach ($RING3 as $ch) {
            $channels[$ch] = max(0, min(255, $intensity));
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 3: ROTATING SPARKLE (45-75s)
// ============================================
echo "Section 3: Rotating Sparkle (45-75s)\n";
$sectionStart = 45000;
$sectionEnd = 75000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 30); // Base glow
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Rotate through channels slowly
    $rotatePos = fmod($progress * 270, 270); // Full rotation
    
    for ($i = 0; $i < 270; $i++) {
        $distance = abs($i - $rotatePos);
        if ($distance > 135) $distance = 270 - $distance; // Wrap around
        
        if ($distance < 20) {
            $sparkle = (int)((1 - $distance / 20) * 200);
            $channels[$i] = max($channels[$i], $sparkle);
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 4: CROSS FADE (75-100s)
// ============================================
echo "Section 4: Cross Fade (75-100s)\n";
$sectionStart = 75000;
$sectionEnd = 100000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Alternate between rings with crossfade
    $cycle = fmod($progress * 2, 1); // 2 cycles
    
    // Ring 1
    $intensity1 = (int)(max(0, 1 - abs($cycle - 0.5) * 2) * 180);
    foreach ($RING1 as $ch) {
        $channels[$ch] = $intensity1;
    }
    
    // Ring 2
    $intensity2 = (int)(max(0, 1 - abs(fmod($cycle + 0.33, 1) - 0.5) * 2) * 200);
    foreach ($RING2 as $ch) {
        $channels[$ch] = $intensity2;
    }
    
    // Ring 3
    $intensity3 = (int)(max(0, 1 - abs(fmod($cycle + 0.66, 1) - 0.5) * 2) * 220);
    foreach ($RING3 as $ch) {
        $channels[$ch] = $intensity3;
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 5: GENTLE PULSE (100-130s)
// ============================================
echo "Section 5: Gentle Pulse (100-130s)\n";
$sectionStart = 100000;
$sectionEnd = 130000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 50); // Base level
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Gentle pulse every 3 seconds
    $pulseProgress = fmod($progress * 10, 1); // 10 pulses
    $pulseIntensity = (int)((sin($pulseProgress * M_PI * 2) + 1) / 2 * 150);
    
    // Apply pulse to all channels
    for ($i = 0; $i < 270; $i++) {
        $channels[$i] = min(255, $channels[$i] + $pulseIntensity);
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 6: SMOOTH CASCADE (130-160s)
// ============================================
echo "Section 6: Smooth Cascade (130-160s)\n";
$sectionStart = 130000;
$sectionEnd = 160000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Cascade from decoder 1 to 9
    for ($decoder = 0; $decoder < 9; $decoder++) {
        $decoderStart = $decoder * 30;
        
        // Calculate cascade position
        $cascadePos = fmod($progress * 2 + $decoder * 0.1, 1); // Staggered
        
        $intensity = (int)((sin($cascadePos * M_PI) * 200) + 30);
        
        for ($ch = 0; $ch < 30; $ch++) {
            $channels[$decoderStart + $ch] = $intensity;
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 7: ELEGANT FINALE (160-191s)
// ============================================
echo "Section 7: Elegant Finale (160-191s)\n";
$sectionStart = 160000;
$sectionEnd = 191000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Build up then fade out
    if ($progress < 0.6) {
        // Build up
        $buildProgress = $progress / 0.6;
        $intensity = (int)($buildProgress * 255);
        
        for ($i = 0; $i < 270; $i++) {
            $channels[$i] = $intensity;
        }
    } else {
        // Smooth fade out
        $fadeProgress = ($progress - 0.6) / 0.4;
        $intensity = (int)((1 - $fadeProgress) * 255);
        
        for ($i = 0; $i < 270; $i++) {
            $channels[$i] = $intensity;
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// GENERATE OUTPUT FILE
// ============================================
echo "\nGenerating output file...\n";

$output = "const int show9DecoderStepCount = " . count($steps) . ";\n";
$output .= "const ShowStep show9DecoderSteps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = implode(',', $step['channels']);
    $output .= "  {{$step['time']}, {{$channelStr}}}";
    
    if ($index < count($steps) - 1) {
        $output .= ",\n";
    } else {
        $output .= "\n";
    }
}

$output .= "};\n";

file_put_contents($outputFile, $output);

// ============================================
// SUMMARY
// ============================================
$fileSize = filesize($outputFile);
$lastStep = end($steps);

echo "\n=========================================\n";
echo "✅ GENERATION COMPLETE!\n";
echo "=========================================\n";
echo "Total Steps: " . count($steps) . "\n";
echo "Duration: " . ($lastStep['time'] / 1000) . " seconds (3:11)\n";
echo "Step Interval: {$STEP_INTERVAL}ms (SMOOTH!)\n";
echo "File Size: " . number_format($fileSize) . " bytes (" . round($fileSize / 1024, 1) . " KB)\n";
echo "Output: {$outputFile}\n";
echo "\nStyle: SANTAI & ELEGANT! 🎵\n";
echo "=========================================\n\n";

echo "PATTERNS:\n";
echo "  1. Gentle Breathing (0-20s) ✨\n";
echo "  2. Slow Wave Outward (20-45s) 🌊\n";
echo "  3. Rotating Sparkle (45-75s) ✨\n";
echo "  4. Cross Fade (75-100s) 🔄\n";
echo "  5. Gentle Pulse (100-130s) 💫\n";
echo "  6. Smooth Cascade (130-160s) 🌊\n";
echo "  7. Elegant Finale (160-191s) 🎆\n";
echo "\n✅ Ready to inject into firmware!\n";
