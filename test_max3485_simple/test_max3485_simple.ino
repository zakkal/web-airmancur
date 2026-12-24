/*
 * TEST MAX3485 - SUPER SIMPLE!
 * Test apakah MAX3485 bisa kirim DMX ke decoder 1
 * 
 * Setup:
 * - Colok HANYA decoder 1 (lepas decoder 2,3,4)
 * - DIP switch decoder 1: hanya switch 1 ON (address 1)
 * - Terminator: BOLEH ON atau OFF (cuma 1 decoder)
 */

#include <esp_dmx.h>

#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST MAX3485 - SUPER SIMPLE!");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX
  Serial.println("[SETUP] Installing DMX driver...");
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Driver Failed!");
    while (1) {
      digitalWrite(LED_STATUS, (millis() / 200) % 2);
      delay(100);
    }
  }
  
  Serial.println("[SETUP] Setting DMX pins...");
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  Serial.println("[SETUP] DMX Ready!\n");
  
  // Set decoder 1 (address 1, DMX channel 1-30) to FULL ON
  Serial.println("[TEST] Setting all channels to 255 (FULL ON)...");
  for (int i = 1; i <= 30; i++) {
    dmxData[i] = 255;
  }
  
  Serial.println("\n========================================");
  Serial.println("TEST STARTED!");
  Serial.println("========================================");
  Serial.println("Expected:");
  Serial.println("  - Decoder 1 should light up ALL channels");
  Serial.println("  - All 30 channels at FULL brightness");
  Serial.println("  - Stay ON continuously");
  Serial.println("\nIf decoder NOT lighting up:");
  Serial.println("  → MAX3485 rusak (need replacement)");
  Serial.println("  → Check wiring (TX pin, power, DMX cable)");
  Serial.println("========================================\n");
  
  delay(2000);
}

void loop() {
  // Send DMX continuously (10x untuk reliability!)
  for (int repeat = 0; repeat < 10; repeat++) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    delayMicroseconds(1000); // 1ms delay between repeats
  }
  
  // Print status every 2 seconds
  static unsigned long lastPrint = 0;
  if (millis() - lastPrint >= 2000) {
    lastPrint = millis();
    
    Serial.print("[STATUS] Sending DMX... ");
    Serial.print("Decoder 1 Address 1 (DMX 1-30) = 255");
    Serial.println(" | LED: " + String(dmxData[1]));
    
    // Blink LED to show it's running
    digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
  }
  
  delay(50); // 50ms delay
}
