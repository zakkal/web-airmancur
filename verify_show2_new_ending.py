#!/usr/bin/env python3
"""Verify Show 2 new ending choreography"""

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
print("SHOW 2 - NEW ENDING CHOREOGRAPHY")
print("="*70)
print(f"Total steps: {len(steps)}")
print(f"Duration: {steps[-1]['time']/1000:.1f}s ({int(steps[-1]['time']/60000)}:{int((steps[-1]['time']%60000)/1000):02d})")
print()

# Show ending section (from 2:10 onwards)
ending_steps = [s for s in steps if s['time'] >= 130000]

print("ENDING SECTION (from 2:10 onwards):")
print("="*70)

prev_time = None
for i, step in enumerate(ending_steps[:50]):  # First 50 steps of ending
    time_s = step['time'] / 1000
    minutes = int(time_s // 60)
    seconds = int(time_s % 60)
    ms = int((time_s % 1) * 1000)
    
    # Calculate duration from previous step
    duration = ""
    if prev_time is not None:
        dur_ms = step['time'] - prev_time
        if dur_ms > 0:
            duration = f" ({dur_ms}ms)"
    prev_time = step['time']
    
    # Count active channels per decoder
    active_decoders = []
    for d in range(11):
        decoder_start = d * 16
        decoder_end = decoder_start + 16
        decoder_channels = step['channels'][decoder_start:decoder_end]
        active_count = sum(1 for c in decoder_channels if c > 0)
        if active_count > 0:
            # Check if full
            if all(c == 255 for c in decoder_channels):
                active_decoders.append(f"D{d+1}(FULL)")
            elif active_count == 16:
                avg = sum(decoder_channels) // 16
                active_decoders.append(f"D{d+1}({avg})")
            else:
                active_decoders.append(f"D{d+1}({active_count}ch)")
    
    desc = ', '.join(active_decoders) if active_decoders else "ALL OFF"
    
    print(f"{minutes:02d}:{seconds:02d}.{ms:03d}{duration:12s} → {desc}")

print()
print("="*70)
print("PATTERN ANALYSIS")
print("="*70)

# Analyze pattern changes
running_segments = []
combo_segments = []

i = 0
while i < len(ending_steps):
    step = ending_steps[i]
    
    # Detect running pattern (D4, D5, D6 activity)
    d4_active = any(step['channels'][48:64])
    d5_active = any(step['channels'][64:80])
    d6_active = any(step['channels'][80:96])
    other_active = any(step['channels'][0:48]) or any(step['channels'][96:176])
    
    if (d4_active or d5_active or d6_active) and not other_active:
        # This is a running segment
        start = i
        while i < len(ending_steps):
            s = ending_steps[i]
            d4 = any(s['channels'][48:64])
            d5 = any(s['channels'][64:80])
            d6 = any(s['channels'][80:96])
            other = any(s['channels'][0:48]) or any(s['channels'][96:176])
            if not ((d4 or d5 or d6) and not other):
                break
            i += 1
        end = i - 1
        if end >= start:
            running_segments.append((ending_steps[start]['time'], ending_steps[end]['time'], end - start + 1))
    else:
        i += 1

print("\nRUNNING SEGMENTS (D4→D5→D6):")
for start_ms, end_ms, count in running_segments:
    duration = (end_ms - start_ms) / 1000
    print(f"  {start_ms/1000:.1f}s - {end_ms/1000:.1f}s: {count} steps, {duration:.1f}s duration")

print(f"\nTotal running segments: {len(running_segments)}")
print(f"Total steps in ending: {len(ending_steps)}")
print()
