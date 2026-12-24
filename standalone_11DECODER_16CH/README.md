# 🎵 TANAH AIRKU - 11 DECODER × 16 CHANNEL

## Hardware Configuration
- **Decoders**: 11 decoders × 16 channels = **176 total channels**
- **ESP32**: ESP32-S3-N16R8
- **DMX**: GPIO16 (TX), GPIO17 (RX), Port DMX_NUM_1
- **WiFi**: zakkal / zakkal0306
- **IP**: 192.168.43.51 (DHCP)

## Decoder Addressing (16CH)

| Decoder | DMX Address | Channel Range | DIP Switch |
|---------|-------------|---------------|------------|
| 1 | 1 | DMX 1-16 | ALL OFF |
| 2 | 17 | DMX 17-32 | ON 1,5 |
| 3 | 33 | DMX 33-48 | ON 1,6 |
| 4 | 49 | DMX 49-64 | ON 1,5,6 |
| 5 | 65 | DMX 65-80 | ON 1,7 |
| 6 | 81 | DMX 81-96 | ON 1,5,7 |
| 7 | 97 | DMX 97-112 | ON 1,6,7 |
| 8 | 113 | DMX 113-128 | ON 1,5,6,7 |
| 9 | 129 | DMX 129-144 | ON 1,8 |
| 10 | 145 | DMX 145-160 | ON 1,5,8 |
| 11 | 161 | DMX 161-176 | ON 1,6,8 |

## Show: TANAH AIRKU

### Duration
**3:02 (182 seconds)**

### Pattern Structure
1. **INTRO (0-20s)**: Majestic decoder-by-decoder build
   - Each decoder lights up completely (all 16 channels)
   - 2 second intervals
   - Creates progressive wave effect

2. **VERSE 1 (24-50s)**: Wave pattern
   - 3 decoders move together
   - 2 second transitions
   - Smooth flowing motion

3. **CHORUS 1 (50-80s)**: Full power + sparkle
   - ALL 176 channels ON
   - Random 140-150 channel variations
   - 5 second intervals

4. **VERSE 2 (80-110s)**: Alternating patterns
   - Odd decoders (1,3,5,7,9,11)
   - Even decoders (2,4,6,8,10)
   - 3 second alternating

5. **CHORUS 2 (110-140s)**: Grand finale build
   - Full power moments
   - Sparkle variations
   - Building to climax

6. **BRIDGE (140-160s)**: Slow sparkle
   - 80-100 channels random
   - 5 second intervals
   - Calming effect

7. **ENDING (160-182s)**: Majestic fade
   - Reverse decoder-by-decoder
   - 2 second intervals
   - Graceful ending to blackout

### Relay Safety ✅
- **ALL transitions**: 2-10 second intervals
- **NO rapid switching**
- **NO "cetak-cetok"** relay clicking
- Safe for AC relay decoders

## Files

### Main Firmware
- `standalone_11DECODER_16CH.ino` - Main show controller
- `show1_data.h` - Choreography data (65 steps, 45KB)

### Test Firmware
- `test_decoder_16ch.ino` - Test individual decoders/channels

### Generator
- `generate_tanah_airku_176ch.php` - Regenerate choreography

## Upload Instructions

### Arduino IDE Settings
```
Board: ESP32S3 Dev Module
Upload Speed: 921600
USB CDC On Boot: Enabled
CPU Frequency: 240MHz
Flash Size: 16MB (128Mb)
Partition Scheme: Huge APP (3MB No OTA/1MB SPIFFS)
PSRAM: OPI PSRAM
Port: COM5
```

### Steps
1. Open `standalone_11DECODER_16CH.ino`
2. Set board settings above
3. Click Upload
4. Wait for "Done uploading"
5. Open Serial Monitor (115200 baud)
6. Check IP address

## Usage

### Via Button
- **Press button** (GPIO4) → Start show
- **Press again** → Stop show

### Via Web UI
1. Open browser → `http://192.168.43.51`
2. Click **▶️ START SHOW**
3. Watch the magic! 🎵
4. Click **⏹️ STOP** to end

### Via Serial Monitor
- Watch real-time progress
- See step execution
- Monitor timing

## Testing

Use `test_decoder_16ch.ino` to test:

### Commands
```
1-11    → Test full decoder (all 16 channels, 5s delay each)
21      → Test decoder 2, channel 1 (instant)
115     → Test decoder 11, channel 5 (instant)
0       → Turn OFF all
a       → Turn ON all
```

### Test Pattern
```
1. Upload test_decoder_16ch.ino
2. Serial Monitor (115200)
3. Type: 21 ← test D2 Ch1
4. Type: 0  ← OFF
5. Type: 115 ← test D11 Ch5
6. Type: 0  ← OFF
```

## Troubleshooting

### No DMX Output
- Check GPIO16/17 connections
- Verify DMX shield power
- Check Serial Monitor for DMX init

### Wrong Channels
- Verify DIP switches on decoders
- Check addressing table above
- Use test firmware to verify

### Flickering
- **Won't happen!** Code uses catch-up loop
- All timing is 2-10 seconds (safe)

### Audio Not Playing
- DFPlayer is optional
- Check Serial for DFPlayer status
- Verify SD card in DFPlayer
- File must be named: `0001.mp3`

## Technical Details

### Memory Usage
- **Choreography**: 45KB (PROGMEM)
- **Steps**: 65 total
- **Channels per step**: 176 bytes
- **Total PROGMEM**: ~11.5KB used

### DMX Timing
- **Send rate**: 3× per update
- **Update interval**: 20ms
- **Delay between sends**: 300μs
- **Step processing**: 50ms decoder delay

### WiFi Fallback
- Primary: Station mode (zakkal network)
- Fallback: AP mode (if WiFi fails)
- AP credentials: zakkal / zakkal0306

## Performance

✅ **Stable timing** - No flickering  
✅ **Relay safe** - 2-10s intervals  
✅ **Memory efficient** - PROGMEM storage  
✅ **Catch-up processing** - Never misses steps  
✅ **Web + Button control** - Multiple interfaces  

---

**Generated**: 2026-12-17  
**Version**: 1.0 - 16 Channel Edition  
**Hardware**: 11 × 16CH = 176 total channels


dec 9 ch 9 = dec 10 ch 1
dec 10 ch 15, 16