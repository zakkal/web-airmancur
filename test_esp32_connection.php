<?php

// Test ESP32 Connection
// Run: php test_esp32_connection.php

$esp32Ip = '192.168.1.10';

echo "=== ESP32 Connection Test ===\n\n";

// Test 1: Check status
echo "1. Testing GET /api/status...\n";
$ch = curl_init("http://{$esp32Ip}/api/status");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "   ERROR: {$error}\n";
} else {
    echo "   HTTP {$httpCode}\n";
    echo "   Response: {$response}\n";
}

echo "\n";

// Test 2: Turn on channel (Decoder 1, Channel 1, Red)
echo "2. Testing POST /api/channel/color (Decoder 1, Channel 1, RED)...\n";
$ch = curl_init("http://{$esp32Ip}/api/channel/color");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'decoder' => 1,
    'channel' => 1,
    'r' => 255,
    'g' => 0,
    'b' => 0,
]));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "   ERROR: {$error}\n";
} else {
    echo "   HTTP {$httpCode}\n";
    echo "   Response: {$response}\n";
}

echo "\n";

// Test 3: Turn off all
echo "3. Testing POST /api/all/off...\n";
$ch = curl_init("http://{$esp32Ip}/api/all/off");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "   ERROR: {$error}\n";
} else {
    echo "   HTTP {$httpCode}\n";
    echo "   Response: {$response}\n";
}

echo "\n=== Test Complete ===\n";
