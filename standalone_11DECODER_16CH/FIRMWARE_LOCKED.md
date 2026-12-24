# 🔒 FIRMWARE LOCKED - DO NOT MODIFY

## ⚠️ IMPORTANT

**Firmware `standalone_11DECODER_16CH.ino` SUDAH FINAL dan TIDAK AKAN DIUBAH!**

---

## ✅ CURRENT STATUS

### Hardware Configuration
- **Decoder 1-10**: 16 channels each = 160 channels
- **Decoder 11**: 7 channels only = 7 channels
- **TOTAL**: 167 channels
- **ESP32 IP**: 192.168.43.51
- **WiFi**: zakkal / zakkal0306

### Shows Available
- **Show 1**: Custom Decoder 10-11 Highlight (3:03 / 183s)
- **Show 2**: Rapid "Nembak" Pattern (3:02 / 182s)

### Endpoints (MONAS Control Compatible)
- `/` → Web interface
- `/start1` → Start Show 1
- `/start2` → Start Show 2
- `/stop` → Stop show
- `/status` → Status check
- `/vol+` → Volume up
- `/vol-` → Volume down

### DMX Addressing
Sequential: DMX 1-167
- Decoder 1: DMX 1-16
- Decoder 2: DMX 17-32
- Decoder 3: DMX 33-48
- Decoder 4: DMX 49-64
- Decoder 5: DMX 65-80
- Decoder 6: DMX 81-96
- Decoder 7: DMX 97-112
- Decoder 8: DMX 113-128
- Decoder 9: DMX 129-144
- Decoder 10: DMX 145-160
- Decoder 11: DMX 161-167 (7 channels only)

### DIP Switch Settings
See: `DIP_SWITCH_SETTINGS.md`

---

## 🎵 ADD NEW SHOWS

Kalau mau tambah Show 3, 4, dst:

1. **Use Visual Editor**:
   - Open: `choreo_visual_editor.html`
   - Bikin choreography baru
   - Export PHP code

2. **Generate Show Data**:
   ```bash
   php generate_show3_custom.php
   ```

3. **Update Firmware**:
   - Add `#include "show3_data.h"` di firmware
   - Add endpoint `/start3`
   - Tambah switch case di `startShow(3)`
   - Upload firmware baru

---

## 📂 FILES (DO NOT DELETE)

### Core Firmware
- `standalone_11DECODER_16CH.ino` (MAIN FIRMWARE - LOCKED)
- `show1_data.h` (Show 1 choreography)
- `show2_data.h` (Show 2 choreography)

### Documentation
- `DMX_ADDRESS_MAP.md` (DMX address mapping)
- `DIP_SWITCH_SETTINGS.md` (DIP switch configuration)
- `DECODER_11_ONLY_7CH.md` (Important: Decoder 11 limitation)
- `MONAS_CONTROL_READY.md` (Web control guide)
- `SHOW2_RAPID_NEMBAK.md` (Show 2 documentation)
- `CUSTOM_PATTERN.md` (Show 1 documentation)

### Tools
- `generate_custom_176ch.php` (Show 1 generator - corrected to 167ch)
- `generate_show2_custom.php` (Show 2 generator)
- `choreo_visual_editor.html` (Visual choreography editor)
- `VISUAL_EDITOR_V2_GUIDE.md` (Editor usage guide)

---

## 🚫 WHAT NOT TO DO

1. ❌ **Jangan edit** `standalone_11DECODER_16CH.ino` kecuali untuk:
   - Add show baru (show3, show4, dst)
   - Fix bug critical

2. ❌ **Jangan ubah** DMX addressing (sudah sequential 1-167)

3. ❌ **Jangan ubah** pin configuration (DMX GPIO 16/17, DFPlayer GPIO 25/26)

4. ❌ **Jangan ubah** WiFi SSID/Password (zakkal/zakkal0306)

5. ❌ **Jangan ubah** IP address (192.168.43.51 DHCP)

6. ❌ **Jangan delete** show data files (show1_data.h, show2_data.h)

---

## ✅ WHAT YOU CAN DO

1. ✅ **Add show baru** (Show 3, 4, 5, ...)
   - Use visual editor
   - Generate PHP
   - Add to firmware

2. ✅ **Edit choreography** existing show:
   - Regenerate show data with new pattern
   - Replace `show1_data.h` or `show2_data.h`
   - Re-upload firmware

3. ✅ **Test manual control**:
   - Use `manual_control_16ch.ino` (separate firmware)
   - Access http://192.168.43.51

4. ✅ **Monitor via MONAS Control**:
   - Access: http://127.0.0.1:8000/monas-control
   - Play Show 1 or Show 2
   - Adjust volume

---

## 🔄 SYSTEM ARCHITECTURE

```
POMPA SYSTEM (192.168.43.51)
├── Hardware: 11 Decoder × 16CH (167 total)
├── Firmware: standalone_11DECODER_16CH.ino (LOCKED ✅)
├── Show 1: Custom Highlight (3:03)
├── Show 2: Rapid Nembak (3:02)
└── Control: MONAS Control (Laravel)

LAMPU SYSTEM (192.168.43.52)
├── Hardware: 9 Decoder × 30CH (270 total)
├── Firmware: TBD (future)
└── DMX: See DMX_ADDRESS_30CH_GUIDE.md
```

---

## 📞 SUPPORT

Kalau ada masalah:
1. Check documentation files di folder ini
2. Test dengan manual control firmware
3. Verify DIP switch settings
4. Check ESP32 serial monitor

---

**Last Update**: 2026-12-19  
**Status**: ✅ LOCKED - PRODUCTION READY  
**Version**: v2.0 (Show 1 + Show 2)
