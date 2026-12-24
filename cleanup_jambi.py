#!/usr/bin/env python3
"""
Clean up standalone_jambi.ino - Remove unused functions
"""

print("Cleaning up standalone_jambi.ino...")

# Read the file
with open("standalone_jambi/standalone_jambi.ino", "r", encoding="utf-8") as f:
    lines = f.readlines()

# Find line numbers to remove
remove_ranges = []
in_remove = False
start_line = -1

for i, line in enumerate(lines):
    # Start removing at startAutoPlaylist
    if "void startAutoPlaylist()" in line:
        start_line = i
        in_remove = True
    # Stop before checkButton
    elif "void checkButton()" in line and in_remove:
        remove_ranges.append((start_line, i))
        in_remove = False
    # Remove startShow2-4
    elif "void startShow2()" in line:
        start_line = i
        in_remove = True
    elif "void stopShow()" in line and in_remove:
        remove_ranges.append((start_line, i))
        in_remove = False
    # Remove updateShow2-4
    elif "void updateShow2()" in line:
        start_line = i
        in_remove = True
    elif "void printDMXStatus()" in line and in_remove:
        remove_ranges.append((start_line, i))
        in_remove = False

# Build new file content
new_lines = []
skip = False
for i, line in enumerate(lines):
    # Check if we should skip this line
    should_skip = False
    for start, end in remove_ranges:
        if start <= i < end:
            should_skip = True
            break
    
    if not should_skip:
        new_lines.append(line)

# Write cleaned file
with open("standalone_jambi/standalone_jambi.ino", "w", encoding="utf-8", newline='\n') as f:
    f.writelines(new_lines)

print(f"✓ Removed {len(remove_ranges)} unused function blocks")
print(f"✓ File cleaned: standalone_jambi/standalone_jambi.ino")
print("✓ Ready to compile!")
