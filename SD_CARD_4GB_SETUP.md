# 💾 Setup SD Card 4GB untuk DFPlayer Mini

## ✅ SD Card 4GB - PERFECT!

SD card 4GB kamu **cocok banget** untuk DFPlayer Mini!
- ✅ Lebih dari 256MB (minimum)
- ✅ Kurang dari 32GB (maksimum)
- ✅ Cukup untuk 10-20 lagu MP3 (19 menit per lagu)

---

## 🔧 STEP 1: FORMAT SD CARD

### Windows:

1. **Masukkan SD card** ke laptop (pakai adapter microSD → SD)

2. **Buka File Explorer** (Windows + E)

3. **Klik kanan** pada drive SD card

4. **Pilih "Format"**

5. **Setting format:**
   ```
   File System: FAT32  ← WAJIB ini!
   Allocation unit size: Default
   Volume label: DFPLAYER (opsional)
   Quick Format: ✓ (centang)
   ```

6. **Klik "Start"**

7. **Warning muncul** → Klik "OK" (semua data akan dihapus!)

8. **Tunggu** selesai (1-2 menit)

9. **Klik "OK"** saat muncul "Format Complete"

---

## 🎵 STEP 2: TAMBAHKAN MP3 FILES

### Struktur File yang BENAR:

```
SD CARD (4GB - FAT32)
│
├── 001.mp3  ← Music Show 1 (19 menit)
├── 002.mp3  ← Music Show 2 (19 menit)
├── 003.mp3  ← Music Show 3 (19 menit)
└── 004.mp3  ← Music Show 4 (19 menit)
```

### ⚠️ ATURAN PENTING:

#### Nama File:
- ✅ **WAJIB**: 001.mp3, 002.mp3, 003.mp3, 004.mp3
- ✅ Harus **3 digit** + .mp3
- ❌ JANGAN: 1.mp3, track1.mp3, music.mp3, lagu1.mp3

#### Lokasi File:
- ✅ Taruh di **ROOT** SD card (langsung di drive, tidak dalam folder!)
- ❌ JANGAN taruh dalam folder/subfolder

#### Format Audio:
- ✅ **MP3** (bitrate 128kbps - 320kbps OK)
- ✅ Sample rate: **44100Hz** atau **48000Hz**
- ❌ JANGAN: WAV, FLAC, AAC, M4A (harus MP3!)

---

## 📋 STEP 3: COPY MP3 FILES

### Cara Copy File:

1. **Siapkan file MP3** di komputer (4 file musik kamu)

2. **Rename file** satu per satu:
   - File musik 1 → Rename jadi **001.mp3**
   - File musik 2 → Rename jadi **002.mp3**
   - File musik 3 → Rename jadi **003.mp3**
   - File musik 4 → Rename jadi **004.mp3**

3. **Copy file** ke SD card:
   - Select 4 file MP3 (001.mp3 - 004.mp3)
   - Klik kanan → **Copy**
   - Buka drive SD card
   - Paste **langsung di root** (tidak dalam folder!)

4. **Verify** hasil copy:
   - Buka SD card di File Explorer
   - Harus terlihat:
     ```
     E:\ (SD CARD)
     ├── 001.mp3
     ├── 002.mp3
     ├── 003.mp3
     └── 004.mp3
     ```

5. **Check file size**:
   - Setiap file ~20-30MB untuk musik 19 menit
   - Total ~80-120MB untuk 4 file

6. **Eject SD card dengan aman**:
   - Klik kanan drive SD card
   - Pilih **"Eject"**
   - Tunggu notifikasi "Safe to remove"
   - Cabut SD card dari laptop

---

## 🔌 STEP 4: MASUKKAN SD CARD KE DFPLAYER

### Cara Pasang SD Card:

1. **Cabut** SD card dari adapter (jadi microSD)

2. **Pegang DFPlayer Mini**

3. **Cari slot microSD** (di sisi DFPlayer)

4. **Orientasi yang BENAR**:
   ```
   ┌─────────────────┐
   │   DFPlayer Mini │
   │                 │
   │   [MicroSD]  ←─ Slot di sisi
   │   METAL UP!     │  Metal contacts menghadap UP
   │                 │  (ke arah chip DFPlayer)
   └─────────────────┘
   ```

5. **Push SD card** sampai bunyi "klik"

6. **LED DFPlayer** harus **blink** (berkedip) saat baca SD card

---

## ⚡ STEP 5: UPLOAD & TEST CODE

### Upload Code:

1. **Buka Arduino IDE**

2. **Open file**: `test_dfplayer_only.ino`

3. **Select Board**:
   - Tools → Board → ESP32 Arduino → **ESP32 Dev Module**

4. **Select Port**:
   - Tools → Port → **COM72** (atau COM74)

5. **Upload** (Ctrl + U atau klik tombol →)

6. **Tunggu** upload selesai:
   ```
   Connecting........_____.....
   Chip is ESP32-D0WDQ6 (revision 1)
   ...
   Hard resetting via RTS pin...
   ```

### Test DFPlayer:

1. **Buka Serial Monitor** (Ctrl + Shift + M)

2. **Set baud rate**: **115200**

3. **Lihat output**:
   ```
   ========================================
   TEST DFPLAYER MINI
   ========================================
   
   Initializing DFPlayer...
   
   ========================================
   ✓ DFPlayer READY!
   ========================================
   
   Volume: 20/30
   EQ: Normal
   MP3 files found: 4  ← HARUS MUNCUL ANGKA 4!
   
   ========================================
   COMMANDS:
   ========================================
   1 = Play track 1 (001.mp3)
   2 = Play track 2 (002.mp3)
   3 = Play track 3 (003.mp3)
   4 = Play track 4 (004.mp3)
   s = Stop
   p = Pause/Resume
   + = Volume up
   - = Volume down
   i = Info (file count, volume)
   ========================================
   
   Ready! Type command and press Enter.
   ```

4. **Test playback**:
   - Ketik **"1"** → Enter → Play 001.mp3
   - Ketik **"2"** → Enter → Play 002.mp3
   - Ketik **"s"** → Enter → Stop
   - Ketik **"+"** → Enter → Volume up
   - Ketik **"-"** → Enter → Volume down

5. **Cek audio output**:
   - Hubungkan earphone ke DFPlayer (DAC_L/DAC_R)
   - Atau hubungkan ke amplifier + speaker
   - Harus ada suara musik!

---

## 🐛 TROUBLESHOOTING

### ❌ "MP3 files found: 0" atau "MP3 files found: -1"

**Kemungkinan masalah:**
1. SD card tidak terformat FAT32 → Format ulang!
2. File MP3 tidak di root → Pindahkan ke root!
3. Nama file salah (1.mp3, bukan 001.mp3) → Rename!
4. SD card tidak masuk penuh → Push sampai "klik"!
5. Metal contacts menghadap ke bawah → Balik SD card!

**Solusi:**
1. Cabut SD card
2. Format ulang sebagai FAT32
3. Copy lagi file sebagai 001.mp3, 002.mp3, dst
4. Masukkan lagi ke DFPlayer (metal UP!)
5. Reset ESP32 (tekan tombol EN)
6. Cek Serial Monitor lagi

---

### ❌ "✗ DFPlayer FAILED!"

**Kemungkinan masalah:**
1. Wiring salah
2. DFPlayer rusak
3. SD card tidak terdetect
4. Power supply kurang

**Solusi:**
1. **Cek wiring:**
   ```
   DFPlayer → ESP32
   VCC     → VIN (5V)
   GND     → GND
   RX      → GPIO 16 (TX)
   TX      → GPIO 17 (RX)
   ```

2. **Cek power supply:**
   - Minimal **5V 2A**
   - Jika pakai USB laptop, kadang power kurang
   - Coba pakai adapter 5V 2A

3. **Cek LED DFPlayer:**
   - Harus nyala (merah)
   - Harus blink saat baca SD card
   - Jika tidak nyala → DFPlayer rusak atau power kurang

4. **Cek SD card:**
   - Coba SD card lain
   - Format ulang FAT32
   - Pastikan 256MB - 32GB

---

### ❌ No Audio Output

**Kemungkinan masalah:**
1. Speaker tidak connect
2. Volume terlalu kecil
3. File MP3 corrupt
4. DFPlayer rusak

**Solusi:**
1. **Cek koneksi speaker:**
   - Earphone → DAC_L, DAC_R, GND
   - Amplifier → DAC_L, DAC_R, GND

2. **Naikan volume:**
   - Ketik **"+"** di Serial Monitor (10-20x)
   - Volume max = 30

3. **Test file MP3 lain:**
   - Copy MP3 yang pasti bisa diplay (test di laptop dulu)
   - Rename sebagai 001.mp3
   - Coba play lagi

4. **Cek DFPlayer:**
   - LED blink saat play? (artinya baca file)
   - Jika tidak → DFPlayer rusak

---

### ❌ "File index out of range"

**Masalah:** Ketik angka file yang tidak ada (contoh: ketik "5" tapi hanya ada 001-004.mp3)

**Solusi:** Ketik angka 1-4 saja (sesuai jumlah file MP3)

---

### ❌ Audio Choppy / Patah-patah

**Kemungkinan masalah:**
1. SD card lambat (bad quality)
2. Bitrate MP3 terlalu tinggi (>320kbps)
3. Power supply tidak stabil

**Solusi:**
1. **Ganti SD card** (pakai brand bagus: SanDisk, Samsung)
2. **Konversi MP3** ke bitrate lebih rendah:
   - 128kbps - 192kbps (ideal untuk DFPlayer)
   - Gunakan Audacity atau online converter
3. **Pakai power supply 5V 2A** (jangan USB laptop)

---

## ✅ CHECKLIST SETUP

Pastikan semua step ini sudah:

- [ ] SD card 4GB diformat sebagai **FAT32**
- [ ] File MP3 di-rename sebagai **001.mp3, 002.mp3, 003.mp3, 004.mp3**
- [ ] File MP3 ditaruh di **root** SD card (tidak dalam folder)
- [ ] SD card dimasukkan ke DFPlayer (metal contacts **UP**)
- [ ] SD card sudah "klik" (masuk penuh)
- [ ] Wiring DFPlayer ke ESP32 sudah benar
- [ ] Code `test_dfplayer_only.ino` sudah di-upload
- [ ] Serial Monitor menunjukkan "MP3 files found: 4"
- [ ] Test play musik (ketik "1") → ada audio output
- [ ] Volume bisa diatur (ketik "+" atau "-")

Jika semua ✅ → **LANJUT KE SISTEM STANDALONE LENGKAP!**

---

## 🚀 NEXT STEPS

Setelah DFPlayer OK:

1. **Wire full system:**
   - ESP32 + DFPlayer + DMX (MAX3485) + Nextion/buttons

2. **Upload main code:**
   - `esp32_standalone_fountain.ino`

3. **Test 7 shows:**
   - 4 music shows (dengan audio)
   - 2 choreography shows (tanpa audio)
   - 1 stop button

4. **Connect to fountain:**
   - DMX → 7 Decoders → 210 channels
   - Test full choreography dengan musik

---

## 📄 FILES TERKAIT

- `test_dfplayer_only.ino` - Testing code (compile fixed!)
- `esp32_standalone_fountain.ino` - Main standalone code
- `STANDALONE_INSTALLATION_GUIDE.md` - Panduan lengkap
- `WIRING_DIAGRAM_STANDALONE.md` - Wiring reference
- `TROUBLESHOOTING_GUIDE.md` - Debug guide

---

**Version:** 1.0.0  
**Date:** November 2026  
**Status:** Ready to test with 4GB SD card!
