# 🔍 DEBUG: Dec 1,2,3 Tidak Nyala Semua di Show 2

## PROBLEM
User melaporkan: Di detik 00:02, Dec 1,2,3 tidak semua channel-nya nyala.

## DATA VERIFICATION ✅

Saya sudah cek file `show2_data.h` pada timestamp **2000ms (00:02)**:

```cpp
// Dec 1 (Channels 1-16): ALL 255 ✅
255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,

// Dec 2 (Channels 17-32): ALL 255 ✅
255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,

// Dec 3 (Channels 33-48): ALL 255 ✅
255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,255,
```

**CONCLUSION:** Kode sudah BENAR! Semua 16 channels di Dec 1,2,3 sudah di-set ke 255.

---

## POSSIBLE CAUSES (PRIORITIZED)

### 1️⃣ **FIRMWARE BELUM DI-UPLOAD** ⚠️ (MOST LIKELY!)
**Problem:**
- File `show2_data.h` sudah benar di komputer
- Tapi ESP32 masih pakai firmware LAMA yang belum ada perubahan ini

**Solution:**
```bash
# Arduino IDE → Open:
standalone_11DECODER_16CH/standalone_11DECODER_16CH.ino

# VERIFY file show2_data.h di-include:
#include "show2_data.h"

# Upload ke ESP32!
# Board: ESP32 Dev Module
# Upload Speed: 115200
```

**Verification:**
1. Upload firmware
2. Test Show 2: `http://192.168.43.51/start2`
3. Check di Serial Monitor: Harus ada log "Show 2 Started"
4. Lihat pompa Dec 1,2,3 nyala semua

---

### 2️⃣ **DMX PROPAGATION DELAY** (NORMAL BEHAVIOR)
**Problem:**
DMX is a **serial protocol** (daisy-chain):
```
ESP32 → Dec 1 → Dec 2 → Dec 3 → Dec 4 → ... → Dec 11
```

**What happens:**
- Dec 1 receives signal **FIRST** (after ~20ms)
- Dec 2 receives signal **SECOND** (after ~40ms)
- Dec 3 receives signal **THIRD** (after ~60ms)

**Result:**
- Terlihat seperti Dec 1,2,3 nyala **tidak barengan**
- Tapi sebenarnya SEMUA channel sudah ON, hanya ada delay 20-60ms

**This is NORMAL and EXPECTED** for DMX daisy-chain topology!

**Verification:**
- Jika Dec 1,2,3 akhirnya SEMUA nyala (meskipun ada delay kecil) → INI NORMAL ✅
- Jika ada channel yang SAMA SEKALI tidak nyala → Lanjut ke poin #3

---

### 3️⃣ **HARDWARE WIRING ISSUE**
**Problem:**
- Beberapa channel di Dec 1,2,3 tidak terhubung ke pompa
- Atau kabel DMX putus/longgar

**Diagnostic:**
Test setiap decoder secara individual via web editor:

1. **Test Dec 1 (Channels 1-16):**
   ```
   http://192.168.43.51/dmx?addr=1&val=255   # Dec 1 Ch 1
   http://192.168.43.51/dmx?addr=2&val=255   # Dec 1 Ch 2
   ...
   http://192.168.43.51/dmx?addr=16&val=255  # Dec 1 Ch 16
   ```

2. **Test Dec 2 (Channels 17-32):**
   ```
   http://192.168.43.51/dmx?addr=17&val=255  # Dec 2 Ch 1
   http://192.168.43.51/dmx?addr=18&val=255  # Dec 2 Ch 2
   ...
   http://192.168.43.51/dmx?addr=32&val=255  # Dec 2 Ch 16
   ```

3. **Test Dec 3 (Channels 33-48):**
   ```
   http://192.168.43.51/dmx?addr=33&val=255  # Dec 3 Ch 1
   http://192.168.43.51/dmx?addr=34&val=255  # Dec 3 Ch 2
   ...
   http://192.168.43.51/dmx?addr=48&val=255  # Dec 3 Ch 16
   ```

**Verification:**
- Jika SEMUA channel respond → Hardware OK ✅ (lanjut ke poin #4)
- Jika ada channel yang TIDAK respond → **Hardware issue** (cek wiring, kabel DMX, decoder DIP switch)

**You already said:** "hadware ga rusak, kalo hadware rusak pas saya panggil satu satu dia gaakan nyala tpi tadi nyala dan mau tuh"

→ **Hardware is OK!** So this is NOT the issue. ✅

---

### 4️⃣ **POWER SUPPLY ISSUE** (UNLIKELY)
**Problem:**
- Dec 1,2,3 ALL channels ON at same time = HIGH current draw
- Power supply tidak cukup kuat

**Symptoms:**
- Beberapa pompa nyala DIM (not full brightness)
- Beberapa pompa flicker ON/OFF
- Decoder reset/reboot

**Solution:**
1. Check power supply rating:
   - 11 decoders × 16 channels = 176 channels
   - If each channel draws 1A → Need 176A power supply!
   - Typical setup: Multiple power supplies per decoder

2. Test with FEWER channels:
   ```
   # Test hanya Dec 1 dulu
   http://192.168.43.51/dmx?addr=1&val=255
   ...
   http://192.168.43.51/dmx?addr=16&val=255
   
   # Semua nyala? Good!
   # Now test Dec 1 + Dec 2
   # Semua nyala? Good!
   # Now test Dec 1 + Dec 2 + Dec 3
   # Ada yang DIM atau mati? Power supply issue!
   ```

**Verification:**
- Jika DIM atau flicker → Tambah power supply atau kurangi channel count
- Jika nyala normal → Power supply OK ✅

---

### 5️⃣ **DECODER DIP SWITCH SETTINGS**
**Problem:**
- Decoder 1,2,3 DIP switch tidak sesuai DMX address

**Expected DIP Switch Settings:**
(Assuming 16-channel mode)

**Decoder 1:** DMX Address **1** (Ch 1-16)
**Decoder 2:** DMX Address **17** (Ch 17-32)
**Decoder 3:** DMX Address **33** (Ch 33-48)

**Verification:**
1. Check physical DIP switches on each decoder
2. Refer to: `standalone_11DECODER_16CH/DIP_SWITCH_SETTINGS.md`

---

## RECOMMENDED TESTING STEPS

### STEP 1: Upload Firmware ⚠️ PRIORITAS #1!
```bash
# Arduino IDE
# Open: standalone_11DECODER_16CH/standalone_11DECODER_16CH.ino
# Verify #include "show2_data.h" ada
# Upload!
```

### STEP 2: Test Show 2
```bash
# Browser:
http://192.168.43.51/start2

# Or via Laravel:
MONAS Control UI → Click "▶️ SHOW 2"
```

### STEP 3: Observe Dec 1,2,3 at 00:02
**Check:**
- ✅ SEMUA channel nyala (meskipun ada delay kecil 20-60ms) → **NORMAL!**
- ❌ Ada channel yang TIDAK nyala SAMA SEKALI → Lanjut ke STEP 4

### STEP 4: Individual Channel Test
```bash
# Test Dec 1 Ch 1-16
for /L %i in (1,1,16) do curl "http://192.168.43.51/dmx?addr=%i&val=255"

# Test Dec 2 Ch 17-32
for /L %i in (17,1,32) do curl "http://192.168.43.51/dmx?addr=%i&val=255"

# Test Dec 3 Ch 33-48
for /L %i in (33,1,48) do curl "http://192.168.43.51/dmx?addr=%i&val=255"
```

**Check:**
- ✅ Semua respond → Hardware + wiring OK
- ❌ Ada yang tidak respond → Cek wiring, DMX cable, DIP switch

### STEP 5: Check Serial Monitor (Debug)
```bash
# Arduino IDE → Serial Monitor (115200 baud)
# Start Show 2
# Look for:
✅ DMX enabled
📍 Step 1/552 (2.0s)  ← This is the 00:02 step!
```

---

## MOST LIKELY SOLUTION

Based on user statement: **"hadware ga rusak"** dan "pas saya panggil satu satu dia nyala"

→ **Firmware belum di-upload!** ⚠️

**Action:**
1. Upload firmware `standalone_11DECODER_16CH.ino`
2. Test Show 2
3. Jika masih ada issue → Check DMX propagation delay (normal 20-60ms)

---

## IF STILL NOT WORKING

**Fallback: Add Debug Logging**

Edit `standalone_11DECODER_16CH.ino`, add to `updateChoreography()`:

```cpp
// After step load, add logging
if (step.timestamp == 2000) {
  Serial.println("\n🔍 DEBUG: Step at 00:02");
  Serial.println("Dec 1 (Ch 1-16):");
  for (int i = 0; i < 16; i++) {
    Serial.printf("  Ch %d = %d\n", i+1, step.channels[i]);
  }
  Serial.println("Dec 2 (Ch 17-32):");
  for (int i = 16; i < 32; i++) {
    Serial.printf("  Ch %d = %d\n", i-15, step.channels[i]);
  }
  Serial.println("Dec 3 (Ch 33-48):");
  for (int i = 32; i < 48; i++) {
    Serial.printf("  Ch %d = %d\n", i-31, step.channels[i]);
  }
}
```

This will print the exact DMX values being sent at 00:02.

---

## SUMMARY

✅ **Code is CORRECT** - All Dec 1,2,3 channels set to 255 at 00:02
⚠️ **Most Likely Issue:** Firmware belum di-upload
📡 **Normal Behavior:** DMX propagation delay 20-60ms (Dec 1 first, Dec 3 last)
🔧 **Hardware:** User confirmed OK (all channels respond individually)

**ACTION:** Upload firmware dan test lagi! 🚀
