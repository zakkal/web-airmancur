/*
 * DEBUG TEST - MAX3485 CONNECTION TO DECODER
 * 
 * Test apakah MAX3485 nyambung ke decoder atau tidak
 * 
 * Expected hasil:
 * - Decoder LED kedip/nyala kalau signal masuk
 * - Pump nyala kalau channel di-set 255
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
int testChannel = 1;
unsigned long lastChannelChange = 0;
const unsigned long channelChangeInterval = 2000; // 2 seconds per channel

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("DEBUG TEST - MAX3485 CONNECTION");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  setupDMX();
  
  Serial.println("========================================");
  Serial.println("TEST MODE:");
  Serial.println("  - Testing DMX channels 1-30");
  Serial.println("  - Each channel ON for 2 seconds");
  Serial.println("  - Value: 255 (full power)");
  Serial.println("========================================");
  Serial.println("WIRING CHECK:");
  Serial.println("  ESP32 GPIO 16 → MAX3485 DI");
  Serial.println("  ESP32 GPIO 17 → MAX3485 RO");
  Serial.println("  ESP32 5V → MAX3485 VCC");
  Serial.println("  ESP32 GND → MAX3485 GND");
  Serial.println("  MAX3485 A → Decoder A");
  Serial.println("  MAX3485 B → Decoder B");
  Serial.println("  MAX3485 GND → Decoder GND");
  Serial.println("========================================\n");
  
  Serial.println("[INIT] Waiting 3 seconds before test...");
  delay(3000);
  Serial.println("[INIT] Starting test!\n");
  
  lastChannelChange = millis();
}

void loop() {
  // Change channel every 2 seconds
  if (millis() - lastChannelChange >= channelChangeInterval) {
    // Turn off previous channel
    dmxData[testChannel] = 0;
    
    // Move to next channel
    testChannel++;
    if (testChannel > 30) {
      testChannel = 1; // Loop back to channel 1
      Serial.println("\n[TEST] Restarting from channel 1\n");
    }
    
    // Turn on new channel
    dmxData[testChannel] = 255;
    
    Serial.println("========================================");
    Serial.printf("[TEST] Channel %d = 255 (ON)\n", testChannel);
    Serial.println("========================================");
    Serial.printf("DMX Address: %d\n", testChannel);
    Serial.printf("Expected: Decoder pump %d should turn ON\n", testChannel);
    Serial.println("Check decoder:");
    Serial.println("  1. LED indicator nyala/kedip?");
    Serial.println("  2. Pump nyala?");
    Serial.println("========================================\n");
    
    lastChannelChange = millis();
    digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
  }
  
  yield();
  delay(10);
}

void setupDMX() {
  Serial.println("[DMX] Setting up...");
  Serial.printf("  TX Pin: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("  RX Pin: GPIO %d\n", DMX_RX_PIN);
  
  // Clear DMX data
  memset(dmxData, 0, sizeof(dmxData));
  
  // Configure DMX
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("[ERROR] DMX driver install failed!");
    Serial.println("  Check esp_dmx library installed!");
    while(1) {
      digitalWrite(LED_STATUS, (millis() / 200) % 2);
      delay(100);
    }
  }
  
  // Set pins
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  // Create DMX task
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
  Serial.println("[DMX] ✅ Ready!\n");
  
  delay(1000);
}

void dmxTaskFunction(void *parameter) {
  unsigned long lastMonitor = 0;
  unsigned long packetCount = 0;
  
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet 10x for reliability
      for (int repeat = 0; repeat < 10; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(300);
      }
      
      packetCount++;
      
      // Monitor every 1 second
      if (millis() - lastMonitor >= 1000) {
        lastMonitor = millis();
        
        Serial.print("[DMX] ");
        Serial.printf("Packets sent: %lu | ", packetCount);
        Serial.printf("Current channel: %d | ", testChannel);
        Serial.printf("Value: %d\n", dmxData[testChannel]);
      }
    }
    vTaskDelay(25 / portTICK_PERIOD_MS);
  }
}
