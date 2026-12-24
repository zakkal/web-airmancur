/**
 * FOUNTAIN CONTROLLER - HYBRID MODE
 * - Standalone shows (auto-playlist, button control)
 * - Sunlite Art-Net control (live override)
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>
#include <WiFi.h>
#include <WiFiUdp.h>
#include <ArtnetWifi.h>

// ===== WIFI CONFIGURATION =====
const char* ssid = "zakkal";        // Ganti WiFi
const char* password = "zakkal0306";      // Ganti password

// ===== PINS =====
#define LED_STATUS 2
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DFPLAYER_RX_PIN 26
#define DFPLAYER_TX_PIN 25
#define BUTTON_PIN 4

// ===== DMX =====
#define TOTAL_DECODERS 9                      // 9 DECODER!
#define CHANNELS_PER_DECODER 30
#define TOTAL_CHANNELS (TOTAL_DECODERS * CHANNELS_PER_DECODER)  // 270 channels

dmx_port_t dmxPort = DMX_NUM_1;
byte dmxData[513];
volatile bool dmxEnabled = false;
TaskHandle_t dmxTask;

// ===== ART-NET =====
ArtnetWifi artnet;
bool artnetMode = false;  // false = standalone, true = Sunlite control
unsigned long lastArtnetPacket = 0;
#define ARTNET_TIMEOUT 3000  // 3s tanpa Art-Net = kembali standalone

// ===== DFPLAYER =====
HardwareSerial dfSerial(2);
DFRobotDFPlayerMini dfPlayer;
bool dfPlayerReady = false;
int currentVolume = 25;

// ===== SHOW STATE =====
bool isPlaying = false;
int currentShow = 0;
unsigned long showStartTime = 0;
int currentStepIndex = 0;

// Auto-playlist
bool autoPlaylistMode = false;
int autoPlaylistStep = 0;
unsigned long autoJedaStart = 0;
bool autoTransitionReady = false;

// Button
bool lastButtonState = HIGH;
unsigned long lastDebounceTime = 0;
const unsigned long debounceDelay = 50;

// ===== SHOW DATA (abbreviated) =====
struct ShowStep {
  unsigned long timestamp;
  byte channels[30];
};

// Forward declarations (abbreviated, tambahkan data show lengkap di bawah)
extern const ShowStep show1Steps[] PROGMEM;
extern const ShowStep show2Steps[] PROGMEM;
extern const ShowStep show3Steps[] PROGMEM;
extern const ShowStep show4Steps[] PROGMEM;
extern const int show1StepCount;
extern const int show2StepCount;
extern const int show3StepCount;
extern const int show4StepCount;

// ===== ART-NET CALLBACK =====
void onDmxFrame(uint16_t universe, uint16_t length, uint8_t sequence, uint8_t* data) {
  if (universe != 0) return;
  
  // Art-Net received - switch to Sunlite mode
  if (!artnetMode) {
    Serial.println("\n[SUNLITE] Art-Net detected! Switching to Sunlite control...");
    
    // Stop standalone show
    if (isPlaying) {
      stopShow();
    }
    
    artnetMode = true;
  }
  
  lastArtnetPacket = millis();
  
  // Copy Art-Net data to DMX (270 channels)
  for (int i = 0; i < length && i < TOTAL_CHANNELS; i++) {
    dmxData[i + 1] = data[i];
  }
  
  // Debug setiap 100 packet
  static int count = 0;
  if (count++ % 100 == 0) {
    Serial.printf("[SUNLITE] CH1=%d CH31=%d CH61=%d\n", dmxData[1], dmxData[31], dmxData[61]);
  }
}

void setup() {
  Serial.begin(115200);
  delay(2000);
  
  Serial.println("\n========================================");
  Serial.println("FOUNTAIN - HYBRID MODE (Standalone + Sunlite)");
  Serial.println("========================================\n");
  
  pinMode(LED_STATUS, OUTPUT);
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  
  // Setup DMX
  setupDMX();
  delay(1000);
  
  // Setup DFPlayer
  setupDFPlayer();
  delay(1000);
  
  // Setup WiFi & Art-Net
  setupWiFiAndArtnet();
  
  Serial.println("========================================");
  Serial.println("READY!");
  Serial.println("Commands:");
  Serial.println("  a = AUTO PLAYLIST");
  Serial.println("  1-4 = Show 1-4");
  Serial.println("  s = Stop");
  Serial.println("  BUTTON = Start/Stop Auto");
  Serial.println("  SUNLITE = Art-Net (auto-detected)");
  Serial.println("========================================\n");
  
  // Auto-start playlist
  delay(1000);
  Serial.println("[AUTO-START] Starting auto-playlist in 3s...\n");
  delay(3000);
  startAutoPlaylist();
}

void loop() {
  // Check Art-Net packets
  artnet.read();
  
  // Check Art-Net timeout
  if (artnetMode && (millis() - lastArtnetPacket > ARTNET_TIMEOUT)) {
    Serial.println("\n[SUNLITE] Art-Net timeout. Switching back to standalone...\n");
    artnetMode = false;
    
    // Clear DMX
    memset(dmxData, 0, sizeof(dmxData));
  }
  
  // Only process standalone mode if NOT in Artnet mode
  if (!artnetMode) {
    checkButton();
    
    if (Serial.available()) {
      char cmd = Serial.read();
      while (Serial.available()) Serial.read();
      delay(10);
      
      if (cmd == 's' || cmd == 'S') {
        stopShow();
        if (autoPlaylistMode) {
          autoPlaylistMode = false;
          autoPlaylistStep = 0;
        }
      } else if (cmd == 'a' && !isPlaying) {
        startAutoPlaylist();
      } else if (cmd >= '1' && cmd <= '4' && !isPlaying) {
        int show = cmd - '0';
        if (show == 1) startShow1();
        else if (show == 2) startShow2();
        else if (show == 3) startShow3();
        else if (show == 4) startShow4();
      }
    }
    
    if (isPlaying) {
      if (currentShow == 1) updateShow1();
      else if (currentShow == 2) updateShow2();
      else if (currentShow == 3) updateShow3();
      else if (currentShow == 4) updateShow4();
      
      digitalWrite(LED_STATUS, (millis() / 500) % 2);
    }
    
    if (autoPlaylistMode) {
      runAutoPlaylist();
    }
  } else {
    // Artnet mode - just blink LED
    digitalWrite(LED_STATUS, (millis() / 200) % 2);
  }
  
  delay(10);
}

void setupWiFiAndArtnet() {
  Serial.println("Setting up WiFi & Art-Net...");
  Serial.printf("  SSID: %s\n", ssid);
  
  WiFi.begin(ssid, password);
  WiFi.mode(WIFI_STA);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 20) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n✓ WiFi Connected!");
    Serial.print("  IP: ");
    Serial.println(WiFi.localIP());
    
    // Initialize Art-Net
    artnet.begin();
    artnet.setArtDmxCallback(onDmxFrame);
    
    Serial.println("✓ Art-Net Ready");
    Serial.println("  Listening on Universe 0");
    Serial.println("\n  Configure Sunlite:");
    Serial.printf("    Target IP: %s\n", WiFi.localIP().toString().c_str());
    Serial.println("    Mode: Broadcast or Unicast");
    Serial.println("    Universe: Sunlite 1 → Art-Net 0\n");
  } else {
    Serial.println("\nX WiFi Failed!");
    Serial.println("  Will run in standalone mode only\n");
  }
}

void setupDMX() {
  Serial.println("Setting up DMX...");
  Serial.printf("  TX: GPIO %d\n", DMX_TX_PIN);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("X DMX Failed!");
    return;
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  
  xTaskCreatePinnedToCore(
    dmxTaskFunction,
    "DMX_Task",
    4096,
    NULL,
    1,
    &dmxTask,
    0  // Core 0
  );
  
  dmxEnabled = true;
  Serial.println("✓ DMX Ready");
}

void dmxTaskFunction(void *parameter) {
  while (true) {
    if (dmxEnabled) {
      for (int repeat = 0; repeat < 2; repeat++) {
        dmx_write(dmxPort, dmxData, 513);
        dmx_send(dmxPort, 513);
        dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
      }
    }
    vTaskDelay(10 / portTICK_PERIOD_MS);
  }
}

void setupDFPlayer() {
  Serial.println("Setting up DFPlayer...");
  dfSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(3000);
  
  if (!dfPlayer.begin(dfSerial, true, true)) {
    Serial.println("X DFPlayer Failed (DMX only)\n");
    dfPlayerReady = false;
    return;
  }
  
  delay(1000);
  dfPlayer.volume(currentVolume);
  dfPlayer.EQ(0);
  dfPlayerReady = true;
  Serial.println("✓ DFPlayer Ready");
}

// Copy all your show functions here (startShow1-4, updateShow1-4, stopShow, etc.)
// I'm abbreviating for space - paste your original functions

void startAutoPlaylist() {
  Serial.println("\n[AUTO PLAYLIST] Starting...\n");
  autoPlaylistMode = true;
  autoPlaylistStep = 0;
  startShow3();
}

void runAutoPlaylist() {
  // Copy your original runAutoPlaylist() function
}

void checkButton() {
  // Copy your original checkButton() function
}

void startShow1() {
  Serial.println("\n[SHOW 1] Starting...");
  if (dfPlayerReady) dfPlayer.play(1);
  isPlaying = true;
  currentShow = 1;
  showStartTime = millis();
  currentStepIndex = 0;
}

void startShow2() {
  Serial.println("\n[SHOW 2] Starting...");
  if (dfPlayerReady) dfPlayer.play(2);
  isPlaying = true;
  currentShow = 2;
  showStartTime = millis();
  currentStepIndex = 0;
}

void startShow3() {
  Serial.println("\n[SHOW 3] Starting (looping)...");
  isPlaying = true;
  currentShow = 3;
  showStartTime = millis();
  currentStepIndex = 0;
}

void startShow4() {
  Serial.println("\n[SHOW 4] Starting...");
  if (dfPlayerReady) dfPlayer.play(3);
  isPlaying = true;
  currentShow = 4;
  showStartTime = millis();
  currentStepIndex = 0;
}

void stopShow() {
  Serial.println("\n[STOP] All operations stopped");
  if (dfPlayerReady) dfPlayer.pause();
  isPlaying = false;
  currentShow = 0;
  currentStepIndex = 0;
  memset(dmxData, 0, sizeof(dmxData));
  digitalWrite(LED_STATUS, LOW);
}

void updateShow1() {
  // Copy your original updateShow1() - abbreviated here
  unsigned long elapsed = millis() - showStartTime;
  if (elapsed >= 254000) {
    stopShow();
  }
}

void updateShow2() {
  unsigned long elapsed = millis() - showStartTime;
  if (elapsed >= 187000) {
    stopShow();
  }
}

void updateShow3() {
  unsigned long elapsed = millis() - showStartTime;
  const unsigned long LOOP_DURATION = 25000;
  if (elapsed >= LOOP_DURATION) {
    if (autoPlaylistMode) {
      autoTransitionReady = true;
      stopShow();
    } else {
      showStartTime = millis();
      currentStepIndex = 0;
    }
  }
}

void updateShow4() {
  unsigned long elapsed = millis() - showStartTime;
  if (elapsed >= 134000) {
    stopShow();
  }
}

// ===== SHOW DATA (paste your original show data here) =====
const ShowStep show1Steps[] PROGMEM = {
  {0, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  // Add your complete show1 data
};
const int show1StepCount = sizeof(show1Steps) / sizeof(ShowStep);

const ShowStep show2Steps[] PROGMEM = {
  {0, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  // Add your complete show2 data
};
const int show2StepCount = sizeof(show2Steps) / sizeof(ShowStep);

const ShowStep show3Steps[] PROGMEM = {
  {0, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  // Add your complete show3 data
};
const int show3StepCount = sizeof(show3Steps) / sizeof(ShowStep);

const ShowStep show4Steps[] PROGMEM = {
  {0, {0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0}},
  // Add your complete show4 data
};
const int show4StepCount = sizeof(show4Steps) / sizeof(ShowStep);
