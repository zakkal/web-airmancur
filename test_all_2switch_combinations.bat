@echo off
echo ========================================
echo TEST ALL 2-SWITCH COMBINATIONS
echo ========================================
echo.
echo Arnet has 2 DIP switches (4 combinations total).
echo We'll test each combination one by one.
echo.
echo After each test:
echo 1. Set switches as instructed
echo 2. Restart Arnet (power cycle)
echo 3. Wait 30 seconds
echo 4. Press any key to test
echo.
pause

:combo1
echo.
echo ========================================
echo COMBINATION 1: Both OFF
echo ========================================
echo.
echo Set switches:
echo   Switch 1: OFF
echo   Switch 2: OFF
echo.
echo Then restart Arnet and wait 30 seconds.
echo Press any key when ready...
pause > nul

echo Testing 2.0.0.0, 2.0.0.1, 10.0.0.0, 10.0.0.1...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 2.0.0.0 | findstr "Reply"
ping -n 2 -w 500 2.0.0.1 | findstr "Reply"
ping -n 2 -w 500 10.0.0.0 | findstr "Reply"
ping -n 2 -w 500 10.0.0.1 | findstr "Reply"

echo.
echo Did any IP respond? (y/n)
set /p response=
if /i "%response%"=="y" goto :found

:combo2
echo.
echo ========================================
echo COMBINATION 2: Switch 1 ON, Switch 2 OFF
echo ========================================
echo.
echo Set switches:
echo   Switch 1: ON
echo   Switch 2: OFF
echo.
echo Then restart Arnet and wait 30 seconds.
echo Press any key when ready...
pause > nul

echo Testing 2.0.0.1, 10.0.0.1, 192.168.0.1...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 2.0.0.1 | findstr "Reply"

netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 10.0.0.1 | findstr "Reply"

netsh interface ip set address name="Ethernet" static 192.168.0.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 192.168.0.1 | findstr "Reply"

echo.
echo Did any IP respond? (y/n)
set /p response=
if /i "%response%"=="y" goto :found

:combo3
echo.
echo ========================================
echo COMBINATION 3: Switch 1 OFF, Switch 2 ON
echo ========================================
echo.
echo Set switches:
echo   Switch 1: OFF
echo   Switch 2: ON
echo.
echo Then restart Arnet and wait 30 seconds.
echo Press any key when ready...
pause > nul

echo Testing 2.0.0.2, 10.0.0.2, 192.168.0.2...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 2.0.0.2 | findstr "Reply"

netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 10.0.0.2 | findstr "Reply"

netsh interface ip set address name="Ethernet" static 192.168.0.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 192.168.0.2 | findstr "Reply"

echo.
echo Did any IP respond? (y/n)
set /p response=
if /i "%response%"=="y" goto :found

:combo4
echo.
echo ========================================
echo COMBINATION 4: Both ON
echo ========================================
echo.
echo Set switches:
echo   Switch 1: ON
echo   Switch 2: ON
echo.
echo Then restart Arnet and wait 30 seconds.
echo Press any key when ready...
pause > nul

echo Testing 2.0.0.3, 10.0.0.3, 192.168.0.3, 192.168.1.1...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 2.0.0.3 | findstr "Reply"

netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 10.0.0.3 | findstr "Reply"

netsh interface ip set address name="Ethernet" static 192.168.0.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 192.168.0.3 | findstr "Reply"

netsh interface ip set address name="Ethernet" static 192.168.1.100 255.255.255.0
timeout /t 2 /nobreak > nul
ping -n 2 -w 500 192.168.1.1 | findstr "Reply"

echo.
echo Did any IP respond? (y/n)
set /p response=
if /i "%response%"=="y" goto :found

echo.
echo ========================================
echo NONE WORKED
echo ========================================
echo.
echo All 4 combinations tested, no response.
echo.
echo Possible issues:
echo 1. Switches control something else (not IP)
echo 2. Need router with DHCP
echo 3. Cable/port hardware problem
echo 4. Check Arnet manual/label for switch meaning
echo.
goto :end

:found
echo.
echo ========================================
echo GREAT! ARNET RESPONDED!
echo ========================================
echo.
echo Which IP responded? Type it here:
set /p found_ip=IP: 
echo.
echo Verifying with full ping...
ping -n 4 %found_ip%
echo.
echo ========================================
echo SUCCESS! Now setup Sunlite:
echo ========================================
echo.
echo Your PC IP: (check ipconfig)
echo Arnet IP: %found_ip%
echo.
echo 1. Sunlite - Setup - Art-Net Settings
echo 2. Enable Art-Net, Target IP: %found_ip%
echo 3. Setup - Patch - Generic 30 Ch
echo 4. Test!
echo.

:end
pause
