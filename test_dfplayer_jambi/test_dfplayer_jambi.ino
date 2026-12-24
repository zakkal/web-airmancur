/*
 * TEST DFPLAYER ONLY - JAMBI
 * Test DFPlayer tanpa DMX untuk diagnose
 */

#include <DFRobotDFPlayerMini.h>

// Try alternative pins - GPIO 16/17 conflict dengan DMX, jadi pakai GPIO lain
#define DFPLAYER_RX_PIN 27  // Changed from 26
#define DFPLAYER_TX_PIN 14  // Changed from 25
#define LED_PIN 2

HardwareSerial dfSerial(2);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST DFPLAYER JAMBI");
  Serial.println("========================================\n");
  
  pinMode(LED_PIN, OUTPUT);
  
  // Setup DFPlayer
  Serial.println("Setting up DFPlayer...");
  Serial.printf("  RX: GPIO %d\n", DFPLAYER_RX_PIN);
  Serial.printf("  TX: GPIO %d\n", DFPLAYER_TX_PIN);
  
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  
  Serial.println("\nWaiting 5 seconds for DFPlayer to initialize...");
  for (int i = 5; i > 0; i--) {
    Serial.printf("  %d...\n", i);
    delay(1000);
    digitalWrite(LED_PIN, !digitalRead(LED_PIN));
  }
  
  Serial.println("\nTrying to connect to DFPlayer...");
  Serial.println("(This may take 10-15 seconds...)");
  
  // Try multiple times
  bool connected = false;
  for (int attempt = 1; attempt <= 5; attempt++) {
    Serial.printf("\nAttempt %d/5...\n", attempt);
    
    if (dfPlayer.begin(dfSerial, true, true)) {
      connected = true;
      break;
    }
    
    Serial.println("  Failed, retrying...");
    delay(2000);
  }
  
  if (!connected) {
    Serial.println("\n!!! DFPLAYER FAILED !!!");
    Serial.println("Possible reasons:");
    Serial.println("  1. Wiring salah (check RX/TX)");
    Serial.println("  2. DFPlayer tidak ada power");
    Serial.println("  3. SD card tidak terpasang");
    Serial.println("  4. DFPlayer rusak");
    Serial.println("\nCheck wiring:");
    Serial.println("  ESP32 GPIO 26 → DFPlayer RX");
    Serial.println("  ESP32 GPIO 25 → DFPlayer TX");
    Serial.println("  ESP32 5V → DFPlayer VCC");
    Serial.println("  ESP32 GND → DFPlayer GND");
    
    dfPlayerReady = false;
    
    while(1) {
      digitalWrite(LED_PIN, (millis() / 200) % 2); // Fast blink = error
      delay(10);
    }
  }
  
  delay(1000);
  
  Serial.println("\n✅ DFPLAYER CONNECTED!");
  Serial.println("\nSetting volume and EQ...");
  
  dfPlayer.volume(25);
  delay(100);
  dfPlayer.EQ(0);
  delay(100);
  
  dfPlayerReady = true;
  
  Serial.println("✅ Volume: 25");
  Serial.println("✅ EQ: Normal");
  
  // Get file count
  delay(100);
  int fileCount = dfPlayer.readFileCounts();
  Serial.printf("\n📁 Files on SD card: %d\n", fileCount);
  
  if (fileCount == 0 || fileCount == -1) {
    Serial.println("\n!!! NO FILES FOUND !!!");
    Serial.println("Check SD card:");
    Serial.println("  1. Format as FAT32");
    Serial.println("  2. Create folder: mp3");
    Serial.println("  3. Put file: 001.mp3");
    Serial.println("\nSD Card structure:");
    Serial.println("  SD Card/");
    Serial.println("  └── mp3/");
    Serial.println("      └── 001.mp3");
    
    while(1) {
      digitalWrite(LED_PIN, (millis() / 500) % 2);
      delay(10);
    }
  }
  
  Serial.println("\n========================================");
  Serial.println("READY TO PLAY!");
  Serial.println("========================================");
  Serial.println("Commands:");
  Serial.println("  1 = Play 001.mp3");
  Serial.println("  2 = Play 002.mp3");
  Serial.println("  3 = Play 003.mp3");
  Serial.println("  s = Stop");
  Serial.println("  p = Pause");
  Serial.println("  + = Volume up");
  Serial.println("  - = Volume down");
  Serial.println("========================================\n");
  
  digitalWrite(LED_PIN, HIGH);
  
  // Auto play test
  delay(2000);
  Serial.println("\n[AUTO-PLAY] Playing 001.mp3 in 3 seconds...\n");
  delay(3000);
  
  Serial.println("▶️ Playing 001.mp3");
  dfPlayer.play(1);
}

void loop() {
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    switch(cmd) {
      case '1':
        Serial.println("▶️ Playing 001.mp3");
        dfPlayer.play(1);
        break;
        
      case '2':
        Serial.println("▶️ Playing 002.mp3");
        dfPlayer.play(2);
        break;
        
      case '3':
        Serial.println("▶️ Playing 003.mp3");
        dfPlayer.play(3);
        break;
        
      case 's':
      case 'S':
        Serial.println("⏹️ Stop");
        dfPlayer.stop();
        break;
        
      case 'p':
      case 'P':
        Serial.println("⏸️ Pause");
        dfPlayer.pause();
        break;
        
      case '+':
        {
          int vol = dfPlayer.readVolume();
          if (vol < 30) {
            dfPlayer.volume(vol + 1);
            Serial.printf("🔊 Volume: %d\n", vol + 1);
          }
        }
        break;
        
      case '-':
        {
          int vol = dfPlayer.readVolume();
          if (vol > 0) {
            dfPlayer.volume(vol - 1);
            Serial.printf("🔉 Volume: %d\n", vol - 1);
          }
        }
        break;
    }
  }
  
  // Check for DFPlayer messages
  if (dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    int value = dfPlayer.read();
    
    switch (type) {
      case DFPlayerPlayFinished:
        Serial.printf("\n✅ Playback finished: Track %d\n\n", value);
        break;
        
      case DFPlayerCardInserted:
        Serial.println("\n📁 SD Card inserted\n");
        break;
        
      case DFPlayerCardRemoved:
        Serial.println("\n⚠️ SD Card removed!\n");
        break;
        
      case DFPlayerCardOnline:
        Serial.println("\n📁 SD Card online\n");
        break;
        
      case DFPlayerError:
        Serial.print("\n❌ ERROR: ");
        switch (value) {
          case Busy:
            Serial.println("DFPlayer is busy");
            break;
          case Sleeping:
            Serial.println("DFPlayer is sleeping");
            break;
          case SerialWrongStack:
            Serial.println("Serial communication error");
            break;
          case CheckSumNotMatch:
            Serial.println("Checksum error");
            break;
          case FileIndexOut:
            Serial.println("File not found (index out of range)");
            break;
          case FileMismatch:
            Serial.println("File mismatch");
            break;
          case Advertise:
            Serial.println("Advertise error");
            break;
          default:
            Serial.printf("Unknown error: %d\n", value);
            break;
        }
        Serial.println();
        break;
    }
  }
  
  // LED blink = running
  digitalWrite(LED_PIN, (millis() / 1000) % 2);
  
  delay(10);
}
