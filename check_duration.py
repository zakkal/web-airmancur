import re

for show_num in [2, 3]:
    filename = f'standalone_11DECODER_16CH/show{show_num}_data.h'
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    matches = list(re.finditer(r'\{(\d+),', content))
    if matches:
        last_timestamp_ms = int(matches[-1].group(1))
        duration_sec = (last_timestamp_ms // 1000) + 8
        print(f"Show {show_num}:")
        print(f"  Last timestamp: {last_timestamp_ms}ms ({last_timestamp_ms/1000:.1f}s)")
        print(f"  Suggested duration: {duration_sec}s ({duration_sec//60}:{duration_sec%60:02d})")
        print()
