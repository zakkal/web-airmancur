# 🧪 Local Testing Guide - MQTT Version

## 🎯 Tujuan
Test sistem MQTT di PC lokal sebelum deploy ke VPS.

---

## 📋 Step 1: Install Mosquitto MQTT Broker (Windows)

### 1.1 Download Mosquitto
1. Download: https://mosquitto.org/download/
2. Pilih: **Windows 64-bit** (mosquitto-x.x.x-install-windows-x64.exe)
3. Install dengan default settings

### 1.2 Install as Windows Service
Mosquitto akan otomatis terinstall sebagai Windows Service.

### 1.3 Start Mosquitto
```cmd
net start mosquitto
```

Atau buka **Services** (Win+R → services.msc) → cari "Mosquitto Broker" → Start

### 1.4 Test Mosquitto
Open Command Prompt:

**Terminal 1 (Subscribe):**
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "test/topic"
```

**Terminal 2 (Publish):**
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_pub -h localhost -t "test/topic" -m "Hello MQTT!"
```

Jika Terminal 1 menerima "Hello MQTT!", berarti Mosquitto sudah jalan ✅

---

## 📋 Step 2: Configure Mosquitto (Allow Anonymous)

### 2.1 Edit Config
Buat file `C:\Program Files\mosquitto\mosquitto.conf`:

```conf
# Allow anonymous (for local testing only!)
allow_anonymous true

# Listener
listener 1883 0.0.0.0

# Log
log_dest file C:\Program Files\mosquitto\mosquitto.log
log_type all
```

### 2.2 Restart Mosquitto
```cmd
net stop mosquitto
net start mosquitto
```

---

## 📋 Step 3: Setup Laravel MQTT Version

### 3.1 Copy Database dari HTTP Version
```cmd
cd c:\projectwater\projectwater mqtt
copy "c:\projectwater\.env" ".env"
```

### 3.2 Update .env (MQTT Settings)
Edit `c:\projectwater\projectwater mqtt\.env`:

```env
# Database (sama dengan HTTP version)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projectwater
DB_USERNAME=root
DB_PASSWORD=

# MQTT Configuration (NEW)
MQTT_HOST=localhost
MQTT_PORT=1883
MQTT_USERNAME=
MQTT_PASSWORD=
MQTT_CLIENT_ID=laravel_fountain
MQTT_TIMEOUT=5
```

**Note:** `MQTT_USERNAME` dan `MQTT_PASSWORD` kosongkan (karena allow_anonymous true)

### 3.3 Install Dependencies (Sudah Done)
```cmd
cd "c:\projectwater\projectwater mqtt"
composer install
```
(Sudah dijalankan sebelumnya, skip jika sudah)

### 3.4 Clear Cache
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

## 📋 Step 4: Test Laravel MQTT Connection

### 4.1 Test via Artisan Tinker
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan tinker
```

Dalam tinker:
```php
// Test MQTT Service
$mqtt = app(App\Services\MqttService::class);
$connected = $mqtt->connect();
echo $connected ? "Connected!" : "Failed!";

// Test publish
$mqtt->publish('test/laravel', 'Hello from Laravel!');

// Check broker status
$status = $mqtt->getBrokerStatus();
print_r($status);

// Exit
exit
```

**Expected output:**
```
Connected!
Array
(
    [online] => 1
    [host] => localhost
    [port] => 1883
    [client_id] => laravel_fountain
)
```

### 4.2 Monitor MQTT Messages
Buka Command Prompt baru:
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "#" -v
```

Ini akan subscribe ke SEMUA topics. Anda akan lihat semua MQTT traffic.

---

## 📋 Step 5: Test ESP32 Simulator (Without Hardware)

Karena Anda belum punya ESP32 ready, kita buat simulator di Command Prompt.

### 5.1 Subscribe to Commands (Simulate ESP32)
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "esp32/cmd/d1/#" -v
```

Ini simulate ESP32 Decoder 1 listening to commands.

### 5.2 Send Command from Laravel
Buka Command Prompt baru:
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan tinker
```

```php
// Test send color command
$esp32 = app(App\Services\Esp32Service::class);
$esp32->setColor(255, 0, 0, 1, 1);  // Red, Decoder 1, Channel 1

// Test send effect command
$esp32->startEffect(1, 1, 1);  // Effect 1 (Rainbow), Decoder 1, Channel 1

// Test stop
$esp32->stopShow(1);

exit
```

**Expected:** Terminal yang subscribe akan menerima messages:
```
esp32/cmd/d1/color {"channel":1,"r":255,"g":0,"b":0,"timestamp":...}
esp32/cmd/d1/effect {"channel":1,"effect":1,"timestamp":...}
esp32/cmd/d1/stop {"timestamp":...}
```

---

## 📋 Step 6: Test Dashboard (Manual Control)

### 6.1 Start Laravel Server
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan serve
```

Server akan jalan di: http://127.0.0.1:8000

### 6.2 Monitor MQTT (Buka Terminal Baru)
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "esp32/#" -v
```

### 6.3 Open Dashboard
1. Open browser: http://127.0.0.1:8000
2. Login (jika ada auth)
3. Go to: **Manual Control**

### 6.4 Test Manual Control
1. Select:
   - Decoder: 1
   - Channel: 1
2. Set color: Red (255, 0, 0)
3. Click: **Apply** atau **Set Color**

**Expected:** Terminal MQTT subscriber akan menerima:
```
esp32/cmd/d1/color {"channel":1,"r":255,"g":0,"b":0,"timestamp":...}
```

### 6.5 Test Effect
1. Select effect: Rainbow (1)
2. Click: **Start Effect**

**Expected:** Terminal MQTT subscriber akan menerima:
```
esp32/cmd/d1/effect {"channel":1,"effect":1,"timestamp":...}
```

---

## 📋 Step 7: Test Show Playback

### 7.1 Create Test Show (Timer Editor)
1. Dashboard → **Timer Editor** (Show Decoder No Audio)
2. Create show:
   - Duration: 30 seconds
   - Add some LED keyframes
3. Save to Decoder 1

### 7.2 Play Show
1. Dashboard → **Show Decoder Config**
2. Find your show
3. Click: **Play Now**

**Expected:** Terminal MQTT subscriber akan menerima:
```
esp32/cmd/d1/show {"steps":[...], "timestamp":...}
```

---

## 📋 Step 8: Simulate ESP32 Response (Advanced)

Untuk test 2-way communication, kita bisa simulate ESP32 publish status:

### 8.1 Subscribe to Status (Simulate Laravel)
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "esp32/status/#" -v
```

### 8.2 Publish Status (Simulate ESP32)
Buka Command Prompt baru:
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_pub -h localhost -t "esp32/status/d1" -m "{\"decoder_id\":1,\"online\":true,\"ip\":\"192.168.1.100\",\"rssi\":-45,\"effect\":0,\"playing_show\":false,\"uptime\":120}"
```

**Expected:** Terminal subscriber akan menerima status message.

---

## ✅ Testing Checklist

- [ ] Mosquitto installed
- [ ] Mosquitto running (net start mosquitto)
- [ ] Laravel .env configured (MQTT settings)
- [ ] Laravel can connect to MQTT (tinker test)
- [ ] Laravel can publish to MQTT
- [ ] Dashboard manual control sends MQTT messages
- [ ] Timer Editor show playback sends MQTT messages
- [ ] MQTT messages received by subscriber (simulated ESP32)

---

## 🎯 Testing Summary

### What We Tested:
1. ✅ Mosquitto MQTT broker (Windows)
2. ✅ Laravel → MQTT connection
3. ✅ Laravel → MQTT publish (send commands)
4. ✅ Dashboard Manual Control → MQTT
5. ✅ Show Playback → MQTT
6. ✅ MQTT message format (JSON)

### What We Didn't Test (Need Real ESP32):
- ❌ ESP32 firmware (need upload to ESP32)
- ❌ ESP32 → MQTT connection
- ❌ ESP32 → DMX output (need DMX lights)
- ❌ 2-way communication (ESP32 status → Laravel)

---

## 🔥 Quick Test Commands

### Test MQTT Broker:
```cmd
# Terminal 1
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "#" -v

# Terminal 2
cd "C:\Program Files\mosquitto"
mosquitto_pub -h localhost -t "test" -m "hello"
```

### Test Laravel MQTT:
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan tinker
>>> $mqtt = app(App\Services\MqttService::class);
>>> $mqtt->connect();
>>> $mqtt->publish('test', 'hello from laravel');
>>> exit
```

### Test Dashboard:
```cmd
# Terminal 1 (Server)
cd "c:\projectwater\projectwater mqtt"
php artisan serve

# Terminal 2 (Monitor MQTT)
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "esp32/#" -v

# Terminal 3 (Browser)
start http://127.0.0.1:8000
```

---

## 🆘 Troubleshooting

### Mosquitto Won't Start
```cmd
# Check if service exists
sc query mosquitto

# Check logs
type "C:\Program Files\mosquitto\mosquitto.log"

# Reinstall Mosquitto
```

### Laravel Can't Connect to MQTT
```env
# Check .env
MQTT_HOST=localhost
MQTT_PORT=1883
MQTT_USERNAME=
MQTT_PASSWORD=

# Clear cache
php artisan config:clear
```

### No MQTT Messages Received
```cmd
# Check Mosquitto running
net start mosquitto

# Check port 1883
netstat -an | findstr 1883

# Test with mosquitto_pub manually
```

---

## 🎊 Next Steps After Local Testing

Jika local testing berhasil:
1. ✅ Deploy ke VPS (follow `VPS_DEPLOYMENT_GUIDE.md`)
2. ✅ Upload ESP32 firmware (follow `ESP32_MQTT_SETUP.md`)
3. ✅ Test dengan real hardware

---

**Created:** 2026-11-16  
**Status:** Ready for Local Testing ✅
