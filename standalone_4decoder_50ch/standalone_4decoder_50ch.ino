/*
 * STANDALONE FOUNTAIN - 4 DECODERS (50 CHANNELS)
 * 
 * 4 Decoders = 120 channels max, tapi kita pakai 50 channels
 * - Decoder 1: Address 1 (Ch 1-30)
 * - Decoder 2: Address 31 (Ch 31-60) - pakai 20 channels (31-50)
 * - Decoder 3: Address 61 (Ch 61-90) - tidak dipakai
 * - Decoder 4: Address 91 (Ch 91-120) - tidak dipakai
 * 
 * Variasi Pattern:
 * 1 = Sequential 1→50 → OFF → Sequential 50→1
 * 2 = Wave build: 7ch + 6ch + 6ch + 7ch (26ch) → +24ch (50ch total)
 */

#include <esp_dmx.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

// ===== DMX =====
#define TOTAL_CHANNELS 120  // 4 decoders max capacity
#define USED_CHANNELS 50    // We only use 50 channels

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== PATTERN STATE =====
int currentPattern = 0;
bool isPlaying = false;
unsigned long patternStartTime = 0;

// Pattern timing
int delayMs = 200;  // Delay antar step (ms) - 200ms = 10 detik untuk 50 channels

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE 4 DECODER - 50 CHANNELS");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX
  setupDMX();
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands:");
  Serial.println("  1 = Full Choreography (Var 1 + Var 2 loop)");
  Serial.println("  s = Stop");
  Serial.println("  + = Speed up (decrease delay)");
  Serial.println("  - = Speed down (increase delay)");
  Serial.println("  t = Test Ch 1-10");
  Serial.println("  x = All OFF");
  Serial.println("========================================\n");
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    if (cmd == '1') {
      startFullChoreography();
    } else if (cmd == 's') {
      stopPattern();
    } else if (cmd == '+') {
      delayMs = max(50, delayMs - 20);
      Serial.printf("Speed UP! Delay: %dms\n", delayMs);
    } else if (cmd == '-') {
      delayMs = min(500, delayMs + 20);
      Serial.printf("Speed DOWN! Delay: %dms\n", delayMs);
    } else if (cmd == 't') {
      // TEST: Nyalain channel 1-10
      Serial.println("\nTEST: Channels 1-10 ON");
      memset(dmxData, 0, sizeof(dmxData));
      for (int i = 1; i <= 10; i++) {
        dmxData[i] = 255;
      }
    } else if (cmd == 'x') {
      // TEST: ALL OFF
      Serial.println("\nTEST: ALL OFF");
      memset(dmxData, 0, sizeof(dmxData));
    }
  }
  
  if (isPlaying) {
    runFullChoreography();
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  delay(10);
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("  Channels: %d (using %d)\n", TOTAL_CHANNELS, USED_CHANNELS);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Failed!");
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  // Create DMX task on Core 0
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0  // Core 0
  );
  
  dmxEnabled = true;
  Serial.println("OK DMX Ready\n");
}

void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet TWICE for reliability
      for (int repeat = 0; repeat < 2; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
      }
    }
    vTaskDelay(10 / portTICK_PERIOD_MS);
  }
}

void stopPattern() {
  Serial.println("\nSTOP\n");
  isPlaying = false;
  currentPattern = 0;
  memset(dmxData, 0, sizeof(dmxData));
  digitalWrite(LED_STATUS, LOW);
}

// ===== FULL CHOREOGRAPHY: Variasi 1 + 2 (auto loop) =====
void startFullChoreography() {
  Serial.println("\n=== FULL CHOREOGRAPHY START ===");
  Serial.println("Variasi 1: Build 1→50 → OFF → 50→1 → OFF");
  Serial.println("Jeda 3 detik");
  Serial.println("Variasi 2: Wave (7+6+6+7=26) → +24 (50) → OFF");
  Serial.println("Jeda 3 detik → Loop\n");
  
  currentPattern = 1;
  isPlaying = true;
  patternStartTime = millis();
  
  digitalWrite(LED_STATUS, HIGH);
}

void runFullChoreography() {
  static int phase = 0;  // 0-2=Var1, 3=jeda1, 4-8=Var2, 9=jeda2
  static int step = 0;
  static unsigned long lastUpdate = 0;
  
  unsigned long now = millis();
  
  // ===== VARIASI 1: Sequential Build =====
  if (phase == 0) {
    // Phase 0: Build 1→50
    if (now - lastUpdate < delayMs) return;
    lastUpdate = now;
    
    if (step <= 50) {
      dmxData[step] = 255;
      if (step % 5 == 0) Serial.printf("Var1: Build 1→%d\n", step);
      step++;
    }
    if (step > 50) {
      Serial.println("Var1: ALL 50 ON");
      delay(500);
      phase = 1;
      step = 0;
    }
  }
  else if (phase == 1) {
    // Phase 1: ALL OFF
    memset(dmxData, 0, sizeof(dmxData));
    Serial.println("Var1: ALL OFF");
    delay(500);
    phase = 2;
    step = 50;
  }
  else if (phase == 2) {
    // Phase 2: Build 50→1
    if (now - lastUpdate < delayMs) return;
    lastUpdate = now;
    
    if (step >= 1) {
      dmxData[step] = 255;
      if (step % 5 == 0) Serial.printf("Var1: Build 50→%d\n", step);
      step--;
    }
    if (step < 1) {
      Serial.println("Var1: ALL 50 ON");
      delay(500);
      memset(dmxData, 0, sizeof(dmxData));
      Serial.println("Var1: ALL OFF");
      phase = 3;
      step = 0;
    }
  }
  else if (phase == 3) {
    // JEDA 3 detik antara Variasi 1 dan 2
    Serial.println("\n=== JEDA 3 DETIK ===\n");
    delay(3000);
    Serial.println("=== VARIASI 2 START ===\n");
    phase = 4;
  }
  
  // ===== VARIASI 2: Wave Build =====
  else if (phase == 4) {
    // Wave 1: 7 channels (1-7) simultaneously
    for (int i = 1; i <= 7; i++) {
      dmxData[i] = 255;
    }
    Serial.println("Var2: Wave 1 → Ch 1-7 (7ch)");
    delay(delayMs * 3);
    phase = 5;
  }
  else if (phase == 5) {
    // Wave 2: +6 channels (8-13) simultaneously
    for (int i = 8; i <= 13; i++) {
      dmxData[i] = 255;
    }
    Serial.println("Var2: Wave 2 → Ch 8-13 (+6ch, total 13)");
    delay(delayMs * 3);
    phase = 6;
  }
  else if (phase == 6) {
    // Wave 3: +6 channels (14-19) simultaneously
    for (int i = 14; i <= 19; i++) {
      dmxData[i] = 255;
    }
    Serial.println("Var2: Wave 3 → Ch 14-19 (+6ch, total 19)");
    delay(delayMs * 3);
    phase = 7;
  }
  else if (phase == 7) {
    // Wave 4: +7 channels (20-26) simultaneously
    for (int i = 20; i <= 26; i++) {
      dmxData[i] = 255;
    }
    Serial.println("Var2: Wave 4 → Ch 20-26 (+7ch, total 26)");
    delay(delayMs * 3);
    phase = 8;
  }
  else if (phase == 8) {
    // Final: +24 channels (27-50) SIMULTANEOUSLY!
    for (int i = 27; i <= 50; i++) {
      dmxData[i] = 255;
    }
    Serial.println("Var2: Final Wave → Ch 27-50 (+24ch TOGETHER, total 50!)");
    delay(2000);  // Hold all ON
    
    // ALL OFF
    memset(dmxData, 0, sizeof(dmxData));
    Serial.println("Var2: ALL OFF");
    delay(500);
    phase = 9;
  }
  else if (phase == 9) {
    // JEDA 3 detik sebelum loop
    Serial.println("\n=== JEDA 3 DETIK ===\n");
    delay(3000);
    Serial.println("=== LOOP RESTART ===\n");
    phase = 0;
    step = 1;
  }
}
