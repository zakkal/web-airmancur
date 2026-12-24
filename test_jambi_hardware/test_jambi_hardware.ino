/*
 * TEST HARDWARE JAMBI - Simple DMX Test
 * Test if ESP32 + MAX3485 connection is working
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

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST HARDWARE JAMBI - DMX Signal Test");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX
  setupDMX();
  delay(2000);
  
  // Set channel 1 to 255 (full ON)
  dmxData[1] = 255;
  Serial.println("Channel 1 set to 255 (FULL ON)");
  Serial.println("If decoder is at address 1, channel 1 should be ON");
  Serial.println("========================================\n");
}

void loop() {
  // Blink LED to show running
  digitalWrite(LED_STATUS, (millis() / 1000) % 2);
  
  // Print status every 5 seconds
  static unsigned long lastPrint = 0;
  if (millis() - lastPrint >= 5000) {
    lastPrint = millis();
    Serial.printf("[TEST] CH1=%d | DMX Enabled: %s\n", 
      dmxData[1], dmxEnabled ? "YES" : "NO");
  }
  
  delay(100);
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("  RX: GPIO %d\n", DMX_RX_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Driver Install FAILED!");
    return;
  }
  
  Serial.println("OK DMX driver installed");
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("OK DMX pins set");
  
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
  Serial.println("OK DMX Task created");
  Serial.println("OK DMX Ready\n");
}

void dmxTaskFunction(void *parameter) {
  Serial.println("[DMX Task] Started");
  
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet 5x for reliability
      for (int repeat = 0; repeat < 5; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(500);
      }
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}
