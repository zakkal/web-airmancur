/*
 * TEST DFPLAYER - SKIP FILE COUNT CHECK
 * Sometimes readFileCounts() returns -1 even when SD card works
 * Let's skip that check and just try to PLAY!
 */

#include <DFRobotDFPlayerMini.h>

#define DFPLAYER_RX_PIN 19
#define DFPLAYER_TX_PIN 18

HardwareSerial DFPlayerSerial(1);
DFRobotDFPlayerMini dfPlayer;
int currentVolume = 25;  // Start with louder volume

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("TEST DFPLAYER - SKIP FILE COUNT");
  Serial.println("========================================");
  Serial.println("Strategy: Ignore readFileCounts()");
  Serial.println("Just TRY to play directly!");
  Serial.println();
  
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  Serial.println("Initializing DFPlayer...");
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("❌ DFPlayer FAILED!\n");
    while (true) delay(1000);
  }
  
  Serial.println("✓ DFPlayer READY!");
  Serial.println();
  
  // Set volume
  dfPlayer.volume(currentVolume);
  Serial.printf("Volume: %d/30\n", currentVolume);
  
  // Set EQ
  dfPlayer.EQ(0);
  Serial.println("EQ: Normal");
  Serial.println();
  
  // === SKIP FILE COUNT CHECK ===
  Serial.println("⚠️  Skipping readFileCounts() check");
  Serial.println("   (This function sometimes returns -1 incorrectly)");
  Serial.println();
  Serial.println("Let's try to PLAY directly instead!");
  Serial.println();
  
  // Wait for SD card to be ready
  Serial.println("Waiting 5 seconds for SD card...");
  delay(5000);  // Increased from 2s to 5s
  
  // === AUTO-PLAY TEST ===
  Serial.println("========================================");
  Serial.println("AUTO-PLAY TEST");
  Serial.println("========================================");
  Serial.println("Trying to play 001.mp3 automatically...");
  Serial.println();
  
  dfPlayer.play(1);  // Try to play track 1
  
  Serial.println("Command sent to DFPlayer!");
  Serial.println("Watch the LED on DFPlayer:");
  Serial.println("- LED blinks = Playing (SD card works!)");
  Serial.println("- LED off = Not playing (SD card problem)");
  Serial.println();
  Serial.println("If you have speaker connected:");
  Serial.println("- You should hear music NOW!");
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
  Serial.println("n = Next track");
  Serial.println("b = Previous track");
  Serial.println("========================================");
  Serial.println();
  Serial.println("Ready! Type command:");
  Serial.println();
}

void loop() {
  // Check DFPlayer status messages
  if (dfPlayer.available()) {
    uint8_t type = dfPlayer.readType();
    int value = dfPlayer.read();
    
    // Print DFPlayer feedback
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
        Serial.print("❌ DFPlayer Error: ");
        switch (value) {
          case 1:
            Serial.println("Module busy");
            break;
          case 2:
            Serial.println("Module sleeping");
            break;
          case 3:
            Serial.println("Serial receive error");
            break;
          case 4:
            Serial.println("Checksum error");
            break;
          case 5:
            Serial.println("File out of range");
            break;
          case 6:
            Serial.println("File not found");
            break;
          default:
            Serial.printf("Unknown error %d\n", value);
            break;
        }
        break;
    }
  }
  
  // Handle serial commands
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
      case '3':
        Serial.println("▶️  Playing 003.mp3");
        dfPlayer.play(3);
        break;
      case '4':
        Serial.println("▶️  Playing 004.mp3");
        dfPlayer.play(4);
        break;
      case 's':
      case 'S':
        Serial.println("⏹️  Stop");
        dfPlayer.pause();
        break;
      case 'p':
      case 'P':
        Serial.println("⏸️  Pause/Resume");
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
      case 'n':
      case 'N':
        Serial.println("⏭️  Next track");
        dfPlayer.next();
        break;
      case 'b':
      case 'B':
        Serial.println("⏮️  Previous track");
        dfPlayer.previous();
        break;
      default:
        Serial.println("❌ Unknown command");
        break;
    }
  }
  
  delay(10);
}
