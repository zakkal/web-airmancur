# 9 DECODER INTERLEAVED PATTERN FIRMWARE

## 📋 Overview
Firmware untuk ESP32 yang mengontrol 9 decoder lampu (270 channels total) dengan pattern **INTERLEAVED GROUP**.

## 🎯 Pattern Configuration

### INTERLEAVED GROUPS (TERSEBAR!)
- **Group A**: Decoder **1, 4, 7** (channels 1-30, 91-120, 181-210)
- **Group B**: Decoder **2, 5, 8** (channels 31-60, 121-150, 211-240)
- **Group C**: Decoder **3, 6, 9** (channels 61-90, 151-180, 241-270)

### Timing
- **Duration**: 3:00 (180 seconds)
- **Interval**: 5 seconds per group
- **Pattern**: A → B → C → A → B → C (repeat)
- **Brightness**: FULL (255) for all channels in active group

## ⚙️ Hardware Configuration

### ESP32 IP Address
```
192.168.43.52
```

### WiFi Credentials
```
SSID: zakkal
Password: zakkal0306
```

### DMX Configuration
- **Total Decoders**: 9
- **Channels per Decoder**: 30
- **Total Channels**: 270
- **DMX TX Pin**: GPIO 16
- **DMX RX Pin**: GPIO 17

### Decoder Addresses
| Decoder | DMX Address | Channels |
|---------|-------------|----------|
| 1       | 1           | 1-30     |
| 2       | 31          | 31-60    |
| 3       | 61          | 61-90    |
| 4       | 91          | 91-120   |
| 5       | 121         | 121-150  |
| 6       | 151         | 151-180  |
| 7       | 181         | 181-210  |
| 8       | 211         | 211-240  |
| 9       | 241         | 241-270  |

## 🚀 Operation Mode

### Auto Start
❌ **DISABLED** - Manual start only (user complained: "auto connect padahal ga on")

### Auto Loop
✅ **ENABLED** - Show akan loop terus menerus setelah dimulai

## 🌐 Web Control

### Endpoints
```
http://192.168.43.52/        - Control panel (web interface)
http://192.168.43.52/start   - Start choreography
http://192.168.43.52/stop    - Stop choreography
http://192.168.43.52/status  - Get status (JSON)
```

### Web Interface Features
- Start/Stop buttons
- Real-time status display
- Elapsed time counter
- Group pattern visualization

## 📝 Files

### Main Files
- `standalone_9DECODER_INTERLEAVED.ino` - Main firmware code
- `light_show_data.h` - Generated choreography data (37 keyframes)

### Source Files (Generator)
- `../light_show_timing.txt` - Timing schedule (editable text file)
- `../generate_from_timing.php` - Generator script

## 🔄 How to Regenerate Choreography

If you need to change the timing:

1. Edit `light_show_timing.txt`
2. Run generator: `php generate_from_timing.php`
3. Copy new `light_show_data.h` to this folder
4. Upload firmware to ESP32

## 📊 Technical Details

### Memory Usage
- **Show Steps**: 37 keyframes
- **Data Size**: ~10 KB (37 × 270 bytes)
- **Duration**: 180 seconds

### Pattern Sequence (5s intervals)
```
0s   → OFF
5s   → Group A (1,4,7)
10s  → Group B (2,5,8)
15s  → Group C (3,6,9)
20s  → Group A (1,4,7)
25s  → Group B (2,5,8)
...
180s → END (auto restart to 0s)
```

## ⚠️ Important Notes

1. **NO AUTO START**: Show will NOT start automatically on power-up or WiFi connect
2. **AUTO LOOP**: Show will restart automatically after 180 seconds
3. **INTERLEAVED**: Groups are SPREAD OUT across decoders (not sequential)
4. **FULL BRIGHTNESS**: All 30 channels in active group are at 255 (not wave pattern)

## 🐛 Troubleshooting

### "Channel mapping incorrect"
- Verify DIP switches on each decoder match the addresses above
- Check that decoder groups are INTERLEAVED (1,4,7 not 1,2,3)

### "Auto start when connecting"
- This is FIXED - `isPlaying` starts as `false`
- Show only starts via web button or physical button press

### "Pattern not looping"
- Check that show completes 180 seconds
- Loop logic is in `updateShow()` function

## 📦 Upload Instructions

1. Open `standalone_9DECODER_INTERLEAVED.ino` in Arduino IDE
2. Select board: **ESP32 Dev Module**
3. Set upload speed: **115200**
4. Connect ESP32 via USB
5. Click Upload
6. Monitor Serial for connection status

## 👨‍💻 Development Notes

Based on stable reference: `standalone_9decoder_3SHOWS_FINAL.ino`

Changes from original:
- Changed IP to 192.168.43.52 (was .51)
- Disabled auto start (isPlaying = false)
- Enabled auto loop (restarts at 180s)
- Removed audio (DFPlayer) - lights only
- Simplified to single show (interleaved pattern)
- Updated web interface for new pattern

---

**Version**: 1.0  
**Created**: 2024-12-20  
**ESP32 IP**: 192.168.43.52  
**Show Duration**: 3:00
