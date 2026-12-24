#!/usr/bin/env python3
"""Check Show 1 timeline detail from 1:49 onwards"""

import re

# Read show1_data.h
with open('standalone_11DECODER_16CH/show1_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract all steps
steps = []
step_pattern = r'\{(\d+),\s*\{([^}]+)\}\}'
for match in re.finditer(step_pattern, content):
    time_ms = int(match.group(1))
    channels_str = match.group(2)
    channels = [int(x.strip()) for x in channels_str.split(',')]
    steps.append({'time': time_ms, 'channels': channels})

print("="*70)
print("SHOW 1 TIMELINE - FROM 1:49 (109s) TO END")
print("="*70)

# Find steps from 109s onwards
steps_from_109 = [s for s in steps if s['time'] >= 109000]

print(f"\nTotal steps from 1:49: {len(steps_from_109)}")
print()

for idx, step in enumerate(steps_from_109, 1):
    time_s = step['time'] / 1000
    minutes = int(time_s // 60)
    seconds = int(time_s % 60)
    
    # Count active channels
    active = sum(1 for c in step['channels'] if c > 0)
    
    print(f"Step {idx}: {minutes:02d}:{seconds:02d} ({step['time']}ms)")
    print(f"  Active channels: {active}")
    
    # Identify what's ON
    if active == 0:
        print(f"  → ALL OFF (ENDING)")
    elif active == 16:
        # Check which decoder has CH15,CH16
        print(f"  → SWING effect (CH15,CH16)")
        active_decoders = []
        for d in range(11):
            ch15_idx = d * 16 + 14
            ch16_idx = d * 16 + 15
            if ch15_idx < 176 and ch16_idx < 176:
                if step['channels'][ch15_idx] > 0 or step['channels'][ch16_idx] > 0:
                    active_decoders.append(f"D{d+1}")
        if active_decoders:
            print(f"     Decoders: {', '.join(active_decoders)}")
    else:
        # Check for full blast
        d1_full = all(step['channels'][i] == 255 for i in range(16))
        d2_full = all(step['channels'][i] == 255 for i in range(16, 32))
        d3_full = all(step['channels'][i] == 255 for i in range(32, 48))
        d4_full = all(step['channels'][i] == 255 for i in range(48, 64))
        d5_full = all(step['channels'][i] == 255 for i in range(64, 80))
        d6_full = all(step['channels'][i] == 255 for i in range(80, 96))
        d8_full = all(step['channels'][i] == 255 for i in range(112, 128))
        
        full_decoders = []
        if d1_full: full_decoders.append("D1")
        if d2_full: full_decoders.append("D2")
        if d3_full: full_decoders.append("D3")
        if d4_full: full_decoders.append("D4")
        if d5_full: full_decoders.append("D5")
        if d6_full: full_decoders.append("D6")
        if d8_full: full_decoders.append("D8")
        
        if full_decoders:
            print(f"  → FULL BLAST: {', '.join(full_decoders)} (all 16 channels)")
    
    print()

print("="*70)
print("SUMMARY")
print("="*70)

# Get duration
duration_match = re.search(r'show1Duration = (\d+)', content)
duration = int(duration_match.group(1))

print(f"\nTotal duration: {duration}s ({duration//60}:{duration%60:02d})")
print(f"From 1:49 to end: {(duration - 109):.0f} seconds")
print(f"Number of steps from 1:49: {len(steps_from_109)}")

if len(steps_from_109) > 0:
    last_step_time = steps_from_109[-1]['time'] / 1000
    print(f"Last step at: {int(last_step_time//60)}:{int(last_step_time%60):02d}")
