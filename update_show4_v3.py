#!/usr/bin/env python3
"""
Update Show 4 data in Arduino file with new flickering choreography
"""

def update_show4_data():
    # Read new show4 data
    with open('show4_data_clean_v3.txt', 'r', encoding='utf-8', errors='ignore') as f:
        new_show4_data = f.read()
    
    # Extract only the C++ array definition
    start_marker = "// ===== SHOW 4 DATA"
    end_marker = "const int show4StepCount"
    
    start_idx = new_show4_data.find(start_marker)
    end_idx = new_show4_data.find(end_marker)
    
    if start_idx == -1 or end_idx == -1:
        print("Error: Could not find Show 4 data markers")
        return False
    
    # Include the show4StepCount line
    end_idx = new_show4_data.find('\n', end_idx) + 1
    new_data_block = new_show4_data[start_idx:end_idx]
    
    # Read Arduino file
    with open(r'standalone_final_v2\standalone_final_v2.ino', 'r', encoding='utf-8') as f:
        arduino_content = f.read()
    
    # Find and replace Show 4 data block
    old_start = arduino_content.find("// ===== SHOW 4 DATA")
    if old_start == -1:
        print("Error: Could not find Show 4 data in Arduino file")
        return False
    
    # Find the end of show4StepCount line
    old_end = arduino_content.find("const int show4StepCount", old_start)
    old_end = arduino_content.find('\n', old_end) + 1
    
    # Replace the block
    new_arduino_content = arduino_content[:old_start] + new_data_block + arduino_content[old_end:]
    
    # Write back
    with open(r'standalone_final_v2\standalone_final_v2.ino', 'w', encoding='utf-8') as f:
        f.write(new_arduino_content)
    
    print("✓ Show 4 data updated successfully!")
    print("✓ Now has random flicker effect from 24s to 124s")
    return True

if __name__ == '__main__':
    update_show4_data()
