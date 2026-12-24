import re

# Read show4_data.h
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show4_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract timestamps
timestamps_match = re.search(r'const unsigned long show4Timestamps\[44\]\s*=\s*\{([^}]+)\}', content, re.DOTALL)
if not timestamps_match:
    print("ERROR: Cannot find show4Timestamps")
    exit(1)

timestamps_str = timestamps_match.group(1)
# Remove comments and parse timestamps
timestamps = []
for line in timestamps_str.split('\n'):
    # Remove comments
    if '//' in line:
        line = line[:line.index('//')]
    # Extract numbers
    for token in line.split(','):
        token = token.strip()
        if token and token.isdigit():
            timestamps.append(int(token))

# Extract show4Data array
array_match = re.search(r'const uint16_t show4Data\[44\]\[11\]\[2\]\s*=\s*\{(.*)\};', content, re.DOTALL)
if not array_match:
    print("ERROR: Cannot find show4Data array")
    exit(1)

array_content = array_match.group(1)

# Extract all decoder value pairs
decoder_pattern = re.compile(r'\{(0x[0-9A-Fa-f]+),\s*(0x[0-9A-Fa-f]+)\}')
all_decoders = decoder_pattern.findall(array_content)

# Group into steps (11 decoders per step)
steps = []
for i in range(0, len(all_decoders), 11):
    step_decoders = all_decoders[i:i+11]
    if len(step_decoders) == 11:
        steps.append(step_decoders)

print(f"Total steps: {len(steps)}")
print(f"Total timestamps: {len(timestamps)}")
print()

def check_bit(value, bit_num):
    """Check if a specific bit is ON"""
    return (value & (1 << bit_num)) != 0

def decode_channels(value):
    """Decode which channels are ON from a 16-bit value"""
    active = []
    for bit in range(16):
        if check_bit(value, bit):
            active.append(f"CH{bit+1}")
    return active

print("=" * 120)
print("SHOW 4 (ANGING MAMIRI) - FULL TIMELINE")
print("Duration: 165 seconds (2:45)")
print("=" * 120)
print()

# Display each step with timestamp
for step_num, (timestamp_ms, step_data) in enumerate(zip(timestamps, steps)):
    timestamp_s = timestamp_ms / 1000.0
    minutes = int(timestamp_s // 60)
    seconds = int(timestamp_s % 60)
    
    print(f"Step {step_num + 1}: {minutes:02d}:{seconds:02d} ({timestamp_s:.1f}s)")
    print("-" * 120)
    
    # Analyze each decoder
    has_active = False
    for decoder_num in range(11):
        d_val1 = int(step_data[decoder_num][0], 16)
        d_val2 = int(step_data[decoder_num][1], 16)
        
        if d_val1 == 0x0000 and d_val2 == 0x0000:
            continue  # Skip if decoder is OFF
        
        has_active = True
        decoder_name = f"D{decoder_num + 1}"
        
        # Decode channels from first value
        channels = decode_channels(d_val1)
        
        if d_val1 == 0xFFFF:
            print(f"  {decoder_name}: ALL 16 CHANNELS ON (0xFFFF)")
        elif d_val1 == 0x0FFF:
            print(f"  {decoder_name}: CH1-CH12 ON (0x0FFF)")
        elif channels:
            print(f"  {decoder_name}: {', '.join(channels)} ({step_data[decoder_num][0]})")
        elif d_val1 != 0x0000:
            print(f"  {decoder_name}: {step_data[decoder_num][0]}")
        
        # Show second value if not zero
        if d_val2 != 0x0000:
            channels2 = decode_channels(d_val2)
            if channels2:
                print(f"       [extended]: {', '.join(channels2)} ({step_data[decoder_num][1]})")
    
    if not has_active:
        print("  (All OFF)")
    
    print()

print("=" * 120)
print("END OF SHOW 4")
print("=" * 120)
