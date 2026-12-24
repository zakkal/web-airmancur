#!/usr/bin/env python3
"""
Inject 3 Shows into ESP32 Firmware
- Show 1: TANAH AIRKU (3:11) - ALL ON + 3 blinks
- Show 2: BUNGONG JEUMPA (3:09) - Dynamic patterns
- Show 3: RASA SAYANGE (2:45) - ALL ON + 5 blinks
"""

import os
import sys

# File paths
SHOW1_DATA = "monas_running_slow_data.txt"
SHOW2_DATA = "monas_show2_data.txt"
SHOW3_DATA = "monas_show3_data.txt"
TEMPLATE_INO = "standalone_9decoder_2SHOWS_COMPLETE/standalone_9decoder_2SHOWS_COMPLETE.ino"
OUTPUT_FOLDER = "standalone_9decoder_3SHOWS_FINAL"
OUTPUT_INO = f"{OUTPUT_FOLDER}/{OUTPUT_FOLDER}.ino"

print("=" * 70)
print("🎵 MONAS 3-SHOW FIRMWARE INJECTOR")
print("=" * 70)

# Check input files
for filename in [SHOW1_DATA, SHOW2_DATA, SHOW3_DATA, TEMPLATE_INO]:
    if not os.path.exists(filename):
        print(f"❌ ERROR: File not found: {filename}")
        sys.exit(1)

# Read show data
print("\n📂 Reading show data files...")

def read_show_data(filename):
    with open(filename, 'r') as f:
        lines = f.readlines()
    print(f"   ✓ {filename}: {len(lines):,} lines")
    return lines

show1_lines = read_show_data(SHOW1_DATA)
show2_lines = read_show_data(SHOW2_DATA)
show3_lines = read_show_data(SHOW3_DATA)

# Parse show data
def parse_show(lines):
    """Parse show data into step groups"""
    steps = {}
    for line in lines:
        line = line.strip()
        if not line:
            continue
        parts = line.split(',')
        if len(parts) != 4:
            continue
        step, decoder, channel, value = map(int, parts)
        if step not in steps:
            steps[step] = []
        steps[step].append((decoder, channel, value))
    return steps

print("\n🔄 Parsing choreography data...")
show1_data = parse_show(show1_lines)
show2_data = parse_show(show2_lines)
show3_data = parse_show(show3_lines)

print(f"   ✓ Show 1: {len(show1_data)} steps")
print(f"   ✓ Show 2: {len(show2_data)} steps")
print(f"   ✓ Show 3: {len(show3_data)} steps")

# Generate C++ arrays
def generate_show_array(show_data, show_num):
    """Generate C++ array for show data"""
    lines = []
    lines.append(f"// Show {show_num} Choreography Data")
    lines.append(f"const int show{show_num}TotalSteps = {len(show_data)};")
    lines.append("")
    
    # Generate steps array
    lines.append(f"const ShowStep show{show_num}Data[] PROGMEM = {{")
    
    for step_num in sorted(show_data.keys()):
        channels = show_data[step_num]
        lines.append(f"  // Step {step_num}")
        lines.append(f"  {{{len(channels)}, {{")
        
        # Add channel data
        channel_lines = []
        for decoder, channel, value in channels:
            channel_lines.append(f"    {{{decoder}, {channel}, {value}}}")
        lines.append(",\n".join(channel_lines))
        
        lines.append("  }},")
    
    lines.append("};")
    lines.append("")
    return "\n".join(lines)

print("\n⚙️  Generating C++ code...")
show1_code = generate_show_array(show1_data, 1)
show2_code = generate_show_array(show2_data, 2)
show3_code = generate_show_array(show3_data, 3)

# Read template
print("\n📖 Reading firmware template...")
with open(TEMPLATE_INO, 'r', encoding='utf-8') as f:
    firmware = f.read()

# Find injection points
SHOW1_MARKER = "// === SHOW 1 DATA INJECTION POINT ==="
SHOW2_MARKER = "// === SHOW 2 DATA INJECTION POINT ==="
SHOW3_MARKER = "// === SHOW 3 DATA INJECTION POINT ==="

if SHOW1_MARKER not in firmware:
    print(f"❌ ERROR: Show 1 marker not found in template")
    sys.exit(1)
if SHOW2_MARKER not in firmware:
    print(f"❌ ERROR: Show 2 marker not found in template")
    sys.exit(1)

print("\n💉 Injecting show data...")

# Inject Show 1
firmware = firmware.replace(SHOW1_MARKER, show1_code)
print(f"   ✓ Show 1 injected ({len(show1_code):,} bytes)")

# Inject Show 2
firmware = firmware.replace(SHOW2_MARKER, show2_code)
print(f"   ✓ Show 2 injected ({len(show2_code):,} bytes)")

# Add Show 3 marker and inject (insert after Show 2)
show2_end_marker = "// === END SHOW 2 DATA ==="
if show2_end_marker in firmware:
    show3_section = f"\n\n{SHOW3_MARKER}\n// Show 3 will be injected here\n\n"
    firmware = firmware.replace(show2_end_marker, f"{show2_end_marker}{show3_section}")

firmware = firmware.replace(SHOW3_MARKER, show3_code)
print(f"   ✓ Show 3 injected ({len(show3_code):,} bytes)")

# Update firmware metadata
firmware = firmware.replace(
    "// MONAS 9-Decoder 2-Show System",
    "// MONAS 9-Decoder 3-Show System"
)
firmware = firmware.replace(
    "2 Shows Loaded",
    "3 Shows Loaded"
)

# Create output folder
os.makedirs(OUTPUT_FOLDER, exist_ok=True)

# Write output
print(f"\n💾 Writing firmware to: {OUTPUT_INO}")
with open(OUTPUT_INO, 'w', encoding='utf-8') as f:
    f.write(firmware)

file_size_mb = os.path.getsize(OUTPUT_INO) / (1024 * 1024)
print(f"   ✓ File size: {file_size_mb:.2f} MB")

print("\n" + "=" * 70)
print("✅ SUCCESS! 3-Show firmware ready!")
print("=" * 70)
print(f"\n📂 Output: {OUTPUT_INO}")
print("\n📋 Next steps:")
print("   1. Open Arduino IDE")
print("   2. Load: " + OUTPUT_INO)
print("   3. Select: ESP32S3 Dev Module")
print("   4. Port: COM5")
print("   5. Upload!")
print("\n🎵 Shows included:")
print("   • Show 1: TANAH AIRKU (3:11) - ALL ON + 3 blinks")
print("   • Show 2: BUNGONG JEUMPA (3:09) - Dynamic patterns")
print("   • Show 3: RASA SAYANGE (2:45) - ALL ON + 5 blinks")
print("\n🌐 Web endpoints:")
print("   • http://192.168.43.51/start1 → Show 1")
print("   • http://192.168.43.51/start2 → Show 2")
print("   • http://192.168.43.51/start3 → Show 3")
print("   • http://192.168.43.51/stop → Stop")
print("=" * 70)
