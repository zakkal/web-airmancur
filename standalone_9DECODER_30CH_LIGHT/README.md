# 💡 LIGHT CONTROLLER - 9 × 30 CHANNEL

## Overview
Firmware untuk kontrol lampu **9 decoders × 30 channels = 270 total channels** yang **SINKRON** dengan choreography pompa (11 × 16CH).

**Show**: TANAH AIRKU (3:02 duration)

## 🎯 Hardware Configuration

### Light System
- **9 decoders × 30 channels = 270 total channels**
- ESP32 (bukan S3!)
- DMX GPIO16/17, Port DMX_NUM_1
- WiFi: zakkal / zakkal0306
- IP: 192.168.43.52

### Synced With
- **PUMP: 11 decoders × 16 channels = 176 total channels**
- Same timing, same pattern
- **Pompa ON → Lampu ON**

## 🎨 GROUP SYSTEM

### Group A (Decoder 1, 4, 7)
```
Decoder 1: DMX 1-30     (Address 1)
Decoder 4: DMX 91-120   (Address 91)
Decoder 7: DMX 181-210  (Address 181)
```

### Group B (Decoder 2, 5, 8)
```
Decoder 2: DMX 31-60    (Address 31)
Decoder 5: DMX 121-150  (Address 121)
Decoder 8: DMX 211-240  (Address 211)
```

### Group C (Decoder 3, 6, 9)
```
Decoder 3: DMX 61-90    (Address 61)
Decoder 6: DMX 151-180  (Address 151)
Decoder 9: DMX 241-270  (Address 241)
```

## 📍 Decoder Addressing (30CH)

| Decoder | DMX Address | Channel Range | DIP Switch Setting |
|---------|-------------|---------------|-------------------|
| **Decoder 1** | **1** | DMX 1-30 | **ALL OFF** |
| **Decoder 2** | **31** | DMX 31-60 | ON: 1, 2, 3, 4, 5 |
| **Decoder 3** | **61** | DMX 61-90 | ON: 1, 2, 3, 4, 5, 6 |
| **Decoder 4** | **91** | DMX 91-120 | ON: 1, 2, 4, 5, 6, 7 |
| **Decoder 5** | **121** | DMX 121-150 | ON: 1, 4, 5, 6, 7, 8 |
| **Decoder 6** | **151** | DMX 151-180 | ON: 1, 2, 3, 4, 5, 7, 8 |
| **Decoder 7** | **181** | DMX 181-210 | ON: 1, 2, 3, 5, 6, 7, 8 |
| **Decoder 8** | **211** | DMX 211-240 | ON: 1, 2, 4, 5, 6, 7, 8 |
| **Decoder 9** | **241** | DMX 241-270 | ON: 1, 4, 5, 6, 7, 8, 9 |

## ⚡ AUTO START Feature

**ENABLED by default!**

```cpp
#define AUTO_START_DELAY 5000  // 5 seconds
```

**Behavior**:
- ESP32 dapat power
- Tunggu **5 detik**
- **Langsung start show otomatis!**

**Disable auto start** (kalau perlu):
```cpp
bool autoStartEnabled = false;  // Set ke false di firmware
```

## 🎵 Show Pattern (Synced with PUMP)

### Intro: Decoder Build-up (0-20s)
```
0s   : All OFF
2s   : Decoder 1 ON (Group A)
4s   : Decoder 2 ON (Group B)
6s   : Decoder 3 ON (Group C)
8s   : Decoder 4 ON (Group A)
10s  : Decoder 5 ON (Group B)
12s  : Decoder 6 ON (Group C)
14s  : Decoder 7 ON (Group A)
16s  : Decoder 8 ON (Group B)
18s  : Decoder 9 ON (Group C)
```

### Wave Pattern (24-50s)
```
Smooth wave effect across all decoders
Follows pump wave timing (2s intervals)
```

### Full Power + Sparkle (50-80s)
```
50s  : ALL ON (full power)
55s  : Random sparkle (70% ON)
60s  : Back to full
65s  : Sparkle again
70s  : Full
75s  : Sparkle
80s  : Full
```

### Alternating Groups (80-110s)
```
Odd/Even alternating every 3 seconds
Group A+C vs Group B pattern
Creates dynamic movement
```

### Grand Finale (110-140s)
```
Full power with sparkle bursts
Maximum impact
```

### Fade Out (140-182s)
```
Slow fadeout decoder-by-decoder
Smooth ending
```

## 🚀 Upload Instructions

### 1. Upload Firmware

```
1. Buka Arduino IDE
2. File → Open → standalone_9DECODER_30CH_LIGHT.ino
3. Board: ESP32 Dev Module (BUKAN ESP32S3!)
4. Port: COM5 (atau port kamu)
5. Upload Speed: 115200
6. Upload!
```

### 2. Wait for Boot

Serial Monitor akan show:
```
========================================
💡 LIGHT CHOREOGRAPHY - TANAH AIRKU
========================================

📡 DMX init...
✅ DMX on DMX_NUM_1!
✅ DMX task Core 0

🎵 DFPlayer...
✅ DFPlayer OK

📶 WiFi...
✅ WiFi OK!
📍 IP: 192.168.43.52

🚀 READY!
💡 Show: TANAH AIRKU (3:02)
📊 Steps: 53
🎯 9 Decoders × 30ch = 270 channels
🔗 Synced with PUMP choreography

⏱️  AUTO START: Enabled (5 seconds)
    Show will start automatically!
========================================
```

### 3. Auto Start!

**5 detik kemudian:**
```
⏰ AUTO START TRIGGERED!

💡 LIGHT SHOW START - TANAH AIRKU
========================================
Duration: 182 seconds (3:02)
Total Steps: 53
Synced with: PUMP choreography
Groups: A(1,4,7) B(2,5,8) C(3,6,9)

✅ DMX enabled
🎵 Playing track 1
========================================
```

**Show langsung jalan!** ✅

## 🌐 Manual Control (Optional)

### Via Web Browser
```
1. Browser → http://192.168.43.52
2. Click START SHOW atau STOP
```

### Via Button
```
Press button di GPIO4
```

## ⚠️ RELAY SAFETY

### ✅ SAFE Timing
- **Intro**: 2 detik per decoder
- **Wave**: 2 detik per transition
- **Alternating**: 3 detik per switch
- **Fade**: 5 detik per decoder
- **NO rapid switching!**

### Pattern Safe for AC Relays
- All transitions: 2-10 seconds
- No "cetak-cetok" relay clicking
- Relay dijamin awet!

## 🔧 Troubleshooting

### Auto Start Tidak Jalan
1. Cek Serial Monitor: "AUTO START: Enabled"
2. Tunggu 5 detik penuh
3. Kalau tetap tidak jalan, coba tekan button

### DMX Tidak Keluar
1. Cek kabel DMX di GPIO16/17
2. Cek ground ESP32 ke MAX485
3. Verify decoder addressing

### WiFi Tidak Konek
1. Cek SSID/password di firmware
2. ESP32 akan fallback ke AP mode
3. Connect ke AP "zakkal"

### Show Tidak Sinkron dengan Pompa
1. Pastikan firmware pompa juga running
2. Start show di pompa dulu, terus lampu
3. Timing harus bersamaan

## 📊 Comparison: Pump vs Light

| Item | PUMP | LIGHT |
|------|------|-------|
| Decoders | 11 | 9 |
| Channels/Decoder | 16 | 30 |
| Total Channels | 176 | 270 |
| Steps | 65 | 53 |
| Duration | 182s | 182s ✅ |
| Auto Start | Optional | ✅ Enabled |
| IP Address | .51 | .52 |

## 🎯 Synchronization Strategy

```
PUMP DECODER    →  LIGHT GROUP
─────────────────────────────────
Decoder 1       →  Group A (D1,4,7)
Decoder 2       →  Group B (D2,5,8)
Decoder 3       →  Group C (D3,6,9)
Decoder 4       →  Group A (D1,4,7)
Decoder 5       →  Group B (D2,5,8)
Decoder 6       →  Group C (D3,6,9)
Decoder 7       →  Group A (D1,4,7)
Decoder 8       →  Group B (D2,5,8)
Decoder 9       →  Group C (D3,6,9)
Decoder 10      →  All Group A
Decoder 11      →  All Group B
```

**Result**: Perfect sync! Pompa nyala → Lampu ikut nyala! ✅

## 📝 Files

```
✅ standalone_9DECODER_30CH_LIGHT.ino  (Main firmware)
✅ show1_data.h                         (Choreography data - 270 channels)
✅ README.md                            (This file)
```

## 🎬 Ready to Use!

1. **Upload firmware** → Wait 5 seconds
2. **Auto start!** → Show langsung jalan
3. **Enjoy!** 🎉

---

**Created**: 2026-12-17  
**Version**: 1.0 - AUTO START Edition  
**Hardware**: 9 × 30CH = 270 channels  
**Synced With**: PUMP 11 × 16CH = 176 channels  
**Status**: READY! ✅


00:00 - 00:04 = decoder 10 ch 15 ch 16,  +decoder 11 ch1 ch 2 + ch 4 ch5 dec 11 + ch 6 ch 7 dec 11 + di sini detik ke nya nyusul dec 123 + dec 8, 10 

00:04 - 00:06=  decoder 10 ch 15 ch 16,  +decoder 11 ch1 ch 2 + ch 4 ch5 dec 11 + ch 6 ch 7 dec 11 + dec 8 ch 16 + ch 14 dec 11 

00:07 - 00:16=  decoder 10 ch 15 ch 16,  +decoder 11 ch1 ch 2 + ch 4 ch5 dec 11 + ch 6 ch 7 dec 11 + dec 8 ch 16 + ch 14 dec 11 + ch 9 dec 9 + ch 3 dec 11 + ch 1 dec 10



00:17 -00:28 ch 1 ch2 dec 9 + ch 12 ch 13 dec 11+ ch 11 ch 12 dec 9 + ch 14 ch 15 dec 9.

00:29 - 00:37  ch 1 ch2 dec 9 + ch 12 ch 13 dec 11+ ch 11 ch 12 dec 9 + ch 14 ch 15 dec 9 + ch 10 dec 9 + ch 16 dec 9 + dec 11 ch 4 

00:38 -    00:48dec 1 dec 2 dec 3 dec 4 dec 7 dec 6 onn full chanel

00:49 - 00:59 :  ch 15 ch 16 dec 10 + ch 1 ch 2 dec 11 + ch 4 ch 5 dec 11 + ch 6 ch 7 dec 11

01:00 - 00:04 ch 15 ch 16 dec 10 + ch 1 ch 2 dec 11 + ch 4 ch 5 dec 11 + ch 6 ch 7 dec 11 + de 4 + dec 7 + dec 6 on semua tuh sampe  01:04 nah nanti mati nya itu barengan tapi yang kaya tirai ya kaya running gitu mati nya tapi barengan poko nya yang dec 4 7 6 itu dia selenoid yang lurus nah saya mau itu dia mati nya barengan kan berati mati semua tuh tapi mati nya kaya tirai gitu, nah nanti mulai lagi tuh looping lagi ya pas dia mati kaya di awal  berati dari 0106 mulai looping nya dari awal, nah stlh itu pas di akhir di menit ke akhir itu kan di 3 menit 2 detik nyala semua tuh full nyala semua sampe 3 menit 5 detik
