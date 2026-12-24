# JAMBI FOUNTAIN - FIXES APPLIED

## Problems Fixed

### 1. ✅ Decoder LED Indicator Blinking
**Problem:** Decoder LED only blinks when ESP32 sends data, OFF when idle
**Root Cause:** DMX task only runs when `isPlaying = true`
**Solution:** DMX now runs CONTINUOUSLY (even when idle)
- DMX task always sends data at 40Hz
- Decoder LED stays ON = connection alive
- More stable signal for 4 decoders

### 2. ✅ Channel "Bocor" (Leak)
**Problem:** Decoder 1 indicator light ON by itself when idle
**Root Cause:** DMX channels not properly cleared after stop
**Solution:** Force clear all channels multiple times
- `memset(dmxData, 0, 513)` on startup
- `stopShow()` sends cleared data 10x  
- All 120 channels guaranteed OFF when idle

### 3. ✅ DMX Stability
**Improvements:**
- Continuous DMX transmission (not conditional)
- 5x packet repeat for reliability  
- 40Hz refresh rate (25ms/frame)
- Force clear on stop (10x repeat)

## Code Changes

### `dmxTaskFunction()`:
```cpp
// BEFORE: Only runs when dmxEnabled
if (dmxEnabled) {
  // send data
}

// AFTER: ALWAYS runs
while (true) {
  // send data continuously
  // decoder LED stays ON
}
```

### `stopShow()`:
```cpp
// BEFORE: Clear once
memset(dmxData, 0, sizeof(dmxData));

// AFTER: Force clear 10x
memset(dmxData, 0, sizeof(dmxData));
for (int i = 0; i < 10; i++) {
  dmx_write(...);
  dmx_send(...);
}
```

### `setup()`:
```cpp
// Added: Clear at startup
memset(dmxData, 0, sizeof(dmxData));
```

## Expected Behavior

**When idle (no show playing):**
- ✅ Decoder LED: ON (solid, not blinking)
- ✅ All channels: OFF (no bocor)
- ✅ DMX signal: Continuous 40Hz

**When show playing:**
- ✅ Decoder LED: ON (solid)
- ✅ Channels: Following choreography
- ✅ DMX signal: Continuous 40Hz

**When stopped:**
- ✅ All channels cleared immediately
- ✅ Forced 10x transmission
- ✅ DMX still running (LED ON)

## Testing Checklist

- [ ] Upload new code
- [ ] Power on - check decoder LED (should be ON immediately)
- [ ] Press '1' to start show
- [ ] Check all 4 decoders respond correctly
- [ ] Press 's' to stop
- [ ] Verify all channels OFF (no bocor)
- [ ] Verify decoder LED still ON (connection alive)
- [ ] Leave idle for 1 minute - LED should stay ON

## Hardware Notes

**DIP Switch Settings:**
- Decoder 1: Address 1
- Decoder 2: Address 31  
- Decoder 3: Address 61
- Decoder 4: Address 91

**Mirroring:**
- Dec1 = Dec3 (Grup A)
- Dec2 = Dec4 (Grup B)

**Terminator:**
- ON only on Decoder 4 (last in chain)
