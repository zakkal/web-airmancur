/*
 * STANDALONE FOUNTAIN - SIMPLIFIED (NO DMX LIBRARY)
 * Pakai manual bit-banging untuk DMX
 */

#include <DFRobotDFPlayerMini.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DFPLAYER_RX_PIN 27
#define DFPLAYER_TX_PIN 14

// ===== DMX =====
HardwareSerial dmxSerial(2);  // Use Serial2 for DMX
uint8_t dmxData[513];

// ===== DFPLAYER =====
HardwareSerial DFPlayerSerial(1);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;

// ===== SHOW STATE =====
bool isPlaying = false;
unsigned long showStartTime = 0;
int currentChannel = 1;
int waveDirection = 1;
unsigned long lastStep = 0;

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN - SIMPLE");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX Serial
  Serial.println("Setting up DMX...");
  dmxSerial.begin(250000, SERIAL_8N2, -1, DMX_TX_PIN);  // DMX = 250kbaud, 8N2
  memset(dmxData, 0, sizeof(dmxData));
  Serial.println("✓ DMX Ready (Serial2)\n");
  
  // Setup DFPlayer
  Serial.println("Setting up DFPlayer...");
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer Failed");
    dfPlayerReady = false;
  } else {
    dfPlayer.volume(25);
    dfPlayerReady = true;
    Serial.println("✓ DFPlayer Ready\n");
  }
  
  Serial.println("========================================");
  Serial.println("✓ READY! Type '1' to start wave show");
  Serial.println("========================================\n");
}

void loop() {
  // Check commands
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    if (cmd == '1' && !isPlaying) {
      startShow();
    } else if (cmd == 's' && isPlaying) {
      stopShow();
    }
  }
  
  // Update show
  if (isPlaying) {
    unsigned long now = millis();
    
    // Wave effect every 100ms
    if (now - lastStep >= 100) {
      lastStep = now;
      
      // Clear previous
      memset(dmxData, 0, sizeof(dmxData));
      
      // Set current channel
      dmxData[currentChannel] = 255;
      
      Serial.printf("[%lu ms] Wave: Ch%d = 255\n", now - showStartTime, currentChannel);
      
      // Next channel
      currentChannel += waveDirection;
      
      // Direction change
      if (currentChannel > 30) {
        currentChannel = 30;
        waveDirection = -1;
        Serial.println(">>> REVERSE");
      } else if (currentChannel < 1) {
        currentChannel = 1;
        waveDirection = 1;
        Serial.println(">>> FORWARD");
      }
      
      // Send DMX
      sendDMX();
    }
    
    // Auto stop after 3:35
    if (now - showStartTime >= 215000) {
      stopShow();
      Serial.println("✅ Show completed!");
    }
    
    digitalWrite(LED_STATUS, (now / 500) % 2);
  }
  
  delay(10);
}

void startShow() {
  Serial.println("\n▶️ STARTING WAVE SHOW!");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3");
  }
  
  isPlaying = true;
  showStartTime = millis();
  currentChannel = 1;
  waveDirection = 1;
  lastStep = 0;
  
  Serial.println("💃 Wave: Ch1→Ch30→Ch1 loop\n");
  digitalWrite(LED_STATUS, HIGH);
}

void stopShow() {
  Serial.println("\n⏹️ STOP");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
  }
  
  isPlaying = false;
  memset(dmxData, 0, sizeof(dmxData));
  sendDMX();
  
  digitalWrite(LED_STATUS, LOW);
}

void sendDMX() {
  // DMX BREAK (88us low)
  pinMode(DMX_TX_PIN, OUTPUT);
  digitalWrite(DMX_TX_PIN, LOW);
  delayMicroseconds(88);
  
  // DMX MAB (8us high)
  digitalWrite(DMX_TX_PIN, HIGH);
  delayMicroseconds(8);
  
  // Send DMX data via Serial2
  dmxSerial.write(dmxData, 513);
}
