#!/usr/bin/env python3
# Rebuild standalone_jambi.ino from scratch with new Show 1 data

# Read the clean show data
with open(r"c:\projectwater\projectwater mqtt\jambi_clear_data.txt", 'r', encoding='ascii', errors='ignore') as f:
    content = f.read()

# Extract show data (from // ===== to end)
import re
match = re.search(r'(// ===== JAMBI SHOW 1 DATA.*)', content, re.DOTALL)
if match:
    show_data_str = match.group(1).strip()
else:
    print("ERROR: Could not find show data!")
    exit(1)

# Create the complete INO file
ino_content = '''/*
 * STANDALONE JAMBI FOUNTAIN
 * With 4 Decoders (120 channels total, mirrored: Dec1=Dec3, Dec2=Dec4)
 * Show 1: 17:09 with audio 001.mp3
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 26  // RX of DFPlayer connected to GPIO 26
#define DFPLAYER_TX_PIN 25  // TX of DFPlayer connected to GPIO 25
#define BUTTON_PIN 4        // Button untuk start/stop

// ===== DMX =====
#define TOTAL_DECODERS 4
#define CHANNELS_PER_DECODER 30
#define TOTAL_CHANNELS 120  // 4 decoders x 30 channels

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== DFPLAYER =====
HardwareSerial dfSerial(2);  // Serial2 for GPIO 25/26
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
// Each step contains 60 channels (30 for Grup A + 30 for Grup B)
// These will be mirrored to 120 channels (Dec1+Dec3 = Grup A, Dec2+Dec4 = Grup B)
struct ShowStep {
  unsigned long timestamp;
  byte channels[60];  // 30 Grup A + 30 Grup B
};

// Forward declarations
extern const ShowStep jambiShow1Steps[] PROGMEM;
extern const int jambiShow1StepCount;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\\n========================================");
  Serial.println("STANDALONE JAMBI FOUNTAIN");
  Serial.println("4 Decoders, 120 Channels (Mirrored)");
  Serial.println("========================================\\n");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Setup DMX first
  setupDMX();
  delay(2000);
  
  // Setup DFPlayer AFTER DMX stable
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Show 1 (001.mp3, 17:09)");
  Serial.println("  s = Stop");
  Serial.println("  BUTTON = Start/Stop Show 1");
  Serial.println("========================================\\n");
}

void loop() {
  // Check button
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
    if (currentShow == 1) {
      updateShow1();
    }
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  delay(10);
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\\n", DMX_TX_PIN);
  Serial.printf("  Total channels: %d (4 decoders x 30)\\n", TOTAL_CHANNELS);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  // DMX configuration optimized for stability with 4 decoders
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Failed!");
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  // Set DMX parameters for better stability
  dmx_set_break_len(dmxPort, 176);    // Break: 176us (standard)
  dmx_set_mab_len(dmxPort, 12);       // MAB: 12us (standard)
  
  Serial.println("  Break: 176us, MAB: 12us");
  Serial.println("  Refresh rate: ~40Hz (25ms/frame)");
  
  // Create DMX task on Core 0 with higher priority for stability
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    2,  // Priority 2 (higher than default)
    &dmxTask,
    0  // Core 0
  );
  
  dmxEnabled = true;
  Serial.println("OK DMX Ready\\n");
}

void dmxTaskFunction(void *parameter) {
  unsigned long lastMonitor = 0;
  unsigned long lastSend = 0;
  const unsigned long DMX_REFRESH_RATE = 25; // 25ms = ~40Hz (optimal for 4 decoders)
  
  while (true) {
    if (dmxEnabled) {
      unsigned long now = millis();
      
      // Send DMX at fixed refresh rate
      if (now - lastSend >= DMX_REFRESH_RATE) {
        lastSend = now;
        
        // Send complete DMX frame ONCE per cycle
        // No repeat needed - steady refresh rate is key for stability
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
      }
      
      // Monitoring setiap 2 detik
      if (now - lastMonitor >= 2000) {
        lastMonitor = now;
        printDMXStatus();
      }
    }
    
    // Small delay to prevent task hogging CPU
    vTaskDelay(5 / portTICK_PERIOD_MS);  // 5ms delay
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
        Serial.println("[BUTTON] Starting Show 1...\\n");
        startShow1();
      }
    }
  }
  
  lastButtonState = currentButtonState;
}

void startShow1() {
  Serial.println("\\n========================================");
  Serial.println("STARTING SHOW 1");
  Serial.println("Duration: 17:09 (1029 seconds)");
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
  Serial.println("STOPPING SHOW");
  Serial.println("========================================");
  
  // Stop audio
  if (dfPlayerReady) {
    dfPlayer.pause();
    Serial.println("OK Audio stopped");
  }
  
  // Reset state
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  
  Serial.println("OK State reset");
  
  // Clear all DMX channels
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
  
  while (currentStepIndex < jambiShow1StepCount) {
    ShowStep step;
    memcpy_P(&step, &jambiShow1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // Apply choreography with MIRRORING
      // Decoder 1 = Decoder 3 (Grup A, channels 0-29)
      // Decoder 2 = Decoder 4 (Grup B, channels 30-59)
      
      // Decoder 1 (Address 1, DMX 1-30) = Grup A
      for (int i = 0; i < 30; i++) {
        dmxData[i + 1] = step.channels[i];  // channels[0-29] -> DMX 1-30
      }
      
      // Decoder 3 (Address 61, DMX 61-90) = SAME AS Decoder 1 (Grup A)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 61] = step.channels[i];  // channels[0-29] -> DMX 61-90
      }
      
      // Decoder 2 (Address 31, DMX 31-60) = Grup B
      for (int i = 0; i < 30; i++) {
        dmxData[i + 31] = step.channels[i + 30];  // channels[30-59] -> DMX 31-60
      }
      
      // Decoder 4 (Address 91, DMX 91-120) = SAME AS Decoder 2 (Grup B)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 91] = step.channels[i + 30];  // channels[30-59] -> DMX 91-120
      }
      
      currentStepIndex++;
      
      // Small delay to allow DMX task to send data
      // This prevents buffer overrun with 4 decoders
      delay(5);
    } else {
      break;
    }
  }
  
  if (elapsed >= 1029000) {  // 17:09 = 1029s
    stopShow();
    Serial.println("\\nShow 1 completed!\\n");
  }
}

void printDMXStatus() {
  if (!isPlaying) return;
  
  Serial.print("[DMX] ");
  
  // Count active channels
  int activeCount = 0;
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    if (dmxData[i] > 0) activeCount++;
  }
  
  if (activeCount == 0) {
    Serial.println("All OFF");
    return;
  }
  
  Serial.printf("Active: %d/%d channels | ", activeCount, TOTAL_CHANNELS);
  
  // Show sample channels - grouped by mirror pairs
  Serial.printf("Dec1-CH1=%d Dec3-CH1=%d | Dec2-CH1=%d Dec4-CH1=%d\\n", 
    dmxData[1], dmxData[61], dmxData[31], dmxData[91]);
}

''' + show_data_str

# Write with UTF-8 without BOM
with open(r"c:\projectwater\projectwater mqtt\standalone_jambi\standalone_jambi.ino", 'w', encoding='utf-8', newline='\n') as f:
    f.write(ino_content)

print("✓ Rebuilt standalone_jambi.ino from scratch")
print("✓ Encoding: UTF-8 without BOM")
print("✓ Show 1: 17:09 (1029s), 604 steps")
print("✓ Ready for compilation!")
