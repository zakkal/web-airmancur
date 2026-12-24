/*
 * ========================================
 * STANDALONE SHOW 2 - MUSIC SYNCHRONIZED
 * ========================================
 * 
 * Choreography synchronized with music beat/amplitude:
 * - Nada TINGGI (peak/drop) → Pump CEPAT + MAX speed
 * - Nada RENDAH (soft/breakdown) → Pump SLOW
 * - Build up → Speed gradually increase
 * 
 * Based on waveform analysis of 001.mp3 (3:35 / 215 seconds)
 * 
 * Hardware: Same as Show 1
 * - ESP32 + DFPlayer + MAX3485 + 30 Pumps (Decoder 1)
 * 
 * Commands:
 * - Type "2" = Start Show 2 (music synchronized)
 * - Type "s" = Stop
 * 
 * Author: Kiro AI
 * Date: 2026-11-26
 */

#include <DFRobotDFPlayerMini.h>
#include <esp_dmx.h>

// ===== PIN CONFIGURATION (SAME AS SHOW 1) =====
#define LED_STATUS 2
#define BUTTON_PIN 32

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
bool isPlaying = false;
unsigned long showStartTime = 0;
const unsigned long showDuration = 215000; // 3:35 EXACT
int currentVolume = 25;

// ===== MUSIC-SYNCHRONIZED CHOREOGRAPHY =====
// Based on waveform amplitude analysis
// Format: {time_ms, channel_start, channel_count, speed, action}

struct SyncStep {
  unsigned long time;    // Timestamp (ms)
  int channelStart;      // Start channel (1-30)
  int channelCount;      // How many channels
  uint8_t speed;         // Pump speed (0-255)
  const char* note;      // Note for debugging
};

// Choreography synchronized with music (3:35 = 215 seconds)
SyncStep syncShow[] = {
  // === INTRO (0-30s) - Soft start, amplitude LOW ===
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
  
  // === BUILD UP 1 (30-60s) - Amplitude RISING ===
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
  
  // === FIRST DROP (60-90s) - Amplitude PEAK! ===
  {60000, 1,  30, 255, "🔥 DROP 1: ALL MAX!"},
  {62000, 1,  15, 255, "Drop: alternate pattern"},
  {64000, 16, 15, 255, "Drop: alternate pattern"},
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
  
  // === BREAKDOWN 1 (90-120s) - Amplitude LOW ===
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
  
  // === BUILD UP 2 (120-150s) - Amplitude RISING AGAIN ===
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
  
  // === SECOND DROP (150-180s) - Amplitude PEAK! ===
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
  
  // === OUTRO (180-215s) - Amplitude FADING ===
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
  {215000, 1,  30, 0,   "END: All off (3:35 EXACT)"}
};

const int syncShowSteps = sizeof(syncShow) / sizeof(SyncStep);
int currentSyncStep = 0;

// ===== FORWARD DECLARATIONS =====
void setupDMX();
void setupDFPlayer();
void startShow2();
void stopShow();
void updateSyncShow();
void updateDMX();
void checkButton();

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE SHOW 2 - MUSIC SYNCHRONIZED");
  Serial.println("========================================");
  Serial.println("Choreography: Beat & amplitude synchronized");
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
  Serial.println("  2 = Start Show 2 (music sync)");
  Serial.println("  s = Stop");
  Serial.println("  + = Volume up");
  Serial.println("  - = Volume down");
  Serial.println("========================================\n");
}

// ===== MAIN LOOP =====
void loop() {
  checkButton();
  
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    Serial.printf("\n> Command: %c\n", cmd);
    
    if (cmd == '2' && !isPlaying) {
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
      Serial.println("\n✅ Show 2 completed! (3:35 exact)\n");
    } else {
      updateSyncShow();
      digitalWrite(LED_STATUS, (millis() / 500) % 2);
    }
  }
  
  // Continuous DMX send
  updateDMX();
  
  if (dfPlayerReady && dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    if (type == DFPlayerPlayFinished) {
      Serial.println("🎵 Music finished");
    }
  }
  
  delay(10);
}

// ===== SETUP DMX (SAME AS SHOW 1) =====
void setupDMX() {
  Serial.println("Setting up DMX...");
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

// ===== SETUP DFPLAYER (SAME AS SHOW 1) =====
void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer Failed!");
    dfPlayerReady = false;
    return;
  }
  
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  Serial.println("✓ DFPlayer Ready");
  Serial.println();
  delay(2000);
}

// ===== CHECK BUTTON =====
void checkButton() {
  static bool lastState = HIGH;
  static unsigned long lastDebounce = 0;
  
  bool reading = digitalRead(BUTTON_PIN);
  
  if (reading != lastState) {
    lastDebounce = millis();
  }
  
  if ((millis() - lastDebounce) > 50) {
    if (reading == LOW && lastState == HIGH && !isPlaying) {
      Serial.println("\n🔘 Button pressed!");
      startShow2();
    }
  }
  
  lastState = reading;
}

// ===== START SHOW 2 (MUSIC SYNCHRONIZED) =====
void startShow2() {
  Serial.println("\n▶️ STARTING SHOW 2 - MUSIC SYNCHRONIZED!");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3 (3:35)");
  }
  
  isPlaying = true;
  showStartTime = millis();
  currentSyncStep = 0;
  
  Serial.println("💃 Synchronized Choreography:");
  Serial.println("   🔥 High amplitude = FAST pumps (255)");
  Serial.println("   🌊 Low amplitude = SLOW pumps (80-150)");
  Serial.println("   📈 Build ups gradually increase speed");
  Serial.printf("   📊 Total steps: %d\n", syncShowSteps);
  
  if (dmxEnabled) {
    Serial.println("💡 DMX: Sending to Decoder 1 (Pumps)");
  }
  
  Serial.println("========================================\n");
  digitalWrite(LED_STATUS, HIGH);
}

// ===== STOP SHOW =====
void stopShow() {
  Serial.println("\n⏹️ STOP");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
  }
  
  isPlaying = false;
  currentSyncStep = 0;
  
  memset(dmxData, 0, sizeof(dmxData));
  updateDMX();
  
  digitalWrite(LED_STATUS, LOW);
  Serial.println("All off\n");
}

// ===== UPDATE SYNC SHOW =====
void updateSyncShow() {
  unsigned long elapsed = millis() - showStartTime;
  
  // Execute all steps that should have happened by now
  while (currentSyncStep < syncShowSteps && syncShow[currentSyncStep].time <= elapsed) {
    SyncStep* s = &syncShow[currentSyncStep];
    
    // Set DMX channels
    for (int i = 0; i < s->channelCount; i++) {
      int ch = s->channelStart + i;
      if (ch >= 1 && ch <= 30) {
        dmxData[ch] = s->speed;
      }
    }
    
    // Print to serial
    Serial.printf("[%lu ms] %s | Ch%d-%d = %d\n", 
                  elapsed, 
                  s->note,
                  s->channelStart,
                  s->channelStart + s->channelCount - 1,
                  s->speed);
    
    currentSyncStep++;
  }
}

// ===== UPDATE DMX (CONTINUOUS SEND) =====
void updateDMX() {
  if (!dmxEnabled) return;
  
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}
