# 🎵 MONAS 2 SHOWS SYSTEM - IMPLEMENTATION GUIDE

## ✅ WHAT WE HAVE NOW

### Show 1 - TANAH AIRKU (3:11)
- ✅ Choreography: Running Slow (639 steps)
- ✅ Duration: 3:11 (191 seconds)
- ✅ Style: Jalan/Chase - Slow Speed
- ✅ Audio: TANAH AIRKU.m4a / .mp3
- ✅ File: `monas_running_slow_data.txt`

### Show 2 - BUNGONG JEUMPA (3:09) - NEW!
- ✅ Choreography: Medium Speed (756 steps)
- ✅ Duration: 3:09 (189 seconds)
- ✅ Style: Bagus & Dinamis
- ✅ Audio: BUNGONG JEUMPA.mp3
- ✅ File: `monas_show2_data.txt`

---

## 🎯 REQUIREMENT: AUTO-SEQUENCE

**Flow yang diminta**:
```
1. Admin click START
2. Show 1 plays (3:11)
3. Show 1 selesai → JEDA 5 DETIK
4. Show 2 auto-start (3:09)
5. Show 2 selesai → STOP
```

**Total duration**: 3:11 + 5s + 3:09 = **6 minutes 25 seconds**

---

## 🚀 IMPLEMENTATION OPTIONS

### OPTION A: ESP32 Auto-Sequence (RECOMMENDED)
**Firmware handles everything internally**

**Pros**:
- ✅ Autonomous - tidak perlu Laravel control
- ✅ Timing perfect - ESP32 control semua
- ✅ Reliable - no network dependency
- ✅ Simple untuk admin - 1 button START saja

**Cons**:
- ❌ File size BESAR (~1.2 MB dengan 2 shows)
- ❌ Need to upload new firmware
- ❌ Compile time longer

**Implementation**:
1. Tambah Show 2 data ke firmware
2. Tambah logic auto-sequence
3. Upload firmware baru

---

### OPTION B: Laravel Controlled Sequence
**Laravel web controls the sequence**

**Pros**:
- ✅ ESP32 firmware tetap simple (single show mode)
- ✅ Flexible - bisa ubah sequence dari web
- ✅ File size lebih kecil
- ✅ No re-upload firmware needed

**Cons**:
- ❌ Need network connection (WiFi)
- ❌ Timing bisa delay kalau network slow
- ❌ More complex Laravel code

**Implementation**:
1. ESP32 tetap bisa handle show 1 atau show 2 (via parameter)
2. Laravel sequence controller
3. Web UI dengan button "START SEQUENCE"

---

## 📋 RECOMMENDED: OPTION B (Laravel Controlled)

**Why?**:
- Firmware size sudah besar (600KB dengan 1 show)
- Tambah show 2 → jadi ~1.2MB (might hit limits)
- Laravel web lebih flexible untuk control
- Easier to modify sequence logic

---

## 🎨 IMPLEMENTATION PLAN (Laravel Controlled)

### 1. Update ESP32 Firmware - Dual Show Support

**Add Show 2 data** to firmware (inject separately):
```cpp
// Show 1 data (already there)
const int show1StepCount = 639;
const ShowStep show1Steps[] PROGMEM = { ... };

// Show 2 data (NEW!)
const int show2StepCount = 756;
const ShowStep show2Steps[] PROGMEM = { ... };
```

**Add Web Endpoints**:
```cpp
GET /start1  → Start Show 1
GET /start2  → Start Show 2  (NEW!)
GET /stop    → Stop any show
```

**Music files on SD card**:
```
001.mp3 → TANAH AIRKU (Show 1)
002.mp3 → BUNGONG JEUMPA (Show 2)
```

---

### 2. Laravel Backend - Sequence Controller

**New Livewire Component**: `MonasSequenceControl.php`

```php
class MonasSequenceControl extends Component
{
    public $isSequencePlaying = false;
    public $currentShow = 0; // 0=none, 1=show1, 2=show2
    public $remainingTime = 0;
    
    public function startSequence()
    {
        // Start Show 1
        Http::get("http://192.168.43.51/start1");
        $this->currentShow = 1;
        $this->isSequencePlaying = true;
        
        // Dispatch event for audio sync
        $this->dispatch('sequence-show1-started');
        
        // Schedule Show 2 after 3:11 + 5s = 196 seconds
        // Using JavaScript timer or polling
    }
    
    public function stopSequence()
    {
        Http::get("http://192.168.43.51/stop");
        $this->isSequencePlaying = false;
        $this->currentShow = 0;
        $this->dispatch('sequence-stopped');
    }
}
```

---

### 3. Laravel Frontend - Sequence UI

**JavaScript Logic**:
```javascript
// When sequence starts
window.addEventListener('sequence-show1-started', () => {
    // Play Show 1 audio
    playAudio('TANAH AIRKU.mp3');
    
    // After 3:11 (191 seconds), wait 5 seconds, then start Show 2
    setTimeout(() => {
        // Show 1 done, wait 5 seconds
        setTimeout(() => {
            // Start Show 2
            startShow2();
        }, 5000); // 5 second pause
    }, 191000); // 3:11 duration
});

function startShow2() {
    // Call ESP32
    fetch('http://192.168.43.51/start2');
    
    // Play Show 2 audio
    playAudio('BUNGONG JEUMPA.mp3');
    
    // After 3:09 (189 seconds), stop
    setTimeout(() => {
        stopSequence();
    }, 189000);
}
```

---

## 🎯 SIMPLER APPROACH: ESP32 AUTO-SEQUENCE

**Kalau mau simple & autonomous**, saya bisa buat ESP32 firmware dengan:

### Features:
1. ✅ 1 button START → auto play show 1 + show 2
2. ✅ Auto jeda 5 detik antara shows
3. ✅ Auto stop setelah show 2 selesai
4. ✅ Web endpoint `/startsequence`

### Implementation:
```cpp
// State machine
enum ShowState {
    IDLE,
    SHOW1_PLAYING,
    PAUSE_5_SEC,
    SHOW2_PLAYING
};

ShowState state = IDLE;
unsigned long pauseStartTime = 0;

void loop() {
    switch(state) {
        case IDLE:
            // Wait for start command
            break;
            
        case SHOW1_PLAYING:
            updateShow1();
            if (show1Finished) {
                state = PAUSE_5_SEC;
                pauseStartTime = millis();
                stopShow();
            }
            break;
            
        case PAUSE_5_SEC:
            if (millis() - pauseStartTime >= 5000) {
                // Start Show 2
                startShow2();
                state = SHOW2_PLAYING;
            }
            break;
            
        case SHOW2_PLAYING:
            updateShow2();
            if (show2Finished) {
                state = IDLE;
                stopShow();
            }
            break;
    }
}
```

---

## 🎯 WHICH ONE DO YOU WANT?

### Choice 1: ESP32 AUTO-SEQUENCE (Autonomous)
**Pros**: Simple, 1 button, autonomous  
**Cons**: Large firmware (~1.2 MB), need re-upload  
**Best for**: Production, final deployment

### Choice 2: LARAVEL CONTROLLED (Flexible)
**Pros**: Flexible, smaller firmware, easy modify  
**Cons**: Need network, more complex web code  
**Best for**: Development, testing, flexible control

---

## 📝 MY RECOMMENDATION

**For now (testing)**: **Choice 2 - Laravel Controlled**
- Upload Show 1 firmware ke ESP32 (sudah ready!)
- Test Show 1 dulu
- Kalau Show 1 oke, kita tambah Show 2

**For production**: **Choice 1 - ESP32 Auto-Sequence**
- 1 firmware lengkap
- 1 button AUTO PLAY semua
- No dependency ke Laravel/WiFi

---

## 🤔 WHAT DO YOU WANT?

**Option A**: Saya buatkan ESP32 firmware lengkap dengan auto-sequence (2 shows, auto jeda 5 detik)

**Option B**: Saya buatkan Laravel web control untuk sequence (ESP32 tetap simple, control dari web)

**Option C**: Upload Show 1 dulu, test, baru decide untuk Show 2

---

**Mana yang Anda pilih?** 🎯
