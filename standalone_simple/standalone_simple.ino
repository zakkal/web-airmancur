/*
 * ========================================
 * STANDALONE FOUNTAIN CONTROLLER - SIMPLE VERSION
 * ========================================
 * 
 * Features:
 * - Press button or type "1" → Play music + choreography (3:35)
 * - Type "s" → Stop all
 * - NO WiFi, NO web, NO complexity
 * - Uses SAME DMX mapping as working MQTT code
 * 
 * Hardware:
 * - ESP32 DevKit
 * - DFPlayer Mini (GPIO 27/14) - Music playback
 * - MAX3485 (GPIO 16/17) - DMX output
 * - Button (GPIO 32) - Start show [OPTIONAL]
 * - LED (GPIO 2) - Status indicator
 * 
 * Setup:
 * 1. Upload code
 * 2. Type "1" in Serial Monitor → Show starts!
 * 3. Music plays 3:35, lights dance, pumps run
 * 
 * Author: Kiro AI
 * Date: 2026-11-25
 */

#include <DFRobotDFPlayerMini.h>
#include <esp_dmx.h>

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2
#define BUTTON_PIN 32            // Optional: Hardware button to start show

// DFPlayer Mini
#define DFPLAYER_RX_PIN 27
#define DFPLAYER_TX_PIN 14

// DMX Output (SAME AS WORKING MQTT CODE!)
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
const unsigned long showDuration = 215000; // 3 min 35 sec EXACT
int currentVolume = 25;

// ===== WAVE CHOREOGRAPHY (PUMP) =====
// Sequential wave effect untuk PUMPS (Decoder 1)
// Wave Ch1->30 (1 DMX channel per pump)
// Duration: 3 minutes 35 seconds (215000 ms)

int waveDirection = 1;        // 1 = forward, -1 = reverse
int currentChannel = 1;       // Current DMX channel (1-30)
unsigned long lastWaveStep = 0;
const int waveDelay = 100;    // Delay between pumps (ms)
bool waveAllOff = false;      // Flag: semua mati sebelum balik direction

// Wave settings - PUMP
const int waveValue = 255;    // Pump speed (0-255)
const int waveStartCh = 1;    // Start channel (Decoder 1, DMX 1)
const int waveEndCh = 30;     // End channel (Decoder 1, DMX 30)

// ===== FORWARD DECLARATIONS =====
void setupDMX();
void setupDFPlayer();
void startShow();
void stopShow();
void updateShow();
void updateDMX();
void checkButton();

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN CONTROLLER");
  Serial.println("========================================");
  Serial.println("Version: Simple (No WiFi/MQTT)");
  Serial.println("Show: 3 minutes 35 seconds");
  Serial.println();
  
 
  pinMode(LED_STATUS, OUTPUT);
  digitalWrite(LED_STATUS, LOW);
  
  
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Setup DMX
  setupDMX();
  
  // Setup DFPlayer
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("✓ READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Start show (3:35)");
  Serial.println("  s = Stop");
  Serial.println("  + = Volume up");
  Serial.println("  - = Volume down");
  Serial.println();
  Serial.println("Or press button to start!");
  Serial.println("========================================\n");
}

// ===== MAIN LOOP =====
void loop() {
  // Check button
  checkButton();
  
  // Check serial commands
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    Serial.printf("\n> Command: %c\n", cmd);
    
    if (cmd == '1' && !isPlaying) {
      startShow();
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
      Serial.println("\n✅ Show completed! (3:35 exact)\n");
    } else {
      updateShow();
      
      // Blink LED
      digitalWrite(LED_STATUS, (millis() / 500) % 2);
    }
  }
  
  // Send DMX continuously (even when not playing) - SAME AS MQTT CODE!
  updateDMX();
  
  // Check DFPlayer feedback
  if (dfPlayerReady && dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    if (type == DFPlayerPlayFinished) {
      Serial.println("🎵 Music finished");
    } else if (type == DFPlayerError) {
      Serial.printf("❌ DFPlayer Error: %d\n", dfPlayer.read());
    }
  }
  
  delay(10);
}

// ===== SETUP DMX =====
void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.println("  TX: GPIO 16");
  Serial.println("  RX: GPIO 17");
  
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
  
  bool reading = digitalRead(BUTTON_PIN);
  
  if (reading != lastState) {
    lastDebounce = millis();
  }
  
  if ((millis() - lastDebounce) > 50) {
    if (reading == LOW && lastState == HIGH && !isPlaying) {
      Serial.println("\n🔘 Button pressed!");
      startShow();
    }
  }
  
  lastState = reading;
}

// ===== START SHOW =====
void startShow() {
  Serial.println("\n▶️ STARTING PUMP WAVE SHOW!");
  Serial.println("========================================");
  
  // Play music
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Music: 001.mp3 (3:35)");
  } else {
    Serial.println("🎵 Music: DISABLED");
  }
  
  // Start wave choreography
  isPlaying = true;
  showStartTime = millis();
  
  // Reset wave state
  waveDirection = 1;
  currentChannel = waveStartCh;
  lastWaveStep = 0;
  waveAllOff = false;
  
  Serial.println("💃 Pump Wave Choreography:");
  Serial.println("   Decoder 1 (Pumps): DMX 1-30");
  Serial.printf("   Pump Speed: %d/255\n", waveValue);
  Serial.println("   Ch1→Ch30 (forward), ALL OFF");
  Serial.println("   Ch30→Ch1 (reverse), ALL OFF");
  Serial.println("   LOOP for 3:35!");
  
  if (dmxEnabled) {
    Serial.println("💡 DMX: Sending to Decoder 1 (Pumps)");
  } else {
    Serial.println("💡 DMX: DISABLED");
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
  
  // Reset wave state
  waveDirection = 1;
  currentChannel = waveStartCh;
  waveAllOff = false;
  
  // Turn off all DMX
  memset(dmxData, 0, sizeof(dmxData));
  updateDMX();
  
  digitalWrite(LED_STATUS, LOW);
  
  Serial.println("All off\n");
}

// ===== UPDATE SHOW (PUMP WAVE EFFECT) =====
void updateShow() {
  unsigned long now = millis();
  
  // Check if it's time for next wave step
  if (now - lastWaveStep < waveDelay) {
    return;  // Not yet
  }
  
  lastWaveStep = now;
  
  // === STATE: ALL OFF (between forward and reverse) ===
  if (waveAllOff) {
    // Turn off all channels
    for (int ch = waveStartCh; ch <= waveEndCh; ch++) {
      dmxData[ch] = 0;
    }
    
    Serial.println(">>> ALL PUMPS OFF");
    
    // Switch direction
    if (waveDirection == 1) {
      // Was forward, now go reverse
      waveDirection = -1;
      currentChannel = waveEndCh;  // Start from 30
      Serial.println(">>> Direction: REVERSE (Ch30→Ch1)");
    } else {
      // Was reverse, now go forward again
      waveDirection = 1;
      currentChannel = waveStartCh;  // Start from 1
      Serial.println(">>> Direction: FORWARD (Ch1→Ch30)");
    }
    
    waveAllOff = false;
    return;
  }
  
  // === STATE: WAVE IN PROGRESS ===
  
  // Turn on current channel (pump)
  dmxData[currentChannel] = waveValue;
  
  Serial.printf("[%lu ms] Pump Wave: DMX Ch%d = %d (%s)\n", 
                millis() - showStartTime,
                currentChannel,
                waveValue,
                (waveDirection == 1) ? "FORWARD" : "REVERSE");
  
  // Move to next channel
  currentChannel += waveDirection;
  
  // Check if wave completed (reached end)
  if (waveDirection == 1 && currentChannel > waveEndCh) {
    // Forward wave completed (reached 30)
    Serial.println(">>> FORWARD wave complete!");
    waveAllOff = true;  // Next step: turn all off
  } 
  else if (waveDirection == -1 && currentChannel < waveStartCh) {
    // Reverse wave completed (reached 1)
    Serial.println(">>> REVERSE wave complete!");
    waveAllOff = true;  // Next step: turn all off
  }
  
  // DMX will be sent continuously in main loop()
}

// ===== UPDATE DMX (CONTINUOUS SEND - SAME AS MQTT CODE!) =====
void updateDMX() {
  if (!dmxEnabled) return;
  
  // Send DMX continuously (like MQTT version that works!)
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  // Debug: Print first 30 channels occasionally
  static unsigned long lastDebug = 0;
  if (millis() - lastDebug > 1000) {  // Every 1 second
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
