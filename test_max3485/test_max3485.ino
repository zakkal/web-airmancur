/*
 * TEST MAX3485 - Check if RS485 transceiver is working
 * 
 * This code will:
 * 1. Send DMX signal continuously
 * 2. Toggle all channels ON/OFF every second
 * 3. Monitor if DMX is being sent
 * 
 * HOW TO TEST:
 * 1. Upload this code to ESP32
 * 2. Connect 1 decoder to ESP32
 * 3. Watch Serial Monitor AND decoder lights
 * 
 * EXPECTED RESULT:
 * - Serial Monitor: "DMX Sending OK" every second
 * - Decoder: All lights ON → All lights OFF → repeat
 * 
 * IF MAX3485 RUSAK:
 * - Serial Monitor: Shows "DMX Sending OK" BUT
 * - Decoder: NO lights (tidak nyala sama sekali)
 */

#include <esp_dmx.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

// ===== DMX =====
dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== TEST STATE =====
bool allOn = true;
unsigned long lastToggle = 0;
const unsigned long TOGGLE_INTERVAL = 1000; // 1 second

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("MAX3485 TEST - RS485 Transceiver Check");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  setupDMX();
  delay(2000);
  
  Serial.println("========================================");
  Serial.println("TEST STARTED!");
  Serial.println("========================================");
  Serial.println("Expected behavior:");
  Serial.println("  1. Serial Monitor: 'DMX Sending OK'");
  Serial.println("  2. Decoder: All lights ON/OFF toggle");
  Serial.println("\nIf decoder NOT lighting up:");
  Serial.println("  → MAX3485 may be DAMAGED!");
  Serial.println("  → Or wiring problem");
  Serial.println("========================================\n");
  
  Serial.println("[TEST] Sending DMX signal...\n");
  
  // Start with all channels ON
  for (int i = 1; i <= 120; i++) {
    dmxData[i] = 255;
  }
}

void loop() {
  unsigned long now = millis();
  
  // Toggle all channels every second
  if (now - lastToggle >= TOGGLE_INTERVAL) {
    lastToggle = now;
    
    allOn = !allOn;
    
    // Set all 120 channels
    for (int i = 1; i <= 120; i++) {
      dmxData[i] = allOn ? 255 : 0;
    }
    
    Serial.print("[TEST] All channels: ");
    Serial.println(allOn ? "ON (255)" : "OFF (0)");
    Serial.println("       → Check decoder lights!");
    
    digitalWrite(LED_STATUS, allOn ? HIGH : LOW);
  }
  
  delay(100);
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX Pin: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("  RX Pin: GPIO %d (not used)\n", DMX_RX_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX driver install FAILED!");
    Serial.println("  → Check esp_dmx library installed");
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
  Serial.println("OK DMX driver installed\n");
}

void dmxTaskFunction(void *parameter) {
  unsigned long lastReport = 0;
  unsigned long sendCount = 0;
  
  while (true) {
    if (dmxEnabled) {
      // Send DMX continuously (5x burst)
      for (int repeat = 0; repeat < 5; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(500);
      }
      
      sendCount++;
      
      // Report every 2 seconds
      if (millis() - lastReport >= 2000) {
        lastReport = millis();
        Serial.printf("       DMX Sending OK (sent %lu bursts)\n", sendCount);
        Serial.println("       → If decoder NOT responding: MAX3485 may be damaged!\n");
      }
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}
