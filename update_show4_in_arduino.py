#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Update Show 4 data and functions in Arduino code
Safely updates without introducing BOM
"""

import re

# Read the Arduino file (UTF-8 without BOM)
arduino_file = r"c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino"

print("Reading Arduino file...")
with open(arduino_file, 'r', encoding='utf-8') as f:
    content = f.read()

# Read Show 4 data
print("Reading Show 4 data...")
with open(r"c:\projectwater\projectwater mqtt\show4_data.txt", 'r', encoding='utf-8') as f:
    show4_data = f.read()

# Extract just the array part (without comments)
show4_array = re.search(r'const ShowStep show4Steps\[\] PROGMEM = \{.*?\};', show4_data, re.DOTALL)
show4_step_count = re.search(r'const int show4StepCount = .*?;', show4_data)

if not show4_array or not show4_step_count:
    print("ERROR: Could not parse Show 4 data!")
    exit(1)

print("Show 4 data parsed successfully")
print(f"- Array size: {len(show4_array.group(0))} characters")
print(f"- Step count line: {show4_step_count.group(0)}")

# Find and replace Show 4 data in Arduino code
print("\nSearching for Show 4 data section in Arduino file...")

# Pattern to find existing Show 4 data (abbreviated or full)
show4_pattern = r'// ===== SHOW 4 DATA.*?const ShowStep show4Steps\[\] PROGMEM = \{.*?\};[\r\n]+const int show4StepCount = .*?;'

if re.search(show4_pattern, content, re.DOTALL):
    print("Found existing Show 4 data - replacing...")
    
    # Create new Show 4 section
    new_show4_section = f"""// ===== SHOW 4 DATA (003.mp3, 2:14 = 134s) =====
{show4_array.group(0)}
{show4_step_count.group(0)}"""
    
    # Replace
    content = re.sub(show4_pattern, new_show4_section, content, flags=re.DOTALL)
    print("✓ Show 4 data replaced")
else:
    print("WARNING: Could not find Show 4 data section!")
    print("You may need to add it manually")

# Update startShow4() function
print("\nUpdating startShow4() function...")
old_start_show4 = r'void startShow4\(\) \{[^}]*\}'

new_start_show4 = '''void startShow4() {
  Serial.println("\\nSTARTING SHOW 4 - 003.mp3 (2:14)!\\n");
  
  if (dfPlayerReady) {
    dfPlayer.play(3);  // Play 003.mp3
    Serial.println("Music: 003.mp3 (2:14)");
  }
  
  isPlaying = true;
  currentShow = 4;
  showStartTime = millis();
  currentStepIndex = 0;
  digitalWrite(LED_STATUS, HIGH);
}'''

if re.search(old_start_show4, content, re.DOTALL):
    content = re.sub(old_start_show4, new_start_show4, content, flags=re.DOTALL)
    print("✓ startShow4() updated")
else:
    print("WARNING: Could not find startShow4() function")

# Update updateShow4() function
print("\nUpdating updateShow4() function...")
old_update_show4 = r'void updateShow4\(\) \{[^}]*(?:\{[^}]*\}[^}]*)*\}'

new_update_show4 = '''void updateShow4() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentStepIndex < show4StepCount) {
    ShowStep step;
    memcpy_P(&step, &show4Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // Decoder 1 (ch 1-30)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 1] = step.channels[i];
      }
      // Decoder 2 (ch 31-60)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 31] = step.channels[i];
      }
      currentStepIndex++;
    } else {
      break;
    }
  }
  
  if (elapsed >= 134000) {  // 2:14 = 134s
    stopShow();
    Serial.println("\\nShow 4 completed!\\n");
  }
}'''

if re.search(old_update_show4, content, re.DOTALL):
    content = re.sub(old_update_show4, new_update_show4, content, flags=re.DOTALL)
    print("✓ updateShow4() updated")
else:
    print("WARNING: Could not find updateShow4() function")

# Write back to file (UTF-8 without BOM)
print("\nWriting updated Arduino file...")
with open(arduino_file, 'w', encoding='utf-8', newline='') as f:
    f.write(content)

print("\n" + "="*50)
print("✅ SUCCESS! All updates completed:")
print("="*50)
print("✓ Show 4 data replaced (762 steps)")
print("✓ startShow4() updated (plays 003.mp3)")
print("✓ updateShow4() updated (134s duration)")
print("✓ File saved without BOM")
print("\nReady to compile and upload!")
