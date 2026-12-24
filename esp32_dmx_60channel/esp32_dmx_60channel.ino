// ESP32 DMX Controller - Multi Decoder Support (Flexible)
// Support: Up to 7 Decoders, 210 Channels Total
// Configurable: Each decoder can have different channel count
// Smart Detection: Lamp (RGB 3-DMX) vs Pump (Single 1-DMX)

#include <WiFi.h>
#include <WebServer.h>
#include <esp_dmx.h>

// WiFi Configuration
const char* WIFI_SSID = "Camp Zuzu";
const char* WIFI_PASS = "imtek12345";

// DMX Configuration
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];

// Web Server
WebServer server(80);

// Decoder Configuration (Flexible)
#define MAX_DECODERS 7
#define MAX_CHANNELS_PER_DECODER 30
#define TOTAL_CHANNELS 210  // 7 × 30 = 210 max

// Decoder Info
struct DecoderConfig {
  int channelCount;  // How many channels this decoder has
  int startDMX;      // Starting DMX address for this decoder
};

DecoderConfig decoders[MAX_DECODERS + 1];  // Index 0 unused, 1-7 for decoders
int totalActiveChannels = 0;  // Track total active channels based on decoder config

// Channel State (up to 210 channels for 7 decoders)
struct ChannelInfo {
  bool active;
  bool isLamp;        // true = RGB lamp (3 DMX), false = pump (1 DMX)
  uint8_t red;        // For lamp mode
  uint8_t green;      // For lamp mode
  uint8_t blue;       // For lamp mode
  uint8_t speed;      // For pump mode (0-255)
  uint8_t brightness; // Brightness percentage (0-100)
  
  // Per-channel effect state
  bool effectActive;    // Is effect running on this channel?
  int effectId;         // Which effect (1-9)
  int effectStep;       // Animation step for this channel
};

ChannelInfo channels[TOTAL_CHANNELS + 1];  // Index 0 unused, 1-210 for actual channels

// Global Effect State (for speed and brightness control)
uint8_t effectSpeed = 50;
uint8_t masterBrightness = 100;
unsigned long lastEffectUpdate = 0;

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n╔═══════════════════════════════════════╗");
  Serial.println("║  ESP32 DMX Controller - FLEXIBLE     ║");
  Serial.println("║  Support: Up to 7 Decoders           ║");
  Serial.println("║  Smart Detection: Lamp/Pump          ║");
  Serial.println("╚═══════════════════════════════════════╝\n");

  // ===== DECODER CONFIGURATION =====
  // Configure your decoders here
  // Format: decoders[id].channelCount = X; decoders[id].startDMX = Y;
  
  decoders[1].channelCount = 30;   // Decoder 1: 30 channels
  decoders[1].startDMX = 1;        // Starting at DMX address 1
  
  decoders[2].channelCount = 30;   // Decoder 2: 30 channels  
  decoders[2].startDMX = 91;       // Starting at DMX address 91 (after Decoder 1's 90 addresses)
  
  decoders[3].channelCount = 30;   // Decoder 3: 30 channels
  decoders[3].startDMX = 55;       // Starting at DMX address 55
  
  decoders[4].channelCount = 30;   // Decoder 4: 30 channels
  decoders[4].startDMX = 145;      // Starting at DMX address 145
  
  decoders[5].channelCount = 30;   // Decoder 5: 30 channels
  decoders[5].startDMX = 235;      // Starting at DMX address 235
  
  decoders[6].channelCount = 30;   // Decoder 6: 30 channels
  decoders[6].startDMX = 325;      // Starting at DMX address 325
  
  decoders[7].channelCount = 30;   // Decoder 7: 30 channels
  decoders[7].startDMX = 415;      // Starting at DMX address 415
  
  // Calculate total active channels
  totalActiveChannels = 0;
  for (int d = 1; d <= MAX_DECODERS; d++) {
    if (decoders[d].channelCount > 0) {
      totalActiveChannels += decoders[d].channelCount;
    }
  }
  
  Serial.println("===== DECODER CONFIGURATION =====");
  for (int d = 1; d <= MAX_DECODERS; d++) {
    if (decoders[d].channelCount > 0) {
      Serial.printf("Decoder %d: %d channels, DMX addr %d-%d\n", 
                    d, 
                    decoders[d].channelCount, 
                    decoders[d].startDMX,
                    decoders[d].startDMX + (decoders[d].channelCount * 3) - 1);
    }
  }
  Serial.printf("TOTAL: %d channels\n", totalActiveChannels);
  Serial.println("=================================\n");

  // Initialize all channels - ALL OFF
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    channels[i].active = false;
    channels[i].isLamp = true;  // Default to lamp mode
    channels[i].red = 0;
    channels[i].green = 0;
    channels[i].blue = 0;
    channels[i].speed = 0;
    channels[i].brightness = 100;
    
    // Initialize effect state
    channels[i].effectActive = false;
    channels[i].effectId = 0;
    channels[i].effectStep = 0;
  }
  Serial.printf("[OK] %d Channels initialized: OFF\n", totalActiveChannels);

  // Setup DMX
  setupDMX();
  
  // Send initial OFF state
  updateDMX();
  delay(100);
  updateDMX();
  Serial.println("[OK] DMX initialized");

  // Connect WiFi
  connectWiFi();

  // Setup API Routes
  setupRoutes();
  
  server.begin();
  
  Serial.println("\n╔═══════════════════════════════════════╗");
  Serial.println("║  READY!                              ║");
  Serial.print("║  API: http://");
  Serial.print(WiFi.localIP());
  Serial.println("            ║");
  Serial.println("╚═══════════════════════════════════════╝\n");
}

void loop() {
  server.handleClient();
  
  // Run effects for all channels that have active effects
  if (millis() - lastEffectUpdate >= 5) {
    lastEffectUpdate = millis();
    
    for (int i = 1; i <= TOTAL_CHANNELS; i++) {
      if (channels[i].effectActive && channels[i].effectId > 0) {
        runEffectOnChannel(i, channels[i].effectId);
        channels[i].effectStep++;
      }
    }
  }
  
  updateDMX();
  delay(5);
}

void setupDMX() {
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("[ERROR] DMX Driver Failed!");
    while (true) delay(1000);
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("[OK] DMX Ready (TX:16, RX:17)");
}

void connectWiFi() {
  Serial.print("[WiFi] Connecting to " + String(WIFI_SSID));
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 30) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println(" Connected!");
    Serial.println("[WiFi] IP: " + WiFi.localIP().toString());
  } else {
    Serial.println(" FAILED!");
  }
}

void setupRoutes() {
  // CORS preflight
  server.on("/api/channel/color", HTTP_OPTIONS, handleOptions);
  server.on("/api/pump/control", HTTP_OPTIONS, handleOptions);
  server.on("/api/channel/off", HTTP_OPTIONS, handleOptions);
  server.on("/api/all/off", HTTP_OPTIONS, handleOptions);
  server.on("/api/effect/start", HTTP_OPTIONS, handleOptions);
  server.on("/api/effect/stop", HTTP_OPTIONS, handleOptions);
  server.on("/api/effect/speed", HTTP_OPTIONS, handleOptions);
  server.on("/api/effect/brightness", HTTP_OPTIONS, handleOptions);
  server.on("/api/status", HTTP_OPTIONS, handleOptions);
  
  // Main endpoints
  server.on("/api/channel/color", HTTP_POST, handleChannelColor);
  server.on("/api/pump/control", HTTP_POST, handlePumpControl);
  server.on("/api/channel/off", HTTP_POST, handleChannelOff);
  server.on("/api/all/off", HTTP_POST, handleAllOff);
  server.on("/api/effect/start", HTTP_POST, handleEffectStart);
  server.on("/api/effect/stop", HTTP_POST, handleEffectStop);
  server.on("/api/effect/speed", HTTP_POST, handleEffectSpeed);
  server.on("/api/effect/brightness", HTTP_POST, handleMasterBrightness);
  server.on("/api/status", HTTP_GET, handleStatus);
  server.on("/api/dmx-debug", HTTP_GET, handleDMXDebug);
  server.on("/", handleRoot);
}

void handleOptions() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type, Authorization");
  server.sendHeader("Access-Control-Max-Age", "86400");
  server.send(204);
}

void handleChannelColor() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int decoder = 0, channel = 0, r = 0, g = 0, b = 0;
  
  // Parse JSON
  int decPos = body.indexOf("\"decoder\":");
  if (decPos > 0) decoder = body.substring(decPos + 10, body.indexOf(",", decPos)).toInt();
  
  int chPos = body.indexOf("\"channel\":");
  if (chPos > 0) channel = body.substring(chPos + 10, body.indexOf(",", chPos)).toInt();
  
  int rPos = body.indexOf("\"r\":");
  if (rPos > 0) r = body.substring(rPos + 4, body.indexOf(",", rPos)).toInt();
  
  int gPos = body.indexOf("\"g\":");
  if (gPos > 0) g = body.substring(gPos + 4, body.indexOf(",", gPos)).toInt();
  
  int bPos = body.indexOf("\"b\":");
  if (bPos > 0) b = body.substring(bPos + 4, body.indexOf("}", bPos)).toInt();
  
  // Validate decoder and channel
  if (decoder < 1 || decoder > MAX_DECODERS || decoders[decoder].channelCount == 0) {
    server.send(400, "application/json", "{\"error\":\"invalid decoder\"}");
    return;
  }
  
  if (channel < 1 || channel > decoders[decoder].channelCount) {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
    return;
  }
  
  // Calculate absolute channel number
  int absoluteChannel = 0;
  for (int d = 1; d < decoder; d++) {
    absoluteChannel += decoders[d].channelCount;
  }
  absoluteChannel += channel;
  
  if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_CHANNELS) {
    channels[absoluteChannel].isLamp = true;
    channels[absoluteChannel].active = true;
    channels[absoluteChannel].red = constrain(r, 0, 255);
    channels[absoluteChannel].green = constrain(g, 0, 255);
    channels[absoluteChannel].blue = constrain(b, 0, 255);
    
    Serial.printf("✓ CH%d (D%d-C%d) RGB(%d,%d,%d) [LAMP]\n", 
                  absoluteChannel, decoder, channel, r, g, b);
    
    updateDMX();
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
  }
}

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
  if (decPos > 0) decoder = body.substring(decPos + 10, body.indexOf(",", decPos)).toInt();
  
  int chPos = body.indexOf("\"channel\":");
  if (chPos > 0) channel = body.substring(chPos + 10, body.indexOf(",", chPos)).toInt();
  
  int speedPos = body.indexOf("\"speed\":");
  if (speedPos > 0) {
    int endPos = body.indexOf(",", speedPos);
    if (endPos < 0) endPos = body.indexOf("}", speedPos);
    speed = body.substring(speedPos + 8, endPos).toInt();
  }
  
  // Validate decoder and channel
  if (decoder < 1 || decoder > MAX_DECODERS || decoders[decoder].channelCount == 0) {
    server.send(400, "application/json", "{\"error\":\"invalid decoder\"}");
    return;
  }
  
  if (channel < 1 || channel > decoders[decoder].channelCount) {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
    return;
  }
  
  // Calculate absolute channel
  int absoluteChannel = 0;
  for (int d = 1; d < decoder; d++) {
    absoluteChannel += decoders[d].channelCount;
  }
  absoluteChannel += channel;
  
  if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_CHANNELS) {
    channels[absoluteChannel].isLamp = false;  // Mark as PUMP
    channels[absoluteChannel].active = (speed > 0);
    channels[absoluteChannel].speed = constrain(speed, 0, 255);
    
    Serial.printf("✓ CH%d (D%d-C%d) Speed=%d [PUMP]\n", 
                  absoluteChannel, decoder, channel, speed);
    
    updateDMX();
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
  }
}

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
  if (decPos > 0) decoder = body.substring(decPos + 10, body.indexOf(",", decPos)).toInt();
  
  int chPos = body.indexOf("\"channel\":");
  if (chPos > 0) {
    int endPos = body.indexOf(",", chPos);
    if (endPos < 0) endPos = body.indexOf("}", chPos);
    channel = body.substring(chPos + 10, endPos).toInt();
  }
  
  // Validate decoder and channel
  if (decoder < 1 || decoder > MAX_DECODERS || decoders[decoder].channelCount == 0) {
    server.send(400, "application/json", "{\"error\":\"invalid decoder\"}");
    return;
  }
  
  if (channel < 1 || channel > decoders[decoder].channelCount) {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
    return;
  }
  
  // Calculate absolute channel
  int absoluteChannel = 0;
  for (int d = 1; d < decoder; d++) {
    absoluteChannel += decoders[d].channelCount;
  }
  absoluteChannel += channel;
  
  if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_CHANNELS) {
    // CRITICAL: Stop effect if running on this channel
    if (channels[absoluteChannel].effectActive) {
      channels[absoluteChannel].effectActive = false;
      channels[absoluteChannel].effectId = 0;
      Serial.printf("⏹️ Stopped effect on CH%d\n", absoluteChannel);
    }
    
    channels[absoluteChannel].active = false;
    channels[absoluteChannel].red = 0;
    channels[absoluteChannel].green = 0;
    channels[absoluteChannel].blue = 0;
    channels[absoluteChannel].speed = 0;
    
    Serial.printf("✓ CH%d OFF (D%d-C%d)\n", absoluteChannel, decoder, channel);
    updateDMX();
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
  }
}

void handleAllOff() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    channels[i].active = false;
    channels[i].red = 0;
    channels[i].green = 0;
    channels[i].blue = 0;
    channels[i].speed = 0;
    
    // Stop effects on all channels
    channels[i].effectActive = false;
    channels[i].effectId = 0;
  }
  
  updateDMX();
  delay(10);
  updateDMX();
  
  Serial.printf("✓ All %d channels OFF\n", totalActiveChannels);
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleEffectStart() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int effectPos = body.indexOf("\"effect\":");
  
  if (effectPos > 0) {
    int effectId = body.substring(effectPos + 9, body.indexOf(",", effectPos) > 0 ? body.indexOf(",", effectPos) : body.indexOf("}", effectPos)).toInt();
    
    // Parse decoder and channel
    int decoderPos = body.indexOf("\"decoder\":");
    int channelPos = body.indexOf("\"channel\":");
    
    if (decoderPos > 0 && channelPos > 0) {
      // Start effect on specific channel
      int decoder = body.substring(decoderPos + 10, body.indexOf(",", decoderPos)).toInt();
      int channel = body.substring(channelPos + 10, body.indexOf(",", channelPos) > 0 ? body.indexOf(",", channelPos) : body.indexOf("}", channelPos)).toInt();
      
      // Validate decoder and channel
      if (decoder < 1 || decoder > MAX_DECODERS || decoders[decoder].channelCount == 0) {
        server.send(400, "application/json", "{\"error\":\"invalid decoder\"}");
        return;
      }
      
      if (channel < 1 || channel > decoders[decoder].channelCount) {
        server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
        return;
      }
      
      // Calculate absolute channel
      int absoluteChannel = 0;
      for (int d = 1; d < decoder; d++) {
        absoluteChannel += decoders[d].channelCount;
      }
      absoluteChannel += channel;
      
      if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_CHANNELS) {
        // Activate effect on this channel
        channels[absoluteChannel].effectActive = true;
        channels[absoluteChannel].effectId = effectId;
        channels[absoluteChannel].effectStep = 0;
        channels[absoluteChannel].active = true;
        channels[absoluteChannel].isLamp = true;
        
        Serial.printf("✓ Effect %d started on Decoder %d Channel %d (Absolute CH%d)\n", 
                      effectId, decoder, channel, absoluteChannel);
      }
    } else {
      // Start effect on channels 1-8 (legacy mode)
      for (int i = 1; i <= 8 && i <= totalActiveChannels; i++) {
        channels[i].effectActive = true;
        channels[i].effectId = effectId;
        channels[i].effectStep = 0;
        channels[i].active = true;
        channels[i].isLamp = true;
      }
      
      Serial.printf("✓ Effect %d started (channels 1-8)\n", effectId);
    }
    
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"missing effect\"}");
  }
}

void handleEffectStop() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  // Stop all effects on all channels
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    channels[i].effectActive = false;
    channels[i].effectId = 0;
  }
  
  Serial.println("✓ All effects stopped");
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleEffectSpeed() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int speedPos = body.indexOf("\"speed\":");
  
  if (speedPos > 0) {
    effectSpeed = body.substring(speedPos + 8, body.indexOf("}", speedPos)).toInt();
    effectSpeed = constrain(effectSpeed, 1, 100);
    Serial.printf("✓ Effect speed: %d%%\n", effectSpeed);
  }
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleMasterBrightness() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int brightPos = body.indexOf("\"brightness\":");
  
  if (brightPos > 0) {
    masterBrightness = body.substring(brightPos + 13, body.indexOf("}", brightPos)).toInt();
    masterBrightness = constrain(masterBrightness, 0, 100);
    Serial.printf("✓ Master brightness: %d%%\n", masterBrightness);
  }
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleStatus() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  int activeCount = 0;
  int effectCount = 0;
  int configuredDecoders = 0;
  
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    if (channels[i].active) activeCount++;
    if (channels[i].effectActive) effectCount++;
  }
  
  for (int d = 1; d <= MAX_DECODERS; d++) {
    if (decoders[d].channelCount > 0) configuredDecoders++;
  }
  
  String json = "{";
  json += "\"ip\":\"" + WiFi.localIP().toString() + "\",";
  json += "\"rssi\":" + String(WiFi.RSSI()) + ",";
  json += "\"total_channels\":" + String(totalActiveChannels) + ",";
  json += "\"decoders\":" + String(configuredDecoders) + ",";
  json += "\"active_channels\":" + String(activeCount) + ",";
  json += "\"effects_running\":" + String(effectCount) + ",";
  json += "\"decoder_config\":[";
  
  bool firstDecoder = true;
  for (int d = 1; d <= MAX_DECODERS; d++) {
    if (decoders[d].channelCount > 0) {
      if (!firstDecoder) json += ",";
      json += "{\"id\":" + String(d);
      json += ",\"channels\":" + String(decoders[d].channelCount);
      json += ",\"dmx_start\":" + String(decoders[d].startDMX) + "}";
      firstDecoder = false;
    }
  }
  json += "]";
  json += "}";
  
  server.send(200, "application/json", json);
}

void handleDMXDebug() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  
  String json = "{\"channels\":[";
  
  for (int i = 1; i <= totalActiveChannels; i++) {
    if (i > 1) json += ",";
    json += "{\"ch\":" + String(i);
    json += ",\"active\":" + String(channels[i].active ? "true" : "false");
    json += ",\"lamp\":" + String(channels[i].isLamp ? "true" : "false");
    
    if (channels[i].isLamp) {
      json += ",\"rgb\":[" + String(channels[i].red) + "," + String(channels[i].green) + "," + String(channels[i].blue) + "]";
    } else {
      json += ",\"speed\":" + String(channels[i].speed);
    }
    
    json += "}";
  }
  
  json += "]}";
  server.send(200, "application/json", json);
}

void handleRoot() {
  String html = "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
  html += "<title>ESP32 DMX - Flexible Multi-Decoder</title></head><body>";
  html += "<h1>ESP32 DMX Controller</h1>";
  html += "<p><strong>" + String(totalActiveChannels) + " Channels Total</strong></p>";
  html += "<p>IP: " + WiFi.localIP().toString() + "</p>";
  html += "<h2>Decoder Configuration:</h2><ul>";
  
  for (int d = 1; d <= MAX_DECODERS; d++) {
    if (decoders[d].channelCount > 0) {
      html += "<li>Decoder " + String(d) + ": " + String(decoders[d].channelCount) + " channels, DMX " + String(decoders[d].startDMX) + "</li>";
    }
  }
  
  html += "</ul><h2>API Endpoints:</h2>";
  html += "<ul>";
  html += "<li>POST /api/channel/color - Set RGB lamp</li>";
  html += "<li>POST /api/pump/control - Control pump</li>";
  html += "<li>POST /api/channel/off - Turn off channel</li>";
  html += "<li>POST /api/all/off - Turn off all</li>";
  html += "<li>POST /api/effect/start - Start effect</li>";
  html += "<li>POST /api/effect/stop - Stop effect</li>";
  html += "<li>GET /api/status - System status</li>";
  html += "<li>GET /api/dmx-debug - Debug info</li>";
  html += "</ul>";
  html += "</body></html>";
  
  server.send(200, "text/html", html);
}

void updateDMX() {
  // Clear entire DMX buffer
  for (int i = 1; i <= 512; i++) {
    dmxData[i] = 0;
  }
  
  // Process channels based on decoder configuration
  int absoluteChannel = 0;
  
  for (int d = 1; d <= MAX_DECODERS; d++) {
    if (decoders[d].channelCount == 0) continue;  // Skip unconfigured decoders
    
    for (int localCh = 1; localCh <= decoders[d].channelCount; localCh++) {
      absoluteChannel++;
      
      if (!channels[absoluteChannel].active) continue;
      
      if (channels[absoluteChannel].isLamp) {
        // LAMP MODE: 3 DMX channels for RGB
        // Calculate DMX address based on decoder start + channel offset
        int dmxAddr = decoders[d].startDMX + ((localCh - 1) * 3);
        
        float bright = (channels[absoluteChannel].brightness / 100.0) * (masterBrightness / 100.0);
        
        dmxData[dmxAddr]     = (uint8_t)(channels[absoluteChannel].red * bright);
        dmxData[dmxAddr + 1] = (uint8_t)(channels[absoluteChannel].green * bright);
        dmxData[dmxAddr + 2] = (uint8_t)(channels[absoluteChannel].blue * bright);
        
      } else {
        // PUMP MODE: 1 DMX channel
        int dmxAddr = decoders[d].startDMX + (localCh - 1);
        dmxData[dmxAddr] = channels[absoluteChannel].speed;
      }
    }
  }
  
  // Send DMX packet
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}

void runEffectOnChannel(int channelIndex, int effectId) {
  // Speed control (map 1-100% to delay multiplier)
  int speedDelay = map(effectSpeed, 1, 100, 10, 1);
  
  // Only update effect if enough steps passed
  if (channels[channelIndex].effectStep % speedDelay != 0) {
    return;
  }
  
  int step = channels[channelIndex].effectStep / speedDelay;
  
  switch (effectId) {
    case 1:  effectRainbow(channelIndex, step); break;
    case 2:  effectStrobe(channelIndex, step); break;
    case 3:  effectFade(channelIndex, step); break;
    case 4:  effectChase(channelIndex, step); break;
    case 5:  effectBlink(channelIndex, step); break;
    case 6:  effectWave(channelIndex, step); break;
    case 7:  effectFire(channelIndex, step); break;
    case 8:  effectOcean(channelIndex, step); break;
    case 9:  effectPolice(channelIndex, step); break;
  }
}

void effectRainbow(int ch, int step) {
  channels[ch].active = true;
  channels[ch].isLamp = true;
  
  int hue = (step * 5) % 360;
  
  uint8_t r, g, b;
  HSVtoRGB(hue, 100, 100, &r, &g, &b);
  
  channels[ch].red = r;
  channels[ch].green = g;
  channels[ch].blue = b;
}

void effectStrobe(int ch, int step) {
  bool on = (step % 2 == 0);
  
  channels[ch].active = on;
  channels[ch].isLamp = true;
  channels[ch].red = 255;
  channels[ch].green = 255;
  channels[ch].blue = 255;
}

void effectFade(int ch, int step) {
  int brightness = (step % 100);
  
  channels[ch].active = true;
  channels[ch].isLamp = true;
  channels[ch].red = brightness * 2.55;
  channels[ch].green = brightness * 2.55;
  channels[ch].blue = brightness * 2.55;
}

void effectChase(int ch, int step) {
  // Single channel - just blink
  bool on = (step % 2 == 0);
  
  channels[ch].active = on;
  channels[ch].isLamp = true;
  channels[ch].red = 0;
  channels[ch].green = 255;
  channels[ch].blue = 255; // Cyan
}

void effectBlink(int ch, int step) {
  bool on = (step % 4 < 2);
  
  channels[ch].active = on;
  channels[ch].isLamp = true;
  channels[ch].red = 255;
  channels[ch].green = 100;
  channels[ch].blue = 0; // Orange
}

void effectWave(int ch, int step) {
  channels[ch].active = true;
  channels[ch].isLamp = true;
  
  int phase = (step * 10) % 360;
  float brightness = (sin(phase * 0.0174533) + 1) / 2;
  
  channels[ch].red = 0;
  channels[ch].green = 100 * brightness;
  channels[ch].blue = 255 * brightness;
}

void effectFire(int ch, int step) {
  channels[ch].active = true;
  channels[ch].isLamp = true;
  
  int flicker = random(180, 255);
  channels[ch].red = flicker;
  channels[ch].green = random(0, flicker / 2);
  channels[ch].blue = 0;
}

void effectOcean(int ch, int step) {
  channels[ch].active = true;
  channels[ch].isLamp = true;
  
  int phase = (step * 5) % 360;
  float brightness = (sin(phase * 0.0174533) + 1) / 2;
  
  channels[ch].red = 0;
  channels[ch].green = 100 * brightness;
  channels[ch].blue = 200 + (55 * brightness);
}

void effectPolice(int ch, int step) {
  int phase = (step / 2) % 2;
  
  channels[ch].active = true;
  channels[ch].isLamp = true;
  
  if (phase == 0) {
    channels[ch].red = 255;
    channels[ch].green = 0;
    channels[ch].blue = 0; // RED
  } else {
    channels[ch].red = 0;
    channels[ch].green = 0;
    channels[ch].blue = 255; // BLUE
  }
}

void HSVtoRGB(int h, int s, int v, uint8_t* r, uint8_t* g, uint8_t* b) {
  // Simplified HSV to RGB conversion
  // h = 0-359 (hue in degrees)
  // s = 0-100 (saturation percentage)
  // v = 0-100 (value/brightness percentage)
  
  float H = h / 60.0;
  float S = s / 100.0;
  float V = v / 100.0;
  
  int region = (int)H;
  float remainder = H - region;
  
  float p = V * (1.0 - S);
  float q = V * (1.0 - (S * remainder));
  float t = V * (1.0 - (S * (1.0 - remainder)));
  
  switch (region) {
    case 0:
      *r = (uint8_t)(V * 255);
      *g = (uint8_t)(t * 255);
      *b = (uint8_t)(p * 255);
      break;
    case 1:
      *r = (uint8_t)(q * 255);
      *g = (uint8_t)(V * 255);
      *b = (uint8_t)(p * 255);
      break;
    case 2:
      *r = (uint8_t)(p * 255);
      *g = (uint8_t)(V * 255);
      *b = (uint8_t)(t * 255);
      break;
    case 3:
      *r = (uint8_t)(p * 255);
      *g = (uint8_t)(q * 255);
      *b = (uint8_t)(V * 255);
      break;
    case 4:
      *r = (uint8_t)(t * 255);
      *g = (uint8_t)(p * 255);
      *b = (uint8_t)(V * 255);
      break;
    default: // case 5
      *r = (uint8_t)(V * 255);
      *g = (uint8_t)(p * 255);
      *b = (uint8_t)(q * 255);
      break;
  }
}
