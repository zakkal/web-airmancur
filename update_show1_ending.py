#!/usr/bin/env python3
"""
Update Show 1 (TANAH AIRKU):
1. Add full blast at 98s-108s (D1,D2,D3,D4,D5,D6,D8 all 16 channels)
2. At 109s: Only CH15,CH16 (SWING)
3. Move ending from 191s to 179s (2:59)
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
    
    # Update duration
    new_duration = 179  # 2:59
    header = re.sub(r'const unsigned long show1Duration = \d+;',
                   f'const unsigned long show1Duration = {new_duration};',
                   header)
    
    # Format all steps
    steps_code = ',\n'.join(format_step(step) for step in steps)
    
    # Reconstruct file
    new_content = f"{header}\n{steps_code}\n}};\n"
    
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    return new_step_count

# Main execution
print("\n" + "="*60)
print("UPDATE SHOW 1 (TANAH AIRKU)")
print("="*60)
print("Changes:")
print("1. Add full blast @ 98s-108s (D1,D2,D3,D4,D5,D6,D8 all CH1-16)")
print("2. At 109s: Only CH15,CH16 (SWING)")
print("3. Move ending: 191s → 179s (3:11 → 2:59)")
print()

filename = 'standalone_11DECODER_16CH/show1_data.h'

# Backup first
backup_path = 'backup monas/standalone_11DECODER_16CH/show1_data.h'
Path('backup monas/standalone_11DECODER_16CH').mkdir(parents=True, exist_ok=True)
shutil.copy(filename, backup_path)
print(f"✓ Backed up to: {backup_path}")

# Parse current data
print("\nReading current Show 1...")
content, steps, old_count = parse_show_data(filename)
print(f"Current steps: {old_count}")
print(f"Current duration: 191s (3:11)")

# Remove all steps >= 98s
print("\nRemoving steps >= 98s...")
steps_before_98 = [s for s in steps if s['time'] < 98000]
print(f"Kept {len(steps_before_98)} steps before 98s")

# Add full blast steps (98s - 108s)
print("\nAdding full blast @ 98s-108s...")
print("  D1,D2,D3,D4,D5,D6,D8 all 16 channels = 255")

full_blast_channels = [0] * 176

# D1 (index 0-15)
for i in range(16):
    full_blast_channels[i] = 255

# D2 (index 16-31)
for i in range(16, 32):
    full_blast_channels[i] = 255

# D3 (index 32-47)
for i in range(32, 48):
    full_blast_channels[i] = 255

# D4 (index 48-63)
for i in range(48, 64):
    full_blast_channels[i] = 255

# D5 (index 64-79)
for i in range(64, 80):
    full_blast_channels[i] = 255

# D6 (index 80-95)
for i in range(80, 96):
    full_blast_channels[i] = 255

# D8 (index 112-127)
for i in range(112, 128):
    full_blast_channels[i] = 255

full_blast_step = {'time': 98000, 'channels': full_blast_channels.copy()}
steps_before_98.append(full_blast_step)

# Add SWING step at 109s (CH15,CH16)
print("\nAdding SWING @ 109s...")
print("  CH15,CH16 (multiple decoders)")

swing_channels = [0] * 176

# CH15,CH16 for multiple decoders (D1-D6, D8, D10)
# D1 (index 0-15): CH15=index 14, CH16=index 15
swing_channels[14] = 255
swing_channels[15] = 255

# D2 (index 16-31): CH15=index 30, CH16=index 31
swing_channels[30] = 255
swing_channels[31] = 255

# D3 (index 32-47): CH15=index 46, CH16=index 47
swing_channels[46] = 255
swing_channels[47] = 255

# D4 (index 48-63): CH15=index 62, CH16=index 63
swing_channels[62] = 255
swing_channels[63] = 255

# D5 (index 64-79): CH15=index 78, CH16=index 79
swing_channels[78] = 255
swing_channels[79] = 255

# D6 (index 80-95): CH15=index 94, CH16=index 95
swing_channels[94] = 255
swing_channels[95] = 255

# D8 (index 112-127): CH15=index 126, CH16=index 127
swing_channels[126] = 255
swing_channels[127] = 255

# D10 (index 144-159): CH15=index 158, CH16=index 159
swing_channels[158] = 255
swing_channels[159] = 255

swing_step = {'time': 109000, 'channels': swing_channels.copy()}
steps_before_98.append(swing_step)

# Add final OFF step at 179s (2:59)
print("\nAdding final OFF @ 179s (2:59)...")
off_channels = [0] * 176
off_step = {'time': 179000, 'channels': off_channels}
steps_before_98.append(off_step)

# Sort by time
steps_before_98.sort(key=lambda x: x['time'])

new_count = len(steps_before_98)

print(f"\nNew total steps: {new_count}")
print(f"New duration: 179s (2:59)")

# Write file
print("\nWriting updated Show 1...")
update_show_file(filename, steps_before_98)

print("\n" + "="*60)
print("✅ SHOW 1 UPDATED!")
print("="*60)
print(f"\nChanges:")
print(f"  Steps: {old_count} → {new_count}")
print(f"  Duration: 191s (3:11) → 179s (2:59)")
print(f"\nNew timeline:")
print(f"  00:00 - 01:38: Original choreography")
print(f"  01:38 - 01:48: FULL BLAST (D1,D2,D3,D4,D5,D6,D8)")
print(f"  01:49: SWING (CH15,CH16)")
print(f"  02:59: END (all OFF)")
