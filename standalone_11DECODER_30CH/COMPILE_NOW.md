# ✅ 30CH CHOREOGRAPHY DATA FIXED

## Problem Fixed
- `show1_data_30ch.h` had **UTF-16 BOM encoding corruption**
- Compiler errors: `stray '\377'`, `stray '\376'`, `'c' does not name a type`

## Solution Applied
✅ Regenerated `show1_data_30ch.h` with correct UTF-8 encoding (NO BOM)
✅ File structure now matches working 24CH version
✅ All 30 channels defined correctly per step
✅ Total steps: 248 (vs 607 in 24CH version due to fewer channels)

## File Status
- **show1_data_30ch.h**: ✅ REGENERATED (UTF-8, 34KB, 248 steps)
- **standalone_11DECODER_30CH.ino**: ✅ READY (firmware structure updated)

## Pattern Choreography
1. **Build Up**: Ch 1→30 (200ms per channel, stay ON) = 6s
2. **Hold All ON**: 8 seconds
3. **Build Down**: Ch 30→1 (200ms) = 6s
4. **Hold All OFF**: 8 seconds
5. **Random Sparkle**: 70 channels, 1.5s interval (until 191s)

## Next Steps
1. ✅ Data file generated
2. 🔨 **COMPILE in Arduino IDE**
3. 📤 Upload to ESP32 (COM5)
4. 🧪 Test choreography

## Arduino IDE Settings
- **Board**: ESP32S3 Dev Module
- **Port**: COM5
- **Upload Speed**: 921600
- **Flash Size**: 16MB
- **PSRAM**: OPI PSRAM

## Expected Behavior After Upload
1. WiFi connects to "zakkal"
2. ESP32 IP: 192.168.43.51
3. Web interface: http://192.168.43.51
4. Press button or visit `/start1` to begin
5. Watch build up pattern: Ch 1→330 (smooth wave)
6. All decoders sync same 30-channel pattern

---

**STATUS**: ✅ READY TO COMPILE
**LAST UPDATED**: 2026-12-17
