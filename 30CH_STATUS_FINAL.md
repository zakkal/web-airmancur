# 30CH CHOREOGRAPHY - STATUS FINAL

## ✅ YANG SUDAH DIKERJAKAN

### 1. UTF-16 BOM Corruption - FIXED
- **Problem**: `show1_data_30ch.h` had UTF-16 LE BOM (`FF FE`) causing compile errors
- **Solution**: Regenerated file using PHP with clean UTF-8 encoding
- **Status**: ✅ File compiled successfully
- **Verification**: Hex check shows `2F 2F 20 50` (clean UTF-8)

### 2. Firmware Structure - UPDATED
- **File**: `standalone_11DECODER_30CH/standalone_11DECODER_30CH.ino`
- **Changes**:
  - Added `ShowStep` struct (30 channels)
  - Added `#include "show1_data_30ch.h"`
  - Updated `updateChoreography()` to use `memcpy_P()`
  - DMX broadcast to 11 decoders
  - Same DMX reliability pattern as `standalone_final_v2`
- **Status**: ✅ Compiled & uploaded successfully

### 3. Data File Generated
- **File**: `show1_data_30ch.h`
- **Size**: 34,866 bytes
- **Steps**: 248 total
- **Duration**: 191 seconds
- **Pattern**:
  - 0-6s: Build Up (Ch 1→30, 200ms)
  - 6-14s: Hold All ON
  - 14-20s: Build Down (Ch 30→1, 200ms)
  - 20-28s: Hold All OFF
  - 28-191s: Random Sparkle (70 channels)

---

## ❌ MASALAH YANG DITEMUKAN SETELAH UPLOAD

### User Report: "ga stabil dcoreo nya kocak dia data nya ada yang bocro"

**Artinya**:
- Choreography tidak stabil
- Pattern tidak smooth/jelas
- Ada data yang "bocor" (mungkin channel nyala random/tidak sesuai)

### Kemungkinan Root Cause

#### 1. **Timing Issue (Paling Mungkin)**
```cpp
// Current code di updateChoreography():
while (currentStepIndex < show1StepCount) {
    ShowStep step;
    memcpy_P(&step, &show1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
        // Broadcast ke 11 decoders
        for (int decoder = 0; decoder < 11; decoder++) {
            int dmxStartAddr = (decoder * 30) + 1;
            for (int ch = 0; ch < 30; ch++) {
                dmxData[dmxStartAddr + ch] = step.channels[ch];
            }
        }
        
        delay(50);  // ⚠️ BLOCKING DELAY inside while loop!
        currentStepIndex++;
    }
}
```

**Problem**: `delay(50)` INSIDE while loop bisa bikin timing drift karena:
- Kalau ada multiple steps dengan timestamp yang sama/close
- While loop akan process semua steps di 1 `updateChoreography()` call
- Tiap step ada `delay(50)` → delays stack up
- Result: timing drift, steps tidak smooth

#### 2. **DMX Broadcast Pattern**
Current code broadcast SAME 30-channel pattern ke SEMUA 11 decoders:
```cpp
for (int decoder = 0; decoder < 11; decoder++) {
    int dmxStartAddr = (decoder * 30) + 1;
    for (int ch = 0; ch < 30; ch++) {
        dmxData[dmxStartAddr + ch] = step.channels[ch];
    }
}
```

Kalau decoder addresses tidak match atau ada decoder yang lambat respond, bisa cause "data bocor".

#### 3. **Random Sparkle Phase**
Data generator PHP:
```php
// Phase 5: Random sparkle
$channelStates = array_fill(0, $numChannels, 0);
$activeIndices = array_rand(array_fill(0, $numChannels, 1), min($randomActiveChannels, $numChannels));

foreach ($activeIndices as $idx) {
    $channelStates[$idx] = 255;
}
```

Kalau `array_rand()` return format tidak consistent, bisa generate corrupt data.

#### 4. **Memory/PROGMEM Issue**
248 steps × sizeof(ShowStep) = 248 × (4 + 30) = 8,432 bytes in PROGMEM

Kalau `memcpy_P()` tidak working correctly atau PROGMEM alignment issue, bisa corrupt data.

---

## 🔍 DIAGNOSTIC STEPS YANG PERLU DILAKUKAN

### 1. Check Serial Monitor Output
```
Cari di Serial Monitor:
- "Total Steps: 248" ← harus ada
- "📍 Step X/248 (Y.Ys)" ← track progress
- Timing drift? (elapsed time vs expected)
```

### 2. Inspect Generated Data
```bash
# Check first few steps in show1_data_30ch.h
head -50 "projectwater mqtt/standalone_11DECODER_30CH/show1_data_30ch.h"
```

Look for:
- Timestamp progression (0, 200, 400, 600...)
- Channel values (should be 0 or 255 mostly)
- Any weird characters or corrupt data

### 3. Test Simpler Pattern
Create test with ONLY build up (no hold, no sparkle):
- 30 steps total
- Just Ch 1→30 turning ON
- See if even this simple pattern works

---

## 🛠️ POSSIBLE FIXES

### Fix 1: Move delay() OUTSIDE while loop
```cpp
void updateChoreography() {
  if (!isPlaying) return;
  
  unsigned long elapsed = millis() - showStartTime;
  bool stepProcessed = false;
  
  // Process ONE step per call (not all)
  if (currentStepIndex < show1StepCount) {
    ShowStep step;
    memcpy_P(&step, &show1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // Broadcast to all 11 decoders
      for (int decoder = 0; decoder < 11; decoder++) {
        int dmxStartAddr = (decoder * 30) + 1;
        for (int ch = 0; ch < 30; ch++) {
          dmxData[dmxStartAddr + ch] = step.channels[ch];
        }
      }
      
      currentStepIndex++;
      stepProcessed = true;
      
      // Log progress
      if (currentStepIndex % 50 == 0) {
        Serial.printf("📍 Step %d/%d (%.1fs)\n", 
                      currentStepIndex, show1StepCount, elapsed / 1000.0);
      }
    }
  }
  
  // Single delay AFTER processing
  if (stepProcessed) {
    delay(50);
  }
  
  // Check duration complete
  if (elapsed / 1000 >= show1Duration) {
    Serial.printf("\n🎉 Show 1 complete! (%.1fs)\n", elapsed / 1000.0);
    stopShow();
  }
}
```

### Fix 2: Verify Data File
Inspect `show1_data_30ch.h` manually:
- Check timestamps are sequential
- Check no corrupt bytes
- Regenerate if needed

### Fix 3: Add More Debug Logging
```cpp
// In updateChoreography, log EVERY step:
Serial.printf("Step %d: t=%lu, ch[0]=%d, ch[29]=%d\n",
              currentStepIndex, step.timestamp, 
              step.channels[0], step.channels[29]);
```

### Fix 4: Test with 24CH Version First
Upload `standalone_11DECODER_24CH` and verify IT works:
- If 24CH works → problem is in 30CH data/logic
- If 24CH also "kocak" → problem is in DMX/decoder setup

---

## 📋 RECOMMENDED NEXT ACTIONS

**PRIORITY 1**: Test 24CH version
```bash
# Upload standalone_11DECODER_24CH.ino
# Test pattern
# Report hasil
```

**PRIORITY 2**: Add debug logging to 30CH
```cpp
// Add detailed Serial.printf in updateChoreography()
// Upload & monitor Serial output
```

**PRIORITY 3**: Simplify 30CH pattern
```php
// Generate ultra-simple test:
// - 30 steps
// - Just build up Ch 1→30
// - No hold, no down, no random
// Test if THIS works
```

---

## 📊 COMPARISON: WHAT WORKS vs WHAT DOESN'T

| Aspect | standalone_final_v2 (WORKS) | standalone_11DECODER_30CH (KOCAK) |
|--------|----------------------------|-----------------------------------|
| **Data Source** | Hardcoded in firmware | PROGMEM array from .h file |
| **Pattern** | Intro + Random only | Build up + Hold + Down + Random |
| **updateChoreography()** | while loop with delay(50) | while loop with delay(50) ⚠️ |
| **Channels** | Varies by show | Fixed 30ch × 11 decoders |
| **Result** | STABLE ✅ | KOCAK ❌ |

**Key Difference**: `standalone_final_v2` probably processes 1 step per call, while 30CH processes MULTIPLE steps in 1 call (all with timestamp ≤ elapsed).

---

## 🎯 CONCLUSION

**Root Cause (Hypothesis)**: Timing drift from stacked `delay(50)` calls inside while loop

**Evidence Needed**:
1. Serial Monitor logs showing timing
2. Visual observation of pattern behavior
3. Comparison with 24CH version

**Next Step**: User needs to test 24CH version OR provide Serial Monitor output

---

**STATUS**: ⏸️ WAITING FOR USER FEEDBACK
**LAST UPDATED**: 2026-12-17 (After upload test)
