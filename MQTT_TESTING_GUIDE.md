# 🧪 MQTT Testing Guide

## 📋 Overview
Panduan lengkap untuk testing MQTT communication antara Laravel (VPS) dan ESP32.

---

## 🛠️ Prerequisites

### VPS Side
- Mosquitto MQTT broker running
- Laravel app deployed
- Firewall allows port 1883

### ESP32 Side
- Firmware uploaded
- Connected to WiFi
- Connected to MQTT broker

---

## 1️⃣ Test MQTT Broker (VPS)

### 1.1 Check Mosquitto Status
```bash
sudo systemctl status mosquitto
```

Expected output:
```
● mosquitto.service - Mosquitto MQTT Broker
   Loaded: loaded
   Active: active (running)
```

### 1.2 Test Local Publish/Subscribe
**Terminal 1 (Subscribe):**
```bash
mosquitto_sub -h localhost -t "test/topic" -u fountain -P fountain123 -v
```

**Terminal 2 (Publish):**
```bash
mosquitto_pub -h localhost -t "test/topic" -m "Hello MQTT!" -u fountain -P fountain123
```

**Expected:** Terminal 1 receives "Hello MQTT!"

### 1.3 Test Remote Connection
From your PC (not VPS):
```bash
mosquitto_sub -h your-vps-ip -t "test/topic" -u fountain -P fountain123 -v
```

If this works, your MQTT broker is accessible from internet.

---

## 2️⃣ Test ESP32 Connection

### 2.1 Monitor ESP32 Serial
Open Arduino IDE Serial Monitor (115200 baud):

**Expected output:**
```
=================================
ESP32 DMX Controller - MQTT Mode
=================================
Decoder ID: 1
✓ DMX initialized
Connecting to WiFi.....
✓ WiFi connected
IP: 192.168.1.100
Connecting to MQTT broker (your-vps.com:1883)...
✓ MQTT connected
✓ Subscribed to: esp32/cmd/d1/+
=================================
✓ ESP32 READY
=================================
```

### 2.2 Check MQTT Broker Logs
On VPS:
```bash
sudo tail -f /var/log/mosquitto/mosquitto.log
```

**Expected:**
```
New connection from [ESP32 IP] on port 1883.
New client connected from [IP] as esp32_d1 (p2, c1, k60).
```

---

## 3️⃣ Test Commands from VPS

### 3.1 Subscribe to ESP32 Status
```bash
mosquitto_sub -h localhost -t "esp32/status/#" -u fountain -P fountain123 -v
```

You should see status messages every 30 seconds:
```json
esp32/status/d1 {
  "decoder_id": 1,
  "online": true,
  "ip": "192.168.1.100",
  "rssi": -45,
  "effect": 0,
  "playing_show": false,
  "uptime": 120
}
```

### 3.2 Test Color Command
```bash
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":0,"b":0}' -u fountain -P fountain123
```

**Expected:**
- ESP32 Serial Monitor shows:
  ```
  MQTT: Received [esp32/cmd/d1/color] (38 bytes)
  Command: color
  Color: Ch=1, RGB=(255,0,0)
  ```
- LED channel 1 turns RED

### 3.3 Test Effect Command
```bash
mosquitto_pub -h localhost -t "esp32/cmd/d1/effect" -m '{"channel":1,"effect":1}' -u fountain -P fountain123
```

**Expected:**
- ESP32 starts rainbow effect on channel 1
- Serial Monitor shows: `Effect: Ch=1, Effect=1`

### 3.4 Test Stop Command
```bash
mosquitto_pub -h localhost -t "esp32/cmd/d1/stop" -m '{}' -u fountain -P fountain123
```

**Expected:**
- ESP32 stops all effects
- Serial Monitor shows: `Stop: Stopping all`

### 3.5 Test All Off Command
```bash
mosquitto_pub -h localhost -t "esp32/cmd/d1/alloff" -m '{}' -u fountain -P fountain123
```

**Expected:**
- All LEDs turn off
- Serial Monitor shows: `All Off`

---

## 4️⃣ Test from Laravel

### 4.1 Test via Artisan Tinker
On VPS:
```bash
cd /var/www/fountain
php artisan tinker
```

```php
// Test MQTT service
$mqtt = app(App\Services\MqttService::class);
$mqtt->connect();
// Should return: true

// Test send color command
$mqtt->sendColorCommand(1, 1, 0, 255, 0);
// ESP32 should turn channel 1 to GREEN

// Test send effect command
$mqtt->sendEffectCommand(1, 1, 1);
// ESP32 should start rainbow effect

// Check broker status
$status = $mqtt->getBrokerStatus();
print_r($status);
```

### 4.2 Test via Dashboard
1. Open browser: `https://your-domain.com`
2. Login to dashboard
3. Go to: **Manual Control**
4. Select:
   - Decoder: 1
   - Channel: 1
   - Color: Blue (0, 0, 255)
5. Click: **Apply**

**Expected:**
- ESP32 receives MQTT message
- LED channel 1 turns BLUE
- Check VPS Laravel logs:
  ```bash
  tail -f /var/www/fountain/storage/logs/laravel.log
  ```

### 4.3 Test Show Playback
1. Go to: **Show Manager**
2. Create a test show with Timer Editor
3. Click: **Play Now**

**Expected:**
- ESP32 receives show steps via MQTT
- LEDs animate according to keyframes
- Check ESP32 Serial Monitor for: `Show: Loaded X steps`

---

## 5️⃣ Test Multi-Decoder

### 5.1 Test Multiple ESP32
From VPS, send to different decoders:

**Decoder 1 → RED:**
```bash
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":0,"b":0}' -u fountain -P fountain123
```

**Decoder 2 → GREEN:**
```bash
mosquitto_pub -h localhost -t "esp32/cmd/d2/color" -m '{"channel":1,"r":0,"g":255,"b":0}' -u fountain -P fountain123
```

**Decoder 3 → BLUE:**
```bash
mosquitto_pub -h localhost -t "esp32/cmd/d3/color" -m '{"channel":1,"r":0,"g":0,"b":255}' -u fountain -P fountain123
```

Each ESP32 should only respond to its own decoder ID.

### 5.2 Monitor All Decoders
```bash
mosquitto_sub -h localhost -t "esp32/status/#" -u fountain -P fountain123 -v
```

You should see status from all connected decoders:
```
esp32/status/d1 {...}
esp32/status/d2 {...}
esp32/status/d3 {...}
```

---

## 6️⃣ Performance Testing

### 6.1 Test Latency
Send command and measure response time:

```bash
time mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":0,"b":0}' -u fountain -P fountain123
```

**Expected:** < 100ms (local network)  
**Expected:** < 500ms (internet)

### 6.2 Test Rapid Commands
Send 10 commands rapidly:
```bash
for i in {1..10}; do
  mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":$((RANDOM % 256)),\"g\":$((RANDOM % 256)),\"b\":$((RANDOM % 256))}" -u fountain -P fountain123
  sleep 0.1
done
```

ESP32 should handle all commands without crashing.

### 6.3 Test Large Payload (Show)
Create show with 50+ keyframes and test playback.

**Expected:** ESP32 receives all steps and plays smoothly.

---

## 7️⃣ Stress Testing

### 7.1 Test 100 Commands
```bash
for i in {1..100}; do
  mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":0,"b":0}' -u fountain -P fountain123
done
```

**Expected:** ESP32 remains stable, no crashes.

### 7.2 Test Connection Stability
Leave ESP32 running for 24 hours, check:
- Still connected to MQTT?
- Memory usage stable?
- No crashes or reboots?

### 7.3 Test Network Interruption
1. Disconnect WiFi router
2. Wait 30 seconds
3. Reconnect WiFi router

**Expected:** ESP32 auto-reconnects to MQTT broker.

---

## 8️⃣ Debugging Tools

### 8.1 Monitor All MQTT Traffic
```bash
mosquitto_sub -h localhost -t "#" -u fountain -P fountain123 -v
```

This subscribes to ALL topics. Useful for debugging.

### 8.2 Check MQTT Client Connections
```bash
sudo ss -tuln | grep 1883
```

Shows all active connections to MQTT broker.

### 8.3 Enable Verbose Mosquitto Logging
Edit `/etc/mosquitto/mosquitto.conf`:
```conf
log_type all
log_type debug
```

Restart:
```bash
sudo systemctl restart mosquitto
```

### 8.4 Check Laravel MQTT Logs
```bash
tail -f /var/www/fountain/storage/logs/laravel.log | grep MQTT
```

---

## 🐛 Troubleshooting

### Problem: ESP32 Not Receiving Commands
**Check:**
1. ESP32 connected to MQTT? (Check Serial Monitor)
2. Subscribed to correct topic? (`esp32/cmd/d1/+`)
3. Decoder ID matches? (DECODER_ID in firmware)
4. MQTT username/password correct?

**Solution:**
```bash
# Check if ESP32 is connected
mosquitto_sub -h localhost -t "esp32/status/d1" -u fountain -P fountain123
```

### Problem: Laravel Can't Connect to MQTT
**Check:**
1. Mosquitto running? `sudo systemctl status mosquitto`
2. Port 1883 open? `sudo ufw status`
3. `.env` MQTT config correct?

**Solution:**
```bash
# Test from Laravel server
mosquitto_pub -h localhost -t "test" -m "hello" -u fountain -P fountain123
```

### Problem: High Latency
**Possible causes:**
1. Network congestion
2. MQTT broker overloaded
3. ESP32 buffer full

**Solution:**
- Increase MQTT buffer: `mqtt.setBufferSize(4096)`
- Reduce QoS to 0 for non-critical messages
- Use faster MQTT broker (e.g., Emqx instead of Mosquitto)

---

## ✅ Testing Checklist

- [ ] MQTT broker running
- [ ] MQTT broker accessible from internet
- [ ] ESP32 connects to WiFi
- [ ] ESP32 connects to MQTT broker
- [ ] ESP32 subscribes to command topics
- [ ] Color command works
- [ ] Effect command works
- [ ] Show command works
- [ ] Stop command works
- [ ] All off command works
- [ ] Multi-decoder works (if applicable)
- [ ] Laravel can send MQTT messages
- [ ] Dashboard manual control works
- [ ] Show playback works from dashboard
- [ ] Latency < 500ms
- [ ] Stable for 24+ hours
- [ ] Auto-reconnect after network interruption

---

## 📚 Reference: MQTT Command Examples

### Color Commands
```bash
# Red
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":0,"b":0}' -u fountain -P fountain123

# Green
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":0,"g":255,"b":0}' -u fountain -P fountain123

# Blue
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":0,"g":0,"b":255}' -u fountain -P fountain123

# White
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":255,"b":255}' -u fountain -P fountain123
```

### Effect Commands
```bash
# Rainbow (effect 1)
mosquitto_pub -h localhost -t "esp32/cmd/d1/effect" -m '{"channel":1,"effect":1}' -u fountain -P fountain123

# Custom effect with RGB
mosquitto_pub -h localhost -t "esp32/cmd/d1/effect" -m '{"channel":1,"effect":"custom_1","rgb_r":255,"rgb_g":0,"rgb_b":0}' -u fountain -P fountain123
```

### Control Commands
```bash
# Stop
mosquitto_pub -h localhost -t "esp32/cmd/d1/stop" -m '{}' -u fountain -P fountain123

# All Off
mosquitto_pub -h localhost -t "esp32/cmd/d1/alloff" -m '{}' -u fountain -P fountain123

# Brightness
mosquitto_pub -h localhost -t "esp32/cmd/d1/brightness" -m '{"channel":1,"brightness":50}' -u fountain -P fountain123
```

---

**Created:** 2026-11-16  
**Version:** 1.0  
**Status:** Ready for Testing ✅
