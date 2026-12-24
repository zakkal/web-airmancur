# DMX Lamp Not Working - Troubleshooting

## Problem
Serial Monitor shows:
```
Effect 1 → Channel 1 | RGB=(0,255,42) | DMX=1-3
DMX Output [1-30]: Ch2=255 Ch3=85
```

✅ ESP32 connected to MQTT  
✅ DMX signal sending (LED blinks)  
✅ DMX values correct in Serial Monitor  
❌ **Physical lamp NOT lighting up**

## Diagnosis Steps

### Step 1: Test Simple Static Color

**Stop effect first, test basic color:**

```cmd
cd c:\projectwater\projectwater mqtt
test_dmx_simple.bat
```

Try each color:
1. **RED** (255,0,0)
2. **GREEN** (0,255,0)
3. **BLUE** (0,0,255)
4. **WHITE** (255,255,255)

**Check each:**
- Serial Monitor shows correct DMX values?
- LED MAX3485 blinks?
- **Physical lamp lights up?**

### Step 2: Check DMX Hardware Wiring

```
ESP32 MAX3485         XLR Cable          Decoder DMX
===========         ===========         ===========
GPIO 17 → DI
GPIO 21 → DE + RE (jumper together!)
GND     → GND    →  XLR Pin 1 (GND)  →  Decoder GND
         A      →  XLR Pin 3 (Data+) →  Decoder DMX+
         B      →  XLR Pin 2 (Data-) →  Decoder DMX-
5V      → VCC
```

**Critical Checks:**
- ✅ DE and RE pins **jumpered** (connected together to GPIO 21)
- ✅ XLR Pin 1 = GND (shield)
- ✅ XLR Pin 2 = Data- (DMX B)
- ✅ XLR Pin 3 = Data+ (DMX A)
- ✅ Cable not longer than 100 meters (DMX max without repeater)

**Common Mistakes:**
- ❌ XLR Pin 2/3 reversed (swap A/B cables)
- ❌ DE and RE not jumpered (MAX3485 stays in receive mode)
- ❌ GND not connected (no signal reference)
- ❌ Wrong XLR pins used

### Step 3: Check Decoder Settings

**Decoder DMX Address:**
- Decoder 1 should be set to DMX address **1**
- RGB lamp uses 3 channels: Ch1=Red, Ch2=Green, Ch3=Blue
- Check DIP switches or LCD menu on decoder

**Decoder Mode:**
- Mode should be **3-channel RGB** (not 4-channel RGBW, not 1-channel dimmer)
- Some decoders have mode selection (DMX, Auto, Sound) → Set to **DMX mode**

**Decoder Power:**
- Check decoder has power (LED indicator on?)
- Check output cable connected to lamp
- Try different lamp (test if lamp broken)

### Step 4: DMX Signal Quality

**Add DMX Terminator (120Ω resistor):**
```
If you have only 1 decoder (end of DMX chain):
- Solder 120Ω resistor between DMX A and B at decoder
- Or use commercial DMX terminator plug
```

**Check Cable:**
- Use proper **DMX cable** (not audio cable!)
- DMX cable has 120Ω impedance (controlled impedance twisted pair)
- Audio XLR cable can work for short distances (<10m) but not reliable

### Step 5: Test with DMX Tester (If Available)

**Option A: Use commercial DMX tester**
- Connect between ESP32 and decoder
- Verify DMX signal present

**Option B: Use second ESP32 as receiver**
- Flash second ESP32 with DMX receiver code
- Check if it receives data correctly

### Step 6: Swap Hardware Components

**Test different combinations:**
1. **Different lamp** → Check if original lamp broken
2. **Different decoder** → Check if decoder faulty
3. **Different cable** → Check if cable broken
4. **Different ESP32** → Check if MAX3485 damaged

## Quick Tests

### Test 1: DMX Signal Present?
**Expected:** LED MAX3485 **blinks continuously** when effect/color active

**If LED blinks:** ✅ DMX signal transmitting from ESP32  
**If LED doesn't blink:** ❌ Check ESP32 code, MAX3485 wiring

### Test 2: Decoder Receives Signal?
**Look at decoder:**
- Some decoders have **DMX signal indicator LED**
- LED should blink or stay on when receiving DMX
- **If no indicator:** Decoder might not receive signal → Check wiring

### Test 3: Manual Decoder Test
**Bypass ESP32:**
1. Use commercial DMX controller or software (QLC+, DMXControl)
2. Send DMX signal directly to decoder
3. If lamp works → ESP32 DMX signal issue
4. If lamp doesn't work → Decoder or lamp issue

## Common Issues & Fixes

### Issue 1: DMX A/B Reversed
**Symptom:** DMX sends but decoder doesn't respond

**Fix:** Swap XLR pins 2 and 3
```
Try: Pin 2=A, Pin 3=B
Or:  Pin 2=B, Pin 3=A
```

### Issue 2: No DMX Terminator
**Symptom:** Signal works at short distance, fails at long distance or with multiple decoders

**Fix:** Add 120Ω resistor between A and B at last decoder

### Issue 3: Wrong Decoder Address
**Symptom:** Other decoders work, this one doesn't

**Fix:** Set decoder DIP switches to address 1 (for Decoder 1)
```
Decoder 1 → Address 1 (channels 1-3)
Decoder 2 → Address 4 (channels 4-6)
... and so on
```

### Issue 4: Decoder in Wrong Mode
**Symptom:** Decoder receives signal (LED blinks) but lamp doesn't respond correctly

**Fix:** Check decoder mode selection:
- DMX mode (not Auto, not Sound)
- 3-channel mode (not 1-ch, not 4-ch RGBW)

### Issue 5: MAX3485 EN Pin Wrong
**Symptom:** LED doesn't blink, no DMX output

**Fix:** Check GPIO 21 connected to both DE and RE (jumpered together)

## Serial Monitor Debug

**Good output (DMX sending):**
```
Effect 1 → Channel 1 | RGB=(255,0,0) | DMX=1-3
DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0
```
✅ RGB values correct  
✅ DMX channels correct  
→ **Software working, check hardware**

**Bad output (no DMX):**
```
Effect 1 → Channel 1 | RGB=(255,0,0) | DMX=1-3
(no "DMX Output" line)
```
❌ DMX not sending  
→ **Check code, check MAX3485 wiring**

## Hardware Validation Checklist

```
□ ESP32 powered (USB or 5V)
□ MAX3485 powered (5V, GND connected)
□ GPIO 17 → MAX3485 DI
□ GPIO 21 → MAX3485 DE and RE (both!)
□ MAX3485 A → XLR Pin 3
□ MAX3485 B → XLR Pin 2
□ GND → XLR Pin 1
□ XLR cable connected to decoder DMX IN
□ Decoder has power (indicator LED on)
□ Decoder DMX address = 1
□ Decoder mode = DMX (not Auto/Sound)
□ Decoder mode = 3-channel RGB
□ Lamp connected to decoder output
□ Lamp works (test with different decoder if possible)
□ DMX terminator at last decoder (120Ω between A/B)
```

## Test Commands

### Send RED:
```cmd
mosquitto_pub -h 192.168.1.4 -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":255,\"g\":0,\"b\":0}"
```

### Send WHITE (full brightness):
```cmd
mosquitto_pub -h 192.168.1.4 -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":255,\"g\":255,\"b\":255}"
```

### Turn OFF:
```cmd
mosquitto_pub -h 192.168.1.4 -t "esp32/cmd/d1/alloff" -m "{}"
```

## Expected Behavior

**When you send RED (255,0,0):**
1. Serial Monitor: `DMX Output: Ch1=255 Ch2=0 Ch3=0`
2. LED MAX3485: Blinks continuously
3. Decoder: DMX indicator LED on/blink
4. **Lamp: Lights up RED**

**If steps 1-3 OK but step 4 fails:**
→ Problem is **after MAX3485** (cable, decoder, or lamp)

**If step 2 fails (LED doesn't blink):**
→ Problem is **ESP32 or MAX3485 wiring**

---

## Next Steps

1. ✅ Run `test_dmx_simple.bat` → Test basic colors
2. ✅ Check Serial Monitor → Verify DMX values
3. ✅ Check LED MAX3485 → Verify signal transmitting
4. ✅ Check decoder indicator → Verify signal received
5. ✅ Check wiring → Follow checklist above
6. ✅ Test with different lamp/decoder → Isolate faulty component

**Report back:**
- Which colors work? (RED/GREEN/BLUE/WHITE/none)
- Does LED MAX3485 blink?
- Does decoder have DMX indicator? (on/off/blink?)
- What decoder model are you using?

---

**Status**: Diagnostic guide ready, run test_dmx_simple.bat
**Date**: 2024-11-17
