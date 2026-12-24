@echo off
echo ========================================
echo TEST AFTER DIP SWITCH CONFIGURATION
echo ========================================
echo.
echo Make sure:
echo 1. DIP Switch 1 = ON, others = OFF
echo 2. Arnet has been restarted (power cycled)
echo 3. Wait 30 seconds after power on
echo.
pause

echo.
echo ========================================
echo Testing Common IPs after DIP config
echo ========================================

echo.
echo [1] Testing 2.0.0.1...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0 2.0.0.1
timeout /t 3 /nobreak > nul
ping -n 4 2.0.0.1
if %errorlevel%==0 (
    echo.
    echo *** SUCCESS! Arnet found at 2.0.0.1 ***
    echo   Your PC: 2.0.0.100
    echo   Arnet: 2.0.0.1
    goto :success
)

echo.
echo [2] Testing 10.0.0.1...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0 10.0.0.1
timeout /t 3 /nobreak > nul
ping -n 4 10.0.0.1
if %errorlevel%==0 (
    echo.
    echo *** SUCCESS! Arnet found at 10.0.0.1 ***
    echo   Your PC: 10.0.0.100
    echo   Arnet: 10.0.0.1
    goto :success
)

echo.
echo [3] Testing 192.168.0.1...
netsh interface ip set address name="Ethernet" static 192.168.0.100 255.255.255.0 192.168.0.1
timeout /t 3 /nobreak > nul
ping -n 4 192.168.0.1
if %errorlevel%==0 (
    echo.
    echo *** SUCCESS! Arnet found at 192.168.0.1 ***
    echo   Your PC: 192.168.0.100
    echo   Arnet: 192.168.0.1
    goto :success
)

echo.
echo ========================================
echo STILL NOT FOUND
echo ========================================
echo.
echo DIP switch config might be different.
echo.
echo Please check:
echo 1. DIP switch labels on Arnet (what do they say?)
echo 2. Arnet manual (what do switches control?)
echo 3. Try different DIP combinations:
echo    - All OFF
echo    - All ON
echo    - Switch 1-4 ON, 5-8 OFF
echo.
goto :end

:success
echo.
echo ========================================
echo NEXT: SETUP SUNLITE
echo ========================================
echo.
echo 1. Open Sunlite Suite
echo 2. Menu - Setup - Art-Net/sACN Settings
echo 3. Enable Art-Net Output
echo 4. Target IP: (the IP that worked above)
echo 5. Universe: 1 to Art-Net 0
echo 6. Setup - Patch - Add Generic 30 Ch
echo 7. Test slider!
echo.

:end
pause
