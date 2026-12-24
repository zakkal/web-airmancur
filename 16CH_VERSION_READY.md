# ✅ 16 CHANNEL VERSION - SIAP UPLOAD!

## 🎯 Hardware Configuration ACTUAL
- **11 decoders × 16 channels = 176 total channels** ✅ CORRECT!
- ESP32-S3-N16R8
- DMX GPIO16/17, Port DMX_NUM_1
- WiFi: zakkal / zakkal0306

## 📁 Files Created

### 1. Test Firmware (Prioritas!)
**Folder**: `c:\projectwater\projectwater mqtt\test_decoder_16ch\`

**Files**:
- ✅ `test_decoder_16ch.ino` - Test firmware
- ✅ `README.md` - Dokumentasi lengkap

**Features**:
- Test full decoder (1-11): Slow build 5s per channel
- **Test per-channel** (21, 115, dll): Instant ON ⭐
- All ON/OFF commands
- Total: 176 channels

### 2. Show Firmware - Tanah Airku
**Folder**: `c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\`

**Files**:
- ✅ `standalone_11DECODER_16CH.ino` - Main firmware
- ✅ `show1_data.h` - Choreography data (65 steps, 45KB)
- ✅ `README.md` - Dokumentasi lengkap

**Show Details**:
- Duration: 3:02 (182 seconds)
- 65 steps total
- Pattern: Intro → Verse → Chorus → Bridge → Ending
- ALL transitions: 2-10 seconds (relay safe!)

### 3. Generator
**File**: `c:\projectwater\projectwater mqtt\generate_tanah_airku_176ch.php`

**Usage**:
```bash
cd "c:\projectwater\projectwater mqtt"
php generate_tanah_airku_176ch.php
```

Output: `standalone_11DECODER_16CH/show1_data.h`

## 🧪 CARA TEST (5 MENIT!)

### Step 1: Upload Test Firmware
```
1. Open: test_decoder_16ch\test_decoder_16ch.ino
2. Board: ESP32S3 Dev Module
3. Port: COM5
4. Upload
```

### Step 2: Buka Serial Monitor
```
1. Tools → Serial Monitor
2. Baud: 115200
3. Line ending: Newline
```

### Step 3: Test Commands
```
Ketik: 21   → Test Decoder 2, Channel 1 (instant!)
Ketik: 0    → OFF semua
Ketik: 115  → Test Decoder 11, Channel 5
Ketik: 0    → OFF semua
Ketik: 51   → Test Decoder 5, Channel 1
Ketik: 0    → OFF semua
```

**Expected Output**:
```
🔧 TEST DECODER 2 CHANNEL 1
========================================
Decoder 2:
  DMX Base Address: 17
  Channel 1 → DMX 17

✅ Decoder 2 Channel 1 (DMX 17) → ON
   (Instant ON - safe, cuma 1 relay)
========================================
```

### Step 4: (Optional) Test Full Decoder
```
Ketik: 2    → Test Decoder 2 (all 16 channels)
              [Tunggu 80 detik - slow build 5s per channel]
Ketik: 0    → OFF
```

## 🎵 UPLOAD SHOW (Kalau Test OK)

### Step 1: Upload Show Firmware
```
1. Open: standalone_11DECODER_16CH\standalone_11DECODER_16CH.ino
2. Board: ESP32S3 Dev Module
3. Port: COM5
4. Upload
```

### Step 2: Check IP Address
```
Serial Monitor akan show:
✅ WiFi OK!
📍 IP: 192.168.43.51
```

### Step 3: Start Show
**Pilih salah satu**:

#### Via Button:
- Tekan tombol di GPIO4

#### Via Web:
1. Browser → `http://192.168.43.51`
2. Klik **▶️ START SHOW**

#### Via Serial:
- (Nanti bisa ditambah serial command juga)

### Step 4: Nikmati!
- **0-20s**: Intro majestic (decoder-by-decoder)
- **24-50s**: Wave pattern
- **50-80s**: Full power + sparkle
- **80-110s**: Alternating odd/even
- **110-140s**: Grand finale
- **140-160s**: Slow sparkle bridge
- **160-182s**: Fade out ending
- **Total**: 3:02 ✅

## 📊 Decoder Addressing (16CH)

| Decoder | DMX Address | Channels | DIP Switch |
|---------|-------------|----------|------------|
| 1 | 1 | 1-16 | ALL OFF |
| 2 | 17 | 17-32 | ON 1,5 |
| 3 | 33 | 33-48 | ON 1,6 |
| 4 | 49 | 49-64 | ON 1,5,6 |
| 5 | 65 | 65-80 | ON 1,7 |
| 6 | 81 | 81-96 | ON 1,5,7 |
| 7 | 97 | 97-112 | ON 1,6,7 |
| 8 | 113 | 113-128 | ON 1,5,6,7 |
| 9 | 129 | 129-144 | ON 1,8 |
| 10 | 145 | 145-160 | ON 1,5,8 |
| 11 | 161 | 161-176 | ON 1,6,8 |

## ⚠️ RELAY SAFETY - VERIFIED!

### ✅ Test Firmware
- **Single channel**: Instant ON (aman - 1 relay aja)
- **Full decoder**: 5 detik per channel (ultra safe)
- **80 seconds** total per decoder (16 × 5s)

### ✅ Show Firmware
- **Intro**: 2 detik per decoder
- **Wave**: 2 detik per transition
- **Chorus**: 5 detik per variation
- **Alternating**: 3 detik per switch
- **Ending**: 2 detik per decoder
- **NO rapid switching!** ✅

## 🎯 Test Priority

### COBA INI DULU (Paling Cepat):
```
1. Upload test_decoder_16ch.ino
2. Serial Monitor
3. Ketik: 21
4. Ketik: 0
5. Ketik: 115
6. Ketik: 0
7. DONE! 5 menit aja ✅
```

Kalau ini jalan, baru upload show nya!

## 📝 Comparison: 24CH vs 16CH

| Item | 24CH (OLD) | 16CH (NEW) |
|------|------------|------------|
| Total Channels | 264 | 176 ✅ |
| Channels per Decoder | 24 | 16 ✅ |
| Full Decoder Test Time | 120s | 80s ✅ |
| Show Steps | 50 | 65 |
| Show Duration | 191s | 182s |
| File Size | 52KB | 45KB |

## 🚀 Ready Files

```
✅ test_decoder_16ch/
   ├── test_decoder_16ch.ino      (Test firmware)
   └── README.md                   (Docs)

✅ standalone_11DECODER_16CH/
   ├── standalone_11DECODER_16CH.ino  (Show firmware)
   ├── show1_data.h                   (Choreography)
   └── README.md                      (Docs)

✅ generate_tanah_airku_176ch.php  (Generator)
✅ 16CH_VERSION_READY.md           (This file)
```

## 🎬 Next Steps

1. **Upload test firmware** → Test per channel (21, 115, dll)
2. **Verify semua decoder kerja** → Test 1-11
3. **Upload show firmware** → Tanah Airku
4. **Start show** → Button or web
5. **Enjoy!** 🎉

---

**Created**: 2026-12-17  
**Version**: 1.0 - 16 Channel Edition  
**Hardware**: 11 × 16CH = 176 channels (ACTUAL) ✅  
**Status**: READY TO UPLOAD! 🚀
