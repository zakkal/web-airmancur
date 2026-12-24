# 🔌 WIRING DIAGRAM - Standalone Fountain System

## 📌 Complete Pin Assignment

```
ESP32 DevKit 30 Pin
┌─────────────────────────────────────┐
│                                     │
│  3.3V  ─────────────────────────    │
│  EN    ─────────────────────────    │
│  VP (GPIO 36) ───────────────────   │
│  VN (GPIO 39) ───────────────────   │
│  GPIO 34 ────────────────────────   │
│  GPIO 35 ────────────────────────   │
│  GPIO 32 ────────────────────────   │
│  GPIO 33 ────────────────────────   │
│  GPIO 25 ────────────────────────   │ LED Ready
│  GPIO 26 ────────────────────────   │ Nextion TX → ESP32 RX
│  GPIO 27 ────────────────────────   │ Nextion RX → ESP32 TX
│  GPIO 14 ────────────────────────   │
│  GPIO 12 ────────────────────────   │
│  GPIO 13 ────────────────────────   │
│  GND     ────────────────────────   │ Common Ground
│  VIN     ────────────────────────   │ 5V Power Input
│  GPIO 23 ────────────────────────   │
│  GPIO 22 ────────────────────────   │
│  GPIO 1 (TX0) ───────────────────   │ USB Serial (Reserved)
│  GPIO 3 (RX0) ───────────────────   │ USB Serial (Reserved)
│  GPIO 21 ────────────────────────   │
│  GPIO 19 ────────────────────────   │ DFPlayer TX → ESP32 RX
│  GPIO 18 ────────────────────────   │ DFPlayer RX → ESP32 TX
│  GPIO 5  ────────────────────────   │
│  GPIO 17 ────────────────────────   │ DMX RX (MAX3485 RO)
│  GPIO 16 ────────────────────────   │ DMX TX (MAX3485 DI)
│  GPIO 4  ────────────────────────   │ DMX DE (Direction Enable)
│  GPIO 2  ────────────────────────   │ LED Playing
│  GPIO 15 ────────────────────────   │
│  GND     ────────────────────────   │
└─────────────────────────────────────┘
```

---

## 🔌 CONNECTION DIAGRAM

### **1. DMX Output (MAX3485 Module)**

```
MAX3485 Module → ESP32
┌───────────────────────┐
│  VCC  → 3.3V          │
│  GND  → GND           │
│  DI   → GPIO 16 (TX)  │
│  RO   → GPIO 17 (RX)  │
│  DE   → GPIO 4        │
│  RE   → GND           │
│                       │
│  A    → DMX+ (green)  │
│  B    → DMX- (white)  │
└───────────────────────┘
```

---

### **2. Nextion Display (3.5" Enhanced)**

```
Nextion Display → ESP32
┌───────────────────────┐
│  +5V  → VIN (5V)      │
│  GND  → GND           │
│  TX   → GPIO 27 (RX)  │
│  RX   → GPIO 26 (TX)  │
└───────────────────────┘

IMPORTANT: TX → RX, RX → TX (CROSSED!)
```

---

### **3. DFPlayer Mini (MP3 Module)**

```
DFPlayer Mini → ESP32
┌───────────────────────┐
│  VCC    → VIN (5V)    │
│  GND    → GND         │
│  RX     → GPIO 18(TX) │
│  TX     → GPIO 19(RX) │
│  DAC_L  → Amplifier   │
│  DAC_R  → Amplifier   │
│  SPK_1  → (not used)  │
│  SPK_2  → (not used)  │
└───────────────────────┘

IMPORTANT: TX → RX, RX → TX (CROSSED!)
```

---

### **4. Audio System (TPA3116 Amplifier)**

```
DFPlayer → TPA3116 Amplifier → Speaker
┌────────────────────────────────────┐
│                                    │
│  DFPlayer DAC_L  → Amp Input L+    │
│  DFPlayer DAC_R  → Amp Input R+    │
│  DFPlayer GND    → Amp GND         │
│                                    │
│  Power 12V (+)   → Amp VCC+        │
│  Power 12V (-)   → Amp GND         │
│                                    │
│  Amp OUT L+      → Speaker L (+)   │
│  Amp OUT L-      → Speaker L (-)   │
│  Amp OUT R+      → Speaker R (+)   │
│  Amp OUT R-      → Speaker R (-)   │
└────────────────────────────────────┘
```

---

### **5. Power Supply System**

```
Power Supply 1 (5V 2A):
  (+) → ESP32 VIN
  (+) → Nextion +5V
  (+) → DFPlayer VCC
  (-) → Common GND

Power Supply 2 (12V 5A):
  (+) → TPA3116 Amplifier VCC+
  (-) → Amplifier GND
  (-) → Common GND (share with 5V GND)

IMPORTANT: Common GND untuk semua device!
```

---

### **6. LED Indicators**

```
LED Ready (Green):
  GPIO 25 → LED Anode (+) → 220Ω Resistor → GND

LED Playing (Blue):
  GPIO 2 → LED Anode (+) → 220Ω Resistor → GND
```

---

## 📊 Complete Wiring Table

| Component | Pin | Wire Color | ESP32 GPIO | Notes |
|-----------|-----|------------|------------|-------|
| **DMX MAX3485** ||||
| VCC | - | Red | 3.3V | Power |
| GND | - | Black | GND | Ground |
| DI (TX) | - | Yellow | GPIO 16 | DMX Transmit |
| RO (RX) | - | Orange | GPIO 17 | DMX Receive |
| DE | - | Blue | GPIO 4 | Direction Enable |
| RE | - | - | GND | Always RX mode |
| **Nextion Display** ||||
| +5V | - | Red | VIN | Power 5V |
| GND | - | Black | GND | Ground |
| TX | - | Blue | GPIO 27 | Nextion → ESP32 |
| RX | - | Yellow | GPIO 26 | ESP32 → Nextion |
| **DFPlayer Mini** ||||
| VCC | 1 | Red | VIN | Power 5V |
| GND | 7 | Black | GND | Ground |
| RX | 2 | Yellow | GPIO 18 | ESP32 → DFPlayer |
| TX | 3 | Blue | GPIO 19 | DFPlayer → ESP32 |
| DAC_L | 5 | White | Amp Input L | Audio Left |
| DAC_R | 4 | Gray | Amp Input R | Audio Right |
| **LED Indicators** ||||
| LED Ready | - | Green | GPIO 25 | +220Ω resistor |
| LED Playing | - | Blue | GPIO 2 | +220Ω resistor |

---

## 🛠️ Physical Layout (Enclosure Box)

```
┌──────────────────────────────────────┐
│   WATERPROOF ENCLOSURE (IP65)        │
│                                      │
│  ┌─────────┐    ┌──────────┐        │
│  │  ESP32  │    │ DFPlayer │        │
│  │ DevKit  │    │   Mini   │        │
│  └─────────┘    └──────────┘        │
│                                      │
│  ┌────────────────────────┐          │
│  │   TPA3116 Amplifier    │          │
│  │      (12V Input)       │          │
│  └────────────────────────┘          │
│                                      │
│  ┌────────────────────────┐          │
│  │  MAX3485 DMX Module    │          │
│  └────────────────────────┘          │
│                                      │
│  [Nextion Display Window]            │
│   (Transparent, touchscreen access)  │
│                                      │
│  Cable Glands (bottom):              │
│   - Power 5V/12V In                  │
│   - DMX Output                       │
│   - Speaker Cables (2x)              │
│                                      │
└──────────────────────────────────────┘
```

---

## ✅ Wiring Checklist

```
☐ ESP32 GPIO 16/17 → MAX3485 DI/RO (DMX)
☐ ESP32 GPIO 4 → MAX3485 DE
☐ ESP32 GPIO 26/27 → Nextion RX/TX (CROSSED!)
☐ ESP32 GPIO 18/19 → DFPlayer RX/TX (CROSSED!)
☐ ESP32 GPIO 2/25 → LED indicators (with resistors)
☐ ESP32 VIN → 5V Power Supply (+)
☐ ESP32 GND → Common GND
☐ Nextion +5V → 5V Power Supply (+)
☐ Nextion GND → Common GND
☐ DFPlayer VCC → 5V Power Supply (+)
☐ DFPlayer GND → Common GND
☐ DFPlayer DAC_L/DAC_R → Amplifier Input L/R
☐ Amplifier VCC+ → 12V Power Supply (+)
☐ Amplifier GND → Common GND
☐ Amplifier OUT L+/L- → Speaker Left (+/-)
☐ Amplifier OUT R+/R- → Speaker Right (+/-)
☐ MAX3485 A/B → DMX Cable (+/-)
☐ All GNDs connected to Common Ground
```

---

## 🔥 IMPORTANT SAFETY NOTES

⚠️ **Power Supply:**
- NEVER connect 12V to ESP32/Nextion/DFPlayer (5V only!)
- Always use common GND for all devices
- Use fuse (2A for 5V, 5A for 12V) for protection

⚠️ **DMX:**
- DMX cable: Twisted pair (impedance ~120Ω)
- Max cable length: 300 meters
- Terminate DMX line with 120Ω resistor (optional)

⚠️ **Outdoor Installation:**
- Use waterproof enclosure (IP65 minimum)
- Cable glands for all wires entering enclosure
- Silicone sealant for extra waterproofing

---

## 📸 Photos Reference

Cari di Google Images untuk referensi visual:
- "ESP32 DMX wiring"
- "MAX3485 connection diagram"
- "Nextion display ESP32 wiring"
- "DFPlayer Mini schematic"
- "TPA3116 amplifier wiring"

---

**Created by:** Kiro AI  
**Date:** 2026  
**Version:** 1.0.0
