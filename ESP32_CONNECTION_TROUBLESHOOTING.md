# ESP32 Connection Troubleshooting Guide

## Problem Summary
Laravel cannot connect to ESP32 at `192.168.1.23` - requests timeout after 10 seconds.

## Quick Diagnostics

### ✅ Working Tests
- Ping: Success (40-258ms latency)
- PowerShell `Invoke-RestMethod`: SUCCESS initially
- Browser access: Can open web interface

### ❌ Failing Tests
- PHP curl: Connection timeout
- curl.exe: Connection timeout  
- Laravel HTTP requests: Timeout

## Root Cause
**ESP32 may have crashed or become unresponsive**. Initial tests succeeded but subsequent requests failed, indicating ESP32 hung after first few requests.

---

## TROUBLESHOOTING STEPS

### Step 1: Check ESP32 Serial Monitor

**ACTION**: Buka Arduino IDE → Tools → Serial Monitor (115200 baud)

**What to look for**:
```
╔═══════════════════════════════════════╗
║  READY!                              ║
║  API: http://192.168.1.23            ║
╚═══════════════════════════════════════╝
```

**If you see error messages or crashes**:
- ESP32 crashed → Restart needed
- WiFi disconnected → Check router
- Memory issues → Code may have bug

---

### Step 2: Restart ESP32

**METHOD 1**: Press RST button on ESP32 board

**METHOD 2**: Power cycle
1. Unplug USB cable
2. Wait 5 seconds
3. Plug back in
4. Wait for WiFi to reconnect (~10 seconds)

**METHOD 3**: Re-upload Arduino code
1. Open Arduino IDE
2. Open `esp32_dmx_60channel.ino`
3. Click Upload button
4. Wait for "Done uploading"

---

### Step 3: Verify IP Address

After restart, check Serial Monitor for:
```
[WiFi] IP: 192.168.1.23
```

**If IP changed** (e.g., became 192.168.1.24):
1. Update `.env` file:
   ```env
   ESP32_IP=192.168.1.24
   ```

2. Option: Set static IP on router
   - Login to router admin (usually 192.168.1.1)
   - Find DHCP settings
   - Assign static IP to ESP32 MAC address
   - Set IP to `192.168.1.23`

---

### Step 4: Test Connection Again

**PowerShell test** (fastest):
```powershell
Invoke-RestMethod -Uri "http://192.168.1.23/api/status" -Method Get
```

**Expected output**:
```json
{
  "ip": "192.168.1.23",
  "rssi": -47,
  "total_channels": 60,
  "decoders": 2,
  "effect_running": true
}
```

**If still timeout**:
- ESP32 not responding → Check power supply
- Wrong IP → Check Serial Monitor
- WiFi issue → Restart router

---

### Step 5: Test from Laravel

Once PowerShell test succeeds, test Effect Tester:

1. Open browser: `http://localhost:8000/effect-tester`
2. Select Decoder 1
3. Select Channel 1
4. Click "Play Effect"

**Expected**: Flash message "Effect 1 playing on Decoder 1 Channel 1!"

**If error**: Check Serial Monitor for incoming requests

---

## Common Issues & Solutions

### Issue 1: ESP32 Hangs After First Request

**SYMPTOM**: First request works, subsequent requests timeout

**CAUSE**: Arduino code has blocking operation or memory leak

**SOLUTION**: 
1. Add `delay(5)` in loop() - ✅ Already added
2. Check Serial Monitor for crash messages
3. May need to optimize JSON parsing in Arduino code

### Issue 2: PHP Can't Connect But PowerShell Can

**SYMPTOM**: Invoke-RestMethod works, PHP curl fails

**CAUSE**: Windows Firewall or network stack differences

**SOLUTION**: 
1. Temporarily disable Windows Firewall to test
2. Add PHP.exe to firewall exceptions
3. Use PowerShell proxy (workaround implemented)

### Issue 3: High Latency (>100ms)

**SYMPTOM**: Ping shows 100-250ms latency

**CAUSE**: WiFi signal strength or interference

**SOLUTION**:
1. Move ESP32 closer to router
2. Check router isn't overloaded
3. Switch WiFi channel in router settings

### Issue 4: Connection Refused

**SYMPTOM**: "Connection refused" error (not timeout)

**CAUSE**: ESP32 web server not running

**SOLUTION**:
1. Re-upload Arduino code
2. Check Serial Monitor for server initialization errors
3. Verify code calls `server.begin()`

---

## Decoder Configuration Status

### Current Setup
- **Decoder 1**: 30 channels, DMX address **1**
  - DIP switch: Switch 1 = ON (others OFF)
  - Controls DMX addresses 1-90 (30 × 3 for RGB)
  
- **Decoder 2**: 24 channels, DMX address **31**
  - DIP switch: Switch 1,2,3,4,5 = ON
  - Controls DMX addresses 31-102

### Next Steps for Decoder 2
**IMPORTANT**: Decoder 2 currently showing RGB mode (3-CH) but should be Single Channel (1-CH)

**To fix**:
1. Locate MODE DIP switch (right/white switch block)
2. Set to 1-CH mode:
   - Switch 3 = ON
   - All others = OFF
3. Power cycle decoder
4. Test from Effect Tester

---

## Files Modified

### Laravel Files
- ✅ `c:\projectwater\.env` - ESP32_IP=192.168.1.23, ESP32_TIMEOUT=10
- ✅ `c:\projectwater\app\Services\Esp32Service.php` - Fixed timeout to use .env value
- ✅ `c:\projectwater\app\Livewire\EffectTester.php` - Updated timeout from 2 to 10 seconds

### Test Scripts Created
- `c:\projectwater\test_esp32_connection.php` - PHP curl test
- `c:\projectwater\test_curl_simple.php` - Simple PHP curl test
- `c:\projectwater\esp32_proxy.ps1` - PowerShell proxy (workaround)

---

## Immediate Actions Required

1. **CHECK SERIAL MONITOR** - See if ESP32 is still running
2. **RESTART ESP32** - Press RST button or power cycle
3. **VERIFY IP** - Confirm still 192.168.1.23
4. **TEST POWERSHELL** - Run `Invoke-RestMethod` test
5. **TEST EFFECT TESTER** - Try from Laravel web interface

---

## Technical Details

### Why PowerShell Works But PHP Doesn't

**Theory**: Windows network stack differences

- PowerShell `Invoke-RestMethod` uses .NET HttpClient
- PHP curl uses libcurl (different network layer)
- curl.exe also fails (same libcurl)

**Possible causes**:
1. IPv4 vs IPv6 routing differences
2. Windows Firewall rules per-application
3. Network adapter binding order
4. Antivirus software blocking

**Workaround**: Use PowerShell proxy to bridge PHP → PowerShell → ESP32

### Arduino Code Analysis

**JSON Parsing Method**: Simple string `indexOf` and `substring`

**Potential Issues**:
- No proper JSON library (ArduinoJson recommended)
- Manual parsing fragile to whitespace changes
- May fail on certain JSON formats

**Request Handling**:
- Synchronous (blocks during DMX update)
- No request queue
- May timeout if DMX operation takes too long

**Recommendations for future**:
1. Add ArduinoJson library for robust parsing
2. Implement async request handling
3. Add request timeout handling
4. Add error logging to Serial Monitor

---

## Contact Info

If issue persists after following all steps:

1. Share Serial Monitor output (full text)
2. Share PowerShell test results
3. Share router model and WiFi settings
4. Share decoder DIP switch photos (if possible)

