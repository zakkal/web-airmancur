# 🔧 TROUBLESHOOTING - Decoder & MAX3485 Connection

## 🚨 PROBLEM: Decoder Tidak Merespon / MAX3485 Tidak Konek

---

## ✅ CHECKLIST HARDWARE

### 1️⃣ **MAX3485 Wiring ke ESP32**

**PIN CONNECTION**:
```
MAX3485          ESP32
--------         -----
VCC       →      5V (IMPORTANT: 5V, bukan 3.3V!)
GND       →      GND
DI (Data In)  →  GPIO 16 (TX)
DE (Drive Enable) → GPIO 16 (TX - same!)
RE (Receive Enable) → GND (atau GPIO 16)
RO (Receive Out) → GPIO 17 (RX)
A         →      DMX+ (ke decoder)
B         →      DMX- (ke decoder)
```

**IMPORTANT**:
- ⚠️ **VCC HARUS 5V** (bukan 3.3V!)
- ⚠️ **DE dan DI** connect ke GPIO 16 yang sama
- ⚠️ **RE** bisa ke GND atau GPIO 16
- ⚠️ **A/B** ke DMX cable (ke decoder)

---

### 2️⃣ **DMX Cable ke Decoder**

**3-PIN XLR**:
```
MAX3485      DMX Cable       Decoder
--------     ----------      -------
A (Blue)  →  DMX+ (Pin 3) →  DMX+ (Pin 3)
B (White) →  DMX- (Pin 2) →  DMX- (Pin 2)
GND       →  Ground (Pin 1)→  GND (Pin 1)
```

**CABLE QUALITY**:
- ✅ Pakai kabel DMX yang proper (twisted pair)
- ❌ Jangan pakai kabel audio biasa
- ✅ Max length: 300m (tapi test dengan 1-2m dulu)

---

### 3️⃣ **Power Supply**

**Check**:
- ESP32: Min 500mA (pakai USB yang bagus atau power adapter)
- Decoder: Check power supply decoder terpisah (5V atau 12V sesuai decoder)
- MAX3485: Dapat power dari ESP32 (5V)

**Test**:
```
1. Power ON decoder dulu (cek LED decoder nyala)
2. Power ON ESP32 (cek LED ESP32 nyala)
3. Check Serial Monitor ESP32
```

---

## 🔍 DIAGNOSTIC STEPS

### Step 1: Check Serial Monitor

**Open Serial Monitor (115200 baud)**, cari:

✅ **GOOD**:
```
🔌 Initializing DMX...
✅ DMX Ready (GPIO16/17)
```

❌ **BAD**:
```
❌ DMX Failed!
(LED akan kedip-kedip cepat)
```

**If DMX Failed**:
1. Check wiring GPIO 16/17
2. Check MAX3485 power (5V)
3. Re-upload firmware

---

### Step 2: Test DMX Signal (Multimeter)

**Check MAX3485 Output**:
1. Set multimeter ke DC Voltage
2. Probe antara A dan B pins MAX3485
3. Should see: **~2-5V DC** saat DMX transmit

**If 0V**: MAX3485 rusak atau wiring salah  
**If ~2-5V**: MAX3485 OK, check decoder

---

### Step 3: Test Single Decoder First

**Procedure**:
1. **Disconnect** semua decoder kecuali 1
2. Test decoder 1 only (DMX address 1)
3. Upload firmware, start show
4. Check apakah channel 1-30 nyala

**Code untuk test 1 decoder** (temporary):
```cpp
// In setup(), after DMX init:
Serial.println("🧪 TEST: Turn ON all channels decoder 1 (DMX 1-30)");
for (int ch = 1; ch <= 30; ch++) {
  dmxData[ch] = 255;  // Full ON
  delay(100);
}
```

---

### Step 4: Check Decoder DIP Switch

**Decoder 1 harus set ke DMX Address 1**:

**DIP Switch Decoder 1**:
```
DIP:  9  8  7  6  5  4  3  2  1
     ❌ ❌ ❌ ❌ ❌ ❌ ❌ ❌ ✅

Binary: 000000001 = Decimal 1
```

**How to Check**:
1. Power OFF decoder
2. Check DIP switch (hanya DIP 1 yang ON)
3. Power ON decoder
4. Test lagi

---

### Step 5: DMX Terminator

**For testing dengan 1 decoder**:
- ⚠️ **Pakai terminator** 120Ω resistor antara A dan B di decoder terakhir

**How to Add**:
```
Decoder XLR socket (last decoder):
Pin 2 (DMX-) ←→ 120Ω resistor ←→ Pin 3 (DMX+)
```

**Without terminator**: Signal reflection bisa bikin error

---

## 🛠️ COMMON PROBLEMS & FIXES

### Problem 1: Decoder Tidak Nyala Sama Sekali

**Causes**:
- ❌ Power decoder OFF
- ❌ DMX address salah (DIP switch)
- ❌ DMX cable putus/salah

**Fix**:
1. Check LED decoder (harus nyala)
2. Check DIP switch = DMX 1 (decoder 1)
3. Test dengan kabel DMX lain

---

### Problem 2: Decoder Nyala Tapi Channel Random/Flickering

**Causes**:
- ❌ No terminator resistor
- ❌ Kabel DMX terlalu panjang
- ❌ Interference dari power cable

**Fix**:
1. Pasang terminator 120Ω
2. Pakai kabel DMX pendek (1-2m) untuk test
3. Pisahkan DMX cable dari power cable

---

### Problem 3: Decoder 1 OK, Tapi Decoder 2-9 Tidak

**Causes**:
- ❌ Daisy chain connection salah
- ❌ DIP switch decoder 2-9 belum diset
- ❌ XLR cable rusak

**Fix**:
1. Check daisy chain: Decoder 1 OUT → Decoder 2 IN → Decoder 3 IN ...
2. Set DIP switch decoder 2 (DMX 31), decoder 3 (DMX 61), dst
3. Test tiap decoder satu per satu

---

### Problem 4: ESP32 Reboot Terus

**Causes**:
- ❌ Power supply kurang (brownout)
- ❌ Short circuit di MAX3485

**Fix**:
1. Pakai power adapter 5V 2A (jangan USB PC)
2. Check wiring MAX3485 (jangan ada short)
3. Lepas MAX3485, test ESP32 aja

---

## 🧪 TEST FIRMWARE (Simple DMX Test)

Kalau masih gak konek, pakai firmware test ini dulu:

```cpp
#include <esp_dmx.h>

#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];

void setup() {
  Serial.begin(115200);
  Serial.println("\n🧪 DMX CONNECTION TEST");
  
  memset(dmxData, 0, sizeof(dmxData));
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("❌ DMX Failed!");
    while(1);
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✅ DMX Ready\n");
  
  // Test: Turn ON decoder 1, channel 1-30 (DMX 1-30)
  Serial.println("🔦 Turning ON Decoder 1 (DMX 1-30)...");
  for (int ch = 1; ch <= 30; ch++) {
    dmxData[ch] = 255;
  }
}

void loop() {
  // Send DMX continuously
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  
  delay(50);
  
  // Status blink
  static unsigned long last = 0;
  if (millis() - last > 1000) {
    Serial.println("📡 Sending DMX... (Decoder 1 should be ON)");
    last = millis();
  }
}
```

**What This Does**:
- Turn ON decoder 1, all 30 channels (full brightness)
- Send DMX continuously
- If decoder 1 nyala → Hardware OK!
- If decoder 1 tetap mati → Check hardware!

---

## 📋 HARDWARE CHECKLIST

Pastikan semua ini OK:

- [ ] ESP32 power (5V, min 500mA)
- [ ] MAX3485 VCC connected to ESP32 **5V** (bukan 3.3V!)
- [ ] MAX3485 GND connected to ESP32 GND
- [ ] MAX3485 DI connected to ESP32 GPIO 16
- [ ] MAX3485 DE connected to ESP32 GPIO 16 (same as DI)
- [ ] MAX3485 RE connected to GND
- [ ] MAX3485 RO connected to ESP32 GPIO 17
- [ ] MAX3485 A connected to DMX+ (blue wire)
- [ ] MAX3485 B connected to DMX- (white wire)
- [ ] DMX cable to decoder (3-pin XLR)
- [ ] Decoder power ON (check LED decoder)
- [ ] Decoder DIP switch set to correct address
- [ ] Terminator 120Ω on last decoder (optional for 1 decoder test)

---

## 🎯 STEP-BY-STEP FIX

### For 1 Decoder Test:

1. **Power OFF** everything
2. **Set DIP switch** decoder 1 to DMX address 1 (only DIP 1 ON)
3. **Connect wiring**:
   - ESP32 GPIO 16 → MAX3485 DI + DE
   - ESP32 GPIO 17 → MAX3485 RO
   - ESP32 5V → MAX3485 VCC
   - ESP32 GND → MAX3485 GND + RE
   - MAX3485 A → DMX+ cable → Decoder Pin 3
   - MAX3485 B → DMX- cable → Decoder Pin 2
   - MAX3485 GND → DMX GND cable → Decoder Pin 1
4. **Power ON** decoder first (check LED nyala)
5. **Power ON** ESP32
6. **Upload** test firmware (see above)
7. **Open Serial Monitor** (115200 baud)
8. **Check**: Should see "✅ DMX Ready" then "📡 Sending DMX..."
9. **Check decoder**: All channels should turn ON

**If still no response**:
- Check multimeter between A and B (should ~2-5V)
- Try different decoder
- Try different MAX3485 module
- Check XLR cable continuity

---

## 📞 QUICK DIAGNOSTIC

| Symptom | Cause | Fix |
|---------|-------|-----|
| Serial: "❌ DMX Failed!" | GPIO wiring wrong | Check GPIO 16/17 |
| Serial OK, decoder mati | No DMX signal | Check MAX3485 wiring |
| Decoder 1 OK, others not | DIP switch wrong | Set DIP switch correctly |
| All flicker randomly | No terminator | Add 120Ω resistor |
| ESP32 reboot loop | Power insufficient | Use 5V 2A adapter |

---

**Upload test firmware dulu ya, terus kasih tau hasilnya di Serial Monitor!** 🔍
