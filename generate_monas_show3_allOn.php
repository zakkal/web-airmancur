<?php
/**
 * MONAS Show 3 Generator - RASA SAYANGE (ALL ON + 5 RANDOM BLINKS)
 * Duration: 2:45 (165 seconds)
 * Style: ALL channels ON (200) + 5 random channels BLINK (255)
 * Different from Show 1: 5 blinks instead of 3, slower interval
 * 9 Decoders x 30 Channels = 270 Total DMX Channels
 */

// Configuration
$totalDuration = 165; // 2 minutes 45 seconds
$interval = 200; // milliseconds (slower than Show 1's 150ms)
$totalSteps = ($totalDuration * 1000) / $interval; // 825 steps

// 9 decoders x 30 channels
$decoders = 9;
$channelsPerDecoder = 30;
$totalChannels = $decoders * $channelsPerDecoder; // 270

echo "🎵 MONAS Show 3: RASA SAYANGE (ALL ON + BLINK) Generator\n";
echo "Duration: {$totalDuration}s | Interval: {$interval}ms | Steps: {$totalSteps}\n";
echo "Channels: {$totalChannels} ({$decoders} decoders x {$channelsPerDecoder})\n";
echo "Style: ALL ON (200) + 5 RANDOM BLINKS (255)\n";
echo "Difference: Show 1 = 3 blinks (150ms), Show 3 = 5 blinks (200ms)\n\n";

$output = [];
$stepNumber = 0;

// Generate pattern: ALL ON + 5 random bright channels
function generateAllOnBlink($step, $totalChannels) {
    $channels = array_fill(0, $totalChannels, 200); // Base: ALL ON at 200
    
    // Pick 5 random channels to blink at 255
    $blinkChannels = [];
    while (count($blinkChannels) < 5) {
        $randomCh = rand(0, $totalChannels - 1);
        if (!in_array($randomCh, $blinkChannels)) {
            $blinkChannels[] = $randomCh;
        }
    }
    
    // Set 5 random channels to full brightness
    foreach ($blinkChannels as $ch) {
        $channels[$ch] = 255;
    }
    
    return $channels;
}

echo "Generating {$totalSteps} steps (ALL ON + 5 random blinks)...\n";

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
$filename = 'monas_show3_allOn_data.txt';
file_put_contents($filename, implode("\n", $output));

$fileSize = filesize($filename);
$fileSizeKB = round($fileSize / 1024, 1);

echo "\n✅ DONE!\n";
echo "File: {$filename}\n";
echo "Size: {$fileSizeKB} KB\n";
echo "Total steps: {$stepNumber}\n";
echo "Total lines: " . count($output) . "\n";
echo "\n🎵 Show 3: RASA SAYANGE (ALL ON + BLINK) choreography ready!\n";
echo "Every step: 270 channels ON (200) + 5 random BLINK (255)\n";
