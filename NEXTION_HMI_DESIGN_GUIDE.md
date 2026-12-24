# 🖥️ NEXTION HMI DESIGN GUIDE - Fountain Controller

## 📌 Display Specification
- **Model:** Nextion Enhanced 3.5" (NX4832K035)
- **Resolution:** 480×320 pixels
- **Touchscreen:** Capacitive or Resistive
- **Communication:** UART (9600 baud)
- **Power:** 5V DC, 500mA

---

## 🎨 UI Layout (Page 0 - Main Control)

```
┌──────────────────────────────────────────────────────┐
│                 480 × 320 pixels                     │
│                                                      │
│  ┌──────────────────────────────────────────────┐   │
│  │          FOUNTAIN CONTROLLER                 │   │  ← Title (60px height)
│  │              System Ready                    │   │  ← Status text (t0)
│  └──────────────────────────────────────────────┘   │
│                                                      │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │  ← Row 1 (Music Shows)
│  │   MUSIC 1   │  │   MUSIC 2   │  │   MUSIC 3   │ │  
│  │   ROMANTIC  │  │  ENERGETIC  │  │  CLASSICAL  │ │  
│  │   🎵 19min  │  │   🎵 19min  │  │   🎵 19min  │ │  
│  └─────────────┘  └─────────────┘  └─────────────┘ │  
│       (b0)             (b1)              (b2)       │
│                                                      │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐ │  ← Row 2 (Mix)
│  │   MUSIC 4   │  │   COREO 1   │  │   COREO 2   │ │  
│  │    PARTY    │  │     WAVE    │  │    CHASE    │ │  
│  │   🎵 19min  │  │   💧 Loop   │  │   💧 Loop   │ │  
│  └─────────────┘  └─────────────┘  └─────────────┘ │  
│       (b3)             (b4)              (b5)       │
│                                                      │
│                   ┌─────────────┐                   │  ← Row 3 (Stop)
│                   │  ⏹️  STOP   │                   │  
│                   │   ALL OFF   │                   │  
│                   └─────────────┘                   │  
│                        (b6)                         │
│                                                      │
└──────────────────────────────────────────────────────┘
```

---

## 🔧 Component Details

### **1. Status Text (t0)**
```
Object: Text
Name: t0
X: 10
Y: 10
W: 460
H: 50
Font: Size 24, Center Aligned
Color: White on Dark Blue (#001F3F)
Text: "System Ready"
```

### **2. Button Layout Specifications**

**Common Button Properties:**
- Width: 140px
- Height: 90px
- Font: Size 20, Bold
- Corner Radius: 10px
- Touch: Release Event

**Row 1 - Music Shows (Y=70)**

**Button b0 (Music 1 - Romantic):**
```
Name: b0
X: 20, Y: 70
W: 140, H: 90
Text: "MUSIC 1\nROMANTIC\n🎵 19min"
Color: Pink (#FF69B4)
Press Color: Dark Pink (#C71585)
Touch Release Event: prints "music1",0
```

**Button b1 (Music 2 - Energetic):**
```
Name: b1
X: 170, Y: 70
W: 140, H: 90
Text: "MUSIC 2\nENERGETIC\n🎵 19min"
Color: Red (#FF4136)
Press Color: Dark Red (#CC0000)
Touch Release Event: prints "music2",0
```

**Button b2 (Music 3 - Classical):**
```
Name: b2
X: 320, Y: 70
W: 140, H: 90
Text: "MUSIC 3\nCLASSICAL\n🎵 19min"
Color: Blue (#0074D9)
Press Color: Dark Blue (#001F3F)
Touch Release Event: prints "music3",0
```

**Row 2 - Mixed Shows (Y=170)**

**Button b3 (Music 4 - Party):**
```
Name: b3
X: 20, Y: 170
W: 140, H: 90
Text: "MUSIC 4\nPARTY\n🎵 19min"
Color: Rainbow/Multi (#FFD700)
Press Color: Orange (#FF851B)
Touch Release Event: prints "music4",0
```

**Button b4 (Choreography 1 - Wave):**
```
Name: b4
X: 170, Y: 170
W: 140, H: 90
Text: "COREO 1\nWAVE\n💧 Loop"
Color: Yellow (#FFDC00)
Press Color: Dark Yellow (#B8860B)
Touch Release Event: prints "coreo1",0
```

**Button b5 (Choreography 2 - Chase):**
```
Name: b5
X: 320, Y: 170
W: 140, H: 90
Text: "COREO 2\nCHASE\n💧 Loop"
Color: Cyan (#7FDBFF)
Press Color: Dark Cyan (#008B8B)
Touch Release Event: prints "coreo2",0
```

**Row 3 - Stop Button (Y=270)**

**Button b6 (Stop All):**
```
Name: b6
X: 170, Y: 270
W: 140, H: 40
Text: "⏹️ STOP\nALL OFF"
Color: Dark Gray (#111111)
Press Color: Red (#FF4136)
Touch Release Event: prints "stop",0
```

---

## 📡 UART Communication Protocol

### **ESP32 → Nextion (Commands)**

**Update Status Text:**
```
t0.txt="System Ready"ÿÿÿ
t0.txt="Music 1 Playing..."ÿÿÿ
t0.txt="Stopped"ÿÿÿ
```
(ÿÿÿ = 3× 0xFF byte terminator)

### **Nextion → ESP32 (Button Events)**

When button is pressed, Nextion sends:
```
music1    (from b0)
music2    (from b1)
music3    (from b2)
music4    (from b3)
coreo1    (from b4)
coreo2    (from b5)
stop      (from b6)
```
(No terminator, just ASCII string)

---

## 🛠️ How to Create in Nextion Editor

### **Step 1: Create New Project**
1. Open **Nextion Editor**
2. File → New → Select **NX4832K035** (3.5" Enhanced)
3. Set orientation: **Landscape**

### **Step 2: Design Page 0**
1. Add **Text** component (t0):
   - Drag "Text" from left panel
   - Set properties as specified above
   - txt: "System Ready"

2. Add **Button** components (b0-b6):
   - Drag "Button" from left panel
   - Position using X/Y coordinates above
   - Set text, colors, and fonts
   - **IMPORTANT:** Set Touch Release Event:
     - Select button → Event tab
     - Touch Release Event: `printh 6D 75 73 69 63 31` (hex for "music1")
     - OR easier: Use **Nextion Instruction** panel:
       - Enter: `prints "music1",0`

### **Step 3: Configure Button Events**

For each button, add this in **Touch Release Event**:
- b0: `prints "music1",0`
- b1: `prints "music2",0`
- b2: `prints "music3",0`
- b3: `prints "music4",0`
- b4: `prints "coreo1",0`
- b5: `prints "coreo2",0`
- b6: `prints "stop",0`

### **Step 4: Compile and Upload**

1. Click **Compile** (green button)
2. Save `.tft` file to MicroSD card (FAT32)
3. Insert SD card into Nextion display
4. Power on Nextion → auto-update from SD card
5. When done, remove SD card

---

## 🎨 Color Scheme (Professional Look)

| Button | Background | Text Color | Description |
|--------|-----------|-----------|-------------|
| Music 1 | #FF69B4 (Pink) | White | Romantic theme |
| Music 2 | #FF4136 (Red) | White | Energetic theme |
| Music 3 | #0074D9 (Blue) | White | Classical theme |
| Music 4 | #FFD700 (Gold) | Black | Party theme |
| Coreo 1 | #FFDC00 (Yellow) | Black | Wave pattern |
| Coreo 2 | #7FDBFF (Cyan) | Black | Chase pattern |
| Stop | #111111 (Dark) | White | Emergency stop |

---

## 🔌 Wiring to ESP32

```
Nextion Display → ESP32
┌─────────────────────────┐
│  +5V  → ESP32 VIN (5V)  │
│  GND  → ESP32 GND       │
│  TX   → GPIO 27 (RX)    │  ⚠️ CROSSED!
│  RX   → GPIO 26 (TX)    │  ⚠️ CROSSED!
└─────────────────────────┘

IMPORTANT: TX→RX, RX→TX (crossover connection)
```

---

## 🧪 Testing Commands (via Serial Monitor)

Before connecting to ESP32, test Nextion with USB-TTL adapter:

1. **Test button response:**
   - Touch button → Should see ASCII output on serial

2. **Test text update:**
   - Send: `t0.txt="Test Message"ÿÿÿ`
   - Should see text change on display

3. **Test button color:**
   - Send: `b0.bco=63488ÿÿÿ` (change to red)

---

## 📦 Pre-made HMI File

If you don't want to design from scratch:

1. **Download pre-made HMI:**
   - File: `fountain_controller.HMI` (in project folder)
   - Open in Nextion Editor
   - Compile to `.tft`

2. **Quick Upload:**
   - Copy `fountain_controller.tft` to SD card (FAT32)
   - Insert into Nextion
   - Power on → auto-update

---

## 🎯 Advanced Features (Optional)

### **1. Progress Bar for Song**
Add a progress bar that shows music duration:
```
Object: Progress Bar (j0)
X: 10, Y: 55, W: 460, H: 10
Max Value: 1140 (19 min × 60 sec)
Color: Green
```

ESP32 code to update:
```cpp
int elapsedSeconds = (millis() - showStartTime) / 1000;
char cmd[30];
sprintf(cmd, "j0.val=%d", elapsedSeconds);
NextionSerial.print(cmd);
sendNextionCommand();
```

### **2. Volume Control Slider**
Add a slider for volume:
```
Object: Slider (h0)
X: 10, Y: 290, W: 150, H: 20
Min: 0, Max: 30
Touch Release Event: prints "vol=",h0.val,0
```

ESP32 code to handle:
```cpp
if (cmd.startsWith("vol=")) {
  int vol = cmd.substring(4).toInt();
  dfPlayer.volume(vol);
}
```

### **3. WiFi Status Icon**
Add an icon to show if WiFi connected (for future upgrade):
```
Object: Picture (p0)
X: 450, Y: 10
W: 20, H: 20
Picture: wifi_icon.png
```

---

## 📸 Screenshots Reference

Search Google Images for inspiration:
- "Nextion HMI button design"
- "Nextion music player interface"
- "Nextion fountain control"

---

## ✅ Checklist

```
☐ Nextion Editor installed
☐ Project created (NX4832K035)
☐ Page 0 designed with 7 buttons + 1 text
☐ Button events configured (prints "musicX",0)
☐ Colors and fonts set
☐ Compiled to .tft file
☐ SD card formatted (FAT32)
☐ .tft file copied to SD card
☐ Nextion updated from SD card
☐ Wiring connected to ESP32 (TX→RX, RX→TX)
☐ ESP32 code uploaded
☐ Tested each button
```

---

**Created by:** Kiro AI  
**Date:** November 23, 2026  
**Version:** 1.0.0
