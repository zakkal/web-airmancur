# ✅ DECODER 3 SIAP PAKAI!

## 🎯 Quick Start

### 1️⃣ Update Database (WAJIB)
```bash
php update_decoder_config_3decoders.php
```

### 2️⃣ Upload Arduino Code
- File: `esp32_dmx_60channel\esp32_dmx_60channel.ino`
- Upload ke ESP32

### 3️⃣ Sambungkan Hardware
```
ESP32 → Decoder 1 (24ch) → Decoder 2 (30ch) → Decoder 3 (30ch)
         DMX 1-72           DMX 25-114         DMX 55-144
```

### 4️⃣ Test!
- Buka Manual Control atau Effect Tester
- Pilih **Decoder 3** di dropdown
- Pilih channel apa saja (1-30)
- Nyalakan lampu atau jalankan effect!

---

## 📊 Konfigurasi Sekarang

| Decoder | Channels | DMX Start | DMX End | Absolute Channel |
|---------|----------|-----------|---------|------------------|
| Decoder 1 | 24 | 1 | 72 | CH 1-24 |
| Decoder 2 | 30 | 25 | 114 | CH 25-54 |
| Decoder 3 | 30 | 55 | 144 | CH 55-84 |

**Total: 84 channels**

---

## 🎨 Yang Sudah Bisa Dilakukan

✅ **Manual Control** - Kontrol RGB atau pump di Decoder 3  
✅ **Effect Tester** - Jalankan 9 effect di Decoder 3  
✅ **Multi-Channel Effects** - Effect di CH1, CH2, CH3 bersamaan  
✅ **Flexible System** - Gampang tambah Decoder 4, 5, 6, 7 nanti  

---

## 🔍 Contoh Penggunaan

### Nyalakan Decoder 3 Channel 5 (Merah):
```
Decoder: 3
Channel: 5
RGB: (255, 0, 0)
```

Arduino akan:
1. Hitung absolute channel: 24 + 30 + 5 = **59**
2. Hitung DMX address: 55 + ((5-1) × 3) = **67**
3. Set DMX 67=255, DMX 68=0, DMX 69=0

### Jalankan Effect Police di Decoder 3 Channel 10:
```
Decoder: 3
Channel: 10
Effect: 9 (Police)
```

Arduino akan:
1. Hitung absolute channel: 24 + 30 + 10 = **64**
2. Jalankan effect police di channel 64
3. DMX address: 55 + ((10-1) × 3) = **82**

---

## 📱 Cek Status ESP32

Buka browser: `http://192.168.1.10/api/status`

Response:
```json
{
  "total_channels": 84,
  "decoders": 3,
  "decoder_config": [
    {"id": 1, "channels": 24, "dmx_start": 1},
    {"id": 2, "channels": 30, "dmx_start": 25},
    {"id": 3, "channels": 30, "dmx_start": 55}
  ]
}
```

---

## 🚀 Mau Tambah Decoder 4?

Edit `setup()` di Arduino:
```cpp
decoders[4].channelCount = 30;
decoders[4].startDMX = 115;  // Atau 145 (setelah decoder 3)
```

Upload code, done! 🎉

---

## 📝 Serial Monitor Output

```
╔═══════════════════════════════════════╗
║  ESP32 DMX Controller - FLEXIBLE     ║
║  Support: Up to 7 Decoders           ║
║  Smart Detection: Lamp/Pump          ║
╚═══════════════════════════════════════╝

===== DECODER CONFIGURATION =====
Decoder 1: 24 channels, DMX addr 1-72
Decoder 2: 30 channels, DMX addr 25-114
Decoder 3: 30 channels, DMX addr 55-144
TOTAL: 84 channels
=================================

[OK] 84 Channels initialized: OFF
[OK] DMX Ready (TX:16, RX:17)
[OK] DMX initialized
[WiFi] Connecting to Camp Zuzu.... Connected!
[WiFi] IP: 192.168.1.10

╔═══════════════════════════════════════╗
║  READY!                              ║
║  API: http://192.168.1.10            ║
╚═══════════════════════════════════════╝

✓ CH55 (D3-C1) RGB(255,0,0) [LAMP]
✓ Effect 9 started on Decoder 3 Channel 5 (Absolute CH59)
```

---

## ✅ SELESAI!

**Decoder 3 dengan 30 channel sudah siap dipakai!**  
**Total sistem sekarang: 84 channels (24+30+30)**

Tinggal:
1. Run script PHP ✅
2. Upload Arduino ✅
3. Sambung kabel ✅
4. Test di UI ✅

**DONE! 🎉💡🚀**
