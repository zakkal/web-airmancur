/*
 * ========================================
 * DMX DEBUG TEST - Scan All Addresses
 * ========================================
 * Purpose: Test semua DMX address 1-270
 * Find decoder yang respond
 * 
 * What it does:
 * 1. Scan address 1-30 (decoder 1)
 * 2. Scan address 31-60 (decoder 2)
 * 3. dst... sampai 270
 * 
 * Watch decoder mana yang nyala!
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
  Serial.println("🔍 DMX ADDRESS SCANNER");
  Serial.println("========================================\n");
  
  pinMode(LED_PIN, OUTPUT);
  
  // DMX Init
  memset(dmxData, 0, sizeof(dmxData));
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX Failed!");
    while(1) {
      digitalWrite(LED_PIN, !digitalRead(LED_PIN));
      delay(100);
    }
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✅ DMX Ready\n");
  Serial.println("🔍 Scanning DMX addresses...");
  Serial.println("Watch your decoder - which one turns ON?\n");
  
  delay(2000);
}

int currentDecoder = 1;
int currentChannel = 1;
unsigned long lastChange = 0;

void loop() {
  // Clear all
  memset(dmxData, 0, sizeof(dmxData));
  
  // Calculate DMX address
  int dmxAddress = (currentDecoder - 1) * 30 + currentChannel;
  
  // Set channel ON
  if (dmxAddress <= 270) {
    dmxData[dmxAddress] = 255;
  }
  
  // Send DMX
  for (int i = 0; i < 3; i++) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  }
  
  // Print status every 500ms
  if (millis() - lastChange > 500) {
    Serial.printf("🔦 Testing: Decoder %d, CH %d (DMX %d)\n", 
                  currentDecoder, currentChannel, dmxAddress);
    
    // Next channel
    currentChannel++;
    if (currentChannel > 30) {
      currentChannel = 1;
      currentDecoder++;
      
      if (currentDecoder > 9) {
        currentDecoder = 1;
        Serial.println("\n🔁 Restarting scan...\n");
        delay(2000);
      } else {
        Serial.println();
      }
    }
    
    lastChange = millis();
    digitalWrite(LED_PIN, !digitalRead(LED_PIN));
  }
  
  delay(50);
}
