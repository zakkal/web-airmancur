# 🚀 UPLOAD FIRMWARE - 11 DECODER × 30 CHANNEL

## ✅ READY TO UPLOAD!

**Hardware:** 11 Decoders × 30 Channels = **330 Total Channels**

**Choreography:**
1. Build Up: Ch 1→330 (cepat, tetap nyala)
2. Hold 8 detik (semua ON)
3. Build Down: Ch 330→1 (cepat)
4. Hold OFF 8 detik
5. Random Sparkle (70 channel aktif)

---

## 📋 UPLOAD STEPS:

### 1. Arduino IDE Settings:
```
Board: ESP32S3 Dev Module
Flash Size: 16MB (128Mb)
Partition Scheme: Default 4MB with spiffs
PSRAM: OPI PSRAM
Upload Speed: 921600
Port: COM5
```

### 2. Upload:
- Open `standalone_11DECODER_30CH.ino`
- Click Upload (Ctrl+U)
- Wait for "Done uploading"

### 3. Set Decoder Addresses:
See `DECODER_ADDRESS_30CH.md` for DIP switch settings

### 4. Test:
- Open Serial Monitor (115200 baud)
- Check WiFi connection
- Open browser: `http://192.168.43.51/`
- Test Show 1 button

---

## 🎵 SHOW INFO:

- **Show 1:** TANAH AIRKU (3:11 / 191s) - Track 1
- **Show 2:** BUNGONG JEUMPA (3:09 / 189s) - Track 2
- **Show 3:** RASA SAYANGE (2:45 / 165s) - Track 3

---

## 🔧 HARDWARE:

- **ESP32:** GPIO16=TX, GPIO17=RX (DMX)
- **DFPlayer:** GPIO26=RX, GPIO25=TX
- **WiFi:** zakkal / zakkal0306
- **IP:** 192.168.43.51

---

**SIAP UPLOAD!** 🚀💧
