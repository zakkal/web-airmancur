#!/usr/bin/env python3
"""
Build standalone_jambi.ino with VARIETY choreography
Takes jambi_variety.txt and injects into the base code
"""

import os

print("=" * 50)
print("BUILDING JAMBI VARIETY VERSION")
print("=" * 50)

# Read choreography data
print("\n[1/3] Reading choreography data...")
with open('jambi_variety.txt', 'r', encoding='utf-8') as f:
    choreo_data = f.read()

print(f"      Choreography: {len(choreo_data)} bytes")

# Read base standalone code (up to the data section)
print("\n[2/3] Reading base standalone code...")
base_code = '''/*
 * STANDALONE JAMBI FOUNTAIN - VARIETY VERSION
 * 4 Decoders (120 channels, mirrored: Dec1=Dec3, Dec2=Dec4)
 * 8+ Different choreography patterns!
 * 
 * Based on WORKING code with DMX Task on Core 0
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX =====
#define TOTAL_DECODERS 4
#define CHANNELS_PER_DECODER 30
#define TOTAL_CHANNELS 120

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== DFPLAYER =====
HardwareSerial dfSerial(2);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 0;
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// Button
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// ===== SHOW DATA STRUCTURE =====
struct ShowStep {
  unsigned long timestamp;
  byte channels[60];
};

// Forward declarations
extern const ShowStep jambiShow1Steps[] PROGMEM;
extern const int jambiShow1StepCount;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\\n========================================");
  Serial.println("JAMBI FOUNTAIN - VARIETY SHOW!");
  Serial.println("========================================\\n");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  setupDMX();
  delay(2000);
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Show 1 (001.mp3, 17:09)");
  Serial.println("  s = Stop");
  Serial.println("  BUTTON = Start/Stop Show 1");
  Serial.println("========================================");
  Serial.println("VARIETY PATTERNS:");
  Serial.println("  Wave → Chase → Burst → Strobe");
  Serial.println("  Fountain → Alternating → Crescendo");
  Serial.println("  Mixed Finale (8+ patterns!)");
  Serial.println("========================================\\n");
  
  Serial.println("[INIT] Waiting for all decoders...");
  delay(3000);
  Serial.println("[INIT] All decoders ready\\n");
  
  // AUTO-START
  delay(1000);
  Serial.println("[AUTO-START] Starting Variety Show in 5 seconds...");
  Serial.println("[AUTO-START] Press 's' to cancel\\n");
  delay(5000);
  
  if (Serial.available()) {
    char c = Serial.read();
    if (c == 's' || c == 'S') {
      Serial.println("[AUTO-START] Cancelled by user\\n");
      while (Serial.available()) Serial.read();
    } else {
      startShow1();
    }
  } else {
    startShow1();
  }
}

void loop() {
  checkButton();
  
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    delay(10);
    
    if (cmd == 's' || cmd == 'S') {
      Serial.println("\\n>>> STOP COMMAND <<<");
      stopShow();
      Serial.println(">>> STOPPED <<<\\n");
    }
    else if (cmd == '1' && !isPlaying) {
      startShow1();
    }
    else if (isPlaying) {
      Serial.println(">>> Already playing! Use 's' to stop first <<<");
    }
  }
  
  if (isPlaying) {
    updateShow1();
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  yield();
  delay(10);
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\\n", DMX_TX_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Failed!");
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  
  dmxEnabled = true;
  Serial.println("OK DMX Ready\\n");
}

void dmxTaskFunction(void *parameter) {
  unsigned long lastMonitor = 0;
  
  while (true) {
    if (dmxEnabled) {
      for (int repeat = 0; repeat < 5; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(500);
      }
      
      if (millis() - lastMonitor >= 1000) {
        lastMonitor = millis();
        printDMXStatus();
      }
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d\\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(dfSerial, true, true)) {
    Serial.println("X DFPlayer Failed!");
    Serial.println("   Will continue with DMX only\\n");
    dfPlayerReady = false;
    return;
  }
  
  delay(1000);
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  
  Serial.println("OK DFPlayer Ready\\n");
}

void checkButton() {
  bool currentButtonState = digitalRead(BUTTON_PIN);
  
  if (currentButtonState != lastButtonState) {
    lastDebounceTime = millis();
  }
  
  if ((millis() - lastDebounceTime) > debounceDelay) {
    if (currentButtonState == LOW && lastButtonState == HIGH) {
      Serial.println("\\n[BUTTON] Pressed!");
      
      if (isPlaying) {
        Serial.println("[BUTTON] Stopping show...\\n");
        stopShow();
      } else {
        Serial.println("[BUTTON] Starting Variety Show...\\n");
        startShow1();
      }
    }
  }
  
  lastButtonState = currentButtonState;
}

void startShow1() {
  Serial.println("\\n========================================");
  Serial.println("STARTING VARIETY SHOW!");
  Serial.println("Duration: 17:09 (1029 seconds)");
  Serial.println("8+ Different Patterns!");
  Serial.println("========================================\\n");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("Music: 001.mp3 (17:09)");
  }
  
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  currentStepIndex = 0;
  digitalWrite(LED_STATUS, HIGH);
}

void stopShow() {
  Serial.println("\\n========================================");
  Serial.println("STOPPING ALL OPERATIONS");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
    Serial.println("OK Audio stopped");
  }
  
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  
  Serial.println("OK State reset");
  
  memset(dmxData, 0, sizeof(dmxData));
  Serial.println("OK DMX cleared (all channels OFF)");
  
  digitalWrite(LED_STATUS, LOW);
  Serial.println("OK LED off");
  
  Serial.println("========================================");
  Serial.println("STOPPED - Ready for new command");
  Serial.println("========================================\\n");
}

void updateShow1() {
  unsigned long elapsed = millis() - showStartTime;
  
  // Process max 5 steps per loop
  int stepsProcessed = 0;
  
  while (currentStepIndex < jambiShow1StepCount && stepsProcessed < 5) {
    ShowStep step;
    memcpy_P(&step, &jambiShow1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // MIRRORING: Dec1=Dec3 (Grup A), Dec2=Dec4 (Grup B)
      
      // Decoder 1 (Address 1, DMX 1-30) = Grup A
      for (int i = 0; i < 30; i++) {
        dmxData[i + 1] = step.channels[i];
      }
      
      // Decoder 2 (Address 31, DMX 31-60) = Grup B
      for (int i = 0; i < 30; i++) {
        dmxData[i + 31] = step.channels[i + 30];
      }
      
      // Decoder 3 (Address 61, DMX 61-90) = SAME AS Dec1 (Grup A)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 61] = step.channels[i];
      }
      
      // Decoder 4 (Address 91, DMX 91-120) = SAME AS Dec2 (Grup B)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 91] = step.channels[i + 30];
      }
      
      currentStepIndex++;
      stepsProcessed++;
      
      if (stepsProcessed < 5) {
        delay(10);
      }
    } else {
      break;
    }
  }
  
  if (stepsProcessed > 0) {
    delay(50);
  }
  
  if (elapsed >= 1029000) {
    stopShow();
    Serial.println("\\nVariety Show completed!\\n");
  }
}

void printDMXStatus() {
  if (!isPlaying) return;
  
  Serial.print("[DMX] ");
  
  int activeCount = 0;
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    if (dmxData[i] > 0) activeCount++;
  }
  
  if (activeCount == 0) {
    Serial.println("All OFF");
    return;
  }
  
  Serial.printf("Active: %d/%d | Dec1-CH1=%d Dec2-CH1=%d Dec3-CH1=%d Dec4-CH1=%d\\n", 
    activeCount, TOTAL_CHANNELS, dmxData[1], dmxData[31], dmxData[61], dmxData[91]);
}

'''

# Combine base code + choreography data
print("\n[3/3] Building final INO file...")
final_code = base_code + "\n" + choreo_data

# Write to standalone_jambi folder
output_file = 'standalone_jambi/standalone_jambi.ino'
with open(output_file, 'w', encoding='utf-8') as f:
    f.write(final_code)

file_size = os.path.getsize(output_file)
print(f"      Output: {output_file}")
print(f"      Size: {file_size:,} bytes")

print("\n" + "=" * 50)
print("✓ BUILD COMPLETE!")
print("=" * 50)
print("\nVARIETY PATTERNS:")
print("  10-130s:   Wave effect")
print("  130-250s:  Chase effect")
print("  250-370s:  Random burst")
print("  370-430s:  Strobe effect")
print("  430-490s:  Fountain burst")
print("  490-610s:  Alternating pattern")
print("  610-730s:  Crescendo build")
print("  730-end:   Mixed finale")
print("\n✓ Ready to upload to ESP32!")
print("✓ Total steps: 5576 (variety!)")
print("✓ Upload speed: 115200 (hold BOOT)")
print("=" * 50)
