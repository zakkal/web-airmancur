# 🌐 CARA NYALAIN WEB INTERFACE - MQTT MODE

## ✅ PREREQUISITES

1. **ESP32 udah running** dengan kode MQTT yang baru
2. **Mosquitto MQTT Broker** udah jalan di PC (192.168.1.4:1883)
3. **Laravel** udah terinstall (PHP + Composer)
4. **Database MySQL** udah jalan

---

## 📋 STEP-BY-STEP

### **STEP 1: Start MQTT Broker (Mosquitto)**

Pastikan Mosquitto sudah jalan di background:

```cmd
REM Cek apakah Mosquitto sudah jalan
netstat -ano | findstr ":1883"
```

Kalau belum jalan, start Mosquitto:
```cmd
net start mosquitto
```

---

### **STEP 2: Start Laravel Web Server**

Buka **Command Prompt** di folder `c:\projectwater\projectwater mqtt\`:

**Option A: Pakai Batch File (Mudah)**
```cmd
cd "c:\projectwater\projectwater mqtt"
START_WEB.bat
```

**Option B: Manual Command**
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan serve --host=0.0.0.0 --port=8000
```

Tunggu sampai muncul:
```
Starting Laravel development server: http://0.0.0.0:8000
```

---

### **STEP 3: Buka Web Browser**

Buka browser dan akses:

```
http://localhost:8000
```

atau

```
http://192.168.1.4:8000
```

(dari device lain di network yang sama)

---

## 🎮 CARA PAKAI WEB INTERFACE

### **1. Manual Control Page**

URL: `http://localhost:8000/manual-control`

**Features:**
- ✅ Pilih **Decoder (1-7)** dan **Channel (1-30)**
- ✅ Set warna RGB dengan color picker
- ✅ Control brightness per channel
- ✅ Test effect (Rainbow, Police, Strobe, dll)
- ✅ Control pump ON/OFF

**Test Commands:**
1. Pilih Decoder: **1**
2. Pilih Channel: **1**
3. Set Color: **RED (255,0,0)**
4. Click **Set Color**
5. → Lampu channel 1 harus nyala MERAH ✅

---

### **2. Decoder Management Page**

URL: `http://localhost:8000/decoder-management`

**Features:**
- ✅ Manage 7 decoders sekaligus
- ✅ Monitor active channels per decoder
- ✅ Quick test per decoder
- ✅ All On/Off per decoder

---

### **3. Effect Tester Page**

URL: `http://localhost:8000/effect-tester`

**Features:**
- ✅ Test 9 built-in effects
- ✅ Control effect speed
- ✅ Control master brightness
- ✅ Test per channel atau all channels

**Test Effect:**
1. Pilih Decoder: **1**
2. Pilih Channel: **1**
3. Select Effect: **Police (9)**
4. Click **Start Effect**
5. → Lampu kedip RED-BLUE-RED-BLUE ✅

---

### **4. Choreography Editor Page**

URL: `http://localhost:8000/choreography-editor`

**Features:**
- ✅ Create multi-channel shows
- ✅ Timeline-based keyframe editor
- ✅ Save shows to database
- ✅ Play saved shows

---

### **5. Show Manager Page**

URL: `http://localhost:8000/show-manager`

**Features:**
- ✅ Browse all saved shows
- ✅ Play/Stop shows
- ✅ Schedule shows with timer
- ✅ Delete shows

---

## 🧪 TESTING WEB → MQTT → ESP32

### **Test 1: Manual Color Control**

1. Web: Buka `http://localhost:8000/manual-control`
2. Web: Decoder=1, Channel=1, RGB=(255,0,0) → Click "Set Color"
3. PC: Mosquitto menerima message di topic `esp32/cmd/d1/color`
4. ESP32: Serial Monitor show: `MQTT: Received [esp32/cmd/d1/color]`
5. ESP32: Serial Monitor show: `DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0`
6. **Lampu: Nyala MERAH ✅**

### **Test 2: Effect Control**

1. Web: Buka `http://localhost:8000/effect-tester`
2. Web: Decoder=1, Channel=1, Effect=9 (Police) → Click "Start"
3. PC: Mosquitto menerima message di topic `esp32/cmd/d1/effect`
4. ESP32: Serial Monitor show: `Effect 9 → Channel 1 | RGB=(255,0,0)`
5. **Lampu: Kedip RED-BLUE-RED-BLUE ✅**

### **Test 3: All Off**

1. Web: Click "All Off" button
2. PC: Mosquitto menerima message di topic `esp32/cmd/d1/alloff`
3. ESP32: Serial Monitor show: `All Off: Decoder=1`
4. **Lampu: Mati semua ✅**

---

## 🔍 TROUBLESHOOTING

### ❌ Web tidak bisa connect ke MQTT

**Check:**
```cmd
REM 1. Cek Mosquitto jalan
netstat -ano | findstr ":1883"

REM 2. Test publish manual
mosquitto_pub -h 192.168.1.4 -t "test/topic" -m "hello"

REM 3. Cek Laravel log
tail -f storage/logs/laravel.log
```

**Fix:**
- Restart Mosquitto: `net stop mosquitto` → `net start mosquitto`
- Cek IP PC: `ipconfig` → pastikan 192.168.1.4
- Cek firewall: Allow port 1883

---

### ❌ Lampu tidak nyala dari web

**Check:**
1. ESP32 Serial Monitor → Ada log "MQTT: Received" ?
2. ESP32 Serial Monitor → Ada log "DMX Output" ?
3. MQTT Broker → Publish test manual works?

**Debug:**
```cmd
REM Monitor semua MQTT traffic
mosquitto_sub -h 192.168.1.4 -t "#" -v
```

---

### ❌ Web error "Connection refused"

**Fix:**
1. Pastikan Laravel web server jalan (START_WEB.bat)
2. Cek port 8000 tidak dipakai aplikasi lain
3. Restart Laravel server

---

## 📊 MONITORING

### **Monitor MQTT Traffic**
```cmd
REM Monitor semua topic
mosquitto_sub -h 192.168.1.4 -t "#" -v

REM Monitor decoder 1 commands only
mosquitto_sub -h 192.168.1.4 -t "esp32/cmd/d1/#" -v

REM Monitor ESP32 status
mosquitto_sub -h 192.168.1.4 -t "esp32/status" -v
```

### **Monitor Laravel Logs**
```cmd
cd "c:\projectwater\projectwater mqtt"
type storage\logs\laravel.log
```

### **Monitor ESP32 Serial**
Arduino IDE → Serial Monitor (115200 baud)

---

## 🚀 DEPLOYMENT KE VPS (NANTI)

Setelah testing lokal OK, deploy ke VPS:

1. **Copy project ke VPS**
2. **Update .env di VPS:**
   ```
   MQTT_HOST=localhost    # VPS jadi MQTT broker
   MQTT_PORT=1883
   ```
3. **ESP32 update WiFi:**
   ```cpp
   const char* MQTT_SERVER = "vps.yourdomain.com";  // VPS IP/domain
   ```
4. **Start services di VPS:**
   - Mosquitto MQTT Broker
   - Laravel (Nginx + PHP-FPM)
   - MySQL Database

5. **Access dari mana aja:**
   ```
   http://vps.yourdomain.com
   ```

---

## ✅ SUMMARY

**Architecture:**
```
┌─────────────┐        MQTT         ┌─────────────┐        DMX        ┌─────────────┐
│   Laravel   │ ───────────────────> │   ESP32     │ ───────────────> │   Decoder   │
│  Web (8000) │  192.168.1.4:1883   │  (MQTT)     │    GPIO 16/17    │  (30 CH)    │
└─────────────┘                      └─────────────┘                   └─────────────┘
      ▲                                     │
      │                                     │
  Browser                          ┌────────┴────────┐
                                   │  MAX3485 DMX    │
                                   │  Transceiver    │
                                   └─────────────────┘
```

**Flow:**
1. User click button di web → Laravel
2. Laravel publish MQTT message → Mosquitto Broker
3. ESP32 subscribe message → Proses command
4. ESP32 send DMX signal via MAX3485 → Decoder
5. Decoder control lampu → **NYALA! ✅**

---

## 📞 NEED HELP?

Kalau ada error, cek:
1. Serial Monitor ESP32 (ada error?)
2. Laravel log (storage/logs/laravel.log)
3. MQTT traffic (mosquitto_sub -h 192.168.1.4 -t "#" -v)

Selamat mencoba! 🎉
