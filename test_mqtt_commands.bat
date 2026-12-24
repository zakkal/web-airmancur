@echo off
echo ========================================
echo   MQTT Command Tester - ESP32 DMX
echo ========================================
echo.

set MQTT_HOST=192.168.1.12
set MQTT_PORT=1883

:menu
echo.
echo Select test:
echo.
echo 1. Test Decoder 1, Channel 1 - RED (255,0,0)
echo 2. Test Decoder 1, Channel 1 - GREEN (0,255,0)
echo 3. Test Decoder 1, Channel 1 - BLUE (0,0,255)
echo 4. Test Decoder 2, Channel 5 - WHITE (255,255,255)
echo 5. Test Rainbow Effect on Decoder 1
echo 6. Turn ALL OFF (Decoder 1)
echo 7. Monitor MQTT Traffic
echo 8. Exit
echo.
set /p choice="Enter choice (1-8): "

if "%choice%"=="1" goto test_red
if "%choice%"=="2" goto test_green
if "%choice%"=="3" goto test_blue
if "%choice%"=="4" goto test_white
if "%choice%"=="5" goto test_effect
if "%choice%"=="6" goto test_off
if "%choice%"=="7" goto monitor
if "%choice%"=="8" goto end
goto menu

:test_red
echo.
echo Sending: Decoder 1, Channel 1 = RED
mosquitto_pub -h %MQTT_HOST% -p %MQTT_PORT% -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":255,\"g\":0,\"b\":0}"
echo.
echo Done! Check Serial Monitor ESP32 for log.
echo LED MAX3485 should flash!
pause
goto menu

:test_green
echo.
echo Sending: Decoder 1, Channel 1 = GREEN
mosquitto_pub -h %MQTT_HOST% -p %MQTT_PORT% -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":0,\"g\":255,\"b\":0}"
echo.
echo Done! Check Serial Monitor ESP32 for log.
pause
goto menu

:test_blue
echo.
echo Sending: Decoder 1, Channel 1 = BLUE
mosquitto_pub -h %MQTT_HOST% -p %MQTT_PORT% -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":0,\"g\":0,\"b\":255}"
echo.
echo Done! Check Serial Monitor ESP32 for log.
pause
goto menu

:test_white
echo.
echo Sending: Decoder 2, Channel 5 = WHITE
mosquitto_pub -h %MQTT_HOST% -p %MQTT_PORT% -t "esp32/cmd/d2/color" -m "{\"channel\":5,\"r\":255,\"g\":255,\"b\":255}"
echo.
echo Done! Check Serial Monitor ESP32 for log.
pause
goto menu

:test_effect
echo.
echo Sending: Rainbow Effect (LED MAX3485 should blink continuously!)
mosquitto_pub -h %MQTT_HOST% -p %MQTT_PORT% -t "esp32/cmd/d1/effect" -m "{\"channel\":1,\"effect\":1}"
echo.
echo Rainbow effect started! LED MAX3485 should blink every few ms.
echo Press any key to stop effect...
pause
mosquitto_pub -h %MQTT_HOST% -p %MQTT_PORT% -t "esp32/cmd/d1/stop" -m "{}"
echo Effect stopped.
pause
goto menu

:test_off
echo.
echo Sending: Turn ALL OFF (Decoder 1)
mosquitto_pub -h %MQTT_HOST% -p %MQTT_PORT% -t "esp32/cmd/d1/alloff" -m "{}"
echo.
echo Done! All channels on Decoder 1 should be OFF.
pause
goto menu

:monitor
echo.
echo Monitoring MQTT traffic on esp32/#
echo Press Ctrl+C to stop...
echo.
mosquitto_sub -h %MQTT_HOST% -p %MQTT_PORT% -t "esp32/#" -v
pause
goto menu

:end
echo.
echo Exiting...
exit
