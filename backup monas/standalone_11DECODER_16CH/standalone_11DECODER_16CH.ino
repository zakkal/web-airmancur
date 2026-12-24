/*
 * ========================================
 * POMPA 11 DECODER - CUSTOM CHOREOGRAPHY
 * ========================================
 * Hardware: 
 *   - ALL 11 Decoders: 16 channels each
 *   - TOTAL: 176 channels (11 × 16)
 * 
 * Show 1: Custom Pattern (3:03 / 183s)`
 * Pattern: Decoder 10-11 highlight + random mix
 * 
 * RELAY SAFETY: 2-10 second intervals (NO rapid switching!)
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
  byte channels[176];  // 176 channels: 11 decoders × 16 channels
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
#define TOTAL_CHANNELS 176  // ALL 11 decoders × 16 channels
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

// ===== SHOW DURATION =====
const int show1Duration = 184;  // 3:04 - NEW CHOREOGRAPHY (finale 02:56-03:00, curtain 03:00-03:04)
const int show2Duration = 182;  // 3:02 - Custom Show 2 (Rapid nembak)
const int show3Duration = 15;   // 0:15 - Custom Show 3 (Visual Editor)

// Include generated choreography data
#include "show1_data.h"
#include "show2_data.h"
#include "show3_data.h"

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

// ===== WEB HANDLERS =====
void handleRoot() {
  String html = R"(<!DOCTYPE html>
<html><head>
<meta charset='utf-8'>
<meta name='viewport' content='width=device-width,initial-scale=1'>
<title>POMPA Controller - 176CH</title>
<style>
body{font-family:Arial;text-align:center;background:#1a1a2e;color:#fff;padding:20px}
.btn{display:inline-block;padding:20px 40px;margin:10px;font-size:18px;border:none;border-radius:8px;cursor:pointer;transition:transform 0.1s}
.btn:hover{transform:scale(1.05)}
.btn:active{transform:scale(0.95)}
.start{background:#27ae60}
.stop{background:#e74c3c;font-size:20px;padding:25px 50px;font-weight:bold}
h1{color:#0f3460}
.info{background:#2c3e50;padding:15px;border-radius:8px;margin:20px auto;max-width:600px}
.info div{margin:8px 0;font-size:14px}
</style>
</head><body>
<h1>💧 POMPA CONTROLLER</h1>
<div class='info'>
<div><strong>Hardware:</strong> 176 channels</div>
<div>• ALL 11 Decoders: 16 channels each</div>
<div><strong>Show 1:</strong> Custom Decoder 10-11 Highlight (3:03)</div>
</div>
<button class='btn start' onclick="location.href='/start1'">▶️ START SHOW 1</button>
<br><br>
<button class='btn stop' onclick="if(confirm('Matikan pompa?')){location.href='/stop'}">⏹️ STOP</button>
</body></html>)";
  server.send(200, "text/html", html);
}

// MONAS Control compatible endpoints
void handleStart1() {
  Serial.println("\n📡 Web: /start1 (MONAS Control)");
  startShow(1);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 1 Started");
}

void handleStart2() {
  Serial.println("\n📡 Web: /start2 (MONAS Control)");
  startShow(2);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 2 Started");
}

void handleStart3() {
  Serial.println("\n📡 Web: /start3 (MONAS Control)");
  startShow(3);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 3 Started");
}

void handleStart() {
  Serial.println("\n📡 Web: /start (legacy)");
  startShow(1);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show Started");
}

void handleStop() {
  Serial.println("\n📡 Web: /stop");
  stopShow();
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show Stopped");
}

void handleStatus() {
  unsigned long elapsed = isPlaying ? (millis() - showStartTime) / 1000 : 0;
  int minutes = elapsed / 60;
  int seconds = elapsed % 60;
  String timeStr = String(minutes) + ":" + (seconds < 10 ? "0" : "") + String(seconds);
  
  int duration = (currentShow == 2) ? show2Duration : show1Duration;
  int totalSteps = (currentShow == 2) ? show2StepCount : show1StepCount;
  int progressPct = isPlaying ? (elapsed * 100 / duration) : 0;
  if (progressPct > 100) progressPct = 100;
  
  String json = "{";
  json += "\"playing\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\"show\":" + String(isPlaying ? currentShow : 0) + ",";
  json += "\"step\":" + String(currentStepIndex) + ",";
  json += "\"totalSteps\":" + String(totalSteps) + ",";
  json += "\"time\":\"" + timeStr + "\",";
  json += "\"progress\":" + String(progressPct);
  json += "}";
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Content-Type", "application/json");
  server.send(200, "application/json", json);
}

void handleVolUp() {
  Serial.println("\n📡 Web: /vol+");
  if (dfPlayerReady && currentVolume < 30) {
    currentVolume++;
    dfPlayer.volume(currentVolume);
    Serial.printf("🔊 Volume: %d\n", currentVolume);
  }
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", String(currentVolume));
}

void handleVolDown() {
  Serial.println("\n📡 Web: /vol-");
  if (dfPlayerReady && currentVolume > 0) {
    currentVolume--;
    dfPlayer.volume(currentVolume);
    Serial.printf("🔉 Volume: %d\n", currentVolume);
  }
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", String(currentVolume));
}

// Real-time DMX control from web editor
void handleDMX() {
  if (server.hasArg("addr") && server.hasArg("val")) {
    int addr = server.arg("addr").toInt();
    int val = server.arg("val").toInt();
    
    // Validate address (1-176 for 16CH system, 11 decoders)
    if (addr >= 1 && addr <= 176 && val >= 0 && val <= 255) {
      // Stop show if playing (manual control mode)
      if (isPlaying) {
        isPlaying = false;
        Serial.println("\n⏸️  Show paused (manual control)");
      }
      
      // Enable DMX output (CRITICAL!)
      if (!dmxEnabled) {
        dmxEnabled = true;
        Serial.println("✅ DMX output ENABLED (manual control)");
      }
      
      // Set DMX value
      dmxData[addr] = (byte)val;
      
      Serial.printf("🎛️  DMX %d = %d\n", addr, val);
      
      server.sendHeader("Access-Control-Allow-Origin", "*");
      server.send(200, "text/plain", "OK");
    } else {
      server.sendHeader("Access-Control-Allow-Origin", "*");
      server.send(400, "text/plain", "Invalid addr or val");
    }
  } else {
    server.sendHeader("Access-Control-Allow-Origin", "*");
    server.send(400, "text/plain", "Missing addr or val");
  }
}

// CLEAR ALL DMX CHANNELS (Reset to 0)
void handleClearAll() {
  // Stop any playing show
  if (isPlaying) {
    isPlaying = false;
    Serial.println("\n⏸️  Show stopped");
  }
  
  // Clear all DMX channels
  for (int i = 0; i < 513; i++) {
    dmxData[i] = 0;
  }
  
  // Enable DMX to send the clear command
  if (!dmxEnabled) {
    dmxEnabled = true;
  }
  
  Serial.println("🧹 ALL DMX channels cleared (0)");
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "All channels cleared");
}

// ===== CHOREOGRAPHY ENGINE =====
void updateChoreography() {
  if (!isPlaying) return;
  
  unsigned long elapsed = millis() - showStartTime;
  
  // Get current show data
  int stepCount = (currentShow == 1) ? show1StepCount : (currentShow == 2) ? show2StepCount : show3StepCount;
  int duration = (currentShow == 1) ? show1Duration : (currentShow == 2) ? show2Duration : show3Duration;
  
  // Process ALL steps up to current time
  while (currentStepIndex < stepCount) {
    ShowStep step;
    
    // Load step from correct show
    if (currentShow == 1) {
      memcpy_P(&step, &show1Steps[currentStepIndex], sizeof(ShowStep));
    } else if (currentShow == 2) {
      memcpy_P(&step, &show2Steps[currentStepIndex], sizeof(ShowStep));
    } else {
      memcpy_P(&step, &show3Steps[currentStepIndex], sizeof(ShowStep));
    }
    
    if (step.timestamp <= elapsed) {
      // Apply 176 channels to DMX (11 decoders × 16 channels)
      for (int ch = 0; ch < 176; ch++) {
        dmxData[ch + 1] = step.channels[ch];
      }
      
      delay(50);
      currentStepIndex++;
      
      // Log progress every 10 steps
      if (currentStepIndex % 10 == 0) {
        Serial.printf("📍 Step %d/%d (%.1fs)\n", 
                      currentStepIndex, stepCount, elapsed / 1000.0);
      }
    } else {
      break;
    }
  }
  
  // Check if show complete
  if (elapsed / 1000 >= duration) {
    Serial.printf("\n🎉 Show %d complete! (%.1fs)\n", currentShow, elapsed / 1000.0);
    stopShow();
  }
}

// ===== SHOW CONTROL =====
void startShow(int showNum) {
  if (isPlaying) {
    Serial.println("⚠️ Already playing!");
    return;
  }
  
  if (showNum < 1 || showNum > 3) {
    Serial.println("❌ Only Show 1, 2, and 3 available!");
    return;
  }
  
  Serial.println("========================================");
  Serial.printf("🎬 SHOW %d START\n", showNum);
  Serial.println("========================================");
  
  if (showNum == 1) {
    Serial.printf("Duration: %d seconds (3:04)\n", show1Duration);
    Serial.printf("Total Steps: %d\n", show1StepCount);
    Serial.println("Pattern: TANAH AIRKU - Finale 02:56-03:00, Curtain 03:00-03:04 (TANPA DELAY)");
  } else if (showNum == 2) {
    Serial.printf("Duration: %d seconds (3:02)\n", show2Duration);
    Serial.printf("Total Steps: %d\n", show2StepCount);
    Serial.println("Pattern: Rapid nembak effect");
  } else if (showNum == 3) {
    Serial.printf("Duration: %d seconds (0:15)\n", show3Duration);
    Serial.printf("Total Steps: %d\n", show3StepCount);
    Serial.println("Pattern: Custom Visual Editor");
  }
  
  isPlaying = true;
  currentShow = showNum;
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
    dfPlayer.play(showNum);
    Serial.printf("🎵 Playing track %d\n", showNum);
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
  Serial.println("💡 All 176 channels OFF");
  Serial.println("📡 DMX output DISABLED");
  
  Serial.println("✅ Full stop complete\n");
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
  Serial.println("💧 TANAH AIRKU CHOREOGRAPHY");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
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
  server.on("/start", handleStart);      // Legacy endpoint
  server.on("/start1", handleStart1);    // MONAS Control - Show 1
  server.on("/start2", handleStart2);    // MONAS Control - Show 2
  server.on("/start3", handleStart3);    // MONAS Control - Show 3 (Visual Editor)
  server.on("/stop", handleStop);
  server.on("/status", handleStatus);
  server.on("/vol+", handleVolUp);       // Volume control
  server.on("/vol-", handleVolDown);
  server.on("/dmx", handleDMX);          // Real-time DMX control from web editor!
  server.on("/clearall", handleClearAll); // CLEAR ALL DMX channels (reset to 0)
  server.begin();
  Serial.println("✅ Web ready!");
  
  Serial.println("========================================");
  Serial.println("🚀 READY!");
  Serial.println("🎵 Show 1: TANAH AIRKU (3:04) + Show 2: Rapid (3:02) + Show 3: Visual (0:15)");
  Serial.printf("📊 Show 1: %d steps | Show 2: %d steps | Show 3: %d steps\n", show1StepCount, show2StepCount, show3StepCount);
  Serial.println("🎯 Hardware: 176 channels");
  Serial.println("   • ALL 11 Decoders: 16 channels each");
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
