# 🎪 Standalone Fountain Controller - SIMPLE VERSION

**Super simple, no WiFi, no web, just works!**

---

## 📦 What You Need

1. **ESP32 DevKit** (1×)
2. **DFPlayer Mini MP3** (1×)
3. **MAX3485 DMX Module** 3.3V (1×)
4. **MicroSD Card** 4GB FAT32 (1×) with file `001.mp3`
5. **Music Box / Speaker** (1×)
6. **Push Button** (1×) - OPTIONAL
7. **DMX Decoders** (7×) with 12V power

---

## 🔌 Wiring

### ESP32 → DFPlayer Mini
```
ESP32 GPIO 27  →  DFPlayer RX (pin 2)
ESP32 GPIO 14  →  DFPlayer TX (pin 3)
ESP32 5V       →  DFPlayer VCC
ESP32 GND      →  DFPlayer GND
DFPlayer SPK+  →  Music Box +
DFPlayer SPK-  →  Music Box -
```

### ESP32 → MAX3485
```
ESP32 GPIO 16  →  MAX3485 RXD  (CROSSED!)
ESP32 GPIO 17  →  MAX3485 TXD  (CROSSED!)
ESP32 3V3      →  MAX3485 VCC  (3.3V only!)
ESP32 GND      →  MAX3485 GND
MAX3485 A      →  DMX XLR Pin 3
MAX3485 B      →  DMX XLR Pin 2
```

### ESP32 → Button (Optional)
```
ESP32 GPIO 32  →  Button → GND
(Internal pull-up enabled, press = LOW)
```

---

## 📥 Installation

### 1. Prepare SD Card
- Format to **FAT32**
- Copy music file as `001.mp3` to root folder
- File must be **3 minutes 35 seconds** (or adjust `showDuration` in code)

### 2. Arduino IDE Setup
- Install library: **DFRobotDFPlayerMini** (by DFRobot)
- Install library: **esp_dmx** (by someweisguy)
- Board: **ESP32 Dev Module**
- Upload Speed: **115200** (not 921600 to avoid upload errors)
- Port: **COM4** (or your ESP32 port)

### 3. Upload Code
- Open `standalone_simple.ino` in Arduino IDE
- **DISCONNECT GPIO 16, 17, 27, 14** during upload (reconnect after!)
- Click Upload
- Wait for "Done uploading"
- **RECONNECT all GPIO pins**
- Press RESET button on ESP32

### 4. Test
- Open Serial Monitor (115200 baud)
- Type `1` and press Enter
- Music should play + DMX outputs to decoders!

---

## 🎮 Commands

Type in Serial Monitor:

| Command | Action |
|---------|--------|
| `1` | Start show (3 min 35 sec) |
| `s` | Stop show |
| `+` | Volume up |
| `-` | Volume down |

Or press **hardware button** to start!

---

## 🎨 Choreography

**Sequential Wave Effect (LOOPING):**

1. **Forward Wave:** Ch1 → Ch2 → Ch3 → ... → Ch30 (nyala satu-satu)
2. **All OFF:** Semua channel mati
3. **Reverse Wave:** Ch30 → Ch29 → Ch28 → ... → Ch1 (nyala satu-satu)
4. **All OFF:** Semua channel mati
5. **REPEAT** steps 1-4 for 3 minutes 35 seconds!

**Wave Settings (edit in code):**
```cpp
const int waveDelay = 100;      // Speed: 100ms between channels (faster = lower value)
const int waveValue = 255;      // Brightness: 0-255
const int waveStartCh = 1;      // Start channel
const int waveEndCh = 30;       // End channel (decoder 1 = 30 channels)
```

**To use multiple decoders:** Change `waveEndCh` to 60 (decoder 1+2), 90 (decoder 1+2+3), etc.

**To make faster:** Lower `waveDelay` (e.g., 50ms = faster, 200ms = slower)

**To change brightness:** Change `waveValue` (e.g., 128 = half brightness, 255 = full)

---

## 🔧 Troubleshooting

### Upload Error
- **Disconnect** GPIO 16, 17, 27, 14 during upload
- Lower upload speed to 115200
- Hold BOOT button while uploading

### DFPlayer Failed
- Check SD card format (must be FAT32)
- Check file name (must be `001.mp3`)
- Check wiring: GPIO 27→RX, 14→TX
- Check power: DFPlayer VCC = 5V

### DMX Not Working
- Check wiring: GPIO 16→RXD, 17→TXD (CROSSED!)
- Check power: MAX3485 VCC = 3.3V (not 5V!)
- Check decoder has 12V power
- Try swap A/B terminals on MAX3485
- Check DMX cable connections

### Music Plays But No DMX
- Check Serial Monitor for DMX channel outputs
- If you see `[X ms] DMX ChY = Z` → code is working
- Problem is hardware: wiring or decoder power
- Try with different decoder

### Decoder Address Wrong
- Decoder must be set to **address 1** (or 001)
- Use DIP switches or decoder menu to set address
- Default choreography uses DMX channels 1-30 (decoder 1)

---

## 📝 DMX Channel Mapping

**Decoder 1 (Address 1) = DMX Channels 1-30:**

Based on your working MQTT code configuration:
- LED 1: DMX 1-3 (R, G, B)
- Pump 1: DMX 4
- LED 2: DMX 10-12 (R, G, B)
- Pump 2: DMX 13
- LED 3: DMX 19-21 (R, G, B)
- Pump 3: DMX 22
- ... (continue pattern)

**To use more decoders:** Add steps to `show[]` array with DMX channels 31-60 (decoder 2), 61-90 (decoder 3), etc.

---

## 🚀 Next Steps

### Add More Buttons
Connect buttons to other GPIO pins:
- Button 1 (GPIO 32): Show 1
- Button 2 (GPIO 33): Show 2
- Button 3 (GPIO 25): Show 3
- Button 4 (GPIO 26): Show 4
- Button STOP (GPIO 35): Stop all

Modify `checkButton()` function to handle multiple buttons.

### Add Touchscreen
Use Nextion display (UART) on another serial port:
- Nextion RX → ESP32 GPIO 23
- Nextion TX → ESP32 GPIO 22

Send commands like `1`, `2`, `3`, `s` via serial.

### Create Multiple Shows
Duplicate `show[]` array:
- `show1[]` = Show 1 choreography
- `show2[]` = Show 2 choreography
- etc...

Switch between shows based on button/command.

---

## 📄 Files

- `standalone_simple.ino` - Main code
- `README.md` - This file
- `WIRING_GUIDE.md` - Detailed wiring diagrams

---

**Last updated:** 2026-11-25  
**Author:** Kiro AI  
**Status:** TESTED - Works with existing decoders ✅
