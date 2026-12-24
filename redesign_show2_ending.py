#!/usr/bin/env python3
"""
Redesign Show 2 Ending - Replace Boring Section with Dynamic Choreography
User wants: combo effects + fast running (faster than 150ms)
Section to replace: 133s to 180s (47 seconds of boring static state)
"""

import re
from datetime import datetime

def parse_show_data(filename):
    """Parse show data file"""
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract all steps
    steps = []
    step_pattern = r'\{(\d+),\s*\{([^}]+)\}\}'
    for match in re.finditer(step_pattern, content):
        time_ms = int(match.group(1))
        channels_str = match.group(2)
        channels = [int(x.strip()) for x in channels_str.split(',')]
        steps.append({'time': time_ms, 'channels': channels})
    
    return content, steps

def create_channels(d1=0, d2=0, d3=0, d4=0, d5=0, d6=0, d7=0, d8=0, d9=0, d10=0, d11=0):
    """Create 176-channel array with decoder values"""
    channels = []
    for val in [d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11]:
        if isinstance(val, int):
            channels.extend([val] * 16)
        else:
            channels.extend(val)
    return channels

def generate_fast_running(start_time, speed=100):
    """
    Generate FAST running effect D4→D5→D6
    Speed: 100ms per step (user wants faster than 150ms!)
    Pattern: accumulative, channels don't turn off
    Returns: frames covering D4, D5, D6 sequential running
    """
    frames = []
    current_time = start_time
    
    # Phase 1: D4 running (16 steps)
    for step in range(16):
        channels = create_channels()
        # D4 accumulative
        for ch in range(step + 1):
            channels[48 + ch] = 255  # D4 channels 49-64
        frames.append({'time': current_time, 'channels': channels})
        current_time += speed
    
    # Phase 2: D5 running (16 steps, D4 stays full)
    for step in range(16):
        channels = create_channels()
        # D4 full
        for ch in range(16):
            channels[48 + ch] = 255
        # D5 accumulative
        for ch in range(step + 1):
            channels[64 + ch] = 255  # D5 channels 65-80
        frames.append({'time': current_time, 'channels': channels})
        current_time += speed
    
    # Phase 3: D6 running (16 steps, D4+D5 stay full)
    for step in range(16):
        channels = create_channels()
        # D4 full
        for ch in range(16):
            channels[48 + ch] = 255
        # D5 full
        for ch in range(16):
            channels[64 + ch] = 255
        # D6 accumulative
        for ch in range(step + 1):
            channels[80 + ch] = 255  # D6 channels 81-96
        frames.append({'time': current_time, 'channels': channels})
        current_time += speed
    
    return frames, current_time

def generate_new_ending():
    """
    Generate new ending choreography (133s to 180s = 47 seconds)
    Design:
    - 133.0s - 137.8s: Running effect D4→D5→D6 @ 100ms (4.8s total)
    - 138.0s - 142.0s: Combo 1 - D1,D2,D3 full blast (4s)
    - 142.5s - 145.0s: Running effect again @ 100ms (2.5s)
    - 145.5s - 149.5s: Combo 2 - Alternating D1,D3,D5 / D2,D4,D6 (4s)
    - 150.0s - 154.8s: Running effect again @ 100ms (4.8s)
    - 155.0s - 159.0s: Combo 3 - All decoders wave pattern (4s)
    - 159.5s - 164.3s: Running effect again @ 100ms (4.8s)
    - 164.5s - 170.0s: Combo 4 - D1-D6 + D8 full blast strobe (5.5s)
    - 170.5s - 175.3s: Running effect again @ 100ms (4.8s)
    - 175.5s - 179.5s: Combo 5 - ALL decoders full final blast (4s)
    - 180.0s: OFF (ending)
    """
    new_frames = []
    
    # Segment 1: Running @ 133.0s
    running1, next_time = generate_fast_running(133000, speed=100)
    new_frames.extend(running1)
    # running1 ends at 133000 + 48*100 = 137800ms
    
    # Segment 2: Combo 1 - D1,D2,D3 full blast (138.0s - 142.0s)
    new_frames.append({
        'time': 138000,
        'channels': create_channels(d1=255, d2=255, d3=255)
    })
    
    # Segment 3: Running @ 142.5s (short version, 25 steps = 2.5s)
    frames = []
    current_time = 142500
    for step in range(25):
        decoder = (step // 8) + 4  # D4, D5, D6
        ch_in_decoder = step % 8
        channels = create_channels()
        # Accumulative pattern
        if decoder >= 4:
            for ch in range(16):
                channels[48 + ch] = 255  # D4
        if decoder >= 5:
            for ch in range(16):
                channels[64 + ch] = 255  # D5
        if decoder >= 6:
            for ch in range(ch_in_decoder + 1):
                channels[80 + ch] = 255  # D6
        frames.append({'time': current_time, 'channels': channels})
        current_time += 100
    new_frames.extend(frames)
    
    # Segment 4: Combo 2 - Alternating pattern (145.5s - 149.5s)
    # Alternate every 500ms
    for i in range(8):
        if i % 2 == 0:
            # D1,D3,D5
            new_frames.append({
                'time': 145500 + i * 500,
                'channels': create_channels(d1=255, d3=255, d5=255)
            })
        else:
            # D2,D4,D6
            new_frames.append({
                'time': 145500 + i * 500,
                'channels': create_channels(d2=255, d4=255, d6=255)
            })
    
    # Segment 5: Running @ 150.0s (full)
    running2, _ = generate_fast_running(150000, speed=100)
    new_frames.extend(running2)
    
    # Segment 6: Combo 3 - Wave pattern (155.0s - 159.0s)
    # D1→D2→D3→D4→D5→D6, cycle 4 times @ 250ms each
    decoders = [1, 2, 3, 4, 5, 6]
    for cycle in range(4):
        for d in decoders:
            new_frames.append({
                'time': 155000 + (cycle * 6 + decoders.index(d)) * 250,
                'channels': create_channels(**{f'd{d}': 255})
            })
    
    # Segment 7: Running @ 159.5s (full)
    running3, _ = generate_fast_running(159500, speed=100)
    new_frames.extend(running3)
    
    # Segment 8: Combo 4 - Full blast strobe (164.5s - 170.0s)
    # D1-D6 + D8 strobe @ 300ms
    for i in range(18):
        if i % 2 == 0:
            new_frames.append({
                'time': 164500 + i * 300,
                'channels': create_channels(d1=255, d2=255, d3=255, d4=255, d5=255, d6=255, d8=255)
            })
        else:
            new_frames.append({
                'time': 164500 + i * 300,
                'channels': create_channels()  # OFF
            })
    
    # Segment 9: Running @ 170.5s (full)
    running4, _ = generate_fast_running(170500, speed=100)
    new_frames.extend(running4)
    
    # Segment 10: Combo 5 - ALL full final blast (175.5s - 179.5s)
    # Build up intensity
    for i, intensity in enumerate([128, 180, 220, 255]):
        new_frames.append({
            'time': 175500 + i * 1000,
            'channels': create_channels(
                d1=intensity, d2=intensity, d3=intensity, 
                d4=intensity, d5=intensity, d6=intensity,
                d8=intensity, d9=intensity, d10=intensity, d11=intensity
            )
        })
    
    # Final: OFF @ 180.0s
    new_frames.append({
        'time': 180000,
        'channels': create_channels()  # All OFF
    })
    
    # Sort by time
    new_frames.sort(key=lambda x: x['time'])
    return new_frames

def format_step(step):
    """Format step to C++ code"""
    channels_str = ','.join(str(c) for c in step['channels'])
    return f"  {{{step['time']}, {{{channels_str}}}}}"

def update_show2():
    """Update Show 2 with new ending"""
    filename = 'standalone_11DECODER_16CH/show2_data.h'
    
    print("="*70)
    print("REDESIGNING SHOW 2 ENDING")
    print("="*70)
    print("Replacing: 133s - 180s (47 second boring section)")
    print("With: Combo effects + Fast running (100ms per step)")
    print()
    
    # Parse current show
    content, steps = parse_show_data(filename)
    print(f"Current steps: {len(steps)}")
    
    # Keep steps before 133s
    keep_steps = [s for s in steps if s['time'] < 133000]
    print(f"Keeping first {len(keep_steps)} steps (before 133s)")
    
    # Generate new ending
    print("\nGenerating new dynamic ending...")
    new_ending = generate_new_ending()
    print(f"Generated {len(new_ending)} new ending steps")
    
    # Merge
    all_steps = keep_steps + new_ending
    all_steps.sort(key=lambda x: x['time'])
    
    print(f"\nNew total: {len(all_steps)} steps")
    
    # Backup original
    backup_name = f'backup monas/standalone_11DECODER_16CH/show2_data_before_ending_redesign_{datetime.now().strftime("%Y%m%d_%H%M%S")}.h'
    print(f"\nBacking up to: {backup_name}")
    with open(filename, 'r') as f:
        backup_content = f.read()
    with open(backup_name, 'w') as f:
        f.write(backup_content)
    
    # Build new file
    header = f"""// SHOW 2 - Full Choreography (DECODER-BASED)
// Duration: 3:00 (180 seconds)
// Format: ShowStep struct dengan byte channels[176]
// Channel mapping: D1=ch1-16, D2=17-32, D3=33-48, D4=49-64, D5=65-80, D6=81-96, D7=97-112, D8=113-128, D9=129-144, D10=145-160, D11=161-176
// Generated: {datetime.now().strftime("%Y-%m-%d")}
// ENDING REDESIGNED: Combo effects + Fast running (100ms)

const int show2StepCount = {len(all_steps)};
const int show2Duration = 180;  // 3:00 (180 seconds)

const ShowStep show2Steps[] PROGMEM = {{
"""
    
    steps_code = ',\n'.join(format_step(step) for step in all_steps)
    
    new_content = header + steps_code + '\n};\n'
    
    # Write new file
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    print("\n" + "="*70)
    print("✅ SHOW 2 ENDING REDESIGNED!")
    print("="*70)
    print(f"Steps: {len(steps)} → {len(all_steps)}")
    print(f"Ending section: 133s - 180s (47 seconds)")
    print(f"Features:")
    print(f"  • Fast running D4→D5→D6 @ 100ms (5 occurrences)")
    print(f"  • Combo effects (alternating, wave, strobe patterns)")
    print(f"  • Dynamic variety throughout")
    print(f"  • Final blast before ending")
    print(f"\nBackup: {backup_name}")

# Main execution
if __name__ == '__main__':
    update_show2()
