/*
 * TEST ESP32 - BASIC BLINK
 * Untuk mastiin ESP32 masih bisa diupload
 */

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("ESP32 BASIC TEST");
  Serial.println("========================================");
  Serial.println("If you see this, ESP32 is OK!");
  Serial.println();
  
  pinMode(2, OUTPUT);  // LED builtin
}

void loop() {
  digitalWrite(2, HIGH);
  Serial.println("LED ON");
  delay(1000);
  
  digitalWrite(2, LOW);
  Serial.println("LED OFF");
  delay(1000);
}
