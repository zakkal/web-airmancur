/*
 * ========================================
 * DMX TEST - ALL DECODER 16CH ON
 * ========================================
 * Purpose: Nyalain SEMUA decoder 1-11 sekaligus
 * Test: Decoder mana aja yang nyala
 * 
 * Expected: Semua 11 decoder nyala (167 channels)
 * Reality: Check decoder mana yang respond
 */

#include <esp_dmx.h>

#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define LED_PIN 2

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n\n========================================");
  Serial.println("🔦 ALL DECODER TEST - 16CH SYSTEM");
  Serial.println("========================================");
  Serial.println("Hardware: 11 Decoder × 16CH");
  Serial.println("Total: 167 channels (D11 = 7ch only)\n");
  
  pinMode(LED_PIN, OUTPUT);
  digitalWrite(LED_PIN, LOW);
  
  // DMX Init
  Serial.println("[1/3] Initializing DMX...");
  memset(dmxData, 0, sizeof(dmxData));
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("      ❌ DMX Failed!");
    while(1) {
      digitalWrite(LED_PIN, !digitalRead(LED_PIN));
      delay(100);
    }
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("      ✅ DMX driver ready");
  
  // Set ALL channels ON
  Serial.println("\n[2/3] Setting DMX values...");
  Serial.println("      Turning ON all 167 channels...");
  
  for (int ch = 1; ch <= 167; ch++) {
    dmxData[ch] = 255;  // Full brightness
  }
  
  Serial.println("      ✅ All channels set to 255");
  
  // Print expected decoder mapping
  Serial.println("\n[3/3] Decoder mapping:");
  Serial.println("      Decoder 1  → DMX 1-16");
  Serial.println("      Decoder 2  → DMX 17-32");
  Serial.println("      Decoder 3  → DMX 33-48");
  Serial.println("      Decoder 4  → DMX 49-64");
  Serial.println("      Decoder 5  → DMX 65-80");
  Serial.println("      Decoder 6  → DMX 81-96");
  Serial.println("      Decoder 7  → DMX 97-112");
  Serial.println("      Decoder 8  → DMX 113-128");
  Serial.println("      Decoder 9  → DMX 129-144");
  Serial.println("      Decoder 10 → DMX 145-160");
  Serial.println("      Decoder 11 → DMX 161-167 (7ch only!)");
  
  Serial.println("\n========================================");
  Serial.println("✅ READY - Sending DMX...");
  Serial.println("========================================\n");
  Serial.println("👀 CHECK YOUR DECODERS:");
  Serial.println("   - Which decoders turn ON?");
  Serial.println("   - Which decoders stay OFF?");
  Serial.println("   - Is DIP switch correct?\n");
  
  digitalWrite(LED_PIN, HIGH);
  delay(1000);
}

void loop() {
  // Send DMX continuously
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  // Status every 2 seconds
  static unsigned long lastStatus = 0;
  if (millis() - lastStatus > 2000) {
    Serial.print("📡 Sending DMX (all 167 ON) | Uptime: ");
    Serial.print(millis() / 1000);
    Serial.println(" sec");
    
    // LED heartbeat
    digitalWrite(LED_PIN, !digitalRead(LED_PIN));
    
    lastStatus = millis();
  }
  
  delay(50);
}
