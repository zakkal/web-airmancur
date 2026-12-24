#!/usr/bin/env python3
"""
Fix auto-playlist not transitioning between shows.
The problem: updateShowX() functions call stopShow() which resets autoPlaylistMode to false.
Solution: Make updateShowX() only set isPlaying=false when in auto-playlist mode.
"""

def fix_autoplaylist_transitions(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Fix updateShow1() - replace stopShow() with isPlaying = false
    old_update1 = '''  if (elapsed >= 30000) {  // 29.6s rounded to 30s
    stopShow();
    Serial.println("\\nShow 1 completed!\\n");
  }'''
    
    new_update1 = '''  if (elapsed >= 30000) {  // 29.6s rounded to 30s
    if (autoPlaylistMode) {
      isPlaying = false;
      Serial.println("\\nShow 1 completed!\\n");
    } else {
      stopShow();
      Serial.println("\\nShow 1 completed!\\n");
    }
  }'''
    
    content = content.replace(old_update1, new_update1)
    
    # Fix updateShow2() - replace stopShow() with isPlaying = false
    old_update2 = '''  if (elapsed >= 188000) {  // 3:08 = 188s
    stopShow();
    Serial.println("\\nShow 2 completed!\\n");
  }'''
    
    new_update2 = '''  if (elapsed >= 188000) {  // 3:08 = 188s
    if (autoPlaylistMode) {
      isPlaying = false;
      Serial.println("\\nShow 2 completed!\\n");
    } else {
      stopShow();
      Serial.println("\\nShow 2 completed!\\n");
    }
  }'''
    
    content = content.replace(old_update2, new_update2)
    
    # Fix updateShow3() - replace stopShow() with isPlaying = false
    old_update3 = '''  if (elapsed >= 254000) {  // 4:14 = 254s
    stopShow();
    Serial.println("\\nShow 3 completed!\\n");
  }'''
    
    new_update3 = '''  if (elapsed >= 254000) {  // 4:14 = 254s
    if (autoPlaylistMode) {
      isPlaying = false;
      Serial.println("\\nShow 3 completed!\\n");
    } else {
      stopShow();
      Serial.println("\\nShow 3 completed!\\n");
    }
  }'''
    
    content = content.replace(old_update3, new_update3)
    
    # Fix updateShow4() - replace stopShow() with isPlaying = false
    old_update4 = '''  if (elapsed >= 134000) {  // 2:14 = 134s
    stopShow();
    Serial.println("\\nShow 4 completed!\\n");
  }'''
    
    new_update4 = '''  if (elapsed >= 134000) {  // 2:14 = 134s
    if (autoPlaylistMode) {
      isPlaying = false;
      Serial.println("\\nShow 4 completed!\\n");
    } else {
      stopShow();
      Serial.println("\\nShow 4 completed!\\n");
    }
  }'''
    
    content = content.replace(old_update4, new_update4)
    
    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(content)
    
    print("✓ Fixed auto-playlist transitions!")
    print("✓ Shows now set isPlaying=false in auto-playlist mode instead of calling stopShow()")
    print("✓ This allows runAutoPlaylist() to handle jeda transitions")

if __name__ == '__main__':
    fix_autoplaylist_transitions(r'c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino')
