<?php
/*
 * GENERATOR SHOW 1 CHOREOGRAPHY - REVISED
 * 
 * Variasi 1: CH1→16 build up (SANTAI, 500ms per channel)
 * - Variasi 3 MULAI setelah CH16 nyala
 * - Hold 7 detik dengan Variasi 3
 * 
 * Variasi 2: CH16→1 reverse (SANTAI, 500ms per channel)
 * - Variasi 3 MULAI setelah CH1 nyala
 * - Hold 7 detik dengan Variasi 3
 */

$steps = [];
$time = 0;

// === VARIASI 1: CH1→16 BUILD UP (TANPA Variasi 3) ===
$buildUpDelay = 350; // 350ms per channel (medium pace)
for ($ch = 1; $ch <= 16; $ch++) {
    $channels = array_fill(0, 30, 0);
    
    // Nyalakan CH1 sampai CH current
    for ($i = 1; $i <= $ch; $i++) {
        $channels[$i - 1] = 255;
    }
    
    // CH17-30 masih OFF
    
    $steps[] = ['time' => $time, 'channels' => $channels];
    $time += $buildUpDelay;
}

// Hold 7 detik (CH1-16 tetap ON, CH17-30 MULAI random)
$holdTime = 7000;
$holdSteps = $holdTime / 200; // Update CH17-30 setiap 200ms
for ($i = 0; $i < $holdSteps; $i++) {
    $channels = array_fill(0, 30, 0);
    
    // CH1-16 tetap ON
    for ($ch = 1; $ch <= 16; $ch++) {
        $channels[$ch - 1] = 255;
    }
    
    // CH17-30 random (Variasi 3 MULAI DI SINI)
    for ($ch = 17; $ch <= 30; $ch++) {
        $channels[$ch - 1] = rand(0, 1) * 255;
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
    $time += 200;
}

// Fade out 2 detik (semua fade bersamaan)
$fadeSteps = 10;
$fadeDelay = 2000 / $fadeSteps;
for ($i = $fadeSteps; $i >= 0; $i--) {
    $channels = array_fill(0, 30, 0);
    $brightness = intval(255 * ($i / $fadeSteps));
    
    // CH1-16 fade
    for ($ch = 1; $ch <= 16; $ch++) {
        $channels[$ch - 1] = $brightness;
    }
    
    // CH17-30 fade juga
    for ($ch = 17; $ch <= 30; $ch++) {
        if ($i > 0) {
            $channels[$ch - 1] = rand(0, 1) * $brightness;
        }
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
    $time += $fadeDelay;
}

// === VARIASI 2: CH16→1 REVERSE (TANPA Variasi 3) ===
for ($ch = 16; $ch >= 1; $ch--) {
    $channels = array_fill(0, 30, 0);
    
    // Nyalakan CH16 sampai CH current
    for ($i = 16; $i >= $ch; $i--) {
        $channels[$i - 1] = 255;
    }
    
    // CH17-30 masih OFF
    
    $steps[] = ['time' => $time, 'channels' => $channels];
    $time += $buildUpDelay;
}

// Hold 7 detik (CH1-16 tetap ON, CH17-30 MULAI random)
for ($i = 0; $i < $holdSteps; $i++) {
    $channels = array_fill(0, 30, 0);
    
    // CH1-16 tetap ON
    for ($ch = 1; $ch <= 16; $ch++) {
        $channels[$ch - 1] = 255;
    }
    
    // CH17-30 random (Variasi 3 MULAI DI SINI)
    for ($ch = 17; $ch <= 30; $ch++) {
        $channels[$ch - 1] = rand(0, 1) * 255;
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
    $time += 200;
}

// Fade out 2 detik
for ($i = $fadeSteps; $i >= 0; $i--) {
    $channels = array_fill(0, 30, 0);
    $brightness = intval(255 * ($i / $fadeSteps));
    
    // CH1-16 fade
    for ($ch = 1; $ch <= 16; $ch++) {
        $channels[$ch - 1] = $brightness;
    }
    
    // CH17-30 fade juga
    for ($ch = 17; $ch <= 30; $ch++) {
        if ($i > 0) {
            $channels[$ch - 1] = rand(0, 1) * $brightness;
        }
    }
    
    $steps[] = ['time' => $time, 'channels' => $channels];
    $time += $fadeDelay;
}

// === GENERATE C++ CODE ===
echo "// ===== SHOW 1 DATA (NO AUDIO, ~{$time}ms) =====\n";
echo "const ShowStep show1Steps[] PROGMEM = {\n";

foreach ($steps as $step) {
    $channelStr = '{' . implode(',', $step['channels']) . '}';
    echo "  {{$step['time']}, {$channelStr}},\n";
}

echo "};\n";
echo "const int show1StepCount = sizeof(show1Steps) / sizeof(ShowStep);\n";
echo "\n";
echo "Total duration: " . ($time / 1000) . " seconds\n";
echo "Total steps: " . count($steps) . "\n";
