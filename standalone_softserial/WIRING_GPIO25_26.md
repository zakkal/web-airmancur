# WIRING GUIDE - Software Serial Version

## 🔌 PIN CONFIGURATION

### DFPlayer Mini (PINDAH KE GPIO 25/26!)
```
ESP32 DevKit          DFPlayer Mini
─────────────────────────────────────
GPIO 26 (TX)    →    RX (Pin 2)
GPIO 25 (RX)    →    TX (Pin 3)
5V (VIN)        →    VCC (Pin 1)
GND             →    GND (Pin 7/10)
                     SPK+ (Pin 6) → Speaker +
                     SPK- (Pin 8) → Speaker -
```

### MAX3485 DMX (TETAP DI GPIO 16/17)
```
ESP32 DevKit          MAX3485
─────────────────────────────────────
GPIO 16 (TX1)   →    RXD
GPIO 17 (RX1)   →    TXD
3.3V (3V3)      →    VCC
GND             →    GND
                     A → DMX+ (ke decoder)
                     B → DMX- (ke decoder)
```

## ⚠️ PERUBAHAN PENTING

**SEBELUMNYA (GAGAL):**
- DFPlayer di GPIO 18/19 → Konflik dengan esp_dmx

**SEKARANG (HARUS BERHASIL):**
- DFPlayer di GPIO 25/26 → Software Serial (tidak pakai hardware UART)
- DMX di GPIO 16/17 → Hardware UART (esp_dmx library)

## 🔧 LANGKAH PEMASANGAN

### 1. CABUT Koneksi Lama (Jika Ada)
Cabut kabel DFPlayer dari GPIO 18 dan 19

### 2. PASANG Koneksi Baru
```
DFPlayer RX  → Pindah ke GPIO 26
DFPlayer TX  → Pindah ke GPIO 25
DFPlayer VCC → Tetap di 5V
DFPlayer GND → Tetap di GND
Speaker      → Tetap di SPK+/SPK-
```

### 3. MAX3485 (TIDAK BERUBAH)
```
MAX3485 tetap di:
- GPIO 16 (TX)
- GPIO 17 (RX)
- 3.3V
- GND
```

## 📋 CHECKLIST

### Hardware
- [ ] DFPlayer RX ke GPIO 26
- [ ] DFPlayer TX ke GPIO 25
- [ ] DFPlayer VCC ke 5V (BUKAN 3.3V!)
- [ ] DFPlayer GND ke GND
- [ ] Speaker ke DFPlayer SPK+/SPK-
- [ ] MicroSD card di DFPlayer (FAT32, 001.mp3)
- [ ] MAX3485 RXD ke GPIO 16
- [ ] MAX3485 TXD ke GPIO 17
- [ ] MAX3485 VCC ke 3.3V (BUKAN 5V!)
- [ ] MAX3485 GND ke GND
- [ ] DMX cable ke MAX3485 A/B → Decoder DMX IN

### Software
- [ ] Upload standalone_softserial.ino
- [ ] Baud rate 115200
- [ ] Muncul "✓ DMX Ready"
- [ ] Muncul "✓ DFPlayer Ready (Software Serial)"
- [ ] Ketik `1` → Musik play + pompa nyala

## 🎯 KENAPA INI HARUS BEKERJA

**Masalah Sebelumnya:**
- esp_dmx library **mengambil kontrol penuh** hardware UART di ESP32
- DFPlayer (bahkan di UART2) **bentrok** dengan esp_dmx
- Hasilnya: DMX bekerja ATAU Audio bekerja, tidak bisa keduanya

**Solusi Sekarang:**
- DMX tetap pakai **hardware UART** (GPIO 16/17) → Full speed, timing akurat
- DFPlayer pakai **software serial** (GPIO 25/26) → Tidak butuh hardware UART
- **Tidak ada konflik!** Karena tidak rebutan hardware resource

## 🔍 TROUBLESHOOTING

### Musik Tidak Keluar
1. **Cek wiring:**
   - GPIO 26 → DFPlayer RX (BUKAN GPIO 18!)
   - GPIO 25 → DFPlayer TX (BUKAN GPIO 19!)
   
2. **Cek power:**
   - DFPlayer VCC harus 5V (bukan 3.3V!)
   - Cek dengan multimeter
   
3. **Cek MicroSD:**
   - Format FAT32
   - File 001.mp3 di root folder
   - Test di komputer dulu (harus bisa play)
   
4. **Cek speaker:**
   - Speaker tersambung ke SPK+/SPK-
   - Volume cukup besar (25/30)

### DMX Tidak Nyala
(Harusnya tidak terjadi karena sebelumnya DMX sudah bekerja)

1. **Cek serial monitor:**
   - Harus ada "✓ DMX Ready"
   - Harus ada "[X ms] Pump Y = 255"

2. **Cek decoder:**
   - DMX IN tersambung
   - Address = 1
   - Mode = PUMP (1 channel)

## 📊 EXPECTED OUTPUT

```
========================================
STANDALONE FOUNTAIN - SOFTWARE SERIAL
========================================
Strategy: DMX on HW UART, DFPlayer on SW Serial

Setting up DMX...
  TX: GPIO 16, RX: GPIO 17
✓ DMX Ready

Setting up DFPlayer (Software Serial)...
  RX: GPIO 25, TX: GPIO 26
✓ DFPlayer Ready (Software Serial)
  Volume: 25/30

========================================
✓ READY!
Commands:
  1 = Show (wave + music)
  s = Stop
  + = Volume up
  - = Volume down
========================================
```

Ketik `1`:
```
▶️ STARTING SHOW!
🎵 Starting music...
   Music: 001.mp3
💃 Wave: Ch1→30→1 loop

[0 ms] Pump 1 = 255 (FWD)
[100 ms] Pump 2 = 255 (FWD)
[200 ms] Pump 3 = 255 (FWD)
...
```

**Musik harus play DAN pompa harus nyala bersamaan!**

## 🚀 NEXT ACTION

1. **Pindah kabel DFPlayer** dari GPIO 18/19 ke GPIO 25/26
2. **Upload code** `standalone_softserial.ino`
3. **Test** dengan ketik `1`
4. **Report** hasilnya!
