# 🛒 SHOPPING LIST - Test Button Music + Choreography

## ⚠️ URGENT (Harus beli SEKARANG!)

### 1. Audio Cable 3.5mm Male-to-Male
- **Harga**: Rp 10.000 - 20.000
- **Beli di**: Toko elektronik, toko HP, online shop
- **Spesifikasi**: 
  - 3.5mm jack (AUX cable)
  - Male-to-male (kedua ujung male)
  - Panjang: 1-2 meter (cukup untuk test)
- **Fungsi**: DFPlayer audio output → Music box AUX input
- **Alternatif**: 
  - Pakai earphone kabel biasa (potong satu ujung)
  - Pakai speaker kecil dengan jack 3.5mm

**TANPA INI GA BISA DENGAR MUSIK!** 🔊

---

## 🔴 Priority HIGH (untuk complete test)

### 2. Push Button
- **Harga**: Rp 1.000 - 2.000 per pcs
- **Beli di**: Toko elektronik
- **Spesifikasi**: 
  - Tactile push button 6×6mm atau 12×12mm
  - 2-pin atau 4-pin (sama saja)
  - Normally Open (NO)
- **Jumlah**: 1 pcs (untuk test ini)
- **Fungsi**: Trigger play show

### 3. Resistor 10kΩ
- **Harga**: Rp 500 per pcs
- **Beli di**: Toko elektronik
- **Spesifikasi**: 
  - 1/4 Watt
  - Tolerance: 5% atau 1%
  - Color code: Brown-Black-Orange
- **Jumlah**: 1 pcs
- **Fungsi**: Pullup resistor untuk button
- **NOTE**: Code sudah pakai `INPUT_PULLUP` internal ESP32, jadi resistor ini OPTIONAL (tapi lebih bagus pakai)

### 4. Breadboard
- **Harga**: Rp 10.000 - 25.000
- **Beli di**: Toko elektronik, online shop
- **Spesifikasi**: 
  - 400 tie-points (mini) atau 830 tie-points (standard)
  - Warna: bebas
- **Jumlah**: 1 pcs
- **Fungsi**: Prototyping wiring sementara (before PCB)

### 5. Jumper Wires
- **Harga**: Rp 10.000 - 15.000 per pack (40 pcs)
- **Beli di**: Toko elektronik, online shop
- **Spesifikasi**: 
  - Male-to-male (untuk breadboard)
  - Panjang: 10-20cm
  - Warna: mixed colors (lebih bagus untuk trace wiring)
- **Jumlah**: 1 pack (40 pcs)
- **Fungsi**: Connect ESP32 ↔ button ↔ DFPlayer

---

## 🟡 Priority MEDIUM (untuk DMX output)

### 6. MAX3485 Module (TTL to RS485)
- **Harga**: Rp 15.000 - 25.000
- **Beli di**: Toko elektronik, online shop (Tokopedia/Shopee: search "MAX3485")
- **Spesifikasi**: 
  - Chip: MAX3485 atau MAX485
  - 5V power
  - 8-pin module dengan screw terminal
  - Pin: VCC, GND, DI, RO, DE, RE, A, B
- **Jumlah**: 1 pcs
- **Fungsi**: Convert ESP32 TTL signal → DMX RS485 signal

**Link Referensi:**
- Tokopedia: Search "MAX3485 module"
- Shopee: Search "RS485 MAX3485"

### 7. Resistor 120Ω (DMX Terminator)
- **Harga**: Rp 500 per pcs
- **Beli di**: Toko elektronik
- **Spesifikasi**: 
  - 1/4 Watt
  - Tolerance: 5%
  - Color code: Brown-Red-Brown
- **Jumlah**: 1 pcs
- **Fungsi**: DMX terminator (pasang di decoder terakhir)

### 8. DMX Cable XLR 3-Pin
- **Harga**: Rp 50.000 - 150.000 (tergantung panjang)
- **Beli di**: Toko lighting/audio (toko sound system)
- **Spesifikasi**: 
  - XLR 3-pin male-to-female
  - Panjang: sesuai jarak ESP32 ↔ decoder
  - Shielded cable (untuk outdoor)
- **Jumlah**: Sesuai kebutuhan (tergantung jarak)
- **Fungsi**: Transmit DMX signal dari MAX3485 ke decoders

**NOTE**: Jika decoder sudah ada di lapangan, cek cable-nya sudah ada atau belum.

---

## 🟢 Priority LOW (untuk production)

### 9. Nextion Display 3.5" Enhanced
- **Harga**: Rp 350.000 - 450.000
- **Beli di**: Online shop (Tokopedia/Shopee)
- **Spesifikasi**: 
  - Model: **NX4832K035** (3.5" Enhanced)
  - Resolution: 480×320
  - Touch: Capacitive atau Resistive
  - Interface: UART (Serial)
- **Jumlah**: 1 pcs
- **Fungsi**: Touchscreen UI (replace push buttons)

**Link Referensi:**
- Tokopedia: Search "Nextion NX4832K035"
- Shopee: Search "Nextion 3.5 enhanced"

**NOTE**: 
- Ada 2 versi: Basic vs Enhanced
- Pakai **Enhanced** (lebih banyak storage untuk UI images)
- Jika budget terbatas, bisa pakai **7 push buttons** saja (lebih murah!)

### 10. Amplifier TPA3116D2 (50W×2)
- **Harga**: Rp 80.000 - 120.000
- **Beli di**: Online shop
- **Spesifikasi**: 
  - Chip: TPA3116D2
  - Power: 50W × 2 channel (stereo)
  - Input: AUX 3.5mm
  - Output: Screw terminal untuk speaker
  - Power: DC 12-24V
- **Jumlah**: 1 pcs
- **Fungsi**: Amplify DFPlayer audio → drive outdoor speakers

**NOTE**: 
- Hanya perlu jika mau speaker outdoor besar
- Jika pakai music box, SKIP ini (music box sudah ada amplifier internal)

### 11. Speaker Outdoor
- **Harga**: Rp 100.000 - 500.000 (tergantung size/kualitas)
- **Beli di**: Toko audio/elektronik
- **Spesifikasi**: 
  - 4Ω atau 8Ω impedance
  - Power: 20-50W
  - Waterproof (IP65 atau IP67) untuk outdoor
  - Size: 4-6 inch
- **Jumlah**: 2 pcs (stereo left/right)
- **Fungsi**: Output audio untuk fountain outdoor

**NOTE**: 
- Hanya perlu jika ga pakai music box
- Music box lebih simple untuk prototyping!

### 12. Power Supply 5V 2A
- **Harga**: Rp 30.000 - 50.000
- **Beli di**: Toko elektronik, online shop
- **Spesifikasi**: 
  - Output: 5V DC 2A (minimum)
  - Input: 100-240V AC
  - Connector: Barrel jack 5.5×2.1mm atau micro USB
  - Regulated (penting!)
- **Jumlah**: 1 pcs
- **Fungsi**: Power ESP32 + DFPlayer + MAX3485

**NOTE**: 
- Untuk test, USB laptop CUKUP
- Production outdoor: pakai power supply dedicated

### 13. Enclosure Box (IP65/IP67)
- **Harga**: Rp 50.000 - 150.000 (tergantung size)
- **Beli di**: Toko elektronik, online shop
- **Spesifikasi**: 
  - Waterproof: IP65 atau IP67
  - Material: ABS plastic
  - Size: cukup untuk ESP32 + DFPlayer + MAX3485 + Nextion
  - Transparent cover (jika pakai Nextion display)
- **Jumlah**: 1 pcs
- **Fungsi**: Protect electronics dari air/debu (outdoor)

---

## 📊 Budget Estimate

### Minimal Test (URGENT):
```
1. Audio cable 3.5mm        : Rp  15.000
2. Push button              : Rp   2.000
3. Resistor 10kΩ            : Rp     500
4. Breadboard               : Rp  15.000
5. Jumper wires (40 pcs)    : Rp  12.000
                              ─────────
   TOTAL                    : Rp  44.500
```
**Dengan budget Rp 50k sudah bisa test musik + choreography!**

---

### Complete System (DMX):
```
1-5. Minimal test (above)   : Rp  44.500
6. MAX3485 module           : Rp  20.000
7. Resistor 120Ω            : Rp     500
8. DMX cable (5m)           : Rp  75.000
                              ─────────
   TOTAL                    : Rp 140.000
```
**Dengan budget Rp 150k sudah bisa test DMX ke fountain!**

---

### Full Production (dengan Nextion):
```
Complete system (above)     : Rp 140.000
9. Nextion 3.5" Enhanced    : Rp 400.000
10. Amplifier TPA3116       : Rp 100.000
11. Speaker outdoor (2 pcs) : Rp 300.000
12. Power supply 5V 2A      : Rp  40.000
13. Enclosure IP65          : Rp 100.000
                              ─────────
   TOTAL                    : Rp 1.080.000
```

**Alternatif: Pakai 7 push buttons (replace Nextion):**
```
Complete system             : Rp 140.000
Push buttons (7 pcs)        : Rp  14.000  ← WAY CHEAPER!
Music box (sudah punya)     : Rp       0
Power supply 5V 2A          : Rp  40.000
Enclosure IP65              : Rp 100.000
                              ─────────
   TOTAL                    : Rp 294.000  ← HEMAT Rp 800k!
```

---

## 🛍️ Recommended Stores (Indonesia)

### Online:
- **Tokopedia**: Search "ESP32", "MAX3485", "Nextion", "Amplifier TPA3116"
- **Shopee**: Search sama seperti Tokopedia
- **Bukalapak**: Alternatif lain

### Offline (Jakarta area):
- **Pasar Glodok** (Harco Glodok, Lindeteves)
  - Toko elektronik komputer/gadget
  - Harga relatif murah
  
- **Toko Elektronik Lokal** (di kota user)
  - Tanya "komponen Arduino" atau "modul ESP32"
  - Biasanya punya resistor, button, breadboard, jumper
  
- **Toko Sound System/Lighting**
  - Untuk DMX cable XLR 3-pin
  - Untuk speaker outdoor
  - Untuk amplifier

---

## ✅ Shopping Priority

### BELI SEKARANG (untuk test):
1. ✅ **Audio cable 3.5mm** ← PALING URGENT!
2. ✅ Push button (1 pcs)
3. ✅ Breadboard + jumper wires

**Budget: Rp 50k**  
**Goal**: Test musik + choreography berhasil

---

### BELI BERIKUTNYA (setelah test sukses):
1. ✅ MAX3485 module
2. ✅ Resistor 120Ω terminator
3. ✅ DMX cable (sesuai jarak)

**Budget: Rp 100k**  
**Goal**: DMX output ke fountain berhasil

---

### BELI TERAKHIR (production):
1. ⏳ Nextion display **ATAU** 7× push buttons (pilih salah satu)
2. ⏳ Power supply 5V 2A
3. ⏳ Enclosure IP65
4. ⏳ (Optional) Amplifier + speaker jika ga pakai music box

**Budget: Rp 300k - 1 juta (tergantung pilihan UI)**  
**Goal**: Production-ready standalone system

---

## 📞 Shopping Help

Kalau bingung beli dimana atau mau rekomendasi toko:
1. Kasih tau lokasi (kota)
2. Saya bisa carikan link Tokopedia/Shopee
3. Atau kasih rekomendasi toko offline terdekat

Good luck shopping! 🛒
