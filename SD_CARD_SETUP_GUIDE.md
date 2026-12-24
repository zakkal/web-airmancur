# 💾 SD CARD SETUP GUIDE - DFPlayer Mini

## 📌 Overview
DFPlayer Mini reads MP3 files from MicroSD card for audio playback. This guide shows you how to prepare the SD card correctly.

---

## 📋 Requirements

### **1. MicroSD Card Specification**
- **Size:** 1GB - 32GB (recommended: 8GB or 16GB)
- **Type:** MicroSD or MicroSDHC
- **Speed:** Class 4 or higher (Class 10 recommended)
- **Brand:** SanDisk, Kingston, Samsung (avoid cheap no-name brands)

⚠️ **IMPORTANT:** 
- **DO NOT use SD cards > 32GB** (DFPlayer doesn't support SDXC)
- Use genuine branded cards (fake cards cause playback issues)

---

## 🔧 Step 1: Format SD Card

### **Windows:**
1. Insert MicroSD card into PC (use card reader)
2. Open **File Explorer** → Right-click SD card → **Format...**
3. Settings:
   - **File System:** `FAT32` ⚠️ (NOT exFAT, NOT NTFS!)
   - **Allocation Unit Size:** `4096 bytes` (default)
   - **Volume Label:** `FOUNTAIN` (optional)
   - ✅ Check "Quick Format"
4. Click **Start** → Wait until complete
5. Click **OK**

### **Mac:**
1. Open **Disk Utility**
2. Select SD card in left sidebar
3. Click **Erase** button
4. Settings:
   - **Name:** `FOUNTAIN`
   - **Format:** `MS-DOS (FAT32)` ⚠️
   - **Scheme:** `Master Boot Record`
5. Click **Erase** → Wait until complete

### **Linux:**
```bash
# Find SD card device (e.g., /dev/sdb1)
lsblk

# Unmount if mounted
sudo umount /dev/sdb1

# Format as FAT32
sudo mkfs.vfat -F 32 /dev/sdb1
```

---

## 🎵 Step 2: Prepare MP3 Files

### **File Naming Convention**

DFPlayer Mini requires **STRICT naming**:
```
001.mp3   ← Music Show 1 (Romantic)
002.mp3   ← Music Show 2 (Energetic)
003.mp3   ← Music Show 3 (Classical)
004.mp3   ← Music Show 4 (Party)
```

⚠️ **CRITICAL RULES:**
- File name **MUST** be **3 digits** + `.mp3` extension
- Numbers: `001` to `255` (zero-padded)
- **NO spaces, NO special characters**
- **WRONG:** `music1.mp3`, `1.mp3`, `show 1.mp3` ❌
- **CORRECT:** `001.mp3`, `002.mp3` ✅

### **MP3 File Specifications**

Recommended MP3 settings for best compatibility:
- **Bitrate:** 128 kbps or 192 kbps (avoid VBR - variable bitrate)
- **Sample Rate:** 44.1 kHz or 48 kHz
- **Channels:** Stereo or Mono
- **Format:** MP3 (MPEG-1 Layer 3)
- **Duration:** 19 minutes each

### **How to Convert/Rename Files**

**Using Windows:**
1. Copy your 4 music files to SD card
2. Rename them one by one:
   - Right-click → Rename → Type `001.mp3` (then Enter)
   - Right-click → Rename → Type `002.mp3`
   - Continue for 003.mp3 and 004.mp3

**Using Command Line (Windows):**
```cmd
cd /d E:\
ren "romantic song.mp3" 001.mp3
ren "energetic song.mp3" 002.mp3
ren "classical song.mp3" 003.mp3
ren "party song.mp3" 004.mp3
```

**Using Command Line (Linux/Mac):**
```bash
cd /media/FOUNTAIN
mv romantic_song.mp3 001.mp3
mv energetic_song.mp3 002.mp3
mv classical_song.mp3 003.mp3
mv party_song.mp3 004.mp3
```

---

## 📂 Step 3: SD Card Folder Structure

### **Simple Method (Root Directory)** ⭐ RECOMMENDED

Place MP3 files directly in root (no folders):
```
SD Card (E:\)
├── 001.mp3  (19:00 minutes - Romantic)
├── 002.mp3  (19:00 minutes - Energetic)
├── 003.mp3  (19:00 minutes - Classical)
└── 004.mp3  (19:00 minutes - Party)
```

### **Advanced Method (Folders)** - OPTIONAL

You can organize by folders, but DFPlayer numbering changes:
```
SD Card (E:\)
├── 01\
│   ├── 001.mp3  ← Folder 1, Track 1
│   ├── 002.mp3  ← Folder 1, Track 2
│   └── 003.mp3
└── 02\
    ├── 001.mp3  ← Folder 2, Track 1
    └── 002.mp3
```

**For this project, USE ROOT DIRECTORY METHOD!**

---

## ✅ Step 4: Verify SD Card

### **Check File List:**
1. Open SD card in File Explorer
2. Verify you see:
   ```
   001.mp3
   002.mp3
   003.mp3
   004.mp3
   ```
3. Check file properties:
   - Each file should be ~15-25 MB (for 19-min song at 128 kbps)
   - Total size: ~60-100 MB

### **Check File Naming:**
- ✅ **CORRECT:** `001.mp3`, `002.mp3`, `003.mp3`, `004.mp3`
- ❌ **WRONG:** `1.mp3`, `music1.mp3`, `001.MP3` (uppercase), `001 .mp3` (space)

### **Test MP3 Files on PC:**
Before inserting into DFPlayer, test each file on your computer:
1. Double-click each MP3 → Should play correctly
2. Check duration: Should be ~19 minutes
3. Check audio quality: Clear, no distortion

---

## 🔌 Step 5: Insert SD Card into DFPlayer

1. **Eject SD card safely** from PC:
   - Windows: Right-click drive → "Eject"
   - Mac: Drag icon to Trash
   - Linux: `sudo umount /dev/sdb1`

2. **Insert into DFPlayer Mini:**
   - Push MicroSD card into slot on DFPlayer
   - Card should click into place
   - Metal contacts facing UP (towards PCB)

3. **Power on ESP32:**
   - DFPlayer LED should blink (reading SD card)
   - Serial Monitor should show: `✓ DFPlayer Ready (4 MP3 files)`

---

## 🧪 Testing

### **Test via Serial Monitor:**

1. Upload ESP32 code
2. Open Serial Monitor (115200 baud)
3. Check output:
   ```
   ✓ DFPlayer Ready (4 MP3 files)
   ```

4. Touch Nextion button → Should play music

### **If DFPlayer shows 0 files:**

**Problem: SD card not detected**
- ✅ Check SD card inserted correctly (metal contacts UP)
- ✅ Check SD card formatted as FAT32 (not exFAT)
- ✅ Try different SD card (some cards incompatible)
- ✅ Check DFPlayer wiring (VCC=5V, GND=GND)

**Problem: Files not playing**
- ✅ Check file names: Must be `001.mp3`, `002.mp3` (3 digits)
- ✅ Check MP3 format: Must be standard MP3 (not M4A, WAV, etc.)
- ✅ Check bitrate: Use 128 kbps constant bitrate (not VBR)
- ✅ Reformat SD card and copy files again

---

## 📦 Sample Music Files

### **Where to Get 19-Minute Music?**

**Option 1: Mix multiple songs**
- Use audio editor (Audacity, Adobe Audition)
- Combine 3-4 songs to reach 19 minutes
- Export as MP3 (128 kbps, 44.1 kHz)

**Option 2: Extended DJ mixes**
- Search: "19 minute DJ mix"
- Download from YouTube (using youtube-dl or similar)
- Convert to MP3

**Option 3: Classical/Ambient music**
- Many classical pieces are 15-20 minutes
- Search: "long classical music", "ambient 20 minutes"

**Option 4: Create loop in Audacity**
- Take a 3-minute song
- Copy and paste 6 times (3×6 = 18 minutes)
- Add fade in/out between loops
- Export as 001.mp3

---

## 🎯 Recommended Audio Editor: Audacity (Free)

### **Download:**
- Website: https://www.audacityteam.org/
- Free, open-source, Windows/Mac/Linux

### **Quick Tutorial: Create 19-min loop**

1. **Open Audacity**
2. **Import song:**
   - File → Open → Select your 3-minute song
3. **Select all:** Ctrl+A (Windows) or Cmd+A (Mac)
4. **Copy:** Ctrl+C
5. **Go to end:** Ctrl+End
6. **Paste 5 times:** Ctrl+V (repeat 5×)
   - Now you have: 3 min × 6 = 18 minutes
7. **Add fade between segments:**
   - Select last 2 seconds of segment
   - Effect → Fade Out
   - Select first 2 seconds of next segment
   - Effect → Fade In
8. **Export:**
   - File → Export → Export as MP3
   - Quality: 128 kbps constant
   - Channels: Stereo
   - Sample Rate: 44100 Hz
   - Save as: `001.mp3`

---

## 🔊 Audio Quality Recommendations

| Setting | Value | Why |
|---------|-------|-----|
| **Bitrate** | 128 kbps | Good quality, small file size |
| **Sample Rate** | 44.1 kHz | CD quality, compatible |
| **Channels** | Stereo | Full sound experience |
| **Format** | MP3 (CBR) | Most compatible with DFPlayer |

**Avoid:**
- ❌ VBR (Variable Bitrate) → Can cause playback issues
- ❌ High bitrate (>256 kbps) → Unnecessary, wastes space
- ❌ Low bitrate (<64 kbps) → Poor audio quality
- ❌ Other formats (M4A, AAC, WAV) → DFPlayer only plays MP3

---

## 🛠️ Troubleshooting

### **Problem: "✗ DFPlayer FAILED!"**

**Solution 1: Check wiring**
```
DFPlayer → ESP32
VCC  → VIN (5V)  ✅
GND  → GND       ✅
RX   → GPIO 18   ✅ (ESP32 TX)
TX   → GPIO 19   ✅ (ESP32 RX)
```

**Solution 2: Check SD card**
- Try different SD card
- Reformat as FAT32
- Use smaller card (8GB or 16GB)

**Solution 3: Check power**
- DFPlayer needs stable 5V
- Try separate 5V power supply
- Add 100µF capacitor between VCC and GND

### **Problem: Music plays but sounds distorted**

**Solution:**
- Lower volume: `dfPlayer.volume(15);` (instead of 25)
- Check speaker impedance (should be 4Ω or 8Ω)
- Check amplifier power rating
- Use better quality MP3 (192 kbps)

### **Problem: Music stops randomly**

**Solution:**
- SD card not genuine → Try different brand
- Power supply insufficient → Use 5V 2A adapter
- SD card corrupted → Reformat and copy files again

---

## ✅ Final Checklist

```
☐ MicroSD card 1GB-32GB (genuine brand)
☐ SD card formatted as FAT32
☐ 4 MP3 files prepared (19 minutes each)
☐ Files named: 001.mp3, 002.mp3, 003.mp3, 004.mp3
☐ Files copied to SD card root directory
☐ Files tested on PC (play correctly)
☐ SD card inserted into DFPlayer (metal contacts UP)
☐ DFPlayer connected to ESP32 correctly
☐ Serial Monitor shows: "✓ DFPlayer Ready (4 MP3 files)"
☐ Test button on Nextion → Music plays
```

---

**Created by:** Kiro AI  
**Date:** November 23, 2026  
**Version:** 1.0.0
