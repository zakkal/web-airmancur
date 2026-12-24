/*
 * ESP32 Simple LED Test - MQTT Version
 * Test MQTT dengan LED RGB biasa (bukan DMX)
 * 
 * Wiring:
 * GPIO 25 → LED Red (+ resistor 220Ω)
 * GPIO 26 → LED Green (+ resistor 220Ω)
 * GPIO 27 → LED Blue (+ resistor 220Ω)
 * GND → LED Cathode (-)
 */

#include <WiFi.h>
#include <PubSubClient.h>
#include <ArduinoJson.h>

// ===== WiFi Configuration =====
const char* WIFI_SSID = "Camp Zuzu";
const char* WIFI_PASSWORD = "imtek12345";

// ===== MQTT Configuration =====
const char* MQTT_SERVER = "192.168.1.12";     // IP PC Anda
const int MQTT_PORT = 1883;
const char* MQTT_USER = "";
const char* MQTT_PASS = "";

// ===== Device Configuration =====
const int DECODER_ID = 1;

// ===== LED Pins =====
const int LED_RED_PIN = 25;
const int LED_GREEN_PIN = 26;
const int LED_BLUE_PIN = 27;

// ===== PWM Configuration =====
const int PWM_FREQ = 5000;
const int PWM_RESOLUTION = 8;
const int PWM_CHANNEL_R = 0;
const int PWM_CHANNEL_G = 1;
const int PWM_CHANNEL_B = 2;

// ===== MQTT Client =====
WiFiClient wifiClient;
PubSubClient mqtt(wifiClient);

// ===== Current RGB Values =====
int currentR = 0;
int currentG = 0;
int currentB = 0;

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n\n=================================");
  Serial.println("ESP32 Simple LED - MQTT Test");
  Serial.println("=================================");
  
  // Setup LED PWM
  ledcSetup(PWM_CHANNEL_R, PWM_FREQ, PWM_RESOLUTION);
  ledcSetup(PWM_CHANNEL_G, PWM_FREQ, PWM_RESOLUTION);
  ledcSetup(PWM_CHANNEL_B, PWM_FREQ, PWM_RESOLUTION);
  
  ledcAttachPin(LED_RED_PIN, PWM_CHANNEL_R);
  ledcAttachPin(LED_GREEN_PIN, PWM_CHANNEL_G);
  ledcAttachPin(LED_BLUE_PIN, PWM_CHANNEL_B);
  
  Serial.println("✓ LED PWM initialized");
  
  // Connect WiFi
  setupWiFi();
  
  // Setup MQTT
  setupMQTT();
  
  Serial.println("=================================");
  Serial.println("✓ ESP32 READY");
  Serial.println("=================================\n");
}

void loop() {
  if (!mqtt.connected()) {
    mqttReconnect();
  }
  mqtt.loop();
}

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
  }
}

void setupMQTT() {
  mqtt.setServer(MQTT_SERVER, MQTT_PORT);
  mqtt.setCallback(mqttCallback);
  mqttReconnect();
}

void mqttReconnect() {
  while (!mqtt.connected()) {
    Serial.printf("Connecting to MQTT broker (%s:%d)...\n", MQTT_SERVER, MQTT_PORT);
    
    char clientId[32];
    sprintf(clientId, "esp32_led_d%d", DECODER_ID);
    
    if (mqtt.connect(clientId, MQTT_USER, MQTT_PASS)) {
      Serial.println("✓ MQTT connected");
      
      char subTopic[64];
      sprintf(subTopic, "esp32/cmd/d%d/+", DECODER_ID);
      mqtt.subscribe(subTopic);
      Serial.printf("✓ Subscribed to: %s\n", subTopic);
    } else {
      Serial.printf("✗ MQTT failed (rc=%d), retry in 2s...\n", mqtt.state());
      delay(2000);
    }
  }
}

void mqttCallback(char* topic, byte* payload, unsigned int length) {
  Serial.printf("MQTT: Received [%s]\n", topic);
  
  StaticJsonDocument<512> doc;
  DeserializationError error = deserializeJson(doc, payload, length);
  
  if (error) {
    Serial.printf("JSON error: %s\n", error.c_str());
    return;
  }
  
  char* cmd = strrchr(topic, '/');
  if (cmd != NULL) {
    cmd++;
    
    if (strcmp(cmd, "color") == 0) {
      currentR = doc["r"] | 0;
      currentG = doc["g"] | 0;
      currentB = doc["b"] | 0;
      
      Serial.printf("Color: RGB(%d, %d, %d)\n", currentR, currentG, currentB);
      
      // Set LED PWM
      ledcWrite(PWM_CHANNEL_R, currentR);
      ledcWrite(PWM_CHANNEL_G, currentG);
      ledcWrite(PWM_CHANNEL_B, currentB);
      
      Serial.println("✓ LED updated!");
    }
    else if (strcmp(cmd, "alloff") == 0) {
      currentR = currentG = currentB = 0;
      ledcWrite(PWM_CHANNEL_R, 0);
      ledcWrite(PWM_CHANNEL_G, 0);
      ledcWrite(PWM_CHANNEL_B, 0);
      Serial.println("✓ All OFF");
    }
  }
}
