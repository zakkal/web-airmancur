#!/usr/bin/env python3
"""
Fix Show 1 Complete Timeline:
1. 01:38 - 01:48 (98s-108s): D4,D5,D6 + D1,D2,D3,D8 FULL
2. 01:49 - 01:54 (109s-114s): SWING (CH15,CH16)
3. 01:55 - 02:00 (115s-120s): ALL FULL (D1-D6,D8,D9,D10,D11)
4. 02:01+ (121s+): Original choreography continues
"""

import re
import shutil
from pathlib import Path

def parse_show_data(filename):
    """Parse show data file and extract steps"""
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract step count
    step_count_match = re.search(r'const int show1StepCount = (\d+);', content)
    step_count = int(step_count_match.group(1)) if step_count_match else 0
    
    # Extract all steps
    steps = []
    step_pattern = r'\{(\d+),\s*\{([^}]+)\}\}'
    for match in re.finditer(step_pattern, content):
        time_ms = int(match.group(1))
        channels_str = match.group(2)
        channels = [int(x.strip()) for x in channels_str.split(',')]
        steps.append({'time': time_ms, 'channels': channels})
    
    return content, steps, step_count

def format_step(step):
    """Format a step back to C++ code"""
    channels_str = ','.join(str(c) for c in step['channels'])
    return f"  {{{step['time']}, {{{channels_str}}}}}"

def update_show_file(filename, steps):
    """Update show data file with new steps"""
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract header
    header_match = re.search(r'(.*const ShowStep show1Steps\[\] PROGMEM = \{)', content, re.DOTALL)
    if not header_match:
        raise ValueError("Could not find steps array")
    
    header = header_match.group(1)
    
    # Update step count
    new_step_count = len(steps)
    header = re.sub(r'const int show1StepCount = \d+;', 
                   f'const int show1StepCount = {new_step_count};', 
                   header)
    
    # Find the last step timestamp to set duration
    last_time_s = int(steps[-1]['time'] / 1000)
    header = re.sub(r'const int show1Duration = \d+;',
                   f'const int show1Duration = {last_time_s};',
                   header)
    
    # Format all steps
    steps_code = ',\n'.join(format_step(step) for step in steps)
    
    # Reconstruct file
    new_content = f"{header}\n{steps_code}\n}};\n"
    
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    return new_step_count, last_time_s

# Main execution
print("\n" + "="*70)
print("FIX SHOW 1 COMPLETE CHOREOGRAPHY")
print("="*70)
print("Timeline:")
print("  01:38 - 01:48: FULL BLAST (D1,D2,D3,D4,D5,D6,D8)")
print("  01:49 - 01:54: SWING (CH15,CH16)")
print("  01:55 - 02:00: ALL FULL (D1-D6,D8,D9,D10,D11)")
print("  02:01+: Original choreography continues")
print()

current_file = 'standalone_11DECODER_16CH/show1_data.h'
backup_file = 'standalone_11DECODER_16CH/show1_data_TANAH_AIRKU_BACKUP.h'

# Backup current
backup_path = 'backup monas/standalone_11DECODER_16CH/show1_data_before_fix.h'
Path('backup monas/standalone_11DECODER_16CH').mkdir(parents=True, exist_ok=True)
shutil.copy(current_file, backup_path)
print(f"✓ Current backed up to: {backup_path}")

# Parse original backup to get choreography from 121s onwards
print("\nReading original backup choreography...")
orig_content, orig_steps, orig_count = parse_show_data(backup_file)
print(f"Original backup has {orig_count} steps")

# Get steps from 121s onwards from original
orig_steps_from_121 = [s for s in orig_steps if s['time'] >= 121000]
print(f"Original steps from 121s: {len(orig_steps_from_121)}")

# Parse current to get steps before 98s
print("\nReading current Show 1...")
curr_content, curr_steps, curr_count = parse_show_data(current_file)
steps_before_98 = [s for s in curr_steps if s['time'] < 98000]
print(f"Current steps before 98s: {len(steps_before_98)}")

# Build new timeline
new_steps = []

# 1. Keep original before 98s
new_steps.extend(steps_before_98)
print(f"\n✓ Kept {len(steps_before_98)} steps before 98s")

# 2. Add FULL BLAST @ 98s-108s (D1,D2,D3,D4,D5,D6,D8)
print("\n✓ Adding FULL BLAST @ 98s-108s...")
full_blast_channels = [0] * 176
for decoder_range in [(0, 16), (16, 32), (32, 48), (48, 64), (64, 80), (80, 96), (112, 128)]:
    for i in range(decoder_range[0], decoder_range[1]):
        full_blast_channels[i] = 255

new_steps.append({'time': 98000, 'channels': full_blast_channels.copy()})

# 3. Add SWING @ 109s-114s (CH15,CH16)
print("✓ Adding SWING @ 109s...")
swing_channels = [0] * 176
# CH15,CH16 for D1,D2,D3,D4,D5,D6,D8,D10
for d_idx in [0, 1, 2, 3, 4, 5, 7, 9]:  # D1-D6, D8, D10
    ch15_idx = d_idx * 16 + 14
    ch16_idx = d_idx * 16 + 15
    if ch15_idx < 176 and ch16_idx < 176:
        swing_channels[ch15_idx] = 255
        swing_channels[ch16_idx] = 255

new_steps.append({'time': 109000, 'channels': swing_channels.copy()})

# 4. Add ALL FULL @ 115s-120s (D1-D6,D8,D9,D10,D11)
print("✓ Adding ALL FULL @ 115s...")
all_full_channels = [0] * 176
# D1-D6 (index 0-95)
for i in range(96):
    all_full_channels[i] = 255
# D8 (index 112-127)
for i in range(112, 128):
    all_full_channels[i] = 255
# D9 (index 128-143)
for i in range(128, 144):
    all_full_channels[i] = 255
# D10 (index 144-159)
for i in range(144, 160):
    all_full_channels[i] = 255
# D11 (index 160-175)
for i in range(160, 176):
    all_full_channels[i] = 255

new_steps.append({'time': 115000, 'channels': all_full_channels.copy()})

# 5. Continue with original from 121s
print(f"✓ Adding original choreography from 121s ({len(orig_steps_from_121)} steps)...")
new_steps.extend(orig_steps_from_121)

# Sort by time
new_steps.sort(key=lambda x: x['time'])

print(f"\nNew total steps: {len(new_steps)}")

# Find last step time
last_time = new_steps[-1]['time'] / 1000
print(f"Last step at: {int(last_time//60)}:{int(last_time%60):02d} ({last_time:.0f}s)")

# Write file
print("\nWriting updated Show 1...")
new_count, duration = update_show_file(current_file, new_steps)

print("\n" + "="*70)
print("✅ SHOW 1 FIXED!")
print("="*70)
print(f"\nChanges:")
print(f"  Steps: {curr_count} → {new_count}")
print(f"  Duration: {duration}s ({duration//60}:{duration%60:02d})")
print(f"\nTimeline:")
print(f"  00:00 - 01:38: Original ({len(steps_before_98)} steps)")
print(f"  01:38 - 01:48: FULL BLAST (D1,D2,D3,D4,D5,D6,D8)")
print(f"  01:49 - 01:54: SWING (CH15,CH16)")
print(f"  01:55 - 02:00: ALL FULL (D1-D6,D8,D9,D10,D11)")
print(f"  02:01 - {int(last_time//60)}:{int(last_time%60):02d}: Original continues ({len(orig_steps_from_121)} steps)")
