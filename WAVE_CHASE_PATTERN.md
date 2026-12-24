# Wave Chase Pattern Generator

## 🎬 Overview

Script PHP untuk generate choreography show dengan pattern **wave chase** (running light) otomatis.

## ✨ Pattern Description

### Pattern Flow:
1. **Forward Wave (Ch 1 → 30)**
   - Channel 1 nyala di 0ms
   - Channel 2 nyala di 100ms
   - Channel 3 nyala di 200ms
   - ...
   - Channel 30 nyala di 2900ms
   - **Channel 1-29 mati pas Channel 30 nyala**

2. **Backward Wave (Ch 30 → 1)**
   - Channel 30 nyala di 3000ms
   - Channel 29 nyala di 3100ms
   - Channel 28 nyala di 3200ms
   - ...
   - Channel 1 nyala di 5900ms
   - **Channel 30-2 mati pas Channel 1 nyala**

3. **Loop**: Pattern repeat terus (1→30→1→30...)

### Visual Representation:
```
Time:  0ms  100ms 200ms ... 2900ms 3000ms 3100ms ... 5900ms
       |    |     |         |      |      |           |
Ch 1:  ON -------------------------------- ON -------- OFF
Ch 2:  --- ON ---------------------------- ON -------- OFF
Ch 3:  ------ ON ------------------------- ON -------- OFF
...
Ch 30: ---------------------------- ON ------------------- OFF
       
       [    FORWARD (1→30)      ] [   BACKWARD (30→1)    ]
```

## 🚀 Usage

### Generate Show:
```bash
cd "c:\projectwater\projectwater mqtt"
php generate_wave_chase_show.php
```

### Configuration (Edit script):
```php
$showName = "Wave Chase 1-30 Loop";
$decoderId = 1;              // Decoder yang dipakai
$effectId = 5;               // 1=Rainbow, 2=Strobe, 3=Fade, 4=Chase, 5=Blink, etc
$effectName = "Blink";
$speed = 80;                 // Speed 0-100%
$brightness = 100;           // Brightness 0-100%
$intervalMs = 100;           // Interval antar channel (milliseconds)
$totalCycles = 10;           // Berapa kali pattern repeat
```

## 📊 Generated Show Details

### Default Configuration:
- **Show Name**: Wave Chase 1-30 Loop
- **Decoder**: 1
- **Effect**: Blink (ID: 5)
- **Speed**: 80%
- **Brightness**: 100%
- **Interval**: 100ms per channel
- **Cycle Duration**: 6 seconds (3s forward + 3s backward)
- **Total Cycles**: 10
- **Total Duration**: 60 seconds
- **Loop Mode**: Forever
- **Total Keyframes**: 1,200

### Timing Breakdown:
- **Forward (1→30)**: 3.0 seconds (30 channels × 100ms)
- **Backward (30→1)**: 3.0 seconds (30 channels × 100ms)
- **Total per cycle**: 6.0 seconds
- **10 cycles**: 60.0 seconds

## 🎯 Pattern Logic

### Forward Wave (1→30):
```php
for ($ch = 1; $ch <= 30; $ch++) {
    // Start effect di channel ini
    keyframe: timestamp=$currentTime, type=effect, channel=$ch
    
    // Turn OFF pas channel 30 nyala
    if ($ch < 30) {
        turnOffTime = $currentTime + (30 - $ch) * $intervalMs
        keyframe: timestamp=$turnOffTime, type=effect_off, channel=$ch
    }
    
    $currentTime += $intervalMs
}
```

### Backward Wave (30→1):
```php
for ($ch = 30; $ch >= 1; $ch--) {
    // Start effect di channel ini
    keyframe: timestamp=$currentTime, type=effect, channel=$ch
    
    // Turn OFF pas channel 1 nyala
    if ($ch > 1) {
        turnOffTime = $currentTime + ($ch - 1) * $intervalMs
        keyframe: timestamp=$turnOffTime, type=effect_off, channel=$ch
    }
    
    $currentTime += $intervalMs
}
```

## 🎨 Effect Options

Ganti `$effectId` dan `$effectName`:

| ID | Name    | Description                      |
|----|---------|----------------------------------|
| 1  | Rainbow | Gradient rainbow effect          |
| 2  | Strobe  | Fast blinking strobe             |
| 3  | Fade    | Smooth fade in/out               |
| 4  | Chase   | Chasing light pattern            |
| 5  | Blink   | Simple on/off blink (recommended)|
| 6  | Wave    | Wave motion effect               |
| 7  | Fire    | Fire flicker simulation          |
| 8  | Ocean   | Ocean wave blue effect           |
| 9  | Police  | Red-blue alternating             |

## ⚡ Performance

- **Interval 100ms** = Smooth, visible wave
- **Interval 50ms** = Faster wave, more dramatic
- **Interval 200ms** = Slower, easier to see individual channels
- **Interval 20ms** = Very fast, blur effect

## 🔧 Customization Examples

### Fast Wave (50ms):
```php
$intervalMs = 50;  // 50ms interval = 1.5s per direction
$totalCycles = 20; // 20 cycles = 60s total
```

### Slow Wave (200ms):
```php
$intervalMs = 200; // 200ms interval = 6s per direction
$totalCycles = 5;  // 5 cycles = 60s total
```

### Different Effect (Rainbow):
```php
$effectId = 1;
$effectName = "Rainbow";
$speed = 100;      // Max speed untuk smooth rainbow
```

### Multiple Decoders:
Generate show untuk each decoder:
```php
// Decoder 1
$decoderId = 1;
// Run script

// Decoder 2
$decoderId = 2;
// Run script again
```

## 📝 Notes

1. **Channel Overlap**: Channel baru nyala sebelum channel lama mati (trail effect)
2. **Loop Forever**: Show set ke loop `-1` (infinite loop)
3. **Database**: Keyframes saved ke `show_keyframes` table
4. **Activity Log**: Auto-logged di `activity_logs` table

## 🎬 View Show

After generation:
1. Open browser: `http://127.0.0.1:8000/show-decoder-config`
2. Find show: "Wave Chase 1-30 Loop"
3. Click "Play" atau "Schedule"

## 🐛 Troubleshooting

### Show tidak muncul:
```bash
php artisan optimize:clear
```

### Keyframes tidak terurut:
Script sudah auto-sort by timestamp, tapi cek:
```php
usort($keyframes, fn($a, $b) => $a['timestamp'] <=> $b['timestamp']);
```

### Pattern terlalu cepat/lambat:
Edit `$intervalMs` di script, terus run ulang.

---

**Created by**: Auto-generator script  
**Date**: 2026-11-19  
**Version**: 1.0
