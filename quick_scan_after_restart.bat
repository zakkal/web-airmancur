@echo off
echo ========================================
echo QUICK SCAN AFTER ARNET RESTART
echo ========================================
echo.
echo Make sure Arnet is POWERED ON and LED is blinking!
echo.
echo This will quickly test 4 common IPs:
echo   - 2.0.0.1 (most common)
echo   - 10.0.0.1
echo   - 10.101.1.1 (from earlier test)
echo   - 192.168.1.1
echo.
pause

echo.
echo [1/4] Testing 2.0.0.1...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0 2.0.0.1
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 2.0.0.1 | findstr "Reply TTL"
if %errorlevel%==0 (
    echo *** FOUND at 2.0.0.1 ***
    goto :found
)

echo [2/4] Testing 10.0.0.1...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0 10.0.0.1
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 10.0.0.1 | findstr "Reply TTL"
if %errorlevel%==0 (
    echo *** FOUND at 10.0.0.1 ***
    goto :found
)

echo [3/4] Testing 10.101.1.1...
netsh interface ip set address name="Ethernet" static 10.101.1.100 255.255.255.0 10.101.1.1
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 10.101.1.1 | findstr "Reply TTL"
if %errorlevel%==0 (
    echo *** FOUND at 10.101.1.1 ***
    goto :found
)

echo [4/4] Testing 192.168.1.1...
netsh interface ip set address name="Ethernet" static 192.168.1.100 255.255.255.0 192.168.1.1
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 192.168.1.1 | findstr "Reply TTL"
if %errorlevel%==0 (
    echo *** FOUND at 192.168.1.1 ***
    goto :found
)

echo.
echo ========================================
echo NOT FOUND!
echo ========================================
echo Arnet did not respond on any IP.
echo.
echo Please check:
echo 1. Arnet LED is ON (green)
echo 2. Ethernet LED is BLINKING (green/yellow)
echo 3. Cable is firmly connected (both ends)
echo 4. Try different LAN cable
echo.
goto :end

:found
echo.
echo ========================================
echo SUCCESS! Arnet is responding!
echo ========================================
echo.
echo Current IP configuration:
ipconfig | findstr /i "IPv4 Gateway"
echo.
echo Now you can setup Sunlite Art-Net with this IP!
echo.

:end
pause
