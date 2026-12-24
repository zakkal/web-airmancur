#!/usr/bin/env python3
"""
Trim Show 1 to end at 2:59 (179s)
Keep everything but remove steps > 179s and add final OFF at 179s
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
    
    # Update duration to 179s (2:59)
    header = re.sub(r'const int show1Duration = \d+;',
                   f'const int show1Duration = 179;',
                   header)
    
    # Format all steps
    steps_code = ',\n'.join(format_step(step) for step in steps)
    
    # Reconstruct file
    new_content = f"{header}\n{steps_code}\n}};\n"
    
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    return new_step_count

# Main execution
print("\n" + "="*70)
print("TRIM SHOW 1 TO 2:59 (179s)")
print("="*70)

filename = 'standalone_11DECODER_16CH/show1_data.h'

# Parse current data
print("\nReading Show 1...")
content, steps, old_count = parse_show_data(filename)
print(f"Current steps: {old_count}")

# Keep only steps <= 179s
print(f"\nTrimming to 179s (2:59)...")
steps_before_179 = [s for s in steps if s['time'] <= 179000]
print(f"Steps before/at 179s: {len(steps_before_179)}")

# Check if last step is at 179s and is OFF
last_step = steps_before_179[-1] if steps_before_179 else None

if last_step and last_step['time'] == 179000:
    # Check if it's all OFF
    all_off = all(c == 0 for c in last_step['channels'])
    if not all_off:
        print("Last step at 179s is not OFF, replacing with OFF")
        # Replace with OFF
        off_channels = [0] * 176
        steps_before_179[-1] = {'time': 179000, 'channels': off_channels}
    else:
        print("Last step at 179s is already OFF")
else:
    # Add final OFF step at 179s
    print("Adding final OFF step at 179s")
    off_channels = [0] * 176
    steps_before_179.append({'time': 179000, 'channels': off_channels})

# Sort by time
steps_before_179.sort(key=lambda x: x['time'])

removed = old_count - len(steps_before_179)
print(f"Removed {removed} steps after 179s")

new_count = len(steps_before_179)
print(f"New total steps: {new_count}")

# Backup
backup_path = 'backup monas/standalone_11DECODER_16CH/show1_data_before_trim.h'
Path('backup monas/standalone_11DECODER_16CH').mkdir(parents=True, exist_ok=True)
shutil.copy(filename, backup_path)
print(f"\n✓ Backed up to: {backup_path}")

# Write file
print("\nWriting trimmed Show 1...")
update_show_file(filename, steps_before_179)

print("\n" + "="*70)
print("✅ SHOW 1 TRIMMED TO 2:59!")
print("="*70)
print(f"\nChanges:")
print(f"  Steps: {old_count} → {new_count}")
print(f"  Removed: {removed} steps")
print(f"  Duration: 179s (2:59)")
print(f"\nFinal timeline:")
print(f"  00:00 - 01:38: Original choreography")
print(f"  01:38 - 01:48: FULL BLAST (D1,D2,D3,D4,D5,D6,D8)")
print(f"  01:49 - 01:54: SWING (CH15,CH16)")
print(f"  01:55 - 02:00: ALL FULL (D1-D6,D8,D9,D10,D11)")
print(f"  02:01 - 02:59: Original choreography continues")
print(f"  02:59: END (all OFF)")
