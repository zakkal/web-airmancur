/*
 * ========================================
 * LAMPU 9 DECODER - GROUP A/B/C CHOREOGRAPHY
 * ========================================
 * Hardware: 
 *   - Decoder 1-9: 30 channels each = 270 channels total
 *   - Group A: Decoder 1,2,3 (DMX 1-90)
 *   - Group B: Decoder 4,5,6 (DMX 91-180)
 *   - Group C: Decoder 7,8,9 (DMX 181-270)
 * 
 * Show 1: Group Pattern with Auto Loop (5:00 / 300s)
 * Pattern: A→B→C→AB→BC→AC→ALL→Rotation→Grand
 * 
 * AUTO START: YES (otomatis nyala pas power on!)
 * AUTO LOOP: YES (loop terus, gak pernah mati!)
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
  byte channels[270];  // 270 channels: 9 decoder × 30 channels
};

// ===== WiFi CONFIGURATION =====
#define WIFI_SSID "zakkal"
#define WIFI_PASSWORD "zakkal0306"
const char* AP_SSID = "LAMPU_30CH";
const char* AP_PASSWORD = "zakkal0306";

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX CONFIGURATION =====
#define TOTAL_CHANNELS 270  // 9 decoder × 30 channels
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
bool isPlaying = false;       // NO AUTO START! (manual start only)
bool autoLoop = true;         // AUTO LOOP when manually started
int currentShow = 1;
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// ===== SHOW DURATION =====
const int show1Duration = 180;  // 3:00 - Interleaved group pattern

// Include generated choreography data
#include "light_show_data.h"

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
<title>LAMPU Controller - 270CH</title>
<style>
body{font-family:Arial;text-align:center;background:#0f0f23;color:#fff;padding:20px}
.btn{display:inline-block;padding:20px 40px;margin:10px;font-size:18px;border:none;border-radius:8px;cursor:pointer;transition:transform 0.1s}
.btn:hover{transform:scale(1.05)}
.btn:active{transform:scale(0.95)}
.start{background:#f39c12}
.stop{background:#e74c3c;font-size:20px;padding:25px 50px;font-weight:bold}
.status{background:#27ae60;padding:15px;border-radius:8px;margin:20px auto;max-width:600px;font-size:20px;font-weight:bold}
h1{color:#f39c12}
.info{background:#1a1a2e;padding:15px;border-radius:8px;margin:20px auto;max-width:600px}
.info div{margin:8px 0;font-size:14px}
</style>
</head><body>
<h1>💡 LAMPU CONTROLLER</h1>
<div class='status'>Ready - Press START to Begin</div>
<div class='info'>
<div><strong>Hardware:</strong> 270 channels (9 × 30CH)</div>
<div><strong>Pattern:</strong> INTERLEAVED GROUP (tersebar)</div>
<div><strong>Group A:</strong> Decoder 1,4,7 FULL</div>
<div><strong>Group B:</strong> Decoder 2,5,8 FULL</div>
<div><strong>Group C:</strong> Decoder 3,6,9 FULL</div>
<div><strong>Duration:</strong> 3:00 (5s per group, loop)</div>
</div>
<button class='btn start' onclick="location.href='/start1'">▶️ START SHOW</button>
<br><br>
<button class='btn stop' onclick="if(confirm('Matikan lampu?')){location.href='/stop'}">⏹️ STOP</button>
<div style='margin-top:30px;font-size:12px;opacity:0.5'>Auto Start: OFF | Auto Loop: ON (after start)</div>
</body></html>)";
  server.send(200, "text/html", html);
}

// MONAS Control compatible endpoints
void handleStart1() {
  Serial.println("\n📡 Web: /start1 (MONAS Control)");
  startShow(1);
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 1 Restarted");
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
  String html = R"(<!DOCTYPE html><html><head><meta http-equiv='refresh' content='2;url=/'></head><body style='text-align:center;padding:50px;font-family:Arial;background:#0f0f23;color:#fff'><h1>⏹️ Stopped</h1><p>Redirecting...</p></body></html>)";
  server.send(200, "text/html", html);
}

void handleStatus() {
  String status = isPlaying ? "playing" : "stopped";
  String json = "{\"status\":\"" + status + "\",\"show\":" + String(currentShow) + ",\"uptime\":" + String(millis()/1000) + ",\"loop\":true}";
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "application/json", json);
}

void handleVolumeUp() {
  if (dfPlayerReady && currentVolume < 30) {
    currentVolume++;
    dfPlayer.volume(currentVolume);
    Serial.printf("🔊 Volume: %d\n", currentVolume);
  }
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Volume: " + String(currentVolume));
}

void handleVolumeDown() {
  if (dfPlayerReady && currentVolume > 0) {
    currentVolume--;
    dfPlayer.volume(currentVolume);
    Serial.printf("🔉 Volume: %d\n", currentVolume);
  }
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Volume: " + String(currentVolume));
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("\n\n========================================");
  Serial.println("💡 LAMPU 30CH - INTERLEAVED GROUP");
  Serial.println("========================================");
  Serial.println("Hardware: 9 Decoder × 30CH = 270 Total");
  Serial.println("Pattern: INTERLEAVED GROUP (tersebar)");
  Serial.println("Groups:");
  Serial.println("  - A: Dec 1,4,7 (FULL brightness)");
  Serial.println("  - B: Dec 2,5,8 (FULL brightness)");
  Serial.println("  - C: Dec 3,6,9 (FULL brightness)");
  Serial.println("Duration: 3:00 (180 seconds)");
  Serial.println("Interval: 5s per group");
  Serial.println("Auto Start: NO (manual only)");
  Serial.println("Auto Loop: YES (after manual start)");
  Serial.println("========================================\n");

  // LED Status
  pinMode(LED_STATUS, OUTPUT);
  digitalWrite(LED_STATUS, LOW);

  // Button
  pinMode(BUTTON_PIN, INPUT_PULLUP);

  // DMX Setup
  Serial.println("🔌 Initializing DMX...");
  memset(dmxData, 0, sizeof(dmxData));
  dmxData[0] = 0;
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX Failed!");
    while (1) {
      digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
      delay(100);
    }
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  dmxEnabled = true;

  // Create DMX task
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  
  Serial.println("✅ DMX Ready (GPIO16/17)");

  // DFPlayer Setup
  Serial.println("🎵 Initializing DFPlayer...");
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(500);
  
  if (dfPlayer.begin(dfSerial)) {
    Serial.println("✅ DFPlayer Ready");
    dfPlayer.volume(currentVolume);
    dfPlayer.EQ(DFPLAYER_EQ_NORMAL);
    dfPlayerReady = true;
  } else {
    Serial.println("⚠️  DFPlayer Not Found (optional)");
    dfPlayerReady = false;
  }

  // WiFi Setup
  Serial.printf("📡 Connecting to WiFi: %s\n", WIFI_SSID);
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 20) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.printf("\n✅ WiFi Connected: %s\n", WiFi.localIP().toString().c_str());
  } else {
    Serial.println("\n⚠️  WiFi Failed - Starting AP Mode");
    WiFi.mode(WIFI_AP);
    WiFi.softAP(AP_SSID, AP_PASSWORD);
    Serial.printf("📡 AP Mode: %s / %s\n", AP_SSID, AP_PASSWORD);
    Serial.printf("🌐 AP IP: %s\n", WiFi.softAPIP().toString().c_str());
  }

  // Web Server Routes
  server.on("/", handleRoot);
  server.on("/start", handleStart);
  server.on("/start1", handleStart1);
  server.on("/stop", handleStop);
  server.on("/status", handleStatus);
  server.on("/vol+", handleVolumeUp);
  server.on("/vol-", handleVolumeDown);
  server.begin();
  
  Serial.println("✅ Web Server Ready");
  Serial.println("\n========================================");
  Serial.println("🚀 SYSTEM READY!");
  Serial.println("💡 Waiting for manual start...");
  Serial.println("   - Press button to start");
  Serial.println("   - Or visit web interface");
  Serial.println("========================================\n");

  // Blink LED to indicate ready
  for (int i = 0; i < 6; i++) {
    digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
    delay(200);
  }
  digitalWrite(LED_STATUS, LOW);  // OFF = ready, waiting for start
}

// ===== START SHOW =====
void startShow(int showNum) {
  currentShow = showNum;
  isPlaying = true;
  showStartTime = millis();
  currentStepIndex = 0;
  
  Serial.printf("\n▶️  Starting Show %d (Auto Loop: ON)\n", showNum);
  Serial.println("🔁 Show will loop automatically!");
  
  if (dfPlayerReady) {
    dfPlayer.play(showNum);
    Serial.printf("🎵 Playing audio track %d\n", showNum);
  }
  
  digitalWrite(LED_STATUS, HIGH);
}

// ===== STOP SHOW =====
void stopShow() {
  isPlaying = false;
  
  Serial.println("\n⏹️  Show Stopped");
  
  // Turn off all DMX channels
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    dmxData[i] = 0;
  }
  
  if (dfPlayerReady) {
    dfPlayer.stop();
  }
  
  digitalWrite(LED_STATUS, LOW);
}

// ===== UPDATE SHOW =====
void updateShow() {
  if (!isPlaying) return;
  
  unsigned long elapsed = millis() - showStartTime;
  
  // Get current steps based on show
  const ShowStep* steps;
  int stepCount;
  int duration;
  
  if (currentShow == 1) {
    steps = show1Steps;
    stepCount = show1StepCount;
    duration = show1Duration;
  } else {
    return;
  }
  
  // Check if show finished and loop
  if (elapsed >= (duration * 1000)) {
    Serial.println("\n🔁 Show finished - AUTO LOOPING...\n");
    startShow(currentShow);  // Restart show automatically!
    return;
  }
  
  // Find and apply current step
  for (int i = currentStepIndex; i < stepCount; i++) {
    ShowStep step;
    memcpy_P(&step, &steps[i], sizeof(ShowStep));
    
    if (elapsed >= step.timestamp) {
      currentStepIndex = i;
      
      // Apply DMX values
      for (int ch = 0; ch < TOTAL_CHANNELS; ch++) {
        dmxData[ch + 1] = step.channels[ch];
      }
      
      // Count active channels for logging
      int activeCount = 0;
      for (int ch = 0; ch < TOTAL_CHANNELS; ch++) {
        if (step.channels[ch] > 0) activeCount++;
      }
      
      Serial.printf("⏱️  Step %d/%d | %lums | %d channels ON\n", 
        i+1, stepCount, step.timestamp, activeCount);
    } else {
      break;
    }
  }
}

// ===== MAIN LOOP =====
void loop() {
  server.handleClient();
  updateShow();
  
  // Button check (manual stop)
  static unsigned long lastButtonCheck = 0;
  if (millis() - lastButtonCheck > 100) {
    if (digitalRead(BUTTON_PIN) == LOW) {
      delay(50);
      if (digitalRead(BUTTON_PIN) == LOW) {
        if (isPlaying) {
          stopShow();
        } else {
          startShow(1);
        }
        while (digitalRead(BUTTON_PIN) == LOW) delay(10);
      }
    }
    lastButtonCheck = millis();
  }
  
  // LED heartbeat when playing
  static unsigned long lastBlink = 0;
  if (isPlaying && millis() - lastBlink > 1000) {
    digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
    lastBlink = millis();
  }
  
  delay(10);
}
