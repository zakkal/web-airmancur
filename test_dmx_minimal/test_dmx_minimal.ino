/*
 * MINIMAL DMX TEST
 * Test HANYA DMX tanpa DFPlayer, tanpa show data
 * Hanya kirim ALL CHANNELS ON untuk test koneksi
 */

#include <esp_dmx.h>

// PINS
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
  Serial.println("MINIMAL DMX TEST");
  Serial.println("Testing DMX connection to MAX3485");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Setup DMX
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX driver install FAILED!");
    while(1) {
      digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
      delay(100);
    }
  }
  
  Serial.println("OK DMX driver installed");
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("OK DMX pins set");
  
  // Create DMX task on Core 0
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  
  dmxEnabled = true;
  Serial.println("OK DMX task created\n");
  
  Serial.println("========================================");
  Serial.println("DMX READY - Testing ALL CHANNELS ON");
  Serial.println("Commands:");
  Serial.println("  1 = ALL CHANNELS ON (255)");
  Serial.println("  2 = FIRST 30 CHANNELS ON (Decoder 1)");
  Serial.println("  3 = CHANNELS 31-60 ON (Decoder 2)");
  Serial.println("  4 = CHANNELS 61-90 ON (Decoder 3)");
  Serial.println("  5 = CHANNELS 91-120 ON (Decoder 4)");
  Serial.println("  0 = ALL OFF");
  Serial.println("========================================\n");
  
  delay(2000);
  
  // Auto test: Turn ON first 30 channels
  Serial.println("AUTO TEST: Turning ON first 30 channels (Decoder 1)...\n");
  for (int i = 1; i <= 30; i++) {
    dmxData[i] = 255;
  }
  
  digitalWrite(LED_STATUS, HIGH);
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    // Clear all first
    memset(dmxData, 0, sizeof(dmxData));
    
    if (cmd == '1') {
      Serial.println("\n>>> ALL 120 CHANNELS ON <<<\n");
      for (int i = 1; i <= 120; i++) {
        dmxData[i] = 255;
      }
      digitalWrite(LED_STATUS, HIGH);
    }
    else if (cmd == '2') {
      Serial.println("\n>>> DECODER 1 (CH 1-30) ON <<<\n");
      for (int i = 1; i <= 30; i++) {
        dmxData[i] = 255;
      }
      digitalWrite(LED_STATUS, HIGH);
    }
    else if (cmd == '3') {
      Serial.println("\n>>> DECODER 2 (CH 31-60) ON <<<\n");
      for (int i = 31; i <= 60; i++) {
        dmxData[i] = 255;
      }
      digitalWrite(LED_STATUS, HIGH);
    }
    else if (cmd == '4') {
      Serial.println("\n>>> DECODER 3 (CH 61-90) ON <<<\n");
      for (int i = 61; i <= 90; i++) {
        dmxData[i] = 255;
      }
      digitalWrite(LED_STATUS, HIGH);
    }
    else if (cmd == '5') {
      Serial.println("\n>>> DECODER 4 (CH 91-120) ON <<<\n");
      for (int i = 91; i <= 120; i++) {
        dmxData[i] = 255;
      }
      digitalWrite(LED_STATUS, HIGH);
    }
    else if (cmd == '0') {
      Serial.println("\n>>> ALL OFF <<<\n");
      digitalWrite(LED_STATUS, LOW);
    }
  }
  
  delay(10);
}

void dmxTaskFunction(void *parameter) {
  unsigned long lastMonitor = 0;
  
  while (true) {
    if (dmxEnabled) {
      // Send DMX packet 5x for reliability
      for (int repeat = 0; repeat < 5; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(500);
      }
      
      // Monitor every 2 seconds
      if (millis() - lastMonitor >= 2000) {
        lastMonitor = millis();
        printDMXStatus();
      }
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

void printDMXStatus() {
  Serial.print("[DMX] ");
  
  int activeCount = 0;
  for (int i = 1; i <= 120; i++) {
    if (dmxData[i] > 0) activeCount++;
  }
  
  if (activeCount == 0) {
    Serial.println("All OFF");
    return;
  }
  
  Serial.printf("Active: %d/120 channels | ", activeCount);
  Serial.printf("CH1=%d CH30=%d CH31=%d CH60=%d CH61=%d CH90=%d CH91=%d CH120=%d\n",
    dmxData[1], dmxData[30], dmxData[31], dmxData[60], 
    dmxData[61], dmxData[90], dmxData[91], dmxData[120]);
}
