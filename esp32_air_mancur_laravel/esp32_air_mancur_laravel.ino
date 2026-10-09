/*
 * Air Mancur ESP32 Controller - Laravel Integration
 * Compatible with ProjectWater Laravel Application
 * 
 * API Endpoints untuk Laravel:
 * - POST /api/led/color - Set LED RGB color
 * - POST /api/led/brightness - Set brightness
 * - POST /api/pump/control - Control pump speed
 * - GET  /api/status - Get ESP32 status
 * - POST /api/show/play - Play show with keyframes
 * - POST /api/show/stop - Stop current show
 */

#include <WiFi.h>
#include <WebServer.h>
#include <ESPmDNS.h>
#include <ArduinoJson.h>

// WiFi Configuration - GANTI DENGAN WIFI ANDA!
const char* ssid = "IMTEK";
const char* password = "IMTEK2025";

// Web Server
WebServer server(80);

// LED State (DMX atau pin langsung)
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

// Pin Configuration - SESUAIKAN DENGAN HARDWARE ANDA
// Untuk DMX: gunakan library ESPMDX
// Untuk direct control: gunakan pins dibawah
#define LED_RED_PIN 25
#define LED_GREEN_PIN 26
#define LED_BLUE_PIN 27
#define PUMP1_PIN 32
#define PUMP2_PIN 33
#define PUMP3_PIN 14

// Setup
void setup() {
  Serial.begin(115200);
  Serial.println("Air Mancur ESP32 - Laravel Integration");
  Serial.println("Starting...");

  // Initialize pins
  pinMode(LED_RED_PIN, OUTPUT);
  pinMode(LED_GREEN_PIN, OUTPUT);
  pinMode(LED_BLUE_PIN, OUTPUT);
  pinMode(PUMP1_PIN, OUTPUT);
  pinMode(PUMP2_PIN, OUTPUT);
  pinMode(PUMP3_PIN, OUTPUT);

  // Set initial state (all off)
  updateLEDOutput();
  updatePumpOutput();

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
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println();
    Serial.println("WiFi Connected!");
    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());
    Serial.println();
    Serial.println("===========================================");
    Serial.println("COPY IP ADDRESS INI KE LARAVEL .ENV FILE:");
    Serial.print("ESP32_IP=");
    Serial.println(WiFi.localIP());
    Serial.println("===========================================");
  } else {
    Serial.println();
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
  
  // CORS headers
  server.enableCORS(true);
  
  server.begin();
  Serial.println("HTTP server started on port 80");
  Serial.println("Ready to receive commands from Laravel!");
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
  
  updateLEDOutput();
  
  Serial.printf("LED Color set: R=%d G=%d B=%d\n", ledState.red, ledState.green, ledState.blue);
  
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
  updateLEDOutput();
  
  Serial.printf("Brightness set: %d\n", ledState.brightness);
  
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
  
  updatePumpOutput();
  
  Serial.printf("Pump %d set to speed: %d\n", pumpId, speed);
  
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
  
  Serial.printf("Show started with %d steps\n", showStepCount);
  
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
  updateLEDOutput();
  
  pumpState.pump1Speed = 0;
  pumpState.pump2Speed = 0;
  pumpState.pump3Speed = 0;
  pumpState.pump1On = false;
  pumpState.pump2On = false;
  pumpState.pump3On = false;
  updatePumpOutput();
  
  Serial.println("Show stopped");
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

// Output control functions

void updateLEDOutput() {
  // Apply brightness scaling
  int r = map(ledState.red, 0, 255, 0, ledState.brightness);
  int g = map(ledState.green, 0, 255, 0, ledState.brightness);
  int b = map(ledState.blue, 0, 255, 0, ledState.brightness);
  
  if (!ledState.isOn) {
    r = g = b = 0;
  }
  
  // PWM output (0-255)
  analogWrite(LED_RED_PIN, r);
  analogWrite(LED_GREEN_PIN, g);
  analogWrite(LED_BLUE_PIN, b);
  
  // ATAU jika pakai DMX, uncomment dan sesuaikan:
  // dmx.write(DMX_CH_RED, r);
  // dmx.write(DMX_CH_GREEN, g);
  // dmx.write(DMX_CH_BLUE, b);
  // dmx.update();
}

void updatePumpOutput() {
  // PWM output untuk kontrol kecepatan motor
  analogWrite(PUMP1_PIN, pumpState.pump1On ? map(pumpState.pump1Speed, 0, 100, 0, 255) : 0);
  analogWrite(PUMP2_PIN, pumpState.pump2On ? map(pumpState.pump2Speed, 0, 100, 0, 255) : 0);
  analogWrite(PUMP3_PIN, pumpState.pump3On ? map(pumpState.pump3Speed, 0, 100, 0, 255) : 0);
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
        updateLEDOutput();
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
        updatePumpOutput();
      }
      
      currentShowStep = i + 1;
    } else {
      break;
    }
  }
  
  // Check if show finished
  if (currentShowStep >= showStepCount) {
    // Loop show or stop
    showStartTime = millis(); // Loop
    currentShowStep = 0;
    // OR: showPlaying = false; // Stop after one play
  }
}
