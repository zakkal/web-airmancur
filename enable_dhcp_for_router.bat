@echo off
echo ========================================
echo ENABLE DHCP - FOR ROUTER SETUP
echo ========================================
echo.
echo This will enable DHCP on Ethernet adapter.
echo Router will auto-assign IP to laptop and Arnet.
echo.
pause

echo.
echo Enabling DHCP...
netsh interface ip set address name="Ethernet" dhcp
netsh interface ip set dns name="Ethernet" dhcp

echo.
echo Waiting for DHCP...
timeout /t 10 /nobreak

echo.
echo ========================================
echo DHCP ENABLED!
echo ========================================
echo.
echo Current configuration:
ipconfig | findstr /i "IPv4 Gateway DNS"

echo.
echo Scanning network for devices...
arp -a | findstr /v "224.0.0 239.255 255.255.255 ff-ff-ff"

echo.
echo ========================================
echo Look for IP addresses above.
echo One of them is your Arnet!
echo ========================================
echo.
pause
