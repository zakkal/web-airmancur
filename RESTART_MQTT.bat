@echo off
cls
echo ===============================================
echo ESP32 MQTT System - Quick Restart
echo ===============================================
echo.
echo Current WiFi IP: 192.168.1.4
echo.
echo ===============================================
echo.

:menu
echo Select action:
echo.
echo [1] Start MQTT Broker + Laravel + Monitor (ALL)
echo [2] Start MQTT Broker Only
echo [3] Start Laravel Only
echo [4] Check if services running
echo [5] Exit
echo.
set /p choice="Enter choice (1-5): "

if "%choice%"=="1" goto start_all
if "%choice%"=="2" goto start_mqtt
if "%choice%"=="3" goto start_laravel
if "%choice%"=="4" goto check_services
if "%choice%"=="5" goto end

echo Invalid choice!
goto menu

:start_all
echo.
echo Starting all services...
echo.

echo [1/3] Starting MQTT Broker on 192.168.1.4:1883...
start "MQTT Broker" cmd /k "cd /d %~dp0 && mosquitto -v"
timeout /t 2 >nul

echo [2/3] Starting Laravel Server...
start "Laravel Server" cmd /k "cd /d %~dp0 && php artisan serve"
timeout /t 2 >nul

echo [3/3] Starting MQTT Monitor...
start "MQTT Monitor" cmd /k "cd /d %~dp0 && mosquitto_sub -h 192.168.1.4 -t esp32/# -v"
timeout /t 2 >nul

echo.
echo ===============================================
echo All services started!
echo ===============================================
echo MQTT Broker: 192.168.1.4:1883
echo Laravel: http://127.0.0.1:8000
echo MQTT Monitor: Watching esp32/#
echo.
echo NEXT STEP:
echo 1. Upload ESP32 code (IP updated to 192.168.1.4)
echo 2. Reset ESP32 (press EN button or replug USB)
echo 3. Open Serial Monitor (115200 baud)
echo 4. Wait for "ESP32 READY" message
echo 5. Open browser: http://127.0.0.1:8000
echo ===============================================
pause
goto end

:start_mqtt
echo.
echo Starting MQTT Broker...
start "MQTT Broker" cmd /k "cd /d %~dp0 && mosquitto -v"
echo MQTT Broker started on 192.168.1.4:1883
echo.
pause
goto end

:start_laravel
echo.
echo Starting Laravel Server...
start "Laravel Server" cmd /k "cd /d %~dp0 && php artisan serve"
echo Laravel started on http://127.0.0.1:8000
echo.
pause
goto end

:check_services
echo.
echo Checking services...
echo.

echo MQTT Broker (port 1883):
netstat -ano | findstr :1883
echo.

echo Laravel (port 8000):
netstat -ano | findstr :8000
echo.

pause
goto menu

:end
