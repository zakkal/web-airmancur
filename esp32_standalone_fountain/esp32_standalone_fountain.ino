/*
 * ========================================
 * ESP32 STANDALONE FOUNTAIN CONTROLLER
 * ========================================
 * 
 * Features:
 * - Nextion Touchscreen (3.5" display)
 * - DFPlayer Mini MP3 (audio playback)
 * - DMX Output (MAX3485)
 * - 7 Decoders × 30 Channels = 210 DMX total
 * 
 * Shows:
 * - 4 Music Shows (with audio sync) - 19 minutes each using PATTERN LOOP
 * - 2 Choreography Shows (no audio) - 2-3 minutes pattern
 * - 1 Stop button (total 7 buttons on Nextion)
 * 
 * Memory Strategy: PATTERN LOOP
 * - Each show has 3-minute choreography pattern
 * - Pattern repeats automatically until music ends (19 min = 6-7 loops)
 * - Saves memory (~22KB per show vs ~125KB unique)
 * 
 * Author: Kiro AI
 * Date: 2026
 * Version: 2.0.0 - Pattern Loop + 4 Music Shows
 */

#include <esp_dmx.h>
#include <DFRobotDFPlayerMini.h>

// ===== PIN CONFIGURATION =====
// DMX Output (MAX3485)
#define DMX_TX_PIN 16
#define DMX_RX_PIN 17
#define DMX_DE_PIN 4

// Nextion Display (Serial2) - DISABLED, using Serial commands instead
// #define NEXTION_RX_PIN 27
// #define NEXTION_TX_PIN 26

// DFPlayer Mini (Serial1 - GPIO 18/19 WORKING!)
#define DFPLAYER_RX_PIN 19
#define DFPLAYER_TX_PIN 18

// LED Indicators
#define LED_PLAYING 2
#define LED_READY 25

// ===== SERIAL PORTS =====
// HardwareSerial NextionSerial(2);  // DISABLED - no Nextion
HardwareSerial DFPlayerSerial(1); // GPIO 18/19

// ===== DMX CONFIGURATION =====
#define NUM_DECODERS 7
#define CHANNELS_PER_DECODER 30
#define TOTAL_DMX_CHANNELS 210
dmx_port_t dmxPort = DMX_NUM_1;
uint8_t dmxData[513];

// ===== DFPLAYER =====
DFRobotDFPlayerMini dfPlayer;

// ===== CHANNEL STATE =====
struct ChannelState {
  uint8_t r, g, b;
  uint8_t brightness;
  bool active;
  bool isLamp;
  uint8_t speed;
};
ChannelState channels[TOTAL_DMX_CHANNELS + 1];

// ===== SHOW DATA STRUCTURE =====
struct ShowStep {
  unsigned long timestamp;  // ms
  uint8_t channel;         // 1-210
  uint8_t r, g, b;         // RGB values
  uint8_t speed;           // Pump speed 0-255
  uint8_t type;            // 0=off, 1=led, 2=pump
};

// ===== SHOW PLAYER (with Pattern Loop support) =====
bool isPlayingShow = false;
unsigned long showStartTime = 0;
int currentStepIndex = 0;
const ShowStep* currentShow = nullptr;
int currentShowSteps = 0;
bool isLoopingShow = false;        // If true, loop the pattern
unsigned long patternDuration = 0;  // Pattern duration in ms (for looping)
int currentLoopCount = 0;          // How many times pattern has looped

// ===== MUSIC SHOW 1: ROMANTIC (3-min pattern, loops 6× for 18 min) =====
// Pink/Purple romantic colors with smooth pump sequences
const PROGMEM ShowStep musicShow1[] = {
  // === INTRO: Fade in pink LEDs (0-10s) ===
  {0,     1, 255, 100, 150, 0, 1},    {500,   2, 255, 100, 150, 0, 1},
  {1000,  3, 255, 100, 150, 0, 1},    {1500,  4, 255, 100, 150, 0, 1},
  {2000,  5, 255, 100, 150, 0, 1},    {2500,  6, 255, 100, 150, 0, 1},
  {3000,  7, 255, 100, 150, 0, 1},    {3500,  8, 255, 100, 150, 0, 1},
  {4000,  9, 255, 100, 150, 0, 1},    {4500,  10, 255, 100, 150, 0, 1},
  
  // === BUILD: Start pumps (10-30s) ===
  {10000, 1, 0, 0, 0, 200, 2},        {11000, 2, 0, 0, 0, 200, 2},
  {12000, 3, 0, 0, 0, 200, 2},        {13000, 4, 0, 0, 0, 200, 2},
  {14000, 5, 0, 0, 0, 200, 2},        {15000, 6, 0, 0, 0, 200, 2},
  {16000, 7, 0, 0, 0, 200, 2},        {17000, 8, 0, 0, 0, 200, 2},
  {18000, 9, 0, 0, 0, 200, 2},        {19000, 10, 0, 0, 0, 200, 2},
  
  // === PEAK: Purple lights (30-60s) ===
  {30000, 11, 180, 50, 255, 0, 1},    {31000, 12, 180, 50, 255, 0, 1},
  {32000, 13, 180, 50, 255, 0, 1},    {33000, 14, 180, 50, 255, 0, 1},
  {34000, 15, 180, 50, 255, 0, 1},    {35000, 16, 180, 50, 255, 0, 1},
  {36000, 17, 180, 50, 255, 0, 1},    {37000, 18, 180, 50, 255, 0, 1},
  {38000, 19, 180, 50, 255, 0, 1},    {39000, 20, 180, 50, 255, 0, 1},
  
  // === WAVE (60-90s) ===
  {60000, 1, 255, 150, 200, 0, 1},    {62000, 2, 255, 150, 200, 0, 1},
  {64000, 3, 255, 150, 200, 0, 1},    {66000, 4, 255, 150, 200, 0, 1},
  {68000, 5, 255, 150, 200, 0, 1},    {70000, 1, 0, 0, 0, 0, 0},
  {72000, 2, 0, 0, 0, 0, 0},          {74000, 3, 0, 0, 0, 0, 0},
  
  // === BUILD UP AGAIN (90-120s) ===
  {90000, 6, 255, 100, 150, 220, 2},  {92000, 7, 255, 100, 150, 220, 2},
  {94000, 8, 255, 100, 150, 220, 2},  {96000, 9, 255, 100, 150, 220, 2},
  {98000, 10, 255, 100, 150, 220, 2},
  
  // === FINALE (120-170s) ===
  {120000, 1, 255, 100, 150, 0, 1},   {121000, 2, 255, 100, 150, 0, 1},
  {122000, 3, 255, 100, 150, 0, 1},   {123000, 4, 255, 100, 150, 0, 1},
  {124000, 5, 255, 100, 150, 0, 1},
  
  // === FADE OUT (170-180s) ===
  {170000, 1, 0, 0, 0, 0, 0},         {172000, 2, 0, 0, 0, 0, 0},
  {174000, 3, 0, 0, 0, 0, 0},         {176000, 4, 0, 0, 0, 0, 0},
  {178000, 5, 0, 0, 0, 0, 0},
};
const int musicShow1StepCount = sizeof(musicShow1) / sizeof(ShowStep);
const unsigned long musicShow1Duration = 180000; // 3 minutes

// ===== MUSIC SHOW 2: ENERGETIC (3-min pattern, loops 6× for 18 min) =====
// Fast red/orange/yellow with rapid pump sequences
const PROGMEM ShowStep musicShow2[] = {
  // === FAST START: Red flash (0-10s) ===
  {0,    1, 255, 0, 0, 0, 1},    {200,  2, 255, 0, 0, 0, 1},
  {400,  3, 255, 0, 0, 0, 1},    {600,  4, 255, 0, 0, 0, 1},
  {800,  5, 255, 0, 0, 0, 1},    {1000, 6, 255, 0, 0, 0, 1},
  {1200, 7, 255, 0, 0, 0, 1},    {1400, 8, 255, 0, 0, 0, 1},
  
  // === PUMPS: Fast sequence (2-20s) ===
  {2000,  1, 0, 0, 0, 255, 2},   {3000,  2, 0, 0, 0, 255, 2},
  {4000,  3, 0, 0, 0, 255, 2},   {5000,  4, 0, 0, 0, 255, 2},
  {6000,  5, 0, 0, 0, 255, 2},   {7000,  6, 0, 0, 0, 255, 2},
  {8000,  7, 0, 0, 0, 255, 2},   {9000,  8, 0, 0, 0, 255, 2},
  {10000, 9, 0, 0, 0, 255, 2},   {11000, 10, 0, 0, 0, 255, 2},
  
  // === ORANGE (20-40s) ===
  {20000, 11, 255, 100, 0, 0, 1},     {22000, 12, 255, 100, 0, 0, 1},
  {24000, 13, 255, 100, 0, 0, 1},     {26000, 14, 255, 100, 0, 0, 1},
  {28000, 15, 255, 100, 0, 0, 1},
  
  // === YELLOW PEAK (40-80s) ===
  {40000, 1, 255, 255, 0, 0, 1},      {41000, 2, 255, 255, 0, 0, 1},
  {42000, 3, 255, 255, 0, 0, 1},      {43000, 4, 255, 255, 0, 0, 1},
  {44000, 5, 255, 255, 0, 0, 1},
  
  // === ALL PUMPS RAPID (80-120s) ===
  {80000, 1, 0, 0, 0, 255, 2},        {81000, 2, 0, 0, 0, 255, 2},
  {82000, 3, 0, 0, 0, 255, 2},        {83000, 4, 0, 0, 0, 255, 2},
  {84000, 5, 0, 0, 0, 255, 2},
  
  // === RED STROBE (120-150s) ===
  {120000, 1, 255, 0, 0, 0, 1},       {120500, 1, 0, 0, 0, 0, 0},
  {121000, 2, 255, 0, 0, 0, 1},       {121500, 2, 0, 0, 0, 0, 0},
  {122000, 3, 255, 0, 0, 0, 1},       {122500, 3, 0, 0, 0, 0, 0},
  
  // === FINALE (150-170s) ===
  {150000, 1, 255, 50, 0, 0, 1},      {150500, 2, 255, 50, 0, 0, 1},
  {151000, 3, 255, 50, 0, 0, 1},      {151500, 4, 255, 50, 0, 0, 1},
  
  // === FADE (170-180s) ===
  {170000, 1, 0, 0, 0, 0, 0},         {172000, 2, 0, 0, 0, 0, 0},
  {174000, 3, 0, 0, 0, 0, 0},         {176000, 4, 0, 0, 0, 0, 0},
};
const int musicShow2StepCount = sizeof(musicShow2) / sizeof(ShowStep);
const unsigned long musicShow2Duration = 180000; // 3 minutes

// ===== MUSIC SHOW 3: CLASSICAL (3-min pattern, loops 6× for 18 min) =====
// Slow blue/cyan with graceful pump movements
const PROGMEM ShowStep musicShow3[] = {
  // === GENTLE INTRO (0-20s) ===
  {0,     1, 100, 150, 255, 0, 1},    {2000,  2, 100, 150, 255, 0, 1},
  {4000,  3, 100, 150, 255, 0, 1},    {6000,  4, 100, 150, 255, 0, 1},
  {8000,  5, 100, 150, 255, 0, 1},    {10000, 6, 100, 150, 255, 0, 1},
  
  // === SLOW PUMPS (20-60s) ===
  {20000, 1, 0, 0, 0, 180, 2},        {25000, 2, 0, 0, 0, 180, 2},
  {30000, 3, 0, 0, 0, 180, 2},        {35000, 4, 0, 0, 0, 180, 2},
  {40000, 5, 0, 0, 0, 180, 2},        {45000, 6, 0, 0, 0, 180, 2},
  
  // === CYAN TRANSITION (60-90s) ===
  {60000, 11, 0, 255, 255, 0, 1},     {65000, 12, 0, 255, 255, 0, 1},
  {70000, 13, 0, 255, 255, 0, 1},     {75000, 14, 0, 255, 255, 0, 1},
  
  // === CRESCENDO (90-120s) ===
  {90000, 1, 0, 0, 0, 220, 2},        {95000, 2, 0, 0, 0, 220, 2},
  {100000, 3, 0, 0, 0, 220, 2},       {105000, 4, 0, 0, 0, 220, 2},
  
  // === PEAK: Deep blue (120-150s) ===
  {120000, 1, 0, 50, 255, 0, 1},      {122000, 2, 0, 50, 255, 0, 1},
  {124000, 3, 0, 50, 255, 0, 1},      {126000, 4, 0, 50, 255, 0, 1},
  
  // === GENTLE FADE (160-180s) ===
  {160000, 1, 0, 0, 0, 0, 0},         {165000, 2, 0, 0, 0, 0, 0},
  {170000, 3, 0, 0, 0, 0, 0},         {175000, 4, 0, 0, 0, 0, 0},
};
const int musicShow3StepCount = sizeof(musicShow3) / sizeof(ShowStep);
const unsigned long musicShow3Duration = 180000; // 3 minutes

// ===== MUSIC SHOW 4: PARTY (3-min pattern, loops 6× for 18 min) =====
// Multi-color rainbow with dynamic pump sequences
const PROGMEM ShowStep musicShow4[] = {
  // === RAINBOW START (0-30s) ===
  {0,    1, 255, 0, 0, 0, 1},         {2000, 2, 255, 127, 0, 0, 1},
  {4000, 3, 255, 255, 0, 0, 1},       {6000, 4, 0, 255, 0, 0, 1},
  {8000, 5, 0, 255, 255, 0, 1},       {10000, 6, 0, 0, 255, 0, 1},
  {12000, 7, 127, 0, 255, 0, 1},      {14000, 8, 255, 0, 255, 0, 1},
  
  // === PUMP WAVE (30-60s) ===
  {30000, 1, 0, 0, 0, 255, 2},        {32000, 2, 0, 0, 0, 255, 2},
  {34000, 3, 0, 0, 0, 255, 2},        {36000, 4, 0, 0, 0, 255, 2},
  {38000, 5, 0, 0, 0, 255, 2},        {40000, 6, 0, 0, 0, 255, 2},
  {42000, 7, 0, 0, 0, 255, 2},        {44000, 8, 0, 0, 0, 255, 2},
  
  // === COLOR CYCLE (60-120s) ===
  {60000, 1, 255, 0, 0, 0, 1},        {65000, 1, 0, 255, 0, 0, 1},
  {70000, 1, 0, 0, 255, 0, 1},        {75000, 2, 255, 0, 0, 0, 1},
  {80000, 2, 0, 255, 0, 0, 1},        {85000, 2, 0, 0, 255, 0, 1},
  {90000, 3, 255, 0, 0, 0, 1},        {95000, 3, 0, 255, 0, 0, 1},
  {100000, 3, 0, 0, 255, 0, 1},       {105000, 4, 255, 0, 0, 0, 1},
  
  // === ALL PUMPS PARTY (120-150s) ===
  {120000, 1, 0, 0, 0, 255, 2},       {122000, 2, 0, 0, 0, 255, 2},
  {124000, 3, 0, 0, 0, 255, 2},       {126000, 4, 0, 0, 0, 255, 2},
  {128000, 5, 0, 0, 0, 255, 2},
  
  // === WHITE FINALE (150-170s) ===
  {150000, 1, 255, 255, 255, 0, 1},   {152000, 2, 255, 255, 255, 0, 1},
  {154000, 3, 255, 255, 255, 0, 1},   {156000, 4, 255, 255, 255, 0, 1},
  
  // === FADE (170-180s) ===
  {170000, 1, 0, 0, 0, 0, 0},         {172000, 2, 0, 0, 0, 0, 0},
  {174000, 3, 0, 0, 0, 0, 0},         {176000, 4, 0, 0, 0, 0, 0},
};
const int musicShow4StepCount = sizeof(musicShow4) / sizeof(ShowStep);
const unsigned long musicShow4Duration = 180000; // 3 minutes

// ===== CHOREOGRAPHY 1: WAVE (no music, 2 minutes, loops forever) =====
const PROGMEM ShowStep coreoShow1[] = {
  {0,    1, 255, 255, 0, 0, 1},       {1000, 2, 255, 255, 0, 0, 1},
  {2000, 3, 255, 255, 0, 0, 1},       {3000, 4, 255, 255, 0, 0, 1},
  {4000, 5, 255, 255, 0, 0, 1},       {5000, 1, 0, 0, 0, 0, 0},
  {6000, 2, 0, 0, 0, 0, 0},           {7000, 3, 0, 0, 0, 0, 0},
  {8000, 4, 0, 0, 0, 0, 0},           {9000, 5, 0, 0, 0, 0, 0},
};
const int coreoShow1StepCount = sizeof(coreoShow1) / sizeof(ShowStep);
const unsigned long coreoShow1Duration = 10000; // 10 seconds (loops)

// ===== CHOREOGRAPHY 2: CHASE (no music, 2 minutes, loops forever) =====
const PROGMEM ShowStep coreoShow2[] = {
  {0,   1, 0, 255, 255, 200, 2},      {500, 2, 0, 255, 255, 200, 2},
  {1000, 3, 0, 255, 255, 200, 2},     {1500, 4, 0, 255, 255, 200, 2},
  {2000, 5, 0, 255, 255, 200, 2},     {2500, 1, 0, 0, 0, 0, 0},
  {3000, 2, 0, 0, 0, 0, 0},           {3500, 3, 0, 0, 0, 0, 0},
  {4000, 4, 0, 0, 0, 0, 0},           {4500, 5, 0, 0, 0, 0, 0},
};
const int coreoShow2StepCount = sizeof(coreoShow2) / sizeof(ShowStep);
const unsigned long coreoShow2Duration = 5000; // 5 seconds (loops)

// ===== FORWARD DECLARATIONS =====
void setupDMX();
void setupNextion();
void setupDFPlayer();
void handleNextionInput();
void playMusicShow(int showId);
void playChoreographyOnly(int coreoId);
void stopAllShows();
void updateChoreography();
void updateDMX();
void sendNextionCommand();
void updateNextionText(const char* objectId, const char* text);

// ===== SETUP =====
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n========================================");
  Serial.println("ESP32 STANDALONE FOUNTAIN CONTROLLER");
  Serial.println("========================================");
  Serial.println("Version: 2.0.0 - Pattern Loop System");
  Serial.println("4 Music Shows + 2 Choreography Shows");
  
  // LED Indicators
  pinMode(LED_PLAYING, OUTPUT);
  pinMode(LED_READY, OUTPUT);
  digitalWrite(LED_PLAYING, LOW);
  digitalWrite(LED_READY, LOW);
  
  // Initialize channels
  for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
    channels[i].r = 0;
    channels[i].g = 0;
    channels[i].b = 0;
    channels[i].brightness = 100;
    channels[i].active = false;
    channels[i].isLamp = true;
    channels[i].speed = 0;
  }
  Serial.println("✓ 210 channels initialized");
  
  // Setup DMX
  setupDMX();
  
  // Setup Nextion
  setupNextion();
  
  // Setup DFPlayer
  setupDFPlayer();
  
  Serial.println("========================================");
  Serial.println("✓ SYSTEM READY!");
  Serial.println("Touch Nextion to start show");
  Serial.println("========================================\n");
  
  digitalWrite(LED_READY, HIGH);
  updateNextionText("t0", "System Ready");
}

// ===== MAIN LOOP =====
void loop() {
  // Check Nextion input
  handleNextionInput();
  
  // Update choreography (if playing)
  if (isPlayingShow) {
    updateChoreography();
  }
  
  // Update DMX output
  updateDMX();
  
  // Small delay
  delay(10);
}

// ===== SETUP DMX =====
void setupDMX() {
  pinMode(DMX_DE_PIN, OUTPUT);
  digitalWrite(DMX_DE_PIN, HIGH);
  
  memset(dmxData, 0, sizeof(dmxData));
  
  dmx_config_t config = DMX_CONFIG_DEFAULT;
  if (!dmx_driver_install(dmxPort, &config, 0)) {
    Serial.println("✗ DMX Driver Failed!");
    while (true) delay(1000);
  }
  
  dmx_set_pin(dmxPort, DMX_TX_PIN, DMX_RX_PIN, -1);
  Serial.println("✓ DMX Ready (GPIO 16/17, 210 channels)");
}

// ===== SETUP NEXTION =====
void setupNextion() {
  NextionSerial.begin(9600, SERIAL_8N1, NEXTION_RX_PIN, NEXTION_TX_PIN);
  delay(500);
  
  NextionSerial.print("page 0");
  sendNextionCommand();
  
  Serial.println("✓ Nextion Ready (GPIO 26/27)");
}

// ===== SETUP DFPLAYER =====
void setupDFPlayer() {
  DFPlayerSerial.begin(9600, SERIAL_8N1, DFPLAYER_RX_PIN, DFPLAYER_TX_PIN);
  delay(1000);
  
  Serial.println("Initializing DFPlayer...");
  
  if (!dfPlayer.begin(DFPlayerSerial)) {
    Serial.println("✗ DFPlayer FAILED!");
    Serial.println("  Check:");
    Serial.println("  1. SD card inserted (FAT32)?");
    Serial.println("  2. Wiring: RX→GPIO19, TX→GPIO18");
    Serial.println("  3. Files: 001.mp3, 002.mp3, 003.mp3, 004.mp3");
    Serial.println("  4. Power: 5V connected");
    return;
  }
  
  dfPlayer.volume(25);  // 0-30 volume
  dfPlayer.EQ(0);       // Normal EQ
  
  int fileCount = dfPlayer.readFileCounts();
  Serial.printf("✓ DFPlayer Ready (%d MP3 files found)\n", fileCount);
  
  if (fileCount < 4) {
    Serial.println("⚠️  Warning: Need 4 MP3 files (001.mp3 - 004.mp3)");
  }
}

// ===== HANDLE NEXTION INPUT =====
void handleNextionInput() {
  if (!NextionSerial.available()) return;
  
  String cmd = "";
  while (NextionSerial.available()) {
    char c = NextionSerial.read();
    if (c == 0xFF) continue;
    if (c == 0x00) break;
    cmd += c;
    delay(1);
  }
  
  cmd.trim();
  if (cmd.length() == 0) return;
  
  Serial.printf("Nextion: [%s]\n", cmd.c_str());
  
  // ===== MUSIC SHOWS (with audio) =====
  if (cmd == "music1") {
    playMusicShow(1);
  }
  else if (cmd == "music2") {
    playMusicShow(2);
  }
  else if (cmd == "music3") {
    playMusicShow(3);
  }
  else if (cmd == "music4") {
    playMusicShow(4);
  }
  
  // ===== CHOREOGRAPHY SHOWS (no audio) =====
  else if (cmd == "coreo1") {
    playChoreographyOnly(1);
  }
  else if (cmd == "coreo2") {
    playChoreographyOnly(2);
  }
  
  // ===== STOP ALL =====
  else if (cmd == "stop") {
    stopAllShows();
  }
}

// ===== PLAY MUSIC SHOW =====
void playMusicShow(int showId) {
  Serial.printf("▶️ Playing Music Show %d\n", showId);
  
  stopAllShows();
  
  // Play music via DFPlayer
  dfPlayer.play(showId);
  Serial.printf("🎵 Playing: %03d.mp3 (19 minutes)\n", showId);
  
  // Load choreography (3-min pattern, will loop)
  if (showId == 1) {
    currentShow = musicShow1;
    currentShowSteps = musicShow1StepCount;
    patternDuration = musicShow1Duration;
  } else if (showId == 2) {
    currentShow = musicShow2;
    currentShowSteps = musicShow2StepCount;
    patternDuration = musicShow2Duration;
  } else if (showId == 3) {
    currentShow = musicShow3;
    currentShowSteps = musicShow3StepCount;
    patternDuration = musicShow3Duration;
  } else if (showId == 4) {
    currentShow = musicShow4;
    currentShowSteps = musicShow4StepCount;
    patternDuration = musicShow4Duration;
  }
  
  // Start playback with LOOPING enabled
  isPlayingShow = true;
  isLoopingShow = true;
  showStartTime = millis();
  currentStepIndex = 0;
  currentLoopCount = 0;
  
  digitalWrite(LED_PLAYING, HIGH);
  
  char status[50];
  sprintf(status, "Music %d Playing...", showId);
  updateNextionText("t0", status);
  
  Serial.printf("Pattern: %d steps, %lu ms (will loop 6×)\n", 
                currentShowSteps, patternDuration);
}

// ===== PLAY CHOREOGRAPHY ONLY =====
void playChoreographyOnly(int coreoId) {
  Serial.printf("▶️ Playing Choreography %d (NO MUSIC)\n", coreoId);
  
  stopAllShows();
  
  // NO MUSIC PLAYBACK!
  
  // Load choreography (will loop forever)
  if (coreoId == 1) {
    currentShow = coreoShow1;
    currentShowSteps = coreoShow1StepCount;
    patternDuration = coreoShow1Duration;
  } else if (coreoId == 2) {
    currentShow = coreoShow2;
    currentShowSteps = coreoShow2StepCount;
    patternDuration = coreoShow2Duration;
  }
  
  // Start playback with LOOPING enabled
  isPlayingShow = true;
  isLoopingShow = true;
  showStartTime = millis();
  currentStepIndex = 0;
  currentLoopCount = 0;
  
  digitalWrite(LED_PLAYING, HIGH);
  
  char status[50];
  sprintf(status, "Coreo %d Playing...", coreoId);
  updateNextionText("t0", status);
  
  Serial.printf("Pattern: %d steps, %lu ms (loops forever)\n", 
                currentShowSteps, patternDuration);
}

// ===== STOP ALL SHOWS =====
void stopAllShows() {
  Serial.println("⏹️ Stopping all shows");
  
  // Stop music
  dfPlayer.pause();
  
  // Stop choreography
  isPlayingShow = false;
  isLoopingShow = false;
  
  // Turn off all DMX channels
  for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
    channels[i].active = false;
    channels[i].r = 0;
    channels[i].g = 0;
    channels[i].b = 0;
    channels[i].speed = 0;
  }
  updateDMX();
  
  digitalWrite(LED_PLAYING, LOW);
  updateNextionText("t0", "Stopped");
}

// ===== UPDATE CHOREOGRAPHY (with Pattern Loop support) =====
void updateChoreography() {
  if (!isPlayingShow) return;
  
  unsigned long elapsed = millis() - showStartTime;
  
  // Check if pattern should loop
  if (isLoopingShow && elapsed >= patternDuration) {
    // Loop pattern: reset to start
    showStartTime = millis();
    currentStepIndex = 0;
    currentLoopCount++;
    
    Serial.printf("🔁 Pattern loop #%d\n", currentLoopCount);
    
    // Clear all channels before restarting
    for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
      channels[i].active = false;
      channels[i].r = 0;
      channels[i].g = 0;
      channels[i].b = 0;
      channels[i].speed = 0;
    }
    
    elapsed = 0;
  }
  
  // Check if show completed (non-looping shows)
  if (!isLoopingShow && currentStepIndex >= currentShowSteps) {
    isPlayingShow = false;
    digitalWrite(LED_PLAYING, LOW);
    updateNextionText("t0", "Show Completed");
    Serial.println("✅ Show completed");
    return;
  }
  
  // Load step from PROGMEM
  ShowStep step;
  memcpy_P(&step, &currentShow[currentStepIndex], sizeof(ShowStep));
  
  if (elapsed >= step.timestamp) {
    // Execute step
    if (step.channel >= 1 && step.channel <= TOTAL_DMX_CHANNELS) {
      if (step.type == 1) {
        // LED
        channels[step.channel].r = step.r;
        channels[step.channel].g = step.g;
        channels[step.channel].b = step.b;
        channels[step.channel].active = true;
        channels[step.channel].isLamp = true;
      } else if (step.type == 2) {
        // Pump
        channels[step.channel].speed = step.speed;
        channels[step.channel].active = (step.speed > 0);
        channels[step.channel].isLamp = false;
      } else if (step.type == 0) {
        // Off
        channels[step.channel].active = false;
        channels[step.channel].r = 0;
        channels[step.channel].g = 0;
        channels[step.channel].b = 0;
        channels[step.channel].speed = 0;
      }
    }
    
    currentStepIndex++;
    
    // Reset index if reached end (for looping)
    if (currentStepIndex >= currentShowSteps && isLoopingShow) {
      currentStepIndex = 0;
    }
  }
}

// ===== UPDATE DMX OUTPUT =====
void updateDMX() {
  for (int i = 1; i <= 512; i++) {
    dmxData[i] = 0;
  }
  
  for (int i = 1; i <= TOTAL_DMX_CHANNELS; i++) {
    if (channels[i].active) {
      if (channels[i].isLamp) {
        // RGB lamp (3 DMX channels)
        int dmxBase = (i - 1) * 3;
        dmxData[dmxBase + 1] = channels[i].r;
        dmxData[dmxBase + 2] = channels[i].g;
        dmxData[dmxBase + 3] = channels[i].b;
      } else {
        // Pump (1 DMX channel)
        dmxData[i] = channels[i].speed;
      }
    }
  }
  
  dmx_write(dmxPort, dmxData, 513);
  dmx_send(dmxPort, 513);
  dmx_wait_sent(dmxPort, DMX_TIMEOUT_TICK);
}

// ===== NEXTION HELPER FUNCTIONS =====
void sendNextionCommand() {
  NextionSerial.write(0xFF);
  NextionSerial.write(0xFF);
  NextionSerial.write(0xFF);
}

void updateNextionText(const char* objectId, const char* text) {
  NextionSerial.print(objectId);
  NextionSerial.print(".txt=\"");
  NextionSerial.print(text);
  NextionSerial.print("\"");
  sendNextionCommand();
}
