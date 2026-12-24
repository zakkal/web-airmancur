@echo off
chcp 65001 >nul
color 0B

echo ╔════════════════════════════════════════════════════════╗
echo ║   🧪 TEST MQTT PUBLISH - Manual Command Test          ║
echo ╚════════════════════════════════════════════════════════╝
echo.

echo This will test MQTT communication by sending commands
echo directly to ESP32 without using Laravel web.
echo.

:MENU
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo SELECT TEST:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo 1. Test Color (Red) - Decoder 1, Channel 1
echo 2. Test Color (Green) - Decoder 1, Channel 1  
echo 3. Test Color (Blue) - Decoder 1, Channel 1
echo 4. Test All OFF - Decoder 1
echo 5. Monitor All MQTT Messages (Subscribe)
echo 6. Test Effect 1 (Rainbow) - Decoder 1, Channel 1
echo 7. Test Pump ON - Decoder 1, Channel 1
echo 8. Test Pump OFF - Decoder 1, Channel 1
echo 0. Exit
echo.
set /p choice="Enter choice (0-8): "

if "%choice%"=="1" goto TEST_RED
if "%choice%"=="2" goto TEST_GREEN
if "%choice%"=="3" goto TEST_BLUE
if "%choice%"=="4" goto TEST_OFF
if "%choice%"=="5" goto MONITOR
if "%choice%"=="6" goto TEST_EFFECT
if "%choice%"=="7" goto TEST_PUMP_ON
if "%choice%"=="8" goto TEST_PUMP_OFF
if "%choice%"=="0" goto END
goto MENU

:TEST_RED
echo.
echo 🔴 Sending RED color to Decoder 1, Channel 1...
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":255,\"g\":0,\"b\":0,\"timestamp\":1234567890}"
echo ✅ Command sent! Check ESP32 Serial Monitor.
echo.
pause
goto MENU

:TEST_GREEN
echo.
echo 🟢 Sending GREEN color to Decoder 1, Channel 1...
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":0,\"g\":255,\"b\":0,\"timestamp\":1234567890}"
echo ✅ Command sent! Check ESP32 Serial Monitor.
echo.
pause
goto MENU

:TEST_BLUE
echo.
echo 🔵 Sending BLUE color to Decoder 1, Channel 1...
mosquitto_pub -h localhost -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":0,\"g\":0,\"b\":255,\"timestamp\":1234567890}"
echo ✅ Command sent! Check ESP32 Serial Monitor.
echo.
pause
goto MENU

:TEST_OFF
echo.
echo ⚫ Sending ALL OFF to Decoder 1...
mosquitto_pub -h localhost -t "esp32/cmd/d1/alloff" -m "{\"timestamp\":1234567890}"
echo ✅ Command sent! All channels should turn OFF.
echo.
pause
goto MENU

:TEST_EFFECT
echo.
echo 🌈 Sending Effect 1 (Rainbow) to Decoder 1, Channel 1...
mosquitto_pub -h localhost -t "esp32/cmd/d1/effect" -m "{\"channel\":1,\"effect\":1,\"timestamp\":1234567890}"
echo ✅ Command sent! Should see rainbow animation.
echo.
pause
goto MENU

:TEST_PUMP_ON
echo.
echo 💦 Sending PUMP ON (100%%) to Decoder 1, Channel 1...
mosquitto_pub -h localhost -t "esp32/cmd/d1/pump" -m "{\"channel\":1,\"pump_id\":1,\"speed\":255,\"timestamp\":1234567890}"
echo ✅ Command sent! Pump should turn ON.
echo.
pause
goto MENU

:TEST_PUMP_OFF
echo.
echo 🛑 Sending PUMP OFF to Decoder 1, Channel 1...
mosquitto_pub -h localhost -t "esp32/cmd/d1/pump" -m "{\"channel\":1,\"pump_id\":1,\"speed\":0,\"timestamp\":1234567890}"
echo ✅ Command sent! Pump should turn OFF.
echo.
pause
goto MENU

:MONITOR
echo.
echo 👀 MONITORING ALL MQTT MESSAGES...
echo    Press Ctrl+C to stop
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
mosquitto_sub -h localhost -t "esp32/#" -v
echo.
pause
goto MENU

:END
echo.
echo 👋 Bye!
echo.
exit /b 0
