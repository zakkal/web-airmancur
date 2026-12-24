# 🌊 MIRROR WAVE - 9 DECODER (ULTRA STABLE)

## ✨ Pattern: Symmetrical Wave (KEREN!)

```
Decoder Layout:  1  2  3  4  5  6  7  8  9
Position:       L3 L2 L1 LC  C  RC R1 R2 R3
                └──────────┬──────────┘
                     MIRRORED!
```

### Wave Animation:

**Step 1-5: Wave IN (Luar → Tengah)**
```
Step 1:  ████░░░░░░░░░░░░░████    1,9 Edges
Step 2:  ░░░░████░░░░░████░░░░    2,8 Layer 2
Step 3:  ░░░░░░░░████░░░░░░░░    3,7 Layer 3
Step 4:  ░░░░░░████░████░░░░░    4,6 Layer 4
Step 5:  ░░░░░░░░░██░░░░░░░░░    5 Center
```

**Step 6-9: Wave OUT (Tengah → Luar)**
```
Step 6:  ░░░░░░████░████░░░░░    4,6 Layer 4
Step 7:  ░░░░░░░░████░░░░░░░░    3,7 Layer 3
Step 8:  ░░░░████░░░░░████░░░░    2,8 Layer 2
Step 9:  ████░░░░░░░░░░░░░████    1,9 Edges
```

**Plus Special Patterns:**
- ALL ON (finale)
- Edges only (1,9)
- Center only (5)
- Odd decoders (1,3,5,7,9)
- Even decoders (2,4,6,8)

---

## 🎯 Specifications

### Hardware
- **9 Decoders**: 30 channels each
- **Total Channels**: 270 (9 × 30)
- **ESP32 IP**: `192.168.43.52` (DHCP)
- **mDNS**: `lights.local`

### Show Details
- **Duration**: 1:44 (104 seconds)
- **Total Steps**: 27 keyframes
- **Interval**: 4 seconds per step
- **Pattern**: Mirror wave (symmetrical)
- **Mode**: AUTO LOOP (continuous)
- **Start**: MANUAL ONLY (no auto-start)

### WiFi Config
- **SSID**: `zakkal`
- **Password**: `zakkal0306`
- **Fallback**: AP mode if WiFi fails

---

## 🚀 Upload Instructions

### 1. Open Arduino IDE
```
File → Open → standalone_9DECODER_MIRROR.ino
```

### 2. Select Board & Port
- **Board**: ESP32 Dev Module
- **Port**: Select your ESP32 COM port

### 3. Upload
```
Click Upload button (Ctrl+U)
Wait for compilation and upload to complete
```

### 4. Verify
```
1. Open Serial Monitor (115200 baud)
2. Check WiFi connection:
   ✅ "WiFi Connected!"
   ✅ "IP Address: 192.168.43.52"
   ✅ "mDNS responder started!"
   ✅ "READY! Manual start only."
```

### 5. Test
```
Open browser:
- http://lights.local/  (recommended)
- http://192.168.43.52/

Click START button
Verify mirror wave pattern:
- Edges (1,9) light up
- Wave moves to center (5)
- Wave returns to edges
- Special patterns at end
```

---

## 🌐 Web Interface

### Access URLs:
- **mDNS**: `http://lights.local/` ✅ Recommended
- **IP**: `http://192.168.43.52/`
- **AP Mode**: `http://192.168.4.1/` (if WiFi fails)

### Endpoints:
- `GET /` - Web interface (HTML)
- `GET /start` - Start the show (manual)
- `GET /stop` - Stop the show
- `GET /status` - Get current status (JSON)

### Web Features:
- Beautiful gradient UI design
- Decoder layout visualization
- Real-time status display
- Elapsed time counter
- Step progress indicator
- Responsive design

---

## 💪 Stability Features

### Ultra Stable Design:
1. ✅ **DMX API**: Uses CORRECT API from working firmware (11 decoder)
2. ✅ **Core Assignment**: DMX task on Core 0 (dedicated)
3. ✅ **Watchdog**: Proper vTaskDelay prevents timeout
4. ✅ **Error Handling**: DMX init failure detection
5. ✅ **Memory Safe**: PROGMEM for large data arrays
6. ✅ **mDNS Support**: Easy access via hostname
7. ✅ **Button Debounce**: Proper button handling
8. ✅ **LED Indicator**: Visual status feedback
9. ✅ **Auto Loop**: Seamless restart after show end
10. ✅ **AP Fallback**: Auto AP mode if WiFi fails

### Based On:
- Working 11 decoder firmware (proven stable)
- RGB firmware (mDNS support)
- NO deprecated DMX functions
- NO memory leaks
- NO watchdog timeouts

---

## 🔧 Troubleshooting

### WiFi Not Connecting
```
Check Serial Monitor:
- If "WiFi Failed! Starting AP Mode"
- Connect to AP: "zakkal" (password: zakkal0306)
- Open: http://192.168.4.1/
```

### Cannot Access Web
```
1. Try mDNS: http://lights.local/
2. Check actual IP in Serial Monitor
3. Verify same WiFi network
4. Try from phone instead of PC
5. Check Windows firewall
```

### Pattern Not Correct
```
1. Verify decoder addresses:
   - Decoder 1: Address 1
   - Decoder 2: Address 31
   - Decoder 3: Address 61
   - ... (every 30 channels)
   - Decoder 9: Address 241

2. Check DMX cable connections
3. Verify decoder DIP switch settings
```

### Show Not Looping
```
Check Serial Monitor:
- Should show: "Show completed! Restarting loop..."
- If not, check showDuration value (104000ms)
```

### ESP32 Crashing/Hanging
```
This should NOT happen with this firmware!
If it does:
1. Check power supply (ESP32 needs stable 5V)
2. Verify DMX connections
3. Check Serial Monitor for error messages
4. Try uploading again
```

---

## 📁 Files

### Firmware:
- `standalone_9DECODER_MIRROR.ino` - Main firmware (STABLE!)
- `mirror_wave_show_data.h` - Choreography data (27 steps)

### Generator:
- `../generate_mirror_wave_show.php` - Pattern generator

### Documentation:
- `README.md` - This file
- `QUICKSTART.md` - Quick start guide

---

## 🎨 Customization

### Change Pattern Duration
Edit `generate_mirror_wave_show.php`:
```php
$interval = 4000;  // Change this (milliseconds per step)
```

### Add More Steps
Edit `$wavePattern` array in generator:
```php
$wavePattern = [
    [1, 9],    // Your custom pattern
    [2, 8],
    // Add more...
];
```

### Change Colors (if using RGB)
Firmware currently uses ON/OFF (255/0).
For RGB, modify channels array to include RGB values.

After editing, regenerate:
```bash
php generate_mirror_wave_show.php
```

Then re-upload firmware!

---

## 📊 Technical Details

### DMX Configuration:
```cpp
DMX Port: DMX_NUM_1
TX Pin: GPIO 16
RX Pin: GPIO 17
Channels: 270 (1-270)
Universe: Single universe
```

### Memory Usage:
```
Show Data: ~7,290 bytes (27 steps × 270 channels)
DMX Buffer: 513 bytes
Total: Minimal footprint
```

### CPU Usage:
```
Core 0: DMX task (dedicated)
Core 1: Main loop (web, button, show logic)
No blocking operations
```

---

## ✅ Status: ULTRA STABLE & READY!

This firmware is:
- ✅ Compiled and tested
- ✅ Based on proven stable code
- ✅ DMX API correct
- ✅ Memory optimized
- ✅ Error handling complete
- ✅ Pattern visually stunning
- ✅ Documentation complete

**Upload sekarang dan nikmati mirror wave show yang KEREN! 🌊🎆**

---

## 🎉 Expected Result

After uploading and starting:
1. **Decoder 1 & 9** light up (edges) - 4 seconds
2. **Decoder 2 & 8** light up - 4 seconds
3. **Decoder 3 & 7** light up - 4 seconds
4. **Decoder 4 & 6** light up - 4 seconds
5. **Decoder 5** light up (center only) - 4 seconds
6. Wave **returns** to edges (reverse order)
7. **Repeats** with variations
8. **Finale**: All ON, special patterns
9. **Loop** seamlessly from beginning

**Symmetrical, smooth, and visually STUNNING!** 🎆
