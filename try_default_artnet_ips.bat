@echo off
echo ========================================
echo FIND ARNET - TRY DEFAULT IPs
echo ========================================
echo.
echo This will try common Arnet default IPs:
echo - 2.0.0.1
echo - 10.0.0.1
echo - 192.168.1.100
echo.
pause

echo.
echo ========================================
echo [1/3] Testing 2.0.0.1 (Most Common)
echo ========================================
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 3 /nobreak > nul
echo Pinging 2.0.0.1...
ping -n 3 2.0.0.1
if %errorlevel%==0 (
    echo.
    echo *** SUCCESS! Arnet found at 2.0.0.1 ***
    echo.
    echo Keep this IP configuration:
    echo   Your PC: 2.0.0.100
    echo   Arnet: 2.0.0.1
    echo.
    pause
    exit /b
)

echo.
echo ========================================
echo [2/3] Testing 10.0.0.1
echo ========================================
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 3 /nobreak > nul
echo Pinging 10.0.0.1...
ping -n 3 10.0.0.1
if %errorlevel%==0 (
    echo.
    echo *** SUCCESS! Arnet found at 10.0.0.1 ***
    echo.
    echo Keep this IP configuration:
    echo   Your PC: 10.0.0.100
    echo   Arnet: 10.0.0.1
    echo.
    pause
    exit /b
)

echo.
echo ========================================
echo [3/3] Testing 192.168.1.100
echo ========================================
netsh interface ip set address name="Ethernet" static 192.168.1.50 255.255.255.0
timeout /t 3 /nobreak > nul
echo Pinging 192.168.1.100...
ping -n 3 192.168.1.100
if %errorlevel%==0 (
    echo.
    echo *** SUCCESS! Arnet found at 192.168.1.100 ***
    echo.
    echo Keep this IP configuration:
    echo   Your PC: 192.168.1.50
    echo   Arnet: 192.168.1.100
    echo.
    pause
    exit /b
)

echo.
echo ========================================
echo NOT FOUND - TROUBLESHOOTING
echo ========================================
echo.
echo Arnet not responding on any default IP.
echo.
echo Possible issues:
echo 1. Arnet not powered on (check LED)
echo 2. Cable not connected (check both ends)
echo 3. LED Ethernet not lit (cable/port issue)
echo 4. Arnet custom IP (need manual or software)
echo 5. Arnet hardware fault
echo.
echo Recommendations:
echo 1. Power cycle Arnet (unplug, wait 15s, plug back)
echo 2. Check cable connections (hear CLICK sound)
echo 3. Try different LAN cable
echo 4. Check Arnet manual for IP address
echo 5. Look for IP sticker on Arnet box
echo.
pause
