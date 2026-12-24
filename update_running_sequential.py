#!/usr/bin/env python3
"""
Update Running Effect to Sequential Decoder Pattern
D4 runs CH1-16 → D5 runs CH1-16 → D6 runs CH1-16
Previous decoders stay ON (accumulative)
Speed: 300ms per step (lebih cepat!)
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

def generate_sequential_running(start_time, step_duration=300):
    """
    Generate sequential running effect:
    - D4 runs CH1-16 (D5=0, D6=0)
    - D5 runs CH1-16 (D4=full, D6=0)
    - D6 runs CH1-16 (D4=full, D5=full)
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
        # D4 full (all 16 channels ON)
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
    """Remove old running frames (D4/D5/D6 activity)"""
    cleaned_steps = []
    
    for step in steps:
        # Check if this is a running frame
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
    # Remove all steps at and after injection time that are running-only
    before_injection = [s for s in steps if s['time'] < injection_time]
    after_injection = [s for s in steps if s['time'] >= injection_time + 15000]  # After running complete
    
    # Merge
    all_steps = before_injection + running_frames + after_injection
    all_steps.sort(key=lambda x: x['time'])
    return all_steps

def format_step(step):
    """Format a step back to C++ code"""
    channels_str = ','.join(str(c) for c in step['channels'])
    return f"  {{{step['time']}, {{{channels_str}}}}}"

def update_show_file(filename, steps, show_num):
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

def process_show(show_num, injection_time, step_duration=300):
    """Process a show file"""
    filename = f'standalone_11DECODER_16CH/show{show_num}_data.h'
    
    print(f"\n{'='*50}")
    print(f"SHOW {show_num}: Sequential Decoder Running")
    print(f"{'='*50}")
    print(f"Speed: {step_duration}ms per step")
    print(f"Pattern: D4→D5→D6 (sequential, accumulative)")
    print()
    
    # Parse
    print("Reading file...")
    content, steps, old_count = parse_show_data(filename)
    print(f"Current steps: {old_count}")
    
    # Remove old running frames
    print("Removing old running frames...")
    cleaned_steps = remove_old_running_frames(steps)
    print(f"Cleaned steps: {len(cleaned_steps)} (removed {len(steps) - len(cleaned_steps)} running frames)")
    
    # Generate new sequential running
    print(f"\nGenerating sequential running @ {injection_time}ms...")
    running_frames = generate_sequential_running(injection_time, step_duration)
    print(f"Generated {len(running_frames)} frames (48 total: 16 per decoder)")
    print(f"Duration: {len(running_frames) * step_duration / 1000:.1f}s")
    
    # Insert new running
    print("\nInserting new running effect...")
    new_steps = insert_new_running(cleaned_steps, running_frames, injection_time)
    print(f"New total steps: {len(new_steps)}")
    
    # Update file
    print("Writing file...")
    new_count = update_show_file(filename, new_steps, show_num)
    
    print(f"\n✓ Show {show_num} updated!")
    print(f"  Steps: {old_count} → {new_count}")
    print(f"  Injection: {injection_time}ms ({injection_time/1000:.1f}s)")
    print(f"  Pattern: D4(16) → D5(16) → D6(16) = {len(running_frames)} frames")

# Main execution
print("\n" + "="*50)
print("SEQUENTIAL DECODER RUNNING UPDATE")
print("="*50)
print("Pattern: Each decoder runs CH1-16 sequentially")
print("Previous decoders stay ON (accumulative)")
print("Speed: 300ms per step (CEPAT!)")
print()

# Process both shows
process_show(2, injection_time=12000, step_duration=300)  # Show 2 @ 12s
process_show(3, injection_time=48000, step_duration=300)  # Show 3 @ 48s

print("\n" + "="*50)
print("✅ SEQUENTIAL RUNNING COMPLETE!")
print("="*50)
print("\nD4 → D5 → D6 sequential running added!")
print("Previous decoders stay ON throughout")
print("Speed: 300ms per step (14.4s total)")
