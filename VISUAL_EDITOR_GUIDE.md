# 🎨 VISUAL CHOREOGRAPHY EDITOR - USER GUIDE

## 🎯 OVERVIEW

**Web-based visual editor** untuk bikin choreography pompa seperti Sunlite Suite!

**Features**:
- ✅ **167 channel buttons** (11 decoder × 16ch)
- ✅ **Real-time control** ke ESP32
- ✅ **Timeline builder** (save keyframes)
- ✅ **Export PHP** generator
- ✅ **Live preview** (nyala langsung ke pompa!)

---

## 🚀 CARA PAKAI

### 1️⃣ Buka Editor

Buka file di browser:
```
c:\projectwater\projectwater mqtt\choreo_visual_editor.html
```

Atau jalankan local server:
```bash
php -S localhost:8080
```
Terus buka: `http://localhost:8080/choreo_visual_editor.html`

---

### 2️⃣ Koneksi ESP32

**Pastikan**:
- ESP32 sudah online di `192.168.43.51`
- Firmware sudah support endpoint `/dmx?addr=X&val=Y`

**Status bar** di atas akan show:
- 🟢 **Connected** = ESP32 online
- 🔴 **Offline** = ESP32 tidak terdeteksi

---

### 3️⃣ Bikin Choreography

#### Step 1: Nyalain Channel
Klik **button channel** yang mau kamu nyalain:
- **Decoder 1, CH 5** → Klik button "CH 5" di card Decoder 1
- **Decoder 5, CH 10** → Klik button "CH 10" di card Decoder 5

Button akan jadi **hijau** kalau ON.

**Tips**:
- **ALL ON** per decoder → Klik tombol "ALL ON" di header decoder
- **ALL OFF** per decoder → Klik tombol "ALL OFF" di header decoder
- **ALL ON semua** → Klik tombol "✅ ALL ON" di control panel
- **ALL OFF semua** → Klik tombol "❌ ALL OFF" di control panel

#### Step 2: Set Waktu
Ketik **detik** di input "Time":
- Mau keyframe di detik 5 → Ketik `5`
- Mau keyframe di detik 15.5 → Ketik `15.5`
- Mau keyframe di detik 60 → Ketik `60`

#### Step 3: Save Keyframe
Klik tombol **"💾 SAVE Keyframe"**

Keyframe akan muncul di **Timeline** di bawah!

#### Step 4: Ulangi
Ubah channel yang ON, ubah waktu, save lagi!

---

### 4️⃣ Timeline Management

**Timeline** di bawah menampilkan semua keyframe yang udah disave.

Tiap keyframe punya:
- **Time** (hijau besar) → Detik berapa
- **Active channels** → Berapa channel yang ON
- **Actions**:
  - 📥 **Load** → Restore state keyframe ini (buat edit)
  - 🗑️ **Delete** → Hapus keyframe

---

### 5️⃣ Export PHP Generator

Kalau udah puas dengan choreography:

1. Klik tombol **"📤 Export PHP"**
2. Modal akan muncul dengan **PHP code**
3. Klik **"📋 Copy to Clipboard"**
4. Paste ke file baru: `generate_show3_custom.php`
5. Save di folder: `c:\projectwater\projectwater mqtt\`
6. Run: `php generate_show3_custom.php`
7. File `show3_data.h` akan ter-generate!
8. Upload firmware ke ESP32 dengan show3_data.h

---

## 🎬 WORKFLOW EXAMPLE

### Contoh: Bikin Show 3 menit

**Goal**: Intro pelan, build up, climax, ending

#### Keyframe 1: 0s - Intro (Decoder 1,2,3)
1. Klik ALL ON di Decoder 1, 2, 3
2. Input time: `0`
3. Klik SAVE

#### Keyframe 2: 10s - Build (Decoder 4,5,6)
1. Klik ALL OFF semua
2. Klik ALL ON di Decoder 4, 5, 6
3. Input time: `10`
4. Klik SAVE

#### Keyframe 3: 20s - Climax (ALL)
1. Klik ALL ON (semua decoder)
2. Input time: `20`
3. Klik SAVE

#### Keyframe 4: 30s - Highlight (Decoder 10,11)
1. Klik ALL OFF semua
2. Klik ALL ON di Decoder 10, 11
3. Input time: `30`
4. Klik SAVE

#### Keyframe 5: 40s - Random (Decoder 1,3,5,7,9)
1. Klik ALL OFF semua
2. Klik ALL ON di Decoder 1, 3, 5, 7, 9
3. Input time: `40`
4. Klik SAVE

#### Keyframe 6: 50s - Grand Finale (ALL)
1. Klik ALL ON (semua decoder)
2. Input time: `50`
3. Klik SAVE

#### Export:
1. Klik "📤 Export PHP"
2. Copy code
3. Save as `generate_show3_custom.php`
4. Run: `php generate_show3_custom.php`
5. Done! File `show3_data.h` ready!

---

## 💡 TIPS & TRICKS

### 1. Live Preview
Kalau ESP32 connected, **channel yang di-klik langsung nyala** di pompa! Jadi kamu bisa test pattern real-time sebelum save.

### 2. Edit Keyframe
Mau edit keyframe yang udah disave?
1. Klik **"📥 Load"** di keyframe
2. State akan ter-restore
3. Edit channel yang mau diubah
4. Time sudah ter-isi otomatis
5. Klik **SAVE** lagi (akan replace keyframe)

### 3. Quick Patterns
- **Ganjil aja**: ALL OFF, terus ALL ON di Decoder 1,3,5,7,9,11
- **Genap aja**: ALL OFF, terus ALL ON di Decoder 2,4,6,8,10
- **Depan tengah belakang**: 
  - Depan: Decoder 1-3
  - Tengah: Decoder 4-7
  - Belakang: Decoder 8-11

### 4. Smooth Transitions
Untuk transisi smooth, buat keyframe dengan interval kecil:
```
0s   → Decoder 1,2
2s   → Decoder 1,2,3,4
4s   → Decoder 1,2,3,4,5,6
6s   → ALL ON
```

### 5. Rapid "Nembak"
Untuk efek rapid (ON/OFF cepat):
```
0s   → Decoder 5,6 ON
2s   → Decoder 5,6 OFF
4s   → Decoder 5,6 ON
6s   → Decoder 5,6 OFF
```
(2 detik interval = relay safe + kelihatan cepat)

---

## 🔧 TECHNICAL DETAILS

### Channel Mapping
```
Decoder 1:  Channel 0-15   (DMX 1-16)
Decoder 2:  Channel 16-31  (DMX 17-32)
Decoder 3:  Channel 32-47  (DMX 33-48)
...
Decoder 10: Channel 144-159 (DMX 145-160)
Decoder 11: Channel 160-166 (DMX 161-167) - 7 channels only!
```

### ESP32 Endpoint
```
GET http://192.168.43.51/dmx?addr=X&val=Y

addr = DMX address (1-167)
val  = DMX value (0=OFF, 255=ON)
```

**Note**: Endpoint ini perlu ditambahkan ke firmware ESP32!

### Export Format
Generator PHP yang di-export akan buat file `show3_data.h` dengan format:
```cpp
const ShowStep show3Steps[] PROGMEM = {
  {0, {255,255,0,0,...}},     // Keyframe 1 at 0ms
  {10000, {0,0,255,255,...}}, // Keyframe 2 at 10s
  ...
};
```

---

## 🐛 TROUBLESHOOTING

### ESP32 Status "Offline"
**Fix**:
1. Cek ESP32 sudah online: `http://192.168.43.51/status`
2. Cek IP benar (default: 192.168.43.51)
3. Ubah IP di code kalau beda (line 304: `const ESP32_IP`)

### Channel tidak nyala saat diklik
**Fix**:
1. ESP32 harus support endpoint `/dmx?addr=X&val=Y`
2. Firmware perlu di-update (lihat FIRMWARE_UPDATE.md)
3. Pakai mode offline (klik aja, nanti export, upload firmware)

### Export PHP tidak jalan
**Fix**:
1. Pastikan sudah ada minimal 1 keyframe
2. Copy code lengkap (termasuk `<?php` dan `?>`)
3. Save dengan extension `.php`
4. Run: `php generate_show3_custom.php`

---

## 🎯 NEXT STEPS

Setelah bikin choreography:

1. ✅ Export PHP code
2. ✅ Run generator: `php generate_show3_custom.php`
3. ✅ File `show3_data.h` ter-generate
4. ✅ Update firmware untuk include Show 3
5. ✅ Upload ke ESP32
6. ✅ Play dari MONAS Control atau ESP32 web!

---

## 📸 SCREENSHOTS

### Main Interface
- Control panel atas (time input + action buttons)
- Decoder grid (11 cards dengan 16 buttons tiap card)
- Timeline di bawah (list semua keyframes)

### Timeline
- Keyframe cards (time, active channels, actions)
- Sorted by time
- Load/Delete per keyframe

### Export Modal
- PHP code yang bisa di-copy
- Ready to run, tinggal paste ke file!

---

**Editor ini bikin choreography jadi GAMPANG! Klik-klik aja, langsung jadi show! 🚀**

**File**: `c:\projectwater\projectwater mqtt\choreo_visual_editor.html`
