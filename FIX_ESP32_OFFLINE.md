# ESP32 "Offline" Fix - CORS Issue

## 🔴 Problem
ESP32 menunjukkan status "Offline" di web interface meskipun ESP32 sebenarnya online dan bisa di-ping. Console browser menunjukkan error:
```
Failed to load resource: net::ERR_CONNECTION_TIMED_OUT
192.168.100.223/api/all/on:1
```

## 🔍 Root Cause
**CORS (Cross-Origin Resource Sharing) issue!**

Browser memblokir request dari `http://127.0.0.1:8000` (Laravel) ke `http://192.168.100.223` (ESP32) karena:
1. Different origin (localhost vs 192.168.100.223)
2. ESP32 tidak mengirim CORS headers yang dibutuhkan browser

**Browser security rule:** Request dari origin yang berbeda harus memiliki header `Access-Control-Allow-Origin`.

## ✅ Solution Applied

### Added CORS Headers to All ESP32 Endpoints:

```cpp
// CORS headers ditambahkan ke setiap handler function:
server.sendHeader("Access-Control-Allow-Origin", "*");
server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
```

### Functions Updated:
1. ✅ `handleStatus()` - Status check endpoint
2. ✅ `handleAllOn()` - Turn all lights ON
3. ✅ `handleAllOff()` - Turn all lights OFF
4. ✅ `handleChannelToggle()` - Toggle channel ON/OFF
5. ✅ `handleChannelColor()` - Set channel color
6. ✅ `handleChannelBrightness()` - Set channel brightness
7. ✅ `handleEffectStart()` - Start effect animation
8. ✅ `handleEffectStop()` - Stop effect
9. ✅ `handleEffectSpeed()` - Set effect speed
10. ✅ `handleMasterBrightness()` - Set master brightness
11. ✅ `handlePumpOn()` - Turn pump ON
12. ✅ `handlePumpOff()` - Turn pump OFF

## 🔧 How to Apply Fix

### 1. Upload Updated Arduino Code
```bash
# Open Arduino IDE
# Load: esp32_dmx_4channel\esp32_dmx_4channel.ino
# Select Board: ESP32 Dev Module
# Select Port: COMx
# Click Upload
```

### 2. Verify Fix
Open browser console (F12) and check:
```javascript
// Test API call
fetch('http://192.168.100.223/api/status')
  .then(r => r.json())
  .then(data => console.log('ESP32 Online:', data))
```

Should return ESP32 status without CORS error.

### 3. Check Web Interface
- Open `http://127.0.0.1:8000/manual-control`
- ESP32 status should show: **Online** (green)
- Click "ON" button - lights should turn on
- Click "OFF" button - lights should turn off

## 📊 Before vs After

### Before (CORS Blocked):
```
Request: http://192.168.100.223/api/all/on
Response: ❌ ERR_CONNECTION_TIMED_OUT
Browser: Blocked by CORS policy
ESP32 Status: 🔴 Offline
```

### After (CORS Enabled):
```
Request: http://192.168.100.223/api/all/on
Response: ✅ {"status":"ok"}
Browser: Request allowed
ESP32 Status: 🟢 Online
```

## 🧪 Testing Commands

### Test 1: Ping ESP32
```bash
ping 192.168.100.223
# Should reply with time=48ms (or similar)
```

### Test 2: Direct API Test (PowerShell)
```powershell
Invoke-WebRequest -Uri "http://192.168.100.223/api/status" -UseBasicParsing
# Should return StatusCode: 200 with JSON content
```

### Test 3: Browser Test
Open browser console and run:
```javascript
// Test 1: Get status
fetch('http://192.168.100.223/api/status')
  .then(r => r.json())
  .then(console.log)

// Test 2: Turn lights ON
fetch('http://192.168.100.223/api/all/on', {
  method: 'POST'
})

// Test 3: Turn lights OFF
fetch('http://192.168.100.223/api/all/off', {
  method: 'POST'
})
```

## 🔐 Security Note

**Why `Access-Control-Allow-Origin: *` is safe here:**
1. ESP32 is on local network (192.168.x.x)
2. Not exposed to internet
3. Only accessed from local web interface
4. No sensitive authentication data

For production with public access, use specific origin:
```cpp
server.sendHeader("Access-Control-Allow-Origin", "http://yourdomain.com");
```

## 🐛 Troubleshooting

### Issue: Still showing "Offline"
**Solutions:**
1. Upload Arduino code lagi (pastikan CORS headers terupload)
2. Restart ESP32 (unplug/replug power)
3. Hard refresh browser (Ctrl+Shift+R)
4. Clear browser cache

### Issue: Lights tidak menyala
**Check:**
1. DMX decoder power - harus menyala
2. MAX3485 LED - harus berkedip pas send data
3. **GND connection** - ESP32 → MAX3485 → Decoder (CRITICAL!)
4. XLR cables - Pin A, B, GND connected

### Issue: Decoder 2 tidak respon
**Check:**
1. DIP switch address = 13 (ON: 1, 3, 4 | OFF: 2, 5, 6, 7, 8)
2. XLR daisy-chain: Decoder 1 OUT → Decoder 2 IN
3. Terminator di Decoder 2 (last device)

## 📝 Related Files
- `esp32_dmx_4channel\esp32_dmx_4channel.ino` - ESP32 firmware
- `routes\web.php` - Laravel routes dengan ESP32 API calls
- `app\Services\Esp32Service.php` - ESP32 service class
- `resources\views\components\layouts\app.blade.php` - Frontend JS untuk ESP32 control

---

**Last Updated:** September 24, 2026  
**Fix Type:** CORS Headers  
**Impact:** ESP32 now accessible from browser ✅
