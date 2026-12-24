/*
 * ESP32 Art-Net to DMX Converter for 9 Decoders
 * 
 * Receives Art-Net packets from Sunlite (or any Art-Net controller)
 * and outputs DMX512 signal to 9 x 30-channel decoders (270 channels total)
 * 
 * Decoder Configuration:
 * - Decoder 1: DMX Address 1-30 (Channel 1-30)
 * - Decoder 2: DMX Address 31-60 (Channel 31-60)
 * - Decoder 3: DMX Address 61-90 (Channel 61-90)
 * - Decoder 4: DMX Address 91-120 (Channel 91-120)
 * - Decoder 5: DMX Address 121-150 (Channel 121-150)
 * - Decoder 6: DMX Address 151-180 (Channel 151-180)
 * - Decoder 7: DMX Address 181-210 (Channel 181-210)
 * - Decoder 8: DMX Address 211-240 (Channel 211-240)
 * - Decoder 9: DMX Address 241-270 (Channel 241-270)
 * 
 * Hardware:
 * - ESP32 (NodeMCU-32S or ESP32 DevKit)
 * - MAX485 module for DMX output
 * 
 * Wiring:
 * ESP32 GPIO17 (TX2) → MAX485 DI
 * ESP32 GPIO16 (RX2) → MAX485 RO (optional)
 * ESP32 GPIO4        → MAX485 DE + RE (tied together)
 * ESP32 3.3V         → MAX485 VCC
 * ESP32 GND          → MAX485 GND
 * MAX485 A           → DMX Pin 3 (DMX+)
 * MAX485 B           → DMX Pin 2 (DMX-)
 * GND                → DMX Pin 1 (GND)
 * 
 * DMX Daisy Chain:
 * ESP32 → Decoder 1 → Decoder 2 → ... → Decoder 9
 */

#include <WiFi.h>
#include <WiFiUdp.h>
#include <ArtnetWifi.h>
#include <espdmx.h>

// WiFi Configuration
const char* ssid = "zakkal";        // Ganti dengan nama WiFi kamu
const char* password = "zakkal0306";      // Ganti dengan password WiFi kamu

// Art-Net Configuration
#define ARTNET_UNIVERSE 0  // Universe 0 (sesuai Sunlite setting)

// DMX Configuration
#define DMX_TX_PIN 17      // GPIO17 (TX2)
#define DMX_EN_PIN 4       // GPIO4 (DE/RE enable pin MAX485)
#define DMX_CHANNELS 512   // Standard DMX512

// Objects
ArtnetWifi artnet;
DMXESPSerial dmx;

// DMX data buffer
uint8_t dmxData[DMX_CHANNELS];

// Callback when Art-Net packet received
void onDmxFrame(uint16_t universe, uint16_t length, uint8_t sequence, uint8_t* data) {
  // Only process our universe
  if (universe != ARTNET_UNIVERSE) {
    return;
  }
  
  // Copy Art-Net data to DMX buffer
  for (int i = 0; i < length && i < DMX_CHANNELS; i++) {
    dmxData[i] = data[i];
  }
  
  // Send DMX data
  dmx.update();
  
  // Debug (optional)
  Serial.print("Art-Net Universe ");
  Serial.print(universe);
  Serial.print(" | Channels: ");
  Serial.print(length);
  Serial.print(" | CH1=");
  Serial.print(dmxData[0]);
  Serial.print(" CH2=");
  Serial.println(dmxData[1]);
}

void setup() {
  Serial.begin(115200);
  Serial.println("\n\nESP32 Art-Net to DMX Converter");
  Serial.println("For 9 Decoders (270 Channels)");
  Serial.println("================================");
  
  // Initialize DMX
  dmx.init(DMX_CHANNELS);
  dmx.setTXpin(DMX_TX_PIN);
  
  // Set all channels to 0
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
  Serial.println("  Mode: Unicast");
  Serial.println("  Universe: Sunlite 1 → Art-Net 0");
  Serial.println("================================\n");
}

void loop() {
  // Process Art-Net packets
  artnet.read();
  
  // Send DMX continuously
  for (int i = 0; i < DMX_CHANNELS; i++) {
    dmx.write(i + 1, dmxData[i]);  // DMX channels start from 1
  }
  dmx.update();
  
  // Small delay to prevent watchdog timeout
  delay(1);
}
