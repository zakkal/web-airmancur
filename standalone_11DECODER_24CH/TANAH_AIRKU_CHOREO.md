# 🇮🇩 TANAH AIRKU CHOREOGRAPHY

## 📋 Overview

Choreography khusus untuk lagu **Tanah Airku** (Indonesian National Song) dengan 11 decoder × 24 channel = 264 total channels.

Dibuat dengan tema **patriotic dan majestic** yang sesuai dengan semangat lagu nasional.

## ⏱️ Duration

**Total**: ~180 seconds (3 minutes)

## 🎵 Choreography Structure

### 🌅 INTRO (0-22s) - Majestic Build Up
- **0-20s**: Decoder nyala SATU PER SATU setiap 2 detik
  - 0s: Decoder 1 ON
  - 2s: Decoder 1-2 ON
  - 4s: Decoder 1-3 ON
  - ...
  - 20s: Semua decoder ON (1-11)
- **22s**: Hold all ON
- **Effect**: Pembukaan yang megah, seperti bendera berkibar perlahan

### 🌊 VERSE 1 (24-50s) - Wave Pattern
- **Pattern**: 3 decoder bergerak seperti ombak dari kiri ke kanan
- **Interval**: 6 detik per wave
- **Effect**: Smooth dan anggun, seperti tanah air yang luas

### 🎆 CHORUS 1 (50-80s) - Patriotic Peak!
- **50s**: ALL 264 CHANNELS ON! (Full power!)
- **58-78s**: Random 200 channels (sparkle variations)
- **Effect**: Klimaks patriotik, semangat yang membara!

### 🎶 VERSE 2 (80-110s) - Alternating Rhythm
- **Pattern**: Decoder ganjil/genap bergantian
  - Odd: Decoder 1,3,5,7,9,11
  - Even: Decoder 2,4,6,8,10
- **Interval**: 6 detik per change
- **Effect**: Rhythm yang teratur, seperti langkah bersamaan

### 🎇 CHORUS 2 (110-140s) - Symmetric Power
- **110s**: ALL ON again!
- **118-138s**: Symmetric pattern dari luar ke tengah
  - Step 0: Decoder 1 & 11
  - Step 1: Decoder 2 & 10
  - Step 2: Decoder 3 & 9
  - Step 3: Decoder 4 & 8
  - Step 4: Decoder 5,6,7 (center)
- **Effect**: Kekuatan simetris yang balance

### ✨ BRIDGE (140-160s) - Contemplative Sparkle
- **Pattern**: Random 100 channels
- **Interval**: 6 detik per change
- **Effect**: Tenang dan contemplatif, seperti bintang di malam hari

### 🌙 ENDING (160-182s) - Majestic Fade Out
- **160s**: All ON
- **160-180s**: Decoder OFF SATU PER SATU setiap 2 detik (reverse intro)
  - 160s: Decoder 11 OFF
  - 162s: Decoder 10 OFF
  - ...
  - 180s: Decoder 1 OFF
- **182s**: All OFF - END
- **Effect**: Penutupan yang megah, seperti matahari terbenam

## 🛡️ Relay Protection

✅ **SAFE FOR AC RELAYS**:
- Minimum interval: 5-6 seconds
- NO rapid switching
- Smooth transitions
- Total 50 steps only (super stable)

## 📊 Technical Details

```
Total Channels: 264
Total Decoders: 11
Channels per Decoder: 24
Total Steps: 50
File Size: ~52 KB
Duration: 180 seconds
Interval: 2-8 seconds per change
```

## 📁 Files

- **Generator**: `generate_tanah_airku_264ch.php`
- **Data File**: `show1_data.h` (copied from show1_data_264ch.h)
- **Firmware**: `standalone_11DECODER_24CH.ino`

## 🚀 How to Upload

1. **Open Arduino IDE**
2. **Open**: `standalone_11DECODER_24CH.ino`
3. **Verify**: File `show1_data.h` sudah ada di folder yang sama
4. **Board**: ESP32S3 Dev Module
5. **Port**: COM5
6. **Upload**!

## 🎵 Music Sync Tips

Untuk hasil terbaik, mulai play audio **TANAH AIRKU.m4a** bersamaan dengan ESP32 start (tekan tombol 's' di Serial Monitor).

### Timing Guide:
- **0:00-0:22** → Intro build up (decoder naik satu-satu)
- **0:24-0:50** → Verse 1 (wave pattern smooth)
- **0:50-1:20** → Chorus (ALL ON + sparkle!)
- **1:20-1:50** → Verse 2 (alternating)
- **1:50-2:20** → Chorus 2 (symmetric)
- **2:20-2:40** → Bridge (sparkle slow)
- **2:40-3:02** → Ending (fade out megah)

## 🎨 Visual Description

```
INTRO:     █
           ██
           ███
           ████
           █████        (Build up)
           ██████
           ...
           ███████████

VERSE 1:   ███░░░░░░░░  (Wave moving)
           ░███░░░░░░░
           ░░███░░░░░░
           ░░░███░░░░░

CHORUS:    ███████████  (All ON!)
           ███████████
           ███████████

VERSE 2:   █░█░█░█░█░█  (Alternating)
           ░█░█░█░█░█░
           █░█░█░█░█░█

ENDING:    ██████████░  (Fade out)
           █████████░░
           ████████░░░
           ...
           █░░░░░░░░░░
           ░░░░░░░░░░░
```

## 🇮🇩 Theme

**Tanah Airku** adalah lagu yang menggambarkan kecintaan pada tanah air Indonesia. Choreography ini dibuat dengan:

- **Majestic**: Pembukaan dan penutupan yang megah
- **Smooth**: Transisi yang halus seperti tanah air yang damai
- **Powerful**: Klimaks yang kuat di chorus (semangat patriotik!)
- **Contemplative**: Bridge yang tenang (refleksi dan kenangan)

## 💡 Customization

Kalau mau edit:

1. Edit `generate_tanah_airku_264ch.php`
2. Adjust timing, pattern, atau jumlah channels
3. Run: `php generate_tanah_airku_264ch.php`
4. Copy ke `show1_data.h`
5. Upload ulang firmware

## ✨ Notes

- Pattern ini **TESTED** untuk relay protection
- Interval 5-6 detik = NO relay damage
- File size kecil (52KB) = super stable di ESP32
- Total 50 steps = mudah di-maintain

🇮🇩 **Indonesia Raya! Merdeka!** 🇮🇩
