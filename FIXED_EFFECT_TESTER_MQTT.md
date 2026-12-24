# ✅ EFFECT TESTER - FIXED TO USE MQTT

## 🔧 WHAT WAS FIXED

**PROBLEM:**
- Effect Tester masih pake HTTP (`Http::timeout()->post()`)
- Error: `Failed to connect to ESP32: cURL error 28: Connection timed out after 10014 milliseconds`
- Web interface nyoba connect ke `http://192.168.1.3` yang tidak exist

**SOLUTION:**
✅ Changed `EffectTester.php` to use `Esp32Service` (MQTT)
✅ Removed HTTP dependency (`use Illuminate\Support\Facades\Http`)
✅ Added `Esp32Service` injection
✅ Replaced `Http::post()` with `$this->esp32Service->playEffect()`
✅ Added `playEffect()` method to `Esp32Service.php`

---

## 📝 FILES MODIFIED

### 1. `app\Livewire\EffectTester.php`
**BEFORE:**
```php
use Illuminate\Support\Facades\Http;

public function playEffect() {
    Http::timeout($timeout)->post("http://{$this->esp32Ip}/api/effect/start", [...]);
}
```

**AFTER:**
```php
use App\Services\Esp32Service;

protected $esp32Service;

public function playEffect() {
    $this->esp32Service->playEffect(
        $decoder->id,
        $channel->channel_number,
        $this->effectId,
        $this->effectSpeed,
        $this->effectBrightness
    );
}
```

### 2. `app\Services\Esp32Service.php`
**ADDED:**
```php
/**
 * Play effect with speed and brightness (for Effect Tester)
 */
public function playEffect(int $decoder, int $channel, int $effectId, int $speed = 50, int $brightness = 100): bool
{
    try {
        // Start effect
        $result = $this->mqtt->sendEffectCommand($decoder, $channel, $effectId);
        
        // Set speed
        $this->setEffectSpeed($speed, $decoder, $channel);
        
        // Set brightness for the channel
        $this->setBrightness($brightness, $channel, $decoder);
        
        return $result;
    } catch (\Exception $e) {
        Log::error('ESP32 playEffect error: '.$e->getMessage());
        return false;
    }
}
```

---

## 🚀 HOW TO TEST

### 1️⃣ Restart Laravel Server
```batch
cd "c:\projectwater\projectwater mqtt"
.\RESTART_AND_TEST.bat
```

OR manually:
```batch
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan serve
```

### 2️⃣ Open Effect Tester
```
http://127.0.0.1:8000/effect-tester
```

### 3️⃣ Test Effect
1. Select Decoder (1-7)
2. Select Channel (1-30)
3. Select Effect (Rainbow, Strobe, etc)
4. Adjust Speed slider
5. Adjust Brightness slider
6. Click **"Play Effect"**

### 4️⃣ Monitor MQTT Messages
Open terminal dan run:
```batch
mosquitto_sub -h localhost -t esp32/# -v
```

You should see:
```
esp32/cmd/d1/effect {"channel":1,"effect":1,"speed":50,"brightness":100}
```

### 5️⃣ Check ESP32 Serial Monitor
Should show:
```
[MQTT] Received: esp32/cmd/d1/effect
[Effect] Starting effect 1 on channel 1
[DMX] Sending RGB data to decoder 1...
```

---

## ✅ VERIFICATION CHECKLIST

- [ ] No more "Failed to connect to ESP32" error
- [ ] Effect Tester page loads without cURL timeout
- [ ] Click "Play Effect" sends MQTT message (check with mosquitto_sub)
- [ ] ESP32 receives MQTT command (check Serial Monitor)
- [ ] Lamp/LED lights up with selected effect
- [ ] Speed slider changes effect speed
- [ ] Brightness slider changes brightness
- [ ] "Stop Effect" button works

---

## 🐛 TROUBLESHOOTING

### Still getting connection error?
**Check:**
1. Laravel cache cleared? Run `php artisan config:clear`
2. MQTT broker running? Check `mosquitto_sub -h localhost -t test -m ping`
3. ESP32 connected to MQTT? Check Serial Monitor for "MQTT Connected"

### MQTT message sent but lamp not responding?
**Check:**
1. ESP32 subscribed to correct topic? Should see `esp32/cmd/d{1-7}/#`
2. DMX wiring correct? TX=GPIO16, RX=GPIO17
3. DMX decoder powered on?
4. Channel mapping correct in database?

### Effect plays but wrong color/speed?
**Check:**
1. RGB order in ESP32 sketch (RGB vs BGR vs GRB)
2. DMX channel mapping (3 channels per LED: R, G, B)
3. Speed/brightness values (0-100 range)

---

## 📊 ARCHITECTURE NOW

```
Web Browser (Effect Tester)
    ↓
Laravel (EffectTester.php)
    ↓
Esp32Service.php (MQTT Wrapper)
    ↓
MqttService.php (PhpMqtt Library)
    ↓
MQTT Broker (Mosquitto @ localhost:1883)
    ↓
ESP32 (PubSubClient subscribes to esp32/cmd/d#/#)
    ↓
DMX Output (esp_dmx library → GPIO16 TX)
    ↓
DMX Decoder (1-7, each 30 channels)
    ↓
RGB Lamp/LED
```

**ALL COMMUNICATION = MQTT ✅**
**NO MORE HTTP ❌**

---

## 🎯 NEXT STEPS

✅ Effect Tester migrated to MQTT
✅ Show Decoder Editor has Pump UI
⏳ TODO: Test full show playback with MQTT
⏳ TODO: Test pump control from web
⏳ TODO: Deploy to VPS with Mosquitto broker

**All components ready for testing!** 🚀
