/*
 * DEBUG VERSION - STANDALONE JAMBI ULTRA STABLE
 * 
 * This is a SIMPLIFIED version to test MAX3485 connection
 * 
 * WHAT THIS DOES:
 * 1. Only tests DMX (no DFPlayer, no button)
 * 2. Simple pattern: All channels ON 255, then OFF 0
 * 3. Detailed Serial output showing connection status
 * 4. Slower speed for easier debugging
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
bool channelsOn = false;
unsigned long lastToggle = 0;
const unsigned long toggleInterval = 3000; // Toggle every 3 seconds
unsigned long packetsSent = 0;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("DEBUG VERSION - JAMBI ULTRA STABLE");
  Serial.println("Testing MAX3485 Connection");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  Serial.println("[HARDWARE CHECK]");
  Serial.println("Please verify wiring:");
  Serial.println("  ESP32 GPIO 16 → MAX3485 DI");
  Serial.println("  ESP32 GPIO 17 → MAX3485 RO");
  Serial.println("  ESP32 5V → MAX3485 VCC");
  Serial.println("  ESP32 GND → MAX3485 GND");
  Serial.println("  MAX3485 A → Decoder A");
  Serial.println("  MAX3485 B → Decoder B");
  Serial.println("  MAX3485 GND → Decoder GND\n");
  
  Serial.println("[DIP SWITCH CHECK]");
  Serial.println("Decoder 1 must be set to Address 1:");
  Serial.println("  Switch 1: ON");
  Serial.println("  Switch 2-10: OFF\n");
  
  setupDMX();
  
  Serial.println("========================================");
  Serial.println("TEST PATTERN:");
  Serial.println("  - All channels ON (255) for 3 seconds");
  Serial.println("  - All channels OFF (0) for 3 seconds");
  Serial.println("  - Repeat forever");
  Serial.println("========================================");
  Serial.println("EXPECTED:");
  Serial.println("  - Decoder LED should blink/flash");
  Serial.println("  - All pumps should turn ON/OFF together");
  Serial.println("========================================\n");
  
  Serial.println("[STARTING TEST IN 3 SECONDS...]\n");
  delay(3000);
  
  Serial.println("[TEST RUNNING - Watch decoder!]\n");
  lastToggle = millis();
}

void loop() {
  // Toggle channels every 3 seconds
  if (millis() - lastToggle >= toggleInterval) {
    channelsOn = !channelsOn;
    
    Serial.println("\n========================================");
    if (channelsOn) {
      Serial.println("[TEST] ALL CHANNELS ON (255)");
      Serial.println("Expected: All pumps should turn ON NOW!");
      
      // Set all channels to 255 (full power)
      for (int i = 1; i <= 120; i++) {
        dmxData[i] = 255;
      }
    } else {
      Serial.println("[TEST] ALL CHANNELS OFF (0)");
      Serial.println("Expected: All pumps should turn OFF NOW!");
      
      // Set all channels to 0 (off)
      memset(dmxData, 0, sizeof(dmxData));
    }
    Serial.println("========================================");
    Serial.printf("Decoder LED blinking? (YES/NO): _____\n");
    Serial.printf("Pumps responding? (YES/NO): _____\n");
    Serial.printf("Packets sent so far: %lu\n", packetsSent);
    Serial.println("========================================\n");
    
    lastToggle = millis();
    digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
  }
  
  yield();
  delay(10);
}

void setupDMX() {
  Serial.println("[DMX] Initializing...");
  Serial.printf("  TX Pin: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("  RX Pin: GPIO %d\n", DMX_RX_PIN);
  
  // Clear DMX data
  memset(dmxData, 0, sizeof(dmxData));
  
  // Configure DMX
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  Serial.print("[DMX] Installing driver... ");
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("FAILED!");
    Serial.println("\n[ERROR] DMX driver install failed!");
    Serial.println("Possible causes:");
    Serial.println("  1. esp_dmx library not installed");
    Serial.println("  2. GPIO pins already in use");
    Serial.println("  3. Memory allocation failed\n");
    
    while(1) {
      digitalWrite(LED_STATUS, (millis() / 200) % 2);
      delay(100);
    }
  }
  Serial.println("OK!");
  
  // Set pins
  Serial.print("[DMX] Setting pins... ");
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("OK!");
  
  // Create DMX task
  Serial.print("[DMX] Creating task... ");
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  Serial.println("OK!");
  
  dmxEnabled = true;
  
  Serial.println("[DMX] ✅ DMX Ready!\n");
  Serial.println("[INFO] DMX task sending packets in background...\n");
  
  delay(1000);
}

void dmxTaskFunction(void *parameter) {
  unsigned long lastReport = 0;
  
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet 10x for ultra reliability
      for (int repeat = 0; repeat < 10; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(300);
      }
      
      packetsSent++;
      
      // Report every 2 seconds
      if (millis() - lastReport >= 2000) {
        lastReport = millis();
        
        Serial.print("[DMX TASK] Sending... ");
        Serial.printf("Packets: %lu | ", packetsSent);
        
        // Count active channels
        int activeCount = 0;
        for (int i = 1; i <= 120; i++) {
          if (dmxData[i] > 0) activeCount++;
        }
        Serial.printf("Active channels: %d/120 | ", activeCount);
        Serial.printf("Value: %d\n", dmxData[1]);
      }
    }
    vTaskDelay(25 / portTICK_PERIOD_MS);
  }
}
