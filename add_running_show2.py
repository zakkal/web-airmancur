#!/usr/bin/env python3
"""
Add Accumulative Running Effect to Show 2
Decoders: D4, D5, D6
Speed: 700ms per step
Pattern: CH1 → CH1+2 → CH1+2+3 → ... → all 16 channels (accumulative)
"""

import re

def parse_show_data(filename):
    """Parse show data file and extract steps"""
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

def generate_running_frames(start_time, decoders):
    """
    Generate accumulative running effect frames for specified decoders
    700ms per channel step
    """
    frames = []
    step_duration = 700  # milliseconds
    
    for step in range(16):  # 16 channels
        time_ms = start_time + (step * step_duration)
        channels = [0] * 176  # 11 decoders × 16 channels
        
        # For each decoder (D4=3, D5=4, D6=5), set accumulative channels
        for decoder in decoders:
            decoder_offset = decoder * 16
            # Turn ON channels from 0 to current step (accumulative)
            for ch in range(step + 1):
                channels[decoder_offset + ch] = 255
        
        frames.append({'time': time_ms, 'channels': channels})
    
    return frames

def find_injection_point(steps):
    """Find appropriate time to inject running effect"""
    # Look for sections where D4, D5, D6 are active
    for i, step in enumerate(steps):
        # Check decoder 4, 5, 6 (index 48-63, 64-79, 80-95)
        d4_active = any(step['channels'][48:64])
        d5_active = any(step['channels'][64:80])
        d6_active = any(step['channels'][80:96])
        
        if d4_active or d5_active or d6_active:
            # Found a spot, return time after this step
            if i + 1 < len(steps):
                return steps[i + 1]['time']
            else:
                return step['time'] + 1000
    
    # Default: inject at 30 seconds if no active decoder found
    return 30000

def insert_running_effect(steps, running_frames):
    """Insert running frames into existing steps"""
    # Merge running frames with existing steps
    all_steps = steps + running_frames
    # Sort by time
    all_steps.sort(key=lambda x: x['time'])
    return all_steps

def format_step(step):
    """Format a step back to C++ code"""
    channels_str = ','.join(str(c) for c in step['channels'])
    return f"  {{{step['time']}, {{{channels_str}}}}}"

def update_show_file(filename, steps):
    """Update show data file with new steps"""
    # Read original file to preserve header
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract header (everything before steps array)
    header_match = re.search(r'(.*const ShowStep show\dSteps\[\] PROGMEM = \{)', content, re.DOTALL)
    if not header_match:
        raise ValueError("Could not find steps array")
    
    header = header_match.group(1)
    
    # Update step count
    new_step_count = len(steps)
    header = re.sub(r'const int show\dStepCount = \d+;', 
                   f'const int show2StepCount = {new_step_count};', 
                   header)
    
    # Format all steps
    steps_code = ',\n'.join(format_step(step) for step in steps)
    
    # Reconstruct file
    new_content = f"{header}\n{steps_code}\n}};\n"
    
    # Write back
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    return new_step_count

def main():
    filename = r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show2_data.h'
    
    print("=== Add Running Effect to Show 2 ===")
    print("Target: D4, D5, D6")
    print("Speed: 700ms per step")
    print("Pattern: Accumulative (CH stays ON)")
    print()
    
    # Parse current show data
    print("Reading show2_data.h...")
    content, steps, old_count = parse_show_data(filename)
    print(f"Current step count: {old_count}")
    print(f"Parsed {len(steps)} steps")
    print()
    
    # Find injection point
    injection_time = find_injection_point(steps)
    print(f"Injection point: {injection_time}ms ({injection_time/1000:.1f}s)")
    print()
    
    # Generate running frames for D4, D5, D6 (index 3, 4, 5)
    print("Generating running effect frames...")
    running_frames = generate_running_frames(injection_time, [3, 4, 5])
    print(f"Generated {len(running_frames)} running frames")
    print(f"Duration: {len(running_frames) * 0.7:.1f}s")
    print()
    
    # Insert running effect
    print("Inserting running effect into choreography...")
    new_steps = insert_running_effect(steps, running_frames)
    print(f"New total steps: {len(new_steps)}")
    print()
    
    # Update file
    print("Writing updated show2_data.h...")
    new_count = update_show_file(filename, new_steps)
    print(f"✓ Updated step count: {new_count}")
    print()
    
    print("=== Running Effect Added Successfully ===")
    print(f"Added {len(running_frames)} frames starting at {injection_time}ms")
    print("Decoders D4, D5, D6 now have accumulative running effect!")

if __name__ == '__main__':
    main()
