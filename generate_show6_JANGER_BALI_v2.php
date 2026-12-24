<?php
/**
 * ========================================
 * SHOW 6 CHOREOGRAPHY GENERATOR - JANGER BALI
 * ========================================
 * Duration: 3:12 (192 seconds / 183 seconds for choreo)
 * Song: JANGER BALI
 * 
 * DECODERS:
 * - Dec 1, 2, 3: 16 channels
 * - Dec 4, 5, 6: 16 channels  
 * - Dec 8: 16 channels
 * - Dec 9: Special (C1, C2, C8, C9, C10, C13, C16)
 * - Dec 10: Special (C15, C16)
 * 
 * RUNNING ORDER: D4→D5→D6, then D1(+D8), then D2, then D3
 * TRAIL EFFECT: Previous channels STAY ON during running
 */

// Output file
$outputFile = 'standalone_11DECODER_16CH/show6_data.h';

// Initialize choreography array
$steps = [];
$stepInterval = 100; // milliseconds

// Helper functions
function createEmptyState() {
    $state = [];
    for ($dec = 1; $dec <= 11; $dec++) {
        $state[$dec] = array_fill(0, 16, 0);
    }
    return $state;
}

function addStep(&$steps, $timestamp, $state, $desc = '') {
    // Convert state to 176-byte flat array
    $channels = [];
    for ($dec = 1; $dec <= 11; $dec++) {
        foreach ($state[$dec] as $val) {
            $channels[] = $val;
        }
    }
    
    $steps[] = [
        'time' => $timestamp,
        'channels' => $channels,
        'desc' => $desc
    ];
}

function cloneState($state) {
    $newState = [];
    foreach ($state as $dec => $channels) {
        $newState[$dec] = $channels;
    }
    return $newState;
}

echo "🎵 Generating SHOW 6: JANGER BALI\n";
echo str_repeat("=", 70) . "\n\n";

// ============================================================
// SECTION 1: 00:00 -> 00:07 (7 seconds)
// D10 C15+16, at 04s add D9 C1+2
// ============================================================
echo "⏱️  Section 1: 00:00 -> 00:07 (D10 C15+16 + D9 C1+2 at 04s)\n";
for ($ms = 0; $ms < 7000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // D10 C15+16 (index 14, 15)
    $state[10][14] = 255;
    $state[10][15] = 255;
    
    // Add D9 C1+2 from 4 seconds
    if ($ms >= 4000) {
        $state[9][0] = 255;  // C1
        $state[9][1] = 255;  // C2
    }
    
    addStep($steps, $ms, $state, "Sec1: D10 C15+16" . ($ms >= 4000 ? " + D9 C1+2" : ""));
}

// ============================================================
// SECTION 2: 00:08 -> 00:19 (11 seconds)
// D8 C16 + D10 C15+16, at 13s add running slow
// ============================================================
echo "⏱️  Section 2: 00:08 -> 00:19 (Static + Running slow at 13s)\n";

// Base state for this section
$baseState = createEmptyState();
$baseState[8][15] = 255;   // D8 C16
$baseState[10][14] = 255;  // D10 C15
$baseState[10][15] = 255;  // D10 C16

// Running slow state tracker (trail effect)
$runningState = createEmptyState();

for ($ms = 8000; $ms < 19000; $ms += $stepInterval) {
    $state = cloneState($baseState);
    
    // Add running slow from 13 seconds
    if ($ms >= 13000) {
        $elapsed = $ms - 13000;
        $runSpeed = 200; // 200ms per channel (slow)
        
        // Calculate channel progress (with trail)
        $totalProgress = floor($elapsed / $runSpeed);
        
        // Running order: D4→D5→D6, then D1(+D8), then D2, then D3
        
        // Phase 1: D4 running (ch 0-15)
        if ($totalProgress < 16) {
            for ($ch = 0; $ch <= $totalProgress && $ch < 16; $ch++) {
                $runningState[4][$ch] = 255;
            }
        }
        // Phase 2: D5 running (ch 0-15)
        else if ($totalProgress < 32) {
            // Keep D4 on
            for ($ch = 0; $ch < 16; $ch++) $runningState[4][$ch] = 255;
            
            $d5Progress = $totalProgress - 16;
            for ($ch = 0; $ch <= $d5Progress && $ch < 16; $ch++) {
                $runningState[5][$ch] = 255;
            }
        }
        // Phase 3: D6 running (ch 0-15)
        else if ($totalProgress < 48) {
            // Keep D4+D5 on
            for ($ch = 0; $ch < 16; $ch++) {
                $runningState[4][$ch] = 255;
                $runningState[5][$ch] = 255;
            }
            
            $d6Progress = $totalProgress - 32;
            for ($ch = 0; $ch <= $d6Progress && $ch < 16; $ch++) {
                $runningState[6][$ch] = 255;
            }
        }
        // Phase 4: D1 + D8 running together (ch 0-15)
        else if ($totalProgress < 64) {
            // Keep D4+D5+D6 on
            for ($ch = 0; $ch < 16; $ch++) {
                $runningState[4][$ch] = 255;
                $runningState[5][$ch] = 255;
                $runningState[6][$ch] = 255;
            }
            
            $d1Progress = $totalProgress - 48;
            for ($ch = 0; $ch <= $d1Progress && $ch < 16; $ch++) {
                $runningState[1][$ch] = 255;
                $runningState[8][$ch] = 255;
            }
        }
        // Phase 5: D2 running (ch 0-15)
        else if ($totalProgress < 80) {
            // Keep all previous on
            for ($ch = 0; $ch < 16; $ch++) {
                $runningState[4][$ch] = 255;
                $runningState[5][$ch] = 255;
                $runningState[6][$ch] = 255;
                $runningState[1][$ch] = 255;
                $runningState[8][$ch] = 255;
            }
            
            $d2Progress = $totalProgress - 64;
            for ($ch = 0; $ch <= $d2Progress && $ch < 16; $ch++) {
                $runningState[2][$ch] = 255;
            }
        }
        // Phase 6: D3 running (ch 0-15)
        else {
            // Keep all previous on
            for ($ch = 0; $ch < 16; $ch++) {
                $runningState[4][$ch] = 255;
                $runningState[5][$ch] = 255;
                $runningState[6][$ch] = 255;
                $runningState[1][$ch] = 255;
                $runningState[8][$ch] = 255;
                $runningState[2][$ch] = 255;
            }
            
            $d3Progress = $totalProgress - 80;
            for ($ch = 0; $ch <= $d3Progress && $ch < 16; $ch++) {
                $runningState[3][$ch] = 255;
            }
        }
        
        // Merge running state into current state
        foreach ([1, 2, 3, 4, 5, 6, 8] as $dec) {
            for ($ch = 0; $ch < 16; $ch++) {
                if ($runningState[$dec][$ch] > 0) {
                    $state[$dec][$ch] = $runningState[$dec][$ch];
                }
            }
        }
    }
    
    addStep($steps, $ms, $state, "Sec2: Static" . ($ms >= 13000 ? " + running slow" : ""));
}

// ============================================================
// SECTION 3: 00:20 -> 00:22 (2 seconds)
// Running SUPER FAST (flash speed)
// ============================================================
echo "⏱️  Section 3: 00:20 -> 00:22 (Running SUPER FAST)\n";

$flashState = cloneState($runningState); // Start with accumulated state

for ($ms = 20000; $ms < 22000; $ms += $stepInterval) {
    $elapsed = $ms - 20000;
    $runSpeed = 50; // 50ms per channel (SUPER FAST)
    $totalProgress = floor($elapsed / $runSpeed);
    
    // Same running order but faster, loop if needed
    $phase = $totalProgress % 96; // Total 96 steps for all decoders
    
    if ($phase < 16) {
        $flashState[4][$phase] = 255;
    } else if ($phase < 32) {
        $flashState[5][$phase - 16] = 255;
    } else if ($phase < 48) {
        $flashState[6][$phase - 32] = 255;
    } else if ($phase < 64) {
        $p = $phase - 48;
        $flashState[1][$p] = 255;
        $flashState[8][$p] = 255;
    } else if ($phase < 80) {
        $flashState[2][$phase - 64] = 255;
    } else {
        $flashState[3][$phase - 80] = 255;
    }
    
    addStep($steps, $ms, $flashState, "Sec3: Running flash");
}

// ============================================================
// SECTION 4: 00:23 -> 00:31 (8 seconds)
// Nembak continuous, at 26s add D9 C8+9 loncat
// ============================================================
echo "⏱️  Section 4: 00:23 -> 00:31 (Nembak/Jump continuous)\n";

for ($ms = 23000; $ms < 31000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Nembak continuous for D1,2,3,4,5,6,8
    $decoders = [1, 2, 3, 4, 5, 6, 8];
    foreach ($decoders as $dec) {
        for ($ch = 0; $ch < 16; $ch++) {
            // Random ON/OFF (50% chance)
            $state[$dec][$ch] = (rand(0, 1) == 1) ? 255 : 0;
        }
    }
    
    // Add D9 C8+9 loncat from 26s (1 detik ON, 1 detik OFF)
    if ($ms >= 26000) {
        $second = floor($ms / 1000);
        $isOn = ($second % 2 == 0);
        $state[9][7] = $isOn ? 255 : 0;  // C8
        $state[9][8] = $isOn ? 255 : 0;  // C9
    }
    
    addStep($steps, $ms, $state, "Sec4: Nembak" . ($ms >= 26000 ? " + D9 loncat" : ""));
}

// ============================================================
// SECTION 5: 00:32 -> 01:15 (43 seconds)
// Running tirai + multiple susul
// ============================================================
echo "⏱️  Section 5: 00:32 -> 01:15 (Running tirai complex)\n";

// Running tirai cycle tracker
$tiraiCycle = 0;
$tiraiPhase = 0; // 0=all on, 1=running off d4+d6, 2=d5 off
$tiraiChannelProgress = 0;

// Susul states
$susul37Active = false;
$susul41Active = false;
$susul45Active = false;
$susul56Active = false;

for ($ms = 32000; $ms < 75000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Base: Running tirai D4+5+6 (2 cycles)
    $elapsed = $ms - 32000;
    
    // Tirai cycle duration: ~8 seconds per cycle
    $cycleTime = $elapsed % 8000;
    
    if ($cycleTime < 2000) {
        // Phase 1: All ON
        for ($ch = 0; $ch < 16; $ch++) {
            $state[4][$ch] = 255;
            $state[5][$ch] = 255;
            $state[6][$ch] = 255;
        }
    } else if ($cycleTime < 6000) {
        // Phase 2: D4+D6 running off
        $offProgress = floor(($cycleTime - 2000) / 250); // 250ms per channel
        
        for ($ch = 0; $ch < 16; $ch++) {
            if ($ch <= $offProgress) {
                $state[4][$ch] = 0;
                $state[6][$ch] = 0;
            } else {
                $state[4][$ch] = 255;
                $state[6][$ch] = 255;
            }
            $state[5][$ch] = 255; // D5 still on
        }
    } else {
        // Phase 3: All OFF
        // (wait for next cycle)
    }
    
    // @00:37 Susul: D10 C15+16 running tirai
    if ($ms >= 37000 && $ms < 41000) {
        // Simple ON for D10
        $state[10][14] = 255;
        $state[10][15] = 255;
    }
    
    // @00:41 Susul: D9 C1+2 + C9+8
    if ($ms >= 41000) {
        $state[9][0] = 255;  // C1
        $state[9][1] = 255;  // C2
        $state[9][7] = 255;  // C8
        $state[9][8] = 255;  // C9
    }
    
    // @00:45 Susul: D4,5,6,1,2,3,8 running (don't stop)
    if ($ms >= 45000) {
        $runElapsed = $ms - 45000;
        $runSpeed = 150; // Medium speed
        $runProgress = floor($runElapsed / $runSpeed);
        
        // Simple running overlay
        $phase = $runProgress % 96;
        if ($phase < 16) {
            $state[4][$phase] = 255;
        } else if ($phase < 32) {
            $state[5][$phase - 16] = 255;
        } else if ($phase < 48) {
            $state[6][$phase - 32] = 255;
        } else if ($phase < 64) {
            $p = $phase - 48;
            $state[1][$p] = 255;
            $state[8][$p] = 255;
        } else if ($phase < 80) {
            $state[2][$phase - 64] = 255;
        } else {
            $state[3][$phase - 80] = 255;
        }
    }
    
    // @00:56 Susul: D10 C15+16 lompat
    if ($ms >= 56000) {
        $second = floor($ms / 1000);
        $isOn = ($second % 2 == 0);
        $state[10][14] = $isOn ? 255 : 0;
        $state[10][15] = $isOn ? 255 : 0;
    }
    
    addStep($steps, $ms, $state, "Sec5: Tirai complex");
}

// ============================================================
// SECTION 6: 01:16 -> 01:33 (17 seconds)
// D10 C15+16, at 1:20 add D9 channels
// ============================================================
echo "⏱️  Section 6: 01:16 -> 01:33 (D10 static + D9 at 1:20)\n";

for ($ms = 76000; $ms < 93000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    $state[10][14] = 255;  // C15
    $state[10][15] = 255;  // C16
    
    if ($ms >= 80000) { // 1:20
        $state[9][0] = 255;  // C1
        $state[9][1] = 255;  // C2
        $state[9][7] = 255;  // C8
        $state[9][8] = 255;  // C9
    }
    
    addStep($steps, $ms, $state, "Sec6: D10 + D9");
}

// ============================================================
// SECTION 7: 01:34 -> 01:37 (3 seconds)
// D10 C15+16 + D8 C16
// ============================================================
echo "⏱️  Section 7: 01:34 -> 01:37 (D10 + D8)\n";

for ($ms = 94000; $ms < 97000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    $state[10][14] = 255;  // D10 C15
    $state[10][15] = 255;  // D10 C16
    $state[8][15] = 255;   // D8 C16
    
    addStep($steps, $ms, $state, "Sec7: D10+D8");
}

// ============================================================
// SECTION 8: 01:38 -> 01:49 (11 seconds)
// D9 C1+2+9+8, at 1:40 add C10+13+16, at 1:43 add D10+D8
// ============================================================
echo "⏱️  Section 8: 01:38 -> 01:49 (D9 multi susul)\n";

for ($ms = 98000; $ms < 109000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Base: D9 C1+2+9+8
    $state[9][0] = 255;  // C1
    $state[9][1] = 255;  // C2
    $state[9][7] = 255;  // C8
    $state[9][8] = 255;  // C9
    
    // @1:40 add C10+13+16
    if ($ms >= 100000) {
        $state[9][9] = 255;   // C10
        $state[9][12] = 255;  // C13
        $state[9][15] = 255;  // C16
    }
    
    // @1:43 add D10+D8
    if ($ms >= 103000) {
        $state[10][14] = 255;  // D10 C15
        $state[10][15] = 255;  // D10 C16
        $state[8][15] = 255;   // D8 C16
    }
    
    addStep($steps, $ms, $state, "Sec8: D9 multi");
}

// ============================================================
// SECTION 9: 01:49 -> 01:53 (4 seconds)
// D9 C10+13+16+9+8
// ============================================================
echo "⏱️  Section 9: 01:49 -> 01:53 (D9 specific channels)\n";

for ($ms = 109000; $ms < 113000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    $state[9][9] = 255;   // C10
    $state[9][12] = 255;  // C13
    $state[9][15] = 255;  // C16
    $state[9][7] = 255;   // C8
    $state[9][8] = 255;   // C9
    
    addStep($steps, $ms, $state, "Sec9: D9");
}

// ============================================================
// SECTION 10: 01:54 -> 02:07 (13 seconds)
// D1-6,8 lompat acak, at 2:04 add D10 C15+16
// ============================================================
echo "⏱️  Section 10: 01:54 -> 02:07 (Lompat acak + D10)\n";

for ($ms = 114000; $ms < 127000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Lompat acak for D1,2,3,4,5,6,8
    foreach ([1, 2, 3, 4, 5, 6, 8] as $dec) {
        for ($ch = 0; $ch < 16; $ch++) {
            $state[$dec][$ch] = (rand(0, 2) == 0) ? 255 : 0;
        }
    }
    
    // @2:04 add D10
    if ($ms >= 124000) {
        $state[10][14] = 255;
        $state[10][15] = 255;
    }
    
    addStep($steps, $ms, $state, "Sec10: Lompat" . ($ms >= 124000 ? " + D10" : ""));
}

// ============================================================
// SECTION 11: 02:07 -> 02:09 (2 seconds)
// D9 C1+2+9+8 + D8 C16
// ============================================================
echo "⏱️  Section 11: 02:07 -> 02:09 (D9 + D8)\n";

for ($ms = 127000; $ms < 129000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    $state[9][0] = 255;   // C1
    $state[9][1] = 255;   // C2
    $state[9][7] = 255;   // C8
    $state[9][8] = 255;   // C9
    $state[8][15] = 255;  // D8 C16
    
    addStep($steps, $ms, $state, "Sec11: D9+D8");
}

// ============================================================
// SECTION 12: 02:09 -> 02:11 (2 seconds)
// D1-6,8 running cepat
// ============================================================
echo "⏱️  Section 12: 02:09 -> 02:11 (Running cepat)\n";

for ($ms = 129000; $ms < 131000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    $elapsed = $ms - 129000;
    $runSpeed = 100;
    $phase = floor($elapsed / $runSpeed) % 96;
    
    if ($phase < 16) {
        $state[4][$phase] = 255;
    } else if ($phase < 32) {
        $state[5][$phase - 16] = 255;
    } else if ($phase < 48) {
        $state[6][$phase - 32] = 255;
    } else if ($phase < 64) {
        $p = $phase - 48;
        $state[1][$p] = 255;
        $state[8][$p] = 255;
    } else if ($phase < 80) {
        $state[2][$phase - 64] = 255;
    } else {
        $state[3][$phase - 80] = 255;
    }
    
    addStep($steps, $ms, $state, "Sec12: Running fast");
}

// ============================================================
// SECTION 13: 02:11 -> 02:15 (4 seconds)
// D1-6,8 lompat acak, at 2:13 add D10+D9 channels
// ============================================================
echo "⏱️  Section 13: 02:11 -> 02:15 (Lompat + susul)\n";

for ($ms = 131000; $ms < 135000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Lompat acak
    foreach ([1, 2, 3, 4, 5, 6, 8] as $dec) {
        for ($ch = 0; $ch < 16; $ch++) {
            $state[$dec][$ch] = (rand(0, 1) == 1) ? 255 : 0;
        }
    }
    
    // @2:13 susul
    if ($ms >= 133000) {
        $state[10][14] = 255;  // D10 C15
        $state[10][15] = 255;  // D10 C16
        $state[9][7] = 255;    // D9 C8
        $state[9][8] = 255;    // D9 C9
        $state[9][9] = 255;    // D9 C10
        $state[9][12] = 255;   // D9 C13
        $state[9][15] = 255;   // D9 C16
    }
    
    addStep($steps, $ms, $state, "Sec13: Lompat" . ($ms >= 133000 ? " + susul" : ""));
}

// ============================================================
// SECTION 14: 02:15 -> 02:20 (5 seconds)
// D1-6,8 lompat acak + D8 C16 jalan biasa
// ============================================================
echo "⏱️  Section 14: 02:15 -> 02:20 (Lompat + D8 static)\n";

for ($ms = 135000; $ms < 140000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Lompat acak for D1-6,8
    foreach ([1, 2, 3, 4, 5, 6, 8] as $dec) {
        for ($ch = 0; $ch < 16; $ch++) {
            $state[$dec][$ch] = (rand(0, 1) == 1) ? 255 : 0;
        }
    }
    
    // D8 C16 static ON
    $state[8][15] = 255;
    
    addStep($steps, $ms, $state, "Sec14: Lompat + D8 static");
}

// ============================================================
// SECTION 15: 02:20 -> 02:24 (4 seconds)
// D10 C15+16 + D9 C1+2 static + D1-6,8 running cepat
// ============================================================
echo "⏱️  Section 15: 02:20 -> 02:24 (Static + running)\n";

for ($ms = 140000; $ms < 144000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Static
    $state[10][14] = 255;
    $state[10][15] = 255;
    $state[9][0] = 255;
    $state[9][1] = 255;
    
    // Running cepat
    $elapsed = $ms - 140000;
    $runSpeed = 100;
    $phase = floor($elapsed / $runSpeed) % 96;
    
    if ($phase < 16) {
        $state[4][$phase] = 255;
    } else if ($phase < 32) {
        $state[5][$phase - 16] = 255;
    } else if ($phase < 48) {
        $state[6][$phase - 32] = 255;
    } else if ($phase < 64) {
        $p = $phase - 48;
        $state[1][$p] = 255;
        $state[8][$p] = 255;
    } else if ($phase < 80) {
        $state[2][$phase - 64] = 255;
    } else {
        $state[3][$phase - 80] = 255;
    }
    
    addStep($steps, $ms, $state, "Sec15: Static + running");
}

// ============================================================
// SECTION 16: 02:24 -> 02:30 (6 seconds)
// D1-6,8 running cepat looping, at 2:26 add D9+D10
// ============================================================
echo "⏱️  Section 16: 02:24 -> 02:30 (Running loop + susul)\n";

for ($ms = 144000; $ms < 150000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Running cepat looping
    $elapsed = $ms - 144000;
    $runSpeed = 100;
    $phase = floor($elapsed / $runSpeed) % 96;
    
    if ($phase < 16) {
        $state[4][$phase] = 255;
    } else if ($phase < 32) {
        $state[5][$phase - 16] = 255;
    } else if ($phase < 48) {
        $state[6][$phase - 32] = 255;
    } else if ($phase < 64) {
        $p = $phase - 48;
        $state[1][$p] = 255;
        $state[8][$p] = 255;
    } else if ($phase < 80) {
        $state[2][$phase - 64] = 255;
    } else {
        $state[3][$phase - 80] = 255;
    }
    
    // @2:26 susul
    if ($ms >= 146000) {
        $state[9][0] = 255;    // C1
        $state[9][1] = 255;    // C2
        $state[9][7] = 255;    // C8
        $state[9][8] = 255;    // C9
        $state[10][14] = 255;  // C15
        $state[10][15] = 255;  // C16
    }
    
    addStep($steps, $ms, $state, "Sec16: Running" . ($ms >= 146000 ? " + susul" : ""));
}

// ============================================================
// SECTION 17: 02:30 -> 02:57 (27 seconds)
// D1-6,8 running cepat loop, at 2:32 add D9, at 2:36 add D10+D8
// ============================================================
echo "⏱️  Section 17: 02:30 -> 02:57 (Running long + multi susul)\n";

for ($ms = 150000; $ms < 177000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Running cepat looping
    $elapsed = $ms - 150000;
    $runSpeed = 100;
    $phase = floor($elapsed / $runSpeed) % 96;
    
    if ($phase < 16) {
        $state[4][$phase] = 255;
    } else if ($phase < 32) {
        $state[5][$phase - 16] = 255;
    } else if ($phase < 48) {
        $state[6][$phase - 32] = 255;
    } else if ($phase < 64) {
        $p = $phase - 48;
        $state[1][$p] = 255;
        $state[8][$p] = 255;
    } else if ($phase < 80) {
        $state[2][$phase - 64] = 255;
    } else {
        $state[3][$phase - 80] = 255;
    }
    
    // @2:32 susul D9
    if ($ms >= 152000) {
        $state[9][9] = 255;   // C10
        $state[9][12] = 255;  // C13
        $state[9][15] = 255;  // C16
        $state[9][0] = 255;   // C1
        $state[9][1] = 255;   // C2
    }
    
    // @2:36 susul D10+D8
    if ($ms >= 156000) {
        $state[10][14] = 255;  // D10 C15
        $state[10][15] = 255;  // D10 C16
        $state[8][15] = 255;   // D8 C16
    }
    
    addStep($steps, $ms, $state, "Sec17: Running long");
}

// ============================================================
// SECTION 18: 02:57 -> 03:03 (6 seconds)
// D10 C15+16 + D9 channels, at 3:00 add D1-6,8 ALL ON (not running)
// ============================================================
echo "⏱️  Section 18: 02:57 -> 03:03 (Final: ALL ON at 3:00)\n";

for ($ms = 177000; $ms < 183000; $ms += $stepInterval) {
    $state = createEmptyState();
    
    // Base
    $state[10][14] = 255;  // D10 C15
    $state[10][15] = 255;  // D10 C16
    $state[9][9] = 255;    // D9 C10
    $state[9][12] = 255;   // D9 C13
    $state[9][15] = 255;   // D9 C16
    $state[9][7] = 255;    // D9 C8
    $state[9][8] = 255;    // D9 C9
    
    // @3:00 (180s) add D1-6,8 ALL ON (static, not running)
    if ($ms >= 180000) {
        foreach ([1, 2, 3, 4, 5, 6, 8] as $dec) {
            for ($ch = 0; $ch < 16; $ch++) {
                $state[$dec][$ch] = 255;
            }
        }
    }
    
    addStep($steps, $ms, $state, "Sec18: Final" . ($ms >= 180000 ? " ALL ON" : ""));
}

// ============================================================
// GENERATE HEADER FILE
// ============================================================

echo "\n✅ Total steps generated: " . count($steps) . "\n";
echo "📊 Duration: " . (end($steps)['time'] / 1000) . " seconds\n\n";

$output = "#ifndef SHOW6_DATA_H\n";
$output .= "#define SHOW6_DATA_H\n\n";
$output .= "// SHOW 6 CHOREOGRAPHY - JANGER BALI\n";
$output .= "// Auto-generated: " . date('Y-m-d H:i:s') . "\n";
$output .= "// Duration: 3:03 (183 seconds)\n";
$output .= "// Total Steps: " . count($steps) . "\n";
$output .= "// Format: 176 channels flat array (11 decoders × 16 channels)\n\n";

$output .= "#define SHOW6_STEPS " . count($steps) . "\n";
$output .= "#define show6Duration 183\n";
$output .= "#define show6StepCount " . count($steps) . "\n\n";

$output .= "const ShowStep show6Data[SHOW6_STEPS] PROGMEM = {\n";

foreach ($steps as $index => $step) {
    $channelStr = '{' . implode(',', $step['channels']) . '}';
    $output .= "  {" . $step['time'] . ", " . $channelStr . "}";
    
    if ($index < count($steps) - 1) {
        $output .= ",";
    }
    
    if (!empty($step['desc'])) {
        $output .= " // " . $step['desc'];
    }
    
    $output .= "\n";
}

$output .= "};\n\n";
$output .= "#endif // SHOW6_DATA_H\n";

// Write file
file_put_contents($outputFile, $output);

$fileSize = filesize($outputFile);
echo "📁 File written: $outputFile\n";
echo "📦 File size: " . number_format($fileSize) . " bytes (" . number_format($fileSize / 1024, 2) . " KB)\n";
echo "\n🎉 SHOW 6 choreography generation COMPLETE!\n";
echo "\n⚠️  NEXT STEP: Run this script to generate show6_data.h\n";
echo "Then compile ESP32 with 'Huge APP' partition scheme!\n";

?>
