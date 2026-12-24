/*
 * TEST DMX DEBUG - Kirim 1 Channel Saja
 * Untuk debug channel yang nyala sendiri
 */

#include <esp_dmx.h>

#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST DMX DEBUG");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX
  Serial.println("Setting up DMX...");
  memset(dmxData, 0, sizeof(dmxData));  // Clear ALL 513 bytes
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Failed!");
    while(1);
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  // Create DMX task
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0  // Core 0
  );
  
  dmxEnabled = true;
  Serial.println("OK DMX Ready\n");
  
  Serial.println("Commands:");
  Serial.println("  1-9  = Test Channel 1-9 ONLY");
  Serial.println("  t10  = Test Channel 10");
  Serial.println("  t15  = Test Channel 15");
  Serial.println("  t20  = Test Channel 20");
  Serial.println("  t30  = Test Channel 30");
  Serial.println("  a    = Test ALL Channels 1-30");
  Serial.println("  s    = Stop (all OFF)");
  Serial.println("  r    = RESET Decoder (force clear)");
  Serial.println("========================================\n");
}

void loop() {
  if (Serial.available()) {
    // Read command (bisa multi-character seperti "t10", "t20")
    String cmdStr = Serial.readStringUntil('\n');
    cmdStr.trim();
    
    // Clear ALL channels first
    memset(dmxData, 0, sizeof(dmxData));
    
    if (cmdStr.length() == 1) {
      char cmd = cmdStr[0];
      
      if (cmd >= '1' && cmd <= '9') {
        int ch = cmd - '0';
        Serial.printf("\n>>> TEST: Channel %d = 255 (others = 0)\n", ch);
        dmxData[ch] = 255;
        printDMXData();
      }
      else if (cmd == 'a') {
        Serial.println("\n>>> TEST: ALL Channels 1-30 = 255");
        for (int i = 1; i <= 30; i++) {
          dmxData[i] = 255;
        }
        printDMXData();
      }
      else if (cmd == 's') {
        Serial.println("\n>>> STOP: All channels = 0");
        memset(dmxData, 0, sizeof(dmxData));
        
        // Send multiple times to ensure decoder receives it
        Serial.println("Sending HARD ZERO (10x packets)...");
        for (int i = 0; i < 10; i++) {
          dmx_write(dmxPort, dmxData, 513);
          dmx_send(dmxPort, 513);
          dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
          delay(50);
          Serial.print(".");
        }
        Serial.println(" DONE");
        
        printDMXData();
      }
      else if (cmd == 'r') {
        Serial.println("\n>>> RESET DECODER: Send DMX BREAK signal");
        
        // Disable DMX to send BREAK
        dmxEnabled = false;
        delay(100);
        
        // Clear all data
        memset(dmxData, 0, sizeof(dmxData));
        
        // Re-enable and send
        dmxEnabled = true;
        
        // Send 20x to force decoder reset
        Serial.println("Sending RESET packets (20x)...");
        for (int i = 0; i < 20; i++) {
          dmx_write(dmxPort, dmxData, 513);
          dmx_send(dmxPort, 513);
          dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
          delay(100);
          Serial.print(".");
        }
        Serial.println(" DONE");
        Serial.println("If channels still ON, decoder is FAULTY!\n");
      }
    }
    else if (cmdStr.startsWith("t")) {
      // Parse "t10", "t15", "t20", dll
      int ch = cmdStr.substring(1).toInt();
      if (ch >= 1 && ch <= 30) {
        Serial.printf("\n>>> TEST: Channel %d = 255 (others = 0)\n", ch);
        dmxData[ch] = 255;
        printDMXData();
      } else {
        Serial.println("Invalid channel! Use t1-t30");
      }
    }
  }
  
  digitalWrite(LED_STATUS, (millis() / 500) % 2);
  delay(10);
}

void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      dmx_write(dmxPort, dmxData, 513);
      dmx_send(dmxPort, 513);
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    }
    vTaskDelay(10 / portTICK_PERIOD_MS);
  }
}

void printDMXData() {
  Serial.println("\nDMX Data being sent:");
  Serial.println("Channel | Value");
  Serial.println("--------|------");
  
  for (int i = 1; i <= 30; i++) {
    if (dmxData[i] > 0) {
      Serial.printf("   %2d   |  %3d\n", i, dmxData[i]);
    }
  }
  
  Serial.println("\n(Only showing non-zero channels)");
  Serial.println("If other channels light up, decoder address is wrong!\n");
}
