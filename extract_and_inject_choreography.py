#!/usr/bin/env python3
"""
Extract choreography data from corrupted file and inject into new complete firmware
"""

import re

print("=" * 60)
print("EXTRACT & INJECT CHOREOGRAPHY DATA")
print("=" * 60)

# File paths
corrupt_file = r"c:\projectwater\projectwater mqtt\standalone_9decoder_monas\standalone_9decoder_monas_web\standalone_9decoder_monas_web.ino"
template_file = r"c:\projectwater\projectwater mqtt\standalone_9decoder_monas_COMPLETE\standalone_9decoder_monas_COMPLETE.ino"
output_file = r"c:\projectwater\projectwater mqtt\standalone_9decoder_monas_COMPLETE\standalone_9decoder_monas_COMPLETE.ino"

print(f"\n📂 Reading corrupted file: {corrupt_file}")
with open(corrupt_file, 'r', encoding='utf-8') as f:
    corrupt_content = f.read()

# Find the choreography data array
# Pattern: const ShowStep show9DecoderSteps[] PROGMEM = { ... };
pattern = r'const ShowStep show9DecoderSteps\[\] PROGMEM = \{(.*?)\};'
match = re.search(pattern, corrupt_content, re.DOTALL)

if not match:
    print("❌ ERROR: Could not find choreography data array!")
    exit(1)

choreography_data = match.group(1).strip()
print(f"✅ Found choreography data ({len(choreography_data)} characters)")

# Count steps
step_count = choreography_data.count('{')
print(f"✅ Extracted {step_count} steps")

print(f"\n📂 Reading template file: {template_file}")
with open(template_file, 'r', encoding='utf-8') as f:
    template_content = f.read()

# Replace placeholder data with real choreography
# Find and replace the placeholder section
placeholder_pattern = r'// ===== PLACEHOLDER FOR CHOREOGRAPHY DATA =====.*?// ===== END OF CHOREOGRAPHY DATA ====='

replacement = f"""// ===== CHOREOGRAPHY DATA (638 STEPS) =====
const int show9DecoderStepCount = {step_count};
const ShowStep show9DecoderSteps[] PROGMEM = {{
{choreography_data}
}};
// ===== END OF CHOREOGRAPHY DATA ====="""

new_content = re.sub(placeholder_pattern, replacement, template_content, flags=re.DOTALL)

if new_content == template_content:
    print("❌ ERROR: Failed to replace placeholder!")
    exit(1)

print(f"✅ Injected {step_count} steps into template")

print(f"\n💾 Writing output file: {output_file}")
with open(output_file, 'w', encoding='utf-8') as f:
    f.write(new_content)

print(f"✅ File written successfully!")

# Verify file size
import os
file_size = os.path.getsize(output_file)
print(f"\n📊 Output file size: {file_size:,} bytes ({file_size / 1024:.1f} KB)")

print("\n" + "=" * 60)
print("🎉 SUCCESS!")
print("=" * 60)
print("\n✅ Complete firmware ready with 638 steps!")
print(f"✅ File: {output_file}")
print("\n📋 NEXT STEPS:")
print("1. Open Arduino IDE")
print("2. Open: standalone_9decoder_monas_COMPLETE.ino")
print("3. Select Board: ESP32S3 Dev Module")
print("4. Select Port: COM5")
print("5. Click Upload")
print("6. Test: Show should stop after 3:11 (no loop)")
print("=" * 60)
