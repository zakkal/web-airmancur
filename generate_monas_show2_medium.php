<?php
/*
 * MONAS SHOW 2 CHOREOGRAPHY - MEDIUM SPEED
 * Duration: 3:09 (189 seconds)
 * Style: BAGUS & DINAMIS - SPEED BIASA (not fast, not slow)
 * Music: BUNGONG JEUMPA
 * 
 * 9 Decoders (270 channels)
 * 
 * PATTERNS (Bagus & Balanced):
 * 1. Opening Wave Cascade (25s) - Wave dari pinggir ke tengah
 * 2. Rotating Layers (30s) - Layer berputar bertingkat
 * 3. Diamond Burst (25s) - Burst pattern dari 4 sudut
 * 4. Spiral Galaxy (30s) - Spiral berputar smooth
 * 5. Pulsing Rings (25s) - Ring pulse dari tengah
 * 6. Cross Weave (25s) - Weave pattern silang
 * 7. Grand Finale (29s) - Full brightness fade out
 * 
 * Speed: MEDIUM (not too fast, not too slow)
 */

echo "=========================================\n";
echo "MONAS SHOW 2 - MEDIUM SPEED\n";
echo "Music: BUNGONG JEUMPA (3:09)\n";
echo "Style: BAGUS & DINAMIS\n";
echo "=========================================\n\n";

$outputFile = __DIR__ . '/monas_show2_data.txt';
$TOTAL_CHANNELS = 270;
$DURATION = 189000; // 3:09
$STEP_INTERVAL = 250; // 250ms = medium speed (not 300ms slow, not 200ms fast)

$steps = [];
$currentTime = 0;

// Helper: Get intensity based on distance
function getIntensity($distance, $maxDistance, $maxIntensity = 220) {
    if ($distance > $maxDistance) return 0;
    return (int)((1 - $distance / $maxDistance) * $maxIntensity);
}

echo "Generating Show 2 choreography...\n\n";

// ============================================
// SECTION 1: OPENING WAVE CASCADE (0-25s)
// ============================================
echo "Section 1: Opening Wave Cascade (0-25s)\n";
$sectionEnd = 25000;
while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime / $sectionEnd);
    
    // Wave cascade dari pinggir (decoder 1,9) ke tengah (decoder 5)
    // Decoder order: 1,2,3,4,5,6,7,8,9
    // Pattern: Edge → Center
    
    $wavePos = $progress * 4; // 4 cycles
    
    for ($decoder = 0; $decoder < 9; $decoder++) {
        $decoderStart = $decoder * 30;
        
        // Distance from edges (0 or 8 = edge, 4 = center)
        $distFromEdge = min(abs($decoder - 0), abs($decoder - 8));
        
        // Wave timing
        $wavePhase = fmod($wavePos + $distFromEdge * 0.3, 1);
        $intensity = (int)((sin($wavePhase * M_PI) * 180) + 40);
        
        for ($ch = 0; $ch < 30; $ch++) {
            $channels[$decoderStart + $ch] = $intensity;
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 2: ROTATING LAYERS (25-55s)
// ============================================
echo "Section 2: Rotating Layers (25-55s)\n";
$sectionStart = 25000;
$sectionEnd = 55000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // 3 layers rotating at different speeds
    for ($layer = 0; $layer < 3; $layer++) {
        $layerSpeed = 1 + $layer * 0.5; // Different speeds
        $rotatePos = fmod($progress * $layerSpeed * 270, 270);
        
        for ($i = 0; $i < 270; $i++) {
            // Check if channel in this layer
            if ($i % 3 == $layer) {
                $distance = abs($i - $rotatePos);
                if ($distance > 135) $distance = 270 - $distance;
                
                if ($distance < 25) {
                    $intensity = getIntensity($distance, 25, 200);
                    $channels[$i] = max($channels[$i], $intensity);
                }
            }
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 3: DIAMOND BURST (55-80s)
// ============================================
echo "Section 3: Diamond Burst (55-80s)\n";
$sectionStart = 55000;
$sectionEnd = 80000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // 4 bursts from corners (decoder 1, 3, 7, 9) expanding
    $burstRadius = $progress * 100;
    
    $burstCenters = [0, 60, 180, 240]; // Decoder 1, 3, 7, 9 start channels
    
    foreach ($burstCenters as $center) {
        for ($i = 0; $i < 270; $i++) {
            $distance = abs($i - $center);
            if ($distance > 135) $distance = 270 - $distance;
            
            // Burst ring
            $ringDist = abs($distance - $burstRadius);
            if ($ringDist < 15) {
                $intensity = getIntensity($ringDist, 15, 200);
                $channels[$i] = max($channels[$i], $intensity);
            }
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 4: SPIRAL GALAXY (80-110s)
// ============================================
echo "Section 4: Spiral Galaxy (80-110s)\n";
$sectionStart = 80000;
$sectionEnd = 110000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 20); // Base glow
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // 2 spiral arms rotating
    for ($arm = 0; $arm < 2; $arm++) {
        $armOffset = $arm * 135; // 180 degrees apart
        
        for ($i = 0; $i < 270; $i++) {
            $angle = ($i / 270) * 360;
            $spiralAngle = $angle + ($progress * 720) + $armOffset; // 2 rotations
            
            // Spiral pattern
            $spiralPhase = fmod($spiralAngle / 60, 1); // Wavelength
            if ($spiralPhase > 0.7) {
                $intensity = (int)(($spiralPhase - 0.7) / 0.3 * 180);
                $channels[$i] = max($channels[$i], $intensity);
            }
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 5: PULSING RINGS (110-135s)
// ============================================
echo "Section 5: Pulsing Rings (110-135s)\n";
$sectionStart = 110000;
$sectionEnd = 135000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Multiple concentric rings pulsing from center
    for ($ring = 0; $ring < 5; $ring++) {
        $ringRadius = 20 + $ring * 20; // 20, 40, 60, 80, 100
        $pulsePhase = fmod($progress * 3 + $ring * 0.2, 1); // Staggered
        
        $pulseIntensity = (sin($pulsePhase * M_PI * 2) + 1) / 2;
        
        for ($i = 0; $i < 270; $i++) {
            $distFromCenter = abs($i - 135); // Center = channel 135
            
            if (abs($distFromCenter - $ringRadius) < 10) {
                $intensity = (int)($pulseIntensity * 200);
                $channels[$i] = max($channels[$i], $intensity);
            }
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 6: CROSS WEAVE (135-160s)
// ============================================
echo "Section 6: Cross Weave (135-160s)\n";
$sectionStart = 135000;
$sectionEnd = 160000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Horizontal and vertical weaving patterns
    $weavePos = $progress * 9; // 9 decoders
    
    for ($decoder = 0; $decoder < 9; $decoder++) {
        $decoderStart = $decoder * 30;
        
        // Horizontal wave
        $hPhase = fmod($weavePos + $decoder * 0.3, 1);
        $hIntensity = (int)((sin($hPhase * M_PI * 2) + 1) / 2 * 150);
        
        // Vertical wave (opposite phase)
        $vPhase = fmod($weavePos + (8 - $decoder) * 0.3, 1);
        $vIntensity = (int)((sin($vPhase * M_PI * 2) + 1) / 2 * 150);
        
        $totalIntensity = min(255, $hIntensity + $vIntensity);
        
        for ($ch = 0; $ch < 30; $ch++) {
            $channels[$decoderStart + $ch] = $totalIntensity;
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 7: GRAND FINALE (160-189s)
// ============================================
echo "Section 7: Grand Finale (160-189s)\n";
$sectionStart = 160000;
$sectionEnd = 189000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    if ($progress < 0.6) {
        // Build up with sparkles
        $buildProgress = $progress / 0.6;
        $baseIntensity = (int)($buildProgress * 180);
        
        // Random sparkles on top
        for ($i = 0; $i < 270; $i++) {
            $sparkle = (sin($i * 7 + $currentTime / 100) + 1) / 2;
            $intensity = $baseIntensity + (int)($sparkle * 60);
            $channels[$i] = min(255, $intensity);
        }
    } else {
        // Smooth fade out
        $fadeProgress = ($progress - 0.6) / 0.4;
        $intensity = (int)((1 - $fadeProgress) * 240);
        
        for ($i = 0; $i < 270; $i++) {
            $channels[$i] = $intensity;
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// GENERATE OUTPUT
// ============================================
echo "\nGenerating output file...\n";

$output = "const int show2StepCount = " . count($steps) . ";\n";
$output .= "const ShowStep show2Steps[] PROGMEM = {\n";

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

$fileSize = filesize($outputFile);
$lastStep = end($steps);

echo "\n=========================================\n";
echo "✅ SHOW 2 GENERATION COMPLETE!\n";
echo "=========================================\n";
echo "Total Steps: " . count($steps) . "\n";
echo "Duration: " . ($lastStep['time'] / 1000) . " seconds (3:09)\n";
echo "Step Interval: {$STEP_INTERVAL}ms (MEDIUM SPEED!)\n";
echo "File Size: " . number_format($fileSize) . " bytes (" . round($fileSize / 1024, 1) . " KB)\n";
echo "Output: {$outputFile}\n";
echo "\nMusic: BUNGONG JEUMPA 🌸\n";
echo "Style: BAGUS & DINAMIS!\n";
echo "=========================================\n\n";

echo "PATTERNS:\n";
echo "  1. Opening Wave Cascade (0-25s) 🌊\n";
echo "  2. Rotating Layers (25-55s) 🔄\n";
echo "  3. Diamond Burst (55-80s) 💎\n";
echo "  4. Spiral Galaxy (80-110s) 🌌\n";
echo "  5. Pulsing Rings (110-135s) 💫\n";
echo "  6. Cross Weave (135-160s) ❌\n";
echo "  7. Grand Finale (160-189s) 🎆\n";
echo "\n✅ Ready for Show 2!\n";
