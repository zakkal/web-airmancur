# 🧪 Test Audio Auto-Play - Quick Guide

## 🎯 Test Scenario 1: Enable Audio Button

### Steps:
1. Buka browser baru (Incognito/Private mode)
2. Navigate ke: `http://localhost:8000/show-manager`
3. ✅ **EXPECTED:** Banner orange muncul dengan tombol "Aktifkan Audio"
4. Klik tombol **"Aktifkan Audio"**
5. ✅ **EXPECTED:** Banner hilang dengan animasi smooth
6. ✅ **EXPECTED:** Notifikasi hijau: "Audio auto-play ENABLED!"
7. Refresh page
8. ✅ **EXPECTED:** Banner **TIDAK** muncul lagi (permission tersimpan)

---

## 🚀 Test Scenario 2: Schedule Auto-Play

### Preparation:
1. Pastikan sudah klik "Aktifkan Audio" (atau pakai START_SHOW_MANAGER.bat)
2. Buat show di Choreography Editor dengan:
   - Upload audio (misal: 30 detik)
   - Tambah custom RGB effect (dari Channel Config)
   - Pilih Decoder 1, Channel 1
   - Save show

### Test Steps:
1. Klik **"Schedule"** di show card
2. Set waktu **2 menit dari sekarang**
3. Klik **"✓ Jadwalkan"**
4. Tunggu countdown...
5. ✅ **EXPECTED (saat waktu tiba):**
   - 🎵 Audio otomatis play (tanpa popup, tanpa klik)
   - 💡 Lampu channel 1 nyala sesuai RGB yang dipilih
   - ✅ Synchronized perfectly

### What to Check:
- [ ] Audio play tanpa klik
- [ ] Lampu nyala di channel yang benar
- [ ] RGB color sesuai effect custom
- [ ] Speed & brightness sesuai setting
- [ ] Tidak ada popup "Klik untuk enable"

---

## 🔥 Test Scenario 3: START_SHOW_MANAGER.bat

### Steps:
1. Tutup semua Chrome
2. Double-click `START_SHOW_MANAGER.bat`
3. ✅ **EXPECTED:** Chrome launch dalam kiosk mode
4. ✅ **EXPECTED:** Show Manager langsung terbuka
5. ✅ **EXPECTED:** Banner orange **TIDAK** muncul (autoplay sudah enabled by flag)
6. Set schedule 1 menit dari sekarang
7. ✅ **EXPECTED:** Audio + lampu auto-play tanpa klik apapun

---

## 📊 Expected Results Summary

| Scenario | Enable Audio Button | Audio Auto-Play Works | Lampu Works | Banner Hilang Selamanya |
|----------|---------------------|----------------------|-------------|------------------------|
| **Browser Biasa (First Time)** | ✅ Muncul | ⚠️ Perlu klik 1x | ✅ Ya | ✅ Ya (after click) |
| **Browser Biasa (After Click)** | ❌ Tidak muncul | ✅ Ya | ✅ Ya | ✅ Ya |
| **START_SHOW_MANAGER.bat** | ❌ Tidak muncul | ✅ Ya | ✅ Ya | ✅ Ya |

---

## 🐛 Common Issues & Solutions

### Issue 1: Banner tidak muncul sama sekali
**Debug:**
```javascript
// Buka Console (F12) dan ketik:
localStorage.getItem('audioAutoplayEnabled')
// Jika 'true' → Permission sudah ada
// Jika null → Banner harusnya muncul
```

**Fix:**
```javascript
// Reset permission untuk test:
localStorage.removeItem('audioAutoplayEnabled')
location.reload()
```

### Issue 2: Audio tidak play meskipun sudah klik
**Debug:**
```javascript
// Cek console untuk error:
// [Audio] ❌ Failed to enable audio: ...
```

**Fix:**
1. Coba refresh page
2. Klik "Aktifkan Audio" lagi
3. Atau pakai START_SHOW_MANAGER.bat

### Issue 3: Lampu nyala tapi audio tidak
**This is OK!** Browser mungkin masih block audio, tapi:
- ✅ Lampu tetap synchronized
- ✅ Schedule tetap auto-trigger
- ✅ Manual play tetap works

**Permanent fix:** Pakai `START_SHOW_MANAGER.bat`

---

## ✅ Test Checklist

Centang setelah test berhasil:

### Basic Tests:
- [ ] Banner "Aktifkan Audio" muncul saat first time
- [ ] Banner hilang setelah klik "Aktifkan Audio"
- [ ] Banner tidak muncul lagi setelah refresh
- [ ] Notifikasi success muncul setelah enable

### Schedule Tests:
- [ ] Schedule bisa dibuat (set waktu future)
- [ ] Countdown muncul saat schedule mendekati waktu
- [ ] Audio otomatis play tanpa popup
- [ ] Lampu nyala di channel yang benar
- [ ] RGB color sesuai custom effect

### Advanced Tests:
- [ ] Multiple schedules bisa diset
- [ ] Schedule auto-play berurutan
- [ ] Cancel schedule works
- [ ] Custom effects + decoder/channel works
- [ ] Speed & brightness controls work

### BAT File Tests:
- [ ] START_SHOW_MANAGER.bat launch Chrome kiosk mode
- [ ] Audio auto-play tanpa banner sama sekali
- [ ] Schedule works perfectly tanpa intervensi

---

## 🎓 Success Criteria

✅ **PASS jika:**
1. Banner muncul **hanya sekali** saat first time
2. Setelah klik, audio auto-play **selamanya**
3. Schedule auto-trigger **audio + lampu** tanpa klik
4. START_SHOW_MANAGER.bat works **100% otomatis**

❌ **FAIL jika:**
1. Banner muncul **setiap kali** refresh
2. Audio tidak play **meskipun sudah klik**
3. Schedule tidak auto-trigger
4. Lampu tidak nyala di channel yang benar

---

## 📞 Report Issues

Jika test gagal, kirim info:
1. Which scenario failed?
2. Console error messages (F12 → Console)
3. Browser version (Chrome/Firefox)
4. Screenshot banner/error

**Good luck testing!** 🚀
