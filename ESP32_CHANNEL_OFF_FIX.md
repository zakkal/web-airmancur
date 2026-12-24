# ✅ ESP32 CHANNEL OFF FIX

## MASALAH
Scheduled show play, audio nyala ✅, lampu nyala ✅, tapi **lampu tidak mati sesuai duration**❌

Console log menunjukkan command dikirim:
```
[💡 LIGHTS] 10.0s - Turn OFF Channel 1 (Decoder 1)
[💡 LIGHTS] 15.0s - Turn OFF Channel 1 (Decoder 2)
```

Tapi lampu tetap nyala!

## ROOT CAUSE
ESP32 endpoint `/api/channel/off` cuma set `channels[].active = false` tapi **tidak stop effect yang running**.

Effect masih jalan di background (di `loop()`), jadi lampu tetap nyala meskipun `active = false`.

## FIX APPLIED

### 1. ESP32 4-Channel Code (`esp32_dmx_4channel.ino`)

**BEFORE** (Line 858-867):
```cpp
if (channelIndex >= 0 && channelIndex < 8) {
  // Turn off this specific channel
  channels[channelIndex].active = false;
  channels[channelIndex].red = 0;
  channels[channelIndex].green = 0;
  channels[channelIndex].blue = 0;
  
  Serial.printf("Channel %d turned OFF (Decoder %d, Ch %d)\n", channelIndex, decoder, channel);
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}
```

**AFTER**:
```cpp
if (channelIndex >= 0 && channelIndex < 8) {
  // CRITICAL: Stop effect if running for this channel
  if (effectRunning) {
    effectRunning = false;
    currentEffect = 0;
    Serial.println("⏹️ Stopped effect due to channel OFF");
  }
  
  // Turn off this specific channel
  channels[channelIndex].active = false;
  channels[channelIndex].red = 0;
  channels[channelIndex].green = 0;
  channels[channelIndex].blue = 0;
  
  Serial.printf("Channel %d turned OFF (Decoder %d, Ch %d)\n", channelIndex, decoder, channel);
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}
```

**Why**: Global `effectRunning` flag must be stopped when channel turns off.

---

### 2. ESP32 60-Channel Code (`esp32_dmx_60channel.ino`)

**BEFORE** (Line 408-418):
```cpp
if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_CHANNELS) {
  channels[absoluteChannel].active = false;
  channels[absoluteChannel].red = 0;
  channels[absoluteChannel].green = 0;
  channels[absoluteChannel].blue = 0;
  channels[absoluteChannel].speed = 0;
  
  Serial.printf("✓ CH%d OFF (D%d-C%d)\n", absoluteChannel, decoder, channel);
  updateDMX();
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}
```

**AFTER**:
```cpp
if (absoluteChannel >= 1 && absoluteChannel <= TOTAL_CHANNELS) {
  // CRITICAL: Stop effect if running on this channel
  if (channels[absoluteChannel].effectActive) {
    channels[absoluteChannel].effectActive = false;
    channels[absoluteChannel].effectId = 0;
    Serial.printf("⏹️ Stopped effect on CH%d\n", absoluteChannel);
  }
  
  channels[absoluteChannel].active = false;
  channels[absoluteChannel].red = 0;
  channels[absoluteChannel].green = 0;
  channels[absoluteChannel].blue = 0;
  channels[absoluteChannel].speed = 0;
  
  Serial.printf("✓ CH%d OFF (D%d-C%d)\n", absoluteChannel, decoder, channel);
  updateDMX();
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}
```

**Why**: Per-channel `effectActive` flag must be stopped for that specific channel.

---

## DIFFERENCE BETWEEN 2 CODES

### 4-Channel Code (Old System)
- **Global effect**: 1 effect for all channels
- **Flag**: `effectRunning` (boolean global)
- **Fix**: Stop global effect when ANY channel turns off

### 60-Channel Code (New System)
- **Per-channel effect**: Each channel can run different effect
- **Flag**: `channels[].effectActive` (per channel)
- **Fix**: Stop effect only for THAT specific channel

---

## TESTING STEPS

### 1. Upload Fixed Code to ESP32

**Which code to upload?**
- If using **2 decoders (24ch + 30ch)**: Upload `esp32_dmx_60channel.ino`
- If using **old 4-channel setup**: Upload `esp32_dmx_4channel.ino`

**Upload steps**:
1. Open Arduino IDE
2. Open correct `.ino` file
3. Select Board: **ESP32 Dev Module**
4. Select Port: **COM port yang benar**
5. Click **Upload** (arrow button)
6. Wait for "Done uploading"

### 2. Test Schedule Show Again

1. **Hard refresh browser**: `Ctrl + F5`
2. **Buka Show Manager**
3. **Schedule show** dengan effects (set duration 5-10 detik)
4. **Wait for show play**
5. **Observe**:
   - Effect nyala? ✅
   - Effect mati sesuai duration? ✅✅✅

### 3. Check Serial Monitor (Optional)

Open Serial Monitor (115200 baud), should see:
```
✓ Effect 9 started on CH1
⏹️ Stopped effect due to channel OFF
Channel 1 turned OFF (Decoder 1, Ch 1)
```

---

## EXPECTED RESULT

**Sekarang**:
1. ✅ Audio nyala
2. ✅ Lampu nyala sesuai channel
3. ✅ **Lampu mati sesuai duration** (NEW!)

**Timeline example**:
```
0s:  Show starts
5s:  Effect 9 nyala di Decoder 1 Channel 1
10s: Effect MATI di Decoder 1 Channel 1 ← FIX APPLIED HERE!
15s: Show ends
```

---

## FILES MODIFIED
1. `esp32_dmx_4channel/esp32_dmx_4channel.ino` - Added effect stop in `handleChannelOff()`
2. `esp32_dmx_60channel/esp32_dmx_60channel.ino` - Added per-channel effect stop in `handleChannelOff()`

---

## STATUS
✅ Code fixed - READY TO UPLOAD TO ESP32

**CRITICAL**: Code sudah di-fix di laptop, tapi ESP32 masih pakai code lama!

**MUST DO**: Upload code yang baru ke ESP32 via Arduino IDE!
