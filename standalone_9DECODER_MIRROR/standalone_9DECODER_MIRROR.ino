/*
 * ========================================
 * 9 DECODER - MIRROR WAVE (ULTRA STABLE)
 * ========================================
 * Hardware: 
 *   - 9 Decoders: 30 channels each
 *   - TOTAL: 270 channels (9 × 30)
 * 
 * Show: Mirror Wave Pattern (1:44 / 104s)
 * Pattern: Symmetrical wave dari luar ke tengah, tengah ke luar
 * 
 * Layout:
 *   Decoder:  1  2  3  4  5  6  7  8  9
 *   Position: L3 L2 L1 LC C  RC R1 R2 R3
 *   (L=Left, R=Right, C=Center, mirrored!)
 * 
 * WiFi: zakkal/zakkal0306
 * ESP32 IP: 192.168.43.52 (DHCP)
 * Web: http://lights.local/ OR http://192.168.43.52/
 */

#include <esp_dmx.h>
#include <WiFi.h>
#include <WebServer.h>
#include <ESPmDNS.h>

// ===== SHOW DATA STRUCTURE =====
struct ShowStep {
  unsigned long timestamp;
  byte channels[270];  // 270 channels: 9 decoders × 30 channels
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
#define TOTAL_CHANNELS 270  // 9 decoders × 30 channels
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
const unsigned long showDuration = 104000;  // 1:44 in milliseconds

// ===== BUTTON =====
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// Include generated choreography data
#include "mirror_wave_show_data.h"

// ===== DMX TASK (CORE 0) - ULTRA STABLE =====
void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet with error handling
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    }
    vTaskDelay(1);  // Prevent watchdog timeout
  }
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("\n========================================");
  Serial.println("🌊 MIRROR WAVE - 9 DECODER");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Initialize DMX (STABLE API from working firmware)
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
  
  // Create DMX task on Core 0 (STABLE)
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0  // Core 0 for DMX
  );
  
  Serial.println("✅ DMX initialized!");
  
  // WiFi Setup with mDNS
  Serial.println("Connecting to WiFi...");
  WiFi.mode(WIFI_STA);
  WiFi.setHostname("esp32-lights");
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  
  unsigned long wifiTimeout = millis();
  while (WiFi.status() != WL_CONNECTED && millis() - wifiTimeout < 10000) {
    delay(500);
    Serial.print(".");
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n✅ WiFi Connected!");
    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());
    Serial.print("MAC Address: ");
    Serial.println(WiFi.macAddress());
    
    // Setup mDNS for easy access
    if (MDNS.begin("lights")) {
      Serial.println("✅ mDNS responder started!");
      Serial.println("Access via: http://lights.local/");
      MDNS.addService("http", "tcp", 80);
    }
  } else {
    Serial.println("\n⚠️ WiFi Failed! Starting AP Mode...");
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
  Serial.println("✅ Web server started!");
  
  Serial.println("========================================");
  Serial.println("🎯 READY! Manual start only.");
  Serial.println("Visit: http://lights.local/ OR http://192.168.43.52/");
  Serial.println("Pattern: Mirror Wave (Symmetrical)");
  Serial.println("Duration: 1:44 | Auto Loop: YES");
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
  
  // LED status indicator
  if (isPlaying) {
    static unsigned long lastBlink = 0;
    if (millis() - lastBlink > 500) {
      digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
      lastBlink = millis();
    }
  } else {
    digitalWrite(LED_STATUS, HIGH);
  }
  
  delay(10);
}

// ===== WEB HANDLERS =====
void handleRoot() {
  String html = "<!DOCTYPE html><html><head>";
  html += "<meta charset='UTF-8'>";
  html += "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
  html += "<title>Mirror Wave - 9 Decoder Control</title>";
  html += "<style>";
  html += "body { font-family: Arial; text-align: center; margin: 50px; background: #0a0e27; color: #fff; }";
  html += "h1 { color: #00d4ff; text-shadow: 0 0 20px #00d4ff; }";
  html += ".button { display: inline-block; padding: 15px 30px; margin: 10px; font-size: 18px; ";
  html += "cursor: pointer; border: none; border-radius: 5px; text-decoration: none; color: white; ";
  html += "box-shadow: 0 0 20px rgba(0,212,255,0.5); transition: all 0.3s; }";
  html += ".button:hover { transform: translateY(-2px); box-shadow: 0 5px 30px rgba(0,212,255,0.8); }";
  html += ".start { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }";
  html += ".stop { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }";
  html += ".status { background: rgba(0,212,255,0.1); margin-top: 30px; padding: 20px; border-radius: 10px; ";
  html += "border: 1px solid #00d4ff; box-shadow: 0 0 20px rgba(0,212,255,0.3); }";
  html += ".pattern { margin: 30px 0; }";
  html += ".decoder-box { display: inline-block; width: 60px; height: 60px; margin: 5px; ";
  html += "border: 2px solid #00d4ff; border-radius: 8px; line-height: 60px; font-size: 20px; }";
  html += "</style></head><body>";
  html += "<h1>🌊 MIRROR WAVE CHOREOGRAPHY 🌊</h1>";
  html += "<p>9 Decoder Control - Symmetrical Pattern</p>";
  html += "<div class='pattern'>";
  html += "<p>Layout: L3-L2-L1-LC-<span style='color:#00d4ff'>C</span>-RC-R1-R2-R3</p>";
  html += "<div>";
  for(int i = 1; i <= 9; i++) {
    html += "<div class='decoder-box'>" + String(i) + "</div>";
  }
  html += "</div>";
  html += "<p style='font-size:14px; color:#888;'>Wave: Luar → Tengah → Luar (Mirror)</p>";
  html += "</div>";
  html += "<p>Duration: 1:44 | Mode: AUTO LOOP | Start: MANUAL</p>";
  html += "<div>";
  html += "<a href='/start' class='button start'>▶️ START</a>";
  html += "<a href='/stop' class='button stop'>⏹️ STOP</a>";
  html += "</div>";
  html += "<div class='status'>";
  html += "<p><strong>Status:</strong> " + String(isPlaying ? "PLAYING ▶️" : "STOPPED ⏹️") + "</p>";
  if (isPlaying) {
    unsigned long elapsed = (millis() - showStartTime) / 1000;
    html += "<p><strong>Elapsed:</strong> " + String(elapsed / 60) + ":" + (elapsed % 60 < 10 ? "0" : "") + String(elapsed % 60) + "</p>";
    html += "<p><strong>Step:</strong> " + String(currentStepIndex + 1) + "/" + String(show1StepCount) + "</p>";
  }
  html += "</div>";
  html += "<p style='margin-top: 30px; color: #666;'>ESP32 @ lights.local / 192.168.43.52</p>";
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
  json += "\"duration\":104,";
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
  Serial.println("🎬 Starting Mirror Wave show...");
  isPlaying = true;
  showStartTime = millis();
  currentStepIndex = 0;
  digitalWrite(LED_STATUS, HIGH);
}

void stopShow() {
  Serial.println("⏹️ Stopping show...");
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
    Serial.println("🔄 Show completed! Restarting loop...");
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
      
      // Log progress
      if (currentStepIndex % 5 == 0) {
        Serial.printf("📍 Step %d/%d (%.1fs)\n", 
                      currentStepIndex + 1, show1StepCount, currentTime / 1000.0);
      }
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
