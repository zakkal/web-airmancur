import re

# Read show4_data.h
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show4_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract show4Data array
array_match = re.search(r'const uint16_t show4Data\[44\]\[11\]\[2\]\s*=\s*\{(.*)\};', content, re.DOTALL)
if not array_match:
    print("ERROR: Cannot find show4Data array")
    exit(1)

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

# Define effect combos based on the image
# Effect combos that must be ON together (all or nothing)

def check_bit(value, bit_num):
    """Check if a specific bit is ON in a 16-bit value"""
    return (value & (1 << bit_num)) != 0

violations = []

for step_num, step_data in enumerate(steps, start=1):
    # Convert hex strings to integers
    d9_val = int(step_data[8][0], 16)   # D9 (index 8)
    d10_val = int(step_data[9][0], 16)  # D10 (index 9)
    d8_val = int(step_data[7][0], 16)   # D8 (index 7)
    
    # === COMBO 1: HIGH JET TENGAH (C10, C13, C16 D9) ===
    # Bit numbering: C1=bit0, C2=bit1, ..., C10=bit9, C13=bit12, C16=bit15
    c10_d9 = check_bit(d9_val, 9)   # C10 = bit 9
    c13_d9 = check_bit(d9_val, 12)  # C13 = bit 12
    c16_d9 = check_bit(d9_val, 15)  # C16 = bit 15
    
    if c10_d9 or c13_d9 or c16_d9:
        # At least one is ON, all must be ON
        if not (c10_d9 and c13_d9 and c16_d9):
            violations.append({
                'step': step_num,
                'type': 'HIGH JET TENGAH',
                'detail': f'C10={c10_d9}, C13={c13_d9}, C16={c16_d9} D9 - should all be ON together',
                'd9': hex(d9_val)
            })
    
    # === COMBO 2: FLOWER (C1, C2 D9) ===
    c1_d9 = check_bit(d9_val, 0)   # C1 = bit 0
    c2_d9 = check_bit(d9_val, 1)   # C2 = bit 1
    
    if c1_d9 or c2_d9:
        if not (c1_d9 and c2_d9):
            violations.append({
                'step': step_num,
                'type': 'FLOWER',
                'detail': f'C1={c1_d9}, C2={c2_d9} D9 - should both be ON together',
                'd9': hex(d9_val)
            })
    
    # === COMBO 3: SWING (C15, C16 D10) - must be ON together ===
    c15_d10 = check_bit(d10_val, 14)  # C15 = bit 14
    c16_d10 = check_bit(d10_val, 15)  # C16 = bit 15
    
    if c15_d10 or c16_d10:
        if not (c15_d10 and c16_d10):
            violations.append({
                'step': step_num,
                'type': 'SWING',
                'detail': f'C15={c15_d10}, C16={c16_d10} D10 - should both be ON together',
                'd10': hex(d10_val)
            })
    
    # Note: We can't check all 4 swing boxes without knowing which decoders they're on
    # The image shows 4 swing boxes but only specifies C15, C16 D10
    
    # === COMBO 4: JARI KIRI+KANAN (C9 D9 + C1 D10) - must be ON together ===
    c9_d9 = check_bit(d9_val, 8)   # C9 = bit 8
    c1_d10 = check_bit(d10_val, 0)  # C1 = bit 0
    
    if c9_d9 or c1_d10:
        if not (c9_d9 and c1_d10):
            violations.append({
                'step': step_num,
                'type': 'JARI COMBO',
                'detail': f'C9 D9={c9_d9}, C1 D10={c1_d10} - should both be ON together (kiri+kanan)',
                'd9': hex(d9_val),
                'd10': hex(d10_val)
            })

# Print results
print("=" * 80)
print("SHOW 4 EFFECT COMBO RULES CHECK")
print("=" * 80)
print()

if not violations:
    print("✅ NO VIOLATIONS FOUND!")
    print("All effect combos are correct:")
    print("  - HIGH JET TENGAH: C10, C13, C16 D9 always together")
    print("  - FLOWER: C1, C2 D9 always together")
    print("  - SWING: C15, C16 D10 always together")
    print("  - JARI: C9 D9 + C1 D10 always together (kiri+kanan)")
else:
    print(f"❌ FOUND {len(violations)} VIOLATIONS:")
    print()
    
    # Group by type
    high_jet_violations = [v for v in violations if v['type'] == 'HIGH JET TENGAH']
    flower_violations = [v for v in violations if v['type'] == 'FLOWER']
    swing_violations = [v for v in violations if v['type'] == 'SWING']
    jari_violations = [v for v in violations if v['type'] == 'JARI COMBO']
    
    if high_jet_violations:
        print(f"\n🔴 HIGH JET TENGAH VIOLATIONS ({len(high_jet_violations)}):")
        for v in high_jet_violations:
            print(f"  Step {v['step']}: {v['detail']} (D9={v['d9']})")
    
    if flower_violations:
        print(f"\n🔴 FLOWER VIOLATIONS ({len(flower_violations)}):")
        for v in flower_violations:
            print(f"  Step {v['step']}: {v['detail']} (D9={v['d9']})")
    
    if swing_violations:
        print(f"\n🔴 SWING VIOLATIONS ({len(swing_violations)}):")
        for v in swing_violations:
            print(f"  Step {v['step']}: {v['detail']} (D10={v['d10']})")
    
    if jari_violations:
        print(f"\n🔴 JARI COMBO VIOLATIONS ({len(jari_violations)}):")
        for v in jari_violations:
            print(f"  Step {v['step']}: {v['detail']} (D9={v['d9']}, D10={v['d10']})")

print()
print("=" * 80)
