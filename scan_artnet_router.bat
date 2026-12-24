@echo off
echo ========================================
echo SCAN ARTNET VIA ROUTER (DHCP MODE)
echo ========================================
echo.
echo PASTIKAN:
echo 1. Artnet colok ke Router (Ethernet)
echo 2. Laptop colok ke Router (Ethernet/WiFi)
echo 3. Router nyala dan DHCP enabled
echo.
pause

echo.
echo [1] Checking laptop IP from router...
ipconfig | findstr /i "IPv4 Default Gateway"
echo.

echo.
echo [2] Scanning Art-Net devices in network...
echo Trying broadcast Art-Net discovery...
echo.

for /f "tokens=14" %%i in ('ipconfig ^| findstr /i "Default Gateway"') do set GATEWAY=%%i
echo Router Gateway: %GATEWAY%
echo.

echo Scanning IP range (this may take 1-2 minutes)...
for /f "tokens=1-3 delims=." %%a in ("%GATEWAY%") do set SUBNET=%%a.%%b.%%c

echo Subnet: %SUBNET%.x
echo.

for /L %%i in (1,1,254) do (
    ping -n 1 -w 50 %SUBNET%.%%i >nul 2>&1
    if errorlevel 0 if not errorlevel 1 (
        echo Testing %SUBNET%.%%i...
        arp -a %SUBNET%.%%i | findstr "dynamic" >nul
        if not errorlevel 1 echo   [DEVICE FOUND] %SUBNET%.%%i
    )
)

echo.
echo [3] Checking ARP table...
arp -a | findstr /i "dynamic"

echo.
echo ========================================
echo SCAN COMPLETE
echo ========================================
echo.
echo Look for device with MAC address or test each IP manually.
echo.
echo Art-Net devices usually have MAC starting with:
echo - 00:04:A3 (Artistic Licence)
echo - Other vendor-specific MAC
echo.
echo Test each found IP in Sunlite:
echo   Setup - Art-Net Settings - Target IP: (found IP)
echo.
pause
