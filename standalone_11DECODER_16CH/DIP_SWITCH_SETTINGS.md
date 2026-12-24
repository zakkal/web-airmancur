# 🔧 DIP SWITCH CONFIGURATION - 11 DECODERS

## 📋 CARA BACA DIP SWITCH

Decoder DMX biasanya punya **9-10 DIP switch** untuk set DMX address (1-512).

**Format**: Binary → Decimal
- **ON** = 1
- **OFF** = 0

**Bit values** (dari kanan ke kiri):
```
DIP:  9   8   7   6   5   4   3   2   1
Bit: 256 128  64  32  16  8   4   2   1
```

**Cara hitung**: Jumlahkan semua bit yang ON

---

## 🎯 DIP SWITCH SETTINGS PER DECODER

### DECODER 1 - Address **1**
```
Target: DMX Address 1

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF OFF OFF OFF OFF OFF OFF OFF ON]
 
Binary: 000000001
Calculation: 1 = 1
DMX Address: 1 ✅
```

---

### DECODER 2 - Address **17**
```
Target: DMX Address 17

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF OFF OFF OFF ON OFF OFF OFF ON]

Binary: 000010001
Calculation: 16 + 1 = 17
DMX Address: 17 ✅
```

---

### DECODER 3 - Address **33**
```
Target: DMX Address 33

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF OFF OFF OFF ON OFF OFF OFF ON]
       + 32 (DIP 6)
[OFF OFF OFF ON OFF OFF OFF OFF ON]

Binary: 000100001
Calculation: 32 + 1 = 33
DMX Address: 33 ✅
```

---

### DECODER 4 - Address **49**
```
Target: DMX Address 49

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF OFF OFF ON ON OFF OFF OFF ON]

Binary: 000110001
Calculation: 32 + 16 + 1 = 49
DMX Address: 49 ✅
```

---

### DECODER 5 - Address **65**
```
Target: DMX Address 65

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF OFF ON OFF OFF OFF OFF OFF ON]

Binary: 001000001
Calculation: 64 + 1 = 65
DMX Address: 65 ✅
```

---

### DECODER 6 - Address **81**
```
Target: DMX Address 81

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF OFF ON OFF ON OFF OFF OFF ON]

Binary: 001010001
Calculation: 64 + 16 + 1 = 81
DMX Address: 81 ✅
```

---

### DECODER 7 - Address **97**
```
Target: DMX Address 97

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF OFF ON ON OFF OFF OFF OFF ON]

Binary: 001100001
Calculation: 64 + 32 + 1 = 97
DMX Address: 97 ✅
```

---

### DECODER 8 - Address **113**
```
Target: DMX Address 113

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF OFF ON ON ON OFF OFF OFF ON]

Binary: 001110001
Calculation: 64 + 32 + 16 + 1 = 113
DMX Address: 113 ✅
```

---

### DECODER 9 - Address **129**
```
Target: DMX Address 129

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF ON OFF OFF OFF OFF OFF OFF ON]

Binary: 010000001
Calculation: 128 + 1 = 129
DMX Address: 129 ✅
```

---

### DECODER 10 - Address **145**
```
Target: DMX Address 145

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF ON OFF OFF ON OFF OFF OFF ON]

Binary: 010010001
Calculation: 128 + 16 + 1 = 145
DMX Address: 145 ✅
```

---

### DECODER 11 - Address **161** (7 channels only!)
```
Target: DMX Address 161

DIP Switch (kanan ke kiri):
 9  8  7  6  5  4  3  2  1
[OFF ON OFF ON OFF OFF OFF OFF ON]

Binary: 010100001
Calculation: 128 + 32 + 1 = 161
DMX Address: 161 ✅
```

---

## 📊 QUICK REFERENCE TABLE

| Decoder | Address | DIP 1 | DIP 2 | DIP 3 | DIP 4 | DIP 5 | DIP 6 | DIP 7 | DIP 8 | DIP 9 |
|---------|---------|-------|-------|-------|-------|-------|-------|-------|-------|-------|
| **1** | 1 | **ON** | OFF | OFF | OFF | OFF | OFF | OFF | OFF | OFF |
| **2** | 17 | **ON** | OFF | OFF | OFF | **ON** | OFF | OFF | OFF | OFF |
| **3** | 33 | **ON** | OFF | OFF | OFF | OFF | **ON** | OFF | OFF | OFF |
| **4** | 49 | **ON** | OFF | OFF | OFF | **ON** | **ON** | OFF | OFF | OFF |
| **5** | 65 | **ON** | OFF | OFF | OFF | OFF | OFF | **ON** | OFF | OFF |
| **6** | 81 | **ON** | OFF | OFF | OFF | **ON** | OFF | **ON** | OFF | OFF |
| **7** | 97 | **ON** | OFF | OFF | OFF | OFF | **ON** | **ON** | OFF | OFF |
| **8** | 113 | **ON** | OFF | OFF | OFF | **ON** | **ON** | **ON** | OFF | OFF |
| **9** | 129 | **ON** | OFF | OFF | OFF | OFF | OFF | OFF | **ON** | OFF |
| **10** | 145 | **ON** | OFF | OFF | OFF | **ON** | OFF | OFF | **ON** | OFF |
| **11** | 161 | **ON** | OFF | OFF | OFF | OFF | **ON** | OFF | **ON** | OFF |

---

## 🎯 PATTERN YANG TERLIHAT

Perhatikan **DIP 1** selalu **ON** untuk semua decoder (karena address ganjil semua: 1, 17, 33, dst)

**Address Pattern**:
```
1   = 1
17  = 16 + 1
33  = 32 + 1
49  = 32 + 16 + 1
65  = 64 + 1
81  = 64 + 16 + 1
97  = 64 + 32 + 1
113 = 64 + 32 + 16 + 1
129 = 128 + 1
145 = 128 + 16 + 1
161 = 128 + 32 + 1
```

---

## 🔍 CARA VERIFIKASI SETTING

### Method 1: LED Indicator
Banyak decoder punya LED indicator untuk address. Kalau salah, LED akan flash code tertentu.

### Method 2: DMX Tester
Pakai DMX controller/tester, kirim signal ke address tertentu, cek decoder mana yang respond.

### Method 3: ESP32 Test
Upload firmware, run Show 1, harusnya decoder nyala sesuai pattern. Kalau decoder salah tempat, pattern akan berantakan.

---

## ⚠️ IMPORTANT NOTES

1. **DIP numbering**: Beberapa decoder nomor DIP dari kanan, beberapa dari kiri. **CEK LABEL DI DECODER!**
2. **10-bit vs 9-bit**: Decoder lama 9-bit (max address 512), baru 10-bit (max 1024). Sistem ini pakai max 161, aman keduanya.
3. **Test sebelum install**: Set address, test dengan DMX tester dulu sebelum pasang ke system besar.
4. **Label decoder**: Setelah set, kasih label "Decoder 1 - Addr 1" dll biar gak lupa.

---

## 🛠️ TROUBLESHOOTING

### Decoder tidak merespon:
- ✅ Cek power decoder
- ✅ Cek DMX cable (DATA+, DATA-, GND)
- ✅ Cek DIP switch setting
- ✅ Cek dengan DMX tester

### Decoder respond di address salah:
- ❌ DIP switch salah → Cek tabel di atas
- ❌ DIP numbering terbalik → Cek label di decoder

### Multiple decoder respond address sama:
- ❌ 2 decoder set address yang sama → Set ulang

---

## 📸 VISUAL GUIDE

### DIP Switch Position (Example)

**Decoder 5 (Address 65)**:
```
     [Decoder DMX 16CH]
     
DIP: 1  2  3  4  5  6  7  8  9
    ━━━━━━━━━━━━━━━━━━━━━━━━━
    |█|  |  |  |  |  |█|  |  |
    ━━━━━━━━━━━━━━━━━━━━━━━━━
    ON OFF OFF OFF OFF OFF ON OFF OFF
     1   2   4   8  16  32  64 128 256
     
Address = 1 + 64 = 65 ✅
```

---

**Print guide ini dan tempel di dekat decoder untuk referensi!** 📋
