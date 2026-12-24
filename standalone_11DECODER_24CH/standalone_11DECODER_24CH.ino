/*
 * ========================================
 * MONAS 11 DECODER × 24 CHANNEL - BUILD UP/DOWN
 * ========================================
 * Hardware: 11 Decoders × 24 Channels = 264 Total Channels
 * 
 * Choreography Pattern:
 * 1. Build Up: Ch 1→264 (200ms, stay ON)
 * 2. Hold All ON (8 seconds)
 * 3. Build Down: Ch 264→1 (200ms)
 * 4. Hold All OFF (8 seconds)
 * 5. Random Sparkle (70 channels, slow)
 * 
 * Show 1: TANAH AIRKU (3:11 / 191s)
 * 
 * WiFi: zakkal/zakkal0306
 * ESP32 IP: 192.168.43.51 (DHCP)
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>
#include <WiFi.h>
#include <WebServer.h>

// ===== SHOW DATA STRUCTURE =====
struct ShowStep {
  unsigned long timestamp;
  byte channels[264];  // 264 channels total (11 decoders × 24 channels)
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
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX CONFIGURATION =====
#define TOTAL_CHANNELS 264  // 11 decoders × 24 channels
dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== DFPLAYER =====
HardwareSerial dfSerial(2);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== WEB SERVER =====
WebServer server(80);

// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 1;  // Only Show 1 for now
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// ===== SHOW DURATIONS (seconds) =====
const int show1Duration = 191;  // 3:11 - TANAH AIRKU

// Include generated choreography data (264 channels individual)
#include "show1_data.h"

// ===== DMX TASK =====
void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet 5x for reliability (decoder processing time)
      for (int repeat = 0; repeat < 5; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(500);  // Small delay between packets
      }
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);  // 20ms delay (same as working code)
  }
}

// ===== CHOREOGRAPHY ENGINE =====
void updateChoreography() {
  if (!isPlaying) return;
  
  unsigned long elapsed = millis() - showStartTime;
  
  // Process ALL steps up to current time (CATCH UP if needed)
  // This prevents flickering when memcpy_P takes time
  while (currentStepIndex < show1StepCount) {
    ShowStep step;
    memcpy_P(&step, &show1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // Apply 264 channels directly to DMX
      // Ch 1-24 → Decoder 1 (DMX 1-24)
      // Ch 25-48 → Decoder 2 (DMX 25-48)
      // ... Ch 241-264 → Decoder 11 (DMX 241-264)
      
      for (int ch = 0; ch < 264; ch++) {
        dmxData[ch + 1] = step.channels[ch];  // DMX starts at index 1
      }
      
      // Extra delay for decoder processing (same as 30CH working code)
      delay(50);
      
      currentStepIndex++;
      
      // Log progress every 50 steps
      if (currentStepIndex % 50 == 0) {
        Serial.printf("📍 Step %d/%d (%.1fs)\n", 
                      currentStepIndex, show1StepCount, elapsed / 1000.0);
      }
    } else {
      break;  // No more steps ready yet
    }
  }
  
  // Check if show duration complete
  if (elapsed / 1000 >= show1Duration) {
    Serial.printf("\n🎉 Show 1 complete! (%.1fs)\n", elapsed / 1000.0);
    stopShow();
  }
}

// ===== SHOW CONTROL =====
void startShow(int showNum) {
  if (isPlaying) {
    Serial.println("⚠️ Already playing!");
    return;
  }
  
  if (showNum != 1) {
    Serial.println("❌ Only Show 1 available!");
    return;
  }
  
  Serial.println("========================================");
  Serial.println("🎬 SHOW 1 START - BUILD UP/DOWN PATTERN");
  Serial.println("========================================");
  Serial.println("Pattern:");
  Serial.println("  1. Build Up: Decoder 1 (Ch 1-24) → Decoder 2 (Ch 25-48) → ... → Decoder 11 (Ch 241-264)");
  Serial.println("  2. Hold All ON (8 seconds)");
  Serial.println("  3. Build Down: Ch 264 → Ch 1 (reverse order)");
  Serial.println("  4. Hold All OFF (8 seconds)");
  Serial.println("  5. Random Sparkle (70ch, 1.5s interval)");
  Serial.printf("Duration: %d seconds\n", show1Duration);
  Serial.printf("Total Steps: %d\n", show1StepCount);
  
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  currentStepIndex = 0;
  
  // Clear all DMX
  for (int i=1; i<=512; i++) dmxData[i] = 0;
  
  // Enable DMX output
  dmxEnabled = true;
  Serial.println("✅ DMX enabled");
  
  // DFPlayer (optional)
  if (dfPlayerReady) {
    dfPlayer.stop();
    delay(100);
    dfPlayer.play(1);
    Serial.println("🎵 Playing track 1");
  }
  
  Serial.println("========================================\n");
}

void stopShow() {
  if (!isPlaying) {
    Serial.println("⚠️ Already stopped");
    return;
  }
  
  Serial.println("========================================");
  Serial.println("⏹️ STOP - FULL OFF");
  Serial.println("========================================");
  
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  
  // Stop audio PROPERLY (not just pause)
  if (dfPlayerReady) {
    dfPlayer.stop();
    delay(100);
    Serial.println("🔇 Audio STOPPED");
  }
  
  // Turn OFF ALL DMX channels (complete blackout)
  for (int i=1; i<=512; i++) {
    dmxData[i] = 0;
  }
  
  // Send the OFF command one more time to ensure it reaches decoders
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  // Disable DMX output
  dmxEnabled = false;
  Serial.println("💡 All 264 channels OFF");
  Serial.println("📡 DMX output DISABLED");
  
  Serial.println("✅ Full stop complete - system clean\n");
}

// ===== WEB HANDLERS =====
void handleRoot() {
  String h = R"(<!DOCTYPE html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Running Light - 3 Shows</title><style>body{font-family:Arial;text-align:center;background:#1a1a2e;color:#fff;padding:20px}.btn{display:inline-block;padding:20px 40px;margin:10px;font-size:18px;border:none;border-radius:8px;cursor:pointer;transition:transform 0.1s}.btn:hover{transform:scale(1.05)}.btn:active{transform:scale(0.95)}.show1{background:#27ae60}.show2{background:#3498db}.show3{background:#9b59b6}.off{background:#e74c3c;font-size:20px;padding:25px 50px;font-weight:bold}h1{color:#0f3460}.info{background:#2c3e50;padding:15px;border-radius:8px;margin:20px auto;max-width:600px}.info div{margin:8px 0;font-size:14px}.warning{background:#c0392b;padding:10px;border-radius:5px;margin:10px auto;max-width:400px;font-size:13px}</style></head><body><h1>💧 RUNNING LIGHT - 3 SHOWS</h1><div class='info'><div><strong>Pattern:</strong> Running light (1 channel at a time)</div><div><strong>Hardware:</strong> 11 decoders × 24ch = 264 channels</div><div><strong>Timing:</strong> Auto-adjusted per show duration</div></div><button class='btn show1' onclick="location.href='/start1'">▶️ SHOW 1<br>TANAH AIRKU (3:11)</button><br><button class='btn show2' onclick="location.href='/start2'">▶️ SHOW 2<br>BUNGONG JEUMPA (3:09)</button><br><button class='btn show3' onclick="location.href='/start3'">▶️ SHOW 3<br>RASA SAYANGE (2:45)</button><br><br><div class='warning'>Emergency Stop - Matikan semua!</div><button class='btn off' onclick="if(confirm('Matikan semua show dan audio?')){location.href='/stop'}">⏹️ OFF</button></body></html>)";
  server.send(200, "text/html", h);
}

void handleStart() { 
  Serial.println("\n📡 Web request: /start received");
  startShow(1);  // Default to show 1
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 1 Started"); 
  Serial.println("📡 Response sent\n");
}

void handleStart1() { 
  Serial.println("\n📡 Web request: /start1 received");
  startShow(1);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 1: TANAH AIRKU"); 
  Serial.println("📡 Response sent\n");
}

void handleStart2() { 
  Serial.println("\n📡 Web request: /start2 received");
  startShow(2);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 2: BUNGONG JEUMPA"); 
  Serial.println("📡 Response sent\n");
}

void handleStart3() { 
  Serial.println("\n📡 Web request: /start3 received");
  startShow(3);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 3: RASA SAYANGE"); 
  Serial.println("📡 Response sent\n");
}

void handleStop() { 
  Serial.println("\n📡 Web request: /stop received");
  stopShow(); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Full Stop - All OFF"); 
  Serial.println("📡 Response sent\n");
}

void handleStatus() {
  String json = "{";
  json += "\"playing\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\"show\":" + String(currentShow) + ",";
  json += "\"step\":" + String(currentStepIndex) + ",";
  json += "\"totalSteps\":" + String(show1StepCount);
  json += "}";
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Content-Type", "application/json");
  server.send(200, "application/json", json);
}

// ===== DMX SETUP FUNCTION =====
void setupDMX() {
  Serial.println("📡 DMX init...");
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t cfg = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &cfg, 0)) {
    Serial.println("❌ DMX failed!");
    while(1) { digitalWrite(LED_STATUS, (millis()/200)%2); delay(100); }
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✅ DMX on DMX_NUM_1!");
  
  // Start with DMX DISABLED
  dmxEnabled = false;
  Serial.println("⏸️  DMX output: DISABLED (waiting for start)");
  
  // Create DMX task on Core 0 (SAME AS WORKING CODE)
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0  // Core 0
  );
  Serial.println("✅ DMX task Core 0");
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("========================================");
  Serial.println("💧 RUNNING LIGHT CHOREOGRAPHY");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Setup DMX (using working function structure)
  setupDMX();
  delay(2000);  // Wait for DMX stable
  
  // DFPlayer (optional)
  Serial.println("🎵 DFPlayer...");
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  if (dfPlayer.begin(dfSerial)) {
    dfPlayerReady = true;
    delay(100);
    dfPlayer.volume(currentVolume);
    delay(50);
    dfPlayer.setTimeOut(500);
    delay(50);
    dfPlayer.disableLoop();
    delay(50);
    dfPlayer.EQ(DFPLAYER_EQ_NORMAL);
    Serial.println("✅ DFPlayer OK");
  } else {
    Serial.println("⚠️ DFPlayer optional");
  }
  
  // WiFi
  Serial.println("📶 WiFi...");
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  int att=0;
  while (WiFi.status() != WL_CONNECTED && att<20) {
    delay(500); Serial.print("."); att++;
  }
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n✅ WiFi OK!");
    Serial.println("📍 IP: " + WiFi.localIP().toString());
  } else {
    Serial.println("\n⚠️ AP mode");
    WiFi.mode(WIFI_AP);
    WiFi.softAP(AP_SSID, AP_PASSWORD);
    Serial.println("📍 AP: " + WiFi.softAPIP().toString());
  }
  
  // Web
  server.on("/", handleRoot);
  server.on("/start", handleStart);
  server.on("/start1", handleStart1);
  server.on("/start2", handleStart2);
  server.on("/start3", handleStart3);
  server.on("/stop", handleStop);
  server.on("/status", handleStatus);
  server.begin();
  Serial.println("✅ Web ready!");
  
  Serial.println("========================================");
  Serial.println("🚀 READY!");
  Serial.println("💧 Pattern: Build Up/Down + Random");
  Serial.println("🎵 Show 1: TANAH AIRKU (3:11 / 191s)");
  Serial.printf("📊 Choreography Steps: %d\n", show1StepCount);
  Serial.println("🎯 11 Decoders × 24ch = 264 channels");
  Serial.println("   Pattern: Decoder 1 complete Ch 1-24, then Decoder 2 Ch 25-48, etc.");
  Serial.println("   Press button or visit web UI to start");
  Serial.println("========================================\n");
  
  digitalWrite(LED_STATUS, HIGH);
}

// ===== LOOP =====
bool lastBtn = HIGH;
unsigned long lastDebounce = 0;

void loop() {
  server.handleClient();
  
  // Button
  bool btn = digitalRead(BUTTON_PIN);
  if (btn != lastBtn) lastDebounce = millis();
  if ((millis() - lastDebounce) > 50) {
    if (btn == LOW && lastBtn == HIGH) {
      if (!isPlaying) startShow(1);
      else stopShow();
    }
  }
  lastBtn = btn;
  
  // Update choreography (read from ShowStep array)
  if (isPlaying) {
    updateChoreography();
  }
  
  // LED status
  if (isPlaying) {
    static unsigned long lb=0;
    if (millis()-lb > 500) {
      digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
      lb = millis();
    }
  } else {
    digitalWrite(LED_STATUS, HIGH);
  }
  
  delay(10);
}
