/*
 * STANDALONE FOUNTAIN V3 - FINAL SOLUTION
 * 
 * Strategy: Initialize DMX FIRST, then DFPlayer with longer delay
 * This avoids UART conflict during initialization
 * 
 * Hardware:
 * - ESP32 DevKit
 * - MAX3485 DMX (GPIO 16/17)
 * - DFPlayer Mini (GPIO 18/19)
 * - 30 Pumps via Decoder 1
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

#define DFPLAYER_RX_PIN 19
#define DFPLAYER_TX_PIN 18

// ===== DMX =====
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];
bool dmxEnabled = false;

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

void setup() {
  Serial.begin(115200);
  delay(2000);  // Longer initial delay
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN V3");
  Serial.println("========================================");
  Serial.println("Strategy: DMX first, DFPlayer with delay");
  Serial.println();
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX FIRST
  setupDMX();
  
  // Wait before DFPlayer setup
  Serial.println("Waiting 3 seconds before DFPlayer...");
  delay(3000);
  
  // Setup DFPlayer AFTER DMX is stable
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("✓ READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Show 1 (wave + music)");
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
      Serial.println("\n✅ Show completed!\n");
    } else {
      updateShow1();
      digitalWrite(LED_STATUS, (millis() / 500) % 2);
    }
  }
  
  // Send DMX continuously
  if (dmxEnabled) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  }
  
  if (dfPlayerReady && dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    if (type == DFPlayerPlayFinished) {
      Serial.println("🎵 Music finished");
    }
  }
  
  delay(10);
}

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

void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(2000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer Failed!");
    Serial.println("   Will continue with DMX only");
    dfPlayerReady = false;
    return;
  }
  
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  
  Serial.println("✓ DFPlayer Ready");
  Serial.printf("  Volume: %d/30\n", currentVolume);
  Serial.println();
}

void startShow1() {
  Serial.println("\n▶️ STARTING SHOW 1 - WAVE!");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3");
  } else {
    Serial.println("🎵 Music: DISABLED (DFPlayer not ready)");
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

void stopShow() {
  Serial.println("\n⏹️ STOP");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
  }
  
  isPlaying = false;
  currentShow = 0;
  currentChannel = 1;
  waveDirection = 1;
  waveAllOff = false;
  
  memset(dmxData, 0, sizeof(dmxData));
  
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
  
  for (int ch = 1; ch <= 30; ch++) {
    dmxData[ch] = 0;
  }
  
  dmxData[currentChannel] = 255;
  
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
