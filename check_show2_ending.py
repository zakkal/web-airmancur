#!/usr/bin/env python3
"""Check Show 2 ending - what happens in the last minute"""

import re

# Read show2_data.h
with open('standalone_11DECODER_16CH/show2_data.h', 'r', encoding='utf-8') as f:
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
print("SHOW 2 - LAST 30 SECONDS")
print("="*70)

# Get steps from 2:30 onwards (150s)
last_steps = [s for s in steps if s['time'] >= 150000]

for step in last_steps:
    time_s = step['time'] / 1000
    minutes = int(time_s // 60)
    seconds = int(time_s % 60)
    
    # Count active channels
    active = sum(1 for c in step['channels'] if c > 0)
    
    print(f"\n{minutes:02d}:{seconds:02d} ({step['time']}ms)")
    print(f"  Active channels: {active}")
    
    # Check which decoders are ON
    active_decoders = []
    for d in range(11):
        decoder_start = d * 16
        decoder_end = decoder_start + 16
        if any(step['channels'][decoder_start:decoder_end]):
            # Check if full or partial
            full = all(step['channels'][i] == 255 for i in range(decoder_start, decoder_end))
            if full:
                active_decoders.append(f"D{d+1} (FULL)")
            else:
                on_channels = sum(1 for i in range(decoder_start, decoder_end) if step['channels'][i] > 0)
                active_decoders.append(f"D{d+1} ({on_channels} ch)")
    
    if active_decoders:
        print(f"  Decoders: {', '.join(active_decoders)}")
    else:
        print(f"  → ALL OFF")

print("\n" + "="*70)
print("ANALYSIS")
print("="*70)

# Find longest same-state duration
if len(last_steps) > 1:
    for i in range(len(last_steps) - 1):
        duration = (last_steps[i+1]['time'] - last_steps[i]['time']) / 1000
        if duration > 2:  # More than 2 seconds
            time_s = last_steps[i]['time'] / 1000
            active = sum(1 for c in last_steps[i]['channels'] if c > 0)
            print(f"\nLong step found:")
            print(f"  Time: {int(time_s//60)}:{int(time_s%60):02d}")
            print(f"  Duration: {duration:.1f}s")
            print(f"  Active channels: {active}")
