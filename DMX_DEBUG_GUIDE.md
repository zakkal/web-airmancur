# 🔧 DMX CONNECTION DEBUG GUIDE

## ❌ Problem: ESP32 tidak bisa connect ke Decoder via MAX485

Ini guide step-by-step untuk debug masalah DMX connection.

---

## 📋 CHECKLIST HARDWARE

### **1. MAX485 Module**
```
✅ Check ini dulu:
[ ] MAX485 mendapat power 3.3V atau 5V?
[ ] GND MAX485 terhubung ke GND ESP32?
[ ] LED indicator di MAX485 nyala?
```

### **2. Wiring ESP32 → MAX485**
```
Wiring yang BENAR:
ESP32 GPIO16 (TX)  →  MAX485 DI (Data Input)
ESP32 GPIO17 (RX)  →  MAX485 RO (Receiver Output)
ESP32 GPIO18 (EN)  →  MAX485 DE + RE (tied together!)
ESP32 GND          →  MAX485 GND
ESP32 3.3V/5V      →  MAX485 VCC
```

**⚠️ PENTING:** Pin DE dan RE di MAX485 HARUS dijumper jadi satu, lalu connect ke GPIO18!

### **3. Wiring MAX485 → Decoder**
```
DMX Standard Wiring:
MAX485 A  →  DMX+ (biasanya kabel HIJAU atau merah)
MAX485 B  →  DMX- (biasanya kabel PUTIH atau hitam)
GND       →  Common GND (optional tapi recommended)
```

**⚠️ COMMON MISTAKE:** Kalau A dan B terbalik, DMX tidak akan jalan! Coba swap kalau ga jalan.

### **4. Decoder Configuration**
```
Decoder 1:  Address = 1   (Channels 1-30)
Decoder 2:  Address = 31  (Channels 31-60)
Decoder 3:  Address = 61  (Channels 61-90)
Decoder 4:  Address = 91  (Channels 91-120)
Decoder 5:  Address = 121 (Channels 121-150)
Decoder 6:  Address = 151 (Channels 151-180)
Decoder 7:  Address = 181 (Channels 181-210)
Decoder 8:  Address = 211 (Channels 211-240)
Decoder 9:  Address = 241 (Channels 241-270)
```

**Set address via DIP switches** di decoder!

---

## 🧪 TESTING STEPS

### **Step 1: Upload Test Firmware**
```
File: test_dmx_single_channel.ino
Test: Blink channel 1 (Decoder 1 output 1)
```

**Upload via Arduino IDE:**
1. Open `test_dmx_single_channel.ino`
2. Board: ESP32S3 Dev Module
3. Port: COM5
4. Upload

**Expected Result:**
- Serial monitor shows: "Channel 1 = 255 (ON)" / "Channel 1 = 0 (OFF)"
- Decoder 1 Output 1 harus **BLINK** tiap 1 detik

**Kalau GA BLINK →** Lanjut ke Step 2

---

### **Step 2: Check MAX485 Signals with Multimeter**

**Test TX Signal (GPIO16):**
```
1. Set multimeter ke DC Voltage
2. Probe (+) ke ESP32 GPIO16
3. Probe (-) ke GND
4. Harus ada voltage yang berubah-ubah (0V ↔ 3.3V)
```

**Test DE/RE Signal (GPIO18):**
```
1. Probe (+) ke ESP32 GPIO18
2. Probe (-) ke GND
3. Harus ada voltage HIGH (3.3V) saat kirim data
```

**Kalau GA ADA SIGNAL →** Problem di ESP32 atau firmware
**Kalau ADA SIGNAL →** Problem di MAX485 atau decoder

---

### **Step 3: Swap A and B Wires**

DMX bisa jalan **terbalik** tergantung decoder brand!

```
Coba 2 kombinasi ini:

Kombinasi 1 (Standard):
MAX485 A → DMX+ (Green)
MAX485 B → DMX- (White)

Kombinasi 2 (Reversed):
MAX485 A → DMX- (White)
MAX485 B → DMX+ (Green)
```

---

### **Step 4: Test Decoder Standalone**

**Manual Test Decoder:**
1. Disconnect dari ESP32
2. Pakai DMX controller lain (console, tester tool)
3. Set decoder address = 1
4. Kirim channel 1 = 255
5. Decoder output 1 harus nyala

**Kalau GA NYALA →** Decoder rusak atau address salah
**Kalau NYALA →** Problem di ESP32/MAX485 wiring

---

### **Step 5: Check DMX Termination**

Kalau pakai **banyak decoder** (chain), decoder TERAKHIR butuh **120Ω termination resistor**!

```
Terminator:
120Ω resistor antara DMX+ dan DMX-
Di decoder paling akhir (Decoder 9)
```

Tanpa terminator, signal bisa **reflect** dan corrupt data!

---

## 🔍 COMMON ISSUES & FIXES

### **Issue 1: Decoder blink random tapi ga sesuai pattern**
**Cause:** Signal quality jelek
**Fix:**
- Pakai kabel DMX yang proper (twisted pair, shielded)
- Jangan pakai kabel jumper panjang
- Tambah terminator 120Ω di akhir chain
- Kurangi panjang kabel

### **Issue 2: Decoder 1 jalan, decoder lainnya tidak**
**Cause:** Address salah atau DMX chain putus
**Fix:**
- Cek address tiap decoder (DIP switch)
- Cek daisy-chain wiring (OUT decoder 1 → IN decoder 2, dst)
- Pastikan semua decoder dapat power

### **Issue 3: Semua decoder mati**
**Cause:** No DMX signal atau MAX485 rusak
**Fix:**
- Test dengan firmware `test_dmx_single_channel.ino`
- Check wiring ESP32 → MAX485
- Swap A/B wires
- Ganti MAX485 module (coba yang baru)

### **Issue 4: DMX jalan tapi pattern nya salah**
**Cause:** Software bug, bukan hardware
**Fix:**
- Firmware logic nya salah
- Check channel mapping (1-based vs 0-based index)
- Debug dengan Serial.print() tiap step

---

## 🧰 TOOLS YANG HELPFUL

### **1. DMX Tester Tool**
Pakai USB DMX interface untuk test tanpa ESP32:
- Enttec DMX USB Pro
- Generic USB-DMX adapter
- Software: QLC+, DMXControl, Freestyler

### **2. Logic Analyzer**
Untuk lihat DMX signal di wire:
- Saleae Logic
- DSLogic
- Generic 8-channel logic analyzer

### **3. Oscilloscope**
Kalau ada scope, cek DMX signal shape:
- Break: 88µs LOW
- MAB: 8µs HIGH
- Start bit: 4µs LOW
- Data: 44µs per bit
- Stop bits: 8µs HIGH

---

## 📝 NEXT STEPS

### **Kalau test_dmx_single_channel.ino JALAN:**
✅ Hardware OK!
→ Upload firmware 3-group cycling
→ Kalau pattern salah, debug software logic

### **Kalau test_dmx_single_channel.ino GA JALAN:**
❌ Hardware problem!
→ Follow troubleshooting steps di atas
→ Check wiring again
→ Swap A/B
→ Test decoder standalone

---

## 🚀 QUICK FIX CHECKLIST

Coba ini dulu sebelum komplain:

```
[ ] 1. Upload test_dmx_single_channel.ino
[ ] 2. Check Serial Monitor output
[ ] 3. Swap DMX A/B wires
[ ] 4. Verify decoder address = 1
[ ] 5. Check decoder power ON
[ ] 6. Verify MAX485 power (3.3V)
[ ] 7. Check DE+RE jumpered together
[ ] 8. Try different MAX485 module
[ ] 9. Test decoder with DMX controller
[ ] 10. Add 120Ω terminator at end
```

Kalau semua sudah dicoba dan **masih ga jalan** → Hardware issue, bukan software!

---

## 📞 SUPPORT

Kalau stuck, kasih info ini:
1. Serial Monitor output
2. Photo wiring ESP32 ↔ MAX485
3. Photo wiring MAX485 ↔ Decoder
4. Decoder brand & model
5. Multimeter voltage readings

Good luck! 🎯
