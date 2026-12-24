# 🔧 DEBUG GUIDE - MAX3485 CONNECTION TEST

## 🎯 WHAT IS THIS?

Code untuk **test apakah MAX3485 nyambung ke decoder atau tidak**.

Masalah: "ko ga nyambung ke max 3485 ke decoder dah"

---

## 📝 WHAT THIS TEST DOES

Test code ini akan:
1. ✅ Send DMX signal dari ESP32 → MAX3485
2. ✅ Test channel 1-30 satu per satu
3. ✅ Each channel ON (255) selama 2 detik
4. ✅ Detailed Serial Monitor output
5. ✅ Loop forever (channel 1 → 30 → 1 → 30...)

**Expected:** Decoder pump nyala satu per satu setiap 2 detik

---

## 🚀 HOW TO USE

### 1. Upload Code
```
1. Open: test_dmx_connection.ino
2. Board: ESP32 Dev Module
3. Upload Speed: 115200
4. Upload!
```

### 2. Open Serial Monitor
```
Baud: 115200
```

### 3. Watch Output
```
[DMX] Packets sent: 123 | Current channel: 5 | Value: 255

========================================
[TEST] Channel 5 = 255 (ON)
========================================
DMX Address: 5
Expected: Decoder pump 5 should turn ON
Check decoder:
  1. LED indicator nyala/kedip?
  2. Pump nyala?
========================================
```

---

## 🔌 WIRING TO CHECK

### ESP32 → MAX3485
```
ESP32 GPIO 16  →  MAX3485 DI  (Data In)
ESP32 GPIO 17  →  MAX3485 RO  (Receive Out)
ESP32 5V       →  MAX3485 VCC
ESP32 GND      →  MAX3485 GND
```

### MAX3485 → Decoder
```
MAX3485 A    →  Decoder DMX IN (A)
MAX3485 B    →  Decoder DMX IN (B)
MAX3485 GND  →  Decoder GND
```

**IMPORTANT:** 
- A must connect to A
- B must connect to B
- Jangan terbalik!

---

## ✅ EXPECTED RESULTS

### If Working:
1. ✅ Serial Monitor shows channel changing every 2s
2. ✅ Decoder LED indicator nyala/kedip (shows signal received)
3. ✅ Pump nyala satu per satu (channel 1, 2, 3... 30)
4. ✅ Pattern repeats (1→30→1→30...)

### If NOT Working:
1. ❌ Decoder LED not blinking (no signal)
2. ❌ Pump tidak nyala sama sekali
3. ❌ Serial Monitor shows packets sent but no physical response

---

## 🐛 TROUBLESHOOTING

### Problem 1: Decoder LED Tidak Nyala/Kedip
**Diagnosis:** No DMX signal reaching decoder

**Check:**
- [ ] MAX3485 power (VCC, GND)
- [ ] A/B cables connected?
- [ ] A/B cables terbalik? (swap them!)
- [ ] Decoder power ON?
- [ ] Decoder DIP switch correct? (Address 1)

**Fix:**
1. Check all wiring
2. Swap A and B cables (try reversed)
3. Measure voltage at MAX3485 (should be ~5V on VCC)
4. Try different decoder if available

---

### Problem 2: Serial Monitor Shows Error
**Error:** `[ERROR] DMX driver install failed!`

**Diagnosis:** esp_dmx library not installed

**Fix:**
1. Arduino IDE → Sketch → Include Library → Manage Libraries
2. Search: "esp_dmx"
3. Install: "ESP-IDF DMX" by Mitch Weisbrod
4. Upload ulang

---

### Problem 3: Decoder LED Nyala tapi Pump Tidak Jalan
**Diagnosis:** Signal received but address salah

**Check:**
- [ ] DIP switch decoder set to Address 1?
- [ ] Decoder configured correctly?
- [ ] Pump power supply OK?

**Fix:**
1. Set decoder DIP switch:
   ```
   Switch 1: ON
   Switch 2-10: OFF
   = Address 1
   ```
2. Check pump power (12V/24V depending on decoder)
3. Test pump manually (if possible)

---

### Problem 4: ESP32 Reboot Loop
**Error:** ESP32 terus restart

**Diagnosis:** Power issue or watchdog timeout

**Fix:**
1. Use better power supply (2A minimum)
2. Add delay in code (already added yield())
3. Check USB cable quality

---

## 📊 UNDERSTANDING SERIAL OUTPUT

### Good Output:
```
[DMX] ✅ Ready!
[DMX] Packets sent: 500 | Current channel: 10 | Value: 255
[TEST] Channel 10 = 255 (ON)
```
Means: DMX working, sending data continuously

### Bad Output:
```
[ERROR] DMX driver install failed!
```
Means: Library problem, reinstall esp_dmx

---

## 🔍 DIAGNOSTIC STEPS

### Step 1: Verify ESP32 Sending Signal
1. Upload test code
2. Open Serial Monitor
3. Check: "DMX ✅ Ready!" appears?
   - YES → Go to Step 2
   - NO → Check library installation

### Step 2: Verify MAX3485 Receiving Signal
1. Check GPIO 16 wiring (ESP32 → MAX3485 DI)
2. Measure voltage:
   - MAX3485 VCC: should be ~5V
   - MAX3485 A/B: should fluctuate (DMX signal)

### Step 3: Verify Decoder Receiving Signal
1. Check MAX3485 → Decoder wiring (A, B, GND)
2. Look at decoder LED:
   - Blinking/lit? → Signal received! Go to Step 4
   - Dark? → No signal, check wiring

### Step 4: Verify Decoder Address
1. Check DIP switch:
   ```
   For Address 1: [1] ON, [2-10] OFF
   ```
2. Power cycle decoder after changing DIP

### Step 5: Verify Pump Response
1. If LED lit but pump tidak jalan:
   - Check pump power supply
   - Try different channel
   - Check decoder output connections

---

## 🎓 UNDERSTANDING DMX

DMX is **serial communication**:
- **512 channels** (1-512)
- Each channel value: **0-255** (0=OFF, 255=FULL)
- **Data rate:** 250 kbps
- **Hardware:** RS-485 (A/B differential signal)

**MAX3485** converts:
- ESP32 UART (GPIO 16) → RS-485 (A/B)

**Decoder** receives:
- RS-485 (A/B) → reads channel by address
- Address 1 reads channel 1-30
- Address 31 reads channel 31-60
- etc.

---

## 📞 NEXT STEPS

### If Test SUCCESS (Pump Nyala):
1. ✅ MAX3485 works!
2. ✅ Wiring correct!
3. ✅ Ready for full choreography!
4. → Upload `standalone_jambi_ultrastable.ino`

### If Test FAIL (Pump Tidak Nyala):
1. ❌ Hardware problem
2. Take photo of:
   - ESP32 → MAX3485 wiring
   - MAX3485 → Decoder wiring
   - Decoder DIP switch settings
3. Send to me with error description
4. I will help diagnose!

---

## 📸 PHOTOS TO TAKE IF FAIL

1. **ESP32 → MAX3485 wiring**
   - Show GPIO 16, 17, VCC, GND connections

2. **MAX3485 module**
   - Close-up showing all pins and connections

3. **MAX3485 → Decoder wiring**
   - Show A, B, GND connections

4. **Decoder DIP switch**
   - Show switch positions (which ON, which OFF)

5. **Serial Monitor**
   - Screenshot of output

---

**UPLOAD TEST CODE SEKARANG!** 🔧

File: `test_dmx_connection.ino`

Kasih tahu hasilnya:
- ✅ "Pump nyala satu-satu tiap 2 detik!"
- ❌ "Decoder LED tidak nyala, tidak ada signal"
- ❌ "LED nyala tapi pump tidak jalan"
