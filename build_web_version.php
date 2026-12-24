<?php
/**
 * Build Web Version - Combine Web Sketch + Choreography Data
 * 
 * This script will:
 * 1. Read the web sketch template
 * 2. Read the choreography data
 * 3. Combine them into final .ino file
 */

echo "========================================\n";
echo "BUILDING WEB VERSION FOR 9 DECODER MONAS\n";
echo "========================================\n\n";

// Files
$webTemplate = __DIR__ . '/standalone_9decoder_monas/standalone_9decoder_monas_web.ino';
$dataFile = __DIR__ . '/show_9decoder_monas_data.txt';
$outputFile = __DIR__ . '/standalone_9decoder_monas/standalone_9decoder_monas_web.ino';

// Check files exist
if (!file_exists($webTemplate)) {
    die("ERROR: Web template not found: $webTemplate\n");
}

if (!file_exists($dataFile)) {
    die("ERROR: Data file not found: $dataFile\n");
}

echo "[1/4] Reading web template...\n";
$webCode = file_get_contents($webTemplate);
echo "   Size: " . number_format(strlen($webCode)) . " bytes\n\n";

echo "[2/4] Reading choreography data...\n";
$dataCode = file_get_contents($dataFile);
echo "   Size: " . number_format(strlen($dataCode)) . " bytes\n\n";

echo "[3/4] Combining files...\n";

// Find where to insert data (after the comment marker)
$marker = "// DATA CHOREOGRAPHY - COPY PASTE DARI show_9decoder_monas_data.txt KE BAWAH INI!";
$markerPos = strpos($webCode, $marker);

if ($markerPos === false) {
    die("ERROR: Marker not found in web template!\n");
}

// Cut at marker and append data
$beforeMarker = substr($webCode, 0, $markerPos + strlen($marker));
$finalCode = $beforeMarker . "\n\n" . $dataCode;

echo "   Template: " . number_format(strlen($webCode)) . " bytes\n";
echo "   Data: " . number_format(strlen($dataCode)) . " bytes\n";
echo "   Combined: " . number_format(strlen($finalCode)) . " bytes\n\n";

echo "[4/4] Writing final file...\n";
file_put_contents($outputFile, $finalCode);
echo "   Written to: $outputFile\n\n";

// Count lines
$lines = substr_count($finalCode, "\n") + 1;

echo "========================================\n";
echo "SUCCESS! WEB VERSION READY!\n";
echo "========================================\n\n";

echo "File Details:\n";
echo "  Location: $outputFile\n";
echo "  Size: " . number_format(strlen($finalCode)) . " bytes (" . round(strlen($finalCode) / 1024, 1) . " KB)\n";
echo "  Lines: " . number_format($lines) . "\n";
echo "  Channels: 270 (9 decoders x 30)\n";
echo "  Steps: 637\n";
echo "  Duration: 3:11 (191 seconds)\n\n";

echo "Features:\n";
echo "  ✅ WiFi Web Interface\n";
echo "  ✅ Access Point Mode (default)\n";
echo "  ✅ Station Mode (optional)\n";
echo "  ✅ Start/Stop dari web\n";
echo "  ✅ Volume control\n";
echo "  ✅ Real-time status\n";
echo "  ✅ Progress bar\n";
echo "  ✅ Responsive design\n\n";

echo "WiFi Settings:\n";
echo "  AP SSID: MONAS-9DECODER\n";
echo "  AP Password: monas2026\n";
echo "  AP IP: http://192.168.4.1\n";
echo "  mDNS: http://monas.local\n\n";

echo "Next Steps:\n";
echo "  1. Open Arduino IDE\n";
echo "  2. Load: standalone_9decoder_monas_web.ino\n";
echo "  3. Upload to ESP32\n";
echo "  4. Connect to WiFi 'MONAS-9DECODER'\n";
echo "  5. Open http://192.168.4.1\n";
echo "  6. Control show dari web! 🎉\n\n";

echo "========================================\n";
echo "READY TO UPLOAD!\n";
echo "========================================\n";
?>
