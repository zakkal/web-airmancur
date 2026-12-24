# 📤 CARA UPLOAD ESP32 DMX MQTT SKETCH

## ⚙️ KONFIGURASI SUDAH BENAR ✅

**WiFi:**
- SSID: `Camp Zuzu`
- Password: `imtek12345`

**MQTT Broker:**
- Server: `192.168.1.17` (IP Laptop Anda)
- Port: `1883`

**DMX:**
- TX Pin: GPIO 16
- RX Pin: GPIO 17
- Total Channels: 210 (7 decoders × 30 channels)

---

## 📋 LANGKAH-LANGKAH UPLOAD

### 1️⃣ Buka Arduino IDE

### 2️⃣ Install Library yang Dibutuhkan
**Tools → Manage Libraries...**

Install library berikut:
- ✅ `PubSubClient` by Nick O'Leary (untuk MQTT)
- ✅ `ArduinoJson` by Benoit Blanchon (versi 6.x)
- ✅ `esp_dmx` by Mitch Weisbrod (WAJIB! Library DMX yang proven working)

**Cara install esp_dmx:**
1. Search "esp_dmx" di Library Manager
2. Install versi terbaru
3. Atau download dari: https://github.com/someweisguy/esp_dmx

### 3️⃣ Buka Sketch
**File → Open → Navigate ke:**
```
c:\projectwater\projectwater mqtt\esp32_dmx_4channel\esp32_dmx_mqtt\esp32_dmx_mqtt.ino
```

### 4️⃣ Pilih Board & Port
**Tools → Board:**
- Pilih `ESP32 Dev Module` atau board ESP32 yang sesuai

**Tools → Port:**
- Pilih COM port ESP32 (contoh: COM3, COM4, dst)
- Kalau gak muncul, install driver CH340/CP2102

### 5️⃣ Upload
Klik tombol **Upload** (→) atau **Ctrl+U**

**⏳ Tunggu sampai selesai compile & upload**

### 6️⃣ Buka Serial Monitor
**Tools → Serial Monitor** atau **Ctrl+Shift+M**

**Set Baud Rate: 115200**

---

## 🖥️ APA YANG HARUS MUNCUL DI SERIAL MONITOR

```
========================================
ESP32 DMX MQTT Controller
7 Decoders | 210 DMX Channels
========================================

[INIT] Starting...
[INIT] Free heap: XXXXX bytes

[DMX] Initializing DMX...
[DMX] TX Pin: 16, RX Pin: 17
[DMX] ✓ DMX initialized successfully!

[WiFi] Connecting to Camp Zuzu...
[WiFi] ......
[WiFi] ✓ Connected!
[WiFi] IP Address: 192.168.1.XXX  <-- CATAT IP INI!
[WiFi] Signal: -45 dBm (Excellent)

[MQTT] Connecting to 192.168.1.17:1883...
[MQTT] ✓ Connected!
[MQTT] Subscribed to: esp32/cmd/d1/#
[MQTT] Subscribed to: esp32/cmd/d2/#
... (sampai d7)

[READY] All systems operational!
[STATUS] Published status to esp32/status
```

---

## ✅ CHECKLIST SETELAH UPLOAD

- [ ] WiFi connected (dapat IP address)
- [ ] MQTT connected (ke 192.168.1.17:1883)
- [ ] DMX initialized (TX=16, RX=17)
- [ ] Subscribed to 7 decoder topics (d1-d7)
- [ ] Free heap > 100KB (memory cukup)

---

## ❌ TROUBLESHOOTING

### WiFi tidak connect
- ❌ **Error:** `[WiFi] Failed to connect`
- ✅ **Fix:** 
  - Cek SSID dan password di sketch (line 28-29)
  - Restart router
  - Cek jarak ESP32 ke router

### MQTT tidak connect
- ❌ **Error:** `[MQTT] Connection failed, rc=-2`
- ✅ **Fix:**
  - Cek Mosquitto running di laptop: `sc query mosquitto`
  - Cek firewall Windows (allow port 1883)
  - Pastikan IP laptop benar (192.168.1.17)

### DMX tidak init
- ❌ **Error:** `[DMX] Failed to install driver`
- ✅ **Fix:**
  - Pastikan library `esp_dmx` ter-install
  - Cek pin DMX tidak bentrok dengan hardware lain
  - Restart ESP32

### Upload gagal
- ❌ **Error:** `A fatal error occurred: Failed to connect`
- ✅ **Fix:**
  - Hold tombol BOOT di ESP32 saat upload dimulai
  - Ganti kabel USB (pake yang bagus)
  - Install driver CH340: https://sparks.gogo.co.nz/ch340.html

---

## 📝 SETELAH UPLOAD BERHASIL

1. **Catat IP Address ESP32** dari Serial Monitor (contoh: 192.168.1.55)

2. **JANGAN UPDATE `.env`** - tetap pake localhost karena MQTT broker di laptop!
   ```
   MQTT_HOST=127.0.0.1  <-- TETAP INI!
   ```

3. **Test MQTT dari laptop:**
   ```
   cd "c:\projectwater\projectwater mqtt"
   .\test_dmx_simple.bat
   ```

4. **Monitor MQTT traffic:**
   - Run: `mosquitto_sub -h localhost -t esp32/# -v`
   - Lihat semua message dari/ke ESP32

5. **Start Laravel server:**
   ```
   cd "c:\projectwater\projectwater mqtt"
   .\auto_start_controller.bat
   ```

6. **Buka browser:** http://localhost:8000

7. **Test dari web:**
   - Buka halaman Manual Control
   - Coba nyalain decoder 1, channel 1
   - Lihat lampu nyala!

---

## 🎯 NEXT STEPS

- [ ] Upload sketch ke ESP32
- [ ] Verify Serial Monitor output
- [ ] Catat IP ESP32
- [ ] Test MQTT dengan `test_dmx_simple.bat`
- [ ] Start Laravel server
- [ ] Test dari web interface
- [ ] Setup pump control di Show Decoder Editor

**Good luck! 🚀**
