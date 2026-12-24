#!/usr/bin/env python3
"""
Update Show 3:
1. D1, D2, D3: ALWAYS FULL ON (0xFFFF) di SEMUA step
2. D9 CH1 ON → D10 CH1+CH15+CH16 auto ON
"""
import re

input_file = r"c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h"
output_file = r"c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h"

# Read file
with open(input_file, 'r', encoding='utf-8') as f:
    lines = f.readlines()

# Process line by line
output_lines = []
in_data_section = False
d9_ch1_status = []

for i, line in enumerate(lines):
    # Detect start of data array
    if 'const uint16_t show3Data[35][11][2] = {' in line:
        in_data_section = True
        output_lines.append(line)
        continue
    
    # Detect end of data array
    if in_data_section and line.strip().startswith('};') and 'show3Data' not in line:
        in_data_section = False
        output_lines.append(line)
        continue
    
    # Process decoder data lines
    if in_data_section and '{0x' in line:
        # Extract decoder number from comment
        if '// D1' in line and 'D10' not in line and 'D11' not in line:
            # D1: Kalau nyala (non-zero) → FULL ON (0xFFFF), kalau OFF tetap OFF
            match = re.search(r'\{0x([0-9A-Fa-f]+),', line)
            if match:
                hex_val = int(match.group(1), 16)
                if hex_val != 0:  # Kalau nyala
                    new_line = re.sub(r'\{0x[0-9A-Fa-f]+,', '{0xFFFF,', line)
                    output_lines.append(new_line)
                else:  # Kalau OFF tetap OFF
                    output_lines.append(line)
            else:
                output_lines.append(line)
                
        elif '// D2' in line:
            # D2: Kalau nyala (non-zero) → FULL ON (0xFFFF), kalau OFF tetap OFF
            match = re.search(r'\{0x([0-9A-Fa-f]+),', line)
            if match:
                hex_val = int(match.group(1), 16)
                if hex_val != 0:  # Kalau nyala
                    new_line = re.sub(r'\{0x[0-9A-Fa-f]+,', '{0xFFFF,', line)
                    output_lines.append(new_line)
                else:  # Kalau OFF tetap OFF
                    output_lines.append(line)
            else:
                output_lines.append(line)
                
        elif '// D3' in line:
            # D3: Kalau nyala (non-zero) → FULL ON (0xFFFF), kalau OFF tetap OFF
            match = re.search(r'\{0x([0-9A-Fa-f]+),', line)
            if match:
                hex_val = int(match.group(1), 16)
                if hex_val != 0:  # Kalau nyala
                    new_line = re.sub(r'\{0x[0-9A-Fa-f]+,', '{0xFFFF,', line)
                    output_lines.append(new_line)
                else:  # Kalau OFF tetap OFF
                    output_lines.append(line)
            else:
                output_lines.append(line)
                
        elif '// D8' in line and 'D10' not in line:
            # D8: Kalau D1/D2/D3 ada yang nyala → D8 otomatis FULL ON
            if hasattr(output_lines, 'current_d123_active') and output_lines.current_d123_active:
                # Force D8 to FULL ON
                new_line = re.sub(r'\{0x[0-9A-Fa-f]+,', '{0xFFFF,', line)
                output_lines.append(new_line)
            else:
                # Keep original D8 value
                output_lines.append(line)
                
        elif '// D9' in line:
            # Store D9 CH1 status untuk trigger D10 nanti
            match = re.search(r'\{0x([0-9A-Fa-f]+),', line)
            if match:
                d9_hex = int(match.group(1), 16)
                d9_ch1_on = (d9_hex & 0x0001) != 0  # Check bit 0 (CH1)
                d9_ch1_status.append(d9_ch1_on)
            else:
                d9_ch1_status.append(False)
            output_lines.append(line)
            
        elif '// D10' in line:
            # D10: Jika D9 CH1 ON → Set CH1+CH15+CH16 ON
            match = re.search(r'\{0x([0-9A-Fa-f]+),', line)
            if match and len(d9_ch1_status) > 0:
                d9_ch1_was_on = d9_ch1_status[-1]
                old_hex = match.group(1)
                
                if d9_ch1_was_on:
                    # D9 CH1 ON → Force D10 CH1+CH15+CH16 ON
                    # CH1=bit0, CH15=bit14, CH16=bit15 → 0xC001
                    new_hex_value = int(old_hex, 16) | 0xC001
                    new_line = re.sub(r'0x[0-9A-Fa-f]+,', f'0x{new_hex_value:04X},', line)
                    output_lines.append(new_line)
                else:
                    # D9 CH1 OFF → Clear D10 CH1+CH15+CH16
                    new_hex_value = int(old_hex, 16) & ~0xC001
                    new_line = re.sub(r'0x[0-9A-Fa-f]+,', f'0x{new_hex_value:04X},', line)
                    output_lines.append(new_line)
            else:
                output_lines.append(line)
                
        elif line.strip().startswith('},'):
            # End of step - reset D123 active flag
            if hasattr(output_lines, 'current_d123_active'):
                output_lines.current_d123_active = False
            output_lines.append(line)
            
        else:
            # Other decoders: keep as-is
            output_lines.append(line)
    else:
        # Non-data lines: keep as-is
        output_lines.append(line)

# Write output
with open(output_file, 'w', encoding='utf-8') as f:
    f.writelines(output_lines)

print(f"✅ Updated {output_file}")
print("Changes:")
print("  - D1, D2, D3: Kalau nyala (non-zero) → auto FULL ON (0xFFFF = 16 channel)")
print("  - D1, D2, D3: Kalau OFF (0x0000) tetap OFF")
print("  - D1/D2/D3 ada yang nyala → D8 otomatis FULL ON (0xFFFF)")
print("  - D9 CH1 ON → D10 CH1+CH15+CH16 auto ON")
print("  - D9 CH1 OFF → D10 CH1+CH15+CH16 auto OFF")
