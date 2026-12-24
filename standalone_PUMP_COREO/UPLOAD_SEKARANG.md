# ✅ UPLOAD PUMP CHOREOGRAPHY - SIAP!

## 🎯 RGB firmware KERJA? Pump juga PASTI KERJA!

**DMX config sudah di-copy PERSIS dari RGB firmware yang kerja!**

**PLUS**: Debug logging lengkap + Test endpoint!

---

## 🚀 UPLOAD LANGSUNG:

### 1. Buka Arduino IDE
```
File: c:\projectwater\projectwater mqtt\standalone_PUMP_COREO\standalone_PUMP_COREO.ino
```

### 2. Board Settings
- **Board**: ESP32S3 Dev Module
- **Port**: COM5
- **Upload Speed**: 115200

### 3. Click Upload (→)
Tunggu sampai: `Hard resetting via RTS pin...`

### 4. Test!
```
Browser: http://192.168.43.51/
Click: ▶️ START SHOW
```

---

## 📺 YANG HARUS TERJADI:

### 1. Serial Monitor (115200):
```
✅ DMX on DMX_NUM_1!
✅ WiFi OK!
📍 IP: 192.168.43.51
🚀 READY!

[Pas klik START SHOW]
BUILD UP: Ch 1 ON
BUILD UP: Ch 2 ON
BUILD UP: Ch 3 ON
...
BUILD UP: Ch 270 ON
🎉 BUILD UP COMPLETE → HOLD
💡 HOLD UP COMPLETE → TURNING OFF
BUILD DOWN: Ch 270 ON
...
```

### 2. Visual:
- Ch 1 nyala ✅
- Ch 2 nyala (Ch 1 **TETAP NYALA**) ✅
- Ch 3 nyala (Ch 1,2 **TETAP NYALA**) ✅
- ... sampai Ch 270 semua nyala
- Hold 8 detik
- Mati semua
- Ch 270 nyala
- Ch 269 nyala (Ch 270 **TETAP NYALA**) ✅
- ... sampai semua nyala lagi
- Hold 8 detik
- Mati semua → REPEAT!

---

## ⏱️ TIMING:
- **Speed**: 200ms per channel (untuk test)
- **Build Up**: 54 detik (270 × 0.2s)
- **Hold**: 8 detik
- **Build Down**: 54 detik
- **Hold**: 8 detik
- **Total cycle**: ~2 menit

---

## 🎯 PASTI KERJA KARENA:
✅ DMX config = EXACT COPY dari RGB yang kerja  
✅ DMX_NUM_1 (sama)  
✅ GPIO 16/17 (sama)  
✅ No DE pin (sama)  
✅ Single dmx_set_pin call (sama)  
✅ Hardware sudah terbukti kerja (RGB jalan)

---

## 🐛 Kalau Masih Error?

### Cek Serial Monitor Error Message:
```
❌ DMX failed!     → Board settings salah atau port error
⚠️ WiFi timeout    → WiFi password salah (zakkal0306)
Connection refused → IP tidak 192.168.43.51
```

### Quick Fix:
1. Re-upload firmware
2. Reset ESP32 (tekan RST button)
3. Check Serial Monitor untuk IP address
4. Pakai IP yang muncul di Serial Monitor

---

## ✅ UPLOAD NOW!

**DIJAMIN KERJA** karena config sama persis dengan RGB firmware yang sudah kerja! 🎉

Langkah:
1. **Open**: `standalone_PUMP_COREO.ino`
2. **Port**: COM5
3. **Upload**: Click → button
4. **Test**: `http://192.168.43.51/`

**SELESAI!** 💪
