# Panduan Setup Sunlite untuk Decoder 30 Channel

## Overview Decoder 30 Channel

Dengan 30 channel, kemungkinan mapping-nya seperti ini:

### Kemungkinan 1: 10 Pompa + RGB LED (Paling Umum)
```
Channel 1-10   → Pompa 1 sampai Pompa 10
Channel 11-13  → LED Group 1 (R, G, B)
Channel 14-16  → LED Group 2 (R, G, B)
Channel 17-19  → LED Group 3 (R, G, B)
Channel 20-22  → LED Group 4 (R, G, B)
Channel 23-25  → LED Group 5 (R, G, B)
Channel 26-28  → LED Group 6 (R, G, B)
Channel 29     → Master Dimmer / Strobe
Channel 30     → Effect / Speed
```

### Kemungkinan 2: 15 Pompa + RGB LED
```
Channel 1-15   → Pompa 1 sampai Pompa 15
Channel 16-18  → LED Group 1 (R, G, B)
Channel 19-21  → LED Group 2 (R, G, B)
Channel 22-24  → LED Group 3 (R, G, B)
Channel 25-27  → LED Group 4 (R, G, B)
Channel 28     → Master Dimmer
Channel 29     → Strobe
Channel 30     → Effect
```

### Kemungkinan 3: 20 Pompa + RGBW LED
```
Channel 1-20   → Pompa 1 sampai Pompa 20
Channel 21-24  → LED Group 1 (R, G, B, W)
Channel 25-28  → LED Group 2 (R, G, B, W)
Channel 29     → Master Dimmer
Channel 30     → Effect
```

**❓ Decoder Anda yang mana?** Cek manual decoder atau coba test manual di Sunlite.

---

## Step 1: Setup Fixture 30 Channel di Sunlite

### A. Tambah Generic 30 Channel Fixture

1. **Buka Sunlite Suite**

2. **Menu → Setup → Patch → Easy View**

3. **Klik "Add Fixture"** (icon [+] atau tombol Add)

4. **Cari "Generic":**
   - Scroll sampai ketemu **"Generic 30 Channel"**
   - Atau search: ketik "30" di search box

5. **Set Parameters:**
   ```
   Fixture: Generic 30 Channel
   DMX Address: 1
   Universe: 1
   Quantity: 1
   ```

6. **Klik OK**

7. **Rename Fixture** (optional tapi recommended):
   - Klik kanan fixture → **Rename**
   - Kasih nama: **"Air Mancur Main 30CH"**

---

## Step 2: Test & Mapping Channel (PENTING!)

### Cari Tahu Channel Mana Kontrol Apa

Ini step yang **paling penting** sebelum bikin scene!

1. **Buka Easy View** (fixture 30 channel sudah muncul)

2. **Test Manual Satu-Satu:**

   **Channel 1:**
   - Geser slider dari 0 → 255
   - Lihat apa yang nyala (Pompa 1? LED?)
   - **Catat:** Channel 1 = ___________

   **Channel 2:**
   - Geser slider dari 0 → 255
   - Lihat apa yang nyala (Pompa 2? LED?)
   - **Catat:** Channel 2 = ___________

   **... ulangi sampai Channel 30**

3. **Buat Tabel Mapping:**

   ```
   CHANNEL MAPPING DECODER 30 CH
   ================================
   
   POMPA:
   Ch 1  = Pompa 1 (posisi: _______)
   Ch 2  = Pompa 2 (posisi: _______)
   Ch 3  = Pompa 3 (posisi: _______)
   Ch 4  = Pompa 4 (posisi: _______)
   Ch 5  = Pompa 5 (posisi: _______)
   Ch 6  = Pompa 6 (posisi: _______)
   Ch 7  = Pompa 7 (posisi: _______)
   Ch 8  = Pompa 8 (posisi: _______)
   Ch 9  = Pompa 9 (posisi: _______)
   Ch 10 = Pompa 10 (posisi: _______)
   Ch 11 = Pompa 11 (posisi: _______)
   Ch 12 = Pompa 12 (posisi: _______)
   Ch 13 = Pompa 13 (posisi: _______)
   Ch 14 = Pompa 14 (posisi: _______)
   Ch 15 = Pompa 15 (posisi: _______)
   
   LED:
   Ch __ = LED 1 Red
   Ch __ = LED 1 Green
   Ch __ = LED 1 Blue
   Ch __ = LED 2 Red
   Ch __ = LED 2 Green
   Ch __ = LED 2 Blue
   (dst...)
   
   SPECIAL:
   Ch __ = Master Dimmer
   Ch __ = Strobe
   Ch __ = Effect
   Ch __ = Speed
   ```

4. **Save mapping ini!** (Print atau foto, nanti butuh waktu bikin scene)

---

## Step 3: Bikin Scene untuk 30 Channel

Dengan 30 channel, Anda bisa bikin pattern yang lebih kompleks!

### Scene 1: "Intro - Wave Pattern"

```
Nama: Intro Wave

POMPA (assume Ch 1-15):
Ch 1  = 60   (Pompa 1)
Ch 2  = 80   (Pompa 2 lebih tinggi)
Ch 3  = 100  (Pompa 3 paling tinggi)
Ch 4  = 80   (Pompa 4 turun)
Ch 5  = 60   (Pompa 5)
Ch 6  = 40   (Pompa 6)
Ch 7  = 60   (Pompa 7 naik lagi)
Ch 8  = 80
Ch 9  = 100  (Peak kedua)
Ch 10 = 80
Ch 11 = 60
Ch 12 = 40
Ch 13 = 60
Ch 14 = 80
Ch 15 = 60

LED (assume Ch 16-27):
Ch 16 = 0    (LED 1 Red)
Ch 17 = 50   (LED 1 Green sedikit)
Ch 18 = 150  (LED 1 Blue dominan)
Ch 19 = 0    (LED 2 Red)
Ch 20 = 50   (LED 2 Green)
Ch 21 = 150  (LED 2 Blue)
(copy untuk LED 3-6)

Ch 28 = 0    (Master)
Ch 29 = 0    (Strobe OFF)
Ch 30 = 0    (Effect OFF)
```

**Efek:** Pattern wave (naik-turun) dengan warna biru lembut

---

### Scene 2: "Build Up - Circular Chase"

```
Nama: Build Up Circular

POMPA (Ch 1-15):
Ch 1  = 100  (Pompa luar circle)
Ch 2  = 0
Ch 3  = 0
Ch 4  = 100  (Pompa luar circle)
Ch 5  = 0
Ch 6  = 0
Ch 7  = 100  (Pompa luar circle)
Ch 8  = 0
Ch 9  = 0
Ch 10 = 100  (Pompa luar circle)
Ch 11 = 150  (Pompa tengah/center lebih tinggi)
Ch 12 = 0
Ch 13 = 0
Ch 14 = 0
Ch 15 = 0

LED (Ch 16-27):
Ch 16 = 255  (LED Red full)
Ch 17 = 100  (LED Green sedikit)
Ch 18 = 0    (LED Blue off)
(Orange/warm color untuk build up)

Ch 28 = 0
Ch 29 = 0
Ch 30 = 0
```

**Efek:** Pattern circular (hanya pojok-pojok + tengah) dengan warna orange

---

### Scene 3: "DROP - All Full Blast"

```
Nama: Drop Full

POMPA (Ch 1-15):
Ch 1  = 255  (FULL)
Ch 2  = 255  (FULL)
Ch 3  = 255  (FULL)
Ch 4  = 255  (FULL)
Ch 5  = 255  (FULL)
Ch 6  = 255  (FULL)
Ch 7  = 255  (FULL)
Ch 8  = 255  (FULL)
Ch 9  = 255  (FULL)
Ch 10 = 255  (FULL)
Ch 11 = 255  (FULL)
Ch 12 = 255  (FULL)
Ch 13 = 255  (FULL)
Ch 14 = 255  (FULL)
Ch 15 = 255  (FULL)

LED (Ch 16-27):
Ch 16 = 255  (LED Red)
Ch 17 = 0    (LED Green off)
Ch 18 = 255  (LED Blue)
(Magenta/purple untuk dramatic effect)

Ch 28 = 255  (Master FULL)
Ch 29 = 0    (Strobe OFF, atau 100 kalau mau strobe)
Ch 30 = 0
```

**Efek:** SEMUA pompa full blast + LED magenta/purple

---

### Scene 4: "Breakdown - Random Pattern"

```
Nama: Breakdown Random

POMPA (Ch 1-15):
Ch 1  = 180
Ch 2  = 80
Ch 3  = 150
Ch 4  = 60
Ch 5  = 200
Ch 6  = 90
Ch 7  = 170
Ch 8  = 100
Ch 9  = 140
Ch 10 = 70
Ch 11 = 190
Ch 12 = 110
Ch 13 = 160
Ch 14 = 85
Ch 15 = 130

LED (Ch 16-27):
Ch 16 = 0    (LED Red off)
Ch 17 = 255  (LED Green full)
Ch 18 = 100  (LED Blue sedikit)
(Cyan/teal color)

Ch 28 = 0
Ch 29 = 0
Ch 30 = 0
```

**Efek:** Random heights (tidak predictable) dengan warna cyan

---

### Scene 5: "Verse - Symmetrical"

```
Nama: Verse Symmetrical

POMPA (Ch 1-15) - Mirror pattern:
Ch 1  = 100  (Kiri)
Ch 2  = 150
Ch 3  = 180
Ch 4  = 200
Ch 5  = 220
Ch 6  = 240
Ch 7  = 255  (Tengah - paling tinggi)
Ch 8  = 240
Ch 9  = 220
Ch 10 = 200
Ch 11 = 180
Ch 12 = 150
Ch 13 = 100  (Kanan, mirror dari kiri)
Ch 14 = 80
Ch 15 = 60

LED (Ch 16-27):
Ch 16 = 255  (LED Red)
Ch 17 = 255  (LED Green)
Ch 18 = 0    (LED Blue off)
(Yellow/warm)

Ch 28 = 0
Ch 29 = 0
Ch 30 = 0
```

**Efek:** Pattern symmetrical (kiri-kanan mirror) dengan warna kuning

---

### Scene 6: "Chorus - Chase Sequential"

Bikin 4 scene untuk chase effect:

**Chase 1:**
```
Ch 1-5 = 255 (Group 1 ON)
Ch 6-10 = 0
Ch 11-15 = 0
LED = Merah
```

**Chase 2:**
```
Ch 1-5 = 0
Ch 6-10 = 255 (Group 2 ON)
Ch 11-15 = 0
LED = Hijau
```

**Chase 3:**
```
Ch 1-5 = 0
Ch 6-10 = 0
Ch 11-15 = 255 (Group 3 ON)
LED = Biru
```

**Chase 4:**
```
Ch 1-5 = 255
Ch 6-10 = 255
Ch 11-15 = 255 (Semua ON)
LED = Putih
```

---

### Scene 7: "Strobe Effect"

```
Nama: Strobe

POMPA (Ch 1-15):
Ch 1-15 = 255 (Semua full)

LED (Ch 16-27):
Ch 16-27 = 255 (Semua LED putih)

Ch 28 = 255
Ch 29 = 200  (Strobe ON - adjust speed)
Ch 30 = 0
```

**Efek:** Semua pompa + LED strobe (kedip cepat)

---

### Scene 8: "Outro - Fade Out"

```
Nama: Outro

POMPA (Ch 1-15):
Ch 1  = 40
Ch 2  = 35
Ch 3  = 30
Ch 4  = 25
Ch 5  = 20
Ch 6  = 15
Ch 7  = 10
Ch 8  = 5
Ch 9-15 = 0

LED (Ch 16-27):
Ch 16 = 0
Ch 17 = 0
Ch 18 = 50 (Biru redup)

Ch 28 = 0
Ch 29 = 0
Ch 30 = 0
```

**Efek:** Gradually fade out dari kiri ke kanan

---

## Step 4: Advanced Pattern dengan 30 Channel

### Pattern 1: Spiral Effect

Pompa nyala berurutan melingkar (spiral):
```
Timeline:
0.0s → Pompa 1 (255)
0.1s → Pompa 2 (255)
0.2s → Pompa 3 (255)
0.3s → Pompa 4 (255)
...
1.5s → Pompa 15 (255)
```

Cara bikin:
- Duplicate scene 15x
- Tiap scene, aktifkan pompa yang berbeda
- Arrange di timeline dengan gap 0.1 detik
- Set fade time = 0.05s (cepat)

---

### Pattern 2: Wave Animation

Pompa naik-turun seperti ombak:
```
Frame 1: 50, 100, 150, 200, 255, 200, 150, 100, 50, 0, 0, 0, 0, 0, 0
Frame 2: 0, 50, 100, 150, 200, 255, 200, 150, 100, 50, 0, 0, 0, 0, 0
Frame 3: 0, 0, 50, 100, 150, 200, 255, 200, 150, 100, 50, 0, 0, 0, 0
(wave bergerak ke kanan)
```

Cara bikin:
- Bikin 15 scene (satu wave cycle penuh)
- Arrange di timeline dengan duration 0.2s each
- Loop beberapa kali untuk effect yang panjang

---

### Pattern 3: Pyramid Build

Pompa naik dari tengah ke pinggir:
```
Step 1: Center pompa (Ch 7-8) = 255, sisanya 0
Step 2: Center + 1 ring (Ch 5-6, 9-10) = 255
Step 3: Center + 2 ring (Ch 3-4, 11-12) = 255
Step 4: ALL = 255
```

---

### Pattern 4: Random Sparkle

Pompa random on/off:
```
Random scene 1: Ch [1,5,9,13] = 255, sisanya 0
Random scene 2: Ch [2,7,11,15] = 255, sisanya 0
Random scene 3: Ch [3,8,12] = 255, sisanya 0
(fast switching 0.1-0.2s)
```

---

## Step 5: Arrange di Timeline

### Template Timeline untuk Lagu 3-4 Menit

```
⏱️ 00:00 - 00:15  Scene "Intro Wave"
                  (Fade in 2s)

⏱️ 00:15 - 00:30  Scene "Verse Symmetrical"
                  (Fade 1s)

⏱️ 00:30 - 00:45  Scene "Build Up Circular"
                  (Fade 1s)

⏱️ 00:45 - 01:00  Scene "Chorus Chase" (4 scenes loop)
                  (Chase sequence 0.5s each, repeat)

⏱️ 01:00 - 01:15  Scene "DROP FULL"
                  (Fade in 0.1s - immediate!)

⏱️ 01:15 - 01:30  Scene "Breakdown Random"
                  (Fade 1s)

⏱️ 01:30 - 01:45  Scene "Verse Symmetrical"
                  (Fade 1s)

⏱️ 01:45 - 02:00  Scene "Build Up Circular"
                  (Fade 1s)

⏱️ 02:00 - 02:15  Scene "Chorus Chase" (loop)
                  
⏱️ 02:15 - 02:30  Scene "DROP FULL" + "Strobe"
                  (Drop kedua dengan strobe!)

⏱️ 02:30 - 02:45  Scene "Breakdown Random"
                  
⏱️ 02:45 - 03:00  Scene "Wave Pattern" (slow)
                  
⏱️ 03:00 - 03:15  Scene "Outro Fade"
                  (Fade out 3s)
```

---

## Step 6: Tips Optimization untuk 30 Channel

### 1. Group Fixture (Recommended)

Kalau 30 channel terlalu banyak untuk satu fixture, split jadi beberapa group:

**Option A: Split by Function**
```
Fixture 1: "Pumps" (Ch 1-15) → 15 channel
Fixture 2: "LED Group 1" (Ch 16-21) → 6 channel RGB x 2
Fixture 3: "LED Group 2" (Ch 22-27) → 6 channel RGB x 2
Fixture 4: "Master Control" (Ch 28-30) → 3 channel
```

**Cara bikin:**
- Add Fixture → Generic 15 Channel → Address 1
- Add Fixture → Generic 6 Channel → Address 16
- Add Fixture → Generic 6 Channel → Address 22
- Add Fixture → Generic 3 Channel → Address 28

**Benefit:** Lebih mudah kontrol per-group (pompa terpisah dari LED)

---

### 2. Use Color Presets

Kalau LED banyak, bikin color preset:

```
Menu → Windows → Color Presets
- Add Preset "Blue Calm" → R:0, G:50, B:150
- Add Preset "Red Hot" → R:255, G:0, B:0
- Add Preset "Purple Epic" → R:255, G:0, B:255
- Add Preset "White" → R:255, G:255, B:255
- Add Preset "Cyan" → R:0, G:255, B:150
```

Tinggal klik preset, langsung apply ke semua LED!

---

### 3. Use Effect Generator (Advanced)

Untuk pattern otomatis:

```
Menu → Windows → Effect Generator
- Select fixture "Pumps"
- Select effect "Chase"
- Set speed: 0.5s
- Set direction: Forward
- Apply
```

Pattern chase otomatis jalan tanpa bikin scene manual!

---

## Troubleshooting 30 Channel

### ❌ Hanya channel 1-10 yang respond

```
✅ Cek universe settings
✅ Pastikan DMX cable tidak putus (max 32 devices per line)
✅ Cek DMX terminator di ujung kabel
✅ Test manual channel 11-30 di Easy View
```

### ❌ LED tidak respond (channel 16-30)

```
✅ Cek apakah LED sudah di-patch ke address yang benar
✅ Test manual satu-satu (geser slider Ch 16, 17, 18)
✅ Cek power supply LED (cukup ampere?)
✅ Cek wiring LED ke decoder
```

### ❌ Scene terlalu kompleks, Sunlite lag

```
✅ Reduce fade time (dari 2s jadi 1s)
✅ Simplify scene (jangan terlalu banyak channel berubah sekaligus)
✅ Close aplikasi lain yang berat
✅ Upgrade PC (RAM, CPU)
```

### ❌ Pattern tidak smooth

```
✅ Tambahkan fade time (0.5-1s)
✅ Overlap scene di timeline (scene A belum habis, scene B mulai)
✅ Use curve fade (ease in/out di properties)
```

---

## Next Level: Custom Fixture Profile

Kalau mau lebih advanced, bikin custom fixture profile:

```
Menu → Setup → Fixture Editor
- New Fixture
- Name: "Air Mancur Custom 30CH"
- Channels:
  Ch 1: Pump 1 (Type: Dimmer)
  Ch 2: Pump 2 (Type: Dimmer)
  ...
  Ch 11: LED 1 Red (Type: Color)
  Ch 12: LED 1 Green (Type: Color)
  Ch 13: LED 1 Blue (Type: Color)
  ...
  Ch 29: Strobe (Type: Strobe)
  Ch 30: Effect (Type: Effect)
- Save
```

**Benefit:**
- Nama channel yang jelas (tidak "Ch 1" tapi "Pump Center")
- Color picker untuk LED (tidak manual R/G/B)
- Effect presets yang spesifik

---

## Checklist untuk Decoder 30 Channel

- [ ] Fixture 30 channel sudah di-add di Sunlite
- [ ] DMX address = 1 (match dengan decoder fisik)
- [ ] Test manual SEMUA 30 channel (satu-satu)
- [ ] Mapping channel sudah dicatat (Ch 1 = Pompa 1, dst)
- [ ] Scene sudah dibuat minimal 5-8 scene
- [ ] Audio sudah import ke timeline
- [ ] Scene sudah di-arrange sesuai beat lagu
- [ ] Fade time sudah di-set (1-2s untuk smooth transition)
- [ ] Full playback test dari awal sampai akhir
- [ ] Project sudah di-save (Ctrl+S)
- [ ] Backup file .ssl2

---

Selamat bereksperimen dengan 30 channel! 🚀💦💡

**30 channel = banyak kemungkinan pattern keren!**
