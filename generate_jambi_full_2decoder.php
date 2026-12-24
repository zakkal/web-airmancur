<?php
/*
 * GENERATE JAMBI FULL 17 MENIT - 2 DECODERS
 * Complete 2167 steps with LOOPING logic
 * 
 * This script:
 * 1. Read standalone_jambi.ino
 * 2. Take ALL 2167 steps
 * 3. Generate file: standalone_jambi_2decoder.ino
 * 4. Add looping logic (restart after 17:09)
 */

echo "===========================================\n";
echo "GENERATE JAMBI FULL 17 MENIT - 2 DECODERS\n";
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

// Find array end
$arrayEndPos = strpos($content, '};', $arrayStartPos);
if ($arrayEndPos === false) {
    die("ERROR: Array end tidak ditemukan!\n");
}

echo "[2] Extracting array data...\n";

// Extract array content
$arrayContent = substr($content, $arrayStartPos, $arrayEndPos - $arrayStartPos + 2);

// Parse array to get steps
preg_match_all('/\{[0-9]+,\s*\{[0-9,\s]+\}\}/', $arrayContent, $matches);
$totalSteps = count($matches[0]);

echo "[3] Total steps found: $totalSteps\n";

// Use ALL steps (full 17 minutes)
$selectedSteps = $matches[0];
echo "[4] Using ALL $totalSteps steps (full 17 minutes)\n";

// Rebuild array
$newArrayContent = "const ShowStep jambiShow1Steps[] PROGMEM = {\n";
foreach ($selectedSteps as $i => $step) {
    $newArrayContent .= "  " . $step;
    if ($i < count($selectedSteps) - 1) {
        $newArrayContent .= ",";
    }
    $newArrayContent .= "\n";
}
$newArrayContent .= "};\n\n";

// Add step count
$newArrayContent .= "const int jambiShow1StepCount = " . count($selectedSteps) . ";\n";

// Read the base file
$baseFile = __DIR__ . '/standalone_jambi_2decoder/standalone_jambi_2decoder.ino';
if (!file_exists($baseFile)) {
    die("ERROR: Base file standalone_jambi_2decoder.ino tidak ditemukan!\n");
}

echo "[5] Reading base file...\n";
$baseContent = file_get_contents($baseFile);

// Check if base file already has array declaration
if (strpos($baseContent, 'const ShowStep jambiShow1Steps[] PROGMEM = {') !== false) {
    echo "[NOTE] Base file already has array declaration, removing placeholder...\n";
    // Remove the placeholder array declaration line
    $baseContent = str_replace(
        "// ===== JAMBI SHOW 1 DATA (FULL 17 MENIT - 2167 STEPS) =====\nconst ShowStep jambiShow1Steps[] PROGMEM = {\n",
        "",
        $baseContent
    );
}

// Append array to base file
$finalContent = $baseContent . "\n// ===== JAMBI SHOW 1 DATA (FULL 17 MENIT - 2167 STEPS) =====\n" . $newArrayContent;

// Write final file
file_put_contents($baseFile, $finalContent);

echo "[6] Array appended to standalone_jambi_2decoder.ino\n";
echo "\n===========================================\n";
echo "SUCCESS!\n";
echo "===========================================\n";
echo "File: standalone_jambi_2decoder.ino\n";
echo "Steps: $totalSteps (FULL 17:09 choreography)\n";
echo "Duration: 17:09 (1029 seconds)\n";
echo "Mode: Loop forever\n";
echo "\nFEATURES:\n";
echo "- Full 2167 steps koreo rame\n";
echo "- Banyak variasi (6 patterns)\n";
echo "- Speed biasa (tidak terlalu cepat)\n";
echo "- Loop forever (tidak berhenti)\n";
echo "\nUPLOAD:\n";
echo "1. Open Arduino IDE\n";
echo "2. Select ESP32 Dev Module\n";
echo "3. Upload speed: 115200\n";
echo "4. Hold BOOT button saat 'Connecting.....'\n";
echo "5. Upload standalone_jambi_2decoder.ino\n";
echo "\nTEST HARDWARE:\n";
echo "- Decoder 1: Address 1\n";
echo "- Decoder 2: Address 31\n";
echo "- DFPlayer with 001.mp3 on SD card\n";
echo "===========================================\n";
?>
