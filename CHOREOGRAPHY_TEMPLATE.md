# 🎵 CHOREOGRAPHY TEMPLATE - POMPA 11 DECODER

## 📋 ISI TEMPLATE INI UNTUK BUAT SHOW BARU

Copy template di bawah, isi sesuai keinginan kamu, terus kasih ke saya!

---

## ⚙️ HARDWARE CONFIGURATION

**Total Decoders**: 11
**Channel Configuration**:
```
Decoder 1:  16 channels (DMX address: 1)
Decoder 2:  16 channels (DMX address: 17)
Decoder 3:  16 channels (DMX address: 33)
Decoder 4:  16 channels (DMX address: 49)
Decoder 5:  16 channels (DMX address: 65)
Decoder 6:  16 channels (DMX address: 81)
Decoder 7:  16 channels (DMX address: 97)
Decoder 8:  16 channels (DMX address: 113)
Decoder 9:  16 channels (DMX address: 129)
Decoder 10: 16 channels (DMX address: 145)
Decoder 11: 7 channels (DMX address: 161)
```

**TOTAL**: 167 channels

---

## 🎬 SHOW CONFIGURATION

**Show Number**: 2 (atau 1, 3, dst)
**Show Name**: [ISI NAMA SHOW, misal: "BUNGONG JEUMPA"]
**Duration**: [ISI DURASI, misal: 3:30 atau 210 detik]
**Audio File**: [ISI NAMA FILE, misal: "BUNGONG JEUMPA.mp3"]

---

## 🎭 PATTERN TIMELINE

Format: `[WAKTU] → [DECODER YANG NYALA] → [KETERANGAN]`

**Contoh isian**:
```
0:00 - 0:15 → Decoder 1,2,3 → Intro bertahap
0:16 - 0:30 → Decoder 4,5,6 → Lanjut ke tengah
0:31 - 0:45 → ALL → Semua nyala
0:46 - 1:00 → Random 1-9 (NO 10,11) → Acak kecuali highlight
1:01 - 1:15 → Decoder 10,11 → Highlight aja
1:16 - 1:30 → ALL except 10,11 → Semua kecuali highlight
1:31 - 1:45 → Decoder 1,3,5,7,9 → Ganjil aja
1:46 - 2:00 → Decoder 2,4,6,8,10 → Genap aja
2:01 - 2:15 → Decoder 10,11 → Highlight lagi
2:16 - 2:30 → Random 1-9 → Acak
2:31 - 2:45 → ALL → Grand build-up
2:46 - 2:50 → OFF → Pause dramatis
2:51 - 3:00 → ALL → Grand finale!
```

---

## 📝 ISI PATTERN KAMU DI SINI

**Show**: [ISI NOMOR SHOW]
**Name**: [ISI NAMA]
**Duration**: [ISI DURASI dalam format M:SS, misal 3:30]
**Audio**: [ISI NAMA FILE MP3]

**Timeline Pattern**:
```
[WAKTU] → [DECODER] → [KETERANGAN]

Contoh:
0:00 - 0:20 → Decoder 1,2,3 → Intro pelan
0:21 - 0:40 → Decoder 4,5,6 → Build up
0:41 - 1:00 → ALL → Climax pertama
...
[ISI SENDIRI]
```

---

## 🎨 PATTERN OPTIONS (Pilih yang kamu mau)

### 1. **Specific Decoders** (decoder tertentu)
Format: `Decoder 1,2,3` atau `Decoder 10,11`
- Hanya decoder yang disebutkan yang nyala
- Contoh: `Decoder 1,2,3` → Cuma decoder 1, 2, dan 3

### 2. **ALL** (semua decoder)
Format: `ALL`
- Semua 11 decoder nyala (167 channels)
- Contoh: `ALL` → Semua pompa nyala

### 3. **ALL except** (semua kecuali)
Format: `ALL except 10,11` atau `ALL except 1,2,3`
- Semua nyala kecuali yang disebutkan
- Contoh: `ALL except 10,11` → Decoder 1-9 aja

### 4. **Random** (acak dari list)
Format: `Random 1-9` atau `Random 1,3,5,7,9`
- Nyalain acak dari decoder yang disebutkan
- Pattern berganti setiap 2-4 detik (relay safe)
- Contoh: `Random 1-9` → Acak decoder 1 sampai 9

### 5. **Odd/Even** (ganjil/genap)
Format: `Odd` atau `Even`
- Odd = Decoder 1,3,5,7,9,11
- Even = Decoder 2,4,6,8,10

### 6. **Sparkle** (nyala kedip-kedip acak)
Format: `Sparkle 1-5` atau `Sparkle ALL`
- Tiap channel 50% chance nyala
- Pattern berganti tiap 2 detik
- Contoh: `Sparkle 10,11` → Decoder 10 dan 11 sparkle

### 7. **Wave/Chase** (gelombang)
Format: `Wave 1→11` atau `Chase 11→1`
- Nyala berurutan satu per satu
- Wave = maju, Chase = mundur
- Contoh: `Wave 1→11` → Nyala dari decoder 1 ke 11

### 8. **OFF** (semua mati)
Format: `OFF`
- Semua channel mati
- Bagus untuk pause dramatis

---

## 🕐 TIMING RULES

1. **Minimum interval**: 2 detik (relay safety!)
2. **Recommended**: 3-10 detik per section
3. **Fast changes**: Hanya untuk pattern Random/Sparkle
4. **Dramatic pause**: 1-2 detik OFF sebelum finale

---

## 💡 CONTOH LENGKAP - SHOW 2

**Show**: 2
**Name**: BUNGONG JEUMPA
**Duration**: 3:09 (189 detik)
**Audio**: BUNGONG JEUMPA.mp3

**Timeline**:
```
0:00 - 0:18 → Decoder 1,2,3 → Intro lembut 3 decoder depan
0:19 - 0:35 → Decoder 4,5,6 → Lanjut tengah
0:36 - 0:52 → Decoder 7,8,9 → Lanjut belakang
0:53 - 1:10 → ALL → Full power pertama
1:11 - 1:28 → Decoder 10,11 → Highlight solo
1:29 - 1:45 → Random 1-9 → Acak tanpa highlight
1:46 - 2:05 → Wave 1→11 → Gelombang maju
2:06 - 2:22 → Sparkle 10,11 → Highlight sparkle
2:23 - 2:40 → ALL except 10,11 → Semua kecuali highlight
2:41 - 2:55 → Random 1-11 → Semua acak
2:56 - 2:58 → OFF → Pause 2 detik
2:59 - 3:09 → ALL → Grand finale 10 detik!
```

---

## 🚀 CARA PAKAI TEMPLATE

1. **Copy template** di atas
2. **Isi Show Number, Name, Duration, Audio**
3. **Isi Timeline Pattern** sesuai keinginan
4. **Kasih ke saya** (paste di chat)
5. **Saya generate** PHP + firmware + show data
6. **Upload ke ESP32**
7. **Play dari MONAS Control!**

---

## 📌 TIPS

- **Decoder 10,11** = Biasanya untuk highlight/fokus
- **Decoder 1-9** = Background/supporting
- **Start slow, end big** = Pattern klasik yang bagus
- **Pause before finale** = Bikin dramatis!
- **Relay safe** = Jangan ganti terlalu cepat (<2 detik)

---

## ✅ TEMPLATE KOSONG - COPY & ISI INI

```
===========================================
SHOW CHOREOGRAPHY REQUEST
===========================================

Show Number: [2, 3, atau 4?]
Show Name: [ISI NAMA SHOW]
Duration: [M:SS format, misal 3:30]
Audio File: [nama file.mp3]

PATTERN TIMELINE:
-----------------
0:00 - 0:XX → [DECODER] → [KETERANGAN]
0:XX - 0:XX → [DECODER] → [KETERANGAN]
0:XX - 0:XX → [DECODER] → [KETERANGAN]
[ISI LEBIH BANYAK...]

...sampai akhir durasi...

X:XX - X:XX → [DECODER] → [FINALE!]
===========================================
```

**Paste template di atas dengan isian kamu, nanti saya buatin!** 🎯
