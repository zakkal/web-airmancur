@echo off
cls
echo ========================================
echo    LARAVEL WEB INTERFACE - MQTT MODE
echo ========================================
echo.
echo Starting Laravel development server...
echo Web URL: http://localhost:8000
echo.
echo MQTT Broker: 192.168.1.4:1883
echo ESP32 IP: 192.168.1.3
echo.
echo Press Ctrl+C to stop server
echo ========================================
echo.

cd /d "%~dp0"
php artisan serve --host=0.0.0.0 --port=8000

pause
