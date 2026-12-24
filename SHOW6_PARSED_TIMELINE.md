# 🎭 SHOW 6 - JANGER BALI - PARSED TIMELINE

**Duration:** 3:12 (183 seconds choreography)  
**Format:** Ready for generator implementation

---

## 📋 TIMELINE BREAKDOWN

### **[00:00 - 00:07]** Section 1 (7 seconds)
```
BASE PATTERN:
- Dec 10: C15 + C16 = ON (continuous)

@00:04 SUSUL:
- Dec 9: C1 + C2 = ON
- Continue until 00:07

DECODER STATES:
  00:00-00:03: D10[C15,C16]
  00:04-00:07: D10[C15,C16] + D9[C1,C2]
```

---

### **[00:08 - 00:19]** Section 2 (11 seconds)
```
BASE PATTERN:
- Dec 8: C16 = ON
- Dec 10: C15 + C16 = ON

@00:13 SUSUL - RUNNING SLOW:
- Dec 4,5,6,1,2,3,8 = RUNNING SLOW
- Order: D4(ch1-16) → D5(ch1-16) → D6(ch1-16) → D1+D8(ch1-16) → D2(ch1-16) → D3(ch1-16)
- Speed: ~200ms per channel
- Trail: Previous channel STAYS ON
- Continue until 00:19

DECODER STATES:
  00:08-00:12: D8[C16] + D10[C15,C16]
  00:13-00:19: D8[C16] + D10[C15,C16] + RUNNING_SLOW(D4,5,6,1,2,3,8)
  
RUNNING SEQUENCE:
  Step 1-16:   Dec 4 ch1→16 (running)
  Step 17-32:  Dec 5 ch1→16 (running)
  Step 33-48:  Dec 6 ch1→16 (running)
  Step 49-64:  Dec 1 ch1→16 + Dec 8 ch1→16 (simultaneous)
  Step 65-80:  Dec 2 ch1→16 (running)
  Step 81-96:  Dec 3 ch1→16 (running)
  Then LOOP if time remaining
```

---

### **[00:20 - 00:22]** Section 3 (2 seconds)
```
PATTERN: RUNNING SUPER CEPET (FLASH)
- Dec 4,5,6,1,2,3,8 = RUNNING FLASH
- Order: Same as running slow (D4→D5→D6→D1+D8→D2→D3)
- Speed: ~50ms per channel (SUPER FAST)
- Trail: Previous channel STAYS ON
- Duration: Exactly 2 seconds

DECODER STATES:
  00:20-00:22: RUNNING_FLASH(D4,5,6,1,2,3,8)
  
NOTES:
  - Very fast running to fit in 2 seconds
  - NOT nembak (not random)
  - Sequential running but super fast
```

---

### **[00:23 - 00:31]** Section 4 (8 seconds)
```
BASE PATTERN: NEMBAK/LONCAT CONTINUOUS
- Dec 4,5,6,8,1,2,3 = LONCAT ACAK (random jump)
- Pattern: Random channels ON/OFF
- Continuous: Don't stop, keep jumping
- Speed: Fast random (~100ms intervals)

@00:26 SUSUL:
- Dec 9: C8 + C9 = LONCAT PER DETIK
  - 1 second ON
  - 1 second OFF
  - Repeat until 00:31

DECODER STATES:
  00:23-00:25: NEMBAK(D4,5,6,8,1,2,3)
  00:26-00:31: NEMBAK(D4,5,6,8,1,2,3) + BLINK_1S(D9[C8,C9])
```

---

### **[00:32 - 01:15]** Section 5 (43 seconds) **COMPLEX!**
```
BASE PATTERN: RUNNING TIRAI CEPAT (2 cycles)
- Dec 4,5,6 = RUNNING TIRAI x2

RUNNING TIRAI CONCEPT:
  Cycle 1:
    1. All ON: D4+D5+D6 all channels ON
    2. Running OFF: D4+D6 turn OFF berurutan (ch1→16 simultaneously)
       - D4 ch1 OFF + D6 ch1 OFF
       - D4 ch2 OFF + D6 ch2 OFF
       - ... continue until ch16
    3. D5 OFF: All channels OFF at once
    
  Cycle 2: Repeat the above

@00:37 SUSUL 1:
- Dec 10: C15 + C16 = RUNNING TIRAI
- Continue until 00:41

@00:41 SUSUL 2 (stops @00:37):
- Dec 9: C1 + C2 = ON
- Dec 9: C9 + C8 = ON

@00:45 SUSUL 3:
- Dec 4,5,6,1,2,3,8 = RUNNING CEPAT
- Order: D4→D5→D6→D1+D8→D2→D3
- Speed: ~100ms per channel
- IMPORTANT: Don't stop! Keep running (looping)
- Continue until 01:15

@00:56 SUSUL 4:
- Dec 10: C15 + C16 = LONCAT PER DETIK (blink 1s ON/OFF)
- Continue until 01:15

DECODER STATES:
  00:32-00:36: RUNNING_TIRAI(D4,5,6) [2 cycles]
  00:37-00:40: RUNNING_TIRAI(D4,5,6) + RUNNING_TIRAI(D10[C15,C16])
  00:41-00:44: RUNNING_TIRAI(D4,5,6) + D9[C1,C2,C8,C9]
  00:45-00:55: RUNNING_CEPAT(D4,5,6,1,2,3,8) + D9[C1,C2,C8,C9]
  00:56-01:15: RUNNING_CEPAT(D4,5,6,1,2,3,8) + D9[C1,C2,C8,C9] + BLINK_1S(D10[C15,C16])
```

---

### **[01:16 - 01:33]** Section 6 (17 seconds)
```
BASE PATTERN:
- Dec 10: C15 + C16 = ON

@01:20 SUSUL:
- Dec 9: C1 + C2 = ON
- Dec 9: C9 + C8 = ON
- Continue until 01:33

DECODER STATES:
  01:16-01:19: D10[C15,C16]
  01:20-01:33: D10[C15,C16] + D9[C1,C2,C8,C9]
```

---

### **[01:34 - 01:37]** Section 7 (3 seconds)
```
PATTERN:
- Dec 10: C15 + C16 = ON
- Dec 8: C16 = ON

DECODER STATES:
  01:34-01:37: D10[C15,C16] + D8[C16]
```

---

### **[01:38 - 01:49]** Section 8 (11 seconds) **COMPLEX!**
```
BASE PATTERN:
- Dec 9: C1 + C2 = ON
- Dec 9: C9 + C8 = ON

@01:40 SUSUL 1:
- Dec 9: C10 + C13 + C16 = ON (tambahan)

@01:43 SUSUL 2:
- Dec 10: C15 + C16 = ON
- Dec 8: C16 = ON

@01:49 ALL OFF:
- Semua decoder mati

DECODER STATES:
  01:38-01:39: D9[C1,C2,C8,C9]
  01:40-01:42: D9[C1,C2,C8,C9,C10,C13,C16]
  01:43-01:48: D9[C1,C2,C8,C9,C10,C13,C16] + D10[C15,C16] + D8[C16]
  01:49: ALL OFF
```

---

### **[01:49 - 01:53]** Section 9 (4 seconds)
```
PATTERN:
- Dec 9: C10 + C13 + C16 = ON
- Dec 9: C9 + C8 = ON

DECODER STATES:
  01:49-01:53: D9[C8,C9,C10,C13,C16]
```

---

### **[01:54 - 02:07]** Section 10 (13 seconds)
```
BASE PATTERN: LOMPAT ACAK
- Dec 1,2,3,4,5,6,8 = LOMPAT SECARA ACAK
- Random channels ON/OFF
- Continuous jumping

@02:04 SUSUL:
- Dec 10: C15 + C16 = ON (jalan biasa)
- Continue until 02:07

@02:07 ALL OFF:
- Semua decoder mati

DECODER STATES:
  01:54-02:03: LOMPAT_ACAK(D1,2,3,4,5,6,8)
  02:04-02:06: LOMPAT_ACAK(D1,2,3,4,5,6,8) + D10[C15,C16]
  02:07: ALL OFF
```

---

### **[02:07 - 02:09]** Section 11 (2 seconds)
```
PATTERN:
- Dec 9: C1 + C2 = ON
- Dec 9: C9 + C8 = ON
- Dec 8: C16 = ON

DECODER STATES:
  02:07-02:09: D9[C1,C2,C8,C9] + D8[C16]
```

---

### **[02:09 - 02:11]** Section 12 (2 seconds)
```
PATTERN: RUNNING CEPAT
- Dec 1,2,3,4,5,6,8 = RUNNING CEPAT
- Order: D4→D5→D6→D1+D8→D2→D3
- Speed: ~100ms per channel

DECODER STATES:
  02:09-02:11: RUNNING_CEPAT(D1,2,3,4,5,6,8)
```

---

### **[02:11 - 02:15]** Section 13 (4 seconds)
```
BASE PATTERN: LOMPAT ACAK CEPAT
- Dec 1,2,3,4,5,6,8 = LOMPAT ACAK
- Fast random jumping

@02:13 SUSUL:
- Dec 10: C15 + C16 = ON
- Dec 9: C9 + C8 = ON
- Dec 9: C10 + C13 + C16 = ON

@02:15 ALL OFF:
- Semua mati

DECODER STATES:
  02:11-02:12: LOMPAT_ACAK_CEPAT(D1,2,3,4,5,6,8)
  02:13-02:14: LOMPAT_ACAK_CEPAT(D1,2,3,4,5,6,8) + D10[C15,C16] + D9[C8,C9,C10,C13,C16]
  02:15: ALL OFF
```

---

### **[02:15 - 02:20]** Section 14 (5 seconds)
```
PATTERN: LOMPAT ACAK + STATIC
- Dec 1,2,3,4,5,6,8 = LOMPAT ACAK (khusus decoders ini)
- Dec 8: C16 = ON (jalan biasa, continuous)

DECODER STATES:
  02:15-02:20: LOMPAT_ACAK(D1,2,3,4,5,6) + D8[C16]
  
NOTE: D8 has dual role:
  - C16 = continuous ON
  - Other channels = random jumping
```

---

### **[02:20 - 02:24]** Section 15 (4 seconds)
```
PATTERN: STATIC + RUNNING CEPAT
- Dec 10: C15 + C16 = ON
- Dec 9: C1 + C2 = ON
- Dec 1,2,3,4,5,6,8 = RUNNING CEPAT
- Order: D4→D5→D6→D1+D8→D2→D3

DECODER STATES:
  02:20-02:24: D10[C15,C16] + D9[C1,C2] + RUNNING_CEPAT(D1,2,3,4,5,6,8)
```

---

### **[02:24 - 02:30]** Section 16 (6 seconds)
```
BASE PATTERN: RUNNING CEPAT
- Dec 1,2,3,4,5,6,8 = RUNNING CEPAT (looping)
- Order: D4→D5→D6→D1+D8→D2→D3

@02:26 SUSUL:
- Dec 9: C1 + C2 = ON
- Dec 9: C9 + C8 = ON
- Dec 10: C15 + C16 = ON
- Continue until 02:30

DECODER STATES:
  02:24-02:25: RUNNING_CEPAT(D1,2,3,4,5,6,8)
  02:26-02:30: RUNNING_CEPAT(D1,2,3,4,5,6,8) + D9[C1,C2,C8,C9] + D10[C15,C16]
```

---

### **[02:30 - 02:57]** Section 17 (27 seconds) **LONG!**
```
BASE PATTERN: RUNNING CEPAT (LOOPING!)
- Dec 1,2,3,4,5,6,8 = RUNNING CEPAT
- Order: D4→D5→D6→D1+D8→D2→D3
- LOOPING: Kalau waktu belum habis, running ulang terus

@02:32 SUSUL 1:
- Dec 9: C10 + C13 + C16 = ON
- Dec 9: C1 + C2 = ON

@02:36 SUSUL 2:
- Dec 10: C15 + C16 = ON
- Dec 8: C16 = ON (NOTE: D8 juga running, so C16 always ON)

@02:57 ALL OFF:
- Semua mati

DECODER STATES:
  02:30-02:31: RUNNING_CEPAT(D1,2,3,4,5,6,8)
  02:32-02:35: RUNNING_CEPAT(D1,2,3,4,5,6,8) + D9[C1,C2,C10,C13,C16]
  02:36-02:56: RUNNING_CEPAT(D1,2,3,4,5,6,8) + D9[C1,C2,C10,C13,C16] + D10[C15,C16] + D8[C16_STATIC]
  02:57: ALL OFF
```

---

### **[02:57 - 03:03]** Section 18 (6 seconds) **FINALE!**
```
BASE PATTERN:
- Dec 10: C15 + C16 = ON
- Dec 9: C10 + C13 + C16 = ON
- Dec 9: C9 + C8 = ON

@03:00 SUSUL - FINALE:
- Dec 1,2,3,4,5,6,8 = ALL CHANNELS ON (nyala semua)
- NOT RUNNING, just static ALL ON

@03:03 END:
- All OFF

DECODER STATES:
  02:57-02:59: D10[C15,C16] + D9[C8,C9,C10,C13,C16]
  03:00-03:02: D10[C15,C16] + D9[C8,C9,C10,C13,C16] + ALL_ON(D1,2,3,4,5,6,8)
  03:03: ALL OFF (END)
```

---

## 🔧 PATTERN DEFINITIONS

### RUNNING_SLOW
```
Speed: ~200ms per channel
Order: D4(1-16) → D5(1-16) → D6(1-16) → D1+D8(1-16) → D2(1-16) → D3(1-16)
Trail: Previous channel STAYS ON
Loop: Yes (if time remaining)
```

### RUNNING_CEPAT
```
Speed: ~100ms per channel
Order: D4(1-16) → D5(1-16) → D6(1-16) → D1+D8(1-16) → D2(1-16) → D3(1-16)
Trail: Previous channel STAYS ON
Loop: Yes (if time remaining)
```

### RUNNING_FLASH
```
Speed: ~50ms per channel
Order: D4(1-16) → D5(1-16) → D6(1-16) → D1+D8(1-16) → D2(1-16) → D3(1-16)
Trail: Previous channel STAYS ON
Loop: No (exact duration)
```

### RUNNING_TIRAI
```
Phase 1: All ON (D4+D5+D6 all channels)
Phase 2: D4+D6 turn OFF simultaneously ch1→16
  - D4 ch1 OFF + D6 ch1 OFF
  - D4 ch2 OFF + D6 ch2 OFF
  - Continue to ch16
Phase 3: D5 all OFF at once
Duration: ~5-10 seconds per cycle
```

### NEMBAK/LOMPAT_ACAK
```
Pattern: Random channels ON/OFF per decoder
Speed: ~100-200ms intervals
Randomness: 30-50% channels ON at any time
Continuous: Keep jumping until end time
```

### LONCAT_PER_DETIK
```
Pattern: Channels blink
Timing: 1 second ON, 1 second OFF
Continue: Until end time
```

### ALL_ON
```
Pattern: All 16 channels ON
Duration: Until specified
Not running: Static state
```

---

## 📊 STATISTICS

- **Total Sections:** 18
- **Most Complex:** Section 5 (00:32-01:15) with 4 overlapping susul
- **Longest Section:** Section 17 (02:30-02:57) = 27 seconds
- **Pattern Types:** 7 different patterns
- **Susul Points:** 20+ follow/overlay triggers
- **Active Decoders:** 9 (D1-D6, D8-D10)
- **Estimated Steps:** ~1800-2000

---

## ✅ READY FOR GENERATOR

This parsed timeline is ready to be converted into PHP generator code!

**Next Step:** Implement full PHP generator with all patterns and susul logic.
