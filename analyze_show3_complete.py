#!/usr/bin/env python3
"""
Analyze Show 3 Complete Choreography
Show all steps with descriptions
"""

import re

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
    
    return steps

def describe_step(step):
    """Describe what's happening in a step"""
    # Analyze which decoders are active
    active_decoders = []
    
    for d in range(11):
        decoder_start = d * 16
        decoder_end = decoder_start + 16
        decoder_channels = step['channels'][decoder_start:decoder_end]
        
        active_count = sum(1 for c in decoder_channels if c > 0)
        
        if active_count > 0:
            # Check pattern
            if all(c == 255 for c in decoder_channels):
                active_decoders.append(f"D{d+1}(FULL)")
            elif active_count == 16:
                avg = sum(decoder_channels) // 16
                active_decoders.append(f"D{d+1}({avg})")
            else:
                # Partial channels
                on_channels = [i+1 for i, c in enumerate(decoder_channels) if c > 0]
                if len(on_channels) <= 3:
                    active_decoders.append(f"D{d+1}(ch{','.join(map(str, on_channels))})")
                else:
                    active_decoders.append(f"D{d+1}({active_count}ch)")
    
    if not active_decoders:
        return "ALL OFF"
    
    return ", ".join(active_decoders)

def detect_pattern(steps, start_idx, window=5):
    """Detect if there's a pattern (running, strobe, etc)"""
    if start_idx + window > len(steps):
        return None
    
    window_steps = steps[start_idx:start_idx+window]
    
    # Check for running pattern (D4, D5, D6)
    d4_activity = []
    d5_activity = []
    d6_activity = []
    
    for step in window_steps:
        d4_active = sum(1 for c in step['channels'][48:64] if c > 0)
        d5_active = sum(1 for c in step['channels'][64:80] if c > 0)
        d6_active = sum(1 for c in step['channels'][80:96] if c > 0)
        
        d4_activity.append(d4_active)
        d5_activity.append(d5_active)
        d6_activity.append(d6_active)
    
    # Check if running (accumulative increase)
    if all(d4_activity[i] <= d4_activity[i+1] for i in range(len(d4_activity)-1)):
        if max(d4_activity) > 0:
            return "RUNNING"
    
    return None

def analyze_show3():
    """Analyze Show 3 choreography"""
    filename = 'standalone_11DECODER_16CH/show3_data.h'
    
    steps = parse_show_data(filename)
    
    print("="*80)
    print("SHOW 3 - COMPLETE CHOREOGRAPHY ANALYSIS")
    print("="*80)
    print(f"Total Steps: {len(steps)}")
    print(f"Duration: {steps[-1]['time']/1000:.1f}s ({int(steps[-1]['time']/60000)}:{int((steps[-1]['time']%60000)/1000):02d})")
    print()
    
    # Find segments with long duration
    print("="*80)
    print("TIMELINE (All Steps)")
    print("="*80)
    
    prev_time = None
    running_segment = False
    running_start = None
    
    for i, step in enumerate(steps):
        time_s = step['time'] / 1000
        minutes = int(time_s // 60)
        seconds = int(time_s % 60)
        ms = int((time_s % 1) * 1000)
        
        # Calculate duration from previous step
        duration_str = ""
        if prev_time is not None:
            dur_ms = step['time'] - prev_time
            if dur_ms >= 1000:
                duration_str = f" [{dur_ms/1000:.1f}s]"
            elif dur_ms > 0:
                duration_str = f" [{dur_ms}ms]"
        
        # Describe step
        desc = describe_step(step)
        
        # Detect pattern
        pattern = detect_pattern(steps, i)
        if pattern == "RUNNING" and not running_segment:
            running_segment = True
            running_start = i
            desc += " ← RUNNING START"
        elif pattern != "RUNNING" and running_segment:
            running_segment = False
            running_count = i - running_start
            desc += f" (Running ended: {running_count} steps)"
        
        # Print
        time_str = f"{minutes:02d}:{seconds:02d}.{ms:03d}"
        print(f"{time_str:12s}{duration_str:12s} → {desc}")
        
        prev_time = step['time']
    
    print()
    print("="*80)
    print("PATTERN ANALYSIS")
    print("="*80)
    
    # Find running segments
    running_segments = []
    i = 0
    while i < len(steps):
        pattern = detect_pattern(steps, i)
        if pattern == "RUNNING":
            start = i
            while i < len(steps) and detect_pattern(steps, i) == "RUNNING":
                i += 1
            end = i - 1
            if end > start:
                duration = (steps[end]['time'] - steps[start]['time']) / 1000
                running_segments.append({
                    'start': steps[start]['time']/1000,
                    'end': steps[end]['time']/1000,
                    'steps': end - start + 1,
                    'duration': duration
                })
        i += 1
    
    if running_segments:
        print("\nRUNNING SEGMENTS:")
        for seg in running_segments:
            print(f"  {seg['start']:.1f}s - {seg['end']:.1f}s: {seg['steps']} steps, {seg['duration']:.1f}s duration")
    else:
        print("\nNo running segments detected")
    
    # Find long static steps
    print("\nLONG STATIC STEPS (>5 seconds):")
    found_long = False
    for i in range(len(steps) - 1):
        duration = (steps[i+1]['time'] - steps[i]['time']) / 1000
        if duration > 5:
            found_long = True
            time_s = steps[i]['time'] / 1000
            desc = describe_step(steps[i])
            print(f"  {time_s:.1f}s - {time_s+duration:.1f}s: {duration:.1f}s → {desc}")
    
    if not found_long:
        print("  None found (good!)")
    
    # Count decoder usage
    print("\nDECODER USAGE SUMMARY:")
    decoder_usage = {f"D{i+1}": 0 for i in range(11)}
    
    for step in steps:
        for d in range(11):
            decoder_start = d * 16
            decoder_end = decoder_start + 16
            if any(step['channels'][decoder_start:decoder_end]):
                decoder_usage[f"D{d+1}"] += 1
    
    for decoder, count in decoder_usage.items():
        pct = (count / len(steps)) * 100
        print(f"  {decoder}: {count}/{len(steps)} steps ({pct:.1f}%)")
    
    print()

if __name__ == '__main__':
    analyze_show3()
