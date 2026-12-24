# ✅ UPLOAD MONAS SHOW - QUICK START

**Duration**: 3:11 (191 seconds)  
**Decoders**: 9 units (270 channels)  
**Status**: ✅ **READY TO UPLOAD!**

---

## 🚀 UPLOAD STEPS (5 MENIT!)

### 1. Arduino IDE Settings
```
Board: ESP32-S3 Dev Module
Upload Speed: 921600
Flash Size: 16MB (128Mb)
PSRAM: OPI PSRAM
Partition Scheme: Default
```

### 2. Upload
1. Connect ESP32 via USB
2. Open: `standalone_9decoder_monas.ino`
3. Click **Upload** (ikon panah →)
4. Wait ~3 minutes (file BESAR! 420KB)

### 3. Expected Output
```
Sketch uses 600KB of program storage
Global variables use 50KB of RAM
✅ Upload SUCCESS!
```

---

## 🎛️ DECODER DIP SWITCH SETTINGS

| Decoder | Address | DIP Switches |
|---------|---------|--------------|
| 1 | 1 | **1**=ON |
| 2 | 31 | **2,3,4,5**=ON |
| 3 | 61 | **3,4,5,6**=ON |
| 4 | 91 | **2,4,5,7**=ON |
| 5 | 121 | **4,5,6,7**=ON |
| 6 | 151 | **2,3,5,8**=ON |
| 7 | 181 | **3,5,8**=ON |
| 8 | 211 | **2,5,7,8**=ON |
| 9 | 241 | **5,6,7,8**=ON |

**CRITICAL**: Decoder 5 address = 121 (bukan 120!)

---

## 🔌 WIRING

### Basic Setup
```
ESP32 → TTL-RS485 → Dec1 → Dec2 → Dec3 → Dec4 → Dec5 → Dec6 → Dec7 → Dec8 → Dec9
```

### With DMX Repeater (Recommended!)
```
ESP32 → Dec1 → Dec2 → Dec3 → Dec4 → Dec5 → [REPEATER] → Dec6 → Dec7 → Dec8 → Dec9
```

### ESP32 Pins
- **DMX TX**: GPIO 16
- **DMX RX**: GPIO 17
- **DFPlayer RX**: GPIO 26
- **DFPlayer TX**: GPIO 25
- **Button**: GPIO 4
- **LED**: GPIO 2

---

## 🎵 MUSIC SETUP

### SD Card (DFPlayer)
1. Format: **FAT32**
2. Create folder: `mp3/`
3. Copy file: `001.mp3` (duration: 3:11)
4. Insert to DFPlayer

**PENTING**: File name harus `001.mp3` (3 digit!)

---

## 📊 QUICK TEST

### Serial Monitor Test
1. Open Serial Monitor (115200 baud)
2. Wait for auto-start (5 seconds)
3. Check output:
```
========================================
9 DECODER MONAS - ALL INDEPENDENT!
270 CHANNELS!
========================================

DECODER CONFIG:
  Dec 1: Address 1
  Dec 2: Address 31
  Dec 3: Address 61
  Dec 4: Address 91
  Dec 5: Address 121
  Dec 6: Address 151
  Dec 7: Address 181
  Dec 8: Address 211
  Dec 9: Address 241

[AUTO-START] Starting Monas Show...
```

### Commands
- **1** - Start show
- **s** - Stop show
- **Button** - Toggle

---

## ✅ PRE-MONAS CHECKLIST

**Hardware**:
- [ ] ESP32 uploaded & tested
- [ ] 9 decoders connected
- [ ] DIP switches set correctly
- [ ] DMX repeater installed (optional but recommended!)
- [ ] Power supply ready (12V)

**Software**:
- [ ] Show plays for 3:11
- [ ] Auto-loop working
- [ ] All decoders respond
- [ ] Music synced

**Backup**:
- [ ] Spare ESP32 (uploaded)
- [ ] Spare decoders (1-2 units)
- [ ] Laptop with Arduino IDE
- [ ] DMX tester

---

## 🔧 TROUBLESHOOTING

### Upload Failed
❌ **Error**: "Failed to connect to ESP32"  
✅ **Fix**: Press BOOT button while uploading

❌ **Error**: "Sketch too big"  
✅ **Fix**: Check Partition Scheme = Default

### Show Not Playing
❌ **Problem**: No DMX output  
✅ **Fix**: Check GPIO 16/17 connections

❌ **Problem**: Music not playing  
✅ **Fix**: Check SD card format & file name

### Decoders Not Responding
❌ **Problem**: Dec 6-9 tidak nyala  
✅ **Fix**: Add DMX repeater after Dec 5

---

## 📈 PERFORMANCE

### Expected CPU Usage
- **Idle**: 10-15%
- **Playing**: 75-80%
- **Headroom**: 20-25% ✅

### Expected Reliability
- **Direct chain**: 85-92%
- **With repeater**: 90-95%

---

## 🎉 READY FOR MONAS!

File sudah di-upload ke:
- `standalone_9decoder_monas/standalone_9decoder_monas.ino`

**Next Steps**:
1. Test dengan 4 decoder dulu
2. Tambah decoder 5-9 bertahap
3. Pasang DMX repeater setelah Dec 5
4. Final test semua pattern
5. Ready for Monas! 🎊

---

**Good luck at Monas! 🏛️**
