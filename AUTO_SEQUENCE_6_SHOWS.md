# 🎭 AUTO-SEQUENCE: 6 SHOWS AUTOMATION

**Feature:** Auto-play all 6 shows with 3-second pause between each show

---

## 🎯 HOW IT WORKS

**Single Click → All 6 Shows Play Automatically!**

```
Show 1 (2:59) ▶ 
    ⏸ 3s pause
Show 2 (3:03) ▶
    ⏸ 3s pause
Show 3 (2:34) ▶
    ⏸ 3s pause
Show 4 (2:45) ▶
    ⏸ 3s pause
Show 5 (2:49) ▶
    ⏸ 3s pause
Show 6 (?:??) ▶
    ✅ COMPLETE!
```

**Total Duration:** ~17-18 minutes (depends on Show 6 duration)

---

## 📋 USAGE

### Via Web Interface:

1. **Open MONAS Control** page
2. **Click** purple button "START AUTO SEQUENCE"
3. **Wait** for all shows to complete
4. **Stop anytime** by clicking "OFF SEMUA"

### What Happens:

- Show 1 starts automatically
- When Show 1 finishes → 3 second pause → Show 2 starts
- When Show 2 finishes → 3 second pause → Show 3 starts
- And so on until Show 6
- After Show 6 → Sequence complete! ✅

---

## 🎨 UI FEATURES

### Status Indicator:

While sequence is running, you'll see:
```
▶ Show 1    (currently playing Show 1)
⏸ Pause 3s  (pausing for 3 seconds)
▶ Show 2    (currently playing Show 2)
⏸ Pause 2s  (pausing for 2 seconds)
...and so on
```

### Sequence Progress:

The purple badge shows real-time status:
- Which show is currently playing
- Countdown during pause (3s, 2s, 1s)
- Animated pulse effect

---

## 🛑 STOP SEQUENCE

### Emergency Stop:

- Click **"OFF SEMUA"** (red button)
- All shows stop immediately
- Sequence is cancelled
- All pumps turn OFF

### Stop Between Shows:

- Click "OFF SEMUA" during pause
- Current show will not start
- Sequence will be cancelled

---

## 🔧 TECHNICAL DETAILS

### State Machine:

```
idle → show1 → pause1 → show2 → pause2 → show3 → 
pause3 → show4 → pause4 → show5 → pause5 → show6 → idle
```

### Pause Duration:

- **3 seconds** between each show
- Countdown displayed in real-time
- Cannot be interrupted (waits for full 3s)

### Audio + Choreography:

- Each show plays its own audio file
- Choreography syncs with audio
- 3-second silence between shows
- Audio sync monitoring active throughout

---

## 📊 SHOW SEQUENCE DETAILS

| Show | Song | Duration | Total at End |
|------|------|----------|--------------|
| **Show 1** | TANAH AIRKU | 2:59 | 2:59 |
| Pause | - | 0:03 | 3:02 |
| **Show 2** | BUNGONG JEUMPA | 3:03 | 6:05 |
| Pause | - | 0:03 | 6:08 |
| **Show 3** | RASA SAYANGE | 2:34 | 8:42 |
| Pause | - | 0:03 | 8:45 |
| **Show 4** | ANGING MAMIRI | 2:45 | 11:30 |
| Pause | - | 0:03 | 11:33 |
| **Show 5** | KERONCONG KEMAYORAN | 2:49 | 14:22 |
| Pause | - | 0:03 | 14:25 |
| **Show 6** | TBD | ?:?? | ~17:00 |

**Total:** Approximately **17-18 minutes** for all 6 shows

---

## 💡 USE CASES

### Demo/Showcase:

Perfect for showing all choreographies to visitors without manual intervention.

### Events:

Automated show sequence for events, ceremonies, or performances.

### Testing:

Quick way to test all shows in sequence to verify everything works.

### Scheduled Performance:

Can be triggered at specific times for automatic performances.

---

## 🐛 TROUBLESHOOTING

### Sequence Not Starting:

**Check:**
- ESP32 is connected (green "Connected" indicator)
- No show is currently playing
- Browser console (F12) for error messages

**Solution:**
- Stop any playing show first
- Refresh page (Ctrl+F5)
- Try again

### Sequence Stops Unexpectedly:

**Check:**
- Audio files are present in `public/audio/`
- ESP32 connection stable
- Browser console for audio errors

**Solution:**
- Check AUDIO_SYNC_DIAGNOSIS.md for troubleshooting
- Verify all audio files exist
- Check ESP32 Serial Monitor

### Shows Not Playing in Order:

**Check:**
- Laravel logs: `storage/logs/laravel.log`
- Browser console (F12) for sequence state
- ESP32 Serial Monitor output

**Solution:**
- Look for "MONAS X-Show Sequence" messages in logs
- Verify sequence state progression
- Check for timeout errors

---

## 🎓 ADVANCED USAGE

### Custom Pause Duration:

To change pause duration from 3 seconds to something else:

1. Edit `MonasControl.php`
2. Find: `$this->pauseRemaining = 3;`
3. Change to desired seconds (e.g., `5` for 5 seconds)
4. Save and refresh browser

### Skip Shows:

To skip certain shows (e.g., skip Show 5):

1. Edit `checkSequenceProgress()` in `MonasControl.php`
2. Modify the state machine logic
3. Jump directly from pause4 to show6

### Add More Shows:

To add Show 7, 8, etc.:

1. Add show7, pause6, show8, pause7 states
2. Add `startShow7()`, `startShow8()` methods
3. Extend the state machine in `checkSequenceProgress()`
4. Update UI to show 7, 8 shows

---

## 📝 CODE CHANGES

### Files Modified:

1. **MonasControl.php** (Laravel Controller)
   - `startSequence()` - Updated message for 6 shows
   - `checkSequenceProgress()` - Extended state machine for 6 shows with 3s pause

2. **monas-control-v2.blade.php** (Web UI)
   - Status indicator - Shows all 6 show states + 5 pauses
   - Subtitle - Updated to "6 Shows • 3s Pause"

### New States:

- `show4`, `pause3`, `show5`, `pause4`, `show6`, `pause5`
- Total: 11 states (6 shows + 5 pauses)

---

## ✅ TESTING CHECKLIST

- [ ] Click "START AUTO SEQUENCE" button
- [ ] Show 1 plays completely
- [ ] 3-second pause displayed
- [ ] Show 2 starts automatically
- [ ] 3-second pause displayed
- [ ] Show 3 starts automatically
- [ ] 3-second pause displayed
- [ ] Show 4 starts automatically
- [ ] 3-second pause displayed
- [ ] Show 5 starts automatically
- [ ] 3-second pause displayed
- [ ] Show 6 starts automatically
- [ ] "Sequence completed" message appears
- [ ] Test "OFF SEMUA" stop during sequence
- [ ] Test "OFF SEMUA" stop during pause

---

## 🎉 BENEFITS

✅ **One-Click Operation** - No manual intervention needed  
✅ **Perfect Timing** - Consistent 3-second pause between shows  
✅ **Status Visibility** - Real-time progress indicator  
✅ **Audio Sync** - Automatic audio sync monitoring  
✅ **Emergency Stop** - Can stop anytime with "OFF SEMUA"  
✅ **Event Ready** - Perfect for demos, events, performances  
✅ **Fully Automated** - Set it and forget it!  

---

## 📞 SUPPORT

**Documentation:**
- Main guide: `QUICK_REFERENCE.md`
- Audio sync: `AUDIO_SYNC_FIXED.md`
- Troubleshooting: `AUDIO_SYNC_DIAGNOSIS.md`

**Testing:**
- Browser console (F12) - Check sequence state logs
- Laravel logs - `storage/logs/laravel.log`
- ESP32 Serial Monitor - Hardware status

---

**Feature Status:** ✅ READY TO USE  
**Last Updated:** December 24, 2026  
**Version:** 2.0 (6 shows with 3s pause)
