/*
 * TEST MAX485 MODULE (PCB Merah) - Simple DMX Test
 * 
 * Wiring:
 * MAX485 VCC → ESP32 5V
 * MAX485 GND → ESP32 GND
 * MAX485 DI  → ESP32 GPIO 16 (TX)
 * MAX485 RO  → ESP32 GPIO 17 (RX, optional)
 * MAX485 A   → DMX+ (XLR pin 3)
 * MAX485 B   → DMX- (XLR pin 2)
 * 
 * CRITICAL FIX:
 * - Kalau module ga ada jumper AUTO, solder jumper DE ke DI!
 * - Atau sambung DE ke 5V (always transmit)
 * - Atau pake GPIO 4 control DE (uncomment code di bawah)
 */

#define DMX_TX_PIN 16
#define DMX_ENABLE_PIN 4  // Optional: control DE pin manual

#define USE_MANUAL_DE false  // Set true kalau pake GPIO 4 untuk DE

HardwareSerial DMXSerial(1);

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST MAX485 MODULE (PCB Merah)");
  Serial.println("========================================\n");
  
  // Optional: Manual DE control
  if (USE_MANUAL_DE) {
    pinMode(DMX_ENABLE_PIN, OUTPUT);
    digitalWrite(DMX_ENABLE_PIN, HIGH); // Enable transmit mode
    Serial.println("DE Pin: GPIO 4 (Manual control)");
  } else {
    Serial.println("DE Pin: Auto (via jumper atau DI)");
  }
  
  // Setup DMX Serial
  DMXSerial.begin(250000, SERIAL_8N2, -1, DMX_TX_PIN);
  
  Serial.println("OK MAX485 initialized");
  Serial.println("Sending DMX fade test...\n");
}

void loop() {
  sendDMXFrame();
  delay(30); // 33Hz refresh
}

void sendDMXFrame() {
  static byte brightness = 0;
  static bool increasing = true;
  
  // DMX Break
  pinMode(DMX_TX_PIN, OUTPUT);
  digitalWrite(DMX_TX_PIN, LOW);
  delayMicroseconds(88);
  
  // MAB
  digitalWrite(DMX_TX_PIN, HIGH);
  delayMicroseconds(8);
  
  // Back to serial
  pinMode(DMX_TX_PIN, INPUT);
  
  // Start code
  DMXSerial.write(0x00);
  
  // Send 30 channels (all same brightness)
  for (int i = 0; i < 30; i++) {
    DMXSerial.write(brightness);
  }
  
  // Fade effect
  if (increasing) {
    brightness += 5;
    if (brightness >= 250) increasing = false;
  } else {
    brightness -= 5;
    if (brightness <= 5) increasing = true;
  }
  
  // Monitor
  static unsigned long lastPrint = 0;
  if (millis() - lastPrint >= 1000) {
    lastPrint = millis();
    Serial.printf("[DMX] Brightness: %3d | Decoder harus fade in/out!\n", brightness);
  }
}
