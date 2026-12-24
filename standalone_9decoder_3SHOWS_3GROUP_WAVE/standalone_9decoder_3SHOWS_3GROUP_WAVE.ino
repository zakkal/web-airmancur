/*
 * ========================================
 * MONAS 9 DECODER - 3 SHOWS - WAVE CHASE EFFECT
 * ========================================
 * Pattern: 3-Group with WAVE CHASE (running effect)
 * - Group 1: Ch 1,4,7,10... runs like wave (2 seconds)
 * - Group 2: Ch 2,5,8,11... runs like wave (2 seconds)
 * - Group 3: Ch 3,6,9,12... runs like wave (2 seconds)
 * 
 * WiFi: zakkal/zakkal0306
 * ESP32 IP: 192.168.43.51 (DHCP)
 * Web Control: http://192.168.43.51/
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
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX CONFIGURATION =====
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
int currentShow = 0;
unsigned long showStartTime = 0;

// ===== 3-GROUP DATA =====
int group1[90]; // Ch 1,4,7,10...
int group2[90]; // Ch 2,5,8,11...
int group3[90]; // Ch 3,6,9,12...

// ===== RANDOM SPARKLE TIMING =====
const int groupDuration = 2000;      // 2 detik per group
const int sparkleInterval = 100;     // Update setiap 100ms (cepet!)
const int sparkleCount = 25;         // 25 channel nyala per step (dari 90)

unsigned long lastGroupChange = 0;
unsigned long lastSparkleUpdate = 0;
int currentActiveGroup = 0;  // 0=group1, 1=group2, 2=group3

// Show durations (seconds)
const int show1Duration = 191;  // 3:11
const int show2Duration = 189;  // 3:09
const int show3Duration = 165;  // 2:45


void buildGroupMapping() {
  int g1=0, g2=0, g3=0;
  for (int ch = 1; ch <= TOTAL_CHANNELS; ch++) {
    int grp = ((ch-1) % 3);
    if (grp == 0) group1[g1++] = ch;
    else if (grp == 1) group2[g2++] = ch;
    else group3[g3++] = ch;
  }
  Serial.printf("✅ Groups: %d, %d, %d channels\n", g1, g2, g3);
}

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

// ===== RANDOM SPARKLE EFFECT (NGACAK!) =====
void executeSparkleGroup() {
  unsigned long now = millis();
  
  // Switch group setiap 2 detik
  if (now - lastGroupChange >= groupDuration) {
    lastGroupChange = now;
    lastSparkleUpdate = now; // Reset sparkle timer
    currentActiveGroup = (currentActiveGroup + 1) % 3;
    Serial.printf("🔄 Group %d active (sparkle)\n", currentActiveGroup + 1);
  }
  
  // Update sparkle setiap 100ms (cepet!)
  if (now - lastSparkleUpdate >= sparkleInterval) {
    lastSparkleUpdate = now;
    
    // Clear all DMX
    for (int i=1; i<=512; i++) dmxData[i] = 0;
    
    // Get active group array
    int* activeGroup;
    if (currentActiveGroup == 0) activeGroup = group1;
    else if (currentActiveGroup == 1) activeGroup = group2;
    else activeGroup = group3;
    
    // Random pilih channels untuk nyala (sparkle effect!)
    for (int i = 0; i < sparkleCount; i++) {
      int randomIndex = random(0, 90); // Random index 0-89
      int channel = activeGroup[randomIndex];
      dmxData[channel] = 255; // Nyala full!
    }
  }
}

// ===== SHOW UPDATE =====
void updateShow() {
  if (!isPlaying) return;
  
  // Execute random sparkle effect (ngacak!)
  executeSparkleGroup();
  
  // Check duration
  unsigned long elapsed = (millis() - showStartTime) / 1000;
  int duration = (currentShow==1) ? show1Duration : 
                 (currentShow==2) ? show2Duration : show3Duration;
  
  if (elapsed >= duration) {
    Serial.printf("🎉 Show %d done!\n", currentShow);
    stopShow();
  }
}

// ===== SHOW CONTROL =====
void startShow(int num=1) {
  if (isPlaying || num<1 || num>3) return;
  
  Serial.printf("🎬 Show %d start\n", num);
  isPlaying = true;
  currentShow = num;
  showStartTime = millis();
  lastGroupChange = millis();
  lastSparkleUpdate = millis();  // Reset sparkle timer
  currentActiveGroup = 0;
  
  for (int i=1; i<=512; i++) dmxData[i] = 0;
  dmxEnabled = true;
  
  // DFPlayer: Stop dulu, delay, baru play
  if (dfPlayerReady) {
    dfPlayer.stop();
    delay(100);  // Kasih jeda biar DFPlayer siap
    dfPlayer.play(num);
    Serial.printf("🎵 Playing track %d\n", num);
  }
}

void stopShow() {
  if (!isPlaying) return;
  
  Serial.printf("⏹️ Stop show %d\n", currentShow);
  isPlaying = false;
  currentShow = 0;
  
  if (dfPlayerReady) dfPlayer.pause();
  for (int i=1; i<=512; i++) dmxData[i] = 0;
  dmxEnabled = false;
}

// ===== WEB HANDLERS =====
void handleRoot() {
  String h = R"(<!DOCTYPE html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>MONAS Sparkle Control</title><style>body{font-family:Arial;text-align:center;background:#1a1a2e;color:#fff;padding:20px}.btn{display:inline-block;padding:20px 40px;margin:10px;font-size:20px;border:none;border-radius:8px;cursor:pointer}.show1{background:#27ae60}.show2{background:#3498db}.show3{background:#9b59b6}.stop{background:#e74c3c}.vol{background:#95a5a6}h1{color:#0f3460}</style></head><body><h1>🏛️ MONAS 3-GROUP SPARKLE</h1><p>2 detik per group | Random Ngacak!</p><button class='btn show1' onclick="location.href='/start1'">🔵 Show 1<br>TANAH AIRKU (3:11)</button><br><button class='btn show2' onclick="location.href='/start2'">🔵 Show 2<br>BUNGONG JEUMPA (3:09)</button><br><button class='btn show3' onclick="location.href='/start3'">🔵 Show 3<br>RASA SAYANGE (2:45)</button><br><br><button class='btn stop' onclick="location.href='/stop'">⏹️ STOP</button><br><button class='btn vol' onclick="location.href='/vol-'">🔉 -</button><button class='btn vol' onclick="location.href='/vol+'">🔊 +</button></body></html>)";
  server.send(200, "text/html", h);
}

void handleStart() { 
  startShow(1); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 1"); 
}

void handleStart1() { 
  startShow(1); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 1"); 
}

void handleStart2() { 
  startShow(2); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 2"); 
}

void handleStart3() { 
  startShow(3); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Show 3"); 
}

void handleStop() { 
  stopShow(); 
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "Stopped"); 
}

void handleStatus() {
  String json = "{";
  json += "\"playing\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\"show\":" + String(currentShow) + ",";
  json += "\"group\":" + String(currentActiveGroup + 1);
  json += "}";
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Content-Type", "application/json");
  server.send(200, "application/json", json);
}

void handleVolUp() {
  if (currentVolume < 30 && dfPlayerReady) {
    currentVolume++;
    dfPlayer.volume(currentVolume);
  }
  server.send(200, "text/plain", "Vol: " + String(currentVolume));
}

void handleVolDown() {
  if (currentVolume > 0 && dfPlayerReady) {
    currentVolume--;
    dfPlayer.volume(currentVolume);
  }
  server.send(200, "text/plain", "Vol: " + String(currentVolume));
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("========================================");
  Serial.println("🏛️ MONAS WAVE CHASE SYSTEM");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  buildGroupMapping();
  
  // DMX
  Serial.println("📡 DMX init...");
  memset(dmxData, 0, sizeof(dmxData));
  dmx_config_t cfg = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &cfg, 0)) {
    Serial.println("❌ DMX failed!");
    while(1) { digitalWrite(LED_STATUS, (millis()/200)%2); delay(100); }
  }
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✅ DMX on DMX_NUM_1!");
  
  dmxEnabled = true;
  xTaskCreatePinnedToCore(dmxTaskFunction, "DMX", 4096, NULL, 1, &dmxTask, 0);
  Serial.println("✅ DMX task Core 0");
  
  // DFPlayer
  Serial.println("🎵 DFPlayer...");
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  if (dfPlayer.begin(dfSerial)) {
    dfPlayerReady = true;
    delay(100);
    dfPlayer.volume(currentVolume);
    delay(50);
    dfPlayer.setTimeOut(500); // Set timeout 500ms
    delay(50);
    dfPlayer.disableLoop(); // Disable auto-loop!
    delay(50);
    dfPlayer.EQ(DFPLAYER_EQ_NORMAL); // Set EQ normal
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
  server.on("/status", handleStatus);  // ← MISSING ENDPOINT!
  server.on("/vol+", handleVolUp);
  server.on("/vol-", handleVolDown);
  server.begin();
  Serial.println("✅ Web ready!");
  
  Serial.println("========================================");
  Serial.println("🚀 READY!");
  Serial.println("✨ Sparkle: 2sec per group (random ngacak!)");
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
  
  // Update show wave
  updateShow();
  
  // LED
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
