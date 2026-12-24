# 🔍 AUDIO DEBUG - STEPS TO DIAGNOSE

## MASALAH
Audio tidak load saat schedule show play. Error: "Audio load failed! File might not exist"

## SUDAH DICEK ✅
1. ✅ File audio **ADA** di storage: `C:\projectwater\storage\app\public\audio\1794377320_6af4066814ce5.mp3`
2. ✅ Database menyimpan path: `audio/1794377320_6af4066814ce5.mp3`
3. ✅ Route `/api/audio/{filename}` **ADA** di web.php
4. ✅ JavaScript extract filename dengan benar dari path

## YANG PERLU DICEK SEKARANG

### Step 1: Test Audio URL Directly
Buka browser ke:
```
http://localhost:8000/api/audio/1794377320_6af4066814ce5.mp3
```

**Expected**: Audio file should download/play
**If 404**: Route tidak match atau file path salah

### Step 2: Check Laravel Log
```bash
php artisan tail
```

Atau check: `storage/logs/laravel.log`

Look for:
```
[AUDIO ROUTE] Requested file: 1794377320_6af4066814ce5.mp3
[AUDIO ROUTE] Full path: C:\projectwater\storage\app\public\audio\1794377320_6af4066814ce5.mp3
[AUDIO ROUTE] File exists: YES/NO
```

### Step 3: Open Test Page
```
http://localhost:8000/test_audio_url.html
```

Akan test 2 URL:
1. `/api/audio/1794377320_6af4066814ce5.mp3` (should work)
2. `/storage/audio/1794377320_6af4066814ce5.mp3` (will 404, no symlink)

### Step 4: Check Browser Console
Di show-manager page, cek console saat preload audio:

Should see:
```
[Schedule Auto-Play] 📥 Original audio_file: /storage/audio/1794377320_6af4066814ce5.mp3
[Schedule Auto-Play] 📥 Extracted filename: 1794377320_6af4066814ce5.mp3
[Schedule Auto-Play] 📥 Final audio URL: /api/audio/1794377320_6af4066814ce5.mp3
```

Then watch for error:
```
[Schedule Auto-Play] ❌ Audio preload ERROR!
[Schedule Auto-Play] ❌ Error Code: 4
[Schedule Auto-Play] ❌ Error Type: MEDIA_ERR_SRC_NOT_SUPPORTED - Audio format not supported or file not found
```

## KEMUNGKINAN ROOT CAUSE

### 1. Route Regex Tidak Match
Route pattern di web.php:
```php
->where('filename', '.*\.mp3$|.*\.wav$|.*\.ogg$|.*\.m4a$');
```

Test regex: `1794377320_6af4066814ce5.mp3` should match `.*\.mp3$`

### 2. File Permission Issue (Windows)
Cek apakah PHP bisa baca file:

```php
<?php
$path = 'C:\projectwater\storage\app\public\audio\1794377320_6af4066814ce5.mp3';
echo is_readable($path) ? 'READABLE' : 'NOT READABLE';
?>
```

### 3. CORS Issue (Unlikely - same origin)
Audio element error code 4 bisa juga karena CORS, tapi unlikely karena localhost ke localhost.

### 4. File Corrupt
Test play audio file manually di Windows Media Player.

## QUICK FIX TO TRY

### Option A: Create Symlink
```bash
php artisan storage:link
```

Then use `/storage/audio/` path instead of `/api/audio/`.

### Option B: Bypass Extract Filename
Di show-manager.blade.php, jangan extract filename, langsung pakai full API URL dari backend:

Change from:
```js
const filename = audioUrl.split('/').pop();
audioUrl = `/api/audio/${filename}`;
```

To:
```js
// Backend sudah provide full path storage URL
// Convert /storage/audio/xxx.mp3 -> /api/audio/xxx.mp3
if (audioUrl.startsWith('/storage/audio/')) {
    audioUrl = audioUrl.replace('/storage/audio/', '/api/audio/');
}
```

### Option C: Direct Storage URL (if symlink works)
```php
// In ShowManager.php checkPendingSchedules()
'audio_file' => $schedule->show->audio_file, // Don't use Storage::url()
```

Then di JavaScript:
```js
audioUrl = `/api/audio/${schedule.audio_file.split('/').pop()}`;
```

## NEXT STEPS

1. Test URL langsung di browser
2. Check Laravel log saat access URL
3. Check browser console untuk error code
4. Based on findings, apply appropriate fix
