/*
 * ========================================
 * MONAS PUMP CHOREOGRAPHY - BUILD UP/DOWN
 * ========================================
 * Pattern: Sequential build up → hold → build down → hold → repeat
 * - Build Up: Ch 1→270 (each stays ON)
 * - Hold: All ON for 8 seconds
 * - Build Down: Ch 270→1 (each stays ON)
 * - Hold: All ON for 8 seconds
 * 
 * Speed: 200ms per channel
 * Hardware: 9 Decoders, 270 Pump Channels
 * 
 * DMX Config: EXACT COPY from working RGB firmware!
 * WiFi: zakkal/zakkal0306
 * ESP32 IP: 192.168.43.51 (DHCP)
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>
#include <WiFi.h>
#include <WebServer.h>

// ===== WiFi CONFIGURATION =====
#define WIFI_SSID "zakkal"
#define WIFI_PASSWORD "zakkal0306"
const char* AP_SSID = "zakkal";
const char* AP_PASSWORD = "zakkal0306";

// ===== PIN CONFIGURATION =====
// EXACT COPY from RGB firmware that WORKS!
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX CONFIGURATION =====
// EXACT COPY from RGB firmware that WORKS!
#define TOTAL_CHANNELS 270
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
unsigned long showStartTime = 0;

// ===== PUMP CHOREOGRAPHY STATE =====
enum CoreoPhase {
  BUILD_UP,      // Ch 1→270, one by one
  HOLD_UP,       // All ON for 8 seconds
  BUILD_DOWN,    // Ch 270→1, one by one
  HOLD_DOWN      // All ON for 8 seconds
};

CoreoPhase currentPhase = BUILD_UP;
int currentChannel = 1;        // Current channel being added
unsigned long lastStepTime = 0;
unsigned long phaseStartTime = 0;

const int stepInterval = 200;  // 200ms per channel (adjustable!)
const int holdDuration = 8000; // 8 seconds hold

// ===== DMX TASK =====
void dmxTaskFunction(void* p) {
  while (true) {
    if (dmxEnabled) {
      dmx_write(dmxPort, dmxData, 513);
      dmx_send(dmxPort, 513);
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    }
    vTaskDelay(1);
  }
}

// ===== PUMP CHOREOGRAPHY ENGINE =====
void updatePumpChoreography() {
  if (!isPlaying) return;
  
  unsigned long now = millis();
  
  switch (currentPhase) {
    case BUILD_UP:
      // Add one channel at a time (1→270)
      if (now - lastStepTime >= stepInterval) {
        lastStepTime = now;
        
        // Turn ON current channel (previous ones stay ON!)
        dmxData[currentChannel] = 255;
        
        // Debug: Show first 10, then every 10th, then last 10
        if (currentChannel <= 10 || currentChannel >= 261 || currentChannel % 10 == 0) {
          Serial.printf("BUILD UP: Ch %d ON (DMX[%d]=255)\n", currentChannel, currentChannel);
        }
        
        // Move to next channel
        currentChannel++;
        
        // Check if build up complete
        if (currentChannel > TOTAL_CHANNELS) {
          Serial.println("\n🎉 BUILD UP COMPLETE → HOLD 8s");
          currentPhase = HOLD_UP;
          phaseStartTime = now;
        }
      }
      break;
      
    case HOLD_UP:
      // Hold all ON for 8 seconds
      if (now - phaseStartTime >= holdDuration) {
        Serial.println("💡 HOLD UP COMPLETE → TURNING OFF");
        
        // Turn OFF all
        for (int i=1; i<=TOTAL_CHANNELS; i++) {
          dmxData[i] = 0;
        }
        
        // Switch to BUILD DOWN
        currentPhase = BUILD_DOWN;
        currentChannel = TOTAL_CHANNELS; // Start from 270
        lastStepTime = now;
      }
      break;
      
    case BUILD_DOWN:
      // Add one channel at a time (270→1)
      if (now - lastStepTime >= stepInterval) {
        lastStepTime = now;
        
        // Turn ON current channel (previous ones stay ON!)
        dmxData[currentChannel] = 255;
        
        Serial.printf("BUILD DOWN: Ch %d ON\n", currentChannel);
        
        // Move to previous channel
        currentChannel--;
        
        // Check if build down complete
        if (currentChannel < 1) {
          Serial.println("🎉 BUILD DOWN COMPLETE → HOLD");
          currentPhase = HOLD_DOWN;
          phaseStartTime = now;
        }
      }
      break;
      
    case HOLD_DOWN:
      // Hold all ON for 8 seconds
      if (now - phaseStartTime >= holdDuration) {
        Serial.println("💡 HOLD DOWN COMPLETE → TURNING OFF → REPEAT");
        
        // Turn OFF all
        for (int i=1; i<=TOTAL_CHANNELS; i++) {
          dmxData[i] = 0;
        }
        
        // Reset to BUILD UP
        currentPhase = BUILD_UP;
        currentChannel = 1;
        lastStepTime = now;
      }
      break;
  }
}

// ===== SHOW CONTROL =====
void startShow() {
  if (isPlaying) {
    Serial.println("⚠️ Already playing!");
    return;
  }
  
  Serial.println("========================================");
  Serial.println("🎬 PUMP COREO START");
  Serial.println("========================================");
  
  isPlaying = true;
  showStartTime = millis();
  lastStepTime = millis();
  phaseStartTime = millis();
  
  // Reset state
  currentPhase = BUILD_UP;
  currentChannel = 1;
  
  Serial.printf("Phase: BUILD_UP\n");
  Serial.printf("Starting Channel: %d\n", currentChannel);
  Serial.printf("Step Interval: %dms\n", stepInterval);
  
  // Clear all DMX
  for (int i=1; i<=512; i++) dmxData[i] = 0;
  Serial.println("✅ DMX data cleared");
  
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
  
  Serial.println("========================================");
  Serial.println("⏳ Waiting for first channel...");
  Serial.println("========================================\n");
}

void stopShow() {
  if (!isPlaying) return;
  
  Serial.println("⏹️ PUMP COREO STOP");
  isPlaying = false;
  
  if (dfPlayerReady) dfPlayer.pause();
  
  // Turn OFF all
  for (int i=1; i<=512; i++) dmxData[i] = 0;
  dmxEnabled = false;
  
  // Reset state
  currentPhase = BUILD_UP;
  currentChannel = 1;
}

// ===== WEB HANDLERS =====
void handleRoot() {
  String h = R"(<!DOCTYPE html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>PUMP Choreography</title><style>body{font-family:Arial;text-align:center;background:#1a1a2e;color:#fff;padding:20px}.btn{display:inline-block;padding:20px 40px;margin:10px;font-size:20px;border:none;border-radius:8px;cursor:pointer}.start{background:#27ae60}.test{background:#f39c12}.stop{background:#e74c3c}h1{color:#0f3460}.info{background:#2c3e50;padding:15px;border-radius:8px;margin:20px auto;max-width:600px}.info div{margin:8px 0;font-size:14px}</style></head><body><h1>💧 PUMP CHOREOGRAPHY TEST</h1><div class='info'><div><strong>Pattern:</strong> Build Up → Hold (8s) → Build Down → Hold (8s) → Repeat</div><div><strong>Speed:</strong> 200ms per channel</div><div><strong>Channels:</strong> 270 pumps</div><div><strong>Build Time:</strong> 54 seconds (270 × 200ms)</div></div><button class='btn start' onclick="location.href='/start'">▶️ START SHOW</button><br><button class='btn test' onclick="location.href='/test'">🧪 TEST (Ch 1-10)</button><br><button class='btn stop' onclick="location.href='/stop'">⏹️ STOP</button></body></html>)";
  server.send(200, "text/html", h);
}

void handleStart() { 
  Serial.println("\n📡 Web request: /start received");
  startShow(); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Pump Coreo Started"); 
  Serial.println("📡 Response sent to browser\n");
}

void handleTest() {
  Serial.println("\n🧪 TEST MODE: Turn ON Ch 1-10");
  
  // Clear all
  for (int i=1; i<=512; i++) dmxData[i] = 0;
  
  // Turn ON first 10 channels
  for (int i=1; i<=10; i++) {
    dmxData[i] = 255;
    Serial.printf("  Ch %d = 255\n", i);
  }
  
  dmxEnabled = true;
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Test: Ch 1-10 ON");
  Serial.println("✅ Test applied!\n");
}

void handleStop() { 
  stopShow(); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Pump Coreo Stopped"); 
}

void handleStatus() {
  String phaseStr = (currentPhase == BUILD_UP) ? "BUILD_UP" :
                    (currentPhase == HOLD_UP) ? "HOLD_UP" :
                    (currentPhase == BUILD_DOWN) ? "BUILD_DOWN" : "HOLD_DOWN";
  
  String json = "{";
  json += "\"playing\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\"phase\":\"" + phaseStr + "\",";
  json += "\"channel\":" + String(currentChannel);
  json += "}";
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Content-Type", "application/json");
  server.send(200, "application/json", json);
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("========================================");
  Serial.println("💧 PUMP CHOREOGRAPHY SYSTEM");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // DMX - EXACT COPY from RGB firmware!
  Serial.println("📡 DMX init...");
  memset(dmxData, 0, sizeof(dmxData));
  dmx_config_t cfg = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &cfg, 0)) {
    Serial.println("❌ DMX failed!");
    while(1) { digitalWrite(LED_STATUS, (millis()/200)%2); delay(100); }
  }
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✅ DMX on DMX_NUM_1!");
  
  // Start with DMX DISABLED (will enable when show starts)
  dmxEnabled = false;
  Serial.println("⏸️  DMX output: DISABLED (waiting for start)");
  
  xTaskCreatePinnedToCore(dmxTaskFunction, "DMX", 4096, NULL, 1, &dmxTask, 0);
  Serial.println("✅ DMX task Core 0");
  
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
  server.on("/test", handleTest);  // TEST ENDPOINT!
  server.on("/stop", handleStop);
  server.on("/status", handleStatus);
  server.begin();
  Serial.println("✅ Web ready!");
  
  Serial.println("========================================");
  Serial.println("🚀 READY!");
  Serial.println("💧 Pattern: Build Up → Hold → Build Down → Hold");
  Serial.println("⏱️  Speed: 200ms per channel");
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
      if (!isPlaying) startShow();
      else stopShow();
    }
  }
  lastBtn = btn;
  
  // Update pump choreography
  updatePumpChoreography();
  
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
