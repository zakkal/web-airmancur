<?php
/**
 * Generator untuk 3-Group Cycling Pattern
 * Pattern: 1-4-7, 2-5-8, 3-6-9, dst (3 group bergantian)
 * 
 * Show 1: TANAH AIRKU (3:11 = 191s, interval 150ms)
 * Show 2: BUNGONG JEUMPA (3:09 = 189s, interval 250ms)
 * Show 3: RASA SAYANGE (2:45 = 165s, interval 200ms)
 */

// Configuration
$shows = [
    1 => [
        'name' => 'TANAH AIRKU',
        'duration' => 191, // seconds
        'interval' => 150, // milliseconds
        'output' => 'monas_show1_3group_data.txt'
    ],
    2 => [
        'name' => 'BUNGONG JEUMPA', 
        'duration' => 189,
        'interval' => 250,
        'output' => 'monas_show2_3group_data.txt'
    ],
    3 => [
        'name' => 'RASA SAYANGE',
        'duration' => 165,
        'interval' => 200,
        'output' => 'monas_show3_3group_data.txt'
    ]
];

// DMX Configuration
$TOTAL_DECODERS = 9;
$CHANNELS_PER_DECODER = 30;
$TOTAL_CHANNELS = $TOTAL_DECODERS * $CHANNELS_PER_DECODER; // 270

echo "🎵 MONAS 3-Group Cycling Pattern Generator\n";
echo "==========================================\n\n";

foreach ($shows as $showNum => $config) {
    echo "Generating Show {$showNum}: {$config['name']}...\n";
    
    $duration = $config['duration'];
    $interval = $config['interval'];
    $totalSteps = floor(($duration * 1000) / $interval);
    
    echo "  Duration: {$duration}s\n";
    echo "  Interval: {$interval}ms\n";
    echo "  Total Steps: {$totalSteps}\n";
    
    // Create 3 groups
    $groups = [
        1 => [], // Channels: 1, 4, 7, 10, ...
        2 => [], // Channels: 2, 5, 8, 11, ...
        3 => []  // Channels: 3, 6, 9, 12, ...
    ];
    
    // Distribute all 270 channels into 3 groups
    for ($ch = 1; $ch <= $TOTAL_CHANNELS; $ch++) {
        $groupNum = (($ch - 1) % 3) + 1; // 1,2,3,1,2,3,...
        $groups[$groupNum][] = $ch;
    }
    
    echo "  Group 1: " . count($groups[1]) . " channels (1,4,7...)\n";
    echo "  Group 2: " . count($groups[2]) . " channels (2,5,8...)\n";
    echo "  Group 3: " . count($groups[3]) . " channels (3,6,9...)\n";
    
    // Generate choreography
    $output = '';
    
    for ($step = 0; $step < $totalSteps; $step++) {
        // Determine which group is active (cycling: 1→2→3→1→2→3...)
        $activeGroup = ($step % 3) + 1;
        
        // Build step data
        $stepData = [];
        
        // All channels from active group → 255 (ON)
        // All other channels → 0 (OFF)
        for ($ch = 1; $ch <= $TOTAL_CHANNELS; $ch++) {
            $groupNum = (($ch - 1) % 3) + 1;
            $brightness = ($groupNum === $activeGroup) ? 255 : 0;
            
            $decoder = ceil($ch / $CHANNELS_PER_DECODER);
            $channel = (($ch - 1) % $CHANNELS_PER_DECODER) + 1;
            
            $stepData[] = "{$decoder},{$channel},{$brightness}";
        }
        
        // Write step
        $output .= implode('|', $stepData) . "\n";
        
        // Progress indicator
        if (($step + 1) % 100 === 0) {
            $percent = round((($step + 1) / $totalSteps) * 100);
            echo "  Progress: {$percent}%\r";
        }
    }
    
    // Save to file
    file_put_contents($config['output'], $output);
    $fileSize = round(filesize($config['output']) / 1024 / 1024, 2);
    
    echo "  ✅ Saved to: {$config['output']} ({$fileSize} MB)\n\n";
}

echo "==========================================\n";
echo "✅ All 3 shows generated successfully!\n\n";

// Summary
echo "📋 SUMMARY:\n";
echo "Pattern: 3-Group Cycling (1-4-7, 2-5-8, 3-6-9)\n";
echo "Each group: 90 channels\n";
echo "Effect: Smooth wave cycling through 3 groups\n\n";

echo "📁 Output Files:\n";
foreach ($shows as $showNum => $config) {
    echo "  Show {$showNum}: {$config['output']}\n";
}

echo "\n🚀 Next Steps:\n";
echo "1. Replace old data files with new 3-group files\n";
echo "2. Update ESP32 firmware to use new choreography\n";
echo "3. Test each show!\n";
?>
