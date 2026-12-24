# SHOW 4 - TESTING GUIDE

## Quick Test Checklist

### Pre-Upload Checklist
- [ ] ESP32 connected via USB
- [ ] Arduino IDE installed
- [ ] ESP32 board support installed
- [ ] DMX library installed
- [ ] DFPlayer library installed

### Hardware Setup
```
ESP32 Connections:
├─ GPIO 16: DMX TX
├─ GPIO 17: DMX RX (optional)
├─ GPIO 25: DFPlayer TX
├─ GPIO 26: DFPlayer RX
├─ GPIO 4:  Button (optional)
└─ GPIO 2:  Status LED

DFPlayer Setup:
├─ SD Card inserted
├─ 003.mp3 file on SD card root
└─ Connected to speakers
```

### Upload Steps
1. **Open File**
   ```
   Arduino IDE → File → Open
   → standalone_final_v2\standalone_final_v2.ino
   ```

2. **Configure Board**
   ```
   Tools → Board → ESP32 Dev Module
   Tools → Upload Speed → 115200
   Tools → Flash Frequency → 80MHz
   Tools → Port → [Your COM Port]
   ```

3. **Upload**
   ```
   Click Upload button (→) or Ctrl+U
   Wait for "Done uploading"
   ```

### Testing Procedure

#### Test 1: Individual Show Test
```
1. Open Serial Monitor (115200 baud)
2. Type: 4
3. Press Enter
4. Expected output:
   
   STARTING SHOW 4!
   Music: 003.mp3 (2:14)
   
5. Watch for:
   ✅ 0-7s: Nothing happens (silent intro)
   ✅ 7s: First 3 channels light up
   ✅ 9s: 3 more channels light up
   ✅ 24s: Rapid random filling
   ✅ 124s: Sequential wave forward
   ✅ 129s: Sequential wave backward
   ✅ 134s: All OFF, show complete
```

#### Test 2: Auto-Playlist Test
```
1. Type: a
2. Press Enter
3. Expected sequence:
   → Show 3 (4:14)
   → Jeda 5s
   → Show 4 (2:14)  ← Test this!
   → Jeda 5s
   → Loop back to Show 3
```

#### Test 3: Stop Test
```
1. During any show, type: s
2. Expected:
   
   >>> STOP COMMAND RECEIVED <<<
   ✓ Audio stopped
   ✓ State reset
   ✓ DMX cleared (all channels OFF)
   ✓ LED off
   >>> ALL STOPPED <<<
```

#### Test 4: Button Test (if hardware installed)
```
1. Press physical button on GPIO 4
2. Expected:
   - If idle: Starts auto-playlist
   - If playing: Stops everything
```

### Serial Monitor Output Examples

#### Successful Start
```
========================================
STARTING SHOW 4!
========================================
Music: 003.mp3 (2:14)

[DMX] CH7=255 CH16=255 CH19=255 
[DMX] CH7=255 CH8=255 CH12=255 CH16=255 CH19=255 CH23=255 
...
```

#### Successful Completion
```
Show 4 completed!

========================================
STOPPED - Ready for new command
========================================
```

### Common Issues & Solutions

#### Issue 1: Compilation Errors
```
Error: stray '\357' in program
Solution: File encoding issue
Fix: Resave file as UTF-8 without BOM
```

#### Issue 2: No DMX Output
```
Symptom: Serial shows channels but nothing lights
Check:
- DMX wiring correct?
- Decoder powered?
- DMX terminator installed?
- Channel addressing correct?
```

#### Issue 3: No Audio
```
Symptom: Lights work but no music
Check:
- SD card inserted?
- 003.mp3 exists on SD card?
- DFPlayer wiring correct?
- Speaker connected?
- Volume setting (default: 25/30)
```

#### Issue 4: Wrong Timing
```
Symptom: Choreography doesn't match music
Check:
- 003.mp3 is exactly 2:14 duration?
- System time accurate?
- No delays in DMX communication?
```

### Performance Validation

#### Timing Check
```
Expected Duration: 134 seconds (2:14)
Tolerance: ±500ms acceptable

Monitor Serial output:
[DMX] timestamps should match keyframes
```

#### Memory Check
```
After upload, check:
Sketch uses XXXXX bytes (XX%) of program storage
Global variables use XXXXX bytes (XX%) of dynamic memory

Should be under 80% for both
```

#### DMX Packet Check
```
Serial output every 1 second:
[DMX] CH1=255 CH2=0 CH3=255 ...

Verify channels match expected state
```

### Advanced Testing

#### Phase 1 Test (0-7s)
```
Expected: All channels OFF
Verify: No channels > 0 in serial output
Duration: Exactly 7 seconds of silence
```

#### Phase 2 Test (7-24s)
```
Expected: 3 channels per 2 seconds
Count active channels at:
- 7s:  3 channels
- 9s:  6 channels
- 11s: 9 channels
- 13s: 12 channels
- 15s: 15 channels
- 17s: 18 channels
- 19s: 21 channels
- 21s: 24 channels
- 23s: 27 channels
```

#### Phase 3 Test (24-124s)
```
Expected: All 30 channels fill rapidly
Check at 30s: Most/all channels should be ON
Hold state: All ON from ~30s to 124s
```

#### Phase 4 Test (124-134s)
```
Expected: Wave effects
124-129s: Single channel moves 1→30
129-134s: Single channel moves 30→1
Verify: Only 1 channel ON at a time
```

### Troubleshooting Serial Commands

If show doesn't respond to commands:
```
1. Check Serial Monitor is set to "No line ending" or "Newline"
2. Verify baud rate is 115200
3. Try uppercase/lowercase (should work both)
4. Wait for show to complete before new command
5. Use 's' to stop if stuck
```

### Success Criteria

✅ **Show 4 is working correctly if:**
1. Silent intro lasts ~7 seconds
2. Random bursts start at 7s mark
3. All 30 channels eventually active
4. Wave effects visible at end
5. Music plays throughout
6. Show stops cleanly at 134s
7. No serial errors
8. Memory usage acceptable
9. Can repeat multiple times
10. Stop command works immediately

### Post-Test Actions

After successful test:
1. Document any timing adjustments needed
2. Note which channels are most visible
3. Adjust brightness if needed (modify 255 values)
4. Fine-tune wave speed if desired
5. Consider music synchronization tweaks

### Production Deployment

Before final deployment:
1. Test minimum 3 complete cycles
2. Verify auto-playlist integration
3. Test emergency stop (button/serial)
4. Confirm power consumption acceptable
5. Document final configuration

---

## Need Help?

Check these files:
- `SHOW4_COMPLETE.md` - Full documentation
- `SHOW4_VISUAL_TIMELINE.txt` - Visual reference
- `SHOW4_READY_TO_UPLOAD.txt` - Quick start

## Status
✅ Ready for testing
✅ Documentation complete
✅ Code uploaded to standalone_final_v2.ino

---
Last Updated: 2026-12-02
Version: Final V2
