# JAMBI FOUNTAIN CONTROLLER - SIAP UPLOAD

## Status: ✅ READY FOR COMPILATION & UPLOAD

File `standalone_jambi.ino` sudah siap diupload ke ESP32!

---

## SPESIFIKASI SISTEM

### Hardware
- **ESP32** (main controller)
- **4 Decoders DMX** (120 channels total)
- **DFPlayer Mini** (audio player)
- **1 Button** (GPIO 4 - Start/Stop)
- **Status LED** (GPIO 2)

### Decoder Configuration
```
Decoder 1: DMX Address 1   (Channels 1-30)   = Grup A
Decoder 2: DMX Address 31  (Channels 31-60)  = Grup B
Decoder 3: DMX Address 61  (Channels 61-90)  = MIRROR Grup A (sama dengan Decoder 1)
Decoder 4: DMX Address 91  (Channels 91-120) = MIRROR Grup B (sama dengan Decoder 2)
```

**PENTING**: Decoder 3 dan 4 adalah MIRROR dari Decoder 1 dan 2, jadi choreography hanya 60 channel tapi output jadi 120 channel!

---

## WIRING DIAGRAM

### DMX Connection
```
ESP32 GPIO 16 (TX) → Decoder 1 IN → Decoder 2 IN → Decoder 3 IN → Decoder 4 IN
                                                                            ↓
                                                                   TERMINATOR ON
```

**CRITICAL**: 
- DMX harus chain (tidak parallel!)
- Terminator ON hanya di Decoder 4 (decoder terakhir)
- Semua decoder harus share common ground

### DFPlayer Connection
```
ESP32 GPIO 25 → DFPlayer TX
ESP32 GPIO 26 → DFPlayer RX
ESP32 5V      → DFPlayer VCC
ESP32 GND     → DFPlayer GND
```

### Button & LED
```
ESP32 GPIO 4  → Button → GND (internal pullup enabled)
ESP32 GPIO 2  → LED → Resistor → GND
```

---

## SHOW CHOREOGRAPHY

### Show 1 - 20:26 duration (1,226 seconds)
- **Audio**: 001.mp3 (harus ada di microSD DFPlayer folder /mp3/)
- **Total Steps**: 698 steps
- **Channels**: 60 (auto-mirrored to 120)

#### Choreography Phases:
1. **Intro (0-60s)**: Wave buildup - channels light up sequentially from 1 to 60
2. **Main (60s-1180s)**: Random patterns, waves, chase effects (medium speed)
3. **Climax (1180s-1210s)**: Fast patterns
4. **Outro (1210s-1226s)**: Fade out

---

## DMX OPTIMIZATION

Sudah dioptimasi untuk stabilitas 4 decoder:

✅ **Fixed refresh rate**: 25ms (~40Hz) - steady timing
✅ **Standard DMX timing**: Break 176us, MAB 12us
✅ **Higher task priority**: Priority 2 for DMX task
✅ **No burst sending**: Single frame per cycle
✅ **5ms delay per step**: Prevents buffer overrun

---

## CARA UPLOAD

### 1. Persiapan Hardware
```
[ ] Set decoder addresses: 1, 31, 61, 91
[ ] Chain decoders: ESP32 → Dec1 → Dec2 → Dec3 → Dec4
[ ] Terminator ON di Decoder 4 saja
[ ] Verify ground connections
[ ] Copy 001.mp3 ke microSD DFPlayer (folder /mp3/)
```

### 2. Arduino IDE Setup
```
[ ] Board: ESP32 Dev Module
[ ] Upload Speed: 115200
[ ] Flash Frequency: 80MHz
[ ] Partition Scheme: Default 4MB with spiffs (1.2MB APP/1.5MB SPIFFS)
[ ] Install library: esp_dmx (by mitch weisbrod)
[ ] Install library: DFRobotDFPlayerMini
```

### 3. Upload
```
1. Open: c:\projectwater\projectwater mqtt\standalone_jambi\standalone_jambi.ino
2. Select PORT yang sesuai
3. Click UPLOAD
4. Wait for "Done uploading" message
```

### 4. Test
```
1. Open Serial Monitor (115200 baud)
2. Tekan tombol button untuk start/stop
3. Atau ketik '1' di Serial Monitor untuk start Show 1
4. Ketik 's' untuk stop
```

---

## SERIAL COMMANDS

```
1       = Start Show 1 (dengan audio 001.mp3)
s / S   = Stop show (audio + DMX off)
BUTTON  = Toggle start/stop Show 1
```

---

## MONITORING DMX

Serial Monitor akan menampilkan status setiap 2 detik:
```
[DMX] Active: 45/120 channels | Dec1-CH1=255 Dec2-CH1=255 Dec3-CH1=255 Dec4-CH1=255
```

**Info**:
- `Active: X/120` = jumlah channel yang ON
- `Dec1-CH1` = Channel 1 Decoder 1 (Grup A)
- `Dec2-CH1` = Channel 1 Decoder 2 (Grup B)
- `Dec3-CH1` = Channel 1 Decoder 3 (MIRROR Grup A)
- `Dec4-CH1` = Channel 1 Decoder 4 (MIRROR Grup B)

---

## TROUBLESHOOTING

### DMX Issues

**Problem**: Decoder 2, 3, 4 lagging atau flashing random
**Solution**: 
- ✅ FIXED: Sudah dioptimasi dengan fixed refresh rate 40Hz
- Pastikan terminator ON hanya di Decoder 4
- Cek kabel DMX chain (jangan parallel!)
- Pastikan common ground

**Problem**: Decoder tidak respond
**Solution**:
- Cek address decoder (1, 31, 61, 91)
- Cek kabel DMX chain
- Reboot ESP32

### DFPlayer Issues

**Problem**: DFPlayer tidak play audio
**Solution**:
- Cek file 001.mp3 ada di microSD folder /mp3/
- Format microSD ke FAT32
- Cek wiring GPIO 25/26
- DFPlayer akan continue DMX only jika audio fail

### Compilation Errors

**Problem**: `stray '\357'` atau encoding error
**Solution**:
- File sudah UTF-8 without BOM
- Jika masih error, jalankan: `python create_clean_jambi.py`

---

## FILE YANG DIGUNAKAN

```
standalone_jambi/
├── standalone_jambi.ino          ← Main file (upload ini)
├── JAMBI_READY.md                ← Documentation ini
└── README.md                     ← Troubleshooting guide

Supporting files:
├── jambi_show1_data.txt          ← Show 1 choreography data
├── generate_jambi_show1.php      ← Generator script
└── create_clean_jambi.py         ← Encoding fix script
```

---

## NEXT STEPS (Optional)

Kalau mau tambah show lain (Show 2, 3, etc):
1. Copy generate_jambi_show1.php → generate_jambi_show2.php
2. Edit duration dan audio file
3. Generate data baru
4. Tambahkan ke standalone_jambi.ino
5. Tambahkan command '2', '3' dst

---

## SUMMARY

✅ File encoding: UTF-8 without BOM (compilation safe)
✅ DMX optimized for 4 decoders (stable)
✅ Mirroring system: 60 channels → 120 channels auto
✅ Audio sync ready (DFPlayer integrated)
✅ Button control enabled
✅ Serial monitoring active

**STATUS**: SIAP UPLOAD! 🚀

Upload file ini ke ESP32 dan sistem Jambi fountain siap digunakan!
