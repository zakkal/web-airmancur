# Testing Guide - 60 Channel DMX System

## Upload ke ESP32

1. **Buka Arduino IDE**
2. **File → Open** → `esp32_dmx_60channel.ino`
3. **Tools → Board** → ESP32 Dev Module
4. **Tools → Port** → Pilih COM port ESP32
5. **Upload** (Ctrl+U)

---

## Testing dari Laravel

### 1. Test Decoder 1, Channel 10 (RGB Lamp)

```bash
# Set channel 10 decoder 1 ke warna MERAH
curl -X POST http://192.168.43.161/api/channel/color \
  -H "Content-Type: application/json" \
  -d '{"decoder":1,"channel":10,"r":255,"g":0,"b":0}'
```

**Expected DMX Output:**
- Channel 10 → DMX address 28,29,30
- DMX 28 = 255 (Red)
- DMX 29 = 0 (Green)
- DMX 30 = 0 (Blue)

---

### 2. Test Decoder 2, Channel 5 (RGB Lamp)

```bash
# Set channel 5 decoder 2 ke warna BIRU
curl -X POST http://192.168.43.161/api/channel/color \
  -H "Content-Type: application/json" \
  -d '{"decoder":2,"channel":5,"r":0,"g":0,"b":255}'
```

**Expected:**
- Absolute Channel = 31 + 5 - 1 = **35**
- DMX address = (35-1) × 3 + 1 = **103, 104, 105**

---

### 3. Test Decoder 1, Channel 15 (Pump)

```bash
# Set pump channel 15 decoder 1 speed 200
curl -X POST http://192.168.43.161/api/pump/control \
  -H "Content-Type: application/json" \
  -d '{"decoder":1,"channel":15,"speed":200}'
```

**Expected:**
- Absolute Channel = **15**
- DMX address = **15** (single DMX for pump)
- DMX 15 = 200

---

### 4. Test Decoder 2, Channel 20 (Pump)

```bash
# Set pump channel 20 decoder 2 speed 150
curl -X POST http://192.168.43.161/api/pump/control \
  -H "Content-Type: application/json" \
  -d '{"decoder":2,"channel":20,"speed":150}'
```

**Expected:**
- Absolute Channel = 30 + 20 = **50**
- DMX address = **50**
- DMX 50 = 150

---

### 5. Turn Off Specific Channel

```bash
# Turn off decoder 1 channel 10
curl -X POST http://192.168.43.161/api/channel/off \
  -H "Content-Type: application/json" \
  -d '{"decoder":1,"channel":10}'
```

---

### 6. Turn Off All Channels

```bash
curl -X POST http://192.168.43.161/api/all/off
```

---

### 7. Check Status

```bash
curl http://192.168.43.161/api/status
```

**Response:**
```json
{
  "ip": "192.168.43.161",
  "rssi": -45,
  "total_channels": 60,
  "decoders": 2,
  "channels_per_decoder": 30,
  "active_channels": 3,
  "effect_running": false,
  "current_effect": 0
}
```

---

### 8. Debug DMX Values

```bash
curl http://192.168.43.161/api/dmx-debug
```

**Response:**
```json
{
  "channels": [
    {"ch":1,"active":false,"lamp":true,"rgb":[0,0,0]},
    {"ch":2,"active":false,"lamp":true,"rgb":[0,0,0]},
    ...
    {"ch":10,"active":true,"lamp":true,"rgb":[255,0,0]},
    {"ch":15,"active":true,"lamp":false,"speed":200},
    ...
  ]
}
```

---

## Testing dari Effect Tester (Laravel)

1. Buka **Effect Tester** page
2. **Select Decoder**: Pilih 1 atau 2
3. **Select Channel**: 1-30
4. **Set RGB color** atau **Set Pump Speed**
5. Klik **Apply** atau **Test Effect**

---

## Serial Monitor Output

```
╔═══════════════════════════════════════╗
║  ESP32 DMX Controller - 2 Decoders   ║
║  60 Channels Total (30+30)           ║
║  Smart Detection: Lamp/Pump          ║
╚═══════════════════════════════════════╝

[OK] 60 Channels initialized: OFF
[OK] DMX Ready (TX:16, RX:17)
[OK] DMX initialized
[WiFi] Connecting to zakkal... Connected!
[WiFi] IP: 192.168.43.161

╔═══════════════════════════════════════╗
║  READY!                              ║
║  API: http://192.168.43.161          ║
╚═══════════════════════════════════════╝

✓ CH10 (D1-C10) RGB(255,0,0) [LAMP]
✓ CH15 (D1-C15) Speed=200 [PUMP]
✓ CH35 (D2-C5) RGB(0,0,255) [LAMP]
✓ CH50 (D2-C20) Speed=150 [PUMP]
```

---

## Channel Mapping Cheat Sheet

### Decoder 1 (Channels 1-30)
```
Channel 1  → Absolute 1  → DMX 1,2,3 (lamp) or DMX 1 (pump)
Channel 2  → Absolute 2  → DMX 4,5,6 (lamp) or DMX 2 (pump)
Channel 10 → Absolute 10 → DMX 28,29,30 (lamp) or DMX 10 (pump)
Channel 30 → Absolute 30 → DMX 88,89,90 (lamp) or DMX 30 (pump)
```

### Decoder 2 (Channels 1-30)
```
Channel 1  → Absolute 31 → DMX 91,92,93 (lamp) or DMX 31 (pump)
Channel 2  → Absolute 32 → DMX 94,95,96 (lamp) or DMX 32 (pump)
Channel 10 → Absolute 40 → DMX 118,119,120 (lamp) or DMX 40 (pump)
Channel 30 → Absolute 60 → DMX 178,179,180 (lamp) or DMX 60 (pump)
```

---

## Physical Wiring

```
ESP32 (DMX TX+/-)
     ↓
Decoder 1 (DMX IN+/-)
  ├─ Channel 1-30 (30 outputs)
  └─ DMX OUT+/- (passthrough)
           ↓
      Decoder 2 (DMX IN+/-)
        └─ Channel 1-30 (30 outputs)
```

---

## Troubleshooting

### Issue: Decoder 2 tidak menyala
**Fix**: Pastikan DMX OUT dari Decoder 1 terhubung ke DMX IN Decoder 2

### Issue: Pump mode tidak jalan
**Fix**: Cek apakah `isLamp` flag sudah false (pakai `/api/dmx-debug`)

### Issue: Warna tidak sesuai
**Fix**: Test dengan `/api/dmx-debug` untuk cek DMX address yang dikirim

### Issue: Channel tidak mati
**Fix**: Pastikan pakai `/api/channel/off` dengan decoder + channel yang benar

---

## Database Setup

Pastikan di database Laravel sudah ada:

```sql
-- Decoder 1
INSERT INTO decoders (id, name, dmx_start_address) 
VALUES (1, 'Decoder 1', 1);

-- Decoder 2
INSERT INTO decoders (id, name, dmx_start_address) 
VALUES (2, 'Decoder 2', 31);

-- Channels untuk Decoder 1 (1-30)
INSERT INTO decoder_channels (decoder_id, channel_number, name, type) 
VALUES 
  (1, 1, 'Light 1', 'light'),
  (1, 2, 'Light 2', 'light'),
  (1, 10, 'Pump 1', 'pump'),
  (1, 15, 'Pump 2', 'pump'),
  -- ... dst sampai 30

-- Channels untuk Decoder 2 (1-30)
INSERT INTO decoder_channels (decoder_id, channel_number, name, type) 
VALUES 
  (2, 1, 'Light A', 'light'),
  (2, 2, 'Light B', 'light'),
  (2, 10, 'Pump A', 'pump'),
  (2, 20, 'Pump B', 'pump'),
  -- ... dst sampai 30
```

---

## Success Criteria

✅ Decoder 1 Channel 1-30 bisa dikontrol  
✅ Decoder 2 Channel 1-30 bisa dikontrol  
✅ RGB lamp mode (3 DMX) bekerja  
✅ Pump mode (1 DMX) bekerja  
✅ Smart detection otomatis detect lamp vs pump  
✅ Laravel bisa kontrol semua 60 channel  
✅ Effect Tester support multi decoder  

---

Selamat testing! 🚀
