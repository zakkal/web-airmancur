<?php
/*
 * GENERATE JAMBI 5-6 MENIT (30% DARI 17 MENIT)
 * Loop 3x untuk dapat ~17 menit total
 * 
 * Script ini:
 * 1. Baca standalone_jambi.ino
 * 2. Ambil 30% pertama dari array (steps 0-650)
 * 3. Generate file baru: standalone_jambi_5min.ino
 * 4. Tambah looping logic (loop 3x = ~17 menit)
 */

echo "===========================================\n";
echo "GENERATE JAMBI 5-6 MENIT (LOOP 3X)\n";
echo "===========================================\n\n";

// Read original file
$originalFile = __DIR__ . '/standalone_jambi/standalone_jambi.ino';
if (!file_exists($originalFile)) {
    die("ERROR: File standalone_jambi.ino tidak ditemukan!\n");
}

echo "[1] Reading original file...\n";
$content = file_get_contents($originalFile);

// Find array start
$arrayStartPos = strpos($content, 'const ShowStep jambiShow1Steps[] PROGMEM = {');
if ($arrayStartPos === false) {
    die("ERROR: Array jambiShow1Steps tidak ditemukan!\n");
}

// Find array end (closing brace + semicolon)
$arrayEndPos = strpos($content, '};', $arrayStartPos);
if ($arrayEndPos === false) {
    die("ERROR: Array end tidak ditemukan!\n");
}

echo "[2] Extracting array data...\n";

// Extract everything before array
$beforeArray = substr($content, 0, $arrayStartPos);

// Extract array content
$arrayContent = substr($content, $arrayStartPos, $arrayEndPos - $arrayStartPos + 2);

// Extract everything after array
$afterArray = substr($content, $arrayEndPos + 2);

// Parse array to count steps
preg_match_all('/\{[0-9,\s]+\}/', $arrayContent, $matches);
$totalSteps = count($matches[0]);

echo "[3] Total steps found: $totalSteps\n";

// Calculate 30% (lighter, more stable)
$targetSteps = (int)($totalSteps * 0.30);
echo "[4] Target steps (30%): $targetSteps\n";

// Take first 30% of steps
$selectedSteps = array_slice($matches[0], 0, $targetSteps);
echo "[5] Selected $targetSteps steps\n";

// Rebuild array
$newArrayContent = "const ShowStep jambiShow1Steps[] PROGMEM = {\n";
foreach ($selectedSteps as $i => $step) {
    $newArrayContent .= "  " . $step;
    if ($i < count($selectedSteps) - 1) {
        $newArrayContent .= ",";
    }
    $newArrayContent .= "\n";
}
$newArrayContent .= "};";

// Update header comments
$beforeArray = str_replace(
    '17:09 (1029 seconds)',
    '~5-6 menit (loops 3x = ~17 menit total)',
    $beforeArray
);

$beforeArray = str_replace(
    'STABLE VERSION (ANTI BOCOR!)',
    '5-6 MENIT VERSION - LOOPS 3X FOR 17 MIN!',
    $beforeArray
);

$beforeArray = str_replace(
    'Only 2167 steps',
    'Only ' . $targetSteps . ' steps (30% from original, lighter & stable)',
    $beforeArray
);

// Update duration in code
$beforeArray = preg_replace(
    '/Serial\.println\("Duration: 17:09.*?\);/',
    'Serial.println("Duration: ~5-6 menit (loops 3x = ~17 min total) - STABLE!");',
    $beforeArray
);

// Add looping logic to updateShow1 function in afterArray
$afterArray = str_replace(
    'if (elapsed >= 1029000) {
    stopShow();
    Serial.println("\nStable Show completed!\n");
  }',
    '// ===== LOOPING: Restart when reached end of array! =====
  if (currentStepIndex >= jambiShow1StepCount) {
    Serial.println("\n========================================");
    Serial.println("SHOW LOOP COMPLETED - RESTARTING!");
    Serial.println("========================================\n");
    
    // Reset to beginning
    currentStepIndex = 0;
    showStartTime = millis();
    
    // Restart music (loop 3x total = ~17 min)
    if (dfPlayerReady) {
      dfPlayer.play(1);
      Serial.println("Music: Restarting 001.mp3 (loop continues)");
    }
    
    Serial.println("[LOOP] Show cycle restarted - akan loop terus!\n");
    
    // Small delay for clean restart
    delay(500);
    yield();
  }',
    $afterArray
);

// Combine all parts
$newContent = $beforeArray . $newArrayContent . $afterArray;

// Write new file
$outputDir = __DIR__ . '/standalone_jambi_5min';
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
    echo "[6] Created directory: standalone_jambi_5min/\n";
}

$outputFile = $outputDir . '/standalone_jambi_5min.ino';
file_put_contents($outputFile, $newContent);

echo "[7] File generated: standalone_jambi_5min.ino\n";
echo "\n===========================================\n";
echo "SUCCESS!\n";
echo "===========================================\n";
echo "Output: $outputFile\n";
echo "Steps: $targetSteps (30% dari $totalSteps)\n";
echo "Duration: ~5-6 menit per cycle\n";
echo "Loops: 3x = ~17 menit total\n";
echo "\nSTRATEGY:\n";
echo "- Lighter array (30% size)\n";
echo "- More stable (less memory)\n";
echo "- Loops 3x for full duration\n";
echo "- Koreo rame tapi repetitive\n";
echo "\nNext: Upload standalone_jambi_5min.ino ke ESP32!\n";
echo "===========================================\n";
?>
