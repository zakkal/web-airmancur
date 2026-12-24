<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class Esp32Service
{
    private MqttService $mqtt;
    private int $timeout = 5;

    public function __construct(MqttService $mqtt)
    {
        $this->mqtt = $mqtt;
        $this->timeout = (int) env('MQTT_TIMEOUT', 5);
    }

    /**
     * Check if MQTT broker is online and reachable
     */
    public function isOnline(): bool
    {
        try {
            return $this->mqtt->isConnected() || $this->mqtt->connect();
        } catch (\Exception $e) {
            Log::error('ESP32 Service: Broker check failed', ['error' => $e->getMessage()]);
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
        return Cache::get('mqtt_broker_online', false);
    }

    /**
     * Set LED color (RGB) - MQTT version for multi-decoder system
     */
    public function setColor(int $red, int $green, int $blue, ?int $decoder = null, ?int $channel = null): bool
    {
        try {
            // Set defaults if not provided
            $decoder = $decoder ?? 1;
            $channel = $channel ?? 1;
            
            return $this->mqtt->sendColorCommand($decoder, $channel, $red, $green, $blue);
        } catch (\Exception $e) {
            Log::error('ESP32 setColor error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Set LED brightness (0-100)
     */
    public function setBrightness(int $value, int $channel = 1, int $decoder = 1): bool
    {
        try {
            return $this->mqtt->sendBrightnessCommand($decoder, $channel, $value);
        } catch (\Exception $e) {
            Log::error('ESP32 setBrightness error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Control pump with decoder and channel (MQTT DMX system)
     */
    public function controlPump(int $pumpId, int $speed, ?int $decoder = null, ?int $channel = null): bool
    {
        try {
            // Set defaults if not provided
            $decoder = $decoder ?? 1;
            $channel = $channel ?? 1;
            
            return $this->mqtt->sendPumpCommand($decoder, $channel, $pumpId, $speed);
        } catch (\Exception $e) {
            Log::error('ESP32 controlPump error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Get ESP32 status (MQTT broker status in this case)
     */
    public function getStatus(): ?array
    {
        try {
            $status = $this->mqtt->getBrokerStatus();
            
            if ($status['online']) {
                Cache::put('mqtt_broker_online', true, 60); // Cache for 1 minute
                return $status;
            }

            return null;
        } catch (\Exception $e) {
            Cache::put('mqtt_broker_online', false, 60);
            return null;
        }
    }

    /**
     * Play a show/animation with keyframes (MQTT version)
     */
    public function playShow(array $keyframes, ?int $decoder = null, ?int $channel = null): bool
    {
        try {
            // Group keyframes by decoder
            $decoderKeyframes = [];
            
            foreach ($keyframes as $keyframe) {
                $decoderId = $keyframe['decoder_id'] ?? $decoder ?? 1;
                
                if (!isset($decoderKeyframes[$decoderId])) {
                    $decoderKeyframes[$decoderId] = [];
                }
                
                $decoderKeyframes[$decoderId][] = $keyframe;
            }
            
            // Send show to each decoder
            foreach ($decoderKeyframes as $decoderId => $frames) {
                $steps = [];
                
                foreach ($frames as $keyframe) {
                    if ($keyframe['type'] === 'led') {
                        $steps[] = [
                            'type' => 'led',
                            'channel' => $keyframe['channel_id'] ?? $channel ?? 1,
                            'r' => $keyframe['red'],
                            'g' => $keyframe['green'],
                            'b' => $keyframe['blue'],
                            'duration' => (int) ($keyframe['duration'] * 1000), // Convert to ms
                            'timestamp' => $keyframe['timestamp'],
                        ];
                    } elseif ($keyframe['type'] === 'pump') {
                        $steps[] = [
                            'type' => 'pump',
                            'channel' => $keyframe['channel_id'] ?? $channel ?? 1,
                            'pump_id' => $keyframe['pump_number'],
                            'speed' => $keyframe['speed'],
                            'duration' => (int) ($keyframe['duration'] * 1000),
                            'timestamp' => $keyframe['timestamp'],
                        ];
                    }
                }
                
                // Publish show to decoder
                $this->mqtt->publishToDecoder($decoderId, 'show', [
                    'steps' => $steps,
                    'timestamp' => now()->timestamp,
                ]);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('ESP32 playShow error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Stop current show/animation
     */
    public function stopShow(?int $decoder = null, ?int $channel = null): bool
    {
        try {
            if ($decoder) {
                // Stop specific decoder
                return $this->mqtt->sendStopCommand($decoder, $channel);
            } else {
                // Stop all decoders (1-7)
                for ($i = 1; $i <= 7; $i++) {
                    $this->mqtt->sendStopCommand($i, $channel);
                }
                return true;
            }
        } catch (\Exception $e) {
            Log::error('ESP32 stopShow error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Turn on all channels with default color (blue)
     */
    public function turnOnAll(?int $decoder = null): bool
    {
        try {
            if ($decoder) {
                // Turn on specific decoder
                return $this->mqtt->sendColorCommand($decoder, 1, 0, 100, 255);
            } else {
                // Turn on all decoders
                for ($i = 1; $i <= 7; $i++) {
                    $this->mqtt->sendColorCommand($i, 1, 0, 100, 255);
                }
                return true;
            }
        } catch (\Exception $e) {
            Log::error('ESP32 turnOnAll error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Turn off all (LED + pumps)
     */
    public function turnOffAll(?int $decoder = null): bool
    {
        try {
            if ($decoder) {
                // Turn off specific decoder
                return $this->mqtt->sendAllOffCommand($decoder);
            } else {
                // Turn off all decoders
                for ($i = 1; $i <= 7; $i++) {
                    $this->mqtt->sendAllOffCommand($i);
                }
                return true;
            }
        } catch (\Exception $e) {
            Log::error('ESP32 turnOffAll error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Start effect animation with decoder and channel (MQTT DMX system)
     *
     * @param  int|string  $effectId  Effect ID (1-9 or custom_X)
     * @param  int|null  $decoder  Decoder ID (1-7)
     * @param  int|null  $channel  Channel number (1-30)
     * @param  array|null  $customRgb  Custom RGB for custom effects
     */
    public function startEffect(int|string $effectId, ?int $decoder = null, ?int $channel = null, ?array $customRgb = null): bool
    {
        try {
            // Set defaults if not provided
            $decoder = $decoder ?? 1;
            $channel = $channel ?? 1;
            
            return $this->mqtt->sendEffectCommand($decoder, $channel, $effectId, $customRgb);
        } catch (\Exception $e) {
            Log::error('ESP32 startEffect error: '.$e->getMessage());
            return false;
        }
    }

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

    /**
     * Stop current effect
     */
    public function stopEffect(?int $decoder = null, ?int $channel = null): bool
    {
        return $this->stopShow($decoder, $channel);
    }

    /**
     * Set effect speed (1-100) - via MQTT
     */
    public function setEffectSpeed(int $speed, ?int $decoder = null, ?int $channel = null): bool
    {
        try {
            $decoder = $decoder ?? 1;
            
            $this->mqtt->publishToDecoder($decoder, 'speed', [
                'channel' => $channel,
                'speed' => $speed,
                'timestamp' => now()->timestamp,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('ESP32 setEffectSpeed error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Set master brightness (0-100) - via MQTT
     */
    public function setMasterBrightness(int $brightness, ?int $decoder = null): bool
    {
        try {
            $decoder = $decoder ?? 1;
            
            $this->mqtt->publishToDecoder($decoder, 'master-brightness', [
                'brightness' => $brightness,
                'timestamp' => now()->timestamp,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('ESP32 setMasterBrightness error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Turn pump ON
     */
    public function pumpOn(int $pumpId = 1, ?int $decoder = null, ?int $channel = null): bool
    {
        return $this->controlPump($pumpId, 100, $decoder, $channel);
    }

    /**
     * Turn pump OFF
     */
    public function pumpOff(int $pumpId = 1, ?int $decoder = null, ?int $channel = null): bool
    {
        return $this->controlPump($pumpId, 0, $decoder, $channel);
    }

    /**
     * Toggle pump ON/OFF
     */
    public function pumpToggle(int $pumpId = 1, ?int $decoder = null, ?int $channel = null): bool
    {
        // Note: Toggle requires state tracking, implementing simple on/off
        // In real implementation, check current state first
        return $this->pumpOn($pumpId, $decoder, $channel);
    }

    /**
     * Get MQTT broker IP/host (replaces ESP32 IP)
     */
    public function getIpAddress(): string
    {
        return config('mqtt.host', env('MQTT_HOST', 'localhost'));
    }

    /**
     * Set MQTT broker host (replaces setIpAddress)
     */
    public function setIpAddress(string $host): void
    {
        // Note: This changes runtime config, not persistent
        config(['mqtt.host' => $host]);
    }
}
