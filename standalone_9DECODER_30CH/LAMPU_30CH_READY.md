# 💡 LAMPU 30CH - AUTO START & LOOP READY!

## ✅ WHAT'S READY

### 1️⃣ **Choreography Generator**
**File**: `generate_lampu_30ch_show1.php`

**Run**: 
```bash
php generate_lampu_30ch_show1.php
```

**Output**: `show1_data.h` (24.2 KB, 28 steps)

---

### 2️⃣ **Firmware dengan AUTO START & LOOP**
**File**: `standalone_9DECODER_30CH.ino`

**Features**:
- ✅ **AUTO START**: Otomatis nyala pas power ON!
- ✅ **AUTO LOOP**: Loop terus, gak pernah mati!
- ✅ **NO OFF**: Semua nyala sesuai group, gak ada yang mati!
- ✅ **Group System**: A, B, C dengan kombinasi
- ✅ **Web Control**: HTTP endpoints (MONAS compatible)
- ✅ **DFPlayer**: Audio support (optional)

---

## 🎨 CHOREOGRAPHY PATTERN

### Duration: 5 Minutes (300 seconds) - AUTO LOOP

| Time | Pattern | Active Groups | Channels |
|------|---------|---------------|----------|
| **0:00-0:30** | Group A Intro | Decoder 1,2,3 | 90 |
| **0:30-1:00** | Group B | Decoder 4,5,6 | 90 |
| **1:00-1:30** | Group C | Decoder 7,8,9 | 90 |
| **1:30-2:00** | Combine A+B | Decoder 1-6 | 180 |
| **2:00-2:30** | Combine B+C | Decoder 4-9 | 180 |
| **2:30-3:00** | Combine A+C | Decoder 1-3,7-9 | 180 |
| **3:00-3:30** | Grand ALL | Decoder 1-9 | 270 |
| **3:30-3:40** | Rotation A | Decoder 1-3 | 90 |
| **3:40-3:50** | Rotation B | Decoder 4-6 | 90 |
| **3:50-4:00** | Rotation C | Decoder 7-9 | 90 |
| **4:00-4:10** | Rotation ALL | Decoder 1-9 | 270 |
| **4:10-4:20** | Rotation A+B | Decoder 1-6 | 180 |
| **4:20-4:30** | Rotation B+C | Decoder 4-9 | 180 |
| **4:30-5:00** | Final Grand | Decoder 1-9 | 270 |

**After 5:00**: 🔁 **AUTO RESTART** dari awal!

---

## 📊 GROUP CONFIGURATION

### Group A (Decoder 1, 2, 3)
- **DMX**: 1-90
- **Channels**: 90 (3 × 30)
- **Purpose**: Intro layer

### Group B (Decoder 4, 5, 6)
- **DMX**: 91-180
- **Channels**: 90 (3 × 30)
- **Purpose**: Main layer

### Group C (Decoder 7, 8, 9)
- **DMX**: 181-270
- **Channels**: 90 (3 × 30)
- **Purpose**: Accent layer

---

## 🔧 HARDWARE SETUP

### ESP32 Configuration
- **Board**: ESP32 Dev Module
- **Chip**: ESP32-D0WD-V3
- **Upload Speed**: 115200
- **Partition**: Default 4MB

### Pin Configuration
```
DMX TX:        GPIO 16
DMX RX:        GPIO 17
DFPlayer TX:   GPIO 25
DFPlayer RX:   GPIO 26
LED Status:    GPIO 2
Button:        GPIO 4
```

### Network
- **WiFi SSID**: zakkal
- **WiFi Password**: zakkal0306
- **IP Address**: 192.168.43.52 (DHCP)
- **Fallback**: AP Mode "LAMPU_30CH"

---

## 📤 UPLOAD FIRMWARE

### Step 1: Open Arduino IDE
1. Open `standalone_9DECODER_30CH.ino`
2. Tools → Board → ESP32 Dev Module
3. Tools → Upload Speed → **115200**
4. Tools → Port → (pilih COM port ESP32)

### Step 2: Upload
1. Click Upload button
2. When "Connecting..." appears → Hold **BOOT button**
3. Wait for upload complete
4. Release BOOT button

### Step 3: Monitor
1. Open Serial Monitor (115200 baud)
2. Watch for:
   ```
   ========================================
   💡 LAMPU 30CH - AUTO START & LOOP
   ========================================
   🚀 SYSTEM READY!
   🔁 AUTO START in 3 seconds...
   ▶️  Starting Show 1 (Auto Loop: ON)
   ```

---

## 🌐 WEB INTERFACE

### Access
**URL**: http://192.168.43.52

### Endpoints (MONAS Control Compatible)

| Endpoint | Method | Action |
|----------|--------|--------|
| `/` | GET | Web interface |
| `/start1` | GET | Restart show (loop continues) |
| `/start` | GET | Restart show (legacy) |
| `/stop` | GET | Stop show (manual) |
| `/status` | GET | JSON status |
| `/vol+` | GET | Volume up |
| `/vol-` | GET | Volume down |

### Status JSON Example
```json
{
  "status": "playing",
  "show": 1,
  "uptime": 1234,
  "loop": true
}
```

---

## 🔁 AUTO START & LOOP

### AUTO START (Power ON)
1. ESP32 boot up
2. Initialize DMX, WiFi, DFPlayer
3. Wait 3 seconds
4. **Automatically start Show 1!**

### AUTO LOOP (Never Stop)
1. Show plays for 5 minutes (300s)
2. When show reaches end:
   - **Automatically restart** from 0:00
   - **No manual intervention needed!**
3. Loop continues forever until:
   - Manual stop via web (`/stop`)
   - Button press (GPIO 4)
   - Power off

---

## 🎛️ MANUAL CONTROL

### Web Control
- Access: http://192.168.43.52
- Click **"RESTART SHOW"** to restart loop
- Click **"STOP"** to stop (requires confirmation)

### Physical Button (GPIO 4)
- **Press** when playing → Stop show
- **Press** when stopped → Start show
- Button debounced (50ms)

### Stop via Web
1. Visit: http://192.168.43.52/stop
2. OR click STOP button in web interface
3. All channels turn OFF
4. Audio stops (if DFPlayer connected)

---

## 🎵 AUDIO INTEGRATION (Optional)

### DFPlayer Mini Setup
1. **Connect**:
   - TX → GPIO 25
   - RX → GPIO 26
   - VCC → 5V
   - GND → GND

2. **SD Card**:
   - Format: FAT32
   - Create folder: `mp3`
   - Add file: `0001.mp3` (Show 1 audio)

3. **Firmware**:
   - Auto-detects DFPlayer
   - If not found: Show continues without audio
   - Volume: 25 (adjustable via `/vol+` `/vol-`)

---

## 🔍 TESTING

### Test 1: Power ON Auto Start
1. Upload firmware
2. Power off ESP32
3. Power on ESP32
4. Watch Serial Monitor:
   ```
   🚀 SYSTEM READY!
   🔁 AUTO START in 3 seconds...
   ▶️  Starting Show 1
   ```
5. Check DMX output: Group A should be ON (Decoder 1-3)

### Test 2: Auto Loop
1. Let show run for 5 minutes
2. Watch Serial Monitor at 5:00:
   ```
   🔁 Show finished - AUTO LOOPING...
   ▶️  Starting Show 1
   ```
3. Show restarts from 0:00 automatically!

### Test 3: Web Control
1. Access: http://192.168.43.52
2. Status shows: "🔁 AUTO LOOP ACTIVE"
3. Click RESTART → Show restarts from 0:00
4. Click STOP → Show stops, all OFF

### Test 4: Manual Button
1. Press button (GPIO 4) → Show stops
2. Press again → Show starts
3. Button works anytime

---

## 📋 SYSTEM STATUS INDICATORS

### LED (GPIO 2)
- **Fast blink (6×)**: System initializing
- **Solid ON**: Show starting
- **Heartbeat (1s)**: Show playing
- **OFF**: Show stopped

### Serial Monitor Messages
```
⏱️  Step 1/28 | 0ms | 90 channels ON       → Group A active
⏱️  Step 2/28 | 30000ms | 90 channels ON   → Group B active
⏱️  Step 7/28 | 180000ms | 270 channels ON → ALL active
🔁 Show finished - AUTO LOOPING...        → Loop restart
```

---

## ⚠️ IMPORTANT NOTES

### AUTO START Behavior
- ✅ **Always starts** after power on (3 second delay)
- ✅ **No button press needed**
- ✅ **No web request needed**
- ⚠️ To disable: Comment out `startShow(1)` in `setup()`

### AUTO LOOP Behavior
- ✅ **Never stops** unless manually stopped
- ✅ **Seamless restart** at 5:00
- ✅ **No gap** between loops
- ⚠️ To disable: Set `autoLoop = false` in code

### Group Pattern
- ✅ **NO OFF states** - Semua nyala sesuai group
- ✅ **Smooth transitions** between groups
- ✅ **No rapid switching** - safe for hardware

---

## 🛠️ TROUBLESHOOTING

### Show Doesn't Auto Start
**Check**:
1. Serial Monitor for errors
2. `isPlaying` should be `true` after 3s
3. DMX task running (check Serial)

**Fix**: Re-upload firmware, check power supply

### Show Doesn't Loop
**Check**:
1. Serial Monitor at 5:00 mark
2. Should see "AUTO LOOPING..." message

**Fix**: Check `autoLoop` variable (should be `true`)

### DMX Not Working
**Check**:
1. GPIO 16/17 wiring (TX/RX)
2. MAX485 module connections
3. DMX terminator (120Ω resistor)

**Fix**: Test with single decoder first

### WiFi Not Connecting
**Check**:
1. SSID/Password correct
2. Signal strength
3. Serial Monitor shows "WiFi Connected"

**Fix**: Firmware falls back to AP mode automatically

---

## 📂 FILES

### Generated
- ✅ `show1_data.h` (24.2 KB, 28 steps)

### Source
- ✅ `standalone_9DECODER_30CH.ino` (firmware)
- ✅ `generate_lampu_30ch_show1.php` (generator)
- ✅ `LAMPU_30CH_READY.md` (this file)

---

## 🚀 QUICK START CHECKLIST

- [ ] Hardware: 9 decoder × 30CH connected
- [ ] DIP switches set (see `DMX_ADDRESS_30CH_GUIDE.md`)
- [ ] ESP32 wired (DMX GPIO 16/17)
- [ ] WiFi configured (zakkal/zakkal0306)
- [ ] Firmware uploaded (`standalone_9DECODER_30CH.ino`)
- [ ] Power ON → Show auto starts!
- [ ] Watch for 5 minutes → Loop restarts automatically!
- [ ] Access web: http://192.168.43.52

---

## 🎯 NEXT STEPS

### Add More Shows
1. Create `generate_lampu_30ch_show2.php`
2. Run generator: `php generate_lampu_30ch_show2.php`
3. Add `#include "show2_data.h"` to firmware
4. Add endpoint `/start2`
5. Upload firmware

### Customize Pattern
1. Edit `generate_lampu_30ch_show1.php`
2. Change timing, groups, combinations
3. Run generator
4. Upload firmware

### Integration with Laravel
1. `.env`: `ESP32_LAMPU_IP=192.168.43.52`
2. MONAS Control: Add "LAMPU" buttons
3. Endpoints: `/start1`, `/stop`, `/status`

---

**Created**: 2026-12-19  
**Status**: ✅ READY TO UPLOAD!  
**Features**: AUTO START ✅ | AUTO LOOP ✅ | Group A/B/C ✅
