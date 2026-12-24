/*
 * STANDALONE JAMBI - SIMPLE TEST
 * 4 Decoders (120 channels, mirrored: Dec1=Dec3, Dec2=Dec4)
 * 
 * SIMPLE CHOREOGRAPHY:
 * 1. Chase 1→60 (berurut maju)
 * 2. Chase 60→1 (berurut mundur)
 * 3. Random acak
 * Loop forever selama 17:09 (1029 detik)!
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
byte workChannels[WORK_CHANNELS];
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
int currentChannel = 0;
unsigned long lastUpdate = 0;
const unsigned long SHOW_DURATION = 1029000; // 17:09 = 1029 seconds

// Button
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// ===== PATTERN SETTINGS =====
const int PATTERN_COUNT = 4; // 4 moving patterns!
const unsigned long PATTERN_DURATION = 25000; // 25 seconds per pattern
const int UPDATE_SPEED = 200; // 200ms - medium speed

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("JAMBI FOUNTAIN - SIMPLE TEST!");
  Serial.println("Test Decoder Chain Connectivity");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  setupDMX();
  delay(2000);
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Start Test (17:09, with music)");
  Serial.println("  s = Stop");
  Serial.println("  BUTTON = Start/Stop Test");
  Serial.println("========================================");
  Serial.println("PATTERNS:");
  Serial.println("  1. Chase Forward (jalan maju!)");
  Serial.println("  2. Chase Backward (jalan mundur!)");
  Serial.println("  3. Wave Smooth (gelombang!)");
  Serial.println("  4. Split Moving (belah dua jalan!)");
  Serial.println("  ... loops selama 17:09!");
  Serial.println("========================================\n");
  
  Serial.println("[INIT] Waiting for all decoders...");
  delay(3000);
  Serial.println("[INIT] All decoders ready\n");
  
  // Clear work channels
  memset(workChannels, 0, sizeof(workChannels));
  
  // AUTO-START
  delay(1000);
  Serial.println("[AUTO-START] Starting Test in 5 seconds...");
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
  
  // Stability: Regular delay and yield
  yield();
  delay(20);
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
  unsigned long lastReport = 0;
  
  while (true) {
    if (dmxEnabled) {
      // Simple: Send DMX 5x (not 15x - too much!)
      for (int repeat = 0; repeat < 5; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(500);
      }
      
      // Monitor every 5 seconds
      if (millis() - lastReport >= 5000) {
        lastReport = millis();
        printDMXStatus();
      }
    }
    
    // 20ms delay - standard timing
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
        Serial.println("[BUTTON] Stopping test...\n");
        stopShow();
      } else {
        Serial.println("[BUTTON] Starting test...\n");
        startShow();
      }
    }
  }
  
  lastButtonState = currentButtonState;
}

void startShow() {
  Serial.println("\n========================================");
  Serial.println("STARTING SIMPLE TEST!");
  Serial.println("Duration: 17:09 (1029 seconds)");
  Serial.println("Testing Decoder Chain: 1→2→3→4");
  Serial.println("========================================\n");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("Music: 001.mp3 (17:09)");
  }
  
  isPlaying = true;
  showStartTime = millis();
  currentPattern = 0;
  lastPatternChange = millis();
  currentChannel = 0;
  lastUpdate = millis();
  
  memset(workChannels, 0, sizeof(workChannels));
  
  digitalWrite(LED_STATUS, HIGH);
}

void stopShow() {
  Serial.println("\n========================================");
  Serial.println("STOPPING TEST");
  Serial.println("========================================");
  
  if (dfPlayerReady) {
    dfPlayer.pause();
    Serial.println("OK Audio stopped");
  }
  
  isPlaying = false;
  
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
  unsigned long elapsed = now - showStartTime;
  
  // Check if show duration reached (17:09)
  if (elapsed >= SHOW_DURATION) {
    Serial.println("\n[SHOW] Duration reached (17:09) - Stopping...\n");
    stopShow();
    return;
  }
  
  // Check if time to change pattern (every 20 seconds)
  if (now - lastPatternChange >= PATTERN_DURATION) {
    currentPattern = (currentPattern + 1) % PATTERN_COUNT;
    lastPatternChange = now;
    currentChannel = 0;
    
    int remainingSeconds = (SHOW_DURATION - elapsed) / 1000;
    Serial.printf("\n[PATTERN] Switching to Pattern %d | Remaining: %d:%02d\n", 
      currentPattern + 1, remainingSeconds / 60, remainingSeconds % 60);
    delay(300);
    yield();
  }
  
  // Update pattern at regular intervals
  if (now - lastUpdate >= UPDATE_SPEED) {
    lastUpdate = now;
    
    // Clear work channels
    memset(workChannels, 0, sizeof(workChannels));
    
    // Generate pattern based on current pattern number
    switch (currentPattern) {
      case 0:
        patternChaseForward();
        break;
      case 1:
        patternChaseBackward();
        break;
      case 2:
        patternWaveSmooth();
        break;
      case 3:
        patternSplitMoving();
        break;
    }
    
    // Apply mirroring to DMX data
    applyMirroring();
    
    // Stability delay
    delay(100);
    yield();
    
    // Move to next position
    currentChannel++;
    if (currentChannel >= WORK_CHANNELS) {
      currentChannel = 0;
    }
    
    yield();
  }
}

// ===== MOVING PATTERNS (STABLE!) =====

void patternChaseForward() {
  // Chase maju - 15 channels bergerak maju
  int chaseLength = 15;
  for (int i = 0; i < chaseLength; i++) {
    int idx = (currentChannel + i) % WORK_CHANNELS;
    byte brightness = 255 - (i * 15); // Fade dari 255 ke 30
    workChannels[idx] = brightness;
  }
}

void patternChaseBackward() {
  // Chase mundur - 15 channels bergerak mundur
  int chaseLength = 15;
  for (int i = 0; i < chaseLength; i++) {
    int idx = (WORK_CHANNELS - currentChannel + i) % WORK_CHANNELS;
    byte brightness = 255 - (i * 15); // Fade dari 255 ke 30
    workChannels[idx] = brightness;
  }
}

void patternWaveSmooth() {
  // Gelombang smooth - simple wave tanpa sin()
  int waveLength = 20;
  for (int i = 0; i < waveLength; i++) {
    int idx = (currentChannel + i) % WORK_CHANNELS;
    // Triangle wave (simple, no sin!)
    byte brightness;
    if (i < waveLength / 2) {
      brightness = 100 + (i * 15); // Naik 100→255
    } else {
      brightness = 255 - ((i - waveLength / 2) * 15); // Turun 255→100
    }
    workChannels[idx] = brightness;
  }
}

void patternSplitMoving() {
  // Split: 2 chase bergerak dari tengah ke pinggir
  int half = WORK_CHANNELS / 2;
  int chaseLength = 10;
  
  // Chase 1: dari tengah ke kiri
  for (int i = 0; i < chaseLength; i++) {
    int idx = (half - currentChannel - i + WORK_CHANNELS) % WORK_CHANNELS;
    if (idx < half) {
      byte brightness = 255 - (i * 20);
      workChannels[idx] = brightness;
    }
  }
  
  // Chase 2: dari tengah ke kanan
  for (int i = 0; i < chaseLength; i++) {
    int idx = (half + currentChannel + i) % WORK_CHANNELS;
    if (idx >= half) {
      byte brightness = 255 - (i * 20);
      workChannels[idx] = brightness;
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
  
  Serial.printf("Pattern %d | Ch %d/60 | Active: %d/120 | Dec1-CH1=%d Dec2-CH1=%d\n", 
    currentPattern + 1, currentChannel + 1, activeCount, dmxData[1], dmxData[31]);
}
