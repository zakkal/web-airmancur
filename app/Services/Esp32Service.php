<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Esp32Service
{
    private string $esp32Ip;

    private int $timeout = 5;

    public function __construct()
    {
        $this->esp32Ip = config('esp32.ip', '192.168.1.100');
        $this->timeout = 1; // 1 second timeout - detect offline faster
    }

    /**
     * Check if ESP32 is online and reachable
     */
    public function isOnline(): bool
    {
        try {
            $response = Http::timeout(1)->get("http://{$this->esp32Ip}/api/status");
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }
    
    /**
     * Quick connection check (alias for isOnline)
     */
    public function checkConnection(): bool
    {
        return $this->isOnline();
    }

    /**
     * Get cached online status
     */
    public function getCachedStatus(): bool
    {
        return Cache::get('esp32_online', false);
    }

    /**
     * Set LED color (RGB) - Updated untuk ESP32 DMX 4 channel
     */
    public function setColor(int $red, int $green, int $blue, int $channel = 1): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/channel/color", [
                'channel' => $channel,
                'r' => $red,  // Arduino expects "r", not "red"
                'g' => $green,  // Arduino expects "g", not "green"
                'b' => $blue,  // Arduino expects "b", not "blue"
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 setColor error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Set LED brightness (0-100)
     */
    public function setBrightness(int $value, int $channel = 1): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/channel/brightness", [
                'channel' => $channel,
                'brightness' => $value,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 setBrightness error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Control pump with decoder and channel (NEW DMX system)
     */
    public function controlPump(int $pumpId, int $speed, ?int $decoder = null, ?int $channel = null): bool
    {
        try {
            $payload = [
                'pump_id' => $pumpId,
                'speed' => $speed,
            ];
            
            // Add decoder and channel if provided (NEW system)
            if ($decoder !== null && $channel !== null) {
                $payload['decoder'] = $decoder;
                $payload['channel'] = $channel;
            }
            
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/pump/control", $payload);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 controlPump error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Get ESP32 status
     */
    public function getStatus(): ?array
    {
        try {
            $response = Http::timeout(1)->get("http://{$this->esp32Ip}/api/status");

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Play a show/animation with keyframes
     */
    public function playShow(array $keyframes): bool
    {
        try {
            // Convert keyframes to ESP32 format
            $steps = [];
            foreach ($keyframes as $keyframe) {
                if ($keyframe['type'] === 'led') {
                    $steps[] = [
                        'type' => 'led',
                        'r' => $keyframe['red'],
                        'g' => $keyframe['green'],
                        'b' => $keyframe['blue'],
                        'duration' => (int) ($keyframe['duration'] * 1000), // Convert to ms
                        'timestamp' => $keyframe['timestamp'],
                    ];
                } elseif ($keyframe['type'] === 'pump') {
                    $steps[] = [
                        'type' => 'pump',
                        'pump_id' => $keyframe['pump_number'],
                        'speed' => $keyframe['speed'],
                        'duration' => (int) ($keyframe['duration'] * 1000),
                        'timestamp' => $keyframe['timestamp'],
                    ];
                }
            }

            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/show/play", [
                'steps' => $steps,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 playShow error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Stop current show/animation
     */
    public function stopShow(): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/show/stop");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 stopShow error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Turn on all channels with default color (blue)
     */
    public function turnOnAll(): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/all/on");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 turnOnAll error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Turn off all (LED + pumps)
     */
    public function turnOffAll(): bool
    {
        try {
            // Turn off LED
            $this->setColor(0, 0, 0);

            // Turn off pump
            $this->pumpOff();

            return true;
        } catch (\Exception $e) {
            Log::error('ESP32 turnOffAll error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Start effect animation with decoder and channel (NEW DMX system)
     *
     * @param  int  $effectId  Effect ID (1-9 or custom_X)
     *                         1 = Rainbow, 2 = Strobe, 3 = Fade, 4 = Chase, 5 = Blink
     *                         6 = Wave, 7 = Fire, 8 = Ocean, 9 = Police
     */
    public function startEffect(int|string $effectId, ?int $decoder = null, ?int $channel = null, ?array $customRgb = null): bool
    {
        try {
            $payload = [
                'effect' => $effectId,
            ];
            
            // Add decoder and channel if provided (NEW system)
            if ($decoder !== null && $channel !== null) {
                $payload['decoder'] = $decoder;
                $payload['channel'] = $channel;
            }
            
            // Add custom RGB if provided (for custom effects)
            if ($customRgb !== null) {
                $payload['rgb_r'] = $customRgb['r'] ?? 0;
                $payload['rgb_g'] = $customRgb['g'] ?? 0;
                $payload['rgb_b'] = $customRgb['b'] ?? 0;
            }
            
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/effect/start", $payload);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 startEffect error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Stop current effect
     */
    public function stopEffect(): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/effect/stop");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 stopEffect error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Set effect speed (1-100)
     */
    public function setEffectSpeed(int $speed): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/effect/speed", [
                'speed' => $speed,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 setEffectSpeed error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Set master brightness (0-100)
     */
    public function setMasterBrightness(int $brightness): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/effect/brightness", [
                'brightness' => $brightness,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 setMasterBrightness error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Turn pump ON
     */
    public function pumpOn(): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/pump/on");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 pumpOn error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Turn pump OFF
     */
    public function pumpOff(): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/pump/off");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 pumpOff error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Toggle pump ON/OFF
     */
    public function pumpToggle(): bool
    {
        try {
            $response = Http::timeout($this->timeout)->post("http://{$this->esp32Ip}/api/pump/toggle");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ESP32 pumpToggle error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Set ESP32 IP address
     */
    public function setIpAddress(string $ip): void
    {
        $this->esp32Ip = $ip;
    }

    /**
     * Get current ESP32 IP address
     */
    public function getIpAddress(): string
    {
        return $this->esp32Ip;
    }
}
