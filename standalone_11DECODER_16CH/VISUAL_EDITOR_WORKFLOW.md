# 🎨 VISUAL CHOREOGRAPHY EDITOR - COMPLETE WORKFLOW

## ✅ FITUR BARU (V2 UPGRADED)

### 1️⃣ **💾 SAVE PROJECT** - Save choreography ke file JSON
- Klik tombol **"💾 SAVE PROJECT"**
- Otomatis download: `choreography_[timestamp].json`
- File berisi semua keyframe data
- Bisa simpan banyak project berbeda

### 2️⃣ **📂 LOAD PROJECT** - Load choreography dari file
- Klik tombol **"📂 LOAD PROJECT"**
- Pilih file `.json` yang pernah di-save
- Semua keyframe langsung muncul di timeline
- Siap di-edit atau langsung generate PHP

### 3️⃣ **📋 GENERATE PHP** - Export ke PHP script
- Klik tombol **"📋 GENERATE PHP CODE"**
- Otomatis copy PHP script ke clipboard
- Paste ke file PHP baru
- Run untuk generate `.h` file

---

## 🚀 WORKFLOW LENGKAP (STEP-BY-STEP)

### **STEP 1: Design Choreography**
1. Buka: `choreo_visual_editor_v2.html` di browser
2. Koneksi ke ESP32: 192.168.43.51
3. Klik decoder channels untuk nyalain/matiin
4. Set **Start Time** dan **End Time** (dalam detik)
5. Klik **"💾 SAVE Keyframe"**
6. Ulangi untuk keyframe berikutnya
7. Timeline akan menampilkan semua keyframe

### **STEP 2: Save Project (Optional)**
1. Setelah selesai design, klik **"💾 SAVE PROJECT"**
2. File JSON otomatis download
3. Simpan dengan nama yang mudah diingat
4. Contoh: `show_lagu_1.json`, `show_lagu_2.json`

**KAPAN SAVE PROJECT?**
- ✅ Mau simpan backup choreography
- ✅ Mau edit lagi nanti
- ✅ Mau punya library banyak show

### **STEP 3: Generate PHP Code**
1. Klik tombol **"📋 GENERATE PHP CODE"**
2. PHP code otomatis copy ke clipboard
3. Paste ke Notepad atau VS Code
4. Save sebagai: `generate_show3_custom.php` (atau show4, show5, dst)

**Contoh PHP yang di-generate:**
```php
<?php
// Auto-generated Choreography
// Generated: 12/19/2026, 3:45:30 PM
// Duration: 15 seconds
// Keyframes: 2

$showData = [
    'duration' => 15,
    'steps' => [
        ['time' => 0, 'channels' => [255,255,255,...]],
        ['time' => 5, 'channels' => [0,0,0,...]],
        // ...
    ]
];

// Generate .h file
// ... (kode untuk generate show3_data.h)
?>
```

### **STEP 4: Run PHP Script**
```cmd
cd "c:\projectwater\projectwater mqtt"
php generate_show3_custom.php
```

**Output:**
```
✅ Generated: standalone_11DECODER_16CH/show3_data.h
Duration: 15 seconds
Steps: 4
```

### **STEP 5: Upload ke ESP32**
1. Buka Arduino IDE
2. Open: `standalone_11DECODER_16CH.ino`
3. Pastikan sudah ada:
   - `#include "show3_data.h"` ✅
   - `const int show3Duration = 15;` ✅
   - Function `handleStart3()` ✅
   - Endpoint `/start3` ✅
4. Upload ke ESP32
5. Wait sampai "Done uploading"

### **STEP 6: Test di Browser**
```
http://192.168.43.51/start3
```

**Atau via MONAS Control:**
- Button "PLAY SHOW 3"

---

## 📂 LOAD PROJECT (Edit Choreography Lama)

**Scenario:** Kamu udah bikin show kemarin, sekarang mau edit.

### **Cara Load:**
1. Buka: `choreo_visual_editor_v2.html`
2. Klik **"📂 LOAD PROJECT"**
3. Pilih file: `choreography_12345678.json`
4. Semua keyframe langsung muncul!
5. Edit sesuka hati:
   - Klik keyframe → **🗑️ Delete**
   - Tambah keyframe baru
   - Adjust timing
6. Save lagi atau langsung generate PHP

---

## 💡 TIPS & TRICKS

### **Multiple Projects**
Simpan banyak choreography berbeda:
```
choreography_lagu_tanah_airku.json
choreography_lagu_indonesia_raya.json
choreography_lagu_17_agustus.json
```

Tinggal load file yang mau dipakai!

### **Quick Edit**
1. Load project
2. Edit 1-2 keyframe
3. Generate PHP baru
4. Upload firmware
5. Done! ✅

### **Backup Important**
Copy file `.json` ke folder backup:
```
c:\projectwater\choreography_backup\
```

### **Share dengan Team**
Kirim file `.json` via WhatsApp/Email
Team lain tinggal load & generate!

---

## 🎯 RINGKASAN TOMBOL

| Tombol | Fungsi |
|--------|--------|
| **💾 SAVE Keyframe** | Simpan keyframe ke timeline (dalam sesi) |
| **💾 SAVE PROJECT** | Download semua keyframe ke file JSON |
| **📂 LOAD PROJECT** | Upload file JSON untuk load keyframe |
| **📋 GENERATE PHP** | Copy PHP script ke clipboard |
| **🗑️ Clear All** | Hapus semua channel & keyframe |
| **🧹 Reset ESP32** | Clear semua DMX channel di ESP32 |

---

## 📄 FILE STRUCTURE

```
projectwater mqtt/
├── choreo_visual_editor_v2.html       ← Open ini untuk design
├── generate_show3_custom.php          ← PHP script hasil generate
├── standalone_11DECODER_16CH/
│   ├── standalone_11DECODER_16CH.ino  ← Firmware ESP32
│   ├── show1_data.h                   ← Show 1 (3:03)
│   ├── show2_data.h                   ← Show 2 (3:02)
│   └── show3_data.h                   ← Show 3 (dari visual editor)
└── choreography_backup/               ← (optional) Backup JSON files
    ├── choreography_12345.json
    └── choreography_67890.json
```

---

## ⚡ TROUBLESHOOTING

### ❌ "No keyframes to save!"
- Belum ada keyframe di timeline
- Klik **"💾 SAVE Keyframe"** dulu sebelum SAVE PROJECT

### ❌ "Failed to load project!"
- File JSON corrupt atau format salah
- Pastikan file dari visual editor V2

### ❌ "PHP code not copied"
- Browser block clipboard access
- Manual copy dari popup window

### ❌ Show 3 ga nyala di ESP32
- Pastikan firmware udah di-upload ulang
- Cek serial monitor: "Show 3: X steps"
- Test endpoint: `http://192.168.43.51/start3`

---

## 🎉 KESIMPULAN

**WORKFLOW BARU = SUPER SIMPLE!**

1. **Design** → Visual Editor (klik-klik decoder)
2. **Save** → Download JSON (backup project)
3. **Generate** → Copy PHP code (1 klik)
4. **Run PHP** → Generate `.h` file (otomatis)
5. **Upload** → ESP32 firmware
6. **Play** → MONAS Control atau browser

**NEXT TIME:**
- Load JSON → Edit dikit → Generate → Done! ✅

---

Generated: 2026-12-19
Version: Visual Editor V2 (with Save/Load Project)
