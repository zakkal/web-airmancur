# 🚀 UPLOAD SEKARANG - 4 DECODER FULL

## ⚡ Quick Upload Guide

### 1️⃣ Arduino IDE Settings

```
Board: ESP32S3 Dev Module
Upload Speed: 115200
CPU Frequency: 240MHz
Flash Mode: QIO
Flash Size: 16MB (3MB APP/9.9MB FATFS)
Partition Scheme: 16M Flash (3MB APP/9.9MB FATFS)
PSRAM: Enabled
```

### 2️⃣ Install Libraries (Kalau belum)

**Tools → Manage Libraries → Install:**
- `esp_dmx` (by mitch weisbrod)
- `DFRobotDFPlayerMini`

### 3️⃣ Select COM Port

**Windows:**
```
Tools → Port → COM? (check Device Manager)
```

**Check COM Port:**
```bash
CHECK_COM_PORT.bat
```

### 4️⃣ Upload!

1. Click **Upload** button (→)
2. Tunggu compilation (bisa 1-2 menit, file besar!)
3. Kalau error "not in download mode":
   - Hold **BOOT button** di ESP32
   - Keep holding sambil click Upload
   - Release setelah "Connecting..."

### 5️⃣ Open Serial Monitor

```
Tools → Serial Monitor
Baud Rate: 115200
```

## ✅ Expected Output

Setelah upload berhasil dan ESP32 reboot:

```
========================================
4 DECODER FULL - NO MIRROR!
ALL 120 CHANNELS INDEPENDENT!
========================================

Setting up DMX...
  TX: GPIO 16
  RX: GPIO 17
  Installing driver... OK!
  Setting pins... OK!
  Creating DMX task... OK!
OK DMX Ready

Setting up DFPlayer...
  RX: GPIO 26, TX: GPIO 25
OK DFPlayer Ready

========================================
READY!
Commands:
  1 = Show 1 (001.mp3, 3:00)
  s = Stop
  BUTTON = Start/Stop Show 1
========================================
DECODER CONFIG:
  Dec 1: Address 1 (DIP: 1=ON)
  Dec 2: Address 31 (DIP: 1,2,3,4,5=ON)
  Dec 3: Address 61 (DIP: 1,3,4,5,6=ON)
  Dec 4: Address 91 (DIP: 1,2,4,5,7=ON)
========================================
PATTERNS:
  - Wave kiri-kanan (semua decoder)
  - Random burst per decoder
  - Chase spiral (Dec 1→4)
  - Cross diagonal pattern
  - Center expansion
  - Alternating groups
  - Double wave (bidirectional)
========================================

[INIT] Waiting for all decoders...
[INIT] All decoders ready

[AUTO-START] Starting 4 Decoder Full Show in 5 seconds...
[AUTO-START] Press 's' to cancel
```

## 🎮 Test Commands

### Start Show
Ketik di Serial Monitor:
```
1
```

Atau press **button** di GPIO 4

### Stop Show
Ketik:
```
s
```

## 📊 Monitor DMX Output

Setelah show running, kamu akan lihat:
```
[DMX] Active: 85/120 | Dec1-CH1=255 Dec2-CH1=180 Dec3-CH1=120 Dec4-CH1=200 | Time: 1:23 | Step 278/600
```

**Artinya:**
- `Active: 85/120` = 85 dari 120 channel nyala
- `Dec1-CH1=255` = Decoder 1 channel 1 nilai 255
- `Dec2-CH1=180` = Decoder 2 channel 1 nilai 180
- `Dec3-CH1=120` = Decoder 3 channel 1 nilai 120
- `Dec4-CH1=200` = Decoder 4 channel 1 nilai 200
- `Time: 1:23` = 1 menit 23 detik elapsed
- `Step 278/600` = Step 278 dari 600 steps

## 🔧 Set DIP Switches

**BEFORE testing dengan decoder, set DIP switches dulu!**

### Decoder 1 (Address 1)
```
Switch:  1  2  3  4  5  6  7  8
         ▼  ▲  ▲  ▲  ▲  ▲  ▲  ▲
         ON OFF OFF OFF OFF OFF OFF OFF
```

### Decoder 2 (Address 31)
```
Switch:  1  2  3  4  5  6  7  8
         ▼  ▼  ▼  ▼  ▼  ▲  ▲  ▲
         ON ON ON ON ON OFF OFF OFF
```

### Decoder 3 (Address 61)
```
Switch:  1  2  3  4  5  6  7  8
         ▼  ▲  ▼  ▼  ▼  ▼  ▲  ▲
         ON OFF ON ON ON ON OFF OFF
```

### Decoder 4 (Address 91)
```
Switch:  1  2  3  4  5  6  7  8
         ▼  ▼  ▲  ▼  ▼  ▲  ▼  ▲
         ON ON OFF ON ON OFF ON OFF
```

## 🔌 Wiring Check

### ESP32 to TTL-RS485
```
ESP32 GPIO 16 → TTL-RS485 TX
ESP32 GPIO 17 → TTL-RS485 RX
ESP32 3V3     → TTL-RS485 VCC
ESP32 GND     → TTL-RS485 GND
```

### TTL-RS485 to Decoders (Direct Chain)
```
TTL-RS485 A → Dec1 A → Dec2 A → Dec3 A → Dec4 A
TTL-RS485 B → Dec1 B → Dec2 B → Dec3 B → Dec4 B
```

**Kalau decoder ga respon, coba swap A/B!**

### DFPlayer (Optional untuk musik)
```
ESP32 GPIO 26 → DFPlayer TX
ESP32 GPIO 25 → DFPlayer RX
ESP32 5V      → DFPlayer VCC
ESP32 GND     → DFPlayer GND
```

**SD Card:** Copy `001.mp3` (3 minutes) ke SD card

### Button (Optional untuk start/stop)
```
ESP32 GPIO 4 → Button → GND
```

## ⚠️ Troubleshooting

### Upload Error: "Serial port not found"
**Fix:**
1. Check COM port di Device Manager
2. Install CH340 driver
3. Reconnect USB cable

### Upload Error: "Not in download mode"
**Fix:**
1. Hold **BOOT button** di ESP32
2. Click Upload
3. Keep holding until "Connecting..."
4. Release BOOT button

### Upload Error: "File too large"
**Fix:**
1. Change Partition Scheme:
   ```
   Tools → Partition Scheme → 16M Flash (3MB APP/9.9MB FATFS)
   ```

### Compilation Error: "Library not found"
**Fix:**
1. Install libraries:
   - `esp_dmx`
   - `DFRobotDFPlayerMini`
2. Restart Arduino IDE
3. Try upload again

### Decoder tidak respon
**Check:**
1. ✅ DIP switch benar?
2. ✅ Wiring A/B correct?
3. ✅ Serial Monitor shows `[DMX] Active`?
4. ✅ Decoder power ON?

Kalau Serial Monitor sudah show `[DMX] Active` tapi decoder ga respon:
- Problem bukan di ESP32
- Problem di wiring atau DIP switch decoder
- Coba swap A/B
- Coba test dengan 1 decoder dulu

## 🎯 Success Checklist

Upload berhasil kalau:
- ✅ Serial Monitor menampilkan "READY!"
- ✅ Auto-start countdown muncul (5 seconds)
- ✅ Show dimulai otomatis
- ✅ Serial Monitor menampilkan `[DMX] Active` setiap 1 detik
- ✅ Values Dec1-CH1, Dec2-CH1, Dec3-CH1, Dec4-CH1 berubah-ubah

Decoder test berhasil kalau:
- ✅ LED decoder nyala
- ✅ Pompa decoder jalan
- ✅ Pattern berbeda di tiap decoder (tidak mirror!)

## 📝 Notes

1. **File besar** (179KB choreography data)
   - Compilation bisa 1-2 menit, sabar ya!
   - Upload bisa 30-60 detik

2. **Auto-start feature**
   - Setelah boot, tunggu 5 detik, show otomatis start
   - Ketik `s` untuk cancel auto-start

3. **Show loop**
   - Show akan loop terus-menerus
   - Musik akan restart otomatis
   - Ketik `s` untuk stop

4. **Testing steps**
   - Test ESP32 dulu (Serial Monitor)
   - Kalau `[DMX] Active` sudah muncul, baru connect decoder
   - Test 1 decoder dulu, baru tambah satu-satu

## 🚀 Ready? Let's Upload!

**Current file:** `standalone_4decoder_full.ino`

1. Open di Arduino IDE
2. Set board settings (ESP32S3 Dev Module)
3. Select COM port
4. Click Upload!
5. Buka Serial Monitor (115200 baud)
6. Watch the magic happen! ✨

---

**Good luck!** 🎉

Kalau berhasil, kamu akan lihat 4 decoder jalan dengan pattern yang BERBEDA-BEDA (tidak mirror)!
