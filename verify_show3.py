#!/usr/bin/env python3
"""Verify Show 3 D9→D10 trigger"""

# Step 20000 from updated file
step_20000 = [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,255,255,0,0,0,0,0,0,0,0,255,255,0,255,255,0,255,0,0,0,0,0,0,0,0,0,0,0,0,0,255,255,0,0,0,0,0,0,0,0,0,0,0,255,255,0,0,0]

print("Step 20000 Analysis:")
print("=" * 60)

# D9 (decoder 8): bytes 128-143
d9_bytes = step_20000[128:144]
print(f"D9 (bytes 128-143): {d9_bytes}")
d9_ch1 = d9_bytes[0] == 255
print(f"D9 CH1 active: {d9_ch1}")

# D10 (decoder 9): bytes 144-159
d10_bytes = step_20000[144:160]
print(f"\nD10 (bytes 144-159): {d10_bytes}")
d10_ch1 = d10_bytes[0] == 255    # CH1 (bit 0)
d10_ch15 = d10_bytes[14] == 255  # CH15 (bit 14)
d10_ch16 = d10_bytes[15] == 255  # CH16 (bit 15)
print(f"D10 CH1: {d10_ch1}, CH15: {d10_ch15}, CH16: {d10_ch16}")

if d9_ch1:
    if d10_ch1 and d10_ch15 and d10_ch16:
        print("\n✅ D9 CH1 → D10 trigger WORKING (CH1+15+16 ON)")
    else:
        print("\n❌ D9 CH1 → D10 trigger NOT WORKING")
        print(f"   Expected: CH1=True, CH15=True, CH16=True")
        print(f"   Got: CH1={d10_ch1}, CH15={d10_ch15}, CH16={d10_ch16}")
else:
    print("\n⚠️  D9 CH1 is OFF, trigger should not activate")
