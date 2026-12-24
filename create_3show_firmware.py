#!/usr/bin/env python3
"""
Create 3-Show Firmware from scratch
Much simpler approach - read the base 2-show firmware and add Show 3 manually
"""

import os
import re

print("🎵 Creating 3-Show Firmware...")

# Read base firmware (2-show version)
base_file = "standalone_9decoder_2SHOWS_COMPLETE/standalone_9decoder_2SHOWS_COMPLETE.ino"
with open(base_file, 'r', encoding='utf-8', errors='ignore') as f:
    firmware = f.read()

print(f"✓ Read base firmware ({len(firmware)} bytes)")

# Read show data files
def count_steps(filename):
    """Count steps in show data file"""
    steps = set()
    with open(filename, 'r') as f:
        for line in f:
            parts = line.strip().split(',')
            if len(parts) == 4:
                steps.add(int(parts[0]))
    return len(steps)

show1_steps = count_steps("monas_running_slow_data.txt")
show2_steps = count_steps("monas_show2_data.txt") 
show3_steps = count_steps("monas_show3_data.txt")

print(f"✓ Show 1: {show1_steps} steps")
print(f"✓ Show 2: {show2_steps} steps")
print(f"✓ Show 3: {show3_steps} steps")

# Add Show 3 variables after Show 2 declarations
show3_vars = f"""
// === SHOW 3: RASA SAYANGE (2:45) ===
int show3CurrentStep = 0;
int show3TotalSteps = {show3_steps};
const char* show3Name = "RASA SAYANGE";
int show3Duration = 165; // 2:45 in seconds

"""

# Find where to insert (after show2 declarations)
insert_point = firmware.find("// === WEB SERVER ===")
if insert_point > 0:
    firmware = firmware[:insert_point] + show3_vars + firmware[insert_point:]
    print("✓ Added Show 3 variables")

# Update startShow() function to support show 3
old_start = """void startShow(int showNumber = 1) {
  if (isPlaying) {
    Serial.println("⚠️  Already playing, stopping first");
    stopShow();
    delay(100);
  }
  
  currentShowNumber = showNumber;
  
  if (showNumber == 1) {
    currentStep = 0;
    totalSteps = show1TotalSteps;
    showName = show1Name;
    showDuration = show1Duration;
  } else if (showNumber == 2) {
    show2CurrentStep = 0;
    totalSteps = show2TotalSteps;
    showName = show2Name;
    showDuration = show2Duration;
  }"""

new_start = """void startShow(int showNumber = 1) {
  if (isPlaying) {
    Serial.println("⚠️  Already playing, stopping first");
    stopShow();
    delay(100);
  }
  
  currentShowNumber = showNumber;
  
  if (showNumber == 1) {
    currentStep = 0;
    totalSteps = show1TotalSteps;
    showName = show1Name;
    showDuration = show1Duration;
  } else if (showNumber == 2) {
    show2CurrentStep = 0;
    totalSteps = show2TotalSteps;
    showName = show2Name;
    showDuration = show2Duration;
  } else if (showNumber == 3) {
    show3CurrentStep = 0;
    totalSteps = show3TotalSteps;
    showName = show3Name;
    showDuration = show3Duration;
  }"""

firmware = firmware.replace(old_start, new_start)
print("✓ Updated startShow() for 3 shows")

# Add Show 3 step execution in playShow()
old_play = """  } else if (currentShowNumber == 2) {
    // Show 2 step execution
    if (show2CurrentStep < show2TotalSteps) {
      executeShow2Step(show2CurrentStep);
      show2CurrentStep++;
    } else {
      Serial.println("✅ Show 2 finished!");
      stopShow();
      return;
    }
  }"""

new_play = """  } else if (currentShowNumber == 2) {
    // Show 2 step execution
    if (show2CurrentStep < show2TotalSteps) {
      executeShow2Step(show2CurrentStep);
      show2CurrentStep++;
    } else {
      Serial.println("✅ Show 2 finished!");
      stopShow();
      return;
    }
  } else if (currentShowNumber == 3) {
    // Show 3 step execution
    if (show3CurrentStep < show3TotalSteps) {
      executeShow3Step(show3CurrentStep);
      show3CurrentStep++;
    } else {
      Serial.println("✅ Show 3 finished!");
      stopShow();
      return;
    }
  }"""

firmware = firmware.replace(old_play, new_play)
print("✓ Updated playShow() for Show 3")

# Add /start3 endpoint
old_endpoints = """  server.on("/start1", handleStart1);  // Show 1: TANAH AIRKU
  server.on("/start2", handleStart2);  // Show 2: BUNGONG JEUMPA
  server.on("/start", handleStart);    // Backward compatibility"""

new_endpoints = """  server.on("/start1", handleStart1);  // Show 1: TANAH AIRKU
  server.on("/start2", handleStart2);  // Show 2: BUNGONG JEUMPA
  server.on("/start3", handleStart3);  // Show 3: RASA SAYANGE
  server.on("/start", handleStart);    // Backward compatibility"""

firmware = firmware.replace(old_endpoints, new_endpoints)
print("✓ Added /start3 endpoint")

# Add handleStart3() function before setup()
handle_start3 = """
void handleStart3() {
  Serial.println("🎵 Web request: START SHOW 3 (RASA SAYANGE)");
  startShow(3);
  
  String response = "{\\"status\\":\\"ok\\",\\"message\\":\\"Show 3 started\\",\\"show\\":3,\\"name\\":\\"RASA SAYANGE\\",\\"duration\\":165}";
  server.send(200, "application/json", response);
}

"""

setup_pos = firmware.find("void setup() {")
if setup_pos > 0:
    firmware = firmware[:setup_pos] + handle_start3 + firmware[setup_pos:]
    print("✓ Added handleStart3() function")

# Add executeShow3Step() placeholder (will be injected with data)
execute_show3 = """
// === SHOW 3 DATA INJECTION POINT ===
void executeShow3Step(int step) {
  // Show 3 choreography data will be injected here by Python script
  Serial.println("⚠️  Show 3 data not injected yet!");
}

"""

handle_pos = firmware.find("void handleStart3()")
if handle_pos > 0:
    firmware = firmware[:handle_pos] + execute_show3 + firmware[handle_pos:]
    print("✓ Added executeShow3Step() placeholder")

# Update metadata
firmware = firmware.replace("2-Show System", "3-Show System")
firmware = firmware.replace("2 Shows", "3 Shows")

# Save template
template_folder = "standalone_9decoder_3SHOWS_TEMPLATE"
os.makedirs(template_folder, exist_ok=True)
template_file = f"{template_folder}/{template_folder}.ino"

with open(template_file, 'w', encoding='utf-8') as f:
    f.write(firmware)

print(f"✓ Saved template: {template_file} ({len(firmware)} bytes)")
print("\n✅ Template ready! Now running injection script...")

# Now run the injection script
os.system("python inject_3shows.py")
