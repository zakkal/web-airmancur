#!/usr/bin/env python3
"""
Inject Show 2 Data and Add Dual-Show Support to ESP32 Firmware
Creates: standalone_9decoder_2SHOWS_COMPLETE.ino
"""

import os
import re

# File paths
show2_data_file = r"c:\projectwater\projectwater mqtt\monas_show2_data.txt"
input_firmware = r"c:\projectwater\projectwater mqtt\standalone_9decoder_monas_COMPLETE\standalone_9decoder_monas_COMPLETE.ino"
output_firmware = r"c:\projectwater\projectwater mqtt\standalone_9decoder_2SHOWS_COMPLETE\standalone_9decoder_2SHOWS_COMPLETE.ino"

# Output directory
output_dir = os.path.dirname(output_firmware)
os.makedirs(output_dir, exist_ok=True)

print("=" * 60)
print("🎵 MONAS DUAL-SHOW FIRMWARE INJECTOR")
print("=" * 60)

# 1. Read Show 2 choreography data
print("\n📖 Reading Show 2 choreography data...")
with open(show2_data_file, 'r') as f:
    show2_data = f.read()

# Extract step count from Show 2 data
show2_step_match = re.search(r'const int show2StepCount = (\d+);', show2_data)
if show2_step_match:
    show2_step_count = int(show2_step_match.group(1))
    print(f"✅ Show 2: {show2_step_count} steps")
else:
    print("❌ Could not find step count in Show 2 data!")
    exit(1)

# 2. Read original firmware
print("📖 Reading original firmware...")
with open(input_firmware, 'r', encoding='utf-8') as f:
    firmware = f.read()

# 3. Update header comment
print("✏️ Updating header...")
firmware = firmware.replace(
    "MONAS 9 DECODER - WEB CONTROL - ONE-SHOT MODE",
    "MONAS 9 DECODER - DUAL SHOW SYSTEM - ONE-SHOT MODE"
)

firmware = firmware.replace(
    "Duration: 3:11 (191 seconds)",
    """Duration: Show 1 = 3:11 (191s), Show 2 = 3:09 (189s)
 * Shows: 2 (selectable via web)"""
)

# 4. Update web endpoints in header
old_endpoints = """ * Web Endpoints:
 * - GET /start - Start show
 * - GET /stop - Stop show
 * - GET /vol+ - Volume up
 * - GET /vol- - Volume down
 * - GET /status - Get current status (JSON)
 */"""

new_endpoints = """ * Web Endpoints:
 * - GET /start1 - Start Show 1 (TANAH AIRKU - 3:11)
 * - GET /start2 - Start Show 2 (BUNGONG JEUMPA - 3:09)
 * - GET /start - Start Show 1 (default, backward compatibility)
 * - GET /stop - Stop show
 * - GET /vol+ - Volume up
 * - GET /vol- - Volume down
 * - GET /status - Get current status (JSON)
 */"""

firmware = firmware.replace(old_endpoints, new_endpoints)

# 5. Rename Show 1 variables
print("✏️ Renaming Show 1 variables...")
firmware = firmware.replace('show9DecoderStepCount', 'show1StepCount')
firmware = firmware.replace('show9DecoderSteps', 'show1Steps')

# 6. Add Show 2 data after Show 1 data
print("✏️ Injecting Show 2 choreography...")

# Find the end of Show 1 data
# Look for "const ShowStep show1Steps[] PROGMEM = {" then find the matching "};"
show1_start = firmware.find('const ShowStep show1Steps[] PROGMEM = {')
if show1_start == -1:
    print("❌ Could not find Show 1 data array!")
    exit(1)

# Find the closing "};" after the opening
# Count braces to find the matching closing brace
brace_count = 0
pos = show1_start
found_opening = False

while pos < len(firmware):
    if firmware[pos] == '{':
        brace_count += 1
        found_opening = True
    elif firmware[pos] == '}':
        brace_count -= 1
        if found_opening and brace_count == 0:
            # Found the matching closing brace, now find the semicolon
            semicolon_pos = firmware.find(';', pos)
            if semicolon_pos != -1:
                show1_end_pos = semicolon_pos + 1
                break
    pos += 1
else:
    print("❌ Could not find closing brace for Show 1 data!")
    exit(1)

# Insert Show 2 data
show2_injection = f"\n\n// ===== SHOW 2 DATA (BUNGONG JEUMPA - 3:09) =====\n{show2_data}\n"
firmware = firmware[:show1_end_pos] + show2_injection + firmware[show1_end_pos:]

# 7. Update startShow() and stopShow() functions to handle both shows
print("✏️ Updating show control functions...")

# Find and replace startShow()
old_start_show = """void startShow() {
  if (isPlaying) return;
  
  Serial.println("\\n🎬 STARTING SHOW 1...");
  
  currentShow = 1;
  isPlaying = true;
  currentStepIndex = 0;
  showStartTime = millis();
  
  // Play audio (Track 001.mp3)
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("🎵 Audio started (001.mp3)");
  }
  
  Serial.println("✅ Show started!");
}"""

new_start_show = """void startShow(int showNumber = 1) {
  if (isPlaying) return;
  
  if (showNumber < 1 || showNumber > 2) {
    Serial.printf("❌ Invalid show number: %d\\n", showNumber);
    return;
  }
  
  Serial.printf("\\n🎬 STARTING SHOW %d...\\n", showNumber);
  
  currentShow = showNumber;
  isPlaying = true;
  currentStepIndex = 0;
  showStartTime = millis();
  
  // Play audio (Track 001.mp3 or 002.mp3)
  if (dfPlayerReady) {
    dfPlayer.play(showNumber);
    Serial.printf("🎵 Audio started (00%d.mp3)\\n", showNumber);
  }
  
  Serial.printf("✅ Show %d started!\\n", showNumber);
}"""

firmware = firmware.replace(old_start_show, new_start_show)

# 8. Update stopShow() to show which show stopped
old_stop_show = """void stopShow() {
  if (!isPlaying) return;
  
  Serial.println("\\n⏹️ STOPPING SHOW...");
  
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  
  // Stop audio
  if (dfPlayerReady) {
    dfPlayer.stop();
    Serial.println("🔇 Audio stopped");
  }
  
  // Clear all channels
  memset(dmxData, 0, sizeof(dmxData));
  
  Serial.println("✅ Show stopped!");
}"""

new_stop_show = """void stopShow() {
  if (!isPlaying) return;
  
  Serial.printf("\\n⏹️ STOPPING SHOW %d...\\n", currentShow);
  
  isPlaying = false;
  int stoppedShow = currentShow;
  currentShow = 0;
  currentStepIndex = 0;
  
  // Stop audio
  if (dfPlayerReady) {
    dfPlayer.stop();
    Serial.println("🔇 Audio stopped");
  }
  
  // Clear all channels
  memset(dmxData, 0, sizeof(dmxData));
  
  Serial.printf("✅ Show %d stopped!\\n", stoppedShow);
}"""

firmware = firmware.replace(old_stop_show, new_stop_show)

# 9. Add updateShow2() function after updateShow1()
print("✏️ Adding updateShow2() function...")

update_show1_end = firmware.find('void handleRoot() {')
if update_show1_end == -1:
    print("❌ Could not find handleRoot() function!")
    exit(1)

update_show2_function = """
// Update Show 2 (BUNGONG JEUMPA - 3:09)
void updateShow2() {
  if (!isPlaying || currentShow != 2) return;
  
  unsigned long currentTime = millis() - showStartTime;
  
  // Find current step
  while (currentStepIndex < show2StepCount - 1) {
    ShowStep nextStep;
    memcpy_P(&nextStep, &show2Steps[currentStepIndex + 1], sizeof(ShowStep));
    if (currentTime < nextStep.timestamp) break;
    currentStepIndex++;
  }
  
  // Load current step from PROGMEM
  ShowStep currentStep;
  memcpy_P(&currentStep, &show2Steps[currentStepIndex], sizeof(ShowStep));
  
  // Update DMX data
  for (int i = 0; i < TOTAL_CHANNELS; i++) {
    dmxData[i + 1] = currentStep.channels[i];
  }
  
  // ONE-SHOT: Auto-stop after last step + 2 seconds
  if (currentStepIndex >= show2StepCount - 1) {
    ShowStep lastStep;
    memcpy_P(&lastStep, &show2Steps[show2StepCount - 1], sizeof(ShowStep));
    if (currentTime > lastStep.timestamp + 2000) {
      Serial.println("\\n🏁 Show 2 completed (ONE-SHOT mode)");
      stopShow();
    }
  }
}

"""

firmware = firmware[:update_show1_end] + update_show2_function + firmware[update_show1_end:]

# 10. Update web handlers
print("✏️ Updating web handlers...")

# Replace handleStart()
old_handle_start = """void handleStart() {
  startShow();
  server.send(200, "text/plain", "Show started!");
}"""

new_handle_start = """void handleStart() {
  startShow(1); // Default to Show 1 for backward compatibility
  server.send(200, "text/plain", "Show 1 started!");
}

void handleStart1() {
  startShow(1);
  server.send(200, "text/plain", "Show 1 started (TANAH AIRKU - 3:11)");
}

void handleStart2() {
  startShow(2);
  server.send(200, "text/plain", "Show 2 started (BUNGONG JEUMPA - 3:09)");
}"""

firmware = firmware.replace(old_handle_start, new_handle_start)

# Update handleStatus()
old_handle_status = """void handleStatus() {
  String json = "{";
  json += "\\"playing\\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\\"step\\":" + String(currentStepIndex) + ",";
  json += "\\"totalSteps\\":" + String(show9DecoderStepCount) + ",";
  
  if (isPlaying) {
    unsigned long elapsed = millis() - showStartTime;
    int seconds = elapsed / 1000;
    int minutes = seconds / 60;
    seconds = seconds % 60;
    json += "\\"time\\":\\"" + String(minutes) + ":" + (seconds < 10 ? "0" : "") + String(seconds) + "\\",";
    json += "\\"progress\\":" + String((currentStepIndex * 100) / show9DecoderStepCount);
  } else {
    json += "\\"time\\":\\"0:00\\",";
    json += "\\"progress\\":0";
  }
  
  json += "}";
  server.send(200, "application/json", json);
}"""

new_handle_status = """void handleStatus() {
  int totalSteps = (currentShow == 2) ? show2StepCount : show1StepCount;
  
  String json = "{";
  json += "\\"playing\\":" + String(isPlaying ? "true" : "false") + ",";
  json += "\\"show\\":" + String(currentShow) + ",";
  json += "\\"step\\":" + String(currentStepIndex) + ",";
  json += "\\"totalSteps\\":" + String(totalSteps) + ",";
  
  if (isPlaying) {
    unsigned long elapsed = millis() - showStartTime;
    int seconds = elapsed / 1000;
    int minutes = seconds / 60;
    seconds = seconds % 60;
    json += "\\"time\\":\\"" + String(minutes) + ":" + (seconds < 10 ? "0" : "") + String(seconds) + "\\",";
    json += "\\"progress\\":" + String((currentStepIndex * 100) / totalSteps);
  } else {
    json += "\\"time\\":\\"0:00\\",";
    json += "\\"progress\\":0";
  }
  
  json += "}";
  server.send(200, "application/json", json);
}"""

firmware = firmware.replace(old_handle_status, new_handle_status)

# 11. Update server routes in setup()
print("✏️ Updating server routes...")

old_server_setup = """  // ===== WEB SERVER SETUP =====
  server.on("/", handleRoot);
  server.on("/start", handleStart);
  server.on("/stop", handleStop);
  server.on("/vol+", handleVolUp);
  server.on("/vol-", handleVolDown);
  server.on("/status", handleStatus);"""

new_server_setup = """  // ===== WEB SERVER SETUP =====
  server.on("/", handleRoot);
  server.on("/start", handleStart);    // Default to Show 1
  server.on("/start1", handleStart1);  // Show 1: TANAH AIRKU
  server.on("/start2", handleStart2);  // Show 2: BUNGONG JEUMPA
  server.on("/stop", handleStop);
  server.on("/vol+", handleVolUp);
  server.on("/vol-", handleVolDown);
  server.on("/status", handleStatus);"""

firmware = firmware.replace(old_server_setup, new_server_setup)

# 12. Update main loop to handle both shows
print("✏️ Updating main loop...")

old_loop_update = """  // Update show
  if (isPlaying && currentShow == 1) {
    updateShow1();
  }"""

new_loop_update = """  // Update show
  if (isPlaying) {
    if (currentShow == 1) {
      updateShow1();
    } else if (currentShow == 2) {
      updateShow2();
    }
  }"""

firmware = firmware.replace(old_loop_update, new_loop_update)

# 13. Update setup() info print
old_setup_info = """  Serial.println("========================================");
  Serial.println("🚀 SYSTEM READY!");
  Serial.printf("📊 Total Steps: %d\\n", show9DecoderStepCount);
  Serial.printf("⏱️ Duration: 3:11 (ONE-SHOT)\\n");
  Serial.println("========================================\\n");"""

new_setup_info = """  Serial.println("========================================");
  Serial.println("🚀 SYSTEM READY!");
  Serial.printf("📊 Show 1: %d steps (3:11)\\n", show1StepCount);
  Serial.printf("📊 Show 2: %d steps (3:09)\\n", show2StepCount);
  Serial.println("⏱️ Mode: ONE-SHOT (auto-stop)");
  Serial.println("========================================\\n");"""

firmware = firmware.replace(old_setup_info, new_setup_info)

# 14. Write output firmware
print(f"\n💾 Writing dual-show firmware...")
with open(output_firmware, 'w', encoding='utf-8') as f:
    f.write(firmware)

print(f"✅ Created: {output_firmware}")
print(f"📏 Show 1: {firmware.count('show1StepCount')} references")
print(f"📏 Show 2: {firmware.count('show2StepCount')} references")

# File size
firmware_size_kb = len(firmware.encode('utf-8')) / 1024
print(f"📦 Firmware size: {firmware_size_kb:.1f} KB")

print("\n" + "=" * 60)
print("✅ DUAL-SHOW FIRMWARE READY!")
print("=" * 60)
print("\n📋 Web Endpoints:")
print("   - http://192.168.43.51/start1  → Show 1 (TANAH AIRKU)")
print("   - http://192.168.43.51/start2  → Show 2 (BUNGONG JEUMPA)")
print("   - http://192.168.43.51/stop    → Stop show")
print("   - http://192.168.43.51/status  → Get status")
print("\n🎵 Audio Files Required on SD Card:")
print("   - 001.mp3 → TANAH AIRKU.mp3")
print("   - 002.mp3 → BUNGONG JEUMPA.mp3")
print("\n📂 Next Steps:")
print("   1. Upload firmware to ESP32")
print("   2. Update Laravel MonasControl.php")
print("   3. Test sequence: Show 1 → 5s pause → Show 2")
print("=" * 60)
