/*
 * ========================================
 * DMX DEBUG TEST - 16CH DECODER SCAN
 * ========================================
 * Purpose: Test 11 decoder × 16CH (167 total)
 * Find decoder yang respond
 * 
 * What it does:
 * 1. Scan address 1-16 (decoder 1)
 * 2. Scan address 17-32 (decoder 2)
 * 3. dst... sampai decoder 11 (161-167, 7 channel only)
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
  Serial.println("🔍 DMX ADDRESS SCANNER - 16CH SYSTEM");
  Serial.println("========================================");
  Serial.println("Hardware: 11 Decoder × 16CH");
  Serial.println("Total: 167 channels (D11 = 7ch only)\n");
  
  pinMode(LED_PIN, OUTPUT);
  
  // DMX Init
  Serial.println("📡 Initializing DMX...");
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
  Serial.println("🔍 Starting address scan...");
  Serial.println("👀 Watch your decoders!\n");
  
  delay(2000);
}

int currentDecoder = 1;
int currentChannel = 1;
unsigned long lastChange = 0;

void loop() {
  // Clear all
  memset(dmxData, 0, sizeof(dmxData));
  
  // Calculate DMX address for 16CH system
  int dmxAddress = (currentDecoder - 1) * 16 + currentChannel;
  
  // Set channel ON (full brightness)
  if (dmxAddress <= 167) {
    dmxData[dmxAddress] = 255;
  }
  
  // Send DMX multiple times for reliability
  for (int i = 0; i < 3; i++) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  }
  
  // Print status every 300ms
  if (millis() - lastChange > 300) {
    Serial.printf("🔦 Decoder %d, CH %d → DMX %d | ", 
                  currentDecoder, currentChannel, dmxAddress);
    
    // Show DIP switch setting
    Serial.printf("DIP for D%d: ", currentDecoder);
    int dipAddress = (currentDecoder - 1) * 16 + 1;  // Start address of decoder
    for (int bit = 8; bit >= 0; bit--) {
      Serial.print((dipAddress >> bit) & 1 ? "✅" : "❌");
    }
    Serial.println();
    
    // Next channel
    currentChannel++;
    
    // Decoder 11 only has 7 channels!
    int maxChannels = (currentDecoder == 11) ? 7 : 16;
    
    if (currentChannel > maxChannels) {
      currentChannel = 1;
      currentDecoder++;
      
      if (currentDecoder > 11) {
        currentDecoder = 1;
        Serial.println("\n========================================");
        Serial.println("🔁 Scan complete! Restarting...");
        Serial.println("========================================\n");
        delay(3000);
      } else {
        Serial.println();
      }
    }
    
    lastChange = millis();
    digitalWrite(LED_PIN, !digitalRead(LED_PIN));
  }
  
  delay(50);
}
