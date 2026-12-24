# ⚡ QUICK START - JAMBI FOUNTAIN 2 DECODERS

## 🎯 UNTUK KAMU YANG MAU LANGSUNG UPLOAD!

### Hardware Setup (5 menit)

1. **DIP Switch Decoders:**
   - Decoder 1: Switch 1 = ON, sisanya OFF
   - Decoder 2: Switch 1,2,3,4,5 = ON, sisanya OFF

2. **Wiring:**
   ```
   ESP32 GPIO 16 → MAX3485 DI (TX)
   ESP32 GPIO 17 → MAX3485 RO (RX)
   ESP32 GPIO 26 → DFPlayer RX
   ESP32 GPIO 25 → DFPlayer TX
   ESP32 GPIO 4 → Button → GND
   
   MAX3485 A/B → Decoder 1 → Decoder 2
   ```

3. **SD Card:**
   - Format FAT32
   - Folder: `mp3`
   - File: `001.mp3` (17 menit 9 detik)

---

## 🚀 Upload Code (3 menit)

1. Open Arduino IDE
2. File → Open → `standalone_jambi_2decoder.ino`
3. Tools → Board → "ESP32 Dev Module"
4. Tools → Upload Speed → 115200
5. Tools → Port → (pilih COM port)
6. Click Upload ⬆️
7. **HOLD BOOT BUTTON** saat "Connecting....."
8. Release saat upload berjalan
9. Done! ✅

---

## ✅ Testing (2 menit)

1. Open Serial Monitor (115200 baud)
2. Lihat output:
   ```
   OK DMX Ready
   OK DFPlayer Ready
   READY!
   [AUTO-START] Starting show...
   ```
3. Check:
   - LED ESP32 berkedip ✅
   - Decoder 1 nyala ✅
   - Decoder 2 nyala ✅
   - Music playing ✅
   - Show running 17:09 ✅
   - Loop restart ✅

---

## 🎮 Control

- **Button GPIO 4** = Start/Stop
- **Press `1`** di Serial = Start show
- **Press `s`** di Serial = Stop show

---

## ❌ Problem?

### Upload gagal
→ Hold BOOT button lebih lama

### Decoder tidak nyala
→ Check DIP switch address (1 dan 31)
→ Check DMX wiring (A dan B)

### Music tidak playing
→ Check SD card: FAT32, folder `mp3`, file `001.mp3`
→ Check DFPlayer wiring (RX=26, TX=25)

---

## 📚 Detailed Guide

Baca file ini untuk detail lengkap:
📄 `UPLOAD_GUIDE.md`

---

## 🎉 Success?

Kabari saya hasil testing! Nanti kita lanjut ke 4 decoders dengan 2 ESP32.

**Cost ESP32 kedua:** 50-70rb
**Upgrade time:** 30 menit setup + upload
