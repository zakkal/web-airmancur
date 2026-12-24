# ⚡ QUICKSTART GUIDE

## 🚀 3 LANGKAH MUDAH!

### 1️⃣ UPLOAD (5 menit)
```
1. Buka Arduino IDE
2. File → Open → standalone_9DECODER_INTERLEAVED.ino
3. Tools → Board → ESP32 Dev Module
4. Tools → Port → (pilih port ESP32)
5. Klik tombol Upload ⬆️
6. Tunggu "Done uploading"
```

### 2️⃣ TEST (1 menit)
```
1. Buka browser
2. Ketik: http://192.168.43.52/
3. Klik tombol START
4. Lihat pattern nyala:
   - Decoder 1,4,7 (5 detik)
   - Decoder 2,5,8 (5 detik)
   - Decoder 3,6,9 (5 detik)
   - Repeat ♻️
```

### 3️⃣ VERIFY (30 detik)
```
✓ Show TIDAK auto-start pas connect
✓ Pattern: 1,4,7 → 2,5,8 → 3,6,9
✓ Brightness: FULL (semua channel 255)
✓ Loop: AUTO restart setelah 3 menit
```

---

## ✅ SUCCESS CHECKLIST

Upload selesai jika Serial Monitor menunjukkan:
```
========================================
MONAS 9 DECODER - INTERLEAVED PATTERN
========================================
WiFi Connected!
IP Address: 192.168.43.52
Web server started!
READY! Manual start only.
========================================
```

Pattern benar jika:
```
✓ Decoder 1, 4, 7 nyala bersamaan
✓ Decoder 2, 5, 8 nyala bersamaan
✓ Decoder 3, 6, 9 nyala bersamaan
✓ Pattern repeat tiap 15 detik (A→B→C)
```

---

## ⚠️ TROUBLESHOOTING

| Masalah | Solusi |
|---------|--------|
| IP tidak 192.168.43.52 | Cek Serial Monitor untuk IP benar |
| Auto-start pas connect | Ini sudah FIXED di firmware baru |
| Channel salah | Cek DIP switch decoder |
| Ga loop | Ini sudah FIXED di firmware baru |
| Web ga muncul | Pastikan di WiFi "zakkal" |

---

## 📞 BANTUAN

Baca dokumentasi lengkap:
- `UPLOAD_NOW.md` - Upload guide detail
- `PATTERN_VISUAL.md` - Visual pattern guide
- `README.md` - Full documentation
- `SUMMARY_INTERLEAVED_FIRMWARE.md` - Technical summary

---

**READY! Upload sekarang! 💪**
