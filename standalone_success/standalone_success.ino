/*
 * STANDALONE FOUNTAIN - SUCCESS VERSION
 * 
 * Key: Setup DFPlayer FIRST, then DMX
 * This way DFPlayer claims UART1, DMX uses UART2 without conflict
 */

#include <DFRobotDFPlayerMini.h>
#include <esp_dmx.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

#define DFPLAYER_RX_PIN 25  // Changed to GPIO 25 (avoid UART conflict)
#define DFPLAYER_TX_PIN 26  // Changed to GPIO 26 (avoid UART conflict)

// ===== DMX =====
dmx_port_t dmxPort = DMX_NUM_1;  // Use DMX_NUM_1 (default)
uint8_t dmxData[513];
bool dmxEnabled = false;

// ===== DFPLAYER =====
HardwareSerial DFPlayerSerial(2);  // UART2 for DFPlayer (avoid conflict)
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
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN - SUCCESS VERSION");
  Serial.println("========================================");
  Serial.println("Strategy: DMX first, DFPlayer UART2");
  Serial.println();
  
  pinMode(LED_STATUS, OUTPUT);
  
  // ===== Setup DMX FIRST =====
  setupDMX();
  
  // ===== Then setup DFPlayer on UART2 =====
  delay(1000);  // Give DMX time to stabilize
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
  
  if (dfPlayerReady && dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    if (type == DFPlayerPlayFinished) {
      Serial.println("🎵 Music finished");
    }
  }
  
  delay(10);
}

// ===== SETUP DFPLAYER on UART2 =====
void setupDFPlayer() {
  Serial.println("Setting up DFPlayer (UART2)...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);  // Longer delay for DFPlayer initialization
  
  Serial.println("Attempting DFPlayer connection...");
  
  if (!dfPlayer.begin(DFPlayerSerial, true, true)) {  // ACK enabled, reset enabled
    Serial.println("❌ DFPlayer Failed!");
    Serial.println("   Check:");
    Serial.println("   - RX/TX wiring (ESP TX → DFPlayer RX, ESP RX → DFPlayer TX)");
    Serial.println("   - 5V power connected");
    Serial.println("   - MicroSD card inserted with 001.mp3");
    Serial.println("   Will continue with DMX only");
    dfPlayerReady = false;
    return;
  }
  
  delay(1000);
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  
  int fileCount = dfPlayer.readFileCounts();
  Serial.printf("✓ DFPlayer Ready - Files: %d\n", fileCount);
  Serial.printf("  Volume: %d/30\n", currentVolume);
  dfPlayerReady = true;
  Serial.println();
}

// ===== SETUP DMX (FIRST) =====
void setupDMX() {
  Serial.println("Setting up DMX (FIRST)...");
  Serial.printf("  TX: GPIO %d, RX: GPIO %d\n", DMX_TX_PIN, DMX_RX_PIN);
  Serial.println("  Using DMX_NUM_1");
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  // Try to install DMX driver
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX Failed!");
    Serial.println("   Will continue with DFPlayer only");
    dmxEnabled = false;
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  dmxEnabled = true;
  
  Serial.println("✓ DMX Ready");
  Serial.println();
}

void startShow() {
  Serial.println("\n▶️ STARTING SHOW!");
  
  if (dfPlayerReady) {
    Serial.println("🎵 Starting music playback...");
    dfPlayer.play(1);
    delay(100);
    
    // Check if music is playing
    int state = dfPlayer.readState();
    Serial.printf("   DFPlayer state: %d\n", state);
    Serial.println("   Music: 001.mp3");
  } else {
    Serial.println("🎵 Music: DISABLED (DFPlayer not ready)");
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
    dfPlayer.pause();
  }
  
  isPlaying = false;
  memset(dmxData, 0, sizeof(dmxData));
  digitalWrite(LED_STATUS, LOW);
  Serial.println();
}
