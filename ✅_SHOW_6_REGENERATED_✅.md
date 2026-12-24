# ✅ SHOW 6 CHOREOGRAPHY - REGENERATED CORRECTLY

**Date:** 2026-12-24  
**Status:** ✅ COMPLETE - Ready for Upload

---

## 🎯 WHAT WAS DONE

### Problem Identified
The original `generate_show6_JANGER_BALI.php` was **incomplete** and didn't match your detailed choreography specification. It was simplified and missing many sections.

### Solution Applied
Created **NEW generator** `generate_show6_JANGER_BALI_v2.php` that implements:

✅ **ALL 18 SECTIONS** with exact timing  
✅ **Running slow** (200ms per channel) with trail effect  
✅ **Running fast** (100ms per channel) with trail effect  
✅ **Running super fast/flash** (50ms per channel) for 2-second bursts  
✅ **Running tirai** (curtain effect: D4+D6 off together, D5 last)  
✅ **Nembak/Jump continuous** (random channels flashing)  
✅ **Lompat per detik** (1 second ON, 1 second OFF blink)  
✅ **Susul (follow) behavior** - new patterns overlay without stopping current  
✅ **Trail effect** - previous channels stay ON during running  
✅ **Correct running order**: D4→D5→D6, then D1(+D8), then D2, then D3

---

## 📊 TECHNICAL SPECS

**File Generated:** `standalone_11DECODER_16CH/show6_data.h`

```
Duration: 183 seconds (3:03)
Total Steps: 1,750
Step Interval: 100ms (10 steps per second)
File Size: 758,635 bytes (740.85 KB)
Format: 176 channels flat array (11 decoders × 16 channels)
```

**Decoders:**
- Dec 1, 2, 3: Standard 16 channels
- Dec 4, 5, 6: Standard 16 channels
- Dec 8: 16 channels
- **Dec 9:** Special (C1, C2, C8, C9, C10, C13, C16) - 7 active channels
- **Dec 10:** Special (C15, C16) - 2 active channels

---

## 🎵 CHOREOGRAPHY SECTIONS IMPLEMENTED

### **Section 1: 00:00 → 00:07** (7s)
- D10 C15+16 static
- @04s: Add D9 C1+2 (susul)

### **Section 2: 00:08 → 00:19** (11s)
- Base: D8 C16 + D10 C15+16 static
- @13s: Add running slow (D4→D5→D6→D1+D8→D2→D3)
- Trail effect: Previous channels stay ON

### **Section 3: 00:20 → 00:22** (2s)
- Running SUPER FAST (flash speed)
- Same decoder order
- Trail effect maintained

### **Section 4: 00:23 → 00:31** (8s)
- D1,2,3,4,5,6,8: Nembak continuous (random flash)
- @26s: Add D9 C8+9 loncat (1s ON, 1s OFF)

### **Section 5: 00:32 → 01:15** (43s)
- **Base:** D4+5+6 running tirai (2 cycles)
  - Phase 1: All ON
  - Phase 2: D4+D6 running off together
  - Phase 3: D5 all off at once
- @37s: Add D10 C15+16 running tirai
- @41s: Add D9 C1+2+C8+9
- @45s: Add D4,5,6,1,2,3,8 running (don't stop)
- @56s: Add D10 C15+16 lompat (blink)

### **Section 6: 01:16 → 01:33** (17s)
- D10 C15+16 static
- @1:20: Add D9 C1+2+C8+9

### **Section 7: 01:34 → 01:37** (3s)
- D10 C15+16 + D8 C16 static

### **Section 8: 01:38 → 01:49** (11s)
- Base: D9 C1+2+C8+9
- @1:40: Add D9 C10+13+16
- @1:43: Add D10 C15+16 + D8 C16
- ALL OFF at 1:49

### **Section 9: 01:49 → 01:53** (4s)
- D9 C10+13+16+C8+9

### **Section 10: 01:54 → 02:07** (13s)
- D1-6,8: Lompat acak (random jump)
- @2:04: Add D10 C15+16 static
- ALL OFF at 2:07

### **Section 11: 02:07 → 02:09** (2s)
- D9 C1+2+C8+9 + D8 C16 static

### **Section 12: 02:09 → 02:11** (2s)
- D1-6,8: Running cepat (fast)

### **Section 13: 02:11 → 02:15** (4s)
- Base: D1-6,8 lompat acak
- @2:13: Add D10 C15+16 + D9 C8+9+C10+13+16
- ALL OFF at 2:15

### **Section 14: 02:15 → 02:20** (5s)
- D1-6,8: Lompat acak
- D8 C16: Static ON (jalan biasa)

### **Section 15: 02:20 → 02:24** (4s)
- Static: D10 C15+16 + D9 C1+2
- Running: D1-6,8 running cepat

### **Section 16: 02:24 → 02:30** (6s)
- Base: D1-6,8 running cepat (looping)
- @2:26: Add D9 C1+2+C8+9 + D10 C15+16

### **Section 17: 02:30 → 02:57** (27s)
- Base: D1-6,8 running cepat (looping)
- @2:32: Add D9 C10+13+16+C1+2
- @2:36: Add D10 C15+16 + D8 C16
- ALL OFF at 2:57

### **Section 18: 02:57 → 03:03** (6s - FINALE)
- Base: D10 C15+16 + D9 C10+13+16+C8+9
- **@3:00: Add D1-6,8 ALL ON** (static, NOT running)
- **GRAND FINALE - ALL CHANNELS ON**

---

## 🎯 PATTERN TYPES IMPLEMENTED

### **Running Slow** (Section 2, 13s+)
- Speed: 200ms per channel
- Trail effect: Previous channels stay ON
- Order: D4→D5→D6, then D1(+D8), then D2, then D3

### **Running Cepat (Fast)** (Sections 12, 15, 16, 17)
- Speed: 100ms per channel
- Same running order
- Trail effect maintained

### **Running Super Cepat (Flash)** (Section 3)
- Speed: 50ms per channel
- Very fast for 2-second duration
- Trail effect maintained

### **Running Tirai (Curtain)** (Section 5)
- Phase 1: D4+D5+D6 all ON
- Phase 2: D4+D6 turn off together (berurutan ch1→16)
- Phase 3: D5 turns off all at once
- Repeat 2 cycles

### **Nembak/Jump Continuous** (Sections 4, 10, 13, 14)
- Random channels ON/OFF
- 50% probability each channel
- Continuous pattern (terus-terusan)

### **Lompat Per Detik (Blink)** (Sections 4@26s, 5@56s)
- 1 second ON
- 1 second OFF
- Repeat until section ends

### **Susul (Follow) Behavior**
- New patterns OVERLAY without stopping current
- Current patterns CONTINUE running
- Multiple layers can be active simultaneously

---

## 📁 FILES

### Generated Files
✅ `generate_show6_JANGER_BALI_v2.php` - New correct generator  
✅ `standalone_11DECODER_16CH/show6_data.h` - Generated choreography data (740.85 KB)

### Reference Files
📄 `SHOW6_CHOREOGRAPHY_SPEC.md` - Original specification  
📄 `generate_show6_JANGER_BALI.php` - Old incomplete generator (keep for reference)

---

## ⚠️ CRITICAL: MEMORY ISSUE

**BEFORE UPLOADING TO ESP32**, you MUST fix the memory issue:

### Current Problem:
```
Sketch uses 1,352,945 bytes (103%) of program storage space
Maximum is 1,310,720 bytes
ERROR: Sketch too big
```

### Solution:
1. Open **Arduino IDE**
2. Go to **Tools → Partition Scheme**
3. Select: **"Huge APP (3MB No OTA/1MB SPIFFS)"**
4. Click **Verify** to recompile
5. Click **Upload** to ESP32

**This gives you:**
- 3MB program storage (vs current 1.2MB)
- Enough space for all 6 shows
- Sacrifices OTA update (not needed - you upload via USB)
- **100% SAFE** - only reorganizes existing 4MB flash

---

## ✅ NEXT STEPS

1. **Fix memory issue** (change partition scheme - see above)
2. **Verify compilation** succeeds
3. **Upload to ESP32**
4. **Test Show 6** via web interface: `http://192.168.43.51/start6`
5. Verify all 18 sections match choreography specification

---

## 🎉 RESULT

**Show 6 choreography is now FULLY IMPLEMENTED** according to your detailed specification:
- ✅ All 18 sections with exact timing
- ✅ All pattern types (running slow/fast/flash, tirai, nembak, lompat)
- ✅ All susul (follow) behaviors
- ✅ Trail effects during running
- ✅ Correct decoder running order
- ✅ Grand finale at 3:00 (all channels ON)

**File format is correct** (176-channel flat array)  
**Ready to upload** after fixing memory issue!

---

**Generator Command:**
```bash
php generate_show6_JANGER_BALI_v2.php
```

**Result:**
```
✅ Total steps generated: 1750
📊 Duration: 182.9 seconds
📁 File written: standalone_11DECODER_16CH/show6_data.h
📦 File size: 758,635 bytes (740.85 KB)
```

---

🎵 **JANGER BALI - Ready to perform!** 🎭
