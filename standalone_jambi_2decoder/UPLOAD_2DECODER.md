# ✅ JAMBI 2-DECODER VERSION - READY TO UPLOAD!

## 🎯 SIMPLE & STABLE - AUTO MIRROR!

File: **standalone_jambi_2decoder.ino** (~240 KB)

---

## 🚀 WHY THIS VERSION?

### ✅ ADVANTAGES:
1. **SIMPLE!** Only 30 channels (vs 60)
2. **AUTO MIRROR!** Hardware level (Ga perlu code duplicate!)
3. **STABLE!** Less data = less CPU load = less chance disconnect
4. **EASY SETUP!** Only 2 unique addresses
5. **SMALLER FILE!** 240KB vs 409KB

### 🎪 CHOREOGRAPHY SAMA!
- ✅ Same mix: 60% ngacak + 40% jalan CEPAT!
- ✅ Same speed: 2.5x for wave effects
- ✅ Same duration: 17:09 (1029 seconds)
- ✅ Same resolution: 2572 steps
- ✅ Same looping: Forever!

---

## 🔧 HARDWARE SETUP

### DIP SWITCH SETTINGS:

**Decoder 1 & 3: Address 1**
```
Switch:  1  2  3  4  5  6  7  8  9  10
State:   ON OFF OFF OFF OFF OFF OFF OFF OFF OFF
         ↓
      TURUN (Cuma ini!)
```

**Decoder 2 & 4: Address 31**
```
Switch:  1  2  3  4  5  6  7  8  9  10
State:   ON OFF ON ON ON OFF OFF OFF OFF OFF
         ↓     ↓  ↓  ↓
       TURUN INI SEMUA
```

### WIRING:

```
ESP32 DMX TX (GPIO 16) ───→ DMX+ ───→ All 4 Decoders (daisy chain)
ESP32 DMX RX (GPIO 17) ───→ DMX- ───→ All 4 Decoders

DFPlayer RX ───→ ESP32 GPIO 26
DFPlayer TX ───→ ESP32 GPIO 25
Button      ───→ ESP32 GPIO 4
```

### HOW IT WORKS:

```
ESP32 sends:
├── DMX Channel 1-15   → Decoder 1 & 3 respond (AUTO!)
└── DMX Channel 31-45  → Decoder 2 & 4 respond (AUTO!)

Result:
✅ Decoder 1 & 3 sama persis (mirror!)
✅ Decoder 2 & 4 sama persis (mirror!)
✅ Total 4 decoders, cuma perlu 30 channels!
```

---

## 📊 COMPARISON

| Feature | 4-Decoder Code | **2-Decoder Code** |
|---------|---------------|-------------------|
| **Channels** | 60 (isi manual) | **30 (auto mirror!)** ✨ |
| **File Size** | 409 KB | **~240 KB** ✨ |
| **DMX Data** | 120 channels | **60 channels** ✨ |
| **CPU Load** | Higher | **Lower** ✨ |
| **Stability** | Good | **Better!** ✨ |
| **Setup** | 4 addresses | **2 addresses** ✨ |
| **Code Logic** | Manual copy | **Auto mirror!** ✨ |
| **Choreography** | CEPAT! | **CEPAT!** ✅ |
| **Speed** | 2.5x | **2.5x** ✅ |

**WINNER: 2-Decoder Version!** 🏆

---

## 🚀 UPLOAD INSTRUCTIONS

### 1️⃣ ERASE FLASH FIRST! (IMPORTANT!)
Arduino IDE → Tools → **"Erase All Flash Before Sketch Upload: Enabled"**

### 2️⃣ Arduino IDE Settings:
- **Board**: ESP32 Dev Module
- **Upload Speed**: 115200
- **Flash Frequency**: 80MHz
- **Partition Scheme**: Default 4MB with spiffs
- **Erase Flash**: Enabled ⭐

### 3️⃣ Upload File:
```
c:\projectwater\projectwater mqtt\standalone_jambi_2decoder\standalone_jambi_2decoder.ino
```

### 4️⃣ Set DIP Switches:
- Decoder 1 & 3: Address 1 (switch 1 ON, sisanya OFF)
- Decoder 2 & 4: Address 31 (switch 1,3,4,5 ON, sisanya OFF)

### 5️⃣ Power On & Test!
- Show auto-starts after 5 seconds
- Watch Serial Monitor (115200 baud)
- Check all 4 decoders running
- Decoder 1 = Decoder 3 ✅
- Decoder 2 = Decoder 4 ✅

---

## ✅ WHAT YOU GET

### Stability Features:
- ✅ Task stack: 10240 bytes (HUGE!)
- ✅ DMX repeat: 4x (CPU-friendly!)
- ✅ Max 2 steps per loop (conservative!)
- ✅ Loop delay: 150ms (stable!)
- ✅ DMX task delay: 30ms (breathing room!)
- ✅ Aggressive yield() everywhere!
- ✅ **LESS DATA = MORE STABLE!** 🎯

### Choreography:
- ✅ 60% Random burst (ngacak!)
- ✅ 40% Wave/chase (jalan CEPAT!)
- ✅ 2572 steps (high resolution)
- ✅ Speed: 2.5x for wave effects
- ✅ Duration: 17:09
- ✅ Loop forever!

### Hardware:
- ✅ Auto mirror (hardware level!)
- ✅ 4 decoders total
- ✅ 2 unique addresses
- ✅ Simple wiring
- ✅ Easy troubleshooting

---

## 🎬 SERIAL MONITOR OUTPUT

```
========================================
JAMBI FOUNTAIN - 2 DECODER VERSION!
Mix: NGACAK + JALAN CEPAT!
SIMPLE & STABLE!
========================================

HARDWARE SETUP:
  - Decoder 1 & 3: Address 1
  - Decoder 2 & 4: Address 31
  - AUTO MIRROR! (hardware level)
========================================

STARTING 2-DECODER SHOW!
Duration: 17:09 (1029 seconds)
Mix: NGACAK + JALAN CEPAT!
Hardware: 2 decoders, AUTO MIRROR!
========================================

Music: 001.mp3 (17:09)

[DMX] Active: 12/30 | Dec1-CH1=237 Dec2-CH1=0 | Time: 0:01 | Step 3/2572
[DMX] Active: 15/30 | Dec1-CH1=184 Dec2-CH1=221 | Time: 0:05 | Step 12/2572
...
```

---

## 🐛 TROUBLESHOOTING

### Kalau Decoder 1 & 3 TIDAK sama:
- ❌ DIP switch salah!
- ✅ Set decoder 1 & 3 ke address 1
- ✅ Cek DIP: Cuma switch 1 ON, sisanya OFF

### Kalau Decoder 2 & 4 TIDAK sama:
- ❌ DIP switch salah!
- ✅ Set decoder 2 & 4 ke address 31
- ✅ Cek DIP: Switch 1,3,4,5 ON, sisanya OFF

### Kalau masih disconnect:
1. ✅ ERASE FLASH dulu sebelum upload!
2. ✅ Check power supply (5V stable)
3. ✅ Check USB cable quality
4. ✅ Check DMX wiring

### Kalau audio ga jalan:
- ✅ Check DFPlayer wiring
- ✅ Check micro SD card (FAT32)
- ✅ File 001.mp3 ada di root folder
- ✅ DFPlayer LEDs on?

---

## 💡 TIPS

### Power On Sequence:
1. Power on decoders first
2. Wait 3 seconds
3. Power on ESP32
4. Show auto-starts!

### Testing:
1. Upload dengan erase flash enabled
2. Open Serial Monitor (115200 baud)
3. Wait for auto-start
4. Check decoder 1 & 3 sama
5. Check decoder 2 & 4 sama
6. Monitor for 5-10 minutes
7. Should be STABLE! ✅

### Production:
1. Erase flash
2. Upload 2-decoder version
3. Set DIP switches correct
4. Power on decoders → ESP32
5. Done! Runs forever! 🚀

---

## 🔄 VERSION COMPARISON

### Use 4-Decoder Version IF:
- You need independent control per decoder
- You want to test mirroring logic in code
- You're okay with larger file size

### Use 2-Decoder Version IF: (RECOMMENDED!)
- ✅ You want SIMPLE setup
- ✅ You want AUTO MIRROR (hardware)
- ✅ You want MORE STABLE (less data)
- ✅ You want SMALLER file
- ✅ **You want GA ILANG SINYAL!** 🎯

---

## ✅ SUMMARY

**2-Decoder Version = BEST CHOICE!** 🏆

**Why?**
- ✅ Simpler (30 channels vs 60)
- ✅ Smaller (240KB vs 409KB)
- ✅ Stabler (less CPU load)
- ✅ Auto mirror (hardware level!)
- ✅ Same choreography (CEPAT!)
- ✅ Easier to troubleshoot
- ✅ **GA ILANG SINYAL!** 🎯

**Hardware:**
- Decoder 1 & 3: Address 1 (DIP: switch 1 ON)
- Decoder 2 & 4: Address 31 (DIP: switch 1,3,4,5 ON)

**Upload:**
1. Erase flash: ENABLED
2. Upload: standalone_jambi_2decoder.ino
3. Power on & enjoy!

---

**Created**: 2024-12-07  
**Status**: ✅ READY TO UPLOAD  
**Recommendation**: **USE THIS VERSION!** 🚀
