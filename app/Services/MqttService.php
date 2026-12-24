<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\Facades\MQTT;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttService
{
    private ?MqttClient $client = null;
    private string $host;
    private int $port;
    private string $clientId;
    private ?string $username = null;
    private ?string $password = null;
    private int $timeout = 5;

    public function __construct()
    {
        $this->host = config('mqtt.host', env('MQTT_HOST', 'localhost'));
        $this->port = (int) config('mqtt.port', env('MQTT_PORT', 1883));
        $this->clientId = config('mqtt.client_id', 'laravel_fountain_'.uniqid());
        $this->username = config('mqtt.username', env('MQTT_USERNAME'));
        $this->password = config('mqtt.password', env('MQTT_PASSWORD'));
        $this->timeout = (int) config('mqtt.timeout', 5);
    }

    /**
     * Connect to MQTT broker
     */
    public function connect(): bool
    {
        try {
            if ($this->client !== null && $this->client->isConnected()) {
                return true; // Already connected
            }

            // Create connection settings
            $connectionSettings = (new ConnectionSettings)
                ->setKeepAliveInterval(60)
                ->setLastWillTopic('laravel/status')
                ->setLastWillMessage('offline')
                ->setLastWillQualityOfService(1);

            // Add auth if provided
            if ($this->username && $this->password) {
                $connectionSettings
                    ->setUsername($this->username)
                    ->setPassword($this->password);
            }

            // Create MQTT client
            $this->client = new MqttClient(
                $this->host,
                $this->port,
                $this->clientId
            );

            // Connect to broker
            $this->client->connect($connectionSettings, true);

            Log::info('MQTT: Connected to broker', [
                'host' => $this->host,
                'port' => $this->port,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('MQTT: Connection failed', [
                'error' => $e->getMessage(),
                'host' => $this->host,
                'port' => $this->port,
            ]);
            return false;
        }
    }

    /**
     * Disconnect from MQTT broker
     */
    public function disconnect(): bool
    {
        try {
            if ($this->client && $this->client->isConnected()) {
                $this->client->disconnect();
                Log::info('MQTT: Disconnected from broker');
            }
            return true;
        } catch (\Exception $e) {
            Log::error('MQTT: Disconnect failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Publish message to topic
     * 
     * @param string $topic Topic to publish to
     * @param string|array $message Message to publish (will be JSON encoded if array)
     * @param int $qos Quality of Service (0, 1, or 2)
     * @param bool $retain Retain message on broker
     */
    public function publish(string $topic, string|array $message, int $qos = 0, bool $retain = false): bool
    {
        try {
            // Connect if not connected
            if (!$this->connect()) {
                return false;
            }

            // Convert array to JSON
            if (is_array($message)) {
                $message = json_encode($message);
            }

            // Publish message
            $this->client->publish($topic, $message, $qos, $retain);

            Log::debug('MQTT: Message published', [
                'topic' => $topic,
                'message' => $message,
                'qos' => $qos,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('MQTT: Publish failed', [
                'error' => $e->getMessage(),
                'topic' => $topic,
            ]);
            return false;
        }
    }

    /**
     * Publish command to ESP32 decoder
     * 
     * @param int $decoderId Decoder ID (1-7)
     * @param string $command Command type (color, effect, pump, etc)
     * @param array $payload Command payload
     */
    public function publishToDecoder(int $decoderId, string $command, array $payload): bool
    {
        $topic = "esp32/cmd/d{$decoderId}/{$command}";
        return $this->publish($topic, $payload, 1); // QoS 1 for delivery guarantee
    }

    /**
     * Check if connected to broker
     */
    public function isConnected(): bool
    {
        return $this->client !== null && $this->client->isConnected();
    }

    /**
     * Send color command to decoder channel
     */
    public function sendColorCommand(int $decoderId, int $channel, int $red, int $green, int $blue): bool
    {
        $payload = [
            'channel' => $channel,
            'r' => $red,
            'g' => $green,
            'b' => $blue,
            'timestamp' => now()->timestamp,
        ];

        return $this->publishToDecoder($decoderId, 'color', $payload);
    }

    /**
     * Send effect command to decoder channel
     */
    public function sendEffectCommand(int $decoderId, int $channel, int|string $effectId, ?array $customRgb = null): bool
    {
        $payload = [
            'channel' => $channel,
            'effect' => $effectId,
            'timestamp' => now()->timestamp,
        ];

        if ($customRgb) {
            $payload['rgb_r'] = $customRgb['r'] ?? 0;
            $payload['rgb_g'] = $customRgb['g'] ?? 0;
            $payload['rgb_b'] = $customRgb['b'] ?? 0;
        }

        return $this->publishToDecoder($decoderId, 'effect', $payload);
    }

    /**
     * Send pump control command to decoder
     */
    public function sendPumpCommand(int $decoderId, int $channel, int $pumpId, int $speed): bool
    {
        $payload = [
            'channel' => $channel,
            'pump_id' => $pumpId,
            'speed' => $speed,
            'timestamp' => now()->timestamp,
        ];

        return $this->publishToDecoder($decoderId, 'pump', $payload);
    }

    /**
     * Send stop command to decoder
     */
    public function sendStopCommand(int $decoderId, ?int $channel = null): bool
    {
        $payload = [
            'timestamp' => now()->timestamp,
        ];

        if ($channel) {
            $payload['channel'] = $channel;
        }

        return $this->publishToDecoder($decoderId, 'stop', $payload);
    }

    /**
     * Send all-off command to decoder
     */
    public function sendAllOffCommand(int $decoderId): bool
    {
        $payload = [
            'timestamp' => now()->timestamp,
        ];

        return $this->publishToDecoder($decoderId, 'alloff', $payload);
    }

    /**
     * Send brightness command to decoder channel
     */
    public function sendBrightnessCommand(int $decoderId, int $channel, int $brightness): bool
    {
        $payload = [
            'channel' => $channel,
            'brightness' => $brightness,
            'timestamp' => now()->timestamp,
        ];

        return $this->publishToDecoder($decoderId, 'brightness', $payload);
    }

    /**
     * Get MQTT broker status (ping test)
     */
    public function getBrokerStatus(): array
    {
        try {
            $connected = $this->connect();
            
            return [
                'online' => $connected,
                'host' => $this->host,
                'port' => $this->port,
                'client_id' => $this->clientId,
            ];
        } catch (\Exception $e) {
            return [
                'online' => false,
                'host' => $this->host,
                'port' => $this->port,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Destructor - ensure clean disconnect
     */
    public function __destruct()
    {
        $this->disconnect();
    }
}
