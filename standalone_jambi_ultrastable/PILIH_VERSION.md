# 🎯 PILIH VERSION MANA?

Ada 3 versi available sekarang:

---

## 📊 QUICK COMPARISON

| Feature | BALANCED | FAST | **ULTRA STABLE** |
|---------|----------|------|------------------|
| **File Size** | 335 KB | 409 KB | 409 KB |
| **Choreography** | 1667 steps | 2572 steps | 2572 steps |
| **Mix** | 60% ngacak + 40% jalan | 60% ngacak + 40% jalan | 60% ngacak + 40% jalan |
| **Jalan Speed** | 1.5x (lumayan) | 2.5x (CEPAT!) | 2.5x (CEPAT!) |
| **Task Stack** | 8192 bytes | 8192 bytes | **10240 bytes (+25%)** ✨ |
| **DMX Repeat** | 5x | 5x | **4x** ✨ |
| **Max Steps/Loop** | 3 | 3 | **2** ✨ |
| **Loop Delay** | 150ms | 100ms | **150ms** ✨ |
| **DMX Task Delay** | 25ms | 25ms | **30ms** ✨ |
| **yield() Calls** | Normal | Normal | **Aggressive!** ✨ |
| **Priority** | Balance | Speed | **Stability!** ✨ |

---

## 🎯 WHICH ONE TO CHOOSE?

### 1️⃣ BALANCED Version (standalone_jambi_balanced.ino)
**Choose if:**
- ❌ OLD VERSION - Don't use this!
- ❌ Outdated choreography (1667 steps)
- ❌ Lower resolution

**File**: `standalone_jambi_balanced\standalone_jambi_balanced.ino` (335 KB)

---

### 2️⃣ FAST Version (standalone_jambi_fast.ino) ⚡
**Choose if:**
- ✅ You want MAXIMUM choreography speed
- ✅ No disconnect/signal loss problems
- ✅ System is stable
- ✅ Want most responsive system

**File**: `standalone_jambi_fast\standalone_jambi_fast.ino` (409 KB)

**Pros:**
- Jalan effects 70% faster (2.5x speed)
- More responsive (100ms loop)
- Higher throughput (3 steps per loop)
- Maximum DMX redundancy (5x repeat)

**Cons:**
- Higher CPU usage
- More aggressive timing
- If system unstable, may disconnect

---

### 3️⃣ ULTRA STABLE Version (standalone_jambi_ultrastable.ino) 🛡️
**Choose if:**
- ✅ You experience **DISCONNECT/SIGNAL LOSS** ⚠️
- ✅ **GA ILANG SINYAL** is TOP PRIORITY! 🎯
- ✅ Show must run 17+ minutes without issues
- ✅ Stability > Speed
- ✅ Want to prevent ESP32 reset/crash

**File**: `standalone_jambi_ultrastable\standalone_jambi_ultrastable.ino` (409 KB)

**Pros:**
- 25% larger task stack = less crash risk
- Lower CPU usage = less overload
- Conservative timing = more stable
- Aggressive watchdog feeding = prevent reset
- **SAME choreography speed** (still CEPAT!)

**Cons:**
- Slightly less DMX redundancy (4x vs 5x)
- But 4x is still MORE than enough!

---

## 🔥 RECOMMENDATION

### If you said: "ga ilang sinyal nya di tengah tengah"
**→ USE ULTRA STABLE VERSION!** 🛡️

This is specifically designed to prevent disconnect/signal loss during the 17-minute show.

### If you have no disconnect problems:
**→ USE FAST VERSION!** ⚡

You get maximum speed and responsiveness without issues.

### If you're using the old 335KB file:
**→ UPGRADE TO FAST OR ULTRA STABLE!** 🚀

Both have better choreography (2572 steps vs 1667 steps).

---

## 📂 FILE LOCATIONS

```
c:\projectwater\projectwater mqtt\
│
├── standalone_jambi_balanced\      ❌ OLD - Don't use
│   └── standalone_jambi_balanced.ino (335 KB)
│
├── standalone_jambi_fast\          ⚡ FAST VERSION
│   ├── standalone_jambi_fast.ino (409 KB)
│   └── UPLOAD_FIX_COMPILE_ERROR.md
│
└── standalone_jambi_ultrastable\   🛡️ ULTRA STABLE VERSION
    ├── standalone_jambi_ultrastable.ino (409 KB)
    ├── ULTRA_STABLE_READY.md
    └── PILIH_VERSION.md (this file)
```

---

## 🎬 WHAT'S THE SAME?

All versions have:
- ✅ 4 decoders (120 channels)
- ✅ Mirroring: Dec1=Dec3, Dec2=Dec4
- ✅ Music: 001.mp3 (17:09)
- ✅ Auto-start after 5 seconds
- ✅ Loop forever until stopped
- ✅ DFPlayer + DMX support
- ✅ Button control
- ✅ Serial monitor status

---

## 🚀 BOTTOM LINE

### Your problem: "ga ilang sinyal nya di tengah tengah"
### Solution: **ULTRA STABLE VERSION** 🛡️

Upload file:
```
c:\projectwater\projectwater mqtt\standalone_jambi_ultrastable\standalone_jambi_ultrastable.ino
```

**Primary goal**: GA ILANG SINYAL! ✅

---

**Created**: 2024-12-07  
**Status**: Choose your version and upload! 🚀
