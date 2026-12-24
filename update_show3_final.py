#!/usr/bin/env python3
"""
Update Show 3:
1. D1, D2, D3: Kalau nyala → FULL ON (0xFFFF, 0x0000) - 16 channel saja
2. D1/D2/D3 ada yang nyala → D8 otomatis FULL ON (0xFFFF, 0x0000)
3. D9 CH1 ON → D10 CH1+CH15+CH16 auto ON
"""
import re

input_file = r"c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h"
output_file = r"c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h"

with open(input_file, 'r', encoding='utf-8') as f:
    lines = f.readlines()

output_lines = []
in_data = False
step_d123_active = False
d9_ch1_active = False

for i, line in enumerate(lines):
    if 'const uint16_t show3Data[35][11][2] = {' in line:
        in_data = True
        output_lines.append(line)
        continue
    
    if in_data and line.strip() == '};':
        in_data = False
        output_lines.append(line)
        continue
    
    if not in_data:
        output_lines.append(line)
        continue
    
    # Process step by step
    if '// Step' in line:
        output_lines.append(line)
        step_d123_active = False
        d9_ch1_active = False
        continue
    
    if '{0x' in line:
        if '// D1' in line and 'D10' not in line and 'D11' not in line:
            match = re.search(r'\{0x([0-9A-Fa-f]+),\s*0x([0-9A-Fa-f]+)\}', line)
            if match and int(match.group(1), 16) != 0:
                # D1 nyala → FULL 16 channel (0xFFFF, 0x0000)
                line = re.sub(r'\{0x[0-9A-Fa-f]+,\s*0x[0-9A-Fa-f]+\}', '{0xFFFF, 0x0000}', line)
                step_d123_active = True
        elif '// D2' in line:
            match = re.search(r'\{0x([0-9A-Fa-f]+),\s*0x([0-9A-Fa-f]+)\}', line)
            if match and int(match.group(1), 16) != 0:
                # D2 nyala → FULL 16 channel (0xFFFF, 0x0000)
                line = re.sub(r'\{0x[0-9A-Fa-f]+,\s*0x[0-9A-Fa-f]+\}', '{0xFFFF, 0x0000}', line)
                step_d123_active = True
        elif '// D3' in line:
            match = re.search(r'\{0x([0-9A-Fa-f]+),\s*0x([0-9A-Fa-f]+)\}', line)
            if match and int(match.group(1), 16) != 0:
                # D3 nyala → FULL 16 channel (0xFFFF, 0x0000)
                line = re.sub(r'\{0x[0-9A-Fa-f]+,\s*0x[0-9A-Fa-f]+\}', '{0xFFFF, 0x0000}', line)
                step_d123_active = True
        elif '// D8' in line and 'D10' not in line:
            # D8: If D123 active, force FULL 16 channel (0xFFFF, 0x0000)
            if step_d123_active:
                line = re.sub(r'\{0x[0-9A-Fa-f]+,\s*0x[0-9A-Fa-f]+\}', '{0xFFFF, 0x0000}', line)
        elif '// D9' in line:
            match = re.search(r'\{0x([0-9A-Fa-f]+),', line)
            if match:
                d9_hex = int(match.group(1), 16)
                d9_ch1_active = (d9_hex & 0x0001) != 0
        elif '// D10' in line:
            match = re.search(r'\{0x([0-9A-Fa-f]+),\s*0x([0-9A-Fa-f]+)\}', line)
            if match:
                d10_first = int(match.group(1), 16)
                d10_second = int(match.group(2), 16)  # Simpan nilai asli kedua
                if d9_ch1_active:
                    # FORCE CH1+CH15+CH16 ON di bagian pertama saja
                    d10_first |= 0xC001  # Set bit 0, 14, 15
                    # d10_second tetap seperti aslinya (jangan diubah!)
                line = re.sub(r'\{0x[0-9A-Fa-f]+,\s*0x[0-9A-Fa-f]+\}', 
                             f'{{0x{d10_first:04X}, 0x{d10_second:04X}}}', line)
    
    output_lines.append(line)

with open(output_file, 'w', encoding='utf-8') as f:
    f.writelines(output_lines)

print(f"✅ Updated {output_file}")
print("Rules applied:")
print("  1. D1, D2, D3: Kalau nyala → FULL 16 channel (0xFFFF, 0x0000)")
print("  2. D1/D2/D3 ada yang nyala → D8 FULL 16 channel (0xFFFF, 0x0000)")
print("  3. D9 CH1 ON → D10 CH1+CH15+CH16 ON")
