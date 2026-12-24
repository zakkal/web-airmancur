<?php
/**
 * MONAS Show 1 Generator - TANAH AIRKU (ALL ON + 3 RANDOM BLINKS)
 * Duration: 3:11 (191 seconds)
 * Style: ALL channels ON (200) + 3 random channels BLINK (255)
 * 9 Decoders x 30 Channels = 270 Total DMX Channels
 */

// Configuration
$totalDuration = 191; // 3 minutes 11 seconds
$interval = 150; // milliseconds (fast twinkle)
$totalSteps = ($totalDuration * 1000) / $interval; // 1273 steps

// 9 decoders x 30 channels
$decoders = 9;
$channelsPerDecoder = 30;
$totalChannels = $decoders * $channelsPerDecoder; // 270

echo "🎵 MONAS Show 1: TANAH AIRKU (ALL ON + BLINK) Generator\n";
echo "Duration: {$totalDuration}s | Interval: {$interval}ms | Steps: {$totalSteps}\n";
echo "Channels: {$totalChannels} ({$decoders} decoders x {$channelsPerDecoder})\n";
echo "Style: ALL ON (200) + 3 RANDOM BLINKS (255)\n\n";

$output = [];
$stepNumber = 0;

// Generate pattern: ALL ON + 3 random bright channels
function generateAllOnBlink($step, $totalChannels) {
    $channels = array_fill(0, $totalChannels, 200); // Base: ALL ON at 200
    
    // Pick 3 random channels to blink at 255
    $blinkChannels = [];
    while (count($blinkChannels) < 3) {
        $randomCh = rand(0, $totalChannels - 1);
        if (!in_array($randomCh, $blinkChannels)) {
            $blinkChannels[] = $randomCh;
        }
    }
    
    // Set 3 random channels to full brightness
    foreach ($blinkChannels as $ch) {
        $channels[$ch] = 255;
    }
    
    return $channels;
}

echo "Generating {$totalSteps} steps (ALL ON + 3 random blinks)...\n";

for ($step = 0; $step < $totalSteps; $step++) {
    $channels = generateAllOnBlink($step, $totalChannels);
    
    // Format: step_number,decoder,channel,value (one line per channel)
    for ($d = 0; $d < $decoders; $d++) {
        for ($c = 0; $c < $channelsPerDecoder; $c++) {
            $channelIndex = $d * $channelsPerDecoder + $c;
            $value = $channels[$channelIndex];
            
            // Write ALL channels (even base 200)
            $output[] = sprintf("%d,%d,%d,%d", $stepNumber, $d, $c, $value);
        }
    }
    
    $stepNumber++;
    
    // Progress indicator
    if ($step % 100 == 0) {
        $progress = round(($step / $totalSteps) * 100);
        echo "Progress: {$progress}% ({$step}/{$totalSteps})\n";
    }
}

// Save to file
$filename = 'monas_show1_allOn_data.txt';
file_put_contents($filename, implode("\n", $output));

$fileSize = filesize($filename);
$fileSizeKB = round($fileSize / 1024, 1);

echo "\n✅ DONE!\n";
echo "File: {$filename}\n";
echo "Size: {$fileSizeKB} KB\n";
echo "Total steps: {$stepNumber}\n";
echo "Total lines: " . count($output) . "\n";
echo "\n🎵 Show 1: TANAH AIRKU (ALL ON + BLINK) choreography ready!\n";
echo "Every step: 270 channels ON (200) + 3 random BLINK (255)\n";
