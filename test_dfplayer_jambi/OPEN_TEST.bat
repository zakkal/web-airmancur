@echo off
echo ========================================
echo TEST DFPLAYER JAMBI
echo ========================================
echo.
echo This will test DFPlayer ONLY (no DMX)
echo.
echo After upload:
echo - Open Serial Monitor (115200 baud)
echo - Music should auto-play after 3 seconds
echo.
echo Commands:
echo   1 = Play 001.mp3
echo   s = Stop
echo   + = Volume up
echo   - = Volume down
echo.
echo ========================================
echo.

start "" test_dfplayer_jambi.ino

echo Arduino IDE will open...
echo.
pause
