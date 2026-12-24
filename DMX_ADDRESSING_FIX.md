# DMX Addressing Fix - Semua Decoder Ikut Nyala

## Problem
```
Effect 9 → Channel 1 | RGB=(255,0,0) | DMX=1-3 | LED should blink!
Effect 9 → Channel 1 | RGB=(0,0,255) | DMX=1-3 | LED should blink!
```

Serial monitor SUDAH BENAR (hanya Channel 1 yang berubah), tapi **semua decoder fisik ikut nyala effect police**!

## Root Cause Analysis

### Issue 1: DMX Data Not Cleared
**Code sebelumnya** hanya update channel yang active, tapi **tidak clear channel yang inactive**:
```cpp
// SALAH: Channel inactive masih punya data RGB dari sebelumnya
if (channels[i].active) {
  dmxData[dmxBase + 1] = r;  // Update RGB
} else {
  dmxData[dmxBase + 1] = 0;  // Set 0
}
```

**Masalah:** Loop ini jalan untuk SEMUA 210 channels, jadi semua channel dapat DMX data (walau 0). Decoder fisik masih terima signal.

### Issue 2: DMX Hardware Addressing
Kemungkinan besar **semua decoder fisik** di-set ke **DMX address yang sama** (default address 1).

**Konsep DMX Addressing:**
```
ESP32 kirim DMX universe (1-512 channels)
┌─────────────────────────────────────────┐
│ Ch1  Ch2  Ch3  Ch4  Ch5  Ch6  ... Ch512 │
└─────────────────────────────────────────┘
     ↓    ↓    ↓
  Decoder 1    Decoder 2    Decoder 3
  (Addr 1-3)   (Addr 4-6)   (Addr 7-9)
```

**Jika semua decoder di-set address 1:**
```
ESP32 kirim DMX: Ch1=255, Ch2=0, Ch3=0 (Red)
┌─────────────────────────┐
│ Ch1=255  Ch2=0  Ch3=0   │
└─────────────────────────┘
     ↓        ↓      ↓
  Decoder 1  ← reads Ch1,2,3 → RED ✓
  Decoder 2  ← reads Ch1,2,3 → RED ✗ (WRONG!)
  Decoder 3  ← reads Ch1,2,3 → RED ✗ (WRONG!)
```

Semua decoder baca channel 1-3 yang sama!

## Solution Applied

### Fix 1: Clear ALL DMX Before Update
```cpp
// Clear ALL DMX channels first (important!)
for (int i = 1; i <= 512; i++) {
  dmxData[i] = 0;
}

// Then update ONLY active channels
for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
  if (channels[i].active && channels[i].isLamp) {
    int dmxBase = (i - 1) * 3;
    dmxData[dmxBase + 1] = r;
    dmxData[dmxBase + 2] = g;
    dmxData[dmxBase + 3] = b;
  }
}
```

### Fix 2: Turn OFF All Channels When Starting Effect
```cpp
void handleEffectCommand(...) {
  // Turn off ALL channels first
  for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
    channels[i].active = false;
    channels[i].r = 0;
    channels[i].g = 0;
    channels[i].b = 0;
  }
  
  // Then activate ONLY target channel
  currentEffect = effect;
  effectTargetChannel = absoluteChannel;
  channels[effectTargetChannel].active = true;
}
```

### Fix 3: Added DMX Output Debug
```cpp
DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0
```
Sekarang bisa lihat DMX channels mana saja yang dikirim dengan value berapa.

## Expected Serial Output

**Saat start effect Decoder 1 Channel 1:**
```
Effect: Decoder=1, Ch=1 (Abs=1), Effect=9
✓ Effect 9 started on channel 1 only (all others OFF)
Effect 9 → Channel 1 | RGB=(255,0,0) | DMX=1-3 | LED should blink!
DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0
Effect 9 → Channel 1 | RGB=(0,0,255) | DMX=1-3 | LED should blink!
DMX Output [1-30]: Ch1=0 Ch2=0 Ch3=255
```

**Yang HARUS terjadi:**
- ✅ Serial print HANYA Channel 1 berubah
- ✅ DMX output HANYA Ch1,2,3 ada value (sisanya 0)
- ✅ **Decoder 1** lamp nyala police effect
- ✅ **Decoder 2-7** tetap mati

## Hardware Check: DMX Addressing

**PENTING!** Cek address decoder fisik Anda:

### Decoder DMX RGB Lamp Typical Settings:
```
Decoder 1: DMX Address = 1   (channel 1,2,3)
Decoder 2: DMX Address = 4   (channel 4,5,6)
Decoder 3: DMX Address = 7   (channel 7,8,9)
Decoder 4: DMX Address = 10  (channel 10,11,12)
Decoder 5: DMX Address = 13  (channel 13,14,15)
Decoder 6: DMX Address = 16  (channel 16,17,18)
Decoder 7: DMX Address = 19  (channel 19,20,21)
```

**Cara Set DMX Address di Decoder:**
1. Matikan decoder
2. Cari DIP switch / rotary encoder di decoder
3. Set address sesuai tabel di atas
4. Nyalakan decoder
5. Ulangi untuk semua 7 decoder

**Jika address salah:**
- Semua decoder akan respond ke DMX channel yang sama
- Effect akan nyala di semua decoder
- **FIX:** Set ulang address di setiap decoder fisik!

## Testing Steps

### 1. Upload Code Baru
```
Arduino IDE → Upload ke ESP32
```

### 2. Test Effect
```cmd
cd c:\projectwater\projectwater mqtt
TEST_MQTT_LOCAL.bat → option 5
```

Web: Decoder 1 Channel 1 → Effect Police

### 3. Check Serial Monitor
```
Effect 9 → Channel 1 | RGB=(255,0,0) | DMX=1-3 | LED should blink!
DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0     ← HANYA Ch1-3 ada value!
```

### 4. Check Physical Lamps
- **Decoder 1** lamp → Nyala red/blue alternating ✓
- **Decoder 2-7** → Tetap mati ✓

### 5. Jika Masih Semua Decoder Nyala
**Kemungkinan:**
1. ❌ Address decoder fisik salah (semua set address 1)
2. ❌ Wiring DMX daisy chain salah
3. ❌ DMX terminator kurang (120Ω resistor di decoder terakhir)

**Fix:**
- Set ulang DMX address di setiap decoder (lihat manual decoder)
- Pastikan wiring: ESP32 → Decoder 1 → Decoder 2 → ... → Decoder 7
- Pasang DMX terminator 120Ω di Decoder 7 (decoder terakhir)

## DMX Wiring Diagram

```
ESP32 MAX3485          Decoder 1        Decoder 2        Decoder 7
              A →→→ XLR-IN  XLR-OUT →→ XLR-IN  XLR-OUT ... XLR-IN + 120Ω
              B →→→         (daisy)             (daisy)     (terminator)
           
DMX Addresses:
Decoder 1 = Address 1 (reads Ch 1,2,3)
Decoder 2 = Address 4 (reads Ch 4,5,6)
...
Decoder 7 = Address 19 (reads Ch 19,20,21)
```

## What Changed

### File: `esp32_dmx_mqtt.ino`

1. ✅ `handleEffectCommand()` - Clear all channels before starting effect
2. ✅ `updateDMX()` - Clear ALL DMX buffer (512 channels) before update
3. ✅ `updateDMX()` - Only update active channels (not all 210)
4. ✅ Added DMX output debug (print DMX Ch1-30 values)

## Expected Behavior

### Software Level (Serial Monitor):
- ✅ "Effect 9 → Channel 1" (hanya channel 1)
- ✅ "DMX Output [1-30]: Ch1=255 Ch2=0 Ch3=0" (hanya DMX 1-3 ada value)

### Hardware Level (Physical):
- ✅ **IF decoder addressing BENAR:** Hanya Decoder 1 nyala
- ❌ **IF decoder addressing SALAH (semua address 1):** Semua decoder ikut nyala

## Next Steps

1. **Upload code** → Test
2. **Cek serial monitor** → Pastikan output "DMX Output [1-30]: Ch1=... Ch2=... Ch3=..."
3. **Cek physical lamps**:
   - Jika **hanya Decoder 1 nyala** → ✅ SELESAI!
   - Jika **semua decoder nyala** → ❌ Set ulang DMX address di decoder fisik

---
**Status**: ✅ Software fixed, hardware addressing may need check
**Date**: 2024-11-17
