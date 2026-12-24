# 🔌 WIRING GUIDE - Standalone Fountain Controller

## Hardware Components
- ESP32 DevKit (1×)
- DFPlayer Mini MP3 Module (1×)
- MAX3485 DMX Module 3.3V (1×)
- MicroSD Card 4GB FAT32 (1×)
- Music Box / Speaker (1×)
- DMX Decoders (7×) - Already in field

---

## ⚡ Power Requirements

| Component | Voltage | Current | Power Source |
|-----------|---------|---------|--------------|
| ESP32 | 5V / 3.3V | ~500mA | USB or VIN (5-12V) |
| DFPlayer Mini | 5V | ~200mA | ESP32 **5V** pin |
| MAX3485 Module | **3.3V** | ~50mA | ESP32 **3V3** pin |
| Music Box | 5V | ~100mA | From DFPlayer SPK± |
| DMX Decoders | 12V | Variable | **Separate 12V PSU** |

**⚠️ CRITICAL:**
- MAX3485 **MUST use 3.3V** (not 5V!) → Connect to ESP32 **3V3** pin
- DFPlayer **MUST use 5V** → Connect to ESP32 **5V** or **VIN** pin
- Decoders need **separate 12V power supply** (NOT from ESP32!)

---

## 🔧 Complete Wiring Diagram

### 1️⃣ DFPlayer Mini MP3 Module

```
ESP32 Pin         →    DFPlayer Pin       Function
==========================================================
GPIO 27           →    RX (pin 2)         Serial data TO DFPlayer
GPIO 14           →    TX (pin 3)         Serial data FROM DFPlayer
5V (or VIN)       →    VCC                Power 5V
GND               →    GND                Ground
                       SPK+        →      Music Box + (red)
                       SPK-        →      Music Box - (black)
```

**DFPlayer Pinout (from top view):**
```
 ┌─────────────────────┐
 │  [SD Card Slot]     │
 │                     │
 └─┬─┬─┬─┬─┬─┬─┬─┬─┬─┬─┘
   1 2 3 4 5 6 7 8 9 ...
   
   Pin 1:  VCC     (5V power)
   Pin 2:  RX      (from ESP32 GPIO 27)
   Pin 3:  TX      (to ESP32 GPIO 14)
   Pin 7:  GND     (ground)
   Pin 8:  SPK-    (speaker negative)
   Pin 9:  SPK+    (speaker positive)
```

---

### 2️⃣ MAX3485 DMX Module (3.3V version)

```
ESP32 Pin         →    MAX3485 Pin        Function
==========================================================
3V3               →    VCC                Power 3.3V ⚠️
GND               →    GND                Ground
GPIO 16           →    RXD                DMX data (CROSSED!)
GPIO 17           →    TXD                DMX data (CROSSED!)
                       A          →       DMX Data+ (XLR pin 3)
                       B          →       DMX Data- (XLR pin 2)
```

**MAX3485 Module Pinout:**
```
 ┌──────────────────────┐
 │   [Blue Terminal]    │  ← A/B DMX output
 │   MAX3485 Chip       │
 │                      │
 └─┬────┬────┬────┬────┬┘
   VCC  GND  RXD  TXD
```

**❗ IMPORTANT: TX/RX MUST BE CROSSED (Silang!)**
- ESP32 **TX** (GPIO 16) → MAX3485 **RXD** ✅
- ESP32 **RX** (GPIO 17) → MAX3485 **TXD** ✅

**Why crossed?**
- ESP32 transmits (TX) → Module receives (RXD)
- ESP32 receives (RX) ← Module transmits (TXD)
- Like two people talking: one speaks, the other listens!

---

### 3️⃣ DMX Cable Connection (XLR 3-pin)

```
MAX3485 Terminal  →    XLR Connector      DMX Standard
==========================================================
A (Terminal +)    →    Pin 3              Data+ (Hot)
B (Terminal -)    →    Pin 2              Data- (Cold)
(optional GND)    →    Pin 1              Shield/Ground
```

**XLR 3-pin connector (looking at female socket):**
```
       ┌───┐
       │ 1 │        Pin 1: Ground/Shield
   ┌───┴───┴───┐
   │ 3       2 │   Pin 2: Data- (B)
   └───────────┘   Pin 3: Data+ (A)
```

---

### 4️⃣ Music Box / Speaker

```
DFPlayer Pin      →    Music Box         Function
==========================================================
SPK+ (pin 9)      →    Red wire (+)      Audio positive
SPK- (pin 8)      →    Black wire (-)    Audio negative
```

**Alternative:** If music box has 3.5mm jack, use DFPlayer DAC_L/DAC_R pins instead of SPK±.

---

## 📸 Visual Wiring Summary

```
┌─────────────────────────────────────────────────────────┐
│                     ESP32 DevKit                        │
│                                                         │
│  USB ───→ [Power from PC or 5V adapter]                │
│                                                         │
│  GPIO 27 ─────→ DFPlayer RX (Serial data)              │
│  GPIO 14 ←───── DFPlayer TX (Serial data)              │
│  5V ───────────→ DFPlayer VCC                          │
│  GND ──────┬───→ DFPlayer GND                          │
│            │                                            │
│  GPIO 16 ──┼───→ MAX3485 RXD (DMX data - CROSSED!)     │
│  GPIO 17 ──┼───→ MAX3485 TXD (DMX data - CROSSED!)     │
│  3V3 ──────┼───→ MAX3485 VCC ⚠️ (3.3V only!)           │
│  GND ──────┴───→ MAX3485 GND                           │
│                                                         │
└─────────────────────────────────────────────────────────┘
              │                        │
              ▼                        ▼
         DFPlayer Mini            MAX3485 Module
              │                        │
              ▼                        ▼
         Music Box               DMX Cable (XLR)
                                      │
                                      ▼
                              7× DMX Decoders
                            (with separate 12V PSU)
```

---

## ✅ Pre-Flight Checklist

Before powering on:

### Power:
- [ ] MAX3485 connected to **3V3** (NOT 5V!)
- [ ] DFPlayer connected to **5V** (NOT 3V3!)
- [ ] All GND connected together
- [ ] Decoders have **separate 12V power supply**

### DFPlayer:
- [ ] GPIO 27 → DFPlayer **RX** ✅
- [ ] GPIO 14 → DFPlayer **TX** ✅
- [ ] SD card inserted (FAT32 format)
- [ ] File `001.mp3` exists in SD card root
- [ ] Music box connected to SPK+ and SPK-

### MAX3485:
- [ ] GPIO 16 → MAX3485 **RXD** (CROSSED!) ✅
- [ ] GPIO 17 → MAX3485 **TXD** (CROSSED!) ✅
- [ ] DMX cable A/B connected to terminal
- [ ] DMX cable goes to decoder XLR input

### DMX Decoders:
- [ ] Decoder has 12V power (separate PSU)
- [ ] DMX cable connected (XLR in)
- [ ] Decoder address set correctly (1-7)
- [ ] Pumps and lights connected to decoder

---

## 🧪 Testing Steps

### Test 1: Power Check
1. Connect only ESP32 USB
2. Check Serial Monitor → Should see boot message
3. Measure MAX3485 VCC pin → Should be **3.3V**
4. Measure DFPlayer VCC pin → Should be **5V**

### Test 2: DFPlayer Test
1. Upload `test_dfplayer_only.ino`
2. Type "1" in Serial Monitor
3. Listen for music from speaker/music box
4. If no sound: check SD card, file exists, volume, wiring

### Test 3: DMX Test
1. Upload `test_serial_music_choreo.ino`
2. Connect decoder with 12V power
3. Type "1" in Serial Monitor
4. Check Serial output shows choreography steps
5. Check decoder lights/pumps respond
6. If no DMX: check MAX3485 wiring (especially TX/RX crossed!)

### Test 4: Full System Test
1. All components connected
2. Type "1" in Serial Monitor
3. Music should play (3 min 35 sec)
4. Choreography should run on decoders
5. LED on ESP32 should blink while playing

---

## 🐛 Troubleshooting

### DFPlayer not working:
- ✅ Check SD card format (must be FAT32, not exFAT)
- ✅ Check file name (must be `001.mp3`, not `01.mp3`)
- ✅ Check wiring: GPIO 27→RX, GPIO 14→TX
- ✅ Check power: DFPlayer VCC must be 5V
- ✅ Measure voltage on VCC pin (should be 4.8-5.2V)

### DMX not working (indicator LED not blinking):
- ✅ Check TX/RX **CROSSED**: GPIO 16→RXD, GPIO 17→TXD
- ✅ Check power: MAX3485 VCC must be **3.3V** (measure it!)
- ✅ Check DMX cable: A→XLR pin 3, B→XLR pin 2
- ✅ Check decoder has 12V power (separate PSU)
- ✅ Swap A/B terminals if decoder receives garbage data

### Code uploads but ESP32 crashes:
- ✅ Disconnect DFPlayer RX/TX during upload
- ✅ Reconnect after upload completes
- ✅ Press ESP32 RESET button

### Music plays but no choreography:
- ✅ Check Serial Monitor for DMX output logs
- ✅ If "DMX Driver Failed" → check MAX3485 wiring
- ✅ If DMX sends but decoder doesn't respond → check decoder power and address

---

## 📝 Notes

- **Code file:** `test_serial_music_choreo.ino`
- **Show duration:** 3 minutes 35 seconds (EXACT!)
- **Commands:** Type "1" = start, "s" = stop, "+" = volume up, "-" = volume down
- **Decoders:** 7 units (210 DMX channels total)
- **Choreography:** 89 steps synchronized with music

---

**Last updated:** 2026-11-25
**Author:** Kiro AI
