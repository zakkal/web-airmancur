# WIRING DIAGRAM - SIMPLE VERSION

## 🔌 Minimal Setup (Test Musik + Choreography)

```
┌─────────────────────────────────────────────────────────────────┐
│                       ESP32 DevKit                               │
│                                                                  │
│    3.3V ○────[10kΩ]────┬─────○ GPIO 32  (Button Input)         │
│                         │                                        │
│    GND  ○───────────────┴─────  BUTTON                          │
│                                                                  │
│    GPIO 2  ○──────────────────  LED (optional, blink saat play)│
│                                                                  │
│    GPIO 18 ○──────────────────  DFPlayer RX (music command)    │
│    GPIO 19 ○──────────────────  DFPlayer TX (music status)     │
│                                                                  │
│    VIN(5V) ○──────────────────  DFPlayer VCC                   │
│    GND     ○──────────────────  DFPlayer GND                   │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🎵 DFPlayer Mini (MP3 Player)

```
                 DFPlayer Mini
        ┌─────────────────────────┐
        │  [MicroSD Card Slot]    │  ← Insert 4GB SD (FAT32)
        │                         │     with 001.mp3
        ├─────────────────────────┤
     1  │ VCC     ← 5V (VIN)      │
     2  │ RX      ← GPIO 18       │
     3  │ TX      → GPIO 19       │
     4  │ SPK+    (kosong)        │  ← NO speaker here!
     5  │ GND     ← GND           │
     6  │ SPK-    (kosong)        │
     7  │ DAC_R   → AUDIO CABLE   │  ⚠️ CONNECT TO MUSIC BOX
     8  │ DAC_L   → AUDIO CABLE   │  ⚠️ CONNECT TO MUSIC BOX
     9  │ BUSY    (kosong)        │
    10  │ USB+    (kosong)        │
        └─────────────────────────┘
              [Blue LED]  ← Blinks when playing
```

---

## 🔊 Audio Connection (URGENT!)

### Option 1: Music Box (Bluetooth Speaker)
```
DFPlayer Audio Out → Music Box AUX Input

Wiring Audio Cable:
┌──────────────┐        Audio Cable       ┌─────────────┐
│  DFPlayer    │       3.5mm Jack          │ Music Box   │
│              │                           │             │
│  DAC_L  ○────┼──── Left Channel  ───────┼──○ AUX IN  │
│  DAC_R  ○────┼──── Right Channel ────────┼──○         │
│  GND    ○────┼──── Ground ───────────────┼──○         │
└──────────────┘                           └─────────────┘
                                                 │
                                            [Speaker] 🔊
                                            Akan keluar
                                            suara 001.mp3!
```

**Setup Music Box:**
1. Nyalakan music box
2. Set ke mode **AUX** (bukan bluetooth!)
3. Volume set ke medium (50-70%)
4. Test: tekan button → should hear music!

---

### Option 2: Earphone/Headphone (Test Cepat)
```
DFPlayer Audio Out → Earphone Jack

Jika ga punya audio cable, pakai earphone kabel:
┌──────────────┐        
│  DFPlayer    │       Earphone
│              │                           
│  DAC_L  ○────┼──── Left Channel  ────── 🎧 Left Speaker
│  DAC_R  ○────┼──── Right Channel ────── 🎧 Right Speaker
│  GND    ○────┼──── Ground
└──────────────┘                           

NOTE: Suara agak kecil (DFPlayer output low power)
      Tapi cukup untuk test!
```

---

## 🎮 Push Button

### Wiring:
```
              ESP32
              GPIO 32 ○─────┬──────  [BUTTON] ───── GND
                            │
                            └───[10kΩ]─── 3.3V
                                  ↑
                              Pullup resistor
```

### Behavior:
- **Button NOT PRESSED**: GPIO 32 = HIGH (3.3V via pullup)
- **Button PRESSED**: GPIO 32 = LOW (connected to GND)

### Alternatif (tanpa resistor external):
```
Code sudah pakai `pinMode(BUTTON_PIN, INPUT_PULLUP)`
Jadi bisa skip resistor 10kΩ external!

Simple wiring:
GPIO 32 ○───── [BUTTON] ───── GND

That's it! Internal pullup ESP32 akan handle.
```

---

## 🚨 LED Status (Optional)

```
ESP32 GPIO 2 ────[220Ω]────(+)LED(-)────GND
                   ↑
              Current limiter
```

**LED Behavior:**
- **OFF**: System idle / show stopped
- **BLINK (0.5s interval)**: Show playing (music + choreography)

---

## 📦 DMX Output (Optional - untuk nanti)

```
Jika sudah punya MAX3485 module:

┌─────────────────────────────────────────────────────────────┐
│                       ESP32 DevKit                           │
│                                                              │
│    GPIO 16 ○──────────────  MAX3485 DI  (DMX TX Data)      │
│    GPIO 17 ○──────────────  MAX3485 RO  (DMX RX Data)      │
│    GPIO 4  ○──────────────  MAX3485 DE  (Direction Enable) │
│            └──────────────  MAX3485 RE  (Receiver Enable)  │
│                                   ↑ Jumper DE & RE together │
│                                                              │
│    VIN(5V) ○──────────────  MAX3485 VCC                     │
│    GND     ○──────────────  MAX3485 GND                     │
│                                                              │
└─────────────────────────────────────────────────────────────┘
                                        │
                                   MAX3485 Module
                                        │
                                     A ○────┐
                                     B ○────┼─── DMX Cable
                                            │    (XLR 3-pin)
                                            │
                                            ↓
                                   ┌─────────────┐
                                   │  Decoder 1  │
                                   │  (30 Ch)    │
                                   └─────────────┘
                                            │
                                   ┌─────────────┐
                                   │  Decoder 2  │
                                   │  (30 Ch)    │
                                   └─────────────┘
                                           ...
                                   ┌─────────────┐
                                   │  Decoder 7  │
                                   │  (30 Ch)    │
                                   └─────────────┘
                                      Total: 210 Ch
```

**DMX Terminator (di decoder terakhir):**
```
Pasang resistor 120Ω antara A dan B di decoder terakhir
Ini mencegah signal reflection di kabel panjang.

Decoder 7:
  A ○────[120Ω]────○ B
```

---

## 🔋 Power Supply

### Minimal (untuk test ini):
```
USB Cable ──→ ESP32 USB Port (5V from laptop)
                │
                ├──→ ESP32 internal
                └──→ VIN pin (5V) ──→ DFPlayer VCC
```

### Production (untuk outdoor):
```
Power Supply 5V 2A ───┬──→ ESP32 VIN
                      ├──→ DFPlayer VCC
                      ├──→ MAX3485 VCC
                      └──→ Common GND

Separate Power Supply 12V 5A ──→ Amplifier (jika pakai)
                                  Common GND dengan ESP32!
```

**⚠️ WARNING:**
- ESP32 + DFPlayer = ~500mA max
- USB cable (dari laptop) CUKUP untuk test
- Production: pakai power supply dedicated 5V 2A

---

## 📸 Photo Reference (Breadboard Layout)

```
        ┌────────────────────────────────────┐
        │          BREADBOARD                 │
        │                                     │
        │   [ESP32 DevKit]                    │
        │        │  │  │  │                   │
        │        │  │  │  └── GPIO 32         │
        │        │  │  └───── GPIO 19         │
        │        │  └──────── GPIO 18         │
        │        └─────────── GND             │
        │                                     │
        │   [10kΩ Resistor] ─── 3.3V         │
        │        │                            │
        │        └─── GPIO 32                 │
        │                                     │
        │   [Push Button]                     │
        │        │      │                     │
        │    GPIO 32   GND                    │
        │                                     │
        │   [DFPlayer Mini]                   │
        │    VCC ← 5V (from ESP32 VIN)       │
        │    RX  ← GPIO 18                    │
        │    TX  → GPIO 19                    │
        │    GND ← GND                        │
        │    DAC_L → Audio cable              │
        │    DAC_R → Audio cable              │
        │                                     │
        └────────────────────────────────────┘
```

---

## ✅ Checklist Before Upload

### Hardware:
- [ ] ESP32 connected via USB
- [ ] Button: GPIO 32 ↔ GND (with pullup)
- [ ] DFPlayer: RX ← GPIO 18, TX → GPIO 19
- [ ] DFPlayer: VCC ← 5V (VIN), GND ← GND
- [ ] SD card inserted in DFPlayer (FAT32, file 001.mp3)
- [ ] **Audio cable: DFPlayer DAC_L/DAC_R → Music box AUX** ⚠️

### Software:
- [ ] Arduino IDE installed
- [ ] Library "DFRobotDFPlayerMini" installed
- [ ] Library "esp_dmx" installed
- [ ] Code uploaded to ESP32
- [ ] Serial Monitor opened (115200 baud)

### Music Box:
- [ ] Music box turned ON
- [ ] Music box set to **AUX mode** (not bluetooth!)
- [ ] Volume set to medium (50-70%)

---

## 🚀 Test Procedure

1. **Power ON**: Plug ESP32 USB
2. **Open Serial Monitor**: Check "✓ SYSTEM READY"
3. **Press Button**: Hold 1 second
4. **Watch Serial**: Should print "▶️ STARTING SHOW"
5. **Watch DFPlayer LED**: Should blink BLUE (playing)
6. **Listen Music Box**: Should hear 001.mp3 playing! 🎵
7. **Watch Serial**: Choreography steps printing (progress 0-100%)
8. **Wait 4 minutes**: Show completes automatically
9. **Result**: "✅ Show completed (4 minutes)"

---

## 🎯 Success Criteria

### PASS:
✅ Button pressed → show starts
✅ DFPlayer LED blinks (playing)
✅ **Music box keluar suara** ← MOST IMPORTANT!
✅ Serial prints choreography steps
✅ After 4 min: show stops automatically

### FAIL (need debug):
❌ Button pressed → nothing happens
❌ DFPlayer LED off (not playing)
❌ No sound from music box
❌ Serial prints errors

---

Selamat mencoba! 🚀
Kalau ada masalah, kirim screenshot/photo ke saya!
