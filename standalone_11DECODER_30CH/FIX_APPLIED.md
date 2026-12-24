# ✅ CHOREOGRAPHY FIX APPLIED - 30 CHANNEL VERSION

## Problem Found
Same issue as 24CH version - firmware was NOT using the generated choreography data from `show1_data_30ch.h`.

## Fixes Applied
Same pattern as 24CH version, but adapted for 30 channels per decoder:

### 1. Added ShowStep Structure
```cpp
struct ShowStep {
  unsigned long timestamp;
  byte channels[30];  // 30 channels per decoder
};
```

### 2. Included Generated Data
```cpp
#include "show1_data_30ch.h"
```

### 3. Replaced Choreography Engine
```cpp
void updateChoreography() {
  // ... same logic as 24CH ...
  
  // Apply to ALL 11 decoders (broadcast the same 30-channel pattern)
  for (int decoder = 0; decoder < 11; decoder++) {
    int dmxStartAddr = (decoder * 30) + 1;
    for (int ch = 0; ch < 30; ch++) {
      dmxData[dmxStartAddr + ch] = step.channels[ch];
    }
  }
}
```

## Choreography Data Pattern
The generated `show1_data_30ch.h` contains **721 steps** with this pattern:

1. **Build Up** (0-66s): Ch 1→330, 200ms per channel, channels stay ON
2. **Hold All ON** (66-74s): All 330 channels @ 255
3. **Build Down** (74-140s): Ch 330→1, 200ms per channel
4. **Hold All OFF** (140-148s): All channels @ 0
5. **Random Sparkle** (148-191s): 70 random channels, 1.5s interval

## Decoder Addresses (30CH Version)
```
Decoder 1:  DMX 1-30    (Address: 1)
Decoder 2:  DMX 31-60   (Address: 31)
Decoder 3:  DMX 61-90   (Address: 61)
Decoder 4:  DMX 91-120  (Address: 91)
Decoder 5:  DMX 121-150 (Address: 121)
Decoder 6:  DMX 151-180 (Address: 151)
Decoder 7:  DMX 181-210 (Address: 181)
Decoder 8:  DMX 211-240 (Address: 211)
Decoder 9:  DMX 241-270 (Address: 241)
Decoder 10: DMX 271-300 (Address: 271)
Decoder 11: DMX 301-330 (Address: 301)
```

## To Upload
1. Open Arduino IDE
2. Load: `c:\projectwater\projectwater mqtt\standalone_11DECODER_30CH\standalone_11DECODER_30CH.ino`
3. Select: **ESP32S3 Dev Module**, Port **COM5**
4. Click Upload
5. Test with button or web UI at **192.168.43.51**

## Expected Result
Proper build up/down choreography with 330 channels total (11 decoders × 30 channels each).
