# DMX LED Blink Fix - Effect per Channel

## Problem
1. **LED MAX3485 tidak kedap-kedip** saat effect berjalan
2. **Effect menyala di semua decoder** padahal hanya dipilih 1 channel

## Root Cause
DMX packet transmission tidak optimal:
- Break signal dikirim ke EN pin (salah!)
- EN pin seharusnya selalu HIGH untuk RS485 transmitter
- Break signal harus dikirim lewat TX pin dengan cara stop UART sementara

## Solution Applied

### 1. Fixed `dmxSendPacket()` Function
**BEFORE (SALAH):**
```cpp
void dmxSendPacket() {
  digitalWrite(DMX_EN_PIN, LOW);   // ❌ Ini matiin transmitter!
  delayMicroseconds(88);
  digitalWrite(DMX_EN_PIN, HIGH);
  delayMicroseconds(8);
  DMX_SERIAL.write(dmxData, 513);
}
```

**AFTER (BENAR):**
```cpp
void dmxSendPacket() {
  // Toggle built-in LED untuk visual feedback
  ledState = !ledState;
  digitalWrite(LED_BUILTIN, ledState);
  
  // Keep EN pin HIGH (transmitter enabled)
  digitalWrite(DMX_EN_PIN, HIGH);
  
  // Stop UART untuk send break signal
  DMX_SERIAL.end();
  pinMode(DMX_TX_PIN, OUTPUT);
  digitalWrite(DMX_TX_PIN, LOW);    // Break: 100us low
  delayMicroseconds(100);
  
  // MAB (Mark After Break)
  digitalWrite(DMX_TX_PIN, HIGH);   // MAB: 12us high
  delayMicroseconds(12);
  
  // Resume UART and send data
  DMX_SERIAL.begin(250000, SERIAL_8N2, DMX_RX_PIN, DMX_TX_PIN);
  DMX_SERIAL.write(dmxData, 513);
  DMX_SERIAL.flush();  // Wait sampai selesai transmit
}
```

### 2. Added Visual Indicators
- **Built-in LED (GPIO 2)** kedap-kedip setiap DMX packet dikirim
- **Debug output** lebih detail:
  ```
  Effect 9 → Channel 1 | RGB=(255,0,0) | DMX=1-3 | LED should blink!
  ```

### 3. Effect Target Channel Already Fixed
Variable `effectTargetChannel` sudah benar:
- Effect hanya apply ke 1 channel yang dipilih
- Tidak loop ke semua 210 channels

## How to Test

### Upload Code:
1. Open Arduino IDE
2. Open: `c:\projectwater\projectwater mqtt\esp32_dmx_4channel\esp32_dmx_mqtt\esp32_dmx_mqtt.ino`
3. Select Board: **ESP32 Dev Module**
4. Select Port: **COM42** atau **COM43** (tergantung mana yang terdetect)
5. Click **Upload** (Ctrl+U)

### Testing Steps:
1. **Cek Serial Monitor** (Ctrl+Shift+M, 115200 baud):
   ```
   ESP32 DMX Controller - MQTT Mode
   7 Decoders × 30 Channels = 210 Total
   ✓ WiFi connected
   ✓ MQTT connected
   ✓ Subscribed to: esp32/cmd/d1/+
   ...
   ✓ ESP32 READY
   ```

2. **Jalankan Laravel + MQTT**:
   ```cmd
   cd c:\projectwater\projectwater mqtt
   TEST_MQTT_LOCAL.bat
   ```
   Pilih option **5** (Laravel + MQTT monitor)

3. **Test Effect dari Web**:
   - Buka browser: `http://127.0.0.1:8000`
   - Pilih **Decoder 1, Channel 1**
   - Pilih effect: **Police (Red/Blue)**
   - Click **Start Effect**

4. **Cek yang harus berubah**:
   - ✅ **ESP32 Built-in LED (biru)** kedap-kedip cepat
   - ✅ **LED MAX3485** kedap-kedip (TX indicator)
   - ✅ **Serial Monitor** print: `Effect 9 → Channel 1 | RGB=...`
   - ✅ **Lampu fisik decoder 1 channel 1** nyala red/blue alternating
   - ✅ **Lampu decoder lain** tetap mati (tidak ikut effect)

## Hardware Wiring Check

Pastikan wiring benar:
```
ESP32          MAX3485        DMX Decoder
------         --------       -----------
GPIO 17 (TX) → DI
GPIO 16 (RX) → RO
GPIO 21 (EN) → DE & RE (jumper)
GND          → GND          → GND (XLR pin 1)
              A            → XLR pin 3 (+)
              B            → XLR pin 2 (-)
5V           → VCC
```

**PENTING:**
- MAX3485 DE dan RE harus di-jumper (sambung jadi satu)
- XLR pin 1 = GND, pin 2 = Data-, pin 3 = Data+
- Decoder DMX address harus sesuai (Decoder 1 = address 1-30)

## What Changed in Code?

### File: `esp32_dmx_mqtt.ino`
1. ✅ Fixed `dmxSendPacket()` - proper DMX break/MAB timing
2. ✅ Added `LED_BUILTIN` toggle for visual feedback
3. ✅ Added `DMX_SERIAL.flush()` to ensure complete transmission
4. ✅ Enhanced debug output with RGB values and DMX addresses
5. ✅ `effectTargetChannel` already correct (only affects selected channel)

## Expected Result
- **Before**: LED MAX3485 flash sekali terus mati
- **After**: LED MAX3485 kedap-kedip terus selama effect jalan
- **Before**: Effect menyala di semua decoder
- **After**: Effect hanya di channel yang dipilih

## Next Steps
1. Upload code ke ESP32
2. Test dengan web interface
3. Verify LED MAX3485 blinks continuously
4. Verify lampu fisik nyala dan hanya channel yang dipilih
5. Jika masih belum work, check wiring hardware

## VPS Deployment
Untuk deploy ke VPS:
1. Ganti IP di code:
   ```cpp
   const char* MQTT_SERVER = "123.45.67.89";  // IP VPS Anda
   ```
2. Upload ulang ke ESP32
3. Done! Tidak perlu VPN karena pakai MQTT

---
**Status**: ✅ Code fixed, ready to test
**Date**: 2024-11-17
