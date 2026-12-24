# DMX SIGNAL LOSS TROUBLESHOOTING

## ❌ PROBLEM: Sinyal DMX Ilang Sendiri

Decoder connect sebentar, terus disconnect/ilang sendiri.

---

## 🔍 ROOT CAUSES (Hardware!)

### 1. **NO TERMINATOR** (Paling Sering!)
```
Symptom: Sinyal kadang OK, kadang ilang-ilangan
Cause: Signal reflection tanpa terminator
Fix: Pasang terminator 120Ω di decoder terakhir!
```

### 2. **KABEL TERLALU PANJANG**
```
Symptom: Decoder terjauh sering disconnect
Cause: Signal attenuation over distance
Fix: Maksimal 100m, gunakan twisted pair
```

### 3. **POWER SUPPLY LEMAH**
```
Symptom: Semua decoder mati random
Cause: Voltage drop, insufficient ampere
Fix: 5V 3A minimum, atau power terpisah per decoder
```

### 4. **KONEKSI LONGGAR**
```
Symptom: Sinyal ilang kalau kabel digerakkan
Cause: Bad solder, loose connector
Fix: Re-solder, kencangkan connector
```

### 5. **INTERFERENCE**
```
Symptom: Sinyal corrupt, channel acak nyala
Cause: EMI dari motor/power supply
Fix: Gunakan shielded cable, jauhkan dari noise source
```

---

## ✅ HARDWARE CHECKLIST

### Step 1: CEK TERMINATOR ⭐ (PENTING!)
```
Location: Decoder 4 (decoder TERAKHIR)

Option A - Built-in switch:
- Set DIP switch "Terminator" ke ON

Option B - External resistor:
- Pasang resistor 120Ω antara DMX+ dan DMX-
- Di port DMX OUT decoder terakhir

TEST: Kalau terminator OK, sinyal jadi STABIL!
```

### Step 2: CEK WIRING
```
Chain: ESP32 → Dec1 → Dec2 → Dec3 → Dec4

BENAR:
ESP32 TX → MAX3485 DI
MAX3485 A → DMX+ Dec1
MAX3485 B → DMX- Dec1
Dec1 OUT → Dec2 IN
Dec2 OUT → Dec3 IN
Dec3 OUT → Dec4 IN
Terminator ON di Dec4

SALAH:
❌ DMX+ dan DMX- terbalik
❌ Terminator di decoder tengah
❌ GND tidak common
```

### Step 3: CEK POWER
```
Measure voltage AT EACH DECODER:
- Decoder 1: Harus 5V ± 0.2V
- Decoder 2: Harus 5V ± 0.2V
- Decoder 3: Harus 5V ± 0.2V
- Decoder 4: Harus 5V ± 0.2V

Kalau < 4.8V: Power supply lemah!

Fix:
- Gunakan PSU 5V 5A (bukan 3A)
- ATAU: Power terpisah per 2 decoder
```

### Step 4: CEK KABEL
```
DMX Cable Requirements:
✓ Twisted pair (Cat5/Cat6 OK)
✓ Maksimal 100 meter
✓ Shielded lebih bagus
✓ Tidak ada sambungan di tengah

TEST: Pakai kabel pendek dulu (2-5m)
Kalau OK dengan kabel pendek = kabel panjang jelek!
```

### Step 5: CEK MAX3485
```
ESP32 Connections:
- GPIO16 (TX) → MAX3485 DI
- GPIO17 (RX) → MAX3485 RO
- MAX3485 DE + RE → 3.3V (always transmit)
- MAX3485 VCC → 5V (BUKAN 3.3V!)
- MAX3485 GND → ESP32 GND
- MAX3485 A → DMX+
- MAX3485 B → DMX-

Common mistakes:
❌ DE/RE tidak connect (floating!)
❌ VCC 3.3V (harus 5V!)
❌ TX/RX terbalik
```

---

## 🔧 SOFTWARE FIX (Added)

### Keep-Alive Signal
```cpp
// NEW: Send DMX every 100ms even if no change
if (millis() - lastKeepAlive >= 100) {
  dmx_send(...); // Keep decoders awake!
}
```

**Benefit:** Decoders tidak timeout/sleep

---

## 🧪 TESTING PROCEDURE

### Test 1: Single Decoder
```
1. Disconnect all decoders
2. Connect ONLY Decoder 1
3. Add terminator to Decoder 1
4. Upload code and test

Expected: Decoder 1 STABLE
If NOT stable → Problem di ESP32/MAX3485
```

### Test 2: Two Decoders
```
1. Add Decoder 2
2. Move terminator to Decoder 2
3. Test

Expected: Both STABLE
If NOT stable → Check cable Dec1→Dec2
```

### Test 3: All Four Decoders
```
1. Add Decoder 3 and 4
2. Move terminator to Decoder 4
3. Test for 10 minutes

Expected: All 4 STABLE
If NOT stable → Check power supply!
```

---

## 📊 DIAGNOSIS TABLE

| Symptom | Likely Cause | Fix |
|---------|-------------|-----|
| Dec1 OK, Dec2-4 ilang | No terminator | Add terminator to Dec4 |
| Semua ilang random | Power lemah | Bigger PSU or separate power |
| Dec4 sering ilang | Cable terlalu panjang | Shorter cable or repeater |
| Sinyal corrupt (acak) | Interference | Shielded cable, separate power |
| Ilang kalau gerak | Loose connection | Re-solder, tighten connectors |
| Dec1-2 OK, Dec3-4 ilang | Voltage drop | Power injection at Dec3 |

---

## 🎯 MOST COMMON FIX

**90% masalah sinyal ilang = NO TERMINATOR!**

```
Quick Fix:
1. Pasang resistor 120Ω di decoder terakhir
2. Antara DMX+ dan DMX-
3. TEST!

Expected: Sinyal langsung STABIL!
```

---

## 🆘 IF STILL LOSING SIGNAL

### Hardware Checklist:
- [ ] Terminator installed on LAST decoder
- [ ] All connectors tight (no loose wires)
- [ ] Power supply 5V 3A+ (measure voltage!)
- [ ] Cable <100m, twisted pair
- [ ] Ground common between ESP32 & decoders
- [ ] MAX3485 wiring correct
- [ ] No interference from motors/PSU

### Software Checklist:
- [ ] Upload latest code with keep-alive
- [ ] DMX task running (check serial monitor)
- [ ] No watchdog timeout errors

### Still Not Working?
→ **Replace MAX3485** (might be damaged!)
→ **Test with different decoder** (isolate problem)
→ **Use oscilloscope** to check signal quality

---

## 📝 NOTES

**DMX is ROBUST but needs proper setup!**

Requirements:
1. ✅ Terminator on last device (120Ω)
2. ✅ Good quality cable (twisted pair)
3. ✅ Sufficient power (5V 3A+)
4. ✅ Proper wiring (follow diagram)

**If hardware OK → Software stable!**

---

**Version:** DMX Signal Loss Fix v1.0  
**Updated:** 2026-12-03  
**Priority:** HIGH (Hardware issue!)
