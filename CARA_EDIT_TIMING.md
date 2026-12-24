# CARA EDIT TIMING LIGHT SHOW 🎨

## FILE YANG DIPAKAI

1. **`light_show_timing.txt`** - File timing yang bisa diedit
2. **`generate_from_timing.php`** - Generator yang baca file timing
3. **`light_show_data.h`** - Hasil generate (auto dibuat)

---

## CARA KERJA

### 1. Edit Timing di `light_show_timing.txt`

Format per baris:
```
DETIK | GROUP | DECODER
```

Contoh:
```
0     | OFF   | -           # Semua mati
5     | A     | 1,4,7       # Group A nyala (Dec 1,4,7)
10    | B     | 2,5,8       # Group B nyala (Dec 2,5,8)
15    | C     | 3,6,9       # Group C nyala (Dec 3,6,9)
20    | A     | 1,4,7       # Group A nyala lagi
180   | END   | -           # Akhir (akan loop)
```

### 2. Groups

- **Group A** = Decoder **1, 4, 7** (tersebar)
- **Group B** = Decoder **2, 5, 8** (tersebar)
- **Group C** = Decoder **3, 6, 9** (tersebar)

Semua channel di decoder group nyala **FULL (255)**

### 3. Generate Code

Setelah edit timing, jalankan:
```bash
php generate_from_timing.php
```

Output:
- File `light_show_data.h` akan di-generate otomatis
- Siap upload ke ESP32!

---

## CONTOH EDIT

### Edit 1: Ubah Interval Jadi 10 Detik

**light_show_timing.txt:**
```
0     | OFF   | -
10    | A     | 1,4,7      # Ubah dari 5 jadi 10
20    | B     | 2,5,8      # Ubah dari 10 jadi 20
30    | C     | 3,6,9      # Ubah dari 15 jadi 30
40    | A     | 1,4,7
...
```

### Edit 2: Ubah Urutan Group

**light_show_timing.txt:**
```
0     | OFF   | -
5     | C     | 3,6,9      # Mulai dari C dulu!
10    | B     | 2,5,8      # Lanjut B
15    | A     | 1,4,7      # Baru A
20    | C     | 3,6,9      # C lagi
...
```

### Edit 3: Semua Group Nyala Bersamaan

**light_show_timing.txt:**
```
0     | OFF   | -
5     | A     | 1,4,7      # Nyala A
5     | B     | 2,5,8      # DETIK SAMA! Nyala B
5     | C     | 3,6,9      # DETIK SAMA! Nyala C = SEMUA NYALA!
15    | OFF   | -          # Semua mati
20    | A     | 1,4,7      # Nyala A aja
...
```

---

## CURRENT TIMING

File `light_show_timing.txt` saat ini:
```
Pattern: A → B → C (repeat tiap 15 detik)
Interval: 5 detik per group
Duration: 3 menit (180 detik)

00:00 - OFF
00:05 - Group A (Dec 1,4,7)
00:10 - Group B (Dec 2,5,8)
00:15 - Group C (Dec 3,6,9)
00:20 - Group A (repeat)
...
03:00 - END (auto loop dari awal!)
```

---

## TIPS

1. **Timing harus urut** (dari kecil ke besar)
2. **Baris dengan `#`** = comment (diabaikan)
3. **Baris kosong** = diabaikan
4. **END marker** = tentukan durasi total
5. **AUTO LOOP** = Show restart otomatis setelah END

---

## WORKFLOW

```
1. Edit timing
   ↓
2. php generate_from_timing.php
   ↓
3. Upload ke ESP32
   ↓
4. Test!
   ↓
5. Kalau mau ubah, kembali ke step 1
```

---

## KEUNTUNGAN SISTEM INI

✅ **Gampang diedit** - File text biasa, bukan code
✅ **Visual clear** - Langsung keliatan timing nya
✅ **Flexible** - Ubah timing sesuai keinginan
✅ **Quick test** - Generate ulang cepat!
✅ **No coding** - Ga perlu ngerti PHP/C++

---

## FILES SUMMARY

```
light_show_timing.txt           ← EDIT INI! (timing schedule)
generate_from_timing.php        ← Jalankan ini setelah edit
light_show_data.h              ← Auto generate (jangan edit manual!)
standalone_9DECODER_30CH.ino   ← Firmware (ga perlu diubah)
```

---

## READY!

Sekarang user bisa:
1. Edit `light_show_timing.txt` sesuka hati
2. Run `php generate_from_timing.php`
3. Upload ke ESP32
4. Profit! 🎉

**AUTO LOOP aktif** = Show akan loop terus ga berhenti! 🔁
