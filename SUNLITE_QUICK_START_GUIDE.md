# Quick Start Guide - Bikin Project Baru Sunlite

## Step 1: Setup Fixture (5 menit)

### A. Tambah Fixture Baru

1. **Buka Sunlite Suite**

2. **Menu → Setup → Patch → Easy View**

3. **Klik "Add Fixture"** atau icon [+]

4. **Pilih Generic Fixture:**
   - Kalau decoder Anda 10 channel → pilih "Generic 10 Channel"
   - Kalau decoder Anda 20 channel → pilih "Generic 20 Channel"
   - Kalau decoder Anda 30 channel → pilih "Generic 30 Channel"

5. **Set DMX Address:**
   ```
   DMX Address: 1
   Universe: 1
   Quantity: 1
   ```
   
6. **Klik OK**

7. **Rename Fixture** (optional):
   - Klik kanan fixture
   - Rename → kasih nama (misal: "Air Mancur Main")

---

## Step 2: Test Koneksi (2 menit)

### Pastikan Decoder Respond

1. **Lihat Easy View** (fixture yang baru ditambah)

2. **Coba gerakkan slider:**
   - Channel 1 → geser dari 0 ke 255
   - Channel 2 → geser dari 0 ke 255
   - dst...

3. **Cek decoder fisik:**
   - Pompa atau LED harus respond
   - Kalau tidak respond → cek troubleshooting di bawah

**Troubleshooting kalau tidak respond:**
```
❌ DMX address tidak match
   → Set ulang address di decoder fisik = 1
   
❌ Decoder di mode standalone
   → Switch ke DMX mode (cek manual decoder atau DIP switch)
   
❌ Universe tidak match
   → Di Sunlite output settings, pastikan Universe 1 enabled
   
❌ Kabel DMX lepas/rusak
   → Cek koneksi Arnet → Decoder
```

---

## Step 3: Bikin Scene (10 menit)

### Buat 5 Scene Dasar

1. **Menu → Windows → Scenes**

2. **Buat Scene 1 - "Intro Calm":**
   - Klik **New Scene**
   - Nama: `Intro Calm`
   - Set values (contoh untuk 10 channel):
     ```
     Channel 1 (Pump 1): 50
     Channel 2 (Pump 2): 50
     Channel 3 (Pump 3): 30
     Channel 4 (Pump 4): 30
     Channel 5 (Pump 5): 0
     Channel 6 (LED R): 0
     Channel 7 (LED G): 0
     Channel 8 (LED B): 150  (biru lembut)
     Channel 9: 0
     Channel 10: 0
     ```
   - Klik **Save**

3. **Buat Scene 2 - "Build Up":**
   - Klik **New Scene**
   - Nama: `Build Up`
   - Set values:
     ```
     Channel 1: 100
     Channel 2: 100
     Channel 3: 80
     Channel 4: 80
     Channel 5: 60
     Channel 6 (LED R): 255  (merah)
     Channel 7 (LED G): 100  (sedikit hijau)
     Channel 8 (LED B): 0
     Channel 9: 0
     Channel 10: 0
     ```
   - Klik **Save**

4. **Buat Scene 3 - "Drop Full":**
   - Klik **New Scene**
   - Nama: `Drop Full`
   - Set values:
     ```
     Channel 1: 255  (FULL)
     Channel 2: 255  (FULL)
     Channel 3: 255  (FULL)
     Channel 4: 255  (FULL)
     Channel 5: 255  (FULL)
     Channel 6 (LED R): 255
     Channel 7 (LED G): 0
     Channel 8 (LED B): 255  (ungu/magenta)
     Channel 9: 0
     Channel 10: 0
     ```
   - Klik **Save**

5. **Buat Scene 4 - "Breakdown":**
   - Klik **New Scene**
   - Nama: `Breakdown`
   - Set values:
     ```
     Channel 1: 150
     Channel 2: 100
     Channel 3: 150
     Channel 4: 100
     Channel 5: 150  (pattern naik-turun)
     Channel 6 (LED R): 0
     Channel 7 (LED G): 255  (hijau)
     Channel 8 (LED B): 150
     Channel 9: 0
     Channel 10: 0
     ```
   - Klik **Save**

6. **Buat Scene 5 - "Outro Fade":**
   - Klik **New Scene**
   - Nama: `Outro Fade`
   - Set values:
     ```
     Channel 1: 30
     Channel 2: 20
     Channel 3: 10
     Channel 4: 0
     Channel 5: 0
     Channel 6 (LED R): 0
     Channel 7 (LED G): 0
     Channel 8 (LED B): 50  (biru redup)
     Channel 9: 0
     Channel 10: 0
     ```
   - Klik **Save**

---

## Step 4: Import Lagu (3 menit)

1. **Menu → Windows → Timeline**

2. **Klik "Add Audio Track"** (icon musik 🎵 atau menu Audio)

3. **Browse file MP3/WAV:**
   - Pilih lagu yang mau dipakai
   - Klik **Open**

4. **Audio waveform akan muncul** di timeline

5. **Play audio** (tekan Play ▶) untuk cek:
   - Volume cukup keras?
   - Timing pas?
   - Beat terlihat di waveform?

---

## Step 5: Arrange Scene di Timeline (15 menit)

### Drag Scene ke Timeline Sesuai Beat Lagu

1. **Di sebelah kiri ada Scene List**

2. **Drag scene** dari list ke timeline:

   **Contoh untuk lagu 3 menit:**
   ```
   ⏱️ 00:00 → Scene "Intro Calm"
              (pompa pelan, LED biru)
              
   ⏱️ 00:30 → Scene "Build Up"
              (pompa naik, LED merah)
              
   ⏱️ 01:00 → Scene "Drop Full"
              (DROP PERTAMA - full blast!)
              
   ⏱️ 01:30 → Scene "Breakdown"
              (pattern naik-turun)
              
   ⏱️ 02:00 → Scene "Drop Full"
              (DROP KEDUA)
              
   ⏱️ 02:30 → Scene "Outro Fade"
              (fade out pelan)
   ```

3. **Adjust timing:**
   - Zoom in/out timeline (scroll mouse wheel)
   - Drag scene untuk geser posisi
   - Drag ujung scene untuk resize durasi

4. **Set Fade Time:**
   - Klik scene di timeline
   - Di properties (kanan bawah):
     ```
     Fade In: 1.0 sec
     Fade Out: 1.0 sec
     ```
   - Ini bikin transisi smooth antar scene

---

## Step 6: Fine-Tune (10 menit)

### Dengarkan & Adjust

1. **Play dari awal** (tekan Play ▶)

2. **Perhatikan:**
   - Scene muncul pas beat?
   - Transisi smooth?
   - Efek terlalu cepat/lambat?

3. **Adjust kalau perlu:**
   - Geser scene maju/mundur
   - Tambah/kurangi fade time
   - Edit scene values kalau terlalu terang/redup

4. **Tips:**
   - Drop/climax → scene muncul PAS di bass drop (tidak 1 detik sebelum/sesudah)
   - Build up → scene fade in gradually (fade time 2-3 detik)
   - Breakdown → pattern berulang (duplicate scene beberapa kali)

---

## Step 7: Save Project (1 menit)

1. **Menu → File → Save Show As**

2. **Kasih nama:**
   ```
   Nama file: Show_AirMancur_Lagu1.ssl2
   Lokasi: C:\Sunlite\Shows\
   ```

3. **Klik Save**

**PENTING:** Save berkala (Ctrl+S) supaya tidak hilang!

---

## Step 8: Test Full Playback (5 menit)

1. **Pastikan decoder ON**

2. **Reset timeline** ke awal (tekan Stop ⏹ atau drag playhead ke 00:00)

3. **Play full show** (tekan Play ▶)

4. **Cek:**
   - Audio dan DMX jalan bareng?
   - Pompa respond sesuai scene?
   - LED berubah warna sesuai scene?
   - Timing pas dengan beat?

5. **Record video** (optional) untuk review nanti

---

## Tips Choreography yang Keren

### 1. Matching Beat dengan Efek

```
🥁 Kick drum (bass) → Trigger pompa ON (nilai tinggi)
👏 Snare/clap → Ganti warna LED
🎹 Synth melody → Pattern chase (1→2→3→4→5)
🎸 Guitar riff → Strobe effect
📉 Bass drop → SEMUA POMPA FULL + LED FLASH
```

### 2. Dynamic Range

Jangan semua scene 100% terus:
```
Intro      → 20-40% (pelan)
Verse      → 40-60% (sedang)
Pre-chorus → 60-80% (naik)
Chorus     → 80-100% (kencang)
Drop       → 100% (FULL)
Breakdown  → Random 40-80% (unpredictable)
Outro      → 40→0% (fade out)
```

### 3. Warna LED yang Cocok

```
🔵 Biru/Cyan   → Calm, intro, verse
🟢 Hijau/Teal  → Fresh, tropical vibes
🟡 Kuning      → Energetic, happy
🟠 Orange      → Warm, sunset
🔴 Merah       → Intense, aggressive
🟣 Ungu        → Epic, dramatic
⚪ Putih       → Pure, climax
```

### 4. Pattern Pompa yang Menarik

**Chase (berurutan):**
```
1 → 2 → 3 → 4 → 5 → repeat
```

**Ping-Pong:**
```
1 → 2 → 3 → 4 → 5 → 4 → 3 → 2 → 1
```

**Random:**
```
3 → 1 → 5 → 2 → 4
```

**Symmetrical:**
```
1+5 (kiri-kanan) → 2+4 (tengah) → 3 (center)
```

---

## Troubleshooting Common Issues

### ❌ Scene tidak muncul di timeline
```
✅ Cek apakah scene sudah di-save
✅ Refresh scene list (F5)
✅ Pastikan fixture di-patch dengan benar
```

### ❌ Audio tidak keluar
```
✅ Cek volume PC
✅ Cek audio device di Sunlite settings
✅ File audio format supported (MP3, WAV)
```

### ❌ DMX dan audio tidak sinkron
```
✅ Jangan minimize Sunlite saat playback
✅ Close aplikasi lain yang berat
✅ Cek latency di audio settings
```

### ❌ Transition tidak smooth
```
✅ Set fade in/out time (1-2 detik)
✅ Overlap scene sedikit di timeline
✅ Gunakan curve fade (ease in/out)
```

### ❌ Decoder respond terlambat
```
✅ Cek DMX cable (max 100 meter per segment)
✅ Tambahkan DMX terminator (120 ohm)
✅ Kurangi refresh rate kalau perlu
```

---

## Next Steps - Bikin Show Lebih Advanced

Setelah master yang basic, bisa coba:

1. **Effect Generator:**
   - Chase effect otomatis
   - Rainbow color cycle
   - Strobe dengan speed control

2. **Master Fader:**
   - Kontrol brightness semua fixture sekaligus
   - Fade in/out master untuk smooth start/stop

3. **Cue List:**
   - Trigger manual dengan keyboard/MIDI
   - Backup kalau timeline error

4. **Live Control:**
   - Override scene dengan fader manual
   - Live tweaking saat show berjalan

5. **Multi-Universe:**
   - Tambah decoder kedua (Universe 2)
   - Kontrol lebih banyak channel (512+ channel)

---

## Checklist Sebelum Show Pertama

- [ ] Fixture patch dengan address yang benar
- [ ] Test manual control (semua channel respond)
- [ ] Scene sudah dibuat dan di-save
- [ ] Audio file sudah import dan terdengar jelas
- [ ] Scene sudah di-arrange di timeline
- [ ] Fade time sudah di-set (1-2 detik)
- [ ] Full playback test sudah OK
- [ ] Project sudah di-save (Ctrl+S)
- [ ] Backup file .ssl2 ke USB/cloud
- [ ] Kabel DMX terpasang aman (tidak mudah lepas)
- [ ] Power supply decoder stabil (cek voltage)
- [ ] PC/laptop full battery (atau pakai UPS)

---

Selamat bikin show! 💦🎵💡

**Kalau ada yang stuck, tanya aja!**
