@echo off
echo ========================================
echo   MQTT Local Testing - Quick Start
echo ========================================
echo.

:menu
echo Select test:
echo.
echo 1. Check Mosquitto Status
echo 2. Test MQTT Broker (Pub/Sub)
echo 3. Test Laravel MQTT Connection
echo 4. Monitor All MQTT Traffic
echo 5. Start Laravel Server + Monitor MQTT
echo 6. Clear Laravel Cache
echo 7. Open Dashboard
echo 8. Exit
echo.
set /p choice="Enter choice (1-8): "

if "%choice%"=="1" goto check_mosquitto
if "%choice%"=="2" goto test_broker
if "%choice%"=="3" goto test_laravel
if "%choice%"=="4" goto monitor_mqtt
if "%choice%"=="5" goto start_server
if "%choice%"=="6" goto clear_cache
if "%choice%"=="7" goto open_dashboard
if "%choice%"=="8" goto end

:check_mosquitto
echo.
echo Checking Mosquitto status...
sc query mosquitto
echo.
echo Press any key to continue...
pause >nul
goto menu

:test_broker
echo.
echo Opening 2 windows for Pub/Sub test...
echo Window 1: Subscriber (will receive messages)
echo Window 2: Publisher (send "hello" to test)
start "MQTT Subscriber" cmd /k "cd /d C:\Program Files\mosquitto && echo Listening to test/topic... && mosquitto_sub -h localhost -t test/topic"
timeout /t 2 >nul
start "MQTT Publisher" cmd /k "cd /d C:\Program Files\mosquitto && echo Type message and press Enter && set /p msg=Message: && mosquitto_pub -h localhost -t test/topic -m %msg%"
echo.
echo Press any key to continue...
pause >nul
goto menu

:test_laravel
echo.
echo Testing Laravel MQTT connection...
echo.
cd /d "%~dp0"
php artisan tinker --execute="$mqtt = app(App\Services\MqttService::class); $connected = $mqtt->connect(); echo $connected ? 'Connected!' : 'Failed!'; $mqtt->publish('test/laravel', 'Hello from Laravel!'); echo '\nMessage published to test/laravel';"
echo.
echo Press any key to continue...
pause >nul
goto menu

:monitor_mqtt
echo.
echo Opening MQTT monitor (subscribing to all topics)...
echo Press Ctrl+C to stop monitoring.
start "MQTT Monitor" cmd /k "cd /d C:\Program Files\mosquitto && echo Monitoring ALL MQTT traffic... && mosquitto_sub -h localhost -t # -v"
echo.
echo Monitor window opened!
echo Press any key to continue...
pause >nul
goto menu

:start_server
echo.
echo Starting Laravel server + MQTT monitor...
start "Laravel Server" cmd /k "cd /d %~dp0 && echo Starting Laravel server... && php artisan serve"
timeout /t 2 >nul
start "MQTT Monitor" cmd /k "cd /d C:\Program Files\mosquitto && echo Monitoring esp32/# topics... && mosquitto_sub -h localhost -t esp32/# -v"
echo.
echo Laravel server: http://127.0.0.1:8000
echo MQTT monitor: Watching esp32/# topics
echo.
echo Press any key to continue...
pause >nul
goto menu

:clear_cache
echo.
echo Clearing Laravel cache...
cd /d "%~dp0"
php artisan config:clear
php artisan cache:clear
php artisan view:clear
echo.
echo Cache cleared!
echo Press any key to continue...
pause >nul
goto menu

:open_dashboard
echo.
echo Opening dashboard in browser...
start http://127.0.0.1:8000
echo.
echo If server not running, select option 5 first!
echo Press any key to continue...
pause >nul
goto menu

:end
echo.
echo Goodbye!
timeout /t 2 >nul
exit
