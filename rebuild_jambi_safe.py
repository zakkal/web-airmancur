#!/usr/bin/env python3
"""
REBUILD Jambi Arduino file SAFELY
Based on working standalone_final_v2.ino structure
"""

print("="*60)
print("REBUILDING JAMBI FILE (SAFE MODE)")
print("="*60)

# Read the RAME show data
print("\n[1/3] Reading show data...")
with open("jambi_mixed_stable.txt", "r", encoding="utf-8") as f:
    show_data = f.read()

print("✓ Show data loaded")

# Read the working template
print("\n[2/3] Reading working template (standalone_final_v2)...")
with open("standalone_final_v2/standalone_final_v2.ino", "r", encoding="utf-8") as f:
    template = f.read()

print("✓ Template loaded")

# Build Jambi-specific code
print("\n[3/3] Building Jambi-specific version...")

# Replace header
jambi_code = template.replace(
    "STANDALONE FOUNTAIN - FINAL V2 COMPLETE",
    "STANDALONE JAMBI FOUNTAIN - RAME VERSION"
)

jambi_code = jambi_code.replace(
    "With Show 1, 2, 3, 4 + Auto-Playlist + Button Control",
    "4 Decoders (120 channels, mirrored: Dec1=Dec3, Dec2=Dec4)"
)

# Update decoder count
jambi_code = jambi_code.replace(
    "#define TOTAL_DECODERS 2",
    "#define TOTAL_DECODERS 4"
)

jambi_code = jambi_code.replace(
    "#define TOTAL_CHANNELS (TOTAL_DECODERS * CHANNELS_PER_DECODER)",
    "#define TOTAL_CHANNELS 120"
)

# Change struct to 60 channels
jambi_code = jambi_code.replace(
    "byte channels[30];",
    "byte channels[60];"
)

# Update forward declarations - keep only Show 1
lines = jambi_code.split('\n')
new_lines = []
skip_declarations = False

for line in lines:
    if 'extern const ShowStep show1Steps[]' in line:
        new_lines.append('extern const ShowStep jambiShow1Steps[] PROGMEM;')
        new_lines.append('extern const int jambiShow1StepCount;')
        skip_declarations = True
    elif skip_declarations and 'extern const int show4StepCount;' in line:
        skip_declarations = False
        continue
    elif skip_declarations:
        continue
    else:
        new_lines.append(line)

jambi_code = '\n'.join(new_lines)

# Simplify setup (remove auto-playlist)
jambi_code = jambi_code.replace(
    '  Serial.println("  a = AUTO PLAYLIST");',
    ''
)
jambi_code = jambi_code.replace(
    '  Serial.println("  1 = Show 1 (001.mp3, 4:14)");',
    '  Serial.println("  1 = Show 1 (001.mp3, 17:09)");'
)
jambi_code = jambi_code.replace(
    '  Serial.println("  2 = Show 2 (002.mp3, 3:07)");',
    ''
)
jambi_code = jambi_code.replace(
    '  Serial.println("  3 = Show 3 (NO AUDIO, looping)");',
    ''
)
jambi_code = jambi_code.replace(
    '  Serial.println("  4 = Show 4 (003.mp3, 2:14)");',
    ''
)
jambi_code = jambi_code.replace(
    '  Serial.println("  BUTTON = Start/Stop Auto-Playlist");',
    '  Serial.println("  BUTTON = Start/Stop Show 1");'
)

# Remove AUTO-START section
jambi_code = jambi_code.replace(
    '  // AUTO-START\n  delay(1000);\n  Serial.println("[AUTO-START] Starting auto-playlist in 3 seconds...\\n");\n  delay(3000);\n  startAutoPlaylist();',
    ''
)

# Simplify loop (remove shows 2-4 and auto-playlist)
# Keep only show 1 handling
loop_start = jambi_code.find('void loop() {')
loop_end = jambi_code.find('void setupDMX() {')

simple_loop = '''void loop() {
  checkButton();
  
  if (Serial.available()) {
    char cmd = Serial.read();
    while (Serial.available()) Serial.read();
    delay(10);
    
    if (cmd == 's' || cmd == 'S') {
      Serial.println("\\n>>> STOP COMMAND <<<");
      stopShow();
      Serial.println(">>> STOPPED <<<\\n");
    }
    else if (cmd == '1' && !isPlaying) {
      startShow1();
    }
    else if (isPlaying) {
      Serial.println(">>> Already playing! Use 's' to stop first <<<");
    }
  }
  
  if (isPlaying) {
    updateShow1();
    digitalWrite(LED_STATUS, (millis() / 500) % 2);
  }
  
  delay(10);
}

'''

jambi_code = jambi_code[:loop_start] + simple_loop + jambi_code[loop_end:]

# Update startShow1
jambi_code = jambi_code.replace(
    'void startShow1() {\n  Serial.println("\\nSTARTING SHOW 1 (NO AUDIO - 30s)!\\n");\n  \n  // Show 1 is silent - no audio playback\n  \n  isPlaying = true;\n  currentShow = 1;\n  showStartTime = millis();\n  currentStepIndex = 0;\n  digitalWrite(LED_STATUS, HIGH);\n}',
    '''void startShow1() {
  Serial.println("\\n========================================");
  Serial.println("STARTING SHOW 1 - RAME VERSION");
  Serial.println("Duration: 17:09 (1029 seconds)");
  Serial.println("========================================\\n");
  
  if (dfPlayerReady) {
    dfPlayer.play(1);
    Serial.println("Music: 001.mp3 (17:09)");
  }
  
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  currentStepIndex = 0;
  digitalWrite(LED_STATUS, HIGH);
}'''
)

# Update updateShow1 for 4 decoders with mirroring
update_show1_old = '''void updateShow1() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentStepIndex < show1StepCount) {
    ShowStep step;
    memcpy_P(&step, &show1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // Decoder 1 (ch 1-30)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 1] = step.channels[i];
      }
      // Decoder 2 (ch 31-60)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 31] = step.channels[i];
      }
      
      // Extra delay untuk decoder processing
      delay(50);
      
      currentStepIndex++;
    } else {
      break;
    }
  }
  
  if (elapsed >= 30000) {  // 29.6s rounded to 30s
    if (autoPlaylistMode) {
      isPlaying = false;
      Serial.println("\\nShow 1 completed!\\n");
    } else {
      stopShow();
      Serial.println("\\nShow 1 completed!\\n");
    }
  }
}'''

update_show1_new = '''void updateShow1() {
  unsigned long elapsed = millis() - showStartTime;
  
  while (currentStepIndex < jambiShow1StepCount) {
    ShowStep step;
    memcpy_P(&step, &jambiShow1Steps[currentStepIndex], sizeof(ShowStep));
    
    if (step.timestamp <= elapsed) {
      // MIRRORING: Dec1=Dec3 (Grup A), Dec2=Dec4 (Grup B)
      
      // Decoder 1 (Address 1, DMX 1-30) = Grup A
      for (int i = 0; i < 30; i++) {
        dmxData[i + 1] = step.channels[i];
      }
      
      // Decoder 2 (Address 31, DMX 31-60) = Grup B
      for (int i = 0; i < 30; i++) {
        dmxData[i + 31] = step.channels[i + 30];
      }
      
      // Decoder 3 (Address 61, DMX 61-90) = SAME AS Dec1 (Grup A)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 61] = step.channels[i];
      }
      
      // Decoder 4 (Address 91, DMX 91-120) = SAME AS Dec2 (Grup B)
      for (int i = 0; i < 30; i++) {
        dmxData[i + 91] = step.channels[i + 30];
      }
      
      currentStepIndex++;
      delay(5);
    } else {
      break;
    }
  }
  
  if (elapsed >= 1029000) {  // 17:09 = 1029s
    stopShow();
    Serial.println("\\nShow 1 completed!\\n");
  }
}'''

jambi_code = jambi_code.replace(update_show1_old, update_show1_new)

# Remove show2, show3, show4, startAutoPlaylist, runAutoPlaylist functions
# Find and remove these sections
functions_to_remove = [
    'void startShow2()',
    'void startShow3()',
    'void startShow4()',
    'void updateShow2()',
    'void updateShow3()',
    'void updateShow4()',
    'void startAutoPlaylist()',
    'void runAutoPlaylist()'
]

# Simple approach: keep only functions we need
# Find void printDMXStatus
print_dmx_start = jambi_code.find('void printDMXStatus()')
show_data_start = jambi_code.find('// ===== SHOW 1 DATA')

# Keep everything before printDMXStatus, then add printDMXStatus and show data
jambi_code_clean = jambi_code[:print_dmx_start]

# Add simplified printDMXStatus for 120 channels
jambi_code_clean += '''void printDMXStatus() {
  if (!isPlaying) return;
  
  Serial.print("[DMX] ");
  
  int activeCount = 0;
  for (int i = 1; i <= TOTAL_CHANNELS; i++) {
    if (dmxData[i] > 0) activeCount++;
  }
  
  if (activeCount == 0) {
    Serial.println("All OFF");
    return;
  }
  
  Serial.printf("Active: %d/%d | Dec1-CH1=%d Dec2-CH1=%d Dec3-CH1=%d Dec4-CH1=%d\\n", 
    activeCount, TOTAL_CHANNELS, dmxData[1], dmxData[31], dmxData[61], dmxData[91]);
}

'''

# Add the RAME show data
jambi_code_clean += show_data

# Remove autoPlaylistMode references
jambi_code_clean = jambi_code_clean.replace(
    '''// Auto-playlist mode
bool autoPlaylistMode = false;
int autoPlaylistStep = 0;
unsigned long autoJedaStart = 0;
bool autoTransitionReady = false;

''',
    ''
)

# Update checkButton for simpler logic
old_checkButton = '''void checkButton() {
  bool currentButtonState = digitalRead(BUTTON_PIN);
  
  if (currentButtonState != lastButtonState) {
    lastDebounceTime = millis();
  }
  
  if ((millis() - lastDebounceTime) > debounceDelay) {
    if (currentButtonState == LOW && lastButtonState == HIGH) {
      Serial.println("\\n[BUTTON] Pressed!");
      
      if (autoPlaylistMode) {
        Serial.println("[BUTTON] Stopping auto-playlist...\\n");
        stopShow();
        autoPlaylistMode = false;
        autoPlaylistStep = 0;
        autoTransitionReady = false;
      } else {
        Serial.println("[BUTTON] Starting auto-playlist...\\n");
        startAutoPlaylist();
      }
    }
  }
  
  lastButtonState = currentButtonState;
}'''

new_checkButton = '''void checkButton() {
  bool currentButtonState = digitalRead(BUTTON_PIN);
  
  if (currentButtonState != lastButtonState) {
    lastDebounceTime = millis();
  }
  
  if ((millis() - lastDebounceTime) > debounceDelay) {
    if (currentButtonState == LOW && lastButtonState == HIGH) {
      Serial.println("\\n[BUTTON] Pressed!");
      
      if (isPlaying) {
        Serial.println("[BUTTON] Stopping show...\\n");
        stopShow();
      } else {
        Serial.println("[BUTTON] Starting Show 1...\\n");
        startShow1();
      }
    }
  }
  
  lastButtonState = currentButtonState;
}'''

jambi_code_clean = jambi_code_clean.replace(old_checkButton, new_checkButton)

# Fix stopShow to remove autoPlaylistMode references
old_stopShow = '''  // Reset ALL state variables
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  autoPlaylistMode = false;
  autoPlaylistStep = 0;
  autoTransitionReady = false;'''

new_stopShow = '''  // Reset state
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;'''

jambi_code_clean = jambi_code_clean.replace(old_stopShow, new_stopShow)

# Write the final file
print("\n[FINAL] Writing rebuilt file...")
with open("standalone_jambi/standalone_jambi.ino", "w", encoding="utf-8", newline='\n') as f:
    f.write(jambi_code_clean)

print("\n" + "="*60)
print("✓ REBUILD COMPLETE!")
print("="*60)
print("File: standalone_jambi/standalone_jambi.ino")
print("Status: Ready to compile and upload")
print("Changes:")
print("  - Based on working standalone_final_v2 structure")
print("  - 4 decoders with mirroring (Dec1=Dec3, Dec2=Dec4)")
print("  - RAME choreography (many channels ON)")
print("  - Single show (Show 1 only)")
print("  - Simplified (no auto-playlist)")
print("="*60)
