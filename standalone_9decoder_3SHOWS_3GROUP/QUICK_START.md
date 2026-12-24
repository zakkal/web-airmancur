# ⚡ QUICK START - UPLOAD NOW

## 🎯 ONE FILE TO UPLOAD

**File:** `standalone_9decoder_3SHOWS_3GROUP_FIXED.ino`  
**Location:** This folder  
**Status:** ✅ Ready (No compilation errors)

---

## 🚀 3 STEPS TO SUCCESS

### **STEP 1: Upload Firmware (2 minutes)**
```
1. Open Arduino IDE
2. File → Open → standalone_9decoder_3SHOWS_3GROUP_FIXED.ino
3. Tools → Board → ESP32-S3-N16R8
4. Tools → Port → COM5
5. Click Upload ⬆️
6. Wait for "Done uploading"
```

### **STEP 2: Verify (30 seconds)**
```
1. Tools → Serial Monitor (115200 baud)
2. Look for:
   ✅ DMX initialized on DMX_NUM_1!
   ✅ WiFi connected!
   📍 IP Address: 192.168.43.51
   🚀 SYSTEM READY!
```

### **STEP 3: Test (1 minute)**
```
1. Open browser: http://192.168.43.51/
2. Click "Show 1" button
3. Watch lights cycle (Group 1 → 2 → 3)
4. Click "STOP"
5. Test Show 2 and Show 3
```

---

## ✅ SUCCESS INDICATORS

**Serial Monitor shows:**
```
========================================
🏛️ MONAS 9 DECODER - 3-SHOW SYSTEM
========================================
✅ 3-Group mapping built:
   Group 1: 90 channels (1,4,7,10...)
   Group 2: 90 channels (2,5,8,11...)
   Group 3: 90 channels (3,6,9,12...)
✅ DMX initialized on DMX_NUM_1!
✅ DMX task started on Core 0
✅ WiFi connected!
📍 IP Address: 192.168.43.51
✅ Web server started!
🚀 SYSTEM READY!
```

**Browser UI shows:**
- 3 colorful show buttons
- Green = Show 1 (3:11)
- Blue = Show 2 (3:09)
- Purple = Show 3 (2:45)

**DMX decoders:**
- Lights cycle in 3 groups
- Group 1 → Group 2 → Group 3 → repeat
- Speed varies by show

---

## 🎨 WHAT YOU'LL SEE

### **Show 1 (Fast - 150ms):**
- Quick cycling through 3 groups
- 1273 total cycles
- Duration: 3:11

### **Show 2 (Medium - 250ms):**
- Moderate cycling speed
- 756 total cycles
- Duration: 3:09

### **Show 3 (Slow - 200ms):**
- Slower, more visible cycling
- 825 total cycles
- Duration: 2:45

---

## ⚠️ CRITICAL: DMX_NUM_1

This firmware uses **DMX_NUM_1** which is the working DMX port.

If lights don't work:
1. Check Serial Monitor for: `✅ DMX initialized on DMX_NUM_1!`
2. If you see `DMX_NUM_2`, **wrong firmware uploaded**
3. Re-upload this file

---

## 🔧 IF UPLOAD FAILS

**Error: "Port not found"**
- Reconnect USB cable
- Check Device Manager → COM5
- Try different USB port

**Error: "Failed to connect"**
- Hold BOOT button on ESP32
- Click Upload
- Release BOOT when "Connecting..." appears

**Error: "Board not selected"**
- Tools → Board → ESP32S3 Dev Module
- Or search: "Beetrona"

---

## 📱 TEST FROM PHONE

```
1. Connect phone to WiFi "zakkal"
2. Open browser: http://192.168.43.51/
3. Tap show buttons
4. Control from anywhere on network
```

---

## 🎵 AUDIO SETUP

**SD Card (DFPlayer):**
```
001.mp3 → TANAH AIRKU (3:11)
002.mp3 → BUNGONG JEUMPA (3:09)
003.mp3 → RASA SAYANGE (2:45)
```

Format: FAT32  
Bitrate: 128kbps recommended  

---

## ✅ YOU'RE DONE!

The firmware is complete and ready. Just **upload and test!**

**Next:** Test Laravel UI at `/monas-control-v2` for full system control with audio.
