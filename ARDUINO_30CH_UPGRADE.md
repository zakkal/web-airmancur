# Arduino ESP32 - Upgrade ke 30 Channel per Decoder

## Target: 2 Decoder x 30 Channel = 60 DMX Channel Total

### Perubahan yang Diperlukan

---

## 1. Variable Declaration (Ganti di bagian atas file)

### SEBELUM:
```cpp
// LED State (8 channel RGB - 2 decoders @ 4 channel each)
struct Channel {
  uint8_t red;
  uint8_t green;
  uint8_t blue;
  uint8_t brightness;
  bool active;
  bool isLamp;
};

Channel channels[8];  // 8 channels total (2 decoders x 4 channels)
```

### SESUDAH:
```cpp
// LED/PUMP State (60 channel - 2 decoders @ 30 channel each)
// SMART DETECTION: System auto-detect apakah channel itu lamp (RGB) atau pump (single DMX)

// Channel info untuk 1-60
struct ChannelInfo {
  bool active;
  bool isLamp;        // true = RGB lamp (3 DMX), false = pump (1 DMX)
  uint8_t red;        // For lamp mode
  uint8_t green;      // For lamp mode
  uint8_t blue;       // For lamp mode
  uint8_t speed;      // For pump mode (0-255)
  uint8_t brightness; // Brightness percentage (0-100)
};

ChannelInfo channels[61];  // Index 0 unused, 1-60 untuk channel actual

// OLD arrays - TETAP ada untuk backwards compatibility
bool channelIsPump[61] = {false};  // Index 0 unused, 1-60
uint8_t channelSpeed[61] = {0};    // Speed 0-255
```

---

## 2. Setup() Function - Initialize 60 Channels

### SEBELUM:
```cpp
// Initialize 8 channels - ALL OFF by default
for (int i = 0; i < 8; i++) {
  channels[i].red = 0;
  channels[i].green = 0;
  channels[i].blue = 0;
  channels[i].brightness = 100;
  channels[i].active = false;
  channels[i].isLamp = true;
}
```

### SESUDAH:
```cpp
// Initialize 60 channels - ALL OFF by default
for (int i = 1; i <= 60; i++) {
  channels[i].active = false;
  channels[i].isLamp = true;  // Default to lamp mode
  channels[i].red = 0;
  channels[i].green = 0;
  channels[i].blue = 0;
  channels[i].speed = 0;
  channels[i].brightness = 100;
}
Serial.println("[OK] 60 Channels initialized (2 decoders x 30 channels)");
```

---

## 3. handleChannelColor() - Support Channel 1-60

### GANTI SELURUH FUNCTION:
```cpp
void handleChannelColor() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  
  // Parse decoder, channel, and RGB values
  int decoder = 0, channel = 0, r = 0, g = 0, b = 0;
  
  int decPos = body.indexOf("\"decoder\":");
  if (decPos > 0) {
    int commaPos = body.indexOf(",", decPos);
    decoder = body.substring(decPos + 10, commaPos).toInt();
  }
  
  int chPos = body.indexOf("\"channel\":");
  if (chPos > 0) {
    int commaPos = body.indexOf(",", chPos);
    channel = body.substring(chPos + 10, commaPos).toInt();
  }
  
  int rPos = body.indexOf("\"r\":");
  if (rPos > 0) {
    int commaPos = body.indexOf(",", rPos);
    r = body.substring(rPos + 4, commaPos).toInt();
  }
  
  int gPos = body.indexOf("\"g\":");
  if (gPos > 0) {
    int commaPos = body.indexOf(",", gPos);
    g = body.substring(gPos + 4, commaPos).toInt();
  }
  
  int bPos = body.indexOf("\"b\":");
  if (bPos > 0) {
    int bracePos = body.indexOf("}", bPos);
    b = body.substring(bPos + 4, bracePos).toInt();
  }
  
  // Calculate absolute channel (1-60) from decoder+channel
  // Decoder 1, Channel 1-30 → Channel 1-30
  // Decoder 2, Channel 1-30 → Channel 31-60
  int absoluteChannel = 0;
  if (decoder >= 1 && channel >= 1 && channel <= 30) {
    absoluteChannel = ((decoder - 1) * 30) + channel;
  }
  
  if (absoluteChannel >= 1 && absoluteChannel <= 60) {
    channels[absoluteChannel].isLamp = true;  // Mark as LAMP (RGB mode)
    channels[absoluteChannel].active = true;
    channels[absoluteChannel].red = constrain(r, 0, 255);
    channels[absoluteChannel].green = constrain(g, 0, 255);
    channels[absoluteChannel].blue = constrain(b, 0, 255);
    
    Serial.printf("✓ Channel %d (Decoder %d, Ch %d) → RGB(%d,%d,%d) [LAMP MODE]\n", 
                  absoluteChannel, decoder, channel, r, g, b);
    
    updateDMX();
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
  }
}
```

---

## 4. handlePumpControl() - Support Channel 1-60

### GANTI SELURUH FUNCTION:
```cpp
void handlePumpControl() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int decoder = 0, channel = 0, speed = 0;
  
  int decPos = body.indexOf("\"decoder\":");
  int chPos = body.indexOf("\"channel\":");
  int speedPos = body.indexOf("\"speed\":");
  
  if (decPos > 0) decoder = body.substring(decPos + 10, body.indexOf(",", decPos)).toInt();
  if (chPos > 0) channel = body.substring(chPos + 10, body.indexOf(",", chPos)).toInt();
  if (speedPos > 0) speed = body.substring(speedPos + 8, body.indexOf(",", speedPos) > 0 ? body.indexOf(",", speedPos) : body.indexOf("}", speedPos)).toInt();
  
  // Calculate absolute channel (1-60)
  int absoluteChannel = 0;
  if (decoder >= 1 && channel >= 1 && channel <= 30) {
    absoluteChannel = ((decoder - 1) * 30) + channel;
  }
  
  if (absoluteChannel >= 1 && absoluteChannel <= 60) {
    channels[absoluteChannel].isLamp = false;  // Mark as PUMP (single DMX)
    channels[absoluteChannel].active = (speed > 0);
    channels[absoluteChannel].speed = constrain(speed, 0, 255);
    
    Serial.printf("✓ Channel %d (Decoder %d, Ch %d) → Speed %d/255 [PUMP MODE]\n", 
                  absoluteChannel, decoder, channel, speed);
    
    updateDMX();
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
  }
}
```

---

## 5. updateDMX() - Handle 60 Channels dengan Smart Detection

### GANTI SELURUH FUNCTION:
```cpp
void updateDMX() {
  // Clear all DMX data (support up to 180 addresses = 60 channels x 3 RGB max)
  for (int i = 1; i <= 180; i++) {
    dmxData[i] = 0;
  }
  
  // Process channels 1-60
  for (int ch = 1; ch <= 60; ch++) {
    if (!channels[ch].active) continue;  // Skip inactive channels
    
    if (channels[ch].isLamp) {
      // LAMP MODE: 3 DMX channels for RGB
      // Channel 1 → DMX 1,2,3
      // Channel 2 → DMX 4,5,6
      // Channel 10 → DMX 28,29,30
      int dmxAddr = ((ch - 1) * 3) + 1;
      
      float bright = (channels[ch].brightness / 100.0) * (masterBrightness / 100.0);
      
      dmxData[dmxAddr]     = (uint8_t)(channels[ch].red * bright);
      dmxData[dmxAddr + 1] = (uint8_t)(channels[ch].green * bright);
      dmxData[dmxAddr + 2] = (uint8_t)(channels[ch].blue * bright);
      
    } else {
      // PUMP MODE: 1 DMX channel
      // Channel number = DMX address directly
      dmxData[ch] = channels[ch].speed;
    }
  }
  
  // Send DMX packet
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}
```

---

## 6. handleChannelOff() - Support Channel 1-60

### GANTI BAGIAN CHANNEL CALCULATION:
```cpp
void handleChannelOff() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int decoder = 0, channel = 0;
  
  int decPos = body.indexOf("\"decoder\":");
  int chPos = body.indexOf("\"channel\":");
  
  if (decPos > 0) decoder = body.substring(decPos + 10, body.indexOf(",", decPos)).toInt();
  if (chPos > 0) channel = body.substring(chPos + 10, body.indexOf(",", chPos) > 0 ? body.indexOf(",", chPos) : body.indexOf("}", chPos)).toInt();
  
  // Calculate absolute channel (1-60)
  int absoluteChannel = 0;
  if (decoder >= 1 && channel >= 1 && channel <= 30) {
    absoluteChannel = ((decoder - 1) * 30) + channel;
  }
  
  if (absoluteChannel >= 1 && absoluteChannel <= 60) {
    channels[absoluteChannel].active = false;
    channels[absoluteChannel].red = 0;
    channels[absoluteChannel].green = 0;
    channels[absoluteChannel].blue = 0;
    channels[absoluteChannel].speed = 0;
    
    Serial.printf("✓ Channel %d OFF (Decoder %d, Ch %d)\n", absoluteChannel, decoder, channel);
    updateDMX();
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
  }
}
```

---

## 7. handleAllOff() - Turn Off Semua 60 Channel

### GANTI:
```cpp
void handleAllOff() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  // Turn OFF all 60 channels
  for (int i = 1; i <= 60; i++) {
    channels[i].active = false;
    channels[i].red = 0;
    channels[i].green = 0;
    channels[i].blue = 0;
    channels[i].speed = 0;
  }
  
  effectRunning = false;
  currentEffect = 0;
  
  updateDMX();
  delay(10);
  updateDMX();  // Send twice
  
  Serial.println("✓ All 60 channels OFF");
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}
```

---

## 8. handleStatus() - Report 60 Channels

### UPDATE JSON OUTPUT:
```cpp
void handleStatus() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  String json = "{\"ip\":\"" + WiFi.localIP().toString() + "\",";
  json += "\"rssi\":" + String(WiFi.RSSI()) + ",";
  json += "\"total_channels\":60,";
  json += "\"decoders\":2,";
  json += "\"channels_per_decoder\":30,";
  
  // Count active channels
  int activeCount = 0;
  for (int i = 1; i <= 60; i++) {
    if (channels[i].active) activeCount++;
  }
  json += "\"active_channels\":" + String(activeCount) + ",";
  json += "\"effect_running\":" + String(effectRunning ? "true" : "false");
  json += "}";
  
  server.send(200, "application/json", json);
}
```

---

## 9. Serial Monitor Output - Update Messages

### UPDATE:
```cpp
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n╔═══════════════════════════════════════╗");
  Serial.println("║  ESP32 DMX Controller - 2 Decoders   ║");
  Serial.println("║  60 Channels Total (30+30)           ║");
  Serial.println("║  Smart Detection: Lamp/Pump          ║");
  Serial.println("╚═══════════════════════════════════════╝\n");
  
  // ... rest of setup
}
```

---

## Testing Commands

### Test Decoder 1, Channel 10 (RGB Lamp):
```bash
curl -X POST http://192.168.43.161/api/channel/color \
  -H "Content-Type: application/json" \
  -d '{"decoder":1,"channel":10,"r":255,"g":0,"b":0}'
```

### Test Decoder 2, Channel 15 (Pump):
```bash
curl -X POST http://192.168.43.161/api/pump/control \
  -H "Content-Type: application/json" \
  -d '{"decoder":2,"channel":15,"speed":200}'
```

### Test Turn Off Channel:
```bash
curl -X POST http://192.168.43.161/api/channel/off \
  -H "Content-Type: application/json" \
  -d '{"decoder":1,"channel":10}'
```

---

## DMX Address Mapping

### Decoder 1 (DMX Start Address: 1)
```
Channel 1  → DMX 1,2,3 (RGB) atau DMX 1 (Pump)
Channel 2  → DMX 4,5,6 (RGB) atau DMX 2 (Pump)
...
Channel 10 → DMX 28,29,30 (RGB) atau DMX 10 (Pump)
...
Channel 30 → DMX 88,89,90 (RGB) atau DMX 30 (Pump)
```

### Decoder 2 (DMX Start Address: 31)
```
Channel 1  → DMX 31 (Absolute Channel 31)
Channel 2  → DMX 32 (Absolute Channel 32)
...
Channel 30 → DMX 60 (Absolute Channel 60)
```

---

## Summary

✅ Support **60 channel total** (2 decoder x 30 channel)  
✅ **Smart Detection**: Auto-detect lamp (3 DMX RGB) vs pump (1 DMX)  
✅ **Flexible DMX addressing**: Lamp pakai 3 DMX, pump pakai 1 DMX  
✅ **API tetap sama**: Laravel kirim decoder + channel, Arduino hitung absolute channel  
✅ **Backwards compatible**: Old code tetap jalan  

**Next Step**: Upload code ini ke ESP32 dan test dengan Laravel!
