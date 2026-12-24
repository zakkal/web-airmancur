# TEST DECODER 24CH - USAGE GUIDE

## 🎯 Purpose
Firmware untuk test decoder satu per satu dengan **RELAY PROTECTION**.

## ⚡ Features
- Test decoder 1-11 secara individual
- Channel nyala **SATU PER SATU** dengan delay 1 detik
- Protect AC relay dari kerusakan akibat switching cepat
- Clear serial monitor output dengan progress

## 🔌 Hardware
- **ESP32**: ESP32-S3-N16R8 (16MB Flash, 8MB PSRAM)
- **DMX**: GPIO16 (TX), GPIO17 (RX), NO DE PIN
- **Decoders**: 11 decoders × 24 channels = 264 channels
- **Port**: COM5
- **Board**: ESP32S3 Dev Module

## 📡 Commands

### Test Decoder Individual
```
Ketik: 1    → Test Decoder 1 (DMX 1-24)
Ketik: 2    → Test Decoder 2 (DMX 25-48)
Ketik: 3    → Test Decoder 3 (DMX 49-72)
...
Ketik: 11   → Test Decoder 11 (DMX 241-264)
```

**Behavior**: Channels akan nyala SATU PER SATU dengan interval 5 detik.
- Channel 1 → ON (wait 5s)
- Channel 2 → ON (wait 5s)
- ...
- Channel 24 → ON
- **Total time**: 120 detik (2 menit) per decoder

### OFF Semua
```
Ketik: 0    → OFF semua decoder
```

### ON Semua (Testing Only!)
```
Ketik: a    → ON SEMUA decoder sekaligus (264 channels)
```

⚠️ **WARNING**: Command 'a' akan ON semua relay LANGSUNG tanpa delay - hanya untuk testing kalau decoder sudah confirmed OK!

## 🛡️ RELAY PROTECTION

**CRITICAL**: AC relay decoders tidak boleh di-switch terlalu cepat!

### Why Slow Build Up?
- AC relays need cooldown time
- Rapid switching → "cetak cetok" → relay rusak
- 5 second delay = ULTRA SAFE for relay lifespan
- Total 120 detik per decoder (2 MENIT penuh)

### Expected Serial Output
```
🎯 TEST DECODER 1
========================================
Decoder 1:
  DMX Address: 1
  Channel Range: DMX 1-24
  Turning ON 24 channels ONE BY ONE (SLOW)...

  ✅ Channel  1 (DMX   1) → ON
  ✅ Channel  2 (DMX   2) → ON
  ✅ Channel  3 (DMX   3) → ON
  ...
  ✅ Channel 24 (DMX  24) → ON

✅ Decoder ON (semua 24 channel)
========================================
```

## 📋 Decoder Addressing

| Decoder | DMX Address | DMX Range | DIP Switch Setting |
|---------|-------------|-----------|-------------------|
| 1 | 1 | 1-24 | ALL OFF |
| 2 | 25 | 25-48 | ON: 1,4,5 |
| 3 | 49 | 49-72 | ON: 1,5,6 |
| 4 | 73 | 73-96 | ON: 1,4,7 |
| 5 | 97 | 97-120 | ON: 1,6,7 |
| 6 | 121 | 121-144 | ON: 1,4,5,6,7 |
| 7 | 145 | 145-168 | ON: 1,5,8 |
| 8 | 169 | 169-192 | ON: 1,4,6,8 |
| 9 | 193 | 193-216 | ON: 1,7,8 |
| 10 | 217 | 217-240 | ON: 1,4,5,7,8 |
| 11 | 241 | 241-264 | ON: 1,5,6,7,8 |

## 🔧 Testing Workflow

### 1. Upload Firmware
```bash
Arduino IDE → COM5 → ESP32S3 Dev Module → Upload
```

### 2. Open Serial Monitor
```
Baud: 115200
```

### 3. Test Each Decoder
```
Ketik: 1 → Tunggu 2 menit → Cek semua channel decoder 1
Ketik: 0 → OFF semua
Ketik: 2 → Tunggu 2 menit → Cek semua channel decoder 2
Ketik: 0 → OFF semua
...
```

### 4. Check Physical Output
- Pastikan pump/relay nyala SATU PER SATU
- Interval ~1 detik
- Tidak ada "cetak cetok" rapid switching
- Semua 24 channel decoder bisa nyala

## ⚠️ Troubleshooting

### Decoder tidak nyala sama sekali
- Check DIP switch setting (lihat tabel di atas)
- Check power supply decoder
- Check DMX cable connection

### Channel nyala tapi tidak urut
- Normal! Yang penting 24 channel nyala semua
- Urutan physical pump tidak harus sama dengan channel number

### Masih ada "cetak cetok" sounds
- Ini normal untuk AC relay
- Yang penting tidak CEPAT "cetak cetok cetak cetok"
- Kalau terlalu cepat, tambah delay di code (sekarang sudah 5 detik)

### DMX tidak kirim
- Check GPIO16, GPIO17 connection
- Check MAX485 module
- Pastikan `dmx_port_t dmxPort = DMX_NUM_1`

## 📝 Notes

- Firmware ini **TIDAK PLAY SHOW** - hanya untuk testing
- Untuk show, gunakan `standalone_11DECODER_24CH.ino`
- Delay 1 detik adalah **MINIMUM** untuk protect relay
- Kalau relay masih rusak, tambah jadi 2 detik per channel
- Sekarang sudah set **5 DETIK** - ini ULTRA SAFE!
