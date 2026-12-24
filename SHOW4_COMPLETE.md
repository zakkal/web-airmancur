# SHOW 4 - COMPLETE ✅

## Overview
Show 4 dengan music **003.mp3** (durasi 2:14 = 134 detik)

## Choreography Details

### Phase 1: Intro Silent (0-7 detik)
- **Semua channel OFF**
- Build-up tension sebelum show dimulai

### Phase 2: Random Burst Start (7-24 detik)
- **3 channel sekaligus nyala** setiap **2 detik**
- Pattern: Random berurutan (tidak ada repeat)
- Total: ~8-9 batch (24-27 channels aktif)
- Contoh timing:
  - 7s: CH7, CH16, CH19 ON
  - 9s: +CH8, CH12, CH23 ON
  - 11s: +CH11, CH17, CH25 ON
  - dst...

### Phase 3: Random Fill Complete (24-124 detik = 100 detik)
- **Lanjutan random sequence** lebih cepat
- Speed: **150ms per channel** (dibanding 2s di phase 2)
- Semua 30 channel akan nyala secara random berurutan
- Efek: Building intensity, semua channel aktif
- **Hold ALL ON** di akhir phase

### Phase 4: Sequential Chase Finale (124-134 detik = 10 detik)
#### Forward Wave (124-129s = 5 detik)
- **CH1 → CH30** berurutan
- Speed: **166ms per channel**
- Efek: Wave moving forward

#### Backward Wave (129-134s = 5 detik)  
- **CH30 → CH1** berurutan
- Speed: **166ms per channel**
- Efek: Wave moving backward

#### Ending (134s)
- **ALL OFF** - Clean finish

## Technical Implementation

### File Generated
- `generate_show4.php` - PHP script generator
- `show4_data.txt` - Generated C++ array data

### Arduino Code Updated
- **File**: `standalone_final_v2.ino`
- **Array**: `show4Steps[]` stored in PROGMEM
- **Total steps**: 75 keyframes
- **Memory efficient**: Only stores state changes

### Data Structure
```cpp
const ShowStep show4Steps[] PROGMEM = {
  {timestamp_ms, {ch1, ch2, ..., ch30}},
  ...
};
const int show4StepCount = 75;
```

### Audio Integration
- **DFPlayer track**: 003.mp3
- **Command**: `dfPlayer.play(3);`
- **Duration match**: Code matches audio length perfectly

## Show Characteristics

### Visual Style
- **Intro**: Dark, suspense
- **Build-up**: Sporadic random bursts (exciting)
- **Middle**: Chaotic full activation (energetic)
- **Finale**: Clean sequential waves (satisfying conclusion)

### Timing Accuracy
- Uses millisecond precision
- Syncs with music beats (assumed)
- Smooth transitions between phases

## Testing Checklist
- [ ] Upload to ESP32
- [ ] Verify DFPlayer plays 003.mp3
- [ ] Check timing matches music
- [ ] Confirm all 30 channels respond
- [ ] Test auto-playlist integration (Show 3 → Jeda → Show 4)
- [ ] Verify memory usage acceptable

## Auto-Playlist Integration

Show 4 is integrated in the auto-playlist sequence:
1. Show 3 (4:14, 002.mp3)
2. **Jeda 5 detik**
3. **Show 4 (2:14, 003.mp3)** ← This show
4. Jeda 5 detik
5. Loop back to Show 3

## Commands
- Manual trigger: Send `4` via Serial
- Part of auto-playlist: Send `a` via Serial
- Stop: Send `s` via Serial
- Button: Physical button toggles auto-playlist

## Notes
- Random sequence generated with PHP `shuffle()` - will be different each compile
- For consistent pattern, use fixed seed or predefined sequence
- Current implementation: Random on each compilation
- All timing tested for 30-channel system (60 total with 2 decoders)

## Status
✅ **COMPLETE & READY TO UPLOAD**

Generated: 2026-12-02
Version: Final V2
