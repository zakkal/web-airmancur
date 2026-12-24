/*
 * ESP32 Art-Net to DMX Converter for 9 Decoders
 * Simple version - Using HardwareSerial (no DMX library needed)
 */

#include <WiFi.h>
#include <WiFiUdp.h>
#include <ArtnetWifi.h>

// WiFi Configuration
const char* ssid = "zakkal";        // Ganti dengan nama WiFi
const char* password = "zakkal0306";      // Ganti dengan password WiFi

// Art-Net Configuration
#define ARTNET_UNIVERSE 0

// DMX Configuration
#define DMX_TX_PIN 17
#define DMX_EN_PIN 4
#define DMX_CHANNELS 512
#define DMX_BREAK 100
#define DMX_MAB 12

// Objects
ArtnetWifi artnet;
HardwareSerial DMXSerial(2); // Use Serial2

// DMX data buffer
uint8_t dmxData[DMX_CHANNELS];

// Callback when Art-Net packet received
void onDmxFrame(uint16_t universe, uint16_t length, uint8_t sequence, uint8_t* data) {
  if (universe != ARTNET_UNIVERSE) {
    return;
  }
  
  // Copy Art-Net data to DMX buffer
  for (int i = 0; i < length && i < DMX_CHANNELS; i++) {
    dmxData[i] = data[i];
  }
  
  // Send DMX data
  sendDMX();
  
  // Debug (print setiap 100 packet untuk tidak spam serial)
  static int count = 0;
  if (count++ % 100 == 0) {
    Serial.print("Art-Net Universe ");
    Serial.print(universe);
    Serial.print(" | CH1=");
    Serial.print(dmxData[0]);
    Serial.print(" CH2=");
    Serial.println(dmxData[1]);
  }
}

void sendDMX() {
  // Set direction to TX
  digitalWrite(DMX_EN_PIN, HIGH);
  
  // Send BREAK
  DMXSerial.end();
  pinMode(DMX_TX_PIN, OUTPUT);
  digitalWrite(DMX_TX_PIN, LOW);
  delayMicroseconds(DMX_BREAK);
  
  // Send MAB (Mark After Break)
  digitalWrite(DMX_TX_PIN, HIGH);
  delayMicroseconds(DMX_MAB);
  
  // Reinitialize serial
  DMXSerial.begin(250000, SERIAL_8N2, -1, DMX_TX_PIN);
  
  // Send start code
  DMXSerial.write(0);
  
  // Send DMX data
  DMXSerial.write(dmxData, DMX_CHANNELS);
  
  // Wait for transmission complete
  DMXSerial.flush();
}

void setup() {
  Serial.begin(115200);
  Serial.println("\n\nESP32 Art-Net to DMX Converter");
  Serial.println("For 9 Decoders (270 Channels)");
  Serial.println("================================");
  
  // Setup DMX pins
  pinMode(DMX_EN_PIN, OUTPUT);
  digitalWrite(DMX_EN_PIN, HIGH);
  
  // Initialize DMX Serial
  DMXSerial.begin(250000, SERIAL_8N2, -1, DMX_TX_PIN);
  
  // Clear DMX buffer
  for (int i = 0; i < DMX_CHANNELS; i++) {
    dmxData[i] = 0;
  }
  
  // Connect to WiFi
  Serial.print("Connecting to WiFi: ");
  Serial.println(ssid);
  
  WiFi.begin(ssid, password);
  WiFi.mode(WIFI_STA);
  
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  
  Serial.println("\nWiFi Connected!");
  Serial.print("IP Address: ");
  Serial.println(WiFi.localIP());
  Serial.print("MAC Address: ");
  Serial.println(WiFi.macAddress());
  Serial.println();
  
  // Initialize Art-Net
  artnet.begin();
  artnet.setArtDmxCallback(onDmxFrame);
  
  Serial.println("Art-Net Node Started");
  Serial.println("Listening on Universe 0");
  Serial.println("================================");
  Serial.println("Configure Sunlite:");
  Serial.print("  Target IP: ");
  Serial.println(WiFi.localIP());
  Serial.println("  Mode: Broadcast or Unicast");
  Serial.println("  Universe: Sunlite 1 → Art-Net 0");
  Serial.println("================================\n");
}

void loop() {
  // Process Art-Net packets
  artnet.read();
}
