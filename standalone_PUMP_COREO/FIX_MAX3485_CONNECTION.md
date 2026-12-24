# ❌ FIX: MAX3485 Not Connecting to Decoder

## 🔍 PROBLEM
Pump choreography firmware uploaded, tapi MAX3485 tidak connect ke decoder.

---

## ✅ SOLUTION: Try 2 Versions

### VERSION 1: **NO DE PIN** (Recommended First!)
**File**: `standalone_PUMP_COREO_NO_DE.ino`

**Why**: RGB firmware yang sudah kerja TIDAK pakai DE pin. Kalau RGB kerja, pump harusnya juga kerja dengan config yang sama!

**Config**:
- TX: GPIO 16
- RX: GPIO 17  
- DE: -1 (not used)
- Same as RGB firmware ✅

**Upload Steps**:
1. Open `standalone_PUMP_COREO_NO_DE.ino`
2. Board: ESP32S3 Dev Module, Port: COM5
3. Upload
4. Test: `http://192.168.43.51/`

---

### VERSION 2: **WITH DE PIN** (If Version 1 Fails)
**File**: `standalone_PUMP_COREO.ino`

**Why**: Some MAX3485 modules need explicit DE/RE pin control.

**Config**:
- TX: GPIO 16
- RX: GPIO 17
- DE: GPIO 18 (requires hardware connection!)
- Triple dmx_set_pin call

**Hardware Required**:
```
ESP32 GPIO 18  →  MAX3485 DE/RE pins (jumpered together)
```

---

## 🔧 DEBUGGING CHECKLIST

### 1. ✅ Confirm RGB Firmware Works
Sebelum debug pump, pastikan RGB firmware masih jalan:
```
File: standalone_9decoder_3SHOWS_RGB.ino
Test: RGB LEDs should work with 3-group color choreography
```

Kalau RGB kerja = MAX3485 connection OK!  
Kalau RGB juga tidak kerja = Hardware problem!

### 2. 🔌 Check Physical Connections

#### Minimum Wiring (NO DE):
```
ESP32-S3          MAX3485
========          =======
GPIO 16 (TX)  →   DI (pin 4)
GPIO 17 (RX)  ←   RO (pin 1)
3.3V          →   VCC (pin 8)
GND           →   GND (pin 5)

MAX3485           DMX Decoder
=======           ===========
A (pin 6)     →   DMX+ (A)
B (pin 7)     →   DMX- (B)
```

#### If Using DE Pin:
```
ESP32 GPIO 18  →  MAX3485 DE (pin 2)
                  MAX3485 RE (pin 3)
                  (jumper DE & RE together!)
```

### 3. 🔍 Check Decoder Settings

#### A. Decoder Power
- ✅ Decoder powered ON (12V/24V)
- ✅ Decoder LED indicators ON

#### B. Decoder Address
Decoder harus set address 1-30, 31-60, 61-90, etc.
```
Decoder 1: Ch 1-30    (address 1)
Decoder 2: Ch 31-60   (address 31)
Decoder 3: Ch 61-90   (address 61)
...
Decoder 9: Ch 241-270 (address 241)
```

Check via DIP switches di decoder!

#### C. DMX Termination
Kalau pakai 9 decoder dan yang terakhir tidak respond:
```
- Pasang 120Ω termination resistor di decoder terakhir
- Between A and B terminals
```

### 4. 📊 Serial Monitor Debug

#### Expected Output (Working):
```
========================================
💧 PUMP CHOREOGRAPHY SYSTEM
========================================
📡 DMX init...
  TX: GPIO 16
  RX: GPIO 17
  DE: -1 (not used, like RGB firmware)
✅ DMX on DMX_NUM_1 (NO DE pin)!
✅ DMX task Core 0
🎵 DFPlayer...
✅ WiFi OK!
📍 IP: 192.168.43.51
========================================
🚀 READY!
========================================

[Click START SHOW on web]

BUILD UP: Ch 1 ON
BUILD UP: Ch 2 ON
BUILD UP: Ch 3 ON
...
```

#### If DMX Init Fails:
```
❌ DMX failed!
[LED blinks rapidly]
```
**Solution**: 
- Re-upload firmware
- Check board settings
- Try different USB cable

### 5. 🧪 Test with Multimeter

#### A. Check DMX Signal
```bash
1. Set multimeter to DC voltage
2. Measure between MAX3485 A and B terminals
3. Start show from web
4. Should see voltage changing (1-5V differential)
5. If voltage is 0V or not changing = DMX not transmitting
```

#### B. Check Power Rails
```bash
ESP32 3.3V pin: Should read 3.2-3.4V
MAX3485 VCC: Should read 3.2-3.4V
GND continuity: ESP32 GND ↔ MAX3485 GND ↔ Decoder GND
```

### 6. 🔄 Swap DMX A/B

Kalau decoder tidak respond sama sekali:
```
Try swapping:
  A ↔ B
  
Some decoders have reversed polarity!
```

---

## 🎯 QUICK TEST PROCEDURE

### Step 1: Upload NO-DE Version
```bash
1. Open: standalone_PUMP_COREO_NO_DE.ino
2. Upload to ESP32
3. Open Serial Monitor (115200 baud)
4. Check: "✅ DMX on DMX_NUM_1"
```

### Step 2: Test Web Interface
```bash
1. Open browser: http://192.168.43.51/
2. Click "▶️ START SHOW"
3. Watch Serial Monitor for "BUILD UP: Ch 1 ON"
```

### Step 3: Visual Check
```bash
Watch decoders/pumps:
- Ch 1 should turn ON first
- Then Ch 2, Ch 3, ... sequentially
- Each channel stays ON (builds up!)
```

### Step 4: If Still Not Working
```bash
1. Upload RGB firmware again
2. Test RGB - does it work?
3. If RGB works = Pump code issue
4. If RGB also fails = Hardware issue
```

---

## 🆘 STILL NOT WORKING?

### Compare Working vs Not Working

#### If RGB Works But Pump Doesn't:
```
Problem: Code difference
Solution: 
1. Compare DMX initialization code
2. Check dmxData array writes
3. Verify channel numbers (1-270)
```

#### If Both RGB and Pump Don't Work:
```
Problem: Hardware
Solution:
1. Check wiring with multimeter
2. Test MAX3485 module with simple test
3. Verify decoder power and address
4. Check DMX cable quality
```

#### If Only Some Channels Work:
```
Problem: Decoder addressing or termination
Solution:
1. Check decoder DIP switch addresses
2. Add 120Ω terminator to last decoder
3. Check DMX cable length (max ~300m)
```

---

## 📝 SUMMARY

**TRY FIRST**: `standalone_PUMP_COREO_NO_DE.ino` (matches RGB config)

**IF THAT FAILS**: `standalone_PUMP_COREO.ino` (with DE pin + wire GPIO 18)

**VERIFY**: RGB firmware still works to confirm hardware is OK

**DEBUG**: Use Serial Monitor + multimeter to trace signal flow

---

## ✅ SUCCESS CHECKLIST

- [ ] Uploaded firmware (NO-DE version first)
- [ ] Serial Monitor shows "✅ DMX on DMX_NUM_1"
- [ ] Web interface loads at 192.168.43.51
- [ ] Clicked "START SHOW" button
- [ ] Serial shows "BUILD UP: Ch 1 ON"
- [ ] Ch 1 pump/decoder turns ON
- [ ] Ch 2, 3, 4... follow sequentially
- [ ] All channels build up to 270
- [ ] Pattern repeats continuously

**When all checked = WORKING! 🎉**
