/*
 * ESP32 Standalone DMX Controller untuk 9 Decoder
 * 
 * Choreography hardcode di ESP32 (tidak perlu Sunlite/WiFi)
 * 8 Show dengan pattern berbeda
 * 
 * Decoder Configuration:
 * - Decoder 1: DMX Channel 1-30
 * - Decoder 2: DMX Channel 31-60
 * - Decoder 3: DMX Channel 61-90
 * - Decoder 4: DMX Channel 91-120
 * - Decoder 5: DMX Channel 121-150
 * - Decoder 6: DMX Channel 151-180
 * - Decoder 7: DMX Channel 181-210
 * - Decoder 8: DMX Channel 211-240
 * - Decoder 9: DMX Channel 241-270
 * 
 * Hardware:
 * - ESP32
 * - MAX485 module
 * - Button (optional untuk ganti show)
 */

#include <ESPDMX.h>

// DMX Configuration
#define DMX_TX_PIN 17      
#define DMX_EN_PIN 4       
#define DMX_CHANNELS 512   

// Button untuk ganti show (optional)
#define BUTTON_PIN 25      

// Total channels untuk 9 decoder
#define TOTAL_CHANNELS 270

// Objects
DMXESPSerial dmx;

// DMX data buffer
uint8_t dmxData[DMX_CHANNELS];

// Show variables
int currentShow = 1;
unsigned long lastUpdate = 0;
int frameIndex = 0;

// Button debounce
unsigned long lastButtonPress = 0;

// ========================================
// SHOW DEFINITIONS
// ========================================

// Show 1: OMBAK (Wave Effect)
// Pattern: decoder nyala berurutan seperti ombak
void playShowOmbak() {
  static unsigned long startTime = 0;
  if (frameIndex == 0) startTime = millis();
  
  unsigned long elapsed = millis() - startTime;
  float progress = (elapsed % 3000) / 3000.0; // 3 detik per cycle
  
  // Clear all channels
  for (int i = 0; i < TOTAL_CHANNELS; i++) {
    dmxData[i] = 0;
  }
  
  // Wave pattern - nyala berurutan dari decoder 1 ke 9
  for (int decoder = 0; decoder < 9; decoder++) {
    float decoderProgress = progress - (decoder * 0.1); // Delay per decoder
    if (decoderProgress < 0) decoderProgress += 1.0;
    
    // Calculate intensity with sine wave
    int intensity = (sin(decoderProgress * PI * 2) + 1) * 127; // 0-254
    
    // Set all 30 channels in this decoder to same intensity
    int startCh = decoder * 30;
    for (int ch = 0; ch < 30; ch++) {
      dmxData[startCh + ch] = intensity;
    }
  }
}

// Show 2: MELAYANG (Floating Effect)
// Pattern: semua decoder naik turun smooth
void playShowMelayang() {
  static unsigned long startTime = 0;
  if (frameIndex == 0) startTime = millis();
  
  unsigned long elapsed = millis() - startTime;
  float progress = (elapsed % 5000) / 5000.0; // 5 detik per cycle
  
  // Smooth sine wave untuk semua decoder
  int intensity = (sin(progress * PI * 2) + 1) * 127;
  
  // Set all channels to same intensity (melayang bersamaan)
  for (int i = 0; i < TOTAL_CHANNELS; i++) {
    dmxData[i] = intensity;
  }
}

// Show 3: CHASE (Running Light)
// Pattern: cahaya berlari dari decoder 1 ke 9
void playShowChase() {
  static unsigned long startTime = 0;
  if (frameIndex == 0) startTime = millis();
  
  unsigned long elapsed = millis() - startTime;
  int activeDecoder = (elapsed / 200) % 9; // Pindah decoder tiap 200ms
  
  // Clear all
  for (int i = 0; i < TOTAL_CHANNELS; i++) {
    dmxData[i] = 0;
  }
  
  // Nyalain 1 decoder aktif
  int startCh = activeDecoder * 30;
  for (int ch = 0; ch < 30; ch++) {
    dmxData[startCh + ch] = 255; // Full intensity
  }
}

// Show 4: ALTERNATE (Gantian Ganjil-Genap)
// Pattern: decoder ganjil dan genap bergantian
void playShowAlternate() {
  static unsigned long startTime = 0;
  if (frameIndex == 0) startTime = millis();
  
  unsigned long elapsed = millis() - startTime;
  bool evenActive = (elapsed / 500) % 2 == 0; // Toggle tiap 500ms
  
  for (int decoder = 0; decoder < 9; decoder++) {
    bool isEven = (decoder % 2 == 0);
    int intensity = (isEven == evenActive) ? 255 : 0;
    
    int startCh = decoder * 30;
    for (int ch = 0; ch < 30; ch++) {
      dmxData[startCh + ch] = intensity;
    }
  }
}

// Show 5: BUILD UP (Nyala Bertahap)
// Pattern: decoder nyala satu per satu dari 1 ke 9
void playShowBuildUp() {
  static unsigned long startTime = 0;
  if (frameIndex == 0) startTime = millis();
  
  unsigned long elapsed = millis() - startTime;
  int activeCount = min((int)(elapsed / 500), 9); // Tambah decoder tiap 500ms
  
  for (int decoder = 0; decoder < 9; decoder++) {
    int intensity = (decoder < activeCount) ? 255 : 0;
    
    int startCh = decoder * 30;
    for (int ch = 0; ch < 30; ch++) {
      dmxData[startCh + ch] = intensity;
    }
  }
  
  // Reset setelah semua nyala
  if (elapsed > 5000) {
    frameIndex = 0;
  }
}

// Show 6: RANDOM FLASH
// Pattern: decoder nyala random
void playShowRandomFlash() {
  static unsigned long lastFlash = 0;
  
  if (millis() - lastFlash > 100) { // Flash tiap 100ms
    for (int decoder = 0; decoder < 9; decoder++) {
      int intensity = random(0, 2) * 255; // 0 atau 255
      
      int startCh = decoder * 30;
      for (int ch = 0; ch < 30; ch++) {
        dmxData[startCh + ch] = intensity;
      }
    }
    lastFlash = millis();
  }
}

// Show 7: PULSE (Denyut Bersamaan)
// Pattern: semua decoder denyut bersamaan
void playShowPulse() {
  static unsigned long startTime = 0;
  if (frameIndex == 0) startTime = millis();
  
  unsigned long elapsed = millis() - startTime;
  float progress = (elapsed % 1000) / 1000.0; // 1 detik per pulse
  
  // Fast rise, slow fall
  int intensity;
  if (progress < 0.3) {
    intensity = (progress / 0.3) * 255;
  } else {
    intensity = ((1.0 - progress) / 0.7) * 255;
  }
  
  for (int i = 0; i < TOTAL_CHANNELS; i++) {
    dmxData[i] = intensity;
  }
}

// Show 8: CENTER OUT (Dari Tengah Keluar)
// Pattern: nyala dari decoder tengah (5) ke pinggir
void playShowCenterOut() {
  static unsigned long startTime = 0;
  if (frameIndex == 0) startTime = millis();
  
  unsigned long elapsed = millis() - startTime;
  float progress = (elapsed % 3000) / 3000.0;
  
  int center = 4; // Decoder 5 (index 4)
  
  for (int decoder = 0; decoder < 9; decoder++) {
    int distance = abs(decoder - center);
    float decoderProgress = progress - (distance * 0.15);
    if (decoderProgress < 0) decoderProgress = 0;
    if (decoderProgress > 1) decoderProgress = 1;
    
    int intensity = decoderProgress * 255;
    
    int startCh = decoder * 30;
    for (int ch = 0; ch < 30; ch++) {
      dmxData[startCh + ch] = intensity;
    }
  }
}

// ========================================
// MAIN FUNCTIONS
// ========================================

void setup() {
  Serial.begin(115200);
  Serial.println("\n\nESP32 Standalone DMX Controller");
  Serial.println("9 Decoders - 8 Shows Hardcoded");
  Serial.println("================================");
  
  // Initialize button
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Initialize DMX
  dmx.init(DMX_CHANNELS);
  dmx.setTXpin(DMX_TX_PIN);
  
  // Set all channels to 0
  for (int i = 0; i < DMX_CHANNELS; i++) {
    dmxData[i] = 0;
  }
  
  Serial.println("DMX Output Started");
  Serial.println("================================");
  Serial.println("Button Pin 25: Press to change show");
  Serial.println("Current Show: 1 - Ombak");
  Serial.println("================================\n");
}

void loop() {
  // Check button untuk ganti show
  if (digitalRead(BUTTON_PIN) == LOW && millis() - lastButtonPress > 500) {
    currentShow++;
    if (currentShow > 8) currentShow = 1;
    
    frameIndex = 0; // Reset show
    
    Serial.print("Show changed to: ");
    Serial.print(currentShow);
    Serial.print(" - ");
    
    switch(currentShow) {
      case 1: Serial.println("Ombak"); break;
      case 2: Serial.println("Melayang"); break;
      case 3: Serial.println("Chase"); break;
      case 4: Serial.println("Alternate"); break;
      case 5: Serial.println("Build Up"); break;
      case 6: Serial.println("Random Flash"); break;
      case 7: Serial.println("Pulse"); break;
      case 8: Serial.println("Center Out"); break;
    }
    
    lastButtonPress = millis();
  }
  
  // Play current show
  switch(currentShow) {
    case 1: playShowOmbak(); break;
    case 2: playShowMelayang(); break;
    case 3: playShowChase(); break;
    case 4: playShowAlternate(); break;
    case 5: playShowBuildUp(); break;
    case 6: playShowRandomFlash(); break;
    case 7: playShowPulse(); break;
    case 8: playShowCenterOut(); break;
  }
  
  // Send DMX data
  for (int i = 0; i < TOTAL_CHANNELS; i++) {
    dmx.write(i + 1, dmxData[i]);
  }
  dmx.update();
  
  frameIndex++;
  delay(20); // 50 FPS
}
