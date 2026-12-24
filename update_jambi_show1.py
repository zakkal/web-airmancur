#!/usr/bin/env python3
# Update Show 1 data in standalone_jambi.ino

import re

ino_file = r"c:\projectwater\projectwater mqtt\standalone_jambi\standalone_jambi.ino"
data_file = r"c:\projectwater\projectwater mqtt\jambi_show1_new_data.txt"

# Read the new show data
with open(data_file, 'r', encoding='utf-8', errors='ignore') as f:
    new_data = f.read()

# Read the current INO file
with open(ino_file, 'r', encoding='utf-8', errors='ignore') as f:
    ino_content = f.read()

# Find and replace the Show 1 data section
# Pattern: from "// ===== JAMBI SHOW 1 DATA" to the stepCount line
pattern = r'// ===== JAMBI SHOW 1 DATA.*?const int jambiShow1StepCount = sizeof\(jambiShow1Steps\) / sizeof\(ShowStep\);'

if re.search(pattern, ino_content, re.DOTALL):
    # Replace with new data
    ino_content = re.sub(pattern, new_data.strip(), ino_content, flags=re.DOTALL)
    print("✓ Found and replaced Show 1 data")
else:
    print("✗ Could not find Show 1 data section!")
    exit(1)

# Update duration in startShow1() function
# Change "Duration: 20:26 (1226 seconds)" to "Duration: 17:09 (1029 seconds)"
ino_content = re.sub(
    r'Serial\.println\("Duration: 20:26 \(1226 seconds\)"\);',
    'Serial.println("Duration: 17:09 (1029 seconds)");',
    ino_content
)

# Update elapsed check in updateShow1() function
# Change "if (elapsed >= 1226000)" to "if (elapsed >= 1029000)"
ino_content = re.sub(
    r'if \(elapsed >= 1226000\)',
    'if (elapsed >= 1029000)',
    ino_content
)

# Update comment in startShow1()
ino_content = re.sub(
    r'Serial\.println\("Music: 001\.mp3 \(20:26\)"\);',
    'Serial.println("Music: 001.mp3 (17:09)");',
    ino_content
)

# Write back
with open(ino_file, 'w', encoding='utf-8', newline='\n') as f:
    f.write(ino_content)

print("✓ Updated duration to 17:09 (1029 seconds)")
print("✓ Updated Show 1 data (604 steps)")
print("✓ Choreography starts at 11 seconds")
print("\nFile updated: standalone_jambi.ino")
print("Ready to upload!")
