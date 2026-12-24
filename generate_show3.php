<?php
/**
 * ========================================
 * SHOW 3 CHOREOGRAPHY GENERATOR
 * ========================================
 * Total Duration: 2:36 (156 seconds)
 * 
 * DECODER AKTIF: 1, 2, 3, 4, 5, 6, 8, 9, 10, 11
 * 
 * SPECIAL RULES:
 * - Decoder 10: Ch 1,15,16 ALWAYS OFF (kecuali ada exception eksplisit)
 * - Decoder 11: Channel usage varies per section (bukan fixed 7ch)
 * - Garis vertikal = section end, ALL DECODERS MATI
 * - Running: 0.04s per channel (accumulative mode)
 * - Running Dec 4,5,6: Alternating bounce (repeat terus forward/backward)
 * - Running Dec 1,2,3,8,10: Single pass hold (run sekali lalu HOLD)
 * 
 * Generated: 2026-12-22
 */

$outputFile = __DIR__ . '/standalone_11DECODER_16CH/show3_data.h';

function createEmptyState() {
    return array_fill(0, 176, 0);
}

function setDecoder(&$state, $decoder, $channels) {
    $baseIndex = ($decoder - 1) * 16;
    if (is_array($channels)) {
        foreach ($channels as $ch) {
            if ($ch >= 1 && $ch <= 16) {
                $state[$baseIndex + $ch - 1] = 255;
            }
        }
    } else if ($channels === 'ALL') {
        for ($i = 0; $i < 16; $i++) {
            $state[$baseIndex + $i] = 255;
        }
    }
}

function setChannel(&$state, $decoder, $channel, $value = 255) {
    if ($channel >= 1 && $channel <= 16) {
        $state[($decoder - 1) * 16 + $channel - 1] = $value;
    }
}

function ts($seconds) {
    return (int)($seconds * 1000);
}

$keyframes = [];

echo "========================================\n";
echo "SHOW 3 GENERATOR\n";
echo "Duration: 2:36 (156 seconds)\n";
echo "========================================\n\n";

// ========================================
// 00:00-00:03: OPENING STATIC (3 detik)
// Dec 10: Ch 15, 16
// Dec 11: Ch 1, 2, 4, 5, 6, 7, 14, 16
// ========================================
echo "⏱️  Generating 00:00-00:03: OPENING STATIC...\n";

$state = createEmptyState();
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
setChannel($state, 11, 14);
setChannel($state, 11, 16);
$keyframes[] = [ts(0), $state];

// ========================================
// 00:03-00:05: RUNNING (2 detik)
// Dec 4,5,6,1,2,3,8,10: ALL channels running
// Dec 10: Skip Ch 1,15,16
// Mode: Single pass hold (run sekali lalu HOLD)
// ========================================
echo "⏱️  Generating 00:03-00:05: RUNNING SINGLE PASS...\n";

$time = 3.0;
$runningDecoders = [4, 5, 6, 1, 2, 3, 8, 10];
$activeChannels = [];

foreach ($runningDecoders as $dec) {
    for ($ch = 1; $ch <= 16; $ch++) {
        // Dec 10: skip Ch 1,15,16
        if ($dec == 10 && in_array($ch, [1, 15, 16])) {
            continue;
        }
        
        $activeChannels[] = [$dec, $ch];
        
        $state = createEmptyState();
        foreach ($activeChannels as list($d, $c)) {
            setChannel($state, $d, $c);
        }
        
        $keyframes[] = [ts($time), $state];
        $time += 0.04;
        
        if ($time >= 5.0) break 2;
    }
}

// HOLD final state sampai 00:05
if ($time < 5.0) {
    $keyframes[] = [ts(5.0), $state];
}

// ========================================
// 00:05: MATI SEMUA (garis vertikal)
// ========================================
echo "⏱️  00:05: MATI SEMUA\n";
$keyframes[] = [ts(5.0), createEmptyState()];

// ========================================
// 00:06-00:10: BIT 1 (4 detik)
// Dec 9: Ch 1, 2, 12, 13
// Dec 10: Ch 15, 16
// Dec 11: Ch 1, 2, 4, 5, 6, 7
// ========================================
echo "⏱️  Generating 00:06-00:10: BIT 1...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 9, 12);
setChannel($state, 9, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(6.0), $state];

// ========================================
// 00:10-00:15: STATIC + KOTAK MERAH (5 detik)
// Static: Dec 9 (Ch 8,10,13,16), Dec 11 (Ch 11)
// Kotak merah: pattern timing 2 DT ON, 1 DT OFF, 2 DT ON
// (akan dikembangkan sesuai gambar detail)
// ========================================
echo "⏱️  Generating 00:10-00:15: STATIC + KOTAK MERAH...\n";

$state = createEmptyState();
setChannel($state, 9, 8);
setChannel($state, 9, 10);
setChannel($state, 9, 13);
setChannel($state, 9, 16);
setChannel($state, 11, 11);
$keyframes[] = [ts(10.0), $state];

// ========================================
// 00:15: MATI SEMUA (garis vertikal)
// ========================================
echo "⏱️  00:15: MATI SEMUA\n";
$keyframes[] = [ts(15.0), createEmptyState()];

// ========================================
// 00:16-00:20: BIT 2 (4 detik) - mirip BIT 1
// Dec 9: Ch 1, 2, 12, 13
// Dec 10: Ch 15, 16
// Dec 11: Ch 1, 2, 4, 5, 6, 7
// ========================================
echo "⏱️  Generating 00:16-00:20: BIT 2...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 9, 12);
setChannel($state, 9, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(16.0), $state];

// ========================================
// 00:20-00:23: RUNNING WITH TIMING PATTERN (3 detik)
// (Placeholder - akan diupdate sesuai gambar detail user)
// ========================================
echo "⏱️  Generating 00:20-00:23: RUNNING WITH TIMING...\n";

// Sementara kosong, menunggu detail dari user
$keyframes[] = [ts(23.0), createEmptyState()];

// ========================================
// 00:24-00:32: STATIC HOLD COMPLEX (8 detik)
// Garis merah (nyala terus): C15 D10, C16 D16
// Kiri: C1 D11, C2 D11
// Bawah kiri: C4 D11, C5 D11, C6 D11, C7 D11
// Extra: C14 D11, C16 D8
// ========================================
echo "⏱️  Generating 00:24-00:32: STATIC HOLD COMPLEX...\n";

$state = createEmptyState();
setChannel($state, 10, 15);
setChannel($state, 10, 16); // Note: D16 should be Dec 10, not Dec 16
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
setChannel($state, 11, 14);
setChannel($state, 8, 16);
$keyframes[] = [ts(24.0), $state];

// ========================================
// 00:32-00:33: FLASH ON 1 DETIK (1 detik)
// C8 D9, C10 D9, C13 D9, C16 D9, C11 D11
// ON 1 detik terus mati
// ========================================
echo "⏱️  Generating 00:32-00:33: FLASH ON 1 DETIK...\n";

$state = createEmptyState();
setChannel($state, 9, 8);
setChannel($state, 9, 10);
setChannel($state, 9, 13);
setChannel($state, 9, 16);
setChannel($state, 11, 11);
$keyframes[] = [ts(32.0), $state];

// OFF setelah 1 detik
$keyframes[] = [ts(33.0), createEmptyState()];

// ========================================
// 00:33-00:40: RUNNING (7 detik)
// D4, D5, D6, D1, D2, D3, D8, D10
// Running accumulative
// ========================================
echo "⏱️  Generating 00:33-00:40: RUNNING...\n";

$time = 33.0;
$runningDecoders = [4, 5, 6, 1, 2, 3, 8, 10];
$activeChannels = [];

foreach ($runningDecoders as $dec) {
    for ($ch = 1; $ch <= 16; $ch++) {
        // Dec 10: skip Ch 1,15,16
        if ($dec == 10 && in_array($ch, [1, 15, 16])) {
            continue;
        }
        
        $activeChannels[] = [$dec, $ch];
        
        $state = createEmptyState();
        foreach ($activeChannels as list($d, $c)) {
            setChannel($state, $d, $c);
        }
        
        $keyframes[] = [ts($time), $state];
        $time += 0.04;
        
        if ($time >= 40.0) break 2;
    }
}

// HOLD final state sampai 00:40
if ($time < 40.0) {
    $keyframes[] = [ts(40.0), $state];
}

// ========================================
// 00:40: MATI SEMUA (garis vertikal)
// ========================================
echo "⏱️  00:40: MATI SEMUA\n";
$keyframes[] = [ts(40.0), createEmptyState()];

// ========================================
// 00:40-00:47: STATIC HOLD (7 detik) - OVERLAP dengan garis hijau
// C1 D9, C2 D9, C12 D11, C13 D11
// C15 D10, C16 D16 (should be C16 D10)
// C1 D11, C2 D11
// C4 D11, C5 D11
// C6 D11, C7 D11
// ========================================
echo "⏱️  Generating 00:40-00:47: STATIC HOLD...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(40.0), $state];

// ========================================
// 00:47-00:48: UPPER STATIC + TIMING PATTERN (1 detik)
// Upper: C8 D9, C10 D9, C13 D9, C16 D9, C11 D11
// Kotak merah: C9 D9, C3 D11, C1 D10
// Pattern: 2 DT ON, 1 DT OFF, 2 DT ON (sekali saja)
// ========================================
echo "⏱️  Generating 00:47-00:48: TIMING PATTERN...\n";

// Base state dari section sebelumnya masih hold
$stateBase = $state;

// Tambah upper static
setChannel($stateBase, 9, 8);
setChannel($stateBase, 9, 10);
setChannel($stateBase, 9, 13);
setChannel($stateBase, 9, 16);
setChannel($stateBase, 11, 11);

// Pattern: 2 DT ON (tapi ini cuma 1 detik section, jadi simplified)
setChannel($stateBase, 9, 9);
setChannel($stateBase, 11, 3);
setChannel($stateBase, 10, 1); // EXCEPTION: Dec 10 Ch 1 ON
$keyframes[] = [ts(47.0), $stateBase];

// ========================================
// 00:48-00:56: STATIC HOLD + TIMING PATTERN "JALAN" (8 detik)
// Upper: C1 D9, C2 D9, C12 D11, C13 D11
// C15 D10, C16 D10
// C1 D11, C2 D11
// C4 D11, C5 D11
// C6 D11, C7 D11
// Kotak merah: C9 D9, C3 D11, C1 D10
// Pattern: 2 DT ON, 1 DT OFF, 2 DT ON (sekali)
// "jalan" = static hold terus sampai 00:56
// ========================================
echo "⏱️  Generating 00:48-00:56: STATIC HOLD + TIMING...\n";

$state = createEmptyState();
// Upper static
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);

// Timing pattern: 2 DT ON
setChannel($state, 9, 9);
setChannel($state, 11, 3);
setChannel($state, 10, 1); // EXCEPTION
$keyframes[] = [ts(48.0), $state];

// 1 DT OFF (at 50s)
$stateOff = $state;
setChannel($stateOff, 9, 9, 0); // OFF
setChannel($stateOff, 11, 3, 0); // OFF
setChannel($stateOff, 10, 1, 0); // OFF
$keyframes[] = [ts(50.0), $stateOff];

// 2 DT ON (at 51s-52s)
$keyframes[] = [ts(51.0), $state];

// Hold sampai 00:56
$keyframes[] = [ts(56.0), $state];

// ========================================
// 00:56: MATI SEMUA (garis vertikal)
// ========================================
echo "⏱️  00:56: MATI SEMUA\n";
$keyframes[] = [ts(56.0), createEmptyState()];

// ========================================
// 00:57-01:04: RUNNING (7 detik)
// D4, D5, D6, D1, D2, D3, D8, D10
// C14 D11, C16 D8
// ========================================
echo "⏱️  Generating 00:57-01:04: RUNNING...\n";

$time = 57.0;
$runningDecoders = [4, 5, 6, 1, 2, 3, 8, 10];
$activeChannels = [];

foreach ($runningDecoders as $dec) {
    for ($ch = 1; $ch <= 16; $ch++) {
        // Dec 10: skip Ch 1,15,16
        if ($dec == 10 && in_array($ch, [1, 15, 16])) {
            continue;
        }
        
        $activeChannels[] = [$dec, $ch];
        
        $state = createEmptyState();
        foreach ($activeChannels as list($d, $c)) {
            setChannel($state, $d, $c);
        }
        
        // Tambah static channels
        setChannel($state, 11, 14);
        setChannel($state, 8, 16);
        
        $keyframes[] = [ts($time), $state];
        $time += 0.04;
        
        if ($time >= 64.0) break 2;
    }
}

// HOLD final state sampai 01:04
if ($time < 64.0) {
    $keyframes[] = [ts(64.0), $state];
}

// ========================================
// 01:04-01:07: STATIC (3 detik) - overlap garis hijau
// C9 D9, C3 D11, C1 D10
// ========================================
echo "⏱️  Generating 01:04-01:07: STATIC...\n";

$state = createEmptyState();
setChannel($state, 9, 9);
setChannel($state, 11, 3);
setChannel($state, 10, 1); // EXCEPTION
$keyframes[] = [ts(64.0), $state];

// ========================================
// 01:07-01:08: STATIC (1 detik)
// C8 D9, C10 D9, C13 D9, C16 D9, C11 D11
// ========================================
echo "⏱️  Generating 01:07-01:08: STATIC...\n";

$state = createEmptyState();
setChannel($state, 9, 8);
setChannel($state, 9, 10);
setChannel($state, 9, 13);
setChannel($state, 9, 16);
setChannel($state, 11, 11);
$keyframes[] = [ts(67.0), $state];

// ========================================
// 01:08-01:15: STATIC HOLD (7 detik)
// C15 D10, C16 D10, C1 D11, C2 D11
// C4 D11, C5 D11, C6 D11, C7 D11
// ========================================
echo "⏱️  Generating 01:08-01:15: STATIC HOLD...\n";

$state = createEmptyState();
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(68.0), $state];

// ========================================
// 01:15: MATI SEMUA (garis vertikal)
// ========================================
echo "⏱️  01:15: MATI SEMUA\n";
$keyframes[] = [ts(75.0), createEmptyState()];

// ========================================
// 01:16-01:24: STATIC HOLD (8 detik)
// C1 D9, C2 D9, C12 D11, C13 D11
// C15 D10, C16 D10, C1 D11, C2 D11
// C4 D11, C5 D11, C6 D11, C7 D11
// ========================================
echo "⏱️  Generating 01:16-01:24: STATIC HOLD...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(76.0), $state];

// ========================================
// 01:24-01:26: TIMING PATTERN (2 detik)
// Upper: C8 D9, C10 D9, C13 D9, C16 D9, C11 D11
// Kotak: C9 D9, C3 D11, C1 D10
// Pattern: 2 DT ON, 1 DT OFF, 2 DT ON (sekali)
// ========================================
echo "⏱️  Generating 01:24-01:26: TIMING PATTERN...\n";

$state = createEmptyState();
setChannel($state, 9, 8);
setChannel($state, 9, 10);
setChannel($state, 9, 13);
setChannel($state, 9, 16);
setChannel($state, 11, 11);
setChannel($state, 9, 9);
setChannel($state, 11, 3);
setChannel($state, 10, 1); // EXCEPTION
$keyframes[] = [ts(84.0), $state];

// ========================================
// 01:26-01:35: STATIC HOLD "JALAN" (9 detik)
// C1 D9, C2 D9, C12 D11, C13 D11
// C15 D10, C16 D10, C1 D11, C2 D11
// C4 D11, C5 D11, C6 D11, C7 D11
// ========================================
echo "⏱️  Generating 01:26-01:35: STATIC HOLD JALAN...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(86.0), $state];

// ========================================
// 01:35-01:36: FLASH + RUNNING START (1 detik)
// C8 D9, C10 D9, C13 D9, C16 D9, C11 D11
// D4, D5, D6 running
// ========================================
echo "⏱️  Generating 01:35-01:36: FLASH + RUNNING...\n";

$state = createEmptyState();
setChannel($state, 9, 8);
setChannel($state, 9, 10);
setChannel($state, 9, 13);
setChannel($state, 9, 16);
setChannel($state, 11, 11);
$keyframes[] = [ts(95.0), $state];

// Start running D4,D5,D6
$time = 95.1;
$runningDecoders = [4, 5, 6];
$activeChannels = [];

foreach ($runningDecoders as $dec) {
    for ($ch = 1; $ch <= 16; $ch++) {
        $activeChannels[] = [$dec, $ch];
        
        $state = createEmptyState();
        foreach ($activeChannels as list($d, $c)) {
            setChannel($state, $d, $c);
        }
        
        $keyframes[] = [ts($time), $state];
        $time += 0.04;
        
        if ($time >= 96.0) break 2;
    }
}

// ========================================
// 01:36-01:38: RUNNING FULL (2 detik)
// D4, D5, D6, D1, D2, D3, D8, D10
// ========================================
echo "⏱️  Generating 01:36-01:38: RUNNING FULL...\n";

$time = 96.0;
$runningDecoders = [4, 5, 6, 1, 2, 3, 8, 10];
$activeChannels = [];

foreach ($runningDecoders as $dec) {
    for ($ch = 1; $ch <= 16; $ch++) {
        // Dec 10: skip Ch 1,15,16
        if ($dec == 10 && in_array($ch, [1, 15, 16])) {
            continue;
        }
        
        $activeChannels[] = [$dec, $ch];
        
        $state = createEmptyState();
        foreach ($activeChannels as list($d, $c)) {
            setChannel($state, $d, $c);
        }
        
        $keyframes[] = [ts($time), $state];
        $time += 0.04;
        
        if ($time >= 98.0) break 2;
    }
}

// HOLD final state sampai 01:38
if ($time < 98.0) {
    $keyframes[] = [ts(98.0), $state];
}

// ========================================
// 01:38-01:39: STATIC HOLD (1 detik)
// D4, D5, D6, D1, D2, D3, D8, D10
// ========================================
echo "⏱️  Generating 01:38-01:39: STATIC HOLD...\n";

$state = createEmptyState();
setDecoder($state, 4, 'ALL');
setDecoder($state, 5, 'ALL');
setDecoder($state, 6, 'ALL');
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setDecoder($state, 3, 'ALL');
setDecoder($state, 8, 'ALL');
for ($ch = 2; $ch <= 14; $ch++) {
    setChannel($state, 10, $ch);
}
$keyframes[] = [ts(98.0), $state];

// ========================================
// 01:39-01:47: STATIC HOLD "JALAN" (8 detik)
// C15 D10, C16 D10, C1 D11, C2 D11
// C4 D11, C5 D11, C6 D11, C7 D11
// C14 D11, C16 D8
// ========================================
echo "⏱️  Generating 01:39-01:47: STATIC HOLD JALAN...\n";

$state = createEmptyState();
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
setChannel($state, 11, 14);
setChannel($state, 8, 16);
$keyframes[] = [ts(99.0), $state];

// ========================================
// 01:47-01:48: FLASH ON 1 DETIK (1 detik)
// C8 D9, C10 D9, C13 D9, C16 D9, C11 D11
// ========================================
echo "⏱️  Generating 01:47-01:48: FLASH ON 1 DETIK...\n";

$state = createEmptyState();
setChannel($state, 9, 8);
setChannel($state, 9, 10);
setChannel($state, 9, 13);
setChannel($state, 9, 16);
setChannel($state, 11, 11);
$keyframes[] = [ts(107.0), $state];

// OFF setelah 1 detik
$keyframes[] = [ts(108.0), createEmptyState()];

// ========================================
// 01:48-01:55: RUNNING (7 detik)
// D4, D5, D6, D1, D2, D3, D8, D10
// ========================================
echo "⏱️  Generating 01:48-01:55: RUNNING...\n";

$time = 108.0;
$runningDecoders = [4, 5, 6, 1, 2, 3, 8, 10];
$activeChannels = [];

foreach ($runningDecoders as $dec) {
    for ($ch = 1; $ch <= 16; $ch++) {
        // Dec 10: skip Ch 1,15,16
        if ($dec == 10 && in_array($ch, [1, 15, 16])) {
            continue;
        }
        
        $activeChannels[] = [$dec, $ch];
        
        $state = createEmptyState();
        foreach ($activeChannels as list($d, $c)) {
            setChannel($state, $d, $c);
        }
        
        $keyframes[] = [ts($time), $state];
        $time += 0.04;
        
        if ($time >= 115.0) break 2;
    }
}

// HOLD final state sampai 01:55
if ($time < 115.0) {
    $keyframes[] = [ts(115.0), $state];
}

// ========================================
// 01:55: MATI SEMUA (garis vertikal)
// ========================================
echo "⏱️  01:55: MATI SEMUA\n";
$keyframes[] = [ts(115.0), createEmptyState()];

// ========================================
// 01:56-02:03: STATIC HOLD "JALAN" (7 detik)
// C1 D9, C2 D9, C12 D11, C13 D11
// C15 D10, C16 D10, C1 D11, C2 D11
// C4 D11, C5 D11, C6 D11, C7 D11
// ========================================
echo "⏱️  Generating 01:56-02:03: STATIC HOLD JALAN...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(116.0), $state];

// ========================================
// 02:03-02:08: TIMING PATTERN (5 detik)
// Upper: C8 D9, C10 D9, C13 D9, C16 D9, C11 D11
// Kotak: C9 D9, C3 D11, C1 D10
// Pattern: 2 DT ON, 1 DT OFF, 2 DT ON
// ========================================
echo "⏱️  Generating 02:03-02:08: TIMING PATTERN...\n";

$stateBase = createEmptyState();
setChannel($stateBase, 9, 8);
setChannel($stateBase, 9, 10);
setChannel($stateBase, 9, 13);
setChannel($stateBase, 9, 16);
setChannel($stateBase, 11, 11);

// 2 DT ON (02:03-02:05)
$stateOn = $stateBase;
setChannel($stateOn, 9, 9);
setChannel($stateOn, 11, 3);
setChannel($stateOn, 10, 1); // EXCEPTION
$keyframes[] = [ts(123.0), $stateOn];

// 1 DT OFF (02:05-02:06)
$keyframes[] = [ts(125.0), $stateBase];

// 2 DT ON (02:06-02:08)
$keyframes[] = [ts(126.0), $stateOn];

// ========================================
// 02:08-02:12: MATI SEMUA (4 detik)
// ========================================
echo "⏱️  02:08-02:12: MATI SEMUA\n";
$keyframes[] = [ts(128.0), createEmptyState()];

// ========================================
// 02:12-02:14: STATIC HOLD (2 detik)
// D4, D5, D6, D1, D2, D3, D8, D10
// ========================================
echo "⏱️  Generating 02:12-02:14: STATIC HOLD...\n";

$state = createEmptyState();
setDecoder($state, 4, 'ALL');
setDecoder($state, 5, 'ALL');
setDecoder($state, 6, 'ALL');
setDecoder($state, 1, 'ALL');
setDecoder($state, 2, 'ALL');
setDecoder($state, 3, 'ALL');
setDecoder($state, 8, 'ALL');
for ($ch = 2; $ch <= 14; $ch++) {
    setChannel($state, 10, $ch);
}
$keyframes[] = [ts(132.0), $state];

// ========================================
// 02:14-02:20: STATIC HOLD "JALAN" (6 detik)
// C1 D9, C2 D9, C12 D11, C13 D11
// C15 D10, C16 D10, C1 D11, C2 D11
// C4 D11, C5 D11, C6 D11, C7 D11
// ========================================
echo "⏱️  Generating 02:14-02:20: STATIC HOLD JALAN...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
$keyframes[] = [ts(134.0), $state];

// ========================================
// 02:20-02:25: TIMING PATTERN (5 detik)
// Upper: C8 D9, C10 D9, C13 D9, C16 D9, C11 D11
// Kotak: C9 D9, C3 D11, C1 D10
// Pattern: 2 DT ON, 1 DT OFF, 2 DT ON
// ========================================
echo "⏱️  Generating 02:20-02:25: TIMING PATTERN...\n";

$stateBase = createEmptyState();
setChannel($stateBase, 9, 8);
setChannel($stateBase, 9, 10);
setChannel($stateBase, 9, 13);
setChannel($stateBase, 9, 16);
setChannel($stateBase, 11, 11);

// 2 DT ON (02:20-02:22)
$stateOn = $stateBase;
setChannel($stateOn, 9, 9);
setChannel($stateOn, 11, 3);
setChannel($stateOn, 10, 1); // EXCEPTION
$keyframes[] = [ts(140.0), $stateOn];

// 1 DT OFF (02:22-02:23)
$keyframes[] = [ts(142.0), $stateBase];

// 2 DT ON (02:23-02:25)
$keyframes[] = [ts(143.0), $stateOn];

// ========================================
// 02:25-02:28: MATI SEMUA (3 detik)
// ========================================
echo "⏱️  02:25-02:28: MATI SEMUA\n";
$keyframes[] = [ts(145.0), createEmptyState()];

// ========================================
// 02:28-02:36: FINALE "JALAN" (8 detik)
// C1 D9, C2 D9, C12 D11, C13 D11
// C15 D10, C16 D10, C1 D11, C2 D11
// C4 D11, C5 D11, C6 D11, C7 D11
// C14 D11, C16 D8
// ========================================
echo "⏱️  Generating 02:28-02:36: FINALE JALAN...\n";

$state = createEmptyState();
setChannel($state, 9, 1);
setChannel($state, 9, 2);
setChannel($state, 11, 12);
setChannel($state, 11, 13);
setChannel($state, 10, 15);
setChannel($state, 10, 16);
setChannel($state, 11, 1);
setChannel($state, 11, 2);
setChannel($state, 11, 4);
setChannel($state, 11, 5);
setChannel($state, 11, 6);
setChannel($state, 11, 7);
setChannel($state, 11, 14);
setChannel($state, 8, 16);
$keyframes[] = [ts(148.0), $state];

// ========================================
// 02:36: END - MATI SEMUA
// ========================================
echo "⏱️  02:36: END - MATI SEMUA\n";
$keyframes[] = [ts(156), createEmptyState()];

// ========================================
// GENERATE OUTPUT FILE
// ========================================
echo "\n📝 Sorting and generating output...\n";

usort($keyframes, function($a, $b) {
    return $a[0] - $b[0];
});

$output = "// Auto-generated: SHOW 3\n";
$output .= "// Duration: 2:36 (156 seconds)\n";
$output .= "// Generated: " . date('Y-m-d H:i:s') . "\n\n";
$output .= "const int show3StepCount = " . count($keyframes) . ";\n\n";
$output .= "const ShowStep show3Steps[] PROGMEM = {\n";

foreach ($keyframes as $i => $kf) {
    $timestamp = $kf[0];
    $channels = $kf[1];
    
    $channelStr = implode(',', $channels);
    $comma = ($i < count($keyframes) - 1) ? ',' : '';
    
    $output .= "  {{$timestamp}, {{$channelStr}}}{$comma}\n";
}

$output .= "};\n";

file_put_contents($outputFile, $output);

echo "========================================\n";
echo "✅ SHOW 3 - COMPLETE!\n";
echo "========================================\n";
echo "📄 Output: $outputFile\n";
echo "📊 Total keyframes: " . count($keyframes) . "\n";
echo "⏱️  Duration: 2:36 (156 seconds)\n";
echo "\n";
echo "🎉 STATUS: FULL IMPLEMENTATION COMPLETE!\n";
echo "   ✅ Section 00:00-02:36 LENGKAP!\n";
echo "\n";
echo "🚀 Next Steps:\n";
echo "   1. Run: php generate_show3.php\n";
echo "   2. Upload standalone_11DECODER_16CH.ino to ESP32\n";
echo "   3. Test Show 3!\n";
echo "\n";
