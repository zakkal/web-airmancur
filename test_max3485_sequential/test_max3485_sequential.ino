/*
 * TEST MAX3485 - SEQUENTIAL (SATU-SATU)
 * Nyalain channel 1 → 2 → 3 → ... → 30 (satu per satu)
 * 
 * Setup:
 * - Colok HANYA decoder 1 (lepas decoder 2,3,4)
 * - DIP switch decoder 1: hanya switch 1 ON (address 1)
 */

#include <esp_dmx.h>

#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];

int currentChannel = 1;
unsigned long lastChange = 0;
const unsigned long CHANGE_DELAY = 500; // 500ms per channel (0.5 detik)

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST MAX3485 - SEQUENTIAL!");
  Serial.println("Nyalain satu-satu (CH1→CH2→CH3→...→CH30)");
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
  
  Serial.println("========================================");
  Serial.println("TEST STARTED!");
  Serial.println("Expected:");
  Serial.println("  - Channel 1 nyala → off");
  Serial.println("  - Channel 2 nyala → off");
  Serial.println("  - ... (satu per satu)");
  Serial.println("  - Channel 30 nyala → loop ke channel 1");
  Serial.println("========================================\n");
  
  delay(1000);
}

void loop() {
  // Check if time to change channel
  if (millis() - lastChange >= CHANGE_DELAY) {
    lastChange = millis();
    
    // Clear all channels
    for (int i = 1; i <= 30; i++) {
      dmxData[i] = 0;
    }
    
    // Turn ON current channel
    dmxData[currentChannel] = 255;
    
    // Print status
    Serial.printf("[CH %2d] ON (brightness 255)\n", currentChannel);
    
    // Move to next channel
    currentChannel++;
    if (currentChannel > 30) {
      currentChannel = 1;
      Serial.println("\n--- LOOP BACK TO CHANNEL 1 ---\n");
    }
  }
  
  // Send DMX continuously (10x untuk reliability!)
  for (int repeat = 0; repeat < 10; repeat++) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    delayMicroseconds(1000);
  }
  
  // Blink LED
  digitalWrite(LED_STATUS, (millis() / 250) % 2);
  
  delay(20);
}
