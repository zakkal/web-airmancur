# PANDUAN LENGKAP SUNLITE UNTUK PEMULA

## 🎯 TUJUAN
Kontrol 9 decoder air mancur (270 channel) pakai Sunlite Suite dari laptop.

---

## 📦 YANG KAMU BUTUHKAN

### Hardware:
1. ✅ Laptop dengan Ethernet port
2. ✅ Art-Net box (IP: 2.0.0.11)
3. ✅ Kabel Ethernet (laptop → Art-Net box)
4. ✅ Kabel DMX (Art-Net box → Decoder 1 → ... → Decoder 9)
5. ✅ 9 Decoder air mancur (address: 1, 31, 61, 91, 121, 151, 181, 211, 241)
6. ✅ Power adapter untuk Art-Net box
7. ✅ Power supply untuk 9 decoder

### Software:
1. ✅ Sunlite Suite (sudah download & install)

---

## 🔌 STEP 1: SAMBUNG HARDWARE (WIRING)

### A. Power ON semua perangkat:

**1. Art-Net Box:**
- Colok adapter power Art-Net box ke listrik
- Cek LED di box **nyala hijau** (kalau mati = box belum ON)

**2. Decoder:**
- Power ON semua 9 decoder
- Cek LED decoder nyala

---

### B. Sambung Kabel Ethernet:

**Laptop → Art-Net Box**

```
[Laptop Ethernet port] ───(kabel ethernet)───> [Art-Net box port "ETHERNET"]
```

**PENTING:** 
- Colok ke port **"ETHERNET"** di Art-Net box (BUKAN port DMX!)
- Pastikan kabel masuk dengan benar (klik!)

---

### C. Sambung Kabel DMX:

**Art-Net Box → Decoder 1 → Decoder 2 → ... → Decoder 9**

```
[Art-Net box DMX OUT] ───> [Decoder 1 DMX IN]
[Decoder 1 DMX OUT] ───> [Decoder 2 DMX IN]
[Decoder 2 DMX OUT] ───> [Decoder 3 DMX IN]
...
[Decoder 8 DMX OUT] ───> [Decoder 9 DMX IN]
```

**Catatan:** 
- Pakai kabel DMX (3-pin XLR)
- Daisy chain = sambung berurutan 1 → 2 → 3 → ... → 9

---

### D. Set DIP Switch Decoder:

Setiap decoder harus punya **DMX address berbeda**!

**Decoder 1:** Address = **1**
- DIP switch: Switch 1 = ON, sisanya OFF

**Decoder 2:** Address = **31**
- DIP switch: Switch 1,2,3,4,5 = ON, sisanya OFF

**Decoder 3-9:** Set sesuai address (61, 91, 121, 151, 181, 211, 241)

**DIP Switch FUN:**
- **FUN = OFF** (DMX mode, bukan test mode)

---

## 💻 STEP 2: SET IP LAPTOP

Laptop dan Art-Net box harus **dalam subnet yang sama**.

### Cara Set IP:

**1. Buka PowerShell as Administrator:**
- Tekan **Windows key**
- Ketik: **PowerShell**
- Klik kanan **"Windows PowerShell"**
- Pilih **"Run as administrator"**
- Klik **Yes**

**2. Ketik command ini:**

```powershell
netsh interface ip set address name="Ethernet 2" static 2.0.0.100 255.0.0.0
```

(Kalau error "interface not found", ganti "Ethernet 2" jadi "Ethernet")

**3. Test koneksi:**

```powershell
ping 2.0.0.11
```

**Harus Reply!** Kalau "Request timed out" = Art-Net box belum ON atau kabel tidak terpasang.

---

## 🎛️ STEP 3: SETUP SUNLITE (OUTPUT)

### A. Buka Sunlite Suite

Double-click icon **Sunlite Suite** di desktop.

---

### B. Setting Art-Net Output:

**1. Menu → Controller → Starting parameters**

Window akan terbuka.

**2. Klik "Outputs"** (di menu Hardware, sebelah kiri)

**3. Lihat tabel Universe:**

Pastikan:
- **Universe #1** → **PC-Ethernet #1** (dropdown)

**4. Centang "Enables PC-Ethernet output"** (di bawah tabel)

**5. Klik "Ethernet network"** (di menu Hardware)

**6. Setting IP:**
- ✅ Centang "Activate 'Network' facility"
- ✅ Centang "Do not use automatic detection. Force preferably one IP address"
- IP Address: **2 . 0 . 0 . 11**

**7. Klik OK**

---

## 🎨 STEP 4: PATCH FIXTURE (DECODER)

Sekarang kita "daftarkan" 9 decoder ke Sunlite.

### A. Buka Patch Manager:

**Menu → Patch → Easy View** (atau Patch Manager)

---

### B. Tambah Decoder 1:

**1. Klik tab "ScanLibrary"** (di panel kiri atas)

**2. Cari folder "_generic"** (scroll ke bawah)

**3. Klik folder "_generic"** untuk expand

**4. Klik "par 64"** (fixture dengan banyak channel)

**5. Di form bawah, isi:**
- **Name:** Decoder 1 (opsional)
- **DMX universe:** **1**
- **First DMX channel:** **1**
- **Number of fixtures:** **1**

**6. Klik tombol "Patch"**

✅ Decoder 1 sudah ter-patch!

---

### C. Tambah Decoder 2-9:

Ulangi langkah B, tapi ganti **First DMX channel**:

| Decoder | First DMX channel |
|---------|-------------------|
| Decoder 1 | 1 (sudah) |
| Decoder 2 | **31** |
| Decoder 3 | **61** |
| Decoder 4 | **91** |
| Decoder 5 | **121** |
| Decoder 6 | **151** |
| Decoder 7 | **181** |
| Decoder 8 | **211** |
| Decoder 9 | **241** |

Setiap kali:
1. Klik "par 64"
2. Ganti "First DMX channel" (31, 61, 91, dst)
3. Klik "Patch"

**7. Klik OK** (kalau udah patch 9 decoder)

---

## 🧪 STEP 5: TEST DECODER

### A. Buka Easy View:

**Menu → Easy View**

Atau klik icon **"Easy View"** di toolbar.

Window akan terbuka dengan **visualisasi 3D** (9 fixture par 64).

---

### B. Buka Control Panel (Slider):

Ada beberapa cara:

**Cara 1: Klik fixture**
- **Klik fixture PAR 64** paling kiri (Decoder 1)
- Nanti muncul **panel slider** di samping atau di bawah

**Cara 2: Double-click**
- **Double-click fixture** Decoder 1
- Panel kontrol akan muncul

**Cara 3: Menu**
- **Menu → View → Control Panel**

---

### C. Test Channel 1 (Decoder 1):

**1. Lihat panel slider** (ada slider vertikal untuk channel 1-7 atau lebih)

**2. Geser slider paling kiri (channel 1) ke ATAS** (dari 0 ke 255)

**3. Lihat DECODER 1 fisik:**

**✅ Harus NYALA!** (pompa/LED menyala)

Kalau nyala = **SUKSES!** 🎉

Kalau tidak nyala = ada masalah (lihat troubleshooting di bawah)

---

### D. Test Decoder 2-9:

**1. Klik fixture PAR 64 kedua** (Decoder 2)

**2. Geser slider channel 1** → **Decoder 2 harus nyala**

Ulangi untuk Decoder 3-9!

---

## 🎭 STEP 6: BUAT SHOW (CHOREOGRAPHY)

Kalau test berhasil, sekarang kamu bisa buat show/koreografi!

### A. Cara Manual (Live Control):

Di Easy View:
1. **Geser slider** tiap decoder sesuai keinginan
2. **Record scene** (snapshot posisi semua channel)
3. **Play scene** untuk replay

### B. Cara Timeline (Sequence):

Di Sunlite:
1. **Menu → Sequence → New Sequence**
2. Buat timeline dengan keyframe (frame per detik)
3. Set nilai channel per frame
4. Play sequence

### C. Cara Cue (Scene List):

1. Buat beberapa scene (posisi tetap)
2. Susun jadi **cue list** (scene 1 → scene 2 → scene 3)
3. Play cue list

---

## 🔧 TROUBLESHOOTING

### ❌ Ping Art-Net box timeout

**Masalah:** Laptop tidak bisa connect ke Art-Net box.

**Solusi:**
1. Cek Art-Net box **power ON** (LED nyala)
2. Cek kabel Ethernet **terpasang dengan benar**
3. Cek IP laptop sudah diset ke **2.0.0.100**
4. Coba cabut-colok kabel Ethernet

---

### ❌ Decoder tidak nyala waktu geser slider

**Masalah 1: Sunlite tidak kirim Art-Net**

**Solusi:**
1. Cek **Outputs** di Sunlite: Universe #1 = PC-Ethernet #1
2. Cek **Ethernet network** dicentang "Activate"
3. Cek IP = **2.0.0.11**
4. Restart Sunlite

**Masalah 2: Art-Net box tidak kirim DMX**

**Solusi:**
1. Cek **mode box** = IN (tekan tombol UP di box)
2. Cek **universe box** = A (untuk Universe 1)
3. Cek **kabel DMX** terpasang (box → Decoder 1)

**Masalah 3: Decoder tidak respond DMX**

**Solusi:**
1. Cek **DIP switch FUN = OFF** (DMX mode)
2. Cek **DMX address** benar (Decoder 1 = address 1, Decoder 2 = address 31, dst)
3. Cek **kabel DMX** daisy chain (1 → 2 → 3 → ... → 9)
4. Test decoder satu-satu (lepas daisy chain, test Decoder 1 dulu)

---

### ❌ Hanya Decoder 1 nyala, Decoder 2-9 mati

**Masalah:** Daisy chain DMX tidak terhubung dengan benar.

**Solusi:**
1. Cek **kabel DMX OUT Decoder 1** terhubung ke **DMX IN Decoder 2**
2. Ulangi untuk Decoder 2 → 3, 3 → 4, dst
3. Cek kabel DMX tidak rusak (ganti kabel kalau perlu)

---

## 📚 ISTILAH PENTING

**Universe:** Kelompok 512 channel DMX (1 universe = 512 channel)

**DMX Address:** Nomor channel awal decoder (Decoder 1 = address 1, artinya pakai channel 1-30)

**Fixture:** Perangkat yang dikontrol (dalam kasus ini, decoder air mancur)

**Patch:** Proses mendaftarkan fixture ke Sunlite (agar software tahu ada berapa fixture & di address mana)

**Art-Net:** Protokol untuk kirim data DMX lewat Ethernet (bukan kabel DMX langsung)

**Daisy Chain:** Sambungan berurutan (OUT → IN → OUT → IN)

---

## 🎉 SELESAI!

Kalau semua langkah berhasil, sekarang kamu bisa:
- ✅ Kontrol 9 decoder dari Sunlite
- ✅ Geser slider untuk nyalakan pompa/LED
- ✅ Buat koreografi air mancur
- ✅ Save & play show

**Selamat berkarya!** 🌊✨

---

**Kalau masih ada masalah, kasih tau di mana stuck nya:**
- Step berapa?
- Error apa yang muncul?
- Screenshot Sunlite atau foto hardware?

Saya bantu sampai berhasil! 💪
