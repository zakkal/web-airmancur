# 🚀 UPLOAD PUMP CHOREOGRAPHY - READY NOW!

## ✅ FIXED: DMX Config = EXACT COPY dari RGB yang KERJA!

**Hardware sudah bisa connect** (RGB firmware kerja kan?)  
**Tinggal upload pump choreography** dengan config yang SAMA!

---

## 📋 WHAT THIS DOES
- **Build Up**: Ch 1→270 nyala satu-satu, **TETAP NYALA** (tidak mati)
- **Hold**: Semua nyala selama 8 detik
- **Turn OFF**: Semua mati langsung
- **Build Down**: Ch 270→1 nyala satu-satu, **TETAP NYALA** (tidak mati)
- **Hold**: Semua nyala selama 8 detik
- **Turn OFF**: Semua mati → REPEAT

### ⏱️ TIMING
- **Speed**: 200ms per channel (untuk nyoba)
- **Build Time**: 54 seconds (270 × 200ms)
- **Total Cycle**: ~2 minutes (build up + hold + build down + hold)

---

## 🔧 UPLOAD STEPS (Arduino IDE)

### 1. Open File
```
c:\projectwater\projectwater mqtt\standalone_PUMP_COREO\standalone_PUMP_COREO.ino
```
**NOTE**: File sudah di-update dengan **EXACT DMX config** dari RGB firmware yang kerja! ✅

### 2. Board Settings
- **Board**: "ESP32S3 Dev Module"
- **Port**: COM5
- **Upload Speed**: 115200
- **USB CDC On Boot**: Enabled
- **Flash Size**: 16MB
- **PSRAM**: OPI PSRAM

### 3. Upload
1. Click **Upload** button (→)
2. Wait for "Hard resetting via RTS pin..."
3. Done! ✅

---

## 🌐 TESTING

### A. Test from ESP32 Web (Direct)
1. Open browser: `http://192.168.43.51/`
2. Click **▶️ START SHOW**
3. Watch the pumps build up sequentially!

### B. Test from Laravel Web
Firmware sudah siap dengan endpoints:
- `http://192.168.43.51/start` - Start pump choreography
- `http://192.168.43.51/stop` - Stop show
- `http://192.168.43.51/status` - Get status (playing/idle)

**Tapi untuk nyoba cepat, pakai ESP32 web dulu (option A)**

---

## 📊 WHAT TO WATCH

### Expected Behavior:
1. **BUILD UP** (54s):
   - Ch 1 nyala → Ch 2 nyala → Ch 3 nyala...
   - **Yang sudah nyala TETAP NYALA** ✅
   - Sampai Ch 270 semua nyala

2. **HOLD UP** (8s):
   - Semua 270 channel nyala penuh

3. **TURN OFF**:
   - Semua mati seketika

4. **BUILD DOWN** (54s):
   - Ch 270 nyala → Ch 269 nyala → Ch 268 nyala...
   - **Yang sudah nyala TETAP NYALA** ✅
   - Sampai Ch 1 semua nyala

5. **HOLD DOWN** (8s):
   - Semua 270 channel nyala penuh

6. **TURN OFF & REPEAT**:
   - Mati semua, lalu ulang dari BUILD UP

---

## 🐛 DEBUGGING

### Serial Monitor Output (115200 baud)
Harus muncul:
```
========================================
💧 PUMP CHOREOGRAPHY SYSTEM
========================================
📡 DMX init...
✅ DMX on DMX_NUM_1!
✅ DMX task Core 0
🎵 DFPlayer...
📶 WiFi...
✅ WiFi OK!
📍 IP: 192.168.43.51
✅ Web ready!
========================================
🚀 READY!
========================================
```

### When Show Running:
Open Serial Monitor (115200 baud) untuk lihat:
```
BUILD UP: Ch 1 ON
BUILD UP: Ch 2 ON
BUILD UP: Ch 3 ON
...
🎉 BUILD UP COMPLETE → HOLD
💡 HOLD UP COMPLETE → TURNING OFF
BUILD DOWN: Ch 270 ON
BUILD DOWN: Ch 269 ON
...
🎉 BUILD DOWN COMPLETE → HOLD
💡 HOLD DOWN COMPLETE → TURNING OFF → REPEAT
```

### Check Connection
1. ESP32 IP: 192.168.43.51 ✅
2. WiFi: zakkal/zakkal0306 ✅
3. DMX Port: DMX_NUM_1 ✅
4. DMX Pins: TX=16, RX=17, DE=18 ✅

---

## 📝 NOTES

### Speed Adjustment
Kalau mau ganti speed, edit line 86:
```cpp
const int stepInterval = 200;  // 200ms per channel (adjustable!)
```

Contoh:
- `100` = Lebih cepat (1.7 detik per channel)
- `300` = Lebih lambat (5 menit per channel)
- `500` = Sangat lambat (2.25 menit per channel)

### DFPlayer (Optional)
Firmware sudah support DFPlayer untuk audio, tapi OPTIONAL:
- Kalau ada: Track 1 akan play saat start
- Kalau tidak ada: Choreography tetap jalan (audio warning only)

---

## ✅ READY TO UPLOAD!

**UPLOAD SEKARANG:**
1. Open: `standalone_PUMP_COREO.ino`
2. Board: ESP32S3 Dev Module, Port: COM5
3. Click Upload (→)
4. Test: `http://192.168.43.51/`

**Untuk nyoba: Klik "START SHOW" dan lihat pump nyala berurutan! 🎉**
