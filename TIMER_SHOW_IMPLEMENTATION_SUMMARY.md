# TIMER SHOW - IMPLEMENTATION SUMMARY

## ✅ COMPLETED

### 1. Database Migration
- ✅ Added `show_type` ENUM('audio', 'timer') to shows table
- ✅ Made `audio_file` nullable
- ✅ Migration run successfully

### 2. Model Update  
- ✅ Updated Show model fillable to include 'show_type'

## 🚧 REMAINING WORK

### 3. Create TimerEditor Component
**File**: `app/Livewire/TimerEditor.php`
- Copy from `ChoreographyEditor.php`
- Remove: audio upload, audioFile property, uploadAudio method
- Keep: duration (manual input), keyframes, addEffect, addPump, save logic
- Add: updateDuration() method

### 4. Create Timer Editor View
**File**: `resources/views/livewire/timer-editor.blade.php`  
- Copy from `choreography-editor.blade.php`
- Remove: audio upload section, audio waveform, audio player
- Add: Duration input field (editable)
- Keep: Timeline, add effect/pump, keyframe list

### 5. Update ShowManager
**File**: `app/Livewire/ShowManager.php`
- Add property: `public bool $showTimerModal = false;`
- Add property: `public string $timerShowName = '';`
- Add property: `public int $timerShowDuration = 60;`
- Add method:
```php
public function createTimerShow()
{
    $this->validate([
        'timerShowName' => 'required|min:3',
        'timerShowDuration' => 'required|integer|min:10|max:600',
    ]);
    
    $show = Show::create([
        'name' => $this->timerShowName,
        'duration' => $this->timerShowDuration,
        'show_type' => 'timer',
        'source' => 'timer',
        'audio_file' => null,
    ]);
    
    return redirect()->route('timer-editor', ['show' => $show->id]);
}
```

### 6. Update ShowManager View
**File**: `resources/views/livewire/show-manager.blade.php`
- Add button after "New Show" button:
```html
<button wire:click="$set('showTimerModal', true)" class="...">
    ⏱️ Create Timer Show
</button>
```
- Add modal (copy from choreography create modal, but remove audio upload)

### 7. Add Route
**File**: `routes/web.php`
```php
Route::get('/timer-editor', \App\Livewire\TimerEditor::class)->name('timer-editor');
```

## 📋 QUICK IMPLEMENTATION STEPS

1. Copy `ChoreographyEditor.php` → `TimerEditor.php`
2. Remove audio-related code from TimerEditor
3. Copy `choreography-editor.blade.php` → `timer-editor.blade.php`  
4. Remove audio UI from timer-editor blade
5. Update ShowManager.php (add createTimerShow method)
6. Update show-manager.blade.php (add button & modal)
7. Add route in web.php
8. Test!

## 🎯 KEY DIFFERENCES

| ChoreographyEditor | TimerEditor |
|-------------------|-------------|
| Audio file upload | No audio |
| Auto duration from audio | Manual duration input |
| Audio waveform visual | Plain timeline |
| $audioFile property | No audio property |
| uploadAudio() method | updateDuration() method |

## ⚠️ NOTES

- Playback code already supports timer shows (checks `if (schedule.audio_file)`)
- Schedule system works same for both types
- No ESP32 changes needed
- Keyframes saved exactly same way

## STATUS
**Phase 1 & 2**: ✅ DONE (Database & Model)  
**Phase 3-7**: 🚧 TODO (Components, Views, Routes)

**Estimated remaining time**: 30-45 minutes

---

**NEXT**: Create TimerEditor.php component (copy from ChoreographyEditor, remove audio code)
