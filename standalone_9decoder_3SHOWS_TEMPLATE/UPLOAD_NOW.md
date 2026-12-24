# 🚀 UPLOAD MONAS DUAL-SHOW FIRMWARE

## QUICK UPLOAD GUIDE

### Hardware Setup
1. **Connect ESP32 to PC**
   - USB Cable → COM5
   - ESP32-S3-N16R8 (Beetrona)

2. **Insert SD Card to DFPlayer**
   - SD card with 001.mp3 and 002.mp3
   - Already formatted FAT32

---

## Arduino IDE Settings

```
Board: "ESP32S3 Dev Module"
Upload Speed: 921600
CPU Frequency: 240MHz
Flash Mode: QIO
Flash Size: 16MB (128Mb)
Partition Scheme: Huge APP (3MB No OTA/1MB SPIFFS)
PSRAM: OPI PSRAM
Core Debug Level: None
```

**Alternative Board**: "ESP32 Dev Module" (jika ESP32S3 tidak ada)

---

## Upload Steps

1. **Open Firmware**
   ```
   File → Open → standalone_9decoder_2SHOWS_COMPLETE.ino
   ```

2. **Select Board**
   ```
   Tools → Board → ESP32 Arduino → ESP32S3 Dev Module
   ```

3. **Select Port**
   ```
   Tools → Port → COM5
   ```

4. **Verify Settings**
   ```
   Tools → Upload Speed → 921600
   Tools → Flash Size → 16MB (128Mb)
   Tools → Partition Scheme → Huge APP (3MB No OTA)
   Tools → PSRAM → OPI PSRAM
   ```

5. **Click Upload** (Ctrl+U)

6. **Wait** (~2-3 minutes)
   - Compiling... (1-2 min)
   - Connecting...
   - Writing... (30-60 sec)
   - Hash validation...
   - Done! ✅

---

## Verify Upload

### Serial Monitor (115200 baud)

Expected output:
```
========================================
🏛️ MONAS 9 DECODER SYSTEM
========================================
📡 Initializing DMX...
✅ DMX initialized!
✅ DMX task started on Core 0
🎵 Initializing DFPlayer...
✅ DFPlayer ready!
🔊 Volume set to: 25
📶 Connecting to WiFi...
✅ WiFi connected!
📍 IP Address: 192.168.43.51
✅ Web server started!
========================================
🚀 SYSTEM READY!
📊 Show 1: 639 steps (3:11)
📊 Show 2: 756 steps (3:09)
⏱️ Mode: ONE-SHOT (auto-stop)
========================================
```

✅ **If you see this → Upload SUCCESS!**

---

## Quick Test

### Test via Browser

**Test Show 1**:
```
http://192.168.43.51/start1
```
Expected: DMX animate (slow chase) + audio 001.mp3

**Test Show 2**:
```
http://192.168.43.51/start2
```
Expected: DMX animate (medium dynamic) + audio 002.mp3

**Test Status**:
```
http://192.168.43.51/status
```
Expected: JSON response dengan show info

---

## Troubleshooting

### Upload Failed
- **Error**: "Serial port busy"
  - **Fix**: Close Serial Monitor
  - **Fix**: Disconnect/reconnect USB
  - **Fix**: Try different USB cable

- **Error**: "Connecting..."
  - **Fix**: Press and hold BOOT button
  - **Fix**: Click Upload, release BOOT when "Writing..."

- **Error**: "Not enough space"
  - **Fix**: Change partition to "Huge APP (3MB No OTA)"

### No WiFi Connection
- **Check**: SSID = "zakkal", Password = "zakkal0306"
- **Fix**: Change di firmware line 25-26
- **Alternative**: Connect to AP "MONAS-9DECODER" / "monas2026"

### DFPlayer Not Working
- **Check**: SD card FAT32 format
- **Check**: Files named 001.mp3 and 002.mp3
- **Check**: Wiring RX→GPIO26, TX→GPIO25

---

## Next Steps

After successful upload:

1. ✅ Verify Serial Monitor output
2. ✅ Test individual shows via browser
3. ✅ Access Laravel control panel
4. ✅ Test auto-sequence
5. ✅ Deploy to production!

---

**Upload Time**: ~2-3 minutes
**Firmware Size**: 1077.5 KB
**Status**: READY TO UPLOAD! 🚀
