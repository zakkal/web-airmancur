/*
 * STANDALONE JAMBI FOUNTAIN - LOOPING VERSION
 * 4 Decoders (120 channels, mirrored: Dec1=Dec3, Dec2=Dec4)
 * 
 * NO HUGE ARRAYS! Pattern generated on-the-fly dengan looping!
 * Banyak variasi (10+ patterns)
 * ANTI BOCOR - Minimal memory usage!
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
#define WORK_CHANNELS 60  // 30 Grup A + 30 Grup B

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
byte workChannels[WORK_CHANNELS];  // Working data for 60 channels
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== DFPLAYER =====
HardwareSerial dfSerial(2);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== SHOW STATE =====
bool isPlaying = false;
unsigned long showStartTime = 0;
int currentPattern = 0;
unsigned long lastPatternChange = 0;
int patternPosition = 0;

// Button
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// ===== PATTERN SYSTEM =====
const int PATTERN_COUNT = 15;
const unsigned long PATTERN_DURATION = 60000; // 60 seconds per pattern
unsigned long lastUpdate = 0;
const int UPDATE_SPEED = 1000; // 1 second between updates (VERY SLOW for stability!)

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("JAMBI FOUNTAIN - LOOPING VERSION!");
  Serial.println("10+ Patterns dengan Variasi!");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  setupDMX();
  delay(2000);
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Start Show (looping patterns)");
  Serial.println("  s = Stop");
  Serial.println("  BUTTON = Start/Stop Show");
  Serial.println("========================================");
  Serial.println("PATTERNS:");
  Serial.println("  1. Wave Forward (jalan)");
  Serial.println("  2. Wave Backward (jalan)");
  Serial.println("  3. Double Wave (jalan)");
  Serial.println("  4. Chase Fast (jalan)");
  Serial.println("  5. Chase Slow (jalan)");
  Serial.println("  6. Alternating (ngack bergantian)");
  Serial.println("  7. Random Sparkle (acak)");
  Serial.println("  8. Sections Toggle (ngack bagian)");
  Serial.println("  9. Crescendo Build (tambah banyak)");
  Serial.println("  10. All Pulse (semua ngack)");
  Serial.println("  11. Strobe Fast (kedip cepat!)");
  Serial.println("  12. Random Burst (nyala acak!)");
  Serial.println("  13. Flash Pattern (flash tiba-tiba!)");
  Serial.println("  14. Static Sections (diam bergantian)");
  Serial.println("  15. Chaos Mode (acak total!)");
  Serial.println("  ... and loops!");
  Serial.println("========================================\n");
  
  Serial.println("[INIT] Waiting for all decoders...");
  delay(3000);
  Serial.println("[INIT] All decoders ready\n");
  
  // Clear work channels
  memset(workChannels, 0, sizeof(workChannels));
  
  // AUTO-START
  delay(1000);
  Serial.println("[AUTO-START] Starting Looping Show in 5 seconds...");
  Serial.println("[AUTO-START] Press 's' to cancel\n");
  delay(5000);
  
  if (Serial.available()) {
    char c = Serial.read();
    if (c == 's' || c == 'S') {
      Serial.println("[AUTO-START] Cancelled by user\n");
      while (Serial.available()) Serial.read();
    } else {
      startShow();
    }
  } else {
    startShow();
  }
}

void loop() {
  checkButton();
  
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    if (cmd == 's' || cmd == 'S') {
      Serial.println("\n>>> STOP COMMAND <<<");
      stopShow();
      Serial.println(">>> STOPPED <<<\n");
    }
    else if (cmd == '1' && !isPlaying) {
      startShow();
    }
    else if (isPlaying) {
      Serial.println(">>> Already playing! Use 's' to stop first <<<");
    }
  }
  
  if (isPlaying) {
    updateShow();
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  // Minimal delay - DMX task runs independently
  delay(10);
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  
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
  Serial.println("OK DMX Ready\n");
}

void dmxTaskFunction(void *parameter) {
  unsigned long lastMonitor = 0;
  
  while (true) {
    if (dmxEnabled) {
      // Send DMX 5x for reliability (EXACT like old code!)
      for (int repeat = 0; repeat < 5; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(500);
      }
      
      // Monitor every 1 second
      if (millis() - lastMonitor >= 1000) {
        lastMonitor = millis();
        printDMXStatus();
      }
    }
    
    // 20ms delay (same as old code!)
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  Serial.printf("  RX: GPIO %d, TX: GPIO %d\n", DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(dfSerial, true, true)) {
    Serial.println("X DFPlayer Failed!");
    Serial.println("   Will continue with DMX only\n");
    dfPlayerReady = false;
    return;
  }
  
  delay(1000);
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  
  Serial.println("OK DFPlayer Ready\n");
}

void checkButton() {
  bool currentButtonState = digitalRead(BUTTON_PIN);
  
  if (currentButtonState != lastButtonState) {
    lastDebounceTime = millis();
  }
  
  if ((millis() - lastDebounceTime) > debounceDelay) {
    if (currentButtonState == LOW && lastButtonState == HIGH) {
      Serial.println("\n[BUTTON] Pressed!");
      
      if (isPlaying) {
        Serial.println("[BUTTON] Stopping show...\n");
        stopShow();
      } else {
        Serial.println("[BUTTON] Starting Looping Show...\n");
        startShow();
      }
    }
  }
  
  lastButtonState = currentButtonState;
}

void startShow() {
  Serial.println("\n========================================");
  Serial.println("STARTING LOOPING SHOW!");
  Serial.println("10+ Patterns with Variations!");
  Serial.println("========================================\n");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("Music: 001.mp3 (looping)");
  }
  
  isPlaying = true;
  showStartTime = millis();
  currentPattern = 0;
  lastPatternChange = millis();
  patternPosition = 0;
  lastUpdate = millis();
  
  memset(workChannels, 0, sizeof(workChannels));
  
  digitalWrite(LED_STATUS, HIGH);
}

void stopShow() {
  Serial.println("\n========================================");
  Serial.println("STOPPING ALL OPERATIONS");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
    Serial.println("OK Audio stopped");
  }
  
  isPlaying = false;
  
  Serial.println("OK State reset");
  
  memset(dmxData, 0, sizeof(dmxData));
  memset(workChannels, 0, sizeof(workChannels));
  Serial.println("OK DMX cleared (all channels OFF)");
  
  digitalWrite(LED_STATUS, LOW);
  Serial.println("OK LED off");
  
  Serial.println("========================================");
  Serial.println("STOPPED - Ready for new command");
  Serial.println("========================================\n");
}

void updateShow() {
  unsigned long now = millis();
  
  // Check if time to change pattern (every 60 seconds)
  if (now - lastPatternChange >= PATTERN_DURATION) {
    currentPattern = (currentPattern + 1) % PATTERN_COUNT;
    lastPatternChange = now;
    patternPosition = 0;
    
    Serial.printf("\n[PATTERN] Switching to Pattern %d\n", currentPattern + 1);
    
    // LONGER delay when switching patterns (for chain stability!)
    delay(500);
    yield();
  }
  
  // Update pattern at regular intervals (SLOW for chain stability!)
  if (now - lastUpdate >= UPDATE_SPEED) {
    lastUpdate = now;
    
    // Clear work channels
    memset(workChannels, 0, sizeof(workChannels));
    
    // Generate pattern based on current pattern number
    switch (currentPattern) {
      case 0:
        patternWaveForward();
        break;
      case 1:
        patternWaveBackward();
        break;
      case 2:
        patternDoubleWave();
        break;
      case 3:
        patternChaseFast();
        break;
      case 4:
        patternChaseSlow();
        break;
      case 5:
        patternAlternating();
        break;
      case 6:
        patternRandomSparkle();
        break;
      case 7:
        patternSectionsToggle();
        break;
      case 8:
        patternCrescendo();
        break;
      case 9:
        patternAllPulse();
        break;
      case 10:
        patternStrobeFast();
        break;
      case 11:
        patternRandomBurst();
        break;
      case 12:
        patternFlash();
        break;
      case 13:
        patternStaticSections();
        break;
      case 14:
        patternChaosMode();
        break;
    }
    
    // Apply mirroring to DMX data
    applyMirroring();
    
    // LONG delay for decoder chain processing (like old code!)
    delay(100);
    yield();
    
    // Increment position
    patternPosition++;
    
    // Extra yield for watchdog
    yield();
  }
}

// ===== PATTERN GENERATORS =====

void patternWaveForward() {
  int waveSize = 15;
  for (int i = 0; i < waveSize; i++) {
    int idx = (patternPosition + i) % WORK_CHANNELS;
    workChannels[idx] = (byte)(255 * sin((float)i / waveSize * PI));
  }
}

void patternWaveBackward() {
  int waveSize = 15;
  for (int i = 0; i < waveSize; i++) {
    int idx = (WORK_CHANNELS - patternPosition + i) % WORK_CHANNELS;
    workChannels[idx] = (byte)(255 * sin((float)i / waveSize * PI));
  }
}

void patternDoubleWave() {
  int waveSize = 12;
  for (int wave = 0; wave < 2; wave++) {
    int offset = wave * 30;
    for (int i = 0; i < waveSize; i++) {
      int idx = ((patternPosition + offset + i) % WORK_CHANNELS);
      byte brightness = (byte)(255 * sin((float)i / waveSize * PI));
      workChannels[idx] = max(workChannels[idx], brightness);
    }
  }
}

void patternChaseFast() {
  int chaseLength = 10;
  for (int i = 0; i < chaseLength; i++) {
    int idx = (patternPosition + i) % WORK_CHANNELS;
    workChannels[idx] = 255 - (i * 25);
  }
}

void patternChaseSlow() {
  int chaseLength = 20;
  for (int i = 0; i < chaseLength; i++) {
    int idx = ((patternPosition / 2) + i) % WORK_CHANNELS;
    workChannels[idx] = 255 - (i * 12);
  }
}

void patternAlternating() {
  int mode = (patternPosition / 20) % 3;
  for (int i = 0; i < WORK_CHANNELS; i++) {
    switch (mode) {
      case 0: // Even
        if (i % 2 == 0) workChannels[i] = 255;
        break;
      case 1: // Odd
        if (i % 2 == 1) workChannels[i] = 255;
        break;
      case 2: // Groups of 3
        if ((i / 3) % 2 == 0) workChannels[i] = 255;
        break;
    }
  }
}

void patternRandomSparkle() {
  // Keep base channels ON first
  for (int i = 0; i < WORK_CHANNELS; i += 3) {
    workChannels[i] = 100; // Every 3rd channel at minimum
  }
  
  // Add sparkles on top
  for (int i = 0; i < 20; i++) {
    int idx = random(0, WORK_CHANNELS);
    workChannels[idx] = random(180, 255);
  }
}

void patternSectionsToggle() {
  int sectionSize = 10;
  for (int i = 0; i < WORK_CHANNELS; i++) {
    int section = i / sectionSize;
    if ((section + (patternPosition / 10)) % 2 == 0) {
      workChannels[i] = 255;
    }
  }
}

void patternCrescendo() {
  int activeChannels = ((patternPosition % 100) * WORK_CHANNELS) / 100;
  for (int i = 0; i < activeChannels; i++) {
    workChannels[i] = 255;
  }
  // Sparkle on inactive
  for (int i = activeChannels; i < WORK_CHANNELS; i++) {
    if (random(0, 100) < 10) {
      workChannels[i] = random(100, 200);
    }
  }
}

void patternAllPulse() {
  float phase = (float)(patternPosition % 50) / 50.0;
  byte intensity = (byte)(180 + (75 * sin(phase * PI * 2)));
  
  for (int i = 0; i < WORK_CHANNELS; i++) {
    // Add slight variation per channel
    int variation = (int)(sin((float)i / WORK_CHANNELS * PI * 4) * 30);
    workChannels[i] = constrain(intensity + variation, 100, 255);
  }
}

// ===== NEW PATTERNS (NGACK!) =====

void patternStrobeFast() {
  // Strobe effect - kedip cepat ON/OFF
  if ((patternPosition / 2) % 2 == 0) {
    // ALL ON
    for (int i = 0; i < WORK_CHANNELS; i++) {
      workChannels[i] = 255;
    }
  } else {
    // ALTERNATING (not all off!)
    for (int i = 0; i < WORK_CHANNELS; i += 2) {
      workChannels[i] = 200;
    }
  }
}

void patternRandomBurst() {
  // Random channels burst nyala tiba-tiba
  int numBursts = random(5, 15);
  for (int i = 0; i < numBursts; i++) {
    int idx = random(0, WORK_CHANNELS);
    int size = random(3, 8);
    for (int j = 0; j < size && (idx + j) < WORK_CHANNELS; j++) {
      workChannels[idx + j] = 255;
    }
  }
}

void patternFlash() {
  // Flash pattern - nyala semua tiba-tiba, lalu fade
  int cycle = patternPosition % 30;
  if (cycle < 5) {
    // FLASH! All channels ON
    for (int i = 0; i < WORK_CHANNELS; i++) {
      workChannels[i] = 255;
    }
  } else if (cycle < 15) {
    // Fade out gradually (but keep minimum brightness!)
    byte intensity = 200 - ((cycle - 5) * 15);
    for (int i = 0; i < WORK_CHANNELS; i++) {
      workChannels[i] = (intensity > 80) ? intensity : 80; // Min 80, not too low!
    }
  } else {
    // Keep half channels lit (not all dark!)
    for (int i = 0; i < WORK_CHANNELS; i += 2) {
      workChannels[i] = 150; // Every 2nd channel at 150
    }
  }
}

void patternStaticSections() {
  // Static sections - diam, tapi bergantian every few seconds
  int sectionSize = 10;
  int activeSection = (patternPosition / 20) % (WORK_CHANNELS / sectionSize);
  
  int startIdx = activeSection * sectionSize;
  for (int i = 0; i < sectionSize && (startIdx + i) < WORK_CHANNELS; i++) {
    workChannels[startIdx + i] = 255;
  }
}

void patternChaosMode() {
  // Total chaos - every channel random intensity
  for (int i = 0; i < WORK_CHANNELS; i++) {
    if (random(0, 100) < 80) { // 80% chance to be ON (not 60%)
      workChannels[i] = random(150, 255);
    } else {
      workChannels[i] = random(50, 100); // Even "off" channels have some light
    }
  }
}

// ===== MIRRORING =====
void applyMirroring() {
  // Decoder 1 (Address 1, DMX 1-30) = Grup A (channels 0-29)
  for (int i = 0; i < 30; i++) {
    dmxData[i + 1] = workChannels[i];
  }
  
  // Decoder 2 (Address 31, DMX 31-60) = Grup B (channels 30-59)
  for (int i = 0; i < 30; i++) {
    dmxData[i + 31] = workChannels[i + 30];
  }
  
  // Decoder 3 (Address 61, DMX 61-90) = SAME AS Dec1 (Grup A)
  for (int i = 0; i < 30; i++) {
    dmxData[i + 61] = workChannels[i];
  }
  
  // Decoder 4 (Address 91, DMX 91-120) = SAME AS Dec2 (Grup B)
  for (int i = 0; i < 30; i++) {
    dmxData[i + 91] = workChannels[i + 30];
  }
}

void printDMXStatus() {
  if (!isPlaying) return;
  
  Serial.print("[DMX] ");
  
  int activeCount = 0;
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    if (dmxData[i] > 0) activeCount++;
  }
   
   }
  if (activeCount == 0) {
    Serial.println("All OFF");
    return;
  }
  
  Serial.printf("Pattern %d | Active: %d/%d | Dec1-CH1=%d Dec2-CH1=%d\n", 
    currentPattern + 1, activeCount, TOTAL_CHANNELS, dmxData[1], dmxData[31]);
}
