@echo off
echo ========================================
echo TRY DIFFERENT IP RANGES FOR ART-NET
echo ========================================
echo.
echo This script will temporarily change your IP to find Arnet.
echo Press Ctrl+C to cancel, or
pause

echo.
echo [1/3] Trying IP range 10.0.0.x...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 3 /nobreak > nul
ping -n 2 10.0.0.1 | findstr "Reply TTL"
if %errorlevel%==0 (
    echo.
    echo *** FOUND! Arnet IP is 10.0.0.1 ***
    echo.
    pause
    exit /b
)

echo.
echo [2/3] Trying IP range 10.101.1.x...
netsh interface ip set address name="Ethernet" static 10.101.1.100 255.255.255.0
timeout /t 3 /nobreak > nul
ping -n 2 10.101.1.1 | findstr "Reply TTL"
if %errorlevel%==0 (
    echo.
    echo *** FOUND! Arnet IP is 10.101.1.1 ***
    echo.
    pause
    exit /b
)

echo.
echo [3/3] Trying IP range 192.168.1.x...
netsh interface ip set address name="Ethernet" static 192.168.1.100 255.255.255.0
timeout /t 3 /nobreak > nul
ping -n 2 192.168.1.1 | findstr "Reply TTL"
if %errorlevel%==0 (
    echo.
    echo *** FOUND! Arnet IP is 192.168.1.1 ***
    echo.
    pause
    exit /b
)

echo.
echo ========================================
echo NO DEVICE FOUND!
echo ========================================
echo.
echo Recommendations:
echo 1. Use ROUTER with DHCP (easiest method!)
echo 2. Check Arnet manual for default IP
echo 3. Reset Arnet to factory settings
echo 4. Contact Arnet support
echo.
echo Restoring IP to 2.0.0.2...
netsh interface ip set address name="Ethernet" static 2.0.0.2 255.0.0.0
echo Done.
echo.
pause
