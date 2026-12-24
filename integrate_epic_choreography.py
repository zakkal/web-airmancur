#!/usr/bin/env python3
"""
Script untuk mengintegrasikan epic choreography V2 ke dalam Arduino firmware
Membaca dari show_9decoder_monas_epic_data.txt dan memasukkan ke standalone_9decoder_monas_web.ino
"""

import os
import re

# File paths
CHOREOGRAPHY_FILE = r"c:\projectwater\projectwater mqtt\show_9decoder_monas_epic_data.txt"
ARDUINO_FILE = r"c:\projectwater\projectwater mqtt\standalone_9decoder_monas\standalone_9decoder_monas_web\standalone_9decoder_monas_web.ino"
BACKUP_FILE = r"c:\projectwater\projectwater mqtt\standalone_9decoder_monas\standalone_9decoder_monas_web\standalone_9decoder_monas_web_BACKUP.ino"

print("=" * 70)
print("MONAS 9 DECODER - EPIC CHOREOGRAPHY V2 INTEGRATION")
print("=" * 70)
print()

# Step 1: Read choreography data
print("[1/5] Reading epic choreography data...")
if not os.path.exists(CHOREOGRAPHY_FILE):
    print(f"ERROR: Choreography file not found: {CHOREOGRAPHY_FILE}")
    exit(1)

with open(CHOREOGRAPHY_FILE, 'r', encoding='utf-8') as f:
    choreography_data = f.read()

# Extract the data section (dari "const int show9DecoderStepCount" sampai akhir)
data_match = re.search(r'(const int show9DecoderStepCount.*)', choreography_data, re.DOTALL)
if not data_match:
    print("ERROR: Could not find choreography data in file!")
    exit(1)

new_data = data_match.group(1)
print(f"   ✓ Read {len(choreography_data)} bytes")
print(f"   ✓ Found data section: {len(new_data)} bytes")

# Step 2: Read Arduino file
print()
print("[2/5] Reading Arduino firmware...")
if not os.path.exists(ARDUINO_FILE):
    print(f"ERROR: Arduino file not found: {ARDUINO_FILE}")
    exit(1)

with open(ARDUINO_FILE, 'r', encoding='utf-8') as f:
    arduino_code = f.read()

print(f"   ✓ Read {len(arduino_code)} bytes")

# Step 3: Create backup
print()
print("[3/5] Creating backup...")
with open(BACKUP_FILE, 'w', encoding='utf-8') as f:
    f.write(arduino_code)
print(f"   ✓ Backup saved: {BACKUP_FILE}")

# Step 4: Replace data section
print()
print("[4/5] Replacing choreography data...")

# Find the old data section and replace it
# Pattern: dari "const int show9DecoderStepCount" sampai akhir file
old_data_pattern = r'const int show9DecoderStepCount.*'
 
if re.search(old_data_pattern, arduino_code, re.DOTALL):
    new_arduino_code = re.sub(old_data_pattern, new_data, arduino_code, flags=re.DOTALL)
    print("   ✓ Old data found and replaced")
    print(f"   ✓ Old file size: {len(arduino_code)} bytes")
    print(f"   ✓ New file size: {len(new_arduino_code)} bytes")
    print(f"   ✓ Difference: {len(new_arduino_code) - len(arduino_code):+} bytes")
else:
    print("ERROR: Could not find old data section in Arduino file!")
    exit(1)

# Step 5: Write new Arduino file
print()
print("[5/5] Writing updated Arduino firmware...")
with open(ARDUINO_FILE, 'w', encoding='utf-8') as f:
    f.write(new_arduino_code)
print(f"   ✓ Written: {ARDUINO_FILE}")

print()
print("=" * 70)
print("INTEGRATION COMPLETED SUCCESSFULLY!")
print("=" * 70)
print()
print("Next steps:")
print("1. Open Arduino IDE")
print("2. Load file: standalone_9decoder_monas_web.ino")
print("3. Board: ESP32S3 Dev Module (or ESP32 Dev Module)")
print("4. Port: COM5")
print("5. Upload to ESP32")
print()
print("The show will now have:")
print("  - 638 epic steps (instead of 637)")
print("  - 7 dramatic sections")
print("  - ONE-SHOT mode (auto-stop after 3:11)")
print()
print("If anything goes wrong, restore from backup:")
print(f"  {BACKUP_FILE}")
print()
