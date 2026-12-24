@echo off
echo ========================================
echo SCAN ART-NET - MULTIPLE SUBNETS
echo ========================================
echo.

echo Trying common Art-Net IP ranges...
echo.

echo [TEST 1] Subnet 2.0.0.x
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 >nul
ping -n 1 -w 500 2.0.0.1 | findstr "Reply TTL"
if %errorlevel% equ 0 (
    echo *** FOUND: 2.0.0.1 ***
    goto :found
)

echo [TEST 2] Subnet 10.0.0.x
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 2 >nul
ping -n 1 -w 500 10.0.0.1 | findstr "Reply TTL"
if %errorlevel% equ 0 (
    echo *** FOUND: 10.0.0.1 ***
    goto :found
)

echo [TEST 3] Subnet 192.168.1.x
netsh interface ip set address name="Ethernet" static 192.168.1.100 255.255.255.0
timeout /t 2 >nul
ping -n 1 -w 500 192.168.1.1 | findstr "Reply TTL"
if %errorlevel% equ 0 (
    echo *** FOUND: 192.168.1.1 ***
    goto :found
)

echo [TEST 4] DHCP Auto-detect
netsh interface ip set address name="Ethernet" dhcp
timeout /t 5 >nul
ipconfig | findstr "IPv4"

echo.
echo No Art-Net found in common ranges.
echo Try checking:
echo 1. Power ON Art-Net box
echo 2. Ethernet cable connected
echo 3. LED on Art-Net box (green = connected)
goto :end

:found
echo.
echo ========================================
echo Art-Net device found!
echo Now you can configure Sunlite with this IP.
echo ========================================

:end
pause
