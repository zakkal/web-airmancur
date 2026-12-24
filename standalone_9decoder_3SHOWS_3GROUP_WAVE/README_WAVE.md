# 🌊 MONAS WAVE CHASE EFFECT

## ✅ PATTERN BARU - COREO BAGUS!

**Wave Chase Effect:**
- Setiap group nyala selama **2 detik**
- Dalam 2 detik itu ada **wave/running effect** (seperti air mengalir)
- **10 sub-steps** per group (**200ms** per step) = **PELAN & JELAS!**
- Channel nyala berurutan dengan fade tail (seperti ekor komet)

## 🎨 EFEK VISUAL

**Detik 0-2: Group 1 (Ch 1,4,7,10...)**
- Channel nyala **berurutan** dari ch1 → ch4 → ch7 → ... → ch268
- Setiap channel punya "ekor" fade (brightness 255→200→150→100→50)
- Seperti **gelombang air** yang jalan!

**Detik 2-4: Group 2 (Ch 2,5,8,11...)**
- Sama, tapi untuk group 2
- Wave running effect

**Detik 4-6: Group 3 (Ch 3,6,9,12...)**
- Sama, tapi untuk group 3
- Wave running effect

**Terus repeat** sampai show selesai!

## 🚀 TIMING

- **Group duration:** 2 detik (tidak cepat-cepat)
- **Wave steps:** 10 steps per 2 detik (**LEBIH LAMBAT!**)
- **Wave interval:** 200ms per step (smooth & visible)
- **Fade tail:** 5 channels (peak + 4 tail channels)

## 📁 FILE TO UPLOAD

```
standalone_9decoder_3SHOWS_3GROUP_WAVE.ino
```

## 🌐 WEB CONTROL

http://192.168.43.51/

- Show 1: TANAH AIRKU (3:11) - Wave chase
- Show 2: BUNGONG JEUMPA (3:09) - Wave chase
- Show 3: RASA SAYANGE (2:45) - Wave chase

## 🎯 KEUNGGULAN

✅ **Tidak diem** - Ada wave running effect  
✅ **Tidak terlalu cepat** - 2 detik per group  
✅ **Running pelan** - 200ms per step (keliatan jelas!)  
✅ **Bagus** - Fade tail effect seperti komet  
✅ **Clear** - Jelas keliatan group mana yang aktif  

## 📊 TECHNICAL

- Peak brightness: 255 (channel aktif)
- Tail 1: 200
- Tail 2: 150
- Tail 3: 100
- Tail 4: 50
- Other: 0

Wave formula:
```
wavePos = (currentStep * 90 / 10) % 90  // 10 steps, slower
distance = abs(channelIndex - wavePos)
brightness = fadeArray[distance]
```

## 🔧 UPLOAD

1. Arduino IDE
2. Load file ini
3. Board: ESP32-S3-N16R8
4. Port: COM5
5. Upload
6. Test: http://192.168.43.51/start1

## 🎉 RESULT

Choreography yang **jalan/wave** dengan timing **2 detik per group**!
Tidak cepat, tidak diem, **perfect!** 🌊
