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
// (Defined in each show_data.h file)

// Include generated choreography data
#include "show1_data.h"
#include "show2_data.h"
#include "show3_data.h"
#include "show4_data.h"
#include "show5_data.h"
#include "show6_data.h"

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
  String html = "<!DOCTYPE html>";
  html += "<html><head>";
  html += "<meta charset='utf-8'>";
  html += "<meta name='viewport' content='width=device-width,initial-scale=1'>";
  html += "<title>POMPA Controller - 176CH</title>";
  html += "<style>";
  html += "body{font-family:Arial;text-align:center;background:#1a1a2e;color:#fff;padding:20px}";
  html += ".btn{display:inline-block;padding:20px 40px;margin:10px;font-size:18px;border:none;border-radius:8px;cursor:pointer;transition:transform 0.1s;text-decoration:none;color:#fff}";
  html += ".btn:hover{transform:scale(1.05)}";
  html += ".btn:active{transform:scale(0.95)}";
  html += ".start{background:#27ae60}";
  html += ".stop{background:#e74c3c;font-size:22px;padding:30px 60px;font-weight:bold;margin-top:30px}";
  html += "h1{color:#0f3460}";
  html += ".info{background:#2c3e50;padding:15px;border-radius:8px;margin:20px auto;max-width:600px}";
  html += ".info div{margin:8px 0;font-size:14px}";
  html += ".show-row{margin:20px 0}";
  html += "</style>";
  html += "</head><body>";
  html += "<h1>POMPA CONTROLLER</h1>";
  html += "<div class='info'>";
  html += "<div><strong>Hardware:</strong> 176 channels</div>";
  html += "<div>ALL 11 Decoders: 16 channels each</div>";
  html += "<div><strong>Show 1:</strong> TANAH AIRKU (3:04)</div>";
  html += "<div><strong>Show 2:</strong> Custom Choreography (3:14)</div>";
  html += "</div>";
  html += "<div class='show-row'>";
  html += "<a href='/start1' class='btn start'>SHOW 1</a>";
  html += "<a href='/start2' class='btn start'>SHOW 2</a>";
  html += "</div>";
  html += "<div class='show-row'>";
  html += "<a href='/stop' class='btn stop'>OFF SEMUA</a>";
  html += "</div>";
  html += "<div class='info' style='background:#c0392b;border:2px solid #e74c3c;'>";
  html += "<div style='color:#fff;font-weight:bold;'>OFF SEMUA akan:</div>";
  html += "<div style='color:#fff;font-size:12px;'>- Stop choreography</div>";
  html += "<div style='color:#fff;font-size:12px;'>- Matikan SEMUA pompa (DMX = 0)</div>";
  html += "<div style='color:#fff;font-size:12px;'>- Stop music/audio</div>";
  html += "</div>";
  html += "</body></html>";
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

void handleStart4() {
  Serial.println("\n📡 Web: /start4 (MONAS Control)");
  startShow(4);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 4 Started");
}

void handleStart5() {
  Serial.println("\n📡 Web: /start5 (MONAS Control)");
  startShow(5);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 5 Started");
}

void handleStart6() {
  Serial.println("\n📡 Web: /start6 (MONAS Control)");
  startShow(6);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 6 Started");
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
  
  int duration = (currentShow == 2) ? show2Duration : (currentShow == 3) ? show3Duration : (currentShow == 4) ? show4Duration : show1Duration;
  int totalSteps = (currentShow == 2) ? show2StepCount : (currentShow == 3) ? show3StepCount : (currentShow == 4) ? show4StepCount : show1StepCount;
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
  int stepCount = 0;
  int duration = 0;
  
  if (currentShow == 1) {
    stepCount = show1StepCount;
    duration = show1Duration;
  } else if (currentShow == 2) {
    stepCount = show2StepCount;
    duration = show2Duration;
  } else if (currentShow == 3) {
    stepCount = show3StepCount;
    duration = show3Duration;
  } else if (currentShow == 4) {
    stepCount = show4StepCount;
    duration = show4Duration;
  } else if (currentShow == 5) {
    stepCount = SHOW5_STEPS;
    duration = show5Duration;
  } else if (currentShow == 6) {
    stepCount = SHOW6_STEPS;
    duration = show6Duration;
  }
  
  // Process ALL steps up to current time
  while (currentStepIndex < stepCount) {
    ShowStep step;
    
    // Load step from correct show
    if (currentShow == 1) {
      memcpy_P(&step, &show1Steps[currentStepIndex], sizeof(ShowStep));
    } else if (currentShow == 2) {
      memcpy_P(&step, &show2Steps[currentStepIndex], sizeof(ShowStep));
    } else if (currentShow == 3) {
      memcpy_P(&step, &show3Steps[currentStepIndex], sizeof(ShowStep));
    } else if (currentShow == 4) {
      // Show 4: Same format as Show 3
      unsigned long timestamp;
      memcpy_P(&timestamp, &show4Timestamps[currentStepIndex], sizeof(unsigned long));
      step.timestamp = timestamp;
      
      // Copy 11 decoders × 2 uint16_t (176 channels)
      uint16_t decoderData[11][2];
      memcpy_P(&decoderData, &show4Data[currentStepIndex], sizeof(decoderData));
      
      // Convert uint16_t pairs to 176 byte channels
      for (int dec = 0; dec < 11; dec++) {
        for (int bit = 0; bit < 16; bit++) {
          int chIndex = (dec * 16) + bit;
          step.channels[chIndex] = (decoderData[dec][bit / 16] & (1 << bit)) ? 255 : 0;
        }
      }
    } else if (currentShow == 5) {
      // Show 5: KERONCONG KEMAYORAN
      memcpy_P(&step, &show5Steps[currentStepIndex], sizeof(ShowStep));
    } else if (currentShow == 6) {
      // Show 6: JANGER BALI
      memcpy_P(&step, &show6Data[currentStepIndex], sizeof(ShowStep));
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
  
  if (showNum < 1 || showNum > 6) {
    Serial.println("❌ Show number must be 1-6");
    return;
  }
  
  Serial.println("========================================");
  Serial.printf("🎬 SHOW %d START\n", showNum);
  Serial.println("========================================");
  
  if (showNum == 1) {
    Serial.printf("Duration: %d seconds (3:11)\n", show1Duration);
    Serial.printf("Total Steps: %d\n", show1StepCount);
    Serial.println("Pattern: TANAH AIRKU - Finale 02:56-03:00, Curtain 03:00-03:04 (TANPA DELAY)");
  } else if (showNum == 2) {
    Serial.printf("Duration: %d seconds (3:09)\n", show2Duration);
    Serial.printf("Total Steps: %d\n", show2StepCount);
    Serial.println("Pattern: BUNGONG JEUMPA - Rapid nembak effect");
  } else if (showNum == 3) {
    Serial.printf("Duration: %d seconds (2:45)\n", show3Duration);
    Serial.printf("Total Steps: %d\n", show3StepCount);
    Serial.println("Pattern: RASA SAYANGE - Based on 4 user images");
  } else if (showNum == 4) {
    Serial.printf("Duration: %d seconds (2:58)\n", show4Duration);
    Serial.printf("Total Steps: %d\n", show4StepCount);
    Serial.println("Pattern: ANGING MAMIRI - Based on 3 user images");
  } else if (showNum == 5) {
    Serial.printf("Duration: %d seconds (2:49)\n", show5Duration);
    Serial.printf("Total Steps: %d\n", show5StepCount);
    Serial.println("Pattern: KERONCONG KEMAYORAN - Complex choreography");
  } else if (showNum == 6) {
    Serial.printf("Duration: %d seconds (3:12)\n", show6Duration);
    Serial.printf("Total Steps: %d\n", show6StepCount);
    Serial.println("Pattern: JANGER BALI - 18 sections, very complex");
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
  Serial.println("========================================");
  Serial.println("⏹️ OFF SEMUA - FULL STOP");
  Serial.println("========================================");
  
  // Stop show immediately
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  
  // Stop audio FIRST
  if (dfPlayerReady) {
    dfPlayer.stop();
    delay(100);
    Serial.println("🔇 Audio STOPPED");
  }
  
  // Clear ALL DMX channels to 0
  for (int i=1; i<=512; i++) {
    dmxData[i] = 0;
  }
  
  // Enable DMX to send the OFF command
  dmxEnabled = true;
  Serial.println("📡 DMX enabled for OFF command");
  
  // Send OFF command MULTIPLE TIMES to ensure all decoders receive it
  Serial.println("🔄 Sending OFF command to all decoders...");
  for (int repeat = 0; repeat < 10; repeat++) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    delay(50);
  }
  
  // NOW disable DMX output after OFF is confirmed sent
  dmxEnabled = false;
  Serial.println("💡 All 176 channels OFF");
  Serial.println("📡 DMX output DISABLED");
  
  Serial.println("✅ OFF SEMUA complete - All pumps and audio OFF\n");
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
  server.on("/start3", handleStart3);    // MONAS Control - Show 3
  server.on("/start4", handleStart4);    // MONAS Control - Show 4
  server.on("/start5", handleStart5);    // MONAS Control - Show 5 (KERONCONG KEMAYORAN)
  server.on("/start6", handleStart6);    // MONAS Control - Show 6 (JANGER BALI)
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
  Serial.println("🎵 Show 1: TANAH AIRKU (3:11) + Show 2: Custom (3:14) + Show 3: TANAH AIRKU (3:08)");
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
