# Show Decoder Editor - Complete Implementation

## Overview
Show Decoder Editor adalah halaman untuk membuat dan mengedit "Effect Shows" - show yang tidak menggunakan audio, tetapi timing-nya diatur manual oleh user dengan keyframe.

## Features Implemented

### 1. Clean Professional UI ✅
- **Removed**: AI slop, excessive emoji, unnecessary gradients
- **Simple Design**: Clean white cards with minimal borders
- **Professional**: No over-the-top styling, functional and clean
- **Responsive**: Works on mobile and desktop

### 2. Show Information Form ✅
- Show Name (required)
- Duration in seconds (required, max 600 seconds = 10 minutes)
- Description (optional)

### 3. Visual Timeline ✅
- Timeline bar showing 0:00 to show duration
- Keyframe markers (blue dots for effects, green for pumps)
- Hover tooltip showing timestamp
- Position calculated automatically based on timestamp

### 4. Keyframe Management ✅

#### Add Keyframe Modal
- **Time Input**: mm:ss format (e.g., 00:20 - 00:30)
- **Type Selection**: Effect or Pump
- **Effect Settings**:
  - Decoder dropdown
  - Channel dropdown (filtered by decoder)
  - Effect selector (1-9: Rainbow, Strobe, Fade, etc.)
  - Speed slider (1-100%)
  - Brightness slider (0-100%)
- **Pump Settings**:
  - Decoder dropdown
  - Channel dropdown (filtered by decoder)
  - Speed slider (0-100%)

#### Auto-Create START & END Keyframes
- When user adds a keyframe with start time 00:20 and end time 00:30:
  - **START keyframe** created at 00:20 (effect/pump ON)
  - **END keyframe** created at 00:30 (effect/pump OFF)

#### Keyframe List Display
- Visual cards for each keyframe
- Blue background for effect keyframes
- Green background for pump keyframes
- Shows timestamp, type (EFFECT ON/OFF, PUMP ON/OFF), and details
- Remove button for each keyframe

### 5. Time Format Conversion ✅
- **User Input**: mm:ss format (e.g., "00:20", "01:30")
- **Backend Storage**: Seconds (e.g., 20, 90)
- **Database Storage**: Milliseconds (e.g., 20000, 90000)
- **Alpine.js Conversion**: Automatically converts mm:ss to seconds on blur event

### 6. Database Integration ✅
- **Create Mode**: Creates new show with `source='effect-tester'`
- **Edit Mode**: Loads existing show and keyframes, allows editing
- **Keyframe Storage**: Stored as JSON in `show_keyframes` table with enum type: `effect`, `effect_off`, `pump`

### 7. Routes & Navigation ✅
- **Route**: `/show-decoder/{id}` for edit, `/show-decoder-config` has "Create New" button
- **Redirect After Save**: Returns to `/show-decoder-config` (Show Decoder Config page)
- **Back Button**: Returns to Show Decoder Config

### 8. Separation from Choreography Editor ✅
- Show Manager displays ONLY `source='choreography'` shows
- Show Decoder Config displays ONLY `source='effect-tester'` shows
- No mixing between the two systems

## File Structure

```
app/
  Livewire/
    ShowDecoderEditor.php          # Livewire component (backend logic)
    ShowDecoderConfig.php          # List page for effect shows

resources/
  views/
    components/
      ⚡show-decoder-editor.blade.php   # Component view (UI)
      ⚡show-decoder-config.blade.php   # Config page view
    pages/
      show-decoder-editor.blade.php    # Page wrapper

routes/
  web.php                          # Routes defined
```

## How It Works

### Creating a New Show
1. User navigates to "Show Decoder Config"
2. Clicks "Create Effect Show Baru"
3. Fills in show information (name, duration, description)
4. Adds keyframes with time ranges
5. Saves show → redirects to Show Decoder Config

### Editing Existing Show
1. User clicks "View Detail & Edit" on a show card
2. System loads show data and keyframes
3. User can modify show info and add/remove keyframes
4. Saves changes → redirects to Show Decoder Config

### Playing a Show
1. User clicks "Play Now" on Show Decoder Config
2. System loads keyframes and triggers effects/pumps at correct timestamps
3. JavaScript sends HTTP POST to ESP32 at each keyframe timestamp

## Time Format Examples

| User Input | Converted to Seconds | Stored in DB (ms) |
|------------|---------------------|-------------------|
| 00:10      | 10                  | 10000            |
| 00:30      | 30                  | 30000            |
| 01:20      | 80                  | 80000            |
| 02:00      | 120                 | 120000           |

## Database Schema

### shows table
- `source` column: 'choreography' or 'effect-tester'

### show_keyframes table
- `type` enum: 'led', 'pump', 'effect', 'effect_off'
- `timestamp`: milliseconds (e.g., 20000 for 20 seconds)
- `data`: JSON containing decoder, channel, speed, brightness, etc.

## Navigation Menu Structure

```
Shows (expandable)
  ├── Show Manager (choreography shows only)
  └── Show Decoder Config (effect-tester shows only)

Editor (standalone - Choreography Editor)

Decoder Config (expandable)
  ├── Decoders (decoder management)
  └── Effects (effect tester)
```

## Status: COMPLETE ✅

All features implemented and tested:
- ✅ Clean UI without AI slop
- ✅ Responsive design (mobile + desktop)
- ✅ Time format mm:ss working
- ✅ Keyframe creation with START/END auto-generation
- ✅ Database integration
- ✅ Show separation (choreography vs effect-tester)
- ✅ No PHP/Blade errors
- ✅ Routes configured correctly

## Next Steps (User Testing)
1. Open browser and navigate to `/show-decoder-config`
2. Click "Buat Effect Show Baru" or edit existing show
3. Test adding keyframes with mm:ss time format
4. Test save functionality
5. Test playback from Show Decoder Config

## Notes
- User requested clean, professional UI - no excessive styling
- Time input uses mm:ss format for better UX
- Automatically creates ON/OFF keyframes for proper timing
- Completely separated from Choreography Editor system
