// ESP32 Simple Web Control - DMX LED Controller
// Standalone Web Interface - Tidak Perlu MQTT atau Laravel
// Buka IP ESP32 di browser langsung bisa kontrol!

#include <WiFi.h>
#include <WebServer.h>
#include <esp_dmx.h>

// WiFi
const char* WIFI_SSID = "zakkal";
const char* WIFI_PASS = "zakkal0306";

// DMX Configuration
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];

// Web Server
WebServer server(80);

// LED State (8 channel RGB - 2 decoders @ 4 channel each)
// Decoder 1 (Address 1):
//   Channel 1 = DMX 1,2,3 (RGB)
//   Channel 2 = DMX 4,5,6 (RGB)
//   Channel 3 = DMX 7,8,9 (RGB)
//   Channel 4 = DMX 10,11,12 (RGB)
// Decoder 2 (Address 13):
//   Channel 5 = DMX 13,14,15 (RGB)
//   Channel 6 = DMX 16,17,18 (RGB)
//   Channel 7 = DMX 19,20,21 (RGB)
//   Channel 8 = DMX 22,23,24 (RGB)
struct Channel {
  uint8_t red;
  uint8_t green;
  uint8_t blue;
  uint8_t brightness;
  bool active;
  bool isLamp;  // NEW: true = RGB lamp (3 DMX), false = pump/single device (1 DMX)
};

Channel channels[8];  // 8 channels total (2 decoders x 4 channels)

// NEW: Smart Detection - Track channel 1-30 mana yang pompa/lampu
// true = pump (1 DMX), false = lamp (3 DMX)
bool channelIsPump[31] = {false};  // Index 0 unused, 1-30 untuk channel

// NEW: Store pump speed untuk channel 1-30
uint8_t channelSpeed[31] = {0};  // Speed 0-255 untuk channel yang jadi pompa

// NEW: Pump Control via DMX (NOT GPIO!)
// Pumps use single DMX channel (0-255 for speed/power)
// Starting after 8 RGB channels (24 DMX addresses)
// Pump 1 = DMX 25, Pump 2 = DMX 26, etc.
#define MAX_PUMPS 8
struct PumpChannel {
  uint8_t speed;      // 0-255 (0=OFF, 255=FULL)
  bool active;
  uint8_t dmxAddress; // DMX address for this pump
};

PumpChannel pumps[MAX_PUMPS];  // Support up to 8 pumps

// Animation State
int currentEffect = 0;  // 0 = manual, 1-10 = effects
bool effectRunning = false;
uint8_t effectSpeed = 50;  // 1-100 (slow to fast)
uint8_t masterBrightness = 100;  // 0-100
unsigned long lastEffectUpdate = 0;
int effectStep = 0;
bool syncMode = true;  // NEW: Sync mode untuk decoder 1 & 2 jalan bersamaan

void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n╔═══════════════════════════════════════╗");
  Serial.println("║  ESP32 DMX Controller - 2 Decoders   ║");
  Serial.println("║  8 Channels Total (4+4)              ║");
  Serial.println("╚═══════════════════════════════════════╝\n");

  // Initialize 8 channels - ALL OFF by default
  for (int i = 0; i < 8; i++) {
    channels[i].red = 0;         // Start with BLACK (off)
    channels[i].green = 0;
    channels[i].blue = 0;
    channels[i].brightness = 100;
    channels[i].active = false;  // Inactive by default
    channels[i].isLamp = true;   // NEW: Default to lamp (3 DMX channels)
  }

  // Initialize pumps - ALL OFF, starting at DMX 25
  for (int i = 0; i < MAX_PUMPS; i++) {
    pumps[i].speed = 0;           // OFF
    pumps[i].active = false;
    pumps[i].dmxAddress = 25 + i; // DMX 25, 26, 27, ...
  }
  Serial.println("[OK] 8 Pumps initialized: OFF (DMX 25-32)");

  // Setup DMX
  setupDMX();
  
  // CRITICAL FIX: Send initial OFF state to both decoders
  updateDMX();
  delay(100);
  updateDMX();  // Send twice to ensure decoders receive it
  Serial.println("[OK] All 8 channels initialized: OFF");

  // Connect WiFi
  connectWiFi();

  // Setup Web Routes
  server.on("/", handleRoot);
  server.on("/api/channel/set", HTTP_POST, handleChannelSet);
  server.on("/api/channel/set", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/channel/toggle", HTTP_POST, handleChannelToggle);
  server.on("/api/channel/toggle", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/channel/color", HTTP_POST, handleChannelColor);
  server.on("/api/channel/color", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/channel/brightness", HTTP_POST, handleChannelBrightness);
  server.on("/api/channel/brightness", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/all/on", HTTP_POST, handleAllOn);
  server.on("/api/all/on", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/all/off", HTTP_POST, handleAllOff);
  server.on("/api/all/off", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/effect/start", HTTP_POST, handleEffectStart);
  server.on("/api/effect/start", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/effect/stop", HTTP_POST, handleEffectStop);
  server.on("/api/effect/stop", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/effect/speed", HTTP_POST, handleEffectSpeed);
  server.on("/api/effect/speed", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/effect/brightness", HTTP_POST, handleMasterBrightness);
  server.on("/api/effect/brightness", HTTP_OPTIONS, handleOptions);  // CORS preflight
  
  // NEW: Turn off specific channel
  server.on("/api/channel/off", HTTP_POST, handleChannelOff);
  server.on("/api/channel/off", HTTP_OPTIONS, handleOptions);  // CORS preflight
  
  // NEW: Pump control via DMX
  server.on("/api/pump/control", HTTP_POST, handlePumpControl);
  server.on("/api/pump/control", HTTP_OPTIONS, handleOptions);  // CORS preflight
  
  // OLD: GPIO pump control (deprecated, kept for backwards compatibility)
  server.on("/api/pump/on", HTTP_POST, handlePumpOn);
  server.on("/api/pump/on", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/pump/off", HTTP_POST, handlePumpOff);
  server.on("/api/pump/off", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/pump/toggle", HTTP_POST, handlePumpToggle);
  server.on("/api/pump/toggle", HTTP_OPTIONS, handleOptions);  // CORS preflight
  
  server.on("/api/status", HTTP_GET, handleStatus);
  server.on("/api/status", HTTP_OPTIONS, handleOptions);  // CORS preflight
  
  // DEBUG: DMX values endpoint
  server.on("/api/dmx-debug", HTTP_GET, handleDMXDebug);
  
  server.begin();
  
  Serial.println("\n╔═══════════════════════════════════════╗");
  Serial.println("║  READY!                              ║");
  Serial.print("║  Buka browser: http://");
  Serial.print(WiFi.localIP());
  Serial.println("     ║");
  Serial.println("╚═══════════════════════════════════════╝\n");
}

void loop() {
  server.handleClient();
  
  if (effectRunning && currentEffect > 0) {
    runEffect();
  }
  
  // Update DMX with optimal timing
  updateDMX();
  
  // Optimal delay for DMX refresh (44Hz = 22ms)
  delay(5);
}

void setupDMX() {
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("[ERROR] DMX Driver Failed!");
    while (true) delay(1000);
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("[OK] DMX Ready (TX:16, RX:17)");
}

void connectWiFi() {
  Serial.print("[WiFi] Connecting to " + String(WIFI_SSID));
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 30) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println(" Connected!");
    Serial.println("[WiFi] IP: " + WiFi.localIP().toString());
  } else {
    Serial.println(" FAILED!");
  }
}

void handleRoot() {
  String html = "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
  html += "<meta name='viewport' content='width=device-width,initial-scale=1'>";
  html += "<title>ESP32 DMX Control</title><style>";
  html += "*{margin:0;padding:0;box-sizing:border-box}";
  html += "body{font-family:'Segoe UI',sans-serif;background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh;padding:20px}";
  html += ".container{max-width:900px;margin:0 auto;background:#fff;border-radius:20px;padding:30px;box-shadow:0 20px 60px rgba(0,0,0,0.3)}";
  html += "h1{text-align:center;color:#667eea;margin-bottom:10px;font-size:28px}";
  html += ".subtitle{text-align:center;color:#888;margin-bottom:20px}";
  html += ".status{text-align:center;padding:15px;background:#f0f0f0;border-radius:10px;margin-bottom:20px;font-weight:bold}";
  html += ".section-title{font-size:20px;font-weight:bold;color:#333;margin:25px 0 15px 0;padding-bottom:10px;border-bottom:2px solid #e0e0e0}";
  html += ".effects-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px}";
  html += ".effect-btn{padding:15px;border-radius:10px;border:3px solid #e0e0e0;background:#f8f9fa;font-weight:bold;cursor:pointer;transition:all 0.3s;text-align:center}";
  html += ".effect-btn:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(0,0,0,0.2)}";
  html += ".effect-btn.active{border-color:#667eea;background:#ede9fe;color:#667eea}";
  html += ".control-group{margin-bottom:15px}";
  html += ".control-label{font-size:14px;font-weight:600;color:#666;margin-bottom:5px}";
  html += "input[type='range']{width:100%;height:8px;border-radius:5px;outline:none;-webkit-appearance:none;background:#ddd}";
  html += "input[type='range']::-webkit-slider-thumb{-webkit-appearance:none;width:20px;height:20px;border-radius:50%;background:#667eea;cursor:pointer}";
  html += ".master-controls{display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:20px}";
  html += ".master-btn{padding:15px;border-radius:10px;border:none;font-size:16px;font-weight:bold;cursor:pointer;transition:all 0.3s}";
  html += ".master-btn.start{background:#22c55e;color:#fff}";
  html += ".master-btn.stop{background:#ef4444;color:#fff}";
  html += ".master-btn:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(0,0,0,0.2)}";
  html += ".channels{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-bottom:20px}";
  html += ".channel{background:#f8f9fa;padding:20px;border-radius:15px;border:3px solid #e0e0e0}";
  html += ".channel.active{border-color:#4ade80;background:#f0fdf4}";
  html += ".channel-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px}";
  html += ".channel-title{font-size:18px;font-weight:bold;color:#333}";
  html += ".toggle-btn{padding:8px 20px;border-radius:8px;border:none;font-weight:bold;cursor:pointer;transition:all 0.3s}";
  html += ".toggle-btn.on{background:#22c55e;color:#fff}";
  html += ".toggle-btn.off{background:#ef4444;color:#fff}";
  html += "input[type='color']{width:100%;height:40px;border-radius:8px;border:2px solid #ddd;cursor:pointer}";
  html += ".quick-controls{display:flex;gap:10px;margin-top:20px}";
  html += ".quick-btn{flex:1;padding:15px;border-radius:10px;border:none;font-size:16px;font-weight:bold;cursor:pointer;transition:all 0.3s}";
  html += ".quick-btn.all-on{background:#22c55e;color:#fff}";
  html += ".quick-btn.all-off{background:#ef4444;color:#fff}";
  html += ".quick-btn:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(0,0,0,0.2)}";
  html += "@media (max-width:768px){.channels{grid-template-columns:1fr}.effects-grid{grid-template-columns:repeat(2,1fr)}}";
  html += "</style></head><body>";
  html += "<div class='container'>";
  html += "<h1>💡 Air Mancur DMX Control</h1>";
  html += "<div class='subtitle'>2 Decoders (8 Channels) - MIYALUX Light</div>";
  html += "<div class='status' id='status'>Loading...</div>";
  
  html += "<div class='section-title'>🎨 Effects</div>";
  html += "<div class='effects-grid'>";
  html += "<div class='effect-btn' onclick='selectEffect(1)' id='eff1'>Rainbow</div>";
  html += "<div class='effect-btn' onclick='selectEffect(2)' id='eff2'>Strobe</div>";
  html += "<div class='effect-btn' onclick='selectEffect(3)' id='eff3'>Fade</div>";
  html += "<div class='effect-btn' onclick='selectEffect(4)' id='eff4'>Chase</div>";
  html += "<div class='effect-btn' onclick='selectEffect(5)' id='eff5'>Blink</div>";
  html += "<div class='effect-btn' onclick='selectEffect(6)' id='eff6'>Wave</div>";
  html += "<div class='effect-btn' onclick='selectEffect(7)' id='eff7'>Fire</div>";
  html += "<div class='effect-btn' onclick='selectEffect(8)' id='eff8'>Ocean</div>";
  html += "<div class='effect-btn' onclick='selectEffect(9)' id='eff9'>Police</div>";
  html += "</div>";
  
  html += "<div class='control-group'>";
  html += "<div class='control-label'>Speed: <span id='speedVal'>50</span>%</div>";
  html += "<input type='range' min='1' max='100' value='50' oninput='setSpeed(this.value)' id='speedSlider'>";
  html += "</div>";
  
  html += "<div class='control-group'>";
  html += "<div class='control-label'>Master Brightness: <span id='masterBrightVal'>100</span>%</div>";
  html += "<input type='range' min='0' max='100' value='100' oninput='setMasterBright(this.value)' id='masterBrightSlider'>";
  html += "</div>";
  
  html += "<div class='master-controls'>";
  html += "<button class='master-btn start' onclick='startEffect()'>START EFFECT</button>";
  html += "<button class='master-btn stop' onclick='stopEffect()'>STOP EFFECT</button>";
  html += "</div>";
  
  html += "<div class='section-title'>⚙️ Manual Control</div>";
  html += "<div class='channels'>";
  
  // Generate 8 channel controls (2 decoders x 4 channels)
  for (int i = 1; i <= 8; i++) {
    html += "<div class='channel' id='ch" + String(i) + "'>";
    html += "<div class='channel-header'>";
    html += "<div class='channel-title'>Channel " + String(i);
    // Add decoder label
    if (i <= 4) {
      html += " <span style='font-size:11px;color:#666'>(Decoder 1)</span>";
    } else {
      html += " <span style='font-size:11px;color:#666'>(Decoder 2)</span>";
    }
    html += "</div>";
    html += "<button class='toggle-btn off' onclick='toggle(" + String(i) + ")' id='btn" + String(i) + "'>OFF</button>";
    html += "</div>";
    html += "<div class='control-group'>";
    html += "<div class='control-label'>Color</div>";
    html += "<input type='color' value='#ffffff' onchange='setColor(" + String(i) + ",this.value)' id='color" + String(i) + "'>";
    html += "</div>";
    html += "<div class='control-group'>";
    html += "<div class='control-label'>Brightness: <span id='bright" + String(i) + "'>100</span>%</div>";
    html += "<input type='range' min='0' max='100' value='100' oninput='setBrightness(" + String(i) + ",this.value)' id='slider" + String(i) + "'>";
    html += "</div>";
    html += "</div>";
  }
  
  html += "</div>";
  html += "<div class='quick-controls'>";
  html += "<button class='quick-btn all-on' onclick='allOn()'>ALL ON</button>";
  html += "<button class='quick-btn all-off' onclick='allOff()'>ALL OFF</button>";
  html += "</div>";
  html += "</div>";
  
  html += "<script>";
  html += "var selectedEffect=0;";
  html += "function selectEffect(n){selectedEffect=n;for(var i=1;i<=9;i++){document.getElementById('eff'+i).classList.remove('active');}document.getElementById('eff'+n).classList.add('active');}";
  html += "function startEffect(){if(selectedEffect>0){fetch('/api/effect/start',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({effect:selectedEffect})}).then(()=>updateStatus());}}";
  html += "function stopEffect(){fetch('/api/effect/stop',{method:'POST'}).then(()=>updateStatus());}";
  html += "function setSpeed(v){document.getElementById('speedVal').textContent=v;fetch('/api/effect/speed',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({speed:v})});}";
  html += "function setMasterBright(v){document.getElementById('masterBrightVal').textContent=v;fetch('/api/effect/brightness',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({brightness:v})});}";
  html += "function toggle(ch){fetch('/api/channel/toggle',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({channel:ch})}).then(()=>updateStatus());}";
  html += "function setColor(ch,hex){var r=parseInt(hex.substr(1,2),16);var g=parseInt(hex.substr(3,2),16);var b=parseInt(hex.substr(5,2),16);fetch('/api/channel/color',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({channel:ch,r:r,g:g,b:b})}).then(()=>updateStatus());}";
  html += "function setBrightness(ch,val){document.getElementById('bright'+ch).textContent=val;fetch('/api/channel/brightness',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({channel:ch,brightness:val})}).then(()=>updateStatus());}";
  html += "function allOn(){fetch('/api/all/on',{method:'POST'}).then(()=>updateStatus());}";
  html += "function allOff(){fetch('/api/all/off',{method:'POST'}).then(()=>updateStatus());}";
  html += "function updateStatus(){fetch('/api/status').then(r=>r.json()).then(d=>{document.getElementById('status').textContent='IP: '+d.ip+' | WiFi: '+d.rssi+' dBm | Effect: '+(d.effect_running?'Running':'Stopped');for(var i=1;i<=8;i++){var ch=d.channels[i-1];var el=document.getElementById('ch'+i);var btn=document.getElementById('btn'+i);if(ch.active){el.classList.add('active');btn.classList.remove('off');btn.classList.add('on');btn.textContent='ON';}else{el.classList.remove('active');btn.classList.remove('on');btn.classList.add('off');btn.textContent='OFF';}document.getElementById('slider'+i).value=ch.brightness;document.getElementById('bright'+i).textContent=ch.brightness;var hex='#'+('0'+ch.r.toString(16)).slice(-2)+('0'+ch.g.toString(16)).slice(-2)+('0'+ch.b.toString(16)).slice(-2);document.getElementById('color'+i).value=hex;}})}";
  html += "setInterval(updateStatus,2000);updateStatus();";
  html += "</script></body></html>";
  
  server.send(200, "text/html", html);
}

void handleChannelToggle() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int ch = 0;
  
  int chPos = body.indexOf("\"channel\":");
  if (chPos > 0) {
    ch = body.substring(chPos + 10, body.indexOf(",", chPos)).toInt();
    if (ch == 0) ch = body.substring(chPos + 10, body.indexOf("}", chPos)).toInt();
  }
  
  if (ch >= 1 && ch <= 8) {
    channels[ch - 1].active = !channels[ch - 1].active;
    Serial.printf("CH%d toggled: %s\n", ch, channels[ch - 1].active ? "ON" : "OFF");
  }
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleChannelColor() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  
  // Parse decoder, channel, and RGB values
  int decoder = 0, channel = 0, r = 0, g = 0, b = 0;
  
  int decPos = body.indexOf("\"decoder\":");
  if (decPos > 0) {
    int commaPos = body.indexOf(",", decPos);
    decoder = body.substring(decPos + 10, commaPos).toInt();
  }
  
  int chPos = body.indexOf("\"channel\":");
  if (chPos > 0) {
    int commaPos = body.indexOf(",", chPos);
    channel = body.substring(chPos + 10, commaPos).toInt();
  }
  
  int rPos = body.indexOf("\"r\":");
  if (rPos > 0) {
    int commaPos = body.indexOf(",", rPos);
    r = body.substring(rPos + 4, commaPos).toInt();
  }
  
  int gPos = body.indexOf("\"g\":");
  if (gPos > 0) {
    int commaPos = body.indexOf(",", gPos);
    g = body.substring(gPos + 4, commaPos).toInt();
  }
  
  int bPos = body.indexOf("\"b\":");
  if (bPos > 0) {
    int bracePos = body.indexOf("}", bPos);
    b = body.substring(bPos + 4, bracePos).toInt();
  }
  
  // Calculate channel index (0-7) from decoder+channel
  int channelIndex = -1;
  if (decoder > 0 && channel > 0) {
    channelIndex = ((decoder - 1) * 4) + (channel - 1);
    if (channelIndex >= 8) channelIndex = -1;  // Invalid
  }
  
  if (channelIndex >= 0 && channelIndex < 8) {
    channels[channelIndex].isLamp = true;  // Mark as LAMP (3 DMX)
    channels[channelIndex].red = constrain(r, 0, 255);
    channels[channelIndex].green = constrain(g, 0, 255);
    channels[channelIndex].blue = constrain(b, 0, 255);
    channels[channelIndex].active = true;  // Set active when color is set
    Serial.printf("Channel %d (Decoder %d, Ch %d) color: R%d G%d B%d [LAMP MODE - 3 DMX]\n", channelIndex, decoder, channel, r, g, b);
    updateDMX();  // CRITICAL: Send to DMX immediately!
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
  }
}

void handleChannelBrightness() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int ch = 0, brightness = 100;
  
  int chPos = body.indexOf("\"channel\":");
  int brPos = body.indexOf("\"brightness\":");
  
  if (chPos > 0) ch = body.substring(chPos + 10, body.indexOf(",", chPos)).toInt();
  if (brPos > 0) brightness = body.substring(brPos + 13, body.indexOf("}", brPos)).toInt();
  
  if (ch >= 1 && ch <= 8) {
    channels[ch - 1].brightness = constrain(brightness, 0, 100);
    Serial.printf("CH%d brightness: %d%%\n", ch, brightness);
  }
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleChannelSet() {
  handleChannelToggle();
}

void handleAllOn() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  // Turn ON all 8 channels to WHITE
  for (int i = 0; i < 8; i++) {
    channels[i].active = true;   // Mark as active
    channels[i].red = 255;       // WHITE
    channels[i].green = 255;
    channels[i].blue = 255;
    channels[i].brightness = 100;
  }
  
  // CRITICAL: Stop any running effects
  effectRunning = false;
  currentEffect = 0;
  
  // Update DMX immediately
  updateDMX();
  delay(10);
  updateDMX();  // Send twice for reliability
  
  Serial.println("✓ All 8 channels ON (White)");
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleAllOff() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  // Turn OFF all 8 channels completely
  for (int i = 0; i < 8; i++) {
    channels[i].active = false;  // Mark as inactive
    channels[i].red = 0;         // BLACK = OFF
    channels[i].green = 0;
    channels[i].blue = 0;
  }
  
  // CRITICAL: Stop any running effects
  effectRunning = false;
  currentEffect = 0;
  
  // Update DMX immediately
  updateDMX();
  delay(10);
  updateDMX();  // Send twice for reliability
  
  Serial.println("✓ All 8 channels OFF");
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleStatus() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  String json = "{\"ip\":\"" + WiFi.localIP().toString() + "\",";
  json += "\"rssi\":" + String(WiFi.RSSI()) + ",";
  json += "\"active_channels\":" + String(countActiveChannels()) + ",";
  json += "\"effect_running\":" + String(effectRunning ? "true" : "false") + ",";
  json += "\"channels\":[";
  
  for (int i = 0; i < 8; i++) {
    if (i > 0) json += ",";
    json += "{\"active\":" + String(channels[i].active ? "true" : "false");
    json += ",\"r\":" + String(channels[i].red);
    json += ",\"g\":" + String(channels[i].green);
    json += ",\"b\":" + String(channels[i].blue);
    json += ",\"brightness\":" + String(channels[i].brightness) + "}";
  }
  
  json += "],\"pumps\":[";
  
  // Add pump status
  for (int i = 0; i < MAX_PUMPS; i++) {
    if (i > 0) json += ",";
    json += "{\"active\":" + String(pumps[i].active ? "true" : "false");
    json += ",\"speed\":" + String(pumps[i].speed);
    json += ",\"dmx\":" + String(pumps[i].dmxAddress) + "}";
  }
  
  json += "]}";
  server.send(200, "application/json", json);
}

// DEBUG: Show DMX values for ALL addresses (1-32)
void handleDMXDebug() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  
  String json = "{\"dmx_values\":[";
  
  // Show DMX 1-32 (8 RGB channels + 8 pumps)
  for (int i = 1; i <= 32; i++) {
    if (i > 1) json += ",";
    json += "{\"addr\":" + String(i);
    json += ",\"val\":" + String(dmxData[i]);
    
    // Add label
    if (i >= 1 && i <= 24 && (i-1) % 3 == 0) {
      int ch = ((i-1) / 3) + 1;
      json += ",\"label\":\"CH" + String(ch) + "-R\"";
    } else if (i >= 1 && i <= 24 && (i-1) % 3 == 1) {
      int ch = ((i-2) / 3) + 1;
      json += ",\"label\":\"CH" + String(ch) + "-G\"";
    } else if (i >= 1 && i <= 24 && (i-1) % 3 == 2) {
      int ch = ((i-3) / 3) + 1;
      json += ",\"label\":\"CH" + String(ch) + "-B\"";
    } else if (i >= 25 && i <= 32) {
      int pumpNum = i - 24;
      json += ",\"label\":\"PUMP" + String(pumpNum) + "\"";
    }
    
    json += "}";
  }
  
  json += "]}";
  server.send(200, "application/json", json);
}

// CORS Preflight Handler - Handle OPTIONS requests
void handleOptions() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type, Authorization");
  server.sendHeader("Access-Control-Max-Age", "86400");  // 24 hours cache
  server.send(204);  // No Content
}

// NEW: Pump control via DMX (replaces old GPIO control)
void handlePumpControl() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int pumpId = 0, speed = 0;
  int decoder = 0, channel = 0;
  
  // Parse JSON manually
  int pumpPos = body.indexOf("\"pump_id\":");
  int speedPos = body.indexOf("\"speed\":");
  int decPos = body.indexOf("\"decoder\":");
  int chPos = body.indexOf("\"channel\":");
  
  if (pumpPos > 0) pumpId = body.substring(pumpPos + 10, body.indexOf(",", pumpPos)).toInt();
  if (speedPos > 0) speed = body.substring(speedPos + 8, body.indexOf(",", speedPos) > 0 ? body.indexOf(",", speedPos) : body.indexOf("}", speedPos)).toInt();
  
  // NEW: Parse decoder and channel (optional)
  if (decPos > 0) decoder = body.substring(decPos + 10, body.indexOf(",", decPos)).toInt();
  if (chPos > 0) channel = body.substring(chPos + 10, body.indexOf(",", chPos) > 0 ? body.indexOf(",", chPos) : body.indexOf("}", chPos)).toInt();
  
  // NEW: If decoder+channel provided, use channels[] array instead of pumps[]
  int channelIndex = -1;
  if (decoder > 0 && channel > 0) {
    // Channel 10 = arbitrary, ga harus dalam range 0-7
    // Langsung pakai channel number sebagai index pompa
    channelIndex = channel - 1;  // Channel 10 → index 9
    
    // Extend channels[] kalau perlu (tapi kita pakai channel langsung sebagai DMX address)
    // Jadi channel 10 → kirim DMX 10
  }
  
  if (decoder > 0 && channel > 0 && channel <= 30) {
    // NEW: Smart Detection - Mark this channel as PUMP
    channelIsPump[channel] = true;
    channelSpeed[channel] = constrain(speed, 0, 255);
    
    Serial.printf("✓ Pump at Channel %d (Decoder %d): Speed %d/255 → DMX %d [PUMP MODE - 1 DMX]\n", 
                  channel, decoder, speed, channel);
    
    updateDMX();  // Send to DMX immediately (will check channelIsPump flag)
    server.send(200, "application/json", "{\"status\":\"ok\"}");
    return;
  }
  
  // OLD: Fallback to pumps[] array for pump_id (backwards compatibility)
  int pumpIndex = -1;
  if (pumpId >= 1 && pumpId <= MAX_PUMPS) {
    pumpIndex = pumpId - 1;
  }
  
  // Set pump speed
  if (pumpIndex >= 0 && pumpIndex < MAX_PUMPS) {
    pumps[pumpIndex].speed = constrain(speed, 0, 255);
    pumps[pumpIndex].active = (speed > 0);
    
    Serial.printf("Pump Index %d: %d/255 (DMX %d)\n", pumpIndex, speed, pumps[pumpIndex].dmxAddress);
    updateDMX();  // Send to DMX immediately
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid pump config\"}");
  }
}

// OLD GPIO pump handlers - DEPRECATED (kept for backwards compatibility)
void handlePumpOn() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  Serial.println("⚠️ OLD handlePumpOn - use /api/pump/control instead");
  // Turn on Pump 1 via DMX
  pumps[0].speed = 255;
  pumps[0].active = true;
  updateDMX();
  server.send(200, "application/json", "{\"status\":\"ok\",\"pump\":\"on\"}");
}

void handlePumpOff() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  Serial.println("⚠️ OLD handlePumpOff - use /api/pump/control instead");
  // Turn off Pump 1 via DMX
  pumps[0].speed = 0;
  pumps[0].active = false;
  updateDMX();
  server.send(200, "application/json", "{\"status\":\"ok\",\"pump\":\"off\"}");
}

void handlePumpToggle() {
  Serial.println("⚠️ OLD handlePumpToggle - use /api/pump/control instead");
  // Toggle Pump 1
  pumps[0].active = !pumps[0].active;
  pumps[0].speed = pumps[0].active ? 255 : 0;
  updateDMX();
  Serial.printf("Pump 1: %s\n", pumps[0].active ? "ON" : "OFF");
  server.send(200, "application/json", "{\"status\":\"ok\",\"pump\":\"" + String(pumps[0].active ? "on" : "off") + "\"}");
}

void handleEffectStart() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  
  // Parse effect ID
  int effPos = body.indexOf("\"effect\":");
  if (effPos < 0) {
    server.send(400, "application/json", "{\"error\":\"no effect\"}");
    return;
  }
  
  // NEW: Parse decoder and channel (optional, default to channel 0 = all channels)
  int decoder = 0;
  int channel = 0;
  
  int decPos = body.indexOf("\"decoder\":");
  if (decPos > 0) {
    decoder = body.substring(decPos + 10, body.indexOf(",", decPos)).toInt();
  }
  
  int chPos = body.indexOf("\"channel\":");
  if (chPos > 0) {
    channel = body.substring(chPos + 10, body.indexOf(",", chPos)).toInt();
  }
  
  // NEW: Parse custom RGB (for custom effects)
  int rgbR = -1, rgbG = -1, rgbB = -1;
  int rgbRPos = body.indexOf("\"rgb_r\":");
  if (rgbRPos > 0) {
    rgbR = body.substring(rgbRPos + 8, body.indexOf(",", rgbRPos)).toInt();
    int rgbGPos = body.indexOf("\"rgb_g\":");
    rgbG = body.substring(rgbGPos + 8, body.indexOf(",", rgbGPos)).toInt();
    int rgbBPos = body.indexOf("\"rgb_b\":");
    rgbB = body.substring(rgbBPos + 8, body.indexOf(",", rgbBPos)).toInt();
  }
  
  currentEffect = body.substring(effPos + 9, body.indexOf(",", effPos)).toInt();
  effectRunning = true;
  effectStep = 0;
  
  // Calculate channel index (0-7) from decoder+channel
  int channelIndex = -1;
  if (decoder > 0 && channel > 0) {
    // Map decoder+channel to channel index (0-7)
    channelIndex = ((decoder - 1) * 4) + (channel - 1);
    if (channelIndex >= 8) channelIndex = -1;  // Invalid
  }
  
  // Turn on ONLY the specified channel (or ALL if channel=0)
  if (channelIndex >= 0 && channelIndex < 8) {
    // Single channel mode - ONLY activate this specific channel
    // Other channels remain in their current state (multi-channel support)
    channels[channelIndex].isLamp = true;  // Mark as LAMP (3 DMX)
    channels[channelIndex].active = true;
    channels[channelIndex].brightness = 100;
    
    // NEW: Mark this channel as LAMP (not pump)
    if (channel > 0 && channel <= 30) {
      channelIsPump[channel] = false;  // This is a LAMP
    }
    
    // Set custom RGB if provided
    if (rgbR >= 0) {
      channels[channelIndex].red = rgbR;
      channels[channelIndex].green = rgbG;
      channels[channelIndex].blue = rgbB;
    }
    
    Serial.printf("Effect %d started on Channel %d (Decoder %d, Ch %d) [LAMP MODE - 3 DMX]\n", currentEffect, channelIndex, decoder, channel);
  } else {
    // ALL channels mode (backwards compatibility)
    // Reset all channels first when activating all
    for (int i = 0; i < 8; i++) {
      channels[i].isLamp = true;  // Mark all as LAMP
      channels[i].active = true;
      channels[i].brightness = 100;
      
      // Mark channels 1-8 as lamps
      if (i + 1 <= 30) {
        channelIsPump[i + 1] = false;
      }
    }
    Serial.printf("Effect %d started - All 8 channels ON\n", currentEffect);
  }
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleEffectStop() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  effectRunning = false;
  currentEffect = 0;
  Serial.println("Effect stopped");
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleChannelOff() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  
  // Parse decoder and channel
  int decoder = 0;
  int channel = 0;
  
  int decPos = body.indexOf("\"decoder\":");
  if (decPos > 0) {
    decoder = body.substring(decPos + 10, body.indexOf(",", decPos)).toInt();
  }
  
  int chPos = body.indexOf("\"channel\":");
  if (chPos > 0) {
    channel = body.substring(chPos + 10).toInt();  // No comma after, might be last param
    // Try to find comma or closing brace
    int commaPos = body.indexOf(",", chPos);
    int bracePos = body.indexOf("}", chPos);
    int endPos = (commaPos > 0 && commaPos < bracePos) ? commaPos : bracePos;
    if (endPos > chPos) {
      channel = body.substring(chPos + 10, endPos).toInt();
    }
  }
  
  // Calculate channel index (0-7) from decoder+channel
  int channelIndex = -1;
  if (decoder > 0 && channel > 0) {
    channelIndex = ((decoder - 1) * 4) + (channel - 1);
    if (channelIndex >= 8) channelIndex = -1;  // Invalid
  }
  
  if (channelIndex >= 0 && channelIndex < 8) {
    // Turn off this specific channel
    channels[channelIndex].active = false;
    channels[channelIndex].red = 0;
    channels[channelIndex].green = 0;
    channels[channelIndex].blue = 0;
    
    Serial.printf("Channel %d turned OFF (Decoder %d, Ch %d)\n", channelIndex, decoder, channel);
    server.send(200, "application/json", "{\"status\":\"ok\"}");
  } else {
    server.send(400, "application/json", "{\"error\":\"invalid channel\"}");
  }
}


void handleEffectSpeed() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int speedPos = body.indexOf("\"speed\":");
  
  if (speedPos > 0) {
    effectSpeed = body.substring(speedPos + 8, body.indexOf("}", speedPos)).toInt();
    effectSpeed = constrain(effectSpeed, 1, 100);
  }
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

void handleMasterBrightness() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  
  if (!server.hasArg("plain")) {
    server.send(400, "application/json", "{\"error\":\"no body\"}");
    return;
  }
  
  String body = server.arg("plain");
  int brightPos = body.indexOf("\"brightness\":");
  
  if (brightPos > 0) {
    masterBrightness = body.substring(brightPos + 13, body.indexOf("}", brightPos)).toInt();
    masterBrightness = constrain(masterBrightness, 0, 100);
  }
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
}

int countActiveChannels() {
  int count = 0;
  for (int i = 0; i < 8; i++) {
    if (channels[i].active) count++;
  }
  return count;
}

void updateDMX() {
  // NEW: Smart Detection untuk channel 1-30
  // Loop semua possible DMX addresses dan cek apakah itu pompa atau lampu
  
  // Clear all DMX data first
  for (int i = 1; i <= 84; i++) {
    dmxData[i] = 0;
  }
  
  // Process channels 1-30 dengan smart detection
  for (int ch = 1; ch <= 30; ch++) {
    if (channelIsPump[ch]) {
      // PUMP MODE: Kirim 1 DMX aja (channel number = DMX address)
      dmxData[ch] = channelSpeed[ch];
    } else {
      // LAMP MODE: Cek apakah channel ini aktif di channels[] array
      // Channel 1-8 mapped ke channels[0-7]
      if (ch >= 1 && ch <= 8) {
        int idx = ch - 1;
        if (channels[idx].active) {
          int dmxAddr = (ch - 1) * 3 + 1;
          float bright = (channels[idx].brightness / 100.0) * (masterBrightness / 100.0);
          
          dmxData[dmxAddr]     = (uint8_t)(channels[idx].red * bright);
          dmxData[dmxAddr + 1] = (uint8_t)(channels[idx].green * bright);
          dmxData[dmxAddr + 2] = (uint8_t)(channels[idx].blue * bright);
        }
      }
      // Channel 9-30: ga ada di channels[] array, skip
    }
  }
  
  // Process legacy pumps[] array (DMX 25-32)
  for (int i = 0; i < MAX_PUMPS; i++) {
    int dmxAddr = pumps[i].dmxAddress;
    if (pumps[i].active && pumps[i].speed > 0 && !channelIsPump[dmxAddr]) {
      // Only set if not already set by smart detection
      dmxData[dmxAddr] = pumps[i].speed;
    }
  }
  
  // Send DMX packet
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}

void runEffect() {
  // Calculate smooth interval based on speed (1=slow, 100=fast)
  // CRITICAL FIX: Slower minimum interval for decoder 2 stability
  // Speed 1 = 500ms, Speed 50 = 150ms, Speed 100 = 50ms (slower than before)
  unsigned long interval = map(effectSpeed, 1, 100, 500, 50);
  
  if (millis() - lastEffectUpdate < interval) {
    return;
  }
  
  lastEffectUpdate = millis();
  effectStep++;
  
  // Run effect based on current effect number
  switch (currentEffect) {
    case 1:  // Rainbow
      effectRainbow();
      break;
    case 2:  // Strobe
      effectStrobe();
      break;
    case 3:  // Fade
      effectFade();
      break;
    case 4:  // Chase
      effectChase();
      break;
    case 5:  // Blink
      effectBlink();
      break;
    case 6:  // Wave
      effectWave();
      break;
    case 7:  // Fire
      effectFire();
      break;
    case 8:  // Ocean
      effectOcean();
      break;
    case 9:  // Police
      effectPolice();
      break;
  }
}

void effectRainbow() {
  // Only apply to ACTIVE channels (per-channel control)
  int hue = (effectStep * 2) % 360;
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    int h = (hue + (i * 45)) % 360;
    HSVtoRGB(h, 100, 100, &channels[i].red, &channels[i].green, &channels[i].blue);
  }
}

void effectStrobe() {
  // Only apply to ACTIVE channels (per-channel control)
  bool on = (effectStep % 2) == 0;
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    channels[i].red = on ? 255 : 0;
    channels[i].green = on ? 255 : 0;
    channels[i].blue = on ? 255 : 0;
  }
}

void effectFade() {
  // Only apply to ACTIVE channels (per-channel control)
  int brightness = (sin((effectStep * 0.05)) + 1.0) * 127.5;
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    channels[i].red = brightness;
    channels[i].green = brightness;
    channels[i].blue = brightness;
  }
}

void effectChase() {
  // Only apply to ACTIVE channels (per-channel control)
  int active = effectStep % 8;
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    if (i == active) {
      channels[i].red = 255;
      channels[i].green = 255;
      channels[i].blue = 255;
    } else {
      channels[i].red = 0;
      channels[i].green = 0;
      channels[i].blue = 0;
    }
  }
}

void effectBlink() {
  // Only apply to ACTIVE channels (per-channel control)
  int phase = effectStep % 4;
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    if (phase == 0) {
      channels[i].red = 255; channels[i].green = 0; channels[i].blue = 0;
    } else if (phase == 1) {
      channels[i].red = 0; channels[i].green = 255; channels[i].blue = 0;
    } else if (phase == 2) {
      channels[i].red = 0; channels[i].green = 0; channels[i].blue = 255;
    } else {
      channels[i].red = 0; channels[i].green = 0; channels[i].blue = 0;
    }
  }
}

void effectWave() {
  // Only apply to ACTIVE channels (per-channel control)
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    int brightness = (sin((effectStep * 0.05) + (i * 1.5)) + 1.0) * 127.5;
    channels[i].red = brightness;
    channels[i].green = brightness / 2;
    channels[i].blue = 255 - brightness;
  }
}

void effectFire() {
  // Only apply to ACTIVE channels (per-channel control)
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    int flicker = random(200, 255);
    channels[i].red = flicker;
    channels[i].green = flicker / 3;
    channels[i].blue = 0;
  }
}

void effectOcean() {
  // Only apply to ACTIVE channels (per-channel control)
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    int wave = (sin((effectStep * 0.05) + (i * 0.8)) + 1.0) * 127.5;
    channels[i].red = 0;
    channels[i].green = wave / 2;
    channels[i].blue = 150 + wave / 2;
  }
}

void effectPolice() {
  // Only apply to ACTIVE channels (per-channel control)
  bool side = (effectStep / 2) % 2;
  
  for (int i = 0; i < 8; i++) {
    if (!channels[i].active) continue;  // Skip inactive channels
    
    if (side) {
      // RED
      channels[i].red = 255;
      channels[i].green = 0;
      channels[i].blue = 0;
    } else {
      // BLUE
      channels[i].red = 0;
      channels[i].green = 0;
      channels[i].blue = 255;
    }
  }
}

void HSVtoRGB(int h, int s, int v, uint8_t *r, uint8_t *g, uint8_t *b) {
  float H = h / 60.0;
  float S = s / 100.0;
  float V = v / 100.0;
  
  int i = floor(H);
  float f = H - i;
  float p = V * (1.0 - S);
  float q = V * (1.0 - f * S);
  float t = V * (1.0 - (1.0 - f) * S);
  
  float rr, gg, bb;
  
  switch (i % 6) {
    case 0: rr = V; gg = t; bb = p; break;
    case 1: rr = q; gg = V; bb = p; break;
    case 2: rr = p; gg = V; bb = t; break;
    case 3: rr = p; gg = q; bb = V; break;
    case 4: rr = t; gg = p; bb = V; break;
    case 5: rr = V; gg = p; bb = q; break;
  }
  
  *r = rr * 255;
  *g = gg * 255;
  *b = bb * 255;
}
