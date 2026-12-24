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

# Extract all decoder value pairs
decoder_pattern = re.compile(r'\{(0x[0-9A-Fa-f]+),\s*(0x[0-9A-Fa-f]+)\}')
all_decoders = decoder_pattern.findall(array_content)

# Group into steps (11 decoders per step)
steps = []
for i in range(0, len(all_decoders), 11):
    step_decoders = all_decoders[i:i+11]
    if len(step_decoders) == 11:
        steps.append(list(step_decoders))

print(f"Total steps: {len(steps)}")
print()

def check_bit(value, bit_num):
    """Check if a specific bit is ON"""
    return (value & (1 << bit_num)) != 0

def set_bit(value, bit_num):
    """Set a specific bit to ON"""
    return value | (1 << bit_num)

fixes_applied = 0

# Fix effect combos in each step
for step_num in range(len(steps)):
    # Convert to int for checking
    d9_val = int(steps[step_num][8][0], 16)   # D9
    d10_val = int(steps[step_num][9][0], 16)  # D10
    
    original_d9 = d9_val
    original_d10 = d10_val
    
    # === FIX 1: HIGH JET TENGAH (C10, C13, C16 D9) ===
    c10_d9 = check_bit(d9_val, 9)
    c13_d9 = check_bit(d9_val, 12)
    c16_d9 = check_bit(d9_val, 15)
    
    if c10_d9 or c13_d9 or c16_d9:
        # At least one is ON, turn all ON
        if not c10_d9:
            d9_val = set_bit(d9_val, 9)
            fixes_applied += 1
        if not c13_d9:
            d9_val = set_bit(d9_val, 12)
            fixes_applied += 1
        if not c16_d9:
            d9_val = set_bit(d9_val, 15)
            fixes_applied += 1
        
        if d9_val != original_d9:
            print(f"Step {step_num + 1}: HIGH JET TENGAH - D9 {hex(original_d9)} → {hex(d9_val)}")
    
    # === FIX 2: FLOWER (C1, C2 D9) ===
    c1_d9 = check_bit(d9_val, 0)
    c2_d9 = check_bit(d9_val, 1)
    
    if c1_d9 or c2_d9:
        if not c1_d9:
            d9_val = set_bit(d9_val, 0)
            fixes_applied += 1
        if not c2_d9:
            d9_val = set_bit(d9_val, 1)
            fixes_applied += 1
        
        if d9_val != original_d9 and original_d9 == int(steps[step_num][8][0], 16):
            print(f"Step {step_num + 1}: FLOWER - D9 {hex(int(steps[step_num][8][0], 16))} → {hex(d9_val)}")
    
    # === FIX 3: SWING (C15, C16 D10) ===
    c15_d10 = check_bit(d10_val, 14)
    c16_d10 = check_bit(d10_val, 15)
    
    if c15_d10 or c16_d10:
        if not c15_d10:
            d10_val = set_bit(d10_val, 14)
            fixes_applied += 1
        if not c16_d10:
            d10_val = set_bit(d10_val, 15)
            fixes_applied += 1
        
        if d10_val != original_d10:
            print(f"Step {step_num + 1}: SWING - D10 {hex(original_d10)} → {hex(d10_val)}")
    
    # === FIX 4: JARI COMBO (C9 D9 + C1 D10) ===
    c9_d9 = check_bit(d9_val, 8)
    c1_d10 = check_bit(d10_val, 0)
    
    if c9_d9 or c1_d10:
        if not c9_d9:
            d9_val = set_bit(d9_val, 8)
            fixes_applied += 1
            if d9_val != int(steps[step_num][8][0], 16):
                print(f"Step {step_num + 1}: JARI - D9 {hex(int(steps[step_num][8][0], 16))} → {hex(d9_val)}")
        if not c1_d10:
            d10_val = set_bit(d10_val, 0)
            fixes_applied += 1
            if d10_val != original_d10:
                print(f"Step {step_num + 1}: JARI - D10 {hex(original_d10)} → {hex(d10_val)}")
    
    # Update the step data
    if d9_val != original_d9:
        steps[step_num][8] = (hex(d9_val), steps[step_num][8][1])
    if d10_val != original_d10:
        steps[step_num][9] = (hex(d10_val), steps[step_num][9][1])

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

# Replace the array content
new_content = original_content[:array_start] + "\n" + new_array_content + "\n" + original_content[array_end:]

# Write the fixed file
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show4_data.h', 'w', encoding='utf-8') as f:
    f.write(new_content)

# Calculate new MD5
new_md5 = hashlib.md5(new_content.encode()).hexdigest().upper()

print("=" * 80)
print("SHOW 4 EFFECT COMBOS FIXED!")
print("=" * 80)
print(f"Original MD5: {original_md5}")
print(f"New MD5:      {new_md5}")
print(f"Total fixes:  {fixes_applied}")
print()
print("Rules applied:")
print("  ✓ HIGH JET TENGAH: C10, C13, C16 D9 always together")
print("  ✓ FLOWER: C1, C2 D9 always together")
print("  ✓ SWING: C15, C16 D10 always together")
print("  ✓ JARI: C9 D9 + C1 D10 always together (kiri+kanan)")
print("=" * 80)
