@echo off
chcp 65001 >nul
color 0A
echo ╔════════════════════════════════════════════════════════╗
echo ║   🔍 MQTT SYSTEM DIAGNOSTIC TOOL                      ║
echo ║   Cek semua komponen Laravel + ESP32 MQTT             ║
echo ╚════════════════════════════════════════════════════════╝
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 1️⃣  CHECKING MQTT BROKER STATUS
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.

netstat -ano | findstr :1883 >nul 2>&1
if %errorlevel% == 0 (
    echo ✅ MQTT Broker is RUNNING on port 1883
    echo.
    echo    Active connections:
    netstat -ano | findstr :1883
) else (
    echo ❌ MQTT Broker is NOT RUNNING!
    echo.
    echo    💡 Solution: Run this command in another terminal:
    echo       cd C:\Program Files\mosquitto
    echo       mosquitto -v -c mosquitto.conf
)
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 2️⃣  CHECKING LAPTOP IP ADDRESS
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo    Your laptop IP addresses:
ipconfig | findstr /C:"IPv4"
echo.
echo    ⚠️  ESP32 firmware must use this IP as MQTT_SERVER!
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 3️⃣  CHECKING LARAVEL .ENV MQTT CONFIG
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.

if exist .env (
    echo    Current MQTT configuration:
    type .env | findstr /C:"MQTT_"
    echo.
    echo    ✅ .env file found
) else (
    echo    ❌ .env file NOT FOUND!
    echo       Copy .env.example to .env first
)
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 4️⃣  CHECKING LARAVEL PHP DEPENDENCIES
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.

if exist vendor (
    echo    ✅ Vendor folder exists
    
    if exist vendor\php-mqtt (
        echo    ✅ PhpMqtt library installed
    ) else (
        echo    ❌ PhpMqtt library NOT installed!
        echo       Run: composer require php-mqtt/client
    )
) else (
    echo    ❌ Vendor folder NOT found!
    echo       Run: composer install
)
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 5️⃣  CHECKING LARAVEL APP STATUS
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.

netstat -ano | findstr :8000 >nul 2>&1
if %errorlevel% == 0 (
    echo ✅ Laravel dev server is RUNNING on port 8000
) else (
    echo ❌ Laravel dev server is NOT RUNNING
    echo    💡 Start with: php artisan serve --host=0.0.0.0
)
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 6️⃣  TEST MQTT CONNECTION FROM LARAVEL
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo    Testing MQTT connection via PHP...
echo.

php -r "require 'vendor/autoload.php'; $mqtt = new \PhpMqtt\Client\MqttClient('localhost', 1883, 'test_'.uniqid()); try { $mqtt->connect(); echo '✅ MQTT connection SUCCESS!\n'; $mqtt->disconnect(); } catch (Exception $e) { echo '❌ MQTT connection FAILED: ' . $e->getMessage() . '\n'; }"

echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 📋 SUMMARY
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo Next steps:
echo.
echo 1. If MQTT Broker NOT running:
echo    ► Open new terminal: mosquitto -v -c mosquitto.conf
echo.
echo 2. If Laravel NOT running:
echo    ► php artisan serve --host=0.0.0.0
echo.
echo 3. Check ESP32 Serial Monitor:
echo    ► Should show: "✓ MQTT connected"
echo.
echo 4. Test Play Button:
echo    ► Open: http://192.168.43.51:8000
echo    ► Click play on Show 3
echo    ► Watch Serial Monitor for MQTT messages
echo.

pause
