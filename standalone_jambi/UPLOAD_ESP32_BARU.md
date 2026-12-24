# ✅ UPLOAD KE ESP32 BARU - 4 DECODERS

## 🎯 UNTUK ESP32 BARU JAMBI

File: **`standalone_jambi.ino`**

---

## 📋 FEATURES

- ✅ **4 Decoders** (120 channels)
- ✅ **Mirroring:** Dec1=Dec3, Dec2=Dec4
- ✅ **17 menit 9 detik** FULL choreography
- ✅ **2167 steps** - Gerak terus dari awal sampai akhis!
- ✅ **Music** 001.mp3 synchronized
- ✅ **Loop forever** setelah selesai
- ✅ **DFPlayer GPIO** 26/25 (reverted back)

---

## 🔌 WIRING

### DIP Switch Decoders
```
Decoder 1 (Grup A): Address 1
  Switch: [1] ON, [2-10] OFF

Decoder 2 (Grup B): Address 31
  Switch: [1,2,3,4,5] ON, [6-10] OFF

Decoder 3 (Grup A - Mirror Dec1): Address 61
  Switch: [1,3,4,5,6] ON, [2] OFF, [7-10] OFF

Decoder 4 (Grup B - Mirror Dec2): Address 91
  Switch: [1,2,4,5,7] ON, [3,6,8-10] OFF
```

### ESP32 Connections
```
DMX:
  GPIO 16 → MAX3485 DI (TX)
  GPIO 17 → MAX3485 RO (RX)
  
DFPlayer:
  GPIO 26 → DFPlayer RX
  GPIO 25 → DFPlayer TX
  
Button:
  GPIO 4 → Button → GND
  
Power:
  5V → MAX3485 VCC, DFPlayer VCC
  GND → MAX3485 GND, DFPlayer GND
```

### DMX Chain
```
ESP32 → MAX3485 → Dec1 → Dec2 → Dec3 → Dec4
```

---

## 🎵 SD CARD

Format: **FAT32**

Structure:
```
SD Card/
└── mp3/
    └── 001.mp3  (17 menit 9 detik)
```

---

## 🚀 UPLOAD

### 1. Open Arduino IDE
```
File → Open → standalone_jambi.ino
```

### 2. Configure
```
Board: ESP32 Dev Module
Upload Speed: 115200
Port: COM7x (pilih port ESP32 baru!)
```

### 3. Upload
```
1. Click Upload
2. HOLD BOOT button saat "Connecting....."
3. Release saat upload berjalan
4. Done!
```

---

## ✅ TESTING

### Serial Monitor (115200 baud)

Expected output:
```
========================================
JAMBI FOUNTAIN - STABLE VERSION!
Anti Bocor - Anti Disconnect!
========================================

Setting up DMX...
  TX: GPIO 16
OK DMX Ready

Setting up DFPlayer...
  RX: GPIO 26, TX: GPIO 25
OK DFPlayer Ready

========================================
READY!
Commands:
  1 = Show 1 (001.mp3, 17:09)
  s = Stop
  BUTTON = Start/Stop Show 1
========================================

[AUTO-START] Starting Stable Show in 5 seconds...

========================================
STARTING STABLE SHOW!
Duration: 17:09 (1029 seconds)
Anti Bocor - Anti Disconnect!
========================================

Music: 001.mp3 (17:09)

[DMX] Active: 45/120 | Dec1-CH1=255 Dec2-CH1=180...
```

### Physical Check
- ✅ LED ESP32 berkedip (500ms interval)
- ✅ Decoder 1 nyala (Grup A pattern)
- ✅ Decoder 2 nyala (Grup B pattern)
- ✅ Decoder 3 nyala (SAME as Dec1)
- ✅ Decoder 4 nyala (SAME as Dec2)
- ✅ Music playing dari speaker
- ✅ Show running 17:09 - gerak terus!
- ✅ No disconnect selama running

---

## 🎯 EXPECTATIONS

### ✅ WITH ESP32 BARU (GOOD):
```
- DFPlayer connects: ✅
- All 4 decoders nyala: ✅
- Music playing: ✅
- Show runs 17:09: ✅
- Gerak terus (tidak berhenti): ✅
- No disconnect: ✅
- Stable operation: ✅
```

### ❌ IF STILL FAIL:
Kemungkinan:
1. DFPlayer wiring salah
2. SD card issue
3. Decoder DIP switch salah
4. DMX cable issue

Kasih tahu saya error message nya!

---

## 📊 CHOREOGRAPHY INFO

**Total Steps:** 2167
**Duration:** 17:09 (1029 seconds)
**Step Interval:** ~475ms average

**Patterns (6 variations):**
1. Wave - Bergelombang
2. Chase - Kejar-kejaran
3. Fade - Naik turun smooth
4. Random - Random burst
5. Symmetric - Mirror kiri-kanan
6. Dynamic - Kombinasi semua

**Mirroring:**
- Grup A (Dec1 & Dec3): Pattern sama
- Grup B (Dec2 & Dec4): Pattern sama
- Grup A ≠ Grup B: Variasi maksimal

**Speed:** Biasa (not too fast, not too slow)
**Intensity:** Rame (many pumps active)

---

## 🔧 TROUBLESHOOTING

### DFPlayer Failed
```
Error: "X DFPlayer Failed!"

Solution:
1. Check wiring GPIO 26 & 25
2. Check SD card inserted
3. Check SD card format (FAT32)
4. Check file: mp3/001.mp3
```

### Decoders Not Lighting
```
Problem: DMX OK but decoders dark

Solution:
1. Check DIP switch addresses (1, 31, 61, 91)
2. Check DMX chain wiring (A-B connections)
3. Check decoder power
4. Try 1 decoder first, then add more
```

### Decoders Disconnect
```
Problem: Decoders nyala terus mati

WITH ESP32 BARU: This should NOT happen!

If happens:
1. Check power supply (cukup untuk 4 decoders?)
2. Check DMX cable quality
3. Try dengan 2 decoders dulu
4. Kasih tahu saya!
```

---

## 🎉 SUCCESS CRITERIA

Setelah 17:09 menit:
- ✅ Show selesai tanpa error
- ✅ Music selesai bersamaan
- ✅ Show restart otomatis (loop)
- ✅ Semua decoders tetap stabil
- ✅ No disconnect sama sekali

**Jika semua ✅ → ESP32 BARU WORKS PERFECT!** 🎉

---

## 📞 AFTER TESTING

Kasih tahu saya:
- ✅ **Success:** "Mas, works perfect! 4 decoders stable, music OK!"
- ❌ **Problem:** "[Error message dari Serial Monitor]"

---

**UPLOAD SEKARANG!** Semoga ESP32 baru works perfect! 💪🎵
