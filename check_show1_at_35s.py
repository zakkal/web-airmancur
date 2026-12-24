import re

# Read show1_data.h
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show1_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract show1Steps array
steps_match = re.search(r'const ShowStep show1Steps\[\]\s+PROGMEM\s*=\s*\{(.*?)\};', content, re.DOTALL)
if not steps_match:
    print("ERROR: Cannot find show1Steps array")
    exit(1)

steps_content = steps_match.group(1)

# Parse steps - format: {timestamp, {channels}}
step_pattern = re.compile(r'\{(\d+),\s*\{([^}]+)\}\}', re.DOTALL)
steps = []

for match in step_pattern.finditer(steps_content):
    timestamp_ms = int(match.group(1))
    channels_str = match.group(2)
    
    # Parse channel values (176 channels)
    channels = [int(x.strip()) for x in channels_str.split(',') if x.strip()]
    
    steps.append({
        'timestamp_ms': timestamp_ms,
        'timestamp_s': timestamp_ms / 1000.0,
        'channels': channels
    })

print(f"Total steps in Show 1: {len(steps)}")
print()

# Find steps around 36-40 seconds
start_time = 36000  # 36 seconds
end_time = 40000    # 40 seconds

print("=" * 100)
print(f"SHOW 1 - STEPS FROM {start_time/1000}s TO {end_time/1000}s (36-40 seconds)")
print("=" * 100)
print()

# Find all steps in the 36-40s range
relevant_steps = []
for i, step in enumerate(steps):
    if step['timestamp_ms'] >= start_time and step['timestamp_ms'] <= end_time:
        relevant_steps.append((i, step))

if not relevant_steps:
    print("No steps found starting in 36-40 second range")
    print("(Steps that START between 36.0s and 40.0s)")
else:
    print("Steps that START in 36-40s range:")
    for step_idx, step in relevant_steps:
        print(f"\nStep {step_idx + 1}: {step['timestamp_s']:.1f}s ({step['timestamp_ms']}ms)")
        print("-" * 100)
        
        # Analyze channels - 11 decoders × 16 channels = 176 channels
        # Decoder layout: D1=ch0-15, D2=ch16-31, ..., D11=ch160-175
        
        active_channels = []
        for decoder_num in range(1, 12):  # D1 to D11
            decoder_start = (decoder_num - 1) * 16
            decoder_end = decoder_num * 16
            
            decoder_channels = step['channels'][decoder_start:decoder_end]
            active_in_decoder = []
            
            for ch_offset, value in enumerate(decoder_channels):
                if value > 0:
                    channel_num = ch_offset + 1  # CH1 to CH16
                    active_in_decoder.append(f"CH{channel_num}={value}")
            
            if active_in_decoder:
                print(f"  D{decoder_num}: {', '.join(active_in_decoder)}")
                active_channels.extend([f"D{decoder_num} {ch}" for ch in active_in_decoder])
        
        if not active_channels:
            print("  (All OFF)")
        
        print()

# Check what's active at specific timestamps: 36s, 37s, 38s, 39s, 40s
print("=" * 100)
print("ACTIVE CHANNELS AT EACH SECOND (36-40s)")
print("=" * 100)
print()

for target_sec in [36, 37, 38, 39, 40]:
    target_ms = target_sec * 1000
    
    # Find the step active at this time
    active_step = None
    for i, step in enumerate(steps):
        if step['timestamp_ms'] <= target_ms:
            active_step = (i, step)
        else:
            break
    
    if active_step:
        step_idx, step = active_step
        print(f"At {target_sec}.0s: Step {step_idx + 1} (started at {step['timestamp_s']:.1f}s)")
        
        # List all active channels
        has_active = False
        for decoder_num in range(1, 12):
            decoder_start = (decoder_num - 1) * 16
            decoder_end = decoder_num * 16
            
            decoder_channels = step['channels'][decoder_start:decoder_end]
            active = []
            
            for ch_offset, value in enumerate(decoder_channels):
                if value > 0:
                    channel_num = ch_offset + 1
                    active.append(f"CH{channel_num}={value}")
            
            if active:
                has_active = True
                print(f"  D{decoder_num}: {', '.join(active)}")
        
        if not has_active:
            print("  (All OFF)")
        print()

print()
print("=" * 100)
