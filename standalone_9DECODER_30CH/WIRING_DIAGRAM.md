# 🔌 WIRING DIAGRAM - ESP32 + MAX3485 + Decoder 30CH

## 📐 COMPLETE WIRING

```
┌─────────────────┐
│     ESP32       │
│  (D0WD-V3)      │
│                 │
│  GPIO 16 (TX)───┼────┐
│  GPIO 17 (RX)───┼───┐│
│  5V ────────────┼──┐││
│  GND ───────────┼─┐│││
└─────────────────┘ ││││
                    ││││
                 ┌──┴┴┴┴──────────┐
                 │   MAX3485      │
                 │  (RS485 TTL)   │
                 │                │
                 │  DI  ←─────────┼── GPIO 16 (TX)
                 │  DE  ←─────────┼── GPIO 16 (TX) *same!
                 │  RE  ←─────────┼── GND
                 │  RO  ←─────────┼── GPIO 17 (RX)
                 │  VCC ←─────────┼── 5V **IMPORTANT!
                 │  GND ←─────────┼── GND
                 │                │
                 │  A (DMX+) ─────┼─── Blue wire ───┐
                 │  B (DMX-) ─────┼─── White wire ──┤
                 └────────────────┘                 │
                                                    │
                                      ┌─────────────┴────────────┐
                                      │  DMX Cable (3-pin XLR)   │
                                      │                          │
                                      │  Pin 1: GND (black)      │
                                      │  Pin 2: DMX- (white)     │
                                      │  Pin 3: DMX+ (blue)      │
                                      └─────────────┬────────────┘
                                                    │
                                      ┌─────────────┴────────────┐
                                      │   DECODER 1              │
                                      │   30 Channel             │
                                      │                          │
                                      │   XLR IN:                │
                                      │   Pin 1: GND             │
                                      │   Pin 2: DMX-            │
                                      │   Pin 3: DMX+            │
                                      │                          │
                                      │   DIP Switch: 000000001  │
                                      │   (DMX Address 1)        │
                                      │                          │
                                      │   XLR OUT ───────────────┼─► To Decoder 2
                                      └──────────────────────────┘
```

---

## 🔴 CRITICAL CONNECTIONS

### 1. MAX3485 VCC = 5V (NOT 3.3V!)

```
ESP32 5V pin  ───────►  MAX3485 VCC

⚠️ WARNING: Kalau pakai 3.3V, signal lemah! DMX gak akan work!
```

### 2. DE and DI = Same Pin (GPIO 16)

```
ESP32 GPIO 16 ───┬───►  MAX3485 DI
                 └───►  MAX3485 DE

⚠️ DE (Drive Enable) HARUS connect ke GPIO 16 juga!
```

### 3. RE to GND (Always Transmit Mode)

```
ESP32 GND  ───────►  MAX3485 RE

⚠️ RE = Receive Enable. Set to GND = Always transmit (we don't receive)
```

---

## 📸 PIN MAPPING

### ESP32 Pins
```
         ┌─────────┐
    EN ──┤1      36├── VP
   VP3 ──┤2      39├── VN
   VP6 ──┤3      34├── 34
   VP7 ──┤4      35├── 35
   VP5 ──┤5      32├── 32
    P2 ──┤6 LED  33├── 33
   TX0 ──┤7      25├── 25 (DF TX)
   RX0 ──┤8      26├── 26 (DF RX)
   VP9 ──┤9      27├── 27
  VP10 ──┤10     14├── 14
  VP11 ──┤11     12├── 12
   P13 ──┤12     13├── 13
    SD ──┤13      9├── SD2
    SC ──┤14     10├── SD3
    P15 ──┤15      8├── SD1
    P16 ──┤16 TX  11├── CMD
    P17 ──┤17 RX  5V├── 5V ───► MAX3485 VCC
     5V ──┤18     GND├── GND ───► MAX3485 GND
         └─────────┘
         
TX = GPIO 16 ───► MAX3485 DI + DE
RX = GPIO 17 ───► MAX3485 RO
```

### MAX3485 Pinout (Top View)
```
     ┌───────┐
VCC ─┤1    8├─ A (DMX+) ───► Blue wire
 RO ─┤2    7├─ B (DMX-) ───► White wire  
 RE ─┤3    6├─ DE
 DE ─┤4    5├─ GND
     └───────┘

Connection:
1 (VCC) ← 5V from ESP32
2 (RO)  ← GPIO 17
3 (RE)  ← GND
4 (DE)  ← GPIO 16
5 (GND) ← GND from ESP32
6 (DE)  ← (internal, same as pin 4)
7 (B)   ← DMX- cable (white)
8 (A)   ← DMX+ cable (blue)
```

---

## 🧪 CONNECTION TEST

### Step 1: Check Power

**Multimeter Test**:
1. Set multimeter to DC voltage
2. Probe MAX3485 VCC and GND
3. Should read: **~5V**

❌ If 0V: No power, check wiring  
❌ If 3.3V: Wrong! Change to 5V pin  
✅ If 5V: Good!

### Step 2: Check DMX Signal

**Multimeter Test**:
1. Upload test firmware
2. Set multimeter to DC voltage
3. Probe between A and B pins on MAX3485
4. Should read: **~2-5V DC** (fluctuating)

❌ If 0V: No DMX signal, check GPIO 16/17  
✅ If 2-5V: DMX signal OK!

### Step 3: Check Decoder

**Visual Test**:
1. Decoder power ON (check LED)
2. DIP switch set to address 1
3. Upload test firmware
4. Wait 5 seconds
5. **All 30 channels should turn ON**

❌ If OFF: Check DMX cable  
✅ If ON: Success! Hardware OK!

---

## 📋 WIRING CHECKLIST

Print this and check satu per satu:

### MAX3485 to ESP32:
- [ ] VCC → ESP32 **5V** (not 3.3V!)
- [ ] GND → ESP32 GND
- [ ] DI → ESP32 GPIO 16
- [ ] DE → ESP32 GPIO 16 (same as DI!)
- [ ] RE → ESP32 GND
- [ ] RO → ESP32 GPIO 17

### MAX3485 to DMX Cable:
- [ ] A → Blue wire (DMX+)
- [ ] B → White wire (DMX-)
- [ ] (Optional) GND → Black wire (ground)

### DMX Cable to Decoder:
- [ ] Pin 3 (DMX+) → Blue wire
- [ ] Pin 2 (DMX-) → White wire
- [ ] Pin 1 (GND) → Black wire

### Decoder Setup:
- [ ] Power supply connected (5V or 12V depending on decoder)
- [ ] Power LED on decoder is lit
- [ ] DIP switch set to DMX address 1 (binary: 000000001)
- [ ] XLR cable firmly plugged in

### ESP32 Setup:
- [ ] Firmware uploaded (test_dmx_30ch_simple.ino)
- [ ] Serial Monitor open (115200 baud)
- [ ] Shows: "✅ INITIALIZATION COMPLETE!"
- [ ] Shows: "📡 Sending DMX..."

---

## 🎯 QUICK TEST PROCEDURE

1. **Power OFF** all devices
2. **Wire** according to diagram above
3. **Check** wiring twice (especially VCC = 5V!)
4. **Set** decoder DIP switch (DMX address 1)
5. **Power ON** decoder first (check LED)
6. **Connect** ESP32 to PC (USB)
7. **Upload** test firmware: `test_dmx_30ch_simple.ino`
8. **Open** Serial Monitor (115200 baud)
9. **Wait** 5 seconds
10. **Check** decoder: All 30 channels should be ON!

---

## 🔧 COMMON WIRING MISTAKES

| Mistake | Symptom | Fix |
|---------|---------|-----|
| VCC to 3.3V | Decoder tidak nyala | Change to 5V |
| DE not connected | No DMX signal | Connect DE to GPIO 16 |
| RE floating | Random behavior | Connect RE to GND |
| A/B reversed | Decoder tidak nyala | Swap A and B |
| Wrong GPIO | DMX driver fails | Use GPIO 16/17 |
| No decoder power | Decoder LED OFF | Check decoder PSU |

---

## 📞 STILL NOT WORKING?

**Try these**:
1. Use different MAX3485 module (might be faulty)
2. Use different DMX cable (might be broken)
3. Test with different decoder (might be bad address)
4. Check ESP32 with multimeter (5V output OK?)
5. Try shorter cable (<1 meter for test)

**Upload test firmware dan kasih tau hasilnya!** 🔍
