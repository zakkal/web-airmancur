# 🚀 QUICK START - RGB COLOR SHOW

## Langkah Cepat Upload dan Test!

### 1️⃣ UPLOAD FIRMWARE
```
1. Buka Arduino IDE
2. File → Open → standalone_1DECODER_RGB.ino
3. Board: ESP32 Dev Module
4. Port: Pilih COM port ESP32
5. Click Upload ⬆️
```

### 2️⃣ CEK SERIAL MONITOR
```
1. Tools → Serial Monitor (115200 baud)
2. Tunggu sampai muncul:
   ========================================
   🎨 RGB COLOR CHANGING SHOW
   ========================================
   WiFi Connected!
   IP Address: 192.168.43.53
   READY! Manual start only.
```

### 3️⃣ BUKA WEB INTERFACE
```
1. Buka browser
2. Ketik: http://192.168.43.53/
3. Kamu akan lihat tampilan dengan:
   - 8 kotak warna (preview)
   - Tombol START dan STOP
   - Status display
```

### 4️⃣ START SHOW!
```
1. Click tombol ▶️ START
2. Lights akan mulai ganti warna:
   RED → BLUE → GREEN → YELLOW → PURPLE → CYAN → WHITE → ORANGE
3. Show akan AUTO LOOP terus menerus!
4. Click ⏹️ STOP untuk menghentikan
```

## 🎨 Apa Yang Terjadi?

### Urutan Warna (3 detik per warna):
1. **00:00** - Merah penuh 🔴
2. **00:03** - Biru penuh 🔵
3. **00:06** - Hijau penuh 🟢
4. **00:09** - Kuning penuh 🟡
5. **00:12** - Ungu penuh 🟣
6. **00:15** - Cyan penuh 🩵
7. **00:18** - Putih penuh ⚪
8. **00:21** - Orange penuh 🟠
9. **00:24** - Merah lagi (loop continues...)

### Karakteristik:
- ✅ Semua 10 RGB lights nyala warna yang SAMA
- ✅ Ganti warna tiap 3 detik
- ✅ Total durasi: 60 detik, lalu restart otomatis
- ✅ Manual start only (tidak auto-start)
- ✅ Smooth loop tanpa jeda

## 🎛️ Control Options

### Via Web Browser:
- **START**: http://192.168.43.53/start
- **STOP**: http://192.168.43.53/stop
- **STATUS**: http://192.168.43.53/status (JSON)

### Via Button (GPIO 4):
- Press button = Toggle (START/STOP)
- Pakai button fisik kalau mau manual control

## ⚙️ Hardware Connection

### ESP32 Pinout:
```
DMX TX  → GPIO 16
DMX RX  → GPIO 17
LED     → GPIO 2 (built-in LED)
BUTTON  → GPIO 4 (optional)
```

### DMX Decoder:
```
Decoder Address: 1
Channels: 1-30
  - Light 1: Ch 1-3 (R,G,B)
  - Light 2: Ch 4-6 (R,G,B)
  - ...
  - Light 10: Ch 28-30 (R,G,B)
```

## ❓ Troubleshooting Cepat

### Tidak Ada WiFi?
```
Cek Serial Monitor:
- Kalau muncul "WiFi Failed! Starting AP Mode"
- Connect ke WiFi AP: "zakkal"
- Password: "zakkal0306"
- IP akan beda (cek Serial Monitor)
```

### Warna Tidak Keluar?
```
1. Cek kabel DMX terhubung
2. Cek decoder address = 1
3. Cek power decoder nyala
4. Cek Serial Monitor untuk error DMX
```

### Warna Salah/Terbalik?
```
RGB order bisa beda per decoder:
- Kalau merah jadi biru: order nya GRB
- Kalau merah jadi hijau: order nya BGR
- Edit generate_rgb_color_show.php untuk adjust
```

### Web Tidak Bisa Dibuka?
```
1. Cek IP address di Serial Monitor
2. Pastikan laptop/HP di WiFi yang sama (zakkal)
3. Coba ping IP address dulu
4. Kalau masih gagal, restart ESP32
```

## 🎯 Next Steps

### Mau Ganti Warna?
Edit `generate_rgb_color_show.php`, lalu run:
```bash
php generate_rgb_color_show.php
```

### Mau Ganti Durasi?
Edit variabel `$duration` di `generate_rgb_color_show.php`

### Mau Tambah Warna Baru?
Tambahkan di array `$colors` dan `$colorSequence`

## 📞 Status Check

Kalau semua OK, kamu akan lihat di Serial Monitor:
```
========================================
READY! Manual start only.
Visit: http://192.168.43.53/
Pattern: RED → BLUE → GREEN → YELLOW → PURPLE → CYAN → WHITE → ORANGE
Duration: 60s | Auto Loop: YES
========================================
```

Sekarang show kamu **SIAP!** 🎉

Upload dan test sekarang! 🚀
