<?php

// Simple curl test
$ch = curl_init("http://192.168.1.23/api/status");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_VERBOSE, true);

echo "Attempting to connect to ESP32...\n";
$start = microtime(true);

$response = curl_exec($ch);
$elapsed = microtime(true) - $start;

if ($response === false) {
    echo "FAILED after {$elapsed} seconds\n";
    echo "Error: " . curl_error($ch) . "\n";
    echo "Error code: " . curl_errno($ch) . "\n";
} else {
    echo "SUCCESS in {$elapsed} seconds\n";
    echo "Response: {$response}\n";
}

curl_close($ch);
