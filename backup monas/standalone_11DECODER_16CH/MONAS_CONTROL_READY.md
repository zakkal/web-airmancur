# ✅ MONAS CONTROL - POMPA 16CH READY

## 🎯 TUJUAN
Kontrol POMPA 176 channels (11 decoder × 16ch) pakai interface **MONAS Control** yang sudah familiar.

---

## 🔧 HARDWARE
- **ESP32**: D0WD-V3 (bukan S3)
- **DMX**: 11 decoders × 16 channels = 176 total
- **IP**: `192.168.43.51` (DHCP - WiFi: zakkal)
- **Audio**: DFPlayer Mini (optional)

---

## 📡 HTTP ENDPOINTS (MONAS Control Compatible)

### 1. `/start1` - Start Show 1
- Method: `GET`
- Response: `"Show 1 Started"`
- Action: Play choreography with Decoder 10-11 highlight

### 2. `/stop` - Stop Show
- Method: `GET`
- Response: `"Show Stopped"`
- Action: Stop show + turn OFF all 176 channels

### 3. `/status` - Get Status
- Method: `GET`
- Response JSON:
```json
{
  "playing": true,
  "show": 1,
  "step": 35,
  "totalSteps": 70,
  "time": "1:23",
  "progress": 45
}
```

### 4. `/vol+` - Volume Up
- Method: `GET`
- Response: `"26"` (current volume)
- Range: 0-30

### 5. `/vol-` - Volume Down
- Method: `GET`
- Response: `"24"` (current volume)
- Range: 0-30

---

## 🎵 SHOW 1 - Custom Choreography
Duration: **3:03** (183 seconds)

### Pattern:
1. **0:01-0:18**: Only Decoder 10,11 (highlight intro)
2. **0:19-0:37**: Random 1-9 (NO 10,11)
3. **0:38-0:57**: Only Decoder 10,11 (highlight return)
4. **0:58-1:02**: ALL decoders (grand moment)
5. **1:05-1:21**: Only Decoder 10,11
6. **1:22-1:39**: Random 1-9 (NO 10,11)
7. **1:40-1:57**: Only Decoder 10,11
8. **1:58-2:04**: ALL except 10,11
9. **2:05-2:20**: Only Decoder 10,11
10. **2:21-2:28**: Random 1-9 (NO 10,11)
11. **2:29-2:44**: Only Decoder 10,11
12. **2:45-2:50**: ALL except 10,11
13. **2:51-2:57**: Random 1-9 (NO 10,11)
14. **2:58-2:59**: OFF (dramatic pause)
15. **2:59-3:03**: ALL ON (grand finale)

**Total Steps**: 70
**Relay Safety**: 2-10 second intervals

---

## 🌐 CARA PAKAI

### 1. Upload Firmware ke ESP32
```
Board: ESP32 Dev Module
Upload Speed: 115200
Port: (pilih COM port ESP32 kamu)
```

**File**:
- `c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\standalone_11DECODER_16CH.ino`
- `c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show1_data.h`

### 2. Test ESP32 Direct
Buka browser:
```
http://192.168.43.51/
```

Klik tombol **▶️ START SHOW 1**

### 3. Control dari Laravel (MONAS Control)
Buka Laravel:
```
http://127.0.0.1:8000/monas-control
```

**Tombol yang aktif**:
- ✅ **Start Show 1** → Play choreography
- ✅ **Stop** → Stop show
- ✅ **Volume +/-** → Control audio (kalau ada DFPlayer)
- ⚠️ **Start Show 2** → Belum ada (nanti bisa ditambah show lain)
- ⚠️ **Start Show 3** → Belum ada
- ⚠️ **Auto-Sequence** → Belum support (hanya 1 show)

---

## ✅ CHECKLIST UPLOAD

1. ✅ Firmware updated dengan endpoint `/start1`, `/vol+`, `/vol-`
2. ✅ File `show1_data.h` sudah ada (70 steps, 183s)
3. ⬜ Upload ke ESP32 (115200 baud)
4. ⬜ Test akses `http://192.168.43.51/status`
5. ⬜ Buka `http://127.0.0.1:8000/monas-control`
6. ⬜ Klik **Start Show 1** → Pompa nyala sesuai pattern!

---

## 🐛 TROUBLESHOOTING

### ESP32 "Connection failed" di MONAS Control
**Fix**: Pastikan IP benar di `.env`
```env
ESP32_IP=192.168.43.51
```
Clear cache:
```bash
php artisan config:clear
php artisan cache:clear
```

### Show tidak play
1. Cek ESP32 Serial Monitor → ada log "🎬 SHOW 1 START"?
2. Cek `/status` → `"playing": true`?
3. Cek DMX cable → terhubung ke decoder 1?

### Volume tidak jalan
- DFPlayer optional (kalau ga ada, skip aja volume control)
- File audio harus di SD card DFPlayer (folder `mp3/0001.mp3`)

---

## 🚀 NEXT STEPS

Kalau mau tambah Show 2 dan Show 3:
1. Generate `show2_data.h` dan `show3_data.h` pakai `generate_custom_176ch.php`
2. Update firmware untuk include show2 dan show3
3. Tambah endpoint `/start2` dan `/start3`
4. MONAS Control otomatis detect 3 show!

---

**Author**: Kiro AI + User  
**Date**: 2026-12-18  
**Hardware**: ESP32 + 11 Decoders × 16CH = 176 Channels  
**Purpose**: Control POMPA pakai MONAS Control interface
