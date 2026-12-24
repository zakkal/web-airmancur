# ✅ WIRING BARU - GPIO 32/33 untuk DFPlayer

## 🔧 PERUBAHAN:

DFPlayer dipindah ke GPIO 32/33 (lebih aman, ga bentrok dengan DMX)

---

## 📌 WIRING LENGKAP:

### DFPlayer Mini → ESP32:
```
DFPlayer RX  → GPIO 32  ⬅️ PINDAH KE SINI!
DFPlayer TX  → GPIO 33  ⬅️ PINDAH KE SINI!
DFPlayer VCC → 5V
DFPlayer GND → GND
Speaker      → SPK+/SPK-
MicroSD      → Slot dengan file 001.mp3
```

### DMX Controller → ESP32:
```
DMX TX → GPIO 16  ✅ Tetap
DMX RX → GPIO 17  ✅ Tetap (optional)
DMX GND → GND
```

---

## 🎯 KENAPA PINDAH KE GPIO 32/33?

GPIO 25/26 terlalu deket dengan **DAC (Digital-to-Analog Converter)** ESP32, jadi sering bentrok dengan DMX library yang pakai interrupt.

GPIO 32/33 lebih "clean" dan jarang dipake internal ESP32.

---

## 📋 LANGKAH-LANGKAH:

### 1. **LEPAS DFPlayer dari GPIO 25/26**

### 2. **PASANG ke GPIO 32/33:**
- DFPlayer RX → GPIO 32
- DFPlayer TX → GPIO 33

### 3. **UPLOAD CODE** `standalone_working.ino`

### 4. **TEST:**
- Ketik `1` di Serial Monitor
- Harusnya pompa nyala + musik keluar! 🎉

---

## ✅ EXPECTED OUTPUT:

```
========================================
STANDALONE FOUNTAIN - WORKING VERSION
========================================

Setting up DMX...
  TX: GPIO 16, RX: GPIO 17
✓ DMX Ready

Setting up DFPlayer...
  RX: GPIO 32, TX: GPIO 33
✓ DFPlayer Ready
  Volume: 25/30

========================================
✓ READY!
========================================
```

---

## 🔥 KALO MASIH GAGAL:

1. **Cek MicroSD:** Ada file `001.mp3`?
2. **Cek Power:** DFPlayer dapat 5V stabil?
3. **Cek Speaker:** Tersambung ke SPK+/SPK-?
4. **Cek Wiring:** RX/TX kebalik?

---

**Good luck!** 🚀
