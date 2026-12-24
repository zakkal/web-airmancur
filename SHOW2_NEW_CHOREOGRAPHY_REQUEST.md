# 🎭 SHOW 2 - NEW CHOREOGRAPHY REQUEST
## Duration: 3:14 (194 detik)

---

## 📋 CHOREOGRAPHY DETAIL

### **00:02 - 00:13** | LONCAT BARENGAN (11 detik)
```
Decoders: 1, 2, 3, 4, 6, 7, 8, 10
Pattern: LONCAT (nyala semua channel, loncat-loncat per 1 detik)

Detail:
- Dec 1: Ch 1-16 ALL ON → LONCAT
- Dec 2: Ch 1-16 ALL ON → LONCAT
- Dec 3: Ch 1-16 ALL ON → LONCAT
- Dec 4: Ch 1-16 ALL ON → LONCAT
- Dec 6: Ch 1-16 ALL ON → LONCAT
- Dec 7: Ch 1-16 ALL ON → LONCAT
- Dec 8: Ch 1-16 ALL ON → LONCAT
- Dec 10: Ch 1-14 ON (Ch 15, 16 OFF!) → LONCAT

Timing: Loncat per 1 detik (ON → OFF → ON → OFF)
```

---

### **00:14 - 00:17** | LONCAT SPECIFIC CHANNELS (3 detik)
```
Channels:
- Dec 9: Ch 10, 13, 16
- Dec 11: Ch 4
- Dec 9: Ch 8

Pattern: LONCAT (nyala nembak per 1 detik)
Timing: 1 detik cycle
```

---

### **00:18 - 00:21** | LONCAT MIX (3 detik)
```
Channels:
- Dec 9: Ch 9
- Dec 11: Ch 3
- Dec 10: Ch 10

Pattern: LONCAT semua per 1 detik
Note: "kurang enak badan" → saya interpret sebagai LONCAT biasa
```

---

### **00:22 - 00:27** | RUNNING + STATIC (5 detik)
```
Running Decoders: 4 → 7 → 6 (sequential order)
Pattern: RUNNING (berurutan per channel)

Static Channels (nyala terus):
- Dec 8: Ch 16 (ON terus)
- Dec 11: Ch 14 (ON terus)

Detail:
1. Dec 4: Ch 1 → 2 → 3 → ... → 16 (running)
2. Dec 7: Ch 1 → 2 → 3 → ... → 16 (running)
3. Dec 6: Ch 1 → 2 → 3 → ... → 16 (running)

Sementara Dec 8 Ch 16 dan Dec 11 Ch 14 tetap nyala
```

---

### **00:28 - 00:43** | STATIC MIX (15 detik)
```
Channels (semua nyala terus, tidak berubah):
- Dec 9: Ch 1, 2, 9
- Dec 11: Ch 12, 13, 3, 1, 2, 6, 7
- Dec 10: Ch 1, 15

Pattern: Static (hold, tidak berubah)
Duration: 15 detik
```

---

### **00:53 - 00:55** | LONCAT DEC 1 & 2 (2 detik)
```
Decoders: 1, 2
Pattern: LONCAT (ALL channels)

Detail:
- Dec 1: Ch 1-16 LONCAT
- Dec 2: Ch 1-16 LONCAT
```

---

### **01:00 (di menit 1)** | LONCAT + TAMBAH CHANNELS
```
Continue dari 00:53-00:55, plus tambah:

Additional Static Channels:
- Dec 8: Ch 16
- Dec 11: Ch 14, 15, 16, 1, 2, 4, 5, 6, 7
- Dec 10: Ch 15, 16, 1, 2

Pattern:
- Dec 1, 2: tetap LONCAT
- Channels tambahan: Static ON
```

---

### **01:00 - 01:10** | TRIPLE RUNNING (10 detik) 🔥
```
Group 1: Dec 4, 7, 6 (RUNNING)
- Dec 4: Ch 1 → 2 → 3 → ... → 16 (sequential)
- Dec 7: Ch 1 → 2 → 3 → ... → 16 (sequential)
- Dec 6: Ch 1 → 2 → 3 → ... → 16 (sequential)

Group 2: Dec 1, 2, 3 (RUNNING)
- Dec 1: Ch 1 → 2 → 3 → ... → 16 (sequential)
- Dec 2: Ch 1 → 2 → 3 → ... → 16 (sequential)
- Dec 3: Ch 1 → 2 → 3 → ... → 16 (sequential)

Group 3: Dec 8, 10 (RUNNING)
- Dec 8: Ch 1 → 2 → 3 → ... → 16 (sequential)
- Dec 10: Ch 1 → 2 → ... → 14 (Ch 15, 16 OFF!)

TOTAL: 8 decoders running bersamaan!
```

**🔥 SPECIAL NOTE - Decoder 10 di Section RUNNING:**
```
Dec 10 saat RUNNING:
✅ Ch 1: ON (ikut running!)
✅ Ch 2: ON
✅ Ch 3: ON
...
✅ Ch 14: ON
❌ Ch 15: OFF (tidak ikut running)
❌ Ch 16: OFF (tidak ikut running)

Jadi Dec 10 running dari Ch 1 sampai Ch 14 saja!
Ch 15 dan 16 tetap OFF!
```

---

### **01:10 - 03:02** | LOOP
```
Pattern: Ulangi dari 00:02 - 01:10
Duration: 112 detik
```

---

### **03:02 - 03:04** | FINALE
```
ALL DECODERS ON MAXIMUM
- Dec 1-9, 11: Ch 1-16 ALL ON
- Dec 10: Ch 1-14 ON (Ch 15, 16 OFF!)
Hold 2 detik
```

---

### **03:04** | END
```
ALL OFF
```

---

## ⚠️ ATURAN KHUSUS - DECODER 10

### **Case 1: LONCAT / STATIC (00:02-00:13, dst)**
```
Dec 10: Ch 1-14 ON, Ch 15-16 OFF
```

### **Case 2: RUNNING (01:00-01:10)**
```
Dec 10: Running dari Ch 1 → 2 → 3 → ... → 14
        Ch 15 dan 16 TIDAK IKUT RUNNING (selalu OFF)

Contoh:
Time    | Dec 10 State
--------|------------------------------------------
01:00.0 | Ch 1 ON, Ch 2-16 OFF
01:00.1 | Ch 1-2 ON (atau Ch 1 OFF, Ch 2 ON, tergantung mode)
01:00.2 | Ch 1-3 ON (atau hanya Ch 3 ON)
...
01:00.x | Ch 1-14 ON (atau hanya Ch 14 ON)
        | Ch 15, 16 tetap OFF sepanjang running!
```

---

## ❓ PERTANYAAN UNTUK KONFIRMASI

### 1. Running Mode di 01:00-01:10:
**Pilih salah satu:**

**A. SEQUENTIAL (1 channel nyala, lainnya mati)**
```
Time | Dec 4
-----|----------
0.0  | Ch1=ON, Ch2-16=OFF
0.1  | Ch1=OFF, Ch2=ON, Ch3-16=OFF
0.2  | Ch1-2=OFF, Ch3=ON, Ch4-16=OFF
```

**B. ACCUMULATIVE (channel tetap nyala)**
```
Time | Dec 4
-----|----------
0.0  | Ch1=ON
0.1  | Ch1+2=ON
0.2  | Ch1+2+3=ON
...
1.0  | Ch1-16 ALL ON
```

**Yang mana yang kamu mau?**

---

### 2. Timing di 00:28-00:43:
Channels static hold selama 15 detik?

---

### 3. Section 00:53-01:00:
- 00:53-00:55: Dec 1,2 LONCAT
- 00:55-01:00: Dec 1,2 LONCAT + tambah static channels?

Atau maksudnya:
- 00:53-01:00: Dec 1,2 LONCAT terus, lalu di 01:00 baru tambah channels?

---

## 📊 SUMMARY DECODER USAGE

```
Dec 1:  00:02-00:13 (LONCAT), 00:53-01:00 (LONCAT), 01:00-01:10 (RUNNING)
Dec 2:  00:02-00:13 (LONCAT), 00:53-01:00 (LONCAT), 01:00-01:10 (RUNNING)
Dec 3:  00:02-00:13 (LONCAT), 01:00-01:10 (RUNNING)
Dec 4:  00:02-00:13 (LONCAT), 00:22-00:27 (RUNNING), 01:00-01:10 (RUNNING)
Dec 6:  00:02-00:13 (LONCAT), 00:22-00:27 (RUNNING), 01:00-01:10 (RUNNING)
Dec 7:  00:02-00:13 (LONCAT), 00:22-00:27 (RUNNING), 01:00-01:10 (RUNNING)
Dec 8:  00:02-00:13 (LONCAT), 00:22-00:27 (Ch16 static), 01:00-01:10 (RUNNING)
Dec 9:  00:14-00:17 (specific ch), 00:18-00:21 (Ch9), 00:28-00:43 (Ch1,2,9)
Dec 10: 00:02-00:13 (LONCAT Ch1-14), 00:18-00:21 (Ch10), 00:28-00:43 (Ch1,15), 01:00-01:10 (RUNNING Ch1-14)
Dec 11: 00:14-00:17 (Ch4), 00:18-00:21 (Ch3), 00:22-00:27 (Ch14 static), 00:28-00:43 (mix), 01:00+ (mix)
```

---

## 🔄 NEXT STEP

Confirm dulu:
1. Running mode: Sequential atau Accumulative?
2. Timing 00:53-01:00 yang benar?
3. Ada yang perlu diubah?

Kalau sudah OK semua, saya generate code-nya! 🚀
