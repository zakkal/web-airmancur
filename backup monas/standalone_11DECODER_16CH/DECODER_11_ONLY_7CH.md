# ✅ DECODER 11 - ONLY 7 CHANNELS

## 🔧 HARDWARE REALITY

**Actual Hardware**:
- **Decoder 1-10**: 16 channels each = **160 channels**
- **Decoder 11**: **ONLY 7 channels** (not 16!) = **7 channels**
- **TOTAL**: **167 channels** (not 176)

---

## 📊 CHANNEL MAPPING

### DMX Address Layout:
```
Decoder 1:  DMX 1-16    (16 channels)
Decoder 2:  DMX 17-32   (16 channels)
Decoder 3:  DMX 33-48   (16 channels)
Decoder 4:  DMX 49-64   (16 channels)
Decoder 5:  DMX 65-80   (16 channels)
Decoder 6:  DMX 81-96   (16 channels)
Decoder 7:  DMX 97-112  (16 channels)
Decoder 8:  DMX 113-128 (16 channels)
Decoder 9:  DMX 129-144 (16 channels)
Decoder 10: DMX 145-160 (16 channels)
Decoder 11: DMX 161-167 (ONLY 7 channels!) ⚠️
```

---

## 🎵 SHOW 1 PATTERN

**Duration**: 3:03 (183 seconds)

**Decoder 11 Usage**:
- Decoder 11 is featured as HIGHLIGHT alongside Decoder 10
- When pattern says "Decoder 10,11 ONLY" → Decoder 11's **7 channels** will turn ON
- When pattern says "ALL ON" → All 167 channels (including Decoder 11's 7ch)

**Pattern Breakdown**:
1. **0:01-0:18**: Decoder 10,11 alternate (Decoder 11: 7ch ON)
2. **0:19-0:37**: Random 1-9 (Decoder 11: OFF)
3. **0:38-0:57**: Decoder 10,11 sparkle (Decoder 11: 7ch random ON/OFF)
4. **0:58-1:02**: ALL 167 channels ON
5. **1:05-1:21**: Decoder 10,11 (Decoder 11: 7ch ON)
6. **1:22-1:39**: Random 1-9 (Decoder 11: OFF)
7. **1:40-1:57**: Decoder 10,11 alternate (Decoder 11: 7ch ON)
8. **1:58-2:04**: ALL except 10,11 (Decoder 11: OFF)
9. **2:05-2:20**: Decoder 10,11 (Decoder 11: 7ch ON)
10. **2:21-2:28**: Random 1-9 (Decoder 11: OFF)
11. **2:29-2:44**: Decoder 10,11 (Decoder 11: 7ch ON)
12. **2:45-2:50**: ALL except 10,11 (Decoder 11: OFF)
13. **2:51-2:57**: Random 1-9 (Decoder 11: OFF)
14. **2:58-2:59**: OFF (all OFF)
15. **2:59-3:03**: GRAND FINALE - ALL 167 channels ON!

---

## 📝 WHAT WAS CHANGED

### 1. PHP Generator (`generate_custom_176ch.php`)
```php
// OLD - Assumed 16 channels per decoder
for ($d = 1; $d <= 11; $d++) {
    $start = ($d - 1) * 16;
    $decoderMap[$d] = range($start, $start + 15); // 16 channels
}

// NEW - Decoder 11 only has 7 channels
for ($d = 1; $d <= 10; $d++) {
    $start = ($d - 1) * 16;
    $decoderMap[$d] = range($start, $start + 15); // 16 channels
}
$decoderMap[11] = range(160, 166); // ONLY 7 channels!
```

### 2. Firmware (`standalone_11DECODER_16CH.ino`)
```cpp
// OLD
#define TOTAL_CHANNELS 176
byte channels[176];

// NEW
#define TOTAL_CHANNELS 167
byte channels[167];
```

### 3. Show Data (`show1_data.h`)
```cpp
// OLD - 176 channels per step
{1000, {255,255,255,...}} // 176 values

// NEW - 167 channels per step
{1000, {255,255,255,...}} // 167 values
```

---

## ✅ FILES UPDATED

1. ✅ `generate_custom_176ch.php` → Decoder 11 cuma 7 channels
2. ✅ `standalone_11DECODER_16CH.ino` → 167 channels total
3. ✅ `show1_data.h` → Regenerated dengan 167 channels (31.7 KB)

---

## 🚀 UPLOAD NOW

**Files to upload**:
```
c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\standalone_11DECODER_16CH.ino
c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show1_data.h
```

**Arduino IDE Settings**:
- Board: ESP32 Dev Module
- Upload Speed: **115200**
- Port: (pilih COM port ESP32)

**After Upload**:
1. Test langsung: `http://192.168.43.51/`
2. Pakai MONAS Control: `http://127.0.0.1:8000/monas-control`
3. Klik **Start Show 1** → Decoder 11's 7 channels akan nyala sesuai pattern!

---

## 🎯 RESULT

Decoder 11 sekarang **ONLY** menggunakan **7 channels** (DMX 161-167), tidak lagi 16 channels yang tidak terpasang. Pattern tetap sama, cuma sekarang realistis dengan hardware yang ada!

**Total active channels**: 167 (bukan 176)

---

**Date**: 2026-12-18  
**Fix**: Decoder 11 limited to 7 channels only
