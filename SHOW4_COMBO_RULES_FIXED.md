# SHOW 4 EFFECT COMBO RULES FIXED

**Date**: December 23, 2026  
**Show**: Show 4 (ANGING MAMIRI)  
**Duration**: 165 seconds (2:45)

---

## PROBLEM IDENTIFIED

User provided design image showing effect combos that must work together:
1. **HIGH JET TENGAH**: C10, C13, C16 D9 must be ON together
2. **FLOWER**: C1, C2 D9 must be ON together  
3. **SWING**: C15, C16 D10 must be ON together

These are EFFECT TYPE combos, not decoder number combos!

---

## VIOLATIONS FOUND

**Total violations**: 18

### Breakdown:
- **HIGH JET TENGAH violations**: 5 instances
  - Step 26, 33: C13+C16 ON but C10 OFF
  - Step 28, 29: C16 ON alone (C10, C13 OFF)
  - Step 30: C13 ON alone (C10, C16 OFF)
  
- **SWING violations**: 13 instances
  - Steps 2, 7, 8, 9, 12, 14, 19, 22, 23, 24, 28, 29, 30
  - Pattern: C15 D10 ON but C16 D10 OFF
  
- **FLOWER violations**: 0 (already correct)

---

## FIXES APPLIED

**Script**: `fix_show4_effect_combos.py`

### Total fixes: 21

### Rules enforced:
1. ✅ **HIGH JET TENGAH**: C10, C13, C16 D9 always together
2. ✅ **FLOWER**: C1, C2 D9 always together
3. ✅ **SWING**: C15, C16 D10 always together

### Examples of fixes:
- Step 2: D10 = 0x4001 (C1+C15) → 0xC001 (C1+C15+C16)
- Step 26: D9 = 0x9500 (C8+C10+C13) → 0x9700 (C8+C10+C13+C16) - HIGH JET complete
- Step 28: D9 = 0xC000 (C15+C16) → 0xD200 (C10+C13+C16) - HIGH JET complete
- Step 30: D9 = 0x1800 (C12+C13) → 0x9A00 (C10+C12+C13+C16) - HIGH JET complete

---

## VERIFICATION

**Script**: `check_show4_effect_combos.py`

### After fixes:
```
✅ NO VIOLATIONS FOUND!
All effect combos are correct:
  - HIGH JET TENGAH: C10, C13, C16 D9 always together
  - FLOWER: C1, C2 D9 always together
  - SWING: C15, C16 D10 always together
```

---

## FILE HASHES

### Original (before fix):
- MD5: `142DA3486DE71C91A3BAC944B3B17836` (Windows)
- MD5: `5273E33782FDAFC86E29627CC557C88E` (Python/Linux line endings)

### Fixed version:
- MD5: `2964171225FC0C1293E17D469E7F90F6` (Windows line endings)
- Python reported: `84F35A8A3DC4840DFA4F3743A807BE57` (Linux line endings)

### Backup location:
- ✅ `c:\projectwater\projectwater mqtt\backup monas\standalone_11DECODER_16CH\show4_data.h`
- MD5: `2964171225FC0C1293E17D469E7F90F6` ✓

---

## SHOW 4 FORMAT

Show 4 uses **OLD format** (different from Shows 1-3):
- Array: `const uint16_t show4Data[44][11][2]`
- 44 steps × 11 decoders × 2 uint16_t values
- Each decoder has 2 uint16_t: first for channels 1-16 (bit-packed), second for extended data
- Bit encoding: bit 0 = CH1, bit 1 = CH2, ... bit 15 = CH16
- 0xFFFF = all 16 channels ON at 255

---

## SUMMARY

✅ **Show 4 EFFECT COMBO RULES FIXED**
- All HIGH JET TENGAH violations corrected (C10+C13+C16 D9)
- All SWING violations corrected (C15+C16 D10)
- FLOWER already correct (C1+C2 D9)
- 0 violations remaining
- Backed up to `backup monas\standalone_11DECODER_16CH\`
- Ready for compilation and upload to ESP32

**Effect combos based on design image are now enforced correctly!** 🎉

---

## DESIGN IMAGE REFERENCE

From the user's design image, the effect combos are:

1. **HIGH JET TENGAH** (box merah #1): C10, C13, C16 D9 - 3 pompa tengah
2. **HIGH JET KIRI+KANAN** (box biru #2): C8 D9 + C4 (kapal)
3. **SWING** (box hijau #3): C15, C16 D10 (4 swing boxes total)
4. **JARI** (box orange #4): C9 D9
5. **JARI KANAN** (box #5): C1 D10
6. **ROTARY KIRI+KANAN** (box cyan #6): C16 D8 (keduanya)
7. **FLOWER** (box pink #7): C1, C2 D9
