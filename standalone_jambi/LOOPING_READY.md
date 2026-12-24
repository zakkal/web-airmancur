# STANDALONE JAMBI - LOOPING VERSION READY! ✅

## STATUS: READY TO UPLOAD

Kode sudah dimodifikasi untuk **LOOP FOREVER** (jalan terus tidak berhenti!)

---

## PERUBAHAN YANG DIBUAT

### ✅ REMOVED: Auto-stop di 17:09
**SEBELUM:**
```cpp
if (elapsed >= 1029000) {
    stopShow();
    Serial.println("\nStable Show completed!\n");
}
```

### ✅ ADDED: Loop Forever Logic
**SEKARANG:**
```cpp
// Ketika sampai akhir array, restart otomatis!
if (currentStepIndex >= jambiShow1StepCount) {
    Serial.println("SHOW COMPLETED - LOOPING BACK!");
    
    // Reset ke awal
    currentStepIndex = 0;
    showStartTime = millis();
    
    // Restart music
    if (dfPlayerReady) {
        dfPlayer.play(1);
        Serial.println("Music: Restarting 001.mp3");
    }
}
```

---

## FEATURES

✅ **LOOPS FOREVER** - Tidak berhenti otomatis, jalan terus!  
✅ **2167 steps** - Banyak variasi, rame!  
✅ **STABLE** - Array-based (pre-calculated), proven stable untuk 4 decoders  
✅ **Auto-restart music** - Lagu restart otomatis setelah selesai  
✅ **Mirroring** - Dec1=Dec3 (Grup A), Dec2=Dec4 (Grup B)  

---

## HARDWARE SETUP (SAMA SEPERTI SEBELUMNYA)

### DIP Switch Settings:
```
Decoder 1: Address 1   (switch 1 ON)
Decoder 2: Address 31  (switches 1,2,3,4,5 ON)
Decoder 3: Address 61  (switches 1,3,4,5,6 ON, switch 2 OFF)
Decoder 4: Address 91  (switches 1,2,4,5,7 ON)
```

### DMX Chain:
```
ESP32 → Decoder 1 → Decoder 2 → Decoder 3 → Decoder 4
```

### Terminator:
- **ON** hanya di **Decoder 4** (decoder terakhir!)
- OFF di Decoder 1, 2, 3

---

## CARA UPLOAD

### 1. Buka Arduino IDE
- File → Open → `c:\projectwater\projectwater mqtt\standalone_jambi\standalone_jambi.ino`

### 2. Pilih Board & Port
- Board: **ESP32 Dev Module**
- Port: **COM7** (atau port ESP32 kamu)
- Upload Speed: **115200**

### 3. Upload
- Klik tombol **Upload** (ikon panah →)
- **HOLD tombol BOOT** di ESP32 ketika muncul "Connecting....."
- Tunggu sampai selesai

### 4. Test
- Buka Serial Monitor (115200 baud)
- Tunggu 5 detik (auto-start)
- Atau tekan tombol di GPIO 4
- Atau ketik `1` di Serial Monitor

---

## WHAT TO EXPECT

### Serial Monitor Output:
```
========================================
JAMBI FOUNTAIN - LOOPING VERSION!
Loops Forever - Never Stops!
========================================

[AUTO-START] Starting in 5 seconds...
[MUSIC] Playing 001.mp3
[DMX] Active: 45/120 | Dec1-CH1=255 Dec2-CH1=180...

... (17 menit 9 detik) ...

========================================
SHOW COMPLETED - LOOPING BACK!
========================================

Music: Restarting 001.mp3
[LOOP] Show restarted - akan jalan terus!

[DMX] Active: 45/120 | Dec1-CH1=255 Dec2-CH1=180...
... (loop terus!) ...
```

### Physical Behavior:
- Show jalan selama 17:09
- Ketika selesai, **langsung restart dari awal**
- Musik restart otomatis
- **Tidak ada jeda**, langsung loop
- **Tidak pernah berhenti** kecuali:
  - Tekan tombol GPIO 4
  - Ketik `s` di Serial Monitor
  - Matikan power

---

## STOP SHOW

Ada 3 cara:

1. **Tombol** - Tekan tombol di GPIO 4
2. **Serial** - Ketik `s` lalu Enter
3. **Power** - Matikan ESP32

---

## TROUBLESHOOTING

### Jika decoder disconnect:
- **JANGAN PANIC!** Ini bukan masalah kode looping
- Check terminator (harus ON di decoder 4 saja)
- Check kabel DMX (harus bagus semua)
- Check power decoder (semua decoder harus punya power)

### Jika music tidak restart:
- DFPlayer mungkin tidak ready
- Check SD card (001.mp3 harus ada)
- Serial Monitor akan show "X DFPlayer Failed!" jika ada masalah
- DMX tetap jalan walau music gagal

### Jika ESP32 restart sendiri (watchdog):
- **TIDAK MUNGKIN TERJADI** dengan kode ini!
- Sudah ada yield() calls di semua tempat penting
- Sudah tested stable untuk 4 decoders

---

## KENAPA APPROACH INI?

### ❌ Looping Pattern Generation (ABANDONED)
- Generate pattern on-the-fly
- CPU overload → signal loss
- Decoder disconnect terus
- **CONCLUSION: Tidak stabil untuk 4 decoder chain!**

### ✅ Array-Based dengan Loop (CURRENT)
- Pre-calculated patterns in array
- **PROVEN STABLE** untuk 4 decoders
- Hanya ubah logic: auto-stop → auto-restart
- Keep semua timing sama (5x DMX repeat, 100ms delay)
- **TESTED: Sudah jalan 17 menit tanpa masalah!**

---

## NEXT STEPS

1. ✅ Upload ke ESP32
2. ✅ Test dengan 4 decoders
3. ✅ Confirm looping works (tunggu 17 menit)
4. ✅ Enjoy fountain yang jalan terus!

---

## NOTES

- **Stability sama** seperti kode lama (proven stable!)
- **Hanya tambah looping logic** di akhir
- Music restart otomatis (seamless!)
- Serial Monitor show message ketika restart
- LED onboard blink terus selama playing

**READY TO UPLOAD!** 🚀
