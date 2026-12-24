# ✨ RANDOM SPARKLE EFFECT (EFEK NGACAK!)

## 🎯 REQUIREMENT
Lu mau choreography yang:
- ✅ **Jangan wave** (gak jalan)
- ✅ **Jangan lama-lama** (cepet, dinamis)
- ✅ **Efek ngacak** (random, kayak kelap-kelip acak/sparkle)

---

## 🎨 IMPLEMENTASI: RANDOM SPARKLE

### Pattern:
```
Group 1 Active (0-2 detik):
  - Random pilih 25 channel dari group 1 (1,4,7,10,13...)
  - Nyala 255 (full brightness)
  - Update setiap 100ms (cepet!)
  - Channel yang nyala BEDA-BEDA tiap update (random!)
  - Kesan: Kelap-kelip acak, hidup, dinamis!

Group 2 Active (2-4 detik):
  - Same pattern, tapi dari group 2 (2,5,8,11,14...)
  
Group 3 Active (4-6 detik):
  - Same pattern, tapi dari group 3 (3,6,9,12,15...)

Repeat cycle untuk 3 menit (duration show)
```

---

## ⚙️ PARAMETERS

### Sparkle Timing:
```cpp
const int groupDuration = 2000;      // 2 detik per group
const int sparkleInterval = 100;     // Update setiap 100ms (10x per detik)
const int sparkleCount = 25;         // 25 channel nyala per step (dari 90)
```

**Artinya**:
- Setiap 100ms, random pilih **25 channel baru** dari 90 channel group
- Dalam 2 detik, ada **20 perubahan** random pattern
- Effect: Kelap-kelip cepet, random, kayak sparkle/twinkle!

---

## 🔧 HOW IT WORKS

### Step 1: Group Switching (2 detik)
```cpp
if (now - lastGroupChange >= groupDuration) {
  lastGroupChange = now;
  currentActiveGroup = (currentActiveGroup + 1) % 3;
  // Switch ke group berikutnya
}
```

### Step 2: Sparkle Update (100ms)
```cpp
if (now - lastSparkleUpdate >= sparkleInterval) {
  // Clear all DMX
  for (int i=1; i<=512; i++) dmxData[i] = 0;
  
  // Random pilih 25 channels dari active group
  for (int i = 0; i < sparkleCount; i++) {
    int randomIndex = random(0, 90);      // Random 0-89
    int channel = activeGroup[randomIndex]; // Get channel dari group
    dmxData[channel] = 255;               // Nyala full!
  }
}
```

**Result**: 
- Tiap 100ms, ada **25 channel baru** yang nyala (random)
- 65 channel lain mati
- Next 100ms, **pilih 25 channel baru lagi** (bisa overlap, bisa beda)
- Kesan: **Sparkle/twinkle random** yang cepet dan hidup!

---

## 🎬 VISUAL EXAMPLE

```
Time: 0.0s - Group 1 active
  Ch 1, 4, 10, 16, 22... (25 random) → NYALA
  
Time: 0.1s - Still Group 1
  Ch 7, 13, 19, 28, 34... (25 random baru) → NYALA
  Yang tadi mati, ini channel baru
  
Time: 0.2s - Still Group 1
  Ch 1, 10, 25, 31, 40... (25 random baru lagi) → NYALA
  
... repeat 20x dalam 2 detik
  
Time: 2.0s - Switch to Group 2
  Ch 2, 8, 14, 20, 26... (25 random dari group 2) → NYALA
  
... dst
```

**Kesan untuk mata**: Kelap-kelip random cepet, kayak **sparkle/twinkle**, hidup dan dinamis! ✨

---

## 🎛️ ADJUST PARAMETERS

### Mau Lebih Cepet?
```cpp
const int sparkleInterval = 50;  // Update setiap 50ms (20x per detik)
```

### Mau Lebih Banyak Channel Nyala?
```cpp
const int sparkleCount = 40;  // 40 channel nyala (dari 90)
```

### Mau Lebih Lama per Group?
```cpp
const int groupDuration = 3000;  // 3 detik per group
```

---

## 📋 UPLOAD & TEST

### STEP 1: Upload Firmware
1. Open Arduino IDE
2. File → Open → `standalone_9decoder_3SHOWS_3GROUP_WAVE.ino`
3. Upload ke COM5 (ESP32-S3)
4. Wait for "Hard resetting via RTS pin..."

### STEP 2: Monitor Serial (115200 baud)
Expected output:
```
========================================
🏛️ MONAS WAVE CHASE SYSTEM
========================================
✅ Groups: 90, 90, 90 channels
✅ DMX on DMX_NUM_1!
✅ DMX task Core 0
✅ DFPlayer OK
✅ WiFi OK!
📍 IP: 192.168.43.51
✅ Web ready!
========================================
🚀 READY!
✨ Sparkle: 2sec per group (random ngacak!)
========================================
```

### STEP 3: Test Show
1. Press button di ESP32, atau
2. Browser: `http://192.168.43.51/start1`
3. **Watch DMX lights**:
   - Harus **kelap-kelip random cepet**
   - Setiap 2 detik, **switch ke group berikutnya**
   - Pattern nya **random**, gak berulang persis

---

## ✅ EXPECTED RESULT

**BEFORE** (Static - boring):
```
Group 1: Semua channel nyala terus (diem) → 2 detik
Group 2: Semua channel nyala terus (diem) → 2 detik
Group 3: Semua channel nyala terus (diem) → 2 detik
```

**AFTER** (Sparkle - hidup!):
```
Group 1: Kelap-kelip random cepet ✨ → 2 detik
Group 2: Kelap-kelip random cepet ✨ → 2 detik
Group 3: Kelap-kelip random cepet ✨ → 2 detik
```

**Efek untuk mata**: 
- Hidup dan dinamis! 
- Random sparkle/twinkle
- Cepet tapi gak lama-lama
- Jangan wave (gak jalan sequential)

---

## 🎯 WHAT'S NEXT

After upload and test:
1. **Report hasil**: Pattern nya sesuai atau mau adjust?
2. **Adjust speed**: Terlalu cepet? Terlalu lambat?
3. **Adjust density**: Terlalu banyak/sedikit channel nyala?
4. **Test all 3 shows**: Make sure semuanya work!

---

**Upload sekarang dan kasih tau hasilnya!** ✨🚀
