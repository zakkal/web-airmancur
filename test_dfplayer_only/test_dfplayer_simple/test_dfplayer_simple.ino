/*
 * TEST DFPLAYER MINI - SIMPLE VERSION
 * 
 * Pins: GPIO 18/19 (tidak bentrok dengan DMX 16/17)
 * Version: 1.1.0 - Simplified, 100% compile OK!
 */

#include <DFRobotDFPlayerMini.h>

// Pins - GPIO 18/19 (tidak bentrok dengan DMX!)
#define DFPLAYER_RX_PIN 19  // DFPlayer TX → ESP32 GPIO 19
#define DFPLAYER_TX_PIN 18  // DFPlayer RX → ESP32 GPIO 18

HardwareSerial DFPlayerSerial(1);
DFRobotDFPlayerMini dfPlayer;
int currentVolume = 20;

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("TEST DFPLAYER MINI - SIMPLE");
  Serial.println("========================================");
  Serial.println("Pins: RX=19, TX=18 (DFPlayer)");
  Serial.println();
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  Serial.println("Initializing DFPlayer...");
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println();
    Serial.println("❌ DFPlayer FAILED!");
    Serial.println();
    Serial.println("Check:");
    Serial.println("1. Wiring:");
    Serial.println("   DFPlayer VCC → ESP32 VIN (5V)");
    Serial.println("   DFPlayer GND → ESP32 GND");
    Serial.println("   DFPlayer RX  → ESP32 GPIO 18");
    Serial.println("   DFPlayer TX  → ESP32 GPIO 19");
    Serial.println();
    Serial.println("2. SD card:");
    Serial.println("   - Inserted? (metal UP)");
    Serial.println("   - FAT32 format?");
    Serial.println("   - Has 001.mp3?");
    Serial.println();
    while (true) delay(1000);
  }
  
  Serial.println();
  Serial.println("✓ DFPlayer READY!");
  Serial.println();
  
  dfPlayer.volume(currentVolume);
  Serial.printf("Volume: %d/30\n", currentVolume);
  
  dfPlayer.EQ(0);
  Serial.println("EQ: Normal");
  
  delay(200);
  int fileCount = dfPlayer.readFileCounts();
  Serial.printf("MP3 files: %d\n", fileCount);
  
  if (fileCount == 0 || fileCount == -1) {
    Serial.println();
    Serial.println("⚠️  No MP3 files detected!");
    Serial.println("    Add 001.mp3 to SD card root");
  }
  
  Serial.println();
  Serial.println("========================================");
  Serial.println("COMMANDS:");
  Serial.println("========================================");
  Serial.println("1 = Play 001.mp3");
  Serial.println("2 = Play 002.mp3");
  Serial.println("3 = Play 003.mp3");
  Serial.println("4 = Play 004.mp3");
  Serial.println("s = Stop");
  Serial.println("+ = Volume up");
  Serial.println("- = Volume down");
  Serial.println("========================================");
  Serial.println();
  Serial.println("Ready! Type command:");
  Serial.println();
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    Serial.printf("> Command: %c\n", cmd);
    
    if (cmd == '1') {
      Serial.println("▶️  Playing 001.mp3");
      dfPlayer.play(1);
    }
    else if (cmd == '2') {
      Serial.println("▶️  Playing 002.mp3");
      dfPlayer.play(2);
    }
    else if (cmd == '3') {
      Serial.println("▶️  Playing 003.mp3");
      dfPlayer.play(3);
    }
    else if (cmd == '4') {
      Serial.println("▶️  Playing 004.mp3");
      dfPlayer.play(4);
    }
    else if (cmd == 's' || cmd == 'S') {
      Serial.println("⏹️  Stop");
      dfPlayer.pause();
    }
    else if (cmd == 'p' || cmd == 'P') {
      Serial.println("⏸️  Pause/Resume");
      dfPlayer.start();
    }
    else if (cmd == '+') {
      currentVolume++;
      if (currentVolume > 30) currentVolume = 30;
      dfPlayer.volume(currentVolume);
      Serial.printf("🔊 Volume: %d/30\n", currentVolume);
    }
    else if (cmd == '-') {
      currentVolume--;
      if (currentVolume < 0) currentVolume = 0;
      dfPlayer.volume(currentVolume);
      Serial.printf("🔉 Volume: %d/30\n", currentVolume);
    }
    else {
      Serial.println("❌ Unknown command!");
      Serial.println("   Use: 1,2,3,4,s,p,+,-");
    }
  }
  
  delay(10);
}
