# ✅ CUSTOM EFFECT di SCHEDULE - FIXED

## 🐛 Bug Yang Diperbaiki

### Issue: Custom Effect Tidak Bisa Dipakai di Schedule
**Root Cause**: 
1. Custom effect di show playback **tidak kirim decoder parameter** ke ESP32
2. ESP32 endpoint `/api/channel/color` **tidak support decoder parameter** (hardcoded 1-8 channel)

---

## 🔧 Fixes Applied

### 1. Frontend - Show Playback (show-manager.blade.php)
**SEBELUM**:
```javascript
// Custom effect hanya kirim channel (1-8)
fetch(`http://${esp32Ip}/api/channel/color`, {
    body: JSON.stringify({channel: channelId, r: targetR, g: targetG, b: targetB})
});
```

**SESUDAH**:
```javascript
// Custom effect kirim decoder + channel (per-channel control!)
const decoder = keyframe.decoder_id || 1;
fetch(`http://${esp32Ip}/api/channel/color`, {
    body: JSON.stringify({decoder: decoder, channel: channelId, r: targetR, g: targetG, b: targetB})
});
```

**Changes**:
- ✅ Added `decoder` variable from `keyframe.decoder_id`
- ✅ Updated console log to show "Decoder X Channel Y"
- ✅ Added decoder parameter to `/api/effect/stop` call
- ✅ Created new function `fadeToRGBChannelWithDecoder()` for fade with decoder support
- ✅ Call new fade function when speed < 50 (slow fade)

---

### 2. ESP32 Backend - handleChannelColor()

**SEBELUM**:
```cpp
// Hardcoded channel 1-8 (tidak per-decoder!)
int ch = 0;
// Parse channel dari body
if (ch >= 1 && ch <= 8) {
    channels[ch - 1].red = r;  // Langsung ke channels[0-7]
}
```

**SESUDAH**:
```cpp
// Parse decoder + channel, calculate channel index (0-7)
int decoder = 0, channel = 0;
// Parse decoder dan channel dari body

int channelIndex = ((decoder - 1) * 4) + (channel - 1);
if (channelIndex >= 0 && channelIndex < 8) {
    channels[channelIndex].red = r;
}
```

**Changes**:
- ✅ Parse `decoder` parameter from JSON body
- ✅ Parse `channel` parameter from JSON body
- ✅ Calculate `channelIndex` using formula: `((decoder - 1) * 4) + (channel - 1)`
- ✅ Validate channelIndex (0-7)
- ✅ Add error response for invalid channel
- ✅ Update Serial log to show "Channel X (Decoder Y, Ch Z)"

---

## 🎯 How Custom Effects Work Now

### 1. Create Custom Effect di Channel Configuration
1. Buka **Channel Configuration**
2. Set RGB color (contoh: R=255, G=0, B=255 = Purple)
3. Save as "Purple Effect"
4. Custom effect disimpan di database (`saved_light_effects` table)

### 2. Drag Custom Effect ke Show Choreography
1. Buka **Choreography Editor**
2. Upload audio
3. Di **Effects Palette**, cari custom effect dengan badge **✨ (warna ungu)**
4. **Drag custom effect** ke timeline
5. Set:
   - Start Time: `0:05`
   - End Time: `0:10`
   - Decoder: `1`
   - Channel: `7`
   - Speed: `50` (affect fade duration)
   - Brightness: `100%` (affect RGB intensity)
6. Click "Add Effect"

### 3. Keyframe Data Structure
```php
[
    'timestamp' => 5000,  // 5 seconds
    'type' => 'effect',
    'decoder_id' => 1,
    'channel_id' => 7,
    'data' => [
        'effect_id' => 'custom_123',  // Custom ID with prefix
        'effect_name' => 'Purple Effect',
        'speed' => 50,
        'brightness' => 100,
        'is_custom' => true,  // FLAG untuk custom effect
        'rgb_r' => 255,
        'rgb_g' => 0,
        'rgb_b' => 255
    ]
]
```

### 4. Playback Logic (show-manager.blade.php)
```javascript
if (keyframe.data.is_custom && keyframe.data.rgb_r !== undefined) {
    // CUSTOM EFFECT PATH
    const decoder = keyframe.decoder_id || 1;
    const channelId = keyframe.channel_id || 1;
    
    // Calculate target RGB with brightness
    const targetR = Math.round(keyframe.data.rgb_r * (brightness / 100));
    const targetG = Math.round(keyframe.data.rgb_g * (brightness / 100));
    const targetB = Math.round(keyframe.data.rgb_b * (brightness / 100));
    
    // Stop effect on this channel first
    fetch('/api/effect/stop', {decoder: decoder, channel: channelId});
    
    // Set color with fade (if speed < 50)
    if (speed < 50) {
        fadeToRGBChannelWithDecoder(targetR, targetG, targetB, fadeDuration, decoder, channelId, esp32Ip);
    } else {
        fetch('/api/channel/color', {decoder: decoder, channel: channelId, r: targetR, g: targetG, b: targetB});
    }
}
```

### 5. ESP32 Processing
```cpp
void handleChannelColor() {
    // Parse: {"decoder": 1, "channel": 7, "r": 255, "g": 0, "b": 255}
    int channelIndex = ((decoder - 1) * 4) + (channel - 1);
    // channelIndex = ((1-1)*4) + (7-1) = 0 + 6 = 6
    
    channels[6].red = 255;
    channels[6].green = 0;
    channels[6].blue = 255;
    channels[6].active = true;
    
    updateDMX();  // Send to DMX immediately
}
```

---

## 🧪 Test Scenario

### Test 1: Custom Effect + Built-in Effect (Same Time, Different Channel)
1. Buat custom effect "Purple" (R=255, G=0, B=255)
2. Create show:
   - Drag **Custom Purple** → Decoder 1, **Channel 1**, Start: 0:05, End: 0:10
   - Drag **Rainbow** (built-in) → Decoder 1, **Channel 7**, Start: 0:05, End: 0:10
3. **Expected**:
   - Detik 5-10: Channel 1 = Purple (solid), Channel 7 = Rainbow (animated)
   - Detik 10+: Kedua channel OFF

### Test 2: Custom Effect Brightness Test
1. Buat custom effect "Red" (R=255, G=0, B=0)
2. Add keyframe:
   - Custom Red, Decoder 1, Channel 1, Start: 0:05, End: 0:10
   - **Brightness: 50%**
3. **Expected**:
   - RGB dikirim ke ESP32: R=127 (255 * 0.5), G=0, B=0
   - Lampu nyala setengah terang

### Test 3: Custom Effect Speed (Fade) Test
1. Buat custom effect "Blue" (R=0, G=0, B=255)
2. Add keyframe:
   - Custom Blue, Decoder 1, Channel 1, Start: 0:05, End: 0:10
   - **Speed: 10** (very slow fade)
3. **Expected**:
   - Lampu fade dari 0 ke biru secara perlahan (3.6 detik fade duration)
   - Serial Monitor: Multiple `/api/channel/color` calls dengan RGB increment

---

## 📋 Files Modified

1. **Frontend**:
   - `c:\projectwater\resources\views\livewire\show-manager.blade.php`
     - Updated custom effect playback logic (line 885-910)
     - Added `fadeToRGBChannelWithDecoder()` function (line 1024-1045)

2. **ESP32**:
   - `c:\projectwater\esp32_dmx_4channel\esp32_dmx_4channel.ino`
     - Updated `handleChannelColor()` to support decoder parameter (line 360-422)

---

## 🚀 Deployment Steps

### Step 1: Upload ESP32 Code
```bash
# Upload file ini ke ESP32:
c:\projectwater\esp32_dmx_4channel\esp32_dmx_4channel.ino

# Cek Serial Monitor:
# - "POST /api/channel/color registered" ✅
# - No errors during boot ✅
```

### Step 2: Clear Laravel Cache
```bash
cd c:\projectwater
php artisan view:clear
```

### Step 3: Hard Refresh Browser
```
Tekan: Ctrl + Shift + R
```

### Step 4: Create Custom Effect
1. Buka **Channel Configuration**
2. Set RGB warna favorit (contoh: Purple = R255, G0, B255)
3. Klik "Save Effect"
4. Verify di database: `saved_light_effects` table

### Step 5: Test di Choreography Editor
1. Buka **Choreography Editor**
2. Upload audio
3. Lihat **Effects Palette** - custom effect muncul dengan icon **✨**
4. Drag custom effect ke timeline
5. Set decoder, channel, start, end time
6. Save show

### Step 6: Test Playback
1. Buka **Show Manager**
2. Play show yang baru dibuat
3. **Verify**:
   - Browser console: Log menampilkan "CUSTOM RGB Decoder X Channel Y: RGB(...)"
   - ESP32 Serial Monitor: Log menampilkan "Channel X (Decoder Y, Ch Z) color: R... G... B..."
   - Lampu nyala dengan warna custom sesuai decoder+channel yang dipilih

---

## ✅ Status

**READY TO TEST** - Upload ESP32 code, refresh browser, test custom effect di show!

---

## 💡 Notes

1. **Custom effect menggunakan solid color** (bukan animated effect seperti Rainbow)
2. **Speed parameter mengontrol fade duration**:
   - Speed 100% = instant color change
   - Speed 50% = 2 second fade
   - Speed 0% = 4 second fade
3. **Brightness parameter mengontrol RGB intensity**:
   - Brightness 100% = full color (R255, G255, B255)
   - Brightness 50% = half color (R127, G127, B127)
4. **Custom effect support per-channel control** (sama seperti built-in effect)
5. **Custom effect bisa dicampur dengan built-in effect** di show yang sama
