#!/usr/bin/env python3
"""
Inject SMOOTH choreography into firmware
"""

import re

print("=" * 60)
print("INJECT SMOOTH CHOREOGRAPHY TO FIRMWARE")
print("=" * 60)

# File paths
data_file = r"c:\projectwater\projectwater mqtt\monas_smooth_data.txt"
firmware_file = r"c:\projectwater\projectwater mqtt\standalone_9decoder_monas_COMPLETE\standalone_9decoder_monas_COMPLETE.ino"

print(f"\n📂 Reading choreography data: {data_file}")
with open(data_file, 'r', encoding='utf-8') as f:
    new_data = f.read().strip()

print(f"✅ Choreography data loaded ({len(new_data)} characters)")

# Extract step count
step_count_match = re.search(r'const int show9DecoderStepCount = (\d+);', new_data)
if step_count_match:
    step_count = step_count_match.group(1)
    print(f"✅ Steps: {step_count}")
else:
    print("❌ ERROR: Could not find step count!")
    exit(1)

print(f"\n📂 Reading firmware: {firmware_file}")
with open(firmware_file, 'r', encoding='utf-8') as f:
    firmware_content = f.read()

print(f"✅ Firmware loaded ({len(firmware_content)} characters)")

# Find and replace choreography data section
pattern = r'// ===== CHOREOGRAPHY DATA \(.*?\) =====.*?// ===== END OF CHOREOGRAPHY DATA ====='

replacement = f"""// ===== CHOREOGRAPHY DATA (SMOOTH & ELEGANT!) =====
{new_data}
// ===== END OF CHOREOGRAPHY DATA ====="""

new_firmware = re.sub(pattern, replacement, firmware_content, flags=re.DOTALL)

if new_firmware == firmware_content:
    print("❌ ERROR: Failed to replace choreography data!")
    exit(1)

print(f"✅ Choreography data replaced!")

print(f"\n💾 Writing updated firmware: {firmware_file}")
with open(firmware_file, 'w', encoding='utf-8') as f:
    f.write(new_firmware)

print(f"✅ Firmware updated successfully!")

# File size
import os
file_size = os.path.getsize(firmware_file)
print(f"\n📊 Firmware size: {file_size:,} bytes ({file_size / 1024:.1f} KB)")

print("\n" + "=" * 60)
print("🎉 SUCCESS!")
print("=" * 60)
print("\n✅ Smooth choreography injected!")
print(f"✅ Steps: {step_count}")
print(f"✅ Duration: 3:11 (190.9 seconds)")
print(f"✅ Style: SANTAI & ELEGANT! 🎵")
print("\n📋 NEXT STEPS:")
print("1. Open Arduino IDE")
print("2. Open: standalone_9decoder_monas_COMPLETE.ino")
print("3. Click Upload to ESP32 (COM5)")
print("4. Test show → Should be SMOOTH & SANTAI!")
print("=" * 60)
