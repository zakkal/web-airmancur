# 💡 LIGHT SHOW - 9 DECODER GROUP ALTERNATING

## 🎯 Konsep
Choreography lampu sederhana dengan 3 group yang bergantian nyala. Kalo Group A nyala, Group B & C mati. Kalo Group B nyala, Group A & C mati, dan seterusnya.

## 🔧 Hardware Configuration
- **9 Decoders**: Decoder 1-9
- **30 Channels per decoder**
- **Total**: 270 channels (9 × 30)
- **Duration**: 3:00 (180 seconds)

## 🎭 Group Configuration

### Group A: Decoder 1, 2, 3
- 90 channels (3 × 30)
- Nyala di detik: 0, 15, 30, 45, 60, 75, 90, 105, 120, 135, 150, 165

### Group B: Decoder 4, 5, 6
- 90 channels (3 × 30)
- Nyala di detik: 5, 20, 35, 50, 65, 80, 95, 110, 125, 140, 155, 170

### Group C: Decoder 7, 8, 9
- 90 channels (3 × 30)
- Nyala di detik: 10, 25, 40, 55, 70, 85, 100, 115, 130, 145, 160, 175

## ⏱️ Timeline

```
00:00 ═══════════════════════════════════════════════════════════
      ║ GROUP A ON (Dec 1,2,3) - 90 channels
      ║ Group B, C OFF
      ╠═══════════════════════════════════════════════════════════
00:05 ║ GROUP B ON (Dec 4,5,6) - 90 channels
      ║ Group A, C OFF
      ╠═══════════════════════════════════════════════════════════
00:10 ║ GROUP C ON (Dec 7,8,9) - 90 channels
      ║ Group A, B OFF
      ╠═══════════════════════════════════════════════════════════
00:15 ║ GROUP A ON (Dec 1,2,3) - Pattern repeats
      ╠═══════════════════════════════════════════════════════════
      ... (continue repeating A → B → C)
      ╠═══════════════════════════════════════════════════════════
03:00 ║ ALL OFF
      ╚═══════════════════════════════════════════════════════════
```

## 📊 Statistics

| Metric | Value |
|--------|-------|
| Total keyframes | 37 |
| Interval per group | 5 seconds |
| Total cycles | 12 (each group appears 12 times) |
| Active channels per step | 90 (33.3%) |
| Pattern | A → B → C (repeat) |

## 🎨 Visual Pattern

```
Time:  0s   5s  10s  15s  20s  25s  30s  35s  40s  45s...
       ▓▓▓ ░░░ ░░░  ▓▓▓ ░░░ ░░░  ▓▓▓ ░░░ ░░░  ▓▓▓    Group A
       ░░░ ▓▓▓ ░░░  ░░░ ▓▓▓ ░░░  ░░░ ▓▓▓ ░░░  ░░░    Group B
       ░░░ ░░░ ▓▓▓  ░░░ ░░░ ▓▓▓  ░░░ ░░░ ▓▓▓  ░░░    Group C

▓▓▓ = ON (255)
░░░ = OFF (0)
```

## 🔧 Customization

Mau ubah timing? Edit file `generate_light_show_9decoder.php`:

```php
// Timing configuration
$intervalPerGroup = 5;     // Ganti jadi 3, 10, atau nilai lain (detik)
$totalDuration = 180;      // Ganti durasi total (detik)

// Groups configuration - mau ubah grouping?
$groups = [
    'A' => [1, 2, 3],      // Group A: decoder mana aja
    'B' => [4, 5, 6],      // Group B: decoder mana aja
    'C' => [7, 8, 9],      // Group C: decoder mana aja
];
```

Setelah edit, jalankan:
```bash
php generate_light_show_9decoder.php
```

## 📁 Generated Files

- **Generator**: `generate_light_show_9decoder.php`
- **Output**: `standalone_9DECODER_30CH/light_show_data.h`

## 🚀 Integration

File `light_show_data.h` siap dipakai di firmware ESP32! Format nya sama dengan show1, show2, show3 yang sudah ada.

---
**Created**: 19 Desember 2026  
**Type**: Simple Group Alternating Pattern  
**Status**: ✅ Ready to use
