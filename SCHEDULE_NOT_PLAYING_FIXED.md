# 🎬 SCHEDULE NOT PLAYING - FIXED!

## MASALAH
Schedule sudah dibuat dan counter berubah dari 1 ke 0, tapi **TIDAK ADA yang nyala** (lampu dan audio keduanya mati).

### Symptoms:
```
✓ Scheduler checked: 2026-10-31T13:50:17+07:00
■ Show #10 counter: 1 → 0
■ No pending schedules
```

Counter berubah tapi tidak ada log "PLAYING NOW" atau "EXACT TIME".

## ROOT CAUSE

### 1. ❌ **Timing Window Terlalu Ketat**
Code sebelumnya:
```javascript
if (diffSeconds >= -15 && diffSeconds <= 30) {
    // Play schedule
}
```

Jika schedule **sudah lewat lebih dari 15 detik**, code akan **skip** schedule tersebut!

**Kenapa ini terjadi?**
- Browser tab tidak aktif → JavaScript timer diperlambat
- System lag atau CPU tinggi
- Network delay saat fetch schedule data dari server
- User switch tab → browser throttle JavaScript

### 2. ❌ **Kurang Debug Logging**
Tidak ada log yang menjelaskan:
- Berapa `diffSeconds` untuk setiap schedule
- Kenapa schedule di-skip
- Apakah keyframes atau audio_file ada atau kosong
- Data schedule lengkap atau tidak

## SOLUSI YANG DITERAPKAN

### 1. ✅ **Perlebar Timing Window**
```javascript
// BEFORE: ±15 detik
if (diffSeconds >= -15 && diffSeconds <= 30)

// AFTER: ±60 detik  
if (diffSeconds >= -60 && diffSeconds <= 30)
```

Sekarang schedule yang **missed up to 60 seconds** masih akan diputar!

### 2. ✅ **Tambah Debug Logging Lengkap**

#### A. Log Timing untuk Setiap Schedule
```javascript
console.log(`[Schedule Auto-Play] 🔍 Schedule #${schedule.id} "${schedule.show_name}": diffSeconds=${diffSeconds}s`);
```

#### B. Log Schedule Data Lengkap
```javascript
console.log(`[Schedule Auto-Play] 🔍 Schedule data:`, schedule);
```

#### C. Log Keyframes Detail
```javascript
console.log('[Schedule Auto-Play] 💡 Keyframes data:', schedule.keyframes);
```

#### D. Log Audio File Detail
```javascript
console.log('[Schedule Auto-Play] 🎵 Audio file:', schedule.audio_file);
console.log('[Schedule Auto-Play] 🎵 Audio URL:', audioUrl);
```

#### E. Log Kenapa Di-Skip
```javascript
if (diffSeconds < -60) {
    console.warn(`[Schedule Auto-Play] ⏭️ SKIPPED: "${schedule.show_name}" too old (${diffSeconds}s past)`);
}
```

### 3. ✅ **Error Logging untuk Missing Data**

#### Missing Keyframes
```javascript
if (!schedule.keyframes || schedule.keyframes.length === 0) {
    console.error('[Schedule Auto-Play] ❌ NO KEYFRAMES! Schedule ID:', schedule.id);
}
```

#### Missing Audio
```javascript
if (!schedule.audio_file) {
    console.error('[Schedule Auto-Play] ❌ NO AUDIO FILE! Schedule ID:', schedule.id);
}
```

## CARA DEBUG SEKARANG

### 1. Cek Console Log untuk Timing
Setiap schedule akan log `diffSeconds`:
```
[Schedule Auto-Play] 🔍 Schedule #10 "Show ABC": diffSeconds=-25s
```

- **Positif** = schedule masih di masa depan, tunggu X detik
- **Negatif** = schedule sudah lewat X detik yang lalu
- **-60 sampai +30** = dalam window, akan diputar
- **< -60 atau > +30** = di luar window, di-skip

### 2. Cek Schedule Data Lengkap
Console akan log object schedule:
```
[Schedule Auto-Play] 🔍 Schedule data: {
    id: 10,
    show_name: "Show ABC",
    audio_file: "1730360123.mp3",
    keyframes: [{...}, {...}],
    scheduled_at: "2026-10-31T13:50:00+07:00"
}
```

### 3. Cek Keyframes dan Audio
```
[Schedule Auto-Play] 💡 Starting LIGHTS: 5 keyframes
[Schedule Auto-Play] 💡 Keyframes data: [{type: 'effect', ...}, ...]
[Schedule Auto-Play] 🎵 Audio file: 1730360123.mp3
[Schedule Auto-Play] 🎵 Audio URL: /1730360123.mp3
```

### 4. Error Messages Jelas
```
❌ NO KEYFRAMES! Schedule ID: 10
❌ NO AUDIO FILE! Schedule ID: 10
⏭️ SKIPPED: "Show ABC" too old (-90s past)
```

## TESTING

### Test Case 1: Schedule On-Time
1. Buat schedule 30 detik dari sekarang
2. Tunggu countdown
3. ✅ Harus muncul: "EXACT TIME! Playing..."
4. ✅ Lampu nyala
5. ✅ Audio nyala

### Test Case 2: Schedule Missed (< 60s)
1. Buat schedule 10 detik dari sekarang
2. Close browser tab
3. Tunggu 30 detik
4. Buka tab lagi
5. ✅ Harus tetap muncul: "PLAYING NOW: ... (diff: -25s)"
6. ✅ Lampu dan audio tetap nyala

### Test Case 3: Schedule Missed (> 60s)
1. Buat schedule 1 menit lalu
2. Refresh page
3. ✅ Harus muncul: "SKIPPED: ... too old (-90s past)"
4. ❌ Tidak diputar (expected behavior)

### Test Case 4: Missing Keyframes
1. Buat show tanpa keyframes
2. Schedule show tersebut
3. ✅ Harus muncul: "❌ NO KEYFRAMES! Schedule ID: X"
4. ❌ Lampu tidak nyala (expected)

### Test Case 5: Missing Audio
1. Buat show tanpa audio
2. Schedule show tersebut
3. ✅ Harus muncul: "❌ NO AUDIO FILE! Schedule ID: X"
4. ✅ Lampu tetap nyala
5. ❌ Audio tidak nyala (expected)

## KESIMPULAN

### ✅ Yang Sudah Fixed:
1. Timing window diperlebar: -15s → -60s
2. Debug logging lengkap untuk semua step
3. Error messages jelas untuk missing data
4. Log timing setiap schedule untuk debug

### 📋 Next Steps:
1. **Test** dengan schedule baru
2. **Monitor** console log untuk pastikan:
   - diffSeconds dalam range -60 sampai +30
   - Schedule data lengkap (keyframes dan audio_file tidak null)
   - Log "PLAYING NOW" atau "EXACT TIME" muncul
   - Log "Starting LIGHTS" dan "Audio file" muncul
3. **Jika masih tidak nyala**, kirim screenshot console log lengkap untuk debug lebih lanjut

### 🔍 Console Log yang Harus Muncul (Normal Flow):
```
✓ Scheduler checked: 2026-10-31T14:00:00+07:00
🔍 Schedule #10 "Show ABC": diffSeconds=25s
⏰ "Show ABC" in 25s
⏰ WAITING 25s before playing "Show ABC"
[countdown notification appears]
🎬 EXACT TIME! Playing "Show ABC"
🔍 Schedule data: {...}
💡 Starting LIGHTS: 5 keyframes
💡 Keyframes data: [...]
🎵 Audio file: 1730360123.mp3
🎵 Using PRELOADED audio (readyState=4)
✅ Playing successfully (instant!)
```

## FILES MODIFIED
- `c:\projectwater\resources\views\livewire\show-manager.blade.php`
  - Timing window: -15s → -60s
  - Added debug logging for timing
  - Added schedule data logging
  - Added keyframes/audio logging
  - Added error logging for missing data
  - Added skip reason logging
