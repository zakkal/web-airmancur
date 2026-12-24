# Panduan Lengkap ESP32 untuk 9 Decoder + Sunlite

## 🎯 OVERVIEW

ESP32 akan gantikan Artnet-DMX2 sebagai Art-Net to DMX converter.

**Arsitektur:**
```
Sunlite (Laptop) → WiFi → ESP32 → DMX → 9 Decoder (270 channel)
```

**Hardware yang dibeli:**
- ✅ ESP32 DevKit (NodeMCU-32S atau ESP32 WROOM)
- ✅ MAX485 Module (RS485 to TTL)
- ✅ XLR 3-pin Male connector
- ✅ Kabel jumper female-female

---

## 📌 STEP 1: WIRING (Sambung Kabel)

### A. Sambungan ESP32 ke MAX485

```
ESP32 Pin          →  MAX485 Pin
─────────────────────────────────
GPIO 17 (TX2)      →  DI (Data In)
GPIO 16 (RX2)      →  RO (Receiver Out) - optional
GPIO 4             →  DE (Direction Enable)
GPIO 4             →  RE (Receiver Enable) - sambung bareng dengan DE
3.3V               →  VCC
GND                →  GND
```

**PENTING:**
- **DE dan RE di MAX485 harus disambung jadi 1**, lalu ke GPIO 4
- Pakai kabel jumper female-female

---

### B. Sambungan MAX485 ke XLR (Kabel DMX)

```
MAX485 Pin    →  XLR 3-pin Male Connector
────────────────────────────────────────
A             →  Pin 3 (DMX+)
B             →  Pin 2 (DMX-)
GND           →  Pin 1 (Ground)
```

**Soldering:**
- Solder kabel dari MAX485 A, B, GND ke pin XLR
- Pasang XLR male di housing/casing

---

### C. Diagram Lengkap

```
         ESP32 DevKit
    ┌──────────────────┐
    │ 3.3V ────────────┼──→ VCC
    │ GND ─────────────┼──→ GND
    │ GPIO4 ───────────┼──→ DE + RE (tied together)
    │ GPIO16 (RX2) ────┼──→ RO (optional)
    │ GPIO17 (TX2) ────┼──→ DI
    └──────────────────┘
              ↓
         MAX485 Module
    ┌──────────────────┐
    │ VCC, GND, DE, RE │
    │ DI, RO, A, B     │
    └────┬─────────────┘
         │ A, B, GND
         ↓
     XLR 3-pin Male
    ┌──────────────┐
    │ Pin 1: GND   │
    │ Pin 2: DMX-  │ (B)
    │ Pin 3: DMX+  │ (A)
    └──────┬───────┘
           │
      Kabel DMX
           │
           ↓
    ┌──────────────┐
    │  Decoder 1   │ (Address 1-30)
    │  DMX IN/OUT  │
    └──────┬───────┘
           │ (daisy chain)
           ↓
    ┌──────────────┐
    │  Decoder 2   │ (Address 31-60)
    └──────┬───────┘
           │
         . . .
           │
           ↓
    ┌──────────────┐
    │  Decoder 9   │ (Address 241-270)
    └──────────────┘
```

---

## 📌 STEP 2: INSTALL SOFTWARE

### A. Install Arduino IDE

1. Download Arduino IDE dari: https://www.arduino.cc/en/software
2. Install (Next, Next, Finish)
3. Buka Arduino IDE

---

### B. Install ESP32 Board Support

1. Di Arduino IDE, buka: **File → Preferences**
2. Di kolom **"Additional Boards Manager URLs"**, paste URL ini:
   ```
   https://raw.githubusercontent.com/espressif/arduino-esp32/gh-pages/package_esp32_index.json
   ```
3. Click **OK**
4. Buka: **Tools → Board → Boards Manager**
5. Cari: **ESP32**
6. Install: **ESP32 by Espressif Systems** (versi terbaru)
7. Tunggu sampai selesai download

---

### C. Install Library yang Dibutuhkan

1. Buka: **Tools → Manage Libraries** (atau Sketch → Include Library → Manage Libraries)
2. Install library ini satu per satu:

**Library 1: ArtnetWifi**
- Cari: **ArtnetWifi**
- By: **Nathanaël Lécaudé**
- Click **Install**

**Library 2: ESPDMX**
- Cari: **ESPDMX**
- By: **Mitch Weisbrod**
- Click **Install**

---

## 📌 STEP 3: UPLOAD FIRMWARE

### A. Buka Firmware File

1. Di folder project, buka file:
   ```
   C:\projectwater\projectwater mqtt\esp32_artnet_dmx\esp32_artnet_dmx.ino
   ```
2. Arduino IDE akan terbuka dengan code

---

### B. Edit WiFi Credentials

**PENTING!** Edit baris 29-30:

```cpp
// WiFi Configuration
const char* ssid = "NAMA_WIFI_KAMU";        // Ganti dengan nama WiFi
const char* password = "PASSWORD_WIFI";      // Ganti dengan password WiFi
```

**Contoh:**
```cpp
const char* ssid = "TP-Link_Home";
const char* password = "password123";
```

**Save file** (Ctrl+S)

---

### C. Connect ESP32 ke Laptop

1. **Colok ESP32** ke laptop pakai **kabel USB** (micro USB atau USB-C)
2. Tunggu Windows install driver (kalau perlu)
3. Cek **Device Manager** → **Ports (COM & LPT)**
4. Catat **COM port** ESP32 (misal: COM3, COM4, COM5)

---

### D. Setting Board & Port

Di Arduino IDE:

1. **Tools → Board → ESP32 Arduino → ESP32 Dev Module**
2. **Tools → Port → COM3** (sesuaikan dengan COM port ESP32 kamu)
3. **Tools → Upload Speed → 115200**

---

### E. Upload Firmware

1. Click tombol **Upload** (ikon panah kanan di toolbar atas)
2. Tunggu proses:
   - Compiling... (1-2 menit)
   - Uploading... (30 detik)
3. Kalau muncul "**Connecting...**" tapi stuck:
   - **Tekan dan tahan tombol BOOT** di ESP32
   - Sambil tahan BOOT, click **Upload** lagi
   - Lepas BOOT setelah muncul "Writing at 0x..."
4. Tunggu sampai muncul: **"Done uploading"** ✅

---

### F. Test via Serial Monitor

1. Buka: **Tools → Serial Monitor** (atau Ctrl+Shift+M)
2. Set baud rate (pojok kanan bawah): **115200**
3. **Restart ESP32** (tekan tombol RST/EN di board)
4. Lihat output di Serial Monitor:

```
ESP32 Art-Net to DMX Converter
For 9 Decoders (270 Channels)
================================

Connecting to WiFi: NAMA_WIFI_KAMU
..........
WiFi Connected!
IP Address: 192.168.1.xxx
MAC Address: XX:XX:XX:XX:XX:XX

Art-Net Node Started
Listening on Universe 0
================================
Configure Sunlite:
  Target IP: 192.168.1.xxx
  Mode: Unicast
  Universe: Sunlite 1 → Art-Net 0
================================
```

**CATAT IP ADDRESS ESP32!** (misal: 192.168.1.150)

---

## 📌 STEP 4: SETUP SUNLITE

### A. Setting Art-Net di Sunlite

1. Buka **Sunlite Suite**
2. Menu → **Controller → Starting parameters**
3. Klik **Ethernet network**
4. Setting:
   - ✓ **Activate "Network" facility**
   - ⚠️ **UNCHECK** "Do not use automatic detection" (pakai broadcast)
   - Atau kalau mau **Unicast**, check dan isi IP ESP32 (192.168.1.xxx)
5. Click **OK**

---

### B. Patch 9 Decoder di Sunlite

**Menu → Patch → Easy View**

Tambahkan 9 fixture:

**Decoder 1:**
- Fixture: Generic → Generic 30 Channel (atau Generic Dimmer)
- DMX Address: **1**
- Universe: **1**

**Decoder 2:**
- DMX Address: **31**
- Universe: **1**

**Decoder 3:**
- DMX Address: **61**
- Universe: **1**

**Decoder 4:**
- DMX Address: **91**
- Universe: **1**

**Decoder 5:**
- DMX Address: **121**
- Universe: **1**

**Decoder 6:**
- DMX Address: **151**
- Universe: **1**

**Decoder 7:**
- DMX Address: **181**
- Universe: **1**

**Decoder 8:**
- DMX Address: **211**
- Universe: **1**

**Decoder 9:**
- DMX Address: **241**
- Universe: **1**

---

## 📌 STEP 5: SETUP DECODER

### A. Set DMX Address Decoder

Setiap decoder harus punya DMX address **berbeda**!

**DIP Switch di Decoder:**

**Decoder 1:** Address **1**
- DIP switch binary: 00000001 (switch 1 ON, sisanya OFF)

**Decoder 2:** Address **31**
- DIP switch binary: 00011111 (switch 1-5 ON, sisanya OFF)

**Decoder 3:** Address **61**
- DIP switch binary: 00111101 (hitung binary: 61 = 32+16+8+4+1)

**Decoder 4-9:** Set sesuai address (91, 121, 151, 181, 211, 241)

**Cara hitung binary:**
- Address 91 = 64 + 16 + 8 + 2 + 1
- Switch: 1 ON, 2 ON, 3 OFF, 4 ON, 5 ON, 6 OFF, 7 ON, 8 OFF

**ATAU** pakai **address calculator online** untuk convert decimal ke binary!

---

### B. Set Decoder Mode

**DIP Switch FUN di decoder:**
- **FUN = OFF** → DMX mode (nurut DMX signal)
- **FUN = ON** → Test mode (auto pattern)

**PASTIKAN FUN = OFF!**

---

### C. Daisy Chain Decoder

Sambung decoder pakai kabel DMX:

```
ESP32 (XLR OUT) → Decoder 1 (DMX IN)
Decoder 1 (DMX OUT) → Decoder 2 (DMX IN)
Decoder 2 (DMX OUT) → Decoder 3 (DMX IN)
...
Decoder 8 (DMX OUT) → Decoder 9 (DMX IN)
```

---

## 📌 STEP 6: TEST SYSTEM

### A. Power ON

1. **Colok ESP32** (USB power 5V)
2. **Power ON semua decoder**
3. **Buka Serial Monitor** ESP32 (cek IP address)
4. **Buka Sunlite**

---

### B. Test Channel 1 (Decoder 1)

Di Sunlite:
1. Klik **fixture Decoder 1** di panel kiri
2. **Geser slider channel 1** ke atas
3. **CEK DECODER 1**: Pompa/LED harus nyala!

---

### C. Test Channel 31 (Decoder 2)

1. Klik **fixture Decoder 2**
2. Geser slider ke atas
3. CEK DECODER 2 nyala

---

### D. Test Semua Decoder

Ulangi untuk decoder 3-9!

---

## 🔧 TROUBLESHOOTING

### ESP32 Tidak Connect WiFi

**Cek Serial Monitor:**
```
Connecting to WiFi: NAMA_WIFI
..........
(stuck)
```

**Solusi:**
1. **Cek nama WiFi dan password** di firmware (typo?)
2. **WiFi harus 2.4GHz** (bukan 5GHz, ESP32 tidak support 5GHz)
3. **Restart ESP32** (tekan tombol RST)

---

### Decoder Tidak Respond

**Checklist:**
1. ✅ Kabel DMX terpasang benar? (ESP32 → Decoder 1 → ... → Decoder 9)
2. ✅ DIP switch FUN = OFF? (DMX mode)
3. ✅ DMX address decoder benar? (1, 31, 61, ...)
4. ✅ Power decoder ON?
5. ✅ Di Serial Monitor ESP32, ada log "Art-Net Universe 0 | Channels: 270 | CH1=xxx"?

---

### Sunlite Tidak Kirim Data

**Cek:**
1. ✅ Laptop dan ESP32 dalam WiFi yang sama?
2. ✅ IP ESP32 di Serial Monitor = IP di Sunlite setting?
3. ✅ Art-Net Output di Sunlite **enabled**?
4. ✅ Ping ESP32: `ping 192.168.1.xxx` (dari laptop)

---

## 🎉 SELESAI!

Kalau semua test berhasil:
- ✅ ESP32 connect WiFi
- ✅ Sunlite kirim Art-Net
- ✅ ESP32 terima Art-Net
- ✅ ESP32 output DMX
- ✅ Decoder respond

**Sistem sudah jalan!** 🚀

Sekarang kamu bisa:
1. **Buat choreography** di Sunlite
2. **Save show**
3. **Play show** → Fountain ikutin!

---

## 📸 NEXT STEPS

1. **Test semua 9 decoder** (1 per 1)
2. **Buat show pertama** di Sunlite
3. **Enjoy fountain show!** 🎭💦

---

**Happy Creating!** 🌊✨
