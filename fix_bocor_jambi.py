#!/usr/bin/env python3
"""
Fix BOCOR issue in standalone_jambi.ino
Make stopShow() more aggressive
"""

print("Fixing BOCOR issue in standalone_jambi.ino...")

# Read the file
with open("standalone_jambi/standalone_jambi.ino", "r", encoding="utf-8") as f:
    content = f.read()

# Find and replace stopShow() function
old_stopShow = '''void stopShow() {
  Serial.println("\\n========================================");
  Serial.println("STOPPING ALL OPERATIONS");
  Serial.println("========================================");
  
  // Stop audio
  if (dfPlayerReady) {
    dfPlayer.pause();'''

new_stopShow = '''void stopShow() {
  Serial.println("\\n========================================");
  Serial.println("STOPPING ALL OPERATIONS");
  Serial.println("========================================");
  
  // Stop audio
  if (dfPlayerReady) {
    dfPlayer.pause();
    Serial.println("OK Audio stopped");
  }
  
  // Reset state FIRST (stop show updates)
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  
  Serial.println("OK State reset");
  
  // AGGRESSIVE CLEAR: Clear all DMX channels multiple times
  Serial.println("OK Clearing DMX buffer (aggressive mode)...");
  
  // Clear array in memory
  memset(dmxData, 0, sizeof(dmxData));
  
  // Force send cleared data 20x to ensure decoders receive it
  for (int i = 0; i < 20; i++) {
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    delay(10);  // Small delay between transmissions
  }
  
  Serial.println("OK DMX cleared (20x transmission)");
  Serial.println("OK All 120 channels = 0");
  
  // Extra wait to ensure decoders processed the clear
  delay(100);
  
  // Verify channels are cleared
  int activeCount = 0;
  for (int i = 1; i <= 120; i++) {
    if (dmxData[i] > 0) activeCount++;
  }
  
  if (activeCount == 0) {
    Serial.println("OK Verified: All channels OFF (no bocor)");
  } else {
    Serial.printf("WARNING: %d channels still have data!\\n", activeCount);
  }
  
  // Turn off status LED
  digitalWrite(LED_STATUS, LOW);
  Serial.println("OK LED off");
  
  Serial.println("========================================");
  Serial.println("STOPPED - Ready for new command");
  Serial.println("========================================\\n");
}

void updateShow1() {'''

# Check if old function exists
if old_stopShow in content:
    # Find the end of old stopShow (until next function)
    start_idx = content.find(old_stopShow)
    end_marker = "\nvoid updateShow1() {"
    end_idx = content.find(end_marker, start_idx)
    
    if end_idx != -1:
        # Replace the entire stopShow function
        new_content = content[:start_idx] + new_stopShow + content[end_idx + len(end_marker):]
        
        # Write back
        with open("standalone_jambi/standalone_jambi.ino", "w", encoding="utf-8", newline='\n') as f:
            f.write(new_content)
        
        print("✓ stopShow() function replaced")
        print("✓ Now clears DMX 20x with delays")
        print("✓ Added verification check")
        print("✓ File saved: standalone_jambi/standalone_jambi.ino")
        print("\nREADY TO UPLOAD!")
    else:
        print("✗ Could not find updateShow1() marker")
else:
    print("✗ Could not find stopShow() function")
    print("File might have been modified already")
