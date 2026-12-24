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
 * Web Endpoints:
 * - GET /start1 - Start Show 1 (TANAH AIRKU - 3:11)
 * - GET /start2 - Start Show 2 (BUNGONG JEUMPA - 3:09)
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

dmx_port_t dmxPort = DMX_NUM_1;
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

// ===== 3-GROUP CYCLING DATA =====
// Group 1: Channels 1,4,7,10,13... (90 channels)
// Group 2: Channels 2,5,8,11,14... (90 channels)  
// Group 3: Channels 3,6,9,12,15... (90 channels)
int group1[90];
int group2[90];
int group3[90];

// Show timings
unsigned long lastStepTime = 0;
int show1Interval = 150;  // ms
int show2Interval = 250;  // ms
int show3Interval = 200;  // ms
int show1TotalSteps = 1273;
int show2TotalSteps = 756;
int show3TotalSteps = 825;

// ===== BUTTON =====
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;


// ===== BUILD 3-GROUP CHANNEL MAPPING =====
void buildGroupMapping() {
  int g1_idx = 0, g2_idx = 0, g3_idx = 0;
  
  for (int ch = 1; ch <= TOTAL_CHANNELS; ch++) {
    int groupNum = ((ch - 1) % 3); // 0, 1, 2
    
    if (groupNum == 0) {
      group1[g1_idx++] = ch;
    } else if (groupNum == 1) {
      group2[g2_idx++] = ch;
    } else {
      group3[g3_idx++] = ch;
    }
  }
  
  Serial.println("✅ 3-Group mapping built:");
  Serial.println("   Group 1: 90 channels (1,4,7,10...)");
  Serial.println("   Group 2: 90 channels (2,5,8,11...)");
  Serial.println("   Group 3: 90 channels (3,6,9,12...)");
}

void setup() {
  Serial.begin(115200);
  Serial.println("\n\n========================================");
  Serial.println("🏛️ MONAS 9 DECODER SYSTEM");
  Serial.println("========================================");
  
  // LED Status
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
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
  
  Serial.println("✅ DMX initialized!");
  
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
  server.on("/start2", handleStart2);
  server.on("/start3", handleStart3);  // Show 2: BUNGONG JEUMPA
  server.on("/stop", handleStop);
  server.on("/vol+", handleVolUp);
  server.on("/vol-", handleVolDown);
  server.on("/status", handleStatus);
  
  server.begin();
  Serial.println("✅ Web server started!");
  
  Serial.println("========================================");
  Serial.println("🚀 SYSTEM READY!");
  Serial.printf("📊 Total Steps: %d\n", show1StepCount);
  Serial.printf("⏱️ Duration: 3:11 (ONE-SHOT)\n");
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
        startShow();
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
// === SHOW 3: RASA SAYANGE (2:45) ===
int show3CurrentStep = 0;
const int show3TotalSteps = 825;
const char* show3Name = "RASA SAYANGE";
const int show3Duration = 165; // seconds


