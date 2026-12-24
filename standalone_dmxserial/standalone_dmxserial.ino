/*
 * STANDALONE FOUNTAIN - Using DMXSerial Library
 * Alternative DMX library that works with DFPlayer
 * 
 * Install library: Tools → Manage Libraries → Search "DMXSerial" → Install
 */

#include <DFRobotDFPlayerMini.h>
#include <DMXSerial.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16  // DMXSerial uses Serial1 on this pin

#define DFPLAYER_RX_PIN 19
#define DFPLAYER_TX_PIN 18

// ===== DFPLAYER =====
HardwareSerial DFPlayerSerial(1);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== SHOW STATE =====
int currentShow = 0;
bool isPlaying = false;
unsigned long showStartTime = 0;
const unsigned long showDuration = 215000;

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

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN - DMXSerial Library");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX using DMXSerial library
  Serial.println("Setting up DMX...");
  DMXSerial.init(DMXController);  // Initialize as DMX controller
  Serial.println("✓ DMX Ready (DMXSerial library)\n");
  
  // Setup DFPlayer
  setupDFPlayer();
  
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

void loop() {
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
  
  if (dfPlayerReady && dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    if (type == DFPlayerPlayFinished) {
      Serial.println("🎵 Music finished");
    }
  }
  
  delay(10);
}

void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer Failed!");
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

void startShow1() {
  Serial.println("\n▶️ STARTING SHOW 1 - WAVE!");
  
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
  
  Serial.println("💃 Wave: Ch1→30, OFF, Ch30→1, loop\n");
  digitalWrite(LED_STATUS, HIGH);
}

void startShow2() {
  Serial.println("\n▶️ STARTING SHOW 2 - MUSIC SYNC!");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3");
  }
  
  isPlaying = true;
  currentShow = 2;
  showStartTime = millis();
  currentSyncStep = 0;
  
  Serial.printf("💃 Synchronized: %d steps, 3:35\n\n", syncShowSteps);
  digitalWrite(LED_STATUS, HIGH);
}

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
  
  // Turn off all DMX channels
  for (int i = 1; i <= 30; i++) {
    DMXSerial.write(i, 0);
  }
  
  digitalWrite(LED_STATUS, LOW);
  Serial.println("All off\n");
}

void updateShow1() {
  unsigned long now = millis();
  
  if (now - lastWaveStep < waveDelay) {
    return;
  }
  
  lastWaveStep = now;
  
  if (waveAllOff) {
    for (int ch = 1; ch <= 30; ch++) {
      DMXSerial.write(ch, 0);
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
  
  for (int ch = 1; ch <= 30; ch++) {
    DMXSerial.write(ch, 0);
  }
  
  DMXSerial.write(currentChannel, 255);
  
  Serial.printf("[%lu ms] Wave: Pump %d = 255 (%s)\n", 
                now - showStartTime,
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

void updateShow2() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentSyncStep < syncShowSteps && syncShow[currentSyncStep].time <= elapsed) {
    SyncStep* s = &syncShow[currentSyncStep];
    
    for (int i = 1; i <= 30; i++) {
      DMXSerial.write(i, 0);
    }
    
    for (int i = 0; i < s->channelCount; i++) {
      int pumpNum = s->channelStart + i;
      if (pumpNum >= 1 && pumpNum <= 30) {
        DMXSerial.write(pumpNum, s->speed);
      }
    }
    
    Serial.printf("[%lu ms] %s | Pump %d-%d = %d\n", 
                  elapsed, 
                  s->note,
                  s->channelStart,
                  s->channelStart + s->channelCount - 1,
                  s->speed);
    
    currentSyncStep++;
  }
}
