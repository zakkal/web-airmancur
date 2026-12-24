/*
 * STANDALONE FOUNTAIN - Based on WORKING MQTT Code
 * Uses esp_dmx library (PROVEN TO WORK!)
 * 
 * Show 1: Wave chase (Ch1→30, all off, Ch30→1, repeat)
 * Show 2: Music synchronized (77 steps, 3:35)
 * 
 * Commands: 1=Show1, 2=Show2, s=Stop, +=Volume up, -=Volume down
 */

#include <DFRobotDFPlayerMini.h>
#include <esp_dmx.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 25  // Back to 25/26 (original that worked)
#define DFPLAYER_TX_PIN 26  // Back to 25/26 (original that worked)

// ===== DMX (Same as MQTT version - WORKING!) =====
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];
bool dmxEnabled = false;

#define TOTAL_DMX_CHANNELS 30  // 30 pumps × 1 channel each (PUMP MODE)

// ===== DFPLAYER =====
HardwareSerial DFPlayerSerial(1);  // Changed from Serial2 to Serial1 (GPIO 18/19)
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== SHOW STATE =====
int currentShow = 0;
bool isPlaying = false;
unsigned long showStartTime = 0;
const unsigned long showDuration = 215000;  // 3:35

// ===== SHOW 1: WAVE =====
int currentChannel = 1;
int waveDirection = 1;
unsigned long lastWaveStep = 0;
const int waveDelay = 100;
bool waveAllOff = false;

// ===== SHOW 2: SYNC =====
struct SyncStep {
  unsigned long time;
  int channelStart;
  int channelCount;
  uint8_t speed;
  const char* note;
};

SyncStep syncShow[] = {
  {0,     1,  3,  80,  "Intro: soft"},
  {3000,  4,  3,  90,  "Intro: gentle"},
  {6000,  7,  3,  100, "Intro: building"},
  {9000,  10, 3,  110, "Intro: preparing"},
  {12000, 13, 3,  120, "Intro: rising"},
  {15000, 16, 3,  130, "Intro: building"},
  {18000, 19, 3,  140, "Intro: almost ready"},
  {21000, 22, 3,  150, "Intro: get ready"},
  {24000, 25, 3,  160, "Intro: approaching"},
  {27000, 28, 3,  170, "Intro: build up"},
  
  {30000, 1,  5,  180, "Build: speed up"},
  {33000, 6,  5,  190, "Build: faster"},
  {36000, 11, 5,  200, "Build: even faster"},
  {39000, 16, 5,  210, "Build: intense"},
  {42000, 21, 5,  220, "Build: almost peak"},
  {45000, 1,  10, 230, "Build: prepare drop"},
  {48000, 11, 10, 240, "Build: BIG"},
  {51000, 1,  15, 245, "Build: HUGE"},
  {54000, 1,  20, 250, "Build: MASSIVE"},
  {57000, 1,  30, 255, "Build: ALL READY!"},
  
  {60000, 1,  30, 255, "🔥 DROP 1: MAX!"},
  {62000, 1,  15, 255, "Drop: alternate"},
  {64000, 16, 15, 255, "Drop: alternate"},
  {66000, 1,  30, 255, "Drop: ALL MAX!"},
  {68000, 1,  10, 255, "Drop: wave"},
  {70000, 11, 10, 255, "Drop: wave"},
  {72000, 21, 10, 255, "Drop: wave"},
  {74000, 1,  30, 255, "Drop: FULL!"},
  {76000, 1,  15, 240, "Drop: decrease"},
  {78000, 16, 15, 240, "Drop: decrease"},
  {80000, 1,  30, 230, "Drop: preparing"},
  {82000, 1,  20, 220, "Drop: slowing"},
  {84000, 1,  15, 200, "Drop: slowing"},
  {86000, 1,  10, 180, "Drop: transition"},
  {88000, 1,  5,  150, "Drop: breakdown"},
  
  {90000, 1,  3,  100, "Breakdown: soft"},
  {93000, 4,  3,  110, "Breakdown: gentle"},
  {96000, 7,  3,  100, "Breakdown: calm"},
  {99000, 10, 3,  90,  "Breakdown: calm"},
  {102000, 13, 3, 100, "Breakdown: minimal"},
  {105000, 16, 3, 110, "Breakdown: soft"},
  {108000, 19, 3, 100, "Breakdown: calm"},
  {111000, 22, 3, 90,  "Breakdown: soft"},
  {114000, 25, 3, 100, "Breakdown: preparing"},
  {117000, 28, 3, 110, "Breakdown: rising"},
  
  {120000, 1,  5,  150, "Build 2: start"},
  {123000, 6,  5,  170, "Build 2: rising"},
  {126000, 11, 5,  190, "Build 2: faster"},
  {129000, 16, 5,  200, "Build 2: speed up"},
  {132000, 21, 5,  210, "Build 2: intense"},
  {135000, 1,  10, 220, "Build 2: BIG"},
  {138000, 11, 10, 230, "Build 2: BIGGER"},
  {141000, 1,  15, 240, "Build 2: HUGE"},
  {144000, 1,  20, 250, "Build 2: MASSIVE"},
  {147000, 1,  30, 255, "Build 2: DROP!"},
  
  {150000, 1,  30, 255, "🔥 DROP 2: MAX!"},
  {152000, 1,  30, 255, "Drop 2: FULL!"},
  {154000, 1,  15, 255, "Drop 2: alternate"},
  {156000, 16, 15, 255, "Drop 2: alternate"},
  {158000, 1,  30, 255, "Drop 2: ALL MAX!"},
  {160000, 1,  30, 255, "Drop 2: SUSTAINED!"},
  {162000, 1,  20, 250, "Drop 2: pattern"},
  {164000, 11, 10, 255, "Drop 2: wave"},
  {166000, 21, 10, 255, "Drop 2: wave"},
  {168000, 1,  30, 255, "Drop 2: BURST!"},
  {170000, 1,  30, 240, "Drop 2: fade"},
  {172000, 1,  25, 230, "Drop 2: fading"},
  {174000, 1,  20, 220, "Drop 2: slowing"},
  {176000, 1,  15, 200, "Drop 2: outro"},
  {178000, 1,  10, 180, "Drop 2: transition"},
  
  {180000, 1,  10, 150, "Outro: slow"},
  {183000, 11, 10, 140, "Outro: gentle"},
  {186000, 21, 10, 130, "Outro: softer"},
  {189000, 1,  15, 120, "Outro: calm"},
  {192000, 1,  10, 100, "Outro: soft"},
  {195000, 1,  8,  80,  "Outro: fading"},
  {198000, 1,  6,  60,  "Outro: almost done"},
  {201000, 1,  5,  40,  "Outro: final"},
  {204000, 1,  3,  30,  "Outro: ending"},
  {207000, 1,  2,  20,  "Outro: last"},
  {210000, 1,  1,  10,  "Outro: final pump"},
  {213000, 1,  1,  5,   "Outro: fade"},
  {215000, 1,  30, 0,   "END"}
};

const int syncShowSteps = sizeof(syncShow) / sizeof(SyncStep);
int currentSyncStep = 0;

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN - WORKING VERSION");
  Serial.println("========================================");
  Serial.println("Based on MQTT code (esp_dmx library)");
  Serial.println();
  
  pinMode(LED_STATUS, OUTPUT);
  
  // TRY: Setup DFPlayer FIRST (before DMX)
  setupDFPlayer();
  delay(2000);
  
  // Then setup DMX
  setupDMX();
  
  Serial.println("========================================");
  Serial.println("✓ READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Show 1 (wave)");
  Serial.println("  2 = Show 2 (sync)");
  Serial.println("  s = Stop");
  Serial.println("  + = Volume up");
  Serial.println("  - = Volume down");
  Serial.println("========================================\n");
}

// ===== MAIN LOOP =====
void loop() {
  // Check commands
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    Serial.printf("\n> Command: %c\n", cmd);
    
    if (cmd == '1' && !isPlaying) {
      startShow1();
    } else if (cmd == '2' && !isPlaying) {
      startShow2();
    } else if ((cmd == 's' || cmd == 'S') && isPlaying) {
      stopShow();
    } else if (cmd == '+' && dfPlayerReady) {
      currentVolume++;
      if (currentVolume > 30) currentVolume = 30;
      dfPlayer.volume(currentVolume);
      Serial.printf("🔊 Volume: %d/30\n", currentVolume);
    } else if (cmd == '-' && dfPlayerReady) {
      currentVolume--;
      if (currentVolume < 0) currentVolume = 0;
      dfPlayer.volume(currentVolume);
      Serial.printf("🔉 Volume: %d/30\n", currentVolume);
    }
  }
  
  // Update show
  if (isPlaying) {
    unsigned long elapsed = millis() - showStartTime;
    
    if (elapsed >= showDuration) {
      stopShow();
      Serial.printf("\n✅ Show %d completed!\n\n", currentShow);
    } else {
      if (currentShow == 1) {
        updateShow1();
      } else if (currentShow == 2) {
        updateShow2();
      }
      
      digitalWrite(LED_STATUS, (millis() / 500) % 2);
    }
  }
  
  // Send DMX continuously (like MQTT version - CRITICAL!)
  updateDMX();
  
  if (dfPlayerReady && dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    if (type == DFPlayerPlayFinished) {
      Serial.println("🎵 Music finished");
    }
  }
  
  delay(10);
}

// ===== SETUP DMX (Same as MQTT - WORKING!) =====
void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d, RX: GPIO %d\n", DMX_TX_PIN, DMX_RX_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX Failed!");
    dmxEnabled = false;
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  dmxEnabled = true;
  
  Serial.println("✓ DMX Ready");
  Serial.println();
}

// ===== SETUP DFPLAYER =====
void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer Failed!");
    Serial.println("   Check wiring:");
    Serial.printf("   RX → GPIO %d\n", DFPLAYER_RX_PIN);
    Serial.printf("   TX → GPIO %d\n", DFPLAYER_TX_PIN);
    Serial.println("   VCC → 5V, GND → GND");
    Serial.println("   Will continue DMX only\n");
    dfPlayerReady = false;
    return;
  }
  
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  
  Serial.println("✓ DFPlayer Ready");
  Serial.printf("  Volume: %d/30\n", currentVolume);
  Serial.println();
  
  delay(1000);
}

// ===== START SHOW 1 =====
void startShow1() {
  Serial.println("\n▶️ STARTING SHOW 1 - WAVE!");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3");
  }
  
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  currentChannel = 1;
  waveDirection = 1;
  lastWaveStep = 0;
  waveAllOff = false;
  
  Serial.println("💃 Wave: Ch1→30, OFF, Ch30→1, loop");
  Serial.println("========================================\n");
  digitalWrite(LED_STATUS, HIGH);
}

// ===== START SHOW 2 =====
void startShow2() {
  Serial.println("\n▶️ STARTING SHOW 2 - MUSIC SYNC!");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3");
  }
  
  isPlaying = true;
  currentShow = 2;
  showStartTime = millis();
  currentSyncStep = 0;
  
  Serial.printf("💃 Synchronized: %d steps, 3:35\n", syncShowSteps);
  Serial.println("========================================\n");
  digitalWrite(LED_STATUS, HIGH);
}

// ===== STOP SHOW =====
void stopShow() {
  Serial.printf("\n⏹️ STOP (Show %d)\n", currentShow);
  
  if (dfPlayerReady) {
    dfPlayer.pause();
  }
  
  isPlaying = false;
  currentShow = 0;
  currentChannel = 1;
  waveDirection = 1;
  waveAllOff = false;
  currentSyncStep = 0;
  
  memset(dmxData, 0, sizeof(dmxData));
  updateDMX();
  
  digitalWrite(LED_STATUS, LOW);
  Serial.println("All off\n");
}

// ===== UPDATE SHOW 1 (WAVE) =====
void updateShow1() {
  unsigned long now = millis();
  
  if (now - lastWaveStep < waveDelay) {
    return;
  }
  
  lastWaveStep = now;
  
  if (waveAllOff) {
    // All off - single channel mode (30 pumps = DMX 1-30)
    for (int ch = 1; ch <= 30; ch++) {
      dmxData[ch] = 0;
    }
    
    Serial.println(">>> ALL OFF");
    
    if (waveDirection == 1) {
      waveDirection = -1;
      currentChannel = 30;
      Serial.println(">>> REVERSE (30→1)");
    } else {
      waveDirection = 1;
      currentChannel = 1;
      Serial.println(">>> FORWARD (1→30)");
    }
    
    waveAllOff = false;
    return;
  }
  
  // Clear all first
  for (int ch = 1; ch <= 30; ch++) {
    dmxData[ch] = 0;
  }
  
  // Set current channel (PUMP MODE: 1 DMX channel = 1 pump speed)
  dmxData[currentChannel] = 255;
  
  Serial.printf("[%lu ms] Wave: Pump %d → DMX %d = 255 (%s)\n", 
                now - showStartTime,
                currentChannel,
                currentChannel,
                (waveDirection == 1) ? "FORWARD" : "REVERSE");
  
  currentChannel += waveDirection;
  
  if (waveDirection == 1 && currentChannel > 30) {
    Serial.println(">>> FORWARD complete!");
    waveAllOff = true;
  } 
  else if (waveDirection == -1 && currentChannel < 1) {
    Serial.println(">>> REVERSE complete!");
    waveAllOff = true;
  }
}

// ===== UPDATE SHOW 2 (SYNC) =====
void updateShow2() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentSyncStep < syncShowSteps && syncShow[currentSyncStep].time <= elapsed) {
    SyncStep* s = &syncShow[currentSyncStep];
    
    // Clear all DMX first (single channel mode)
    for (int i = 1; i <= 30; i++) {
      dmxData[i] = 0;
    }
    
    // Set DMX channels (PUMP MODE: 1 DMX channel = 1 pump speed)
    for (int i = 0; i < s->channelCount; i++) {
      int pumpNum = s->channelStart + i;
      if (pumpNum >= 1 && pumpNum <= 30) {
        dmxData[pumpNum] = s->speed;  // Direct DMX = pump speed
      }
    }
    
    Serial.printf("[%lu ms] %s | Pump %d-%d = %d (PUMP MODE)\n", 
                  elapsed, 
                  s->note,
                  s->channelStart,
                  s->channelStart + s->channelCount - 1,
                  s->speed);
    
    currentSyncStep++;
  }
}

// ===== UPDATE DMX (Same as MQTT - WORKING!) =====
void updateDMX() {
  if (!dmxEnabled) return;
  
  // Send DMX packet (same as MQTT version)
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  // Debug output every 1 second
  static unsigned long lastDebug = 0;
  if (millis() - lastDebug > 1000) {
    lastDebug = millis();
    
    bool anyActive = false;
    Serial.print("DMX [1-30 PUMP mode]: ");
    for (int i = 1; i <= 30; i++) {
      if (dmxData[i] > 0) {
        Serial.printf("DMX%d=%d ", i, dmxData[i]);
        anyActive = true;
      }
    }
    if (!anyActive) {
      Serial.print("(all off)");
    }
    Serial.println();
  }
}
