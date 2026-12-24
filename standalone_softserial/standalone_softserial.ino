/*
 * STANDALONE FOUNTAIN - SIMPLE DFPLAYER VERSION
 * 
 * FINAL SOLUTION: Manual DFPlayer commands on separate UART
 * DMX on UART1, DFPlayer on UART2
 * 
 * Hardware:
 * - ESP32 DevKit
 * - MAX3485 DMX (GPIO 16/17) - UART1 via esp_dmx
 * - DFPlayer Mini (GPIO 25/26) - UART2 manual
 * - 30 Pumps via Decoder 1
 */

#include <esp_dmx.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

#define DFPLAYER_RX_PIN 25  // ESP32 RX (from DFPlayer TX)
#define DFPLAYER_TX_PIN 26  // ESP32 TX (to DFPlayer RX)

// ===== DMX =====
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];
bool dmxEnabled = false;

// ===== DFPLAYER (UART2 Manual) =====
HardwareSerial dfSerial(2);  // UART2
bool dfPlayerReady = false;
int currentVolume = 25;

// DFPlayer command bytes
#define DFPLAYER_START_BYTE 0x7E
#define DFPLAYER_VERSION 0xFF
#define DFPLAYER_LENGTH 0x06
#define DFPLAYER_END_BYTE 0xEF

// DFPlayer commands
#define DFPLAYER_CMD_PLAY 0x0F
#define DFPLAYER_CMD_PAUSE 0x0E
#define DFPLAYER_CMD_STOP 0x16
#define DFPLAYER_CMD_VOLUME 0x06
#define DFPLAYER_CMD_EQ 0x07

// ===== SHOW STATE =====
bool isPlaying = false;
unsigned long showStartTime = 0;
int currentChannel = 1;
int waveDirection = 1;
unsigned long lastStep = 0;
bool waveAllOff = false;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN - SIMPLE DFPLAYER");
  Serial.println("========================================");
  Serial.println("Strategy: DMX UART1, DFPlayer UART2 manual");
  Serial.println();
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX first
  setupDMX();
  
  // Setup DFPlayer with Software Serial
  delay(1000);
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("✓ READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Show (wave + music)");
  Serial.println("  s = Stop");
  Serial.println("  + = Volume up");
  Serial.println("  - = Volume down");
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
    } else if (cmd == '+' && dfPlayerReady) {
      currentVolume++;
      if (currentVolume > 30) currentVolume = 30;
      dfPlayerSetVolume(currentVolume);
      Serial.printf("🔊 Volume: %d/30\n", currentVolume);
    } else if (cmd == '-' && dfPlayerReady) {
      currentVolume--;
      if (currentVolume < 0) currentVolume = 0;
      dfPlayerSetVolume(currentVolume);
      Serial.printf("🔉 Volume: %d/30\n", currentVolume);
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
        
        Serial.printf("[%lu ms] Pump %d = 255 (%s)\n", 
                      now - showStartTime,
                      currentChannel,
                      (waveDirection == 1) ? "FWD" : "REV");
        
        currentChannel += waveDirection;
        
        if (currentChannel > 30 || currentChannel < 1) {
          waveAllOff = true;
        }
      }
    }
    
    if (now - showStartTime >= 215000) {
      stopShow();
      Serial.println("\n✅ Show completed!\n");
    }
    
    digitalWrite(LED_STATUS, (now / 500) % 2);
  }
  
  // Send DMX continuously
  if (dmxEnabled) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  }
  
  delay(10);
}

// ===== SETUP DMX =====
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

// ===== SETUP DFPLAYER (UART2 Manual) =====
void setupDFPlayer() {
  Serial.println("Setting up DFPlayer (UART2 Manual)...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  // Initialize UART2 for DFPlayer
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(2000);
  
  // Send reset command
  Serial.println("  Sending reset...");
  dfPlayerSendCommand(0x0C, 0, 0);
  delay(1500);
  
  // Set volume
  Serial.println("  Setting volume...");
  dfPlayerSetVolume(currentVolume);
  delay(500);
  
  // Set EQ to Normal
  Serial.println("  Setting EQ...");
  dfPlayerSendCommand(DFPLAYER_CMD_EQ, 0, 0);
  delay(500);
  
  dfPlayerReady = true;
  
  Serial.println("✓ DFPlayer Ready (UART2)");
  Serial.printf("  Volume: %d/30\n", currentVolume);
  Serial.println();
}

// ===== DFPlayer Command Functions =====
void dfPlayerSendCommand(uint8_t command, uint8_t param1, uint8_t param2) {
  uint8_t buffer[10];
  
  buffer[0] = DFPLAYER_START_BYTE;
  buffer[1] = DFPLAYER_VERSION;
  buffer[2] = DFPLAYER_LENGTH;
  buffer[3] = command;
  buffer[4] = 0x00;  // Feedback (0 = no feedback)
  buffer[5] = param1;
  buffer[6] = param2;
  
  // Calculate checksum
  uint16_t checksum = 0;
  for (int i = 1; i < 7; i++) {
    checksum += buffer[i];
  }
  checksum = 0 - checksum;
  
  buffer[7] = (checksum >> 8) & 0xFF;
  buffer[8] = checksum & 0xFF;
  buffer[9] = DFPLAYER_END_BYTE;
  
  // Send command
  for (int i = 0; i < 10; i++) {
    dfSerial.write(buffer[i]);
  }
  
  delay(50);
}

void dfPlayerPlay(uint8_t track) {
  dfPlayerSendCommand(DFPLAYER_CMD_PLAY, 0, track);
}

void dfPlayerPause() {
  dfPlayerSendCommand(DFPLAYER_CMD_PAUSE, 0, 0);
}

void dfPlayerStop() {
  dfPlayerSendCommand(DFPLAYER_CMD_STOP, 0, 0);
}

void dfPlayerSetVolume(uint8_t volume) {
  if (volume > 30) volume = 30;
  dfPlayerSendCommand(DFPLAYER_CMD_VOLUME, 0, volume);
}

// ===== SHOW CONTROL =====
void startShow() {
  Serial.println("\n▶️ STARTING SHOW!");
  
  if (dfPlayerReady) {
    Serial.println("🎵 Starting music...");
    dfPlayerPlay(1);  // Play track 001.mp3
    Serial.println("   Music: 001.mp3");
  } else {
    Serial.println("🎵 Music: DISABLED");
  }
  
  if (!dmxEnabled) {
    Serial.println("💃 Pumps: DISABLED");
  } else {
    Serial.println("💃 Wave: Ch1→30→1 loop");
  }
  
  isPlaying = true;
  showStartTime = millis();
  currentChannel = 1;
  waveDirection = 1;
  lastStep = 0;
  waveAllOff = false;
  
  Serial.println();
  digitalWrite(LED_STATUS, HIGH);
}

void stopShow() {
  Serial.println("\n⏹️ STOP");
  
  if (dfPlayerReady) {
    dfPlayerPause();
  }
  
  isPlaying = false;
  memset(dmxData, 0, sizeof(dmxData));
  digitalWrite(LED_STATUS, LOW);
  Serial.println();
}
