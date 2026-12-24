/*
 * ========================================
 * RGB LIGHTS - 1 DECODER (30 CHANNELS)
 * ========================================
 * Hardware: 
 *   - 1 Decoder: 30 channels
 *   - 10 RGB Lights (each = 3 channels: R, G, B)
 * 
 * Show: RGB Color Changing (60s)
 * Pattern: Merah → Biru → Hijau → Kuning → Ungu → Cyan → Putih → Orange
 * 
 * WiFi: zakkal/zakkal0306
 * ESP32 IP: 192.168.43.53 (DHCP)
 * Web Control: http://192.168.43.53/
 * 
 * AUTO LOOP: YES (continuous)
 * AUTO START: NO (manual only)
 */

#include <esp_dmx.h>
#include <WiFi.h>
#include <WebServer.h>
#include <ESPmDNS.h>

// ===== SHOW DATA STRUCTURE =====
struct ShowStep {
  unsigned long timestamp;
  byte channels[30];  // 30 channels: 10 RGB lights
};

// ===== WiFi CONFIGURATION =====
#define WIFI_SSID "zakkal"
#define WIFI_PASSWORD "zakkal0306"
const char* AP_SSID = "zakkal";
const char* AP_PASSWORD = "zakkal0306";

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define BUTTON_PIN 4

// ===== DMX CONFIGURATION =====
#define TOTAL_CHANNELS 30  // 1 decoder × 30 channels
dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== WEB SERVER =====
WebServer server(80);

// ===== SHOW STATE =====
bool isPlaying = false;  // MANUAL START ONLY
unsigned long showStartTime = 0;
int currentStepIndex = 0;
const unsigned long showDuration = 60000;  // 60 seconds in milliseconds

// ===== BUTTON =====
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// Include generated choreography data
#include "rgb_color_show_data.h"

// ===== DMX TASK (CORE 0) =====
void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    }
    vTaskDelay(1);
  }
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("\n========================================");
  Serial.println("🎨 RGB COLOR CHANGING SHOW");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Initialize DMX
  Serial.println("Initializing DMX...");
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t cfg = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &cfg, 0)) {
    Serial.println("❌ DMX failed!");
    while(1) { 
      digitalWrite(LED_STATUS, (millis()/200)%2); 
      delay(100); 
    }
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  dmxEnabled = true;
  
  // Create DMX task on Core 0
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  
  Serial.println("DMX initialized!");
  
  // WiFi Setup
  Serial.println("Connecting to WiFi...");
  WiFi.mode(WIFI_STA);
  WiFi.setHostname("esp32-rgb");  // Set hostname
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  
  unsigned long wifiTimeout = millis();
  while (WiFi.status() != WL_CONNECTED && millis() - wifiTimeout < 10000) {
    delay(500);
    Serial.print(".");
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\nWiFi Connected!");
    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());
    Serial.print("MAC Address: ");
    Serial.println(WiFi.macAddress());
    
    // Setup mDNS
    if (MDNS.begin("rgb")) {
      Serial.println("mDNS responder started!");
      Serial.println("Access via: http://rgb.local/");
      MDNS.addService("http", "tcp", 80);
    }
  } else {
    Serial.println("\nWiFi Failed! Starting AP Mode...");
    WiFi.mode(WIFI_AP);
    WiFi.softAP(AP_SSID, AP_PASSWORD);
    Serial.print("AP IP Address: ");
    Serial.println(WiFi.softAPIP());
    Serial.println("Connect to WiFi: zakkal");
    Serial.println("Then open: http://192.168.4.1/");
  }
  
  // Setup Web Server Routes
  server.on("/", handleRoot);
  server.on("/start", handleStart);
  server.on("/stop", handleStop);
  server.on("/status", handleStatus);
  server.onNotFound(handleNotFound);
  
  server.begin();
  Serial.println("Web server started!");
  
  Serial.println("========================================");
  Serial.println("READY! Manual start only.");
  Serial.println("Visit: http://rgb.local/ OR http://192.168.43.53/");
  Serial.println("Pattern: RED → BLUE → GREEN → YELLOW → PURPLE → CYAN → WHITE → ORANGE");
  Serial.println("Duration: 60s | Auto Loop: YES");
  Serial.println("========================================");
  
  // Blink LED to indicate ready
  for(int i = 0; i < 3; i++) {
    digitalWrite(LED_STATUS, HIGH);
    delay(200);
    digitalWrite(LED_STATUS, LOW);
    delay(200);
  }
}

// ===== LOOP =====
void loop() {
  server.handleClient();
  
  // Button check (manual start/stop)
  bool buttonState = digitalRead(BUTTON_PIN);
  if (buttonState != lastButtonState) {
    lastDebounceTime = millis();
  }
  
  if ((millis() - lastDebounceTime) > debounceDelay) {
    if (buttonState == LOW && lastButtonState == HIGH) {
      // Button pressed - toggle play/stop
      if (isPlaying) {
        stopShow();
      } else {
        startShow();
      }
    }
  }
  lastButtonState = buttonState;
  
  // Update show if playing
  if (isPlaying) {
    updateShow();
  }
  
  delay(10);
}

// ===== WEB HANDLERS =====
void handleRoot() {
  String html = "<!DOCTYPE html><html><head>";
  html += "<meta charset='UTF-8'>";
  html += "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
  html += "<title>RGB Color Show Control</title>";
  html += "<style>";
  html += "body { font-family: Arial; text-align: center; margin: 50px; background: #1a1a1a; color: #fff; }";
  html += "h1 { color: #FF69B4; }";
  html += ".button { display: inline-block; padding: 15px 30px; margin: 10px; font-size: 18px; ";
  html += "cursor: pointer; border: none; border-radius: 5px; text-decoration: none; color: white; }";
  html += ".start { background-color: #4CAF50; }";
  html += ".stop { background-color: #f44336; }";
  html += ".status { background-color: #2196F3; margin-top: 30px; padding: 20px; border-radius: 10px; }";
  html += ".color-preview { display: flex; justify-content: center; gap: 10px; margin: 20px 0; }";
  html += ".color-box { width: 40px; height: 40px; border-radius: 5px; }";
  html += "</style></head><body>";
  html += "<h1>🎨 RGB Color Changing Show 🎨</h1>";
  html += "<p>10 RGB Lights - Color Transition</p>";
  html += "<div class='color-preview'>";
  html += "<div class='color-box' style='background: red;'></div>";
  html += "<div class='color-box' style='background: blue;'></div>";
  html += "<div class='color-box' style='background: green;'></div>";
  html += "<div class='color-box' style='background: yellow;'></div>";
  html += "<div class='color-box' style='background: purple;'></div>";
  html += "<div class='color-box' style='background: cyan;'></div>";
  html += "<div class='color-box' style='background: white;'></div>";
  html += "<div class='color-box' style='background: orange;'></div>";
  html += "</div>";
  html += "<p>Duration: 1:00 | Mode: AUTO LOOP | Start: MANUAL</p>";
  html += "<div>";
  html += "<a href='/start' class='button start'>▶️ START</a>";
  html += "<a href='/stop' class='button stop'>⏹️ STOP</a>";
  html += "</div>";
  html += "<div class='status'>";
  html += "<p><strong>Status:</strong> " + String(isPlaying ? "PLAYING ▶️" : "STOPPED ⏹️") + "</p>";
  if (isPlaying) {
    unsigned long elapsed = (millis() - showStartTime) / 1000;
    html += "<p><strong>Elapsed:</strong> " + String(elapsed / 60) + ":" + String(elapsed % 60) + "</p>";
  }
  html += "</div>";
  html += "<p style='margin-top: 30px; color: #888;'>ESP32 @ 192.168.43.53</p>";
  html += "</body></html>";
  
  server.send(200, "text/html", html);
}

void handleStart() {
  startShow();
  server.sendHeader("Location", "/");
  server.send(303);
}

void handleStop() {
  stopShow();
  server.sendHeader("Location", "/");
  server.send(303);
}

void handleStatus() {
  String json = "{";
  json += "\"playing\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\"elapsed\":" + String(isPlaying ? (millis() - showStartTime) / 1000 : 0) + ",";
  json += "\"duration\":60,";
  json += "\"currentStep\":" + String(currentStepIndex) + ",";
  json += "\"totalSteps\":" + String(show1StepCount);
  json += "}";
  server.send(200, "application/json", json);
}

void handleNotFound() {
  server.send(404, "text/plain", "404: Not found");
}

// ===== SHOW CONTROL =====
void startShow() {
  Serial.println("Starting RGB color show...");
  isPlaying = true;
  showStartTime = millis();
  currentStepIndex = 0;
  digitalWrite(LED_STATUS, HIGH);
}

void stopShow() {
  Serial.println("Stopping show...");
  isPlaying = false;
  digitalWrite(LED_STATUS, LOW);
  
  // Turn off all channels
  memset(dmxData, 0, sizeof(dmxData));
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
}

void updateShow() {
  unsigned long currentTime = millis() - showStartTime;
  
  // Check if show duration exceeded - AUTO LOOP!
  if (currentTime >= showDuration) {
    Serial.println("Show completed! Restarting loop...");
    showStartTime = millis();  // Restart
    currentStepIndex = 0;
    currentTime = 0;
  }
  
  // Find the correct keyframe
  while (currentStepIndex < show1StepCount - 1) {
    ShowStep nextStep;
    memcpy_P(&nextStep, &show1Steps[currentStepIndex + 1], sizeof(ShowStep));
    
    if (currentTime >= nextStep.timestamp) {
      currentStepIndex++;
    } else {
      break;
    }
  }
  
  // Load current keyframe
  ShowStep currentStep;
  memcpy_P(&currentStep, &show1Steps[currentStepIndex], sizeof(ShowStep));
  
  // Update DMX channels
  for (int i = 0; i < TOTAL_CHANNELS; i++) {
    dmxData[i + 1] = currentStep.channels[i];
  }
  
  // Send DMX data
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
}
