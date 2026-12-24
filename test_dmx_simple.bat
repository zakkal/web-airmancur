@echo off
echo ================================
echo DMX Simple Color Test
echo ================================
echo.
echo Testing Decoder 1, Channel 1
echo ================================
echo.

:menu
echo Select test color:
echo.
echo [1] RED (255,0,0) - Full brightness
echo [2] GREEN (0,255,0) - Full brightness
echo [3] BLUE (0,0,255) - Full brightness
echo [4] WHITE (255,255,255) - Full brightness
echo [5] OFF (0,0,0)
echo [6] Exit
echo.
set /p choice="Enter choice (1-6): "

if "%choice%"=="1" goto test_red
if "%choice%"=="2" goto test_green
if "%choice%"=="3" goto test_blue
if "%choice%"=="4" goto test_white
if "%choice%"=="5" goto test_off
if "%choice%"=="6" goto end

echo Invalid choice!
goto menu

:test_red
echo.
echo Sending RED (255,0,0) to Decoder 1 Channel 1...
mosquitto_pub -h 192.168.1.4 -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":255,\"g\":0,\"b\":0}"
echo.
echo Check: Lamp should be RED
echo Check Serial Monitor: Should show "DMX Output: Ch1=255 Ch2=0 Ch3=0"
echo.
pause
goto menu

:test_green
echo.
echo Sending GREEN (0,255,0) to Decoder 1 Channel 1...
mosquitto_pub -h 192.168.1.4 -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":0,\"g\":255,\"b\":0}"
echo.
echo Check: Lamp should be GREEN
echo Check Serial Monitor: Should show "DMX Output: Ch1=0 Ch2=255 Ch3=0"
echo.
pause
goto menu

:test_blue
echo.
echo Sending BLUE (0,0,255) to Decoder 1 Channel 1...
mosquitto_pub -h 192.168.1.4 -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":0,\"g\":0,\"b\":255}"
echo.
echo Check: Lamp should be BLUE
echo Check Serial Monitor: Should show "DMX Output: Ch1=0 Ch2=0 Ch3=255"
echo.
pause
goto menu

:test_white
echo.
echo Sending WHITE (255,255,255) to Decoder 1 Channel 1...
mosquitto_pub -h 192.168.1.4 -t "esp32/cmd/d1/color" -m "{\"channel\":1,\"r\":255,\"g\":255,\"b\":255}"
echo.
echo Check: Lamp should be WHITE (full brightness)
echo Check Serial Monitor: Should show "DMX Output: Ch1=255 Ch2=255 Ch3=255"
echo.
pause
goto menu

:test_off
echo.
echo Sending OFF (0,0,0) to Decoder 1 Channel 1...
mosquitto_pub -h 192.168.1.4 -t "esp32/cmd/d1/alloff" -m "{}"
echo.
echo Check: All lamps should be OFF
echo.
pause
goto menu

:end
echo.
echo Exiting...
