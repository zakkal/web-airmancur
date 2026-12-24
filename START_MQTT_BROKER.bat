@echo off
chcp 65001 >nul
color 0E
cls

echo ╔════════════════════════════════════════════════════════╗
echo ║                                                        ║
echo ║        🚀 MQTT BROKER STARTER (Mosquitto)             ║
echo ║                                                        ║
echo ║   Ini akan start Mosquitto MQTT Broker di laptop     ║
echo ║   untuk komunikasi Laravel ↔ ESP32                    ║
echo ║                                                        ║
echo ╚════════════════════════════════════════════════════════╝
echo.

echo 📡 Starting MQTT Broker...
echo    Port: 1883
echo    Protocol: MQTT
echo    Allow Anonymous: Yes
echo.

:: Check if mosquitto is installed
if not exist "C:\Program Files\mosquitto\mosquitto.exe" (
    echo ❌ Mosquitto NOT INSTALLED!
    echo.
    echo 💡 Download from: https://mosquitto.org/download/
    echo    Install to: C:\Program Files\mosquitto
    echo.
    pause
    exit /b 1
)

echo ✅ Mosquitto found
echo.

:: Check if config file exists
if not exist "C:\Program Files\mosquitto\mosquitto.conf" (
    echo ⚠️  mosquitto.conf NOT FOUND!
    echo    Creating default config...
    echo.
    
    (
        echo listener 1883
        echo allow_anonymous true
        echo log_dest stdout
        echo log_type all
    ) > "C:\Program Files\mosquitto\mosquitto.conf"
    
    echo ✅ Config created
    echo.
)

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 🔥 BROKER STARTING...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo ⚠️  JANGAN TUTUP TERMINAL INI!
echo     Broker harus tetap running agar Laravel bisa communicate
echo.
echo 💡  Open another terminal to:
echo     1. Run Laravel: php artisan serve --host=0.0.0.0
echo     2. Upload ESP32 firmware with this broker IP
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.

cd /d "C:\Program Files\mosquitto"
mosquitto.exe -v -c mosquitto.conf

echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo ⚠️  BROKER STOPPED!
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
pause
