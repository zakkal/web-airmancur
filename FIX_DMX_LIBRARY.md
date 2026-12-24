# 🔧 FIX DMX LIBRARY CRASH

## Problem:
ESP32 crash dengan error:
```
abort() was called at PC 0x40088d8b on core 1
expression: uart_driver_install(uart_nr, rx_buffer_size, tx_buffer_size, 20, &(uart->uart_event_queue), 0)
```

Ini artinya **DMX library conflict** dengan UART (Serial) lain!

---

## 🎯 ROOT CAUSE:

**DFPlayer menggunakan Serial1 (GPIO 18/19)**  
**DMX library juga mau pakai UART yang sama!**

**CONFLICT!** → ESP32 crash!

---

## ✅ SOLUTION 1: Ganti DMX ke UART2 (RECOMMENDED)

ESP32 punya 3 UART:
- UART0: USB Serial (debugging)
- UART1: DFPlayer (GPIO 18/19) ✅ SUDAH DIPAKAI
- UART2: **AVAILABLE!** (bisa pakai GPIO lain)

### Code Fix:

Ganti DMX pins ke UART2:

```cpp
// OLD (conflict dengan DFPlayer):
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

// NEW (pakai GPIO lain yang ga conflict):
#define DMX_TX_PIN 25  // ← GPIO 25 (UART2 TX)
#define DMX_RX_PIN 26  // ← GPIO 26 (UART2 RX)
#define DMX_DE_PIN 4   // Keep sama
```

---

## ✅ SOLUTION 2: Pakai Library DMX Lain

Pakai library **ESP32-DMX** (by Lukas Salomon) yang lebih stabil:

### Install Library:
1. Arduino IDE → Tools → Manage Libraries
2. Search: **"ESP32-DMX"** by Lukas Salomon
3. Install
4. Restart Arduino IDE

### Code Change:
```cpp
// OLD:
#include <esp_dmx.h>

// NEW:
#include <ESPDMX.h>
DMXESPSerial dmx;
```

---

## ✅ SOLUTION 3: Pakai Code Existing yang WORKS

Kamu punya code lama yang **SUDAH WORKS** di:
`esp32_dmx_4channel\esp32_dmx_mqtt\esp32_dmx_mqtt.ino`

Code itu pakai DMX library yang **GA CRASH**!

---

## 🚀 QUICK FIX (PALING GAMPANG):

Saya buat version baru dengan **DMX pins pindah** supaya ga conflict!

Tunggu sebentar...
