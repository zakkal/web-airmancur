<?php
/*
 * MONAS RUNNING SLOW CHOREOGRAPHY
 * Duration: 3:11 (191 seconds)
 * Style: ADA GERAKAN JALAN - TAPI SLOW!
 * 
 * 9 Decoders (270 channels)
 * Layout: Bayangkan 9 decoder tersebar di area
 * 
 * PATTERNS (Ada gerakan tapi slow!):
 * 1. Slow Chase Around (30s) - Jalan berputar slow, beberapa channel ON
 * 2. Wave Left to Right (30s) - Wave jalan dari kiri ke kanan
 * 3. Random Sparkle Walk (30s) - Random channels idup, pindah-pindah slow
 * 4. Snake Pattern (25s) - Jalan seperti ular, bergantian
 * 5. Cross Chase (25s) - Silang jalan dari 2 arah
 * 6. Ripple Effect (25s) - Seperti air ripple, dari tengah keluar
 * 7. Grand Finale Chase (26s) - Kombinasi chase patterns, fade out
 * 
 * KEY: Setiap saat ADA yang hidup, ADA yang mati, BERPINDAH-PINDAH!
 */

echo "=========================================\n";
echo "MONAS RUNNING SLOW CHOREOGRAPHY\n";
echo "Style: JALAN/CHASE - SLOW SPEED\n";
echo "=========================================\n\n";

$outputFile = __DIR__ . '/monas_running_slow_data.txt';
$TOTAL_CHANNELS = 270;
$DURATION = 191000;
$STEP_INTERVAL = 300; // 300ms = slow!

$steps = [];
$currentTime = 0;

echo "Generating choreography with MOVEMENT...\n\n";

// Helper function untuk smooth fade trail
function getTrailIntensity($distance, $trailLength = 5) {
    if ($distance > $trailLength) return 0;
    return (int)((1 - $distance / $trailLength) * 200);
}

// ============================================
// SECTION 1: SLOW CHASE AROUND (0-30s)
// ============================================
echo "Section 1: Slow Chase Around (0-30s)\n";
$sectionEnd = 30000;
while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime / $sectionEnd);
    
    // Chase berputar - hanya 20 channels aktif dari 270
    $chasePos = (int)($progress * 270 * 2) % 270; // 2 putaran
    
    for ($i = 0; $i < 270; $i++) {
        $distance = abs($i - $chasePos);
        if ($distance > 135) $distance = 270 - $distance; // Wrap
        
        $channels[$i] = getTrailIntensity($distance, 8); // Trail 8 channels
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 2: WAVE LEFT TO RIGHT (30-60s)
// ============================================
echo "Section 2: Wave Left to Right (30-60s)\n";
$sectionStart = 30000;
$sectionEnd = 60000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Wave jalan dari decoder 1 ke decoder 9 (kiri ke kanan)
    $wavePos = $progress * 9; // 9 decoders
    
    for ($decoder = 0; $decoder < 9; $decoder++) {
        $decoderStart = $decoder * 30;
        
        // Jarak dari wave position
        $distance = abs($decoder - $wavePos);
        
        if ($distance < 2) { // Wave width = 2 decoders
            $intensity = (int)((1 - $distance / 2) * 220);
            
            // Semua 30 channels di decoder ini
            for ($ch = 0; $ch < 30; $ch++) {
                $channels[$decoderStart + $ch] = $intensity;
            }
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 3: RANDOM SPARKLE WALK (60-90s)
// ============================================
echo "Section 3: Random Sparkle Walk (60-90s)\n";
$sectionStart = 60000;
$sectionEnd = 90000;
$currentTime = $sectionStart;

$sparklePositions = []; // Track active sparkles

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Tambah sparkle baru setiap 1 detik
    if (count($sparklePositions) < 15) {
        $sparklePositions[] = [
            'pos' => rand(0, 269),
            'age' => 0
        ];
    }
    
    // Update dan render sparkles
    foreach ($sparklePositions as $key => &$sparkle) {
        $sparkle['age']++;
        
        // Sparkle hidup 10 steps (3 detik), lalu mati
        if ($sparkle['age'] > 10) {
            unset($sparklePositions[$key]);
            continue;
        }
        
        // Pindah position pelan
        if ($sparkle['age'] % 3 == 0) {
            $sparkle['pos'] = ($sparkle['pos'] + rand(1, 3)) % 270;
        }
        
        // Render dengan trail
        for ($i = 0; $i < 270; $i++) {
            $distance = abs($i - $sparkle['pos']);
            if ($distance > 135) $distance = 270 - $distance;
            
            if ($distance < 5) {
                $intensity = getTrailIntensity($distance, 5);
                $channels[$i] = max($channels[$i], $intensity);
            }
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 4: SNAKE PATTERN (90-115s)
// ============================================
echo "Section 4: Snake Pattern (90-115s)\n";
$sectionStart = 90000;
$sectionEnd = 115000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Snake bergerak dengan pola zig-zag
    $snakeLength = 30; // 30 channels panjang
    $snakeHead = (int)($progress * 270 * 1.5) % 270;
    
    for ($i = 0; $i < $snakeLength; $i++) {
        $pos = ($snakeHead - $i + 270) % 270;
        $intensity = (int)((1 - $i / $snakeLength) * 200);
        $channels[$pos] = $intensity;
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 5: CROSS CHASE (115-140s)
// ============================================
echo "Section 5: Cross Chase (115-140s)\n";
$sectionStart = 115000;
$sectionEnd = 140000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // 2 chase berlawanan arah
    $chase1Pos = (int)($progress * 270) % 270; // CW
    $chase2Pos = (int)((1 - $progress) * 270) % 270; // CCW
    
    // Chase 1 (searah jarum jam)
    for ($i = 0; $i < 270; $i++) {
        $distance = abs($i - $chase1Pos);
        if ($distance > 135) $distance = 270 - $distance;
        
        if ($distance < 10) {
            $channels[$i] = max($channels[$i], getTrailIntensity($distance, 10));
        }
    }
    
    // Chase 2 (berlawanan arah)
    for ($i = 0; $i < 270; $i++) {
        $distance = abs($i - $chase2Pos);
        if ($distance > 135) $distance = 270 - $distance;
        
        if ($distance < 10) {
            $channels[$i] = max($channels[$i], getTrailIntensity($distance, 10));
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 6: RIPPLE EFFECT (140-165s)
// ============================================
echo "Section 6: Ripple Effect (140-165s)\n";
$sectionStart = 140000;
$sectionEnd = 165000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    // Ripple dari tengah (channel 135) keluar
    $rippleRadius = $progress * 135; // Expand to edges
    $rippleWidth = 20;
    
    for ($i = 0; $i < 270; $i++) {
        $distanceFromCenter = abs($i - 135);
        $distanceFromRipple = abs($distanceFromCenter - $rippleRadius);
        
        if ($distanceFromRipple < $rippleWidth) {
            $intensity = (int)((1 - $distanceFromRipple / $rippleWidth) * 200);
            $channels[$i] = $intensity;
        }
    }
    
    $steps[] = ['time' => $currentTime, 'channels' => $channels];
    $currentTime += $STEP_INTERVAL;
}

// ============================================
// SECTION 7: GRAND FINALE CHASE (165-191s)
// ============================================
echo "Section 7: Grand Finale Chase (165-191s)\n";
$sectionStart = 165000;
$sectionEnd = 191000;
$currentTime = $sectionStart;

while ($currentTime < $sectionEnd) {
    $channels = array_fill(0, $TOTAL_CHANNELS, 0);
    
    $progress = ($currentTime - $sectionStart) / ($sectionEnd - $sectionStart);
    
    if ($progress < 0.7) {
        // Fast multiple chases
        for ($chaseNum = 0; $chaseNum < 3; $chaseNum++) {
            $chasePos = (int)(($progress + $chaseNum * 0.33) * 270 * 2) % 270;
            
            for ($i = 0; $i < 270; $i++) {
                $distance = abs($i - $chasePos);
                if ($distance > 135) $distance = 270 - $distance;
                
                if ($distance < 15) {
                    $channels[$i] = max($channels[$i], getTrailIntensity($distance, 15));
                }
            }
        }
    } else {
        // Fade out smooth
        $fadeProgress = ($progress - 0.7) / 0.3;
        $intensity = (int)((1 - $fadeProgress) * 200);
        
        // Semua channels fade together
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

$fileSize = filesize($outputFile);
$lastStep = end($steps);

echo "\n=========================================\n";
echo "✅ GENERATION COMPLETE!\n";
echo "=========================================\n";
echo "Total Steps: " . count($steps) . "\n";
echo "Duration: " . ($lastStep['time'] / 1000) . " seconds (3:11)\n";
echo "Step Interval: {$STEP_INTERVAL}ms\n";
echo "File Size: " . number_format($fileSize) . " bytes (" . round($fileSize / 1024, 1) . " KB)\n";
echo "Output: {$outputFile}\n";
echo "\nStyle: RUNNING/CHASE - SLOW! 🏃\n";
echo "=========================================\n\n";

echo "PATTERNS WITH MOVEMENT:\n";
echo "  1. Slow Chase Around (0-30s) 🔄\n";
echo "  2. Wave Left to Right (30-60s) 🌊\n";
echo "  3. Random Sparkle Walk (60-90s) ✨\n";
echo "  4. Snake Pattern (90-115s) 🐍\n";
echo "  5. Cross Chase (115-140s) ❌\n";
echo "  6. Ripple Effect (140-165s) 💧\n";
echo "  7. Grand Finale Chase (165-191s) 🎆\n";
echo "\n✅ ADA GERAKAN JALAN - SLOW SPEED!\n";
echo "✅ Channels ON/OFF berpindah-pindah!\n";
