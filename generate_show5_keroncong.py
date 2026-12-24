#!/usr/bin/env python3
"""
Generate Show 5: KERONCONG KEMAYORAN Choreography
Duration: 2:49 (169 seconds)
Running: 50ms (konsep cepat)
Jump: 80ms (loncat-loncat)
"""

import datetime

# Channel mapping untuk 11 decoders × 16 channels = 176 channels
def get_channel_index(decoder, channel):
    """Convert decoder + channel to DMX channel index (0-175)"""
    return (decoder - 1) * 16 + (channel - 1)

def channels_to_array(channel_dict):
    """Convert channel dictionary to 176-byte array"""
    arr = [0] * 176
    for (dec, ch), val in channel_dict.items():
        idx = get_channel_index(dec, ch)
        arr[idx] = val
    return arr

def add_channels(base, new):
    """Add new channels to base dictionary"""
    result = base.copy()
    result.update(new)
    return result

def generate_running_fast(start_time, duration, base_channels=None):
    """
    Generate fast running effect D4→D5→D6→D1→D2→D3→D8
    Running konsep: accumulative (ga mati channel sebelumnya)
    Speed: 50ms per step
    """
    steps = []
    decoders = [4, 5, 6, 1, 2, 3, 8]
    step_duration = 0.05  # 50ms
    
    if base_channels is None:
        base_channels = {}
    
    current_time = start_time
    active_channels = base_channels.copy()
    
    for decoder in decoders:
        for ch in range(1, 17):  # 16 channels
            # Add this channel (accumulative)
            active_channels[(decoder, ch)] = 255
            
            if current_time >= start_time + duration:
                break
                
            steps.append({
                'time': current_time,
                'channels': channels_to_array(active_channels),
                'comment': f'Running D{decoder} CH{ch}'
            })
            
            current_time += step_duration
        
        if current_time >= start_time + duration:
            break
    
    return steps

def generate_jump_running(start_time, duration):
    """
    Generate jump/loncat running D4→D5→D6→D1→D2→D3→D8
    Speed: 80ms (lebih lambat dari running biasa)
    Pattern: loncat-loncat (not accumulative)
    """
    steps = []
    decoders = [4, 5, 6, 1, 2, 3, 8]
    step_duration = 0.08  # 80ms
    
    current_time = start_time
    
    for decoder in decoders:
        # Jump: semua 16 channels nyala sekaligus untuk decoder ini
        channels = {}
        for ch in range(1, 17):
            channels[(decoder, ch)] = 255
        
        if current_time >= start_time + duration:
            break
        
        steps.append({
            'time': current_time,
            'channels': channels_to_array(channels),
            'comment': f'Jump D{decoder} all channels'
        })
        
        current_time += step_duration
    
    return steps

def main():
    print("🎵 Generating Show 5: KERONCONG KEMAYORAN")
    print("=" * 60)
    
    steps = []
    
    # 00:01 - 00:04: CH9,8 D9 + CH15,16 D10
    steps.append({
        'time': 1.0,
        'channels': channels_to_array({
            (9, 9): 255, (9, 8): 255,
            (10, 15): 255, (10, 16): 255
        }),
        'comment': '00:01 CH9,8 D9 + CH15,16 D10'
    })
    
    # 00:05 - 00:09: Same + nyusul 00:07
    steps.append({
        'time': 5.0,
        'channels': channels_to_array({
            (9, 9): 255, (9, 8): 255,
            (10, 15): 255, (10, 16): 255
        }),
        'comment': '00:05'
    })
    
    steps.append({
        'time': 7.0,
        'channels': channels_to_array({
            (9, 9): 255, (9, 8): 255, (9, 1): 255, (9, 2): 255,
            (10, 15): 255, (10, 16): 255
        }),
        'comment': '00:07 + CH1,2 D9'
    })
    
    # 00:09 - 00:15: Running fast D4,5,6,1,2,3,8
    running_steps = generate_running_fast(9.0, 6.0)
    steps.extend(running_steps)
    
    # 00:15 - 00:17: CH15,16 D10 + CH16 D8 + CH11,12 D9
    steps.append({
        'time': 15.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255,
            (9, 11): 255, (9, 12): 255
        }),
        'comment': '00:15'
    })
    
    # 00:17 - 00:21: Running + CH1,2,9,8 D9
    base_ch = {
        (9, 1): 255, (9, 2): 255, (9, 9): 255, (9, 8): 255
    }
    running_steps = generate_running_fast(17.0, 4.0, base_ch)
    steps.extend(running_steps)
    
    # 00:22 - 00:27: CH9,8 D9 + CH15,16 D10
    steps.append({
        'time': 22.0,
        'channels': channels_to_array({
            (9, 9): 255, (9, 8): 255,
            (10, 15): 255, (10, 16): 255
        }),
        'comment': '00:22'
    })
    
    # 00:27 - 00:33: CH15,16 D10 + CH11,12 D9 + nyusul 00:29
    steps.append({
        'time': 27.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 11): 255, (9, 12): 255
        }),
        'comment': '00:27'
    })
    
    steps.append({
        'time': 29.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 11): 255, (9, 12): 255,
            (9, 10): 255, (9, 13): 255, (9, 16): 255,
            (9, 9): 255, (9, 8): 255
        }),
        'comment': '00:29 + CH10,13,16,9,8 D9'
    })
    
    # 00:33 - 00:40: CH15,16 D10 + CH16 D8 + CH1,2 D9 + nyusul 00:36 & 00:38
    steps.append({
        'time': 33.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255,
            (9, 1): 255, (9, 2): 255
        }),
        'comment': '00:33'
    })
    
    # 00:36: Running
    base_ch = {
        (10, 15): 255, (10, 16): 255,
        (8, 16): 255,
        (9, 1): 255, (9, 2): 255
    }
    running_steps = generate_running_fast(36.0, 2.0, base_ch)
    steps.extend(running_steps)
    
    # 00:38: + CH10,13,16,9,8 D9
    steps.append({
        'time': 38.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255,
            (9, 1): 255, (9, 2): 255,
            (9, 10): 255, (9, 13): 255, (9, 16): 255,
            (9, 9): 255, (9, 8): 255
        }),
        'comment': '00:38 + susulan'
    })
    
    # 00:40: OFF
    steps.append({
        'time': 40.0,
        'channels': channels_to_array({}),
        'comment': '00:40 OFF'
    })
    
    # 00:41 - 00:51: CH9,8 D9 + CH15,16 D10 + nyusul 00:46 & 00:48
    steps.append({
        'time': 41.0,
        'channels': channels_to_array({
            (9, 9): 255, (9, 8): 255,
            (10, 15): 255, (10, 16): 255
        }),
        'comment': '00:41'
    })
    
    steps.append({
        'time': 46.0,
        'channels': channels_to_array({
            (9, 9): 255, (9, 8): 255,
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255
        }),
        'comment': '00:46 + CH1,2 D9'
    })
    
    steps.append({
        'time': 48.0,
        'channels': channels_to_array({
            (9, 9): 255, (9, 8): 255,
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255,
            (9, 10): 255, (9, 13): 255, (9, 16): 255
        }),
        'comment': '00:48 + CH10,13,16 D9'
    })
    
    # 00:51: OFF
    steps.append({
        'time': 51.0,
        'channels': channels_to_array({}),
        'comment': '00:51 OFF'
    })
    
    # 00:51 - 00:55: Running + CH16 D8
    base_ch = {(8, 16): 255}
    running_steps = generate_running_fast(51.0, 4.0, base_ch)
    steps.extend(running_steps)
    
    # 00:55 - 01:04: CH15,16 D10 + CH1,2 D9 + nyusul 00:59 & 01:02
    steps.append({
        'time': 55.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255
        }),
        'comment': '00:55'
    })
    
    steps.append({
        'time': 59.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255,
            (9, 9): 255, (9, 8): 255
        }),
        'comment': '00:59 + CH9,8 D9'
    })
    
    steps.append({
        'time': 62.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255,
            (9, 9): 255, (9, 8): 255,
            (9, 10): 255, (9, 13): 255, (9, 16): 255
        }),
        'comment': '01:02 + CH10,13,16 D9'
    })
    
    # 01:04: OFF
    steps.append({
        'time': 64.0,
        'channels': channels_to_array({}),
        'comment': '01:04 OFF - START SECTION FOR LOOP'
    })
    
    # === 01:05 - 01:33 SECTION (WILL BE LOOPED LATER) ===
    loop_start_time = 65.0
    loop_start_index = len(steps)
    
    # 01:05 - 01:12: CH15,16 D10 + CH1,2 D9 + nyusul 01:07
    steps.append({
        'time': 65.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255
        }),
        'comment': '01:05'
    })
    
    steps.append({
        'time': 67.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255,
            (8, 16): 255,
            (9, 9): 255, (9, 8): 255
        }),
        'comment': '01:07 + CH16 D8 + CH9,8 D9'
    })
    
    # 01:12: OFF
    steps.append({
        'time': 72.0,
        'channels': channels_to_array({}),
        'comment': '01:12 OFF'
    })
    
    # 01:13 - 01:21: CH15,16 D10 + CH1,2 D9 + Running + nyusul 01:17
    steps.append({
        'time': 73.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255
        }),
        'comment': '01:13'
    })
    
    base_ch = {
        (10, 15): 255, (10, 16): 255,
        (9, 1): 255, (9, 2): 255
    }
    running_steps = generate_running_fast(73.0, 4.0, base_ch)
    steps.extend(running_steps)
    
    steps.append({
        'time': 77.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (9, 1): 255, (9, 2): 255,
            (8, 16): 255,
            (9, 9): 255, (9, 8): 255
        }),
        'comment': '01:17 + CH16 D8 + CH9,8 D9'
    })
    
    # 01:21: OFF
    steps.append({
        'time': 81.0,
        'channels': channels_to_array({}),
        'comment': '01:21 OFF - END SECTION FOR LOOP'
    })
    
    loop_end_index = len(steps)
    
    # 01:21 - 01:25: Jump/loncat running
    jump_steps = generate_jump_running(81.0, 4.0)
    steps.extend(jump_steps)
    
    # 01:25 - 01:30: CH15,16 D10 + CH16 D8 + nyusul 01:28
    steps.append({
        'time': 85.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255
        }),
        'comment': '01:25'
    })
    
    steps.append({
        'time': 88.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255,
            (9, 1): 255, (9, 2): 255,
            (9, 11): 255, (9, 12): 255
        }),
        'comment': '01:28 + CH1,2,11,12 D9'
    })
    
    # 01:30: OFF
    steps.append({
        'time': 90.0,
        'channels': channels_to_array({}),
        'comment': '01:30 OFF'
    })
    
    # 01:30 - 01:33: Running fast
    running_steps = generate_running_fast(90.0, 3.0)
    steps.extend(running_steps)
    
    # 01:34 - 01:38: CH15,16 D10 + CH16 D8 + CH11,12 D9
    steps.append({
        'time': 94.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255,
            (9, 11): 255, (9, 12): 255
        }),
        'comment': '01:34'
    })
    
    # 01:38 - 01:43: Running + CH16 D8
    base_ch = {(8, 16): 255}
    running_steps = generate_running_fast(98.0, 5.0, base_ch)
    steps.extend(running_steps)
    
    # 01:44 - 01:49: Running + nyusul 01:45
    running_steps = generate_running_fast(104.0, 1.0)
    steps.extend(running_steps)
    
    steps.append({
        'time': 105.0,
        'channels': channels_to_array({
            (9, 10): 255, (9, 13): 255, (9, 16): 255
        }),
        'comment': '01:45 + CH10,13,16 D9'
    })
    
    # Continue running
    base_ch = {(9, 10): 255, (9, 13): 255, (9, 16): 255}
    running_steps = generate_running_fast(105.0, 4.0, base_ch)
    steps.extend(running_steps)
    
    # 01:50 - 01:57: CH15,16 D10 + CH16 D8 + CH11,12 D9 + nyusul 01:52 & 01:55
    steps.append({
        'time': 110.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255,
            (9, 11): 255, (9, 12): 255
        }),
        'comment': '01:50'
    })
    
    steps.append({
        'time': 112.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255,
            (9, 11): 255, (9, 12): 255,
            (9, 10): 255, (9, 13): 255, (9, 16): 255
        }),
        'comment': '01:52 + CH10,13,16 D9'
    })
    
    base_ch = {
        (10, 15): 255, (10, 16): 255,
        (8, 16): 255,
        (9, 11): 255, (9, 12): 255,
        (9, 10): 255, (9, 13): 255, (9, 16): 255
    }
    running_steps = generate_running_fast(115.0, 2.0, base_ch)
    steps.extend(running_steps)
    
    # 01:57: OFF
    steps.append({
        'time': 117.0,
        'channels': channels_to_array({}),
        'comment': '01:57 OFF - START LOOP'
    })
    
    # === 01:57 - 02:29 LOOPING FROM 01:04-01:33 ===
    # Copy steps from loop_start_index to loop_end_index
    # Adjust time offset: original 01:04 (64s) → new 01:57 (117s) = +53s
    time_offset = 117.0 - 64.0
    
    for i in range(loop_start_index, loop_end_index):
        original_step = steps[i]
        new_step = {
            'time': original_step['time'] + time_offset,
            'channels': original_step['channels'].copy(),
            'comment': f"LOOP {original_step['comment']}"
        }
        steps.append(new_step)
    
    # 02:30 - 02:37: CH15,16 D10 + CH16 D8 + CH11,12 D9
    steps.append({
        'time': 150.0,
        'channels': channels_to_array({
            (10, 15): 255, (10, 16): 255,
            (8, 16): 255,
            (9, 11): 255, (9, 12): 255
        }),
        'comment': '02:30'
    })
    
    # 02:37 - 02:49: CH10,13,16 D9
    steps.append({
        'time': 157.0,
        'channels': channels_to_array({
            (9, 10): 255, (9, 13): 255, (9, 16): 255
        }),
        'comment': '02:37 ending'
    })
    
    # 02:49: OFF (END)
    steps.append({
        'time': 169.0,
        'channels': channels_to_array({}),
        'comment': '02:49 END'
    })
    
    # Sort by time
    steps.sort(key=lambda x: x['time'])
    
    print(f"\n✅ Total steps: {len(steps)}")
    print(f"✅ Duration: {steps[-1]['time']} seconds (2:49)")
    
    # Generate C header file
    output_file = "standalone_11DECODER_16CH/show5_data.h"
    
    with open(output_file, 'w') as f:
        f.write("/*\n")
        f.write(" * SHOW 5: KERONCONG KEMAYORAN\n")
        f.write(" * Duration: 2:49 (169 seconds)\n")
        f.write(f" * Total Steps: {len(steps)}\n")
        f.write(" * Generated: " + datetime.datetime.now().strftime("%Y-%m-%d %H:%M:%S") + "\n")
        f.write(" * \n")
        f.write(" * Features:\n")
        f.write(" *   - Fast running D4,5,6,1,2,3,8 @ 50ms\n")
        f.write(" *   - Jump running @ 80ms (01:21-01:25)\n")
        f.write(" *   - Looping section (01:57-02:29 from 01:04-01:33)\n")
        f.write(" *   - Channel patterns on D9, D10, D8\n")
        f.write(" */\n\n")
        
        f.write("#ifndef SHOW5_DATA_H\n")
        f.write("#define SHOW5_DATA_H\n\n")
        
        f.write("#include <Arduino.h>\n\n")
        
        # Write duration and step count
        f.write(f"const int show5Duration = 169;  // 2:49\n")
        f.write(f"const int show5StepCount = {len(steps)};\n\n")
        
        # Write steps array
        f.write("const ShowStep show5Steps[] PROGMEM = {\n")
        
        for i, step in enumerate(steps):
            f.write("  { ")
            f.write(f"{int(step['time'] * 1000)}UL, {{")
            
            # Write channel data (176 channels)
            for j in range(176):
                if j > 0 and j % 16 == 0:
                    f.write("\n    ")
                f.write(f"{step['channels'][j]}")
                if j < 175:
                    f.write(",")
            
            f.write("} }")
            
            if i < len(steps) - 1:
                f.write(",")
            
            # Add comment
            f.write(f"  // {step['comment']}\n")
        
        f.write("};\n\n")
        f.write("#endif\n")
    
    print(f"\n✅ File generated: {output_file}")
    print("\nShow 5 Summary:")
    print("=" * 60)
    print(f"Duration: 2:49 (169 seconds)")
    print(f"Total Steps: {len(steps)}")
    print(f"Running Speed: 50ms (fast)")
    print(f"Jump Speed: 80ms (loncat-loncat)")
    print(f"Looping: 01:57-02:29 (from 01:04-01:33)")
    print("=" * 60)

if __name__ == "__main__":
    main()
