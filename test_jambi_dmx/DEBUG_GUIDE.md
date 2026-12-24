# DEBUG GUIDE - JAMBI DMX CONNECTION

## Masalah: Decoder Tidak Nyambung ke MAX3485

Kalau decoder tidak mau nyambung, ikuti step-step ini untuk debug.

---

## STEP 1: Upload Test File Ini Dulu

### Upload ke ESP32
```
1. Buka Arduino IDE
2. File → Open → test_jambi_dmx.ino
3. Tools → Board → ESP32 Dev Module
4. Tools → Port → (pilih COM port ESP32)
5. Upload (Ctrl+U)
6. Tools → Serial Monitor (115200 baud)
```

### Yang Harus Muncul di Serial Monitor
```
========================================
TEST JAMBI DMX - 4 DECODERS
========================================

[1/3] Installing DMX driver...
✓ DMX driver installed
[2/3] Setting DMX pins...
  TX: GPIO 16
  RX: GPIO 17
✓ Pins configured
[3/3] Starting DMX task...
✓ DMX task started on Core 0

========================================
DMX READY - Testing 4 decoders
========================================
```

**Kalau muncul itu, ESP32 sudah OK. Lanjut ke STEP 2.**

---

## STEP 2: Cek Hardware DMX

### A. Cek Wiring MAX3485

**Pin ESP32 ke MAX3485:**
```
ESP32 GPIO 16 (TX) → MAX3485 DI (Data In)
ESP32 GND          → MAX3485 GND
ESP32 5V           → MAX3485 VCC
```

**MAX3485 ke Decoder:**
```
MAX3485 A → DMX A (atau DMX+) ke Decoder 1
MAX3485 B → DMX B (atau DMX-) ke Decoder 1
```

**Chain Decoder:**
```
Decoder 1 OUT → Decoder 2 IN
Decoder 2 OUT → Decoder 3 IN
Decoder 3 OUT → Decoder 4 IN
```

**PENTING:** 
- Terminator ON **hanya di Decoder 4** (paling akhir)
- Terminator OFF di Decoder 1, 2, 3

### B. Cek DIP Switch Decoder

**Decoder 1:** Address 1
```
Switch 1: ON
Switch 2-10: OFF
```

**Decoder 2:** Address 31
```
Switch 1: ON
Switch 2: ON
Switch 3: ON
Switch 4: ON
Switch 5: ON
Switch 6-10: OFF
```

**Decoder 3:** Address 61
```
Switch 1: ON
Switch 2: OFF  ← PENTING!
Switch 3: ON
Switch 4: ON
Switch 5: ON
Switch 6: ON
Switch 7-10: OFF
```

**Decoder 4:** Address 91
```
Switch 1: ON
Switch 2: ON
Switch 3: OFF  ← PENTING!
Switch 4: ON
Switch 5: ON
Switch 6: OFF
Switch 7: ON
Switch 8-10: OFF
```

---

## STEP 3: Test Per Decoder

### Test Decoder 1
1. Ketik `1` di Serial Monitor → Enter
2. **Yang harus terjadi:**
   - Decoder 1 LED indicator **SOLID ON** (tidak kedip)
   - Channel 1-5 dari Decoder 1 nyala (pompa/LED)
   - Serial Monitor: "Decoder 1 CH1-5 = 255"

### Test Decoder 2
1. Ketik `2` di Serial Monitor → Enter
2. **Yang harus terjadi:**
   - Decoder 2 LED indicator **SOLID ON**
   - Channel 1-5 dari Decoder 2 nyala
   - Serial Monitor: "Decoder 2 CH1-5 = 255"

### Test Decoder 3
1. Ketik `3` di Serial Monitor → Enter
2. **Yang harus terjadi:**
   - Decoder 3 LED indicator **SOLID ON**
   - Channel 1-5 dari Decoder 3 nyala
   - Serial Monitor: "Decoder 3 CH1-5 = 255"

### Test Decoder 4
1. Ketik `4` di Serial Monitor → Enter
2. **Yang harus terjadi:**
   - Decoder 4 LED indicator **SOLID ON**
   - Channel 1-5 dari Decoder 4 nyala
   - Serial Monitor: "Decoder 4 CH1-5 = 255"

### Test Semua Decoder Sekaligus
1. Ketik `a` di Serial Monitor → Enter
2. **Yang harus terjadi:**
   - **SEMUA 4 decoder LED ON**
   - Channel 1 dari tiap decoder nyala
   - Serial Monitor: "All decoders CH1 = 255"

### Stop
1. Ketik `s` di Serial Monitor → Enter
2. Semua channel OFF

---

## TROUBLESHOOTING

### ❌ Decoder 1 Tidak Konek (LED OFF)
**Kemungkinan:**
1. Wiring MAX3485 salah
   - Cek ESP32 GPIO 16 → MAX3485 DI
   - Cek GND dan VCC
2. Kabel DMX A/B terbalik
   - Tukar A dan B
3. MAX3485 rusak
   - Ganti MAX3485 baru

### ❌ Decoder 2,3,4 Tidak Konek (Tapi Decoder 1 OK)
**Kemungkinan:**
1. Kabel antar decoder lepas
   - Cek Decoder 1 OUT ke Decoder 2 IN
   - Cek chain sampai Decoder 4
2. Terminator salah
   - Terminator harus ON **hanya di Decoder 4**
   - OFF di Decoder 1, 2, 3
3. DIP switch salah
   - Re-check alamat decoder (1, 31, 61, 91)

### ❌ Decoder LED Kedip-Kedip (Tidak Solid)
**Kemungkinan:**
1. Sinyal DMX lemah
   - Cek kabel DMX terlalu panjang?
   - Cek terminator ON di Decoder 4
2. Grounding masih
   - Pastikan GND ESP32, MAX3485, dan decoder sama

### ❌ DMX Driver Install FAILED
**Kemungkinan:**
1. Library `esp_dmx` belum terinstall
   - Tools → Manage Libraries → Search "esp_dmx" → Install
2. ESP32 core library outdated
   - Update ESP32 core ke versi 2.0.0+

---

## Kalau Semua Test BERHASIL

Kalau test `a` (all decoders) berhasil dan **semua 4 decoder LED ON**, berarti hardware sudah OK!

### Next Step: Upload File Jambi Yang Sebenarnya

1. **Close** Serial Monitor
2. File → Open → `standalone_jambi/standalone_jambi.ino`
3. Upload ke ESP32
4. Buka Serial Monitor
5. Ketik `1` untuk start Show 1

**Seharusnya sekarang decoder akan konek dengan choreography lengkap!**

---

## Catatan Penting

### Perbedaan ESP32
- Kalau ESP32 yang kamu pakai **berbeda** dari yang sebelumnya (yang berhasil dengan lagu 20 menit), kemungkinan:
  - GPIO 16 rusak → coba ganti ke GPIO lain (update `DMX_TX_PIN`)
  - Power supply ESP32 lemah → ganti power supply

### Perbedaan Kabel
- Kalau kabel DMX yang kamu pakai **berbeda** dari sebelumnya:
  - Cek kualitas kabel (twisted pair?)
  - Cek panjang kabel (max 100m untuk DMX)
  - Cek connector DMX (XLR atau terminal block?)

### Power Supply
- Decoder butuh power terpisah dari ESP32
- Pastikan power decoder cukup (12V/24V tergantung decoder)
- GND decoder harus sama dengan GND ESP32

---

## Kesimpulan

**Kalau test file ini berhasil** → Hardware OK, lanjut upload file Jambi  
**Kalau test file ini gagal** → Ada masalah hardware, fix dulu sebelum lanjut

**MULAI DARI STEP 1 DULU!** 🔧
