/*
 * TEST MAX3485 - 2 DECODERS - STATIC PATTERN
 * No choreography, no array, just static values
 * Test apakah MAX3485 cukup kuat untuk 2 decoders
 */

#include <esp_dmx.h>

#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define LED_PIN 2

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST MAX3485 - 2 DECODERS");
  Serial.println("Static Pattern (No CPU Load)");
  Serial.println("========================================\n");
  
  pinMode(LED_PIN, OUTPUT);
  
  // Setup DMX
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  dmx_driver_install(dmxPort, &config, 0);
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  Serial.println("DMX initialized");
  Serial.println("\nSetting all channels to 255 (full brightness)");
  Serial.println("Decoder 1: Channels 1-30");
  Serial.println("Decoder 2: Channels 31-60");
  Serial.println("\nIf MAX3485 is GOOD: Both decoders stay ON");
  Serial.println("If MAX3485 is WEAK: Decoders will disconnect\n");
  
  // Set all channels to 255 (full brightness)
  for (int i = 1; i <= 60; i++) {
    dmxData[i] = 255;
  }
  
  Serial.println("Waiting 5 seconds for decoders to initialize...");
  delay(5000);
  
  Serial.println("\n========================================");
  Serial.println("STARTING CONTINUOUS TRANSMISSION");
  Serial.println("========================================");
  Serial.println("Watch your decoders:");
  Serial.println("  - Should ALL light up");
  Serial.println("  - Should STAY lit (not disconnect)");
  Serial.println("  - Monitor for 5 minutes");
  Serial.println("========================================\n");
}

void loop() {
  // Send DMX continuously (no CPU load from choreography)
  for (int repeat = 0; repeat < 10; repeat++) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    delayMicroseconds(500);
  }
  
  // Status report every 10 seconds
  static unsigned long lastReport = 0;
  if (millis() - lastReport >= 10000) {
    lastReport = millis();
    Serial.printf("[%lu sec] DMX transmitting... Check decoders still ON?\n", millis() / 1000);
  }
  
  // LED heartbeat
  digitalWrite(LED_PIN, (millis() / 1000) % 2);
  
  delay(20);
}
