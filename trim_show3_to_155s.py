import re
import hashlib

# Target duration: 155 seconds (2:35)
TARGET_DURATION = 155000  # milliseconds

# Read show3_data.h
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h', 'r', encoding='utf-8') as f:
    content = f.read()

# Calculate original MD5
original_md5 = hashlib.md5(content.encode()).hexdigest().upper()
print(f"Original MD5: {original_md5}")
print()

# Extract show3Steps array
steps_match = re.search(r'const ShowStep show3Steps\[\]\s+PROGMEM\s*=\s*\{(.*?)\};', content, re.DOTALL)
if not steps_match:
    print("ERROR: Cannot find show3Steps array")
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
        'channels': channels,
        'raw': match.group(0)
    })

print(f"Original steps: {len(steps)}")
print(f"Original duration: 188 seconds")
print()

# Filter steps <= 155 seconds
filtered_steps = [s for s in steps if s['timestamp_ms'] <= TARGET_DURATION]

print(f"Filtered steps: {len(filtered_steps)} (keeping steps <= 155s)")
print(f"Removed steps: {len(steps) - len(filtered_steps)}")
print()

# Check if we need to add an OFF step at exactly 155s
last_step_time = filtered_steps[-1]['timestamp_ms'] if filtered_steps else 0

if last_step_time < TARGET_DURATION:
    # Add a final OFF step at 155s
    off_channels = [0] * 176
    off_channels_str = ', '.join(['0'] * 176)
    
    filtered_steps.append({
        'timestamp_ms': TARGET_DURATION,
        'channels': off_channels,
        'raw': f"{{{TARGET_DURATION}, {{{off_channels_str}}}}}"
    })
    print(f"Added final OFF step at 155.0s")
    print()

# Reconstruct the show3Steps array
new_steps_lines = []
for i, step in enumerate(filtered_steps):
    timestamp = step['timestamp_ms']
    channels = step['channels']
    
    # Format channels (176 values, 16 per line for readability)
    channels_str_list = []
    for j in range(0, len(channels), 16):
        line_channels = channels[j:j+16]
        channels_str_list.append(', '.join(str(c) for c in line_channels))
    
    channels_formatted = ',\n        '.join(channels_str_list)
    
    if i == len(filtered_steps) - 1:  # Last step, no comma
        new_steps_lines.append(f"    {{{timestamp}, {{\n        {channels_formatted}\n    }}}}")
    else:
        new_steps_lines.append(f"    {{{timestamp}, {{\n        {channels_formatted}\n    }}}},")

new_steps_content = '\n'.join(new_steps_lines)

# Replace the show3Steps array
new_array_declaration = f"const ShowStep show3Steps[] PROGMEM = {{\n{new_steps_content}\n}};"

# Find the start and end of the original array
array_start_match = re.search(r'const ShowStep show3Steps\[\]', content)
array_start = array_start_match.start()
array_end = steps_match.end() + 1  # +1 for the semicolon

# Replace in content
new_content = content[:array_start] + new_array_declaration + content[array_end:]

# Update show3StepCount
new_step_count = len(filtered_steps)
new_content = re.sub(
    r'const int show3StepCount\s*=\s*\d+;',
    f'const int show3StepCount = {new_step_count};',
    new_content
)

# Update show3Duration
new_content = re.sub(
    r'const int show3Duration\s*=\s*\d+;',
    f'const int show3Duration = 155;',
    new_content
)

# Update comment if exists
new_content = re.sub(
    r'// Duration: \d+ seconds \(\d+:\d+\)',
    f'// Duration: 155 seconds (2:35)',
    new_content
)

# Write the updated file
with open(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h', 'w', encoding='utf-8') as f:
    f.write(new_content)

# Calculate new MD5
new_md5 = hashlib.md5(new_content.encode()).hexdigest().upper()

print("=" * 80)
print("SHOW 3 TRIMMED TO 2:35!")
print("=" * 80)
print(f"Original MD5:     {original_md5}")
print(f"New MD5:          {new_md5}")
print(f"Original steps:   {len(steps)}")
print(f"New steps:        {new_step_count}")
print(f"Original duration: 188 seconds (3:08)")
print(f"New duration:     155 seconds (2:35)")
print(f"Time removed:     33 seconds")
print("=" * 80)
