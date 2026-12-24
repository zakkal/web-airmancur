# 📡 ESP32 MQTT Setup Guide

## 📋 Overview
Panduan setup ESP32 DMX Controller dengan MQTT untuk connect ke VPS.

**Firmware:** `esp32_dmx_mqtt.ino`  
**Communication:** MQTT (PubSubClient)  
**Supported:** 7 Decoders, 30 Channels per Decoder

---

## 🛠️ Requirements

### Hardware
- ESP32 Dev Board (ESP32-WROOM-32)
- DMX Shield / RS485 Module (MAX485 / SN75176)
- Power Supply (5V 2A minimum)
- USB Cable (untuk upload firmware)

### Software
- Arduino IDE 1.8.19+ atau Arduino IDE 2.x
- ESP32 Board Support
- Required Libraries

---

## 📦 Step 1: Install Arduino IDE

### Windows
1. Download: https://www.arduino.cc/en/software
2. Install Arduino IDE
3. Launch Arduino IDE

### Linux
```bash
sudo snap install arduino
```

---

## 🔧 Step 2: Install ESP32 Board Support

### 2.1 Add Board Manager URL
1. Open Arduino IDE
2. File → Preferences
3. Additional Board Manager URLs:
   ```
   https://raw.githubusercontent.com/espressif/arduino-esp32/gh-pages/package_esp32_index.json
   ```

### 2.2 Install ESP32 Board
1. Tools → Board → Boards Manager
2. Search: "esp32"
3. Install: "esp32 by Espressif Systems"
4. Wait for installation to complete

### 2.3 Select Board
1. Tools → Board → ESP32 Arduino
2. Select: "ESP32 Dev Module"

---

## 📚 Step 3: Install Required Libraries

### 3.1 Via Library Manager
Tools → Manage Libraries...

Install these libraries:
1. **PubSubClient** by Nick O'Leary (v2.8+)
   - Search: "PubSubClient"
   - Install latest version

2. **ArduinoJson** by Benoit Blanchon (v6.x)
   - Search: "ArduinoJson"
   - Install version 6.x (NOT 7.x)

3. **ESPDMX** by Mitch Weisbrod
   - Search: "ESPDMX"
   - Install latest version

### 3.2 Verify Installation
Sketch → Include Library → Check if all 3 libraries are listed

---

## 📝 Step 4: Configure Firmware

### 4.1 Open Firmware
File → Open → `esp32_dmx_mqtt.ino`

### 4.2 Configure WiFi
```cpp
// ===== WiFi Configuration =====
const char* WIFI_SSID = "NamaWiFiAnda";        // ⚠️ GANTI
const char* WIFI_PASSWORD = "PasswordWiFi";     // ⚠️ GANTI
```

### 4.3 Configure MQTT
```cpp
// ===== MQTT Configuration =====
const char* MQTT_SERVER = "fountain.yourdomain.com";  // ⚠️ VPS domain or IP
const int MQTT_PORT = 1883;
const char* MQTT_USER = "fountain";
const char* MQTT_PASS = "fountain123";         // Password dari VPS setup
```

### 4.4 Configure Decoder ID
```cpp
// ===== Device Configuration =====
const int DECODER_ID = 1;  // ⚠️ GANTI: 1-7 (unique per ESP32)
```

**Important:**
- Decoder 1: `DECODER_ID = 1`
- Decoder 2: `DECODER_ID = 2`
- Decoder 3: `DECODER_ID = 3`
- ... dst sampai 7

Setiap ESP32 harus punya ID yang berbeda!

### 4.5 Configure DMX Pin
```cpp
const int DMX_TX_PIN = 17;  // GPIO 17 untuk DMX output
```

**Pin Connections:**
- GPIO 17 → MAX485 DI (Data In)
- GPIO 16 → MAX485 DE/RE (Direction Enable)
- 3.3V → MAX485 VCC
- GND → MAX485 GND
- MAX485 A/B → DMX+ / DMX-

---

## 🔌 Step 5: Upload Firmware

### 5.1 Connect ESP32
1. Connect ESP32 to PC via USB
2. Wait for drivers to install (Windows)

### 5.2 Select Port
1. Tools → Port
2. Select: COM3 / COM4 / ttyUSB0 (varies)

### 5.3 Configure Upload Settings
- Board: "ESP32 Dev Module"
- Upload Speed: "921600"
- Flash Frequency: "80MHz"
- Flash Mode: "QIO"
- Flash Size: "4MB"
- Partition Scheme: "Default 4MB with spiffs"

### 5.4 Upload
1. Click Upload button (→)
2. Wait for "Connecting..."
3. If stuck, press and hold BOOT button on ESP32
4. Wait for upload to complete

### 5.5 Monitor Serial
1. Tools → Serial Monitor
2. Baud Rate: 115200
3. You should see:
   ```
   =================================
   ESP32 DMX Controller - MQTT Mode
   =================================
   Decoder ID: 1
   ✓ DMX initialized
   Connecting to WiFi.....
   ✓ WiFi connected
   IP: 192.168.1.100
   Connecting to MQTT broker (fountain.yourdomain.com:1883)...
   ✓ MQTT connected
   ✓ Subscribed to: esp32/cmd/d1/+
   =================================
   ✓ ESP32 READY
   =================================
   ```

---

## 🧪 Step 6: Testing

### 6.1 Test MQTT Connection (VPS)
Di VPS, jalankan:
```bash
# Subscribe to ESP32 status
mosquitto_sub -h localhost -t "esp32/status/d1" -u fountain -P fountain123

# Send test command
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":0,"b":0}' -u fountain -P fountain123
```

ESP32 should receive command and change LED channel 1 to red.

### 6.2 Test from Laravel Dashboard
1. Login ke dashboard
2. Go to Manual Control
3. Select Decoder 1, Channel 1
4. Set color: Red (255, 0, 0)
5. Click Apply

ESP32 should receive MQTT message and change color.

### 6.3 Monitor MQTT Traffic
Serial Monitor on ESP32 should show:
```
MQTT: Received [esp32/cmd/d1/color] (38 bytes)
Command: color
Color: Ch=1, RGB=(255,0,0)
```

---

## 🔄 Step 7: Setup Multiple ESP32 (Multi-Decoder)

### 7.1 Clone Configuration
For each additional ESP32:
1. Copy firmware file
2. Change `DECODER_ID`:
   - ESP32 #1: `DECODER_ID = 1`
   - ESP32 #2: `DECODER_ID = 2`
   - ESP32 #3: `DECODER_ID = 3`
   - etc.
3. Upload to respective ESP32

### 7.2 Verify Unique IDs
Each ESP32 should show different ID in Serial Monitor:
```
Decoder ID: 1  ← ESP32 #1
Decoder ID: 2  ← ESP32 #2
Decoder ID: 3  ← ESP32 #3
```

### 7.3 Test All Decoders
From VPS:
```bash
# Test Decoder 1
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m '{"channel":1,"r":255,"g":0,"b":0}' -u fountain -P fountain123

# Test Decoder 2
mosquitto_pub -h localhost -t "esp32/cmd/d2/color" -m '{"channel":1,"r":0,"g":255,"b":0}' -u fountain -P fountain123

# Test Decoder 3
mosquitto_pub -h localhost -t "esp32/cmd/d3/color" -m '{"channel":1,"r":0,"g":0,"b":255}' -u fountain -P fountain123
```

---

## 📡 MQTT Topics Reference

### Subscribe Topics (ESP32 receives)
```
esp32/cmd/d{decoder_id}/color        - Set channel color
esp32/cmd/d{decoder_id}/effect       - Start effect
esp32/cmd/d{decoder_id}/pump         - Control pump
esp32/cmd/d{decoder_id}/show         - Play show
esp32/cmd/d{decoder_id}/stop         - Stop current action
esp32/cmd/d{decoder_id}/alloff       - Turn all off
esp32/cmd/d{decoder_id}/brightness   - Set brightness
esp32/cmd/d{decoder_id}/speed        - Set effect speed
esp32/cmd/d{decoder_id}/master-brightness - Set master brightness
```

### Publish Topics (ESP32 sends)
```
esp32/status/d{decoder_id}  - Status updates (every 30s)
esp32/log/d{decoder_id}     - Log messages
```

---

## 🐛 Troubleshooting

### WiFi Connection Failed
```
✗ WiFi connection failed!
```

**Solutions:**
1. Check SSID and password
2. Check WiFi signal strength
3. Reboot router
4. Try different WiFi channel

### MQTT Connection Failed
```
✗ MQTT connection failed (rc=-2), retrying...
```

**Error Codes:**
- `-2` = Network failed
- `-4` = Timeout
- `5` = Unauthorized (wrong username/password)

**Solutions:**
1. Check VPS firewall allows port 1883
2. Verify MQTT_USER and MQTT_PASS
3. Check VPS IP/domain is correct
4. Test MQTT from PC first

### ESP32 Rebooting Loop
```
Guru Meditation Error: Core 1 panic'ed
```

**Solutions:**
1. Check power supply (need 5V 2A minimum)
2. Add `delay(100)` in loop()
3. Reduce MQTT buffer size
4. Check for memory leaks

### DMX Not Working
- Verify DMX wiring (A/B pins)
- Check DMX address matches
- Use DMX tester to verify signal
- Swap A/B pins if needed

---

## 📋 Wiring Diagram

```
ESP32          MAX485         DMX Fixture
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
GPIO 17  ───→  DI
GPIO 16  ───→  DE/RE
3.3V     ───→  VCC
GND      ───→  GND
             
               A (DMX+)  ───→  DMX+ (Pin 3)
               B (DMX-)  ───→  DMX- (Pin 2)
                         ───→  GND (Pin 1)
```

---

## 🔐 Security Tips

### Production Deployment
1. **Change default MQTT password:**
   ```cpp
   const char* MQTT_PASS = "your_secure_password_here";
   ```

2. **Enable SSL/TLS (port 8883):**
   ```cpp
   const int MQTT_PORT = 8883;
   // Add WiFiClientSecure
   ```

3. **MAC Address Filtering:**
   - Configure router to whitelist ESP32 MAC

4. **Firmware Protection:**
   - Enable Flash Encryption on ESP32

---

## 📚 Additional Resources

- [ESP32 Documentation](https://docs.espressif.com/projects/esp-idf/en/latest/esp32/)
- [PubSubClient Library](https://github.com/knolleary/pubsubclient)
- [ArduinoJson Documentation](https://arduinojson.org/)
- [DMX512 Protocol](https://en.wikipedia.org/wiki/DMX512)

---

**Created:** 2026-11-16  
**Version:** 1.0  
**Status:** Ready for Production ✅
