# ✅ SCHEDULE LIGHTS FIX - FINAL

## MASALAH
- Audio nyala ✅
- **Lampu TIDAK nyala** ❌

## ROOT CAUSE
Scheduled show di-play dari **browser JavaScript** (`playLightKeyframesBulletproof`), bukan dari backend `PlayShowJob`.

Fix yang dilakukan sebelumnya di `PlayShowJob.php` **tidak terpakai** karena schedule auto-play pakai JavaScript!

## ISSUES DITEMUKAN DI JAVASCRIPT

### 1. LED Keyframe Hardcoded ❌
**Problem**: LED type masih loop 1-4 channels, tidak pakai decoder+channel

**BEFORE**:
```js
} else if (keyframe.type === 'led') {
    // ...
    for (let ch = 1; ch <= 4; ch++) {
        fetch(`http://${esp32Ip}/api/channel/color`, {
            body: JSON.stringify({channel: ch, r: r, g: g, b: b})
        })
    }
}
```

**AFTER**:
```js
} else if (keyframe.type === 'led') {
    const decoder = keyframe.decoder_id || 1;
    const channel = keyframe.channel_id || 1;
    
    console.log(`[💡 LIGHTS] ${timeStr} - LED RGB(${r},${g},${b}) Decoder ${decoder} Channel ${channel}`);
    
    fetch(`http://${esp32Ip}/api/channel/color`, {
        body: JSON.stringify({decoder: decoder, channel: channel, r: r, g: g, b: b})
    })
}
```

### 2. Effect Keyframe Missing Decoder/Channel Variables ❌
**Problem**: Effect code tidak extract decoder_id dan channel_id ke variables

**BEFORE**:
```js
const effectId = keyframe.data.effect_id || 1;
const speed = keyframe.data.speed || 50;
const brightness = keyframe.data.brightness || 100;

// ... later in code:
body: JSON.stringify({
    effect: effectId,
    decoder: keyframe.decoder_id || 1,  // Direct access inline
    channel: keyframe.channel_id || 1
})
```

**AFTER**:
```js
const effectId = keyframe.data.effect_id || 1;
const speed = keyframe.data.speed || 50;
const brightness = keyframe.data.brightness || 100;
const decoder = keyframe.decoder_id || 1;  // CRITICAL: Extract to variable
const channel = keyframe.channel_id || 1;  // CRITICAL: Extract to variable

console.log(`[💡 LIGHTS] ${timeStr} - Effect ${effectId}, Decoder ${decoder}, Channel ${channel}, ...`);

body: JSON.stringify({
    effect: effectId,
    decoder: decoder,
    channel: channel
})
```

### 3. No CORS = No Error Visibility ❌
**Problem**: `mode: 'no-cors'` menyembunyikan semua error response

**BEFORE**:
```js
fetch(`http://${esp32Ip}/api/effect/start`, {
    method: 'POST',
    mode: 'no-cors',  // HIDE ERRORS!
    // ...
}).catch(() => {});  // Silent failure
```

**AFTER**:
```js
fetch(`http://${esp32Ip}/api/effect/start`, {
    method: 'POST',
    mode: 'cors',  // SEE ERRORS!
    // ...
}).then(() => {
    console.log(`[💡 LIGHTS] ✅ Effect started`);
}).catch((err) => {
    console.error(`[💡 LIGHTS] ❌ Failed:`, err);
});
```

### 4. No ESP32 Connection Test ❌
**Problem**: Tidak ada test apakah ESP32 online sebelum kirim commands

**ADDED**:
```js
function playLightKeyframesBulletproof(keyframes) {
    const esp32Ip = '{{ config("esp32.ip", "192.168.1.10") }}';
    
    console.log('[💡 LIGHTS] ESP32 IP:', esp32Ip);
    
    // CRITICAL: Test ESP32 connection first
    fetch(`http://${esp32Ip}/api/status`, {
        method: 'GET',
        mode: 'no-cors'
    }).then(() => {
        console.log('[💡 LIGHTS] ✅ ESP32 is ONLINE');
    }).catch((err) => {
        console.error('[💡 LIGHTS] ❌ ESP32 OFFLINE or UNREACHABLE!', err);
        console.error('[💡 LIGHTS] ❌ Check IP:', esp32Ip);
    });
    
    // ... play keyframes
}
```

### 5. Wrong Default ESP32 IP ❌
**Problem**: Default fallback IP `192.168.43.161` (old), actual IP `192.168.1.10`

**BEFORE**:
```js
const esp32Ip = '{{ config("esp32.ip", "192.168.43.161") }}';
```

**AFTER**:
```js
const esp32Ip = '{{ config("esp32.ip", "192.168.1.10") }}';
```

## TESTING STEPS

### 1. Hard Refresh Browser
```
Ctrl + F5
```

### 2. Schedule New Show
1. Open Show Manager
2. Schedule show with effects
3. Wait for auto-play

### 3. Check Browser Console (F12)
Should see:
```
[💡 LIGHTS] ESP32 IP: 192.168.1.10
[💡 LIGHTS] ✅ ESP32 is ONLINE
[💡 LIGHTS] 5.0s - Effect 9, Decoder 1, Channel 5, speed=100%, brightness=100%
[💡 LIGHTS] ✅ Speed set to 100%
[💡 LIGHTS] ✅ Brightness set to 100%
[💡 LIGHTS] ✅ Effect 9 started on Decoder 1 Channel 5
```

**IF ERROR**:
```
[💡 LIGHTS] ❌ ESP32 OFFLINE or UNREACHABLE!
[💡 LIGHTS] ❌ Check IP: 192.168.1.10
```

Then check:
1. ESP32 benar nyala?
2. IP address benar? (cek di ESP32 serial monitor)
3. WiFi sama network? (laptop dan ESP32 harus 1 WiFi)
4. Firewall block? (Windows Firewall bisa block requests)

### 4. Check ESP32 Directly
Open browser:
```
http://192.168.1.10/api/status
```

Should return JSON with ESP32 status.

**If 404 or timeout**: ESP32 offline atau IP salah.

### 5. Test Manual Control
Buka **Manual Control** page di Air Mancur app, test effect/channel manual.

If manual works but schedule doesn't → Problem di JavaScript  
If manual doesn't work → Problem di ESP32/network

## FILES MODIFIED
- `resources/views/livewire/show-manager.blade.php`
  - LED keyframe: decoder+channel support
  - Effect keyframe: extract decoder+channel to variables
  - CORS mode: 'no-cors' → 'cors'
  - ESP32 connection test before play
  - Enhanced logging for all API calls
  - Updated default ESP32 IP: 192.168.1.10

## NEXT STEPS IF STILL NOT WORKING

### Option A: Check ESP32 IP
```bash
# Cek IP dari .env
type .env | findstr ESP32
```

Output should be: `ESP32_IP=192.168.1.10`

If different, update `.env` atau JavaScript hardcoded IP.

### Option B: Check ESP32 Serial Monitor
Connect ESP32 via USB, open serial monitor (115200 baud):
```
WiFi connected
IP address: 192.168.1.10
HTTP server started
```

Verify IP matches config.

### Option C: Check Network
```bash
ping 192.168.1.10
```

Should reply with `Reply from 192.168.1.10: ...`

If timeout → ESP32 not on network or firewall blocking.

### Option D: Test API Directly
```bash
curl http://192.168.1.10/api/status
```

Should return JSON:
```json
{"status":"online","uptime":12345}
```

## STATUS
✅ JavaScript fixes applied
✅ Enhanced logging added
✅ Ready for testing

**CRITICAL**: Browser console akan show apakah ESP32 online dan apakah command berhasil dikirim!
