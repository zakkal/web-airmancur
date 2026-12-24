# Quick Reconnect Guide - After WiFi Restart

## Problem
Abis restart WiFi, IP PC berubah dari **192.168.1.12** → **192.168.1.4**

ESP32 tidak bisa connect ke MQTT broker karena IP lama.

## Solution - 3 Langkah Cepat:

### ✅ Step 1: Upload ESP32 Code (IP Updated)
```
1. Open Arduino IDE
2. File sudah diupdate: MQTT_SERVER = "192.168.1.4"
3. Upload ke ESP32 (Ctrl+U)
4. Wait sampai "Done uploading"
```

### ✅ Step 2: Start Services
```cmd
cd c:\projectwater\projectwater mqtt
RESTART_MQTT.bat
```

**Pilih option 1** (Start ALL services)

Akan buka 3 windows:
- **MQTT Broker** → Port 1883
- **Laravel Server** → Port 8000
- **MQTT Monitor** → Subscribe esp32/#

### ✅ Step 3: Reset ESP32
```
1. Tekan tombol EN di ESP32 (atau cabut-colok USB)
2. Buka Serial Monitor (115200 baud)
3. Tunggu sampai muncul:
   ✓ WiFi connected
   IP: 192.168.4.xxx
   ✓ MQTT connected
   ✓ ESP32 READY
```

**Done!** Buka browser: http://127.0.0.1:8000

---

## Alternative: Manual Steps

### 1. Check Current IP
```cmd
ipconfig
```
Lihat **WiFi adapter** → IPv4 Address

### 2. Update ESP32 Code
**File:** `esp32_dmx_mqtt.ino` (line ~44)
```cpp
const char* MQTT_SERVER = "192.168.1.4";  // Ganti dengan IP baru
```

### 3. Start MQTT Broker
```cmd
cd c:\projectwater\projectwater mqtt
mosquitto -v
```

### 4. Start Laravel
```cmd
cd c:\projectwater\projectwater mqtt
php artisan serve
```

### 5. Reset ESP32
Press **EN button** atau replug USB

### 6. Verify Connection
**Serial Monitor:**
```
✓ WiFi connected
✓ MQTT connected
✓ Subscribed to: esp32/cmd/d1/+
✓ Subscribed to: esp32/cmd/d2/+
...
✓ ESP32 READY
```

---

## Troubleshooting

### ESP32 Not Connecting to MQTT
**Serial Monitor shows:**
```
✗ MQTT connection failed (rc=-2)
```

**Fix:**
1. Check MQTT broker running: `netstat -ano | findstr :1883`
2. Check IP correct in ESP32 code
3. Restart MQTT broker: `RESTART_MQTT.bat` option 2

### Laravel Not Loading
**Browser shows:** "This site can't be reached"

**Fix:**
1. Check Laravel running: `netstat -ano | findstr :8000`
2. Start Laravel: `RESTART_MQTT.bat` option 3
3. Or manual: `php artisan serve`

### WiFi IP Keeps Changing
**Solution: Set Static IP**

**Windows:**
1. Control Panel → Network Connections
2. WiFi → Properties → IPv4 → Properties
3. Use the following IP:
   - IP: 192.168.1.100 (pilih yang tidak dipakai)
   - Subnet: 255.255.255.0
   - Gateway: 192.168.1.1
   - DNS: 8.8.8.8

**ESP32 Code:**
```cpp
const char* MQTT_SERVER = "192.168.1.100";  // Static IP
```

Upload once, tidak perlu update lagi!

---

## Files Updated

### ✅ ESP32 Code
**File:** `c:\projectwater\projectwater mqtt\esp32_dmx_4channel\esp32_dmx_mqtt\esp32_dmx_mqtt.ino`

**Line 44:**
```cpp
const char* MQTT_SERVER = "192.168.1.4";  // Updated from 192.168.1.12
```

### ✅ Restart Script
**File:** `c:\projectwater\projectwater mqtt\RESTART_MQTT.bat`

Quick start script dengan menu:
- Start all services
- Start individual services
- Check running services

---

## Network Info

```
WiFi SSID: Camp Zuzu
WiFi Password: imtek12345

PC IP: 192.168.1.4 (WiFi adapter)
MQTT Port: 1883
Laravel Port: 8000

ESP32 WiFi: 192.168.4.xxx (DHCP from router)
ESP32 connects to: 192.168.1.4:1883
```

---

## Quick Commands

### Start Everything:
```cmd
cd c:\projectwater\projectwater mqtt
RESTART_MQTT.bat
```
Choose option 1

### Or use old script:
```cmd
cd c:\projectwater\projectwater mqtt
TEST_MQTT_LOCAL.bat
```
Choose option 5

### Check if running:
```cmd
netstat -ano | findstr :1883
netstat -ano | findstr :8000
```

### Kill stuck process:
```cmd
taskkill /F /IM mosquitto.exe
taskkill /F /IM php.exe
```

---

**Status**: ✅ IP updated to 192.168.1.4, ready to reconnect
**Date**: 2024-11-17
