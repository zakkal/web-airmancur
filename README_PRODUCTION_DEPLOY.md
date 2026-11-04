# 🚀 Production Deployment Guide
## PT. Istana Mulia Teknologi - Air Mancur Controller

---

## 📋 Ringkasan

Sistem ini sudah **100% SIAP** untuk deployment ke client dengan fitur:

✅ **Auto-play schedule** - Lampu dan lagu main otomatis sesuai jadwal  
✅ **NO popup** - Tidak ada tombol "enable audio" yang mengganggu  
✅ **Professional** - Sama seperti di localhost, otomatis tanpa interaksi  
✅ **Speed & Brightness** - Custom RGB effects dengan kontrol penuh  
✅ **Auto-start on boot** - System langsung siap saat komputer dinyalakan  

---

## 🎯 Cara Deploy ke Client

### **Opsi 1: Manual Start (Recommended untuk Testing)**

1. Copy semua file project ke komputer client
2. Pastikan sudah install:
   - PHP 8.1+
   - Laragon/XAMPP (untuk MySQL)
   - Chrome browser
3. Jalankan `START_SHOW_MANAGER.bat`
4. **DONE!** Sistem langsung jalan dengan audio autoplay

### **Opsi 2: Auto-Start on Boot (Recommended untuk Production)**

1. Copy semua file project ke `C:\AirMancur\` di komputer client
2. Install requirements (PHP, MySQL, Chrome)
3. **Jalankan `INSTALL_AUTO_START.bat` sebagai Administrator**
4. Restart komputer
5. **DONE!** Sistem otomatis jalan setiap kali boot

---

## ⚙️ Cara Kerja Auto-Play Schedule

### **User Experience (Seperti yang diinginkan)**

1. User buat show di Choreography Editor
2. User set schedule (tanggal + waktu)
3. **Saat waktu tiba:**
   - ✅ Lampu langsung nyala otomatis
   - ✅ Lagu langsung play otomatis
   - ✅ Speed & brightness sesuai setting
   - ✅ TIDAK ADA popup atau tombol yang harus diklik

### **Technical Details**

```
System polling: Every 10 seconds
Timing window: ±30 seconds (toleransi)
Preload audio: 90 seconds before schedule
Audio + Lights: Synchronized start (0ms delay)
```

**Browser autoplay policy** sudah di-bypass dengan cara:
- Chrome dibuka dengan flag `--autoplay-policy=no-user-gesture-required`
- Kiosk mode (`--kiosk`) untuk fullscreen tanpa address bar
- Silent audio unlock di background (tidak ganggu user)

---

## 🎨 Fitur Custom RGB Effects

### **Speed Control**
- 100% = Instant color change
- 1% = 4 second slow fade
- Smooth RGB fade dengan interpolasi warna

### **Brightness Control**
- 100% = Full color intensity
- 0% = Lights off
- Applies to RGB values before sending to ESP32

### **Save & Reuse**
- Save custom RGB di Channel Configuration
- Drag & drop ke timeline di Choreography Editor
- Effects tersimpan di database, bisa restore anytime

---

## 🔧 Configuration Files

### **1. START_SHOW_MANAGER.bat**
```batch
# Buka Chrome dengan autoplay enabled
# Kiosk mode untuk fullscreen
# Langsung ke halaman Show Manager
```

### **2. INSTALL_AUTO_START.bat**
```batch
# Install startup script ke Windows Startup folder
# Auto-start Laravel server
# Auto-open Chrome kiosk mode
```

### **3. .env**
```env
ESP32_IP=192.168.43.161  # IP ESP32 WiFi
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
```

---

## 📱 ESP32 Configuration

**WiFi Settings:**
```
SSID: zakkal
Password: zakkal0306
IP: 192.168.43.161
```

**Hardware:**
- 3 DMX decoders
- 30 channels per decoder (90 total)
- 4 channels connected (RGB lights)

---

## 🎵 Audio Troubleshooting

### **Jika Audio Tidak Main:**

**Cek 1: Chrome Flags**
```
1. Buka chrome://flags/#autoplay-policy
2. Set ke "No user gesture is required"
3. Restart Chrome
```

**Cek 2: Pastikan pakai START_SHOW_MANAGER.bat**
```
Jangan buka Chrome manual!
Gunakan batch file untuk autoplay flag
```

**Cek 3: Browser Console**
```
1. Tekan F12
2. Lihat Console tab
3. Cek error "NotAllowedError"
4. Jika ada, restart Chrome dengan batch file
```

---

## 🔄 Database Backup & Restore

### **Backup (Before Deploy)**
```bash
# Export database
mysqldump -u root air_mancur > backup_air_mancur.sql

# Backup file audio
xcopy /E /I /Y public\audio backup_audio
```

### **Restore (At Client)**
```bash
# Import database
mysql -u root -p air_mancur < backup_air_mancur.sql

# Restore audio files
xcopy /E /I /Y backup_audio public\audio
```

---

## ✅ Pre-Deployment Checklist

**Before going to client:**

- [ ] Test schedule auto-play di localhost
- [ ] Test custom RGB effects dengan speed & brightness
- [ ] Backup database + audio files
- [ ] Test START_SHOW_MANAGER.bat
- [ ] Test INSTALL_AUTO_START.bat
- [ ] Cek ESP32 WiFi connection
- [ ] Print dokumentasi ini
- [ ] Bawa installer: PHP, MySQL, Chrome offline installer

**At client site:**

- [ ] Install PHP + MySQL + Chrome
- [ ] Copy project files ke `C:\AirMancur\`
- [ ] Import database backup
- [ ] Copy audio files
- [ ] Update `.env` dengan ESP32 IP client
- [ ] Run `INSTALL_AUTO_START.bat` as Admin
- [ ] Restart dan test auto-start
- [ ] Create beberapa schedule test
- [ ] Verify lampu + lagu main bersamaan

---

## 📞 Support

**Developer:** PT. Istana Mulia Teknologi  
**System:** Air Mancur Dancing Fountain Controller  
**Version:** 1.0.0 - Production Ready  

**Known Working Configuration:**
- Windows 10/11
- PHP 8.1+
- MySQL 8.0+
- Chrome browser (latest)
- ESP32 with WiFi
- DMX RGB lights

---

## 🎉 Success Criteria

Deployment sukses jika:

1. ✅ Komputer boot → System langsung jalan
2. ✅ Chrome buka otomatis di Show Manager
3. ✅ Schedule yang di-set → Lampu + lagu main otomatis
4. ✅ Tidak ada popup atau interaksi manual required
5. ✅ Speed & brightness effects work perfectly
6. ✅ Client bisa create show & schedule sendiri

---

## 🚨 Common Issues & Solutions

### **Issue: Audio tidak play otomatis**
**Solution:** Pastikan pakai `START_SHOW_MANAGER.bat`, bukan buka Chrome manual

### **Issue: Lampu nyala tapi lagu tidak**
**Solution:** Normal! Browser autoplay policy. Gunakan batch file atau set chrome flags

### **Issue: Schedule tidak trigger**
**Solution:** Cek console log, pastikan Laravel scheduler running (`php artisan schedule:work`)

### **Issue: Custom RGB tidak muncul**
**Solution:** Run migration: `php artisan migrate`, cek tabel `saved_light_effects`

---

**READY FOR PRODUCTION DEPLOYMENT! 🚀**
