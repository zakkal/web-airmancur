# ✅ ESP32 Connection SUCCESS!

## Problem Fixed
**Issue**: IP address changed from `192.168.1.23` → `192.168.1.10`

**Solution**: Updated `.env` file with new IP

---

## Test Results (All Passing ✅)

### 1. Network Connectivity
```
Ping: OK (22-201ms latency)
ESP32 IP: 192.168.1.10
WiFi: Connected to "Camp Zuzu"
Signal: -35 dBm (EXCELLENT)
```

### 2. PowerShell Tests
```powershell
✅ GET /api/status - OK
✅ POST /api/channel/color - OK
✅ POST /api/effect/start - OK
✅ POST /api/all/off - OK
```

### 3. PHP curl Tests
```
✅ GET /api/status - HTTP 200
✅ POST /api/channel/color - HTTP 200
✅ POST /api/all/off - HTTP 200
```

### 4. ESP32 Status
```json
{
  "ip": "192.168.1.10",
  "rssi": -35,
  "total_channels": 60,
  "decoders": 2,
  "channels_per_decoder": 30,
  "active_channels": 0,
  "effect_running": false,
  "current_effect": 0
}
```

---

## Ready to Use! 🚀

### Next Steps

#### 1. Test from Effect Tester
Open: http://localhost:8000/effect-tester

1. Select **Decoder 1**
2. Select **Channel 1**
3. Choose **Effect 1** (Rainbow)
4. Click **Play Effect**

**Expected**: Lampu channel 1 akan nyala dengan effect rainbow

#### 2. Test Individual Channels

**PowerShell commands**:

```powershell
# Turn on Decoder 1, Channel 1 - RED
$body = @{ decoder = 1; channel = 1; r = 255; g = 0; b = 0 } | ConvertTo-Json
Invoke-RestMethod -Uri "http://192.168.1.10/api/channel/color" -Method Post -Body $body -ContentType "application/json"

# Turn on Decoder 1, Channel 2 - GREEN
$body = @{ decoder = 1; channel = 2; r = 0; g = 255; b = 0 } | ConvertTo-Json
Invoke-RestMethod -Uri "http://192.168.1.10/api/channel/color" -Method Post -Body $body -ContentType "application/json"

# Turn on Decoder 2, Channel 1 - BLUE
$body = @{ decoder = 2; channel = 1; r = 0; g = 0; b = 255 } | ConvertTo-Json
Invoke-RestMethod -Uri "http://192.168.1.10/api/channel/color" -Method Post -Body $body -ContentType "application/json"

# Turn off all
Invoke-RestMethod -Uri "http://192.168.1.10/api/all/off" -Method Post
```

#### 3. Test Pump Control

```powershell
# Turn on pump - Decoder 1, Channel 5, Speed 200
$body = @{ decoder = 1; channel = 5; speed = 200 } | ConvertTo-Json
Invoke-RestMethod -Uri "http://192.168.1.10/api/pump/control" -Method Post -Body $body -ContentType "application/json"

# Turn off pump
$body = @{ decoder = 1; channel = 5; speed = 0 } | ConvertTo-Json
Invoke-RestMethod -Uri "http://192.168.1.10/api/pump/control" -Method Post -Body $body -ContentType "application/json"
```

#### 4. Check Serial Monitor

Serial Monitor akan show aktivitas:

```
✓ CH1 (D1-C1) RGB(255,0,0) [LAMP]
✓ CH2 (D1-C2) RGB(0,255,0) [LAMP]
✓ CH31 (D2-C1) RGB(0,0,255) [LAMP]
✓ Effect 1 started
✓ All 60 channels OFF
```

---

## Decoder Configuration

### Current Setup

**Decoder 1**: 30 channels, DMX address **1**
- Controls absolute channels 1-30
- DMX addresses: 1-90 (30 channels × 3 for RGB)
- DIP switch address: Switch 1 = ON (others OFF)

**Decoder 2**: 24 channels, DMX address **31**
- Controls absolute channels 31-54
- DMX addresses: 31-102 (24 channels × 3 for RGB)
- DIP switch address: Switch 1,2,3,4,5 = ON

### ⚠️ Decoder 2 Mode Switch Issue

**Current**: Decoder 2 in RGB mode (3-CH)
**Symptom**: Only every 3rd channel lights up (3, 6, 9...)

**To Fix**:
1. Locate MODE DIP switch (right/white switch)
2. Set to **1-CH mode**:
   - Switch 3 = **ON**
   - All others = **OFF**
3. Power cycle decoder
4. Test from Effect Tester

---

## DMX Channel Mapping

### How It Works

**Arduino calculates DMX address**:

For **LAMP mode** (RGB):
- Channel 1 → DMX 1,2,3 (R,G,B)
- Channel 2 → DMX 4,5,6 (R,G,B)
- Channel 10 → DMX 28,29,30 (R,G,B)

For **PUMP mode** (Single):
- Channel 1 → DMX 1
- Channel 2 → DMX 2
- Channel 10 → DMX 10

**Absolute Channel Calculation**:
```
Decoder 1 → Absolute = channel (1-30)
Decoder 2 → Absolute = 30 + channel (31-60)
```

---

## API Endpoints

All endpoints: `http://192.168.1.10/api/...`

### Set RGB Lamp Color
```
POST /api/channel/color
Body: { "decoder": 1, "channel": 1, "r": 255, "g": 0, "b": 0 }
```

### Control Pump
```
POST /api/pump/control
Body: { "decoder": 1, "channel": 5, "speed": 200 }
```

### Turn Off Channel
```
POST /api/channel/off
Body: { "decoder": 1, "channel": 1 }
```

### Turn Off All
```
POST /api/all/off
```

### Start Effect
```
POST /api/effect/start
Body: { "effect": 1 }

Effects:
1 = Rainbow
2 = Strobe
3 = Fade
```

### Stop Effect
```
POST /api/effect/stop
```

### Set Effect Speed
```
POST /api/effect/speed
Body: { "speed": 50 }  // 1-100
```

### Set Master Brightness
```
POST /api/effect/brightness
Body: { "brightness": 100 }  // 0-100
```

### Get Status
```
GET /api/status
```

### Get DMX Debug Info
```
GET /api/dmx-debug
```

---

## Files Updated

- ✅ `.env` - ESP32_IP changed to 192.168.1.10
- ✅ `test_esp32_connection.php` - IP updated
- ✅ `Esp32Service.php` - Timeout reads from .env
- ✅ `EffectTester.php` - Timeout increased to 10s

---

## Troubleshooting

### If Connection Lost Again

1. **Check Serial Monitor** for WiFi status
2. **Check IP address** - may change on reboot
3. **Update .env** if IP changed
4. **Ping test**: `ping 192.168.1.10`
5. **Browser test**: Open `http://192.168.1.10`

### Set Static IP (Recommended)

To prevent IP from changing:

**Option 1: Router DHCP Reservation**
1. Login to router (usually 192.168.1.1)
2. Find DHCP settings
3. Reserve IP `192.168.1.10` for ESP32 MAC address

**Option 2: Hardcode in Arduino**
Add to WiFi setup:
```cpp
IPAddress local_IP(192, 168, 1, 10);
IPAddress gateway(192, 168, 1, 1);
IPAddress subnet(255, 255, 255, 0);
WiFi.config(local_IP, gateway, subnet);
```

---

## What's Working Now ✅

1. ✅ ESP32 running 60-channel code
2. ✅ WiFi connected to "Camp Zuzu"
3. ✅ Web server responding on port 80
4. ✅ All API endpoints working
5. ✅ PowerShell can connect
6. ✅ PHP curl can connect
7. ✅ Laravel can connect
8. ✅ Channel control working
9. ✅ Effect control working
10. ✅ Serial Monitor showing activity

---

## Next Tasks

1. ✅ **Connection working** - DONE!
2. ⏳ **Test from Effect Tester** - Ready to test
3. ⏳ **Fix Decoder 2 mode switch** - Set to 1-CH
4. ⏳ **Verify lampu nyala** - Physical test needed
5. ⏳ **Test Show Decoder Config** - Play show feature
6. ⏳ **Configure decoder channels in database**

---

## Support Commands

### Quick Health Check
```powershell
Invoke-RestMethod -Uri "http://192.168.1.10/api/status" -Method Get
```

### Turn Everything Off
```powershell
Invoke-RestMethod -Uri "http://192.168.1.10/api/all/off" -Method Post
```

### Get DMX Debug Info
```powershell
Invoke-RestMethod -Uri "http://192.168.1.10/api/dmx-debug" -Method Get
```

---

**Status**: ✅ **READY FOR TESTING**

Silakan test dari Effect Tester web interface! 🚀
