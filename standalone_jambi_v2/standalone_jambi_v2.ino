/*
 * STANDALONE JAMBI FOUNTAIN V2
 * Based on 100% WORKING CODE (standalone_final_v2)
 * Modified for: 4 Decoders (120 channels, mirrored: Dec1=Dec3, Dec2=Dec4)
 * Show 1: 17:09 with audio 001.mp3
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX =====
#define TOTAL_DECODERS 4
#define CHANNELS_PER_DECODER 30
#define TOTAL_CHANNELS 120

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== DFPLAYER =====
HardwareSerial dfSerial(2);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 0;
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// Button
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// ===== SHOW DATA STRUCTURE =====
// 60 channels = 30 Grup A + 30 Grup B
// Will be mirrored: Dec1=Dec3 (Grup A), Dec2=Dec4 (Grup B)
struct ShowStep {
  unsigned long timestamp;
  byte channels[60];
};

// Forward declarations
extern const ShowStep show1Steps[] PROGMEM;
extern const int show1StepCount;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE JAMBI V2 (Based on Working Code)");
  Serial.println("4 Decoders, 120 Channels (Mirrored)");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Setup DMX first
  setupDMX();
  delay(2000);
  
  // Setup DFPlayer AFTER DMX stable
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Show 1 (001.mp3, 17:09)");
  Serial.println("  s = Stop");
  Serial.println("  BUTTON = Start/Stop Show 1");
  Serial.println("========================================\n");
}

void loop() {
  // Check button
  checkButton();
  
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    delay(10);
    
    if (cmd == 's' || cmd == 'S') {
      Serial.println("\n>>> STOP COMMAND <<<");
      stopShow();
      Serial.println(">>> STOPPED <<<\n");
    }
    else if (cmd == '1' && !isPlaying) {
      startShow1();
    }
    else if (isPlaying) {
      Serial.println(">>> Already playing! Use 's' to stop first <<<");
    }
  }
  
  if (isPlaying) {
    if (currentShow == 1) {
      updateShow1();
    }
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  delay(10);
}

// ===== EXACT COPY OF WORKING DMX SETUP =====
void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("  Total channels: %d\n", TOTAL_CHANNELS);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Failed!");
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  // Create DMX task on Core 0
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0  // Core 0
  );
  
  dmxEnabled = true;
  Serial.println("OK DMX Ready\n");
}

// ===== EXACT COPY OF WORKING DMX TASK =====
void dmxTaskFunction(void *parameter) {
  unsigned long lastMonitor = 0;
  
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet 5x for reliability (decoder processing time)
      for (int repeat = 0; repeat < 5; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(500);
      }
      
      // Monitor every 2 seconds
      if (millis() - lastMonitor >= 2000) {
        lastMonitor = millis();
        printDMXStatus();
      }
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(dfSerial, true, true)) {
    Serial.println("X DFPlayer Failed!");
    Serial.println("   Will continue with DMX only\n");
    dfPlayerReady = false;
    return;
  }
  
  delay(1000);
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  
  Serial.println("OK DFPlayer Ready\n");
}

void checkButton() {
  bool currentButtonState = digitalRead(BUTTON_PIN);
  
  if (currentButtonState != lastButtonState) {
    lastDebounceTime = millis();
  }
  
  if ((millis() - lastDebounceTime) > debounceDelay) {
    if (currentButtonState == LOW && lastButtonState == HIGH) {
      Serial.println("\n[BUTTON] Pressed!");
      
      if (isPlaying) {
        Serial.println("[BUTTON] Stopping show...\n");
        stopShow();
      } else {
        Serial.println("[BUTTON] Starting Show 1...\n");
        startShow1();
      }
    }
  }
  
  lastButtonState = currentButtonState;
}

void startShow1() {
  Serial.println("\n========================================");
  Serial.println("STARTING SHOW 1");
  Serial.println("Duration: 17:09 (1029 seconds)");
  Serial.println("========================================\n");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("Music: 001.mp3 (17:09)");
  }
  
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  currentStepIndex = 0;
  digitalWrite(LED_STATUS, HIGH);
}

void stopShow() {
  Serial.println("\n========================================");
  Serial.println("STOPPING ALL OPERATIONS");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
    Serial.println("OK Audio stopped");
  }
  
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  
  Serial.println("OK State reset");
  
  memset(dmxData, 0, sizeof(dmxData));
  Serial.println("OK DMX cleared (all channels OFF)");
  
  digitalWrite(LED_STATUS, LOW);
  Serial.println("OK LED off");
  
  Serial.println("========================================");
  Serial.println("STOPPED - Ready for new command");
  Serial.println("========================================\n");
}

void updateShow1() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentStepIndex < show1StepCount) {
    ShowStep step;
    memcpy_P(&step, &show1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // MIRRORING LOGIC (CRITICAL!)
      // Decoder 1 (Address 1, DMX 1-30) = Grup A (channels 0-29)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 1] = step.channels[i];
      }
      
      // Decoder 2 (Address 31, DMX 31-60) = Grup B (channels 30-59)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 31] = step.channels[i + 30];
      }
      
      // Decoder 3 (Address 61, DMX 61-90) = SAME AS Decoder 1 (Grup A)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 61] = step.channels[i];
      }
      
      // Decoder 4 (Address 91, DMX 91-120) = SAME AS Decoder 2 (Grup B)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 91] = step.channels[i + 30];
      }
      
      currentStepIndex++;
      
      // Extra delay (from working code)
      delay(5);
    } else {
      break;
    }
  }
  
  if (elapsed >= 1029000) {  // 17:09 = 1029s
    stopShow();
    Serial.println("\nShow 1 completed!\n");
  }
}

void printDMXStatus() {
  if (!isPlaying) return;
  
  Serial.print("[DMX] ");
  
  int activeCount = 0;
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    if (dmxData[i] > 0) activeCount++;
  }
  
  if (activeCount == 0) {
    Serial.println("All OFF");
    return;
  }
  
  Serial.printf("Active: %d/%d | Dec1-CH1=%d Dec2-CH1=%d Dec3-CH1=%d Dec4-CH1=%d\n", 
    activeCount, TOTAL_CHANNELS, dmxData[1], dmxData[31], dmxData[61], dmxData[91]);
}

// ===== SHOW 1 DATA (Small test - first 20 steps only) =====
const ShowStep show1Steps[] PROGMEM = {
  {0, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {11000, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {11500, {0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {12000, {0,255,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {12500, {0,255,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0}},
  {13000, {0,255,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,0,0,0,0}},
  {13500, {0,255,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,0,0,0,0}},
  {14000, {0,255,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,0,0,0,0}},
  {14500, {0,255,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,0,0,0,0}},
  {15000, {0,255,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,0,0,0,0}},
  {15500, {0,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,0,0,0,0}},
  {16000, {0,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,0,0,255,0}},
  {16500, {0,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,0,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,255,0,255,0}},
  {17000, {0,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,255,0,255,0}},
  {17500, {255,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,0,0,255,0,0,0,255,0,0,255,0,255,0}},
  {18000, {255,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,0,0,255,255,0,0,255,0,0,255,0,255,0}},
  {18500, {255,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,255,0,0,0,255,255,0,0,255,0,0,255,0,255,0}},
  {19000, {255,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,255,0,0,255,255,255,0,0,255,0,0,255,0,255,0}},
  {19500, {255,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,255,0,0,0,255,255,0,0,0,255,0,0,255,255,255,0,0,255,0,0,255,0,255,0}},
  {20000, {255,255,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,0,0,0,0,0,255,0,0,0,0,255,255,0,0,0,255,0,0,0,255,255,0,0,0,255,0,0,255,255,255,0,0,255,0,0,255,0,255,0}}
};

const int show1StepCount = sizeof(show1Steps) / sizeof(ShowStep);
