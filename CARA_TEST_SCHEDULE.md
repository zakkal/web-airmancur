# 🚀 CARA TEST SCHEDULE AUTO-PLAY

## LANGKAH 1: Cek ESP32 Nyala

1. Buka file `TEST_ESP32_CONNECTION.html` di browser
2. Klik tombol **"1. Test Connection"**
3. Lihat hasilnya:
   - ✅ **HIJAU "Online"** = ESP32 OK, lanjut langkah 2
   - ❌ **MERAH "Offline"** = ESP32 bermasalah:
     - Check ESP32 nyala?
     - Check WiFi "zakkal" tersambung?
     - Check IP = 192.168.43.161?

4. Test lampu manual:
   - Klik **"2. Test Rainbow Effect"** → Lampu harus rainbow
   - Klik **"3. Test Red Color"** → Lampu harus merah
   - Klik **"STOP All"** → Lampu mati

Jika lampu tidak nyala → ESP32 bermasalah, tidak bisa lanjut!

---

## LANGKAH 2: Test Schedule Auto-Play

### A. Buat Schedule Baru

1. Buka `http://localhost:8000/show-manager` di Chrome
2. Cari show yang mau di-schedule
3. Klik tombol **"Schedule"** (ikon kalender hijau)
4. Modal muncul:
   - **Tanggal:** Hari ini
   - **Waktu:** 2 menit dari sekarang (contoh: kalau sekarang 14:30, set 14:32)
5. Klik **"✓ Jadwalkan"**
6. Modal tutup → Schedule tersimpan!

**PENTING:** 
- Modal harus tutup <1 detik (cepat!)
- Jika lama (>5 detik) → Ada masalah database/Livewire

### B. Tunggu Auto-Play

1. **JANGAN REFRESH PAGE!** Biarkan page terbuka
2. **Buka Console:** Tekan F12 → Tab "Console"
3. Tunggu sampai countdown notification muncul (biasanya 30 detik sebelum waktu)
4. Lihat console log:
   ```
   [Schedule Auto-Play] ⏰ "Show Saya" in 45s
   [Schedule Auto-Play] ⏰ WAITING 45s before playing "Show Saya"
   ```
5. Saat waktu tiba:
   ```
   [Schedule Auto-Play] 🎬 EXACT TIME! Playing "Show Saya"
   [💡 LIGHTS] Playing 12 keyframes on ESP32: 192.168.43.161
   [💡 LIGHTS] ✅ All 12 commands scheduled successfully!
   [🎵 AUDIO] ✅ Playing successfully!
   ```
6. **LAMPU HARUS NYALA!** 💡

---

## LANGKAH 3: Check Hasil

### ✅ SUKSES jika:
- [ ] Modal schedule tutup cepat (<1 detik)
- [ ] Countdown notification muncul
- [ ] Console log shows "[💡 LIGHTS] ✅ All commands scheduled"
- [ ] Lampu nyala sesuai choreography
- [ ] Audio nyala (or warning audio blocked = OK!)
- [ ] No error merah di console

### ❌ GAGAL jika:
- [ ] Modal schedule lama banget (>5 detik)
- [ ] Countdown tidak muncul
- [ ] Console log error merah banyak
- [ ] Lampu tidak nyala sama sekali
- [ ] ESP32 offline di TEST_ESP32_CONNECTION.html

---

## TROUBLESHOOTING CEPAT

### Problem: "Modal lama banget"
**Fix:** 
```
1. Check MySQL running di Laragon?
2. Restart Laragon
3. Test lagi
```

### Problem: "Countdown muncul tapi lampu ga nyala"
**Fix:**
```
1. Test ESP32 dengan TEST_ESP32_CONNECTION.html
2. Jika offline → Check ESP32 WiFi
3. Jika online tapi lampu ga nyala → Screenshot console log
```

### Problem: "Audio ga nyala tapi lampu nyala"
**Answer:** INI NORMAL! Browser blocking audio autoplay.

**Optional Fix:**
```
1. Use START_SHOW_MANAGER.bat (sudah disable audio policy)
2. Or: Biarkan saja, lampu tetap jalan
```

### Problem: "Console log error: Failed to fetch"
**Fix:**
```
1. Run: QUICK_FIX_CHROME.bat
2. Restart Chrome
3. Test lagi
```

---

## CONSOLE LOG CHEAT SHEET

### ✅ LOG YANG BENAR:
```
[Schedule Auto-Play] ✅ ENABLED - Bulletproof v2
[Schedule Auto-Play] 💡 Lights and audio are INDEPENDENT
[Schedule Auto-Play] ⏰ "Show Saya" in 30s
[Schedule Auto-Play] 🎬 EXACT TIME! Playing "Show Saya"
[💡 LIGHTS] Playing 12 keyframes on ESP32: 192.168.43.161
[💡 LIGHTS] 0.0s - Effect 1, speed=50%, brightness=100%
[💡 LIGHTS] 2.5s - CUSTOM RGB Channel 1: RGB(255,0,0)
[💡 LIGHTS] ✅ All 12 commands scheduled successfully!
[🎵 AUDIO] ✅ Playing successfully!
```

### ⚠️ LOG DENGAN WARNING (MASIH OK):
```
[💡 LIGHTS] ✅ All commands scheduled successfully!
[🎵 AUDIO] ⚠️ Audio blocked by browser: NotAllowedError
[🎵 AUDIO] ℹ️ Use START_SHOW_MANAGER.bat for audio autoplay
[🎵 AUDIO] ✅ Lights are still playing perfectly!
```
**Artinya:** Lampu OK, audio blocked (normal!)

### ❌ LOG ERROR (ADA MASALAH):
```
[Schedule Auto-Play] ❌ ERROR: TypeError: Failed to fetch
```
**Fix:** Run QUICK_FIX_CHROME.bat

```
[💡 LIGHTS] Playing 12 keyframes on ESP32: 192.168.43.161
(no "✅ All commands scheduled" message)
```
**Fix:** Check ESP32 connection

---

## TEST SCENARIOS

### Scenario 1: Schedule 1 Show
```
1. Schedule show A untuk 2 menit lagi
2. Tunggu countdown
3. Lampu nyala → ✅ PASS
```

### Scenario 2: Schedule Multiple Shows
```
1. Schedule show A untuk 2 menit lagi
2. Schedule show B untuk 4 menit lagi
3. Schedule show C untuk 6 menit lagi
4. Tunggu... semua harus auto-play berurutan → ✅ PASS
```

### Scenario 3: Audio + Lights Sync
```
1. Schedule show dengan audio
2. Saat auto-play, check:
   - Audio start = Lights start (bersamaan)
   - Lights trigger sesuai waktu di lagu
3. Sync sempurna → ✅ PASS
```

---

## BANTUAN DEVELOPER

Jika masih bermasalah, kirim info berikut:

1. **Screenshot Console Log** (F12 → Console tab)
2. **Screenshot Network Tab** (F12 → Network tab)
3. **ESP32 Test Result** (dari TEST_ESP32_CONNECTION.html)
4. **Database Schedule:**
   ```sql
   SELECT id, show_id, scheduled_at, status, created_at 
   FROM show_schedules 
   ORDER BY scheduled_at DESC 
   LIMIT 5;
   ```
5. **Deskripsi masalah:** Kapan terjadi, apa yang dilakukan

---

## TIPS & TRICKS

### Tip 1: Monitoring Schedule
Buka page: `http://localhost:8000/show-manager`
Klik **"Lihat Jadwal"** → Lihat semua schedule aktif

### Tip 2: Cancel Schedule
Jika salah jadwal:
1. Buka modal "Lihat Jadwal"
2. Klik "❌ Cancel" di schedule yang mau dibatalkan
3. Done!

### Tip 3: Enable Audio Auto-Play
Jika mau audio auto-play:
1. Gunakan `START_SHOW_MANAGER.bat` untuk buka Chrome
2. Or: Chrome flags → `chrome://flags/#autoplay-policy` → "No user gesture required"

### Tip 4: Debug Mode
Untuk lihat lebih detail:
1. F12 → Console
2. Semua log schedule ada prefix `[Schedule Auto-Play]`
3. Semua log lights ada prefix `[💡 LIGHTS]`
4. Semua log audio ada prefix `[🎵 AUDIO]`

---

## KESIMPULAN

Schedule auto-play sekarang:
- ✅ **SIMPLE** to use
- ✅ **RELIABLE** - lights guaranteed
- ✅ **FAST** - no delays
- ✅ **BULLETPROOF** - handles errors

**Jika lampu nyala sesuai schedule = SUKSES!** 🎉

Audio itu BONUS, ga wajib. Yang penting lampu nyala otomatis.

---

**Need help?** Check:
- `SCHEDULE_AUTOPLAY_FIX.md` - Detailed docs
- `SUMMARY_FIXES.md` - Technical summary
- `TEST_ESP32_CONNECTION.html` - ESP32 tester

**Good luck!** 🚀
