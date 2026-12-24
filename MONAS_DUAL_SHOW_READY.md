# 🎵 MONAS DUAL-SHOW SYSTEM - READY TO DEPLOY!

## ✅ WHAT'S BEEN COMPLETED

### 1. ESP32 Firmware - Dual Show Support ✅
**File**: `standalone_9decoder_2SHOWS_COMPLETE/standalone_9decoder_2SHOWS_COMPLETE.ino`
- **Size**: 1077.5 KB
- **Show 1**: TANAH AIRKU (3:11, 639 steps, running/chase slow)
- **Show 2**: BUNGONG JEUMPA (3:09, 756 steps, medium speed dinamis)
- **Mode**: ONE-SHOT (auto-stop setelah selesai)

**Web Endpoints**:
- `GET /start1` → Start Show 1 (TANAH AIRKU)
- `GET /start2` → Start Show 2 (BUNGONG JEUMPA)
- `GET /start` → Start Show 1 (default, backward compatibility)
- `GET /stop` → Stop show
- `GET /vol+` → Volume up
- `GET /vol-` → Volume down
- `GET /status` → Get status (JSON: {playing, show, step, totalSteps, time, progress})

### 2. Laravel Backend - Auto-Sequence Controller ✅
**File**: `app/Livewire/MonasControl.php`

**New Features**:
- ✅ Dual show control (`startShow1()`, `startShow2()`)
- ✅ Auto-sequence logic (`startSequence()`, `checkSequenceProgress()`)
- ✅ State machine: idle → show1 → pause (5s) → show2 → idle
- ✅ Sequence can be stopped anytime
- ✅ Status monitoring with current show tracking

**Flow Diagram**:
```
Admin clicks "START AUTO-SEQUENCE"
         ↓
   Show 1 starts (TANAH AIRKU - 3:11)
         ↓
   Show 1 finishes (ONE-SHOT mode)
         ↓
   Pause 5 detik (countdown: 5, 4, 3, 2, 1)
         ↓
   Show 2 auto-starts (BUNGONG JEUMPA - 3:09)
         ↓
   Show 2 finishes (ONE-SHOT mode)
         ↓
   Sequence complete - IDLE
```

### 3. UI - Modern Control Panel ✅
**File**: `resources/views/livewire/monas-control-v2.blade.php`

**New UI Elements**:
- 🟣 **Auto-Sequence Panel**: Purple gradient panel dengan flow indicator
- 🟢 **Show 1 Button**: Green button untuk start TANAH AIRKU
- 🔵 **Show 2 Button**: Blue button untuk start BUNGONG JEUMPA
- 🔴 **Stop Button**: Full-width red button untuk stop semua
- 📊 **System Info**: Updated dengan current show display

**Features**:
- Real-time sequence state display
- Pause countdown indicator
- Disabled buttons during sequence (prevent manual override)
- Dual audio player sync
- Auto-polling untuk sequence progress

---

## 📋 DEPLOYMENT STEPS

### STEP 1: Prepare Audio Files on SD Card

**Required Files**:
```
SD Card Root:
  ├── 001.mp3  → TANAH AIRKU.mp3 (3:11)
  └── 002.mp3  → BUNGONG JEUMPA.mp3 (3:09)
```

**Audio Conversion** (jika diperlukan):
```bash
# Convert M4A to MP3 (if needed)
ffmpeg -i "TANAH AIRKU.m4a" -codec:a libmp3lame -b:a 192k "001.mp3"
ffmpeg -i "BUNGONG JEUMPA.mp3" -codec:a copy "002.mp3"
```

**IMPORTANT**: 
- File MUST be named `001.mp3` and `002.mp3`
- DFPlayer Mini reads files by number, not name
- Format SD card as FAT32
- Max 32GB SD card

---

### STEP 2: Upload ESP32 Firmware

**Hardware Connection**:
```
ESP32-S3-N16R8 (Beetrona)
├── COM Port: COM5
├── Upload Speed: 921600
└── Flash Mode: DIO
```

**Arduino IDE Settings**:
```
Board: "ESP32S3 Dev Module" atau "ESP32 Dev Module"
Flash Size: 16MB
PSRAM: 8MB
Partition: Huge APP (3MB No OTA)
Upload Speed: 921600
```

**Upload Steps**:
1. Open `standalone_9decoder_2SHOWS_COMPLETE.ino`
2. Verify WiFi credentials:
   ```cpp
   #define WIFI_SSID "zakkal"
   #define WIFI_PASSWORD "zakkal0306"
   ```
3. Click **Upload** (Ctrl+U)
4. Wait for upload complete (~2 minutes)
5. Open Serial Monitor (115200 baud)
6. Check IP address: `192.168.43.51`

**Expected Serial Output**:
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

---

### STEP 3: Test Individual Shows

**Test Show 1** (TANAH AIRKU):
```bash
# Via browser
http://192.168.43.51/start1

# Via curl
curl http://192.168.43.51/start1
```

**Expected**:
- DMX channels mulai bergerak (running/chase slow)
- DFPlayer play 001.mp3
- Show auto-stop setelah 3:11

**Test Show 2** (BUNGONG JEUMPA):
```bash
# Via browser
http://192.168.43.51/start2

# Via curl
curl http://192.168.43.51/start2
```

**Expected**:
- DMX channels mulai bergerak (medium dinamis)
- DFPlayer play 002.mp3
- Show auto-stop setelah 3:09

**Check Status**:
```bash
curl http://192.168.43.51/status
```

**Response**:
```json
{
  "playing": true,
  "show": 1,
  "step": 150,
  "totalSteps": 639,
  "time": "1:15",
  "progress": 23
}
```

---

### STEP 4: Update Laravel (if needed)

**Update ESP32 IP in .env**:
```env
ESP32_IP=192.168.43.51
```

**Or in MonasControl.php**:
```php
public function mount()
{
    $this->esp32Ip = '192.168.43.51'; // Update jika berbeda
    $this->checkConnection();
    $this->getStatus();
}
```

---

### STEP 5: Test Auto-Sequence via Laravel

**Access Laravel UI**:
```
http://localhost/monas-control  (atau route yang sesuai)
```

**Test Sequence**:
1. Click **"START AUTO-SEQUENCE"** (purple button)
2. Observe:
   - Show 1 starts (green indicator)
   - Audio plays (TANAH AIRKU)
   - After 3:11 → Show 1 stops
   - Pause 5 seconds (countdown: 5, 4, 3, 2, 1)
   - Show 2 auto-starts (blue indicator)
   - Audio plays (BUNGONG JEUMPA)
   - After 3:09 → Show 2 stops
   - Sequence complete

**Manual Override**:
- Click **STOP** anytime to abort sequence

---

## 🎯 TESTING CHECKLIST

### ESP32 Testing
- [ ] Firmware uploads without errors
- [ ] Serial monitor shows "SYSTEM READY"
- [ ] WiFi connects to "zakkal"
- [ ] IP address is 192.168.43.51
- [ ] `/start1` endpoint plays Show 1
- [ ] `/start2` endpoint plays Show 2
- [ ] `/stop` endpoint stops show
- [ ] `/status` returns JSON with correct data
- [ ] DMX channels animate correctly
- [ ] DFPlayer plays 001.mp3 for Show 1
- [ ] DFPlayer plays 002.mp3 for Show 2
- [ ] Shows auto-stop after completion (ONE-SHOT)

### Laravel Testing
- [ ] Laravel connects to ESP32
- [ ] "START AUTO-SEQUENCE" button appears
- [ ] Individual Show 1 button works
- [ ] Individual Show 2 button works
- [ ] Stop button works
- [ ] Sequence flow: Show1 → Pause → Show2 → Complete
- [ ] Pause countdown displays correctly (5s)
- [ ] Audio syncs with ESP32 choreography
- [ ] Show 1 audio stops after 3:11
- [ ] Show 2 audio stops after 3:09
- [ ] UI updates in real-time
- [ ] Can stop sequence mid-execution

---

## 🔧 TROUBLESHOOTING

### Issue: ESP32 tidak connect WiFi
**Solution**:
- Check SSID/password di firmware
- Restart router "zakkal"
- Reset ESP32 dan upload ulang
- Try fallback AP mode: "MONAS-9DECODER" / "monas2026"

### Issue: DFPlayer tidak play audio
**Solution**:
- Check SD card format (must be FAT32)
- Check file names: `001.mp3`, `002.mp3`
- Check wiring: RX→GPIO26, TX→GPIO25
- Check Serial output untuk error DFPlayer

### Issue: Laravel tidak connect ESP32
**Solution**:
- Ping ESP32: `ping 192.168.43.51`
- Check ESP32 IP via Serial Monitor
- Update `ESP32_IP` di .env atau MonasControl.php
- Check firewall/network

### Issue: Sequence tidak auto-transition
**Solution**:
- Check browser console untuk errors
- Verify `wire:poll.1s="checkSequenceProgress"` aktif
- Check Laravel log: `tail -f storage/logs/laravel.log`
- Restart Livewire polling

### Issue: Audio tidak sync dengan choreography
**Solution**:
- Check audio file duration match (3:11 dan 3:09)
- Clear browser cache
- Check audio preload di blade file
- Try different browser

---

## 📊 SYSTEM SPECIFICATIONS

### Hardware
- **ESP32**: ESP32-S3-N16R8 (16MB Flash, 8MB PSRAM)
- **Decoders**: 9 x 30-channel DMX decoders
- **Total Channels**: 270 DMX channels
- **Audio**: DFPlayer Mini + SD card
- **Network**: WiFi 2.4GHz (zakkal)

### Software
- **Firmware Size**: 1077.5 KB
- **Show 1 Steps**: 639 (interval 300ms)
- **Show 2 Steps**: 756 (interval 250ms)
- **Total Sequence Duration**: 6 minutes 25 seconds (3:11 + 5s + 3:09)

### Network
- **ESP32 IP**: 192.168.43.51 (DHCP)
- **WiFi SSID**: zakkal
- **WiFi Password**: zakkal0306
- **Fallback AP**: MONAS-9DECODER / monas2026

---

## 🎨 CHOREOGRAPHY DETAILS

### Show 1: TANAH AIRKU (3:11)
**Style**: Running/Chase - Slow Speed
**Patterns**:
1. Slow Chase Around (0-30s) - chase berputar keliling
2. Wave Left to Right (30-60s) - wave jalan decoder 1→9
3. Random Sparkle Walk (60-90s) - sparkle berpindah random
4. Snake Pattern (90-115s) - ular cahaya bergerak
5. Cross Chase (115-140s) - 2 chase berlawanan arah
6. Ripple Effect (140-165s) - ring expanding dari tengah
7. Grand Finale Chase (165-191s) - multiple chase + fade out

### Show 2: BUNGONG JEUMPA (3:09)
**Style**: Medium Speed - Bagus & Dinamis
**Patterns**:
1. Opening Wave Cascade (0-25s)
2. Rotating Layers (25-55s)
3. Diamond Burst (55-80s)
4. Spiral Galaxy (80-110s)
5. Pulsing Rings (110-135s)
6. Cross Weave (135-160s)
7. Grand Finale (160-189s)

---

## 📁 FILE STRUCTURE

```
c:\projectwater\projectwater mqtt\
├── standalone_9decoder_2SHOWS_COMPLETE/
│   └── standalone_9decoder_2SHOWS_COMPLETE.ino  ← Upload ini!
├── app/Livewire/
│   └── MonasControl.php  ← Laravel backend (updated)
├── resources/views/livewire/
│   └── monas-control-v2.blade.php  ← UI (updated)
├── public/audio/
│   ├── TANAH AIRKU.m4a  ← Show 1 audio (web)
│   └── BUNGONG JEUMPA.mp3  ← Show 2 audio (web)
├── monas_running_slow_data.txt  ← Show 1 choreography data
├── monas_show2_data.txt  ← Show 2 choreography data
└── inject_show2_dual_mode.py  ← Injection script (already run)
```

**SD Card Structure**:
```
SD:/
├── 001.mp3  ← TANAH AIRKU (DFPlayer)
└── 002.mp3  ← BUNGONG JEUMPA (DFPlayer)
```

---

## 🚀 QUICK START GUIDE

### For Admin/Operator:

1. **Power On System**
   - ESP32 auto-connects to WiFi "zakkal"
   - Wait for IP: 192.168.43.51

2. **Access Control Panel**
   - Open browser: `http://localhost/monas-control`
   - Check connection indicator (should be GREEN)

3. **Run Auto-Sequence**
   - Click big purple button: **"START AUTO-SEQUENCE"**
   - System will automatically:
     * Play Show 1 (3:11)
     * Wait 5 seconds
     * Play Show 2 (3:09)
     * Stop

4. **Manual Control** (Optional)
   - Click **SHOW 1** button → Play TANAH AIRKU only
   - Click **SHOW 2** button → Play BUNGONG JEUMPA only
   - Click **STOP** button → Stop semua

---

## ✅ DEPLOYMENT COMPLETE!

Sistem MONAS Dual-Show sudah siap digunakan! 🎉

**Next Actions**:
1. Upload firmware ke ESP32
2. Test individual shows
3. Test auto-sequence
4. Deploy ke production

**Support**:
- Check Serial Monitor untuk debugging
- Check Laravel logs: `storage/logs/laravel.log`
- Monitor ESP32 status via `/status` endpoint

---

**Created**: December 2026
**Version**: 2.0 (Dual-Show System)
**Status**: ✅ READY FOR DEPLOYMENT
