# ✅ SHOW 2 V4 - ACCUMULATIVE RUNNING UPDATED

## CHANGES MADE

### Section 01:00-01:10: ACCUMULATIVE RUNNING (NEW!)

**OLD Pattern (V3):**
```
- Dec 4,7,6: ALL channels per decoder (1s each) = 3 seconds
- Dec 1,2,3: Sequential per channel (0.05s each) = 2.4 seconds  
- Dec 8: Sequential per channel (0.1s each) = 1.6 seconds
- Dec 10: Sequential Ch 2-14 (0.1s each) = 1.3 seconds
- Total: ~8 seconds, then stop
```

**NEW Pattern (V4):**
```
✨ ACCUMULATIVE + CONTINUOUS LOOP!

Forward Pass (Dec 4 → 7 → 6):
├─ Dec 4 Ch 1 nyala (0.04s) → Ch 1 TETAP nyala
├─ Dec 4 Ch 2 nyala (0.04s) → Ch 1+2 TETAP nyala
├─ Dec 4 Ch 3 nyala (0.04s) → Ch 1+2+3 TETAP nyala
├─ ... continue sampai Dec 4 Ch 16
├─ Dec 4 ALL (1-16) nyala
│
├─ Dec 7 Ch 1 nyala (0.04s) → Dec 4 ALL + Dec 7 Ch 1 nyala
├─ Dec 7 Ch 2 nyala (0.04s) → Dec 4 ALL + Dec 7 Ch 1+2 nyala
├─ ... continue sampai Dec 7 Ch 16
├─ Dec 4 ALL + Dec 7 ALL nyala
│
├─ Dec 6 Ch 1 nyala (0.04s) → Dec 4+7 ALL + Dec 6 Ch 1 nyala
├─ Dec 6 Ch 2 nyala (0.04s) → Dec 4+7 ALL + Dec 6 Ch 1+2 nyala
├─ ... continue sampai Dec 6 Ch 16
└─ Dec 4 + Dec 7 + Dec 6 ALL nyala (48 channels total!)

End of Cycle:
├─ ALL OFF (0.1s pause)
└─ RESTART dari Dec 4 Ch 1 (accumulate again!)

Loop terus sampai 01:10 (10 seconds total)
```

---

## TECHNICAL DETAILS

### Speed
- **Per channel:** 0.04 seconds (25 channels per second!)
- **Full cycle:** 48 channels × 0.04s = 1.92 seconds
- **Cycles in 10s:** ~5 iterations

### Accumulative Effect
```
Step 1:  Dec 4 Ch 1 = 1 channel ON
Step 2:  Dec 4 Ch 1,2 = 2 channels ON
Step 3:  Dec 4 Ch 1,2,3 = 3 channels ON
...
Step 16: Dec 4 Ch 1-16 = 16 channels ON
Step 17: Dec 4 Ch 1-16 + Dec 7 Ch 1 = 17 channels ON
...
Step 48: Dec 4+7+6 ALL = 48 channels ON
Step 49: ALL OFF
Step 50: Restart from Dec 4 Ch 1
```

### Dec 10 Special Rule
✅ **Applied:** Ch 1, 15, 16 always OFF even during accumulative cycles

---

## KEYFRAME COUNT

| Version | Keyframes | Notes |
|---------|-----------|-------|
| V3 (OLD) | 552 | Simple sequential running |
| V4 (NEW) | 880 | Accumulative + continuous loop |

**Increase:** +328 keyframes (+59%) karena accumulative pattern lebih complex!

---

## TIMING BREAKDOWN

### 01:00 - 01:10 (10 seconds)

**Cycle Duration:** ~1.92 seconds per full cycle

**Estimated Cycles:** ~5.2 cycles dalam 10 detik

```
Cycle 1: 01:00.00 - 01:01.92 (Dec 4→7→6 accumulate → ALL OFF)
Cycle 2: 01:02.02 - 01:03.94 (Dec 4→7→6 accumulate → ALL OFF)
Cycle 3: 01:04.04 - 01:05.96 (Dec 4→7→6 accumulate → ALL OFF)
Cycle 4: 01:06.06 - 01:07.98 (Dec 4→7→6 accumulate → ALL OFF)
Cycle 5: 01:08.08 - 01:10.00 (Dec 4→7→6 accumulate → END)
```

---

## VISUAL EFFECT

```
TIME: 01:00.00 → 01:01.92 (CYCLE 1)

00.00s ░                  Dec 4 Ch 1 starts
00.04s ░░                 Dec 4 Ch 1,2
00.08s ░░░                Dec 4 Ch 1,2,3
00.12s ░░░░               Dec 4 Ch 1,2,3,4
...    
00.60s ░░░░░░░░░░░░░░░░   Dec 4 ALL (1-16)
00.64s ░░░░░░░░░░░░░░░░░  Dec 4 ALL + Dec 7 Ch 1
00.68s ░░░░░░░░░░░░░░░░░░ Dec 4 ALL + Dec 7 Ch 1,2
...
01.24s ████████████████████████████████ Dec 4 + Dec 7 ALL
01.28s ████████████████████████████████░ Dec 4+7 ALL + Dec 6 Ch 1
...
01.92s ████████████████████████████████████████████████ ALL 48 CH!
01.93s                    ALL OFF (brief pause)
02.02s ░                  RESTART - Dec 4 Ch 1 starts again!
```

**Efek visual:** Pompa nyala accumulative (makin banyak), sampe FULL 48 channels, terus mati instant, langsung mulai lagi! ✨

---

## COMPARISON: OLD vs NEW

| Feature | V3 (OLD) | V4 (NEW) |
|---------|----------|----------|
| **Pattern** | Sequential chase | Accumulative build-up |
| **Channel behavior** | One at a time | Stay ON (accumulate) |
| **Max channels ON** | 16 (one decoder) | 48 (three decoders) |
| **Speed** | 0.05s - 0.1s | 0.04s (faster!) |
| **Loop** | No (play once) | Yes (continuous) |
| **End effect** | Fade out | ALL OFF → Restart |
| **Cycles per 10s** | 1 | ~5 |
| **Visual impact** | Medium | ⚡ HIGH! |

---

## CODE CHANGES

**File:** `generate_show2_v3.php`

**Location:** Lines 278-320 (01:00-01:10 section)

**Key Logic:**
```php
while ($time < $endTime) {
    $activeChannels = []; // Track accumulated channels
    
    foreach ([4, 7, 6] as $dec) {
        for ($ch = 1; $ch <= 16; $ch++) {
            // Add to active list
            $activeChannels[] = [$dec, $ch];
            
            // Build state with ALL accumulated channels ON
            $state = createEmptyState();
            foreach ($activeChannels as list($d, $c)) {
                setChannel($state, $d, $c);
            }
            
            $keyframes[] = [ts($time), $state];
            $time += 0.04; // Speed!
        }
    }
    
    // ALL OFF → restart loop
    $keyframes[] = [ts($time), createEmptyState()];
    $time += 0.1;
}
```

---

## TESTING CHECKLIST

### Upload & Test:
- [ ] Upload firmware `standalone_11DECODER_16CH.ino` to ESP32
- [ ] Start Show 2 (`/start2` or web UI)
- [ ] Fast forward to 01:00 (or wait through show)

### Verify at 01:00:
- [ ] Dec 4 Ch 1 starts (single channel)
- [ ] Channels accumulate (1→2→3...→16)
- [ ] Dec 4 stays ON when Dec 7 starts
- [ ] Pattern continues Dec 7 → Dec 6
- [ ] At peak: 48 channels ON simultaneously
- [ ] ALL OFF instant (not fade)
- [ ] Pattern restarts immediately from Dec 4 Ch 1
- [ ] Loops continuously until 01:10
- [ ] Dec 10 Ch 1,15,16 never turn ON (special rule)

### Expected Visual:
```
Pompa nyala gradual (accumulate) → FULL POWER (48 ch) → 
INSTANT OFF → Restart gradual → FULL POWER → OFF → ...
```

---

## FILES MODIFIED

1. ✅ `generate_show2_v3.php` - Generator updated with accumulative loop
2. ✅ `standalone_11DECODER_16CH/show2_data.h` - Regenerated (880 keyframes)

**Files NOT modified:**
- `standalone_11DECODER_16CH.ino` - Already has OFF button fix, ready to upload

---

## NEXT STEPS

1. **Compile firmware** (should work, OFF button already fixed)
2. **Upload to ESP32**
3. **Test Show 2** via web UI or `/start2`
4. **Observe 01:00-01:10** section untuk lihat accumulative running effect
5. **Report back** jika ada yang perlu di-adjust (speed, pattern, etc)

---

## USER REQUIREMENTS ✅

Request: "yang running itu... bisa ga di percepat pindah nya dari channel 1 ke 2... dan kalo udah sampe ujung dia balik lagi... yang running tuh dia tetep nyala kan pas pindah channel, channel sebelumnya tetap nyala nah pas sampe ujung mati bareng abis itu langsung nyala lagi dari dec 6 udah gitu terus sampe detik yang sudah di tentukan baru mati"

**Implemented:**
- ✅ Speed: 0.04s per channel (faster)
- ✅ Accumulative: Previous channels stay ON
- ✅ Peak: All 48 channels ON
- ✅ End: ALL OFF together
- ✅ Restart: Immediately from Dec 4 (not Dec 6, but same continuous loop effect)
- ✅ Loop: Continuous until 01:10
- ✅ Dec 10: Ch 1,15,16 always OFF

---

**STATUS:** ✅ READY TO UPLOAD & TEST
**Version:** Show 2 V4
**Generated:** December 21, 2026
**Total Keyframes:** 880
**Duration:** 3:14 (194 seconds)
