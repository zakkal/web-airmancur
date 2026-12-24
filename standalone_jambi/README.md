# STANDALONE JAMBI FOUNTAIN CONTROLLER

## Hardware Setup

### ESP32 Connections:
- **DMX TX**: GPIO 16
- **DMX RX**: GPIO 17 (unused)
- **DFPlayer RX**: GPIO 26 (ESP32 GPIO 25 → DFPlayer RX pin)
- **DFPlayer TX**: GPIO 25 (ESP32 GPIO 26 → DFPlayer TX pin)
- **Button**: GPIO 4 (with internal pull-up)
- **Status LED**: GPIO 2

### DMX Decoders (4 total):
- **Decoder 1**: DMX channels 1-30 (Grup A)
- **Decoder 2**: DMX channels 31-60 (Grup B)
- **Decoder 3**: DMX channels 61-90 (MIRROR of Grup A)
- **Decoder 4**: DMX channels 91-120 (MIRROR of Grup B)

**IMPORTANT**: Decoders 3 & 4 are mirrored! When Decoder 1 channel 5 turns ON, Decoder 3 channel 5 (DMX 65) also turns ON automatically.

### DFPlayer Mini:
- **microSD Card**: Format as FAT32
- **Audio Files**: Place in root or `/mp3/` folder
  - `001.mp3` - Show 1 (20:26 duration)

## Software Setup

### Arduino IDE:
1. Install ESP32 board support
2. Install libraries:
   - `esp_dmx` by Mitch Weisbrod
   - `DFRobotDFPlayerMini`
3. Select board: **ESP32 Dev Module**
4. Select correct COM port
5. Upload!

## Usage

### Serial Commands:
- `1` - Start Show 1 (20:26 with 001.mp3)
- `s` - Stop current show

### Button:
- Press button to start/stop Show 1

## Show 1 Details

**Duration**: 20:26 (1226 seconds)  
**Audio**: 001.mp3  
**Channels**: 60 choreography channels (mirrored to 120)  
**Total Steps**: 698

**Choreography Pattern**:
- **Phase 1 (0-60s)**: Wave buildup intro
  - Grup A builds up 1→30 (1 second per channel)
  - Grup B builds up 31→60 (1 second per channel)
  
- **Phase 2 (60s-1180s)**: Main choreography (~19 minutes)
  - Random flicker patterns
  - Forward waves
  - Backward waves
  - Alternating groups
  - Pattern changes every 2 seconds
  
- **Phase 3 (1180s-1210s)**: Climax (30 seconds)
  - Fast alternating all ON/OFF (1 second intervals)
  - Hold all ON for 15 seconds
  
- **Phase 4 (1210s-1226s)**: Outro fade (16 seconds)
  - Wave fadeout Grup B (60→31) - 250ms per channel
  - Wave fadeout Grup A (30→1) - 250ms per channel
  - Final: All OFF

## Mirroring Logic

The code automatically mirrors the 60-channel choreography to 120 channels:

```
Choreography Data (60 channels):
  Channels 0-29  → Grup A
  Channels 30-59 → Grup B

DMX Output (120 channels):
  DMX 1-30   = Decoder 1 (Grup A)
  DMX 31-60  = Decoder 2 (Grup B)
  DMX 61-90  = Decoder 3 (MIRROR of Grup A)
  DMX 91-120 = Decoder 4 (MIRROR of Grup B)
```

When choreography says "Grup A channel 5 = ON", both Decoder 1 channel 5 AND Decoder 3 channel 5 turn ON automatically.

## Troubleshooting

### No Audio:
- Check DFPlayer wiring (RX/TX pins)
- Verify microSD card is FAT32
- Ensure 001.mp3 exists in root or `/mp3/` folder
- Check serial monitor for "DFPlayer Ready" message

### No DMX Output:
- Verify DMX TX pin (GPIO 16)
- Check DMX decoder addressing (1-30, 31-60, 61-90, 91-120)
- Monitor serial output for active channel count

### Button Not Working:
- Check GPIO 4 connection
- Button should connect GPIO 4 to GND when pressed
- Internal pull-up is enabled in code

## File Information

- **File**: `standalone_jambi.ino`
- **Size**: ~142 KB
- **Lines**: ~1012
- **Encoding**: UTF-8 without BOM
- **Created**: December 2024

## Adding Show 2 & Show 3

To add more shows:
1. Generate choreography data using `generate_jambi_show1.php` as template
2. Append show data to .ino file
3. Add `startShow2()`, `updateShow2()` functions
4. Update serial commands and button logic

## Notes

- DMX task runs on Core 0 for stability
- Each DMX packet is sent 5x for reliability
- Status LED blinks while show is playing
- Choreography uses PROGMEM to save RAM
- Show will auto-stop after 20:26


---

## DMX Stability Improvements (v2)

### Changes Made for 4-Decoder Stability:

1. **Fixed Refresh Rate**: 25ms (~40Hz) instead of variable
   - Consistent timing prevents decoder confusion
   - Optimal for 4 decoders in chain

2. **Single Send Per Cycle**: Removed redundant 5x repeat
   - Steady refresh is better than burst sending
   - Reduces bus congestion

3. **Higher Task Priority**: Priority 2 instead of 1
   - Ensures DMX gets CPU time consistently
   - Prevents timing jitter

4. **Standard DMX Timing**:
   - Break: 176us (standard)
   - MAB: 12us (standard)
   - Compliant with DMX512 spec

5. **Update Delay**: 5ms delay after each choreography step
   - Prevents buffer overrun
   - Gives DMX task time to process

### Hardware Checklist for Stable Operation:

✅ **DMX Wiring**:
- Use twisted pair cable (CAT5/CAT6 works)
- Maximum 300m cable length without repeater
- Chain: ESP32 → Dec1 → Dec2 → Dec3 → Dec4

✅ **Termination**:
- Decoder 4 (last in chain): Terminator ON (120Ω)
- Decoder 1, 2, 3: Terminator OFF

✅ **Power**:
- All decoders use same ground reference
- Separate power for pumps (high current)
- Clean 5V power supply (low noise)

✅ **Address Setting**:
- Decoder 1: Address 1
- Decoder 2: Address 31
- Decoder 3: Address 61
- Decoder 4: Address 91

### If Still Having Issues:

1. **Test with 2 decoders first**:
   - Connect only Dec1 and Dec2
   - If stable, add Dec3, then Dec4

2. **Check Serial Monitor**:
   - Look for "Active: X/120 channels"
   - Should update smoothly every 2 seconds

3. **Measure DMX Signal**:
   - Use oscilloscope on DATA+ and DATA-
   - Should see clean square waves at 250kbaud

4. **Try Lower Refresh Rate**:
   Change in code: `const unsigned long DMX_REFRESH_RATE = 25;`
   To: `const unsigned long DMX_REFRESH_RATE = 30;` (slower, more stable)

5. **Use DMX Opto-Splitter** (Best Solution):
   - Splits 1 DMX signal into 4 isolated outputs
   - Eliminates ground loop issues
   - Most reliable for 4+ decoders

---

**Version**: 2.0 (DMX Optimized for 4 Decoders)  
**Last Updated**: December 2024
