#!/usr/bin/env python3
"""
Extend Show 2 duration by 3 seconds (3:00 → 3:03)
Add extra choreography from 3:00 to 3:03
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

def format_step(step):
    """Format step to C++ code"""
    channels_str = ','.join(str(c) for c in step['channels'])
    return f"  {{{step['time']}, {{{channels_str}}}}}"

def extend_to_303():
    """Extend Show 2 from 3:00 to 3:03"""
    filename = 'standalone_11DECODER_16CH/show2_data.h'
    
    print("="*70)
    print("EXTENDING SHOW 2 DURATION")
    print("="*70)
    print("From: 3:00 (180s)")
    print("To: 3:03 (183s)")
    print("Adding: 3 seconds extra choreography")
    print()
    
    # Parse current show
    content, steps = parse_show_data(filename)
    print(f"Current steps: {len(steps)}")
    print(f"Current ending: {steps[-1]['time']/1000:.1f}s")
    
    # Remove the final OFF step at 180s
    if steps[-1]['time'] == 180000:
        steps = steps[:-1]
        print(f"Removed final OFF step, now {len(steps)} steps")
    
    # Add 3 seconds of extra choreography (180s - 183s)
    extra_choreo = []
    
    # 3:00.0 - 3:00.5: ALL decoders FULL blast
    extra_choreo.append({
        'time': 180000,
        'channels': create_channels(d1=255, d2=255, d3=255, d4=255, d5=255, d6=255, d7=0, d8=255, d9=255, d10=255, d11=255)
    })
    
    # 3:00.5 - 3:01.0: Strobe fast (100ms intervals)
    for i in range(5):
        if i % 2 == 0:
            extra_choreo.append({
                'time': 180500 + i * 100,
                'channels': create_channels(d1=255, d2=255, d3=255, d4=255, d5=255, d6=255, d8=255)
            })
        else:
            extra_choreo.append({
                'time': 180500 + i * 100,
                'channels': create_channels()  # OFF
            })
    
    # 3:01.0 - 3:01.5: ALL FULL again
    extra_choreo.append({
        'time': 181000,
        'channels': create_channels(d1=255, d2=255, d3=255, d4=255, d5=255, d6=255, d8=255, d9=255, d10=255, d11=255)
    })
    
    # 3:01.5 - 3:02.0: Fade down in steps
    for i, intensity in enumerate([200, 150, 100, 50]):
        extra_choreo.append({
            'time': 181500 + i * 125,
            'channels': create_channels(
                d1=intensity, d2=intensity, d3=intensity, 
                d4=intensity, d5=intensity, d6=intensity,
                d8=intensity, d9=intensity, d10=intensity, d11=intensity
            )
        })
    
    # 3:02.0 - 3:02.5: Quick strobe before final
    for i in range(5):
        if i % 2 == 0:
            extra_choreo.append({
                'time': 182000 + i * 100,
                'channels': create_channels(d1=255, d2=255, d3=255, d4=255, d5=255, d6=255)
            })
        else:
            extra_choreo.append({
                'time': 182000 + i * 100,
                'channels': create_channels()
            })
    
    # 3:02.5 - 3:03.0: Final blast then OFF
    extra_choreo.append({
        'time': 182500,
        'channels': create_channels(d1=255, d2=255, d3=255, d4=255, d5=255, d6=255, d8=255, d9=255, d10=255, d11=255)
    })
    
    # 3:03.0: OFF
    extra_choreo.append({
        'time': 183000,
        'channels': create_channels()  # All OFF
    })
    
    # Merge
    all_steps = steps + extra_choreo
    all_steps.sort(key=lambda x: x['time'])
    
    print(f"\nAdded {len(extra_choreo)} extra steps")
    print(f"New total: {len(all_steps)} steps")
    print(f"New ending: {all_steps[-1]['time']/1000:.1f}s (3:03)")
    
    # Backup
    backup_name = f'backup monas/standalone_11DECODER_16CH/show2_data_before_extend_303_{datetime.now().strftime("%Y%m%d_%H%M%S")}.h'
    print(f"\nBacking up to: {backup_name}")
    with open(filename, 'r') as f:
        backup_content = f.read()
    with open(backup_name, 'w') as f:
        f.write(backup_content)
    
    # Build new file
    header = f"""// SHOW 2 - Full Choreography (DECODER-BASED)
// Duration: 3:03 (183 seconds)
// Format: ShowStep struct dengan byte channels[176]
// Channel mapping: D1=ch1-16, D2=17-32, D3=33-48, D4=49-64, D5=65-80, D6=81-96, D7=97-112, D8=113-128, D9=129-144, D10=145-160, D11=161-176
// Generated: {datetime.now().strftime("%Y-%m-%d")}
// ENDING REDESIGNED: Combo effects + Fast running (100ms) + Extended to 3:03

const int show2StepCount = {len(all_steps)};
const int show2Duration = 183;  // 3:03 (183 seconds)

const ShowStep show2Steps[] PROGMEM = {{
"""
    
    steps_code = ',\n'.join(format_step(step) for step in all_steps)
    
    new_content = header + steps_code + '\n};\n'
    
    # Write
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    print("\n" + "="*70)
    print("✅ SHOW 2 EXTENDED TO 3:03!")
    print("="*70)
    print(f"Steps: {len(steps)} → {len(all_steps)}")
    print(f"Duration: 3:00 → 3:03 (+3 seconds)")
    print(f"\nExtra choreography (3:00 - 3:03):")
    print(f"  • 3:00.0 - 3:00.5: ALL FULL blast")
    print(f"  • 3:00.5 - 3:01.0: Fast strobe")
    print(f"  • 3:01.0 - 3:01.5: ALL FULL again")
    print(f"  • 3:01.5 - 3:02.0: Fade down")
    print(f"  • 3:02.0 - 3:02.5: Quick strobe")
    print(f"  • 3:02.5 - 3:03.0: Final blast → OFF")
    print(f"\nBackup: {backup_name}")

if __name__ == '__main__':
    extend_to_303()
