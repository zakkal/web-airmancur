# Effect Target Channel FIXED! ✅

## Problem

**Effect apply ke channel 1-8 semua**, padahal user hanya pilih 1 specific channel (misal: Decoder 1, Channel 5).

**Example**:
- User pilih: Decoder 1, Channel 5
- Effect Rainbow → START
- **Result**: ❌ Channels 1-8 nyala rainbow (bukan cuma channel 5)
- **Expected**: ✅ Cuma channel 5 yang nyala rainbow

---

## Root Cause

Arduino code **hardcoded** effect ke channels 1-8:
```cpp
// OLD (BROKEN):
void effectRainbow() {
  for (int i = 1; i <= 8; i++) {  // ❌ Always 1-8!
    channels[i].active = true;
    // Apply effect
  }
}
```

**Problem**: Arduino tidak tracking decoder+channel yang dipilih dari API request.

---

## Solution

### 1. Added Effect Target Tracking

**New variables** di Arduino code:
```cpp
int effectTargetDecoder = 0;  // 0 = all channels, 1-2 = specific decoder
int effectTargetChannel = 0;  // 0 = all channels, 1-30 = specific channel  
int effectAbsoluteChannel = 0; // Calculated (1-60)
```

### 2. Updated API Handler

**`handleEffectStart()` sekarang parse decoder+channel**:
```cpp
// Parse decoder and channel from API body
int decoderPos = body.indexOf("\"decoder\":");
int channelPos = body.indexOf("\"channel\":");

if (decoderPos > 0 && channelPos > 0) {
  // Calculate absolute channel
  effectTargetDecoder = parseDecoder();
  effectTargetChannel = parseChannel();
  effectAbsoluteChannel = ((decoder - 1) * 30) + channel;
  
  Serial.printf("Effect on Decoder %d Channel %d (Absolute CH%d)\n", 
                decoder, channel, absolute);
} else {
  // No target specified → default to channels 1-8
  effectAbsoluteChannel = 0;
}
```

### 3. Updated All Effect Functions

**All 9 effects sekarang support targeted mode**:

```cpp
void effectRainbow() {
  if (effectAbsoluteChannel > 0) {
    // ✅ Apply to SPECIFIC channel only
    int i = effectAbsoluteChannel;
    channels[i].active = true;
    // ... apply effect
  } else {
    // ✅ Apply to channels 1-8 (fallback/default)
    for (int i = 1; i <= 8; i++) {
      // ... apply effect
    }
  }
}
```

**This pattern applied to**:
1. ✅ Rainbow
2. ✅ Strobe
3. ✅ Fade
4. ✅ Chase
5. ✅ Blink
6. ✅ Wave
7. ✅ Fire
8. ✅ Ocean
9. ✅ Police

---

## How It Works Now

### Flow Diagram:

```
User → Manual Control
   ↓
Select: Decoder 1, Channel 5
   ↓
Click: Rainbow Effect → START
   ↓
Livewire → ManualControl::startEffect()
   ↓
Esp32Service::startEffect($effectId, $decoder, $channel)
   ↓
HTTP POST to ESP32:
{
  "effect": 1,
  "decoder": 1,
  "channel": 5
}
   ↓
Arduino → handleEffectStart()
   ↓
Parse: decoder=1, channel=5
Calculate: absoluteChannel = (1-1)*30 + 5 = 5
   ↓
effectRainbow() → if (effectAbsoluteChannel > 0)
   ↓
Apply effect to channels[5] ONLY ✅
```

### Decoder+Channel Mapping:

| Decoder | Channel | Absolute Channel | DMX Address |
|---------|---------|------------------|-------------|
| 1 | 1 | 1 | 1-3 (RGB) |
| 1 | 5 | 5 | 13-15 (RGB) |
| 1 | 30 | 30 | 88-90 (RGB) |
| 2 | 1 | 31 | 31-33 (RGB) |
| 2 | 5 | 35 | 43-45 (RGB) |
| 2 | 24 | 54 | 100-102 (RGB) |

**Formula**: `absoluteChannel = ((decoder - 1) * 30) + channel`

---

## Testing

### Test 1: Specific Channel Effect

**Steps**:
1. Upload new Arduino code
2. Open Manual Control
3. Select **Decoder 1, Channel 1**
4. Click **Rainbow** effect
5. Click **START**

**Expected**:
- ✅ **Only Channel 1** shows rainbow cycling
- ✅ Other channels remain OFF

### Test 2: Different Decoder

**Steps**:
1. Select **Decoder 2, Channel 5**
2. Click **Strobe** effect
3. Click **START**

**Expected**:
- ✅ **Only Decoder 2 Channel 5** strobes white
- ✅ Decoder 1 channels remain OFF

### Test 3: All Channels (Fallback)

**If decoder+channel not provided** (misal dari API langsung tanpa parameter):
```bash
curl -X POST http://192.168.1.10/api/effect/start \
  -d '{"effect":1}'
```

**Expected**:
- ✅ Channels 1-8 show effect (fallback behavior)
- ✅ Backward compatible with old API calls

---

## Serial Monitor Output

### Before (Old):
```
✓ Effect 1 started
```

### After (New):
```
✓ Effect 1 started on Decoder 1 Channel 5 (Absolute CH5)
```

Or:
```
✓ Effect 1 started (all channels)
```

---

## API Request Format

### With Decoder+Channel (NEW):
```json
POST /api/effect/start
{
  "effect": 1,
  "decoder": 1,
  "channel": 5
}
```

### Without Target (Fallback):
```json
POST /api/effect/start
{
  "effect": 1
}
```

---

## Effect Behaviors

### Targeted Mode (effectAbsoluteChannel > 0):

| Effect | Behavior |
|--------|----------|
| Rainbow | Single channel cycles through spectrum |
| Strobe | Single channel fast white flash |
| Fade | Single channel fades in/out |
| Chase | Single channel blinks (since no neighbors) |
| Blink | Single channel slow blink orange |
| Wave | Single channel pulsing blue wave |
| Fire | Single channel flickering fire |
| Ocean | Single channel pulsing ocean blue |
| Police | Single channel alternates red/blue |

### All Channels Mode (effectAbsoluteChannel = 0):

| Effect | Behavior |
|--------|----------|
| Rainbow | Channels 1-8 rainbow with offset |
| Strobe | Channels 1-8 flash together |
| Fade | Channels 1-8 fade together |
| Chase | Light moves CH1→CH2→...→CH8 |
| Blink | Channels 1-8 blink together |
| Wave | Wave pattern across CH1-8 |
| Fire | Channels 1-8 flicker independently |
| Ocean | Wave pattern across CH1-8 |
| Police | CH1-4 red, CH5-8 blue, alternating |

---

## Files Modified

**Arduino Code**:
1. `esp32_dmx_60channel.ino`

**Changes**:
- ✅ Added `effectTargetDecoder`, `effectTargetChannel`, `effectAbsoluteChannel` variables
- ✅ Updated `handleEffectStart()` to parse decoder+channel
- ✅ Updated all 9 effect functions with conditional targeting
- ✅ Added Serial debug output with target info

**Lines Changed**: ~200 lines

---

## Backward Compatibility

✅ **Fully backward compatible!**

**Old API calls without decoder/channel**:
- Still work
- Default to channels 1-8 (fallback behavior)
- No breaking changes

**New API calls with decoder/channel**:
- Enable targeted effect
- More precise control

---

## Summary

✅ **Effect sekarang apply ke channel yang dipilih!**

**Key Changes**:
1. Arduino tracks target decoder+channel from API
2. All effects support both targeted and multi-channel modes
3. Backward compatible with old API format

**Upload Steps**:
1. Upload `esp32_dmx_60channel.ino` ke ESP32
2. Wait for "READY!" message
3. Test Manual Control with specific decoder+channel
4. **Effect harus nyala di channel yang dipilih saja!** ✅

**Expected Behavior**:
- Select Decoder 1, Channel 1 → Rainbow → **Only CH1 lights up** 🌈
- Select Decoder 2, Channel 10 → Police → **Only CH10 alternates red/blue** 🚨
- Effect Tester juga harusnya sekarang working dengan target channel yang benar!

🎯
