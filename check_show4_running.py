#!/usr/bin/env python3
"""Check if Show 4 has running frames"""

import re

# Read show4_data.h
with open('standalone_11DECODER_16CH/show4_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract step count
step_count_match = re.search(r'show4StepCount = (\d+)', content)
step_count = int(step_count_match.group(1))

print(f"Show 4 total steps: {step_count}")

# Extract timestamps
timestamps_match = re.search(r'show4Timestamps\[(\d+)\]\s*=\s*\{([^}]+)\}', content, re.DOTALL)
ts_str = timestamps_match.group(2)

# Parse timestamps
ts_list = []
for line in ts_str.split('\n'):
    # Remove comments
    if '//' in line:
        line = line[:line.index('//')]
    # Extract numbers
    for token in line.split(','):
        token = token.strip()
        if token and token.isdigit():
            ts_list.append(int(token))

print(f"\nTotal timestamps: {len(ts_list)}")

# Check for running frames at 62s and 123s
running1 = [t for t in ts_list if 62000 <= t <= 69500]
running2 = [t for t in ts_list if 123000 <= t <= 130500]

print("\n" + "="*60)
print("RUNNING FRAME DETECTION")
print("="*60)

print(f"\nRunning 1 (around 62s): {len(running1)} frames")
if running1:
    print(f"  Start: {running1[0]/1000:.1f}s")
    print(f"  End: {running1[-1]/1000:.1f}s")
    print(f"  Duration: {(running1[-1] - running1[0])/1000:.1f}s")
    # Check interval
    if len(running1) > 1:
        interval = running1[1] - running1[0]
        print(f"  Interval: {interval}ms")
else:
    print("  ❌ NO RUNNING FOUND")

print(f"\nRunning 2 (around 123s): {len(running2)} frames")
if running2:
    print(f"  Start: {running2[0]/1000:.1f}s")
    print(f"  End: {running2[-1]/1000:.1f}s")
    print(f"  Duration: {(running2[-1] - running2[0])/1000:.1f}s")
    # Check interval
    if len(running2) > 1:
        interval = running2[1] - running2[0]
        print(f"  Interval: {interval}ms")
else:
    print("  ❌ NO RUNNING FOUND")

print(f"\nTotal running frames: {len(running1) + len(running2)}")

# Show first few timestamps around 62s
print("\n" + "="*60)
print("TIMESTAMPS AROUND 62s (showing first 10)")
print("="*60)
nearby_62 = [t for t in ts_list if 60000 <= t <= 65000]
for i, ts in enumerate(nearby_62[:10]):
    print(f"  {ts:6d}ms ({ts/1000:5.1f}s)")

print("\n" + "="*60)
print("TIMESTAMPS AROUND 123s (showing first 10)")
print("="*60)
nearby_123 = [t for t in ts_list if 121000 <= t <= 126000]
for i, ts in enumerate(nearby_123[:10]):
    print(f"  {ts:6d}ms ({ts/1000:5.1f}s)")

# Check data array size
array_match = re.search(r'show4Data\[(\d+)\]\[11\]\[2\]', content)
if array_match:
    array_size = int(array_match.group(1))
    print(f"\n" + "="*60)
    print(f"DATA ARRAY SIZE: {array_size}")
    print("="*60)
    if array_size != step_count:
        print(f"⚠️  WARNING: Array size ({array_size}) != step count ({step_count})")
    else:
        print(f"✅ Array size matches step count")

print("\n" + "="*60)
if len(running1) > 0 or len(running2) > 0:
    print("✅ SHOW 4 HAS RUNNING EFFECTS")
else:
    print("❌ SHOW 4 NO RUNNING EFFECTS")
print("="*60)
