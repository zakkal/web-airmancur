#!/usr/bin/env python3
"""
Update Show 3 Choreography - ROBUST VERSION
Rules:
1. D1, D2, D3: Kalau ada channel nyala → FULL 16 channels (0xFFFF, 0x0000)
2. D1/D2/D3 ada yang nyala → D8 otomatis FULL 16 channels (0xFFFF, 0x0000)
3. D9 CH1 ON → D10 CH1+CH15+CH16 harus ON (force 0xC001)
"""

input_file = r"c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h"
output_file = r"c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h"

print("🔄 Processing Show 3 choreography...")

with open(input_file, 'r', encoding='utf-8') as f:
    content = f.read()

# Parse all steps
import re

# Find all ShowStep entries
pattern = r'\{(\d+),\s*\{([^}]+)\}\}'
steps = []

for match in re.finditer(pattern, content):
    timestamp = int(match.group(1))
    channels_str = match.group(2)
    channels = [int(x.strip()) for x in channels_str.split(',')]
    steps.append((timestamp, channels, match.start(), match.end()))

print(f"📊 Found {len(steps)} steps")

# Process each step
modified_steps = []
stats = {'d1_full': 0, 'd2_full': 0, 'd3_full': 0, 'd8_auto': 0, 'd10_trigger': 0}

for timestamp, channels, start_pos, end_pos in steps:
    # Convert 176 bytes to 11 decoders x 16 channels
    # Each decoder: 2 bytes (16 channels in hex)
    decoders = []
    for dec_idx in range(11):
        byte_offset = dec_idx * 16
        # Read 16 channels (convert to hex value)
        ch16 = 0
        for ch in range(16):
            if channels[byte_offset + ch] == 255:
                ch16 |= (1 << ch)
        decoders.append(ch16)
    
    # Rule 1: D1, D2, D3 → FULL ON kalau ada yang nyala
    d123_active = False
    
    if decoders[0] != 0:  # D1 (index 0)
        decoders[0] = 0xFFFF
        stats['d1_full'] += 1
        d123_active = True
    
    if decoders[1] != 0:  # D2 (index 1)
        decoders[1] = 0xFFFF
        stats['d2_full'] += 1
        d123_active = True
    
    if decoders[2] != 0:  # D3 (index 2)
        decoders[2] = 0xFFFF
        stats['d3_full'] += 1
        d123_active = True
    
    # Rule 2: D8 auto ON kalau D123 ada yang nyala
    if d123_active:
        decoders[7] = 0xFFFF  # D8 (index 7)
        stats['d8_auto'] += 1
    
    # Rule 3: D9 CH1 → D10 CH1+15+16
    d9_ch1 = (decoders[8] & 0x0001) != 0  # D9 (index 8) CH1
    if d9_ch1:
        decoders[9] |= 0xC001  # D10 (index 9) force CH1+15+16 (bits 0, 14, 15)
        stats['d10_trigger'] += 1
    
    # Convert back to 176 bytes
    new_channels = []
    for dec_idx, dec_val in enumerate(decoders):
        for ch in range(16):
            if dec_val & (1 << ch):
                new_channels.append(255)
            else:
                new_channels.append(0)
    
    # Format output
    channels_str = ','.join(str(x) for x in new_channels)
    modified_steps.append((timestamp, channels_str, start_pos, end_pos))

# Replace in content
new_content = content
offset = 0

for timestamp, channels_str, start_pos, end_pos in modified_steps:
    old_text = new_content[start_pos + offset:end_pos + offset]
    new_text = f'{{{timestamp}, {{{channels_str}}}}}'
    
    new_content = new_content[:start_pos + offset] + new_text + new_content[end_pos + offset:]
    offset += len(new_text) - len(old_text)

# Write output
with open(output_file, 'w', encoding='utf-8') as f:
    f.write(new_content)

print(f"✅ Updated {output_file}")
print("\n📈 Statistics:")
print(f"  D1 FULL ON: {stats['d1_full']} steps")
print(f"  D2 FULL ON: {stats['d2_full']} steps")
print(f"  D3 FULL ON: {stats['d3_full']} steps")
print(f"  D8 auto triggered: {stats['d8_auto']} steps")
print(f"  D10 triggered by D9 CH1: {stats['d10_trigger']} steps")
print("\n✨ Done!")
