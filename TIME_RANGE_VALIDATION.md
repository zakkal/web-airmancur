# ✅ TIME RANGE OVERLAP VALIDATION

## 🎯 Requirement

**Channel yang sama BOLEH dipakai berkali-kali**, asal **waktu tidak overlap**!

---

## 📋 Rules

### ✅ BOLEH (Waktu Tidak Overlap)

**Example 1: Effect**
- Police: Channel 1, detik 4-7 ✅
- Rainbow: Channel 1, detik 8-10 ✅ (di luar range 4-7)

**Example 2: Pompa**
- Pompa 1: Channel 1, detik 2-5 ✅
- Pompa 1: Channel 1, detik 6-9 ✅ (di luar range 2-5)

---

### ❌ TIDAK BOLEH (Waktu Overlap)

**Example 1: Effect Overlap**
- Police: Channel 1, detik 4-7 
- Rainbow: Channel 1, detik **5-6** ❌ (overlap dengan Police!)

**Error Message**:
```
❌ TIME CONFLICT! Effect 'Rainbow' Decoder 1 Channel 1 (5s-6s) 
OVERLAP dengan effect yang sudah ada (4s-7s)! 
Gunakan waktu di luar range 4-7.
```

**Example 2: Pompa Overlap**
- Pompa: Channel 1, detik 2-8
- Pompa: Channel 1, detik **5-10** ❌ (overlap dengan pompa pertama!)

**Error Message**:
```
❌ TIME CONFLICT! Pompa Decoder 1 Channel 1 (5s-10s) 
OVERLAP dengan pompa yang sudah ada (2s-8s)! 
Gunakan waktu di luar range 2-8.
```

---

## 🔍 Overlap Detection Logic

**Formula**: 
```
Overlap jika:
(newStart < existingEnd) AND (newEnd > existingStart)
```

**Diagram**:
```
Existing:    |====4====5====6====7====|
New (OK):                             |====8====9====10====|  ✅
New (BAD):          |====5====6====|                         ❌ (overlap!)
```

---

## 🧪 Test Cases

### Test 1: Effect - No Overlap (PASS ✅)
1. Drag **Police** → Channel 1, Start: 0:04, End: 0:07
2. Drag **Rainbow** → Channel 1, Start: 0:08, End: 0:10
3. **Result**: Kedua effect berhasil ditambahkan!

**Keyframes**:
```
00:04.000 - 🎨 EFFECT - Police
00:07.000 - ⏹️ TURN OFF - Channel 1
00:08.000 - 🎨 EFFECT - Rainbow
00:10.000 - ⏹️ TURN OFF - Channel 1
```

---

### Test 2: Effect - Overlap (BLOCK ❌)
1. Drag **Police** → Channel 1, Start: 0:04, End: 0:07
2. Drag **Rainbow** → Channel 1, Start: 0:05, End: 0:06 (overlap!)
3. **Result**: Error modal muncul!

**Error**:
```
❌ TIME CONFLICT! Effect 'Rainbow' Decoder 1 Channel 1 (5s-6s) 
OVERLAP dengan effect yang sudah ada (4s-7s)! 
Gunakan waktu di luar range 4-7.
```

---

### Test 3: Pompa - No Overlap (PASS ✅)
1. Add Pompa → Channel 1, Start: 0:02, End: 0:05
2. Add Pompa → Channel 1, Start: 0:06, End: 0:09
3. **Result**: Kedua pompa berhasil ditambahkan!

**Keyframes**:
```
00:02.000 - 🌊 PUMP - Pump 1 - 50%
00:05.000 - 🌊 PUMP - Pump 1 - 0%
00:06.000 - 🌊 PUMP - Pump 1 - 50%
00:09.000 - 🌊 PUMP - Pump 1 - 0%
```

---

### Test 4: Pompa - Overlap (BLOCK ❌)
1. Add Pompa → Channel 1, Start: 0:02, End: 0:08
2. Add Pompa → Channel 1, Start: 0:05, End: 0:10 (overlap!)
3. **Result**: Error modal muncul!

**Error**:
```
❌ TIME CONFLICT! Pompa Decoder 1 Channel 1 (5s-10s) 
OVERLAP dengan pompa yang sudah ada (2s-8s)! 
Gunakan waktu di luar range 2-8.
```

---

### Test 5: Different Channel - OK (PASS ✅)
1. Drag **Police** → **Channel 1**, Start: 0:04, End: 0:07
2. Drag **Rainbow** → **Channel 2**, Start: 0:05, End: 0:06
3. **Result**: OK! Channel berbeda, boleh overlap waktu!

---

### Test 6: Same Time, No Duration - OK (PASS ✅)
1. Drag **Police** → Channel 1, Start: 0:05, **No End Time**
2. Drag **Rainbow** → Channel 2, Start: 0:05, **No End Time**
3. **Result**: OK! Channel berbeda, boleh same time!

---

## 📝 Implementation Details

### Backend: `addEffectKeyframeWithDuration()`
1. Loop semua keyframes yang ada
2. Filter: type='effect', same decoder, same channel
3. Cari END time (keyframe type='effect_off' yang matching)
4. Check overlap: `(newStart < existingEnd) AND (newEnd > existingStart)`
5. Jika overlap → return error, jangan tambah keyframe

### Backend: `addKeyframe()` (untuk pump)
1. Loop semua keyframes yang ada
2. Filter: type='pump', same decoder, same channel
3. Cari END time (keyframe type='pump' dengan speed=0)
4. Check overlap: `(newStart < existingEnd) AND (newEnd > existingStart)`
5. Jika overlap → return error, jangan tambah keyframe

---

## 🚀 Status

✅ **IMPLEMENTED** - Ready to test!

**Files Modified**:
- `c:\projectwater\app\Livewire\ChoreographyEditor.php`

**Methods Updated**:
1. `addEffectKeyframeWithDuration()` - tambah time range validation
2. `addKeyframe()` - tambah time range validation untuk pump

---

## 💡 Notes

1. **Validation HANYA untuk channel yang SAMA** (decoder + channel sama)
2. **Channel berbeda tidak ada validation** (boleh overlap waktu)
3. **Effect tanpa end time dianggap nyala sampai akhir show** (duration * 1000)
4. **Pompa tanpa end time (speed != 0) dianggap nyala sampai akhir show**

---

## 🧪 Next Steps

1. Refresh browser (Ctrl+Shift+R)
2. Test case 2: Coba drag 2 effect di channel sama dengan waktu overlap
3. Expected: Error modal muncul dengan pesan TIME CONFLICT
4. Test case 1: Coba drag 2 effect di channel sama TANPA overlap
5. Expected: Kedua effect berhasil ditambahkan!
