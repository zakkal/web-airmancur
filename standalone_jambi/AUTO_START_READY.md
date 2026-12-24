# AUTO-START READY - JAMBI STANDALONE

## STATUS: ✅ AUTO-START ALREADY IMPLEMENTED

Auto-start sudah ada di code dengan features:

### Auto-Start Features
1. **5 Second Countdown** - Delay 5 detik setelah boot
2. **Automatic Show 1 Launch** - Langsung start Show 1 setelah countdown
3. **Cancellable** - Bisa cancel dengan press 's' during countdown

### Code Location
File: `standalone_jambi.ino`
Lines: 85-97 in `setup()` function

```cpp
// AUTO-START SHOW 1
delay(1000);
Serial.println("[AUTO-START] Starting Show 1 in 5 seconds...");
Serial.println("[AUTO-START] Press 's' to cancel\n");
delay(5000);  // 5 seconds delay (not 3)

// Check if user pressed 's' to cancel
if (Serial.available()) {
  char c = Serial.read();
  if (c == 's' || c == 'S') {
    Serial.println("[AUTO-START] Cancelled by user\n");
    while (Serial.available()) Serial.read();
  } else {
    startShow1();
  }
} else {
  startShow1();
}
```

---

## CURRENT PROBLEM

**Decoder disconnects in the middle of choreography** - NOT an auto-start issue!

### Symptoms
- ESP32 boots OK
- DMX connects OK  
- Show 1 starts playing
- **After several minutes**: Decoder loses connection
- Root cause: 5093 steps overwhelming ESP32 → watchdog timeout

### Current Protections in Code
1. ✅ Max 5 steps per loop (line 162 in `updateShow1()`)
2. ✅ `yield()` in main loop (line 123) to feed watchdog
3. ✅ 50ms delay after processing steps (line 180)
4. ✅ 10ms delay between steps within loop (line 177)
5. ✅ DMX task on Core 0 with proper timing

---

## UPLOAD INSTRUCTIONS

### Hardware Requirement
Hold **BOOT button** when "Connecting....." appears (ESP32 won't auto-enter boot mode)

### Arduino IDE Settings
- Board: ESP32 Dev Module
- **Upload Speed: 115200** (NOT 921600 - file is 622KB)
- Port: COM7

### Upload Process
1. Click Upload in Arduino IDE
2. Wait for "Connecting....."
3. **HOLD BOOT button** on ESP32
4. Release when "Writing at..." appears
5. Wait 30-60 seconds for upload

### Expected Serial Output After Upload
```
========================================
STANDALONE JAMBI FOUNTAIN - RAME VERSION
========================================

Setting up DMX...
  TX: GPIO 16
OK DMX Ready

Setting up DFPlayer...
  RX: GPIO 26, TX: GPIO 25
OK DFPlayer Ready

========================================
READY!
Commands:
  1 = Show 1 (001.mp3, 17:09)
  s = Stop
  BUTTON = Start/Stop Show 1
========================================

[INIT] Waiting for all decoders to stabilize...
[INIT] All decoders ready

[AUTO-START] Starting Show 1 in 5 seconds...
[AUTO-START] Press 's' to cancel

STARTING SHOW 1 - RAME VERSION
Duration: 17:09 (1029 seconds)

Music: 001.mp3 (17:09)
```

---

## TESTING REQUIRED

User needs to test with FULL 17-minute show to verify decoder stability.

### What to Watch For
1. ✅ Auto-start works (5 second countdown)
2. ✅ Audio plays (001.mp3)
3. ✅ Choreography starts at second 10
4. ✅ Mirroring works (Dec1=Dec3, Dec2=Dec4)
5. ❓ **No disconnect during full show** - THIS IS THE KEY TEST

### If Still Disconnects
May need to:
- Reduce steps per loop from 5 to 3
- Increase delay from 50ms to 100ms
- Add more `yield()` calls
- Split choreography data into smaller chunks

---

## DECODER CONFIGURATION

Already confirmed working:
```
DIP Switch Settings:
- Decoder 1: Address 1 (switch 1 ON)
- Decoder 2: Address 31 (switches 1,2,3,4,5 ON)
- Decoder 3: Address 61 (switches 1,3,4,5,6 ON, switch 2 OFF)
- Decoder 4: Address 91 (switches 1,2,4,5,7 ON)

DMX Chain: ESP32 → Dec1 → Dec2 → Dec3 → Dec4
Terminator: ON only on Decoder 4
```

---

## NEXT STEPS

1. **Upload code** to ESP32 (hold BOOT button, 115200 baud)
2. **Watch serial monitor** to verify auto-start countdown
3. **Let it run full 17 minutes** to test stability
4. **Report if disconnect happens** and at what minute/second

Code is ready. Auto-start is already implemented. Main issue is decoder stability during long choreography playback.
