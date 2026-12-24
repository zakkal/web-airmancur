<?php
/**
 * ========================================
 * SHOW 2 CHOREOGRAPHY GENERATOR
 * ========================================
 * Reads: show2_timing_template.txt
 * Generates: show2_data.h
 * 
 * Generated: 2026-12-21
 */

// Input/output files
$inputFile = __DIR__ . '/show2_timing_template.txt';
$outputFile = __DIR__ . '/show2_data.h';

// Check input file exists
if (!file_exists($inputFile)) {
    die("❌ Error: $inputFile not found!\n");
}

// Read configuration
$lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$config = [
    'hardware' => 'POMPA',
    'duration' => 180,
    'show_name' => 'Custom Show 2'
];
$keyframes = [];
$specialEffects = [];

echo "========================================\n";
echo "SHOW 2 GENERATOR\n";
echo "========================================\n\n";

// Parse file
foreach ($lines as $line) {
    $line = trim($line);
    
    // Skip comments and empty lines
    if (empty($line) || $line[0] === '#') continue;
    
    // Parse configuration
    if (strpos($line, '=') !== false) {
        list($key, $value) = array_map('trim', explode('=', $line, 2));
        $key = strtolower($key);
        $value = trim($value);
        
        if ($key === 'hardware') {
            $config['hardware'] = strtoupper($value);
        } elseif ($key === 'duration') {
            $config['duration'] = (int)$value;
        } elseif ($key === 'show_name') {
            $config['show_name'] = $value;
        }
        continue;
    }
    
    // Parse keyframes (FORMAT: 00.00 | SPEC)
    if (strpos($line, '|') !== false) {
        list($time, $spec) = array_map('trim', explode('|', $line, 2));
        
        // Check for special effects
        $spec_upper = strtoupper($spec);
        if (strpos($spec_upper, 'CURTAIN') === 0 || 
            strpos($spec_upper, 'CHASE') === 0 || 
            strpos($spec_upper, 'LOOP') === 0) {
            $specialEffects[] = $line;
            continue;
        }
        
        $keyframes[] = [
            'time' => (float)$time,
            'spec' => $spec
        ];
    }
}

// Determine hardware specs
$channelsPerDecoder = 16;
$totalDecoders = 11;
$totalChannels = 176;

if ($config['hardware'] === 'LAMPU') {
    $channelsPerDecoder = 30;
    $totalDecoders = 9;
    $totalChannels = 270;
} elseif ($config['hardware'] === 'RGB') {
    $channelsPerDecoder = 30;
    $totalDecoders = 1;
    $totalChannels = 30;
}

echo "📊 Configuration:\n";
echo "   Hardware: {$config['hardware']}\n";
echo "   Decoders: $totalDecoders × $channelsPerDecoder channels = $totalChannels channels\n";
echo "   Duration: {$config['duration']}s\n";
echo "   Show Name: {$config['show_name']}\n";
echo "   Keyframes: " . count($keyframes) . "\n";
echo "   Special Effects: " . count($specialEffects) . "\n\n";

// Helper functions
function createEmptyState($totalChannels) {
    return array_fill(0, $totalChannels, 0);
}

function setDecoder(&$state, $decoder, $channels, $channelsPerDecoder) {
    $baseIndex = ($decoder - 1) * $channelsPerDecoder;
    
    if (is_array($channels)) {
        foreach ($channels as $ch) {
            if ($ch >= 1 && $ch <= $channelsPerDecoder) {
                $state[$baseIndex + $ch - 1] = 255;
            }
        }
    } elseif ($channels === 'ALL') {
        for ($i = 0; $i < $channelsPerDecoder; $i++) {
            $state[$baseIndex + $i] = 255;
        }
    }
}

function ts($seconds) {
    return (int)($seconds * 1000);
}

// Generate keyframes
$outputKeyframes = [];

foreach ($keyframes as $kf) {
    $time = $kf['time'];
    $spec = trim($kf['spec']);
    $state = createEmptyState($totalChannels);
    
    // Parse spec
    $spec_upper = strtoupper($spec);
    
    if ($spec_upper === 'CLEAR') {
        // All OFF
        $outputKeyframes[] = [ts($time), $state];
        continue;
    }
    
    if ($spec_upper === 'FINALE') {
        // All decoders all channels ON
        for ($dec = 1; $dec <= $totalDecoders; $dec++) {
            setDecoder($state, $dec, 'ALL', $channelsPerDecoder);
        }
        $outputKeyframes[] = [ts($time), $state];
        continue;
    }
    
    // Parse decoder:channels format
    // Examples: "1:ALL", "1,2,3:ALL", "10:[15,16]"
    if (strpos($spec, ':') !== false) {
        list($decoderPart, $channelPart) = explode(':', $spec, 2);
        
        // Parse decoders (can be comma-separated)
        $decoders = array_map('intval', explode(',', $decoderPart));
        
        // Parse channels
        $channelPart = trim($channelPart);
        if (strtoupper($channelPart) === 'ALL') {
            $channels = 'ALL';
        } elseif (preg_match('/\[([\d,\s]+)\]/', $channelPart, $matches)) {
            $channels = array_map('intval', explode(',', $matches[1]));
        } else {
            echo "⚠️  Warning: Invalid channel spec '$channelPart' at time $time\n";
            continue;
        }
        
        // Apply to all specified decoders
        foreach ($decoders as $dec) {
            if ($dec >= 1 && $dec <= $totalDecoders) {
                setDecoder($state, $dec, $channels, $channelsPerDecoder);
            }
        }
        
        $outputKeyframes[] = [ts($time), $state];
    } else {
        echo "⚠️  Warning: Invalid spec format '$spec' at time $time\n";
    }
}

// Sort by timestamp
usort($outputKeyframes, function($a, $b) {
    return $a[0] - $b[0];
});

// Process special effects (future implementation)
if (count($specialEffects) > 0) {
    echo "⚠️  Special effects found but not yet implemented:\n";
    foreach ($specialEffects as $effect) {
        echo "   - $effect\n";
    }
    echo "\n";
}

// Generate C++ output
$output = "// Auto-generated: SHOW 2 - {$config['show_name']}\n";
$output .= "// Hardware: {$config['hardware']} ($totalChannels channels)\n";
$output .= "// Duration: {$config['duration']}s\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";
$output .= "const int show2StepCount = " . count($outputKeyframes) . ";\n\n";
$output .= "const ShowStep show2Steps[] PROGMEM = {\n";

foreach ($outputKeyframes as $i => $kf) {
    $timestamp = $kf[0];
    $channels = $kf[1];
    
    $channelStr = implode(',', $channels);
    $comma = ($i < count($outputKeyframes) - 1) ? ',' : '';
    
    $output .= "  {{$timestamp}, {{$channelStr}}}{$comma}\n";
}

$output .= "};\n";

// Write output file
file_put_contents($outputFile, $output);

echo "✅ Show 2 generated successfully!\n";
echo "📄 Output: $outputFile\n";
echo "📊 Total keyframes: " . count($outputKeyframes) . "\n";
echo "⏱️  Duration: {$config['duration']}s\n";
echo "\n";
echo "🚀 Next steps:\n";
echo "   1. Review generated show2_data.h\n";
echo "   2. Copy to firmware folder (e.g., standalone_11DECODER_16CH/)\n";
echo "   3. Update firmware show2Duration = {$config['duration']}\n";
echo "   4. Compile and upload to ESP32\n";
echo "   5. Test with web interface: /start2\n";
echo "\n";
echo "========================================\n";
