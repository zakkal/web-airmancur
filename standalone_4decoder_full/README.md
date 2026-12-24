# 4 DECODER FULL - NON-MIRROR CHOREOGRAPHY

## 🎯 Overview
Ini adalah versi 4 decoder dengan **SEMUA 120 CHANNELS INDEPENDENT!** Tidak ada mirroring seperti Jambi.

## 📊 Specifications

### Hardware
- **ESP32**: ESP32-S3-N16R8 (Beetrona)
- **Decoders**: 4 units (30 channels each)
- **Total Channels**: 120 DMX channels
- **TTL-RS485**: Red PCB module (auto direction control)

### Choreography
- **Duration**: 3 minutes (180 seconds)
- **Steps**: 600
- **Interval**: 300ms (3.33 steps per second)
- **Patterns**: 11 different patterns alternating

## 🎨 Patterns

1. **Wave Left-Right (60 steps)** - Wave jalan dari kiri ke kanan semua decoder
2. **Random Burst (40 steps)** - Random burst per decoder
3. **Chase Spiral (60 steps)** - Chase spiral dari decoder 1 ke 4
4. **Cross Pattern (50 steps)** - Diagonal cross pattern
5. **Center Expansion (60 steps)** - Expansion dari tengah ke pinggir
6. **Alternating Groups (40 steps)** - Satu decoder at a time
7. **Double Wave (60 steps)** - Bidirectional wave
8. **Random Burst (40 steps)** - Random burst lagi
9. **Wave Left-Right (60 steps)** - Wave lagi
10. **Chase Spiral (60 steps)** - Chase spiral lagi
11. **Cross Pattern (70 steps)** - Cross finale

## 🔧 Decoder DIP Switch Configuration

| Decoder | DMX Address | Channels | DIP Switch Settings |
|---------|-------------|----------|---------------------|
| **Dec 1** | 1 | 1-30 | 1=ON |
| **Dec 2** | 31 | 31-60 | 1,2,3,4,5=ON |
| **Dec 3** | 61 | 61-90 | 1,3,4,5,6=ON |
| **Dec 4** | 91 | 91-120 | 1,2,4,5,7=ON |

### Cara Setting DIP Switch

**Decoder 1 (Address 1)**:
```
1 2 3 4 5 6 7 8
▼ ▲ ▲ ▲ ▲ ▲ ▲ ▲
```

**Decoder 2 (Address 31)**:
```
1 2 3 4 5 6 7 8
▼ ▼ ▼ ▼ ▼ ▲ ▲ ▲
```

**Decoder 3 (Address 61)**:
```
1 2 3 4 5 6 7 8
▼ ▲ ▼ ▼ ▼ ▼ ▲ ▲
```

**Decoder 4 (Address 91)**:
```
1 2 3 4 5 6 7 8
▼ ▼ ▲ ▼ ▼ ▲ ▼ ▲
```

Keterangan:
- ▼ = ON
- ▲ = OFF

## 📡 Wiring

### ESP32 to TTL-RS485 Module
```
ESP32          TTL-RS485 Module
GPIO 16 (TX) → TX (or DI)
GPIO 17 (RX) → RX (or RO)
3V3          → VCC
GND          → GND
```

### TTL-RS485 to Decoders (Direct Chain)
```
TTL-RS485    Decoder 1    Decoder 2    Decoder 3    Decoder 4
A        →   A       →    A       →    A       →    A
B        →   B       →    B       →    B       →    B
```

**CATATAN PENTING:**
- Jangan pakai splitter generik! (Crash/unstable)
- Pakai direct chain (lebih stabil berdasarkan test user)
- Kalau sinyal lemah di decoder 3-4, bisa tambah repeater DMX di tengah

## 🎵 DFPlayer Setup

```
ESP32          DFPlayer
GPIO 26 (RX) → TX
GPIO 25 (TX) → RX
5V           → VCC
GND          → GND
```

**SD Card**: Copy file `001.mp3` (3 minutes) ke SD card

## 🔴 Button

```
ESP32 GPIO 4 → Button → GND
```

Button untuk start/stop show

## 📝 Upload Instructions

1. **Install Libraries** (Arduino IDE):
   - esp_dmx (by mitch weisbrod)
   - DFRobotDFPlayerMini

2. **Board Settings**:
   - Board: "ESP32S3 Dev Module"
   - Upload Speed: 115200
   - CPU Frequency: 240MHz
   - Flash Mode: QIO
   - Flash Size: 16MB
   - Partition Scheme: "16M Flash (3M APP/9.9MB FATFS)"
   - PSRAM: Enabled

3. **Select COM Port**:
   - Cek dengan Device Manager atau pakai `CHECK_COM_PORT.bat`
   - Pilih COM port yang benar di Arduino IDE

4. **Upload**:
   - Klik tombol Upload
   - Kalau error "not in download mode", hold tombol BOOT sambil colok USB

## 🎮 Commands

### Serial Monitor (115200 baud)
- `1` = Start Show 1
- `s` = Stop Show

### Hardware Button
- Press = Start/Stop toggle

### Auto-Start
- Otomatis start setelah 5 detik boot
- Press `s` untuk cancel auto-start

## 📊 Serial Monitor Output

```
[DMX] Active: 85/120 | Dec1-CH1=255 Dec2-CH1=180 Dec3-CH1=120 Dec4-CH1=200 | Time: 1:23 | Step 278/600
```

Keterangan:
- **Active**: Jumlah channel yang nyala
- **Dec1-CH1**: Nilai channel 1 decoder 1
- **Dec2-CH1**: Nilai channel 1 decoder 2
- **Dec3-CH1**: Nilai channel 1 decoder 3
- **Dec4-CH1**: Nilai channel 1 decoder 4
- **Time**: Waktu elapsed
- **Step**: Step saat ini dari total steps

## ⚙️ Technical Details

### Memory Usage
- **Program**: ~263KB (20% of 1.3MB)
- **RAM**: ~21KB (6% of 327KB)
- **Task Stack**: 10240 bytes (extra large untuk 120 channels)

### DMX Settings
- **Repeat**: 4x per update (CPU-friendly, tidak overload)
- **Task Priority**: 2 (high priority)
- **Task Core**: Core 0

### Timing
- **Timing Tolerance**: 300ms (flexible untuk recovery)
- **Max Lag**: 1000ms (auto-skip old steps)
- **Max Steps per Loop**: 3 (better catchup)
- **Adaptive Delay**: 50-100ms (smart recovery)

## 🔍 Troubleshooting

### Decoder tidak respon
1. Cek DIP switch sudah benar
2. Cek wiring A/B (coba swap kalau perlu)
3. Lihat Serial Monitor apakah `[DMX] Active` muncul
4. Cek power decoder (lampu indikator nyala)

### Pompa tidak jalan
1. Cek Serial Monitor nilai channel (harus >0)
2. Cek koneksi decoder ke solenoid
3. Cek power supply decoder

### Upload gagal
1. Cek COM port di Device Manager
2. Install driver CH340 kalau perlu
3. Hold BOOT button waktu upload
4. Coba lower upload speed (460800 → 115200)

### Musik tidak keluar
1. Cek SD card ada file `001.mp3`
2. Cek wiring DFPlayer
3. Cek Serial Monitor ada pesan "DFPlayer Ready"
4. Cek volume (default 25)

### DMX signal weak di decoder 3-4
1. Tambah DMX repeater di tengah chain
2. Pakai kabel DMX lebih pendek
3. Pakai terminator 120Ω di akhir chain

## 📁 Files

- `standalone_4decoder_full.ino` - Main Arduino sketch dengan choreography data
- `README.md` - File ini
- `generate_4decoder_full.php` - PHP script untuk generate choreography (optional, sudah di-generate)

## 🎯 Perbedaan dengan Jambi

| Feature | Jambi (4 Dec) | 4 Decoder Full |
|---------|---------------|----------------|
| Mirroring | ✅ Dec1=Dec3, Dec2=Dec4 | ❌ Semua independent |
| Total Channels Used | 60 (mirrored ke 120) | 120 (all unique) |
| Duration | 17 menit | 3 menit |
| Patterns | 8 (alternating) | 11 (alternating) |
| File Size | ~1.5MB | ~179KB |
| Use Case | Jambi event (50 pumps) | Monas event (150 pumps) |

## 🚀 Next Steps untuk Monas (10 Decoder)

Untuk scale up ke 10 decoder (300 channels):

1. **Generate new choreography**:
   - Edit `generate_4decoder_full.php`
   - Change `$totalDecoders = 10`
   - Change `$totalChannels = 300`
   - Run `php generate_4decoder_full.php`

2. **Update Arduino code**:
   - Change `#define TOTAL_DECODERS 10`
   - Change `#define TOTAL_CHANNELS 300`
   - Update `ShowStep.channels[300]`
   - Add decoders 5-10 mapping in `updateShow1()`

3. **DIP Switch Addresses** (continuing from Dec 4):
   - Dec 5: Address 121 (DIP: 1,4,5,6,7=ON)
   - Dec 6: Address 151 (DIP: 1,2,3,5,8=ON)
   - Dec 7: Address 181 (DIP: 1,3,5,8=ON)
   - Dec 8: Address 211 (DIP: 1,2,5,7,8=ON)
   - Dec 9: Address 241 (DIP: 1,5,6,7,8=ON)
   - Dec 10: Address 271 (DIP: 1,2,3,4,9=ON)

4. **Testing**:
   - Test dengan 4 decoder dulu
   - Add decoder satu-satu
   - Monitor Serial untuk troubleshooting

## 📧 Support

Kalau ada issue, cek:
1. Serial Monitor output
2. DIP switch settings
3. Wiring connections
4. Power supply

---

**Generated by**: `generate_4decoder_full.php`  
**Date**: 2024  
**Version**: 1.0  
**Status**: ✅ TESTED - Ready for 4 decoder implementation
