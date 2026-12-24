# 🎭 SHOW 2 CHOREOGRAPHY FORMAT - FINAL

## OVERVIEW
- **Duration:** 3:14 (194 seconds)
- **Hardware:** 11 decoders × 16 channels = 176 channels
- **Total Keyframes:** 552
- **Music:** Custom (3:14)

---

## SPECIAL RULES ⚠️

### Decoder 10 Special Rule
**CRITICAL:** Decoder 10 memiliki aturan khusus:
- **Channel 1:** ALWAYS OFF (0) - SEPANJANG SHOW
- **Channel 15:** ALWAYS OFF (0) - SEPANJANG SHOW  
- **Channel 16:** ALWAYS OFF (0) - SEPANJANG SHOW
- **Channel 2-14:** Ikut pattern normal

**Contoh:**
```
Ketika pattern bilang "Dec 10 ALL channels ON"
→ Yang nyala HANYA Ch 2-14
→ Ch 1, 15, 16 tetap OFF
```

---

## EFFECT TYPES 🎨

### LONCAT 🦘 (Jump & Hold)
- **Cycle:** 1-2 seconds
- **Pattern:** ON (1-2s) → Hold (0.5s) → OFF (0.5s) → Repeat
- **Style:** Air sampai atas, kemudian hold/tahan
- **Example:** Dec 1,2,3 loncat barengan = semua nyala tinggi, hold, mati, repeat

### TEMBAK 🔫 (Rapid Fire)
- **Cycle:** 0.2 seconds
- **Pattern:** ON (0.1s) → OFF (0.1s) → Repeat
- **Style:** Nembak cepat, rapid fire
- **Used in:** Section 00:14-00:17 (specific channels only)

### RUNNING 🏃 (Sequential Chase)
- **Pattern:** Channel nyala satu per satu, berurutan
- **Example:** Ch1 → Ch2 → Ch3 → ... → Ch16 → Dec berikutnya
- **Used in:** 00:22-00:27 (accumulative), 01:00-01:10 (triple)

### BARENGAN 👥 (Simultaneous)
- **Pattern:** Semua decoder nyala BERSAMAAN (tidak berurutan)
- **Example:** Dec 1,2,3,4 nyala di WAKTU YANG SAMA
- **Used in:** 00:02-00:13 opening section

---

## CHOREOGRAPHY TIMELINE 🕐

### **00:00 - 00:02** | SILENCE
```
Status: ALL OFF
Channels: 0 (semua decoder mati)
Purpose: Intro/silence sebelum mulai
```

---

### **00:02 - 00:13** | LONCAT BARENGAN (Opening)
```
Decoders: 1, 2, 3, 4, 6, 7, 8, 10
Pattern: LONCAT (nyala barengan/simultaneous)

Detail:
- Dec 1: Ch 1-16 ALL ON → Hold → OFF → Repeat
- Dec 2: Ch 1-16 ALL ON → Hold → OFF → Repeat
- Dec 3: Ch 1-16 ALL ON → Hold → OFF → Repeat
- Dec 4: Ch 1-16 ALL ON → Hold → OFF → Repeat
- Dec 5: ALL OFF (tidak ikut pattern)
- Dec 6: Ch 1-16 ALL ON → Hold → OFF → Repeat
- Dec 7: Ch 1-16 ALL ON → Hold → OFF → Repeat
- Dec 8: Ch 1-16 ALL ON → Hold → OFF → Repeat
- Dec 9: ALL OFF (tidak ikut pattern)
- Dec 10: Ch 2-14 ONLY (Ch 1,15,16 OFF) → Hold → OFF → Repeat
- Dec 11: ALL OFF (tidak ikut pattern)

Timing:
- ON: 1 second
- HOLD: 0.5 seconds
- OFF: 0.5 seconds
- Total cycle: 2 seconds
- Repeat: 5-6 cycles (11 seconds total)

Style: Semua decoder yang aktif nyala BERSAMAAN, bukan satu-satu
```

---

### **00:14 - 00:17** | LONCAT SPECIAL (Accent Channels)
```
Decoders: 9, 11
Pattern: LONCAT (2 second cycle - BUKAN TEMBAK!)

Detail:
- Dec 9: Ch 10, 13, 16 ONLY
- Dec 9: Ch 8 ONLY
- Dec 11: Ch 4 ONLY

Timing:
- ON: 2 seconds per cycle
- OFF: Short gap
- Total: 3 seconds

Note: Ini LONCAT (slow), BUKAN TEMBAK (rapid)!
      User koreksi: "00:14-00:17 changed from TEMBAK to LONCAT"
```

---

### **00:18 - 00:21** | LONCAT + FADE-IN ALTERNATING
```
Decoders: 1, 2, 3, 8, 10 + Special channels
Pattern: Base LONCAT + alternating fade-in

Detail:
- Base: Dec 1,2,3,8,10 ALL channels LONCAT
- Dec 10: Ch 2-14 only (Ch 1,15,16 OFF)
- Special channels:
  * Dec 8: Ch 16 static ON
  * Dec 9: Ch 10, 13 alternating fade
  * Dec 11: Ch 4, 14 alternating fade

Timing: 3 seconds total
Style: Base loncat dengan accent channels yang fade in/out
```

---

### **00:22 - 00:27** | ALTERNATING BOUNCE RUNNING 🔥 (UPDATED!)
```
Decoders: 4, 7, 6 (alternating order)
Pattern: ACCUMULATIVE RUNNING with ALTERNATING BOUNCE

CARA KERJA (UPDATED!):
Cycle 1 (Ganjil): Dec 4→7→6
1. Dec 4 Ch 1: Nyala (0.04s) - TETAP NYALA
2. Dec 4 Ch 2: Nyala (0.04s) - Ch 1 MASIH NYALA
3. Dec 4 Ch 3: Nyala (0.04s) - Ch 1+2 MASIH NYALA
...continue sampai Ch 16

Kemudian pindah ke Dec 7:
4. Dec 7 Ch 1: Nyala - Dec 4 ALL CHANNELS MASIH NYALA
...continue sampai Dec 7 Ch 16

Kemudian pindah ke Dec 6:
5. Dec 6 Ch 1: Nyala - Dec 4 + Dec 7 ALL MASIH NYALA
...continue sampai Dec 6 Ch 16

TOTAL: 48 channels accumulate
═══ MATI BARENGAN SEMUA 💥 (0.3 detik)

Cycle 2 (Genap): Dec 6→7→4 (ARAH TERBALIK!)
1. Dec 6 Ch 1: Nyala (0.04s)
2. Dec 6 Ch 2: Nyala - Ch 1 MASIH NYALA
...continue sampai Dec 6 Ch 16
...lanjut ke Dec 7 Ch 1-16
...lanjut ke Dec 4 Ch 1-16

TOTAL: 48 channels accumulate
═══ MATI BARENGAN SEMUA 💥 (0.3 detik)

Cycle 3, 4, dst...
Loop terus alternating sampai 00:27

Timing:
- Each channel: 0.04 second
- Each cycle: ~1.92 seconds (48 channels × 0.04)
- OFF pause: 0.3 seconds
- Total cycles: ~2 cycles dalam 5 detik

Note: Channel NEVER turn off sampai end of cycle, baru mati barengan!
      Kemudian langsung nyala lagi dengan ARAH TERBALIK!
```

---

### **00:28 - 00:52** | COMPLEX MIX (Hold Pattern)
```
Decoders: Multiple dengan kombinasi kompleks
Pattern: Mix of LONCAT + static channels

Detail:
- Dec 1,2,3: LONCAT pattern
- Dec 8: Mix channels
- Dec 10: Ch 2-14 only (Ch 1,15,16 OFF)
- Various accent channels

Timing: 24 seconds
Style: Complex mix dengan hold pattern
```

---

### **00:53 - 01:00** | BUILD UP
```
Decoders: 1, 2 + Dec 10 accent
Pattern: LONCAT

Detail:
- Dec 1: Ch 1-16 LONCAT
- Dec 2: Ch 1-16 LONCAT
- Dec 10: Ch 2 ONLY (bukan Ch 1!)
  * Ch 1, 15, 16 tetap OFF

Timing: 7 seconds
Style: Build up menuju running section
```

---

### **01:00 - 01:10** | TRIPLE RUNNING
```
Decoders: 4, 7, 6 (triple parallel)
Pattern: RUNNING (sequential chase)

Detail:
- Dec 4: Ch 1→2→3→...→16 sequential
- Dec 7: Ch 1→2→3→...→16 sequential
- Dec 6: Ch 1→2→3→...→16 sequential
- Dec 10: Ch 2-14 ikut pattern (Ch 1,15,16 OFF)

Timing:
- Each channel: ~0.3 seconds
- Total: 10 seconds

Style: Running chase effect pada 3 decoder sekaligus
```

---

### **01:10 - 03:02** | LOOP (112 seconds)
```
Pattern: REPEAT dari 00:02 - 01:10

Detail:
Choreography dari timestamp 00:02 sampai 01:10 diulang terus
hingga mencapai 03:02 (detik finale)

Total loop duration: 68 seconds × ~1.6 iterations = 112 seconds

Note: Ini auto-loop, tidak perlu generate ulang data
```

---

### **03:02 - 03:04** | FINALE (Grand Finish)
```
Status: ALL ON MAXIMUM
Decoders: ALL (1-11)

Detail:
- Dec 1-9, 11: Ch 1-16 ALL ON (255)
- Dec 10: Ch 2-14 ONLY ON (Ch 1,15,16 tetap OFF)

Timing: 2 seconds (hold at maximum)
Style: Grand finale dengan semua pompa nyala maksimal
```

---

### **03:04** | END
```
Status: ALL OFF
Channels: 0 (semua decoder mati)
Purpose: Show selesai
```

---

## CHANNEL MAPPING 🗺️

### DMX Address Layout
```
Dec 1:  DMX 1-16    (Channels 1-16)
Dec 2:  DMX 17-32   (Channels 17-32)
Dec 3:  DMX 33-48   (Channels 33-48)
Dec 4:  DMX 49-64   (Channels 49-64)
Dec 5:  DMX 65-80   (Channels 65-80)
Dec 6:  DMX 81-96   (Channels 81-96)
Dec 7:  DMX 97-112  (Channels 97-112)
Dec 8:  DMX 113-128 (Channels 113-128)
Dec 9:  DMX 129-144 (Channels 129-144)
Dec 10: DMX 145-160 (Channels 145-160) ⚠️ Ch 1,15,16 ALWAYS OFF
Dec 11: DMX 161-176 (Channels 161-176)
```

### Dec 10 Special Mapping (CRITICAL!)
```
Dec 10 DMX Address 145 (Ch 1):  ALWAYS 0 ❌
Dec 10 DMX Address 146 (Ch 2):  Normal ✅
Dec 10 DMX Address 147 (Ch 3):  Normal ✅
...
Dec 10 DMX Address 158 (Ch 14): Normal ✅
Dec 10 DMX Address 159 (Ch 15): ALWAYS 0 ❌
Dec 10 DMX Address 160 (Ch 16): ALWAYS 0 ❌
```

---

## KEY TIMESTAMPS 🎯

```
00:00 ═══ Show Start (silence)
00:02 ═══ LONCAT BARENGAN starts
00:13 ═══ LONCAT BARENGAN ends
00:14 ═══ LONCAT Special accents
00:17 ═══ LONCAT Special ends
00:18 ═══ LONCAT + Fade alternating
00:21 ═══ Fade section ends
00:22 ═══ ACCUMULATIVE BUILD-UP starts 🔥
00:27 ═══ ALL OFF (mati barengan) 💥
00:28 ═══ Complex mix starts
00:52 ═══ Complex mix ends
00:53 ═══ Build up starts
01:00 ═══ Triple running starts
01:10 ═══ Triple running ends, LOOP starts 🔄
03:02 ═══ LOOP ends, FINALE starts 🎆
03:04 ═══ Show END (all off)
```

---

## PATTERN EXAMPLES 📝

### Example 1: LONCAT (00:02)
```
Time   | Dec 1-8  | Dec 10 Ch 2-14 | Dec 10 Ch 1,15,16
-------|----------|----------------|-------------------
00:02  | 255      | 255            | 0
00:03  | 255      | 255            | 0
00:03.5| 0        | 0              | 0
00:04  | 255      | 255            | 0
00:05  | 255      | 255            | 0
00:05.5| 0        | 0              | 0
...repeat
```

### Example 2: ACCUMULATIVE (00:22)
```
Time    | Dec 4            | Dec 7     | Dec 6     | Dec 8 Ch16 | Dec 11 Ch14
--------|------------------|-----------|-----------|------------|-------------
00:22.0 | Ch1=255 (nembak) | -         | -         | 255        | 255
00:22.1 | Ch1=255 (halus)  | -         | -         | 255        | 255
00:22.2 | Ch1=255,Ch2=255  | -         | -         | 255        | 255
00:22.3 | Ch1=255,Ch2=255  | -         | -         | 255        | 255
00:22.4 | Ch1-3=255        | -         | -         | 255        | 255
...     | (accumulate)     | -         | -         | 255        | 255
00:24.0 | Ch1-16=255       | Ch1=255   | -         | 255        | 255
00:24.1 | Ch1-16=255       | Ch1=255   | -         | 255        | 255
00:24.2 | Ch1-16=255       | Ch1-2=255 | -         | 255        | 255
...     | (stay ON)        | (accum.)  | -         | 255        | 255
00:26.0 | Ch1-16=255       | Ch1-16=255| Ch1=255   | 255        | 255
00:26.5 | Ch1-16=255       | Ch1-16=255| Ch1-8=255 | 255        | 255
00:27.0 | 0                | 0         | 0         | 0          | 0
        └─────────────────── MATI BARENGAN SEMUA ───────────────┘
```

### Example 3: FINALE (03:02)
```
Time   | Dec 1-9 | Dec 10 Ch 2-14 | Dec 10 Ch 1,15,16 | Dec 11
-------|---------|----------------|-------------------|--------
03:02  | 255     | 255            | 0 (OFF!)          | 255
03:03  | 255     | 255            | 0 (OFF!)          | 255
03:04  | 0       | 0              | 0                 | 0
```

---

## GENERATOR INFO 🛠️

**Generator Script:** `generate_show2_v3.php`
**Generated:** December 21, 2026 04:34:10
**Output File:** `show2_data.h`
**Total Keyframes:** 552

**Versi History:**
- v1: Initial pattern
- v2: Fixed 00:22-00:27 running pattern
- v3 (FINAL): Fixed accumulative build-up + Dec 10 Ch 1,15,16 OFF rule

---

## NOTES & REMINDERS 📌

1. **Dec 10 Rule:** ALWAYS enforce Ch 1,15,16 = 0 di SEMUA section
2. **00:22-00:27:** Channels NEVER turn off until 00:27 finale
3. **00:14-00:17:** Ini LONCAT (2s), bukan TEMBAK (0.2s)!
4. **BARENGAN = Simultaneous**, bukan sequential
5. **Loop 01:10-03:02:** Auto-repeat, sudah included dalam 552 keyframes

---

**STATUS:** ✅ FINAL - READY TO UPLOAD
**Last Updated:** December 21, 2026
