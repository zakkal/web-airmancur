# ✅ WEB EDITOR SUPPORT ADDED!

## 🎉 UPDATE: Real-time DMX Control from Visual Editor

**Date**: 2026-12-19  
**File**: `standalone_11DECODER_16CH.ino`

---

## 🆕 WHAT'S NEW

Added endpoint `/dmx` untuk real-time control dari **Visual Choreography Editor** (`choreo_visual_editor.html`)!

### New Endpoint:
```
GET /dmx?addr=X&val=Y
```

**Parameters**:
- `addr`: DMX address (1-167)
- `val`: DMX value (0-255)

**Example**:
```
http://192.168.43.51/dmx?addr=1&val=255    → Turn ON decoder 1, channel 1
http://192.168.43.51/dmx?addr=16&val=0     → Turn OFF decoder 1, channel 16
http://192.168.43.51/dmx?addr=100&val=128  → Decoder 7, CH 4 at 50% brightness
```

---

## 🎯 HOW IT WORKS

### From Visual Editor:
1. **Open** `choreo_visual_editor.html` in browser
2. **Click** channel button (e.g., Decoder 1, CH 1)
3. **JavaScript** sends: `fetch("http://192.168.43.51/dmx?addr=1&val=255")`
4. **ESP32** receives request
5. **Firmware** sets `dmxData[1] = 255`
6. **DMX** sends signal to decoder
7. **Channel** turns ON! 🎉

### Auto-Pause Show:
When you click any channel button in web editor:
- **Current show PAUSES** automatically
- **Manual control mode** activated
- You can design choreography real-time!

---

## 🔧 CODE CHANGES

### 1. Added Handler Function:
```cpp
// Real-time DMX control from web editor
void handleDMX() {
  if (server.hasArg("addr") && server.hasArg("val")) {
    int addr = server.arg("addr").toInt();
    int val = server.arg("val").toInt();
    
    // Validate address (1-167 for 16CH system)
    if (addr >= 1 && addr <= 167 && val >= 0 && val <= 255) {
      // Stop show if playing (manual control mode)
      if (isPlaying) {
        isPlaying = false;
        Serial.println("\n⏸️  Show paused (manual control)");
      }
      
      // Set DMX value
      dmxData[addr] = (byte)val;
      
      Serial.printf("🎛️  DMX %d = %d\n", addr, val);
      
      server.sendHeader("Access-Control-Allow-Origin", "*");
      server.send(200, "text/plain", "OK");
    } else {
      server.sendHeader("Access-Control-Allow-Origin", "*");
      server.send(400, "text/plain", "Invalid addr or val");
    }
  } else {
    server.sendHeader("Access-Control-Allow-Origin", "*");
    server.send(400, "text/plain", "Missing addr or val");
  }
}
```

### 2. Registered Endpoint in setup():
```cpp
server.on("/dmx", handleDMX);  // Real-time DMX control from web editor!
```

---

## 🚀 USAGE

### Step 1: Upload Firmware
```
1. Open standalone_11DECODER_16CH.ino
2. Upload to ESP32 (115200 baud, hold BOOT)
3. Wait for "✅ Web ready!" in Serial Monitor
```

### Step 2: Open Visual Editor
```
1. Open choreo_visual_editor.html in Chrome/Firefox
2. Check status bar: ESP32: 🟢 Connected
```

### Step 3: Test Real-time Control
```
1. Click any channel button (e.g., Decoder 1, CH 1)
2. Button turns GREEN
3. Decoder channel should turn ON immediately!
4. Click again → Button turns WHITE, channel OFF
```

### Step 4: Design Choreography
```
1. Set channels ON by clicking buttons
2. Input time range: Start 0, End 5
3. Click "SAVE Range"
4. Keyframe saved! → Timeline shows "0s → 5s"
5. Continue for more keyframes
6. Click "PLAY SHOW" to preview
7. Click "Export PHP" to generate show data
```

---

## 🎨 VISUAL EDITOR FEATURES

### Real-time Control:
- ✅ Click button → Instant decoder response
- ✅ ALL ON / ALL OFF per decoder
- ✅ Global ALL ON / ALL OFF
- ✅ Live preview on actual hardware!

### Timeline Builder:
- ✅ Time range (start → end seconds)
- ✅ Save keyframes
- ✅ Load/Edit/Delete keyframes
- ✅ Auto increment time

### Export:
- ✅ Generate PHP code
- ✅ Create `show3_data.h`, `show4_data.h`, etc.
- ✅ Add to firmware easily

---

## 📊 SYSTEM STATUS

### Endpoints Available:
| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/` | GET | Web UI |
| `/start1` | GET | Play Show 1 (MONAS) |
| `/start2` | GET | Play Show 2 (MONAS) |
| `/stop` | GET | Stop show |
| `/status` | GET | JSON status |
| `/vol+` | GET | Volume up |
| `/vol-` | GET | Volume down |
| `/dmx` | GET | **NEW! Real-time DMX control** |

### Hardware:
- **Decoders**: 11 × 16CH (167 total, D11 = 7ch)
- **ESP32 IP**: 192.168.43.51
- **WiFi**: zakkal/zakkal0306

---

## 🧪 TESTING

### Test 1: Single Channel
```
Browser: http://192.168.43.51/dmx?addr=1&val=255
Expected: Decoder 1, Channel 1 turns ON
Serial: "🎛️  DMX 1 = 255"
```

### Test 2: Turn OFF
```
Browser: http://192.168.43.51/dmx?addr=1&val=0
Expected: Decoder 1, Channel 1 turns OFF
Serial: "🎛️  DMX 1 = 0"
```

### Test 3: Multiple Channels
```
1. http://192.168.43.51/dmx?addr=1&val=255   → CH 1 ON
2. http://192.168.43.51/dmx?addr=2&val=255   → CH 2 ON
3. http://192.168.43.51/dmx?addr=3&val=255   → CH 3 ON
Expected: 3 channels ON simultaneously
```

### Test 4: Web Editor
```
1. Open choreo_visual_editor.html
2. Click Decoder 1, CH 1 button
3. Check: Button GREEN + Decoder CH 1 ON
4. Click again
5. Check: Button WHITE + Decoder CH 1 OFF
```

---

## 🐛 TROUBLESHOOTING

### Button Click No Response
**Symptoms**: Button turns green but decoder stays OFF

**Check**:
1. ESP32 IP correct? (192.168.43.51)
2. Serial Monitor shows "🎛️  DMX X = Y"?
3. Decoder power ON?
4. DIP switch correct?
5. DMX cable connected?

**Fix**: Use test firmware (`test_dmx_16ch_all.ino`) to verify hardware first

### CORS Error in Browser Console
**Symptoms**: `No 'Access-Control-Allow-Origin' header`

**Check**: Firmware has this line in `handleDMX()`:
```cpp
server.sendHeader("Access-Control-Allow-Origin", "*");
```

**Fix**: Re-upload firmware (this is already included!)

### Show Doesn't Auto-Pause
**Symptoms**: Manual control doesn't work while show is playing

**Check**: Code in `handleDMX()` has:
```cpp
if (isPlaying) {
  isPlaying = false;
  Serial.println("\n⏸️  Show paused (manual control)");
}
```

**Fix**: Re-upload firmware (this is already included!)

---

## 📋 COMPATIBILITY

### Browser Support:
- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Edge 90+
- ❌ Internet Explorer (not supported)

### ESP32 Firmware:
- ✅ `standalone_11DECODER_16CH.ino` (updated)
- ✅ Show 1 + Show 2 support
- ✅ MONAS Control compatible
- ✅ Real-time DMX control

### Hardware:
- ✅ 11 Decoder × 16CH (167 total)
- ✅ Decoder 11: 7 channels only
- ✅ MAX3485 DMX driver
- ✅ DFPlayer optional

---

## 🎯 NEXT STEPS

### Create New Show:
1. Use visual editor to design pattern
2. Export PHP code
3. Run: `php generate_show3_custom.php`
4. Add `#include "show3_data.h"` to firmware
5. Add `/start3` endpoint
6. Upload firmware

### Integration:
1. Add to MONAS Control (Laravel)
2. Create "Show 3" button
3. Endpoint: `http://192.168.43.51/start3`

---

**Update complete! Visual editor sekarang fully functional! 🎉**

**Try it**: Open `choreo_visual_editor.html` dan klik button channel! 🎨
