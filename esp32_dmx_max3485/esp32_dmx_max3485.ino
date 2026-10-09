/*
 * Air Mancur ESP32 Controller - Laravel Integration
 * MAX3485 + DMX512 Version (Auto Direction Control)
 * 
 * Hardware:
 * - ESP32 Dev Board
 * - MAX3485 Module (with auto direction control)
 * - DMX Fixtures (LED RGB + optional pumps)
 * 
 * Connections (SIMPLE - Only 4 wires!):
 * ESP32 Pin 16 (TXD) → MAX3485 TXD/DI
 * ESP32 Pin 17 (RXD) → MAX3485 RXD/RO
 * ESP32 GND → MAX3485 GND
 * ESP32 3.3V → MAX3485 VCC
 * 
 * MAX3485 A & B → DMX Fixture DMX+ & DMX-
 * Add 120Ω terminator at end of DMX line
 * 
 * Note: Module ini sudah punya auto direction control internal
 *       Tidak perlu pin DE/RE tambahan!
 */

#include <WiFi.h>
#include <WebServer.h>
#include <ESPmDNS.h>
#include <ArduinoJson.h>
#include <ESP_DMX.h>

// WiFi Configuration - GANTI DENGAN WIFI ANDA!
const char* ssid = "IMTEK";
const char* password = "IMTEK2025";

// DMX Configuration
#define DMX_TX_PIN 16          // TXD pin untuk MAX3485
#define DMX_RX_PIN 17          // RXD pin untuk MAX3485  
#define DMX_EN_PIN -1          // Tidak dipakai (auto direction control)
#define DMX_SERIAL_PORT 2      // Use UART2

// DMX Channel Mapping - SESUAIKAN DENGAN DMX FIXTURE ANDA!
#define DMX_CH_RED 1           // Channel untuk Red
#define DMX_CH_GREEN 2         // Channel untuk Green
#define DMX_CH_BLUE 3          // Channel untuk Blue
#define DMX_CH_BRIGHTNESS 4    // Channel untuk Master Dimmer (optional)
#define DMX_CH_PUMP1 5         // Channel untuk Pump 1 (optional)
#define DMX_CH_PUMP2 6         // Channel untuk Pump 2 (optional)
#define DMX_CH_PUMP3 7         // Channel untuk Pump 3 (optional)

// Web Server
WebServer server(80);

// DMX
dmx_port_t dmxPort = DMX_SERIAL_PORT;

// LED State
struct LEDState {
  uint8_t red = 0;
  uint8_t green = 0;
  uint8_t blue = 0;
  uint8_t brightness = 255;
  bool isOn = false;
} ledState;

// Pump State
struct PumpState {
  uint8_t pump1Speed = 0;
  uint8_t pump2Speed = 0;
  uint8_t pump3Speed = 0;
  bool pump1On = false;
  bool pump2On = false;
  bool pump3On = false;
} pumpState;

// Show Playback
struct ShowStep {
  String type;
  uint8_t r, g, b;
  uint8_t pumpId;
  uint8_t speed;
  unsigned long duration;
  unsigned long timestamp;
};

ShowStep showSteps[100];
int showStepCount = 0;
int currentShowStep = 0;
bool showPlaying = false;
unsigned long showStartTime = 0;

// Forward declarations
void updateDMXOutput();
void handleGetStatus();
void handleSetLEDColor();
void handleSetBrightness();
void handlePumpControl();
void handleShowPlay();
void handleShowStop();

// Setup
void setup() {
  Serial.begin(115200);
  Serial.println("===========================================");
  Serial.println("Air Mancur ESP32 - DMX MAX3485 Version");
  Serial.println("===========================================");
  Serial.println();

  // Initialize DMX
  Serial.println("Initializing DMX...");
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  dmx_param_config(dmxPort, &config);
  
  // Set pins: TX, RX (no RTS/DE pin needed - auto direction control)
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, DMX_PIN_NO_CHANGE);
  
  // Install DMX driver
  dmx_driver_install(dmxPort, DMX_DEFAULT_INTR_FLAGS);
  
  Serial.println("DMX initialized successfully!");
  Serial.printf("TX Pin: %d, RX Pin: %d (Auto direction control)\n", DMX_TX_PIN, DMX_RX_PIN);
  Serial.println();

  // Set initial DMX values (all off)
  uint8_t data[DMX_PACKET_SIZE] = {0};
  dmx_write(dmxPort, data, DMX_PACKET_SIZE);
  dmx_send(dmxPort, DMX_PACKET_SIZE);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);

  // Connect to WiFi
  WiFi.mode(WIFI_STA);
  WiFi.begin(ssid, password);
  Serial.print("Connecting to WiFi");
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 30) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  Serial.println();
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("WiFi Connected!");
    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());
    Serial.println();
    Serial.println("===========================================");
    Serial.println("COPY IP ADDRESS INI KE LARAVEL .ENV FILE:");
    Serial.print("ESP32_IP=");
    Serial.println(WiFi.localIP());
    Serial.println("===========================================");
    Serial.println();
  } else {
    Serial.println("WiFi connection failed!");
    Serial.println("Please check SSID and password");
  }

  // Start mDNS
  if (MDNS.begin("airmancur")) {
    Serial.println("mDNS: airmancur.local");
  }

  // Setup API routes
  server.on("/api/status", HTTP_GET, handleGetStatus);
  server.on("/api/led/color", HTTP_POST, handleSetLEDColor);
  server.on("/api/led/brightness", HTTP_POST, handleSetBrightness);
  server.on("/api/pump/control", HTTP_POST, handlePumpControl);
  server.on("/api/show/play", HTTP_POST, handleShowPlay);
  server.on("/api/show/stop", HTTP_POST, handleShowStop);
  
  server.enableCORS(true);
  server.begin();
  
  Serial.println("HTTP server started on port 80");
  Serial.println("Ready to receive commands from Laravel!");
  Serial.println();
}

// Main loop
void loop() {
  server.handleClient();
  
  // Update show playback
  if (showPlaying) {
    updateShowPlayback();
  }
}

// API Handlers

void handleGetStatus() {
  StaticJsonDocument<512> doc;
  
  doc["status"] = "online";
  doc["wifi_connected"] = WiFi.status() == WL_CONNECTED;
  doc["ip_address"] = WiFi.localIP().toString();
  doc["dmx_enabled"] = true;
  
  JsonObject led = doc.createNestedObject("led");
  led["red"] = ledState.red;
  led["green"] = ledState.green;
  led["blue"] = ledState.blue;
  led["brightness"] = ledState.brightness;
  led["is_on"] = ledState.isOn;
  
  JsonObject pumps = doc.createNestedObject("pumps");
  pumps["pump1_speed"] = pumpState.pump1Speed;
  pumps["pump2_speed"] = pumpState.pump2Speed;
  pumps["pump3_speed"] = pumpState.pump3Speed;
  
  doc["show_playing"] = showPlaying;
  doc["free_heap"] = ESP.getFreeHeap();
  
  String response;
  serializeJson(doc, response);
  server.send(200, "application/json", response);
}

void handleSetLEDColor() {
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"No body\"}");
    return;
  }

  StaticJsonDocument<256> doc;
  DeserializationError error = deserializeJson(doc, server.arg("plain"));
  
  if (error) {
    server.send(400, "application/json", "{\"error\":\"Invalid JSON\"}");
    return;
  }

  ledState.red = doc["r"] | 0;
  ledState.green = doc["g"] | 0;
  ledState.blue = doc["b"] | 0;
  ledState.isOn = (ledState.red > 0 || ledState.green > 0 || ledState.blue > 0);
  
  updateDMXOutput();
  
  Serial.printf("LED Color: R=%d G=%d B=%d\n", ledState.red, ledState.green, ledState.blue);
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleSetBrightness() {
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"No body\"}");
    return;
  }

  StaticJsonDocument<256> doc;
  DeserializationError error = deserializeJson(doc, server.arg("plain"));
  
  if (error) {
    server.send(400, "application/json", "{\"error\":\"Invalid JSON\"}");
    return;
  }

  ledState.brightness = doc["value"] | 255;
  updateDMXOutput();
  
  Serial.printf("Brightness: %d\n", ledState.brightness);
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handlePumpControl() {
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"No body\"}");
    return;
  }

  StaticJsonDocument<256> doc;
  DeserializationError error = deserializeJson(doc, server.arg("plain"));
  
  if (error) {
    server.send(400, "application/json", "{\"error\":\"Invalid JSON\"}");
    return;
  }

  int pumpId = doc["pump_id"] | 1;
  int speed = doc["speed"] | 0;
  
  switch(pumpId) {
    case 1:
      pumpState.pump1Speed = speed;
      pumpState.pump1On = speed > 0;
      break;
    case 2:
      pumpState.pump2Speed = speed;
      pumpState.pump2On = speed > 0;
      break;
    case 3:
      pumpState.pump3Speed = speed;
      pumpState.pump3On = speed > 0;
      break;
  }
  
  updateDMXOutput();
  
  Serial.printf("Pump %d: %d%%\n", pumpId, speed);
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleShowPlay() {
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"No body\"}");
    return;
  }

  DynamicJsonDocument doc(8192);
  DeserializationError error = deserializeJson(doc, server.arg("plain"));
  
  if (error) {
    Serial.println("Show JSON parse error");
    server.send(400, "application/json", "{\"error\":\"Invalid JSON\"}");
    return;
  }

  JsonArray steps = doc["steps"];
  showStepCount = 0;
  
  for (JsonObject step : steps) {
    if (showStepCount >= 100) break;
    
    showSteps[showStepCount].type = step["type"].as<String>();
    showSteps[showStepCount].timestamp = step["timestamp"] | 0;
    showSteps[showStepCount].duration = step["duration"] | 1000;
    
    if (showSteps[showStepCount].type == "led") {
      showSteps[showStepCount].r = step["r"] | 0;
      showSteps[showStepCount].g = step["g"] | 0;
      showSteps[showStepCount].b = step["b"] | 0;
    } else if (showSteps[showStepCount].type == "pump") {
      showSteps[showStepCount].pumpId = step["pump_id"] | 1;
      showSteps[showStepCount].speed = step["speed"] | 0;
    }
    
    showStepCount++;
  }
  
  currentShowStep = 0;
  showPlaying = true;
  showStartTime = millis();
  
  Serial.printf("Show started: %d steps\n", showStepCount);
  server.send(200, "application/json", "{\"status\":\"ok\",\"steps\":" + String(showStepCount) + "}");
}

void handleShowStop() {
  showPlaying = false;
  currentShowStep = 0;
  showStepCount = 0;
  
  // Turn off all
  ledState.red = 0;
  ledState.green = 0;
  ledState.blue = 0;
  ledState.isOn = false;
  
  pumpState.pump1Speed = 0;
  pumpState.pump2Speed = 0;
  pumpState.pump3Speed = 0;
  pumpState.pump1On = false;
  pumpState.pump2On = false;
  pumpState.pump3On = false;
  
  updateDMXOutput();
  
  Serial.println("Show stopped");
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

// DMX Output
void updateDMXOutput() {
  // Prepare DMX data buffer
  uint8_t data[DMX_PACKET_SIZE] = {0};
  
  // Apply brightness scaling
  uint8_t r = map(ledState.red, 0, 255, 0, ledState.brightness);
  uint8_t g = map(ledState.green, 0, 255, 0, ledState.brightness);
  uint8_t b = map(ledState.blue, 0, 255, 0, ledState.brightness);
  
  if (!ledState.isOn) {
    r = g = b = 0;
  }
  
  // Set DMX channels (DMX channels start from 1, array index from 0)
  data[DMX_CH_RED - 1] = r;
  data[DMX_CH_GREEN - 1] = g;
  data[DMX_CH_BLUE - 1] = b;
  data[DMX_CH_BRIGHTNESS - 1] = ledState.brightness;
  
  // Set pump channels (map 0-100% to 0-255)
  data[DMX_CH_PUMP1 - 1] = pumpState.pump1On ? map(pumpState.pump1Speed, 0, 100, 0, 255) : 0;
  data[DMX_CH_PUMP2 - 1] = pumpState.pump2On ? map(pumpState.pump2Speed, 0, 100, 0, 255) : 0;
  data[DMX_CH_PUMP3 - 1] = pumpState.pump3On ? map(pumpState.pump3Speed, 0, 100, 0, 255) : 0;
  
  // Write and send DMX data
  dmx_write(dmxPort, data, DMX_PACKET_SIZE);
  dmx_send(dmxPort, DMX_PACKET_SIZE);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}

void updateShowPlayback() {
  if (!showPlaying || showStepCount == 0) return;
  
  unsigned long elapsed = millis() - showStartTime;
  
  // Find current step based on timestamp
  for (int i = currentShowStep; i < showStepCount; i++) {
    if (showSteps[i].timestamp <= elapsed) {
      // Execute this step
      if (showSteps[i].type == "led") {
        ledState.red = showSteps[i].r;
        ledState.green = showSteps[i].g;
        ledState.blue = showSteps[i].b;
        ledState.isOn = true;
        updateDMXOutput();
      } else if (showSteps[i].type == "pump") {
        switch(showSteps[i].pumpId) {
          case 1:
            pumpState.pump1Speed = showSteps[i].speed;
            pumpState.pump1On = showSteps[i].speed > 0;
            break;
          case 2:
            pumpState.pump2Speed = showSteps[i].speed;
            pumpState.pump2On = showSteps[i].speed > 0;
            break;
          case 3:
            pumpState.pump3Speed = showSteps[i].speed;
            pumpState.pump3On = showSteps[i].speed > 0;
            break;
        }
        updateDMXOutput();
      }
      
      currentShowStep = i + 1;
    } else {
      break;
    }
  }
  
  // Check if show finished
  if (currentShowStep >= showStepCount) {
    showStartTime = millis(); // Loop
    currentShowStep = 0;
  }
}
