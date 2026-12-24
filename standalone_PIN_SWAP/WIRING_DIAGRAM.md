# WIRING UNTUK PIN SWAP VERSION

## ⚠️ PENTING: UBAH WIRING!

### DFPlayer Mini → ESP32:
```
DFPlayer RX  → GPIO 16 (ESP32)  <-- PINDAH dari GPIO 25
DFPlayer TX  → GPIO 17 (ESP32)  <-- PINDAH dari GPIO 26
DFPlayer VCC → 5V
DFPlayer GND → GND
Speaker      → SPK+/SPK-
MicroSD      → Slot dengan 001.mp3
```

### DMX Controller → ESP32:
```
DMX TX → GPIO 25 (ESP32)  <-- PINDAH dari GPIO 16
DMX RX → GPIO 26 (ESP32)  <-- PINDAH dari GPIO 17 (optional)
DMX GND → GND
```

---

## 🔧 KENAPA PINDAH PIN?

GPIO 16/17 adalah **STANDARD UART2** di ESP32, jadi lebih reliable untuk DFPlayer.

GPIO 25/26 dipakai untuk DMX (DMX lebih flexible soal pin).

---

## 📋 CARA UPLOAD:

1. **LEPAS semua kabel dari ESP32**
2. **Upload code** `standalone_PIN_SWAP.ino`
3. **Pasang kabel sesuai diagram di atas**
4. **Power ESP32**
5. **Buka Serial Monitor 115200 baud**

---

## ✅ EXPECTED OUTPUT:

```
========================================
STANDALONE FOUNTAIN - PIN SWAP!
========================================
DFPlayer: GPIO 16/17 (UART2)
DMX: GPIO 25 (moved)
========================================

Setting up DFPlayer...
  RX: GPIO 16, TX: GPIO 17 (UART2)
OK DFPlayer Ready

Setting up DMX...
  TX: GPIO 25
OK DMX Ready

========================================
READY!
========================================
```

Kalo muncul **"OK DFPlayer Ready"** = **BERHASIL!** 🎉
