# 🚀 QUICKSTART - Mirror Wave (9 Decoder)

## 3 Langkah Cepat!

### 1️⃣ UPLOAD
```
Arduino IDE → Open → standalone_9DECODER_MIRROR.ino
Board: ESP32 Dev Module
Port: Pilih COM port ESP32
Click Upload ⬆️
```

### 2️⃣ CEK SERIAL MONITOR
```
Baud Rate: 115200
Tunggu sampai muncul:

========================================
🌊 MIRROR WAVE - 9 DECODER
========================================
✅ DMX initialized!
✅ WiFi Connected!
IP Address: 192.168.43.52
✅ mDNS responder started!
Access via: http://lights.local/
✅ Web server started!
========================================
🎯 READY! Manual start only.
Visit: http://lights.local/ OR http://192.168.43.52/
Pattern: Mirror Wave (Symmetrical)
Duration: 1:44 | Auto Loop: YES
========================================
```

### 3️⃣ BUKA & START!
```
Browser → http://lights.local/
atau
Browser → http://192.168.43.52/

Click ▶️ START button
```

---

## 🌊 Apa Yang Terjadi?

### Mirror Wave Pattern:
```
Detik 00-04:  Decoder 1,9 ON (paling luar) ████░░░░░████
Detik 04-08:  Decoder 2,8 ON              ░███░░░░░███░
Detik 08-12:  Decoder 3,7 ON              ░░██░░░░██░░
Detik 12-16:  Decoder 4,6 ON              ░░░█░░░█░░░░
Detik 16-20:  Decoder 5 ON (tengah)       ░░░░░█░░░░░░

Lalu WAVE BALIK (tengah ke luar):
Detik 20-24:  Decoder 4,6 ON              ░░░█░░░█░░░░
Detik 24-28:  Decoder 3,7 ON              ░░██░░░██░░░
Detik 28-32:  Decoder 2,8 ON              ░███░░░░███░
Detik 32-36:  Decoder 1,9 ON              ████░░░░████

Lalu repeat + special patterns!
Total: 1:44, otomatis LOOP!
```

---

## 🎯 Pattern Summary

**SYMMETRICAL (Mirrored Left-Right):**
- Decoder 1 & 9 = Paling luar (mirror!)
- Decoder 2 & 8 = Layer 2 (mirror!)
- Decoder 3 & 7 = Layer 3 (mirror!)
- Decoder 4 & 6 = Layer 4 (mirror!)
- Decoder 5 = Center (tengah)

**Wave Type:**
- IN: Luar → Tengah (1,9 → 5)
- OUT: Tengah → Luar (5 → 1,9)
- Repeat dengan variasi
- Finale dengan ALL ON + special patterns

---

## 🌐 Control Options

### Via Browser:
- **Main Page**: `http://lights.local/`
- **START**: `http://lights.local/start`
- **STOP**: `http://lights.local/stop`
- **STATUS**: `http://lights.local/status` (JSON)

### Via Button (GPIO 4):
- Press = Toggle (START/STOP)

---

## ⚙️ Hardware Setup

### Decoder Addresses (PENTING!):
```
Decoder 1 → DMX Address: 1
Decoder 2 → DMX Address: 31
Decoder 3 → DMX Address: 61
Decoder 4 → DMX Address: 91
Decoder 5 → DMX Address: 121
Decoder 6 → DMX Address: 151
Decoder 7 → DMX Address: 181
Decoder 8 → DMX Address: 211
Decoder 9 → DMX Address: 241
```

Setiap decoder pakai **30 channels** (Address = Previous + 30).

### ESP32 Connections:
```
DMX TX  → GPIO 16
DMX RX  → GPIO 17
LED     → GPIO 2 (built-in)
BUTTON  → GPIO 4 (optional)
```

---

## ❓ Quick Troubleshooting

### Web tidak bisa dibuka?
```
✅ Try: http://lights.local/
✅ Check IP di Serial Monitor
✅ Pastikan PC/HP di WiFi "zakkal"
✅ Restart ESP32
```

### Pattern tidak mirror?
```
✅ Check decoder addresses (harus sesuai di atas!)
✅ Check DMX cable urutan
✅ Verify DIP switch settings decoder
```

### ESP32 crash/hang?
```
Firmware ini ULTRA STABLE!
Kalau crash:
✅ Check power supply (5V stable)
✅ Upload ulang firmware
✅ Check Serial Monitor untuk error
```

---

## 🎉 Success Indicators

Kalau berhasil, kamu akan lihat:

**Serial Monitor:**
```
🎯 READY! Manual start only.
```

**Browser:**
```
🌊 MIRROR WAVE CHOREOGRAPHY 🌊
Layout: L3-L2-L1-LC-C-RC-R1-R2-R3
[Decoder boxes 1-9 displayed]
Wave: Luar → Tengah → Luar (Mirror)

▶️ START    ⏹️ STOP buttons

Status: STOPPED ⏹️
```

**After START:**
```
Status: PLAYING ▶️
Elapsed: 0:04
Step: 2/27

Decoder pattern:
- 1,9 light up (edges)
- Then 2,8 light up
- Then 3,7 light up
- etc.
```

---

## 🔥 Pro Tips

1. **Use mDNS**: `http://lights.local/` lebih reliable daripada IP
2. **Check Serial Monitor**: Always check untuk actual IP address
3. **Button Control**: GPIO 4 buat manual toggle (convenient!)
4. **Auto Loop**: Show akan restart otomatis setelah 1:44
5. **Status JSON**: Use `/status` endpoint untuk monitoring

---

## 📞 Still Issues?

Read full documentation:
- `README.md` - Complete guide
- Or ask for help!

---

**Upload sekarang dan nikmati MIRROR WAVE show! 🌊🎆**

Firmware ini **ULTRA STABLE** - based on working 11 decoder code!
