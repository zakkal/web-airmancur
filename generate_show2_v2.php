<?php
// Generate Show 2 Choreography - Version 2 (REVISED)
// Duration: 3:08 (188 seconds)
// Audio: 001.mp3

$steps = [];
$time = 0;

// ===== SECTION 1: 0:00-0:20 (20s) - Berurutan CH1→30, lalu CH30→1 =====
// CH1 → CH30 naik (350ms per channel)
$channels = array_fill(0, 30, 0);
for ($i = 0; $i < 30; $i++) {
    $channels[$i] = 255;
    $steps[] = sprintf("  {%d, {%s}},", $time, implode(',', $channels));
    $time += 350;
}

// CH30 → CH1 turun (350ms per channel) - LANGSUNG tanpa jeda
for ($i = 29; $i >= 0; $i--) {
    $channels[$i] = 0;
    $steps[] = sprintf("  {%d, {%s}},", $time, implode(',', $channels));
    $time += 350;
}

echo "After Section 1 (berurutan): {$time}ms\n";

// ===== SECTION 2: 0:21-0:50 (29s) - Ngacak PELAN (tidak terlalu cepat) =====
// Random strobing dengan timing 250ms (lebih lambat dari 150ms)
$endTime = 50000; // sampai 50 detik
while ($time < $endTime) {
    for ($i = 0; $i < 30; $i++) {
        $channels[$i] = (rand(0, 1) == 1) ? 255 : 0;
    }
    $steps[] = sprintf("  {%d, {%s}},", $time, implode(',', $channels));
    $time += 250; // 250ms = lebih pelan dari sebelumnya (was 150ms)
}

echo "After Section 2 (ngacak pelan): {$time}ms\n";

// ===== SECTION 3: 0:50-0:58 (8s) - Biasa lagi berurutan =====
// Reset semua OFF dulu
$channels = array_fill(0, 30, 0);
$steps[] = sprintf("  {%d, {%s}},", $time, implode(',', $channels));
$time += 200;

// CH1→30 sequential (200ms per channel)
for ($i = 0; $i < 30; $i++) {
    $channels[$i] = 255;
    $steps[] = sprintf("  {%d, {%s}},", $time, implode(',', $channels));
    $time += 200;
}

echo "After Section 3 (biasa lagi): {$time}ms\n";

// ===== SECTION 4: 0:58-1:26 (28s) - Ngacak PELAN lagi =====
$endTime = 86000;
while ($time < $endTime) {
    for ($i = 0; $i < 30; $i++) {
        $channels[$i] = (rand(0, 1) == 1) ? 255 : 0;
    }
    $steps[] = sprintf("  {%d, {%s}},", $time, implode(',', $channels));
    $time += 250; // 250ms = pelan
}

echo "After Section 4 (ngacak pelan lagi): {$time}ms\n";

// ===== SECTION 5: 1:27-2:00 (33s) - Ngacak tapi TERATUR (patterned) =====
// 6 pola yang berulang dengan timing 500ms per pattern
$patterns = [
    [1,1,1,1,1,0,0,0,0,0,1,1,1,1,1,0,0,0,0,0,1,1,1,1,1,0,0,0,0,0],
    [0,0,0,0,0,1,1,1,1,1,0,0,0,0,0,1,1,1,1,1,0,0,0,0,0,1,1,1,1,1],
    [1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0],
    [0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1,0,1],
    [1,1,0,0,1,1,0,0,1,1,0,0,1,1,0,0,1,1,0,0,1,1,0,0,1,1,0,0,1,1],
    [0,0,1,1,0,0,1,1,0,0,1,1,0,0,1,1,0,0,1,1,0,0,1,1,0,0,1,1,0,0],
];

$endTime = 120000;
$patternIdx = 0;
while ($time < $endTime) {
    $pattern = $patterns[$patternIdx % 6];
    for ($i = 0; $i < 30; $i++) {
        $channels[$i] = $pattern[$i] * 255;
    }
    $steps[] = sprintf("  {%d, {%s}},", $time, implode(',', $channels));
    $time += 500; // 500ms per pattern
    $patternIdx++;
}

echo "After Section 5 (teratur): {$time}ms\n";

// ===== SECTION 6: 2:01-3:08 (67s) - Ngacak PELAN sampai habis =====
$endTime = 187850; // hampir akhir
while ($time < $endTime) {
    for ($i = 0; $i < 30; $i++) {
        $channels[$i] = (rand(0, 1) == 1) ? 255 : 0;
    }
    $steps[] = sprintf("  {%d, {%s}},", $time, implode(',', $channels));
    $time += 250; // 250ms = pelan
}

echo "After Section 6 (ngacak pelan sampai akhir): {$time}ms\n";

// ===== FINAL STEP: Fade to black at 3:08 =====
$channels = array_fill(0, 30, 0);
$steps[] = sprintf("  {%d, {%s}},", 188000, implode(',', $channels));

echo "\nTotal steps: " . count($steps) . "\n";
echo "Total duration: 188 seconds (3:08)\n";

// Output ke file
$output = "// ===== SHOW 2 DATA (001.mp3, 3:08 = 188s) - REVISED =====\n";
$output .= "const ShowStep show2Steps[] PROGMEM = {\n";
$output .= implode("\n", $steps) . "\n";
$output .= "};\n";
$output .= "Total steps: " . count($steps) . "\n";

file_put_contents('show2_data_v2.txt', $output);
echo "\n✓ Output saved to: show2_data_v2.txt\n";
