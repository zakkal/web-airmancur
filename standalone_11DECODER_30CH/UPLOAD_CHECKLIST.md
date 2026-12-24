# 🚀 UPLOAD CHECKLIST - 30CH FIRMWARE

## ✅ PRE-UPLOAD VERIFICATION

### File Status
- [x] ✅ `standalone_11DECODER_30CH.ino` - Firmware ready
- [x] ✅ `show1_data_30ch.h` - Data file regenerated (UTF-8, no BOM)
- [x] ✅ Encoding verified - First bytes: `2F 2F 20 50` (clean)
- [x] ✅ File size: 34,866 bytes
- [x] ✅ Total steps: 248

### Expected Pattern
```
0s - 6s:     Build Up (Ch 1→330, 200ms interval, stay ON)
6s - 14s:    Hold All ON
14s - 20s:   Build Down (Ch 330→1, 200ms interval)
20s - 28s:   Hold All OFF
28s - 191s:  Random Sparkle (70 channels, 1.5s interval)
```

---

## 📋 ARDUINO IDE - STEP BY STEP

### 1. Open Project
```
File → Open → 
C:\projectwater\projectwater mqtt\standalone_11DECODER_30CH\standalone_11DECODER_30CH.ino
```

### 2. Verify Files Loaded
Check Arduino IDE tabs - should see:
- ✅ `standalone_11DECODER_30CH` (main tab)
- ✅ `show1_data_30ch.h` (second tab - AUTO LOADED)

**PENTING**: Kalau `show1_data_30ch.h` TIDAK muncul sebagai tab, Arduino IDE belum detect file. Restart Arduino IDE!

### 3. Board Settings
```
Tools → Board → esp32 → ESP32S3 Dev Module
```

**Key Settings**:
- **Port**: COM5
- **Upload Speed**: 921600
- **Flash Size**: 16MB (128Mb)
- **Partition Scheme**: Default 4MB with spiffs
- **PSRAM**: OPI PSRAM

### 4. Compile (Verify)
```
Sketch → Verify/Compile (Ctrl+R)
```

**Expected Output**:
```
Compiling sketch...
...
Sketch uses XXXXX bytes (XX%) of program storage space. Maximum is XXXXXXX bytes.
Global variables use XXXXX bytes (XX%) of dynamic memory, leaving XXXXX bytes for local variables. Maximum is XXXXXX bytes.
```

**NO ERRORS EXPECTED!** 

If you see errors, **STOP** and report back.

### 5. Upload to ESP32
```
Sketch → Upload (Ctrl+U)
```

**Expected Output**:
```
Connecting........._____....._____.
Writing at 0x00010000... (3%)
Writing at 0x00014000... (6%)
...
Writing at 0x001XXXXX... (100%)
Wrote XXXXXX bytes (XXXXXX compressed) at 0x00010000 in X.X seconds (effective XXXX kbit/s)...
Hash of data verified.

Leaving...
Hard resetting via RTS pin...
```

**If "Connecting..." hangs**:
- Press and hold **BOOT button** on ESP32
- Click Upload in Arduino IDE
- Keep holding BOOT until "Writing..." appears
- Release BOOT button

---

## 🧪 POST-UPLOAD TESTING

### Serial Monitor Check
```
Tools → Serial Monitor → 115200 baud
```

**Expected Boot Sequence**:
```
========================================
💧 RUNNING LIGHT CHOREOGRAPHY
========================================
📡 DMX init...
✅ DMX on DMX_NUM_1!
⏸️  DMX output: DISABLED (waiting for start)
✅ DMX task Core 0
🎵 DFPlayer...
✅ DFPlayer OK (or ⚠️ optional)
📶 WiFi...
✅ WiFi OK!
📍 IP: 192.168.43.51
✅ Web ready!
========================================
🚀 READY!
💧 Pattern: Intro 8s + Random Sparkle
🎵 3 Shows with auto-adjusted timing:
   Show 1: TANAH AIRKU (3:11)
   Show 2: BUNGONG JEUMPA (3:09)
   Show 3: RASA SAYANGE (2:45)
🎯 11 Decoders × 30ch = 330 channels
========================================
```

**If WiFi fails**: ESP32 will create AP mode
- AP SSID: "zakkal"
- AP Password: "zakkal0306"
- AP IP: 192.168.4.1

---

## 🎮 TEST CHOREOGRAPHY

### Test 1: Physical Button
1. **Press GPIO4 button** on ESP32
2. Serial Monitor should show:
```
========================================
🎬 SHOW 1 START - BUILD UP/DOWN PATTERN
========================================
Pattern:
  1. Build Up: Ch 1→330 (200ms, stay ON)
  2. Hold All ON (8 seconds)
  3. Build Down: Ch 330→1 (200ms)
  4. Hold All OFF (8 seconds)
  5. Random Sparkle (70ch, 1.5s interval)
Duration: 191 seconds
Total Steps: 248
✅ DMX enabled
🎵 Playing track 1
========================================
```

3. **Watch decoders**:
   - 0-6s: Build up wave (smooth, Ch 1→30)
   - 6-14s: All stay ON
   - 14-20s: Build down wave (Ch 30→1)
   - 20-28s: All OFF
   - 28-191s: Random sparkle

### Test 2: Web Interface
Open browser:
```
http://192.168.43.51
```

Should see:
- **Title**: "💧 RUNNING LIGHT - 3 SHOWS (30CH)"
- **Buttons**: 
  - ▶️ SHOW 1 - TANAH AIRKU (3:11)
  - ▶️ SHOW 2 - BUNGONG JEUMPA (3:09)
  - ▶️ SHOW 3 - RASA SAYANGE (2:45)
  - ⏹️ OFF

Click "SHOW 1" button → pattern should start

### Test 3: Stop Function
Press button again OR click "OFF" button

Serial Monitor should show:
```
========================================
⏹️ STOP - FULL OFF
========================================
🔇 Audio STOPPED
💡 All 330 channels OFF
📡 DMX output DISABLED
✅ Full stop complete - system clean
```

---

## 🎯 SUCCESS CRITERIA

✅ **Compile Success**
- [ ] No errors during compilation
- [ ] Upload completes without errors
- [ ] ESP32 reboots (Serial Monitor shows boot sequence)

✅ **Network Success**  
- [ ] WiFi connects to "zakkal"
- [ ] IP: 192.168.43.51 assigned
- [ ] Web interface accessible
- [ ] Can click show buttons

✅ **Choreography Success**
- [ ] Build up visible: Ch 1→330 (smooth wave, NOT choppy)
- [ ] Channels stay ON during build up (no flicker)
- [ ] All decoders sync together (same pattern)
- [ ] Hold ON phase works (all stay bright)
- [ ] Build down visible: Ch 330→1
- [ ] Hold OFF phase works (all dark)
- [ ] Random sparkle activates (many channels blinking)

✅ **Control Success**
- [ ] Button starts/stops show
- [ ] Web interface starts show
- [ ] Stop command works (all OFF)
- [ ] Can restart show after stop

---

## 🐛 TROUBLESHOOTING

### Compilation Errors

**Error**: `show1_data_30ch.h: No such file or directory`
```
❌ File not in correct folder
✅ FIX: Check file is in standalone_11DECODER_30CH/ folder
✅ FIX: Restart Arduino IDE
```

**Error**: `stray '\377' in program` (UTF-16 BOM)
```
❌ File still has BOM (shouldn't happen!)
✅ FIX: Run: php generate_30ch_data.php
✅ FIX: Verify hex: First bytes should be 2F 2F 20 50
```

**Error**: `'show1StepCount' was not declared`
```
❌ Data file not properly included
✅ FIX: Check line 71 has: #include "show1_data_30ch.h"
```

### Upload Errors

**Error**: `Failed to connect to ESP32`
```
✅ FIX 1: Hold BOOT button while clicking Upload
✅ FIX 2: Try lower upload speed (460800)
✅ FIX 3: Check USB cable (data cable, not charge-only)
✅ FIX 4: Check COM5 is correct port
```

**Error**: `Timed out waiting for packet header`
```
✅ FIX: Press RESET button on ESP32, then Upload
✅ FIX: Hold BOOT during entire upload
```

### Runtime Errors

**WiFi not connecting**
```
✅ Check SSID: "zakkal" (correct spelling)
✅ Check password: "zakkal0306"
✅ ESP32 will create AP if STA fails: 192.168.4.1
```

**DMX not working / No pattern visible**
```
✅ Check wiring: GPIO16=DMX TX, GPIO17=DMX RX
✅ Check decoder addresses: 1, 31, 61, 91, 121, 151, 181, 211, 241, 271, 301
✅ Check Serial Monitor for "✅ DMX enabled" message
✅ Check DMX using DMX_NUM_1 (not DMX_NUM_2)
```

**Pattern looks wrong / choppy**
```
✅ Check Serial Monitor: "Total Steps: 248"
✅ Verify first step: Ch 1 ON at t=0s
✅ Check decoder processing delay (50ms)
✅ Compare with 24CH version to confirm difference
```

**Audio not working**
```
⚠️ DFPlayer is OPTIONAL
✅ Check DFPlayer wiring: GPIO26=RX, GPIO25=TX
✅ Check SD card has audio files (001.mp3, 002.mp3, etc.)
✅ Show will work WITHOUT audio
```

---

## 📊 COMPARE WITH 24CH (Optional)

After testing 30CH, you can compare:

| Metric | 24CH | 30CH |
|--------|------|------|
| Build Up Time | 4.8s | 6s |
| Wave Speed | Faster | Slower |
| Total Channels | 264 | 330 |
| Visual Impact | Quick burst | Longer flow |

Upload 24CH to compare side-by-side if needed.

---

## 🎉 IF EVERYTHING WORKS

Congratulations! Pattern should be:
- ✅ Smooth build up wave (Ch 1→330)
- ✅ Channels stay ON during wave (no drop)
- ✅ All decoders sync perfectly
- ✅ Pattern loops correctly
- ✅ Control responsive (button + web)

**CHOREOGRAPHY FIXED!** 🎊

Pattern is no longer "gajelas kocak" - sekarang jelas dan smooth!

---

**NEXT ACTION**: 
1. Open Arduino IDE
2. Load `standalone_11DECODER_30CH.ino`
3. Compile (Ctrl+R)
4. Report hasil compile (success/error)

**READY TO GO!** 🚀
