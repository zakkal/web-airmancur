/*
 * ========================================
 * MONAS 9 DECODER - INTERLEAVED GROUP PATTERN
 * ========================================
 * Duration: 3:00 (180s)
 * Pattern: Group A (1,4,7) → B (2,5,8) → C (3,6,9)
 * Mode: AUTO LOOP (continuous), MANUAL START (no auto-connect)
 * 
 * WiFi: Station Mode (zakkal/zakkal0306)
 * ESP32 IP: 192.168.43.52 (DHCP)
 * Web Control: http://192.168.43.52/
 * 
 * 9 Decoders (270 channels total):
 * - Decoder 1: Address 1, Channels 1-30
 * - Decoder 2: Address 31, Channels 31-60
 * - Decoder 3: Address 61, Channels 61-90
 * - Decoder 4: Address 91, Channels 91-120
 * - Decoder 5: Address 121, Channels 121-150
 * - Decoder 6: Address 151, Channels 151-180
 * - Decoder 7: Address 181, Channels 181-210
 * - Decoder 8: Address 211, Channels 211-240
 * - Decoder 9: Address 241, Channels 241-270
 * 
 * INTERLEAVED GROUPS:
 * - Group A: Decoder 1, 4, 7 (TERSEBAR!)
 * - Group B: Decoder 2, 5, 8 (TERSEBAR!)
 * - Group C: Decoder 3, 6, 9 (TERSEBAR!)
 * 
 * Pattern: Semua channel di group nyala FULL (255), others OFF
 * Interval: 5 seconds per group
 * Loop: CONTINUOUS (ga berhenti)
 * 
 * Web Endpoints:
 * - GET /start - Start choreography (MANUAL START ONLY)
 * - GET /stop - Stop choreography
 * - GET /status - Get current status (JSON)
 */

#include <esp_dmx.h>
#include <WiFi.h>
#include <WebServer.h>
#include <ESPmDNS.h>

// ===== WiFi CONFIGURATION =====
#define WIFI_SSID "zakkal"
#define WIFI_PASSWORD "zakkal0306"

// Fallback AP (if connection fails)
const char* AP_SSID = "zakkal";
const char* AP_PASSWORD = "zakkal0306";


// ===== PIN CONFIGURATION =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define BUTTON_PIN 4

// ===== DMX CONFIGURATION =====
#define TOTAL_DECODERS 9
#define CHANNELS_PER_DECODER 30
#define TOTAL_CHANNELS 270

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== WEB SERVER =====
WebServer server(80);

// ===== SHOW STATE =====
bool isPlaying = false;  // MANUAL START ONLY (no auto-connect)
unsigned long showStartTime = 0;
int currentStepIndex = 0;
const unsigned long showDuration = 180000;  // 3 minutes in milliseconds

// ===== BUTTON =====
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// ===== SHOW DATA STRUCTURE =====
struct ShowStep {
  unsigned long timestamp;
  byte channels[270];
};

// Include the generated choreography data
#include "light_show_data.h"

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
  Serial.println("MONAS 9 DECODER - INTERLEAVED PATTERN");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Initialize DMX (using CORRECT API from working firmware)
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
  } else {
    Serial.println("\nWiFi Failed! Starting AP Mode...");
    WiFi.mode(WIFI_AP);
    WiFi.softAP(AP_SSID, AP_PASSWORD);
    Serial.print("AP IP Address: ");
    Serial.println(WiFi.softAPIP());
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
  Serial.println("Visit: http://192.168.43.52/");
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
  html += "<title>9 Decoder Interleaved Control</title>";
  html += "<style>";
  html += "body { font-family: Arial; text-align: center; margin: 50px; background: #1a1a1a; color: #fff; }";
  html += "h1 { color: #4CAF50; }";
  html += ".button { display: inline-block; padding: 15px 30px; margin: 10px; font-size: 18px; ";
  html += "cursor: pointer; border: none; border-radius: 5px; text-decoration: none; color: white; }";
  html += ".start { background-color: #4CAF50; }";
  html += ".stop { background-color: #f44336; }";
  html += ".status { background-color: #2196F3; margin-top: 30px; padding: 20px; border-radius: 10px; }";
  html += "</style></head><body>";
  html += "<h1>🎆 9 Decoder Interleaved Pattern 🎆</h1>";
  html += "<p>Pattern: Group A (1,4,7) → B (2,5,8) → C (3,6,9)</p>";
  html += "<p>Duration: 3:00 | Mode: AUTO LOOP | Start: MANUAL</p>";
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
  html += "<p style='margin-top: 30px; color: #888;'>ESP32 @ 192.168.43.52</p>";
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
  json += "\"duration\":180,";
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
  Serial.println("Starting show...");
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
