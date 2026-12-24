#!/usr/bin/env python3
"""Verify Show 1 updates"""

import re

# Read show1_data.h
with open('standalone_11DECODER_16CH/show1_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract step count and duration
step_count_match = re.search(r'show1StepCount = (\d+)', content)
duration_match = re.search(r'show1Duration = (\d+)', content)

step_count = int(step_count_match.group(1))
duration = int(duration_match.group(1))

print("="*60)
print("SHOW 1 VERIFICATION")
print("="*60)
print(f"\nTotal steps: {step_count}")
print(f"Duration: {duration}s ({duration//60}:{duration%60:02d})")

# Extract all steps
steps = []
step_pattern = r'\{(\d+),\s*\{([^}]+)\}\}'
for match in re.finditer(step_pattern, content):
    time_ms = int(match.group(1))
    channels_str = match.group(2)
    channels = [int(x.strip()) for x in channels_str.split(',')]
    steps.append({'time': time_ms, 'channels': channels})

print(f"\nFound {len(steps)} steps in data")

# Show timeline
print("\n" + "="*60)
print("TIMELINE (Last 5 steps)")
print("="*60)

for step in steps[-5:]:
    time_s = step['time'] / 1000
    minutes = int(time_s // 60)
    seconds = int(time_s % 60)
    
    # Count active channels
    active = sum(1 for c in step['channels'] if c > 0)
    
    print(f"\n{minutes:02d}:{seconds:02d} ({step['time']}ms) - {active} channels active")
    
    # Check for specific patterns
    if step['time'] == 98000:
        print("  → FULL BLAST check:")
        # Check D1,D2,D3,D4,D5,D6,D8
        d1_full = all(step['channels'][i] == 255 for i in range(16))
        d2_full = all(step['channels'][i] == 255 for i in range(16, 32))
        d3_full = all(step['channels'][i] == 255 for i in range(32, 48))
        d4_full = all(step['channels'][i] == 255 for i in range(48, 64))
        d5_full = all(step['channels'][i] == 255 for i in range(64, 80))
        d6_full = all(step['channels'][i] == 255 for i in range(80, 96))
        d8_full = all(step['channels'][i] == 255 for i in range(112, 128))
        
        print(f"    D1: {'✅' if d1_full else '❌'}")
        print(f"    D2: {'✅' if d2_full else '❌'}")
        print(f"    D3: {'✅' if d3_full else '❌'}")
        print(f"    D4: {'✅' if d4_full else '❌'}")
        print(f"    D5: {'✅' if d5_full else '❌'}")
        print(f"    D6: {'✅' if d6_full else '❌'}")
        print(f"    D8: {'✅' if d8_full else '❌'}")
    
    elif step['time'] == 109000:
        print("  → SWING check (CH15,CH16):")
        # Check CH15,CH16 for various decoders
        active_ch15_16 = []
        for d in range(11):
            ch15_idx = d * 16 + 14
            ch16_idx = d * 16 + 15
            if ch15_idx < 176 and ch16_idx < 176:
                if step['channels'][ch15_idx] > 0 or step['channels'][ch16_idx] > 0:
                    active_ch15_16.append(f"D{d+1}")
        print(f"    Active decoders: {', '.join(active_ch15_16)}")
    
    elif step['time'] == 179000:
        all_off = all(c == 0 for c in step['channels'])
        print(f"  → Final OFF: {'✅' if all_off else '❌'}")

print("\n" + "="*60)
print("VERIFICATION SUMMARY")
print("="*60)

checks = []
checks.append(("Step count", step_count == 27, f"{step_count} (expected 27)"))
checks.append(("Duration", duration == 179, f"{duration}s (expected 179s = 2:59)"))
checks.append(("Full blast @ 98s", any(s['time'] == 98000 for s in steps), "Found" if any(s['time'] == 98000 for s in steps) else "Missing"))
checks.append(("SWING @ 109s", any(s['time'] == 109000 for s in steps), "Found" if any(s['time'] == 109000 for s in steps) else "Missing"))
checks.append(("Final OFF @ 179s", any(s['time'] == 179000 for s in steps), "Found" if any(s['time'] == 179000 for s in steps) else "Missing"))

for check_name, passed, detail in checks:
    status = "✅" if passed else "❌"
    print(f"{status} {check_name}: {detail}")

all_passed = all(c[1] for c in checks)
print("\n" + "="*60)
if all_passed:
    print("✅ ALL CHECKS PASSED - SHOW 1 READY!")
else:
    print("❌ SOME CHECKS FAILED")
print("="*60)
