#!/usr/bin/env python3
"""
Simple approach: Read 2-show firmware, add Show 3 structure manually
No complex parsing - just add the minimum code needed
"""

import os

print("🎵 Adding Show 3 to firmware (simple method)...")

# Read 2-show firmware
base_file = "standalone_9decoder_2SHOWS_COMPLETE/standalone_9decoder_2SHOWS_COMPLETE.ino"
with open(base_file, 'r', encoding='utf-8', errors='ignore') as f:
    code = f.read()

print(f"✓ Read base firmware")

# Count Show 3 steps
show3_steps = 825  # We know this from earlier
print(f"✓ Show 3 has {show3_steps} steps")

#  1. Add Show 3 variables
show3_vars = f"""
// === SHOW 3: RASA SAYANGE (2:45) ===
int show3CurrentStep = 0;
const int show3TotalSteps = {show3_steps};
const char* show3Name = "RASA SAYANGE";
const int show3Duration = 165; // seconds

"""

# Insert before "// === WEB SERVER ==="
insert_pos = code.find("// === WEB SERVER ===")
code = code[:insert_pos] + show3_vars + code[insert_pos:]
print("✓ Added Show 3 variables")

# 2. Update startShow() - add show 3 case
old_start_code = """  } else if (showNumber == 2) {
    show2CurrentStep = 0;
    totalSteps = show2TotalSteps;
    showName = show2Name;
    showDuration = show2Duration;
  }
  
  isPlaying = true;"""

new_start_code = """  } else if (showNumber == 2) {
    show2CurrentStep = 0;
    totalSteps = show2TotalSteps;
    showName = show2Name;
    showDuration = show2Duration;
  } else if (showNumber == 3) {
    show3CurrentStep = 0;
    totalSteps = show3TotalSteps;
    showName = show3Name;
    showDuration = show3Duration;
  }
  
  isPlaying = true;"""

code = code.replace(old_start_code, new_start_code)
print("✓ Updated startShow()")

# 3. Add Show 3 execution in playShow()
old_play_code = """      stopShow();
      return;
    }
  }
  
  // Update progress"""

new_play_code = """      stopShow();
      return;
    }
  } else if (currentShowNumber == 3) {
    if (show3CurrentStep < show3TotalSteps) {
      executeShow3Step(show3CurrentStep);
      show3CurrentStep++;
    } else {
      Serial.println("✅ Show 3 complete!");
      stopShow();
      return;
    }
  }
  
  // Update progress"""

code = code.replace(old_play_code, new_play_code)
print("✓ Updated playShow()")

# 4. Add handleStart3() function
handle_start3_func = """
void handleStart3() {
  Serial.println("🎵 Starting Show 3: RASA SAYANGE");
  startShow(3);
  server.send(200, "application/json", "{\\"status\\":\\"ok\\",\\"show\\":3}");
}
"""

# Insert before setup()
setup_pos = code.find("void setup() {")
code = code[:setup_pos] + handle_start3_func + "\n" + code[setup_pos:]
print("✓ Added handleStart3()")

# 5. Add /start3 endpoint in setup()
old_endpoint = """  server.on("/start2", handleStart2);"""
new_endpoint = """  server.on("/start2", handleStart2);
  server.on("/start3", handleStart3);"""

code = code.replace(old_endpoint, new_endpoint)
print("✓ Added /start3 endpoint")

# 6. Add executeShow3Step() stub (data will be huge, so just stub for now)
execute_stub = """
void executeShow3Step(int step) {
  // Show 3: ALL channels ON (200) + 5 random BLINK (255)
  // Simplified version - set all channels to 200, then random 5 to 255
  
  // Base: All ON at 200
  for (int d = 0; d < 9; d++) {
    for (int c = 0; c < 30; c++) {
      setChannel(d, c, 200);
    }
  }
  
  // Random 5 channels to 255 (using step as seed)
  int seed = step * 7 + 13;
  for (int i = 0; i < 5; i++) {
    seed = (seed * 1103515245 + 12345) & 0x7fffffff;
    int randomCh = seed % 270;
    int decoder = randomCh / 30;
    int channel = randomCh % 30;
    setChannel(decoder, channel, 255);
  }
  
  updateDMX();
}
"""

# Insert before handleStart3()
start3_pos = code.find("void handleStart3()")
code = code[:start3_pos] + execute_stub + "\n" + code[start3_pos:]
print("✓ Added executeShow3Step() (runtime random)")

# Update metadata
code = code.replace("2-Show System", "3-Show System")
code = code.replace("2 Shows Loaded", "3 Shows Loaded")

# Save output
output_folder = "standalone_9decoder_3SHOWS_FINAL"
os.makedirs(output_folder, exist_ok=True)
output_file = f"{output_folder}/{output_folder}.ino"

with open(output_file, 'w', encoding='utf-8') as f:
    f.write(code)

file_size_mb = len(code) / (1024 * 1024)
print(f"\n✅ SUCCESS!")
print(f"📂 Output: {output_file}")
print(f"📊 Size: {file_size_mb:.2f} MB")
print("\n🎵 Shows:")
print("   1. TANAH AIRKU (3:11) - ALL ON + 3 blinks [injected data]")
print("   2. BUNGONG JEUMPA (3:09) - Dynamic [injected data]")
print("   3. RASA SAYANGE (2:45) - ALL ON + 5 blinks [runtime random]")
print("\n📌 Note: Show 3 uses runtime random (lighter firmware)")
print("\n🔧 Ready to upload to ESP32!")
