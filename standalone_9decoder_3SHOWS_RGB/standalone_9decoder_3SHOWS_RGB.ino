/*
 * ========================================
 * MONAS 9 DECODER - 3 SHOWS - RGB COLOR CHOREOGRAPHY
 * ========================================
 * Hardware: 90 RGB LEDs (270 DMX Channels)
 * - LED 1,4,7,10... = Group A = RED 🔴
 * - LED 2,5,8,11... = Group B = GREEN 🟢
 * - LED 3,6,9,12... = Group C = BLUE 🔵
 * 
 * Choreography: Slow random sparkle + smooth color transitions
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
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX CONFIGURATION =====
#define TOTAL_CHANNELS 270
#define TOTAL_RGB_LEDS 90  // 270 channels / 3 = 90 RGB LEDs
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

// ===== RGB LED GROUPS (90 LEDs total) =====
int groupA_LEDs[30];  // LED 1,4,7,10... (30 LEDs)
int groupB_LEDs[30];  // LED 2,5,8,11... (30 LEDs)
int groupC_LEDs[30];  // LED 3,6,9,12... (30 LEDs)

// ===== COLOR CHOREOGRAPHY STATE =====
int currentColorPhase = 0;  // 0=A solo, 1=C solo, 2=B solo, 3=A+C duo, 4=C+B duo, 5=A+B duo
unsigned long lastPhaseChange = 0;
unsigned long lastSparkleUpdate = 0;
const int phaseDuration = 2000;      // 2 detik per phase
const int sparkleInterval = 400;     // 400ms per update (LAMBAT!)
const int sparkleDensity = 28;       // 28 LEDs nyala per group (dari 30) - HAMPIR SEMUA!

// Colors (RGB values)
struct Color {
  byte r, g, b;
};
Color RED = {255, 0, 0};
Color GREEN = {0, 255, 0};
Color BLUE = {0, 0, 255};
Color OFF = {0, 0, 0};

// Show durations (seconds)
const int show1Duration = 191;  // 3:11
const int show2Duration = 189;  // 3:09
const int show3Duration = 165;  // 2:45

// ===== BUILD RGB LED GROUP MAPPING =====
void buildRGBGroupMapping() {
  int aIdx=0, bIdx=0, cIdx=0;
  
  for (int led = 1; led <= TOTAL_RGB_LEDS; led++) {
    int grp = ((led-1) % 3);
    if (grp == 0) groupA_LEDs[aIdx++] = led;      // LED 1,4,7...
    else if (grp == 1) groupB_LEDs[bIdx++] = led; // LED 2,5,8...
    else groupC_LEDs[cIdx++] = led;               // LED 3,6,9...
  }
  
  Serial.printf("✅ RGB Groups: A=%d, B=%d, C=%d LEDs\n", aIdx, bIdx, cIdx);
}

// ===== SET RGB LED COLOR =====
void setLEDColor(int ledNumber, Color color) {
  // ledNumber: 1-90
  // DMX channels: LED 1 = Ch 1,2,3 (R,G,B)
  int baseChannel = (ledNumber - 1) * 3 + 1;
  dmxData[baseChannel]     = color.r;  // Red
  dmxData[baseChannel + 1] = color.g;  // Green
  dmxData[baseChannel + 2] = color.b;  // Blue
}

// ===== SET RGB LED COLOR WITH BRIGHTNESS =====
void setLEDColorBrightness(int ledNumber, Color color, byte brightness) {
  int baseChannel = (ledNumber - 1) * 3 + 1;
  dmxData[baseChannel]     = (color.r * brightness) / 255;
  dmxData[baseChannel + 1] = (color.g * brightness) / 255;
  dmxData[baseChannel + 2] = (color.b * brightness) / 255;
}

// ===== CLEAR ALL LEDS =====
void clearAllLEDs() {
  for (int i=1; i<=512; i++) dmxData[i] = 0;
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

// ===== RGB COLOR CHOREOGRAPHY =====
void executeRGBChoreography() {
  unsigned long now = millis();
  
  // Phase switching (2 seconds per phase)
  if (now - lastPhaseChange >= phaseDuration) {
    lastPhaseChange = now;
    lastSparkleUpdate = now;
    currentColorPhase = (currentColorPhase + 1) % 6;
    Serial.printf("🎨 Phase %d\n", currentColorPhase);
  }
  
  // Sparkle update (400ms - LAMBAT!)
  if (now - lastSparkleUpdate >= sparkleInterval) {
    lastSparkleUpdate = now;
    
    clearAllLEDs();
    
    // Determine which groups are active and their colors/brightness
    switch (currentColorPhase) {
      case 0:  // Group A SOLO - RED 🔴
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColor(groupA_LEDs[randomIdx], RED);
        }
        break;
        
      case 1:  // Group C SOLO - BLUE 🔵
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColor(groupC_LEDs[randomIdx], BLUE);
        }
        break;
        
      case 2:  // Group B SOLO - GREEN 🟢
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColor(groupB_LEDs[randomIdx], GREEN);
        }
        break;
        
      case 3:  // Group A + C DUO - RED + BLUE (mixed) 🔴🔵
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColorBrightness(groupA_LEDs[randomIdx], RED, 128);  // 50% red
        }
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColorBrightness(groupC_LEDs[randomIdx], BLUE, 128); // 50% blue
        }
        break;
        
      case 4:  // Group C + B DUO - BLUE + GREEN (mixed) 🔵🟢
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColorBrightness(groupC_LEDs[randomIdx], BLUE, 128);  // 50% blue
        }
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColorBrightness(groupB_LEDs[randomIdx], GREEN, 128); // 50% green
        }
        break;
        
      case 5:  // Group A + B DUO - RED + GREEN (mixed) 🔴🟢
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColorBrightness(groupA_LEDs[randomIdx], RED, 128);    // 50% red
        }
        for (int i = 0; i < sparkleDensity; i++) {
          int randomIdx = random(0, 30);
          setLEDColorBrightness(groupB_LEDs[randomIdx], GREEN, 128);  // 50% green
        }
        break;
    }
  }
}

// ===== SHOW UPDATE =====
void updateShow() {
  if (!isPlaying) return;
  
  // Execute RGB choreography
  executeRGBChoreography();
  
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
  lastPhaseChange = millis();
  lastSparkleUpdate = millis();
  currentColorPhase = 0;
  
  clearAllLEDs();
  dmxEnabled = true;
  
  // DFPlayer: Stop dulu, delay, baru play
  if (dfPlayerReady) {
    dfPlayer.stop();
    delay(100);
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
  
  // Clear semua dulu
  clearAllLEDs();
  
  // Set Group C REDUP BIRU (ambient light)
  Color dimBlue = {0, 0, 50};  // Blue redup (R=0, G=0, B=50)
  for (int i = 0; i < 30; i++) {
    setLEDColor(groupC_LEDs[i], dimBlue);
  }
  
  // Keep DMX active untuk ambient light
  dmxEnabled = true;
  Serial.println("💡 Ambient: Group C dim blue");
}

// ===== WEB HANDLERS =====
void handleRoot() {
  String h = R"(<!DOCTYPE html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>MONAS RGB Control</title><style>body{font-family:Arial;text-align:center;background:#1a1a2e;color:#fff;padding:20px}.status{padding:15px;margin:20px auto;max-width:400px;border-radius:8px;font-size:18px;font-weight:bold}.playing{background:#27ae60;animation:pulse 2s infinite}.idle{background:#555}.btn{display:inline-block;padding:20px 40px;margin:10px;font-size:20px;border:none;border-radius:8px;cursor:pointer;position:relative}.btn.active::after{content:'▶ PLAYING';position:absolute;top:5px;right:5px;font-size:12px;background:#ff0;color:#000;padding:3px 8px;border-radius:4px;animation:blink 1s infinite}.show1{background:#27ae60}.show2{background:#3498db}.show3{background:#9b59b6}.stop{background:#e74c3c}.vol{background:#95a5a6}h1{color:#0f3460}@keyframes pulse{0%,100%{opacity:1}50%{opacity:0.7}}@keyframes blink{0%,100%{opacity:1}50%{opacity:0.5}}</style><script>setInterval(async()=>{try{const r=await fetch('/status');const d=await r.json();document.getElementById('status').className=d.playing?'status playing':'status idle';document.getElementById('statusText').textContent=d.playing?`🎬 Show ${d.show} Playing`:'⏸️ Idle - Ambient Light';document.querySelectorAll('.btn').forEach(b=>b.classList.remove('active'));if(d.playing&&d.show>0)document.getElementById('show'+d.show).classList.add('active');}catch(e){}},1000);</script></head><body><h1>🏛️ MONAS RGB CHOREOGRAPHY</h1><div id='status' class='status idle'><span id='statusText'>⏸️ Idle - Ambient Light</span></div><p>Slow sparkle + Color transitions 🎨</p><button id='show1' class='btn show1' onclick="location.href='/start1'">🔵 Show 1<br>TANAH AIRKU (3:11)</button><br><button id='show2' class='btn show2' onclick="location.href='/start2'">🔵 Show 2<br>BUNGONG JEUMPA (3:09)</button><br><button id='show3' class='btn show3' onclick="location.href='/start3'">🔵 Show 3<br>RASA SAYANGE (2:45)</button><br><br><button class='btn stop' onclick="location.href='/stop'">⏹️ STOP</button><br><button class='btn vol' onclick="location.href='/vol-'">🔉 -</button><button class='btn vol' onclick="location.href='/vol+'">🔊 +</button></body></html>)";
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
  server.send(200, "text/plain", "Stopped - Ambient light ON"); 
}

void handleStatus() {
  String json = "{";
  json += "\"playing\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\"show\":" + String(currentShow) + ",";
  json += "\"phase\":" + String(currentColorPhase);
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
  Serial.println("🏛️ MONAS RGB CHOREOGRAPHY SYSTEM");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  buildRGBGroupMapping();
  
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
  server.on("/vol+", handleVolUp);
  server.on("/vol-", handleVolDown);
  server.begin();
  Serial.println("✅ Web ready!");
  
  Serial.println("========================================");
  Serial.println("🚀 READY!");
  Serial.println("🎨 RGB: Slow sparkle per group");
  Serial.println("Phase 0: 🔴 A solo (RED)");
  Serial.println("Phase 1: 🔵 C solo (BLUE)");
  Serial.println("Phase 2: 🟢 B solo (GREEN)");
  Serial.println("Phase 3: 🔴🔵 A+C duo (RED+BLUE)");
  Serial.println("Phase 4: 🔵🟢 C+B duo (BLUE+GREEN)");
  Serial.println("Phase 5: 🔴🟢 A+B duo (RED+GREEN)");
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
  
  // Update show choreography
  updateShow();
  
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
