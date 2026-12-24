# 🛠️ TROUBLESHOOTING GUIDE - Standalone Fountain System

## 📌 How to Use This Guide

1. **Find your symptom** in the list below
2. **Follow diagnostic steps** in order
3. **Try solutions** one by one
4. **Document what works** for future reference

---

## 🚨 Emergency Quick Fixes

### **System Won't Start**
1. Check power supply plugged in (5V + 12V)
2. Check ESP32 VIN has 5V (use multimeter)
3. Check Serial Monitor (115200 baud) for errors
4. Try different USB cable (for programming)

### **System Randomly Restarts**
1. Power supply insufficient → Use 5V 3A (not 1A)
2. Add 1000µF capacitor on ESP32 VIN
3. Check all GND connections tight

### **Emergency Stop Not Working**
1. Touch "STOP" button on Nextion firmly
2. If still not working: **Cut power (flip switch)**
3. Check Nextion wiring (TX/RX crossover)

---

## 📊 Diagnostic Decision Tree

```
START: Does Serial Monitor show anything?
│
├─ NO → Power/USB issue
│  ├─ Check USB cable connected
│  ├─ Check ESP32 power LED on
│  ├─ Select correct COM port
│  └─ Try different USB port
│
└─ YES → What error message?
   │
   ├─ "✗ DMX Driver Failed!" → DMX Issue (Section 1)
   ├─ "✗ DFPlayer FAILED!" → DFPlayer Issue (Section 2)
   ├─ No Nextion response → Nextion Issue (Section 3)
   ├─ No audio → Audio Issue (Section 4)
   └─ DMX not working → DMX Output Issue (Section 5)
```

---

## 1️⃣ DMX Issues

### **Error: "✗ DMX Driver Failed!"**

**Diagnostic Steps:**
```
1. Check Serial Monitor:
   ✓ Does it show "✗ DMX Driver Failed!" ?
   
2. Check wiring:
   ✓ MAX3485 VCC → ESP32 3.3V (NOT 5V!)
   ✓ MAX3485 GND → Common GND
   ✓ MAX3485 DI → ESP32 GPIO 16
   ✓ MAX3485 RO → ESP32 GPIO 17
   ✓ MAX3485 DE → ESP32 GPIO 4
   ✓ MAX3485 RE → GND
   
3. Check voltage:
   ✓ Measure MAX3485 VCC: Should be 3.2V-3.4V
   ✓ If 0V → Bad connection
   ✓ If 5V → WRONG! Will damage MAX3485
```

**Solutions:**

**Solution 1: GPIO pins conflict**
- Check GPIO 16/17 not used by other devices
- Disconnect all other devices except MAX3485
- Re-upload code and test

**Solution 2: MAX3485 damaged**
- Replace MAX3485 module
- Cost: $2-3
- Double-check new module uses 3.3V (not 5V)

**Solution 3: Library issue**
- Uninstall `esp_dmx` library
- Reinstall: Tools → Manage Libraries → Search "esp_dmx" → Install
- Restart Arduino IDE
- Re-upload code

---

### **DMX Lights Not Responding**

**Diagnostic Steps:**
```
1. Check Serial Monitor:
   ✓ Does it show "✓ DMX Ready"?
   ✓ Does it show DMX output values when button pressed?
   
2. Check DMX cable:
   ✓ DMX cable connected to MAX3485 A/B terminals
   ✓ DMX cable is twisted pair (not regular wire)
   ✓ DMX cable not too long (max 300m)
   
3. Test with simple DMX fixture:
   ✓ Connect 1 DMX light directly (address 1)
   ✓ Touch Coreo 1 button → Should light up
```

**Solutions:**

**Solution 1: Wrong DMX cable**
```
Problem: Using regular wire (not twisted pair)
Fix: Buy proper DMX cable (twisted pair, 120Ω impedance)
Cost: $0.50/meter
```

**Solution 2: DMX polarity reversed**
```
Problem: A and B terminals swapped
Fix: Swap wires at MAX3485
  - A (DMX+) → Green wire
  - B (DMX-) → White wire
```

**Solution 3: Decoder address mismatch**
```
Problem: Code expects Decoder 1, but fixture is Decoder 5
Fix: 
  - Check fixture DMX address (usually DIP switches)
  - Or change code to match fixture address
```

**Solution 4: Terminator needed**
```
Problem: Long DMX cable (>50m) causing signal reflection
Fix: Add 120Ω resistor between A and B at END of DMX line
```

---

## 2️⃣ DFPlayer Issues

### **Error: "✗ DFPlayer FAILED!"**

**Diagnostic Steps:**
```
1. Check Serial Monitor:
   ✓ "✗ DFPlayer FAILED!" appears?
   
2. Check SD card:
   ✓ SD card inserted? (push until click)
   ✓ Metal contacts facing UP (towards PCB)
   ✓ SD card 1GB-32GB (not >32GB SDXC!)
   
3. Check wiring:
   ✓ DFPlayer VCC → 5V
   ✓ DFPlayer GND → Common GND
   ✓ DFPlayer RX → ESP32 GPIO 18 (TX)  CROSSED!
   ✓ DFPlayer TX → ESP32 GPIO 19 (RX)  CROSSED!
   
4. Check power:
   ✓ Measure DFPlayer VCC: Should be 4.8V-5.2V
   ✓ DFPlayer LED blinking? (reading SD card)
```

**Solutions:**

**Solution 1: SD card not detected**
```
Step 1: Remove SD card
Step 2: Check format (must be FAT32, not exFAT!)
  - Windows: Right-click → Format → FAT32
  - If FAT32 not available, use "FAT32 Format" tool
Step 3: Copy files again (001.mp3, 002.mp3, etc.)
Step 4: Re-insert SD card (metal contacts UP)
Step 5: Power cycle ESP32
```

**Solution 2: Wrong file naming**
```
Problem: Files named incorrectly
✗ WRONG: 1.mp3, music1.mp3, 001.MP3 (uppercase)
✓ CORRECT: 001.mp3, 002.mp3, 003.mp3, 004.mp3

Fix: Rename all files to 3-digit format
```

**Solution 3: SD card incompatible**
```
Problem: Some SD cards don't work with DFPlayer
Fix: Try different SD card brand
  - Recommended: SanDisk, Kingston, Samsung
  - Avoid: Cheap no-name brands
  - Size: 8GB or 16GB (not 64GB!)
```

**Solution 4: Wiring incorrect (TX/RX not crossed)**
```
Problem: TX → TX, RX → RX (WRONG!)
Fix: Must be CROSSED:
  DFPlayer TX → ESP32 GPIO 19 (RX)
  DFPlayer RX → ESP32 GPIO 18 (TX)
```

**Solution 5: DFPlayer damaged**
```
Signs: LED never blinks, no response after all fixes
Fix: Replace DFPlayer Mini module
Cost: $2-5
Test new module before soldering!
```

---

### **DFPlayer Detected But No Audio**

**Diagnostic Steps:**
```
1. Check Serial Monitor:
   ✓ "✓ DFPlayer Ready (4 MP3 files)" appears?
   ✓ When button pressed, shows "🎵 Playing: 001.mp3"?
   
2. Check audio connections:
   ✓ DFPlayer DAC_L → Amplifier Input L
   ✓ DFPlayer DAC_R → Amplifier Input R
   ✓ DFPlayer GND → Amplifier GND
   
3. Check amplifier:
   ✓ Amplifier powered (12V)?
   ✓ Amplifier LED on?
   ✓ Volume knob turned up?
   
4. Check speakers:
   ✓ Speakers connected to amplifier OUT L/R?
   ✓ Speaker polarity correct (+ and -)?
```

**Solutions:**

**Solution 1: Volume too low**
```
Fix: Increase volume in code
  Change: dfPlayer.volume(25);
  To: dfPlayer.volume(30);  // Max is 30
```

**Solution 2: Amplifier not powered**
```
Check: Amplifier needs 12V (separate from 5V!)
Fix: Connect 12V power supply to amplifier VCC+
```

**Solution 3: Audio cables loose**
```
Fix: 
  - Push 3.5mm audio jack firmly into amplifier input
  - Or solder wires directly (more reliable)
```

**Solution 4: Wrong amplifier input selected**
```
Problem: Amplifier has multiple inputs (Bluetooth/AUX/USB)
Fix: Switch amplifier to AUX input mode
```

---

## 3️⃣ Nextion Display Issues

### **Nextion Display Blank (No Power)**

**Diagnostic Steps:**
```
1. Check power LED on Nextion:
   ✓ LED on back of display lit?
   
2. Check voltage:
   ✓ Measure Nextion +5V pin: Should be 4.8V-5.2V
   ✓ If 0V → No power connected
   ✓ If <4V → Power supply weak
   
3. Check wiring:
   ✓ Nextion +5V → 5V source
   ✓ Nextion GND → Common GND
```

**Solutions:**

**Solution 1: Power not connected**
```
Fix: Connect Nextion +5V to 5V power supply
  - Use same 5V as ESP32 (share VIN)
  - Nextion needs 500mA minimum
```

**Solution 2: Power supply overloaded**
```
Problem: 5V 1A adapter powering ESP32 + Nextion + DFPlayer (too much!)
Fix: Upgrade to 5V 2A or 5V 3A adapter
```

**Solution 3: Nextion damaged**
```
Test: Connect Nextion directly to 5V adapter (no ESP32)
  - If still blank → Nextion damaged, replace
  - If works → Problem is in system wiring
```

---

### **Nextion Display Shows Logo But No UI**

**Diagnostic Steps:**
```
1. Check if .tft file uploaded:
   ✓ Did you upload .tft to Nextion via SD card?
   ✓ Did Nextion update successfully?
   
2. Check SD card:
   ✓ SD card formatted as FAT32?
   ✓ .tft file in root directory (not in folder)?
   ✓ SD card removed after update?
```

**Solutions:**

**Solution 1: .tft file not uploaded**
```
Fix:
  Step 1: Compile HMI project in Nextion Editor
  Step 2: Get .tft file from /Output folder
  Step 3: Copy .tft to SD card (FAT32, root dir)
  Step 4: Insert SD card into Nextion
  Step 5: Power on → Wait for update (shows progress)
  Step 6: When done, remove SD card
  Step 7: Power cycle Nextion
```

**Solution 2: Wrong .tft file**
```
Problem: Uploaded .tft for different display model
Fix: 
  - Check Nextion model (NX4832K035 = 3.5" Enhanced)
  - In Nextion Editor: File → New → Select correct model
  - Recreate UI and re-compile
```

**Solution 3: Corrupted SD card**
```
Fix:
  - Format SD card (FAT32)
  - Re-copy .tft file
  - Try different SD card if still fails
```

---

### **Nextion Display Works But Buttons Don't Respond**

**Diagnostic Steps:**
```
1. Check Serial Monitor:
   ✓ When you touch button, does Serial show "Nextion: [music1]"?
   ✓ If YES → Problem is in ESP32 code
   ✓ If NO → Problem is Nextion wiring or config
   
2. Check Nextion wiring:
   ✓ Nextion TX → ESP32 GPIO 27 (RX)  CROSSED!
   ✓ Nextion RX → ESP32 GPIO 26 (TX)  CROSSED!
   
3. Check baud rate:
   ✓ Nextion set to 9600 baud?
   ✓ Arduino code uses 9600 baud?
```

**Solutions:**

**Solution 1: TX/RX not crossed**
```
Problem: TX → TX, RX → RX (WRONG!)
Fix: Must be CROSSED:
  Nextion TX → ESP32 GPIO 27 (RX2)
  Nextion RX → ESP32 GPIO 26 (TX2)
```

**Solution 2: Button event not configured**
```
Fix in Nextion Editor:
  Step 1: Select button → Event tab
  Step 2: Touch Release Event: prints "music1",0
  Step 3: Compile and upload new .tft
```

**Solution 3: Baud rate mismatch**
```
Check in Nextion Editor:
  - Program.s → baud=9600
  
Check in Arduino code:
  - NextionSerial.begin(9600, ...);
  
Both must match!
```

---

## 4️⃣ Audio Quality Issues

### **Audio Plays But Distorted/Crackling**

**Diagnostic Steps:**
```
1. Check volume:
   ✓ Is volume set too high? (>80% can distort)
   
2. Check power:
   ✓ Amplifier getting stable 12V?
   ✓ Power supply sufficient (5A minimum)?
   
3. Check MP3 quality:
   ✓ MP3 bitrate? (use 128-192 kbps constant bitrate)
   ✓ File corrupted? (play on PC first)
```

**Solutions:**

**Solution 1: Volume too high**
```
Fix: Lower volume in code
  Change: dfPlayer.volume(30);
  To: dfPlayer.volume(15);
```

**Solution 2: Power supply insufficient**
```
Problem: 12V 1A adapter not enough for 50W amp
Fix: Use 12V 5A adapter minimum
```

**Solution 3: Add filter capacitor**
```
Fix: Solder 100µF capacitor on amplifier power input
  - Positive leg → VCC+
  - Negative leg → GND
  - Reduces power ripple noise
```

**Solution 4: Ground loop noise**
```
Fix: Ensure all GNDs connected to SINGLE point (star ground)
  - Don't daisy-chain GNDs
  - Use separate wires from each device to common GND point
```

**Solution 5: Use better MP3**
```
Fix: Re-encode MP3 with:
  - Bitrate: 192 kbps (constant, not VBR)
  - Sample: 44.1 kHz
  - Channels: Stereo
  - Use Audacity or similar quality encoder
```

---

## 5️⃣ System Behavior Issues

### **System Randomly Restarts**

**Diagnostic Steps:**
```
1. Check Serial Monitor:
   ✓ Does it show "Brownout detector was triggered" ?
   ✓ System restarts during music playback?
   ✓ System restarts when DMX active?
   
2. Check power supply:
   ✓ 5V adapter rating? (should be 2A minimum, 3A better)
   ✓ Voltage stable? (use multimeter, should not dip below 4.5V)
```

**Solutions:**

**Solution 1: Power supply insufficient**
```
Fix: Upgrade to higher current
  - Current: 5V 1A adapter
  - Upgrade to: 5V 3A adapter
  - Cost: ~$8
```

**Solution 2: Add bulk capacitor**
```
Fix: Solder 1000µF electrolytic capacitor
  - Across ESP32 VIN and GND
  - Positive leg → VIN
  - Negative leg → GND
  - Acts as power reservoir during peaks
```

**Solution 3: Reduce load**
```
Fix: Use separate power supply for Nextion
  - ESP32 + DFPlayer → 5V 2A
  - Nextion → Separate 5V 1A
  - Reduces load on main supply
```

---

### **Show Doesn't Loop (Stops After 3 Minutes)**

**Diagnostic Steps:**
```
1. Check code:
   ✓ Is isLoopingShow set to true?
   ✓ Is patternDuration set correctly?
   
2. Check Serial Monitor:
   ✓ After 3 minutes, shows "✅ Show completed"? → Loop not enabled
   ✓ Shows "🔁 Pattern loop #2"? → Loop working correctly
```

**Solutions:**

**Solution 1: Loop not enabled**
```
Fix: Check playMusicShow() function:
  
  // Should have this:
  isLoopingShow = true;        // Enable looping
  patternDuration = musicShow1Duration;
  
  // If missing, add it
```

**Solution 2: Duration too short**
```
Fix: Check show duration constant:
  
  const unsigned long musicShow1Duration = 180000; // 3 minutes
  
  // If too short, increase (but keep reasonable for memory)
```

---

### **Synchronization Issues (Audio/Light Not Synced)**

**Diagnostic Steps:**
```
1. Check Serial Monitor:
   ✓ DFPlayer starts playing immediately when button pressed?
   ✓ Choreography steps executing at correct timestamps?
   
2. Check choreography timing:
   ✓ Are timestamps in milliseconds (not seconds)?
   ✓ First step starts at 0ms?
```

**Solutions:**

**Solution 1: Audio delay**
```
Problem: DFPlayer takes 500ms to start playing
Fix: Add 500ms offset to all choreography timestamps
  - Or start choreography 500ms after audio
```

**Solution 2: Timestamps wrong unit**
```
Problem: Timestamps in seconds (should be milliseconds)
Fix: Multiply all timestamps by 1000
  - Example: 5 seconds → 5000 milliseconds
```

**Solution 3: DMX update too slow**
```
Fix: Reduce delay in main loop
  - Change: delay(10);
  - To: delay(5);
  - Faster DMX updates = better sync
```

---

## 6️⃣ Outdoor/Environmental Issues

### **System Works Indoors But Fails Outdoors**

**Diagnostic Steps:**
```
1. Check enclosure:
   ✓ Water ingress? (open and inspect)
   ✓ Condensation inside? (humidity)
   ✓ Overheating? (touch amplifier - too hot?)
   
2. Check cables:
   ✓ Cable glands tight?
   ✓ Silicone sealant intact?
   ✓ UV damage on cables?
```

**Solutions:**

**Solution 1: Water ingress**
```
Fix:
  - Dry all components thoroughly
  - Re-seal with silicone (wait 24hr cure)
  - Add extra cable glands
  - Tilt enclosure slightly for drainage
```

**Solution 2: Overheating**
```
Fix:
  - Add ventilation holes (top/bottom)
  - Add 12V cooling fan (40mm)
  - Mount in shade (away from direct sun)
  - Check amplifier heatsink not blocked
```

**Solution 3: Condensation**
```
Fix:
  - Add silica gel packs inside enclosure (absorb moisture)
  - Replace every 3 months
  - Ensure enclosure has small drain hole at bottom
```

---

## 🆘 Still Not Working?

### **Advanced Diagnostic: Isolate Components**

**Test ESP32 alone:**
```
1. Disconnect everything except USB
2. Upload simple blink sketch
3. If blinks → ESP32 OK
4. If not → ESP32 damaged, replace
```

**Test Nextion alone:**
```
1. Disconnect from ESP32
2. Connect to USB-TTL adapter (3.3V or 5V)
3. Touch buttons → Should see output on serial
4. If works → Nextion OK, problem is wiring
```

**Test DFPlayer alone:**
```
1. Disconnect from ESP32
2. Connect to USB-TTL adapter
3. Send test command: 0x7E 0xFF 0x06 0x03 0x00 0x00 0x01 0xEF (play track 1)
4. If plays → DFPlayer OK, problem is wiring
```

**Test Amplifier alone:**
```
1. Disconnect DFPlayer
2. Connect phone/PC to amplifier input (3.5mm)
3. Play music
4. If works → Amplifier OK, problem is DFPlayer connection
```

---

## 📞 Contact Support

### **Before Contacting:**

Gather this information:
- ✅ Serial Monitor output (copy entire text)
- ✅ Photos of wiring (clear, well-lit)
- ✅ Multimeter readings (voltages)
- ✅ What you already tried (list steps)
- ✅ When problem started (after what change?)

### **Support Channels:**

**Email:** [your-email]
- Response time: 24-48 hours
- Include all info above + photos

**Phone:** [your-phone]
- Available: Mon-Fri 9AM-5PM
- For urgent issues only

**GitHub Issues:** [repo-url/issues]
- For bugs and feature requests
- Public forum (others can help)

---

## 📚 Additional Resources

**Documentation:**
- Installation Guide: `STANDALONE_INSTALLATION_GUIDE.md`
- Wiring Reference: `WIRING_QUICK_REFERENCE.md`
- SD Card Guide: `SD_CARD_SETUP_GUIDE.md`

**Online Forums:**
- Arduino Forum: https://forum.arduino.cc/
- ESP32 Forum: https://esp32.com/
- Nextion Forum: https://nextion.tech/forums/

**Video Tutorials:**
- Search YouTube: "ESP32 DMX controller"
- Search YouTube: "DFPlayer Mini tutorial"
- Search YouTube: "Nextion display setup"

---

## ✅ Prevention Tips

**To Avoid Issues:**
1. ✅ **Test on breadboard first** (before soldering)
2. ✅ **Use quality components** (genuine, branded)
3. ✅ **Double-check wiring** (before powering on)
4. ✅ **Use correct voltages** (3.3V vs 5V vs 12V)
5. ✅ **Label all wires** (future troubleshooting)
6. ✅ **Take photos during assembly** (reference later)
7. ✅ **Keep spare parts** (ESP32, DFPlayer, SD card)
8. ✅ **Regular maintenance** (check monthly)
9. ✅ **Document any customizations** (for future you)
10. ✅ **Backup SD card** (copy MP3 files elsewhere)

---

**Remember:** 90% of problems are **wiring mistakes** or **power issues**. Always check these first! 💡

---

**Created by:** Kiro AI  
**Version:** 2.0.0  
**Last Updated:** November 23, 2026
