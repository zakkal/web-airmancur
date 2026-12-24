/*
 * ========================================
 * RGB COLOR SHOW - AUTO START (PLUG & PLAY!)
 * ========================================
 * Hardware: 
 *   - 1 Decoder: 30 channels
 *   - 10 RGB Lights (each = 3 channels: R, G, B)
 * 
 * Show: RGB Color Changing (60s)
 * Pattern: RED → BLUE → GREEN → YELLOW → PURPLE → CYAN → WHITE → ORANGE
 * 
 * MODE: **AUTO START!**
 * - NO WiFi (removed)
 * - NO Web Server (removed)
 * - NO Button (removed)
 * - AUTO START saat power ON
 * - AUTO LOOP terus menerus
 * 
 * Perfect untuk:
 * - Instalasi permanen
 * - Demo/Exhibition
 * - Plug & Play operation
 * - Non-technical user
 * 
 * Usage: Upload, colok power, DONE! ⚡
 */

#include <esp_dmx.h>

// ===== SHOW DATA STRUCTURE =====
struct ShowStep {
  unsigned long timestamp;
  byte channels[30];  // 30 channels: 10 RGB lights
};

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

// ===== DMX CONFIGURATION =====
#define TOTAL_CHANNELS 30  // 1 decoder × 30 channels
dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== SHOW STATE =====
bool isPlaying = true;  // ✅ AUTO START! (tidak perlu manual)
unsigned long showStartTime = 0;
int currentStepIndex = 0;
const unsigned long showDuration = 60000;  // 60 seconds in milliseconds

// Include generated choreography data
#include "rgb_color_show_data.h"

// ===== DMX TASK (CORE 0) =====
void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    }
    vTaskDelay(1);  // Prevent watchdog timeout
  }
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("\n========================================");
  Serial.println("🎨 RGB COLOR SHOW - AUTO START MODE");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  
  // Initialize DMX
  Serial.println("Initializing DMX...");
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
  dmxEnabled = true;
  
  // Create DMX task on Core 0
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0  // Core 0 for DMX
  );
  
  Serial.println("✅ DMX initialized!");
  
  // NO WiFi setup (removed!)
  // NO Web Server (removed!)
  // NO Button (removed!)
  
  Serial.println("========================================");
  Serial.println("⚡ AUTO START MODE!");
  Serial.println("Show will start in 2 seconds...");
  Serial.println("Pattern: RED → BLUE → GREEN → YELLOW → PURPLE → CYAN → WHITE → ORANGE");
  Serial.println("Duration: 60s | Auto Loop: YES");
  Serial.println("========================================");
  
  // Blink LED to indicate ready
  for(int i = 0; i < 3; i++) {
    digitalWrite(LED_STATUS, HIGH);
    delay(200);
    digitalWrite(LED_STATUS, LOW);
    delay(200);
  }
  
  // ⚡ AUTO START AFTER 2 SECONDS DELAY
  delay(2000);
  startShow();
}

// ===== LOOP =====
void loop() {
  // NO server.handleClient() (no web server!)
  // NO button check (no button!)
  
  // Update show (always playing!)
  if (isPlaying) {
    updateShow();
  }
  
  // LED status indicator
  static unsigned long lastBlink = 0;
  if (millis() - lastBlink > 500) {
    digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
    lastBlink = millis();
  }
  
  delay(10);
}

// ===== SHOW CONTROL =====
void startShow() {
  Serial.println("🎬 Starting RGB color show...");
  isPlaying = true;
  showStartTime = millis();
  currentStepIndex = 0;
  digitalWrite(LED_STATUS, HIGH);
  Serial.println("✅ Show started! Colors will change every 3 seconds.");
}

void updateShow() {
  unsigned long currentTime = millis() - showStartTime;
  
  // Check if show duration exceeded - AUTO LOOP!
  if (currentTime >= showDuration) {
    Serial.println("🔄 Show completed! Restarting loop...");
    showStartTime = millis();  // Restart
    currentStepIndex = 0;
    currentTime = 0;
  }
  
  // Find the correct keyframe
  while (currentStepIndex < show1StepCount - 1) {
    ShowStep nextStep;
    memcpy_P(&nextStep, &show1Steps[currentStepIndex + 1], sizeof(ShowStep));
    
    if (currentTime >= nextStep.timestamp) {
      currentStepIndex++;
      
      // Log progress every 5 steps
      if (currentStepIndex % 5 == 0) {
        Serial.printf("📍 Step %d/%d (%.1fs)\n", 
                      currentStepIndex + 1, show1StepCount, currentTime / 1000.0);
      }
    } else {
      break;
    }
  }
  
  // Load current keyframe
  ShowStep currentStep;
  memcpy_P(&currentStep, &show1Steps[currentStepIndex], sizeof(ShowStep));
  
  // Update DMX channels
  for (int i = 0; i < TOTAL_CHANNELS; i++) {
    dmxData[i + 1] = currentStep.channels[i];
  }
  
  // Send DMX data
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
}
