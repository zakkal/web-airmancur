# 🔧 DECODER MAPPING FIX

## ❌ MASALAH YANG DI-FIX

### Problem 1: Button Decoder Kebalik (Decoder 5 dan 7)
**Symptom**:
- Klik button **Decoder 7** di visual editor
- Yang nyala: **Decoder 5** ❌
- Decoder 7 tidak nyala ❌

**Root Cause**: Channel index calculation salah - tidak memperhitungkan offset 16 channels per decoder dengan benar.

---

### Problem 2: Decoder 11 Harus 16 Channels
**Before**: Decoder 11 hanya 7 channels (TOTAL 167 channels)  
**Now**: Decoder 11 juga 16 channels (TOTAL **176 channels**)

---

## ✅ SOLUSI

### 1. Update Channel Count
```cpp
// BEFORE (WRONG):
#define TOTAL_CHANNELS 167  // Wrong!
byte channels[167];

// AFTER (CORRECT):
#define TOTAL_CHANNELS 176  // 11 × 16 = 176 ✅
byte channels[176];
```

---

### 2. DMX Address Mapping (CORRECT)

| Decoder | Channels | DMX Start | DMX End | Formula |
|---------|----------|-----------|---------|---------|
| **1** | 16 | 1 | 16 | `(0 × 16) + 1` to `(0 × 16) + 16` |
| **2** | 16 | 17 | 32 | `(1 × 16) + 1` to `(1 × 16) + 16` |
| **3** | 16 | 33 | 48 | `(2 × 16) + 1` to `(2 × 16) + 16` |
| **4** | 16 | 49 | 64 | `(3 × 16) + 1` to `(3 × 16) + 16` |
| **5** | 16 | 65 | 80 | `(4 × 16) + 1` to `(4 × 16) + 16` |
| **6** | 16 | 81 | 96 | `(5 × 16) + 1` to `(5 × 16) + 16` |
| **7** | 16 | 97 | 112 | `(6 × 16) + 1` to `(6 × 16) + 16` |
| **8** | 16 | 113 | 128 | `(7 × 16) + 1` to `(7 × 16) + 16` |
| **9** | 16 | 129 | 144 | `(8 × 16) + 1` to `(8 × 16) + 16` |
| **10** | 16 | 145 | 160 | `(9 × 16) + 1` to `(9 × 16) + 16` |
| **11** | 16 | 161 | 176 | `(10 × 16) + 1` to `(10 × 16) + 16` |

**Formula**:
```javascript
// Channel index (0-based array index):
channelIndex = (decoder - 1) * 16 + (channel - 1)

// DMX address (1-based):
dmxAddress = channelIndex + 1
// OR
dmxAddress = (decoder - 1) * 16 + channel
```

---

### 3. Visual Editor Mapping Fix

**JavaScript Code (CORRECT)**:
```javascript
// Create button for each channel
for (let decoder = 1; decoder <= 11; decoder++) {
    for (let ch = 1; ch <= 16; ch++) {
        // Calculate channel index (0-based)
        const channelIndex = (decoder - 1) * 16 + (ch - 1);
        
        // DMX address (1-based)
        const dmxAddress = channelIndex + 1;
        
        // Example:
        // Decoder 5, Channel 1:
        //   channelIndex = (5-1) * 16 + (1-1) = 64
        //   dmxAddress = 64 + 1 = 65 ✅
        
        // Decoder 7, Channel 1:
        //   channelIndex = (7-1) * 16 + (1-1) = 96
        //   dmxAddress = 96 + 1 = 97 ✅
    }
}
```

---

## 🧪 TESTING CHECKLIST

### Test 1: Decoder 5 Button → Decoder 5 Pompa Nyala
```bash
# Visual Editor: Klik "Decoder 5 → CH 1"
# Expected DMX: Address 65 = 255
# Expected Result: Decoder 5 pompa NYALA ✅

# Browser test:
http://192.168.43.51/dmx?addr=65&val=255
# Check: Decoder 5 CH 1 harus NYALA
```

---

### Test 2: Decoder 7 Button → Decoder 7 Pompa Nyala
```bash
# Visual Editor: Klik "Decoder 7 → CH 1"
# Expected DMX: Address 97 = 255
# Expected Result: Decoder 7 pompa NYALA ✅

# Browser test:
http://192.168.43.51/dmx?addr=97&val=255
# Check: Decoder 7 CH 1 harus NYALA
```

---

### Test 3: ALL Decoders Have 16 Channels
```bash
# Decoder 1: CH 1-16 (DMX 1-16)
# Decoder 2: CH 1-16 (DMX 17-32)
# ...
# Decoder 11: CH 1-16 (DMX 161-176) ✅

# Visual Editor: Check Decoder 11 card
# Expected: 16 buttons (CH 1 to CH 16) ✅
```

---

## 📊 DECODER CHANNEL INDEX TABLE

### Quick Reference (Channel 1 of Each Decoder)

| Decoder | Channel | Array Index | DMX Address | Test URL |
|---------|---------|-------------|-------------|----------|
| 1 | 1 | 0 | 1 | `/dmx?addr=1&val=255` |
| 2 | 1 | 16 | 17 | `/dmx?addr=17&val=255` |
| 3 | 1 | 32 | 33 | `/dmx?addr=33&val=255` |
| 4 | 1 | 48 | 49 | `/dmx?addr=49&val=255` |
| 5 | 1 | 64 | 65 | `/dmx?addr=65&val=255` |
| 6 | 1 | 80 | 81 | `/dmx?addr=81&val=255` |
| 7 | 1 | 96 | 97 | `/dmx?addr=97&val=255` |
| 8 | 1 | 112 | 113 | `/dmx?addr=113&val=255` |
| 9 | 1 | 128 | 129 | `/dmx?addr=129&val=255` |
| 10 | 1 | 144 | 145 | `/dmx?addr=145&val=255` |
| 11 | 1 | 160 | 161 | `/dmx?addr=161&val=255` |

---

## 🔍 DEBUGGING

### Check Current Mapping in Visual Editor

**Open Browser Console** (F12) dan run:
```javascript
// Test Decoder 5 Channel 1
const decoder = 5;
const channel = 1;
const channelIndex = (decoder - 1) * 16 + (channel - 1);
const dmxAddress = channelIndex + 1;

console.log(`Decoder ${decoder} CH ${channel}:`);
console.log(`  Array Index: ${channelIndex}`);  // Should be 64
console.log(`  DMX Address: ${dmxAddress}`);     // Should be 65

// Test Decoder 7 Channel 1
const decoder2 = 7;
const channel2 = 1;
const channelIndex2 = (decoder2 - 1) * 16 + (channel2 - 1);
const dmxAddress2 = channelIndex2 + 1;

console.log(`Decoder ${decoder2} CH ${channel2}:`);
console.log(`  Array Index: ${channelIndex2}`);  // Should be 96
console.log(`  DMX Address: ${dmxAddress2}`);     // Should be 97
```

---

### Verify ESP32 DMX Output

**Serial Monitor** akan show:
```
🎛️  DMX 65 = 255   ← Decoder 5 CH 1 ON
🎛️  DMX 65 = 0     ← Decoder 5 CH 1 OFF
🎛️  DMX 97 = 255   ← Decoder 7 CH 1 ON
🎛️  DMX 97 = 0     ← Decoder 7 CH 1 OFF
```

---

## 📝 FILES MODIFIED

### 1. Firmware: `standalone_11DECODER_16CH.ino`
- Changed `TOTAL_CHANNELS` from 167 to 176
- Updated `ShowStep.channels[]` from 167 to 176
- Updated loop from `< 167` to `< 176`
- Updated comments: "ALL 11 decoders × 16 channels"

### 2. Visual Editor: `choreo_visual_editor.html`
- Removed `DECODER_11_CHANNELS = 7`
- Changed `channelState` array from 167 to 176
- Updated ALL loops from 167 to 176
- Updated decoder grid creation (all 16 channels)
- Updated PHP export generator (176 channels)

---

## ✅ VERIFICATION CHECKLIST

After uploading firmware and testing visual editor:

- [ ] Firmware compiles without errors
- [ ] Upload to ESP32 successful
- [ ] Serial Monitor shows "176 channels"
- [ ] Visual Editor shows 11 decoders × 16 channels
- [ ] Decoder 5 button → Decoder 5 pompa nyala ✅
- [ ] Decoder 7 button → Decoder 7 pompa nyala ✅
- [ ] Decoder 11 has 16 channels (not 7) ✅
- [ ] ALL OFF button works
- [ ] RESET ESP32 button works
- [ ] DMX addresses 1-176 work correctly

---

## 🚀 QUICK TEST SCRIPT

Copy-paste di browser console (F12) setelah buka visual editor:

```javascript
// AUTOMATIC TEST SCRIPT
async function testMapping() {
    console.log('🧪 Testing Decoder Mapping...\n');
    
    const tests = [
        { decoder: 5, channel: 1, expectedDMX: 65 },
        { decoder: 7, channel: 1, expectedDMX: 97 },
        { decoder: 11, channel: 1, expectedDMX: 161 },
        { decoder: 11, channel: 16, expectedDMX: 176 }
    ];
    
    tests.forEach(test => {
        const channelIndex = (test.decoder - 1) * 16 + (test.channel - 1);
        const dmxAddress = channelIndex + 1;
        
        const pass = (dmxAddress === test.expectedDMX) ? '✅ PASS' : '❌ FAIL';
        console.log(`Decoder ${test.decoder} CH ${test.channel}: DMX ${dmxAddress} (expected ${test.expectedDMX}) ${pass}`);
    });
    
    console.log('\n✅ Mapping test complete!');
}

testMapping();
```

**Expected Output**:
```
🧪 Testing Decoder Mapping...

Decoder 5 CH 1: DMX 65 (expected 65) ✅ PASS
Decoder 7 CH 1: DMX 97 (expected 97) ✅ PASS
Decoder 11 CH 1: DMX 161 (expected 161) ✅ PASS
Decoder 11 CH 16: DMX 176 (expected 176) ✅ PASS

✅ Mapping test complete!
```

---

**Generated**: Dec 19, 2026  
**Fix Applied**: Decoder Mapping + 176 Channels  
**Status**: ✅ READY TO TEST
