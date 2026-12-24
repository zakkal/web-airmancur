# 🎨 VISUAL PATTERN GUIDE

## 📍 Decoder Layout (Interleaved Groups)

```
┌─────────────────────────────────────────┐
│   MONAS 9 DECODER - INTERLEAVED LAYOUT  │
└─────────────────────────────────────────┘

Decoder 1 (Ch 1-30)      ← GROUP A
Decoder 2 (Ch 31-60)     ← GROUP B
Decoder 3 (Ch 61-90)     ← GROUP C

Decoder 4 (Ch 91-120)    ← GROUP A
Decoder 5 (Ch 121-150)   ← GROUP B
Decoder 6 (Ch 151-180)   ← GROUP C

Decoder 7 (Ch 181-210)   ← GROUP A
Decoder 8 (Ch 211-240)   ← GROUP B
Decoder 9 (Ch 241-270)   ← GROUP C
```

---

## ⏱️ Timing Sequence (5-second intervals)

```
┌─────────────────────────────────────────────┐
│  TIME  │  GROUP  │  DECODERS ON              │
├─────────────────────────────────────────────┤
│  0:00  │   OFF   │  - - - - - - - - -       │
│  0:05  │    A    │  1 - - 4 - - 7 - -  🟢   │
│  0:10  │    B    │  - 2 - - 5 - - 8 -  🔵   │
│  0:15  │    C    │  - - 3 - - 6 - - 9  🟡   │
│  0:20  │    A    │  1 - - 4 - - 7 - -  🟢   │
│  0:25  │    B    │  - 2 - - 5 - - 8 -  🔵   │
│  0:30  │    C    │  - - 3 - - 6 - - 9  🟡   │
│  0:35  │    A    │  1 - - 4 - - 7 - -  🟢   │
│  0:40  │    B    │  - 2 - - 5 - - 8 -  🔵   │
│  0:45  │    C    │  - - 3 - - 6 - - 9  🟡   │
│  0:50  │    A    │  1 - - 4 - - 7 - -  🟢   │
│  0:55  │    B    │  - 2 - - 5 - - 8 -  🔵   │
│  1:00  │    C    │  - - 3 - - 6 - - 9  🟡   │
│  ...   │   ...   │  ...                      │
│  2:55  │    B    │  - 2 - - 5 - - 8 -  🔵   │
│  3:00  │   END   │  AUTO RESTART! ♻️         │
└─────────────────────────────────────────────┘
```

---

## 🎯 Group A Pattern (Decoder 1, 4, 7)

```
┌──────────────────────────────────────┐
│  DECODER 1  │  ALL 30 CH = 255  🟢   │
│  DECODER 2  │  ALL 30 CH = 0    ⚫   │
│  DECODER 3  │  ALL 30 CH = 0    ⚫   │
│  DECODER 4  │  ALL 30 CH = 255  🟢   │
│  DECODER 5  │  ALL 30 CH = 0    ⚫   │
│  DECODER 6  │  ALL 30 CH = 0    ⚫   │
│  DECODER 7  │  ALL 30 CH = 255  🟢   │
│  DECODER 8  │  ALL 30 CH = 0    ⚫   │
│  DECODER 9  │  ALL 30 CH = 0    ⚫   │
└──────────────────────────────────────┘
```

---

## 🎯 Group B Pattern (Decoder 2, 5, 8)

```
┌──────────────────────────────────────┐
│  DECODER 1  │  ALL 30 CH = 0    ⚫   │
│  DECODER 2  │  ALL 30 CH = 255  🔵   │
│  DECODER 3  │  ALL 30 CH = 0    ⚫   │
│  DECODER 4  │  ALL 30 CH = 0    ⚫   │
│  DECODER 5  │  ALL 30 CH = 255  🔵   │
│  DECODER 6  │  ALL 30 CH = 0    ⚫   │
│  DECODER 7  │  ALL 30 CH = 0    ⚫   │
│  DECODER 8  │  ALL 30 CH = 255  🔵   │
│  DECODER 9  │  ALL 30 CH = 0    ⚫   │
└──────────────────────────────────────┘
```

---

## 🎯 Group C Pattern (Decoder 3, 6, 9)

```
┌──────────────────────────────────────┐
│  DECODER 1  │  ALL 30 CH = 0    ⚫   │
│  DECODER 2  │  ALL 30 CH = 0    ⚫   │
│  DECODER 3  │  ALL 30 CH = 255  🟡   │
│  DECODER 4  │  ALL 30 CH = 0    ⚫   │
│  DECODER 5  │  ALL 30 CH = 0    ⚫   │
│  DECODER 6  │  ALL 30 CH = 255  🟡   │
│  DECODER 7  │  ALL 30 CH = 0    ⚫   │
│  DECODER 8  │  ALL 30 CH = 0    ⚫   │
│  DECODER 9  │  ALL 30 CH = 255  🟡   │
└──────────────────────────────────────┘
```

---

## 🌊 Animation Visualization

Imagine looking at all 9 decoders from above:

```
Time: 0:05 (Group A)        Time: 0:10 (Group B)        Time: 0:15 (Group C)
┌───┬───┬───┐               ┌───┬───┬───┐               ┌───┬───┬───┐
│🟢1│⚫2│⚫3│               │⚫1│🔵2│⚫3│               │⚫1│⚫2│🟡3│
├───┼───┼───┤               ├───┼───┼───┤               ├───┼───┼───┤
│🟢4│⚫5│⚫6│               │⚫4│🔵5│⚫6│               │⚫4│⚫5│🟡6│
├───┼───┼───┤               ├───┼───┼───┤               ├───┼───┼───┤
│🟢7│⚫8│⚫9│               │⚫7│🔵8│⚫9│               │⚫7│⚫8│🟡9│
└───┴───┴───┘               └───┴───┴───┘               └───┴───┴───┘
   VERTICAL                   CENTER                      SIDE
   PATTERN                    PATTERN                     PATTERN
```

This creates a **SWEEPING EFFECT** across the layout!

---

## 🎬 Expected Visual Result

When you run this pattern, you should see:

```
1️⃣  Semua mati dulu (5 detik)

2️⃣  Kolom kiri nyala (decoder 1, 4, 7) - 5 detik
     🟢 ⚫ ⚫
     🟢 ⚫ ⚫
     🟢 ⚫ ⚫

3️⃣  Kolom tengah nyala (decoder 2, 5, 8) - 5 detik
     ⚫ 🔵 ⚫
     ⚫ 🔵 ⚫
     ⚫ 🔵 ⚫

4️⃣  Kolom kanan nyala (decoder 3, 6, 9) - 5 detik
     ⚫ ⚫ 🟡
     ⚫ ⚫ 🟡
     ⚫ ⚫ 🟡

5️⃣  Repeat dari step 2 ♻️
```

---

## 🔍 How to Verify Pattern is Correct

### Visual Check
Watch the decoders physically:
1. At 0:05 - Should see decoder 1, 4, 7 light up
2. At 0:10 - Should see decoder 2, 5, 8 light up
3. At 0:15 - Should see decoder 3, 6, 9 light up
4. Pattern repeats every 15 seconds

### Web Interface Check
Open `http://192.168.43.52/status`:
```json
{
  "playing": true,
  "elapsed": 10,
  "duration": 180,
  "currentStep": 2,
  "totalSteps": 37
}
```

### Serial Monitor Check
```
Starting show...
Group A active (1,4,7)
Group B active (2,5,8)
Group C active (3,6,9)
Show completed! Restarting loop...
```

---

## ❌ Wrong Pattern Examples

### WRONG - Sequential Groups (NOT INTERLEAVED)
```
❌ Group A: Decoder 1, 2, 3  (sequential)
❌ Group B: Decoder 4, 5, 6
❌ Group C: Decoder 7, 8, 9

This would look like:
🟢 🟢 🟢
⚫ ⚫ ⚫
⚫ ⚫ ⚫
```

### CORRECT - Interleaved Groups (TERSEBAR)
```
✅ Group A: Decoder 1, 4, 7  (interleaved)
✅ Group B: Decoder 2, 5, 8
✅ Group C: Decoder 3, 6, 9

This looks like:
🟢 ⚫ ⚫
🟢 ⚫ ⚫
🟢 ⚫ ⚫
```

---

## 🎓 Technical Details

### Channel Distribution
```
Group A (90 channels total):
  - Decoder 1: Channels 1-30     (30 channels)
  - Decoder 4: Channels 91-120   (30 channels)
  - Decoder 7: Channels 181-210  (30 channels)

Group B (90 channels total):
  - Decoder 2: Channels 31-60    (30 channels)
  - Decoder 5: Channels 121-150  (30 channels)
  - Decoder 8: Channels 211-240  (30 channels)

Group C (90 channels total):
  - Decoder 3: Channels 61-90    (30 channels)
  - Decoder 6: Channels 151-180  (30 channels)
  - Decoder 9: Channels 241-270  (30 channels)
```

### Brightness Levels
```
Active Group:   ALL 30 channels = 255 (100% brightness)
Inactive Group: ALL 30 channels = 0   (0% brightness)
```

### No Fade/Transition
Pattern is **INSTANT** switch:
- 0:05 → Group A instantly ON at 255
- 0:10 → Group A instantly OFF, Group B instantly ON
- 0:15 → Group B instantly OFF, Group C instantly ON

---

## 🚀 Ready to Test!

After upload, you should see this exact pattern. If the pattern is different, check:

1. **DIP Switches** - Each decoder must have correct DMX address
2. **Wiring** - DMX data line must be continuous
3. **Power** - All decoders must have adequate power
4. **Firmware** - Make sure uploaded the correct .ino file

---

**Pattern Created**: 2024-12-20  
**Total Duration**: 3:00 (180 seconds)  
**Loop**: AUTO ♻️  
**Start**: MANUAL ONLY 👆
