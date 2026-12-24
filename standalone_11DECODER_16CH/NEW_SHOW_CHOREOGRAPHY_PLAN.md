# 🎵 NEW SHOW CHOREOGRAPHY - PLANNING DOCUMENT

## 📊 TOTAL DURASI: 3:05 (185 detik)

---

## 🎭 SECTION 1: OPENING SEQUENCE (00:00 - 01:04)

### ⏱️ 00:00 - 00:04 (4 detik)
**Base Pattern:**
- Dec 10: Ch 15, 16
- Dec 11: Ch 1, 2, 4, 5, 6, 7

**Plus Sequential (nyusul):**
- Dec 1: ALL channels (nyala semua 16 channel)
- Dec 2: ALL channels
- Dec 3: ALL channels
- Dec 8: ALL channels
- Dec 10: sudah ON dari base pattern

❓ **PERTANYAAN**: 
- Dec 1,2,3,8 nyala **bersamaan** atau **berurutan**?
- Kalau berurutan: Dec 1 → Dec 2 → Dec 3 → Dec 8?
- Interval: Langsung (0ms) atau ada jeda (500ms)?

---

### ⏱️ 00:04 - 00:06 (2 detik)
**Semua dari 00:00-00:04 tetap ON**

**Tambahan:**
- Dec 8: Ch 16 (tambahan, Dec 8 sudah ON semua dari sebelumnya)
- Dec 11: Ch 14

---

### ⏱️ 00:07 - 00:16 (9 detik)
**Semua dari 00:04-00:06 tetap ON**

**Tambahan:**
- Dec 9: Ch 9
- Dec 11: Ch 3
- Dec 10: Ch 1

---

### ⏱️ 00:17 - 00:28 (11 detik)
**RESET - Pattern baru:**
- Dec 9: Ch 1, 2, 11, 12, 14, 15
- Dec 11: Ch 12, 13

---

### ⏱️ 00:29 - 00:37 (8 detik)
**Semua dari 00:17-00:28 tetap ON**

**Tambahan:**
- Dec 9: Ch 10, 16
- Dec 11: Ch 4

---

### ⏱️ 00:38 - 00:48 (10 detik) 🔥 FULL WALL
**DECODER SELENOID LURUS - ALL CHANNELS ON:**
- Dec 1: Ch 1-16 ALL ON
- Dec 2: Ch 1-16 ALL ON
- Dec 3: Ch 1-16 ALL ON
- Dec 4: Ch 1-16 ALL ON
- Dec 6: Ch 1-16 ALL ON
- Dec 7: Ch 1-16 ALL ON

**Total: 6 decoder × 16 channel = 96 channels ON**

---

### ⏱️ 00:49 - 00:59 (10 detik)
**Back to base pattern:**
- Dec 10: Ch 15, 16
- Dec 11: Ch 1, 2, 4, 5, 6, 7

---

### ⏱️ 01:00 - 01:04 (4 detik) - BUILD UP
**Base pattern + Full wall:**
- Dec 10: Ch 15, 16
- Dec 11: Ch 1, 2, 4, 5, 6, 7
- **Dec 4: Ch 1-16 ALL ON**
- **Dec 6: Ch 1-16 ALL ON**
- **Dec 7: Ch 1-16 ALL ON**

---

## 🎭 01:04 - 01:05: CURTAIN EFFECT (1 detik)

### 🎬 Efek Tirai Menutup
**Dec 4, 6, 7 mati sequential seperti tirai:**

**Opsi A - Sequential per decoder:**
```
01:04.000: Dec 4 ALL OFF
01:04.300: Dec 6 ALL OFF
01:04.600: Dec 7 ALL OFF
01:05.000: ALL OFF complete
```

**Opsi B - Running per channel (lebih smooth):**
```
Dec 4 Ch 1 OFF → Ch 2 OFF → ... → Ch 16 OFF
Dec 6 Ch 1 OFF → Ch 2 OFF → ... → Ch 16 OFF
Dec 7 Ch 1 OFF → Ch 2 OFF → ... → Ch 16 OFF
(Total 48 step dalam 1 detik = ~20ms per step)
```

❓ **PERTANYAAN**: Pilih Opsi A atau B?

---

## 🔁 01:06 - 03:02: LOOPING SECTION (116 detik = 1:56)

### Loop Pattern:
**Ulangi dari 00:00 sampai 01:04** (tidak termasuk curtain effect)

**Durasi 1 loop: 64 detik**

**Jumlah loop:**
- Loop 1: 01:06 - 02:10 (64 detik)
- Loop 2: 02:10 - 03:02 (52 detik - loop terputus untuk finale)

❓ **PERTANYAAN**: 
- Loop FULL (00:00-01:04 termasuk curtain) atau hanya pattern?
- Kalau terputus di loop 2, berhenti di timing berapa?

---

## 🔥 03:02 - 03:05: GRAND FINALE (3 detik)

### ALL 176 CHANNELS ON
**Semua decoder 1-11, semua channel 1-16 NYALA:**
```
Dec 1: Ch 1-16 (16 ch)
Dec 2: Ch 1-16 (16 ch)
Dec 3: Ch 1-16 (16 ch)
Dec 4: Ch 1-16 (16 ch)
Dec 5: Ch 1-16 (16 ch)
Dec 6: Ch 1-16 (16 ch)
Dec 7: Ch 1-16 (16 ch)
Dec 8: Ch 1-16 (16 ch)
Dec 9: Ch 1-16 (16 ch)
Dec 10: Ch 1-16 (16 ch)
Dec 11: Ch 1-16 (16 ch)
----------------------------
TOTAL: 176 channels ON!
```

**03:05: END - ALL OFF**

---

## ❓ KONFIRMASI YANG DIBUTUHKAN:

### 1️⃣ Dec 1,2,3,8 di awal (00:00-00:04):
- [ ] Nyala **BERSAMAAN** (timestamp sama)
- [ ] Nyala **BERURUTAN** (Dec 1 → 2 → 3 → 8)
- Interval jika berurutan: _____ ms

### 2️⃣ Curtain Effect (01:04-01:05):
- [ ] **Opsi A**: Per decoder (Dec 4 → 6 → 7) dengan interval 300ms
- [ ] **Opsi B**: Running per channel (lebih halus, 48 steps)

### 3️⃣ Looping (01:06-03:02):
- [ ] Loop FULL termasuk curtain effect
- [ ] Loop tanpa curtain (langsung ke pattern awal)
- [ ] Jumlah loop penuh: ____ kali
- [ ] Loop terakhir berhenti di detik: _____

### 4️⃣ Ending setelah 03:05:
- [ ] Mati semua langsung
- [ ] Mati dengan curtain effect juga
- [ ] Fade out gradual

---

## 📊 ESTIMASI KEYFRAMES:

### Section 1 (00:00-01:05): ~15 keyframes
### Looping (01:06-03:02): ~30 keyframes (loop 2x)
### Finale (03:02-03:05): ~5 keyframes
### **TOTAL: ~50 keyframes** (lebih efisien dari show sebelumnya!)

---

## 🎯 NEXT STEP:

**Tolong jawab 4 konfirmasi di atas**, nanti saya langsung generate:
1. `generate_new_show.php` (PHP generator)
2. `show2_data.h` (Firmware data file)
3. Update firmware duration

Siap? 🚀
