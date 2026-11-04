# 🎵 Cara Pakai Audio Auto-Play - Air Mancur Controller

## ✅ SOLUSI SUDAH IMPLEMENTED!

Sistem audio auto-play sudah diperbaiki dengan **2 cara mudah**:

---

## 🚀 CARA 1: Enable Audio Button (Untuk Browser Biasa)

### Langkah-langkah:

1. **Buka Show Manager** di browser biasa (Chrome/Firefox)
   ```
   http://localhost:8000/show-manager
   ```

2. **Klik tombol "Aktifkan Audio"** yang muncul di banner orange
   - Banner ini **hanya muncul sekali** saat pertama kali buka
   - Setelah kamu klik, banner langsung hilang

3. **SELESAI!** Audio auto-play sudah aktif **SELAMANYA**
   - Permission tersimpan di browser
   - Besok buka lagi? **Langsung auto-play**, ga perlu klik lagi
   - Semua schedule auto-play **tanpa klik apapun**

### Kapan Perlu Klik Lagi?

Hanya kalau:
- Ganti browser (Chrome → Firefox)
- Clear browser data / cache
- Ganti komputer

---

## 🔥 CARA 2: START_SHOW_MANAGER.bat (Paling Powerful!)

### Cara Pakai:

1. **Tutup semua Chrome** yang sedang buka

2. **Double-click file ini:**
   ```
   START_SHOW_MANAGER.bat
   ```

3. Chrome otomatis launch dengan:
   - ✅ Audio auto-play ENABLED
   - ✅ Kiosk mode (fullscreen)
   - ✅ Langsung buka Show Manager
   - ✅ **TIDAK PERLU KLIK APAPUN**

### Kelebihan:

- **Tidak perlu klik "Enable Audio"** sama sekali
- **Tidak perlu banner** orange
- **100% otomatis** dari awal
- **Perfect untuk production / client**

---

## 📋 Cara Kerja Schedule Auto-Play

Setelah audio auto-play aktif (dengan cara 1 atau 2 di atas):

### 1. **Buat Show**
   - Upload audio di Choreography Editor
   - Drag custom effects dari Channel Config
   - Pilih **Decoder** dan **Channel** untuk setiap effect
   - Save show

### 2. **Set Schedule**
   - Klik **"Schedule"** di Show Manager
   - Pilih tanggal & jam
   - Klik **"✓ Jadwalkan"**

### 3. **Auto-Play Otomatis!**
   - ⏰ Sistem cek setiap 5 detik
   - 🎵 Pas waktu tiba → **Audio otomatis nyala**
   - 💡 **Lampu nyala di channel yang dipilih**
   - ✅ RGB sesuai custom effect
   - ✅ Speed & brightness sesuai setting

**TIDAK PERLU KLIK APAPUN!** 🎉

---

## 🎯 Contoh Skenario

### Scenario 1: First Time User (Browser Biasa)
```
1. Buka Show Manager → Banner orange muncul
2. Klik "Aktifkan Audio" → Banner hilang
3. Set schedule jam 19:00
4. Jam 19:00 → Audio + lampu auto-play ✅
5. Besok set schedule jam 10:00 → Audio + lampu auto-play (tanpa klik) ✅
```

### Scenario 2: Power User (Pakai .bat)
```
1. Double-click START_SHOW_MANAGER.bat
2. Chrome otomatis buka fullscreen
3. Set schedule jam 19:00
4. Jam 19:00 → Audio + lampu auto-play ✅
5. Tidak ada banner, tidak ada klik, 100% otomatis ✅
```

---

## 🏢 Untuk Production / Client

### Option A: Desktop Shortcut
Buat shortcut di desktop yang launch Chrome dengan autoplay:
1. Copy file `START_SHOW_MANAGER.bat` ke Desktop
2. Rename jadi: **"Air Mancur Controller"**
3. Ganti icon (klik kanan → Properties → Change Icon)
4. Client tinggal **double-click icon** → Langsung jalan

### Option B: Auto-Startup (Windows)
Biar otomatis jalan pas komputer nyala:
1. Press `Win + R`
2. Ketik: `shell:startup`
3. Copy `START_SHOW_MANAGER.bat` ke folder yang muncul
4. **SELESAI!** Komputer nyala → Aplikasi auto-launch

### Option C: VPS Deployment
Deploy ke VPS dengan HTTPS:
1. Client buka URL: `https://airmancur.com`
2. Klik "Aktifkan Audio" **sekali saja**
3. Permission tersimpan selamanya
4. Semua schedule auto-play tanpa klik lagi

---

## ❓ Troubleshooting

### Q: Banner "Aktifkan Audio" tidak muncul?
**A:** Berarti audio auto-play sudah aktif! Coba set schedule dan test.

### Q: Lampu nyala tapi audio tidak?
**A:** 
- Cek apakah kamu sudah klik "Aktifkan Audio"
- Atau pakai `START_SHOW_MANAGER.bat` untuk bypass
- Cek volume Windows tidak mute

### Q: Setelah restart komputer, perlu klik lagi?
**A:** **TIDAK!** Permission tersimpan di browser. Kecuali:
- Kamu clear browser data
- Kamu ganti browser
- Kamu ganti komputer

### Q: Mau reset permission (test ulang banner)?
**A:** Buka Console (F12) → ketik:
```javascript
localStorage.removeItem('audioAutoplayEnabled')
```
Refresh page → Banner muncul lagi

---

## 🎓 Kesimpulan

### Dulu (Sebelum Update):
- ❌ Browser policy berubah
- ❌ Autoplay tiba-tiba blocked
- ❌ Bingung kenapa ga jalan

### Sekarang (Setelah Update):
- ✅ Enable Audio button → Klik 1x, aktif selamanya
- ✅ START_SHOW_MANAGER.bat → 100% otomatis, no click needed
- ✅ Custom RGB effects work dengan decoder/channel
- ✅ Schedule auto-play → Audio + lampu synchronized
- ✅ Perfect untuk production deployment

---

## 📞 Support

Kalau masih ada masalah:
1. Cek Console log (F12) untuk error details
2. Test pakai `START_SHOW_MANAGER.bat` dulu
3. Pastikan ESP32 IP address benar: `192.168.43.161`

**PT. Istana Mulia Teknologi**  
🎵 Happy Fountain Shows! 💦✨
