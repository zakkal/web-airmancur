# JAMBI FOUNTAIN - 2 DECODERS - UPLOAD GUIDE

## ✅ WHAT YOU HAVE NOW

**Hardware:**
- 1 ESP32 dengan MAX3485 (TTL-RS485 red PCB)
- 2 Decoders
- DFPlayer Mini dengan SD card
- Button GPIO 4

**Software:**
- `standalone_jambi_2decoder.ino` - FULL 17 MENIT dengan MUSIC!

---

## 📌 HARDWARE SETUP

### DIP Switch Configuration

**Decoder 1 (Grup A):**
```
Address: 1
DIP Switch: [1] = ON, [2-10] = OFF
DMX Channels: 1-30
```

**Decoder 2 (Grup B):**
```
Address: 31  
DIP Switch: [1,2,3,4,5] = ON, [6-10] = OFF
DMX Channels: 31-60
```

### Wiring

**ESP32 to MAX3485 (TTL-RS485 Module):**
```
ESP32 GPIO 16 → MAX3485 DI (TX)
ESP32 GPIO 17 → MAX3485 RO (RX)
ESP32 GND → MAX3485 GND
ESP32 5V → MAX3485 VCC
```

**MAX3485 to Decoders:**
```
MAX3485 A → Decoder DMX+ (A)
MAX3485 B → Decoder DMX- (B)
```

**DMX Chain:**
```
ESP32 → MAX3485 → Decoder 1 → Decoder 2
```

**DFPlayer Mini:**
```
ESP32 GPIO 26 → DFPlayer RX
ESP32 GPIO 25 → DFPlayer TX
ESP32 5V → DFPlayer VCC
ESP32 GND → DFPlayer GND
DFPlayer Speaker+ → Speaker+
DFPlayer Speaker- → Speaker-
```

**Button:**
```
GPIO 4 → Button → GND
(Button untuk start/stop show)
```

---

## 🎵 SD CARD SETUP

1. Format SD card sebagai FAT32
2. Buat folder: `mp3`
3. Copy file music ke SD card dengan nama: `001.mp3`
4. Music duration HARUS 17:09 (1029 seconds)
5. Insert SD card ke DFPlayer

**File structure di SD card:**
```
SD Card/
└── mp3/
    └── 001.mp3  (17 menit 9 detik)
```

---

## 🚀 UPLOAD CODE

### Step 1: Open Arduino IDE

1. File → Open → `standalone_jambi_2decoder.ino`

### Step 2: Configure Board

```
Board: "ESP32 Dev Module"
Upload Speed: 115200
CPU Frequency: 240MHz
Flash Frequency: 80MHz
Flash Mode: QIO
Flash Size: 4MB
Partition Scheme: Default
Core Debug Level: None
```

### Step 3: Select Port

Tools → Port → (pilih COM port ESP32 kamu)

### Step 4: Upload

1. Click **Upload** button
2. Tunggu sampai muncul **"Connecting....."**
3. **HOLD BOOT BUTTON** di ESP32
4. Tunggu sampai upload selesai (100%)
5. Release BOOT button
6. Done!

---

## ✅ TESTING

### Auto-Start
- Setelah upload, ESP32 akan **auto-start show** setelah 5 detik
- Kamu bisa cancel dengan ketik `s` di Serial Monitor

### Serial Monitor
1. Tools → Serial Monitor
2. Set baud rate: **115200**
3. Lihat status:
   ```
   ========================================
   JAMBI FOUNTAIN - 2 DECODERS - 17 MENIT!
   TESTING VERSION - LOOP FOREVER!
   ========================================
   
   Setting up DMX...
     TX: GPIO 16
     Decoders: 2 (60 channels)
   OK DMX Ready
   
   Setting up DFPlayer...
     RX: GPIO 26, TX: GPIO 25
   OK DFPlayer Ready
   
   ========================================
   READY!
   Commands:
     1 = Show 1 (001.mp3, 17:09, loop)
     s = Stop
     BUTTON = Start/Stop Show 1
   ========================================
   
   [AUTO-START] Starting show in 5 seconds...
   
   ========================================
   STARTING SHOW 1!
   Duration: 17:09 (1029 seconds)
   Mode: LOOP FOREVER (tidak berhenti)
   ========================================
   
   Music: 001.mp3 (17:09)
   
   [DMX] Active: 15/60 | Dec1-CH1=255 Dec2-CH1=180 | Step 45/2167
   ```

### Commands
- **Press `1`** = Start show
- **Press `s`** = Stop show
- **Press BUTTON (GPIO 4)** = Start/Stop toggle

---

## 🎯 WHAT TO EXPECT

### ✅ SUCCESS Indicators
1. **LED on ESP32** berkedip setiap 500ms saat playing
2. **Serial Monitor** menunjukkan DMX status setiap 1 detik
3. **Decoder 1 dan 2** nyala dengan patterns yang rame
4. **Music** playing dari DFPlayer (001.mp3)
5. **Show loops** setelah 17:09, kemudian restart otomatis

### ❌ Troubleshooting

**Problem: Decoder tidak nyala**
- Check wiring MAX3485 to decoder (A and B)
- Check DIP switch address (Dec1=1, Dec2=31)
- Check DMX cable chain (Dec1 → Dec2)
- Check power decoders

**Problem: Music tidak playing**
- Check SD card format (FAT32)
- Check file name (harus `001.mp3` di folder `mp3/`)
- Check DFPlayer wiring (RX=26, TX=25)
- Check DFPlayer power (5V, GND)

**Problem: Decoder disconnect/signal hilang**
- Ini NORMAL untuk 4 decoders dengan 1 ESP32
- Dengan 2 decoders harusnya **STABLE**
- Jika masih hilang, check cable quality dan connection

**Problem: Upload failed "Connecting....."**
- **HOLD BOOT button** saat upload
- Release setelah "Writing at..." muncul
- Try different USB cable
- Try different USB port

---

## 📊 FEATURES

### Choreography
- **2167 steps** (full 17 menit 9 detik)
- **6 different patterns** dengan variasi:
  1. Wave (bergelombang)
  2. Chase (kejar-kejaran)
  3. Fade (naik turun smooth)
  4. Random positions
  5. Symmetric patterns
  6. Dynamic combinations
- **Speed biasa** (tidak terlalu cepat, tidak terlalu lambat)
- **Rame** (banyak pump nyala bersamaan)

### Looping
- Show akan **loop forever** (tidak berhenti)
- Setelah 17:09, otomatis restart dari awal
- Music juga restart bersamaan
- Smooth transition saat loop

### Control
- **Button GPIO 4** untuk start/stop
- **Serial commands** (`1` = start, `s` = stop)
- **Auto-start** 5 detik setelah power on

---

## 🔄 NEXT STEPS

Setelah testing berhasil dengan 2 decoders:

### Option A: Continue dengan 2 Decoders
Jika 2 decoders sudah cukup, **DONE!** Pakai code ini terus.

### Option B: Upgrade ke 4 Decoders (2 ESP32)
Jika mau 4 decoders, **beli ESP32 kedua**, lalu saya buatkan:

1. **ESP32-A (Master)**
   - Handle Decoder 1+2
   - DFPlayer untuk music
   - ESP-NOW transmit

2. **ESP32-B (Slave)**
   - Handle Decoder 3+4 (mirror Dec1+2)
   - ESP-NOW receive
   - Follow Master

**Cost:** 50-70rb untuk 1 ESP32 tambahan

---

## 📝 TESTING CHECKLIST

Setelah upload, cek satu-satu:

- [ ] ESP32 power on, LED berkedip
- [ ] Serial Monitor menunjukkan "READY!"
- [ ] DFPlayer detected (OK DFPlayer Ready)
- [ ] DMX signal detected (OK DMX Ready)
- [ ] Show auto-start setelah 5 detik
- [ ] Music playing (001.mp3)
- [ ] Decoder 1 nyala dengan pattern
- [ ] Decoder 2 nyala dengan pattern (berbeda dari Dec1)
- [ ] Show running 17:09 menit
- [ ] Show loop restart otomatis setelah selesai
- [ ] Music restart bersamaan dengan show loop
- [ ] Button GPIO 4 bisa start/stop
- [ ] Serial command `s` bisa stop show
- [ ] No decoder disconnect selama running

---

## 🎉 SUCCESS!

Jika semua checklist di atas ✅, berarti **HARDWARE OK** dan siap untuk:
1. Continue dengan 2 decoders, atau
2. Upgrade ke 4 decoders dengan 2 ESP32 setup

**Kabari saya hasil testing ya!** 👍
