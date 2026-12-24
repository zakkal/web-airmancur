# ⚠️ DECODER GA NYAMBUNG? START DI SINI!

## Problem: Decoder tidak konek ke MAX3485

---

## SOLUSI: Upload File Test Ini Dulu

### 1️⃣ Upload `test_jambi_dmx.ino`

```
Arduino IDE → Open → test_jambi_dmx.ino → Upload
```

### 2️⃣ Buka Serial Monitor (115200)

Harus muncul:
```
✓ DMX driver installed
✓ Pins configured  
✓ DMX task started on Core 0
```

### 3️⃣ Test Command

Ketik di Serial Monitor:

- **`1`** → Test Decoder 1 (address 1)
- **`2`** → Test Decoder 2 (address 31)
- **`3`** → Test Decoder 3 (address 61)
- **`4`** → Test Decoder 4 (address 91)
- **`a`** → Test ALL decoders sekaligus ← **COBA INI DULU**
- **`s`** → Stop (all OFF)

### 4️⃣ Yang Harus Terjadi

Ketik **`a`** → **SEMUA 4 decoder LED harus ON** (solid, tidak kedip)

---

## ✅ Kalau Berhasil

**Semua decoder LED ON?** → Hardware OK! 

**Next:** Upload file `standalone_jambi.ino` yang sebenarnya

---

## ❌ Kalau Gagal

**Decoder LED OFF?** → Ada masalah hardware

**Cek:**
1. Wiring MAX3485 (ESP32 GPIO 16 → MAX3485 DI)
2. Kabel DMX A/B ke decoder
3. DIP switch decoder (1, 31, 61, 91)
4. Terminator ON **hanya di Decoder 4**

**Baca:** `DEBUG_GUIDE.md` untuk troubleshooting lengkap

---

## Kenapa Harus Test Dulu?

File test ini **lebih simple** = lebih gampang debug kalau ada masalah hardware.

Kalau file test berhasil, baru upload file choreography lengkap.

---

**UPLOAD DAN TEST SEKARANG!** 🔧
