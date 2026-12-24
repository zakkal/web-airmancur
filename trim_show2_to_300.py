#!/usr/bin/env python3
"""
Trim Show 2 to end at 3:00 (180s)
"""

import re
import shutil
from pathlib import Path

def parse_show_data(filename):
    """Parse show data file and extract steps"""
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract step count
    step_count_match = re.search(r'const int show2StepCount = (\d+);', content)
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
    header_match = re.search(r'(.*const ShowStep show2Steps\[\] PROGMEM = \{)', content, re.DOTALL)
    if not header_match:
        raise ValueError("Could not find steps array")
    
    header = header_match.group(1)
    
    # Update step count
    new_step_count = len(steps)
    header = re.sub(r'const int show2StepCount = \d+;', 
                   f'const int show2StepCount = {new_step_count};', 
                   header)
    
    # Update duration to 180s (3:00)
    header = re.sub(r'const int show2Duration = \d+;',
                   f'const int show2Duration = 180;',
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
print("TRIM SHOW 2 TO 3:00 (180s)")
print("="*70)

filename = 'standalone_11DECODER_16CH/show2_data.h'

# Parse current data
print("\nReading Show 2...")
content, steps, old_count = parse_show_data(filename)
print(f"Current steps: {old_count}")
print(f"Current duration: 194s (3:14)")

# Keep only steps <= 180s
print(f"\nTrimming to 180s (3:00)...")
steps_before_180 = [s for s in steps if s['time'] <= 180000]
print(f"Steps before/at 180s: {len(steps_before_180)}")

# Check if last step is at 180s and is OFF
last_step = steps_before_180[-1] if steps_before_180 else None

if last_step and last_step['time'] == 180000:
    # Check if it's all OFF
    all_off = all(c == 0 for c in last_step['channels'])
    if not all_off:
        print("Last step at 180s is not OFF, replacing with OFF")
        # Replace with OFF
        off_channels = [0] * 176
        steps_before_180[-1] = {'time': 180000, 'channels': off_channels}
    else:
        print("Last step at 180s is already OFF")
else:
    # Add final OFF step at 180s
    print("Adding final OFF step at 180s")
    off_channels = [0] * 176
    steps_before_180.append({'time': 180000, 'channels': off_channels})

# Sort by time
steps_before_180.sort(key=lambda x: x['time'])

removed = old_count - len(steps_before_180)
print(f"Removed {removed} steps after 180s")

new_count = len(steps_before_180)
print(f"New total steps: {new_count}")

# Backup
backup_path = 'backup monas/standalone_11DECODER_16CH/show2_data_before_trim.h'
Path('backup monas/standalone_11DECODER_16CH').mkdir(parents=True, exist_ok=True)
shutil.copy(filename, backup_path)
print(f"\n✓ Backed up to: {backup_path}")

# Write file
print("\nWriting trimmed Show 2...")
update_show_file(filename, steps_before_180)

print("\n" + "="*70)
print("✅ SHOW 2 TRIMMED TO 3:00!")
print("="*70)
print(f"\nChanges:")
print(f"  Steps: {old_count} → {new_count}")
print(f"  Removed: {removed} steps")
print(f"  Duration: 194s (3:14) → 180s (3:00)")
print(f"\nShow 2 now ends at 3:00 (180 seconds)")
