/*
 * STANDALONE FOUNTAIN - Pure Bit-Banging DMX
 * NO Serial2, pure GPIO bit-banging for maximum compatibility
 * 
 * This WILL work because it's the most basic DMX implementation possible
 */

#include <DFRobotDFPlayerMini.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16  // Pure GPIO output, no Serial

#define DFPLAYER_RX_PIN 19
#define DFPLAYER_TX_PIN 18

// ===== DMX DATA =====
uint8_t dmxData[513];

// ===== DFPLAYER =====
HardwareSerial DFPlayerSerial(1);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== SHOW STATE =====
bool isPlaying = false;
unsigned long showStartTime = 0;
int currentChannel = 1;
int waveDirection = 1;
unsigned long lastStep = 0;
bool waveAllOff = false;

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN - Pure Bit-Banging");
  Serial.println("========================================");
  Serial.println("DMX: Pure GPIO bit-banging (no Serial)");
  Serial.println();
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(DMX_TX_PIN, OUTPUT);
  digitalWrite(DMX_TX_PIN, HIGH);  // Idle state
  
  memset(dmxData, 0, sizeof(dmxData));
  
  Serial.println("Setting up DFPlayer...");
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer Failed!");
    dfPlayerReady = false;
  } else {
    dfPlayer.volume(currentVolume);
    dfPlayer.EQ(0);
    dfPlayerReady = true;
    Serial.println("✓ DFPlayer Ready");
  }
  
  Serial.println("\n========================================");
  Serial.println("✓ READY! Type '1' to start");
  Serial.println("========================================\n");
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    if (cmd == '1' && !isPlaying) {
      startShow();
    } else if (cmd == 's' && isPlaying) {
      stopShow();
    }
  }
  
  if (isPlaying) {
    unsigned long now = millis();
    
    if (now - lastStep >= 100) {
      lastStep = now;
      
      if (waveAllOff) {
        for (int ch = 1; ch <= 30; ch++) {
          dmxData[ch] = 0;
        }
        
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
        for (int ch = 1; ch <= 30; ch++) {
          dmxData[ch] = 0;
        }
        
        dmxData[currentChannel] = 255;
        
        Serial.printf("[%lu ms] Pump %d = 255\n", now - showStartTime, currentChannel);
        
        currentChannel += waveDirection;
        
        if (currentChannel > 30 || currentChannel < 1) {
          waveAllOff = true;
        }
      }
    }
    
    if (now - showStartTime >= 215000) {
      stopShow();
    }
    
    digitalWrite(LED_STATUS, (now / 500) % 2);
  }
  
  // Send DMX every frame
  sendDMXBitBang();
  
  delay(10);
}

void startShow() {
  Serial.println("\n▶️ STARTING!");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3");
  }
  
  isPlaying = true;
  showStartTime = millis();
  currentChannel = 1;
  waveDirection = 1;
  lastStep = 0;
  waveAllOff = false;
  
  Serial.println("💃 Wave: Ch1→30→1\n");
}

void stopShow() {
  Serial.println("\n⏹️ STOP");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
  }
  
  isPlaying = false;
  memset(dmxData, 0, sizeof(dmxData));
  digitalWrite(LED_STATUS, LOW);
}

// ===== PURE BIT-BANG DMX =====
void sendDMXBitBang() {
  static unsigned long lastSend = 0;
  unsigned long now = millis();
  
  // Send every 25ms (40Hz)
  if (now - lastSend < 25) {
    return;
  }
  lastSend = now;
  
  noInterrupts();  // Disable interrupts for precise timing
  
  // BREAK: 180us LOW
  digitalWrite(DMX_TX_PIN, LOW);
  delayMicroseconds(180);
  
  // MAB: 20us HIGH
  digitalWrite(DMX_TX_PIN, HIGH);
  delayMicroseconds(20);
  
  // Send start code (0x00)
  dmxSendByte(0x00);
  
  // Send 30 channels (decoder 1)
  for (int i = 1; i <= 30; i++) {
    dmxSendByte(dmxData[i]);
  }
  
  interrupts();  // Re-enable interrupts
}

// Send one byte via DMX (250kbaud, 8N2)
// Each bit = 4us
void dmxSendByte(uint8_t data) {
  // Start bit (LOW)
  digitalWrite(DMX_TX_PIN, LOW);
  delayMicroseconds(4);
  
  // 8 data bits (LSB first)
  for (int i = 0; i < 8; i++) {
    if (data & (1 << i)) {
      digitalWrite(DMX_TX_PIN, HIGH);
    } else {
      digitalWrite(DMX_TX_PIN, LOW);
    }
    delayMicroseconds(4);
  }
  
  // 2 stop bits (HIGH)
  digitalWrite(DMX_TX_PIN, HIGH);
  delayMicroseconds(8);  // 2 bits × 4us
}
