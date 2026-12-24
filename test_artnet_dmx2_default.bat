@echo off
echo ========================================
echo TEST ARTNET-DMX2 DEFAULT CONFIGURATION
echo ========================================
echo.
echo Make sure DIP switches are set to:
echo.
echo Baris RUN:  Switch 1 ON, sisanya OFF
echo Baris IP:   Switch 1 ON, sisanya OFF
echo Baris AD:   Semua OFF
echo Baris TEST: Switch 1 ON, Switch 2 OFF
echo.
echo And Artnet has been restarted!
echo.
pause

echo.
echo Setting laptop IP to 2.0.0.100...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0 2.0.0.1
timeout /t 3 /nobreak > nul

echo.
echo Testing 2.0.0.1...
ping -n 4 2.0.0.1

if %errorlevel%==0 (
    echo.
    echo ========================================
    echo SUCCESS! Artnet-DMX2 found at 2.0.0.1
    echo ========================================
    echo.
    echo Your PC: 2.0.0.100
    echo Artnet: 2.0.0.1
    echo.
    goto :success
)

echo.
echo Not at 2.0.0.1, trying 10.0.0.1...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0 10.0.0.1
timeout /t 3 /nobreak > nul
ping -n 4 10.0.0.1

if %errorlevel%==0 (
    echo.
    echo ========================================
    echo SUCCESS! Artnet-DMX2 found at 10.0.0.1
    echo ========================================
    echo.
    echo Your PC: 10.0.0.100
    echo Artnet: 10.0.0.1
    echo.
    goto :success
)

echo.
echo ========================================
echo NOT FOUND
echo ========================================
echo.
echo Troubleshooting:
echo 1. Check RUN row - at least 1 switch must be ON!
echo 2. Check TEST row - should be ON OFF (not ON ON)
echo 3. Restart Artnet after changing switches
echo 4. Check LED on Artnet (should blink)
echo 5. Check cable connection
echo.
goto :end

:success
echo.
echo NEXT: Setup Sunlite Art-Net
echo ========================================
echo 1. Open Sunlite Suite
echo 2. Menu - Setup - Art-Net/sACN Settings
echo 3. Enable Art-Net Output
echo 4. Mode: Unicast
echo 5. Target IP: (IP that worked above)
echo 6. Universe: Sunlite 1 to Art-Net 0
echo 7. Click OK
echo.
echo 8. Menu - Setup - Patch - Easy View
echo 9. Add Fixture: Generic 30 Channel
echo 10. DMX Address: 1, Universe: 1
echo 11. Test slider!
echo.

:end
pause
