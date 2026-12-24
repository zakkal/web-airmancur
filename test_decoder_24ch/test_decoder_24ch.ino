/*
 * ========================================
 * TEST DECODER - 11 DECODER × 24 CHANNEL
 * ========================================
 * Ketik angka 1-11 di Serial Monitor untuk test decoder
 * Ketik 0 untuk matikan semua
 * Ketik a untuk ON semua decoder
 * 
 * RELAY PROTECTION:
 * - Channel nyala SATU PER SATU dengan delay 5 detik
 * - Total waktu: 120 detik per decoder (2 MENIT - ULTRA SLOW BUILD UP)
 * - Ini untuk protect AC relay agar tidak rusak!
 * 
 * Decoder addressing (24CH):
 * Decoder 1:  Address 1   (DMX 1-24)
 * Decoder 2:  Address 25  (DMX 25-48)
 * Decoder 3:  Address 49  (DMX 49-72)
 * Decoder 4:  Address 73  (DMX 73-96)
 * Decoder 5:  Address 97  (DMX 97-120)
 * Decoder 6:  Address 121 (DMX 121-144)
 * Decoder 7:  Address 145 (DMX 145-168)
 * Decoder 8:  Address 169 (DMX 169-192)
 * Decoder 9:  Address 193 (DMX 193-216)
 * Decoder 10: Address 217 (DMX 217-240)
 * Decoder 11: Address 241 (DMX 241-264)
 */

#include <esp_dmx.h>

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

// ===== DMX CONFIGURATION =====
#define TOTAL_DECODERS 11
#define CHANNELS_PER_DECODER 24
#define TOTAL_CHANNELS 264

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
TaskHandle_t dmxTask;

// ===== DMX TASK =====
void dmxTaskFunction(void *parameter) {
  while (true) {
    // Send DMX continuously
    for (int repeat = 0; repeat < 5; repeat++) {
      dmx_write(dmxPort, dmxData, 513);
      dmx_send(dmxPort, 513);
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
      delayMicroseconds(500);
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST DECODER - 11 DECODER × 24 CHANNEL");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  digitalWrite(LED_STATUS, HIGH);
  
  // Setup DMX
  Serial.println("📡 DMX init...");
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t cfg = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &cfg, 0)) {
    Serial.println("❌ DMX failed!");
    while(1) { 
      digitalWrite(LED_STATUS, (millis()/200)%2); 
      delay(100); 
    }
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✅ DMX on DMX_NUM_1!");
  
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
  Serial.println("✅ DMX task Core 0\n");
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("========================================");
  Serial.println("Command:");
  Serial.println("  Ketik 1-11  → Test decoder 1-11 (all 24 ch)");
  Serial.println("  Ketik 21    → Test decoder 2 channel 1");
  Serial.println("  Ketik 115   → Test decoder 11 channel 5");
  Serial.println("  Ketik 0     → OFF semua");
  Serial.println("  Ketik a     → ON SEMUA decoder");
  Serial.println("========================================\n");
}

void loop() {
  if (Serial.available()) {
    String input = Serial.readStringUntil('\n');
    input.trim();
    
    if (input == "0") {
      // OFF SEMUA
      Serial.println("\n⏹️  OFF SEMUA DECODER");
      Serial.println("========================================");
      for (int i = 1; i <= 512; i++) {
        dmxData[i] = 0;
      }
      Serial.println("✅ Semua decoder OFF\n");
      
    } else if (input == "a" || input == "A") {
      // ON SEMUA
      Serial.println("\n🔥 ON SEMUA DECODER (264 channel)");
      Serial.println("========================================");
      for (int i = 1; i <= 264; i++) {
        dmxData[i] = 255;
      }
      Serial.println("✅ Semua decoder ON\n");
      
    } else {
      int inputNum = input.toInt();
      
      // Check if input is 1-11 (decoder only) or 2-3 digits (decoder + channel)
      if (inputNum >= 1 && inputNum <= 11) {
        // ===== TEST FULL DECODER (1-11) =====
        Serial.printf("\n🎯 TEST DECODER %d (ALL 24 CHANNELS)\n", inputNum);
        Serial.println("========================================");
        
        // Clear all first
        for (int i = 1; i <= 512; i++) {
          dmxData[i] = 0;
        }
        
        // Calculate DMX address range
        int startCh = ((inputNum - 1) * 24) + 1;
        int endCh = startCh + 24;
        int dmxAddress = ((inputNum - 1) * 24) + 1;
        
        Serial.printf("Decoder %d:\n", inputNum);
        Serial.printf("  DMX Address: %d\n", dmxAddress);
        Serial.printf("  Channel Range: DMX %d-%d\n", startCh, endCh - 1);
        Serial.printf("  Turning ON 24 channels ONE BY ONE (SLOW)...\n\n");
        
        // Turn ON ONE BY ONE dengan delay 5 detik
        for (int ch = startCh; ch < endCh; ch++) {
          dmxData[ch] = 255;
          int channelNum = ch - startCh + 1;
          Serial.printf("  ✅ Channel %2d (DMX %3d) → ON\n", channelNum, ch);
          delay(5000); // 5 detik per channel
        }
        
        Serial.println("\n✅ Decoder ON (semua 24 channel)");
        Serial.println("========================================\n");
        
      } else if (inputNum >= 11 && inputNum <= 1124) {
        // ===== TEST SINGLE CHANNEL (format: DecoderChannel, misal 21 = D2 Ch1) =====
        int decoderNum = inputNum / 10;  // 21 / 10 = 2 (decoder)
        int channelNum = inputNum % 10;  // 21 % 10 = 1 (channel)
        
        // Handle 3 digit: 115 = decoder 11 channel 5
        if (inputNum >= 100) {
          decoderNum = inputNum / 10;    // 115 / 10 = 11
          channelNum = inputNum % 10;    // 115 % 10 = 5
        }
        
        // Validate
        if (decoderNum >= 1 && decoderNum <= 11 && channelNum >= 1 && channelNum <= 24) {
          Serial.printf("\n🔧 TEST DECODER %d CHANNEL %d\n", decoderNum, channelNum);
          Serial.println("========================================");
          
          // Clear all first
          for (int i = 1; i <= 512; i++) {
            dmxData[i] = 0;
          }
          
          // Calculate DMX channel
          int dmxChannel = ((decoderNum - 1) * 24) + channelNum;
          int dmxAddress = (decoderNum - 1) * 24 + 1;
          
          Serial.printf("Decoder %d:\n", decoderNum);
          Serial.printf("  DMX Base Address: %d\n", dmxAddress);
          Serial.printf("  Channel %d → DMX %d\n", channelNum, dmxChannel);
          
          // Turn ON single channel
          dmxData[dmxChannel] = 255;
          
          Serial.printf("\n✅ Decoder %d Channel %d (DMX %d) → ON\n", decoderNum, channelNum, dmxChannel);
          Serial.println("========================================\n");
          
        } else {
          Serial.println("\n❌ Invalid! Format: DecoderChannel");
          Serial.println("    Contoh: 21 = Decoder 2 Channel 1");
          Serial.println("           115 = Decoder 11 Channel 5\n");
        }
        
      } else {
        Serial.println("\n❌ Invalid! Ketik 1-11 untuk test decoder");
        Serial.println("    atau 21-1124 untuk test channel spesifik\n");
      }
    }
  }
  
  delay(10);
}
