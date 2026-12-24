# 🎪 Standalone Fountain Controller - 2 Shows in 1

**Upload sekali, 2 show siap pakai!**

---

## 🎭 Available Shows:

### **Show 1: Wave Loop**
- Efek: Ch1→30 (forward), all off, Ch30→1 (reverse), loop
- Command: Ketik **"1"** atau press button once
- Best for: Demo, testing, continuous display

### **Show 2: Music Synchronized**
- Efek: Synchronized dengan beat/amplitude musik
- Nada TINGGI (drop) → Pumps FAST + MAX (255)
- Nada RENDAH (soft) → Pumps SLOW (80-150)
- Command: Ketik **"2"** atau press button twice
- Best for: Performance, synchronized with music

---

## 🚀 Quick Start:

### 1. Upload Code
```
1. Open: standalone_fountain.ino
2. Disconnect: GPIO 16, 17, 27, 14
3. Upload to ESP32
4. Reconnect all pins
5. Press RESET button
```

### 2. Test Shows
```
Serial Monitor (115200 baud):

> Type "1" → Show 1 plays (wave loop)
> Type "2" → Show 2 plays (music sync)
> Type "s" → Stop current show
> Type "+" → Volume up
> Type "-" → Volume down
```

### 3. Hardware Button (Optional)
```
Press button once  → Show 1
Press button twice → Show 2
```

---

## 🔌 Wiring (Same as Before):

### ESP32 → DFPlayer
```
GPIO 27  →  DFPlayer RX
GPIO 14  →  DFPlayer TX
5V       →  DFPlayer VCC
GND      →  DFPlayer GND
```

### ESP32 → MAX3485
```
GPIO 16  →  MAX3485 RXD (CROSSED!)
GPIO 17  →  MAX3485 TXD (CROSSED!)
3V3      →  MAX3485 VCC (3.3V!)
GND      →  MAX3485 GND
```

### MAX3485 → Decoder
```
A terminal  →  DMX XLR pin 3
B terminal  →  DMX XLR pin 2
```

---

## 📝 Commands Summary:

| Command | Action |
|---------|--------|
| `1` | Start Show 1 (wave loop) |
| `2` | Start Show 2 (music sync) |
| `s` | Stop current show |
| `+` | Volume up |
| `-` | Volume down |

---

## 🎨 Customize Shows:

### Adjust Wave Speed (Show 1):
```cpp
const int waveDelay = 100;  // 100ms (default)
                           // 50ms = faster
                           // 200ms = slower
```

### Adjust Pump Speed (Show 1):
```cpp
const int waveValue = 255;  // 255 = max (default)
                           // 180 = medium
                           // 100 = slow
```

### Edit Synchronized Choreography (Show 2):
```cpp
SyncStep syncShow[] = {
  {time_ms, channel_start, channel_count, speed, "note"},
  ...
};

Example:
{60000, 1, 30, 255, "DROP: ALL MAX!"}
// At 60s, turn on Ch1-30, speed 255
```

---

## 🐛 Troubleshooting:

### Upload Error:
- Disconnect GPIO 16, 17, 27, 14 during upload
- Lower upload speed to 115200
- Hold BOOT button while uploading

### DFPlayer Failed:
- Check SD card FAT32
- Check 001.mp3 exists in root
- Check wiring: GPIO 27→RX, 14→TX
- Check 5V power

### DMX Not Working:
- Check Serial Monitor for "DMX [1-30]: ..." output
- If you see channel values → code working, check hardware
- Check 3.3V to MAX3485 (not 5V!)
- Check CROSSED wiring (GPIO 16→RXD, 17→TXD)
- Check decoder 12V power

### Show Doesn't Match Music:
- Show 2 choreography designed for specific music structure
- If your music different, adjust timestamps in `syncShow[]`
- Or use AudioMass to analyze your music and update timings

---

## 📦 Files:

- `standalone_fountain.ino` - Main code (THIS FILE!)
- `README.md` - This documentation
- Required libraries:
  - DFRobotDFPlayerMini (by DFRobot)
  - esp_dmx (by someweisguy)

---

## 🎯 Next Steps:

### Add More Shows:
1. Create new choreography array (like `syncShow[]`)
2. Add `startShow3()` function
3. Add command "3" in main loop
4. Done!

### Add Nextion Touchscreen:
- Connect Nextion to Serial1 (GPIO 23/22)
- Send commands "1", "2", "s" via serial
- Display show status on screen

### Save to Multiple SD Cards:
- 001.mp3 = Show 1 music
- 002.mp3 = Show 2 music
- 003.mp3 = Show 3 music
- Update `dfPlayer.play(1)` to `dfPlayer.play(2)` for Show 2

---

**Enjoy your standalone fountain controller!** 🎉

Last updated: 2026-11-26
Author: Kiro AI
