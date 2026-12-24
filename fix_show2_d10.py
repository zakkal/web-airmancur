#!/usr/bin/env python3
"""
Fix Show 2 - Decoder 10 CH15 dan CH16 harus nyala bareng
Rule: Kalau D10 CH15 nyala (255) → D10 CH16 harus ikut nyala (255)
"""

input_file = r"c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show2_data.h"
output_file = r"c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show2_data.h"

print("🔄 Fixing Show 2 - D10 CH15+CH16 combo...")

with open(input_file, 'r', encoding='utf-8') as f:
    content = f.read()

# Parse all ShowStep entries
import re

# Split content by lines and process
lines = content.split('\n')
in_step = False
in_step_data = False
current_step = []
current_timestamp = 0
step_start = 0

steps = []

for i, line in enumerate(lines):
    # Detect step start
    if re.search(r'\{\s*\d+\s*,\s*\{', line):
        in_step = True
        match = re.search(r'\{\s*(\d+)\s*,\s*\{', line)
        if match:
            current_timestamp = int(match.group(1))
            step_start = i
            # Extract numbers from this line
            numbers_part = line.split('{', 2)[-1]
            numbers_part = re.sub(r'//.*$', '', numbers_part)  # Remove comments
            nums = [int(x.strip()) for x in numbers_part.split(',') if x.strip().isdigit()]
            current_step = nums
    elif in_step:
        # Check if step ends
        if '}}' in line:
            # Extract remaining numbers
            numbers_part = line.split('}}')[0]
            numbers_part = re.sub(r'//.*$', '', numbers_part)
            nums = [int(x.strip()) for x in numbers_part.split(',') if x.strip() and x.strip().isdigit()]
            current_step.extend(nums)
            
            # Save step
            if len(current_step) == 176:
                steps.append((current_timestamp, current_step[:]))
            current_step = []
            in_step = False
        else:
            # Continue reading numbers
            numbers_part = re.sub(r'//.*$', '', line)
            nums = [int(x.strip()) for x in numbers_part.split(',') if x.strip() and x.strip().isdigit()]
            current_step.extend(nums)

print(f"📊 Found {len(steps)} steps")

# Process each step
modified_lines = []
fix_count = 0

for timestamp, channels in steps:
    # D10 is channels 144-159 (0-indexed)
    d10_start = 144
    d10_ch15_idx = d10_start + 14  # CH15 (index 14 dalam decoder)
    d10_ch16_idx = d10_start + 15  # CH16 (index 15 dalam decoder)
    
    # Check if CH15 is ON
    if channels[d10_ch15_idx] == 255:
        # Force CH16 ON also
        if channels[d10_ch16_idx] != 255:
            channels[d10_ch16_idx] = 255
            fix_count += 1
            print(f"  ✅ Step {timestamp}ms: D10 CH15 ON → Force CH16 ON")

# Now rebuild the file
new_content_lines = []
in_data = False
current_step_idx = 0

for line in lines:
    if 'const ShowStep show2Steps[]' in line:
        in_data = True
        new_content_lines.append(line)
    elif in_data and re.search(r'\{\s*\d+\s*,\s*\{', line):
        # This is a step start, replace with our modified data
        if current_step_idx < len(steps):
            timestamp, channels = steps[current_step_idx]
            # Format channels nicely (16 per line, 11 decoders)
            formatted_channels = []
            for dec_idx in range(11):
                start = dec_idx * 16
                end = start + 16
                dec_channels = channels[start:end]
                formatted_channels.append(','.join(str(x) for x in dec_channels))
            
            # Build the step
            new_content_lines.append(f'  {{{timestamp}, {{')
            for i, dec_line in enumerate(formatted_channels):
                if i < 10:
                    new_content_lines.append(f'  {dec_line}, ')
                else:
                    new_content_lines.append(f'  {dec_line}}}')
            if current_step_idx < len(steps) - 1:
                new_content_lines[-1] += '},'
            else:
                new_content_lines[-1] += '}'
            new_content_lines.append('')
            current_step_idx += 1
        
        # Skip original step lines until we find the end
        in_step_data = True
        continue
    elif in_data and in_step_data:
        if '}}' in line:
            in_step_data = False
        continue
    elif '};' in line and in_data:
        in_data = False
        new_content_lines.append(line)
    else:
        new_content_lines.append(line)

new_content = '\n'.join(new_content_lines)

# Write output
with open(output_file, 'w', encoding='utf-8') as f:
    f.write(new_content)

print(f"\n✅ Fixed {fix_count} steps")
print(f"📁 Updated: {output_file}")
print("\n✨ Rule Applied: D10 CH15 ON → D10 CH16 ikut ON (combo bareng)")
