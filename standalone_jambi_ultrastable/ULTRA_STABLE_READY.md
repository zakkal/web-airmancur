# ✅ JAMBI ULTRA STABLE VERSION - READY TO UPLOAD!

## 🎯 PRIMARY GOAL: GA ILANG SINYAL!

File yang harus di-upload: **standalone_jambi_ultrastable.ino** (409 KB)

---

## 📋 WHAT'S DIFFERENT FROM FAST VERSION?

### ⚡ STABILITY IMPROVEMENTS

| Setting | FAST Version | ULTRA STABLE Version | Why? |
|---------|--------------|---------------------|------|
| **Task Stack** | 8192 bytes | **10240 bytes (+25%)** | More memory buffer = less crash risk |
| **DMX Repeat** | 5x | **4x** | Less CPU load = prevent overload |
| **Max Steps/Loop** | 3 | **2** | Conservative = more stable |
| **Loop Delay** | 100ms | **150ms** | Stable timing = ga terburu-buru |
| **DMX Task Delay** | 25ms | **30ms** | More breathing room |
| **yield() calls** | Normal | **Aggressive!** | Feed watchdog everywhere! |

### 🎪 CHOREOGRAPHY REMAINS SAME!
- ✅ Same 2572 steps (high resolution)
- ✅ Same mix: 60% ngacak + 40% jalan
- ✅ Same speed: Jalan effects CEPAT (2.5x)!
- ✅ Same duration: 17:09 (1029 seconds)
- ✅ Same looping: Forever until stopped

**PENTING**: Choreography tetap CEPAT! Yang berubah hanya timing internal untuk STABILITY.

---

## 🔧 TECHNICAL CHANGES

### 1. ✅ Larger Task Stack
```cpp
xTaskCreatePinnedToCore(
  dmxTaskFunction,
  "DMX_Task",
  10240,  // HUGE! Was 8192
  NULL,
  2,
  &dmxTask,
  0
);
```
**Benefit**: 25% more memory buffer prevents stack overflow/crash.

### 2. ✅ DMX Repeat: 5x → 4x
```cpp
// ULTRA STABLE: Send DMX 4x (CPU-friendly, ga overload!)
for (int repeat = 0; repeat < 4; repeat++) {
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
  delayMicroseconds(400);
  yield(); // Feed watchdog!
}
```
**Benefit**: Less CPU load = prevent processor overload that causes disconnect.

### 3. ✅ DMX Task Delay: 25ms → 30ms
```cpp
vTaskDelay(30 / portTICK_PERIOD_MS); // Stable delay (was 25ms)
```
**Benefit**: More breathing room between DMX cycles = prevent task starvation.

### 4. ✅ Conservative Loop Processing
```cpp
const int MAX_STEPS_PER_LOOP = 2; // Conservative for stability! (was 3)
```
**Benefit**: Process fewer steps per iteration = less chance of watchdog timeout.

### 5. ✅ Stable Main Loop Delay
```cpp
if (stepsProcessed > 0) {
  delay(150); // Stable! (was 100ms)
  yield();
}
```
**Benefit**: Not too aggressive = system has time to handle other tasks.

### 6. ✅ Aggressive yield() Everywhere
Added `yield()` calls:
- After each decoder write (4x per step)
- After each DMX repeat
- Extra yield() in DMX task
- Between step processing

**Benefit**: Constantly feed ESP32 watchdog = prevent reset/disconnect.

---

## 🎬 WHAT USER WILL SEE

### Startup Messages:
```
========================================
JAMBI FOUNTAIN - ULTRA STABLE!
Mix: NGACAK + JALAN CEPAT!
FOCUS: GA ILANG SINYAL!
========================================

ULTRA STABILITY SETTINGS:
  - Task stack: 10240 bytes (HUGE!)
  - DMX repeat: 4x (CPU-friendly!)
  - Max 2 steps/loop (conservative!)
  - Delay: 150ms (stable!)
  - Aggressive yield() feeding!
========================================

STARTING ULTRA STABLE SHOW!
FOCUS: GA ILANG SINYAL!
Duration: 17:09 (1029 seconds)
Mix: NGACAK + JALAN CEPAT!
========================================
```

### Button Message:
```
[BUTTON] Starting ULTRA STABLE Show...
```

---

## 🚀 UPLOAD INSTRUCTIONS

### File to Upload:
```
c:\projectwater\projectwater mqtt\standalone_jambi_ultrastable\standalone_jambi_ultrastable.ino
```

### Arduino IDE Settings:
1. **Board**: ESP32 Dev Module
2. **Upload Speed**: 115200
3. **Flash Frequency**: 80MHz
4. **Partition Scheme**: Default 4MB with spiffs

### Libraries Required:
- esp_dmx (by mitch weisbrod)
- DFRobotDFPlayerMini

### After Upload:
1. Show will AUTO-START after 5 seconds
2. Music 001.mp3 will play (17:09)
3. Show will loop FOREVER until stopped
4. Watch Serial Monitor for status

---

## 📊 EXPECTED PERFORMANCE

### Speed:
- Choreography speed: **SAME as FAST version** (tetap CEPAT!)
- Jalan effects: 2.5x speed (70% faster than balanced)
- Interval: 400ms per step

### Stability:
- **PRIMARY GOAL**: GA ILANG SINYAL DI TENGAH-TENGAH! ✅
- Lower CPU usage = less heat = less chance of crash
- Aggressive watchdog feeding = prevent ESP32 reset
- Conservative timing = system not overwhelmed
- Larger stack = handle burst loads better

### Tradeoffs:
- Slightly less DMX redundancy (4x vs 5x)
- But 4x is still MORE than enough for reliable operation!
- DMX standard only requires 2-3 repeats for stability

---

## 🐛 TROUBLESHOOTING

### If Still Disconnect:
1. Check power supply (ESP32 needs stable 5V)
2. Check WiFi (even though this is standalone, weak WiFi can cause issues)
3. Try reducing DMX repeat to 3x
4. Try increasing delays further

### If Too Slow:
- This version prioritizes STABILITY over speed
- Choreography speed is SAME (tetap CEPAT!)
- Internal timing is just more conservative
- If you need faster internal timing, use the FAST version

---

## ✅ SUMMARY

**ULTRA STABLE Version:**
- ✅ Task stack: 10240 bytes (HUGE!)
- ✅ DMX repeat: 4x (CPU-friendly!)
- ✅ Max 2 steps per loop (conservative!)
- ✅ Loop delay: 150ms (stable!)
- ✅ DMX task delay: 30ms (breathing room!)
- ✅ Aggressive yield() everywhere!
- ✅ Same choreography speed (CEPAT!)
- ✅ FOCUS: **GA ILANG SINYAL!** 🎯

**Ready to upload!** 🚀

File: `standalone_jambi_ultrastable.ino` (409 KB)

---

## 🔄 VERSION COMPARISON

| Feature | BALANCED | FAST | **ULTRA STABLE** |
|---------|----------|------|------------------|
| **Jalan Speed** | 1.5x | 2.5x | 2.5x |
| **Task Stack** | 8192 | 8192 | **10240** ✨ |
| **DMX Repeat** | 5x | 5x | **4x** ✨ |
| **Max Steps** | 3 | 3 | **2** ✨ |
| **Loop Delay** | 150ms | 100ms | **150ms** ✨ |
| **DMX Delay** | 25ms | 25ms | **30ms** ✨ |
| **yield()** | Normal | Normal | **Aggressive!** ✨ |
| **Purpose** | Balanced | Speed | **Stability!** ✨ |

**Choose ULTRA STABLE if**: You want **GA ILANG SINYAL** as top priority! 🎯
**Choose FAST if**: Current fast version works fine, no disconnect issues.

---

**Created**: 2024-12-07  
**Status**: ✅ READY TO UPLOAD  
**Primary Goal**: 🎯 **GA ILANG SINYAL DI TENGAH-TENGAH!**
