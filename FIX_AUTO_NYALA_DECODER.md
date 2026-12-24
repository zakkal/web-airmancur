# Fix: Decoder Auto Nyala Sendiri (Tidak Tunggu Play dari Sunlite)

## Problem
Decoder sudah tersambung dengan Arnet, tapi begitu dapat power langsung nyala sendiri (auto). Harusnya decoder OFF dulu, baru nyala kalau di-play dari Sunlite.

---

## Root Cause

Ada 2 kemungkinan:

### 1. DECODER MASIH DI MODE STANDALONE (Problem Hardware)
- Decoder punya mode internal: **Standalone** vs **DMX**
- Mode Standalone = jalan sendiri dengan program default
- Mode DMX = tunggu sinyal dari controller (Sunlite)

### 2. SUNLITE BELUM KIRIM SINYAL ZERO (Problem Software)
- Sunlite belum set untuk kirim nilai "0" (blackout) saat idle
- Decoder terima sinyal acak atau last value

---

## Solution 1: Switch Decoder ke DMX Mode (WAJIB!)

### Method A: Via Tombol MODE

1. **Cari tombol di decoder fisik:**
   - Tombol **MODE** atau **MENU** atau **FUNCTION**
   - Biasanya ada display LCD kecil

2. **Tekan tombol MODE berulang** sampai muncul:
   ```
   Display: "DMX"
   atau "DMX512"
   atau "D001"
   atau "ADDR 001"
   ```

3. **Jangan muncul ini:**
   ```
   Display: "AUTO"
   atau "STAND ALONE"
   atau "A001"
   atau "SELF TEST"
   ```

4. **Save setting:**
   - Tekan dan tahan tombol MODE 3-5 detik
   - Atau tekan tombol ENTER/SET
   - Display biasanya blink/berkedip = setting tersimpan

5. **Test:**
   - Matikan power decoder
   - Nyalakan lagi
   - Decoder harusnya OFF (tidak auto nyala)

---

### Method B: Via DIP Switch

Kalau decoder punya DIP switch (switch kecil ON/OFF):

1. **Cari DIP switch di decoder** (biasanya di belakang atau samping)

2. **Lihat label di decoder atau manual:**
   ```
   Switch 1-9  = DMX Address (binary)
   Switch 10   = Mode Selection
     - ON  = DMX Mode
     - OFF = Standalone Mode
   ```

3. **Set Switch 10 = ON** (untuk DMX Mode)

4. **DMX Address = 1** (default):
   ```
   Switch 1 = ON
   Switch 2-9 = OFF
   ```

5. **Test:** Restart decoder, harusnya OFF sekarang.

---

### Method C: Via Software Decoder (Kalau Ada)

Beberapa decoder Arnet bisa di-setting via software:

1. **Connect decoder ke PC** (via USB atau Ethernet, tergantung model)
2. **Buka software Arnet** (download dari website resmi)
3. **Cari setting "Operating Mode":**
   ```
   Mode: DMX512
   (BUKAN Standalone atau Auto)
   ```
4. **Save & Upload ke decoder**
5. **Test**

---

## Solution 2: Set Sunlite untuk Blackout Saat Idle

### Step 1: Enable Zero Output

1. **Buka Sunlite Suite**

2. **Menu → Setup → Preferences**

3. **Tab "DMX Output"**

4. **Centang semua ini:**
   ```
   ✅ Zero Output When Idle
   ✅ Blackout on Startup
   ✅ Send Zero Values When No Scene Active
   ✅ Clear DMX on Exit
   ```

5. **Klik Apply → OK**

---

### Step 2: Set Default Fixture Values = 0

1. **Menu → Setup → Patch → Easy View**

2. **Klik kanan fixture** (Generic 30 Channel)

3. **Properties → Tab "Defaults"**

4. **Set ALL channels to 0:**
   ```
   Channel 1: 0
   Channel 2: 0
   Channel 3: 0
   ...
   Channel 30: 0
   ```

5. **Klik OK**

---

### Step 3: Verify DMX Output Settings

1. **Menu → Setup → DMX Input/Output Settings**

2. **Bagian OUTPUT:**
   ```
   Interface Type: (pilih yang sesuai Arnet, misal SUITE2-FC)
   Port: (pilih COM port, misal COM3)
   ✅ Output (MUST be checked!)
   
   Default Value on Startup: 0
   ```

3. **Klik OK**

---

### Step 4: Restart Sunlite

1. **Close Sunlite** (File → Exit)
2. **Buka lagi Sunlite**
3. **Jangan load/play scene apapun**
4. **Decoder harusnya OFF**

---

## Diagnosis Test (Untuk Tahu Problem di Mana)

### Test 1: Isolasi Hardware vs Software

**Test A: Cabut Kabel DMX**
```
1. Matikan power decoder
2. CABUT kabel DMX dari decoder (lepas dari Arnet)
3. Nyalakan power decoder (tanpa kabel DMX)
4. Lihat hasil:

   ✅ Decoder OFF = Decoder sudah DMX mode (OK!)
   ❌ Decoder nyala = Decoder masih Standalone mode
   
   → Kalau decoder nyala, FIX DECODER MODE DULU!
```

**Test B: Colok Kabel DMX Lagi**
```
1. Decoder masih hidup (dari test A)
2. Colokkan kabel DMX ke decoder (dari Arnet)
3. Lihat hasil:

   ✅ Decoder tetap OFF = Sunlite kirim zero (OK!)
   ❌ Decoder langsung nyala = Sunlite kirim sinyal non-zero
   
   → Kalau decoder nyala, FIX SUNLITE SETTINGS!
```

---

### Test 2: Manual Blackout

**Test di Sunlite:**
```
1. Decoder ON (nyala auto)
2. Buka Sunlite
3. Tekan tombol BLACKOUT (icon 💡 atau keyboard Backspace)
4. Lihat hasil:

   ✅ Decoder langsung OFF = Koneksi DMX OK, tinggal fix settings
   ❌ Decoder tetap nyala = Problem koneksi atau address salah
```

---

### Test 3: DMX Monitor

**Lihat nilai DMX yang terkirim:**
```
1. Sunlite → Menu → Windows → DMX Monitor
2. Pilih Universe 1
3. Jangan play scene apapun (Sunlite idle)
4. Lihat channel 1-30:

   ✅ Semua channel = 0 (hitam) = Sunlite kirim zero (OK!)
   ❌ Ada channel > 0 (warna hijau/kuning) = Ada nilai non-zero
   
   → Kalau ada nilai > 0, cek fixture default values atau active scene
```

---

## Common Issues & Fixes

### ❌ Issue 1: Decoder Tidak Ada Tombol MODE

**Solution:**
- Cek manual decoder (download PDF dari website)
- Cek DIP switch
- Hubungi support Arnet untuk cara setting mode

---

### ❌ Issue 2: Display Decoder Mati (Tidak Ada Display)

**Solution:**
- Decoder murah biasanya tidak ada display
- Harus pakai DIP switch atau software utility
- Kalau tidak ada, decoder mungkin auto-detect DMX:
  - Cabut power decoder
  - Pastikan kabel DMX sudah connect ke Arnet
  - Pastikan Sunlite kirim zero (dari solution 2)
  - Nyalakan power decoder (dengan kabel DMX sudah tertancap)
  - Decoder harusnya masuk DMX mode otomatis

---

### ❌ Issue 3: Sudah DMX Mode Tapi Tetap Auto Nyala

**Possible causes:**
1. **DMX Address salah:**
   - Decoder address ≠ fixture address di Sunlite
   - Misal: Decoder address 10, Sunlite patch address 1
   - Solution: Set decoder address = 1 (via DIP switch atau tombol)

2. **Sunlite "Hold Last Values":**
   - Sunlite masih hold nilai terakhir dari session sebelumnya
   - Solution: Setup → Preferences → ✅ Clear DMX on Exit

3. **Ada Scene Active:**
   - Scene masih jalan di background
   - Solution: Stop all scenes (tekan Stop ⏹), tekan Blackout (Backspace)

4. **Master Fader Tidak di Nol:**
   - Master fader di Sunlite masih tinggi
   - Solution: Drag master fader ke 0 atau 0%

---

### ❌ Issue 4: Decoder Auto Nyala dengan Warna/Pattern Tertentu

**Diagnosis:**
- Kalau decoder nyala dengan **warna acak** = Sunlite kirim nilai acak
- Kalau decoder nyala dengan **pattern tertentu (misal semua biru)** = Ada default value di fixture atau scene

**Solution:**
1. Cek fixture default values (set semua ke 0)
2. Cek scene yang auto-load saat startup (disable auto-load)
3. Sunlite → Setup → Preferences → Startup → **Don't load last show**

---

## Verification Checklist

Setelah fix, cek ini:

- [ ] Decoder display muncul "DMX" atau "DMX512" (bukan "Auto")
- [ ] DIP switch mode = ON (untuk DMX mode)
- [ ] Sunlite preferences: ✅ Zero Output When Idle
- [ ] Sunlite preferences: ✅ Blackout on Startup
- [ ] Fixture default values: ALL = 0
- [ ] DMX Output settings: ✅ Output enabled
- [ ] Test: Restart decoder → decoder OFF
- [ ] Test: Tekan Blackout di Sunlite → decoder OFF
- [ ] Test: Play scene di Sunlite → decoder nyala
- [ ] Test: Stop scene di Sunlite → decoder OFF

---

## Final Test (End-to-End)

**Full workflow test:**

```
1. Close Sunlite
2. Matikan power decoder
3. Buka Sunlite (fresh start)
4. Nyalakan power decoder
5. ✅ Decoder harus OFF (tidak auto nyala)

6. Di Sunlite, geser slider Ch 1 ke 100
7. ✅ Pompa 1 harus nyala

8. Geser slider Ch 1 kembali ke 0
9. ✅ Pompa 1 harus OFF

10. Play scene di Sunlite
11. ✅ Decoder nyala sesuai scene

12. Stop scene
13. ✅ Decoder OFF lagi
```

Kalau semua ✅ = **PROBLEM SOLVED!** 🎉

---

## Troubleshooting per Brand

### Arnet DMX-512 Controller
```
Mode Setting: DIP Switch 10 = ON (DMX mode)
DMX Address: DIP Switch 1-9 (binary)
Default: Switch 1 = ON, sisanya OFF (Address 1)
```

### Generic China Decoder (No Brand)
```
Mode Setting: Tekan tombol MODE sampai display "d001"
DMX Address: Tekan UP/DOWN untuk set address
Save: Tahan MODE 3 detik
```

### ESP32-based DMX Decoder
```
Mode: Via web interface (IP address di browser)
Login → Settings → Mode: DMX512
DMX Address: 1
Save & Reboot
```

---

## Kalau Masih Tidak Bisa

**Hubungi saya dengan info:**
1. Brand/model decoder (foto label decoder)
2. Display decoder muncul apa? (foto)
3. Ada DIP switch? (foto posisi switch ON/OFF)
4. Hasil test 1 (cabut DMX, decoder nyala atau OFF?)
5. Screenshot DMX Monitor di Sunlite (nilai channel 1-30)

---

**Good luck!** 💪
