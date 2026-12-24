# ⚡ WIRING QUICK REFERENCE - Print & Hang on Wall

## 🔌 ESP32 Pin Assignment

```
ESP32 DevKit 30-Pin
┌─────────────────────┐
│  GPIO 16 → DMX TX   │  MAX3485 DI
│  GPIO 17 → DMX RX   │  MAX3485 RO
│  GPIO 4  → DMX DE   │  MAX3485 DE
│                     │
│  GPIO 26 → Nextion  │  Nextion RX (CROSSED!)
│  GPIO 27 → Nextion  │  Nextion TX (CROSSED!)
│                     │
│  GPIO 18 → DFPlayer │  DFPlayer RX (CROSSED!)
│  GPIO 19 → DFPlayer │  DFPlayer TX (CROSSED!)
│                     │
│  GPIO 2  → LED Play │  Blue LED + 220Ω
│  GPIO 25 → LED Ready│  Green LED + 220Ω
│                     │
│  VIN (5V)  ← Power  │  5V from adapter
│  GND       ← Ground │  Common GND
│  3.3V      → Power  │  To MAX3485
└─────────────────────┘
```

---

## ⚠️ CRITICAL: Crossover Connections

```
NEXTION DISPLAY:
Nextion TX  →  ESP32 GPIO 27 (RX2)   CROSSED!
Nextion RX  ←  ESP32 GPIO 26 (TX2)   CROSSED!

DFPLAYER MINI:
DFPlayer TX →  ESP32 GPIO 19 (RX1)   CROSSED!
DFPlayer RX ←  ESP32 GPIO 18 (TX1)   CROSSED!

Remember: TX → RX, RX → TX
```

---

## 🔌 Complete Connection Table

| Component | Pin | Wire Color | Connect To | Notes |
|-----------|-----|------------|------------|-------|
| **MAX3485 (DMX)** |||||
| VCC | - | Red | ESP32 3.3V | NOT 5V! |
| GND | - | Black | Common GND | |
| DI | - | Yellow | ESP32 GPIO 16 | TX |
| RO | - | Orange | ESP32 GPIO 17 | RX |
| DE | - | Blue | ESP32 GPIO 4 | Direction |
| RE | - | - | GND | Always RX |
| A | - | Green | DMX+ | To decoder |
| B | - | White | DMX- | To decoder |
| **Nextion Display** |||||
| +5V | - | Red | 5V Power | From adapter |
| GND | - | Black | Common GND | |
| TX | - | Blue | ESP32 GPIO 27 | CROSSED! |
| RX | - | Yellow | ESP32 GPIO 26 | CROSSED! |
| **DFPlayer Mini** |||||
| VCC | 1 | Red | 5V Power | From adapter |
| RX | 2 | Yellow | ESP32 GPIO 18 | CROSSED! |
| TX | 3 | Blue | ESP32 GPIO 19 | CROSSED! |
| DAC_R | 4 | Gray | Amp Input R | Audio |
| DAC_L | 5 | White | Amp Input L | Audio |
| GND | 7 | Black | Common GND | |
| **Amplifier** |||||
| VCC+ | - | Red | 12V Power | From adapter |
| GND | - | Black | Common GND | |
| Input L | - | White | DFPlayer DAC_L | Audio in |
| Input R | - | Gray | DFPlayer DAC_R | Audio in |
| OUT L+ | - | Red | Speaker L (+) | 4Ω or 8Ω |
| OUT L- | - | Black | Speaker L (-) | |
| OUT R+ | - | Red | Speaker R (+) | 4Ω or 8Ω |
| OUT R- | - | Black | Speaker R (-) | |
| **LED Indicators** |||||
| Ready | - | Green | ESP32 GPIO 25 | +220Ω → GND |
| Playing | - | Blue | ESP32 GPIO 2 | +220Ω → GND |

---

## ⚡ Power Distribution

```
5V 2A Power Adapter
├─→ ESP32 VIN (5V)
├─→ Nextion +5V
└─→ DFPlayer VCC (1)

12V 5A Power Adapter
└─→ Amplifier VCC+

CRITICAL: Connect ALL GNDs together!
ESP32 GND + Nextion GND + DFPlayer GND + Amp GND + 5V GND + 12V GND = Common Ground
```

---

## 📏 Wire Lengths (Recommended)

| Connection | Length | Wire Type |
|------------|--------|-----------|
| ESP32 → MAX3485 | 10-15 cm | Dupont F-M |
| ESP32 → Nextion | 20-30 cm | 4-wire cable |
| ESP32 → DFPlayer | 10-15 cm | Dupont F-F |
| DFPlayer → Amp | 30-50 cm | Shielded audio |
| Amp → Speakers | 2-5 m | Speaker wire 18AWG |
| Power 5V | 1-2 m | 22AWG, Red/Black |
| Power 12V | 1-2 m | 18AWG, Red/Black |
| DMX Output | Up to 300 m | Twisted pair 120Ω |

---

## 🧪 Test Points (Multimeter)

| Test Point | Expected Voltage | Notes |
|------------|------------------|-------|
| ESP32 VIN | 4.8V - 5.2V | 5V input |
| ESP32 3.3V | 3.2V - 3.4V | 3.3V regulator |
| ESP32 GND | 0V | Ground reference |
| Nextion +5V | 4.8V - 5.2V | 5V input |
| DFPlayer VCC | 4.8V - 5.2V | 5V input |
| MAX3485 VCC | 3.2V - 3.4V | 3.3V input |
| Amplifier VCC+ | 11.5V - 12.5V | 12V input |
| All GNDs | 0V | Must be same! |

---

## 🛠️ Common Mistakes (DON'T DO THIS!)

| ❌ WRONG | ✅ CORRECT |
|---------|-----------|
| Nextion TX → ESP32 TX | Nextion TX → ESP32 RX (CROSSED!) |
| DFPlayer TX → ESP32 TX | DFPlayer TX → ESP32 RX (CROSSED!) |
| MAX3485 VCC → 5V | MAX3485 VCC → 3.3V |
| Separate GNDs | ALL GNDs connected together |
| 12V → ESP32 | 5V → ESP32 (12V kills it!) |
| DMX regular wire | DMX twisted pair cable |

---

## 🔥 Safety Checklist

```
☐ All power OFF before wiring
☐ Double-check voltages (5V vs 3.3V vs 12V)
☐ All GNDs connected to common ground
☐ No shorts between VCC and GND (use multimeter)
☐ Polarity correct (+ and -)
☐ Fuses installed (2A for 5V, 5A for 12V)
☐ Crossover connections verified (TX→RX)
☐ No loose wires (all secure)
☐ Heat shrink tubing on solder joints
☐ Test with multimeter BEFORE power on
```

---

## 🚨 Troubleshooting by Symptom

| Symptom | Check | Solution |
|---------|-------|----------|
| **Nothing works** | Power | Check 5V and 12V connected |
| **ESP32 hot** | Short circuit | Power OFF! Check for shorts |
| **Nextion blank** | Power + wiring | Check 5V, TX/RX crossover |
| **No audio** | Amplifier | Check 12V, DFPlayer DAC wiring |
| **No DMX** | MAX3485 | Check 3.3V, GPIO 16/17 |
| **SD card not detected** | DFPlayer | Check card inserted (metal UP) |

---

## 📸 Before You Start

1. **Take photos** of this reference sheet
2. **Print 2 copies** (1 for you, 1 for enclosure)
3. **Have these ready:**
   - Multimeter (voltage testing)
   - Wire stripper
   - Soldering iron (for permanent)
   - Heat shrink tubing
   - Dupont wires (M-M, M-F, F-F)
   - Labels (wire identification)

---

## ⏱️ Estimated Time

| Task | Time | Difficulty |
|------|------|------------|
| Breadboard prototype | 1-2 hours | Easy |
| Upload Arduino code | 15 min | Easy |
| Test all subsystems | 30 min | Easy |
| Solder permanent | 2-3 hours | Medium |
| Enclosure assembly | 2-3 hours | Medium |
| Final testing | 1 hour | Easy |
| **TOTAL** | **7-10 hours** | Medium |

---

## 📞 Emergency Contacts

**Before calling, check:**
1. Serial Monitor (115200 baud) for error messages
2. Multimeter readings (voltages correct?)
3. This wiring reference (connections correct?)

**Tech Support:**
- Email: [your-email]
- Phone: [your-phone]

---

## ✅ Sign-Off (After Assembly)

```
Assembled by: ________________  Date: __________

Tested by: ___________________  Date: __________

✓ All voltages correct
✓ No shorts detected
✓ Serial Monitor shows "✓ SYSTEM READY"
✓ Nextion responds to touch
✓ DFPlayer plays music
✓ DMX output verified
✓ All 4 music shows tested
✓ Emergency stop works

System Status: READY FOR DEPLOYMENT ✅

Notes:
_________________________________________________
_________________________________________________
_________________________________________________
```

---

**🖨️ PRINT THIS PAGE AND KEEP IT WITH YOUR TOOLS!**

---

**Created by:** Kiro AI  
**Version:** 2.0.0  
**Date:** November 23, 2026
