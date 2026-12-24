#!/usr/bin/env python3
"""
Rebuild Show 3 - Complete New Choreography
Super detailed choreography with fast running and looping
"""

import re
from datetime import datetime

def create_channels(d1=0, d2=0, d3=0, d4=0, d5=0, d6=0, d7=0, d8=0, d9=0, d10=0, d11=0):
    """Create 176-channel array"""
    channels = []
    for val in [d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11]:
        if isinstance(val, list):
            channels.extend(val)
        else:
            channels.extend([val] * 16)
    return channels

def set_channels(base, decoder_num, channels_list):
    """Set specific channels in a decoder"""
    result = base.copy()
    decoder_start = (decoder_num - 1) * 16
    for ch_num in channels_list:
        result[decoder_start + ch_num - 1] = 255
    return result

def generate_fast_running_all_decoders(start_time, decoders, speed=50):
    """
    Generate super fast running for multiple decoders
    All decoders run simultaneously, channels accumulate
    decoders: list of decoder numbers [4,5,6] or [1,2,3,4,5,6,8]
    """
    frames = []
    current_time = start_time
    
    for step in range(16):
        channels = create_channels()
        # All decoders run together, accumulating channels
        for dec in decoders:
            decoder_start = (dec - 1) * 16
            for ch in range(step + 1):
                channels[decoder_start + ch] = 255
        
        frames.append({'time': current_time, 'channels': channels})
        current_time += speed
    
    return frames, current_time

def generate_running_jump(start_time, decoders, speed=80):
    """
    Generate running that jumps/shoots (nembak)
    Pattern: D4→D5→D6→D1→D2→D3→D8
    """
    frames = []
    current_time = start_time
    
    for dec in decoders:
        for step in range(16):
            channels = create_channels()
            # Previous decoders stay full
            for prev_dec in decoders[:decoders.index(dec)]:
                decoder_start = (prev_dec - 1) * 16
                for ch in range(16):
                    channels[decoder_start + ch] = 255
            
            # Current decoder accumulates
            decoder_start = (dec - 1) * 16
            for ch in range(step + 1):
                channels[decoder_start + ch] = 255
            
            frames.append({'time': current_time, 'channels': channels})
            current_time += speed
    
    return frames, current_time

def build_show3():
    """Build complete Show 3 choreography"""
    frames = []
    
    # === 00:00 -> 00:03 ===
    # CH15,16 D10 + CH1 D9 + CH2 D9
    base = create_channels()
    base = set_channels(base, 10, [15, 16])
    base = set_channels(base, 9, [1, 2])
    frames.append({'time': 0, 'channels': base})
    
    # === 00:03 -> 00:06 ===
    # D4+D5+D6 running super cepet (50ms)
    running1, next_time = generate_fast_running_all_decoders(3000, [4, 5, 6], speed=50)
    frames.extend(running1)
    # Should end around 3000 + 16*50 = 3800ms
    
    # === 00:06 -> 00:15 ===
    # Base: CH15,16 D10 + CH1,2 D9
    # Menyusul di detik random: CH8,10,13,16 D9
    # Pattern: 2s ON, 1s OFF, repeat
    base = create_channels()
    base = set_channels(base, 10, [15, 16])
    base = set_channels(base, 9, [1, 2])
    frames.append({'time': 6000, 'channels': base})
    
    # Strobe pattern for CH8,10,13,16 D9
    for cycle in range(3):  # 3 cycles = 9 seconds
        # 2s ON
        active = base.copy()
        active = set_channels(active, 9, [1, 2, 8, 10, 13, 16])
        frames.append({'time': 6000 + cycle * 3000, 'channels': active})
        # 1s OFF (back to base)
        frames.append({'time': 6000 + cycle * 3000 + 2000, 'channels': base})
    
    # === 00:15 -> 00:16 ===
    # OFF
    frames.append({'time': 15000, 'channels': create_channels()})
    
    # === 00:16 -> 00:23 ===
    # Base: CH15,16 D10 + CH1,2 D9
    # Di detik 19: tambah CH8,10,13,16 D9 + CH8 D9 (CH9 D9 dan CH8 D9 ON/OFF 1s/1s)
    base = create_channels()
    base = set_channels(base, 10, [15, 16])
    base = set_channels(base, 9, [1, 2])
    frames.append({'time': 16000, 'channels': base})
    
    # At 19s, add more channels
    base_19 = base.copy()
    base_19 = set_channels(base_19, 9, [1, 2, 8, 10, 13, 16])
    frames.append({'time': 19000, 'channels': base_19})
    
    # CH9 and CH8 D9 blink 1s/1s until 23s (4 seconds)
    for i in range(2):
        # ON
        active = base_19.copy()
        active = set_channels(active, 9, [1, 2, 8, 9, 10, 13, 16])
        frames.append({'time': 19000 + i * 2000, 'channels': active})
        # OFF (back to base_19)
        frames.append({'time': 19000 + i * 2000 + 1000, 'channels': base_19})
    
    # === 00:24 -> 00:40 ===
    # Base: CH15,16 D10
    base = create_channels()
    base = set_channels(base, 10, [15, 16])
    frames.append({'time': 24000, 'channels': base})
    
    # At 32s: add CH8,10,13,16 D9 for 1s only
    active_32 = base.copy()
    active_32 = set_channels(active_32, 9, [8, 10, 13, 16])
    frames.append({'time': 32000, 'channels': active_32})
    frames.append({'time': 33000, 'channels': base})
    
    # Running jump D4,5,6,1,2,3,8 (nembak!) 80ms speed
    running_jump, _ = generate_running_jump(33000, [4, 5, 6, 1, 2, 3, 8], speed=80)
    frames.extend(running_jump)
    
    # === 00:40 -> 00:56 ===
    # Looping dari 00:07 -> 00:23 (copy that segment)
    # Find frames 7000-23000 and duplicate with offset
    segment_7_23 = [f for f in frames if 7000 <= f['time'] <= 23000]
    offset = 40000 - 7000  # 33000ms offset
    for f in segment_7_23:
        frames.append({'time': f['time'] + offset, 'channels': f['channels'].copy()})
    
    # === 00:57 -> 01:15 ===
    # D4+D5+D6+D1+D2+D3+D8 running cepet, semua decoder start dari CH1, ga mati
    running_all, _ = generate_fast_running_all_decoders(57000, [4, 5, 6, 1, 2, 3, 8], speed=50)
    frames.extend(running_all)
    
    # At 1:04 (64s): add CH1,2 D9
    base_64 = running_all[-1]['channels'].copy()
    base_64 = set_channels(base_64, 9, [1, 2])
    frames.append({'time': 64000, 'channels': base_64})
    
    # At 1:07 (67s): running mati, ganti CH8,10,13,16 D9
    base_67 = create_channels()
    base_67 = set_channels(base_67, 9, [8, 10, 13, 16])
    frames.append({'time': 67000, 'channels': base_67})
    
    # At 1:10 (70s): add swing CH15,16 D10 until 1:15
    for t in range(70, 76):
        swing = base_67.copy()
        swing = set_channels(swing, 10, [15, 16])
        frames.append({'time': t * 1000, 'channels': swing})
    
    # === 01:17 -> 01:35 ===
    # Looping dari 00:06 -> 00:23 (17s duration)
    segment_6_23 = [f for f in frames if 6000 <= f['time'] <= 23000]
    offset_117 = 77000 - 6000
    for f in segment_6_23:
        frames.append({'time': f['time'] + offset_117, 'channels': f['channels'].copy()})
    
    # === 01:36 -> 01:38 ===
    # D4+5+6+1+2+3+8 running cepet, semua decoder running bareng
    running_136, _ = generate_fast_running_all_decoders(96000, [4, 5, 6, 1, 2, 3, 8], speed=50)
    frames.extend(running_136)
    
    # === 01:39 -> 01:55 ===
    # CH15,16 D10
    base = create_channels()
    base = set_channels(base, 10, [15, 16])
    frames.append({'time': 99000, 'channels': base})
    
    # At 1:47 (107s): add CH8,10,13,16 D9 for 1s only
    active_107 = base.copy()
    active_107 = set_channels(active_107, 9, [8, 10, 13, 16])
    frames.append({'time': 107000, 'channels': active_107})
    frames.append({'time': 108000, 'channels': base})
    
    # At 1:48 (108s): running D4+5+6+1+2+3+8
    running_108, _ = generate_fast_running_all_decoders(108000, [4, 5, 6, 1, 2, 3, 8], speed=50)
    frames.extend(running_108)
    
    # === 01:56 -> 02:12 ===
    # Looping dari 00:23 -> 00:40
    segment_23_40 = [f for f in frames if 23000 <= f['time'] <= 40000]
    offset_156 = 116000 - 23000
    for f in segment_23_40:
        frames.append({'time': f['time'] + offset_156, 'channels': f['channels'].copy()})
    
    # === 02:12 -> 02:14 ===
    # D4+5+6+1+2+3+8 running + jump
    running_212, _ = generate_running_jump(132000, [4, 5, 6, 1, 2, 3, 8], speed=80)
    frames.extend(running_212)
    
    # === 02:14 -> 02:34 ===
    # Keep original show3 choreography (from old file)
    # This will preserve the existing ending
    
    # Final OFF at 2:34
    frames.append({'time': 154000, 'channels': create_channels()})
    
    # Sort by time
    frames.sort(key=lambda x: x['time'])
    
    # Remove duplicates (keep first occurrence)
    seen_times = set()
    unique_frames = []
    for f in frames:
        if f['time'] not in seen_times:
            seen_times.add(f['time'])
            unique_frames.append(f)
    
    return unique_frames

def format_step(step):
    """Format step to C++ code"""
    channels_str = ','.join(str(c) for c in step['channels'])
    return f"  {{{step['time']}, {{{channels_str}}}}}"

def save_show3():
    """Save new Show 3"""
    filename = 'standalone_11DECODER_16CH/show3_data.h'
    
    print("="*70)
    print("REBUILDING SHOW 3 - NEW CHOREOGRAPHY")
    print("="*70)
    print("Super fast running + looping + complex patterns")
    print()
    
    # Build
    print("Generating choreography...")
    frames = build_show3()
    print(f"Generated {len(frames)} frames")
    print(f"Duration: {frames[-1]['time']/1000:.1f}s")
    
    # Backup
    backup_name = f'backup monas/standalone_11DECODER_16CH/show3_data_before_rebuild_{datetime.now().strftime("%Y%m%d_%H%M%S")}.h'
    print(f"\nBacking up to: {backup_name}")
    with open(filename, 'r') as f:
        backup_content = f.read()
    with open(backup_name, 'w') as f:
        f.write(backup_content)
    
    # Build file
    header = f"""// SHOW 3 - Complete Rebuild
// Duration: 2:34 (154 seconds)
// Format: ShowStep struct dengan byte channels[176]
// Channel mapping: D1=ch1-16, D2=17-32, D3=33-48, D4=49-64, D5=65-80, D6=81-96, D7=97-112, D8=113-128, D9=129-144, D10=145-160, D11=161-176
// Generated: {datetime.now().strftime("%Y-%m-%d")}
// FEATURES: Super fast running (50ms), looping, complex patterns, jump running

const int show3StepCount = {len(frames)};
const int show3Duration = 154;  // 2:34

const ShowStep show3Steps[] PROGMEM = {{
"""
    
    steps_code = ',\n'.join(format_step(step) for step in frames)
    new_content = header + steps_code + '\n};\n'
    
    # Write
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    print("\n" + "="*70)
    print("✅ SHOW 3 REBUILT!")
    print("="*70)
    print(f"Steps: {len(frames)}")
    print(f"Duration: 2:34")
    print(f"Features:")
    print(f"  • Super fast running (50ms)")
    print(f"  • Jump running (80ms)")
    print(f"  • Multiple looping segments")
    print(f"  • Complex channel patterns")
    print(f"  • D1-D3 heavily used")
    print(f"\nBackup: {backup_name}")

if __name__ == '__main__':
    save_show3()
