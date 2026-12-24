/*
 * DMX SINGLE CHANNEL TEST - DEBUG
 * Test paling simple: nyalain 1 channel aja (Channel 1 = Decoder 1 Output 1)
 * 
 * Kalau ini ga nyala, berarti masalah ada di:
 * 1. Wiring ESP32 ↔ MAX485
 * 2. Wiring MAX485 ↔ Decoder
 * 3. Decoder address salah
 * 4. Decoder rusak/power
 */

#include <esp_dmx.h>

#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DMX_EN_PIN 18
#define DMX_PORT DMX_NUM_2

byte dmxData[513] = {0};

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("   DMX SINGLE CHANNEL TEST");
  Serial.println("========================================\n");
  
  Serial.println("Test: Channel 1 blinking 0% → 100%");
  Serial.println("Expected: Decoder 1 Output 1 blinks\n");
  
  // Initialize DMX
  Serial.print("Initializing DMX... ");
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  dmx_set_pin(DMX_PORT, DMX_TX_PIN, DMX_RX_PIN, DMX_EN_PIN);
  
  if (!dmx_driver_install(DMX_PORT, &config, 0)) {
    Serial.println("FAILED!");
    Serial.println("\n❌ DMX driver install failed!");
    Serial.println("Check:");
    Serial.println("1. esp_dmx library installed?");
    Serial.println("2. GPIO pins correct?");
    while(1) delay(1000);
  }
  
  Serial.println("OK!\n");
  
  Serial.println("Wiring Check:");
  Serial.println("  ESP32 GPIO16 (TX) → MAX485 DI");
  Serial.println("  ESP32 GPIO17 (RX) → MAX485 RO");
  Serial.println("  ESP32 GPIO18 (EN) → MAX485 DE + RE");
  Serial.println("  MAX485 A → DMX+ (Green)");
  Serial.println("  MAX485 B → DMX- (White)");
  Serial.println("  MAX485 GND → Common GND\n");
  
  Serial.println("Decoder Check:");
  Serial.println("  Decoder 1 Address: 1 (DIP switches)");
  Serial.println("  Decoder 1 Power: ON");
  Serial.println("  Decoder 1 DMX IN: Connected to MAX485\n");
  
  Serial.println("========================================");
  Serial.println("   STARTING BLINK TEST");
  Serial.println("========================================\n");
}

void loop() {
  static unsigned long lastBlink = 0;
  static bool state = false;
  
  if (millis() - lastBlink >= 1000) {
    lastBlink = millis();
    state = !state;
    
    // Clear all
    for (int i = 0; i < 513; i++) {
      dmxData[i] = 0;
    }
    
    // Set channel 1
    if (state) {
      dmxData[1] = 255; // 100% brightness
      Serial.println("🟢 Channel 1 = 255 (ON)");
    } else {
      dmxData[1] = 0; // Off
      Serial.println("⚫ Channel 1 = 0 (OFF)");
    }
    
    // Send DMX
    dmx_write(DMX_PORT, dmxData, 513);
    dmx_send(DMX_PORT, 513);
    dmx_wait_sent(DMX_PORT, DMX_TIMEOUT_TICK);
    
    // Status every 10 seconds
    static int count = 0;
    count++;
    if (count % 10 == 0) {
      Serial.println("\n--- Status Check ---");
      Serial.print("Blink cycles: ");
      Serial.println(count);
      Serial.println("\nIf Decoder 1 Output 1 is NOT blinking:");
      Serial.println("  ❌ Hardware problem detected!");
      Serial.println("\nTroubleshooting:");
      Serial.println("  1. Swap DMX A and B wires");
      Serial.println("  2. Check MAX485 power (3.3V or 5V)");
      Serial.println("  3. Verify decoder address = 1");
      Serial.println("  4. Try different decoder");
      Serial.println("  5. Test with DMX tester tool\n");
    }
  }
}
