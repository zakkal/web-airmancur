# 🧪 TEST DECODER - 11 × 16 CHANNEL

## Overview
Firmware untuk test individual decoder dan channel secara manual.

**Total Channels**: 176 (11 decoders × 16 channels)

## Features

### 1. Test Full Decoder
Test semua 16 channel dalam 1 decoder dengan build-up slow (relay safe).

**Command**: `1` - `11`

**Example**:
```
Ketik: 2
Result: Decoder 2 (DMX 17-32) nyala satu-per-satu
        5 detik delay per channel
        Total waktu: 80 detik
```

### 2. Test Single Channel ⭐ NEW!
Test 1 channel spesifik secara instant.

**Format**: `DecoderChannel`
- 2 digit: `21` = Decoder 2, Channel 1
- 3 digit: `115` = Decoder 11, Channel 5

**Examples**:
```
Ketik: 21   → Decoder 2, Channel 1 (DMX 17)
Ketik: 51   → Decoder 5, Channel 1 (DMX 65)
Ketik: 115  → Decoder 11, Channel 5 (DMX 165)
Ketik: 1016 → Decoder 10, Channel 16 (DMX 160)
```

### 3. Control Semua
```
Ketik: 0  → OFF semua (176 channels)
Ketik: a  → ON semua (176 channels)
```

## Decoder Addressing

| Decoder | DMX Start | Channel Range | Example Commands |
|---------|-----------|---------------|------------------|
| 1 | 1 | DMX 1-16 | `1` or `11`, `15` |
| 2 | 17 | DMX 17-32 | `2` or `21`, `25` |
| 3 | 33 | DMX 33-48 | `3` or `31`, `35` |
| 4 | 49 | DMX 49-64 | `4` or `41`, `45` |
| 5 | 65 | DMX 65-80 | `5` or `51`, `55` |
| 6 | 81 | DMX 81-96 | `6` or `61`, `65` |
| 7 | 97 | DMX 97-112 | `7` or `71`, `75` |
| 8 | 113 | DMX 113-128 | `8` or `81`, `85` |
| 9 | 129 | DMX 129-144 | `9` or `91`, `95` |
| 10 | 145 | DMX 145-160 | `10` or `101`, `105` |
| 11 | 161 | DMX 161-176 | `11` or `111`, `115` |

## Usage

### Upload
1. Open `test_decoder_16ch.ino` in Arduino IDE
2. Board: **ESP32S3 Dev Module**
3. Port: **COM5**
4. Upload

### Serial Monitor
1. Tools → Serial Monitor
2. Baud rate: **115200**
3. Set line ending: **Newline** or **Both NL & CR**

### Test Examples

#### Test Single Channel (Fastest)
```
Type: 21
Output:
🔧 TEST DECODER 2 CHANNEL 1
========================================
Decoder 2:
  DMX Base Address: 17
  Channel 1 → DMX 17

✅ Decoder 2 Channel 1 (DMX 17) → ON
   (Instant ON - safe, cuma 1 relay)
========================================

Type: 0  ← Turn OFF
```

#### Test Full Decoder (Slow)
```
Type: 2
Output:
🎯 TEST DECODER 2 (ALL 16 CHANNELS)
========================================
Decoder 2:
  DMX Address: 17
  Channel Range: DMX 17-32
  Turning ON 16 channels ONE BY ONE (5s delay)...

  ✅ Channel  1 (DMX  17) → ON
  [wait 5 seconds]
  ✅ Channel  2 (DMX  18) → ON
  [wait 5 seconds]
  ...
  ✅ Channel 16 (DMX  32) → ON

✅ Decoder ON (semua 16 channel)
   Total waktu: 80 detik
========================================
```

#### Test ALL ON
```
Type: a
Output:
🔥 ON SEMUA DECODER (176 channel)
========================================
✅ Semua decoder ON (176 channels)
```

## Relay Safety

### ✅ SAFE Operations
- **Single channel test**: Instant ON (cuma 1 relay klik)
- **Full decoder test**: 5 second delay per channel
- **All OFF**: Semua clear first
- **All ON**: Instant tapi aman (simultaneous)

### ⚠️ Protection Features
- Clear all channels before switching
- 5 second delay between channels (full decoder test)
- NO rapid switching
- NO "cetak-cetok" relay clicking

## Troubleshooting

### No Output
1. Check DMX connections (GPIO16/17)
2. Verify decoder power
3. Check DIP switches on decoders
4. Use Serial Monitor to see DMX init status

### Wrong Channel
1. Verify decoder addressing table
2. Check DIP switch settings
3. Count from decoder start address

### Commands Not Working
1. Check Serial Monitor baud rate (115200)
2. Set line ending to "Newline"
3. Type numbers clearly
4. Valid range: 1-11 (decoder), 11-1116 (channel)

## Example Test Session

```
========================================
TEST DECODER - 11 DECODER × 16 CHANNEL
========================================

📡 DMX init...
✅ DMX on DMX_NUM_1!
✅ DMX task Core 0

========================================
READY! - 11 × 16CH = 176 Total
========================================

Command: 21
🔧 TEST DECODER 2 CHANNEL 1
========================================
Decoder 2:
  DMX Base Address: 17
  Channel 1 → DMX 17

✅ Decoder 2 Channel 1 (DMX 17) → ON
========================================

Command: 0
⏹️  OFF SEMUA DECODER
========================================
✅ Semua decoder OFF (176 channels)

Command: 115
🔧 TEST DECODER 11 CHANNEL 5
========================================
Decoder 11:
  DMX Base Address: 161
  Channel 5 → DMX 165

✅ Decoder 11 Channel 5 (DMX 165) → ON
========================================

Command: 0
⏹️  OFF SEMUA DECODER
========================================
✅ Semua decoder OFF (176 channels)
```

## Quick Test Checklist

- [ ] Upload firmware
- [ ] Open Serial Monitor (115200)
- [ ] Test single channel: `21`
- [ ] Turn OFF: `0`
- [ ] Test another: `115`
- [ ] Turn OFF: `0`
- [ ] Test full decoder (optional): `2`
- [ ] All OFF: `0`
- [ ] ✅ Ready for show!

---

**Version**: 1.0 - 16 Channel Edition  
**Hardware**: 11 decoders × 16 channels = 176 total  
**Features**: Full decoder + Per-channel testing
