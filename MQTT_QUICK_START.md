# ⚡ MQTT Quick Start Guide

## 🎯 Tujuan
Panduan cepat untuk deploy Fountain Controller versi MQTT ke VPS.

---

## 📋 Checklist Persiapan

### Yang Anda Butuhkan:
- [ ] VPS (DigitalOcean, Vultr, AWS, dll)
  - Minimal: 1 vCPU, 1GB RAM, 20GB SSD
  - OS: Ubuntu 20.04 / 22.04
  
- [ ] Domain (opsional tapi direkomendasikan)
  - Contoh: `fountain.yourdomain.com`
  
- [ ] ESP32 dengan DMX shield
  - ESP32 Dev Board
  - MAX485 module
  - Power supply 5V 2A
  
- [ ] Arduino IDE terinstall
  - Libraries: PubSubClient, ArduinoJson, ESPDMX

---

## 🚀 Langkah Deploy (High-Level)

### 1. Setup VPS (30-60 menit)
```bash
# Login ke VPS
ssh root@your-vps-ip

# Install semua software
sudo apt update
sudo apt install php8.3 mysql-server composer nodejs nginx mosquitto -y

# Setup database
sudo mysql -u root -p
CREATE DATABASE projectwater;
CREATE USER 'fountain'@'localhost' IDENTIFIED BY 'password123';
GRANT ALL ON projectwater.* TO 'fountain'@'localhost';
```

**Detail lengkap:** Baca `VPS_DEPLOYMENT_GUIDE.md`

### 2. Configure Mosquitto MQTT (10 menit)
```bash
# Set password
sudo mosquitto_passwd -c /etc/mosquitto/passwd fountain

# Edit config
sudo nano /etc/mosquitto/mosquitto.conf
# (tambahkan config dari guide)

# Restart
sudo systemctl restart mosquitto
```

### 3. Upload Laravel Project (15 menit)
```bash
# Clone/Upload project
cd /var/www
sudo git clone https://github.com/your-repo/fountain.git

# Install dependencies
cd /var/www/fountain
composer install
npm install && npm run build

# Configure
cp .env.example .env
nano .env  # Edit MQTT settings

# Migrate database
php artisan migrate
```

### 4. Configure Nginx + SSL (15 menit)
```bash
# Create Nginx config
sudo nano /etc/nginx/sites-available/fountain
# (paste config dari guide)

# Enable site
sudo ln -s /etc/nginx/sites-available/fountain /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx

# Install SSL
sudo certbot --nginx -d your-domain.com
```

### 5. Setup ESP32 (20 menit per ESP32)
1. Open Arduino IDE
2. Open `esp32_dmx_mqtt.ino`
3. Update:
   - WIFI_SSID
   - WIFI_PASSWORD
   - MQTT_SERVER (VPS IP/domain)
   - DECODER_ID (1-7, unique per ESP32)
4. Upload to ESP32

**Detail lengkap:** Baca `ESP32_MQTT_SETUP.md`

### 6. Testing (30 menit)
```bash
# Test MQTT
mosquitto_sub -h localhost -t "esp32/status/#" -u fountain -P fountain123

# Test dari browser
https://your-domain.com
```

**Detail lengkap:** Baca `MQTT_TESTING_GUIDE.md`

---

## 🎯 Quick Reference

### MQTT Topics
```
Subscribe (ESP32 receives):
esp32/cmd/d1/color        - Set color
esp32/cmd/d1/effect       - Start effect
esp32/cmd/d1/show         - Play show
esp32/cmd/d1/stop         - Stop
esp32/cmd/d1/alloff       - All off

Publish (ESP32 sends):
esp32/status/d1           - Status updates
esp32/log/d1              - Logs
```

### Important Files
```
Laravel:
- app/Services/MqttService.php
- app/Services/Esp32Service.php
- config/mqtt.php
- .env (MQTT_HOST, MQTT_PORT, etc)

ESP32:
- esp32_dmx_4channel/esp32_dmx_mqtt.ino

Guides:
- VPS_DEPLOYMENT_GUIDE.md      (VPS setup)
- ESP32_MQTT_SETUP.md          (ESP32 setup)
- MQTT_TESTING_GUIDE.md        (Testing)
- MQTT_CONVERSION_ROADMAP.md   (Overview)
```

### Default Config (.env)
```env
MQTT_HOST=localhost
MQTT_PORT=1883
MQTT_USERNAME=fountain
MQTT_PASSWORD=fountain123
MQTT_CLIENT_ID=laravel_fountain
MQTT_TIMEOUT=5
```

### ESP32 Firmware Config
```cpp
const char* WIFI_SSID = "YourWiFi";
const char* WIFI_PASSWORD = "YourPassword";
const char* MQTT_SERVER = "your-vps.com";
const int MQTT_PORT = 1883;
const char* MQTT_USER = "fountain";
const char* MQTT_PASS = "fountain123";
const int DECODER_ID = 1;  // 1-7 unique
```

---

## 🔥 Common Commands

### VPS Commands
```bash
# Check services
sudo systemctl status mosquitto
sudo systemctl status nginx
sudo systemctl status php8.3-fpm

# View logs
sudo tail -f /var/log/mosquitto/mosquitto.log
sudo tail -f /var/www/fountain/storage/logs/laravel.log

# Test MQTT
mosquitto_sub -h localhost -t "esp32/#" -u fountain -P fountain123 -v
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":0,"b":0}' -u fountain -P fountain123

# Laravel commands
cd /var/www/fountain
php artisan config:cache
php artisan queue:work
```

### Arduino IDE
```
Tools → Board: ESP32 Dev Module
Tools → Upload Speed: 921600
Tools → Serial Monitor: 115200 baud
```

---

## 🐛 Troubleshooting Quick Fixes

### ESP32 tidak connect ke MQTT
```cpp
// Check:
1. MQTT_SERVER benar? (VPS IP/domain)
2. MQTT_USER dan MQTT_PASS benar?
3. Firewall VPS allow port 1883?
4. WiFi credentials benar?

// Test dari PC:
mosquitto_sub -h your-vps-ip -t "test" -u fountain -P fountain123
```

### Laravel tidak bisa kirim MQTT
```bash
# Check Mosquitto running
sudo systemctl status mosquitto

# Check .env
cat /var/www/fountain/.env | grep MQTT

# Test dari Laravel
cd /var/www/fountain
php artisan tinker
>>> $mqtt = app(App\Services\MqttService::class);
>>> $mqtt->connect();
```

### Dashboard tidak bisa buka
```bash
# Check Nginx
sudo systemctl status nginx

# Check Laravel logs
tail -f /var/www/fountain/storage/logs/laravel.log

# Check permissions
sudo chown -R www-data:www-data /var/www/fountain
```

---

## 📊 Estimasi Waktu Total

| Task | Waktu |
|------|-------|
| Setup VPS | 30-60 menit |
| Configure MQTT | 10 menit |
| Upload Laravel | 15 menit |
| Configure Nginx + SSL | 15 menit |
| Setup ESP32 (x1) | 20 menit |
| Testing | 30 menit |
| **TOTAL** | **2-3 jam** |

(Untuk 7 ESP32: tambah ~2 jam)

---

## 🎊 Setelah Selesai

### Anda akan punya:
- ✅ Fountain Controller running di VPS
- ✅ HTTPS/SSL aktif
- ✅ MQTT broker running
- ✅ ESP32 terkoneksi ke VPS via MQTT
- ✅ Dashboard accessible dari mana saja
- ✅ Real-time control via internet
- ✅ Tidak perlu Raspberry Pi atau Mini PC

### Yang bisa Anda lakukan:
- 🎨 Control lampu dari dashboard
- 🎭 Buat show dengan Timer Editor
- 📅 Schedule show otomatis
- 📊 Lihat analytics
- 🎮 Manual control real-time
- 🌍 Akses dari mana saja (punya internet)

---

## 📚 Need More Details?

- **VPS Setup:** Baca `VPS_DEPLOYMENT_GUIDE.md`
- **ESP32 Setup:** Baca `ESP32_MQTT_SETUP.md`
- **Testing:** Baca `MQTT_TESTING_GUIDE.md`
- **Architecture:** Baca `MQTT_CONVERSION_ROADMAP.md`

---

## 💡 Tips Pro

1. **Gunakan domain** (bukan IP):
   - Lebih mudah diingat
   - SSL certificate gratis dari Let's Encrypt
   - Bisa pindah VPS tanpa ganti config ESP32

2. **Backup database** secara rutin:
   ```bash
   mysqldump -u fountain -p projectwater > backup.sql
   ```

3. **Monitor uptime ESP32:**
   - Check `esp32/status/#` topic
   - Setup alert jika ESP32 offline

4. **Security:**
   - Ganti password MQTT default
   - Enable firewall (UFW)
   - Update VPS secara rutin

5. **Performance:**
   - Enable Laravel cache (config, routes, views)
   - Use Redis for cache (optional)
   - Monitor VPS resources

---

## 🆘 Need Help?

1. Check documentation guides
2. Check Laravel logs
3. Check Mosquitto logs
4. Check ESP32 Serial Monitor
5. Test MQTT manually with mosquitto_pub/sub

---

**Created:** 2026-11-16  
**Version:** 1.0  
**Status:** Ready to Deploy ✅
