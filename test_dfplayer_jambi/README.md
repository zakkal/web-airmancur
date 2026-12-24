# 🎵 TEST DFPLAYER - JAMBI

## ❌ Problem: Lagu tidak nyala di main code

## ✅ Solution: Test DFPlayer isolated dulu

---

## 🚀 QUICK START

### 1. Double-click file ini:
📄 **`OPEN_TEST.bat`**

### 2. Upload ke ESP32
- Hold BOOT button saat "Connecting....."
- Upload speed: 115200

### 3. Open Serial Monitor
- Ctrl+Shift+M
- Set baud: 115200
- Lihat output

### 4. Test Commands
- Press **`1`** = Play 001.mp3
- Press **`s`** = Stop
- Press **`+`** = Volume up
- Press **`-`** = Volume down

---

## 📋 EXPECTED OUTPUT

### ✅ GOOD (DFPlayer Working):
```
========================================
TEST DFPLAYER JAMBI
========================================

Setting up DFPlayer...
  RX: GPIO 26
  TX: GPIO 25

Trying to connect to DFPlayer...

✅ DFPLAYER CONNECTED!

Setting volume and EQ...
✅ Volume: 25
✅ EQ: Normal

📁 Files on SD card: 1

========================================
READY TO PLAY!
========================================

[AUTO-PLAY] Playing 001.mp3 in 3 seconds...

▶️ Playing 001.mp3
```

**Result:** Music should play! 🎵

### ❌ BAD (Connection Failed):
```
!!! DFPLAYER FAILED !!!
Possible reasons:
  1. Wiring salah (check RX/TX)
  2. DFPlayer tidak ada power
  3. SD card tidak terpasang
  4. DFPlayer rusak
```

**Action:** Read `DFPLAYER_TROUBLESHOOT.md`

### ❌ BAD (No Files):
```
📁 Files on SD card: 0

!!! NO FILES FOUND !!!
```

**Action:** Check SD card format and files

---

## 🔌 WIRING CHECKLIST

```
ESP32 GPIO 26 → DFPlayer RX
ESP32 GPIO 25 → DFPlayer TX
ESP32 5V → DFPlayer VCC
ESP32 GND → DFPlayer GND

DFPlayer SPK_1 → Speaker+
DFPlayer SPK_2 → Speaker-
```

**PENTING:** RX dan TX jangan terbalik!

---

## 💾 SD CARD CHECKLIST

### Format
- ✅ File system: FAT32 (NOT exFAT!)
- ✅ Allocation: Default

### Structure
```
SD Card/
└── mp3/           ← lowercase!
    └── 001.mp3    ← 17:09 music
```

### File Name
- ✅ MUST be: `001.mp3`
- ❌ NOT: `1.mp3`, `song.mp3`, `jambi.mp3`

---

## 📞 AFTER TESTING

### ✅ If Music Plays
Kasih tahu saya:
"Mas, test DFPlayer works! Music playing OK!"

→ Kita integrate back ke main code

### ❌ If Failed
Kasih tahu saya:
- Serial Monitor output (copy paste)
- Which step failed

→ Read: `DFPLAYER_TROUBLESHOOT.md` untuk detail troubleshooting

---

## 📚 FILES

- 📄 `test_dfplayer_jambi.ino` - Test code
- 📄 `DFPLAYER_TROUBLESHOOT.md` - Detailed troubleshooting guide
- 📄 `OPEN_TEST.bat` - Quick launcher
- 📄 `README.md` - This file

---

## 🎯 WHY THIS TEST?

Main code (`standalone_jambi_2decoder.ino`) tidak nyala music bisa karena:

1. **Wiring issue** - RX/TX terbalik
2. **SD card issue** - Format salah atau file name salah
3. **Power issue** - DFPlayer tidak cukup power
4. **Hardware issue** - DFPlayer rusak

Test code ini akan **isolate problem** supaya kita tahu exactly apa masalahnya.

---

**Let's test!** 🚀
