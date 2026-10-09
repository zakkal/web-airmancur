<?php

return [

    /*
    |--------------------------------------------------------------------------
    | ESP32 IP Address
    |--------------------------------------------------------------------------
    |
    | The IP address of your ESP32 device on the local network.
    | This will be automatically assigned when ESP32 connects to WiFi.
    | You can find it in Serial Monitor after uploading the Arduino code.
    |
    */

    'ip' => env('ESP32_IP', '192.168.1.100'),

    /*
    |--------------------------------------------------------------------------
    | Connection Timeout
    |--------------------------------------------------------------------------
    |
    | Timeout in seconds for HTTP requests to ESP32.
    |
    */

    'timeout' => env('ESP32_TIMEOUT', 5),

    /*
    |--------------------------------------------------------------------------
    | Auto Discovery
    |--------------------------------------------------------------------------
    |
    | Enable automatic ESP32 discovery on local network.
    | When enabled, the system will try to find ESP32 via mDNS.
    |
    */

    'auto_discovery' => env('ESP32_AUTO_DISCOVERY', false),

    /*
    |--------------------------------------------------------------------------
    | Controller URL (for Production)
    |--------------------------------------------------------------------------
    |
    | When deployed to production, use CloudFlare Tunnel URL instead of
    | direct ESP32 IP address. This allows access from anywhere.
    |
    | Example: 'controller.your-domain.com'
    |
    */

    'controller_url' => env('ESP32_CONTROLLER_URL', null),

];
