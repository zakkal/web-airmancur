"""
Copy working 2-show firmware dan replace execution logic nya jadi 3-group cycling
Keeping ALL working hardware setup (DMX_NUM_1, pins, etc)
"""

# Read working firmware
with open('standalone_9decoder_3SHOWS_FINAL/standalone_9decoder_3SHOWS_FINAL.ino', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Update header comment
content = content.replace(
    'MONAS 9 DECODER - DUAL SHOW SYSTEM - ONE-SHOT MODE',
    'MONAS 9 DECODER - 3 SHOWS - 3-GROUP CYCLING PATTERN'
)
content = content.replace(
    'Duration: Show 1 = 3:11 (191s), Show 2 = 3:09 (189s)',
    'Duration: Show 1 = 3:11 (191s), Show 2 = 3:09 (189s), Show 3 = 2:45 (165s)'
)
content = content.replace(
    'Shows: 2 (selectable via web)',
    'Shows: 3 (selectable via web) with 3-Group Cycling'
)

# 2. Add Show 3 variables and 3-group arrays after show state section
show_state_section = """// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 0;
unsigned long showStartTime = 0;
int currentStepIndex = 0;"""

new_show_state = """// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 0; // 0=stopped, 1=show1, 2=show2, 3=show3
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// ===== 3-GROUP CYCLING DATA =====
// Group 1: Channels 1,4,7,10,13... (90 channels)
// Group 2: Channels 2,5,8,11,14... (90 channels)  
// Group 3: Channels 3,6,9,12,15... (90 channels)
int group1[90];
int group2[90];
int group3[90];

// Show timings
unsigned long lastStepTime = 0;
int show1Interval = 150;  // ms
int show2Interval = 250;  // ms
int show3Interval = 200;  // ms
int show1TotalSteps = 1273;
int show2TotalSteps = 756;
int show3TotalSteps = 825;"""

content = content.replace(show_state_section, new_show_state)

# 3. Remove PROGMEM show data (we generate on-the-fly)
# Find and remove from "// ===== SHOW DATA STRUCTURE =====" to before "void setup()"
import re
pattern = r'// ===== SHOW DATA STRUCTURE =====.*?(?=void setup\(\))'
content = re.sub(pattern, '', content, flags=re.DOTALL)

# 4. Add 3-group initialization in setup() after DMX init
dmx_init = """  Serial.println("✅ DMX initialized");
  
  // Connect WiFi"""

new_dmx_init = """  Serial.println("✅ DMX initialized");
  
  // Build 3-group channel mapping
  buildGroupMapping();
  
  // Connect WiFi"""

content = content.replace(dmx_init, new_dmx_init)

# 5. Add buildGroupMapping() function before setup()
setup_function = "void setup() {"
build_mapping_func = """
// ===== BUILD 3-GROUP CHANNEL MAPPING =====
void buildGroupMapping() {
  int g1_idx = 0, g2_idx = 0, g3_idx = 0;
  
  for (int ch = 1; ch <= TOTAL_CHANNELS; ch++) {
    int groupNum = ((ch - 1) % 3); // 0, 1, 2
    
    if (groupNum == 0) {
      group1[g1_idx++] = ch;
    } else if (groupNum == 1) {
      group2[g2_idx++] = ch;
    } else {
      group3[g3_idx++] = ch;
    }
  }
  
  Serial.println("✅ 3-Group mapping built:");
  Serial.println("   Group 1: 90 channels (1,4,7,10...)");
  Serial.println("   Group 2: 90 channels (2,5,8,11...)");
  Serial.println("   Group 3: 90 channels (3,6,9,12...)");
}

void setup() {"""

content = content.replace(setup_function, build_mapping_func)

# 6. Replace playShow() function with 3-group cycling logic
# Find the playShow function and replace it
old_play_pattern = r'void playShow\(\) \{.*?^}'
new_play_func = """void playShow() {
  unsigned long currentTime = millis();
  int interval = (currentShow == 1) ? show1Interval : (currentShow == 2) ? show2Interval : show3Interval;
  int totalSteps = (currentShow == 1) ? show1TotalSteps : (currentShow == 2) ? show2TotalSteps : show3TotalSteps;
  
  if (currentTime - lastStepTime >= interval) {
    lastStepTime = currentTime;
    
    // Clear all channels
    for (int i = 1; i <= TOTAL_CHANNELS; i++) {
      dmxData[i] = 0;
    }
    
    // Determine active group (cycling 0, 1, 2)
    int activeGroup = currentStepIndex % 3;
    
    // Turn on active group channels
    if (activeGroup == 0) {
      for (int i = 0; i < 90; i++) {
        dmxData[group1[i]] = 255;
      }
    } else if (activeGroup == 1) {
      for (int i = 0; i < 90; i++) {
        dmxData[group2[i]] = 255;
      }
    } else {
      for (int i = 0; i < 90; i++) {
        dmxData[group3[i]] = 255;
      }
    }
    
    // Send DMX
    dmx_write(dmxPort, dmxData, 513);
    dmx_send(dmxPort, 513);
    dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
    
    currentStepIndex++;
    
    // Check if show finished
    if (currentStepIndex >= totalSteps) {
      Serial.println("✅ Show completed!");
      stopShow();
    }
  }
}"""

content = re.sub(old_play_pattern, new_play_func, content, flags=re.MULTILINE | re.DOTALL)

# 7. Update startShow() to handle show 3
# Find and update currentShow check
content = content.replace(
    'if (currentShow < 1 || currentShow > 2)',
    'if (currentShow < 1 || currentShow > 3)'
)

# 8. Add startShow3() handler before web handlers
start_show2_pattern = r'(void handleStart2\(\) \{.*?\})'
def add_start3_after_start2(match):
    return match.group(1) + """

void handleStart3() {
  currentShow = 3;
  startShow();
  
  String json = "{";
  json += "\\"status\\":\\"ok\\",";
  json += "\\"show\\":3,";
  json += "\\"message\\":\\"Show 3 started (RASA SAYANGE)\\",";
  json += "\\"duration\\":\\"2:45\\"";
  json += "}";
  
  server.send(200, "application/json", json);
}"""

content = re.sub(start_show2_pattern, add_start3_after_start2, content, flags=re.DOTALL)

# 9. Add /start3 route in setup
routes_section = """  server.on("/start2", HTTP_GET, handleStart2);
  server.on("/stop", HTTP_GET, handleStop);"""

new_routes = """  server.on("/start2", HTTP_GET, handleStart2);
  server.on("/start3", HTTP_GET, handleStart3);
  server.on("/stop", HTTP_GET, handleStop);"""

content = content.replace(routes_section, new_routes)

# 10. Update web UI to include Show 3 button
# This is in handleRoot() function - add Show 3 button
buttons_html = """  html += "<button class='btn-start' onclick='start2()'>▶ Show 2<br>BUNGONG JEUMPA</button>";
  html += "<button class='btn-stop' onclick='stop()'>⏹ STOP</button>";"""

new_buttons = """  html += "<button class='btn-start' onclick='start2()'>▶ Show 2<br>BUNGONG JEUMPA</button>";
  html += "<button class='btn-start3' onclick='start3()'>▶ Show 3<br>RASA SAYANGE</button>";
  html += "<button class='btn-stop' onclick='stop()'>⏹ STOP</button>";"""

content = content.replace(buttons_html, new_buttons)

# 11. Add show3 CSS style (purple button)
css_style = """.btn-start{background:linear-gradient(135deg,#2ecc71,#27ae60)}"""
new_css = """.btn-start{background:linear-gradient(135deg,#2ecc71,#27ae60)}
  .btn-start3{background:linear-gradient(135deg,#9b59b6,#8e44ad)}"""

content = content.replace(css_style, new_css)

# 12. Add start3() JavaScript function
js_start2 = """function start2(){fetch('/start2').then(r=>r.json()).then(d=>alert(d.message))}"""
new_js = """function start2(){fetch('/start2').then(r=>r.json()).then(d=>alert(d.message))}
  function start3(){fetch('/start3').then(r=>r.json()).then(d=>alert(d.message))}"""

content = content.replace(js_start2, new_js)

# Write new firmware
with open('standalone_9decoder_3SHOWS_3GROUP_WORKING/standalone_9decoder_3SHOWS_3GROUP_WORKING.ino', 'w', encoding='utf-8') as f:
    f.write(content)

print("✅ Firmware created: standalone_9decoder_3SHOWS_3GROUP_WORKING.ino")
print("   Based on WORKING standalone_9decoder_3SHOWS_FINAL")
print("   Hardware config: IDENTICAL (DMX_NUM_1, pins, etc)")
print("   Pattern: 3-Group Cycling (on-the-fly generation)")
print("   Shows: 3 (Show 1, 2, 3)")
print("\n🚀 Ready to upload!")
