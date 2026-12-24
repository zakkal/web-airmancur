# 🚀 QUICK REFERENCE GUIDE

Panduan cepat untuk mengoperasikan sistem MONAS water fountain.

---

## 📋 SHOW OVERVIEW

| Show | Lagu | Durasi | Style | Tombol |
|------|------|--------|-------|--------|
| **Show 1** | TANAH AIRKU | 2:59 | Lembut & Elegan | Hijau |
| **Show 2** | BUNGONG JEUMPA | 3:03 | Dinamis & Cepat | Biru |
| **Show 3** | RASA SAYANGE | 2:34 | Super Cepat | Ungu |
| **Show 4** | ANGING MAMIRI | 2:45 | Original Design | Orange |

---

## 🎮 CARA MENGGUNAKAN

### Via Web Interface:

1. **Buka Browser**
   ```
   http://192.168.43.51
   ```
   (Ganti dengan IP ESP32 yang sebenarnya)

2. **Tekan Tombol Show**
   - Show 1: Tombol hijau
   - Show 2: Tombol biru
   - Show 3: Tombol ungu
   - Show 4: Tombol orange

3. **Stop Show**
   - Tekan tombol merah "OFF SEMUA"
   - Semua pompa dan lagu akan berhenti

4. **Auto-Sequence (3 Shows Berurutan)**
   - Tekan tombol ungu "START AUTO SEQUENCE"
   - Show 1 → 5s pause → Show 2 → 5s pause → Show 3

### Via ESP32 Fisik:

1. **Tekan Tombol di ESP32**
   - 1x tekan = Start Show 1
   - Tekan lagi = Stop

---

## 🔧 TROUBLESHOOTING

### Problem: Lagu berhenti tapi pompa masih jalan

**Solution:** ✅ SUDAH DIPERBAIKI!
- Sistem sekarang otomatis stop ESP32 kalau audio berhenti
- Tidak akan desync lagi

**Kalau masih terjadi:**
1. Refresh browser (Ctrl+F5)
2. Tekan F12, cek console untuk error
3. Pastikan file audio ada di folder `public/audio/`

### Problem: Tidak bisa connect ke ESP32

**Check:**
1. Pastikan ESP32 menyala (LED status ON)
2. Cek IP ESP32 via Serial Monitor:
   - Connect USB ke computer
   - Buka Arduino IDE → Tools → Serial Monitor (115200 baud)
   - Reboot ESP32
   - Lihat IP address yang muncul

3. Update IP di Laravel:
   ```
   Edit file: .env
   ESP32_IP=192.168.x.x  (IP yang muncul di Serial Monitor)
   ```

4. Restart router kalau perlu

### Problem: Audio tidak keluar

**Check:**
1. Volume di web interface (harus > 0)
2. File audio ada di `public/audio/`:
   - TANAH AIRKU.m4a
   - BUNGONG JEUMPA.mp3
   - RASA SAYANGE.mp3
   - ANGING MAMIRI.mp3

3. Browser console (F12) ada error?

4. Coba browser lain (Chrome recommended)

### Problem: Choreography tidak sesuai musik

**Check:**
1. Durasi audio file benar?
   - Show 1: 3:11 (191s)
   - Show 2: 3:09 (189s)  
   - Show 3: 2:45 (165s)
   - Show 4: 2:58 (178s)

2. Audio file yang dipakai sesuai?

---

## 📊 MONITORING

### Browser Console (F12):

**Normal Playback:**
```
✅ Audio error handlers installed
▶️ Show 1 audio playing at 0.0s
🔄 Sync monitor started for Show 1 (191s)
⏱️ Show 1 @ 10.0s / 191s
⏱️ Show 1 @ 20.0s / 191s
...
✅ Show 1 audio finished naturally
⏹️ Show stopped directly
```

**Ada Masalah:**
```
❌ Show 1 audio play failed: NotSupportedError
⚠️ Show 1 paused unexpectedly at 25.3s
❌ DESYNC DETECTED: Audio paused but ESP32 may still be running
```

### ESP32 Serial Monitor (115200 baud):

**Normal:**
```
✅ WiFi OK!
📍 IP: 192.168.43.51
✅ Web ready!
🚀 READY!
```

**Show Running:**
```
🎬 SHOW 1 START
Duration: 179 seconds (2:59)
Total Steps: 93
✅ DMX enabled
🎵 Playing track 1
📍 Step 10/93 (5.0s)
📍 Step 20/93 (10.0s)
...
🎉 Show 1 complete! (179.0s)
```

---

## 🎯 SHOW HIGHLIGHTS

### Show 1: TANAH AIRKU
```
Momen Penting:
01:38 → Full blast semua decoder
01:49 → Swing effect (CH15,16)
01:55 → EPIC FULL BLAST!
02:59 → Ending
```

### Show 2: BUNGONG JEUMPA
```
Momen Penting:
00:03 → Running cepat 100ms
02:30 → Dynamic ending section
03:00 → Extended finale 3 detik
03:03 → Ending
```

### Show 3: RASA SAYANGE
```
Momen Penting:
00:03 → Super fast running 50ms!
00:24 → Jump running "nembak" 80ms
00:40 → Looping mulai
01:36 → Fast running all decoders
02:14 → Original ending
```

### Show 4: ANGING MAMIRI
```
Momen Penting:
00:00 → Silent intro 14 detik
00:14 → Choreography mulai
02:45 → Choreography selesai (audio lanjut sampai 02:58)
```

---

## 🔊 VOLUME CONTROL

### Via Web:
- Tombol **-** : Volume turun
- Tombol **+** : Volume naik
- Range: 0 - 30

### Via Serial Monitor:
```
Endpoints:
http://192.168.43.51/vol+  (volume naik)
http://192.168.43.51/vol-  (volume turun)
```

---

## 📡 HTTP ENDPOINTS

### ESP32 Web API:

```
http://192.168.43.51/start1   → Start Show 1
http://192.168.43.51/start2   → Start Show 2
http://192.168.43.51/start3   → Start Show 3
http://192.168.43.51/start4   → Start Show 4
http://192.168.43.51/stop     → Stop semua
http://192.168.43.51/status   → Get status JSON
http://192.168.43.51/vol+     → Volume naik
http://192.168.43.51/vol-     → Volume turun
```

### Status Response (JSON):
```json
{
  "playing": true,
  "show": 1,
  "step": 45,
  "totalSteps": 93,
  "time": "1:30",
  "progress": 50
}
```

---

## 🛠️ MAINTENANCE

### Restart ESP32:
1. Tekan tombol RESET di ESP32, atau
2. Cabut-colok power

### Update Choreography:
1. Edit file `.h` di Arduino:
   - `show1_data.h`
   - `show2_data.h`
   - `show3_data.h`
   - `show4_data.h`

2. Upload ke ESP32:
   - Open Arduino IDE
   - Load `standalone_11DECODER_16CH.ino`
   - Click Upload

### Backup:
Folder backup otomatis dibuat setiap kali generate:
```
backup_show1_data_YYYYMMDD_HHMMSS.h
backup_show2_data_YYYYMMDD_HHMMSS.h
backup_show3_data_YYYYMMDD_HHMMSS.h
backup_show4_data_YYYYMMDD_HHMMSS.h
```

---

## ⚡ QUICK FIXES

### Reset Semua:
```
1. Tekan "OFF SEMUA" di web
2. Restart ESP32 (tombol RESET)
3. Restart browser
4. Refresh page (Ctrl+F5)
```

### Emergency Stop:
```
1. Tekan tombol fisik di ESP32, atau
2. Cabut power ESP32, atau
3. Tekan "OFF SEMUA" di web
```

### Audio Desync:
```
✅ Sudah otomatis fixed!
Sistem sekarang monitor audio setiap 2 detik
Kalau audio stop → ESP32 stop otomatis
```

---

## 📞 TECHNICAL SPECS

### Hardware:
- **Decoders:** 11 (D1-D11)
- **Channels per Decoder:** 16
- **Total DMX Channels:** 176
- **ESP32 Board:** DevKit V1
- **DMX TX Pin:** GPIO 16
- **DMX RX Pin:** GPIO 17

### WiFi:
- **SSID:** zakkal
- **Password:** zakkal0306
- **Mode:** Station (connect to router)
- **Fallback:** AP Mode @ 192.168.4.1

### Audio (Optional DFPlayer):
- **RX Pin:** GPIO 26
- **TX Pin:** GPIO 25
- **SD Card:** FAT32 format
- **Files:** 0001.mp3, 0002.mp3, 0003.mp3, 0004.mp3

---

## 📚 DOKUMENTASI LENGKAP

**Detail Teknis:**
- `ALL_SHOWS_FINAL_SUMMARY.md` - Summary lengkap semua show
- `AUDIO_SYNC_DIAGNOSIS.md` - Analisa masalah audio sync
- `AUDIO_SYNC_FIXED.md` - Solusi audio sync
- `SHOW3_CURRENT_ANALYSIS.md` - Detail Show 3

**Script Python:**
- `rebuild_show3_full.py` - Generate Show 3
- `redesign_show2_ending.py` - Generate Show 2 ending
- `extend_show2_to_303.py` - Extend Show 2 duration

---

## ✅ CHECKLIST HARIAN

### Sebelum Operasi:
- [ ] ESP32 menyala (LED status ON)
- [ ] WiFi connected (cek Serial Monitor)
- [ ] Web interface bisa dibuka
- [ ] Audio files ada di folder
- [ ] DMX decoders menyala

### Setelah Operasi:
- [ ] Stop semua show (OFF SEMUA)
- [ ] Check console untuk errors
- [ ] Simpan log kalau ada masalah

---

**Terakhir Update:** December 23, 2026
**Status:** ✅ READY
**Support:** Check documentation files untuk detail lengkap
