# 🧪 Testing Channel Configuration

## Prerequisites

✅ **Hardware Setup:**
- ESP32 sudah running dan terhubung ke WiFi
- IP ESP32: `192.168.100.223`
- MAX3485 terhubung ke ESP32
- Decoder 1 (DIP Switch, 4 channel) di Address 1
- Decoder 2 (Digital, 24 channel) di Address 5
- Lampu RGB terpasang di decoder
- Power supply decoder nyala

✅ **Software:**
- Laravel server running (`php artisan serve`)
- ESP32 code sudah di-upload (dengan CORS headers)

---

## Step 1: Tambah Channel Pertama

### 1.1 Buka Channel Configuration
- Navigate: **Sidebar → Channel Config**
- Tampilan: "Belum Ada Channel" (empty state)

### 1.2 Add Channel
- Klik **"Add Channel"** (tombol biru kanan atas)
- Isi form:
  - **Channel Name**: `Lampu 1`
  - **DMX Start Address**: `1` (default, untuk Decoder 1)
- Klik **"Add Channel"**

### 1.3 Verifikasi
✅ Table muncul dengan 1 row "Lampu 1"  
✅ Decoder 1: "Used: 3/4"  
✅ Channel Control dropdown: "001 - Lampu 1"

---

## Step 2: Test RGB Control (Preview)

### 2.1 Geser Slider Red
- Geser **Red slider** dari 0 → 255
- **Preview Red box** berubah dari hitam → merah terang ✅
- Angka di bawah box: "Red: 255"

### 2.2 Geser Slider Green
- Geser **Green slider** dari 0 → 255
- **Preview Green box** berubah dari hitam → hijau terang ✅
- Angka: "Green: 255"

### 2.3 Geser Slider Blue
- Geser **Blue slider** dari 0 → 255
- **Preview Blue box** berubah dari hitam → biru terang ✅
- Angka: "Blue: 255"

### 2.4 Mix RGB
- Coba kombinasi:
  - **R: 255, G: 255, B: 0** → Kuning 🟡
  - **R: 255, G: 0, B: 255** → Magenta 🟣
  - **R: 0, G: 255, B: 255** → Cyan 🔵
  - **R: 255, G: 255, B: 255** → Putih ⚪

---

## Step 3: Test ESP32 Connection

### 3.1 Cek ESP32 Online
Buka browser: `http://192.168.100.223/api/status`

**Expected Response:**
```json
{
  "status": "online",
  "channels": 4,
  ...
}
```

❌ **Jika tidak bisa akses:**
- Cek ESP32 di WiFi yang sama dengan PC
- Cek IP ESP32 di Serial Monitor
- Update IP di `.env` → `ESP32_IP=192.168.100.xxx`
- Restart Laravel server

---

## Step 4: Test Hardware (Lampu Fisik)

### 4.1 Set RGB Values
- **Red slider**: 255
- **Green slider**: 0
- **Blue slider**: 0

### 4.2 Klik "Test" atau "Apply"
- Klik tombol **"Test"** (biru) atau **"Apply"** (hijau)
- Browser console (F12) akan show request ke ESP32

**Expected:**
- ✅ Notification: "RGB values sent to ESP32! Lampu: Lampu 1"
- ✅ **Lampu fisik nyala MERAH** 🔴

❌ **Jika lampu tidak nyala:**
- Cek Decoder wiring (D+, D-, GND)
- Cek Decoder address setting (Address 1)
- Cek power supply decoder
- Cek ESP32 Serial Monitor untuk log error

### 4.3 Test Warna Lain
- **R: 0, G: 255, B: 0** → Klik Test → **Lampu HIJAU** 🟢
- **R: 0, G: 0, B: 255** → Klik Test → **Lampu BIRU** 🔵
- **R: 255, G: 255, B: 255** → Klik Test → **Lampu PUTIH** ⚪

### 4.4 Reset
- Klik **"Reset"** → Slider kembali 0 → Lampu mati ⚫

---

## Step 5: Tambah Channel di Decoder 2

### 5.1 Add Channel Decoder 2
- Klik **"Add Channel"**
- **Channel Name**: `Lampu Decoder 2`
- **DMX Start Address**: `5` (untuk Decoder 2)
- Save

### 5.2 Test Decoder 2
- Pilih channel "002 - Lampu Decoder 2"
- Set RGB values
- Klik Test → **Lampu di Decoder 2 nyala** ✅

---

## Step 6: Troubleshooting

### ❌ Error: "Failed to communicate with ESP32"
**Penyebab:**
- ESP32 offline
- IP address salah
- WiFi tidak sama

**Solusi:**
1. Cek `http://192.168.100.223/api/status`
2. Update IP di `.env` jika berubah
3. Restart Laravel server

---

### ❌ Lampu tidak nyala padahal ESP32 connected
**Penyebab:**
- Decoder wiring salah
- Decoder address tidak match
- Power supply decoder mati
- DMX cable putus

**Solusi:**
1. Cek wiring: `ESP32 → MAX3485 (D+, D-, GND) → Decoder 1 → Decoder 2`
2. Cek decoder address:
   - Decoder 1 DIP: ALL OFF (Address 1)
   - Decoder 2 Digital: Set "A005" via MODE button
3. Cek power supply: LED di decoder nyala
4. Cek DMX cable: Colokan D+/D- tidak tertukar

---

### ❌ Channel tidak muncul di dropdown
**Penyebab:**
- Database tidak save
- Livewire tidak refresh

**Solusi:**
1. Refresh halaman (`F5`)
2. Clear cache: `php artisan view:clear`
3. Cek database: `php artisan tinker` → `DmxLight::all()`

---

## Expected Results

### ✅ UI Test Pass:
- [x] Add channel → Data masuk table
- [x] Edit channel → Data terupdate
- [x] Delete channel → Data terhapus
- [x] Slider → Preview berubah real-time
- [x] Reset → Slider & preview kembali 0

### ✅ Hardware Test Pass:
- [x] ESP32 online (`/api/status` respond)
- [x] Test button → Lampu nyala sesuai RGB
- [x] Decoder 1 (Address 1) → Lampu channel 1-4
- [x] Decoder 2 (Address 5+) → Lampu channel 5-28
- [x] Reset → Lampu mati

---

## Next Steps

Kalau semua test pass:
1. ✅ Tambah semua channel yang diperlukan
2. ✅ Integrate ke Show Player (untuk choreography)
3. ✅ Test full show dengan musik

Good luck! 🚀
