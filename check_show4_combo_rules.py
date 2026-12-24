import re

# Read show4_data.h
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show4_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract show4Data array
# Find the array declaration and extract content between outermost braces
array_match = re.search(r'const uint16_t show4Data\[44\]\[11\]\[2\]\s*=\s*\{(.*)\};', content, re.DOTALL)
if not array_match:
    print("ERROR: Cannot find show4Data array")
    exit(1)

array_content = array_match.group(1)

# Extract all decoder value pairs: {0xXXXX, 0xYYYY}
decoder_pattern = re.compile(r'\{(0x[0-9A-Fa-f]+),\s*(0x[0-9A-Fa-f]+)\}')
all_decoders = decoder_pattern.findall(array_content)

if len(all_decoders) == 0:
    print("ERROR: Cannot parse decoder values")
    exit(1)

# Group into steps (11 decoders per step)
steps = []
for i in range(0, len(all_decoders), 11):
    step_decoders = all_decoders[i:i+11]
    if len(step_decoders) == 11:
        steps.append(step_decoders)

print(f"Total steps found: {len(steps)}")
print()

violations = []

# Process each step
for step_num, step_data in enumerate(steps, start=1):
    # Extract first uint16_t of each decoder (second uint16_t is for extended channels if needed)
    d1 = int(step_data[0][0], 16)
    d2 = int(step_data[1][0], 16)
    d3 = int(step_data[2][0], 16)
    d9 = int(step_data[8][0], 16)
    d10 = int(step_data[9][0], 16)
    
    # Check D1/D2/D3 combo rule
    # If any of D1, D2, D3 is active (not 0x0000), all three should be active
    d1_active = d1 != 0x0000
    d2_active = d2 != 0x0000
    d3_active = d3 != 0x0000
    
    if d1_active or d2_active or d3_active:
        # At least one is active, check if all are active
        if not (d1_active and d2_active and d3_active):
            violations.append({
                'step': step_num,
                'type': 'D1/D2/D3 COMBO',
                'detail': f'D1={hex(d1)} D2={hex(d2)} D3={hex(d3)} - Should all be active together',
                'd1': d1,
                'd2': d2,
                'd3': d3
            })
        
        # Check if all channels = 255 (0xFFFF for 16-bit encoding)
        # In old format, 0xFFFF means all 16 channels ON at 255
        if d1_active and d1 != 0xFFFF:
            violations.append({
                'step': step_num,
                'type': 'D1 NOT FULL',
                'detail': f'D1={hex(d1)} - Should be 0xFFFF (all 16 channels = 255)',
                'd1': d1
            })
        if d2_active and d2 != 0xFFFF:
            violations.append({
                'step': step_num,
                'type': 'D2 NOT FULL',
                'detail': f'D2={hex(d2)} - Should be 0xFFFF (all 16 channels = 255)',
                'd2': d2
            })
        if d3_active and d3 != 0xFFFF:
            violations.append({
                'step': step_num,
                'type': 'D3 NOT FULL',
                'detail': f'D3={hex(d3)} - Should be 0xFFFF (all 16 channels = 255)',
                'd3': d3
            })
    
    # Check D9 CH1 → D10 CH1 rule
    # In old format, bit 0 = CH1, bit 1 = CH2, etc.
    d9_ch1 = (d9 & 0x0001) != 0  # Check bit 0
    d10_ch1 = (d10 & 0x0001) != 0  # Check bit 0
    
    if d9_ch1 and not d10_ch1:
        violations.append({
            'step': step_num,
            'type': 'D9 CH1 → D10 CH1',
            'detail': f'D9={hex(d9)} (CH1=ON) but D10={hex(d10)} (CH1=OFF) - D10 CH1 should be ON',
            'd9': d9,
            'd10': d10
        })

# Print results
print("=" * 80)
print("SHOW 4 COMBO RULES CHECK")
print("=" * 80)
print()

if not violations:
    print("✅ NO VIOLATIONS FOUND!")
    print("All combo rules are correct:")
    print("  - D1/D2/D3 always active together with all channels = 255")
    print("  - D9 CH1 triggers D10 CH1")
else:
    print(f"❌ FOUND {len(violations)} VIOLATIONS:")
    print()
    
    # Group by type
    combo_violations = [v for v in violations if v['type'] == 'D1/D2/D3 COMBO']
    d1_full_violations = [v for v in violations if v['type'] == 'D1 NOT FULL']
    d2_full_violations = [v for v in violations if v['type'] == 'D2 NOT FULL']
    d3_full_violations = [v for v in violations if v['type'] == 'D3 NOT FULL']
    d9_d10_violations = [v for v in violations if v['type'] == 'D9 CH1 → D10 CH1']
    
    if combo_violations:
        print(f"\n🔴 D1/D2/D3 COMBO VIOLATIONS ({len(combo_violations)}):")
        for v in combo_violations[:5]:  # Show first 5
            print(f"  Step {v['step']}: {v['detail']}")
        if len(combo_violations) > 5:
            print(f"  ... and {len(combo_violations) - 5} more")
    
    if d1_full_violations:
        print(f"\n🔴 D1 NOT FULL VIOLATIONS ({len(d1_full_violations)}):")
        for v in d1_full_violations[:5]:
            print(f"  Step {v['step']}: {v['detail']}")
        if len(d1_full_violations) > 5:
            print(f"  ... and {len(d1_full_violations) - 5} more")
    
    if d2_full_violations:
        print(f"\n🔴 D2 NOT FULL VIOLATIONS ({len(d2_full_violations)}):")
        for v in d2_full_violations[:5]:
            print(f"  Step {v['step']}: {v['detail']}")
        if len(d2_full_violations) > 5:
            print(f"  ... and {len(d2_full_violations) - 5} more")
    
    if d3_full_violations:
        print(f"\n🔴 D3 NOT FULL VIOLATIONS ({len(d3_full_violations)}):")
        for v in d3_full_violations[:5]:
            print(f"  Step {v['step']}: {v['detail']}")
        if len(d3_full_violations) > 5:
            print(f"  ... and {len(d3_full_violations) - 5} more")
    
    if d9_d10_violations:
        print(f"\n🔴 D9 CH1 → D10 CH1 VIOLATIONS ({len(d9_d10_violations)}):")
        for v in d9_d10_violations[:5]:
            print(f"  Step {v['step']}: {v['detail']}")
        if len(d9_d10_violations) > 5:
            print(f"  ... and {len(d9_d10_violations) - 5} more")

print()
print("=" * 80)
