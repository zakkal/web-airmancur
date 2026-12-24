#!/usr/bin/env python3
"""
Fix show6_data.h format - flatten nested arrays
Show6 currently has nested decoder arrays, need to flatten to 176 channels
"""

import re

input_file = r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show6_data_BACKUP_WRONG_FORMAT.h'
output_file = r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show6_data.h'

print("🔧 Fixing show6_data.h format - flattening arrays...")
print(f"Reading: {input_file}")

with open(input_file, 'r', encoding='utf-8') as f:
    lines = f.readlines()

output_lines = []
fixes_made = 0

# Header
header = """// ========================================
// SHOW 6 CHOREOGRAPHY - JANGER BALI
// Auto-generated: 2026-12-24 (FIXED FORMAT)
// Duration: 3:12 (183 seconds)
// Total Steps: 1443
// ========================================

const int SHOW6_STEPS = 1443;
const int show6Duration = 183;  // 3:03
const int show6StepCount = 1443;

const ShowStep show6Data[SHOW6_STEPS] PROGMEM = {
"""
output_lines.append(header)

for line in lines:
    # Skip header lines and array declaration
    if line.strip().startswith('//') or line.strip().startswith('const') or 'PROGMEM' in line:
        continue
    
    # Check if this is a data line - format: timestamp, {{nested arrays}}, // comment
    match = re.match(r'^\s*(\d+),\s+\{\{(.+)\}\},?\s*(//.*)?$', line.strip())
    if match:
        timestamp = match.group(1)
        arrays_str = match.group(2)
        comment = match.group(3) if match.group(3) else ''
        
        # Parse the nested arrays
        # Format: {dec1_16ch}, {dec2_16ch}, ... {dec11_16ch}
        # Need to flatten to single 176-element array
        
        # Extract all numbers from the nested arrays
        all_channels = []
        decoder_arrays = re.findall(r'\{([0-9,]+)\}', arrays_str)
        
        for dec_array in decoder_arrays:
            channels = [int(x.strip()) for x in dec_array.split(',') if x.strip()]
            all_channels.extend(channels)
        
        # Verify we have 176 channels (11 decoders × 16 channels)
        if len(all_channels) != 176:
            print(f"⚠️  WARNING: Line has {len(all_channels)} channels, expected 176")
            print(f"   Timestamp: {timestamp}")
        
        # Format as flat array with ShowStep struct format
        channels_str = ','.join(str(ch) for ch in all_channels)
        fixed_line = f"  {{{timestamp}UL, {{{channels_str}}}}}, {comment}\n"
        output_lines.append(fixed_line)
        fixes_made += 1
    
    elif line.strip() == '};':
        # Closing brace
        output_lines.append('};\n')
        output_lines.append('\n#endif // SHOW6_DATA_H\n')
        break

# Write output
with open(output_file, 'w', encoding='utf-8') as f:
    f.writelines(output_lines)

print(f"✅ Fixed {fixes_made} entries")
print(f"✅ Flattened nested arrays to 176-channel flat format")
print(f"✅ Output: {output_file}")
