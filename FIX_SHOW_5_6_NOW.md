semua# 🔧 FIX SHOW 5 & 6 - ACTION PLAN

**Goal:** Enable Show 5 & 6 choreography (audio + pompa/lampu)

---

## ✅ GOOD NEWS!

**show5_data.h sudah LENGKAP dan BENAR!** ✅

File sudah punya:
- ✅ `const int show5Duration = 169;`
- ✅ `const int show5StepCount = 829;`
- ✅ `const ShowStep show5Steps[] PROGMEM = { ... };` (829 steps)

**Tapi ESP32 code mencari:**
- ❌ `SHOW5_STEPS` (tidak ada, yang ada: `show5StepCount`)
- ❌ `show5Data` (tidak ada, yang ada: `show5Steps`)

---

## 🔧 FIXES NEEDED:

### Fix 1: Add Missing Constants
Tambah di show5_data.h dan show6_data.h:
```cpp
#define SHOW5_STEPS 829  // Alias untuk show5StepCount
```

### Fix 2: Update ESP32 Variable Names
ESP32 code harus pakai nama yang benar:
- Pakai: `show5Steps` (bukan `show5Data`)
- Pakai: `show6Steps` (kalau ada di show6_data.h)

### Fix 3: Check show6_data.h Format
Verify format show6_data.h benar atau perlu fix.

---

## 📋 STEP-BY-STEP:

1. ✅ Add `#define SHOW5_STEPS` ke show5_data.h
2. ✅ Check show6_data.h format
3. ✅ Add `#define SHOW6_STEPS` ke show6_data.h (if needed)
4. ✅ Update ESP32: `show5Data` → `show5Steps`
5. ✅ Update ESP32: `show6Data` → `show6Steps`
6. ✅ Uncomment `#include "show5_data.h"`
7. ✅ Uncomment `#include "show6_data.h"`
8. ✅ Re-enable Show 5 & 6 handlers
9. ✅ Compile test
10. ✅ Upload to ESP32

---

**Let's do it! 🚀**
