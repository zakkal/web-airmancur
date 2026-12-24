#!/usr/bin/env python3
"""
Fix show6_data.h format from wrong to correct
Current (wrong):  0, {{arrays}},
Correct (right):  {0, {arrays}},
"""

import re

# Read the file
input_file = r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show6_data.h'
output_file = r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show6_data_FIXED.h'

print("🔧 Fixing show6_data.h format...")
print(f"Reading: {input_file}")

with open(input_file, 'r', encoding='utf-8') as f:
    content = f.read()

# Count original entries
original_count = content.count('}, //')
print(f"Original entries found: {original_count}")

# Fix the format
# Pattern: "  TIMESTAMP, {{arrays}}, // comment"
# Replace with: "  {TIMESTAMP, {arrays}}, // comment"

# Fix: Add opening brace before timestamp, remove one layer of braces around arrays
# This regex matches:  NUMBER, {{...}},
# And replaces with:    {NUMBER, {...}},

lines = content.split('\n')
fixed_lines = []
fixes_made = 0

for line in lines:
    # Check if this is a data line (not header, not closing brace)
    if re.match(r'^\s+\d+,\s+\{\{', line):
        # This line needs fixing
        # Pattern: "  123, {{arrays}}, // comment"
        # Need to: add { at start of data, remove one {{ and one }}
        
        # Find the timestamp number
        match = re.match(r'^(\s+)(\d+),\s+\{\{(.+)\}\},\s*(//.*)?$', line)
        if match:
            indent = match.group(1)
            timestamp = match.group(2)
            arrays_content = match.group(3)
            comment = match.group(4) if match.group(4) else ''
            
            # Reconstruct with correct format
            fixed_line = f"{indent}{{{timestamp}, {{{arrays_content}}}}}, {comment}"
            fixed_lines.append(fixed_line)
            fixes_made += 1
        else:
            # Couldn't match, keep original
            fixed_lines.append(line)
    else:
        # Not a data line, keep as is
        fixed_lines.append(line)

fixed_content = '\n'.join(fixed_lines)

# Also need to add missing constants at the top
header_addition = """
// Additional constants for ESP32 compatibility
const int show6Duration = 183;  // 3:03 (choreography duration)
const int show6StepCount = 1443;

"""

# Find where to insert (after SHOW6_STEPS definition, before show6Data array)
fixed_content = fixed_content.replace(
    'const ShowStep show6Data[SHOW6_STEPS] PROGMEM = {',
    header_addition + 'const ShowStep show6Data[SHOW6_STEPS] PROGMEM = {'
)

# Write fixed file
with open(output_file, 'w', encoding='utf-8') as f:
    f.write(fixed_content)

print(f"✅ Fixed {fixes_made} entries")
print(f"✅ Output: {output_file}")
print("\n📋 Next steps:")
print("1. Rename show6_data.h to show6_data_BACKUP.h")
print("2. Rename show6_data_FIXED.h to show6_data.h")
print("3. Upload to ESP32")
