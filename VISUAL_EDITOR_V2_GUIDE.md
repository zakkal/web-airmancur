# 🎨 VISUAL EDITOR V2 - UPDATE GUIDE

## 🆕 NEW FEATURES

### 1️⃣ **PLAY/STOP SHOW**
Sekarang bisa **play show langsung** dari editor!
- Tombol **▶️ PLAY SHOW** → Play choreography real-time ke pompa
- Tombol **⏹️ STOP SHOW** → Stop show

### 2️⃣ **AUDIO FILE INPUT**
Field untuk input nama file audio:
- Input: `TANAH AIRKU.mp3`
- Nanti disertakan di PHP export

### 3️⃣ **TIME RANGE (Start → End)**
Sekarang pakai **range waktu**, bukan single time!
- **Start**: Detik mulai (e.g., 0, 5, 10)
- **End**: Detik selesai (e.g., 5, 10, 15)
- **Duration**: End - Start (auto calculated)

---

## 🚀 CARA PAKAI (UPDATED)

### Step 1: Set Audio File
Ketik nama audio di input **"🎵 Audio File"**:
```
TANAH AIRKU.mp3
```
atau
```
BUNGONG JEUMPA.mp3
```

### Step 2: Bikin Keyframe dengan TIME RANGE

#### Contoh: Decoder 1 nyala 0-5 detik

1. Klik **ALL ON** di card Decoder 1 (button jadi hijau)
2. Input **Start**: `0`
3. Input **End**: `5`
4. Klik **💾 SAVE Range**

Keyframe muncul di timeline: **"0s → 5s"**

#### Contoh: Decoder 2,3 nyala 5-10 detik

1. Klik **ALL OFF** (clear semua)
2. Klik **ALL ON** di card Decoder 2
3. Klik **ALL ON** di card Decoder 3
4. Input **Start**: `5`
5. Input **End**: `10`
6. Klik **💾 SAVE Range**

Keyframe muncul: **"5s → 10s"**

#### Auto Increment
Setelah save, **Start** auto berubah jadi **End** sebelumnya, dan **End** auto +5 detik!

Contoh:
- Save 0→5 detik
- Start auto jadi 5, End auto jadi 10
- Tinggal set channel baru, terus save lagi!

---

### Step 3: PLAY SHOW (Live Preview!)

Kalau ESP32 online dan udah ada keyframe:

1. Klik tombol **▶️ PLAY SHOW**
2. Editor akan **play choreography** sesuai timeline
3. Channel nyala/mati **real-time** sesuai keyframe!
4. Pompa nyala sesuai pattern! 🎯

**Stop show**:
Klik tombol **⏹️ STOP SHOW** → Semua channel OFF

---

### Step 4: Export PHP

Sama kayak sebelumnya:
1. Klik **📤 Export PHP**
2. Copy code
3. Save as `generate_show3_custom.php`
4. Run: `php generate_show3_custom.php`

**Export sekarang include**:
- Audio filename di header
- Time range (start-end) di tiap keyframe
- Auto OFF antara keyframe

---

## 💡 CONTOH WORKFLOW LENGKAP

### Bikin Show: 30 Detik dengan 5 Keyframe

#### Keyframe 1: Intro (0-5s) - Decoder 1,2,3
```
1. Set audio: "MY_SONG.mp3"
2. ALL ON: Decoder 1,2,3
3. Start: 0, End: 5
4. SAVE
```

#### Keyframe 2: Build (5-10s) - Decoder 4,5,6
```
1. ALL OFF
2. ALL ON: Decoder 4,5,6
3. Start: 5, End: 10 (auto terisi!)
4. SAVE
```

#### Keyframe 3: Climax (10-15s) - ALL
```
1. ALL ON (semua decoder)
2. Start: 10, End: 15
3. SAVE
```

#### Keyframe 4: Highlight (15-25s) - Decoder 10,11
```
1. ALL OFF
2. ALL ON: Decoder 10,11
3. Start: 15, End: 25
4. SAVE
```

#### Keyframe 5: Finale (25-30s) - ALL
```
1. ALL ON (semua decoder)
2. Start: 25, End: 30
3. SAVE
```

#### Play Show
Klik **▶️ PLAY SHOW** → Pompa nyala sesuai timeline 5 keyframe!

#### Export
Klik **📤 Export PHP** → Copy → Save → Run generator!

---

## 🎯 TIMELINE FORMAT BARU

### Old (V1):
```
0s   - 16 channels
5s   - 32 channels
10s  - 167 channels
```

### New (V2):
```
0s → 5s   - 16 channels × 5s duration
5s → 10s  - 32 channels × 5s duration
10s → 15s - 167 channels × 5s duration
```

**Lebih jelas**: Langsung keliatan berapa lama tiap pattern nyala!

---

## ⚡ PLAY SHOW - TECHNICAL

### How it Works:
1. Sort keyframes by start time
2. Loop tiap keyframe:
   - Apply channels (nyalain yang ON)
   - Wait for duration (end - start)
   - Next keyframe
3. Auto OFF di akhir show

### Real-Time Control:
Kalau ESP32 connected, **channel langsung nyala** ke pompa pas play show!

### Stop Anytime:
Klik **STOP** kapan aja → Show berhenti, semua OFF

---

## 🔧 PHP EXPORT - IMPROVEMENTS

### Generated Code Now Includes:

#### 1. Audio Filename
```php
echo "Audio: TANAH AIRKU.mp3\n";
```

#### 2. Keyframe Start-End
```php
// Keyframe 1: 0s → 5s (16 channels, 5.0s)
addStep(0, [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15]);
addStep(5000, []); // Turn OFF
```

#### 3. Auto OFF Between Keyframes
Tiap keyframe **auto OFF** di akhir, jadi gak bentrok!

---

## 📊 COMPARISON: V1 vs V2

| Feature | V1 (Old) | V2 (New) |
|---------|----------|----------|
| Time Input | Single time | Start + End range |
| Audio | ❌ | ✅ Input field |
| Play Show | ❌ | ✅ Play button |
| Stop Show | ❌ | ✅ Stop button |
| Timeline Display | "5s" | "5s → 10s × 5s" |
| Auto Increment | ❌ | ✅ Smart increment |
| Export | PHP only | PHP + audio info |

---

## 🎬 TIPS BARU

### 1. Quick Pattern Testing
Pakai **PLAY SHOW** untuk test pattern sebelum export!
- Bikin keyframe
- Klik PLAY
- Lihat hasilnya
- Edit kalau perlu
- Export kalau udah OK

### 2. Time Range Best Practices
- **Short sections** (2-5s): Untuk transisi cepat
- **Medium sections** (5-10s): Untuk verse/chorus
- **Long sections** (10-20s): Untuk build-up/climax

### 3. Smooth Transitions
Keyframe yang overlap atau sequential:
```
0s → 5s:   Decoder 1,2
5s → 10s:  Decoder 2,3  (Decoder 2 tetap nyala)
10s → 15s: Decoder 3,4  (Decoder 3 tetap nyala)
```

---

## 🐛 TROUBLESHOOTING

### PLAY SHOW Tidak Jalan
**Fix**:
1. Minimal 1 keyframe harus ada
2. ESP32 harus online (check status bar)
3. Firmware harus support `/dmx?addr=X&val=Y`

### Keyframe Tidak Tersave
**Fix**:
1. End time harus > Start time
2. Time harus angka valid (bukan huruf)

### Export PHP Error
**Fix**:
1. Minimal 1 keyframe
2. Copy code lengkap (dari `<?php` sampai `?>`)

---

**Editor V2 is READY! Sekarang lebih powerful dengan Play Show + Time Range! 🚀**

**File**: `c:\projectwater\projectwater mqtt\choreo_visual_editor.html`
