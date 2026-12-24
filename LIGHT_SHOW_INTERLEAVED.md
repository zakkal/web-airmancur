# LAMPU 9 DECODER - INTERLEAVED GROUP PATTERN ✅

## STATUS: READY TO UPLOAD

Generated: 2026-12-19

---

## 📋 CONFIGURATION

### Hardware
- **9 Decoders** × 30 channels = **270 channels total**
- **ESP32 IP**: 192.168.43.52 (DHCP)
- **WiFi**: zakkal / zakkal0306

### Groups - INTERLEAVED (Tersebar!)
- **Group A**: Decoder **1, 4, 7** (Channel 1-30, 91-120, 181-210) 
- **Group B**: Decoder **2, 5, 8** (Channel 31-60, 121-150, 211-240)
- **Group C**: Decoder **3, 6, 9** (Channel 61-90, 151-180, 241-270)

**BUKAN sequential!** Decoder tersebar/interleaved!

---

## 🎭 CHOREOGRAPHY PATTERN

### Show Details
- **Duration**: 3:00 (180 seconds)
- **Pattern**: Group A → B → C (INTERLEAVED, bergantian)
- **Interval**: 5 seconds per group (cepat & jelas!)
- **Brightness**: FULL (255) untuk semua channel di group
- **Total Keyframes**: 37

### Timeline
```
00:00 - ALL OFF (waiting for start)
00:05 - Group A FULL (Dec 1,4,7 | 90 channels at 255)
00:10 - Group B FULL (Dec 2,5,8 | 90 channels at 255)
00:15 - Group C FULL (Dec 3,6,9 | 90 channels at 255)
00:20 - Group A FULL (repeat)
... pattern repeats every 15 seconds ...
03:00 - ALL OFF (end of show)
```

---

## ⚙️ SETTINGS

### AUTO START
- ❌ **DISABLED** - Tidak auto start saat power on
- ✅ User harus klik tombol atau web untuk mulai
- ✅ Fixed: "auto connect padahal ga on"

### AUTO LOOP
- ✅ **ENABLED** - Show akan loop otomatis setelah manual start
- Show akan restart otomatis setiap 3 menit

---

## 🎨 VISUAL PATTERN

Bayangkan 9 decoder disusun seperti ini:
```
Decoder:  1   2   3   4   5   6   7   8   9
         ===================================
Group A:  █   .   .   █   .   .   █   .   .
Group B:  .   █   .   .   █   .   .   █   .
Group C:  .   .   █   .   .   █   .   .   █
```

**Efek visual**: 
- Decoder yang SPREAD OUT nyala bergantian
- Bukan 1-2-3 sequential, tapi 1-4-7, 2-5-8, 3-6-9
- Tiap group nyala FULL BRIGHTNESS (semua 30 channel)
- Pattern terlihat TERSEBAR di area lampu

---

## 🚀 USAGE

### Manual Start Options

1. **Via Web Interface**
   - Browse to: http://192.168.43.52/
   - Click: "▶️ START SHOW"
   - Or direct: http://192.168.43.52/start1

2. **Via Button**
   - Press button on ESP32 (GPIO 4)

3. **Via MONAS Control**
   - Use endpoint: `/start1`
   - Compatible with MONAS control system

### Stop Show
- Web: Click "⏹️ STOP"
- Button: Press button again
- Direct: http://192.168.43.52/stop

---

## 📁 FILES

### Generated Files
```
standalone_9DECODER_30CH/
├── standalone_9DECODER_30CH.ino    ✅ Main firmware
├── light_show_data.h               ✅ Choreography data (37 keyframes)
└── [upload this folder to ESP32]
```

### Generator
```
generate_light_show_9decoder.php    ✅ Pattern generator (INTERLEAVED)
```

---

## 🔧 TECHNICAL DETAILS

### Pattern Logic
```php
Group A: Decoder 1, 4, 7 (all 30 channels × 3 = 90 channels at 255)
Group B: Decoder 2, 5, 8 (all 30 channels × 3 = 90 channels at 255)
Group C: Decoder 3, 6, 9 (all 30 channels × 3 = 90 channels at 255)
```

### Why INTERLEAVED Works Better
- ✅ Visual spread across area (tidak mengelompok)
- ✅ More interesting pattern than sequential
- ✅ Decoders don't group together physically
- ✅ Clear visual separation per group
- ✅ Full brightness = strong visual impact

### Keyframe Structure
```cpp
// Example keyframes:
{0,     {0,0,0,...all OFF}},           // 00:00
{5000,  {255,...(ch 1-30, 91-120, 181-210)}},  // Group A
{10000, {255,...(ch 31-60, 121-150, 211-240)}}, // Group B  
{15000, {255,...(ch 61-90, 151-180, 241-270)}}, // Group C
... 37 keyframes total
```

---

## 🆚 COMPARISON

### Sequential Pattern (1,2,3 → 4,5,6 → 7,8,9)
- Decoder berurutan
- Terlihat mengelompok
- Less interesting visually

### INTERLEAVED Pattern (1,4,7 → 2,5,8 → 3,6,9) ✅
- Decoder tersebar
- Visual spread out
- More dynamic & interesting
- **INI YANG DIPAKAI!**

### Wave Pattern
- Gradual brightness
- Continuous movement
- Different effect entirely

---

## 📊 CHANNEL MAPPING

```
Group A (Dec 1,4,7):
  Decoder 1: Ch 1-30    (all 255)
  Decoder 4: Ch 91-120  (all 255)
  Decoder 7: Ch 181-210 (all 255)
  = 90 channels ON simultaneously

Group B (Dec 2,5,8):
  Decoder 2: Ch 31-60   (all 255)
  Decoder 5: Ch 121-150 (all 255)
  Decoder 8: Ch 211-240 (all 255)
  = 90 channels ON simultaneously

Group C (Dec 3,6,9):
  Decoder 3: Ch 61-90   (all 255)
  Decoder 6: Ch 151-180 (all 255)
  Decoder 9: Ch 241-270 (all 255)
  = 90 channels ON simultaneously
```

---

## ✅ READY TO UPLOAD!

Upload folder `standalone_9DECODER_30CH` to ESP32:
- Select board: ESP32 Dev Module
- Upload speed: 921600
- Port: Select your COM port

After upload:
1. ESP32 will connect to WiFi "zakkal"
2. LED will blink = ready
3. LED stays OFF = waiting for start
4. Press button or web to start show
5. LED blinks when playing
6. Groups will alternate: A → B → C → loop

**Visual effect**: Decoder yang spread out nyala bergantian! 🎨
