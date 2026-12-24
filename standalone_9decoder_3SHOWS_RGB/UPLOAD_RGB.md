# 🎨 RGB COLOR CHOREOGRAPHY - UPLOAD INSTRUCTIONS

## 🎯 WHAT'S NEW?

### Full RGB Control (90 RGB LEDs, 270 DMX Channels):
- **Group A** (LED 1,4,7,10...) = **RED** 🔴
- **Group B** (LED 2,5,8,11...) = **GREEN** 🟢
- **Group C** (LED 3,6,9,12...) = **BLUE** 🔵

### Choreography Pattern (12 seconds cycle):
```
Phase 0 (0-2s):   Group A only → RED sparkle
Phase 1 (2-4s):   Group A + C overlap → RED fade + BLUE fade (CAMPUR!)
Phase 2 (4-6s):   Group C only → BLUE sparkle
Phase 3 (6-8s):   Group C + B overlap → BLUE fade + GREEN fade (CAMPUR!)
Phase 4 (8-10s):  Group B only → GREEN sparkle
Phase 5 (10-12s): Group B + A overlap → GREEN fade + RED fade (CAMPUR!)
→ Repeat cycle
```

### Features:
- ✅ **Slow sparkle** (400ms per update - lambat!)
- ✅ **Random ngacak** (10 LEDs per group nyala, dari 30 LEDs)
- ✅ **Smooth color transitions** with overlap (2 groups nyala bareng)
- ✅ **RGB color control** (merah, hijau, biru)

---

## 📋 UPLOAD STEPS

### Hardware Requirements:
- **ESP32-S3-N16R8** (Beetrona: 16MB Flash, 8MB PSRAM)
- **9 Decoders** × 30 Channels = 270 DMX Channels
- **90 RGB LEDs** (3 channels per LED: R, G, B)
- **DFPlayer Mini** (optional, for audio)

### Arduino IDE Settings:
```
Board: ESP32S3 Dev Module
Port: COM5
Flash Size: 16MB (128Mb)
Partition: 16M Flash (3MB APP/9.9MB FATFS)
PSRAM: OPI PSRAM
Upload Speed: 921600
USB Mode: Hardware CDC and JTAG
```

### Upload:
1. Open Arduino IDE
2. File → Open → `standalone_9decoder_3SHOWS_RGB.ino`
3. Tools → Check settings above
4. Click **UPLOAD** (→)
5. Wait for "Hard resetting via RTS pin..."

---

## 🔍 VERIFY SERIAL MONITOR (115200 baud)

Expected output:
```
========================================
🏛️ MONAS RGB CHOREOGRAPHY SYSTEM
========================================
✅ RGB Groups: A=30, B=30, C=30 LEDs
📡 DMX init...
✅ DMX on DMX_NUM_1!
✅ DMX task Core 0
🎵 DFPlayer...
✅ DFPlayer OK
📶 WiFi...
✅ WiFi OK!
📍 IP: 192.168.43.51
✅ Web ready!
========================================
🚀 READY!
🎨 RGB: Slow sparkle + Color transitions
🔴 Group A (LED 1,4,7...) = RED
🟢 Group B (LED 2,5,8...) = GREEN
🔵 Group C (LED 3,6,9...) = BLUE
========================================
```

---

## ✅ TEST CHOREOGRAPHY

### Test 1: Start Show
Press button di ESP32 atau browser: `http://192.168.43.51/start1`

### Expected Behavior:
```
Phase 0 (0-2s):
  - LED 1,4,7,10,13... (random 10 LEDs) → RED sparkle
  - Update every 400ms (lambat!)
  - Pattern ngacak (random)

Phase 1 (2-4s): ← OVERLAP/CAMPUR!
  - LED 1,4,7... (random 10) → RED sparkle (50% brightness, fade out)
  - LED 3,6,9... (random 10) → BLUE sparkle (50% brightness, fade in)
  - Both groups nyala bareng! (CAMPUR!)

Phase 2 (4-6s):
  - LED 3,6,9,12,15... (random 10 LEDs) → BLUE sparkle

Phase 3 (6-8s): ← OVERLAP/CAMPUR!
  - LED 3,6,9... → BLUE fade out
  - LED 2,5,8... → GREEN fade in

Phase 4 (8-10s):
  - LED 2,5,8,11,14... (random 10 LEDs) → GREEN sparkle

Phase 5 (10-12s): ← OVERLAP/CAMPUR!
  - LED 2,5,8... → GREEN fade out
  - LED 1,4,7... → RED fade in
  
→ Back to Phase 0 (cycle repeat)
```

### Visual Effect:
- **Slow random sparkle** (lambat, 400ms per update)
- **Color transitions** smooth (RED → BLUE → GREEN → RED)
- **2 groups overlap** saat transisi (ada yang campur!)
- **Dynamic and alive** (not boring!)

---

## 🎛️ ADJUST PARAMETERS

### Want Faster Sparkle?
```cpp
const int sparkleInterval = 200;  // 200ms (lebih cepet)
```

### Want More LEDs Lit?
```cpp
const int sparkleDensity = 15;  // 15 LEDs per group (dari 30)
```

### Want Longer Phase Duration?
```cpp
const int phaseDuration = 3000;  // 3 detik per phase
```

### Want Different Colors?
```cpp
Color RED = {255, 0, 0};      // Full red
Color GREEN = {0, 255, 0};    // Full green
Color BLUE = {0, 0, 255};     // Full blue
Color YELLOW = {255, 255, 0}; // Red + Green
Color CYAN = {0, 255, 255};   // Green + Blue
Color MAGENTA = {255, 0, 255};// Red + Blue
```

---

## 🔧 TROUBLESHOOTING

### Issue: No RGB Colors, Only White
**Cause**: LED wiring might be wrong or not RGB LEDs

**Check**:
1. Verify LEDs are RGB (not single-color)
2. Check wiring: Ch 1=R, Ch 2=G, Ch 3=B for LED 1
3. Test manually: Set Ch 1=255, Ch 2=0, Ch 3=0 → Should be RED

### Issue: Colors Wrong (e.g., RED appears GREEN)
**Cause**: Channel mapping wrong

**Fix**: Adjust RGB channel mapping in code:
```cpp
dmxData[baseChannel]     = color.g;  // If red wire → green channel
dmxData[baseChannel + 1] = color.r;  // If green wire → red channel
dmxData[baseChannel + 2] = color.b;  // Blue stays same
```

### Issue: Sparkle Too Fast
**Fix**: Increase sparkleInterval:
```cpp
const int sparkleInterval = 600;  // 600ms (lebih lambat lagi)
```

### Issue: Too Many/Few LEDs Lit
**Fix**: Adjust sparkleDensity:
```cpp
const int sparkleDensity = 5;   // Less LEDs
// or
const int sparkleDensity = 20;  // More LEDs
```

---

## 📝 RGB LED MAPPING

### LED to DMX Channel:
```
LED 1:  Ch 1 (R), Ch 2 (G), Ch 3 (B)   → Group A 🔴
LED 2:  Ch 4 (R), Ch 5 (G), Ch 6 (B)   → Group B 🟢
LED 3:  Ch 7 (R), Ch 8 (G), Ch 9 (B)   → Group C 🔵
LED 4:  Ch 10 (R), Ch 11 (G), Ch 12 (B) → Group A 🔴
LED 5:  Ch 13 (R), Ch 14 (G), Ch 15 (B) → Group B 🟢
LED 6:  Ch 16 (R), Ch 17 (G), Ch 18 (B) → Group C 🔵
...
LED 90: Ch 268 (R), Ch 269 (G), Ch 270 (B) → Group C 🔵
```

### Group Distribution:
- **Group A**: 30 LEDs (LED 1,4,7,10...88) = Channels 1-3, 10-12, 19-21... 🔴
- **Group B**: 30 LEDs (LED 2,5,8,11...89) = Channels 4-6, 13-15, 22-24... 🟢
- **Group C**: 30 LEDs (LED 3,6,9,12...90) = Channels 7-9, 16-18, 25-27... 🔵

---

## 🚀 WHAT'S NEXT?

After upload and test:
1. **Report hasil**: Colors bener? Sparkle speed oke? Overlap effect kerasa?
2. **Adjust parameters** kalo perlu (speed, density, colors)
3. **Test all 3 shows** (Show 1, 2, 3)
4. **Define choreography untuk Show 2 & 3** (sekarang semua pake pattern yang sama)

---

**Upload sekarang dan kasih tau hasilnya!** 🎨🚀
