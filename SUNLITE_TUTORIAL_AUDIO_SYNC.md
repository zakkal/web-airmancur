# Tutorial Sunlite: Bikin Show Sinkron dengan Lagu

## Persiapan

### 1. Pastikan Fixture Sudah Di-Patch dengan Benar

```
Menu → Setup → Patch → Easy View
- Tambahkan fixture (Add Fixture)
- Pilih jenis fixture sesuai decoder Anda
- Set DMX Address sesuai dengan address di decoder fisik
- Set Universe (biasanya Universe 1)
```

**Contoh Patching:**
```
LAMPU CIRCLE II  → Address 1   (10 channels: 1-10)
LAMPU CIRCLE 1   → Address 11  (10 channels: 11-20)
LAMPU FLOWER II  → Address 21  (10 channels: 21-30)
```

---

## Cara 1: Bikin Show Manual (Step by Step)

### Step 1: Buat Scene Baru

1. **Buka Scene Editor:**
   - Menu → **Windows** → **Scenes**
   - Atau klik icon **Scenes** di toolbar

2. **Tambah Scene Baru:**
   - Klik **New Scene** atau icon [+]
   - Beri nama scene (misal: "Intro", "Chorus", "Drop")

3. **Setting Fixture di Scene:**
   - Pilih fixture yang mau dikontrol
   - Set value channel (Dimmer, Color, Strobe, dll)
   - Contoh untuk air mancur:
     - **Channel 1 (Pump 1)** = 255 (full power)
     - **Channel 2 (Pump 2)** = 180 (70% power)
     - **Channel 3 (LED R)** = 255 (merah full)
     - **Channel 4 (LED G)** = 0 (hijau off)
     - **Channel 5 (LED B)** = 0 (biru off)

4. **Save Scene**

### Step 2: Bikin Timeline/Show dengan Audio

1. **Buka Timeline Editor:**
   - Menu → **Windows** → **Timeline**

2. **Import Audio File:**
   - Klik **Add Audio Track**
   - Browse dan pilih file MP3/WAV lagu Anda
   - Audio akan muncul sebagai waveform

3. **Tambahkan Scene ke Timeline:**
   - Drag & drop scene dari Scene List ke timeline
   - Letakkan di waktu yang sesuai dengan beat/bagian lagu
   
   **Contoh untuk lagu 3 menit:**
   ```
   00:00 - Scene "Intro"       (pompa low, LED biru)
   00:30 - Scene "Build Up"    (pompa naik, LED transisi)
   01:00 - Scene "Drop"        (pompa full, LED strobe)
   01:30 - Scene "Breakdown"   (pompa random, LED fade)
   02:00 - Scene "Drop 2"      (pompa sync, LED chase)
   02:30 - Scene "Outro"       (pompa turun, LED fade out)
   ```

4. **Set Fade Time:**
   - Klik scene di timeline
   - Set **Fade In** dan **Fade Out** time (misal: 1 detik)
   - Ini biar transisi smooth antar scene

5. **Save Timeline/Show:**
   - Menu → **File** → **Save Show As**
   - Beri nama (misal: "Lagu1_Choreography")

### Step 3: Play Show

1. Klik tombol **Play** ▶ di Timeline
2. Audio dan DMX akan jalan bersamaan
3. Fixture akan mengikuti scene yang sudah Anda buat

---

## Cara 2: Bikin Show dengan Sound-to-Light (Otomatis)

Kalau mau otomatis sync dengan beat lagu (tanpa bikin scene manual):

### Step 1: Aktifkan Sound-to-Light

1. **Menu → Setup → Audio Settings**
   - Enable **Sound to Light**
   - Pilih audio input (Microphone atau Line In)
   - Set sensitivity (coba-coba 50-70%)

2. **Assign Effect ke Fixture:**
   - Pilih fixture di Easy View
   - Klik **FX** atau **Effect Generator**
   - Pilih effect type:
     - **Sound Dimmer** - Brightness ngikutin volume
     - **Sound Strobe** - Kedip ngikutin beat
     - **Sound Color** - Warna berubah ngikutin frekuensi
   - Set parameter (speed, intensity)

3. **Test:**
   - Play lagu dari speaker
   - Microphone di PC akan detect audio
   - Fixture akan respond otomatis

**Catatan:** Sound-to-Light kurang presisi dibanding choreography manual. Lebih baik untuk show spontan/live music.

---

## Cara 3: Bikin Show dengan Cue List

Kalau mau kontrol manual tapi terstruktur:

### Step 1: Buat Cue List

1. **Menu → Windows → Cue List**
2. **Add New Cue:**
   - Klik **New Cue**
   - Set fixture values seperti bikin scene
   - Set **Fade Time** dan **Wait Time**

3. **Buat Multiple Cues:**
   ```
   Cue 1: Intro (Fade 2s, Wait 10s)
   Cue 2: Verse (Fade 1s, Wait 15s)
   Cue 3: Chorus (Fade 0.5s, Wait 20s)
   Cue 4: Bridge (Fade 2s, Wait 12s)
   Cue 5: Outro (Fade 3s, Wait 10s)
   ```

4. **Mode Playback:**
   - **Auto Mode** - Jalan otomatis sesuai Wait Time
   - **Manual Mode** - Tekan GO untuk next cue
   - **Audio Trigger** - Trigger pas beat tertentu (butuh audio analysis)

### Step 2: Sync dengan Audio

1. **Buka Timeline** (seperti Cara 1)
2. **Import audio file**
3. **Tambahkan Cue Trigger** di timeline
4. Cue akan otomatis jalan sesuai timing audio

---

## Tips untuk Choreography Air Mancur

### 1. Mapping Channel Decoder

Pastikan tahu channel mana yang kontrol apa:

**Contoh Decoder 10 Channel:**
```
Channel 1  → Pump 1 (Nozzle Tengah)
Channel 2  → Pump 2 (Nozzle Kiri)
Channel 3  → Pump 3 (Nozzle Kanan)
Channel 4  → Pump 4 (Nozzle Sudut 1)
Channel 5  → Pump 5 (Nozzle Sudut 2)
Channel 6  → LED Red
Channel 7  → LED Green
Channel 8  → LED Blue
Channel 9  → Strobe/Effect
Channel 10 → Master Dimmer
```

### 2. Pattern Efek yang Bagus

**Intro/Calm:**
- Pump value: 30-50% (smooth, low)
- LED: Single color, slow fade (biru/cyan)

**Build Up:**
- Pump value: Gradually increase 50 → 100%
- LED: Color transition (biru → hijau → kuning)

**Drop/Climax:**
- Pump value: 100% (full blast)
- Pump pattern: Chase/sequence (1→2→3→4)
- LED: Strobe atau color chase (cepat)

**Breakdown:**
- Pump value: Random (50-80%)
- LED: Fade atau slow chase

**Outro:**
- Pump value: Gradually decrease 50 → 0%
- LED: Fade to black

### 3. Timing yang Pas

```
Beat utama (kick drum) → Trigger pump ON
Snare/clap → Trigger color change
Hi-hat → Strobe effect
Bass drop → Full pump + strobe LED
```

---

## Troubleshooting

### Decoder Tidak Mengikuti Sunlite

**Cek ini:**
- [ ] DMX address di decoder = DMX address di Sunlite patch
- [ ] Decoder dalam DMX mode (bukan standalone)
- [ ] Universe match (output settings = fixture universe)
- [ ] Kabel DMX tersambung dengan benar (Arnet OUT → Decoder IN)
- [ ] DMX terminator di ujung kabel (120 ohm)

**Test sederhana:**
1. Buka **DMX Monitor** di Sunlite
2. Gerakkan slider fixture di Easy View
3. Lihat nilai DMX berubah di monitor (channel 1-10 harus berubah)
4. Lihat decoder respond (LED/pump harus berubah)

Kalau di monitor berubah tapi decoder tidak respond:
- **Problem di hardware/kabel DMX**
- Cek kabel, cek address decoder, cek mode decoder

Kalau di monitor tidak berubah:
- **Problem di Sunlite output**
- Cek DMX Output settings (harus enabled)
- Cek interface connection (Arnet)

### Decoder Auto Nyala Sendiri (Tidak Nol)

**Penyebab:**
1. **Decoder di Standalone Mode** → Switch ke DMX mode
2. **Sunlite "Hold" Last Values** → Set DMX output ke zero saat idle
3. **Fixture Default Value** di patch → Set semua channel default = 0

**Solusi:**
```
Sunlite → Setup → Preferences → DMX Output
✓ Enable "Zero Output when Idle"
✓ Enable "Blackout on Startup"
```

---

## Save & Export Show

### Save Project
```
Menu → File → Save Show As
- Save di folder khusus (misal: C:\Sunlite\Shows)
- Format: .ssl2 (Sunlite show file)
```

### Export untuk Backup
```
Menu → File → Export
- Pilih format (kalau mau compatible dengan software lain)
- Backup ke USB/cloud
```

### Load Show
```
Menu → File → Open Show
- Browse file .ssl2 yang sudah disave
```

---

## Workflow Recommended

**Untuk Show Pertama Kali:**
1. ✓ Patch fixture dengan address yang benar
2. ✓ Test manual control (Easy View) - pastikan decoder respond
3. ✓ Bikin 3-5 scene basic (intro, verse, chorus, drop, outro)
4. ✓ Import audio ke timeline
5. ✓ Arrange scene di timeline sesuai beat lagu
6. ✓ Fine-tune fade time dan timing
7. ✓ Test full playback (play dari awal)
8. ✓ Save show

**Untuk Show Berikutnya:**
- Duplicate show yang sudah ada
- Ganti audio file
- Adjust timing scene sesuai lagu baru
- Save as new show

---

## Shortcut Keyboard Penting

```
Spacebar       → Play/Pause timeline
Ctrl + S       → Save show
Ctrl + N       → New scene
Ctrl + D       → Duplicate scene
F5             → Reload DMX output
Backspace      → Blackout (all lights off)
```

---

## Resources

- Manual decoder Anda (untuk mapping channel & DMX address)
- Sunlite tutorial video di YouTube
- DAW software (Audacity, FL Studio) untuk analyze beat lagu

Selamat mencoba! 🎵💦💡
