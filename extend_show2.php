<?php

// Extend Show 2 from 188s to 254s with random flicker pattern
// Duration: 66 seconds (188000ms to 254000ms)

$steps = [];
$currentTime = 188000; // Start from where Show 2 ends
$endTime = 254000; // End at 4:14

// Keep all channels ON as base
$baseState = array_fill(0, 30, 255);

// Random flicker every 2 seconds (3-8 channels randomly OFF)
while ($currentTime < $endTime) {
    $state = $baseState;
    
    // Randomly turn OFF 3-8 channels
    $offCount = rand(3, 8);
    $offChannels = array_rand(array_flip(range(0, 29)), $offCount);
    
    if (!is_array($offChannels)) {
        $offChannels = [$offChannels];
    }
    
    foreach ($offChannels as $ch) {
        $state[$ch] = 0;
    }
    
    $steps[] = [
        'time' => $currentTime,
        'channels' => $state
    ];
    
    $currentTime += 2000; // Every 2 seconds
}

// Final step: ALL OFF at 254s
$steps[] = [
    'time' => 254000,
    'channels' => array_fill(0, 30, 0)
];

// Generate output
echo "// Extended Show 2 choreography (188s - 254s)\n";
foreach ($steps as $step) {
    $channelStr = implode(',', $step['channels']);
    echo "  {{$step['time']}, {{$channelStr}}},\n";
}

echo "\nTotal steps added: " . count($steps) . "\n";
echo "New Show 2 duration: 254 seconds (4:14)\n";

// Save to file
file_put_contents('show2_extended.txt', implode("\n", array_map(function($step) {
    $channelStr = implode(',', $step['channels']);
    return "  {{$step['time']}, {{$channelStr}}},";
}, $steps)));

echo "\nSaved to show2_extended.txt\n";
