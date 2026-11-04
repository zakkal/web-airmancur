# 🧪 CARA TEST CUSTOM EFFECTS - STEP BY STEP

**Updated**: October 28, 2026 21:45  
**Status**: SIAP DI-TEST

---

## ✅ YANG SUDAH DIPERBAIKI

### 1. **Show Detail Page** (`show-detail.blade.php`)
- Function `executeKeyframe()` sekarang detect custom RGB effects
- Check `is_custom` flag dan RGB data (`rgb_r`, `rgb_g`, `rgb_b`)
- Kirim RGB ke ESP32 API `/api/channel/color` untuk semua 4 channel

### 2. **Show Manager Schedule** (`show-manager.blade.php`)  
- Function `playLightKeyframes()` sekarang handle custom effects
- Detect `is_custom` flag dan RGB data
- Stop running effect lalu apply RGB ke semua channel

---

## 📊 DATA DI DATABASE

### Show ID 5:
- **Nama**: "Mighfar Suganda - Anti Hero"
- **Audio**: `1793164342_6ae18436a4bfe.mp3` (ada di `public/`)
- **Duration**: 216 detik (3 menit 36 detik)
- **Keyframes**: 2 custom effects

### Custom Effect #1 - Di detik ke-5:
```json
{
  "effect_id": "custom_2",
  "effect_name": "merah ",
  "is_custom": true,
  "rgb_r": 254,
  "rgb_g": 0,
  "rgb_b": 0
}
```

### Custom Effect #2 - Di detik ke-10:
```json
{
  "effect_id": "custom_1",
  "effect_name": "start",
  "is_custom": true,
  "rgb_r": 255,
  "rgb_g": 0,
  "rgb_b": 0
}
```

---

## 🧪 TEST #1: Manual Play dari Show Detail

### Langkah-langkah:

1. **Buka browser**, go to Show Manager  
   URL: `http://localhost/show-manager`

2. **Klik show "Anti Hero"** untuk masuk ke detail page

3. **Buka Browser Console** (tekan F12)

4. **Play audio** dengan klik tombol play di audio player

5. **Tunggu 5 detik** - Harusnya lampu merah nyala

6. **Tunggu 10 detik** - Harusnya lampu merah nyala lagi (RGB sedikit beda: 255 vs 254)

### Yang Harus Muncul di Console:

```
✅ Loaded 2 keyframes for synchronized playback:
  1. [0:05] Effect: merah  (ID custom_2)
  2. [0:10] Effect: start (ID custom_1)
✅ Audio sync system ready!
🎵 Klik PLAY pada audio player untuk trigger effects otomatis
Audio started - stopping all effects first
All effects stopped - ready to play
⏰ Time: 5s - Triggering keyframe #1
[0:05] Executing keyframe at 5000ms: {timestamp: 5000, type: 'effect', data: {...}}
→ CUSTOM RGB Effect "merah " - RGB(254, 0, 0)
  ✓ Stopped previous effect
  ✓ Channel 1 set to RGB(254,0,0)
  ✓ Channel 2 set to RGB(254,0,0)
  ✓ Channel 3 set to RGB(254,0,0)
  ✓ Channel 4 set to RGB(254,0,0)
⏰ Time: 10s - Triggering keyframe #2
[0:10] Executing keyframe at 10000ms: {timestamp: 10000, type: 'effect', data: {...}}
→ CUSTOM RGB Effect "start" - RGB(255, 0, 0)
  ✓ Stopped previous effect
  ✓ Channel 1 set to RGB(255,0,0)
  ✓ Channel 2 set to RGB(255,0,0)
  ✓ Channel 3 set to RGB(255,0,0)
  ✓ Channel 4 set to RGB(255,0,0)
```

### Jika Gagal:
- Cek apakah ESP32 online: `http://192.168.43.161`
- Cek console ada error CORS atau network error
- Cek apakah log "CUSTOM RGB Effect" muncul tapi lampu ga nyala (berarti problem ESP32)

---

## 🧪 TEST #2: Scheduled Play dari Show Manager

### Langkah-langkah:

1. **Pastikan waktu sekarang**  
   Contoh: Sekarang jam 21:30

2. **Schedule show "Anti Hero"**  
   - Klik tombol "Schedule" di show card
   - Set waktu 2 menit dari sekarang (contoh: 21:32)
   - Klik "Jadwalkan"

3. **Buka Browser Console** (F12)

4. **Tunggu sampai waktu jadwal**  
   Harusnya auto-play dalam window ±2 detik

5. **Cek console logs**

### Yang Harus Muncul di Console:

```
[Schedule Auto-Play] ⏰ "Anti Hero" in 60s
[Schedule Auto-Play] ⏰ "Anti Hero" in 50s
[Schedule Auto-Play] ⏰ "Anti Hero" in 40s
[Schedule Auto-Play] ⏰ "Anti Hero" in 30s
[Schedule Auto-Play] ⏰ "Anti Hero" in 20s
[Schedule Auto-Play] ⏰ "Anti Hero" in 10s
[Schedule Auto-Play] 📥 PRELOADING audio (plays in 90s)
[Schedule Auto-Play] 🎬 STARTING SHOW NOW: "Anti Hero" (diff: 0s)
[Schedule Auto-Play] 🎵 Using PRELOADED audio
[Schedule Auto-Play] ✅ Preloaded audio playing INSTANTLY!
[Schedule Auto-Play] 💡 Playing 2 light keyframes
[playLightKeyframes] Playing 2 keyframes
[playLightKeyframes] #0 CUSTOM RGB at 5000ms: {r: 254, g: 0, b: 0}
[playLightKeyframes] #1 CUSTOM RGB at 10000ms: {r: 255, g: 0, b: 0}
```

### Jika Gagal:
- **Tidak ada log sama sekali**: Livewire ga connect, refresh halaman
- **Ada log tapi audio ga main**: Cek error di console, mungkin autoplay blocked
- **Audio main tapi lampu ga nyala**: Cek ESP32 IP dan koneksi

---

## 🧪 TEST #3: Verifikasi ESP32 Connection

### Test Manual ke ESP32:

Buka browser console dan paste command ini:

```javascript
// Test 1: Stop all effects
fetch('http://192.168.43.161/api/effect/stop', {method: 'POST', mode: 'no-cors'})
  .then(() => console.log('✅ Stop effect OK'));

// Test 2: Set channel 1 to RED
fetch('http://192.168.43.161/api/channel/color', {
  method: 'POST',
  headers: {'Content-Type': 'application/json'},
  body: JSON.stringify({channel: 1, r: 255, g: 0, b: 0}),
  mode: 'no-cors'
}).then(() => console.log('✅ Channel 1 RED OK'));

// Test 3: Set channel 1 to BLUE
fetch('http://192.168.43.161/api/channel/color', {
  method: 'POST',
  headers: {'Content-Type': 'application/json'},
  body: JSON.stringify({channel: 1, r: 0, g: 0, b: 255}),
  mode: 'no-cors'
}).then(() => console.log('✅ Channel 1 BLUE OK'));
```

**Harusnya**: Lampu berubah warna dari merah ke biru

---

## 🔧 DEBUG CHECKLIST

### ✅ Sebelum Test:
- [ ] ESP32 nyala dan connect ke WiFi zakkal
- [ ] Buka `http://192.168.43.161` di browser, bisa akses
- [ ] Buka Show Manager, show "Anti Hero" ada di list
- [ ] Browser console terbuka (F12) untuk lihat logs

### ✅ Saat Test Manual Play:
- [ ] Console log "CUSTOM RGB Effect" muncul
- [ ] Console log "Channel X set to RGB" muncul
- [ ] Lampu nyala merah di detik ke-5
- [ ] Lampu nyala merah lagi di detik ke-10

### ✅ Saat Test Schedule:
- [ ] Console log countdown muncul ("in 60s", "in 50s", dst)
- [ ] Console log "STARTING SHOW NOW" muncul
- [ ] Console log "Playing 2 keyframes" muncul
- [ ] Console log "CUSTOM RGB at 5000ms" muncul
- [ ] Audio auto-play
- [ ] Lampu nyala 5 detik setelah audio start

---

## ❌ TROUBLESHOOTING

### Problem: "Preparing..." popup stuck
**Fix**: Sudah di-fix, popup auto-close 15 detik atau pas audio main

### Problem: Schedule ga trigger
**Check**:
1. Console ada log countdown? (kalau ga ada = Livewire ga connect)
2. Console ada log "STARTING SHOW NOW"? (kalau ga ada = timing issue)
3. Cek database ada schedule pending: `SELECT * FROM show_schedules WHERE status='pending'`

### Problem: Audio ga main tapi log bilang "playing"
**Check**:
1. Browser autoplay policy - mungkin perlu user interaction dulu
2. Cek file audio ada: `c:\projectwater\public\1793164342_6ae18436a4bfe.mp3`
3. Cek audio URL di console log

### Problem: Lampu ga nyala tapi log bilang "Channel X set to RGB"
**Check**:
1. ESP32 IP bener? `192.168.43.161`
2. Test manual pakai fetch command di atas
3. Cek ESP32 serial monitor untuk error
4. Cek DMX cable connection

### Problem: Console error "CORS" atau "net::ERR_FAILED"
**Kemungkinan**: ESP32 offline atau IP salah  
**Fix**: Ping `192.168.43.161`, restart ESP32, cek WiFi

---

## 📸 SCREENSHOT YANG PERLU ANDA KIRIM

Kalau masih ga jalan, kirim screenshot:

1. **Browser console** (full logs dari start sampai error)
2. **Show Manager** page (show list)
3. **Show Detail** page (keyframes list)
4. **Network tab** di browser DevTools (F12 → Network) saat trigger effect
5. **ESP32 IP** di browser `http://192.168.43.161`

---

## ✅ EXPECTED RESULT (SUKSES)

### Manual Play:
- ✅ Audio main dari Show Detail page
- ✅ Detik 5: Lampu merah nyala (RGB: 254,0,0)
- ✅ Detik 10: Lampu merah nyala lagi (RGB: 255,0,0)
- ✅ Console log jelas menunjukkan "CUSTOM RGB Effect"

### Schedule Play:
- ✅ Audio auto-play tepat waktu (±2 detik)
- ✅ Detik 5 setelah audio start: Lampu merah nyala
- ✅ Detik 10 setelah audio start: Lampu merah nyala lagi
- ✅ Console log countdown dan playback details lengkap

---

**SEKARANG SILAKAN TEST!** 🚀

Kalau masih ga jalan, screenshot console logs dan kirim ke saya.
