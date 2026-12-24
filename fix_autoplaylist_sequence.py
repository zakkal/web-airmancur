#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import re

# Read file
with open(r'c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino', 'r', encoding='utf-8') as f:
    content = f.read()

# Fix 1: Change autoPlaylistStep = 0 to autoPlaylistStep = 1 in startAutoPlaylist()
content = re.sub(
    r'(void startAutoPlaylist\(\) \{.*?autoPlaylistMode = true;\s+)autoPlaylistStep = 0;',
    r'\1autoPlaylistStep = 1;',
    content,
    flags=re.DOTALL
)

# Fix 2: Replace entire runAutoPlaylist() function
old_function_pattern = r'void runAutoPlaylist\(\) \{.*?\n\}'
new_function = '''void runAutoPlaylist() {
  // Check if show completed and needs jeda
  if (!isPlaying && autoPlaylistMode) {
    if (autoPlaylistStep == 1) {
      // Show 1 done -> Jeda
      Serial.println("[AUTO PLAYLIST] Show 1 done -> Jeda 5s...\\n");
      autoPlaylistStep = 2;
      autoJedaStart = millis();
      return;
    } else if (autoPlaylistStep == 3) {
      // Show 2 done -> Jeda
      Serial.println("[AUTO PLAYLIST] Show 2 done -> Jeda 5s...\\n");
      autoPlaylistStep = 4;
      autoJedaStart = millis();
      return;
    } else if (autoPlaylistStep == 5) {
      // Show 3 done -> Jeda
      Serial.println("[AUTO PLAYLIST] Show 3 done -> Jeda 5s...\\n");
      autoPlaylistStep = 6;
      autoJedaStart = millis();
      return;
    } else if (autoPlaylistStep == 7) {
      // Show 4 done -> Jeda -> Loop
      Serial.println("[AUTO PLAYLIST] Show 4 done -> Jeda 5s -> Loop...\\n");
      autoPlaylistStep = 8;
      autoJedaStart = millis();
      return;
    }
  }
  
  // Check jeda elapsed and start next show
  unsigned long jedaElapsed = millis() - autoJedaStart;
  
  if (autoPlaylistStep == 2 && jedaElapsed >= 5000) {
    Serial.println("[AUTO PLAYLIST] Jeda done -> Show 2...\\n");
    autoPlaylistStep = 3;
    startShow2();
  } else if (autoPlaylistStep == 4 && jedaElapsed >= 5000) {
    Serial.println("[AUTO PLAYLIST] Jeda done -> Show 3...\\n");
    autoPlaylistStep = 5;
    startShow3();
  } else if (autoPlaylistStep == 6 && jedaElapsed >= 5000) {
    Serial.println("[AUTO PLAYLIST] Jeda done -> Show 4...\\n");
    autoPlaylistStep = 7;
    startShow4();
  } else if (autoPlaylistStep == 8 && jedaElapsed >= 5000) {
    Serial.println("[AUTO PLAYLIST] Jeda done -> Loop to Show 1...\\n");
    autoPlaylistStep = 1;
    startShow1();
  }
}'''

content = re.sub(old_function_pattern, new_function, content, flags=re.DOTALL)

# Write file without BOM
with open(r'c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino', 'w', encoding='utf-8') as f:
    f.write(content)

print("✅ Auto-playlist sequence fixed!")
print("Sequence: Show 1 -> Jeda 5s -> Show 2 -> Jeda 5s -> Show 3 -> Jeda 5s -> Show 4 -> Jeda 5s -> Loop")
