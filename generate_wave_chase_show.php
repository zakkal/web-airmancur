<?php

/**
 * Pump Wave Chase Show Generator - CORRECTED VERSION
 * 
 * Pattern:
 * - Channel 1 ON (0ms) → TETAP ON
 * - Channel 2 ON (300ms) → TETAP ON  
 * - Channel 3 ON (600ms) → TETAP ON
 * - ...
 * - Channel 30 ON (8700ms) → SEMUA MATI (1-30)
 * - Repeat
 * 
 * TIDAK ADA CHANNEL YANG MATI sampai channel 30 nyala!
 * 
 * Usage: php generate_pump_wave_show.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Show;
use App\Models\ShowKeyframe;
use App\Models\ActivityLog;

echo "� Pump Wave Chase Show Generator (CORRECTED)\n";
echo "================================================\n\n";

// Configuration
$showName = "Pump Wave EXTREME (10ms)";
$decoderId = 1; // Decoder ID yang dipakai
$pumpSpeed = 100; // Speed 100% (pompa full power)
$intervalMs = 10; // Interval antar channel (10ms = 0.01 detik) - EXTREME BURST!
$totalCycles = 200; // Total berapa kali loop (200 cycles untuk 60 detik)
$cycleDuration = 30 * $intervalMs; // 30 channels x 10ms = 300ms = 0.3 seconds per cycle
$totalDuration = ceil($totalCycles * $cycleDuration / 1000); // Total duration dalam seconds

echo "📊 Configuration:\n";
echo "  - Show Name: {$showName}\n";
echo "  - Decoder: {$decoderId}\n";
echo "  - Pump Speed: {$pumpSpeed}%\n";
echo "  - Interval: {$intervalMs}ms (0.3 detik)\n";
echo "  - Cycle Duration: " . ($cycleDuration / 1000) . "s\n";
echo "  - Total Cycles: {$totalCycles}\n";
echo "  - Total Duration: {$totalDuration}s\n\n";

// Create show
echo "📝 Creating show...\n";
$show = Show::create([
    'name' => $showName,
    'description' => "Pump wave EXTREME: Ch 1-30 nyala berurutan BURST SPEED (10ms interval), SEMUA MATI pas Ch 30 nyala, repeat.",
    'audio_file' => null,
    'thumbnail' => null,
    'duration' => $totalDuration,
    'loop_count' => -1, // Loop forever
    'source' => 'effect-tester',
    'show_type' => 'timer',
]);

echo "✅ Show created (ID: {$show->id})\n\n";

// Generate keyframes
echo "🎯 Generating keyframes...\n";
$keyframes = [];
$currentTime = 0;

for ($cycle = 0; $cycle < $totalCycles; $cycle++) {
    echo "  Cycle " . ($cycle + 1) . "/{$totalCycles}...\n";
    
    // Channel 1-30: Nyala berurutan (TIDAK ADA YANG MATI)
    for ($ch = 1; $ch <= 30; $ch++) {
        // Start pump di channel ini
        $keyframes[] = [
            'timestamp' => $currentTime,
            'type' => 'pump',
            'data' => [
                'pump_id' => $ch,
                'speed' => $pumpSpeed,
            ],
            'decoder_id' => $decoderId,
            'channel_id' => $ch,
        ];
        
        $currentTime += $intervalMs;
    }
    
    // SEMUA CHANNEL MATI pas cycle selesai
    echo "    - Turning OFF all channels (1-30)...\n";
    for ($ch = 1; $ch <= 30; $ch++) {
        $keyframes[] = [
            'timestamp' => $currentTime, // Semua mati di waktu yang sama
            'type' => 'pump',
            'data' => [
                'pump_id' => $ch,
                'speed' => 0, // OFF
            ],
            'decoder_id' => $decoderId,
            'channel_id' => $ch,
        ];
    }
    
    // No delay - langsung repeat
}

echo "\n💾 Saving keyframes to database...\n";
echo "  Total keyframes: " . count($keyframes) . "\n";

// Sort keyframes by timestamp
usort($keyframes, fn($a, $b) => $a['timestamp'] <=> $b['timestamp']);

// Save keyframes
foreach ($keyframes as $kf) {
    $show->keyframes()->create($kf);
}

echo "✅ Keyframes saved!\n\n";

// Log activity
ActivityLog::create([
    'action' => 'Generate Pump Wave Show',
    'description' => "Auto-generated pump wave show: {$showName} ({$totalDuration}s, {$totalCycles} cycles)",
    'ip_address' => '127.0.0.1',
]);

echo "🎉 DONE! Show '{$showName}' created successfully!\n";
echo "================================================\n";
echo "📊 Summary:\n";
echo "  - Show ID: {$show->id}\n";
echo "  - Total Keyframes: " . count($keyframes) . "\n";
echo "  - Duration: {$totalDuration}s\n";
echo "  - Pattern: Ch 1-30 sequential (NO TURN OFF until Ch 30)\n";
echo "  - Interval: {$intervalMs}ms\n";
echo "  - Loop: Forever\n\n";

echo "🌊 Pattern Visual:\n";
echo "  Time:     0ms    300ms   600ms  ...  8700ms  9000ms\n";
echo "            |      |       |           |       |\n";
echo "  Ch 1:     ON ═══════════════════════════════════ OFF\n";
echo "  Ch 2:     ---- ON ═══════════════════════════════ OFF\n";
echo "  Ch 3:     -------- ON ═══════════════════════════ OFF\n";
echo "  ...\n";
echo "  Ch 30:    --------------------------------- ON ═══ OFF\n";
echo "            [   ALL ON BERURUTAN (9s)   ]   [ALL OFF]\n\n";

echo "🔗 View show: http://127.0.0.1:8000/show-decoder-config\n";
echo "================================================\n";

