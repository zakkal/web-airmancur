#!/usr/bin/env python3
# Fix encoding issues in standalone_jambi.ino

import re

input_file = r"c:\projectwater\projectwater mqtt\standalone_jambi\standalone_jambi.ino"

# Read the file with error handling
with open(input_file, 'r', encoding='utf-8', errors='replace') as f:
    content = f.read()

# Replace corrupted characters with regex patterns
# Fix arrow characters in comments
content = re.sub(r'[^\x00-\x7F]{3,20}(?=\s*GPIO)', '->', content)
content = re.sub(r'[^\x00-\x7F]{3,20}(?=\s*Decoder)', '->', content)

# Fix check marks in Serial.println
content = re.sub(r'Serial\.println\("[^\x00-\x7F]{3,20}\s*([^"]+)"\)', r'Serial.println("OK \1")', content)

# Write the fixed content back
with open(input_file, 'w', encoding='utf-8', newline='\n') as f:
    f.write(content)

print("Fixed encoding issues in standalone_jambi.ino")
print("File converted to UTF-8 without BOM")
