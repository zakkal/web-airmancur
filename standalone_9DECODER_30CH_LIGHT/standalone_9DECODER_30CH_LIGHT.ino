/*
 * ========================================
 * LIGHT CONTROLLER - 9 DECODER × 30 CHANNEL
 * ========================================
 * Hardware: 9 Decoders × 30 Channels = 270 Total Channels
 * 
 * Show 1: TANAH AIRKU (3:02 / 182s)
 * Synced with: PUMP choreography (11 × 16CH)
 * 
 * GROUP SYSTEM:
 * - Group A (Decoder 1,4,7): DMX 1-30, 91-120, 181-210
 * - Group B (Decoder 2,5,8): DMX 31-60, 121-150, 211-240
 * - Group C (Decoder 3,6,9): DMX 61-90, 151-180, 241-270
 * 
 * AUTO START: 5 seconds after power ON!
 * 
 * RELAY SAFETY: 2-10 second intervals (NO rapid switching!)
 * 
 * WiFi: zakkal/zakkal0306
 * ESP32 IP: 192.168.43.52 (DHCP)
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>
#include <WiFi.h>
#include <WebServer.h>

// ===== SHOW DATA STRUCTURE =====
struct ShowStep {
  unsigned long timestamp;
  byte channels[270];  // 270 channels total (9 decoders × 30 channels)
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
#define TOTAL_CHANNELS 270  // 9 decoders × 30 channels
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
int currentShow = 1;
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// ===== AUTO START =====
bool autoStartEnabled = true;
unsigned long bootTime = 0;
bool autoStartTriggered = false;
#define AUTO_START_DELAY 5000  // 5 seconds

// ===== SHOW DURATION =====
const int show1Duration = 182;  // 3:02 - TANAH AIRKU

// Include generated choreography data (270 channels)
#include "show1_data.h"

// ===== DMX TASK =====
void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet 3x for reliability
      for (int repeat = 0; repeat < 3; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(300);
      }
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

// ===== CHOREOGRAPHY ENGINE =====
void updateChoreography() {
  if (!isPlaying) return;
  
  unsigned long elapsed = millis() - showStartTime;
  
  // Process ALL steps up to current time (CATCH UP if needed)
  while (currentStepIndex < show1StepCount) {
    ShowStep step;
    memcpy_P(&step, &show1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // Apply 270 channels directly to DMX
      // Ch 1-30    → Decoder 1  (DMX 1-30)
      // Ch 31-60   → Decoder 2  (DMX 31-60)
      // Ch 61-90   → Decoder 3  (DMX 61-90)
      // Ch 91-120  → Decoder 4  (DMX 91-120)
      // Ch 121-150 → Decoder 5  (DMX 121-150)
      // Ch 151-180 → Decoder 6  (DMX 151-180)
      // Ch 181-210 → Decoder 7  (DMX 181-210)
      // Ch 211-240 → Decoder 8  (DMX 211-240)
      // Ch 241-270 → Decoder 9  (DMX 241-270)
      
      for (int ch = 0; ch < 270; ch++) {
        dmxData[ch + 1] = step.channels[ch];
      }
      
      // Extra delay for decoder processing
      delay(50);
      
      currentStepIndex++;
      
      // Log progress every 10 steps
      if (currentStepIndex % 10 == 0) {
        Serial.printf("📍 Step %d/%d (%.1fs)\n", 
                      currentStepIndex, show1StepCount, elapsed / 1000.0);
      }
    } else {
      break;
    }
  }
  
  // Check if show complete
  if (elapsed / 1000 >= show1Duration) {
    Serial.printf("\n🎉 Show complete! (%.1fs)\n", elapsed / 1000.0);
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
  Serial.println("💡 LIGHT SHOW START - TANAH AIRKU");
  Serial.println("========================================");
  Serial.printf("Duration: %d seconds (3:02)\n", show1Duration);
  Serial.printf("Total Steps: %d\n", show1StepCount);
  Serial.println("Synced with: PUMP choreography");
  Serial.println("Groups: A(1,4,7) B(2,5,8) C(3,6,9)");
  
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
  
  // Stop audio
  if (dfPlayerReady) {
    dfPlayer.stop();
    delay(100);
    Serial.println("🔇 Audio STOPPED");
  }
  
  // Turn OFF ALL DMX channels
  for (int i=1; i<=512; i++) {
    dmxData[i] = 0;
  }
  
  // Send OFF command
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  // Disable DMX output
  dmxEnabled = false;
  Serial.println("💡 All 270 channels OFF");
  Serial.println("📡 DMX output DISABLED");
  
  Serial.println("✅ Full stop complete\n");
}

// ===== WEB HANDLERS =====
void handleRoot() {
  String h = R"(<!DOCTYPE html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Light Show</title><style>body{font-family:Arial;text-align:center;background:#1a1a2e;color:#fff;padding:20px}.btn{display:inline-block;padding:20px 40px;margin:10px;font-size:18px;border:none;border-radius:8px;cursor:pointer;transition:transform 0.1s}.btn:hover{transform:scale(1.05)}.btn:active{transform:scale(0.95)}.show1{background:#f39c12}.off{background:#e74c3c;font-size:20px;padding:25px 50px;font-weight:bold}h1{color:#0f3460}.info{background:#2c3e50;padding:15px;border-radius:8px;margin:20px auto;max-width:600px}.info div{margin:8px 0;font-size:14px}</style></head><body><h1>💡 LIGHT SHOW CONTROLLER</h1><div class='info'><div><strong>Hardware:</strong> 9 decoders × 30ch = 270 channels</div><div><strong>Duration:</strong> 3:02 (182 seconds)</div><div><strong>Synced:</strong> PUMP choreography (11×16CH)</div><div><strong>Groups:</strong> A(1,4,7) B(2,5,8) C(3,6,9)</div></div><button class='btn show1' onclick="location.href='/start'">▶️ START SHOW</button><br><br><button class='btn off' onclick="if(confirm('Stop show?')){location.href='/stop'}">⏹️ STOP</button></body></html>)";
  server.send(200, "text/html", h);
}

void handleStart() { 
  Serial.println("\n📡 Web request: /start");
  startShow(1);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show Started!"); 
}

void handleStop() { 
  Serial.println("\n📡 Web request: /stop");
  stopShow(); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show Stopped"); 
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

// ===== DMX SETUP =====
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
  
  dmxEnabled = false;
  Serial.println("⏸️  DMX output: DISABLED");
  
  // Create DMX task on Core 0
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  Serial.println("✅ DMX task Core 0");
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("========================================");
  Serial.println("💡 LIGHT CHOREOGRAPHY - TANAH AIRKU");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  bootTime = millis();  // Record boot time
  
  setupDMX();
  delay(2000);
  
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
  
  // Web server
  server.on("/", handleRoot);
  server.on("/start", handleStart);
  server.on("/stop", handleStop);
  server.on("/status", handleStatus);
  server.begin();
  Serial.println("✅ Web ready!");
  
  Serial.println("========================================");
  Serial.println("🚀 READY!");
  Serial.println("💡 Show: TANAH AIRKU (3:02)");
  Serial.printf("📊 Steps: %d\n", show1StepCount);
  Serial.println("🎯 9 Decoders × 30ch = 270 channels");
  Serial.println("🔗 Synced with PUMP choreography");
  
  if (autoStartEnabled) {
    Serial.println("\n⏱️  AUTO START: Enabled (5 seconds)");
    Serial.println("    Show will start automatically!");
  }
  
  Serial.println("========================================\n");
  
  digitalWrite(LED_STATUS, HIGH);
}

// ===== LOOP =====
bool lastBtn = HIGH;
unsigned long lastDebounce = 0;

void loop() {
  server.handleClient();
  
  // AUTO START check (5 seconds after boot)
  if (autoStartEnabled && !autoStartTriggered && !isPlaying) {
    if (millis() - bootTime >= AUTO_START_DELAY) {
      Serial.println("\n⏰ AUTO START TRIGGERED!");
      startShow(1);
      autoStartTriggered = true;
    }
  }
  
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
  
  // Update choreography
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
