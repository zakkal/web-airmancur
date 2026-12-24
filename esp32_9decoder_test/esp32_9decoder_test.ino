/**
 * ESP32 DMX CONTROLLER - 9 DECODER TEST
 * Test 1 show sederhana untuk 9 decoder (270 channel)
 */

#include <esp_dmx.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 17
#define DMX_RX_PIN 16
#define DMX_EN_PIN 4

// ===== DMX =====
#define TOTAL_DECODERS 9
#define CHANNELS_PER_DECODER 30
#define TOTAL_CHANNELS (TOTAL_DECODERS * CHANNELS_PER_DECODER)  // 270 channels

dmx_port_t dmxPort = DMX_NUM_2;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== SHOW STATE =====
bool isPlaying = false;
unsigned long showStartTime = 0;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("ESP32 DMX - 9 DECODER TEST");
  Serial.println("========================================");
  Serial.printf("Total Channels: %d (9 x 30)\n", TOTAL_CHANNELS);
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(DMX_EN_PIN, OUTPUT);
  digitalWrite(DMX_EN_PIN, HIGH);  // Enable DMX transmit
  
  // Setup DMX
  setupDMX();
  delay(1000);
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Test Show 1 (All decoders wave)");
  Serial.println("  s = Stop");
  Serial.println("========================================\n");
  
  Serial.println("[INFO] Type '1' to start test show...\n");
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    if (cmd == '1' && !isPlaying) {
      startTestShow();
    } else if (cmd == 's' || cmd == 'S') {
      stopShow();
    }
  }
  
  if (isPlaying) {
    updateTestShow();
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  delay(10);
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX Pin: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("  EN Pin: GPIO %d\n", DMX_EN_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  dmx_driver_install(dmxPort, &config, DMX_INTR_FLAGS_DEFAULT);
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
  Serial.println("✓ DMX Ready\n");
}

void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      dmx_write(dmxPort, dmxData, 513);
      dmx_send(dmxPort, 513);
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

void startTestShow() {
  Serial.println("\n[TEST SHOW 1] Starting...");
  Serial.println("Pattern: Wave effect across all 9 decoders\n");
  isPlaying = true;
  showStartTime = millis();
}

void updateTestShow() {
  unsigned long elapsed = millis() - showStartTime;
  
  // Show duration: 3min 11sec = 191 seconds
  // Song: "TANAH AIRKU" - Slow, majestic, patriotic
  const unsigned long SHOW_DURATION = 191000;
  
  if (elapsed >= SHOW_DURATION) {
    Serial.println("\n[SHOW 1] Finished!");
    stopShow();
    return;
  }
  
  // Clear all channels
  memset(dmxData, 0, sizeof(dmxData));
  
  // ===== CHOREOGRAPHY TIMELINE - TANAH AIRKU =====
  // Tempo: Slow & Majestic (around 60-70 BPM)
  
  // Section 1: INTRO - Soft opening (0-15s)
  // "Tanah airku tidak kulupakan..."
  if (elapsed < 15000) {
    patternGentleRise(elapsed, 15000);
  }
  
  // Section 2: VERSE 1 - Smooth waves (15-45s)
  // "Kan terkenang selama hidupku..."
  else if (elapsed < 45000) {
    patternSlowWave(elapsed - 15000, 6000);  // 6 second wave cycle
  }
  
  // Section 3: BUILD - Gradual increase (45-70s)
  // Musical intensity builds
  else if (elapsed < 70000) {
    patternGradualBuild(elapsed - 45000, 25000);
  }
  
  // Section 4: CHORUS - Full expression (70-100s)
  // "Tanah airku, aku janji padamu..."
  else if (elapsed < 100000) {
    patternMajesticWave(elapsed - 70000, 8000);  // Slower majestic wave
  }
  
  // Section 5: INTERLUDE - Breathing space (100-115s)
  else if (elapsed < 115000) {
    patternGentlePulse(elapsed - 100000, 3000);  // 3 second pulse
  }
  
  // Section 6: VERSE 2 - Flowing movement (115-145s)
  else if (elapsed < 145000) {
    patternCascade(elapsed - 115000, 5000);  // Cascade effect
  }
  
  // Section 7: FINAL CHORUS - Grand climax (145-175s)
  else if (elapsed < 175000) {
    patternGrandFinale(elapsed - 145000, 30000);
  }
  
  // Section 8: OUTRO - Graceful ending (175-191s)
  else {
    patternGentleFadeOut(elapsed - 175000, 16000);
  }
  
  // Debug output every 1 second
  static unsigned long lastDebug = 0;
  if (millis() - lastDebug > 1000) {
    lastDebug = millis();
    Serial.printf("[%3ds] ", elapsed / 1000);
    for (int i = 0; i < TOTAL_DECODERS; i++) {
      int ch = (i * CHANNELS_PER_DECODER) + 1;
      Serial.printf("D%d=%3d ", i+1, dmxData[ch]);
    }
    Serial.println();
  }
}

// ===== PATTERN FUNCTIONS - TANAH AIRKU =====

// Gentle rise from darkness (opening)
void patternGentleRise(unsigned long sectionTime, unsigned long duration) {
  float progress = (float)sectionTime / duration;
  
  // Soft exponential curve (not linear)
  float curve = pow(progress, 1.5);
  
  // Rise from center outward (decoder 5 = center)
  for (int decoder = 0; decoder < TOTAL_DECODERS; decoder++) {
    int startChannel = (decoder * CHANNELS_PER_DECODER) + 1;
    
    // Distance from center
    float distance = abs(4.0 - decoder) / 4.0;  // 0.0 to 1.0
    float decoderProgress = curve - (distance * 0.3);
    
    byte value = constrain((int)(decoderProgress * 255), 0, 255);
    
    for (int ch = 0; ch < CHANNELS_PER_DECODER; ch++) {
      dmxData[startChannel + ch] = value;
    }
  }
}

// Slow gentle wave (verse)
void patternSlowWave(unsigned long sectionTime, unsigned long cycleDuration) {
  float progress = (float)(sectionTime % cycleDuration) / cycleDuration;
  
  // Smooth sine wave position
  float wavePos = (sin(progress * 2 * PI) + 1.0) / 2.0 * (TOTAL_DECODERS - 1);
  
  for (int decoder = 0; decoder < TOTAL_DECODERS; decoder++) {
    int startChannel = (decoder * CHANNELS_PER_DECODER) + 1;
    
    float distance = abs(wavePos - decoder);
    float brightness = exp(-distance * distance / 3.0) * 255;  // Wider spread
    byte value = constrain((int)brightness, 0, 255);
    
    for (int ch = 0; ch < CHANNELS_PER_DECODER; ch++) {
      dmxData[startChannel + ch] = value;
    }
  }
}

// Gradual build (pre-chorus)
void patternGradualBuild(unsigned long sectionTime, unsigned long duration) {
  float progress = (float)sectionTime / duration;
  
  // Add subtle pulse on top of base level
  float pulse = sin(sectionTime / 2000.0 * PI) * 0.2 + 0.8;  // Gentle pulse
  
  byte baseValue = (byte)(progress * 200 * pulse);
  
  // Light up decoders one by one
  int activeDecoders = (int)(progress * TOTAL_DECODERS);
  for (int decoder = 0; decoder <= activeDecoders && decoder < TOTAL_DECODERS; decoder++) {
    int startChannel = (decoder * CHANNELS_PER_DECODER) + 1;
    
    // Slight variation per decoder
    float variation = sin((decoder + sectionTime / 1000.0) * PI) * 30 + 225;
    byte value = constrain((int)(baseValue * (variation / 255.0)), 0, 255);
    
    for (int ch = 0; ch < CHANNELS_PER_DECODER; ch++) {
      dmxData[startChannel + ch] = value;
    }
  }
}

// Majestic wave (chorus - full expression)
void patternMajesticWave(unsigned long sectionTime, unsigned long cycleDuration) {
  float progress = (float)(sectionTime % cycleDuration) / cycleDuration;
  
  // Double wave - left to right and right to left
  float wavePos1 = progress * (TOTAL_DECODERS - 1);
  float wavePos2 = (1.0 - progress) * (TOTAL_DECODERS - 1);
  
  for (int decoder = 0; decoder < TOTAL_DECODERS; decoder++) {
    int startChannel = (decoder * CHANNELS_PER_DECODER) + 1;
    
    float distance1 = abs(wavePos1 - decoder);
    float distance2 = abs(wavePos2 - decoder);
    
    float brightness1 = exp(-distance1 * distance1 / 4.0) * 200;
    float brightness2 = exp(-distance2 * distance2 / 4.0) * 200;
    
    // Keep minimum brightness (always visible)
    byte value = constrain((int)(brightness1 + brightness2 + 55), 0, 255);
    
    for (int ch = 0; ch < CHANNELS_PER_DECODER; ch++) {
      dmxData[startChannel + ch] = value;
    }
  }
}

// Gentle pulse (interlude/breathing)
void patternGentlePulse(unsigned long sectionTime, unsigned long cycleDuration) {
  float progress = (float)(sectionTime % cycleDuration) / cycleDuration;
  
  // Smooth sine pulse
  float pulse = (sin(progress * 2 * PI) + 1.0) / 2.0;
  byte value = (byte)(pulse * 180 + 75);  // Range: 75-255
  
  // All decoders pulse together
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    dmxData[i] = value;
  }
}

// Cascade effect (flowing like water)
void patternCascade(unsigned long sectionTime, unsigned long cycleDuration) {
  float progress = (float)(sectionTime % cycleDuration) / cycleDuration;
  
  for (int decoder = 0; decoder < TOTAL_DECODERS; decoder++) {
    int startChannel = (decoder * CHANNELS_PER_DECODER) + 1;
    
    // Each decoder follows with delay
    float decoderProgress = progress - (decoder * 0.1);
    if (decoderProgress < 0) decoderProgress += 1.0;
    
    // Smooth curve
    float brightness = sin(decoderProgress * PI) * 255;
    byte value = constrain((int)brightness, 0, 255);
    
    for (int ch = 0; ch < CHANNELS_PER_DECODER; ch++) {
      dmxData[startChannel + ch] = value;
    }
  }
}

// Grand finale (climax)
void patternGrandFinale(unsigned long sectionTime, unsigned long duration) {
  float progress = (float)sectionTime / duration;
  
  // Dramatic swell
  float intensity = pow(progress, 0.7);  // Faster rise at start
  
  // Multiple waves overlapping
  float wave1 = sin((sectionTime / 4000.0) * PI * 2) * 0.5 + 0.5;
  float wave2 = sin((sectionTime / 3000.0) * PI * 2) * 0.3 + 0.7;
  
  for (int decoder = 0; decoder < TOTAL_DECODERS; decoder++) {
    int startChannel = (decoder * CHANNELS_PER_DECODER) + 1;
    
    // Different decoders peak at different times
    float decoderPhase = sin((decoder + sectionTime / 2000.0) * PI) * 0.2 + 0.8;
    
    byte value = constrain((int)(intensity * wave1 * wave2 * decoderPhase * 255), 100, 255);
    
    for (int ch = 0; ch < CHANNELS_PER_DECODER; ch++) {
      dmxData[startChannel + ch] = value;
    }
  }
}

// Gentle fade out (ending)
void patternGentleFadeOut(unsigned long sectionTime, unsigned long duration) {
  float progress = 1.0 - ((float)sectionTime / duration);
  
  // Smooth exponential fade
  float curve = pow(progress, 1.8);
  
  // Fade from outside to center (reverse of opening)
  for (int decoder = 0; decoder < TOTAL_DECODERS; decoder++) {
    int startChannel = (decoder * CHANNELS_PER_DECODER) + 1;
    
    // Edges fade first, center fades last
    float distance = abs(4.0 - decoder) / 4.0;
    float decoderFade = curve + (distance * 0.3);
    
    byte value = constrain((int)(decoderFade * 255), 0, 255);
    
    for (int ch = 0; ch < CHANNELS_PER_DECODER; ch++) {
      dmxData[startChannel + ch] = value;
    }
  }
}

void stopShow() {
  Serial.println("\n[STOP] Show stopped\n");
  isPlaying = false;
  memset(dmxData, 0, sizeof(dmxData));
  digitalWrite(LED_STATUS, LOW);
}
