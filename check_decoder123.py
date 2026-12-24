#!/usr/bin/env python3
"""
Check Decoder 1, 2, 3 untuk memastikan rule:
- Jika D1/D2/D3 ada yang nyala → harus semua 16 channel ON
"""

import re

def check_show(show_num):
    filename = f'standalone_11DECODER_16CH/show{show_num}_data.h'
    
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Parse steps
    steps = []
    for match in re.finditer(r'\{(\d+),\s*\{([^}]+)\}\}', content):
        time_ms = int(match.group(1))
        channels = [int(x.strip()) for x in match.group(2).split(',')]
        steps.append({'time': time_ms, 'channels': channels})
    
    print(f"\n{'='*60}")
    print(f"SHOW {show_num}: Checking Decoder 1, 2, 3")
    print(f"{'='*60}")
    
    violations = []
    
    for i, step in enumerate(steps):
        # D1 = channels[0:16]
        # D2 = channels[16:32]
        # D3 = channels[32:48]
        
        d1 = step['channels'][0:16]
        d2 = step['channels'][16:32]
        d3 = step['channels'][32:48]
        
        # Check D1
        d1_active = any(c > 0 for c in d1)
        if d1_active:
            d1_all_on = all(c == 255 for c in d1)
            if not d1_all_on:
                violations.append({
                    'step': i,
                    'time': step['time'],
                    'decoder': 'D1',
                    'channels_on': sum(1 for c in d1 if c > 0),
                    'pattern': [c for c in d1]
                })
        
        # Check D2
        d2_active = any(c > 0 for c in d2)
        if d2_active:
            d2_all_on = all(c == 255 for c in d2)
            if not d2_all_on:
                violations.append({
                    'step': i,
                    'time': step['time'],
                    'decoder': 'D2',
                    'channels_on': sum(1 for c in d2 if c > 0),
                    'pattern': [c for c in d2]
                })
        
        # Check D3
        d3_active = any(c > 0 for c in d3)
        if d3_active:
            d3_all_on = all(c == 255 for c in d3)
            if not d3_all_on:
                violations.append({
                    'step': i,
                    'time': step['time'],
                    'decoder': 'D3',
                    'channels_on': sum(1 for c in d3 if c > 0),
                    'pattern': [c for c in d3]
                })
    
    if violations:
        print(f"\n❌ Found {len(violations)} VIOLATIONS!")
        print("\nRule: D1/D2/D3 must have ALL 16 channels ON when active\n")
        
        for v in violations[:10]:  # Show first 10
            print(f"Step {v['step']} @ {v['time']}ms ({v['time']/1000:.1f}s):")
            print(f"  {v['decoder']}: {v['channels_on']}/16 channels ON (VIOLATION!)")
            print(f"  Pattern: {v['pattern'][:8]}...")
            print()
        
        if len(violations) > 10:
            print(f"... and {len(violations) - 10} more violations\n")
    else:
        print("\n✅ NO VIOLATIONS!")
        print("All D1/D2/D3 activations have full 16 channels ON")
    
    return violations

# Check both shows
violations_show2 = check_show(2)
violations_show3 = check_show(3)

print(f"\n{'='*60}")
print("SUMMARY")
print(f"{'='*60}")
print(f"Show 2: {len(violations_show2)} violations")
print(f"Show 3: {len(violations_show3)} violations")

if violations_show2 or violations_show3:
    print("\n⚠️  NEEDS FIX: D1/D2/D3 rule not enforced!")
else:
    print("\n✅ ALL OK: D1/D2/D3 rule properly enforced!")
