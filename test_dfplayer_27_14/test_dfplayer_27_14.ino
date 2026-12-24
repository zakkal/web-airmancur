/*
 * TEST DFPLAYER - GPIO 27/14
 * Test audio only, no DMX
 */

#include <DFRobotDFPlayerMini.h>

#define DFPLAYER_RX_PIN 19  // ESP32 TX → DFPlayer RX (CHANGED from 27)
#define DFPLAYER_TX_PIN 18  // ESP32 RX → DFPlayer TX (CHANGED from 14)

HardwareSerial DFPlayerSerial(1);  // Changed from Serial2 to Serial1
DFRobotDFPlayerMini dfPlayer;
int currentVolume = 25;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST DFPLAYER - GPIO 27/14");
  Serial.println("========================================");
  Serial.println("Wiring:");
  Serial.println("  DFPlayer RX → ESP32 GPIO 27");
  Serial.println("  DFPlayer TX → ESP32 GPIO 14");
  Serial.println("  DFPlayer VCC → ESP32 5V");
  Serial.println("  DFPlayer GND → ESP32 GND");
  Serial.println("  Speaker → DFPlayer SPK+/SPK-");
  Serial.println();
  
  Serial.println("Initializing DFPlayer...");
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);  // Wait longer for DFPlayer to initialize
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer FAILED!");
    Serial.println();
    Serial.println("Troubleshooting:");
    Serial.println("1. Check wiring (RX→27, TX→14, VCC→5V, GND→GND)");
    Serial.println("2. Check SD card is inserted");
    Serial.println("3. Check SD card is FAT32 format");
    Serial.println("4. Check 001.mp3 exists in SD card root");
    Serial.println("5. Try different SD card (max 32GB)");
    Serial.println("6. Check DFPlayer module is powered (LED on?)");
    Serial.println();
    while (true) {
      Serial.println("Retrying in 5 seconds...");
      delay(5000);
      
      if (dfPlayer.begin(DFPlayerSerial)) {
        Serial.println("✅ DFPlayer Connected!");
        break;
      }
    }
  }
  
  Serial.println("✅ DFPlayer Ready!");
  Serial.println();
  
  // Set volume
  dfPlayer.volume(currentVolume);
  Serial.printf("Volume: %d/30\n", currentVolume);
  
  // Set EQ
  dfPlayer.EQ(0);
  Serial.println("EQ: Normal");
  Serial.println();
  
  // Check files
  delay(1000);
  int fileCount = dfPlayer.readFileCounts();
  if (fileCount > 0) {
    Serial.printf("✅ SD Card OK: %d MP3 files found\n", fileCount);
  } else {
    Serial.println("⚠️  SD Card: Cannot read file count");
    Serial.println("   Will try to play anyway...");
  }
  Serial.println();
  
  Serial.println("========================================");
  Serial.println("AUTO PLAY TEST");
  Serial.println("========================================");
  Serial.println("Playing 001.mp3 in 3 seconds...");
  delay(3000);
  
  Serial.println("▶️  Playing now!");
  dfPlayer.play(1);
  Serial.println();
  Serial.println("🎵 You should hear music NOW!");
  Serial.println("   If not, check speaker connection.");
  Serial.println();
  
  delay(3000);
  
  Serial.println("========================================");
  Serial.println("MANUAL COMMANDS:");
  Serial.println("========================================");
  Serial.println("1 = Play 001.mp3");
  Serial.println("2 = Play 002.mp3");
  Serial.println("s = Stop");
  Serial.println("p = Pause/Resume");
  Serial.println("+ = Volume up");
  Serial.println("- = Volume down");
  Serial.println("========================================");
  Serial.println();
}

void loop() {
  // Check DFPlayer messages
  if (dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    int value = dfPlayer.read();
    
    switch (type) {
      case DFPlayerPlayFinished:
        Serial.printf("✅ Finished playing track %d\n", value);
        break;
      case DFPlayerCardInserted:
        Serial.println("✅ SD Card inserted");
        break;
      case DFPlayerCardRemoved:
        Serial.println("⚠️  SD Card removed");
        break;
      case DFPlayerCardOnline:
        Serial.println("✅ SD Card online");
        break;
      case DFPlayerError:
        Serial.print("❌ Error: ");
        switch (value) {
          case 1: Serial.println("Module busy"); break;
          case 2: Serial.println("Module sleeping"); break;
          case 3: Serial.println("Serial error"); break;
          case 4: Serial.println("Checksum error"); break;
          case 5: Serial.println("File out of range"); break;
          case 6: Serial.println("File not found"); break;
          default: Serial.printf("Unknown error %d\n", value); break;
        }
        break;
    }
  }
  
  // Handle commands
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    
    Serial.printf("\n> Command: %c\n", cmd);
    
    switch (cmd) {
      case '1':
        Serial.println("▶️  Playing 001.mp3");
        dfPlayer.play(1);
        break;
      case '2':
        Serial.println("▶️  Playing 002.mp3");
        dfPlayer.play(2);
        break;
      case 's':
      case 'S':
        Serial.println("⏹️  Stop");
        dfPlayer.pause();
        break;
      case 'p':
      case 'P':
        Serial.println("⏯️  Pause/Resume");
        dfPlayer.start();
        break;
      case '+':
        currentVolume++;
        if (currentVolume > 30) currentVolume = 30;
        dfPlayer.volume(currentVolume);
        Serial.printf("🔊 Volume: %d/30\n", currentVolume);
        break;
      case '-':
        currentVolume--;
        if (currentVolume < 0) currentVolume = 0;
        dfPlayer.volume(currentVolume);
        Serial.printf("🔉 Volume: %d/30\n", currentVolume);
        break;
    }
  }
  
  delay(10);
}
