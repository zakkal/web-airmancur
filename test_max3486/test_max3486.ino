/*
 * TEST MAX3486 - Simple DMX Test
 * 
 * Wiring MAX3486:
 * VCC  → 5V
 * GND  → GND
 * DI   → GPIO 16 (TX)
 * RO   → GPIO 17 (RX)
 * DE   → GPIO 16 (sama dengan TX, atau ke 5V)
 * /RE  → GND (receiver disable, kita transmit only)
 * A    → DMX+ (XLR pin 3)
 * B    → DMX- (XLR pin 2)
 * 
 * Test:
 * - Kirim DMX simple (1 channel)
 * - Monitor Serial untuk debug
 */

#define DMX_TX_PIN 16
#define DMX_ENABLE_PIN 4  // Control DE pin (optional)

HardwareSerial DMXSerial(1); // UART1

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("TEST MAX3486 - SIMPLE DMX");
  Serial.println("========================================\n");
  
  // Setup enable pin (DE) - optional jika DE langsung ke TX
  pinMode(DMX_ENABLE_PIN, OUTPUT);
  digitalWrite(DMX_ENABLE_PIN, HIGH); // Enable transmit
  
  // Setup DMX Serial (UART1)
  // DMX spec: 250000 baud, 8N2 (8 data bits, no parity, 2 stop bits)
  DMXSerial.begin(250000, SERIAL_8N2, -1, DMX_TX_PIN); // RX not used (-1)
  
  Serial.println("OK MAX3486 initialized");
  Serial.println("Sending DMX test pattern...\n");
}

void loop() {
  // DMX Frame structure:
  // 1. Break (88us low)
  // 2. MAB (Mark After Break, 8us high)
  // 3. Start code (0x00)
  // 4. Data (channel 1-512)
  
  // Send DMX frame
  sendDMXFrame();
  
  delay(30); // DMX refresh 33Hz (30ms)
}

void sendDMXFrame() {
  static byte brightness = 0;
  static bool increasing = true;
  
  // DMX Break (low for 88us)
  pinMode(DMX_TX_PIN, OUTPUT);
  digitalWrite(DMX_TX_PIN, LOW);
  delayMicroseconds(88);
  
  // MAB (high for 8us)
  digitalWrite(DMX_TX_PIN, HIGH);
  delayMicroseconds(8);
  
  // Back to serial mode
  pinMode(DMX_TX_PIN, INPUT);
  
  // Start code
  DMXSerial.write(0x00);
  
  // Send 10 channels (simple test)
  for (int i = 0; i < 10; i++) {
    DMXSerial.write(brightness);
  }
  
  // Fade effect for visual test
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
    Serial.printf("[DMX] Brightness: %d | TX Pin: %d\n", brightness, DMX_TX_PIN);
  }
}
