═══════════════════════════════════════════════════════
  AIR MANCUR SMART CONTROLLER - USER GUIDE
═══════════════════════════════════════════════════════

PERSYARATAN SYSTEM:
- Windows 7/8/10/11
- PHP 8.1 atau lebih baru
- Composer (PHP package manager)
- Node.js (JavaScript runtime)
- MySQL/MariaDB database

═══════════════════════════════════════════════════════

INSTALASI (PERTAMA KALI):

1. Pastikan PHP, Composer, dan Node.js sudah terinstall
   
2. Setup database MySQL:
   - Buat database baru (misal: air_mancur)
   - Edit file .env:
     DB_DATABASE=air_mancur
     DB_USERNAME=root
     DB_PASSWORD=(password database Anda)

3. Jalankan installer:
   → Double-click: INSTALL.bat
   → Tunggu hingga selesai (5-10 menit)
   → Jika sukses, akan muncul pesan "INSTALASI BERHASIL!"

═══════════════════════════════════════════════════════

CARA MENJALANKAN:

1. Double-click: START_SERVER.bat
   
2. Buka browser dan akses:
   → http://localhost:8000
   
3. Login dengan akun default:
   Email: admin@example.com
   Password: password
   
   PENTING: Ganti password setelah login pertama!

═══════════════════════════════════════════════════════

CARA STOP SERVER:

Opsi 1: Tutup window server (X pada pojok kanan atas)
Opsi 2: Tekan Ctrl+C di window server
Opsi 3: Double-click: STOP_SERVER.bat

═══════════════════════════════════════════════════════

UPDATE SOFTWARE:

Jika ada update/versi baru:

1. Backup database (export dari phpMyAdmin)
2. Copy file update ke folder project
3. Double-click: UPDATE.bat
4. Tunggu hingga selesai
5. Restart server: START_SERVER.bat

═══════════════════════════════════════════════════════

AUTO-START SAAT WINDOWS BOOT:

Jika ingin server otomatis jalan saat PC dinyalakan:

1. Double-click: install_startup.bat
2. Server akan otomatis running setiap Windows start

Untuk disable auto-start:
- Buka Task Manager (Ctrl+Shift+Esc)
- Tab "Startup"
- Disable "AirMancurScheduler"

═══════════════════════════════════════════════════════

TROUBLESHOOTING:

Problem: Server tidak jalan
Solution: 
→ Cek apakah PHP, Composer, Node.js sudah terinstall
→ Jalankan ulang INSTALL.bat
→ Cek file .env (pastikan database config benar)

Problem: Lupa password
Solution:
→ Hubungi administrator atau developer

Problem: Halaman error 500
Solution:
→ Jalankan UPDATE.bat untuk clear cache

Problem: ESP32 tidak connect
Solution:
→ Cek IP address ESP32 di file .env
→ Pastikan ESP32 dan PC dalam jaringan yang sama
→ Test ping: ping 192.168.1.100 (sesuaikan IP ESP32)

═══════════════════════════════════════════════════════

FITUR UTAMA:

1. Manual Control
   - Kontrol LED RGB (warna & brightness)
   - Kontrol pompa air (speed 0-100%)
   - 9 effect preset (Rainbow, Strobe, dll)

2. Show Manager
   - Buat choreography air mancur
   - Simpan & play show
   - Duplicate & edit show

3. Choreography Editor
   - Timeline editor (drag & drop)
   - Keyframe system
   - Music sync (upload MP3)

4. Scheduling
   - Jadwalkan show otomatis
   - Recurring schedule (harian/mingguan)
   - Auto-play berdasarkan waktu

═══════════════════════════════════════════════════════

KONTAK SUPPORT:

Developer: [Nama Anda]
Email: [your-email@example.com]
Phone/WhatsApp: [08123456789]

GitHub: [github.com/username/repo]
Website: [your-website.com]

═══════════════════════════════════════════════════════

VERSION HISTORY:

v1.0.0 (2026-01-XX)
- Initial release
- Manual control LED + Pump
- Show manager
- Choreography editor
- Scheduling system

═══════════════════════════════════════════════════════

LICENSE:

[Pilih lisensi: MIT, Commercial, atau Custom]

Copyright (c) 2026 [Nama Anda]
All rights reserved.

═══════════════════════════════════════════════════════
