# Debug: Decoder Tidak Mengikuti Setting Sunlite

## Gejala
- ✅ Arnet konek ke decoder (LED decoder kedip-kedip)
- ✅ DMX signal terkirim
- ❌ Decoder tidak mengikuti command dari Sunlite
- ❌ Decoder nyala sendiri (auto) sebelum di-play

## Root Cause
Decoder terima DMX signal, tapi tidak terima command yang benar karena:
1. **DMX Address tidak match**
2. **Channel mapping salah**
3. **Decoder masih di Demo/Standalone mode**

---

## Solusi 1: Fix DMX Addressing

### Step 1: Cek Address Decoder Fisik

Decoder biasanya punya:
- **DIP Switch** (8-10 switch kecil ON/OFF)
- **Digital Display** (menampilkan angka address)
- **Menu Button** (untuk setting via menu)

**Cara Baca DIP Switch:**
```
Contoh DIP Switch untuk address 001:
[ON] [OFF] [OFF] [OFF] [OFF] [OFF] [OFF] [OFF]
  1    2    4    8   16   32   64  128

Address = Switch yang ON dijumlahkan
Misal: Switch 1 ON = Address 1
Misal: Switch 1 + 2 ON = Address 3 (1+2)
Misal: Switch 1 + 4 ON = Address 5 (1+4)
```

**Address yang Umum Dipakai:**
- Decoder 1: Address 001 (DIP 1 ON, sisanya OFF)
- Decoder 2: Address 011 (atau 010 channels selanjutnya)
- Decoder 3: Address 021
- dst...

### Step 2: Set Address di Sunlite Patch

```
Sunlite → Menu → Patch → Easy View

Fixture: LAMPU CIRCLE II
- DMX Address: 1
- Universe: 1
- Channels: 10 (atau sesuai decoder spec)

Fixture: LAMPU CIRCLE 1
- DMX Address: 11
- Universe: 1
- Channels: 10

Fixture: LAMPU FLOWER II
- DMX Address: 21
- Universe: 1
- Channels: 10
```

**PENTING:** Address di Sunlite HARUS SAMA dengan address di decoder fisik!

### Step 3: Test dengan DMX Monitor

```
Sunlite → View → DMX Monitor
- Pilih Universe 1
- Gerakkan slider channel 1 → lihat decoder mana yang respond
- Gerakkan slider channel 11 → lihat decoder mana yang respond
- Gerakkan slider channel 21 → lihat decoder mana yang respond
```

**Kalau decoder tidak respond di channel yang benar:**
→ Address decoder fisik perlu diubah sesuai patch Sunlite

---

## Solusi 2: Matikan Demo/Standalone Mode

### Decoder Mode Options:
| Mode | Behavior | Setting |
|------|----------|---------|
| **DMX Mode** ✅ | Hanya ikut DMX signal dari controller | Ini yang BENAR |
| **Standalone/Auto** ❌ | Jalan sendiri dengan program internal | MATIKAN ini |
| **Sound Active** ❌ | Ikut beat musik via mic internal | MATIKAN ini |
| **Master/Slave** | Ikut decoder master | Jarang dipakai |

### Cara Set ke DMX Mode:

#### Via DIP Switch (cek manual decoder):
Biasanya ada DIP switch khusus mode:
```
Contoh (tergantung brand):
Switch 9: OFF = DMX Mode
Switch 9: ON = Standalone Mode
Switch 10: OFF/ON = Speed/Sound

Set switch 9-10 ke OFF untuk DMX Mode murni
```

#### Via Menu Button:
```
1. Tekan tombol MENU di decoder beberapa detik
2. Navigasi ke menu "MODE" atau "d001" (tergantung brand)
3. Pilih "DMX" atau "dMX" atau "d512"
4. Tekan ENTER untuk save
5. Exit menu
```

#### Via Power Cycle:
```
1. Matikan power decoder
2. Set DIP switch ke DMX mode (cek manual)
3. Nyalakan power
4. Decoder akan boot di DMX mode
```

---

## Solusi 3: Verifikasi Channel Mapping

Setiap decoder punya **channel profile** berbeda. Contoh:

### Decoder RGB 3-Channel:
- Ch1 = Red (0-255)
- Ch2 = Green (0-255)
- Ch3 = Blue (0-255)

### Decoder RGBW 6-Channel:
- Ch1 = Red
- Ch2 = Green
- Ch3 = Blue
- Ch4 = White
- Ch5 = Dimmer/Master
- Ch6 = Strobe/Speed

### Decoder dengan Built-in Programs:
- Ch1 = Program Select (1-10 = prog 1-10)
- Ch2 = Speed
- Ch3 = Brightness

**ACTION:** Cek manual decoder untuk tahu channel mapping yang benar!

### Test Channel Mapping:

```
1. Sunlite → DMX Monitor
2. Set channel 1 ke 255 → lihat apa yang terjadi di decoder
3. Set channel 1 ke 0, channel 2 ke 255 → lihat apa yang terjadi
4. Dst untuk semua channel

Catat hasilnya:
- Channel X = fungsi apa di decoder
```

Lalu sesuaikan fixture profile di Sunlite agar match.

---

## Solusi 4: Reset Decoder ke Factory

Kalau decoder stuck atau bermasalah:

### Hard Reset Decoder:
```
1. Matikan power decoder
2. Set semua DIP switch ke OFF
3. Tunggu 30 detik
4. Set DIP switch:
   - Address: 001 (switch 1 ON, sisanya OFF)
   - Mode: DMX (switch 9-10 OFF)
5. Nyalakan power
6. Test dari Sunlite
```

---

## Debug Checklist

### Hardware Level:
- [ ] Decoder dapat power (LED nyala)
- [ ] Kabel DMX tersambung benar (Arnet OUT → Decoder IN)
- [ ] LED DMX decoder kedip-kedip (terima signal)
- [ ] DIP switch address sudah di-set (catat angkanya)
- [ ] DIP switch mode = DMX Mode (bukan Standalone)

### Sunlite Level:
- [ ] DMX Output enabled di Settings
- [ ] Fixture sudah di-patch dengan address yang benar
- [ ] Universe match (biasanya Universe 1)
- [ ] DMX Monitor menunjukkan nilai berubah saat slider digerakkan
- [ ] Blackout di Sunlite tidak aktif (Grand Master slider di atas)

### Test Level:
- [ ] Test manual slider di DMX Monitor
- [ ] Channel 1-10 control decoder 1
- [ ] Channel 11-20 control decoder 2
- [ ] Channel 21-30 control decoder 3
- [ ] Tidak ada channel yang auto nyala sendiri

---

## Contoh Konfigurasi 3 Decoder

### Physical Setup:
```
Arnet DMX OUT
  ↓
Decoder 1 (Address 001) → Lampu Circle II
  ↓ DMX THRU
Decoder 2 (Address 011) → Lampu Circle 1
  ↓ DMX THRU
Decoder 3 (Address 021) → Lampu Flower II
  ↓ (optional terminator 120 ohm)
```

### DIP Switch Settings:
```
Decoder 1: Address 001
[ON][OFF][OFF][OFF][OFF][OFF][OFF][OFF][OFF][OFF]
 1   2    4    8   16  32  64  128  -   -

Decoder 2: Address 011
[ON][ON][OFF][ON][OFF][OFF][OFF][OFF][OFF][OFF]
 1   2    4    8   16  32  64  128  -   -
(1+2+8=11)

Decoder 3: Address 021
[ON][OFF][ON][OFF][ON][OFF][OFF][OFF][OFF][OFF]
 1   2    4    8   16  32  64  128  -   -
(1+4+16=21)
```

### Sunlite Patch:
```
LAMPU CIRCLE II → Universe 1, Address 1, Ch 1-10
LAMPU CIRCLE 1  → Universe 1, Address 11, Ch 11-20
LAMPU FLOWER II → Universe 1, Address 21, Ch 21-30
```

---

## Troubleshooting Quick Reference

| Problem | Solution |
|---------|----------|
| Decoder kedip tapi tidak respond | Cek DMX address, harus match Sunlite patch |
| Decoder nyala sendiri | Matikan Standalone mode via DIP switch/menu |
| Hanya decoder 1 yang berfungsi | Decoder lain address-nya bentrok atau salah |
| Effect/warna salah | Channel mapping salah, cek fixture profile |
| Semua decoder nyala bareng | Address bentrok, set address berbeda |
| Decoder respond tapi delayed | Signal quality jelek, cek kabel/terminator |

---

## Jika Masih Stuck

Kasih info berikut untuk debugging lebih lanjut:
1. **Brand/model decoder** (misal: LTech, DMXKing, Chauvet)
2. **Berapa channel decoder** (3ch, 6ch, 10ch?)
3. **Address yang di-set di DIP switch** (foto/catat)
4. **Mode DIP switch** (DMX, Standalone, Sound?)
5. **Screenshot Sunlite patch** (menu Patch)
6. **Test result dari DMX Monitor** (channel berapa yang bikin decoder nyala)
