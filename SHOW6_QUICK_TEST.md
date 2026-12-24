# 🚀 QUICK TEST GUIDE - SHOW 6 (JANGER BALI)

**Show 6 sudah siap digunakan!** 🎉

---

## ⚡ CARA TEST (3 LANGKAH)

### 1. HARD REFRESH BROWSER
```
Tekan: Ctrl + Shift + F5
```
**PENTING:** Ini memastikan JavaScript terbaru dimuat!

---

### 2. BUKA CONSOLE (F12)
Periksa log ini muncul:
```
✅ MONAS Control Script Loaded Successfully!
✅ Show handlers registered for all 6 shows
✅ SIMPLE_AUTO_SEQUENCE.js loaded successfully
```

---

### 3. KLIK BUTTON SHOW 6
- **Button:** "JANGER BALI" (kuning/amber)
- **Duration:** 3:12
- **Expected:** Lagu JANGER BALI main + choreography jalan

---

## 🎯 TEST CHECKLIST

### ✅ Test Show 6 Individual
- [ ] Klik button "Show 6 - JANGER BALI"
- [ ] Lagu JANGER BALI main
- [ ] ESP32 choreography jalan
- [ ] Duration 3:12 (192 detik)
- [ ] Console log: `✅ Show 6 started directly`

### ✅ Test Auto-Sequence
- [ ] Klik button "START AUTO SEQUENCE"
- [ ] Urutan: Show 1 → 2 → 3 → 4 → 5 → 6
- [ ] Pause 3 detik antar show
- [ ] Show 6 (JANGER BALI) main sebagai show terakhir
- [ ] Setelah Show 6 selesai: "Sequence Complete!"

### ✅ Test Stop Button
- [ ] Saat Show 6 sedang main, klik "OFF SEMUA"
- [ ] Lagu langsung berhenti
- [ ] ESP32 choreography stop
- [ ] Console log: `🛑 Stopping ALL audio FORCEFULLY...`

---

## 🔍 DEBUG CONSOLE

### Jika Show 6 Tidak Main Audio
Periksa Console error:
```javascript
❌ Show 6 audio play failed: ...
```

**Solusi:**
1. Periksa file: `public/audio/JANGER BALI.mp3` ada
2. Hard refresh lagi (Ctrl+Shift+F5)
3. Cek browser autoplay policy (klik sekali dulu di halaman)

---

### Jika Show 6 Audio Barengan dengan Show Lain
Periksa Console:
```javascript
❌ MULTIPLE AUDIO DETECTED! Playing: Show X, Show 6
🛑 FORCE STOPPING ALL EXCEPT LAST ONE...
```

**Sudah ada proteksi otomatis:**
- Audio duplicate monitor (checks every 500ms)
- Force stop semua kecuali yang terakhir

**Manual fix:**
1. Klik "OFF SEMUA"
2. Hard refresh (Ctrl+Shift+F5)
3. Test lagi

---

## 📊 WHAT'S WORKING NOW

| Show | Song | Duration | Status |
|------|------|----------|--------|
| Show 1 | TANAH AIRKU | 3:11 | ✅ Working |
| Show 2 | BUNGONG JEUMPA | 3:09 | ✅ Working |
| Show 3 | RASA SAYANGE | 2:45 | ✅ Working |
| Show 4 | ANGING MAMIRI | 2:58 | ✅ Working |
| Show 5 | KERONCONG KEMAYORAN | 2:49 | ✅ Working |
| Show 6 | JANGER BALI | 3:12 | ✅ **NEW!** |

---

## 🎵 SHOW 6 DETAILS

```javascript
// Show 6 Configuration
{
    name: 'Show 6',
    song: 'JANGER BALI',
    duration: 192000, // 3:12 (192 seconds)
    audio: 'show6Audio',
    esp32: '/start6',
    file: 'public/audio/JANGER BALI.mp3'
}
```

---

## 🚨 TROUBLESHOOTING

### Problem 1: Button Show 6 Tidak Ada
**Solution:** Hard refresh (Ctrl+Shift+F5)

### Problem 2: Lagu Tidak Main
**Solution:** 
1. Periksa `public/audio/JANGER BALI.mp3` ada
2. Hard refresh
3. Klik sekali di halaman (unlock autoplay)

### Problem 3: Choreography Tidak Jalan
**Solution:**
1. Periksa ESP32 IP: `192.168.43.51`
2. Test endpoint: `http://192.168.43.51/start6`
3. Periksa `show6_data.h` sudah diupload ke ESP32

### Problem 4: Audio Duplicate (2 lagu barengan)
**Solution:**
1. Klik "OFF SEMUA"
2. Hard refresh
3. **Proteksi otomatis seharusnya prevent ini**

---

## ✅ JIKA SEMUA LANCAR

Kalau Show 6 sudah jalan dengan baik:
- Lagu JANGER BALI main
- Choreography sinkron
- Auto-sequence include Show 6
- Stop button works

**🎉 Show 6 integration SUKSES!**

---

## 📸 SCREENSHOT LOG (Expected)

Saat klik Show 6, Console harus tampil:
```
✅ Show 6 started directly
🎵 Show 6 event received
🛑 Stopping ALL audio FORCEFULLY...
✅ All audio stopped and RESET
▶️ Show 6 audio playing at 0.0s
🔄 Sync monitor started for Show 6 (192s)
⏱️ Show 6 @ 10.0s / 192s
⏱️ Show 6 @ 20.0s / 192s
...
```

---

**READY TO TEST!** 🚀

Silakan test dan report hasilnya! 😊
