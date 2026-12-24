/*
 * STANDALONE FOUNTAIN - DMX ONLY (NO AUDIO)
 * 
 * Since DFPlayer is not working, use DMX only
 * Manual start by Serial command or button later
 */

#include <esp_dmx.h>

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 25
#define DMX_RX_PIN 26

// ===== DMX =====
dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
bool dmxEnabled = false;

// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 0;
unsigned long showStartTime = 0;

// Show 1: Wave
int currentChannel = 1;
int waveDirection = 1;
unsigned long lastStep = 0;
bool waveAllOff = false;

// Show 2: Music Sync
int currentStepIndex = 0;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("STANDALONE FOUNTAIN - DMX ONLY");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  
  setupDMX();
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands: 1=Show1, 2=Show2, s=Stop");
  Serial.println("NOTE: No audio (DFPlayer not working)");
  Serial.println("========================================\n");
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    if (cmd == '1' && !isPlaying) {
      startShow1();
    } else if (cmd == '2' && !isPlaying) {
      startShow2();
    } else if (cmd == 's' && isPlaying) {
      stopShow();
    }
  }
  
  if (isPlaying) {
    if (currentShow == 1) {
      updateShow1();
    } else if (currentShow == 2) {
      updateShow2();
    }
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  updateDMX();
  delay(10);
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Failed!");
    dmxEnabled = false;
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  dmxEnabled = true;
  
  Serial.println("OK DMX Ready\n");
}

void updateDMX() {
  if (!dmxEnabled) return;
  
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}

void updateShow1() {
  unsigned long now = millis();
  
  if (now - lastStep >= 100) {
    lastStep = now;
    
    if (waveAllOff) {
      memset(dmxData + 1, 0, 30);
      
      if (waveDirection == 1) {
        waveDirection = -1;
        currentChannel = 30;
        Serial.println(">>> REVERSE");
      } else {
        waveDirection = 1;
        currentChannel = 1;
        Serial.println(">>> FORWARD");
      }
      
      waveAllOff = false;
    } else {
      memset(dmxData + 1, 0, 30);
      dmxData[currentChannel] = 255;
      
      Serial.printf("[%lu ms] Pump %d = 255\n", 
                    now - showStartTime, currentChannel);
      
      currentChannel += waveDirection;
      
      if (currentChannel > 30 || currentChannel < 1) {
        waveAllOff = true;
      }
    }
  }
  
  if (now - showStartTime >= 215000) {
    stopShow();
    Serial.println("\nShow completed!\n");
  }
}

void startShow1() {
  Serial.println("\nSTARTING SHOW 1 - WAVE (NO AUDIO)!\n");
  
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  currentChannel = 1;
  waveDirection = 1;
  lastStep = 0;
  waveAllOff = false;
  
  digitalWrite(LED_STATUS, HIGH);
}

void startShow2() {
  Serial.println("\nSTARTING SHOW 2 - SUPER RAME (NO AUDIO)!\n");
  
  isPlaying = true;
  currentShow = 2;
  showStartTime = millis();
  currentStepIndex = 0;
  
  digitalWrite(LED_STATUS, HIGH);
}

struct ShowStep {
  unsigned long timestamp;
  byte channels[30];
};

const ShowStep show2Steps[] PROGMEM = {
  {0, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {500, {0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {1000, {0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {1500, {0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {2000, {0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {2500, {0,255,0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {3000, {0,255,0,255,0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {3500, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {4000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  
  {5000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,255,0,255,0,255,0,255,0,255,0,255,0,0,0}},
  {6000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,0}},
  {7000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,255,255,0,0,255,255,0,0,255,255,0,0,0,0}},
  {8000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,255,0,255,255,0,255,255,0,255,0,255,255,0,0}},
  {9000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,255,0,255,255,0,255,255,0,255,255,0,0}},
  {10000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0}},
  
  {15000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,255,0,255,0,255,0,0,255,0,255,0,255,0,0}},
  {20000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,255,0,255,255,0,255,255,0,255,255,0,0}},
  {30000, {0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {34000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {40000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0}},
  
  {60000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0}},
  {60500, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {61000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0}},
  {61500, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  
  {90000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  {120000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0}},
  {150000, {255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,0,0}},
  {180000, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
};

const int show2StepCount = sizeof(show2Steps) / sizeof(ShowStep);

void updateShow2() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentStepIndex < show2StepCount) {
    ShowStep step;
    memcpy_P(&step, &show2Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      for (int i = 0; i < 30; i++) {
        dmxData[i + 1] = step.channels[i];
      }
      
      if (currentStepIndex % 5 == 0) {
        Serial.printf("[%lu ms] Step %d/%d\n", elapsed, currentStepIndex + 1, show2StepCount);
      }
      currentStepIndex++;
    } else {
      break;
    }
  }
  
  if (elapsed >= 180000) {
    stopShow();
    Serial.println("\nShow 2 completed!\n");
  }
}

void stopShow() {
  Serial.println("\nSTOP\n");
  
  isPlaying = false;
  currentShow = 0;
  memset(dmxData, 0, sizeof(dmxData));
  digitalWrite(LED_STATUS, LOW);
}
