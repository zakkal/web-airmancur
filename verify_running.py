#!/usr/bin/env python3
"""Verify running effect in Show 2 and Show 3"""
import re

def verify_running(filename, show_name):
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    steps = list(re.finditer(r'\{(\d+),\s*\{([^}]+)\}\}', content))
    
    print(f"\n=== Running Effect Verification ({show_name}) ===\n")
    
    running_steps = []
    for i, step in enumerate(steps):
        channels = [int(x.strip()) for x in step.group(2).split(',')]
        d4 = channels[48:64]
        d5 = channels[64:80]
        d6 = channels[80:96]
        
        d4_on = sum(1 for c in d4 if c > 0)
        d5_on = sum(1 for c in d5 if c > 0)
        d6_on = sum(1 for c in d6 if c > 0)
        
        if d4_on > 0 or d5_on > 0 or d6_on > 0:
            running_steps.append({
                'index': i,
                'time': int(step.group(1)),
                'd4': d4_on,
                'd5': d5_on,
                'd6': d6_on
            })
    
    if running_steps:
        print(f"Found {len(running_steps)} steps with D4/D5/D6 active\n")
        print("First 10 running steps:")
        for rs in running_steps[:10]:
            print(f"  Step {rs['index']} @ {rs['time']}ms ({rs['time']/1000:.1f}s): D4={rs['d4']}ch D5={rs['d5']}ch D6={rs['d6']}ch")
        
        # Check if accumulative
        is_accumulative = all(
            running_steps[i]['d4'] <= running_steps[i+1]['d4'] or running_steps[i+1]['d4'] == 0
            for i in range(min(10, len(running_steps)-1))
        )
        print(f"\n✓ Accumulative pattern detected: {is_accumulative}")
    else:
        print("No D4/D5/D6 activity found!")

# Verify both shows
verify_running(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show2_data.h', 'Show 2')
verify_running(r'c:\projectwater\projectwater mqtt\standalone_11DECODER_16CH\show3_data.h', 'Show 3')
