/*
 * ESP32 DMX Controller - MQTT Version
 * 
 * 1 ESP32 = 7 Decoders (210 DMX Channels Total)
 * Each Decoder = 30 Channels
 * Communication: MQTT (for VPS deployment)
 * 
 * MQTT Topics:
 *   Subscribe: esp32/cmd/d{1-7}/#
 *   - esp32/cmd/d1/color    - Set color (Decoder 1, Channel 1-30)
 *   - esp32/cmd/d2/color    - Set color (Decoder 2, Channel 31-60)
 *   - ... dst sampai d7
 *   
 *   Commands per decoder:
 *   - color    - Set RGB color
 *   - effect   - Start effect
 *   - pump     - Control pump/motor
 *   - show     - Play choreography
 *   - stop     - Stop show/effect
 *   - alloff   - Turn all off
 *   
 *   Publish: esp32/status (all decoders)
 *   Publish: esp32/log
 */

#include <WiFi.h>
#include <PubSubClient.h>
#include <ArduinoJson.h>
#include <esp_dmx.h>  // Use proven DMX library

// ===== WiFi Configuration =====
const char* WIFI_SSID = "Camp Zuzu";        // ⚠️ GANTI DENGAN SSID WIFI ANDA
const char* WIFI_PASSWORD = "imtek12345"; // ⚠️ GANTI DENGAN PASSWORD WIFI ANDA

// ===== MQTT Configuration =====
// UNTUK TESTING LOKAL: Gunakan IP PC Anda (bukan localhost!)
// Cara cek IP PC: cmd → ipconfig → lihat "IPv4 Address"
// Contoh: 192.168.1.100
//
// UNTUK VPS DEPLOYMENT: Ganti dengan IP/Domain VPS
// Contoh: fountain.yourdomain.com atau 123.45.67.89

const char* MQTT_SERVER = "192.168.1.17";      // IP Laptop yang running MQTT broker
  // IP Laptop Anda yang running MQTT broker
const int MQTT_PORT = 1883;
const char* MQTT_USER = "";                    // Kosongkan (allow_anonymous true)
const char* MQTT_PASS = "";                    // Kosongkan (allow_anonymous true)

// ===== Device Configuration =====
const char* MQTT_CLIENT_ID = "esp32_fountain"; // Single ESP32 for all decoders

// MQTT Topics
const char* TOPIC_STATUS = "esp32/status";     // Publish status all decoders
const char* TOPIC_LOG = "esp32/log";           // Publish log

// ===== LED Indicator =====
#define LED_BUILTIN 2  // ESP32 built-in LED
bool ledState = false;

// ===== DMX Configuration =====
// Using esp_dmx library (same as HTTP version - PROVEN WORKING!)
const int DMX_TX_PIN = 16;  // Changed to GPIO 16 (match HTTP version)
const int DMX_RX_PIN = 17;  // Changed to GPIO 17 (match HTTP version)
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];

#define NUM_DECODERS 7               // 7 decoders
#define CHANNELS_PER_DECODER 30      // 30 channels per decoder
#define TOTAL_DMX_CHANNELS 210       // 7 × 30 = 210 channels

// ===== RGB Channel Order =====
// Beberapa decoder DMX menggunakan order berbeda
// RGB = Standard (Red, Green, Blue) → DMX Ch1=R, Ch2=G, Ch3=B
// BGR = Reversed (Blue, Green, Red) → DMX Ch1=B, Ch2=G, Ch3=R
// GRB = Alternative (Green, Red, Blue) → DMX Ch1=G, Ch2=R, Ch3=B
#define RGB_ORDER_RGB  0  // Standard: R=Ch1, G=Ch2, B=Ch3
#define RGB_ORDER_BGR  1  // Reversed: B=Ch1, G=Ch2, R=Ch3
#define RGB_ORDER_GRB  2  // Alternative: G=Ch1, R=Ch2, B=Ch3

// ⚠️ GANTI INI SESUAI DECODER ANDA (test dulu untuk tahu order nya)
#define RGB_ORDER RGB_ORDER_BGR  // Changed to BGR - testing reversed order

// ===== TESTING MODE (No DMX Hardware) =====
#define TESTING_MODE false  // Set TRUE untuk test tanpa hardware DMX

// ===== Channel State (210 channels = 7 decoders × 30 channels) =====
// Channel 1-30   = Decoder 1
// Channel 31-60  = Decoder 2
// Channel 61-90  = Decoder 3
// Channel 91-120 = Decoder 4
// Channel 121-150 = Decoder 5
// Channel 151-180 = Decoder 6
// Channel 181-210 = Decoder 7

struct ChannelState {
  uint8_t r, g, b;
  uint8_t brightness;  // 0-100
  bool active;
  bool isLamp;         // true = RGB lamp (3 DMX), false = pump/motor (1 DMX)
  uint8_t speed;       // Pump speed 0-255 (if isLamp = false)
};

ChannelState channels[TOTAL_DMX_CHANNELS + 1]; // Index 0 unused, 1-210 for channels

// ===== MQTT Client =====
WiFiClient wifiClient;
PubSubClient mqtt(wifiClient);

// ===== Effect System =====
int currentEffect = 0;        // 0 = none, 1-9 = effects
int effectSpeed = 50;         // 1-100
int masterBrightness = 100;   // 0-100
unsigned long effectTimer = 0;
int effectTargetChannel = 0;  // Target channel for effect (absolute channel 1-210)
int effectTargetDecoder = 0;  // Target decoder for effect (decoder ID 1-7)

// ===== Show Player =====
struct ShowStep {
  unsigned long timestamp;    // Timestamp in ms
  int type;                   // 1=LED, 2=PUMP
  int channel;                // Channel ID
  uint8_t r, g, b;           // RGB for LED
  int pumpId;                // Pump ID
  int speed;                 // Pump speed
};

ShowStep showSteps[100];      // Max 100 steps
int showStepCount = 0;
bool isPlayingShow = false;
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// ===== Forward Declarations =====
void setupWiFi();
void setupMQTT();
void mqttCallback(char* topic, byte* payload, unsigned int length);
void mqttReconnect();
void handleColorCommand(JsonDocument& doc, int decoderId);
void handleEffectCommand(JsonDocument& doc, int decoderId);
void handlePumpCommand(JsonDocument& doc, int decoderId);
void handleShowCommand(JsonDocument& doc, int decoderId);
void handleStopCommand(JsonDocument& doc, int decoderId);
void handleAllOffCommand(JsonDocument& doc, int decoderId);
void handleBrightnessCommand(JsonDocument& doc, int decoderId);
void handleSpeedCommand(JsonDocument& doc, int decoderId);
void handleMasterBrightnessCommand(JsonDocument& doc, int decoderId);
void updateDMX();
void setupDMX();  // NEW: Setup DMX with esp_dmx library
void updateEffect();
void updateShow();
void publishStatus();
void publishLog(const char* message);

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n\n=================================");
  Serial.println("ESP32 DMX Controller - MQTT Mode");
  Serial.println("=================================");
  Serial.printf("7 Decoders × 30 Channels = 210 Total\n");
  
  // Print RGB order configuration
  #if RGB_ORDER == RGB_ORDER_RGB
    Serial.println("RGB Order: RGB (Ch1=R, Ch2=G, Ch3=B)");
  #elif RGB_ORDER == RGB_ORDER_BGR
    Serial.println("RGB Order: BGR (Ch1=B, Ch2=G, Ch3=R)");
  #elif RGB_ORDER == RGB_ORDER_GRB
    Serial.println("RGB Order: GRB (Ch1=G, Ch2=R, Ch3=B)");
  #endif
  
  // Initialize built-in LED for visual feedback
  pinMode(LED_BUILTIN, OUTPUT);
  digitalWrite(LED_BUILTIN, LOW);
  
  // Initialize all 210 channels to OFF
  for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
    channels[i].r = 0;
    channels[i].g = 0;
    channels[i].b = 0;
    channels[i].brightness = 100;
    channels[i].active = false;
    channels[i].isLamp = true;  // Default: RGB lamp mode
    channels[i].speed = 0;
  }
  Serial.println("✓ All 210 channels initialized to OFF");
  
  // Initialize DMX (using esp_dmx library - same as HTTP version!)
  setupDMX();
  Serial.println("✓ DMX initialized with esp_dmx library");
  
  // Connect WiFi
  setupWiFi();
  
  // Setup MQTT
  setupMQTT();
  
  Serial.println("=================================");
  Serial.println("✓ ESP32 READY");
  Serial.println("=================================\n");
  
  publishLog("ESP32 Started - 7 Decoders Ready");
}

// ===== MAIN LOOP =====
void loop() {
  // Reconnect MQTT if disconnected
  if (!mqtt.connected()) {
    mqttReconnect();
  }
  mqtt.loop();
  
  // Update effect if active
  if (currentEffect > 0) {
    updateEffect();
  }
  
  // Update show if playing
  if (isPlayingShow) {
    updateShow();
  }
  
  // Send DMX continuously using esp_dmx library
  updateDMX();
  
  // Publish status every 30 seconds
  static unsigned long lastStatus = 0;
  if (millis() - lastStatus > 30000) {
    publishStatus();
    lastStatus = millis();
  }
}

// ===== WiFi Setup =====
void setupWiFi() {
  Serial.print("Connecting to WiFi");
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 30) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n✓ WiFi connected");
    Serial.printf("IP: %s\n", WiFi.localIP().toString().c_str());
  } else {
    Serial.println("\n✗ WiFi connection failed!");
  }
}

// ===== MQTT Setup =====
void setupMQTT() {
  mqtt.setServer(MQTT_SERVER, MQTT_PORT);
  mqtt.setCallback(mqttCallback);
  mqtt.setBufferSize(4096); // Increase buffer for large payloads
  mqttReconnect();
}

// ===== MQTT Reconnect =====
void mqttReconnect() {
  int attempts = 0;
  while (!mqtt.connected() && attempts < 5) {
    Serial.printf("Connecting to MQTT broker (%s:%d)...\n", MQTT_SERVER, MQTT_PORT);
    
    if (mqtt.connect(MQTT_CLIENT_ID, MQTT_USER, MQTT_PASS)) {
      Serial.println("✓ MQTT connected");
      
      // Subscribe to ALL decoder topics (d1 to d7)
      for (int d = 1; d <= NUM_DECODERS; d++) {
        char subTopic[64];
        sprintf(subTopic, "esp32/cmd/d%d/+", d);
        mqtt.subscribe(subTopic);
        Serial.printf("✓ Subscribed to: %s\n", subTopic);
      }
      
      publishStatus();
      publishLog("Connected - All 7 decoders ready");
    } else {
      Serial.printf("✗ MQTT connection failed (rc=%d), retrying...\n", mqtt.state());
      delay(2000);
      attempts++;
    }
  }
}

// ===== MQTT Callback =====
void mqttCallback(char* topic, byte* payload, unsigned int length) {
  Serial.printf("MQTT: Received [%s] (%d bytes)\n", topic, length);
  
  // Parse JSON payload
  StaticJsonDocument<2048> doc;
  DeserializationError error = deserializeJson(doc, payload, length);
  
  if (error) {
    Serial.printf("JSON parse error: %s\n", error.c_str());
    return;
  }
  
  // Extract decoder ID from topic: esp32/cmd/d{X}/...
  int decoderId = 0;
  if (strstr(topic, "/d1/") != NULL) decoderId = 1;
  else if (strstr(topic, "/d2/") != NULL) decoderId = 2;
  else if (strstr(topic, "/d3/") != NULL) decoderId = 3;
  else if (strstr(topic, "/d4/") != NULL) decoderId = 4;
  else if (strstr(topic, "/d5/") != NULL) decoderId = 5;
  else if (strstr(topic, "/d6/") != NULL) decoderId = 6;
  else if (strstr(topic, "/d7/") != NULL) decoderId = 7;
  
  if (decoderId == 0) {
    Serial.println("✗ Invalid decoder ID in topic");
    return;
  }
  
  // Extract command from topic (last part after /)
  char* cmd = strrchr(topic, '/');
  if (cmd != NULL) {
    cmd++; // Skip the '/'
    
    Serial.printf("Decoder %d, Command: %s\n", decoderId, cmd);
    
    // Route to handler (pass decoder ID)
    if (strcmp(cmd, "color") == 0) {
      handleColorCommand(doc, decoderId);
    } else if (strcmp(cmd, "effect") == 0) {
      handleEffectCommand(doc, decoderId);
    } else if (strcmp(cmd, "pump") == 0) {
      handlePumpCommand(doc, decoderId);
    } else if (strcmp(cmd, "show") == 0) {
      handleShowCommand(doc, decoderId);
    } else if (strcmp(cmd, "stop") == 0) {
      handleStopCommand(doc, decoderId);
    } else if (strcmp(cmd, "alloff") == 0) {
      handleAllOffCommand(doc, decoderId);
    } else if (strcmp(cmd, "brightness") == 0) {
      handleBrightnessCommand(doc, decoderId);
    } else if (strcmp(cmd, "speed") == 0) {
      handleSpeedCommand(doc, decoderId);
    } else if (strcmp(cmd, "master-brightness") == 0) {
      handleMasterBrightnessCommand(doc, decoderId);
    }
  }
}

// ===== Handle Color Command =====
void handleColorCommand(JsonDocument& doc, int decoderId) {
  int channel = doc["channel"] | 1;  // Channel within decoder (1-30)
  uint8_t r = doc["r"] | 0;
  uint8_t g = doc["g"] | 0;
  uint8_t b = doc["b"] | 0;
  
  // Calculate absolute channel number (1-210)
  // Decoder 1, Channel 1 → Absolute 1
  // Decoder 2, Channel 1 → Absolute 31
  // Decoder 3, Channel 1 → Absolute 61, dst...
  int absoluteChannel = ((decoderId - 1) * CHANNELS_PER_DECODER) + channel;
  
  if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_DMX_CHANNELS) {
    channels[absoluteChannel].r = r;
    channels[absoluteChannel].g = g;
    channels[absoluteChannel].b = b;
    channels[absoluteChannel].active = true;
    channels[absoluteChannel].isLamp = true;  // RGB lamp mode
    
    Serial.printf("Color: Decoder=%d, Ch=%d (Abs=%d), RGB=(%d,%d,%d)\n", 
                  decoderId, channel, absoluteChannel, r, g, b);
    
    updateDMX();
  } else {
    Serial.printf("✗ Invalid channel: Decoder=%d, Ch=%d\n", decoderId, channel);
  }
}

// ===== Handle Effect Command =====
void handleEffectCommand(JsonDocument& doc, int decoderId) {
  int channel = doc["channel"] | 1;
  int effect = doc["effect"] | 0;
  
  int absoluteChannel = ((decoderId - 1) * CHANNELS_PER_DECODER) + channel;
  
  Serial.printf("Effect: Decoder=%d, Ch=%d (Abs=%d), Effect=%d\n", 
                decoderId, channel, absoluteChannel, effect);
  
  // Stop any active show
  isPlayingShow = false;
  
  // IMPORTANT: Turn off ALL other channels first
  for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
    channels[i].active = false;
    channels[i].r = 0;
    channels[i].g = 0;
    channels[i].b = 0;
  }
  
  // Start effect on specific channel ONLY
  currentEffect = effect;
  effectTargetChannel = absoluteChannel;  // Store absolute channel
  effectTargetDecoder = decoderId;        // Store decoder ID (for Effect 10)
  channels[effectTargetChannel].active = true;  // Activate only this channel
  effectTimer = millis();
  
  Serial.printf("✓ Effect %d started on Decoder %d, channel %d (absolute %d)\n", 
                currentEffect, decoderId, channel, effectTargetChannel);
}

// ===== Handle Pump Command ===== 
void handlePumpCommand(JsonDocument& doc, int decoderId) {
  int channel = doc["channel"] | 1;
  int speed = doc["speed"] | 0;
  
  int absoluteChannel = ((decoderId - 1) * CHANNELS_PER_DECODER) + channel;
  
  if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_DMX_CHANNELS) {
    channels[absoluteChannel].isLamp = false;  // Pump/motor mode (1 DMX channel)
    channels[absoluteChannel].speed = constrain(speed, 0, 255);
    channels[absoluteChannel].active = (speed > 0);
    
    Serial.printf("Pump: Decoder=%d, Ch=%d (Abs=%d), Speed=%d\n", 
                  decoderId, channel, absoluteChannel, speed);
    
    updateDMX();
  }
}

// ===== Handle Show Command =====L
void handleShowCommand(JsonDocument& doc, int decoderId) {
  Serial.printf("Show: Decoder=%d, Loading steps...\n", decoderId);
  
  // Stop any active effect
  currentEffect = 0;
  
  // Load show steps
  JsonArray steps = doc["steps"];
  showStepCount = 0;
  
  for (JsonObject step : steps) {
    if (showStepCount >= 100) break; // Max 100 steps
    
    showSteps[showStepCount].timestamp = step["timestamp"] | 0;
    showSteps[showStepCount].type = (strcmp(step["type"], "led") == 0) ? 1 : 2;
    
    int channel = step["channel"] | 1;
    // Convert to absolute channel
    showSteps[showStepCount].channel = ((decoderId - 1) * CHANNELS_PER_DECODER) + channel;
    
    if (showSteps[showStepCount].type == 1) {
      showSteps[showStepCount].r = step["r"] | 0;
      showSteps[showStepCount].g = step["g"] | 0;
      showSteps[showStepCount].b = step["b"] | 0;
    } else {
      showSteps[showStepCount].pumpId = step["pump_id"] | 1;
      showSteps[showStepCount].speed = step["speed"] | 0;
    }
    
    showStepCount++;
  }
  
  Serial.printf("Show: Loaded %d steps\n", showStepCount);
  
  // Start show
  isPlayingShow = true;
  showStartTime = millis();
  currentStepIndex = 0;
  
  publishLog("Show started");
}

// ===== Handle Stop Command =====
void handleStopCommand(JsonDocument& doc, int decoderId) {
  Serial.printf("Stop: Decoder=%d\n", decoderId);
  
  currentEffect = 0;
  isPlayingShow = false;
  
  // Turn off all channels for this decoder
  int startChannel = ((decoderId - 1) * CHANNELS_PER_DECODER) + 1;
  int endChannel = startChannel + CHANNELS_PER_DECODER - 1;
  
  for (int i = startChannel; i <= endChannel; i++) {
    channels[i].r = 0;
    channels[i].g = 0;
    channels[i].b = 0;
    channels[i].speed = 0;
    channels[i].active = false;
  }
  
  updateDMX();
  
  publishLog("Stopped and channels turned OFF");
}

// ===== Handle All Off Command =====
void handleAllOffCommand(JsonDocument& doc, int decoderId) {
  Serial.printf("All Off: Decoder=%d\n", decoderId);
  
  currentEffect = 0;
  isPlayingShow = false;
  
  // Turn off all channels for this decoder
  int startChannel = ((decoderId - 1) * CHANNELS_PER_DECODER) + 1;
  int endChannel = startChannel + CHANNELS_PER_DECODER - 1;
  
  for (int i = startChannel; i <= endChannel; i++) {
    channels[i].r = 0;
    channels[i].g = 0;
    channels[i].b = 0;
    channels[i].speed = 0;
    channels[i].active = false;
  }
  
  updateDMX();
  publishLog("All off");
}

// ===== Handle Brightness Command =====
void handleBrightnessCommand(JsonDocument& doc, int decoderId) {
  int channel = doc["channel"] | 1;
  int brightness = doc["brightness"] | 100;
  
  int absoluteChannel = ((decoderId - 1) * CHANNELS_PER_DECODER) + channel;
  
  if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_DMX_CHANNELS) {
    channels[absoluteChannel].brightness = constrain(brightness, 0, 100);
    
    Serial.printf("Brightness: Decoder=%d, Ch=%d (Abs=%d), Val=%d\n", 
                  decoderId, channel, absoluteChannel, brightness);
    
    updateDMX();
  }
}

// ===== Handle Speed Command =====
void handleSpeedCommand(JsonDocument& doc, int decoderId) {
  effectSpeed = doc["speed"] | 50;
  Serial.printf("Speed: Decoder=%d, Val=%d\n", decoderId, effectSpeed);
}

// ===== Handle Master Brightness Command =====
void handleMasterBrightnessCommand(JsonDocument& doc, int decoderId) {
  masterBrightness = doc["brightness"] | 100;
  Serial.printf("Master Brightness: Decoder=%d, Val=%d\n", decoderId, masterBrightness);
  updateDMX();
}

// ===== Setup DMX (using esp_dmx library - same as HTTP version!) =====
void setupDMX() {
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("[ERROR] DMX Driver Failed!");
    while (true) delay(1000);
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("[OK] DMX Ready (TX:16, RX:17)");
}

// ===== Update DMX Output (using esp_dmx library - same as HTTP version!) =====
void updateDMX() {
  // Clear entire DMX buffer
  for (int i = 1; i <= 512; i++) {
    dmxData[i] = 0;
  }
  
  float brightnessFactor = masterBrightness / 100.0;
  
  #if TESTING_MODE
    // Testing mode: Print to serial instead of DMX output
    Serial.println("DMX Output:");
    for  (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
      if (channels[i].active) {
        if (channels[i].isLamp) {
          // RGB lamp (3 DMX channels)
          int r = channels[i].r * (channels[i].brightness / 100.0) * brightnessFactor;
          int g = channels[i].g * (channels[i].brightness / 100.0) * brightnessFactor;
          int b = channels[i].b * (channels[i].brightness / 100.0) * brightnessFactor;
          Serial.printf("  Ch %d [LAMP]: RGB(%d, %d, %d) → DMX %d-%d\n", 
                        i, r, g, b, (i-1)*3+1, (i-1)*3+3);
        } else { 
          // Pump/motor (1 DMX channel)
          Serial.printf("  Ch %d [PUMP]: Speed %d/255 → DMX %d\n", 
                        i, channels[i].speed, i);
        }
      }
    }
  #else
    // Real DMX mode: Update DMX data buffer
    // Update ONLY active channels
    for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
      if (channels[i].active && channels[i].isLamp) {
        // RGB lamp: 3 DMX channels per channel
        // Channel 1 → DMX 1,2,3
        // Channel 2 → DMX 4,5,6, dst...
        int dmxBase = (i - 1) * 3;
        
        float bright = (channels[i].brightness / 100.0) * brightnessFactor;
        
        int r = channels[i].r * bright;
        int g = channels[i].g * bright;
        int b = channels[i].b * bright;
        
        // Apply RGB order based on configuration
        #if RGB_ORDER == RGB_ORDER_RGB
          // Standard RGB: Ch1=R, Ch2=G, Ch3=B
          dmxData[dmxBase + 1] = constrain(r, 0, 255);
          dmxData[dmxBase + 2] = constrain(g, 0, 255);
          dmxData[dmxBase + 3] = constrain(b, 0, 255);
        #elif RGB_ORDER == RGB_ORDER_BGR
          // BGR: Ch1=B, Ch2=G, Ch3=R
          dmxData[dmxBase + 1] = constrain(b, 0, 255);
          dmxData[dmxBase + 2] = constrain(g, 0, 255);
          dmxData[dmxBase + 3] = constrain(r, 0, 255);
        #elif RGB_ORDER == RGB_ORDER_GRB
          // GRB: Ch1=G, Ch2=R, Ch3=B
          dmxData[dmxBase + 1] = constrain(g, 0, 255);
          dmxData[dmxBase + 2] = constrain(r, 0, 255);
          dmxData[dmxBase + 3] = constrain(b, 0, 255);
        #endif
      } else if (channels[i].active && !channels[i].isLamp) {
        // Pump/motor: 1 DMX channel
        dmxData[i] = channels[i].speed;
      }
    }
    
    // Send DMX packet using esp_dmx library
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    
    // Debug: Print active DMX channels (only when channel changes)
    static uint8_t lastDmxData[513] = {0};
    bool changed = false;
    for (int i = 1; i <= 30; i++) {  // Check first 30 DMX channels (first decoder)
      if (dmxData[i] != lastDmxData[i]) {
        changed = true;
        break;
      }
    }
    if (changed) {
      Serial.print("DMX Output [1-30]: ");
      for (int i = 1; i <= 30; i++) {
        if (dmxData[i] > 0) {
          Serial.printf("Ch%d=%d ", i, dmxData[i]);
        }
      }
      Serial.println();
      memcpy(lastDmxData, dmxData, 513);
    }
  #endif
}

// ===== Update Effect =====
void updateEffect() {
  unsigned long elapsed = millis() - effectTimer;
  int speedDelay = map(effectSpeed, 1, 100, 100, 10);
  
  if (elapsed < speedDelay) {
    return; // Not time to update yet
  }
  
  // Effect 1: Rainbow
  if (currentEffect == 1) {
    static int hue = 0;
    
    // Apply only to target channel (or all if target is 0)
    if (effectTargetChannel > 0) {
      // Single channel effect
      int h = hue % 360;
      
      // Simple HSV to RGB conversion
      uint8_t r, g, b;
      if (h < 60) {
        r = 255; g = h * 4.25; b = 0;
      } else if (h < 120) {
        r = (120 - h) * 4.25; g = 255; b = 0;
      } else if (h < 180) {
        r = 0; g = 255; b = (h - 120) * 4.25;
      } else if (h < 240) {
        r = 0; g = (240 - h) * 4.25; b = 255;
      } else if (h < 300) {
        r = (h - 240) * 4.25; g = 0; b = 255;
      } else {
        r = 255; g = 0; b = (360 - h) * 4.25;
      }
      
      channels[effectTargetChannel].r = r;
      channels[effectTargetChannel].g = g;
      channels[effectTargetChannel].b = b;
      channels[effectTargetChannel].active = true;
    }
    
    hue = (hue + 10) % 360;
  }
  
  // Effect 9: Police (Red/Blue alternating)
  else if (currentEffect == 9) {
    static bool toggle = false;
    
    if (effectTargetChannel > 0) {
      if (toggle) {
        // Red
        channels[effectTargetChannel].r = 255;
        channels[effectTargetChannel].g = 0;
        channels[effectTargetChannel].b = 0;
      } else {
        // Blue
        channels[effectTargetChannel].r = 0;
        channels[effectTargetChannel].g = 0;
        channels[effectTargetChannel].b = 255;
      }
      channels[effectTargetChannel].active = true;
    }
    
    toggle = !toggle;
  }
  
  // Effect 2: Strobe
  else if (currentEffect == 2) {
    static bool strobeOn = false;
    
    if (effectTargetChannel > 0) {
      if (strobeOn) {
        channels[effectTargetChannel].r = 255;
        channels[effectTargetChannel].g = 255;
        channels[effectTargetChannel].b = 255;
      } else {
        channels[effectTargetChannel].r = 0;
        channels[effectTargetChannel].g = 0;
        channels[effectTargetChannel].b = 0;
      }
      channels[effectTargetChannel].active = true;
    }
    
    strobeOn = !strobeOn;
  }
  
  // Effect 10: Pump Chase (Sequential SINGLE DMX channels for pumps, ALL OFF, repeat)
  else if (currentEffect == 10) {
    static int currentDmxCh = 1;   // DMX channel 1-30 (for pumps, 1 DMX = 1 pump)
    static bool building = true;
    
    // Calculate DMX channel range based on decoder
    // Decoder 1 = DMX 1-30, Decoder 2 = DMX 31-60, etc.
    int startDmx = (effectTargetDecoder - 1) * CHANNELS_PER_DECODER + 1;
    int endDmx = effectTargetDecoder * CHANNELS_PER_DECODER;
    
    if (building) {
      // Turn ON pumps sequentially (1 DMX channel per pump)
      int targetDmx = startDmx + currentDmxCh - 1;
      
      // For pumps: Set speed to 255 (full power), NOT RGB
      for (int dmx = startDmx; dmx <= targetDmx && dmx <= endDmx; dmx++) {
        // For PUMP mode: set isLamp=false and speed=255
        channels[dmx].isLamp = false;  // PUMP mode (not RGB lamp)
        channels[dmx].speed = 255;     // Full speed
        channels[dmx].active = true;
      }
      
      Serial.printf("Pump Chase D%d: DMX Ch%d ON (speed=255) | Total ON: DMX %d-%d\n", 
                    effectTargetDecoder, targetDmx, startDmx, targetDmx);
      
      currentDmxCh++;
      
      // When we reach DMX channel 30
      if (currentDmxCh > CHANNELS_PER_DECODER) {
        building = false;
      }
    } else {
      // Turn OFF all DMX channels in this decoder
      for (int dmx = startDmx; dmx <= endDmx; dmx++) {
        channels[dmx].speed = 0;
        channels[dmx].active = false;
      }
      
      Serial.printf("Pump Chase D%d: ALL OFF (DMX %d-%d)\n", 
                    effectTargetDecoder, startDmx, endDmx);
      
      // Reset to start new cycle
      currentDmxCh = 1;
      building = true;
    }
  }
  
  // Update DMX output
  updateDMX();
  effectTimer = millis();
  
  Serial.printf("Effect %d → Channel %d | RGB=(%d,%d,%d) | DMX=%d-%d | LED should blink!\n", 
                currentEffect, 
                effectTargetChannel,
                channels[effectTargetChannel].r,
                channels[effectTargetChannel].g,
                channels[effectTargetChannel].b,
                (effectTargetChannel-1)*3+1,
                (effectTargetChannel-1)*3+3);
}

// ===== Update Show =====
void updateShow() {
  unsigned long elapsed = millis() - showStartTime;
  
  // Check if current step should be executed
  while (currentStepIndex < showStepCount) {
    if (showSteps[currentStepIndex].timestamp <= elapsed) {
      ShowStep& step = showSteps[currentStepIndex];
      
      if (step.type == 1) { // LED
        int ch = step.channel;
        if (ch >= 1 && ch <= TOTAL_DMX_CHANNELS) {
          channels[ch].r = step.r;
          channels[ch].g = step.g;
          channels[ch].b = step.b;
          channels[ch].active = true;
          channels[ch].isLamp = true;
        }
      } else if (step.type == 2) { // Pump
        int ch = step.channel;
        if (ch >= 1 && ch <= TOTAL_DMX_CHANNELS) {
          channels[ch].speed = step.speed;
          channels[ch].active = (step.speed > 0);
          channels[ch].isLamp = false;
        }
      }
      
      currentStepIndex++;
    } else {
      break;
    }
  }
  
  updateDMX();
  
  // Check if show is complete
  if (currentStepIndex >= showStepCount) {
    isPlayingShow = false;
    publishLog("Show completed");
  }
}

// ===== Publish Status =====
void publishStatus() {
  StaticJsonDocument<512> doc;
  doc["online"] = true;
  doc["ip"] = WiFi.localIP().toString();
  doc["rssi"] = WiFi.RSSI();
  doc["effect"] = currentEffect;
  doc["playing_show"] = isPlayingShow;
  doc["uptime"] = millis() / 1000;
  doc["total_channels"] = TOTAL_DMX_CHANNELS;
  doc["num_decoders"] = NUM_DECODERS;
  
  // Count active channels per decoder
  JsonArray decoders = doc.createNestedArray("decoders");
  for (int d = 1; d <= NUM_DECODERS; d++) {
    JsonObject decoder = decoders.createNestedObject();
    decoder["id"] = d;
    
    int active = 0;
    int startCh = ((d - 1) * CHANNELS_PER_DECODER) + 1;
    int endCh = startCh + CHANNELS_PER_DECODER - 1;
    
    for (int ch = startCh; ch <= endCh; ch++) {
      if (channels[ch].active) active++;
    }
    decoder["active_channels"] = active;
  }
  
  char buffer[512];
  serializeJson(doc, buffer);
  mqtt.publish(TOPIC_STATUS, buffer, true);
}

// ===== Publish Log =====
void publishLog(const char* message) {
  StaticJsonDocument<128> doc;
  doc["message"] = message;
  doc["timestamp"] = millis();
  
  char buffer[128];
  serializeJson(doc, buffer);
  mqtt.publish(TOPIC_LOG, buffer);
}
