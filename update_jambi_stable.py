#!/usr/bin/env python3
"""
Update standalone_jambi.ino with new STABLE mixed pattern data
"""

import re

# Read the new show data
print("Reading new show data...")
with open("jambi_mixed_stable.txt", "r", encoding="utf-8") as f:
    new_show_data = f.read()

# Read the current Arduino file
print("Reading Arduino file...")
with open("standalone_jambi/standalone_jambi.ino", "r", encoding="utf-8") as f:
    arduino_code = f.read()

# Find and replace the show data section
# Pattern to match the entire show data block
pattern = r'// ===== JAMBI SHOW 1 DATA.*?const int jambiShow1StepCount = sizeof\(jambiShow1Steps\) / sizeof\(ShowStep\);'

if re.search(pattern, arduino_code, re.DOTALL):
    print("Found existing show data, replacing...")
    arduino_code = re.sub(pattern, new_show_data.strip(), arduino_code, flags=re.DOTALL)
    print("✓ Show data replaced successfully")
else:
    print("ERROR: Could not find show data section!")
    print("Looking for pattern starting with: // ===== JAMBI SHOW 1 DATA")
    exit(1)

# Write back to file
print("Writing updated file...")
with open("standalone_jambi/standalone_jambi.ino", "w", encoding="utf-8", newline='\n') as f:
    f.write(arduino_code)

print("\n" + "="*50)
print("✓ UPDATE COMPLETE!")
print("="*50)
print("File: standalone_jambi/standalone_jambi.ino")
print("Pattern: MIXED STABLE (Wave + Chase + Random)")
print("Duration: 17:09")
print("Steps: 5093")
print("Mode: NO FLASHING (smooth transitions only)")
print("\nReady to upload to ESP32!")
print("="*50)
