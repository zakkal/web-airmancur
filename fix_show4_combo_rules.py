import re
import hashlib

# Read show4_data.h
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show4_data.h', 'r', encoding='utf-8') as f:
    original_content = f.read()

# Calculate original MD5
original_md5 = hashlib.md5(original_content.encode()).hexdigest().upper()
print(f"Original MD5: {original_md5}")
print()

# Extract show4Data array
array_match = re.search(r'const uint16_t show4Data\[44\]\[11\]\[2\]\s*=\s*\{(.*)\};', original_content, re.DOTALL)
if not array_match:
    print("ERROR: Cannot find show4Data array")
    exit(1)

array_start = array_match.start(1)
array_end = array_match.end(1)
array_content = array_match.group(1)

# Extract all decoder value pairs: {0xXXXX, 0xYYYY}
decoder_pattern = re.compile(r'\{(0x[0-9A-Fa-f]+),\s*(0x[0-9A-Fa-f]+)\}')
all_decoders = decoder_pattern.findall(array_content)

# Group into steps (11 decoders per step)
steps = []
for i in range(0, len(all_decoders), 11):
    step_decoders = all_decoders[i:i+11]
    if len(step_decoders) == 11:
        steps.append(step_decoders)

print(f"Total steps: {len(steps)}")
print()

fixes_applied = 0

# Fix violations in each step
for step_num, step_data in enumerate(steps):
    # Extract first uint16_t of each decoder
    d1 = int(step_data[0][0], 16)
    d2 = int(step_data[1][0], 16)
    d3 = int(step_data[2][0], 16)
    d9 = int(step_data[8][0], 16)
    d10 = int(step_data[9][0], 16)
    
    # Check D1/D2/D3 combo rule
    d1_active = d1 != 0x0000
    d2_active = d2 != 0x0000
    d3_active = d3 != 0x0000
    
    if d1_active or d2_active or d3_active:
        # Rule 1: All three must be active together
        if not (d1_active and d2_active and d3_active):
            # Fix: Activate all three with 0xFFFF
            steps[step_num][0] = ('0xFFFF', steps[step_num][0][1])
            steps[step_num][1] = ('0xFFFF', steps[step_num][1][1])
            steps[step_num][2] = ('0xFFFF', steps[step_num][2][1])
            fixes_applied += 3
            print(f"Step {step_num + 1}: Fixed D1/D2/D3 combo - set all to 0xFFFF")
            # Update values for next check
            d1 = 0xFFFF
            d2 = 0xFFFF
            d3 = 0xFFFF
        
        # Rule 2: When active, all channels must be 255 (0xFFFF)
        if d1 != 0xFFFF:
            steps[step_num][0] = ('0xFFFF', steps[step_num][0][1])
            fixes_applied += 1
            print(f"Step {step_num + 1}: Fixed D1 to 0xFFFF")
        if d2 != 0xFFFF:
            steps[step_num][1] = ('0xFFFF', steps[step_num][1][1])
            fixes_applied += 1
            print(f"Step {step_num + 1}: Fixed D2 to 0xFFFF")
        if d3 != 0xFFFF:
            steps[step_num][2] = ('0xFFFF', steps[step_num][2][1])
            fixes_applied += 1
            print(f"Step {step_num + 1}: Fixed D3 to 0xFFFF")
    
    # Check D9 CH1 → D10 CH1 rule
    d9_ch1 = (d9 & 0x0001) != 0
    d10_ch1 = (d10 & 0x0001) != 0
    
    if d9_ch1 and not d10_ch1:
        # Fix: Turn on D10 CH1 by setting bit 0
        d10_new = d10 | 0x0001
        steps[step_num][9] = (hex(d10_new), steps[step_num][9][1])
        fixes_applied += 1
        print(f"Step {step_num + 1}: Fixed D9 CH1 → D10 CH1 (D10 was {hex(d10)}, now {hex(d10_new)})")

print()
print(f"Total fixes applied: {fixes_applied}")
print()

# Reconstruct the array content
new_array_lines = []
for step_num, step_data in enumerate(steps):
    new_array_lines.append(f"    // Step {step_num}: (from original comments)")
    new_array_lines.append("    {")
    for dec_num, (val1, val2) in enumerate(step_data):
        decoder_name = f"D{dec_num + 1}"
        comment = ""
        if dec_num == 10:  # Last decoder
            new_array_lines.append(f"        {{{val1}, {val2}}}  // {decoder_name}")
        else:
            new_array_lines.append(f"        {{{val1}, {val2}}}, // {decoder_name}")
    
    if step_num == len(steps) - 1:  # Last step
        new_array_lines.append("    }")
    else:
        new_array_lines.append("    },")
    new_array_lines.append("")

new_array_content = "\n".join(new_array_lines)

# Replace the array content in the original file
new_content = original_content[:array_start] + "\n" + new_array_content + "\n" + original_content[array_end:]

# Write the fixed file
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show4_data.h', 'w', encoding='utf-8') as f:
    f.write(new_content)

# Calculate new MD5
new_md5 = hashlib.md5(new_content.encode()).hexdigest().upper()

print("=" * 80)
print("SHOW 4 FIXED!")
print("=" * 80)
print(f"Original MD5: {original_md5}")
print(f"New MD5:      {new_md5}")
print(f"Total fixes:  {fixes_applied}")
print()
print("Rules applied:")
print("  ✓ D1/D2/D3 must be active together")
print("  ✓ D1/D2/D3 when active → all 16 channels = 255 (0xFFFF)")
print("  ✓ D9 CH1 ON → D10 CH1 must be ON")
print("=" * 80)
