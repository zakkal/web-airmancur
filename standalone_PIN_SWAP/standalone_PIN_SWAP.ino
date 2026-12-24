/*
 * STANDALONE FOUNTAIN - PIN SWAP VERSION
 * 
 * STRATEGY: Swap pins to avoid conflict
 * - DFPlayer: GPIO 16/17 (Standard UART2 pins)
 * - DMX: GPIO 25 (TX only - moved from 16)
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>

// ===== PINS - SWAPPED! =====
#define LED_STATUS 2
#define DMX_TX_PIN 25        // MOVED from 16 to 25
#define DMX_RX_PIN 26        // MOVED from 17 to 26
#define DFPLAYER_RX_PIN 16   // MOVED to standard UART2 RX
#define DFPLAYER_TX_PIN 17   // MOVED to standard UART2 TX

// ===== DMX =====
dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
bool dmxEnabled = false;

// ===== DFPLAYER =====
HardwareSerial DFPlayerSerial(2);  // Serial2 on GPIO 16/17
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 0;
unsigned long showStartTime = 0;

// Show 1: Wave
int currentChannel = 1;
int waveDirection = 1;
unsigned long lastStep = 0;
bool waveAllOff = false;

// Show 2: Music Sync
int currentStepIndex = 0;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN - PIN SWAP!");
  Serial.println("========================================");
  Serial.println("DFPlayer: GPIO 16/17 (UART2)");
  Serial.println("DMX: GPIO 25 (moved)");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  setupDFPlayer();  // Setup DFPlayer FIRST
  delay(2000);
  
  setupDMX();       // Then DMX
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands: 1=Show1, 2=Show2, s=Stop");
  Serial.println("========================================\n");
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    if (cmd == '1' && !isPlaying) {
      startShow1();
    } else if (cmd == '2' && !isPlaying) {
      startShow2();
    } else if (cmd == 's' && isPlaying) {
      stopShow();
    }
  }
  
  if (isPlaying) {
    if (currentShow == 1) {
      updateShow1();
    } else if (currentShow == 2) {
      updateShow2();
    }
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  updateDMX();
  delay(10);
}

void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d (UART2)\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("X DFPlayer Failed!");
    dfPlayerReady = false;
    return;
  }
  
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  
  Serial.println("OK DFPlayer Ready\n");
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Failed!");
    dmxEnabled = false;
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  dmxEnabled = true;
  
  Serial.println("OK DMX Ready\n");
}

void updateDMX() {
  if (!dmxEnabled) return;
  
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}

void updateShow1() {
  unsigned long now = millis();
  
  if (now - lastStep >= 100) {
    lastStep = now;
    
    if (waveAllOff) {
      memset(dmxData + 1, 0, 30);
      
      if (waveDirection == 1) {
        waveDirection = -1;
        currentChannel = 30;
        Serial.println(">>> REVERSE");
      } else {
        waveDirection = 1;
        currentChannel = 1;
        Serial.println(">>> FORWARD");
      }
      
      waveAllOff = false;
    } else {
      memset(dmxData + 1, 0, 30);
      dmxData[currentChannel] = 255;
      
      Serial.printf("[%lu ms] Pump %d = 255\n", 
                    now - showStartTime, currentChannel);
      
      currentChannel += waveDirection;
      
      if (currentChannel > 30 || currentChannel < 1) {
        waveAllOff = true;
      }
    }
  }
  
  if (now - showStartTime >= 215000) {
    stopShow();
    Serial.println("\nShow completed!\n");
  }
}

void startShow1() {
  Serial.println("\nSTARTING SHOW 1!\n");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("Music: 001.mp3");
  }
  
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  currentChannel = 1;
  waveDirection = 1;
  lastStep = 0;
  waveAllOff = false;
  
  digitalWrite(LED_STATUS, HIGH);
}

void startShow2() {
  Serial.println("\nSTARTING SHOW 2!\n");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("Music: 001.mp3");
  }
  
  isPlaying = true;
  currentShow = 2;
  showStartTime = millis();
  currentStepIndex = 0;
  
  digitalWrite(LED_STATUS, HIGH);
}

struct ShowStep {
  unsigned long timestamp;
  byte channels[30];
};

const ShowStep show2Steps[] PROGMEM = {
  {0, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {500, {0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {1000, {0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {2000, {0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {3000, {0,255,0,255,0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {4000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {10000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0}},
  {30000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {60000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0}},
  {180000, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
};

const int show2StepCount = sizeof(show2Steps) / sizeof(ShowStep);

void updateShow2() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentStepIndex < show2StepCount) {
    ShowStep step;
    memcpy_P(&step, &show2Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      for (int i = 0; i < 30; i++) {
        dmxData[i + 1] = step.channels[i];
      }
      
      Serial.printf("[%lu ms] Step %d/%d\n", elapsed, currentStepIndex + 1, show2StepCount);
      currentStepIndex++;
    } else {
      break;
    }
  }
  
  if (elapsed >= 180000) {
    stopShow();
    Serial.println("\nShow 2 completed!\n");
  }
}

void stopShow() {
  Serial.println("\nSTOP\n");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
  }
  
  isPlaying = false;
  currentShow = 0;
  memset(dmxData, 0, sizeof(dmxData));
  digitalWrite(LED_STATUS, LOW);
}
