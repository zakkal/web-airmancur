# 🔧 DECODER DIP SWITCH SETTINGS - 4 DECODERS

## 📋 DECODER ADDRESSES

```
Decoder 1: Address 1   (Grup A)
Decoder 2: Address 31  (Grup B)
Decoder 3: Address 61  (Grup A - Mirror Dec1)
Decoder 4: Address 91  (Grup B - Mirror Dec2)
```

---

## 🎚️ DIP SWITCH SETTINGS

### DECODER 1 - Address 1
```
DMX Address: 1
Channels: 1-30

DIP Switch:
┌───┬───┬───┬───┬───┬───┬───┬───┬───┬────┐
│ 1 │ 2 │ 3 │ 4 │ 5 │ 6 │ 7 │ 8 │ 9 │ 10 │
├───┼───┼───┼───┼───┼───┼───┼───┼───┼────┤
│ ON│OFF│OFF│OFF│OFF│OFF│OFF│OFF│OFF│OFF │
└───┴───┴───┴───┴───┴───┴───┴───┴───┴────┘

Binary: 0000000001
Value: 1
```

---

### DECODER 2 - Address 31
```
DMX Address: 31
Channels: 31-60

DIP Switch:
┌───┬───┬───┬───┬───┬───┬───┬───┬───┬────┐
│ 1 │ 2 │ 3 │ 4 │ 5 │ 6 │ 7 │ 8 │ 9 │ 10 │
├───┼───┼───┼───┼───┼───┼───┼───┼───┼────┤
│ ON│ ON│ ON│ ON│ ON│OFF│OFF│OFF│OFF│OFF │
└───┴───┴───┴───┴───┴───┴───┴───┴───┴────┘

Binary: 0000011111
Calculation: 1 + 2 + 4 + 8 + 16 = 31
```

---

### DECODER 3 - Address 61
```
DMX Address: 61
Channels: 61-90
MIRROR OF DECODER 1 (Grup A)

DIP Switch:
┌───┬───┬───┬───┬───┬───┬───┬───┬───┬────┐
│ 1 │ 2 │ 3 │ 4 │ 5 │ 6 │ 7 │ 8 │ 9 │ 10 │
├───┼───┼───┼───┼───┼───┼───┼───┼───┼────┤
│ ON│OFF│ ON│ ON│ ON│ ON│OFF│OFF│OFF│OFF │
└───┴───┴───┴───┴───┴───┴───┴───┴───┴────┘

Binary: 0000111101
Calculation: 1 + 4 + 8 + 16 + 32 = 61
```

---

### DECODER 4 - Address 91
```
DMX Address: 91
Channels: 91-120
MIRROR OF DECODER 2 (Grup B)

DIP Switch:
┌───┬───┬───┬───┬───┬───┬───┬───┬───┬────┐
│ 1 │ 2 │ 3 │ 4 │ 5 │ 6 │ 7 │ 8 │ 9 │ 10 │
├───┼───┼───┼───┼───┼───┼───┼───┼───┼────┤
│ ON│ ON│OFF│ ON│ ON│OFF│ ON│OFF│OFF│OFF │
└───┴───┴───┴───┴───┴───┴───┴───┴───┴────┘

Binary: 0001011011
Calculation: 1 + 2 + 8 + 16 + 64 = 91
```

---

## 🔢 DIP SWITCH VALUE CALCULATION

Each switch position represents a binary value:

```
Switch:  10   9   8   7   6   5   4   3   2   1
Value:  512 256 128  64  32  16   8   4   2   1
```

**Formula:** DMX Address = Switch 1 + Switch 2 + ... + Switch 10

**Examples:**
```
Address 1:  Switch 1 ON = 1
Address 31: 1 + 2 + 4 + 8 + 16 = 31
Address 61: 1 + 4 + 8 + 16 + 32 = 61
Address 91: 1 + 2 + 8 + 16 + 64 = 91
```

---

## 🎯 MIRRORING STRATEGY

### Why Mirroring?

**Problem:** 4 decoders = 120 channels, but we only need 60 unique patterns

**Solution:** Mirror decoders
- Decoder 1 & 3 → Same pattern (Grup A)
- Decoder 2 & 4 → Same pattern (Grup B)

**Benefit:**
- More pumps active = More spectacular show
- Symmetric visual effect
- Easier choreography (only 60 channels to design)

### How Mirroring Works

**In Code:**
```cpp
// Decoder 1 (Address 1, DMX 1-30) = Grup A
for (int i = 0; i < 30; i++) {
    dmxData[i + 1] = step.channels[i];
}

// Decoder 2 (Address 31, DMX 31-60) = Grup B
for (int i = 0; i < 30; i++) {
    dmxData[i + 31] = step.channels[i + 30];
}

// Decoder 3 (Address 61, DMX 61-90) = SAME AS Dec1
for (int i = 0; i < 30; i++) {
    dmxData[i + 61] = step.channels[i];  // Mirror!
}

// Decoder 4 (Address 91, DMX 91-120) = SAME AS Dec2
for (int i = 0; i < 30; i++) {
    dmxData[i + 91] = step.channels[i + 30];  // Mirror!
}
```

---

## 🔌 PHYSICAL DMX CHAIN

```
ESP32 MAX3485
  │      │
  └──────┴───► Decoder 1 (Address 1)
                   │
                   ├──► Decoder 2 (Address 31)
                   │        │
                   │        ├──► Decoder 3 (Address 61)
                   │        │        │
                   │        │        └──► Decoder 4 (Address 91)
                   │        │
                   └────────┴──────────────► (DMX OUT to next)
```

**Important:**
- Chain order doesn't matter (DMX is addressable)
- Each decoder reads ONLY its address range
- All decoders see the full DMX signal (1-512 channels)

---

## ✅ VERIFICATION

### Test Each Decoder

**Step 1:** Power ON all decoders

**Step 2:** Set DIP switches (see above)

**Step 3:** Check LED indicators
- Each decoder should show "address recognized"
- Usually green LED or similar

**Step 4:** Upload code and test
```
Expected Serial Monitor:
[DMX] Active: 60/120 | Dec1-CH1=255 Dec2-CH1=180 Dec3-CH1=255 Dec4-CH1=180
                                        ^                ^
                                        |                |
                                        └── SAME ────────┘
                                       (Mirroring works!)
```

---

## 🐛 TROUBLESHOOTING

### Decoder Not Responding

**Check:**
1. ✅ Power connected (5V + GND)
2. ✅ DMX cable connected (A, B, GND)
3. ✅ DIP switch settings correct
4. ✅ DMX chain order (IN → OUT)

**Test:**
- Try decoder alone (single decoder test)
- Swap with known-good decoder
- Check LED indicators

### Wrong Channels Lighting

**Symptoms:**
- Decoder 1 lights Decoder 2 channels
- Random pumps turning ON

**Solution:**
- Double-check DIP switch settings
- Use calculator to verify address
- Test one decoder at a time

### Decoders Disconnect

**Symptoms:**
- Decoders work then stop
- Signal loss during operation

**Solution:**
- Check ESP32 (old Jambi ESP32 was defective!)
- Check power supply (enough current for 4 decoders?)
- Check DMX cable quality (120Ω termination?)

---

## 📸 QUICK REFERENCE PHOTO GUIDE

### DIP Switch Positions

**Decoder 1:** `[■][□][□][□][□][□][□][□][□][□]` (Address 1)

**Decoder 2:** `[■][■][■][■][■][□][□][□][□][□]` (Address 31)

**Decoder 3:** `[■][□][■][■][■][■][□][□][□][□]` (Address 61)

**Decoder 4:** `[■][■][□][■][■][□][■][□][□][□]` (Address 91)

Legend: `■` = ON, `□` = OFF

---

## 🎉 TESTING CHECKLIST

Before running full show:

1. [ ] All 4 decoders powered ON
2. [ ] DIP switches set correctly (1, 31, 61, 91)
3. [ ] DMX chain connected properly
4. [ ] ESP32 uploaded with latest code
5. [ ] Serial monitor shows all decoders active
6. [ ] Manual test: All groups respond
7. [ ] Mirroring verified: Dec1=Dec3, Dec2=Dec4

---

**When all ✅ → READY FOR FULL SHOW!** 🎉
