// ESP32 Simple Web Control - DMX LED Controller
// Standalone Web Interface - Tidak Perlu MQTT atau Laravel
// Buka IP ESP32 di browser langsung bisa kontrol!

#include <WiFi.h>
#include <WebServer.h>
#include <esp_dmx.h>

// WiFi
const char* WIFI_SSID = "IMTEK";
const char* WIFI_PASS = "IMTEK2025";

// DMX Configuration
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];

// Pump Control (Relay)
#define PUMP_PIN 25
bool pumpState = false;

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
};

Channel channels[8];  // 8 channels total (2 decoders x 4 channels)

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
  }

  // Setup Pump
  pinMode(PUMP_PIN, OUTPUT);
  digitalWrite(PUMP_PIN, LOW);
  Serial.println("[OK] Pump relay ready (Pin 25)");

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
  server.on("/api/pump/on", HTTP_POST, handlePumpOn);
  server.on("/api/pump/on", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/pump/off", HTTP_POST, handlePumpOff);
  server.on("/api/pump/off", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/pump/toggle", HTTP_POST, handlePumpToggle);
  server.on("/api/pump/toggle", HTTP_OPTIONS, handleOptions);  // CORS preflight
  server.on("/api/status", HTTP_GET, handleStatus);
  server.on("/api/status", HTTP_OPTIONS, handleOptions);  // CORS preflight
  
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
  int ch = 0, r = 0, g = 0, b = 0;
  
  int chPos = body.indexOf("\"channel\":");
  int rPos = body.indexOf("\"r\":");
  int gPos = body.indexOf("\"g\":");
  int bPos = body.indexOf("\"b\":");
  
  if (chPos > 0) ch = body.substring(chPos + 10, body.indexOf(",", chPos)).toInt();
  if (rPos > 0) r = body.substring(rPos + 4, body.indexOf(",", rPos)).toInt();
  if (gPos > 0) g = body.substring(gPos + 4, body.indexOf(",", gPos)).toInt();
  if (bPos > 0) b = body.substring(bPos + 4, body.indexOf("}", bPos)).toInt();
  
  if (ch >= 1 && ch <= 8) {
    channels[ch - 1].red = r;
    channels[ch - 1].green = g;
    channels[ch - 1].blue = b;
    channels[ch - 1].active = true;  // Set active when color is set
    Serial.printf("CH%d color: R%d G%d B%d\n", ch, r, g, b);
    updateDMX();  // CRITICAL: Send to DMX immediately!
  }
  
  server.send(200, "application/json", "{\"status\":\"ok\"}");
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
  json += "\"pump_state\":" + String(pumpState ? "true" : "false") + ",";
  json += "\"channels\":[";
  
  for (int i = 0; i < 8; i++) {
    if (i > 0) json += ",";
    json += "{\"active\":" + String(channels[i].active ? "true" : "false");
    json += ",\"r\":" + String(channels[i].red);
    json += ",\"g\":" + String(channels[i].green);
    json += ",\"b\":" + String(channels[i].blue);
    json += ",\"brightness\":" + String(channels[i].brightness) + "}";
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

void handlePumpOn() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  pumpState = true;
  digitalWrite(PUMP_PIN, HIGH);
  Serial.println("Pump ON");
  server.send(200, "application/json", "{\"status\":\"ok\",\"pump\":\"on\"}");
}

void handlePumpOff() {
  // CORS headers
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  
  pumpState = false;
  digitalWrite(PUMP_PIN, LOW);
  Serial.println("Pump OFF");
  server.send(200, "application/json", "{\"status\":\"ok\",\"pump\":\"off\"}");
}

void handlePumpToggle() {
  pumpState = !pumpState;
  digitalWrite(PUMP_PIN, pumpState ? HIGH : LOW);
  Serial.printf("Pump %s\n", pumpState ? "ON" : "OFF");
  server.send(200, "application/json", "{\"status\":\"ok\",\"pump\":\"" + String(pumpState ? "on" : "off") + "\"}");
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
  int effPos = body.indexOf("\"effect\":");
  
  if (effPos > 0) {
    currentEffect = body.substring(effPos + 9, body.indexOf("}", effPos)).toInt();
    effectRunning = true;
    effectStep = 0;
    
    // IMPORTANT: Turn on ALL 8 channels for effects
    for (int i = 0; i < 8; i++) {
      channels[i].active = true;
      channels[i].brightness = 100;  // Full brightness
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
  // 8 channels total = 24 DMX channels (8 x 3 RGB)
  // Decoder 1: CH 1-4 = DMX 1-12
  // Decoder 2: CH 5-8 = DMX 13-24
  
  // Update all 8 channels (both decoders) in one batch
  for (int i = 0; i < 8; i++) {
    int dmxAddr = (i * 3) + 1;
    
    if (channels[i].active) {
      float bright = (channels[i].brightness / 100.0) * (masterBrightness / 100.0);
      
      // IMPORTANT: Cast to uint8_t to prevent overflow
      uint8_t red = (uint8_t)(channels[i].red * bright);
      uint8_t green = (uint8_t)(channels[i].green * bright);
      uint8_t blue = (uint8_t)(channels[i].blue * bright);
      
      dmxData[dmxAddr]     = red;
      dmxData[dmxAddr + 1] = green;
      dmxData[dmxAddr + 2] = blue;
    } else {
      dmxData[dmxAddr]     = 0;
      dmxData[dmxAddr + 1] = 0;
      dmxData[dmxAddr + 2] = 0;
    }
  }
  
  // Send DMX packet with optimal timing
  // 44Hz refresh rate (standard DMX)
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
  // SLOWER hue change for decoder 2 stability
  int hue = (effectStep * 2) % 360;  // Changed from *4 to *2 (slower)
  for (int i = 0; i < 8; i++) {
    int h = (hue + (i * 45)) % 360;  // 45 degrees per channel (8 channels)
    HSVtoRGB(h, 100, 100, &channels[i].red, &channels[i].green, &channels[i].blue);
    channels[i].active = true;  // Ensure active
  }
}

void effectStrobe() {
  bool on = (effectStep % 2) == 0;
  for (int i = 0; i < 8; i++) {
    channels[i].red = on ? 255 : 0;
    channels[i].green = on ? 255 : 0;
    channels[i].blue = on ? 255 : 0;
    channels[i].active = true;  // Ensure active
  }
}

void effectFade() {
  // SLOWER fade for decoder 2 stability
  int brightness = (sin((effectStep * 0.05)) + 1.0) * 127.5;  // Changed from 0.1 to 0.05 (slower)
  for (int i = 0; i < 8; i++) {
    channels[i].red = brightness;
    channels[i].green = brightness;
    channels[i].blue = brightness;
    channels[i].active = true;  // Ensure active
  }
}

void effectChase() {
  int active = effectStep % 8;  // 8 channels
  for (int i = 0; i < 8; i++) {
    if (i == active) {
      channels[i].red = 255;
      channels[i].green = 255;
      channels[i].blue = 255;
    } else {
      channels[i].red = 0;
      channels[i].green = 0;
      channels[i].blue = 0;
    }
    channels[i].active = true;  // Ensure active
  }
}

void effectBlink() {
  int phase = effectStep % 4;
  // All 8 channels blink together with color cycle
  for (int i = 0; i < 8; i++) {
    if (phase == 0) {
      channels[i].red = 255; channels[i].green = 0; channels[i].blue = 0;
    } else if (phase == 1) {
      channels[i].red = 0; channels[i].green = 255; channels[i].blue = 0;
    } else if (phase == 2) {
      channels[i].red = 0; channels[i].green = 0; channels[i].blue = 255;
    } else {
      channels[i].red = 0; channels[i].green = 0; channels[i].blue = 0;
    }
    channels[i].active = true;  // Ensure active
  }
}

void effectWave() {
  // SLOWER wave effect for decoder 2 stability
  // Wave effect across all 8 channels
  for (int i = 0; i < 8; i++) {
    int brightness = (sin((effectStep * 0.05) + (i * 1.5)) + 1.0) * 127.5;  // Changed from 0.1 to 0.05 (slower)
    channels[i].red = brightness;
    channels[i].green = brightness / 2;
    channels[i].blue = 255 - brightness;
    channels[i].active = true;  // Ensure active
  }
}

void effectFire() {
  // Fire effect across all 8 channels
  for (int i = 0; i < 8; i++) {
    int flicker = random(200, 255);
    channels[i].red = flicker;
    channels[i].green = flicker / 3;
    channels[i].blue = 0;
    channels[i].active = true;  // Ensure active
  }
}

void effectOcean() {
  // SLOWER wave for decoder 2 stability
  // Ocean wave effect across all 8 channels
  for (int i = 0; i < 8; i++) {
    int wave = (sin((effectStep * 0.05) + (i * 0.8)) + 1.0) * 127.5;  // Changed from 0.1 to 0.05 (slower)
    channels[i].red = 0;
    channels[i].green = wave / 2;
    channels[i].blue = 150 + wave / 2;
    channels[i].active = true;  // Ensure active
  }
}

void effectPolice() {
  bool side = (effectStep / 2) % 2;
  
  // SYNC MODE: Both decoders switch color together
  // 8 channels: ALL red or ALL blue at same time
  // No flickering, solid color transitions
  
  for (int i = 0; i < 8; i++) {
    if (side) {
      // All channels RED
      channels[i].red = 255;
      channels[i].green = 0;
      channels[i].blue = 0;
    } else {
      // All channels BLUE
      channels[i].red = 0;
      channels[i].green = 0;
      channels[i].blue = 255;
    }
    // Ensure channel is active
    channels[i].active = true;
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
