# 🚀 VPS Deployment Guide - MQTT Version

## 📋 Overview
Panduan lengkap deploy Fountain Controller di VPS (DigitalOcean, AWS, Vultr, dll) menggunakan MQTT.

**Keuntungan MQTT:**
- ✅ Tidak perlu Raspberry Pi atau Mini PC
- ✅ VPS bisa di mana saja (luar negeri juga bisa)
- ✅ ESP32 connect langsung ke VPS via internet
- ✅ Scalable (bisa handle banyak ESP32)
- ✅ Reliable (MQTT punya QoS untuk guarantee delivery)

---

## 🛠️ Requirements

### VPS Specifications (Minimum)
- **CPU:** 1 vCPU
- **RAM:** 1GB (recommended 2GB)
- **Storage:** 20GB SSD
- **OS:** Ubuntu 20.04 / 22.04 LTS
- **Network:** Public IP address
- **Provider:** DigitalOcean, AWS EC2, Vultr, Linode, etc.

### Software Requirements
- PHP 8.3+
- MySQL 8.0+
- Composer
- Node.js 18+ & NPM
- Nginx atau Apache
- Mosquitto MQTT Broker
- SSL Certificate (Let's Encrypt)

---

## 📦 Step 1: Setup VPS

### 1.1 Login ke VPS
```bash
ssh root@your-vps-ip
```

### 1.2 Update System
```bash
apt update
apt upgrade -y
```

### 1.3 Create Non-Root User (Recommended)
```bash
adduser fountain
usermod -aG sudo fountain
su - fountain
```

---

## 🔧 Step 2: Install Software Stack

### 2.1 Install PHP 8.3
```bash
sudo apt install software-properties-common -y
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install php8.3 php8.3-fpm php8.3-cli php8.3-mysql php8.3-xml php8.3-mbstring php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath -y
```

Verify:
```bash
php -v
```

### 2.2 Install MySQL
```bash
sudo apt install mysql-server -y
sudo mysql_secure_installation
```

Create database:
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE projectwater CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'fountain'@'localhost' IDENTIFIED BY 'password_kuat_123';
GRANT ALL PRIVILEGES ON projectwater.* TO 'fountain'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 2.3 Install Composer
```bash
cd ~
curl -sS https://getcomposer.org/installer -o composer-setup.php
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer
```

Verify:
```bash
composer --version
```

### 2.4 Install Node.js & NPM
```bash
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install nodejs -y
```

Verify:
```bash
node -v
npm -v
```

### 2.5 Install Nginx
```bash
sudo apt install nginx -y
sudo systemctl enable nginx
sudo systemctl start nginx
```

### 2.6 Install Mosquitto MQTT Broker
```bash
sudo apt install mosquitto mosquitto-clients -y
sudo systemctl enable mosquitto
sudo systemctl start mosquitto
```

Verify:
```bash
sudo systemctl status mosquitto
```

---

## 🔐 Step 3: Configure Mosquitto MQTT

### 3.1 Create Password File
```bash
sudo mosquitto_passwd -c /etc/mosquitto/passwd fountain
```
Enter password: `fountain123` (atau password yang aman)

### 3.2 Configure Mosquitto
```bash
sudo nano /etc/mosquitto/mosquitto.conf
```

Add these lines:
```conf
# Allow anonymous access (set to false for production)
allow_anonymous false

# Password file
password_file /etc/mosquitto/passwd

# Listeners
listener 1883 0.0.0.0

# Persistence
persistence true
persistence_location /var/lib/mosquitto/

# Logging
log_dest file /var/log/mosquitto/mosquitto.log
log_type all
```

### 3.3 Restart Mosquitto
```bash
sudo systemctl restart mosquitto
```

### 3.4 Test MQTT Broker
Terminal 1 (Subscribe):
```bash
mosquitto_sub -h localhost -t "test/topic" -u fountain -P fountain123
```

Terminal 2 (Publish):
```bash
mosquitto_pub -h localhost -t "test/topic" -m "Hello MQTT!" -u fountain -P fountain123
```

Jika berhasil, Terminal 1 akan menerima message "Hello MQTT!"

---

## 📂 Step 4: Upload Laravel Project

### 4.1 Upload via Git (Recommended)
```bash
cd /var/www
sudo git clone https://github.com/your-username/projectwater-mqtt.git fountain
sudo chown -R www-data:www-data /var/www/fountain
sudo chmod -R 775 /var/www/fountain/storage
sudo chmod -R 775 /var/www/fountain/bootstrap/cache
```

### 4.2 Or Upload via SCP/SFTP
```bash
# Dari komputer lokal:
scp -r "c:\projectwater\projectwater mqtt" fountain@your-vps-ip:/tmp/fountain

# Di VPS:
sudo mv /tmp/fountain /var/www/fountain
sudo chown -R www-data:www-data /var/www/fountain
```

---

## ⚙️ Step 5: Configure Laravel

### 5.1 Install Dependencies
```bash
cd /var/www/fountain
sudo -u www-data composer install --optimize-autoloader --no-dev
sudo -u www-data npm install
sudo -u www-data npm run build
```

### 5.2 Configure .env
```bash
sudo -u www-data cp .env.example .env
sudo -u www-data nano .env
```

Update these values:
```env
APP_NAME="Fountain Controller"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projectwater
DB_USERNAME=fountain
DB_PASSWORD=password_kuat_123

# MQTT Configuration
MQTT_HOST=127.0.0.1
MQTT_PORT=1883
MQTT_USERNAME=fountain
MQTT_PASSWORD=fountain123
MQTT_CLIENT_ID=laravel_fountain
MQTT_TIMEOUT=5

# Remove ESP32 HTTP config (deprecated)
# ESP32_IP=...
```

### 5.3 Generate App Key
```bash
sudo -u www-data php artisan key:generate
```

### 5.4 Run Migrations
```bash
sudo -u www-data php artisan migrate --force
```

### 5.5 Optimize Laravel
```bash
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

---

## 🌐 Step 6: Configure Nginx

### 6.1 Create Nginx Config
```bash
sudo nano /etc/nginx/sites-available/fountain
```

Paste this:
```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/fountain/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 6.2 Enable Site
```bash
sudo ln -s /etc/nginx/sites-available/fountain /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 6.3 Install SSL Certificate (Let's Encrypt)
```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d your-domain.com -d www.your-domain.com
```

Follow prompts. Certbot will auto-configure HTTPS.

---

## 🔥 Step 7: Configure Firewall

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw allow 1883/tcp  # MQTT
sudo ufw enable
```

Verify:
```bash
sudo ufw status
```

---

## 🔄 Step 8: Setup Laravel Queue & Scheduler

### 8.1 Create Supervisor Config for Queue
```bash
sudo apt install supervisor -y
sudo nano /etc/supervisor/conf.d/fountain-worker.conf
```

Paste:
```ini
[program:fountain-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/fountain/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/fountain/storage/logs/worker.log
stopwaitsecs=3600
```

Start supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start fountain-worker:*
```

### 8.2 Setup Cron for Scheduler
```bash
sudo crontab -e -u www-data
```

Add:
```cron
* * * * * cd /var/www/fountain && php artisan schedule:run >> /dev/null 2>&1
```

---

## 📡 Step 9: Configure ESP32

### 9.1 Update ESP32 Firmware
Open `esp32_dmx_mqtt.ino` and update:

```cpp
// WiFi Configuration
const char* WIFI_SSID = "YourWiFiSSID";
const char* WIFI_PASSWORD = "YourWiFiPassword";

// MQTT Configuration
const char* MQTT_SERVER = "your-domain.com";  // ⚠️ VPS domain or IP
const int MQTT_PORT = 1883;
const char* MQTT_USER = "fountain";
const char* MQTT_PASS = "fountain123";

// Device Configuration
const int DECODER_ID = 1;  // ⚠️ Unique per ESP32 (1-7)
```

### 9.2 Upload Firmware
1. Install Arduino IDE
2. Install libraries:
   - PubSubClient
   - ArduinoJson
   - ESPDMX
3. Upload firmware to ESP32

### 9.3 Verify Connection
Check MQTT broker logs:
```bash
sudo tail -f /var/log/mosquitto/mosquitto.log
```

You should see:
```
New connection from [ESP32 IP] on port 1883.
New client connected from [IP] as esp32_d1
```

---

## ✅ Step 10: Testing

### 10.1 Access Dashboard
Open browser: `https://your-domain.com`

### 10.2 Test MQTT Communication
1. Login to dashboard
2. Go to Manual Control
3. Set color RGB
4. ESP32 should receive command and change color

### 10.3 Monitor MQTT Traffic
```bash
# Subscribe to all ESP32 topics
mosquitto_sub -h localhost -t "esp32/#" -u fountain -P fountain123 -v
```

### 10.4 Check Laravel Logs
```bash
tail -f /var/www/fountain/storage/logs/laravel.log
```

---

## 🎯 Production Checklist

- [ ] SSL certificate installed (HTTPS)
- [ ] Firewall configured (UFW)
- [ ] Database backed up
- [ ] `.env` has `APP_DEBUG=false`
- [ ] Laravel optimized (cache config/routes/views)
- [ ] Supervisor running (queue workers)
- [ ] Cron running (scheduler)
- [ ] Mosquitto secured (auth enabled)
- [ ] ESP32 connected and tested
- [ ] Monitoring setup (optional: Grafana, Prometheus)

---

## 🆘 Troubleshooting

### ESP32 Not Connecting to MQTT
1. Check WiFi credentials
2. Check VPS firewall allows port 1883
3. Check MQTT username/password
4. Test MQTT from local network first

### Laravel Not Sending MQTT Messages
1. Check `.env` MQTT config
2. Check Mosquitto is running: `sudo systemctl status mosquitto`
3. Check Laravel logs: `tail -f storage/logs/laravel.log`
4. Test MQTT manually: `mosquitto_pub -h localhost -t "test" -m "hello" -u fountain -P fountain123`

### Performance Issues
1. Increase PHP-FPM workers
2. Enable Redis cache
3. Optimize MySQL queries
4. Use CDN for assets

---

## 📚 Additional Resources

- [Mosquitto Documentation](https://mosquitto.org/documentation/)
- [Laravel Deployment](https://laravel.com/docs/deployment)
- [DigitalOcean Tutorials](https://www.digitalocean.com/community/tutorials)
- [Let's Encrypt](https://letsencrypt.org/)

---

**Created:** 2026-11-16  
**Version:** 1.0  
**Status:** Ready for Production ✅
