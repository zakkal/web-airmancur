/*
 * TEST DFPLAYER ONLY - SIMPLE VERSION
 * Pin GPIO 16/17 (UART2)
 */

#include <DFRobotDFPlayerMini.h>

#define DFPLAYER_RX_PIN 16
#define DFPLAYER_TX_PIN 17

HardwareSerial DFPlayerSerial(2);
DFRobotDFPlayerMini dfPlayer;

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n=== TEST DFPLAYER GPIO 16/17 ===\n");
  
  Serial.println("Init DFPlayer...");
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("GAGAL!");
    Serial.println("\nKemungkinan:");
    Serial.println("1. Wiring salah");
    Serial.println("2. DFPlayer rusak");
    Serial.println("3. MicroSD ga ada");
    Serial.println("4. File 001.mp3 ga ada");
    while(true) { delay(1000); }
  }
  
  Serial.println("BERHASIL!");
  
  dfPlayer.volume(25);
  delay(100);
  
  Serial.println("Playing 001.mp3...");
  dfPlayer.play(1);
  
  Serial.println("\nKalo ga ada suara:");
  Serial.println("- Cek speaker");
  Serial.println("- Cek file MP3");
  Serial.println("- DFPlayer mungkin rusak");
}

void loop() {
  delay(1000);
}
