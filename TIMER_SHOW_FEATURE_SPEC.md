# TIMER-BASED SHOW FEATURE SPECIFICATION

## OVERVIEW
Buat show tanpa audio, user set duration manual, editor mirip Choreography Editor tapi tanpa lagu.

## USER STORY
"Sebagai user, saya ingin bikin show air mancur tanpa lagu, cukup set duration (misal 3 menit), lalu setup lampu & pompa di timeline."

## REQUIREMENTS

### 1. Create Timer Show Flow
**Show Manager** → Button "Create Timer Show" → Modal input:
- Show Name (required)
- Duration (seconds, required, 1-600s / 10 menit max)

→ Redirect ke **Timer Editor** (URL: `/timer-editor?show={id}`)

### 2. Timer Editor Page
**UI Components**:
- ✅ Timeline (0s → duration yang di-set)
- ✅ Current Time Indicator (draggable)
- ✅ Add Effect button (decoder, channel, start time, end time)
- ✅ Add Pump button (decoder, channel, start time, end time, speed)
- ✅ Keyframe list (show all effects & pumps)
- ✅ Delete keyframe
- ✅ Save Show button
- ❌ NO audio upload
- ❌ NO audio waveform
- ❌ NO audio player

**Features**:
- Timeline range: 0 → user-defined duration
- Draggable current time scrubber
- Visual keyframe markers on timeline
- Conflict detection (same decoder+channel overlap)
- Validation: keyframe time must be within 0-duration

### 3. Database Schema
**shows table** (existing, add column):
- `show_type` ENUM('audio', 'timer') DEFAULT 'audio'
- `audio_file` can be NULL for timer shows
- `duration` required for timer shows (in seconds)

**show_keyframes table** (existing, no changes needed):
- Already has: decoder_id, channel_id, timestamp, type, data

### 4. Backend Components

**New Livewire Component**:
- `app/Livewire/TimerEditor.php`
- Methods:
  - mount($showId)
  - addEffect()
  - addPump()
  - deleteKeyframe()
  - saveShow()
  - updateDuration() (allow user to change duration)

**Update Existing**:
- `app/Livewire/ShowManager.php`:
  - Add `createTimerShow()` method
  - Add modal for create timer show

### 5. Frontend Components

**New Blade File**:
- `resources/views/livewire/timer-editor.blade.php`
- Copy from choreography-editor.blade.php
- Remove: audio upload, waveform, audio player
- Add: duration input/display

**Update Existing**:
- `resources/views/livewire/show-manager.blade.php`:
  - Add "Create Timer Show" button
  - Add create modal

### 6. Routes
**Add in web.php**:
```php
Route::get('/timer-editor', TimerEditor::class)->name('timer-editor');
```

### 7. Schedule & Playback
**NO CHANGES NEEDED**:
- Timer shows use same schedule system
- Playback uses keyframes (no audio)
- JavaScript in show-manager.blade.php plays keyframes without audio

## IMPLEMENTATION PLAN

### Phase 1: Database & Models ✓
1. Add migration: add `show_type` column to shows table
2. Update Show model: add fillable, casts

### Phase 2: Backend ✓
1. Create `TimerEditor.php` Livewire component
2. Update `ShowManager.php`: add create timer show method

### Phase 3: Frontend ✓
1. Create `timer-editor.blade.php` view
2. Update `show-manager.blade.php`: add button & modal

### Phase 4: Routes ✓
1. Add timer-editor route

### Phase 5: Testing ✓
1. Test create timer show
2. Test add effects & pumps
3. Test save & schedule
4. Test playback without audio

## FILES TO CREATE/MODIFY

### New Files:
- `database/migrations/YYYY_MM_DD_add_show_type_to_shows_table.php`
- `app/Livewire/TimerEditor.php`
- `resources/views/livewire/timer-editor.blade.php`

### Modified Files:
- `app/Models/Show.php` (add fillable, casts)
- `app/Livewire/ShowManager.php` (add createTimerShow method)
- `resources/views/livewire/show-manager.blade.php` (add button & modal)
- `routes/web.php` (add timer-editor route)

## DIFFERENCES: Audio Show vs Timer Show

| Feature | Audio Show | Timer Show |
|---------|-----------|------------|
| Audio Upload | ✅ Required | ❌ No audio |
| Duration | Auto (from audio) | ✅ Manual input |
| Editor | Choreography Editor | Timer Editor |
| Timeline | Synced with audio | Pure timer |
| Waveform | ✅ Show waveform | ❌ No waveform |
| Playback | Audio + Lights | ✅ Lights only |
| Schedule | ✅ Yes | ✅ Yes |

## SUCCESS CRITERIA

✅ User can create timer show with custom duration
✅ Timer editor works without audio
✅ Keyframes saved correctly
✅ Show can be scheduled
✅ Playback works (lights only, no audio)
✅ No errors or conflicts with existing audio shows

## NOTES

- Timer shows stored in same `shows` table (differentiated by `show_type`)
- Reuse 90% of ChoreographyEditor code
- Playback logic already supports shows without audio (check `if (schedule.audio_file)`)
- No changes needed to ESP32 code

## PRIORITY: HIGH
User explicitly requested this feature. It complements existing audio shows.

---

**Status**: READY TO IMPLEMENT
**Estimated Time**: 2-3 hours
**Dependencies**: None (all existing infrastructure supports this)
