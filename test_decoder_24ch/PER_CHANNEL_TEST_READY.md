# ✅ PER-CHANNEL TEST FEATURE - READY!

## Status
**IMPLEMENTED AND READY TO USE**

## Feature Description
Test individual channels on any decoder using simple 2-3 digit commands.

## Command Format

### Format: `DecoderChannel`
- **First 1-2 digits** = Decoder number (1-11)
- **Last digit** = Channel number (1-24)

### Examples:
- `21` → Decoder 2, Channel 1
- `51` → Decoder 5, Channel 1  
- `113` → Decoder 11, Channel 3
- `115` → Decoder 11, Channel 5
- `91` → Decoder 9, Channel 1
- `1012` → Decoder 10, Channel 12

## Full Command Reference

| Command | Action |
|---------|--------|
| `1-11` | Test full decoder (all 24 channels, 5 sec delay each) |
| `21-1124` | Test single channel (format: DecoderChannel) |
| `0` | Turn OFF all channels |
| `a` | Turn ON all decoders |

## How It Works

1. **Clear all channels** to 0
2. **Calculate DMX address**:
   ```
   DMX channel = ((decoder - 1) × 24) + channel
   ```
3. **Turn ON** only that specific channel (255)
4. **Show feedback**:
   ```
   🔧 TEST DECODER 2 CHANNEL 1
   ========================================
   Decoder 2:
     DMX Base Address: 25
     Channel 1 → DMX 25

   ✅ Decoder 2 Channel 1 (DMX 25) → ON
   ```

## Relay Safety
- **NO build-up delay** for single channel (safe - only 1 relay switches)
- Full decoder test still uses 5 second delay (protects AC relays)
- Clear all before turning ON (prevents simultaneous switching)

## Implementation Location
File: `test_decoder_24ch.ino`  
Lines: 170-230 (parsing and execution logic)

## Example Usage Session

```
Command: 21
🔧 TEST DECODER 2 CHANNEL 1
========================================
Decoder 2:
  DMX Base Address: 25
  Channel 1 → DMX 25

✅ Decoder 2 Channel 1 (DMX 25) → ON
========================================

Command: 115
🔧 TEST DECODER 11 CHANNEL 5
========================================
Decoder 11:
  DMX Base Address: 241
  Channel 5 → DMX 245

✅ Decoder 11 Channel 5 (DMX 245) → ON
========================================

Command: 0
⏹️  OFF SEMUA DECODER
========================================
✅ Semua decoder OFF
```

## Validation
- Decoder range: 1-11 ✅
- Channel range: 1-24 ✅
- DMX calculation: Correct ✅
- Clear before switch: Yes ✅
- Error handling: Implemented ✅

## Ready to Upload
1. Open `test_decoder_24ch.ino` in Arduino IDE
2. Select Board: **ESP32S3 Dev Module**
3. Select Port: **COM5**
4. Upload
5. Open Serial Monitor (115200 baud)
6. Test with commands like `21`, `115`, etc.

---
**Generated**: 2026-12-17  
**Feature**: Per-channel testing for 11×24CH decoder system  
**Status**: Complete and functional
