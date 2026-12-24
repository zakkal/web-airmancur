# 🔧 DEBUG STANDALONE JAMBI ULTRASTABLE

## ❌ MASALAH: MAX3485 Tidak Nyambung ke Decoder

User report: "ko ga nyambung ke max 3485 ke decoder dah"

---

## 🎯 ROOT CAUSE ANALYSIS

Ada **3 kemungkinan** kenapa MAX3485 tidak nyambung:

### 1. **Hardware Issue** (Most Likely!)
- Wiring salah (A/B terbalik, loose connection)
- MAX3485 module rusak
- Decoder DIP switch salah setting
- Power supply tidak cukup

### 2. **Code Issue** (Less Likely)
- GPIO pins bentrok dengan fungsi lain
- DMX driver tidak install dengan benar
- Task overflow (terlalu banyak processing)

### 3. **ESP32 Compatibility** (Possible)
- ESP32 baru punya pin layout berbeda
- ESP32 baru butuh konfigurasi khusus

---

## 🔍 DIAGNOSTIC STEPS

### STEP 1: Test Simplified Code

Upload **DEBUG_VERSION.ino** (file baru yang saya buat).

**What it does:**
- Simple ON/OFF pattern (all channels)
- No DFPlayer (lebih simple)
- No button (lebih simple)
- Detailed Serial output

**Expected:**
```
[TEST] ALL CHANNELS ON (255)
Expected: All pumps should turn ON NOW!
========================================
Decoder LED blinking? (YES/NO): _____
Pumps responding? (YES/NO): _____
```

**If pumps turn ON/OFF:**
✅ Hardware OK!
✅ DMX working!
→ Problem ada di code ultra stable (terlalu complex)

**If pumps TIDAK respond:**
❌ Hardware problem!
→ Go to STEP 2

---

### STEP 2: Check Wiring (CRITICAL!)

#### ESP32 → MAX3485
```
ESP32 Pin       MAX3485 Pin
---------       -----------
GPIO 16    →    DI (Data In)
GPIO 17    →    RO (Receive Out)
5V         →    VCC
GND        →    GND
```

**Common mistakes:**
- DI dan RO terbalik
- VCC tidak connect (MAX3485 no power!)
- GND not shared (signal tidak stabil)

#### MAX3485 → Decoder
```
MAX3485        Decoder DMX IN
--------       --------------
A          →   A (atau +)
B          →   B (atau -)
GND        →   GND
```

**Common mistakes:**
- A dan B terbalik (most common!)
- Cable loose (signal loss)
- No GND connection (floating ground)

**SOLUTION:** Try swap A and B cables!

---

### STEP 3: Check DIP Switch

Decoder 1 MUST be set to **Address 1**:

```
Switch Number:  1  2  3  4  5  6  7  8  9  10
Position:      ON OFF OFF OFF OFF OFF OFF OFF OFF OFF
```

**How to verify:**
- Look at decoder DIP switch
- Only switch 1 should be UP (ON)
- All others should be DOWN (OFF)

**Common mistakes:**
- Forgot to set DIP switch (default address salah)
- Set wrong address (decoder reads wrong channels)

---

### STEP 4: Check Power Supply

**ESP32 needs:**
- Minimum: 500mA (0.5A)
- Recommended: 1A or higher
- Voltage: 5V stable

**Symptoms of power problem:**
- ESP32 restart loop (brown out)
- Decoder no LED (no signal power)
- Pumps jalan tapi unstable

**SOLUTION:**
- Use better USB cable (thick cable = less voltage drop)
- Use power adapter (not computer USB)
- Use external 5V power supply

---

### STEP 5: Measure Voltages (Advanced)

Use multimeter to check:

**At MAX3485:**
- VCC to GND: Should be ~5V
- A to B: Should show fluctuating voltage (DMX signal)

**If VCC = 0V:**
→ No power! Check ESP32 5V pin and wiring

**If A-B = 0V (not fluctuating):**
→ No DMX signal! Check GPIO 16 connection

---

## 🐛 CODE DEBUGGING

### Issue 1: GPIO Pin Conflict

**Symptom:** DMX driver installs OK but no output

**Cause:** GPIO 16/17 used by something else

**Debug:**
```cpp
void setupDMX() {
  Serial.println("Testing GPIO 16...");
  pinMode(16, OUTPUT);
  digitalWrite(16, HIGH);
  delay(1000);
  digitalWrite(16, LOW);
  Serial.println("Did LED on GPIO 16 flash? (test with LED)");
  
  // Then try DMX...
}
```

---

### Issue 2: Task Stack Overflow

**Symptom:** ESP32 reboot, Guru Meditation Error

**Cause:** DMX task + DFPlayer task + Show task = too much!

**Solution:** Increase task stack size:
```cpp
xTaskCreatePinnedToCore(
  dmxTaskFunction,
  "DMX_Task",
  8192,  // DOUBLED from 4096!
  NULL,
  1,
  &dmxTask,
  0
);
```

---

### Issue 3: Watchdog Timeout

**Symptom:** ESP32 reboot every few seconds

**Cause:** Loop takes too long, watchdog not fed

**Solution:** Already fixed with:
```cpp
yield();  // Feed watchdog
delay(15);  // Give time to other tasks
```

---

## 🔧 FIXES TO TRY

### Fix 1: Simplify Ultra Stable Code

**Problem:** Too much processing causing signal loss

**Solution:** Reduce from 10x repeat to 5x:
```cpp
// In dmxTaskFunction
for (int repeat = 0; repeat < 5; repeat++) {  // Changed from 10!
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  delayMicroseconds(500);  // Increased from 300!
}
```

---

### Fix 2: Disable DFPlayer Temporarily

**Problem:** DFPlayer + DMX conflict on UART

**Test:**
Comment out DFPlayer in ultra stable:
```cpp
void setup() {
  // ...
  setupDMX();
  delay(2000);
  // setupDFPlayer();  // COMMENTED OUT FOR TEST!
  // ...
}
```

If DMX works without DFPlayer → UART conflict!

**Solution:** Use different UART or SoftwareSerial

---

### Fix 3: Increase DMX Task Priority

**Problem:** Show update task stealing time from DMX task

**Solution:**
```cpp
xTaskCreatePinnedToCore(
  dmxTaskFunction,
  "DMX_Task",
  4096,
  NULL,
  2,  // INCREASED from 1! (higher = more priority)
  &dmxTask,
  0
);
```

---

## 📊 COMPARISON: Working vs Not Working

### ✅ KNOWN WORKING (Padang)
- Hardware: Same MAX3485, 2 decoders
- Code: standalone_fountain.ino
- Result: Works perfectly!

### ❌ NOT WORKING (Jambi)
- Hardware: Same MAX3485, NEW ESP32, 4 decoders
- Code: standalone_jambi_ultrastable.ino
- Result: No connection!

**Key Difference:** 
1. NEW ESP32 (possible hardware difference)
2. 4 decoders (more data = more load)
3. More complex code (DFPlayer + Button + Show)

---

## 🎓 UNDERSTANDING THE PROBLEM

### Why MAX3485 Might Not Connect:

**DMX is VERY timing-sensitive:**
- Must send 250kbps (250,000 bits per second)
- Break time must be exact (88-176 microseconds)
- Mark-after-break must be exact (8-16 microseconds)
- If timing off by even 10% → decoder tidak detect signal!

**Ultra Stable code might be TOO BUSY:**
- Sending DMX 10x per cycle
- Reading DFPlayer status
- Updating show state
- Checking button
- Printing Serial debug

**Result:** Timing drift → Decoder tidak receive signal properly!

---

## 💡 RECOMMENDED TESTING ORDER

### Test 1: DEBUG_VERSION.ino (NEW FILE!)
**Upload this first!**
- Simplest possible DMX test
- If this works → problem is in ultra stable complexity
- If this FAILS → problem is hardware

### Test 2: test_dmx_connection.ino (EXISTING FILE!)
- Tests channels 1-30 individually
- If this works → problem is in show data
- If this FAILS → problem is hardware

### Test 3: standalone_jambi.ino (EXISTING FILE!)
- Original stable version (17 min)
- If this works → problem is in ultra stable modifications
- If this FAILS → all code has problem

---

## 📸 DIAGNOSTIC PHOTOS NEEDED

If still not working, take photos of:

1. **ESP32 → MAX3485 wiring**
   - Close-up showing GPIO 16, 17, VCC, GND

2. **MAX3485 module**
   - Both sides (front and back)
   - Show all pin labels

3. **MAX3485 → Decoder wiring**
   - Show A, B, GND connections
   - Show cable routing

4. **Decoder DIP switch**
   - Close-up showing which switches ON/OFF

5. **Serial Monitor output**
   - Screenshot showing DMX status messages

6. **Power connections**
   - Show ESP32 USB cable or power adapter

---

## ✅ SUCCESS CHECKLIST

After fixing, you should see:

- [ ] Serial Monitor shows "DMX Ready"
- [ ] Serial Monitor shows packets sending (count increasing)
- [ ] Decoder LED indicator nyala/kedip (flashing)
- [ ] Pump responds to channel commands
- [ ] Pattern plays smoothly (no jerky movement)
- [ ] No ESP32 reboot (stable for 5+ minutes)

---

## 🆘 IF STILL NOT WORKING

Report back with:

1. **Which test code did you try?**
   - DEBUG_VERSION.ino
   - test_dmx_connection.ino
   - standalone_jambi_ultrastable.ino

2. **Serial Monitor output**
   - Copy/paste or screenshot

3. **Decoder behavior**
   - LED nyala? (YES/NO)
   - LED kedip? (YES/NO)
   - Pump nyala? (YES/NO)

4. **Wiring double-check**
   - Photo of connections
   - Confirm A/B not swapped

5. **DIP switch setting**
   - Photo of DIP switch
   - Confirm Address 1 (switch 1 ON, rest OFF)

---

## 🔥 QUICK FIX ATTEMPTS

Try these in order:

### Quick Fix 1: Swap A and B
```
Disconnect A and B from decoder
Swap them (A→B, B→A)
Test again
```

### Quick Fix 2: Use Padang ESP32
```
Take working ESP32 from Padang
Test with Jambi code
If works → Jambi ESP32 defective!
```

### Quick Fix 3: Use Padang Code
```
Upload Padang working code to Jambi ESP32
If works → Code problem!
If fails → ESP32 problem!
```

---

**UPLOAD DEBUG_VERSION.ino NOW!**

Kasih tahu hasil test:
- ✅ "Pumps nyala ON/OFF tiap 3 detik!"
- ❌ "LED decoder tidak nyala, no signal"
- ❌ "LED nyala tapi pump tidak respond"
