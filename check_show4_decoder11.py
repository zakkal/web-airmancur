#!/usr/bin/env python3
"""
Check Show 4 untuk Decoder 11 activity
D11 = channels 160-175 (decoder index 10)
"""

import re

filename = 'standalone_11DECODER_16CH/show4_data.h'

with open(filename, 'r', encoding='utf-8') as f:
    content = f.read()

print("="*60)
print("SHOW 4: Checking Decoder 11")
print("="*60)
print("D11 = channels 160-175 (last 16 channels)")
print()

# Check if it's using old format (timestamps + data arrays)
if 'show4Timestamps' in content and 'show4Data' in content:
    print("⚠️  Show 4 uses OLD format (timestamps + uint16_t data)")
    print("Need to check show4Data array for D11 activity")
    print()
    
    # Parse timestamps
    timestamps_match = re.search(r'const unsigned long show4Timestamps\[(\d+)\] = \{([^}]+)\}', content, re.DOTALL)
    if timestamps_match:
        count = int(timestamps_match.group(1))
        print(f"Found {count} timestamps")
    
    # Parse data array
    data_match = re.search(r'const uint16_t show4Data\[(\d+)\]\[11\]\[2\] PROGMEM = \{', content)
    if data_match:
        print("Found uint16_t data array [steps][11 decoders][2 uint16_t]")
        print()
        print("Format: D11 = data[step][10][0-1] (decoder index 10)")
        print("Each decoder has 2 uint16_t values for 16 channels")
        
        # Try to find D11 activity by looking for non-zero values in decoder 10
        # Pattern: {..., {decoder10_part1, decoder10_part2}}
        decoder_patterns = re.findall(r'\{[^}]+\}', content)
        
        d11_active_steps = 0
        for i, pattern in enumerate(decoder_patterns):
            # Check if this contains data for all 11 decoders
            if pattern.count('{') >= 11:
                # Try to extract decoder 10 (D11) values
                parts = re.findall(r'\{(0x[0-9A-Fa-f]+),\s*(0x[0-9A-Fa-f]+)\}', pattern)
                if len(parts) >= 11:
                    d11_values = parts[10]  # Decoder 11 (index 10)
                    val1 = int(d11_values[0], 16)
                    val2 = int(d11_values[1], 16)
                    
                    if val1 != 0 or val2 != 0:
                        d11_active_steps += 1
                        if d11_active_steps <= 5:  # Show first 5
                            print(f"Step {i}: D11 active ({d11_values[0]}, {d11_values[1]})")
        
        print()
        print(f"Total steps with D11 active: {d11_active_steps}")
        
else:
    # New format: ShowStep with byte channels[176]
    print("✓ Show 4 uses NEW format (ShowStep with byte channels[176])")
    print()
    
    # Parse steps
    steps_with_d11 = []
    step_num = 0
    
    for match in re.finditer(r'\{(\d+),\s*\{([^}]+)\}\}', content):
        time_ms = int(match.group(1))
        channels_str = match.group(2)
        channels = [int(x.strip()) for x in channels_str.split(',')]
        
        if len(channels) >= 176:
            # D11 = channels[160:176]
            d11 = channels[160:176]
            d11_active = any(c > 0 for c in d11)
            
            if d11_active:
                d11_on_count = sum(1 for c in d11 if c > 0)
                steps_with_d11.append({
                    'step': step_num,
                    'time': time_ms,
                    'channels_on': d11_on_count,
                    'pattern': d11
                })
        
        step_num += 1
    
    if steps_with_d11:
        print(f"✓ Found {len(steps_with_d11)} steps with D11 active\n")
        print("First 5 D11 activations:")
        for s in steps_with_d11[:5]:
            print(f"  Step {s['step']} @ {s['time']}ms ({s['time']/1000:.1f}s): {s['channels_on']}/16 channels ON")
            print(f"    Pattern: {s['pattern'][:8]}...")
        
        if len(steps_with_d11) > 5:
            print(f"\n  ... and {len(steps_with_d11) - 5} more steps")
    else:
        print("✗ NO D11 activity found in Show 4")

print("\n" + "="*60)
