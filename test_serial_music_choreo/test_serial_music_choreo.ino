/*
 * ========================================
 * TEST: SERIAL COMMAND → MUSIC + CHOREOGRAPHY
 * ========================================
 * 
 * Features:
 * - Ketik "1" di Serial Monitor → Play music + choreography
 * - Ketik "s" di Serial Monitor → Stop all
 * - Music: 001.mp3 (3 minutes 35 seconds EXACT!)
 * - Choreography: DMX synchronized (3:35)
 * - LED status blinks when playing
 * 
 * Hardware Wiring:
 * ================
 * 
 * DFPlayer Mini MP3:
 *   ESP32 GPIO 27 → DFPlayer RX (pin 2)
 *   ESP32 GPIO 14 → DFPlayer TX (pin 3)
 *   ESP32 5V      → DFPlayer VCC
 *   ESP32 GND     → DFPlayer GND
 *   DFPlayer SPK+ → Music Box +
 *   DFPlayer SPK- → Music Box -
 * 
 * MAX3485 DMX Module (3.3V version):
 *   ESP32 3V3     → MAX3485 VCC (HARUS 3.3V!)
 *   ESP32 GND     → MAX3485 GND
 *   ESP32 GPIO 16 → MAX3485 RXD (CROSSED!)
 *   ESP32 GPIO 17 → MAX3485 TXD (CROSSED!)
 *   MAX3485 A     → DMX Data+ (XLR pin 3)
 *   MAX3485 B     → DMX Data- (XLR pin 2)
 * 
 * CATATAN PENTING:
 * - TX/RX harus CROSSED (silang):
 *   ESP32 TX (GPIO 16) → Module RXD ✅
 *   ESP32 RX (GPIO 17) → Module TXD ✅
 * - MAX3485 pakai 3.3V (dari pin 3V3), BUKAN 5V!
 * - DFPlayer pakai 5V (dari pin 5V atau VIN)
 * 
 * Author: Kiro AI
 * Date: 2026-11-25
 */

#include <DFRobotDFPlayerMini.h>
#include <esp_dmx.h>

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2             // Status LED (blinks when playing)

// DFPlayer Mini (Serial2 - Different from DMX!)
#define DFPLAYER_RX_PIN 27       // ESP32 RX ← DFPlayer TX (GPIO 27)
#define DFPLAYER_TX_PIN 14       // ESP32 TX → DFPlayer RX (GPIO 14)

// DMX Output via MAX3485 Module (Same pins as working MQTT version!)
#define DMX_TX_PIN 16            // → MAX3485 TXD (SAME AS MQTT VERSION!)
#define DMX_RX_PIN 17            // ← MAX3485 RXD (SAME AS MQTT VERSION!)
// No DE pin needed - module handles direction automatically

// ===== SERIAL & DMX =====
HardwareSerial DFPlayerSerial(2);  // GPIO 27/14 (Serial2)
DFRobotDFPlayerMini dfPlayer;
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];

// ===== SHOW STATE =====
bool isPlaying = false;
unsigned long showStartTime = 0;
unsigned long showDuration = 215000; // 3 min 35 sec = 215,000 ms (EXACT!)
int currentStep = 0;
int currentVolume = 25;

// ===== CHOREOGRAPHY DATA (3 min 35 sec = 215 seconds) =====
// Wave effect + pump sequences synchronized with music
struct ShowStep {
  unsigned long time;  // ms from start
  uint8_t channel;     // 1-210 (DMX channel)
  uint8_t value;       // 0-255
  bool isRGB;          // true = RGB LED (3 channels), false = pump (1 channel)
  uint8_t r, g, b;     // RGB values (if isRGB=true)
};

// Choreography: 215 seconds (3:35) EXACT
ShowStep choreography[] = {
  // === INTRO: Fade in blue LEDs (0-10s) ===
  {0,     1, 0, true, 0, 100, 255},
  {1000,  2, 0, true, 0, 100, 255},
  {2000,  3, 0, true, 0, 100, 255},
  {3000,  4, 0, true, 0, 100, 255},
  {4000,  5, 0, true, 0, 100, 255},
  {5000,  6, 0, true, 0, 100, 255},
  {6000,  7, 0, true, 0, 100, 255},
  {7000,  8, 0, true, 0, 100, 255},
  
  // === START PUMPS (10-25s) ===
  {10000, 11, 180, false, 0, 0, 0},
  {11000, 12, 180, false, 0, 0, 0},
  {12000, 13, 180, false, 0, 0, 0},
  {13000, 14, 180, false, 0, 0, 0},
  {14000, 15, 180, false, 0, 0, 0},
  {15000, 16, 180, false, 0, 0, 0},
  {16000, 17, 180, false, 0, 0, 0},
  
  // === COLOR CHANGE: Pink (25-50s) ===
  {25000, 1, 0, true, 255, 100, 150},
  {27000, 2, 0, true, 255, 100, 150},
  {29000, 3, 0, true, 255, 100, 150},
  {31000, 4, 0, true, 255, 100, 150},
  {33000, 5, 0, true, 255, 100, 150},
  {35000, 6, 0, true, 255, 100, 150},
  {37000, 7, 0, true, 255, 100, 150},
  {39000, 8, 0, true, 255, 100, 150},
  
  // === PUMP BOOST (50-70s) ===
  {50000, 11, 220, false, 0, 0, 0},
  {52000, 12, 220, false, 0, 0, 0},
  {54000, 13, 220, false, 0, 0, 0},
  {56000, 14, 220, false, 0, 0, 0},
  {58000, 15, 220, false, 0, 0, 0},
  {60000, 16, 220, false, 0, 0, 0},
  {62000, 17, 220, false, 0, 0, 0},
  
  // === WAVE EFFECT: Yellow (70-100s) ===
  {70000, 1, 0, true, 255, 255, 0},
  {72000, 2, 0, true, 255, 255, 0},
  {74000, 3, 0, true, 255, 255, 0},
  {76000, 4, 0, true, 255, 255, 0},
  {78000, 5, 0, true, 255, 255, 0},
  {80000, 1, 0, true, 0, 0, 0},      // Off
  {82000, 2, 0, true, 0, 0, 0},
  {84000, 3, 0, true, 0, 0, 0},
  {86000, 4, 0, true, 0, 0, 0},
  {88000, 5, 0, true, 0, 0, 0},
  
  // === PUMPS WAVE (100-130s) ===
  {100000, 11, 255, false, 0, 0, 0}, // Max
  {102000, 12, 255, false, 0, 0, 0},
  {104000, 13, 255, false, 0, 0, 0},
  {106000, 14, 255, false, 0, 0, 0},
  {108000, 15, 255, false, 0, 0, 0},
  {110000, 11, 100, false, 0, 0, 0}, // Drop
  {112000, 12, 100, false, 0, 0, 0},
  {114000, 13, 100, false, 0, 0, 0},
  {116000, 14, 100, false, 0, 0, 0},
  {118000, 15, 100, false, 0, 0, 0},
  
  // === BUILD UP: Purple (130-160s) ===
  {130000, 1, 0, true, 180, 50, 255},
  {132000, 2, 0, true, 180, 50, 255},
  {134000, 3, 0, true, 180, 50, 255},
  {136000, 4, 0, true, 180, 50, 255},
  {138000, 5, 0, true, 180, 50, 255},
  {140000, 6, 0, true, 180, 50, 255},
  {142000, 7, 0, true, 180, 50, 255},
  {144000, 8, 0, true, 180, 50, 255},
  
  // === PEAK: All pumps max (160-180s) ===
  {160000, 11, 255, false, 0, 0, 0},
  {160000, 12, 255, false, 0, 0, 0},
  {160000, 13, 255, false, 0, 0, 0},
  {160000, 14, 255, false, 0, 0, 0},
  {160000, 15, 255, false, 0, 0, 0},
  {160000, 16, 255, false, 0, 0, 0},
  {160000, 17, 255, false, 0, 0, 0},
  
  // === SLOW DOWN (180-200s) ===
  {180000, 11, 150, false, 0, 0, 0},
  {180000, 12, 150, false, 0, 0, 0},
  {180000, 13, 150, false, 0, 0, 0},
  {180000, 14, 150, false, 0, 0, 0},
  {180000, 15, 150, false, 0, 0, 0},
  {185000, 11, 80, false, 0, 0, 0},
  {185000, 12, 80, false, 0, 0, 0},
  {185000, 13, 80, false, 0, 0, 0},
  
  // === FINALE: Fade to off (200-215s = 3:35 EXACT!) ===
  {200000, 1, 0, true, 0, 0, 0},
  {201000, 2, 0, true, 0, 0, 0},
  {202000, 3, 0, true, 0, 0, 0},
  {203000, 4, 0, true, 0, 0, 0},
  {204000, 5, 0, true, 0, 0, 0},
  {205000, 6, 0, true, 0, 0, 0},
  {206000, 7, 0, true, 0, 0, 0},
  {207000, 8, 0, true, 0, 0, 0},
  {208000, 11, 0, false, 0, 0, 0},
  {209000, 12, 0, false, 0, 0, 0},
  {210000, 13, 0, false, 0, 0, 0},
  {211000, 14, 0, false, 0, 0, 0},
  {212000, 15, 0, false, 0, 0, 0},
  {213000, 16, 0, false, 0, 0, 0},
  {214000, 17, 0, false, 0, 0, 0},
  {215000, 18, 0, false, 0, 0, 0},  // Last step at 3:35 EXACT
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
  Serial.println("TEST: SERIAL → MUSIC + CHOREOGRAPHY");
  Serial.println("========================================");
  Serial.println("Hardware Wiring:");
  Serial.println("- DFPlayer: GPIO 27 (TX) + 14 (RX), Power: 5V");
  Serial.println("- MAX3485: GPIO 16 (TX) + 17 (RX), Power: 3.3V");
  Serial.println("            ⚠️  TX/RX CROSSED!");
  Serial.println("            ESP32 TX(16)→Module RXD");
  Serial.println("            ESP32 RX(17)→Module TXD");
  Serial.println("- LED Status: GPIO 2");
  Serial.println();
  
  // Setup LED
  pinMode(LED_STATUS, OUTPUT);
  digitalWrite(LED_STATUS, LOW);
  
  // Setup DMX
  setupDMX();
  
  // Setup DFPlayer
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("✓ SYSTEM READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Start show (music + choreography 3:35)");
  Serial.println("  s = Stop show");
  Serial.println("  + = Volume up");
  Serial.println("  - = Volume down");
  Serial.println("========================================\n");
}

// ===== MAIN LOOP =====
void loop() {
  // Handle serial commands
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();  // Clear buffer
    
    Serial.printf("\n> Command: %c\n", cmd);
    
    switch (cmd) {
      case '1':
        if (!isPlaying) {
          startShow();
        } else {
          Serial.println("⚠️  Show already playing!");
        }
        break;
        
      case 's':
      case 'S':
        if (isPlaying) {
          stopShow();
        } else {
          Serial.println("⚠️  No show playing!");
        }
        break;
        
      case '+':
        currentVolume++;
        if (currentVolume > 30) currentVolume = 30;
        dfPlayer.volume(currentVolume);
        Serial.printf("🔊 Volume: %d/30\n", currentVolume);
        break;
        
      case '-':
        currentVolume--;
        if (currentVolume < 0) currentVolume = 0;
        dfPlayer.volume(currentVolume);
        Serial.printf("🔉 Volume: %d/30\n", currentVolume);
        break;
        
      default:
        Serial.println("❌ Unknown command");
        break;
    }
  }
  
  // Update choreography (if playing)
  if (isPlaying) {
    unsigned long elapsed = millis() - showStartTime;
    
    // Check if show finished (3 minutes 35 seconds)
    if (elapsed >= showDuration) {
      stopShow();
      Serial.println("\n✅ Show completed (3:35 - EXACT!)");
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
    } else if (type == DFPlayerCardRemoved) {
      Serial.println("⚠️  SD Card removed!");
    }
  }
  
  delay(10);
}

// ===== DMX STATE =====
bool dmxEnabled = false;

// ===== SETUP DMX =====
void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.println("  Pins: TX=GPIO16, RX=GPIO17");
  Serial.println("  ⚠️  WIRING CHECK:");
  Serial.println("     ESP32 GPIO 16 → MAX3485 RXD (CROSSED!)");
  Serial.println("     ESP32 GPIO 17 → MAX3485 TXD (CROSSED!)");
  Serial.println("     MAX3485 VCC   → ESP32 3V3 (NOT 5V!)");
  Serial.println();
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX Driver Failed!");
    Serial.println("   Possible causes:");
    Serial.println("   1. Wrong pins (check GPIO 16/17)");
    Serial.println("   2. MAX3485 no power (check 3.3V)");
    Serial.println("   3. TX/RX not crossed");
    Serial.println();
    Serial.println("   Continuing without DMX...");
    Serial.println("   (Choreography will show in Serial only)");
    Serial.println();
    dmxEnabled = false;
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);  // -1 = no DE pin
  dmxEnabled = true;
  
  Serial.println("✓ DMX Ready!");
  Serial.println("  210 channels = 7 decoders × 30 channels");
  Serial.println("  Waiting for command...");
  Serial.println();
}

// ===== SETUP DFPLAYER =====
void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  Serial.println("  Pins: TX=GPIO27, RX=GPIO14");
  Serial.println("  ⚠️  WIRING CHECK:");
  Serial.println("     ESP32 GPIO 27 → DFPlayer RX (pin 2)");
  Serial.println("     ESP32 GPIO 14 → DFPlayer TX (pin 3)");
  Serial.println("     DFPlayer VCC  → ESP32 5V (or VIN)");
  Serial.println();
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer FAILED!");
    Serial.println("   Check:");
    Serial.println("   1. SD card inserted (FAT32)");
    Serial.println("   2. File 001.mp3 exists in root");
    Serial.println("   3. Wiring: GPIO27→RX, GPIO14→TX");
    Serial.println("   4. Power: 5V to VCC");
    Serial.println();
    Serial.println("⚠️  Continuing without DFPlayer...");
    Serial.println("   (Choreography will still work)");
    Serial.println();
    return;
  }
  
  dfPlayer.volume(currentVolume);  // 0-30 volume
  dfPlayer.EQ(0);                  // Normal EQ
  
  Serial.println("✓ DFPlayer Ready!");
  Serial.printf("  Volume: %d/30\n", currentVolume);
  Serial.println("  File: 001.mp3");
  Serial.println();
  
  // Wait for SD card to stabilize
  Serial.println("Waiting 3 seconds for SD card...");
  delay(3000);
  Serial.println("✓ Ready!");
  Serial.println();
}

// ===== START SHOW =====
void startShow() {
  Serial.println("\n▶️ STARTING SHOW!");
  Serial.println("========================================");
  
  // Play music
  dfPlayer.play(1);
  Serial.println("🎵 Playing: 001.mp3 (3 minutes 35 seconds)");
  Serial.println("   → Check speaker/music box for audio!");
  Serial.println();
  
  // Start choreography
  isPlaying = true;
  showStartTime = millis();
  currentStep = 0;
  
  Serial.printf("💃 Choreography: %d steps over 3:35 (215 seconds)\n", choreographySteps);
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
    
    // Show progress every 10 steps
    if (currentStep % 10 == 0) {
      int progress = (currentStep * 100) / choreographySteps;
      Serial.printf("Progress: %d%% (%d/%d steps)\n", 
                    progress, currentStep, choreographySteps);
    }
  }
}

// ===== UPDATE DMX OUTPUT =====
void updateDMX() {
  if (!dmxEnabled) return;  // Skip if DMX not available
  
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}
