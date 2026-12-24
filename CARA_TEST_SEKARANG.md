# 🚀 Cara Test MQTT Sekarang (Local PC)

## ⚡ Quick Start - 5 Langkah

---

## 📋 Step 1: Install Mosquitto (5 menit)

1. **Download Mosquitto:**
   - Link: https://mosquitto.org/download/
   - Pilih: **Windows 64-bit**
   - File: `mosquitto-x.x.x-install-windows-x64.exe`

2. **Install:**
   - Double-click installer
   - Next → Next → Install
   - Finish

3. **Start Mosquitto:**
   ```cmd
   net start mosquitto
   ```
   
   Atau:
   - Win+R → ketik `services.msc` → Enter
   - Cari "Mosquitto Broker"
   - Klik kanan → Start

4. **Test Mosquitto:**
   
   **Buka CMD 1:**
   ```cmd
   cd "C:\Program Files\mosquitto"
   mosquitto_sub -h localhost -t "test"
   ```
   
   **Buka CMD 2:**
   ```cmd
   cd "C:\Program Files\mosquitto"
   mosquitto_pub -h localhost -t "test" -m "hello"
   ```
   
   **Hasil:** CMD 1 akan terima "hello" ✅

---

## 📋 Step 2: Configure Laravel (2 menit)

1. **Copy .env:**
   ```cmd
   cd "c:\projectwater\projectwater mqtt"
   copy "c:\projectwater\.env" ".env"
   ```

2. **Edit .env:**
   Buka `c:\projectwater\projectwater mqtt\.env`
   
   Cari bagian ESP32, tambahkan di bawahnya:
   ```env
   # MQTT Configuration
   MQTT_HOST=localhost
   MQTT_PORT=1883
   MQTT_USERNAME=
   MQTT_PASSWORD=
   MQTT_CLIENT_ID=laravel_fountain
   MQTT_TIMEOUT=5
   ```

3. **Clear Cache:**
   ```cmd
   cd "c:\projectwater\projectwater mqtt"
   php artisan config:clear
   ```

---

## 📋 Step 3: Test Laravel MQTT (2 menit)

1. **Buka CMD:**
   ```cmd
   cd "c:\projectwater\projectwater mqtt"
   php artisan tinker
   ```

2. **Test connection:**
   ```php
   $mqtt = app(App\Services\MqttService::class);
   $mqtt->connect();
   ```
   
   **Hasil:** Harus return `true` ✅

3. **Test publish:**
   ```php
   $mqtt->publish('test/laravel', 'Hello from Laravel!');
   ```

4. **Exit:**
   ```php
   exit
   ```

**Jika berhasil:** Laravel sudah bisa connect ke MQTT! ✅

---

## 📋 Step 4: Test dari Dashboard (5 menit)

### 4.1 Start Laravel Server + Monitor MQTT

**Option A: Pakai Script BAT (Mudah)**
```cmd
cd "c:\projectwater\projectwater mqtt"
TEST_MQTT_LOCAL.bat
```
Pilih: **5** (Start Laravel Server + Monitor MQTT)

**Option B: Manual (2 CMD)**

**CMD 1 - Laravel Server:**
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan serve
```

**CMD 2 - MQTT Monitor:**
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "esp32/#" -v
```

### 4.2 Open Dashboard
Browser: http://127.0.0.1:8000

### 4.3 Test Manual Control
1. Dashboard → **Manual Control**
2. Select:
   - Decoder: 1
   - Channel: 1
3. Set color: **Red** (255, 0, 0)
4. Click: **Apply** atau **Set Color**

**Hasil:** CMD 2 (MQTT Monitor) akan terima:
```
esp32/cmd/d1/color {"channel":1,"r":255,"g":0,"b":0,...}
```

✅ **BERHASIL!** Laravel sudah kirim command via MQTT!

### 4.4 Test Effect
1. Select effect: **Rainbow** (1)
2. Click: **Start Effect**

**Hasil:** MQTT Monitor terima:
```
esp32/cmd/d1/effect {"channel":1,"effect":1,...}
```

✅ **BERHASIL!** Effect command sent via MQTT!

---

## 📋 Step 5: Test Show Playback (5 menit)

### 5.1 Create Show
1. Dashboard → **Timer Editor** (Show Decoder No Audio)
2. Create show:
   - Name: Test Show
   - Duration: 30 seconds
   - Add 2-3 LED keyframes
   - Set loop: 2x
3. Click: **Save to Decoder**

### 5.2 Play Show
1. Dashboard → **Show Decoder Config**
2. Find "Test Show"
3. Click: **▶ Play Now**

**Hasil:** MQTT Monitor terima:
```
esp32/cmd/d1/show {"steps":[...],...}
```

✅ **BERHASIL!** Show playback via MQTT!

---

## 🎊 Testing Complete!

### ✅ Apa Yang Sudah Anda Test:
- ✅ Mosquitto MQTT broker (installed & running)
- ✅ Laravel connect to MQTT
- ✅ Laravel publish to MQTT
- ✅ Dashboard Manual Control → MQTT
- ✅ Effect commands → MQTT
- ✅ Show playback → MQTT

### ❓ Apa Yang Belum Anda Test (Need Real ESP32):
- ❌ ESP32 firmware upload
- ❌ ESP32 connect to MQTT
- ❌ ESP32 receive commands
- ❌ ESP32 control DMX lights

---

## 🔥 Quick Test Script

Untuk test lebih mudah, pakai script BAT:

```cmd
cd "c:\projectwater\projectwater mqtt"
TEST_MQTT_LOCAL.bat
```

Menu:
1. Check Mosquitto Status
2. Test MQTT Broker (Pub/Sub)
3. Test Laravel MQTT Connection
4. Monitor All MQTT Traffic
5. **Start Laravel Server + Monitor MQTT** ← Pakai ini!
6. Clear Laravel Cache
7. Open Dashboard
8. Exit

---

## 🐛 Troubleshooting

### Mosquitto Not Found
```cmd
# Check installation
dir "C:\Program Files\mosquitto"

# If not found, reinstall from mosquitto.org
```

### Laravel Can't Connect to MQTT
```cmd
# Check .env
type "c:\projectwater\projectwater mqtt\.env" | findstr MQTT

# Should show:
# MQTT_HOST=localhost
# MQTT_PORT=1883

# Clear cache
cd "c:\projectwater\projectwater mqtt"
php artisan config:clear
```

### No MQTT Messages in Monitor
```cmd
# Check Mosquitto running
net start mosquitto

# Check port
netstat -an | findstr 1883

# Should show: 0.0.0.0:1883
```

---

## 🎯 Next Steps

### Jika Local Test BERHASIL:
1. ✅ System MQTT sudah berfungsi!
2. ✅ Ready untuk deploy ke VPS
3. ✅ Ready untuk upload ESP32 firmware

### Deploy ke VPS:
Follow: `VPS_DEPLOYMENT_GUIDE.md`

### Setup ESP32:
Follow: `ESP32_MQTT_SETUP.md`

---

## 💡 Tips

### Cara Monitor MQTT Traffic (Selalu):
```cmd
cd "C:\Program Files\mosquitto"
mosquitto_sub -h localhost -t "#" -v
```
Ini akan show SEMUA MQTT messages. Berguna untuk debugging!

### Cara Test Manual (Without Dashboard):
```cmd
cd "c:\projectwater\projectwater mqtt"
php artisan tinker
```

```php
// Test send color
$esp32 = app(App\Services\Esp32Service::class);
$esp32->setColor(255, 0, 0, 1, 1);  // Red

// Test send effect
$esp32->startEffect(1, 1, 1);  // Rainbow

// Test stop
$esp32->stopShow(1);

exit
```

---

## 📞 Need Help?

### Check These:
1. Mosquitto installed? (`net start mosquitto`)
2. Laravel .env configured? (MQTT_HOST=localhost)
3. Laravel cache cleared? (`php artisan config:clear`)
4. MQTT monitor running? (`mosquitto_sub -h localhost -t "#" -v`)

### Still Not Working?
Read: `LOCAL_TESTING_GUIDE.md` (detailed troubleshooting)

---

**Created:** 2026-11-16  
**Estimated Time:** 15-20 minutes  
**Status:** Ready to Test! 🚀
