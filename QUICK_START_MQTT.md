# 🚀 QUICK START: Laravel + ESP32 MQTT System

## 📦 APA YANG ANDA BUTUHKAN

### Software (di Laptop):
1. ✅ **Mosquitto MQTT Broker** - Download dari https://mosquitto.org/download/
2. ✅ **PHP + Composer** - Untuk Laravel
3. ✅ **Arduino IDE** - Untuk upload firmware ESP32
4. ✅ **Git Bash / CMD** - Terminal

### Hardware:
1. ✅ ESP32 (ESP32-D0WD-V3, bukan S3!)
2. ✅ MAX485 / RS485 Module (untuk DMX)
3. ✅ 7 × DMX Decoder (30 channel per decoder)
4. ✅ WiFi Router (ESP32 + Laptop harus 1 jaringan)

---

## ⚡ SETUP CEPAT (5 Menit!)

### STEP 1: Install Mosquitto MQTT Broker

1. Download: https://mosquitto.org/download/ (Windows 64-bit)
2. Install ke `C:\Program Files\mosquitto`
3. Buat config file `C:\Program Files\mosquitto\mosquitto.conf`:

```conf
listener 1883
allow_anonymous true
log_dest stdout
log_type all
```

4. Test run:
```cmd
cd C:\Program Files\mosquitto
mosquitto -v -c mosquitto.conf
```

**Expected output:**
```
1734423000: mosquitto version 2.x starting
1734423000: Opening ipv4 listen socket on port 1883.
```

✅ Jika muncul output ini = **Broker berhasil running!**

---

### STEP 2: Setup Laravel

1. **Install dependencies:**
```cmd
cd "c:\projectwater\projectwater mqtt"
composer install
npm install
```

2. **Copy .env file:**
```cmd
copy .env.example .env
```

3. **Edit `.env` file:**
```env
MQTT_HOST=localhost
MQTT_PORT=1883
MQTT_USERNAME=
MQTT_PASSWORD=
```

4. **Generate key & migrate database:**
```cmd
php artisan key:generate
php artisan migrate
```

5. **Start Laravel dev server:**
```cmd
php artisan serve --host=0.0.0.0 --port=8000
```

✅ Laravel now running at: `http://192.168.43.51:8000`

---

### STEP 3: Upload ESP32 Firmware

1. **Cek IP Laptop (untuk MQTT_SERVER):**
```cmd
ipconfig
```
Catat **IPv4 Address** (contoh: `192.168.43.100`)

2. **Edit Firmware:**
Buka `esp32_dmx_mqtt\esp32_dmx_mqtt.ino`, edit:

```cpp
const char* WIFI_SSID = "zakkal";           // ✅ SSID WiFi
const char* WIFI_PASSWORD = "zakkal0306";   // ✅ Password WiFi
const char* MQTT_SERVER = "192.168.43.100"; // ✅ IP Laptop!
const int MQTT_PORT = 1883;
```

3. **Upload ke ESP32:**
- **Board:** ESP32 Dev Module (NOT S3!)
- **Upload Speed:** 115200 (NOT 921600!)
- **Port:** COM7 (sesuaikan)
- Hold **BOOT button** saat upload

4. **Cek Serial Monitor (115200 baud):**
```
Connecting to WiFi...
✓ WiFi connected
IP: 192.168.43.51
Connecting to MQTT broker (192.168.43.100:1883)...
✓ MQTT connected
✓ Subscribed to: esp32/cmd/d1/+
✓ Subscribed to: esp32/cmd/d2/+
...
```

✅ Jika muncul `✓ MQTT connected` = **ESP32 berhasil!**

---

## 🎯 TESTING SYSTEM

### Test 1: Check All Components

```cmd
cd "c:\projectwater\projectwater mqtt"
CHECK_MQTT_STATUS.bat
```

Ini akan cek:
- ✅ MQTT Broker running?
- ✅ Laravel dependencies installed?
- ✅ Laravel .env configured?
- ✅ MQTT connection working?

---

### Test 2: Manual MQTT Command

**Terminal 1 - Start Broker:**
```cmd
START_MQTT_BROKER.bat
```

**Terminal 2 - Send Test Command:**
```cmd
TEST_MQTT_PUBLISH.bat
```

Pilih test:
- `1` = Red color
- `2` = Green color
- `3` = Blue color
- `6` = Rainbow effect

**Cek ESP32 Serial Monitor** - harus ada output:
```
MQTT: Received [esp32/cmd/d1/color] (45 bytes)
Decoder 1, Command: color
Color: Decoder=1, Ch=1 (Abs=1), RGB=(255,0,0)
DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0
```

✅ Jika muncul = **MQTT communication SUCCESS!**

---

### Test 3: Laravel Web Play Button

1. **Buka browser:** `http://192.168.43.51:8000`

2. **Login** (jika perlu)

3. **Klik Show 3 "RASA SAYANGE"**

4. **Klik tombol PLAY**

5. **Cek ESP32 Serial Monitor:**
```
MQTT: Received [esp32/cmd/d1/show] (1234 bytes)
Show: Decoder=1, Loading steps...
Show: Loaded 42 steps
Show started
```

✅ Jika ada output ini = **Play button WORKING!**

---

## 🐛 TROUBLESHOOTING

### Problem: Play Button Tidak Merespons

**Diagnose:**
```cmd
CHECK_MQTT_STATUS.bat
```

**Common fixes:**

1. **MQTT Broker mati:**
```cmd
START_MQTT_BROKER.bat
```

2. **ESP32 IP salah:**
Edit `MQTT_SERVER` di firmware, re-upload

3. **Laravel .env salah:**
```env
MQTT_HOST=localhost   # Bukan 127.0.0.1!
```

4. **Show 3 data corrupted:**
```cmd
php artisan tinker
```
```php
$show = \App\Models\Show::find(3);
echo $show->name . "\n";
echo "Keyframes: " . $show->keyframes->count() . "\n";
```

---

### Problem: ESP32 Tidak Connect ke MQTT

**Cek Serial Monitor (115200 baud):**

**Error:** `✗ MQTT connection failed (rc=-2)`

**Solution:**
- Cek `MQTT_SERVER` IP benar (harus IP laptop!)
- Cek MQTT Broker running (`netstat -ano | findstr :1883`)
- Cek ESP32 dan Laptop dalam 1 WiFi

---

### Problem: DMX Tidak Keluar

**Cek wiring:**
```
ESP32 GPIO16 (TX) → MAX485 DI
ESP32 GPIO17 (RX) → MAX485 RO  
ESP32 GND         → MAX485 GND
MAX485 A          → DMX+ (Decoder)
MAX485 B          → DMX- (Decoder)
```

**Cek firmware:**
```cpp
#define DMX_TX_PIN 16  // ✅ GPIO16
#define DMX_RX_PIN 17  // ✅ GPIO17
dmx_port_t dmxPort = DMX_NUM_1;  // ✅ UART1
```

---

## 📂 FILE STRUCTURE

```
c:\projectwater\projectwater mqtt\
│
├── 📄 START_MQTT_BROKER.bat        → Start Mosquitto broker
├── 📄 CHECK_MQTT_STATUS.bat        → Diagnostic tool
├── 📄 TEST_MQTT_PUBLISH.bat        → Manual MQTT test
├── 📄 DEBUG_LARAVEL_PLAY_BUTTON.md → Detailed troubleshooting
│
├── esp32_dmx_4channel\
│   └── esp32_dmx_mqtt\
│       └── 📄 esp32_dmx_mqtt.ino   → Firmware MQTT (7 decoder)
│
├── app\Services\
│   ├── 📄 MqttService.php          → Laravel MQTT client
│   └── 📄 Esp32Service.php         → ESP32 control service
│
├── config\
│   └── 📄 mqtt.php                 → MQTT config
│
└── .env                            → Environment config
```

---

## 🎮 DAILY USAGE

### Morning Routine (Start System):

**Terminal 1 - MQTT Broker:**
```cmd
cd "c:\projectwater\projectwater mqtt"
START_MQTT_BROKER.bat
```
(Biarkan running!)

**Terminal 2 - Laravel:**
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan serve --host=0.0.0.0
```
(Biarkan running!)

**ESP32:**
- Colok USB / Power Supply
- Wait 5 seconds
- Should auto-connect to WiFi + MQTT

**Browser:**
- Open `http://192.168.43.51:8000`
- Control air mancur!

---

### Evening Routine (Stop System):

1. Close browser
2. Ctrl+C di terminal Laravel
3. Ctrl+C di terminal MQTT Broker
4. Cabut power ESP32

✅ Done!

---

## 🚨 QUICK REFERENCE

| Task | Command |
|------|---------|
| Start MQTT Broker | `START_MQTT_BROKER.bat` |
| Check System Status | `CHECK_MQTT_STATUS.bat` |
| Test MQTT Manually | `TEST_MQTT_PUBLISH.bat` |
| Start Laravel | `php artisan serve --host=0.0.0.0` |
| Check IP Laptop | `ipconfig` |
| Check Port 1883 | `netstat -ano \| findstr :1883` |
| ESP32 Serial Monitor | Arduino IDE → 115200 baud |
| Laravel Tinker | `php artisan tinker` |

---

## 📞 NEED HELP?

Jalankan diagnostic dan kirim hasilnya:

```cmd
CHECK_MQTT_STATUS.bat > diagnosis.txt
```

Sertakan juga:
1. ESP32 Serial Monitor output (copy semua)
2. Browser Console (F12 → Console tab)
3. Output `php artisan tinker` → `Show::find(3)`

---

## 💡 PRO TIPS

1. **Auto-start broker:** Tambahkan `START_MQTT_BROKER.bat` ke Windows Startup
2. **Monitor MQTT:** Pakai MQTT Explorer (GUI tool) untuk debug
3. **Multiple ESP32:** Ganti `MQTT_CLIENT_ID` di firmware (must be unique!)
4. **VPS Deployment:** Ganti `MQTT_HOST` di `.env` dengan IP/domain VPS

---

## ✅ SUCCESS INDICATORS

Semua ini harus ada untuk system berfungsi:

- [ ] ✅ `netstat -ano | findstr :1883` → Ada output
- [ ] ✅ ESP32 Serial Monitor → `✓ MQTT connected`
- [ ] ✅ Laravel web → `http://192.168.43.51:8000` accessible
- [ ] ✅ Play button → ESP32 Serial shows MQTT messages
- [ ] ✅ DMX output → Decoder lampu nyala

Jika semua ✅ = **SYSTEM READY TO ROCK!** 🎉
