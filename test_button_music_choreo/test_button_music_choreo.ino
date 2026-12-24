/*
 * ========================================
 * TEST: 1 BUTTON → MUSIC + CHOREOGRAPHY
 * ========================================
 * 
 * Hardware:
 * - 1× Push Button (GPIO 32) - with pullup resistor
 * - DFPlayer Mini (GPIO 18/19) - WORKING
 * - DMX Output (GPIO 16/17) - via MAX3485
 * 
 * Behavior:
 * - Press button → Play 001.mp3 + Start 4-minute choreography
 * - LED on GPIO 2 blinks when playing
 * 
 * Test Goal:
 * - Verify DFPlayer plays music
 * - Verify DMX choreography runs synchronized for 4 minutes
 * - User hears music from music box via audio cable
 * - User sees fountain pumps/LEDs follow choreography
 */

#include <DFRobotDFPlayerMini.h>
#include <esp_dmx.h>

// ===== PIN CONFIGURATION =====
#define BUTTON_PIN 32            // Push button (with pullup)
#define LED_STATUS 2             // Status LED (blinks when playing)

// DFPlayer Mini
#define DFPLAYER_RX_PIN 19       // ESP32 RX ← DFPlayer TX
#define DFPLAYER_TX_PIN 18       // ESP32 TX → DFPlayer RX

// DMX Output
#define DMX_TX_PIN 16            // → MAX3485 DI
#define DMX_RX_PIN 17            // ← MAX3485 RO
#define DMX_DE_PIN 4             // → MAX3485 DE/RE

// ===== SERIAL & DMX =====
HardwareSerial DFPlayerSerial(1);  // GPIO 18/19
DFRobotDFPlayerMini dfPlayer;
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];

// ===== SHOW STATE =====
bool isPlaying = false;
unsigned long showStartTime = 0;
unsigned long showDuration = 4 * 60 * 1000; // 4 minutes = 240,000 ms
int currentStep = 0;
bool lastButtonState = HIGH;

// ===== CHOREOGRAPHY DATA (4-minute show) =====
// Simple choreography: Wave effect + pump sequences
struct ShowStep {
  unsigned long time;  // ms from start
  uint8_t channel;     // 1-210 (DMX channel)
  uint8_t value;       // 0-255
  bool isRGB;          // true = RGB LED (3 channels), false = pump (1 channel)
  uint8_t r, g, b;     // RGB values (if isRGB=true)
};

// 4-minute choreography pattern (simplified for test)
ShowStep choreography[] = {
  // === INTRO: Fade in blue LEDs (0-10s) ===
  {0,     1, 0, true, 0, 100, 255},      // Ch1: Blue fade
  {1000,  2, 0, true, 0, 100, 255},      // Ch2: Blue fade
  {2000,  3, 0, true, 0, 100, 255},      // Ch3: Blue fade
  {3000,  4, 0, true, 0, 100, 255},      // Ch4: Blue fade
  {4000,  5, 0, true, 0, 100, 255},      // Ch5: Blue fade
  
  // === START PUMPS (10-20s) ===
  {10000, 11, 180, false, 0, 0, 0},      // Pump 1: 180 speed
  {11000, 12, 180, false, 0, 0, 0},      // Pump 2: 180 speed
  {12000, 13, 180, false, 0, 0, 0},      // Pump 3: 180 speed
  {13000, 14, 180, false, 0, 0, 0},      // Pump 4: 180 speed
  {14000, 15, 180, false, 0, 0, 0},      // Pump 5: 180 speed
  
  // === COLOR CHANGE: Pink (20-40s) ===
  {20000, 1, 0, true, 255, 100, 150},    // Ch1: Pink
  {21000, 2, 0, true, 255, 100, 150},    // Ch2: Pink
  {22000, 3, 0, true, 255, 100, 150},    // Ch3: Pink
  {23000, 4, 0, true, 255, 100, 150},    // Ch4: Pink
  {24000, 5, 0, true, 255, 100, 150},    // Ch5: Pink
  
  // === PUMP BOOST (40-60s) ===
  {40000, 11, 220, false, 0, 0, 0},      // Pump 1: Boost to 220
  {41000, 12, 220, false, 0, 0, 0},      // Pump 2: Boost
  {42000, 13, 220, false, 0, 0, 0},      // Pump 3: Boost
  {43000, 14, 220, false, 0, 0, 0},      // Pump 4: Boost
  {44000, 15, 220, false, 0, 0, 0},      // Pump 5: Boost
  
  // === WAVE EFFECT (60-90s) ===
  {60000, 1, 0, true, 255, 255, 0},      // Ch1: Yellow
  {62000, 2, 0, true, 255, 255, 0},      // Ch2: Yellow
  {64000, 3, 0, true, 255, 255, 0},      // Ch3: Yellow
  {66000, 4, 0, true, 255, 255, 0},      // Ch4: Yellow
  {68000, 5, 0, true, 255, 255, 0},      // Ch5: Yellow
  {70000, 1, 0, true, 0, 0, 0},          // Ch1: Off
  {72000, 2, 0, true, 0, 0, 0},          // Ch2: Off
  {74000, 3, 0, true, 0, 0, 0},          // Ch3: Off
  
  // === PUMPS WAVE (90-120s) ===
  {90000, 11, 255, false, 0, 0, 0},      // Pump 1: Max
  {92000, 12, 255, false, 0, 0, 0},      // Pump 2: Max
  {94000, 13, 255, false, 0, 0, 0},      // Pump 3: Max
  {96000, 14, 255, false, 0, 0, 0},      // Pump 4: Max
  {98000, 15, 255, false, 0, 0, 0},      // Pump 5: Max
  {100000, 11, 100, false, 0, 0, 0},     // Pump 1: Drop
  {102000, 12, 100, false, 0, 0, 0},     // Pump 2: Drop
  {104000, 13, 100, false, 0, 0, 0},     // Pump 3: Drop
  
  // === BUILD UP: Purple (120-150s) ===
  {120000, 1, 0, true, 180, 50, 255},    // Ch1: Purple
  {122000, 2, 0, true, 180, 50, 255},    // Ch2: Purple
  {124000, 3, 0, true, 180, 50, 255},    // Ch3: Purple
  {126000, 4, 0, true, 180, 50, 255},    // Ch4: Purple
  {128000, 5, 0, true, 180, 50, 255},    // Ch5: Purple
  
  // === PEAK: All pumps max (150-180s) ===
  {150000, 11, 255, false, 0, 0, 0},     // All pumps max
  {150000, 12, 255, false, 0, 0, 0},
  {150000, 13, 255, false, 0, 0, 0},
  {150000, 14, 255, false, 0, 0, 0},
  {150000, 15, 255, false, 0, 0, 0},
  
  // === SLOW DOWN (180-210s) ===
  {180000, 11, 150, false, 0, 0, 0},     // Pumps slow down
  {180000, 12, 150, false, 0, 0, 0},
  {180000, 13, 150, false, 0, 0, 0},
  {180000, 14, 150, false, 0, 0, 0},
  {180000, 15, 150, false, 0, 0, 0},
  
  // === FINALE: Fade to off (210-240s) ===
  {210000, 1, 0, true, 0, 0, 0},         // All LEDs off
  {210000, 2, 0, true, 0, 0, 0},
  {210000, 3, 0, true, 0, 0, 0},
  {210000, 4, 0, true, 0, 0, 0},
  {210000, 5, 0, true, 0, 0, 0},
  {220000, 11, 0, false, 0, 0, 0},       // All pumps off
  {220000, 12, 0, false, 0, 0, 0},
  {220000, 13, 0, false, 0, 0, 0},
  {220000, 14, 0, false, 0, 0, 0},
  {220000, 15, 0, false, 0, 0, 0},
};

const int choreographySteps = sizeof(choreography) / sizeof(ShowStep);

// ===== FORWARD DECLARATIONS =====
void setupDMX();
void setupDFPlayer();
void startShow();
void stopShow();
void updateChoreography();
void updateDMX();

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("TEST: BUTTON → MUSIC + CHOREOGRAPHY");
  Serial.println("========================================");
  Serial.println("Hardware:");
  Serial.println("- Button: GPIO 32 (with pullup)");
  Serial.println("- DFPlayer: GPIO 18/19");
  Serial.println("- DMX: GPIO 16/17 via MAX3485");
  Serial.println("- LED: GPIO 2 (status)");
  Serial.println();
  
  // Setup pins
  pinMode(BUTTON_PIN, INPUT_PULLUP);  // Button with internal pullup
  pinMode(LED_STATUS, OUTPUT);
  digitalWrite(LED_STATUS, LOW);
  
  // Setup DMX
  setupDMX();
  
  // Setup DFPlayer
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("✓ SYSTEM READY!");
  Serial.println("Press button to start show:");
  Serial.println("  → Play 001.mp3 (4 minutes)");
  Serial.println("  → Start choreography (4 minutes)");
  Serial.println("========================================\n");
}

// ===== MAIN LOOP =====
void loop() {
  // Read button (with debounce)
  bool buttonState = digitalRead(BUTTON_PIN);
  
  if (buttonState == LOW && lastButtonState == HIGH) {
    delay(50);  // Debounce
    buttonState = digitalRead(BUTTON_PIN);
    
    if (buttonState == LOW) {
      if (!isPlaying) {
        startShow();
      } else {
        stopShow();
      }
    }
  }
  
  lastButtonState = buttonState;
  
  // Update choreography (if playing)
  if (isPlaying) {
    unsigned long elapsed = millis() - showStartTime;
    
    // Check if show finished (4 minutes)
    if (elapsed >= showDuration) {
      stopShow();
      Serial.println("✅ Show completed (4 minutes)");
    } else {
      updateChoreography();
      
      // Blink LED while playing
      if ((millis() / 500) % 2 == 0) {
        digitalWrite(LED_STATUS, HIGH);
      } else {
        digitalWrite(LED_STATUS, LOW);
      }
    }
  }
  
  // Check DFPlayer feedback
  if (dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    int value = dfPlayer.read();
    
    if (type == DFPlayerPlayFinished) {
      Serial.printf("✅ Music finished (track %d)\n", value);
    } else if (type == DFPlayerError) {
      Serial.printf("❌ DFPlayer Error: %d\n", value);
    }
  }
  
  delay(10);
}

// ===== SETUP DMX =====
void setupDMX() {
  Serial.println("Setting up DMX...");
  
  pinMode(DMX_DE_PIN, OUTPUT);
  digitalWrite(DMX_DE_PIN, HIGH);  // TX mode
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX Driver Failed!");
    while (true) delay(1000);
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  Serial.println("✓ DMX Ready (GPIO 16/17 via MAX3485)");
  Serial.println("  210 channels = 7 decoders × 30 channels");
  Serial.println();
}

// ===== SETUP DFPLAYER =====
void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer FAILED!");
    Serial.println("   Check:");
    Serial.println("   1. SD card inserted (FAT32)");
    Serial.println("   2. File 001.mp3 exists");
    Serial.println("   3. Wiring: RX→19, TX→18");
    Serial.println("   4. Power: 5V");
    Serial.println();
    Serial.println("⚠️  Continuing without DFPlayer...");
    Serial.println("   (Choreography will still work)");
    return;
  }
  
  dfPlayer.volume(25);  // 0-30 volume
  dfPlayer.EQ(0);       // Normal EQ
  
  Serial.println("✓ DFPlayer Ready");
  Serial.println("  Volume: 25/30");
  Serial.println("  File: 001.mp3");
  Serial.println();
  
  // Wait for SD card
  delay(2000);
}

// ===== START SHOW =====
void startShow() {
  Serial.println("\n▶️ STARTING SHOW!");
  Serial.println("========================================");
  
  // Play music
  dfPlayer.play(1);
  Serial.println("🎵 Playing: 001.mp3 (4 minutes)");
  Serial.println("   → Check music box for audio!");
  Serial.println();
  
  // Start choreography
  isPlaying = true;
  showStartTime = millis();
  currentStep = 0;
  
  Serial.printf("💃 Choreography: %d steps over 4 minutes\n", choreographySteps);
  Serial.println("   → Watch DMX outputs for fountain!");
  Serial.println("========================================\n");
  
  digitalWrite(LED_STATUS, HIGH);
}

// ===== STOP SHOW =====
void stopShow() {
  Serial.println("\n⏹️ STOPPING SHOW");
  Serial.println("========================================");
  
  // Stop music
  dfPlayer.pause();
  Serial.println("🎵 Music stopped");
  
  // Stop choreography
  isPlaying = false;
  currentStep = 0;
  
  // Turn off all DMX channels
  memset(dmxData, 0, sizeof(dmxData));
  updateDMX();
  
  Serial.println("💃 Choreography stopped");
  Serial.println("💡 All DMX channels off");
  Serial.println("========================================\n");
  
  digitalWrite(LED_STATUS, LOW);
}

// ===== UPDATE CHOREOGRAPHY =====
void updateChoreography() {
  unsigned long elapsed = millis() - showStartTime;
  
  // Check if we have more steps to execute
  if (currentStep >= choreographySteps) {
    return;  // All steps executed
  }
  
  // Check if it's time to execute next step
  ShowStep* step = &choreography[currentStep];
  
  if (elapsed >= step->time) {
    // Execute step
    int dmxChannel = step->channel;
    
    if (step->isRGB) {
      // RGB LED (3 DMX channels)
      int dmxBase = (dmxChannel - 1) * 3;
      dmxData[dmxBase + 1] = step->r;
      dmxData[dmxBase + 2] = step->g;
      dmxData[dmxBase + 3] = step->b;
      
      Serial.printf("[%lu ms] Ch%d RGB: (%d,%d,%d)\n", 
                    elapsed, dmxChannel, step->r, step->g, step->b);
    } else {
      // Pump (1 DMX channel)
      dmxData[dmxChannel] = step->value;
      
      Serial.printf("[%lu ms] Ch%d Pump: %d\n", 
                    elapsed, dmxChannel, step->value);
    }
    
    // Update DMX output
    updateDMX();
    
    // Move to next step
    currentStep++;
    
    // Show progress
    int progress = (currentStep * 100) / choreographySteps;
    Serial.printf("Progress: %d%% (%d/%d steps)\n", 
                  progress, currentStep, choreographySteps);
  }
}

// ===== UPDATE DMX OUTPUT =====
void updateDMX() {
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}
