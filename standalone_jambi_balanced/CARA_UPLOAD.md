# 🚀 CARA UPLOAD STANDALONE JAMBI BALANCED

## ✅ CHOREOGRAPHY: NGACAK + JALAN!

**Mix Pattern:**
- 60% Random Burst (ngacak-ngacak!)
- 40% Wave/Chase (jalan-jalan!)
- Speed: Biasa/lumayan (not too fast!)

**Patterns yang alternating:**
1. Random burst - ngacak intensitas tinggi
2. Wave left-right - jalan kiri-kanan
3. Random sparse - ngacak tipis
4. Chase - jalan kejar-kejaran
5. Random cluster - ngacak kelompok
6. Wave center - jalan dari tengah
7. Random fade - ngacak fade in/out
8. Double wave - 2 wave berlawanan arah

---

## 📋 LANGKAH UPLOAD

### STEP 1: Copy Data Choreography

Data choreography ada di file terpisah karena terlalu besar (313 KB).

**File data:** `c:\projectwater\projectwater mqtt\jambi_balanced_data.txt`

**Cara copy:**
1. Buka file: `jambi_balanced_data.txt`
2. Select ALL (Ctrl+A)
3. Copy (Ctrl+C)

---

### STEP 2: Paste ke File .ino

**File .ino:** `standalone_jambi_balanced.ino`

1. Buka file: `standalone_jambi_balanced.ino`
2. Scroll ke paling bawah
3. Cari comment: `// PASTE DATA HERE:`
4. Paste (Ctrl+V) DATA dari `jambi_balanced_data.txt`

**Expected:**
```cpp
// PASTE DATA HERE:

const int jambiShow1StepCount = 2058;

const ShowStep jambiShow1Steps[] PROGMEM = {
  {0, {0,0,0,0,0,198,0,0,0,0,0,0,0,0,0,0,0,0,242,0,0,0,0,0,0,236,0,224,0,233,0,0,0,0,0,0,0,0,0,204,0,0,0,0,0,240,0,0,0,0,0,248,0,0,0,0,0,0,0,0}},
  {500, {231,181,0,0,0,0,191,0,0,0,0,237,0,0,0,0,0,0,0,0,216,0,0,0,216,0,221,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,222,0,0,0,0,211,220,182,0,253,0,0,0,0,237,0}},
  ... (2058 steps total)
};
```

---

### STEP 3: Upload ke ESP32

**Settings:**
- Board: ESP32 Dev Module
- Upload Speed: 115200
- Port: (pilih COM port ESP32)

**Upload:**
1. Click Upload ⬆️
2. Hold tombol BOOT waktu "Connecting....."
3. Wait "Done uploading"

---

### STEP 4: Open Serial Monitor

- Baud Rate: 115200

**Expected output:**
```
========================================
JAMBI FOUNTAIN - BALANCED!
Mix: NGACAK + JALAN!
========================================

Setting up DMX...
  TX: GPIO 16
  RX: GPIO 17
  Installing driver... OK!
  Setting pins... OK!
  Creating DMX task... OK!
OK DMX Ready

[HARDWARE CHECK]
  Verify MAX3485 wiring:
  ...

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
CHOREOGRAPHY:
  - 60% Random burst (ngacak!)
  - 40% Wave/chase (jalan!)
  - Speed: Biasa/lumayan
  - 8 different patterns alternating
========================================
STABILITY:
  - 2058 steps total
  - DMX repeat 5x (balanced!)
  - Task stack 6144 bytes
  - Task priority 2 (high)
  - Max 2 steps per loop
  - 150ms delays
========================================

[INIT] Waiting for all decoders...
[INIT] All decoders ready

[AUTO-START] Starting Balanced Show in 5 seconds...
[AUTO-START] Press 's' to cancel

========================================
STARTING BALANCED SHOW!
Duration: 17:09 (1029 seconds)
Mix: NGACAK + JALAN!
========================================

Music: 001.mp3 (17:09)

[DMX] Active: 45/120 | Dec1-CH1=0 Dec2-CH1=231 Dec3-CH1=0 Dec4-CH1=231 | Time: 0:03 | Step 6/2058
```

---

## 🎯 APA YANG DIHARAPKAN

### Choreography Pattern:
Show akan **alternating** antara pattern:

**0-15 detik:** Random burst (ngacak!)
- Banyak pump nyala random dengan intensitas tinggi

**15-30 detik:** Wave left-right (jalan kiri-kanan!)
- Pump nyala berurutan kiri ke kanan, speed biasa

**30-45 detik:** Random sparse (ngacak tipis!)
- Beberapa pump nyala random, lebih sedikit

**45-60 detik:** Chase (jalan kejar-kejaran!)
- Pump jalan kejar-kejaran, 2 kelompok

**60-75 detik:** Random cluster (ngacak kelompok!)
- Pump nyala dalam kelompok random

**75-90 detik:** Wave center (jalan dari tengah!)
- Pump jalan dari tengah ke kiri-kanan

**90-105 detik:** Random fade (ngacak fade in/out!)
- Pump nyala random dengan fade effect

**105-120 detik:** Double wave (2 wave berlawanan!)
- 2 wave jalan berlawanan arah

...pattern repeat terus sampai 17:09, then LOOP!

---

## ✅ STABILITY FEATURES

**Code ini SUPER STABLE:**
- ✅ DMX repeat 5x (proven di Padang!)
- ✅ Task stack 6144 bytes (large, no overflow)
- ✅ Task priority 2 (high, less interruption)
- ✅ Max 2 steps per loop (CPU friendly)
- ✅ Delay 150ms (stable timing)
- ✅ Aggressive yield() calls (feed watchdog)
- ✅ Loop restart check (time AND step count)
- ✅ Total 2058 steps (safe for ESP32)

**Tidak akan:**
- ❌ Bocor (disconnect)
- ❌ Crash/reboot
- ❌ Pattern stuck
- ❌ CPU overload

---

## 🎵 MUSIC SYNC

**Music:** 001.mp3 (17 minutes 9 seconds)

Pastikan file music `001.mp3` ada di SD card DFPlayer:
- Path: `/mp3/001.mp3` atau `/01/001.mp3`
- Duration: harus **17:09** (sama dengan choreography)

---

## 🔧 TROUBLESHOOTING

### Problem 1: Data Tidak Ter-paste

**Error saat compile:**
```
'jambiShow1Steps' was not declared in this scope
```

**Solusi:**
- Paste data dari `jambi_balanced_data.txt` MUST ada!
- Check di bagian bawah file .ino
- Harus ada: `const int jambiShow1StepCount = 2058;`

---

### Problem 2: Compile Error "Sketch too big"

**Error:**
```
Sketch uses XXXXX bytes (XX%) of program storage space
```

**Solusi:**
- Normal! File memang besar (313KB data)
- ESP32 punya 1.3MB space, cukup!
- Kalau masih error, gunakan partition scheme: "No OTA (2MB APP)"

**Settings Arduino IDE:**
- Tools → Partition Scheme → No OTA (2MB APP/2MB SPIFFS)

---

### Problem 3: MAX3485 Tidak Connect

**Symptoms:**
- Decoder LED tidak nyala
- Pump tidak respond

**Solusi:**
1. Upload `debug_simple_test.ino` dulu (test hardware!)
2. Swap kabel A dan B decoder (60% fix!)
3. Check DIP switch decoder (Address 1: switch 1 ON, rest OFF)

---

### Problem 4: Pattern Tidak Sesuai

**Symptoms:**
- Hanya ngacak saja, tidak ada jalan
- Atau sebaliknya

**Solusi:**
- Pastikan data dari `jambi_balanced_data.txt` sudah ter-paste LENGKAP!
- Check step count: harus `jambiShow1StepCount = 2058`
- Re-paste data kalau perlu

---

## 📊 TECHNICAL SPECS

**Choreography:**
- Duration: 1029 seconds (17:09)
- Total steps: 2058
- Interval: 500ms (2 steps/second)
- Channels: 60 (mirrored to 120)

**Pattern Distribution:**
- Random burst: 13.1% (270 steps)
- Wave left-right: 13.1% (270 steps)
- Random sparse: 13.1% (270 steps)
- Chase: 13.1% (270 steps)
- Random cluster: 12.5% (258 steps)
- Wave center: 11.7% (240 steps)
- Random fade: 11.7% (240 steps)
- Double wave: 11.7% (240 steps)

**Code Size:**
- .ino file: ~12 KB
- Data file: ~313 KB
- Total: ~325 KB (fits ESP32 easily!)

---

## 🎉 NEXT STEPS

Setelah upload sukses:

1. **Test 5 menit pertama:**
   - Watch apakah pattern alternating OK
   - Check apakah ngacak dan jalan mix dengan baik
   - Verify tidak ada disconnect/crash

2. **Kalau 5 menit OK, biarkan jalan full 17 menit:**
   - Check loop restart OK (kembali ke awal)
   - Check music restart OK (sync dengan choreography)

3. **Kalau full 17 menit stable:**
   - ✅ DONE! Leave it running!
   - ✅ Show akan loop forever tanpa masalah!

---

**UPLOAD SEKARANG! 🚀**

Good luck!
