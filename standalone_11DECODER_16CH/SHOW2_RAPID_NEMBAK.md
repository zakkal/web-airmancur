# ✅ SHOW 2 - RAPID "NEMBAK" PATTERN

## 🎯 SHOW INFO

**Show Number**: 2
**Duration**: 3:02 (182 seconds)
**Pattern Type**: Rapid "nembak" (quick bursts) + steady sections
**Steps**: 81
**File Size**: 34.4 KB

---

## 🎨 PATTERN BREAKDOWN

### "NEMBAK" Effect
**Definition**: Quick ON/OFF alternating (like shooting/bursts)
- **Interval**: 2 seconds ON → 2 seconds OFF
- **Relay Safe**: ✅ (2 second minimum)
- **Visual Effect**: Looks rapid but hardware-safe

### Pattern Timeline:

| Time | Decoders | Type | Description |
|------|----------|------|-------------|
| 0:00-0:05 | 1-9 | STEADY | All except highlight |
| 0:06-0:12 | 8,9 | STEADY | Focus tengah-belakang |
| 0:13-0:16 | 5,6 | **RAPID** | Nembak cepat! |
| 0:17-0:22 | 8,9 | **RAPID** | Nembak belakang! |
| 0:22-0:25 | 10,11 | STEADY | Highlight (11=7ch) |
| 0:26-0:36 | 5,6 | **RAPID** | Nembak lama! |
| 0:36-0:40 | 5,6 | SLOW | Hold steady |
| 0:41-0:43 | 5,6 | **RAPID** | Nembak pendek! |
| 0:43-0:52 | 8,9 | STEADY | Belakang steady |
| 0:53-0:59 | 5,6 | **RAPID** | Nembak lagi! |
| 0:59-1:03 | 10,11 | STEADY | Highlight (11=7ch) |
| 1:03-1:06 | 10,11 | STEADY | Hold highlight |
| 1:06-1:22 | 5,6 | STEADY | Tengah steady |
| 1:23-1:34 | 1,2,3,4 | STEADY | Depan aja |
| 1:35-1:45 | 10,11 | STEADY | Highlight (11=7ch) |
| 1:46-1:50 | 5,6 | **RAPID** | Nembak! |
| 1:51-1:58 | 5,6 | **RAPID** | Nembak lama! |
| 1:59-2:09 | 1,2,3,4 | STEADY | Depan lagi |
| 2:10-2:16 | 5,6,10,11 | STEADY | Mix tengah+highlight |
| 2:17-2:25 | 1,2,3,4 | STEADY | Depan |
| 2:26-2:33 | 5,6 | STEADY | Tengah |
| 2:34-2:41 | 1,2,3,4 | STEADY | Depan |
| 2:42-2:49 | 5,6,10,11 | STEADY | Mix lagi |
| 2:50-2:54 | 1,2,3,4,5,6 | STEADY | Build up |
| **2:55-3:02** | **3,10,11** | **FINALE** | **Grand finale!** |

---

## 🔥 DECODER USAGE

### Most Active (High Usage):
- **Decoder 5,6**: Featured heavily + ALL rapid sections
- **Decoder 10,11**: Highlight moments (11 always 7ch)

### Medium Usage:
- **Decoder 8,9**: Several steady sections
- **Decoder 1,2,3,4**: Build-up sections

### Low Usage:
- **Decoder 7**: Only in first section (0:00-0:05)

---

## ⚡ TECHNICAL DETAILS

### Rapid "Nembak" Implementation:
```cpp
// 2 second ON/OFF cycle (relay safe)
Time 0: Decoder 5,6 ON  (255)
Time 2: Decoder 5,6 OFF (0)
Time 4: Decoder 5,6 ON  (255)
Time 6: Decoder 5,6 OFF (0)
// ... continues
```

### Relay Safety:
- ✅ **Minimum interval**: 2 seconds
- ✅ **NO sub-second switching**
- ✅ **Hardware safe** for extended use

---

## 🎵 MUSIC SYNC SUGGESTIONS

Untuk musik yang cocok dengan pattern ini:

### Option A: Upbeat/Energetic
- **BPM**: 120-140
- **Style**: EDM, Pop energik
- **Example**: Dance/Party songs

### Option B: Dramatic Build
- **BPM**: 90-120
- **Style**: Cinematic, Orchestral
- **Example**: Epic soundtracks

### Key Moments:
- **0:13-0:16**: First drop / beat kick
- **0:26-0:36**: Main chorus (long rapid)
- **1:46-1:58**: Second chorus (double rapid)
- **2:55-3:02**: Grand finale (hold note)

---

## 📡 MONAS CONTROL INTEGRATION

### Endpoint:
```
http://192.168.43.51/start2
```

### Laravel MONAS Control:
```
http://127.0.0.1:8000/monas-control
```
Klik tombol **"Start Show 2"** → Play!

---

## 🚀 UPLOAD INSTRUCTIONS

### Files Needed:
1. `standalone_11DECODER_16CH.ino` (firmware dengan Show 1 & 2)
2. `show1_data.h` (Show 1 data)
3. `show2_data.h` (Show 2 data - 34.4 KB) ✅

### Arduino IDE:
- Board: ESP32 Dev Module
- Upload Speed: **115200**
- Port: (pilih COM port)

**Upload ke ESP32**, terus:

1. Test langsung: `http://192.168.43.51/`
2. Pakai MONAS: `http://127.0.0.1:8000/monas-control`
3. Klik **Start Show 2** → Nembak effect mulai! 🎯

---

## 🎬 SHOW COMPARISON

| Feature | Show 1 | Show 2 |
|---------|--------|--------|
| Duration | 3:03 | 3:02 |
| Steps | 70 | 81 |
| File Size | 31.7 KB | 34.4 KB |
| Pattern | Highlight focus | Rapid nembak |
| Main Decoders | 10,11 | 5,6 |
| Effect Style | Smooth transitions | Burst/rapid |
| Energy | Medium-High | High |
| Best For | Melodic songs | Energetic beats |

---

## 💡 PATTERN MODIFICATIONS

Kalau mau edit pattern, buka:
```
c:\projectwater\projectwater mqtt\generate_show2_custom.php
```

Ubah bagian:
```php
// Change rapid interval (default 2 seconds)
rapidPattern([5,6], 13, 16); // Start, End time

// Change decoders
addStep(6000, getDecoderChannels([8,9])); // Time, Decoders
```

Terus run:
```bash
php generate_show2_custom.php
```

---

**Show 2 siap di-upload! Efek "nembak" nya keren dan relay aman! 🚀**

**Date**: 2026-12-18  
**Type**: Rapid burst pattern  
**Hardware**: 167 channels (11 decoders, decoder 11 = 7ch only)
