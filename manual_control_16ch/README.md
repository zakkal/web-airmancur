# MANUAL CONTROL - 11 DECODER × 16 CHANNEL

Firmware ESP32 dengan **web interface lengkap** untuk kontrol manual pompa air mancur.

## 🎯 FEATURES

✅ **Control Per Channel**: ON/OFF setiap channel (1-176) dari browser  
✅ **Control Per Decoder**: ON/OFF 16 channel sekaligus  
✅ **ALL ON / ALL OFF**: Kontrol semua 176 channel  
✅ **Real-time Display**: Status ON/OFF setiap channel  
✅ **Responsive UI**: Grid layout untuk 11 decoder  
✅ **No External Dependencies**: Pure HTML/CSS/JavaScript  

## 📡 HARDWARE

- **11 Decoders × 16 Channels = 176 Total**
- Decoder 1: Channel 1-16 (DMX 1-16)
- Decoder 2: Channel 17-32 (DMX 17-32)
- ...
- Decoder 11: Channel 161-176 (DMX 161-176)

## 🔧 UPLOAD SETTINGS

```
Board: ESP32 Dev Module
Upload Speed: 115200
Port: (pilih COM port ESP32)
```

**IMPORTANT**: Hold **BOOT button** saat "Connecting..." muncul!

## 🌐 ACCESS WEB INTERFACE

1. Upload firmware ke ESP32
2. ESP32 connect ke WiFi "zakkal"
3. Cek Serial Monitor untuk IP address (192.168.43.51)
4. Buka browser: **http://192.168.43.51**

## 🎮 HOW TO USE

### Web Interface Controls:

1. **Per Channel**: Klik nomor channel untuk toggle ON/OFF
   - Hijau = ON (pompa nyala)
   - Abu-abu = OFF (pompa mati)

2. **Per Decoder**: Gunakan button "🟢 ON" / "🔴 OFF" di setiap box decoder
   - ON: Nyalain 16 channel sekaligus
   - OFF: Matiin 16 channel sekaligus

3. **All Control**: Button di atas
   - **🟢 ALL ON**: Nyalain semua 176 channel
   - **🔴 ALL OFF**: Matiin semua 176 channel
   - **🔄 REFRESH**: Reload page

### Serial Monitor Commands:

Firmware ini fokus ke web interface, tapi kamu bisa monitor via Serial:
- Status setiap perubahan channel
- IP address ESP32
- Connection status

## 📊 DECODER LAYOUT

```
╔══════════════════════════════════════╗
║  DECODER 1 (Ch 1-16)                 ║
║  [1][2][3][4][5][6][7][8]            ║
║  [9][10][11][12][13][14][15][16]     ║
║  [🟢 ON] [🔴 OFF]                     ║
╚══════════════════════════════════════╝

╔══════════════════════════════════════╗
║  DECODER 2 (Ch 17-32)                ║
║  [17][18][19][20][21][22][23][24]    ║
║  [25][26][27][28][29][30][31][32]    ║
║  [🟢 ON] [🔴 OFF]                     ║
╚══════════════════════════════════════╝

... (decoder 3-11 sama)
```

## 🔥 TESTING WORKFLOW

### Quick Test:
1. Upload firmware
2. Buka http://192.168.43.51
3. Klik **channel 1** → Pompa decoder 1 channel 1 nyala
4. Klik lagi → OFF

### Full Decoder Test:
1. Klik **🟢 ON** di Decoder 1
2. Semua channel 1-16 nyala (pompa decoder 1 semua ON)
3. Klik **🔴 OFF** → Semua OFF

### Emergency Stop:
- Klik **🔴 ALL OFF** di atas
- Semua 176 channel langsung OFF!

## ⚠️ SAFETY NOTES

🔴 **RELAY PROTECTION**: 
- Jangan toggle channel terlalu cepat!
- Relay butuh waktu switching
- Pakai control per decoder untuk ON/OFF banyak channel

🔴 **POWER SUPPLY**:
- Pastikan power supply cukup untuk semua pompa
- Jangan nyalain semua 176 channel sekaligus kalau power terbatas

## 🐛 TROUBLESHOOTING

**Web tidak bisa diakses?**
- Cek Serial Monitor untuk IP address
- Pastikan PC/HP connect ke WiFi "zakkal"
- Ping ESP32: `ping 192.168.43.51`

**Channel tidak nyala?**
- Cek DMX wiring: GPIO16 (TX), GPIO17 (RX)
- Cek decoder sudah set address yang benar
- Test dengan Serial Monitor dulu

**Button tidak respon?**
- Refresh browser (F5)
- Clear browser cache
- Cek Serial Monitor untuk error

## 📝 API ENDPOINTS

Firmware menyediakan HTTP API:

```
GET /                 → Web interface (HTML)
GET /set?ch=X&v=Y     → Set channel X value Y (0-255)
GET /decoder?d=X&v=Y  → Set decoder X all channels value Y
GET /all?v=Y          → Set all 176 channels value Y
GET /status           → Get current state (JSON)
```

Contoh:
- `http://192.168.43.51/set?ch=10&v=255` → Channel 10 ON
- `http://192.168.43.51/decoder?d=5&v=255` → Decoder 5 all ON
- `http://192.168.43.51/all?v=0` → All OFF

## 🎯 USE CASES

1. **Testing Hardware**: Test setiap channel untuk cek pompa rusak
2. **Manual Show**: Bikin pattern sendiri dengan ON/OFF manual
3. **Emergency Control**: Matiin channel tertentu kalau ada masalah
4. **Choreography Planning**: Test kombinasi channel sebelum bikin show

## 🚀 NEXT STEPS

Setelah test manual sukses:
1. Catat channel mana aja yang nyala bagus
2. Gunakan data ini untuk bikin choreography
3. Upload firmware show (standalone_11DECODER_16CH) untuk running otomatis
4. Integrate dengan Laravel untuk kontrol dari web

---

**Created for**: 11 Decoder × 16 Channel Pompa Air Mancur  
**IP**: 192.168.43.51 (default DHCP)  
**Access**: http://192.168.43.51  
**Hardware**: ESP32-D0WD-V3 + DMX512 + 11 Relay Decoders
