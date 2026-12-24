<?php
/*
 * GENERATE JAMBI SHOW 1 - RUNNING WATER PATTERN
 * Sequential chase effect - kayak air mengalir
 * 17:09 (1029 seconds), starts at 11s
 */

$duration = 1029; // 17:09
$startTime = 11;  // Start choreography at 11 seconds

// Output file
$output = "jambi_running_data.txt";

// Pattern settings
$totalChannels = 60; // 30 Grup A + 30 Grup B
$chaseLength = 8;    // Berapa channel yang nyala bersamaan (tail length)
$speed = 150;        // Milliseconds per step (semakin kecil = semakin cepat)

echo "Generating RUNNING WATER pattern...\n";
echo "Duration: {$duration}s, Start: {$startTime}s\n";
echo "Chase length: {$chaseLength} channels, Speed: {$speed}ms/step\n\n";

$steps = [];
$currentTime = 0;

// First step - all dark for 11 seconds
$channels = array_fill(0, $totalChannels, 0);
$steps[] = [
    'time' => 0,
    'channels' => $channels
];

echo "Step 1: All dark (0-11s)\n";

// Start choreography at 11 seconds
$currentTime = $startTime * 1000; // Convert to ms
$position = 0; // Current position in the chase

// Generate running pattern until end
$stepCount = 2;
$endTime = $duration * 1000;

while ($currentTime < $endTime) {
    $channels = array_fill(0, $totalChannels, 0);
    
    // Create running chase effect
    // Turn ON $chaseLength channels in sequence
    for ($i = 0; $i < $chaseLength; $i++) {
        $channelIndex = ($position + $i) % $totalChannels;
        
        // Fade effect - brightness decreases along the tail
        $brightness = 255 - (int)($i * (255 / $chaseLength));
        $channels[$channelIndex] = max(0, $brightness);
    }
    
    $steps[] = [
        'time' => $currentTime,
        'channels' => $channels
    ];
    
    if ($stepCount % 50 == 0) {
        $currentSeconds = (int)($currentTime / 1000);
        echo "Step {$stepCount}: Time {$currentSeconds}s, Position CH" . ($position + 1) . "\n";
    }
    
    // Move to next position
    $position = ($position + 1) % $totalChannels;
    $currentTime += $speed;
    $stepCount++;
}

echo "\nTotal steps generated: " . count($steps) . "\n";
echo "Pattern: Running chase with {$chaseLength}-channel tail\n";
echo "Effect: Sequential water flow across all channels\n\n";

// Write to file in Arduino format
$content = "// ===== JAMBI SHOW 1 DATA (RUNNING WATER - 17:09) =====\n";
$content .= "const ShowStep jambiShow1Steps[] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = implode(',', $step['channels']);
    $comma = ($index < count($steps) - 1) ? ',' : '';
    $content .= "  {{$step['time']}, {{$channelStr}}}{$comma}\n";
}

$content .= "};\n\n";
$content .= "const int jambiShow1StepCount = sizeof(jambiShow1Steps) / sizeof(ShowStep);\n";
$content .= "// Total steps: " . count($steps) . "\n";
$content .= "// Pattern: Running water chase ({$chaseLength} channels)\n";
$content .= "// Speed: {$speed}ms per step\n";

file_put_contents($output, $content);

echo "✓ File generated: {$output}\n";
echo "✓ Ready to copy to Arduino!\n";
echo "\nPattern preview:\n";
echo "- Channels flow sequentially (CH1→CH2→CH3...→CH60→CH1)\n";
echo "- {$chaseLength} channels ON simultaneously\n";
echo "- Brightness fades along the tail\n";
echo "- Continuous smooth motion\n";
echo "- Mirroring: Grup A (CH1-30) and Grup B (CH31-60)\n";
?>
