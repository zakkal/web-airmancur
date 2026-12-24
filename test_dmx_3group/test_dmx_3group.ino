/*
 * DMX 3-Group Cycling - DEBUG TEST
 * Test koneksi ESP32 → MAX485 → Decoder
 * 
 * Hardware:
 * - ESP32-S3-N16R8
 * - MAX485 Module
 * - 9 Decoders (270 channels)
 * 
 * Wiring:
 * ESP32 GPIO16 (TX) → MAX485 DI
 * ESP32 GPIO17 (RX) → MAX485 RO
 * ESP32 GPIO18 (EN) → MAX485 DE + RE (tied together)
 * MAX485 A → DMX+ (Green wire)
 * MAX485 B → DMX- (White wire)
 * MAX485 GND → DMX GND
 */

#include <esp_dmx.h>

// Pin Configuration
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DMX_EN_PIN 18
#define DMX_PORT DMX_NUM_2

// DMX Configuration
#define TOTAL_CHANNELS 270
byte dmxData[513] = {0};

// 3-Group Mapping
int group1[90]; // Channels: 1,4,7,10...
int group2[90]; // Channels: 2,5,8,11...
int group3[90]; // Channels: 3,6,9,12...

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("   DMX 3-GROUP CYCLING - DEBUG TEST");
  Serial.println("========================================\n");
  
  // Build 3-group mapping
  buildGroupMapping();
  
  // Initialize DMX
  Serial.println("[1/3] Initializing DMX...");
  Serial.println("   Hardware: ESP32-S3-N16R8");
  Serial.println("   TX Pin: GPIO16");
  Serial.println("   RX Pin: GPIO17");
  Serial.println("   EN Pin: GPIO18");
  Serial.println();
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  dmx_set_pin(DMX_PORT, DMX_TX_PIN, DMX_RX_PIN, DMX_EN_PIN);
  
  if (!dmx_driver_install(DMX_PORT, &config, 0)) {
    Serial.println("❌ DMX driver install FAILED!");
    Serial.println("\nPossible causes:");
    Serial.println("1. Wrong GPIO pins");
    Serial.println("2. esp_dmx library not installed");
    Serial.println("3. Hardware connection issue");
    while(1) {
      delay(1000);
    }
  }
  
  Serial.println("✅ DMX driver installed\n");
  
  // Test MAX485 connection
  Serial.println("[2/3] Testing MAX485 connection...");
  Serial.println("   Sending test pattern to all channels...");
  
  // Set all channels to 128 (50% brightness)
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    dmxData[i] = 128;
  }
  sendDMX();
  
  Serial.println("   ✅ Test pattern sent");
  Serial.println("   → Check if ANY decoder lights up at 50%");
  Serial.println();
  
  delay(3000);
  
  // Clear all
  for (int i = 0; i < 513; i++) {
    dmxData[i] = 0;
  }
  sendDMX();
  
  Serial.println("[3/3] Starting 3-group cycling test...");
  Serial.println("   Pattern: Group 1 → Group 2 → Group 3 → Repeat");
  Serial.println("   Speed: 1 second per group");
  Serial.println("   Brightness: 255 (100%)");
  Serial.println();
  Serial.println("========================================");
  Serial.println("   WATCH YOUR DECODERS!");
  Serial.println("========================================\n");
}

void loop() {
  static unsigned long lastChange = 0;
  static int activeGroup = 0; // 0=Group1, 1=Group2, 2=Group3
  
  if (millis() - lastChange >= 1000) {
    lastChange = millis();
    
    // Clear all channels
    for (int i = 1; i <= TOTAL_CHANNELS; i++) {
      dmxData[i] = 0;
    }
    
    // Turn on active group
    if (activeGroup == 0) {
      // Group 1: Channels 1,4,7,10...
      for (int i = 0; i < 90; i++) {
        dmxData[group1[i]] = 255;
      }
      Serial.println("🟢 GROUP 1 ON  (Channels: 1,4,7,10,13...)");
    } 
    else if (activeGroup == 1) {
      // Group 2: Channels 2,5,8,11...
      for (int i = 0; i < 90; i++) {
        dmxData[group2[i]] = 255;
      }
      Serial.println("🔵 GROUP 2 ON  (Channels: 2,5,8,11,14...)");
    } 
    else {
      // Group 3: Channels 3,6,9,12...
      for (int i = 0; i < 90; i++) {
        dmxData[group3[i]] = 255;
      }
      Serial.println("🟣 GROUP 3 ON  (Channels: 3,6,9,12,15...)");
    }
    
    // Send DMX
    sendDMX();
    
    // Next group
    activeGroup = (activeGroup + 1) % 3;
    
    // Print debug info every 10 cycles
    static int cycleCount = 0;
    cycleCount++;
    if (cycleCount % 10 == 0) {
      Serial.println("\n--- Status Check ---");
      Serial.print("   Cycles: ");
      Serial.println(cycleCount);
      Serial.println("   If you see NO light changes:");
      Serial.println("   1. Check MAX485 wiring (DI, DE, RE)");
      Serial.println("   2. Check DMX cable (A=Green, B=White)");
      Serial.println("   3. Check decoder power");
      Serial.println("   4. Verify decoder addresses\n");
    }
  }
}

// Build 3-group mapping
void buildGroupMapping() {
  Serial.println("[DEBUG] Building 3-group channel mapping...");
  
  int g1_idx = 0, g2_idx = 0, g3_idx = 0;
  
  for (int ch = 1; ch <= TOTAL_CHANNELS; ch++) {
    int groupNum = ((ch - 1) % 3); // 0, 1, 2
    
    if (groupNum == 0) {
      group1[g1_idx++] = ch;
    } else if (groupNum == 1) {
      group2[g2_idx++] = ch;
    } else {
      group3[g3_idx++] = ch;
    }
  }
  
  Serial.println("   Group 1: 90 channels (1,4,7,10...)");
  Serial.print("     First 5: ");
  for (int i = 0; i < 5; i++) {
    Serial.print(group1[i]);
    Serial.print(" ");
  }
  Serial.println("...");
  
  Serial.println("   Group 2: 90 channels (2,5,8,11...)");
  Serial.print("     First 5: ");
  for (int i = 0; i < 5; i++) {
    Serial.print(group2[i]);
    Serial.print(" ");
  }
  Serial.println("...");
  
  Serial.println("   Group 3: 90 channels (3,6,9,12...)");
  Serial.print("     First 5: ");
  for (int i = 0; i < 5; i++) {
    Serial.print(group3[i]);
    Serial.print(" ");
  }
  Serial.println("...");
  Serial.println();
}

// Send DMX packet
void sendDMX() {
  dmx_write(DMX_PORT, dmxData, 513);
  dmx_send(DMX_PORT, 513);
  dmx_wait_sent(DMX_PORT, DMX_TIMEOUT_TICK);
}
