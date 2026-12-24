# 📡 WiFi Auto-Reconnect Code untuk ESP32

## 🎯 Tujuan
Code ini membuat ESP32 otomatis reconnect ke WiFi setelah mati lampu, tanpa perlu programmer.

---

## 📋 3 OPSI SOLUSI

### ✅ OPSI 1: AUTO-RECONNECT (RECOMMENDED - Paling Mudah)
ESP32 auto reconnect setiap 10 detik jika WiFi terputus.

#### Code untuk ditambahkan:

```cpp
// ===== WIFI CONFIGURATION =====
const char* ssid = "NAMA_WIFI_KAMU";      // ← Ganti dengan nama WiFi
const char* password = "PASSWORD_WIFI";    // ← Ganti dengan password WiFi

// ===== WIFI AUTO-RECONNECT FUNCTION =====
void checkWiFiConnection() {
  // Jika WiFi terputus, reconnect otomatis
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println();
    Serial.println("⚠️  WiFi disconnected! Reconnecting...");
    
    // Disconnect dulu (clean state)
    WiFi.disconnect();
    delay(1000);
    
    // Reconnect
    WiFi.begin(ssid, password);
    Serial.print("Connecting");
    
    // Retry 20x (10 detik)
    int retries = 0;
    while (WiFi.status() != WL_CONNECTED && retries < 20) {
      delay(500);
      Serial.print(".");
      retries++;
    }
    
    // Check hasil
    if (WiFi.status() == WL_CONNECTED) {
      Serial.println();
      Serial.println("✅ WiFi reconnected!");
      Serial.print("📡 IP Address: ");
      Serial.println(WiFi.localIP());
    } else {
      Serial.println();
      Serial.println("❌ WiFi reconnect failed! Will retry in 10s...");
    }
  }
}

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("ESP32 STARTING...");
  Serial.println("========================================");
  
  // ===== CONNECT TO WIFI =====
  Serial.print("Connecting to WiFi: ");
  Serial.println(ssid);
  
  WiFi.mode(WIFI_STA);  // Station mode
  WiFi.begin(ssid, password);
  
  // Wait for connection
  int retries = 0;
  while (WiFi.status() != WL_CONNECTED && retries < 40) {
    delay(500);
    Serial.print(".");
    retries++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println();
    Serial.println("✅ WiFi Connected!");
    Serial.print("📡 IP Address: ");
    Serial.println(WiFi.localIP());
    Serial.print("📶 Signal: ");
    Serial.print(WiFi.RSSI());
    Serial.println(" dBm");
  } else {
    Serial.println();
    Serial.println("❌ WiFi Failed! Will retry...");
  }
  
  // ... rest of setup
}

void loop() {
  // ===== CHECK WIFI EVERY 10 SECONDS =====
  static unsigned long lastWiFiCheck = 0;
  if (millis() - lastWiFiCheck > 10000) {  // 10 seconds
    checkWiFiConnection();
    lastWiFiCheck = millis();
  }
  
  // ... rest of loop code
}
```

**Keuntungan:**
- ✅ Auto reconnect tiap 10 detik
- ✅ Tidak perlu setting router
- ✅ Mudah diimplementasikan
- ✅ Print IP baru di Serial Monitor

**Kerugian:**
- ⚠️ IP bisa berubah (harus cek Serial Monitor)
- ⚠️ Delay 10 detik sebelum reconnect

---

### ✅ OPSI 2: STATIC IP (IP Tetap Selamanya)
ESP32 selalu dapat IP yang sama (tidak berubah-ubah).

#### Code untuk ditambahkan:

```cpp
#include <WiFi.h>

// ===== WIFI CONFIGURATION =====
const char* ssid = "NAMA_WIFI_KAMU";      
const char* password = "PASSWORD_WIFI";    

// ===== STATIC IP CONFIGURATION =====
// ⚠️ Sesuaikan dengan network kamu!
IPAddress local_IP(192, 168, 1, 100);    // IP ESP32 (ganti angka terakhir agar tidak bentrok!)
IPAddress gateway(192, 168, 1, 1);       // IP Router (biasanya 192.168.1.1 atau 192.168.0.1)
IPAddress subnet(255, 255, 255, 0);      // Subnet Mask (standar)
IPAddress primaryDNS(8, 8, 8, 8);        // Google DNS (opsional)
IPAddress secondaryDNS(8, 8, 4, 4);      // Google DNS (opsional)

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("ESP32 STARTING WITH STATIC IP...");
  Serial.println("========================================");
  
  // ===== SET STATIC IP =====
  if (!WiFi.config(local_IP, gateway, subnet, primaryDNS, secondaryDNS)) {
    Serial.println("❌ Failed to configure Static IP!");
  } else {
    Serial.println("✅ Static IP configured!");
  }
  
  // ===== CONNECT TO WIFI =====
  Serial.print("Connecting to WiFi: ");
  Serial.println(ssid);
  
  WiFi.mode(WIFI_STA);
  WiFi.begin(ssid, password);
  
  int retries = 0;
  while (WiFi.status() != WL_CONNECTED && retries < 40) {
    delay(500);
    Serial.print(".");
    retries++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println();
    Serial.println("✅ WiFi Connected!");
    Serial.print("📡 IP Address: ");
    Serial.println(WiFi.localIP());  // Harus 192.168.1.100
    Serial.print("📡 Gateway: ");
    Serial.println(WiFi.gatewayIP());
    Serial.print("📶 Signal: ");
    Serial.print(WiFi.RSSI());
    Serial.println(" dBm");
  }
  
  // ... rest of setup
}

void loop() {
  // ===== AUTO-RECONNECT IF DISCONNECTED =====
  static unsigned long lastWiFiCheck = 0;
  if (millis() - lastWiFiCheck > 10000) {
    if (WiFi.status() != WL_CONNECTED) {
      Serial.println("⚠️  WiFi disconnected! Reconnecting...");
      WiFi.disconnect();
      delay(1000);
      WiFi.begin(ssid, password);
    }
    lastWiFiCheck = millis();
  }
  
  // ... rest of loop
}
```

#### ⚙️ Cara Setting Static IP:

1. **Cek IP Router** (gateway):
   - Buka CMD/Terminal
   - Ketik: `ipconfig` (Windows) atau `ifconfig` (Linux/Mac)
   - Lihat "Default Gateway": biasanya **192.168.1.1** atau **192.168.0.1**

2. **Pilih IP untuk ESP32**:
   - Harus dalam range yang sama dengan router
   - Contoh: Jika router 192.168.1.1 → pilih 192.168.1.100 - 192.168.1.254
   - **JANGAN** pilih IP yang sudah dipakai device lain!

3. **Ganti di code**:
   ```cpp
   IPAddress local_IP(192, 168, 1, 100);  // ← Ganti angka terakhir
   IPAddress gateway(192, 168, 1, 1);     // ← IP router
   ```

4. **Upload & Test**:
   - Upload code
   - Buka Serial Monitor
   - Lihat IP: harus **192.168.1.100**
   - Test akses via browser: http://192.168.1.100

**Keuntungan:**
- ✅ IP tidak berubah selamanya (192.168.1.100)
- ✅ Mudah diakses (bookmark IP)
- ✅ Tidak perlu cek Serial Monitor
- ✅ Auto reconnect dengan IP yang sama

**Kerugian:**
- ⚠️ Harus pastikan IP tidak dipakai device lain
- ⚠️ Harus tahu IP router/gateway
- ⚠️ Jika ganti router, harus edit code lagi

---

### ✅ OPSI 3: mDNS (Akses via Nama Domain)
Akses ESP32 via **http://fountain.local** tanpa perlu tahu IP!

#### Code untuk ditambahkan:

```cpp
#include <WiFi.h>
#include <ESPmDNS.h>

// ===== WIFI CONFIGURATION =====
const char* ssid = "NAMA_WIFI_KAMU";      
const char* password = "PASSWORD_WIFI";    

// ===== mDNS CONFIGURATION =====
const char* mdnsName = "fountain";  // Akses via: http://fountain.local

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("ESP32 STARTING WITH mDNS...");
  Serial.println("========================================");
  
  // ===== CONNECT TO WIFI =====
  Serial.print("Connecting to WiFi: ");
  Serial.println(ssid);
  
  WiFi.mode(WIFI_STA);
  WiFi.begin(ssid, password);
  
  int retries = 0;
  while (WiFi.status() != WL_CONNECTED && retries < 40) {
    delay(500);
    Serial.print(".");
    retries++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println();
    Serial.println("✅ WiFi Connected!");
    Serial.print("📡 IP Address: ");
    Serial.println(WiFi.localIP());
  }
  
  // ===== START mDNS =====
  if (MDNS.begin(mdnsName)) {
    Serial.println("✅ mDNS started!");
    Serial.println("========================================");
    Serial.print("🌐 Access via: http://");
    Serial.print(mdnsName);
    Serial.println(".local");
    Serial.println("========================================");
  } else {
    Serial.println("❌ mDNS failed to start!");
  }
  
  // ... rest of setup
}

void loop() {
  // ===== AUTO-RECONNECT =====
  static unsigned long lastWiFiCheck = 0;
  if (millis() - lastWiFiCheck > 10000) {
    if (WiFi.status() != WL_CONNECTED) {
      Serial.println("⚠️  WiFi disconnected! Reconnecting...");
      WiFi.disconnect();
      delay(1000);
      WiFi.begin(ssid, password);
      
      // Restart mDNS setelah reconnect
      if (WiFi.status() == WL_CONNECTED) {
        MDNS.end();
        MDNS.begin(mdnsName);
      }
    }
    lastWiFiCheck = millis();
  }
  
  // ... rest of loop
}
```

**Keuntungan:**
- ✅ Akses via **http://fountain.local** (mudah diingat!)
- ✅ IP boleh berubah, tetap bisa akses
- ✅ Tidak perlu setting router
- ✅ Cocok untuk sistem standalone

**Kerugian:**
- ⚠️ Hanya work di Windows 10+, Mac, Linux (Windows 7 tidak support)
- ⚠️ Kadang lambat resolve (1-2 detik first time)
- ⚠️ Jika banyak device dengan nama sama, bisa conflict

---

## 🏆 REKOMENDASI BERDASARKAN USE CASE

### Untuk Sistem Standalone (Nextion + DFPlayer):
**→ Gunakan OPSI 2: STATIC IP**

**Alasan:**
- ✅ Tidak perlu WiFi (sistem standalone tidak butuh web!)
- ✅ Jika tetap butuh WiFi untuk monitoring, Static IP paling stabil
- ✅ IP tidak berubah, mudah diakses

### Untuk Sistem dengan Web Control:
**→ Gunakan OPSI 1: AUTO-RECONNECT + OPSI 3: mDNS**

**Alasan:**
- ✅ Auto reconnect = tidak perlu programmer
- ✅ mDNS = tidak perlu hafalin IP
- ✅ Akses via http://fountain.local lebih profesional

### Untuk Instalasi Mall/Taman (Production):
**→ Gunakan OPSI 2: STATIC IP + Router DHCP Reservation**

**Alasan:**
- ✅ IP tetap = mudah maintenance
- ✅ DHCP Reservation = tidak perlu edit code ESP32
- ✅ Paling stabil untuk long-term deployment

---

## 🛠️ CARA IMPLEMENTASI

### Langkah 1: Pilih Opsi
Pilih salah satu opsi diatas (1, 2, atau 3).

### Langkah 2: Edit Code
Tambahkan code sesuai opsi yang dipilih ke file:
- `esp32_standalone_fountain.ino` (sistem standalone)
- Atau ESP32 code yang lain

### Langkah 3: Ganti Credentials
```cpp
const char* ssid = "NAMA_WIFI_KAMU";      // ← Ganti!
const char* password = "PASSWORD_WIFI";    // ← Ganti!
```

### Langkah 4: Upload & Test
1. Upload code ke ESP32
2. Buka Serial Monitor (115200 baud)
3. Lihat output:
   ```
   ✅ WiFi Connected!
   📡 IP Address: 192.168.1.100
   ```
4. Test akses via browser (jika pakai web)

### Langkah 5: Test Mati Lampu
1. Cabut power ESP32
2. Tunggu 10 detik
3. Colok lagi power ESP32
4. Cek Serial Monitor → harus auto reconnect
5. Test akses via browser → harus bisa

---

## 🐛 TROUBLESHOOTING

### ❌ WiFi Tidak Connect
**Solusi:**
1. Cek SSID dan password (case-sensitive!)
2. Cek jarak ESP32 ke router (maks 10-20m indoor)
3. Cek frekuensi WiFi: ESP32 hanya support **2.4GHz** (tidak support 5GHz!)
4. Restart router

### ❌ Static IP Tidak Work
**Solusi:**
1. Cek IP gateway (harus sama dengan router)
2. Cek range IP (192.168.1.x atau 192.168.0.x)
3. Pastikan IP tidak dipakai device lain
4. Coba ganti IP lain (contoh: 192.168.1.101, 192.168.1.102)

### ❌ mDNS Tidak Resolve (fountain.local tidak bisa diakses)
**Solusi:**
1. Cek OS: Windows 10+, Mac, atau Linux (Windows 7 tidak support)
2. Install Bonjour Print Services (Windows): https://support.apple.com/kb/DL999
3. Flush DNS cache:
   ```
   Windows: ipconfig /flushdns
   Mac: sudo killall -HUP mDNSResponder
   ```
4. Gunakan IP langsung sebagai fallback

### ❌ WiFi Auto-Reconnect Lambat
**Solusi:**
1. Kurangi interval check dari 10s ke 5s:
   ```cpp
   if (millis() - lastWiFiCheck > 5000) {  // 5 seconds
   ```
2. Tambah retry count:
   ```cpp
   while (WiFi.status() != WL_CONNECTED && retries < 40) {  // 20s timeout
   ```

---

## 📝 CATATAN PENTING

### 🔒 Keamanan WiFi:
- **JANGAN** commit WiFi credentials ke Git/GitHub!
- Simpan di file terpisah (`.env` atau `credentials.h`)
- Tambahkan ke `.gitignore`

### 📡 Frekuensi WiFi:
- ESP32 **HANYA SUPPORT 2.4GHz**
- Tidak support 5GHz WiFi
- Jika router dual-band, pastikan 2.4GHz enabled

### 🔋 Power Requirement:
- WiFi menggunakan banyak daya
- Gunakan power supply **5V 2A** minimum
- Jika brownout restart, gunakan power supply lebih besar

### 📶 Signal Strength:
- Untuk instalasi outdoor, gunakan WiFi extender
- Minimal signal: -70 dBm (cek dengan `WiFi.RSSI()`)
- Jika signal lemah, tambah antenna eksternal

---

## 🎯 KESIMPULAN

**Untuk sistem standalone (Nextion + DFPlayer):**
→ WiFi tidak wajib! Sistem bisa jalan tanpa WiFi.

**Jika tetap butuh WiFi untuk monitoring:**
→ Gunakan **Static IP** (Opsi 2) + **Auto-Reconnect** (Opsi 1)

**Untuk kemudahan akses:**
→ Tambahkan **mDNS** (Opsi 3) → akses via **http://fountain.local**

---

**File terkait:**
- `esp32_standalone_fountain.ino` - Main code
- `SD_CARD_FIX_AND_WIFI_GUIDE.md` - Panduan lengkap
- `STANDALONE_INSTALLATION_GUIDE.md` - Instalasi guide

**Version:** 1.0.0  
**Date:** November 2026
