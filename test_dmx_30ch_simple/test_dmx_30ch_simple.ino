/*
 * ========================================
 * DMX CONNECTION TEST - 30CH DECODER
 * ========================================
 * Purpose: Test MAX3485 and Decoder connection
 * Target: Decoder 1 (DMX 1-30)
 * 
 * What it does:
 * - Turn ON all 30 channels of decoder 1 (full brightness)
 * - Send DMX continuously
 * - Report status to Serial Monitor
 * 
 * Expected: Decoder 1 semua channel nyala penuh
 * If not: Hardware problem!
 */

#include <esp_dmx.h>

// Pin Configuration
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define LED_PIN 2

// DMX
dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
bool dmxOK = false;

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n\n========================================");
  Serial.println("🧪 DMX CONNECTION TEST - 30CH DECODER");
  Serial.println("========================================");
  Serial.println("Target: Decoder 1 (DMX Address 1-30)");
  Serial.println("Expected: All 30 channels turn ON\n");
  
  // LED
  pinMode(LED_PIN, OUTPUT);
  digitalWrite(LED_PIN, LOW);
  
  // Initialize DMX data
  Serial.println("[1/4] Clearing DMX buffer...");
  memset(dmxData, 0, sizeof(dmxData));
  delay(100);
  Serial.println("      ✅ Buffer cleared (513 bytes)");
  
  // Install DMX driver
  Serial.println("\n[2/4] Installing DMX driver...");
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("      ❌ DMX DRIVER FAILED!");
    Serial.println("\n🚨 CHECK:");
    Serial.println("   - ESP32 power OK?");
    Serial.println("   - esp_dmx library installed?");
    Serial.println("   - GPIO 16/17 not used by other?");
    while (1) {
      digitalWrite(LED_PIN, !digitalRead(LED_PIN));
      delay(100);
    }
  }
  
  Serial.println("      ✅ DMX driver installed");
  
  // Set pins
  Serial.println("\n[3/4] Configuring GPIO pins...");
  Serial.printf("      TX: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("      RX: GPIO %d\n", DMX_RX_PIN);
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  delay(100);
  Serial.println("      ✅ GPIO configured");
  
  dmxOK = true;
  
  // Set decoder 1 channels to full ON
  Serial.println("\n[4/4] Setting DMX values...");
  Serial.println("      Decoder 1 (DMX 1-30) = 255 (FULL ON)");
  
  for (int ch = 1; ch <= 30; ch++) {
    dmxData[ch] = 255;  // Full brightness
  }
  
  Serial.println("      ✅ DMX data ready");
  
  // Success!
  Serial.println("\n========================================");
  Serial.println("✅ INITIALIZATION COMPLETE!");
  Serial.println("========================================\n");
  Serial.println("📡 NOW SENDING DMX...");
  Serial.println("🔦 Decoder 1 (all 30 channels) should turn ON!\n");
  Serial.println("If decoder is OFF:");
  Serial.println("1. Check MAX3485 wiring (VCC=5V, GND, DI=GPIO16, RO=GPIO17)");
  Serial.println("2. Check DMX cable (A/B to decoder)");
  Serial.println("3. Check decoder power ON");
  Serial.println("4. Check decoder DIP switch = DMX address 1");
  Serial.println("\nSending DMX continuously...\n");
  
  digitalWrite(LED_PIN, HIGH);
  delay(1000);
}

void loop() {
  if (!dmxOK) return;
  
  // Send DMX packet
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  // Status update every second
  static unsigned long lastStatus = 0;
  if (millis() - lastStatus > 1000) {
    Serial.print("📡 Sending DMX... ");
    Serial.print("Uptime: ");
    Serial.print(millis() / 1000);
    Serial.println(" sec");
    
    // LED heartbeat
    digitalWrite(LED_PIN, !digitalRead(LED_PIN));
    
    lastStatus = millis();
  }
  
  delay(50);  // 20Hz refresh rate
}
