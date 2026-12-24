# 🎨 RGB COLOR CHANGING SHOW - 1 DECODER (30 CHANNELS)

## Hardware Configuration

### RGB Lights
- **1 Decoder**: 30 channels total
- **10 RGB Lights**: Each light uses 3 channels (R, G, B)
- **Channel Mapping**:
  - Light 1: Channels 1-3 (R, G, B)
  - Light 2: Channels 4-6 (R, G, B)
  - Light 3: Channels 7-9 (R, G, B)
  - ... (dan seterusnya)
  - Light 10: Channels 28-30 (R, G, B)

### ESP32 Configuration
- **WiFi SSID**: `zakkal`
- **WiFi Password**: `zakkal0306`
- **IP Address**: `192.168.43.53` (DHCP)
- **Web Interface**: http://192.168.43.53/

## Show Details

### Color Sequence
Pattern nya ganti warna terus dengan urutan:
1. **RED** (Merah) - 00:00
2. **BLUE** (Biru) - 00:03
3. **GREEN** (Hijau) - 00:06
4. **YELLOW** (Kuning) - 00:09
5. **PURPLE** (Ungu) - 00:12
6. **CYAN** (Cyan) - 00:15
7. **WHITE** (Putih) - 00:18
8. **ORANGE** (Orange) - 00:21
9. Loop continues... (RED → BLUE → GREEN → dst.)

### Specifications
- **Duration**: 60 seconds (1 minute)
- **Total Steps**: 20 keyframes
- **Interval**: 3 seconds per color
- **Mode**: AUTO LOOP (continuous after start)
- **Start**: MANUAL ONLY (no auto-connect)

### Pattern Details
- Semua 10 RGB lights nyala warna yang **SAMA** di tiap waktu
- Bukan individual control - semua light satu warna bareng
- Transisi: Langsung ganti warna (bukan fade)
- Loop: Otomatis restart setelah 60 detik

## Files

### Firmware
- `standalone_1DECODER_RGB.ino` - Main firmware file
- `rgb_color_show_data.h` - Generated choreography data (20 steps)

### Generator
- `../generate_rgb_color_show.php` - PHP script to regenerate data

## Web Control

### Endpoints
- `GET /` - Web interface (HTML)
- `GET /start` - Start the RGB show (manual)
- `GET /stop` - Stop the show
- `GET /status` - Get current status (JSON)

### Web Interface Features
- Color preview boxes
- Play/Stop buttons
- Real-time status (playing/stopped)
- Elapsed time display
- Responsive design

## Upload Instructions

### 1. Open Arduino IDE
1. File → Open → `standalone_1DECODER_RGB.ino`

### 2. Select Board & Port
- Board: **ESP32 Dev Module**
- Port: Select your ESP32 COM port

### 3. Upload
1. Click **Upload** button (atau Ctrl+U)
2. Wait for compilation and upload to complete

### 4. Test
1. Open Serial Monitor (115200 baud)
2. Check WiFi connection (IP: 192.168.43.53)
3. Open web browser: http://192.168.43.53/
4. Click **START** button
5. Verify lights change colors:
   - Merah → Biru → Hijau → Kuning → Ungu → Cyan → Putih → Orange

## Troubleshooting

### WiFi Not Connected
- Check SSID/password in firmware
- ESP32 will create AP mode if connection fails
- AP IP: Check Serial Monitor

### DMX Not Working
- Check TX/RX pin connections (GPIO 16, 17)
- Verify decoder address (starting at address 1)
- Check DMX cable connection

### Colors Wrong
- Verify RGB channel order on your decoder
- Some decoders use GRB or BGR instead of RGB
- Adjust channel order in `generate_rgb_color_show.php` if needed

### Show Not Looping
- Check `showDuration` in firmware (60000ms = 60s)
- Verify loop logic in `updateShow()` function

## Customization

### Change Colors
Edit `generate_rgb_color_show.php`:
```php
$colors = [
    'RED'     => [255, 0, 0],
    'BLUE'    => [0, 0, 255],
    // Add more colors here
];
```

### Change Duration Per Color
Edit `generate_rgb_color_show.php`:
```php
$duration = 3; // Change this (in seconds)
```

### Change Color Sequence
Edit `generate_rgb_color_show.php`:
```php
$colorSequence = [
    'RED',
    'BLUE',
    'GREEN',
    // Customize order here
];
```

After editing, run:
```bash
php generate_rgb_color_show.php
```

Then re-upload the firmware!

## Technical Notes

### DMX Library
Uses `esp_dmx` library with CORRECT API:
```cpp
dmx_config_t cfg = DMX_CONFIG_DEFAULT;
dmx_driver_install(dmxPort, &cfg, 0);
dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
```

### Memory Usage
- **Show Data**: ~600 bytes (20 steps × 30 channels)
- **DMX Buffer**: 513 bytes
- Total: Minimal memory footprint

### Core Assignment
- **Core 0**: DMX task (dedicated for DMX transmission)
- **Core 1**: Main loop (web server, button, show logic)

## Status

✅ **READY TO UPLOAD!**

Upload sekarang dan nikmati RGB color show! 🎨
