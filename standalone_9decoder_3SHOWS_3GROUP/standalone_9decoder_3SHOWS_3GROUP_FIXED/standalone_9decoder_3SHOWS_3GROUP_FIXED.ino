/*
 * ========================================
 * MONAS 9 DECODER - 3 SHOWS - 3-GROUP CYCLING PATTERN
 * ========================================
 * Duration: Show 1 = 3:11 (191s), Show 2 = 3:09 (189s), Show 3 = 2:45 (165s)
 * Shows: 3 (selectable via web) with 3-Group Cycling
 * Mode: ONE-SHOT (Auto-stop after completion)
 * 
 * WiFi: Station Mode (zakkal/zakkal0306)
 * ESP32 IP: 192.168.43.51 (DHCP)
 * Web Control: http://192.168.43.51/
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
 * 3-Group Cycling Pattern:
 * - Group 1: Channels 1,4,7,10,13... (90 channels) ALL ON together
 * - Group 2: Channels 2,5,8,11,14... (90 channels) ALL ON together
 * - Group 3: Channels 3,6,9,12,15... (90 channels) ALL ON together
 * Each step cycles: Group1 ON → Group2 ON → Group3 ON → repeat
 * 
 * Web Endpoints:
 * - GET /start1 - Start Show 1 (TANAH AIRKU - 3:11, 150ms interval)
 * - GET /start2 - Start Show 2 (BUNGONG JEUMPA - 3:09, 250ms interval)
 * - GET /start3 - Start Show 3 (RASA SAYANGE - 2:45, 200ms interval)
 * - GET /start - Start Show 1 (default, backward compatibility)
 * - GET /stop - Stop show
 * - GET /vol+ - Volume up
 * - GET /vol- - Volume down
 * - GET /status - Get current status (JSON)
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>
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
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX CONFIGURATION =====
#define TOTAL_DECODERS 9
#define CHANNELS_PER_DECODER 30
#define TOTAL_CHANNELS 270

dmx_port_t dmxPort = DMX_NUM_1;  // ✅ CRITICAL: Must be DMX_NUM_1!
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== DFPLAYER CONFIGURATION =====
HardwareSerial dfSerial(2);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== WEB SERVER =====
WebServer server(80);

// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 0; // 0=stopped, 1=show1, 2=show2, 3=show3
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// ===== BUTTON =====
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// ===== 3-GROUP CYCLING DATA =====
// Group 1: Channels 1,4,7,10,13... (90 channels - every 3rd starting from 1)
// Group 2: Channels 2,5,8,11,14... (90 channels - every 3rd starting from 2)  
// Group 3: Channels 3,6,9,12,15... (90 channels - every 3rd starting from 3)
int group1[90];
int group2[90];
int group3[90];

// Show timings and step counts
unsigned long lastStepTime = 0;
const int show1Interval = 150;  // ms (fast)
const int show2Interval = 250;  // ms (medium)
const int show3Interval = 200;  // ms (slow)
const int show1TotalSteps = 1273;  // 191s / 0.15s
const int show2TotalSteps = 756;   // 189s / 0.25s
const int show3TotalSteps = 825;   // 165s / 0.20s

// ===== BUILD 3-GROUP CHANNEL MAPPING =====
// Group 1: Ch 1, 4, 7, 10, 13... (every 3rd channel starting from 1) = 90 channels
// Group 2: Ch 2, 5, 8, 11, 14... (every 3rd channel starting from 2) = 90 channels
// Group 3: Ch 3, 6, 9, 12, 15... (every 3rd channel starting from 3) = 90 channels
void buildGroupMapping() {
  int g1_idx = 0, g2_idx = 0, g3_idx = 0;
  
  for (int ch = 1; ch <= TOTAL_CHANNELS; ch++) {
    int groupNum = ((ch - 1) % 3); // 0, 1, 2
    
    if (groupNum == 0) {
      // Channels 1, 4, 7, 10, 13...
      group1[g1_idx++] = ch;
    } else if (groupNum == 1) {
      // Channels 2, 5, 8, 11, 14...
      group2[g2_idx++] = ch;
    } else {
      // Channels 3, 6, 9, 12, 15...
      group3[g3_idx++] = ch;
    }
  }
  
  Serial.println("✅ 3-Group mapping built:");
  Serial.printf("   Group 1: %d channels (1,4,7,10,13...)\n", g1_idx);
  Serial.printf("   Group 2: %d channels (2,5,8,11,14...)\n", g2_idx);
  Serial.printf("   Group 3: %d channels (3,6,9,12,15...)\n", g3_idx);
}

// ========================================
// DMX TASK - Runs on Core 0
// ========================================
void dmxTaskFunction(void* parameter) {
  while (true) {
    if (dmxEnabled) {
      dmx_write(dmxPort, dmxData, 513);
      dmx_send(dmxPort, 513);
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    }
    vTaskDelay(1);
  }
}

// ========================================
// 3-GROUP CYCLING SHOW EXECUTION
// ========================================
void execute3GroupStep(int step) {
  // Clear all channels first
  for (int i = 1; i <= 512; i++) {
    dmxData[i] = 0;
  }
  
  // Determine which group is ON (cycling through 0,1,2)
  int activeGroup = step % 3;
  
  if (activeGroup == 0) {
    // Group 1 ON (255), others OFF
    for (int i = 0; i < 90; i++) {
      dmxData[group1[i]] = 255;
    }
  } else if (activeGroup == 1) {
    // Group 2 ON (255), others OFF
    for (int i = 0; i < 90; i++) {
      dmxData[group2[i]] = 255;
    }
  } else {
    // Group 3 ON (255), others OFF
    for (int i = 0; i < 90; i++) {
      dmxData[group3[i]] = 255;
    }
  }
}

// ========================================
// SHOW UPDATE FUNCTIONS
// ========================================
void updateShow1() {
  unsigned long currentTime = millis();
  
  if (currentTime - lastStepTime >= show1Interval) {
    execute3GroupStep(currentStepIndex);
    currentStepIndex++;
    lastStepTime = currentTime;
    
    // Debug every 100 steps
    if (currentStepIndex % 100 == 0) {
      Serial.printf("📊 Show 1 - Step %d/%d\n", currentStepIndex, show1TotalSteps);
    }
    
    // ONE-SHOT: Auto-stop after completion
    if (currentStepIndex >= show1TotalSteps) {
      Serial.println("🎉 Show 1 completed! Auto-stopping...");
      stopShow();
    }
  }
}

void updateShow2() {
  unsigned long currentTime = millis();
  
  if (currentTime - lastStepTime >= show2Interval) {
    execute3GroupStep(currentStepIndex);
    currentStepIndex++;
    lastStepTime = currentTime;
    
    // Debug every 100 steps
    if (currentStepIndex % 100 == 0) {
      Serial.printf("📊 Show 2 - Step %d/%d\n", currentStepIndex, show2TotalSteps);
    }
    
    // ONE-SHOT: Auto-stop after completion
    if (currentStepIndex >= show2TotalSteps) {
      Serial.println("🎉 Show 2 completed! Auto-stopping...");
      stopShow();
    }
  }
}

void updateShow3() {
  unsigned long currentTime = millis();
  
  if (currentTime - lastStepTime >= show3Interval) {
    execute3GroupStep(currentStepIndex);
    currentStepIndex++;
    lastStepTime = currentTime;
    
    // Debug every 100 steps
    if (currentStepIndex % 100 == 0) {
      Serial.printf("📊 Show 3 - Step %d/%d\n", currentStepIndex, show3TotalSteps);
    }
    
    // ONE-SHOT: Auto-stop after completion
    if (currentStepIndex >= show3TotalSteps) {
      Serial.println("🎉 Show 3 completed! Auto-stopping...");
      stopShow();
    }
  }
}

// ========================================
// SHOW CONTROL FUNCTIONS
// ========================================
void startShow(int showNumber = 1) {
  if (!isPlaying) {
    if (showNumber < 1 || showNumber > 3) {
      Serial.printf("❌ Invalid show number: %d\n", showNumber);
      return;
    }
    
    Serial.printf("🎬 Starting Show %d...\n", showNumber);
    isPlaying = true;
    currentShow = showNumber;
    showStartTime = millis();
    currentStepIndex = 0;
    lastStepTime = millis();
    
    // Clear DMX
    for (int i = 1; i <= 512; i++) {
      dmxData[i] = 0;
    }
    
    dmxEnabled = true;
    
    // Start music (Track 001.mp3, 002.mp3, or 003.mp3)
    if (dfPlayerReady) {
      dfPlayer.play(showNumber);
      Serial.printf("🎵 Audio started (00%d.mp3)\n", showNumber);
    }
    
    const char* showNames[] = {"", "TANAH AIRKU", "BUNGONG JEUMPA", "RASA SAYANGE"};
    Serial.printf("✅ Show %d started (%s)!\n", showNumber, showNames[showNumber]);
  }
}

void stopShow() {
  if (isPlaying) {
    int stoppedShow = currentShow;
    Serial.printf("⏹️ Stopping Show %d...\n", stoppedShow);
    isPlaying = false;
    currentShow = 0;
    currentStepIndex = 0;
    
    // Stop music
    if (dfPlayerReady) {
      dfPlayer.pause();
    }
    
    // Clear all channels
    for (int i = 1; i <= 512; i++) {
      dmxData[i] = 0;
    }
    
    dmxEnabled = false;
    
    Serial.printf("✅ Show %d stopped!\n", stoppedShow);
  }
}

// ========================================
// WEB HANDLERS
// ========================================
void handleRoot() {
  String html = R"rawliteral(
<!DOCTYPE html>
<html>
<head>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width,initial-scale=1'>
  <title>MONAS 3-Show Control</title>
  <style>
    body{font-family:Arial;text-align:center;background:#1a1a2e;color:#fff;padding:20px;}
    .container{max-width:600px;margin:0 auto;}
    h1{color:#0f3460;text-shadow:2px 2px 4px #16213e;}
    .btn{display:inline-block;padding:15px 30px;margin:10px;font-size:18px;
         border:none;border-radius:8px;cursor:pointer;transition:0.3s;}
    .show1{background:#27ae60;color:#fff;}
    .show2{background:#3498db;color:#fff;}
    .show3{background:#9b59b6;color:#fff;}
    .stop{background:#e74c3c;color:#fff;}
    .vol{background:#95a5a6;color:#fff;}
    .btn:hover{transform:scale(1.05);box-shadow:0 5px 15px rgba(0,0,0,0.3);}
    .info{background:#16213e;padding:15px;border-radius:8px;margin:20px 0;}
  </style>
</head>
<body>
  <div class='container'>
    <h1>🏛️ MONAS 3-SHOW CONTROL</h1>
    <div class='info'>
      <h3>9 Decoder System - 3-Group Cycling</h3>
      <p>270 Channels | Group 1-2-3 Rotation</p>
      <p>ONE-SHOT Mode</p>
    </div>
    <h3>Select Show:</h3>
    <button class='btn show1' onclick="location.href='/start1'">🎵 Show 1<br>TANAH AIRKU (3:11)</button><br>
    <button class='btn show2' onclick="location.href='/start2'">🎵 Show 2<br>BUNGONG JEUMPA (3:09)</button><br>
    <button class='btn show3' onclick="location.href='/start3'">🎵 Show 3<br>RASA SAYANGE (2:45)</button><br>
    <br>
    <button class='btn stop' onclick="location.href='/stop'">⏹️ STOP</button>
    <br>
    <button class='btn vol' onclick="location.href='/vol-'">🔉 VOL -</button>
    <button class='btn vol' onclick="location.href='/vol+'">🔊 VOL +</button>
  </div>
</body>
</html>
)rawliteral";
  server.send(200, "text/html", html);
}

void handleStart() {
  startShow(1); // Default to Show 1 for backward compatibility
  server.send(200, "text/plain", "Show 1 started!");
}

void handleStart1() {
  startShow(1);
  server.send(200, "text/plain", "Show 1 started (TANAH AIRKU - 3:11)");
}

void handleStart2() {
  startShow(2);
  server.send(200, "text/plain", "Show 2 started (BUNGONG JEUMPA - 3:09)");
}

void handleStart3() {
  startShow(3);
  server.send(200, "text/plain", "Show 3 started (RASA SAYANGE - 2:45)");
}

void handleStop() {
  stopShow();
  server.send(200, "text/plain", "Show stopped");
}

void handleVolUp() {
  if (currentVolume < 30 && dfPlayerReady) {
    currentVolume++;
    dfPlayer.volume(currentVolume);
    Serial.printf("🔊 Volume: %d\n", currentVolume);
  }
  server.send(200, "text/plain", "Volume: " + String(currentVolume));
}

void handleVolDown() {
  if (currentVolume > 0 && dfPlayerReady) {
    currentVolume--;
    dfPlayer.volume(currentVolume);
    Serial.printf("🔉 Volume: %d\n", currentVolume);
  }
  server.send(200, "text/plain", "Volume: " + String(currentVolume));
}

void handleStatus() {
  int totalSteps = (currentShow == 1) ? show1TotalSteps : 
                   (currentShow == 2) ? show2TotalSteps : show3TotalSteps;
  
  String json = "{";
  json += "\"playing\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\"show\":" + String(currentShow) + ",";
  json += "\"step\":" + String(currentStepIndex) + ",";
  json += "\"totalSteps\":" + String(totalSteps) + ",";
  
  if (isPlaying) {
    unsigned long elapsed = millis() - showStartTime;
    int seconds = elapsed / 1000;
    int minutes = seconds / 60;
    seconds = seconds % 60;
    json += "\"time\":\"" + String(minutes) + ":" + (seconds < 10 ? "0" : "") + String(seconds) + "\",";
    json += "\"progress\":" + String((currentStepIndex * 100) / totalSteps);
  } else {
    json += "\"time\":\"0:00\",";
    json += "\"progress\":0";
  }
  
  json += "}";
  server.send(200, "application/json", json);
}

// ========================================
// SETUP
// ========================================
void setup() {
  Serial.begin(115200);
  Serial.println("\n\n========================================");
  Serial.println("🏛️ MONAS 9 DECODER - 3-SHOW SYSTEM");
  Serial.println("========================================");
  
  // LED Status
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Build 3-group channel mapping
  buildGroupMapping();
  
  // ===== DMX INITIALIZATION =====
  Serial.println("📡 Initializing DMX...");
  
  // Clear DMX data
  memset(dmxData, 0, sizeof(dmxData));
  
  // Configure DMX
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  // Install driver
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX installation failed!");
    while(1) {
      digitalWrite(LED_STATUS, (millis() / 200) % 2);
      delay(100);
    }
  }
  
  // Set pins
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  Serial.println("✅ DMX initialized on DMX_NUM_1!");
  
  // Clear DMX
  for (int i = 0; i <= 512; i++) {
    dmxData[i] = 0;
  }
  
  // Enable DMX
  dmxEnabled = true;
  
  // Start DMX task on Core 0
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  Serial.println("✅ DMX task started on Core 0");
  
  // ===== DFPLAYER INITIALIZATION =====
  Serial.println("🎵 Initializing DFPlayer...");
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  if (dfPlayer.begin(dfSerial)) {
    dfPlayerReady = true;
    dfPlayer.volume(currentVolume);
    Serial.println("✅ DFPlayer ready!");
    Serial.printf("🔊 Volume set to: %d\n", currentVolume);
  } else {
    Serial.println("⚠️ DFPlayer not found (optional)");
  }
  
  // ===== WiFi CONNECTION =====
  Serial.println("📶 Connecting to WiFi...");
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 20) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n✅ WiFi connected!");
    Serial.print("📍 IP Address: ");
    Serial.println(WiFi.localIP());
  } else {
    Serial.println("\n⚠️ WiFi connection failed, starting AP...");
    WiFi.mode(WIFI_AP);
    WiFi.softAP(AP_SSID, AP_PASSWORD);
    Serial.print("📍 AP IP Address: ");
    Serial.println(WiFi.softAPIP());
  }
  
  // ===== WEB SERVER SETUP =====
  server.on("/", handleRoot);
  server.on("/start", handleStart);    // Default to Show 1
  server.on("/start1", handleStart1);  // Show 1: TANAH AIRKU
  server.on("/start2", handleStart2);  // Show 2: BUNGONG JEUMPA
  server.on("/start3", handleStart3);  // Show 3: RASA SAYANGE
  server.on("/stop", handleStop);
  server.on("/vol+", handleVolUp);
  server.on("/vol-", handleVolDown);
  server.on("/status", handleStatus);
  
  server.begin();
  Serial.println("✅ Web server started!");
  
  Serial.println("========================================");
  Serial.println("🚀 SYSTEM READY!");
  Serial.println("📊 Show 1: 1273 steps (150ms) = 3:11");
  Serial.println("📊 Show 2: 756 steps (250ms) = 3:09");
  Serial.println("📊 Show 3: 825 steps (200ms) = 2:45");
  Serial.println("⏱️ Mode: ONE-SHOT (Auto-stop)");
  Serial.println("🎨 Pattern: 3-Group Cycling (1→2→3)");
  Serial.println("========================================\n");
  
  digitalWrite(LED_STATUS, HIGH);
}

// ========================================
// MAIN LOOP
// ========================================
void loop() {
  // Handle web requests
  server.handleClient();
  
  // Handle button
  bool buttonReading = digitalRead(BUTTON_PIN);
  if (buttonReading != lastButtonState) {
    lastDebounceTime = millis();
  }
  
  if ((millis() - lastDebounceTime) > debounceDelay) {
    if (buttonReading == LOW && lastButtonState == HIGH) {
      if (!isPlaying) {
        startShow(1);  // Default to Show 1
      } else {
        stopShow();
      }
    }
  }
  lastButtonState = buttonReading;
  
  // Update show
  if (isPlaying) {
    if (currentShow == 1) {
      updateShow1();
    } else if (currentShow == 2) {
      updateShow2();
    } else if (currentShow == 3) {
      updateShow3();
    }
  }
  
  // LED blink when playing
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
