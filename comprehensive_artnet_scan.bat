@echo off
echo ========================================
echo COMPREHENSIVE ARNET IP SCAN
echo ========================================
echo.
echo This will try ALL common Art-Net IP ranges.
echo Please wait, this may take 2-3 minutes...
echo.
pause

echo.
echo ========================================
echo METHOD 1: Testing Common Art-Net IPs
echo ========================================

echo.
echo [1] Testing 2.0.0.1 (Nicolaudie default)...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0 2.0.0.1
timeout /t 3 /nobreak > nul
ping -n 3 -w 1000 2.0.0.1 | findstr "Reply"
if %errorlevel%==0 goto :found_2_0_0_1

echo [2] Testing 2.10.10.1...
netsh interface ip set address name="Ethernet" static 2.10.10.100 255.255.255.0 2.10.10.1
timeout /t 3 /nobreak > nul
ping -n 3 -w 1000 2.10.10.1 | findstr "Reply"
if %errorlevel%==0 goto :found_2_10_10_1

echo [3] Testing 10.0.0.1...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0 10.0.0.1
timeout /t 3 /nobreak > nul
ping -n 3 -w 1000 10.0.0.1 | findstr "Reply"
if %errorlevel%==0 goto :found_10_0_0_1

echo [4] Testing 10.101.1.1...
netsh interface ip set address name="Ethernet" static 10.101.1.100 255.255.255.0 10.101.1.1
timeout /t 3 /nobreak > nul
ping -n 3 -w 1000 10.101.1.1 | findstr "Reply"
if %errorlevel%==0 goto :found_10_101_1_1

echo [5] Testing 192.168.0.1...
netsh interface ip set address name="Ethernet" static 192.168.0.100 255.255.255.0 192.168.0.1
timeout /t 3 /nobreak > nul
ping -n 3 -w 1000 192.168.0.1 | findstr "Reply"
if %errorlevel%==0 goto :found_192_168_0_1

echo [6] Testing 192.168.1.1...
netsh interface ip set address name="Ethernet" static 192.168.1.100 255.255.255.0 192.168.1.1
timeout /t 3 /nobreak > nul
ping -n 3 -w 1000 192.168.1.1 | findstr "Reply"
if %errorlevel%==0 goto :found_192_168_1_1

echo [7] Testing 192.168.1.100...
netsh interface ip set address name="Ethernet" static 192.168.1.50 255.255.255.0 192.168.1.100
timeout /t 3 /nobreak > nul
ping -n 3 -w 1000 192.168.1.100 | findstr "Reply"
if %errorlevel%==0 goto :found_192_168_1_100

echo.
echo ========================================
echo METHOD 2: Broadcast Ping + ARP Scan
echo ========================================

echo.
echo Setting IP to 2.0.0.100 for broadcast scan...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 /nobreak > nul

echo Sending broadcast ping...
ping -n 1 2.255.255.255 > nul 2>&1
timeout /t 2 /nobreak > nul

echo Checking ARP table for 2.x.x.x devices...
arp -a | findstr /v "224.0.0 239.255 255.255.255 ff-ff-ff 169.254 172.17 192.168" | findstr "2."
if %errorlevel%==0 (
    echo.
    echo *** Possible device found in ARP table! ***
    echo Check IP addresses above and test manually.
    pause
)

echo.
echo Setting IP to 10.0.0.100 for broadcast scan...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 2 /nobreak > nul

echo Sending broadcast ping...
ping -n 1 10.0.0.255 > nul 2>&1
timeout /t 2 /nobreak > nul

echo Checking ARP table for 10.x.x.x devices...
arp -a | findstr /v "224.0.0 239.255 255.255.255 ff-ff-ff 169.254 172.17 192.168" | findstr "10."
if %errorlevel%==0 (
    echo.
    echo *** Possible device found in ARP table! ***
    echo Check IP addresses above and test manually.
    pause
)

echo.
echo ========================================
echo METHOD 3: Sequential Scan (2.0.0.x range)
echo ========================================
echo.
echo Setting IP to 2.0.0.100...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 /nobreak > nul

echo Scanning 2.0.0.1 to 2.0.0.254 (this takes time)...
echo.

for /L %%i in (1,1,254) do (
    ping -n 1 -w 100 2.0.0.%%i | findstr /i "Reply TTL" > nul
    if not errorlevel 1 (
        echo [FOUND] 2.0.0.%%i is responding!
        echo.
        set FOUND_IP=2.0.0.%%i
        goto :found_scan
    )
    if %%i==50 echo Still scanning... 2.0.0.1 to 2.0.0.50 done
    if %%i==100 echo Still scanning... 2.0.0.1 to 2.0.0.100 done
    if %%i==150 echo Still scanning... 2.0.0.1 to 2.0.0.150 done
    if %%i==200 echo Still scanning... 2.0.0.1 to 2.0.0.200 done
)

echo.
echo ========================================
echo NOT FOUND - ALL METHODS FAILED
echo ========================================
echo.
echo Arnet did not respond to any scan method.
echo.
echo CRITICAL CHECKS:
echo 1. Is Arnet POWERED ON? (LED green?)
echo 2. Is Ethernet LED BLINKING? (green/yellow at LAN port)
echo 3. Is cable firmly connected BOTH ends?
echo 4. Try DIFFERENT LAN cable (current cable might be bad)
echo 5. Check if Arnet has PHYSICAL switch/DIP for IP config
echo.
echo Current Ethernet Link Speed:
powershell -Command "Get-NetAdapter -Name Ethernet | Select-Object LinkSpeed"
echo.
echo If link speed is only 10 Mbps, CABLE IS BAD!
echo Normal should be 100 Mbps or 1 Gbps.
echo.
goto :end

:found_2_0_0_1
set FOUND_IP=2.0.0.1
set YOUR_IP=2.0.0.100
goto :success

:found_2_10_10_1
set FOUND_IP=2.10.10.1
set YOUR_IP=2.10.10.100
goto :success

:found_10_0_0_1
set FOUND_IP=10.0.0.1
set YOUR_IP=10.0.0.100
goto :success

:found_10_101_1_1
set FOUND_IP=10.101.1.1
set YOUR_IP=10.101.1.100
goto :success

:found_192_168_0_1
set FOUND_IP=192.168.0.1
set YOUR_IP=192.168.0.100
goto :success

:found_192_168_1_1
set FOUND_IP=192.168.1.1
set YOUR_IP=192.168.1.100
goto :success

:found_192_168_1_100
set FOUND_IP=192.168.1.100
set YOUR_IP=192.168.1.50
goto :success

:found_scan
set YOUR_IP=2.0.0.100
goto :success

:success
echo.
echo ========================================
echo *** SUCCESS! ARNET FOUND! ***
echo ========================================
echo.
echo   ARNET IP: %FOUND_IP%
echo   YOUR PC IP: %YOUR_IP%
echo.
echo Verifying with more pings...
ping -n 4 %FOUND_IP%
echo.
echo ========================================
echo NEXT STEPS - SETUP SUNLITE:
echo ========================================
echo.
echo 1. Open Sunlite Suite
echo 2. Menu - Setup - Art-Net/sACN Settings
echo 3. Enable Art-Net Output: CHECK
echo 4. Mode: Unicast
echo 5. Target IP Address: %FOUND_IP%
echo 6. Universe: Sunlite 1 to Art-Net 0
echo 7. Click OK
echo.
echo 8. Menu - Setup - Patch - Easy View
echo 9. Add Fixture: Generic 30 Channel
echo 10. DMX Address: 1, Universe: 1
echo 11. Click OK
echo.
echo 12. Test: Move slider Channel 1 (0 to 255)
echo 13. Check if decoder responds!
echo.

:end
pause
