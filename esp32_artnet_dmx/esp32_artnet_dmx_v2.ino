/*
 * ESP32 Art-Net to DMX Converter for 9 Decoders
 * Version 2 - Using ESP-DMX library
 */

#include <WiFi.h>
#include <WiFiUdp.h>
#include <ArtnetWifi.h>
#include <esp_dmx.h>

// WiFi Configuration
const char* ssid = "NAMA_WIFI_KAMU";        // Ganti dengan nama WiFi
const char* password = "PASSWORD_WIFI";      // Ganti dengan password WiFi

// Art-Net Configuration
#define ARTNET_UNIVERSE 0

// DMX Configuration
#define DMX_TX_PIN 17
#define DMX_RX_PIN 16
#define DMX_EN_PIN 4
#define DMX_CHANNELS 512

// Objects
ArtnetWifi artnet;
dmx_port_t dmxPort = 1;

// DMX data buffer
uint8_t dmxData[DMX_CHANNELS + 1]; // +1 karena DMX start dari channel 1

// Callback when Art-Net packet received
void onDmxFrame(uint16_t universe, uint16_t length, uint8_t sequence, uint8_t* data) {
  if (universe != ARTNET_UNIVERSE) {
    return;
  }
  
  // Copy Art-Net data to DMX buffer (DMX channel 1 = index 1)
  for (int i = 0; i < length && i < DMX_CHANNELS; i++) {
    dmxData[i + 1] = data[i];
  }
  
  // Send DMX packet
  dmx_write(dmxPort, dmxData, DMX_CHANNELS + 1);
  dmx_send(dmxPort, DMX_CHANNELS + 1);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  // Debug
  Serial.print("Art-Net Universe ");
  Serial.print(universe);
  Serial.print(" | Channels: ");
  Serial.print(length);
  Serial.print(" | CH1=");
  Serial.print(dmxData[1]);
  Serial.print(" CH2=");
  Serial.println(dmxData[2]);
}

void setup() {
  Serial.begin(115200);
  Serial.println("\n\nESP32 Art-Net to DMX Converter");
  Serial.println("For 9 Decoders (270 Channels)");
  Serial.println("================================");
  
  // Initialize DMX
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  dmx_param_config(dmxPort, &config);
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, DMX_EN_PIN);
  
  // Install DMX driver
  dmx_driver_install(dmxPort, DMX_DEFAULT_INTR_FLAGS);
  
  // Clear DMX buffer
  dmxData[0] = 0; // Start code
  for (int i = 1; i <= DMX_CHANNELS; i++) {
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
  
  delay(1);
}
