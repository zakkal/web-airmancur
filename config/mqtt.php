<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MQTT Broker Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the MQTT broker connection settings for communicating with
    | ESP32 devices. When deployed on VPS, this will be the VPS IP/domain.
    |
    */

    'host' => env('MQTT_HOST', 'localhost'),
    
    'port' => (int) env('MQTT_PORT', 1883),
    
    'username' => env('MQTT_USERNAME', null),
    
    'password' => env('MQTT_PASSWORD', null),
    
    'client_id' => env('MQTT_CLIENT_ID', 'laravel_fountain_'.gethostname()),
    
    'timeout' => (int) env('MQTT_TIMEOUT', 5),

    /*
    |--------------------------------------------------------------------------
    | MQTT Topics Configuration
    |--------------------------------------------------------------------------
    |
    | Define the topic structure for ESP32 communication
    |
    */

    'topics' => [
        'command_prefix' => 'esp32/cmd',      // esp32/cmd/d1/color
        'status_prefix' => 'esp32/status',    // esp32/status/d1
        'log_prefix' => 'esp32/log',          // esp32/log/d1
    ],

    /*
    |--------------------------------------------------------------------------
    | Quality of Service (QoS)
    |--------------------------------------------------------------------------
    |
    | 0 = At most once (fire and forget)
    | 1 = At least once (acknowledged delivery)
    | 2 = Exactly once (assured delivery)
    |
    */

    'qos' => [
        'commands' => 1,  // Commands need guaranteed delivery
        'status' => 0,    // Status updates can be lossy
        'logs' => 0,      // Logs can be lossy
    ],

    /*
    |--------------------------------------------------------------------------
    | Connection Settings
    |--------------------------------------------------------------------------
    */

    'keep_alive' => 60,           // Keep-alive interval in seconds
    'reconnect_interval' => 5,    // Reconnect interval in seconds
    'clean_session' => true,      // Clean session on connect

];
