import re

# Read show1_data.h
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show1_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract show1Steps array
# Format: const ShowStep show1Steps[] = { ... }
steps_match = re.search(r'const ShowStep show1Steps\[\] PROGMEM = \{(.*?)\};', content, re.DOTALL)
if not steps_match:
    print("ERROR: Cannot find show1Steps array")
    exit(1)

steps_content = steps_match.group(1)

# Parse each step
# Format: {timestamp, {channels}}
step_pattern = re.compile(r'\{(\d+),\s*\{([^}]+)\}\}', re.DOTALL)
steps = step_pattern.findall(steps_content)

print(f"Total steps found: {len(steps)}")
print()

# Find steps around 35 seconds (35000ms)
target_time = 35000
tolerance = 5000  # +/- 5 seconds

print("=" * 100)
print(f"SHOW 1 - STEPS AROUND {target_time/1000:.0f} SECONDS ({target_time-tolerance}ms to {target_time+tolerance}ms)")
print("=" * 100)
print()

for step_num, (timestamp, channels_str) in enumerate(steps):
    timestamp_ms = int(timestamp)
    
    # Check if within range
    if target_time - tolerance <= timestamp_ms <= target_time + tolerance:
        # Parse channels (176 total)
        channels = [int(x.strip()) for x in channels_str.split(',') if x.strip()]
        
        print(f"Step {step_num + 1}: {timestamp_ms}ms ({timestamp_ms/1000:.2f}s)")
        print("-" * 100)
        
        # Check which decoders/channels are ON (non-zero)
        # 11 decoders × 16 channels = 176 total
        active_channels = []
        
        for decoder in range(11):
            decoder_start = decoder * 16
            decoder_channels = channels[decoder_start:decoder_start + 16]
            
            # Find which channels are ON (value > 0)
            on_channels = []
            for ch_num, value in enumerate(decoder_channels, start=1):
                if value > 0:
                    on_channels.append(f"C{ch_num}={value}")
            
            if on_channels:
                active_channels.append(f"D{decoder + 1}: {', '.join(on_channels)}")
        
        if active_channels:
            for line in active_channels:
                print(f"  {line}")
        else:
            print("  ALL OFF")
        
        print()

print("=" * 100)

# Also show the exact step at 35.0 seconds
print()
print("EXACT MATCH FOR 35.0 SECONDS (35000ms):")
print("=" * 100)

for step_num, (timestamp, channels_str) in enumerate(steps):
    timestamp_ms = int(timestamp)
    
    if timestamp_ms == target_time:
        channels = [int(x.strip()) for x in channels_str.split(',') if x.strip()]
        
        print(f"Step {step_num + 1}: {timestamp_ms}ms")
        print()
        
        for decoder in range(11):
            decoder_start = decoder * 16
            decoder_channels = channels[decoder_start:decoder_start + 16]
            
            on_channels = []
            for ch_num, value in enumerate(decoder_channels, start=1):
                if value > 0:
                    on_channels.append(f"C{ch_num}={value}")
            
            if on_channels:
                print(f"  D{decoder + 1}: {', '.join(on_channels)}")
        
        break
else:
    print("No exact match at 35000ms")
    print()
    # Find closest step
    closest_step = None
    min_diff = float('inf')
    
    for step_num, (timestamp, channels_str) in enumerate(steps):
        timestamp_ms = int(timestamp)
        diff = abs(timestamp_ms - target_time)
        if diff < min_diff:
            min_diff = diff
            closest_step = (step_num, timestamp_ms, channels_str)
    
    if closest_step:
        step_num, timestamp_ms, channels_str = closest_step
        print(f"Closest step: Step {step_num + 1} at {timestamp_ms}ms ({timestamp_ms/1000:.2f}s) - diff: {min_diff}ms")
        print()
        
        channels = [int(x.strip()) for x in channels_str.split(',') if x.strip()]
        
        for decoder in range(11):
            decoder_start = decoder * 16
            decoder_channels = channels[decoder_start:decoder_start + 16]
            
            on_channels = []
            for ch_num, value in enumerate(decoder_channels, start=1):
                if value > 0:
                    on_channels.append(f"C{ch_num}={value}")
            
            if on_channels:
                print(f"  D{decoder + 1}: {', '.join(on_channels)}")

print("=" * 100)
