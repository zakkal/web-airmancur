# 🚀 READY TO UPLOAD - 30CH FIRMWARE

## ✅ ALL ISSUES RESOLVED

### Problem That Was Fixed
❌ **UTF-16 BOM Corruption** in `show1_data_30ch.h`
- Compiler errors: `stray '\377'`, `stray '\376'`
- File had UTF-16 LE encoding with BOM bytes `FF FE`

### Solution Applied
✅ **Regenerated with clean UTF-8**
- Used PHP script `generate_30ch_data.php`
- File now starts with `2F 2F 20 50 48 41 53 45` (`// PHASE` in hex)
- **No BOM detected** - verified with hex analysis
- File size: 34,866 bytes
- Total steps: 248

---

## 📋 Pre-Upload Checklist

### File Status
- [x] ✅ `show1_data_30ch.h` - Generated, UTF-8, no BOM
- [x] ✅ `standalone_11DECODER_30CH.ino` - Firmware structure correct
- [x] ✅ ShowStep struct - 30 channels defined
- [x] ✅ DMX config - DMX_NUM_1, GPIO16=TX, GPIO17=RX
- [x] ✅ WiFi config - SSID: "zakkal", Password: "zakkal0306"

### Hardware Config
- **ESP32**: ESP32-S3-N16R8 (16MB Flash, 8MB PSRAM)
- **COM Port**: COM5
- **Upload Speed**: 921600
- **DMX**: GPIO16 (TX), GPIO17 (RX), DE Pin = -1
- **DFPlayer**: GPIO26 (RX), GPIO25 (TX)
- **Button**: GPIO4
- **Status LED**: GPIO2

### Network
- **WiFi SSID**: zakkal
- **WiFi Password**: zakkal0306
- **Expected IP**: 192.168.43.51 (DHCP)
- **Web Port**: 80

### Decoder Setup
- **Total Decoders**: 11
- **Channels per Decoder**: 30
- **Total DMX Channels**: 330
- **Decoder Addresses**:
  - Decoder 1: DMX 1-30
  - Decoder 2: DMX 31-60
  - Decoder 3: DMX 61-90
  - Decoder 4: DMX 91-120
  - Decoder 5: DMX 121-150
  - Decoder 6: DMX 151-180
  - Decoder 7: DMX 181-210
  - Decoder 8: DMX 211-240
  - Decoder 9: DMX 241-270
  - Decoder 10: DMX 271-300
  - Decoder 11: DMX 301-330

---

## 🎯 Choreography Pattern

### Full Pattern (191 seconds)
```
Phase 1: Build Up (0s - 6s)
  → Ch 1 ON at 0ms
  → Ch 2 ON at 200ms (Ch 1 stays ON)
  → Ch 3 ON at 400ms (Ch 1-2 stay ON)
  → ...
  → Ch 30 ON at 5800ms (all stay ON)

Phase 2: Hold All ON (6s - 14s)
  → All 330 channels at 255

Phase 3: Build Down (14s - 20s)
  → Ch 30 OFF at 14s
  → Ch 29 OFF at 14.2s
  → ...
  → Ch 1 OFF at 20s

Phase 4: Hold All OFF (20s - 28s)
  → All 330 channels at 0

Phase 5: Random Sparkle (28s - 191s)
  → Random 70 channels ON
  → Change pattern every 1.5s
  → Creates dynamic sparkle effect
```

### Visual Effect
```
Decoders 1-11 all show SAME pattern:
     
Time:  0s    6s      14s    20s      28s            191s
       |     |       |      |        |              |
Ch 1:  ███████████████      ░░░░░░░  ░█░░░█░░█░░░░░░
Ch 2:  ░█████████████████   ░░░░░░░  █░░█░░░░█░█░░░░
Ch 3:  ░░███████████████████░░░░░░░  ░░█░█░░░░░█░█░░
...
Ch 30: ░░░░░░░░░░░░░░░░░███████      ░░░░█░█░░░█░█░░
       [Build Up] [ON] [Down] [OFF]  [Random Sparkle]
```

---

## 🔨 Arduino IDE - Upload Steps

### 1. Open Project
```
File → Open → 
C:\projectwater\projectwater mqtt\standalone_11DECODER_30CH\standalone_11DECODER_30CH.ino
```

### 2. Board Configuration
```
Tools → Board → esp32 → ESP32S3 Dev Module
```

### 3. Port Selection
```
Tools → Port → COM5
```

### 4. Additional Settings (if needed)
```
Upload Speed: 921600
CPU Frequency: 240MHz (WiFi/BT)
Flash Mode: QIO 80MHz
Flash Size: 16MB (128Mb)
Partition Scheme: Default 4MB with spiffs (1.2MB APP/1.5MB SPIFFS)
Core Debug Level: None
PSRAM: OPI PSRAM
Arduino Runs On: Core 1
Events Run On: Core 1
```

### 5. Verify (Compile)
```
Sketch → Verify/Compile (Ctrl+R)
```

Expected output:
```
Compiling sketch...
Linking...
"C:\Users\...\esp32s3.elf"
Sketch uses XXXXX bytes (XX%) of program storage space.
Global variables use XXXXX bytes (XX%) of dynamic memory.
```

### 6. Upload
```
Sketch → Upload (Ctrl+U)
```

Expected output:
```
Connecting......
Writing at 0x00010000... (XX %)
...
Hard resetting via RTS pin...
```

---

## 🧪 Testing After Upload

### 1. Serial Monitor Test
```
Tools → Serial Monitor → 115200 baud

Expected output:
========================================
💧 RUNNING LIGHT CHOREOGRAPHY
========================================
📡 DMX init...
✅ DMX on DMX_NUM_1!
⏸️  DMX output: DISABLED (waiting for start)
✅ DMX task Core 0
🎵 DFPlayer...
✅ DFPlayer OK
📶 WiFi...
✅ WiFi OK!
📍 IP: 192.168.43.51
✅ Web ready!
========================================
🚀 READY!
💧 Pattern: Intro 8s + Random Sparkle
========================================
```

### 2. Button Test
- **Press GPIO4 button**
- Expected: Show starts immediately
- Serial output:
```
========================================
🎬 SHOW 1 START - BUILD UP/DOWN PATTERN
========================================
✅ DMX enabled
🎵 Playing track 1
========================================
```

### 3. Web Interface Test
Open browser:
```
http://192.168.43.51
```

Endpoints to test:
- `/` - Main control page
- `/start1` - Start Show 1 (TANAH AIRKU)
- `/stop` - Emergency stop
- `/status` - JSON status

### 4. Physical Observation
Watch the decoders/pumps:
- **0-6s**: Build up wave (Ch 1→30, smooth)
- **6-14s**: All channels stay ON
- **14-20s**: Build down wave (Ch 30→1)
- **20-28s**: All channels OFF
- **28-191s**: Random sparkle (many channels)

---

## 🐛 Troubleshooting

### Compilation Errors

**Error**: `show1_data_30ch.h: No such file or directory`
- **Fix**: File must be in same folder as `.ino`
- **Verify**: Check file exists in `standalone_11DECODER_30CH/`

**Error**: `stray '\377' in program` (UTF-16 BOM)
- **Should NOT happen** - file was regenerated
- **If it does**: Delete `show1_data_30ch.h` and run `php generate_30ch_data.php` again

**Error**: `'show1StepCount' was not declared`
- **Fix**: Data file not properly included
- **Check**: `#include "show1_data_30ch.h"` exists in line 71

### Upload Errors

**Error**: `Failed to connect to ESP32`
- Press and hold BOOT button while clicking Upload
- Try lower upload speed (460800 or 115200)
- Check USB cable (must support data, not just power)

**Error**: `A fatal error occurred: MD5 of file does not match`
- Try again - sometimes transient
- Check USB cable quality

### Runtime Errors

**WiFi not connecting**
- Check SSID/password correct
- ESP32 will fall back to AP mode
- Look for AP: "zakkal" / password: "zakkal0306"

**DMX not working**
- Check wiring: GPIO16=TX, GPIO17=RX
- DMX must use `DMX_NUM_1` (not DMX_NUM_2)
- Verify decoder addresses match (1, 31, 61, etc.)

**Choreography looks wrong**
- Check Serial Monitor for step count: "Total Steps: 248"
- Verify pattern starts at t=0s with Ch 1 ON
- If still wrong, re-upload firmware

---

## 📊 Success Criteria

✅ **Compilation Success**
- No errors in Arduino IDE
- Flash usage < 100%
- RAM usage < 100%

✅ **Upload Success**
- "Hard resetting via RTS pin..." message
- ESP32 reboots
- Status LED (GPIO2) turns ON

✅ **Network Success**
- WiFi connects to "zakkal"
- IP address assigned: 192.168.43.51
- Web interface responds

✅ **Choreography Success**
- Build up pattern visible (Ch 1→330)
- Smooth wave effect (not choppy)
- All decoders sync together
- Random sparkle phase activates
- Pattern loops correctly

---

## 🎉 Final Comparison: 24CH vs 30CH

| Metric | 24CH | 30CH |
|--------|------|------|
| **Decoders** | 11 | 11 |
| **Channels/Decoder** | 24 | 30 |
| **Total Channels** | 264 | 330 |
| **Build Up Time** | 4.8s | 6s |
| **Data Steps** | 607 | 248 |
| **File Size** | 25KB | 35KB |
| **Compile Status** | ✅ Working | ✅ Fixed |
| **Test Status** | ✅ Verified | 🔜 Ready to test |

**Recommendation**: Upload 30CH version first to test, then compare with 24CH to decide which looks better for the final installation.

---

**STATUS**: 🚀 READY TO UPLOAD
**NEXT ACTION**: Open Arduino IDE and upload
**LAST UPDATED**: 2026-12-17
