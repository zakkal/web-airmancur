/*
 * TEST JAMBI DMX CONNECTION
 * Simple test to verify 4 decoders connect to MAX3485
 */

#include <esp_dmx.h>

// DMX Setup
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define LED_PIN 2

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
TaskHandle_t dmxTask;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST JAMBI DMX - 4 DECODERS");
  Serial.println("========================================\n");
  
  pinMode(LED_PIN, OUTPUT);
  
  // Clear DMX data
  memset(dmxData, 0, sizeof(dmxData));
  
  Serial.println("[1/3] Installing DMX driver...");
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("✗ DMX driver install FAILED!");
    while(1) {
      digitalWrite(LED_PIN, !digitalRead(LED_PIN));
      delay(100);
    }
  }
  Serial.println("✓ DMX driver installed");
  
  Serial.println("[2/3] Setting DMX pins...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  Serial.printf("  RX: GPIO %d\n", DMX_RX_PIN);
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✓ Pins configured");
  
  Serial.println("[3/3] Starting DMX task...");
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  Serial.println("✓ DMX task started on Core 0");
  
  Serial.println("\n========================================");
  Serial.println("DMX READY - Testing 4 decoders");
  Serial.println("========================================");
  Serial.println("\nCommands:");
  Serial.println("  1 = Test Decoder 1 (Address 1)");
  Serial.println("  2 = Test Decoder 2 (Address 31)");
  Serial.println("  3 = Test Decoder 3 (Address 61)");
  Serial.println("  4 = Test Decoder 4 (Address 91)");
  Serial.println("  a = Test ALL decoders");
  Serial.println("  s = Stop (all OFF)");
  Serial.println("========================================\n");
  
  // Turn on LED to show ready
  digitalWrite(LED_PIN, HIGH);
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    if (cmd == '1') {
      testDecoder1();
    } else if (cmd == '2') {
      testDecoder2();
    } else if (cmd == '3') {
      testDecoder3();
    } else if (cmd == '4') {
      testDecoder4();
    } else if (cmd == 'a' || cmd == 'A') {
      testAllDecoders();
    } else if (cmd == 's' || cmd == 'S') {
      stopAll();
    }
  }
  
  // Blink LED slowly to show running
  digitalWrite(LED_PIN, (millis() / 1000) % 2);
  delay(10);
}

void dmxTaskFunction(void *parameter) {
  unsigned long lastReport = 0;
  
  while (true) {
    // Send DMX continuously (10x repeat for stability)
    for (int i = 0; i < 10; i++) {
      dmx_write(dmxPort, dmxData, 513);
      dmx_send(dmxPort, 513);
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
      delayMicroseconds(500);
    }
    
    // Report every 2 seconds
    if (millis() - lastReport >= 2000) {
      lastReport = millis();
      reportStatus();
    }
    
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

void testDecoder1() {
  Serial.println("\n>>> TEST DECODER 1 (Address 1, DMX 1-30) <<<");
  
  // Clear all
  memset(dmxData, 0, sizeof(dmxData));
  delay(500);
  
  // Turn ON first 5 channels of Decoder 1
  for (int i = 1; i <= 5; i++) {
    dmxData[i] = 255;
  }
  
  Serial.println("Decoder 1 CH1-5 = 255");
  Serial.println("Check if decoder 1 LED is ON and channels 1-5 work\n");
}

void testDecoder2() {
  Serial.println("\n>>> TEST DECODER 2 (Address 31, DMX 31-60) <<<");
  
  // Clear all
  memset(dmxData, 0, sizeof(dmxData));
  delay(500);
  
  // Turn ON first 5 channels of Decoder 2
  for (int i = 31; i <= 35; i++) {
    dmxData[i] = 255;
  }
  
  Serial.println("Decoder 2 CH1-5 = 255");
  Serial.println("Check if decoder 2 LED is ON and channels 1-5 work\n");
}

void testDecoder3() {
  Serial.println("\n>>> TEST DECODER 3 (Address 61, DMX 61-90) <<<");
  
  // Clear all
  memset(dmxData, 0, sizeof(dmxData));
  delay(500);
  
  // Turn ON first 5 channels of Decoder 3
  for (int i = 61; i <= 65; i++) {
    dmxData[i] = 255;
  }
  
  Serial.println("Decoder 3 CH1-5 = 255");
  Serial.println("Check if decoder 3 LED is ON and channels 1-5 work\n");
}

void testDecoder4() {
  Serial.println("\n>>> TEST DECODER 4 (Address 91, DMX 91-120) <<<");
  
  // Clear all
  memset(dmxData, 0, sizeof(dmxData));
  delay(500);
  
  // Turn ON first 5 channels of Decoder 4
  for (int i = 91; i <= 95; i++) {
    dmxData[i] = 255;
  }
  
  Serial.println("Decoder 4 CH1-5 = 255");
  Serial.println("Check if decoder 4 LED is ON and channels 1-5 work\n");
}

void testAllDecoders() {
  Serial.println("\n>>> TEST ALL 4 DECODERS <<<");
  
  // Clear all first
  memset(dmxData, 0, sizeof(dmxData));
  delay(500);
  
  // Turn ON channel 1 of each decoder
  dmxData[1] = 255;   // Decoder 1 CH1
  dmxData[31] = 255;  // Decoder 2 CH1
  dmxData[61] = 255;  // Decoder 3 CH1
  dmxData[91] = 255;  // Decoder 4 CH1
  
  Serial.println("All decoders CH1 = 255");
  Serial.println("Check if ALL 4 decoder LEDs are ON\n");
}

void stopAll() {
  Serial.println("\n>>> STOP - ALL OFF <<<");
  
  memset(dmxData, 0, sizeof(dmxData));
  
  Serial.println("All channels cleared\n");
}

void reportStatus() {
  int activeCount = 0;
  String activeChannels = "";
  
  for (int i = 1; i <= 120; i++) {
    if (dmxData[i] > 0) {
      activeCount++;
      if (activeChannels.length() < 50) {
        activeChannels += "CH" + String(i) + "=" + String(dmxData[i]) + " ";
      }
    }
  }
  
  if (activeCount > 0) {
    Serial.printf("[DMX] Active: %d | %s\n", activeCount, activeChannels.c_str());
  }
}
