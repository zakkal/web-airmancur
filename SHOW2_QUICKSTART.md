# SHOW 2 - QUICK START GUIDE

## 🎯 Sistem Template Show 2

Sistem yang sama seperti Show 1 (TANAH AIRKU) - menggunakan **timing file text** yang mudah diedit, kemudian di-generate jadi C++ code.

---

## 📂 Files Yang Terlibat

1. **show2_timing_template.txt** - Edit file ini untuk design choreography
2. **generate_show2.php** - PHP generator (otomatis convert timing → C++)
3. **show2_data.h** - Generated output (C++ data array)
4. **Firmware folder** - Copy show2_data.h ke sini (e.g., standalone_11DECODER_16CH/)

---

## 🚀 Workflow - 5 Langkah

### STEP 1: Edit Timing File

Buka: `show2_timing_template.txt`

```
# Pilih hardware
HARDWARE = POMPA          # or LAMPU or RGB

# Set durasi total
DURATION = 180            # 3:00

# Design choreography
00.00 | CLEAR             # Start: semua OFF
02.00 | 1:ALL             # Decoder 1 semua ON
04.00 | 2:ALL             # Decoder 2 semua ON
06.00 | 1,2,3:ALL         # Decoder 1,2,3 semua ON
10.00 | 10:[15,16]        # Decoder 10 channel 15,16 saja
15.00 | FINALE            # Semua decoder ON
20.00 | CLEAR             # Ending: semua OFF
```

**Format Rules:**
- `TIME | SPEC` (time dalam detik, pakai format 00.00)
- `CLEAR` = semua OFF
- `FINALE` = semua decoder semua channel ON
- `1:ALL` = Decoder 1 semua channel ON
- `1,2,3:ALL` = Multiple decoders ON
- `10:[15,16]` = Decoder 10 channel 15,16 saja
- **NO DELAY!** Waktu 00:00 = START immediately!

### STEP 2: Generate Data

```bash
php generate_show2.php
```

Output:
```
✅ Show 2 generated successfully!
📄 Output: show2_data.h
📊 Total keyframes: 7
⏱️  Duration: 180s
```

### STEP 3: Copy ke Firmware

**Option A - Pompa (11 decoder):**
```bash
copy show2_data.h standalone_11DECODER_16CH\show2_data.h
```

**Option B - Lampu (9 decoder):**
```bash
copy show2_data.h standalone_9DECODER_30CH\show2_data.h
```

**Option C - RGB (1 decoder):**
```bash
copy show2_data.h standalone_1DECODER_RGB\show2_data.h
```

### STEP 4: Update Firmware Duration

Edit firmware .ino file, update line:

```cpp
const int show2Duration = 180;  // Update sesuai DURATION di template
```

### STEP 5: Upload & Test

1. Compile firmware di Arduino IDE
2. Upload ke ESP32
3. Open Serial Monitor → tunggu "READY!"
4. Test:
   - **Web UI:** http://192.168.43.51/ (or ESP32 IP)
   - **MONAS Control:** `GET http://192.168.43.51/start2`
   - **Button:** Press physical button (if available)

---

## 🎛️ Hardware Options

### A) POMPA (11 Decoder × 16 Channels = 176 channels)
```
HARDWARE = POMPA
```
- **Decoders:** 1-11
- **Channels per decoder:** 1-16
- **ESP32 IP:** 192.168.43.51
- **Firmware folder:** `standalone_11DECODER_16CH/`

### B) LAMPU (9 Decoder × 30 Channels = 270 channels)
```
HARDWARE = LAMPU
```
- **Decoders:** 1-9
- **Channels per decoder:** 1-30
- **ESP32 IP:** 192.168.43.52
- **Firmware folder:** `standalone_9DECODER_30CH/`

### C) RGB (1 Decoder × 30 Channels = 30 channels)
```
HARDWARE = RGB
```
- **Decoders:** 1 only
- **Channels per decoder:** 1-30 (10 RGB lights, 3 channels each)
- **ESP32 IP:** 192.168.43.53
- **Firmware folder:** `standalone_1DECODER_RGB/`

---

## 💡 Tips & Tricks

### Timing Best Practices
- **Relay safety:** Jangan ganti state terlalu cepat! Min 2-10 detik interval
- **NO DELAY:** Waktu 03:00 = START di 03:00, BUKAN delay dulu baru start
- **Precision:** Pakai format 00.00 untuk decimal seconds (e.g., 02.50 = 2.5 detik)

### Common Patterns

**Pattern 1: Sequential Turn ON**
```
00.00 | CLEAR
02.00 | 1:ALL
04.00 | 2:ALL
06.00 | 3:ALL
08.00 | 4:ALL
```

**Pattern 2: Group Activation**
```
00.00 | CLEAR
05.00 | 1,2,3:ALL          # Group A
10.00 | 4,5,6:ALL          # Group B
15.00 | 7,8,9:ALL          # Group C
```

**Pattern 3: Specific Channels**
```
00.00 | CLEAR
02.00 | 10:[15,16]         # Decoder 10, Ch 15-16
04.00 | 11:[1,2,4,5,6,7]   # Decoder 11, Ch 1,2,4,5,6,7
06.00 | 9:[9]              # Decoder 9, Ch 9 only
```

**Pattern 4: Build Up to Finale**
```
00.00 | CLEAR
10.00 | 1,2,3:ALL
20.00 | 4,5,6:ALL
30.00 | 7,8,9:ALL
40.00 | FINALE             # ALL ON
45.00 | CLEAR
```

### Debugging

**Problem:** Generator error "Invalid spec format"
**Solution:** Check format `TIME | SPEC` - must have space around `|`

**Problem:** Channels tidak nyala
**Solution:** 
- Cek decoder number (1-11 untuk pompa, 1-9 untuk lampu)
- Cek channel number (1-16 untuk pompa, 1-30 untuk lampu)
- Pastikan format: `10:[15,16]` NOT `10:15,16`

**Problem:** Show terlalu cepat/lambat
**Solution:** Update `DURATION` di template, generate ulang

---

## 🎭 Example: Show 2 untuk Pompa (3 menit)

```
HARDWARE = POMPA
DURATION = 180
SHOW_NAME = Wave Spectacular

# Opening (0:00-0:20)
00.00 | CLEAR
02.00 | 10:[15,16]
04.00 | 11:[1,2,4,5,6,7]
08.00 | 1,2,3:ALL

# Build Up (0:20-1:00)
20.00 | 4:ALL
25.00 | 5:ALL
30.00 | 6:ALL
35.00 | 7:ALL
40.00 | 8:ALL

# Middle Section (1:00-2:00)
60.00 | 1,2,3,4:ALL
70.00 | 5,6,7,8:ALL
80.00 | 9,10,11:ALL
90.00 | CLEAR

# Repeat Pattern (2:00-2:40)
120.00 | 1,2,3:ALL
125.00 | 4,5,6:ALL
130.00 | 7,8,9:ALL
135.00 | 10,11:ALL

# Grand Finale (2:40-3:00)
160.00 | FINALE
170.00 | CLEAR
```

Generate:
```bash
php generate_show2.php
copy show2_data.h standalone_11DECODER_16CH\show2_data.h
```

Update firmware:
```cpp
const int show2Duration = 180;
```

Upload & Test!

---

## 📞 Troubleshooting

### Generator Issues
- Pastikan PHP installed: `php -v`
- File path benar: `show2_timing_template.txt` harus ada
- Format correct: `TIME | SPEC` dengan space

### Compilation Issues
- Include `show2_data.h` di firmware:
  ```cpp
  #include "show2_data.h"
  ```
- Update duration variable:
  ```cpp
  const int show2Duration = 180;
  ```

### Runtime Issues
- Cek Serial Monitor untuk error messages
- Test manual: `http://192.168.43.51/start2`
- Verify DMX enabled: Look for "✅ DMX enabled" di Serial

---

## 🎉 You're Ready!

1. ✅ Edit `show2_timing_template.txt`
2. ✅ Run `php generate_show2.php`
3. ✅ Copy `show2_data.h` to firmware folder
4. ✅ Update `show2Duration` variable
5. ✅ Upload & Test!

**Happy choreographing! 🎭💧✨**
