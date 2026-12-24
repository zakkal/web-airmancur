#!/usr/bin/env python3
# -*- coding: utf-8 -*-

# Read Arduino file
with open(r'c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino', 'r', encoding='utf-8') as f:
    content = f.read()

# Fix all broken Serial.println with literal newlines
# Replace literal newline in string with proper \n
import re

# Pattern: Serial.println("text...\n (literal newline) ");
pattern = r'Serial\.println\("([^"]*)\n"\);'

def fix_println(match):
    text = match.group(1)
    return f'Serial.println("{text}\\n");'

content = re.sub(pattern, fix_println, content)

# Write back without BOM
with open(r'c:\projectwater\projectwater mqtt\standalone_final_v2\standalone_final_v2.ino', 'w', encoding='utf-8') as f:
    f.write(content)

print("✅ Fixed Serial.println statements")
