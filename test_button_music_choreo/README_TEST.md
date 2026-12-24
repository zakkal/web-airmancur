# TEST: 1 BUTTON → MUSIC + CHOREOGRAPHY

## 🎯 Tujuan Test
Test apakah sistem bisa:
1. ✅ Play lagu 001.mp3 dari DFPlayer (4 menit)
2. ✅ Jalankan choreography DMX synchronized (4 menit)
3. ✅ User dengar musik dari music box
4. ✅ User lihat fountain pumps/LEDs ikut choreography

---

## 🔌 Hardware Yang Dibutuhkan

### WAJIB untuk test ini:
1. **ESP32 DevKit** ✅ (sudah ada)
2. **DFPlayer Mini** ✅ (sudah ada, sudah WORKING)
3. **MicroSD Card 4GB** ✅ (sudah ada, file 001.mp3 sudah ready)
4. **Push Button** (1×) - beli di toko elektronik (Rp 1-2k)
5. **Resistor 10kΩ** (1×) - untuk pullup button (Rp 500)
6. **Breadboard** - untuk wiring sementara (Rp 10k)
7. **Jumper wires** - male-to-male (Rp 10k per pack)

### URGENT untuk dengar musik:
8. **Audio Cable 3.5mm male-to-male** ⚠️ **BELUM ADA** (Rp 10-20k)
9. **Music Box** (bluetooth speaker dengan AUX input) ✅ (user bilang punya)
   - ATAU earphone/headphone untuk test

### NANTI untuk full system:
10. **MAX3485 DMX Module** (Rp 15k) - untuk output DMX ke fountain
11. **7× Decoder** (sudah ada di lapangan)
12. **Power Supply 5V 2A** (untuk ESP32 + DFPlayer)

---

## 📐 Wiring Diagram

```
┌─────────────────────────────────────────────────┐
│                   ESP32 DevKit                   │
│                                                  │
│  GPIO 32 ────┬──── BUTTON ──── GND             │
│              │                                   │
│              └──── 10kΩ ──── 3.3V  (pullup)    │
│                                                  │
│  GPIO 2  ────────── LED (optional status)       │
│                                                  │
│  GPIO 18 ────────── DFPlayer RX                 │
│  GPIO 19 ────────── DFPlayer TX                 │
│                                                  │
│  VIN (5V) ───────── DFPlayer VCC                │
│  GND ────────────── DFPlayer GND                │
│                                                  │
│  GPIO 16 ────────── MAX3485 DI  (DMX TX)       │
│  GPIO 17 ────────── MAX3485 RO  (DMX RX)       │
│  GPIO 4  ────────── MAX3485 DE/RE              │
│                                                  │
└─────────────────────────────────────────────────┘

DFPlayer Mini:
┌──────────────────────┐
│  VCC ← 5V            │
│  GND ← GND           │
│  RX  ← GPIO 18       │
│  TX  → GPIO 19       │
│  SPK+ → (kosong)     │
│  SPK- → (kosong)     │
│  DAC_L ─┐            │
│  DAC_R ─┤            │
│  GND ───┴→ Audio Cable → Music Box AUX Input
└──────────────────────┘

Music Box (Bluetooth Speaker):
- AUX Input ← Audio Cable ← DFPlayer DAC_L/DAC_R/GND
- Speaker akan keluar suara 001.mp3
```

---

## 🔧 Cara Setup Hardware

### Step 1: Button (Push Button)
```
1. Pasang button di breadboard
2. Satu kaki button → GPIO 32
3. Kaki lainnya → GND
4. Pasang resistor 10kΩ:
   - Dari GPIO 32 → 3.3V (pullup)
   
NOTE: Code sudah pakai INPUT_PULLUP internal ESP32,
      jadi resistor external optional (tapi lebih bagus pakai)
```

### Step 2: DFPlayer (SUDAH WORKING)
```
✅ Sudah ter-wiring dan tested di test_dfplayer_only
✅ SD card 4GB sudah FAT32 dengan file 001.mp3
✅ DFPlayer RX → GPIO 18, TX → GPIO 19
✅ Power: VCC → VIN (5V), GND → GND

SKIP THIS - sudah beres!
```

### Step 3: Audio Output (URGENT!)
```
⚠️ INI YANG HARUS DI-SETUP SEKARANG!

1. Beli audio cable 3.5mm male-to-male (Rp 10-20k)
   Atau pakai earphone kabel biasa (potong satu ujung)

2. Wiring:
   DFPlayer DAC_L  ───┐
   DFPlayer DAC_R  ───┼─→ Audio Cable Left/Right
   DFPlayer GND    ───┘     (biasanya ada 3 kabel: L, R, GND)
   
   Audio Cable → Music Box AUX Input

3. Nyalakan music box
4. Set music box ke mode AUX (bukan bluetooth)
5. Volume music box set ke medium

ALTERNATIF untuk test cepat:
- Pakai earphone/headphone langsung ke DFPlayer
- DAC_L/DAC_R/GND → Earphone jack (3 pin)
```

### Step 4: DMX Output (OPTIONAL untuk test pertama)
```
Jika MAX3485 sudah ada:
- GPIO 16 → MAX3485 DI
- GPIO 17 → MAX3485 RO  
- GPIO 4 → MAX3485 DE & RE (jumper jadi satu)
- 5V → MAX3485 VCC
- GND → MAX3485 GND
- A/B → DMX cable ke decoder

Jika MAX3485 belum ada:
- Code tetap jalan, tapi DMX output ga kemana-mana
- Focus test musik dulu
```

---

## 📁 File Yang Dibutuhkan

### SD Card (SUDAH READY ✅):
```
📂 SD Card (4GB, FAT32)
   └─ 001.mp3  (file musik, duration: 4 minutes minimum)
```

### Arduino Code:
```
📂 test_button_music_choreo/
   ├─ test_button_music_choreo.ino  ← Upload file ini
   └─ README_TEST.md  ← File ini
```

---

## 🚀 Cara Upload & Test

### 1. Install Library (jika belum):
```
Arduino IDE → Tools → Manage Libraries
Search: "DFRobotDFPlayerMini" → Install
Search: "esp_dmx" → Install (by Mitch Weisbrod)
```

### 2. Upload Code:
```
1. Buka Arduino IDE
2. File → Open → test_button_music_choreo.ino
3. Tools → Board → ESP32 Dev Module
4. Tools → Port → COM72 atau COM74 (sesuai port kamu)
5. Upload (klik tombol →)
```

### 3. Buka Serial Monitor:
```
Tools → Serial Monitor
Baud Rate: 115200

Kamu akan lihat:
========================================
TEST: BUTTON → MUSIC + CHOREOGRAPHY
========================================
Hardware:
- Button: GPIO 32 (with pullup)
- DFPlayer: GPIO 18/19
- DMX: GPIO 16/17 via MAX3485
- LED: GPIO 2 (status)

✓ DMX Ready
✓ DFPlayer Ready
✓ SYSTEM READY!
Press button to start show:
  → Play 001.mp3 (4 minutes)
  → Start choreography (4 minutes)
========================================
```

### 4. PRESS BUTTON!
```
Tekan button di GPIO 32:

Yang HARUS terjadi:
✅ Serial Monitor print: "▶️ STARTING SHOW!"
✅ Serial Monitor print: "🎵 Playing: 001.mp3"
✅ LED di GPIO 2 blink setiap 0.5 detik
✅ DFPlayer LED (biru) blink cepat = sedang play
✅ **MUSIC BOX KELUAR SUARA** ← INI PALING PENTING!
✅ Serial Monitor print choreography steps:
   "[0 ms] Ch1 RGB: (0,100,255)"
   "[1000 ms] Ch2 RGB: (0,100,255)"
   "[10000 ms] Ch11 Pump: 180"
   ... dst sampai 240 detik (4 menit)
```

### 5. Test Selesai Otomatis:
```
Setelah 4 menit:
✅ Serial Monitor print: "✅ Show completed (4 minutes)"
✅ Musik stop
✅ DMX channels semua off
✅ LED GPIO 2 mati
```

---

## 🐛 Troubleshooting

### Problem 1: DFPlayer FAILED
```
Symptom: Serial print "❌ DFPlayer FAILED!"

Solution:
1. Check wiring:
   RX (DFPlayer) → GPIO 18 (ESP32)
   TX (DFPlayer) → GPIO 19 (ESP32)
   
2. Check power:
   VCC → VIN (5V, BUKAN 3.3V!)
   GND → GND
   
3. Check SD card:
   - Inserted? (metal contacts UP)
   - FAT32 format?
   - Has 001.mp3?

NOTE: Jika DFPlayer failed, code tetap jalan
      Choreography tetap running, cuma ga ada musik
```

### Problem 2: GA ADA SUARA!
```
Symptom: LED DFPlayer blink (playing) tapi ga ada suara

Solution:
⚠️ DFPlayer TIDAK PUNYA SPEAKER BUILT-IN!
   Harus pakai audio cable + music box/speaker!

1. Beli audio cable 3.5mm male-to-male (Rp 10-20k)
2. Wiring:
   DFPlayer DAC_L ─┐
   DFPlayer DAC_R ─┼→ Audio cable → Music box AUX
   DFPlayer GND ───┘

3. Music box:
   - Nyalakan
   - Set ke mode AUX (bukan bluetooth)
   - Volume up

4. Test lagi!
```

### Problem 3: Button tidak respon
```
Symptom: Tekan button, nothing happens

Solution:
1. Check wiring:
   - Button satu kaki → GPIO 32
   - Button kaki lain → GND
   - Resistor 10kΩ: GPIO 32 → 3.3V
   
2. Test button:
   - Buka Serial Monitor
   - Hold button tekan 2 detik
   - Should see "▶️ STARTING SHOW!"
   
3. Check button:
   - Pastikan button ga rusak
   - Coba button lain
```

### Problem 4: DMX tidak keluar
```
Symptom: Musik play, tapi fountain ga gerak

Cause:
- MAX3485 belum dipasang/wiring salah
- Decoder belum connected
- Power decoder off

Solution (sementara):
✅ NORMAL! Focus test musik dulu
   DMX bisa test nanti setelah:
   1. MAX3485 sudah dipasang
   2. Decoder sudah connected
   3. Power decoder ON

For now: Cek Serial Monitor saja
         Harus ada print choreography steps:
         "[0 ms] Ch1 RGB: (0,100,255)"
         Ini artinya DMX data sudah dikirim
```

---

## ✅ Kriteria SUKSES Test Ini

### MINIMAL (cukup untuk proof-of-concept):
1. ✅ Button ditekan → Serial print "STARTING SHOW"
2. ✅ DFPlayer LED blink (playing)
3. ✅ Serial Monitor print choreography steps (progress 0-100%)
4. ✅ Setelah 4 menit: "Show completed"

### IDEAL (dengan audio):
5. ✅ **MUSIC BOX KELUAR SUARA 001.mp3** ← PENTING!
6. ✅ Audio synchronized dengan choreography timing

### FULL SYSTEM (dengan DMX):
7. ✅ Fountain pumps nyala/mati sesuai choreography
8. ✅ LED RGB fountain berubah warna sesuai choreography

---

## 📊 Choreography Pattern (4 menit)

Code ini punya choreography yang simple untuk test:

```
Timeline:
0-10s    : Fade in blue LEDs (Ch1-5)
10-20s   : Start pumps (Ch11-15) speed 180
20-40s   : Color change to pink
40-60s   : Pump boost to 220
60-90s   : Wave effect yellow
90-120s  : Pumps wave (max 255 → drop 100)
120-150s : Build up purple
150-180s : Peak - all pumps max
180-210s : Slow down pumps to 150
210-240s : Finale - fade to off

Total: 240 seconds = 4 minutes
Steps: 70 choreography commands
```

Pattern ini cukup untuk test apakah:
- Timing synchronized dengan musik ✅
- DMX channels bisa dicontrol ✅
- Show bisa berjalan full 4 menit ✅

---

## 🎓 Next Steps Setelah Test Sukses

### Jika test ini SUKSES:
1. ✅ DFPlayer + audio confirmed working
2. ✅ Button trigger confirmed working
3. ✅ Choreography timing confirmed working
4. ➡️ **NEXT: Beli MAX3485 + wire DMX to decoders**
5. ➡️ **NEXT: Test DMX output ke fountain (actual hardware)**
6. ➡️ **NEXT: Expand to 7 buttons (4 music + 2 coreo + 1 stop)**
7. ➡️ **NEXT: Add Nextion touchscreen (replace buttons)**

### Hardware Shopping List (after this test):
```
Priority HIGH:
- Audio cable 3.5mm (Rp 10-20k) ⚠️ URGENT!

Priority MEDIUM:
- MAX3485 DMX module (Rp 15k)
- Resistor 120Ω terminator for DMX (Rp 500)

Priority LOW:
- Nextion 3.5" display NX4832K035 (Rp 350-450k)
- TPA3116D2 amplifier (Rp 80k) - untuk speaker outdoor
- Speaker outdoor (optional - atau pakai music box)
```

---

## 📞 Support

Jika ada error:
1. Copy paste error message ke chat
2. Photo wiring setup (jika perlu)
3. Saya akan bantu debug

Good luck! 🚀
