/*
 * ========================================
 * TEST: MUSIC ONLY (NO DMX - SAFE VERSION)
 * ========================================
 * 
 * Features:
 * - Ketik "1" di Serial Monitor → Play music
 * - Ketik "s" di Serial Monitor → Stop
 * - Music: 001.mp3 (3 min 35 sec)
 * - Choreography: PRINTED to Serial (no DMX output)
 * - LED status blinks when playing
 * 
 * Hardware:
 * - ESP32 DevKit
 * - DFPlayer Mini (GPIO 18/19) - WORKING
 * - LED status (GPIO 2)
 * 
 * NO DMX LIBRARY = NO CRASH!
 * 
 * Author: Kiro AI
 * Date: 2026-11-25
 */

#include <DFRobotDFPlayerMini.h>

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2             // Status LED (blinks when playing)

// DFPlayer Mini
#define DFPLAYER_RX_PIN 19       // ESP32 RX ← DFPlayer TX
#define DFPLAYER_TX_PIN 18       // ESP32 TX → DFPlayer RX

// ===== SERIAL =====
HardwareSerial DFPlayerSerial(1);  // GPIO 18/19
DFRobotDFPlayerMini dfPlayer;

// ===== SHOW STATE =====
bool isPlaying = false;
unsigned long showStartTime = 0;
unsigned long showDuration = 215000; // 3 min 35 sec = 215,000 ms (EXACT!)
int currentStep = 0;
int currentVolume = 25;

// ===== CHOREOGRAPHY DATA (3 min 35 sec = 215 seconds) =====
struct ShowStep {
  unsigned long time;  // ms from start
  uint8_t channel;     // 1-210 (DMX channel)
  uint8_t value;       // 0-255
  bool isRGB;          // true = RGB LED (3 channels), false = pump (1 channel)
  uint8_t r, g, b;     // RGB values (if isRGB=true)
};

// Choreography: 215 seconds (3:35) EXACT
ShowStep choreography[] = {
  {0,     1, 0, true, 0, 100, 255},
  {1000,  2, 0, true, 0, 100, 255},
  {2000,  3, 0, true, 0, 100, 255},
  {3000,  4, 0, true, 0, 100, 255},
  {4000,  5, 0, true, 0, 100, 255},
  {5000,  6, 0, true, 0, 100, 255},
  {10000, 11, 180, false, 0, 0, 0},
  {11000, 12, 180, false, 0, 0, 0},
  {12000, 13, 180, false, 0, 0, 0},
  {25000, 1, 0, true, 255, 100, 150},
  {27000, 2, 0, true, 255, 100, 150},
  {50000, 11, 220, false, 0, 0, 0},
  {52000, 12, 220, false, 0, 0, 0},
  {70000, 1, 0, true, 255, 255, 0},
  {72000, 2, 0, true, 255, 255, 0},
  {100000, 11, 255, false, 0, 0, 0},
  {102000, 12, 255, false, 0, 0, 0},
  {130000, 1, 0, true, 180, 50, 255},
  {132000, 2, 0, true, 180, 50, 255},
  {160000, 11, 255, false, 0, 0, 0},
  {160000, 12, 255, false, 0, 0, 0},
  {180000, 11, 150, false, 0, 0, 0},
  {200000, 1, 0, true, 0, 0, 0},
  {201000, 2, 0, true, 0, 0, 0},
  {208000, 11, 0, false, 0, 0, 0},
  {209000, 12, 0, false, 0, 0, 0},
  {215000, 18, 0, false, 0, 0, 0},  // Last step at 3:35 EXACT
};

const int choreographySteps = sizeof(choreography) / sizeof(ShowStep);

// ===== FORWARD DECLARATIONS =====
void setupDFPlayer();
void startShow();
void stopShow();
void updateChoreography();

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("TEST: MUSIC ONLY (NO DMX)");
  Serial.println("========================================");
  Serial.println("Hardware:");
  Serial.println("- DFPlayer: GPIO 18/19");
  Serial.println("- LED: GPIO 2 (status)");
  Serial.println("- DMX: DISABLED (to prevent crash)");
  Serial.println();
  
  // Setup LED
  pinMode(LED_STATUS, OUTPUT);
  digitalWrite(LED_STATUS, LOW);
  
  // Setup DFPlayer
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("✓ SYSTEM READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Start show (music + choreography log)");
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
    
    // Check if show finished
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
    return;
  }
  
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  
  Serial.println("✓ DFPlayer Ready");
  Serial.printf("  Volume: %d/30\n", currentVolume);
  Serial.println("  File: 001.mp3");
  Serial.println();
  
  // Wait for SD card
  Serial.println("Waiting 5 seconds for SD card...");
  delay(5000);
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
  Serial.println("   → Will print to Serial (NO DMX output)");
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
  
  Serial.println("💃 Choreography stopped");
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
    // Print choreography step (NO DMX output)
    int dmxChannel = step->channel;
    
    if (step->isRGB) {
      // RGB LED
      Serial.printf("[%lu ms] Ch%d RGB: (%d,%d,%d)\n", 
                    elapsed, dmxChannel, step->r, step->g, step->b);
    } else {
      // Pump
      Serial.printf("[%lu ms] Ch%d Pump: %d\n", 
                    elapsed, dmxChannel, step->value);
    }
    
    // Move to next step
    currentStep++;
    
    // Show progress every 5 steps
    if (currentStep % 5 == 0) {
      int progress = (currentStep * 100) / choreographySteps;
      Serial.printf("Progress: %d%% (%d/%d steps)\n", 
                    progress, currentStep, choreographySteps);
    }
  }
}
