#!/usr/bin/env python3
"""
SPEED UP ALL RUNNING EFFECTS
- Show 2 & 3: Update existing 300ms → 150ms
- Show 4: Add new running @ 62s and 123s with 150ms speed

Pattern: D4→D5→D6 sequential, accumulative (ga mati)
Speed: 150ms per step (LEBIH CEPAT!)
"""

import re
import shutil
from pathlib import Path

# ============================================================================
# SHOW 2 & 3: Update existing running (NEW FORMAT - ShowStep)
# ============================================================================

def parse_show_data_new_format(filename):
    """Parse show data file (ShowStep format)"""
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract step count
    step_count_match = re.search(r'const int show\dStepCount = (\d+);', content)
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

def generate_sequential_running(start_time, step_duration=150):
    """
    Generate sequential running effect:
    D4 → D5 → D6 (accumulative, 150ms per step)
    """
    frames = []
    current_time = start_time
    
    # Phase 1: D4 running (D5=0, D6=0)
    for step in range(16):
        channels = [0] * 176
        # D4 accumulative
        for ch in range(step + 1):
            channels[48 + ch] = 255  # D4 = decoder 3 (index 48-63)
        
        frames.append({'time': current_time, 'channels': channels})
        current_time += step_duration
    
    # Phase 2: D5 running (D4=full, D6=0)
    for step in range(16):
        channels = [0] * 176
        # D4 full
        for ch in range(16):
            channels[48 + ch] = 255
        # D5 accumulative
        for ch in range(step + 1):
            channels[64 + ch] = 255  # D5 = decoder 4 (index 64-79)
        
        frames.append({'time': current_time, 'channels': channels})
        current_time += step_duration
    
    # Phase 3: D6 running (D4=full, D5=full)
    for step in range(16):
        channels = [0] * 176
        # D4 full
        for ch in range(16):
            channels[48 + ch] = 255
        # D5 full
        for ch in range(16):
            channels[64 + ch] = 255
        # D6 accumulative
        for ch in range(step + 1):
            channels[80 + ch] = 255  # D6 = decoder 5 (index 80-95)
        
        frames.append({'time': current_time, 'channels': channels})
        current_time += step_duration
    
    return frames

def remove_old_running_frames(steps):
    """Remove old running frames (D4/D5/D6 only activity)"""
    cleaned_steps = []
    
    for step in steps:
        # Check if this is a running frame (only D4/D5/D6 active)
        d4_active = any(step['channels'][48:64])
        d5_active = any(step['channels'][64:80])
        d6_active = any(step['channels'][80:96])
        
        # Check if other decoders are active
        other_active = any(step['channels'][0:48]) or any(step['channels'][96:176])
        
        # Keep step if:
        # - No D4/D5/D6 activity, OR
        # - D4/D5/D6 active but other decoders also active (mixed choreography)
        if not (d4_active or d5_active or d6_active) or other_active:
            cleaned_steps.append(step)
    
    return cleaned_steps

def insert_new_running(steps, running_frames, injection_time):
    """Insert new running frames at injection point"""
    # Calculate running duration
    running_duration = len(running_frames) * 150  # 48 frames × 150ms = 7200ms
    
    # Remove all steps in the running window
    before_injection = [s for s in steps if s['time'] < injection_time]
    after_injection = [s for s in steps if s['time'] >= injection_time + running_duration]
    
    # Merge
    all_steps = before_injection + running_frames + after_injection
    all_steps.sort(key=lambda x: x['time'])
    return all_steps

def format_step(step):
    """Format a step back to C++ code"""
    channels_str = ','.join(str(c) for c in step['channels'])
    return f"  {{{step['time']}, {{{channels_str}}}}}"

def update_show_file_new_format(filename, steps, show_num):
    """Update show data file with new steps"""
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract header
    header_match = re.search(r'(.*const ShowStep show\dSteps\[\] PROGMEM = \{)', content, re.DOTALL)
    if not header_match:
        raise ValueError("Could not find steps array")
    
    header = header_match.group(1)
    
    # Update step count
    new_step_count = len(steps)
    header = re.sub(r'const int show\dStepCount = \d+;', 
                   f'const int show{show_num}StepCount = {new_step_count};', 
                   header)
    
    # Format all steps
    steps_code = ',\n'.join(format_step(step) for step in steps)
    
    # Reconstruct file
    new_content = f"{header}\n{steps_code}\n}};\n"
    
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    return new_step_count

def process_show_new_format(show_num, injection_time, step_duration=150):
    """Process Show 2 or 3 (NEW format)"""
    filename = f'standalone_11DECODER_16CH/show{show_num}_data.h'
    
    print(f"\n{'='*60}")
    print(f"SHOW {show_num}: Update Running Speed")
    print(f"{'='*60}")
    print(f"New Speed: {step_duration}ms per step (was 300ms)")
    print(f"Pattern: D4→D5→D6 sequential, accumulative")
    print()
    
    # Parse
    print("Reading file...")
    content, steps, old_count = parse_show_data_new_format(filename)
    print(f"Current steps: {old_count}")
    
    # Remove old running frames
    print("Removing old running frames...")
    cleaned_steps = remove_old_running_frames(steps)
    removed = len(steps) - len(cleaned_steps)
    print(f"Cleaned steps: {len(cleaned_steps)} (removed {removed} old frames)")
    
    # Generate new faster running
    print(f"\nGenerating FASTER running @ {injection_time/1000:.1f}s...")
    running_frames = generate_sequential_running(injection_time, step_duration)
    print(f"Generated {len(running_frames)} frames (48 total: 16 per decoder)")
    print(f"Duration: {len(running_frames) * step_duration / 1000:.1f}s (was 14.4s)")
    
    # Insert new running
    print("\nInserting new running effect...")
    new_steps = insert_new_running(cleaned_steps, running_frames, injection_time)
    print(f"New total steps: {len(new_steps)}")
    
    # Backup
    backup_path = f'backup monas/standalone_11DECODER_16CH/show{show_num}_data.h'
    Path('backup monas/standalone_11DECODER_16CH').mkdir(parents=True, exist_ok=True)
    shutil.copy(filename, backup_path)
    print(f"✓ Backed up to: {backup_path}")
    
    # Update file
    print("Writing file...")
    new_count = update_show_file_new_format(filename, new_steps, show_num)
    
    print(f"\n✓ Show {show_num} updated!")
    print(f"  Steps: {old_count} → {new_count}")
    print(f"  Speed: 300ms → {step_duration}ms (2x FASTER!)")
    print(f"  Duration: 14.4s → {len(running_frames) * step_duration / 1000:.1f}s")

# ============================================================================
# SHOW 4: Add new running (OLD FORMAT - uint16_t arrays)
# ============================================================================

def generate_running_show4_format(start_time_ms, step_duration=150):
    """
    Generate running frames for Show 4 (OLD format)
    Returns: list of (timestamp, decoder_data) tuples
    """
    frames = []
    current_time = start_time_ms
    
    # Phase 1: D4 running (indices 0-15)
    for step in range(16):
        decoder_data = [[0x0000, 0x0000] for _ in range(11)]
        
        # D4 accumulative (bit 0 to bit 'step')
        d4_value = (1 << (step + 1)) - 1  # Creates 0x0001, 0x0003, 0x0007, etc.
        decoder_data[3] = [d4_value, 0x0000]  # D4 is index 3
        
        frames.append((current_time, decoder_data))
        current_time += step_duration
    
    # Phase 2: D5 running (D4 stays full)
    for step in range(16):
        decoder_data = [[0x0000, 0x0000] for _ in range(11)]
        
        # D4 full
        decoder_data[3] = [0xFFFF, 0x0000]
        
        # D5 accumulative
        d5_value = (1 << (step + 1)) - 1
        decoder_data[4] = [d5_value, 0x0000]  # D5 is index 4
        
        frames.append((current_time, decoder_data))
        current_time += step_duration
    
    # Phase 3: D6 running (D4+D5 stay full)
    for step in range(16):
        decoder_data = [[0x0000, 0x0000] for _ in range(11)]
        
        # D4 full
        decoder_data[3] = [0xFFFF, 0x0000]
        # D5 full
        decoder_data[4] = [0xFFFF, 0x0000]
        
        # D6 accumulative
        d6_value = (1 << (step + 1)) - 1
        decoder_data[5] = [d6_value, 0x0000]  # D6 is index 5
        
        frames.append((current_time, decoder_data))
        current_time += step_duration
    
    return frames

def insert_running_into_show4(filename, running1_start, running2_start, step_duration=150):
    """Insert TWO running effects into Show 4"""
    
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Generate both running sequences
    print(f"\nGenerating running sequences...")
    running1_frames = generate_running_show4_format(running1_start, step_duration)
    running2_frames = generate_running_show4_format(running2_start, step_duration)
    print(f"  Running 1 @ {running1_start/1000:.1f}s: {len(running1_frames)} frames")
    print(f"  Running 2 @ {running2_start/1000:.1f}s: {len(running2_frames)} frames")
    
    # Parse existing data
    timestamps_match = re.search(r'const unsigned long show4Timestamps\[(\d+)\]\s*=\s*\{([^}]+)\}', content, re.DOTALL)
    array_match = re.search(r'const uint16_t show4Data\[(\d+)\]\[11\]\[2\]\s*=\s*\{(.*)\};', content, re.DOTALL)
    
    if not timestamps_match or not array_match:
        raise ValueError("Cannot parse Show 4 data")
    
    old_count = int(timestamps_match.group(1))
    timestamps_str = timestamps_match.group(2)
    array_content = array_match.group(1)
    
    # Extract timestamps
    timestamps = []
    for line in timestamps_str.split('\n'):
        if '//' in line:
            line = line[:line.index('//')]
        for token in line.split(','):
            token = token.strip()
            if token and token.isdigit():
                timestamps.append(int(token))
    
    # Extract decoder data
    decoder_pattern = re.compile(r'\{(0x[0-9A-Fa-f]+),\s*(0x[0-9A-Fa-f]+)\}')
    all_decoders = decoder_pattern.findall(array_content)
    
    # Group into steps (11 decoders per step)
    existing_steps = []
    for i in range(0, len(all_decoders), 11):
        step_decoders = all_decoders[i:i+11]
        if len(step_decoders) == 11:
            existing_steps.append(step_decoders)
    
    print(f"\nExisting: {len(timestamps)} timestamps, {len(existing_steps)} steps")
    
    # Combine existing + running frames
    all_frames = []
    
    # Add existing frames
    for ts, step_data in zip(timestamps, existing_steps):
        decoder_data = [[int(d[0], 16), int(d[1], 16)] for d in step_data]
        all_frames.append((ts, decoder_data))
    
    # Add running 1
    for ts, decoder_data in running1_frames:
        all_frames.append((ts, decoder_data))
    
    # Add running 2
    for ts, decoder_data in running2_frames:
        all_frames.append((ts, decoder_data))
    
    # Sort by timestamp
    all_frames.sort(key=lambda x: x[0])
    
    # Remove duplicates (keep last)
    unique_frames = {}
    for ts, decoder_data in all_frames:
        unique_frames[ts] = decoder_data
    
    all_frames = [(ts, unique_frames[ts]) for ts in sorted(unique_frames.keys())]
    
    print(f"Combined: {len(all_frames)} total frames")
    
    # Format timestamps
    timestamps_code = []
    for ts, _ in all_frames:
        timestamps_code.append(f"    {ts}")
    timestamps_str = ',\n'.join(timestamps_code)
    
    # Format decoder data
    steps_code = []
    for ts, decoder_data in all_frames:
        step_lines = []
        step_lines.append("    {")
        for d_idx, (val1, val2) in enumerate(decoder_data):
            line = f"        {{0x{val1:04X}, 0x{val2:04X}}}"
            if d_idx < 10:
                line += ","
            step_lines.append(line)
        step_lines.append("    }")
        steps_code.append('\n'.join(step_lines))
    
    array_str = ',\n'.join(steps_code)
    
    new_count = len(all_frames)
    
    # Update content
    new_content = content
    
    # Update step count
    new_content = re.sub(
        r'const int show4StepCount = \d+;',
        f'const int show4StepCount = {new_count};',
        new_content
    )
    
    # Update timestamps array
    new_content = re.sub(
        r'const unsigned long show4Timestamps\[\d+\]\s*=\s*\{[^}]+\};',
        f'const unsigned long show4Timestamps[{new_count}] = {{\n{timestamps_str}\n}};',
        new_content,
        flags=re.DOTALL
    )
    
    # Update data array
    new_content = re.sub(
        r'const uint16_t show4Data\[\d+\]\[11\]\[2\]\s*=\s*\{.*?\};',
        f'const uint16_t show4Data[{new_count}][11][2] = {{\n{array_str}\n}};',
        new_content,
        flags=re.DOTALL
    )
    
    # Write file
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    return old_count, new_count

def process_show4(running1_time, running2_time, step_duration=150):
    """Process Show 4 (OLD format)"""
    filename = 'standalone_11DECODER_16CH/show4_data.h'
    
    print(f"\n{'='*60}")
    print(f"SHOW 4: Add Running Effects")
    print(f"{'='*60}")
    print(f"Speed: {step_duration}ms per step (CEPAT!)")
    print(f"Pattern: D4→D5→D6 sequential, accumulative")
    print(f"Location 1: {running1_time/1000:.1f}s")
    print(f"Location 2: {running2_time/1000:.1f}s")
    print()
    
    # Backup
    backup_path = 'backup monas/standalone_11DECODER_16CH/show4_data.h'
    Path('backup monas/standalone_11DECODER_16CH').mkdir(parents=True, exist_ok=True)
    shutil.copy(filename, backup_path)
    print(f"✓ Backed up to: {backup_path}")
    
    # Insert running
    print("Inserting running effects...")
    old_count, new_count = insert_running_into_show4(filename, running1_time, running2_time, step_duration)
    
    print(f"\n✓ Show 4 updated!")
    print(f"  Steps: {old_count} → {new_count}")
    print(f"  Added: {new_count - old_count} running frames")
    print(f"  Speed: {step_duration}ms per step")
    print(f"  Duration per running: {48 * step_duration / 1000:.1f}s")

# ============================================================================
# MAIN EXECUTION
# ============================================================================

print("\n" + "="*60)
print("SPEED UP ALL RUNNING EFFECTS")
print("="*60)
print("Pattern: D4→D5→D6 sequential, accumulative (ga mati)")
print("Speed: 150ms per step (was 300ms) = 2x FASTER!")
print("Duration: 7.2s (was 14.4s)")
print()

# Change to correct directory
import os
os.chdir(r'c:\projectwater\projectwater mqtt')

# Process Show 2 (update existing)
process_show_new_format(2, injection_time=12000, step_duration=150)

# Process Show 3 (update existing)
process_show_new_format(3, injection_time=48000, step_duration=150)

# Process Show 4 (add new running at 2 locations)
process_show4(running1_time=62000, running2_time=123000, step_duration=150)

print("\n" + "="*60)
print("✅ ALL SHOWS UPDATED!")
print("="*60)
print("\nSummary:")
print("  Show 2: Running @ 12s updated (300ms → 150ms)")
print("  Show 3: Running @ 48s updated (300ms → 150ms)")
print("  Show 4: Running added @ 62s and 123s (150ms)")
print("\nAll running effects: D4→D5→D6 sequential, 150ms, 7.2s duration")
print("2x LEBIH CEPAT dari sebelumnya!")
