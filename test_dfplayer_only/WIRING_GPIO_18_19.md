# ⚡ Wiring DFPlayer dengan GPIO 18/19

## ✅ Pin Configuration (GPIO 18/19)

**Bagus!** GPIO 18/19 tidak bentrok dengan DMX (16/17)!

---

## 🔌 Wiring Diagram:

```
DFPlayer Mini          ESP32
─────────────          ─────
VCC (Pin 1)    →       VIN (5V)
RX  (Pin 2)    →       GPIO 18 (TX)  ← CROSSED!
TX  (Pin 3)    →       GPIO 19 (RX)  ← CROSSED!
GND (Pin 7-10) →       GND

DAC_L (Pin 6)  →       Speaker Left  (atau earphone L)
DAC_R (Pin 8)  →       Speaker Right (atau earphone R)

[SD Card Slot] ←       MicroSD 4GB (FAT32, 001.mp3)
```

---

## ⚠️ PENTING: RX/TX CROSSED!

**HARUS DISILANG:**
- DFPlayer **RX** → ESP32 **TX** (GPIO 18)
- DFPlayer **TX** → ESP32 **RX** (GPIO 19)

**Kalau tidak disilang → TIDAK AKAN JALAN!**

---

## 📋 Pin DFPlayer Mini (16-pin):

```
     ┌─────────────┐
VCC  │ 1        16 │ BUSY
RX   │ 2        15 │ USB-
TX   │ 3        14 │ USB+
     │ 4        13 │ ADKEY2
     │ 5        12 │ ADKEY1
DAC_L│ 6        11 │ IO2
GND  │ 7        10 │ GND
DAC_R│ 8         9 │ IO1
     └─────────────┘
       [SD SLOT]
```

**Yang dipakai:**
- Pin 1: VCC → ESP32 VIN (5V)
- Pin 2: RX → ESP32 GPIO 18
- Pin 3: TX → ESP32 GPIO 19
- Pin 6: DAC_L → Speaker/earphone L
- Pin 7: GND → ESP32 GND
- Pin 8: DAC_R → Speaker/earphone R

---

## ✅ Checklist Wiring:

Pastikan semua kabel sudah benar:

- [ ] DFPlayer VCC → ESP32 VIN (5V) ✅
- [ ] DFPlayer GND → ESP32 GND ✅
- [ ] DFPlayer RX → ESP32 GPIO **18** (TX) ✅ ← CROSSED!
- [ ] DFPlayer TX → ESP32 GPIO **19** (RX) ✅ ← CROSSED!
- [ ] SD card 4GB inserted (metal UP) ✅
- [ ] SD card has 001.mp3 file ✅
- [ ] Speaker/earphone connected to DAC_L/DAC_R ✅

---

## 🚀 Test Sekarang:

1. **Close** Arduino IDE (jika buka)
2. **Open** file: `test_dfplayer_simple.ino` (file baru!)
3. **Select** Board: ESP32 Dev Module
4. **Select** Port: COM72
5. **Upload** (Ctrl+U)
6. **Open** Serial Monitor (Ctrl+Shift+M)
7. **Baud**: 115200
8. **Lihat** output:
   ```
   ✓ DFPlayer READY!
   MP3 files: 1
   ```
9. **Ketik "1"** → Play 001.mp3! 🎵

---

## 💡 Kenapa GPIO 18/19?

**Lebih bagus dari 16/17:**
- GPIO 16/17 = **DMX** (sudah dipakai sistem fountain!)
- GPIO 18/19 = **Bebas**, tidak bentrok!

**Untuk sistem standalone lengkap:**
- DMX → GPIO 16/17 (MAX3485)
- DFPlayer → GPIO 18/19 (audio)
- Nextion → GPIO 26/27 (touchscreen)

**Semua tidak bentrok!** ✅

---

**File:** `test_dfplayer_simple.ino` (sudah set GPIO 18/19!)  
**Status:** Ready to upload!
