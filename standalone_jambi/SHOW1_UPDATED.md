# ✅ SHOW 1 UPDATED - 17:09 VERSION

File `standalone_jambi.ino` sudah diupdate dengan Show 1 yang baru!

---

## 🎵 Show 1 Specifications

- **Audio**: 001.mp3 
- **Duration**: 17:09 (1,029 seconds)
- **Total Steps**: 604 steps
- **Channels**: 60 (auto-mirrored to 120)

---

## 🎭 Choreography Details

### Phase 1: Silent/Dark (0-11 seconds)
- Semua channel OFF
- Delay sebelum choreography mulai

### Phase 2: Intro - Random Sequential Buildup (11-26 seconds)
- Channel nyala satu per satu secara **random tapi berurutan**
- Speed: **Medium** (500ms per channel)
- Pattern: Accumulative (channel yang nyala tetap nyala)

### Phase 3: Main Choreography (26s - 1000s)
- Random patterns dengan **medium speed**
- Ganti pattern setiap **2 detik**
- Density: 10-25 channels ON per pattern
- Style: **Random tapi teratur, tidak terlalu cepat/lambat**

### Phase 4: Climax (1000s - 1020s)
- Semua channel **FULL ON**
- Flicker effect (random 5-10 channels OFF setiap 300ms)
- Speed: Fast flicker untuk climax

### Phase 5: Outro - Fade Out (1020s - 1029s)
- Turn off channels secara gradual
- Random channels OFF setiap 500ms
- Ending: Semua OFF

---

## 📊 Comparison dengan Versi Lama

| Aspect | Old Version | New Version |
|--------|-------------|-------------|
| Duration | 20:26 (1,226s) | **17:09 (1,029s)** |
| Steps | 698 | **604** |
| Start Time | 0s | **11s (delayed)** |
| Style | Wave buildup | **Random sequential** |
| Speed | Mixed | **Medium (consistent)** |

---

## 🎯 Yang Berubah

✅ **Duration**: 20:26 → 17:09  
✅ **Choreography**: Wave → Random sequential  
✅ **Start time**: Langsung → Delay 11 detik  
✅ **Speed**: Konsisten medium (tidak terlalu cepat/lambat)  
✅ **Pattern**: Lebih ngacak tapi tetap teratur  

---

## 🔧 Technical Changes

### In `startShow1()`:
```cpp
Serial.println("Duration: 17:09 (1029 seconds)");
Serial.println("Music: 001.mp3 (17:09)");
```

### In `updateShow1()`:
```cpp
if (elapsed >= 1029000) {  // 17:09 = 1029s
  stopShow();
}
```

### Show Data:
- **604 steps** (was 698)
- First 11 seconds: All channels OFF
- Random sequential patterns starting at 11s

---

## 📝 Upload Instructions

1. **DIP Switch sudah benar?**
   - Decoder 1: Address 1 (switch 1 ON)
   - Decoder 2: Address 31 (switch 1,2,3,4,5 ON)
   - Decoder 3: Address 61 (switch 1,3,4,5,6 ON, **switch 2 OFF**)
   - Decoder 4: Address 91 (switch 1,2,4,5,7 ON)

2. **Audio file ready?**
   - 001.mp3 di microSD (folder /mp3/)
   - Duration: 17:09

3. **Upload ke ESP32**
   - Open: `standalone_jambi.ino`
   - Verify compilation
   - Upload

4. **Test**
   - Press button atau ketik '1' di Serial Monitor
   - Cek: 11 detik pertama harus gelap (OFF)
   - Detik 11: Choreography mulai dengan random sequential

---

## ✅ Ready to Upload!

File sudah siap upload! Choreography sekarang:
- ✅ 17:09 duration
- ✅ Mulai di detik 11
- ✅ Random sequential pattern
- ✅ Medium speed (tidak cepat, tidak lambat)
- ✅ Style: Ngacak tapi berurutan

Upload sekarang dan test! 🚀
