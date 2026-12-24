#!/usr/bin/env python3
"""Check duration of all 4 shows"""

import re

shows = [
    ('Show 1', 'standalone_11DECODER_16CH/show1_data.h'),
    ('Show 2', 'standalone_11DECODER_16CH/show2_data.h'),
    ('Show 3', 'standalone_11DECODER_16CH/show3_data.h'),
    ('Show 4', 'standalone_11DECODER_16CH/show4_data.h'),
]

print("="*70)
print("ALL SHOWS DURATION SUMMARY")
print("="*70)
print()

for show_name, filename in shows:
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Try to find duration
    if 'show1' in filename:
        duration_match = re.search(r'const int show1Duration = (\d+);', content)
        step_count_match = re.search(r'const int show1StepCount = (\d+);', content)
    elif 'show2' in filename:
        duration_match = re.search(r'const unsigned long show2Duration = (\d+);', content)
        step_count_match = re.search(r'const int show2StepCount = (\d+);', content)
    elif 'show3' in filename:
        duration_match = re.search(r'const unsigned long show3Duration = (\d+);', content)
        step_count_match = re.search(r'const int show3StepCount = (\d+);', content)
    elif 'show4' in filename:
        duration_match = re.search(r'const unsigned long show4Duration = (\d+);', content)
        step_count_match = re.search(r'const int show4StepCount = (\d+);', content)
    
    if duration_match:
        duration = int(duration_match.group(1))
        minutes = duration // 60
        seconds = duration % 60
        
        step_count = int(step_count_match.group(1)) if step_count_match else 0
        
        print(f"{show_name}:")
        print(f"  Duration: {duration}s ({minutes}:{seconds:02d})")
        print(f"  Steps: {step_count}")
        print()
    else:
        print(f"{show_name}: Duration not found")
        print()

print("="*70)
print("TOTAL SUMMARY")
print("="*70)

# Calculate totals
total_duration = 0
total_steps = 0

for show_name, filename in shows:
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    if 'show1' in filename:
        duration_match = re.search(r'const int show1Duration = (\d+);', content)
        step_count_match = re.search(r'const int show1StepCount = (\d+);', content)
    elif 'show2' in filename:
        duration_match = re.search(r'const unsigned long show2Duration = (\d+);', content)
        step_count_match = re.search(r'const int show2StepCount = (\d+);', content)
    elif 'show3' in filename:
        duration_match = re.search(r'const unsigned long show3Duration = (\d+);', content)
        step_count_match = re.search(r'const int show3StepCount = (\d+);', content)
    elif 'show4' in filename:
        duration_match = re.search(r'const unsigned long show4Duration = (\d+);', content)
        step_count_match = re.search(r'const int show4StepCount = (\d+);', content)
    
    if duration_match:
        total_duration += int(duration_match.group(1))
    if step_count_match:
        total_steps += int(step_count_match.group(1))

total_minutes = total_duration // 60
total_seconds = total_duration % 60

print(f"\nTotal duration: {total_duration}s ({total_minutes}:{total_seconds:02d})")
print(f"Total steps: {total_steps}")
print(f"Average per show: {total_duration/4:.1f}s ({total_duration/4/60:.1f} minutes)")
