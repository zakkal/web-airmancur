#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import re

# Read new Show 4 data
with open(r'c:\projectwater\projectwater mqtt\show4_data_clean.txt', 'r', encoding='utf-8') as f:
    new_show4_data = f.read()

# Extract just the array and count
match = re.search(r'(const ShowStep show4Steps\[\] PROGMEM = \{.*?\};.*?const int show4StepCount = .*?;)', new_show4_data, re.DOTALL)
if not match:
    print("❌ Failed to extract Show 4 data")
    exit(1)

new_show4_block = match.group(1)

# Read Arduino file
with open(r'c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace Show 4 data block
old_pattern = r'const ShowStep show4Steps\[\] PROGMEM = \{.*?\};.*?const int show4StepCount = .*?;'
content = re.sub(old_pattern, new_show4_block, content, flags=re.DOTALL)

# Write back without BOM
with open(r'c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino', 'w', encoding='utf-8') as f:
    f.write(content)

print("✅ Show 4 data updated successfully!")
print("📊 New choreography:")
print("   - 0-7s: Silent intro")
print("   - 7-24s: Random ACCUMULATIVE (slow)")
print("   - 24-124s: Random ACCUMULATIVE (fast)")
print("   - 124-129s: Sequential ACCUMULATIVE 1→30")
print("   - 129-134s: Sequential ACCUMULATIVE 30→1")
print("   - Total steps: 93")
