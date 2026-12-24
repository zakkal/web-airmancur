# RGB Order Calibration Guide

## Problem
```
Effect Police: RGB=(255,0,0) Red
DMX Output: Ch3=255   ← Should be Ch1!

Effect Police: RGB=(0,0,255) Blue  
DMX Output: Ch1=255   ← Should be Ch3!
```

**RGB mapping terbalik!** Red seharusnya DMX Ch1, tapi masuk ke Ch3.

## Root Cause
Decoder DMX berbeda manufacturer menggunakan **channel order berbeda**:
- **RGB**: Ch1=Red, Ch2=Green, Ch3=Blue (standard)
- **BGR**: Ch1=Blue, Ch2=Green, Ch3=Red (reversed)
- **GRB**: Ch1=Green, Ch2=Red, Ch3=Blue (alternative)

## Solution: RGB Order Configuration

### Step 1: Test Current Order

**Upload code** dengan setting default (RGB):
```cpp
#define RGB_ORDER RGB_ORDER_RGB  // Line ~73
```

**Test dari web:**
1. Decoder 1, Channel 1
2. Set color: **Pure RED** (255, 0, 0)
3. Check lampu fisik:
   - ✅ Nyala **MERAH** → Order BENAR (RGB)
   - ❌ Nyala **BIRU** → Order salah (BGR)
   - ❌ Nyala **HIJAU** → Order salah (GRB)

### Step 2: Fix Order (Jika Salah)

**Jika lampu nyala BIRU padahal kirim RED:**
```cpp
#define RGB_ORDER RGB_ORDER_BGR  // Change to BGR
```

**Jika lampu nyala HIJAU padahal kirim RED:**
```cpp
#define RGB_ORDER RGB_ORDER_GRB  // Change to GRB
```

Upload ulang → Test lagi sampai warna benar.

### Step 3: Verify All Colors

Test 3 warna pure:
```
Web → Set Color:
1. RED   (255, 0, 0)   → Lamp harus MERAH
2. GREEN (0, 255, 0)   → Lamp harus HIJAU
3. BLUE  (0, 0, 255)   → Lamp harus BIRU
```

Jika semua warna **match**, RGB order sudah benar! ✅

## RGB Order Options

### RGB_ORDER_RGB (Standard)
```
DMX Ch1 = Red (255,0,0)
DMX Ch2 = Green (0,255,0)  
DMX Ch3 = Blue (0,0,255)
```
**Dipakai oleh:** Most European DMX fixtures, generic Chinese RGB par lights

### RGB_ORDER_BGR (Reversed)
```
DMX Ch1 = Blue (0,0,255)
DMX Ch2 = Green (0,255,0)
DMX Ch3 = Red (255,0,0)
```
**Dipakai oleh:** Some Chinese RGB LED strips, specific par light models

### RGB_ORDER_GRB (Alternative)
```
DMX Ch1 = Green (0,255,0)
DMX Ch2 = Red (255,0,0)
DMX Ch3 = Blue (0,0,255)
```
**Dipakai oleh:** WS2812-based DMX decoders, addressable LED strips

## Testing Commands

### From Arduino Serial Monitor:
```
RGB Order: RGB (Ch1=R, Ch2=G, Ch3=B)   ← Current order
```

### From Effect Test:
```
Effect 9 → Channel 1 | RGB=(255,0,0) | DMX=1-3 | LED should blink!
DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0
```

**Expected:**
- RGB=(255,0,0) → Ch1=255 (Red in Ch1) ✅
- Physical lamp: **MERAH** ✅

**Actual (if wrong order):**
- RGB=(255,0,0) → Ch3=255 (Red in Ch3) ❌
- Physical lamp: **BIRU** ❌

## Quick Fix Guide

| **Kirim RED, Nyala** | **RGB Order Setting** |
|----------------------|----------------------|
| MERAH ✅             | `RGB_ORDER_RGB` (benar!) |
| BIRU ❌              | `RGB_ORDER_BGR` (ganti ke ini) |
| HIJAU ❌             | `RGB_ORDER_GRB` (ganti ke ini) |

## Code Location

**File:** `c:\projectwater\projectwater mqtt\esp32_dmx_4channel\esp32_dmx_mqtt\esp32_dmx_mqtt.ino`

**Line ~73-86:**
```cpp
// ===== RGB Channel Order =====
#define RGB_ORDER_RGB  0  // Standard
#define RGB_ORDER_BGR  1  // Reversed
#define RGB_ORDER_GRB  2  // Alternative

// ⚠️ GANTI INI SESUAI DECODER ANDA
#define RGB_ORDER RGB_ORDER_RGB  // ← Edit this line
```

**Change options:**
- `RGB_ORDER_RGB` → Standard (default)
- `RGB_ORDER_BGR` → Reversed (swap R↔B)
- `RGB_ORDER_GRB` → Alternative (swap R↔G)

## Testing Procedure

### Test 1: Upload Default (RGB)
```
1. Set: #define RGB_ORDER RGB_ORDER_RGB
2. Upload to ESP32
3. Web → Decoder 1 Ch 1 → Color RED (255,0,0)
4. Check lamp color
```

**Result:**
- ✅ Lamp RED → Order correct, done!
- ❌ Lamp BLUE → Go to Test 2
- ❌ Lamp GREEN → Go to Test 3

### Test 2: Try BGR
```
1. Set: #define RGB_ORDER RGB_ORDER_BGR
2. Upload to ESP32
3. Web → Decoder 1 Ch 1 → Color RED (255,0,0)
4. Check lamp color
```

**Result:**
- ✅ Lamp RED → Order correct, done!
- ❌ Still wrong → Go to Test 3

### Test 3: Try GRB
```
1. Set: #define RGB_ORDER RGB_ORDER_GRB
2. Upload to ESP32
3. Web → Decoder 1 Ch 1 → Color RED (255,0,0)
4. Check lamp color
```

**Result:**
- ✅ Lamp RED → Order correct, done!

## Final Verification

Once RGB order is correct, test **Police Effect**:
```
Web → Decoder 1 Ch 1 → Effect Police
```

**Expected:**
- Lamp alternates: RED → BLUE → RED → BLUE
- NOT: BLUE → RED (that would be wrong order)

**Serial Monitor:**
```
Effect 9 → Channel 1 | RGB=(255,0,0) | DMX=1-3
DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0     ← RED in Ch1
Effect 9 → Channel 1 | RGB=(0,0,255) | DMX=1-3
DMX Output [1-30]: Ch1=0 Ch2=0 Ch3=255     ← BLUE in Ch3
```

**Physical Lamp:**
- RED when RGB=(255,0,0) ✅
- BLUE when RGB=(0,0,255) ✅

## Decoder Documentation

**Check decoder manual** untuk tahu RGB order:
- Manual biasanya tulis "DMX Channel Assignment"
- Contoh manual standard:
  ```
  Ch1: Red (0-255)
  Ch2: Green (0-255)
  Ch3: Blue (0-255)
  ```
  → Pakai `RGB_ORDER_RGB`

- Contoh manual reversed:
  ```
  Ch1: Blue (0-255)
  Ch2: Green (0-255)
  Ch3: Red (0-255)
  ```
  → Pakai `RGB_ORDER_BGR`

## Common Decoder Models

### RGB Order (Standard):
- Showtec LED PAR 64
- American DJ Mega Par Profile
- Chauvet SlimPAR Pro
- Generic European fixtures

### BGR Order (Reversed):
- Chinese no-name RGB PAR lights
- Some LED strips with DMX decoder
- Older RGB moving heads

### GRB Order (Alternative):
- WS2812B DMX decoders
- Pixel LED tape DMX controllers
- Some RGB laser lights

## Notes
- RGB order **sama untuk semua 7 decoders** (jika pakai decoder yang sama)
- Jika **mixed decoders** (beda order), perlu code custom per decoder
- **Most common:** RGB (standard) dan BGR (Chinese fixtures)

---
**Status**: Configuration added, test RGB order now
**Date**: 2024-11-17
