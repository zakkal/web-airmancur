@echo off
echo ========================================
echo TEST SWITCH 2 ON CONFIGURATION
echo ========================================
echo.
echo Current DIP Switch Position:
echo   Switch 1: OFF
echo   Switch 2: ON
echo.
echo Testing possible IPs for this config...
echo.
pause

echo.
echo [1] Testing 2.0.0.2...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 /nobreak > nul
ping -n 3 2.0.0.2

echo.
echo [2] Testing 10.0.0.2...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 3 10.0.0.2

echo.
echo [3] Testing 192.168.0.2...
netsh interface ip set address name="Ethernet" static 192.168.0.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 3 192.168.0.2

echo.
echo Did any of above get Reply? If yes, that's your Arnet IP!
echo.
pause
