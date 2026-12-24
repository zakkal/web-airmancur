/*
 * ========================================
 * MANUAL CONTROL - 11 DECODER × 16 CHANNEL
 * ========================================
 * Hardware: 11 Decoders × 16 Channels = 176 Total Channels
 * 
 * Features:
 * - Web interface untuk ON/OFF setiap channel
 * - Control per decoder (16 channel sekaligus)
 * - ALL ON / ALL OFF
 * - Real-time status display
 * 
 * WiFi: zakkal/zakkal0306
 * ESP32 IP: 192.168.43.51 (DHCP)
 * 
 * Access: http://192.168.43.51
 */

#include <esp_dmx.h>
#include <WiFi.h>
#include <WebServer.h>

// ===== WiFi CONFIGURATION =====
#define WIFI_SSID "zakkal"
#define WIFI_PASSWORD "zakkal0306"
const char* AP_SSID = "POMPA_CONTROL";
const char* AP_PASSWORD = "zakkal0306";

// ===== PIN CONFIGURATION =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17

// ===== DMX CONFIGURATION =====
#define TOTAL_CHANNELS 176  // 11 decoders × 16 channels
dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== WEB SERVER =====
WebServer server(80);

// ===== CHANNEL STATE =====
bool channelState[176];  // Track ON/OFF state

// ===== DMX TASK =====
void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      for (int repeat = 0; repeat < 3; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
        delayMicroseconds(300);
      }
    }
    vTaskDelay(20 / portTICK_PERIOD_MS);
  }
}

// ===== WEB INTERFACE =====
void handleRoot() {
  String html = R"(<!DOCTYPE html>
<html><head>
<meta charset='utf-8'>
<meta name='viewport' content='width=device-width,initial-scale=1'>
<title>POMPA MANUAL CONTROL</title>
<style>
body{font-family:Arial;background:#1a1a2e;color:#fff;padding:10px;margin:0}
h1{text-align:center;color:#0f3460;margin:10px 0}
.controls{text-align:center;margin:15px 0}
.btn{padding:12px 25px;margin:5px;font-size:16px;border:none;border-radius:6px;cursor:pointer;transition:all 0.2s}
.btn:hover{transform:scale(1.05)}
.all-on{background:#27ae60;color:#fff}
.all-off{background:#e74c3c;color:#fff}
.decoder-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:15px;margin:20px 0}
.decoder-box{background:#2c3e50;border-radius:8px;padding:15px}
.decoder-title{font-size:18px;font-weight:bold;margin-bottom:10px;color:#3498db;text-align:center}
.channel-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px}
.ch-btn{padding:10px;font-size:13px;border:none;border-radius:4px;cursor:pointer;transition:all 0.2s}
.ch-btn.off{background:#34495e;color:#95a5a6}
.ch-btn.on{background:#27ae60;color:#fff;font-weight:bold}
.ch-btn:active{transform:scale(0.95)}
.decoder-ctrl{margin-top:10px;text-align:center}
.dec-btn{padding:8px 15px;margin:3px;font-size:14px;border:none;border-radius:4px;cursor:pointer}
.dec-on{background:#3498db;color:#fff}
.dec-off{background:#7f8c8d;color:#fff}
.info{background:#34495e;padding:10px;border-radius:6px;text-align:center;margin:10px 0;font-size:14px}
</style>
</head><body>
<h1>💧 POMPA MANUAL CONTROL</h1>
<div class='info'>11 Decoders × 16 Channels = 176 Total | Decoder 1: Ch 1-16, Decoder 2: Ch 17-32, ... Decoder 11: Ch 161-176</div>
<div class='controls'>
<button class='btn all-on' onclick='allOn()'>🟢 ALL ON</button>
<button class='btn all-off' onclick='allOff()'>🔴 ALL OFF</button>
<button class='btn all-off' onclick='location.reload()'>🔄 REFRESH</button>
</div>
<div id='decoders'></div>
<script>
const decoders=11,chPerDec=16;
let state=new Array(176).fill(false);

function render(){
let h='<div class="decoder-grid">';
for(let d=1;d<=decoders;d++){
let start=(d-1)*chPerDec+1,end=d*chPerDec;
h+=`<div class='decoder-box'><div class='decoder-title'>DECODER ${d} (Ch ${start}-${end})</div><div class='channel-grid'>`;
for(let ch=start;ch<=end;ch++){
let st=state[ch-1]?'on':'off';
h+=`<button class='ch-btn ${st}' onclick='toggle(${ch})'>${ch}</button>`;
}
h+=`</div><div class='decoder-ctrl'>
<button class='dec-btn dec-on' onclick='decoderOn(${d})'>🟢 ON</button>
<button class='dec-btn dec-off' onclick='decoderOff(${d})'>🔴 OFF</button>
</div></div>`;
}
h+='</div>';
document.getElementById('decoders').innerHTML=h;
}

function toggle(ch){
state[ch-1]=!state[ch-1];
fetch('/set?ch='+ch+'&v='+(state[ch-1]?255:0));
render();
}

function decoderOn(d){
let start=(d-1)*chPerDec,end=d*chPerDec;
for(let i=start;i<end;i++)state[i]=true;
fetch('/decoder?d='+d+'&v=255');
render();
}

function decoderOff(d){
let start=(d-1)*chPerDec,end=d*chPerDec;
for(let i=start;i<end;i++)state[i]=false;
fetch('/decoder?d='+d+'&v=0');
render();
}

function allOn(){
state.fill(true);
fetch('/all?v=255');
render();
}

function allOff(){
state.fill(false);
fetch('/all?v=0');
render();
}

// Get current state from ESP32
fetch('/status').then(r=>r.json()).then(d=>{
if(d.channels){
for(let i=0;i<176;i++)state[i]=d.channels[i]>0;
render();
}
}).catch(()=>render());
</script>
</body></html>)";
  server.send(200, "text/html", html);
}

// Set single channel
void handleSet() {
  if (!server.hasArg("ch") || !server.hasArg("v")) {
    server.send(400, "text/plain", "Missing params");
    return;
  }
  
  int ch = server.arg("ch").toInt();
  int val = server.arg("v").toInt();
  
  if (ch < 1 || ch > 176) {
    server.send(400, "text/plain", "Invalid channel");
    return;
  }
  
  dmxData[ch] = val;
  channelState[ch-1] = (val > 0);
  
  if (!dmxEnabled) dmxEnabled = true;
  
  Serial.printf("Channel %d → %s\n", ch, val > 0 ? "ON" : "OFF");
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "OK");
}

// Set decoder (16 channels)
void handleDecoder() {
  if (!server.hasArg("d") || !server.hasArg("v")) {
    server.send(400, "text/plain", "Missing params");
    return;
  }
  
  int dec = server.arg("d").toInt();
  int val = server.arg("v").toInt();
  
  if (dec < 1 || dec > 11) {
    server.send(400, "text/plain", "Invalid decoder");
    return;
  }
  
  int start = (dec - 1) * 16 + 1;
  int end = dec * 16;
  
  for (int ch = start; ch <= end; ch++) {
    dmxData[ch] = val;
    channelState[ch-1] = (val > 0);
  }
  
  if (!dmxEnabled) dmxEnabled = true;
  
  Serial.printf("Decoder %d (Ch %d-%d) → %s\n", dec, start, end, val > 0 ? "ON" : "OFF");
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "OK");
}

// Set all channels
void handleAll() {
  if (!server.hasArg("v")) {
    server.send(400, "text/plain", "Missing value");
    return;
  }
  
  int val = server.arg("v").toInt();
  
  for (int ch = 1; ch <= 176; ch++) {
    dmxData[ch] = val;
    channelState[ch-1] = (val > 0);
  }
  
  if (!dmxEnabled && val > 0) dmxEnabled = true;
  if (val == 0) dmxEnabled = false;
  
  Serial.printf("ALL 176 channels → %s\n", val > 0 ? "ON" : "OFF");
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.send(200, "text/plain", "OK");
}

// Get status
void handleStatus() {
  String json = "{\"channels\":[";
  for (int i = 0; i < 176; i++) {
    json += String(dmxData[i + 1]);
    if (i < 175) json += ",";
  }
  json += "]}";
  
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Content-Type", "application/json");
  server.send(200, "application/json", json);
}

// ===== DMX SETUP =====
void setupDMX() {
  Serial.println("📡 DMX init...");
  memset(dmxData, 0, sizeof(dmxData));
  memset(channelState, 0, sizeof(channelState));
  
  dmx_config_t cfg = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &cfg, 0)) {
    Serial.println("❌ DMX failed!");
    while(1) { digitalWrite(LED_STATUS, (millis()/200)%2); delay(100); }
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✅ DMX on DMX_NUM_1!");
  
  dmxEnabled = false;
  
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0
  );
  Serial.println("✅ DMX task Core 0");
}

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  Serial.println("========================================");
  Serial.println("💧 POMPA MANUAL CONTROL - 176 CHANNELS");
  Serial.println("========================================");
  
  pinMode(LED_STATUS, OUTPUT);
  
  setupDMX();
  delay(2000);
  
  // WiFi
  Serial.println("📶 WiFi...");
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  int att=0;
  while (WiFi.status() != WL_CONNECTED && att<20) {
    delay(500); Serial.print("."); att++;
  }
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n✅ WiFi OK!");
    Serial.println("📍 IP: " + WiFi.localIP().toString());
  } else {
    Serial.println("\n⚠️ AP mode");
    WiFi.mode(WIFI_AP);
    WiFi.softAP(AP_SSID, AP_PASSWORD);
    Serial.println("📍 AP: " + WiFi.softAPIP().toString());
  }
  
  // Web server
  server.on("/", handleRoot);
  server.on("/set", handleSet);
  server.on("/decoder", handleDecoder);
  server.on("/all", handleAll);
  server.on("/status", handleStatus);
  server.begin();
  Serial.println("✅ Web server ready!");
  
  Serial.println("========================================");
  Serial.println("🚀 READY!");
  Serial.println("🌐 Open: http://" + WiFi.localIP().toString());
  Serial.println("🎯 11 Decoders × 16ch = 176 channels");
  Serial.println("   Control setiap channel dari browser!");
  Serial.println("========================================\n");
  
  digitalWrite(LED_STATUS, HIGH);
}

// ===== LOOP =====
void loop() {
  server.handleClient();
  
  // LED heartbeat
  static unsigned long lastBlink = 0;
  if (millis() - lastBlink > 1000) {
    digitalWrite(LED_STATUS, !digitalRead(LED_STATUS));
    lastBlink = millis();
  }
  
  delay(10);
}
