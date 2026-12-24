# Setup Sunlite Suite - Broadcast Mode (Tanpa IP Artnet)

## Keuntungan Broadcast Mode:
- ✅ Tidak perlu tau IP Artnet
- ✅ Setup super cepat
- ✅ Artnet otomatis terima data
- ✅ Cocok untuk direct connection atau router

---

## LANGKAH SETUP:

### 1. Setup Art-Net Output

**Menu → Setup → DMX Input/Output Settings**

Atau

**Menu → Setup → Art-Net/sACN Settings**

---

### 2. Konfigurasi Art-Net

Centang:
- ✓ **Enable Art-Net Output**

Set:
- **Mode**: **BROADCAST** (PENTING!)
- **Protocol**: Art-Net (bukan sACN)

**Universe Mapping:**
```
Sunlite Universe 1  →  Art-Net Universe 0
```

Click **OK**

---

### 3. Patch 9 Decoders (270 Channel)

**Menu → Patch → Easy View**

**Decoder 1:**
- Click **Add Fixture**
- Manufacturer: **Generic**
- Fixture: **Generic Dimmer** atau **30 Channel**
- **DMX Address**: **1**
- **Universe**: **1**
- **Quantity**: **1**
- Click **OK**

**Decoder 2:**
- **DMX Address**: **31**
- **Universe**: **1**

**Decoder 3:**
- **DMX Address**: **61**
- **Universe**: **1**

**Decoder 4:**
- **DMX Address**: **91**
- **Universe**: **1**

**Decoder 5:**
- **DMX Address**: **121**
- **Universe**: **1**

**Decoder 6:**
- **DMX Address**: **151**
- **Universe**: **1**

**Decoder 7:**
- **DMX Address**: **181**
- **Universe**: **1**

**Decoder 8:**
- **DMX Address**: **211**
- **Universe**: **1**

**Decoder 9:**
- **DMX Address**: **241**
- **Universe**: **1**

---

### 4. Test Output

**Di Easy View:**
- Geser **slider Channel 1** (Decoder 1, CH1)
- Cek pompa/LED decoder 1 nyala

- Geser **slider Channel 31** (Decoder 2, CH1)
- Cek pompa/LED decoder 2 nyala

... test semua decoder

---

## TROUBLESHOOTING:

### Decoder Tidak Respond:

**1. Cek Koneksi Fisik:**
- Kabel Ethernet laptop → Artnet: terpasang?
- LED port Ethernet Artnet: nyala?
- Kabel DMX Artnet → Decoder 1: terpasang?
- Kabel DMX daisy chain antar decoder: terpasang?

**2. Cek IP Laptop:**
- Laptop harus punya IP di range yang sama dengan Artnet
- Kalau Artnet 2.0.0.1, laptop harus 2.0.0.x
- Set manual: `netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0`

**3. Cek Decoder Mode:**
- DIP switch FUN di decoder: **OFF** (DMX mode, bukan test mode)
- Kalau ON, decoder main sendiri (stand-alone mode)

**4. Cek DMX Address Decoder:**
- Decoder 1: address 1
- Decoder 2: address 31
- Decoder 3: address 61
- ... dst

Setiap decoder harus di-set DMX address yang berbeda!

**5. Cek DMX Terminator:**
- Di decoder terakhir (Decoder 9), pasang resistor 120 ohm antara DMX+ dan DMX-
- Atau aktifkan terminator internal kalau ada

---

## ALTERNATIVE - UNICAST MODE (Kalau Tau IP):

Kalau kamu tau IP Artnet (misal 2.0.0.1):

**Setup:**
- **Mode**: **Unicast**
- **Target IP**: **2.0.0.1**
- Universe: Sunlite 1 → Art-Net 0

**Keuntungan Unicast:**
- Lebih efisien (data langsung ke Artnet spesifik)
- Tidak broadcast ke semua device

**Kekurangan:**
- Harus tau IP Artnet dulu

---

## QUICK REFERENCE:

| Decoder | DMX Address | Channels |
|---------|-------------|----------|
| Decoder 1 | 1 | 1-30 |
| Decoder 2 | 31 | 31-60 |
| Decoder 3 | 61 | 61-90 |
| Decoder 4 | 91 | 91-120 |
| Decoder 5 | 121 | 121-150 |
| Decoder 6 | 151 | 151-180 |
| Decoder 7 | 181 | 181-210 |
| Decoder 8 | 211 | 211-240 |
| Decoder 9 | 241 | 241-270 |

---

## NEXT: Buat Choreography

Setelah test sukses (decoder respond):

1. **Buat Scene** untuk setiap show
2. **Set timing** dan pattern
3. **Save** scene
4. **Play** show!

Happy choreographing! 🎭🎉
