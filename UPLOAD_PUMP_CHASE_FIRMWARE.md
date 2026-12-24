# 🚀 Upload Firmware ESP32 - Pump Chase Effect

## 📋 Langkah Upload

### 1. Buka Arduino IDE
- Jalankan Arduino IDE di Windows

### 2. Buka File Firmware
```
File → Open → c:\projectwater\projectwater mqtt\esp32_dmx_4channel\esp32_dmx_mqtt\esp32_dmx_mqtt.ino
```

### 3. Pilih Board dan Port
```
Tools → Board → ESP32 Arduino → ESP32 Dev Module
Tools → Port → COM44
```

### 4. Upload
```
Sketch → Upload
atau tekan Ctrl+U
```

### 5. Tunggu Upload Selesai
- Progress bar akan muncul
- Tunggu sampai muncul "Hard resetting via RTS pin..."
- Status: "Done uploading"

### 6. Buka Serial Monitor (Opsional - untuk debug)
```
Tools → Serial Monitor
Set Baud Rate: 115200
```

**Expected Output**:
```
=================================
ESP32 DMX Controller - MQTT Mode
=================================
7 Decoders × 30 Channels = 210 Total
RGB Order: BGR (Ch1=B, Ch2=G, Ch3=R)
✓ All 210 channels initialized to OFF
✓ DMX initialized with esp_dmx library
Connecting to WiFi.....
✓ WiFi connected
IP: 192.168.1.xxx
✓ MQTT Connected
=================================
✓ ESP32 READY
=================================
```

---

## ✅ Verifikasi Effect 10 Tersedia

Setelah upload selesai, ESP32 sekarang memiliki:
- **Effect 1**: Rainbow
- **Effect 2**: Strobe
- **Effect 3**: Fade
- **Effect 4**: Chase
- **Effect 5**: Blink
- **Effect 6**: Wave
- **Effect 7**: Fire
- **Effect 8**: Ocean
- **Effect 9**: Police
- **Effect 10**: Pump Chase ✨ (BARU!)

---

## 🧪 Test Effect 10

### Dari Manual Control:
1. Buka browser: `http://localhost:8000`
2. Menu: **Manual Control**
3. Klik button **"Pump Chase"**
4. Atur **Speed**: 100 (maximum speed)
5. Klik **"Apply Effect"** untuk Decoder 1

### Dari Choreography Editor:
1. Menu: **Choreography Editor**
2. Drag effect **💧 Pump Chase** ke timeline
3. Atur timing dan speed
4. Save dan Play

### Expected Behavior:
- Channel 1 ON → Channel 2 ON → ... → Channel 30 ON
- Semua channel tetap ON sampai channel 30 nyala
- Pas channel 30 ON, semua channel (1-30) langsung OFF bersamaan
- Pattern repeat terus menerus
- Speed SANGAT CEPAT (seperti Police effect)

---

## 🐛 Troubleshooting

### Upload Error: "Failed to connect"
```bash
# Solusi 1: Tekan tombol BOOT di ESP32 saat upload dimulai
# Solusi 2: Cek kabel USB
# Solusi 3: Restart ESP32 (tekan tombol RESET)
```

### ESP32 Tidak Connect ke WiFi
```bash
# Cek credentials WiFi di code:
WIFI_SSID = "Camp Zuzu"
WIFI_PASSWORD = "imtek12345"

# Pastikan WiFi aktif dan ESP32 dalam jangkauan
```

### MQTT Tidak Connect
```bash
# Cek MQTT broker running:
cd c:\projectwater\projectwater mqtt
mosquitto -c mosquitto.conf -v

# Cek IP laptop di code:
MQTT_SERVER = "192.168.1.17"  # Sesuaikan dengan IP laptop
```

### Effect Tidak Jalan
```bash
# 1. Cek Serial Monitor untuk error
# 2. Test effect sederhana dulu (Police effect)
# 3. Cek DMX wiring ke decoder
```

---

## 📝 Notes

- Upload butuh waktu ~30-60 detik
- ESP32 akan restart otomatis setelah upload
- Effect 10 langsung tersedia tanpa perlu restart web server
- Kalau gagal upload, coba 2-3x lagi sambil tekan tombol BOOT

