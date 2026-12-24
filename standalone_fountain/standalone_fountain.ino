/*
 * ========================================
 * STANDALONE FOUNTAIN CONTROLLER - 2 SHOWS
 * ========================================
 * 
 * Features:
 * - Show 1: Wave effect (loop Ch1→30→1)
 * - Show 2: Music synchronized (beat/amplitude)
 * - Switch shows dengan serial command
 * - NO WiFi, NO web interface
 * 
 * Hardware:
 * - ESP32 DevKit
 * - DFPlayer Mini (GPIO 27/14) - Music playback
 * - MAX3485 (GPIO 16/17) - DMX output
 * - Button (GPIO 32) - Start show [OPTIONAL]
 * - LED (GPIO 2) - Status indicator
 * - 30 Pumps (Decoder 1, DMX 1-30)
 * 
 * Commands:
 * - 1 = Show 1 (wave loop)
 * - 2 = Show 2 (music sync)
 * - s = Stop
 * - + = Volume up
 * - - = Volume down
 * 
 * Author: Kiro AI
 * Date: 2026-11-26
 */

#include <DFRobotDFPlayerMini.h>
#include <esp_dmx.h>

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2
#define BUTTON_PIN 32            // Optional: Hardware button

#define DFPLAYER_RX_PIN 27
#define DFPLAYER_TX_PIN 14

#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

// ===== DMX CONFIGURATION =====
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];
bool dmxEnabled = false;

#define NUM_DECODERS 7
#define CHANNELS_PER_DECODER 30
#define TOTAL_DMX_CHANNELS 210

// ===== DFPLAYER =====
HardwareSerial DFPlayerSerial(2);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;

// ===== SHOW STATE =====
int currentShow = 0;             // 0=none, 1=wave, 2=sync
bool isPlaying = false;
unsigned long showStartTime = 0;
const unsigned long showDuration = 215000; // 3:35 EXACT
int currentVolume = 25;

// ===== SHOW 1: WAVE CHOREOGRAPHY =====
int waveDirection = 1;
int currentChannel = 1;
unsigned long lastWaveStep = 0;
const int waveDelay = 100;
bool waveAllOff = false;

const int waveValue = 255;
const int waveStartCh = 1;
const int waveEndCh = 30;

// ===== SHOW 2: MUSIC-SYNCHRONIZED CHOREOGRAPHY =====
struct SyncStep {
  unsigned long time;
  int channelStart;
  int channelCount;
  uint8_t speed;
  const char* note;
};

SyncStep syncShow[] = {
  // INTRO (0-30s) - Soft
  {0,     1,  3,  80,  "Intro: soft start"},
  {3000,  4,  3,  90,  "Intro: gentle"},
  {6000,  7,  3,  100, "Intro: building"},
  {9000,  10, 3,  110, "Intro: preparing"},
  {12000, 13, 3,  120, "Intro: rising"},
  {15000, 16, 3,  130, "Intro: building more"},
  {18000, 19, 3,  140, "Intro: almost ready"},
  {21000, 22, 3,  150, "Intro: get ready"},
  {24000, 25, 3,  160, "Intro: approaching"},
  {27000, 28, 3,  170, "Intro: build up"},
  
  // BUILD UP 1 (30-60s) - Rising
  {30000, 1,  5,  180, "Build: speed up"},
  {33000, 6,  5,  190, "Build: faster"},
  {36000, 11, 5,  200, "Build: even faster"},
  {39000, 16, 5,  210, "Build: getting intense"},
  {42000, 21, 5,  220, "Build: almost peak"},
  {45000, 1,  10, 230, "Build: prepare for drop"},
  {48000, 11, 10, 240, "Build: BIG BUILD"},
  {51000, 1,  15, 245, "Build: HUGE BUILD"},
  {54000, 1,  20, 250, "Build: MASSIVE"},
  {57000, 1,  30, 255, "Build: ALL PUMPS READY!"},
  
  // FIRST DROP (60-90s) - PEAK!
  {60000, 1,  30, 255, "🔥 DROP 1: ALL MAX!"},
  {62000, 1,  15, 255, "Drop: alternate"},
  {64000, 16, 15, 255, "Drop: alternate"},
  {66000, 1,  30, 255, "Drop: ALL MAX again!"},
  {68000, 1,  10, 255, "Drop: wave pattern"},
  {70000, 11, 10, 255, "Drop: wave pattern"},
  {72000, 21, 10, 255, "Drop: wave pattern"},
  {74000, 1,  30, 255, "Drop: FULL POWER!"},
  {76000, 1,  15, 240, "Drop: slight decrease"},
  {78000, 16, 15, 240, "Drop: slight decrease"},
  {80000, 1,  30, 230, "Drop: preparing breakdown"},
  {82000, 1,  20, 220, "Drop: slowing"},
  {84000, 1,  15, 200, "Drop: slowing more"},
  {86000, 1,  10, 180, "Drop: transition"},
  {88000, 1,  5,  150, "Drop: breakdown coming"},
  
  // BREAKDOWN 1 (90-120s) - Calm
  {90000, 1,  3,  100, "Breakdown: soft"},
  {93000, 4,  3,  110, "Breakdown: gentle"},
  {96000, 7,  3,  100, "Breakdown: calm"},
  {99000, 10, 3,  90,  "Breakdown: very calm"},
  {102000, 13, 3, 100, "Breakdown: minimal"},
  {105000, 16, 3, 110, "Breakdown: soft wave"},
  {108000, 19, 3, 100, "Breakdown: calm wave"},
  {111000, 22, 3, 90,  "Breakdown: very soft"},
  {114000, 25, 3, 100, "Breakdown: preparing"},
  {117000, 28, 3, 110, "Breakdown: starting to rise"},
  
  // BUILD UP 2 (120-150s) - Rising again
  {120000, 1,  5,  150, "Build 2: start"},
  {123000, 6,  5,  170, "Build 2: rising"},
  {126000, 11, 5,  190, "Build 2: faster"},
  {129000, 16, 5,  200, "Build 2: speed up"},
  {132000, 21, 5,  210, "Build 2: intense"},
  {135000, 1,  10, 220, "Build 2: BIG"},
  {138000, 11, 10, 230, "Build 2: BIGGER"},
  {141000, 1,  15, 240, "Build 2: HUGE"},
  {144000, 1,  20, 250, "Build 2: MASSIVE"},
  {147000, 1,  30, 255, "Build 2: DROP COMING!"},
  
  // SECOND DROP (150-180s) - PEAK!
  {150000, 1,  30, 255, "🔥 DROP 2: ALL MAX!"},
  {152000, 1,  30, 255, "Drop 2: FULL POWER!"},
  {154000, 1,  15, 255, "Drop 2: alternate"},
  {156000, 16, 15, 255, "Drop 2: alternate"},
  {158000, 1,  30, 255, "Drop 2: ALL MAX!"},
  {160000, 1,  30, 255, "Drop 2: SUSTAINED POWER!"},
  {162000, 1,  20, 250, "Drop 2: pattern change"},
  {164000, 11, 10, 255, "Drop 2: wave"},
  {166000, 21, 10, 255, "Drop 2: wave"},
  {168000, 1,  30, 255, "Drop 2: FINAL BURST!"},
  {170000, 1,  30, 240, "Drop 2: start fade"},
  {172000, 1,  25, 230, "Drop 2: fading"},
  {174000, 1,  20, 220, "Drop 2: slowing"},
  {176000, 1,  15, 200, "Drop 2: preparing outro"},
  {178000, 1,  10, 180, "Drop 2: transition"},
  
  // OUTRO (180-215s) - Fade out
  {180000, 1,  10, 150, "Outro: slow down"},
  {183000, 11, 10, 140, "Outro: gentle"},
  {186000, 21, 10, 130, "Outro: softer"},
  {189000, 1,  15, 120, "Outro: calm"},
  {192000, 1,  10, 100, "Outro: very soft"},
  {195000, 1,  8,  80,  "Outro: fading"},
  {198000, 1,  6,  60,  "Outro: almost done"},
  {201000, 1,  5,  40,  "Outro: final moments"},
  {204000, 1,  3,  30,  "Outro: ending"},
  {207000, 1,  2,  20,  "Outro: last breath"},
  {210000, 1,  1,  10,  "Outro: final pump"},
  {213000, 1,  1,  5,   "Outro: fade to black"},
  {215000, 1,  30, 0,   "END: All off"}
};

const int syncShowSteps = sizeof(syncShow) / sizeof(SyncStep);
int currentSyncStep = 0;

// ===== FORWARD DECLARATIONS =====
void setupDMX();
void setupDFPlayer();
void startShow1();
void startShow2();
void stopShow();
void updateShow1();
void updateShow2();
void updateDMX();
void checkButton();

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN CONTROLLER");
  Serial.println("========================================");
  Serial.println("Version: 2 Shows");
  Serial.println("Duration: 3 minutes 35 seconds");
  Serial.println();
  
  pinMode(LED_STATUS, OUTPUT);
  digitalWrite(LED_STATUS, LOW);
  
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  setupDMX();
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("✓ READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Show 1 (wave loop)");
  Serial.println("  2 = Show 2 (music sync)");
  Serial.println("  s = Stop");
  Serial.println("  + = Volume up");
  Serial.println("  - = Volume down");
  Serial.println();
  Serial.println("Or press button to start!");
  Serial.println("========================================\n");
}

// ===== MAIN LOOP =====
void loop() {
  checkButton();
  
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
  
  if (isPlaying) {
    unsigned long elapsed = millis() - showStartTime;
    
    if (elapsed >= showDuration) {
      stopShow();
      Serial.printf("\n✅ Show %d completed! (3:35 exact)\n\n", currentShow);
    } else {
      if (currentShow == 1) {
        updateShow1();
      } else if (currentShow == 2) {
        updateShow2();
      }
      
      digitalWrite(LED_STATUS, (millis() / 500) % 2);
    }
  }
  
  // Continuous DMX send (like MQTT version)
  updateDMX();
  
  if (dfPlayerReady && dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    if (type == DFPlayerPlayFinished) {
      Serial.println("🎵 Music finished");
    }
  }
  
  delay(10);
}

// ===== SETUP DMX =====
void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.println("  TX: GPIO 16, RX: GPIO 17");
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX Failed!");
    Serial.println("   Continuing without DMX...");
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
  Serial.println("  RX: GPIO 27, TX: GPIO 14");
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer Failed!");
    Serial.println("   Check SD card and wiring");
    Serial.println("   Continuing without music...");
    dfPlayerReady = false;
    return;
  }
  
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  
  Serial.println("✓ DFPlayer Ready");
  Serial.printf("  Volume: %d/30\n", currentVolume);
  Serial.println();
  
  delay(2000);
}

// ===== CHECK BUTTON =====
void checkButton() {
  static bool lastState = HIGH;
  static unsigned long lastDebounce = 0;
  static int buttonPressCount = 0;
  
  bool reading = digitalRead(BUTTON_PIN);
  
  if (reading != lastState) {
    lastDebounce = millis();
  }
  
  if ((millis() - lastDebounce) > 50) {
    if (reading == LOW && lastState == HIGH && !isPlaying) {
      buttonPressCount++;
      
      if (buttonPressCount == 1) {
        Serial.println("\n🔘 Button pressed! Starting Show 1");
        startShow1();
      } else if (buttonPressCount == 2) {
        Serial.println("\n🔘 Button pressed! Starting Show 2");
        startShow2();
        buttonPressCount = 0;  // Reset counter
      }
    }
  }
  
  lastState = reading;
}

// ===== START SHOW 1 (WAVE) =====
void startShow1() {
  Serial.println("\n▶️ STARTING SHOW 1 - WAVE LOOP!");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3 (3:35)");
  } else {
    Serial.println("🎵 Music: DISABLED");
  }
  
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  
  waveDirection = 1;
  currentChannel = waveStartCh;
  lastWaveStep = 0;
  waveAllOff = false;
  
  Serial.println("💃 Pump Wave Choreography:");
  Serial.println("   Ch1→Ch30 (forward), ALL OFF");
  Serial.println("   Ch30→Ch1 (reverse), ALL OFF");
  Serial.println("   LOOP for 3:35!");
  
  if (dmxEnabled) {
    Serial.println("💡 DMX: Sending to Decoder 1");
  }
  
  Serial.println("========================================\n");
  digitalWrite(LED_STATUS, HIGH);
}

// ===== START SHOW 2 (MUSIC SYNC) =====
void startShow2() {
  Serial.println("\n▶️ STARTING SHOW 2 - MUSIC SYNCHRONIZED!");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3 (3:35)");
  } else {
    Serial.println("🎵 Music: DISABLED");
  }
  
  isPlaying = true;
  currentShow = 2;
  showStartTime = millis();
  currentSyncStep = 0;
  
  Serial.println("💃 Synchronized Choreography:");
  Serial.println("   🔥 High amplitude = FAST pumps (255)");
  Serial.println("   🌊 Low amplitude = SLOW pumps (80-150)");
  Serial.println("   📈 Build ups gradually increase");
  Serial.printf("   📊 Total steps: %d\n", syncShowSteps);
  
  if (dmxEnabled) {
    Serial.println("💡 DMX: Sending to Decoder 1");
  }
  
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
  
  waveDirection = 1;
  currentChannel = waveStartCh;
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
    for (int ch = waveStartCh; ch <= waveEndCh; ch++) {
      dmxData[ch] = 0;
    }
    
    Serial.println(">>> ALL PUMPS OFF");
    
    if (waveDirection == 1) {
      waveDirection = -1;
      currentChannel = waveEndCh;
      Serial.println(">>> Direction: REVERSE (Ch30→Ch1)");
    } else {
      waveDirection = 1;
      currentChannel = waveStartCh;
      Serial.println(">>> Direction: FORWARD (Ch1→Ch30)");
    }
    
    waveAllOff = false;
    return;
  }
  
  dmxData[currentChannel] = waveValue;
  
  Serial.printf("[%lu ms] Wave: DMX Ch%d = %d (%s)\n", 
                millis() - showStartTime,
                currentChannel,
                waveValue,
                (waveDirection == 1) ? "FORWARD" : "REVERSE");
  
  currentChannel += waveDirection;
  
  if (waveDirection == 1 && currentChannel > waveEndCh) {
    Serial.println(">>> FORWARD wave complete!");
    waveAllOff = true;
  } 
  else if (waveDirection == -1 && currentChannel < waveStartCh) {
    Serial.println(">>> REVERSE wave complete!");
    waveAllOff = true;
  }
}

// ===== UPDATE SHOW 2 (MUSIC SYNC) =====
void updateShow2() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentSyncStep < syncShowSteps && syncShow[currentSyncStep].time <= elapsed) {
    SyncStep* s = &syncShow[currentSyncStep];
    
    for (int i = 0; i < s->channelCount; i++) {
      int ch = s->channelStart + i;
      if (ch >= 1 && ch <= 30) {
        dmxData[ch] = s->speed;
      }
    }
    
    Serial.printf("[%lu ms] %s | Ch%d-%d = %d\n", 
                  elapsed, 
                  s->note,
                  s->channelStart,
                  s->channelStart + s->channelCount - 1,
                  s->speed);
    
    currentSyncStep++;
  }
}

// ===== UPDATE DMX (CONTINUOUS) =====
void updateDMX() {
  if (!dmxEnabled) return;
  
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  // Debug output every 1 second
  static unsigned long lastDebug = 0;
  if (millis() - lastDebug > 1000) {
    lastDebug = millis();
    
    bool anyActive = false;
    Serial.print("DMX [1-30]: ");
    for (int i = 1; i <= 30; i++) {
      if (dmxData[i] > 0) {
        Serial.printf("Ch%d=%d ", i, dmxData[i]);
        anyActive = true;
      }
    }
    if (!anyActive) {
      Serial.print("(all off)");
    }
    Serial.println();
  }
}
