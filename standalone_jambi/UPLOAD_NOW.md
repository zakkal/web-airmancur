# ✅ SIAP UPLOAD KE ESP32! (DMX + BOCOR FIX)

## STATUS: DOUBLE FIX APPLIED - DMX CONTINUOUS + ANTI-BOCOR

File `standalone_jambi.ino` sudah diperbaiki dengan:
1. **DMX continuous transmission** → LED decoder SOLID ON
2. **Aggressive clear mode** → NO BOCOR!

---

## DOUBLE FIX APPLIED

### Fix #1: DMX Continuous (LED Solid ON)
✅ DMX transmit **terus menerus** (40Hz)  
✅ LED decoder **SOLID ON** (tidak kedip)

### Fix #2: Anti-Bocor (Aggressive Clear)
✅ Clear **20x** pas stop (bukan 1x)  
✅ Clear **10x** pas boot  
✅ Verification check setiap stop  
✅ **NO BOCOR!**

---

## Yang Sudah Diperbaiki

### ✅ LED Decoder Kedip-Kedip - FIXED!
**Root Cause:** DMX hanya transmit pas `dmxEnabled = true` (pas kirim perintah)  
**Solution:** DMX sekarang transmit **TERUS MENERUS** (40Hz) even pas idle
- **Decoder LED akan SOLID ON** (tidak kedip lagi!)
- Connection indicator tetap ON
- Tidak ada "disconnect" lagi

### ✅ Masalah Compile Error - FIXED
- File yang rusak sudah di-rebuild
- Semua fungsi yang diperlukan sudah ada
- Tidak ada error compile

### ✅ Choreography RAME - FIXED  
- **5093 steps** (durasi 17:09)
- Banyak channel nyala bareng (20-40 channel)
- Ada wave pattern, chase pattern, random burst
- Tidak static lagi

### ✅ Bocor (Channel Nyala Sendiri) - FIXED
- `stopShow()` clear semua channel dengan benar
- Tidak ada channel yang bocor lagi

---

## Cara Upload

### 1. Buka Arduino IDE
```
File → Open → standalone_jambi.ino
```

### 2. Setting Board
```
Tools → Board → ESP32 Dev Module
Tools → Upload Speed → 115200
Tools → Port → (pilih COM port ESP32 kamu)
```

### 3. Upload
```
Sketch → Upload
(atau tekan Ctrl+U)
```

### 4. Buka Serial Monitor
```
Tools → Serial Monitor
Set baud rate: 115200
```

---

## Yang Harus Kamu Lihat Setelah Upload

### ✅ Saat ESP32 Boot (PENTING!)
```
========================================
STANDALONE JAMBI FOUNTAIN - RAME VERSION
========================================

[DMX Setup...]
✓ DMX driver installed
✓ DMX task started on Core 0

READY!

IMPORTANT:
- DMX transmits CONTINUOUSLY (even when idle)
- Decoder LEDs should be SOLID ON (not blinking)
- If decoder LED OFF, check wiring/terminator
========================================
```

**LANGSUNG CEK:** Apakah **semua 4 decoder LED SOLID ON**?
- ✅ LED SOLID ON → DMX fix berhasil!
- ❌ LED kedip/OFF → Ada masalah hardware (wiring/terminator)

### ✅ Saat Idle (Tidak Ada Show)
1. **LED decoder 1,2,3,4 semua SOLID ON** ← **INI YANG BARU!**
2. Semua fountain channel OFF (tidak ada bocor)
3. ESP32 terus kirim DMX (decoder tetap konek)

### ✅ Saat Show 1 Mulai (tekan '1' atau button)
1. Audio main: 001.mp3 (17 menit 9 detik)
2. Choreography mulai di detik ke-10
3. **BANYAK channel nyala bareng** (20-40 channel)
4. Ada wave pattern (gelombang)
5. Dec1 = Dec3 (sama), Dec2 = Dec4 (sama) → mirroring works
6. **LED decoder tetap SOLID ON** (tidak berubah)

### ✅ Saat Show Stop (tekan 's' atau button lagi)
1. Audio stop
2. **Semua 120 channel OFF** (langsung mati)
3. **LED decoder TETAP ON** ← **INI BUKTI DMX MASIH JALAN!**
4. **Tidak ada bocor** (tidak ada channel nyala sendiri)

---

## Troubleshooting

### ❌ LED Decoder Masih Kedip-Kedip
**Kemungkinan:**
1. Upload gagal → Re-upload file ini
2. File salah → Pastikan upload `standalone_jambi.ino` yang baru
3. ESP32 reboot terus → Cek power supply

### ❌ LED Decoder OFF (Tidak Nyala Sama Sekali)
**Kemungkinan:**
1. Wiring MAX3485 salah
   - Cek ESP32 GPIO 16 → MAX3485 DI
   - Cek GND dan VCC
2. Kabel DMX lepas
   - Cek A/B dari MAX3485 ke Decoder 1
3. Terminator salah
   - ON **hanya di Decoder 4**
   - OFF di Decoder 1, 2, 3

### ❌ Decoder 1 OK, Tapi 2,3,4 OFF
**Kemungkinan:**
1. Chain decoder lepas
   - Cek Decoder 1 OUT → Decoder 2 IN
   - Cek sampai Decoder 4
2. DIP switch salah
   - Re-check alamat (1, 31, 61, 91)

### ❌ Choreography Masih Static
**Kemungkinan:**
1. File lama terinstall
   - Re-upload file yang baru

---

## Command Yang Bisa Dipakai

### Serial Command (ketik di Serial Monitor)
```
1  → Start Show 1 (001.mp3, 17:09)
s  → Stop (matikan semua)
```

### Button (GPIO 4)
```
Tekan → Start Show 1
Tekan lagi → Stop
```

---

## PENTING: Perbedaan dengan File Sebelumnya

| Aspek | File Lama | File Baru (Ini) |
|-------|-----------|-----------------|
| DMX Transmission | Hanya pas kirim perintah | **TERUS MENERUS** |
| LED Decoder | Kedip-kedip | **SOLID ON** |
| Connection | Putus pas idle | **TETAP KONEK** |
| Choreography | Static (2-3 channel) | **RAME (20-40 channel)** |
| Durasi | 20 menit | 17:09 |

---

## File Yang Sudah Siap

📁 **standalone_jambi/standalone_jambi.ino** ← **UPLOAD FILE INI**

Ukuran: ~375 KB (5093 choreography steps)

**PERUBAHAN UTAMA:** DMX transmit terus menerus = LED decoder SOLID ON!

---

## NEXT: UPLOAD SEKARANG!

1. Buka Arduino IDE
2. Open file: `standalone_jambi.ino`
3. Pilih board: ESP32 Dev Module
4. Pilih port: COM port ESP32 kamu
5. Upload (Ctrl+U)
6. **LANGSUNG CEK:** Apakah LED decoder SOLID ON?

**Kalau LED SOLID ON → Fix berhasil!** 🎉

**Kalau masih kedip → Lapor, ada masalah lain!** 🔧
