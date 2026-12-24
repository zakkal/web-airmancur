# LAMPU 9 DECODER - GROUP PATTERN ✅

## STATUS: READY TO UPLOAD

Generated: 2026-12-19

---

## 📋 CONFIGURATION

### Hardware
- **9 Decoders** × 30 channels = **270 channels total**
- **ESP32 IP**: 192.168.43.52 (DHCP)
- **WiFi**: zakkal / zakkal0306

### Groups
- **Group A**: Decoder 1, 2, 3 (Channel 1-90)
- **Group B**: Decoder 4, 5, 6 (Channel 91-180)
- **Group C**: Decoder 7, 8, 9 (Channel 181-270)

---

## 🎭 CHOREOGRAPHY PATTERN

### Show Details
- **Duration**: 3:00 (180 seconds)
- **Pattern**: Group A → B → C (bergantian)
- **Interval**: 10 seconds per group
- **Total Keyframes**: 19

### Timeline
```
00:00 - ALL OFF (waiting for start)
00:10 - Group A ON (Dec 1,2,3)
00:20 - Group B ON (Dec 4,5,6)
00:30 - Group C ON (Dec 7,8,9)
00:40 - Group A ON (Dec 1,2,3)
00:50 - Group B ON (Dec 4,5,6)
01:00 - Group C ON (Dec 7,8,9)
... pattern repeats every 30 seconds ...
03:00 - ALL OFF (end of show)
```

---

## ⚙️ SETTINGS

### AUTO START
- ❌ **DISABLED** - Tidak auto start saat power on
- ✅ User harus klik tombol atau web untuk mulai
- ✅ Fixing issue: "auto connect padahal saya ga on"

### AUTO LOOP
- ✅ **ENABLED** - Show akan loop otomatis setelah manual start
- Show akan restart otomatis setiap 3 menit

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
├── light_show_data.h               ✅ Choreography data (19 keyframes)
└── [upload this folder to ESP32]
```

### Generator
```
generate_light_show_9decoder.php    ✅ Pattern generator
```

---

## 🔧 TECHNICAL DETAILS

### Pattern Logic
- Each group nyala FULL (all 30 channels × 3 decoders = 90 channels at 255)
- Other groups mati (brightness 0)
- Smooth switching every 10 seconds
- Simple and stable

### Why This Works
- ✅ Simple ON/OFF pattern (not complex wave)
- ✅ Longer intervals (10s not 300ms)
- ✅ Clear visual effect per group
- ✅ Easy to understand and modify
- ✅ No auto-start issue

---

## 🆚 COMPARISON

### Old Version (UNSTABLE)
- ❌ 10 second intervals (too slow, boring)
- ❌ AUTO START enabled (annoying)
- ✅ Group pattern

### Wave Version (DIFFERENT STYLE)
- 300ms intervals
- Gradual brightness wave
- Runs across all channels continuously
- More complex, different effect

### Current Version (GROUP PATTERN) ✅
- ✅ 10 second intervals per group
- ✅ NO AUTO START (manual only)
- ✅ AUTO LOOP after start
- ✅ Simple & clear group alternating
- ✅ Full brightness per group

---

## 📊 KEYFRAME STRUCTURE

```cpp
const ShowStep show1Steps[] PROGMEM = {
  {0,     {0,0,0,...}},      // 00:00 - ALL OFF
  {10000, {255,...,0,...}},  // 00:10 - Group A ON
  {20000, {0,...,255,...}},  // 00:20 - Group B ON
  {30000, {0,...,255,255}},  // 00:30 - Group C ON
  ... 19 keyframes total
};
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
