# 🔧 DECODER ADDRESS - 24 CHANNEL (11 Decoders)

## 📍 ADDRESS TABLE:

| Decoder | Address | Channels | Binary Address |
|---------|---------|----------|----------------|
| 1       | 1       | 1-24     | 00000001       |
| 2       | 25      | 25-48    | 00011001       |
| 3       | 49      | 49-72    | 00110001       |
| 4       | 73      | 73-96    | 01001001       |
| 5       | 97      | 97-120   | 01100001       |
| 6       | 121     | 121-144  | 01111001       |
| 7       | 145     | 145-168  | 10010001       |
| 8       | 169     | 169-192  | 10101001       |
| 9       | 193     | 193-216  | 11000001       |
| 10      | 217     | 217-240  | 11011001       |
| 11      | 241     | 241-264  | 11110001       |

---

## 🔧 DIP SWITCH SETTINGS:

### Decoder 1 (Address 1):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  OFF
Switch 5:  OFF
Switch 6:  OFF
Switch 7:  OFF
Switch 8:  OFF
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 00000001 = **1**

---

### Decoder 2 (Address 25):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  ON
Switch 5:  ON
Switch 6:  OFF
Switch 7:  OFF
Switch 8:  OFF
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 00011001 = **25**

---

### Decoder 3 (Address 49):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  OFF
Switch 5:  ON
Switch 6:  ON
Switch 7:  OFF
Switch 8:  OFF
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 00110001 = **49**

---

### Decoder 4 (Address 73):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  ON
Switch 5:  OFF
Switch 6:  OFF
Switch 7:  ON
Switch 8:  OFF
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 01001001 = **73**

---

### Decoder 5 (Address 97):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  OFF
Switch 5:  OFF
Switch 6:  ON
Switch 7:  ON
Switch 8:  OFF
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 01100001 = **97**

---

### Decoder 6 (Address 121):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  ON
Switch 5:  ON
Switch 6:  ON
Switch 7:  ON
Switch 8:  OFF
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 01111001 = **121**

---

### Decoder 7 (Address 145):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  OFF
Switch 5:  ON
Switch 6:  OFF
Switch 7:  OFF
Switch 8:  ON
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 10010001 = **145**

---

### Decoder 8 (Address 169):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  ON
Switch 5:  OFF
Switch 6:  ON
Switch 7:  OFF
Switch 8:  ON
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 10101001 = **169**

---

### Decoder 9 (Address 193):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  OFF
Switch 5:  OFF
Switch 6:  OFF
Switch 7:  ON
Switch 8:  ON
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 11000001 = **193**

---

### Decoder 10 (Address 217):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  ON
Switch 5:  ON
Switch 6:  OFF
Switch 7:  ON
Switch 8:  ON
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 11011001 = **217**

---

### Decoder 11 (Address 241):
```
Switch 1:  ON
Switch 2:  OFF
Switch 3:  OFF
Switch 4:  OFF
Switch 5:  ON
Switch 6:  ON
Switch 7:  ON
Switch 8:  ON
Switch 9:  OFF
Switch 10: OFF
```
**Binary**: 11110001 = **241**

---

## 📝 NOTES:

- **Switch 1** = LSB (Least Significant Bit) = 2^0 = 1
- **Switch 2** = 2^1 = 2
- **Switch 3** = 2^2 = 4
- **Switch 4** = 2^3 = 8
- **Switch 5** = 2^4 = 16
- **Switch 6** = 2^5 = 32
- **Switch 7** = 2^6 = 64
- **Switch 8** = 2^7 = 128
- **Switch 9** = 2^8 = 256
- **Switch 10** = MSB = 2^9 = 512

**Formula**: Address = Σ (Switch_n × 2^(n-1)) where Switch = ON (1) or OFF (0)

---

## ✅ VERIFICATION:

Pas upload firmware dan klik START, check Serial Monitor:
```
BUILD UP: Ch 1 ON      ← Decoder 1 start
BUILD UP: Ch 25 ON     ← Decoder 2 start
BUILD UP: Ch 49 ON     ← Decoder 3 start
BUILD UP: Ch 73 ON     ← Decoder 4 start
BUILD UP: Ch 97 ON     ← Decoder 5 start
BUILD UP: Ch 121 ON    ← Decoder 6 start
BUILD UP: Ch 145 ON    ← Decoder 7 start
BUILD UP: Ch 169 ON    ← Decoder 8 start
BUILD UP: Ch 193 ON    ← Decoder 9 start
BUILD UP: Ch 217 ON    ← Decoder 10 start
BUILD UP: Ch 241 ON    ← Decoder 11 start
```

Kalau decoder nya nyala sesuai urutan = **ADDRESS CORRECT!** ✅

Kalau ada yang loncat/skip = Address salah, cek DIP switches!

---

## 🔧 SET ADDRESS STEP-BY-STEP:

1. **Power OFF** decoder
2. **Set DIP switches** sesuai tabel di atas
3. **Double check** switch positions
4. **Power ON** decoder
5. **Test** dengan firmware (klik START SHOW)
6. **Verify** di Serial Monitor

Ulangi untuk semua 11 decoder!

---

✅ **ADDRESS SETTINGS READY!**
