# 🚀 11 DECODER CHOREOGRAPHY - UPLOAD NOW!

## 🎬 CHOREOGRAPHY PATTERN (BAGUS!):

1. **Build Up** (Ch 1→264) - Sequential naik 150ms/step
2. **Wave Chase** - Gelombang jalan cepat 🌊
3. **Random Sparkle** - Ngacak nyala/mati ✨
4. **All Pulse** - Breathing effect (semua kedip bareng) 💓
5. **Build Down** (Ch 264→1) - Sequential turun
6. **Loop!** 🔄

**Total cycle time**: ~2 menit
**Speed**: 150ms per step (FAST & EYE-CATCHING!)

---

## 📊 HARDWARE SPECS:

```
11 Decoders × 24 Channels = 264 Total Channels

Decoder 1:  Address 1   → Ch 1-24
Decoder 2:  Address 25  → Ch 25-48
Decoder 3:  Address 49  → Ch 49-72
Decoder 4:  Address 73  → Ch 73-96
Decoder 5:  Address 97  → Ch 97-120
Decoder 6:  Address 121 → Ch 121-144
Decoder 7:  Address 145 → Ch 145-168
Decoder 8:  Address 169 → Ch 169-192
Decoder 9:  Address 193 → Ch 193-216
Decoder 10: Address 217 → Ch 217-240
Decoder 11: Address 241 → Ch 241-264
```

---

## 🔧 UPLOAD STEPS:

### 1. Open Arduino IDE
```
File: c:\projectwater\projectwater mqtt\standalone_11DECODER_24CH\standalone_11DECODER_24CH.ino
```

### 2. Board Settings
- **Board**: ESP32S3 Dev Module
- **Port**: COM5
- **Upload Speed**: 115200
- **USB CDC On Boot**: Enabled
- **Flash Size**: 16MB
- **PSRAM**: OPI PSRAM

### 3. Upload
Click **Upload** (→) button

### 4. Wait for:
```
Hard resetting via RTS pin...
```

---

## 🌐 TEST WEB INTERFACE:

### 1. Open Browser:
```
http://192.168.43.51/
```

### 2. Click **▶️ START SHOW**

### 3. Watch Serial Monitor (115200):
```
🎬 11 DECODER CHOREOGRAPHY START
Phase: BUILD_UP
BUILD UP: Ch 1 ON
BUILD UP: Ch 2 ON
BUILD UP: Ch 3 ON
...
BUILD UP: Ch 25 ON  ← Decoder 2 start!
...
BUILD UP: Ch 264 ON ← Last channel!
🎉 BUILD UP COMPLETE → WAVE CHASE
🌊 WAVE CHASE COMPLETE → RANDOM SPARKLE
✨ RANDOM SPARKLE COMPLETE → ALL PULSE
💓 ALL PULSE COMPLETE → BUILD DOWN
BUILD DOWN: Ch 264 ON
...
💡 HOLD COMPLETE → REPEAT
```

---

## 🎯 WHAT TO EXPECT:

### Phase 1: BUILD UP (~40s)
- Ch 1 nyala
- Ch 2 nyala (Ch 1 **TETAP NYALA**)
- Ch 3 nyala (Ch 1,2 **TETAP NYALA**)
- ... sampai Ch 264 semua nyala!

### Phase 2: WAVE CHASE (~15s)
- Gelombang jalan dari Ch 1→264
- 20 channel wave size
- Fast & smooth!

### Phase 3: RANDOM SPARKLE (~10s)
- 60 channel nyala random
- Terus ganti-ganti position
- Kaya bintang kelap-kelip!

### Phase 4: ALL PULSE (~8s)
- Semua channel nyala bareng
- Brightness naik-turun (breathing)
- Smooth fade in/out

### Phase 5: BUILD DOWN (~40s)
- Ch 264 nyala
- Ch 263 nyala (Ch 264 **TETAP NYALA**)
- ... sampai Ch 1 semua nyala lagi!

### Phase 6: HOLD (3s)
- Semua nyala penuh
- Terus OFF → Repeat dari awal!

---

## 📝 DECODER ADDRESS SETTINGS:

Pastikan **DIP switches** sudah di-set benar!

Lihat file: `DECODER_ADDRESS_24CH.md` untuk detail lengkap!

---

## 🐛 TROUBLESHOOTING:

### Upload Error?
- Check Port: COM5 ✅
- Check Board: ESP32S3 Dev Module ✅
- Try different USB cable

### WiFi Timeout?
- Reset ESP32 (tekan RST button)
- Check WiFi: "zakkal" / "zakkal0306"
- Check Serial Monitor: IP address

### DMX Not Working?
- Check hardware wiring
- Verify decoder addresses (DIP switches)
- Test with `/test` endpoint (Ch 1-10)

---

## ✅ UPLOAD & TEST NOW!

**File**: `standalone_11DECODER_24CH.ino`
**Port**: COM5
**Web**: `http://192.168.43.51/`

**Choreography BAGUS banget** - ada variasi effect, ga boring! 🔥🎉
